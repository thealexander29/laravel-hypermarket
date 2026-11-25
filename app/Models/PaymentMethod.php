<?php

namespace App\Models;

use App\Components\PaymentMethod\AllPaymentMethods;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    use HasFactory;

    public function getIsPostpayAttribute(): bool
    {
        $paymentMethodComponent = AllPaymentMethods::getByCode($this->code);
        return $paymentMethodComponent?->isPostpay() ?? false;
    }

    public function getIsPrepayAttribute(): bool
    {
        $paymentMethodComponent = AllPaymentMethods::getByCode($this->code);
        return $paymentMethodComponent?->isPrepay() ?? false;
    }
}
