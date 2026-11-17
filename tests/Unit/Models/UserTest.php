<?php

namespace Tests\Unit\Models;

use App\Enums\Role\RoleEnum;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductGroup;
use App\Models\Region;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_is_model(): void
    {
        $user = User::factory()->create();
        $this->assertInstanceOf(User::class, $user);
    }

    public function test_a_user_has_roles(): void
    {
        $user = User::factory()->create();
        Role::factory(2)->create();
        $roles = Role::all();
        $roleIds = $roles->pluck('id')->toArray();
        $user->roles()->attach($roleIds);
        $this->assertEquals($roleIds, $user->roles->pluck('id')->toArray());
        $this->assertInstanceOf(Collection::class, $user->roles);
    }

    public function test_a_user_can_get_is_admin_attribute(): void
    {
        $user = User::factory()->create();
        $user2 = User::factory()->create();
        $adminRole = Role::factory()->create(['title' => RoleEnum::ADMIN->value]);
        $user->roles()->attach($adminRole->id);
        $this->assertTrue($user->is_admin);
        $this->assertFalse($user2->is_admin);
    }

    public function test_a_user_has_carts(): void
    {
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
        ]);
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => $order->id,
        ]);
        $carts = Cart::query()->where('user_id', $user->id)->whereNull('order_id')->get();
        $this->assertEquals($carts, $user->carts);
        $this->assertInstanceOf(Collection::class, $user->carts);
    }

    public function test_a_user_can_get_carts_total_sum_attribute(): void
    {
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['price' => 500]);
        $product2 = Product::factory()->create(['price' => 600]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'quantity'   => 1,
        ]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product2->id,
            'quantity'   => 2,
        ]);
        $this->assertEquals(1700, $user->carts_total_sum);
    }

    public function test_a_user_can_get_carts_total_weight_attribute(): void
    {
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['weight' => 500]);
        $product2 = Product::factory()->create(['weight' => 600]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'quantity'   => 1,
        ]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product2->id,
            'quantity'   => 2,
        ]);
        $this->assertEquals(1700, $user->carts_total_weight);
    }

    public function test_a_user_has_orders(): void
    {
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $product2 = Product::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => $order->id,
        ]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product2->id,
            'order_id'   => $order->id,
        ]);
        $order2 = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => $order2->id,
        ]);
        $anotherOrder = Order::factory()->create([
            'user_id' => $anotherUser->id,
        ]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => $anotherOrder->id,
        ]);
        $orders = Order::query()->where('user_id', $user->id)->orderByDesc('id')->get();
        $this->assertEquals($orders, $user->orders);
        $this->assertInstanceOf(Collection::class, $user->orders);
    }

    public function test_a_user_has_region(): void
    {
        $createdRegion = Region::factory()->create();
        $region = Region::query()->find($createdRegion->id);
        $user = User::factory()->create(['region_id' => $region->id]);
        $this->assertEquals($region, $user->region);
        $this->assertInstanceOf(Region::class, $user->region);
    }
}
