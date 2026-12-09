<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Enums\PerkaraStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\DanaTitipanUpk;
use App\Models\MutasiKas;
use App\Models\Perkara;
use App\Models\SubBukuKasUpk;
use App\Services\AgingAnalysisService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(public AgingAnalysisService $agingAnalysisService) {}

    /**
     * Internal back-office administration dashboard.
     */
    public function index(Request $request): View
    {
        $kpi = [
            'total_saldo_upk' => (float) SubBukuKasUpk::sum('saldo_tersimpan'),
            'total_perkara_aktif' => Perkara::whereIn('status', [
                PerkaraStatus::Pengurusan,
                PerkaraStatus::Pendaftaran,
                PerkaraStatus::VerifikasiPiutang,
                PerkaraStatus::Pemberesan,
            ])->count(),
        ];

        $agingData = $this->agingAnalysisService->analyzeUnclaimedFunds();

        $subKasList = SubBukuKasUpk::with(['perkara.debiturPailit'])
            ->latest('id')
            ->get();

        $mutasiTerbaru = MutasiKas::with(['subBukuKasUpk.perkara', 'recordedByUser'])
            ->latest('id')
            ->take(10)
            ->get();

        $perkaras = Perkara::with(['debiturPailit', 'kurator', 'subBukuKasUpk'])
            ->withCount(['krediturs', 'daftarTagihans', 'dividenHaks'])
            ->latest('id')
            ->get();

        $auditLogs = AuditLog::with('user')
            ->latest('id')
            ->take(15)
            ->get();

        $danaTitipanList = DanaTitipanUpk::with(['perkara.debiturPailit'])
            ->latest('tanggal_perolehan')
            ->get();

        $layananUpk = DanaTitipanUpk::saldoPerJenis();

        return view('dashboard.index', compact(
            'kpi',
            'agingData',
            'subKasList',
            'mutasiTerbaru',
            'perkaras',
            'auditLogs',
            'danaTitipanList',
            'layananUpk',
        ));
    }

    public function showAdminLogin(): View
    {
        return view('dashboard.login');
    }

    public function loginAdmin(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if ((! app()->environment(['local', 'testing']) && $credentials['password'] === 'password123')
            || ! Auth::attempt($credentials + ['role' => UserRole::Admin->value])) {
            return back()->withErrors(['email' => 'Email atau kata sandi admin tidak sesuai.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        return to_route('admin.index', ['tab' => 'perkara']);
    }

    public function logoutAdmin(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('admin.login');
    }

    public function updatePerkaraStatus(Request $request, Perkara $perkara): RedirectResponse
    {
        abort_unless($request->user()?->hasRole(UserRole::Admin), 403);

        $validated = $request->validate([
            'status' => ['required', Rule::enum(PerkaraStatus::class)->only(PerkaraStatus::stages())],
            'catatan_status' => ['nullable', 'string', 'max:1000'],
        ]);

        $perkara->update([
            'status' => $validated['status'],
            'catatan_status' => $validated['catatan_status'] ?? null,
            'status_diperbarui_pada' => now(),
        ]);

        return to_route('admin.index', ['tab' => 'perkara'])->with('status', 'Status perkara berhasil diperbarui.');
    }

}
