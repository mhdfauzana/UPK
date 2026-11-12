<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Perkara;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Perkara
 */
class PublicPerkaraResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nomor_register_niaga' => $this->nomor_register_niaga,
            'debitur' => [
                'nama' => $this->debiturPailit?->nama,
            ],
            'pengadilan_niaga' => $this->pengadilan_niaga,
            'tanggal_putusan_pailit' => $this->tanggal_putusan_pailit?->toDateString(),
            'status' => [
                'code' => $this->status->value,
                'label' => $this->status->label(),
            ],
            'kurator' => $this->kurator?->name,
            'deskripsi' => $this->deskripsi,
            'agenda_sidang' => $this->agenda_sidang ?? [],
            'pengumuman_resmi' => $this->pengumuman_resmi,
        ];
    }
}
