<?php

namespace App\Exceptions;

final class BusinessValidationException extends BusinessException
{
    public function __construct(string $message, array $details = [])
    {
        parent::__construct($message, 'BUSINESS_VALIDATION_ERROR', 422, $details);
    }
}
