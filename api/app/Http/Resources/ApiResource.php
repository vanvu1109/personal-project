<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Response;

class ApiResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return parent::toArray($request);
    }

    public static function ok(mixed $data = null, string $message = '', $httpCode = Response::HTTP_OK){
        return response()->json([
            'status' => true,
            'data' => $data,
            'message' => $message,
            'code' => $httpCode,
            'timestamp' => now()->format('Y-m-d')
        ], $httpCode);
    }
    public static function error(mixed $error = null, string $message = '', $httpCode = Response::HTTP_INTERNAL_SERVER_ERROR){
        return response()->json([
            'status' => false,
            'error' => $error,
            'message' => $message,
            'code' => $httpCode,
            'timestamp' => now()->format('Y-m-d')
        ], $httpCode);
    }
    public static function messages(string $message = '', $httpCode = Response::HTTP_OK){
        return response()->json([
            'status' => true,
            'message' => $message,
            'code' => $httpCode | $httpCode = Response::HTTP_ACCEPTED | $httpCode = Response::HTTP_CREATED ,
            'timestamp' => now()->format('Y-m-d')
        ], $httpCode);
    }
}
