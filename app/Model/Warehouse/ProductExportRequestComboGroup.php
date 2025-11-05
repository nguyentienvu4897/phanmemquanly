<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;
use App\Model\Sale\ComboCampaignCheckpointGroupOption;
use DB;

class ProductExportRequestComboGroup extends Model
{
    public function options () {
        return $this->hasMany('App\Model\Warehouse\ProductExportRequestComboGroupOption', 'parent_id','id');
    }

    public function parent () {
        return $this->belongsTo('App\Model\Warehouse\ProductExportRequestCombo', 'parent_id','id');
    }

    public function syncComboOptions($options) {
        foreach($options as $option) {
            $o = new ProductExportRequestComboGroupOption();
            $o->parent_id = $this->id;
            $o->product_export_request_id = $this->product_export_request_id;
            $o->combo_option_id = $option['combo_option_id'];
            $o->is_selected = $this->selected_option == $o->combo_option_id;
            $o->save();

            $o->syncComboProducts($option['products']);
        }
    }
}
