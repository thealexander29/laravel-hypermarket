<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;

class TransactionController extends Controller
{
    public function callback(): void
    {
        $source = file_get_contents('php://input');
        $requestBody = json_decode($source, true);
        Log::channel('custom')->info(json_encode($requestBody));
    }
}
