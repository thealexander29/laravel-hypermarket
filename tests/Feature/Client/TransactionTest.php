<?php

namespace Tests\Feature\Client;

use App\Components\Payment\YookassaPayment;
use App\Components\PaymentMethod\Yookassa;
use App\Enums\Order\OrderStatusEnum;
use App\Enums\PaymentMethod\PaymentMethodEnum;
use App\Enums\ShippingMethod\ShippingMethodEnum;
use App\Enums\Transaction\PaymentStatusEnum;
use App\Enums\Transaction\YookassaPaymentStatusEnum;
use App\Models\Cart;
use App\Models\Category;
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

class TransactionTest extends TestCase
{
    use EntityTrait;
    use RefreshDatabase;
    public const string DATABASE = 'transactions';
    protected const string PAY_URI_TEMPLATE = '/transactions/{id}/pay';
    protected const string ORDER_SHOW_URI_TEMPLATE = '/orders/{id}';
    protected const string CALLBACK_URI = '/transactions/callbacks';
    protected const string YOOKASSA_CONFIRMATION_URL_TEMPLATE = 'https://yoomoney.ru/api-pages/v2/payment-confirm/epl?orderId={payment_uuid}';

    protected function getPayUri(int|string $id): string
    {
        return str_replace(
            '{id}',
            $id,
            self::PAY_URI_TEMPLATE
        );
    }

    protected function getOrderShowUri(int|string $id): string
    {
        return str_replace('{id}', $id, self::ORDER_SHOW_URI_TEMPLATE);
    }

    protected function getYookassaConfirmationUrl(string $paymentUuid): string
    {
        return str_replace('{payment_uuid}', $paymentUuid, self::YOOKASSA_CONFIRMATION_URL_TEMPLATE);
    }

    protected function getCallbackUri(): string
    {
        return self::CALLBACK_URI;
    }

    public function test_a_transaction_can_be_paid_by_user(): void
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
        $response = $this->actingAs($user)->post($this->getPayUri($transaction->id));
        $response->assertConflict();
        $updatedTransaction = Transaction::query()->find($transaction->id);
        $this->assertEquals($order->need_to_pay_amount, $updatedTransaction->amount);
        $this->assertEquals($order->need_to_pay_amount, $updatedTransaction->external_amount);
        $this->assertEquals($paymentUuid, $updatedTransaction->payment_uuid);
    }

    public function test_a_transaction_cannot_be_paid_by_guest(): void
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
        $response = $this->post($this->getPayUri($transaction->id));
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_a_transaction_cannot_be_paid_by_another_order(): void
    {
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
            'status'  => OrderStatusEnum::CREATED->value,
        ]);
        Order::factory()->create([
            'user_id' => $anotherUser->id,
            'status'  => OrderStatusEnum::CREATED->value,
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
        $response = $this->actingAs($anotherUser)->post($this->getPayUri($transaction->id));
        $response->assertForbidden();
    }

    public function test_a_transaction_with_order_is_paid_cannot_be_paid(): void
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
        $response = $this->actingAs($user)->post($this->getPayUri($transaction->id));
        $response->assertOk();
        $response->assertSeeHtml(str_replace('/', '\/', $this->getOrderShowUri($order->id)));
    }

    public function test_a_transaction_with_not_available_payment_method_cannot_be_paid(): void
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
        $response = $this->actingAs($user)->post($this->getPayUri($transaction->id));
        $response->assertOk();
        $response->assertSeeHtml(str_replace('/', '\/', $this->getOrderShowUri($order->id)));
    }

    public function test_a_transaction_with_invalid_payment_cannot_be_paid(): void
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
        $response = $this->actingAs($user)->post($this->getPayUri($transaction->id));
        $response->assertOk();
        $response->assertSeeHtml(str_replace('/', '\/', $this->getOrderShowUri($order->id)));
    }

    public function test_a_transaction_with_invalid_type_of_id_cannot_be_paid(): void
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
        $response = $this->actingAs($user)->post($this->getPayUri('test'));
        $response->assertNotFound();
    }

    public function test_a_transaction_with_invalid_value_of_id_cannot_be_paid(): void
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
        $response = $this->actingAs($user)->post($this->getPayUri(10));
        $response->assertNotFound();
    }

    public function test_a_transaction_callback_can_be_processed(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        Product::factory(3)->create();
        $products = Product::all();
        $order = Order::factory()->create([
            'user_id' => $user->id,
            'status' => OrderStatusEnum::CREATED->value,
        ]);
        $paymentMethod = PaymentMethod::factory()->create();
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
            'amount'            => $order->total_sum,
            'external_amount'   => $order->total_sum,
            'payment_uuid'      => $paymentUuid,
            'status'            => PaymentStatusEnum::PENDING->value,
        ]);
        $data = [
            'object' => [
                'id'     => $paymentUuid,
                'status' => YookassaPaymentStatusEnum::SUCCEEDED->value,
            ],
        ];
        $response = $this->postJson($this->getCallbackUri(), $data);
        $response->assertOk();
        $updatedTransaction = Transaction::query()->find($transaction->id);
        $this->assertEquals(PaymentStatusEnum::SUCCEEDED->value, $updatedTransaction->status);
    }

    public function test_a_transaction_callback_with_empty_data_cannot_be_processed(): void
    {
        $response = $this->postJson($this->getCallbackUri());
        $response->assertBadRequest();
    }

    public function test_a_transaction_callback_with_empty_object_cannot_be_processed(): void
    {
        $data = [
            'object' => '',
        ];
        $response = $this->postJson($this->getCallbackUri(), $data);
        $response->assertBadRequest();
    }

    public function test_a_transaction_callback_with_invalid_type_of_object_cannot_be_processed(): void
    {
        $data = [
            'object' => 'test_object',
        ];
        $response = $this->postJson($this->getCallbackUri(), $data);
        $response->assertBadRequest();
    }

    public function test_a_transaction_callback_with_empty_object_id_cannot_be_processed(): void
    {
        $data = [
            'object' => [
                'id'     => '',
                'status' => YookassaPaymentStatusEnum::SUCCEEDED->value,
            ],
        ];
        $response = $this->postJson($this->getCallbackUri(), $data);
        $response->assertBadRequest();
    }

    public function test_a_transaction_callback_with_invalid_type_of_object_id_cannot_be_processed(): void
    {
        $data = [
            'object' => [
                'id'     => ['test'],
                'status' => YookassaPaymentStatusEnum::SUCCEEDED->value,
            ],
        ];
        $response = $this->postJson($this->getCallbackUri(), $data);
        $response->assertBadRequest();
    }

    public function test_a_transaction_callback_with_invalid_value_of_object_id_cannot_be_processed(): void
    {
        $data = [
            'object' => [
                'id'     => 'test',
                'status' => YookassaPaymentStatusEnum::SUCCEEDED->value,
            ],
        ];
        $response = $this->postJson($this->getCallbackUri(), $data);
        $response->assertBadRequest();
    }

    public function test_a_transaction_callback_with_empty_object_status_cannot_be_processed(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        $paymentMethod = PaymentMethod::factory()->create();
        $transaction = Transaction::factory()->create([
            'order_id'          => $order->id,
            'payment_method_id' => $paymentMethod->id,
            'status'            => PaymentStatusEnum::PENDING->value,
        ]);
        $data = [
            'object' => [
                'id'     => $transaction->payment_uuid,
                'status' => '',
            ],
        ];
        $response = $this->postJson($this->getCallbackUri(), $data);
        $response->assertBadRequest();
    }

    public function test_a_transaction_callback_with_invalid_type_of_object_status_cannot_be_processed(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        $paymentMethod = PaymentMethod::factory()->create();
        $transaction = Transaction::factory()->create([
            'order_id'          => $order->id,
            'payment_method_id' => $paymentMethod->id,
            'status'            => PaymentStatusEnum::PENDING->value,
        ]);
        $data = [
            'object' => [
                'id'     => $transaction->payment_uuid,
                'status' => ['test'],
            ],
        ];
        $response = $this->postJson($this->getCallbackUri(), $data);
        $response->assertBadRequest();
    }

    public function test_a_transaction_callback_with_not_available_value_of_object_status_can_be_processed(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        $paymentMethod = PaymentMethod::factory()->create();
        $transaction = Transaction::factory()->create([
            'order_id'          => $order->id,
            'payment_method_id' => $paymentMethod->id,
            'status'            => PaymentStatusEnum::SUCCEEDED->value,
        ]);
        $data = [
            'object' => [
                'id'     => $transaction->payment_uuid,
                'status' => 'test',
            ],
        ];
        $response = $this->postJson($this->getCallbackUri(), $data);
        $response->assertOk();
        $updatedTransaction = Transaction::query()->find($transaction->id);
        $this->assertEquals(PaymentStatusEnum::PENDING->value, $updatedTransaction->status);
    }
}
