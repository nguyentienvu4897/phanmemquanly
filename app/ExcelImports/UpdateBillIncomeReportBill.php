<?php

namespace App\ExcelImports;

use App\Model\Accounting\Account;
use App\Model\IncomeExpenditure\BillIncomeReport;
use App\Model\IncomeExpenditure\BillIncomeReportDetail;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithStartRow;

class UpdateBillIncomeReportBill implements ToCollection, WithHeadingRow
{
    /**
    * @param Collection $collection
    */
    public function collection(Collection $collection)
    {
        foreach($collection as $row) {
            if (!$row['so_bao_co']) {
                break;
            }
            /** @var BillIncomeReport $bill_income_report */
            $bill_income_report = BillIncomeReport::query()->where('code', $row['so_bao_co'])->first();
            if ($bill_income_report) {
                /** @var BillIncomeReportDetail $bill_income_report_detail */
                $bill_income_report_detail = BillIncomeReportDetail::query()->where('parent_id', $bill_income_report->id)
                    ->where('money', $row['so_tien'])->first();
                if ($bill_income_report_detail) {
                    $bill_income_report_detail->money_adjusted = $row['so_tien_da_dieu_chinh'];
                    $bill_income_report_detail->money_adjusted_exchange = $bill_income_report_detail->money_adjusted * $bill_income_report->exchange_rate;
                    $bill_income_report_detail->save();
                }
            }
        }
    }

}
