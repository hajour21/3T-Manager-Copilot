<?php

namespace App\Exceptions;

final class DatabaseUnavailableException extends BusinessException
{
    public function __construct(string $message = 'Base de données indisponible.')
    {
        parent::__construct($message, 'DATABASE_UNAVAILABLE', 503);
    }
}
