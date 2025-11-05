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
use App\Model\Common\Province;
use App\Model\Common\ReportTemplate;
use Response;
use Validator;
use \stdClass;
use \Carbon\Carbon;
use DB;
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

class SaleDepartmentPlanController extends Controller
{
    use ResponseTrait;

    public function index(Request $request)
    {
        $_type = $request->type ?: 'index';
        $years = Company::getYears();
        $departments = Department::getForSelect();
        $company = Company::getAllForSelect();
        return view('plan.department.index', compact(['_type', 'years', 'company', 'departments']));
    }

    public function forApprover(Request $request)
    {
        $years = Company::getYears();
        $_type = 'for-approved';
        $departments = Department::getForSelect();
        $company = Company::getAllForSelect();
        return view('plan.department.approver_index', compact('_type', 'years', 'company', 'departments'));
    }

    public function searchData(Request $request)
    {
        $objects = SalesDepartmentPlan::searchByFilter($request);
        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="' . route('plan_sale_department.show', $object->id) . '"  target="_blank">' . $object->code . '</a>';
            })
            ->editColumn('year', function ($object) {
                return $object->year;
            })
            ->editColumn('department_id', function ($object) {
                if (!$object->department->name) return '';
                return "<div class='product-name text-info'>" . $object->department->name . "</div>";
            })
            ->editColumn('total_quantity', function ($object) {
                return formatCurrency($object->total_quantity);
            })
            ->editColumn('total_quantity_value', function ($object) {
                return formatCurrency($object->total_quantity_value);
            })
            ->editColumn('total_standard_sale', function ($object) {
                return formatCurrency($object->total_standard_sale);
            })
            ->editColumn('created_by', function ($object) {
                if (!$object->employee_id) {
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
                return getStatus($object->status, SalesDepartmentPlan::STATUSES);
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
            <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class = "fa fa-cog"></i>
            </button>
            <div class="dropdown-menu">';
                $result = $result. ' <a href="#" title="In" class="dropdown-item print-plan" data-id="'.$object->id.'"><i class="fa fa-angle-right"></i> In</a>';
                // $result = $result . ' <a href="#" title="Xuất Excel" class="dropdown-item"><i class="fa fa-angle-right"></i> Xuất Excel</a>';
                if ($object->canEdit()) {
                    $result = $result . ' <a href="' . route('plan_sale_department.edit', $object->id) . '"  class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                    $result = $result . ' <a href="' . route('plan_sale_department.delete', $object->id) . '" title="Xóa yêu cầu" class="dropdown-item delete"><i class="fa fa-angle-right"></i> Xóa</a>';
                    // if (!$object->sales_company_plan_id) {
                    //     $result = $result . ' <a href="' . route('plan_sale_department.delete', $object->id) . '" title="Xóa yêu cầu" class="dropdown-item delete"><i class="fa fa-angle-right"></i> Xóa</a>';
                    // }
                }
                if ($object->canApprove()) {
                    $result = $result . ' <a href="' . route('plan_sale_department.show', $object->id) . '"  class="dropdown-item" title="Duyệt"><i class="fa fa-angle-right"></i> Duyệt</a>';
                }
                if ($object->canCancelApprove()) {
                    $result = $result . ' <a href="' . route('plan_sale_department.show', $object->id) . '"  class="dropdown-item" title="Duyệt"><i class="fa fa-angle-right"></i> Hủy duyệt</a>';
                }
                $result = $result . '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'created_by', 'approved_by', 'status', 'action', 'department_id'])
            ->addIndexColumn()
            ->make(true);
    }

    public function cancelApprove($id)
    {
        FacadesDB::beginTransaction();
        try {
            $object = SalesDepartmentPlan::findOrFail($id);
            if (!$object->canCancelApprove()) {
                return $this->responseErrors('Không có quyền hủy duyệt');
            }
            $object->status = SalesDepartmentPlan::DANG_TAO;
            $object->save();

            $url = route('plan_sale_department.show', $object->id, false);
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
        $now_year = Carbon::now()->format('Y');
        $sales = SalesEmployeePlan::getDataForDepartment($info->department_id, $now_year);
        $years = Company::getNowYears();
        $months = Company::getNowMonths(Carbon::now()->format('Y'));
        $objects = [];
        $objects['sales'] = $sales;
        $objects['months'] = $months;
        $objects['count_sales'] = count($sales);
        $objects['department_name'] = $department_name;
        $objects['department_id'] = $info->department->id;
        $department_id = $info->department->id;
        $objects['year'] = $now_year;
        $provinces = Province::query()->where('status', 1)->get();
        return view('plan.department.create', compact(['objects', 'years', 'provinces', 'departments', 'department_id']));
    }

    public function getDataDepartment(Request $request) {
        $json = new stdClass();
        $json->success = true;
        $info = auth()->user()->info;
        $months = Company::getNowMonths($request->year);
        $department = Department::find($request->department_id);
        $sales = SalesEmployeePlan::getDataForDepartment($request->department_id, $request->year);
        $json->data = $sales;
        $json->months = $months;
        $json->department_name = $department->name;
        $json->count_departments = count($sales);
        return Response::json($json);
    }

    public function store(Request $request)
    {
        if ($request->status != SalesEmployeePlan::TP_DA_DUYET) {
            //  Lấy chỉ tiêu phòng ban
            $target_emp = [];
            if ($request->year) {
                // Get chỉ tiêu
                $target_emp = SalesDepartmentPlan::getDataTargetDepartmentEmployee($request->year, $request->department_id);
            }
            // Thông kê doanh số
            $sales_emp = SalesDepartmentPlan::getDataProvince($request);
            $target_emp_col = collect($target_emp);
            $rule = [
                'status' => 'required|numeric|in:3,4',
                'sales' => 'required|array|min:1',
                'sales.*.months' => 'required|array|min:1',
                'sales.*.months.*.provinces' => 'required|array|min:1',
                'sales.*.months.*.provinces.*.province_id' => [
                    'bail',
                    'required',
                    'exists:provinces,id',
                    // function ($attribute, $value, $fail) use ($sales_emp, $target_emp_col) {
                    //     // Get data province
                    //     $province_value_data = $sales_emp[$value] ?? [];
                    //     unset($sales_emp[$value]);
                    //     // Get target follow province
                    //     $provice_name_target = $target_emp_col->where('province_id', $value)->first();
                    //     if ($provice_name_target && $province_value_data) {
                    //         $target_product_customer_number = $provice_name_target['corporate_product_customer_number'] + $provice_name_target['external_product_customer_number'];
                    //         $target_service_customer_number = $provice_name_target['corporate_service_customer_number'] + $provice_name_target['external_service_customer_number'];
                    //         // DS tiêu chuẩn hàng hóa
                    //         $target_product_quantity_value = $provice_name_target['corporate_product_quantity_value'] + $provice_name_target['external_product_quantity_value'];
                    //         // DS tiêu chuẩn dịch vụ
                    //         $target_service_quantity_value = $provice_name_target['corporate_service_quantity_value'] + $provice_name_target['external_service_quantity_value'];
                    //         if ((count($province_value_data['totals']['product_customer_names']) < $target_product_customer_number) ||  (count($province_value_data['totals']['service_customer_names']) < $target_service_customer_number)) {
                    //             $fail('Kế hoạch tỉnh thành ' . $province_value_data['province_name']. ' chưa đạt chỉ tiêu giao cho sl khách hàng');
                    //         } else if (($province_value_data['totals']['standard_sale'] < $target_product_quantity_value) ||  ($province_value_data['totals']['service_standard_sale'] < $target_service_quantity_value)) {
                    //             $fail('Kế hoạch tỉnh thành '. $province_value_data['province_name']. ' chưa đạt chỉ tiêu giao cho ds tiêu chuẩn');
                    //         }
                    //     }
                    // }
                ],
                'sales.*.months.*.provinces.*.customers' => 'required|array|min:1',
                'sales.*.months.*.provinces.*.customers.*.settlement_standard_value' => function ($attribute, $value, $fail) use ($request) {
                    $order_quantity = Arr::get($request->all(), str_replace('settlement_standard_value', 'order_quantity', $attribute));
                    $standard_sale = Arr::get($request->all(), str_replace('settlement_standard_value', 'standard_sale', $attribute));
                    $service_quantity = Arr::get($request->all(), str_replace('settlement_standard_value', 'service_quantity', $attribute));
                    $service_standard_sale = Arr::get($request->all(), str_replace('settlement_standard_value', 'service_standard_sale', $attribute));
                    if (!$value) {
                        if ((empty($order_quantity) && empty($standard_sale)) &&  (empty($service_quantity) &&  empty($service_standard_sale))) {
                            $fail('Bắt buộc nhập doanh số TCQT hoặc HĐ hàng hóa hoặc HĐ dịch vụ');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'sales.*.months.*.provinces.*.customers.*.order_quantity' => function ($attribute, $value, $fail) use ($request) {
                    $settlement_standard_value = Arr::get($request->all(), str_replace('order_quantity', 'settlement_standard_value', $attribute));
                    $standard_sale = Arr::get($request->all(), str_replace('order_quantity', 'standard_sale', $attribute));
                    $service_quantity = Arr::get($request->all(), str_replace('order_quantity', 'service_quantity', $attribute));
                    $service_standard_sale = Arr::get($request->all(), str_replace('order_quantity', 'service_standard_sale', $attribute));
                    if (!$value) {
                        if ((empty($settlement_standard_value)) &&  (empty($service_quantity) &&  empty($service_standard_sale))) {
                            $fail('Bắt buộc nhập doanh số TCQT hoặc HĐ hàng hóa hoặc HĐ dịch vụ');
                        }
                        if ($standard_sale) {
                            $fail('Bắt buộc nhập');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'sales.*.months.*.provinces.*.customers.*.standard_sale' => function ($attribute, $value, $fail) use ($request) {
                    $order_quantity = Arr::get($request->all(), str_replace('standard_sale', 'order_quantity', $attribute));
                    $settlement_standard_value = Arr::get($request->all(), str_replace('standard_sale', 'settlement_standard_value', $attribute));
                    $service_quantity = Arr::get($request->all(), str_replace('standard_sale', 'service_quantity', $attribute));
                    $service_standard_sale = Arr::get($request->all(), str_replace('standard_sale', 'service_standard_sale', $attribute));
                    if (!$value) {
                        if ((empty($settlement_standard_value)) &&  (empty($service_quantity) &&  empty($service_standard_sale))) {
                            $fail('Bắt buộc nhập doanh số TCQT hoặc HĐ hàng hóa hoặc HĐ dịch vụ');
                        }
                        if ($order_quantity) {
                            $fail('Bắt buộc nhập');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'sales.*.months.*.provinces.*.customers.*.service_quantity' => function ($attribute, $value, $fail) use ($request) {
                    $order_quantity = Arr::get($request->all(), str_replace('service_quantity', 'order_quantity', $attribute));
                    $settlement_standard_value = Arr::get($request->all(), str_replace('service_quantity', 'settlement_standard_value', $attribute));
                    $standard_sale = Arr::get($request->all(), str_replace('service_quantity', 'standard_sale', $attribute));
                    $service_standard_sale = Arr::get($request->all(), str_replace('service_quantity', 'service_standard_sale', $attribute));
                    if (!$value) {
                        if ((empty($settlement_standard_value)) &&  (empty($order_quantity) &&  empty($standard_sale))) {
                            $fail('Bắt buộc nhập doanh số TCQT hoặc HĐ hàng hóa hoặc HĐ dịch vụ');
                        }
                        if ($service_standard_sale) {
                            $fail('Bắt buộc nhập');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'sales.*.months.*.provinces.*.customers.*.service_standard_sale' => function ($attribute, $value, $fail) use ($request) {
                    $order_quantity = Arr::get($request->all(), str_replace('service_standard_sale', 'order_quantity', $attribute));
                    $settlement_standard_value = Arr::get($request->all(), str_replace('service_standard_sale', 'settlement_standard_value', $attribute));
                    $standard_sale = Arr::get($request->all(), str_replace('service_standard_sale', 'standard_sale', $attribute));
                    $service_quantity = Arr::get($request->all(), str_replace('service_standard_sale', 'service_quantity', $attribute));
                    if (!$value) {
                        if ((empty($settlement_standard_value)) &&  (empty($order_quantity) &&  empty($standard_sale))) {
                            $fail('Bắt buộc nhập doanh số TCQT hoặc HĐ hàng hóa hoặc HĐ dịch vụ');
                        }
                        if ($service_quantity) {
                            $fail('Bắt buộc nhập');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'sales.*.months.*.provinces.*.customers.*.customer_id' => 'required'
            ];

            $validate = FacadesValidator::make(
                $request->all(),
                $rule,
            );

            if ($validate->fails()) {
                return $this->responseErrors('Chỉnh sửa yêu cầu lập kế hoạch thất bại!', $validate->errors());
            }
        }
        // check lập kế hoạch
        $plan = SalesDepartmentPlan::where('year', $request->year)
            ->where('department_id', $request->department_id)
            ->first();
        if ($plan) {
            return $this->responseErrors('Kế hoạch bán hàng phòng ban' . $request->year . ' đã được lập bởi bạn!');
        }
        FacadesDB::beginTransaction();
        $message = "Yêu cầu lưu thành công! Yêu cầu cần được gửi để được xử lý";
        try {
            $input = $request->all();
            $object = new SalesDepartmentPlan();
            $object->code = randomString(16);
            $object->year = $request->year;
            $object->status = ($request->status == SalesEmployeePlan::TP_DA_DUYET) ? SalesDepartmentPlan::DANG_TAO : SalesDepartmentPlan::CHO_DUYET;
            $object->settlement_standard_value = $request->settlement_standard_value;
            $object->order_quantity = $request->order_quantity;
            $object->order_quantity_value = $request->order_quantity_value;
            $object->standard_sale = $request->standard_sale;
            $object->service_quantity = $request->service_quantity;
            $object->service_quantity_value = $request->service_quantity_value;
            $object->service_standard_sale = $request->service_standard_sale;
            $object->number_customer_old = $request->number_customer_old;
            $object->number_customer_new = $request->number_customer_new;
            $object->number_province = $request->number_province;
            $object->number_customer_common = $request->number_customer_common;
            $object->department_id = $request->department_id;
            $object->total_quantity = $request->total_quantity;
            $object->total_quantity_value = $request->total_contract_value;
            $object->total_standard_sale = $request->total_standard_value;
            $object->employee_id = auth()->user()->id;
            $object->save();
            $object->generateCode();
            $res = $object->syncSales($input['sales'], $request->year, $request->status, $request->department_id);
            if ($object->status == SalesDepartmentPlan::CHO_DUYET) {
                foreach (Employee::withPermission('Duyệt kế hoạch bán hàng phòng', $object->company_id) as $user) {
                    $content = "Bạn có một Kế hoạch bán hàng phòng cần duyệt từ:" . auth()->user()->fullname;
                    $url = route("plan_sale_department.show", $object->id, false);
                    $message = "Kế hoạch bán hàng phòng của bạn đã được gửi đến BGĐ!";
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

    public function marketTab(Request $request)
    {
        $json = (new SalesDepartmentPlan())->getDetailMarketTabProvince($request);
        return FacadesResponse::json($json);
    }

    public function edit(Request $request, $id)
    {
        $object = SalesDepartmentPlan::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $info = auth()->user()->info;
        if ($object->status == SalesDepartmentPlan::DANG_TAO) {
            // Cập nhật lại thêm kế hoạch
            $empls = SalesEmployeePlan::where('status', SalesEmployeePlan::TP_DA_DUYET)
                ->where('department_id', $info->department_id)
                ->where('year', $object->year)
                ->whereNull('sale_department_plan_id')
                ->get();
            FacadesDB::beginTransaction();
            try {
                foreach ($empls as $e) {
                    $o = SalesEmployeePlan::find($e->id);
                    $o->sale_department_plan_id = $object->id;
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
        $objects = SalesDepartmentPlan::getDataForEdit($id);
        $now_year = $object->year;
        $years = Company::getNowYears($now_year);
        $months = Company::getNowMonths($years);
        $objects['departments'] = $objects->sales;
        $objects['months'] = $months;
        $objects['count_sales'] = (int) $objects->number_employee_old;
        $objects['department_name'] = $objects->department->name;
        $objects['department_id'] = $objects->department_id;
        $department_id = $objects->department_id;
        $objects['year'] = $now_year;
        $provinces = Province::query()->where('status', 1)->get();
        return view('plan.department.edit', compact(['objects', 'years', 'provinces', 'departments', 'department_id']));
    }

    public function update(Request $request, $id)
    {
        $object = SalesDepartmentPlan::findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Bạn không có quyền');
        }
        if ($request->status != SalesEmployeePlan::TP_DA_DUYET) {
            //  Lấy chỉ tiêu phòng ban
            $target_emp = [];
            if ($request->year) {
                // Get chỉ tiêu
                $target_emp = SalesDepartmentPlan::getDataTargetDepartmentEmployee($request->year, $request->department_id);
            }
            // Thông kê doanh số
            $sales_emp = SalesDepartmentPlan::getDataProvince($request);
            $target_emp_col = collect($target_emp);
            $rule = [
                'status' => 'required|numeric|in:3,4',
                'sales' => 'required|array|min:1',
                'sales.*.months' => 'required|array|min:1',
                'sales.*.months.*.provinces' => 'required|array|min:1',
                'sales.*.months.*.provinces.*.province_id' => [
                    'bail',
                    'required',
                    'exists:provinces,id',
                    // function ($attribute, $value, $fail) use ($sales_emp, $target_emp_col) {
                    //     // Get data province
                    //     $province_value_data = $sales_emp[$value] ?? [];
                    //     unset($sales_emp[$value]);
                    //     // Get target follow province
                    //     $provice_name_target = $target_emp_col->where('province_id', $value)->first();
                    //     if ($provice_name_target && $province_value_data) {
                    //         $target_product_customer_number = $provice_name_target['corporate_product_customer_number'] + $provice_name_target['external_product_customer_number'];
                    //         $target_service_customer_number = $provice_name_target['corporate_service_customer_number'] + $provice_name_target['external_service_customer_number'];
                    //         // DS tiêu chuẩn hàng hóa
                    //         $target_product_quantity_value = $provice_name_target['corporate_product_quantity_value'] + $provice_name_target['external_product_quantity_value'];
                    //         // DS tiêu chuẩn dịch vụ
                    //         $target_service_quantity_value = $provice_name_target['corporate_service_quantity_value'] + $provice_name_target['external_service_quantity_value'];
                    //         if ((count($province_value_data['totals']['product_customer_names']) < $target_product_customer_number) ||  (count($province_value_data['totals']['service_customer_names']) < $target_service_customer_number)) {
                    //             $fail('Kế hoạch tỉnh thành ' . $province_value_data['province_name']. ' chưa đạt chỉ tiêu giao cho sl khách hàng');
                    //         } else if (($province_value_data['totals']['standard_sale'] < $target_product_quantity_value) ||  ($province_value_data['totals']['service_standard_sale'] < $target_service_quantity_value)) {
                    //             $fail('Kế hoạch tỉnh thành '. $province_value_data['province_name']. ' chưa đạt chỉ tiêu giao cho ds tiêu chuẩn');
                    //         }
                    //     }
                    // }
                ],
                'sales.*.months.*.provinces.*.customers' => 'required|array|min:1',
                'sales.*.months.*.provinces.*.customers.*.settlement_standard_value' => function ($attribute, $value, $fail) use ($request) {
                    $order_quantity = Arr::get($request->all(), str_replace('settlement_standard_value', 'order_quantity', $attribute));
                    $standard_sale = Arr::get($request->all(), str_replace('settlement_standard_value', 'standard_sale', $attribute));
                    $service_quantity = Arr::get($request->all(), str_replace('settlement_standard_value', 'service_quantity', $attribute));
                    $service_standard_sale = Arr::get($request->all(), str_replace('settlement_standard_value', 'service_standard_sale', $attribute));
                    if (!$value) {
                        if ((empty($order_quantity) && empty($standard_sale)) &&  (empty($service_quantity) &&  empty($service_standard_sale))) {
                            $fail('Bắt buộc nhập doanh số TCQT hoặc HĐ hàng hóa hoặc HĐ dịch vụ');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'sales.*.months.*.provinces.*.customers.*.order_quantity' => function ($attribute, $value, $fail) use ($request) {
                    $settlement_standard_value = Arr::get($request->all(), str_replace('order_quantity', 'settlement_standard_value', $attribute));
                    $standard_sale = Arr::get($request->all(), str_replace('order_quantity', 'standard_sale', $attribute));
                    $service_quantity = Arr::get($request->all(), str_replace('order_quantity', 'service_quantity', $attribute));
                    $service_standard_sale = Arr::get($request->all(), str_replace('order_quantity', 'service_standard_sale', $attribute));
                    if (!$value) {
                        if ((empty($settlement_standard_value)) &&  (empty($service_quantity) &&  empty($service_standard_sale))) {
                            $fail('Bắt buộc nhập doanh số TCQT hoặc HĐ hàng hóa hoặc HĐ dịch vụ');
                        }
                        if ($standard_sale) {
                            $fail('Bắt buộc nhập');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'sales.*.months.*.provinces.*.customers.*.standard_sale' => function ($attribute, $value, $fail) use ($request) {
                    $order_quantity = Arr::get($request->all(), str_replace('standard_sale', 'order_quantity', $attribute));
                    $settlement_standard_value = Arr::get($request->all(), str_replace('standard_sale', 'settlement_standard_value', $attribute));
                    $service_quantity = Arr::get($request->all(), str_replace('standard_sale', 'service_quantity', $attribute));
                    $service_standard_sale = Arr::get($request->all(), str_replace('standard_sale', 'service_standard_sale', $attribute));
                    if (!$value) {
                        if ((empty($settlement_standard_value)) &&  (empty($service_quantity) &&  empty($service_standard_sale))) {
                            $fail('Bắt buộc nhập doanh số TCQT hoặc HĐ hàng hóa hoặc HĐ dịch vụ');
                        }
                        if ($order_quantity) {
                            $fail('Bắt buộc nhập');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'sales.*.months.*.provinces.*.customers.*.service_quantity' => function ($attribute, $value, $fail) use ($request) {
                    $order_quantity = Arr::get($request->all(), str_replace('service_quantity', 'order_quantity', $attribute));
                    $settlement_standard_value = Arr::get($request->all(), str_replace('service_quantity', 'settlement_standard_value', $attribute));
                    $standard_sale = Arr::get($request->all(), str_replace('service_quantity', 'standard_sale', $attribute));
                    $service_standard_sale = Arr::get($request->all(), str_replace('service_quantity', 'service_standard_sale', $attribute));
                    if (!$value) {
                        if ((empty($settlement_standard_value)) &&  (empty($order_quantity) &&  empty($standard_sale))) {
                            $fail('Bắt buộc nhập doanh số TCQT hoặc HĐ hàng hóa hoặc HĐ dịch vụ');
                        }
                        if ($service_standard_sale) {
                            $fail('Bắt buộc nhập');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'sales.*.months.*.provinces.*.customers.*.service_standard_sale' => function ($attribute, $value, $fail) use ($request) {
                    $order_quantity = Arr::get($request->all(), str_replace('service_standard_sale', 'order_quantity', $attribute));
                    $settlement_standard_value = Arr::get($request->all(), str_replace('service_standard_sale', 'settlement_standard_value', $attribute));
                    $standard_sale = Arr::get($request->all(), str_replace('service_standard_sale', 'standard_sale', $attribute));
                    $service_quantity = Arr::get($request->all(), str_replace('service_standard_sale', 'service_quantity', $attribute));
                    if (!$value) {
                        if ((empty($settlement_standard_value)) &&  (empty($order_quantity) &&  empty($standard_sale))) {
                            $fail('Bắt buộc nhập doanh số TCQT hoặc HĐ hàng hóa hoặc HĐ dịch vụ');
                        }
                        if ($service_quantity) {
                            $fail('Bắt buộc nhập');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'sales.*.months.*.provinces.*.customers.*.customer_id' => 'required'
            ];

            $validate = FacadesValidator::make(
                $request->all(),
                $rule,
            );

            if ($validate->fails()) {
                return $this->responseErrors('Chỉnh sửa yêu cầu lập kế hoạch thất bại!', $validate->errors());
            }
        }

        FacadesDB::beginTransaction();
        $message = "Cập nhật lập kế hoạch năm thành công!";
        try {
            $input = $request->all();
            $object->year = $request->year;
            $object->status = ($request->status == SalesEmployeePlan::TP_DA_DUYET) ? SalesDepartmentPlan::DANG_TAO : SalesDepartmentPlan::CHO_DUYET;
            $object->settlement_standard_value = $request->settlement_standard_value;
            $object->order_quantity = $request->order_quantity;
            $object->order_quantity_value = $request->order_quantity_value;
            $object->standard_sale = $request->standard_sale;
            $object->service_quantity = $request->service_quantity;
            $object->service_quantity_value = $request->service_quantity_value;
            $object->service_standard_sale = $request->service_standard_sale;
            $object->number_customer_old = $request->number_customer_old;
            $object->number_customer_new = $request->number_customer_new;
            $object->number_province = $request->number_province;
            $object->number_customer_common = $request->number_customer_common;
            $object->total_quantity = $request->total_quantity;
            $object->total_quantity_value = $request->total_contract_value;
            $object->total_standard_sale = $request->total_standard_value;
            $object->department_id = $request->department_id;
            $object->employee_id = auth()->user()->id;
            $object->save();
            $object->generateCode();
            $res = $object->syncSales($input['sales'], $request->year, $request->status, $request->department_id);
            if ($object->status == SalesDepartmentPlan::CHO_DUYET) {
                foreach (Employee::withPermission('Duyệt kế hoạch bán hàng phòng', $object->company_id) as $user) {
                    $content = "Bạn có một yêu cầu duyệt kế hoạch bán hàng theo phòng" . auth()->user()->fullname;
                    $url = route("plan_sale_department.show", $object->id, false);
                    $message = "Yêu cầu lập kế hoạch cho phòng ban đã được gửi đến BGĐ!";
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
        $object = SalesDepartmentPlan::findOrFail($id);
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
            if ($request->status == SalesDepartmentPlan::DA_DUYET) {
                $object->approved_time = Carbon::now();
                $epl_plan = SalesEmployeePlan::where('sale_department_plan_id', $object->id)->get();
                foreach ($epl_plan as $e) {
                    $empl = SalesEmployeePlan::find($e->id);
                    $empl->status = SalesEmployeePlan::DA_DUYET;
                    $empl->approver_comment = $request->approver_comment;
                    $empl->approved_by = auth()->user()->id;
                    $empl->approved_time = Carbon::now();
                    $empl->save();
                }
            }
            $object->save();

            $url = route("plan_sale_employee.show", $object->id, false);

            if ($object->status == SalesEmployeePlan::DANG_TAO) {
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
        $object = SalesDepartmentPlan::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $objects = SalesDepartmentPlan::getDataForEdit($id);
        $info = auth()->user()->info;
        if ($object->status == SalesDepartmentPlan::DANG_TAO) {
            // Cập nhật lại thêm kế hoạch
            $empls = SalesEmployeePlan::where('status', SalesEmployeePlan::TP_DA_DUYET)
                ->where('department_id', $info->department_id)
                ->where('year', $object->year)
                ->whereNull('sale_department_plan_id')
                ->get();
            FacadesDB::beginTransaction();
            try {
                foreach ($empls as $e) {
                    $o = SalesEmployeePlan::find($e->id);
                    $o->sale_department_plan_id = $object->id;
                    $o->save();
                }
                FacadesDB::commit();
            } catch (Exception $e) {
                FacadesDB::rollBack();
                Log::error($e);
                return view('not_found');
            }
        }
        $departments = Department::query()
            ->select('id as department_id', 'name')
            ->where('company_id', $info->company_id)->get();
        $now_year = $object->year;
        $years = Company::getNowYears($now_year);
        $objects['departments'] = $objects->sales;
        $objects['count_sales'] = (int) $objects->number_employee_old;
        $objects['department_name'] = $objects->department->name;
        $objects['department_id'] = $objects->department_id;
        $created_by = $object->employee_create->info->fullname;
        $created_time = $object->created_at->format('d/m/Y');
        $department_id = $objects->department_id;
        $objects['year'] = $now_year;
        $provinces = Province::query()->where('status', 1)->get();
        return view('plan.department.show', compact(['objects', 'years', 'provinces', 'departments', 'department_id', 'created_by', 'created_time']));
    }

    public function delete($id)
    {
        $object = SalesDepartmentPlan::findOrFail($id);
        if (!$object->canEdit()) {
            $notificationMsg = array(
                "message" => "Không thể xóa yêu cầu lập kế hoạch!",
                "alert-type" => "warning"
            );
            return back()->with($notificationMsg);
        }
        FacadesDB::beginTransaction();
        try {
            $epl_plan = SalesEmployeePlan::where('sale_department_plan_id', $object->id)
                ->get();
            foreach ($epl_plan as $e) {
                if ($e->employee_id) {
                    $empl = SalesEmployeePlan::find($e->id);
                    $empl->status = SalesEmployeePlan::TP_DA_DUYET;
                    $empl->sale_department_plan_id = NULL;
                    $empl->save();
                } else {
                    SalesEmployeePlanMonth::where('sale_employee_plan_id', $e->id)->delete();
                    SalesEmployeePlanProvince::where('sale_employee_plan_id', $e->id)->delete();
                    SalesEmployeePlanCustomer::where('sale_employee_plan_id', $e->id)->delete();
                    SalesEmployeePlan::where('id', $e->id)->delete();
                }
            }
            $object->delete();
            FacadesDB::commit();
            $message = array(
                "message" => "Xóa yêu cầu thành công!",
                "alert-type" => "success"
            );
            return redirect()->route('plan_sale_department.index')->with($message);
        } catch (Exception $e) {
            Log::error($e->getMessage());
            FacadesDB::rollBack();
            return $this->responseErrors('Xóa yêu cầu kế hoạch thất bại');
        }
    }

    public function marketTabMonth(Request $request)
    {
        $json = (new SalesDepartmentPlan())->getDetailMarketTabMonth($request);
        return FacadesResponse::json($json);
    }

    public function printList(Request $request)
    {
        $objects = SalesDepartmentPlan::searchByFilter($request)->get();
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['CHI_TIET'] = SalesDepartmentPlan::getListTableAttribute($objects);

        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_KE_HOACH_BAN_HANG_CUA_PHONG_BAN)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request)
    {
        $objects = SalesDepartmentPlan::searchByFilter($request)->get();
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Danh sách kế hoạch bán hàng của phòng ban';
        $result['CHI_TIET'] = SalesDepartmentPlan::getListTableAttribute($objects);

        return (new MarketEmployeePlanExcel())
            ->forData($result)
            ->download('danh_sach_ke_hoach_ban_hang_cua_phong_ban.xlsx');
    }

    public function print($id, Request $request)
    {
        if ($request->print_type == 'total' || $request->print_type == 'detail') {
            $object = SalesDepartmentPlan::getDataForEdit($id);
            $object['count_sales'] = (int) $object->number_employee_old;
            $object['department_name'] = $object->department->name;
            $object['department_id'] = $object->department_id;
        } else if ($request->print_type == 'province' || $request->print_type == 'month') {
            $result = SalesDepartmentPlan::getDataForEdit($id);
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
            $result['departments'] = $result->sales;
            $result['count_sales'] = (int) $result->number_employee_old;
            $result['department_name'] = $result->department->name;
            foreach ($result->sales as $sale) {
                foreach ($sale->months as $month) {
                    foreach ($month->provinces as $province) {
                        foreach ($province->customers as $customer) {
                            if ($customer->customer_id == null) {
                                $customer->customer_id = $customer->customer_name;
                            }
                        }
                    }
                }
            }
            if ($request->print_type == 'province') {
                $object = (new SalesDepartmentPlan())->getDetailMarketTabProvince($result);
            } else {
                $object = (new SalesDepartmentPlan())->getDetailMarketTabMonth($result);
            }
            $object->summary['year'] = $result->year;
            $object->summary['code'] = $result->code;
            $object->summary['department_name'] = $result->department_name;
            $object->summary['created_at'] = $result->created_at;
        }
        $data = SalesDepartmentPlan::getPrintDataAttribute($object, $request);
        $template = ReportTemplate::where('id', ReportTemplate::CHI_TIET_KE_HOACH_BAN_HANG_CUA_PHONG_BAN)->firstOrFail();
        $template = fillReport($template->template, $data);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }
}
