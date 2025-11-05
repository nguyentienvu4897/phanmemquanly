<?php
namespace App\ExcelImports;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithStartRow;
use \Carbon\Carbon;
use App\Model\Sale\Customer;
use App\Model\Sale\CustomerGroup;
use App\Model\Common\Nation;
use App\Model\Common\Province;
use App\Model\Common\District;
use App\Model\Common\Ward;
use App\Model\Common\Hamlet;
use App\Model\Sale\CustomerDeputy;
use App\Model\Sale\CustomerContact;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class NationImport implements ToCollection, WithStartRow
{
    private $invalid_rows = [];
    protected $start_row = 1;

    public function collection(Collection $rows)
    {

        if(trim($rows[0][0]) != 'QUỐC GIA' || trim($rows[0][1]) != 'MÃ BƯU CHÍNH' || trim($rows[0][2]) != 'MÃ QUỐC GIA') {
            $this->invalid_rows[] = [
                'type_error' => 'Cột không đúng thứ tự',
                'line' => 'Dòng 1',
                'detail' => 'Cột không đúng thứ tự (Thứ tự đúng: QUỐC GIA - MÃ BƯU CHÍNH - MÃ QUỐC GIA)',
            ];
            return;
        }

        Nation::query()->whereNotIn('id', [1,2,3,4])->delete();

        $rows->shift();

        foreach ($rows as $key => $row) {
            if($this->checkExists('name', $row[0])) {
                $this->invalid_rows[] = [
                    'type_error' => 'Dữ liệu đã tồn tại',
                    'line' => 'Dòng '. ($key + 2),
                    'detail' => 'Tên quốc gia đã tồn tại',
                ];
                continue;
            } elseif ($this->checkExists('country_code', $row[2])) {
                $this->invalid_rows[] = [
                    'type_error' => 'Dữ liệu đã tồn tại',
                    'line' => 'Dòng '. ($key + 2),
                    'detail' => 'Mã quốc gia đã tồn tại',
                ];
                continue;
            }

            $nation = new Nation();
            $nation->name = $row[0];
            $nation->postal_code = $row[1];
            $nation->country_code = $row[2];
            $nation->status = 1;
            $nation->save();

        }

    }

    public function startRow(): int
    {
        return $this->start_row;
    }

    public function getInvalidRows(): array
    {
        return $this->invalid_rows;
    }

    public function checkExists($column, $val) {
        if(Nation::query()->where($column, $val)->exists()) {
            return true;
        }
        return false;
    }
}
