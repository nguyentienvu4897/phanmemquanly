<?php

namespace App\ExcelExports;

use App\Model\Warehouse\AccountingWarehouse;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\Exportable;
use \Carbon\Carbon;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Events\AfterSheet;

class AccountingChangeSummaryReportExcel implements FromView, WithEvents
{
    use Exportable;

    public function forData($data, $count, $filter, $user)
    {
        $this->data = $data;
        $this->count = $count;
        $this->filter = $filter;
        $this->user = $user;

        return $this;
    }

    public function view(): View
    {
        $data = $this->data;
        $filter = $this->filter;
        $user = $this->user;
        $warehouse = AccountingWarehouse::whereIn('id', $filter['accounting_warehouses'])->get();
        $warehouses_ary = [];
        foreach ($warehouse as $w) {
            $warehouses_ary[] = $w->code . ' - '. $w->name;
        }
        $from_date = $filter['from_date'] ? Carbon::parse($filter['from_date'])->format('d/m/Y') : '';
        $to_date = $filter['to_date'] ? Carbon::parse($filter['to_date'])->format('d/m/Y') : '';
        $warehouses = implode(',', $warehouses_ary);
        return view('reports.exports.accounting_change_summary_report', compact('data', 'warehouses', 'filter', 'to_date', 'from_date', 'user'));
    }

    public function registerEvents(): array
    {
        return [
                AfterSheet::class => function (AfterSheet $event) {
                    if ($this->filter['template_id'] == 1) {
                        $lastRow = $event->getSheet()->getHighestRow();
                        //$lastColumn = $event->getSheet()->getHighestColumn();
                        $lastColumn = 'N';
                        // Duyệt qua từng ô trong khoảng H4 đến J(n)
                        for ($row = 7; $row <= $lastRow; $row++) {
                            for ($column = 'G'; $column <= $lastColumn; $column++) {
                                $cellValue = $event->getSheet()->getCell($column . $row)->getValue();
                                if ($cellValue !== '') {
                                    $formatCode = ($cellValue != 0) ? '###,###,###' : '0';

                                    $event->getSheet()->getStyle($column . $row)
                                        ->getNumberFormat()
                                        ->setFormatCode($formatCode);
                                }
                            }
                        }
                    } else {
                        $lastRow = $event->getSheet()->getHighestRow();
                        //$lastColumn = $event->getSheet()->getHighestColumn();
                        $lastColumn = 'L';
                        // Duyệt qua từng ô trong khoảng H4 đến J(n)
                        for ($row = 7; $row <= $lastRow; $row++) {
                            for ($column = 'E'; $column <= $lastColumn; $column++) {
                                $cellValue = $event->getSheet()->getCell($column . $row)->getValue();
                                if ($cellValue !== '') {
                                    $formatCode = ($cellValue != 0) ? '###,###,###' : '0';

                                    $event->getSheet()->getStyle($column . $row)
                                        ->getNumberFormat()
                                        ->setFormatCode($formatCode);
                                }
                            }
                        }
                    }
                }
            ];
    }

}
