<?php
namespace App\Console\Commands;
use App\Services\EventBroker;
use App\Services\OrderSaga;
use Illuminate\Console\Command;
class ConsumeEvents extends Command
{
    protected $signature='events:consume';
    protected $description='Consume stock saga events with retries and dead letters';
    public function handle(EventBroker $broker,OrderSaga $saga): int
    {
        $broker->consume('order',fn(array $event)=>$saga->handle($event));return self::SUCCESS;
    }
}

