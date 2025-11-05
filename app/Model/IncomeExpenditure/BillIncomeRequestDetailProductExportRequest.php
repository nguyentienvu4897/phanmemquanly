<?php

namespace App\Model\IncomeExpenditure;

use App\Model\Warehouse\ProductExportRequest;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BillIncomeRequestDetailProductExportRequest extends Model
{
    protected $fillable = [
        'product_export_request_id',
        'bill_income_request_detail_id',
        'allocated_value',
        'allocated_value_exchange',
        'sum_amount_allocated_after_vat',
        'objectable_id',
        'objectable_code',
        'objectable_type'
    ];

    /**
     * @return BelongsTo
     */
    public function billIncomeRequestDetail()
    {
        return $this->belongsTo(BillIncomeRequestDetail::class, 'bill_income_request_detail_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function productExportRequest()
    {
        return $this->belongsTo(ProductExportRequest::class, 'product_export_request_id', 'id');
    }

    public function objectable()
    {
        return $this->morphTo();
    }
}
