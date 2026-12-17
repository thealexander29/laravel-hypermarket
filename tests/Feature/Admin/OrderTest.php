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
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\ProductGroup;
use App\Models\Region;
use App\Models\ShippingMethod;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery\MockInterface;
use Tests\TestCase;
use Tests\Traits\EntityTrait;
use Tests\Traits\ShippingTrait;

class OrderTest extends TestCase
{
    use EntityTrait;
    use ShippingTrait;
    use RefreshDatabase;
    public const string DATABASE = 'orders';
    public const string DELIVERIES_DATABASE = 'deliveries';
    protected const string INDEX_URI = '/admin/orders';
    protected const string STORE_URI = '/admin/orders';
    protected const string SHOW_URI_TEMPLATE = '/admin/orders/{id}';
    protected const string UPDATE_DELIVERY_URI_TEMPLATE = '/admin/orders/{order_id}/deliveries/{delivery_id}';

    protected function getUpdateDeliveryUri(int|string $orderId, int|string $deliveryId): string
    {
        return str_replace(
            ['{order_id}', '{delivery_id}'],
            [$orderId, $deliveryId],
            self::UPDATE_DELIVERY_URI_TEMPLATE
        );
    }

    public function test_a_order_index_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        User::factory()->create();
        Order::factory(10)->create();
        $orders = Order::all();
        $response = $this->actingAsAdmin()->get($this->getIndexUri());
        $response->assertOk();
        $response->assertSeeHtml($orders->pluck('id')->toArray());
        $response->assertSeeHtml($orders->pluck('date_added')->toArray());
        foreach ($orders as $order) {
            $response->assertSeeHtml(htmlspecialchars(json_encode("{$order->status_title}")));
        }
        $response->assertSeeHtml($orders->pluck('total_sum')->toArray());
        $response->assertSeeHtml($orders->pluck('total_weight')->toArray());
        $response->assertSeeHtml($orders->pluck('paid_amount')->toArray());
        $response->assertSeeHtml($orders->pluck('need_to_pay_amount')->toArray());
    }

    public function test_a_order_index_cannot_be_viewed_by_guest(): void
    {
        $response = $this->get($this->getIndexUri());
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_a_order_index_cannot_be_viewed_by_user(): void
    {
        $response = $this->actingAsUser()->get($this->getIndexUri());
        $response->assertForbidden();
    }

    public function test_a_order_show_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        Warehouse::factory()->create(['city' => $city]);
        $order = Order::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $product2 = Product::factory()->create();
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => $order->id,
            'article'    => $product->article,
            'title'      => $product->title,
            'price'      => $product->price,
            'old_price'  => $product->old_price,
        ]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product2->id,
            'order_id'   => $order->id,
            'article'    => $product2->article,
            'title'      => $product2->title,
            'price'      => $product2->price,
            'old_price'  => $product2->old_price,
        ]);
        $shippingMethod = ShippingMethod::factory()->create();
        Delivery::factory(2)->create([
            'order_id'           => $order->id,
            'shipping_method_id' => $shippingMethod->id,
        ]);
        $paymentMethod = PaymentMethod::factory()->create();
        Transaction::factory(2)->create([
            'order_id'          => $order->id,
            'payment_method_id' => $paymentMethod->id,
        ]);
        Contact::factory()->create([
            'order_id' => $order->id,
            'name'     => $user->name,
            'email'    => $user->email,
            'phone'    => $user->phone,
        ]);
        $response = $this->actingAsAdmin()->get($this->getShowUri($order->id));
        $response->assertOk();
        $response->assertSeeHtml($order->id);
        $response->assertSeeHtml($order->date_added);
        $response->assertSeeHtml($order->status);
        $response->assertSeeHtml(htmlspecialchars(json_encode("{$order->status_title}")));
        $response->assertSeeHtml($order->total_sum);
        $response->assertSeeHtml($order->total_weight);
        $response->assertSeeHtml($order->paid_amount);
        $response->assertSeeHtml($order->need_to_pay_amount);
        $response->assertSeeHtml($order->is_reserved);
        foreach ($order->carts as $cart) {
            $response->assertSeeHtml($cart->article);
            $response->assertSeeHtml($cart->title);
            $response->assertSeeHtml($cart->total_sum);
            $response->assertSeeHtml($cart->total_weight);
            $response->assertSeeHtml($cart->is_reserved);
        }
        foreach ($order->deliveries as $delivery) {
            $response->assertSeeHtml($delivery->shippingMethod->title);
            $response->assertSeeHtml($delivery->shipping_uuid);
            $response->assertSeeHtml($delivery->min_term);
            $response->assertSeeHtml($delivery->max_term);
            $response->assertSeeHtml($delivery->cost);
            $response->assertSeeHtml(htmlspecialchars(json_encode("{$delivery->status_title}")));
        }
        foreach ($order->transactions as $transaction) {
            $response->assertSeeHtml($transaction->paymentMethod->title);
            $response->assertSeeHtml($transaction->payment_uuid);
            $response->assertSeeHtml($transaction->amount);
            $response->assertSeeHtml(htmlspecialchars(json_encode("{$transaction->status_title}")));
        }
        foreach ($order->contacts as $contact) {
            $response->assertSeeHtml($contact->name);
            $response->assertSeeHtml($contact->email);
            $response->assertSeeHtml($contact->phone);
        }
    }

    public function test_a_order_show_cannot_be_viewed_by_guest(): void
    {
        User::factory()->create();
        $order = Order::factory()->create();
        $response = $this->get($this->getShowUri($order->id));
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_a_order_show_cannot_be_viewed_by_user(): void
    {
        User::factory()->create();
        $order = Order::factory()->create();
        $response = $this->actingAsUser()->get($this->getShowUri($order->id));
        $response->assertForbidden();
    }

    public function test_a_order_show_with_invalid_type_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri('test'));
        $response->assertNotFound();
    }

    public function test_a_order_show_with_invalid_value_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri(10));
        $response->assertNotFound();
    }

    public function test_an_order_delivery_can_be_updated_by_admin(): void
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
        $response = $this->actingAsAdmin()->post($this->getUpdateDeliveryUri($order->id, $delivery->id));
        $response->assertOk();
        $updatedDelivery = Delivery::query()->find($delivery->id);
        $this->assertEquals(ShippingStatusEnum::SENT->value, $updatedDelivery->status);
        $this->assertFalse($updatedDelivery->can_send);
        $response->assertSeeHtml($order->id);
        $response->assertSeeHtml($order->status);
        $response->assertSeeHtml($updatedDelivery->shippingMethod->title);
        $response->assertSeeHtml($updatedDelivery->shipping_uuid);
    }

    public function test_an_order_delivery_cannot_be_updated_by_guest(): void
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
        $response = $this->post($this->getUpdateDeliveryUri($order->id, $delivery->id));
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_an_order_delivery_cannot_be_updated_by_user(): void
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
        $response = $this->actingAs($user)->post($this->getUpdateDeliveryUri($order->id, $delivery->id));
        $response->assertForbidden();
    }

    public function test_an_order_delivery_with_order_is_sent_cannot_be_updated(): void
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
        $response = $this->actingAsAdmin()->post($this->getUpdateDeliveryUri($order->id, $delivery->id));
        $response->assertBadRequest();
    }

    public function test_an_order_delivery_with_not_available_shipping_method_cannot_be_updated(): void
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
        $response = $this->actingAsAdmin()->post($this->getUpdateDeliveryUri($order->id, $delivery->id));
        $response->assertBadRequest();
    }

    public function test_an_order_delivery_with_shipping_method_is_cdek_can_be_updated(): void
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
        $response = $this->actingAsAdmin()->post($this->getUpdateDeliveryUri($order->id, $delivery->id));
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

    public function test_an_order_delivery_with_invalid_type_of_order_id_cannot_be_updated(): void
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
        $response = $this->actingAsAdmin()->post($this->getUpdateDeliveryUri('test', $delivery->id));
        $response->assertNotFound();
    }

    public function test_an_order_delivery_with_invalid_value_of_order_id_cannot_be_updated(): void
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
        $response = $this->actingAsAdmin()->post($this->getUpdateDeliveryUri(10, $delivery->id));
        $response->assertNotFound();
    }

    public function test_an_order_delivery_with_invalid_type_of_delivery_id_cannot_be_updated(): void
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
        $response = $this->actingAsAdmin()->post($this->getUpdateDeliveryUri($order->id, 'test'));
        $response->assertNotFound();
    }

    public function test_an_order_delivery_with_invalid_value_of_delivery_id_cannot_be_updated(): void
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
        $response = $this->actingAsAdmin()->post($this->getUpdateDeliveryUri($order->id, 10));
        $response->assertNotFound();
    }

    public function test_an_order_delivery_cannot_be_updated_by_another_order(): void
    {
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
            'status' => OrderStatusEnum::CREATED->value,
        ]);
        $anotherOrder = Order::factory()->create([
            'user_id' => $user->id,
            'status' => OrderStatusEnum::CREATED->value,
        ]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => $order->id,
        ]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $warehouse = Warehouse::factory()->create();
        $delivery = Delivery::factory()->create([
            'order_id'           => $anotherOrder->id,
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
        $response = $this->actingAsAdmin()->post($this->getUpdateDeliveryUri($order->id, $delivery->id));
        $response->assertBadRequest();
    }
}
