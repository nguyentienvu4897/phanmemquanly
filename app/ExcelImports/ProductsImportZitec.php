<?php
namespace App\ExcelImports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithStartRow;
use \Carbon\Carbon;
use App\Product;
use App\Model\Product\ProductPrice;
use App\Model\Product\Group;
use App\Model\Product\Unit;
use App\Model\Product\Brand;
use App\Model\Product\Origin;
use App\Model\Product\Manufacture;
use App\Model\Product\ProductModel;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use App\ExcelImports\ImportWithImages;
use App\Model\Product\ProductUnit;
use App\Model\Product\ProductUnitPrice;

class ProductsImportZitec implements ToCollection, WithStartRow, WithMultipleSheets
{
    private $import_rows = 0;
    private $skip_rows = 0;
    private $invalid_rows = [];
    protected $start_row = 2;

    public function collection(Collection $rows)
    {
        $product_types = [
            'Máy móc, thiết bị' => 'product',
            'Dụng cụ và thiết bị chuyên dùng' => 'tool_and_device',
            'Dụng cụ cầm tay' => 'tool',
            'Phụ tùng, phụ kiện cho thiết bị' => 'accessories',
            'Phụ tùng ô tô' => 'automotive_parts',
            'Vật tư' => 'supplies',
            'Vật tư làm lốp' => 'tire_making_materials',
            'Dầu nhờn' => 'lubricant',
            'Hóa chất làm sạch' => 'cleaning_chemicals',
            'Hàng hoá làm dịch vụ' => 'service_product',
            'Vật tư hàn' => 'weld_materials',
            'Chờ sửa chữa, lắp ghép' => 'product_wait_build',
            'Răng và phụ kiện' => 'product_tooth_and_accessories',
            'Chỉnh nha và phụ kiện' => 'product_dental_equipment_and_accessories',
        ];
        $guarantee_types = [
            'Tháng' => 'thang',
            'tháng' => 'thang',
            'Năm' => 'nam',
            'năm' => 'nam',
        ];
        foreach ($rows as $index => $row)
        {
            $english_name = trim($row[1]);
            $name = trim($row[2]);
            $model = trim($row[3]);
            $product_type = trim($row[4]);
            $product_group = trim($row[5]);
            $brand = trim($row[6]);
            $origin = trim($row[7]);
            $manufacture = trim($row[8]);
            $guarantee_text = trim($row[10]);
            $unit = trim($row[11]);
            $cost_price = (float) trim($row[12]);
            $coefficient_price_unit = (float) trim($row[13]);
            $price_unit = (float) trim($row[14]);
            $sale_max_percent_unit = (float) trim($row[15]);

            if (empty($name) || empty($model) || empty($product_type) || empty($product_group) || empty($brand) || empty($origin) || empty($manufacture) || empty($unit)) {
                array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Thiếu trường bắt buộc']);
                continue;
            }
            $exist_model = ProductModel::where('name', $model)->first();
            if (!$exist_model) {
                $exist_model = new ProductModel();
                $exist_model->name = $model;
                $exist_model->status = 1;
                $exist_model->created_by = 13;
                $exist_model->save();
            }
            $exist_group = Group::where('name', $product_group)->first();
            if (!$exist_group) {
                array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Nhóm không tồn tại']);

                continue;
            }
            $exist_unit = Unit::where('name', $unit)->first();
            if (!$exist_unit) {
                array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Đơn vị không tồn tại']);

                continue;
            }
            $exist_brand = Brand::where('name', $brand)->first();
            if (!$exist_brand) {
                array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Thương hiệu không tồn tại']);

                continue;
            }
            $exist_manufacture = Manufacture::where('name', $manufacture)->first();
            if (!$exist_manufacture) {
                array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Hãng sản xuất không tồn tại']);

                continue;
            }
            $exist_origin = Origin::where('name', $origin)->first();
            if (!$exist_origin) {
                array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Xuất xứ không tồn tại']);

                continue;
            }

            $guarantee = null;
            $guarantee_type = null;
            if (!empty($guarantee_text)) {
                $guarantee_array = explode(' ', $guarantee_text);
                $guarantee = $guarantee_array[0];
                $guarantee_type = $guarantee_array[1];
            }

            $exist = Product::where(function($q) use ($model, $name, $exist_model) {
                $q->where('name', $name);

                if (!empty($model)) {
                    $q->orWhere('model_id', $exist_model->id);
                }
            })->first();

            if ($exist) {
                $this->skip_rows++;

                continue;
            }

            $product = new Product();
            $product->name = $name;
            $product->english_name = $english_name;
            $product->model_id = $exist_model->id;
            $product->status = 1;
            $product->group_id = $exist_group->id;
            $product->brand_id = $exist_brand->id;
            $product->manufacture_id = $exist_manufacture->id;
            $product->origin_id = $exist_origin->id;
            $product->guarantee = $guarantee;
            $product->promotion = 0;
            $product->min_stock_qty = 0;
            $product->max_stock_qty = 0;
            $product->product_type = $product_types[$product_type];
            $product->guarantee_type = $guarantee_types[$guarantee_type] ?? null;
            $product->company_id = 1;
            $product->save();

            $product->generateCode();

            if (isset($exist_unit)) {
                $product_unit = new ProductUnit();
                $product_unit->product_id = $product->id;
                $product_unit->unit_id = $exist_unit->id;
                $product_unit->unit_coefficient = 1;
                $product_unit->is_base = 1;
                $product_unit->cost_price = $cost_price;
                $product_unit->sale_max_percent_coefficient = 1;
                $product_unit->liquidation_sale_max_percent = 1;
                $product_unit->according_base_price = 1;
                $product_unit->save();
            }
            for ($i = 1; $i <= 5; $i++) {
                $gia = new ProductUnitPrice();
                $gia->price_type_id = $i;
                $gia->product_unit_id = $product_unit->id;
                $gia->coefficient = $coefficient_price_unit;
                $gia->price = $price_unit;
                $gia->sale_max_percent = $sale_max_percent_unit;
                $gia->save();
            }

            $this->import_rows++;
        }
    }

    public function startRow(): int
    {
        return $this->start_row;
    }

    public function sheets(): array
    {
        return [
            0 => $this,
        ];
    }

    public function getImportCount(): int
    {
        return $this->import_rows;
    }

    public function getSkipCount(): int
    {
        return $this->skip_rows;
    }

    public function getInvalidCount(): int
    {
        return count($this->invalid_rows);
    }

    public function getInvalidRows(): array
    {
        return $this->invalid_rows;
    }
}
