<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Response;
use Symfony\Component\HttpFoundation\Response as Http;
use Illuminate\Http\JsonResponse;

class MacroServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        Response::macro('api', function (
            int $code = Http::HTTP_OK,
            string $status = 'success',
            string $message = 'OK',
            mixed $data = [],
            ?array $pagination = null,
            ?array $meta = [],
            ?array $errors = []
        ): JsonResponse {
            return response()->json([
                'code' => $code,
                'status' => $status,
                'message' => $message,
                'data' => $data,
                'pagination' => $pagination,
                'meta' => $meta,
                'errors' => $errors,
            ], $code);
        });
    }
} 