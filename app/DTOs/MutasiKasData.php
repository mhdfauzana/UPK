<?php

declare(strict_types=1);

namespace App\DTOs;

use App\Enums\JenisMutasi;

readonly class MutasiKasData
{
    public function __construct(
        public int $subBukuKasId,
        public JenisMutasi $jenisMutasi,
        public float $nominal,
        public string $keterangan,
        public ?string $referensiVoucher = null,
        public ?int $userId = null
    ) {}
}
