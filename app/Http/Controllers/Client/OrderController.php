<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Resources\Order\OrderWithCartResource;
use App\Models\Order;
use App\Services\OrderService;
use App\Services\TransactionService;
use Exception;
use Illuminate\Contracts\Routing\ResponseFactory as RoutingResponseFactory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response as HttpResponse;
use Inertia\Response;
use Inertia\ResponseFactory;

class OrderController extends Controller
{
    public function store(): RedirectResponse
    {
        $order = OrderService::store();
        return redirect()->route('client.orders.transactions.create', $order->id);
    }

    public function createTransaction(Order $order): ResponseFactory|Response
    {
        $order = OrderWithCartResource::make($order)->resolve();
        return inertia('Client/Order/CreateTransaction', compact('order'));
    }

    public function storeTransaction(Order $order): RoutingResponseFactory|HttpResponse
    {
        try {
            $payment = TransactionService::storePayment($order);
        } catch (Exception $exception) {
            abort($exception->getCode(), $exception->getMessage());
        }
        return response('', HttpResponse::HTTP_CONFLICT)->header(
            'X-Inertia-Location',
            $payment->url
        );
    }
}
