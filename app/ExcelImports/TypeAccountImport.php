<?php
namespace App\ExcelImports;

use App\Model\Accounting\TypeAccount;
use App\Model\Product\Brand;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class TypeAccountImport implements ToCollection, WithStartRow, WithMultipleSheets
{
    private $import_rows = 0;
    private $skip_rows = 0;
    private $invalid_rows = [];

    public function collection(Collection $rows)
    {
        foreach ($rows as $index => $row)
        {
            $errors = [];
            if (empty($row[0]) || empty($row[1])) {
                $this->skip_rows++;
                continue;
            }

            $code = mb_strtoupper(trim($row[0]), "UTF-8");
            $name = trim($row[1]);
            $exist = TypeAccount::where('name', $name)->orWhere('code', $code)->first();
            if ($exist) {
                $errors[] = 'Đã tồn tại';
            }
            if (count($errors)) {
                $this->invalid_rows[] = [
                    'detail' => implode("\n", $errors),
                    'row' => $row,
                    'index' => $index + 2,
                ];
                $this->skip_rows++;
                continue;
            }

            $obj = new TypeAccount();
            $obj->status = 1;
            $obj->name = $name;
            $obj->code = $code;

            $obj->save();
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

    public function getInvalidRow()
    {
        return $this->invalid_rows;
    }
}
