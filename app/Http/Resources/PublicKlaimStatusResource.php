<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Enums\KlaimStatus;
use App\Models\PermohonanKlaim;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin PermohonanKlaim
 */
class PublicKlaimStatusResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $step = match ($this->status) {
            KlaimStatus::Diajukan => 1,
            KlaimStatus::VerifikasiBerkas => 2,
            KlaimStatus::ValidasiKurator => 3,
            KlaimStatus::DisetujuiPimpinan => 4,
            KlaimStatus::Dicairkan => 5,
            KlaimStatus::Ditolak => 0,
        };

        return [
            'nomor_tiket' => $this->nomor_tiket,
            'status' => [
                'code' => $this->status->value,
                'label' => $this->status->label(),
                'step' => $step,
                'total_steps' => 4,
            ],
            'pemohon' => [
                'nama' => $this->nama_pemohon,
                'nik_masked' => $this->masked_nik_pemohon,
                'hubungan' => $this->hubungan_pemohon->label(),
            ],
            'rekening_tujuan' => [
                'bank' => $this->nama_bank,
                'nomor_masked' => $this->masked_nomor_rekening,
                'atas_nama' => $this->atas_nama_rekening,
            ],
            'nominal' => (float) $this->nominal_diajukan,
            'perkara' => [
                'nomor_register_niaga' => $this->perkara?->nomor_register_niaga,
            ],
            'pencairan' => $this->status === KlaimStatus::Dicairkan ? [
                'sp2d_nomor' => $this->sp2d_nomor,
                'sp2d_tanggal' => $this->sp2d_tanggal?->toDateString(),
            ] : null,
            'alasan_penolakan' => $this->status === KlaimStatus::Ditolak ? $this->alasan_penolakan : null,
            'tanggal_pengajuan' => $this->created_at?->toIso8601String(),
        ];
    }
}
