<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\HubunganPemohon;
use App\Enums\KlaimStatus;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class PermohonanKlaim extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'nomor_tiket',
        'dividen_hak_id',
        'kreditur_id',
        'perkara_id',
        'nama_pemohon',
        'nik_pemohon',
        'hubungan_pemohon',
        'nama_bank',
        'nomor_rekening',
        'atas_nama_rekening',
        'nominal_diajukan',
        'status',
        'file_ktp',
        'file_kk',
        'file_surat_kuasa',
        'file_putusan',
        'file_buku_rekening',
        'catatan_verifikator',
        'verifikator_user_id',
        'verifikasi_at',
        'catatan_kurator',
        'kurator_user_id',
        'validasi_kurator_at',
        'catatan_pimpinan',
        'pimpinan_user_id',
        'persetujuan_pimpinan_at',
        'alasan_penolakan',
        'rejected_by_user_id',
        'rejected_at',
        'sp2d_nomor',
        'sp2d_tanggal',
        'bendahara_user_id',
        'dicairkan_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'nik_pemohon' => 'encrypted',
            'nomor_rekening' => 'encrypted',
            'status' => KlaimStatus::class,
            'hubungan_pemohon' => HubunganPemohon::class,
            'nominal_diajukan' => 'decimal:2',
            'verifikasi_at' => 'datetime',
            'validasi_kurator_at' => 'datetime',
            'persetujuan_pimpinan_at' => 'datetime',
            'rejected_at' => 'datetime',
            'sp2d_tanggal' => 'date',
            'dicairkan_at' => 'datetime',
        ];
    }

    /**
     * Generate unique tracking ticket.
     * Format: CLM-YYYYMM-XXXX
     */
    public static function generateNomorTiket(): string
    {
        $prefix = 'CLM-'.date('Ym').'-';
        $random = strtoupper(Str::random(5));

        while (static::where('nomor_tiket', $prefix.$random)->exists()) {
            $random = strtoupper(Str::random(5));
        }

        return $prefix.$random;
    }

    /**
     * Masked NIK Pemohon for public display.
     *
     * @return Attribute<string, never>
     */
    protected function maskedNikPemohon(): Attribute
    {
        return Attribute::make(
            get: function (): string {
                $val = (string) $this->nik_pemohon;
                $len = strlen($val);
                if ($len <= 6) {
                    return str_repeat('*', $len);
                }

                return substr($val, 0, 4).str_repeat('*', max(4, $len - 6)).substr($val, -2);
            }
        );
    }

    /**
     * Masked Account Number for public display.
     *
     * @return Attribute<string, never>
     */
    protected function maskedNomorRekening(): Attribute
    {
        return Attribute::make(
            get: function (): string {
                $val = (string) $this->nomor_rekening;
                $len = strlen($val);
                if ($len <= 4) {
                    return str_repeat('*', $len);
                }

                return str_repeat('*', $len - 3).substr($val, -3);
            }
        );
    }

    public function dividenHak(): BelongsTo
    {
        return $this->belongsTo(DividenHak::class);
    }

    public function kreditur(): BelongsTo
    {
        return $this->belongsTo(Kreditur::class);
    }

    public function perkara(): BelongsTo
    {
        return $this->belongsTo(Perkara::class);
    }

    public function verifikatorUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verifikator_user_id');
    }

    public function kuratorUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kurator_user_id');
    }

    public function pimpinanUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pimpinan_user_id');
    }

    public function bendaharaUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'bendahara_user_id');
    }

    public function rejectedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rejected_by_user_id');
    }
}
