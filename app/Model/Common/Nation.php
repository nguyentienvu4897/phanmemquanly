<?php

namespace App\Model\Common;

use Illuminate\Database\Eloquent\Model;

class Nation extends Model
{
//    Hàm relation giữa Quốc gia và Tỉnh
    public function provinces() {
        return $this->hasMany('App\Model\Common\Province','nation_id','id');
    }

    public static function getForSelect() {
        return self::where('status', 1)->orderBy('name', 'ASC')->get();
    }

    public function setNameAttribute($value)
    {
        // Chuẩn hóa tên sang NFC (ký tự ghép sẵn) != NFD (ký tự cơ bản kết hợp với các dấu)
        $normalized = \Normalizer::normalize($value, \Normalizer::FORM_C);
        $this->attributes['name'] = $normalized;
    }
}
