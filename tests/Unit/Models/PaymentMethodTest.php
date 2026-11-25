<?php

namespace Tests\Unit\Models;

use App\Enums\PaymentMethod\PaymentMethodEnum;
use App\Models\PaymentMethod;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentMethodTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_payment_method_is_model(): void
    {
        $paymentMethod = PaymentMethod::factory()->create();
        $this->assertInstanceOf(PaymentMethod::class, $paymentMethod);
    }

    public function test_a_payment_method_can_get_is_postpay_attribute(): void
    {
        $createdPaymentMethod = PaymentMethod::factory()->create(['code' => PaymentMethodEnum::POSTPAY->value]);
        $paymentMethod = PaymentMethod::query()->find($createdPaymentMethod->id);
        $createdPaymentMethod2 = PaymentMethod::factory()->create(['code' => PaymentMethodEnum::YOOKASSA->value]);
        $paymentMethod2 = PaymentMethod::query()->find($createdPaymentMethod2->id);
        $createdPaymentMethod3 = PaymentMethod::factory()->create(['code' => 'test_payment_method']);
        $paymentMethod3 = PaymentMethod::query()->find($createdPaymentMethod3->id);
        $this->assertTrue($paymentMethod->is_postpay);
        $this->assertFalse($paymentMethod2->is_postpay);
        $this->assertFalse($paymentMethod3->is_postpay);
    }

    public function test_a_payment_method_can_get_is_prepay_attribute(): void
    {
        $createdPaymentMethod = PaymentMethod::factory()->create(['code' => PaymentMethodEnum::YOOKASSA->value]);
        $paymentMethod = PaymentMethod::query()->find($createdPaymentMethod->id);
        $createdPaymentMethod2 = PaymentMethod::factory()->create(['code' => PaymentMethodEnum::POSTPAY->value]);
        $paymentMethod2 = PaymentMethod::query()->find($createdPaymentMethod2->id);
        $createdPaymentMethod3 = PaymentMethod::factory()->create(['code' => 'test_payment_method']);
        $paymentMethod3 = PaymentMethod::query()->find($createdPaymentMethod3->id);
        $this->assertTrue($paymentMethod->is_prepay);
        $this->assertFalse($paymentMethod2->is_prepay);
        $this->assertFalse($paymentMethod3->is_prepay);
    }
}
