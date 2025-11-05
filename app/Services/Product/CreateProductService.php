<?php
namespace App\Services\Product;

use App\Model\Accounting\CompanyCost;
use App\Model\Accounting\Cost;
use App\Model\Product\AttributeProduct;
use App\Model\Product\Brand;
use App\Model\Product\Manufacture;
use App\Model\Product\Origin;
use App\Model\Product\ProductExpectedPrice;
use App\Model\Product\ProductGallery;
use App\Model\Product\ProductInfoUnit;
use App\Model\Product\ProductModel;
use App\Model\Product\ProductUnit;
use App\Model\Product\ProductUnitPrice;
use App\Model\Product\Unit;
use App\Model\Sale\Service;
use App\Product;

class CreateProductService {
    public function create1($request) {
        /** @var Product $product */
        $product = new Product();
        $product->name = $request->name;
        $product->common_name = $request->common_name;
        $product->english_name = $request->english_name;
//        $product->barcode = $request->barcode;
        $product->status = $request->status;
        $product->product_type = $request->product_type;
        $product->model_id = $request->model_id;
        $product->code = randomString(20);
//        $product->guarantee = $request->guarantee;
//        $product->guarantee_type = $request->guarantee_type ?: 'thang';
        $product->brand_id = $request->brand_id;
//        $product->barcode_id = $request->barcode_id;
        $product->manufacture_id = $request->manufacture_id;
        $product->origin_id = $request->origin_id;
        $product->group_id = $request->group_id;
        $product->company_id = $request->company_id;
        $product->product_attributes = $request->product_attributes;
        $product->norm = $request->norm;
        $product->promotion = $request->promotion == 'true' ? 1 : 0;
        $product->need_environment_tax = $request->need_environment_tax == 'true' ? 1 : 0;
        $product->environment_tax_coefficient = $request->environment_tax_coefficient ? $request->environment_tax_coefficient : 1;
        $product->avatar = $request->avatar;
        $product->note = $request->note;
        $product->product_cate = $request->product_cate;
        $product->customs_name = $request->customs_name;
        $product->hs_code = $request->hs_code;
        $product->import_tax = $request->import_tax;
        $product->min_buy_qty = $request->min_buy_qty;
        $product->min_stock_qty = $request->min_stock_qty ? $request->min_stock_qty : 0;
        $product->standard_accessories = $request->standard_accessories;
        $product->rate_liquidation = $request->rate_liquidation;
        $product->weight = $request->weight;
        $product->size = $request->size;
        $product->tmp_product_id = null;
        $product->vat_percent = $request->vat_percent;
        $product->save();

        $product->generateCode();

        $product->suppliers()->sync($request->suppliers);
        $product->syncVideos($request->videos);
        $product->syncAccessories($request->accessories);
        $product->syncInstallAccessories($request->install_accessories);
        $product->syncRepairAccessories($request->repair_accessories);
        $product->syncRecipeProducts($request->recipe_products);
        $product->syncTechAttachments($request->tech_attachments);
        $product->groupsUse()->sync($request->group_ids_use);
        $product->productsUse()->sync($request->product_ids_use);
        $product->vehicleManufacts()->sync($request->vehicle_manufact_ids);
        $product->vehicleBrands()->sync($request->vehicle_brand_ids);
        $product->vehicleModels()->sync($request->vehicle_model_ids);

        if(@$request->vehicle_models) {
            $product->syncVehicleModelLife($request->vehicle_models);
        }

        $product_attributes = [];
        if ($request->attribute) {
            foreach ($request->attribute as $item) {
                if (isset($item['require']) && $item['require'] === 'true') {

                    $product_attribute = [
                        'product_id' => $product->id,
                        'attribute_id' => $item['attribute_id'],
                        'unittech_id' => $item['unittech_id'],
                        'value' => $item['value'],
                        'need_print' => isset($item['need_print']) && $item['need_print'] === 'true',
                        'created_by' => auth()->user()->id
                    ];
                    array_push($product_attributes, $product_attribute);
                }
            }

            AttributeProduct::insert($product_attributes);
        }

        $galleries = [];
        if ($request->galleries != null) {
            foreach ($request->galleries as $item) {
                $gallery = [
                    'product_id' => $product->id,
                    'name' => '',
                    'status' => 1,
                    'url' => $item,
                    'created_by' => Auth::user()->id
                ];
                array_push($galleries, $gallery);
            }
            ProductGallery::insert($galleries);
        }

        foreach($request->units as $u) {
            $unit = new ProductUnit();
            $unit->product_id = $product->id;
            $unit->unit_id = $u['unit_id'];
            $unit->unit_coefficient = $u['unit_coefficient'];
            $unit->is_base = $u['is_base'];
            $unit->save();

            $prices = [
                [
                    'price_type_id' => 1,
                    'price' => 1,
                    'coefficient' => 0,
                    'sale_max_percent' => 0,
                ],
                [
                    'price_type_id' => 2,
                    'price' => 1,
                    'coefficient' => 0,
                    'sale_max_percent' => 0,
                ],
                [
                    'price_type_id' => 3,
                    'price' => 1,
                    'coefficient' => 0,
                    'sale_max_percent' => 0,
                ],
                [
                    'price_type_id' => 4,
                    'price' => 1,
                    'coefficient' => 0,
                    'sale_max_percent' => 0,
                ]

            ];

            foreach ($prices as $p) {
                $price = new ProductUnitPrice();
                $price->price_type_id = $p['price_type_id'];
                $price->product_unit_id = $unit->id;
                $price->price = $p['price'];
                $price->coefficient = $p['coefficient'];
                $price->sale_max_percent = isset($p['sale_max_percent']) ? $p['sale_max_percent'] : 0;
                $price->save();

            }
        }

        return $product;
    }

    public function create2($request) {

    }

    public function create3($product, $request) {
        foreach($request->units as $u) {
            if (isset($u['id'])) {
                $unit = ProductUnit::findOrFail($u['id']);
            } else {
                $unit = new ProductUnit();
                $unit->product_id = $product->id;
                $unit->unit_id = $u['unit_id'];
                $unit->unit_coefficient = $u['unit_coefficient'];
                $unit->is_base = false;
            }
            // if (isset($u['id'])) {
            //     $unit = ProductUnit::findOrFail($u['id']);
            // } else {
            //     $unit = new ProductUnit();
            //     $unit->product_id = $product->id;
            //     $unit->is_base = false;
            // }
            // $unit->unit_id = $u['unit_id'];
            // $unit->unit_coefficient = $u['unit_coefficient'];
            $unit->cost_price = $u['cost_price'];
            $unit->buy_price = setDefault($u, 'buy_price');
            $unit->sale_max_percent_coefficient = $u['sale_max_percent_coefficient'];
            $unit->liquidation_sale_max_percent = $u['liquidation_sale_max_percent'] ?? 0;
            $unit->according_base_price = isset($u['according_base_price']) && $u['according_base_price'] == 'true' ? 1 : 0;
            $unit->save();
            foreach($u['prices'] as $p) {
                $price = ProductUnitPrice::where('price_type_id', $p['price_type_id'])
                    ->where('product_unit_id', $unit->id)
                    ->first();
                if (!$price) $price = new ProductUnitPrice();
                $price->price_type_id = $p['price_type_id'];
                $price->product_unit_id = $unit->id;
                $price->price = $p['price'];
                $price->coefficient = $p['coefficient'];
                $price->sale_max_percent = $p['sale_max_percent'] ?? 0;
                $price->save();

                if (isset($p['expected_prices'])) {
                    $exists = array_filter(array_map("getId", $p['expected_prices']));
                    ProductExpectedPrice::where('unit_price_id', $price->id)
                        ->whereNotIn('id', $exists)
                        ->where('effect_date', '>', date('Y-m-d'))
                        ->delete();
                    foreach($p['expected_prices'] as $e) {
                        $expected_price = new ProductExpectedPrice();
                        if (isset($e['id'])) {
                            $expected_price = ProductExpectedPrice::find($e['id']);
                        }
                        if (!$expected_price) $expected_price = new ProductExpectedPrice();;
                        $expected_price->unit_price_id = $price->id;
                        $expected_price->price = $e['price'];
                        $expected_price->coefficient = $e['coefficient'];
                        $expected_price->sale_max_percent = $e['sale_max_percent'] ?? 0;
                        $expected_price->effect_date = $e['effect_date'];
                        $expected_price->status = 2;
                        $expected_price->save();
                    }
                } else {
                    ProductExpectedPrice::where('unit_price_id', $price->id)
                        ->where('effect_date', '>', date('Y-m-d'))
                        ->delete();
                }
            }
        }

        $product->status = Product::HOAT_DONG;
        $product->save();
    }


}
