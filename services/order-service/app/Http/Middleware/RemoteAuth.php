<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
class RemoteAuth
{
    public function handle(Request $request, Closure $next, string $role = '')
    {
        if (!$request->bearerToken()) return response()->json(['message'=>'Unauthenticated'],401);
        if ($user = $request->attributes->get('identity')) {
            if ($role && !$this->allows($user, $role)) return response()->json(['message'=>'Forbidden'],403);
            return $next($request);
        }
        try {
            $response = Http::acceptJson()->withToken($request->bearerToken())
                ->withHeaders(['X-Correlation-ID'=>$request->header('X-Correlation-ID'), 'X-Service-Key'=>config('services.internal.token')])
                ->timeout(5)->get(rtrim(config('services.user.url'),'/').'/api/internal/validate');
        } catch (\Illuminate\Http\Client\ConnectionException $exception) {
            return response()->json(['message'=>'Identity service unavailable'],503);
        }
        if ($response->status() === 401) return response()->json(['message'=>'Unauthenticated'],401);
        if (!$response->successful()) return response()->json(['message'=>'Identity service unavailable'],503);
        $user = $response->json('data');
        if ($role && !$this->allows($user, $role)) return response()->json(['message'=>'Forbidden'],403);
        $request->attributes->set('identity',$user);
        return $next($request);
    }
    private function allows(array $user, string $role): bool
    {
        $roles = $user['roles'] ?? [];
        if ($role === 'admin') return in_array('admin', $roles, true) || in_array('superAdmin', $roles, true);
        return in_array($role, $roles, true);
    }
}
