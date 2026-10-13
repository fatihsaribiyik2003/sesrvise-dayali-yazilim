<?php
namespace App\Console\Commands;
use App\Models\Order;
use App\Services\PaymentRecovery;
use Illuminate\Console\Command;
class ResolvePayment extends Command
{
    protected $signature='payments:resolve {order}';
    protected $description='Recover a lost initialization with a provider-issued token (verified before use)';
    public function handle(PaymentRecovery $recovery): int
    {
        $token=$this->secret('Provider-issued token for this order');
        if(!$token)return self::FAILURE;
        $recovery->attachVerifiedToken(Order::findOrFail($this->argument('order')),$token);
        $this->info('Verified provider result queued');return self::SUCCESS;
    }
}
