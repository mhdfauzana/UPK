<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\JenisMutasi;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MutasiKas extends Model
{
    use HasFactory;

    /**
     * @var string
     */
    protected $table = 'mutasi_kases';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'sub_buku_kas_upk_id',
        'perkara_id',
        'jenis_mutasi',
        'nominal',
        'saldo_sebelumnya',
        'saldo_setelahnya',
        'keterangan',
        'referensi_voucher',
        'recorded_by_user_id',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'jenis_mutasi' => JenisMutasi::class,
            'nominal' => 'decimal:2',
            'saldo_sebelumnya' => 'decimal:2',
            'saldo_setelahnya' => 'decimal:2',
        ];
    }

    public function subBukuKasUpk(): BelongsTo
    {
        return $this->belongsTo(SubBukuKasUpk::class);
    }

    public function perkara(): BelongsTo
    {
        return $this->belongsTo(Perkara::class);
    }

    public function recordedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by_user_id');
    }
}
