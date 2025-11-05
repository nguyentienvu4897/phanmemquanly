<?php

namespace App\Model\Sale;

use App\Model\Product\Unit;
use Illuminate\Database\Eloquent\Model;

class ServiceMaintain extends Model
{

    protected $fillable = ['service_id','name', 'unit_id', 'quantity'];

    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id', 'id');
    }

    public function maintainLevels()
    {
        return $this->hasMany(ServiceMaintainLevel::class, 'service_maintain_id', 'id');
    }
}
