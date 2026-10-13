<?php
namespace App\Console\Commands;
use App\Services\EventBroker;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
class ConsumeNotifications extends Command
{
    protected $signature='events:notifications';
    protected $description='Invoke the confirmation function for completed orders';
    public function handle(EventBroker $broker): int
    {
        $broker->consume('notification',function(array $event){
            $response=Http::withHeaders(['X-Correlation-ID'=>$event['correlation_id']])->timeout(15)
                ->post(config('services.function.url'),$event)->throw();
            if($response->header('X-Amz-Function-Error') || $response->json('errorMessage')
                || !($response->json('sent') || $response->json('duplicate'))){
                throw new \RuntimeException('Confirmation function failed');
            }
        });return self::SUCCESS;
    }
}
