<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Enums\KlaimStatus;
use App\Http\Controllers\Controller;
use App\Models\DanaTitipanUpk;
use App\Models\DividenHak;
use App\Models\Perkara;
use App\Models\PermohonanKlaim;
use App\Models\SubBukuKasUpk;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortalController extends Controller
{
    /**
     * Public portal home page.
     */
    public function index(Request $request): View
    {
        $perkaras = Perkara::with(['debiturPailit', 'kurator', 'subBukuKasUpk'])
            ->latest('tanggal_putusan_pailit')
            ->take(6)
            ->get();

        $danaTitipans = DanaTitipanUpk::with(['perkara.debiturPailit'])
            ->latest('tanggal_perolehan')
            ->get();

        $stats = [
            'total_perkara' => Perkara::count(),
            'total_upk_tersimpan' => (float) SubBukuKasUpk::sum('saldo_tersimpan'),
            'total_klaim_selesai' => PermohonanKlaim::where('status', KlaimStatus::Dicairkan)->count(),
            'total_dividen_tersedia' => DividenHak::unclaimed()->count(),
            'total_dana_titipan' => (float) DanaTitipanUpk::sum('nominal'),
            'total_titipan_count' => DanaTitipanUpk::count(),
            'kritis_count' => $danaTitipans->filter(fn (DanaTitipanUpk $d): bool => $d->aging_kategori === '> 3 Tahun')->count(),
            'baru_count' => $danaTitipans->filter(fn (DanaTitipanUpk $d): bool => $d->aging_kategori === '< 6 Bulan')->count(),
        ];

        return view('portal.index', compact('perkaras', 'stats', 'danaTitipans'));
    }

    /**
     * Public bankruptcy case detail view.
     */
    public function showPerkara(Perkara $perkara): View
    {
        $perkara->load(['debiturPailit', 'kurator', 'subBukuKasUpk', 'krediturs.daftarTagihans.dividenHaks']);

        return view('portal.perkara-show', compact('perkara'));
    }

    /**
     * Cetak Tanda Terima Bukti Pendaftaran Klaim Hak UPK.
     */
    public function cetakTandaTerima(string $nomorTiket): View
    {
        $klaim = PermohonanKlaim::with(['perkara.debiturPailit', 'kreditur', 'dividenHak'])
            ->where('nomor_tiket', $nomorTiket)
            ->firstOrFail();

        return view('documents.tanda-terima', compact('klaim'));
    }

    /**
     * Pusat Regulasi, SOP & Formulir Dokumen Persyaratan.
     */
    public function regulasi(): View
    {
        return view('portal.regulasi');
    }
}
