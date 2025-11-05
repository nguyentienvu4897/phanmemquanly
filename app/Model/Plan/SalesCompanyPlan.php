<?php

namespace App\Model\Plan;

use App\BaseModel;
use App\Employee;
use App\Model\Common\Department;
use App\Model\Common\Province;
use App\Model\Plan\SalesDepartmentPlan;
use App\Model\Plan\SalesEmployeePlan;
use App\Model\Plan\SalesEmployeePlanCustomer;
use App\Model\Plan\SalesEmployeePlanProvince;
use App\Model\Product\Group;
use App\Model\Sale\CustomerGroup;
use App\Model\Sale\CustomerHasGroup;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use stdClass;

class SalesCompanyPlan extends BaseModel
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
        return $this->hasMany('App\Model\Plan\SalesDepartmentPlan', 'sales_company_plan_id', 'id');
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
        $this->code = auth()->user()->info->company->code . "_KHBH_STT-" .generateCode(5, $this->id);
        $this->save();
    }

    public function syncDepartments($departments, $year, $status, $department_id) {
        $oldEmpl = 0;
        $newEmpl = 0;
        foreach ($departments as $s) {
            $sales_department_plan_id = $s['sale_department_plan_id'] ?? '';
            $sales_department_plan = SalesDepartmentPlan::find($sales_department_plan_id);
            $sales_department_plan->sales_company_plan_id = $this->id;
            $sales_department_plan->save();
        }
        return [
            'number_employee_old' => $oldEmpl,
            'number_employee_new' => $newEmpl
        ];
    }

    public static function getDataForCompany($department_id, $now_year) {
        $objects = self::with(
            [
                'sales_company' => function($q1) use ($department_id, $now_year) {
                    $q1->with([
                        'sales' => function($q) {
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

    public static function getDataForEdit($id) {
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
        $provinceId = [];
        $customer = [];
        $customerCommon = [];
        $customerNews = [];

        // Get kế hoạch nhân viên
        $emps = SalesEmployeePlan::from('sales_employee_plans as e')
                ->select('sale_department_plan_id', 'm.month', DB::raw('SUM(m.order_quantity) as order_quantity'), DB::raw('SUM(m.order_quantity_value) as order_quantity_value'), DB::raw('SUM(m.standard_sale) as standard_sale'), DB::raw('SUM(m.service_quantity) as service_quantity'), DB::raw('SUM(m.service_quantity_value) as service_quantity_value'), DB::raw('SUM(m.service_standard_sale) as service_standard_sale'), DB::raw('SUM(m.total_quantity) as total_quantity'), DB::raw('SUM(m.total_quantity_value) as total_quantity_value'), DB::raw('SUM(m.total_standard_sale) as total_standard_sale'), DB::raw('SUM(m.settlement_standard_value) as settlement_standard_value'))
                ->join('sales_employee_plan_months as m', 'm.sale_employee_plan_id', '=', 'e.id')
                ->where('status', SalesEmployeePlan::DA_DUYET)
                ->groupBy(['sale_department_plan_id', 'm.month'])
                ->orderBy('m.month', 'asc')
                ->get();
        
        $provinces = SalesEmployeePlanProvince::from('sales_employee_plan_provinces as p')
                ->with([
                    'province'
                ])
                ->select('e.sale_department_plan_id', 'm.month', 'p.province_id', DB::raw('SUM(p.order_quantity) as order_quantity'), DB::raw('SUM(p.order_quantity_value) as order_quantity_value'), DB::raw('SUM(p.standard_sale) as standard_sale'), DB::raw('SUM(p.service_quantity) as service_quantity'), DB::raw('SUM(p.service_standard_sale) as service_standard_sale'), DB::raw('SUM(p.service_quantity_value) as service_quantity_value'), DB::raw('SUM(p.total_quantity) as total_quantity'),  DB::raw('SUM(p.total_quantity_value) as total_quantity_value'), DB::raw('SUM(p.total_standard_sale) as total_standard_sale'), DB::raw('SUM(p.settlement_standard_value) as settlement_standard_value'), DB::raw('JSON_ARRAYAGG(p.id) as sale_employee_plan_province_id'))
                ->join('sales_employee_plan_months as m', 'm.id', '=', 'p.sale_employee_plan_month_id')
                ->join('sales_employee_plans as e', 'm.sale_employee_plan_id', '=', 'e.id')
                ->where('e.status', SalesEmployeePlan::DA_DUYET)
                ->groupBy(['e.sale_department_plan_id', 'm.month', 'p.province_id'])
                ->get();

        $customer_arys = SalesEmployeePlanCustomer::from('sales_employee_plan_customers as c')
                ->select('c.sale_employee_plan_province_id', 'c.id', 'c.customer_id', 'c.customer_name', 'c.customer_contact', 'c.customer_code', 'c.order_quantity', 'c.order_quantity_value', 'c.standard_sale', 'c.service_quantity', 'c.service_quantity_value', 'c.service_standard_sale', 'c.total_quantity_value', 'c.total_quantity', 'c.total_standard_sale', 'c.settlement_standard_value')
                ->join('sales_employee_plans as e', 'c.sale_employee_plan_id', '=', 'e.id')
                ->where('e.status', SalesEmployeePlan::DA_DUYET)
                ->get()
                ->toArray();
        foreach ($object->departments as $k => $o) {
            $provinceIdDep = [];
            $customerDep = [];
            $customerCommonDep = [];
            $customerNewsDep = [];
            $emp = $emps->where('sale_department_plan_id', $o->id)->values();
            $o->months = $emp;
            foreach ($o->months as $pr) {
                $province = $provinces->where('month', $pr['month'])
                    ->where('sale_department_plan_id', $pr['sale_department_plan_id'])
                    ->values();
                $pr->provinces = $province;
                foreach ($pr->provinces as $cu) {
                    $provinceId[] = $cu->province_id;
                    $provinceIdDep[] = $cu->province_id;
                    $sale_employee_plan_province_id = json_decode($cu['sale_employee_plan_province_id'], true);
                    $customers = collect();
                    $filtered = array_filter($customer_arys, function($customer) use ($sale_employee_plan_province_id) {
                        return in_array($customer['sale_employee_plan_province_id'], $sale_employee_plan_province_id);
                    });
                    $customer_ary = array_values($filtered);
                    // $customer_ary = $customer_arys->whereIn('sale_employee_plan_province_id', $sale_employee_plan_province_id)->values()->toArray();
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
        $object->number_province = count(array_unique($provinceId) ?? []);
        $object->sum_total_number_customer = count(array_unique($customer) ?? []);
        $object->sum_total_number_customer_common = count(array_unique($customerCommon) ?? []);
        $object->sum_total_number_customer_new = count(array_unique($customerNews) ?? []);
		return $object;
    }

    public static function searchByFilter($request) {
        $select = ['*'];
        $result = self::from('sales_company_plans')
            ->with([
                'company',
                'approve_created' => withInfo(true),
                'employee_create' => withInfo(true),
            ]);

        if ($request->_type == 'for-approved') {
            $userId = Employee::withPermissionRole('Duyệt kế hoạch bán hàng công ty', auth()->user()->info->company_id);
            $result->whereIn('status', [SalesDepartmentPlan::CHO_DUYET, SalesDepartmentPlan::DA_DUYET])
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
            if (auth()->user()->can('Xem danh sách kế hoạch bán hàng theo tổng công ty')) {
            } else if (auth()->user()->can('Xem danh sách kế hoạch bán hàng theo công ty')) {
                $result->where('company_id', auth()->user()->info->company_id);
            } else if (auth()->user()->can('Xem danh sách kế hoạch bán hàng theo phòng ban')) {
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

    public function canCancelApprove() {
        return $this->status == 3 && $this->approved_by == auth()->user()->id && Auth::user()->can('Duyệt kế hoạch bán hàng công ty');
    }

    public function canApprove() {
        $userId = Employee::withPermissionRole('Duyệt kế hoạch bán hàng công ty', auth()->user()->info->company_id);
        if ($this->status == 2 && in_array(Auth::user()->id, $userId)) return true;
        if ($this->status == 2 && auth()->user()->hasRole('Super Admin')) return true;
        return false;
    }

    public function canView() {
        if (Auth::user()->hasRole('Super Admin')) return true;
        if ($this->created_by == Auth::user()->id) return true;
        if (Auth::user()->id == $this->approver_id) return true;
        if (Auth::user()->can('Xem danh sách kế hoạch bán hàng theo phòng ban') && Auth::user()->info->department_id == $this->department_id) return true;
        if (Auth::user()->can('Xem danh sách kế hoạch bán hàng theo công ty') && Auth::user()->info->company_id == $this->company_id) return true;
        if (Auth::user()->can('Xem danh sách kế hoạch bán hàng theo tổng công ty')) return true;
        return false;
    }

    public static function getListTableAttribute($objects) {
        $data = '';
        foreach ($objects as $index => $object) {
            $data = $data.'<tr>';
            $data = $data.'<td style="border: 1px solid black; text-align: center;">'.($index + 1).'</td>';
            $data = $data.'<td style="border: 1px solid black">'.($object->code).'</td>';
            $data = $data.'<td style="border: 1px solid black; text-align: right">'.($object->year).'</td>';
            $data = $data.'<td style="border: 1px solid black">'.($object->company->name).'</td>';
            $data = $data.'<td style="border: 1px solid black; text-align: right">'.formatCurrency($object->total_quantity).'</td>';
            $data = $data.'<td style="border: 1px solid black; text-align: right">'.formatCurrency($object->total_quantity_value).'</td>';
            $data = $data.'<td style="border: 1px solid black; text-align: right">'.formatCurrency($object->total_standard_sale).'</td>';
            $data = $data.'<td style="border: 1px solid black">'.($object->created_by ? $object->employee_create->fullname : '').'</td>';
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
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>SL hợp đồng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 180px"><b>DS theo HĐ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 180px"><b>DS tiêu chuẩn</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 180px"><b>Người lập</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Ngày lập</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 180px"><b>Người duyệt</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Ngày duyệt</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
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
        $result['CHI_TIET'] = (new SalesCompanyPlan())->getProductTableAttribute($object, $type, $request);

        return $result;
    }

    public function getProductTableAttribute($object, $type, $request) {
        $data = '';
        // dd($object);
        if ($type == 'detail' || $type == 'total') {
            foreach ($object->departments as $key => $item) {
            if ($type == 'total') {
                $data = $data.'<tr>';
                $data = $data.'<td class="v-align-middle text-center; border: 1px solid black;">'.($key + 1).'</td>';
                $data = $data.'<td style="text-align: left; border: 1px solid black;" colspan="5">'. $item->department->name .' - '. formatCurrency($item['number_employee_old']) .' nhân sự - '. formatCurrency($item['number_employee_new']) .' nhân sự mới - '. formatCurrency($item['number_province']) .' thị trường - '. formatCurrency($item['number_customer_old']) .' khách - '. formatCurrency($item['number_customer_new']) .' khách mới khai thác - '. formatCurrency($item['number_customer_common']) .' khách hàng chung</td>';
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
                $data = $data.'<td style="text-align: left; border: 1px solid black;" colspan="5"><b>'. $item->department->name .' - '. formatCurrency($item['number_employee_old']) .' nhân sự - '. formatCurrency($item['number_employee_new']) .' nhân sự mới - '. formatCurrency($item['number_province']) .' thị trường - '. formatCurrency($item['number_customer_old']) .' khách - '. formatCurrency($item['number_customer_new']) .' khách mới khai thác - '. formatCurrency($item['number_customer_common']) .' khách hàng chung</b></td>';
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

                foreach ($item['months'] as $index => $month) {
                    $rowspan = $month['provinces']->reduce(function ($acc, $cur) {
                        return $acc + count($cur['customers']);
                    }, 0);
                    $province_shift = $month['provinces']->shift();
                    $rowspan_province = count($province_shift['customers']);
                    $customer_shift = $province_shift['customers']->shift();
                    $customer_type = '';
                    if (isset($customer_shift['customer_id']) && $customer_shift['customer_contact'] == null) {
                        $customer_type = 'Khách hàng chung';
                    } else if ($customer_shift['customer_contact'] != null) {
                        $customer_type = 'Đang theo dõi';
                    } else {
                        $customer_type = 'Mới khai thác';
                    }

                    $data = $data.'<tr>';
                    $data = $data.'<td class="v-align-middle text-center; border: 1px solid black;" rowspan="'.$rowspan.'">'.($key + 1).'.'.($index + 1).'</td>';
                    $data = $data.'<td class="v-align-middle" style="border: 1px solid black; white-space: nowrap;" rowspan="'.$rowspan.'"> Tháng '.$month['month'].'<br><span style="color: #3498db; white-space: nowrap;">('.$rowspan.' khách)</span></td>';
                    $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" rowspan="'.$rowspan_province.'">'.$province_shift->province['name'].'<br><span style="color: #3498db; white-space: nowrap;">('.$rowspan_province.' khách)</span></td>';
                    $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer_shift['customer_code'].'-'.$customer_shift['customer_name'].'</td>';
                    $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer_shift['customer_contact'].'</td>';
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
                    foreach ($province_shift['customers'] as $customer) {
                        if (isset($customer['customer_id']) && $customer['customer_contact'] == null) {
                            $customer_type = 'Khách hàng chung';
                        } else if ($customer['customer_contact'] != null) {
                            $customer_type = 'Đang theo dõi';
                        } else {
                            $customer_type = 'Mới khai thác';
                        }
                        $data = $data.'<tr>';
                        $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer['customer_code'].'-'.$customer['customer_name'].'</td>';
                        $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer['customer_contact'].'</td>';
                        $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer_type.'</td>';
                        $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.( $customer['settlement_standard_value'] != 0 ? formatCurrency($customer['settlement_standard_value']) : '' ).'</td>';
                        $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.( $customer['order_quantity'] != 0 ? formatCurrency($customer['order_quantity']) : '' ).'</td>';
                        $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.( $customer['order_quantity_value'] != 0 ? formatCurrency($customer['order_quantity_value']) : '' ).'</td>';
                        $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.( $customer['standard_sale'] != 0 ? formatCurrency($customer['standard_sale']) : '' ).'</td>';
                        $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.( $customer['service_quantity'] != 0 ? formatCurrency($customer['service_quantity']) : '' ).'</td>';
                        $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.( $customer['service_quantity_value'] != 0 ? formatCurrency($customer['service_quantity_value']) : '' ).'</td>';
                        $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.( $customer['service_standard_sale'] != 0 ? formatCurrency($customer['service_standard_sale']) : '' ).'</td>';
                        $data = $data.'</tr>';
                    }
                    foreach ($month['provinces'] as $province) {
                        $rowspan_province = count($province['customers']);
                        $customer_shift = $province['customers']->shift();
                        if (isset($customer_shift['customer_id']) && $customer_shift['customer_contact'] == null) {
                            $customer_type = 'Khách hàng chung';
                        } else if ($customer_shift['customer_contact'] != null) {
                            $customer_type = 'Đang theo dõi';
                        } else {
                            $customer_type = 'Mới khai thác';
                        }
                        $data = $data.'<tr>';
                        $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" rowspan="'.$rowspan_province.'">'.$province->province['name'].'<br><span style="color: #3498db">('.$rowspan_province.' khách)</span></td>';
                        $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer_shift['customer_code'].'-'.$customer_shift['customer_name'].'</td>';
                        $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer_shift['customer_contact'].'</td>';
                        $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer_type.'</td>';
                        $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.( $customer_shift['settlement_standard_value'] != 0 ? formatCurrency($customer_shift['settlement_standard_value']) : '' ).'</td>';
                        $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.( $customer_shift['order_quantity'] != 0 ? formatCurrency($customer_shift['order_quantity']) : '' ).'</td>';
                        $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.( $customer_shift['order_quantity_value'] != 0 ? formatCurrency($customer_shift['order_quantity_value']) : '' ).'</td>';
                        $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.( $customer_shift['standard_sale'] != 0 ? formatCurrency($customer_shift['standard_sale']) : '' ).'</td>';
                        $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.( $customer_shift['service_quantity'] != 0 ? formatCurrency($customer_shift['service_quantity']) : '' ).'</td>';
                        $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.( $customer_shift['service_quantity_value'] != 0 ? formatCurrency($customer_shift['service_quantity_value']) : '' ).'</td>';
                        $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.( $customer_shift['service_standard_sale'] != 0 ? formatCurrency($customer_shift['service_standard_sale']) : '' ).'</td>';
                        $data = $data.'</tr>';
                        foreach ($province['customers'] as $customer) {
                            if (isset($customer['customer_id']) && $customer['customer_contact'] == null) {
                                $customer_type = 'Khách hàng chung';
                            } else if ($customer['customer_contact'] != null) {
                                $customer_type = 'Đang theo dõi';
                            } else {
                                $customer_type = 'Mới khai thác';
                            }
                            $data = $data.'<tr>';
                            $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer['customer_code'].'-'.$customer['customer_name'].'</td>';
                            $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer['customer_contact'].'</td>';
                            $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer_type.'</td>';
                            $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.( $customer['settlement_standard_value'] != 0 ? formatCurrency($customer['settlement_standard_value']) : '' ).'</td>';
                            $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.( $customer['order_quantity'] != 0 ? formatCurrency($customer['order_quantity']) : '' ).'</td>';
                            $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.( $customer['order_quantity_value'] != 0 ? formatCurrency($customer['order_quantity_value']) : '' ).'</td>';
                            $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.( $customer['standard_sale'] != 0 ? formatCurrency($customer['standard_sale']) : '' ).'</td>';
                            $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.( $customer['service_quantity'] != 0 ? formatCurrency($customer['service_quantity']) : '' ).'</td>';
                            $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.( $customer['service_quantity_value'] != 0 ? formatCurrency($customer['service_quantity_value']) : '' ).'</td>';
                            $data = $data.'<td style="text-align: right; border: 1px solid black;" >'.( $customer['service_standard_sale'] != 0 ? formatCurrency($customer['service_standard_sale']) : '' ).'</td>';
                            $data = $data.'</tr>';
                        }
                    }

                }
            }
            }
            $result = '<table style="width: 100%; font-size: 11px;">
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
                        <td style="text-align: center; border: 1px solid black;" colspan="6"><b>Tổng cộng - '. formatCurrency($object['number_employee_old']) .' nhân sự - '. formatCurrency($object['number_employee_new']) .' nhân sự mới - '. formatCurrency($object['number_province']) .' thị trường - '. formatCurrency($object['number_customer_old']) .' khách - '. formatCurrency($object['number_customer_new']) .' khách mới khai thác - '. formatCurrency($object['number_customer_common']) .' khách hàng chung</b></td>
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
                '</tbody>
            </table>';
        } else if($type == 'province' || $type =='month') {
            if ($type == 'province') {
                $data = $data.'<tr>';
                $data = $data.'<td class="v-align-middle" style="border: 1px solid black; text-transform: uppercase;" rowspan="2" colspan="2"><b>Công ty</b></td>';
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
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['totals']['product_number_customer'] != 0 ? formatCurrency($province['totals']['product_number_customer']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['totals']['order_quantity'] != 0 ? formatCurrency($province['totals']['order_quantity']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['totals']['standard_sale'] != 0 ? formatCurrency($province['totals']['standard_sale']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['totals']['service_number_customer'] != 0 ? formatCurrency($province['totals']['service_number_customer']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['totals']['service_quantity'] != 0 ? formatCurrency($province['totals']['service_quantity']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['totals']['service_standard_sale'] != 0 ? formatCurrency($province['totals']['service_standard_sale']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['totals']['total_number_customer'] != 0 ? formatCurrency($province['totals']['total_number_customer']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['totals']['total_quantity'] != 0 ? formatCurrency($province['totals']['total_quantity']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['totals']['total_standard_value'] != 0 ? formatCurrency($province['totals']['total_standard_value']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['manufacturer']['manufacturer_number_customer'] != 0 ? formatCurrency($province['manufacturer']['manufacturer_number_customer']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['manufacturer']['manufacturer_order_quantity'] != 0 ? formatCurrency($province['manufacturer']['manufacturer_order_quantity']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['manufacturer']['manufacturer_standard_sale'] != 0 ? formatCurrency($province['manufacturer']['manufacturer_standard_sale']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['manufacturer']['manufacturer_service_number_customer'] != 0 ? formatCurrency($province['manufacturer']['manufacturer_service_number_customer']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['manufacturer']['manufacturer_service_quantity'] != 0 ? formatCurrency($province['manufacturer']['manufacturer_service_quantity']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['manufacturer']['manufacturer_service_standard_sale'] != 0 ? formatCurrency($province['manufacturer']['manufacturer_service_standard_sale']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['diffrent']['diffrent_number_customer'] != 0 ? formatCurrency($province['diffrent']['diffrent_number_customer']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['diffrent']['diffrent_order_quantity'] != 0 ? formatCurrency($province['diffrent']['diffrent_order_quantity']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['diffrent']['diffrent_standard_sale'] != 0 ? formatCurrency($province['diffrent']['diffrent_standard_sale']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['diffrent']['diffrent_service_number_customer'] != 0 ? formatCurrency($province['diffrent']['diffrent_service_number_customer']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['diffrent']['diffrent_service_quantity'] != 0 ? formatCurrency($province['diffrent']['diffrent_service_quantity']) : '').'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.($province['diffrent']['diffrent_service_standard_sale'] != 0 ? formatCurrency($province['diffrent']['diffrent_service_standard_sale']) : '').'</b></td>';
                    $data = $data.'</tr>';

                    ksort($province['months']);
                    $months = array_values($province['months']);
                    foreach ($months as $indexMonth => $month) {

                        $data = $data.'<tr>';
                        $data = $data.'<td class="v-align-middle text-center; border: 1px solid black;">'.($indexProvince + 1).'.'.($indexMonth + 1).'</td>';
                        $data = $data.'<td class="v-align-middle" style="border: 1px solid black;"> Tháng '.$month['month'].'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">-</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['settlement_standard_value'] != 0 ? formatCurrency($month['settlement_standard_value']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['product_number_customer'] != 0 ? formatCurrency($month['product_number_customer']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['order_quantity'] != 0 ? formatCurrency($month['order_quantity']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['standard_sale'] != 0 ? formatCurrency($month['standard_sale']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['service_number_customer'] != 0 ? formatCurrency($month['service_number_customer']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['service_quantity'] != 0 ? formatCurrency($month['service_quantity']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['service_standard_sale'] != 0 ? formatCurrency($month['service_standard_sale']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['product_number_customer'] + $month['service_number_customer'] != 0 ? formatCurrency($month['product_number_customer'] + $month['service_number_customer']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['total_quantity'] != 0 ? formatCurrency($month['total_quantity']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['total_standard_value'] != 0 ? formatCurrency($month['total_standard_value']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['manufacturer_number_customer'] != 0 ? formatCurrency($month['manufacturer_number_customer']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['manufacturer_order_quantity'] != 0 ? formatCurrency($month['manufacturer_order_quantity']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['manufacturer_standard_sale'] != 0 ? formatCurrency($month['manufacturer_standard_sale']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['manufacturer_service_number_customer'] != 0 ? formatCurrency($month['manufacturer_service_number_customer']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['manufacturer_service_quantity'] != 0 ? formatCurrency($month['manufacturer_service_quantity']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['manufacturer_service_standard_sale'] != 0 ? formatCurrency($month['manufacturer_service_standard_sale']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['diffrent_number_customer'] != 0 ? formatCurrency($month['diffrent_number_customer']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['diffrent_order_quantity'] != 0 ? formatCurrency($month['diffrent_order_quantity']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['diffrent_standard_sale'] != 0 ? formatCurrency($month['diffrent_standard_sale']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['diffrent_service_number_customer'] != 0 ? formatCurrency($month['diffrent_service_number_customer']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['diffrent_service_quantity'] != 0 ? formatCurrency($month['diffrent_service_quantity']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['diffrent_service_standard_sale'] != 0 ? formatCurrency($month['diffrent_service_standard_sale']) : '').'</td>';
                        $data = $data.'</tr>';

                        if (isset($request->expand) && $request->expand) {
                            ksort($month['department_ids']);
                            $departments = array_values($month['department_ids']);
                            foreach ($departments as $indexDepartment => $department) {

                                $data = $data.'<tr>';
                                $data = $data.'<td class="v-align-middle text-center; border: 1px solid black;">'.($indexProvince + 1).'.'.($indexMonth + 1).'.'.($indexDepartment + 1).'</td>';
                                $data = $data.'<td class="v-align-middle" style="border: 1px solid black;">'.$department['fullname'].'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">-</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['settlement_standard_value'] != 0 ? formatCurrency($department['settlement_standard_value']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['product_number_customer'] != 0 ? formatCurrency($department['product_number_customer']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['order_quantity'] != 0 ? formatCurrency($department['order_quantity']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['standard_sale'] != 0 ? formatCurrency($department['standard_sale']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['service_number_customer'] != 0 ? formatCurrency($department['service_number_customer']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['service_quantity'] != 0 ? formatCurrency($department['service_quantity']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['service_standard_sale'] != 0 ? formatCurrency($department['service_standard_sale']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['product_number_customer'] + $department['service_number_customer'] != 0 ? formatCurrency($department['product_number_customer'] + $department['service_number_customer']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['total_quantity'] != 0 ? formatCurrency($department['total_quantity']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['total_standard_value'] != 0 ? formatCurrency($department['total_standard_value']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['manufacturer_number_customer'] != 0 ? formatCurrency($department['manufacturer_number_customer']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['manufacturer_order_quantity'] != 0 ? formatCurrency($department['manufacturer_order_quantity']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['manufacturer_standard_sale'] != 0 ? formatCurrency($department['manufacturer_standard_sale']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['manufacturer_service_number_customer'] != 0 ? formatCurrency($department['manufacturer_service_number_customer']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['manufacturer_service_quantity'] != 0 ? formatCurrency($department['manufacturer_service_quantity']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['manufacturer_service_standard_sale'] != 0 ? formatCurrency($department['manufacturer_service_standard_sale']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['diffrent_number_customer'] != 0 ? formatCurrency($department['diffrent_number_customer']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['diffrent_order_quantity'] != 0 ? formatCurrency($department['diffrent_order_quantity']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['diffrent_standard_sale'] != 0 ? formatCurrency($department['diffrent_standard_sale']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['diffrent_service_number_customer'] != 0 ? formatCurrency($department['diffrent_service_number_customer']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['diffrent_service_quantity'] != 0 ? formatCurrency($department['diffrent_service_quantity']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['diffrent_service_standard_sale'] != 0 ? formatCurrency($department['diffrent_service_standard_sale']) : '').'</td>';
                                $data = $data.'</tr>';
                            }
                        }
                    }
                }
            } else {
                $data = $data.'<tr>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;" colspan="2"><b>Công ty</b></td>';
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

                    $data = $data.'<tr>';
                    $data = $data.'<td class="v-align-middle text-center; border: 1px solid black;"><b>'.($indexMonth + 1).'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="border: 1px solid black; text-transform: uppercase;"><b> Tháng '.$month['month'].'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['settlement_standard_value'] != 0 ? formatCurrency($month['settlement_standard_value']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['product_number_customer'] != 0 ? formatCurrency($month['product_number_customer']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['order_quantity'] != 0 ? formatCurrency($month['order_quantity']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['standard_sale'] != 0 ? formatCurrency($month['standard_sale']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['service_number_customer'] != 0 ? formatCurrency($month['service_number_customer']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['service_quantity'] != 0 ? formatCurrency($month['service_quantity']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['service_standard_sale'] != 0 ? formatCurrency($month['service_standard_sale']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['total_number_customer'] != 0 ? formatCurrency($month['total_number_customer']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['total_quantity'] != 0 ? formatCurrency($month['total_quantity']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['total_standard_value'] != 0 ? formatCurrency($month['total_standard_value']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['manufacturer_number_customer'] != 0 ? formatCurrency($month['manufacturer_number_customer']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['manufacturer_order_quantity'] != 0 ? formatCurrency($month['manufacturer_order_quantity']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['manufacturer_standard_sale'] != 0 ? formatCurrency($month['manufacturer_standard_sale']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['manufacturer_service_number_customer'] != 0 ? formatCurrency($month['manufacturer_service_number_customer']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['manufacturer_service_quantity'] != 0 ? formatCurrency($month['manufacturer_service_quantity']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['manufacturer_service_standard_sale'] != 0 ? formatCurrency($month['manufacturer_service_standard_sale']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['diffrent_number_customer'] != 0 ? formatCurrency($month['diffrent_number_customer']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['diffrent_order_quantity'] != 0 ? formatCurrency($month['diffrent_order_quantity']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['diffrent_standard_sale'] != 0 ? formatCurrency($month['diffrent_standard_sale']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['diffrent_service_number_customer'] != 0 ? formatCurrency($month['diffrent_service_number_customer']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['diffrent_service_quantity'] != 0 ? formatCurrency($month['diffrent_service_quantity']) : '').'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($month['diffrent_service_standard_sale'] != 0 ? formatCurrency($month['diffrent_service_standard_sale']) : '').'</td>';
                    $data = $data.'</tr>';

                    ksort($month['provinces']);
                    $provinces = array_values($month['provinces']);
                    foreach ($provinces as $indexProvince => $province) {

                        $data = $data.'<tr>';
                        $data = $data.'<td class="v-align-middle text-center; border: 1px solid black; font-style: italic;"><b>'.($indexMonth + 1).'.'.($indexProvince + 1).'</b></td>';
                        $data = $data.'<td class="v-align-middle" style="border: 1px solid black; font-style: italic;"><b>'.$province['province_name'].'</b></td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['settlement_standard_value'] != 0 ? formatCurrency($province['settlement_standard_value']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['product_number_customer'] != 0 ? formatCurrency($province['product_number_customer']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['order_quantity'] != 0 ? formatCurrency($province['order_quantity']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['standard_sale'] != 0 ? formatCurrency($province['standard_sale']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['service_number_customer'] != 0 ? formatCurrency($province['service_number_customer']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['service_quantity'] != 0 ? formatCurrency($province['service_quantity']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['service_standard_sale'] != 0 ? formatCurrency($province['service_standard_sale']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['product_number_customer'] + $province['service_number_customer'] != 0 ? formatCurrency($province['product_number_customer'] + $province['service_number_customer']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['total_quantity'] != 0 ? formatCurrency($province['total_quantity']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['total_standard_value'] != 0 ? formatCurrency($province['total_standard_value']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['manufacturer_number_customer'] != 0 ? formatCurrency($province['manufacturer_number_customer']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['manufacturer_order_quantity'] != 0 ? formatCurrency($province['manufacturer_order_quantity']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['manufacturer_standard_sale'] != 0 ? formatCurrency($province['manufacturer_standard_sale']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['manufacturer_service_number_customer'] != 0 ? formatCurrency($province['manufacturer_service_number_customer']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['manufacturer_service_quantity'] != 0 ? formatCurrency($province['manufacturer_service_quantity']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['manufacturer_service_standard_sale'] != 0 ? formatCurrency($province['manufacturer_service_standard_sale']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['diffrent_number_customer'] != 0 ? formatCurrency($province['diffrent_number_customer']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['diffrent_order_quantity'] != 0 ? formatCurrency($province['diffrent_order_quantity']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['diffrent_standard_sale'] != 0 ? formatCurrency($province['diffrent_standard_sale']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['diffrent_service_number_customer'] != 0 ? formatCurrency($province['diffrent_service_number_customer']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['diffrent_service_quantity'] != 0 ? formatCurrency($province['diffrent_service_quantity']) : '').'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($province['diffrent_service_standard_sale'] != 0 ? formatCurrency($province['diffrent_service_standard_sale']) : '').'</td>';
                        $data = $data.'</tr>';

                        if (isset($request->expand) && $request->expand) {
                            ksort($province['department_ids']);
                            $departments = array_values($province['department_ids']);
                            foreach ($departments as $indexDepartment => $department) {

                                $data = $data.'<tr>';
                                $data = $data.'<td class="v-align-middle text-center; border: 1px solid black;">'.($indexMonth + 1).'.'.($indexProvince + 1).'.'.($indexDepartment + 1).'</td>';
                                $data = $data.'<td class="v-align-middle" style="border: 1px solid black;">'.$department['fullname'].'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['settlement_standard_value'] != 0 ? formatCurrency($department['settlement_standard_value']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['product_number_customer'] != 0 ? formatCurrency($department['product_number_customer']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['order_quantity'] != 0 ? formatCurrency($department['order_quantity']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['standard_sale'] != 0 ? formatCurrency($department['standard_sale']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['service_number_customer'] != 0 ? formatCurrency($department['service_number_customer']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['service_quantity'] != 0 ? formatCurrency($department['service_quantity']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['service_standard_sale'] != 0 ? formatCurrency($department['service_standard_sale']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['product_number_customer'] + $department['service_number_customer'] != 0 ? formatCurrency($department['product_number_customer'] + $department['service_number_customer']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['total_quantity'] != 0 ? formatCurrency($department['total_quantity']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['total_standard_value'] != 0 ? formatCurrency($department['total_standard_value']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['manufacturer_number_customer'] != 0 ? formatCurrency($department['manufacturer_number_customer']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['manufacturer_order_quantity'] != 0 ? formatCurrency($department['manufacturer_order_quantity']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['manufacturer_standard_sale'] != 0 ? formatCurrency($department['manufacturer_standard_sale']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['manufacturer_service_number_customer'] != 0 ? formatCurrency($department['manufacturer_service_number_customer']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['manufacturer_service_quantity'] != 0 ? formatCurrency($department['manufacturer_service_quantity']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['manufacturer_service_standard_sale'] != 0 ? formatCurrency($department['manufacturer_service_standard_sale']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['diffrent_number_customer'] != 0 ? formatCurrency($department['diffrent_number_customer']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['diffrent_order_quantity'] != 0 ? formatCurrency($department['diffrent_order_quantity']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['diffrent_standard_sale'] != 0 ? formatCurrency($department['diffrent_standard_sale']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['diffrent_service_number_customer'] != 0 ? formatCurrency($department['diffrent_service_number_customer']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['diffrent_service_quantity'] != 0 ? formatCurrency($department['diffrent_service_quantity']) : '').'</td>';
                                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.($department['diffrent_service_standard_sale'] != 0 ? formatCurrency($department['diffrent_service_standard_sale']) : '').'</td>';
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
        $collection = collect($request->departments);
        $provinces = Province::query()->select('id', 'name')->where('status', 1)->get()->toArray();
        if ($request->year) {
            // Get chỉ tiêu
            $target_emp = SalesDepartmentPlan::getDataTargetCompany($request->year);
        }
        $provinces_col = collect($provinces);
        $target_emp_collect = collect($target_emp);
        // Lặp qua từng phần tử trong mảng $array['sales']
        $collection->each(function ($sale) use (&$newArray, $provinces_col, $target_emp_collect) {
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
                                    'target_total_customer_number' => 0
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
                                ],
                            ];
                        }

                        $monthNumber = (int)$month['month'];

                        // Kiểm tra xem tháng đã tồn tại trong mảng mới chưa
                        if (!isset($newArray[$provinceId]['months'][$monthNumber])) {
                            $newArray[$provinceId]['months'][$monthNumber] = [
                                    'month' => $monthNumber,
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
                            $target_total_quantity_value = $target_product_customer_number + $target_service_customer_number;
                            $target_total_customer_number = $target_product_quantity_value + $target_service_quantity_value;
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

                            $newArray[$provinceId]['manufacturer']['target_total_customer_number'] = $target_product_customer_number1;
                            $newArray[$provinceId]['manufacturer']['target_product_quantity_value'] = $target_product_quantity_value1;
                            $newArray[$provinceId]['manufacturer']['target_service_customer_number'] = $target_service_customer_number1;
                            $newArray[$provinceId]['manufacturer']['target_service_quantity_value'] = $target_service_quantity_value1;

                            $newArray[$provinceId]['diffrent']['target_total_customer_number'] = $target_product_customer_number2;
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
                        if ($order_quantity || $standard_sale) {
                            $product_number_customer = (int) count($province['customers']);
                        } else {
                            $product_number_customer = 0;
                        }
                        if ($service_quantity || $service_standard_sale) {
                            $service_number_customer = (int) count($province['customers']);
                        } else {
                            $service_number_customer = 0;
                        }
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
                        $newArray[$provinceId]['totals']['product_number_customer'] += $product_number_customer;
                        $newArray[$provinceId]['totals']['service_number_customer'] += $service_number_customer;
                        $newArray[$provinceId]['totals']['settlement_standard_value'] += $settlement_standard_value;
                        $newArray[$provinceId]['totals']['order_quantity'] += $order_quantity;
                        $newArray[$provinceId]['totals']['standard_sale'] += $standard_sale;
                        $newArray[$provinceId]['totals']['service_quantity'] += $service_quantity;
                        $newArray[$provinceId]['totals']['service_standard_sale'] += $service_standard_sale;
                        $newArray[$provinceId]['totals']['total_quantity'] +=  $total_quantity;
                        $newArray[$provinceId]['totals']['total_standard_value'] += $total_standard_value;
                        $newArray[$provinceId]['totals']['total_number_customer'] += ($product_number_customer + $service_number_customer);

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
                        foreach ($province['customers'] as $cus) {
                            if (($cus['is_manufacturer'] ?? '') == 1) {
                                if ($cus['order_quantity'] || $cus['standard_sale']) {
                                    $manufacturer_number_customer += 1;
                                }
                                $manufacturer_order_quantity += $cus['order_quantity'];
                                $manufacturer_standard_sale += $cus['standard_sale'];
                                if ($cus['service_quantity'] || $cus['service_standard_sale']) {
                                    $manufacturer_service_number_customer += 1;
                                }
                                $manufacturer_service_quantity += $cus['service_quantity'];
                                $manufacturer_service_standard_sale += $cus['service_standard_sale'];
                            } else {
                                if ($cus['order_quantity'] || $cus['standard_sale']) {
                                    $diffrent_number_customer += 1;
                                }
                                $diffrent_order_quantity += $cus['order_quantity'];
                                $diffrent_standard_sale += $cus['standard_sale'];
                                if ($cus['service_quantity'] || $cus['service_standard_sale']) {
                                    $diffrent_service_number_customer += 1;
                                }
                                $diffrent_service_quantity += $cus['service_quantity'];
                                $diffrent_service_standard_sale += $cus['service_standard_sale'];
                            }
                        }

                        $newArray[$provinceId]['manufacturer']['manufacturer_number_customer'] += $manufacturer_number_customer;
                        $newArray[$provinceId]['manufacturer']['manufacturer_order_quantity'] += $manufacturer_order_quantity;
                        $newArray[$provinceId]['manufacturer']['manufacturer_standard_sale'] += $manufacturer_standard_sale;
                        $newArray[$provinceId]['manufacturer']['manufacturer_service_number_customer'] += $manufacturer_service_number_customer;
                        $newArray[$provinceId]['manufacturer']['manufacturer_service_quantity'] += $manufacturer_service_quantity;
                        $newArray[$provinceId]['manufacturer']['manufacturer_service_standard_sale'] += $manufacturer_service_standard_sale;

                        $newArray[$provinceId]['diffrent']['diffrent_number_customer'] += $diffrent_number_customer;
                        $newArray[$provinceId]['diffrent']['diffrent_order_quantity'] += $diffrent_order_quantity;
                        $newArray[$provinceId]['diffrent']['diffrent_standard_sale'] += $diffrent_standard_sale;
                        $newArray[$provinceId]['diffrent']['diffrent_service_number_customer'] += $diffrent_service_number_customer;
                        $newArray[$provinceId]['diffrent']['diffrent_service_quantity'] += $diffrent_service_quantity;
                        $newArray[$provinceId]['diffrent']['diffrent_service_standard_sale'] += $diffrent_service_standard_sale;
                        // $newArray[$provinceId]['totals']['customer_names'] = array_unique(array_merge($newArray[$provinceId]['totals']['customer_names'], $customerNames));

                        // $newArray[$provinceId]['totals']['customer_names'] = array_values($newArray[$provinceId]['totals']['customer_names']);

                        $newArray[$provinceId]['months'][$monthNumber]['product_number_customer'] += $product_number_customer;
                        $newArray[$provinceId]['months'][$monthNumber]['service_number_customer'] += $service_number_customer;
                        $newArray[$provinceId]['months'][$monthNumber]['settlement_standard_value'] += $settlement_standard_value;
                        $newArray[$provinceId]['months'][$monthNumber]['order_quantity'] += $order_quantity;
                        $newArray[$provinceId]['months'][$monthNumber]['standard_sale'] += $standard_sale;
                        $newArray[$provinceId]['months'][$monthNumber]['service_quantity'] += $service_quantity;
                        $newArray[$provinceId]['months'][$monthNumber]['service_standard_sale'] += $service_standard_sale;
                        $newArray[$provinceId]['months'][$monthNumber]['total_quantity'] += $total_quantity;
                        $newArray[$provinceId]['months'][$monthNumber]['total_standard_value'] += $total_standard_value;
                        $newArray[$provinceId]['months'][$monthNumber]['total_number_customer'] += ($product_number_customer + $service_number_customer);

                        $newArray[$provinceId]['months'][$monthNumber]['manufacturer_number_customer'] += $manufacturer_number_customer;
                        $newArray[$provinceId]['months'][$monthNumber]['manufacturer_order_quantity'] += $manufacturer_order_quantity;
                        $newArray[$provinceId]['months'][$monthNumber]['manufacturer_standard_sale'] += $manufacturer_standard_sale;
                        $newArray[$provinceId]['months'][$monthNumber]['manufacturer_service_number_customer'] += $manufacturer_service_number_customer;
                        $newArray[$provinceId]['months'][$monthNumber]['manufacturer_service_quantity'] += $manufacturer_service_quantity;
                        $newArray[$provinceId]['months'][$monthNumber]['manufacturer_service_standard_sale'] += $manufacturer_service_standard_sale;
                        $newArray[$provinceId]['months'][$monthNumber]['diffrent_number_customer'] += $diffrent_number_customer;
                        $newArray[$provinceId]['months'][$monthNumber]['diffrent_order_quantity'] += $diffrent_order_quantity;
                        $newArray[$provinceId]['months'][$monthNumber]['diffrent_standard_sale'] += $diffrent_standard_sale;
                        $newArray[$provinceId]['months'][$monthNumber]['diffrent_service_number_customer'] += $diffrent_service_number_customer;
                        $newArray[$provinceId]['months'][$monthNumber]['diffrent_service_quantity'] += $diffrent_service_quantity;
                        $newArray[$provinceId]['months'][$monthNumber]['diffrent_service_standard_sale'] += $diffrent_service_standard_sale;
                        // $ary_customer = array_unique(array_merge($newArray[$provinceId]['months'][$monthNumber]['customer_names'] ?? [], $customerNames));
                        // $newArray[$provinceId]['months'][$monthNumber]['customer_names'] = array_unique(array_merge($newArray[$provinceId]['months'][$monthNumber]['customer_names'] ?? [], $customerNames));
                        // $newArray[$provinceId]['months'][$monthNumber]['customer_names'] = array_values($newArray[$provinceId]['months'][$monthNumber]['customer_names']);
                        $department_id = $sale['department_id'];

                        // Kiểm tra xem employee_id đã tồn tại trong mảng mới chưa
                        if (!isset($newArray[$provinceId]['months'][$monthNumber]['department_ids'][$department_id])) {
                            $departmentObj = Department::find($department_id);
                            $newArray[$provinceId]['months'][$monthNumber]['department_ids'][$department_id] = [
                                'fullname' =>  $departmentObj->name,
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
                                'customer_names' => []
                            ];
                        }

                        $newArray[$provinceId]['months'][$monthNumber]['department_ids'][$department_id]['product_number_customer'] += $product_number_customer;
                        $newArray[$provinceId]['months'][$monthNumber]['department_ids'][$department_id]['service_number_customer'] += $service_number_customer;
                        $newArray[$provinceId]['months'][$monthNumber]['department_ids'][$department_id]['settlement_standard_value'] += $settlement_standard_value;
                        $newArray[$provinceId]['months'][$monthNumber]['department_ids'][$department_id]['order_quantity'] += $order_quantity;
                        $newArray[$provinceId]['months'][$monthNumber]['department_ids'][$department_id]['standard_sale'] += $standard_sale;
                        $newArray[$provinceId]['months'][$monthNumber]['department_ids'][$department_id]['service_quantity'] += $service_quantity;
                        $newArray[$provinceId]['months'][$monthNumber]['department_ids'][$department_id]['service_standard_sale'] += $service_standard_sale;
                        $newArray[$provinceId]['months'][$monthNumber]['department_ids'][$department_id]['total_quantity'] += $total_quantity;
                        $newArray[$provinceId]['months'][$monthNumber]['department_ids'][$department_id]['total_standard_value'] += $total_standard_value;
                        $newArray[$provinceId]['months'][$monthNumber]['department_ids'][$department_id]['total_number_customer'] += ($product_number_customer + $service_number_customer);

                        $newArray[$provinceId]['months'][$monthNumber]['department_ids'][$department_id]['manufacturer_number_customer'] += $manufacturer_number_customer;
                        $newArray[$provinceId]['months'][$monthNumber]['department_ids'][$department_id]['manufacturer_order_quantity'] += $manufacturer_order_quantity;
                        $newArray[$provinceId]['months'][$monthNumber]['department_ids'][$department_id]['manufacturer_standard_sale'] += $manufacturer_standard_sale;
                        $newArray[$provinceId]['months'][$monthNumber]['department_ids'][$department_id]['manufacturer_service_number_customer'] += $manufacturer_service_number_customer;
                        $newArray[$provinceId]['months'][$monthNumber]['department_ids'][$department_id]['manufacturer_service_quantity'] += $manufacturer_service_quantity;
                        $newArray[$provinceId]['months'][$monthNumber]['department_ids'][$department_id]['manufacturer_service_standard_sale'] += $manufacturer_service_standard_sale;
                        $newArray[$provinceId]['months'][$monthNumber]['department_ids'][$department_id]['diffrent_number_customer'] += $diffrent_number_customer;
                        $newArray[$provinceId]['months'][$monthNumber]['department_ids'][$department_id]['diffrent_order_quantity'] += $diffrent_order_quantity;
                        $newArray[$provinceId]['months'][$monthNumber]['department_ids'][$department_id]['diffrent_standard_sale'] += $diffrent_standard_sale;
                        $newArray[$provinceId]['months'][$monthNumber]['department_ids'][$department_id]['diffrent_service_number_customer'] += $diffrent_service_number_customer;
                        $newArray[$provinceId]['months'][$monthNumber]['department_ids'][$department_id]['diffrent_service_quantity'] += $diffrent_service_quantity;
                        $newArray[$provinceId]['months'][$monthNumber]['department_ids'][$department_id]['diffrent_service_standard_sale'] += $diffrent_service_standard_sale;

                        // $newArray[$provinceId]['months'][$monthNumber]['department_ids'][$department_id]['customer_names'] = array_unique(array_merge($newArray[$provinceId]['months'][$monthNumber]['department_ids'][$department_id]['customer_names'], $customerNames));
                        // $newArray[$provinceId]['months'][$monthNumber]['department_ids'][$department_id]['customer_names'] = array_values($newArray[$provinceId]['months'][$monthNumber]['department_ids'][$department_id]['customer_names']);
                    }
                });
            });
        });
        // if ($request->id) {
        //     $object = SalesDepartmentPlan::with(['employee_create'=> withInfo(true)])->where('id', $request->id)->first();
        //     $department_name = $object->employee_create->info->department->name;
        // } else {
        //     $info = auth()->user()->info;
        //     $department_name = $info->department->name;
        // }
        $summary = [];
        $product_number_customer = 0;
        $service_number_customer = 0;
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
            $product_number_customer += $ary['totals']['product_number_customer'];
            $service_number_customer += $ary['totals']['service_number_customer'];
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
            $manufacturer_number_customer += $ary['manufacturer']['manufacturer_number_customer'];
            $manufacturer_order_quantity += $ary['manufacturer']['manufacturer_order_quantity'];
            $manufacturer_standard_sale += $ary['manufacturer']['manufacturer_standard_sale'];
            $manufacturer_service_number_customer += $ary['manufacturer']['manufacturer_service_number_customer'];
            $manufacturer_service_quantity += $ary['manufacturer']['manufacturer_service_quantity'];
            $manufacturer_service_standard_sale += $ary['manufacturer']['manufacturer_service_standard_sale'];
            $manufacturer_target_product_quantity_value += $ary['manufacturer']['target_product_quantity_value'];
            $manufacturer_target_product_customer_number += $ary['manufacturer']['target_product_customer_number'];
            $manufacturer_target_service_quantity_value += $ary['manufacturer']['target_service_quantity_value'];
            $manufacturer_target_service_customer_number += $ary['manufacturer']['target_service_customer_number'];

            // Khách khác
            $diffrent_number_customer += $ary['diffrent']['diffrent_number_customer'];
            $diffrent_order_quantity += $ary['diffrent']['diffrent_order_quantity'];
            $diffrent_standard_sale += $ary['diffrent']['diffrent_standard_sale'];
            $diffrent_service_number_customer += $ary['diffrent']['diffrent_service_number_customer'];
            $diffrent_service_quantity += $ary['diffrent']['diffrent_service_quantity'];
            $diffrent_service_standard_sale += $ary['diffrent']['diffrent_service_standard_sale'];
            $diffrent_target_product_quantity_value += $ary['diffrent']['target_product_quantity_value'];
            $diffrent_target_product_customer_number += $ary['diffrent']['target_product_customer_number'];
            $diffrent_target_service_quantity_value += $ary['diffrent']['target_service_quantity_value'];
            $diffrent_target_service_customer_number += $ary['diffrent']['target_service_customer_number'];
        }
        $summary['settlement_standard_value'] = $settlement_standard_value;
        $summary['order_quantity'] = $order_quantity;
        $summary['standard_sale'] = $standard_sale;
        $summary['service_quantity'] = $service_quantity;
        $summary['service_quantity_value'] = $service_quantity_value;
        $summary['service_standard_sale'] = $service_standard_sale;
        $summary['total_number_customer'] = $product_number_customer + $service_number_customer;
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
                        'provinces' => []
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
                                'department_ids' => [],
                                'customer_names' => []
                            ];
                        }

                        $settlement_standard_value = (int)$province['settlement_standard_value'];
                            $order_quantity = (int)$province['order_quantity'];
                            $standard_sale = (int)$province['standard_sale'];
                            $service_quantity = (int)$province['service_quantity'];
                            $service_standard_sale = (int)$province['service_standard_sale'];
                            if ($order_quantity || $standard_sale) {
                                $product_number_customer = (int) count($province['customers']);
                            } else {
                                $product_number_customer = 0;
                            }

                            if ($service_quantity || $service_standard_sale) {
                                $service_number_customer = (int) count($province['customers']);
                            } else {
                                $service_number_customer = 0;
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
                        foreach ($province['customers'] as $cus) {
                            if (($cus['is_manufacturer'] ?? '') == 1) {
                                if ($cus['order_quantity'] || $cus['standard_sale']) {
                                    $manufacturer_number_customer += 1;
                                }
                                $manufacturer_order_quantity += $cus['order_quantity'];
                                $manufacturer_standard_sale += $cus['standard_sale'];
                                if ($cus['service_quantity'] || $cus['service_standard_sale']) {
                                    $manufacturer_service_number_customer += 1;
                                }
                                $manufacturer_service_quantity += $cus['service_quantity'];
                                $manufacturer_service_standard_sale += $cus['service_standard_sale'];
                            } else {
                                if ($cus['order_quantity'] || $cus['standard_sale']) {
                                    $diffrent_number_customer += 1;
                                }
                                $diffrent_order_quantity += $cus['order_quantity'];
                                $diffrent_standard_sale += $cus['standard_sale'];
                                if ($cus['service_quantity'] || $cus['service_standard_sale']) {
                                    $diffrent_service_number_customer += 1;
                                }
                                $diffrent_service_quantity += $cus['service_quantity'];
                                $diffrent_service_standard_sale += $cus['service_standard_sale'];
                            }
                        }

                        // $customerNames = [];

                        // // Kiểm tra xem có tồn tại customers không
                        // if (isset($province['customers'])) {
                        //     collect($province['customers'])->each(function ($customer) use (&$newArray, $provinceId, $monthNumber, &$customerNames) {
                        //         if ($customer['customer_id'] ?? '') {
                        //             // Kiểm tra xem customer_id đã tồn tại trong mảng mới chưa
                        //             if (!in_array($customer['customer_id'], $customerNames)) {
                        //                 $customerNames[] = $customer['customer_id'];
                        //             }
                        //         }
                        //     });
                        // }
                        $newArray[$monthNumber]['provinces'][$provinceId]['settlement_standard_value'] = $settlement_standard_value;
                        $newArray[$monthNumber]['provinces'][$provinceId]['product_number_customer'] = $product_number_customer;
                        $newArray[$monthNumber]['provinces'][$provinceId]['service_number_customer'] = $service_number_customer;
                        $newArray[$monthNumber]['provinces'][$provinceId]['settlement_standard_value'] = $settlement_standard_value;
                        $newArray[$monthNumber]['provinces'][$provinceId]['order_quantity'] = $order_quantity;
                        $newArray[$monthNumber]['provinces'][$provinceId]['standard_sale'] = $standard_sale;
                        $newArray[$monthNumber]['provinces'][$provinceId]['service_quantity'] = $service_quantity;
                        $newArray[$monthNumber]['provinces'][$provinceId]['service_standard_sale'] = $service_standard_sale;
                        $newArray[$monthNumber]['provinces'][$provinceId]['total_quantity'] = ($order_quantity + $service_quantity);
                        $newArray[$monthNumber]['provinces'][$provinceId]['total_standard_value'] = ($standard_sale + $service_standard_sale);
                        $newArray[$monthNumber]['provinces'][$provinceId]['total_number_customer'] = ($product_number_customer + $service_number_customer);

                        $newArray[$monthNumber]['provinces'][$provinceId]['manufacturer_number_customer'] = $manufacturer_number_customer;
                        $newArray[$monthNumber]['provinces'][$provinceId]['manufacturer_order_quantity'] = $manufacturer_order_quantity;
                        $newArray[$monthNumber]['provinces'][$provinceId]['manufacturer_standard_sale'] = $manufacturer_standard_sale;
                        $newArray[$monthNumber]['provinces'][$provinceId]['manufacturer_service_number_customer'] = $manufacturer_service_number_customer;
                        $newArray[$monthNumber]['provinces'][$provinceId]['manufacturer_service_quantity'] = $manufacturer_service_quantity;
                        $newArray[$monthNumber]['provinces'][$provinceId]['manufacturer_service_standard_sale'] = $manufacturer_service_standard_sale;

                        $newArray[$monthNumber]['provinces'][$provinceId]['diffrent_service_standard_sale'] = $diffrent_service_standard_sale;
                        $newArray[$monthNumber]['provinces'][$provinceId]['diffrent_number_customer'] = $diffrent_number_customer;
                        $newArray[$monthNumber]['provinces'][$provinceId]['diffrent_order_quantity'] = $diffrent_order_quantity;
                        $newArray[$monthNumber]['provinces'][$provinceId]['diffrent_standard_sale'] = $diffrent_standard_sale;
                        $newArray[$monthNumber]['provinces'][$provinceId]['diffrent_service_number_customer'] = $diffrent_service_number_customer;
                        $newArray[$monthNumber]['provinces'][$provinceId]['diffrent_service_quantity'] = $diffrent_service_quantity;
                        $newArray[$monthNumber]['provinces'][$provinceId]['diffrent_service_standard_sale'] = $diffrent_service_standard_sale;
                        // $newArray[$monthNumber]['customer_names'] = array_unique(array_merge($newArray[$monthNumber]['customer_names'], $customerNames));
                        // $newArray[$monthNumber]['customer_names'] = array_values($newArray[$monthNumber]['customer_names']);
                         // Lấy tháng
                         $newArray[$monthNumber]['settlement_standard_value'] += $settlement_standard_value;
                         $newArray[$monthNumber]['order_quantity'] += $order_quantity;
                         $newArray[$monthNumber]['standard_sale'] += $standard_sale;
                         $newArray[$monthNumber]['service_quantity'] += $service_quantity;
                         $newArray[$monthNumber]['service_standard_sale'] += $service_standard_sale;
                         $newArray[$monthNumber]['total_quantity'] += $order_quantity + $service_quantity;
                         $newArray[$monthNumber]['total_standard_value'] += $standard_sale + $service_standard_sale;
                         $newArray[$monthNumber]['product_number_customer'] += $product_number_customer;
                         $newArray[$monthNumber]['service_number_customer'] += $service_number_customer;
                         $newArray[$monthNumber]['total_number_customer'] += ($product_number_customer + $service_number_customer);
                         // Khách hãng
                         $newArray[$monthNumber]['manufacturer_number_customer'] += $manufacturer_number_customer;
                         $newArray[$monthNumber]['manufacturer_order_quantity'] += $manufacturer_order_quantity;
                         $newArray[$monthNumber]['manufacturer_standard_sale'] += $manufacturer_standard_sale;
                         $newArray[$monthNumber]['manufacturer_service_number_customer'] += $manufacturer_service_number_customer;
                         $newArray[$monthNumber]['manufacturer_service_quantity'] += $manufacturer_service_quantity;
                         $newArray[$monthNumber]['manufacturer_service_standard_sale'] += $manufacturer_service_standard_sale;
                         // Khách khác
                         $newArray[$monthNumber]['diffrent_number_customer'] += $diffrent_number_customer;
                         $newArray[$monthNumber]['diffrent_order_quantity'] += $diffrent_order_quantity;
                         $newArray[$monthNumber]['diffrent_standard_sale'] += $diffrent_standard_sale;
                         $newArray[$monthNumber]['diffrent_service_number_customer'] += $diffrent_service_number_customer;
                         $newArray[$monthNumber]['diffrent_service_quantity'] += $diffrent_service_quantity;
                         $newArray[$monthNumber]['diffrent_service_standard_sale'] += $diffrent_service_standard_sale;
                        $department_id = $sale['department_id'];

                        // Kiểm tra xem employee_id đã tồn tại trong mảng mới chưa
                        if (!isset($newArray[$monthNumber]['provinces'][$provinceId]['department_ids'][$department_id])) {
                            $departmentObj = Department::find($department_id);
                            $newArray[$monthNumber]['provinces'][$provinceId]['department_ids'][$department_id] = [
                                'fullname' =>  $departmentObj->name,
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
                                'customer_names' => []
                            ];
                        }

                        // Lấy tháng
                        $newArray[$monthNumber]['provinces'][$provinceId]['department_ids'][$department_id]['settlement_standard_value'] += $settlement_standard_value;
                        $newArray[$monthNumber]['provinces'][$provinceId]['department_ids'][$department_id]['order_quantity'] += $order_quantity;
                        $newArray[$monthNumber]['provinces'][$provinceId]['department_ids'][$department_id]['standard_sale'] += $standard_sale;
                        $newArray[$monthNumber]['provinces'][$provinceId]['department_ids'][$department_id]['service_quantity'] += $service_quantity;
                        $newArray[$monthNumber]['provinces'][$provinceId]['department_ids'][$department_id]['service_standard_sale'] += $service_standard_sale;
                        $newArray[$monthNumber]['provinces'][$provinceId]['department_ids'][$department_id]['total_quantity'] += $order_quantity + $service_quantity;
                        $newArray[$monthNumber]['provinces'][$provinceId]['department_ids'][$department_id]['total_standard_value'] += $standard_sale + $service_standard_sale;
                        $newArray[$monthNumber]['provinces'][$provinceId]['department_ids'][$department_id]['product_number_customer'] += $product_number_customer;
                        $newArray[$monthNumber]['provinces'][$provinceId]['department_ids'][$department_id]['service_number_customer'] += $service_number_customer;
                        $newArray[$monthNumber]['provinces'][$provinceId]['department_ids'][$department_id]['total_number_customer'] += ($product_number_customer + $service_number_customer);
                        // Khách hãng
                        $newArray[$monthNumber]['provinces'][$provinceId]['department_ids'][$department_id]['manufacturer_number_customer'] += $manufacturer_number_customer;
                        $newArray[$monthNumber]['provinces'][$provinceId]['department_ids'][$department_id]['manufacturer_order_quantity'] += $manufacturer_order_quantity;
                        $newArray[$monthNumber]['provinces'][$provinceId]['department_ids'][$department_id]['manufacturer_standard_sale'] += $manufacturer_standard_sale;
                        $newArray[$monthNumber]['provinces'][$provinceId]['department_ids'][$department_id]['manufacturer_service_number_customer'] += $manufacturer_service_number_customer;
                        $newArray[$monthNumber]['provinces'][$provinceId]['department_ids'][$department_id]['manufacturer_service_quantity'] += $manufacturer_service_quantity;
                        $newArray[$monthNumber]['provinces'][$provinceId]['department_ids'][$department_id]['manufacturer_service_standard_sale'] += $manufacturer_service_standard_sale;
                        // Khách khác
                        $newArray[$monthNumber]['provinces'][$provinceId]['department_ids'][$department_id]['diffrent_number_customer'] += $diffrent_number_customer;
                        $newArray[$monthNumber]['provinces'][$provinceId]['department_ids'][$department_id]['diffrent_order_quantity'] += $diffrent_order_quantity;
                        $newArray[$monthNumber]['provinces'][$provinceId]['department_ids'][$department_id]['diffrent_standard_sale'] += $diffrent_standard_sale;
                        $newArray[$monthNumber]['provinces'][$provinceId]['department_ids'][$department_id]['diffrent_service_number_customer'] += $diffrent_service_number_customer;
                        $newArray[$monthNumber]['provinces'][$provinceId]['department_ids'][$department_id]['diffrent_service_quantity'] += $diffrent_service_quantity;
                        $newArray[$monthNumber]['provinces'][$provinceId]['department_ids'][$department_id]['diffrent_service_standard_sale'] += $diffrent_service_standard_sale;
                        // $newArray[$monthNumber]['provinces'][$provinceId]['department_ids'][$department_id]['customer_names'] = array_unique(array_merge($newArray[$monthNumber]['provinces'][$provinceId]['department_ids'][$department_id]['customer_names'], $customerNames));
                        // $newArray[$monthNumber]['provinces'][$provinceId]['department_ids'][$department_id]['customer_names'] = array_values( $newArray[$monthNumber]['provinces'][$provinceId]['department_ids'][$department_id]['customer_names']);
                    }
                });
            });
        });
        // if ($request->id) {
        //     $object = SalesDepartmentPlan::with(['employee_create'=> withInfo(true)])->where('id', $request->id)->first();
        //     $department_name = $object->employee_create->info->department->name;
        // } else {
        //     $info = auth()->user()->info;
        //     $department_name = $info->department->name;
        // }
        $summary = [];
        $settlement_standard_value = 0;
        $order_quantity = 0;
        $standard_sale = 0;
        $service_quantity = 0;
        $service_standard_sale = 0;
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
            $product_number_customer += $ary['product_number_customer'];
            $service_number_customer += $ary['service_number_customer'];
            // khách hãng
            $manufacturer_number_customer += $ary['manufacturer_number_customer'];
            $manufacturer_order_quantity += $ary['manufacturer_order_quantity'];
            $manufacturer_standard_sale += $ary['manufacturer_standard_sale'];
            $manufacturer_service_number_customer += $ary['manufacturer_service_number_customer'];
            $manufacturer_service_quantity += $ary['manufacturer_service_quantity'];
            $manufacturer_service_standard_sale += $ary['manufacturer_service_standard_sale'];
            // Khách khác
            $diffrent_number_customer += $ary['diffrent_number_customer'];
            $diffrent_order_quantity += $ary['diffrent_order_quantity'];
            $diffrent_standard_sale += $ary['diffrent_standard_sale'];
            $diffrent_service_number_customer += $ary['diffrent_service_number_customer'];
            $diffrent_service_quantity += $ary['diffrent_service_quantity'];
            $diffrent_service_standard_sale += $ary['diffrent_service_standard_sale'];
        }
        $summary['settlement_standard_value'] = $settlement_standard_value;
        $summary['order_quantity'] = $order_quantity;
        $summary['standard_sale'] = $standard_sale;
        $summary['service_quantity'] = $service_quantity;
        $summary['service_standard_sale'] = $service_standard_sale;
        $summary['total_quantity'] = $order_quantity + $service_quantity;
        $summary['total_standard_value'] = $standard_sale + $service_standard_sale;
        $summary['total_number_customer'] = $product_number_customer + $service_number_customer;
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
}
