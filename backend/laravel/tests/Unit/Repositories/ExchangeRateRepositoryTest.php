<?php

namespace Tests\Unit\Repositories;

use App\Repositories\ExchangeRateRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ExchangeRateRepositoryTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config(['database.connections.business' => [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]]);
        DB::purge('business');

        Schema::connection('business')->create('exchange_rates', function ($table): void {
            $table->date('date_taux');
            $table->string('devise', 3);
            $table->decimal('taux_tnd', 12, 4);
            $table->primary(['date_taux', 'devise']);
        });
        DB::connection('business')->table('exchange_rates')->insert([
            'date_taux' => '2025-12-01',
            'devise' => 'EUR',
            'taux_tnd' => '3.2910',
        ]);
    }

    public function test_lookup_requires_both_date_and_currency(): void
    {
        $repository = new ExchangeRateRepository;

        $rate = $repository->findByDateAndCurrency('2025-12-01', 'EUR');
        $this->assertNotNull($rate);
        $this->assertSame('EUR', $rate->devise);
        $this->assertIsString($rate->taux_tnd);
        $this->assertSame('3.2910', $rate->taux_tnd);
        $this->assertNull($repository->findByDateAndCurrency('2025-12-02', 'EUR'));
        $this->assertNull($repository->findByDateAndCurrency('2025-12-01', 'USD'));
    }
}
