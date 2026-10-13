<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\Cart\StoreRequest;
use App\Http\Requests\Client\Cart\UpdateRequest;
use App\Mappers\Client\CartMapper;
use App\Models\Cart;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response as HttpResponse;
use Inertia\Response;
use Inertia\ResponseFactory;

class CartController extends Controller
{
    public function index(): ResponseFactory|Response
    {
        CartService::syncQuantity();
        return inertia('Client/Cart/Index', CartMapper::index());
    }

    public function store(StoreRequest $request): JsonResponse
    {
        $data = $request->validated();
        $cart = CartService::store($data);
        return $cart
            ? $this->sendSuccessResponse(data: CartMapper::store($cart))
            : $this->sendErrorResponse(HttpResponse::HTTP_BAD_REQUEST);
    }

    public function update(Cart $cart, UpdateRequest $request): JsonResponse
    {
        $data = $request->validated();
        $cart = CartService::update($cart, $data);
        return $cart
            ? $this->sendSuccessResponse(data: CartMapper::update($cart))
            : $this->sendErrorResponse(HttpResponse::HTTP_BAD_REQUEST);
    }

    public function destroy(Cart $cart): JsonResponse
    {
        $result = CartService::delete($cart);
        return $result
            ? $this->sendSuccessResponse(data: CartMapper::destroy())
            : $this->sendErrorResponse(HttpResponse::HTTP_BAD_REQUEST);
    }
}
