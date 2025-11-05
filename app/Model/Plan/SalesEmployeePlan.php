<?php

namespace App\Model\Plan;

use App\BaseModel;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\Province;
use App\Model\Target\Department\BusinessTargetForDepartment;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use stdClass;

class SalesEmployeePlan extends BaseModel
{
    protected $guarded = [];
    public static function boot()
    {
        parent::boot();

        self::created(function ($model) {
            if (auth()->user()) {
                $model->company_id = auth()->user()->info->company_id;
                $model->department_id = auth()->user()->info->department_id;
                $model->part_id = auth()->user()->info->part_id;
                $model->created_by = auth()->user()->id;
                $model->save();
            }
        });
    }

    public const DANG_TAO = 1;
    public const CHO_TP_DUYET = 2;
    public const TP_DA_DUYET = 3;
    public const CHO_DUYET = 4;
    public const DA_DUYET = 5;
    public const DA_HUY = 6;

    public const STATUSES = [
        [
            'id' => 1,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => 2,
            'name' => 'Chờ TP duyệt',
            'type' => 'danger'
        ],
        [
            'id' => 3,
            'name' => 'TP đã duyệt',
            'type' => 'success'
        ],
        [
            'id' => 4,
            'name' => 'Chờ BGĐ duyệt',
            'type' => 'danger'
        ],
        [
            'id' => 5,
            'name' => 'BGĐ đã duyệt',
            'type' => 'success'
        ],
        [
            'id' => 6,
            'name' => 'Hủy',
            'type' => 'danger'
        ],
    ];

    public function months()
    {
        return $this->hasMany('App\Model\Plan\SalesEmployeePlanMonth', 'sale_employee_plan_id', 'id');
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

    /**
     * @return BelongsTo
     */
    public function department_approve_created()
    {
        return $this->belongsTo('App\Employee', 'department_approver_id', 'id');
    }

    public function generateCode()
    {
        $this->code = auth()->user()->info->company->code . "_KHBHNV_STT-" . generateCode(5, $this->id);
        $this->save();
    }

    public function syncMonths($months, $year)
    {
        $month_ids = SalesEmployeePlanMonth::where('sale_employee_plan_id', $this->id)->pluck('id')->toArray();
        $province_ids = SalesEmployeePlanProvince::whereIn('sale_employee_plan_month_id', $month_ids)->pluck('id')->toArray();
        SalesEmployeePlanCustomer::whereIn('sale_employee_plan_province_id', $province_ids)->delete();
        SalesEmployeePlanProvince::whereIn('sale_employee_plan_month_id', $month_ids)->delete();
        SalesEmployeePlanMonth::where('sale_employee_plan_id', $this->id)->delete();
        foreach ($months as $m) {
            $date =  Carbon::create($year, $m['month'], 1)->format('Y-m-d');
            $object = new SalesEmployeePlanMonth();
            $object->month = $m['month'];
            $object->sale_employee_plan_id = $this->id;
            $object->year = $year;
            $object->date_plan = $date;
            $object->settlement_standard_value = $m['settlement_standard_value'] ?? '';
            $object->order_quantity = $m['order_quantity'];
            $object->standard_sale = $m['standard_sale'];
            $object->service_quantity = $m['service_quantity'];
            $object->service_standard_sale = $m['service_standard_sale'];
            $object->total_quantity = $m['total_quantity'];
            $object->total_standard_sale = $m['total_standard_value'];
            $object->save();
            foreach ($m['provinces'] as $p) {
                $provice = Province::find($p['province_id'] ?? '');
                $obj_provice = new SalesEmployeePlanProvince();
                $obj_provice->sale_employee_plan_id = $this->id;
                $obj_provice->sale_employee_plan_month_id = $object->id;
                $obj_provice->province_id = $p['province_id'] ?? '';
                $obj_provice->province_name = $provice->name ?? '';
                $obj_provice->order_quantity = $p['order_quantity'] ?? '';
                $obj_provice->standard_sale = $p['standard_sale'] ?? '';
                $obj_provice->settlement_standard_value = $p['settlement_standard_value'] ?? '';
                $obj_provice->service_quantity = $p['service_quantity'] ?? '';
                $obj_provice->service_standard_sale = $p['service_standard_sale'] ?? '';
                $obj_provice->total_quantity = $p['total_quantity'] ?? '';
                $obj_provice->total_standard_sale = $p['total_standard_value'] ?? '';
                $obj_provice->save();
                foreach ($p['customers'] as $detail) {
                    $d = new SalesEmployeePlanCustomer();
                    $d->sale_employee_plan_id = $this->id;
                    $d->sale_employee_plan_month_id = $object->id;
                    $d->sale_employee_plan_province_id = $obj_provice->id;
                    $d->settlement_standard_value = $detail['settlement_standard_value'] ?? 0;
                    $d->is_manufacturer = $detail['is_manufacturer'] ?? 0;
                    if ($detail['change_input'] === true) {
                        $d->customer_name = $detail['customer_fullname'] ?? '';
                    } else {
                        $d->customer_id = $detail['customer_id'] ?? '';
                        $d->customer_name = $detail['customer_name'] ?? '';
                        $d->customer_code = $detail['customer_code'] ?? '';
                    }
                    $d->order_quantity = $detail['order_quantity'];
                    $d->standard_sale = $detail['standard_sale'];
                    $d->service_quantity = $detail['service_quantity'] ?? 0;
                    $d->service_standard_sale = $detail['service_standard_sale'] ?? 0;
                    $d->customer_contact = $detail['customer_contact'] ?? '';
                    $d->total_quantity = $detail['total_quantity'];
                    $d->total_standard_sale = $detail['total_standard_value'];
                    $d->save();
                }
            }
        }
    }

    public static function getDataProvince($request)
    {
        // Tạo mảng mới để lưu kết quả
        $newArray = [];
        $months = collect($request->months);
        $provinces = Province::query()->select('id', 'name')->where('status', 1)->get()->toArray();
        $provinces_col = collect($provinces);
        // Lặp qua từng phần tử trong mảng $array['sales']
        $months->each(function ($month) use (&$newArray, $provinces_col) {
            if ($month['provinces'] ?? '') {
                // Lặp qua từng tháng của bán hàng
                collect($month['provinces'])->each(function ($province) use (&$newArray, $month, $provinces_col) {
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

                        $settlement_standard_value = (int)$province['settlement_standard_value'] ?? '';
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
                        // Khách hãng

                        $newArray[$provinceId]['manufacturer']['manufacturer_product_customer_names'] = array_unique(array_merge($newArray[$provinceId]['manufacturer']['manufacturer_product_customer_names'], $manufacturer_product_customer_names));
                        $newArray[$provinceId]['manufacturer']['manufacturer_product_customer_names'] = array_values($newArray[$provinceId]['manufacturer']['manufacturer_product_customer_names']);

                        $newArray[$provinceId]['manufacturer']['manufacturer_order_quantity'] += $manufacturer_order_quantity;
                        $newArray[$provinceId]['manufacturer']['manufacturer_standard_sale'] += $manufacturer_standard_sale;
                        // $newArray[$provinceId]['manufacturer']['manufacturer_service_number_customer'] += $manufacturer_service_number_customer;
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
                        $newArray[$provinceId]['totals']['total_quantity'] += ($order_quantity + $service_quantity);
                        $newArray[$provinceId]['totals']['total_standard_value'] += ($standard_sale + $service_standard_sale);
                    }
                });
            }
        });

        return $newArray;
    }

    public static function getDataForDepartment($department_id, $year)
    {
        $objects = self::with([
            'months' => function ($q) {
                $q->with([
                    'provinces' => function ($q1) {
                        $q1->with(['customers']);
                    },
                ])
                    ->orderBy('month', 'asc');
            },
            'employee_create' => withInfo(true),
        ])
            ->where('status', self::TP_DA_DUYET)
            ->where('department_id', $department_id)
            ->where('year', $year)
            ->select(['*', DB::raw('1 as flag')])
            ->get();
        foreach ($objects as $k => $o) {
            $o->fullname = $o->employee_create->fullname;
        }
        return $objects;
    }

    public static function getDataForEdit($id)
    {
        $object = self::where('id', $id)
            ->with([
                'months' => function ($q) {
                    $q->with([
                        'provinces' => function ($q1) {
                            $q1->with(['customers']);
                        },
                    ])
                        ->orderBy('month', 'asc');
                },
                'employee_create' => withInfo(true),
            ])
            ->first();
        return $object;
    }

    public static function searchByFilter($request)
    {
        $select = [
            'se.id', 'se.code', 'se.status', 'se.year', 'se.created_at', 'se.approved_by', 'se.approved_time', 'se.created_by', 'se.employee_id', 'se.fullname', 'se.department_approver_id', 'se.department_approved_time',
            DB::raw('(se.order_quantity + se.service_quantity) as total_quantity'),
            DB::raw('(se.order_quantity_value + se.service_quantity_value) as total_quantity_value'),
            DB::raw('(se.standard_sale + se.service_standard_sale) as total_standard_sale'),
        ];
        $result = self::from('sales_employee_plans as se')
            ->with([
                'employee_create' => withInfo(true),
                'approve_created' => withInfo(true),
                'department_approve_created' => withInfo()
            ]);

        if ($request->_type == 'for-approved') {
            $result->where(function ($sql) {
                if (auth()->user()->can('Trưởng phòng duyệt kế hoạch bán hàng nhân viên')) {
                    $departments = EmployeeManageDepartment::query()
                        ->where('employee_id', auth()->user()->id)
                        ->where('company_id', auth()->user()->info->company_id)->pluck('department_id')->toArray();
                    $sql->orWhere(function ($q) use ($departments) {
                        $q->whereIn('se.status', [self::CHO_TP_DUYET, self::TP_DA_DUYET])
                            ->whereIn('se.department_id', $departments);
                    });
                }
            });
        } else {
            if (auth()->user()->can('Xem danh sách kế hoạch bán hàng theo tổng công ty')) {
            } else if (auth()->user()->can('Xem danh sách kế hoạch bán hàng theo công ty')) {
                $result->where('se.company_id', auth()->user()->info->company_id);
            } else if (auth()->user()->can('Xem danh sách kế hoạch bán hàng theo phòng ban')) {
                $department_ids = EmployeeManageDepartment::query()
                    ->where([
                        'employee_id' => auth()->user()->id,
                        'company_id' => auth()->user()->info->company_id
                    ])
                    ->pluck('department_id')
                    ->toArray();
                $result->whereIn('se.department_id', $department_ids);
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
            $result = $result->where('se.code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->year)) {
            $result = $result->where('se.year', $request->year);
        }

        if (!empty($request->company)) {
            $result = $result->where('se.company_id', $request->company);
        }

        if (!empty($request->department)) {
            $result = $result->where('se.department_id', $request->department);
        }

        if (!empty($request->approved_by)) {
            $result = $result->where('se.approved_by', $request->approved_by);
        }

        if (!empty($request->employee_id)) {
            $result = $result->where('se.employee_id', $request->employee_id);
        }

        if (strlen($request->status) > 0) {
            $result = $result->where('se.status', $request->status);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('se.created_at', 'DESC');
        }

        return $result->select($select);
    }

    public function canEdit()
    {
        return $this->status == 1 && $this->created_by == auth()->user()->id;
    }

    public function canApprove()
    {
        $department_id = $this->employee_create->info->department_id;
        if ($this->status == 3 && Auth::user()->id == $this->approver_id) return true;
        if ($this->status == 3 && auth()->user()->hasRole('Super Admin')) return true;
        if (Auth::user()->can('Trưởng phòng duyệt kế hoạch bán hàng nhân viên') && auth()->user()->info->department_id == $department_id) return true;
        return false;
    }

    public function canCancelApprove()
    {
        return $this->status == 3 && $this->department_approver_id == auth()->user()->id && Auth::user()->can('Trưởng phòng duyệt kế hoạch bán hàng nhân viên');
    }


    public function canView()
    {
        if (Auth::user()->hasRole('Super Admin')) return true;
        if ($this->created_by == Auth::user()->id) return true;
        if (Auth::user()->id == $this->approver_id) return true;
        if (Auth::user()->id == $this->department_approver_id) return true;
        if ($this->canApprove()) return true;
        return false;
    }

    public function canDepartmentApprove()
    {
        $department_id = $this->employee_create->info->department_id;
        $employee_ids = EmployeeManageDepartment::query()
            ->where('department_id', $department_id)
            ->pluck('employee_id')
            ->toArray();
        if (in_array(auth()->user()->id, $employee_ids) && $this->status == 2) return true;
        if (Auth::user()->can('Trưởng phòng duyệt kế hoạch bán hàng nhân viên') && auth()->user()->info->department_id == $department_id && $this->status == 2) return true;
        if (auth()->user()->hasRole('Super Admin') && $this->status == 2) return true;
        return false;
    }

    public function getDetailMarketTabProvince($request)
    {
        $json = new stdClass();
        $json->success = true;
        $target_emp = [];
        if ($request->year && $request->employee_id) {
            // Get chỉ tiêu
            $target_emp = self::getDataTargetEmployee($request->year, $request->employee_id);
        }
        // Tạo mảng mới để lưu kết quả
        $newArray = [];
        $months = collect($request->months);
        $provinces = Province::query()->select('id', 'name')->where('status', 1)->get()->toArray();
        $provinces_col = collect($provinces);
        $target_emp_collect = collect($target_emp);
        // Lặp qua từng phần tử trong mảng $array['sales']
        $months->each(function ($month) use (&$newArray, $provinces_col, $target_emp_collect) {
            if ($month['provinces'] ?? '') {
                // Lặp qua từng tháng của bán hàng
                collect($month['provinces'])->each(function ($province) use (&$newArray, $month, $provinces_col, $target_emp_collect) {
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
                                    'target_total_customer_number' => 0,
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
                                    'target_total_customer_number' => 0,
                                    'target_service_quantity_value' => 0,
                                    'target_service_customer_number' => 0,
                                    'diffrent_product_customer_names' => [],
                                    'diffrent_service_customer_names' => [],
                                ],
                            ];
                        }

                        $monthNumber = (int)$month['month'];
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

                            $newArray[$provinceId]['manufacturer']['target_total_customer_number'] = $target_product_customer_number1;
                            $newArray[$provinceId]['manufacturer']['target_product_quantity_value'] = $target_product_quantity_value1;
                            $newArray[$provinceId]['manufacturer']['target_service_customer_number'] = $target_service_customer_number1;
                            $newArray[$provinceId]['manufacturer']['target_service_quantity_value'] = $target_service_quantity_value1;

                            $newArray[$provinceId]['diffrent']['target_total_customer_number'] = $target_product_customer_number2;
                            $newArray[$provinceId]['diffrent']['target_product_quantity_value'] = $target_product_quantity_value2;
                            $newArray[$provinceId]['diffrent']['target_service_customer_number'] = $target_service_customer_number2;
                            $newArray[$provinceId]['diffrent']['target_service_quantity_value'] = $target_service_quantity_value2;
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
                        // Khách hãng

                        $newArray[$provinceId]['manufacturer']['manufacturer_product_customer_names'] = array_unique(array_merge($newArray[$provinceId]['manufacturer']['manufacturer_product_customer_names'], $manufacturer_product_customer_names));
                        $newArray[$provinceId]['manufacturer']['manufacturer_product_customer_names'] = array_values($newArray[$provinceId]['manufacturer']['manufacturer_product_customer_names']);

                        $newArray[$provinceId]['manufacturer']['manufacturer_order_quantity'] += $manufacturer_order_quantity;
                        $newArray[$provinceId]['manufacturer']['manufacturer_standard_sale'] += $manufacturer_standard_sale;
                        // $newArray[$provinceId]['manufacturer']['manufacturer_service_number_customer'] += $manufacturer_service_number_customer;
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
                        $newArray[$provinceId]['totals']['total_quantity'] += ($order_quantity + $service_quantity);
                        $newArray[$provinceId]['totals']['total_standard_value'] += ($standard_sale + $service_standard_sale);

                        // Tháng
                        $newArray[$provinceId]['months'][$monthNumber]['manufacturer_product_customer_names'] = array_unique(array_merge($newArray[$provinceId]['months'][$monthNumber]['manufacturer_product_customer_names'], $manufacturer_product_customer_names));
                        $newArray[$provinceId]['months'][$monthNumber]['manufacturer_product_customer_names'] = array_values($newArray[$provinceId]['months'][$monthNumber]['manufacturer_product_customer_names']);


                        $newArray[$provinceId]['months'][$monthNumber]['manufacturer_order_quantity'] = $manufacturer_order_quantity;
                        $newArray[$provinceId]['months'][$monthNumber]['manufacturer_standard_sale'] = $manufacturer_standard_sale;

                        $newArray[$provinceId]['months'][$monthNumber]['manufacturer_service_customer_names'] = array_unique(array_merge($newArray[$provinceId]['months'][$monthNumber]['manufacturer_service_customer_names'], $manufacturer_service_customer_names));
                        $newArray[$provinceId]['months'][$monthNumber]['manufacturer_service_customer_names'] = array_values($newArray[$provinceId]['months'][$monthNumber]['manufacturer_service_customer_names']);


                        $newArray[$provinceId]['months'][$monthNumber]['manufacturer_service_quantity'] = $manufacturer_service_quantity;
                        $newArray[$provinceId]['months'][$monthNumber]['manufacturer_service_standard_sale'] = $manufacturer_service_standard_sale;

                        $newArray[$provinceId]['months'][$monthNumber]['diffrent_product_customer_names'] = array_unique(array_merge($newArray[$provinceId]['months'][$monthNumber]['diffrent_product_customer_names'], $diffrent_product_customer_names));
                        $newArray[$provinceId]['months'][$monthNumber]['diffrent_product_customer_names'] = array_values($newArray[$provinceId]['months'][$monthNumber]['diffrent_product_customer_names']);

                        $newArray[$provinceId]['months'][$monthNumber]['diffrent_order_quantity'] = $diffrent_order_quantity;
                        $newArray[$provinceId]['months'][$monthNumber]['diffrent_standard_sale'] = $diffrent_standard_sale;

                        $newArray[$provinceId]['months'][$monthNumber]['diffrent_service_customer_names'] = array_unique(array_merge( $newArray[$provinceId]['months'][$monthNumber]['diffrent_service_customer_names'], $diffrent_service_customer_names));
                        $newArray[$provinceId]['months'][$monthNumber]['diffrent_service_customer_names'] = array_values( $newArray[$provinceId]['months'][$monthNumber]['diffrent_service_customer_names']);

                        $newArray[$provinceId]['months'][$monthNumber]['diffrent_service_quantity'] = $diffrent_service_quantity;
                        $newArray[$provinceId]['months'][$monthNumber]['diffrent_service_standard_sale'] = $diffrent_service_standard_sale;

                        // Tông cộng khách hàng
                        $newArray[$provinceId]['months'][$monthNumber]['product_customer_names'] = array_unique(array_merge($newArray[$provinceId]['months'][$monthNumber]['product_customer_names'], $product_customer_names));
                        $newArray[$provinceId]['months'][$monthNumber]['product_customer_names'] = array_values($newArray[$provinceId]['months'][$monthNumber]['product_customer_names']);

                        $newArray[$provinceId]['months'][$monthNumber]['service_customer_names'] =  array_unique(array_merge($newArray[$provinceId]['months'][$monthNumber]['service_customer_names'], $service_customer_names));
                        $newArray[$provinceId]['months'][$monthNumber]['service_customer_names'] = array_values($newArray[$provinceId]['months'][$monthNumber]['service_customer_names']);

                        $newArray[$provinceId]['months'][$monthNumber]['total_customer_names'] =  array_unique(array_merge($newArray[$provinceId]['months'][$monthNumber]['total_customer_names'], $total_customer_names));
                        $newArray[$provinceId]['months'][$monthNumber]['total_customer_names'] = array_values($newArray[$provinceId]['months'][$monthNumber]['total_customer_names']);

                        $newArray[$provinceId]['months'][$monthNumber]['settlement_standard_value'] = $settlement_standard_value;
                        $newArray[$provinceId]['months'][$monthNumber]['order_quantity'] = $order_quantity;
                        $newArray[$provinceId]['months'][$monthNumber]['standard_sale'] = $standard_sale;
                        $newArray[$provinceId]['months'][$monthNumber]['service_quantity'] = $service_quantity;
                        $newArray[$provinceId]['months'][$monthNumber]['service_standard_sale'] = $service_standard_sale;
                        $newArray[$provinceId]['months'][$monthNumber]['total_quantity'] = $order_quantity + $service_quantity;
                        $newArray[$provinceId]['months'][$monthNumber]['total_standard_value'] = $standard_sale + $service_standard_sale;
                    }
                });
            }
        });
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
        foreach ($newArray as $key => $ary) {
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
            $manufacturer_target_product_customer_number += $ary['manufacturer']['target_total_customer_number'];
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
            $diffrent_target_product_customer_number += $ary['diffrent']['target_total_customer_number'];
            $diffrent_target_service_quantity_value += $ary['diffrent']['target_service_quantity_value'];
            $diffrent_target_service_customer_number += $ary['diffrent']['target_service_customer_number'];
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
        $months = collect($request->months);
        $provinces = Province::query()->select('id', 'name')->where('status', 1)->get()->toArray();
        $provinces_col = collect($provinces);
        // Lặp qua từng phần tử trong mảng $array['sales']
        $months->each(function ($month) use (&$newArray, $provinces_col) {
            $monthNumber = (int)$month['month'];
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
                    'total_customer_names' => [],
                    'product_customer_names' => [],
                    'service_customer_names' => [],
                    'manufacturer_product_customer_names' => [],
                    'manufacturer_service_customer_names' => [],
                    'diffrent_product_customer_names' => [],
                    'diffrent_service_customer_names' => [],
                    'provinces' => [],
                ];
            }
            if ($month['provinces'] ?? '') {
                // Lặp qua từng tháng của bán hàng
                collect($month['provinces'])->each(function ($province) use (&$newArray, $monthNumber, $provinces_col) {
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

                        // Khách hàng hãng
                        $newArray[$monthNumber]['provinces'][$provinceId]['manufacturer_product_customer_names'] = array_unique(array_merge($newArray[$monthNumber]['provinces'][$provinceId]['manufacturer_product_customer_names'], $manufacturer_product_customer_names));
                        $newArray[$monthNumber]['provinces'][$provinceId]['manufacturer_product_customer_names'] = array_values($newArray[$monthNumber]['provinces'][$provinceId]['manufacturer_product_customer_names']);


                        $newArray[$monthNumber]['provinces'][$provinceId]['manufacturer_order_quantity'] = $manufacturer_order_quantity;
                        $newArray[$monthNumber]['provinces'][$provinceId]['manufacturer_standard_sale'] = $manufacturer_standard_sale;

                        $newArray[$monthNumber]['provinces'][$provinceId]['manufacturer_service_customer_names'] = array_unique(array_merge($newArray[$monthNumber]['provinces'][$provinceId]['manufacturer_service_customer_names'], $manufacturer_service_customer_names));
                        $newArray[$monthNumber]['provinces'][$provinceId]['manufacturer_service_customer_names'] = array_values($newArray[$monthNumber]['provinces'][$provinceId]['manufacturer_service_customer_names']);

                        $newArray[$monthNumber]['provinces'][$provinceId]['manufacturer_service_quantity'] = $manufacturer_service_quantity;
                        $newArray[$monthNumber]['provinces'][$provinceId]['manufacturer_service_standard_sale'] = $manufacturer_service_standard_sale;

                        // Khách hàng khác
                        $newArray[$monthNumber]['provinces'][$provinceId]['diffrent_service_standard_sale'] = $diffrent_service_standard_sale;

                        $newArray[$monthNumber]['provinces'][$provinceId]['diffrent_product_customer_names'] = array_unique(array_merge($newArray[$monthNumber]['provinces'][$provinceId]['diffrent_product_customer_names'], $diffrent_product_customer_names));
                        $newArray[$monthNumber]['provinces'][$provinceId]['diffrent_product_customer_names'] = array_values($newArray[$monthNumber]['provinces'][$provinceId]['diffrent_product_customer_names']);


                        $newArray[$monthNumber]['provinces'][$provinceId]['diffrent_order_quantity'] = $diffrent_order_quantity;
                        $newArray[$monthNumber]['provinces'][$provinceId]['diffrent_standard_sale'] = $diffrent_standard_sale;


                        $newArray[$monthNumber]['provinces'][$provinceId]['diffrent_service_customer_names'] = array_unique(array_merge($newArray[$monthNumber]['provinces'][$provinceId]['diffrent_service_customer_names'], $diffrent_service_customer_names));
                        $newArray[$monthNumber]['provinces'][$provinceId]['diffrent_service_customer_names'] = array_values($newArray[$monthNumber]['provinces'][$provinceId]['diffrent_service_customer_names']);


                        $newArray[$monthNumber]['provinces'][$provinceId]['diffrent_service_quantity'] = $diffrent_service_quantity;
                        $newArray[$monthNumber]['provinces'][$provinceId]['diffrent_service_standard_sale'] = $diffrent_service_standard_sale;

                         // hàng hóa
                        $product_customer_names = array_unique(array_merge($manufacturer_product_customer_names, $diffrent_product_customer_names));
                        $product_customer_names = array_values($product_customer_names);
                        // dịch vụ
                        $service_customer_names = array_unique(array_merge($manufacturer_service_customer_names, $diffrent_service_customer_names));
                        $service_customer_names = array_values($service_customer_names);
                        // Tổng công
                        $total_customer_names = array_unique(array_merge($product_customer_names, $service_customer_names));
                        $total_customer_names = array_values($total_customer_names);

                        // Tính tổng
                        $newArray[$monthNumber]['provinces'][$provinceId]['settlement_standard_value'] = $settlement_standard_value;

                        $newArray[$monthNumber]['provinces'][$provinceId]['product_customer_names'] = array_unique(array_merge($newArray[$monthNumber]['provinces'][$provinceId]['product_customer_names'], $product_customer_names));
                        $newArray[$monthNumber]['provinces'][$provinceId]['product_customer_names'] = array_values($newArray[$monthNumber]['provinces'][$provinceId]['product_customer_names']);

                        $newArray[$monthNumber]['provinces'][$provinceId]['service_customer_names'] =  array_unique(array_merge($newArray[$monthNumber]['provinces'][$provinceId]['service_customer_names'], $service_customer_names));
                        $newArray[$monthNumber]['provinces'][$provinceId]['service_customer_names'] = array_values($newArray[$monthNumber]['provinces'][$provinceId]['service_customer_names']);


                        $newArray[$monthNumber]['provinces'][$provinceId]['total_customer_names'] =  array_unique(array_merge($newArray[$monthNumber]['provinces'][$provinceId]['total_customer_names'], $total_customer_names));
                        $newArray[$monthNumber]['provinces'][$provinceId]['total_customer_names'] = array_values($newArray[$monthNumber]['provinces'][$provinceId]['total_customer_names']);
                        $newArray[$monthNumber]['provinces'][$provinceId]['settlement_standard_value'] = $settlement_standard_value;
                        $newArray[$monthNumber]['provinces'][$provinceId]['order_quantity'] = $order_quantity;
                        $newArray[$monthNumber]['provinces'][$provinceId]['standard_sale'] = $standard_sale;
                        $newArray[$monthNumber]['provinces'][$provinceId]['service_quantity'] = $service_quantity;
                        $newArray[$monthNumber]['provinces'][$provinceId]['service_standard_sale'] = $service_standard_sale;
                        $newArray[$monthNumber]['provinces'][$provinceId]['total_quantity'] = ($order_quantity + $service_quantity);
                        $newArray[$monthNumber]['provinces'][$provinceId]['total_standard_value'] = ($standard_sale + $service_standard_sale);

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
                        // Tông cộng khách hàng
                        $newArray[$monthNumber]['product_customer_names'] = array_unique(array_merge($newArray[$monthNumber]['product_customer_names'], $product_customer_names));
                        $newArray[$monthNumber]['product_customer_names'] = array_values($newArray[$monthNumber]['product_customer_names']);

                        $newArray[$monthNumber]['service_customer_names'] =  array_unique(array_merge($newArray[$monthNumber]['service_customer_names'], $service_customer_names));
                        $newArray[$monthNumber]['service_customer_names'] = array_values($newArray[$monthNumber]['service_customer_names']);

                        $newArray[$monthNumber]['total_customer_names'] =  array_unique(array_merge($newArray[$monthNumber]['total_customer_names'], $total_customer_names));
                        $newArray[$monthNumber]['total_customer_names'] = array_values($newArray[$monthNumber]['total_customer_names']);
                    }
                });
            }
        });

        $summary = [];
        $settlement_standard_value = 0;
        $order_quantity = 0;
        $standard_sale = 0;
        $service_quantity = 0;
        $service_standard_sale = 0;
        $product_number_customer = 0;
        $service_number_customer = 0;
        $total_number_customer = 0;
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
        foreach ($newArray as $key => $ary) {
            if (empty($ary['provinces'])) {
                unset($newArray[$key]);
            } else {
                $settlement_standard_value += $ary['settlement_standard_value'];
                $order_quantity += $ary['order_quantity'];
                $service_quantity += $ary['service_quantity'];
                $service_standard_sale += $ary['service_standard_sale'];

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
        }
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

    public static function getListTableAttribute($objects)
    {
        $data = '';
        foreach ($objects as $index => $object) {
            $data = $data . '<tr>';
            $data = $data . '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center;">' . ($index + 1) . '</td>';
            $data = $data . '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">' . ($object->code) . '</td>';
            $data = $data . '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">' . ($object->year) . '</td>';
            $data = $data . '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">' . ($object->employee_create->fullname) . '</td>';
            $data = $data . '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">' . formatCurrency($object->total_quantity) . '</td>';
            $data = $data . '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">' . formatCurrency($object->total_quantity_value) . '</td>';
            $data = $data . '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">' . formatCurrency($object->total_standard_sale) . '</td>';
            $data = $data . '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">' . (Carbon::parse($object->created_at)->format('d/m/Y')) . '</td>';
            $data = $data . '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">' . ($object->approved_by ? $object->approve_created->fullname : '') . '</td>';
            $data = $data . '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">' . ($object->approved_time ? Carbon::parse($object->approved_time)->format('d/m/Y') : '') . '</td>';
            $data = $data . '</tr>';
        }

        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 70px"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 180px"><b>Số phiếu</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 70px"><b>Năm</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 180px"><b>Nhân viên</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px"><b>SL hợp đồng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>DS theo HĐ</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>DS tiêu chuẩn</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px"><b>Ngày lập</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 180px"><b>Người duyệt</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px"><b>Ngày duyệt</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '
            </tbody>
        </table>';
        return $result;
    }

    public static function getPrintDataAttribute($object, $type)
    {
        $result = [];
        if ($type == 'detail') {
            $result['SO_PHIEU'] = $object->code;
            $result['NAM'] = $object->year;
            $result['NHAN_VIEN'] = $object->employee_create->fullname;
            $result['PHONG_BAN'] = $object->employee_create->info->department->name;
            $result['NGAY_LAP'] = Carbon::parse($object->created_at)->format('d/m/Y');
        } else if ($type == 'province' || $type == 'month') {
            $result['SO_PHIEU'] = $object->result->code;
            $result['NAM'] = $object->result->year;
            $result['NHAN_VIEN'] = $object->result->employee_create->fullname;
            $result['PHONG_BAN'] = $object->result->employee_create->info->department->name;
            $result['NGAY_LAP'] = Carbon::parse($object->result->created_at)->format('d/m/Y');
        }
        $result['CHI_TIET'] = (new SalesEmployeePlan())->getProductTableAttribute($object, $type);

        return $result;
    }

    public function getProductTableAttribute($object, $type)
    {
        $data = '';
        if ($type == 'detail') {
            $number_customer = $object->months->reduce(function ($acc, $cur) {
                return $cur->provinces->reduce(function ($acc1, $cur1) {
                    return $cur1->customers->reduce(function ($acc2, $cur2) {
                        return $acc2 + 1;
                    }, $acc1);
                }, $acc);
            }, 0);
            $number_new_customer = $object->months->reduce(function ($acc, $cur) {
                return $cur->provinces->reduce(function ($acc1, $cur1) {
                    return $cur1->customers->reduce(function ($acc2, $cur2) {
                        if ($cur2['customer_id'] == null) {
                            return $acc2 + 1;
                        }
                        return $acc2;
                    }, $acc1);
                }, $acc);
            }, 0);
            $number_common_customer = $object->months->reduce(function ($acc, $cur) {
                return $cur->provinces->reduce(function ($acc1, $cur1) {
                    return $cur1->customers->reduce(function ($acc2, $cur2) {
                        if (isset($cur2['customer_id']) && $cur2['customer_contact'] == null) {
                            return $acc2 + 1;
                        }
                        return $acc2;
                    }, $acc1);
                }, $acc);
            }, 0);
            $number_province = $object->months->reduce(function ($acc, $cur) {
                return $cur->provinces->reduce(function ($acc1, $cur1) {
                    if (isset($cur1['province_id'])) {
                        return $acc1 + 1;
                    }
                    return $acc1;
                }, $acc);
            }, 0);

            foreach ($object->months as $index => $month) {
                $rowspan = $month->provinces->reduce(function ($acc, $cur) {
                    return $acc + count($cur->customers);
                }, 0);
                $province_shift = $month->provinces->shift();
                $rowspan_province = count($province_shift->customers);
                $customer_shift = $province_shift->customers->shift();
                $customer_type = '';
                if (isset($customer_shift['customer_id']) && $customer_shift['customer_contact'] == null) {
                    $customer_type = 'Khách hàng chung';
                } else if ($customer_shift['customer_contact'] != null) {
                    $customer_type = 'Đang theo dõi';
                } else {
                    $customer_type = 'Mới khai thác';
                }

                $data = $data . '<tr>';
                $data = $data . '<td class="v-align-middle text-center; border: 1px solid black;" rowspan="' . $rowspan . '">' . ($index + 1) . '</td>';
                $data = $data . '<td class="v-align-middle" style="border: 1px solid black; white-space: nowrap;" rowspan="' . $rowspan . '"> Tháng ' . $month['month'] . '<br><span style="color: #3498db; white-space: nowrap;">(' . $rowspan . ' khách)</span></td>';
                $data = $data . '<td class="v-align-middle" style="border: 1px solid black;" rowspan="' . $rowspan_province . '">' . $province_shift['province_name'] . '<br><span style="color: #3498db; white-space: nowrap;">(' . $rowspan_province . ' khách)</span></td>';
                $data = $data . '<td class="v-align-middle" style="border: 1px solid black;" >' . $customer_shift['customer_code'] . '-' . $customer_shift['customer_name'] . '</td>';
                $data = $data . '<td class="v-align-middle" style="border: 1px solid black;" >' . $customer_shift['customer_contact'] . '</td>';
                $data = $data . '<td class="v-align-middle" style="border: 1px solid black;" >' . $customer_type . '</td>';
                $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . formatCurrency($customer_shift['settlement_standard_value']) . '</td>';
                $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . formatCurrency($customer_shift['order_quantity']) . '</td>';
                $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . formatCurrency($customer_shift['order_quantity_value']) . '</td>';
                $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . formatCurrency($customer_shift['standard_sale']) . '</td>';
                $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . formatCurrency($customer_shift['service_quantity']) . '</td>';
                $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . formatCurrency($customer_shift['service_quantity_value']) . '</td>';
                $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . formatCurrency($customer_shift['service_standard_sale']) . '</td>';
                $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;" rowspan="' . $rowspan . '">' . formatCurrency($month['total_quantity']) . '</td>';
                $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;" rowspan="' . $rowspan . '">' . formatCurrency($month['total_quantity_value']) . '</td>';
                $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;" rowspan="' . $rowspan . '">' . formatCurrency($month['total_standard_sale']) . '</td>';
                $data = $data . '</tr>';

                foreach ($province_shift->customers as $customer) {
                    if (isset($customer['customer_id']) && $customer['customer_contact'] == null) {
                        $customer_type = 'Khách hàng chung';
                    } else if ($customer['customer_contact'] != null) {
                        $customer_type = 'Đang theo dõi';
                    } else {
                        $customer_type = 'Mới khai thác';
                    }
                    $data = $data . '<tr>';
                    $data = $data . '<td class="v-align-middle" style="border: 1px solid black;" >' . $customer['customer_code'] . '-' . $customer['customer_name'] . '</td>';
                    $data = $data . '<td class="v-align-middle" style="border: 1px solid black;" >' . $customer['customer_contact'] . '</td>';
                    $data = $data . '<td class="v-align-middle" style="border: 1px solid black;" >' . $customer_type . '</td>';
                    $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . formatCurrency($customer['settlement_standard_value']) . '</td>';
                    $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . formatCurrency($customer['order_quantity']) . '</td>';
                    $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . formatCurrency($customer['order_quantity_value']) . '</td>';
                    $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . formatCurrency($customer['standard_sale']) . '</td>';
                    $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . formatCurrency($customer['service_quantity']) . '</td>';
                    $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . formatCurrency($customer['service_quantity_value']) . '</td>';
                    $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . formatCurrency($customer['service_standard_sale']) . '</td>';
                    $data = $data . '</tr>';
                }

                foreach ($month->provinces as $province) {
                    $rowspan_province = count($province->customers);
                    $customer_shift = $province->customers->shift();
                    if (isset($customer_shift['customer_id']) && $customer_shift['customer_contact'] == null) {
                        $customer_type = 'Khách hàng chung';
                    } else if ($customer_shift['customer_contact'] != null) {
                        $customer_type = 'Đang theo dõi';
                    } else {
                        $customer_type = 'Mới khai thác';
                    }
                    $data = $data . '<tr>';
                    $data = $data . '<td class="v-align-middle" style="border: 1px solid black;" rowspan="' . $rowspan_province . '">' . $province['province_name'] . '<br><span style="color: #3498db">(' . $rowspan_province . ' khách)</span></td>';
                    $data = $data . '<td class="v-align-middle" style="border: 1px solid black;" >' . $customer_shift['customer_code'] . '-' . $customer_shift['customer_name'] . '</td>';
                    $data = $data . '<td class="v-align-middle" style="border: 1px solid black;" >' . $customer_shift['customer_contact'] . '</td>';
                    $data = $data . '<td class="v-align-middle" style="border: 1px solid black;" >' . $customer_type . '</td>';
                    $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . formatCurrency($customer_shift['settlement_standard_value']) . '</td>';
                    $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . formatCurrency($customer_shift['order_quantity']) . '</td>';
                    $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . formatCurrency($customer_shift['order_quantity_value']) . '</td>';
                    $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . formatCurrency($customer_shift['standard_sale']) . '</td>';
                    $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . formatCurrency($customer_shift['service_quantity']) . '</td>';
                    $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . formatCurrency($customer_shift['service_quantity_value']) . '</td>';
                    $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . formatCurrency($customer_shift['service_standard_sale']) . '</td>';
                    $data = $data . '</tr>';

                    foreach ($province->customers as $customer) {
                        if (isset($customer['customer_id']) && $customer['customer_contact'] == null) {
                            $customer_type = 'Khách hàng chung';
                        } else if ($customer['customer_contact'] != null) {
                            $customer_type = 'Đang theo dõi';
                        } else {
                            $customer_type = 'Mới khai thác';
                        }
                        $data = $data . '<tr>';
                        $data = $data . '<td class="v-align-middle" style="border: 1px solid black;" >' . $customer['customer_code'] . '-' . $customer['customer_name'] . '</td>';
                        $data = $data . '<td class="v-align-middle" style="border: 1px solid black;" >' . $customer['customer_contact'] . '</td>';
                        $data = $data . '<td class="v-align-middle" style="border: 1px solid black;" >' . $customer_type . '</td>';
                        $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . formatCurrency($customer['settlement_standard_value']) . '</td>';
                        $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . formatCurrency($customer['order_quantity']) . '</td>';
                        $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . formatCurrency($customer['order_quantity_value']) . '</td>';
                        $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . formatCurrency($customer['standard_sale']) . '</td>';
                        $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . formatCurrency($customer['service_quantity']) . '</td>';
                        $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . formatCurrency($customer['service_quantity_value']) . '</td>';
                        $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . formatCurrency($customer['service_standard_sale']) . '</td>';
                        $data = $data . '</tr>';
                    }
                }
            }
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
                        <td style="text-align: center; border: 1px solid black;" colspan="6"><b>' . $object['fullname'] . ' - ' . formatCurrency($number_customer) . ' khách - ' . formatCurrency($number_new_customer) . ' khách mới khai thác - ' . formatCurrency($number_province) . ' thị trường - ' . formatCurrency($number_common_customer) . ' khách hàng chung</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>' . formatCurrency($object['settlement_standard_value']) . '</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>' . formatCurrency($object['order_quantity']) . '</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>' . formatCurrency($object['order_quantity_value']) . '</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>' . formatCurrency($object['standard_sale']) . '</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>' . formatCurrency($object['service_quantity']) . '</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>' . formatCurrency($object['service_quantity_value']) . '</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>' . formatCurrency($object['service_standard_sale']) . '</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>' . formatCurrency($object['total_quantity']) . '</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>' . formatCurrency($object['total_quantity_value']) . '</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>' . formatCurrency($object['total_standard_sale']) . '</b></td>
                    </tr>
                </thead>
                <tbody>'
                . $data .
                '
                </tbody>
            </table>';
        } else if ($type == ('province' || 'month')) {
            $title_number_customer = '';
            $value_number_customer = '';
            if ($type == 'province') {
                ksort($object->data);
                $provinces = array_values($object->data);
                foreach ($provinces as $indexProvince => $province) {
                    $data = $data . '<tr>';
                    $data = $data . '<td class="v-align-middle text-center; border: 1px solid black;"><b>' . ($indexProvince + 1) . '</b></td>';
                    $data = $data . '<td class="v-align-middle" style="border: 1px solid black;"><b>' . $province['province_name'] . '</b></td>';
                    $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>' . (isset($province['totals']['number_customer']) && $province['totals']['number_customer'] != 0 ? formatCurrency($province['totals']['number_customer']) : '-'). '</b></td>';
                    $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>' . (isset($province['totals']['settlement_standard_value']) && $province['totals']['settlement_standard_value'] != 0 ? formatCurrency($province['totals']['settlement_standard_value']) : '-'). '</b></td>';
                    $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>' . (isset($province['totals']['order_quantity']) && $province['totals']['order_quantity'] != 0 ? formatCurrency($province['totals']['order_quantity']) : '-'). '</b></td>';
                    $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>' . (isset($province['totals']['order_quantity_value']) && $province['totals']['order_quantity_value'] != 0 ? formatCurrency($province['totals']['order_quantity_value']) : '-'). '</b></td>';
                    $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>' . (isset($province['totals']['standard_sale']) && $province['totals']['standard_sale'] != 0 ? formatCurrency($province['totals']['standard_sale']) : '-'). '</b></td>';
                    $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>' . (isset($province['totals']['service_quantity']) && $province['totals']['service_quantity'] != 0 ? formatCurrency($province['totals']['service_quantity']) : '-'). '</b></td>';
                    $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>' . (isset($province['totals']['service_quantity_value']) && $province['totals']['service_quantity_value'] != 0 ? formatCurrency($province['totals']['service_quantity_value']) : '-'). '</b></td>';
                    $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>' . (isset($province['totals']['service_standard_sale']) && $province['totals']['service_standard_sale'] != 0 ? formatCurrency($province['totals']['service_standard_sale']) : '-'). '</b></td>';
                    $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>' . (isset($province['totals']['total_quantity']) && $province['totals']['total_quantity'] != 0 ? formatCurrency($province['totals']['total_quantity']) : '-'). '</b></td>';
                    $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>' . (isset($province['totals']['total_quantity_value']) && $province['totals']['total_quantity_value'] != 0 ? formatCurrency($province['totals']['total_quantity_value']) : '-'). '</b></td>';
                    $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>' . (isset($province['totals']['total_standard_value']) && $province['totals']['total_standard_value'] != 0 ? formatCurrency($province['totals']['total_standard_value']) : '-'). '</b></td>';
                    $data = $data . '</tr>';
                    ksort($province['months']);
                    $months = array_values($province['months']);
                    foreach ($months as $indexMonth => $month) {
                        $data = $data . '<tr>';
                        $data = $data . '<td class="v-align-middle text-center; border: 1px solid black;">' . ($indexProvince + 1) . '.' . ($indexMonth + 1) . '</td>';
                        $data = $data . '<td class="v-align-middle" style="border: 1px solid black;"> Tháng ' . $month['month'] . '</td>';
                        $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . (isset($month['number_customer']) && $month['number_customer'] != 0 ? formatCurrency($month['number_customer']) : '-'). '</td>';
                        $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . (isset($month['settlement_standard_value']) && $month['settlement_standard_value'] != 0 ? formatCurrency($month['settlement_standard_value']) : '-'). '</td>';
                        $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . (isset($month['order_quantity']) && $month['order_quantity'] != 0 ? formatCurrency($month['order_quantity']) : '-'). '</td>';
                        $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . (isset($month['order_quantity_value']) && $month['order_quantity_value'] != 0 ? formatCurrency($month['order_quantity_value']) : '-'). '</td>';
                        $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . (isset($month['standard_sale']) && $month['standard_sale'] != 0 ? formatCurrency($month['standard_sale']) : '-'). '</td>';
                        $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . (isset($month['service_quantity']) && $month['service_quantity'] != 0 ? formatCurrency($month['service_quantity']) : '-'). '</td>';
                        $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . (isset($month['service_quantity_value']) && $month['service_quantity_value'] != 0 ? formatCurrency($month['service_quantity_value']) : '-'). '</td>';
                        $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . (isset($month['service_standard_sale']) && $month['service_standard_sale'] != 0 ? formatCurrency($month['service_standard_sale']) : '-'). '</td>';
                        $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . (isset($month['total_quantity']) && $month['total_quantity'] != 0 ? formatCurrency($month['total_quantity']) : '-'). '</td>';
                        $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . (isset($month['total_quantity_value']) && $month['total_quantity_value'] != 0 ? formatCurrency($month['total_quantity_value']) : '-'). '</td>';
                        $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . (isset($month['total_standard_value']) && $month['total_standard_value'] != 0 ? formatCurrency($month['total_standard_value']) : '-'). '</td>';
                        $data = $data . '</tr>';
                    }
                }

                $title_number_customer .= '<td style="text-align: center; border: 1px solid black" rowspan="2"><b>SL khách</b></td>';
                $value_number_customer .= '<td style="text-align: right; border: 1px solid black;" ><b>' . (isset($object->summary['number_customer']) && $object->summary['number_customer'] != 0 ? formatCurrency($object->summary['number_customer']) : '-') . '</b></td>';
            } else {
                ksort($object->data);
                $months = array_values($object->data);
                foreach ($months as $indexMonth => $month) {
                    $data = $data . '<tr>';
                    $data = $data . '<td class="v-align-middle text-center; border: 1px solid black;"><b>' . ($indexMonth + 1) . '</b></td>';
                    $data = $data . '<td class="v-align-middle" style="border: 1px solid black;"><b> Tháng ' . $month['month'] . '</b></td>';
                    $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>' . ( isset($month['settlement_standard_value']) && $month['settlement_standard_value'] != 0 ? formatCurrency($month['settlement_standard_value']) : '-'). '</b></td>';
                    $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>' . ( isset($month['order_quantity']) && $month['order_quantity'] != 0 ? formatCurrency($month['order_quantity']) : '-'). '</b></td>';
                    $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>' . ( isset($month['order_quantity_value']) && $month['order_quantity_value'] != 0 ? formatCurrency($month['order_quantity_value']) : '-'). '</b></td>';
                    $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>' . ( isset($month['standard_sale']) && $month['standard_sale'] != 0 ? formatCurrency($month['standard_sale']) : '-'). '</b></td>';
                    $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>' . ( isset($month['service_quantity']) && $month['service_quantity'] != 0 ? formatCurrency($month['service_quantity']) : '-'). '</b></td>';
                    $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>' . ( isset($month['service_quantity_value']) && $month['service_quantity_value'] != 0 ? formatCurrency($month['service_quantity_value']) : '-'). '</b></td>';
                    $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>' . ( isset($month['service_standard_sale']) && $month['service_standard_sale'] != 0 ? formatCurrency($month['service_standard_sale']) : '-'). '</b></td>';
                    $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>' . ( isset($month['total_quantity']) && $month['total_quantity'] != 0 ? formatCurrency($month['total_quantity']) : '-'). '</b></td>';
                    $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>' . ( isset($month['total_quantity_value']) && $month['total_quantity_value'] != 0 ? formatCurrency($month['total_quantity_value']) : '-'). '</b></td>';
                    $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>' . ( isset($month['total_standard_value']) && $month['total_standard_value'] != 0 ? formatCurrency($month['total_standard_value']) : '-'). '</b></td>';
                    $data = $data . '</tr>';
                    ksort($month['provinces']);
                    $provinces = array_values($month['provinces']);
                    foreach ($provinces as $indexProvince => $province) {
                        $data = $data . '<tr>';
                        $data = $data . '<td class="v-align-middle text-center; border: 1px solid black;">' . ($indexMonth + 1) . '.' . ($indexProvince + 1) . '</td>';
                        $data = $data . '<td class="v-align-middle" style="border: 1px solid black;">' . $province['province_name'] . '</td>';
                        $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . (isset($province['settlement_standard_value']) && $province['settlement_standard_value'] != 0 ?formatCurrency($province['settlement_standard_value']) : ''). '</td>';
                        $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . (isset($province['order_quantity']) && $province['order_quantity'] != 0 ?formatCurrency($province['order_quantity']) : '-'). '</td>';
                        $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . (isset($province['order_quantity_value']) && $province['order_quantity_value'] != 0 ?formatCurrency($province['order_quantity_value']) : '-'). '</td>';
                        $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . (isset($province['standard_sale']) && $province['standard_sale'] != 0 ?formatCurrency($province['standard_sale']) : '-'). '</td>';
                        $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . (isset($province['service_quantity']) && $province['service_quantity'] != 0 ?formatCurrency($province['service_quantity']) : '-'). '</td>';
                        $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . (isset($province['service_quantity_value']) && $province['service_quantity_value'] != 0 ?formatCurrency($province['service_quantity_value']) : '-'). '</td>';
                        $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . (isset($province['service_standard_sale']) && $province['service_standard_sale'] != 0 ?formatCurrency($province['service_standard_sale']) : '-'). '</td>';
                        $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . (isset($province['total_quantity']) && $province['total_quantity'] != 0 ?formatCurrency($province['total_quantity']) : '-'). '</td>';
                        $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . (isset($province['total_quantity_value']) && $province['total_quantity_value'] != 0 ?formatCurrency($province['total_quantity_value']) : '-'). '</td>';
                        $data = $data . '<td class="v-align-middle" style="text-align: right; border: 1px solid black;">' . (isset($province['total_standard_value']) && $province['total_standard_value'] != 0 ?formatCurrency($province['total_standard_value']) : '-'). '</td>';
                        $data = $data . '</tr>';
                    }
                }
            }

            $result = '<table style="width: 100%;">
                <thead>
                    <tr>
                        <td style="text-align: center; border: 1px solid black" rowspan="2"><b>STT</b></td>
                        <td style="text-align: center; border: 1px solid black" rowspan="2"><b>Tháng</b></td>
                        ' . $title_number_customer . '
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
                        <td style="text-align: center; border: 1px solid black;" colspan="2"><b>Tổng cộng</b></td>
                        ' . $value_number_customer . '
                        <td style="text-align: right; border: 1px solid black;" ><b>' . (isset($object->summary['settlement_standard_value']) && $object->summary['settlement_standard_value'] != 0 ? formatCurrency($object->summary['settlement_standard_value']) : '-'). '</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>' . (isset($object->summary['order_quantity']) && $object->summary['order_quantity'] != 0 ? formatCurrency($object->summary['order_quantity']) : '-'). '</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>' . (isset($object->summary['order_quantity_value']) && $object->summary['order_quantity_value'] != 0 ? formatCurrency($object->summary['order_quantity_value']) : '-'). '</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>' . (isset($object->summary['standard_sale']) && $object->summary['standard_sale'] != 0 ? formatCurrency($object->summary['standard_sale']) : '-'). '</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>' . (isset($object->summary['service_quantity']) && $object->summary['service_quantity'] != 0 ? formatCurrency($object->summary['service_quantity']) : '-'). '</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>' . (isset($object->summary['service_quantity_value']) && $object->summary['service_quantity_value'] != 0 ? formatCurrency($object->summary['service_quantity_value']) : '-'). '</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>' . (isset($object->summary['service_standard_sale']) && $object->summary['service_standard_sale'] != 0 ? formatCurrency($object->summary['service_standard_sale']) : '-'). '</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>' . (isset($object->summary['total_quantity']) && $object->summary['total_quantity'] != 0 ? formatCurrency($object->summary['total_quantity']) : '-'). '</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>' . (isset($object->summary['total_quantity_value']) && $object->summary['total_quantity_value'] != 0 ? formatCurrency($object->summary['total_quantity_value']) : '-'). '</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>' . (isset($object->summary['total_standard_value']) && $object->summary['total_standard_value'] != 0 ? formatCurrency($object->summary['total_standard_value']) : '-'). '</b></td>
                    </tr>
                </thead>
                <tbody>'
                . $data .
                '
                </tbody>
            </table>';
        }

        return $result;
    }

    public static function getDataTargetEmployee($year, $employee_id)
    {
        return BusinessTargetForDepartment::where('d.year', $year)
            ->from('business_target_for_departments as d')
            ->join('business_target_for_provinces as p', 'p.business_target_for_department_id', '=', 'd.id')
            ->join('business_target_for_employees as e', 'e.business_target_for_province_id', '=', 'p.id')
            ->select(
                'p.province_id',
                'p.province_name',
                DB::raw('SUM(e.corporate_product_customer_number) as corporate_product_customer_number'),
                DB::raw('SUM(e.corporate_product_quantity_value) as corporate_product_quantity_value'),
                DB::raw('SUM(e.corporate_service_customer_number) as corporate_service_customer_number'),
                DB::raw('SUM(e.corporate_service_quantity_value) as corporate_service_quantity_value'),
                DB::raw('SUM(e.external_product_customer_number) as external_product_customer_number'),
                DB::raw('SUM(e.external_product_quantity_value) as external_product_quantity_value'),
                DB::raw('SUM(e.external_service_customer_number) as external_service_customer_number'),
                DB::raw('SUM(e.external_service_quantity_value) as external_service_quantity_value')
            )
            ->where('status', 3)
            ->where('e.employee_id', $employee_id)
            ->groupBy(['p.province_id', 'e.employee_id'])
            ->get()
            ->toArray();
    }
}
