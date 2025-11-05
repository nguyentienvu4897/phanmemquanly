<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class OrderSummary2History extends Model
{
	protected $table = 'order_summary2_histories';

	public function from_order_summary2() {
        return $this->belongsTo(OrderSummary2::class, 'from_order_summary2_id', 'id' );
    }

	public function to_order_summary2() {
        return $this->belongsTo(OrderSummary2::class, 'to_order_summary2_id', 'id' );
    }

	public function employee() {
        return $this->belongsTo('App\Employee', 'employee_id', 'id');
    }
}
