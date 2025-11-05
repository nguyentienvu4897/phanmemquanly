<?php

namespace App\Model\Common;

use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    public function wards() {
        return $this->hasMany('App\Model\Common\Ward','district_id','id');
    }

    public function province()
    {
        return $this->belongsTo('App\Model\Common\Province','province_id','id');
    }

    public static function getForSelect() {
        return self::select(['id', 'name', 'province_id'])
            ->orderBy('name', 'ASC')
            ->get();
    }

    public function setNameAttribute($value)
    {
        // Chuẩn hóa tên sang NFC (ký tự ghép sẵn) != NFD (ký tự cơ bản kết hợp với các dấu)
        $normalized = \Normalizer::normalize($value, \Normalizer::FORM_C);
        $this->attributes['name'] = $normalized;
    }
}
