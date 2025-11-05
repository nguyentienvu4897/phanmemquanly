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

class InstallWorkImport implements ToCollection, WithStartRow, WithMultipleSheets
{
    protected $import_rows = 0;
    protected $skip_rows = 0;
    protected $invalid_rows = [];
    protected $start_row = 2;

    public function collection(Collection $rows)
    {
        // if (count($rows) > 5000) {
        //     array_push($this->invalid_rows, ['index' => 0, 'detail' => 'Số lượng bản ghi không vượt quá 2000']);
        //     return;
        // }

        foreach ($rows as $index => $row) {
            $code = trim($row[1]);
            $work = (float) trim($row[6]);
            $tech_coefficient = (float) trim($row[7]);

            if (empty($code)) {
                array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Thiếu trường bắt buộc']);
                continue;
            }

            $product = Product::query()->where('code', $code)->first();
            if (!$product) {
                array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Hàng hóa không tồn tại']);
                $this->skip_rows++;
                continue;
            }

            $product->norm = $work;
            $product->tech_coefficient = $tech_coefficient;
            $product->save();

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
