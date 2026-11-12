<?php

declare(strict_types=1);

namespace App\Enums;

enum JenisMutasi: string
{
    case Kredit = 'KREDIT'; // Penambahan saldo kas titipan UPK
    case Debet = 'DEBET';   // Pengurangan saldo kas titipan UPK (pencairan ke kreditur)

    public function label(): string
    {
        return match ($this) {
            self::Kredit => 'Kredit (Penerimaan Kas Titipan)',
            self::Debet => 'Debet (Pencairan / Pengeluaran Kas)',
        };
    }
}
