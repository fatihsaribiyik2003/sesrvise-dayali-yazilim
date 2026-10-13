<?php
namespace App\Console\Commands;
use App\Services\EventBroker;
use Illuminate\Console\Command;
class PublishEvents extends Command
{
    protected $signature='events:publish {--loop}';
    protected $description='Publish transactional outbox events with broker confirms';
    public function handle(EventBroker $broker): int
    {
        do{$broker->publishOutbox();file_put_contents('/tmp/worker-ready',time());if($this->option('loop'))sleep(1);}while($this->option('loop'));
        return self::SUCCESS;
    }
}

