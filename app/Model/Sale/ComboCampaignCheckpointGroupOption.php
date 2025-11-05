<?php

namespace App\Model\Sale;
use Illuminate\Database\Eloquent\Model;
use App\Model\Product\Unit;
use App\Product;
use App\Model\Product\ProductModel;

class ComboCampaignCheckpointGroupOption extends Model
{

    public static function boot() {
        parent::boot();

        static::deleting(function($object) { // before delete() method call this
            $object->products()->delete();
        });
    }

    public function products() {
        return $this->hasMany('App\Model\Sale\ComboCampaignCheckpointGroupOptionProduct', 'parent_id', 'id');
    }

    public function syncProducts($products) {
        foreach($products as $pro) {
            $product = Product::where('id', $pro['product_id'])->select(['id', 'name', 'model_id', 'code'])->firstOrFail();
            $model = ProductModel::where('id', $product->model_id)->select(['id', 'name'])->firstOrFail();
            $unit = Unit::where('id', $pro['unit_id'])->select(['id', 'name'])->firstOrFail();
            $unit_coefficient = Product::getUnitCoefficient($pro['product_id'], $pro['unit_id']);
            $p = new ComboCampaignCheckpointGroupOptionProduct();
            $p->parent_id = $this->id;
            $p->product_id = $pro['product_id'];
            $p->product_name = $product->name;
            $p->model_id = $product->model_id;
            $p->model_name = $model->name;
            $p->code = $product->code;
            $p->unit_id = $pro['unit_id'];
            $p->unit_name = $unit->name;
            $p->qty = $pro['qty'];
            $p->max_qty = empty($pro['max_qty']) ? 0 : $pro['max_qty'];
            $p->note = empty($pro['note']) ? null : $pro['note'];
            $p->unit_coefficient = $unit_coefficient;
            $p->base_unit_qty = $pro['qty'] * $unit_coefficient;
            $p->save();
        }
    }

    public function selfRemove() {
        foreach($this->products as $p) {
            $p->delete();
        }
        $this->delete();
    }

}
