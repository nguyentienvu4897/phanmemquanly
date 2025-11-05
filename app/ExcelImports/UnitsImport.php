<?php
namespace App\ExcelImports;

use App\Model\Product\Unit;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class UnitsImport implements ToCollection, WithStartRow, WithMultipleSheets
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
            $exist = Unit::where('name', $name)->first();
            if ($exist) {
                $this->skip_rows++;
                continue;
            }

            $unit = new Unit();
            $unit->status = 1;
            $unit->name = $name;

            $unit->save();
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
