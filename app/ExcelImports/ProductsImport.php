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

class ProductsImport extends ImportWithImages implements ToCollection, WithStartRow, WithMultipleSheets
{
    private $import_rows = 0;
    private $skip_rows = 0;
    private $invalid_rows = [];
    protected $start_row = 2;

    protected $folder_dir = '/uploads/products/';
    protected $large_size = 800;

    protected $excel;
    protected $work_sheet;
    protected $rows_data = [];

    public function collection(Collection $rows)
    {
        $cates = [
            'Hàng nhập thường xuyên' => 'hang_nhap_thuong_xuyen',
            'Hàng nhập theo yêu cầu' => 'hang_nhap_theo_yeu_cau',
            'Hàng nhập mẫu' => 'hang_nhap_mau',
            'Hàng mua ngoài' => 'hang_mua_ngoai',
            'Hàng bảo hành, sửa chữa' => 'hang_bao_hanh',
            'Hàng thanh lý' => 'hang_thanh_ly',
            'Hàng cho thuê' => 'hang_cho_thue',
        ];
        foreach ($rows as $index => $row)
        {
            $name = trim($row[0]);
            $model = trim($row[1]);
            $code = trim($row[2]);
            $group = trim($row[3]);
            $unit = trim($row[4]);
            $guarantee = (float) trim($row[5]);
            $brand = trim($row[6]);
            $manufacture = trim($row[7]);
            $origin = trim($row[8]);
            $attributes = trim($row[9]);
            $barcode = trim($row[10]);
            $cost = (float) trim($row[11]);
            $sale_max_percent = (float) trim($row[12]);
            $cate = trim($row[13]);

            if (empty($name) || empty($model) || empty($code) || empty($group) || empty($unit) || empty($brand) || empty($manufacture) || empty($origin) || empty($cost) || empty($cate)) {
                array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Thiếu trường bắt buộc']);
                $this->deleteImagesOnInvalid($index);
                continue;
            }
            $exist_model = ProductModel::where('name', $model)->first();
            if (!$exist_model) {
                array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Model không tồn tại']);
                $this->deleteImagesOnInvalid($index);
                continue;
            }
            $exist_group = Group::where('name', $group)->first();
            if (!$exist_group) {
                array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Nhóm không tồn tại']);
                $this->deleteImagesOnInvalid($index);
                continue;
            }
            $exist_unit = Unit::where('name', $unit)->first();
            if (!$exist_unit) {
                array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Đơn vị không tồn tại']);
                $this->deleteImagesOnInvalid($index);
                continue;
            }
            $exist_brand = Brand::where('name', $brand)->first();
            if (!$exist_brand) {
                array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Thương hiệu không tồn tại']);
                $this->deleteImagesOnInvalid($index);
                continue;
            }
            $exist_manufacture = Manufacture::where('name', $manufacture)->first();
            if (!$exist_manufacture) {
                array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Hãng sản xuất không tồn tại']);
                $this->deleteImagesOnInvalid($index);
                continue;
            }
            $exist_origin = Origin::where('name', $origin)->first();
            if (!$exist_origin) {
                array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Xuất xứ không tồn tại']);
                $this->deleteImagesOnInvalid($index);
                continue;
            }

            if (!isset($cates[$cate])) {
                array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Loại hàng hóa không tồn tại']);
                $this->deleteImagesOnInvalid($index);
                continue;
            }

            if ($this->rows_data[$index]['error_image']) {
                array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Hình ảnh không hợp lệ (chỉ hỗ trợ jpg, jpeg, png)']);
                $this->deleteImagesOnInvalid($index);
                continue;
            }

            $exist = Product::where(function($q) use ($model, $code, $barcode) {
                $q->where('code', $code);

                if (!empty($barcode)) {
                    $q->orWhere('barcode', $barcode);
                }
            })->first();

            if ($exist) {
                $this->skip_rows++;
                $this->deleteImagesOnInvalid($index);
                continue;
            }

            $product = new Product();
            $product->name = $name;
            $product->model_id = $exist_model->id;
            $product->code = $code;
            $product->barcode = $barcode;
            $product->status = 1;
            $product->promotion = 0;
            $product->group_id = $exist_group->id;
            $product->unit_id = $exist_unit->id;
            $product->brand_id = $exist_brand->id;
            $product->manufacture_id = $exist_manufacture->id;
            $product->origin_id = $exist_origin->id;
            $product->cost_price = $cost;
            $product->guarantee = $guarantee;
            $product->guarantee_type = 'thang';
            $product->product_attributes = preg_replace("/_x000D_/", "", preg_replace("/\n/", "<br>", $attributes));
            $product->product_cate = $cates[$cate];
            if (isset($this->rows_data[$index]['images'][0])) $product->avatar = $this->rows_data[$index]['images'][0];
            $product->save();

            for ($i = 1; $i < 5; $i++) {
                $gia = new ProductPrice();
                $gia->price_type = $i;
                $gia->status = 1;
                $gia->coefficient = 1;
                $gia->price = $cost;
                $gia->sale_max_percent = $sale_max_percent;
                $gia->product_id = $product->id;
                $gia->launch_date = Carbon::now();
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
