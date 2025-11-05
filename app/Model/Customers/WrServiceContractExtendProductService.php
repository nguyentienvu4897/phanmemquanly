<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Helpers\FilterDepartmentHelper;
use App\Model\Sale\Customer;
use App\Model\Sale\Service;
use App\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WrServiceContractExtendProductService extends BaseModel
{

    protected $fillable = [
        'wr_service_contract_extend_product_id',
        'wr_service_contract_id',
        'level_id',
        'service_id',
        'service_name',
        'level_name',
        'quantity',
        'price',
        'total_sell_price',
        'total_price',
        'discount_cost',
        'note',
        'available_qty',
        'is_completed',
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
        'product_type_coefficient'
    ];

    public function products () {
        return $this->hasMany(WrServiceContractExtendProductServiceItem::class, 'wr_service_contract_extend_product_service_id', 'id');
    }

    public function service () {
        return $this->belongsTo(Service::class, 'service_id', 'id');
    }

    public function getAssigningQty($serial = '') {
        $query = WrAssignTaskExtendProductService::query()
        ->from('wr_assign_task_extend_product_services as wr_extend_service')
        ->select(['wr_extend_service.*'])
        ->where('wr_extend_service.service_id', $this->service_id);

        if ($serial) {
            $query->leftJoin('wr_assign_task_extend_products as wr_extend_product', 'wr_extend_product.id', '=', 'wr_extend_service.wr_assign_task_extend_product_id')
            ->where('wr_extend_product.serial', $serial);
        }

        $result = $query->leftJoin('wr_assign_tasks as wr_task', 'wr_task.id', '=', 'wr_extend_service.wr_assign_task_id')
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
