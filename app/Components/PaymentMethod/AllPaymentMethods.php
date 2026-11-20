<?php

namespace App\Components\PaymentMethod;

use App\Enums\PaymentMethod\PaymentMethodEnum;
use App\Models\PaymentMethod;
use App\Services\PaymentMethodService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

class AllPaymentMethods
{
    public static function getAll(): array
    {
        $allPaymentMethods = [];
        foreach (PaymentMethodService::getAll() as $model) {
            $paymentMethod = match ($model->code) {
                PaymentMethodEnum::POSTPAY->value  => Postpay::make(),
                PaymentMethodEnum::YOOKASSA->value => Yookassa::make(),
                default                            => null,
            };
            if ($paymentMethod !== null) {
                $allPaymentMethods[$model->code] = $paymentMethod;
            }
        }
        return $allPaymentMethods;
    }

    public static function getByCode(string $code): ?PaymentMethodInterface
    {
        return self::getAll()[$code] ?? null;
    }
}
