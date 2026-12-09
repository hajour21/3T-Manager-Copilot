<?php

namespace App\Exceptions;

final class EntityNotFoundException extends BusinessException
{
    public function __construct(string $message = 'Entité introuvable.')
    {
        parent::__construct($message, 'ENTITY_NOT_FOUND', 404);
    }
}
