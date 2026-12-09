<?php

namespace App\Repositories;

use App\Contracts\ExchangeRateReader;
use App\Models\ExchangeRate;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Builder;

final class ExchangeRateRepository implements ExchangeRateReader
{
    public function findByDateAndCurrency(DateTimeInterface|string $date, string $currency): ?ExchangeRate
    {
        return ExchangeRate::query()
            ->whereDate('date_taux', $date)
            ->where('devise', $currency)
            ->first();
    }

    public function conversionQuery(DateTimeInterface|string $date, string $source, string $target): Builder
    {
        return ExchangeRate::query()
            ->from('exchange_rates as source_rate')
            ->join('exchange_rates as target_rate', function ($join): void {
                $join->on('target_rate.date_taux', '=', 'source_rate.date_taux');
            })
            ->whereDate('source_rate.date_taux', $date)
            ->where('source_rate.devise', $source)
            ->where('target_rate.devise', $target)
            ->selectRaw('source_rate.taux_tnd as source_rate, target_rate.taux_tnd as target_rate');
    }

    public function convertAmount(
        DateTimeInterface|string $date,
        string $source,
        string $target,
        string $amount,
    ): ?string {
        if ($source === $target) {
            return $amount;
        }

        $row = $this->conversionQuery($date, $source, $target)->selectRaw(
            'CAST(? AS numeric) * target_rate.taux_tnd / source_rate.taux_tnd AS converted_amount',
            [$amount],
        )->first();

        return $row?->converted_amount;
    }
}
