<?php

namespace App\Services;

use App\Contracts\Clock;
use App\DTOs\DateRange;
use App\Enums\DateReference;
use App\Enums\PeriodType;
use Carbon\CarbonImmutable;
use InvalidArgumentException;

final class DateRangeService
{
    private const TIMEZONE = 'Africa/Tunis';

    public function __construct(private readonly Clock $clock) {}

    public function resolve(
        PeriodType|string $period,
        DateReference|string $reference = DateReference::DATE_SERVICE,
        ?string $customStart = null,
        ?string $customEnd = null,
    ): DateRange {
        $periodValue = $period instanceof PeriodType ? $period->value : $period;
        $referenceValue = $reference instanceof DateReference ? $reference->value : $reference;
        $today = $this->clock->now(self::TIMEZONE)->startOfDay();

        return match ($periodValue) {
            PeriodType::TODAY->value => $this->range($today, $today, $periodValue, $referenceValue),
            PeriodType::YESTERDAY->value => $this->range($today->subDay(), $today->subDay(), $periodValue, $referenceValue),
            PeriodType::THIS_WEEK->value => $this->range($today->startOfWeek(), $today->endOfWeek(), $periodValue, $referenceValue),
            PeriodType::PREVIOUS_WEEK->value => $this->range($today->subWeek()->startOfWeek(), $today->subWeek()->endOfWeek(), $periodValue, $referenceValue),
            PeriodType::THIS_MONTH->value => $this->range($today->startOfMonth(), $today->endOfMonth(), $periodValue, $referenceValue),
            PeriodType::PREVIOUS_MONTH->value => $this->range($today->subMonth()->startOfMonth(), $today->subMonth()->endOfMonth(), $periodValue, $referenceValue),
            PeriodType::THIS_QUARTER->value => $this->range($today->startOfQuarter(), $today->endOfQuarter(), $periodValue, $referenceValue),
            PeriodType::PREVIOUS_QUARTER->value => $this->range($today->subQuarter()->startOfQuarter(), $today->subQuarter()->endOfQuarter(), $periodValue, $referenceValue),
            PeriodType::THIS_YEAR->value => $this->range($today->startOfYear(), $today->endOfYear(), $periodValue, $referenceValue),
            PeriodType::PREVIOUS_YEAR->value => $this->range($today->subYear()->startOfYear(), $today->subYear()->endOfYear(), $periodValue, $referenceValue),
            PeriodType::CUSTOM->value => $this->custom($customStart, $customEnd, $referenceValue),
            default => throw new InvalidArgumentException('Période non autorisée.'),
        };
    }

    private function custom(?string $start, ?string $end, string $reference): DateRange
    {
        if ($start === null || $end === null) {
            throw new InvalidArgumentException('Les deux bornes sont obligatoires pour une période personnalisée.');
        }

        $from = CarbonImmutable::parse($start, self::TIMEZONE)->startOfDay();
        $to = CarbonImmutable::parse($end, self::TIMEZONE)->endOfDay();

        if ($from->greaterThan($to)) {
            throw new InvalidArgumentException('La date de début doit précéder la date de fin.');
        }

        return new DateRange($from, $to, $reference, PeriodType::CUSTOM->value);
    }

    private function range(CarbonImmutable $start, CarbonImmutable $end, string $period, string $reference): DateRange
    {
        if (! in_array($reference, array_column(DateReference::cases(), 'value'), true)) {
            throw new InvalidArgumentException('Référence temporelle non autorisée.');
        }

        return new DateRange($start, $end, $reference, $period);
    }
}
