<?php

namespace App\Exceptions;

final class AiServiceUnavailableException extends BusinessException
{
    public function __construct(string $message = 'Le service IA est indisponible.')
    {
        parent::__construct($message, 'AI_SERVICE_UNAVAILABLE', 503);
    }
}
