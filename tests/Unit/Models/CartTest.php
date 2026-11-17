<?php

namespace Tests\Unit\Models;

use App\Enums\Cart\CartStatusEnum;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Image;
use App\Models\Product;
use App\Models\ProductGroup;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_cart_is_model(): void
    {
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $cart = Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
        ]);
        $this->assertInstanceOf(Cart::class, $cart);
    }

    public function test_a_cart_has_product(): void
    {
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $createdProduct = Product::factory()->create();
        $product = Product::query()->find($createdProduct->id);
        $cart = Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
        ]);
        $this->assertInstanceOf(Product::class, $cart->product);
    }

    public function test_a_cart_can_get_product_title_attribute(): void
    {
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $cart = Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
        ]);
        $this->assertEquals($product->title, $cart->product_title);
    }

    public function test_a_cart_can_get_product_image_url_attribute(): void
    {
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $image = Image::factory()->create([
            'product_id' => $product->id,
        ]);
        $cart = Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
        ]);
        $this->assertEquals($image->url, $cart->product_image_url);
    }

    public function test_a_cart_can_get_total_sum_attribute(): void
    {
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create([
            'price' => 100,
        ]);
        $cart = Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'quantity'   => 2,
        ]);
        $this->assertEquals(200, $cart->total_sum);
    }

    public function test_a_cart_can_get_total_weight_attribute(): void
    {
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create([
            'weight' => 100,
        ]);
        $cart = Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'quantity'   => 2,
        ]);
        $this->assertEquals(200, $cart->total_weight);
    }

    public function test_a_cart_can_get_status_title_attribute(): void
    {
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create([
            'price' => 100,
        ]);
        $cart = Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'quantity'   => 2,
            'status'     => CartStatusEnum::NOT_RESERVED->value,
        ]);
        $this->assertEquals(CartStatusEnum::titles()[CartStatusEnum::NOT_RESERVED->value], $cart->status_title);
    }

    public function test_a_cart_can_get_is_reserved_attribute(): void
    {
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create([
            'price' => 100,
        ]);
        $cart = Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'quantity'   => 1,
            'status'     => CartStatusEnum::RESERVED->value,
        ]);
        $cart2 = Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'quantity'   => 2,
            'status'     => CartStatusEnum::NOT_RESERVED->value,
        ]);
        $this->assertTrue($cart->is_reserved);
        $this->assertFalse($cart2->is_reserved);
    }
}
