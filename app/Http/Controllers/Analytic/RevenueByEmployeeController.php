<?php

namespace App\Http\Controllers\Analytic;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\ExcelExports\RevenueByEmployee;
use Spatie\Permission\Models\Role;
use App\Employee;
use App\Model\Common\Department;
use \Carbon\Carbon;
use FastPDF;
use stdClass;
use Response;

class RevenueByEmployeeController extends Controller
{
    // Hàm phân trang, search cho datatable
    public function searchData(Request $request)
    {
        $employees = Employee::revenueReport($request->startDate, $request->endDate, $request->department, $request->role, $request->employee);

        if (empty($request->get('order'))) {
            $employees = $employees->orderBy('fullname', 'ASC');
        }

        return Datatables::of($employees)
            ->editColumn('tong_gt_bao_gia', function ($employee) {
                return formatCurrency($employee->tong_gt_bao_gia);
            })
            ->editColumn('tong_giam_gia', function ($employee) {
                return formatCurrency($employee->tong_giam_gia);
            })
            ->editColumn('tong_gui_gia', function ($employee) {
                return formatCurrency($employee->tong_gui_gia);
            })
            ->make(true);
    }

    // Xuất Excel
    public function exportExcel(Request $request) {
        return (new RevenueByEmployee)
            ->forDepartment($request->department)
            ->forRole($request->role)
            ->forEmployee($request->employee)
            ->fromDate($request->startDate)
            ->toDate($request->endDate)
            ->download('Bao_cao_doanh_thu_theo_nhan_vien.xlsx');
    }

    // Xuất PDF
    public function exportPDF(Request $request) {
        $employees = Employee::revenueReport($request->startDate, $request->endDate, $request->department, $request->role, $request->employee)->get();
        $department = null;
        $role = null;
        if ($request->department) $department = Department::findOrFail($request->department);
        if ($request->role) $role = Role::findOrFail($request->role);
        $startDate = Carbon::parse($request->get('startDate'))->format('d/m/Y');
        $endDate = Carbon::parse($request->get('endDate'))->format('d/m/Y');
        $pdf = FastPDF::loadView('analytics.exports.revenue_by_employee', compact(['department', 'role', 'startDate', 'endDate', 'employees']));
        return $pdf->download('Bao_cao_doanh_thu_theo_nhan_vien.pdf');
    }

    // Tính tổng số liệu trên báo cáo
    public function summary(Request $request) {
        $data = Employee::summaryRevenueReport($request->startDate, $request->endDate, $request->department, $request->role, $request->employee);
        $json = new stdClass();

        $json->success = true;
        $json->data = [
            'sl_bao_gia' => $data[0]->sl_bao_gia,
            'tong_gt_bao_gia' => formatCurrency($data[0]->tong_gt_bao_gia),
            'tong_giam_gia' => formatCurrency($data[0]->tong_giam_gia),
            'tong_gui_gia' => formatCurrency($data[0]->tong_gui_gia),
        ];
        return Response::json($json);
    }
}
