<?php

namespace Tests\Feature\Admin;

use App\Components\ShippingMethod\CDEK;
use App\Enums\Delivery\ShippingStatusEnum;
use App\Enums\Order\OrderStatusEnum;
use App\Enums\ShippingMethod\ShippingMethodEnum;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Delivery;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductGroup;
use App\Models\ShippingMethod;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery\MockInterface;
use Tests\TestCase;
use Tests\Traits\EntityTrait;
use Tests\Traits\ShippingTrait;

class DeliveryTest extends TestCase
{
    use EntityTrait;
    use ShippingTrait;
    use RefreshDatabase;
    protected const string SEND_URI_TEMPLATE = '/admin/deliveries/{id}/send';
    protected const string SET_READY_URI_TEMPLATE = '/admin/deliveries/{id}/set-ready';

    protected function getSendUri(int|string $id): string
    {
        return str_replace(
            '{id}',
            $id,
            self::SEND_URI_TEMPLATE
        );
    }

    protected function getSetReadyUri(int|string $id): string
    {
        return str_replace(
            '{id}',
            $id,
            self::SET_READY_URI_TEMPLATE
        );
    }

    public function test_a_delivery_can_be_sent_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        Product::factory(3)->create();
        $products = Product::all();
        $createdOrder = Order::factory()->create([
            'user_id' => $user->id,
            'status' => OrderStatusEnum::CREATED->value,
        ]);
        $order = Order::query()->find($createdOrder->id);
        foreach ($products as $product) {
            Cart::factory()->create([
                'user_id'    => $user->id,
                'product_id' => $product->id,
                'order_id'   => $order->id,
            ]);
        }
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $warehouse = Warehouse::factory()->create();
        $delivery = Delivery::factory()->create([
            'order_id'           => $order->id,
            'shipping_method_id' => $shippingMethod->id,
            'warehouse_id'       => $warehouse->id,
            'status'             => ShippingStatusEnum::CREATED->value,
        ]);
        $this->assertTrue($delivery->can_send);
        Contact::factory()->create([
            'order_id' => $order->id,
            'name'     => $user->name,
            'email'    => $user->email,
            'phone'    => $user->phone,
        ]);
        $response = $this->actingAsAdmin()->post($this->getSendUri($delivery->id));
        $response->assertOk();
        $updatedDelivery = Delivery::query()->find($delivery->id);
        $this->assertEquals(ShippingStatusEnum::SENT->value, $updatedDelivery->status);
        $this->assertFalse($updatedDelivery->can_send);
        $response->assertSeeHtml($order->id);
        $response->assertSeeHtml($order->status);
        $response->assertSeeHtml($updatedDelivery->shippingMethod->title);
        $response->assertSeeHtml($updatedDelivery->shipping_uuid);
    }

    public function test_a_delivery_cannot_be_sent_by_guest(): void
    {
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        Product::factory(3)->create();
        $products = Product::all();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        foreach ($products as $product) {
            Cart::factory()->create([
                'user_id'    => $user->id,
                'product_id' => $product->id,
                'order_id'   => $order->id,
            ]);
        }
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $warehouse = Warehouse::factory()->create();
        $delivery = Delivery::factory()->create([
            'order_id'           => $order->id,
            'shipping_method_id' => $shippingMethod->id,
            'warehouse_id'       => $warehouse->id,
            'status'             => ShippingStatusEnum::CREATED->value,
        ]);
        Contact::factory()->create([
            'order_id' => $order->id,
            'name'     => $user->name,
            'email'    => $user->email,
            'phone'    => $user->phone,
        ]);
        $response = $this->post($this->getSendUri($delivery->id));
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_a_delivery_cannot_be_sent_by_user(): void
    {
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        Product::factory(3)->create();
        $products = Product::all();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        foreach ($products as $product) {
            Cart::factory()->create([
                'user_id'    => $user->id,
                'product_id' => $product->id,
                'order_id'   => $order->id,
            ]);
        }
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $warehouse = Warehouse::factory()->create();
        $delivery = Delivery::factory()->create([
            'order_id'           => $order->id,
            'shipping_method_id' => $shippingMethod->id,
            'warehouse_id'       => $warehouse->id,
            'status'             => ShippingStatusEnum::CREATED->value,
        ]);
        Contact::factory()->create([
            'order_id' => $order->id,
            'name'     => $user->name,
            'email'    => $user->email,
            'phone'    => $user->phone,
        ]);
        $response = $this->actingAs($user)->post($this->getSendUri($delivery->id));
        $response->assertForbidden();
    }

    public function test_a_delivery_with_not_available_status_cannot_be_sent(): void
    {
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        Product::factory(3)->create();
        $products = Product::all();
        $createdOrder = Order::factory()->create([
            'user_id' => $user->id,
            'status'  => OrderStatusEnum::SUCCEEDED->value,
        ]);
        $order = Order::query()->find($createdOrder->id);
        foreach ($products as $product) {
            Cart::factory()->create([
                'user_id'    => $user->id,
                'product_id' => $product->id,
                'order_id'   => $order->id,
            ]);
        }
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $warehouse = Warehouse::factory()->create();
        $delivery = Delivery::factory()->create([
            'order_id'           => $order->id,
            'shipping_method_id' => $shippingMethod->id,
            'warehouse_id'       => $warehouse->id,
            'status'             => ShippingStatusEnum::SENT->value,
        ]);
        Contact::factory()->create([
            'order_id' => $order->id,
            'name'     => $user->name,
            'email'    => $user->email,
            'phone'    => $user->phone,
        ]);
        $this->assertFalse($delivery->can_send);
        $response = $this->actingAsAdmin()->post($this->getSendUri($delivery->id));
        $response->assertBadRequest();
    }

    public function test_a_delivery_with_not_available_shipping_method_cannot_be_sent(): void
    {
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        Product::factory(3)->create();
        $products = Product::all();
        $createdOrder = Order::factory()->create([
            'user_id' => $user->id,
            'status'  => OrderStatusEnum::SUCCEEDED->value,
        ]);
        $order = Order::query()->find($createdOrder->id);
        foreach ($products as $product) {
            Cart::factory()->create([
                'user_id'    => $user->id,
                'product_id' => $product->id,
                'order_id'   => $order->id,
            ]);
        }
        $shippingMethod = ShippingMethod::factory()->create(['code' => 'test']);
        $warehouse = Warehouse::factory()->create();
        $delivery = Delivery::factory()->create([
            'order_id'           => $order->id,
            'shipping_method_id' => $shippingMethod->id,
            'warehouse_id'       => $warehouse->id,
            'status'             => ShippingStatusEnum::CREATED->value,
        ]);
        Contact::factory()->create([
            'order_id' => $order->id,
            'name'     => $user->name,
            'email'    => $user->email,
            'phone'    => $user->phone,
        ]);
        $response = $this->actingAsAdmin()->post($this->getSendUri($delivery->id));
        $response->assertBadRequest();
    }

    public function test_a_delivery_with_shipping_method_is_cdek_can_be_sent(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        Product::factory(3)->create();
        $products = Product::all();
        $createdOrder = Order::factory()->create([
            'user_id' => $user->id,
            'status' => OrderStatusEnum::CREATED->value,
        ]);
        $order = Order::query()->find($createdOrder->id);
        foreach ($products as $product) {
            Cart::factory()->create([
                'user_id'    => $user->id,
                'product_id' => $product->id,
                'order_id'   => $order->id,
            ]);
        }
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::CDEK->value]);
        $warehouse = Warehouse::factory()->create();
        $delivery = Delivery::factory()->create([
            'order_id'           => $order->id,
            'shipping_method_id' => $shippingMethod->id,
            'warehouse_id'       => $warehouse->id,
            'status'             => ShippingStatusEnum::CREATED->value,
        ]);
        $this->assertTrue($delivery->can_send);
        Contact::factory()->create([
            'order_id' => $order->id,
            'name'     => $user->name,
            'email'    => $user->email,
            'phone'    => $user->phone,
        ]);
        $shippingOrderUuid = '23d93cac-000f-5000-8000-126628f15142';
        $this->partialMock(CDEK::class, function (MockInterface $mock) use ($shippingOrderUuid) {
            $mock->shouldAllowMockingProtectedMethods();
            $mock->shouldReceive('getTariffList')->once()->andReturn($this->makeCdekTariffs());
            $mock->shouldReceive('sendStoreOrder')->once()->andReturn($shippingOrderUuid);
        });
        $response = $this->actingAsAdmin()->post($this->getSendUri($delivery->id));
        $response->assertOk();
        $updatedDelivery = Delivery::query()->find($delivery->id);
        $this->assertEquals(ShippingStatusEnum::SENT->value, $updatedDelivery->status);
        $this->assertEquals($shippingOrderUuid, $updatedDelivery->shipping_order_uuid);
        $this->assertFalse($updatedDelivery->can_send);
        $response->assertSeeHtml($order->id);
        $response->assertSeeHtml($order->status);
        $response->assertSeeHtml($updatedDelivery->shippingMethod->title);
        $response->assertSeeHtml($updatedDelivery->shipping_uuid);
    }

    public function test_a_delivery_with_invalid_type_of_id_cannot_be_sent(): void
    {
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
            'status' => OrderStatusEnum::CREATED->value,
        ]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => $order->id,
        ]);
        Contact::factory()->create([
            'order_id' => $order->id,
            'name'     => $user->name,
            'email'    => $user->email,
            'phone'    => $user->phone,
        ]);
        $response = $this->actingAsAdmin()->post($this->getSendUri('test'));
        $response->assertNotFound();
    }

    public function test_a_delivery_with_invalid_value_of_id_cannot_be_sent(): void
    {
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
            'status' => OrderStatusEnum::CREATED->value,
        ]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => $order->id,
        ]);
        Contact::factory()->create([
            'order_id' => $order->id,
            'name'     => $user->name,
            'email'    => $user->email,
            'phone'    => $user->phone,
        ]);
        $response = $this->actingAsAdmin()->post($this->getSendUri(10));
        $response->assertNotFound();
    }

    public function test_a_delivery_can_be_set_ready_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        Product::factory(3)->create();
        $products = Product::all();
        $createdOrder = Order::factory()->create([
            'user_id' => $user->id,
            'status' => OrderStatusEnum::CREATED->value,
        ]);
        $order = Order::query()->find($createdOrder->id);
        foreach ($products as $product) {
            Cart::factory()->create([
                'user_id'    => $user->id,
                'product_id' => $product->id,
                'order_id'   => $order->id,
            ]);
        }
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $warehouse = Warehouse::factory()->create();
        $delivery = Delivery::factory()->create([
            'order_id'           => $order->id,
            'shipping_method_id' => $shippingMethod->id,
            'warehouse_id'       => $warehouse->id,
            'status'             => ShippingStatusEnum::SENT->value,
        ]);
        $this->assertTrue($delivery->can_set_ready);
        Contact::factory()->create([
            'order_id' => $order->id,
            'name'     => $user->name,
            'email'    => $user->email,
            'phone'    => $user->phone,
        ]);
        $response = $this->actingAsAdmin()->post($this->getSetReadyUri($delivery->id));
        $response->assertOk();
        $updatedDelivery = Delivery::query()->find($delivery->id);
        $this->assertEquals(ShippingStatusEnum::WAS_READY_TO_ISSUE->value, $updatedDelivery->status);
        $this->assertFalse($updatedDelivery->can_set_ready);
        $response->assertSeeHtml($order->id);
        $response->assertSeeHtml($order->status);
        $response->assertSeeHtml($updatedDelivery->shippingMethod->title);
        $response->assertSeeHtml($updatedDelivery->shipping_uuid);
    }

    public function test_a_delivery_cannot_be_set_ready_by_guest(): void
    {
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        Product::factory(3)->create();
        $products = Product::all();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        foreach ($products as $product) {
            Cart::factory()->create([
                'user_id'    => $user->id,
                'product_id' => $product->id,
                'order_id'   => $order->id,
            ]);
        }
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $warehouse = Warehouse::factory()->create();
        $delivery = Delivery::factory()->create([
            'order_id'           => $order->id,
            'shipping_method_id' => $shippingMethod->id,
            'warehouse_id'       => $warehouse->id,
            'status'             => ShippingStatusEnum::SENT->value,
        ]);
        Contact::factory()->create([
            'order_id' => $order->id,
            'name'     => $user->name,
            'email'    => $user->email,
            'phone'    => $user->phone,
        ]);
        $response = $this->post($this->getSetReadyUri($delivery->id));
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_a_delivery_cannot_be_set_ready_by_user(): void
    {
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        Product::factory(3)->create();
        $products = Product::all();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        foreach ($products as $product) {
            Cart::factory()->create([
                'user_id'    => $user->id,
                'product_id' => $product->id,
                'order_id'   => $order->id,
            ]);
        }
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $warehouse = Warehouse::factory()->create();
        $delivery = Delivery::factory()->create([
            'order_id'           => $order->id,
            'shipping_method_id' => $shippingMethod->id,
            'warehouse_id'       => $warehouse->id,
            'status'             => ShippingStatusEnum::SENT->value,
        ]);
        Contact::factory()->create([
            'order_id' => $order->id,
            'name'     => $user->name,
            'email'    => $user->email,
            'phone'    => $user->phone,
        ]);
        $response = $this->actingAs($user)->post($this->getSetReadyUri($delivery->id));
        $response->assertForbidden();
    }

    public function test_a_delivery_with_not_available_status_cannot_be_set_ready(): void
    {
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        Product::factory(3)->create();
        $products = Product::all();
        $createdOrder = Order::factory()->create([
            'user_id' => $user->id,
            'status'  => OrderStatusEnum::SUCCEEDED->value,
        ]);
        $order = Order::query()->find($createdOrder->id);
        foreach ($products as $product) {
            Cart::factory()->create([
                'user_id'    => $user->id,
                'product_id' => $product->id,
                'order_id'   => $order->id,
            ]);
        }
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $warehouse = Warehouse::factory()->create();
        $delivery = Delivery::factory()->create([
            'order_id'           => $order->id,
            'shipping_method_id' => $shippingMethod->id,
            'warehouse_id'       => $warehouse->id,
            'status'             => ShippingStatusEnum::WAS_READY_TO_ISSUE->value,
        ]);
        Contact::factory()->create([
            'order_id' => $order->id,
            'name'     => $user->name,
            'email'    => $user->email,
            'phone'    => $user->phone,
        ]);
        $this->assertFalse($delivery->can_set_ready);
        $response = $this->actingAsAdmin()->post($this->getSetReadyUri($delivery->id));
        $response->assertBadRequest();
    }

    public function test_a_delivery_with_not_available_shipping_method_cannot_be_set_ready(): void
    {
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        Product::factory(3)->create();
        $products = Product::all();
        $createdOrder = Order::factory()->create([
            'user_id' => $user->id,
            'status'  => OrderStatusEnum::SUCCEEDED->value,
        ]);
        $order = Order::query()->find($createdOrder->id);
        foreach ($products as $product) {
            Cart::factory()->create([
                'user_id'    => $user->id,
                'product_id' => $product->id,
                'order_id'   => $order->id,
            ]);
        }
        $shippingMethod = ShippingMethod::factory()->create(['code' => 'test']);
        $warehouse = Warehouse::factory()->create();
        $delivery = Delivery::factory()->create([
            'order_id'           => $order->id,
            'shipping_method_id' => $shippingMethod->id,
            'warehouse_id'       => $warehouse->id,
            'status'             => ShippingStatusEnum::SENT->value,
        ]);
        Contact::factory()->create([
            'order_id' => $order->id,
            'name'     => $user->name,
            'email'    => $user->email,
            'phone'    => $user->phone,
        ]);
        $response = $this->actingAsAdmin()->post($this->getSetReadyUri($delivery->id));
        $response->assertBadRequest();
    }

    public function test_a_delivery_with_shipping_method_is_cdek_cannot_be_set_ready(): void
    {
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        Product::factory(3)->create();
        $products = Product::all();
        $createdOrder = Order::factory()->create([
            'user_id' => $user->id,
            'status' => OrderStatusEnum::CREATED->value,
        ]);
        $order = Order::query()->find($createdOrder->id);
        foreach ($products as $product) {
            Cart::factory()->create([
                'user_id'    => $user->id,
                'product_id' => $product->id,
                'order_id'   => $order->id,
            ]);
        }
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::CDEK->value]);
        $warehouse = Warehouse::factory()->create();
        $delivery = Delivery::factory()->create([
            'order_id'           => $order->id,
            'shipping_method_id' => $shippingMethod->id,
            'warehouse_id'       => $warehouse->id,
            'status'             => ShippingStatusEnum::SENT->value,
        ]);
        $this->assertFalse($delivery->can_set_ready);
        Contact::factory()->create([
            'order_id' => $order->id,
            'name'     => $user->name,
            'email'    => $user->email,
            'phone'    => $user->phone,
        ]);
        $response = $this->actingAsAdmin()->post($this->getSetReadyUri($delivery->id));
        $response->assertBadRequest();
    }

    public function test_a_delivery_with_invalid_type_of_id_cannot_be_set_ready(): void
    {
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
            'status' => OrderStatusEnum::CREATED->value,
        ]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => $order->id,
        ]);
        Contact::factory()->create([
            'order_id' => $order->id,
            'name'     => $user->name,
            'email'    => $user->email,
            'phone'    => $user->phone,
        ]);
        $response = $this->actingAsAdmin()->post($this->getSetReadyUri('test'));
        $response->assertNotFound();
    }

    public function test_a_delivery_with_invalid_value_of_id_cannot_be_set_ready(): void
    {
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
            'status' => OrderStatusEnum::CREATED->value,
        ]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => $order->id,
        ]);
        Contact::factory()->create([
            'order_id' => $order->id,
            'name'     => $user->name,
            'email'    => $user->email,
            'phone'    => $user->phone,
        ]);
        $response = $this->actingAsAdmin()->post($this->getSetReadyUri(10));
        $response->assertNotFound();
    }
}
