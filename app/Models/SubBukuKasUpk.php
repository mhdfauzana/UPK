<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\SubKasStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SubBukuKasUpk extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'perkara_id',
        'nomor_rekening_virtual',
        'saldo_tersimpan',
        'tanggal_pembukuan',
        'status',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'saldo_tersimpan' => 'decimal:2',
            'tanggal_pembukuan' => 'date',
            'status' => SubKasStatus::class,
        ];
    }

    public function isActive(): bool
    {
        return $this->status === SubKasStatus::Aktif;
    }

    public function perkara(): BelongsTo
    {
        return $this->belongsTo(Perkara::class);
    }

    public function mutasiKases(): HasMany
    {
        return $this->hasMany(MutasiKas::class);
    }
}
