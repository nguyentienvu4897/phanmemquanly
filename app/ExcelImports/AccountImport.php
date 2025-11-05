<?php

namespace App\ExcelImports;

use App\Model\Accounting\Account;
use App\Model\Accounting\TypeAccount;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithStartRow;

class AccountImport implements ToCollection, WithStartRow, WithMultipleSheets
{

    private $import_rows = 0;
    private $skip_rows = 0;
    private $invalid_rows = [];

    /**
    * @param Collection $collection
    */
    public function collection(Collection $collection)
    {
        foreach($collection as $index => $row) {
            $errors = [];
            if (empty($row[1]) || empty($row[2]) || empty($row[3])) {
                $this->skip_rows++;
                continue;
            }
            $identify_number = trim($row[1]);
            $name = trim($row[2]);
            $level = trim($row[3]);
            $identify_number_parent = trim($row[4]);
            $type = trim($row[5]);
            $is_account_follow_dept = trim($row[6]);

            if (!empty($identify_number_parent)) {
                $parent_account = Account::where('identify_number', $identify_number_parent)->first();
                if(!$parent_account) {
                    $errors[] = 'Không tìm thấy tài khoản mẹ';
                }
            }
            if (!empty($type)) {
                $type_exist = TypeAccount::where('code', $type)->orWhere('name', $type)->first();
                if(!$type_exist) {
                    $errors[] = 'Không tìm thấy loại tài khoản';
                }
            }
            $exist = Account::where('identify_number', $identify_number)->first();
            if($exist) {
                $errors[] = 'Tài khoản đã tồn tại';
            }
            if(count($errors)) {
                $this->invalid_rows[] = [
                    'detail' => implode("\n", $errors),
                    'row' => $row,
                    'index' => $index + 2,
                ];
                $this->skip_rows++;
                continue;
            }

            $account = new Account();
            $account->status = 1;
            $account->name = $name;
            $account->identify_number = $identify_number;
            $account->level = $level;
            $account->identify_number_parent = $identify_number_parent;
            $account->type = !empty($type) ? $type_exist->id : null;
            $account->is_account_follow_dept = !empty($is_account_follow_dept) && ($is_account_follow_dept == 'Có' || $is_account_follow_dept == 'có') ? 1 : 0;
            $account->root = $this->getRootOrder($identify_number);

            $account->save();
            $this->import_rows++;
        }
    }

    public function getRootOrder($str_number)
    {
        $before = substr($str_number, 0, 3);
        $after = substr($str_number, 3, 5);
        return floatval($before.'.'.$after);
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
