<?php

declare(strict_types=1);

namespace App\Services;

use App\DTOs\MutasiKasData;
use App\Enums\JenisMutasi;
use App\Enums\SubKasStatus;
use App\Exceptions\SaldoTidakMencukupiException;
use App\Exceptions\SubKasNotActiveException;
use App\Models\MutasiKas;
use App\Models\Perkara;
use App\Models\SubBukuKasUpk;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class BukuKasService
{
    public function __construct(public AuditLogService $auditLogService) {}

    /**
     * Create a new Sub Buku Kas UPK for a Perkara.
     */
    public function buatSubKas(Perkara $perkara, string $nomorRekeningVirtual, string $tanggalPembukuan): SubBukuKasUpk
    {
        return DB::transaction(function () use ($perkara, $nomorRekeningVirtual, $tanggalPembukuan): SubBukuKasUpk {
            $subKas = SubBukuKasUpk::create([
                'perkara_id' => $perkara->id,
                'nomor_rekening_virtual' => $nomorRekeningVirtual,
                'saldo_tersimpan' => 0.00,
                'tanggal_pembukuan' => $tanggalPembukuan,
                'status' => SubKasStatus::Aktif,
            ]);

            $this->auditLogService->log(
                action: 'SUB_KAS_DIBUAT',
                auditable: $subKas,
                newValues: [
                    'perkara_id' => $perkara->id,
                    'nomor_rekening_virtual' => $nomorRekeningVirtual,
                    'saldo_awal' => 0.00,
                ]
            );

            return $subKas;
        });
    }

    /**
     * Record cash mutation (Credit or Debit) with atomic balance update and audit log.
     *
     * @throws SubKasNotActiveException
     * @throws SaldoTidakMencukupiException
     */
    public function catatMutasi(MutasiKasData $data): MutasiKas
    {
        return DB::transaction(function () use ($data): MutasiKas {
            /** @var SubBukuKasUpk $subKas */
            $subKas = SubBukuKasUpk::where('id', $data->subBukuKasId)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $subKas->isActive()) {
                throw new SubKasNotActiveException($subKas->id, $subKas->status->value);
            }

            $saldoSebelumnya = (float) $subKas->saldo_tersimpan;

            if ($data->jenisMutasi === JenisMutasi::Debet) {
                if ($saldoSebelumnya < $data->nominal) {
                    throw new SaldoTidakMencukupiException(
                        sprintf(
                            'Saldo kas Rp %s tidak mencukupi untuk penarikan sebesar Rp %s.',
                            number_format($saldoSebelumnya, 2, ',', '.'),
                            number_format($data->nominal, 2, ',', '.')
                        )
                    );
                }

                $saldoSetelahnya = $saldoSebelumnya - $data->nominal;
            } else {
                $saldoSetelahnya = $saldoSebelumnya + $data->nominal;
            }

            $subKas->update([
                'saldo_tersimpan' => $saldoSetelahnya,
            ]);

            $mutasi = MutasiKas::create([
                'sub_buku_kas_upk_id' => $subKas->id,
                'perkara_id' => $subKas->perkara_id,
                'jenis_mutasi' => $data->jenisMutasi,
                'nominal' => $data->nominal,
                'saldo_sebelumnya' => $saldoSebelumnya,
                'saldo_setelahnya' => $saldoSetelahnya,
                'keterangan' => $data->keterangan,
                'referensi_voucher' => $data->referensiVoucher,
                'recorded_by_user_id' => $data->userId,
            ]);

            $this->auditLogService->log(
                action: 'MUTASI_KAS_'.$data->jenisMutasi->value,
                auditable: $mutasi,
                oldValues: ['saldo' => $saldoSebelumnya],
                newValues: [
                    'saldo' => $saldoSetelahnya,
                    'nominal' => $data->nominal,
                    'referensi_voucher' => $data->referensiVoucher,
                ],
                userId: $data->userId
            );

            return $mutasi;
        });
    }

    /**
     * Get current balance of a Sub Kas UPK.
     */
    public function getSaldo(int $subKasId): float
    {
        return (float) SubBukuKasUpk::where('id', $subKasId)->value('saldo_tersimpan');
    }

    /**
     * Get paginated mutation history for a sub-kas.
     *
     * @return LengthAwarePaginator<MutasiKas>
     */
    public function getMutasiHistory(int $subKasId, int $perPage = 20): LengthAwarePaginator
    {
        return MutasiKas::where('sub_buku_kas_upk_id', $subKasId)
            ->with('recordedByUser')
            ->latest('id')
            ->paginate($perPage);
    }
}
