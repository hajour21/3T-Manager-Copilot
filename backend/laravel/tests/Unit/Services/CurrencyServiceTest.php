<?php

namespace Tests\Unit\Services;

use App\Contracts\ExchangeRateReader;
use App\Models\ExchangeRate;
use App\Services\CurrencyService;
use Mockery;
use Tests\TestCase;

class CurrencyServiceTest extends TestCase
{
    public function test_eur_to_tnd_uses_the_rate_for_the_same_date(): void
    {
        $reader = Mockery::mock(ExchangeRateReader::class);
        $reader->shouldReceive('findByDateAndCurrency')->with('2026-01-01', 'EUR')->andReturn($this->rate('EUR', '3.2500'));
        $reader->shouldReceive('findByDateAndCurrency')->with('2026-01-01', 'TND')->andReturn($this->rate('TND', '1.0000'));

        $result = (new CurrencyService($reader))->convert('2026-01-01', '10.00', 'EUR', 'TND');
        $this->assertSame('32.50', $result->amount);
        $this->assertTrue($result->available);
    }

    public function test_eur_to_usd_and_tnd_to_tnd_are_exact(): void
    {
        $reader = Mockery::mock(ExchangeRateReader::class);
        $reader->shouldReceive('findByDateAndCurrency')->with('2026-01-01', 'EUR')->andReturn($this->rate('EUR', '3.2500'));
        $reader->shouldReceive('findByDateAndCurrency')->with('2026-01-01', 'USD')->andReturn($this->rate('USD', '3.0000'));
        $service = new CurrencyService($reader);

        $this->assertSame('10.83', $service->convert('2026-01-01', '10', 'EUR', 'USD')->amount);
        $this->assertSame('10.00', $service->convert('2026-01-01', '10', 'TND', 'TND')->amount);
    }

    public function test_missing_rate_is_unavailable_and_not_invented(): void
    {
        $reader = Mockery::mock(ExchangeRateReader::class);
        $reader->shouldReceive('findByDateAndCurrency')->with('2026-01-01', 'EUR')->andReturnNull();
        $reader->shouldReceive('findByDateAndCurrency')->with('2026-01-01', 'TND')->andReturn($this->rate('TND', '1.0000'));

        $result = (new CurrencyService($reader))->convert('2026-01-01', '10', 'EUR', 'TND');
        $this->assertFalse($result->available);
        $this->assertSame('0.00', $result->amount);
    }

    private function rate(string $currency, string $value): ExchangeRate
    {
        return new ExchangeRate(['devise' => $currency, 'taux_tnd' => $value]);
    }
}
