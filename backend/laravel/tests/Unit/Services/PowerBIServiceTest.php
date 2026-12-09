<?php

namespace Tests\Unit\Services;

use App\Services\PowerBIService;
use Tests\TestCase;

class PowerBIServiceTest extends TestCase
{
    public function test_unconfigured_powerbi_is_explicitly_reported(): void
    {
        config(['3t.powerbi.enabled' => false]);

        $status = (new PowerBIService)->status();

        $this->assertSame('not_configured', $status['status']);
        $this->assertSame([], $status['reports']);
    }
}
