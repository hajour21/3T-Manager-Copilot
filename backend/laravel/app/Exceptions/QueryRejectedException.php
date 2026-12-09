<?php

namespace App\Exceptions;

final class QueryRejectedException extends BusinessException
{
    public function __construct(string $message = 'Requête refusée.')
    {
        parent::__construct($message, 'QUERY_REJECTED', 422);
    }
}
