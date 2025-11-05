<?php

namespace App\ExcelImports;

use App\Model\Accounting\Bank;
use App\Model\Accounting\BankBranch;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class BankImport implements ToCollection, WithHeadingRow
{
    /**
     * @param Collection $collection
     */
    public function collection(Collection $collection)
    {
        foreach ($collection as $row) {

            if(!$row['name']) {
                continue;
            }

            $nameExplode = explode('-', $row['name']);

            if (count($nameExplode) == 1) {
                // trường hợp không có dấu -, check xem string có chữ chi nhánh,
                $pattern = '/[cC]hi nhánh/';

                // có từ chi nhánh trong chuỗi
                if (preg_match($pattern, $nameExplode[0], $matches)) {

                    list($branch_name, $bank) = $this->checkStringContain($pattern, $nameExplode[0], $row);

                    // tạo chi nhánh
                    $branch = BankBranch::query()->firstOrNew([
                        'name' => $branch_name,
                    ]);

                    $branch->bank_id = $bank->id;

                    $branch->save();
                } else {
                    // ngược lại không có chi nhánh trong chuỗi
                    $bank = Bank::query()->firstOrNew([
                        'name' => $row['name']
                    ]);

                    $bank->code = $row['code'];
                    $bank->business_address = $row['address'];
                    $bank->save();
                }

            }
            // th có dấu -
            elseif (count($nameExplode) > 1) {
                // trường hợp tên đầu có chứa từ chi nhánh, lấy chi nhánh + tên 2 -> chi nhánh
                $pattern = '/[cC]hi nhánh/';
                // có từ chi nhánh trong chuỗi
                if (preg_match($pattern, $nameExplode[0], $matches)) {
                    list($branch_name, $bank) = $this->checkStringContain($pattern, $nameExplode[0], $row);

                    // tạo chi nhánh
                    $branch = BankBranch::query()->firstOrNew([
                        'name' => $branch_name.' - '.trim($nameExplode[0]),
                    ]);
                    $branch->bank_id = $bank->id;

                    $branch->save();
                }
                // ngược lại không có chi nhánh trong chuỗi
                else {
                    $bank = Bank::query()->where('name', $nameExplode[0])->first();
                    if (!$bank) {
                        // tạo bank
                        $bank = Bank::query()->firstOrNew([
                            'name' => trim($nameExplode[0])
                        ]);
                        $bank->code = $row['code'];
                        $bank->business_address = $row['address'];
                        $bank->save();
                    } else {
                        // tạo chi nhánh
                        $branch = BankBranch::query()->firstOrNew([
                            'name' => trim($nameExplode[1]),
                        ]);

                        $branch->bank_id = $bank->id;
                        $branch->save();

                    }

                }


            }

        }
    }

    private function checkStringContain($pattern, $string, $row)
    {
        if (strstr($string, 'Chi nhánh')) {
            $branch_name = trim(strstr($string, 'Chi nhánh'));
            $bank_name = trim(str_replace($branch_name, '', $string));
        } elseif (strstr($string, 'chi nhánh')) {
            $branch_name = trim(strstr($string, 'chi nhánh'));
            $bank_name = trim(str_replace($branch_name, '', $string));
        }

        // tạo bank
        $bank = Bank::query()->firstOrNew([
            'name' => $bank_name
        ]);
        $bank->code = $row['code'];
        $bank->business_address = $row['address'];
        $bank->save();

        return [$branch_name, $bank];

    }
}
