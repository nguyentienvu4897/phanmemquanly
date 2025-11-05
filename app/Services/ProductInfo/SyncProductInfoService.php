<?php
namespace App\Services\ProductInfo;

use App\Model\Product\Attribute;
use App\Model\Product\AttributeProduct;
use App\Model\Product\Brand;
use App\Model\Product\Group;
use App\Model\Product\Manufacture;
use App\Model\Product\Origin;
use App\Model\Product\ProductGallery;
use App\Model\Product\ProductModel;
use App\Model\Product\ProductUnit;
use App\Model\Product\ProductUnitPrice;
use App\Model\Product\Unit;
use App\Model\Product\Unittech;
use App\Product;
use Illuminate\Database\Eloquent\Model;

class SyncProductInfoService {
    // đồng bộ hồ sơ hàng hóa sang bảng products
    // check nếu hàng hóa có tên và model đã tồn tại thì k đồng bộ
    public function sync($productInfo, $productInfosRequest) {
        $model = ProductModel::query()->where('name', $productInfo->model->name)->first();

        $product = Product::query()->where([
            'name' => $productInfo->name,
            'model_id' => $model->id
        ])->first();

        if(! $product) {

            // check các thông tin danh mục
            $productInfo = $this->checkInfoExists($productInfo);

            // một số danh mục đã đồng bộ xong,đổi lại các id của product_info thành các id danh mục mới thêm
            /** @var Product $product */
            $product = new Product();
            $product->name = $productInfo->name;
            $product->common_name = $productInfo->common_name;
            $product->english_name = $productInfo->english_name;
//        $product->barcode = $request->barcode;
            $product->status = Product::CHO_NHAP_THONG_TIN_BAN_HANG;
            $product->product_type = $productInfo->product_type;
            $product->model_id = $productInfo->model_id;
            $product->code = randomString(20);
            $product->brand_id = $productInfo->brand_id;
            $product->manufacture_id = $productInfo->manufacture_id;
            $product->origin_id = $productInfo->origin_id;
            $product->group_id = $productInfo->group_id;
            $product->company_id = $productInfo->company_id;
            $product->product_attributes = $productInfo->product_attributes;
            $product->norm = $productInfo->norm;
            $product->promotion = $productInfo->promotion;
            $product->need_environment_tax = $productInfo->need_environment_tax;
            $product->environment_tax_coefficient = $productInfo->environment_tax_coefficient;
            $product->avatar = $productInfo->avatar;
            $product->note = $productInfo->note;
            $product->product_cate = $productInfosRequest['product_cate'];
            $product->customs_name = $productInfo->customs_name;
            $product->hs_code = $productInfo->hs_code;
            $product->import_tax = $productInfo->import_tax;
            $product->min_buy_qty = $productInfo->min_buy_qty;
            $product->min_stock_qty = $productInfo->min_stock_qty;
            $product->standard_accessories = $productInfo->standard_accessories;
            $product->rate_liquidation = $productInfo->rate_liquidation;
            $product->weight = $productInfo->weight;
            $product->size = $productInfo->size;
            $product->tmp_product_id = null;
            $product->vat_percent = $productInfo->vat_percent;
            $product->save();

            $product->generateCode();

            $product->suppliers()->sync($productInfo->suppliers);

//            $product->syncVideos($productInfo->videos);

            $product->syncAccessories($productInfo->accessories);

            $product->syncInstallAccessories($productInfo->install_accessories);
            $product->syncRepairAccessories($productInfo->repair_accessories);
            $product->syncRecipeProducts($productInfo->recipe_products);
            $product->syncTechAttachments($productInfo->tech_attachments);

            $product->groupsUse()->sync($productInfo->group_ids_use);

            $product->productsUse()->sync($productInfo->product_ids_use);

            $productInfo->vehicle_manufact_ids = $productInfo->vehicleManufacts()->pluck('productinfoable_id')->toArray();
            $productInfo->vehicle_brand_ids = $productInfo->vehicleBrands()->pluck('productinfoable_id')->toArray();
            $productInfo->vehicle_model_ids = $productInfo->vehicleModels()->pluck('productinfoable_id')->toArray();
            $productInfo->vehicle_life_ids = $productInfo->vehicleLifes()->pluck('productinfoable_id')->toArray();

            // trả về vehicle_models (gắn thêm vehicle_life_ids vào từng model)
            $productInfo->vehicle_models = $productInfo->getModelLifes();

            $product->vehicleManufacts()->sync($productInfo->vehicle_manufact_ids);
            $product->vehicleBrands()->sync($productInfo->vehicle_brand_ids);
            $product->vehicleModels()->sync($productInfo->vehicle_model_ids);

            if(@$productInfo->vehicle_models) {
                $product->syncVehicleModelLife($productInfo->vehicle_models);
            }

            $product_attributes = [];


            if ($productInfo->attributes->count()) {
                foreach ($productInfo->attributes as $item) {
                    $product_attribute = [
                        'product_id' => $product->id,
                        'attribute_id' => $item['attribute_id'],
                        'unittech_id' => $item['unittech_id'],
                        'value' => $item['value'],
                        'need_print' => $item['need_print'],
                        'created_by' => auth()->user()->id
                    ];

                    array_push($product_attributes, $product_attribute);

                }


                AttributeProduct::insert($product_attributes);
            }


            $galleries = [];
            if ($productInfo->galleries != null) {
                foreach ($productInfo->galleries as $item) {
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

            foreach($productInfo->units as $u) {
                $unit = new ProductUnit();
                $unit->product_id = $product->id;
                $unit->unit_id = $u['unit_id'];
                $unit->unit_coefficient = $u['unit_coefficient'];
                $unit->is_base = $u['is_base'] ;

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

        }

        return $product;
    }


    public function checkInfoExists($productInfo) {
        // model
        $model = ProductModel::query()->where('name', $productInfo->model->name)->first();
        // thương hiệu
        $brand = Brand::query()->where('name', $productInfo->brand->name)
            ->first();
        // xuất xứ
        $origin = Origin::query()->where('name', $productInfo->origin->name)->first();
        // hãng sản xuất
        $manu = Manufacture::query()->where('name', $productInfo->manufacture->name)
            ->where('code', $productInfo->manufacture->code)
            ->first();
        // group
        $group = Group::query()->where('name', $productInfo->group->name)->first();


        $productInfo->model_id = $model->id;
        $productInfo->brand_id = $brand->id;
        $productInfo->origin_id = $origin->id;
        $productInfo->manufacture_id = $manu->id;
        $productInfo->group_id = $group->id;

        $units = $productInfo->units;
        $productInfo->units_map = $productInfo->units;

        $productInfo->units = collect([]);
        foreach ($units as $u) {
            $unit = Unit::query()->where('name', $u->unit->name)
                ->first();

            $unit_array = [
                'unit_id' => $unit->id,
                'unit_coefficient' => $u['unit_coefficient'],
                'is_base' => $u['is_base'],
            ];

            $productInfo->units->push($unit_array);


        }

        $productInfo->units_map = $productInfo->units_map->map(function ($uni) {
            $unit = Unit::query()->where('name', $uni->unit->name)
                ->first();
            $uni->unit_id = $unit->id;
            $uni->unit_map = $unit;

            return $uni;
        });

        $attributeInfos = $productInfo->attributes;
        $productInfo->attributes_map = $productInfo->attributes;
        $productInfo->attributes = collect([]);

        foreach ($attributeInfos as $attributeInfo) {
            $attribute = Attribute::query()->where('name', $attributeInfo->attribute->name)->first();
            $unittech  = Unittech::query()->where('name', $attributeInfo->unittech->name)->first();

            $attribute_array = [
                'name' => $attribute->name,
                'attribute_id' => $attribute->id,
                'unittech_id' => $unittech->id,
                'value' => $attributeInfo->value,
                'need_print' => $attributeInfo->need_print,
            ];

            $productInfo->attributes->push($attribute_array);
        }

        $productInfo->attributes_map = $productInfo->attributes_map->map(function ($attr) {
            $attribute = Attribute::query()->where('name', $attr->attribute->name)->first();
            $unittech = Unittech::query()->where('name', $attr->unittech->name)->first();
            $attr->unittech_id = $unittech->id;
            $attr->id = $attribute->id;

            return $attr;
        });



        return $productInfo;
    }

}
