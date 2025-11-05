<?php

namespace App\ExcelExports;

use App\Model\Common\Company;
use App\Model\Warehouse\Warehouse;
use App\Model\Warehouse\AccountingWarehouse;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\Exportable;
use \Carbon\Carbon;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use Maatwebsite\Excel\Events\BeforeSheet;
use Maatwebsite\Excel\Sheet;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class StockWareshouseCompaniesProductExcel implements FromView, WithEvents
{
    use Exportable;

    public function forData($data, $filter, $summary_ary, $user)
    {
        $this->data = $data;
        $this->filter = $filter;
        $this->summary_ary = $summary_ary;
        $this->user = $user;

        return $this;
    }

    public function view(): View
    {
        $data = $this->data;
        $filter = $this->filter;
        $summary = $this->summary_ary;
        $user = $this->user;
        $warehouse = Warehouse::whereIn('id', $filter['filter']['warehouses'])->get();
        $warehouses_ary = [];
        foreach ($warehouse as $w) {
            $warehouses_ary[] = $w->code;
        }
        $warehouses = implode(';', $warehouses_ary);
        return view('warehouse.warehouse_reports.exports.stock_companies_product_report',
            compact('data', 'warehouses', 'filter', 'summary', 'warehouse', 'user'));
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $lastRow = $event->getSheet()->getHighestRow() - 3;
                $lastColumn = $event->getSheet()->getHighestColumn();
                $event->sheet->getDelegate()->getStyle('G7:' . $lastColumn . $lastRow)->getNumberFormat()->setFormatCode('###,###,###');
                $sheet = $event->sheet->getDelegate();
                // Lặp qua từng ô trong dải G7:AM100
                for ($row = 7; $row <= $lastRow; $row++) {
                $startCol = 'G';
                $endCol = $lastColumn;
                // Tìm vị trí cột bắt đầu và kết thúc dựa trên tên cột
                $startColIndex = Coordinate::columnIndexFromString($startCol);
                $endColIndex = Coordinate::columnIndexFromString($endCol);
                    for ($colIndex = $startColIndex; $colIndex <= $endColIndex; $colIndex++) {
                        $col = Coordinate::stringFromColumnIndex($colIndex);
                        $cellValue = $sheet->getCell($col . $row)->getValue();
                        if ($cellValue === 0 || $cellValue === null) {
                            $sheet->setCellValue($col . $row, '-');
                        }
                    }
                }
            }
        ];
    }
}
