<?php

namespace App\Model\Plan;

use App\BaseModel;
use App\Employee;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\Province;
use App\Model\Target\BusinessTargetCompany;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use stdClass;

class SalesDepartmentPlan extends BaseModel
{
    protected $guarded = [];
    public static function boot()
    {
        parent::boot();

        self::created(function ($model) {
            if (auth()->user()) {
                $model->company_id = auth()->user()->info->company_id;
                //$model->department_id = auth()->user()->info->department_id;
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

    public function sales() {
        return $this->hasMany('App\Model\Plan\SalesEmployeePlan', 'sale_department_plan_id', 'id');
    }

    public function sales_company()
    {
        return $this->belongsTo('App\Model\Plan\SalesCompanyPlan', 'sales_company_plan_id');
    }

    public function department()
    {
        return $this->belongsTo('App\Model\Common\Department', 'department_id');
    }

    /**
     * @return BelongsTo
     */
    public function approve_created()
    {
        return $this->belongsTo('App\Employee', 'approved_by', 'id');
    }

    public function generateCode() {
        $this->code = auth()->user()->info->company->code . "_KHBHP_STT-" . generateCode(5, $this->id);
        $this->save();
    }

    public function syncSales($sales, $year, $status, $department_id) {
        $oldEmpl = 0;
        $newEmpl = 0;
        $ary = [];
        foreach ($sales as $s) {
            if (!($s['employee_id'] ?? '')) {
                $id_sale_imployee = $s['sale_employee_plan_id'] ?? '';
                if ($id_sale_imployee) {
                    $plan_sale_employee = SalesEmployeePlan::find($id_sale_imployee);
                    $month_ids = SalesEmployeePlanMonth::where('sale_employee_plan_id', $plan_sale_employee->id)->pluck('id')->toArray();
                    $province_ids = SalesEmployeePlanProvince::whereIn('sale_employee_plan_month_id', $month_ids)->pluck('id')->toArray();
                    SalesEmployeePlanCustomer::whereIn('sale_employee_plan_province_id', $province_ids)->delete();
                    SalesEmployeePlanProvince::whereIn('sale_employee_plan_month_id', $month_ids)->delete();
                    SalesEmployeePlanMonth::where('sale_employee_plan_id', $plan_sale_employee->id)->delete();
                    $plan_sale_employee ->delete();
                }

                // Thêm nhân viên mới
                $ary[] = $s['fullname'];
                $plan_sale_employee = new SalesEmployeePlan();
                $plan_sale_employee->sale_department_plan_id = $this->id;
                $plan_sale_employee->code = randomString(16);
                $plan_sale_employee->year = $year;
                $plan_sale_employee->status = ($status == SalesEmployeePlan::TP_DA_DUYET) ? SalesEmployeePlan::DANG_TAO : SalesEmployeePlan::TP_DA_DUYET;
                $plan_sale_employee->settlement_standard_value = $s['settlement_standard_value'];
                $plan_sale_employee->order_quantity = $s['order_quantity'];
                $plan_sale_employee->order_quantity_value = $s['order_quantity_value'];
                $plan_sale_employee->standard_sale = $s['standard_sale'];
                $plan_sale_employee->fullname = 'Nhân viên mới ' . count($ary);
                $plan_sale_employee->received_time = Carbon::now();
                $plan_sale_employee->service_quantity = $s['service_quantity'];
                $plan_sale_employee->service_quantity_value = $s['service_quantity_value'];
                $plan_sale_employee->total_quantity = $s['total_quantity'];
                $plan_sale_employee->service_standard_sale = $s['service_standard_sale'];
                $plan_sale_employee->total_quantity_value = $s['total_contract_value'];
                $plan_sale_employee->total_standard_sale = $s['total_standard_value'];
                $plan_sale_employee->department_id = $department_id;
                $plan_sale_employee->department_approved_time = Carbon::now();
                $plan_sale_employee->department_approver_id = auth()->user()->id;
                $plan_sale_employee->save();
                $plan_sale_employee->generateCode();
                $newEmpl++;
                $months = $s['months'];
                foreach ($months as $m) {
                    $date =  Carbon::create($year, $m['month'], 1)->format('Y-m-d');
                    $object = new SalesEmployeePlanMonth();
                    $object->month = $m['month'];
                    $object->sale_employee_plan_id = $plan_sale_employee->id;
                    $object->year = $year;
                    $object->date_plan = $date;
                    $object->settlement_standard_value = $m['settlement_standard_value'];
                    $object->order_quantity = $m['order_quantity'];
                    $object->order_quantity_value = $m['order_quantity_value'];
                    $object->standard_sale = $m['standard_sale'];
                    $object->service_quantity = $m['service_quantity'];
                    $object->service_quantity_value = $m['service_quantity_value'];
                    $object->service_standard_sale = $m['service_standard_sale'];
                    $object->total_quantity = $m['total_quantity'];
                    $object->total_quantity_value = $m['total_contract_value'];
                    $object->total_standard_sale = $m['total_standard_value'];
                    $object->save();
                    foreach ($m['provinces'] as $p) {
                        $provice = Province::find($p['province_id']);
                        $obj_provice = new SalesEmployeePlanProvince();
                        $obj_provice->sale_employee_plan_id = $plan_sale_employee->id;
                        $obj_provice->sale_employee_plan_month_id = $object->id;
                        $obj_provice->province_id = $p['province_id'];
                        $obj_provice->province_name = $provice->name ?? '';
                        $obj_provice->settlement_standard_value = $p['settlement_standard_value'];
                        $obj_provice->order_quantity = $p['order_quantity'];
                        $obj_provice->order_quantity_value = $p['order_quantity_value'];
                        $obj_provice->standard_sale = $p['standard_sale'] ?? 0;
                        $obj_provice->service_quantity = $p['service_quantity'];
                        $obj_provice->service_quantity_value = $p['service_quantity_value'];
                        $obj_provice->service_standard_sale = $p['service_standard_sale'];
                        $obj_provice->total_quantity = $p['total_quantity'];
                        $obj_provice->total_quantity_value = $p['total_contract_value'];
                        $obj_provice->total_standard_sale = $p['total_standard_value'];
                        $obj_provice->save();
                        foreach ($p['customers'] as $detail) {
                            $d = new SalesEmployeePlanCustomer();
                            $d->sale_employee_plan_id = $plan_sale_employee->id;
                            $d->sale_employee_plan_month_id = $object->id;
                            $d->sale_employee_plan_province_id = $obj_provice->id;
                            $d->is_manufacturer = $detail['is_manufacturer'] ?? 0;
                            if ($detail['change_input'] === true) {
                                $d->customer_name = $detail['customer_fullname'] ?? '';
                            } else {
                                $d->customer_id = $detail['customer_id'] ?? '';
                                $d->customer_name = $detail['customer_name'] ?? '';
                                $d->customer_code = $detail['customer_code'] ?? '';
                            }
                            $d->settlement_standard_value = $detail['settlement_standard_value'] ?? 0;
                            $d->order_quantity = $detail['order_quantity'] ?? 0;
                            $d->order_quantity_value = $detail['order_quantity_value'] ?? 0;
                            $d->standard_sale = $detail['standard_sale'] ?? 0;
                            $d->service_quantity = $detail['service_quantity'] ?? 0;
                            $d->service_quantity_value = $detail['service_quantity_value'] ?? 0;
                            $d->service_standard_sale = $detail['service_standard_sale'] ?? 0;
                            $d->total_quantity = $detail['total_quantity'] ?? 0;
                            $d->total_quantity_value = $detail['total_contract_value'] ?? 0;
                            $d->total_standard_sale = $detail['total_standard_value'] ?? 0;
                            $d->customer_contact = $detail['customer_contact'] ?? '';
                            $d->save();
                        }
                    }
                }
            } else {
                $id_sale_imployee = $s['sale_employee_plan_id'] ?? '';
                if ($id_sale_imployee) {
                    $plan_sale_employee = SalesEmployeePlan::find($id_sale_imployee);
                    if (!$plan_sale_employee->sale_department_plan_id) {
                        $plan_sale_employee->sale_department_plan_id = $this->id;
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
        $salesDepartmentPlanIds = array_column($objects->toArray(), 'id');

        $emps = SalesEmployeePlan::whereIn('sale_department_plan_id', $salesDepartmentPlanIds)
                ->from('sales_employee_plans as e')
                ->select('sale_department_plan_id', DB::raw('JSON_ARRAYAGG(e.id) as sale_employee_id'), 'm.month', DB::raw('SUM(m.order_quantity) as order_quantity'), DB::raw('SUM(m.order_quantity_value) as order_quantity_value'), DB::raw('SUM(m.settlement_standard_value) as settlement_standard_value'), DB::raw('SUM(m.standard_sale) as standard_sale'), DB::raw('SUM(m.service_quantity) as service_quantity'), DB::raw('SUM(m.service_quantity_value) as service_quantity_value'), DB::raw('SUM(m.service_standard_sale) as service_standard_sale'), DB::raw('SUM(m.total_quantity) as total_quantity'), DB::raw('SUM(m.total_quantity_value) as total_quantity_value'), DB::raw('SUM(m.total_standard_sale) as total_standard_sale'))
                ->join('sales_employee_plan_months as m', 'm.sale_employee_plan_id', '=', 'e.id')
                ->where('e.status', SalesEmployeePlan::DA_DUYET)
                ->where('e.company_id', $company_id)
                ->where('e.year', $year)
                ->groupBy('sale_department_plan_id', 'm.month')
                ->orderBy('m.month', 'asc')
                ->get();

        $provinces = SalesEmployeePlanProvince::whereIn('sale_department_plan_id', $salesDepartmentPlanIds)
                ->from('sales_employee_plan_provinces as p')
                ->with([
                    'province'
                ])
                ->join('sales_employee_plan_months as m', 'm.id', '=', 'p.sale_employee_plan_month_id')
                ->join('sales_employee_plans as e', 'e.id', '=', 'm.sale_employee_plan_id')
                ->select('sale_department_plan_id', 'e.id', 'm.month', 'p.province_id', DB::raw('SUM(p.order_quantity) as order_quantity'), DB::raw('SUM(p.order_quantity_value) as order_quantity_value'), DB::raw('SUM(p.standard_sale) as standard_sale'), DB::raw('SUM(p.settlement_standard_value) as settlement_standard_value'), DB::raw('SUM(p.service_quantity) as service_quantity'), DB::raw('SUM(p.service_standard_sale) as service_standard_sale'), DB::raw('SUM(p.service_quantity_value) as service_quantity_value'), DB::raw('SUM(p.total_quantity) as total_quantity'),  DB::raw('SUM(p.total_quantity_value) as total_quantity_value'), DB::raw('SUM(p.total_standard_sale) as total_standard_sale'))
                ->where('e.status', SalesEmployeePlan::DA_DUYET)
                ->where('e.company_id', $company_id)
                ->where('e.year', $year)
            ->groupBy('sale_department_plan_id', 'm.month', 'p.province_id')
            ->get();
        $customer_obj = SalesEmployeePlanCustomer::whereIn('e.sale_department_plan_id', $salesDepartmentPlanIds)
            ->from('sales_employee_plan_customers as c')
            ->join('sales_employee_plan_provinces as p', 'p.id', '=', 'c.sale_employee_plan_province_id')
            ->join('sales_employee_plan_months as m', 'm.id', '=', 'p.sale_employee_plan_month_id')
            ->join('sales_employee_plans as e', 'e.id', '=', 'm.sale_employee_plan_id')
            ->select('sale_department_plan_id', 'm.month', 'p.province_id', 'c.id', 'c.customer_id', 'c.customer_name', 'c.customer_contact', 'c.customer_code',  'c.order_quantity', 'c.order_quantity_value', 'c.standard_sale', 'c.service_quantity', 'c.service_quantity_value', 'c.service_standard_sale', 'c.total_quantity_value', 'c.total_quantity', 'c.total_standard_sale', 'c.settlement_standard_value')
            ->where('e.status', SalesEmployeePlan::DA_DUYET)
            ->where('e.company_id', $company_id)
            ->where('e.year', $year)
            ->get();
        foreach ($objects as $o) {
            $provinceIdDep = [];
            $customerDep = [];
            $customerCommonDep = [];
            $customerNewsDep = [];
            $emp = $emps->where('sale_department_plan_id', $o->id)->values();
            $o->months = $emp;
            foreach ($o->months as $pr) {
                $province = $provinces->where('sale_department_plan_id', $pr->sale_department_plan_id)
                    ->where('month', $pr->month)
                    ->values();

                $pr->provinces = $province;
                foreach ($pr->provinces as $cu) {
                    $provinceId[] = $cu->province_id;
                    $provinceIdDep[] = $cu->province_id;
                    $customers = new Collection();
                    $customer_ary = $customer_obj->where('sale_department_plan_id', $cu->sale_department_plan_id)
                        ->where('month', $cu->month)
                        ->where('province_id', $cu->province_id)
                        ->values()
                        ->toArray();
                    foreach ($customer_ary as $c) {
                        if ($c['customer_contact'] ?? '') {
                            $co = $customers->where('customer_name', $c['customer_name'])
                                ->where('customer_contact', $c['customer_contact'])
                                ->first();
                        } else {
                            $co = $customers->where('customer_name', $c['customer_name'])
                                ->first();
                        }
                        if ($c['customer_id'] ?? '') {
                            // Tính khách cho phòng ban
                            $customerDep[] = $c['customer_id'];
                            $customer[] =  $c['customer_id'];
                            if (!($c['customer_contact'] ?? '')) {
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
                            $sales_employee_plan_customers_id = [$c['id']];
                            $merged_sales_employee_plan_customers_id = array_unique(array_merge($co['sales_employee_plan_customers_id'] ?? [], $sales_employee_plan_customers_id));
                            $co['sales_employee_plan_customers_id'] = array_values($merged_sales_employee_plan_customers_id);
                            $co['order_quantity'] += $c['order_quantity'];
                            $co['order_quantity_value'] += $c['order_quantity_value'];
                            $co['standard_sale'] += $c['standard_sale'];
                            $co['service_quantity'] += $c['service_quantity'];
                            $co['service_quantity_value'] += $c['service_quantity_value'];
                            $co['service_standard_sale'] += $c['service_standard_sale'];
                            $co['total_quantity_value'] += $c['total_quantity_value'];
                            $co['total_quantity'] += $c['total_quantity'];
                            $co['total_standard_sale'] += $c['total_standard_sale'];
                            $co['settlement_standard_value'] += $c['settlement_standard_value'];
                        } else {
                            $sales_employee_plan_customers_id = [$c['id']];
                            $c['sales_employee_plan_customers_id'] = $sales_employee_plan_customers_id;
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


    public static function getPlanDetail($sale_employee_plan_customer_id) {
        $objects = SalesEmployeePlanCustomer::whereIn('id', $sale_employee_plan_customer_id)->get();
        foreach ($objects as $o) {
            $o->b_order_quantity = $o->order_quantity;
            $o->b_order_quantity_value = $o->order_quantity_value;
            $o->b_standard_sale = $o->b_standard_sale;
            $o->b_service_quantity = $o->service_quantity;
            $o->b_service_quantity_value = $o->service_quantity_value;
            $o->b_service_standard_sale = $o->service_standard_sale;
            $o->b_total_quantity = $o->total_quantity;
            $o->b_total_quantity_value = $o->total_quantity_value;
            $o->b_total_standard_sale = $o->total_standard_sale;
            $o->b_settlement_standard_value = $o->settlement_standard_value;
            $e = SalesEmployeePlan::with([
                'department',
                'employee_create'=> withInfo(true),
                'approve_created' => withInfo(true)
            ])
                ->where('id', $o->sale_employee_plan_id)
                ->first();
            $o->department_name = $e->department->name;
            $o->fullname = $e->employee_create->info->code . '-' . $e->employee_create->info->fullname;
        }
		return $objects;
    }

    public static function getDataForEdit($id) {
        $object = self::where('id', $id)
            ->with([
                'sales' => function($q) {
                    $q->select('*', DB::raw('(CASE WHEN employee_id IS NOT NULL THEN 1 ELSE 0 END) as flag'))
                        ->with([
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
            ])
            ->first();
        foreach ($object->sales as $k => $o) {
            if ($o->employee_id) {
                $o->fullname = $o->employee_create->fullname;
            }
        }
		return $object;
    }

    public static function searchByFilter($request) {
        $select = [
            'sd.id', 'sd.code', 'department_id', 'sd.status', 'sd.year', 'sd.created_at', 'sd.approved_by', 'sd.approved_time', 'sd.created_by', 'sd.employee_id',
            'sd.total_quantity', 'sd.total_quantity_value', 'sd.total_standard_sale', 'sd.sales_company_plan_id'
        ];
        $result = self::from('sales_department_plans as sd')
            ->with([
                'department',
                'employee_create'=> withInfo(true),
                'approve_created' => withInfo(true)
            ]);

        if ($request->_type == 'for-approved') {
            $result->where('status', SalesDepartmentPlan::CHO_DUYET)->where('company_id', Auth::user()->info->company_id);
        } else {
            if (auth()->user()->can('Xem danh sách kế hoạch bán hàng theo tổng công ty')) {
            } else if (auth()->user()->can('Xem danh sách kế hoạch bán hàng theo công ty')) {
                $result->where('company_id', auth()->user()->info->company_id);
            } else if (auth()->user()->can('Xem danh sách kế hoạch bán hàng theo phòng ban')) {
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
            $result = $result->where('code', 'like', '%' . $request->code . '%');
        }
        if (!empty($request->year)) {
            $result = $result->where('year', $request->year);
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

        if (strlen($request->status) > 0) {
            $result = $result->where('status', $request->status);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result->select($select);
    }

    public function canEdit() {
        return $this->status == 1 && $this->created_by == auth()->user()->id;
    }

    public function canApprove() {
        if ($this->status == 2 && auth()->user()->can('Duyệt kế hoạch bán hàng phòng'))  return true;
        if ($this->status == 2 && auth()->user()->hasRole('Super Admin')) return true;
        return false;
    }

    public function canCancelApprove() {
        return $this->status == 3 && $this->approved_by == auth()->user()->id && Auth::user()->can('Duyệt kế hoạch bán hàng phòng');
    }

    public function canView() {
        if (Auth::user()->hasRole('Super Admin')) return true;
        if ($this->created_by == Auth::user()->id) return true;
        if (Auth::user()->id == $this->approver_id) return true;
        if (Auth::user()->id == $this->department_approver_id) return true;
        if (Auth::user()->can('Xem danh sách kế hoạch bán hàng theo phòng ban') && Auth::user()->info->department_id == $this->department_id) return true;
        if (Auth::user()->can('Xem danh sách kế hoạch bán hàng theo công ty') && Auth::user()->info->company_id == $this->company_id) return true;
        if (Auth::user()->can('Xem danh sách kế hoạch bán hàng theo tổng công ty')) return true;
        if ($this->canApprove()) return true;
        return false;
    }

    public static function getListTableAttribute($objects) {
        $data = '';

        foreach ($objects as $index => $object) {
            $data = $data.'<tr>';
            $data = $data.'<td style="border: 1px solid black; text-align: center;">'.($index + 1).'</td>';
            $data = $data.'<td style="border: 1px solid black">'.($object->code).'</td>';
            $data = $data.'<td style="border: 1px solid black; text-align: right">'.($object->year).'</td>';
            $data = $data.'<td style="border: 1px solid black">'.($object->department->name).'</td>';
            $data = $data.'<td style="border: 1px solid black; text-align: right">'.formatCurrency($object->total_quantity).'</td>';
            $data = $data.'<td style="border: 1px solid black; text-align: right">'.formatCurrency($object->total_quantity_value).'</td>';
            $data = $data.'<td style="border: 1px solid black; text-align: right">'.formatCurrency($object->total_standard_sale).'</td>';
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
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>SL hợp đồng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 180px"><b>DS theo HĐ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 180px"><b>DS tiêu chuẩn</b></td>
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
            $result['PHONG_BAN'] = $object->department_name;
            $result['NGAY_LAP'] = Carbon::parse($object->created_at)->format('d/m/Y');

        } else if($type == 'province' || $type == 'month') {
            $result['SO_PHIEU'] = $object->summary['code'];
            $result['NAM'] = $object->summary['year'];
            $result['PHONG_BAN'] = $object->summary['department_name'];
            $result['NGAY_LAP'] = Carbon::parse($object->summary['created_at'])->format('d/m/Y');

        }
        $result['CHI_TIET'] = (new SalesDepartmentPlan())->getProductTableAttribute($object, $type, $request);

        return $result;
    }

    public function getProductTableAttribute($object, $type, $request) {
        $data = '';
        $total_number_customer = 0;
        $total_number_new_customer = 0;
        $total_number_common_customer = 0;
        $total_number_province = 0;
        if ($type == 'detail' || $type == 'total') {
            foreach ($object->sales as $key => $item) {
            $number_customer = $item->months->reduce(function ($acc, $cur) {
                return $cur->provinces->reduce(function ($acc1, $cur1) {
                    return $cur1->customers->reduce(function ($acc2, $cur2) {
                        if (isset($cur2['customer_name']) || isset($cur2['customer_fullname'])) {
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
                $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($item['settlement_standard_value'] != 0 ? formatCurrency($item['settlement_standard_value']) : '').'</td>';
                $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($item['order_quantity'] != 0 ? formatCurrency($item['order_quantity']) : '').'</td>';
                $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($item['order_quantity_value'] != 0 ? formatCurrency($item['order_quantity_value']) : '').'</td>';
                $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($item['standard_sale'] != 0 ? formatCurrency($item['standard_sale']) : '').'</td>';
                $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($item['service_quantity'] != 0 ? formatCurrency($item['service_quantity']) : '').'</td>';
                $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($item['service_quantity_value'] != 0 ? formatCurrency($item['service_quantity_value']) : '').'</td>';
                $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($item['service_standard_sale'] != 0 ? formatCurrency($item['service_standard_sale']) : '').'</td>';
                $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($item['total_quantity'] != 0 ? formatCurrency($item['total_quantity']) : '').'</td>';
                $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($item['total_quantity_value'] != 0 ? formatCurrency($item['total_quantity_value']) : '').'</td>';
                $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($item['total_standard_sale'] != 0 ? formatCurrency($item['total_standard_sale']) : '').'</td>';
                $data = $data.'</tr>';
            }
            if ($type == 'detail') {
                $data = $data.'<tr>';
                $data = $data.'<td class="v-align-middle text-center; border: 1px solid black;"><b>'.($key + 1).'</b></td>';
                $data = $data.'<td style="border: 1px solid black;" colspan="5"><b>'. $item['fullname'] .' - '. formatCurrency($number_province) .' thị trường - '. formatCurrency($number_customer) .' khách - '. formatCurrency($number_new_customer) .' khách mới khai thác - '. formatCurrency($number_common_customer) .' khách hàng chung</b></td>';
                $data = $data.'<td style="text-align: right; border: 1px solid black;" ><b>'.($item['settlement_standard_value'] != 0 ? formatCurrency($item['settlement_standard_value']) : '').'</b></td>';
                $data = $data.'<td style="text-align: right; border: 1px solid black;" ><b>'.($item['order_quantity'] != 0 ? formatCurrency($item['order_quantity']) : '').'</b></td>';
                $data = $data.'<td style="text-align: right; border: 1px solid black;" ><b>'.($item['order_quantity_value'] != 0 ? formatCurrency($item['order_quantity_value']) : '').'</b></td>';
                $data = $data.'<td style="text-align: right; border: 1px solid black;" ><b>'.($item['standard_sale'] != 0 ? formatCurrency($item['standard_sale']) : '').'</b></td>';
                $data = $data.'<td style="text-align: right; border: 1px solid black;" ><b>'.($item['service_quantity'] != 0 ? formatCurrency($item['service_quantity']) : '').'</b></td>';
                $data = $data.'<td style="text-align: right; border: 1px solid black;" ><b>'.($item['service_quantity_value'] != 0 ? formatCurrency($item['service_quantity_value']) : '').'</b></td>';
                $data = $data.'<td style="text-align: right; border: 1px solid black;" ><b>'.($item['service_standard_sale'] != 0 ? formatCurrency($item['service_standard_sale']) : '').'</b></td>';
                $data = $data.'<td style="text-align: right; border: 1px solid black;" ><b>'.($item['total_quantity'] != 0 ? formatCurrency($item['total_quantity']) : '').'</b></td>';
                $data = $data.'<td style="text-align: right; border: 1px solid black;" ><b>'.($item['total_quantity_value'] != 0 ? formatCurrency($item['total_quantity_value']) : '').'</b></td>';
                $data = $data.'<td style="text-align: right; border: 1px solid black;" ><b>'.($item['total_standard_sale'] != 0 ? formatCurrency($item['total_standard_sale']) : '').'</b></td>';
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
                    $data = $data.'<td class="v-align-middle" style="border: 1px solid black; white-space: nowrap;" rowspan="'.$rowspan.'"> Tháng '.$month['month'].'<br><span style="color: #3498db; white-space: nowrap;">('.$rowspan.' khách)</span></td>';
                    $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" rowspan="'.$rowspan_province.'">'.$province_shift['province_name'].'<br><span style="color: #3498db; white-space: nowrap;">('.$rowspan_province.' khách)</span></td>';
                    $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer_shift['customer_code'].'-'.$customer_shift['customer_name'].'</td>';
                    $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer_shift['customer_contract'].'</td>';
                    $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer_type.'</td>';
                    $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($customer_shift['settlement_standard_value'] != 0 ? formatCurrency($customer_shift['settlement_standard_value']) : '').'</td>';
                    $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($customer_shift['order_quantity'] != 0 ? formatCurrency($customer_shift['order_quantity']) : '').'</td>';
                    $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($customer_shift['order_quantity_value'] != 0 ? formatCurrency($customer_shift['order_quantity_value']) : '').'</td>';
                    $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($customer_shift['standard_sale'] != 0 ? formatCurrency($customer_shift['standard_sale']) : '').'</td>';
                    $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($customer_shift['service_quantity'] != 0 ? formatCurrency($customer_shift['service_quantity']) : '').'</td>';
                    $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($customer_shift['service_quantity_value'] != 0 ? formatCurrency($customer_shift['service_quantity_value']) : '').'</td>';
                    $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($customer_shift['service_standard_sale'] != 0 ? formatCurrency($customer_shift['service_standard_sale']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;" rowspan="'.$rowspan.'">'.($customer_shift['total_quantity'] != 0 ? formatCurrency($month['total_quantity']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;" rowspan="'.$rowspan.'">'.($customer_shift['total_quantity_value'] != 0 ? formatCurrency($month['total_quantity_value']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;" rowspan="'.$rowspan.'">'.($customer_shift['total_standard_sale'] != 0 ? formatCurrency($month['total_standard_sale']) : '').'</td>';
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
                        $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer['customer_code'].'-'.$customer['customer_name'].'</td>';
                        $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer['customer_contract'].'</td>';
                        $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer_type.'</td>';
                        $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($customer['settlement_standard_value'] != 0 ? formatCurrency($customer['settlement_standard_value']) : '').'</td>';
                        $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($customer['order_quantity'] != 0 ? formatCurrency($customer['order_quantity']) : '').'</td>';
                        $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($customer['order_quantity_value'] != 0 ? formatCurrency($customer['order_quantity_value']) : '').'</td>';
                        $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($customer['standard_sale'] != 0 ? formatCurrency($customer['standard_sale']) : '').'</td>';
                        $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($customer['service_quantity'] != 0 ? formatCurrency($customer['service_quantity']) : '').'</td>';
                        $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($customer['service_quantity_value'] != 0 ? formatCurrency($customer['service_quantity_value']) : '').'</td>';
                        $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($customer['service_standard_sale'] != 0 ? formatCurrency($customer['service_standard_sale']) : '').'</td>';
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
                        $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer_shift['customer_code'].'-'.$customer_shift['customer_name'].'</td>';
                        $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer_shift['customer_contract'].'</td>';
                        $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer_type.'</td>';
                        $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($customer_shift['settlement_standard_value'] != 0 ? formatCurrency($customer_shift['settlement_standard_value']) : '').'</td>';
                        $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($customer_shift['order_quantity'] != 0 ? formatCurrency($customer_shift['order_quantity']) : '').'</td>';
                        $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($customer_shift['order_quantity_value'] != 0 ? formatCurrency($customer_shift['order_quantity_value']) : '').'</td>';
                        $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($customer_shift['standard_sale'] != 0 ? formatCurrency($customer_shift['standard_sale']) : '').'</td>';
                        $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($customer_shift['service_quantity'] != 0 ? formatCurrency($customer_shift['service_quantity']) : '').'</td>';
                        $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($customer_shift['service_quantity_value'] != 0 ? formatCurrency($customer_shift['service_quantity_value']) : '').'</td>';
                        $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($customer_shift['service_standard_sale'] != 0 ? formatCurrency($customer_shift['service_standard_sale']) : '').'</td>';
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
                            $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer['customer_code'].'-'.$customer['customer_name'].'</td>';
                            $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer['customer_contract'].'</td>';
                            $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer_type.'</td>';
                            $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($customer['settlement_standard_value'] != 0 ? formatCurrency($customer['settlement_standard_value']) : '').'</td>';
                            $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($customer['order_quantity'] != 0 ? formatCurrency($customer['order_quantity']) : '').'</td>';
                            $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($customer['order_quantity_value'] != 0 ? formatCurrency($customer['order_quantity_value']) : '').'</td>';
                            $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($customer['standard_sale'] != 0 ? formatCurrency($customer['standard_sale']) : '').'</td>';
                            $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($customer['service_quantity'] != 0 ? formatCurrency($customer['service_quantity']) : '').'</td>';
                            $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($customer['service_quantity_value'] != 0 ? formatCurrency($customer['service_quantity_value']) : '').'</td>';
                            $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.($customer['service_standard_sale'] != 0 ? formatCurrency($customer['service_standard_sale']) : '').'</td>';
                            $data = $data.'</tr>';
                        }
                    }

                }
            }
            $total_number_customer += $number_customer;
            $total_number_common_customer += $number_common_customer;
            $total_number_new_customer += $number_new_customer;
            }

            $totalUniqueProvinceIds = [];
            $total_number_province = $object->sales->reduce(function ($a, $c) use (&$totalUniqueProvinceIds) {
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

            $result = '<table style="width: 100%; font-size: 14px;">
                <thead>
                    <tr>
                        <td style="text-align: center; border: 1px solid black" rowspan="2"><b>STT</b></td>
                        <td style="text-align: center; border: 1px solid black" rowspan="2"><b>Tháng</b></td>
                        <td style="text-align: center; border: 1px solid black" rowspan="2"><b>Tỉnh/TP</b></td>
                        <td style="text-align: center; border: 1px solid black" rowspan="2"><b>Khách hàng</b></td>
                        <td style="text-align: center; border: 1px solid black" rowspan="2"><b>Người liên hệ</b></td>
                        <td style="text-align: center; border: 1px solid black" rowspan="2"><b>Phân loại khách</b></td>
                        <td style="text-align: center; border: 1px solid black" rowspan="2"><b>DS tiêu chuẩn quyết toán</b></td>
                        <td style="text-align: center; border: 1px solid black" colspan="3"><b>Hợp đồng hàng hóa</b></td>
                        <td style="text-align: center; border: 1px solid black" colspan="3"><b>Hợp đồng dịch vụ</b></td>
                        <td style="text-align: center; border: 1px solid black" colspan="3"><b>Tổng cộng</b></td>
                    </tr>
                    <tr>
                        <td style="text-align: center; border: 1px solid black"><b>SL</b></td>
                        <td style="text-align: center; border: 1px solid black"><b>DS theo HĐ</b></td>
                        <td style="text-align: center; border: 1px solid black"><b>DS tiêu chuẩn</b></td>
                        <td style="text-align: center; border: 1px solid black"><b>SL</b></td>
                        <td style="text-align: center; border: 1px solid black"><b>DS theo HĐ</b></td>
                        <td style="text-align: center; border: 1px solid black"><b>DS tiêu chuẩn</b></td>
                        <td style="text-align: center; border: 1px solid black"><b>SL</b></td>
                        <td style="text-align: center; border: 1px solid black"><b>DS theo HĐ</b></td>
                        <td style="text-align: center; border: 1px solid black"><b>DS tiêu chuẩn</b></td>
                    </tr>
                    <tr>
                        <td style="text-align: center; border: 1px solid black;" colspan="6"><b>'.$object->department_name.' - '. formatCurrency($object['number_employee_old']) .' nhân sự - '. formatCurrency($object['number_employee_new']) .' nhân sự mới - '. formatCurrency($total_number_customer) .' khách - '. formatCurrency($total_number_new_customer) .' khách mới - '. formatCurrency($total_number_province) .' thị trường </b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>'.($object['settlement_standard_value'] != 0 ? formatCurrency($object['settlement_standard_value']) : '').'</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>'.($object['order_quantity'] != 0 ? formatCurrency($object['order_quantity']) : '').'</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>'.($object['order_quantity_value'] != 0 ? formatCurrency($object['order_quantity_value']) : '').'</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>'.($object['standard_sale'] != 0 ? formatCurrency($object['standard_sale']) : '').'</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>'.($object['service_quantity'] != 0 ? formatCurrency($object['service_quantity']) : '').'</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>'.($object['service_quantity_value'] != 0 ? formatCurrency($object['service_quantity_value']) : '').'</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>'.($object['service_standard_sale'] != 0 ? formatCurrency($object['service_standard_sale']) : '').'</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>'.($object['total_quantity'] != 0 ? formatCurrency($object['total_quantity']) : '').'</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>'.($object['total_quantity_value'] != 0 ? formatCurrency($object['total_quantity_value']) : '').'</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>'.($object['total_standard_sale'] != 0 ? formatCurrency($object['total_standard_sale']) : '').'</b></td>
                    </tr>
                </thead>
                <tbody>'
                .$data.
                '
                </tbody>
            </table>';
        } else if($type == 'province' || $type == 'month') {
            if ($type == 'province') {
                $data = $data.'<tr>';
                $data = $data.'<td class="v-align-middle" style="border: 1px solid black; text-transform: uppercase;" rowspan="2" colspan="2"><b>'.$object->summary['department_name'].'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>Chỉ tiêu giao</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>-</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['target_product_customer_number'] != 0 ? formatCurrency($object->summary['target_product_customer_number']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>-</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['target_product_quantity_value'] != 0 ? formatCurrency($object->summary['target_product_quantity_value']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['target_service_customer_number'] != 0 ? formatCurrency($object->summary['target_service_customer_number']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>-</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['target_service_quantity_value'] != 0 ? formatCurrency($object->summary['target_service_quantity_value']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['target_total_customer_number'] != 0 ? formatCurrency($object->summary['target_total_customer_number']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>-</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['target_total_quantity_value'] != 0 ? formatCurrency($object->summary['target_total_quantity_value']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['manufacturer_target_product_customer_number'] != 0 ? formatCurrency($object->summary['manufacturer_target_product_customer_number']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>-</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['manufacturer_target_product_quantity_value'] != 0 ? formatCurrency($object->summary['manufacturer_target_product_quantity_value']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['manufacturer_target_service_customer_number'] != 0 ? formatCurrency($object->summary['manufacturer_target_service_customer_number']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>-</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['manufacturer_target_service_quantity_value'] != 0 ? formatCurrency($object->summary['manufacturer_target_service_quantity_value']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['diffrent_target_product_customer_number'] != 0 ? formatCurrency($object->summary['diffrent_target_product_customer_number']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>-</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['diffrent_target_product_quantity_value'] != 0 ? formatCurrency($object->summary['diffrent_target_product_quantity_value']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['diffrent_target_service_customer_number'] != 0 ? formatCurrency($object->summary['diffrent_target_service_customer_number']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>-</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['diffrent_target_service_quantity_value'] != 0 ? formatCurrency($object->summary['diffrent_target_service_quantity_value']) : '').'</b></td>';
                $data = $data.'</tr>';
                $data = $data.'<tr>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>Tổng KH</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['settlement_standard_value'] != 0 ? formatCurrency($object->summary['settlement_standard_value']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['product_number_customer'] != 0 ? formatCurrency($object->summary['product_number_customer']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['order_quantity'] != 0 ? formatCurrency($object->summary['order_quantity']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['standard_sale'] != 0 ? formatCurrency($object->summary['standard_sale']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['service_number_customer'] != 0 ? formatCurrency($object->summary['service_number_customer']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['service_quantity'] != 0 ? formatCurrency($object->summary['service_quantity']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['service_standard_sale'] != 0 ? formatCurrency($object->summary['service_standard_sale']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['total_number_customer'] != 0 ? formatCurrency($object->summary['total_number_customer']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['total_quantity'] != 0 ? formatCurrency($object->summary['total_quantity']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['total_standard_value'] != 0 ? formatCurrency($object->summary['total_standard_value']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['manufacturer_number_customer'] != 0 ? formatCurrency($object->summary['manufacturer_number_customer']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['manufacturer_order_quantity'] != 0 ? formatCurrency($object->summary['manufacturer_order_quantity']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['manufacturer_standard_sale'] != 0 ? formatCurrency($object->summary['manufacturer_standard_sale']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['manufacturer_service_number_customer'] != 0 ? formatCurrency($object->summary['manufacturer_service_number_customer']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['manufacturer_service_quantity'] != 0 ? formatCurrency($object->summary['manufacturer_service_quantity']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['manufacturer_service_standard_sale'] != 0 ? formatCurrency($object->summary['manufacturer_service_standard_sale']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['diffrent_number_customer'] != 0 ? formatCurrency($object->summary['diffrent_number_customer']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['diffrent_order_quantity'] != 0 ? formatCurrency($object->summary['diffrent_order_quantity']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['diffrent_standard_sale'] != 0 ? formatCurrency($object->summary['diffrent_standard_sale']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['diffrent_service_number_customer'] != 0 ? formatCurrency($object->summary['diffrent_service_number_customer']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['diffrent_service_quantity'] != 0 ? formatCurrency($object->summary['diffrent_service_quantity']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['diffrent_service_standard_sale'] != 0 ? formatCurrency($object->summary['diffrent_service_standard_sale']) : '').'</b></td>';
                $data = $data.'</tr>';

                ksort($object->data);
                $provinces = array_values($object->data);
                foreach ($provinces as $indexProvince => $province) {

                    $province['totals']['productNumberCustomer'] = count($province['totals']['product_customer_names']);
                    $province['totals']['serviceNumberCustomer'] = count($province['totals']['service_customer_names']);
                    $province['totals']['totalNumberCustomer'] = count($province['totals']['total_customer_names']);
                    $province['manufacturer']['manufacturerNumberCustomer'] = count($province['manufacturer']['manufacturer_product_customer_names']);
                    $province['manufacturer']['manufacturerServiceNumberCustomer'] = count($province['manufacturer']['manufacturer_service_customer_names']);
                    $province['diffrent']['diffrentNumberCustomer'] = count($province['diffrent']['diffrent_product_customer_names']);
                    $province['diffrent']['diffrentServiceNumberCustomer'] = count($province['diffrent']['diffrent_service_customer_names']);

                    $data = $data.'<tr>';
                    $data = $data.'<td class="v-align-middle text-center; border: 1px solid black;" rowspan="2"><b>'.($indexProvince + 1).'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="border: 1px solid black; text-transform: uppercase;" rowspan="2"><b>'.$province['province_name'].'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>Chỉ tiêu giao</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>-</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['totals']['target_product_customer_number'] != 0 ? formatCurrency($province['totals']['target_product_customer_number']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>-</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['totals']['target_product_quantity_value'] != 0 ? formatCurrency($province['totals']['target_product_quantity_value']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['totals']['target_service_customer_number'] != 0 ? formatCurrency($province['totals']['target_service_customer_number']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>-</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['totals']['target_service_quantity_value'] != 0 ? formatCurrency($province['totals']['target_service_quantity_value']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['totals']['target_total_customer_number'] != 0 ? formatCurrency($province['totals']['target_total_customer_number']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>-</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['totals']['target_total_quantity_value'] != 0 ? formatCurrency($province['totals']['target_total_quantity_value']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['manufacturer']['target_product_customer_number'] != 0 ? formatCurrency($province['manufacturer']['target_product_customer_number']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>-</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['manufacturer']['target_product_quantity_value'] != 0 ? formatCurrency($province['manufacturer']['target_product_quantity_value']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['manufacturer']['target_service_customer_number'] != 0 ? formatCurrency($province['manufacturer']['target_service_customer_number']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>-</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['manufacturer']['target_service_quantity_value'] != 0 ? formatCurrency($province['manufacturer']['target_service_quantity_value']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['diffrent']['target_product_customer_number'] != 0 ? formatCurrency($province['diffrent']['target_product_customer_number']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>-</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['diffrent']['target_product_quantity_value'] != 0 ? formatCurrency($province['diffrent']['target_product_quantity_value']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['diffrent']['target_service_customer_number'] != 0 ? formatCurrency($province['diffrent']['target_service_customer_number']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>-</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['diffrent']['target_service_quantity_value'] != 0 ? formatCurrency($province['diffrent']['target_service_quantity_value']) : '').'</b></td>';
                    $data = $data.'</tr>';
                    $data = $data.'<tr>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>Tổng KH</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['totals']['settlement_standard_value'] != 0 ? formatCurrency($province['totals']['settlement_standard_value']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['totals']['productNumberCustomer'] != 0 ? formatCurrency($province['totals']['productNumberCustomer']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['totals']['order_quantity'] != 0 ? formatCurrency($province['totals']['order_quantity']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['totals']['standard_sale'] != 0 ? formatCurrency($province['totals']['standard_sale']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['totals']['serviceNumberCustomer'] != 0 ? formatCurrency($province['totals']['serviceNumberCustomer']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['totals']['service_quantity'] != 0 ? formatCurrency($province['totals']['service_quantity']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['totals']['service_standard_sale'] != 0 ? formatCurrency($province['totals']['service_standard_sale']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['totals']['totalNumberCustomer'] != 0 ? formatCurrency($province['totals']['totalNumberCustomer']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['totals']['total_quantity'] != 0 ? formatCurrency($province['totals']['total_quantity']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['totals']['total_standard_value'] != 0 ? formatCurrency($province['totals']['total_standard_value']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['manufacturer']['manufacturerNumberCustomer'] != 0 ? formatCurrency($province['manufacturer']['manufacturerNumberCustomer']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['manufacturer']['manufacturer_order_quantity'] != 0 ? formatCurrency($province['manufacturer']['manufacturer_order_quantity']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['manufacturer']['manufacturer_standard_sale'] != 0 ? formatCurrency($province['manufacturer']['manufacturer_standard_sale']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['manufacturer']['manufacturerServiceNumberCustomer'] != 0 ? formatCurrency($province['manufacturer']['manufacturerServiceNumberCustomer']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['manufacturer']['manufacturer_service_quantity'] != 0 ? formatCurrency($province['manufacturer']['manufacturer_service_quantity']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['manufacturer']['manufacturer_service_standard_sale'] != 0 ? formatCurrency($province['manufacturer']['manufacturer_service_standard_sale']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['diffrent']['diffrentNumberCustomer'] != 0 ? formatCurrency($province['diffrent']['diffrentNumberCustomer']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['diffrent']['diffrent_order_quantity'] != 0 ? formatCurrency($province['diffrent']['diffrent_order_quantity']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['diffrent']['diffrent_standard_sale'] != 0 ? formatCurrency($province['diffrent']['diffrent_standard_sale']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['diffrent']['diffrentServiceNumberCustomer'] != 0 ? formatCurrency($province['diffrent']['diffrentServiceNumberCustomer']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['diffrent']['diffrent_service_quantity'] != 0 ? formatCurrency($province['diffrent']['diffrent_service_quantity']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['diffrent']['diffrent_service_standard_sale'] != 0 ? formatCurrency($province['diffrent']['diffrent_service_standard_sale']) : '').'</b></td>';
                    $data = $data.'</tr>';

                    ksort($province['months']);
                    $months = array_values($province['months']);
                    foreach ($months as $indexMonth => $month) {

                        $month['NumberCustomer'] = count($month['customer_names']);
                        $month['productNumberCustomer'] = count($month['product_customer_names']);
                        $month['serviceNumberCustomer'] = count($month['service_customer_names']);
                        $month['totalNumberCustomer'] = count($month['total_customer_names']);
                        $month['manufacturerNumberCustomer'] = count($month['manufacturer_product_customer_names']);
                        $month['manufacturerServiceNumberCustomer'] = count($month['manufacturer_service_customer_names']);
                        $month['diffrentNumberCustomer'] = count($month['diffrent_product_customer_names']);
                        $month['diffrentServiceNumberCustomer'] = count($month['diffrent_service_customer_names']);

                        $data = $data.'<tr>';
                        $data = $data.'<td class="v-align-middle text-center; border: 1px solid black;">'.($indexProvince + 1).'.'.($indexMonth + 1).'</td>';
                        $data = $data.'<td class="v-align-middle" style="border: 1px solid black;"> Tháng '.$month['month'].'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">-</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['settlement_standard_value'] != 0 ? formatCurrency($month['settlement_standard_value']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['productNumberCustomer'] != 0 ? formatCurrency($month['productNumberCustomer']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['order_quantity'] != 0 ? formatCurrency($month['order_quantity']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['standard_sale'] != 0 ? formatCurrency($month['standard_sale']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['serviceNumberCustomer'] != 0 ? formatCurrency($month['serviceNumberCustomer']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['service_quantity'] != 0 ? formatCurrency($month['service_quantity']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['service_standard_sale'] != 0 ? formatCurrency($month['service_standard_sale']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['totalNumberCustomer'] != 0 ? formatCurrency($month['totalNumberCustomer']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['total_quantity'] != 0 ? formatCurrency($month['total_quantity']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['total_standard_value'] != 0 ? formatCurrency($month['total_standard_value']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['manufacturerNumberCustomer'] != 0 ? formatCurrency($month['manufacturerNumberCustomer']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['manufacturer_order_quantity'] != 0 ? formatCurrency($month['manufacturer_order_quantity']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['manufacturer_standard_sale'] != 0 ? formatCurrency($month['manufacturer_standard_sale']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['manufacturerServiceNumberCustomer'] != 0 ? formatCurrency($month['manufacturerServiceNumberCustomer']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['manufacturer_service_quantity'] != 0 ? formatCurrency($month['manufacturer_service_quantity']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['manufacturer_service_standard_sale'] != 0 ? formatCurrency($month['manufacturer_service_standard_sale']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['diffrentNumberCustomer'] != 0 ? formatCurrency($month['diffrentNumberCustomer']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['diffrent_order_quantity'] != 0 ? formatCurrency($month['diffrent_order_quantity']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['diffrent_standard_sale'] != 0 ? formatCurrency($month['diffrent_standard_sale']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['diffrentServiceNumberCustomer'] != 0 ? formatCurrency($month['diffrentServiceNumberCustomer']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['diffrent_service_quantity'] != 0 ? formatCurrency($month['diffrent_service_quantity']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['diffrent_service_standard_sale'] != 0 ? formatCurrency($month['diffrent_service_standard_sale']) : '').'</td>';
                        $data = $data.'</tr>';

                        if (isset($request->expand) && $request->expand) {
                            ksort($month['employee_ids']);
                            $employees = array_values($month['employee_ids']);
                            foreach ($employees as $indexEmployee => $employee) {

                                $employee['NumberCustomer'] = count($employee['customer_names']);
                                $employee['productNumberCustomer'] = count($employee['product_customer_names']);
                                $employee['serviceNumberCustomer'] = count($employee['service_customer_names']);
                                $employee['totalNumberCustomer'] = count($employee['total_customer_names']);
                                $employee['manufacturerNumberCustomer'] = count($employee['manufacturer_product_customer_names']);
                                $employee['manufacturerServiceNumberCustomer'] = count($employee['manufacturer_service_customer_names']);
                                $employee['diffrentNumberCustomer'] = count($employee['diffrent_product_customer_names']);
                                $employee['diffrentServiceNumberCustomer'] = count($employee['diffrent_service_customer_names']);

                                $data = $data.'<tr>';
                                $data = $data.'<td class="v-align-middle text-center; border: 1px solid black;">'.($indexProvince + 1).'.'.($indexMonth + 1).'.'.($indexEmployee + 1).'</td>';
                                $data = $data.'<td class="v-align-middle" style="border: 1px solid black;">'.$employee['fullname'].'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">-</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['settlement_standard_value'] != 0 ? formatCurrency($employee['settlement_standard_value']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['productNumberCustomer'] != 0 ? formatCurrency($employee['productNumberCustomer']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['order_quantity'] != 0 ? formatCurrency($employee['order_quantity']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['standard_sale'] != 0 ? formatCurrency($employee['standard_sale']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['serviceNumberCustomer'] != 0 ? formatCurrency($employee['serviceNumberCustomer']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['service_quantity'] != 0 ? formatCurrency($employee['service_quantity']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['service_standard_sale'] != 0 ? formatCurrency($employee['service_standard_sale']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['totalNumberCustomer'] != 0 ? formatCurrency($employee['totalNumberCustomer']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['total_quantity'] != 0 ? formatCurrency($employee['total_quantity']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['total_standard_value'] != 0 ? formatCurrency($employee['total_standard_value']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['manufacturerNumberCustomer'] != 0 ? formatCurrency($employee['manufacturerNumberCustomer']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['manufacturer_order_quantity'] != 0 ? formatCurrency($employee['manufacturer_order_quantity']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['manufacturer_standard_sale'] != 0 ? formatCurrency($employee['manufacturer_standard_sale']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['manufacturerServiceNumberCustomer'] != 0 ? formatCurrency($employee['manufacturerServiceNumberCustomer']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['manufacturer_service_quantity'] != 0 ? formatCurrency($employee['manufacturer_service_quantity']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['manufacturer_service_standard_sale'] != 0 ? formatCurrency($employee['manufacturer_service_standard_sale']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['diffrentNumberCustomer'] != 0 ? formatCurrency($employee['diffrentNumberCustomer']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['diffrent_order_quantity'] != 0 ? formatCurrency($employee['diffrent_order_quantity']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['diffrent_standard_sale'] != 0 ? formatCurrency($employee['diffrent_standard_sale']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['diffrentServiceNumberCustomer'] != 0 ? formatCurrency($employee['diffrentServiceNumberCustomer']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['diffrent_service_quantity'] != 0 ? formatCurrency($employee['diffrent_service_quantity']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['diffrent_service_standard_sale'] != 0 ? formatCurrency($employee['diffrent_service_standard_sale']) : '').'</td>';
                                $data = $data.'</tr>';
                            }
                        }
                    }
                }
            } else {
                $data = $data.'<tr>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;" colspan="2"><b>'.$object->summary['department_name'].'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['settlement_standard_value'] != 0 ? formatCurrency($object->summary['settlement_standard_value']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['product_number_customer'] != 0 ? formatCurrency($object->summary['product_number_customer']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['order_quantity'] != 0 ? formatCurrency($object->summary['order_quantity']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['standard_sale'] != 0 ? formatCurrency($object->summary['standard_sale']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['service_number_customer'] != 0 ? formatCurrency($object->summary['service_number_customer']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['service_quantity'] != 0 ? formatCurrency($object->summary['service_quantity']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['service_standard_sale'] != 0 ? formatCurrency($object->summary['service_standard_sale']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['total_number_customer'] != 0 ? formatCurrency($object->summary['total_number_customer']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['total_quantity'] != 0 ? formatCurrency($object->summary['total_quantity']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['total_standard_value'] != 0 ? formatCurrency($object->summary['total_standard_value']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['manufacturer_number_customer'] != 0 ? formatCurrency($object->summary['manufacturer_number_customer']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['manufacturer_order_quantity'] != 0 ? formatCurrency($object->summary['manufacturer_order_quantity']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['manufacturer_standard_sale'] != 0 ? formatCurrency($object->summary['manufacturer_standard_sale']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['manufacturer_service_number_customer'] != 0 ? formatCurrency($object->summary['manufacturer_service_number_customer']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['manufacturer_service_quantity'] != 0 ? formatCurrency($object->summary['manufacturer_service_quantity']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['manufacturer_service_standard_sale'] != 0 ? formatCurrency($object->summary['manufacturer_service_standard_sale']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['diffrent_number_customer'] != 0 ? formatCurrency($object->summary['diffrent_number_customer']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['diffrent_order_quantity'] != 0 ? formatCurrency($object->summary['diffrent_order_quantity']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['diffrent_standard_sale'] != 0 ? formatCurrency($object->summary['diffrent_standard_sale']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['diffrent_service_number_customer'] != 0 ? formatCurrency($object->summary['diffrent_service_number_customer']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['diffrent_service_quantity'] != 0 ? formatCurrency($object->summary['diffrent_service_quantity']) : '').'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($object->summary['diffrent_service_standard_sale'] != 0 ? formatCurrency($object->summary['diffrent_service_standard_sale']) : '').'</b></td>';
                $data = $data.'</tr>';

                ksort($object->data);
                $months = array_values($object->data);
                foreach ($months as $indexMonth => $month) {

                    $month['NumberCustomer'] = count($month['customer_names']);
                    $month['productNumberCustomer'] = count($month['product_customer_names']);
                    $month['serviceNumberCustomer'] = count($month['service_customer_names']);
                    $month['totalNumberCustomer'] = count($month['total_customer_names']);
                    $month['manufacturerNumberCustomer'] = count($month['manufacturer_product_customer_names']);
                    $month['manufacturerServiceNumberCustomer'] = count($month['manufacturer_service_customer_names']);
                    $month['diffrentNumberCustomer'] = count($month['diffrent_product_customer_names']);
                    $month['diffrentServiceNumberCustomer'] = count($month['diffrent_service_customer_names']);

                    $data = $data.'<tr>';
                    $data = $data.'<td class="v-align-middle text-center; border: 1px solid black;"><b>'.($indexMonth + 1).'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="border: 1px solid black; text-transform: uppercase;"><b> Tháng '.$month['month'].'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['settlement_standard_value'] != 0 ? formatCurrency($month['settlement_standard_value']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['productNumberCustomer'] != 0 ? formatCurrency($month['productNumberCustomer']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['order_quantity'] != 0 ? formatCurrency($month['order_quantity']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['standard_sale'] != 0 ? formatCurrency($month['standard_sale']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['serviceNumberCustomer'] != 0 ? formatCurrency($month['serviceNumberCustomer']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['service_quantity'] != 0 ? formatCurrency($month['service_quantity']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['service_standard_sale'] != 0 ? formatCurrency($month['service_standard_sale']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['totalNumberCustomer'] != 0 ? formatCurrency($month['totalNumberCustomer']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['total_quantity'] != 0 ? formatCurrency($month['total_quantity']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['total_standard_value'] != 0 ? formatCurrency($month['total_standard_value']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['manufacturerNumberCustomer'] != 0 ? formatCurrency($month['manufacturerNumberCustomer']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['manufacturer_order_quantity'] != 0 ? formatCurrency($month['manufacturer_order_quantity']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['manufacturer_standard_sale'] != 0 ? formatCurrency($month['manufacturer_standard_sale']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['manufacturerServiceNumberCustomer'] != 0 ? formatCurrency($month['manufacturerServiceNumberCustomer']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['manufacturer_service_quantity'] != 0 ? formatCurrency($month['manufacturer_service_quantity']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['manufacturer_service_standard_sale'] != 0 ? formatCurrency($month['manufacturer_service_standard_sale']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['diffrentNumberCustomer'] != 0 ? formatCurrency($month['diffrentNumberCustomer']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['diffrent_order_quantity'] != 0 ? formatCurrency($month['diffrent_order_quantity']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['diffrent_standard_sale'] != 0 ? formatCurrency($month['diffrent_standard_sale']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['diffrentServiceNumberCustomer'] != 0 ? formatCurrency($month['diffrentServiceNumberCustomer']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['diffrent_service_quantity'] != 0 ? formatCurrency($month['diffrent_service_quantity']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['diffrent_service_standard_sale'] != 0 ? formatCurrency($month['diffrent_service_standard_sale']) : '').'</td>';
                    $data = $data.'</tr>';

                    ksort($month['provinces']);
                    $provinces = array_values($month['provinces']);
                    foreach ($provinces as $indexProvince => $province) {

                        $province['NumberCustomer'] = count($province['customer_names']);
                        $province['productNumberCustomer'] = count($province['product_customer_names']);
                        $province['serviceNumberCustomer'] = count($province['service_customer_names']);
                        $province['totalNumberCustomer'] = count($province['total_customer_names']);
                        $province['manufacturerNumberCustomer'] = count($province['manufacturer_product_customer_names']);
                        $province['manufacturerServiceNumberCustomer'] = count($province['manufacturer_service_customer_names']);
                        $province['diffrentNumberCustomer'] = count($province['diffrent_product_customer_names']);
                        $province['diffrentServiceNumberCustomer'] = count($province['diffrent_service_customer_names']);

                        $data = $data.'<tr>';
                        $data = $data.'<td class="v-align-middle text-center; border: 1px solid black; font-style: italic;"><b>'.($indexMonth + 1).'.'.($indexProvince + 1).'</b></td>';
                        $data = $data.'<td class="v-align-middle" style="border: 1px solid black; font-style: italic;"><b>'.$province['province_name'].'</b></td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['settlement_standard_value'] != 0 ? formatCurrency($province['settlement_standard_value']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['productNumberCustomer'] != 0 ? formatCurrency($province['productNumberCustomer']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['order_quantity'] != 0 ? formatCurrency($province['order_quantity']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['standard_sale'] != 0 ? formatCurrency($province['standard_sale']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['serviceNumberCustomer'] != 0 ? formatCurrency($province['serviceNumberCustomer']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['service_quantity'] != 0 ? formatCurrency($province['service_quantity']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['service_standard_sale'] != 0 ? formatCurrency($province['service_standard_sale']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['totalNumberCustomer'] != 0 ? formatCurrency($province['totalNumberCustomer']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['total_quantity'] != 0 ? formatCurrency($province['total_quantity']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['total_standard_value'] != 0 ? formatCurrency($province['total_standard_value']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['manufacturerNumberCustomer'] != 0 ? formatCurrency($province['manufacturerNumberCustomer']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['manufacturer_order_quantity'] != 0 ? formatCurrency($province['manufacturer_order_quantity']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['manufacturer_standard_sale'] != 0 ? formatCurrency($province['manufacturer_standard_sale']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['manufacturerServiceNumberCustomer'] != 0 ? formatCurrency($province['manufacturerServiceNumberCustomer']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['manufacturer_service_quantity'] != 0 ? formatCurrency($province['manufacturer_service_quantity']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['manufacturer_service_standard_sale'] != 0 ? formatCurrency($province['manufacturer_service_standard_sale']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['diffrentNumberCustomer'] != 0 ? formatCurrency($province['diffrentNumberCustomer']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['diffrent_order_quantity'] != 0 ? formatCurrency($province['diffrent_order_quantity']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['diffrent_standard_sale'] != 0 ? formatCurrency($province['diffrent_standard_sale']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['diffrentServiceNumberCustomer'] != 0 ? formatCurrency($province['diffrentServiceNumberCustomer']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['diffrent_service_quantity'] != 0 ? formatCurrency($province['diffrent_service_quantity']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['diffrent_service_standard_sale'] != 0 ? formatCurrency($province['diffrent_service_standard_sale']) : '').'</td>';
                        $data = $data.'</tr>';

                        if (isset($request->expand) && $request->expand) {
                            ksort($province['employee_ids']);
                            $employees = array_values($province['employee_ids']);
                            foreach ($employees as $indexEmployee => $employee) {

                                $employee['NumberCustomer'] = count($employee['customer_names']);
                                $employee['productNumberCustomer'] = count($employee['product_customer_names']);
                                $employee['serviceNumberCustomer'] = count($employee['service_customer_names']);
                                $employee['totalNumberCustomer'] = count($employee['total_customer_names']);
                                $employee['manufacturerNumberCustomer'] = count($employee['manufacturer_product_customer_names']);
                                $employee['manufacturerServiceNumberCustomer'] = count($employee['manufacturer_service_customer_names']);
                                $employee['diffrentNumberCustomer'] = count($employee['diffrent_product_customer_names']);
                                $employee['diffrentServiceNumberCustomer'] = count($employee['diffrent_service_customer_names']);

                                $data = $data.'<tr>';
                                $data = $data.'<td class="v-align-middle text-center; border: 1px solid black;">'.($indexMonth + 1).'.'.($indexProvince + 1).'.'.($indexEmployee + 1).'</td>';
                                $data = $data.'<td class="v-align-middle" style="border: 1px solid black;">'.$employee['fullname'].'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['settlement_standard_value'] != 0 ? formatCurrency($employee['settlement_standard_value']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['productNumberCustomer'] != 0 ? formatCurrency($employee['productNumberCustomer']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['order_quantity'] != 0 ? formatCurrency($employee['order_quantity']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['standard_sale'] != 0 ? formatCurrency($employee['standard_sale']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['serviceNumberCustomer'] != 0 ? formatCurrency($employee['serviceNumberCustomer']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['service_quantity'] != 0 ? formatCurrency($employee['service_quantity']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['service_standard_sale'] != 0 ? formatCurrency($employee['service_standard_sale']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['totalNumberCustomer'] != 0 ? formatCurrency($employee['totalNumberCustomer']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['total_quantity'] != 0 ? formatCurrency($employee['total_quantity']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['total_standard_value'] != 0 ? formatCurrency($employee['total_standard_value']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['manufacturerNumberCustomer'] != 0 ? formatCurrency($employee['manufacturerNumberCustomer']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['manufacturer_order_quantity'] != 0 ? formatCurrency($employee['manufacturer_order_quantity']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['manufacturer_standard_sale'] != 0 ? formatCurrency($employee['manufacturer_standard_sale']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['manufacturerServiceNumberCustomer'] != 0 ? formatCurrency($employee['manufacturerServiceNumberCustomer']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['manufacturer_service_quantity'] != 0 ? formatCurrency($employee['manufacturer_service_quantity']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['manufacturer_service_standard_sale'] != 0 ? formatCurrency($employee['manufacturer_service_standard_sale']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['diffrentNumberCustomer'] != 0 ? formatCurrency($employee['diffrentNumberCustomer']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['diffrent_order_quantity'] != 0 ? formatCurrency($employee['diffrent_order_quantity']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['diffrent_standard_sale'] != 0 ? formatCurrency($employee['diffrent_standard_sale']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['diffrentServiceNumberCustomer'] != 0 ? formatCurrency($employee['diffrentServiceNumberCustomer']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['diffrent_service_quantity'] != 0 ? formatCurrency($employee['diffrent_service_quantity']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($employee['diffrent_service_standard_sale'] != 0 ? formatCurrency($employee['diffrent_service_standard_sale']) : '').'</td>';
                                $data = $data.'</tr>';
                            }
                        }
                    }
                }
            }

            $title = '';
            if ($type == 'province') {
                $title .= '<td style="text-align: center; border: 1px solid black" rowspan="3"><b>Tỉnh/TP</b></td>';
                $title .= '<td style="text-align: center; border: 1px solid black" rowspan="3"><b>Chỉ tiêu</b></td>';
            } else {
                $title .= '<td style="text-align: center; border: 1px solid black" rowspan="3"><b>Tháng</b></td>';
            }


            $result = '<table style="width: 100%; font-size: 9px;">
                <thead>
                    <tr>
                        <td style="text-align: center; border: 1px solid black" rowspan="3"><b>STT</b></td>
                        '.$title.'
                        <td style="text-align: center; border: 1px solid black" rowspan="3"><b>DS tiêu chuẩn quyết toán</b></td>
                        <td style="text-align: center; border: 1px solid black" colspan="9"><b>Tổng cộng</b></td>
                        <td style="text-align: center; border: 1px solid black" colspan="6"><b>Khách hãng</b></td>
                        <td style="text-align: center; border: 1px solid black" colspan="6"><b>Khách khác</b></td>
                    </tr>
                    <tr>
                        <td style="text-align: center; border: 1px solid black" colspan="3"><b>Hợp đồng hàng hóa</b></td>
                        <td style="text-align: center; border: 1px solid black" colspan="3"><b>Hợp đồng dịch vụ</b></td>
                        <td style="text-align: center; border: 1px solid black" colspan="3"><b>Tổng cộng</b></td>
                        <td style="text-align: center; border: 1px solid black" colspan="3"><b>Hợp đồng hàng hóa</b></td>
                        <td style="text-align: center; border: 1px solid black" colspan="3"><b>Hợp đồng dịch vụ</b></td>
                        <td style="text-align: center; border: 1px solid black" colspan="3"><b>Hợp đồng hàng hóa</b></td>
                        <td style="text-align: center; border: 1px solid black" colspan="3"><b>Hợp đồng dịch vụ</b></td>
                    </tr>
                    <tr>
                        <td style="text-align: center; border: 1px solid black; width: 70px;"><b>SL khách</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 70px;"><b>SL HĐ</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 120px;"><b>DS tiêu chuẩn</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 70px;"><b>SL khách</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 70px;"><b>SL HĐ</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 120px;"><b>DS tiêu chuẩn</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 70px;"><b>SL khách</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 70px;"><b>SL HĐ</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 120px;"><b>DS tiêu chuẩn</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 70px;"><b>SL khách</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 70px;"><b>SL HĐ</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 120px;"><b>DS tiêu chuẩn</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 70px;"><b>SL khách</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 70px;"><b>SL HĐ</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 120px;"><b>DS tiêu chuẩn</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 70px;"><b>SL khách</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 70px;"><b>SL HĐ</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 120px;"><b>DS tiêu chuẩn</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 70px;"><b>SL khách</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 70px;"><b>SL HĐ</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 120px;"><b>DS tiêu chuẩn</b></td>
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

    public function getDetailMarketTabProvince($request)
    {
        $json = new stdClass();
        $json->success = true;
        // Tạo mảng mới để lưu kết quả
        $newArray = [];
        $target_emp = [];
        $collection = collect($request->sales);
        $provinces = Province::query()->select('id', 'name')->where('status', 1)->get()->toArray();
        if ($request->year && $request->department_id) {
            // Get chỉ tiêu
            $target_emp = self::getDataTargetDepartmentEmployee($request->year, $request->department_id);
        }
        $provinces_col = collect($provinces);
        $target_emp_collect = collect($target_emp);
        // Lặp qua từng phần tử trong mảng $array['sales']
        $collection->each(function ($sale) use (&$newArray, $provinces_col, $target_emp_collect) {
            if ($sale['months'] ?? '') {
                // Lặp qua từng tháng của bán hàng
                collect($sale['months'])->each(function ($month) use (&$newArray, $sale, $provinces_col, $target_emp_collect) {
                    // Lặp qua từng tỉnh trong tháng
                    collect($month['provinces'])->each(function ($province) use (&$newArray, $sale, $month, $provinces_col, $target_emp_collect) {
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
                                        'settlement_standard_value' => 0,
                                        'order_quantity' => 0,
                                        'standard_sale' => 0,
                                        'product_number_customer' => 0,
                                        'service_quantity' => 0,
                                        'service_standard_sale' => 0,
                                        'service_number_customer' => 0,
                                        'total_quantity' => 0,
                                        'total_standard_value' => 0,
                                        'total_number_customer' => 0,
                                        'target_product_quantity_value' => 0,
                                        'target_product_customer_number' => 0,
                                        'target_service_quantity_value' => 0,
                                        'target_service_customer_number' => 0,
                                        'target_total_quantity_value' => 0,
                                        'target_total_customer_number' => 0,
                                        'product_customer_names' => [],
                                        'service_customer_names' => [],
                                        'total_customer_names' => [],
                                    ],
                                    'manufacturer' => [
                                        'manufacturer_order_quantity' => 0,
                                        'manufacturer_standard_sale' => 0,
                                        'manufacturer_number_customer' => 0,
                                        'manufacturer_service_quantity' => 0,
                                        'manufacturer_service_standard_sale' => 0,
                                        'manufacturer_service_number_customer' => 0,
                                        'target_product_quantity_value' => 0,
                                        'target_product_customer_number' => 0,
                                        'target_service_quantity_value' => 0,
                                        'target_service_customer_number' => 0,
                                        'manufacturer_product_customer_names' => [],
                                        'manufacturer_service_customer_names' => [],
                                    ],
                                    'diffrent' => [
                                        'diffrent_order_quantity' => 0,
                                        'diffrent_standard_sale' => 0,
                                        'diffrent_number_customer' => 0,
                                        'diffrent_service_quantity' => 0,
                                        'diffrent_service_standard_sale' => 0,
                                        'diffrent_service_number_customer' => 0,
                                        'target_product_quantity_value' => 0,
                                        'target_product_customer_number' => 0,
                                        'target_service_quantity_value' => 0,
                                        'target_service_customer_number' => 0,
                                        'diffrent_product_customer_names' => [],
                                        'diffrent_service_customer_names' => [],
                                    ],
                                ];
                            }

                            $monthNumber = (int)$month['month'];

                            // Kiểm tra xem tháng đã tồn tại trong mảng mới chưa
                            if (!isset($newArray[$provinceId]['months'][$monthNumber])) {
                                $newArray[$provinceId]['months'][$monthNumber] = [
                                    'month' => $monthNumber,
                                    'settlement_standard_value' => 0,
                                    'product_number_customer' => 0,
                                    'order_quantity' => 0,
                                    'order_quantity_value' => 0,
                                    'standard_sale' => 0,
                                    'service_quantity' => 0,
                                    'service_quantity_value' => 0,
                                    'service_standard_sale' => 0,
                                    'total_quantity' => 0,
                                    'total_quantity_value' => 0,
                                    'total_standard_value' => 0,
                                    'total_customer_names' => [],
                                    'product_customer_names' => [],
                                    'service_customer_names' => [],
                                    'manufacturer_order_quantity' => 0,
                                    'manufacturer_standard_sale' => 0,
                                    'manufacturer_number_customer' => 0,
                                    'manufacturer_service_quantity' => 0,
                                    'manufacturer_service_standard_sale' => 0,
                                    'manufacturer_service_number_customer' => 0,
                                    'manufacturer_product_customer_names' => [],
                                    'manufacturer_service_customer_names' => [],
                                    'diffrent_order_quantity' => 0,
                                    'diffrent_standard_sale' => 0,
                                    'diffrent_number_customer' => 0,
                                    'diffrent_service_quantity' => 0,
                                    'diffrent_service_standard_sale' => 0,
                                    'diffrent_service_number_customer' => 0,
                                    'diffrent_product_customer_names' => [],
                                    'diffrent_service_customer_names' => [],
                                    'employee_ids' => [],
                                    'customer_names' => []
                                ];
                            }

                            $target_province_id = $target_emp_collect->where('province_id', $provinceId)->first();
                            if (($target_province_id['province_id'] ?? '') && $provinceId == $target_province_id['province_id']) {
                                $target_product_customer_number = (int) $target_province_id['corporate_product_customer_number'] + (int) $target_province_id['external_product_customer_number'];
                                $target_product_quantity_value = (int) $target_province_id['corporate_product_quantity_value'] + (int) $target_province_id['external_product_quantity_value'];
                                // Dịch vụ
                                $target_service_customer_number = (int) $target_province_id['corporate_service_customer_number'] + (int) $target_province_id['external_service_customer_number'];
                                $target_service_quantity_value = (int) $target_province_id['corporate_service_quantity_value'] + (int) $target_province_id['external_service_quantity_value'];
                                // Tổng cộng
                                $target_total_customer_number = $target_product_customer_number + $target_service_customer_number;
                                $target_total_quantity_value = $target_product_quantity_value + $target_service_quantity_value;
                                // Khách hãng
                                $target_product_customer_number1 = (int) $target_province_id['corporate_product_customer_number'];
                                $target_product_quantity_value1 = (int) $target_province_id['corporate_product_quantity_value'];
                                // Dịch vụ
                                $target_service_customer_number1 = (int) $target_province_id['corporate_service_customer_number'];
                                $target_service_quantity_value1 = (int) $target_province_id['corporate_service_quantity_value'];
                                // Khách khác
                                $target_product_customer_number2 = (int) $target_province_id['external_product_customer_number'];
                                $target_product_quantity_value2 = (int) $target_province_id['external_product_quantity_value'];
                                // Dịch vụ
                                $target_service_customer_number2 =  (int) $target_province_id['external_service_customer_number'];
                                $target_service_quantity_value2 = (int) $target_province_id['external_service_quantity_value'];
                                $newArray[$provinceId]['totals']['target_product_customer_number'] = $target_product_customer_number;
                                $newArray[$provinceId]['totals']['target_product_quantity_value'] = $target_product_quantity_value;
                                $newArray[$provinceId]['totals']['target_service_customer_number'] = $target_service_customer_number;
                                $newArray[$provinceId]['totals']['target_service_quantity_value'] = $target_service_quantity_value;
                                $newArray[$provinceId]['totals']['target_total_quantity_value'] = $target_total_quantity_value;
                                $newArray[$provinceId]['totals']['target_total_customer_number'] = $target_total_customer_number;

                                $newArray[$provinceId]['manufacturer']['target_product_customer_number'] = $target_product_customer_number1;
                                $newArray[$provinceId]['manufacturer']['target_product_quantity_value'] = $target_product_quantity_value1;
                                $newArray[$provinceId]['manufacturer']['target_service_customer_number'] = $target_service_customer_number1;
                                $newArray[$provinceId]['manufacturer']['target_service_quantity_value'] = $target_service_quantity_value1;

                                $newArray[$provinceId]['diffrent']['target_product_customer_number'] = $target_product_customer_number2;
                                $newArray[$provinceId]['diffrent']['target_product_quantity_value'] = $target_product_quantity_value2;
                                $newArray[$provinceId]['diffrent']['target_service_customer_number'] = $target_service_customer_number2;
                                $newArray[$provinceId]['diffrent']['target_service_quantity_value'] = $target_service_quantity_value2;
                            }

                            // Tính tổng order_quantity và order_quantity_value theo province_id và month
                            $order_quantity = (int)$province['order_quantity'];
                            $settlement_standard_value = (int)$province['settlement_standard_value'];
                            $standard_sale = (int)$province['standard_sale'];
                            $service_quantity = (int)$province['service_quantity'];
                            $service_standard_sale = (int)$province['service_standard_sale'];
                            $total_quantity = $order_quantity + $service_quantity;
                            $total_standard_value = $standard_sale + $service_standard_sale;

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

                            // Khách hãng, khách khác
                            $manufacturer_order_quantity = 0;
                            $manufacturer_standard_sale = 0;
                            $manufacturer_number_customer = 0;
                            $manufacturer_service_quantity = 0;
                            $manufacturer_service_standard_sale = 0;
                            $manufacturer_service_number_customer = 0;
                            $diffrent_order_quantity = 0;
                            $diffrent_standard_sale = 0;
                            $diffrent_number_customer = 0;
                            $diffrent_service_quantity = 0;
                            $diffrent_service_standard_sale = 0;
                            $diffrent_service_number_customer = 0;
                            $manufacturer_product_customer_names = [];
                            $manufacturer_service_customer_names = [];
                            $diffrent_product_customer_names = [];
                            $diffrent_service_customer_names = [];

                            foreach ($province['customers'] as $cus) {
                                if (($cus['is_manufacturer'] ?? '') == 1) {
                                    if ($cus['order_quantity'] || $cus['standard_sale']) {
                                        if (!in_array($cus['customer_id'], $manufacturer_product_customer_names)) {
                                            $manufacturer_product_customer_names[] = $cus['customer_id'];
                                        }
                                    }
                                    $manufacturer_order_quantity += (int) $cus['order_quantity'] ?? 0;
                                    $manufacturer_standard_sale += (int) $cus['standard_sale'] ?? 0;
                                    if ($cus['service_quantity'] || $cus['service_standard_sale']) {
                                        if (!in_array($cus['customer_id'], $manufacturer_service_customer_names)) {
                                            $manufacturer_service_customer_names[] = $cus['customer_id'];
                                        }
                                    }
                                    $manufacturer_service_quantity += (int) $cus['service_quantity'] ?? 0;
                                    $manufacturer_service_standard_sale += (int) $cus['service_standard_sale'] ?? 0;
                                } else {
                                    if ($cus['order_quantity'] || $cus['standard_sale']) {
                                        if (!in_array($cus['customer_id'], $diffrent_product_customer_names)) {
                                            $diffrent_product_customer_names[] = $cus['customer_id'];
                                        }
                                    }
                                    $diffrent_order_quantity += (int) $cus['order_quantity'] ?? 0;
                                    $diffrent_standard_sale += (int) $cus['standard_sale'] ?? 0;
                                    if ($cus['service_quantity'] || $cus['service_standard_sale']) {
                                        if (!in_array($cus['customer_id'], $diffrent_service_customer_names)) {
                                            $diffrent_service_customer_names[] = $cus['customer_id'];
                                        }
                                    }
                                    $diffrent_service_quantity += $cus['service_quantity'];
                                    $diffrent_service_standard_sale += $cus['service_standard_sale'];
                                }
                            }

                            $newArray[$provinceId]['manufacturer']['manufacturer_product_customer_names'] = array_unique(array_merge($newArray[$provinceId]['manufacturer']['manufacturer_product_customer_names'], $manufacturer_product_customer_names));
                            $newArray[$provinceId]['manufacturer']['manufacturer_product_customer_names'] = array_values($newArray[$provinceId]['manufacturer']['manufacturer_product_customer_names']);

                            $newArray[$provinceId]['manufacturer']['manufacturer_order_quantity'] += $manufacturer_order_quantity;
                            $newArray[$provinceId]['manufacturer']['manufacturer_standard_sale'] += $manufacturer_standard_sale;

                            $newArray[$provinceId]['manufacturer']['manufacturer_service_customer_names'] = array_unique(array_merge($newArray[$provinceId]['manufacturer']['manufacturer_service_customer_names'], $manufacturer_service_customer_names));
                            $newArray[$provinceId]['manufacturer']['manufacturer_service_customer_names'] = array_values($newArray[$provinceId]['manufacturer']['manufacturer_service_customer_names']);

                            $newArray[$provinceId]['manufacturer']['manufacturer_service_quantity'] += $manufacturer_service_quantity;
                            $newArray[$provinceId]['manufacturer']['manufacturer_service_standard_sale'] += $manufacturer_service_standard_sale;

                             // Khách khác
                            $newArray[$provinceId]['diffrent']['diffrent_product_customer_names'] = array_unique(array_merge($newArray[$provinceId]['diffrent']['diffrent_product_customer_names'], $diffrent_product_customer_names));
                            $newArray[$provinceId]['diffrent']['diffrent_product_customer_names'] = array_values($newArray[$provinceId]['diffrent']['diffrent_product_customer_names']);

                            $newArray[$provinceId]['diffrent']['diffrent_order_quantity'] += $diffrent_order_quantity;
                            $newArray[$provinceId]['diffrent']['diffrent_standard_sale'] += $diffrent_standard_sale;

                            $newArray[$provinceId]['diffrent']['diffrent_service_customer_names'] = array_unique(array_merge($newArray[$provinceId]['diffrent']['diffrent_service_customer_names'], $diffrent_service_customer_names));
                            $newArray[$provinceId]['diffrent']['diffrent_service_customer_names'] = array_values($newArray[$provinceId]['diffrent']['diffrent_service_customer_names']);

                            $newArray[$provinceId]['diffrent']['diffrent_service_quantity'] += $diffrent_service_quantity;
                            $newArray[$provinceId]['diffrent']['diffrent_service_standard_sale'] += $diffrent_service_standard_sale;

                             // hàng hóa
                            $product_customer_names = array_unique(array_merge($manufacturer_product_customer_names, $diffrent_product_customer_names));
                            $product_customer_names = array_values($product_customer_names);
                            // dịch vụ
                            $service_customer_names = array_unique(array_merge($manufacturer_service_customer_names, $diffrent_service_customer_names));
                            $service_customer_names = array_values($service_customer_names);
                            // Tổng công
                            $total_customer_names = array_unique(array_merge($product_customer_names, $service_customer_names));
                            $total_customer_names = array_values($total_customer_names);

                            // Tông cộng khách hàng
                            $newArray[$provinceId]['totals']['product_customer_names'] = array_unique(array_merge($newArray[$provinceId]['totals']['product_customer_names'], $product_customer_names));
                            $newArray[$provinceId]['totals']['product_customer_names'] = array_values($newArray[$provinceId]['totals']['product_customer_names']);

                            $newArray[$provinceId]['totals']['service_customer_names'] =  array_unique(array_merge($newArray[$provinceId]['totals']['service_customer_names'], $service_customer_names));
                            $newArray[$provinceId]['totals']['service_customer_names'] = array_values($newArray[$provinceId]['totals']['service_customer_names']);

                            $newArray[$provinceId]['totals']['total_customer_names'] =  array_unique(array_merge($newArray[$provinceId]['totals']['total_customer_names'], $total_customer_names));
                            $newArray[$provinceId]['totals']['total_customer_names'] = array_values($newArray[$provinceId]['totals']['total_customer_names']);

                            $newArray[$provinceId]['totals']['settlement_standard_value'] += $settlement_standard_value;
                            $newArray[$provinceId]['totals']['order_quantity'] += $order_quantity;
                            $newArray[$provinceId]['totals']['standard_sale'] += $standard_sale;
                            $newArray[$provinceId]['totals']['service_quantity'] += $service_quantity;
                            $newArray[$provinceId]['totals']['service_standard_sale'] += $service_standard_sale;
                            $newArray[$provinceId]['totals']['total_quantity'] +=  $total_quantity;
                            $newArray[$provinceId]['totals']['total_standard_value'] += $total_standard_value;

                            // Tháng
                            $newArray[$provinceId]['months'][$monthNumber]['manufacturer_product_customer_names'] = array_unique(array_merge($newArray[$provinceId]['months'][$monthNumber]['manufacturer_product_customer_names'], $manufacturer_product_customer_names));
                            $newArray[$provinceId]['months'][$monthNumber]['manufacturer_product_customer_names'] = array_values($newArray[$provinceId]['months'][$monthNumber]['manufacturer_product_customer_names']);

                            $newArray[$provinceId]['months'][$monthNumber]['manufacturer_order_quantity'] += $manufacturer_order_quantity;
                            $newArray[$provinceId]['months'][$monthNumber]['manufacturer_standard_sale'] += $manufacturer_standard_sale;

                            $newArray[$provinceId]['months'][$monthNumber]['manufacturer_service_customer_names'] = array_unique(array_merge($newArray[$provinceId]['months'][$monthNumber]['manufacturer_service_customer_names'], $manufacturer_service_customer_names));
                            $newArray[$provinceId]['months'][$monthNumber]['manufacturer_service_customer_names'] = array_values($newArray[$provinceId]['months'][$monthNumber]['manufacturer_service_customer_names']);

                            $newArray[$provinceId]['months'][$monthNumber]['manufacturer_service_quantity'] += $manufacturer_service_quantity;
                            $newArray[$provinceId]['months'][$monthNumber]['manufacturer_service_standard_sale'] += $manufacturer_service_standard_sale;


                            $newArray[$provinceId]['months'][$monthNumber]['diffrent_product_customer_names'] = array_unique(array_merge($newArray[$provinceId]['months'][$monthNumber]['diffrent_product_customer_names'], $diffrent_product_customer_names));
                            $newArray[$provinceId]['months'][$monthNumber]['diffrent_product_customer_names'] = array_values($newArray[$provinceId]['months'][$monthNumber]['diffrent_product_customer_names']);

                            $newArray[$provinceId]['months'][$monthNumber]['diffrent_order_quantity'] += $diffrent_order_quantity;
                            $newArray[$provinceId]['months'][$monthNumber]['diffrent_standard_sale'] += $diffrent_standard_sale;

                            $newArray[$provinceId]['months'][$monthNumber]['diffrent_service_customer_names'] = array_unique(array_merge( $newArray[$provinceId]['months'][$monthNumber]['diffrent_service_customer_names'], $diffrent_service_customer_names));
                            $newArray[$provinceId]['months'][$monthNumber]['diffrent_service_customer_names'] = array_values( $newArray[$provinceId]['months'][$monthNumber]['diffrent_service_customer_names']);

                            $newArray[$provinceId]['months'][$monthNumber]['diffrent_service_quantity'] += $diffrent_service_quantity;
                            $newArray[$provinceId]['months'][$monthNumber]['diffrent_service_standard_sale'] += $diffrent_service_standard_sale;

                            // Tổng cộng
                            $newArray[$provinceId]['months'][$monthNumber]['product_customer_names'] = array_unique(array_merge($newArray[$provinceId]['months'][$monthNumber]['product_customer_names'], $product_customer_names));
                            $newArray[$provinceId]['months'][$monthNumber]['product_customer_names'] = array_values($newArray[$provinceId]['months'][$monthNumber]['product_customer_names']);

                            $newArray[$provinceId]['months'][$monthNumber]['service_customer_names'] =  array_unique(array_merge($newArray[$provinceId]['months'][$monthNumber]['service_customer_names'], $service_customer_names));
                            $newArray[$provinceId]['months'][$monthNumber]['service_customer_names'] = array_values($newArray[$provinceId]['months'][$monthNumber]['service_customer_names']);

                            $newArray[$provinceId]['months'][$monthNumber]['total_customer_names'] =  array_unique(array_merge($newArray[$provinceId]['months'][$monthNumber]['total_customer_names'], $total_customer_names));
                            $newArray[$provinceId]['months'][$monthNumber]['total_customer_names'] = array_values($newArray[$provinceId]['months'][$monthNumber]['total_customer_names']);


                            $newArray[$provinceId]['months'][$monthNumber]['settlement_standard_value'] += $settlement_standard_value;
                            $newArray[$provinceId]['months'][$monthNumber]['order_quantity'] += $order_quantity;
                            $newArray[$provinceId]['months'][$monthNumber]['standard_sale'] += $standard_sale;
                            $newArray[$provinceId]['months'][$monthNumber]['service_quantity'] += $service_quantity;
                            $newArray[$provinceId]['months'][$monthNumber]['service_standard_sale'] += $service_standard_sale;
                            $newArray[$provinceId]['months'][$monthNumber]['total_quantity'] += $total_quantity;
                            $newArray[$provinceId]['months'][$monthNumber]['total_standard_value'] += $total_standard_value;

                            $employeeId = $sale['employee_id'] ?? $sale['fullname'];

                            if (!isset($newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId])) {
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
                                $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId] = [
                                    'fullname' => ($employeeObj) ? $employeeObj->info->fullname : $sale['fullname'],
                                    'settlement_standard_value' => 0,
                                    'order_quantity' => 0,
                                    'order_quantity_value' => 0,
                                    'standard_sale' => 0,
                                    'service_quantity' => 0,
                                    'service_quantity_value' => 0,
                                    'service_standard_sale' => 0,
                                    'total_quantity' => 0,
                                    'total_quantity_value' => 0,
                                    'total_standard_value' => 0,
                                    'product_number_customer' => 0,
                                    'service_number_customer' => 0,
                                    'total_number_customer' => 0,
                                    'manufacturer_order_quantity' => 0,
                                    'manufacturer_standard_sale' => 0,
                                    'manufacturer_number_customer' => 0,
                                    'manufacturer_service_quantity' => 0,
                                    'manufacturer_service_standard_sale' => 0,
                                    'manufacturer_service_number_customer' => 0,
                                    'diffrent_order_quantity' => 0,
                                    'diffrent_standard_sale' => 0,
                                    'diffrent_number_customer' => 0,
                                    'diffrent_service_quantity' => 0,
                                    'diffrent_service_standard_sale' => 0,
                                    'diffrent_service_number_customer' => 0,
                                    'customer_names' => [],
                                    'total_customer_names' => [],
                                    'product_customer_names' => [],
                                    'service_customer_names' => [],
                                    'manufacturer_product_customer_names' => [],
                                    'manufacturer_service_customer_names' => [],
                                    'diffrent_product_customer_names' => [],
                                    'diffrent_service_customer_names' => [],
                                ];
                            }

                            $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['manufacturer_product_customer_names'] = array_unique(array_merge($newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['manufacturer_product_customer_names'], $manufacturer_product_customer_names));
                            $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['manufacturer_product_customer_names'] = array_values($newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['manufacturer_product_customer_names']);

                            $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['manufacturer_order_quantity'] += $manufacturer_order_quantity;
                            $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['manufacturer_standard_sale'] += $manufacturer_standard_sale;

                            $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['manufacturer_service_customer_names'] = array_unique(array_merge($newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['manufacturer_service_customer_names'], $manufacturer_service_customer_names));
                            $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['manufacturer_service_customer_names'] = array_values($newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['manufacturer_service_customer_names']);

                            $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['manufacturer_service_quantity'] += $manufacturer_service_quantity;
                            $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['manufacturer_service_standard_sale'] += $manufacturer_service_standard_sale;

                            $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['diffrent_product_customer_names'] = array_unique(array_merge($newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['diffrent_product_customer_names'], $diffrent_product_customer_names));
                            $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['diffrent_product_customer_names'] = array_values($newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['diffrent_product_customer_names']);

                            $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['diffrent_order_quantity'] += $diffrent_order_quantity;
                            $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['diffrent_standard_sale'] += $diffrent_standard_sale;


                            $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['diffrent_service_customer_names'] = array_unique(array_merge( $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['diffrent_service_customer_names'], $diffrent_service_customer_names));
                            $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['diffrent_service_customer_names'] = array_values( $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['diffrent_service_customer_names']);

                            $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['diffrent_service_quantity'] += $diffrent_service_quantity;
                            $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['diffrent_service_standard_sale'] += $diffrent_service_standard_sale;

                            // Tổng cộng
                            $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['product_customer_names'] = array_unique(array_merge($newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['product_customer_names'], $product_customer_names));
                            $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['product_customer_names'] = array_values($newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['product_customer_names']);

                            $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['service_customer_names'] =  array_unique(array_merge( $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['service_customer_names'], $service_customer_names));
                            $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['service_customer_names'] = array_values( $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['service_customer_names']);


                            $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['settlement_standard_value'] += $settlement_standard_value;
                            $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['order_quantity'] += $order_quantity;
                            $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['standard_sale'] += $standard_sale;
                            $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['service_quantity'] += $service_quantity;
                            $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['service_standard_sale'] += $service_standard_sale;
                            $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['total_quantity'] += $total_quantity;
                            $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['total_standard_value'] += $total_standard_value;

                            $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['total_customer_names'] =  array_unique(array_merge($newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['total_customer_names'], $total_customer_names));
                            $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['total_customer_names'] = array_values($newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['total_customer_names']);

                            // $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['customer_names'] = array_unique(array_merge($newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['customer_names'], $customerNames));

                            // $newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['customer_names'] = array_values($newArray[$provinceId]['months'][$monthNumber]['employee_ids'][$employeeId]['customer_names']);
                        }
                    });
                });
            }
        });
        if ($request->id) {
            $object = SalesDepartmentPlan::with(['department'])->where('id', $request->id)->first();
            $department_name = $object->department->name;
        } else {
            $query = Department::select('name')->where('id', $request->department_id)->first();
            $department_name = $query->name;
        }
        $summary = [];
        $product_number_customer = 0;
        $service_number_customer = 0;
        $total_number_customer = 0;
        $settlement_standard_value = 0;
        $order_quantity = 0;
        $standard_sale = 0;
        $service_quantity = 0;
        $service_quantity_value = 0;
        $service_standard_sale = 0;
        $manufacturer_number_customer = 0;
        $manufacturer_order_quantity = 0;
        $manufacturer_standard_sale = 0;
        $manufacturer_service_number_customer = 0;
        $manufacturer_service_quantity = 0;
        $manufacturer_service_standard_sale = 0;
        $diffrent_number_customer = 0;
        $diffrent_order_quantity = 0;
        $diffrent_standard_sale = 0;
        $diffrent_service_number_customer = 0;
        $diffrent_service_quantity = 0;
        $diffrent_service_standard_sale = 0;
        $target_product_quantity_value = 0;
        $target_product_customer_number = 0;
        $target_service_quantity_value = 0;
        $target_service_customer_number = 0;
        $target_total_quantity_value = 0;
        $target_total_customer_number = 0;
        $manufacturer_target_product_quantity_value = 0;
        $manufacturer_target_product_customer_number = 0;
        $manufacturer_target_service_quantity_value = 0;
        $manufacturer_target_service_customer_number = 0;
        $diffrent_target_product_quantity_value = 0;
        $diffrent_target_product_customer_number = 0;
        $diffrent_target_service_quantity_value = 0;
        $diffrent_target_service_customer_number = 0;
        foreach ($newArray as $ary) {
            $product_number_customer += count($ary['totals']['product_customer_names']);
            $service_number_customer += count($ary['totals']['service_customer_names']);
            $total_number_customer += count($ary['totals']['total_customer_names']);
            $settlement_standard_value += $ary['totals']['settlement_standard_value'];
            $order_quantity += $ary['totals']['order_quantity'];
            $standard_sale += $ary['totals']['standard_sale'];
            $service_quantity += $ary['totals']['service_quantity'];
            $service_standard_sale += $ary['totals']['service_standard_sale'];

            $target_product_quantity_value += $ary['totals']['target_product_quantity_value'];
            $target_product_customer_number += $ary['totals']['target_product_customer_number'];
            $target_service_quantity_value += $ary['totals']['target_service_quantity_value'];
            $target_service_customer_number += $ary['totals']['target_service_customer_number'];

            // khách hãng
            $manufacturer_number_customer += count($ary['manufacturer']['manufacturer_product_customer_names']);

            $manufacturer_order_quantity += $ary['manufacturer']['manufacturer_order_quantity'];
            $manufacturer_standard_sale += $ary['manufacturer']['manufacturer_standard_sale'];
            $manufacturer_service_number_customer += count($ary['manufacturer']['manufacturer_service_customer_names']);

            $manufacturer_service_quantity += $ary['manufacturer']['manufacturer_service_quantity'];
            $manufacturer_service_standard_sale += $ary['manufacturer']['manufacturer_service_standard_sale'];
            $manufacturer_target_product_quantity_value += $ary['manufacturer']['target_product_quantity_value'];
            $manufacturer_target_product_customer_number += $ary['manufacturer']['target_product_customer_number'];
            $manufacturer_target_service_quantity_value += $ary['manufacturer']['target_service_quantity_value'];
            $manufacturer_target_service_customer_number += $ary['manufacturer']['target_service_customer_number'];

            // Khách khác
            $diffrent_number_customer += count($ary['diffrent']['diffrent_product_customer_names']);
            $diffrent_order_quantity += $ary['diffrent']['diffrent_order_quantity'];
            $diffrent_standard_sale += $ary['diffrent']['diffrent_standard_sale'];
            $diffrent_service_number_customer += count($ary['diffrent']['diffrent_service_customer_names']);
            $diffrent_service_quantity += $ary['diffrent']['diffrent_service_quantity'];
            $diffrent_service_standard_sale += $ary['diffrent']['diffrent_service_standard_sale'];
            $diffrent_target_product_quantity_value += $ary['diffrent']['target_product_quantity_value'];
            $diffrent_target_product_customer_number += $ary['diffrent']['target_product_customer_number'];
            $diffrent_target_service_quantity_value += $ary['diffrent']['target_service_quantity_value'];
            $diffrent_target_service_customer_number += $ary['diffrent']['target_service_customer_number'];
            // $customer_names_total += count($ary['totals']['customer_names']) ?? 0;
        }
        $summary['settlement_standard_value'] = $settlement_standard_value;
        $summary['order_quantity'] = $order_quantity;
        $summary['standard_sale'] = $standard_sale;
        $summary['service_quantity'] = $service_quantity;
        $summary['service_quantity_value'] = $service_quantity_value;
        $summary['service_standard_sale'] = $service_standard_sale;
        $summary['total_number_customer'] = $total_number_customer;
        $summary['product_number_customer'] = $product_number_customer;
        $summary['service_number_customer'] = $service_number_customer;
        $summary['total_quantity'] = $order_quantity + $service_quantity;
        $summary['total_standard_value'] = $standard_sale + $service_standard_sale;
        $summary['target_product_quantity_value'] = $target_product_quantity_value;
        $summary['target_product_customer_number'] = $target_product_customer_number;
        $summary['target_service_quantity_value'] = $target_service_quantity_value;
        $summary['target_service_customer_number'] = $target_service_customer_number;
        $summary['target_total_quantity_value'] = $target_product_quantity_value + $target_service_quantity_value;
        $summary['target_total_customer_number'] = $target_product_customer_number + $target_service_customer_number;

        $summary['manufacturer_target_product_quantity_value'] = $manufacturer_target_product_quantity_value;
        $summary['manufacturer_target_product_customer_number'] = $manufacturer_target_product_customer_number;
        $summary['manufacturer_target_service_quantity_value'] = $manufacturer_target_service_quantity_value;
        $summary['manufacturer_target_service_customer_number'] = $manufacturer_target_service_customer_number;
        $summary['manufacturer_number_customer'] = $manufacturer_number_customer;
        $summary['manufacturer_order_quantity'] = $manufacturer_order_quantity;
        $summary['manufacturer_standard_sale'] = $manufacturer_standard_sale;
        $summary['manufacturer_service_number_customer'] = $manufacturer_service_number_customer;
        $summary['manufacturer_service_quantity'] = $manufacturer_service_quantity;
        $summary['manufacturer_service_standard_sale'] = $manufacturer_service_standard_sale;


        $summary['diffrent_number_customer'] = $diffrent_number_customer;
        $summary['diffrent_order_quantity'] = $diffrent_order_quantity;
        $summary['diffrent_standard_sale'] = $diffrent_standard_sale;
        $summary['diffrent_service_number_customer'] = $diffrent_service_number_customer;
        $summary['diffrent_service_quantity'] = $diffrent_service_quantity;
        $summary['diffrent_service_standard_sale'] = $diffrent_service_standard_sale;
        $summary['diffrent_target_product_quantity_value'] = $diffrent_target_product_quantity_value;
        $summary['diffrent_target_product_customer_number'] = $diffrent_target_product_customer_number;
        $summary['diffrent_target_service_quantity_value'] = $diffrent_target_service_quantity_value;
        $summary['diffrent_target_service_customer_number'] = $diffrent_target_service_customer_number;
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
        $collection = collect($request->sales);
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
                        'settlement_standard_value' => 0,
                        'total_number_customer' => 0,
                        'order_quantity' => 0,
                        'standard_sale' => 0,
                        'service_quantity' => 0,
                        'service_standard_sale' => 0,
                        'total_quantity' => 0,
                        'total_standard_value' => 0,
                        'product_number_customer' => 0,
                        'service_number_customer' => 0,
                        'manufacturer_order_quantity' => 0,
                        'manufacturer_standard_sale' => 0,
                        'manufacturer_number_customer' => 0,
                        'manufacturer_service_quantity' => 0,
                        'manufacturer_service_standard_sale' => 0,
                        'manufacturer_service_number_customer' => 0,
                        'diffrent_order_quantity' => 0,
                        'diffrent_standard_sale' => 0,
                        'diffrent_number_customer' => 0,
                        'diffrent_service_quantity' => 0,
                        'diffrent_service_standard_sale' => 0,
                        'diffrent_service_number_customer' => 0,
                        'customer_names' => [],
                        'total_customer_names' => [],
                        'product_customer_names' => [],
                        'service_customer_names' => [],
                        'manufacturer_product_customer_names' => [],
                        'manufacturer_service_customer_names' => [],
                        'diffrent_product_customer_names' => [],
                        'diffrent_service_customer_names' => [],
                        'provinces' => []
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
                                    'settlement_standard_value' => 0,
                                    'order_quantity' => 0,
                                    'standard_sale' => 0,
                                    'service_quantity' => 0,
                                    'service_standard_sale' => 0,
                                    'total_quantity' => 0,
                                    'total_standard_value' => 0,
                                    'manufacturer_order_quantity' => 0,
                                    'manufacturer_standard_sale' => 0,
                                    'manufacturer_number_customer' => 0,
                                    'manufacturer_service_quantity' => 0,
                                    'manufacturer_service_standard_sale' => 0,
                                    'manufacturer_service_number_customer' => 0,
                                    'diffrent_order_quantity' => 0,
                                    'diffrent_standard_sale' => 0,
                                    'diffrent_number_customer' => 0,
                                    'diffrent_service_quantity' => 0,
                                    'diffrent_service_standard_sale' => 0,
                                    'diffrent_service_number_customer' => 0,
                                    'employee_ids' => [],
                                    'customer_names' => [],
                                    'total_customer_names' => [],
                                    'product_customer_names' => [],
                                    'service_customer_names' => [],
                                    'manufacturer_product_customer_names' => [],
                                    'manufacturer_service_customer_names' => [],
                                    'diffrent_product_customer_names' => [],
                                    'diffrent_service_customer_names' => [],
                                ];
                            }

                            $settlement_standard_value = (int)$province['settlement_standard_value'];
                            $order_quantity = (int)$province['order_quantity'];
                            $standard_sale = (int)$province['standard_sale'];
                            $service_quantity = (int)$province['service_quantity'];
                            $service_standard_sale = (int)$province['service_standard_sale'];

                            // Khách hãng, khách khác
                            $manufacturer_order_quantity = 0;
                            $manufacturer_standard_sale = 0;
                            $manufacturer_number_customer = 0;
                            $manufacturer_service_quantity = 0;
                            $manufacturer_service_standard_sale = 0;
                            $manufacturer_service_number_customer = 0;
                            $diffrent_order_quantity = 0;
                            $diffrent_standard_sale = 0;
                            $diffrent_number_customer = 0;
                            $diffrent_service_quantity = 0;
                            $diffrent_service_standard_sale = 0;
                            $diffrent_service_number_customer = 0;
                            $manufacturer_product_customer_names = [];
                            $manufacturer_service_customer_names = [];
                            $diffrent_product_customer_names = [];
                            $diffrent_service_customer_names = [];
                            foreach ($province['customers'] as $cus) {
                                if (($cus['is_manufacturer'] ?? '') == 1) {
                                    if ($cus['order_quantity'] || $cus['standard_sale']) {
                                        if (!in_array($cus['customer_id'], $manufacturer_product_customer_names)) {
                                            $manufacturer_product_customer_names[] = $cus['customer_id'];
                                        }
                                    }
                                    $manufacturer_order_quantity += (int) $cus['order_quantity'] ?? 0;
                                    $manufacturer_standard_sale += (int) $cus['standard_sale'] ?? 0;
                                    if ($cus['service_quantity'] || $cus['service_standard_sale']) {
                                        if (!in_array($cus['customer_id'], $manufacturer_service_customer_names)) {
                                            $manufacturer_service_customer_names[] = $cus['customer_id'];
                                        }
                                    }
                                    $manufacturer_service_quantity += (int) $cus['service_quantity'] ?? 0;
                                    $manufacturer_service_standard_sale += (int) $cus['service_standard_sale'] ?? 0;
                                } else {
                                    if ($cus['order_quantity'] || $cus['standard_sale']) {
                                        if (!in_array($cus['customer_id'], $diffrent_product_customer_names)) {
                                            $diffrent_product_customer_names[] = $cus['customer_id'];
                                        }
                                    }
                                    $diffrent_order_quantity += (int) $cus['order_quantity'] ?? 0;
                                    $diffrent_standard_sale += (int) $cus['standard_sale'] ?? 0;
                                    if ($cus['service_quantity'] || $cus['service_standard_sale']) {
                                        if (!in_array($cus['customer_id'], $diffrent_service_customer_names)) {
                                            $diffrent_service_customer_names[] = $cus['customer_id'];
                                        }
                                    }
                                    $diffrent_service_quantity += $cus['service_quantity'];
                                    $diffrent_service_standard_sale += $cus['service_standard_sale'];
                                }
                            }

                            $newArray[$monthNumber]['provinces'][$provinceId]['manufacturer_product_customer_names'] = array_unique(array_merge($newArray[$monthNumber]['provinces'][$provinceId]['manufacturer_product_customer_names'], $manufacturer_product_customer_names));
                            $newArray[$monthNumber]['provinces'][$provinceId]['manufacturer_product_customer_names'] = array_values($newArray[$monthNumber]['provinces'][$provinceId]['manufacturer_product_customer_names']);

                            $newArray[$monthNumber]['provinces'][$provinceId]['manufacturer_order_quantity'] += $manufacturer_order_quantity;
                            $newArray[$monthNumber]['provinces'][$provinceId]['manufacturer_standard_sale'] += $manufacturer_standard_sale;

                            $newArray[$monthNumber]['provinces'][$provinceId]['manufacturer_service_customer_names'] = array_unique(array_merge($newArray[$monthNumber]['provinces'][$provinceId]['manufacturer_service_customer_names'], $manufacturer_service_customer_names));
                            $newArray[$monthNumber]['provinces'][$provinceId]['manufacturer_service_customer_names'] = array_values($newArray[$monthNumber]['provinces'][$provinceId]['manufacturer_service_customer_names']);

                            $newArray[$monthNumber]['provinces'][$provinceId]['manufacturer_service_quantity'] += $manufacturer_service_quantity;
                            $newArray[$monthNumber]['provinces'][$provinceId]['manufacturer_service_standard_sale'] += $manufacturer_service_standard_sale;

                            $newArray[$monthNumber]['provinces'][$provinceId]['diffrent_service_standard_sale'] += $diffrent_service_standard_sale;

                            $newArray[$monthNumber]['provinces'][$provinceId]['diffrent_product_customer_names'] = array_unique(array_merge($newArray[$monthNumber]['provinces'][$provinceId]['diffrent_product_customer_names'], $diffrent_product_customer_names));
                            $newArray[$monthNumber]['provinces'][$provinceId]['diffrent_product_customer_names'] = array_values($newArray[$monthNumber]['provinces'][$provinceId]['diffrent_product_customer_names']);

                            $newArray[$monthNumber]['provinces'][$provinceId]['diffrent_order_quantity'] += $diffrent_order_quantity;
                            $newArray[$monthNumber]['provinces'][$provinceId]['diffrent_standard_sale'] += $diffrent_standard_sale;

                            $newArray[$monthNumber]['provinces'][$provinceId]['diffrent_service_customer_names'] = array_unique(array_merge($newArray[$monthNumber]['provinces'][$provinceId]['diffrent_service_customer_names'], $diffrent_service_customer_names));
                            $newArray[$monthNumber]['provinces'][$provinceId]['diffrent_service_customer_names'] = array_values($newArray[$monthNumber]['provinces'][$provinceId]['diffrent_service_customer_names']);

                            $newArray[$monthNumber]['provinces'][$provinceId]['diffrent_service_quantity'] += $diffrent_service_quantity;
                            $newArray[$monthNumber]['provinces'][$provinceId]['diffrent_service_standard_sale'] += $diffrent_service_standard_sale;

                            // hàng hóa
                            $product_customer_names = array_unique(array_merge($manufacturer_product_customer_names, $diffrent_product_customer_names));
                            $product_customer_names = array_values($product_customer_names);
                            // dịch vụ
                            $service_customer_names = array_unique(array_merge($manufacturer_service_customer_names, $diffrent_service_customer_names));
                            $service_customer_names = array_values($service_customer_names);
                            // Tổng công
                            $total_customer_names = array_unique(array_merge($product_customer_names, $service_customer_names));
                            $total_customer_names = array_values($total_customer_names);

                            $newArray[$monthNumber]['provinces'][$provinceId]['product_customer_names'] = array_unique(array_merge($newArray[$monthNumber]['provinces'][$provinceId]['product_customer_names'], $product_customer_names));
                            $newArray[$monthNumber]['provinces'][$provinceId]['product_customer_names'] = array_values($newArray[$monthNumber]['provinces'][$provinceId]['product_customer_names']);

                            $newArray[$monthNumber]['provinces'][$provinceId]['service_customer_names'] =  array_unique(array_merge($newArray[$monthNumber]['provinces'][$provinceId]['service_customer_names'], $service_customer_names));
                            $newArray[$monthNumber]['provinces'][$provinceId]['service_customer_names'] = array_values($newArray[$monthNumber]['provinces'][$provinceId]['service_customer_names']);

                            $newArray[$monthNumber]['provinces'][$provinceId]['total_customer_names'] =  array_unique(array_merge($newArray[$monthNumber]['provinces'][$provinceId]['total_customer_names'], $total_customer_names));
                            $newArray[$monthNumber]['provinces'][$provinceId]['total_customer_names'] = array_values($newArray[$monthNumber]['provinces'][$provinceId]['total_customer_names']);

                            $newArray[$monthNumber]['provinces'][$provinceId]['settlement_standard_value'] += $settlement_standard_value;
                            $newArray[$monthNumber]['provinces'][$provinceId]['order_quantity'] += $order_quantity;
                            $newArray[$monthNumber]['provinces'][$provinceId]['standard_sale'] += $standard_sale;
                            $newArray[$monthNumber]['provinces'][$provinceId]['service_quantity'] += $service_quantity;
                            $newArray[$monthNumber]['provinces'][$provinceId]['service_standard_sale'] += $service_standard_sale;
                            $newArray[$monthNumber]['provinces'][$provinceId]['total_quantity'] += ($order_quantity + $service_quantity);
                            $newArray[$monthNumber]['provinces'][$provinceId]['total_standard_value'] += ($standard_sale + $service_standard_sale);
                            // $newArray[$monthNumber]['provinces'][$provinceId]['customer_names'] = array_unique(array_merge($newArray[$monthNumber]['provinces'][$provinceId]['customer_names'], $customerNames));
                            // $newArray[$monthNumber]['provinces'][$provinceId]['customer_names'] = array_values($newArray[$monthNumber]['provinces'][$provinceId]['customer_names']);

                            // Khách hãng
                            $newArray[$monthNumber]['manufacturer_product_customer_names'] = array_unique(array_merge($newArray[$monthNumber]['manufacturer_product_customer_names'], $manufacturer_product_customer_names));
                            $newArray[$monthNumber]['manufacturer_product_customer_names'] = array_values($newArray[$monthNumber]['manufacturer_product_customer_names']);

                            $newArray[$monthNumber]['manufacturer_order_quantity'] += $manufacturer_order_quantity;
                            $newArray[$monthNumber]['manufacturer_standard_sale'] += $manufacturer_standard_sale;

                            $newArray[$monthNumber]['manufacturer_service_customer_names'] = array_unique(array_merge($newArray[$monthNumber]['manufacturer_service_customer_names'], $manufacturer_service_customer_names));
                            $newArray[$monthNumber]['manufacturer_service_customer_names'] = array_values($newArray[$monthNumber]['manufacturer_service_customer_names']);

                            $newArray[$monthNumber]['manufacturer_service_quantity'] += $manufacturer_service_quantity;
                            $newArray[$monthNumber]['manufacturer_service_standard_sale'] += $manufacturer_service_standard_sale;
                            // Khách khác
                            $newArray[$monthNumber]['diffrent_product_customer_names'] = array_unique(array_merge($newArray[$monthNumber]['diffrent_product_customer_names'], $diffrent_product_customer_names));
                            $newArray[$monthNumber]['diffrent_product_customer_names'] = array_values($newArray[$monthNumber]['diffrent_product_customer_names']);

                            $newArray[$monthNumber]['diffrent_order_quantity'] += $diffrent_order_quantity;
                            $newArray[$monthNumber]['diffrent_standard_sale'] += $diffrent_standard_sale;

                            $newArray[$monthNumber]['diffrent_service_customer_names'] = array_unique(array_merge( $newArray[$monthNumber]['diffrent_service_customer_names'], $diffrent_service_customer_names));
                            $newArray[$monthNumber]['diffrent_service_customer_names'] = array_values( $newArray[$monthNumber]['diffrent_service_customer_names']);

                            $newArray[$monthNumber]['diffrent_service_quantity'] += $diffrent_service_quantity;
                            $newArray[$monthNumber]['diffrent_service_standard_sale'] += $diffrent_service_standard_sale;

                            // Lấy tháng
                            $newArray[$monthNumber]['settlement_standard_value'] += $settlement_standard_value;
                            $newArray[$monthNumber]['order_quantity'] += $order_quantity;
                            $newArray[$monthNumber]['standard_sale'] += $standard_sale;
                            $newArray[$monthNumber]['service_quantity'] += $service_quantity;
                            $newArray[$monthNumber]['service_standard_sale'] += $service_standard_sale;
                            $newArray[$monthNumber]['total_quantity'] += $order_quantity + $service_quantity;
                            $newArray[$monthNumber]['total_standard_value'] += $standard_sale + $service_standard_sale;

                            $newArray[$monthNumber]['product_customer_names'] = array_unique(array_merge($newArray[$monthNumber]['product_customer_names'], $product_customer_names));
                            $newArray[$monthNumber]['product_customer_names'] = array_values($newArray[$monthNumber]['product_customer_names']);

                            $newArray[$monthNumber]['service_customer_names'] =  array_unique(array_merge($newArray[$monthNumber]['service_customer_names'], $service_customer_names));
                            $newArray[$monthNumber]['service_customer_names'] = array_values($newArray[$monthNumber]['service_customer_names']);

                            $newArray[$monthNumber]['total_customer_names'] =  array_unique(array_merge($newArray[$monthNumber]['total_customer_names'], $total_customer_names));
                            $newArray[$monthNumber]['total_customer_names'] = array_values($newArray[$monthNumber]['total_customer_names']);
                            // $newArray[$monthNumber]['customer_names'] = array_unique(array_merge($newArray[$monthNumber]['customer_names'], $customerNames));
                            // $newArray[$monthNumber]['customer_names'] = array_values($newArray[$monthNumber]['customer_names']);
                            $employeeId = $sale['employee_id'] ?? $sale['fullname'];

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
                                    'settlement_standard_value' => 0,
                                    'service_number_customer' => 0,
                                    'order_quantity' => 0,
                                    'standard_sale' => 0,
                                    'service_quantity' => 0,
                                    'service_standard_sale' => 0,
                                    'total_quantity' => 0,
                                    'total_standard_value' => 0,
                                    'product_number_customer' => 0,
                                    'total_number_customer' => 0,
                                    'manufacturer_order_quantity' => 0,
                                    'manufacturer_standard_sale' => 0,
                                    'manufacturer_number_customer' => 0,
                                    'manufacturer_service_quantity' => 0,
                                    'manufacturer_service_standard_sale' => 0,
                                    'manufacturer_service_number_customer' => 0,
                                    'diffrent_order_quantity' => 0,
                                    'diffrent_standard_sale' => 0,
                                    'diffrent_number_customer' => 0,
                                    'diffrent_service_quantity' => 0,
                                    'diffrent_service_standard_sale' => 0,
                                    'diffrent_service_number_customer' => 0,
                                    'total_customer_names' => [],
                                    'product_customer_names' => [],
                                    'service_customer_names' => [],
                                    'manufacturer_product_customer_names' => [],
                                    'manufacturer_service_customer_names' => [],
                                    'diffrent_product_customer_names' => [],
                                    'diffrent_service_customer_names' => [],
                                    'customer_names' => []
                                ];
                            }

                            // Khách hãng
                            $newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['manufacturer_product_customer_names'] = array_unique(array_merge($newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['manufacturer_product_customer_names'], $manufacturer_product_customer_names));
                            $newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['manufacturer_product_customer_names'] = array_values($newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['manufacturer_product_customer_names']);

                            $newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['manufacturer_order_quantity'] += $manufacturer_order_quantity;
                            $newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['manufacturer_standard_sale'] += $manufacturer_standard_sale;

                            $newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['manufacturer_service_customer_names'] = array_unique(array_merge($newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['manufacturer_service_customer_names'], $manufacturer_service_customer_names));
                            $newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['manufacturer_service_customer_names'] = array_values($newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['manufacturer_service_customer_names']);

                            $newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['manufacturer_service_quantity'] += $manufacturer_service_quantity;
                            $newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['manufacturer_service_standard_sale'] += $manufacturer_service_standard_sale;
                            // Khách khác
                            $newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['diffrent_product_customer_names'] = array_unique(array_merge($newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['diffrent_product_customer_names'], $diffrent_product_customer_names));
                            $newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['diffrent_product_customer_names'] = array_values($newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['diffrent_product_customer_names']);

                            $newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['diffrent_order_quantity'] += $diffrent_order_quantity;
                            $newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['diffrent_standard_sale'] += $diffrent_standard_sale;

                            $newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['diffrent_service_customer_names'] = array_unique(array_merge( $newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['diffrent_service_customer_names'], $diffrent_service_customer_names));
                            $newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['diffrent_service_customer_names'] = array_values( $newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['diffrent_service_customer_names']);

                            $newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['diffrent_service_quantity'] += $diffrent_service_quantity;
                            $newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['diffrent_service_standard_sale'] += $diffrent_service_standard_sale;

                            // Lấy tháng
                            $newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['settlement_standard_value'] += $settlement_standard_value;
                            $newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['order_quantity'] += $order_quantity;
                            $newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['standard_sale'] += $standard_sale;
                            $newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['service_quantity'] += $service_quantity;
                            $newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['service_standard_sale'] += $service_standard_sale;
                            $newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['total_quantity'] += $order_quantity + $service_quantity;
                            $newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['total_standard_value'] += $standard_sale + $service_standard_sale;


                             // Tổng cộng
                            $newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['product_customer_names'] = array_unique(array_merge($newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['product_customer_names'], $product_customer_names));
                            $newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['product_customer_names'] = array_values($newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['product_customer_names']);

                            $newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['service_customer_names'] =  array_unique(array_merge( $newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['service_customer_names'], $service_customer_names));
                            $newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['service_customer_names'] = array_values( $newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['service_customer_names']);

                            $newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['total_customer_names'] =  array_unique(array_merge($newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['total_customer_names'], $total_customer_names));
                            $newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['total_customer_names'] = array_values($newArray[$monthNumber]['provinces'][$provinceId]['employee_ids'][$employeeId]['total_customer_names']);
                        }
                    });
                }
            });
        });

        if ($request->id) {
            $object = SalesDepartmentPlan::with(['department'])->where('id', $request->id)->first();
            $department_name = $object->department->name;
        } else {
            $query = Department::select('name')->where('id', $request->department_id)->first();
            $department_name = $query->name;
        }
        $summary = [];
        $settlement_standard_value = 0;
        $order_quantity = 0;
        $standard_sale = 0;
        $service_quantity = 0;
        $service_standard_sale = 0;
        $total_number_customer = 0;
        $product_number_customer = 0;
        $service_number_customer = 0;
        $manufacturer_number_customer = 0;
        $manufacturer_order_quantity = 0;
        $manufacturer_standard_sale = 0;
        $manufacturer_service_number_customer = 0;
        $manufacturer_service_quantity = 0;
        $manufacturer_service_standard_sale = 0;
        $diffrent_number_customer = 0;
        $diffrent_order_quantity = 0;
        $diffrent_standard_sale = 0;
        $diffrent_service_number_customer = 0;
        $diffrent_service_quantity = 0;
        $diffrent_service_standard_sale = 0;
        foreach ($newArray as $ary) {
            $settlement_standard_value += $ary['settlement_standard_value'];
            $order_quantity += $ary['order_quantity'];
            $service_quantity += $ary['service_quantity'];
            $service_standard_sale += $ary['service_standard_sale'];
            $standard_sale += $ary['standard_sale'];
            $product_number_customer += count($ary['product_customer_names']);
            $service_number_customer += count($ary['service_customer_names']);
            $total_number_customer += count($ary['total_customer_names']);
            // khách hãng
            $manufacturer_number_customer += count($ary['manufacturer_product_customer_names']);
            $manufacturer_order_quantity += $ary['manufacturer_order_quantity'];
            $manufacturer_standard_sale += $ary['manufacturer_standard_sale'];
            $manufacturer_service_number_customer += count($ary['manufacturer_service_customer_names']);
            $manufacturer_service_quantity += $ary['manufacturer_service_quantity'];
            $manufacturer_service_standard_sale += $ary['manufacturer_service_standard_sale'];
            // Khách khác
            $diffrent_number_customer += count($ary['diffrent_product_customer_names']);
            $diffrent_order_quantity += $ary['diffrent_order_quantity'];
            $diffrent_standard_sale += $ary['diffrent_standard_sale'];
            $diffrent_service_number_customer += count($ary['diffrent_service_customer_names']);
            $diffrent_service_quantity += $ary['diffrent_service_quantity'];
            $diffrent_service_standard_sale += $ary['diffrent_service_standard_sale'];
        }

        $summary['department_name'] = $department_name;
        $summary['settlement_standard_value'] = $settlement_standard_value;
        $summary['order_quantity'] = $order_quantity;
        $summary['standard_sale'] = $standard_sale;
        $summary['service_quantity'] = $service_quantity;
        $summary['service_standard_sale'] = $service_standard_sale;
        $summary['total_quantity'] = $order_quantity + $service_quantity;
        $summary['total_standard_value'] = $standard_sale + $service_standard_sale;
        $summary['total_number_customer'] = $total_number_customer;
        $summary['product_number_customer'] = $product_number_customer;
        $summary['service_number_customer'] = $service_number_customer;
        $summary['manufacturer_number_customer'] = $manufacturer_number_customer;
        $summary['manufacturer_order_quantity'] = $manufacturer_order_quantity;
        $summary['manufacturer_standard_sale'] = $manufacturer_standard_sale;
        $summary['manufacturer_service_number_customer'] = $manufacturer_service_number_customer;
        $summary['manufacturer_service_quantity'] = $manufacturer_service_quantity;
        $summary['manufacturer_service_standard_sale'] = $manufacturer_service_standard_sale;
        $summary['diffrent_number_customer'] = $diffrent_number_customer;
        $summary['diffrent_order_quantity'] = $diffrent_order_quantity;
        $summary['diffrent_standard_sale'] = $diffrent_standard_sale;
        $summary['diffrent_service_number_customer'] = $diffrent_service_number_customer;
        $summary['diffrent_service_quantity'] = $diffrent_service_quantity;
        $summary['diffrent_service_standard_sale'] = $diffrent_service_standard_sale;
        $json->data = $newArray;
        $json->summary = $summary;

        return $json;
    }

    public static function getDataProvince($request)
    {
          // Tạo mảng mới để lưu kết quả
          $newArray = [];
          $collection = collect($request->sales);
          $provinces = Province::query()->select('id', 'name')->where('status', 1)->get()->toArray();
          $provinces_col = collect($provinces);
          // Lặp qua từng phần tử trong mảng $array['sales']
          $collection->each(function ($sale) use (&$newArray, $provinces_col) {
            if ($sale['months'] ?? '') {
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
                                        'settlement_standard_value' => 0,
                                        'order_quantity' => 0,
                                        'standard_sale' => 0,
                                        'product_number_customer' => 0,
                                        'service_quantity' => 0,
                                        'service_standard_sale' => 0,
                                        'service_number_customer' => 0,
                                        'total_quantity' => 0,
                                        'total_standard_value' => 0,
                                        'total_number_customer' => 0,
                                        'product_customer_names' => [],
                                        'service_customer_names' => [],
                                        'total_customer_names' => [],
                                    ],
                                    'manufacturer' => [
                                        'manufacturer_order_quantity' => 0,
                                        'manufacturer_standard_sale' => 0,
                                        'manufacturer_number_customer' => 0,
                                        'manufacturer_service_quantity' => 0,
                                        'manufacturer_service_standard_sale' => 0,
                                        'manufacturer_service_number_customer' => 0,
                                        'manufacturer_product_customer_names' => [],
                                        'manufacturer_service_customer_names' => [],
                                    ],
                                    'diffrent' => [
                                        'diffrent_order_quantity' => 0,
                                        'diffrent_standard_sale' => 0,
                                        'diffrent_number_customer' => 0,
                                        'diffrent_service_quantity' => 0,
                                        'diffrent_service_standard_sale' => 0,
                                        'diffrent_service_number_customer' => 0,
                                        'diffrent_product_customer_names' => [],
                                        'diffrent_service_customer_names' => [],
                                    ],
                                ];
                            }

                            // Tính tổng order_quantity và order_quantity_value theo province_id và month
                            $order_quantity = (int)$province['order_quantity'];
                            $settlement_standard_value = (int)$province['settlement_standard_value'];
                            $standard_sale = (int)$province['standard_sale'];
                            $service_quantity = (int)$province['service_quantity'];
                            $service_standard_sale = (int)$province['service_standard_sale'];
                            $total_quantity = $order_quantity + $service_quantity;
                            $total_standard_value = $standard_sale + $service_standard_sale;

                            // Khách hãng, khách khác
                            $manufacturer_order_quantity = 0;
                            $manufacturer_standard_sale = 0;
                            $manufacturer_number_customer = 0;
                            $manufacturer_service_quantity = 0;
                            $manufacturer_service_standard_sale = 0;
                            $manufacturer_service_number_customer = 0;
                            $diffrent_order_quantity = 0;
                            $diffrent_standard_sale = 0;
                            $diffrent_number_customer = 0;
                            $diffrent_service_quantity = 0;
                            $diffrent_service_standard_sale = 0;
                            $diffrent_service_number_customer = 0;
                            $manufacturer_product_customer_names = [];
                            $manufacturer_service_customer_names = [];
                            $diffrent_product_customer_names = [];
                            $diffrent_service_customer_names = [];

                            foreach ($province['customers'] as $cus) {
                                if (($cus['is_manufacturer'] ?? '') == 1) {
                                    if ($cus['order_quantity'] || $cus['standard_sale']) {
                                        if (!in_array($cus['customer_id'], $manufacturer_product_customer_names)) {
                                            $manufacturer_product_customer_names[] = $cus['customer_id'];
                                        }
                                    }
                                    $manufacturer_order_quantity += (int) $cus['order_quantity'] ?? 0;
                                    $manufacturer_standard_sale += (int) $cus['standard_sale'] ?? 0;
                                    if ($cus['service_quantity'] || $cus['service_standard_sale']) {
                                        if (!in_array($cus['customer_id'], $manufacturer_service_customer_names)) {
                                            $manufacturer_service_customer_names[] = $cus['customer_id'];
                                        }
                                    }
                                    $manufacturer_service_quantity += (int) $cus['service_quantity'] ?? 0;
                                    $manufacturer_service_standard_sale += (int) $cus['service_standard_sale'] ?? 0;
                                } else {
                                    if ($cus['order_quantity'] || $cus['standard_sale']) {
                                        if (!in_array($cus['customer_id'], $diffrent_product_customer_names)) {
                                            $diffrent_product_customer_names[] = $cus['customer_id'];
                                        }
                                    }
                                    $diffrent_order_quantity += (int) $cus['order_quantity'] ?? 0;
                                    $diffrent_standard_sale += (int) $cus['standard_sale'] ?? 0;
                                    if ($cus['service_quantity'] || $cus['service_standard_sale']) {
                                        if (!in_array($cus['customer_id'], $diffrent_service_customer_names)) {
                                            $diffrent_service_customer_names[] = $cus['customer_id'];
                                        }
                                    }
                                    $diffrent_service_quantity += $cus['service_quantity'];
                                    $diffrent_service_standard_sale += $cus['service_standard_sale'];
                                }
                            }

                            $newArray[$provinceId]['manufacturer']['manufacturer_product_customer_names'] = array_unique(array_merge($newArray[$provinceId]['manufacturer']['manufacturer_product_customer_names'], $manufacturer_product_customer_names));
                            $newArray[$provinceId]['manufacturer']['manufacturer_product_customer_names'] = array_values($newArray[$provinceId]['manufacturer']['manufacturer_product_customer_names']);

                            $newArray[$provinceId]['manufacturer']['manufacturer_order_quantity'] += $manufacturer_order_quantity;
                            $newArray[$provinceId]['manufacturer']['manufacturer_standard_sale'] += $manufacturer_standard_sale;

                            $newArray[$provinceId]['manufacturer']['manufacturer_service_customer_names'] = array_unique(array_merge($newArray[$provinceId]['manufacturer']['manufacturer_service_customer_names'], $manufacturer_service_customer_names));
                            $newArray[$provinceId]['manufacturer']['manufacturer_service_customer_names'] = array_values($newArray[$provinceId]['manufacturer']['manufacturer_service_customer_names']);

                            $newArray[$provinceId]['manufacturer']['manufacturer_service_quantity'] += $manufacturer_service_quantity;
                            $newArray[$provinceId]['manufacturer']['manufacturer_service_standard_sale'] += $manufacturer_service_standard_sale;

                             // Khách khác
                            $newArray[$provinceId]['diffrent']['diffrent_product_customer_names'] = array_unique(array_merge($newArray[$provinceId]['diffrent']['diffrent_product_customer_names'], $diffrent_product_customer_names));
                            $newArray[$provinceId]['diffrent']['diffrent_product_customer_names'] = array_values($newArray[$provinceId]['diffrent']['diffrent_product_customer_names']);

                            $newArray[$provinceId]['diffrent']['diffrent_order_quantity'] += $diffrent_order_quantity;
                            $newArray[$provinceId]['diffrent']['diffrent_standard_sale'] += $diffrent_standard_sale;

                            $newArray[$provinceId]['diffrent']['diffrent_service_customer_names'] = array_unique(array_merge($newArray[$provinceId]['diffrent']['diffrent_service_customer_names'], $diffrent_service_customer_names));
                            $newArray[$provinceId]['diffrent']['diffrent_service_customer_names'] = array_values($newArray[$provinceId]['diffrent']['diffrent_service_customer_names']);

                            $newArray[$provinceId]['diffrent']['diffrent_service_quantity'] += $diffrent_service_quantity;
                            $newArray[$provinceId]['diffrent']['diffrent_service_standard_sale'] += $diffrent_service_standard_sale;

                             // hàng hóa
                            $product_customer_names = array_unique(array_merge($manufacturer_product_customer_names, $diffrent_product_customer_names));
                            $product_customer_names = array_values($product_customer_names);
                            // dịch vụ
                            $service_customer_names = array_unique(array_merge($manufacturer_service_customer_names, $diffrent_service_customer_names));
                            $service_customer_names = array_values($service_customer_names);
                            // Tổng công
                            $total_customer_names = array_unique(array_merge($product_customer_names, $service_customer_names));
                            $total_customer_names = array_values($total_customer_names);

                            // Tông cộng khách hàng
                            $newArray[$provinceId]['totals']['product_customer_names'] = array_unique(array_merge($newArray[$provinceId]['totals']['product_customer_names'], $product_customer_names));
                            $newArray[$provinceId]['totals']['product_customer_names'] = array_values($newArray[$provinceId]['totals']['product_customer_names']);

                            $newArray[$provinceId]['totals']['service_customer_names'] =  array_unique(array_merge($newArray[$provinceId]['totals']['service_customer_names'], $service_customer_names));
                            $newArray[$provinceId]['totals']['service_customer_names'] = array_values($newArray[$provinceId]['totals']['service_customer_names']);

                            $newArray[$provinceId]['totals']['total_customer_names'] =  array_unique(array_merge($newArray[$provinceId]['totals']['total_customer_names'], $total_customer_names));
                            $newArray[$provinceId]['totals']['total_customer_names'] = array_values($newArray[$provinceId]['totals']['total_customer_names']);

                            $newArray[$provinceId]['totals']['settlement_standard_value'] += $settlement_standard_value;
                            $newArray[$provinceId]['totals']['order_quantity'] += $order_quantity;
                            $newArray[$provinceId]['totals']['standard_sale'] += $standard_sale;
                            $newArray[$provinceId]['totals']['service_quantity'] += $service_quantity;
                            $newArray[$provinceId]['totals']['service_standard_sale'] += $service_standard_sale;
                            $newArray[$provinceId]['totals']['total_quantity'] +=  $total_quantity;
                            $newArray[$provinceId]['totals']['total_standard_value'] += $total_standard_value;
                        }
                    });
                });
            }
        });
        return $newArray;
    }

    public static function getDataTargetDepartmentEmployee($year, $department_id)
    {
        return BusinessTargetCompany::where('c.year', $year)
            ->from('business_target_companies as c')
            ->join('business_target_department_groups as dg', 'dg.business_target_company_id', '=', 'c.id')
            ->join('business_target_provinces as p', 'p.business_target_department_group_id', '=', 'dg.id')
            ->join('business_target_departments as d', 'd.business_target_province_id', '=', 'p.id')
            ->select(
                'p.province_id',
                'p.province_name',
                'd.department_id',
                DB::raw('SUM(d.corporate_product_customer_number) as corporate_product_customer_number'),
                DB::raw('SUM(d.corporate_product_quantity_value) as corporate_product_quantity_value'),
                DB::raw('SUM(d.corporate_service_customer_number) as corporate_service_customer_number'),
                DB::raw('SUM(d.corporate_service_quantity_value) as corporate_service_quantity_value'),
                DB::raw('SUM(d.external_product_customer_number) as external_product_customer_number'),
                DB::raw('SUM(d.external_product_quantity_value) as external_product_quantity_value'),
                DB::raw('SUM(d.external_service_customer_number) as external_service_customer_number'),
                DB::raw('SUM(d.external_service_quantity_value) as external_service_quantity_value')
            )
            ->where('d.department_id', $department_id)
            ->where('status', 3)
            ->groupBy(['p.province_id'])
            ->get()
            ->toArray();
    }

    public static function getDataTargetCompany($year)
    {
        return BusinessTargetCompany::where('c.year', $year)
            ->from('business_target_companies as c')
            ->join('business_target_department_groups as dg', 'dg.business_target_company_id', '=', 'c.id')
            ->join('business_target_provinces as p', 'p.business_target_department_group_id', '=', 'dg.id')
            ->join('business_target_departments as d', 'd.business_target_province_id', '=', 'p.id')
            ->select(
                'p.province_id',
                'p.province_name',
                DB::raw('SUM(d.corporate_product_customer_number) as corporate_product_customer_number'),
                DB::raw('SUM(d.corporate_product_quantity_value) as corporate_product_quantity_value'),
                DB::raw('SUM(d.corporate_service_customer_number) as corporate_service_customer_number'),
                DB::raw('SUM(d.corporate_service_quantity_value) as corporate_service_quantity_value'),
                DB::raw('SUM(d.external_product_customer_number) as external_product_customer_number'),
                DB::raw('SUM(d.external_product_quantity_value) as external_product_quantity_value'),
                DB::raw('SUM(d.external_service_customer_number) as external_service_customer_number'),
                DB::raw('SUM(d.external_service_quantity_value) as external_service_quantity_value')
            )
            ->where('status', 3)
            ->groupBy(['p.province_id'])
            ->get()
            ->toArray();
    }
}
