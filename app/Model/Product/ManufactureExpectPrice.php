<?php

namespace App\Model\Product;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Product;
use \Carbon\Carbon;
use Auth;

class ManufactureExpectPrice extends BaseModel
{
    public function except_products() {
        return $this->belongsToMany('App\Product', 'App\Model\Product\ManufactureExpectPriceExceptProduct', 'manufacture_expect_price_id', 'product_id');
    }

    public function manufacture() {
        return $this->belongsTo( 'App\Model\Product\Manufacture', 'manufacture_id', 'id' );
    }

    public function types() {
        return $this->hasMany('App\Model\Product\ManufactureExpectPriceType', 'manufacture_expect_price_id', 'id');
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create' => withInfo(),
            'manufacture' => function($q) {
                $q->select(['id', 'name']);
            },
        ]);

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->manufacture)) {
            $result = $result->where('manufacture_id', $request->manufacture);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public function syncTypes($types) {
        ManufactureExpectPriceType::where('manufacture_expect_price_id', $this->id)->delete();
        foreach($types as $type) {
            $t = new ManufactureExpectPriceType();
            $t->manufacture_expect_price_id = $this->id;
            $t->price_type_id = $type['price_type_id'];
            $t->change = $type['change'];
            $t->sale_max_percent = isset($type['sale_max_percent']) ? $type['sale_max_percent'] : 0;
            $t->save();
        }
    }

    public function findByType($type) {
        foreach($this->types as $t) {
            if ($t->price_type_id == $type) return $t;
        }
    }

    public function updateProducts() {
        $except = ManufactureExpectPriceExceptProduct::where('manufacture_expect_price_id', $this->id)->pluck('product_id')->toArray();
        $products = Product::where('status', 1)
            ->where('manufacture_id', $this->manufacture_id)
            ->whereNotIn('id', $except)
            ->get();
        foreach($products as $product) {
            $version_data = Product::getDataForVersion($product->id);
            $version = ProductVersion::create([
                'time' => Carbon::now(),
                'product_id' => $product->id,
                'product_data'=> json_encode($version_data),
                'created_by' => Auth::user()->id
            ]);

            $unit_old = $product->units_for_history;
            foreach($product->units as $unit) {
                foreach($unit->prices as $price) {
					$type = $this->findByType($price->price_type_id);
                    if (!$type) continue;
                    ProductExpectedPrice::where('unit_price_id', $price->id)
                        ->where('effect_date', '>', date('Y-m-d'))
                        ->delete();

					$expected_price = new ProductExpectedPrice();
					$expected_price->unit_price_id = $price->id;
					$expected_price->price = round($price->price * (100 + $type->change) / 100 / 100) * 100;
					$expected_price->coefficient = $price->coefficient;
					$expected_price->sale_max_percent = $type->sale_max_percent;
					$expected_price->effect_date = $this->effect_date;
					$expected_price->status = 2;
					$expected_price->save();
                }
            }
            $unit_new = $product->units_for_history;

            if(json_encode($unit_old) != json_encode($unit_new)){
                $product->createHistoryRecord($version->id, 'units', json_encode($unit_old), json_encode($unit_new));
            }

            $saveHistory = ProductHistory::where('product_version_id', $version->id)->get();
            if (count($saveHistory) == 0) {
                $version->delete();
            }
        }
    }
}
