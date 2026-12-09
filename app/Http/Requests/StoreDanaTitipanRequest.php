<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\JenisUpk;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDanaTitipanRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'jenis_upk' => ['required', Rule::enum(JenisUpk::class)],
            'nama_subjek_hukum' => ['required', 'string', 'max:255'],
            'asal_perolehan' => ['required', 'string', 'max:255'],
            'nominal' => ['required', 'numeric', 'min:0.01'],
            'tanggal_perolehan' => ['required', 'date'],
            'dasar_hukum' => ['required', 'string', 'max:255'],
            'batas_daluwarsa' => ['nullable', 'date'],
            'perkara_id' => ['nullable', 'exists:perkaras,id'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Custom attribute names for validation messages.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'jenis_upk' => 'Jenis Layanan UPK',
            'nama_subjek_hukum' => 'Nama Subjek Hukum UPK',
            'asal_perolehan' => 'Asal Perolehan',
            'nominal' => 'Nominal',
            'tanggal_perolehan' => 'Tanggal Perolehan',
            'dasar_hukum' => 'Dasar Hukum / Dokumen',
            'batas_daluwarsa' => 'Batas Daluwarsa',
            'perkara_id' => 'Perkara Terkait',
        ];
    }
}
