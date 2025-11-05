<?php

namespace App\ExcelExports;

use App\Model\Sale\Customer;
use App\Model\Sale\CustomerGroup;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\Exportable;
use \Carbon\Carbon;

class RevenueByCustomer implements FromView, ShouldAutoSize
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

    public function forType($type) {
        $this->type = $type;

        return $this;
    }

    public function forGroup($group) {
        $this->group = $group;

        return $this;
    }

    public function view(): View
    {
        $customers = Customer::revenueReport($this->startDate, $this->endDate, $this->type, $this->group)->get();
        $type = $this->type;
        $group = null;
        if ($this->group) $group = CustomerGroup::findOrFail($this->group);
        $startDate = Carbon::parse($this->startDate)->format('d/m/Y');
        $endDate = Carbon::parse($this->endDate)->format('d/m/Y');
        return view('analytics.exports.revenue_by_customer', compact(['type', 'group', 'startDate', 'endDate', 'customers']));
    }
}
