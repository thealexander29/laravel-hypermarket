<?php

namespace Tests\Unit\Models;

use App\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_role_is_model(): void
    {
        $role = Role::factory()->create();
        $this->assertInstanceOf(Role::class, $role);
    }
}
