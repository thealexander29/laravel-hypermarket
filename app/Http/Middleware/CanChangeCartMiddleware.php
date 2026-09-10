<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response as HttpResponse;
use Symfony\Component\HttpFoundation\Response;

class CanChangeCartMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->route('cart')->user_id !== auth()->user()->id) {
            return response([
                'message' => 'Forbidden',
            ], HttpResponse::HTTP_FORBIDDEN);
        }
        if ($request->route('cart')->order_id !== null) {
            return response([
                'message' => 'This cart has ordered',
            ], HttpResponse::HTTP_BAD_REQUEST);
        }
        return $next($request);
    }
}
