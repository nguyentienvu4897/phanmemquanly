<?php

namespace App\Model\Plan\Market;

use App\BaseModel;
use App\Employee;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\Province;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use stdClass;

class MarketEmployeePlan extends BaseModel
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

    public CONST STATUSES = [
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

    /**
     * @return BelongsTo
     */
    public function approve_created()
    {
        return $this->belongsTo('App\Employee', 'department_approver_id', 'id');
    }

    public function months() {
        return $this->hasMany('App\Model\Plan\Market\MarketEmployeePlanMonth', 'market_employee_plan_id', 'id');
    }

    public function department()
    {
        return $this->belongsTo('App\Model\Common\Department', 'department_id');
    }

    public function generateCode() {
        $this->code = auth()->user()->info->company->code . "_KHTTNV_STT-".generateCode(5, $this->id);
        $this->save();
    }

    public function syncMonths($months, $year) {
        $month_ids = MarketEmployeePlanMonth::where('market_employee_plan_id', $this->id)->pluck('id')->toArray();
        $province_ids = MarketEmployeePlanProvince::whereIn('market_employee_plan_month_id', $month_ids)->pluck('id')->toArray();
        MarketEmployeePlanCustomer::whereIn('market_employee_plan_province_id', $province_ids)->delete();
        MarketEmployeePlanProvince::whereIn('market_employee_plan_month_id', $month_ids)->delete();
        MarketEmployeePlanMonth::where('market_employee_plan_id', $this->id)->delete();
        foreach ($months as $m) {
            $date =  Carbon::create($year, $m['month'], 1)->format('Y-m-d');
            $object = new MarketEmployeePlanMonth();
            $object->month = $m['month'];
            $object->market_employee_plan_id = $this->id;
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
                $obj_provice->market_employee_plan_id = $this->id;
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
                    $d->market_employee_plan_id = $this->id;
                    $d->market_employee_plan_month_id = $object->id;
                    $d->market_employee_plan_province_id = $obj_provice->id;
                    if ($detail['change_input'] === true) {
                        $d->customer_name = $detail['customer_fullname'];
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
    }

    public static function getDataForDepartment($year, $department_id) {
        $objects = self::with([
                'months' => function($q) {
                    $q->with(['provinces' => function ($q1) {
                        $q1->with(['customers']);
                    },
                  ])
                ->orderBy('month', 'asc');
                },
                'employee_create'=> withInfo(true),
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

    public static function getDataForEdit($id) {
        $object = self::where('id', $id)
            ->with([
                'months' => function($q) {
                    $q->with(['provinces' => function ($q1) {
                        $q1->with(['customers']);
                    },
                  ])
                ->orderBy('month', 'asc');
                },
                'employee_create'=> withInfo(true),
            ])
            ->first();
		return $object;
    }

    public static function searchByFilter($request) {
        $select = ['se.id', 'se.code','se.status', 'se.year','se.created_by', 'se.total_order_quantity', 'se.total_order_quantity_value', 'se.created_at', 'se.fullname', 'se.approved_by','se.approved_time', 'se.employee_id', 'se.department_approver_id','se.department_approved_time',];
        $result = self::from('market_employee_plans as se')
            ->with([
                'employee_create'=> withInfo(true),
                'approve_created' => withInfo(true)
            ]);

        if ($request->_type == 'for-approved') {
            $result->where(function ($sql) {
                if (auth()->user()->can('Trưởng phòng duyệt kế hoạch thị trường nhân viên')) {
                    $departments = EmployeeManageDepartment::query()
                        ->where('employee_id', auth()->user()->id)
                        ->where('company_id', auth()->user()->info->company_id)->pluck('department_id')->toArray();
                    $sql->orWhere(function ($q) use ($departments) {
                        $q->whereIn('se.status', [self::CHO_TP_DUYET, self::TP_DA_DUYET])
                            ->whereIn('se.department_id', $departments);
                    });
                }
                $sql->orWhere(function ($q) {
                    $q->where('se.approved_by', auth()->user()->id);
                });
            });
        } else {
            if (auth()->user()->can('Xem danh sách lập kế hoạch thị trường theo tổng công ty')) {
            } else if (auth()->user()->can('Xem danh sách lập kế hoạch thị trường theo công ty')) {
                $result->where('se.company_id', auth()->user()->info->company_id);
            } else if (auth()->user()->can('Xem danh sách lập kế hoạch thị trường theo phòng ban')) {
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
            $result = $result->where('se.code', 'like', '%'.$request->code.'%');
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
            $result = $result->where('se.department_approver_id', $request->approved_by);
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

    public function canEdit() {
        return $this->status == 1 && $this->created_by == auth()->user()->id;
    }

    public function canDepartmentApprove() {
        $department_id = $this->employee_create->info->department_id;
        $employee_ids = EmployeeManageDepartment::query()
            ->where('department_id', $department_id)
            ->pluck('employee_id')
            ->toArray();
        if(in_array(auth()->user()->id, $employee_ids) && $this->status == 2) return true;
        if (Auth::user()->can('Trưởng phòng duyệt kế hoạch thị trường nhân viên') && auth()->user()->info->department_id == $department_id && $this->status == 2) return true;
        if (auth()->user()->hasRole('Super Admin') && $this->status == 2) return true;
        return false;
    }

    public function canApprove() {
        $department_id = $this->employee_create->info->department_id;
        if ($this->status == 3) return true;
        if ($this->status == 3 && auth()->user()->hasRole('Super Admin')) return true;
        if (Auth::user()->can('Trưởng phòng duyệt kế hoạch thị trường nhân viên') && auth()->user()->info->department_id == $department_id) return true;
        return false;
    }

    public function canCancelApprove() {
        return $this->status == 3 && $this->department_approver_id == auth()->user()->id && Auth::user()->can('Trưởng phòng duyệt kế hoạch thị trường nhân viên');
    }

    public function canView() {
        if (Auth::user()->hasRole('Super Admin')) return true;
        if ($this->created_by == Auth::user()->id) return true;
        if (Auth::user()->id == $this->approver_id) return true;
        if (Auth::user()->id == $this->department_approver_id) return true;
        if ($this->canApprove()) return true;
        if (Auth::user()->can('Xem danh sách lập kế hoạch thị trường theo công ty') && Auth::user()->info->company_id == $this->company_id) return true;
        if (Auth::user()->can('Xem danh sách lập kế hoạch thị trường theo phòng ban') && Auth::user()->info->company_id == $this->company_id) return true;
        if (Auth::user()->can('Xem danh sách lập kế hoạch thị trường theo tổng công ty')) return true;
        return false;
    }

    public function getDetailMarket($request)
    {
        $json = new stdClass();
        $json->success = true;
        // Tạo mảng mới để lưu kết quả
        $newArray = [];
        $collection = collect($request->months);
        $provinces = Province::query()->select('id', 'name')->where('status', 1)->get()->toArray();
        $provinces_col = collect($provinces);
        // Lặp qua từng phần tử trong mảng $array['sales']
        $collection->each(function ($month) use (&$newArray, $provinces_col) {
                if ($month['provinces'] ?? '')  {
                    // Lặp qua từng tỉnh trong tháng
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
                        }
                    });
                }

        });

        $summary = [];
        $product_order_quantity = 0;
        $product_order_quantity_value = 0;
        $service_order_quantity = 0;
        $service_order_quantity_value = 0;
        $total_order_quantity = 0;
        $total_order_quantity_value = 0;
        $customer_names_total = 0;

        if($request->id){
            $employee = MarketEmployeePlan::with(['employee_create'=> withInfo(true)])->where('id',$request->id)->first();
            $summary['fullname'] = $employee->employee_create->info->fullname;
        } else {
            $summary['fullname'] = auth()->user()->info->fullname;
        }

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
        $collection = collect($request->months);
        $provinces = Province::query()->select('id', 'name')->where('status', 1)->get()->toArray();
        $provinces_col = collect($provinces);

        $collection->each(function ($month) use (&$newArray, $provinces_col) {
            $monthNumber = (int)$month['month'];

            $newArray['months'][$monthNumber] = [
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
            if ($month['provinces'] ?? '') {
                // Lặp qua từng tỉnh trong tháng
                collect($month['provinces'])->each(function ($province) use (&$newArray, $monthNumber, $provinces_col) {
                    $provinceId = (int)$province['province_id'] ?? '';

                    if ($provinceId) {
                        $provice_name = $provinces_col->where('id', $provinceId)->first();
                        // Kiểm tra xem tỉnh đã tồn tại trong mảng mới chưa
                        $newArray['months'][$monthNumber]['provinces'][$provinceId] = [
                            'province_id' => $provinceId,
                            'province_name' => $provice_name['name'] ?? '',
                            'product_order_quantity' => 0,
                            'product_order_quantity_value' => 0,
                            'service_order_quantity' => 0,
                            'service_order_quantity_value' => 0,
                            "total_order_quantity" => "0",
                            "total_order_quantity_value" => "0",
                            'customer_names' => []
                        ];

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

                        $newArray['months'][$monthNumber]['provinces'][$provinceId]['product_order_quantity'] = $product_order_quantity;
                        $newArray['months'][$monthNumber]['provinces'][$provinceId]['product_order_quantity_value'] = $product_order_quantity_value;
                        $newArray['months'][$monthNumber]['provinces'][$provinceId]['service_order_quantity'] = $service_order_quantity;
                        $newArray['months'][$monthNumber]['provinces'][$provinceId]['service_order_quantity_value'] = $service_order_quantity_value;
                        $newArray['months'][$monthNumber]['provinces'][$provinceId]['total_order_quantity'] = $total_order_quantity;
                        $newArray['months'][$monthNumber]['provinces'][$provinceId]['total_order_quantity_value'] = $total_order_quantity_value;
                        $newArray['months'][$monthNumber]['provinces'][$provinceId]['customer_names'] = array_unique(array_merge($newArray['months'][$monthNumber]['provinces'][$provinceId]['customer_names'], $customerNames));
                        $newArray['months'][$monthNumber]['provinces'][$provinceId]['customer_names'] = array_values($newArray['months'][$monthNumber]['provinces'][$provinceId]['customer_names']);

                        $newArray['months'][$monthNumber]['product_order_quantity'] += $product_order_quantity;
                        $newArray['months'][$monthNumber]['product_order_quantity_value'] += $product_order_quantity_value;
                        $newArray['months'][$monthNumber]['service_order_quantity'] += $service_order_quantity;
                        $newArray['months'][$monthNumber]['service_order_quantity_value'] += $service_order_quantity_value;
                        $newArray['months'][$monthNumber]['total_order_quantity'] += $total_order_quantity;
                        $newArray['months'][$monthNumber]['total_order_quantity_value'] += $total_order_quantity_value;
                        $newArray['months'][$monthNumber]['customer_names'] = array_unique(array_merge($newArray['months'][$monthNumber]['customer_names'], $customerNames));
                        $newArray['months'][$monthNumber]['customer_names'] = array_values($newArray['months'][$monthNumber]['customer_names']);
                    }
                });
            }

        });

        $summary = [];
        $product_order_quantity = 0;
        $product_order_quantity_value = 0;
        $service_order_quantity = 0;
        $service_order_quantity_value = 0;
        $total_order_quantity = 0;
        $total_order_quantity_value = 0;
        $customer_names_total = 0;
        if ($request->id) {
            $employee = MarketEmployeePlan::with(['employee_create'=> withInfo(true)])->where('id',$request->id)->first();
            $summary['fullname'] = $employee->employee_create->info->fullname;
        } else {
            $summary['fullname'] = auth()->user()->info->fullname;
        }

        foreach ($newArray['months'] as $key => $ary) {
            if (empty($ary['provinces'])) {
                unset($newArray['months'][$key]);
            } else {
                $product_order_quantity += $ary['product_order_quantity'];
                $product_order_quantity_value += $ary['product_order_quantity_value'];
                $service_order_quantity += $ary['service_order_quantity'];
                $service_order_quantity_value += $ary['service_order_quantity_value'];
                $total_order_quantity += $ary['total_order_quantity'];
                $total_order_quantity_value += $ary['total_order_quantity_value'];
                $customer_names_total += count($ary['customer_names']) ?? 0;
            }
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
            $data = $data.'<td style="border: 1px solid black">'.($object->employee_create->fullname).'</td>';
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
                    <th style="text-align: center; border: 1px solid black; width: 70px;"><b>STT</b></th>
                    <th style="text-align: center; border: 1px solid black; width: 230px;"><b>Số phiếu</b></th>
                    <th style="text-align: center; border: 1px solid black; width: 100px;"><b>Năm</b></th>
                    <th style="text-align: center; border: 1px solid black; width: 230px;"><b>Nhân viên</b></th>
                    <th style="text-align: center; border: 1px solid black; width: 100px;"><b>SL báo giá</b></th>
                    <th style="text-align: center; border: 1px solid black; width: 180px;"><b>Giá trị báo giá</b></th>
                    <th style="text-align: center; border: 1px solid black; width: 100px;"><b>Ngày lập</b></th>
                    <th style="text-align: center; border: 1px solid black; width: 180px;"><b>Người duyệt</b></th>
                    <th style="text-align: center; border: 1px solid black; width: 100px;"><b>Ngày duyệt</b></th>
                </tr>
            </thead>
            <tbody>'
            .$data.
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

        } else if($type == 'province' || $type == 'month') {
            $result['SO_PHIEU'] = $object->result->code;
            $result['NAM'] = $object->result->year;
            $result['NHAN_VIEN'] = $object->result->employee_create->fullname;
            $result['PHONG_BAN'] = $object->result->employee_create->info->department->name;
            $result['NGAY_LAP'] = Carbon::parse($object->result->created_at)->format('d/m/Y');

        }
        $result['CHI_TIET'] = (new MarketEmployeePlan())->getProductTableAttribute($object, $type);

        return $result;
    }

    public function getProductTableAttribute($object, $type) {
        $data = '';
        if ($type == 'detail') {
            $number_customer = $object->months->reduce(function ($acc, $cur) {
                return $cur->provinces->reduce(function ($acc1, $cur1) {
                    return $cur1->customers->reduce(function ($acc2, $cur2) {
                        if (isset($cur2['customer_id'])) {
                            return $acc2 + 1;
                        }
                        return $acc2;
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
                        if (isset($cur2['customer_id']) && $cur2['customer_contract'] == null) {
                            return $acc2 + 1;
                        }
                        return $acc2;
                    }, $acc1);
                }, $acc);
            }, 0);

            $uniqueProvinceIds = [];
            $number_province = $object->months->reduce(function ($acc, $cur) use (&$uniqueProvinceIds) {
                return $cur->provinces->reduce(function ($acc1, $cur1) use (&$uniqueProvinceIds) {
                    if (isset($cur1['province_id']) && !in_array($cur1['province_id'], $uniqueProvinceIds)) {
                        $uniqueProvinceIds[] = $cur1['province_id'];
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
                if (isset($customer_shift['customer_id']) && $customer_shift['customer_contract'] == null) {
                    $customer_type = 'Khách hàng chung';
                } else if ($customer_shift['customer_contract'] != null) {
                    $customer_type = 'Đang theo dõi';
                } else {
                    $customer_type = 'Mới khai thác';
                }

                $data = $data.'<tr>';
                $data = $data.'<td class="v-align-middle text-center; border: 1px solid black;" rowspan="'.$rowspan.'">'.($index + 1).'</td>';
                $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" rowspan="'.$rowspan.'"> Tháng '.$month['month'].'<br><span style="color: #3498db">('.$rowspan.' khách)</span></td>';
                $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" rowspan="'.$rowspan_province.'">'.$province_shift['province_name'].'<br><span style="color: #3498db">('.$rowspan_province.' khách)</span></td>';
                $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer_shift['customer_code'].'-'.$customer_shift['customer_name'].'</td>';
                $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer_shift['customer_contract'].'</td>';
                $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$customer_type.'</td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($customer_shift['product_order_quantity']).'</td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($customer_shift['product_order_quantity_value']).'</td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($customer_shift['service_order_quantity']).'</td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($customer_shift['service_order_quantity_value']).'</td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;" rowspan="'.$rowspan.'">'.formatCurrency($month['total_order_quantity']).'</td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;" rowspan="'.$rowspan.'">'.formatCurrency($month['total_order_quantity_value']).'</td>';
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
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($customer['product_order_quantity']).'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($customer['product_order_quantity_value']).'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($customer['service_order_quantity']).'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($customer['service_order_quantity_value']).'</td>';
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
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($customer_shift['product_order_quantity']).'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($customer_shift['product_order_quantity_value']).'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($customer_shift['service_order_quantity']).'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($customer_shift['service_order_quantity_value']).'</td>';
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
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($customer['product_order_quantity']).'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($customer['product_order_quantity_value']).'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($customer['service_order_quantity']).'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($customer['service_order_quantity_value']).'</td>';
                        $data = $data.'</tr>';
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
                        <td style="text-align: center; border: 1px solid black;" colspan="6"><b>'.$object['fullname'].' - '. formatCurrency($number_customer) .' khách - '. formatCurrency($number_new_customer) .' khách mới khai thác - '. formatCurrency($number_province) .' thị trường - '. formatCurrency($number_common_customer) .' khách hàng chung</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>'.formatCurrency($object['product_order_quantity']).'</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>'.formatCurrency($object['product_order_quantity_value']).'</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>'.formatCurrency($object['service_order_quantity']).'</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>'.formatCurrency($object['service_order_quantity_value']).'</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>'.formatCurrency($object['total_order_quantity']).'</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>'.formatCurrency($object['total_order_quantity_value']).'</b></td>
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
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($number_customer).'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($province['totals']['product_order_quantity']).'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($province['totals']['product_order_quantity_value']).'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($province['totals']['service_order_quantity']).'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($province['totals']['service_order_quantity_value']).'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($province['totals']['total_order_quantity']).'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($province['totals']['total_order_quantity_value']).'</b></td>';
                    $data = $data.'</tr>';
                    ksort($province['months']);
                    $months = array_values($province['months']);
                    foreach ($months as $indexMonth => $month) {
                        $number_customer_month = count($month['customer_names']);
                        $data = $data.'<tr>';
                        $data = $data.'<td class="v-align-middle" style="border: 1px solid black;">'.($indexProvince + 1).'.'.($indexMonth + 1).'</td>';
                        $data = $data.'<td class="v-align-middle" style="border: 1px solid black;"> Tháng '.$month['month'].'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($number_customer_month).'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($month['product_order_quantity']).'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($month['product_order_quantity_value']).'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($month['service_order_quantity']).'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($month['service_order_quantity_value']).'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($month['total_order_quantity']).'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($month['total_order_quantity_value']).'</td>';
                        $data = $data.'</tr>';
                    }
                }
            } else {
                ksort($object->data);
                $months = array_values($object->data['months']);
                foreach ($months as $indexMonth => $month) {
                    $number_customer = count($month['customer_names']);
                    $data = $data.'<tr>';
                    $data = $data.'<td class="v-align-middle" style="border: 1px solid black;"><b>'.($indexMonth + 1).'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="border: 1px solid black;"><b> Tháng '.$month['month'].'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($number_customer).'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($month['product_order_quantity']).'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($month['product_order_quantity_value']).'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($month['service_order_quantity']).'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($month['service_order_quantity_value']).'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($month['total_order_quantity']).'</b></td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($month['total_order_quantity_value']).'</b></td>';
                    $data = $data.'</tr>';
                    ksort($month['provinces']);
                    $provinces = array_values($month['provinces']);
                    foreach ($provinces as $indexProvince => $province) {
                        $number_customer_province = count($province['customer_names']);
                        $data = $data.'<tr>';
                        $data = $data.'<td class="v-align-middle" style="border: 1px solid black;">'.($indexMonth + 1).'.'.($indexProvince + 1).'</td>';
                        $data = $data.'<td class="v-align-middle" style="border: 1px solid black;">'.$province['province_name'].'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($number_customer_province).'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($province['product_order_quantity']).'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($province['product_order_quantity_value']).'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($province['service_order_quantity']).'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($province['service_order_quantity_value']).'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($province['total_order_quantity']).'</td>';
                        $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($province['total_order_quantity_value']).'</td>';
                        $data = $data.'</tr>';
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
                        <td style="text-align: center; border: 1px solid black;" colspan="2"><b>'.$object->summary['fullname'].'</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>'.formatCurrency($object->summary['customer_names_total']).'</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>'.formatCurrency($object->summary['product_order_quantity']).'</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>'.formatCurrency($object->summary['product_order_quantity_value']).'</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>'.formatCurrency($object->summary['service_order_quantity']).'</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>'.formatCurrency($object->summary['service_order_quantity_value']).'</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>'.formatCurrency($object->summary['total_order_quantity']).'</b></td>
                        <td style="text-align: right; border: 1px solid black;" ><b>'.formatCurrency($object->summary['total_order_quantity_value']).'</b></td>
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
