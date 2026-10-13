<?php
namespace App\Console\Commands;
use App\Services\StockSaga;
use Illuminate\Console\Command;
class CheckReservations extends Command
{
    protected $signature='stock:check-expired {--loop}';
    protected $description='Ask the order owner to reconcile expired reservations';
    public function handle(StockSaga $saga): int
    {
        do{$saga->requestExpiredReconciliation();file_put_contents('/tmp/worker-ready',time());if($this->option('loop'))sleep(30);}while($this->option('loop'));
        return self::SUCCESS;
    }
}
