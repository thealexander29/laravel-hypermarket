<?php

namespace Tests\Unit\Models;

use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WarehouseTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_warehouse_is_model(): void
    {
        $warehouse = Warehouse::factory()->create();
        $this->assertInstanceOf(Warehouse::class, $warehouse);
    }
}
