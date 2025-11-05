<?php

namespace App\Http\Controllers\Common;

use App\Http\Traits\ResponseTrait;
use App\Model\Common\Company;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Model\Order\AssignDepartmentBallot\AssignDepartmentManufacture;
use App\Model\Order\AssignDepartmentBallot\AssignHistory;
use App\Model\Warehouse\ActivityHasDeliveryTrip;
use App\Product;
use Illuminate\Http\Request;
use App\Model\Common\Role;
use Yajra\DataTables\DataTables;
use App\Rules\MatchOldPassword;
use App\Employee;
use App\Model\Common\EmployeeInfo;
use App\Model\Common\EmployeeIncome;
use App\Model\Common\FamilyMember;
use App\Model\Common\Department;
use App\Model\Common\Part;
use App\Model\Common\Team;
use App\Model\Common\Province;
use Validator;
use \Carbon\Carbon;
use \stdClass;
use Response;
use Auth;
use DB;
use Hash;
use App\Http\Controllers\Controller;

class EmployeesController extends Controller
{
    use ResponseTrait;
    protected $view = 'common.employees';

    // Trang danh sách tài khoản
    public function index()
    {
        $roles = Role::select(['id', 'display_name as name'])->orderBy('sort_order', 'asc')->get();
        return view($this->view . '.index', compact('roles'));
    }

    // Hàm phân trang, search cho datatable
    public function searchData(Request $request)
    {
        $employees = Employee::select([
            'id',
            'email',
            'status',
            'created_by',
            'updated_by',
            'created_at',
            'employee_info_id'
        ])->with([
            'roles' => function ($query) {
                $query->orderBy('employee_has_roles.position');
            },
            'info', 'employee_create', 'employee_update']);

        $role = $request->get('role');
        if (!empty($role)) {
            $employees = $employees->whereHas('roles', function ($q) use ($role) {
                $q->where('roles.id', '=', $role);
            });
        }

        $fullname = $request->get('fullname');
        if (!empty($fullname)) {
            $employees = $employees->whereHas('info', function ($q) use ($fullname) {
                $q->where('employee_infos.fullname', 'like', "%" . $fullname . "%");
            });
        }

        if (!empty($request->get('department_id'))) {
            $employees = $employees->whereHas('info', function ($q) use ($request) {
                $q->where('employee_infos.department_id', $request->get('department_id'));
            });
        }

        if (empty($request->get('order'))) {
            $employees = $employees->orderBy('created_at', 'DESC');
        }

        return Datatables::of($employees)
            ->addColumn('fullname', function ($employee) {
                return $employee->fullname;
            }, 0)
            ->editColumn('code', function ($employee) {
                return $employee->info->code;
            })
            ->editColumn('roles', function ($employee) {
                $result = '<div class="d-flex flex-wrap">';
                foreach ($employee->roles as $role) {
                    $result = $result . '<div class="bg-default role">' . ($role->display_name ? $role->display_name : $role->name) . '</div>';
                }
                return $result . '</div>';
            })
            ->editColumn('updated_by', function ($employee) {
                if ($employee->employee) {
                    return $employee->employee->fullname;
                } else {
                    return 'ADMIN';
                }
            })
            ->editColumn('department_name', function ($employee) {
                return $employee->info->department->name ?? null;
            })
            ->editColumn('status', function ($employee) {
                if ($employee->status == 0) {
                    return '<span class="bg-danger status-span">Khóa</span>';
                } else if ($employee->status == 1) {
                    return '<span class="bg-success status-span">Hoạt động</span>';
                }
            })
            ->addColumn('action', function ($employee) {
                $result = '';
                $result = $result . '<a href="' . route('employeeEdit', $employee->id) . '"title="Sửa nhân viên" class="btn btn-mini btn-primary"><i class="fa fa-pencil"></i></a> ';
                return $result;
            })
            ->rawColumns(['roles', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    // Trang tạo tài khoản
    public function create()
    {
        return view('not_found');

        $roles = Role::where('status', 1)->orderBy('position', 'DESC')->orderBy('display_name', 'asc')->get();
        foreach ($roles as $role) {
            $company_ids = [];
            foreach ($role->companies as $company) {
                $company_ids[] = $company->id;
            }
            $role->company_ids = $company_ids;
        }
        $usedInfos = Employee::pluck('employee_info_id');
        $infos = EmployeeInfo::where('status', 1)->whereNotIn('id', $usedInfos)->select(['id', 'fullname', 'code', 'email'])->get();
        $companies = Company::getForSelect();
        return view($this->view . '.create', compact(['roles', 'infos', 'companies']));
    }

    // Trang sửa tài khoản
    public function edit($id)
    {
        $employee = Employee::where('id', $id)
            ->with([
                'roles' => function ($query) {
                    $query->orderBy('employee_has_roles.position');
                },
                'departments',
                'parts'
            ])
            ->firstOrFail();
        $roles = Role::where('status', 1)->with('companies')->orderBy('position', 'DESC')->orderBy('display_name', 'asc')->get();
        foreach ($roles as $role) {
            $company_ids = [];
            foreach ($role->companies as $company) {
                $company_ids[] = $company->id;
            }
            $role->company_ids = $company_ids;
        }
        $usedInfos = Employee::where('id', '<>', $id)->pluck('employee_info_id');
        $infos = EmployeeInfo::where('status', 1)->whereNotIn('id', $usedInfos)->select(['id', 'fullname', 'code', 'email'])->get();
        $companies = Company::getAllForSelect();
        $company_ids = $employee->companies()->pluck('companies.id')->toArray();
        $data_by_companies = [];
        foreach ($company_ids as $company_id) {
            $role_ids = \DB::table('employee_has_roles')
                ->where([
                    'employee_id' => $employee->id,
                    'company_id' => $company_id
                ])
                ->pluck('role_id')
                ->toArray();
            $roles_ = [];
            foreach ($role_ids as $role_id) {
                $roles_[] = ['id' => $role_id];
            }

            $department_ids = EmployeeManageDepartment::query()
                ->where([
                    'employee_id' => $employee->id,
                    'company_id' => $company_id
                ])
                ->pluck('department_id')
                ->toArray();

            $part_ids = EmployeeManagePart::query()
                ->where([
                    'employee_id' => $employee->id,
                    'company_id' => $company_id
                ])
                ->pluck('part_id')
                ->toArray();

            $data_by_companies[] = [
                'company_id' => $company_id,
                'roles' => $roles_,
                'departments' => $department_ids,
                'parts' => $part_ids
            ];

        }

        return view($this->view . '.edit', compact(['employee', 'roles', 'infos', 'companies', 'data_by_companies']));
    }

    // Hàm tạo tài khoản
    public function store(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'password' => 'required|min:6|regex:/^[a-zA-Z0-9\@\$\!\%\*\#\?\&]+$/',
                'password_confirm' => 'required|same:password',
                'employee_info_id' => 'required|exists:employee_infos,id|unique:employees',
                'status' => 'required',
                'image' => 'nullable|max:255',
                'limit_export_debt' => 'nullable|numeric',
                'data_by_companies' => 'required|array|min:1',
                'data_by_companies.*.company_id' => 'exists:companies,id',
                'data_by_companies.*.roles' => 'required|array|min:1',
                'data_by_companies.*.roles.*.id' => 'exists:roles,id',
                'data_by_companies.*.departments' => 'nullable|array',
                'data_by_companies.*.departments.*' => 'exists:departments,id',
                'data_by_companies.*.parts' => 'nullable|array',
                'data_by_companies.*.parts.*' => 'exists:parts,id',
            ],
            [
                'password.required' => 'Mật khẩu bắt buộc phải nhập',
                'password.min' => 'Mật khẩu phải dài ít nhất 6 ký tự',
                'password.regex' => 'Mật khẩu không hợp lệ',
                'password_confirm.required' => 'Chưa xác nhận mật khẩu',
                'password_confirm.same' => 'Mật khẩu xác nhận sai',
                'employee_info_id.required' => 'Bắt buộc phải chọn',
                'employee_info_id.exists' => 'Hồ sơ không tồn tại',
                'employee_info_id.unique' => 'Hồ sơ đã được sử dụng',
                'status.required' => 'Bắt buộc phải chọn',
                'image.max' => 'Ảnh không hợp lệ',
                'data_by_companies.required' => 'Phải có ít nhất một công ty',
                'data_by_companies.*.company_id.required' => 'Bắt buộc chọn công ty',
                'data_by_companies.*.roles.required' => 'Chức vụ bắt buộc phải nhập',
                'data_by_companies.*.roles.array' => 'Chức vụ không hợp lệ',
                'data_by_companies.*.roles.min' => 'Cần chọn ít nhất một Chức vụ',
                'data_by_companies.*.roles.*.id.exists' => 'Chức vụ không tồn tại',
                'data_by_companies.*.departments.*.exists' => 'Phòng không tồn tại',
                'data_by_companies.*.parts.*.id.exists' => 'Bộ phận không tồn tại',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo tài khoản thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $employee_info = EmployeeInfo::findOrFail($request->employee_info_id);
            $employee = new Employee();

            $employee->email = $employee_info->email;
            $employee->password = bcrypt($request->password);
            $employee->image = $request->image;
            $employee->status = $request->status;
            $employee->employee_info_id = $request->employee_info_id;
            $employee->limit_export_debt = $request->limit_export_debt;

            $employee->created_by = Auth::user()->id;
            $employee->updated_by = Auth::user()->id;

            $employee->save();

            $data_by_companies = $request->get('data_by_companies');
            $employee->syncDataByCompany($data_by_companies);

            DB::commit();

            $json->success = true;
            $json->message = "Tạo tài khoản thành công!";
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            $json->success = false;
            $json->message = "Đã có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    // Hàm sửa tài khoản
    public function update(Request $request, $id)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'password' => 'nullable|min:6|regex:/^[a-zA-Z0-9\@\$\!\%\*\#\?\&]+$/',
                'password_confirm' => 'required_with:password|same:password',
                'employee_info_id' => 'required|exists:employee_infos,id|unique:employees,employee_info_id,' . $id,
                'status' => 'required',
                'image' => 'nullable|max:255',
                'limit_export_debt' => 'nullable|numeric',
                'data_by_companies' => 'required|array|min:1',
                'data_by_companies.*.company_id' => 'exists:companies,id',
                'data_by_companies.*.roles' => 'required|array|min:1',
                'data_by_companies.*.roles.*.id' => 'exists:roles,id',
                'data_by_companies.*.departments' => 'nullable|array|min:1',
                'data_by_companies.*.departments.*' => 'exists:departments,id',
                'data_by_companies.*.parts' => 'nullable|array|min:1',
                'data_by_companies.*.parts.*' => 'exists:parts,id',
            ],
            [
                'password.min' => 'Mật khẩu phải dài ít nhất 6 ký tự',
                'password.regex' => 'Mật khẩu không hợp lệ',
                'password_confirm.required_with' => 'Chưa xác nhận mật khẩu',
                'password_confirm.same' => 'Mật khẩu xác nhận sai',
                'employee_info_id.required' => 'Bắt buộc phải chọn',
                'employee_info_id.exists' => 'Hồ sơ không tồn tại',
                'employee_info_id.unique' => 'Hồ sơ đã được sử dụng',
                'status.required' => 'Bắt buộc phải chọn',
                'image.max' => 'Ảnh không hợp lệ',
                'data_by_companies.required' => 'Phải có ít nhất một công ty',
                'data_by_companies.*.company_id.required' => 'Bắt buộc chọn công ty',
                'data_by_companies.*.roles.required' => 'Chức vụ bắt buộc phải nhập',
                'data_by_companies.*.roles.array' => 'Chức vụ không hợp lệ',
                'data_by_companies.*.roles.min' => 'Cần chọn ít nhất một Chức vụ',
                'data_by_companies.*.roles.*.id.exists' => 'Chức vụ không tồn tại',
                'data_by_companies.*.departments.*.exists' => 'Phòng không tồn tại',
                'data_by_companies.*.parts.*.id.exists' => 'Bộ phận không tồn tại',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa tài khoản thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $employee_info = EmployeeInfo::findOrFail($request->employee_info_id);
            $employee = Employee::findOrFail($id);

            $employee->email = $employee_info->email;
            if ($request->password != null) $employee->password = bcrypt($request->password);
            $employee->status = $request->status;
            $employee->image = $request->image;
            $employee->employee_info_id = $request->employee_info_id;
            $employee->limit_export_debt = $request->limit_export_debt;
            $employee->updated_by = Auth::user()->id;

            $employee->save();

            $data_by_companies = $request->get('data_by_companies');
            $employee->syncDataByCompany($data_by_companies);

            DB::commit();

            $json->success = true;
            $json->message = "Sửa tài khoản thành công!";
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            $json->success = false;
            $json->message = "Đã có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    // Hàm khóa tài khoản
    public function delete($id)
    {
        $employee = Employee::findOrFail($id);
        $employee->status = 0;
        $employee->save();
        $message = array(
            "message" => "Xóa tài khoản thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('employeeIndex')->with($message);
    }

    public function changeProfileInfo()
    {
        $user = Auth::user();
        $profile = [
            'image' => $user->avatar,
            'telephone' => $user->info->telephone,
            'address' => $user->info->address,
        ];
        return view($this->view . '.change_profile_info', compact(['profile']));
    }

    public function updateProfileInfo(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'old_password' => ['required_if:update_password,true', new MatchOldPassword],
                'password' => 'required_if:update_password,true|min:6|regex:/^[a-zA-Z0-9\@\$\!\%\*\#\?\&]+$/',
                'password_confirmation' => 'required_if:update_password,true|same:password',
                'telephone' => 'required|regex:/^(0)[0-9]{9,11}$/',
                'address' => 'required|max:255',
            ],
            [
                'old_password.required_if' => 'Bắt buộc nhập',
                'old_password.MatchOldPassword' => 'Mật khẩu hiện tại không đúng',
                'password.required_if' => 'Bắt buộc nhập',
                'password.min' => 'Mật khẩu phải dài ít nhất 6 ký tự',
                'password.regex' => 'Mật khẩu không hợp lệ',
                'password_confirmation.required_if' => 'Chưa xác nhận mật khẩu',
                'password_confirmation.same' => 'Mật khẩu xác nhận sai',
                'telephone.required' => 'Bắt buộc nhập',
                'telephone.regex' => 'Không hợp lệ',
                'address.required' => 'Bắt buộc nhập',
                'address.max' => 'Nhập tối đa 255 ký tự',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa tài khoản thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {

            $employ = Employee::findOrFail(Auth::user()->id);
            $employ->image = $request->image;
            if ($request->update_password && $request->password) $employ->password = Hash::make($request->password);
            $employ->save();

            $info = EmployeeInfo::findOrFail($employ->employee_info_id);
            $info->telephone = $request->telephone;
            $info->address = $request->address;
            $info->save();

            DB::commit();

            $json->success = true;
            $json->message = "Sửa tài khoản thành công!";
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            $json->success = false;
            $json->message = "Đã có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    public function sortRolesToSync($roles)
    {
        $result = [];
        foreach ($roles as $index => $role) {
            $result[$role['id']] = ['position' => $index];
        }
        return $result;
    }

    public function searchEmployeeByKeyword(Request $request)
    {
        $employees = Employee::searchEmployeesByKeyWord($request->keywords, $request->department_id, $request->get('get-by-company'));
        return $this->responseSuccess($employees);
    }

    public function getDataEmployee($id)
    {
        $employee = Employee::query()->where('id', $id)->with('info.bankProvince')->first();

        return $this->responseSuccess($employee);
    }

    public function checkHasPermission(Request $request) {
        $user = Employee::query()->where('id', $request->employee_id)->first();
        $hasPermission = false;

        if($user->can($request->permission)) {
            $hasPermission = true;
        }

        return $this->responseSuccess(['hasPermission' => $hasPermission]);
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     * đổi mật khẩu phục vụ test
     */
    public function doimatkhau(Request $request) {
        //
//            $data = AssignHistory::query()->get();
//
//            $ids = [];
//            foreach ($data as $item) {
//                if($item->brand_department_id && $item->brand_employee_id) {
//                    $departmentEmpInfo = EmployeeInfo::query()->find(Employee::query()->find($item->brand_employee_id)->employee_info_id)->department_id;
//
//                    if($item->brand_department_id != $departmentEmpInfo) {
//                        array_push($ids, $item->id);
//                    }
//                }
//
//                if($item->buy_department_id && $item->buy_employee_id) {
//                    $departmentEmpInfo = EmployeeInfo::query()->find(Employee::query()->find($item->buy_employee_id)->employee_info_id)->department_id;
//
//                    if($item->buy_department_id != $departmentEmpInfo) {
//                        array_push($ids, $item->id);
//                    }
//                }
//            }
//
//            return array_unique($ids);
//            dd(2);
        //
        $employee = Employee::query()->where('email', $request->email)->first();

        if($employee) {
            $employee->password = bcrypt("Dnsmedia@2023");
            $employee->save();
            return $this->responseSuccess($employee, 'đổi thành công');

        }

        return $this->responseErrors([], 'ko tìm thấy tài khoản');
    }

    public function searchDataEmployee(Request $request)
    {
        $employees = Employee::select([
            'id',
            'email',
            'status',
            'created_by',
            'updated_by',
            'created_at',
            'employee_info_id'
        ])->with([
            'roles' => function ($query) {
                $query->orderBy('employee_has_roles.position');
            },
            'info', 'employee_create', 'employee_update'])
        ->whereHas('info', function ($q) use ($request) {
            $q->where('employee_infos.status', 1);
        });

        $role = $request->get('role');
        if (!empty($role)) {
            $employees = $employees->whereHas('roles', function ($q) use ($role) {
                $q->where('roles.id', '=', $role);
            });
        }

        $fullname = $request->get('fullname');
        if (!empty($fullname)) {
            $employees = $employees->whereHas('info', function ($q) use ($fullname) {
                $q->where('employee_infos.fullname', 'like', "%" . $fullname . "%");
            });
        }

        if (!empty($request->get('department_id'))) {
            $employees = $employees->whereHas('info', function ($q) use ($request) {
                $q->where('employee_infos.department_id', $request->get('department_id'));
            });
        }

        if (empty($request->get('order'))) {
            $employees = $employees->orderBy('created_at', 'DESC');
        }

        return Datatables::of($employees)
            ->addColumn('fullname', function ($employee) {
                return $employee->fullname;
            }, 0)
            ->editColumn('code', function ($employee) {
                return $employee->info->code;
            })
            ->editColumn('roles', function ($employee) {
                $result = '<div class="d-flex flex-wrap">';
                foreach ($employee->roles as $role) {
                    $result = $result . '<div class="bg-default role">' . ($role->display_name ? $role->display_name : $role->name) . '</div>';
                }
                return $result . '</div>';
            })
            ->editColumn('updated_by', function ($employee) {
                if ($employee->employee) {
                    return $employee->employee->fullname;
                } else {
                    return 'ADMIN';
                }
            })
            ->editColumn('department_name', function ($employee) {
                return $employee->info->department->name ?? null;
            })
            ->editColumn('status', function ($employee) {
                if ($employee->status == 0) {
                    return '<span class="bg-danger status-span">Khóa</span>';
                } else if ($employee->status == 1) {
                    return '<span class="bg-success status-span">Hoạt động</span>';
                }
            })
            ->addColumn('action', function ($employee) {
                $result = '';
                $result = $result . '<a href="' . route('employeeEdit', $employee->id) . '"title="Sửa nhân viên" class="btn btn-mini btn-primary"><i class="fa fa-pencil"></i></a> ';
                return $result;
            })
            ->rawColumns(['roles', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }
}
