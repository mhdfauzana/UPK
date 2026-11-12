<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

class SaldoTidakMencukupiException extends RuntimeException
{
    public function __construct(string $message = 'Saldo kas sub-buku UPK tidak mencukupi untuk melakukan penarikan/pencairan.')
    {
        parent::__construct($message);
    }
}
