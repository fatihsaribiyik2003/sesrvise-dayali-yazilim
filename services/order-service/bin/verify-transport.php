<?php
// Local transport tests only. No public API can inject payment or broker events.
require __DIR__.'/../vendor/autoload.php';
$app=require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
if(!$app->environment('local') || getenv('SAGA_TEST_MODE')!=='1')throw new RuntimeException('Local test mode required');
$broker=app(App\Services\EventBroker::class);$connection=$broker->connection();$channel=$connection->channel();
$channel->confirm_select();
$kind=$argv[1]??'';
if($kind==='duplicate'){
    $order=App\Models\Order::findOrFail($argv[2]??'');
    if(!str_starts_with($order->correlation_id,'smoke-'))throw new RuntimeException('Smoke orders only');
    $payload=Illuminate\Support\Facades\DB::table('outbox_events')->where('type','order.created')->where('correlation_id',$order->correlation_id)->get()
        ->first(fn($row)=>json_decode($row->payload,true)['data']['order_id']===$order->id);
    if(!$payload)throw new RuntimeException('Original event missing');
    $body=$payload->payload;$type='order.created';$id=$payload->id;
}elseif($kind==='transient'){
    $id=(string)Illuminate\Support\Str::uuid();$type='payment.failed';
    $body=json_encode(['id'=>$id,'type'=>$type,'schema_version'=>1,'correlation_id'=>'smoke-transport',
        'data'=>['order_id'=>(string)Illuminate\Support\Str::uuid()]],JSON_THROW_ON_ERROR);
}elseif($kind==='malformed'){$id=null;$type='order.created';$body='{malformed';}
else throw new RuntimeException('Unknown test');
$properties=['delivery_mode'=>2,'content_type'=>'application/json'];if($id)$properties['message_id']=$id;
$channel->basic_publish(new PhpAmqpLib\Message\AMQPMessage($body,$properties),'ikutoys.events',$type,true);
$channel->wait_for_pending_acks_returns(5);$channel->close();$connection->close();
echo "Local transport event queued: $kind\n";
