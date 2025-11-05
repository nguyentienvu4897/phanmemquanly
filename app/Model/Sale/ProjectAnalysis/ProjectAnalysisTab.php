<?php

namespace App\Model\Sale\ProjectAnalysis;

use App\Model\Sale\QuotationTemplate;
use Illuminate\Database\Eloquent\Model;
use App\Product;
use App\Model\Product\TmpProduct;
use App\Model\Product\Unit;

class ProjectAnalysisTab extends Model
{
    protected $fillable = [
        'parent_id',
        'name',
        'supplier_name',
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
        return $this->hasMany(ProjectAnalysisTabProduct::class, 'parent_id', 'id');
    }

    public function parent() {
        return $this->belongsTo(ProjectAnalysis::class, 'parent_id', 'id');
    }

	public function quotation_template() {
        return $this->belongsTo(QuotationTemplate::class, 'quotation_template_id', 'id');
    }
}
