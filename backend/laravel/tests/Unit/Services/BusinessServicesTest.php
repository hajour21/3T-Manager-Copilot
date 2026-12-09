<?php

namespace Tests\Unit\Services;

use App\Services\BookingService;
use App\Services\CancellationService;
use App\Services\DestinationService;
use App\Services\EntityResolutionService;
use LogicException;
use Tests\TestCase;

class BusinessServicesTest extends TestCase
{
    public function test_cancellation_rate_keeps_all_eligible_bookings(): void
    {
        $result = (new CancellationService)->rate([
            ['statut' => 'confirmée'], ['statut' => 'annulée'], ['statut' => 'confirmée'],
        ]);
        $this->assertSame(33.33, $result->value['rate_percent']);
        $this->assertSame(3, $result->value['total']);
    }

    public function test_empty_cancellation_denominator_returns_zero(): void
    {
        $this->assertSame(0.0, (new CancellationService)->rate([])->value['rate_percent']);
    }

    public function test_resolution_returns_homonymous_candidates(): void
    {
        $result = (new EntityResolutionService)->findCandidates('supplier', 'ATLAS travel', [
            ['id' => 1, 'nom' => 'Átlas Travel', 'pays' => 'Tunisie'],
            ['id' => 2, 'nom' => 'Atlas Travel', 'pays' => 'Maroc'],
        ]);
        $this->assertCount(2, $result);
    }

    public function test_booking_distribution_and_destination_boundary_are_explicit(): void
    {
        $result = (new BookingService)->distribution([['produit' => 'hotel'], ['produit' => 'hotel'], ['produit' => 'vol']], 'produit');
        $this->assertSame(['hotel' => 2, 'vol' => 1], $result->value);
        $this->expectException(LogicException::class);
        (new DestinationService)->analyze([]);
    }
}
