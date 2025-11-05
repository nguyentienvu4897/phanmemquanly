<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Model\Product\ProductUnit;
use App\Product;


class WrServiceContractProductItem extends BaseModel
{

    protected $fillable = [
        'wr_service_contract_product_id',
        'wr_service_contract_id',
        'product_name',
        'product_id',
        'unit_name',
        'unit_id',
        'discount_cost',
        'price',
        'sell_price',
        'total_cost',
        'total_sell_price',
        'quantity',
        'time_to_has',
        'note',

        'sale_max_percent',
        'sale_percent',
        'price_extra',
        'price_after_extra',
        'price_after_discount',
        'amount_after_extra',
        'amount_after_discount',
        'amount_discount',
        'available_qty',
        'contract_qty',
        'annex_qty',
        'assign_qty',
        'exported_qty',
        'returned_qty',
        'net_price',
        'standard_price',
        'price_type_coefficient',
        'product_type_coefficient',
        'contract_qty',
        'allocated_price'
    ];

    public function product() {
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

    public function product_item_device_errors() {
        return $this->hasMany(WrServiceContractProductItemDeviceError::class, 'wr_service_contract_product_item_id', 'id');
    }

    public function getAssigningQty($serial = '') {
        $query = WrAssignTaskProductItem::query()->from('wr_assign_task_product_items as wr_item')
        ->select(['wr_item.*'])
        ->where('wr_item.product_id', $this->product_id);

        if ($serial) {
            $query->leftJoin('wr_assign_task_products as wr_product', 'wr_product.id', '=', 'wr_item.wr_assign_task_product_id')
            ->where('wr_product.serial_old', $serial);
        }

        $rsl = $query->leftJoin('wr_assign_tasks as wr_task', 'wr_task.id', '=', 'wr_item.wr_assign_task_id')
        ->leftJoin('wr_service_contracts as wr_contract', 'wr_contract.id', '=', 'wr_task.wr_service_contract_id')
        ->whereNull('wr_task.parent_id')
        ->where('wr_contract.id', $this->wr_service_contract_id)
        ->whereIn('wr_task.status', [WrAssignTask::DANG_GIAO, WrAssignTask::DANG_NHAP_KET_QUA, WrAssignTask::DA_NHAP_KET_QUA, WrAssignTask::DANG_DUYET_KET_QUA])
        ->get();
        $assigning_qty = 0;
        foreach ($rsl as $item) {
            $assigning_qty += $item->qty;
        }

        return $assigning_qty ?? 0;
    }

}
