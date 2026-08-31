<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Services\TransactionService;
use Exception;
use Illuminate\Support\Facades\Log;

class TransactionController extends Controller
{
    public function callback(): void
    {
        $source = file_get_contents('php://input');
        $requestBody = json_decode($source, true);
        Log::channel('custom')->info(json_encode($requestBody));
        try {
            TransactionService::processCallback($requestBody);
        } catch (Exception $e) {
            Log::channel('custom')->error($e->getMessage());
        }
    }
}
