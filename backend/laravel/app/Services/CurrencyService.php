<?php

namespace App\Services;

use App\Contracts\ExchangeRateReader;
use App\DTOs\MoneyConversion;
use App\Enums\Currency;
use DateTimeInterface;
use InvalidArgumentException;

final class CurrencyService
{
    private const SCALE = 12;

    private const OUTPUT_SCALE = 2;

    public function __construct(private readonly ExchangeRateReader $rates) {}

    public function convert(DateTimeInterface|string $date, string $amount, string $source, string $target): MoneyConversion
    {
        $this->assertCurrency($source);
        $this->assertCurrency($target);
        $this->assertAmount($amount);
        $dateValue = is_string($date) ? $date : $date->format('Y-m-d');

        if ($source === $target) {
            return new MoneyConversion($this->round($amount), $source, $target, $dateValue, '1', '1', true);
        }

        $sourceRate = $this->rates->findByDateAndCurrency($date, $source);
        $targetRate = $this->rates->findByDateAndCurrency($date, $target);
        if ($sourceRate === null || $targetRate === null) {
            return new MoneyConversion('0.00', $source, $target, $dateValue, $sourceRate?->taux_tnd, $targetRate?->taux_tnd, false);
        }

        $inTnd = bcmul($amount, (string) $sourceRate->taux_tnd, self::SCALE);
        $converted = bcdiv($inTnd, (string) $targetRate->taux_tnd, self::SCALE);

        return new MoneyConversion($this->round($converted), $source, $target, $dateValue, (string) $sourceRate->taux_tnd, (string) $targetRate->taux_tnd, true);
    }

    private function assertCurrency(string $currency): void
    {
        if (! in_array($currency, array_column(Currency::cases(), 'value'), true)) {
            throw new InvalidArgumentException('Devise non supportée.');
        }
    }

    private function assertAmount(string $amount): void
    {
        if (! preg_match('/^-?\d+(?:\.\d+)?$/', trim($amount)) || bccomp($amount, '0', self::SCALE) < 0) {
            throw new InvalidArgumentException('Montant décimal invalide.');
        }
    }

    private function round(string $amount): string
    {
        return bcadd($amount, '0', self::OUTPUT_SCALE);
    }
}
