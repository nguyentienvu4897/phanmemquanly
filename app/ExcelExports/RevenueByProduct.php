<?php

namespace App\ExcelExports;

use App\Product;
use App\Model\Product\Category;
use App\Model\Product\Group;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\Exportable;
use \Carbon\Carbon;

class RevenueByProduct implements FromView, ShouldAutoSize
{
    use Exportable;

    public function fromDate($date) {
        $this->startDate = $date;

        return $this;
    }

    public function toDate($date) {
        $this->endDate = $date;

        return $this;
    }

    public function forGroup($group) {
        $this->group = $group;

        return $this;
    }

    public function view(): View
    {
        $products = Product::revenueReport($this->startDate, $this->endDate, $this->group)->get();
        $group = Group::find($this->group);
        $startDate = Carbon::parse($this->startDate)->format('d/m/Y');
        $endDate = Carbon::parse($this->endDate)->format('d/m/Y');
        return view('analytics.exports.revenue_by_product', compact(['category', 'group', 'startDate', 'endDate', 'products']));
    }
}
