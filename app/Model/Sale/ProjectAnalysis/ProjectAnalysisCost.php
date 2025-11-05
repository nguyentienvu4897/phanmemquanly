<?php

namespace App\Model\Sale\ProjectAnalysis;

use Illuminate\Database\Eloquent\Model;

class ProjectAnalysisCost extends Model
{
    protected $fillable = [
        'parent_id',
        'cost_id',
        'name',
        'discount',
        'value_before_vat',
        'vat_percent',
        'vat_cost',
        'revenue_calculation',
        'value_after_vat',
        'note',
        'supplier_id',
        'price',
        'value_discount',
        'value_extra'
    ];
}
