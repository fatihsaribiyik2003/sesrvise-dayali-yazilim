<?php
namespace App\Services;
use App\Models\Order;
class PaymentVerifier
{
    public function result(Order $order,array $result): ?bool
    {
        if(($result['conversationId']??'')!==$order->id || (string)($result['basketId']??'')!==$order->id)return null;
        if(($result['paymentStatus']??'')==='FAILURE' && in_array(($result['status']??''),['success','failure'],true))return false;
        if(($result['status']??'')!=='success' || ($result['paymentStatus']??'')!=='SUCCESS')return null;
        $expected=$this->cents($order->total_amount);
        if(($result['currency']??'')!=='TRY' || $this->cents($result['price']??'')!==$expected
            || $this->cents($result['paidPrice']??'')!==$expected || (int)($result['fraudStatus']??0)!==1 || empty($result['paymentId']))return null;
        return true;
    }
    private function cents($value): ?int
    {
        if(!preg_match('/^(\d+)(?:\.(\d{1,2}))?$/D',(string)$value,$parts))return null;
        return (int)$parts[1]*100+(int)str_pad($parts[2]??'',2,'0');
    }
}
