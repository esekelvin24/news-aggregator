<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use OpenApi\Annotations as OA;

class UserController extends Controller
{
   /**
     * @OA\Get(
     *     path="/v1/profile",
     *     tags={"User"},
     *     summary="Get authenticated user profile",
     *     security={{"sanctum":{}}},
     *     @OA\Response(response=200, description="Authenticated user profile"),
     *     @OA\Response(response=401, description="Unauthenticated")
     * )
     */

    public function profile(Request $request)
    {
        $user = $request->user();
        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'roles' => $user->getRoleNames(),
        ]);
    }

}
