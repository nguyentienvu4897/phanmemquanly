<?php

namespace App\Model\Tech;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Employee;
use App\Model\Product\Unit;
use App\Product;
use Auth;
use DB;

class InstallSummaryProduct extends Model
{
    public function product() {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function unit() {
        return $this->belongsTo(Unit::class, 'unit_id', 'id');
    }

    public function model() {
        return $this->belongsTo(ProductModel::class, 'model_id', 'id');
    }

    public function checksheet_indexes() {
        return $this->hasMany(InstallSummaryProductChecksheetIndex::class, 'parent_id', 'id');
    }

    public function syncChecksheetIndexes($items) {
        if ($items) {
            foreach ($items as $i) {
                $item = new InstallSummaryProductChecksheetIndex();
                $item->parent_id = $this->id;
                $item->install_summary_id = $this->parent_id;
                $item->checked_date = setDefault($i, 'checked_date');
                $item->product_attributes = setDefault($i, 'product_attributes');
                $item->seri = setDefault($i, 'seri');
                $item->save();
                $item->syncDetails(setDefault($i, 'details'));
            }
        }
    }
}
