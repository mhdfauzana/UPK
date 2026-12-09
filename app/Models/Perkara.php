<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\PerkaraStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Perkara extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'nomor_register_niaga',
        'debitur_pailit_id',
        'pengadilan_niaga',
        'tanggal_putusan_pailit',
        'status',
        'catatan_status',
        'status_diperbarui_pada',
        'kurator_id',
        'deskripsi',
        'agenda_sidang',
        'aset_lelang',
        'pengumuman_resmi',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_putusan_pailit' => 'date',
            'status' => PerkaraStatus::class,
            'status_diperbarui_pada' => 'datetime',
            'agenda_sidang' => 'array',
            'aset_lelang' => 'array',
        ];
    }

    public function debiturPailit(): BelongsTo
    {
        return $this->belongsTo(DebiturPailit::class, 'debitur_pailit_id');
    }

    public function kurator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kurator_id');
    }

    public function krediturs(): HasMany
    {
        return $this->hasMany(Kreditur::class);
    }

    public function daftarTagihans(): HasMany
    {
        return $this->hasMany(DaftarTagihan::class);
    }

    public function dividenHaks(): HasMany
    {
        return $this->hasMany(DividenHak::class);
    }

    public function subBukuKasUpk(): HasOne
    {
        return $this->hasOne(SubBukuKasUpk::class);
    }

    public function mutasiKases(): HasMany
    {
        return $this->hasMany(MutasiKas::class);
    }

    public function permohonanKlaims(): HasMany
    {
        return $this->hasMany(PermohonanKlaim::class);
    }
}
