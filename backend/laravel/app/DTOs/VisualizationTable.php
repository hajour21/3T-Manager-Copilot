<?php

namespace App\DTOs;

final readonly class VisualizationTable
{
    public function __construct(public array $value) {}

    public function toArray(): array
    {
        return $this->value;
    }
}
