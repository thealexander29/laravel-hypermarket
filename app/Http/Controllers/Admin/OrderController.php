<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\Order\OrderStoreDeliveryException;
use App\Http\Controllers\Controller;
use App\Mappers\Admin\OrderMapper;
use App\Models\Delivery;
use App\Models\Order;
use App\Services\DeliveryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response as HttpResponse;
use Inertia\Response;
use Inertia\ResponseFactory;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): Response|ResponseFactory
    {
        return inertia('Admin/Order/Index', OrderMapper::index());
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order): Response|ResponseFactory
    {
        return inertia('Admin/Order/Show', OrderMapper::show($order));
    }

    public function updateDelivery(
        Order $order,
        Delivery $delivery
    ): JsonResponse {
        try {
            DeliveryService::storeShipment($order, $delivery);
        } catch (OrderStoreDeliveryException $exception) {
            return $this->sendErrorResponse(
                HttpResponse::HTTP_BAD_REQUEST,
                errors: OrderMapper::errorUpdateDelivery($exception),
                data: OrderMapper::updateDelivery($order->fresh())
            );
        }
        return $this->sendSuccessResponse(data: OrderMapper::updateDelivery($order->fresh()));
    }
}
