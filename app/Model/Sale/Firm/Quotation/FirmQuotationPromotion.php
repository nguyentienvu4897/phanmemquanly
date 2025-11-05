<?php

namespace App\Model\Sale\Firm\Quotation;

use Illuminate\Database\Eloquent\Model;
use App\Model\Warehouse\ProductExportRequestDetail;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\WarehouseExportRequestDetail;
use App\Model\Warehouse\WarehouseExportRequest;

class FirmQuotationPromotion extends Model
{
    protected $guarantee_map = [
        "ngay" => "ngày",
        "thang" => "tháng",
        "nam" => "năm",
    ];
    protected $fillable = [
      'id', 'product_name', 'model', 'product_attributes', 'unit_id', 'quantity', 'price', 'total_amount', 'sale_percent', 'sale_amount', 'amount_after_sale',
        'firm_quotation_id', 'product_id', 'created_by', 'updated_by', 'avatar', 'extend_attributes', 'guarantee', 'guarantee_type'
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

}