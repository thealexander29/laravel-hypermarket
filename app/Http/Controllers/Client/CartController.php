<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\Cart\StoreRequest;
use App\Http\Requests\Client\Cart\UpdateRequest;
use App\Http\Resources\Cart\CartResource;
use App\Http\Resources\Cart\CartWithProductResource;
use App\Models\Cart;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Inertia\Response;
use Inertia\ResponseFactory;

class CartController extends Controller
{
    public function index(): ResponseFactory|Response
    {
        $carts = CartWithProductResource::collection(auth()->user()->carts)->resolve();
        return inertia('Client/Cart/Index', compact('carts'));
    }

    public function store(StoreRequest $request): JsonResponse
    {
        $data = $request->validated();
        $cart = CartService::store($data);
        return $cart
            ? $this->sendSuccessResponse(data: CartWithProductResource::make($cart)->resolve())
            : $this->sendErrorResponse(self::HTTP_STATUS_BAD_REQUEST);
    }

    public function update(Cart $cart, UpdateRequest $request): JsonResponse
    {
        $data = $request->validated();
        $cart = CartService::update($cart, $data);
        return $cart
            ? $this->sendSuccessResponse(data: CartWithProductResource::make($cart)->resolve())
            : $this->sendErrorResponse(self::HTTP_STATUS_BAD_REQUEST);
    }

    public function destroy(Cart $cart): JsonResponse
    {
        $result = CartService::delete($cart);
        return $result
            ? $this->sendSuccessResponse()
            : $this->sendErrorResponse(self::HTTP_STATUS_BAD_REQUEST);
    }
}
