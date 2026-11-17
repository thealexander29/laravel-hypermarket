<?php

namespace Tests\Feature\Client;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductGroup;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Tests\Traits\EntityTrait;

class CartTest extends TestCase
{
    use EntityTrait;
    use RefreshDatabase;
    public const string DATABASE = 'carts';
    protected const string INDEX_URI = '/carts';
    protected const string STORE_URI = '/carts';
    protected const string SHOW_URI_TEMPLATE = '/carts/{id}';
    protected const string UPDATE_URI_TEMPLATE = '/carts/{id}';
    protected const string DESTROY_URI_TEMPLATE = '/carts/{id}';

    public function test_a_cart_index_can_be_viewed_by_user(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['quantity' => 10]);
        $product2 = Product::factory()->create(['quantity' => 10]);
        Cart::factory()->create([
            'product_id' => $product->id,
            'user_id'    => $user->id,
            'order_id'   => null,
            'quantity'   => 1,
        ]);
        Cart::factory()->create([
            'product_id' => $product2->id,
            'user_id'    => $user->id,
            'order_id'   => null,
            'quantity'   => 2,
        ]);
        $carts = Cart::all();
        $response = $this->actingAs($user)->get($this->getIndexUri());
        $response->assertOk();
        $response->assertSeeHtml($carts->pluck('id')->toArray());
        $response->assertSeeHtml($carts->pluck('product_title')->toArray());
        $response->assertSeeHtml($carts->pluck('quantity')->toArray());
        $response->assertSeeHtml($carts->pluck('total_sum')->toArray());
        $response->assertSeeHtml($carts->pluck('total_weight')->toArray());
        foreach ($carts as $cart) {
            $response->assertSeeHtml(str_replace('/', '\/', $cart->product_image_url));
            $response->assertSeeHtml($cart->product->price);
            $response->assertSeeHtml($cart->product->old_price);
            $response->assertSeeHtml($cart->product->weight);
            $response->assertSeeHtml($cart->product->quantity);
        }
    }

    public function test_a_cart_index_cannot_be_viewed_by_guest(): void
    {
        $response = $this->get($this->getIndexUri());
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_a_cart_index_with_empty_carts_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get($this->getIndexUri());
        $response->assertOk();
    }

    public function test_a_cart_index_with_empty_carts_for_auth_user_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        Product::factory(5)->create();
        $products = Product::all();
        foreach ($products as $product) {
            $product->update(['title' => "Test product {$product->id}"]);
            Cart::factory()->create([
                'user_id'    => $anotherUser->id,
                'product_id' => $product->id,
                'order_id'   => null,
            ]);
            $product->fresh();
        }
        $carts = Cart::all();
        $response = $this->actingAs($user)->get($this->getIndexUri());
        $response->assertOk();
        foreach ($carts as $cart) {
            $response->assertDontSeeHtml($cart->product_title);
        }
    }

    public function test_a_cart_index_with_only_empty_order_id_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        Product::factory(10)->create();
        $products = Product::all();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        foreach ($products as $product) {
            $product->update(['title' => "Test product {$product->id}"]);
            $orderId = $product->id % 2 === 0 ? $order->id : null;
            Cart::factory()->create([
                'user_id'    => $user->id,
                'product_id' => $product->id,
                'order_id'   => $orderId,
            ]);
            $product->fresh();
        }
        $carts = Cart::query()->whereNull('order_id')->get();
        $cartsWithOrder = Cart::query()->whereNotNull('order_id')->get();
        $response = $this->actingAs($user)->get($this->getIndexUri());
        $response->assertOk();
        foreach ($carts as $cart) {
            $response->assertSeeHtml($cart->product_title);
        }
        foreach ($cartsWithOrder as $cartWithOrder) {
            $response->assertDontSeeHtml($cartWithOrder->product_title);
        }
    }

    public function test_a_cart_index_with_not_enough_available_quantity_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['quantity' => 10]);
        $product2 = Product::factory()->create(['quantity' => 2]);
        $product3 = Product::factory()->create(['quantity' => 0]);
        $cart = Cart::factory()->create([
            'product_id' => $product->id,
            'user_id'    => $user->id,
            'order_id'   => null,
            'quantity'   => 5,
        ]);
        $cart2 = Cart::factory()->create([
            'product_id' => $product2->id,
            'user_id'    => $user->id,
            'order_id'   => null,
            'quantity'   => 3,
        ]);
        $cart3 = Cart::factory()->create([
            'product_id' => $product3->id,
            'user_id'    => $user->id,
            'order_id'   => null,
            'quantity'   => 1,
        ]);
        $response = $this->actingAs($user)->get($this->getIndexUri());
        $response->assertOk();
        $updatedCart = Cart::query()->find($cart->id);
        $updatedCart2 = Cart::query()->find($cart2->id);
        $updatedCart3 = Cart::query()->find($cart3->id);
        $this->assertEquals(5, $updatedCart->quantity);
        $this->assertEquals(2, $updatedCart2->quantity);
        $this->assertEmpty($updatedCart3);
    }

    public function test_a_cart_can_be_stored_by_user(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'product_id' => $product->id,
            'quantity'   => 5,
        ];
        $response = $this->actingAs($user)->post($this->getStoreUri(), $data);
        $response->assertOk();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $cart = Cart::query()->first();
        $this->assertEquals($data['product_id'], $cart->product->id);
        $this->assertEquals($data['quantity'], $cart->quantity);
        $response->assertJsonFragment(['id' => $cart->id]);
        $response->assertJsonFragment(['id' => $cart->product->id]);
        $response->assertJsonFragment(['product_title' => $cart->product_title]);
        $response->assertJsonFragment(['product_image_url' => $cart->product_image_url]);
        $response->assertJsonFragment(['quantity' => $cart->quantity]);
        $response->assertJsonFragment(['total_sum' => $cart->total_sum]);
        $response->assertJsonFragment(['total_weight' => $cart->total_weight]);
    }

    public function test_a_cart_cannot_be_stored_by_guest(): void
    {
        User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'product_id' => $product->id,
            'quantity'   => 5,
        ];
        $response = $this->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_cart_with_empty_data_cannot_be_stored(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->post($this->getStoreUri());
        $response->assertRedirectBackWithErrors(['product_id', 'quantity']);
        $response->assertInvalid('product_id');
        $response->assertInvalid('quantity');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_cart_with_empty_product_id_cannot_be_stored(): void
    {
        $user = User::factory()->create();
        $data = [
            'product_id' => '',
            'quantity'   => 5,
        ];
        $response = $this->actingAs($user)->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('product_id');
        $response->assertInvalid('product_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_cart_with_invalid_type_of_product_id_cannot_be_stored(): void
    {
        $user = User::factory()->create();
        $data = [
            'product_id' => 'test_product_id',
            'quantity'   => 5,
        ];
        $response = $this->actingAs($user)->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('product_id');
        $response->assertInvalid('product_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_cart_with_invalid_value_of_product_id_cannot_be_stored(): void
    {
        $user = User::factory()->create();
        $data = [
            'product_id' => 10,
            'quantity'   => 5,
        ];
        $response = $this->actingAs($user)->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('product_id');
        $response->assertInvalid('product_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_cart_with_empty_quantity_cannot_be_stored(): void
    {
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'product_id' => $product->id,
            'quantity'   => '',
        ];
        $response = $this->actingAs($user)->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('quantity');
        $response->assertInvalid('quantity');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_cart_with_invalid_type_of_quantity_cannot_be_stored(): void
    {
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'product_id' => $product->id,
            'quantity'   => 'test_quantity',
        ];
        $response = $this->actingAs($user)->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('quantity');
        $response->assertInvalid('quantity');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_cart_with_invalid_value_of_quantity_cannot_be_stored(): void
    {
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'product_id' => $product->id,
            'quantity'   => -1,
        ];
        $response = $this->actingAs($user)->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('quantity');
        $response->assertInvalid('quantity');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_cart_can_be_updated_by_user(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $cart = Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
        ]);
        $data = [
            'quantity' => 5,
        ];
        $response = $this->actingAs($user)->patch($this->getUpdateUri($cart->id), $data);
        $response->assertOk();
        $updatedCart = Cart::query()->find($cart->id);
        $this->assertEquals($cart->id, $updatedCart->id);
        $this->assertEquals($data['quantity'], $updatedCart->quantity);
        $response->assertJsonFragment(['id' => $updatedCart->id]);
        $response->assertJsonFragment(['id' => $updatedCart->product->id]);
        $response->assertJsonFragment(['product_title' => $updatedCart->product_title]);
        $response->assertJsonFragment(['product_image_url' => $updatedCart->product_image_url]);
        $response->assertJsonFragment(['quantity' => $updatedCart->quantity]);
        $response->assertJsonFragment(['total_sum' => $updatedCart->total_sum]);
        $response->assertJsonFragment(['total_weight' => $updatedCart->total_weight]);
    }

    public function test_a_cart_cannot_be_updated_by_guest(): void
    {
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $cart = Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
        ]);
        $data = [
            'quantity' => 5,
        ];
        $response = $this->patch($this->getUpdateUri($cart->id), $data);
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_a_cart_cannot_be_updated_by_another_user(): void
    {
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $cart = Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
        ]);
        $data = [
            'quantity' => 5,
        ];
        $response = $this->actingAs($anotherUser)->patch($this->getUpdateUri($cart->id), $data);
        $response->assertForbidden();
    }

    public function test_a_cart_with_not_empty_order_id_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        $cart = Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => $order->id,
        ]);
        $data = [
            'quantity' => 5,
        ];
        $response = $this->actingAs($user)->patch($this->getUpdateUri($cart->id), $data);
        $response->assertBadRequest();
    }

    public function test_a_cart_with_empty_data_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $cart = Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
        ]);
        $response = $this->actingAs($user)->patch($this->getUpdateUri($cart->id));
        $response->assertRedirectBackWithErrors(['quantity']);
        $response->assertInvalid('quantity');
    }

    public function test_a_cart_with_empty_quantity_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $cart = Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
        ]);
        $data = [
            'quantity' => '',
        ];
        $response = $this->actingAs($user)->patch($this->getUpdateUri($cart->id), $data);
        $response->assertRedirectBackWithErrors('quantity');
        $response->assertInvalid('quantity');
    }

    public function test_a_cart_with_invalid_type_of_quantity_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $cart = Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
        ]);
        $data = [
            'quantity' => 'test_quantity',
        ];
        $response = $this->actingAs($user)->patch($this->getUpdateUri($cart->id), $data);
        $response->assertRedirectBackWithErrors('quantity');
        $response->assertInvalid('quantity');
    }

    public function test_a_cart_with_invalid_value_of_quantity_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $cart = Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
        ]);
        $data = [
            'quantity' => -1,
        ];
        $response = $this->actingAs($user)->patch($this->getUpdateUri($cart->id), $data);
        $response->assertRedirectBackWithErrors('quantity');
        $response->assertInvalid('quantity');
    }

    public function test_a_cart_with_invalid_type_of_id_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $data = [
            'quantity' => 5,
        ];
        $response = $this->actingAs($user)->patch($this->getUpdateUri('test'), $data);
        $response->assertNotFound();
    }

    public function test_a_cart_with_invalid_value_of_id_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $data = [
            'quantity' => 5,
        ];
        $response = $this->actingAs($user)->patch($this->getUpdateUri(10), $data);
        $response->assertNotFound();
    }

    public function test_a_cart_can_be_destroyed_by_user(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $cart = Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
        ]);
        $this->assertDatabaseCount(self::DATABASE, 1);
        $response = $this->actingAs($user)->delete($this->getDestroyUri($cart->id));
        $response->assertOk();
        $this->assertDatabaseCount(self::DATABASE, 0);
        $response->assertJsonFragment(['status' => self::STATUS_SUCCESS_PHRASE]);
    }

    public function test_a_cart_cannot_be_destroyed_by_guest(): void
    {
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $cart = Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
        ]);
        $response = $this->delete($this->getDestroyUri($cart->id));
        $response->assertRedirect($this->getLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_cart_cannot_be_destroyed_by_another_user(): void
    {
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $cart = Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
        ]);
        $response = $this->actingAs($anotherUser)->delete($this->getDestroyUri($cart->id));
        $response->assertForbidden();
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_cart_with_not_empty_order_id_cannot_be_destroyed(): void
    {
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        $cart = Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => $order->id,
        ]);
        $response = $this->actingAs($user)->delete($this->getDestroyUri($cart->id));
        $response->assertBadRequest();
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_cart_with_invalid_type_of_id_cannot_be_destroyed(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->delete($this->getDestroyUri('test'));
        $response->assertNotFound();
    }

    public function test_a_cart_with_invalid_value_of_id_cannot_be_destroyed(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->delete($this->getDestroyUri(10));
        $response->assertNotFound();
    }
}
