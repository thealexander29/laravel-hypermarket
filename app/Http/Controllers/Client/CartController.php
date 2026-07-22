<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Inertia\Response;
use Inertia\ResponseFactory;

class CartController extends Controller
{
    public function index(): ResponseFactory|Response
    {
        $carts = [];
        return inertia('Client/Cart/Index', compact('carts'));
    }
}
