<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Helpers\FilterDepartmentHelper;
use App\Model\Product\ProductUnit;
use App\Model\Sale\Customer;
use App\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WrServiceContractMerchandise extends BaseModel
{

    protected $fillable = [
        'wr_service_contract_id',
        'product_id',
        'product_name',
        'brand_id',
        'brand_name',
        'model_id',
        'model_name',
        'origin_id',
        'origin_name',
        'unit_id',
        'qty',
        'price',
        'amount',
        'available_qty',
        'in_stock',
        'prepick_qty',
        'contract_qty',

        'sale_max_percent',
        'sale_percent',
        'price_extra',
        'price_after_extra',
        'price_after_discount',
        'amount_after_extra',
        'amount_after_discount',
        'amount_discount',

        'net_price',
        'standard_price',
        'price_type_coefficient',
        'product_type_coefficient',
        'allocated_price'
    ];

    public function product () {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function getLastestExportPriceAttribute() {
        $product_unit = ProductUnit::query()
            ->where('product_id', $this->product_id)
            ->where('unit_id', $this->unit_id)
            ->firstOrFail();
        return $this->product->lastest_export_price * $product_unit->unit_coefficient;
    }

    public function getLastestExportPrice($user) {
        $product_unit = ProductUnit::query()
            ->where('product_id', $this->product_id)
            ->where('unit_id', $this->unit_id)
            ->firstOrFail();
        return $this->product->getLastestExportPrice($user) * $product_unit->unit_coefficient;
    }

    public function getAssigningQty() {
        $query = WrAssignTaskMerchandise::query()->from('wr_assign_task_merchandises as wr_merchandise')
        ->select(['wr_merchandise.*'])
        ->where('wr_merchandise.product_id', $this->product_id);


        $rsl = $query->leftJoin('wr_assign_tasks as wr_task', 'wr_task.id', '=', 'wr_merchandise.wr_assign_task_id')
        ->leftJoin('wr_service_contracts as wr_contract', 'wr_contract.id', '=', 'wr_task.wr_service_contract_id')
        ->whereNull('wr_task.parent_id')
        ->where('wr_contract.id', $this->wr_service_contract_id)
        ->whereIn('wr_task.status', [WrAssignTask::DANG_GIAO, WrAssignTask::DANG_NHAP_KET_QUA, WrAssignTask::DA_NHAP_KET_QUA, WrAssignTask::DANG_DUYET_KET_QUA])
        ->first();

        return $rsl->qty ?? 0;
    }
}
