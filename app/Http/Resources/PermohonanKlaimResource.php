<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\PermohonanKlaim;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin PermohonanKlaim
 */
class PermohonanKlaimResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nomor_tiket' => $this->nomor_tiket,
            'dividen_hak_id' => $this->dividen_hak_id,
            'kreditur' => [
                'id' => $this->kreditur?->id,
                'nama' => $this->kreditur?->nama,
                'nik_npwp' => $this->kreditur?->nik_npwp,
            ],
            'perkara' => [
                'id' => $this->perkara?->id,
                'nomor_register_niaga' => $this->perkara?->nomor_register_niaga,
            ],
            'pemohon' => [
                'nama' => $this->nama_pemohon,
                'nik' => $this->nik_pemohon,
                'hubungan' => [
                    'code' => $this->hubungan_pemohon->value,
                    'label' => $this->hubungan_pemohon->label(),
                ],
            ],
            'rekening' => [
                'bank' => $this->nama_bank,
                'nomor' => $this->nomor_rekening,
                'atas_nama' => $this->atas_nama_rekening,
            ],
            'nominal_diajukan' => (float) $this->nominal_diajukan,
            'status' => [
                'code' => $this->status->value,
                'label' => $this->status->label(),
            ],
            'dokumen' => [
                'file_ktp' => $this->file_ktp,
                'file_kk' => $this->file_kk,
                'file_surat_kuasa' => $this->file_surat_kuasa,
                'file_putusan' => $this->file_putusan,
                'file_buku_rekening' => $this->file_buku_rekening,
            ],
            'audit_tiers' => [
                'tahap_1_verifikator' => [
                    'user' => $this->verifikatorUser?->name,
                    'catatan' => $this->catatan_verifikator,
                    'at' => $this->verifikasi_at?->toIso8601String(),
                ],
                'tahap_2_kurator' => [
                    'user' => $this->kuratorUser?->name,
                    'catatan' => $this->catatan_kurator,
                    'at' => $this->validasi_kurator_at?->toIso8601String(),
                ],
                'tahap_3_pimpinan' => [
                    'user' => $this->pimpinanUser?->name,
                    'catatan' => $this->catatan_pimpinan,
                    'at' => $this->persetujuan_pimpinan_at?->toIso8601String(),
                ],
                'tahap_4_bendahara' => [
                    'user' => $this->bendaharaUser?->name,
                    'sp2d_nomor' => $this->sp2d_nomor,
                    'sp2d_tanggal' => $this->sp2d_tanggal?->toDateString(),
                    'at' => $this->dicairkan_at?->toIso8601String(),
                ],
                'penolakan' => [
                    'user' => $this->rejectedByUser?->name,
                    'alasan' => $this->alasan_penolakan,
                    'at' => $this->rejected_at?->toIso8601String(),
                ],
            ],
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
