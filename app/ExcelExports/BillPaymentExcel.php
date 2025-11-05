<?php

namespace App\ExcelExports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\Exportable;
use \Carbon\Carbon;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class BillPaymentExcel implements FromView, WithEvents
{
    use Exportable;

    public function forData($data, $billPayment)
    {
        $this->data = $data;
        $this->billPayment = $billPayment;

        return $this;
    }

    public function view(): View
    {
        $data = $this->data;

        if(in_array($data['TYPE'], [1,2,3,6]) || ! $data['TYPE']) {
            return view('reports.exports.billpayment_export', compact('data'));
        }
        if(in_array($data['TYPE'], [12])) {
            return view('reports.exports.bill_payment_export_12', compact('data'));
        }

        return view('reports.exports.bill_payment_export_2', compact('data'));
    }

    public function registerEvents(): array
    {
        $billPayment = $this->billPayment;

        if($this->billPayment->type == 4) {
            return [
                AfterSheet::class => function (AfterSheet $event) use ($billPayment) {
                    $cellRange1 = 'C13:C' . (12 + count($billPayment->details));
                    $cellRange2 = 'C24:C' . (25 + count($billPayment->details));
                    $cellRange3 = 'D13:D' . (12 + count($billPayment->details));

                    $cellRange4 = 'D24:D' . (25 + count($billPayment->details));
                    $cellRange5 = 'E24:E' . (25 + count($billPayment->details));
                    $cellRange6 = 'F24:F' . (25 + count($billPayment->details));
                    $cellRange7 = 'G24:G' . (25 + count($billPayment->details));
                    $cellRange8 = 'H24:H' . (25 + count($billPayment->details));

                    $event->sheet->getStyle($cellRange1)->getNumberFormat()->setFormatCode('###,###,###');
                    $event->sheet->getStyle($cellRange2)->getNumberFormat()->setFormatCode('###,###,###');
                    $event->sheet->getStyle($cellRange3)->getNumberFormat()->setFormatCode('###,###,###');
                    $event->sheet->getStyle($cellRange4)->getNumberFormat()->setFormatCode('###,###,###');
                    $event->sheet->getStyle($cellRange5)->getNumberFormat()->setFormatCode('###,###,###');
                    $event->sheet->getStyle($cellRange6)->getNumberFormat()->setFormatCode('###,###,###');
                    $event->sheet->getStyle($cellRange7)->getNumberFormat()->setFormatCode('###,###,###');
                    $event->sheet->getStyle($cellRange8)->getNumberFormat()->setFormatCode('###,###,###');
                }];
        } else {
            if($billPayment->bill_payment_request && ($billPayment->bill_payment_request->type_money_id == 1)) {
                return [
                    AfterSheet::class => function (AfterSheet $event) use ($billPayment) {
                        $cellRange0 = 'E18:E' . (11 + (count($billPayment->details) + 1));
                        $cellRange1 = 'F18:F' . (11 + (count($billPayment->details) + 1));
                        $cellRange2 = 'G12:G' . (11 + (count($billPayment->details) + 1));
                        $cellRange3 = 'A8:B14';
                        $cellRange10 = 'A16:G16';

                        $event->sheet->getStyle($cellRange0)->getNumberFormat()->setFormatCode('###,###,###');
                        $event->sheet->getStyle($cellRange1)->getNumberFormat()->setFormatCode('###,###,###');
                        $event->sheet->getStyle($cellRange2)->getNumberFormat()->setFormatCode('###,###,###');
                        $event->sheet->getStyle($cellRange3)->getAlignment()->setWrapText(true);
                        $event->sheet->getStyle($cellRange10)->getAlignment()->setWrapText(true);

                    }];
            }
        }

        return [];
    }
}
