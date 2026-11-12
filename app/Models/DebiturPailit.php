<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DebiturPailit extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'nama',
        'identitas',
        'alamat',
        'kontak',
        'keterangan',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'identitas' => 'encrypted',
        ];
    }

    public function perkaras(): HasMany
    {
        return $this->hasMany(Perkara::class, 'debitur_pailit_id');
    }
}
