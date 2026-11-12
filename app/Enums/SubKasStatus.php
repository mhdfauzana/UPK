<?php

declare(strict_types=1);

namespace App\Enums;

enum SubKasStatus: string
{
    case Aktif = 'aktif';
    case Dibekukan = 'dibekukan';
    case Ditutup = 'ditutup';

    public function label(): string
    {
        return match ($this) {
            self::Aktif => 'Aktif Beroperasi',
            self::Dibekukan => 'Dibekukan Sementara',
            self::Ditutup => 'Ditutup / Rekonsiliasi Akhir Selesai',
        };
    }
}
