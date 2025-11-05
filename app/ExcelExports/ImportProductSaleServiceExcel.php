<?php

namespace App\ExcelExports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Events\BeforeSheet;

class ImportProductSaleServiceExcel implements FromView, WithEvents
{
    use Exportable;

    public function forData($data) {
        $this->data = $data;

        return $this;
    }

    public function view(): View
    {
        $data = $this->data;

        return view('reports.exports.import_product_sale_service_export', compact('data'));
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $lastRow = $this->data['count_data'] + 6;
                if ($this->data['COLSPAN'] == 8) {
                    $range = 'H6:H' . $lastRow;
                    $event->sheet->getStyle($range)->getNumberFormat()->setFormatCode('#,##0');

                    for ($row = 6; $row <= $lastRow; $row++) {
                        $cellValue = $event->sheet->getCell('E' . $row)->getValue();
                        if (is_numeric($cellValue) && floor($cellValue) != $cellValue) {
                            $event->sheet->getStyle('E' . $row)->getNumberFormat()->setFormatCode('#,##0.00');
                        } else {
                            $event->sheet->getStyle('E' . $row)->getNumberFormat()->setFormatCode('#,##0');
                        }
                    }
                    for ($row = 6; $row <= $lastRow; $row++) {
                        $cellValue = $event->sheet->getCell('F' . $row)->getValue();
                        if (is_numeric($cellValue) && floor($cellValue) != $cellValue) {
                            $event->sheet->getStyle('F' . $row)->getNumberFormat()->setFormatCode('#,##0.00');
                        } else {
                            $event->sheet->getStyle('F' . $row)->getNumberFormat()->setFormatCode('#,##0');
                        }
                    }
                } else {
                    $range = 'E6:E' . $lastRow;
                    $event->sheet->getStyle($range)->getNumberFormat()->setFormatCode('#,##0');
                    for ($row = 6; $row <= $lastRow; $row++) {
                        $cellValue = $event->sheet->getCell('C' . $row)->getValue();
                        if (is_numeric($cellValue) && floor($cellValue) != $cellValue) {
                            $event->sheet->getStyle('C' . $row)->getNumberFormat()->setFormatCode('#,##0.00');
                        } else {
                            $event->sheet->getStyle('C' . $row)->getNumberFormat()->setFormatCode('#,##0');
                        }
                    }
                }
            }
        ];
    }
}
