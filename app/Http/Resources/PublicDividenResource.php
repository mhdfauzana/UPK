<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\DividenHak;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin DividenHak
 */
class PublicDividenResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'dividen_hak_id' => $this->id,
            'kreditur' => [
                'nama' => $this->kreditur?->nama,
                'nik_npwp_masked' => $this->kreditur?->masked_nik_npwp,
            ],
            'perkara' => [
                'id' => $this->perkara?->id,
                'nomor_register_niaga' => $this->perkara?->nomor_register_niaga,
                'debitur' => $this->perkara?->debiturPailit?->nama,
            ],
            'tahap_pembagian' => $this->tahap_pembagian,
            'nominal_dividen' => (float) $this->nominal_dividen,
            'is_claimed' => (bool) $this->is_claimed,
            'tanggal_penetapan' => $this->tanggal_penetapan?->toDateString(),
            'keterangan' => $this->keterangan,
        ];
    }
}
