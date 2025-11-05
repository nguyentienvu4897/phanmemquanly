<?php

use Illuminate\Database\Seeder;

class BankSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Excel::import(new \App\ExcelImports\BankImport(), public_path('/samples/ImportExcel_tai_khoan_ngan_hang.xlsx'));
    }
}
