<?php

namespace App\DTOs;

final readonly class MoneyConversion
{
    public function __construct(
        public string $amount,
        public string $sourceCurrency,
        public string $targetCurrency,
        public string $date,
        public ?string $sourceRate,
        public ?string $targetRate,
        public bool $available,
    ) {}
}
