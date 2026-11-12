<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\HubunganPemohon;
use App\Enums\JenisKreditur;
use App\Enums\KlaimStatus;
use App\Enums\TagihanStatus;
use App\Models\DaftarTagihan;
use App\Models\DanaTitipanUpk;
use App\Models\DividenHak;
use App\Models\Kreditur;
use App\Models\Perkara;
use App\Models\PermohonanKlaim;
use App\Services\AuditLogService;
use App\Services\BukuKasService;
use App\Services\PerkaraService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebPortalAndDashboardTest extends TestCase
{
    use RefreshDatabase;

    private Perkara $perkara;

    private Kreditur $kreditur;

    private DividenHak $dividen;

    protected function setUp(): void
    {
        parent::setUp();

        $bukuKasService = new BukuKasService(new AuditLogService);
        $perkaraService = new PerkaraService($bukuKasService, new AuditLogService);

        $this->perkara = $perkaraService->daftarkanPerkara([
            'nama_debitur' => 'PT Semesta Sentosa Pailit',
            'nomor_register_niaga' => '77/Pdt.Sus-Pailit/2026/PN.Niaga.Jkt.Pst',
            'pengadilan_niaga' => 'Pengadilan Niaga Jakarta Pusat',
            'tanggal_putusan_pailit' => '2026-01-15',
            'agenda_sidang' => [
                ['tanggal' => '2026-03-01', 'agenda' => 'Pencocokan Piutang'],
            ],
            'pengumuman_resmi' => 'Panggilan rapat pencocokan piutang resmi.',
        ]);

        $this->kreditur = Kreditur::create([
            'perkara_id' => $this->perkara->id,
            'nama' => 'Budi Santoso',
            'nik_npwp' => '3273010101900001',
        ]);

        $tagihan = DaftarTagihan::create([
            'kreditur_id' => $this->kreditur->id,
            'perkara_id' => $this->perkara->id,
            'jenis_kreditur' => JenisKreditur::Konkuren,
            'nominal_tagihan' => 100000000.00,
            'nominal_diakui' => 100000000.00,
            'status' => TagihanStatus::Diakui,
        ]);

        $this->dividen = DividenHak::create([
            'daftar_tagihan_id' => $tagihan->id,
            'kreditur_id' => $this->kreditur->id,
            'perkara_id' => $this->perkara->id,
            'tahap_pembagian' => 1,
            'nominal_dividen' => 50000000.00,
            'is_claimed' => false,
            'tanggal_penetapan' => '2026-02-01',
        ]);
    }

    public function test_can_view_public_portal_home(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('Penatausahaan Uang Pihak Ketiga (UPK) & Kepailitan', false)
            ->assertSee('Cek Hak Dana UPK')
            ->assertSee('PT Semesta Sentosa Pailit');
    }

    public function test_can_view_case_detail_page(): void
    {
        $response = $this->get("/perkara/{$this->perkara->id}");

        $response->assertStatus(200)
            ->assertSee('77/Pdt.Sus-Pailit/2026/PN.Niaga.Jkt.Pst')
            ->assertSee('Pencocokan Piutang');
    }

    public function test_can_view_back_office_dashboard(): void
    {
        $response = $this->get('/dashboard');

        $response->assertStatus(200)
            ->assertSee('Dashboard Operasional & Buku Kas UPK', false)
            ->assertSee('Alur Persetujuan Klaim (4-Tier)')
            ->assertSee('Aging Analysis')
            ->assertSee('Dana Titipan UPK (Transparansi)');
    }

    public function test_portal_home_displays_transparansi_dana_titipan_upk(): void
    {
        DanaTitipanUpk::create([
            'nomor_register' => 'REG-UPK/TEST/001',
            'nama_subjek_hukum' => 'PT Transparansi Semesta',
            'asal_perolehan' => 'Lelang Eksekusi Boedel Pailit KPKNL',
            'nominal' => 300000000.00,
            'tanggal_perolehan' => '2026-01-01',
            'dasar_hukum' => 'Putusan Pengadilan Niaga No. 10/Pdt.Sus-Pailit/2026',
            'batas_daluwarsa' => '2056-01-01',
            'status' => 'tersimpan',
        ]);

        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('Transparansi Penatausahaan Dana Titipan UPK', false)
            ->assertSee('PT Transparansi Semesta')
            ->assertSee('Lelang Eksekusi Boedel Pailit KPKNL')
            ->assertSee('30 Tahun');
    }

    public function test_can_view_regulasi_page(): void
    {
        $response = $this->get('/regulasi');

        $response->assertStatus(200)
            ->assertSee('Pusat Regulasi, SOP & Template Dokumen Klaim UPK', false)
            ->assertSee('UU No. 37 Tahun 2004')
            ->assertSee('SURAT PERNYATAAN TANGGUNG JAWAB MUTLAK (SPTJM)', false)
            ->assertSee('SURAT KUASA KHUSUS', false);
    }

    public function test_can_view_tanda_terima_document(): void
    {
        $klaim = PermohonanKlaim::create([
            'nomor_tiket' => 'CLM-202603-TEST01',
            'dividen_hak_id' => $this->dividen->id,
            'kreditur_id' => $this->kreditur->id,
            'perkara_id' => $this->perkara->id,
            'nama_pemohon' => 'Budi Santoso',
            'nik_pemohon' => '3273010101900001',
            'hubungan_pemohon' => HubunganPemohon::DiriSendiri,
            'nama_bank' => 'PT Bank Mandiri (Persero) Tbk',
            'nomor_rekening' => '1370019283746',
            'atas_nama_rekening' => 'Budi Santoso',
            'nominal_diajukan' => 50000000.00,
            'status' => KlaimStatus::Diajukan,
        ]);

        $response = $this->get("/inquiry/cetak-tanda-terima/{$klaim->nomor_tiket}");

        $response->assertStatus(200)
            ->assertSee('SURAT TANDA TERIMA PENDAFTARAN KLAIM ONLINE')
            ->assertSee('CLM-202603-TEST01')
            ->assertSee('Budi Santoso');
    }

    public function test_can_view_sp2d_document(): void
    {
        $klaim = PermohonanKlaim::create([
            'nomor_tiket' => 'CLM-202603-TEST02',
            'dividen_hak_id' => $this->dividen->id,
            'kreditur_id' => $this->kreditur->id,
            'perkara_id' => $this->perkara->id,
            'nama_pemohon' => 'Budi Santoso',
            'nik_pemohon' => '3273010101900001',
            'hubungan_pemohon' => HubunganPemohon::DiriSendiri,
            'nama_bank' => 'PT Bank Central Asia Tbk',
            'nomor_rekening' => '8801928371',
            'atas_nama_rekening' => 'Budi Santoso',
            'nominal_diajukan' => 50000000.00,
            'status' => KlaimStatus::Dicairkan,
            'sp2d_nomor' => 'SP2D/UPK/2026/03/9999',
            'sp2d_tanggal' => '2026-03-01',
        ]);

        $response = $this->get("/klaim/{$klaim->id}/sp2d");

        $response->assertStatus(200)
            ->assertSee('SURAT PERINTAH PENCAIRAN DANA (SP2D)')
            ->assertSee('SP2D/UPK/2026/03/9999')
            ->assertSee('Lima Puluh Juta Rupiah');
    }

    public function test_pages_contain_dark_theme_support_and_toggles(): void
    {
        $portalResponse = $this->get('/');
        $portalResponse->assertStatus(200)
            ->assertSee('dark:bg-slate-950')
            ->assertSee('Alihkan Tema Gelap / Terang');

        $dashboardResponse = $this->get('/dashboard');
        $dashboardResponse->assertStatus(200)
            ->assertSee('dark:bg-slate-900')
            ->assertSee('dark:text-white');

        $regulasiResponse = $this->get('/regulasi');
        $regulasiResponse->assertStatus(200)
            ->assertSee('dark:bg-slate-950');
    }
}
