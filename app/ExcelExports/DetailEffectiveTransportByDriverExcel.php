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
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;


class DetailEffectiveTransportByDriverExcel implements FromView, WithEvents
{
    use Exportable;

    public function forData($data, $total, $filter, $user)
    {
        $this->data = $data;
        $this->total = $total;
        $this->filter = $filter;
        $this->user = $user;

        return $this;
    }

    public function view(): View
    {
        $data = $this->data;
        $filter = $this->filter;
        $total = $this->total;
        $user = $this->user;
        $to_date = $filter['to_date'] ? Carbon::parse($filter['to_date'])->format('d/m/Y') : '';
        $from_date = $filter['from_date'] ? Carbon::parse($filter['from_date'])->format('d/m/Y') : '';
        return view('reports.exports.detail_effect_transport_by_driver_export',
            compact('data', 'from_date', 'filter', 'to_date', 'total', 'user'));
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $lastRow = $event->getSheet()->getHighestRow();
                $lastColumn = 'I';
                // Duyệt qua từng ô trong khoảng H4 đến J(n)
                for ($row = 5; $row <= $lastRow; $row++) {
                    for ($column = 'C'; $column <= $lastColumn; $column++) {
                        $cellValue = $event->getSheet()->getCell($column . $row)->getValue();
                        $formatCode = ($cellValue != 0) ? '###,###,###' : '0';

                        $event->getSheet()->getStyle($column . $row)
                            ->getNumberFormat()
                            ->setFormatCode($formatCode);
                    }
                }
                // $cellRange1 = 'C6:C'  . $lastRow;
                // $cellRange2 = 'D6:D'  . $lastRow;
                // $cellRange1 = 'E6:E'  . $lastRow;
                // $cellRange1 = 'F6:F'  . $lastRow;
                // $cellRange1 = 'G6:G'  . $lastRow;
                // $cellRange2 = 'H6:H'  . $lastRow;
                // $cellRange3 = 'I6:I'   . $lastRow;
                // $cellRange4 = 'J6:J'   . $lastRow;
                // $cellRange6 = 'K6:K'   . $lastRow;
                // $event->sheet->getStyle($cellRange1)->getNumberFormat()->setFormatCode('###,###,###');
                // $event->sheet->getStyle($cellRange2)->getNumberFormat()->setFormatCode('###,###,###');
                // $event->sheet->getStyle($cellRange3)->getNumberFormat()->setFormatCode('###,###,###');
                // $event->sheet->getStyle($cellRange4)->getNumberFormat()->setFormatCode('###,###,###');
                // $event->sheet->getStyle($cellRange5)->getNumberFormat()->setFormatCode('###,###,###');
                // for ($row = 5; $row <= $lastRow; $row++) {
                //     $cellValue = $event->getSheet()->getCell('O' . $row)->getValue();
                //     $formatCode = ($cellValue != 0) ? '###,###,###' : '0';
                //     $event->sheet->getStyle('O' . $row)->getNumberFormat()->setFormatCode($formatCode);
                // }
            }
        ];
    }
}
