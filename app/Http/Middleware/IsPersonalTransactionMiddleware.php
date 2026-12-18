<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response as HttpResponse;
use Symfony\Component\HttpFoundation\Response;

class IsPersonalTransactionMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $transaction = $request->route('transaction');
        if ($transaction->order->user_id !== auth()->user()->id) {
            return response([
                'message' => 'Forbidden',
            ], HttpResponse::HTTP_FORBIDDEN);
        }
        return $next($request);
    }
}
