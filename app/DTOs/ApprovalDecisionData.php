<?php

declare(strict_types=1);

namespace App\DTOs;

readonly class ApprovalDecisionData
{
    public function __construct(
        public bool $approved,
        public int $userId,
        public ?string $catatan = null,
        public ?string $alasanPenolakan = null,
        public ?string $sp2dNomor = null,
        public ?string $sp2dTanggal = null
    ) {}
}
