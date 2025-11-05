<?php

namespace App\Http\Controllers\Division;

use App\Employee;
use App\ExcelExports\DivisionMarketDepartmentEmployeeExcel;
use App\ExcelExports\DivisionMarketEmployeeExportExcel;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Helpers\NotificationHelper;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\Province;
use App\Model\Common\ReportTemplate;
use App\Model\Common\VehicleManufact;
use App\Model\Division\Department\DivisionMarketDepartmentProvince;
use App\Model\Division\Department\DivisionMarketDepartmentProvinceVehicle;
use App\Model\Division\Employee\DivisionMarketDepartmentEmployee;
use App\Model\Division\Employee\DivisionMarketDepartmentEmployeeHistory;
use App\Model\Division\Employee\DivisionMarketEmployee;
use App\Model\Division\Employee\DivisionMarketEmployeeProvince;
use App\Model\Division\Employee\DivisionMarketEmployeeProvinceVehicle;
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
use DB;
use Illuminate\Support\Facades\Auth as FacadesAuth;

class DivisionMarketEmployeeController extends Controller
{
    use ResponseTrait;

    public function index(Request $request)
    {
        $_type = $request->type ?: 'index';
        return view('division.employee.index', compact(['_type']));
    }

    public function forApprover(Request $request)
    {
        $_type = 'for-approved';
        return view('division.employee.approver_index', compact(['_type']));
    }

    public function searchData(Request $request)
    {
        $objects = DivisionMarketDepartmentEmployee::searchByFilter($request);
        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="' . route('division_market_employee.show', $object->id) . '"  target="_blank">' . $object->code . '</a>';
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
                return getStatus($object->status, DivisionMarketDepartmentEmployee::STATUSES);
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                $result = $result. ' <a href="' . route('division_market_employee.print', $object->id) . '" target="_blank" title="In" class="dropdown-item"><i class="fa fa-angle-right"></i> In</a>';
                $result = $result. ' <a href="' . route('division_market_employee.excel', $object->id) . '" title="Xuất Excel" class="dropdown-item"><i class="fa fa-angle-right"></i> Xuất Excel</a>';
                if ($object->canEdit()) {
                    $result = $result . ' <a href="' . route('division_market_employee.edit', $object->id) . '"  class="dropdown-item" title="Sửa yêu cầu"><i class="fa fa-angle-right"></i> Sửa</a>';
                    $result = $result . ' <a href="' . route('division_market_employee.delete', $object->id) . '" title="Xóa yêu cầu" class="dropdown-item delete"><i class="fa fa-angle-right"></i> Xóa</a>';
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
        $ids = DivisionMarketDepartmentEmployee::query()
            ->pluck('division_department_id')
            ->toArray();
        if (auth()->user()->hasRole('Super Admin') || auth()->user()->can('Xem phân chia thị trường nhân viên theo tổng công ty')) {
            $departments = Department::query()
                ->select('id as department_id', 'name')
                ->where('status', 1)
                ->whereNotIn('id', $ids)
                ->where('company_id', $info->company_id)
                ->get();
        } else {
            $departments = EmployeeManageDepartment::query()
                ->join('departments', 'departments.id', '=', 'employee_manage_departments.department_id')
                ->whereNotIn('departments.id', $ids)
                ->where('departments.status', 1)
                ->where('employee_manage_departments.employee_id', auth()->user()->id)
                ->where('employee_manage_departments.company_id', $info->company_id)->get();
        }

        // $departments = Department::query()
        //     ->select('id as department_id', 'name')
        //     ->where('status', 1)
        //     ->where('company_id', $info->company_id)->get();

        $department_name = $info->department->name;
        $department_id = $info->department->id;
        // lấy tỉnh được phòng phân công
        $departmentProduct = DivisionMarketDepartmentProvince::whereHas('marketDepartment', function($q) use ($department_id) {
            $q->where('division_department_id', $department_id)
            ->where('status', 2);
        })
        ->pluck('province_id');
        // Lấy hãng xe được phân công
        $departmentManufactIDs = DivisionMarketDepartmentProvinceVehicle::whereHas('marketProvince.marketDepartment', function($q) use ($department_id) {
            $q->where('division_department_id', $department_id)
                ->where('status', 2);
        })
        ->pluck('vehicle_manufact_id');

        $vehicleManufacts = VehicleManufact::where('status', 1)
                ->select(['id', 'name'])
                ->whereIn('id', $departmentManufactIDs)
                ->orderBy('name', 'ASC')
                ->get();

        // Get tỉnh thành
        $provinces = Province::query()
            ->where('status', 1)
            ->whereIn('id', $departmentProduct)
            ->get();
        // $employees = Employee::leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
        //     ->leftJoin('departments', 'employee_infos.department_id', '=', 'departments.id')
        //     ->select(['employees.id as employee_id','employee_infos.code', DB::raw('CONCAT(departments.code, " - ", employee_infos.fullname) as name'), 'departments.code as department_code', 'employee_infos.part_id', 'employee_infos.department_id', 'employee_infos.company_id'])
        //     ->where('employees.status', 1)
        //     ->where('departments.id', $department_id)
        //     ->get()
        //     ->toArray();
        // Get data chỉ tiêu được giao cho phòng ban
        $objects = [];
        // $objects['department_name'] = $department_name;
        $objects['division_department_id'] = 'none';
        //$objec≈ts['employees'] = $employees;
        return view('division.employee.create', compact(['objects', 'provinces', 'departments', 'department_id', 'vehicleManufacts']));
    }


    public function store(Request $request)
    {
        $input = $request->all();
        if ($input['division_department_id'] == 'none') {
            $input['division_department_id'] = '';
        }
        $rule = [
            'note' => 'nullable|max:255',
            'division_department_id' => 'required|unique:division_market_department_employees,division_department_id',
            'employees' => 'required',
            'employees.*.provinces' => 'nullable',
            'employees.*.provinces.*.province_id' => 'required|exists:provinces,id',
        ];

        $validate = FacadesValidator::make(
            $input,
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
            $object = new DivisionMarketDepartmentEmployee();
            $object->code = randomString(16);
            $object->status = $request->status;
            $object->note = $request->note;
            $object->division_department_id = $request->division_department_id;
            $object->save();
            $object->generateCode();
            $object->synEmployees($input['employees']);
            if ($object->status == DivisionMarketDepartmentEmployee::CHO_DUYET) {
                foreach (Employee::withPermission('Duyệt phiếu phân chia thị trường theo nhân viên', $object->company_id) as $user) {
                    $content = "Bạn có một yêu cầu phiếu phân chia thị trường cần duyệt từ " . auth()->user()->fullname;
                    $url = route("division_market_employee.show", $object->id, false);
                    $message = "Yêu cầu duyệt phiếu phân chia thị trường đã được gữi!";
                    // $object->approved_by = $user;
                    $object->received_time = Carbon::now()->format('Y-m-d H:i:s');
                    $object->save();
                    NotificationHelper::sendNotify($user, $url, $content, $object->employee_id);
                }
            }
            // Save history
            $history = new DivisionMarketDepartmentEmployeeHistory();
            $history->code = $object->code;
            $history->status = $object->status;
            $history->note = $object->note;
            $history->division_department_id = $object->division_department_id;
            $history->division_market_department_employee_id = $object->id;
            if ($request->status == 3) {
                $history->action = 'Chờ duyệt phiếu';
            } else {
                $history->action = 'Tạo phiếu';
            }
            $history->save();
            $history->synEmployees($input['employees']);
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
        $object = DivisionMarketDepartmentEmployee::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $ids = DivisionMarketDepartmentEmployee::query()
            ->where('division_department_id', '!=', $object->division_department_id)
            ->pluck('division_department_id')
            ->toArray();
        if (auth()->user()->hasRole('Super Admin') || auth()->user()->can('Xem phân chia thị trường nhân viên theo tổng công ty')) {
            $departments = Department::query()
                ->select('id as department_id', 'name')
                ->where('status', 1)
                ->whereNotIn('id', $ids)
                ->where('company_id', $info->company_id)
                ->get();
        } else {
            $departments = EmployeeManageDepartment::query()
                ->join('departments', 'departments.id', '=', 'employee_manage_departments.department_id')
                ->where('status', 1)
                ->whereNotIn('departments.id', $ids)
                ->where('employee_manage_departments.employee_id', auth()->user()->id)
                ->where('employee_manage_departments.company_id', $info->company_id)
                ->get();
        }

        // $departments = Department::query()
        //     ->select('id as department_id', 'name')
        //     ->where('status', 1)
        //     ->where('company_id', $info->company_id)->get();

        $department_id = $object->division_department_id;

        // lấy tỉnh được phòng phân công
        $departmentProduct = DivisionMarketDepartmentProvince::whereHas('marketDepartment', function($q) use ($department_id) {
                $q->where('division_department_id', $department_id)
                ->where('status', 2);
            })
            ->pluck('province_id');

        // Lấy hãng xe được phân công
        $departmentManufactIDs = DivisionMarketDepartmentProvinceVehicle::whereHas('marketProvince.marketDepartment', function($q) use ($department_id) {
            $q->where('division_department_id', $department_id)
            ->where('status', 2);;
        })
        ->pluck('vehicle_manufact_id');

        $vehicleManufacts = VehicleManufact::where('status', 1)
                ->select(['id', 'name'])
                ->whereIn('id', $departmentManufactIDs)
                ->orderBy('name', 'ASC')
                ->get();

        // Get tỉnh thành
        $provinces = Province::query()
            ->where('status', 1)
            ->whereIn('id', $departmentProduct)
            ->get();
        $objects = DivisionMarketDepartmentEmployee::getDataForEdit($id);
        return view('division.employee.edit', compact(['objects', 'provinces', 'departments', 'vehicleManufacts']));
    }

    public function update(Request $request, $id)
    {
        $object = DivisionMarketDepartmentEmployee::findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Bạn không có quyền');
        }
        $input = $request->all();

        $input = $request->all();
        if ($input['division_department_id'] == 'none') {
            $input['division_department_id'] = '';
        }
        $rule = [
            'note' => 'nullable|max:255',
            'division_department_id' => 'required',
            'employees' => 'required',
            'employees.*.provinces' => 'nullable',
            'employees.*.provinces.*.province_id' => 'required|exists:provinces,id',
        ];

        $validate = FacadesValidator::make(
            $input,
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
            $object->synEmployees($input['employees']);
            if ($object->status == DivisionMarketDepartmentEmployee::CHO_DUYET) {
                foreach (Employee::withPermission('Duyệt phiếu phân chia thị trường theo nhân viên', $object->company_id) as $user) {
                    $content = "Bạn có một yêu cầu phiếu phân chia thị trường cần duyệt từ " . auth()->user()->fullname;
                    $url = route("division_market_employee.show", $object->id, false);
                    $message = "Yêu cầu duyệt phiếu phân chia thị trường đã được gữi!";
                    // $object->approved_by = $user;
                    $object->received_time = Carbon::now()->format('Y-m-d H:i:s');
                    $object->save();
                    NotificationHelper::sendNotify($user, $url, $content, $object->employee_id);
                }
            }
            // Save history
            $history = new DivisionMarketDepartmentEmployeeHistory();
            $history->code = $object->code;
            $history->status = $object->status;
            $history->note = $object->note;
            $history->division_department_id = $object->division_department_id;
            $history->division_market_department_employee_id = $object->id;
            if ($request->status == 3) {
                $history->action = 'Chờ duyệt phiếu';
            } else {
                $history->action = 'Sửa phiếu';
            }
            $history->save();
            $history->synEmployees($input['employees']);
            FacadesDB::commit();
            return $this->responseSuccess($object, $message);
        } catch (Exception $e) {
            dd($e);
            Log::error($e->getMessage());
            FacadesDB::rollBack();
            return $this->responseErrors('Cập nhật phiếu phân chia thị trường thất bại');
        }
    }

    public function show($id)
    {
        $info = auth()->user()->info;
        $object = DivisionMarketDepartmentEmployee::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        // if (auth()->user()->hasRole('Super Admin') || auth()->user()->can('Xem phân chia thị trường nhân viên theo tổng công ty')) {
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

        $department_id = $object->division_department_id;

        // lấy tỉnh được phòng phân công
        $departmentProduct = DivisionMarketDepartmentProvince::whereHas('marketDepartment', function($q) use ($department_id) {
                $q->where('division_department_id', $department_id);
            })
            ->pluck('province_id');

        // Lấy hãng xe được phân công
        $departmentManufactIDs = DivisionMarketDepartmentProvinceVehicle::whereHas('marketProvince.marketDepartment', function($q) use ($department_id) {
            $q->where('division_department_id', $department_id);
        })
        ->pluck('vehicle_manufact_id');

        $vehicleManufacts = VehicleManufact::where('status', 1)
                ->select(['id', 'name'])
                ->whereIn('id', $departmentManufactIDs)
                ->orderBy('name', 'ASC')
                ->get();

        // Get tỉnh thành
        $provinces = Province::query()
            ->where('status', 1)
            ->whereIn('id', $departmentProduct)
            ->get();

        $objects = DivisionMarketDepartmentEmployee::getDataForShow($id);
        $created_by = $objects->employee_create->info->fullname;
        $created_time = $objects->created_at->format('d/m/Y');
        $historiesData = [];
        // Lấy lịch sử phiếu
        $histories = DivisionMarketDepartmentEmployeeHistory::where('division_market_department_employee_id', $id)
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
                    $historiesData[$key]['link'] = "<a href='". route('division_market_employee.showHistory', [$h->id]) . "'>Xem phiên bản</a>";
                }
            }
        }
        $objects['histories'] = array_values($historiesData);
        return view('division.employee.show', compact(['objects', 'provinces', 'departments', 'created_by','created_time', 'vehicleManufacts']));
    }

    public function showHistory($id)
    {
        $info = auth()->user()->info;
        $object = DivisionMarketDepartmentEmployeeHistory::findOrFail($id);
        // if (auth()->user()->hasRole('Super Admin') || auth()->user()->can('Xem phân chia thị trường nhân viên theo tổng công ty')) {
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

        $objects = DivisionMarketDepartmentEmployeeHistory::getDataForEdit($id);
        $created_by = $objects->employee_create->info->fullname;
        $created_time = $objects->created_at->format('d/m/Y');
        // Lấy lịch sử phiếu
        return view('division.employee.show_history', compact(['objects', 'departments', 'created_by','created_time']));
    }

    public function delete($id)
    {
        $object = DivisionMarketDepartmentEmployee::findOrFail($id);
        if (!$object->canEdit()) {
            $notificationMsg = array(
                "message" => "Không thể xóa yêu cầu lập chỉ tiêu nhân viên!",
                "alert-type" => "warning"
            );
            return back()->with($notificationMsg);
        }

        DivisionMarketEmployee::where('parent_id', $object->id)->delete();
        DivisionMarketEmployeeProvince::where('division_market_department_employee_id', $object->id)->delete();
        DivisionMarketEmployeeProvinceVehicle::where('division_market_department_employee_id', $object->id)->delete();
        $object->delete();

        $message = array(
            "message" => "Xóa yêu cầu thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('division_market_employee.index')->with($message);
    }

    public function printList(Request $request)
    {
        $objects = DivisionMarketDepartmentEmployee::searchByFilter($request)->get();
        $result['HEADER'] = auth()->user()->info->company->header;
        $result['CHI_TIET'] = DivisionMarketDepartmentEmployee::getListTableAttribute($objects);

        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_PHIEU_PHAN_CHIA_THI_TRUONG_NHAN_VIEN)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request)
    {
        $objects = DivisionMarketDepartmentEmployee::searchByFilter($request)->get();
        $result['HEADER'] = auth()->user()->info->company->header;
        $result['TITLE'] = 'Danh sách phiếu phân chia thị trường theo nhân viên';
        $result['CHI_TIET'] = DivisionMarketDepartmentEmployee::getListTableAttribute($objects);

        return (new DivisionMarketEmployeeExportExcel())
            ->forData($result)
            ->download('danh_sach_phieu_phan_chia_thi_truong_theo_nhan_vien.xlsx');

    }

    public function print($id, Request $request)
    {
        $info = auth()->user()->info;
        $objects = DivisionMarketDepartmentEmployee::getDataForShow($id);
        $data = DivisionMarketDepartmentEmployee::getPrintDataAttribute($objects);
        $template = ReportTemplate::where('id', ReportTemplate::PHIEU_PHAN_CHIA_THI_TRUONG_NHAN_VIEN)->firstOrFail();
        $template = fillReport($template->template, $data);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }


    public function excel($id, Request $request)
    {
        $objects = DivisionMarketDepartmentEmployee::getDataForShow($id);
        $data = DivisionMarketDepartmentEmployee::getExcelDataAttribute($objects);
        $data['COLSPAN'] = 5;
        return (new DivisionMarketDepartmentEmployeeExcel())
            ->forData($data)
            ->download('phieu_phan_chia_thi_truong_theo_nhan_vien.xlsx');

    }

    public function getDataDepartment(Request $request)
    {
        $json = new stdClass();
        $json->success = true;
        $info = auth()->user()->info;
        $employees = Employee::leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->leftJoin('departments', 'employee_infos.department_id', '=', 'departments.id')
            ->select(['employees.id as employee_id','employee_infos.code', DB::raw('CONCAT(departments.code, " - ", employee_infos.fullname) as name'), 'departments.code as department_code', 'employee_infos.part_id', 'employee_infos.department_id', 'employee_infos.company_id'])
            ->where('employees.status', 1)
            ->where('departments.id', $request->department_id)
            ->get()
            ->toArray();
        $department_id = $request->department_id;
        // lấy tỉnh được phòng phân công
        $departmentProduct = DivisionMarketDepartmentProvince::whereHas('marketDepartment', function($q) use ($department_id) {
            $q->where('division_department_id', $department_id)
                ->where('status', 2);;
        })
        ->pluck('province_id');
        // Get tỉnh thành
        $provinces = Province::query()
            ->where('status', 1)
            ->whereIn('id', $departmentProduct)
            ->get();
        
        // Lấy hãng xe được phân công
        $departmentManufactIDs = DivisionMarketDepartmentProvinceVehicle::whereHas('marketProvince.marketDepartment', function($q) use ($department_id) {
            $q->where('division_department_id', $department_id)
                ->where('status', 2);;
        })
        ->pluck('vehicle_manufact_id');

        $vehicleManufacts = VehicleManufact::where('status', 1)
                ->select(['id', 'name'])
                ->whereIn('id', $departmentManufactIDs)
                ->orderBy('name', 'ASC')
                ->get();

        $json->data = $employees;
        $json->provinces = $provinces;
        $json->vehicleManufacts = $vehicleManufacts;
        return Response::json($json);
    }

    public function getDataProvince(Request $request)
    {
        $json = new stdClass();
        $json->success = true;
        $department_id = $request->department_id;
        $province_id = $request->province_id;

        $inChargeProvince = DivisionMarketDepartmentProvince::whereHas('marketDepartment', function($q) use ($department_id) {
                $q->where('division_department_id', $department_id)
                    ->where('status', 2);
            })
            ->where('province_id', $province_id)
            ->first();
        if (object_get($inChargeProvince, 'in_charge') == 1) {
            $vehicleManufacts = VehicleManufact::where('status', 1)
                ->select(['id', 'name'])
                ->orderBy('name', 'ASC')
                ->get()
                ->toArray();
            $is_all_vehicle = 1;
        } else {
            $is_all_vehicle = 0;
            $vehicleManufacts = [];
             // Lấy hãng xe được phân công
            $departmentManufactIDs = DivisionMarketDepartmentProvinceVehicle::whereHas('marketProvince.marketDepartment', function($q) use ($department_id) {
                $q->where('division_department_id', $department_id)
                    ->where('status', 2);
            })
            ->whereHas('marketProvince', function($q) use ($province_id) {
                $q->where('province_id', $province_id);
            })
            ->pluck('vehicle_manufact_id');
            if (count($departmentManufactIDs) > 0) {
                $vehicleManufacts = VehicleManufact::where('status', 1)
                    ->select(['id', 'name'])
                    ->whereIn('id', $departmentManufactIDs)
                    ->orderBy('name', 'ASC')
                    ->get()
                    ->toArray();
            }
        }
      
        $json->vehicleManufacts = $vehicleManufacts;
        $json->is_all_vehicle = $is_all_vehicle;
        return Response::json($json);
    }

    public function approve(Request $request, $id)
    {
        $object = DivisionMarketDepartmentEmployee::where('id', $id)
            ->with([
                'employees' => function ($qe) {
                    $qe->select(['division_market_employees.*', 'division_market_employees.fullname as name'])
                        ->with([
                        'provinces' => function($q) {
                            $q->with([
                                'province',
                                'vehicles' => function ($q) {
                                    $q->with('vehicle');
                                }
                            ]);
                        }
                    ]);
                }
            ])
            ->first();

        if (!$object->canApprove()) {
            return $this->responseErrors('Bạn không có quyền');
        }
        $rule = [
            'status' => 'required|numeric|in:1,2',
        ];

        if ($request->status == 1) {
            $rule = array_merge($rule, [
                'approved_comment' => 'required'
            ]);
        }

        $validate = FacadesValidator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Thao tác thất bại!', $validate->errors());
        }

        FacadesDB::beginTransaction();
        try {
            $status = $request->status;
            $object->approved_comment = $request->approved_comment;
            $object->approved_by = auth()->user()->id;
            $object->status = $status;
            if ($request->status == DivisionMarketDepartmentEmployee::DA_DUYET) {
                $object->approved_time = Carbon::now();
            }
            $object->save();


            $url = route("division_market_employee.show", $object->id, false);

            if ($object->status == DivisionMarketDepartmentEmployee::DANG_TAO) {
                $content = FacadesAuth::user()->fullname . " không duyệt phiếu phân chia thị trường theo nhân viên<b> " . $object->code . " của bạn</b>";
                NotificationHelper::sendNotify($object->created_by, $url, $content, Auth::user()->id);
            } else {
                $content = FacadesAuth::user()->fullname . " đã duyệt phiếu phân chia thị trường theo nhân viên<b> " . $object->code . " của bạn</b>";
                NotificationHelper::sendNotify($object->created_by, $url, $content, Auth::user()->id);

                // Save history
                $history = new DivisionMarketDepartmentEmployeeHistory();
                $history->code = $object->code;
                $history->status = $object->status;
                $history->note = $object->note;
                $history->division_department_id = $object->division_department_id;
                $history->division_market_department_employee_id = $object->id;
                $history->action = 'Duyệt phiếu';
                $history->save();
                $employees = $object->employees->toArray();
                $history->synEmployees($employees);
            }
            FacadesDB::commit();
            return $this->responseSuccess('', 'Thao tác thành công');
        } catch (Exception $e) {
            FacadesDB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}
