<?php
namespace App\Http\Controllers\Api\V2;
use App\Http\Controllers\Api\V1\AuthController as V1AuthController;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** V2 changes the response representation; account business rules remain in V1/Accounts. */
class AuthController extends V1AuthController
{
    public function register(Request $request): JsonResponse { return $this->version(parent::register($request)); }
    public function login(Request $request): JsonResponse { return $this->version(parent::login($request)); }
    public function me(): JsonResponse { return $this->version(parent::me()); }
    public function refresh(): JsonResponse { return $this->version(parent::refresh()); }
    public function logout(): JsonResponse { return $this->version(parent::logout()); }
    protected function userResource(User $user): array
    {
        return parent::userResource($user)+[
            'permissions'=>$user->getAllPermissions()->pluck('name'),
            'last_login_at'=>$user->last_login_at,
            'updated_at'=>$user->updated_at?->toIso8601String(),
        ];
    }
    private function version(JsonResponse $response): JsonResponse
    {
        $response->setData(['api_version'=>'v2']+$response->getData(true));return $response;
    }
}
