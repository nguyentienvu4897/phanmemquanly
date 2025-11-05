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

class MarketCompanyPlan extends BaseModel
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

    public function departments() {
        return $this->hasMany('App\Model\Plan\Market\MarketDepartmentPlan', 'market_company_plan_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function approve_created()
    {
        return $this->belongsTo('App\Employee', 'approved_by', 'id');
    }


    public function company()
    {
        return $this->belongsTo('App\Model\Common\Company', 'company_id', 'id');
    }

    public function generateCode() {
        $this->code = auth()->user()->info->company->code . "_KHTT_STT-".generateCode(5, $this->id);
        $this->save();
    }

    public function syncDepartments($departments, $year, $status, $department_id) {
        $oldEmpl = 0;
        $newEmpl = 0;
        foreach ($departments as $s) {
            $market_department_plan_id = $s['market_department_plan_id'] ?? '';
            $market_department_plan = MarketDepartmentPlan::find($market_department_plan_id);
            $market_department_plan->market_company_plan_id = $this->id;
            $market_department_plan->save();
        }
        return [
            'number_employee_old' => $oldEmpl,
            'number_employee_new' => $newEmpl
        ];
    }

    public static function getDataForCompany($department_id, $now_year) {
        $objects = self::with(
            [
                'market_company' => function($q1) use ($department_id, $now_year) {
                    $q1->with([
                        'markets' => function($q) {
                            $q->with([
                                'months' => function($q1) {
                                    $q1->with(['provinces' => function ($q2) {
                                        $q2->with(['customers']);
                                        },
                                    ])
                                    ->orderBy('month', 'asc');
                                }
                            ]);
                        },
                        'employee_create'=> withInfo(true),
                        'approve_created' => withInfo(true)
                    ])
                    ->whereIn('department_id', $department_id)
                    ->where('year', $now_year);
                }
            ])
            ->select(['*', DB::raw('1 as flag')])
            ->get();
        foreach ($objects as $k => $o) {
            $o->fullname = $o->employee_create->fullname;
        }
		return $objects;
    }

    public static function getDataForEditRaw($id) {
        $object = self::where('id', $id)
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

        $emps = MarketEmployeePlan::from('market_employee_plans as e')
                ->select('market_department_plan_id', 'm.month', DB::raw('SUM(m.product_order_quantity) as product_order_quantity'), DB::raw('SUM(m.product_order_quantity_value) as product_order_quantity_value'),DB::raw('SUM(m.service_order_quantity) as service_order_quantity'),DB::raw('SUM(m.service_order_quantity_value) as service_order_quantity_value'), DB::raw('SUM(m.total_order_quantity) as total_order_quantity'),  DB::raw('SUM(m.total_order_quantity_value) as total_order_quantity_value'))
                ->join('market_employee_plan_months as m', 'm.market_employee_plan_id', '=', 'e.id')
                ->where('status', MarketEmployeePlan::DA_DUYET)
                ->groupBy(['market_department_plan_id', 'm.month'])
                ->orderBy('m.month', 'asc')
                ->get();

        $provinces = MarketEmployeePlanProvince::from('market_employee_plan_provinces as p')
            ->with([
                'province'
            ])
            ->select('e.market_department_plan_id', 'm.month', 'p.province_id', DB::raw('SUM(p.product_order_quantity) as product_order_quantity'), DB::raw('SUM(p.product_order_quantity_value) as product_order_quantity_value'),DB::raw('SUM(p.service_order_quantity) as service_order_quantity'),DB::raw('SUM(p.service_order_quantity_value) as service_order_quantity_value'), DB::raw('SUM(p.total_order_quantity_value) as total_order_quantity_value'), DB::raw('SUM(p.total_order_quantity) as total_order_quantity'), DB::raw('JSON_ARRAYAGG(p.id) as market_employee_plan_province_id'))
            ->join('market_employee_plan_months as m', 'm.id', '=', 'p.market_employee_plan_month_id')
            ->join('market_employee_plans as e', 'm.market_employee_plan_id', '=', 'e.id')
            ->where('e.status', MarketEmployeePlan::DA_DUYET)
            ->groupBy(['e.market_department_plan_id', 'm.month', 'p.province_id'])
            ->get();

        $customer_arys = MarketEmployeePlanCustomer::from('market_employee_plan_customers as c')
            ->select('c.market_employee_plan_province_id', 'c.id', 'c.customer_id', 'c.customer_name', 'c.customer_contract', 'c.customer_code', 'c.product_order_quantity', 'c.product_order_quantity_value', 'c.service_order_quantity', 'c.service_order_quantity_value','c.total_order_quantity_value', 'c.total_order_quantity')
            ->join('market_employee_plans as e', 'c.market_employee_plan_id', '=', 'e.id')
            ->where('e.status', MarketEmployeePlan::DA_DUYET)
            ->get()
            ->toArray();

        $provinceId = [];
        $customer = [];
        $customerCommon = [];
        $customerNews = [];
        foreach ($object->departments as $k => $o) {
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
                    $market_employee_plan_province_id = json_decode($cu['market_employee_plan_province_id'], true);
                    $customers = new Collection();
                    $filtered = array_filter($customer_arys, function($customer) use ($market_employee_plan_province_id) {
                        return in_array($customer['market_employee_plan_province_id'], $market_employee_plan_province_id);
                    });
                    $customer_ary = array_values($filtered);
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
                            if (!($c['customer_contract'] ?? '')) {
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
        $object->number_province = count(array_unique($provinceId) ?? []);
        $object->sum_total_number_customer = count(array_unique($customer) ?? []);
        $object->sum_total_number_customer_common = count(array_unique($customerCommon) ?? []);
        $object->sum_total_number_customer_new = count(array_unique($customerNews) ?? []);
		return $object;
    }

    public static function getDataForEdit($id) {
        $object = self::where('id', $id)
            ->with([
                'departments' => function ($q) {
                    $q->with([
                        'department',
                        'employee_create' => withInfo(true),
                        'approve_created' => withInfo(true)
                    ]);
                },
                'employee_create' => withInfo(true),
            ])
            ->first();
    
        if (!$object) {
            return null;
        }
    
        $marketDepartmentPlanIds = array_column($object->departments->toArray(), 'id');
    
        $emps = MarketEmployeePlan::whereIn('market_department_plan_id', $marketDepartmentPlanIds)
            ->join('market_employee_plan_months as m', 'm.market_employee_plan_id', '=', 'market_employee_plans.id')
            ->where('status', MarketEmployeePlan::DA_DUYET)
            ->groupBy('market_department_plan_id', 'm.month')
            ->orderBy('m.month', 'asc')
            ->get()
            ->toArray();
    
        $provinces = MarketEmployeePlanProvince::whereIn('market_department_plan_id', $marketDepartmentPlanIds)
            ->join('market_employee_plan_months as m', 'm.id', '=', 'market_employee_plan_provinces.market_employee_plan_month_id')
            ->join('market_employee_plans as e', 'e.id', '=', 'm.market_employee_plan_id')
            ->where('status', MarketEmployeePlan::DA_DUYET)
            ->groupBy('market_department_plan_id', 'm.month', 'province_id')
            ->get()
            ->toArray();
    
        $customer_obj = MarketEmployeePlanCustomer::whereIn('market_department_plan_id', $marketDepartmentPlanIds)
            ->join('market_employee_plan_provinces as p', 'p.id', '=', 'market_employee_plan_customers.market_employee_plan_province_id')
            ->join('market_employee_plan_months as m', 'm.id', '=', 'p.market_employee_plan_month_id')
            ->join('market_employee_plans as e', 'e.id', '=', 'm.market_employee_plan_id')
            ->where('status', MarketEmployeePlan::DA_DUYET)
            ->get()
            ->toArray();
    
        $provinceId = [];
        $customer = [];
        $customerCommon = [];
        $customerNews = [];
    
        foreach ($object->departments as &$o) {
            $provinceIdDep = [];
            $customerDep = [];
            $customerCommonDep = [];
            $customerNewsDep = [];
            
            $months = array_values(array_filter($emps, fn($emp) => $emp['market_department_plan_id'] == $o->id));
            foreach ($months as &$pr) {
                $provinces = array_values(array_filter($provinces, fn($p) => $p['market_department_plan_id'] == $pr['market_department_plan_id'] && $p['month'] == $pr['month']));    
                foreach ($provinces as &$cu) {
                    $provinceId[] = $cu['province_id'];
                    $provinceIdDep[] = $cu['province_id'];
    
                    $cu['customers'] = array_values(array_filter($customer_obj, fn($c) => $c['market_department_plan_id'] == $cu['market_department_plan_id'] && $c['month'] == $cu['month'] && $c['province_id'] == $cu['province_id']));
    
                    foreach ($cu['customers'] as &$c) {
                        if (!empty($c['customer_id'])) {
                            $customerDep[] = $c['customer_id'];
                            $customer[] = $c['customer_id'];
                            if (empty($c['customer_contract'])) {
                                $customerCommonDep[] = $c['customer_id'];
                                $customerCommon[] = $c['customer_id'];
                            }
                        } else {
                            $customerDep[] = $c['customer_name'];
                            $customer[] = $c['customer_name'];
                            $customerNews[] = $c['customer_name'];
                            $customerNewsDep[] = $c['customer_name'];
                        }
                    }
                }
                $pr['provinces'] = $provinces;
            }
            $o->setAttribute('months', $months);
            $o['number_province'] = count(array_unique($provinceIdDep));
            $o['sum_number_customer'] = count(array_unique($customerDep));
            $o['sum_number_customer_common'] = count(array_unique($customerCommonDep));
            $o['sum_number_customer_new'] = count(array_unique($customerNewsDep));
        }
        
        $object->number_province = count(array_unique($provinceId));
        $object->sum_total_number_customer = count(array_unique($customer));
        $object->sum_total_number_customer_common = count(array_unique($customerCommon));
        $object->sum_total_number_customer_new = count(array_unique($customerNews));
        return $object;
    }
    

    public static function searchByFilter($request) {
        $select = ['sd.id', 'sd.code', 'sd.year', 'sd.company_id', 'sd.total_order_quantity', 'sd.total_order_quantity_value', 'sd.created_by', 'sd.created_at', 'sd.status', 'sd.approved_by', 'sd.approved_time'];
        $result = self::from('market_company_plans as sd')
            ->with([
                'company',
                'approve_created' => withInfo(true),
                'employee_create' => withInfo(true),
            ]);

        if ($request->_type == 'for-approved') {
            $userId = Employee::withPermissionRole('Duyệt kế hoạch phát triển thị trường công ty', auth()->user()->info->company_id);
            $result->whereIn('status', [MarketDepartmentPlan::CHO_DUYET, MarketDepartmentPlan::DA_DUYET])
                ->where(function ($sql) use ($userId) {
                    if (auth()->user()->hasRole('Super Admin')) {
                        $sql->orWhere(function ($q) {
                            $q->where('company_id', auth()->user()->info->company_id);
                        });
                    }
                    $sql->orWhere(function ($q) use ($userId) {
                        $q->whereIn('approved_by', $userId);
                    });
                });
        } else {
            if (auth()->user()->can('Xem danh sách lập kế hoạch thị trường theo tổng công ty')) {
            } else if (auth()->user()->can('Xem danh sách lập kế hoạch thị trường theo công ty')) {
                $result->where('company_id', auth()->user()->info->company_id);
            } else if (auth()->user()->can('Xem danh sách lập kế hoạch thị trường theo phòng ban')) {
                $result->where('company_id', auth()->user()->info->company_id);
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
            $result = $result->where('code', 'like', '%' . $request->code . '%');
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

        if (!empty($request->company_id)) {
            $result = $result->where('company_id', $request->company_id);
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

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        return $result->select($select);
    }

    public function canEdit() {
        return $this->status == 1 && $this->created_by == auth()->user()->id;
    }

    public function canApprove() {
        $userId = Employee::withPermissionRole('Duyệt kế hoạch phát triển thị trường công ty', auth()->user()->info->company_id);
        if ($this->status == 2 && in_array(Auth::user()->id, $userId)) return true;
        if ($this->status == 2 && auth()->user()->hasRole('Super Admin')) return true;
        return false;
    }

    public function canCancelApprove() {
        return $this->status == 3 && $this->approved_by == auth()->user()->id && Auth::user()->can('Duyệt kế hoạch phát triển thị trường công ty');
    }

    public function canView() {
        if (Auth::user()->hasRole('Super Admin')) return true;
        if ($this->created_by == Auth::user()->id) return true;
        if (Auth::user()->id == $this->approver_id) return true;
        if (Auth::user()->id == $this->department_approver_id) return true;
        if (Auth::user()->can('Xem danh sách lập kế hoạch thị trường theo công ty') && Auth::user()->info->company_id == $this->company_id) return true;
        if (Auth::user()->can('Xem danh sách lập kế hoạch thị trường theo tổng công ty')) return true;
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

                        $department_id = $sale['department_id'];

                        // Kiểm tra xem employee_id đã tồn tại trong mảng mới chưa
                        if (!isset($newArray[$provinceId]['months'][$monthNumber]['department_ids'][$department_id])) {
                            $departmentObj = Department::find($department_id);
                            $newArray[$provinceId]['months'][$monthNumber]['department_ids'][$department_id] = [
                                'fullname' =>  $departmentObj->name,
                                'product_order_quantity' => 0,
                                'product_order_quantity_value' => 0,
                                'service_order_quantity' => 0,
                                'service_order_quantity_value' => 0,
                                'total_order_quantity' => 0,
                                'total_order_quantity_value' => 0,
                                'customer_names' => []
                            ];
                        }

                        $newArray[$provinceId]['months'][$monthNumber]['department_ids'][$department_id]['product_order_quantity'] += $product_order_quantity;
                        $newArray[$provinceId]['months'][$monthNumber]['department_ids'][$department_id]['product_order_quantity_value'] += $product_order_quantity_value;
                        $newArray[$provinceId]['months'][$monthNumber]['department_ids'][$department_id]['service_order_quantity'] += $service_order_quantity;
                        $newArray[$provinceId]['months'][$monthNumber]['department_ids'][$department_id]['service_order_quantity_value'] += $service_order_quantity_value;
                        $newArray[$provinceId]['months'][$monthNumber]['department_ids'][$department_id]['total_order_quantity'] += $total_order_quantity;
                        $newArray[$provinceId]['months'][$monthNumber]['department_ids'][$department_id]['total_order_quantity_value'] += $total_order_quantity_value;
                        $newArray[$provinceId]['months'][$monthNumber]['department_ids'][$department_id]['customer_names'] = array_unique(array_merge($newArray[$provinceId]['months'][$monthNumber]['department_ids'][$department_id]['customer_names'], $customerNames));
                        $newArray[$provinceId]['months'][$monthNumber]['department_ids'][$department_id]['customer_names'] = array_values($newArray[$provinceId]['months'][$monthNumber]['department_ids'][$department_id]['customer_names']);
                    }
                });
            });
        });
        // if ($request->id) {
        //     $object = MarketDepartmentPlan::with(['employee_create'=> withInfo(true)])->where('id', $request->id)->first();
        //     $department_name = $object->employee_create->info->department->name;
        // } else {
        //     $info = auth()->user()->info;
        //     $department_name = $info->department->name;
        // }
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
                                'department_ids' => [],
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

                        $department_id = $sale['department_id'];

                        // Kiểm tra xem employee_id đã tồn tại trong mảng mới chưa
                        if (!isset($newArray[$monthNumber]['provinces'][$provinceId]['department_ids'][$department_id])) {
                            $departmentObj = Department::find($department_id);
                            $newArray[$monthNumber]['provinces'][$provinceId]['department_ids'][$department_id] = [
                                'fullname' =>  $departmentObj->name,
                                'product_order_quantity' => 0,
                                'product_order_quantity_value' => 0,
                                'service_order_quantity' => 0,
                                'service_order_quantity_value' => 0,
                                'total_order_quantity' => 0,
                                'total_order_quantity_value' => 0,
                                'customer_names' => []
                            ];
                        }

                        $newArray[$monthNumber]['provinces'][$provinceId]['department_ids'][$department_id]['product_order_quantity'] = $product_order_quantity;
                        $newArray[$monthNumber]['provinces'][$provinceId]['department_ids'][$department_id]['product_order_quantity_value'] = $product_order_quantity_value;
                        $newArray[$monthNumber]['provinces'][$provinceId]['department_ids'][$department_id]['service_order_quantity'] = $service_order_quantity;
                        $newArray[$monthNumber]['provinces'][$provinceId]['department_ids'][$department_id]['service_order_quantity_value'] = $service_order_quantity_value;
                        $newArray[$monthNumber]['provinces'][$provinceId]['department_ids'][$department_id]['total_order_quantity'] = $total_order_quantity;
                        $newArray[$monthNumber]['provinces'][$provinceId]['department_ids'][$department_id]['total_order_quantity_value'] = $total_order_quantity_value;
                        $newArray[$monthNumber]['provinces'][$provinceId]['department_ids'][$department_id]['customer_names'] = array_unique(array_merge($newArray[$monthNumber]['provinces'][$provinceId]['department_ids'][$department_id]['customer_names'], $customerNames));
                         $newArray[$monthNumber]['provinces'][$provinceId]['department_ids'][$department_id]['customer_names'] = array_values( $newArray[$monthNumber]['provinces'][$provinceId]['department_ids'][$department_id]['customer_names']);
                    }
                });
            });
        });
        // if ($request->id) {
        //     $object = MarketDepartmentPlan::with(['employee_create'=> withInfo(true)])->where('id', $request->id)->first();
        //     $department_name = $object->employee_create->info->department->name;
        // } else {
        //     $info = auth()->user()->info;
        //     $department_name = $info->department->name;
        // }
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
            $data = $data.'<td style="border: 1px solid black">'.($object->company->name).'</td>';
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
                    <td style="text-align: center; border: 1px solid black; width: 230px"><b>Công ty</b></td>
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
            $result['CONG_TY'] = $object->company->name;
            $result['NGAY_LAP'] = Carbon::parse($object->created_at)->format('d/m/Y');

        } else if($type == 'province' || $type == 'month') {
            $result['SO_PHIEU'] = $object->summary['code'];
            $result['NAM'] = $object->summary['year'];
            $result['CONG_TY'] = $object->summary['company'];
            $result['NGAY_LAP'] = Carbon::parse($object->summary['created_at'])->format('d/m/Y');

        }
        $result['CHI_TIET'] = (new MarketCompanyPlan())->getProductTableAttribute($object, $type, $request);

        return $result;
    }

    public function getProductTableAttribute($object, $type, $request) {
        $data = '';
        if ($type == 'detail' || $type == 'total') {
            foreach ($object->departments as $key => $item) {
            if ($type == 'total') {
                $data = $data.'<tr>';
                $data = $data.'<td class="v-align-middle text-center; border: 1px solid black;">'.($key + 1).'</td>';
                $data = $data.'<td style="border: 1px solid black;" colspan="5">'. $item->department->name .' - '. formatCurrency($item['number_employee_old']) .' nhân sự - '. formatCurrency($item['number_employee_new']) .' nhân sự mới - '. formatCurrency($item['number_province']) .' thị trường - '. formatCurrency($item['number_customer_old']) .' khách - '. formatCurrency($item['number_customer_new']) .' khách mới khai thác - '. formatCurrency($item['number_customer_common']) .' khách hàng chung</td>';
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
                $data = $data.'<td style="border: 1px solid black;" colspan="5"><b>'. $item->department->name .' - '. formatCurrency($item['number_employee_old']) .' nhân sự - '. formatCurrency($item['number_employee_new']) .' nhân sự mới - '. formatCurrency($item['number_province']) .' thị trường - '. formatCurrency($item['number_customer_old']) .' khách - '. formatCurrency($item['number_customer_new']) .' khách mới khai thác - '. formatCurrency($item['number_customer_common']) .' khách hàng chung</b></td>';
                $data = $data.'<td style="text-align: right; border: 1px solid black;" ><b>'.($item['product_order_quantity'] != 0 ? formatCurrency($item['product_order_quantity']) : '').'</b></td>';
                $data = $data.'<td style="text-align: right; border: 1px solid black;" ><b>'.($item['product_order_quantity_value'] != 0 ? formatCurrency($item['product_order_quantity_value']) : '').'</b></td>';
                $data = $data.'<td style="text-align: right; border: 1px solid black;" ><b>'.($item['service_order_quantity'] != 0 ? formatCurrency($item['service_order_quantity']) : '').'</b></td>';
                $data = $data.'<td style="text-align: right; border: 1px solid black;" ><b>'.($item['service_order_quantity_value'] != 0 ? formatCurrency($item['service_order_quantity_value']) : '').'</b></td>';
                $data = $data.'<td style="text-align: right; border: 1px solid black;" ><b>'.($item['total_order_quantity'] != 0 ? formatCurrency($item['total_order_quantity']) : '').'</b></td>';
                $data = $data.'<td style="text-align: right; border: 1px solid black;" ><b>'.($item['total_order_quantity_value'] != 0 ? formatCurrency($item['total_order_quantity_value']) : '').'</b></td>';
                $data = $data.'</tr>';
                foreach ($item['months'] as $index => $month) {
                    $rowspan = $month['provinces']->reduce(function ($acc, $cur) {
                        return $acc + count($cur['customers']);
                    }, 0);
                    $province_shift = $month['provinces']->shift();
                    $rowspan_province = count($province_shift['customers']);
                    $customer_shift = $province_shift['customers']->shift();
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
                    $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" rowspan="'.$rowspan_province.'">'.$province_shift->province['name'].'<br><span style="color: #3498db">('.$rowspan_province.' khách)</span></td>';
                    $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer_shift['customer_code'].'-'.$customer_shift['customer_name'].'</td>';
                    $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer_shift['customer_contract'].'</td>';
                    $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer_type.'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($customer_shift['product_order_quantity'] != 0 ? formatCurrency($customer_shift['product_order_quantity']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($customer_shift['product_order_quantity_value'] != 0 ? formatCurrency($customer_shift['product_order_quantity_value']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($customer_shift['service_order_quantity'] != 0 ? formatCurrency($customer_shift['service_order_quantity']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($customer_shift['service_order_quantity_value'] != 0 ? formatCurrency($customer_shift['service_order_quantity_value']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;" rowspan="'.$rowspan.'">'.($customer_shift['total_order_quantity'] != 0 ? formatCurrency($month['total_order_quantity']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;" rowspan="'.$rowspan.'">'.($customer_shift['total_order_quantity_value'] != 0 ? formatCurrency($month['total_order_quantity_value']) : '').'</td>';
                    $data = $data.'</tr>';
                    foreach ($province_shift['customers'] as $customer) {
                        if (isset($customer['customer_id']) && $customer['customer_contract'] == null) {
                            $customer_type = 'Khách hàng chung';
                        } else if ($customer['customer_contract'] != null) {
                            $customer_type = 'Đang theo dõi';
                        } else {
                            $customer_type = 'Mới khai thác';
                        }
                        $data = $data.'<tr>';
                        $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer['customer_code'].'-'.$customer['customer_name'].'</td>';
                        $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer['customer_contract'].'</td>';
                        $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer_type.'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($customer['product_order_quantity'] != 0 ? formatCurrency($customer['product_order_quantity']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($customer['product_order_quantity_value'] != 0 ? formatCurrency($customer['product_order_quantity_value']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($customer['service_order_quantity'] != 0 ? formatCurrency($customer['service_order_quantity']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($customer['service_order_quantity_value'] != 0 ? formatCurrency($customer['service_order_quantity_value']) : '').'</td>';
                        $data = $data.'</tr>';
                    }
                    foreach ($month['provinces'] as $province) {
                        $rowspan_province = count($province['customers']);
                        $customer_shift = $province['customers']->shift();
                        if (isset($customer_shift['customer_id']) && $customer_shift['customer_contract'] == null) {
                            $customer_type = 'Khách hàng chung';
                        } else if ($customer_shift['customer_contract'] != null) {
                            $customer_type = 'Đang theo dõi';
                        } else {
                            $customer_type = 'Mới khai thác';
                        }
                        $data = $data.'<tr>';
                        $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" rowspan="'.$rowspan_province.'">'.$province->province['name'].'<br><span style="color: #3498db">('.$rowspan_province.' khách)</span></td>';
                        $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer_shift['customer_code'].'-'.$customer_shift['customer_name'].'</td>';
                        $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer_shift['customer_contract'].'</td>';
                        $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer_type.'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($customer_shift['product_order_quantity'] != 0 ? formatCurrency($customer_shift['product_order_quantity']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($customer_shift['product_order_quantity_value'] != 0 ? formatCurrency($customer_shift['product_order_quantity_value']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($customer_shift['service_order_quantity'] != 0 ? formatCurrency($customer_shift['service_order_quantity']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($customer_shift['service_order_quantity_value'] != 0 ? formatCurrency($customer_shift['service_order_quantity_value']) : '').'</td>';
                        $data = $data.'</tr>';
                        foreach ($province['customers'] as $customer) {
                            if (isset($customer['customer_id']) && $customer['customer_contract'] == null) {
                                $customer_type = 'Khách hàng chung';
                            } else if ($customer['customer_contract'] != null) {
                                $customer_type = 'Đang theo dõi';
                            } else {
                                $customer_type = 'Mới khai thác';
                            }
                            $data = $data.'<tr>';
                            $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer['customer_code'].'-'.$customer['customer_name'].'</td>';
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
                        <td style="text-align: center; border: 1px solid black;" colspan="6"><b>Tổng cộng - '. formatCurrency($object['number_employee_old']) .' nhân sự - '. formatCurrency($object['number_employee_new']) .' nhân sự mới - '. formatCurrency($object['number_province']) .' thị trường - '. formatCurrency($object['number_customer_old']) .' khách - '. formatCurrency($object['number_customer_new']) .' khách mới khai thác - '. formatCurrency($object['number_customer_common']) .' khách hàng chung</b></td>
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
                    $data = $data.'<td class="v-align-middle" style="border: 1px solid black;"><b>'.$province['province_name'].'</b></td>';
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
                        if (isset($request->expand) && $request->expand) {
                            ksort($month['department_ids']);
                            $departments = array_values($month['department_ids']);
                            foreach ($departments as $indexDepartment => $department) {
                                $number_customer_department = count($department['customer_names']);
                                $data = $data.'<tr>';
                                $data = $data.'<td class="v-align-middle" style="border: 1px solid black;">'.($indexProvince + 1).'.'.($indexMonth + 1).'.'.($indexDepartment + 1).'</td>';
                                $data = $data.'<td class="v-align-middle" style="border: 1px solid black;">'.$department['fullname'].'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($number_customer_department != 0 ? formatCurrency($number_customer_department) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['product_order_quantity'] != 0 ? formatCurrency($department['product_order_quantity']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['product_order_quantity_value'] != 0 ? formatCurrency($department['product_order_quantity_value']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['service_order_quantity'] != 0 ? formatCurrency($department['service_order_quantity']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['service_order_quantity_value'] != 0 ? formatCurrency($department['service_order_quantity_value']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['total_order_quantity'] != 0 ? formatCurrency($department['total_order_quantity']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['total_order_quantity_value'] != 0 ? formatCurrency($department['total_order_quantity_value']) : '').'</td>';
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
                    $data = $data.'<td class="v-align-middle" style="border: 1px solid black;"><b> Tháng '.$month['month'].'</b></td>';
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
                        if (isset($request->expand) && $request->expand) {
                            ksort($province['department_ids']);
                            $departments = array_values($province['department_ids']);
                            foreach ($departments as $indexDepartment => $department) {
                                $number_customer_department = count($department['customer_names']);
                                $data = $data.'<tr>';
                                $data = $data.'<td class="v-align-middle" style="border: 1px solid black;">'.($indexMonth + 1).'.'.($indexProvince + 1).'.'.($indexDepartment + 1).'</td>';
                                $data = $data.'<td class="v-align-middle" style="border: 1px solid black;">'.$department['fullname'].'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($number_customer_department != 0 ? formatCurrency($number_customer_department) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['product_order_quantity'] != 0 ? formatCurrency($department['product_order_quantity']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['product_order_quantity_value'] != 0 ? formatCurrency($department['product_order_quantity_value']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['service_order_quantity'] != 0 ? formatCurrency($department['service_order_quantity']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['service_order_quantity_value'] != 0 ? formatCurrency($department['service_order_quantity_value']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['total_order_quantity'] != 0 ? formatCurrency($department['total_order_quantity']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['total_order_quantity_value'] != 0 ? formatCurrency($department['total_order_quantity_value']) : '').'</td>';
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
                        <td style="text-align: center; border: 1px solid black" rowspan="2"><b>Tỉnh/TP</b></td>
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
                        <td style="text-align: center; border: 1px solid black;" colspan="2"><b>'.$object->summary['company'].'</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>'.($object->summary['customer_names_total'] != 0 ? formatCurrency($object->summary['customer_names_total']) : '' ).'</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>'.($object->summary['product_order_quantity'] != 0 ? formatCurrency($object->summary['product_order_quantity']) : '' ).'</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>'.($object->summary['product_order_quantity_value'] != 0 ? formatCurrency($object->summary['product_order_quantity_value']) : '' ).'</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>'.($object->summary['service_order_quantity'] != 0 ? formatCurrency($object->summary['service_order_quantity']) : '' ).'</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>'.($object->summary['service_order_quantity_value'] != 0 ? formatCurrency($object->summary['service_order_quantity_value']) : '' ).'</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>'.($object->summary['total_order_quantity'] != 0 ? formatCurrency($object->summary['total_order_quantity']) : '' ).'</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>'.($object->summary['total_order_quantity_value'] != 0 ? formatCurrency($object->summary['total_order_quantity_value']) : '' ).'</b></td>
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
