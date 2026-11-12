<?php

declare(strict_types=1);

namespace App\Enums;

enum PerkaraStatus: string
{
    case Pendaftaran = 'pendaftaran';
    case VerifikasiPiutang = 'verifikasi_piutang';
    case Pemberesan = 'pemberesan';
    case Inkracht = 'inkracht';
    case Selesai = 'selesai';

    public function label(): string
    {
        return match ($this) {
            self::Pendaftaran => 'Pendaftaran / Pengumuman',
            self::VerifikasiPiutang => 'Verifikasi & Pencocokan Piutang',
            self::Pemberesan => 'Pemberesan Harta Pailit & Lelang',
            self::Inkracht => 'Berkekuatan Hukum Tetap (Inkracht)',
            self::Selesai => 'Selesai / Pengakhiran Kepailitan',
        };
    }
}
