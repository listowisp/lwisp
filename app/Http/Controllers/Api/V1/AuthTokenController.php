<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use OpenApi\Annotations as OA;
use App\Services\ApiAbilityMapper;

/**
 * @OA\Info(
 *     version="1.0.0",
 *     title="LISTOWISP API v1",
 *     description="Core API endpoints for LISTOWISP"
 * )
 *
 * @OA\Tag(
 *     name="Auth",
 *     description="Authentication and tokens"
 * )
 *
 * @OA\SecurityScheme(
 *     securityScheme="sanctum",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT"
 * )
 */

class AuthTokenController extends Controller
{
    
    /**
     * @OA\Post(
     *     path="/api/v1/auth/token",
     *     tags={"Auth"},
     *     summary="Issue an API token",
     *     description="Issues a Sanctum personal access token using email/password credentials.",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"email","password","device_name"},
     *             @OA\Property(property="email", type="string", format="email", example="admin@listowisp.pro"),
     *             @OA\Property(property="password", type="string", format="password", example="ListoWispAdmin!123"),
     *             @OA\Property(property="device_name", type="string", example="devbox")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Token issued",
     *         @OA\JsonContent(
     *             @OA\Property(property="token", type="string", example="1|abcd..."),
     *             @OA\Property(property="token_type", type="string", example="Bearer"),
     *             @OA\Property(property="expires_in", type="integer", nullable=true, example=null)
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error"
     *     )
     * )
     */

public function issueToken(Request $request)
{
    $data = $request->validate([
        'email'       => ['required', 'email'],
        'password'    => ['required', 'string'],
        'device_name' => ['required', 'string', 'max:100'],
    ]);

    // Only email + password should be used as credentials
    $credentials = [
        'email'    => $data['email'],
        'password' => $data['password'],
    ];

    if (! Auth::attempt($credentials)) {
        ActivityLogger::log('api.auth.failed', null, [
            'email' => $data['email'],
        ], $request, 401);

        throw ValidationException::withMessages([
            'email' => ['The provided credentials are incorrect.'],
        ]);
    }

    /** @var \App\Models\User $user */
    $user = Auth::user();

    // 🔐 Build abilities from user's Spatie permissions
    $abilities = ApiAbilityMapper::abilitiesForUser($user);

    $token = $user->createToken($data['device_name'], $abilities);

    ActivityLogger::log('api.auth.token_issued', $user, [
        'device_name' => $data['device_name'],
        'abilities'   => $abilities,
    ], $request, 201);

    return response()->json([
        'token'      => $token->plainTextToken,
        'token_type' => 'Bearer',
        'expires_in' => null,
        'abilities'  => $abilities,
    ], 201);
}

}

