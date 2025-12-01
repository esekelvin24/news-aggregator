<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Helpers\ApiResponse;
use App\Services\AuthService;
use App\DTO\Requests\LoginRequest;

use OpenApi\Annotations as OA;

/**
 * @OA\Post(
 *     path="/v1/login",
 *     tags={"Authentication"},
 *     summary="Login user and get access token",
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"email","password"},
 *             @OA\Property(property="email", type="string", example="admin@example.com"),
 *             @OA\Property(property="password", type="string", example="password")
 *         )
 *     ),
 *     @OA\Response(response=200, description="Successful login"),
 *     @OA\Response(response=401, description="Invalid credentials"),
 *     @OA\Response(response=422, description="Validation error")
 * )
 */
class AuthController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function login(LoginRequest $request)
    {
        $result = $this->authService->attemptLogin(
            $request->email,
            $request->password
        );

        if (!$result['success']) {
            return ApiResponse::error('Invalid credentials', null, 401);
        }

        return ApiResponse::success('Login successful', $result['data']);
    }
}
