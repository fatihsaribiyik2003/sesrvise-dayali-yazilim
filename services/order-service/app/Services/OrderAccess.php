<?php
namespace App\Services;
use App\Models\Order;
class OrderAccess
{
    public function authorize(array $identity,Order $order): void
    {
        abort_unless((int)$order->user_id===(int)$identity['id']||in_array('admin',$identity['roles'],true)||in_array('superAdmin',$identity['roles'],true),403);
    }
}
