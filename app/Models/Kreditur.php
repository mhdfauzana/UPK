<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kreditur extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'perkara_id',
        'nama',
        'nik_npwp',
        'nik_npwp_hash',
        'alamat',
        'telepon',
        'email',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'nik_npwp' => 'encrypted',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Kreditur $kreditur): void {
            if ($kreditur->nik_npwp && empty($kreditur->nik_npwp_hash)) {
                $kreditur->nik_npwp_hash = hash('sha256', (string) $kreditur->nik_npwp);
            }
        });
    }

    /**
     * Helper to compute deterministic hash for searching.
     */
    public static function hashNikNpwp(string $nikNpwp): string
    {
        return hash('sha256', trim($nikNpwp));
    }

    /**
     * Masked NIK / NPWP for public view to comply with PDP regulations.
     *
     * @return Attribute<string, never>
     */
    protected function maskedNikNpwp(): Attribute
    {
        return Attribute::make(
            get: function (): string {
                $value = (string) $this->nik_npwp;
                $len = strlen($value);
                if ($len <= 6) {
                    return str_repeat('*', $len);
                }

                $prefix = substr($value, 0, 4);
                $suffix = substr($value, -2);
                $mask = str_repeat('*', max(4, $len - 6));

                return $prefix.$mask.$suffix;
            }
        );
    }

    public function perkara(): BelongsTo
    {
        return $this->belongsTo(Perkara::class);
    }

    public function daftarTagihans(): HasMany
    {
        return $this->hasMany(DaftarTagihan::class);
    }

    public function dividenHaks(): HasMany
    {
        return $this->hasMany(DividenHak::class);
    }

    public function permohonanKlaims(): HasMany
    {
        return $this->hasMany(PermohonanKlaim::class);
    }
}
