<?php

declare(strict_types=1);

namespace App\Enums;

enum JenisKreditur: string
{
    case Separatis = 'separatis';
    case Preferen = 'preferen';
    case Konkuren = 'konkuren';

    public function label(): string
    {
        return match ($this) {
            self::Separatis => 'Kreditur Separatis (Pemegang Hak Jaminan Kebendaan)',
            self::Preferen => 'Kreditur Preferen (Hak Istimewa/Privilegi)',
            self::Konkuren => 'Kreditur Konkuren (Kreditur Bersaing/Biasa)',
        };
    }
}
