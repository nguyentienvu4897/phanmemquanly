<?php

use Illuminate\Database\Seeder;
use App\Product;
use App\Model\Product\TmpProduct;
use App\Model\Product\ProductModel;

class ProductModelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $products = Product::all();
        foreach ($products as $p) {
            if (!$p->model_id) {
                $model = ProductModel::where('name', $p->model_old)->first();
                if (!$model) {
                    $model = new ProductModel();
                    $model->name = $p->model_old;
                    $model->status = 1;
                    $model->created_by = 13;
                    $model->save();
                }
                $p->model_id = $model->id;
                $p->save();
            }
        }
        $tmp_products = TmpProduct::all();
        foreach ($tmp_products as $p) {
            if (!$p->model_id) {
                $model = ProductModel::where('name', $p->model_old)->first();
                if (!$model) {
                    $model = new ProductModel();
                    $model->name = $p->model_old;
                    $model->status = 1;
                    $model->created_by = 13;
                    $model->save();
                }
                $p->model_id = $model->id;
                $p->save();
            }
        }
    }
}
