<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;
use App\Model\Sale\PromoCampaignProductCheckpointGroupOption;
use DB;

class ProductExportRequestComboProduct extends Model
{
    public function parent () {
        return $this->belongsTo('App\Model\Warehouse\ProductExportRequestCombo', 'parent_id','id');
    }
}
