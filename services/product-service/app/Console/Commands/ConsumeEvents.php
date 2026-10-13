<?php
namespace App\Console\Commands;
use App\Services\EventBroker;
use App\Services\StockSaga;
use Illuminate\Console\Command;
class ConsumeEvents extends Command
{
    protected $signature='events:consume';
    protected $description='Consume stock saga events with retries and dead letters';
    public function handle(EventBroker $broker,StockSaga $saga): int
    {
        $broker->consume('product',fn(array $event)=>$saga->handle($event));return self::SUCCESS;
    }
}
