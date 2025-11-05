<?php

namespace App\Model\Sale;

use Illuminate\Database\Eloquent\Model;
use Auth;
use \Carbon\Carbon;
use App\Model\Product\Unit;
use App\Model\Product\Brand;
use App\Model\Product\Origin;

class BaseQuotationProduct extends Model
{
    protected $guarantee_map = [
        "ngay" => "ngày",
        "thang" => "tháng",
        "nam" => "năm",
    ];

    public function unit() {
        return $this->belongsTo(Unit::class, 'unit_id', 'id' );
    }

    public function brand() {
        return $this->belongsTo(Brand::class, 'brand_id', 'id' );
    }

    public function origin() {
        return $this->belongsTo(Origin::class, 'origin_id', 'id' );
    }

    public function getAttributeAttribute($value)
    {
        $result = '
            - Thương hiệu: '. $this->brand_name . '<br>
            - Xuất xứ: '.$this->origin_name . '<br>';
        if (!$this->product_attributes || !count(json_decode($this->product_attributes))) return $result . ($this->extend_attributes ? $this->extend_attributes : "");
        $attributes = json_decode($this->product_attributes);
        foreach($attributes as $attribute) {
            $result = $result."- ".$attribute->attribute_name.": ".$attribute->value." ".$attribute->unittech_name."<br>";
        }
        return $result;
    }

    public function getAttributeExcelAttribute($value)
    {
        $result = '- Thương hiệu: '. $this->brand_name . '<br>- Xuất xứ: '.$this->origin_name . '<br>';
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

    public function getAvatarAttribute($value) {
        if ($this->product) return $this->product->thumbnail_print;
    }

    public function getDataForQuotationEdit() {
        $product = $this->product;
        $result = $product->data;
        foreach ($this->toArray() as $key => $value) {
            if (!isset($result[$key])) $result[$key] = $value;
        }
        return $result;
    }

    public function getGuaranteeDataAttribute($value) {
        if (!empty($this->guarantee) && !empty($this->guarantee_type)) return $this->guarantee." ".$this->guarantee_map[$this->guarantee_type];
        return '';
    }
}
