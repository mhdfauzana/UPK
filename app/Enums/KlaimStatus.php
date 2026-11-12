<?php

declare(strict_types=1);

namespace App\Enums;

enum KlaimStatus: string
{
    case Diajukan = 'diajukan';
    case VerifikasiBerkas = 'verifikasi_berkas';
    case ValidasiKurator = 'validasi_kurator';
    case DisetujuiPimpinan = 'disetujui_pimpinan';
    case Dicairkan = 'dicairkan';
    case Ditolak = 'ditolak';

    public function label(): string
    {
        return match ($this) {
            self::Diajukan => 'Permohonan Baru Diajukan',
            self::VerifikasiBerkas => 'Lolos Verifikasi Berkas (Tahap 1 - Verifikator)',
            self::ValidasiKurator => 'Tervalidasi oleh Kurator (Tahap 2 - Kurator)',
            self::DisetujuiPimpinan => 'Disetujui untuk Pencairan (Tahap 3 - Pimpinan)',
            self::Dicairkan => 'Dana Berhasil Dicairkan & SP2D Terbit (Tahap 4 - Bendahara)',
            self::Ditolak => 'Permohonan Ditolak',
        };
    }

    public function isFinal(): bool
    {
        return in_array($this, [self::Dicairkan, self::Ditolak], true);
    }
}
