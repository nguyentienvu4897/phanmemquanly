<?php

namespace App\Model\Common;

use Illuminate\Database\Eloquent\Model;

class Ward extends Model
{
    public function hamlets() {
        return $this->hasMany('App\Model\Common\Hamlet','ward_id','id');
    }

    public function district()
    {
        return $this->belongsTo('App\Model\Common\District','district_id','id');
    }

    public static function getForSelect() {
        return self::select(['id', 'name', 'district_id'])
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
