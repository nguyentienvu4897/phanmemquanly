<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Model\Product\ProductUnit;
use App\Model\Product\Unit;
use App\Product;

class WrServiceContractExtendProductServiceItem extends BaseModel
{

    protected $fillable = [
        'wr_service_contract_extend_product_service_id',
        'wr_service_contract_id',
        'product_id',
        'unit_id',
        'qty',
        'discount_cost',
        'price',
        'total_price',
        'note',
        'contract_qty',

        'sale_max_percent',
        'sale_percent',
        'price_extra',
        'price_after_extra',
        'price_after_discount',
        'amount_after_extra',
        'amount_after_discount',
        'amount_discount',
        'available_qty',
        'net_price',
        'standard_price',
        'price_type_coefficient',
        'product_type_coefficient',
        'allocated_price'
    ];

    public function product () {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function unit() {
        return $this->belongsTo(Unit::class, 'unit_id', 'id');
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

    public function getAssigningQty($serial = '', $service_id = '') {
        $query = WrAssignTaskExtendProductServiceItem::query()
        ->from('wr_assign_task_extend_product_service_items as wr_extend_service_item')
        ->select(['wr_extend_service_item.*'])
        ->where('wr_extend_service_item.product_id', $this->product_id);

        if ($serial) {
            $query->leftJoin('wr_assign_task_extend_products as wr_extend_product', 'wr_extend_product.id', '=', 'wr_extend_service_item.wr_assign_task_extend_product_id')
            ->where('wr_extend_product.serial', $serial);
        }

        if ($service_id) {
            $query->leftJoin('wr_assign_task_extend_product_services as wr_extend_service', 'wr_extend_service.id', '=', 'wr_extend_service_item.wr_assign_task_extend_product_service_id')
            ->where('wr_extend_service.service_id', $service_id);
        }

        $result = $query->leftJoin('wr_assign_tasks as wr_task', 'wr_task.id', '=', 'wr_extend_service_item.wr_assign_task_id')
        ->leftJoin('wr_service_contracts as wr_contract', 'wr_contract.id', '=', 'wr_task.wr_service_contract_id')
        ->whereNull('wr_task.parent_id')
        ->where('wr_contract.id', $this->wr_service_contract_id)
        ->whereIn('wr_task.status', [WrAssignTask::DANG_GIAO, WrAssignTask::DANG_NHAP_KET_QUA, WrAssignTask::DA_NHAP_KET_QUA, WrAssignTask::DANG_DUYET_KET_QUA])
        ->get();
        $assigning_qty = 0;
        foreach ($result as $item) {
            $assigning_qty += $item->qty;
        }
        return $assigning_qty ?? 0;
    }
}
