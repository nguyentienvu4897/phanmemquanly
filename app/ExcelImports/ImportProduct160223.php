<?php

namespace App\ExcelImports;

use App\Model\Common\DeliveryContractVehicle;
use App\Model\Common\DeliveryContractVehiclePayload;
use App\Model\Common\DeliveryContractVehiclePayloadRoad;
use App\Model\Common\Road;
use App\Model\Common\VehicleBrand;
use App\Model\Common\VehicleCategory;
use App\Model\Common\VehicleModel;
use App\Model\Common\VehiclePayload;
use App\Model\Product\Brand;
use App\Model\Product\Group;
use App\Model\Product\Manufacture;
use App\Model\Product\Origin;
use App\Model\Product\ProductExpectedPrice;
use App\Model\Product\ProductModel;
use App\Model\Product\ProductUnit;
use App\Model\Product\ProductUnitPrice;
use App\Model\Product\Unit;
use App\Model\Warehouse\Position;
use App\Model\Warehouse\PositionInventoryItem;
use App\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use League\Flysystem\Exception;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Events\AfterSheet;

class ImportProduct160223 implements ToCollection, WithStartRow
{
    protected $start_row = 2;

    protected $object;
    protected $invalidRows;

    function __construct()
    {
    }

    public function collection(Collection $rows)
    {
        DB::beginTransaction();
        try {
            foreach ($rows as $k => $row) {
                $model_name = trim($row[0]);
                $product_name = trim($row[1]);
                $brand_name = trim($row[2]);
                $origin_name = trim($row[3]);
                $manu_name = trim($row[4]);
                $product_type_name = trim($row[5]);
                $product_cate_name = trim($row[6]);
                $group_name = trim($row[7]);
                $unit_name = trim($row[8]);

                // model
                $model = ProductModel::query()->where('name', $model_name)->first();
                // thương hiệu
                $brand = Brand::query()->where('name', $brand_name)->first();
                // xuất xứ
                $origin = Origin::query()->where('name', $origin_name)->first();
                // hãng sản xuất
                $manu = Manufacture::query()->where('name', $manu_name)->first();
                // loại hàng hóa
                $product_type = array_search($product_type_name, Product::PRODUCT_TYPES);
                // loại hàng hóa
                $product_cate = array_search($product_cate_name, Product::PRODUCT_CATES);

                // nhóm hàng hóa
                $group = Group::query()->where('name', $group_name)->first();
                // đơn vị
                $unit = Unit::query()->where('name', $unit_name)->first();


                if (!$manu && !$brand && !$origin && !$product_type && !$group && !$unit && !$product_cate) {
                    $this->invalidRows[] = [
                        'type_error' => 'Dữ liệu không tồn tại',
                        'row' => $k + 1,
                        'details' => ['manu' => $manu,
                            'brand' => $brand,
                            'origin' => $origin,
                            'product_type' => $product_type,
                            'group' => $group,
                            'unit' => $unit],
                    ];

                    continue;
                }

                // nêu tồn tại hãng sx + thương hiêu + xuất xứ + loại hàng + nhóm hàng + đơn vị thì thêm mới hàng hóa
                if ($manu && $brand && $origin && $product_type && $group && $unit && $product_cate) {

                    // nếu chưa có model thì thêm mới
                    if (!$model) {
                        $model = new ProductModel();
                        $model->name = $model_name;
                        $model->status = 1;
                        $model->save();
                    }

                    if (Product::query()->where('name', $product_name)
                        ->where('model_id', $model->id)->first()) {
                        $this->invalidRows[] = [
                            'type_error' => 'Hàng hóa đã tồn tại',
                            'row' => $k + 1,
                            'details' => $product_name,
                        ];

                        continue;
                    }

                    $product = new Product();
                    $product->name = $product_name;
                    $product->status = 1;
                    $product->product_type = $product_type;
                    $product->product_cate = $product_cate;
                    $product->model_id = $model->id;
                    $product->code = randomString(20);
                    $product->brand_id = $brand->id;
                    $product->manufacture_id = $manu->id;
                    $product->origin_id = $origin->id;
                    $product->group_id = $group->id;
                    $product->company_id = auth()->user()->info->company_id;
                    $product->avatar = '/images/noimage.png';
                    $product->save();

                    $product->generateCode();

                    $unitObj = new ProductUnit();
                    $unitObj->product_id = $product->id;
                    $unitObj->unit_id = $unit->id;
                    $unitObj->unit_coefficient = 1;
                    $unitObj->cost_price = 1;
                    $unitObj->buy_price = null;
                    $unitObj->is_base = 1;
                    $unitObj->sale_max_percent_coefficient = 1;
                    $unitObj->liquidation_sale_max_percent = null;
                    $unitObj->save();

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
                        $price->product_unit_id = $unitObj->id;
                        $price->price = $p['price'];
                        $price->coefficient = $p['coefficient'];
                        $price->sale_max_percent = isset($p['sale_max_percent']) ? $p['sale_max_percent'] : 0;
                        $price->save();

                    }

                }


            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            dd($exception->getMessage());
        }
    }

    public function startRow(): int
    {
        return $this->start_row;
    }

    public function getInvalidRows()
    {
        return $this->invalidRows;
    }
}
