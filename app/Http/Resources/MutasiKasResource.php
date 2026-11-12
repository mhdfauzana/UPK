<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\MutasiKas;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin MutasiKas
 */
class MutasiKasResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'sub_buku_kas_upk_id' => $this->sub_buku_kas_upk_id,
            'jenis_mutasi' => [
                'code' => $this->jenis_mutasi->value,
                'label' => $this->jenis_mutasi->label(),
            ],
            'nominal' => (float) $this->nominal,
            'saldo_sebelumnya' => (float) $this->saldo_sebelumnya,
            'saldo_setelahnya' => (float) $this->saldo_setelahnya,
            'keterangan' => $this->keterangan,
            'referensi_voucher' => $this->referensi_voucher,
            'recorded_by' => $this->recordedByUser?->name,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
