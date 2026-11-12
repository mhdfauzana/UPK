<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ApprovalDecisionRequest extends FormRequest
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
            'approved' => ['required', 'boolean'],
            'catatan' => ['nullable', 'string', 'max:1000'],
            'alasan_penolakan' => ['required_if:approved,false', 'nullable', 'string', 'max:1000'],
        ];
    }
}
