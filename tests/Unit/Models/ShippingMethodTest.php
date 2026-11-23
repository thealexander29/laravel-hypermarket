<?php

namespace Tests\Unit\Models;

use App\Enums\ShippingMethod\ShippingMethodEnum;
use App\Models\Region;
use App\Models\ShippingMethod;
use App\Models\User;
use App\Models\Warehouse;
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

    public function test_a_shipping_method_can_get_shippings_attribute(): void
    {
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $user = User::factory()->create(['region_id' => $region->id]);
        $warehouse = Warehouse::factory()->create(['city' => $city]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $shippingMethod2 = ShippingMethod::factory()->create();
        foreach ($shippingMethod->shippings as $shipping) {
            $this->actingAs($user)->assertEquals($warehouse->uuid, $shipping->uuid);
        }
        $this->assertEmpty($shippingMethod2->shippings);
    }
}
