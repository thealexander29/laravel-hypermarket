<?php

namespace App\Components\Payments;

use YooKassa\Request\Payments\CreatePaymentResponse;

class YookassaPayment extends AbstractPayment implements PaymentInterface
{
    public static function makeFromResponse(CreatePaymentResponse $response): YookassaPayment
    {
        return new self([
            'uuid'             => $response->id,
            'status'           => $response->status,
            'amount'           => $response->amount->value,
            'currency'         => $response->amount->currency,
            'confirmation_url' => $response->confirmation->confirmation_url,
        ]);
    }
}
