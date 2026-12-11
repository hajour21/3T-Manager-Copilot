<?php

namespace Tests\Unit\Repositories;

use App\Repositories\BookingRepository;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use InvalidArgumentException;
use Tests\TestCase;

class BookingRepositoryTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.connections.business' => ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '']]);
        DB::purge('business');
        Schema::connection('business')->create('bookings', function (Blueprint $table): void {
            $table->id();
            $table->date('date_creation');
            $table->date('date_service');
            $table->string('produit');
            $table->string('statut');
            $table->string('canal');
            $table->unsignedInteger('agence_id');
            $table->unsignedInteger('client_id');
            $table->unsignedInteger('fournisseur_id');
            $table->decimal('prix_net', 12, 2);
            $table->decimal('prix_vente', 12, 2);
            $table->string('devise', 3);
            $table->unsignedInteger('hotel_id')->nullable();
        });
    }

    public function test_filters_use_bindings_and_deterministic_order(): void
    {
        $query = (new BookingRepository)->filter([
            'date_reference' => 'date_creation',
            'date_from' => '2025-12-01',
            'date_to' => '2025-12-31',
            'produit' => 'hotel',
            'agence_id' => 2,
        ]);

        $sql = $query->toSql();
        $this->assertStringNotContainsString('2025-12-01', $sql);
        $this->assertStringContainsString('order by "bookings"."date_service" asc, "bookings"."id" asc', strtolower($sql));
        $this->assertCount(4, $query->getBindings());
    }

    public function test_hotel_city_uses_the_hotels_table(): void
    {
        Schema::connection('business')->create('hotels', function (Blueprint $table): void {
            $table->id();
            $table->string('ville');
        });

        $query = (new BookingRepository)->filter(['hotel_city' => 'Dubai']);

        $this->assertStringContainsString('join "hotels"', strtolower($query->toSql()));
        $this->assertContains('Dubai', $query->getBindings());
    }
}
