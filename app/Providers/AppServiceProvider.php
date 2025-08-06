<?php

namespace App\Providers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \Illuminate\Http\Response::macro('api', function (
            int $code = Response::HTTP_OK,
            string $status = 'success',
            string $message = '',
            mixed $data = null,
            array $errors = []
        ): JsonResponse {
            $response = [
                'status' => $status,
                'code' => $code,
                'message' => $message,
            ];

            if ($data !== null) {
                $response['data'] = $data;
            }

            if (!empty($errors)) {
                $response['errors'] = $errors;
            }

            return response()->json($response, $code);
        });
    }
}
