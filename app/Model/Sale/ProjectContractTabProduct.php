<?php

namespace App\Model\Sale;

use App\Model\Sale\BaseQuotationProduct;
use App\Model\Warehouse\ExportModel;
use App\Model\Warehouse\ProductExportRequestDetail;
use App\Model\Warehouse\WarehouseExportRequestDetail;

class ProjectContractTabProduct extends BaseQuotationProduct
{
    protected $fillable = [
        'parent_id',
        'project_contract_id',
        'product_id',
        'product_name',
        'code',
        'tmp_product_id',
        'model_id',
        'model_name',
        'brand_id',
        'brand_name',
        'origin_id',
        'origin_name',
        'product_attributes',
        'extend_attributes',
        'standard_accessories',
        'unit_id',
        'unit_name',
        'unit_coefficient',
        'avatar',
        'note',
        'guarantee',
        'guarantee_type',
        'sale_max_percent',
        'qty',
        'price',
        'allocated_price',
        'total_cost',
        'extra_cost',
        'cost_after_extra',
        'price_with_extra'
    ];

    public function real_product()
    {
        return $this->belongsTo('App\Product', 'product_id', 'id');
    }

    public function tmp_product()
    {
        return $this->belongsTo('App\Model\Product\TmpProduct', 'tmp_product_id', 'id');
    }

    public function parent() {
        return $this->belongsTo(ProjectContractTab::class, 'parent_id' );
    }

    public function brand() {
        return $this->belongsTo( 'App\Model\Product\Brand', 'brand_id', 'id' );
    }

    /**
     * @return mixed
     */
    public function getExportingQtyAttribute()
    {
        $product_request_qty = ProductExportRequestDetail::from('product_export_request_details as perd')
            ->join('product_export_requests as per', 'perd.parent_id', '=', 'per.id')
            ->leftJoin('warehouse_export_requests as wer', 'wer.product_export_request_id', '=', 'per.id')
            ->where('per.project_contract_id', $this->project_contract_id)
            ->where('per.type', ExportModel::XUAT_BAN_DU_AN)
            ->where('per.is_completed', false)
            ->whereIn('per.status', [7, 2])
            ->where(function ($q) {
                $q->where('wer.id', null)->orWhere('wer.status', 3);
            })
            ->where('perd.need_export', true)
            ->where('perd.project_contract_tab_product_id', $this->id)
            ->sum('qty');
        $warehouse_request_qty = WarehouseExportRequestDetail::from('warehouse_export_request_details as werd')
            ->join('warehouse_export_requests as wer', 'werd.parent_id', '=', 'wer.id')
            ->where('wer.project_contract_id', $this->project_contract_id)
            ->where('wer.type', ExportModel::XUAT_BAN_DU_AN)
            ->where('wer.is_complete', false)
            ->where('wer.status', '!=', 3)
            ->where('wer.status', '!=', 5)
            ->where('werd.project_contract_tab_product_id', $this->id)
            ->where('werd.need_export', true)
            ->sum('qty');

        return $product_request_qty + $warehouse_request_qty;
    }

    /**
     * @param $except
     * @return mixed
     */
    public function getExportingQty($except) {
        $product_request_qty = ProductExportRequestDetail::from('product_export_request_details as perd')
            ->join('product_export_requests as per', 'perd.parent_id', '=', 'per.id')
            ->leftJoin('warehouse_export_requests as wer', 'wer.product_export_request_id', '=', 'per.id')
            ->where('per.project_contract_id', $this->project_contract_id)
            ->where('per.type', ExportModel::XUAT_BAN_DU_AN)
            ->where('per.is_completed', false)
            ->where('per.id', '!=', $except)
            ->whereIn('per.status', [7, 2])
            ->where(function($q) {
                $q->where('wer.id', null)->orWhere('wer.status', 3);
            })
            ->where('perd.project_contract_tab_product_id', $this->id)
            ->where('perd.need_export', true)
            ->sum('qty');

        $warehouse_request_qty = WarehouseExportRequestDetail::from('warehouse_export_request_details as werd')
            ->join('warehouse_export_requests as wer', 'werd.parent_id', '=', 'wer.id')
            ->where('wer.project_contract_id', $this->project_contract_id)
            ->where('wer.type', ExportModel::XUAT_BAN_DU_AN)
            ->where('wer.is_complete', false)
            ->where('wer.status', '!=', 3)
            ->where('wer.status', '!=', 5)
            ->where('werd.project_contract_tab_product_id', $this->id)
            ->where('werd.need_export', true)
            ->sum('qty');

        return $product_request_qty + $warehouse_request_qty;
    }

    public function getProductAttribute($value) {
        if ($this->real_product) return $this->real_product;
        if ($this->tmp_product) return $this->tmp_product;
    }
}
