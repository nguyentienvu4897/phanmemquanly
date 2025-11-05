<?php
namespace App\ExcelImports;

use App\Model\Product\Attribute;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class AttributesImport implements ToCollection, WithStartRow, WithMultipleSheets
{
    private $import_rows = 0;
    private $skip_rows = 0;

    public function collection(Collection $rows)
    {
        foreach ($rows as $row)
        {
            if (empty($row[0])) {
                $this->skip_rows++;
                continue;
            }

            $name = trim($row[0]);
            $exist = Attribute::where('name', $name)->first();
            if ($exist) {
                $this->skip_rows++;
                continue;
            }

            $attribute = new Attribute();
            $attribute->status = 1;
            $attribute->name = $name;
            $attribute->is_filter = 1;

            $attribute->save();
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
}
