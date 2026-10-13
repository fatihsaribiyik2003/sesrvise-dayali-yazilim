<?php
namespace App\Console\Commands;
use App\Services\PaymentRecovery;
use Illuminate\Console\Command;
class ReconcilePayments extends Command
{
    protected $signature='payments:reconcile {--loop}';
    protected $description='Expire unattempted payments and reconcile provider results safely';
    public function handle(PaymentRecovery $recovery): int
    {
        do{$recovery->run();file_put_contents('/tmp/worker-ready',time());if($this->option('loop'))sleep(30);}while($this->option('loop'));
        return self::SUCCESS;
    }
}
