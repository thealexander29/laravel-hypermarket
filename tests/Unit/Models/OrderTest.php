<?php

namespace Tests\Unit\Models;

use App\Enums\Cart\CartStatusEnum;
use App\Enums\Order\OrderStatusEnum;
use App\Enums\Transaction\PaymentStatusEnum;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Delivery;
use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\ProductGroup;
use App\Models\ShippingMethod;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_order_is_model(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        $this->assertInstanceOf(Order::class, $order);
    }

    public function test_an_order_has_user(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        $this->assertInstanceOf(User::class, $order->user);
    }

    public function test_an_order_has_carts(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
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
            'weight'     => $product->weight,
        ]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product2->id,
            'order_id'   => $order->id,
            'article'    => $product2->article,
            'title'      => $product2->title,
            'price'      => $product2->price,
            'old_price'  => $product2->old_price,
            'weight'     => $product->weight,
        ]);
        $carts = Cart::query()->where('order_id', $order->id)->get();
        $this->assertEquals($carts, $order->carts);
    }

    public function test_an_order_can_get_date_added_attribute(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id'    => $user->id,
            'created_at' => '2026-01-01 12:00:00',
        ]);
        $this->assertEquals('01.01.2026 12:00', $order->date_added);
    }

    public function test_an_order_can_get_total_sum_attribute(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['price' => 100]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => $order->id,
            'article'    => $product->article,
            'title'      => $product->title,
            'price'      => $product->price,
            'old_price'  => $product->old_price,
            'weight'     => $product->weight,
            'quantity'   => 2,
        ]);
        $shippingMethod = ShippingMethod::factory()->create();
        $warehouse = Warehouse::factory()->create();
        Delivery::factory()->create([
            'order_id'           => $order->id,
            'shipping_method_id' => $shippingMethod->id,
            'warehouse_id'       => $warehouse->id,
            'cost'               => 50,
        ]);
        $this->assertEquals(250, $order->total_sum);
    }

    public function test_an_order_can_get_carts_total_sum_attribute(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['price' => 100]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => $order->id,
            'article'    => $product->article,
            'title'      => $product->title,
            'price'      => $product->price,
            'old_price'  => $product->old_price,
            'weight'     => $product->weight,
            'quantity'   => 2,
        ]);
        $this->assertEquals(200, $order->carts_total_sum);
    }

    public function test_an_order_can_get_deliveries_total_sum_attribute(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => $order->id,
        ]);
        $shippingMethod = ShippingMethod::factory()->create();
        $shippingMethod2 = ShippingMethod::factory()->create();
        $warehouse = Warehouse::factory()->create();
        Delivery::factory()->create([
            'order_id'           => $order->id,
            'shipping_method_id' => $shippingMethod->id,
            'warehouse_id'       => $warehouse->id,
            'cost'               => 100,
        ]);
        Delivery::factory()->create([
            'order_id'           => $order->id,
            'shipping_method_id' => $shippingMethod2->id,
            'warehouse_id'       => $warehouse->id,
            'cost'               => 150,
        ]);
        $this->assertEquals(250, $order->deliveries_total_sum);
    }

    public function test_an_order_can_get_total_weight_attribute(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['weight' => 100]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => $order->id,
            'article'    => $product->article,
            'title'      => $product->title,
            'price'      => $product->price,
            'old_price'  => $product->old_price,
            'weight'     => $product->weight,
            'quantity'   => 2,
        ]);
        $this->assertEquals(200, $order->total_weight);
    }

    public function test_an_order_has_deliveries(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        $shippingMethod = ShippingMethod::factory()->create();
        $shippingMethod2 = ShippingMethod::factory()->create();
        $warehouse = Warehouse::factory()->create();
        $warehouse2 = Warehouse::factory()->create();
        Delivery::factory()->create([
            'order_id'           => $order->id,
            'shipping_method_id' => $shippingMethod->id,
            'warehouse_id'       => $warehouse->id,
        ]);
        Delivery::factory()->create([
            'order_id'           => $order->id,
            'shipping_method_id' => $shippingMethod2->id,
            'warehouse_id'       => $warehouse2->id,
        ]);
        $deliveries = Delivery::query()->where('order_id', $order->id)->get();
        $this->assertEquals($deliveries, $order->deliveries);
    }

    public function test_an_order_has_transactions(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        $paymentMethod = PaymentMethod::factory()->create();
        Transaction::factory(2)->create([
            'order_id'          => $order->id,
            'payment_method_id' => $paymentMethod->id,
        ]);
        $transactions = Transaction::query()->where('order_id', $order->id)->get();
        $this->assertEquals($transactions, $order->transactions);
    }

    public function test_an_order_has_contacts(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        Contact::factory(2)->create([
            'order_id' => $order->id,
        ]);
        $contacts = Contact::query()->where('order_id', $order->id)->get();
        $this->assertEquals($contacts, $order->contacts);
    }

    public function test_an_order_has_contact(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        Contact::factory()->create([
            'order_id' => $order->id,
        ]);
        $contact = Contact::query()->where('order_id', $order->id)->first();
        $this->assertEquals($contact, $order->contact);
    }

    public function test_an_order_can_get_status_title_attribute(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
            'status'  => OrderStatusEnum::SUCCEEDED->value,
        ]);
        $this->assertEquals(OrderStatusEnum::titles()[OrderStatusEnum::SUCCEEDED->value], $order->status_title);
    }

    public function test_an_order_can_is_completed_attribute(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
            'status'  => OrderStatusEnum::SUCCEEDED->value,
        ]);
        $order2 = Order::factory()->create([
            'user_id' => $user->id,
            'status'  => OrderStatusEnum::CREATED->value,
        ]);
        $this->assertTrue($order->is_completed);
        $this->assertFalse($order2->is_completed);
    }

    public function test_an_order_can_is_canceled_attribute(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
            'status'  => OrderStatusEnum::CANCELED->value,
        ]);
        $order2 = Order::factory()->create([
            'user_id' => $user->id,
            'status'  => OrderStatusEnum::CREATED->value,
        ]);
        $this->assertTrue($order->is_canceled);
        $this->assertFalse($order2->is_canceled);
    }

    public function test_an_order_can_get_paid_amount_attribute(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['price' => 1000]);
        $product2 = Product::factory()->create(['price' => 500]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => $order->id,
            'article'    => $product->article,
            'title'      => $product->title,
            'price'      => $product->price,
            'old_price'  => $product->old_price,
            'weight'     => $product->weight,
            'quantity'   => 1,
        ]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product2->id,
            'order_id'   => $order->id,
            'article'    => $product2->article,
            'title'      => $product2->title,
            'price'      => $product2->price,
            'old_price'  => $product2->old_price,
            'weight'     => $product2->weight,
            'quantity'   => 2,
        ]);
        $paymentMethod = PaymentMethod::factory()->create();
        Transaction::factory()->create([
            'order_id'          => $order->id,
            'payment_method_id' => $paymentMethod->id,
            'amount'            => 600,
            'status'            => PaymentStatusEnum::SUCCEEDED->value,
        ]);
        Transaction::factory()->create([
            'order_id'          => $order->id,
            'payment_method_id' => $paymentMethod->id,
            'amount'            => 500,
            'status'            => PaymentStatusEnum::WAITING->value,
        ]);
        Transaction::factory()->create([
            'order_id'          => $order->id,
            'payment_method_id' => $paymentMethod->id,
            'amount'            => 400,
            'status'            => PaymentStatusEnum::PENDING->value,
        ]);
        Transaction::factory()->create([
            'order_id'          => $order->id,
            'payment_method_id' => $paymentMethod->id,
            'amount'            => 300,
            'status'            => PaymentStatusEnum::CANCELED->value,
        ]);
        $this->assertEquals(1100, $order->paid_amount);
    }

    public function test_an_order_can_get_need_to_pay_amount_attribute(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['price' => 1000]);
        $product2 = Product::factory()->create(['price' => 500]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => $order->id,
            'article'    => $product->article,
            'title'      => $product->title,
            'price'      => $product->price,
            'old_price'  => $product->old_price,
            'weight'     => $product->weight,
            'quantity'   => 1,
        ]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product2->id,
            'order_id'   => $order->id,
            'article'    => $product2->article,
            'title'      => $product2->title,
            'price'      => $product2->price,
            'old_price'  => $product2->old_price,
            'weight'     => $product2->weight,
            'quantity'   => 2,
        ]);
        $paymentMethod = PaymentMethod::factory()->create();
        Transaction::factory()->create([
            'order_id'          => $order->id,
            'payment_method_id' => $paymentMethod->id,
            'amount'            => 600,
            'status'            => PaymentStatusEnum::SUCCEEDED->value,
        ]);
        Transaction::factory()->create([
            'order_id'          => $order->id,
            'payment_method_id' => $paymentMethod->id,
            'amount'            => 500,
            'status'            => PaymentStatusEnum::WAITING->value,
        ]);
        Transaction::factory()->create([
            'order_id'          => $order->id,
            'payment_method_id' => $paymentMethod->id,
            'amount'            => 400,
            'status'            => PaymentStatusEnum::PENDING->value,
        ]);
        Transaction::factory()->create([
            'order_id'          => $order->id,
            'payment_method_id' => $paymentMethod->id,
            'amount'            => 300,
            'status'            => PaymentStatusEnum::CANCELED->value,
        ]);
        $this->assertEquals(900, $order->need_to_pay_amount);
    }

    public function test_an_order_can_get_can_pay_attribute(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
            'status'  => OrderStatusEnum::CREATED->value,
        ]);
        $order2 = Order::factory()->create([
            'user_id' => $user->id,
            'status'  => OrderStatusEnum::SUCCEEDED->value,
        ]);
        $order3 = Order::factory()->create([
            'user_id' => $user->id,
            'status'  => OrderStatusEnum::CREATED->value,
        ]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['price' => 1000]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => $order->id,
            'article'    => $product->article,
            'title'      => $product->title,
            'price'      => $product->price,
            'old_price'  => $product->old_price,
            'weight'     => $product->weight,
            'quantity'   => 1,
        ]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => $order2->id,
            'article'    => $product->article,
            'title'      => $product->title,
            'price'      => $product->price,
            'old_price'  => $product->old_price,
            'weight'     => $product->weight,
            'quantity'   => 1,
        ]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => $order3->id,
            'article'    => $product->article,
            'title'      => $product->title,
            'price'      => $product->price,
            'old_price'  => $product->old_price,
            'weight'     => $product->weight,
            'quantity'   => 1,
        ]);
        $paymentMethod = PaymentMethod::factory()->create();
        Transaction::factory()->create([
            'order_id'          => $order3->id,
            'payment_method_id' => $paymentMethod->id,
            'amount'            => 1000,
            'status'            => PaymentStatusEnum::SUCCEEDED->value,
        ]);
        $this->assertTrue($order->can_pay);
        $this->assertFalse($order2->can_pay);
        $this->assertFalse($order3->can_pay);
    }

    public function test_an_order_can_get_is_reserved_attribute(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
            'status'  => OrderStatusEnum::CREATED->value,
        ]);
        $order2 = Order::factory()->create([
            'user_id' => $user->id,
            'status'  => OrderStatusEnum::CREATED->value,
        ]);
        $order3 = Order::factory()->create([
            'user_id' => $user->id,
            'status'  => OrderStatusEnum::CREATED->value,
        ]);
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
            'weight'     => $product->weight,
            'quantity'   => 1,
            'status'     => CartStatusEnum::RESERVED->value,
        ]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product2->id,
            'order_id'   => $order2->id,
            'article'    => $product2->article,
            'title'      => $product2->title,
            'price'      => $product2->price,
            'old_price'  => $product2->old_price,
            'weight'     => $product2->weight,
            'quantity'   => 1,
            'status'     => CartStatusEnum::NOT_RESERVED->value,
        ]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => $order3->id,
            'article'    => $product->article,
            'title'      => $product->title,
            'price'      => $product->price,
            'old_price'  => $product->old_price,
            'weight'     => $product->weight,
            'quantity'   => 1,
            'status'     => CartStatusEnum::RESERVED->value,
        ]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product2->id,
            'order_id'   => $order3->id,
            'article'    => $product2->article,
            'title'      => $product2->title,
            'price'      => $product2->price,
            'old_price'  => $product2->old_price,
            'weight'     => $product2->weight,
            'quantity'   => 1,
            'status'     => CartStatusEnum::NOT_RESERVED->value,
        ]);
        $this->assertTrue($order->is_reserved);
        $this->assertFalse($order2->is_reserved);
        $this->assertFalse($order3->is_reserved);
    }
}
