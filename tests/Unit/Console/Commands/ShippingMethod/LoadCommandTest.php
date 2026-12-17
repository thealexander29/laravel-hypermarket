<?php

namespace Tests\Unit\Console\Commands\ShippingMethod;

use App\Enums\ShippingMethod\ShippingMethodEnum;
use App\Models\ShippingMethod;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;
use Tests\Traits\ShippingTrait;

class LoadCommandTest extends TestCase
{
    use ShippingTrait;
    use RefreshDatabase;
    protected const string COMMAND_NAME = 'shipping-method:load';
    protected const string PICKUP_ALL_SHIPPINGS_CACHE_KEY = 'pickup:all_shippings';
    protected const string CDEK_ALL_SHIPPINGS_CACHE_KEY = 'cdek:all_shippings';

    public function test_a_shipping_method_load_command_can_be_ran(): void
    {
        ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        ShippingMethod::factory()->create(['code' => ShippingMethodEnum::CDEK->value]);
        $warehouse = Warehouse::factory()->create(['city' => 'Москва']);
        $pickupShippings = [
            $warehouse->city => [
                $warehouse->uuid => [
                    'uuid'      => $warehouse->uuid,
                    'name'      => $warehouse->title,
                    'region'    => $warehouse->region,
                    'city'      => $warehouse->city,
                    'address'   => $warehouse->address,
                    'latitude'  => $warehouse->latitude ?? null,
                    'longitude' => $warehouse->longitude ?? null,
                    'phone'     => $warehouse->phone ?? null,
                    'comment'   => $warehouse->comment ?? null,
                ]
            ],
        ];
        $this->mockCDEKShippings();
        $this->artisan(self::COMMAND_NAME)
            ->expectsOutput('Доставки успешно загружены.')
            ->assertExitCode(0);
        $this->assertEquals($pickupShippings, Cache::get(self::PICKUP_ALL_SHIPPINGS_CACHE_KEY));
        $this->assertEquals($this->makeCDEKShippings(), Cache::get(self::CDEK_ALL_SHIPPINGS_CACHE_KEY));
    }
}
