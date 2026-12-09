<?php

namespace Tests\Unit\Models;

use App\Models\User;
use Tests\TestCase;

class UserSecurityTest extends TestCase
{
    public function test_password_and_remember_token_are_hidden(): void
    {
        $user = new User(['name' => 'Manager', 'email' => 'manager@example.com', 'password' => 'secret', 'role' => 'MANAGER']);
        $this->assertContains('password', $user->getHidden());
        $this->assertContains('remember_token', $user->getHidden());
        $this->assertSame('MANAGER', $user->role);
    }
}
