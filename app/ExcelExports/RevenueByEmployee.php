<?php

namespace App\ExcelExports;

use App\Employee;
use App\Model\Common\Department;
use Spatie\Permission\Models\Role;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\Exportable;
use \Carbon\Carbon;

class RevenueByEmployee implements FromView, ShouldAutoSize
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

    public function forDepartment($department) {
        $this->department = $department;

        return $this;
    }

    public function forRole($role) {
        $this->role = $role;

        return $this;
    }

    public function forEmployee($employee) {
        $this->employee = $employee;

        return $this;
    }

    public function view(): View
    {
        $employees = Employee::revenueReport($this->startDate, $this->endDate, $this->department, $this->role, $this->employee)->get();
        $department = null;
        $role = null;
        if ($this->department) $department = Department::findOrFail($this->department);
        if ($this->role) $role = Role::findOrFail($this->role);
        $startDate = Carbon::parse($this->startDate)->format('d/m/Y');
        $endDate = Carbon::parse($this->endDate)->format('d/m/Y');
        return view('analytics.exports.revenue_by_employee', compact(['department', 'role', 'startDate', 'endDate', 'employees']));
    }
}
