<?php

namespace Tests\Unit\Exceptions;

use App\Exceptions\ForbiddenScopeException;
use App\Exceptions\MissingExchangeRateException;
use PHPUnit\Framework\TestCase;

class BusinessExceptionTest extends TestCase
{
    public function test_business_exceptions_have_stable_codes_and_statuses(): void
    {
        $this->assertSame('FORBIDDEN_SCOPE', (new ForbiddenScopeException)->errorCode);
        $this->assertSame(403, (new ForbiddenScopeException)->httpStatus);
        $this->assertSame('MISSING_EXCHANGE_RATE', (new MissingExchangeRateException)->errorCode);
    }
}
