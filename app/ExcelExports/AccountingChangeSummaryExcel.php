<?php

namespace App\ExcelExports;

use App\Model\Warehouse\Warehouse;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\Exportable;
use \Carbon\Carbon;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Events\BeforeSheet;

class AccountingChangeSummaryExcel implements FromView, WithEvents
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
        $warehouse = Warehouse::whereIn('id', $filter['filter']['warehouses'])->get();
        $warehouses_ary = [];
        foreach ($warehouse as $w) {
            $warehouses_ary[] = $w->code . ' - '. $w->name;
        }
        $from_date = $filter['from_date'] ? Carbon::parse($filter['from_date'])->format('d/m/Y') : '';
        $to_date = $filter['to_date'] ? Carbon::parse($filter['to_date'])->format('d/m/Y') : '';
        $warehouses = implode(',', $warehouses_ary);
        return view('reports.exports.accounting_change_summary', compact('data', 'warehouses', 'filter', 'to_date', 'from_date', 'user'));
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                if ($this->filter['template_id'] == 1) {
                    $cellRange1 = 'G7:G' . (4 + $this->count);
                    $cellRange2 = 'H7:H' . (4 + $this->count);
                    $cellRange3 = 'I7:I' . (4 + $this->count);
                    $cellRange4 = 'J7:J' . (4 + $this->count);
                    $cellRange5 = 'K7:L' . (4 + $this->count);
                    $cellRange6 = 'M7:M' . (4 + $this->count);
                    $cellRange7 = 'N7:N' . (4 + $this->count);
                    $event->sheet->getStyle($cellRange1)->getNumberFormat()->setFormatCode('###,###,###');
                    $event->sheet->getStyle($cellRange2)->getNumberFormat()->setFormatCode('###,###,###');
                    $event->sheet->getStyle($cellRange3)->getNumberFormat()->setFormatCode('###,###,###');
                    $event->sheet->getStyle($cellRange4)->getNumberFormat()->setFormatCode('###,###,###');
                    $event->sheet->getStyle($cellRange5)->getNumberFormat()->setFormatCode('###,###,###');
                    $event->sheet->getStyle($cellRange6)->getNumberFormat()->setFormatCode('###,###,###');
                    $event->sheet->getStyle($cellRange7)->getNumberFormat()->setFormatCode('###,###,###');
                } else {
                    $cellRange1 = 'E7:E' . (4 + $this->count);
                    $cellRange2 = 'F7:F' . (4 + $this->count);
                    $cellRange3 = 'G7:G' . (4 + $this->count);
                    $cellRange4 = 'H7:H' . (4 + $this->count);
                    $event->sheet->getStyle($cellRange1)->getNumberFormat()->setFormatCode('###,###,###');
                    $event->sheet->getStyle($cellRange2)->getNumberFormat()->setFormatCode('###,###,###');
                    $event->sheet->getStyle($cellRange3)->getNumberFormat()->setFormatCode('###,###,###');
                    $event->sheet->getStyle($cellRange4)->getNumberFormat()->setFormatCode('###,###,###');
                }
            }
        ];
    }

}
