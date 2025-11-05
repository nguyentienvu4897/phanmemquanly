<?php

namespace App\ExcelExports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Events\BeforeSheet;

class BySalesStaffServiceExcel implements FromView, WithEvents
{
    use Exportable;

    public function forData($data, $count) {
        $this->data = $data;
        $this->count = $count;

        return $this;
    }

    public function view(): View
    {
        $data = $this->data;

        return view('reports.exports.by_sales_staff_service_export', compact('data'));
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $count = $this->count;
                $range = 'A5:F5';
                $range1 = 'C6:F' . ($count + 6);
    
                // Định dạng ô với số có dấu phẩy mà vẫn giữ là số
                $event->sheet->getStyle($range)->getAlignment()->setWrapText(true);
                $event->sheet->getStyle($range1)->getNumberFormat()->setFormatCode('#,##0');
            }
        ];
    }
}
