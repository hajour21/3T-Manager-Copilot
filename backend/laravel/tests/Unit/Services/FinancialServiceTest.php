<?php

namespace Tests\Unit\Services;

use App\Contracts\ExchangeRateReader;
use App\Models\ExchangeRate;
use App\Services\CurrencyService;
use App\Services\FinancialService;
use Mockery;
use Tests\TestCase;

class FinancialServiceTest extends TestCase
{
    public function test_financial_metrics_distinguish_margin_from_markup_and_skip_cancelled_by_default(): void
    {
        $reader = Mockery::mock(ExchangeRateReader::class);
        $reader->shouldReceive('findByDateAndCurrency')->andReturnUsing(fn ($date, $currency) => new ExchangeRate(['devise' => $currency, 'taux_tnd' => $currency === 'EUR' ? '3.0000' : '1.0000']));
        $result = (new FinancialService(new CurrencyService($reader)))->summarize([
            ['statut' => 'confirmée', 'date_creation' => '2026-01-01', 'devise' => 'EUR', 'prix_vente' => '100.00', 'prix_net' => '80.00'],
            ['statut' => 'annulée', 'date_creation' => '2026-01-01', 'devise' => 'EUR', 'prix_vente' => '999.00', 'prix_net' => '1.00'],
        ]);

        $this->assertSame('300.00', $result->value['revenue']);
        $this->assertSame('240.00', $result->value['net_cost']);
        $this->assertSame('60.00', $result->value['gross_margin']);
        $this->assertSame('20.00', $result->value['margin_rate_percent']);
        $this->assertSame('25.00', $result->value['markup_rate_percent']);
    }

    public function test_zero_revenue_returns_null_margin_rate(): void
    {
        $reader = Mockery::mock(ExchangeRateReader::class);
        $reader->shouldReceive('findByDateAndCurrency')->andReturnUsing(fn ($date, $currency) => new ExchangeRate(['devise' => $currency, 'taux_tnd' => '1.0000']));
        $result = (new FinancialService(new CurrencyService($reader)))->summarize([
            ['statut' => 'confirmée', 'date_creation' => '2026-01-01', 'devise' => 'TND', 'prix_vente' => '0.00', 'prix_net' => '0.00'],
        ]);
        $this->assertNull($result->value['margin_rate_percent']);
        $this->assertNull($result->value['markup_rate_percent']);
    }
}
