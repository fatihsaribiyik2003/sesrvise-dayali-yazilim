<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    /**
     * Register a new user.
     */
    public function register(Request $request): JsonResponse
    {
        $correlationId = $request->header('X-Correlation-ID', uniqid('cid-'));

        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'phone'    => 'nullable|string|max:20',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = app(\App\Services\Accounts::class)->register($validated);

        $token = JWTAuth::fromUser($user);

        Log::info('User registered', [
            'correlation_id' => $correlationId,
            'user_id'        => $user->id,
            'email'          => $user->email,
        ]);

        return response()->json([
            'message' => 'Kayıt başarılı.',
            'data'    => [
                'user'  => $this->userResource($user),
                'token' => $token,
                'token_type' => 'bearer',
                'expires_in' => JWTAuth::factory()->getTTL() * 60,
            ],
        ], 201);
    }

    /**
     * Login and get JWT token.
     */
    public function login(Request $request): JsonResponse
    {
        $correlationId = $request->header('X-Correlation-ID', uniqid('cid-'));

        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        if (!$token = auth('api')->attempt($credentials)) {
            Log::warning('Failed login attempt', [
                'correlation_id' => $correlationId,
                'email'          => $credentials['email'],
            ]);

            return response()->json([
                'message' => 'E-posta veya şifre hatalı.',
                'errors'  => ['email' => ['Geçersiz kimlik bilgileri.']],
            ], 401);
        }

        $user = auth('api')->user();
        $user->update(['last_login_at'=>now()]);

        Log::info('User logged in', [
            'correlation_id' => $correlationId,
            'user_id'        => $user->id,
        ]);

        return response()->json([
            'message' => 'Giriş başarılı.',
            'data'    => [
                'user'  => $this->userResource($user),
                'token' => $token,
                'token_type' => 'bearer',
                'expires_in' => JWTAuth::factory()->getTTL() * 60,
            ],
        ]);
    }

    /**
     * Refresh JWT token.
     */
    public function refresh(): JsonResponse
    {
        try {
            $token = auth('api')->refresh();
            $user = auth('api')->setToken($token)->user();
            if(!$user || !User::whereKey($user->id)->exists())return response()->json(['message'=>'Account unavailable'],401);
        } catch (\PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException $exception) {
            return response()->json(['message' => 'Geçersiz veya süresi dolmuş token.'], 401);
        }

        return response()->json([
            'data' => [
                'user'  => $this->userResource($user),
                'token' => $token,
                'token_type' => 'bearer',
                'expires_in' => JWTAuth::factory()->getTTL() * 60,
            ],
        ]);
    }

    /**
     * Logout (invalidate token).
     */
    public function logout(): JsonResponse
    {
        auth('api')->logout();

        return response()->json([
            'message' => 'Çıkış yapıldı.',
        ]);
    }

    /**
     * Get authenticated user profile.
     */
    public function me(): JsonResponse
    {
        return response()->json([
            'data' => $this->userResource(auth('api')->user()),
        ]);
    }

    protected function userResource(User $user): array
    {
        return [
            'id'    => $user->id,
            'name'  => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'roles' => $user->getRoleNames(),
            'created_at' => $user->created_at?->toIso8601String(),
        ];
    }
}
