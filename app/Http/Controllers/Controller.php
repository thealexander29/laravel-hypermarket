<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

abstract class Controller
{
    public const HTTP_STATUS_OK = 200;
    public const HTTP_STATUS_CREATED = 201;
    public const HTTP_STATUS_NO_CONTENT = 204;
    public const HTTP_STATUS_BAD_REQUEST = 400;
    public const HTTP_STATUS_UNAUTHORIZED = 401;
    public const HTTP_STATUS_FORBIDDEN = 403;
    public const HTTP_STATUS_NOT_FOUND = 404;
    public const HTTP_STATUS_METHOD_NOT_ALLOWED = 405;
    public const HTTP_STATUS_UNPROCESSABLE_ENTITY = 422;
    public const HTTP_STATUS_INTERNAL_SERVER_ERROR = 500;
    public const STATUS_SUCCESS_PHRASE = 'success';
    public const STATUS_ERROR_PHRASE = 'error';
    public const MESSAGE_PHRASES = [
        self::HTTP_STATUS_OK                    => 'OK',
        self::HTTP_STATUS_CREATED               => 'Created',
        self::HTTP_STATUS_NO_CONTENT            => 'No Content',
        self::HTTP_STATUS_BAD_REQUEST           => 'Bad request',
        self::HTTP_STATUS_UNAUTHORIZED          => 'Unauthorized',
        self::HTTP_STATUS_FORBIDDEN             => 'Forbidden',
        self::HTTP_STATUS_NOT_FOUND             => 'Not Found',
        self::HTTP_STATUS_METHOD_NOT_ALLOWED    => 'Method Not Allowed',
        self::HTTP_STATUS_UNPROCESSABLE_ENTITY  => 'Unprocessable Entity',
        self::HTTP_STATUS_INTERNAL_SERVER_ERROR => 'Internal Server Error',
    ];

    protected function sendSuccessResponse(
        int    $status  = self::HTTP_STATUS_OK,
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
        return self::MESSAGE_PHRASES[$status] ?? '';
    }
}
