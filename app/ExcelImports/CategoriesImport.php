<?php
namespace App\ExcelImports;

use App\Model\Product\Category;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class CategoriesImport implements ToCollection, WithStartRow, WithMultipleSheets
{
    private $import_rows = 0;
    private $skip_rows = 0;
    private $invalid_rows = [];

    public function collection(Collection $rows)
    {
        foreach ($rows as $index => $row)
        {
            if (empty($row[0])) {
                $this->skip_rows++;
                continue;
            }

            $name = trim($row[0]);
            $exist = Category::where('name', $name)->first();
            if ($exist) {
                $this->skip_rows++;
                continue;
            }
            $parent = null;
            if (!empty($row[2])) {
                $parent = Category::where('name', trim($row[2]))->first();
                if (!$parent) {
                    array_push($this->invalid_rows, ['index' => $index + 2, 'detail' => 'Danh mục cấp 2 không tồn tại']);
                    continue;
                }
            } else if (!empty($row[1])) {
                $parent = Category::where('name', trim($row[1]))->first();
                if (!$parent) {
                    array_push($this->invalid_rows, ['index' => $index + 2, 'detail' => 'Danh mục cấp 1 không tồn tại']);
                    continue;
                }
            }

            $category = new Category();
            $category->status = 1;
            $category->name = $name;

            if ($parent) {
                $category->parent_id = $parent->id;
            }
            $category->save();
            $this->import_rows++;
        }
    }

    public function startRow(): int
    {
        return 2;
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
