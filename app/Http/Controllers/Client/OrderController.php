<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Mappers\Client\OrderMapper;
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
    public function index(): ResponseFactory|Response
    {
        return inertia('Client/Order/Index', OrderMapper::index());
    }

    public function store(): RedirectResponse
    {
        $order = OrderService::store();
        return redirect()->route('client.orders.show', $order->id);
    }

    public function show(Order $order): ResponseFactory|Response
    {
        return inertia('Client/Order/Show', OrderMapper::show($order));
    }

    public function indexTransaction(Order $order): RedirectResponse
    {
        return redirect()->route('client.orders.show', $order->id);
    }

    public function storeTransaction(Order $order): RoutingResponseFactory|HttpResponse|ResponseFactory|Response
    {
        try {
            $payment = TransactionService::storePayment($order);
        } catch (Exception $exception) {
            return inertia('Client/Error/Index', OrderMapper::errorStoreTransaction($order, [
                'Не удалось оплатить заказ. Попробуйте позже.',
            ]));
        }
        return response('', HttpResponse::HTTP_CONFLICT)->header(
            'X-Inertia-Location',
            $payment->confirmation_url
        );
    }
}
