<?php

namespace App\Model\Sale;

use Illuminate\Database\Eloquent\Model;

class ProjectContractGroup extends Model
{
    protected $fillable = [
        'parent_id',
        'total_cost',
        'total_extra_cost',
        'cost_after_extra',
        'sale_invoice',
        'cost_after_sale',
        'cost_before_vat',
        'vat_percent',
        'vat_cost',
        'cost_after_vat'
    ];

    public function products () {
        return $this->hasMany(ProjectContractGroupProduct::class, 'parent_id', 'id');
    }

    public function parent() {
        return $this->belongsTo(ProjectContract::class, 'parent_id', 'id');
    }

}
