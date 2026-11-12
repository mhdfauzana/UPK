<?php

declare(strict_types=1);

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Verifikator = 'verifikator';
    case Kurator = 'kurator';
    case Bendahara = 'bendahara';
    case Pimpinan = 'pimpinan';
    case Publik = 'publik';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrator Sistem',
            self::Verifikator => 'Staf Verifikator',
            self::Kurator => 'Kurator / Penata Kelola',
            self::Bendahara => 'Bendahara / Kasir UPK',
            self::Pimpinan => 'Pimpinan / Pengawas',
            self::Publik => 'Publik / Kreditur',
        };
    }
}
