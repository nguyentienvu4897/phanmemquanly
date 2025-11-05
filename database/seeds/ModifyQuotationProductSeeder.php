<?php

use Illuminate\Database\Seeder;
use App\Model\Product\Unit;
use App\Model\Product\Brand;
use App\Model\Product\Manufacture;
use App\Model\Product\Origin;
use App\Product;
use App\Model\Product\TmpProduct;
use App\Model\Sale\QuotationProduct;

class ModifyQuotationProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $products = QuotationProduct::with(['real_product', 'tmp_product', 'unit', 'brand', 'origin', 'manufacture'])->get();
        foreach ($products as $p) {
            $p->model_id = $p->product->model_id;
            $p->unit_name = $p->unit->name;
            $p->brand_name = $p->brand->name;
            $p->origin_name = $p->origin->name;
            $p->manufacture_name = $p->manufacture->name;
            $p->save();
        }
    }
}
