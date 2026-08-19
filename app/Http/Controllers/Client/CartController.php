<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\Cart\StoreRequest;
use App\Http\Requests\Client\Cart\UpdateRequest;
use App\Http\Resources\Cart\CartWithProductResource;
use App\Http\Resources\User\UserResource;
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
        $carts = CartWithProductResource::collection(auth()->user()->carts)->resolve();
        return inertia('Client/Cart/Index', compact('carts'));
    }

    public function store(StoreRequest $request): JsonResponse
    {
        $data = $request->validated();
        $cart = CartService::store($data);
        return $cart
            ? $this->sendSuccessResponse(data: $this->makeSuccessResponse($cart))
            : $this->sendErrorResponse(HttpResponse::HTTP_BAD_REQUEST);
    }

    public function update(Cart $cart, UpdateRequest $request): JsonResponse
    {
        $data = $request->validated();
        $cart = CartService::update($cart, $data);
        return $cart
            ? $this->sendSuccessResponse(data: $this->makeSuccessResponse($cart))
            : $this->sendErrorResponse(HttpResponse::HTTP_BAD_REQUEST);
    }

    public function destroy(Cart $cart): JsonResponse
    {
        $result = CartService::delete($cart);
        return $result
            ? $this->sendSuccessResponse(data: $this->makeSuccessResponse())
            : $this->sendErrorResponse(HttpResponse::HTTP_BAD_REQUEST);
    }

    private function makeSuccessResponse(?Cart $cart = null): array
    {
        return [
            'cart' => $cart ? CartWithProductResource::make($cart)->resolve() : null,
            'user' => UserResource::make(auth()->user()->refresh())->resolve(),
        ];
    }
}
