<?php

namespace App\Model\Common;

use Illuminate\Database\Eloquent\Model;

class Province extends Model
{
    protected $table = 'provinces';

    public function districts() {
        return $this->hasMany('App\Model\Common\District','province_id','id');
    }

    public function nation()
    {
        return $this->belongsTo('App\Model\Common\Nation','nation_id','id');
    }

    public function area()
    {
        return $this->belongsTo('App\Model\Common\Area','area_id','id');
    }

    public static function getForSelect() {
        return self::where('nation_id', 1)
            ->select(['id', 'name'])
            ->orderBy('name', 'ASC')
            ->get();
    }

    public static function getForAllSelect() {
        return self::where('status', 1)
            ->select(['id', 'name', 'nation_id'])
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
