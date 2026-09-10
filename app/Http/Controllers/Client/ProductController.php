<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Mappers\Client\ProductMapper;
use App\Models\Product;
use Inertia\Response;
use Inertia\ResponseFactory;

class ProductController extends Controller
{
    public function show(Product $product): ResponseFactory|Response
    {
        return inertia('Client/Product/Show', ProductMapper::show($product));
    }
}
