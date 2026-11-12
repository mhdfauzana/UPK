<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\HubunganPemohon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class PengajuanKlaimRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'dividen_hak_id' => ['required', 'integer', 'exists:dividen_haks,id'],
            'nama_pemohon' => ['required', 'string', 'max:255'],
            'nik_pemohon' => ['required', 'string', 'min:16', 'max:20'],
            'hubungan_pemohon' => ['required', new Enum(HubunganPemohon::class)],
            'nama_bank' => ['required', 'string', 'max:100'],
            'nomor_rekening' => ['required', 'string', 'min:5', 'max:50'],
            'atas_nama_rekening' => ['required', 'string', 'max:255'],
            'file_ktp' => ['nullable', 'string'],
            'file_kk' => ['nullable', 'string'],
            'file_surat_kuasa' => ['nullable', 'string'],
            'file_putusan' => ['nullable', 'string'],
            'file_buku_rekening' => ['nullable', 'string'],
        ];
    }
}
