<?php

namespace App\Traits;

trait ApiResponseTrait
{
    protected function successResponse(mixed $data = null, string $message = "Success", int $status = 200){
        $payload = [
            'success' => true,
            'message' => $message
        ];
        if ($data !== null){
            $payload['data'] = $data;
        }
        return response()->json($payload, $status);
    }

    protected function errorResponse(string $message = 'Error', int $status = 400, mixed $error = null){
        $payload = [
            'success' => false,
            'message' => $message
        ];
        if ($error !== null){
            $payload['data'] = $error;
        }
        return response()->json($payload, $status);
    }

    protected function notFoundResponse(string $message = 'Resource not found.'){
        return $this->errorResponse($message,404);
    }
}
