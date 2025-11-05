<?php

namespace App\Http\Controllers\Analytic;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\ExcelExports\RevenueByCustomer;
use App\Model\Sale\Customer;
use App\Model\Sale\CustomerGroup;
use \Carbon\Carbon;
use FastPDF;
use stdClass;
use Response;
use App\Quotation;
use App\Employee;

class RevenueByCustomerController extends Controller
{
    // Hàm phân trang, search cho datatable
    public function searchData(Request $request)
    {
        $customers = Customer::revenueReport($request->startDate, $request->endDate, $request->type, $request->group);

        if (empty($request->get('order'))) {
            $customers = $customers->orderBy('fullname', 'ASC');
        }

        return Datatables::of($customers)
            ->editColumn('sl_bao_gia', function ($customer) {
                return '<a class="sl-bao-gia" href="javascript:void(0)" data-customer="'.$customer->id.'">'.$customer->sl_bao_gia.'</a>';
            })
            ->editColumn('tong_gt_bao_gia', function ($customer) {
                return formatCurrency($customer->tong_gt_bao_gia);
            })
            ->editColumn('tong_giam_gia', function ($customer) {
                return formatCurrency($customer->tong_giam_gia);
            })
            ->editColumn('tong_gui_gia', function ($customer) {
                return formatCurrency($customer->tong_gui_gia);
            })
            ->rawColumns(['sl_bao_gia'])
            ->make(true);
    }

    // Xuất Excel
    public function exportExcel(Request $request) {
        return (new RevenueByCustomer)
            ->forType($request->type)
            ->forGroup($request->group)
            ->fromDate($request->startDate)
            ->toDate($request->endDate)
            ->download('Bao_cao_doanh_thu_theo_khach_hang.xlsx');
    }

    // Xuất PDF
    public function exportPDF(Request $request) {
        $customers = Customer::revenueReport($request->startDate, $request->endDate, $request->type, $request->group)->get();
        $type = $request->type;
        $group = null;
        if ($request->group) $group = CustomerGroup::findOrFail($request->group);
        $startDate = Carbon::parse($request->startDate)->format('d/m/Y');
        $endDate = Carbon::parse($request->endDate)->format('d/m/Y');
        $pdf = FastPDF::loadView('analytics.exports.revenue_by_customer', compact(['type', 'group', 'startDate', 'endDate', 'customers']));
        return $pdf->download('Bao_cao_doanh_thu_theo_khach_hang.pdf');
    }

    // Tính tổng số liệu trên báo cáo
    public function summary(Request $request) {
        $data = Customer::summaryRevenueReport($request->startDate, $request->endDate, $request->type, $request->group);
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

    // Lấy danh sách nhân viên đang báo giá cho khách hàng
    public function getEmployeeOfCustomer(Request $request, $customer_id) {
        $quotations = Quotation::where('customer_id', $customer_id)->where('status', 1);

        if (!empty($request->startDate)) {
            $quotations = $quotations->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $quotations = $quotations->where('created_at', '<=', $request->endDate);
        }

        $employee_ids = $quotations->pluck('created_by')->toArray();
        $employees = Employee::whereIn('id', $employee_ids)->select(['id', 'employee_info_id'])
        ->with([
            'info' => function($q) {
                $q->select(['id', 'fullname', 'telephone']);
            }
        ])->get();

        $json = new stdClass();
        $json->success = true;
        $json->data = $employees;
        return Response::json($json);
    }
}
