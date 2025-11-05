<?php

namespace App\Model\Sale;
use Illuminate\Database\Eloquent\Model;
use App\Model\Product\Unit;
use App\Product;
use App\Model\Product\ProductModel;

class PromoCampaignProductCheckpointGroup extends Model
{
    public function options() {
        return $this->hasMany('App\Model\Sale\PromoCampaignProductCheckpointGroupOption', 'parent_id', 'id');
    }

    public function syncOptions($options) {
        foreach($options as $option) {
            $product = Product::where('id', $option['product_id'])->select(['id', 'name', 'model_id', 'code'])->firstOrFail();
            $model = ProductModel::where('id', $product->model_id)->select(['id', 'name'])->firstOrFail();
            $unit = Unit::where('id', $option['unit_id'])->select(['id', 'name'])->firstOrFail();
            $unit_coefficient = Product::getUnitCoefficient($option['product_id'], $option['unit_id']);
            $o = new PromoCampaignProductCheckpointGroupOption();
            $o->parent_id = $this->id;
            $o->product_id = $option['product_id'];
            $o->product_name = $product->name;
            $o->model_id = $product->model_id;
            $o->model_name = $model->name;
            $o->code = $product->code;
            $o->unit_id = $option['unit_id'];
            $o->unit_name = $unit->name;
            $o->qty = $option['qty'];
            $o->unit_coefficient = $unit_coefficient;
            $o->base_unit_qty = $option['qty'] * $unit_coefficient;
            $o->save();
        }
    }

    public function selfRemove() {
        foreach($this->options as $o) {
            $o->delete();
        }
        $this->delete();
    }
}
