<?php

namespace Tests\Unit\Console\Commands\Delivery;

use App\Components\ShippingMethod\CDEK;
use App\Enums\Delivery\CDEKShippingStatusEnum;
use App\Enums\Delivery\ShippingStatusEnum;
use App\Enums\ShippingMethod\ShippingMethodEnum;
use App\Models\Delivery;
use App\Models\Order;
use App\Models\Region;
use App\Models\ShippingMethod;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery\MockInterface;
use Tests\TestCase;
use Tests\Traits\DeliveryTrait;

class SynchronizeStatusCommandTest extends TestCase
{
    use DeliveryTrait;
    use RefreshDatabase;
    protected const string COMMAND_NAME = 'delivery:synchronize-status';

    public function test_a_shipping_method_load_command_can_be_ran(): void
    {
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        $warehouse = Warehouse::factory()->create(['city' => $city]);
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::CDEK->value]);
        $delivery = Delivery::factory()->create([
            'order_id'           => $order->id,
            'shipping_method_id' => $shippingMethod->id,
            'warehouse_id'       => $warehouse->id,
            'status'             => ShippingStatusEnum::SENT->value,
        ]);
        $cdekOrder = $this->makeCDEKOrderWithStatus(CDEKShippingStatusEnum::READY);
        $this->partialMock(CDEK::class, function (MockInterface $mock) use ($cdekOrder) {
            $mock->shouldAllowMockingProtectedMethods();
            $mock->shouldReceive('getOrder')->once()->andReturn($cdekOrder);
        });
        $this->artisan(self::COMMAND_NAME)->assertExitCode(0);
        $updatedDelivery = Delivery::query()->find($delivery->id);
        $this->assertEquals(ShippingStatusEnum::WAS_READY_TO_ISSUE->value, $updatedDelivery->status);
    }

    public function test_a_shipping_method_load_command_with_shipping_status_is_same_can_be_ran(): void
    {
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        $warehouse = Warehouse::factory()->create(['city' => $city]);
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::CDEK->value]);
        $delivery = Delivery::factory()->create([
            'order_id'           => $order->id,
            'shipping_method_id' => $shippingMethod->id,
            'warehouse_id'       => $warehouse->id,
            'status'             => ShippingStatusEnum::SENT->value,
        ]);
        $cdekOrder = $this->makeCDEKOrderWithStatus(CDEKShippingStatusEnum::PROCESSING);
        $this->partialMock(CDEK::class, function (MockInterface $mock) use ($cdekOrder) {
            $mock->shouldAllowMockingProtectedMethods();
            $mock->shouldReceive('getOrder')->once()->andReturn($cdekOrder);
        });
        $this->artisan(self::COMMAND_NAME)->assertExitCode(0);
        $updatedDelivery = Delivery::query()->find($delivery->id);
        $this->assertEquals(ShippingStatusEnum::SENT->value, $updatedDelivery->status);
    }

    public function test_a_shipping_method_load_command_with_not_available_deliveries_can_be_ran(): void
    {
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        $warehouse = Warehouse::factory()->create(['city' => $city]);
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::CDEK->value]);
        $shippingMethod2 = ShippingMethod::factory()->create(['code' => 'test']);
        $delivery = Delivery::factory()->create([
            'order_id'           => $order->id,
            'shipping_method_id' => $shippingMethod->id,
            'warehouse_id'       => $warehouse->id,
            'status'             => ShippingStatusEnum::CANCELED->value,
        ]);
        $delivery2 = Delivery::factory()->create([
            'order_id'           => $order->id,
            'shipping_method_id' => $shippingMethod2->id,
            'warehouse_id'       => $warehouse->id,
            'status'             => ShippingStatusEnum::SENT->value,
        ]);
        $cdekOrder = $this->makeCDEKOrderWithStatus(CDEKShippingStatusEnum::READY);
        $this->partialMock(CDEK::class, function (MockInterface $mock) use ($cdekOrder) {
            $mock->shouldAllowMockingProtectedMethods();
            $mock->shouldReceive('getOrder')->never()->andReturn($cdekOrder);
        });
        $this->artisan(self::COMMAND_NAME)->assertExitCode(0);
        $updatedDelivery = Delivery::query()->find($delivery->id);
        $updatedDelivery2 = Delivery::query()->find($delivery2->id);
        $this->assertEquals(ShippingStatusEnum::CANCELED->value, $updatedDelivery->status);
        $this->assertEquals(ShippingStatusEnum::SENT->value, $updatedDelivery2->status);
    }
}
