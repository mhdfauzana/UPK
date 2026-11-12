<?php

declare(strict_types=1);

namespace App\Enums;

enum HubunganPemohon: string
{
    case DiriSendiri = 'diri_sendiri';
    case KuasaHukum = 'kuasa_hukum';
    case AhliWaris = 'ahli_waris';

    public function label(): string
    {
        return match ($this) {
            self::DiriSendiri => 'Pemilik Hak Langsung',
            self::KuasaHukum => 'Kuasa Hukum / Advokat',
            self::AhliWaris => 'Ahli Waris Sah',
        };
    }
}
