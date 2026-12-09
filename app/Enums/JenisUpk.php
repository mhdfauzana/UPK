<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Jenis layanan Uang Pihak Ketiga (UPK) yang dikelola Balai Harta Peninggalan.
 *
 * Catatan: SisaKepailitan adalah sisa dana yang ditemukan setelah proses kepailitan
 * berakhir, berbeda dengan dana boedel pailit yang masih dalam pemberesan.
 */
enum JenisUpk: string
{
    case Afwezigheid = 'afwezigheid';
    case HartaTakTerurus = 'harta_tak_terurus';
    case Pailit = 'pailit';
    case SisaKepailitan = 'sisa_kepailitan';
    case TransferDana = 'transfer_dana';
    case Jht = 'jht';
    case HartaLainnya = 'harta_lainnya';

    public function label(): string
    {
        return match ($this) {
            self::Afwezigheid => 'Afwezigheid',
            self::HartaTakTerurus => 'Harta Tak Terurus',
            self::Pailit => 'Pailit',
            self::SisaKepailitan => 'Sisa Dana Kepailitan',
            self::TransferDana => 'Transfer Dana',
            self::Jht => 'JHT',
            self::HartaLainnya => 'Harta Lainnya',
        };
    }

    public function deskripsi(): string
    {
        return match ($this) {
            self::Afwezigheid => 'Harta orang yang tidak diketahui keberadaannya',
            self::HartaTakTerurus => 'Harta peninggalan tanpa ahli waris yang mengurus',
            self::Pailit => 'Dana titipan terkait perkara kepailitan',
            self::SisaKepailitan => 'Sisa dana setelah proses kepailitan berakhir',
            self::TransferDana => 'Dana transfer yang tidak dapat disampaikan',
            self::Jht => 'Jaminan Hari Tua yang belum diambil ahli waris',
            self::HartaLainnya => 'Titipan pihak ketiga di luar kategori lain',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Afwezigheid => 'fa-user-slash',
            self::HartaTakTerurus => 'fa-house-circle-exclamation',
            self::Pailit => 'fa-gavel',
            self::SisaKepailitan => 'fa-scale-balanced',
            self::TransferDana => 'fa-money-bill-transfer',
            self::Jht => 'fa-person-cane',
            self::HartaLainnya => 'fa-box-archive',
        };
    }
}
