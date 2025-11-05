<?php

namespace App\ExcelExports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\Exportable;
use \Carbon\Carbon;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Events\BeforeSheet;
use App\Model\Order\OrderSummary;

class OrderSummaryQuotation implements FromView, WithEvents
{
    use Exportable;

    private $lang = 'vi';

    public function forData($data) {
        $this->data = $data;

        return $this;
    }

    public function forLanguage($lang) {
        $this->lang = $lang;

        return $this;
    }

    public function forType($type) {
        $this->type = $type;

        return $this;
    }

    public function view(): View
    {
        $data = $this->data;
        if($this->type == OrderSummary::CATEX) $view = 'orders.order_summary2.exports.catex_quotation_excel';
        else if($this->type == OrderSummary::JX) $view = 'orders.order_summary2.exports.jx_quotation_excel';
        else {
            $prefix = $this->type == OrderSummary::IN_NOI_BO ? 'internal_' : '';
            $view = 'orders.order_summaries.exports.'.$prefix.'quotation_excel_'.$this->lang;
        }

        return view($view, compact('data'));
    }

    public function registerEvents(): array
    {
        return [
            BeforeSheet::class    => function(BeforeSheet $event) {
                $cellRange = 'A1:L500';
                $event->sheet->getDelegate()->getStyle($cellRange)->getFont()->setSize(12);
            },
            AfterSheet::class    => function(AfterSheet $event) {
                $cellRange = 'A1:L500';
                $event->sheet->getDelegate()->getStyle($cellRange)->getFont()->setName('Times New Roman');
            },
        ];
    }
}
