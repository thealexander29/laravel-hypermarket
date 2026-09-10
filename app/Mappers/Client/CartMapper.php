<?php

namespace App\Mappers\Client;

use App\Http\Resources\Cart\CartWithProductResource;

class CartMapper
{
    public static function index(): array
    {
        return [
            'carts' => CartWithProductResource::collection(auth()->user()->carts)->resolve(),
        ];
    }
}
