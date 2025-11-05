<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class OrderSummaryNotification2 extends Model
{
	protected $table = 'order_summary_notification2';

	public function notification()
    {
        return $this->belongsTo(OrderNotification2::class, 'order_notification2_id', 'id');
    }
}
