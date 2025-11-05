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
use App\Model\Common\Province;
use App\Model\Common\ReportTemplate;
use Response;
use Validator;
use \stdClass;
use \Carbon\Carbon;
use App\Model\Plan\SalesCompanyPlan;
use App\Model\Plan\SalesDepartmentPlan;
use App\Model\Plan\SalesEmployeePlan;
use App\Model\Plan\SalesEmployeePlanCustomer;
use App\Model\Plan\SalesEmployeePlanMonth;
use App\Model\Plan\SalesEmployeePlanProvince;
use Exception;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\Support\Facades\Response as FacadesResponse;
use Illuminate\Support\Facades\Validator as FacadesValidator;
use Yajra\DataTables\DataTables;
use DB;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;

class SaleCompanyPlanController extends Controller
{
    use ResponseTrait;

    public function index(Request $request) {
        $_type = $request->type ?: 'index';
        $years = Company::getYears();
        return view('plan.company.index', compact(['_type', 'years']));
    }

    public function forApprover(Request $request) {
        $years = Company::getYears();
        $_type = 'for-approved';
        return view('plan.company.approver_index', compact('_type', 'years'));
    }

    public function searchData(Request $request) {
        $objects = SalesCompanyPlan::searchByFilter($request);
        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="' . route('plan_sale_company.show', $object->id) . '"  target="_blank">' . $object->code . '</a>';
            })
            ->editColumn('year', function ($object) {
                return $object->year;
            })
            ->editColumn('company_id', function ($object) {
                if (!$object->company->name) return '';
                return  $object->company->name;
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
                return "<div class='product-name text-info'>" . $object->employee_create->info->fullname . "</div>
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
                // $result = $result. ' <a href="#" title="Xuất Excel" class="dropdown-item"><i class="fa fa-angle-right"></i> Xuất Excel</a>';
                if ($object->canEdit()) {
                    $result = $result . ' <a href="' . route('plan_sale_company.edit', $object->id) . '"  class="dropdown-item" title="Sửa yêu cầu"><i class="fa fa-angle-right"></i> Sửa</a>';
                    $result = $result . ' <a href="' . route('plan_sale_company.delete', $object->id) . '" title="Xóa yêu cầu" class="dropdown-item delete"><i class="fa fa-angle-right"></i> Xóa</a>';
                }
                if ($object->canApprove()) {
                    $result = $result . ' <a href="' . route('plan_sale_company.show', $object->id) . '"  class="dropdown-item" title="Duyệt"><i class="fa fa-angle-right"></i> Duyệt</a>';
                }
                if ($object->canCancelApprove()) {
                    $result = $result . ' <a href="' . route('plan_sale_company.show', $object->id) . '"  class="dropdown-item" title="Hủy duyệt"><i class="fa fa-angle-right"></i> Hủy duyệt</a>';
                }
                $result = $result . '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'created_by', 'approved_by', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create(Request $request) {
        ini_set('max_execution_time', 300);
        ini_set('memory_limit', '512M');
        if (!auth()->user()->can('Lập kế hoạch bán hàng công ty')) {
            return view('not_found');
        }
        $info = auth()->user()->info;
        $now_year = Carbon::now()->format('Y');
        $departments = Department::query()
            ->select('departments.id as department_id', 'departments.name')
            ->join('sales_department_plans', 'sales_department_plans.department_id', '=', 'departments.id')
            ->where('sales_department_plans.status', SalesDepartmentPlan::DA_DUYET)
            ->where('sales_department_plans.company_id', $info->company_id)
            ->groupBy('departments.id')
            ->where('year', $now_year)
            ->get();
        $department_id = [];
        foreach ($departments as $d) {
            $department_id[] = $d['department_id'];
        }
        $sales = SalesDepartmentPlan::getDataForDepartment($department_id, $info->company_id, $now_year);
        $years = Company::getNowYears();
        $objects = [];
        $objects['number_province'] = $sales->total_number_province;
        $objects['sum_total_number_customer'] = $sales->sum_total_number_customer;
        $objects['sum_total_number_customer_common'] = $sales->sum_total_number_customer_common;
        $objects['sum_total_number_customer_new'] = $sales->sum_total_number_customer_new;
        $sales = $sales->map(function ($item) {
            unset($item->total_number_province);
            unset($item->sum_total_number_customer_common);
            unset($item->sum_total_number_customer_new);
            unset($item->sum_total_number_customer);
            return $item;
        });
        $objects['departments'] = $sales;
        $objects['count_departments'] = count($sales);
        $objects['department_id'] = $department_id;
        $objects['year'] = $now_year;
        $provinces = Province::query()->where('status', 1)->get();
        return view('plan.company.create', compact(['objects', 'years', 'provinces', 'departments']));
    }

    public function getPlanDetail(Request $request) {
        $json = new stdClass();
        $json->success = true;
        $info = auth()->user()->info;
        $sale_employee_plan_customer_id = $request->all();
        $sales = SalesDepartmentPlan::getPlanDetail($sale_employee_plan_customer_id);
        $summarys = $sales->toArray() ? collect($sales->toArray()) : collect([]);
        $json->b_order_quantity = $summarys->sum('b_order_quantity');
        $json->b_order_quantity_value = $summarys->sum('b_order_quantity_value');
        $json->b_standard_sale = $summarys->sum('b_standard_sale');
        $json->b_service_quantity = $summarys->sum('b_service_quantity');
        $json->b_service_quantity_value = $summarys->sum('b_service_quantity_value');
        $json->b_service_standard_sale = $summarys->sum('b_service_standard_sale');
        $json->b_total_quantity = $summarys->sum('b_total_quantity');
        $json->b_total_quantity_value = $summarys->sum('b_total_quantity_value');
        $json->b_total_standard_sale = $summarys->sum('b_total_standard_sale');
        $json->b_settlement_standard_value = $summarys->sum('b_settlement_standard_value');
        $json->order_quantity = $summarys->sum('order_quantity');
        $json->order_quantity_value = $summarys->sum('order_quantity_value');
        $json->standard_sale = $summarys->sum('standard_sale');
        $json->service_quantity = $summarys->sum('service_quantity');
        $json->service_quantity_value = $summarys->sum('service_quantity_value');
        $json->service_standard_sale = $summarys->sum('service_standard_sale');
        $json->total_quantity = $summarys->sum('total_quantity');
        $json->total_quantity_value = $summarys->sum('total_quantity_value');
        $json->total_standard_sale = $summarys->sum('total_standard_sale');
        $json->settlement_standard_value = $summarys->sum('settlement_standard_value');

        if ($summarys[0]['customer_code'] ?? '') {
            $json->customer_name = $summarys ? $summarys[0]['customer_name'] . ' - ' . $summarys[0]['customer_code'] : '';
        } else {
            $json->customer_name = $summarys ? $summarys[0]['customer_name'] : '';
        }
        $json->department_name = $summarys ? $summarys[0]['department_name'] : '';
        $json->employees = $sales;
        $json->sale_employee_plan_customer_id = $sale_employee_plan_customer_id;
        return Response::json($json);
    }

    public function storePlanDetail(Request $request) {
        $rule = [
            'employees' => 'required|array|min:1',
            'employees.*.settlement_standard_value' => function ($attribute, $value, $fail) use ($request) {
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
            'employees.*.order_quantity' => function ($attribute, $value, $fail) use ($request) {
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
            'employees.*.standard_sale'  => function ($attribute, $value, $fail) use ($request) {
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
            'employees.*.service_quantity' => function ($attribute, $value, $fail) use ($request) {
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
            'employees.*.service_standard_sale' => function ($attribute, $value, $fail) use ($request) {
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
        ];

        $validate = FacadesValidator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Lưu cập nhật kế hoạch thất bại!', $validate->errors());
        }

        FacadesDB::beginTransaction();
        $message = "Cập nhật lập kế hoạch bán hàng thành công!";
        try {
            $input = $request->all();
            $employees = $request->employees;
            $province = [];
            $moth = [];
            $employeePlan = [];
            foreach ($employees as $e) {
                $o = SalesEmployeePlanCustomer::find($e['sale_employee_plan_customer_id']);
                $province[] = $o->sale_employee_plan_province_id;
                $moth[] = $o->sale_employee_plan_month_id;
                $employeePlan[] = $o->sale_employee_plan_id;
                $o->settlement_standard_value = $e['settlement_standard_value'];
                $o->order_quantity = $e['order_quantity'];
                $o->standard_sale = $e['standard_sale'];
                $o->service_quantity = $e['service_quantity'];
                $o->service_standard_sale = $e['service_standard_sale'];
                $o->total_quantity = $e['order_quantity'] + $e['service_quantity'];
                $o->total_standard_sale = $e['standard_sale'] + $e['service_standard_sale'];
                $o->b_settlement_standard_value = $e['b_settlement_standard_value'];
                $o->b_order_quantity = $e['b_order_quantity'];
                $o->b_standard_sale = $e['b_standard_sale'];
                $o->b_service_quantity = $e['b_service_quantity'];
                $o->b_service_standard_sale = $e['b_service_standard_sale'];
                $o->b_total_quantity = $e['b_order_quantity'] + $e['b_service_quantity'];
                $o->b_total_standard_sale = $e['b_standard_sale'] + $e['b_service_standard_sale'];
                $o->save();
            }
            foreach (array_unique($province) as $p) {
                $cus = SalesEmployeePlanCustomer::select(DB::raw('SUM(order_quantity) as order_quantity'), DB::raw('SUM(order_quantity_value) as order_quantity_value'), DB::raw('SUM(standard_sale) as standard_sale'), DB::raw('SUM(settlement_standard_value) as settlement_standard_value'), DB::raw('SUM(service_quantity) as service_quantity'), DB::raw('SUM(service_standard_sale) as service_standard_sale'), DB::raw('SUM(service_quantity_value) as service_quantity_value'), DB::raw('SUM(total_quantity) as total_quantity'),  DB::raw('SUM(total_quantity_value) as total_quantity_value'), DB::raw('SUM(total_standard_sale) as total_standard_sale'))
                    ->where('sale_employee_plan_province_id', $p)
                    ->groupBy('sale_employee_plan_province_id')
                    ->first();
                $pr = SalesEmployeePlanProvince::find($p);
                $pr->order_quantity = $cus->order_quantity;
                $pr->standard_sale = $cus->standard_sale;
                $pr->service_quantity = $cus->service_quantity;
                $pr->service_standard_sale = $cus->service_standard_sale;
                $pr->total_quantity = $cus->total_quantity;
                $pr->total_standard_sale = $cus->total_standard_sale;
                $pr->settlement_standard_value = $cus->settlement_standard_value;
                $pr->save();
            }

            foreach (array_unique($moth) as $m) {
                $cus = SalesEmployeePlanCustomer::select(DB::raw('SUM(order_quantity) as order_quantity'), DB::raw('SUM(order_quantity_value) as order_quantity_value'), DB::raw('SUM(standard_sale) as standard_sale'), DB::raw('SUM(settlement_standard_value) as settlement_standard_value'), DB::raw('SUM(service_quantity) as service_quantity'), DB::raw('SUM(service_standard_sale) as service_standard_sale'), DB::raw('SUM(service_quantity_value) as service_quantity_value'), DB::raw('SUM(total_quantity) as total_quantity'),  DB::raw('SUM(total_quantity_value) as total_quantity_value'), DB::raw('SUM(total_standard_sale) as total_standard_sale'))
                    ->where('sale_employee_plan_month_id', $m)
                    ->groupBy('sale_employee_plan_month_id')
                    ->first();
                $mo = SalesEmployeePlanMonth::find($m);
                $mo->order_quantity = $cus->order_quantity;
                $mo->standard_sale = $cus->standard_sale;
                $mo->service_quantity = $cus->service_quantity;
                $mo->service_standard_sale = $cus->service_standard_sale;
                $mo->total_quantity = $cus->total_quantity;
                $mo->total_standard_sale = $cus->total_standard_sale;
                $mo->settlement_standard_value = $cus->settlement_standard_value;
                $mo->save();
            }
            foreach (array_unique($employeePlan) as $e) {
                $cus = SalesEmployeePlanCustomer::select(DB::raw('SUM(order_quantity) as order_quantity'), DB::raw('SUM(order_quantity_value) as order_quantity_value'), DB::raw('SUM(standard_sale) as standard_sale'), DB::raw('SUM(settlement_standard_value) as settlement_standard_value'), DB::raw('SUM(service_quantity) as service_quantity'), DB::raw('SUM(service_standard_sale) as service_standard_sale'), DB::raw('SUM(service_quantity_value) as service_quantity_value'), DB::raw('SUM(total_quantity) as total_quantity'),  DB::raw('SUM(total_quantity_value) as total_quantity_value'), DB::raw('SUM(total_standard_sale) as total_standard_sale'))
                    ->where('sale_employee_plan_id', $e)
                    ->groupBy('sale_employee_plan_id')
                    ->first();
                $ep = SalesEmployeePlan::find($e);
                $ep->order_quantity = $cus->order_quantity;
                $ep->standard_sale = $cus->standard_sale;
                $ep->service_quantity = $cus->service_quantity;
                $ep->service_standard_sale = $cus->service_standard_sale;
                $ep->total_quantity = $cus->total_quantity;
                $ep->total_standard_sale = $cus->total_standard_sale;
                $ep->settlement_standard_value = $cus->settlement_standard_value;
                $ep->save();
                if ($ep->sale_department_plan_id) {
                    $deprt = SalesEmployeePlan::where('sale_department_plan_id', $ep->sale_department_plan_id)
                        ->select(DB::raw('SUM(order_quantity) as order_quantity'), DB::raw('SUM(order_quantity_value) as order_quantity_value'), DB::raw('SUM(standard_sale) as standard_sale'), DB::raw('SUM(settlement_standard_value) as settlement_standard_value'), DB::raw('SUM(service_quantity) as service_quantity'), DB::raw('SUM(service_standard_sale) as service_standard_sale'), DB::raw('SUM(service_quantity_value) as service_quantity_value'), DB::raw('SUM(total_quantity) as total_quantity'),  DB::raw('SUM(total_quantity_value) as total_quantity_value'), DB::raw('SUM(total_standard_sale) as total_standard_sale'))
                        ->groupBy('sale_department_plan_id')
                        ->first();
                    $dp = SalesDepartmentPlan::find($ep->sale_department_plan_id);
                    $dp->order_quantity = $deprt->order_quantity;
                    $dp->standard_sale = $deprt->standard_sale;
                    $dp->service_quantity = $deprt->service_quantity;
                    $dp->service_standard_sale = $deprt->service_standard_sale;
                    $dp->total_quantity = $deprt->total_quantity;
                    $dp->total_standard_sale = $deprt->total_standard_sale;
                    $dp->settlement_standard_value = $deprt->settlement_standard_value;
                    $dp->save();
                    if ($dp->sales_company_plan_id) {
                        $comp = SalesDepartmentPlan::where('sales_company_plan_id', $dp->sales_company_plan_id)
                            ->select(DB::raw('SUM(order_quantity) as order_quantity'), DB::raw('SUM(order_quantity_value) as order_quantity_value'), DB::raw('SUM(standard_sale) as standard_sale'), DB::raw('SUM(settlement_standard_value) as settlement_standard_value'), DB::raw('SUM(service_quantity) as service_quantity'), DB::raw('SUM(service_standard_sale) as service_standard_sale'), DB::raw('SUM(service_quantity_value) as service_quantity_value'), DB::raw('SUM(total_quantity) as total_quantity'),  DB::raw('SUM(total_quantity_value) as total_quantity_value'), DB::raw('SUM(total_standard_sale) as total_standard_sale'))
                            ->groupBy('sales_company_plan_id')
                            ->first();
                        $co = SalesCompanyPlan::find($dp->sales_company_plan_id);
                        $co->order_quantity = $comp->order_quantity;
                        $co->standard_sale = $comp->standard_sale;
                        $co->service_quantity = $comp->service_quantity;
                        $co->service_standard_sale = $comp->service_standard_sale;
                        $co->total_quantity = $comp->total_quantity;
                        $co->total_standard_sale = $comp->total_standard_sale;
                        $co->settlement_standard_value = $comp->settlement_standard_value;
                        $co->save();
                    }
                }
            }
            FacadesDB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            Log::error($e->getMessage());
            FacadesDB::rollBack();
            return $this->responseErrors('Lập kế hoạch thất bại');
        }
    }

    public function cancelApprove($id)
    {
        FacadesDB::beginTransaction();
        try {
            $object = SalesCompanyPlan::findOrFail($id);
            if (!$object->canCancelApprove()) {
                return $this->responseErrors('Không có quyền hủy duyệt');
            }
            $object->status = SalesCompanyPlan::DANG_TAO;
            $object->save();

            $url = route('plan_sale_company.show', $object->id, false);
            $content = 'Kế hoạch công ty của bạn đã bị hủy duyệt';
            NotificationHelper::sendNotify($object->created_by, $url, $content);

            FacadesDB::commit();
            return $this->responseSuccess($object, 'Thao tác thành công');
        } catch (Exception $e) {
            FacadesDB::rollback();
            return $this->responseErrors($e, 'Có lỗi xảy ra');
        }
    }

    public function getDataCompany(Request $request) {
        $json = new stdClass();
        $json->success = true;
        $info = auth()->user()->info;
        if ($request->department_id) {
            $sales = SalesDepartmentPlan::getDataForDepartment($request->department_id, $info->company_id, $request->year);
        }
        $json->data = $sales ?? [];
        return Response::json($json);
    }

    public function store(Request $request) {
        ini_set('max_execution_time', 300);
        ini_set('memory_limit', '512M');
        // check lập kế hoạch
        $plan = SalesCompanyPlan::where('year', $request->year)
            ->where('company_id', auth()->user()->info->company_id)
            ->first();
        if ($plan) {
            return $this->responseErrors('Kế hoạch năm công ty ' . $request->year . ' đã được lập !');
        }
        FacadesDB::beginTransaction();
        $message = "Yêu cầu lưu thành công! Yêu cầu cần được gửi để được xử lý";
        try {
            $input = $request->all();
            $object = new SalesCompanyPlan();
            $object->code = randomString(16);
            $object->year = $request->year;
            $object->status = $request->status;
            $object->settlement_standard_value = $request->settlement_standard_value ?? 0;
            $object->order_quantity = $request->order_quantity ?? 0;
            $object->order_quantity_value = $request->order_quantity_value ?? 0;
            $object->standard_sale = $request->standard_sale ?? 0;
            $object->service_quantity = $request->service_quantity ?? 0;
            $object->service_quantity_value = $request->service_quantity_value ?? 0;
            $object->service_standard_sale = $request->service_standard_sale ?? 0;
            $object->total_quantity = $request->order_quantity + $request->service_quantity ?? 0;
            $object->total_quantity_value = $request->order_quantity_value + $request->service_quantity_value ?? 0;
            $object->total_standard_sale = $request->standard_sale + $request->service_standard_sale ?? 0;
            $object->number_customer_old = $request->number_customer_old ?? 0;
            $object->number_customer_new = $request->number_customer_new ?? 0;
            $object->number_employee_old = $request->number_employee_old ?? 0;
            $object->number_employee_new = $request->number_employee_new ?? 0;
            $object->number_province = $request->number_province ?? 0;
            $object->number_customer_common = $request->number_customer_common ?? 0;
            $object->employee_id = auth()->user()->id;
            $object->save();
            $object->generateCode();
            $res = $object->syncDepartments($input['departments'], $request->year, $request->status, $request->department_id);
            if ($object->status == SalesCompanyPlan::CHO_DUYET) {
                if (!Employee::withPermissionRole('Duyệt kế hoạch bán hàng công ty', auth()->user()->info->company_id)) {
                    return $this->responseErrors('Chưa phân quyền người duyệt kế hoạch bán hàng công ty!');
                }
                foreach (Employee::withPermissionRole('Duyệt kế hoạch bán hàng công ty', auth()->user()->info->company_id) as $user) {
                    $content = "Bạn có một yêu cầu duyệt kế hoạch bán hàng của công ty từ " . auth()->user()->fullname;
                    $url = route("plan_sale_company.show", $object->id, false);
                    $message = "Yêu cầu lập kế hoạch bán hàng cho công ty đã được gữi!";
                    // $object->approved_by = $user;
                    $object->received_time = Carbon::now()->format('Y-m-d H:i:s');
                    $object->save();
                    NotificationHelper::sendNotify($user, $url, $content, $object->employee_id);
                }
            } else if($object->status == SalesCompanyPlan::DA_DUYET) {
                $message = 'Thao tác thành công';
                $object->approved_by = auth()->user()->id;
                $object->approved_time = Carbon::now()->format('Y-m-d H:i:s');
                $object->received_time = Carbon::now()->format('Y-m-d H:i:s');
            }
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
        $json =  (new SalesCompanyPlan())->getDetailMarketTabProvince($request);
        return FacadesResponse::json($json);
    }

    public function edit(Request $request, $id) {
        $object = SalesCompanyPlan::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $info = auth()->user()->info;
        if ($object->status == SalesCompanyPlan::DANG_TAO) {
            // Cập nhật lại thêm kế hoạch
            $empls = SalesDepartmentPlan::where('status', SalesDepartmentPlan::DA_DUYET)
                ->where('company_id', $info->company_id)
                ->where('year', $object->year)
                ->whereNull('sales_company_plan_id')
                ->get();
            FacadesDB::beginTransaction();
            try {
                foreach ($empls as $e) {
                    $o = SalesDepartmentPlan::find($e->id);
                    $o->sales_company_plan_id = $object->id;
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
            ->select('departments.id as department_id', 'departments.name')
            ->join('sales_department_plans', 'sales_department_plans.department_id', '=', 'departments.id')
            ->where('sales_department_plans.company_id', $info->company_id)
            ->groupBy('departments.id')
            ->where('year',$object->year)
            ->get();
        $objects = SalesCompanyPlan::getDataForEdit($id);
        $years = Company::getNowYears($objects->year);
        $objects['department_id'] = $objects->department_id;
        $department_id = [];
        foreach ($object->departments as $d) {
            $department_id[] = $d['department_id'];
        }
        $objects['department_id'] = $department_id;
        $objects['year'] = $objects->year;
        $provinces = Province::query()->where('status', 1)->get();
        return view('plan.company.edit', compact(['objects', 'years', 'provinces', 'departments']));
    }

    public function update(Request $request, $id) {
        $object = SalesCompanyPlan::findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Bạn không có quyền');
        }

        FacadesDB::beginTransaction();
        $message = "Cập nhật lập kế hoạch bán hàng thành công!";
        try {
            $input = $request->all();
            $object->year = $request->year;
            $object->status = $request->status;
            $object->settlement_standard_value = $request->settlement_standard_value;
            $object->order_quantity = $request->order_quantity;
            $object->order_quantity_value = $request->order_quantity_value;
            $object->standard_sale = $request->standard_sale;
            $object->service_quantity = $request->service_quantity;
            $object->service_quantity_value = $request->service_quantity_value;
            $object->service_standard_sale = $request->service_standard_sale;
            $object->total_quantity = $request->order_quantity + $request->service_quantity;
            $object->total_quantity_value = $request->order_quantity_value + $request->service_quantity_value;
            $object->total_standard_sale = $request->standard_sale + $request->service_standard_sale;
            $object->number_customer_old = $request->number_customer_old;
            $object->number_customer_new = $request->number_customer_new;
            $object->number_employee_old = $request->number_employee_old;
            $object->number_employee_new = $request->number_employee_new;
            $object->number_province = $request->number_province;
            $object->number_customer_common = $request->number_customer_common;
            $object->save();
            // $res = $object->syncDepartments($input['departments'], $request->year, $request->status, $request->department_id);
            if ($object->status == SalesCompanyPlan::CHO_DUYET) {
                if (!Employee::withPermissionRole('Duyệt kế hoạch bán hàng công ty', auth()->user()->info->company_id)) {
                    return $this->responseErrors('Chưa phân quyền người duyệt kế hoạch bán hàng công ty!');
                }
                foreach(Employee::withPermissionRole('Duyệt kế hoạch bán hàng công ty', auth()->user()->info->company_id) as $user) {
                    $content = "Bạn có một yêu cầu lập kế hoạch bán hàng của công ty cần duyệt từ " . auth()->user()->fullname;
                    $url = route("plan_sale_company.show", $object->id, false);
                    $message = "Yêu cầu lập kế hoạch bán hàng cho công ty đã được gữi!";
                    $object->approved_by = $user;
                    $object->received_time = Carbon::now()->format('Y-m-d H:i:s');
                    $object->save();
                    NotificationHelper::sendNotify($user, $url, $content, $object->employee_id);
                }
            } else if($object->status == SalesCompanyPlan::DA_DUYET) {
                $message = 'Thao tác thành công';
                $object->approved_by = auth()->user()->id;
                $object->approved_time = Carbon::now()->format('Y-m-d H:i:s');
                $object->received_time = Carbon::now()->format('Y-m-d H:i:s');
            }
            $object->save();
            FacadesDB::commit();
            return $this->responseSuccess($object, $message);
        } catch (Exception $e) {
            Log::error($e->getMessage());
            FacadesDB::rollBack();
            return $this->responseErrors('Lập kế hoạch thất bại');
        }
    }

    public function approve(Request $request, $id) {
        $object = SalesCompanyPlan::findOrFail($id);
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
            if ($request->status == SalesCompanyPlan::DA_DUYET) {
                $object->approved_time = Carbon::now();
            }
            $object->save();

            $url = route("plan_sale_company.show", $object->id, false);

            if ($object->status == SalesCompanyPlan::DANG_TAO) {
                $content = Auth::user()->fullname . " không duyệt sổ kế hoạch <b>" .$object->code. " công ty</b>";
                NotificationHelper::sendNotify($object->created_by, $url, $content, Auth::user()->id);
            }
            FacadesDB::commit();
            return $this->responseSuccess('', 'Thao tác thành công');
        } catch (Exception $e) {
            Log::error($e->getMessage());
            FacadesDB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function show($id) {
        ini_set('max_execution_time', 300);
        ini_set('memory_limit', '512M');
        $object = SalesCompanyPlan::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $info = auth()->user()->info;
        if ($object->status == SalesCompanyPlan::DANG_TAO) {
            // Cập nhật lại thêm kế hoạch
            $empls = SalesDepartmentPlan::where('status', SalesDepartmentPlan::DA_DUYET)
                ->where('company_id', $info->company_id)
                ->where('year', $object->year)
                ->whereNull('sales_company_plan_id')
                ->get();
            FacadesDB::beginTransaction();
            try {
                foreach ($empls as $e) {
                    $o = SalesDepartmentPlan::find($e->id);
                    $o->sales_company_plan_id = $object->id;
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
            ->select('departments.id as department_id', 'departments.name')
            ->join('sales_department_plans', 'sales_department_plans.department_id', '=', 'departments.id')
            ->where('sales_department_plans.company_id', $info->company_id)
            ->groupBy('departments.id')
            ->where('year',$object->year)->get();
        $objects = SalesCompanyPlan::getDataForEdit($id);
        $years = [$objects->year];
        $objects['department_id'] = $objects->department_id;
        $department_id = [];
        foreach ($object->departments as $d) {
            $department_id[] = $d['department_id'];
        }
        $objects['department_id'] = $department_id;
        $objects['year'] = $objects->year;
        $created_by = $object->employee_create->info->fullname;
        $created_time = $object->created_at->format('d/m/Y');
        $totalPage = 0;

        // $paginate = new LengthAwarePaginator($objects['departments']->forPage(1, 4)->values()->all(), $objects['departments']->count(), 4, 1);
        // $objects->unsetRelation('departments');
        // $objects->departments = $paginate;
        // $totalPage = $objects['departments'] ? $objects['departments']->total() : 0;


        $provinces = Province::query()->where('status', 1)->get();
        return view('plan.company.show', compact(['objects', 'years', 'provinces', 'departments', 'created_by','created_time', 'totalPage']));
    }

    public function getDataCompanyPagination(Request $request)
    {
        $object = SalesCompanyPlan::findOrFail($request->id);
        $objects = SalesCompanyPlan::getDataForEdit($request->id);
        $paginate = new LengthAwarePaginator($objects['departments']->forPage($request->current_page, $request->per_page)->values()->all(), $objects['departments']->count(), $request->per_page, $request->current_page);
        return $this->responseSuccess([
            'data' => $paginate,
        ]);
    }

    public function delete($id) {
        $object = SalesCompanyPlan::findOrFail($id);
        if (!$object->canEdit()) {
            $notificationMsg = array(
                "message" => "Không thể xóa yêu cầu lập kế hoạch!",
                "alert-type" => "warning"
            );
            return back()->with($notificationMsg);
        }

        FacadesDB::beginTransaction();
        try {
            $data = SalesCompanyPlan::where('id', $id)
                ->with([
                    'departments' => function($q) {
                        $q->with([
                            'department',
                            'employee_create'=> withInfo(true),
                            'approve_created' => withInfo(true)
                        ]);
                    },
                    'employee_create'=> withInfo(true),
                ])
                ->first();
            foreach ($data->departments as $k => $o) {
                $emp = SalesEmployeePlan::where('sale_department_plan_id', $o->id)
                    ->get();
                foreach ($emp as $e) {
                    $o = SalesEmployeePlan::find($e->id);
                    $o->status = SalesEmployeePlan::TP_DA_DUYET;
                    $o->save();
                }
            }
            $object->delete();

            $message = array(
                "message" => "Xóa yêu cầu thành công!",
                "alert-type" => "success"
            );
            FacadesDB::commit();
            return redirect()->route('plan_sale_company.index')->with($message);
        } catch (Exception $e) {
            FacadesDB::rollBack();
            Log::error($e);
            $message = array(
                "message" => "Xóa yêu cầu thất bại!",
                "alert-type" => "warning"
            );
            return redirect()->route('plan_sale_company.index')->with($message);
        }
    }

    public function marketTabMonth(Request $request) {
        $json = (new SalesCompanyPlan())->getDetailMarketTabMonth($request);
        return FacadesResponse::json($json);
    }

    public function printList(Request $request)
    {
        $objects = SalesCompanyPlan::searchByFilter($request)->get();
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['CHI_TIET'] = SalesCompanyPlan::getListTableAttribute($objects);

        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_KE_HOACH_BAN_HANG_CUA_CONG_TY)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request)
    {
        $objects = SalesCompanyPlan::searchByFilter($request)->get();
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Danh sách kế hoạch bán hàng theo công ty';
        $result['CHI_TIET'] = SalesCompanyPlan::getListTableAttribute($objects);

        return (new MarketEmployeePlanExcel())
            ->forData($result)
            ->download('danh_sach_ke_hoach_ban_hang_cua_cong_ty.xlsx');

    }

    public function print($id, Request $request)
    {
        if ($request->print_type == 'total' || $request->print_type == 'detail') {
            $object = SalesCompanyPlan::getDataForEdit($id);
        } else if ($request->print_type == 'province' || $request->print_type == 'month') {
            $obj = SalesCompanyPlan::findOrFail($id);
            $result = SalesCompanyPlan::getDataForEdit($id);
            $info = auth()->user()->info;
            $departments = Department::query()
                ->select('departments.id as department_id', 'departments.name')
                ->join('sales_department_plans', 'sales_department_plans.department_id', '=', 'departments.id')
                ->where('sales_department_plans.company_id', $info->company_id)
                ->where('year',$obj->year)->get();
            $department_id = [];
            foreach ($result->departments as $d) {
                $department_id[] = $d['department_id'];
            }
            $result['department_id'] = $department_id;
            foreach ($result->departments as $depart) {
                foreach ($depart['months'] as $month) {
                    foreach ($month['provinces'] as $province) {
                        foreach ($province['customers'] as $customer) {
                            if ($customer['customer_id'] == null) {
                                $customer['customer_id'] = $customer['customer_name'];
                            }
                        }
                    }
                }
            }
            if ($request->print_type == 'province') {
                $object = (new SalesCompanyPlan())->getDetailMarketTabProvince($result);
            } else {
                $object = (new SalesCompanyPlan())->getDetailMarketTabMonth($result);
            }
            $object->summary['year'] = $result->year;
            $object->summary['code'] = $result->code;
            $object->summary['created_at'] = $result->created_at;
            $object->summary['company'] = $result->company->name;
        }
        $data = SalesCompanyPlan::getPrintDataAttribute($object, $request);
        $template = ReportTemplate::where('id', ReportTemplate::CHI_TIET_KE_HOACH_BAN_HANG_CUA_CONG_TY)->firstOrFail();
        $template = fillReport($template->template, $data);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }
}
