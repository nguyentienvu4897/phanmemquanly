<?php

namespace App\ExcelExports;

use App\Model\Warehouse\Warehouse;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\Exportable;
use \Carbon\Carbon;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use Maatwebsite\Excel\Concerns\WithEvents;

class ReportForBuyerExcel implements FromView, WithEvents
{
    use Exportable;

    public function forData($data, $filter, $user)
    {
        $this->data = $data;
        $this->filter = $filter;
        $this->user = $user;

        return $this;
    }

    public function view(): View
    {
        $data = $this->data;
        $filter = $this->filter;
        $user = $this->user;
        $to_date = $filter['to_date'] ? Carbon::parse($filter['to_date'])->format('d/m/Y') : '';
        $from_date = $filter['from_date'] ? Carbon::parse($filter['from_date'])->format('d/m/Y') : '';
        return view('orders.inland_order_requests.exports.report_for_buyer',
            compact('data', 'from_date', 'filter', 'to_date', 'user'));
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $lastRow = $event->getSheet()->getHighestRow();
                $lastColumn = $event->getSheet()->getHighestColumn();
                // Duyệt qua từng ô trong khoảng H4 đến J(n)
                // for ($row = 5; $row <= $lastRow; $row++) {
                //     for ($column = 'H'; $column <= $lastColumn; $column++) {
                //         $cellValue = $event->getSheet()->getCell($column . $row)->getValue();
                //         $formatCode = ($cellValue != 0) ? '###,###,###' : '0';

                //         $event->getSheet()->getStyle($column . $row)
                //             ->getNumberFormat()
                //             ->setFormatCode($formatCode);
                //     }
                // }
                $cellRange1 = 'J5:J'  . $lastRow;
                $cellRange2 = 'K5:K'  . $lastRow;
                $cellRange3 = 'L5:L'   . $lastRow;
                $cellRange4 = 'M5:M'   . $lastRow;
                $cellRange5 = 'N5:N'   . $lastRow;
                $event->sheet->getStyle($cellRange1)->getNumberFormat()->setFormatCode('###,###,###');
                $event->sheet->getStyle($cellRange2)->getNumberFormat()->setFormatCode('###,###,###');
                $event->sheet->getStyle($cellRange3)->getNumberFormat()->setFormatCode('###,###,###');
                $event->sheet->getStyle($cellRange4)->getNumberFormat()->setFormatCode('###,###,###');
                $event->sheet->getStyle($cellRange5)->getNumberFormat()->setFormatCode('###,###,###');
                for ($row = 5; $row <= $lastRow; $row++) {
                    $cellValue = $event->getSheet()->getCell('O' . $row)->getValue();
                    $formatCode = ($cellValue != 0) ? '###,###,###' : '0';
                    $event->sheet->getStyle('O' . $row)->getNumberFormat()->setFormatCode($formatCode);
                }
            }
        ];
    }
}
