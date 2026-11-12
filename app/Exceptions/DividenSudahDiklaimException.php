<?php

declare(strict_types=1);

namespace App\Exceptions;

use DomainException;

class DividenSudahDiklaimException extends DomainException
{
    public function __construct(int $dividenId)
    {
        parent::__construct(sprintf('Hak dividen dengan ID %d telah dicairkan atau sedang dalam proses klaim aktif.', $dividenId));
    }
}
