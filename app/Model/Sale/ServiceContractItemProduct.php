<?php

namespace App\Model\Sale;
use App\Model\Product\ProductUnit;
use Illuminate\Database\Eloquent\Model;
use App\Model\Warehouse\ProductExportRequestDetail;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\WarehouseExportRequestDetail;
use App\Model\Warehouse\WarehouseExportRequest;

class ServiceContractItemProduct extends Model
{
    protected $guarantee_map = [
        "ngay" => "ngày",
        "thang" => "tháng",
        "nam" => "năm",
    ];

    public function product() {
        return $this->belongsTo('App\Product', 'product_id', 'id');
    }

    public function unit() {
        return $this->belongsTo( 'App\Model\Product\Unit', 'unit_id', 'id' );
    }

    public function brand() {
        return $this->belongsTo( 'App\Model\Product\Brand', 'brand_id', 'id' );
    }

    public function service_quotation_item_product()
    {
        return $this->belongsTo(ServiceQuotationItemProduct::class, 'quotation_item_product_id', 'id');
    }

    public function getExportingQtyAttribute() {
        $product_request_qty = ProductExportRequestDetail::from('product_export_request_details as perd')
            ->join('product_export_requests as per', 'perd.parent_id', '=', 'per.id')
            ->leftJoin('warehouse_export_requests as wer', 'wer.product_export_request_id', '=', 'per.id')
            ->where('per.service_contract_id', $this->service_contract_id)
            ->where('per.type', ProductExportRequest::XUAT_BAN_DICH_VU)
            ->where('per.is_completed', false)
            ->whereIn('per.status', [7, 2])
            ->where(function($q) {
                $q->where('wer.id', null)->orWhere('wer.status', 3);
            })
            ->where('perd.need_export', true)
            ->where('perd.service_contract_item_product_id', $this->id)
            ->sum('qty');
        $warehouse_request_qty = WarehouseExportRequestDetail::from('warehouse_export_request_details as werd')
            ->join('warehouse_export_requests as wer', 'werd.parent_id', '=', 'wer.id')
            ->where('wer.service_contract_id', $this->service_contract_id)
            ->where('wer.type', WarehouseExportRequest::XUAT_BAN_DICH_VU)
            ->where('wer.is_complete', false)
            ->where('wer.status', '!=', 3)
            ->where('wer.status', '!=', 5)
            ->where('werd.service_contract_item_product_id', $this->id)
            ->where('werd.need_export', true)
            ->sum('qty');

        return $product_request_qty + $warehouse_request_qty;
    }

    public function getExportingQty($except) {
        $product_request_qty = ProductExportRequestDetail::from('product_export_request_details as perd')
            ->join('product_export_requests as per', 'perd.parent_id', '=', 'per.id')
            ->leftJoin('warehouse_export_requests as wer', 'wer.product_export_request_id', '=', 'per.id')
            ->where('per.service_contract_id', $this->service_contract_id)
            ->where('per.type', ProductExportRequest::XUAT_BAN_DICH_VU)
            ->where('per.is_completed', false)
            ->where('per.id', '!=', $except)
            ->whereIn('per.status', [7, 2])
            ->where(function($q) {
                $q->where('wer.id', null)->orWhere('wer.status', 3);
            })
            ->where('perd.service_contract_item_product_id', $this->id)
            ->where('perd.need_export', true)
            ->sum('qty');

        $warehouse_request_qty = WarehouseExportRequestDetail::from('warehouse_export_request_details as werd')
            ->join('warehouse_export_requests as wer', 'werd.parent_id', '=', 'wer.id')
            ->where('wer.service_contract_id', $this->service_contract_id)
            ->where('wer.type', WarehouseExportRequest::XUAT_BAN_DICH_VU)
            ->where('wer.is_complete', false)
            ->where('wer.status', '!=', 3)
            ->where('wer.status', '!=', 5)
            ->where('werd.service_contract_item_product_id', $this->id)
            ->where('werd.need_export', true)
            ->sum('qty');

        return $product_request_qty + $warehouse_request_qty;
    }

    public function getLastestExportPriceAttribute() {
        $product_unit = ProductUnit::where('product_id', $this->product_id)->where('unit_id', $this->unit_id)->firstOrFail();
        return $this->product->lastest_export_price * $product_unit->unit_coefficient;
    }

    public function getGuaranteeDataAttribute() {
        if ($this->guarantee && $this->guarantee_type) return $this->guarantee." ".$this->guarantee_map[$this->guarantee_type];
        return '';
    }
}
