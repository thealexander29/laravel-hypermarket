<?php

namespace App\Http\Controllers\Client;

use App\Exceptions\Order\OrderStoreException;
use App\Exceptions\Order\OrderStoreTransactionException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Client\Order\CalculateRequest;
use App\Http\Requests\Client\Order\StoreRequest;
use App\Mappers\Client\OrderMapper;
use App\Models\Order;
use App\Models\Transaction;
use App\Services\OrderService;
use App\Services\TransactionService;
use Illuminate\Contracts\Routing\ResponseFactory as RoutingResponseFactory;
use Illuminate\Http\JsonResponse;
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

    public function create(): ResponseFactory|Response
    {
        return inertia('Client/Order/Create', OrderMapper::create());
    }

    public function calculate(CalculateRequest $request): JsonResponse
    {
        $data = $request->validated();
        $orderDraft = OrderService::calculate($data);
        return $this->sendSuccessResponse(data: OrderMapper::calculate($orderDraft));
    }

    public function store(StoreRequest $request): JsonResponse
    {
        $data = $request->validated();
        try {
            $order = OrderService::store($data);
        } catch (OrderStoreException $exception) {
            return $this->sendErrorResponse(
                HttpResponse::HTTP_BAD_REQUEST,
                errors: OrderMapper::errorStore($exception),
                data: OrderMapper::create()
            );
        }
        return $this->sendSuccessResponse(data: OrderMapper::store($order));
    }

    public function show(Order $order): ResponseFactory|Response
    {
        return inertia('Client/Order/Show', OrderMapper::show($order));
    }

    public function indexTransaction(Order $order): RedirectResponse
    {
        return redirect()->route('client.orders.show', $order->id);
    }

    public function updateTransaction(
        Order $order,
        Transaction $transaction
    ): RoutingResponseFactory|HttpResponse|ResponseFactory|Response {
        try {
            $payment = TransactionService::storePayment($transaction);
        } catch (OrderStoreTransactionException $exception) {
            return inertia('Client/Error/Index', OrderMapper::errorStoreTransaction($order, $exception));
        }
        return response('', HttpResponse::HTTP_CONFLICT)->header(
            'X-Inertia-Location',
            $payment->confirmation_url
        );
    }
}
