<?php

namespace App\Mappers\Client;

use App\Http\Resources\Cart\CartWithProductResource;
use App\Http\Resources\User\UserWithCartResource;
use App\Models\Cart;

class CartMapper
{
    public static function index(): array
    {
        return [
            'carts' => CartWithProductResource::collection(auth()->user()->carts)->resolve(),
            'user'  => UserWithCartResource::make(auth()->user()->refresh())->resolve(),
        ];
    }
    public static function store(Cart $cart): array
    {
        return [
            'cart' => CartWithProductResource::make($cart)->resolve(),
            'user' => UserWithCartResource::make(auth()->user()->refresh())->resolve(),
        ];
    }

    public static function update(Cart $cart): array
    {
        return [
            'cart' => CartWithProductResource::make($cart)->resolve(),
            'user' => UserWithCartResource::make(auth()->user()->refresh())->resolve(),
        ];
    }

    public static function destroy(): array
    {
        return [
            'user' => UserWithCartResource::make(auth()->user()->refresh())->resolve(),
        ];
    }
}
