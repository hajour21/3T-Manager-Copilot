<?php

namespace App\DTOs;

final readonly class BusinessResult
{
    public function __construct(public mixed $value, public array $metadata) {}

    public function toArray(): array
    {
        return ['value' => $this->value, 'metadata' => $this->metadata];
    }
}
