<?php

namespace App\Exceptions;

final class AmbiguousEntityException extends BusinessException
{
    public function __construct(string $message = 'Plusieurs entités correspondent à la demande.', array $details = [])
    {
        parent::__construct($message, 'AMBIGUOUS_ENTITY', 409, $details);
    }
}
