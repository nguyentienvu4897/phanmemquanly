<?php

namespace App\Model\Plan\Market;

use App\BaseModel;
use App\Employee;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\Province;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use stdClass;

class MarketDepartmentPlan extends BaseModel
{
    protected $guarded = [];
    public static function boot()
    {
        parent::boot();

        self::created(function ($model) {
            if (auth()->user()) {
                $model->company_id = auth()->user()->info->company_id;
                $model->part_id = auth()->user()->info->part_id;
                $model->created_by = auth()->user()->id;
                $model->save();
            }
        });
    }

	public const DANG_TAO = 1;
	public const CHO_DUYET = 2;
	public const DA_DUYET = 3;
	public const DA_HUY = 5;

    public CONST STATUSES = [
        [
            'id' => 1,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => 2,
            'name' => 'Chờ duyệt',
            'type' => 'danger'
        ],
        [
            'id' => 3,
            'name' => 'Đã duyệt',
            'type' => 'success'
        ],
        [
            'id' => 5,
            'name' => 'Hủy',
            'type' => 'danger'
        ],
    ];

    public function markets() {
        return $this->hasMany('App\Model\Plan\Market\MarketEmployeePlan', 'market_department_plan_id', 'id');
    }

    public function department()
    {
        return $this->belongsTo('App\Model\Common\Department', 'department_id');
    }

    public function market_company()
    {
        return $this->belongsTo('App\Model\Plan\Market\MarketCompanyPlan', 'market_company_plan_id');
    }

    /**
     * @return BelongsTo
     */
    public function approve_created()
    {
        return $this->belongsTo('App\Employee', 'approved_by', 'id');
    }

    public function generateCode() {
        $this->code = auth()->user()->info->company->code . "_KHTTP_STT-".generateCode(5, $this->id);
        $this->save();
    }

    public function syncDepartments($departments, $year, $status, $department_id) {
        $oldEmpl = 0;
        $newEmpl = 0;
        $ary = [];
        foreach ($departments as $s) {
            if (!($s['employee_id'] ?? '')) {
                $market_employee_plan_id = $s['market_employee_plan_id'] ?? '';
                if ($market_employee_plan_id) {
                    $plan_sale_employee = MarketEmployeePlan::find($market_employee_plan_id ?? '');
                    $month_ids = MarketEmployeePlanMonth::where('market_employee_plan_id', $plan_sale_employee->id)->pluck('id')->toArray();
                    $province_ids = MarketEmployeePlanProvince::whereIn('market_employee_plan_month_id', $month_ids)->pluck('id')->toArray();
                    MarketEmployeePlanCustomer::whereIn('market_employee_plan_province_id', $province_ids)->delete();
                    MarketEmployeePlanProvince::whereIn('market_employee_plan_month_id', $month_ids)->delete();
                    MarketEmployeePlanMonth::where('market_employee_plan_id', $plan_sale_employee->id)->delete();
                    $plan_sale_employee ->delete();
                }

                $ary[] = $s['fullname'];
                $plan_sale_employee = new MarketEmployeePlan();
                $plan_sale_employee->market_department_plan_id = $this->id;
                $plan_sale_employee->code = randomString(16);
                $plan_sale_employee->year = $year;
                $plan_sale_employee->status = ($status == MarketEmployeePlan::TP_DA_DUYET) ? MarketEmployeePlan::DANG_TAO : MarketEmployeePlan::TP_DA_DUYET;
                $plan_sale_employee->product_order_quantity = $s['product_order_quantity'];
                $plan_sale_employee->product_order_quantity_value = $s['product_order_quantity_value'];
                $plan_sale_employee->service_order_quantity = $s['service_order_quantity'];
                $plan_sale_employee->service_order_quantity_value = $s['service_order_quantity_value'];
                $plan_sale_employee->total_order_quantity = $s['total_order_quantity'];
                $plan_sale_employee->total_order_quantity_value = $s['total_order_quantity_value'];
                $plan_sale_employee->fullname = 'Nhân viên mới ' . count($ary);
                $plan_sale_employee->received_time = Carbon::now();
                $plan_sale_employee->department_approved_time = Carbon::now();
                $plan_sale_employee->department_id = $department_id;
                $plan_sale_employee->department_approver_id = $department_id;
                $plan_sale_employee->save();
                $plan_sale_employee->generateCode();
                $newEmpl++;
                $months = $s['months'];
                foreach ($months as $m) {
                    $date =  Carbon::create($year, $m['month'], 1)->format('Y-m-d');
                    $object = new MarketEmployeePlanMonth();
                    $object->month = $m['month'];
                    $object->market_employee_plan_id = $plan_sale_employee->id;
                    $object->year = $year;
                    $object->date_plan = $date;
                    $object->product_order_quantity = $m['product_order_quantity'];
                    $object->product_order_quantity_value = $m['product_order_quantity_value'];
                    $object->service_order_quantity = $m['service_order_quantity'];
                    $object->service_order_quantity_value = $m['service_order_quantity_value'];
                    $object->total_order_quantity = $m['total_order_quantity'];
                    $object->total_order_quantity_value = $m['total_order_quantity_value'];
                    $object->save();
                    foreach ($m['provinces'] as $p) {
                        $provice = Province::find($p['province_id'] ?? '');
                        $obj_provice = new MarketEmployeePlanProvince();
                        $obj_provice->market_employee_plan_id = $plan_sale_employee->id;
                        $obj_provice->market_employee_plan_month_id = $object->id;
                        $obj_provice->province_id = $p['province_id'] ?? '';
                        $obj_provice->province_name = $provice->name ?? '';
                        $obj_provice->product_order_quantity = $p['product_order_quantity'] ?? null;
                        $obj_provice->product_order_quantity_value = $p['product_order_quantity_value'];
                        $obj_provice->service_order_quantity = $p['service_order_quantity'];
                        $obj_provice->service_order_quantity_value = $p['service_order_quantity_value'];
                        $obj_provice->total_order_quantity = (int) $p['service_order_quantity'] + (int) $p['product_order_quantity'];
                        $obj_provice->total_order_quantity_value = (int) $p['service_order_quantity_value'] + (int) $p['product_order_quantity_value'];
                        $obj_provice->save();
                        foreach ($p['customers'] as $detail) {
                            $d = new MarketEmployeePlanCustomer();
                            $d->market_employee_plan_id = $plan_sale_employee->id;
                            $d->market_employee_plan_month_id = $object->id;
                            $d->market_employee_plan_province_id = $obj_provice->id;
                            if ($detail['change_input'] === true) {
                                $d->customer_name = $detail['customer_fullname'] ?? '';
                            } else {
                                $d->customer_id = $detail['customer_id'] ?? '';
                                $d->customer_name = $detail['customer_name'] ?? '';
                                $d->customer_code = $detail['customer_code'] ?? '';
                            }
                            $d->product_order_quantity = $detail['product_order_quantity'];
                            $d->product_order_quantity_value = $detail['product_order_quantity_value'];
                            $d->service_order_quantity = $detail['service_order_quantity'];
                            $d->service_order_quantity_value = $detail['service_order_quantity_value'];
                            $d->total_order_quantity = (int) $detail['service_order_quantity'] + (int) $detail['product_order_quantity'];
                            $d->total_order_quantity_value = (int) $detail['service_order_quantity_value'] + (int) $detail['product_order_quantity_value'];
                            $d->customer_type = $detail['type_code'];
                            $d->customer_contract = $detail['customer_contract'];
                            $d->save();
                        }
                    }
                }
            } else {
                $market_employee_plan_id = $s['market_employee_plan_id'] ?? '';
                if ($market_employee_plan_id) {
                    $plan_sale_employee = MarketEmployeePlan::find($market_employee_plan_id ?? '');
                    if (!$plan_sale_employee->market_department_plan_id) {
                        $plan_sale_employee->market_department_plan_id = $this->id;
                        $plan_sale_employee->save();
                    }
                }
                $oldEmpl++;
            }
        }
        return [
            'number_employee_old' => $oldEmpl,
            'number_employee_new' => $newEmpl
        ];
    }

    public static function getPlanDetail($market_employee_plan_customer_id) {

        $objects = MarketEmployeePlanCustomer::whereIn('id', $market_employee_plan_customer_id)
                                            ->get();
        foreach ($objects as $o) {
            $o->b_product_order_quantity = $o->product_order_quantity;
            $o->b_product_order_quantity_value = $o->product_order_quantity_value;
            $o->b_service_order_quantity = $o->service_order_quantity;
            $o->b_service_order_quantity_value = $o->service_order_quantity_value;
            $o->b_total_order_quantity = $o->total_order_quantity;
            $o->b_total_order_quantity_value = $o->total_order_quantity_value;
            $e = MarketEmployeePlan::with([
                'department',
                'employee_create'=> withInfo(true),
                'approve_created' => withInfo(true)
            ])
                ->where('id', $o->market_employee_plan_id)
                ->first();
            $o->department_name = $e->department->name;
            $o->fullname = $e->employee_create->info->code . '-' . $e->employee_create->info->fullname;
        }
		return $objects;
    }

    public static function getDataForDepartment($department_id, $company_id, $year) {
        $objects = self::with([
                'department',
                'employee_create'=> withInfo(true),
                'approve_created' => withInfo(true)
            ])
            ->whereIn('department_id', $department_id)
            ->where('status', self::DA_DUYET)
            ->where('company_id', $company_id)
            ->where('year', $year)
            ->select(['*', DB::raw('1 as flag')])
            ->get();
        $provinceId = [];
        $customer = [];
        $customerCommon = [];
        $customerNews = [];
        $marketDepartmentPlanIds = array_column($objects->toArray(), 'id');

        $emps = MarketEmployeePlan::whereIn('market_department_plan_id', $marketDepartmentPlanIds)
                ->from('market_employee_plans as e')
                ->select('market_department_plan_id', DB::raw('JSON_ARRAYAGG(e.id) as market_employee_id'), 'm.month', DB::raw('SUM(m.product_order_quantity) as product_order_quantity'), DB::raw('SUM(m.product_order_quantity_value) as product_order_quantity_value'),DB::raw('SUM(m.service_order_quantity) as service_order_quantity'),DB::raw('SUM(m.service_order_quantity_value) as service_order_quantity_value'), DB::raw('SUM(m.total_order_quantity) as total_order_quantity'),  DB::raw('SUM(m.total_order_quantity_value) as total_order_quantity_value'))
                ->join('market_employee_plan_months as m', 'm.market_employee_plan_id', '=', 'e.id')
                ->where('status', MarketEmployeePlan::DA_DUYET)
                ->where('e.company_id', $company_id)
                ->where('e.year', $year)
                ->groupBy('market_department_plan_id', 'm.month')
                ->orderBy('m.month', 'asc')
                ->get();

        $provinces = MarketEmployeePlanProvince::whereIn('market_department_plan_id', $marketDepartmentPlanIds)
                ->from('market_employee_plan_provinces as p')
                ->with([
                    'province'
                ])
                ->join('market_employee_plan_months as m', 'm.id', '=', 'p.market_employee_plan_month_id')
                ->join('market_employee_plans as e', 'e.id', '=', 'm.market_employee_plan_id')
                ->select('market_department_plan_id', 'e.id', 'm.month', 'p.province_id', DB::raw('SUM(p.product_order_quantity) as product_order_quantity'), DB::raw('SUM(p.product_order_quantity_value) as product_order_quantity_value'),DB::raw('SUM(p.service_order_quantity) as service_order_quantity'),DB::raw('SUM(p.service_order_quantity_value) as service_order_quantity_value'), DB::raw('SUM(p.total_order_quantity_value) as total_order_quantity_value'), DB::raw('SUM(p.total_order_quantity) as total_order_quantity'))
                ->where('status', MarketEmployeePlan::DA_DUYET)
                ->where('e.company_id', $company_id)
                ->where('e.year', $year)
            ->groupBy('market_department_plan_id', 'm.month', 'p.province_id')
            ->get();

        $customer_obj = MarketEmployeePlanCustomer::whereIn('market_department_plan_id', $marketDepartmentPlanIds)
            ->from('market_employee_plan_customers as c')
            ->join('market_employee_plan_provinces as p', 'p.id', '=', 'c.market_employee_plan_province_id')
            ->join('market_employee_plan_months as m', 'm.id', '=', 'p.market_employee_plan_month_id')
            ->join('market_employee_plans as e', 'e.id', '=', 'm.market_employee_plan_id')
            ->select('market_department_plan_id', 'm.month', 'p.province_id', 'c.id', 'c.customer_id', 'c.customer_name', 'c.customer_contract', 'c.customer_code', 'c.product_order_quantity', 'c.product_order_quantity_value', 'c.service_order_quantity', 'c.service_order_quantity_value','c.total_order_quantity_value', 'c.total_order_quantity')
            ->where('status', MarketEmployeePlan::DA_DUYET)
            ->where('e.company_id', $company_id)
            ->where('e.year', $year)
            ->get();


        foreach ($objects as $o) {
            $provinceIdDep = [];
            $customerDep = [];
            $customerCommonDep = [];
            $customerNewsDep = [];
            $emp = $emps->where('market_department_plan_id', $o->id)->values();
            $o->months = $emp;
            foreach ($o->months as $pr) {
                $province = $provinces->where('market_department_plan_id', $pr->market_department_plan_id)
                    ->where('month', $pr->month)
                    ->values();
                $pr->provinces = $province;
                foreach ($pr->provinces as $cu) {
                    $provinceId[] = $cu->province_id;
                    $provinceIdDep[] = $cu->province_id;
                    $customers = new Collection();
                    $customer_ary = $customer_obj->where('market_department_plan_id', $cu->market_department_plan_id)
                        ->where('month', $cu->month)
                        ->where('province_id', $cu->province_id)
                        ->values()
                        ->toArray();
                    foreach ($customer_ary as $c) {
                        if ($c['customer_contract'] ?? '') {
                            $co = $customers->where('customer_name', $c['customer_name'])
                                ->where('customer_contract', $c['customer_contract'])
                                ->first();
                        } else {
                            $co = $customers->where('customer_name', $c['customer_name'])
                                ->first();
                        }

                        if ($c['customer_id'] ?? '') {
                            // Tính khách cho phòng ban
                            $customerDep[] = $c['customer_id'];
                            $customer[] =  $c['customer_id'];
                            if ( !($c['customer_contract'] ?? '')) {
                                $customerCommonDep[] = $c['customer_id'];
                                $customerCommon[] = $c['customer_id'];
                            }
                        } else {
                            $customerDep[] = $c['customer_name'];
                            $customer[] = $c['customer_name'];
                            $customerNews[] = $c['customer_name'];
                            $customerNewsDep[] = $c['customer_name'];
                        }

                        if ($co) {
                            $market_employee_plan_customer_id = [$c['id']];
                            $merged_market_employee_plan_customer_id = array_unique(array_merge($co['market_employee_plan_customer_id'] ?? [], $market_employee_plan_customer_id));
                            $co['market_employee_plan_customer_id'] = array_values($merged_market_employee_plan_customer_id);
                            $co['product_order_quantity'] += $c['product_order_quantity'];
                            $co['product_order_quantity_value'] += $c['product_order_quantity_value'];
                            $co['service_order_quantity'] += $c['service_order_quantity'];
                            $co['service_order_quantity_value'] += $c['service_order_quantity_value'];
                            $co['total_order_quantity_value'] += $c['total_order_quantity_value'];
                            $co['total_order_quantity'] += $c['total_order_quantity'];
                        } else {
                            $market_employee_plan_customer_id = [$c['id']];
                            $c['market_employee_plan_customer_id'] = $market_employee_plan_customer_id;
                            $customers->push(collect($c));
                        }
                    }
                    $cu->customers = $customers;
                }
            }
            $o->number_province = count(array_unique($provinceIdDep) ?? []);
            $o->sum_number_customer = count(array_unique($customerDep) ?? []);
            $o->sum_number_customer_common = count(array_unique($customerCommonDep) ?? []);
            $o->sum_number_customer_new = count(array_unique($customerNewsDep) ?? []);
        }
        $objects->total_number_province = count(array_unique($provinceId) ?? []);
        $objects->sum_total_number_customer = count(array_unique($customer) ?? []);
        $objects->sum_total_number_customer_common = count(array_unique($customerCommon) ?? []);
        $objects->sum_total_number_customer_new = count(array_unique($customerNews) ?? []);
		return $objects;
    }

    public static function getDataForEdit($id) {
        $object = self::where('id', $id)
            ->with([
                'markets' => function($q) {
                    $q->select('*', DB::raw('(CASE WHEN employee_id IS NOT NULL THEN 1 ELSE 0 END) as flag'))
                        ->with([
                            'months' => function($q1) {
                                $q1->with(['provinces' => function ($q2) {
                                    $q2->with(['customers', 'province']);
                                    },
                                ])
                                ->orderBy('month', 'asc');
                            }
                    ]);
                },
                'employee_create'=> withInfo(true),
                'department'
            ])
            ->first();
        foreach ($object->markets as $k => $o) {
            if ($o->employee_id) {
                $o->fullname = $o->employee_create->fullname;
            }
        }
		return $object;
    }

    public static function searchByFilter($request) {
        $select = ['sd.id', 'sd.code','sd.status', 'sd.year', 'department_id', 'sd.created_by',  'sd.total_order_quantity', 'sd.total_order_quantity_value', 'sd.created_at', 'sd.approved_by','sd.approved_time', 'sd.employee_id', 'sd.market_company_plan_id'];
        $result = self::from('market_department_plans as sd')
            ->with([
                'department',
                'approve_created',
                'employee_create'=> withInfo(true),
            ]);
        if ($request->_type == 'for-approved') {
            $result->where('status', MarketDepartmentPlan::CHO_DUYET)
                ->where(function ($sql) {
                if (auth()->user()->hasRole('Super Admin')) {
                    $sql->orWhere(function ($q) {
                        $q->where('company_id', auth()->user()->info->company_id);
                    });
                }
                $sql->orWhere(function ($q) {
                    $q->where('company_id', auth()->user()->info->company_id);
                });
            });
        } else {
            if (auth()->user()->can('Xem danh sách lập kế hoạch thị trường theo tổng công ty')) {
            } else if (auth()->user()->can('Xem danh sách lập kế hoạch thị trường theo công ty')) {
                $result->where('company_id', auth()->user()->info->company_id);
            } else if (auth()->user()->can('Xem danh sách lập kế hoạch thị trường theo phòng ban')) {
                $department_ids = EmployeeManageDepartment::query()
                    ->join('departments', 'departments.id', '=', 'employee_manage_departments.department_id')
                    ->where('employee_manage_departments.employee_id', auth()->user()->id)
                    ->where('employee_manage_departments.company_id', auth()->user()->info->company_id)->pluck('department_id')->toArray();
                $result->whereIn('department_id', $department_ids);
            } else $result = $result->where('created_by', Auth::user()->id);
            $result->where(function ($query) {
                $query->where('status', '<>', 1)
                    ->orWhere(function ($subquery) {
                        $subquery->where('status', 1)
                                ->where('created_by', Auth::user()->id);
                 });
            });
        }
        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->year)) {
            $result = $result->where('year', $request->year);
        }

        if (strlen($request->status) > 0) {
            $result = $result->where('status', $request->status);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        if (!empty($request->company)) {
            $result = $result->where('company_id', $request->company);
        }

        if (!empty($request->department)) {
            $result = $result->where('department_id', $request->department);
        }

        if (!empty($request->approved_by)) {
            $result = $result->where('approved_by', $request->approved_by);
        }

        if (!empty($request->employee_id)) {
            $result = $result->where('employee_id', $request->employee_id);
        }

        return $result->select($select);
    }

    public function canEdit() {
        return $this->status == 1 && $this->created_by == auth()->user()->id;
    }

    public function canApprove() {
        if ($this->status == 2 && Auth::user()->can('Duyệt kế hoạch phát triển thị trường phòng')) return true;
        if ($this->status == 2 && auth()->user()->hasRole('Super Admin')) return true;
        return false;
    }

    public function canCancelApprove() {
        return $this->status == 3 && $this->approved_by == auth()->user()->id && Auth::user()->can('Duyệt kế hoạch phát triển thị trường phòng');
    }

    public function canView() {
        if (Auth::user()->hasRole('Super Admin')) return true;
        if ($this->created_by == Auth::user()->id) return true;
        if (Auth::user()->id == $this->approver_id) return true;
        if (Auth::user()->id == $this->department_approver_id) return true;
        if (Auth::user()->can('Xem danh sách lập kế hoạch thị trường theo phòng ban') && Auth::user()->info->department_id == $this->department_id) return true;
        if (Auth::user()->can('Xem danh sách lập kế hoạch thị trường theo công ty') && Auth::user()->info->company_id == $this->company_id) return true;
        if (Auth::user()->can('Xem danh sách lập kế hoạch thị trường theo tổng công ty')) return true;
        if ($this->canApprove()) return true;
        return false;
    }

    public function getDetailMarket($request)
    {
        $json = new stdClass();
        $json->success = true;
        // Tạo mảng mới để lưu kết quả
        $newArray = [];
        $collection = collect($request->departments);
        $provinces = Province::query()->select('id', 'name')->where('status', 1)->get()->toArray();
        $provinces_col = collect($provinces);
        // Lặp qua từng phần tử trong mảng $array['sales']
        $collection->each(function ($sale) use (&$newArray, $provinces_col) {
            // Lặp qua từng tháng của bán hàng
            collect($sale['months'])->each(function ($month) use (&$newArray, $sale, $provinces_col) {
                if ($month['provinces'] ?? '') {
                     // Lặp qua từng tỉnh trong tháng
                    collect($month['provinces'])->each(function ($province) use (&$newArray, $sale, $month, $provinces_col) {
                        $provinceId = $province['province_id'] ?? '';
                        if ($provinceId) {
                            $provice_name = $provinces_col->where('id', $provinceId)->first();
                            // Kiểm tra xem tỉnh đã tồn tại trong mảng mới chưa
                            if (!isset($newArray[$provinceId])) {
                                $newArray[$provinceId] = [
                                    'province_id' => $provinceId,
                                    'province_name' => $provice_name['name'] ?? '',
                                    'months' => [],
                                    'totals' => [
                                        'product_order_quantity' => 0,
                                        'product_order_quantity_value' => 0,
                                        'service_order_quantity' => 0,
                                        'service_order_quantity_value' => 0,
                                        "total_order_quantity" => "0",
                                        "total_order_quantity_value" => "0",
                                        'customer_names' => []
                                    ],
                                ];
                            }

                            $monthNumber = (int)$month['month'];

                            // Kiểm tra xem tháng đã tồn tại trong mảng mới chưa
                            if (!isset($newArray[$provinceId]['months'][$monthNumber])) {
                                $newArray[$provinceId]['months'][$monthNumber] = [
                                    'month' => $monthNumber,
                                    'product_order_quantity' => 0,
                                    'product_order_quantity_value' => 0,
                                    'service_order_quantity' => 0,
                                    'service_order_quantity_value' => 0,
                                    "total_order_quantity" => "0",
                                    "total_order_quantity_value" => "0",
                                    'employee_ids' => [],
                                    'customer_names' => []
                                ];
                            }

                            // Tính tổng order_quantity và order_quantity_value theo province_id và month
                            $product_order_quantity = (int)$province['product_order_quantity'];
                            $product_order_quantity_value = (int)$province['product_order_quantity_value'];
                            $service_order_quantity = (int)$province['service_order_quantity'];
                            $service_order_quantity_value = (int)$province['service_order_quantity_value'];
                            $total_order_quantity = $product_order_quantity + $service_order_quantity;
                            $total_order_quantity_value = (int)$product_order_quantity_value + (int) $service_order_quantity_value;
                            $customerNames = [];

                            // Kiểm tra xem có tồn tại customers không
                            if (isset($province['customers'])) {
                                collect($province['customers'])->each(function ($customer) use (&$newArray, $provinceId, $monthNumber, &$customerNames) {
                                    if ($customer['customer_id'] ?? '') {
                                        // Kiểm tra xem customer_id đã tồn tại trong mảng mới chưa
                                        if (!in_array($customer['customer_id'], $customerNames)) {
                                            $customerNames[] = $customer['customer_id'];
                                        }
                                    }
                                });
                            }

                            $newArray[$provinceId]['totals']['product_order_quantity'] += $product_order_quantity;
                            $newArray[$provinceId]['totals']['product_order_quantity_value'] += $product_order_quantity_value;
                            $newArray[$provinceId]['totals']['service_order_quantity'] += $service_order_quantity;
                            $newArray[$provinceId]['totals']['service_order_quantity_value'] += $service_order_quantity_value;
                            $newArray[$provinceId]['totals']['total_order_quantity'] += $total_order_quantity;
                            $newArray[$provinceId]['totals']['total_order_quantity_value'] += $total_order_quantity_value;
                            $newArray[$provinceId]['totals']['customer_names'] = array_unique(array_merge($newArray[$provinceId]['totals']['customer_names'], $customerNames));
                            $newArray[$provinceId]['totals']['customer_names'] = array_values($newArray[$provinceId]['totals']['customer_names']);
                            $newArray[$provinceId]['months'][$monthNumber]['product_order_quantity'] += $product_order_quantity;
                            $newArray[$provinceId]['months'][$monthNumber]['product_order_quantity_value'] += $product_order_quantity_value;
                            $newArray[$provinceId]['months'][$monthNumber]['service_order_quantity'] += $service_order_quantity;
                            $newArray[$provinceId]['months'][$monthNumber]['service_order_quantity_value'] += $service_order_quantity_value;

                            $newArray[$provinceId]['months'][$monthNumber]['total_order_quantity'] += $total_order_quantity;
                            $newArray[$provinceId]['months'][$monthNumber]['total_order_quantity_value'] += $total_order_quantity_value;
                            $newArray[$provinceId]['months'][$monthNumber]['customer_names'] = array_unique(array_merge($newArray[$provinceId]['months'][$monthNumber]['customer_names'], $customerNames));
                            $newArray[$provinceId]['months'][$monthNumber]['customer_names'] = array_values($newArray[$provinceId]['months'][$monthNumber]['customer_names']);

                            $employeeId = $sale['employee_id'] ?? $sale['fullname'];

                            // Kiểm tra xem employee_id đã tồn tại trong mảng mới chưa
                            if (!isset($newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId])) {
                                $employeeObj = Employee::where('status', 1)
                                    ->select(['id', 'employee_info_id'])
                                    ->where('id', $employeeId)
                                    ->with([
                                        'info' => function($q) {
                                            $q->select(['id', 'fullname', 'department_id'])
                                                ->with([
                                                    'department' => function($q1) {
                                                        $q1->select(['id', 'name', 'code']);
                                                    }
                                                ]);
                                        },
                                    ])
                                    ->first();
                                $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId] = [
                                    'fullname' => ($employeeObj) ? $employeeObj->info->fullname : $sale['fullname'],
                                    'product_order_quantity' => 0,
                                    'product_order_quantity_value' => 0,
                                    'service_order_quantity' => 0,
                                    'service_order_quantity_value' => 0,
                                    'total_order_quantity' => 0,
                                    'total_order_quantity_value' => 0,
                                    'customer_names' => []
                                ];
                            }

                            $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['product_order_quantity'] += $product_order_quantity;
                            $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['product_order_quantity_value'] += $product_order_quantity_value;
                            $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['service_order_quantity'] += $service_order_quantity;
                            $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['service_order_quantity_value'] += $service_order_quantity_value;
                            $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['total_order_quantity'] += $total_order_quantity;
                            $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['total_order_quantity_value'] += $total_order_quantity_value;
                            $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['customer_names'] = array_unique(array_merge($newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['customer_names'], $customerNames));

                            $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['customer_names'] = array_values($newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['customer_names']);
                        }
                    });
                }
            });
        });
        if ($request->id) {
            $object = MarketDepartmentPlan::with(['department'])->where('id', $request->id)->first();
            $department_name = $object->department->name;
        } else {
            $query = Department::select('name')->where('id', $request->department_id)->first();
            $department_name = $query->name;
        }
        $summary = [];
        $product_order_quantity = 0;
        $product_order_quantity_value = 0;
        $service_order_quantity = 0;
        $service_order_quantity_value = 0;
        $total_order_quantity = 0;
        $total_order_quantity_value = 0;
        $customer_names_total = 0;
        foreach ($newArray as $ary) {
            $product_order_quantity += $ary['totals']['product_order_quantity'];
            $product_order_quantity_value += $ary['totals']['product_order_quantity_value'];
            $service_order_quantity += $ary['totals']['service_order_quantity'];
            $service_order_quantity_value += $ary['totals']['service_order_quantity_value'];
            $total_order_quantity += $ary['totals']['total_order_quantity'];
            $total_order_quantity_value += $ary['totals']['total_order_quantity_value'];
            $customer_names_total += count($ary['totals']['customer_names']) ?? 0;
        }
        $summary['department_name'] = $department_name;
        $summary['product_order_quantity'] = $product_order_quantity;
        $summary['product_order_quantity_value'] = $product_order_quantity_value;
        $summary['service_order_quantity'] = $service_order_quantity;
        $summary['service_order_quantity_value'] = $service_order_quantity_value;
        $summary['total_order_quantity'] = $total_order_quantity;
        $summary['total_order_quantity_value'] = $total_order_quantity_value;
        $summary['customer_names_total'] = $customer_names_total;
        $json->data = $newArray;
        $json->summary = $summary;
        return $json;
    }

    public function getDetailMarketTabMonth($request)
    {
        $json = new stdClass();
        $json->success = true;
        // Tạo mảng mới để lưu kết quả
        $newArray = [];
        $collection = collect($request->departments);
        $provinces = Province::query()->select('id', 'name')->where('status', 1)->get()->toArray();
        $provinces_col = collect($provinces);
        // Lặp qua từng phần tử trong mảng $array['sales']
        $collection->each(function ($sale) use (&$newArray, $provinces_col) {
            // Lặp qua từng tháng của bán hàng
            collect($sale['months'])->each(function ($month) use (&$newArray, $sale, $provinces_col) {
                $monthNumber = (int)$month['month'];
                // Kiểm tra xem tháng đã tồn tại trong mảng mới chưa
                if (!isset($newArray[$monthNumber])) {
                    $newArray[$monthNumber] = [
                        'month' => $monthNumber,
                        'product_order_quantity' => 0,
                        'product_order_quantity_value' => 0,
                        'service_order_quantity' => 0,
                        'service_order_quantity_value' => 0,
                        "total_order_quantity" => "0",
                        "total_order_quantity_value" => "0",
                        'customer_names' => [],
                        'provinces' => [],
                    ];
                }
                if ($month['provinces'] ?? '') {
                    // Lặp qua từng tỉnh trong tháng
                    collect($month['provinces'])->each(function ($province) use (&$newArray, $sale, $monthNumber, $provinces_col) {
                        $provinceId = $province['province_id'] ?? '';
                        if ($provinceId) {
                            $provice_name = $provinces_col->where('id', $provinceId)->first();
                            // Kiểm tra xem tỉnh đã tồn tại trong mảng mới chưa
                            if (!isset($newArray[$monthNumber]['provinces'][$provinceId])) {
                                $newArray[$monthNumber]['provinces'][$provinceId] = [
                                    'province_id' => $provinceId,
                                    'province_name' => $provice_name['name'] ?? '',
                                    'product_order_quantity' => 0,
                                    'product_order_quantity_value' => 0,
                                    'service_order_quantity' => 0,
                                    'service_order_quantity_value' => 0,
                                    "total_order_quantity" => "0",
                                    "total_order_quantity_value" => "0",
                                    'employee_ids' => [],
                                    'customer_names' => []
                                ];
                            }

                            // Tính tổng order_quantity và order_quantity_value theo province_id và month
                            $product_order_quantity = (int)$province['product_order_quantity'];
                            $product_order_quantity_value = (int)$province['product_order_quantity_value'];
                            $service_order_quantity = (int)$province['service_order_quantity'];
                            $service_order_quantity_value = (int)$province['service_order_quantity_value'];
                            $total_order_quantity = $product_order_quantity + $service_order_quantity;
                            $total_order_quantity_value = (int)$product_order_quantity_value + (int) $service_order_quantity_value;
                            $customerNames = [];

                            // Kiểm tra xem có tồn tại customers không
                            if (isset($province['customers'])) {
                                collect($province['customers'])->each(function ($customer) use (&$newArray, $provinceId, $monthNumber, &$customerNames) {
                                    if ($customer['customer_id'] ?? '') {
                                        // Kiểm tra xem customer_id đã tồn tại trong mảng mới chưa
                                        if (!in_array($customer['customer_id'], $customerNames)) {
                                            $customerNames[] = $customer['customer_id'];
                                        }
                                    }
                                });
                            }

                            $newArray[$monthNumber]['provinces'][$provinceId]['product_order_quantity'] += $product_order_quantity;
                            $newArray[$monthNumber]['provinces'][$provinceId]['product_order_quantity_value'] += $product_order_quantity_value;
                            $newArray[$monthNumber]['provinces'][$provinceId]['service_order_quantity'] += $service_order_quantity;
                            $newArray[$monthNumber]['provinces'][$provinceId]['service_order_quantity_value'] += $service_order_quantity_value;
                            $newArray[$monthNumber]['provinces'][$provinceId]['total_order_quantity'] += $total_order_quantity;
                            $newArray[$monthNumber]['provinces'][$provinceId]['total_order_quantity_value'] += $total_order_quantity_value;
                            $newArray[$monthNumber]['provinces'][$provinceId]['customer_names'] = array_unique(array_merge($newArray[$monthNumber]['provinces'][$provinceId]['customer_names'], $customerNames));

                            $newArray[$monthNumber]['provinces'][$provinceId]['customer_names'] = array_values($newArray[$monthNumber]['provinces'][$provinceId]['customer_names']);

                            $newArray[$monthNumber]['product_order_quantity'] += $product_order_quantity;
                            $newArray[$monthNumber]['product_order_quantity_value'] += $product_order_quantity_value;
                            $newArray[$monthNumber]['service_order_quantity'] += $service_order_quantity;
                            $newArray[$monthNumber]['service_order_quantity_value'] += $service_order_quantity_value;
                            $newArray[$monthNumber]['total_order_quantity'] += $total_order_quantity;
                            $newArray[$monthNumber]['total_order_quantity_value'] += $total_order_quantity_value;
                            $newArray[$monthNumber]['customer_names'] = array_unique(array_merge($newArray[$monthNumber]['customer_names'], $customerNames));
                            $newArray[$monthNumber]['customer_names'] = array_values($newArray[$monthNumber]['customer_names']);

                            $newArray[$monthNumber]['customer_names'] = array_values($newArray[$monthNumber]['customer_names']);

                            $employeeId = $sale['employee_id'] ?? $sale['fullname'];

                            // Kiểm tra xem employee_id đã tồn tại trong mảng mới chưa
                            if (!isset($newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId])) {
                                $employeeObj = Employee::where('status', 1)
                                    ->select(['id', 'employee_info_id'])
                                    ->where('id', $employeeId)
                                    ->with([
                                        'info' => function ($q) {
                                            $q->select(['id', 'fullname', 'department_id'])
                                                ->with([
                                                    'department' => function ($q1) {
                                                        $q1->select(['id', 'name', 'code']);
                                                    }
                                                ]);
                                        },
                                    ])
                                    ->first();
                                $newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId] = [
                                    'fullname' => ($employeeObj) ? $employeeObj->info->fullname : $sale['fullname'],
                                    'product_order_quantity' => 0,
                                    'product_order_quantity_value' => 0,
                                    'service_order_quantity' => 0,
                                    'service_order_quantity_value' => 0,
                                    'total_order_quantity' => 0,
                                    'total_order_quantity_value' => 0,
                                    'customer_names' => []
                                ];
                            }

                            $newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['product_order_quantity'] += $product_order_quantity;
                            $newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['product_order_quantity_value'] += $product_order_quantity_value;
                            $newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['service_order_quantity'] += $service_order_quantity;
                            $newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['service_order_quantity_value'] += $service_order_quantity_value;
                            $newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['total_order_quantity'] += $total_order_quantity;
                            $newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['total_order_quantity_value'] += $total_order_quantity_value;
                            $newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['customer_names'] = array_unique(array_merge($newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['customer_names'], $customerNames));
                            $newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['customer_names'] = array_values($newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['customer_names']);
                        }
                    });
                }

            });
        });
        if ($request->id) {
            $object = MarketDepartmentPlan::with(['department'])->where('id', $request->id)->first();
            $department_name = $object->department->name;
        } else {
            $query = Department::select('name')->where('id', $request->department_id)->first();
            $department_name = $query->name;
        }
        $summary = [];
        $product_order_quantity = 0;
        $product_order_quantity_value = 0;
        $service_order_quantity = 0;
        $service_order_quantity_value = 0;
        $total_order_quantity = 0;
        $total_order_quantity_value = 0;
        $customer_names_total = 0;
        foreach ($newArray as $ary) {
            $product_order_quantity += $ary['product_order_quantity'];
            $product_order_quantity_value += $ary['product_order_quantity_value'];
            $service_order_quantity += $ary['service_order_quantity'];
            $service_order_quantity_value += $ary['service_order_quantity_value'];
            $total_order_quantity += $ary['total_order_quantity'];
            $total_order_quantity_value += $ary['total_order_quantity_value'];
            $customer_names_total += count($ary['customer_names']) ?? 0;
        }
        $summary['department_name'] = $department_name;
        $summary['product_order_quantity'] = $product_order_quantity;
        $summary['product_order_quantity_value'] = $product_order_quantity_value;
        $summary['service_order_quantity'] = $service_order_quantity;
        $summary['service_order_quantity_value'] = $service_order_quantity_value;
        $summary['total_order_quantity'] = $total_order_quantity;
        $summary['total_order_quantity_value'] = $total_order_quantity_value;
        $summary['customer_names_total'] = $customer_names_total;
        $json->data = $newArray;
        $json->summary = $summary;

        return $json;
    }

    public static function getListTableAttribute($objects) {
        $data = '';

        foreach ($objects as $index => $object) {
            $data = $data.'<tr>';
            $data = $data.'<td style="border: 1px solid black; text-align: center;">'.($index + 1).'</td>';
            $data = $data.'<td style="border: 1px solid black">'.($object->code).'</td>';
            $data = $data.'<td style="border: 1px solid black; text-align: right">'.($object->year).'</td>';
            $data = $data.'<td style="border: 1px solid black">'.($object->department->name).'</td>';
            $data = $data.'<td style="border: 1px solid black; text-align: right">'.formatCurrency($object->total_order_quantity).'</td>';
            $data = $data.'<td style="border: 1px solid black; text-align: right">'.formatCurrency($object->total_order_quantity_value).'</td>';
            $data = $data.'<td style="border: 1px solid black; text-align: right">'.(Carbon::parse($object->created_at)->format('d/m/Y')).'</td>';
            $data = $data.'<td style="border: 1px solid black">'.($object->approved_by ? $object->approve_created->fullname : '').'</td>';
            $data = $data.'<td style="border: 1px solid black; text-align: right">'.($object->approved_time ? Carbon::parse($object->approved_time)->format('d/m/Y') : '').'</td>';
            $data = $data.'</tr>';
        }

        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 70px"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 230px"><b>Số phiếu</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Năm</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 230px"><b>Phòng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>SL báo giá</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 180px"><b>Giá trị báo giá</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Ngày lập</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 180px"><b>Người duyệt</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Ngày duyệt</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '
            </tbody>
        </table>';
        return $result;

    }

    public static function getPrintDataAttribute($object, $request)
    {
        $result = [];
        $type = $request->print_type;
        if ($type == 'detail' || $type == 'total') {
            $result['SO_PHIEU'] = $object->code;
            $result['NAM'] = $object->year;
            $result['PHONG_BAN'] = $object->department->name;
            $result['NGAY_LAP'] = Carbon::parse($object->created_at)->format('d/m/Y');

        } else if($type == 'province' || $type == 'month') {
            $result['SO_PHIEU'] = $object->summary['code'];
            $result['NAM'] = $object->summary['year'];
            $result['PHONG_BAN'] = $object->summary['department_name'];
            $result['NGAY_LAP'] = Carbon::parse($object->summary['created_at'])->format('d/m/Y');

        }
        $result['CHI_TIET'] = (new MarketDepartmentPlan())->getProductTableAttribute($object, $type, $request);

        return $result;
    }

    public function getProductTableAttribute($object, $type, $request) {
        $data = '';
        if ($type == 'detail' || $type == 'total') {
            foreach ($object->markets as $key => $item) {
            $number_customer = $item->months->reduce(function ($acc, $cur) {
                return $cur->provinces->reduce(function ($acc1, $cur1) {
                    return $cur1->customers->reduce(function ($acc2, $cur2) {
                        if (isset($cur2['customer_id'])) {
                            return $acc2 + 1;
                        }
                        return $acc2;
                    }, $acc1);
                }, $acc);
            }, 0);
            $number_new_customer = $item->months->reduce(function ($acc, $cur) {
                return $cur->provinces->reduce(function ($acc1, $cur1) {
                    return $cur1->customers->reduce(function ($acc2, $cur2) {
                        if ($cur2['customer_id'] == null) {
                            return $acc2 + 1;
                        }
                        return $acc2;
                    }, $acc1);
                }, $acc);
            }, 0);
            $number_common_customer = $item->months->reduce(function ($acc, $cur) {
                return $cur->provinces->reduce(function ($acc1, $cur1) {
                    return $cur1->customers->reduce(function ($acc2, $cur2) {
                        if (isset($cur2['customer_id']) && $cur2['customer_contract'] == null) {
                            return $acc2 + 1;
                        }
                        return $acc2;
                    }, $acc1);
                }, $acc);
            }, 0);

            $uniqueProvinceIds = [];
            $number_province = $item->months->reduce(function ($acc, $cur) use (&$uniqueProvinceIds) {
                return $cur->provinces->reduce(function ($acc1, $cur1) use (&$uniqueProvinceIds) {
                    if (isset($cur1['province_id']) && !in_array($cur1['province_id'], $uniqueProvinceIds)) {
                        $uniqueProvinceIds[] = $cur1['province_id'];
                        return $acc1 + 1;
                    }
                    return $acc1;
                }, $acc);
            }, 0);
            if ($type == 'total') {
                $data = $data.'<tr>';
                $data = $data.'<td class="v-align-middle text-center; border: 1px solid black;">'.($key + 1).'</td>';
                $data = $data.'<td style="border: 1px solid black;" colspan="5">'. $item['fullname'] .' - '. formatCurrency($number_province) .' thị trường - '. formatCurrency($number_customer) .' khách - '. formatCurrency($number_new_customer) .' khách mới khai thác - '. formatCurrency($number_common_customer) .' khách hàng chung</td>';
                $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($item['product_order_quantity'] != 0 ? formatCurrency($item['product_order_quantity']) : '').'</td>';
                $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($item['product_order_quantity_value'] != 0 ? formatCurrency($item['product_order_quantity_value']) : '').'</td>';
                $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($item['service_order_quantity'] != 0 ? formatCurrency($item['service_order_quantity']) : '').'</td>';
                $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($item['service_order_quantity_value'] != 0 ? formatCurrency($item['service_order_quantity_value']) : '').'</td>';
                $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($item['total_order_quantity'] != 0 ? formatCurrency($item['total_order_quantity']) : '').'</td>';
                $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($item['total_order_quantity_value'] != 0 ? formatCurrency($item['total_order_quantity_value']) : '').'</td>';
                $data = $data.'</tr>';
            }
            if ($type == 'detail') {
                $data = $data.'<tr>';
                $data = $data.'<td class="v-align-middle text-center; border: 1px solid black;"><b>'.($key + 1).'</b></td>';
                $data = $data.'<td style="border: 1px solid black;" colspan="5"><b>'. $item['fullname'] .' - '. formatCurrency($number_province) .' thị trường - '. formatCurrency($number_customer) .' khách - '. formatCurrency($number_new_customer) .' khách mới khai thác - '. formatCurrency($number_common_customer) .' khách hàng chung</b></td>';
                $data = $data.'<td style="text-align: right; border: 1px solid black;" ><b>'.($item['product_order_quantity'] != 0 ? formatCurrency($item['product_order_quantity']) : '').'</b></td>';
                $data = $data.'<td style="text-align: right; border: 1px solid black;" ><b>'.($item['product_order_quantity_value'] != 0 ? formatCurrency($item['product_order_quantity_value']) : '').'</b></td>';
                $data = $data.'<td style="text-align: right; border: 1px solid black;" ><b>'.($item['service_order_quantity'] != 0 ? formatCurrency($item['service_order_quantity']) : '').'</b></td>';
                $data = $data.'<td style="text-align: right; border: 1px solid black;" ><b>'.($item['service_order_quantity_value'] != 0 ? formatCurrency($item['service_order_quantity_value']) : '').'</b></td>';
                $data = $data.'<td style="text-align: right; border: 1px solid black;" ><b>'.($item['total_order_quantity'] != 0 ? formatCurrency($item['total_order_quantity']) : '').'</b></td>';
                $data = $data.'<td style="text-align: right; border: 1px solid black;" ><b>'.($item['total_order_quantity_value'] != 0 ? formatCurrency($item['total_order_quantity_value']) : '').'</b></td>';
                $data = $data.'</tr>';
                foreach ($item->months as $index => $month) {
                    $rowspan = $month->provinces->reduce(function ($acc, $cur) {
                        return $acc + count($cur->customers);
                    }, 0);
                    $province_shift = $month->provinces->shift();
                    $rowspan_province = count($province_shift->customers);
                    $customer_shift = $province_shift->customers->shift();
                    $customer_type = '';
                    if (isset($customer_shift['customer_id']) && $customer_shift['customer_contract'] == null) {
                        $customer_type = 'Khách hàng chung';
                    } else if ($customer_shift['customer_contract'] != null) {
                        $customer_type = 'Đang theo dõi';
                    } else {
                        $customer_type = 'Mới khai thác';
                    }

                    $data = $data.'<tr>';
                    $data = $data.'<td class="v-align-middle text-center; border: 1px solid black;" rowspan="'.$rowspan.'">'.($key + 1).'.'.($index + 1).'</td>';
                    $data = $data.'<td class="v-align-middle" style="border: 1px solid black; white-space: nowrap;" rowspan="'.$rowspan.'"> Tháng '.$month['month'].'<br><span style="color: #3498db">('.$rowspan.' khách)</span></td>';
                    $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" rowspan="'.$rowspan_province.'">'.$province_shift['province_name'].'<br><span style="color: #3498db">('.$rowspan_province.' khách)</span></td>';
                    $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer_shift['customer_code'].' - '.$customer_shift['customer_name'].'</td>';
                    $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer_shift['customer_contract'].'</td>';
                    $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer_type.'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($customer_shift['product_order_quantity'] != 0 ? formatCurrency($customer_shift['product_order_quantity']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($customer_shift['product_order_quantity_value'] != 0 ? formatCurrency($customer_shift['product_order_quantity_value']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($customer_shift['service_order_quantity'] != 0 ? formatCurrency($customer_shift['service_order_quantity']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($customer_shift['service_order_quantity_value'] != 0 ? formatCurrency($customer_shift['service_order_quantity_value']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;" rowspan="'.$rowspan.'">'.($customer_shift['total_order_quantity'] != 0 ? formatCurrency($month['total_order_quantity']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;" rowspan="'.$rowspan.'">'.($customer_shift['total_order_quantity_value'] != 0 ? formatCurrency($month['total_order_quantity_value']) : '').'</td>';
                    $data = $data.'</tr>';
                    foreach ($province_shift->customers as $customer) {
                        if (isset($customer['customer_id']) && $customer['customer_contract'] == null) {
                            $customer_type = 'Khách hàng chung';
                        } else if ($customer['customer_contract'] != null) {
                            $customer_type = 'Đang theo dõi';
                        } else {
                            $customer_type = 'Mới khai thác';
                        }
                        $data = $data.'<tr>';
                        $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer['customer_code'].' - '.$customer['customer_name'].'</td>';
                        $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer['customer_contract'].'</td>';
                        $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer_type.'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($customer['product_order_quantity'] != 0 ? formatCurrency($customer['product_order_quantity']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($customer['product_order_quantity_value'] != 0 ? formatCurrency($customer['product_order_quantity_value']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($customer['service_order_quantity'] != 0 ? formatCurrency($customer['service_order_quantity']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($customer['service_order_quantity_value'] != 0 ? formatCurrency($customer['service_order_quantity_value']) : '').'</td>';
                        $data = $data.'</tr>';
                    }
                    foreach ($month->provinces as $province) {
                        $rowspan_province = count($province->customers);
                        $customer_shift = $province->customers->shift();
                        if (isset($customer_shift['customer_id']) && $customer_shift['customer_contract'] == null) {
                            $customer_type = 'Khách hàng chung';
                        } else if ($customer_shift['customer_contract'] != null) {
                            $customer_type = 'Đang theo dõi';
                        } else {
                            $customer_type = 'Mới khai thác';
                        }
                        $data = $data.'<tr>';
                        $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" rowspan="'.$rowspan_province.'">'.$province['province_name'].'<br><span style="color: #3498db">('.$rowspan_province.' khách)</span></td>';
                        $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer_shift['customer_code'].' - '.$customer_shift['customer_name'].'</td>';
                        $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer_shift['customer_contract'].'</td>';
                        $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer_type.'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($customer_shift['product_order_quantity'] != 0 ? formatCurrency($customer_shift['product_order_quantity']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($customer_shift['product_order_quantity_value'] != 0 ? formatCurrency($customer_shift['product_order_quantity_value']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($customer_shift['service_order_quantity'] != 0 ? formatCurrency($customer_shift['service_order_quantity']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($customer_shift['service_order_quantity_value'] != 0 ? formatCurrency($customer_shift['service_order_quantity_value']) : '').'</td>';
                        $data = $data.'</tr>';
                        foreach ($province->customers as $customer) {
                            if (isset($customer['customer_id']) && $customer['customer_contract'] == null) {
                                $customer_type = 'Khách hàng chung';
                            } else if ($customer['customer_contract'] != null) {
                                $customer_type = 'Đang theo dõi';
                            } else {
                                $customer_type = 'Mới khai thác';
                            }
                            $data = $data.'<tr>';
                            $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer['customer_code'].' - '.$customer['customer_name'].'</td>';
                            $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer['customer_contract'].'</td>';
                            $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer_type.'</td>';
                            $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($customer['product_order_quantity'] != 0 ? formatCurrency($customer['product_order_quantity']) : '').'</td>';
                            $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($customer['product_order_quantity_value'] != 0 ? formatCurrency($customer['product_order_quantity_value']) : '').'</td>';
                            $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($customer['service_order_quantity'] != 0 ? formatCurrency($customer['service_order_quantity']) : '').'</td>';
                            $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($customer['service_order_quantity_value'] != 0 ? formatCurrency($customer['service_order_quantity_value']) : '').'</td>';
                            $data = $data.'</tr>';
                        }
                    }
                }
            }
            }
            $totalUniqueProvinceIds = [];
            $total_number_province = $object->markets->reduce(function ($a, $c) use (&$totalUniqueProvinceIds) {
                return $c->months->reduce(function ($acc, $cur) use (&$totalUniqueProvinceIds) {
                    return $cur->provinces->reduce(function ($acc1, $cur1) use (&$totalUniqueProvinceIds) {
                        if (isset($cur1['province_id']) && !in_array($cur1['province_id'], $totalUniqueProvinceIds)) {
                            $totalUniqueProvinceIds[] = $cur1['province_id'];
                            return $acc1 + 1;
                        }
                        return $acc1;
                    }, $acc);
                }, $a);
            }, 0);
            $result = '<table style="width: 100%;">
                <thead>
                    <tr>
                        <td style="text-align: center; border: 1px solid black" rowspan="2"><b>STT</b></td>
                        <td style="text-align: center; border: 1px solid black" rowspan="2"><b>Tháng</b></td>
                        <td style="text-align: center; border: 1px solid black" rowspan="2"><b>Tỉnh/TP</b></td>
                        <td style="text-align: center; border: 1px solid black" rowspan="2"><b>Khách hàng</b></td>
                        <td style="text-align: center; border: 1px solid black" rowspan="2"><b>Người liên hệ</b></td>
                        <td style="text-align: center; border: 1px solid black" rowspan="2"><b>Phân loại khách</b></td>
                        <td style="text-align: center; border: 1px solid black" colspan="2"><b>Báo giá hàng hóa</b></td>
                        <td style="text-align: center; border: 1px solid black" colspan="2"><b>Báo giá dịch vụ</b></td>
                        <td style="text-align: center; border: 1px solid black" colspan="2"><b>Tổng cộng</b></td>
                    </tr>
                    <tr>
                        <td style="text-align: center; border: 1px solid black"><b>SL</b></td>
                        <td style="text-align: center; border: 1px solid black"><b>Giá trị</b></td>
                        <td style="text-align: center; border: 1px solid black"><b>SL</b></td>
                        <td style="text-align: center; border: 1px solid black"><b>Giá trị</b></td>
                        <td style="text-align: center; border: 1px solid black"><b>SL</b></td>
                        <td style="text-align: center; border: 1px solid black"><b>Giá trị</b></td>
                    </tr>
                    <tr>
                        <td style="text-align: center; border: 1px solid black;" colspan="6"><b>'.$object->department['name'].' - '. formatCurrency($object['number_employee_old']) .' nhân sự - '. formatCurrency($object['number_employee_new']) .' nhân sự mới - '. formatCurrency($total_number_province) .' thị trường - '. formatCurrency($object['number_customer_old']) .' khách - '. formatCurrency($object['number_customer_new']) .' khách mới khai thác - '. formatCurrency($object['number_customer_common']) .' khách hàng chung</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>'.($object['product_order_quantity'] != 0 ? formatCurrency($object['product_order_quantity']) : '').'</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>'.($object['product_order_quantity_value'] != 0 ? formatCurrency($object['product_order_quantity_value']) : '').'</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>'.($object['service_order_quantity'] != 0 ? formatCurrency($object['service_order_quantity']) : '').'</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>'.($object['service_order_quantity_value'] != 0 ? formatCurrency($object['service_order_quantity_value']) : '').'</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>'.($object['total_order_quantity'] != 0 ? formatCurrency($object['total_order_quantity']) : '').'</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>'.($object['total_order_quantity_value'] != 0 ? formatCurrency($object['total_order_quantity_value']) : '').'</b></td>
                    </tr>
                </thead>
                <tbody>'
                .$data.
                '
                </tbody>
            </table>';
        } else if($type == 'province' || $type == 'month') {
            if ($type == 'province') {
                ksort($object->data);
                $provinces = array_values($object->data);
                foreach ($provinces as $indexProvince => $province) {
                    $number_customer = count($province['totals']['customer_names']);
                    $data = $data.'<tr>';
                    $data = $data.'<td class="v-align-middle" style="border: 1px solid black;"><b>'.($indexProvince + 1).'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="border: 1px solid black; text-transform: uppercase;"><b>'.$province['province_name'].'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($number_customer != 0 ? formatCurrency($number_customer) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['totals']['product_order_quantity'] != 0 ? formatCurrency($province['totals']['product_order_quantity']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['totals']['product_order_quantity_value'] != 0 ? formatCurrency($province['totals']['product_order_quantity_value']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['totals']['service_order_quantity'] != 0 ? formatCurrency($province['totals']['service_order_quantity']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['totals']['service_order_quantity_value'] != 0 ? formatCurrency($province['totals']['service_order_quantity_value']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['totals']['total_order_quantity'] != 0 ? formatCurrency($province['totals']['total_order_quantity']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['totals']['total_order_quantity_value'] != 0 ? formatCurrency($province['totals']['total_order_quantity_value']) : '').'</b></td>';
                    $data = $data.'</tr>';
                    ksort($province['months']);
                    $months = array_values($province['months']);
                    foreach ($months as $indexMonth => $month) {
                        $number_customer_month = count($month['customer_names']);
                        if (!isset($request->expand)) {
                            $data = $data.'<tr>';
                            $data = $data.'<td class="v-align-middle" style="border: 1px solid black;">'.($indexProvince + 1).'.'.($indexMonth + 1).'</td>';
                            $data = $data.'<td class="v-align-middle" style="border: 1px solid black;"> Tháng '.$month['month'].'</td>';
                            $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($number_customer_month != 0 ? formatCurrency($number_customer_month) : '').'</td>';
                            $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['product_order_quantity'] != 0 ? formatCurrency($month['product_order_quantity']) : '').'</td>';
                            $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['product_order_quantity_value'] != 0 ? formatCurrency($month['product_order_quantity_value']) : '').'</td>';
                            $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['service_order_quantity'] != 0 ? formatCurrency($month['service_order_quantity']) : '').'</td>';
                            $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['service_order_quantity_value'] != 0 ? formatCurrency($month['service_order_quantity_value']) : '').'</td>';
                            $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['total_order_quantity'] != 0 ? formatCurrency($month['total_order_quantity']) : '').'</td>';
                            $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['total_order_quantity_value'] != 0 ? formatCurrency($month['total_order_quantity_value']) : '').'</td>';
                            $data = $data.'</tr>';
                        }
                        if (isset($request->expand) && $request->expand) {
                            $data = $data.'<tr>';
                            $data = $data.'<td class="v-align-middle" style="border: 1px solid black; font-style: italic;"><b>'.($indexProvince + 1).'.'.($indexMonth + 1).'</b></td>';
                            $data = $data.'<td class="v-align-middle" style="border: 1px solid black; font-style: italic;"><b> Tháng '.$month['month'].'</b></td>';
                            $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black; font-style: italic;"><b>'.($number_customer_month != 0 ? formatCurrency($number_customer_month) : '').'</b></td>';
                            $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black; font-style: italic;"><b>'.($month['product_order_quantity'] != 0 ? formatCurrency($month['product_order_quantity']) : '').'</b></td>';
                            $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black; font-style: italic;"><b>'.($month['product_order_quantity_value'] != 0 ? formatCurrency($month['product_order_quantity_value']) : '').'</b></td>';
                            $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black; font-style: italic;"><b>'.($month['service_order_quantity'] != 0 ? formatCurrency($month['service_order_quantity']) : '').'</b></td>';
                            $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black; font-style: italic;"><b>'.($month['service_order_quantity_value'] != 0 ? formatCurrency($month['service_order_quantity_value']) : '').'</b></td>';
                            $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black; font-style: italic;"><b>'.($month['total_order_quantity'] != 0 ? formatCurrency($month['total_order_quantity']) : '').'</b></td>';
                            $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black; font-style: italic;"><b>'.($month['total_order_quantity_value'] != 0 ? formatCurrency($month['total_order_quantity_value']) : '').'</b></td>';
                            $data = $data.'</tr>';

                            ksort($month['employee_ids']);
                            $employees = array_values($month['employee_ids']);
                            foreach ($employees as $indexEmployee => $employee) {
                                $number_customer_employee = count($employee['customer_names']);
                                $data = $data.'<tr>';
                                $data = $data.'<td class="v-align-middle" style="border: 1px solid black;">'.($indexProvince + 1).'.'.($indexMonth + 1).'.'.($indexEmployee + 1).'</td>';
                                $data = $data.'<td class="v-align-middle" style="border: 1px solid black;">'.$employee['fullname'].'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($number_customer_employee != 0 ? formatCurrency($number_customer_employee) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['product_order_quantity'] != 0 ? formatCurrency($employee['product_order_quantity']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['product_order_quantity_value'] != 0 ? formatCurrency($employee['product_order_quantity_value']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['service_order_quantity'] != 0 ? formatCurrency($employee['service_order_quantity']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['service_order_quantity_value'] != 0 ? formatCurrency($employee['service_order_quantity_value']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['total_order_quantity'] != 0 ? formatCurrency($employee['total_order_quantity']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['total_order_quantity_value'] != 0 ? formatCurrency($employee['total_order_quantity_value']) : '').'</td>';
                                $data = $data.'</tr>';
                            }
                        }
                    }
                }
            } else {
                ksort($object->data);
                $months = array_values($object->data);
                foreach ($months as $indexMonth => $month) {
                    $number_customer = count($month['customer_names']);
                    $data = $data.'<tr>';
                    $data = $data.'<td class="v-align-middle" style="border: 1px solid black;"><b>'.($indexMonth + 1).'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="border: 1px solid black; text-transform: uppercase;"><b> Tháng '.$month['month'].'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($number_customer != 0 ? formatCurrency($number_customer) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($month['product_order_quantity'] != 0 ? formatCurrency($month['product_order_quantity']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($month['product_order_quantity_value'] != 0 ? formatCurrency($month['product_order_quantity_value']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($month['service_order_quantity'] != 0 ? formatCurrency($month['service_order_quantity']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($month['service_order_quantity_value'] != 0 ? formatCurrency($month['service_order_quantity_value']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($month['total_order_quantity'] != 0 ? formatCurrency($month['total_order_quantity']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($month['total_order_quantity_value'] != 0 ? formatCurrency($month['total_order_quantity_value']) : '').'</b></td>';
                    $data = $data.'</tr>';
                    ksort($month['provinces']);
                    $provinces = array_values($month['provinces']);
                    foreach ($provinces as $indexProvince => $province) {
                        $number_customer_province = count($province['customer_names']);
                        if (!isset($request->expand)) {
                            $data = $data.'<tr>';
                            $data = $data.'<td class="v-align-middle" style="border: 1px solid black;">'.($indexMonth + 1).'.'.($indexProvince + 1).'</td>';
                            $data = $data.'<td class="v-align-middle" style="border: 1px solid black;">'.$province['province_name'].'</td>';
                            $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($number_customer_province != 0 ? formatCurrency($number_customer_province) : '').'</td>';
                            $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['product_order_quantity'] != 0 ? formatCurrency($province['product_order_quantity']) : '').'</td>';
                            $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['product_order_quantity_value'] != 0 ? formatCurrency($province['product_order_quantity_value']) : '').'</td>';
                            $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['service_order_quantity'] != 0 ? formatCurrency($province['service_order_quantity']) : '').'</td>';
                            $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['service_order_quantity_value'] != 0 ? formatCurrency($province['service_order_quantity_value']) : '').'</td>';
                            $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['total_order_quantity'] != 0 ? formatCurrency($province['total_order_quantity']) : '').'</td>';
                            $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['total_order_quantity_value'] != 0 ? formatCurrency($province['total_order_quantity_value']) : '').'</td>';
                            $data = $data.'</tr>';
                        }
                        if (isset($request->expand) && $request->expand) {
                            $data = $data.'<tr>';
                            $data = $data.'<td class="v-align-middle" style="border: 1px solid black; font-style: italic;"><b>'.($indexMonth + 1).'.'.($indexProvince + 1).'</b></td>';
                            $data = $data.'<td class="v-align-middle" style="border: 1px solid black; font-style: italic;"><b>'.$province['province_name'].'</b></td>';
                            $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black; font-style: italic;"><b>'.($number_customer_province != 0 ? formatCurrency($number_customer_province) : '').'</b></td>';
                            $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black; font-style: italic;"><b>'.($province['product_order_quantity'] != 0 ? formatCurrency($province['product_order_quantity']) : '').'</b></td>';
                            $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black; font-style: italic;"><b>'.($province['product_order_quantity_value'] != 0 ? formatCurrency($province['product_order_quantity_value']) : '').'</b></td>';
                            $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black; font-style: italic;"><b>'.($province['service_order_quantity'] != 0 ? formatCurrency($province['service_order_quantity']) : '').'</b></td>';
                            $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black; font-style: italic;"><b>'.($province['service_order_quantity_value'] != 0 ? formatCurrency($province['service_order_quantity_value']) : '').'</b></td>';
                            $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black; font-style: italic;"><b>'.($province['total_order_quantity'] != 0 ? formatCurrency($province['total_order_quantity']) : '').'</b></td>';
                            $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black; font-style: italic;"><b>'.($province['total_order_quantity_value'] != 0 ? formatCurrency($province['total_order_quantity_value']) : '').'</b></td>';
                            $data = $data.'</tr>';

                            ksort($province['employee_ids']);
                            $employees = array_values($province['employee_ids']);
                            foreach ($employees as $indexEmployee => $employee) {
                                $number_customer_employee = count($employee['customer_names']);
                                $data = $data.'<tr>';
                                $data = $data.'<td class="v-align-middle" style="border: 1px solid black;">'.($indexMonth + 1).'.'.($indexProvince + 1).'.'.($indexEmployee + 1).'</td>';
                                $data = $data.'<td class="v-align-middle" style="border: 1px solid black;">'.$employee['fullname'].'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($number_customer_employee != 0 ? formatCurrency($number_customer_employee) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['product_order_quantity'] != 0 ? formatCurrency($employee['product_order_quantity']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['product_order_quantity_value'] != 0 ? formatCurrency($employee['product_order_quantity_value']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['service_order_quantity'] != 0 ? formatCurrency($employee['service_order_quantity']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['service_order_quantity_value'] != 0 ? formatCurrency($employee['service_order_quantity_value']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['total_order_quantity'] != 0 ? formatCurrency($employee['total_order_quantity']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['total_order_quantity_value'] != 0 ? formatCurrency($employee['total_order_quantity_value']) : '').'</td>';
                                $data = $data.'</tr>';
                            }
                        }
                    }
                }
            }

            $result = '<table style="width: 100%;">
                <thead>
                    <tr>
                        <td style="text-align: center; border: 1px solid black" rowspan="2"><b>STT</b></td>
                        <td style="text-align: center; border: 1px solid black" rowspan="2"><b>Nhân viên</b></td>
                        <td style="text-align: center; border: 1px solid black" rowspan="2"><b>SL khách</b></td>
                        <td style="text-align: center; border: 1px solid black" colspan="2"><b>Báo giá hàng hóa</b></td>
                        <td style="text-align: center; border: 1px solid black" colspan="2"><b>Báo giá dịch vụ</b></td>
                        <td style="text-align: center; border: 1px solid black" colspan="2"><b>Tổng cộng</b></td>
                    </tr>
                    <tr>
                        <td style="text-align: center; border: 1px solid black"><b>SL</b></td>
                        <td style="text-align: center; border: 1px solid black"><b>Giá trị</b></td>
                        <td style="text-align: center; border: 1px solid black"><b>SL</b></td>
                        <td style="text-align: center; border: 1px solid black"><b>Giá trị</b></td>
                        <td style="text-align: center; border: 1px solid black"><b>SL</b></td>
                        <td style="text-align: center; border: 1px solid black"><b>Giá trị</b></td>
                    </tr>
                    <tr>
                        <td style="text-align: center; border: 1px solid black;" colspan="2"><b>'.$object->summary['department_name'].'</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>'.($object->summary['customer_names_total'] != 0 ? formatCurrency($object->summary['customer_names_total']) : '').'</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>'.($object->summary['product_order_quantity'] != 0 ? formatCurrency($object->summary['product_order_quantity']) : '').'</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>'.($object->summary['product_order_quantity_value'] != 0 ? formatCurrency($object->summary['product_order_quantity_value']) : '').'</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>'.($object->summary['service_order_quantity'] != 0 ? formatCurrency($object->summary['service_order_quantity']) : '').'</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>'.($object->summary['service_order_quantity_value'] != 0 ? formatCurrency($object->summary['service_order_quantity_value']) : '').'</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>'.($object->summary['total_order_quantity'] != 0 ? formatCurrency($object->summary['total_order_quantity']) : '').'</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>'.($object->summary['total_order_quantity_value'] != 0 ? formatCurrency($object->summary['total_order_quantity_value']) : '').'</b></td>
                    </tr>
                </thead>
                <tbody>'
                .$data.
                '
                </tbody>
            </table>';
        }


        return $result;

    }
}
