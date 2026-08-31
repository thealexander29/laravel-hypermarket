<?php

namespace App\Http\Controllers\Client;

use App\Enums\Order\OrderStatusEnum;
use App\Enums\Transaction\PaymentStatusEnum;
use App\Enums\Transaction\YookassaPaymentStatusEnum;
use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Exception;
use Illuminate\Support\Facades\Log;

class TransactionController extends Controller
{
    public function callback(): void
    {
        $source = file_get_contents('php://input');
        $requestBody = json_decode($source, true);
        Log::channel('custom')->info(json_encode($requestBody));
        try {
            $event = $requestBody['event'] ?? null;
            if (empty($event)) {
                throw new Exception('Empty request event');
            }
            $objectId = $requestBody['object']['id'] ?? null;
            if (empty($objectId)) {
                throw new Exception('Empty request object id');
            }
            $paymentStatus = YookassaPaymentStatusEnum::valueIdMap()[$event] ?? PaymentStatusEnum::PENDING->value;
            $transaction = Transaction::query()->where('payment_uuid', $objectId)->first();
            if (empty($transaction)) {
                return;
            }
            $transaction->update([
                'status' => $paymentStatus,
            ]);
            if ($paymentStatus === PaymentStatusEnum::SUCCEEDED->value) {
                $transaction->order()->update([
                    'status' => OrderStatusEnum::SUCCEEDED->value,
                ]);
            }
        } catch (Exception $e) {
            // Обработка ошибок при неверных данных
        }
    }
}
