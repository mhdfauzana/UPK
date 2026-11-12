<?php

declare(strict_types=1);

namespace App\DTOs;

use App\Enums\HubunganPemohon;

readonly class PengajuanKlaimData
{
    public function __construct(
        public int $dividenHakId,
        public string $namaPemohon,
        public string $nikPemohon,
        public HubunganPemohon $hubunganPemohon,
        public string $namaBank,
        public string $nomorRekening,
        public string $atasNamaRekening,
        public ?string $fileKtp = null,
        public ?string $fileKk = null,
        public ?string $fileSuratKuasa = null,
        public ?string $filePutusan = null,
        public ?string $fileBukuRekening = null
    ) {}
}
