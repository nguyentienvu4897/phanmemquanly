<?php

namespace App\Model\Sale\Firm\Contract;

use Illuminate\Database\Eloquent\Model;
use App\Model\Warehouse\ProductExportRequestDetail;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\WarehouseExportRequestDetail;
use App\Model\Warehouse\WarehouseExportRequest;

class FirmContractInformationOrder extends Model
{

    protected $fillable = [
      'id', 'firm_contract_id', 'is_patient', 'patient_name', 'patient_gender', 'patient_mobile', 'patient_birthday', 'patient_order_date', 'patient_delivery_date', 'job_application_file', 'medicals', 'patient_note', 'tooth_color_id',
        'color_guide', 'tooth_pulp_color_id', 'fake_gum_color_id', 'desired_dental', 'color_id', 'open_biting', 'roars', 'patient_address'
    ];

    public function brand() {
        return $this->belongsTo( 'App\Model\Product\Brand', 'brand_id', 'id' );
    }

    public function origin() {
        return $this->belongsTo( 'App\Model\Product\Origin', 'origin_id', 'id' );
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

    public function getDataForEditAttribute($value) {
        $product = $this->product;
        $result = $product->data;
        foreach ($this->toArray() as $key => $value) {
            if (!isset($result[$key])) $result[$key] = $value;
        }
        return $result;
    }

}