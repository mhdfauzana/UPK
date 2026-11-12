<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\DTOs\MutasiKasData;
use App\Enums\JenisMutasi;
use App\Enums\PerkaraStatus;
use App\Enums\SubKasStatus;
use App\Exceptions\SaldoTidakMencukupiException;
use App\Exceptions\SubKasNotActiveException;
use App\Models\DebiturPailit;
use App\Models\Perkara;
use App\Models\SubBukuKasUpk;
use App\Services\AuditLogService;
use App\Services\BukuKasService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BukuKasServiceTest extends TestCase
{
    use RefreshDatabase;

    private BukuKasService $bukuKasService;

    private Perkara $perkara;

    protected function setUp(): void
    {
        parent::setUp();

        $this->bukuKasService = new BukuKasService(new AuditLogService);

        $debitur = DebiturPailit::create([
            'nama' => 'PT Maju Bersama Pailit',
            'identitas' => '01.234.567.8-012.000',
        ]);

        $this->perkara = Perkara::create([
            'nomor_register_niaga' => '01/Pdt.Sus-Pailit/2026/PN.Niaga.Jkt.Pst',
            'debitur_pailit_id' => $debitur->id,
            'pengadilan_niaga' => 'Pengadilan Niaga Jakarta Pusat',
            'tanggal_putusan_pailit' => '2026-01-15',
            'status' => PerkaraStatus::Pemberesan,
        ]);
    }

    public function test_buat_sub_kas_creates_active_account_with_zero_balance(): void
    {
        $subKas = $this->bukuKasService->buatSubKas(
            perkara: $this->perkara,
            nomorRekeningVirtual: 'UPK-000001',
            tanggalPembukuan: '2026-01-15'
        );

        $this->assertInstanceOf(SubBukuKasUpk::class, $subKas);
        $this->assertEquals(0.00, $subKas->saldo_tersimpan);
        $this->assertEquals(SubKasStatus::Aktif, $subKas->status);
        $this->assertTrue($subKas->isActive());

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'SUB_KAS_DIBUAT',
            'auditable_id' => $subKas->id,
        ]);
    }

    public function test_catat_mutasi_kredit_increases_balance_and_records_audit(): void
    {
        $subKas = $this->bukuKasService->buatSubKas($this->perkara, 'UPK-000001', '2026-01-15');

        $mutasi = $this->bukuKasService->catatMutasi(new MutasiKasData(
            subBukuKasId: $subKas->id,
            jenisMutasi: JenisMutasi::Kredit,
            nominal: 500000000.00,
            keterangan: 'Penyetoran hasil lelang aset boedel pailit tahap I',
            referensiVoucher: 'LELANG-001'
        ));

        $this->assertEquals(0.00, $mutasi->saldo_sebelumnya);
        $this->assertEquals(500000000.00, $mutasi->saldo_setelahnya);
        $this->assertEquals(500000000.00, $this->bukuKasService->getSaldo($subKas->id));

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'MUTASI_KAS_KREDIT',
            'auditable_id' => $mutasi->id,
        ]);
    }

    public function test_catat_mutasi_debet_decreases_balance(): void
    {
        $subKas = $this->bukuKasService->buatSubKas($this->perkara, 'UPK-000001', '2026-01-15');

        // Deposit 100M first
        $this->bukuKasService->catatMutasi(new MutasiKasData(
            subBukuKasId: $subKas->id,
            jenisMutasi: JenisMutasi::Kredit,
            nominal: 100000000.00,
            keterangan: 'Setoran Kas UPK'
        ));

        // Withdraw 30M
        $mutasiDebet = $this->bukuKasService->catatMutasi(new MutasiKasData(
            subBukuKasId: $subKas->id,
            jenisMutasi: JenisMutasi::Debet,
            nominal: 30000000.00,
            keterangan: 'Pencairan Hak Kreditur Konkuren',
            referensiVoucher: 'SP2D-001'
        ));

        $this->assertEquals(100000000.00, $mutasiDebet->saldo_sebelumnya);
        $this->assertEquals(70000000.00, $mutasiDebet->saldo_setelahnya);
        $this->assertEquals(70000000.00, $this->bukuKasService->getSaldo($subKas->id));
    }

    public function test_catat_mutasi_debet_fails_when_balance_insufficient(): void
    {
        $subKas = $this->bukuKasService->buatSubKas($this->perkara, 'UPK-000001', '2026-01-15');

        $this->expectException(SaldoTidakMencukupiException::class);

        $this->bukuKasService->catatMutasi(new MutasiKasData(
            subBukuKasId: $subKas->id,
            jenisMutasi: JenisMutasi::Debet,
            nominal: 10000000.00,
            keterangan: 'Penarikan melebihi saldo'
        ));
    }

    public function test_catat_mutasi_fails_when_sub_kas_not_active(): void
    {
        $subKas = $this->bukuKasService->buatSubKas($this->perkara, 'UPK-000001', '2026-01-15');
        $subKas->update(['status' => SubKasStatus::Dibekukan]);

        $this->expectException(SubKasNotActiveException::class);

        $this->bukuKasService->catatMutasi(new MutasiKasData(
            subBukuKasId: $subKas->id,
            jenisMutasi: JenisMutasi::Kredit,
            nominal: 10000000.00,
            keterangan: 'Setoran ke kas beku'
        ));
    }
}
