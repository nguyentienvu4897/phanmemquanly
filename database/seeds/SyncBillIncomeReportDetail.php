<?php

use App\ExcelImports\UpdateBillIncomeReportBill;
use Illuminate\Database\Seeder;
use Maatwebsite\Excel\Facades\Excel;

class SyncBillIncomeReportDetail extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Excel::import(new UpdateBillIncomeReportBill(), public_path('/update_bao_co.xlsx'));
    }
}
