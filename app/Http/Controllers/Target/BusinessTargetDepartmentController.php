<?php

namespace App\Http\Controllers\Target;

use App\Employee;
use App\ExcelExports\BusinessTargetCompanyExportExcel;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Helpers\NotificationHelper;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Area;
use App\Model\Common\Company;
use App\Model\Common\Department;
use App\Model\Common\DepartmentGroup;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\Province;
use App\Model\Common\ReportTemplate;
use \stdClass;
use \Carbon\Carbon;
use Response;
use App\Model\Plan\Market\MarketEmployeePlan;
use App\Model\Plan\SalesEmployeePlan;
use App\Model\Target\BusinessTargetDepartment;
use App\Model\Target\Department\BusinessTargetForCustomer;
use App\Model\Target\Department\BusinessTargetForDepartment;
use App\Model\Target\Department\BusinessTargetForEmployee;
use App\Model\Target\Department\BusinessTargetForProvince;
use Exception;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response as FacadesResponse;
use Illuminate\Support\Facades\Validator as FacadesValidator;
use Yajra\DataTables\DataTables;

class BusinessTargetDepartmentController extends Controller
{
    use ResponseTrait;

    public function index(Request $request)
    {
        $_type = $request->type ?: 'index';
        $years = Company::getYears();
        return view('target.department.index', compact(['_type', 'years']));
    }

    public function forApprover(Request $request)
    {
        $years = Company::getYears();
        $_type = 'for-approved';
        return view('target.department.approver_index', compact('_type', 'years'));
    }

    public function searchData(Request $request)
    {
        $objects = BusinessTargetForDepartment::searchByFilter($request);
        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="' . route('target_business_department.show', $object->id) . '"  target="_blank">' . $object->code . '</a>';
            })
            ->editColumn('year', function ($object) {
                return $object->year;
            })
            ->editColumn('plan_department_id', function ($object) {
                return  $object->plan_department_name ?? '';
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
            ->editColumn('approved_by', function ($object) {
                if (!$object->approved_by) {
                    return '';
                }
                return "<div class='product-name text-info'>" . $object->approve_created->fullname . "</div>
                <div class='product-attributes d-none'>
                    <div style='max-width: 300px'>
                        <div class='mb-2'><u><b>Mail:</b></u></div>" . ($object->approve_created->email ?? '') .
                    "<div class='mt-2 mb-2'><u><b>Số điện thoại:</b></u></div>" . ($object->approve_created->info->telephone ?? '')
                    . "</div></div>";
            })
            ->editColumn('approved_time', function ($object) {
                return $object->approved_time ? Carbon::parse($object->approved_time)->format("d/m/Y") : '';
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, BusinessTargetForDepartment::STATUSES);
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                $result = $result. ' <a href="#" title="In" class="dropdown-item print-plan" data-id="'.$object->id.'"><i class="fa fa-angle-right"></i> In</a>';
                // $result = $result. ' <a href="#" title="Xuất Excel" class="dropdown-item"><i class="fa fa-angle-right"></i> Xuất Excel</a>';
                if ($object->canEdit()) {
                    $result = $result . ' <a href="' . route('target_business_department.edit', $object->id) . '"  class="dropdown-item" title="Sửa yêu cầu"><i class="fa fa-angle-right"></i> Sửa</a>';
                    $result = $result . ' <a href="' . route('target_business_department.delete', $object->id) . '" title="Xóa yêu cầu" class="dropdown-item delete"><i class="fa fa-angle-right"></i> Xóa</a>';
                }
                if ($object->canApprove()) {
                    $result = $result . ' <a href="' . route('target_business_department.show', $object->id) . '"  class="dropdown-item" title="Duyệt"><i class="fa fa-angle-right"></i> Duyệt</a>';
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
        if (auth()->user()->hasRole('Super Admin')) {
            $departments = Department::query()
                ->select('id as department_id', 'name')
                ->where('company_id', $info->company_id)->get();
        } else {
            $departments = EmployeeManageDepartment::query()
                ->join('departments', 'departments.id', '=', 'employee_manage_departments.department_id')
                ->where('employee_manage_departments.employee_id', auth()->user()->id)
                ->where('employee_manage_departments.company_id', $info->company_id)->get();
        }

        $department_name = $info->department->name;
        $yearNow = Carbon::now()->format('Y');
        $years = Company::getNowYears();
        $department_id = $info->department->id;
        // Get tỉnh thành
        $provinces = Province::query()->where('status', 1)->get();
        // Get data department in province year
        $dataTargetDepartment = BusinessTargetForDepartment::getDataTargetDepartment($yearNow, $department_id);
        // Get data chỉ tiêu được giao cho phòng ban
        $objects = [];
        $objects['department_name'] = $department_name;
        $objects['province'] = $dataTargetDepartment;
        $objects['department_id'] = $department_id;
        $objects['year'] = Carbon::now()->format('Y');
        return view('target.department.create', compact(['objects', 'years', 'provinces', 'departments', 'department_id']));
    }

    public function getDataDepartment(Request $request)
    {
        $json = new stdClass();
        $json->success = true;
        // Get data department in province year
        $dataTargetDepartment = BusinessTargetForDepartment::getDataTargetDepartment($request->year, $request->department_id);
        $json->data = $dataTargetDepartment;
        return Response::json($json);
    }

    public function getDataYears(Request $request)
    {
        $json = new stdClass();
        $json->success = true;
        $year = $request->year;
        $months = Company::getNowMonths($year);
        $json->data = $months;
        $json->year = $year;
        return Response::json($json);
    }

    public function store(Request $request)
    {
        $input = $request->all();
        if ($request->status == BusinessTargetForDepartment::DANG_TAO) {
            $rule = [
                'status' => 'required|numeric|in:1,2',
                'year' => 'required',
                'plan_department_id' => 'required',
                'province' => 'required|array|min:1',
            ];
        } else {
            $rule = [
                'status' => 'required|numeric|in:1,2',
                'year' => 'required',
                'plan_department_id' => 'required',
                'province' => 'required|array|min:1',
                'province.*.corporate_product_customer_number' => [
                    'required',
                    'numeric',
                    function ($attribute, $value, $fail) use ($input) {
                        $before_corporate_product_customer_number = Arr::get($input, str_replace('corporate_product_customer_number', 'before_corporate_product_customer_number', $attribute));
                        if ($value < $before_corporate_product_customer_number) {
                            $fail('Chỉ tiêu và tổng giao không khớp SL Khách.');
                        }
                    },
                ],
                'province.*.corporate_product_quantity_value' => [
                    'required',
                    'numeric',
                    function ($attribute, $value, $fail) use ($input) {
                        $before_corporate_product_quantity_value = Arr::get($input, str_replace('corporate_product_quantity_value', 'before_corporate_product_quantity_value', $attribute));
                        if ($value < $before_corporate_product_quantity_value) {
                            $fail('Tổng giao phải lớn hơn hoặc bằng với chỉ tiêu.');
                        }
                    },
                ],
                'province.*.corporate_service_customer_number' => [
                    'required',
                    'numeric',
                    function ($attribute, $value, $fail) use ($input) {
                        $before_corporate_service_customer_number = Arr::get($input, str_replace('corporate_service_customer_number', 'before_corporate_service_customer_number', $attribute));
                        if ($value < $before_corporate_service_customer_number) {
                            $fail('Chỉ tiêu và tổng giao không khớp SL Khách.');
                        }
                    },
                ],
                'province.*.corporate_service_quantity_value' => [
                    'required',
                    'numeric',
                    function ($attribute, $value, $fail) use ($input) {
                        $before_corporate_service_quantity_value = Arr::get($input, str_replace('corporate_service_quantity_value', 'before_corporate_service_quantity_value', $attribute));
                        if ($value < $before_corporate_service_quantity_value) {
                            $fail('Tổng giao phải lớn hơn hoặc bằng với chỉ tiêu.');
                        }
                    },
                ],

                'province.*.external_product_customer_number' => [
                    'required',
                    'numeric',
                    function ($attribute, $value, $fail) use ($input) {
                        $before_external_product_customer_number = Arr::get($input, str_replace('external_product_customer_number', 'before_external_product_customer_number', $attribute));
                        if ($value < $before_external_product_customer_number) {
                            $fail('Chỉ tiêu và tổng giao không khớp SL Khách.');
                        }
                    },
                ],
                'province.*.external_product_quantity_value' => [
                    'required',
                    'numeric',
                    function ($attribute, $value, $fail) use ($input) {
                        $before_external_product_quantity_value = Arr::get($input, str_replace('external_product_quantity_value', 'before_external_product_quantity_value', $attribute));
                        if ($value < $before_external_product_quantity_value) {
                            $fail('Tổng giao phải lớn hơn hoặc bằng với chỉ tiêu.');
                        }
                    },
                ],
                'province.*.external_service_customer_number' => [
                    'required',
                    'numeric',
                    function ($attribute, $value, $fail) use ($input) {
                        $before_external_service_customer_number = Arr::get($input, str_replace('external_service_customer_number', 'before_external_service_customer_number', $attribute));
                        if ($value < $before_external_service_customer_number) {
                            $fail('Chỉ tiêu và tổng giao không khớp SL Khách.');
                        }
                    },
                ],
                'province.*.external_service_quantity_value' => [
                    'required',
                    'numeric',
                    function ($attribute, $value, $fail) use ($input) {
                        $before_external_service_quantity_value = Arr::get($input, str_replace('external_service_quantity_value', 'before_external_service_quantity_value', $attribute));
                        if ($value < $before_external_service_quantity_value) {
                            $fail('Tổng giao phải lớn hơn hoặc bằng với chỉ tiêu.');
                        }
                    },
                ],
                'province.*.employee' => 'required|array|min:1',
                'province.*.employee.*.employee_id' => 'required',
                // 'province.*.employee.*.customers' => 'required|array|min:1',
                'province.*.employee.*.customers' => function ($attribute, $value, $fail) use ($request) {
                    $corporate_product_customer_number = Arr::get($request->all(), str_replace('customers', 'corporate_product_customer_number', $attribute));
                    $corporate_product_quantity_value = Arr::get($request->all(), str_replace('customers', 'corporate_product_quantity_value', $attribute));
                    $corporate_service_customer_number = Arr::get($request->all(), str_replace('customers', 'corporate_service_customer_number', $attribute));
                    $corporate_service_quantity_value = Arr::get($request->all(), str_replace('customers', 'corporate_service_quantity_value', $attribute));
                    if (!$value) {
                        if (!empty($corporate_product_customer_number) || !empty($corporate_product_quantity_value) || !empty($corporate_service_customer_number) || !empty($corporate_service_quantity_value)) {
                            $fail('Bắt buộc nhập');
                        }
                    }
                },
               // 'province.*.employee.*.customers.*.customer_id' => 'required',
                'province.*.employee.*.corporate_product_customer_number' =>  function ($attribute, $value, $fail) use ($request) {
                    $corporate_service_customer_number = Arr::get($request->all(), str_replace('corporate_product_customer_number', 'corporate_service_customer_number', $attribute));
                    $external_product_customer_number = Arr::get($request->all(), str_replace('corporate_product_customer_number', 'external_product_customer_number', $attribute));
                    $external_service_customer_number = Arr::get($request->all(), str_replace('corporate_product_customer_number', 'external_service_customer_number', $attribute));

                    if (!$value) {
                        $corporate_product_quantity_value = Arr::get($request->all(), str_replace('corporate_product_customer_number', 'corporate_product_quantity_value', $attribute));
                        if ($corporate_product_quantity_value) {
                            $fail('Bắt buộc nhập SL Khách vì đã có doanh số');
                        } else if (empty($corporate_service_customer_number) && empty($external_product_customer_number) && empty($external_service_customer_number)) {
                            $fail('Bắt buộc nhập hàng hoặc dịch vụ ở khách hãng hoặc khách khác');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'province.*.employee.*.corporate_product_quantity_value' =>  function ($attribute, $value, $fail) use ($request) {
                    $corporate_service_quantity_value = Arr::get($request->all(), str_replace('corporate_product_quantity_value', 'corporate_service_quantity_value', $attribute));
                    $external_product_quantity_value = Arr::get($request->all(), str_replace('corporate_product_quantity_value', 'external_product_quantity_value', $attribute));
                    $external_service_quantity_value = Arr::get($request->all(), str_replace('corporate_product_quantity_value', 'external_service_quantity_value', $attribute));

                    if (!$value) {
                        $corporate_product_customer_number = Arr::get($request->all(), str_replace('corporate_product_quantity_value', 'corporate_product_customer_number', $attribute));
                        if ($corporate_product_customer_number) {
                            $fail('Bắt buộc nhập SL Khách vì đã có doanh số');
                        } else if (empty($corporate_service_quantity_value) && empty($external_product_quantity_value) && empty($external_service_quantity_value)) {
                            $fail('Bắt buộc nhập hàng hoặc dịch vụ ở khách hãng hoặc khách khác');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'province.*.employee.*.corporate_service_customer_number' =>  function ($attribute, $value, $fail) use ($request) {
                    $corporate_product_customer_number = Arr::get($request->all(), str_replace('corporate_service_customer_number', 'corporate_product_customer_number', $attribute));
                    $external_product_customer_number = Arr::get($request->all(), str_replace('corporate_service_customer_number', 'external_product_customer_number', $attribute));
                    $external_service_customer_number = Arr::get($request->all(), str_replace('corporate_service_customer_number', 'external_service_customer_number', $attribute));

                    if (!$value) {
                        $corporate_service_quantity_value = Arr::get($request->all(), str_replace('corporate_service_customer_number', 'corporate_service_quantity_value', $attribute));
                        if ($corporate_service_quantity_value) {
                            $fail('Bắt buộc nhập SL Khách vì đã có doanh số');
                        } else if (empty($corporate_product_customer_number) && empty($external_product_customer_number) && empty($external_service_customer_number)) {
                            $fail('Bắt buộc nhập hàng hoặc dịch vụ ở khách hãng hoặc khách khác');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'province.*.employee.*.corporate_service_quantity_value' => function ($attribute, $value, $fail) use ($request) {
                    $corporate_product_quantity_value = Arr::get($request->all(), str_replace('corporate_service_quantity_value', 'corporate_product_quantity_value', $attribute));
                    $external_product_quantity_value = Arr::get($request->all(), str_replace('corporate_service_quantity_value', 'external_product_quantity_value', $attribute));
                    $external_service_quantity_value = Arr::get($request->all(), str_replace('corporate_service_quantity_value', 'external_service_quantity_value', $attribute));

                    if (!$value) {
                        $corporate_service_customer_number = Arr::get($request->all(), str_replace('corporate_service_quantity_value', 'corporate_service_customer_number', $attribute));
                        if ($corporate_service_customer_number) {
                            $fail('Bắt buộc nhập SL Khách vì đã có doanh số');
                        } else if (empty($corporate_product_quantity_value) && empty($external_product_quantity_value) && empty($external_service_quantity_value)) {
                            $fail('Bắt buộc nhập hàng hoặc dịch vụ ở khách hãng hoặc khách khác');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'province.*.employee.*.external_product_customer_number' =>  function ($attribute, $value, $fail) use ($request) {
                    $corporate_product_customer_number = Arr::get($request->all(), str_replace('external_product_customer_number', 'corporate_product_customer_number', $attribute));
                    $corporate_service_customer_number = Arr::get($request->all(), str_replace('external_product_customer_number', 'corporate_service_customer_number', $attribute));
                    $external_service_customer_number = Arr::get($request->all(), str_replace('external_product_customer_number', 'external_service_customer_number', $attribute));

                    if (!$value) {
                        $external_product_quantity_value = Arr::get($request->all(), str_replace('external_product_customer_number', 'external_product_quantity_value', $attribute));
                        if ($external_product_quantity_value) {
                            $fail('Bắt buộc nhập SL Khách vì đã có doanh số');
                        } else if (empty($corporate_product_customer_number) && empty($corporate_service_customer_number) && empty($external_service_customer_number)) {
                            $fail('Bắt buộc nhập hàng hoặc dịch vụ ở khách hãng hoặc khách khác');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'province.*.employee.*.external_product_quantity_value' => function ($attribute, $value, $fail) use ($request) {
                    $corporate_product_quantity_value = Arr::get($request->all(), str_replace('external_product_quantity_value', 'corporate_product_quantity_value', $attribute));
                    $corporate_service_quantity_value = Arr::get($request->all(), str_replace('external_product_quantity_value', 'corporate_service_quantity_value', $attribute));
                    $external_service_quantity_value = Arr::get($request->all(), str_replace('external_product_quantity_value', 'external_service_quantity_value', $attribute));

                    if (!$value) {
                        $external_product_customer_number = Arr::get($request->all(), str_replace('external_product_quantity_value', 'external_product_customer_number', $attribute));
                        if ($external_product_customer_number) {
                            $fail('Bắt buộc nhập SL Khách vì đã có doanh số');
                        } else if (empty($corporate_product_quantity_value) && empty($corporate_service_quantity_value) && empty($external_service_quantity_value)) {
                            $fail('Bắt buộc nhập hàng hoặc dịch vụ ở khách hãng hoặc khách khác');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'province.*.employee.*.external_service_customer_number' =>  function ($attribute, $value, $fail) use ($request) {
                    $corporate_product_customer_number = Arr::get($request->all(), str_replace('external_service_customer_number', 'corporate_product_customer_number', $attribute));
                    $corporate_service_customer_number = Arr::get($request->all(), str_replace('external_service_customer_number', 'corporate_service_customer_number', $attribute));
                    $external_product_customer_number = Arr::get($request->all(), str_replace('external_service_customer_number', 'external_product_customer_number', $attribute));

                    if (!$value) {
                        $external_service_quantity_value = Arr::get($request->all(), str_replace('external_service_customer_number', 'external_service_quantity_value', $attribute));
                        if ($external_service_quantity_value) {
                            $fail('Bắt buộc nhập SL Khách vì đã có doanh số');
                        } else if (empty($corporate_product_customer_number) && empty($corporate_service_customer_number) && empty($external_product_customer_number)) {
                            $fail('Bắt buộc nhập hàng hoặc dịch vụ ở khách hãng hoặc khách khác');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'province.*.employee.*.external_service_quantity_value' => function ($attribute, $value, $fail) use ($request) {
                    $corporate_product_quantity_value = Arr::get($request->all(), str_replace('external_service_quantity_value', 'corporate_product_quantity_value', $attribute));
                    $corporate_service_quantity_value = Arr::get($request->all(), str_replace('external_service_quantity_value', 'corporate_service_quantity_value', $attribute));
                    $external_product_quantity_value = Arr::get($request->all(), str_replace('external_service_quantity_value', 'external_product_quantity_value', $attribute));

                    if (!$value) {
                        $external_service_customer_number = Arr::get($request->all(), str_replace('external_service_quantity_value', 'external_service_customer_number', $attribute));
                        if ($external_service_customer_number) {
                            $fail('Bắt buộc nhập SL Khách vì đã có doanh số');
                        } else if (empty($corporate_product_quantity_value) && empty($corporate_service_quantity_value) && empty($external_product_quantity_value)) {
                            $fail('Bắt buộc nhập hàng hoặc dịch vụ ở khách hãng hoặc khách khác');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
            ];
        }

        $validate = FacadesValidator::make(
            $request->all(),
            $rule,
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo phiếu giao chỉ tiêu thất bại!', $validate->errors());
        }

        // check lập chỉ tiêu
        $plan = BusinessTargetForDepartment::where('year', $request->year)
            ->where('created_by', auth()->user()->id)
            ->where('plan_department_id', $request->plan_department_id)
            ->first();
        if ($plan) {
            return $this->responseErrors('Lập phiếu giao chỉ tiêu năm ' . $request->year . ' đã được lập bởi bạn!', $validate->errors());
        }

        FacadesDB::beginTransaction();
        $message = "Yêu cầu lưu thành công! Yêu cầu cần được gửi để được xử lý";
        try {
            $department = Department::find($request->plan_department_id);
            $input = $request->all();
            $object = new BusinessTargetForDepartment();
            $object->code = randomString(16);
            $object->year = $request->year;
            $object->status = $request->status;
            $object->plan_department_id = $request->plan_department_id;
            $object->plan_department_name = $department->name;
            $object->save();
            $object->generateCode();
            $object->synEmployeeGroup($input['province'], $request->year);
            if ($object->status == BusinessTargetForDepartment::CHO_DUYET) {
                if (!Employee::withPermissionRole('Duyệt chỉ tiêu kinh doanh theo nhân viên', auth()->user()->info->company_id)) {
                    return $this->responseErrors('Chưa phân quyền người duyệt chỉ tiêu kinh doanh theo nhân viên!');
                }
                foreach(Employee::withPermissionRole('Duyệt chỉ tiêu kinh doanh theo nhân viên', auth()->user()->info->company_id) as $user) {
                    $content = "Bạn có một yêu cầu lập chỉ tiêu kinh doanh cần duyệt từ " . auth()->user()->fullname;
                    $url = route("target_business_department.show", $object->id, false);
                    $message = "Yêu cầu lập chỉ tiêu kinh doanh đã được gữi!";
                    $object->received_time = Carbon::now()->format('Y-m-d H:i:s');
                    $object->save();
                    NotificationHelper::sendNotify($user, $url, $content, $object->employee_id);
                }
            }
            FacadesDB::commit();
            return $this->responseSuccess($object, $message);
        } catch (Exception $e) {
            dd($e);
            Log::error($e->getMessage());
            FacadesDB::rollBack();
            return $this->responseErrors('Lập phiếu giao chỉ tiêu thất bại');
        }
    }

    public function generalTarget(Request $request) {
        $json = (new BusinessTargetForDepartment())->getGeneralTarget($request);
        return FacadesResponse::json($json);
    }

    public function edit(Request $request, $id)
    {
        $info = auth()->user()->info;
        $object = BusinessTargetForDepartment::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        if (auth()->user()->hasRole('Super Admin')) {
            $departments = Department::query()
                ->select('id as department_id', 'name')
                ->where('company_id', $info->company_id)->get();
        } else {
            $departments = EmployeeManageDepartment::query()
                ->join('departments', 'departments.id', '=', 'employee_manage_departments.department_id')
                ->where('employee_manage_departments.employee_id', auth()->user()->id)
                ->where('employee_manage_departments.company_id', $info->company_id)->get();
        }

        //$department_id = 45;
        // Get tỉnh thành
        $provinces = Province::query()->where('status', 1)->get();
        $objects = BusinessTargetForDepartment::getDataForEdit($id);
        $department_name = $objects->plan_department_name;
        $yearNow = $objects->year;
        $years = Company::getNowYears();
        $department_id = $objects->plan_department_id;
        // Get data department in province year
        // Get data chỉ tiêu được giao cho phòng ban
        $objects['department_name'] = $department_name;
        $objects['department_id'] = $department_id;
        $objects['year'] = $yearNow;
        return view('target.department.edit', compact(['objects', 'years', 'provinces', 'departments', 'department_id']));
    }

    public function update(Request $request, $id)
    {
        $object = BusinessTargetForDepartment::findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Bạn không có quyền');
        }
        $input = $request->all();
        if ($request->status == BusinessTargetForDepartment::DANG_TAO) {
            $rule = [
                'status' => 'required|numeric|in:1,2',
                'year' => 'required',
                'plan_department_id' => 'required',
                'province' => 'required|array|min:1',
            ];
        } else {
            $rule = [
                'status' => 'required|numeric|in:1,2',
                'year' => 'required',
                'plan_department_id' => 'required',
                'province' => 'required|array|min:1',
                'province.*.corporate_product_customer_number' => [
                    'required',
                    'numeric',
                    function ($attribute, $value, $fail) use ($input) {
                        $before_corporate_product_customer_number = Arr::get($input, str_replace('corporate_product_customer_number', 'before_corporate_product_customer_number', $attribute));
                        if ($value < $before_corporate_product_customer_number) {
                            $fail('Chỉ tiêu và tổng giao không khớp SL Khách.');
                        }
                    },
                ],
                'province.*.corporate_product_quantity_value' => [
                    'required',
                    'numeric',
                    function ($attribute, $value, $fail) use ($input) {
                        $before_corporate_product_quantity_value = Arr::get($input, str_replace('corporate_product_quantity_value', 'before_corporate_product_quantity_value', $attribute));
                        if ($value < $before_corporate_product_quantity_value) {
                            $fail('Tổng giao phải lớn hơn hoặc bằng với chỉ tiêu.');
                        }
                    },
                ],
                'province.*.corporate_service_customer_number' => [
                    'required',
                    'numeric',
                    function ($attribute, $value, $fail) use ($input) {
                        $before_corporate_service_customer_number = Arr::get($input, str_replace('corporate_service_customer_number', 'before_corporate_service_customer_number', $attribute));
                        if ($value < $before_corporate_service_customer_number) {
                            $fail('Chỉ tiêu và tổng giao không khớp SL Khách.');
                        }
                    },
                ],
                'province.*.corporate_service_quantity_value' => [
                    'required',
                    'numeric',
                    function ($attribute, $value, $fail) use ($input) {
                        $before_corporate_service_quantity_value = Arr::get($input, str_replace('corporate_service_quantity_value', 'before_corporate_service_quantity_value', $attribute));
                        if ($value < $before_corporate_service_quantity_value) {
                            $fail('Tổng giao phải lớn hơn hoặc bằng với chỉ tiêu.');
                        }
                    },
                ],

                'province.*.external_product_customer_number' => [
                    'required',
                    'numeric',
                    function ($attribute, $value, $fail) use ($input) {
                        $before_external_product_customer_number = Arr::get($input, str_replace('external_product_customer_number', 'before_external_product_customer_number', $attribute));
                        if ($value < $before_external_product_customer_number) {
                            $fail('Chỉ tiêu và tổng giao không khớp SL Khách.');
                        }
                    },
                ],
                'province.*.external_product_quantity_value' => [
                    'required',
                    'numeric',
                    function ($attribute, $value, $fail) use ($input) {
                        $before_external_product_quantity_value = Arr::get($input, str_replace('external_product_quantity_value', 'before_external_product_quantity_value', $attribute));
                        if ($value < $before_external_product_quantity_value) {
                            $fail('Tổng giao phải lớn hơn hoặc bằng với chỉ tiêu.');
                        }
                    },
                ],
                'province.*.external_service_customer_number' => [
                    'required',
                    'numeric',
                    function ($attribute, $value, $fail) use ($input) {
                        $before_external_service_customer_number = Arr::get($input, str_replace('external_service_customer_number', 'before_external_service_customer_number', $attribute));
                        if ($value < $before_external_service_customer_number) {
                            $fail('Chỉ tiêu và tổng giao không khớp SL Khách.');
                        }
                    },
                ],
                'province.*.external_service_quantity_value' => [
                    'required',
                    'numeric',
                    function ($attribute, $value, $fail) use ($input) {
                        $before_external_service_quantity_value = Arr::get($input, str_replace('external_service_quantity_value', 'before_external_service_quantity_value', $attribute));
                        if ($value < $before_external_service_quantity_value) {
                            $fail('Tổng giao phải lớn hơn hoặc bằng với chỉ tiêu.');
                        }
                    },
                ],
                'province.*.employee' => 'required|array|min:1',
                'province.*.employee.*.employee_id' => 'required',
                // 'province.*.employee.*.customers' => 'required|array|min:1',
                'province.*.employee.*.customers' => function ($attribute, $value, $fail) use ($request) {
                    $corporate_product_customer_number = Arr::get($request->all(), str_replace('customers', 'corporate_product_customer_number', $attribute));
                    $corporate_product_quantity_value = Arr::get($request->all(), str_replace('customers', 'corporate_product_quantity_value', $attribute));
                    $corporate_service_customer_number = Arr::get($request->all(), str_replace('customers', 'corporate_service_customer_number', $attribute));
                    $corporate_service_quantity_value = Arr::get($request->all(), str_replace('customers', 'corporate_service_quantity_value', $attribute));
                    if (!$value) {
                        if (!empty($corporate_product_customer_number) || !empty($corporate_product_quantity_value) || !empty($corporate_service_customer_number) || !empty($corporate_service_quantity_value)) {
                            $fail('Bắt buộc nhập');
                        }
                    }
                },
                //'province.*.employee.*.customers.*.customer_id' => 'required',
                'province.*.employee.*.corporate_product_customer_number' =>  function ($attribute, $value, $fail) use ($request) {
                    $corporate_service_customer_number = Arr::get($request->all(), str_replace('corporate_product_customer_number', 'corporate_service_customer_number', $attribute));
                    $external_product_customer_number = Arr::get($request->all(), str_replace('corporate_product_customer_number', 'external_product_customer_number', $attribute));
                    $external_service_customer_number = Arr::get($request->all(), str_replace('corporate_product_customer_number', 'external_service_customer_number', $attribute));

                    if (!$value) {
                        $corporate_product_quantity_value = Arr::get($request->all(), str_replace('corporate_product_customer_number', 'corporate_product_quantity_value', $attribute));
                        if ($corporate_product_quantity_value) {
                            $fail('Bắt buộc nhập SL Khách vì đã có doanh số');
                        } else if (empty($corporate_service_customer_number) && empty($external_product_customer_number) && empty($external_service_customer_number)) {
                            $fail('Bắt buộc nhập hàng hoặc dịch vụ ở khách hãng hoặc khách khác');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'province.*.employee.*.corporate_product_quantity_value' =>  function ($attribute, $value, $fail) use ($request) {
                    $corporate_service_quantity_value = Arr::get($request->all(), str_replace('corporate_product_quantity_value', 'corporate_service_quantity_value', $attribute));
                    $external_product_quantity_value = Arr::get($request->all(), str_replace('corporate_product_quantity_value', 'external_product_quantity_value', $attribute));
                    $external_service_quantity_value = Arr::get($request->all(), str_replace('corporate_product_quantity_value', 'external_service_quantity_value', $attribute));

                    if (!$value) {
                        $corporate_product_customer_number = Arr::get($request->all(), str_replace('corporate_product_quantity_value', 'corporate_product_customer_number', $attribute));
                        if ($corporate_product_customer_number) {
                            $fail('Bắt buộc nhập SL Khách vì đã có doanh số');
                        } else if (empty($corporate_service_quantity_value) && empty($external_product_quantity_value) && empty($external_service_quantity_value)) {
                            $fail('Bắt buộc nhập hàng hoặc dịch vụ ở khách hãng hoặc khách khác');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'province.*.employee.*.corporate_service_customer_number' =>  function ($attribute, $value, $fail) use ($request) {
                    $corporate_product_customer_number = Arr::get($request->all(), str_replace('corporate_service_customer_number', 'corporate_product_customer_number', $attribute));
                    $external_product_customer_number = Arr::get($request->all(), str_replace('corporate_service_customer_number', 'external_product_customer_number', $attribute));
                    $external_service_customer_number = Arr::get($request->all(), str_replace('corporate_service_customer_number', 'external_service_customer_number', $attribute));

                    if (!$value) {
                        $corporate_service_quantity_value = Arr::get($request->all(), str_replace('corporate_service_customer_number', 'corporate_service_quantity_value', $attribute));
                        if ($corporate_service_quantity_value) {
                            $fail('Bắt buộc nhập SL Khách vì đã có doanh số');
                        } else if (empty($corporate_product_customer_number) && empty($external_product_customer_number) && empty($external_service_customer_number)) {
                            $fail('Bắt buộc nhập hàng hoặc dịch vụ ở khách hãng hoặc khách khác');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'province.*.employee.*.corporate_service_quantity_value' => function ($attribute, $value, $fail) use ($request) {
                    $corporate_product_quantity_value = Arr::get($request->all(), str_replace('corporate_service_quantity_value', 'corporate_product_quantity_value', $attribute));
                    $external_product_quantity_value = Arr::get($request->all(), str_replace('corporate_service_quantity_value', 'external_product_quantity_value', $attribute));
                    $external_service_quantity_value = Arr::get($request->all(), str_replace('corporate_service_quantity_value', 'external_service_quantity_value', $attribute));

                    if (!$value) {
                        $corporate_service_customer_number = Arr::get($request->all(), str_replace('corporate_service_quantity_value', 'corporate_service_customer_number', $attribute));
                        if ($corporate_service_customer_number) {
                            $fail('Bắt buộc nhập SL Khách vì đã có doanh số');
                        } else if (empty($corporate_product_quantity_value) && empty($external_product_quantity_value) && empty($external_service_quantity_value)) {
                            $fail('Bắt buộc nhập hàng hoặc dịch vụ ở khách hãng hoặc khách khác');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'province.*.employee.*.external_product_customer_number' =>  function ($attribute, $value, $fail) use ($request) {
                    $corporate_product_customer_number = Arr::get($request->all(), str_replace('external_product_customer_number', 'corporate_product_customer_number', $attribute));
                    $corporate_service_customer_number = Arr::get($request->all(), str_replace('external_product_customer_number', 'corporate_service_customer_number', $attribute));
                    $external_service_customer_number = Arr::get($request->all(), str_replace('external_product_customer_number', 'external_service_customer_number', $attribute));

                    if (!$value) {
                        $external_product_quantity_value = Arr::get($request->all(), str_replace('external_product_customer_number', 'external_product_quantity_value', $attribute));
                        if ($external_product_quantity_value) {
                            $fail('Bắt buộc nhập SL Khách vì đã có doanh số');
                        } else if (empty($corporate_product_customer_number) && empty($corporate_service_customer_number) && empty($external_service_customer_number)) {
                            $fail('Bắt buộc nhập hàng hoặc dịch vụ ở khách hãng hoặc khách khác');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'province.*.employee.*.external_product_quantity_value' => function ($attribute, $value, $fail) use ($request) {
                    $corporate_product_quantity_value = Arr::get($request->all(), str_replace('external_product_quantity_value', 'corporate_product_quantity_value', $attribute));
                    $corporate_service_quantity_value = Arr::get($request->all(), str_replace('external_product_quantity_value', 'corporate_service_quantity_value', $attribute));
                    $external_service_quantity_value = Arr::get($request->all(), str_replace('external_product_quantity_value', 'external_service_quantity_value', $attribute));

                    if (!$value) {
                        $external_product_customer_number = Arr::get($request->all(), str_replace('external_product_quantity_value', 'external_product_customer_number', $attribute));
                        if ($external_product_customer_number) {
                            $fail('Bắt buộc nhập SL Khách vì đã có doanh số');
                        } else if (empty($corporate_product_quantity_value) && empty($corporate_service_quantity_value) && empty($external_service_quantity_value)) {
                            $fail('Bắt buộc nhập hàng hoặc dịch vụ ở khách hãng hoặc khách khác');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'province.*.employee.*.external_service_customer_number' =>  function ($attribute, $value, $fail) use ($request) {
                    $corporate_product_customer_number = Arr::get($request->all(), str_replace('external_service_customer_number', 'corporate_product_customer_number', $attribute));
                    $corporate_service_customer_number = Arr::get($request->all(), str_replace('external_service_customer_number', 'corporate_service_customer_number', $attribute));
                    $external_product_customer_number = Arr::get($request->all(), str_replace('external_service_customer_number', 'external_product_customer_number', $attribute));

                    if (!$value) {
                        $external_service_quantity_value = Arr::get($request->all(), str_replace('external_service_customer_number', 'external_service_quantity_value', $attribute));
                        if ($external_service_quantity_value) {
                            $fail('Bắt buộc nhập SL Khách vì đã có doanh số');
                        } else if (empty($corporate_product_customer_number) && empty($corporate_service_customer_number) && empty($external_product_customer_number)) {
                            $fail('Bắt buộc nhập hàng hoặc dịch vụ ở khách hãng hoặc khách khác');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'province.*.employee.*.external_service_quantity_value' => function ($attribute, $value, $fail) use ($request) {
                    $corporate_product_quantity_value = Arr::get($request->all(), str_replace('external_service_quantity_value', 'corporate_product_quantity_value', $attribute));
                    $corporate_service_quantity_value = Arr::get($request->all(), str_replace('external_service_quantity_value', 'corporate_service_quantity_value', $attribute));
                    $external_product_quantity_value = Arr::get($request->all(), str_replace('external_service_quantity_value', 'external_product_quantity_value', $attribute));

                    if (!$value) {
                        $external_service_customer_number = Arr::get($request->all(), str_replace('external_service_quantity_value', 'external_service_customer_number', $attribute));
                        if ($external_service_customer_number) {
                            $fail('Bắt buộc nhập SL Khách vì đã có doanh số');
                        } else if (empty($corporate_product_quantity_value) && empty($corporate_service_quantity_value) && empty($external_product_quantity_value)) {
                            $fail('Bắt buộc nhập hàng hoặc dịch vụ ở khách hãng hoặc khách khác');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
            ];
        }

        $validate = FacadesValidator::make(
            $request->all(),
            $rule,
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo phiếu giao chỉ tiêu thất bại!', $validate->errors());
        }

        FacadesDB::beginTransaction();
        $message = "Yêu cầu lưu thành công! Yêu cầu cần được gửi để được xử lý";
        try {
            $input = $request->all();
            $object->status = $request->status;
            $object->save();
            $object->synEmployeeGroup($input['province'], $request->year);
            if ($object->status == BusinessTargetForDepartment::CHO_DUYET) {
                if (!Employee::withPermissionRole('Duyệt chỉ tiêu kinh doanh theo nhân viên', auth()->user()->info->company_id)) {
                    return $this->responseErrors('Chưa phân quyền người duyệt theo nhân viên!');
                }
                foreach(Employee::withPermissionRole('Duyệt chỉ tiêu kinh doanh theo nhân viên', auth()->user()->info->company_id) as $user) {
                    $content = "Bạn có một yêu cầu lập chỉ tiêu kinh doanh cần duyệt từ " . auth()->user()->fullname;
                    $url = route("target_business_department.show", $object->id, false);
                    $message = "Yêu cầu lập chỉ tiêu kinh doanh nhân viên đã được gữi!";
                    $object->received_time = Carbon::now()->format('Y-m-d H:i:s');
                    $object->save();
                    NotificationHelper::sendNotify($user, $url, $content, $object->employee_id);
                }
            }
            FacadesDB::commit();
            return $this->responseSuccess($object, $message);
        } catch (Exception $e) {
            dd($e);
            Log::error($e->getMessage());
            FacadesDB::rollBack();
            return $this->responseErrors('Lập phiếu giao chỉ tiêu thất bại');
        }
    }

    public function cancelApprove($id)
    {
        FacadesDB::beginTransaction();
        try {
            $object = BusinessTargetForDepartment::findOrFail($id);
            if (!$object->canCancelApprove()) {
                return $this->responseErrors('Không có quyền hủy duyệt');
            }
            $object->status = BusinessTargetForDepartment::DANG_TAO;
            $object->save();

            $url = route('target_business_department.show', $object->id, false);
            $content = 'Kế hoạch của bạn đã bị hủy duyệt';
            NotificationHelper::sendNotify($object->created_by, $url, $content);

            FacadesDB::commit();
            return $this->responseSuccess($object, 'Thao tác thành công');
        } catch (Exception $e) {
            FacadesDB::rollback();
            return $this->responseErrors($e, 'Có lỗi xảy ra');
        }

    }

    public function approve(Request $request, $id)
    {
        $object = BusinessTargetForDepartment::findOrFail($id);
        if (!$object->canApprove()) {
            return $this->responseErrors('Bạn không có quyền');
        }
        $rule = [
            'status' => 'required|numeric|in:1,3',
        ];

        if ($request->status == 1) {
            $rule = array_merge($rule, [
                'note' => 'required'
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
            $object->note = $request->note;
            $object->status = $status;
            if ($request->status == 3) {
                $object->approved_time = Carbon::now();
                $object->approved_by = auth()->user()->id;
            }
            $object->save();

            $url = route("target_business_department.show", $object->id, false);

            if ($object->status == BusinessTargetForDepartment::DANG_TAO) {
                $content = "BGĐ " . Auth::user()->fullname . " không duyệt lập chỉ tiêu nhân viên <b>" . $object->code . "</b>";
                NotificationHelper::sendNotify($object->created_by, $url, $content, Auth::user()->id);
            }
            FacadesDB::commit();
            return $this->responseSuccess('', 'Thao tác thành công');
        } catch (Exception $e) {
            FacadesDB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function show($id)
    {
        $info = auth()->user()->info;
        $object = BusinessTargetForDepartment::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        if (auth()->user()->hasRole('Super Admin')) {
            $departments = Department::query()
                ->select('id as department_id', 'name')
                ->where('company_id', $info->company_id)->get();
        } else {
            $departments = EmployeeManageDepartment::query()
                ->join('departments', 'departments.id', '=', 'employee_manage_departments.department_id')
                ->where('employee_manage_departments.employee_id', auth()->user()->id)
                ->where('employee_manage_departments.company_id', $info->company_id)->get();
        }

        // Get tỉnh thành
        $provinces = Province::query()->where('status', 1)->get();
        $objects = BusinessTargetForDepartment::getDataForShow($id);
        $department_name = $objects->plan_department_name;
        $yearNow = $objects->year;
        $years = Company::getNowYears();
        $department_id = $objects->plan_department_id;
        // Get data department in province year
        // Get data chỉ tiêu được giao cho phòng ban
        $objects['department_name'] = $department_name;
        $objects['department_id'] = $department_id;
        $objects['year'] = $yearNow;
        $created_by = $objects->employee_create->info->fullname;
        $created_time = $objects->created_at->format('d/m/Y');
        return view('target.department.show', compact(['objects', 'years', 'provinces', 'departments', 'department_id', 'created_by','created_time']));
    }

    public function delete($id)
    {
        $object = BusinessTargetForDepartment::findOrFail($id);
        if (!$object->canEdit()) {
            $notificationMsg = array(
                "message" => "Không thể xóa yêu cầu lập chỉ tiêu nhân viên!",
                "alert-type" => "warning"
            );
            return back()->with($notificationMsg);
        }

        BusinessTargetForCustomer::where('business_target_for_department_id', $object->id)->delete();
        BusinessTargetForEmployee::where('business_target_for_department_id', $object->id)->delete();
        BusinessTargetForProvince::where('business_target_for_department_id', $object->id)->delete();
        $object->delete();

        $message = array(
            "message" => "Xóa yêu cầu thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('target_business_department.index')->with($message);
    }

    public function printList(Request $request)
    {
        $objects = BusinessTargetForDepartment::searchByFilter($request)->get();
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['CHI_TIET'] = BusinessTargetForDepartment::getListTableAttribute($objects);

        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_PHIEU_GIAO_CHI_TIEU_KINH_DOANH_THEO_NHAN_VIEN)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request)
    {
        $objects = BusinessTargetForDepartment::searchByFilter($request)->get();
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Danh sách phiếu giao chỉ tiêu kinh doanh theo nhân viên';
        $result['CHI_TIET'] = BusinessTargetForDepartment::getListTableAttribute($objects);

        return (new BusinessTargetCompanyExportExcel())
            ->forData($result)
            ->download('danh_sach_phieu_giao_chi_tieu_theo_nhan_vien.xlsx');

    }

    public function print($id, Request $request)
    {
        $objects = BusinessTargetForDepartment::getDataForShow($id);
        $department_name = $objects->plan_department_name;
        $yearNow = $objects->year;
        $department_id = $objects->plan_department_id;
        $objects['department_name'] = $department_name;
        $objects['department_id'] = $department_id;
        $objects['year'] = $yearNow;
        if ($request->print_type == 'total') {
            $json = (new BusinessTargetForDepartment())->getGeneralTarget($objects);
            $json->year = $objects['year'];
            $json->created_at = $objects->created_at;
            $json->code = $objects->code;
            $json->department_name = $objects->department_name;
        } else {
            $json = $objects;
        }
        $data = BusinessTargetForDepartment::getPrintDataAttribute($json, $request->print_type);
        $template = ReportTemplate::where('id', ReportTemplate::PHIEU_GIAO_CHI_TIEU_KINH_DOANH_THEO_NHAN_VIEN)->firstOrFail();
        $template = fillReport($template->template, $data);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function beforeYearData(Request $request) {
        $yearBefore = (int) $request->year - 1;
        $department_group_id = $request->department_group_id;
        $data = BusinessTargetForDepartment::beforeYearData($yearBefore, $department_group_id);
        $json = [
            'data' => $data,
        ];
        return $this->responseSuccess($json);
    }

}
