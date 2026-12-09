<?php

declare(strict_types=1);

namespace App\Enums;

enum PerkaraStatus: string
{
    case Pengurusan = 'pengurusan';
    case Pengakhiran = 'pengakhiran';
    case Pendaftaran = 'pendaftaran';
    case VerifikasiPiutang = 'verifikasi_piutang';
    case Pemberesan = 'pemberesan';
    case Inkracht = 'inkracht';
    case Selesai = 'selesai';

    /** @return list<self> */
    public static function stages(): array
    {
        return [self::Pengurusan, self::Pemberesan, self::Pengakhiran];
    }

    public function stage(): ?self
    {
        return match ($this) {
            self::Pendaftaran, self::VerifikasiPiutang => self::Pengurusan,
            self::Selesai => self::Pengakhiran,
            self::Inkracht => null,
            default => $this,
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::Pengurusan => 'Pengurusan',
            self::Pengakhiran => 'Pengakhiran',
            self::Pendaftaran => 'Pendaftaran / Pengumuman',
            self::VerifikasiPiutang => 'Verifikasi & Pencocokan Piutang',
            self::Pemberesan => 'Pemberesan',
            self::Inkracht => 'Berkekuatan Hukum Tetap (Inkracht)',
            self::Selesai => 'Selesai / Pengakhiran Kepailitan',
        };
    }
}
