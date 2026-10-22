<?php

namespace Tests\Feature\Client;

use App\Enums\Order\OrderStatusEnum;
use App\Enums\Transaction\PaymentStatusEnum;
use App\Enums\Transaction\YookassaPaymentStatusEnum;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\ProductGroup;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Tests\Traits\EntityTrait;

class TransactionTest extends TestCase
{
    use EntityTrait;
    use RefreshDatabase;
    public const string DATABASE = 'transactions';
    protected const string CALLBACK_URI = '/transactions/callbacks';

    protected function getCallbackUri(): string
    {
        return self::CALLBACK_URI;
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
