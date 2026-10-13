<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
class InternalService
{
    public function handle(Request $request, Closure $next)
    {
        $expected = (string) config('services.internal.token');
        if ($expected === '' || !hash_equals($expected, (string) $request->header('X-Service-Key'))) {
            return response()->json(['message' => 'Service authentication required'], 401);
        }
        return $next($request);
    }
}
