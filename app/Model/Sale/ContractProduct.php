<?php

namespace App\Model\Sale;

use App\BaseModel;
use App\Model\Warehouse\ProductExportRequestDetail;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\WarehouseExportRequestDetail;
use App\Model\Warehouse\WarehouseExportRequest;
use App\Model\Product\ProductUnit;
use Auth;

class ContractProduct extends BaseModel {

    public function product() {
        return $this->belongsTo('App\Product', 'product_id', 'id');
    }

	public function contract() {
        return $this->belongsTo('App\Contract', 'contract_id', 'id');
    }

    public function unit() {
        return $this->belongsTo( 'App\Model\Product\Unit', 'unit_id', 'id' );
    }

    public function manufacture() {
        return $this->belongsTo( 'App\Model\Product\Manufacture', 'manufacture_id', 'id' );
    }

    public function real_product() {
        return $this->belongsTo('App\Product', 'product_id', 'id');
    }

    public function brand() {
        return $this->belongsTo( 'App\Model\Product\Brand', 'brand_id', 'id' );
    }

    public function origin() {
        return $this->belongsTo( 'App\Model\Product\Origin', 'origin_id', 'id' );
    }

    public function model() {
        return $this->belongsTo( 'App\Model\Product\ProductModel', 'model_id', 'id' );
    }

    public function getQtyAttribute() {
        return $this->quantity;
    }

    public function getValueExtraAttribute() {
        return $this->extra_price;
    }

    public function getLastestExportPriceAttribute() {
        $product_unit = ProductUnit::where('product_id', $this->product_id)->where('unit_id', $this->unit_id)->firstOrFail();
        return $this->real_product->lastest_export_price * $product_unit->unit_coefficient;
    }

    public function getExportingQtyAttribute() {
        $product_request_qty = ProductExportRequestDetail::from('product_export_request_details as perd')
            ->join('product_export_requests as per', 'perd.parent_id', '=', 'per.id')
            ->leftJoin('warehouse_export_requests as wer', 'wer.product_export_request_id', '=', 'per.id')
            ->where('per.contract_id', $this->contract_id)
            ->where('per.type', ProductExportRequest::XUAT_HANG_THUONG)
            ->where('per.is_completed', false)
            ->whereIn('per.status', [7, 2])
            ->where(function($q) {
                $q->where('wer.id', null)->orWhere('wer.status', 3);
            })
            ->where('perd.product_id', $this->product_id)
            ->where('perd.need_export', true)
            ->where('perd.detail_type', ProductExportRequestDetail::HANG_HOA)
            ->sum('qty');

        $warehouse_request_qty = WarehouseExportRequestDetail::from('warehouse_export_request_details as werd')
            ->join('warehouse_export_requests as wer', 'werd.parent_id', '=', 'wer.id')
            ->where('wer.contract_id', $this->contract_id)
            ->where('wer.type', WarehouseExportRequest::XUAT_HANG_THUONG)
            ->where('wer.is_complete', false)
            ->where('wer.status', '!=', 3)
            ->where('wer.status', '!=', 5)
            ->where('werd.product_id', $this->product_id)
            ->where('werd.need_export', true)
            ->where('werd.detail_type', WarehouseExportRequestDetail::HANG_HOA)
            ->sum('qty');

        return $product_request_qty + $warehouse_request_qty;
    }

    public function getExportingQty($except) {
        $product_request_qty = ProductExportRequestDetail::from('product_export_request_details as perd')
            ->join('product_export_requests as per', 'perd.parent_id', '=', 'per.id')
            ->leftJoin('warehouse_export_requests as wer', 'wer.product_export_request_id', '=', 'per.id')
            ->where('per.contract_id', $this->contract_id)
            ->where('per.type', ProductExportRequest::XUAT_HANG_THUONG)
            ->where('per.is_completed', false)
            ->where('per.id', '!=', $except)
            ->whereIn('per.status', [7, 2])
            ->where(function($q) {
                $q->where('wer.id', null)->orWhere('wer.status', 3);
            })
            ->where('perd.product_id', $this->product_id)
            ->where('perd.need_export', true)
            ->where('perd.detail_type', ProductExportRequestDetail::HANG_HOA)
            ->sum('qty');

        $warehouse_request_qty = WarehouseExportRequestDetail::from('warehouse_export_request_details as werd')
            ->join('warehouse_export_requests as wer', 'werd.parent_id', '=', 'wer.id')
            ->where('wer.contract_id', $this->contract_id)
            ->where('wer.type', WarehouseExportRequest::XUAT_HANG_THUONG)
            ->where('wer.is_complete', false)
            ->where('wer.status', '!=', 3)
            ->where('wer.status', '!=', 5)
            ->where('werd.product_id', $this->product_id)
            ->where('werd.need_export', true)
            ->where('werd.detail_type', WarehouseExportRequestDetail::HANG_HOA)
            ->sum('qty');

        return $product_request_qty + $warehouse_request_qty;
    }

}
