<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Enums\KlaimStatus;
use App\Enums\PerkaraStatus;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\DanaTitipanUpk;
use App\Models\MutasiKas;
use App\Models\Perkara;
use App\Models\PermohonanKlaim;
use App\Models\SubBukuKasUpk;
use App\Services\AgingAnalysisService;
use Illuminate\Http\Request;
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
                PerkaraStatus::Pendaftaran,
                PerkaraStatus::VerifikasiPiutang,
                PerkaraStatus::Pemberesan,
            ])->count(),
            'klaim_perlu_tindakan' => PermohonanKlaim::whereNotIn('status', [
                KlaimStatus::Dicairkan,
                KlaimStatus::Ditolak,
            ])->count(),
            'total_klaim_dicairkan' => PermohonanKlaim::where('status', KlaimStatus::Dicairkan)->count(),
        ];

        $agingData = $this->agingAnalysisService->analyzeUnclaimedFunds();

        $subKasList = SubBukuKasUpk::with(['perkara.debiturPailit'])
            ->latest('id')
            ->get();

        $mutasiTerbaru = MutasiKas::with(['subBukuKasUpk.perkara', 'recordedByUser'])
            ->latest('id')
            ->take(10)
            ->get();

        $klaimList = PermohonanKlaim::with(['kreditur', 'perkara', 'dividenHak'])
            ->latest('id')
            ->get();

        $perkaras = Perkara::with(['debiturPailit', 'kurator', 'subBukuKasUpk'])
            ->withCount(['krediturs', 'daftarTagihans', 'dividenHaks', 'permohonanKlaims'])
            ->latest('id')
            ->get();

        $auditLogs = AuditLog::with('user')
            ->latest('id')
            ->take(15)
            ->get();

        $danaTitipanList = DanaTitipanUpk::with(['perkara.debiturPailit'])
            ->latest('tanggal_perolehan')
            ->get();

        return view('dashboard.index', compact(
            'kpi',
            'agingData',
            'subKasList',
            'mutasiTerbaru',
            'klaimList',
            'perkaras',
            'auditLogs',
            'danaTitipanList'
        ));
    }

    /**
     * Cetak Surat Perintah Pencairan Dana (SP2D).
     */
    public function cetakSp2d(PermohonanKlaim $klaim): View
    {
        $klaim->load(['perkara.debiturPailit', 'kreditur', 'dividenHak']);

        return view('documents.sp2d', compact('klaim'));
    }
}
