<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\DTOs\PengajuanKlaimData;
use App\Enums\HubunganPemohon;
use App\Enums\JenisKreditur;
use App\Enums\JenisMutasi;
use App\Enums\KlaimStatus;
use App\Enums\UserRole;
use App\Models\User;
use App\Services\AuditLogService;
use App\Services\BukuKasService;
use App\Services\KlaimApprovalService;
use App\Services\PerkaraService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InternalBackOfficeTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private PerkaraService $perkaraService;

    private BukuKasService $bukuKasService;

    private KlaimApprovalService $klaimApprovalService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => UserRole::Admin]);

        $auditService = new AuditLogService;
        $this->bukuKasService = new BukuKasService($auditService);
        $this->klaimApprovalService = new KlaimApprovalService($this->bukuKasService, $auditService);
        $this->perkaraService = new PerkaraService($this->bukuKasService, $auditService);
    }

    public function test_can_register_perkara_via_api(): void
    {
        $response = $this->actingAs($this->admin)->postJson('/api/v1/perkara', [
            'nama_debitur' => 'PT Sumber Rezeki Pailit',
            'nomor_register_niaga' => '99/Pdt.Sus-Pailit/2026/PN.Niaga.Jkt.Pst',
            'pengadilan_niaga' => 'Pengadilan Niaga Jakarta Pusat',
            'tanggal_putusan_pailit' => '2026-03-01',
            'deskripsi' => 'Perkara kepailitan kontraktor konstruksi',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.nomor_register_niaga', '99/Pdt.Sus-Pailit/2026/PN.Niaga.Jkt.Pst');

        // Check sub-buku-kas auto-created
        $this->assertDatabaseHas('sub_buku_kas_upks', [
            'perkara_id' => $response->json('data.id'),
        ]);
    }

    public function test_can_record_manual_cash_mutation_in_sub_kas(): void
    {
        $perkara = $this->perkaraService->daftarkanPerkara([
            'nama_debitur' => 'Debitur Lelang',
            'nomor_register_niaga' => '05/Pdt.Sus-Pailit/2026/PN.Niaga.Smg',
            'pengadilan_niaga' => 'Pengadilan Niaga Semarang',
            'tanggal_putusan_pailit' => '2026-02-15',
        ]);

        $subKas = $perkara->subBukuKasUpk;

        $response = $this->actingAs($this->admin)->postJson('/api/v1/buku-kas/mutasi', [
            'sub_buku_kas_upk_id' => $subKas->id,
            'jenis_mutasi' => JenisMutasi::Kredit->value,
            'nominal' => 200000000.00,
            'keterangan' => 'Hasil lelang tanah boedel pailit',
            'referensi_voucher' => 'KPKNL-SMG-2026',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.jenis_mutasi.code', 'KREDIT');

        $this->assertEquals(200000000.00, $this->bukuKasService->getSaldo($subKas->id));
    }

    public function test_internal_four_tier_approval_api_endpoints(): void
    {
        // 1. Setup Perkara, Creditor, Dividend, and Fund deposit
        $perkara = $this->perkaraService->daftarkanPerkara([
            'nama_debitur' => 'PT Mega Usaha',
            'nomor_register_niaga' => '12/Pdt.Sus-Pailit/2026/PN.Niaga.Mks',
            'pengadilan_niaga' => 'Pengadilan Niaga Makassar',
            'tanggal_putusan_pailit' => '2026-01-20',
        ]);

        $this->perkaraService->setorDanaUpk(
            perkara: $perkara,
            nominal: 100000000.00,
            keterangan: 'Setoran Awal Kas UPK'
        );

        $tagihan = $this->perkaraService->daftarkanTagihanKreditur($perkara, [
            'nama' => 'CV Supplier Makmur',
            'nik_npwp' => '7171012345670001',
            'jenis_kreditur' => JenisKreditur::Konkuren,
            'nominal_tagihan' => 40000000.00,
            'nominal_diakui' => 40000000.00,
        ]);

        $dividen = $this->perkaraService->tetapkanDividen(
            tagihan: $tagihan,
            nominalDividen: 40000000.00,
            tahapPembagian: 1,
            tanggalPenetapan: '2026-02-10'
        );

        // Submit claim
        $klaim = $this->klaimApprovalService->ajukanKlaim(new PengajuanKlaimData(
            dividenHakId: $dividen->id,
            namaPemohon: 'Direktur CV Supplier',
            nikPemohon: '7171012345670001',
            hubunganPemohon: HubunganPemohon::DiriSendiri,
            namaBank: 'Bank BNI',
            nomorRekening: '0987654321',
            atasNamaRekening: 'CV Supplier Makmur'
        ));

        // Tier 1 API: Verifikasi Berkas
        $t1 = $this->actingAs($this->admin)->postJson("/api/v1/klaim/{$klaim->id}/verifikasi-berkas", [
            'approved' => true,
            'catatan' => 'Berkas lengkap dan sesuai identitas',
        ]);
        $t1->assertStatus(200)->assertJsonPath('data.status.code', KlaimStatus::VerifikasiBerkas->value);

        // Tier 2 API: Validasi Kurator
        $t2 = $this->actingAs($this->admin)->postJson("/api/v1/klaim/{$klaim->id}/validasi-kurator", [
            'approved' => true,
            'catatan' => 'Tervalidasi sesuai penetapan hakim pengawas',
        ]);
        $t2->assertStatus(200)->assertJsonPath('data.status.code', KlaimStatus::ValidasiKurator->value);

        // Tier 3 API: Setujui Pimpinan
        $t3 = $this->actingAs($this->admin)->postJson("/api/v1/klaim/{$klaim->id}/setujui-pimpinan", [
            'approved' => true,
            'catatan' => 'Disetujui untuk dicairkan',
        ]);
        $t3->assertStatus(200)->assertJsonPath('data.status.code', KlaimStatus::DisetujuiPimpinan->value);

        // Tier 4 API: Cairkan Dana (SP2D)
        $t4 = $this->actingAs($this->admin)->postJson("/api/v1/klaim/{$klaim->id}/cairkan-dana", [
            'sp2d_nomor' => 'SP2D-UPK-MKS-001',
            'sp2d_tanggal' => '2026-02-25',
        ]);
        $t4->assertStatus(200)->assertJsonPath('data.status.code', KlaimStatus::Dicairkan->value);

        // Check cash balance decreased from 100M to 60M
        $this->assertEquals(60000000.00, $this->bukuKasService->getSaldo($perkara->subBukuKasUpk->id));
    }

    public function test_aging_analysis_endpoint_returns_json(): void
    {
        $response = $this->actingAs($this->admin)->getJson('/api/v1/aging-analysis');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'data' => [
                    'ringkasan' => ['total_belum_diklaim', 'total_nominal_belum_diklaim'],
                    'kategori' => [
                        'dibawah_6_bulan',
                        'bulan_6_sampai_12',
                        'tahun_1_sampai_3',
                        'diatas_3_tahun',
                    ],
                ],
            ]);
    }

    public function test_admin_can_record_dana_titipan_upk_with_auto_30_years_daluwarsa(): void
    {
        $response = $this->actingAs($this->admin)->postJson('/api/v1/dana-titipan', [
            'nama_subjek_hukum' => 'PT Semesta Graha Mandiri',
            'asal_perolehan' => 'Hasil Penjualan Lelang Boedel Pailit via KPKNL',
            'nominal' => 250000000.00,
            'tanggal_perolehan' => '2026-03-10',
            'dasar_hukum' => 'Putusan PN Niaga No. 88/Pdt.Sus-Pailit/2026/PN.Niaga.Jkt.Pst',
            'keterangan' => 'Uang titipan hasil lelang aset tanah pabrik.',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.nama_subjek_hukum', 'PT Semesta Graha Mandiri')
            ->assertJsonPath('data.asal_perolehan', 'Hasil Penjualan Lelang Boedel Pailit via KPKNL')
            ->assertJsonPath('data.tanggal_perolehan', '2026-03-10')
            ->assertJsonPath('data.batas_daluwarsa', '2056-03-10'); // Persis 30 Tahun kemudian (Pasal 1967 KUHPerdata)

        $this->assertDatabaseHas('dana_titipan_upks', [
            'nama_subjek_hukum' => 'PT Semesta Graha Mandiri',
            'tanggal_perolehan' => '2026-03-10',
            'batas_daluwarsa' => '2056-03-10',
        ]);
    }

    public function test_public_can_fetch_dana_titipan_transparency_list(): void
    {
        $this->actingAs($this->admin)->postJson('/api/v1/dana-titipan', [
            'nama_subjek_hukum' => 'Bambang Sudarmono (Kreditur)',
            'asal_perolehan' => 'Sisa Pembagian Dividen Tahap I',
            'nominal' => 75000000.00,
            'tanggal_perolehan' => '2026-01-15',
            'dasar_hukum' => 'Penetapan Pembagian No. 04/DP/2026',
        ]);

        $response = $this->getJson('/api/public/dana-titipan');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'nomor_register',
                        'nama_subjek_hukum',
                        'asal_perolehan',
                        'nominal',
                        'tanggal_perolehan',
                        'dasar_hukum',
                        'batas_daluwarsa',
                        'aging_teks',
                        'aging_kategori',
                        'sisa_waktu_daluwarsa',
                    ],
                ],
            ]);
    }
}
