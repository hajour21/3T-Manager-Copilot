<?php

namespace Tests\Unit\Security;

use PHPUnit\Framework\TestCase;

class RolesScriptTest extends TestCase
{
    public function test_roles_script_contains_no_secret_or_runtime_password(): void
    {
        $script = file_get_contents(base_path('../../database/roles.sql'));

        $this->assertIsString($script);
        $this->assertStringNotContainsString('PASSWORD ', strtoupper($script));
        $this->assertStringContainsString('NOSUPERUSER', $script);
        $this->assertStringContainsString('NOBYPASSRLS', $script);
        $this->assertStringContainsString('REVOKE ALL ON DATABASE', $script);
    }
}
