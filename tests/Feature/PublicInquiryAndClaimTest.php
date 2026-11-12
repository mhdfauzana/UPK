<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\HubunganPemohon;
use App\Enums\JenisKreditur;
use App\Enums\PerkaraStatus;
use App\Enums\TagihanStatus;
use App\Models\DaftarTagihan;
use App\Models\DebiturPailit;
use App\Models\DividenHak;
use App\Models\Kreditur;
use App\Models\Perkara;
use App\Services\AuditLogService;
use App\Services\BukuKasService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicInquiryAndClaimTest extends TestCase
{
    use RefreshDatabase;

    private Perkara $perkara;

    private Kreditur $kreditur;

    private DividenHak $dividen;

    protected function setUp(): void
    {
        parent::setUp();

        $bukuKasService = new BukuKasService(new AuditLogService);

        $debitur = DebiturPailit::create([
            'nama' => 'PT Harapan Bangsa Sentosa',
            'identitas' => '02.987.654.3-098.000',
        ]);

        $this->perkara = Perkara::create([
            'nomor_register_niaga' => '45/Pdt.Sus-Pailit/2026/PN.Niaga.Jkt.Pst',
            'debitur_pailit_id' => $debitur->id,
            'pengadilan_niaga' => 'Pengadilan Niaga pada PN Jakarta Pusat',
            'tanggal_putusan_pailit' => '2026-01-10',
            'status' => PerkaraStatus::Pemberesan,
            'agenda_sidang' => [
                ['tanggal' => '2026-02-10', 'agenda' => 'Rapat Pencocokan Piutang'],
                ['tanggal' => '2026-03-15', 'agenda' => 'Lelang Eksekusi Boedel Tahap 1'],
            ],
            'pengumuman_resmi' => 'Panggilan kepada seluruh kreditur untuk mendaftarkan tagihan.',
        ]);

        $bukuKasService->buatSubKas($this->perkara, 'UPK-45-001', '2026-01-10');

        $this->kreditur = Kreditur::create([
            'perkara_id' => $this->perkara->id,
            'nama' => 'Hendra Gunawan',
            'nik_npwp' => '3273011234560001',
        ]);

        $tagihan = DaftarTagihan::create([
            'kreditur_id' => $this->kreditur->id,
            'perkara_id' => $this->perkara->id,
            'jenis_kreditur' => JenisKreditur::Preferen,
            'nominal_tagihan' => 150000000.00,
            'nominal_diakui' => 150000000.00,
            'status' => TagihanStatus::Diakui,
        ]);

        $this->dividen = DividenHak::create([
            'daftar_tagihan_id' => $tagihan->id,
            'kreditur_id' => $this->kreditur->id,
            'perkara_id' => $this->perkara->id,
            'tahap_pembagian' => 1,
            'nominal_dividen' => 75000000.00,
            'is_claimed' => false,
            'tanggal_penetapan' => '2026-02-20',
        ]);
    }

    public function test_public_can_browse_bankruptcy_cases_and_agenda(): void
    {
        $response = $this->getJson('/api/public/perkara');

        $response->assertStatus(200)
            ->assertJsonPath('data.0.nomor_register_niaga', '45/Pdt.Sus-Pailit/2026/PN.Niaga.Jkt.Pst')
            ->assertJsonPath('data.0.debitur.nama', 'PT Harapan Bangsa Sentosa');
    }

    public function test_public_can_search_unclaimed_funds_by_nik_with_pdp_masking(): void
    {
        $response = $this->postJson('/api/public/inquiry/search-hak', [
            'nik_npwp' => '3273011234560001',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.0.dividen_hak_id', $this->dividen->id)
            ->assertJsonPath('data.0.is_claimed', false);

        $this->assertEquals(75000000.00, $response->json('data.0.nominal_dividen'));

        // Verify PDP masking on NIK in response: must not reveal full NIK
        $maskedNik = $response->json('data.0.kreditur.nik_npwp_masked');
        $this->assertStringContainsString('*', $maskedNik);
        $this->assertStringStartsWith('3273', $maskedNik);
        $this->assertStringEndsWith('01', $maskedNik);
    }

    public function test_public_cannot_find_unregistered_nik(): void
    {
        $response = $this->postJson('/api/public/inquiry/search-hak', [
            'nik_npwp' => '9999999999999999',
        ]);

        $response->assertStatus(404);
    }

    public function test_public_can_submit_claim_and_track_status(): void
    {
        // 1. Submit claim online
        $claimResponse = $this->postJson('/api/public/klaim', [
            'dividen_hak_id' => $this->dividen->id,
            'nama_pemohon' => 'Hendra Gunawan',
            'nik_pemohon' => '3273011234560001',
            'hubungan_pemohon' => HubunganPemohon::DiriSendiri->value,
            'nama_bank' => 'Bank BCA',
            'nomor_rekening' => '5420123456',
            'atas_nama_rekening' => 'Hendra Gunawan',
        ]);

        $claimResponse->assertStatus(201)
            ->assertJsonPath('data.status.code', 'diajukan')
            ->assertJsonPath('data.status.step', 1);

        $nomorTiket = $claimResponse->json('nomor_tiket');
        $this->assertNotEmpty($nomorTiket);

        // 2. Track claim status via ticket
        $trackResponse = $this->getJson("/api/public/inquiry/track-klaim/{$nomorTiket}");

        $trackResponse->assertStatus(200)
            ->assertJsonPath('data.nomor_tiket', $nomorTiket)
            ->assertJsonPath('data.status.code', 'diajukan');

        $this->assertEquals(75000000.00, $trackResponse->json('data.nominal'));

        // Verify account masking on tracker
        $maskedAcc = $trackResponse->json('data.rekening_tujuan.nomor_masked');
        $this->assertStringContainsString('*', $maskedAcc);
        $this->assertStringEndsWith('456', $maskedAcc);
    }
}
