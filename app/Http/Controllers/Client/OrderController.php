<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Resources\Order\OrderWithCartResource;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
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
}
