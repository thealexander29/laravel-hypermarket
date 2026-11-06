<?php

namespace Tests\Unit\Models;

use App\Models\Region;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegionTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_region_is_model(): void
    {
        $region = Region::factory()->create();
        $this->assertInstanceOf(Region::class, $region);
    }
}
