<?php
namespace App\Services;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Exception\AMQPTimeoutException;
use PhpAmqpLib\Message\AMQPMessage;
use PhpAmqpLib\Wire\AMQPTable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class EventBroker
{
    public function connection(): AMQPStreamConnection
    {
        return new AMQPStreamConnection(config('messaging.host'),5672,config('messaging.user'),config('messaging.password'),config('messaging.vhost'),false,'AMQPLAIN',null,'en_US',3,65,null,false,30);
    }
    public function topology($channel,?string $owner=null): void
    {
        $channel->exchange_declare('ikutoys.events','topic',false,true,false);
        $channel->exchange_declare('ikutoys.dead','direct',false,true,false);
        foreach(['product'=>['order.created','payment.completed','payment.failed'],
            'order'=>['stock.reserved','stock.rejected','stock.confirmed','stock.released','stock.expiry_requested'],
            'notification'=>['order.completed']] as $name=>$types){
            if($name!==($owner??config('messaging.service')))continue;
            $queue='ikutoys.'.$name;
            $channel->queue_declare($queue,false,true,false,false,false,new AMQPTable(['x-dead-letter-exchange'=>'ikutoys.dead','x-dead-letter-routing-key'=>$name]));
            $channel->queue_declare($queue.'.dead',false,true,false,false);
            $channel->queue_bind($queue.'.dead','ikutoys.dead',$name);
            $channel->queue_declare($queue.'.retry',false,true,false,false,false,new AMQPTable([
                'x-message-ttl'=>10000,'x-dead-letter-exchange'=>'','x-dead-letter-routing-key'=>$queue]));
            foreach($types as $type)$channel->queue_bind($queue,'ikutoys.events',$type);
        }
    }
    public function publishOutbox(): void
    {
        $connection=$this->connection();$channel=$connection->channel();$this->topology($channel);$channel->confirm_select();
        $channel->set_nack_handler(function(){throw new \RuntimeException('Broker rejected event');});
        $returned=false;$channel->set_return_listener(function()use(&$returned){$returned=true;});
        $claim=(string)Str::uuid();
        try{
            $rows=DB::transaction(function()use($claim){
                $rows=DB::table('outbox_events')->whereNull('published_at')
                    ->where(fn($q)=>$q->whereNull('claimed_at')->orWhere('claimed_at','<',now()->subMinutes(2)))
                    ->orderBy('created_at')->orderBy('id')->limit(50)->lockForUpdate()->get();
                DB::table('outbox_events')->whereIn('id',$rows->pluck('id'))->update(['claim_id'=>$claim,'claimed_at'=>now()]);
                return $rows;
            },3);
            foreach($rows as $row){
                $returned=false;
                $channel->basic_publish(new AMQPMessage($row->payload,['delivery_mode'=>2,'content_type'=>'application/json','message_id'=>$row->id]),'ikutoys.events',$row->type,true);
                $channel->wait_for_pending_acks_returns(5);
                if($returned)throw new \RuntimeException('Event has no bound queue');
                DB::table('outbox_events')->where('id',$row->id)->where('claim_id',$claim)->update(['published_at'=>now(),'claim_id'=>null,'claimed_at'=>null]);
            }
        }finally{
            DB::table('outbox_events')->where('claim_id',$claim)->update(['claim_id'=>null,'claimed_at'=>null]);
            $channel->close();$connection->close();
        }
    }
    public function processMessage(AMQPMessage $message,$channel,string $service,callable $handler): void
    {
        try{
            $event=json_decode($message->getBody(),true,512,JSON_THROW_ON_ERROR);
            validator($event,['id'=>'required|uuid','type'=>'required|string','schema_version'=>'required|integer|in:1',
                'correlation_id'=>['required','string','regex:/^[A-Za-z0-9_-]{1,64}$/D'],'data.order_id'=>'required|uuid'])->validate();
            if($message->has('message_id') && $message->get('message_id')!==$event['id'])throw new \UnexpectedValueException('Message ID mismatch');
        }catch(\Throwable $e){
            Log::warning('Invalid event rejected',['exception'=>get_class($e)]);
            $message->reject(false);return;
        }
        Log::withContext(['correlation_id'=>$event['correlation_id'],'event_id'=>$event['id']]);
        try{
            $handler($event);$message->ack();
        }catch(\Illuminate\Validation\ValidationException $e){
            Log::warning('Event violates domain contract');$message->reject(false);
        }catch(\Throwable $e){
            $headers=$message->has('application_headers')?$message->get('application_headers')->getNativeData():[];
            $attempt=(int)($headers['retry_count']??0)+1;
            Log::warning('Event processing failed',['attempt'=>$attempt,'exception'=>get_class($e)]);
            $retry=new AMQPMessage($message->getBody(),['delivery_mode'=>2,'content_type'=>'application/json','message_id'=>$event['id'],
                'application_headers'=>new AMQPTable(['retry_count'=>$attempt])]);
            try{
                $returned=false;$channel->set_return_listener(function()use(&$returned){$returned=true;});
                $channel->basic_publish($retry,$attempt>=5?'ikutoys.dead':'',$attempt>=5?$service:'ikutoys.'.$service.'.retry',true);
                $channel->wait_for_pending_acks_returns(5);
                if($returned)throw new \RuntimeException('Retry queue unavailable');
                $message->ack();
            }catch(\Throwable $publishException){$message->nack(true);throw $publishException;}
        }finally{Log::withoutContext();}
    }
    public function consume(string $service,callable $handler): void
    {
        $connection=$this->connection();$channel=$connection->channel();$this->topology($channel,$service);$channel->basic_qos(0,1,false);$channel->confirm_select();
        $channel->set_nack_handler(function(){throw new \RuntimeException('Broker rejected retry');});
        $channel->basic_consume('ikutoys.'.$service,'',false,false,false,false,fn(AMQPMessage $message)=>$this->processMessage($message,$channel,$service,$handler));
        try{
            while($channel->is_consuming()){
                file_put_contents('/tmp/worker-ready',time());
                try{$channel->wait(null,false,15);}catch(AMQPTimeoutException $e){}
            }
        }finally{$channel->close();$connection->close();}
    }
}
