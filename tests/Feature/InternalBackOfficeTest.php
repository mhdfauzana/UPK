<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\JenisKreditur;
use App\Enums\JenisMutasi;
use App\Enums\UserRole;
use App\Models\User;
use App\Services\AuditLogService;
use App\Services\BukuKasService;
use App\Services\PerkaraService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InternalBackOfficeTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private PerkaraService $perkaraService;

    private BukuKasService $bukuKasService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => UserRole::Admin]);

        $auditService = new AuditLogService;
        $this->bukuKasService = new BukuKasService($auditService);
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

    public function test_claim_endpoints_are_closed_for_admin(): void
    {
        $this->actingAs($this->admin)->getJson('/api/v1/klaim')->assertNotFound();
        $this->getJson('/api/v1/klaim/1')->assertNotFound();

        foreach (['verifikasi-berkas', 'validasi-kurator', 'setujui-pimpinan', 'cairkan-dana'] as $action) {
            $this->postJson("/api/v1/klaim/1/{$action}")->assertNotFound();
        }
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
            'jenis_upk' => 'sisa_kepailitan',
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
            'jenis_upk' => 'sisa_kepailitan',
            'tanggal_perolehan' => '2026-03-10',
            'batas_daluwarsa' => '2056-03-10',
        ]);
    }

    public function test_public_can_fetch_dana_titipan_transparency_list(): void
    {
        $this->actingAs($this->admin)->postJson('/api/v1/dana-titipan', [
            'jenis_upk' => 'sisa_kepailitan',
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
