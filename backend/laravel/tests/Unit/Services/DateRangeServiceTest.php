<?php

namespace Tests\Unit\Services;

use App\Contracts\Clock;
use App\Enums\DateReference;
use App\Enums\PeriodType;
use App\Services\DateRangeService;
use Carbon\CarbonImmutable;
use Tests\TestCase;

class DateRangeServiceTest extends TestCase
{
    public function test_week_uses_monday_to_sunday_in_business_timezone(): void
    {
        $clock = new class implements Clock
        {
            public function now(string $timezone): CarbonImmutable
            {
                return CarbonImmutable::parse('2026-12-09 12:00:00', $timezone);
            }
        };
        $range = (new DateRangeService($clock))->resolve(PeriodType::THIS_WEEK, DateReference::DATE_CREATION);
        $this->assertSame('2026-12-07', $range->start->toDateString());
        $this->assertSame('2026-12-13', $range->end->toDateString());
        $this->assertSame('date_creation', $range->reference);
    }

    public function test_custom_range_requires_ordered_bounds(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        (new DateRangeService($this->app->make(Clock::class)))->resolve('custom', 'date_service', '2026-02-01', '2026-01-01');
    }
}
