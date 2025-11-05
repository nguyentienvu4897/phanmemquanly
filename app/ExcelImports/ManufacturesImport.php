<?php
namespace App\ExcelImports;

use App\Model\Product\Manufacture;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class ManufacturesImport implements ToCollection, WithStartRow, WithMultipleSheets
{
    private $import_rows = 0;
    private $skip_rows = 0;

    public function collection(Collection $rows)
    {
        foreach ($rows as $row)
        {
            if (empty($row[0]) || empty($row[1])) {
                $this->skip_rows++;
                continue;
            }

            $name = trim($row[0]);
            $code = trim($row[1]);
            $exist = Manufacture::where('name', $name)->orWhere('code', $code)->first();
            if ($exist) {
                $this->skip_rows++;
                continue;
            }

            $manufacture = new Manufacture();
            $manufacture->status = 1;
            $manufacture->name = $name;
            $manufacture->code = $code;

            $manufacture->save();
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
