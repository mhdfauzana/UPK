<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\HubunganPemohon;
use App\Enums\JenisKreditur;
use App\Enums\JenisUpk;
use App\Enums\KlaimStatus;
use App\Enums\TagihanStatus;
use App\Enums\UserRole;
use App\Models\DaftarTagihan;
use App\Models\DanaTitipanUpk;
use App\Models\DividenHak;
use App\Models\Kreditur;
use App\Models\Perkara;
use App\Models\PermohonanKlaim;
use App\Models\User;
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
            ->assertSee('Tanya via WhatsApp')
            ->assertSee('https://wa.me/6281361444551?text=', false)
            ->assertDontSee('Ajukan Klaim')
            ->assertDontSee('Lacak Status Tiket Klaim')
            ->assertSee('PT Semesta Sentosa Pailit');
    }

    public function test_can_view_case_detail_page(): void
    {
        $response = $this->get("/perkara/{$this->perkara->id}");

        $response->assertStatus(200)
            ->assertSee('77/Pdt.Sus-Pailit/2026/PN.Niaga.Jkt.Pst')
            ->assertSee(rawurlencode($this->perkara->nomor_register_niaga), false)
            ->assertSee('Pencocokan Piutang')
            ->assertSee('Aset (Objek Lelang)')
            ->assertSee('Jenis')
            ->assertSee('Repo Dokumen')
            ->assertSee('Keterangan')
            ->assertSee('Diakui')
            ->assertDontSee('Alokasi Dividen');
    }

    public function test_can_view_back_office_dashboard(): void
    {
        $response = $this->get('/dashboard');

        $response->assertStatus(200)
            ->assertSee('Dashboard Operasional & Buku Kas UPK', false)
            ->assertDontSee('Alur Persetujuan Klaim')
            ->assertDontSee('Persetujuan PPK')
            ->assertDontSee('SP2D Diterbitkan')
            ->assertDontSee('Klaim Menunggu Tindakan')
            ->assertSee('Aging Analysis')
            ->assertSee('Dana Titipan UPK (Transparansi)');
    }

    public function test_portal_home_displays_transparansi_dana_titipan_upk(): void
    {
        DanaTitipanUpk::create([
            'nomor_register' => 'REG-UPK/TEST/001',
            'jenis_upk' => JenisUpk::Pailit,
            'perkara_id' => $this->perkara->id,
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
            ->assertSee('30 Tahun')
            ->assertSee(':href="item.whatsapp_url"', false)
            ->assertSee(':href="selectedItem?.whatsapp_url"', false)
            ->assertSee(rawurlencode(
                'Halo, saya ingin menanyakan informasi dana titipan UPK dengan nomor register REG-UPK/TEST/001, jenis layanan Pailit.'
                ." Nomor perkara {$this->perkara->nomor_register_niaga}. Mohon informasinya. Terima kasih."
            ), false);
    }

    public function test_portal_and_dashboard_display_saldo_per_jenis_layanan_upk(): void
    {
        $base = [
            'nama_subjek_hukum' => 'Subjek Uji',
            'asal_perolehan' => 'Asal Uji',
            'tanggal_perolehan' => '2026-01-01',
            'dasar_hukum' => 'Dasar Uji',
            'batas_daluwarsa' => '2056-01-01',
        ];

        DanaTitipanUpk::create([...$base, 'nomor_register' => 'REG-UPK/TEST/101', 'jenis_upk' => JenisUpk::Jht, 'nominal' => 40000000, 'status' => 'tersimpan']);
        DanaTitipanUpk::create([...$base, 'nomor_register' => 'REG-UPK/TEST/102', 'jenis_upk' => JenisUpk::Jht, 'nominal' => 2000000, 'status' => 'tersimpan']);
        DanaTitipanUpk::create([...$base, 'nomor_register' => 'REG-UPK/TEST/103', 'jenis_upk' => JenisUpk::Jht, 'nominal' => 999000000, 'status' => 'dicairkan']);

        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('Uang Pihak Ketiga')
            ->assertSee('Afwezigheid')
            ->assertSee('Harta Tak Terurus')
            ->assertSee('Sisa Dana Kepailitan')
            ->assertSee('Transfer Dana')
            ->assertSee('Harta Lainnya')
            ->assertSee('Rp 42.000.000')
            ->assertViewHas('layananUpk', fn ($layanan): bool => $layanan->firstWhere('jenis', JenisUpk::Jht)['saldo'] === 42000000.0
                && $layanan->firstWhere('jenis', JenisUpk::Jht)['jumlah'] === 2);

        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Saldo Dana Titipan per Jenis UPK')
            ->assertSee('Rp 42.000.000,00')
            ->assertViewHas('layananUpk', fn ($layanan): bool => $layanan->firstWhere('jenis', JenisUpk::Jht)['saldo'] === 42000000.0
                && $layanan->firstWhere('jenis', JenisUpk::Jht)['jumlah'] === 2
                && $layanan->firstWhere('jenis', JenisUpk::Afwezigheid)['saldo'] === 0.0);
    }

    public function test_dana_titipan_requires_valid_jenis_upk(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);

        $this->actingAs($admin)->postJson('/api/v1/dana-titipan', [
            'jenis_upk' => 'tidak_valid',
            'nama_subjek_hukum' => 'PT Uji',
            'asal_perolehan' => 'Asal Uji',
            'nominal' => 1000,
            'tanggal_perolehan' => '2026-01-01',
            'dasar_hukum' => 'Dasar Uji',
        ])->assertStatus(422)->assertJsonValidationErrors('jenis_upk');
    }

    public function test_admin_can_confirm_legacy_case_stage_and_publish_a_note(): void
    {
        $this->perkara->update(['status' => \App\Enums\PerkaraStatus::Inkracht]);
        $this->get(route('portal.perkara.show', $this->perkara))->assertSee('Tahap belum dikonfirmasi');

        $statusUrl = route('admin.perkara.status', $this->perkara);
        $this->patch($statusUrl, ['status' => 'pengakhiran'])->assertForbidden();

        $admin = \App\Models\User::factory()->create(['role' => \App\Enums\UserRole::Admin]);
        $this->post(route('admin.login.store'), ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('admin.index', ['tab' => 'perkara']));
        $this->get(route('admin.index', ['tab' => 'perkara']))
            ->assertOk()
            ->assertSee('Cari perkara')
            ->assertSee('Semua tahap')
            ->assertSee('aria-label="Ubah status"', false)
            ->assertSee('aria-label="Tambah aset lelang"', false)
            ->assertSee('<dialog', false)
            ->assertSee('detail-perkara-title-'.$this->perkara->id, false)
            ->assertSee('$refs.detailPerkara.showModal()', false)
            ->assertDontSee('>Detail</a>', false)
            ->assertSee($statusUrl, false);

        $this->patchJson($statusUrl, ['status' => 'inkracht'])->assertUnprocessable();
        $this->patch($statusUrl, [
            'status' => 'pengakhiran',
            'catatan_status' => 'Pengakhiran telah dicatat oleh petugas.',
        ])->assertRedirect(route('admin.index', ['tab' => 'perkara']));

        $this->get(route('portal.perkara.show', $this->perkara))
            ->assertSee('Pengakhiran')
            ->assertSee('Status diperbarui')
            ->assertSee('Pengakhiran telah dicatat oleh petugas.');

        $this->getJson("/api/public/perkara/{$this->perkara->id}")
            ->assertJsonPath('data.status.code', 'pengakhiran');
    }

    public function test_can_view_regulasi_page(): void
    {
        $response = $this->get('/regulasi');

        $response->assertStatus(200)
            ->assertSee('Pusat Regulasi, SOP & Dokumen UPK', false)
            ->assertSee('UU No. 37 Tahun 2004')
            ->assertSee('SURAT PERNYATAAN TANGGUNG JAWAB MUTLAK (SPTJM)', false)
            ->assertSee('SURAT KUASA KHUSUS', false);
    }

    public function test_public_cannot_view_receipt_for_existing_claim(): void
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

        $response->assertNotFound();
    }

    public function test_sp2d_route_is_closed_for_existing_claim(): void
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

        $response->assertNotFound();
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
