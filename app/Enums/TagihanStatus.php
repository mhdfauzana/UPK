<?php

declare(strict_types=1);

namespace App\Enums;

enum TagihanStatus: string
{
    case Diajukan = 'diajukan';
    case Diverifikasi = 'diverifikasi';
    case Diakui = 'diakui';
    case Dibantah = 'dibantah';

    public function label(): string
    {
        return match ($this) {
            self::Diajukan => 'Tagihan Diajukan',
            self::Diverifikasi => 'Sedang Diverifikasi',
            self::Diakui => 'Diakui oleh Kurator & Hakim Pengawas',
            self::Dibantah => 'Dibantah / Ditolak',
        };
    }
}
