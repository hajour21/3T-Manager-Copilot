<?php

namespace Tests\Unit\Models;

use App\Enums\BookingChannel;
use App\Enums\BookingStatus;
use App\Enums\Currency;
use App\Enums\ProductType;
use App\Models\Agency;
use App\Models\Booking;
use App\Models\BusinessModel;
use App\Models\Client;
use App\Models\ExchangeRate;
use App\Models\Hotel;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use LogicException;
use Tests\TestCase;

class BusinessModelsTest extends TestCase
{
    public function test_business_models_use_the_business_connection_without_timestamps(): void
    {
        foreach ([new Agency, new Client, new Supplier, new Hotel, new Booking, new ExchangeRate] as $model) {
            $this->assertInstanceOf(BusinessModel::class, $model);
            $this->assertSame('business', $model->getConnectionName());
            $this->assertFalse($model->usesTimestamps());
        }
    }

    public function test_tables_and_exchange_rate_has_no_artificial_id(): void
    {
        $this->assertSame('agencies', (new Agency)->getTable());
        $this->assertSame('clients', (new Client)->getTable());
        $this->assertSame('fournisseurs', (new Supplier)->getTable());
        $this->assertSame('hotels', (new Hotel)->getTable());
        $this->assertSame('bookings', (new Booking)->getTable());
        $exchangeRate = new ExchangeRate;
        $this->assertSame('exchange_rates', $exchangeRate->getTable());
        $this->assertNull($exchangeRate->getKeyName());
        $this->assertFalse($exchangeRate->getIncrementing());
    }

    public function test_relations_are_explicitly_configured(): void
    {
        $this->assertInstanceOf(HasMany::class, (new Agency)->bookings());
        $this->assertInstanceOf(HasMany::class, (new Client)->bookings());
        $this->assertInstanceOf(HasMany::class, (new Supplier)->bookings());
        $this->assertInstanceOf(HasMany::class, (new Supplier)->hotels());
        $this->assertInstanceOf(BelongsTo::class, (new Hotel)->supplier());
        $this->assertInstanceOf(HasMany::class, (new Hotel)->bookings());
        $this->assertInstanceOf(BelongsTo::class, (new Booking)->agency());
        $this->assertInstanceOf(BelongsTo::class, (new Booking)->client());
        $this->assertInstanceOf(BelongsTo::class, (new Booking)->supplier());
        $this->assertInstanceOf(BelongsTo::class, (new Booking)->hotel());
    }

    public function test_financial_casts_remain_strings_and_business_enums_are_explicit(): void
    {
        $casts = (new Booking)->getCasts();
        $this->assertSame('decimal:2', $casts['prix_net']);
        $this->assertSame('decimal:2', $casts['prix_vente']);
        $this->assertSame(ProductType::class, $casts['produit']);
        $this->assertSame(BookingStatus::class, $casts['statut']);
        $this->assertSame(BookingChannel::class, $casts['canal']);
        $this->assertSame(Currency::class, $casts['devise']);
        $this->assertSame('decimal:4', (new ExchangeRate)->getCasts()['taux_tnd']);
    }

    public function test_business_models_reject_writes_before_database_access(): void
    {
        $this->expectException(LogicException::class);
        (new Booking)->save();
    }

    public function test_supplier_names_are_not_used_as_identity(): void
    {
        $first = new Supplier(['id' => 1, 'nom' => 'Atlas Travel']);
        $second = new Supplier(['id' => 2, 'nom' => 'Atlas Travel']);

        $this->assertSame($first->nom, $second->nom);
        $this->assertNotSame($first->getKey(), $second->getKey());
    }
}
