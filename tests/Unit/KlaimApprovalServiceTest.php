<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\DTOs\ApprovalDecisionData;
use App\DTOs\MutasiKasData;
use App\DTOs\PengajuanKlaimData;
use App\Enums\HubunganPemohon;
use App\Enums\JenisKreditur;
use App\Enums\JenisMutasi;
use App\Enums\KlaimStatus;
use App\Enums\PerkaraStatus;
use App\Enums\TagihanStatus;
use App\Enums\UserRole;
use App\Exceptions\DividenSudahDiklaimException;
use App\Exceptions\InvalidKlaimStatusTransitionException;
use App\Models\DaftarTagihan;
use App\Models\DebiturPailit;
use App\Models\DividenHak;
use App\Models\Kreditur;
use App\Models\Perkara;
use App\Models\User;
use App\Services\AuditLogService;
use App\Services\BukuKasService;
use App\Services\KlaimApprovalService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KlaimApprovalServiceTest extends TestCase
{
    use RefreshDatabase;

    private KlaimApprovalService $approvalService;

    private BukuKasService $bukuKasService;

    private DividenHak $dividen;

    private Perkara $perkara;

    private User $verifikator;

    private User $kurator;

    private User $pimpinan;

    private User $bendahara;

    protected function setUp(): void
    {
        parent::setUp();

        $auditService = new AuditLogService;
        $this->bukuKasService = new BukuKasService($auditService);
        $this->approvalService = new KlaimApprovalService($this->bukuKasService, $auditService);

        $this->verifikator = User::factory()->create(['role' => UserRole::Verifikator]);
        $this->kurator = User::factory()->create(['role' => UserRole::Kurator]);
        $this->pimpinan = User::factory()->create(['role' => UserRole::Pimpinan]);
        $this->bendahara = User::factory()->create(['role' => UserRole::Bendahara]);

        $debitur = DebiturPailit::create(['nama' => 'PT Debitur Sentosa']);
        $this->perkara = Perkara::create([
            'nomor_register_niaga' => '10/Pdt.Sus-Pailit/2026/PN.Niaga.Sby',
            'debitur_pailit_id' => $debitur->id,
            'pengadilan_niaga' => 'Pengadilan Niaga Surabaya',
            'tanggal_putusan_pailit' => '2026-02-01',
            'status' => PerkaraStatus::Pemberesan,
            'kurator_id' => $this->kurator->id,
        ]);

        // Create UPK sub-account and deposit 100M
        $subKas = $this->bukuKasService->buatSubKas($this->perkara, 'UPK-SBY-001', '2026-02-01');
        $this->bukuKasService->catatMutasi(new MutasiKasData(
            subBukuKasId: $subKas->id,
            jenisMutasi: JenisMutasi::Kredit,
            nominal: 100000000.00,
            keterangan: 'Setoran Dana Pemberesan Boedel'
        ));

        $kreditur = Kreditur::create([
            'perkara_id' => $this->perkara->id,
            'nama' => 'Budi Santoso',
            'nik_npwp' => '3171012345678901',
        ]);

        $tagihan = DaftarTagihan::create([
            'kreditur_id' => $kreditur->id,
            'perkara_id' => $this->perkara->id,
            'jenis_kreditur' => JenisKreditur::Konkuren,
            'nominal_tagihan' => 50000000.00,
            'nominal_diakui' => 50000000.00,
            'status' => TagihanStatus::Diakui,
        ]);

        $this->dividen = DividenHak::create([
            'daftar_tagihan_id' => $tagihan->id,
            'kreditur_id' => $kreditur->id,
            'perkara_id' => $this->perkara->id,
            'tahap_pembagian' => 1,
            'nominal_dividen' => 25000000.00,
            'is_claimed' => false,
            'tanggal_penetapan' => '2026-03-01',
        ]);
    }

    public function test_ajukan_klaim_creates_valid_ticket_in_diajukan_status(): void
    {
        $klaim = $this->approvalService->ajukanKlaim(new PengajuanKlaimData(
            dividenHakId: $this->dividen->id,
            namaPemohon: 'Budi Santoso',
            nikPemohon: '3171012345678901',
            hubunganPemohon: HubunganPemohon::DiriSendiri,
            namaBank: 'Bank Mandiri',
            nomorRekening: '1230009876543',
            atasNamaRekening: 'Budi Santoso'
        ));

        $this->assertStringStartsWith('CLM-', $klaim->nomor_tiket);
        $this->assertEquals(KlaimStatus::Diajukan, $klaim->status);
        $this->assertEquals(25000000.00, $klaim->nominal_diajukan);
    }

    public function test_ajukan_klaim_duplicate_fails(): void
    {
        $data = new PengajuanKlaimData(
            dividenHakId: $this->dividen->id,
            namaPemohon: 'Budi Santoso',
            nikPemohon: '3171012345678901',
            hubunganPemohon: HubunganPemohon::DiriSendiri,
            namaBank: 'Bank Mandiri',
            nomorRekening: '1230009876543',
            atasNamaRekening: 'Budi Santoso'
        );

        // First submission succeeds
        $this->approvalService->ajukanKlaim($data);

        // Second submission should throw exception
        $this->expectException(DividenSudahDiklaimException::class);
        $this->approvalService->ajukanKlaim($data);
    }

    public function test_full_four_tier_approval_workflow_and_fund_disbursement(): void
    {
        // 1. Submit claim
        $klaim = $this->approvalService->ajukanKlaim(new PengajuanKlaimData(
            dividenHakId: $this->dividen->id,
            namaPemohon: 'Budi Santoso',
            nikPemohon: '3171012345678901',
            hubunganPemohon: HubunganPemohon::DiriSendiri,
            namaBank: 'Bank Mandiri',
            nomorRekening: '1230009876543',
            atasNamaRekening: 'Budi Santoso'
        ));

        // 2. Tier 1: Verifikator verifies documents
        $klaim = $this->approvalService->verifikasiBerkas($klaim, new ApprovalDecisionData(
            approved: true,
            userId: $this->verifikator->id,
            catatan: 'Dokumen KTP dan buku rekening terverifikasi valid.'
        ));
        $this->assertEquals(KlaimStatus::VerifikasiBerkas, $klaim->status);
        $this->assertNotNull($klaim->verifikasi_at);

        // 3. Tier 2: Kurator validates legal rights
        $klaim = $this->approvalService->validasiKurator($klaim, new ApprovalDecisionData(
            approved: true,
            userId: $this->kurator->id,
            catatan: 'Kreditur sah sesuai daftar tagihan yang diakui.'
        ));
        $this->assertEquals(KlaimStatus::ValidasiKurator, $klaim->status);
        $this->assertNotNull($klaim->validasi_kurator_at);

        // 4. Tier 3: Pimpinan authorizes disbursement
        $klaim = $this->approvalService->setujuiPimpinan($klaim, new ApprovalDecisionData(
            approved: true,
            userId: $this->pimpinan->id,
            catatan: 'Disetujui untuk dicairkan oleh bendahara.'
        ));
        $this->assertEquals(KlaimStatus::DisetujuiPimpinan, $klaim->status);
        $this->assertNotNull($klaim->persetujuan_pimpinan_at);

        // 5. Tier 4: Bendahara issues SP2D and disburses funds
        $klaim = $this->approvalService->cairkanDana($klaim, new ApprovalDecisionData(
            approved: true,
            userId: $this->bendahara->id,
            sp2dNomor: 'SP2D/202603/001',
            sp2dTanggal: '2026-03-05'
        ));

        $this->assertEquals(KlaimStatus::Dicairkan, $klaim->status);
        $this->assertEquals('SP2D/202603/001', $klaim->sp2d_nomor);
        $this->assertNotNull($klaim->dicairkan_at);

        // Verify dividend marked as claimed
        $this->dividen->refresh();
        $this->assertTrue($this->dividen->is_claimed);

        // Verify sub-kas balance reduced by 25M (from 100M to 75M)
        $subKas = $this->perkara->subBukuKasUpk;
        $this->assertEquals(75000000.00, $this->bukuKasService->getSaldo($subKas->id));

        // Verify debit mutation was recorded with SP2D reference
        $this->assertDatabaseHas('mutasi_kases', [
            'sub_buku_kas_upk_id' => $subKas->id,
            'jenis_mutasi' => JenisMutasi::Debet->value,
            'nominal' => 25000000.00,
            'referensi_voucher' => 'SP2D/202603/001',
        ]);
    }

    public function test_tier_skipping_is_prevented(): void
    {
        $klaim = $this->approvalService->ajukanKlaim(new PengajuanKlaimData(
            dividenHakId: $this->dividen->id,
            namaPemohon: 'Budi Santoso',
            nikPemohon: '3171012345678901',
            hubunganPemohon: HubunganPemohon::DiriSendiri,
            namaBank: 'Bank Mandiri',
            nomorRekening: '1230009876543',
            atasNamaRekening: 'Budi Santoso'
        ));

        // Attempting to jump directly to Pimpinan or Bendahara should fail
        $this->expectException(InvalidKlaimStatusTransitionException::class);

        $this->approvalService->setujuiPimpinan($klaim, new ApprovalDecisionData(
            approved: true,
            userId: $this->pimpinan->id
        ));
    }

    public function test_rejection_at_tier_2_sets_ditolak_status(): void
    {
        $klaim = $this->approvalService->ajukanKlaim(new PengajuanKlaimData(
            dividenHakId: $this->dividen->id,
            namaPemohon: 'Budi Santoso',
            nikPemohon: '3171012345678901',
            hubunganPemohon: HubunganPemohon::DiriSendiri,
            namaBank: 'Bank Mandiri',
            nomorRekening: '1230009876543',
            atasNamaRekening: 'Budi Santoso'
        ));

        // Tier 1 passes
        $this->approvalService->verifikasiBerkas($klaim, new ApprovalDecisionData(
            approved: true,
            userId: $this->verifikator->id
        ));

        // Tier 2 rejected by Kurator
        $rejectedKlaim = $this->approvalService->validasiKurator($klaim, new ApprovalDecisionData(
            approved: false,
            userId: $this->kurator->id,
            alasanPenolakan: 'Nama pemohon tidak sesuai dengan putusan pembagian piutang.'
        ));

        $this->assertEquals(KlaimStatus::Ditolak, $rejectedKlaim->status);
        $this->assertEquals('Nama pemohon tidak sesuai dengan putusan pembagian piutang.', $rejectedKlaim->alasan_penolakan);
        $this->assertTrue($rejectedKlaim->status->isFinal());
    }
}
