<?php

namespace App\Support;

use App\Contracts\Clock;
use Carbon\CarbonImmutable;

final class SystemClock implements Clock
{
    public function now(string $timezone): CarbonImmutable
    {
        return CarbonImmutable::now($timezone);
    }
}
