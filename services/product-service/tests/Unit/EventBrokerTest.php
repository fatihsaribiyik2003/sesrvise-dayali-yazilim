<?php
namespace Tests\Unit;
use App\Services\EventBroker;
use PhpAmqpLib\Message\AMQPMessage;
use Illuminate\Support\Str;
use Tests\TestCase;
class BrokerMessage extends AMQPMessage
{
    public string $outcome='';
    public function ack($multiple=false){$this->outcome='ack';}
    public function reject($requeue=true){$this->outcome=$requeue?'requeue':'reject';}
    public function nack($requeue=false,$multiple=false){$this->outcome='requeue';}
}
class EventBrokerTest extends TestCase
{
    public function test_malformed_message_without_id_is_dead_lettered(): void
    {
        $message=new BrokerMessage('{invalid-json}');
        (new EventBroker())->processMessage($message,new \stdClass(),'product',fn()=>null);
        $this->assertEquals('reject',$message->outcome);
    }
    public function test_valid_body_without_amqp_metadata_uses_event_id(): void
    {
        $event=['id'=>(string)Str::uuid(),'type'=>'order.created','schema_version'=>1,'correlation_id'=>'test','data'=>['order_id'=>(string)Str::uuid()]];
        $message=new BrokerMessage(json_encode($event));$handled=false;
        (new EventBroker())->processMessage($message,new \stdClass(),'product',function($received)use(&$handled,$event){$handled=$received['id']===$event['id'];});
        $this->assertTrue($handled);$this->assertEquals('ack',$message->outcome);
    }
    public function test_retry_publish_failure_keeps_original_message(): void
    {
        $event=['id'=>(string)Str::uuid(),'type'=>'order.created','schema_version'=>1,'correlation_id'=>'test','data'=>['order_id'=>(string)Str::uuid()]];
        $message=new BrokerMessage(json_encode($event));
        $channel=new class { public function set_return_listener($handler){} public function basic_publish(...$args){throw new \RuntimeException('Broker unavailable');} };
        try{(new EventBroker())->processMessage($message,$channel,'product',fn()=>throw new \RuntimeException('Temporary'));$this->fail('Exception expected');}
        catch(\RuntimeException $e){$this->assertEquals('requeue',$message->outcome);}
    }
}
