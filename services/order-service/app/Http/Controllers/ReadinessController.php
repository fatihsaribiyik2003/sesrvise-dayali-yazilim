<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
class ReadinessController extends Controller
{
    public function __invoke()
    {
        try {
            DB::select('SELECT 1');
            if(!Schema::hasTable('migrations'))throw new \RuntimeException('Schema not initialized');
            if(in_array(config('app.name'),['IkuToys product','IkuToys order'],true) && !Schema::hasColumn('outbox_events','claim_id'))throw new \RuntimeException('Pending migration');
            Cache::put('readiness','ready',30);
            if(Cache::get('readiness')!=='ready')throw new \RuntimeException('Cache unavailable');
            return response()->json(['status'=>'ready']);
        } catch (\Throwable $exception) {
            \Illuminate\Support\Facades\Log::warning('Readiness check failed',['exception'=>get_class($exception)]);
            return response()->json(['status'=>'not_ready'],503);
        }
    }
}
