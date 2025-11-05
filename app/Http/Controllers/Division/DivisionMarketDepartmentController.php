<?php

namespace App\Http\Controllers\Division;

use App\Employee;
use App\ExcelExports\DivisionMarketDepartmentExcel;
use App\ExcelExports\DivisionMarketDepartmentExportExcel;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Helpers\NotificationHelper;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\Province;
use App\Model\Common\ReportTemplate;
use App\Model\Division\Department\DivisionMarketDepartment;
use App\Model\Division\Department\DivisionMarketDepartmentHistory;
use App\Model\Division\Department\DivisionMarketDepartmentProvince;
use App\Model\Division\Department\DivisionMarketDepartmentProvinceVehicle;
use App\Model\Division\Employee\DivisionMarketDepartmentEmployee;
use App\Model\Division\Employee\DivisionMarketEmployee;
use \stdClass;
use \Carbon\Carbon;
use Response;
use Exception;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response as FacadesResponse;
use Illuminate\Support\Facades\Validator as FacadesValidator;
use Yajra\DataTables\DataTables;

class DivisionMarketDepartmentController extends Controller
{
    use ResponseTrait;

    public function index(Request $request)
    {
        $_type = $request->type ?: 'index';
        return view('division.department.index', compact(['_type']));
    }

    public function searchData(Request $request)
    {
        $objects = DivisionMarketDepartment::searchByFilter($request);
        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="' . route('division_market_department.show', $object->id) . '"  target="_blank">' . $object->code . '</a>';
            })
            ->editColumn('division_department_id', function ($object) {
                return  $object->department->name ?? '';
            })
            ->editColumn('created_by', function ($object) {
                if (!$object->created_by) {
                    return "<div class='product-name text-info'>" . $object->fullname . "</div>";
                }
                return "<div class='product-name text-info'>" . $object->employee_create->fullname . "</div>
                <div class='product-attributes d-none'>
                    <div style='max-width: 300px'>
                        <div class='mb-2'><u><b>Mail:</b></u></div>" . ($object->employee_create->email ?? '') .
                    "<div class='mt-2 mb-2'><u><b>Số điện thoại:</b></u></div>" . ($object->employee_create->info->telephone ?? '')
                    . "</div></div>";
            })
            ->editColumn('created_at', function ($object) {
                return $object->created_at ? $object->created_at->format("d/m/Y") : '';
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, DivisionMarketDepartment::STATUSES);
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                $result = $result. ' <a href="' . route('division_market_department.print', $object->id) . '" target="_blank" title="In" class="dropdown-item"><i class="fa fa-angle-right"></i> In</a>';
                $result = $result. ' <a href="' . route('division_market_department.excel', $object->id) . '" title="Xuất Excel" class="dropdown-item"><i class="fa fa-angle-right"></i> Xuất Excel</a>';
                if ($object->canEdit()) {
                    $result = $result . ' <a href="' . route('division_market_department.edit', $object->id) . '"  class="dropdown-item" title="Sửa yêu cầu"><i class="fa fa-angle-right"></i> Sửa</a>';
                    $result = $result . ' <a href="' . route('division_market_department.delete', $object->id) . '" title="Xóa yêu cầu" class="dropdown-item delete"><i class="fa fa-angle-right"></i> Xóa</a>';
                }
                $result = $result . '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'created_by', 'approved_by', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create(Request $request)
    {
        $info = auth()->user()->info;
        $ids = DivisionMarketDepartment::query()
            ->pluck('division_department_id')
            ->toArray();
        // if (auth()->user()->hasRole('Super Admin') || auth()->user()->can('Xem phân chia thị trường theo tổng công ty')) {
        //     $departments = Department::query()
        //         ->select('id as department_id', 'name')
        //         ->where('company_id', $info->company_id)->get();
        // } else {
        //     $departments = EmployeeManageDepartment::query()
        //         ->join('departments', 'departments.id', '=', 'employee_manage_departments.department_id')
        //         ->where('employee_manage_departments.employee_id', auth()->user()->id)
        //         ->where('employee_manage_departments.company_id', $info->company_id)->get();
        // }

        $departments = Department::query()
            ->select('id as department_id', 'name')
            ->where('status', 1)
            ->whereNotIn('id', $ids)
            ->where('company_id', $info->company_id)->get();

        $department_name = $info->department->name;
        $department_id = $info->department->id;
        // Get tỉnh thành
        $provinces = Province::query()->where('status', 1)->get();
        // Get data chỉ tiêu được giao cho phòng ban
        $objects = [];
        return view('division.department.create', compact(['objects', 'provinces', 'departments', 'department_id']));
    }


    public function store(Request $request)
    {
        $input = $request->all();
        $rule = [
            'note' => 'nullable|max:255',
            'division_department_id' => 'required|unique:division_market_departments,division_department_id',
            'provinces' => 'required|array|min:1',
            'provinces.*.province_id' => 'required|exists:provinces,id',
        ];

        $validate = FacadesValidator::make(
            $request->all(),
            $rule,
            [
                'division_department_id.unique' => 'Phòng ban đã lập phiếu phân chia thị trường',
            ]
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo phiếu phân chia thị trường thất bại!', $validate->errors());
        }

        FacadesDB::beginTransaction();
        $message = "Đã lưu thành công!";
        try {
            $input = $request->all();
            $object = new DivisionMarketDepartment();
            $object->code = randomString(16);
            $object->status = $request->status;
            $object->note = $request->note;
            $object->division_department_id = $request->division_department_id;
            $object->save();
            $object->generateCode();
            $object->synProvinces($input['provinces'], []);
            // Save history
            $history = new DivisionMarketDepartmentHistory();
            $history->code = $object->code;
            $history->status = $object->status;
            $history->note = $object->note;
            $history->division_department_id = $object->division_department_id;
            $history->division_market_department_id = $object->id;
            if ($request->status == 2) {
                $history->action = 'Duyệt phiếu';
            } else {
                $history->action = 'Tạo phiếu';
            }
            $history->save();
            $history->synProvinces($input['provinces']);
            FacadesDB::commit();
            return $this->responseSuccess($object, $message);
        } catch (Exception $e) {
            Log::error($e->getMessage());
            FacadesDB::rollBack();
            return $this->responseErrors('Lập phiếu phân chia thị trường thất bại');
        }
    }

    public function edit(Request $request, $id)
    {
        $info = auth()->user()->info;
        $object = DivisionMarketDepartment::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        // if (auth()->user()->hasRole('Super Admin') || auth()->user()->can('Xem phân chia thị trường theo tổng công ty')) {
        //     $departments = Department::query()
        //         ->select('id as department_id', 'name')
        //         ->where('company_id', $info->company_id)->get();
        // } else {
        //     $departments = EmployeeManageDepartment::query()
        //         ->join('departments', 'departments.id', '=', 'employee_manage_departments.department_id')
        //         ->where('employee_manage_departments.employee_id', auth()->user()->id)
        //         ->where('employee_manage_departments.company_id', $info->company_id)->get();
        // }
        
        $ids = DivisionMarketDepartment::query()
            ->where('division_department_id', '!=', $object->division_department_id)
            ->pluck('division_department_id')
            ->toArray();
        $departments = Department::query()
            ->select('id as department_id', 'name')
            ->whereNotIn('id', $ids)
            ->where('status', 1)
            ->where('company_id', $info->company_id)->get();

        //$department_id = 45;
        // Get tỉnh thành
        $provinces = Province::query()->where('status', 1)->get();
        $objects = DivisionMarketDepartment::getDataForEdit($id);
        return view('division.department.edit', compact(['objects', 'provinces', 'departments']));
    }

    public function update(Request $request, $id)
    {
        $object = DivisionMarketDepartment::findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Bạn không có quyền');
        }
        $input = $request->all();
        
        $rule = [
            'note' => 'nullable|max:255',
            'division_department_id' => 'required',
            'provinces' => 'required|array|min:1',
            'provinces.*.province_id' => 'required|exists:provinces,id',
        ];

        $validate = FacadesValidator::make(
            $request->all(),
            $rule,
        );

        if ($validate->fails()) {
            return $this->responseErrors('Cập nhật phiếu phân chia thị trường thất bại!', $validate->errors());
        }

        FacadesDB::beginTransaction();
        $message = "Đã lưu thành công!";
        try {
            $input = $request->all();
            $object->status = $request->status;
            $object->note = $request->note;
            $object->division_department_id = $request->division_department_id;
            $object->save();
            // Kiểm tra có phòng ban ở kế hoạch nhân viên không
            $divisionEmp = DivisionMarketDepartmentEmployee::where('division_department_id', $request->division_department_id)->first();
            if ($divisionEmp) {
                $divisionEmp = $divisionEmp->toArray();
            } else {
                $divisionEmp = [];
            }
            $object->synProvinces($input['provinces'], $divisionEmp);
            // Save history
            $history = new DivisionMarketDepartmentHistory();
            $history->code = $object->code;
            $history->status = $object->status;
            $history->note = $object->note;
            $history->division_department_id = $object->division_department_id;
            $history->division_market_department_id = $object->id;
            if ($request->status == 2) {
                $history->action = 'Duyệt phiếu';
            } else {
                $history->action = 'Sửa phiếu';
            }
            $history->save();
            $history->synProvinces($input['provinces']);
            FacadesDB::commit();
            return $this->responseSuccess($object, $message);
        } catch (Exception $e) {
            Log::error($e->getMessage());
            FacadesDB::rollBack();
            return $this->responseErrors('Cập nhật phiếu phân chia thị trường thất bại');
        }
    }

    public function show($id)
    {
        $info = auth()->user()->info;
        $object = DivisionMarketDepartment::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        // if (auth()->user()->hasRole('Super Admin') || auth()->user()->can('Xem phân chia thị trường theo tổng công ty')) {
        //     $departments = Department::query()
        //         ->select('id as department_id', 'name')
        //         ->where('company_id', $info->company_id)->get();
        // } else {
        //     $departments = EmployeeManageDepartment::query()
        //         ->join('departments', 'departments.id', '=', 'employee_manage_departments.department_id')
        //         ->where('employee_manage_departments.employee_id', auth()->user()->id)
        //         ->where('employee_manage_departments.company_id', $info->company_id)->get();
        // }

        $departments = Department::query()
            ->select('id as department_id', 'name')
            ->where('status', 1)
            ->where('company_id', $info->company_id)->get();

        // Get tỉnh thành
        $provinces = Province::query()->where('status', 1)->get();
        $objects = DivisionMarketDepartment::getDataForEdit($id);
        $created_by = $objects->employee_create->info->fullname;
        $created_time = $objects->created_at->format('d/m/Y');
        $historiesData = [];
        // Lấy lịch sử phiếu
        $histories = DivisionMarketDepartmentHistory::where('division_market_department_id', $id)
            ->with([
                'employee_create' => withInfo(true),
                'department'
            ])
            ->orderBy('created_at', 'asc')->get();
        if (count($histories) > 0) {
            foreach ($histories as $key => $h) {
                $historiesData[$key] = [
                    'updated_at' => Carbon::parse($h->updated_at)->format('d/m/Y H:i'),
                    'fullname' => $h->employee_create->info->department->code . '-' . $h->employee_create->fullname,
                    'action' => $h->action
                ];
                if (count($histories) > 1 && $h->action != 'Tạo phiếu') {
                    $historiesData[$key]['link'] = "<a href='". route('division_market_department.showHistory', [$h->id]) . "'>Xem phiên bản</a>";
                }
            }
        }
        $objects['histories'] = array_values($historiesData);
        return view('division.department.show', compact(['objects', 'provinces', 'departments', 'created_by','created_time']));
    }

    public function showHistory($id)
    {
        $info = auth()->user()->info;
        $object = DivisionMarketDepartmentHistory::findOrFail($id);
        // if (auth()->user()->hasRole('Super Admin') || auth()->user()->can('Xem phân chia thị trường theo tổng công ty')) {
        //     $departments = Department::query()
        //         ->select('id as department_id', 'name')
        //         ->where('company_id', $info->company_id)->get();
        // } else {
        //     $departments = EmployeeManageDepartment::query()
        //         ->join('departments', 'departments.id', '=', 'employee_manage_departments.department_id')
        //         ->where('employee_manage_departments.employee_id', auth()->user()->id)
        //         ->where('employee_manage_departments.company_id', $info->company_id)->get();
        // }

        $departments = Department::query()
            ->select('id as department_id', 'name')
            ->where('status', 1)
            ->where('company_id', $info->company_id)->get();

        // Get tỉnh thành
        $provinces = Province::query()->where('status', 1)->get();
        $objects = DivisionMarketDepartmentHistory::getDataForEdit($id);
        $created_by = $objects->employee_create->info->fullname;
        $created_time = $objects->created_at->format('d/m/Y');
        // Lấy lịch sử phiếu
        return view('division.department.show_history', compact(['objects', 'provinces', 'departments', 'created_by','created_time']));
    }

    public function delete($id)
    {
        $object = DivisionMarketDepartment::findOrFail($id);
        if (!$object->canEdit()) {
            $notificationMsg = array(
                "message" => "Không thể xóa yêu cầu lập chỉ tiêu nhân viên!",
                "alert-type" => "warning"
            );
            return back()->with($notificationMsg);
        }

        DivisionMarketDepartmentProvince::where('parent_id', $object->id)->delete();
        DivisionMarketDepartmentProvinceVehicle::where('division_market_department_id', $object->id)->delete();
        $object->delete();

        $message = array(
            "message" => "Xóa yêu cầu thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('division_market_department.index')->with($message);
    }

    public function printList(Request $request)
    {
        $objects = DivisionMarketDepartment::searchByFilter($request)->get();
        $result['HEADER'] = auth()->user()->info->company->header;
        $result['CHI_TIET'] = DivisionMarketDepartment::getListTableAttribute($objects);

        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_PHIEU_PHAN_CHIA_THI_TRUONG_PHONG_BAN)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request)
    {
        $objects = DivisionMarketDepartment::searchByFilter($request)->get();
        $result['HEADER'] = auth()->user()->info->company->header;
        $result['TITLE'] = 'Danh sách phiếu phân chia thị trường theo phòng ban';
        $result['CHI_TIET'] = DivisionMarketDepartment::getListTableAttribute($objects);

        return (new DivisionMarketDepartmentExportExcel())
            ->forData($result)
            ->download('danh_sach_phieu_phan_chia_thi_truong_theo_phong_ban.xlsx');

    }

    public function print($id, Request $request)
    {
        $info = auth()->user()->info;
        $object = DivisionMarketDepartment::findOrFail($id);

        // Get tỉnh thành
        $provinces = Province::query()->where('status', 1)->get();
        $objects = DivisionMarketDepartment::getDataForEdit($id);
        $created_by = $objects->employee_create->info->fullname;
        $created_time = $objects->created_at->format('d/m/Y');
        $historiesData = [];
        // Lấy lịch sử phiếu
        $histories = DivisionMarketDepartmentHistory::where('division_market_department_id', $id)
            ->with([
                'employee_create' => withInfo(true),
                'department'
            ])
            ->orderBy('created_at', 'asc')->get();
        if (count($histories) > 0) {
            foreach ($histories as $key => $h) {
                $historiesData[$key] = [
                    'updated_at' => Carbon::parse($h->updated_at)->format('d/m/Y H:i'),
                    'fullname' => $h->employee_create->info->department->code . '-' . $h->employee_create->fullname,
                    'action' => $h->action
                ];
                if (count($histories) > 1 && $h->action != 'Tạo phiếu') {
                    $historiesData[$key]['link'] = "<a href='". route('division_market_department.showHistory', [$h->id]) . "'>Xem phiên bản</a>";
                }
            }
        }
        $objects['histories'] = array_values($historiesData);
        $data = DivisionMarketDepartment::getPrintDataAttribute($objects);
        $template = ReportTemplate::where('id', ReportTemplate::PHIEU_PHAN_CHIA_THI_TRUONG_PHONG_BAN)->firstOrFail();
        $template = fillReport($template->template, $data);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }


    public function excel($id, Request $request)
    {
        $objects = DivisionMarketDepartment::getDataForEdit($id);
        $data = DivisionMarketDepartment::getExcelDataAttribute($objects);
        $data['COLSPAN'] = 7;
        return (new DivisionMarketDepartmentExcel())
            ->forData($data)
            ->download('phieu_phan_chia_thi_truong_theo_phong_ban.xlsx');

    }

}
