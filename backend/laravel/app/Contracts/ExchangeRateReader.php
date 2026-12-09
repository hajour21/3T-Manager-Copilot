<?php

namespace App\Contracts;

use App\Models\ExchangeRate;
use DateTimeInterface;

interface ExchangeRateReader
{
    public function findByDateAndCurrency(DateTimeInterface|string $date, string $currency): ?ExchangeRate;
}
