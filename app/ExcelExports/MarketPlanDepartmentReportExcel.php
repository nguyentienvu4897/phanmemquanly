<?php

namespace App\ExcelExports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Events\BeforeSheet;

class MarketPlanDepartmentReportExcel implements FromView, WithEvents
{
    use Exportable;

    public function forData($data) {
        $this->data = $data;

        return $this;
    }

    public function view(): View
    {
        $data = $this->data;

        return view('reports.exports.market_plan_department_report', compact('data'));
    }

    public function registerEvents(): array
    {
        if (isset($this->data['count_data'])) {
            return [
                AfterSheet::class => function (AfterSheet $event) {
                    $lastRow = $this->data['count_data'] + 7;
                    for ($col = 3; $col <= 17; $col++) {
                        for ($row = 6; $row <= $lastRow; $row++) {
                            $cellValue = $event->sheet->getCellByColumnAndRow($col, $row)->getValue();
                            if (is_numeric($cellValue) && floor($cellValue) != $cellValue) {
                                $event->sheet->getStyleByColumnAndRow($col, $row)->getNumberFormat()->setFormatCode('#,##0.00');
                            } else {
                                $event->sheet->getStyleByColumnAndRow($col, $row)->getNumberFormat()->setFormatCode('#,##0');
                            }
                        }
                    }
                    $range = 'A5:Q6';
                    $event->sheet->getStyle($range)->getAlignment()->setWrapText(true);
                }
            ];
        }
        return [];
    }
}
