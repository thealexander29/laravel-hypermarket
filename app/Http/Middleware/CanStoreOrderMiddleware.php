<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response as HttpResponse;
use Symfony\Component\HttpFoundation\Response;

class CanStoreOrderMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->user()->carts->isEmpty()) {
            return response([
                'message' => 'User cart is empty',
            ], HttpResponse::HTTP_BAD_REQUEST);
        }
        return $next($request);
    }
}
