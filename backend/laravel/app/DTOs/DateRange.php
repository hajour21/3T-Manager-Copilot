<?php

namespace App\DTOs;

use Carbon\CarbonImmutable;

final readonly class DateRange
{
    public function __construct(
        public CarbonImmutable $start,
        public CarbonImmutable $end,
        public string $reference,
        public string $period,
    ) {}

    public function toMetadata(): array
    {
        return [
            'period' => $this->period,
            'date_reference' => $this->reference,
            'start' => $this->start->toDateString(),
            'end' => $this->end->toDateString(),
            'timezone' => $this->start->getTimezone()->getName(),
        ];
    }
}
