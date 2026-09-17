<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mappers\Admin\OrderMapper;
use App\Models\Order;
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
}
