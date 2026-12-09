<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InquiryNikRequest extends FormRequest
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
            'nama' => ['required_without:nik_npwp', 'nullable', 'string', 'min:2', 'max:150'],
            'nik_npwp' => ['required_without:nama', 'nullable', 'string', 'min:10', 'max:25'],
        ];
    }
}
