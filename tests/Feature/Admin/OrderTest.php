<?php

namespace Tests\Feature\Admin;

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
use Tests\TestCase;
use Tests\Traits\EntityTrait;

class OrderTest extends TestCase
{
    use EntityTrait;
    use RefreshDatabase;
    public const string DATABASE = 'orders';
    protected const string INDEX_URI = '/admin/orders';
    protected const string SHOW_URI_TEMPLATE = '/admin/orders/{id}';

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
}
