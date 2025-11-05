<?php

namespace App\Http\Controllers\Plan;

use App\Helpers\CmcS3Helper;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Model\Common\Notification;
use App\Employee;
use App\ExcelExports\MarketEmployeePlanExcel;
use App\Helpers\NotificationHelper;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Company;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Model\Common\Province;
use App\Model\Common\ReportTemplate;
use Response;
use Validator;
use \stdClass;
use \Carbon\Carbon;
use DB;
use Illuminate\Support\Facades\Redis;
use App\Model\Order\InlandOrderRequest;
use App\Model\Plan\Market\MarketDepartmentPlan;
use App\Model\Plan\Market\MarketEmployeePlan;
use App\Model\Plan\Market\MarketEmployeePlanCustomer;
use App\Model\Plan\Market\MarketEmployeePlanMonth;
use App\Model\Plan\Market\MarketEmployeePlanProvince;
use App\Model\Plan\SalesDepartmentPlan;
use App\Model\Plan\SalesEmployeePlan;
use App\Model\Plan\SalesEmployeePlanCustomer;
use App\Model\Plan\SalesEmployeePlanMonth;
use App\Model\Plan\SalesEmployeePlanProvince;
use Exception;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response as FacadesResponse;
use Illuminate\Support\Facades\Validator as FacadesValidator;
use Yajra\DataTables\DataTables;

class MarketDepartmentPlanController extends Controller
{
    use ResponseTrait;

    public function index(Request $request)
    {
        $_type = $request->type ?: 'index';
        $years = Company::getYears();
        return view('plan.market.department.index', compact(['_type', 'years']));
    }

    public function forApprover(Request $request)
    {
        $years = Company::getYears();
        $_type = 'for-approved';
        return view('plan.market.department.approver_index', compact('_type', 'years'));
    }

    public function searchData(Request $request)
    {
        $objects = MarketDepartmentPlan::searchByFilter($request);
        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="' . route('plan_market_department.show', $object->id) . '"  target="_blank">' . $object->code . '</a>';
            })
            ->editColumn('year', function ($object) {
                return $object->year;
            })
            ->editColumn('department_id', function ($object) {
                if (!$object->department->name) return '';
                return "<div class='product-name text-info'>" . $object->department->name . "</div>";
            })
            ->editColumn('total_order_quantity', function ($object) {
                return formatCurrency($object->total_order_quantity);
            })
            ->editColumn('total_order_quantity_value', function ($object) {
                return formatCurrency($object->total_order_quantity_value);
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
                return getStatus($object->status, MarketDepartmentPlan::STATUSES);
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
                    $result = $result . ' <a href="' . route('plan_market_department.edit', $object->id) . '"  class="dropdown-item" title="Sửa yêu cầu"><i class="fa fa-angle-right"></i> Sửa</a>';
                    $result = $result . ' <a href="' . route('plan_market_department.delete', $object->id) . '" title="Xóa yêu cầu" class="dropdown-item delete"><i class="fa fa-angle-right"></i> Xóa</a>';
                    // if (!$object->market_company_plan_id) {
                    //     $result = $result . ' <a href="' . route('plan_market_department.delete', $object->id) . '" title="Xóa yêu cầu" class="dropdown-item delete"><i class="fa fa-angle-right"></i> Xóa</a>';
                    // }
                }
                if ($object->canApprove()) {
                    $result = $result . ' <a href="' . route('plan_market_department.show', $object->id) . '"  class="dropdown-item" title="Duyệt"><i class="fa fa-angle-right"></i> Duyệt</a>';
                }
                if ($object->canCancelApprove()) {
                    $result = $result . ' <a href="' . route('plan_market_department.show', $object->id) . '"  class="dropdown-item" title="Duyệt"><i class="fa fa-angle-right"></i> Hủy duyệt</a>';
                }
                $result = $result . '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'department_id', 'created_by', 'approved_by', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function cancelApprove($id)
    {
        FacadesDB::beginTransaction();
        try {
            $object = MarketDepartmentPlan::findOrFail($id);
            if (!$object->canCancelApprove()) {
                return $this->responseErrors('Không có quyền hủy duyệt');
            }
            $object->status = MarketDepartmentPlan::DANG_TAO;
            $object->save();

            $url = route('plan_market_department.show', $object->id, false);
            $content = 'Kế hoạch phòng của bạn đã bị hủy duyệt';
            NotificationHelper::sendNotify($object->created_by, $url, $content);

            FacadesDB::commit();
            return $this->responseSuccess($object, 'Thao tác thành công');
        } catch (Exception $e) {
            FacadesDB::rollback();
            return $this->responseErrors($e, 'Có lỗi xảy ra');
        }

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
        $markets = MarketEmployeePlan::getDataForDepartment($yearNow, $info->department_id);
        $years = Company::getNowYears();
        $months = Company::getNowMonths(Carbon::now()->format('Y'));
        $objects = [];
        $objects['departments'] = $markets;
        $objects['count_departments'] = count($markets);
        $objects['department_name'] = $department_name;
        $objects['department_id'] = $info->department->id;
        $objects['year'] = Carbon::now()->format('Y');
        $objects['months'] = $months;
        $department_id = $info->department->id;
        $provinces = Province::query()->where('status', 1)->get();
        return view('plan.market.department.create', compact(['objects', 'years', 'provinces', 'departments', 'department_id']));
    }

    public function getDataDepartment(Request $request)
    {
        $json = new stdClass();
        $json->success = true;
        $info = auth()->user()->info;
        $department = Department::find($request->department_id);
        $markets = MarketEmployeePlan::getDataForDepartment($request->year, $request->department_id);
        $json->data = $markets;
        $json->department_name = $department->name;
        $json->count_departments = count($markets);
        return Response::json($json);
    }

    public function getDataYears(Request $request)
    {
        $json = new stdClass();
        $json->success = true;
        $year = $request->year;
        $department = Department::find($request->department_id);
        $months = Company::getNowMonths($year);
        $markets = MarketEmployeePlan::getDataForDepartment($year, $request->department_id);
        $json->months = $months;
        $json->year = $year;
        $json->data = $markets;
        $json->department_name = $department->name;
        $json->count_departments = count($markets);
        return Response::json($json);
    }

    public function store(Request $request)
    {
        ini_set('max_execution_time', 600);
        if ($request->status == MarketEmployeePlan::TP_DA_DUYET) {
            $rule = [
                'status' => 'required|numeric|in:3,4',
                'departments' => 'nullable|array|min:1',
                'departments.*.months' => 'nullable|array|min:1',
                'departments.*.months.*.provinces' => 'nullable',
               // 'departments.*.months.*.provinces' => 'nullable|array|min:1',
                'departments.*.months.*.provinces.*.province_id' => 'nullable|exists:provinces,id',
                'departments.*.months.*.provinces.*.customers' => 'nullable|array|min:1',
                'departments.*.months.*.provinces.*.customers.*.product_order_quantity' => 'nullable|gte:0',
                'departments.*.months.*.provinces.*.customers.*.product_order_quantity_value' => 'nullable|gte:0',
                'departments.*.months.*.provinces.*.customers.*.service_order_quantity' => 'nullable|gte:0',
                'departments.*.months.*.provinces.*.customers.*.service_order_quantity_value' => 'nullable|gte:0',
                'departments.*.months.*.provinces.*.customers.*.customer_id' => 'nullable'
            ];
        } else {
            $rule = [
                'status' => 'required|numeric|in:3,4',
                'departments' => 'required|array|min:1',
                'departments.*.months' => 'required|array|min:1',
                'departments.*.months.*.provinces' => 'nullable',
                // 'departments.*.months.*.provinces' => 'required|array|min:1',
                'departments.*.months.*.provinces.*.province_id' => 'required|exists:provinces,id',
                'departments.*.months.*.provinces.*.customers' => 'required|array|min:1',
                'departments.*.months.*.provinces.*.customers.*.product_order_quantity' => function ($attribute, $value, $fail) use ($request) {
                    $attributes = explode('.', $attribute);
                    $service_order_quantity = Arr::get($request->all(), str_replace('product_order_quantity', 'service_order_quantity', $attribute));
                    $service_order_quantity_value = Arr::get($request->all(), str_replace('product_order_quantity', 'service_order_quantity_value', $attribute));
                    if (!$value) {
                        $product_order_quantity_value = Arr::get($request->all(), str_replace('product_order_quantity', 'product_order_quantity_value', $attribute));
                        if ($product_order_quantity_value) {
                            $fail('Bắt buộc nhập SL vì đã có giá trị');
                        }
                        if (empty($service_order_quantity) && empty($service_order_quantity_value)) {
                            $fail('Bắt buộc nhập báo giá hàng hóa hoặc báo giá dịch vụ');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'departments.*.months.*.provinces.*.customers.*.product_order_quantity_value' => function ($attribute, $value, $fail) use ($request) {
                    $attributes = explode('.', $attribute);
                    $service_order_quantity = Arr::get($request->all(), str_replace('product_order_quantity_value', 'service_order_quantity', $attribute));
                    $service_order_quantity_value = Arr::get($request->all(), str_replace('product_order_quantity_value', 'service_order_quantity_value', $attribute));
                    if (!$value) {
                        $product_order_quantity = Arr::get($request->all(), str_replace('product_order_quantity_value', 'product_order_quantity', $attribute));
                        if ($product_order_quantity) {
                            $fail('Bắt buộc nhập GT vì đã có số lượng');
                        }
                        if (empty($service_order_quantity) && empty($service_order_quantity_value)) {
                            $fail('Bắt buộc nhập báo giá hàng hóa hoặc báo giá dịch vụ');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'departments.*.months.*.provinces.*.customers.*.service_order_quantity' => function ($attribute, $value, $fail) use ($request) {
                    $attributes = explode('.', $attribute);
                    $product_order_quantity = Arr::get($request->all(), str_replace('service_order_quantity', 'product_order_quantity', $attribute));
                    $product_order_quantity_value = Arr::get($request->all(), str_replace('service_order_quantity', 'product_order_quantity_value', $attribute));
                    if (!$value) {
                        $service_order_quantity_value = Arr::get($request->all(), str_replace('service_order_quantity', 'service_order_quantity_value', $attribute));
                        if ($service_order_quantity_value) {
                            $fail('Bắt buộc nhập SL vì đã có giá trị');
                        }
                        if (empty($product_order_quantity) && empty($product_order_quantity_value)) {
                            $fail('Bắt buộc nhập báo giá hàng hóa hoặc báo giá dịch vụ');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'departments.*.months.*.provinces.*.customers.*.service_order_quantity_value' => function ($attribute, $value, $fail) use ($request) {
                    $attributes = explode('.', $attribute);
                    $product_order_quantity = Arr::get($request->all(), str_replace('service_order_quantity_value', 'product_order_quantity', $attribute));
                    $product_order_quantity_value = Arr::get($request->all(), str_replace('service_order_quantity_value', 'product_order_quantity_value', $attribute));
                    if (!$value) {
                        $service_order_quantity = Arr::get($request->all(), str_replace('service_order_quantity_value', 'service_order_quantity', $attribute));
                        if ($service_order_quantity) {
                            $fail('Bắt buộc nhập GT vì đã có SL');
                        }
                        if (empty($product_order_quantity) && empty($product_order_quantity_value)) {
                            $fail('Bắt buộc nhập báo giá hàng hóa hoặc báo giá dịch vụ');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'departments.*.months.*.provinces.*.customers.*.customer_id' => 'required'
            ];
        }

        $translate = [
            'departments.*.months.*.provinces.*.province_id.required' => 'Chọn tỉnh thành',
            'departments.*.months.*.provinces.*.province_id.exists' => 'Tỉnh thành không tồn tại',
            'departments.months.*.provinces.*.customers.*.product_order_quantity.gte' => 'Nhập số lớn hơn 0',
            'departments.months.*.provinces.*.customers.*.product_order_quantity_value.gte' => 'Nhập số lớn hơn 0',
            'departments.months.*.provinces.*.customers.*.service_order_quantity.gte' => 'Nhập số lớn hơn 0',
            'departments.months.*.provinces.*.customers.*.service_order_quantity_value.gte' => 'Nhập số lớn hơn 0',
            'departments.*.months.*.provinces.*.customers.*.customer_id.required' => 'Bắt buộc nhập',
        ];
        $validate = FacadesValidator::make(
            $request->all(),
            $rule,
            $translate
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo yêu cầu lập kế hoạch thị trường thất bại!', $validate->errors());
        }

        // check lập kế hoạch
        $plan = MarketDepartmentPlan::where('year', $request->year)
            ->where('department_id', $request->department_id)
            ->first();
        if ($plan) {
            return $this->responseErrors('Kế hoạch phòng ban ' . $request->year . ' đã được lập bởi bạn!', $validate->errors());
        }

        FacadesDB::beginTransaction();
        $message = "Yêu cầu lưu thành công! Yêu cầu cần được gửi để được xử lý";
        try {
            $input = $request->all();
            $object = new MarketDepartmentPlan();
            $object->code = randomString(16);
            $object->year = $request->year;
            $object->status = ($request->status == MarketEmployeePlan::TP_DA_DUYET) ? MarketDepartmentPlan::DANG_TAO : MarketDepartmentPlan::CHO_DUYET;
            $object->product_order_quantity = $request->product_order_quantity;
            $object->product_order_quantity_value = $request->product_order_quantity_value;
            $object->service_order_quantity = $request->service_order_quantity;
            $object->service_order_quantity_value = $request->service_order_quantity_value;
            $object->total_order_quantity = $request->total_order_quantity;
            $object->total_order_quantity_value = $request->total_order_quantity_value;
            $object->number_customer_old = $request->number_customer_old;
            $object->number_customer_new = $request->number_customer_new;
            $object->number_province = $request->number_province;
            $object->number_customer_common = $request->number_customer_common;
            $object->department_id = $request->department_id;
            $object->employee_id = auth()->user()->id;
            $object->save();
            $object->generateCode();
            $res = $object->syncDepartments($input['departments'], $request->year, $request->status, $request->department_id);
            if ($object->status == MarketDepartmentPlan::CHO_DUYET) {
                foreach (Employee::withPermission('Duyệt kế hoạch phát triển thị trường phòng', $object->company_id) as $user) {
                    $content = "Bạn có một yêu cầu duyệt kế hoạch thị trường của phòng ban từ " . auth()->user()->fullname;
                    $url = route("plan_market_department.show", $object->id, false);
                    $message = "Yêu cầu duyệt kế hoạch thị trường cho phòng ban đã được gửi đến BGĐ!";
                    // $object->approved_by = $user;
                    $object->received_time = Carbon::now()->format('Y-m-d H:i:s');
                    $object->save();
                    NotificationHelper::sendNotify($user, $url, $content, $object->employee_id);
                }
            }
            $object->number_employee_old = $res['number_employee_old'];
            $object->number_employee_new = $res['number_employee_new'];
            $object->save();
            FacadesDB::commit();
            return $this->responseSuccess($object, $message);
        } catch (Exception $e) {
            Log::error($e->getMessage());
            FacadesDB::rollBack();
            return $this->responseErrors('Lập kế hoạch thất bại');
        }
    }

    public function marketTab(Request $request) {
        $json = (new MarketDepartmentPlan())->getDetailMarket($request);
        return FacadesResponse::json($json);
    }

    public function marketTabMonth(Request $request)
    {
        $json = (new MarketDepartmentPlan())->getDetailMarketTabMonth($request);
        return FacadesResponse::json($json);
    }

    public function edit(Request $request, $id)
    {
        $object = MarketDepartmentPlan::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $info = auth()->user()->info;
        if ($object->status == MarketDepartmentPlan::DANG_TAO) {
            // Cập nhật lại thêm kế hoạch
            $empls = MarketEmployeePlan::where('status', MarketEmployeePlan::DA_DUYET)
                ->where('department_id', $info->department_id)
                ->where('year', $object->year)
                ->whereNull('market_department_plan_id')
                ->get();
            FacadesDB::beginTransaction();
            try {
                foreach ($empls as $e) {
                    $o = MarketEmployeePlan::find($e->id);
                    $o->market_department_plan_id = $object->id;
                    $o->save();
                }
                FacadesDB::commit();
            } catch (Exception $e) {
                FacadesDB::rollBack();
                Log::error($e);
                return view('not_found');
            }
        }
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
        $objects = MarketDepartmentPlan::getDataForEdit($id);
        $now_year = Carbon::now()->format('Y');
        $years = Company::getNowYears($objects->year);
        $objects['departments'] = $objects->markets;
        $objects['count_departments'] = (int) $objects->number_employee_old;
        $objects['department_name'] = $objects->department->name;
        $objects['department_id'] = $objects->department_id;
        $department_id = $objects->department_id;
        $objects['year'] = $objects->year;
        $months = Company::getNowMonths($objects->year);
        $objects['months'] = $months;
        $provinces = Province::query()->where('status', 1)->get();
        return view('plan.market.department.edit', compact(['objects', 'years', 'provinces', 'departments', 'department_id']));
    }

    public function update(Request $request, $id)
    {
        ini_set('max_execution_time', 600);
        $object = MarketDepartmentPlan::findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Bạn không có quyền');
        }
        if ($request->status == MarketEmployeePlan::TP_DA_DUYET) {
            $rule = [
                'status' => 'required|numeric|in:3,4',
                'departments' => 'nullable|array|min:1',
                'departments.*.months' => 'nullable|array|min:1',
                'departments.*.months.*.provinces' => 'nullable',
                'departments.*.months.*.provinces.*.province_id' => 'nullable|exists:provinces,id',
                'departments.*.months.*.provinces.*.customers' => 'nullable|array|min:1',
                'departments.*.months.*.provinces.*.customers.*.product_order_quantity' => 'nullable|gte:0',
                'departments.*.months.*.provinces.*.customers.*.product_order_quantity_value' => 'nullable|gte:0',
                'departments.*.months.*.provinces.*.customers.*.service_order_quantity' => 'nullable|gte:0',
                'departments.*.months.*.provinces.*.customers.*.service_order_quantity_value' => 'nullable|gte:0',
                'departments.*.months.*.provinces.*.customers.*.customer_id' => 'nullable'
            ];
        } else {
            $rule = [
                'status' => 'required|numeric|in:3,4',
                'departments' => 'required|array|min:1',
                'departments.*.months' => 'required|array|min:1',
                'departments.*.months.*.provinces' => 'nullable',
                'departments.*.months.*.provinces.*.province_id' => 'required|exists:provinces,id',
                'departments.*.months.*.provinces.*.customers' => 'required|array|min:1',
                'departments.*.months.*.provinces.*.customers.*.customer_id' => 'required',
                'departments.*.months.*.provinces.*.customers.*.product_order_quantity' => function ($attribute, $value, $fail) use ($request) {
                    $attributes = explode('.', $attribute);
                    $service_order_quantity = Arr::get($request->all(), str_replace('product_order_quantity', 'service_order_quantity', $attribute));
                    $service_order_quantity_value = Arr::get($request->all(), str_replace('product_order_quantity', 'service_order_quantity_value', $attribute));
                    if (!$value) {
                        $product_order_quantity_value = Arr::get($request->all(), str_replace('product_order_quantity', 'product_order_quantity_value', $attribute));
                        if ($product_order_quantity_value) {
                            $fail('Bắt buộc nhập SL vì đã có giá trị');
                        }
                        if (empty($service_order_quantity) && empty($service_order_quantity_value)) {
                            $fail('Bắt buộc nhập báo giá hàng hóa hoặc báo giá dịch vụ');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'departments.*.months.*.provinces.*.customers.*.product_order_quantity_value' => function ($attribute, $value, $fail) use ($request) {
                    $attributes = explode('.', $attribute);
                    $service_order_quantity = Arr::get($request->all(), str_replace('product_order_quantity_value', 'service_order_quantity', $attribute));
                    $service_order_quantity_value = Arr::get($request->all(), str_replace('product_order_quantity_value', 'service_order_quantity_value', $attribute));
                    if (!$value) {
                        $product_order_quantity = Arr::get($request->all(), str_replace('product_order_quantity_value', 'product_order_quantity', $attribute));
                        if ($product_order_quantity) {
                            $fail('Bắt buộc nhập GT vì đã có số lượng');
                        }
                        if (empty($service_order_quantity) && empty($service_order_quantity_value)) {
                            $fail('Bắt buộc nhập báo giá hàng hóa hoặc báo giá dịch vụ');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'departments.*.months.*.provinces.*.customers.*.service_order_quantity' => function ($attribute, $value, $fail) use ($request) {
                    $attributes = explode('.', $attribute);
                    $product_order_quantity = Arr::get($request->all(), str_replace('service_order_quantity', 'product_order_quantity', $attribute));
                    $product_order_quantity_value = Arr::get($request->all(), str_replace('service_order_quantity', 'product_order_quantity_value', $attribute));
                    if (!$value) {
                        $service_order_quantity_value = Arr::get($request->all(), str_replace('service_order_quantity', 'service_order_quantity_value', $attribute));
                        if ($service_order_quantity_value) {
                            $fail('Bắt buộc nhập SL vì đã có giá trị');
                        }
                        if (empty($product_order_quantity) && empty($product_order_quantity_value)) {
                            $fail('Bắt buộc nhập báo giá hàng hóa hoặc báo giá dịch vụ');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'departments.*.months.*.provinces.*.customers.*.service_order_quantity_value' => function ($attribute, $value, $fail) use ($request) {
                    $attributes = explode('.', $attribute);
                    $product_order_quantity = Arr::get($request->all(), str_replace('service_order_quantity_value', 'product_order_quantity', $attribute));
                    $product_order_quantity_value = Arr::get($request->all(), str_replace('service_order_quantity_value', 'product_order_quantity_value', $attribute));
                    if (!$value) {
                        $service_order_quantity = Arr::get($request->all(), str_replace('service_order_quantity_value', 'service_order_quantity', $attribute));
                        if ($service_order_quantity) {
                            $fail('Bắt buộc nhập GT vì đã có SL');
                        }
                        if (empty($product_order_quantity) && empty($product_order_quantity_value)) {
                            $fail('Bắt buộc nhập báo giá hàng hóa hoặc báo giá dịch vụ');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
            ];
        }

        $translate = [
            'departments.*.months.*.provinces.*.province_id.required' => 'Chọn tỉnh thành',
            'departments.*.months.*.provinces.*.province_id.exists' => 'Tỉnh thành không tồn tại',
            'departments.months.*.provinces.*.customers.*.product_order_quantity.gte' => 'Nhập số lớn hơn 0',
            'departments.months.*.provinces.*.customers.*.product_order_quantity_value.gte' => 'Nhập số lớn hơn 0',
            'departments.months.*.provinces.*.customers.*.service_order_quantity.gte' => 'Nhập số lớn hơn 0',
            'departments.months.*.provinces.*.customers.*.service_order_quantity_value.gte' => 'Nhập số lớn hơn 0',
            'departments.*.months.*.provinces.*.customers.*.customer_id.required' => 'Bắt buộc nhập',
        ];
        $validate = FacadesValidator::make(
            $request->all(),
            $rule,
            $translate
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo yêu cầu lập kế hoạch thị trường thất bại!', $validate->errors());
        }

        FacadesDB::beginTransaction();
        $message = "Cập nhật lập kế hoạch thị trường thành công!";
        try {
            $input = $request->all();
            $object->year = $request->year;
            $object->status = ($request->status == MarketEmployeePlan::TP_DA_DUYET) ? MarketDepartmentPlan::DANG_TAO : MarketDepartmentPlan::CHO_DUYET;
            $object->product_order_quantity = $request->product_order_quantity;
            $object->product_order_quantity_value = $request->product_order_quantity_value;
            $object->service_order_quantity = $request->service_order_quantity;
            $object->service_order_quantity_value = $request->service_order_quantity_value;
            $object->total_order_quantity = $request->total_order_quantity;
            $object->total_order_quantity_value = $request->total_order_quantity_value;
            $object->number_customer_old = $request->number_customer_old;
            $object->number_customer_new = $request->number_customer_new;
            $object->number_province = $request->number_province;
            $object->number_customer_common = $request->number_customer_common;
            $object->save();
            $res = $object->syncDepartments($input['departments'], $request->year, $request->status, $request->department_id);
            if ($object->status == MarketDepartmentPlan::CHO_DUYET) {
                foreach (Employee::withPermission('Duyệt kế hoạch phát triển thị trường phòng', $object->company_id) as $user) {
                    $content = "Bạn có một yêu cầu lập kế hoạch thị trường của phòng ban cần duyệt từ " . auth()->user()->fullname;
                    $url = route("plan_market_department.show", $object->id, false);
                    $message = "Yêu cầu lập kế hoạch thị trường cho phòng ban đã được gửi đến BGĐ!";
                    // $object->approved_by = $user;
                    $object->received_time = Carbon::now()->format('Y-m-d H:i:s');
                    $object->save();
                    NotificationHelper::sendNotify($user, $url, $content, $object->employee_id);
                }
            }
            $object->number_employee_old = $res['number_employee_old'];
            $object->number_employee_new = $res['number_employee_new'];
            $object->save();
            FacadesDB::commit();
            return $this->responseSuccess($object, $message);
        } catch (Exception $e) {
            Log::error($e->getMessage());
            FacadesDB::rollBack();
            return $this->responseErrors('Lập kế hoạch thất bại');
        }
    }

    public function approve(Request $request, $id)
    {
        $object = MarketDepartmentPlan::findOrFail($id);
        if (!$object->canApprove()) {
            return $this->responseErrors('Bạn không có quyền');
        }
        $rule = [
            'status' => 'required|numeric|in:1,3',
        ];

        if ($request->status == 1) {
            $rule = array_merge($rule, [
                'approver_comment' => 'required'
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
            $object->approver_comment = $request->approver_comment;
            $object->approved_by = auth()->user()->id;
            $object->status = $status;
            if ($request->status == MarketDepartmentPlan::DA_DUYET) {
                $object->approved_time = Carbon::now();
                $epl_plan = MarketEmployeePlan::where('market_department_plan_id', $object->id)->get();
                foreach ($epl_plan as $e) {
                    $empl = MarketEmployeePlan::find($e->id);
                    $empl->status = MarketEmployeePlan::DA_DUYET;
                    $empl->approver_comment = $request->approver_comment;
                    $empl->approved_by = auth()->user()->id;
                    $empl->approved_time = Carbon::now();
                    $empl->save();
                }
            }
            $object->save();

            $url = route("plan_market_department.show", $object->id, false);

            if ($object->status == MarketEmployeePlan::DANG_TAO) {
                $content = "BGĐ " . Auth::user()->fullname . " không duyệt sổ kế hoạch <b>" . $object->code . " phòng</b>";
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
        $object = MarketDepartmentPlan::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $info = auth()->user()->info;
        if ($object->status == MarketDepartmentPlan::DANG_TAO) {
            // Cập nhật lại thêm kế hoạch
            $empls = MarketEmployeePlan::where('status', MarketEmployeePlan::DA_DUYET)
                ->where('department_id', $info->department_id)
                ->where('year', $object->year)
                ->whereNull('market_department_plan_id')
                ->get();
            FacadesDB::beginTransaction();
            try {
                foreach ($empls as $e) {
                    $o = MarketEmployeePlan::find($e->id);
                    $o->market_department_plan_id = $object->id;
                    $o->save();
                }
                FacadesDB::commit();
            } catch (Exception $e) {
                FacadesDB::rollBack();
                Log::error($e);
                return view('not_found');
            }
        }
        $objects = MarketDepartmentPlan::getDataForEdit($id);
        $departments = Department::query()
                ->select('id as department_id', 'name')
                ->where('id', $objects->department_id)
                ->get();
        $now_year = Carbon::now()->format('Y');
        $years = Company::getNowYears($objects->year);
        $objects['departments'] = $objects->markets;
        $objects['count_sales'] = (int) $objects->number_employee_old;
        $objects['department_name'] = $objects->department->name;
        $objects['department_id'] = $objects->department_id;
        $objects['year'] = $objects->year;
        $department_id = $objects->department_id;
        $created_by = $object->employee_create->info->fullname;
        $created_time = $object->created_at->format('d/m/Y');
        $provinces = Province::query()->where('status', 1)->get();
        return view('plan.market.department.show', compact(['objects', 'years', 'provinces', 'departments', 'department_id', 'created_by','created_time']));
    }

    public function delete($id)
    {
        $object = MarketDepartmentPlan::findOrFail($id);
        if (!$object->canEdit()) {
            $notificationMsg = array(
                "message" => "Không thể xóa yêu cầu lập kế hoạch!",
                "alert-type" => "warning"
            );
            return back()->with($notificationMsg);
        }
        FacadesDB::beginTransaction();
        try {
            $epl_plan = MarketEmployeePlan::where('market_department_plan_id', $object->id)
                ->get();
            foreach ($epl_plan as $e) {
                if ($e->employee_id) {
                    $empl = MarketEmployeePlan::find($e->id);
                    $empl->status = MarketEmployeePlan::TP_DA_DUYET;
                    $empl->market_department_plan_id = NULL;
                    $empl->save();
                } else {
                    MarketEmployeePlanMonth::where('market_employee_plan_id', $e->id)->delete();
                    MarketEmployeePlanProvince::where('market_employee_plan_id', $e->id)->delete();
                    MarketEmployeePlanCustomer::where('market_employee_plan_id', $e->id)->delete();
                    MarketEmployeePlan::where('id', $e->id)->delete();
                }
            }
            $object->delete();
            FacadesDB::commit();
            $message = array(
                "message" => "Xóa yêu cầu thành công!",
                "alert-type" => "success"
            );
            return redirect()->route('plan_market_department.index')->with($message);
        } catch (Exception $e) {
            Log::error($e->getMessage());
            FacadesDB::rollBack();
            return $this->responseErrors('Xóa yêu cầu kế hoạch thất bại');
        }
    }

    public function printList(Request $request)
    {
        $objects = MarketDepartmentPlan::searchByFilter($request)->get();
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['CHI_TIET'] = MarketDepartmentPlan::getListTableAttribute($objects);

        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_KE_HOACH_PTTT_CUA_PHONG_BAN)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request)
    {
        $objects = MarketDepartmentPlan::searchByFilter($request)->get();
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Danh sách kế hoạch phát triển thị trường theo phòng';
        $result['CHI_TIET'] = MarketDepartmentPlan::getListTableAttribute($objects);

        return (new MarketEmployeePlanExcel())
            ->forData($result)
            ->download('danh_sach_ke_hoach_phat_trien_thi_truong_cua_phong_ban.xlsx');

    }

    public function print($id, Request $request)
    {
        if ($request->print_type == 'total' || $request->print_type == 'detail') {
            $object = MarketDepartmentPlan::getDataForEdit($id);
        } else if ($request->print_type == 'province' || $request->print_type == 'month') {
            $info = auth()->user()->info;
            $result = MarketDepartmentPlan::getDataForEdit($id);
            $departments = Department::query()
                ->select('id as department_id', 'name')
                ->where('company_id', $info->company_id)->get();
            $result['departments'] = $result->markets;
            foreach ($result['departments'] as $department) {
                foreach ($department['months'] as $month) {
                    foreach ($month['provinces'] as $province) {
                        foreach ($province['customers'] as $customer) {
                            if ($customer->customer_id == null) {
                                $customer->customer_id = $customer->customer_name;
                            }
                        }
                    }
                }
            }
            $result['count_sales'] = (int) $result->number_employee_old;
            $result['department_name'] = $result->department->name;
            $result['department_id'] = $result->department_id;
            $result['year'] = $result->year;
            if ($request->print_type == 'province') {
                $object = (new MarketDepartmentPlan())->getDetailMarket($result);
            } else {
                $object = (new MarketDepartmentPlan())->getDetailMarketTabMonth($result);
            }

            $object->summary['year'] = $result->year;
            $object->summary['code'] = $result->code;
            $object->summary['created_at'] = $result->created_at;
        }
        $data = MarketDepartmentPlan::getPrintDataAttribute($object, $request);
        $template = ReportTemplate::where('id', ReportTemplate::CHI_TIET_KE_HOACH_PTTT_CUA_PHONG_BAN)->firstOrFail();
        $template = fillReport($template->template, $data);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

}
