<?php

namespace App\Http\Controllers\Division;

use App\Employee;
use App\ExcelExports\DivisionMarketDepartmentEmployeeExcel;
use App\ExcelExports\DivisionMarketReportExcel;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Helpers\NotificationHelper;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Province;
use App\Model\Common\ReportTemplate;
use App\Services\Division\DivisionMarketReportService;
use \stdClass;
use \Carbon\Carbon;
use Response;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth as FacadesAuth;
use Illuminate\Support\Facades\DB;

class DivisionMarketReportController extends Controller
{
    use ResponseTrait;

    public function index(Request $request)
    {
        $employees = Employee::leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->leftJoin('departments', 'employee_infos.department_id', '=', 'departments.id')
            ->select(['employees.id', DB::raw('CONCAT(departments.code, " - ", employee_infos.fullname) as name'), 'employee_infos.part_id', 'employee_infos.department_id', 'employee_infos.company_id'])
            ->get();
        $provinces = Province::query()->where('status', 1)->get();
        return view('division.report.index', compact('provinces', 'employees'));
    }

    public function searchData(Request $request)
    {
        $json = new \stdClass();
        $json->success = true;
        $json->draw = $request->draw;
        $result = (new DivisionMarketReportService())->getData($request);

        $paginate = new LengthAwarePaginator($result->forPage($request->current_page, $request->per_page)->values()->all(), $result->count(), $request->per_page, $request->current_page);

        $json->data = $paginate;
        return Response::json($json);
    }


    public function print(Request $request) {
        $json = new \stdClass();
        $json->success = true;
        $json->draw = $request->draw;
        $datas = (new DivisionMarketReportService())->getData($request);
        $result['CHI_TIET'] = (new DivisionMarketReportService())->getTablePrint($datas);
        $result['HEADER'] = FacadesAuth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_PHAN_CHIA_THI_TRUONG)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function export(Request $request) {
        $json = new \stdClass();
        $json->success = true;
        $json->draw = $request->draw;
        $datas = (new DivisionMarketReportService())->getData($request);

        $result['CHI_TIET'] = (new DivisionMarketReportService())->getTablePrint($datas);
        $result['HEADER'] = FacadesAuth::user()->info->company->header;
        $result['TITLE'] = 'Báo cáo thương hiệu - hãng sản xuất theo nhân viên, phòng ban phụ trách';
        $result['COLSPAN'] = 7;
        $result['WIDTH'] = 980;
        return (new DivisionMarketReportExcel())
            ->forData($result)
            ->download('bao_cao_phan_chia_thi_truong.xlsx');
    }

}
