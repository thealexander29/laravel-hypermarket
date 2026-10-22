<?php

namespace Tests\Unit\Models;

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
}
