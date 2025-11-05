<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Helpers\FilterDepartmentHelper;
use App\Model\Sale\Customer;
use App\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WrServiceContractProductService extends BaseModel
{

    protected $fillable = [
        'wr_service_contract_product_id',
        'wr_service_contract_id',
        'cost_name',
        'cost_id',
        'discount_cost',
        'price',
        'sell_price',
        'total_cost',
        'total_sell_price',
        'quantity',
        'time_to_has',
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
        'product_type_coefficient'
    ];

    public function product_service_device_errors() {
        return $this->hasMany(WrServiceContractProductServiceDeviceError::class, 'wr_service_contract_product_service_id', 'id');
    }

    public function getAssigningQty($serial = '') {
        $query = WrAssignTaskProductService::query()->from('wr_assign_task_product_services as wr_service')
        ->select(['wr_service.*'])
        ->where('wr_service.cost_name', $this->cost_name);

        if ($serial) {
            $query->leftJoin('wr_assign_task_products as wr_product', 'wr_product.id', '=', 'wr_service.wr_assign_task_product_id')
            ->where('wr_product.serial_old', $serial);
        }

        $rsl = $query->leftJoin('wr_assign_tasks as wr_task', 'wr_task.id', '=', 'wr_service.wr_assign_task_id')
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
