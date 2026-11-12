<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DividenHak extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'daftar_tagihan_id',
        'kreditur_id',
        'perkara_id',
        'tahap_pembagian',
        'nominal_dividen',
        'is_claimed',
        'tanggal_penetapan',
        'keterangan',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'nominal_dividen' => 'decimal:2',
            'is_claimed' => 'boolean',
            'tanggal_penetapan' => 'date',
            'tahap_pembagian' => 'integer',
        ];
    }

    /**
     * Scope for unclaimed dividends.
     *
     * @param  Builder<DividenHak>  $query
     * @return Builder<DividenHak>
     */
    public function scopeUnclaimed(Builder $query): Builder
    {
        return $query->where('is_claimed', false);
    }

    public function daftarTagihan(): BelongsTo
    {
        return $this->belongsTo(DaftarTagihan::class);
    }

    public function kreditur(): BelongsTo
    {
        return $this->belongsTo(Kreditur::class);
    }

    public function perkara(): BelongsTo
    {
        return $this->belongsTo(Perkara::class);
    }

    public function permohonanKlaims(): HasMany
    {
        return $this->hasMany(PermohonanKlaim::class);
    }
}
