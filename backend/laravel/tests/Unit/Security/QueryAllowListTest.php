<?php

namespace Tests\Unit\Security;

use App\Security\QueryAllowList;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class QueryAllowListTest extends TestCase
{
    public function test_known_query_parts_are_allowed(): void
    {
        $this->assertSame('date_service', QueryAllowList::column('date_service'));
        $this->assertSame('produit', QueryAllowList::grouping('produit'));
        $this->assertSame('sum_prix_vente', QueryAllowList::aggregation('sum_prix_vente'));
        $this->assertSame('desc', QueryAllowList::direction('DESC'));
    }

    public function test_sql_injection_is_rejected_for_identifier_inputs(): void
    {
        foreach (['id desc; DROP TABLE bookings', 'prix_vente) --', 'date_service, id'] as $value) {
            try {
                QueryAllowList::column($value);
                $this->fail('Une valeur SQL non autorisée a été acceptée.');
            } catch (InvalidArgumentException) {
                $this->addToAssertionCount(1);
            }
        }

        $this->expectException(InvalidArgumentException::class);
        QueryAllowList::direction('desc; DROP TABLE bookings');
    }
}
