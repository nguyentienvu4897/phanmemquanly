<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Helpers\FilterDepartmentHelper;
use App\Model\Product\ProductUnit;
use App\Model\Sale\Customer;
use App\Model\Sale\DeviceError;
use App\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class WrServiceContractProduct extends BaseModel
{
    const WARRANTY = 0;
    const REPAIR = 1;

    protected $fillable = [
        'wr_service_contract_id',
        'device_error_id',
        'device_error_name',
        'type',
        'handover_acceptance_record_code',
        'serial',
        'serial_old',
        'serial_id',
        'add_serial',
        'product_name',
        'product_no_sale_name',
        'product_id',
        'supplier_id',
        'discount_cost',
        'engineering_work',
        'sell_engineering_work',
        'total_cost',
        'total_sell_engineering_work',
        'engineering_work_qty',
        'handle_type',
        'is_completed',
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
        'contract_qty',
        'discount_rate'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function choose_services() {
        return $this->hasMany(WrServiceContractProductService::class, 'wr_service_contract_product_id', 'id');
    }

    public function choose_product_items() {
        return $this->hasMany(WrServiceContractProductItem::class, 'wr_service_contract_product_id', 'id');
    }

    public function services () {
        return $this->hasMany(WrServiceContractProductService::class, 'wr_service_contract_product_id', 'id');
    }

    public function items () {
        return $this->hasMany(WrServiceContractProductItem::class, 'wr_service_contract_product_id', 'id');
    }

    public function device_error () {
        return $this->belongsTo(DeviceError::class, 'device_error_id', 'id');
    }

    public function wr_service_contract () {
        return $this->belongsTo(WrServiceContract::class, 'wr_service_contract_id', 'id');
    }

    public function product_device_errors() {
        return $this->hasMany(WrServiceContractProductDeviceError::class, 'wr_service_contract_product_id', 'id');
    }

    public function getAssigningQty() {
        $result = WrAssignTaskProduct::query()->from('wr_assign_task_products as wr_product')
        ->select(['wr_product.*'])
        ->where('wr_product.product_id', $this->product_id)
        ->where('wr_product.serial_old', $this->serial_old)
        ->where('wr_product.device_error_id', $this->device_error_id)
        ->leftJoin('wr_assign_tasks as wr_task', 'wr_task.id', '=', 'wr_product.wr_assign_task_id')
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

    public function annexingQty () {
        $result = WrServiceContractProduct::query()->from('wr_service_contract_products as wrscp')
        ->select(['wrscp.engineering_work_qty'])
        ->where('wrscp.product_id', $this->product_id)
        ->where('wrscp.serial_old', $this->serial_old)
        ->where('wrscp.device_error_id', $this->device_error_id)
        ->where('wrscp.wr_service_contract_id', $this->wr_service_contract_id)
        ->leftJoin('wr_service_contracts as wr', 'wr.id', '=', 'wrscp.wr_service_contract_id')
        ->where('wr.type', WrServiceContract::PL_GIAM)
        ->whereNotIn('wr.status', [WrServiceContract::PLG_DA_DUYET, WrServiceContract::DONG_HOP_DONG])
        ->get();
        return $result->sum('engineering_work_qty');
    }

}
