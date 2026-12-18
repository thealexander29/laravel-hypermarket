<?php

namespace App\Http\Controllers\Client;

use App\Exceptions\Transaction\TransactionPayException;
use App\Http\Controllers\Controller;
use App\Mappers\Client\TransactionMapper;
use App\Models\Transaction;
use App\Services\TransactionService;
use Exception;
use Illuminate\Contracts\Routing\ResponseFactory as RoutingResponseFactory;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Support\Facades\Log;
use Inertia\Response;
use Inertia\ResponseFactory;

class TransactionController extends Controller
{

    public function pay(
        Transaction $transaction
    ): RoutingResponseFactory|HttpResponse|ResponseFactory|Response {
        try {
            $payment = TransactionService::storePayment($transaction);
        } catch (TransactionPayException $exception) {
            return inertia(
                'Client/Error/Index',
                TransactionMapper::errorPay($transaction, $exception)
            );
        }
        return response('', HttpResponse::HTTP_CONFLICT)->header(
            'X-Inertia-Location',
            $payment->confirmation_url
        );
    }

    public function callback(): void
    {
        $data = request()->json()->all() ?? [];
        Log::channel(TransactionService::LOG_CHANNEL)->info(json_encode($data));
        try {
            TransactionService::processCallback($data);
        } catch (Exception $e) {
            Log::channel(TransactionService::LOG_CHANNEL)->error($e->getMessage());
            abort(HttpResponse::HTTP_BAD_REQUEST, 'Invalid JSON');
        }
    }
}
