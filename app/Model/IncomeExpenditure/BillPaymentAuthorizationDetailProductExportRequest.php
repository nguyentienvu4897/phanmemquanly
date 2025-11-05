<?php

namespace App\Model\IncomeExpenditure;

use App\Model\Warehouse\ProductExportRequest;
use Illuminate\Database\Eloquent\Model;

class BillPaymentAuthorizationDetailProductExportRequest extends Model
{
    protected $fillable = ['bill_payment_authorization_detail_id', 'product_export_request_id', 'allocated_value', 'allocated_value_exchange'];

    public function bill_payment_authorization_detail() {
        return $this->belongsTo(BillPaymentAuthorizationDetail::class, 'bill_payment_authorization_detail_id', 'id');
    }

    public function product_export_request ()
    {
        return $this->belongsTo(ProductExportRequest::class, 'product_export_request_id', 'id');
    }
}
