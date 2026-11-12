<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\SubBukuKasUpk;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin SubBukuKasUpk
 */
class SubBukuKasResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'perkara' => [
                'id' => $this->perkara?->id,
                'nomor_register_niaga' => $this->perkara?->nomor_register_niaga,
                'debitur' => $this->perkara?->debiturPailit?->nama,
            ],
            'nomor_rekening_virtual' => $this->nomor_rekening_virtual,
            'saldo_tersimpan' => (float) $this->saldo_tersimpan,
            'tanggal_pembukuan' => $this->tanggal_pembukuan?->toDateString(),
            'status' => [
                'code' => $this->status->value,
                'label' => $this->status->label(),
            ],
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
