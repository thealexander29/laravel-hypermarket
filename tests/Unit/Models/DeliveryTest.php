<?php

namespace Tests\Unit\Models;

use App\Enums\Delivery\ShippingStatusEnum;
use App\Enums\ShippingMethod\ShippingMethodEnum;
use App\Models\Order;
use App\Models\ShippingMethod;
use App\Models\Delivery;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeliveryTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_delivery_is_model(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        $shippingMethod = ShippingMethod::factory()->create();
        $warehouse = Warehouse::factory()->create();
        $delivery = Delivery::factory()->create([
            'order_id'           => $order->id,
            'shipping_method_id' => $shippingMethod->id,
            'warehouse_id'       => $warehouse->id,
        ]);
        $this->assertInstanceOf(Delivery::class, $delivery);
    }

    public function test_a_delivery_has_order(): void
    {
        $user = User::factory()->create();
        $createdOrder = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        $order = Order::query()->find($createdOrder->id);
        $shippingMethod = ShippingMethod::factory()->create();
        $warehouse = Warehouse::factory()->create();
        $delivery = Delivery::factory()->create([
            'order_id'           => $order->id,
            'shipping_method_id' => $shippingMethod->id,
            'warehouse_id'       => $warehouse->id,
        ]);
        $this->assertEquals($order, $delivery->order);
        $this->assertInstanceOf(Order::class, $delivery->order);
    }

    public function test_a_delivery_has_hipping_method(): void
    {
        $user = User::factory()->create();
        $createdOrder = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        $order = Order::query()->find($createdOrder->id);
        $createdShippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $shippingMethod = ShippingMethod::query()->find($createdShippingMethod->id);
        $warehouse = Warehouse::factory()->create();
        $delivery = Delivery::factory()->create([
            'order_id'           => $order->id,
            'shipping_method_id' => $shippingMethod->id,
            'warehouse_id'       => $warehouse->id,
        ]);
        $this->assertEquals($shippingMethod, $delivery->shippingMethod);
        $this->assertInstanceOf(ShippingMethod::class, $delivery->shippingMethod);
    }

    public function test_a_delivery_can_get_status_title_attribute(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        $shippingMethod = ShippingMethod::factory()->create();
        $warehouse = Warehouse::factory()->create();
        $delivery = Delivery::factory()->create([
            'order_id'           => $order->id,
            'shipping_method_id' => $shippingMethod->id,
            'warehouse_id'       => $warehouse->id,
            'status'             => ShippingStatusEnum::SUCCEEDED->value,
        ]);
        $this->assertEquals(
            ShippingStatusEnum::titles()[ShippingStatusEnum::SUCCEEDED->value],
            $delivery->status_title
        );
    }

    public function test_a_delivery_can_get_is_delivered_attribute(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        $shippingMethod = ShippingMethod::factory()->create();
        $warehouse = Warehouse::factory()->create();
        $delivery = Delivery::factory()->create([
            'order_id'           => $order->id,
            'shipping_method_id' => $shippingMethod->id,
            'warehouse_id'       => $warehouse->id,
            'status'             => ShippingStatusEnum::SUCCEEDED->value,
        ]);
        $delivery2 = Delivery::factory()->create([
            'order_id'           => $order->id,
            'shipping_method_id' => $shippingMethod->id,
            'warehouse_id'       => $warehouse->id,
            'status'             => ShippingStatusEnum::SENT->value,
        ]);
        $this->assertTrue($delivery->is_delivered);
        $this->assertFalse($delivery2->is_delivered);
    }

    public function test_a_delivery_can_get_is_canceled_attribute(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        $shippingMethod = ShippingMethod::factory()->create();
        $warehouse = Warehouse::factory()->create();
        $delivery = Delivery::factory()->create([
            'order_id'           => $order->id,
            'shipping_method_id' => $shippingMethod->id,
            'warehouse_id'       => $warehouse->id,
            'status'             => ShippingStatusEnum::CANCELED->value,
        ]);
        $delivery2 = Delivery::factory()->create([
            'order_id'           => $order->id,
            'shipping_method_id' => $shippingMethod->id,
            'warehouse_id'       => $warehouse->id,
            'status'             => ShippingStatusEnum::SENT->value,
        ]);
        $this->assertTrue($delivery->is_canceled);
        $this->assertFalse($delivery2->is_canceled);
    }

    public function test_a_delivery_can_get_is_ready_attribute(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        $shippingMethod = ShippingMethod::factory()->create();
        $warehouse = Warehouse::factory()->create();
        $delivery = Delivery::factory()->create([
            'order_id'           => $order->id,
            'shipping_method_id' => $shippingMethod->id,
            'warehouse_id'       => $warehouse->id,
            'status'             => ShippingStatusEnum::WAS_READY_TO_ISSUE->value,
        ]);
        $delivery2 = Delivery::factory()->create([
            'order_id'           => $order->id,
            'shipping_method_id' => $shippingMethod->id,
            'warehouse_id'       => $warehouse->id,
            'status'             => ShippingStatusEnum::SENT->value,
        ]);
        $this->assertTrue($delivery->is_ready);
        $this->assertFalse($delivery2->is_ready);
    }

    public function test_a_delivery_can_get_is_invalided_attribute(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        $shippingMethod = ShippingMethod::factory()->create();
        $warehouse = Warehouse::factory()->create();
        $delivery = Delivery::factory()->create([
            'order_id'           => $order->id,
            'shipping_method_id' => $shippingMethod->id,
            'warehouse_id'       => $warehouse->id,
            'status'             => ShippingStatusEnum::INVALIDED->value,
        ]);
        $delivery2 = Delivery::factory()->create([
            'order_id'           => $order->id,
            'shipping_method_id' => $shippingMethod->id,
            'warehouse_id'       => $warehouse->id,
            'status'             => ShippingStatusEnum::SENT->value,
        ]);
        $this->assertTrue($delivery->is_invalided);
        $this->assertFalse($delivery2->is_invalided);
    }

    public function test_a_delivery_can_get_can_send_attribute(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $shippingMethod2 = ShippingMethod::factory()->create(['code' => 'test']);
        $warehouse = Warehouse::factory()->create();
        $delivery = Delivery::factory()->create([
            'order_id'           => $order->id,
            'shipping_method_id' => $shippingMethod->id,
            'warehouse_id'       => $warehouse->id,
            'status'             => ShippingStatusEnum::CREATED->value,
        ]);
        $delivery2 = Delivery::factory()->create([
            'order_id'           => $order->id,
            'shipping_method_id' => $shippingMethod->id,
            'warehouse_id'       => $warehouse->id,
            'status'             => ShippingStatusEnum::SENT->value,
        ]);
        $delivery3 = Delivery::factory()->create([
            'order_id'           => $order->id,
            'shipping_method_id' => $shippingMethod2->id,
            'warehouse_id'       => $warehouse->id,
            'status'             => ShippingStatusEnum::CREATED->value,
        ]);
        $this->assertTrue($delivery->can_send);
        $this->assertFalse($delivery2->can_send);
        $this->assertFalse($delivery3->can_send);
    }

    public function test_a_delivery_can_get_can_set_ready_attribute(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $shippingMethod2 = ShippingMethod::factory()->create(['code' => 'test']);
        $warehouse = Warehouse::factory()->create();
        $delivery = Delivery::factory()->create([
            'order_id'           => $order->id,
            'shipping_method_id' => $shippingMethod->id,
            'warehouse_id'       => $warehouse->id,
            'status'             => ShippingStatusEnum::SENT->value,
        ]);
        $delivery2 = Delivery::factory()->create([
            'order_id'           => $order->id,
            'shipping_method_id' => $shippingMethod->id,
            'warehouse_id'       => $warehouse->id,
            'status'             => ShippingStatusEnum::WAS_READY_TO_ISSUE->value,
        ]);
        $delivery3 = Delivery::factory()->create([
            'order_id'           => $order->id,
            'shipping_method_id' => $shippingMethod2->id,
            'warehouse_id'       => $warehouse->id,
            'status'             => ShippingStatusEnum::SENT->value,
        ]);
        $this->assertTrue($delivery->can_set_ready);
        $this->assertFalse($delivery2->can_set_ready);
        $this->assertFalse($delivery3->can_set_ready);
    }
}
