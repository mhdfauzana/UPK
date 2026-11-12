<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\JenisMutasi;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class StoreMutasiRequest extends FormRequest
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
            'sub_buku_kas_upk_id' => ['required', 'integer', 'exists:sub_buku_kas_upks,id'],
            'jenis_mutasi' => ['required', new Enum(JenisMutasi::class)],
            'nominal' => ['required', 'numeric', 'gt:0'],
            'keterangan' => ['required', 'string', 'max:500'],
            'referensi_voucher' => ['nullable', 'string', 'max:100'],
        ];
    }
}
