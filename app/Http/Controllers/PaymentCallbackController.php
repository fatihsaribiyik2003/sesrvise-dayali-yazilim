<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\IyzicoCheckout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentCallbackController extends Controller
{
    public function __invoke(Request $request, IyzicoCheckout $gateway)
    {
        $request->validate([
            'conversationId' => 'required|string',
            'status' => 'required|string',
        ]);
        
        $order = Order::where('checkout_token', $request->input('conversationId'))->firstOrFail();
        
        if ($request->input('status') !== 'success') {
            DB::transaction(function () use ($order) {
                $locked = Order::lockForUpdate()->findOrFail($order->id);
                if ($locked->status === 'pending') {
                    $locked->releaseStock();
                    $locked->update(['status' => 'cancelled']);
                }
            });
            return redirect()->route('dashboard')->with('error', 'Ödeme veya 3D Secure onayı reddedildi.');
        }

        try {
            $result = $gateway->retrieve($order, $request->input('paymentId'), $request->input('conversationData'));
            DB::transaction(function () use ($order, $result) {
                $locked = Order::lockForUpdate()->findOrFail($order->id);
                if ($locked->status !== 'pending') return;
                if (($result['status'] ?? '') === 'success' && ($result['paymentStatus'] ?? '') === 'SUCCESS'
                    && ($result['currency'] ?? '') === 'TRY'
                    && (int) round((float) ($result['price'] ?? -1) * 100) === (int) round((float) $locked->total_amount * 100)
                    && (int) round((float) ($result['paidPrice'] ?? -1) * 100) === (int) round((float) $locked->total_amount * 100)
                    && (int) ($result['fraudStatus'] ?? 0) === 1 && !empty($result['paymentId'])) {
                    $locked->update(['status' => 'paid', 'payment_id' => $result['paymentId']]);
                    foreach ($result['itemTransactions'] ?? [] as $transaction) {
                        $locked->items()->whereKey($transaction['itemId'])->update([
                            'payment_transaction_id' => $transaction['paymentTransactionId'],
                            'paid_price' => $transaction['paidPrice'],
                        ]);
                    }
                } else {
                    $locked->releaseStock();
                    $locked->update(['status' => 'cancelled']);
                }
            });
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Ödeme doğrulaması tamamlanamadı.', ['order_id' => $order->id, 'err' => $e->getMessage()]);
            return response('Ödeme sonucu henüz doğrulanamadı. Lütfen sipariş durumunuzu hesabınızdan kontrol edin.', 503);
        }
        return redirect()->route('dashboard');
    }
}
