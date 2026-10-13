<?php
require __DIR__.'/../vendor/autoload.php';
$app=require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
if(!$app->environment('local') || getenv('SAGA_TEST_MODE')!=='1')throw new RuntimeException('Local test mode required');
$row=Illuminate\Support\Facades\DB::table('outbox_events')->where('type','order.completed')->where('correlation_id','like','smoke-%')->latest('created_at')->first();
if(!$row)throw new RuntimeException('Complete a smoke order first');
foreach(range(1,2) as $attempt){
    $response=Illuminate\Support\Facades\Http::timeout(15)->post(config('services.function.url'),json_decode($row->payload,true,512,JSON_THROW_ON_ERROR))->throw();
    if($response->json('duplicate')!==true)throw new RuntimeException('Expected durable duplicate receipt');
}
echo "PASS: actual Lambda invocation twice returned durable duplicate receipts\n";
