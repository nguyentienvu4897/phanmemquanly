<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Helpers\FilterDepartmentHelper;
use App\Model\Sale\Customer;
use App\Model\Warehouse\ExportModel;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\ProductExportRequestDetail;
use App\Model\Warehouse\WarehouseExportRequest;
use App\Model\Warehouse\WarehouseExportRequestDetail;
use App\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WrServiceContractItem extends BaseModel
{

    protected $fillable = [
        'wr_service_contract_id',
        'product_id',
        'product_name',
        'unit_id',
        'root_qty',
        'qty',
        'price',
        'exported_qty',
        'type',
        'sale_percent',
        'price_extra',
        'price_after_extra',
        'price_after_discount',
        'allocated_price',
        'net_price',
        'standard_price',
        'price_list_after_discount',
        'sale_max_percent',
        'objectable_id',
        'objectable_type'
    ];

    public function product () {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function objectable () {
        return $this->morphTo('objectable');
    }

    public function getExportingQtyAttribute() {
        $type = $this->type == 0 ? ExportModel::XUAT_BAO_HANH : ExportModel::XUAT_BD_SC;
        $product_request_qty = ProductExportRequestDetail::from('product_export_request_details as perd')
            ->join('product_export_requests as per', 'perd.parent_id', '=', 'per.id')
            ->leftJoin('warehouse_export_requests as wer', 'wer.product_export_request_id', '=', 'per.id')
            ->where('per.wr_service_contract_id', $this->wr_service_contract_id)
            ->where('per.type',  $type)
            ->where('per.is_completed', false)
            ->whereIn('per.status', [7, 2])
            ->where(function($q) {
                $q->where('wer.id', null)->orWhere('wer.status', 3);
            })
            ->where('perd.need_export', true)
            ->where('perd.wr_service_contract_item_id', $this->id)
            ->sum('perd.qty');
        $warehouse_request_qty = WarehouseExportRequestDetail::from('warehouse_export_request_details as werd')
            ->leftJoin('warehouse_export_requests as wer', 'werd.parent_id', '=', 'wer.id')
            ->where('wer.wr_service_contract_id', $this->wr_service_contract_id)
            ->where('wer.type',  $type)
            ->where('wer.is_complete', false)
            ->where('wer.status', '!=', 3)
            ->where('wer.status', '!=', 5)
            ->where('werd.wr_service_contract_item_id', $this->id)
            ->where('werd.need_export', true)
            ->sum('werd.qty');
        return $product_request_qty + $warehouse_request_qty;
    }

    public function getExportingQty($except, $type) {
        $product_request_qty = ProductExportRequestDetail::from('product_export_request_details as perd')
            ->join('product_export_requests as per', 'perd.parent_id', '=', 'per.id')
            ->leftJoin('warehouse_export_requests as wer', 'wer.product_export_request_id', '=', 'per.id')
            ->where('per.service_contract_id', $this->wr_service_contract_id)
            ->where('per.type', $type)
            ->where('per.is_completed', false)
            ->where('per.id', '!=', $except)
            ->whereIn('per.status', [7, 2])
            ->where(function($q) {
                $q->where('wer.id', null)->orWhere('wer.status', 3);
            })
            ->where('perd.wr_service_contract_item_id', $this->id)
            ->where('perd.need_export', true)
            ->sum('qty');

        $warehouse_request_qty = WarehouseExportRequestDetail::from('warehouse_export_request_details as werd')
            ->join('warehouse_export_requests as wer', 'werd.parent_id', '=', 'wer.id')
            ->where('wer.service_contract_id', $this->wr_service_contract_id)
            ->where('wer.type', $type)
            ->where('wer.is_complete', false)
            ->where('wer.status', '!=', 3)
            ->where('wer.status', '!=', 5)
            ->where('werd.wr_service_contract_item_id', $this->id)
            ->where('werd.need_export', true)
            ->sum('qty');

        return $product_request_qty + $warehouse_request_qty;
    }


}
