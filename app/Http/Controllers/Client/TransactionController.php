<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Services\TransactionService;
use Exception;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Support\Facades\Log;

class TransactionController extends Controller
{
    public function callback(): void
    {
        $data = request()->json()->all() ?? [];
        Log::channel(TransactionService::LOG_CHANNEL)->info(json_encode($data));
        try {
            TransactionService::processCallback($data);
        } catch (Exception $e) {
            Log::channel(TransactionService::LOG_CHANNEL)->error($e->getMessage());
            abort(HttpResponse::HTTP_BAD_REQUEST, 'Invalid JSON');
        }
    }
}
