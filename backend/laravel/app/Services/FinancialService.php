<?php

namespace App\Services;

use App\DTOs\BusinessResult;

final class FinancialService
{
    public function __construct(private readonly CurrencyService $currency) {}

    public function summarize(iterable $bookings, string $targetCurrency = 'TND', bool $confirmedOnly = true): BusinessResult
    {
        $sales = '0';
        $net = '0';
        $included = 0;
        $unavailable = 0;

        foreach ($bookings as $booking) {
            $row = is_object($booking) ? $booking->toArray() : $booking;
            if ($confirmedOnly && ($row['statut'] ?? null) !== 'confirmée') {
                continue;
            }
            $date = $row['date_creation'] ?? null;
            $source = $row['devise'] ?? null;
            if ($date === null || $source === null) {
                $unavailable++;

                continue;
            }
            $sale = $this->currency->convert($date, (string) ($row['prix_vente'] ?? '0'), $source, $targetCurrency);
            $cost = $this->currency->convert($date, (string) ($row['prix_net'] ?? '0'), $source, $targetCurrency);
            if (! $sale->available || ! $cost->available) {
                $unavailable++;

                continue;
            }
            $sales = bcadd($sales, $sale->amount, 12);
            $net = bcadd($net, $cost->amount, 12);
            $included++;
        }

        $margin = bcsub($sales, $net, 12);

        return new BusinessResult([
            'revenue' => $this->money($sales),
            'net_cost' => $this->money($net),
            'gross_margin' => $this->money($margin),
            'margin_rate_percent' => $this->ratio($margin, $sales),
            'markup_rate_percent' => $this->ratio($margin, $net),
            'included_bookings' => $included,
            'unavailable_bookings' => $unavailable,
        ], [
            'indicator' => 'Synthèse financière',
            'currency' => $targetCurrency,
            'unit' => $targetCurrency,
            'status_convention' => $confirmedOnly ? ['confirmée'] : ['confirmée', 'annulée'],
            'source' => 'PostgreSQL bookings + exchange_rates',
            'warnings' => $unavailable > 0 ? ['Certains taux ou champs nécessaires sont indisponibles.'] : [],
        ]);
    }

    private function ratio(string $numerator, string $denominator): ?string
    {
        return bccomp($denominator, '0', 12) === 0
            ? null
            : bcadd(bcmul(bcdiv($numerator, $denominator, 12), '100', 8), '0', 2);
    }

    private function money(string $amount): string
    {
        return bcadd($amount, '0', 2);
    }
}
