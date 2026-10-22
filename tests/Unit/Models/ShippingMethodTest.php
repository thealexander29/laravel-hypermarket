<?php

namespace Tests\Unit\Models;

use App\Models\ShippingMethod;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShippingMethodTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_shipping_method_is_model(): void
    {
        $shippingMethod = ShippingMethod::factory()->create();
        $this->assertInstanceOf(ShippingMethod::class, $shippingMethod);
    }
}
