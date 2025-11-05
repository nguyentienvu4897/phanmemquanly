<?php

namespace App\Model\Sale;
use Illuminate\Database\Eloquent\Model;
use App\Product;

class QuotationTemplateProduct extends Model
{
    protected $guarantee_map = [
        "ngay" => "ngày",
        "thang" => "tháng",
        "nam" => "năm",
    ];

    public function product() {
        return $this->belongsTo(Product::class, 'product_id', 'id' );
    }

    public function unit() {
        return $this->belongsTo( 'App\Model\Product\Unit', 'unit_id', 'id' );
    }

    public function getGuaranteeDataAttribute($value) {
        if (!empty($this->product->guarantee) && !empty($this->product->guarantee_type)) return $this->product->guarantee." ".$this->guarantee_map[$this->product->guarantee_type];
        return '';
    }

    public function getAttributeAttribute($value)
    {
        $result = '
            Thương hiệu: '. $this->product->brand->name . '<br>
            Xuất xứ: '.$this->product->origin->name . '<br>'.$this->product->attributes_for_print;
        return $result;
    }

}
