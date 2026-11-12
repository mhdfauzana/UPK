<?php

declare(strict_types=1);

namespace App\Services;

use App\DTOs\ApprovalDecisionData;
use App\DTOs\MutasiKasData;
use App\DTOs\PengajuanKlaimData;
use App\Enums\JenisMutasi;
use App\Enums\KlaimStatus;
use App\Exceptions\DividenSudahDiklaimException;
use App\Exceptions\InvalidKlaimStatusTransitionException;
use App\Models\DividenHak;
use App\Models\PermohonanKlaim;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class KlaimApprovalService
{
    public function __construct(
        public BukuKasService $bukuKasService,
        public AuditLogService $auditLogService
    ) {}

    /**
     * Submit a new claim for dividend / UPK allocation by creditor or legal proxy.
     *
     * @throws DividenSudahDiklaimException
     */
    public function ajukanKlaim(PengajuanKlaimData $data): PermohonanKlaim
    {
        return DB::transaction(function () use ($data): PermohonanKlaim {
            /** @var DividenHak $dividen */
            $dividen = DividenHak::where('id', $data->dividenHakId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($dividen->is_claimed) {
                throw new DividenSudahDiklaimException($dividen->id);
            }

            $hasActiveClaim = PermohonanKlaim::where('dividen_hak_id', $dividen->id)
                ->where('status', '!=', KlaimStatus::Ditolak->value)
                ->exists();

            if ($hasActiveClaim) {
                throw new DividenSudahDiklaimException($dividen->id);
            }

            $nomorTiket = PermohonanKlaim::generateNomorTiket();

            $klaim = PermohonanKlaim::create([
                'nomor_tiket' => $nomorTiket,
                'dividen_hak_id' => $dividen->id,
                'kreditur_id' => $dividen->kreditur_id,
                'perkara_id' => $dividen->perkara_id,
                'nama_pemohon' => $data->namaPemohon,
                'nik_pemohon' => $data->nikPemohon,
                'hubungan_pemohon' => $data->hubunganPemohon,
                'nama_bank' => $data->namaBank,
                'nomor_rekening' => $data->nomorRekening,
                'atas_nama_rekening' => $data->atasNamaRekening,
                'nominal_diajukan' => (float) $dividen->nominal_dividen,
                'status' => KlaimStatus::Diajukan,
                'file_ktp' => $data->fileKtp,
                'file_kk' => $data->fileKk,
                'file_surat_kuasa' => $data->fileSuratKuasa,
                'file_putusan' => $data->filePutusan,
                'file_buku_rekening' => $data->fileBukuRekening,
            ]);

            $this->auditLogService->log(
                action: 'KLAIM_DIAJUKAN',
                auditable: $klaim,
                newValues: [
                    'nomor_tiket' => $nomorTiket,
                    'dividen_hak_id' => $dividen->id,
                    'nominal_diajukan' => (float) $dividen->nominal_dividen,
                ]
            );

            return $klaim;
        });
    }

    /**
     * Tier 1 Approval: Verification of documents by Verifikator staff.
     *
     * @throws InvalidKlaimStatusTransitionException
     */
    public function verifikasiBerkas(PermohonanKlaim $klaim, ApprovalDecisionData $decision): PermohonanKlaim
    {
        if ($klaim->status !== KlaimStatus::Diajukan) {
            throw new InvalidKlaimStatusTransitionException(
                $klaim->status,
                $decision->approved ? KlaimStatus::VerifikasiBerkas : KlaimStatus::Ditolak,
                'Verifikasi berkas hanya dapat diproses untuk permohonan berstatus diajukan.'
            );
        }

        if (! $decision->approved) {
            return $this->tolakKlaim($klaim, $decision, 'Ditolak pada tahap verifikasi kelengkapan berkas.');
        }

        $klaim->update([
            'status' => KlaimStatus::VerifikasiBerkas,
            'catatan_verifikator' => $decision->catatan,
            'verifikator_user_id' => $decision->userId,
            'verifikasi_at' => Carbon::now(),
        ]);

        $this->auditLogService->log(
            action: 'KLAIM_VERIFIKASI_BERKAS_APPROVED',
            auditable: $klaim,
            newValues: [
                'status' => KlaimStatus::VerifikasiBerkas->value,
                'catatan' => $decision->catatan,
            ],
            userId: $decision->userId
        );

        return $klaim;
    }

    /**
     * Tier 2 Approval: Legal validation by Kurator.
     *
     * @throws InvalidKlaimStatusTransitionException
     */
    public function validasiKurator(PermohonanKlaim $klaim, ApprovalDecisionData $decision): PermohonanKlaim
    {
        if ($klaim->status !== KlaimStatus::VerifikasiBerkas) {
            throw new InvalidKlaimStatusTransitionException(
                $klaim->status,
                $decision->approved ? KlaimStatus::ValidasiKurator : KlaimStatus::Ditolak,
                'Validasi kurator hanya dapat diproses setelah lolos verifikasi berkas.'
            );
        }

        if (! $decision->approved) {
            return $this->tolakKlaim($klaim, $decision, 'Ditolak pada tahap validasi hak oleh kurator.');
        }

        $klaim->update([
            'status' => KlaimStatus::ValidasiKurator,
            'catatan_kurator' => $decision->catatan,
            'kurator_user_id' => $decision->userId,
            'validasi_kurator_at' => Carbon::now(),
        ]);

        $this->auditLogService->log(
            action: 'KLAIM_VALIDASI_KURATOR_APPROVED',
            auditable: $klaim,
            newValues: [
                'status' => KlaimStatus::ValidasiKurator->value,
                'catatan' => $decision->catatan,
            ],
            userId: $decision->userId
        );

        return $klaim;
    }

    /**
     * Tier 3 Approval: Authorisation by Pimpinan / Pengawas.
     *
     * @throws InvalidKlaimStatusTransitionException
     */
    public function setujuiPimpinan(PermohonanKlaim $klaim, ApprovalDecisionData $decision): PermohonanKlaim
    {
        if ($klaim->status !== KlaimStatus::ValidasiKurator) {
            throw new InvalidKlaimStatusTransitionException(
                $klaim->status,
                $decision->approved ? KlaimStatus::DisetujuiPimpinan : KlaimStatus::Ditolak,
                'Persetujuan pimpinan hanya dapat diproses setelah permohonan divalidasi oleh kurator.'
            );
        }

        if (! $decision->approved) {
            return $this->tolakKlaim($klaim, $decision, 'Ditolak pada tahap persetujuan pimpinan/pengawas.');
        }

        $klaim->update([
            'status' => KlaimStatus::DisetujuiPimpinan,
            'catatan_pimpinan' => $decision->catatan,
            'pimpinan_user_id' => $decision->userId,
            'persetujuan_pimpinan_at' => Carbon::now(),
        ]);

        $this->auditLogService->log(
            action: 'KLAIM_DISETUJUI_PIMPINAN',
            auditable: $klaim,
            newValues: [
                'status' => KlaimStatus::DisetujuiPimpinan->value,
                'catatan' => $decision->catatan,
            ],
            userId: $decision->userId
        );

        return $klaim;
    }

    /**
     * Tier 4 Execution: SP2D issuance and fund disbursement by Bendahara.
     *
     * @throws InvalidKlaimStatusTransitionException
     */
    public function cairkanDana(PermohonanKlaim $klaim, ApprovalDecisionData $decision): PermohonanKlaim
    {
        if ($klaim->status !== KlaimStatus::DisetujuiPimpinan) {
            throw new InvalidKlaimStatusTransitionException(
                $klaim->status,
                KlaimStatus::Dicairkan,
                'Pencairan dana hanya dapat diproses setelah permohonan disetujui pimpinan.'
            );
        }

        return DB::transaction(function () use ($klaim, $decision): PermohonanKlaim {
            $klaim->loadMissing(['perkara.subBukuKasUpk', 'dividenHak']);

            $subKas = $klaim->perkara->subBukuKasUpk;
            if (! $subKas) {
                throw new InvalidKlaimStatusTransitionException(
                    $klaim->status,
                    KlaimStatus::Dicairkan,
                    'Sub-buku kas UPK untuk perkara ini belum dibentuk.'
                );
            }

            $sp2dNomor = $decision->sp2dNomor ?? ('SP2D/'.date('Ym').'/'.$klaim->id);
            $sp2dTanggal = $decision->sp2dTanggal ?? date('Y-m-d');

            // Record Debit cash mutation in UPK sub-account
            $this->bukuKasService->catatMutasi(new MutasiKasData(
                subBukuKasId: $subKas->id,
                jenisMutasi: JenisMutasi::Debet,
                nominal: (float) $klaim->nominal_diajukan,
                keterangan: sprintf(
                    'Pencairan klaim hak UPK tiket %s (Kreditur: %s) via %s rek. %s a.n %s [SP2D: %s]',
                    $klaim->nomor_tiket,
                    $klaim->kreditur->nama ?? 'N/A',
                    $klaim->nama_bank,
                    $klaim->masked_nomor_rekening,
                    $klaim->atas_nama_rekening,
                    $sp2dNomor
                ),
                referensiVoucher: $sp2dNomor,
                userId: $decision->userId
            ));

            // Mark dividend as claimed
            $klaim->dividenHak->update([
                'is_claimed' => true,
            ]);

            // Update Claim status to Dicairkan
            $klaim->update([
                'status' => KlaimStatus::Dicairkan,
                'sp2d_nomor' => $sp2dNomor,
                'sp2d_tanggal' => $sp2dTanggal,
                'bendahara_user_id' => $decision->userId,
                'dicairkan_at' => Carbon::now(),
            ]);

            $this->auditLogService->log(
                action: 'KLAIM_DICAIRKAN_SP2D',
                auditable: $klaim,
                newValues: [
                    'status' => KlaimStatus::Dicairkan->value,
                    'sp2d_nomor' => $sp2dNomor,
                    'sp2d_tanggal' => $sp2dTanggal,
                    'nominal' => (float) $klaim->nominal_diajukan,
                ],
                userId: $decision->userId
            );

            return $klaim;
        });
    }

    /**
     * Reject claim at any active approval tier.
     *
     * @throws InvalidKlaimStatusTransitionException
     */
    public function tolakKlaim(
        PermohonanKlaim $klaim,
        ApprovalDecisionData $decision,
        ?string $defaultAlasan = null
    ): PermohonanKlaim {
        if ($klaim->status->isFinal()) {
            throw new InvalidKlaimStatusTransitionException(
                $klaim->status,
                KlaimStatus::Ditolak,
                'Permohonan klaim yang sudah berstatus final (dicairkan/ditolak) tidak dapat diubah statusnya.'
            );
        }

        $alasan = $decision->alasanPenolakan ?? $defaultAlasan ?? 'Permohonan tidak memenuhi persyaratan.';

        $klaim->update([
            'status' => KlaimStatus::Ditolak,
            'alasan_penolakan' => $alasan,
            'rejected_by_user_id' => $decision->userId,
            'rejected_at' => Carbon::now(),
        ]);

        $this->auditLogService->log(
            action: 'KLAIM_DITOLAK',
            auditable: $klaim,
            newValues: [
                'status' => KlaimStatus::Ditolak->value,
                'alasan' => $alasan,
            ],
            userId: $decision->userId
        );

        return $klaim;
    }
}
