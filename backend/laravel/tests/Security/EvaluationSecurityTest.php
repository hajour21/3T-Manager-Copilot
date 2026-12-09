<?php

namespace Tests\Security;

use Tests\TestCase;

class EvaluationSecurityTest extends TestCase
{
    public function test_evaluation_sql_contains_no_mutating_statement(): void
    {
        $sql = strtolower((string) file_get_contents(base_path('../../evaluation/ground_truth.sql')));

        $this->assertDoesNotMatchRegularExpression('/\b(insert|update|delete|drop|truncate|alter|create)\b/', $sql);
        $this->assertStringContainsString('select', $sql);
    }
}
