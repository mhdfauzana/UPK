<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PencairanSp2dRequest extends FormRequest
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
            'sp2d_nomor' => ['required', 'string', 'max:100'],
            'sp2d_tanggal' => ['required', 'date'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ];
    }
}
