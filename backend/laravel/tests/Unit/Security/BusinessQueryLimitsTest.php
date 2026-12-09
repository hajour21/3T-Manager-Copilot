<?php

namespace Tests\Unit\Security;

use App\Security\BusinessQueryLimits;
use InvalidArgumentException;
use Tests\TestCase;

class BusinessQueryLimitsTest extends TestCase
{
    public function test_page_size_is_capped_by_configuration(): void
    {
        config(['3t.sql_max_page_size' => 25]);

        $this->assertSame(25, BusinessQueryLimits::pageSize(100));
    }

    public function test_parameter_and_grouping_limits_are_enforced(): void
    {
        config(['3t.sql_max_parameters' => 1, '3t.sql_max_groupings' => 1]);

        $this->expectException(InvalidArgumentException::class);
        BusinessQueryLimits::parameters(['a' => 1, 'b' => 2]);
    }

    public function test_non_positive_page_size_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);
        BusinessQueryLimits::pageSize(0);
    }
}
