<?php

namespace App\Model\Sale;

use Illuminate\Database\Eloquent\Model;
use App\Model\Warehouse\ProductExportRequestDetail;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\WarehouseExportRequestDetail;
use App\Model\Warehouse\WarehouseExportRequest;

class ContractPromotion extends Model
{
    protected $guarantee_map = [
        "ngay" => "ngày",
        "thang" => "tháng",
        "nam" => "năm",
    ];
    protected $fillable = [
      'id', 'product_name', 'model', 'product_attributes', 'unit_id', 'quantity', 'price', 'total_amount', 'sale_percent', 'sale_amount', 'amount_after_sale',
        'contract_id', 'product_id', 'created_by', 'updated_by', 'avatar', 'extend_attributes', 'guarantee', 'guarantee_type'
    ];

    public function brand() {
        return $this->belongsTo( 'App\Model\Product\Brand', 'brand_id', 'id' );
    }

    public function origin() {
        return $this->belongsTo( 'App\Model\Product\Origin', 'origin_id', 'id' );
    }

    public function unit() {
        return $this->belongsTo( 'App\Model\Product\Unit', 'unit_id', 'id' );
    }

    public function manufacture() {
        return $this->belongsTo( 'App\Model\Product\Manufacture', 'manufacture_id', 'id' );
    }

    public function product() {
        return $this->belongsTo('App\Product', 'product_id', 'id');
    }

    public function getAttributeAttribute($value)
    {
        $result = '';
        if (!$this->product_attributes) return '';
        $attributes = json_decode($this->product_attributes);
        foreach($attributes as $attribute) {
            $result = $result."- ".$attribute->attribute_name.": ".$attribute->value." ".$attribute->unittech_name."</br>";
        }
        return $result;
    }

    public function getAttributeDocxAttribute($value)
    {
        $result = '';
        if (!$this->product_attributes) return '';
        $attributes = json_decode($this->product_attributes);
        foreach($attributes as $attribute) {
            $result = $result."- ".$attribute->attribute_name.": ".$attribute->value." ".$attribute->unittech_name."<w:br/>";
        }
        return $result;
    }

    public function getAttributeExtraContentAttribute($value)
    {
        $result = '';
        if (!$this->product_attributes) return "";
        $attributes = json_decode($this->product_attributes);
        foreach($attributes as $attribute) {
            $result = $result."- ".$attribute->attribute_name.": ".$attribute->value." ".$attribute->unittech_name."<br>";
        }
        return $result;
    }

    public function getExtraContentDocxAttribute($value)
    {
        return "";
        $result = '</w:t></w:r><w:r><w:rPr><w:b/></w:rPr><w:t xml:space="preserve">Thông số kỹ thuật:</w:t></w:r><w:r><w:t>';
        if (!$this->product_attributes) return "";
        $attributes = json_decode($this->product_attributes);
        foreach($attributes as $attribute) {
            $result = $result."- ".$attribute->attribute_name.": ".$attribute->value." ".$attribute->unittech_name."<w:br/>";
        }
        return $result;
    }

    public function getGuaranteeDataAttribute($value) {
        if ($this->guarantee) return $this->guarantee." ".$this->guarantee_map[$this->guarantee_type];
        return '';
    }

    public function getDataForEditAttribute($value) {
        $product = $this->product;
        $result = $product->data;
        foreach ($this->toArray() as $key => $value) {
            if (!isset($result[$key])) $result[$key] = $value;
        }
        return $result;
    }

    public function getExportingQtyAttribute() {
        $product_request_qty = ProductExportRequestDetail::from('product_export_request_details as perd')
            ->join('product_export_requests as per', 'perd.parent_id', '=', 'per.id')
            ->leftJoin('warehouse_export_requests as wer', 'wer.product_export_request_id', '=', 'per.id')
            ->where('per.contract_id', $this->contract_id)
            ->where('per.type', ProductExportRequest::XUAT_HANG_KM)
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
            ->where('wer.type', WarehouseExportRequest::XUAT_HANG_KM)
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
            ->where('per.type', ProductExportRequest::XUAT_HANG_KM)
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
            ->where('wer.type', WarehouseExportRequest::XUAT_HANG_KM)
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
