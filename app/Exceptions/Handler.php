<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;
use Illuminate\Validation\ValidationException;
use App\Helpers\ApiResponse;

class Handler extends ExceptionHandler
{
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    public function render($request, Throwable $exception)
    {
        // If the request expects JSON (API request)
        if ($request->expectsJson()) {

            // Validation errors
            if ($exception instanceof ValidationException) {
                return ApiResponse::error(
                    'Validation failed',
                    $exception->errors(),
                    422
                );
            }

            // Unauthorized / authentication errors
            if ($exception instanceof \Illuminate\Auth\AuthenticationException) {
                return ApiResponse::error(
                    'Unauthenticated',
                    null,
                    401
                );
            }

            // Optional: handle 404
            if ($exception instanceof \Symfony\Component\HttpKernel\Exception\NotFoundHttpException) {
                return ApiResponse::error(
                    'Resource not found',
                    null,
                    404
                );
            }

            // Add other custom exceptions here
        }

        // Fallback to Laravel default HTML response
        return parent::render($request, $exception);
    }
}
