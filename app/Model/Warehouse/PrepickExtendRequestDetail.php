<?php

namespace App\Model\Warehouse;

use App\Model\Accounting\AccountDetail;
use App\Model\Customers\WrServiceContract;
use App\Model\IncomeExpenditure\BillAdjustDept;
use App\Model\IncomeExpenditure\BillIncome;
use App\Model\IncomeExpenditure\BillIncomeReport;
use App\Model\Sale\Firm\Contract\FirmContract;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class PrepickExtendRequestDetail extends Model
{

    public function product () {
        return $this->belongsTo('App\Product', 'product_id','id');
    }

    public function model () {
        return $this->belongsTo('App\Model\Product\ProductModel', 'model_id','id');
    }

    public function detail() {
        return $this->belongsTo('App\Model\Warehouse\PrepickDetail', 'prepick_detail_id','id');
    }

    public function units() {
        return $this->hasMany('App\Model\Product\ProductUnit', 'product_id', 'product_id');
    }

    public function contractable () {
        return $this->morphTo();
    }

    public function parent () {
        return $this->belongsTo('App\Model\Warehouse\PrepickExtendRequest', 'parent_id','id');
    }
}
