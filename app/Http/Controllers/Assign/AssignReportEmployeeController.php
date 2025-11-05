<?php

namespace App\Http\Controllers\Assign;

use App\Employee;
use App\ExcelExports\AssignEmployeeBrandReportServiceExcel;
use App\Helpers\CmcS3Helper;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Helpers\NotificationHelper;
use App\Http\Traits\ResponseTrait;
use App\Jobs\AssignEmployeeBrandReportServiceJob;
use App\Model\Assign\AssignEmployeeBallot;
use App\Model\Assign\AssignEmployeeBrand;
use App\Model\Assign\AssignEmployeeManufacture;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\ReportTemplate;
use App\Model\Order\AssignDepartmentBallot\AssignDepartmentBallot;
use App\Model\Order\AssignDepartmentBallot\AssignDepartmentManufacture;
use App\Model\Order\AssignDepartmentBallot\AssignHistory;
use \stdClass;
use \Carbon\Carbon;
use Response;
use Illuminate\Pagination\LengthAwarePaginator;
use Exception;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator as FacadesValidator;
use Yajra\DataTables\DataTables;
use App\Model\Warehouse\InventoryDiscrepancyHandlingImport;
use App\Services\AssignDepartmentBrand\AssignEmployeeBrandReportService;

class AssignReportEmployeeController extends Controller
{
    use ResponseTrait;

    public function reportAssignEmployeeBrands(Request $request) {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thương hiệu hãng sản xuất theo nhân viên, phòng ban phụ trách theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thương hiệu hãng sản xuất theo nhân viên, phòng ban phụ trách theo công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thương hiệu hãng sản xuất theo nhân viên, phòng ban phụ trách theo phòng ban'),
        ];
        $department_ids = AssignEmployeeBallot::query()->pluck('department_in_charge_id')->toArray();
        $departments = Department::where('status', 1)
            ->select(['id', 'name', 'code', 'company_id'])
            ->orderBy('name', 'ASC');
        if ($department_ids) {
            $departments = $departments->whereIn('id', $department_ids);
        }
        $departments = $departments->get();
        $employee_brand_ids = AssignEmployeeManufacture::query()->pluck('brand_employee_id')->toArray();
        $employee_buy_ids = AssignEmployeeManufacture::query()->pluck('buy_employee_id')->toArray();
        $employeesBrands = Employee::leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select([
                'employees.id',
                'employee_infos.fullname as name',
                'employee_infos.department_id',
                'employee_infos.company_id'
            ])
            ->whereHas('info', function ($q) use ($request) {
                $q->where('employee_infos.status', 1);
            })
            ->whereIn('employees.id', $employee_brand_ids ?? [])
            ->distinct()
            ->get();

        $employeesBuys = Employee::leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select([
                'employees.id',
                'employee_infos.fullname as name',
                'employee_infos.department_id',
                'employee_infos.company_id'
            ])
            ->whereHas('info', function ($q) use ($request) {
                $q->where('employee_infos.status', 1);
            })
            ->whereIn('employees.id', $employee_buy_ids ?? [])
            ->distinct()
            ->get();


        return view('assign_employee_brand.report.assign_employee_brand_report', compact('permissions', 'departments', 'employeesBrands', 'employeesBuys'));
    }

    public function reportAssignEmployeeBrandsSearchData(Request $request) {
        $json = new \stdClass();
        $json->success = true;
        $json->draw = $request->draw;
        $result = (new AssignEmployeeBrandReportService())->getData($request);

        $paginate = new LengthAwarePaginator($result->forPage($request->current_page, $request->per_page)->values()->all(), $result->count(), $request->per_page, $request->current_page);

        $json->data = $paginate;
        return Response::json($json);
    }

    public function reportAssignEmployeeBrandsPrint(Request $request) {
        $json = new \stdClass();
        $json->success = true;
        $json->draw = $request->draw;
        $result = (new AssignEmployeeBrandReportService())->getData($request);

        $paginate = new LengthAwarePaginator($result->forPage($request->current_page, $request->per_page)->values()->all(), $result->count(), $request->per_page, $request->current_page);

        $json->data = $paginate;
        $result['CHI_TIET'] = (new AssignEmployeeBrandReportService())->getTablePrint($json, $request->type);
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_THUONG_HIEU_HANG_SAN_XUAT_THEO_NHAN_VIEN_PHONG_BAN_PHU_TRACH)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function reportAssignEmployeeBrandsExport(Request $request) {
        $json = new \stdClass();
        $json->success = true;
        $json->draw = $request->draw;
        $result = (new AssignEmployeeBrandReportService())->getData($request);

        $paginate = new LengthAwarePaginator($result->forPage($request->current_page, $request->per_page)->values()->all(), $result->count(), $request->per_page, $request->current_page);

        $json->data = $paginate;

        if ($request->type == 1) {
            $count = count($json->data) + $json->data->reduce(function($acc, $cur){
                $count_brand = $cur['employee']->reduce(function($acc1, $cur1) {
                    return $acc1 + $cur1['brands']->reduce(function($acc2, $cur2) {
                        return $acc2 + count($cur2['manufactures']);
                    }, 0);
                }, 0);
                return $acc + count($cur['employee']) + $count_brand;
            }, 0);
        } else {
            $count = count($json->data) + $json->data->reduce(function($acc, $cur){
                return $acc + count($cur['employee']) + $cur['employee']->reduce(function($acc1, $cur1) {
                    return $acc1 + count($cur1['manufactures']);
                }, 0);
            }, 0);
        }

        if ($count < 2000) {
            $result['CHI_TIET'] = (new AssignEmployeeBrandReportService())->getTablePrint($json, $request->type);
            $result['HEADER'] = Auth::user()->info->company->header;
            $result['TITLE'] = 'Báo cáo thương hiệu - hãng sản xuất theo nhân viên, phòng ban phụ trách';
            $result['COLSPAN'] = 5;
            $result['WIDTH'] = 980;
            return (new AssignEmployeeBrandReportServiceExcel())
                ->forData($result)
                ->download('bao_cao_thuong_hieu_hang_san_xuat_theo_nhan_vien_phong_ban_phu_trach.xlsx');
        } else {
            $user = auth()->user();
            AssignEmployeeBrandReportServiceJob::dispatch($user, $json, $request->type);
            $message = array(
                "message" => "Báo cáo thương hiệu - hãng sản xuất theo nhân viên, phòng ban phụ trách sẽ được gửi về mail sau ít phút!",
                "alert-type" => "success"
            );

            return redirect()->back()->with($message);
        }
    }
}
