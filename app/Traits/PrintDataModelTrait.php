<?php

namespace App\Traits;

use App\Model\Common\Company;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Trait PrintDataModelTrait
 * @package Modules\Motels
 * @mixin Model
 */
trait PrintDataModelTrait
{
    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function getDataCommonPrint()
    {
        return [
            'TINH_TP_CTY' => $this->company ? $this->company->name_province : null,
            'QUAN_HUYEN_CTY' => $this->company ?$this->company->name_district : null,
            'PHUONG_XA_CTY' => $this->company ? $this->company->name_ward : null,
            'DUONG_THON_XOM_CTY' => $this->company ? $this->company->name_hamlet : null,
            'NGAY' => Carbon::parse($this->created_at)->day,
            'THANG' => Carbon::parse($this->created_at)->month,
            'NAM' => Carbon::parse($this->created_at)->year
        ];
    }
}
