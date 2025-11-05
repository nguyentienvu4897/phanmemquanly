<?php

namespace App\Model\Sale;
use Illuminate\Database\Eloquent\Model;
use App\Model\Product\Unit;
use App\Product;
use App\Model\Product\ProductModel;

class ComboCampaignCheckpointGroup extends Model
{

    public static function boot() {
        parent::boot();

        static::deleting(function($object) { // before delete() method call this
            $object->options->map(function ($object) {
                $object->delete();
            });
        });
    }

    public function options() {
        return $this->hasMany(ComboCampaignCheckpointGroupOption::class, 'parent_id', 'id');
    }

    public function syncOptions($options) {
        foreach($options as $option) {
            $o = new ComboCampaignCheckpointGroupOption();
            $o->parent_id = $this->id;
            $o->save();
            $o->syncProducts($option['products']);
        }
    }

    public function selfRemove() {
        foreach($this->options as $o) {
            $o->selfRemove();
        }
        $this->delete();
    }
}
