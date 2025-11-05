<?php

namespace App\Model\IncomeExpenditure;

use App\Model\Warehouse\ProductExportRequest;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BillIncomeDetailProductExportRequest extends Model
{
    protected $fillable = [
        'bill_income_detail_id',
        'product_export_request_id',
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
    public function billIncomeDetail()
    {
        return $this->belongsTo(BillIncomeDetail::class, 'bill_income_detail_id', 'id');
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
