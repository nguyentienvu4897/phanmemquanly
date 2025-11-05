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
use App\Quotation;

class QuotationExcel implements FromView, WithEvents, ShouldAutoSize
{
    use Exportable;

    private $orientation = 'portrait';
    private $product_start = 10;

    public function forData($data) {
        $this->data = $data;

        return $this;
    }

    public function forOrientation($orientation) {
        $this->orientation = $orientation;

        return $this;
    }

    public function view(): View
    {
        $data = $this->data;
        return view('quotations.exports.quotation_excel_'.$this->orientation.'_'.$data['LOAI'], compact('data'));
    }

    public function registerEvents(): array
    {
        return [
            BeforeSheet::class    => function(BeforeSheet $event) {
                $cellRange = 'A1:Z500';
                $event->sheet->getDelegate()->getStyle($cellRange)->getFont()->setSize(8);
            },
            AfterSheet::class    => function(AfterSheet $event) {
                $cellRange = 'A1:L500';
                $event->sheet->getDelegate()->getStyle($cellRange)->getFont()->setName('Times New Roman');

                $data = $this->data;
                $border_end = $this->product_start + $data['PRODUCT_COUNT'];
                $end_col = $data['LOAI'] == Quotation::THIET_BI ? 'I' : 'H';
                $border_cell_range = 'A1:'.$end_col.$border_end;
                $event->sheet->getDelegate()->getStyle($border_cell_range)->getBorders()->getAllBorders()->setBorderStyle("thin");

                foreach ($event->sheet->getDelegate()->getDrawingCollection() as $drawing) {
                    $drawing->setOffsetX(5);
                    $drawing->setOffsetY(5);
                }
                $dimensions = $event->sheet->getDelegate()->getColumnDimensions();
                $width = $dimensions['B']->getWidth() + $dimensions['C']->getWidth();
                $event->sheet->getDelegate()->getColumnDimension('Z')->setWidth($width);
                for ($i = $this->product_start + 1; $i <= $border_end; $i++) {
                    $product = $data['HANG_HOA'][$i - $this->product_start - 1];
                    $product_name = "<b>".excelSafe($product->product_name).'</b><br>'.excelSafe($product->note).'<br>'.$product->attribute_excel;
                    $event->sheet->getDelegate()->getRowDimension($i)->setRowHeight(-1);
                    $event->sheet->getDelegate()->getCell("B".$i)->setValue(parseHTMLForExcel($product_name));
                    $value = $event->sheet->getDelegate()->getCell("B".$i)->getValue();
                    $event->sheet->getDelegate()->getCell("Z".$i)->setValue($value);
                    $event->sheet->getDelegate()->getStyle("Z".$i)->getAlignment()->setWrapText(true);
                }
                $event->sheet->getDelegate()->getColumnDimension('Z')->setCollapsed(true);
                $event->sheet->getDelegate()->getColumnDimension('Z')->setVisible(false);

                $footer_row = $border_end + 10;
                if (!$data['VAT']) $footer_row = $footer_row - 1;
                $event->sheet->getDelegate()->getCell('A'.$footer_row)->setValue($this->data['DIEU_KHOAN_BAO_GIA']);
                $event->sheet->getDelegate()->getStyle('A'.$footer_row)->getAlignment()->setWrapText(true);

                $footer_width = 0;
                $cols = $data['LOAI'] == Quotation::THIET_BI ? ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I'] : ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];
                foreach($cols as $col) {
                    $footer_width += $dimensions[$col]->getWidth();
                }

                $event->sheet->getDelegate()->getStyle('A'.$footer_row.':X'.$footer_row)->getFont()->setSize(8);
                $event->sheet->getDelegate()->getColumnDimension('X')->setWidth($footer_width);
                $event->sheet->getDelegate()->getRowDimension($footer_row)->setRowHeight(-1);
                $event->sheet->getDelegate()->getCell("X".$footer_row)->setValue($this->data['DIEU_KHOAN_BAO_GIA']);
                $event->sheet->getDelegate()->getStyle("X".$footer_row)->getAlignment()->setWrapText(true);
                $event->sheet->getDelegate()->getColumnDimension('X')->setCollapsed(true);
                $event->sheet->getDelegate()->getColumnDimension('X')->setVisible(false);
            },
        ];
    }
}
