<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class UpdateSaleMaxPercentProduct231222 extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::beginTransaction();
        try {
            $manufacture = \App\Model\Product\Manufacture::query()->where('code', 'KOWA')->first();
            if(! $manufacture) {
                return;
            }

            $products = \App\Product::query()->where('manufacture_id', $manufacture->id)->get();
            foreach ($products as $product) {
                foreach ($product->units as $unit) {
                    $prices_can_update = $unit->prices->filter(function ($p) {
                        return $p->sale_max_percent == 11;
                    });

                    if($prices_can_update->count()) {
                        foreach ($prices_can_update as $price) {
                            $price->sale_max_percent = 5;
                            $price->save();
                        }
                    }

                    // cập nhật Định mức đàm phán giá hàng thúc đẩy bán(%) (nếu tính theo giá niêm yết)
                    if($unit->according_base_price) {
                        $price_type_1 = $unit->prices->first(function ($val) {
                            return $val->price_type_id == 1;
                        });

                        $unit->liquidation_sale_max_percent = $price_type_1->sale_max_percent;
                        $unit->save();
                    }
                }
            }

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}
