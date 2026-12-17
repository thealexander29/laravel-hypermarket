<?php

namespace Tests\Feature\Client;

use App\Components\PaymentMethod\Yookassa;
use App\Components\Payment\YookassaPayment;
use App\Components\ShippingMethod\CDEK;
use App\Components\ShippingMethod\Pickup;
use App\Enums\Delivery\ShippingStatusEnum;
use App\Enums\Order\OrderStatusEnum;
use App\Enums\PaymentMethod\PaymentMethodEnum;
use App\Enums\ShippingMethod\ShippingMethodEnum;
use App\Enums\Transaction\PaymentStatusEnum;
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
    public const string TRANSACTIONS_DATABASE = 'transactions';
    public const string CONTACTS_DATABASE = 'contacts';
    protected const string INDEX_URI = '/orders';
    protected const string CREATE_URI = '/orders/create';
    protected const string CALCULATE_URI = '/orders/calculate';
    protected const string STORE_URI = '/orders';
    protected const string SHOW_URI_TEMPLATE = '/orders/{id}';
    protected const string INDEX_TRANSACTION_URI_TEMPLATE = '/orders/{id}/transactions';
    protected const string UPDATE_TRANSACTION_URI_TEMPLATE = '/orders/{order_id}/transactions/{transaction_id}';
    protected const string SHIPPING_METHOD_LOAD_COMMAND_NAME = 'shipping-method:load';
    protected const string YOOKASSA_CONFIRMATION_URL_TEMPLATE = 'https://yoomoney.ru/api-pages/v2/payment-confirm/epl?orderId={payment_uuid}';

    protected function getCalculateUri(): string
    {
        return self::CALCULATE_URI;
    }

    protected function getIndexTransactionUri(int|string $id): string
    {
        return str_replace('{id}', $id, self::INDEX_TRANSACTION_URI_TEMPLATE);
    }

    protected function getUpdateTransactionUri(int|string $orderId, int|string $transactionId): string
    {
        return str_replace(
            ['{order_id}', '{transaction_id}'],
            [$orderId, $transactionId],
            self::UPDATE_TRANSACTION_URI_TEMPLATE
        );
    }

    protected function getYookassaConfirmationUrl(string $paymentUuid): string
    {
        return str_replace('{payment_uuid}', $paymentUuid, self::YOOKASSA_CONFIRMATION_URL_TEMPLATE);
    }

    public function test_an_order_index_can_be_viewed_by_user(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $orders = Order::factory(5)->create([
            'user_id' => $user->id,
        ]);
        $response = $this->actingAs($user)->get($this->getIndexUri());
        $response->assertOk();
        $response->assertSeeHtml($orders->pluck('id')->toArray());
        $response->assertSeeHtml($orders->pluck('date_added')->toArray());
        foreach ($orders as $order) {
            $response->assertSeeHtml(htmlspecialchars(json_encode("{$order->status_title}")));
        }
    }

    public function test_an_order_index_cannot_be_viewed_by_guest(): void
    {
        $response = $this->get($this->getIndexUri());
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_an_order_index_with_empty_orders_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get($this->getIndexUri());
        $response->assertOk();
    }

    public function test_an_order_index_with_empty_orders_for_auth_user_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();
        $orders = Order::factory(5)->create([
            'user_id' => $anotherUser->id,
        ]);
        $response = $this->actingAs($user)->get($this->getIndexUri());
        $response->assertOk();
        foreach ($orders as $order) {
            $response->assertDontSeeHtml($order->date_added);
        }
    }

    public function test_an_order_index_with_relations_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        Product::factory(5)->create();
        $products = Product::all();
        Order::factory(3)->create([
            'user_id' => $user->id,
        ]);
        $paymentMethod = PaymentMethod::factory()->create();
        $orders = Order::all();
        foreach ($orders as $order) {
            foreach ($products as $product) {
                Cart::factory()->create([
                    'user_id'    => $user->id,
                    'product_id' => $product->id,
                    'order_id'   => $order->id,
                ]);
            }
            Transaction::factory()->create([
                'order_id'          => $order->id,
                'payment_method_id' => $paymentMethod->id,
                'amount'            => $order->need_to_pay_amount - 10,
                'external_amount'   => $order->need_to_pay_amount - 10,
                'status'            => PaymentStatusEnum::SUCCEEDED->value,
            ]);
            Transaction::factory()->create([
                'order_id'          => $order->id,
                'payment_method_id' => $paymentMethod->id,
                'amount'            => 10,
                'external_amount'   => 10,
                'status'            => PaymentStatusEnum::PENDING->value,
            ]);
        }
        $response = $this->actingAs($user)->get($this->getIndexUri());
        $response->assertOk();
        foreach ($orders as $order) {
            $carts = Cart::query()->where('order_id', $order->id)->get();
            $transactions = Transaction::query()
                ->where('order_id', $order->id)
                ->whereIn('status', PaymentStatusEnum::paid())
                ->get();
            $response->assertSeeHtml($order->date_added);
            $response->assertSeeHtml(htmlspecialchars(json_encode("{$order->status_title}")));
            $response->assertSeeHtml($order->total_sum);
            $response->assertSeeHtml($order->total_weight);
            $response->assertSeeHtml($order->need_to_pay_amount);
            $this->assertEquals($carts->sum('total_sum'), $order->total_sum);
            $this->assertEquals($carts->sum('total_weight'), $order->total_weight);
            $this->assertEquals($transactions->sum('amount'), $order->paid_amount);
            $this->assertEquals(10, $order->need_to_pay_amount);
        }
    }

    public function test_an_order_create_can_be_viewed_by_user(): void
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
        $response = $this->actingAs($user)->get($this->getCreateUri());
        $response->assertOk();
        $response->assertSeeHtml($carts->pluck('id')->toArray());
        $response->assertSeeHtml($carts->pluck('product_title')->toArray());
        $response->assertSeeHtml($carts->pluck('quantity')->toArray());
        $response->assertSeeHtml($carts->pluck('total_sum')->toArray());
        $response->assertSeeHtml($carts->pluck('total_weight')->toArray());
    }

    public function test_an_order_create_cannot_be_viewed_by_guest(): void
    {
        $response = $this->get($this->getCreateUri());
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_an_order_create_with_empty_carts_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get($this->getCreateUri());
        $response->assertOk();
    }

    public function test_an_order_can_be_calculated_by_user(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $response = $this->actingAs($user)->post($this->getCalculateUri());
        $response->assertOk();
    }

    public function test_an_order_cannot_be_calculated_by_guest(): void
    {
        User::factory()->create();
        $response = $this->post($this->getCalculateUri());
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_an_order_with_full_data_can_be_calculated(): void
    {
        $this->withoutExceptionHandling();
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        $warehouse = Warehouse::factory()->create(['city' => $city]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['price' => 100, 'quantity' => 10]);
        $product2 = Product::factory()->create(['price' => 200, 'quantity' => 10]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
            'quantity'   => 1,
        ]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product2->id,
            'order_id'   => null,
            'quantity'   => 2,
        ]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $paymentMethod = PaymentMethod::factory()->create(['code' => PaymentMethodEnum::POSTPAY->value]);
        $data = [
            'shipping_method_id' => $shippingMethod->id,
            'shipping_uuid'      => $warehouse->uuid,
            'payment_method_id'  => $paymentMethod->id,
        ];
        $response = $this->actingAs($user)->post($this->getCalculateUri(), $data);
        $response->assertOk();
        $response->assertJsonFragment(['name' => $user->name]);
        $response->assertJsonFragment(['code' => $shippingMethod->code]);
        $response->assertJsonFragment(['uuid' => $warehouse->uuid]);
        $response->assertJsonFragment(['cost' => 0]);
        $response->assertJsonFragment(['code' => $paymentMethod->code]);
        $response->assertJsonFragment(['total_sum' => 500]);
    }

    public function test_an_order_with_invalid_type_of_shipping_method_id_cannot_be_calculated(): void
    {
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        $warehouse = Warehouse::factory()->create(['city' => $city]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['price' => 100, 'quantity' => 10]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
            'quantity'   => 1,
        ]);
        $paymentMethod = PaymentMethod::factory()->create(['code' => PaymentMethodEnum::POSTPAY->value]);
        $data = [
            'shipping_method_id' => 'test_shipping_method_id',
            'shipping_uuid'      => $warehouse->uuid,
            'payment_method_id'  => $paymentMethod->id,
        ];
        $response = $this->actingAs($user)->post($this->getCalculateUri(), $data);
        $response->assertRedirectBackWithErrors('shipping_method_id');
        $response->assertInvalid('shipping_method_id');
    }

    public function test_an_order_with_invalid_value_of_shipping_method_id_cannot_be_calculated(): void
    {
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        $warehouse = Warehouse::factory()->create(['city' => $city]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['price' => 100, 'quantity' => 10]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
            'quantity'   => 1,
        ]);
        $paymentMethod = PaymentMethod::factory()->create(['code' => PaymentMethodEnum::POSTPAY->value]);
        $data = [
            'shipping_method_id' => 10,
            'shipping_uuid'      => $warehouse->uuid,
            'payment_method_id'  => $paymentMethod->id,
        ];
        $response = $this->actingAs($user)->post($this->getCalculateUri(), $data);
        $response->assertRedirectBackWithErrors('shipping_method_id');
        $response->assertInvalid('shipping_method_id');
    }

    public function test_an_order_with_shipping_method_is_pickup_can_be_calculated(): void
    {
        $this->withoutExceptionHandling();
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['price' => 100, 'quantity' => 10]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
            'quantity'   => 1,
        ]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $data = [
            'shipping_method_id' => $shippingMethod->id,
        ];
        $response = $this->actingAs($user)->post($this->getCalculateUri(), $data);
        $response->assertOk();
        $response->assertJsonFragment(['name' => $user->name]);
        $response->assertJsonFragment(['code' => $shippingMethod->code]);
        $response->assertJsonFragment(['shipping' => null]);
        $response->assertJsonFragment(['delivery' => null]);
        $response->assertJsonFragment(['payment_method' => null]);
    }

    public function test_an_order_with_shipping_method_is_cdek_can_be_calculated(): void
    {
        $this->withoutExceptionHandling();
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['price' => 100, 'quantity' => 10]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
            'quantity'   => 1,
        ]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::CDEK->value]);
        $data = [
            'shipping_method_id' => $shippingMethod->id,
        ];
        $response = $this->actingAs($user)->post($this->getCalculateUri(), $data);
        $response->assertOk();
        $response->assertJsonFragment(['name' => $user->name]);
        $response->assertJsonFragment(['code' => $shippingMethod->code]);
        $response->assertJsonFragment(['shipping' => null]);
        $response->assertJsonFragment(['delivery' => null]);
        $response->assertJsonFragment(['payment_method' => null]);
    }

    public function test_an_order_with_not_available_value_of_shipping_method_can_be_calculated(): void
    {
        $this->withoutExceptionHandling();
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['price' => 100, 'quantity' => 10]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
            'quantity'   => 1,
        ]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => 'test_shipping_method']);
        $data = [
            'shipping_method_id' => $shippingMethod->id,
        ];
        $response = $this->actingAs($user)->post($this->getCalculateUri(), $data);
        $response->assertOk();
        $response->assertJsonFragment(['name' => $user->name]);
        $response->assertJsonFragment(['shipping_method' => null]);
        $response->assertJsonFragment(['shipping' => null]);
        $response->assertJsonFragment(['delivery' => null]);
        $response->assertJsonFragment(['payment_method' => null]);
    }

    public function test_an_order_with_invalid_type_of_shipping_uuid_cannot_be_calculated(): void
    {
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['price' => 100, 'quantity' => 10]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
            'quantity'   => 1,
        ]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $paymentMethod = PaymentMethod::factory()->create(['code' => PaymentMethodEnum::POSTPAY->value]);
        $data = [
            'shipping_method_id' => $shippingMethod->id,
            'shipping_uuid'      => 123,
            'payment_method_id'  => $paymentMethod->id,
        ];
        $response = $this->actingAs($user)->post($this->getCalculateUri(), $data);
        $response->assertRedirectBackWithErrors('shipping_uuid');
        $response->assertInvalid('shipping_uuid');
    }

    public function test_an_order_with_shipping_is_pickup_shipping_can_be_calculated(): void
    {
        $this->withoutExceptionHandling();
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        Warehouse::factory()->create(['city' => $city]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['price' => 100, 'quantity' => 10]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
            'quantity'   => 2,
        ]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $this->artisan(self::SHIPPING_METHOD_LOAD_COMMAND_NAME)->assertExitCode(0);
        $pickup = Pickup::make();
        $shippings = $pickup->getCityShippings($city);
        $shipping = reset($shippings);
        $delivery = $pickup->getDelivery($shipping, $user->carts_total_weight);
        $data = [
            'shipping_method_id' => $shippingMethod->id,
            'shipping_uuid'      => $shipping->uuid,
        ];
        $response = $this->actingAs($user)->post($this->getCalculateUri(), $data);
        $response->assertOk();
        $response->assertJsonFragment(['name' => $user->name]);
        $response->assertJsonFragment(['code' => $shippingMethod->code]);
        $response->assertJsonFragment(['uuid' => $shipping->uuid]);
        $response->assertJsonFragment(['cost' => $delivery->cost]);
        $response->assertJsonFragment(['payment_method' => null]);
    }

    public function test_an_order_with_shipping_is_cdek_shipping_can_be_calculated(): void
    {
        $this->withoutExceptionHandling();
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        Warehouse::factory()->create(['city' => $city]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['price' => 100, 'quantity' => 10]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
            'quantity'   => 2,
        ]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::CDEK->value]);
        $this->mockCDEKShippings();
        $this->artisan(self::SHIPPING_METHOD_LOAD_COMMAND_NAME)->assertExitCode(0);
        $cdek = CDEK::make();
        $shippings = $cdek->getCityShippings($city);
        $shipping = reset($shippings);
        $delivery = $cdek->getDelivery($shipping, $user->carts_total_weight);
        $data = [
            'shipping_method_id' => $shippingMethod->id,
            'shipping_uuid'      => $shipping->uuid,
        ];
        $response = $this->actingAs($user)->post($this->getCalculateUri(), $data);
        $response->assertOk();
        $response->assertJsonFragment(['name' => $user->name]);
        $response->assertJsonFragment(['code' => $shippingMethod->code]);
        $response->assertJsonFragment(['uuid' => $shipping->uuid]);
        $response->assertJsonFragment(['cost' => $delivery->cost]);
        $response->assertJsonFragment(['payment_method' => null]);
    }

    public function test_an_order_with_not_available_value_of_shipping_uuid_can_be_calculated(): void
    {
        $this->withoutExceptionHandling();
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        Warehouse::factory()->create(['city' => $city]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['price' => 100, 'quantity' => 10]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
            'quantity'   => 1,
        ]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $data = [
            'shipping_method_id' => $shippingMethod->id,
            'shipping_uuid'      => 'test_uuid',
        ];
        $response = $this->actingAs($user)->post($this->getCalculateUri(), $data);
        $response->assertOk();
        $response->assertJsonFragment(['name' => $user->name]);
        $response->assertJsonFragment(['code' => $shippingMethod->code]);
        $response->assertJsonFragment(['shipping' => null]);
        $response->assertJsonFragment(['delivery' => null]);
        $response->assertJsonFragment(['payment_method' => null]);
    }

    public function test_an_order_with_invalid_type_of_payment_method_id_cannot_be_calculated(): void
    {
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        $warehouse = Warehouse::factory()->create(['city' => $city]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['price' => 100, 'quantity' => 10]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
            'quantity'   => 1,
        ]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $data = [
            'shipping_method_id' => $shippingMethod->id,
            'shipping_uuid'      => $warehouse->uuid,
            'payment_method_id'  => 'test_payment_method_id',
        ];
        $response = $this->actingAs($user)->post($this->getCalculateUri(), $data);
        $response->assertRedirectBackWithErrors('payment_method_id');
        $response->assertInvalid('payment_method_id');
    }

    public function test_an_order_with_payment_method_is_postpay_can_be_calculated(): void
    {
        $this->withoutExceptionHandling();
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        Warehouse::factory()->create(['city' => $city]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['price' => 100, 'quantity' => 10]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
            'quantity'   => 2,
        ]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $paymentMethod = PaymentMethod::factory()->create(['code' => PaymentMethodEnum::POSTPAY->value]);
        $this->artisan(self::SHIPPING_METHOD_LOAD_COMMAND_NAME)->assertExitCode(0);
        $pickup = Pickup::make();
        $shippings = $pickup->getCityShippings($city);
        $shipping = reset($shippings);
        $delivery = $pickup->getDelivery($shipping, $user->carts_total_weight);
        $data = [
            'shipping_method_id' => $shippingMethod->id,
            'shipping_uuid'      => $shipping->uuid,
            'payment_method_id'  => $paymentMethod->id,
        ];
        $response = $this->actingAs($user)->post($this->getCalculateUri(), $data);
        $response->assertOk();
        $response->assertJsonFragment(['name' => $user->name]);
        $response->assertJsonFragment(['code' => $shippingMethod->code]);
        $response->assertJsonFragment(['uuid' => $shipping->uuid]);
        $response->assertJsonFragment(['cost' => $delivery->cost]);
        $response->assertJsonFragment(['code' => $paymentMethod->code]);
    }

    public function test_an_order_with_payment_method_is_yookassa_can_be_calculated(): void
    {
        $this->withoutExceptionHandling();
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        Warehouse::factory()->create(['city' => $city]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['price' => 100, 'quantity' => 10]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
            'quantity'   => 2,
        ]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::CDEK->value]);
        $paymentMethod = PaymentMethod::factory()->create(['code' => PaymentMethodEnum::YOOKASSA->value]);
        $this->mockCDEKShippings();
        $this->artisan(self::SHIPPING_METHOD_LOAD_COMMAND_NAME)->assertExitCode(0);
        $cdek = CDEK::make();
        $shippings = $cdek->getCityShippings($city);
        $shipping = reset($shippings);
        $delivery = $cdek->getDelivery($shipping, $user->carts_total_weight);
        $data = [
            'shipping_method_id' => $shippingMethod->id,
            'shipping_uuid'      => $shipping->uuid,
            'payment_method_id'  => $paymentMethod->id,
        ];
        $response = $this->actingAs($user)->post($this->getCalculateUri(), $data);
        $response->assertOk();
        $response->assertJsonFragment(['name' => $user->name]);
        $response->assertJsonFragment(['code' => $shippingMethod->code]);
        $response->assertJsonFragment(['uuid' => $shipping->uuid]);
        $response->assertJsonFragment(['cost' => $delivery->cost]);
        $response->assertJsonFragment(['code' => $paymentMethod->code]);
    }

    public function test_an_order_with_not_available_value_of_payment_method_can_be_calculated(): void
    {
        $this->withoutExceptionHandling();
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        Warehouse::factory()->create(['city' => $city]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['price' => 100, 'quantity' => 10]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
            'quantity'   => 2,
        ]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $paymentMethod = PaymentMethod::factory()->create(['code' => 'test_payment_method']);
        $this->artisan(self::SHIPPING_METHOD_LOAD_COMMAND_NAME)->assertExitCode(0);
        $pickup = Pickup::make();
        $shippings = $pickup->getCityShippings($city);
        $shipping = reset($shippings);
        $delivery = $pickup->getDelivery($shipping, $user->carts_total_weight);
        $data = [
            'shipping_method_id' => $shippingMethod->id,
            'shipping_uuid'      => $shipping->uuid,
            'payment_method_id'  => $paymentMethod->id,
        ];
        $response = $this->actingAs($user)->post($this->getCalculateUri(), $data);
        $response->assertOk();
        $response->assertJsonFragment(['name' => $user->name]);
        $response->assertJsonFragment(['code' => $shippingMethod->code]);
        $response->assertJsonFragment(['uuid' => $shipping->uuid]);
        $response->assertJsonFragment(['cost' => $delivery->cost]);
        $response->assertJsonFragment(['payment_method' => null]);
    }

    public function test_an_order_with_not_enabled_payment_method_for_shipping_method_can_be_calculated(): void
    {
        $this->withoutExceptionHandling();
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        Warehouse::factory()->create(['city' => $city]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['price' => 100, 'quantity' => 10]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
            'quantity'   => 2,
        ]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::CDEK->value]);
        $paymentMethod = PaymentMethod::factory()->create(['code' => PaymentMethodEnum::POSTPAY->value]);
        $this->mockCDEKShippings();
        $this->artisan(self::SHIPPING_METHOD_LOAD_COMMAND_NAME)->assertExitCode(0);
        $cdek = CDEK::make();
        $shippings = $cdek->getCityShippings($city);
        $shipping = reset($shippings);
        $delivery = $cdek->getDelivery($shipping, $user->carts_total_weight);
        $data = [
            'shipping_method_id' => $shippingMethod->id,
            'shipping_uuid'      => $shipping->uuid,
            'payment_method_id'  => $paymentMethod->id,
        ];
        $response = $this->actingAs($user)->post($this->getCalculateUri(), $data);
        $response->assertOk();
        $response->assertJsonFragment(['name' => $user->name]);
        $response->assertJsonFragment(['code' => $shippingMethod->code]);
        $response->assertJsonFragment(['uuid' => $shipping->uuid]);
        $response->assertJsonFragment(['cost' => $delivery->cost]);
        $response->assertJsonFragment(['payment_method' => null]);
    }

    public function test_an_order_can_be_stored_by_user(): void
    {
        $this->withoutExceptionHandling();
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        $warehouse = Warehouse::factory()->create(['city' => $city]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['quantity' => 10]);
        $cart = Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
            'quantity'   => 1,
        ]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $paymentMethod = PaymentMethod::factory()->create(['code' => PaymentMethodEnum::POSTPAY->value]);
        $data = [
            'shipping_method_id' => $shippingMethod->id,
            'shipping_uuid'      => $warehouse->uuid,
            'payment_method_id'  => $paymentMethod->id,
            'contact'            => [
                'name'  => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
            ],
        ];
        $response = $this->actingAs($user)->post($this->getStoreUri(), $data);
        $this->assertDatabaseCount(self::DATABASE, 1);
        $this->assertDatabaseCount(self::DELIVERIES_DATABASE, 1);
        $this->assertDatabaseCount(self::TRANSACTIONS_DATABASE, 1);
        $this->assertDatabaseCount(self::CONTACTS_DATABASE, 1);
        $order = Order::query()->first();
        $response->assertOk();
        $updatedCart = Cart::query()->find($cart->id);
        $delivery = Delivery::query()->first();
        $transaction = Transaction::query()->first();
        $contact = Contact::query()->first();
        $this->assertEquals($order->id, $updatedCart->order_id);
        $this->assertEquals($product->article, $updatedCart->article);
        $this->assertEquals($product->title, $updatedCart->title);
        $this->assertEquals($product->price, $updatedCart->price);
        $this->assertEquals($product->old_price, $updatedCart->old_price);
        $this->assertEquals($product->weight, $updatedCart->weight);
        $this->assertEquals($order->id, $delivery->order_id);
        $this->assertEquals($shippingMethod->id, $delivery->shipping_method_id);
        $this->assertEquals($warehouse->uuid, $delivery->shipping_uuid);
        $this->assertEquals($warehouse->title, $delivery->shipping_name);
        $this->assertEquals($warehouse->region, $delivery->region);
        $this->assertEquals($warehouse->city, $delivery->city);
        $this->assertEquals($warehouse->address, $delivery->address);
        $this->assertEquals($warehouse->latitude, $delivery->latitude);
        $this->assertEquals($warehouse->longitude, $delivery->longitude);
        $this->assertEquals($warehouse->phone, $delivery->phone);
        $this->assertEquals($warehouse->comment, $delivery->comment);
        $this->assertEquals($warehouse->term, $delivery->min_term);
        $this->assertEquals($warehouse->term, $delivery->max_term);
        $this->assertEquals(0, $delivery->cost);
        $this->assertEquals($order->id, $transaction->order_id);
        $this->assertEquals($paymentMethod->id, $transaction->payment_method_id);
        $this->assertEquals($order->total_sum, $transaction->amount);
        $this->assertEquals($user->name, $contact->name);
        $this->assertEquals($user->email, $contact->email);
        $this->assertEquals($user->phone, $contact->phone);
    }

    public function test_an_order_cannot_be_stored_by_guest(): void
    {
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        $warehouse = Warehouse::factory()->create(['city' => $city]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $paymentMethod = PaymentMethod::factory()->create(['code' => PaymentMethodEnum::POSTPAY->value]);
        $data = [
            'shipping_method_id' => $shippingMethod->id,
            'shipping_uuid'      => $warehouse->uuid,
            'payment_method_id'  => $paymentMethod->id,
            'contact'            => [
                'name'  => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
            ],
        ];
        $response = $this->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_empty_cart_cannot_be_stored(): void
    {
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        $warehouse = Warehouse::factory()->create(['city' => $city]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $paymentMethod = PaymentMethod::factory()->create(['code' => PaymentMethodEnum::POSTPAY->value]);
        $data = [
            'shipping_method_id' => $shippingMethod->id,
            'shipping_uuid'      => $warehouse->uuid,
            'payment_method_id'  => $paymentMethod->id,
            'contact'            => [
                'name'  => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
            ],
        ];
        $response = $this->actingAs($user)->post($this->getStoreUri(), $data);
        $response->assertBadRequest();
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_not_enough_available_cart_quantity_cannot_be_stored(): void
    {
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        $warehouse = Warehouse::factory()->create(['city' => $city]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['quantity' => 2]);
        Cart::factory()->create([
            'product_id' => $product->id,
            'user_id'    => $user->id,
            'order_id'   => null,
            'quantity'   => 3,
        ]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $paymentMethod = PaymentMethod::factory()->create(['code' => PaymentMethodEnum::POSTPAY->value]);
        $data = [
            'shipping_method_id' => $shippingMethod->id,
            'shipping_uuid'      => $warehouse->uuid,
            'payment_method_id'  => $paymentMethod->id,
            'contact'            => [
                'name'  => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
            ],
        ];
        $response = $this->actingAs($user)->post($this->getStoreUri(), $data);
        $response->assertBadRequest();
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_empty_data_cannot_be_stored(): void
    {
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        Warehouse::factory()->create(['city' => $city]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['quantity' => 10]);
        Cart::factory()->create([
            'product_id' => $product->id,
            'user_id'    => $user->id,
            'order_id'   => null,
            'quantity'   => 1,
        ]);
        ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        PaymentMethod::factory()->create(['code' => PaymentMethodEnum::POSTPAY->value]);
        $response = $this->actingAs($user)->post($this->getStoreUri());
        $response->assertRedirectBackWithErrors([
            'shipping_method_id',
            'shipping_uuid',
            'payment_method_id',
            'contact',
            'contact.name',
            'contact.email',
            'contact.phone',
        ]);
        $response->assertInvalid('shipping_method_id');
        $response->assertInvalid('shipping_uuid');
        $response->assertInvalid('payment_method_id');
        $response->assertInvalid('contact');
        $response->assertInvalid('contact.name');
        $response->assertInvalid('contact.email');
        $response->assertInvalid('contact.phone');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_empty_shipping_method_id_cannot_be_stored(): void
    {
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        $warehouse = Warehouse::factory()->create(['city' => $city]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['quantity' => 10]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
            'quantity'   => 1,
        ]);
        ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $paymentMethod = PaymentMethod::factory()->create(['code' => PaymentMethodEnum::POSTPAY->value]);
        $data = [
            'shipping_method_id' => '',
            'shipping_uuid'      => $warehouse->uuid,
            'payment_method_id'  => $paymentMethod->id,
            'contact'            => [
                'name'  => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
            ],
        ];
        $response = $this->actingAs($user)->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors([
            'shipping_method_id',
        ]);
        $response->assertInvalid('shipping_method_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_invalid_type_of_shipping_method_id_cannot_be_stored(): void
    {
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        $warehouse = Warehouse::factory()->create(['city' => $city]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['quantity' => 10]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
            'quantity'   => 1,
        ]);
        ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $paymentMethod = PaymentMethod::factory()->create(['code' => PaymentMethodEnum::POSTPAY->value]);
        $data = [
            'shipping_method_id' => 'test_shipping_method_id',
            'shipping_uuid'      => $warehouse->uuid,
            'payment_method_id'  => $paymentMethod->id,
            'contact'            => [
                'name'  => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
            ],
        ];
        $response = $this->actingAs($user)->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors([
            'shipping_method_id',
        ]);
        $response->assertInvalid('shipping_method_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_invalid_value_of_shipping_method_id_cannot_be_stored(): void
    {
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        $warehouse = Warehouse::factory()->create(['city' => $city]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['quantity' => 10]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
            'quantity'   => 1,
        ]);
        ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $paymentMethod = PaymentMethod::factory()->create(['code' => PaymentMethodEnum::POSTPAY->value]);
        $data = [
            'shipping_method_id' => 10,
            'shipping_uuid'      => $warehouse->uuid,
            'payment_method_id'  => $paymentMethod->id,
            'contact'            => [
                'name'  => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
            ],
        ];
        $response = $this->actingAs($user)->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors([
            'shipping_method_id',
        ]);
        $response->assertInvalid('shipping_method_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_empty_shipping_uuid_cannot_be_stored(): void
    {
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        Warehouse::factory()->create(['city' => $city]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['quantity' => 10]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
            'quantity'   => 1,
        ]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $paymentMethod = PaymentMethod::factory()->create(['code' => PaymentMethodEnum::POSTPAY->value]);
        $data = [
            'shipping_method_id' => $shippingMethod->id,
            'shipping_uuid'      => '',
            'payment_method_id'  => $paymentMethod->id,
            'contact'            => [
                'name'  => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
            ],
        ];
        $response = $this->actingAs($user)->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors([
            'shipping_uuid',
        ]);
        $response->assertInvalid('shipping_uuid');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_invalid_type_of_shipping_uuid_cannot_be_stored(): void
    {
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        Warehouse::factory()->create(['city' => $city]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['quantity' => 10]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
            'quantity'   => 1,
        ]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $paymentMethod = PaymentMethod::factory()->create(['code' => PaymentMethodEnum::POSTPAY->value]);
        $data = [
            'shipping_method_id' => $shippingMethod->id,
            'shipping_uuid'      => 123,
            'payment_method_id'  => $paymentMethod->id,
            'contact'            => [
                'name'  => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
            ],
        ];
        $response = $this->actingAs($user)->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors([
            'shipping_uuid',
        ]);
        $response->assertInvalid('shipping_uuid');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_empty_payment_method_id_cannot_be_stored(): void
    {
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        $warehouse = Warehouse::factory()->create(['city' => $city]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['quantity' => 10]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
            'quantity'   => 1,
        ]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        PaymentMethod::factory()->create(['code' => PaymentMethodEnum::POSTPAY->value]);
        $data = [
            'shipping_method_id' => $shippingMethod->id,
            'shipping_uuid'      => $warehouse->uuid,
            'payment_method_id'  => '',
            'contact'            => [
                'name'  => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
            ],
        ];
        $response = $this->actingAs($user)->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors([
            'payment_method_id',
        ]);
        $response->assertInvalid('payment_method_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_invalid_type_of_payment_method_id_cannot_be_stored(): void
    {
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        $warehouse = Warehouse::factory()->create(['city' => $city]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['quantity' => 10]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
            'quantity'   => 1,
        ]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        PaymentMethod::factory()->create(['code' => PaymentMethodEnum::POSTPAY->value]);
        $data = [
            'shipping_method_id' => $shippingMethod->id,
            'shipping_uuid'      => $warehouse->uuid,
            'payment_method_id'  => 'test_payment_method_id',
            'contact'            => [
                'name'  => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
            ],
        ];
        $response = $this->actingAs($user)->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors([
            'payment_method_id',
        ]);
        $response->assertInvalid('payment_method_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_invalid_value_of_payment_method_id_cannot_be_stored(): void
    {
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        $warehouse = Warehouse::factory()->create(['city' => $city]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['quantity' => 10]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
            'quantity'   => 1,
        ]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        PaymentMethod::factory()->create(['code' => PaymentMethodEnum::POSTPAY->value]);
        $data = [
            'shipping_method_id' => $shippingMethod->id,
            'shipping_uuid'      => $warehouse->uuid,
            'payment_method_id'  => 10,
            'contact'            => [
                'name'  => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
            ],
        ];
        $response = $this->actingAs($user)->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors([
            'payment_method_id',
        ]);
        $response->assertInvalid('payment_method_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_shipping_method_is_pickup_and_payment_method_is_postpay_can_be_stored(): void
    {
        $this->withoutExceptionHandling();
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        Warehouse::factory()->create(['city' => $city]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['quantity' => 10]);
        $cart = Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
            'quantity'   => 1,
        ]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $paymentMethod = PaymentMethod::factory()->create(['code' => PaymentMethodEnum::POSTPAY->value]);
        $pickup = Pickup::make();
        $shippings = $pickup->getCityShippings($city);
        $shipping = reset($shippings);
        $delivery = $pickup->getDelivery($shipping, $user->carts_total_weight);
        $data = [
            'shipping_method_id' => $shippingMethod->id,
            'shipping_uuid'      => $shipping->uuid,
            'payment_method_id'  => $paymentMethod->id,
            'contact'            => [
                'name'  => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
            ],
        ];
        $response = $this->actingAs($user)->post($this->getStoreUri(), $data);
        $this->assertDatabaseCount(self::DATABASE, 1);
        $this->assertDatabaseCount(self::DELIVERIES_DATABASE, 1);
        $this->assertDatabaseCount(self::TRANSACTIONS_DATABASE, 1);
        $order = Order::query()->first();
        $response->assertOk();
        $updatedCart = Cart::query()->find($cart->id);
        $orderDelivery = Delivery::query()->first();
        $orderTransaction = Transaction::query()->first();
        $this->assertEquals($order->id, $updatedCart->order_id);
        $this->assertEquals($product->title, $updatedCart->title);
        $this->assertEquals($order->id, $orderDelivery->order_id);
        $this->assertEquals($shippingMethod->id, $orderDelivery->shipping_method_id);
        $this->assertEquals($shipping->uuid, $orderDelivery->shipping_uuid);
        $this->assertEquals($shipping->name, $orderDelivery->shipping_name);
        $this->assertEquals($delivery->cost, $orderDelivery->cost);
        $this->assertEquals($order->id, $orderTransaction->order_id);
        $this->assertEquals($paymentMethod->id, $orderTransaction->payment_method_id);
        $this->assertEquals($order->total_sum, $orderTransaction->amount);
    }

    public function test_an_order_with_shipping_method_is_cdek_and_payment_method_is_yookassa_can_be_stored(): void
    {
        $this->withoutExceptionHandling();
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        Warehouse::factory()->create([
            'uuid' => config('cdek.warehouse_uuid'),
            'city' => $city,
        ]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['quantity' => 10]);
        $cart = Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
            'quantity'   => 1,
        ]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::CDEK->value]);
        $paymentMethod = PaymentMethod::factory()->create(['code' => PaymentMethodEnum::YOOKASSA->value]);
        $this->mockCDEKShippings();
        $this->artisan(self::SHIPPING_METHOD_LOAD_COMMAND_NAME)->assertExitCode(0);
        $cdek = CDEK::make();
        $shippings = $cdek->getCityShippings($city);
        $shipping = reset($shippings);
        $delivery = $cdek->getDelivery($shipping, $user->carts_total_weight);
        $data = [
            'shipping_method_id' => $shippingMethod->id,
            'shipping_uuid'      => $shipping->uuid,
            'payment_method_id'  => $paymentMethod->id,
            'contact'            => [
                'name'  => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
            ],
        ];
        $response = $this->actingAs($user)->post($this->getStoreUri(), $data);
        $this->assertDatabaseCount(self::DATABASE, 1);
        $this->assertDatabaseCount(self::DELIVERIES_DATABASE, 1);
        $this->assertDatabaseCount(self::TRANSACTIONS_DATABASE, 1);
        $order = Order::query()->first();
        $response->assertOk();
        $updatedCart = Cart::query()->find($cart->id);
        $orderDelivery = Delivery::query()->first();
        $orderTransaction = Transaction::query()->first();
        $this->assertEquals($order->id, $updatedCart->order_id);
        $this->assertEquals($product->title, $updatedCart->title);
        $this->assertEquals($order->id, $orderDelivery->order_id);
        $this->assertEquals($shippingMethod->id, $orderDelivery->shipping_method_id);
        $this->assertEquals($shipping->uuid, $orderDelivery->shipping_uuid);
        $this->assertEquals($shipping->name, $orderDelivery->shipping_name);
        $this->assertEquals($delivery->cost, $orderDelivery->cost);
        $this->assertEquals($order->id, $orderTransaction->order_id);
        $this->assertEquals($paymentMethod->id, $orderTransaction->payment_method_id);
        $this->assertEquals($order->total_sum, $orderTransaction->amount);
    }

    public function test_an_order_with_with_not_available_value_of_shipping_method_cannot_be_stored(): void
    {
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        Warehouse::factory()->create(['city' => $city]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['quantity' => 10]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
            'quantity'   => 1,
        ]);
        ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => 'test_shipping_method']);
        $paymentMethod = PaymentMethod::factory()->create(['code' => PaymentMethodEnum::POSTPAY->value]);
        $pickup = Pickup::make();
        $shippings = $pickup->getCityShippings($city);
        $shipping = reset($shippings);
        $data = [
            'shipping_method_id' => $shippingMethod->id,
            'shipping_uuid'      => $shipping->uuid,
            'payment_method_id'  => $paymentMethod->id,
            'contact'            => [
                'name'  => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
            ],
        ];
        $response = $this->actingAs($user)->post($this->getStoreUri(), $data);
        $response->assertBadRequest();
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_with_not_available_value_of_shipping_uuid_cannot_be_stored(): void
    {
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        Warehouse::factory()->create(['city' => $city]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['quantity' => 10]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
            'quantity'   => 1,
        ]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $paymentMethod = PaymentMethod::factory()->create(['code' => PaymentMethodEnum::POSTPAY->value]);
        $data = [
            'shipping_method_id' => $shippingMethod->id,
            'shipping_uuid'      => 'test_uuid',
            'payment_method_id'  => $paymentMethod->id,
            'contact'            => [
                'name'  => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
            ],
        ];
        $response = $this->actingAs($user)->post($this->getStoreUri(), $data);
        $response->assertBadRequest();
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_with_not_available_value_of_payment_method_cannot_be_stored(): void
    {
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        Warehouse::factory()->create(['city' => $city]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['quantity' => 10]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
            'quantity'   => 1,
        ]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $paymentMethod = PaymentMethod::factory()->create(['code' => 'test_payment_method']);
        $pickup = Pickup::make();
        $shippings = $pickup->getCityShippings($city);
        $shipping = reset($shippings);
        $data = [
            'shipping_method_id' => $shippingMethod->id,
            'shipping_uuid'      => $shipping->uuid,
            'payment_method_id'  => $paymentMethod->id,
            'contact'            => [
                'name'  => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
            ],
        ];
        $response = $this->actingAs($user)->post($this->getStoreUri(), $data);
        $response->assertBadRequest();
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_not_enabled_payment_method_for_shipping_method_cannot_be_stored(): void
    {
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        Warehouse::factory()->create([
            'uuid' => config('cdek.warehouse_uuid'),
            'city' => $city,
        ]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['quantity' => 10]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
            'quantity'   => 1,
        ]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::CDEK->value]);
        $paymentMethod = PaymentMethod::factory()->create(['code' => PaymentMethodEnum::POSTPAY->value]);
        $this->mockCDEKShippings();
        $this->artisan(self::SHIPPING_METHOD_LOAD_COMMAND_NAME)->assertExitCode(0);
        $cdek = CDEK::make();
        $shippings = $cdek->getCityShippings($city);
        $shipping = reset($shippings);
        $data = [
            'shipping_method_id' => $shippingMethod->id,
            'shipping_uuid'      => $shipping->uuid,
            'payment_method_id'  => $paymentMethod->id,
            'contact'            => [
                'name'  => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
            ],
        ];
        $response = $this->actingAs($user)->post($this->getStoreUri(), $data);
        $response->assertBadRequest();
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_empty_contact_cannot_be_stored(): void
    {
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        $warehouse = Warehouse::factory()->create(['city' => $city]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['quantity' => 10]);
        $cart = Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
            'quantity'   => 1,
        ]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $paymentMethod = PaymentMethod::factory()->create(['code' => PaymentMethodEnum::POSTPAY->value]);
        $data = [
            'shipping_method_id' => $shippingMethod->id,
            'shipping_uuid'      => $warehouse->uuid,
            'payment_method_id'  => $paymentMethod->id,
            'contact'            => '',
        ];
        $response = $this->actingAs($user)->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors([
            'contact',
        ]);
        $response->assertInvalid('contact');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_invalid_type_of_contact_cannot_be_stored(): void
    {
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        $warehouse = Warehouse::factory()->create(['city' => $city]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['quantity' => 10]);
        $cart = Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
            'quantity'   => 1,
        ]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $paymentMethod = PaymentMethod::factory()->create(['code' => PaymentMethodEnum::POSTPAY->value]);
        $data = [
            'shipping_method_id' => $shippingMethod->id,
            'shipping_uuid'      => $warehouse->uuid,
            'payment_method_id'  => $paymentMethod->id,
            'contact'            => 123,
        ];
        $response = $this->actingAs($user)->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors([
            'contact',
        ]);
        $response->assertInvalid('contact');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_empty_contact_name_cannot_be_stored(): void
    {
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        $warehouse = Warehouse::factory()->create(['city' => $city]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['quantity' => 10]);
        $cart = Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
            'quantity'   => 1,
        ]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $paymentMethod = PaymentMethod::factory()->create(['code' => PaymentMethodEnum::POSTPAY->value]);
        $data = [
            'shipping_method_id' => $shippingMethod->id,
            'shipping_uuid'      => $warehouse->uuid,
            'payment_method_id'  => $paymentMethod->id,
            'contact'            => [
                'name'  => '',
                'email' => $user->email,
                'phone' => $user->phone,
            ],
        ];
        $response = $this->actingAs($user)->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors([
            'contact.name',
        ]);
        $response->assertInvalid('contact.name');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_invalid_type_of_contact_name_cannot_be_stored(): void
    {
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        $warehouse = Warehouse::factory()->create(['city' => $city]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['quantity' => 10]);
        $cart = Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
            'quantity'   => 1,
        ]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $paymentMethod = PaymentMethod::factory()->create(['code' => PaymentMethodEnum::POSTPAY->value]);
        $data = [
            'shipping_method_id' => $shippingMethod->id,
            'shipping_uuid'      => $warehouse->uuid,
            'payment_method_id'  => $paymentMethod->id,
            'contact'            => [
                'name'  => 123,
                'email' => $user->email,
                'phone' => $user->phone,
            ],
        ];
        $response = $this->actingAs($user)->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors([
            'contact.name',
        ]);
        $response->assertInvalid('contact.name');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_empty_contact_email_cannot_be_stored(): void
    {
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        $warehouse = Warehouse::factory()->create(['city' => $city]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['quantity' => 10]);
        $cart = Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
            'quantity'   => 1,
        ]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $paymentMethod = PaymentMethod::factory()->create(['code' => PaymentMethodEnum::POSTPAY->value]);
        $data = [
            'shipping_method_id' => $shippingMethod->id,
            'shipping_uuid'      => $warehouse->uuid,
            'payment_method_id'  => $paymentMethod->id,
            'contact'            => [
                'name'  => $user->name,
                'email' => '',
                'phone' => $user->phone,
            ],
        ];
        $response = $this->actingAs($user)->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors([
            'contact.email',
        ]);
        $response->assertInvalid('contact.email');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_invalid_type_of_contact_email_cannot_be_stored(): void
    {
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        $warehouse = Warehouse::factory()->create(['city' => $city]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['quantity' => 10]);
        $cart = Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
            'quantity'   => 1,
        ]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $paymentMethod = PaymentMethod::factory()->create(['code' => PaymentMethodEnum::POSTPAY->value]);
        $data = [
            'shipping_method_id' => $shippingMethod->id,
            'shipping_uuid'      => $warehouse->uuid,
            'payment_method_id'  => $paymentMethod->id,
            'contact'            => [
                'name'  => $user->name,
                'email' => 123,
                'phone' => $user->phone,
            ],
        ];
        $response = $this->actingAs($user)->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors([
            'contact.email',
        ]);
        $response->assertInvalid('contact.email');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_invalid_value_of_contact_email_cannot_be_stored(): void
    {
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        $warehouse = Warehouse::factory()->create(['city' => $city]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['quantity' => 10]);
        $cart = Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
            'quantity'   => 1,
        ]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $paymentMethod = PaymentMethod::factory()->create(['code' => PaymentMethodEnum::POSTPAY->value]);
        $data = [
            'shipping_method_id' => $shippingMethod->id,
            'shipping_uuid'      => $warehouse->uuid,
            'payment_method_id'  => $paymentMethod->id,
            'contact'            => [
                'name'  => $user->name,
                'email' => 'test_email',
                'phone' => $user->phone,
            ],
        ];
        $response = $this->actingAs($user)->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors([
            'contact.email',
        ]);
        $response->assertInvalid('contact.email');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_empty_contact_phone_cannot_be_stored(): void
    {
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        $warehouse = Warehouse::factory()->create(['city' => $city]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['quantity' => 10]);
        $cart = Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
            'quantity'   => 1,
        ]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $paymentMethod = PaymentMethod::factory()->create(['code' => PaymentMethodEnum::POSTPAY->value]);
        $data = [
            'shipping_method_id' => $shippingMethod->id,
            'shipping_uuid'      => $warehouse->uuid,
            'payment_method_id'  => $paymentMethod->id,
            'contact'            => [
                'name'  => $user->name,
                'email' => $user->email,
                'phone' => '',
            ],
        ];
        $response = $this->actingAs($user)->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors([
            'contact.phone',
        ]);
        $response->assertInvalid('contact.phone');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_invalid_type_of_contact_phone_cannot_be_stored(): void
    {
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        $warehouse = Warehouse::factory()->create(['city' => $city]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['quantity' => 10]);
        $cart = Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
            'quantity'   => 1,
        ]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $paymentMethod = PaymentMethod::factory()->create(['code' => PaymentMethodEnum::POSTPAY->value]);
        $data = [
            'shipping_method_id' => $shippingMethod->id,
            'shipping_uuid'      => $warehouse->uuid,
            'payment_method_id'  => $paymentMethod->id,
            'contact'            => [
                'name'  => $user->name,
                'email' => $user->email,
                'phone' => 123,
            ],
        ];
        $response = $this->actingAs($user)->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors([
            'contact.phone',
        ]);
        $response->assertInvalid('contact.phone');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_invalid_value_of_contact_phone_cannot_be_stored(): void
    {
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        $warehouse = Warehouse::factory()->create(['city' => $city]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['quantity' => 10]);
        $cart = Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => null,
            'quantity'   => 1,
        ]);
        $shippingMethod = ShippingMethod::factory()->create(['code' => ShippingMethodEnum::PICKUP->value]);
        $paymentMethod = PaymentMethod::factory()->create(['code' => PaymentMethodEnum::POSTPAY->value]);
        $data = [
            'shipping_method_id' => $shippingMethod->id,
            'shipping_uuid'      => $warehouse->uuid,
            'payment_method_id'  => $paymentMethod->id,
            'contact'            => [
                'name'  => $user->name,
                'email' => $user->email,
                'phone' => 'test_phone',
            ],
        ];
        $response = $this->actingAs($user)->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors([
            'contact.phone',
        ]);
        $response->assertInvalid('contact.phone');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_show_can_be_viewed_by_user(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        $response = $this->actingAs($user)->get($this->getShowUri($order->id));
        $response->assertOk();
        $response->assertSeeHtml($order->id);
        $response->assertSeeHtml($order->date_added);
        $response->assertSeeHtml(htmlspecialchars(json_encode("{$order->status_title}")));
    }

    public function test_an_order_show_cannot_be_viewed_by_guest(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        $response = $this->get($this->getShowUri($order->id));
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_an_order_show_cannot_be_viewed_by_another_user(): void
    {
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        $response = $this->actingAs($anotherUser)->get($this->getShowUri($order->id));
        $response->assertForbidden();
    }

    public function test_an_order_show_with_relations_can_be_viewed_by_user(): void
    {
        $this->withoutExceptionHandling();
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        Warehouse::factory()->create(['city' => $city]);
        $createdOrder = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        $order = Order::query()->find($createdOrder->id);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => $order->id,
            'article'    => $product->article,
            'title'      => $product->title,
            'price'      => $product->price,
            'old_price'  => $product->old_price,
        ]);
        $shippingMethod = ShippingMethod::factory()->create();
        Delivery::factory()->create([
            'order_id'           => $order->id,
            'shipping_method_id' => $shippingMethod->id,
        ]);
        $paymentMethod = PaymentMethod::factory()->create();
        Transaction::factory()->create([
            'order_id'          => $order->id,
            'payment_method_id' => $paymentMethod->id,
            'amount'            => $order->need_to_pay_amount,
            'external_amount'   => $order->need_to_pay_amount,
            'status'            => PaymentStatusEnum::SUCCEEDED->value,
        ]);
        Contact::factory()->create([
            'order_id' => $order->id,
            'name'     => $user->name,
            'email'    => $user->email,
            'phone'    => $user->phone,
        ]);
        $response = $this->actingAs($user)->get($this->getShowUri($order->id));
        $response->assertOk();
        $response->assertSeeHtml($order->id);
        $response->assertSeeHtml($order->carts->pluck('product_title')->toArray());
        $response->assertSeeHtml($order->total_sum);
        $response->assertSeeHtml($order->total_weight);
        $response->assertSeeHtml($order->deliveries->pluck('shipping_uuid')->toArray());
        $response->assertSeeHtml($order->transactions->pluck('payment_uuid')->toArray());
        $response->assertSeeHtml($order->contacts->pluck('name')->toArray());
        $carts = Cart::query()->where('order_id', $order->id)->get();
        $this->assertEquals($carts->sum('total_sum'), $order->carts_total_sum);
        $this->assertEquals($carts->sum('total_weight'), $order->total_weight);
        foreach ($carts as $cart) {
            $response->assertSeeHtml($cart->article);
            $response->assertSeeHtml($cart->title);
        }
        $deliveries = Delivery::query()
            ->where('order_id', $order->id)
            ->get();
        $this->assertEquals($deliveries->sum('cost'), $order->deliveries_total_sum);
        $this->assertEquals(
            $carts->sum('total_sum') + $deliveries->sum('cost'),
            $order->total_sum
        );
        $transactions = Transaction::query()
            ->where('order_id', $order->id)
            ->whereIn('status', PaymentStatusEnum::paid())
            ->get();
        $this->assertEquals($transactions->sum('amount'), $order->paid_amount);
    }

    public function test_an_order_show_with_invalid_type_of_id_cannot_be_viewed(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get($this->getShowUri('test'));
        $response->assertNotFound();
    }

    public function test_an_order_show_show_with_invalid_value_of_id_cannot_be_viewed(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get($this->getShowUri(10));
        $response->assertNotFound();
    }

    public function test_an_order_transaction_index_cannot_be_viewed_by_user(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        $response = $this->actingAs($user)->get($this->getIndexTransactionUri($order->id));
        $response->assertRedirect($this->getShowUri($order->id));
    }

    public function test_an_order_transaction_index_cannot_be_viewed_by_guest(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        $response = $this->get($this->getIndexTransactionUri($order->id));
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_an_order_transaction_can_be_updated_by_user(): void
    {
        $this->withoutExceptionHandling();
        $city = 'Москва';
        $region = Region::factory()->create(['city' => $city]);
        $createdUser = User::factory()->create(['region_id' => $region->id]);
        $user = User::query()->find($createdUser->id);
        Warehouse::factory()->create(['city' => $city]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        Product::factory(3)->create();
        $products = Product::all();
        $createdOrder = Order::factory()->create([
            'user_id' => $user->id,
            'status'  => OrderStatusEnum::CREATED->value,
        ]);
        $order = Order::query()->find($createdOrder->id);
        $shippingMethod = ShippingMethod::factory()->create([
            'code' => ShippingMethodEnum::PICKUP->value,
        ]);
        Delivery::factory()->create([
            'order_id'           => $order->id,
            'shipping_method_id' => $shippingMethod->id,
        ]);
        $paymentMethod = PaymentMethod::factory()->create([
            'code' => PaymentMethodEnum::YOOKASSA->value,
        ]);
        foreach ($products as $product) {
            Cart::factory()->create([
                'user_id'    => $user->id,
                'product_id' => $product->id,
                'order_id'   => $order->id,
            ]);
        }
        $transaction = Transaction::factory()->create([
            'order_id'          => $order->id,
            'payment_method_id' => $paymentMethod->id,
            'amount'            => $order->need_to_pay_amount,
            'status'            => PaymentStatusEnum::PENDING->value,
        ]);
        $paymentUuid = '23d93cac-000f-5000-8000-126628f15141';
        $payment = new YookassaPayment([
            'uuid'             => $paymentUuid,
            'status'           => 'pending',
            'amount'           => $order->need_to_pay_amount,
            'currency'         => 'RUB',
            'confirmation_url' => $this->getYookassaConfirmationUrl($paymentUuid),
        ]);
        $this->partialMock(Yookassa::class, function (MockInterface $mock) use ($order, $payment) {
            $mock->shouldReceive('storePayment')->once()->andReturn($payment);
        });
        $response = $this->actingAs($user)->post($this->getUpdateTransactionUri($order->id, $transaction->id));
        $response->assertConflict();
        $updatedTransaction = Transaction::query()->find($transaction->id);
        $this->assertEquals($order->need_to_pay_amount, $updatedTransaction->amount);
        $this->assertEquals($order->need_to_pay_amount, $updatedTransaction->external_amount);
        $this->assertEquals($paymentUuid, $updatedTransaction->payment_uuid);
    }

    public function test_an_order_transaction_cannot_be_updated_by_guest(): void
    {
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        Product::factory(3)->create();
        $products = Product::all();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        $paymentMethod = PaymentMethod::factory()->create([
            'code' => PaymentMethodEnum::YOOKASSA->value,
        ]);
        foreach ($products as $product) {
            Cart::factory()->create([
                'user_id'    => $user->id,
                'product_id' => $product->id,
                'order_id'   => $order->id,
            ]);
        }
        $transaction = Transaction::factory()->create([
            'order_id'          => $order->id,
            'payment_method_id' => $paymentMethod->id,
            'amount'            => $order->need_to_pay_amount,
            'status'            => PaymentStatusEnum::PENDING->value,
        ]);
        $response = $this->post($this->getUpdateTransactionUri($order->id, $transaction->id));
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_an_order_transaction_with_order_is_paid_cannot_be_updated(): void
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
        $paymentMethod = PaymentMethod::factory()->create([
            'code' => PaymentMethodEnum::YOOKASSA->value,
        ]);
        foreach ($products as $product) {
            Cart::factory()->create([
                'user_id'    => $user->id,
                'product_id' => $product->id,
                'order_id'   => $order->id,
            ]);
        }
        $paymentUuid = '23d93cac-000f-5000-8000-126628f15141';
        $transaction = Transaction::factory()->create([
            'order_id'          => $order->id,
            'payment_method_id' => $paymentMethod->id,
            'amount'            => $order->need_to_pay_amount,
            'external_amount'   => $order->need_to_pay_amount,
            'payment_uuid'      => $paymentUuid,
            'status'            => PaymentStatusEnum::SUCCEEDED->value,
        ]);
        $response = $this->actingAs($user)->post($this->getUpdateTransactionUri($order->id, $transaction->id));
        $response->assertOk();
        $response->assertSeeHtml(str_replace('/', '\/', $this->getShowUri($order->id)));
    }

    public function test_an_order_transaction_with_not_available_payment_method_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        Product::factory(3)->create();
        $products = Product::all();
        $order = Order::factory()->create([
            'user_id' => $user->id,
            'status' => OrderStatusEnum::CREATED->value,
        ]);
        $paymentMethod = PaymentMethod::factory()->create([
            'code' => PaymentMethodEnum::POSTPAY->value,
        ]);
        foreach ($products as $product) {
            Cart::factory()->create([
                'user_id'    => $user->id,
                'product_id' => $product->id,
                'order_id'   => $order->id,
            ]);
        }
        $transaction = Transaction::factory()->create([
            'order_id'          => $order->id,
            'payment_method_id' => $paymentMethod->id,
            'amount'            => $order->need_to_pay_amount,
            'status'            => PaymentStatusEnum::PENDING->value,
        ]);
        $response = $this->actingAs($user)->post($this->getUpdateTransactionUri($order->id, $transaction->id));
        $response->assertOk();
        $response->assertSeeHtml(str_replace('/', '\/', $this->getShowUri($order->id)));
    }

    public function test_an_order_transaction_with_invalid_payment_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        Product::factory(3)->create();
        $products = Product::all();
        $order = Order::factory()->create([
            'user_id' => $user->id,
            'status' => OrderStatusEnum::CREATED->value,
        ]);
        $paymentMethod = PaymentMethod::factory()->create([
            'code' => PaymentMethodEnum::YOOKASSA->value,
        ]);
        foreach ($products as $product) {
            Cart::factory()->create([
                'user_id'    => $user->id,
                'product_id' => $product->id,
                'order_id'   => $order->id,
            ]);
        }
        $transaction = Transaction::factory()->create([
            'order_id'          => $order->id,
            'payment_method_id' => $paymentMethod->id,
            'amount'            => $order->need_to_pay_amount,
            'status'            => PaymentStatusEnum::PENDING->value,
        ]);
        $paymentUuid = '23d93cac-000f-5000-8000-126628f15141';
        $payment = new YookassaPayment([
            'uuid'             => $paymentUuid,
            'status'           => 'test',
            'amount'           => $order->need_to_pay_amount,
            'currency'         => 'RUB',
            'confirmation_url' => $this->getYookassaConfirmationUrl($paymentUuid),
        ]);
        $this->partialMock(Yookassa::class, function (MockInterface $mock) use ($order, $payment) {
            $mock->shouldReceive('storePayment')->once()->andReturn($payment);
        });
        $response = $this->actingAs($user)->post($this->getUpdateTransactionUri($order->id, $transaction->id));
        $response->assertOk();
        $response->assertSeeHtml(str_replace('/', '\/', $this->getShowUri($order->id)));
    }

    public function test_an_order_transaction_with_invalid_type_of_order_id_cannot_be_updated(): void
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
        $paymentMethod = PaymentMethod::factory()->create([
            'code' => PaymentMethodEnum::YOOKASSA->value,
        ]);
        $transaction = Transaction::factory()->create([
            'order_id'          => $order->id,
            'payment_method_id' => $paymentMethod->id,
            'amount'            => $order->need_to_pay_amount,
            'status'            => PaymentStatusEnum::PENDING->value,
        ]);
        $response = $this->actingAs($user)->post($this->getUpdateTransactionUri('test', $transaction->id));
        $response->assertNotFound();
    }

    public function test_an_order_transaction_with_invalid_value_of_order_id_cannot_be_updated(): void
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
        $paymentMethod = PaymentMethod::factory()->create([
            'code' => PaymentMethodEnum::YOOKASSA->value,
        ]);
        $transaction = Transaction::factory()->create([
            'order_id'          => $order->id,
            'payment_method_id' => $paymentMethod->id,
            'amount'            => $order->need_to_pay_amount,
            'status'            => PaymentStatusEnum::PENDING->value,
        ]);
        $response = $this->actingAs($user)->post($this->getUpdateTransactionUri(10, $transaction->id));
        $response->assertNotFound();
    }

    public function test_an_order_transaction_with_invalid_type_of_transaction_id_cannot_be_updated(): void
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
        $response = $this->actingAs($user)->post($this->getUpdateTransactionUri($order->id, 'test'));
        $response->assertNotFound();
    }

    public function test_an_order_transaction_with_invalid_value_of_transaction_id_cannot_be_updated(): void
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
        $response = $this->actingAs($user)->post($this->getUpdateTransactionUri($order->id, 10));
        $response->assertNotFound();
    }

    public function test_an_order_transaction_cannot_be_updated_by_another_order(): void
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
        $paymentMethod = PaymentMethod::factory()->create([
            'code' => PaymentMethodEnum::YOOKASSA->value,
        ]);
        $transaction = Transaction::factory()->create([
            'order_id'          => $anotherOrder->id,
            'payment_method_id' => $paymentMethod->id,
            'amount'            => $order->need_to_pay_amount,
            'status'            => PaymentStatusEnum::PENDING->value,
        ]);
        $response = $this->actingAs($user)->post($this->getUpdateTransactionUri($order->id, $transaction->id));
        $response->assertForbidden();
    }
}
