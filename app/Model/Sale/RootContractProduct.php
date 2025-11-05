<?php

namespace App\Model\Sale;

use Illuminate\Database\Eloquent\Model;
use App\Model\Product\ProductUnit;
use Auth;

class RootContractProduct extends Model {

    protected $guarantee_map = [
        "ngay" => "ngày",
        "thang" => "tháng",
        "nam" => "năm",
    ];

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

    public function promo_campaign () {
        return $this->belongsTo('App\Model\Sale\PromoCampaign', 'promo_campaign_id','id');
    }

    public function calculated_promo () {
        return $this->hasMany('App\Model\Sale\ContractProductPromoGroup', 'parent_id','id');
    }

    public function getQtyAttribute() {
        return $this->quantity;
    }

    public function getValueExtraAttribute() {
        return $this->extra_price;
    }

    public function getAttributeAttribute($value)
    {
        $result = '
            Thương hiệu: '. $this->brand_name . '<br>
            Xuất xứ: '.$this->origin_name . '<br>';
        if (!$this->product_attributes || !count(json_decode($this->product_attributes))) return $result . ($this->extend_attributes ? $this->extend_attributes : "");
        $attributes = json_decode($this->product_attributes);
        foreach($attributes as $attribute) {
            $result = $result."- ".$attribute->attribute_name.": ".$attribute->value." ".$attribute->unittech_name."<br>";
        }
        return $result;
    }

    public function getAttributeExcelAttribute($value)
    {
        $result = 'Thương hiệu: '. $this->brand_name . '<br>Xuất xứ: '.$this->origin_name . '<br>';
        if (!$this->product_attributes || !count(json_decode($this->product_attributes))) {
            $result = $result . ($this->extend_attributes ? $this->extend_attributes : "");
        } else {
            $attributes = json_decode($this->product_attributes);
            foreach($attributes as $attribute) {
                $result = $result."- ".$attribute->attribute_name.": ".$attribute->value." ".$attribute->unittech_name."<br>";
            }
        }
        return excelSafe($result);
    }

    public function getAttributeDocxAttribute($value)
    {
        $result = '';
        if (!$this->product_attributes) return "";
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

    public function getNetPriceAttribute() {
        return round($this->quantity * $this->adjusted_price * (100 - $this->sale_max_percent) / 100);
    }

    public function getNetPriceLiquidationAttribute() {

        return round($this->quantity * $this->adjusted_price * (100 - $this->liquidation_sale_max_percent) / 100);
    }

    public function getGuaranteeDataAttribute($value) {
        if ($this->guarantee && $this->guarantee_type) return $this->guarantee." ".$this->guarantee_map[$this->guarantee_type];
        return '';
    }

    public function getLastestExportPriceAttribute() {
        $product_unit = ProductUnit::where('product_id', $this->product_id)->where('unit_id', $this->unit_id)->firstOrFail();
        return $this->real_product->lastest_export_price * $product_unit->unit_coefficient;
    }

	public function getDataForAnnexEdit() {
        $product = $this->product;
        $result = $product->data;
        foreach ($this->toArray() as $key => $value) {
            if (!isset($result[$key])) $result[$key] = $value;
        }
        return $result;
    }
}
