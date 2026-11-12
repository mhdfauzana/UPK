<?php

declare(strict_types=1);

namespace App\Exceptions;

use DomainException;

class SubKasNotActiveException extends DomainException
{
    public function __construct(int $subKasId, string $status)
    {
        parent::__construct(sprintf('Sub-buku kas UPK ID %d tidak dalam status aktif (status saat ini: %s).', $subKasId, $status));
    }
}
