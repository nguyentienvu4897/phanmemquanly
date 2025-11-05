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
use DB;
use Illuminate\Support\Facades\Redis;
use App\Model\Order\InlandOrderRequest;
use App\Model\Plan\Market\MarketCompanyPlan;
use App\Model\Plan\Market\MarketDepartmentPlan;
use App\Model\Plan\Market\MarketEmployeePlan;
use App\Model\Plan\Market\MarketEmployeePlanCustomer;
use App\Model\Plan\Market\MarketEmployeePlanMonth;
use App\Model\Plan\Market\MarketEmployeePlanProvince;
use Exception;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response as FacadesResponse;
use Illuminate\Support\Facades\Validator as FacadesValidator;
use Yajra\DataTables\DataTables;

class MarketCompanyPlanController extends Controller
{
    use ResponseTrait;

    public function index(Request $request) {
        $_type = $request->type ?: 'index';
        $years = Company::getYears();
        return view('plan.market.company.index', compact(['_type', 'years']));
    }

    public function forApprover(Request $request) {
        $years = Company::getYears();
        $_type = 'for-approved';
        return view('plan.market.company.approver_index', compact('_type', 'years'));
    }

    public function searchData(Request $request) {
        $objects = MarketCompanyPlan::searchByFilter($request);
        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="' . route('plan_market_company.show', $object->id) . '"  target="_blank">' . $object->code . '</a>';
            })
            ->editColumn('year', function ($object) {
                return $object->year;
            })
            ->editColumn('company_id', function ($object) {
                if (!$object->company->name) return '';
                return  $object->company->name;
            })
            ->editColumn('total_order_quantity', function ($object) {
                return formatCurrency($object->total_order_quantity);
            })
            ->editColumn('total_order_quantity_value', function ($object) {
                return formatCurrency($object->total_order_quantity_value);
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
                if (!$object->approved_time) {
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
                    $result = $result . ' <a href="' . route('plan_market_company.edit', $object->id) . '"  class="dropdown-item" title="Sửa yêu cầu"><i class="fa fa-angle-right"></i> Sửa</a>';
                    $result = $result . ' <a href="' . route('plan_market_company.delete', $object->id) . '" title="Xóa yêu cầu" class="dropdown-item delete"><i class="fa fa-angle-right"></i> Xóa</a>';
                }
                if ($object->canApprove()) {
                    $result = $result . ' <a href="' . route('plan_market_company.show', $object->id) . '"  class="dropdown-item" title="Duyệt"><i class="fa fa-angle-right"></i> Duyệt</a>';
                }
                if ($object->canCancelApprove()) {
                    $result = $result . ' <a href="' . route('plan_market_company.show', $object->id) . '"  class="dropdown-item" title="Hủy duyệt"><i class="fa fa-angle-right"></i> Hủy duyệt</a>';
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
        if (!auth()->user()->can('Lập kế hoạch phát triển thị trường công ty')) {
            return view('not_found');
        }
        $info = auth()->user()->info;
        $departments = Department::query()
            ->select('departments.id as department_id', 'departments.name')
            ->join('market_department_plans', 'market_department_plans.department_id', '=', 'departments.id')
            ->where('market_department_plans.company_id', $info->company_id)
            ->groupBy('departments.id')
            ->get();
        $now_year = Carbon::now()->format('Y');
        $marketDeparment = MarketDepartmentPlan::where('company_id', $info->company_id)
            ->where('year', $now_year)
            ->where('status', MarketDepartmentPlan::DA_DUYET)
            ->get();
        $department_id = [];
        foreach ($marketDeparment as $d) {
            $department_id[] = $d['department_id'];
        }
        $markets = MarketDepartmentPlan::getDataForDepartment($department_id, $info->company_id, $now_year);
        $years = Company::getNowYears();
        $objects = [];
        $objects['number_province'] = $markets->total_number_province;
        $objects['sum_total_number_customer'] = $markets->sum_total_number_customer;
        $objects['sum_total_number_customer_common'] = $markets->sum_total_number_customer_common;
        $objects['sum_total_number_customer_new'] = $markets->sum_total_number_customer_new;
        $markets = $markets->map(function ($item) {
            unset($item->total_number_province);
            unset($item->sum_total_number_customer_common);
            unset($item->sum_total_number_customer_new);
            unset($item->sum_total_number_customer);
            return $item;
        });
        $objects['departments'] = $markets;
        $objects['count_departments'] = count($markets);
        $objects['department_id'] = $department_id;
        $objects['year'] = $now_year;
        $provinces = Province::query()->where('status', 1)->get();
        return view('plan.market.company.create', compact(['objects', 'years', 'provinces', 'departments']));
    }

    public function getPlanDetail(Request $request) {
        $json = new stdClass();
        $json->success = true;
        $info = auth()->user()->info;
        $market_employee_plan_customer_id = $request->all();
        $markets = MarketDepartmentPlan::getPlanDetail($market_employee_plan_customer_id);
        $summarys = $markets->toArray() ? collect($markets->toArray()) : collect([]);
        $json->b_product_order_quantity = $summarys->sum('b_product_order_quantity');
        $json->b_product_order_quantity_value = $summarys->sum('b_product_order_quantity_value');
        $json->b_service_order_quantity = $summarys->sum('b_service_order_quantity');
        $json->b_service_order_quantity_value = $summarys->sum('b_service_order_quantity_value');
        $json->b_total_order_quantity = $summarys->sum('b_total_order_quantity');
        $json->b_total_order_quantity_value = $summarys->sum('b_total_order_quantity_value');
        if ($summarys[0]['customer_code'] ?? '') {
            $json->customer_name = $summarys ? $summarys[0]['customer_name'] . ' - ' . $summarys[0]['customer_code'] : '';
        } else {
            $json->customer_name = $summarys ? $summarys[0]['customer_name'] : '';
        }
        $json->department_name = $summarys ? $summarys[0]['department_name'] : '';
        $json->employees = $markets;
        $json->market_employee_plan_customer_id = $market_employee_plan_customer_id;
        return Response::json($json);
    }

    public function storePlanDetail(Request $request) {
        $rule = [
            'employees' => 'required|array|min:1',
            'employees.*.product_order_quantity' => function ($attribute, $value, $fail) use ($request) {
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
            'employees.*.product_order_quantity_value' => function ($attribute, $value, $fail) use ($request) {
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
            'employees.*.service_order_quantity' => function ($attribute, $value, $fail) use ($request) {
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
            'employees.*.service_order_quantity_value' => function ($attribute, $value, $fail) use ($request) {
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

        $translate = [
            'employees.*.product_order_quantity.required_without' => 'Bắt buộc nhập sl hoặc gt báo giá hàng hóa',
            'employees.*.product_order_quantity_value.required_without' => 'Bắt buộc nhập sl hoặc gt báo giá hàng hóa',
            'employees.*.service_order_quantity.required_without' => 'Bắt buộc nhập sl hoặc gt báo giá dịch vụ',
            'employees.*.service_order_quantity_value.required_without' => 'Bắt buộc nhập sl hoặc gt báo giá dịch vụ',
            'employees.*.order_quantity.numeric' => 'Không hợp lệ',
            'employees.*.customer_fullname.required' => 'Bắt buộc nhập',
            'employees.*.customer_id.required' => 'Bắt buộc nhập',
        ];
        $validate = FacadesValidator::make(
            $request->all(),
            $rule,
            $translate
        );

        if ($validate->fails()) {
            return $this->responseErrors('Lưu cập nhật kế hoạch thất bại!', $validate->errors());
        }

        FacadesDB::beginTransaction();
        $message = "Cập nhật lập kế hoạch thị trường thành công!";
        try {
            $input = $request->all();
            $employees = $request->employees;
            $province = [];
            $moth = [];
            $employeePlan = [];
            foreach ($employees as $e) {
                $o = MarketEmployeePlanCustomer::find($e['market_employee_plan_customer_id']);
                $province[] = $o->market_employee_plan_province_id;
                $moth[] = $o->market_employee_plan_month_id;
                $employeePlan[] = $o->market_employee_plan_id;
                $o->product_order_quantity = $e['product_order_quantity'];
                $o->product_order_quantity_value = $e['product_order_quantity_value'];
                $o->service_order_quantity = $e['service_order_quantity'];
                $o->service_order_quantity_value = $e['service_order_quantity_value'];
                $o->total_order_quantity = $e['product_order_quantity'] + $e['service_order_quantity'];
                $o->total_order_quantity_value = $e['product_order_quantity_value'] + $e['service_order_quantity_value'];

                $o->b_product_order_quantity = $e['b_product_order_quantity'];
                $o->b_product_order_quantity_value = $e['b_product_order_quantity_value'];
                $o->b_service_order_quantity = $e['b_service_order_quantity'];
                $o->b_service_order_quantity_value = $e['b_service_order_quantity_value'];
                $o->b_total_order_quantity = $e['b_product_order_quantity'] + $e['b_service_order_quantity'];
                $o->b_total_order_quantity_value = $e['b_product_order_quantity_value'] + $e['b_service_order_quantity_value'];
                $o->save();
            }
            foreach (array_unique($province) as $p) {
                $cus = MarketEmployeePlanCustomer::select(DB::raw('SUM(product_order_quantity) as product_order_quantity'), DB::raw('SUM(product_order_quantity_value) as product_order_quantity_value'),DB::raw('SUM(service_order_quantity) as service_order_quantity'),DB::raw('SUM(service_order_quantity_value) as service_order_quantity_value'), DB::raw('SUM(total_order_quantity) as total_order_quantity'),  DB::raw('SUM(total_order_quantity_value) as total_order_quantity_value'))
                    ->where('market_employee_plan_province_id', $p)
                    ->groupBy('market_employee_plan_province_id')
                    ->first();
                $pr = MarketEmployeePlanProvince::find($p);
                $pr->product_order_quantity = $cus->product_order_quantity;
                $pr->product_order_quantity_value = $cus->product_order_quantity_value;
                $pr->service_order_quantity = $cus->service_order_quantity;
                $pr->service_order_quantity_value = $cus->service_order_quantity_value;
                $pr->total_order_quantity = $cus->total_order_quantity;
                $pr->total_order_quantity_value = $cus->total_order_quantity_value;
                $pr->save();
            }

            foreach (array_unique($moth) as $m) {
                $cus = MarketEmployeePlanCustomer::select(DB::raw('SUM(product_order_quantity) as product_order_quantity'), DB::raw('SUM(product_order_quantity_value) as product_order_quantity_value'),DB::raw('SUM(service_order_quantity) as service_order_quantity'),DB::raw('SUM(service_order_quantity_value) as service_order_quantity_value'), DB::raw('SUM(total_order_quantity) as total_order_quantity'),  DB::raw('SUM(total_order_quantity_value) as total_order_quantity_value'))
                    ->where('market_employee_plan_month_id', $m)
                    ->groupBy('market_employee_plan_month_id')
                    ->first();
                $mo = MarketEmployeePlanMonth::find($m);
                $mo->product_order_quantity = $cus->product_order_quantity;
                $mo->product_order_quantity_value = $cus->product_order_quantity_value;
                $mo->service_order_quantity = $cus->service_order_quantity;
                $mo->service_order_quantity_value = $cus->service_order_quantity_value;
                $mo->total_order_quantity = $cus->total_order_quantity;
                $mo->total_order_quantity_value = $cus->total_order_quantity_value;
                $mo->save();
            }

            foreach (array_unique($employeePlan) as $e) {
                $cus = MarketEmployeePlanCustomer::select(DB::raw('SUM(product_order_quantity) as product_order_quantity'), DB::raw('SUM(product_order_quantity_value) as product_order_quantity_value'),DB::raw('SUM(service_order_quantity) as service_order_quantity'),DB::raw('SUM(service_order_quantity_value) as service_order_quantity_value'), DB::raw('SUM(total_order_quantity) as total_order_quantity'),  DB::raw('SUM(total_order_quantity_value) as total_order_quantity_value'))
                    ->where('market_employee_plan_id', $e)
                    ->groupBy('market_employee_plan_id')
                    ->first();
                $ep = MarketEmployeePlan::find($e);
                $ep->product_order_quantity = $cus->product_order_quantity;
                $ep->product_order_quantity_value = $cus->product_order_quantity_value;
                $ep->service_order_quantity = $cus->service_order_quantity;
                $ep->service_order_quantity_value = $cus->service_order_quantity_value;
                $ep->total_order_quantity = $cus->total_order_quantity;
                $ep->total_order_quantity_value = $cus->total_order_quantity_value;
                $ep->save();
                if ($ep->market_department_plan_id) {
                    $deprt = MarketEmployeePlan::where('market_department_plan_id', $ep->market_department_plan_id)
                        ->select(DB::raw('SUM(product_order_quantity) as product_order_quantity'), DB::raw('SUM(product_order_quantity_value) as product_order_quantity_value'), DB::raw('SUM(service_order_quantity) as service_order_quantity'), DB::raw('SUM(service_order_quantity_value) as service_order_quantity_value'), DB::raw('SUM(total_order_quantity) as total_order_quantity'),  DB::raw('SUM(total_order_quantity_value) as total_order_quantity_value'))
                        ->groupBy('market_department_plan_id')
                        ->first();
                    $dp = MarketDepartmentPlan::find($ep->market_department_plan_id);
                    $dp->product_order_quantity = $deprt->product_order_quantity;
                    $dp->product_order_quantity_value = $deprt->product_order_quantity_value;
                    $dp->service_order_quantity = $deprt->service_order_quantity;
                    $dp->service_order_quantity_value = $deprt->service_order_quantity_value;
                    $dp->total_order_quantity = $deprt->total_order_quantity;
                    $dp->total_order_quantity_value = $deprt->total_order_quantity_value;
                    $dp->save();
                    if ($dp->market_company_plan_id) {
                        $comp = MarketDepartmentPlan::where('market_company_plan_id', $dp->market_company_plan_id)
                            ->select(DB::raw('SUM(product_order_quantity) as product_order_quantity'), DB::raw('SUM(product_order_quantity_value) as product_order_quantity_value'), DB::raw('SUM(service_order_quantity) as service_order_quantity'), DB::raw('SUM(service_order_quantity_value) as service_order_quantity_value'), DB::raw('SUM(total_order_quantity) as total_order_quantity'),  DB::raw('SUM(total_order_quantity_value) as total_order_quantity_value'))
                            ->groupBy('market_company_plan_id')
                            ->first();
                        $co = MarketCompanyPlan::find($dp->market_company_plan_id);
                        $co->product_order_quantity = $deprt->product_order_quantity;
                        $co->product_order_quantity_value = $deprt->product_order_quantity_value;
                        $co->service_order_quantity = $deprt->service_order_quantity;
                        $co->service_order_quantity_value = $deprt->service_order_quantity_value;
                        $co->total_order_quantity = $deprt->total_order_quantity;
                        $co->total_order_quantity_value = $deprt->total_order_quantity_value;
                        $co->save();
                    }
                }
            }
            FacadesDB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            FacadesDB::rollBack();
            return $this->responseErrors('Lập kế hoạch thất bại');
        }
    }

    public function cancelApprove($id)
    {
        FacadesDB::beginTransaction();
        try {
            $object = MarketCompanyPlan::findOrFail($id);
            if (!$object->canCancelApprove()) {
                return $this->responseErrors('Không có quyền hủy duyệt');
            }
            $object->status = MarketCompanyPlan::DANG_TAO;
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
            $markets = MarketDepartmentPlan::getDataForDepartment($request->department_id, $info->company_id, $request->year);
        }
        $json->data = $markets ?? [];
        return Response::json($json);
    }

    public function store(Request $request) {
        // check lập kế hoạch
        $plan = MarketCompanyPlan::where('year', $request->year)
            ->where('company_id', auth()->user()->info->company_id)
            ->first();
        if ($plan) {
            return $this->responseErrors('Kế hoạch năm công ty ' . $request->year . ' đã được lập !');
        }

        FacadesDB::beginTransaction();
        $message = "Yêu cầu lưu thành công! Yêu cầu cần được gửi để được xử lý";
        try {
            $input = $request->all();
            $object = new MarketCompanyPlan();
            $object->code = randomString(16);
            $object->year = $request->year;
            $object->status = $request->status;
            $object->product_order_quantity = $request->product_order_quantity;
            $object->product_order_quantity_value = $request->product_order_quantity_value;
            $object->service_order_quantity = $request->service_order_quantity;
            $object->service_order_quantity_value = $request->service_order_quantity_value;
            $object->total_order_quantity = $request->total_order_quantity;
            $object->total_order_quantity_value = $request->total_order_quantity_value;
            $object->number_customer_old = $request->number_customer_old;
            $object->number_customer_new = $request->number_customer_new;
            $object->number_employee_old = $request->number_employee_old;
            $object->number_employee_new = $request->number_employee_new;
            $object->number_province = $request->number_province;
            $object->number_customer_common = $request->number_customer_common;
            $object->employee_id = auth()->user()->id;
            $object->save();
            $object->generateCode();
            $res = $object->syncDepartments($input['departments'], $request->year, $request->status, $request->department_id);
            if ($object->status == MarketCompanyPlan::CHO_DUYET) {
                if (!Employee::withPermissionRole('Duyệt kế hoạch phát triển thị trường công ty', auth()->user()->info->company_id)) {
                    return $this->responseErrors('Chưa phân quyền người duyệt kế hoạch phát triển thị trường công ty!');
                }
                foreach(Employee::withPermissionRole('Duyệt kế hoạch phát triển thị trường công ty', auth()->user()->info->company_id) as $user) {
                    $content = "Bạn có một yêu cầu lập kế hoạch thị trường của công ty cần duyệt từ " . auth()->user()->fullname;
                    $url = route("plan_market_company.show", $object->id, false);
                    $message = "Yêu cầu lập kế hoạch thị trường cho công ty đã được gữi!";
                    $object->approved_by = $user;
                    $object->received_time = Carbon::now()->format('Y-m-d H:i:s');
                    $object->save();
                    NotificationHelper::sendNotify($user, $url, $content, $object->employee_id);
                }
            } else if($object->status == MarketCompanyPlan::DA_DUYET) {
                $message = 'Thao tác thành công';
                $object->approved_by = auth()->user()->id;
                $object->approved_time = Carbon::now()->format('Y-m-d H:i:s');
                $object->received_time = Carbon::now()->format('Y-m-d H:i:s');
            }
            $object->save();
            FacadesDB::commit();
            return $this->responseSuccess($object, $message);
        } catch (Exception $e) {
            dd($e);
            FacadesDB::rollBack();
            return $this->responseErrors('Lập kế hoạch thất bại');
        }
    }

    public function marketTab(Request $request) {
        $json = (new MarketCompanyPlan())->getDetailMarket($request);
        return FacadesResponse::json($json);
    }

    public function marketTabMonth(Request $request) {
        $json = (new MarketCompanyPlan())->getDetailMarketTabMonth($request);
        return FacadesResponse::json($json);
    }

    public function edit(Request $request, $id) {
        ini_set('max_execution_time', 300);
        ini_set('memory_limit', '512M');
        $object = MarketCompanyPlan::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $info = auth()->user()->info;
        if ($object->status == MarketCompanyPlan::DANG_TAO) {
            // Cập nhật lại thêm kế hoạch
            $empls = MarketDepartmentPlan::where('status', MarketDepartmentPlan::DA_DUYET)
                ->where('company_id', $info->company_id)
                ->where('year', $object->year)
                ->whereNull('market_company_plan_id')
                ->get();
            FacadesDB::beginTransaction();
            try {
                foreach ($empls as $e) {
                    $o = MarketDepartmentPlan::find($e->id);
                    $o->market_company_plan_id = $object->id;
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
            ->join('market_department_plans', 'market_department_plans.department_id', '=', 'departments.id')
            ->where('market_department_plans.company_id', $info->company_id)
            ->groupBy('departments.id')
            ->get();
        $objects = MarketCompanyPlan::getDataForEditRaw($id);
        $years = Company::getNowYears($objects->year);
        $objects['department_id'] = $objects->department_id;
        $department_id = [];
        foreach ($object->departments as $d) {
            $department_id[] = $d['department_id'];
        }
        $objects['department_id'] = $department_id;
        $objects['year'] = $objects->year;
        $provinces = Province::query()->where('status', 1)->get();
        return view('plan.market.company.edit', compact(['objects', 'years', 'provinces', 'departments']));
    }

    public function update(Request $request, $id) {
        $object = MarketCompanyPlan::findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Bạn không có quyền');
        }

        FacadesDB::beginTransaction();
        $message = "Cập nhật lập kế hoạch thị trường thành công!";
        try {
            $input = $request->all();
            $object->year = $request->year;
            $object->status = $request->status;
            $object->product_order_quantity = $request->product_order_quantity;
            $object->product_order_quantity_value = $request->product_order_quantity_value;
            $object->service_order_quantity = $request->service_order_quantity;
            $object->service_order_quantity_value = $request->service_order_quantity_value;
            $object->total_order_quantity = $request->total_order_quantity;
            $object->total_order_quantity_value = $request->total_order_quantity_value;
            $object->number_customer_old = $request->number_customer_old;
            $object->number_customer_new = $request->number_customer_new;
            $object->number_employee_old = $request->number_employee_old;
            $object->number_employee_new = $request->number_employee_new;
            $object->number_province = $request->number_province;
            $object->number_customer_common = $request->number_customer_common;
            $object->save();
            // $res = $object->syncDepartments($input['departments'], $request->year, $request->status, $request->department_id);
            if ($object->status == MarketCompanyPlan::CHO_DUYET) {
                if (!Employee::withPermissionRole('Duyệt kế hoạch phát triển thị trường công ty', auth()->user()->info->company_id)) {
                    return $this->responseErrors('Chưa phân quyền người duyệt kế hoạch phát triển thị trường công ty!');
                }
                foreach(Employee::withPermissionRole('Duyệt kế hoạch phát triển thị trường công ty', auth()->user()->info->company_id) as $user) {
                    $content = "Bạn có một yêu cầu lập kế hoạch thị trường của công ty cần duyệt từ " . auth()->user()->fullname;
                    $url = route("plan_market_company.show", $object->id, false);
                    $message = "Yêu cầu lập kế hoạch thị trường cho công ty đã được gữi!";
                    $object->approved_by = $user;
                    $object->received_time = Carbon::now()->format('Y-m-d H:i:s');
                    $object->save();
                    NotificationHelper::sendNotify($user, $url, $content, $object->employee_id);
                }
            } else if ($object->status == MarketCompanyPlan::DA_DUYET) {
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
        $object = MarketCompanyPlan::findOrFail($id);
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
            if ($request->status == MarketCompanyPlan::DA_DUYET) {
                $object->approved_time = Carbon::now();
            }
            $object->save();

            $url = route("plan_market_company.show", $object->id, false);

            if ($object->status == MarketCompanyPlan::DANG_TAO) {
                $content = Auth::user()->fullname . " không duyệt sổ kế hoạch <b>" .$object->code. " công ty</b>";
                NotificationHelper::sendNotify($object->created_by, $url, $content, Auth::user()->id);
            }
            FacadesDB::commit();
            return $this->responseSuccess('', 'Thao tác thành công');
        } catch (Exception $e) {
            FacadesDB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function show($id) {
        ini_set('max_execution_time', 300);
        ini_set('memory_limit', '512M');
        $object = MarketCompanyPlan::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $info = auth()->user()->info;
        if ($object->status == MarketCompanyPlan::DANG_TAO) {
            // Cập nhật lại thêm kế hoạch
            $empls = MarketDepartmentPlan::where('status', MarketDepartmentPlan::DA_DUYET)
                ->where('company_id', $info->company_id)
                ->where('year', $object->year)
                ->whereNull('market_company_plan_id')
                ->get();
            FacadesDB::beginTransaction();
            try {
                foreach ($empls as $e) {
                    $o = MarketDepartmentPlan::find($e->id);
                    $o->market_company_plan_id = $object->id;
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
            ->join('market_department_plans', 'market_department_plans.department_id', '=', 'departments.id')
            ->where('market_department_plans.company_id', $info->company_id)
            ->groupBy('departments.id')
            ->get();
        $objects = MarketCompanyPlan::getDataForEditRaw($id);
        $years = Company::getNowYears($objects->year);
        $objects['department_id'] = $objects->department_id;
        $department_id = [];
        foreach ($object->departments as $d) {
            $department_id[] = $d['department_id'];
        }
        $objects['department_id'] = $department_id;
        $objects['year'] = $objects->year;
        $created_by = $object->employee_create->info->fullname;
        $created_time = $object->created_at->format('d/m/Y');
        $provinces = Province::query()->where('status', 1)->get();
        return view('plan.market.company.show', compact(['objects', 'years', 'provinces', 'departments', 'created_by','created_time']));
    }

    public function delete($id) {
        $object = MarketCompanyPlan::findOrFail($id);
        if (!$object->canEdit()) {
            $notificationMsg = array(
                "message" => "Không thể xóa yêu cầu lập kế hoạch!",
                "alert-type" => "warning"
            );
            return back()->with($notificationMsg);
        }
        FacadesDB::beginTransaction();
        try {
            $data = MarketCompanyPlan::where('id', $id)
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
                $emp = MarketEmployeePlan::where('market_department_plan_id', $o->id)
                    ->get();
                foreach ($emp as $e) {
                    $o = MarketEmployeePlan::find($e->id);
                    $o->status = MarketEmployeePlan::TP_DA_DUYET;
                    $o->save();
                }
            }
            $object->delete();

            $message = array(
                "message" => "Xóa yêu cầu thành công!",
                "alert-type" => "success"
            );
            FacadesDB::commit();
            return redirect()->route('plan_market_company.index')->with($message);
        } catch (Exception $e) {
            FacadesDB::rollBack();
            Log::error($e);
            $message = array(
                "message" => "Xóa yêu cầu thất bại!",
                "alert-type" => "warning"
            );
            return redirect()->route('plan_market_company.index')->with($message);
        }
    }

    public function printList(Request $request)
    {
        $objects = MarketCompanyPlan::searchByFilter($request)->get();
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['CHI_TIET'] = MarketCompanyPlan::getListTableAttribute($objects);

        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_KE_HOACH_PTTT_CUA_CONG_TY)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request)
    {
        $objects = MarketCompanyPlan::searchByFilter($request)->get();
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Danh sách kế hoạch phát triển thị trường theo công ty';
        $result['CHI_TIET'] = MarketCompanyPlan::getListTableAttribute($objects);

        return (new MarketEmployeePlanExcel())
            ->forData($result)
            ->download('danh_sach_ke_hoach_phat_trien_thi_truong_cua_cong_ty.xlsx');

    }

    public function print($id, Request $request)
    {
        if ($request->print_type == 'total' || $request->print_type == 'detail') {
            $object = MarketCompanyPlan::getDataForEditRaw($id);
        } else if ($request->print_type == 'province' || $request->print_type == 'month') {
            $obj = MarketCompanyPlan::findOrFail($id);
            $result = MarketCompanyPlan::getDataForEditRaw($id);
            $years = Company::getNowYears();
            $result['department_id'] = $result->department_id;
            $department_id = [];
            foreach ($obj->departments as $d) {
                $department_id[] = $d['department_id'];
            }
            $result['department_id'] = $department_id;
            $result['year'] = $result->year;
            if ($request->print_type == 'province') {
                $object = (new MarketCompanyPlan())->getDetailMarket($result);
            } else {
                $object = (new MarketCompanyPlan())->getDetailMarketTabMonth($result);
            }
            $object->summary['year'] = $result->year;
            $object->summary['code'] = $result->code;
            $object->summary['created_at'] = $result->created_at;
            $object->summary['company'] = $result->company->name;
        }
        $data = MarketCompanyPlan::getPrintDataAttribute($object, $request);
        $template = ReportTemplate::where('id', ReportTemplate::CHI_TIET_KE_HOACH_PTTT_CUA_CONG_TY)->firstOrFail();
        $template = fillReport($template->template, $data);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

}
