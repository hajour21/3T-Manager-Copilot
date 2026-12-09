<?php

namespace App\Exceptions;

final class ForbiddenScopeException extends BusinessException
{
    public function __construct(string $message = 'Périmètre d’accès interdit.')
    {
        parent::__construct($message, 'FORBIDDEN_SCOPE', 403);
    }
}
