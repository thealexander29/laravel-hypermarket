<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response as HttpResponse;
use Illuminate\Http\JsonResponse;

abstract class Controller
{
    private const string STATUS_SUCCESS_PHRASE = 'success';
    private const string STATUS_ERROR_PHRASE = 'error';

    protected function sendSuccessResponse(
        int    $status  = HttpResponse::HTTP_OK,
        string $message = '',
        array  $data    = []
    ): JsonResponse {
        return response()->json([
            'response_code' => $status,
            'status'        => self::STATUS_SUCCESS_PHRASE,
            'message'       => $this->getMessagePhrase($status, $message),
            'data'          => $data,
        ], $status);
    }

    protected function sendErrorResponse(
        int    $status,
        string $message    = '',
        string $errorField = '',
        array  $errors     = [],
        array  $data       = []
    ): JsonResponse {
        if (empty($errors) && empty($errorField) === false) {
            $errors = [
                $errorField => [$this->getMessagePhrase($status, $message)],
            ];
        }
        return response()->json([
            'response_code' => $status,
            'status'        => self::STATUS_ERROR_PHRASE,
            'message'       => $this->getMessagePhrase($status, $message),
            'errors'        => $errors,
            'data'          => $data,
        ], $status);
    }

    protected function getMessagePhrase(int $status, ?string $message): string
    {
        if ($message) {
            return $message;
        }
        return HttpResponse::$statusTexts[$status] ?? '';
    }
}
