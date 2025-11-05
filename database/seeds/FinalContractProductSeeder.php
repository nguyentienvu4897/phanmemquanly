<?php

use Illuminate\Database\Seeder;
use App\Model\Sale\RootContractProduct;
use App\Model\Sale\ContractProduct;

class FinalContractProductSeeder extends Seeder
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
            $contract_products = ContractProduct::all();
			RootContractProduct::query()->delete();
            foreach($contract_products as $item) {
				if ($item->contract->type != 3) {
					if ($item->adjusted_price * $item->quantity != $item->total_amount) {
						$item->total_amount = $item->adjusted_price * $item->quantity;
					}
				} else {
					if ($item->quantity == 0) {
						$item->quantity = 1;
						$item->total_amount = $item->adjusted_price;
					} else if ($item->adjusted_price * $item->quantity != $item->total_amount) {
						$item->adjusted_price = round($item->total_amount / $item->quantity);
					}
				}
				$item->root_quantity = $item->quantity;
				$item->save();
                $root_product = new RootContractProduct();
                $root_product->product_name = $item->product_name;
                $root_product->avatar = $item->avatar;
                $root_product->model_name = $item->model_name;
                $root_product->model_id = $item->model_id;
                $root_product->product_attributes = $item->product_attributes;
                $root_product->product_videos = $item->product_videos;
                $root_product->product_galleries = $item->product_galleries;
                $root_product->extend_attributes = $item->extend_attributes;
                $root_product->standard_accessories = $item->standard_accessories;
                $root_product->unit_id = $item->unit_id;
                $root_product->unit_name = $item->unit_name;
                $root_product->quantity = $item->quantity;
                $root_product->price = $item->price;
                $root_product->adjusted_price = $item->adjusted_price;
                $root_product->total_amount = $item->total_amount;
                $root_product->extra_cost = $item->extra_cost;
                $root_product->product_id = $item->product_id;
                $root_product->contract_id = $item->contract_id;
                $root_product->product_type = $item->product_type;
                $root_product->code = $item->code;
                $root_product->brand_id = $item->brand_id;
                $root_product->manufacture_id = $item->manufacture_id;
                $root_product->origin_id = $item->origin_id;
                $root_product->brand_name = $item->brand_name;
                $root_product->manufacture_name = $item->manufacture_name;
                $root_product->origin_name = $item->origin_name;
                $root_product->group_id = $item->group_id;
                $root_product->norm = $item->norm;
                $root_product->guarantee = $item->guarantee;
                $root_product->guarantee_type = $item->guarantee_type;
                $root_product->sale_max_percent = $item->sale_max_percent;
                $root_product->unit_coefficient = $item->unit_coefficient;
                $root_product->save();
            }
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}
