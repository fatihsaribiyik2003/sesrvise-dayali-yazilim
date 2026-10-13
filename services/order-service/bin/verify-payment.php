<?php
// Explicit local-only saga verification. This does not execute or simulate an iyzico charge.
require __DIR__.'/../vendor/autoload.php';
$app=require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
if (!$app->environment('local') || getenv('SAGA_TEST_MODE') !== '1') throw new RuntimeException('Local test mode required');
$order=App\Models\Order::findOrFail($argv[1]??'');
if (!str_starts_with($order->correlation_id,'smoke-')) throw new RuntimeException('Only smoke test orders allowed');
$app->make(App\Services\OrderSaga::class)->paymentResult($order->id,($argv[2]??'')==='success','local-saga-verification');
echo "Local saga result queued\n";
