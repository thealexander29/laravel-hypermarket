<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\Delivery\DeliverySendException;
use App\Exceptions\Delivery\DeliverySetReadyException;
use App\Http\Controllers\Controller;
use App\Mappers\Admin\DeliveryMapper;
use App\Models\Delivery;
use App\Services\DeliveryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response as HttpResponse;

class DeliveryController extends Controller
{
    public function send(Delivery $delivery): JsonResponse
    {
        try {
            DeliveryService::send($delivery);
        } catch (DeliverySendException $exception) {
            return $this->sendErrorResponse(
                HttpResponse::HTTP_BAD_REQUEST,
                errors: DeliveryMapper::errorSend($exception),
                data: DeliveryMapper::send($delivery->fresh())
            );
        }
        return $this->sendSuccessResponse(data: DeliveryMapper::send($delivery->fresh()));
    }

    public function setReady(Delivery $delivery): JsonResponse
    {
        try {
            DeliveryService::setReady($delivery);
        } catch (DeliverySetReadyException $exception) {
            return $this->sendErrorResponse(
                HttpResponse::HTTP_BAD_REQUEST,
                errors: DeliveryMapper::errorSetReady($exception),
                data: DeliveryMapper::setReady($delivery->fresh())
            );
        }
        return $this->sendSuccessResponse(data: DeliveryMapper::send($delivery->fresh()));
    }
}
