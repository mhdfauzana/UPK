<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\JenisKreditur;
use App\Enums\TagihanStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DaftarTagihan extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'kreditur_id',
        'perkara_id',
        'jenis_kreditur',
        'nominal_tagihan',
        'nominal_diakui',
        'nominal_dibantah',
        'status',
        'catatan_kurator',
        'repo_dokumen',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'jenis_kreditur' => JenisKreditur::class,
            'status' => TagihanStatus::class,
            'nominal_tagihan' => 'decimal:2',
            'nominal_diakui' => 'decimal:2',
            'nominal_dibantah' => 'decimal:2',
        ];
    }

    public function kreditur(): BelongsTo
    {
        return $this->belongsTo(Kreditur::class);
    }

    public function perkara(): BelongsTo
    {
        return $this->belongsTo(Perkara::class);
    }

    public function dividenHaks(): HasMany
    {
        return $this->hasMany(DividenHak::class);
    }
}
