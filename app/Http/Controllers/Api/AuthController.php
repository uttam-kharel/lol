<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\TokenRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use OpenApi\Attributes as OA;

class AuthController extends Controller
{
    #[OA\Post(
        path: '/api/auth/token',
        summary: 'Issue API token',
        description: 'Authenticate with username/password and receive a Sanctum token for subsequent API requests.',
        tags: ['Authentication'],
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(properties: [
            new OA\Property(property: 'username', type: 'string', example: 'admin'),
            new OA\Property(property: 'password', type: 'string', example: 'password'),
            new OA\Property(property: 'device_name', type: 'string', example: 'HIS-Integration'),
        ])
    )]
    #[OA\Response(response: 200, description: 'Token issued successfully', content: new OA\JsonContent(properties: [
        new OA\Property(property: 'token', type: 'string', example: '1|abc123def456...'),
        new OA\Property(property: 'user', properties: [
            new OA\Property(property: 'id', type: 'integer', example: 1),
            new OA\Property(property: 'name', type: 'string', example: 'Admin User'),
            new OA\Property(property: 'username', type: 'string', example: 'admin'),
            new OA\Property(property: 'email', type: 'string', example: 'admin@example.com'),
            new OA\Property(property: 'roles', type: 'array', items: new OA\Items(type: 'string'), example: ['admin']),
        ], type: 'object'),
    ]))]
    #[OA\Response(response: 401, description: 'Invalid credentials')]
    #[OA\Response(response: 403, description: 'Account deactivated')]
    public function token(TokenRequest $request): JsonResponse
    {
        $user = User::where('username', $request->username)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid credentials.'], 401);
        }

        if (! $user->is_active) {
            return response()->json(['message' => 'Account is deactivated.'], 403);
        }

        $token = $user->createToken($request->device_name)->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'username' => $user->username,
                'email' => $user->email,
                'roles' => $user->getRoleNames(),
            ],
        ]);
    }

    #[OA\Post(
        path: '/api/auth/revoke',
        summary: 'Revoke API token',
        description: 'Revoke the current API token. This endpoint requires a valid Bearer token.',
        tags: ['Authentication'],
        security: [['sanctum' => []]],
    )]
    #[OA\Response(response: 200, description: 'Token revoked', content: new OA\JsonContent(properties: [
        new OA\Property(property: 'message', type: 'string', example: 'Token revoked successfully.'),
    ]))]
    public function revoke(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Token revoked successfully.']);
    }
}
