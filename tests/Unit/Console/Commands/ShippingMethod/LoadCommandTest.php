<?php

namespace Console\Commands\ShippingMethod;

use App\Components\ShippingMethod\CDEK;
use App\Components\ShippingMethod\Pickup;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Mockery\MockInterface;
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
        $allShippings = $this->makeAllShippings();
        $this->partialMock(Pickup::class, function (MockInterface $mock) use ($allShippings) {
            $mock->shouldAllowMockingProtectedMethods();
            $mock->shouldReceive('loadAllShippingsAsArray')->once()->andReturn($allShippings);
        });
        $this->partialMock(CDEK::class, function (MockInterface $mock) use ($allShippings) {
            $mock->shouldAllowMockingProtectedMethods();
            $mock->shouldReceive('loadAllShippingsAsArray')->once()->andReturn($allShippings);
        });
        $this->artisan(self::COMMAND_NAME)
            ->expectsOutput('Доставки успешно загружены.')
            ->assertExitCode(0);
        $this->assertEquals($allShippings, Cache::get(self::PICKUP_ALL_SHIPPINGS_CACHE_KEY));
        $this->assertEquals($allShippings, Cache::get(self::CDEK_ALL_SHIPPINGS_CACHE_KEY));
    }
}
