<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class InlandOrderSummaryNewNotification extends Model
{

	public function notification()
    {
        return $this->belongsTo(InlandOrderNotificationNew::class, 'inland_order_notification_new_id', 'id');
    }
}
