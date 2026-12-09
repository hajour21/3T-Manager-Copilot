<?php

namespace App\Exceptions;

final class QueryTimeoutException extends BusinessException
{
    public function __construct(string $message = 'La requête a dépassé le délai autorisé.')
    {
        parent::__construct($message, 'QUERY_TIMEOUT', 504);
    }
}
