<?php

namespace App\ExcelExports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\Exportable;
use \Carbon\Carbon;
use Maatwebsite\Excel\Concerns\WithColumnWidths;

class ListAccountRoot implements FromView, WithColumnWidths
{
    use Exportable;

    public function forData($data) {
        $this->data = $data;

        return $this;
    }

    public function view(): View
    {
        $data = $this->data;
        return view('reports.exports.list_account_root', compact('data'));
    }

    public function columnWidths(): array
    {
        return [
            'A' => 8, // *7 = pixel
            'B' => 15,
            'C' => 30,
            'D' => 8,
            'E' => 10,
            'F' => 30,
            'G' => 10,
            'H' => 10,
            'I' => 25,
            'J' => 15,
            'K' => 25,
            'L' => 15,
        ];
    }

}
