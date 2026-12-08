<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    /**
     * List all users (admin only).
     */
    public function index(Request $request): JsonResponse
    {
        $correlationId = $request->header('X-Correlation-ID', uniqid('cid-'));
        $request->validate(['per_page' => 'sometimes|integer|min:1|max:100', 'search' => 'sometimes|nullable|string|max:255']);
        $perPage = (int) $request->input('per_page', 15);

        $users = User::with('roles')
            ->when($request->input('search'), function ($q, $search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            })
            ->orderBy('id', 'desc')
            ->paginate($perPage);

        Log::info('Users listed', ['correlation_id' => $correlationId, 'count' => $users->total()]);

        return response()->json([
            'data' => $users->items(),
            'meta' => [
                'current_page' => $users->currentPage(),
                'per_page'     => $users->perPage(),
                'total'        => $users->total(),
                'last_page'    => $users->lastPage(),
            ],
        ]);
    }

    /**
     * Show a single user.
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $authUser = auth('api')->user();

        // Users can only see their own profile unless admin
        if ($authUser->id !== $id && !$authUser->hasAnyRole(['admin', 'superAdmin'])) {
            return response()->json(['message' => 'Yetkisiz erişim.'], 403);
        }

        $user = User::with('roles')->findOrFail($id);

        return response()->json([
            'data' => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'roles' => $user->getRoleNames(),
                'created_at' => $user->created_at?->toIso8601String(),
            ],
        ]);
    }

    /**
     * Update a user.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $authUser = auth('api')->user();

        if ($authUser->id !== $id && !$authUser->hasAnyRole(['admin', 'superAdmin'])) {
            return response()->json(['message' => 'Yetkisiz erişim.'], 403);
        }

        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name'  => 'sometimes|string|max:255',
            'phone' => 'sometimes|nullable|string|max:20',
            'email' => 'sometimes|email|unique:users,email,' . $user->id,
            'password'=>'sometimes|string|min:8|confirmed',
        ]);

        $user->update($validated);

        return response()->json([
            'message' => 'Kullanıcı güncellendi.',
            'data'    => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'roles' => $user->getRoleNames(),
            ],
        ]);
    }

    /**
     * Internal endpoint: Validate JWT and return user info.
     * Used by other services to verify tokens.
     */
    public function updateRole(Request $request, int $id,\App\Services\UserAdministration $administration): JsonResponse
    {
        $validated = $request->validate(['role' => 'required|in:admin,superAdmin,customer']);
        $user = $administration->changeRole($id,$validated['role'],auth('api')->user());
        return response()->json(['data' => ['id' => $user->id, 'roles' => $user->getRoleNames()]]);
    }
    public function store(Request $request): JsonResponse
    {
        $data=$request->validate(['name'=>'required|string|max:255','email'=>'required|email|max:255|unique:users,email',
            'password'=>'required|string|min:8|confirmed','phone'=>'nullable|string|max:20','role'=>'required|in:admin,superAdmin,customer']);
        $user=\Illuminate\Support\Facades\DB::transaction(function()use($data){
            $user=User::create(collect($data)->except(['role','password_confirmation'])->all());$user->assignRole($data['role']);return $user;
        });
        return response()->json(['data'=>['id'=>$user->id,'name'=>$user->name,'email'=>$user->email,'roles'=>$user->getRoleNames()]],201);
    }
    public function destroy(int $id,\App\Services\UserAdministration $administration): \Illuminate\Http\Response
    {
        $administration->disable($id,auth('api')->user());return response()->noContent();
    }

    public function validateToken(Request $request): JsonResponse
    {
        $user = auth('api')->user();

        if (!$user) {
            return response()->json(['valid' => false], 401);
        }

        return response()->json([
            'valid' => true,
            'data'  => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
                'roles' => $user->getRoleNames(),
            ],
        ]);
    }
}
