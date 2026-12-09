<?php

namespace App\Exceptions;

final class MissingExchangeRateException extends BusinessException
{
    public function __construct(string $message = 'Taux de change indisponible.')
    {
        parent::__construct($message, 'MISSING_EXCHANGE_RATE', 422);
    }
}
