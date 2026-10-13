<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CorrelationId
{
    public function handle(Request $request, Closure $next)
    {
        if($request->is('api/*'))$request->headers->set('Accept','application/json');
        $id = $request->header('X-Correlation-ID', '');
        if (!preg_match('/^[A-Za-z0-9_-]{1,64}$/D', $id)) {
            $id = (string) Str::uuid();
        }
        $request->headers->set('X-Correlation-ID', $id);
        Log::withContext(['correlation_id' => $id]);
        $response=$next($request);
        $response->headers->set('X-Correlation-ID',$id);
        return $response;
    }
}
