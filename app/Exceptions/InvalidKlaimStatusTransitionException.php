<?php

declare(strict_types=1);

namespace App\Exceptions;

use App\Enums\KlaimStatus;
use DomainException;

class InvalidKlaimStatusTransitionException extends DomainException
{
    public function __construct(
        public readonly KlaimStatus $from,
        public readonly KlaimStatus $to,
        string $detail = ''
    ) {
        $message = sprintf(
            'Transisi status klaim tidak valid dari [%s] ke [%s].%s',
            $from->value,
            $to->value,
            $detail ? ' '.$detail : ''
        );

        parent::__construct($message);
    }
}
