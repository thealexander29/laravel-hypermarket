<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;

class OrderController extends Controller
{
    public function store(): JsonResponse
    {
        $order = OrderService::store();
        return $order
            ? $this->sendSuccessResponse()
            : $this->sendErrorResponse(self::HTTP_STATUS_BAD_REQUEST);
    }
}
