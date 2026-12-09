<?php

namespace App\DTOs;

final readonly class EntityCandidate
{
    public function __construct(
        public string $entity,
        public int|string $id,
        public string $label,
        public array $attributes = [],
    ) {}
}
