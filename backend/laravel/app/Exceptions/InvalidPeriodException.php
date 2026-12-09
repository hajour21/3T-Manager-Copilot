<?php

namespace App\Exceptions;

final class InvalidPeriodException extends BusinessException
{
    public function __construct(string $message = 'Période invalide.')
    {
        parent::__construct($message, 'INVALID_PERIOD', 422);
    }
}
