<?php

namespace Tests\Unit\Models;

use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Collection;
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

    public function test_a_warehouse_has_parent(): void
    {
        $createdParent = Warehouse::factory()->create();
        $parent = Warehouse::query()->find($createdParent->id);
        $warehouse = Warehouse::factory()->create(['parent_id' => $parent->id]);
        $this->assertEquals($parent->title, $warehouse->parent->title);
        $this->assertInstanceOf(Warehouse::class, $warehouse->parent);
    }

    public function test_a_warehouse_has_children(): void
    {
        $warehouse = Warehouse::factory()->create();
        Warehouse::factory(2)->create(['parent_id' => $warehouse->id]);
        $children = Warehouse::query()->where('parent_id', $warehouse->id)->get();
        $this->assertEquals(
            $children->pluck('title')->toArray(),
            $warehouse->children->pluck('title')->toArray()
        );
        $this->assertInstanceOf(Collection::class, $warehouse->children);
    }

    public function test_a_warehouse_can_get_term_attribute(): void
    {
        $createdParentWarehouse = Warehouse::factory()->create(['parent_term' => 2]);
        $parentWarehouse = Warehouse::query()->find($createdParentWarehouse->id);
        $warehouse = Warehouse::factory()->create([
            'parent_id'   => $parentWarehouse->id,
            'parent_term' => 3,
        ]);
        $this->assertEquals(2, $parentWarehouse->term);
        $this->assertEquals(5, $warehouse->term);
    }
}
