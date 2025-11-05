<?php

namespace App\Model\Sale;
use Illuminate\Database\Eloquent\Model;
use App\Model\Product\Unit;
use App\Product;

class PromoCampaignProduct extends Model
{
    public function checkpoints() {
        return $this->hasMany('App\Model\Sale\PromoCampaignProductCheckpoint', 'parent_id', 'id');
    }

    public function units() {
        return $this->hasMany('App\Model\Product\ProductUnit', 'product_id', 'product_id');
    }

    public function syncCheckpoints($checkpoints) {
        foreach($checkpoints as $checkpoint) {
            $unit = Unit::where('id', $checkpoint['unit_id'])->select(['id', 'name'])->firstOrFail();
            $unit_coefficient = Product::getUnitCoefficient($this->product_id, $checkpoint['unit_id']);
            $c = new PromoCampaignProductCheckpoint();
            $c->parent_id = $this->id;
            $c->unit_id = $checkpoint['unit_id'];
            $c->unit_name = $unit->name;
            $c->qty = $checkpoint['qty'];
            $c->unit_coefficient = $unit_coefficient;
            $c->base_unit_qty = $checkpoint['qty'] * $unit_coefficient;
            $c->save();
            $c->syncGroups($checkpoint['groups']);
        }
    }

    public function selfRemove() {
        foreach($this->checkpoints as $c) {
            $c->selfRemove();
        }
        $this->delete();
    }
}
