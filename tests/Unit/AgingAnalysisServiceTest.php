<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Enums\JenisKreditur;
use App\Enums\PerkaraStatus;
use App\Enums\TagihanStatus;
use App\Models\DaftarTagihan;
use App\Models\DebiturPailit;
use App\Models\DividenHak;
use App\Models\Kreditur;
use App\Models\Perkara;
use App\Services\AgingAnalysisService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AgingAnalysisServiceTest extends TestCase
{
    use RefreshDatabase;

    private AgingAnalysisService $agingService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->agingService = new AgingAnalysisService;

        $debitur = DebiturPailit::create(['nama' => 'PT Pailit Lestari']);
        $perkara = Perkara::create([
            'nomor_register_niaga' => '22/Pdt.Sus-Pailit/2026/PN.Niaga.Mdn',
            'debitur_pailit_id' => $debitur->id,
            'pengadilan_niaga' => 'Pengadilan Niaga Medan',
            'tanggal_putusan_pailit' => '2023-01-01',
            'status' => PerkaraStatus::Pemberesan,
        ]);

        $kreditur = Kreditur::create([
            'perkara_id' => $perkara->id,
            'nama' => 'Kreditur Uji',
            'nik_npwp' => '1234567890123456',
        ]);

        $tagihan = DaftarTagihan::create([
            'kreditur_id' => $kreditur->id,
            'perkara_id' => $perkara->id,
            'jenis_kreditur' => JenisKreditur::Konkuren,
            'nominal_tagihan' => 500000000.00,
            'nominal_diakui' => 500000000.00,
            'status' => TagihanStatus::Diakui,
        ]);

        $now = Carbon::now();

        // 1. Fresh dividend (< 6 months)
        DividenHak::create([
            'daftar_tagihan_id' => $tagihan->id,
            'kreditur_id' => $kreditur->id,
            'perkara_id' => $perkara->id,
            'tahap_pembagian' => 1,
            'nominal_dividen' => 10000000.00,
            'is_claimed' => false,
            'tanggal_penetapan' => $now->copy()->subMonths(2)->toDateString(),
        ]);

        // 2. Medium aging (6 - 12 months)
        DividenHak::create([
            'daftar_tagihan_id' => $tagihan->id,
            'kreditur_id' => $kreditur->id,
            'perkara_id' => $perkara->id,
            'tahap_pembagian' => 1,
            'nominal_dividen' => 20000000.00,
            'is_claimed' => false,
            'tanggal_penetapan' => $now->copy()->subMonths(8)->toDateString(),
        ]);

        // 3. Warning aging (1 - 3 years)
        DividenHak::create([
            'daftar_tagihan_id' => $tagihan->id,
            'kreditur_id' => $kreditur->id,
            'perkara_id' => $perkara->id,
            'tahap_pembagian' => 1,
            'nominal_dividen' => 30000000.00,
            'is_claimed' => false,
            'tanggal_penetapan' => $now->copy()->subMonths(20)->toDateString(),
        ]);

        // 4. Critical aging (> 3 years)
        DividenHak::create([
            'daftar_tagihan_id' => $tagihan->id,
            'kreditur_id' => $kreditur->id,
            'perkara_id' => $perkara->id,
            'tahap_pembagian' => 1,
            'nominal_dividen' => 40000000.00,
            'is_claimed' => false,
            'tanggal_penetapan' => $now->copy()->subMonths(40)->toDateString(),
        ]);

        // 5. Already claimed dividend (should not be included)
        DividenHak::create([
            'daftar_tagihan_id' => $tagihan->id,
            'kreditur_id' => $kreditur->id,
            'perkara_id' => $perkara->id,
            'tahap_pembagian' => 1,
            'nominal_dividen' => 50000000.00,
            'is_claimed' => true,
            'tanggal_penetapan' => $now->copy()->subMonths(50)->toDateString(),
        ]);
    }

    public function test_analyze_unclaimed_funds_categorizes_correctly(): void
    {
        $analysis = $this->agingService->analyzeUnclaimedFunds();

        $this->assertEquals(4, $analysis['ringkasan']['total_belum_diklaim']);
        $this->assertEquals(100000000.00, $analysis['ringkasan']['total_nominal_belum_diklaim']);

        $kategori = $analysis['kategori'];
        $this->assertEquals(1, $kategori['dibawah_6_bulan']['count']);
        $this->assertEquals(10000000.00, $kategori['dibawah_6_bulan']['nominal']);

        $this->assertEquals(1, $kategori['bulan_6_sampai_12']['count']);
        $this->assertEquals(20000000.00, $kategori['bulan_6_sampai_12']['nominal']);

        $this->assertEquals(1, $kategori['tahun_1_sampai_3']['count']);
        $this->assertEquals(30000000.00, $kategori['tahun_1_sampai_3']['nominal']);

        $this->assertEquals(1, $kategori['diatas_3_tahun']['count']);
        $this->assertEquals(40000000.00, $kategori['diatas_3_tahun']['nominal']);
    }

    public function test_get_aging_dividends_filters_by_months(): void
    {
        $olderThan12Months = $this->agingService->getAgingDividends(12);

        $this->assertCount(2, $olderThan12Months);
        $this->assertEquals(40000000.00, (float) $olderThan12Months->first()->nominal_dividen);
    }
}
