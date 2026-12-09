<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\JenisUpk;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class DanaTitipanUpk extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'nomor_register',
        'jenis_upk',
        'nama_subjek_hukum',
        'asal_perolehan',
        'nominal',
        'tanggal_perolehan',
        'dasar_hukum',
        'batas_daluwarsa',
        'status',
        'perkara_id',
        'sub_buku_kas_upk_id',
        'keterangan',
        'created_by_user_id',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'jenis_upk' => JenisUpk::class,
            'nominal' => 'decimal:2',
            'tanggal_perolehan' => 'date:Y-m-d',
            'batas_daluwarsa' => 'date:Y-m-d',
        ];
    }

    /** @return Collection<int, array{jenis: JenisUpk, saldo: float, jumlah: int}> */
    public static function saldoPerJenis(): Collection
    {
        $saldoPerJenis = self::query()
            ->where('status', '!=', 'dicairkan')
            ->selectRaw('jenis_upk, SUM(nominal) as total_saldo, COUNT(*) as jumlah')
            ->groupBy('jenis_upk')
            ->get()
            ->keyBy(fn (DanaTitipanUpk $row): string => $row->jenis_upk->value);

        return collect(JenisUpk::cases())->map(fn (JenisUpk $jenis): array => [
            'jenis' => $jenis,
            'saldo' => (float) ($saldoPerJenis->get($jenis->value)?->total_saldo ?? 0),
            'jumlah' => (int) ($saldoPerJenis->get($jenis->value)?->jumlah ?? 0),
        ]);
    }

    /**
     * Relasi ke perkara kepailitan (opsional).
     */
    public function perkara(): BelongsTo
    {
        return $this->belongsTo(Perkara::class);
    }

    /**
     * Relasi ke sub buku kas UPK.
     */
    public function subBukuKasUpk(): BelongsTo
    {
        return $this->belongsTo(SubBukuKasUpk::class);
    }

    /**
     * Relasi ke user pembuat data.
     */
    public function createdByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    /**
     * Hitung total hari umur dana (aging) dari tanggal perolehan hingga hari ini.
     */
    protected function agingHari(): Attribute
    {
        return Attribute::make(
            get: function (): int {
                if (! $this->tanggal_perolehan) {
                    return 0;
                }

                return (int) Carbon::parse($this->tanggal_perolehan)->diffInDays(now());
            }
        );
    }

    /**
     * Hitung umur dana dalam satuan bulan atau tahun deskriptif.
     */
    protected function agingTeks(): Attribute
    {
        return Attribute::make(
            get: function (): string {
                if (! $this->tanggal_perolehan) {
                    return '0 Hari';
                }

                $hari = (int) Carbon::parse($this->tanggal_perolehan)->diffInDays(now());
                if ($hari < 30) {
                    return "{$hari} Hari";
                }

                $bulan = (int) Carbon::parse($this->tanggal_perolehan)->diffInMonths(now());
                if ($bulan < 12) {
                    return "{$bulan} Bulan ({$hari} Hari)";
                }

                $tahun = round($hari / 365, 1);

                return "{$tahun} Tahun ({$bulan} Bulan)";
            }
        );
    }

    /**
     * Kategori aging sesuai standar pengawasan UPK.
     */
    protected function agingKategori(): Attribute
    {
        return Attribute::make(
            get: function (): string {
                $hari = $this->aging_hari;

                if ($hari < 180) {
                    return '< 6 Bulan';
                }

                if ($hari < 365) {
                    return '6 - 12 Bulan';
                }

                if ($hari <= 1095) {
                    return '1 - 3 Tahun';
                }

                return '> 3 Tahun';
            }
        );
    }

    /**
     * Class CSS badge warna berdasarkan kategori aging.
     */
    protected function agingBadgeClass(): Attribute
    {
        return Attribute::make(
            get: function (): string {
                return match ($this->aging_kategori) {
                    '< 6 Bulan' => 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border-emerald-200 dark:border-emerald-800',
                    '6 - 12 Bulan' => 'bg-blue-50 dark:bg-blue-950/60 text-blue-700 dark:text-blue-300 border-blue-200 dark:border-blue-800',
                    '1 - 3 Tahun' => 'bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 border-amber-200 dark:border-amber-800',
                    default => 'bg-rose-50 dark:bg-rose-950/60 text-rose-700 dark:text-rose-300 border-rose-200 dark:border-rose-800',
                };
            }
        );
    }

    /**
     * Hitung sisa waktu menuju batas daluwarsa (30 tahun).
     */
    protected function sisaWaktuDaluwarsa(): Attribute
    {
        return Attribute::make(
            get: function (): string {
                if (! $this->batas_daluwarsa) {
                    return '-';
                }

                $batas = Carbon::parse($this->batas_daluwarsa);
                if (now()->greaterThanOrEqualTo($batas)) {
                    return 'Daluwarsa';
                }

                return now()->diffForHumans($batas, [
                    'parts' => 2,
                    'syntax' => CarbonInterface::DIFF_ABSOLUTE,
                ]).' lagi';
            }
        );
    }

    /**
     * Penyamaran nama subjek hukum publik jika berupa orang pribadi (UU PDP).
     */
    protected function namaSubjekHukumMasked(): Attribute
    {
        return Attribute::make(
            get: function (): string {
                $nama = trim((string) $this->nama_subjek_hukum);
                $kataKunciBadan = ['PT', 'CV', 'UD', 'KOPERASI', 'BANK', 'KPP', 'KANTOR', 'DINAS', 'KEMENTERIAN', 'YAYASAN', 'PERUM', 'BHP'];

                foreach ($kataKunciBadan as $keyword) {
                    if (str_contains(strtoupper($nama), $keyword)) {
                        return $nama;
                    }
                }

                $parts = explode(' ', $nama);
                if (count($parts) <= 1) {
                    return Str::mask($nama, '*', 3);
                }

                $first = $parts[0];
                $sisa = array_slice($parts, 1);
                $maskedRest = array_map(fn (string $p): string => Str::substr($p, 0, 1).str_repeat('*', max(1, Str::length($p) - 1)), $sisa);

                return $first.' '.implode(' ', $maskedRest);
            }
        );
    }

    /**
     * Generate nomor register unik otomatis untuk dana titipan UPK baru.
     */
    public static function generateNomorRegister(): string
    {
        $year = date('Y');
        $count = self::whereYear('created_at', $year)->count() + 1;

        return sprintf('REG-UPK/%s/%04d', $year, $count);
    }
}
