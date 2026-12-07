<?php

namespace App\Traits;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Response;

trait ApiResponse
{
    //

    public function success(mixed $data, int $statusCode, string $message = ''): JsonResponse
    {
        $response = [ 
            'status' => $statusCode,
            'content' => $data,
        ];

        if($message) {
            $response['message'] = $message;
        }

        return Response::json($response, $statusCode);
    }

    public function error_server(string $message, int $statusCode = Response::HTTP_INTERNAL_SERVER_ERROR): JsonResponse
    {
        $response = [
            'status' => $statusCode,
            'message' => $message,
        ];

        if($statusCode === Response::HTTP_INTERNAL_SERVER_ERROR) {
            $response['message'] = $message;
        }

        return Response::json($response, $statusCode);
    }

    public function errors(string $message, int $statusCode): JsonResponse
    {
        $response = [
            'status' => $statusCode,
            'message' => $message,
        ];

        if($statusCode) {
            $response['message'] = $message;
        }

        return Response::json($response, $statusCode);
    }


    /**
     * Response methods for API responses (>= 200, >= 400, 500)
     */

    protected function error_response(string $message, int $statusCode)
    {
        return $this->error_client($message, $statusCode);
    }

    protected function successResponse(mixed $data, int $statusCode, string $message = '')
    {
        return $this->success($data, $statusCode, $message);
    }

    protected function error_internal_response(string $message, int $statusCode = Response::HTTP_INTERNAL_SERVER_ERROR)
    {
        return $this->error_server($message, $statusCode);
    }
}