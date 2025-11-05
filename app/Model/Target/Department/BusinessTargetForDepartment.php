<?php

namespace App\Model\Target\Department;

use App\BaseModel;
use App\Employee;
use App\Model\Common\Department;
use App\Model\Target\BusinessTargetCompany;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use stdClass;

class BusinessTargetForDepartment extends BaseModel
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

    public function province() {
        return $this->hasMany('App\Model\Target\Department\BusinessTargetForProvince', 'business_target_for_department_id', 'id');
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
        $this->code = auth()->user()->info->company->code . "_CTKDNV_" . $this->year . '.' . generateCode(5, $this->id);
        $this->save();
    }

    public function canEdit() {
        return ($this->status == 1 || $this->status == 3) && $this->created_by == auth()->user()->id;
    }

    public static function searchByFilter($request) {
        $select = ['sd.id', 'sd.code', 'sd.year', 'sd.company_id', 'sd.created_by', 'sd.created_at', 'sd.status', 'sd.approved_by', 'sd.approved_time', 'sd.plan_department_name'];
        $result = self::from('business_target_for_departments as sd')
            ->with([
                'approve_created' => withInfo(true),
                'employee_create' => withInfo(true),
            ]);

        if ($request->_type == 'for-approved' && auth()->user()->can('Duyệt chỉ tiêu kinh doanh theo nhân viên')) {
            $userId = Employee::withPermissionRole('Duyệt chỉ tiêu kinh doanh theo nhân viên', auth()->user()->info->company_id);
            $result->whereIn('status', [BusinessTargetForDepartment::CHO_DUYET])
                // ->where(function ($sql) use ($userId) {
                //     if (auth()->user()->hasRole('Super Admin')) {
                //         $sql->orWhere(function ($q) {
                //             $q->where('company_id', auth()->user()->info->company_id);
                //         });
                //     }
                //     $sql->orWhere(function ($q) use ($userId) {
                //         $q->whereIn('approved_by', $userId);
                //     });
                // })
                ->where('company_id', auth()->user()->info->company_id);
        } else {
            if (auth()->user()->can('Xem chỉ tiêu - theo tổng công ty')) {
            } else if (auth()->user()->can('Xem chỉ tiêu - theo công ty')) {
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

        if ($request->status) {
            $result = $result->where('status', $request->status);
        }


        if (!empty($request->company_id)) {
            $result = $result->where('company_id', $request->company_id);
        }

        if (!empty($request->department)) {
            $result = $result->where('plan_department_id', $request->department);
        }

        if (!empty($request->approved_by)) {
            $result = $result->where('approved_by', $request->approved_by);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        return $result->orderBy('created_at', 'desc')
            ->select($select);
    }

    public function canView() {
        if (Auth::user()->hasRole('Super Admin')) return true;
        if ($this->created_by == Auth::user()->id) return true;
        if (Auth::user()->id == $this->approved_by) return true;
        if (Auth::user()->can('Xem chỉ tiêu - theo tổng công ty')) return true;
        if (Auth::user()->can('Xem chỉ tiêu - theo công ty') && Auth::user()->info->company_id == $this->company_id) return true;
        return false;
    }

    public function canApprove() {
        $userId = Employee::withPermissionRole('Duyệt chỉ tiêu kinh doanh theo phòng ban', auth()->user()->info->company_id);
        if ($this->status == 2 && in_array(Auth::user()->id, $userId)) return true;
        if ($this->status == 2 && auth()->user()->hasRole('Super Admin')) return true;
        return false;
    }

    public function canCancelApprove() {
        return $this->status == 3 && $this->approved_by == auth()->user()->id && Auth::user()->can('Duyệt chỉ tiêu kinh doanh theo phòng ban');
    }

    public function synEmployeeGroup($province) {
        BusinessTargetForCustomer::where('business_target_for_department_id', $this->id)->delete();
        BusinessTargetForEmployee::where('business_target_for_department_id', $this->id)->delete();
        BusinessTargetForProvince::where('business_target_for_department_id', $this->id)->delete();
        foreach ($province as $p) {
            $obj_provice = new BusinessTargetForProvince();
            $obj_provice->business_target_for_department_id = $this->id;
            $obj_provice->province_id = $p['province_id'] ?? '';
            $obj_provice->province_name = $p['province_name'] ?? '';
            $obj_provice->corporate_product_customer_number = $p['corporate_product_customer_number'] ?? null;
            $obj_provice->corporate_product_quantity_value = $p['corporate_product_quantity_value'] ?? null;
            $obj_provice->corporate_service_customer_number = $p['corporate_service_customer_number'] ?? null;
            $obj_provice->corporate_service_quantity_value = $p['corporate_service_quantity_value'] ?? null;
            $obj_provice->external_product_customer_number = $p['external_product_customer_number'] ?? null;
            $obj_provice->external_product_quantity_value = $p['external_product_quantity_value'] ?? null;
            $obj_provice->external_service_customer_number = $p['external_service_customer_number'] ?? null;
            $obj_provice->external_service_quantity_value = $p['external_service_quantity_value'] ?? null;
            $obj_provice->before_corporate_product_customer_number = $p['before_corporate_product_customer_number'] ?? null;
            $obj_provice->before_corporate_product_quantity_value = $p['before_corporate_product_quantity_value'] ?? null;
            $obj_provice->before_corporate_service_customer_number = $p['before_corporate_service_customer_number'] ?? null;
            $obj_provice->before_corporate_service_quantity_value = $p['before_corporate_service_quantity_value'] ?? null;
            $obj_provice->before_external_product_customer_number = $p['before_external_product_customer_number'] ?? null;
            $obj_provice->before_external_product_quantity_value = $p['before_external_product_quantity_value'] ?? null;
            $obj_provice->before_external_service_customer_number = $p['before_external_service_customer_number'] ?? null;
            $obj_provice->before_external_service_quantity_value = $p['before_external_service_quantity_value'] ?? null;
            $obj_provice->save();
            foreach ($p['employee'] ?? [] as $e) {
                $obj_employee = new BusinessTargetForEmployee();
                $obj_employee->business_target_for_department_id = $this->id;
                $obj_employee->business_target_for_province_id = $obj_provice->id;
                $obj_employee->corporate_product_customer_number = $e['corporate_product_customer_number'] ?? null;
                $obj_employee->corporate_product_quantity_value = $e['corporate_product_quantity_value'] ?? null;
                $obj_employee->corporate_service_customer_number = $e['corporate_service_customer_number'] ?? null;
                $obj_employee->corporate_service_quantity_value = $e['corporate_service_quantity_value'] ?? null;
                $obj_employee->external_product_customer_number = $e['external_product_customer_number'] ?? null;
                $obj_employee->external_product_quantity_value = $e['external_product_quantity_value'] ?? null;
                $obj_employee->external_service_customer_number = $e['external_service_customer_number'] ?? null;
                $obj_employee->external_service_quantity_value = $e['external_service_quantity_value'] ?? null;
                if ($e['change_input'] === true) {
                    $obj_employee->employee_name = $e['employee_name'] ?? '';
                    $obj_employee->fullname = $e['fullname'] ?? '';
                } else {
                    $obj_employee->employee_id = $e['employee_id'] ?? '';
                    $obj_employee->employee_name = $e['employee_name'] ?? '';
                    $obj_employee->employee_code = $e['employee_code'] ?? '';
                }
                $obj_employee->save();
                foreach ($e['customers'] ?? [] as $detail) {
                    $detailObj = new BusinessTargetForCustomer();
                    $detailObj->business_target_for_department_id = $this->id;
                    $detailObj->business_target_for_province_id = $obj_provice->id;
                    $detailObj->business_target_for_employee_id = $obj_employee->id;
                    if ($detail['change_input'] === true) {
                        $detailObj->customer_name = $detail['customer_fullname'];
                    } else {
                        $detailObj->customer_id = $detail['customer_id'] ?? '';
                        $detailObj->customer_name = $detail['customer_name'] ?? '';
                        $detailObj->customer_code = $detail['customer_code'] ?? '';
                    }
                    $detailObj->corporate_product_quantity_value = $detail['corporate_product_quantity_value'] ?? null;
                    $detailObj->corporate_service_quantity_value = $detail['corporate_service_quantity_value'] ?? null;
                    $detailObj->save();
                }
            }
        }
    }

    public function getGeneralTarget($request)
    {
        $json = new stdClass();
        $json->success = true;
        // Tạo mảng mới để lưu kết quả
        $newArray = [];
        $collection = collect($request->province);
        // $provinces = Province::query()->select('id', 'name')->where('status', 1)->get()->toArray();
        // $provinces_col = collect($provinces);
        // Lặp qua từng phần tử trong mảng $array['sales']
        $collection->each(function ($provinces) use (&$newArray) {
            $provinces = collect($provinces);
                if ($provinces['employee'] ?? '')  {
                    // Lặp qua từng nhân viên
                    collect($provinces['employee'])->each(function ($emp) use (&$newArray, $provinces) {
                        $employee_id = $emp['employee_id'] ?? '';
                        if ($employee_id) {
                            $total_value = (int) $emp['corporate_product_quantity_value'] + (int) $emp['corporate_service_quantity_value'] + (int) $emp['external_product_quantity_value'] + (int) $emp['external_service_quantity_value'];
                            $province = [];
                            // Kiểm tra xem tỉnh đã tồn tại trong mảng mới chưa
                            if (!isset($newArray[$employee_id])) {
                                $province[] = [
                                    'name' => $provinces['province_name'],
                                    'total_value' => $total_value
                                ];
                                $newArray[$employee_id] = [
                                    'id' => $emp['employee_id'],
                                    'name' => $emp['name'] ?? '',
                                    'employee_name' => $emp['employee_name'] ?? '',
                                    'total_value' => $total_value,
                                    "province" => $province,
                                ];
                            } else {
                                $province[] = [
                                    'name' => $provinces['province_name'],
                                    'total_value' => $total_value
                                ];
                                $province1 = array_merge($newArray[$employee_id]['province'], $province);
                                $newArray[$employee_id]['total_value'] += $total_value;
                                $newArray[$employee_id]['province'] = $province1;
                            }
                        }
                    });
                }
        });
        $newArray = array_values($newArray);
        foreach ($newArray  as $key => $val) {
            $newArray[$key]['province'] = array_values($val['province']);
        }
        $summary = [];
        $total_value = 0;

        foreach ($newArray as $ary) {
            $total_value += $ary['total_value'];
        }
        $department = Department::find($request->plan_department_id);
        $summary['total_value'] = $total_value;
        $summary['name'] = $department->name;

        $json->data['employee'] = $newArray;
        $json->summary = $summary;

        return $json;
    }

    public static function getDataForEdit($id) {
        $object = self::where('id', $id)
            ->with([
                'province' => function($q) {
                    $q->with(['employee' => function ($q1) {
                        $q1->select(['*'])->with(['customers']);
                    }]);
                }
            ])
            ->first();
    
        if ($object) {
            $dataTargetDepartment = BusinessTargetForDepartment::getDataTargetDepartment($object->year, $object->plan_department_id);
            $provinceDatas = $object->province;
    
            // Lấy danh sách province_id từ object->province
            $existingProvinceIds = $provinceDatas->pluck('province_id')->toArray();
    
            foreach ($provinceDatas as $provinceData) {
                $provinceAry = array_filter($dataTargetDepartment, function($el) use ($provinceData) {
                    return $el['province_id'] == $provinceData->province_id;
                });
                $provinceAry = $provinceAry ? array_values($provinceAry) : [];
    
                $provinceData->before_corporate_product_customer_number = $provinceAry[0]['before_corporate_product_customer_number'] ?? 0;
                $provinceData->before_corporate_product_quantity_value = $provinceAry[0]['before_corporate_product_quantity_value'] ?? 0;
                $provinceData->before_corporate_service_customer_number = $provinceAry[0]['before_corporate_service_customer_number'] ?? 0;
                $provinceData->before_corporate_service_quantity_value = $provinceAry[0]['before_corporate_service_quantity_value'] ?? 0;
                $provinceData->before_external_product_customer_number = $provinceAry[0]['before_external_product_customer_number'] ?? 0;
                $provinceData->before_external_product_quantity_value = $provinceAry[0]['before_external_product_quantity_value'] ?? 0;
                $provinceData->before_external_service_customer_number = $provinceAry[0]['before_external_service_customer_number'] ?? 0;
                $provinceData->before_external_service_quantity_value = $provinceAry[0]['before_external_service_quantity_value'] ?? 0;
            }
    
            // Kiểm tra và thêm province_id từ dataTargetDepartment nhưng không có trong provinceDatas
            foreach ($dataTargetDepartment as $target) {
                if (!in_array($target['province_id'], $existingProvinceIds)) {
                    $newProvince = new \stdClass(); // Hoặc có thể tạo một instance của model nếu cần
                    $newProvince->province_id = $target['province_id'];
                    $newProvince->province_name = $target['province_name'];
                    $newProvince->business_target_for_department_id = $object->plan_department_id;
                    $newProvince->before_corporate_product_customer_number = $target['before_corporate_product_customer_number'] ?? 0;
                    $newProvince->before_corporate_product_quantity_value = $target['before_corporate_product_quantity_value'] ?? 0;
                    $newProvince->before_corporate_service_customer_number = $target['before_corporate_service_customer_number'] ?? 0;
                    $newProvince->before_corporate_service_quantity_value = $target['before_corporate_service_quantity_value'] ?? 0;
                    $newProvince->before_external_product_customer_number = $target['before_external_product_customer_number'] ?? 0;
                    $newProvince->before_external_product_quantity_value = $target['before_external_product_quantity_value'] ?? 0;
                    $newProvince->before_external_service_customer_number = $target['before_external_service_customer_number'] ?? 0;
                    $newProvince->before_external_service_quantity_value = $target['before_external_service_quantity_value'] ?? 0;
    
                    $provinceDatas->push($newProvince);
                }
            }
        }
    
        return $object;
    }
    

    public static function getDataForShow($id) {
        $object = self::where('id', $id)
            ->with([
                'province' => function($q) {
                    $q->with(['employee' => function ($q1) {
                        $q1->select(['*'])
                        ->with(['customers']);
                    },
                  ]);
                }
            ])
            ->first();
        return $object;
    }

    public static function getDataTargetDepartment($year, $department_id) {
        return BusinessTargetCompany::where('c.year', $year)
                        ->where('d.department_id', $department_id)
                        ->from('business_target_companies as c')
                        ->join('business_target_department_groups as dg', 'dg.business_target_company_id', '=', 'c.id')
                        ->join('business_target_provinces as p', 'p.business_target_department_group_id', '=', 'dg.id')
                        ->join('business_target_departments as d', 'p.id', '=', 'd.business_target_province_id')
                        ->select('p.province_id','p.province_name', 'd.corporate_product_customer_number as before_corporate_product_customer_number', 'd.corporate_product_quantity_value as before_corporate_product_quantity_value', 'd.corporate_service_customer_number as before_corporate_service_customer_number', 'd.corporate_service_quantity_value as before_corporate_service_quantity_value',
                        'd.external_product_customer_number as before_external_product_customer_number', 'd.external_product_quantity_value as before_external_product_quantity_value', 'd.external_service_customer_number as before_external_service_customer_number', 'd.external_service_quantity_value as before_external_service_quantity_value')
                        ->where('status', 3)
                        ->groupBy('p.province_id')
                        ->get()
                        ->toArray();
    }

    public static function beforeYearData($year, $department_group_id) {
        return self::where('c.year', $year)
                        ->where('dg.department_group_id', $department_group_id)
                        ->from('business_target_companies as c')
                        ->join('business_target_department_groups as dg', 'dg.business_target_company_id', '=', 'c.id')
                        ->join('business_target_provinces as p', 'p.business_target_department_group_id', '=', 'dg.id')
                        ->select('p.*', 'p.corporate_product_customer_number as before_corporate_product_customer_number', 'p.corporate_product_quantity_value as before_corporate_product_quantity_value', 'p.corporate_service_customer_number as before_corporate_service_customer_number', 'p.corporate_service_quantity_value as before_corporate_service_quantity_value',
                        'p.external_product_customer_number as before_external_product_customer_number', 'p.external_product_quantity_value as before_external_product_quantity_value', 'p.external_service_customer_number as before_external_service_customer_number', 'p.external_service_quantity_value as before_external_service_quantity_value')
                        ->groupBy('p.province_id')
                        ->get()
                        ->toArray();
    }

    public static function getListTableAttribute($objects) {
        $data = '';
        foreach ($objects as $index => $object) {
            if (isset($object->status)) {
                $status = array_find_el(self::STATUSES, function($el) use ($object) {
                    return $el['id'] == $object->status;
                });
            }
            $data = $data.'<tr>';
            $data = $data.'<td style="border: 1px solid black; text-align: center;">'.($index + 1).'</td>';
            $data = $data.'<td style="border: 1px solid black">'.($object->code).'</td>';
            $data = $data.'<td style="border: 1px solid black">'.($object->plan_department_name ?? '').'</td>';
            $data = $data.'<td style="border: 1px solid black; text-align: right">'.($object->year).'</td>';
            $data = $data.'<td style="border: 1px solid black">'.($object->employee_create->fullname).'</td>';
            $data = $data.'<td style="border: 1px solid black; text-align: right">'.(Carbon::parse($object->created_at)->format('d/m/Y')).'</td>';
            $data = $data.'<td style="border: 1px solid black">'.($object->approved_time ? Carbon::parse($object->approved_time)->format("d/m/Y") : '').'</td>';
            $data = $data.'<td style="border: 1px solid black;">'.($status ? $status['name'] : '').'</td>';
            $data = $data.'</tr>';
        }

        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 70px"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px"><b>Số phiếu</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 230px"><b>Phòng ban</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Năm</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Người lập</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Ngày lập</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Ngày duyệt</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Trạng thái</b></td>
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
        $result['SO_PHIEU'] = $object->code;
        $result['NAM'] = $object->year;
        $result['PHONG_BAN'] = $object->department_name;
        $result['NGAY_LAP'] = Carbon::parse($object->created_at)->format('d/m/Y');
        $result['CHI_TIET'] = (new BusinessTargetForDepartment())->getProductTableAttribute($object, $type);

        return $result;
    }

    public function getProductTableAttribute($object, $type) {
        $data = '';
        if ($type == 'detail') {
            $provinces = collect($object->province);
            $summary_corporate_product_customer_number = $provinces->reduce(function ($acc, $cur) {
                $province = collect($cur);
                return collect($province['employee'])->reduce(function ($acc1, $cur1) {
                    return $acc1 + $cur1['corporate_product_customer_number'];
                }, $acc);
            }, 0);
            $summary_corporate_product_quantity_value = $provinces->reduce(function ($acc, $cur) {
                $province = collect($cur);
                return collect($province['employee'])->reduce(function ($acc1, $cur1) {
                    return $acc1 + $cur1['corporate_product_quantity_value'];
                }, $acc);
            }, 0);
            $summary_corporate_service_customer_number = $provinces->reduce(function ($acc, $cur) {
                $province = collect($cur);
                return collect($province['employee'])->reduce(function ($acc1, $cur1) {
                    return $acc1 + $cur1['corporate_service_customer_number'];
                }, $acc);
            }, 0);
            $summary_corporate_service_quantity_value = $provinces->reduce(function ($acc, $cur) {
                $province = collect($cur);
                return collect($province['employee'])->reduce(function ($acc1, $cur1) {
                    return $acc1 + $cur1['corporate_service_quantity_value'];
                }, $acc);
            }, 0);
            $summary_external_product_customer_number = $provinces->reduce(function ($acc, $cur) {
                $province = collect($cur);
                return collect($province['employee'])->reduce(function ($acc1, $cur1) {
                    return $acc1 + $cur1['external_product_customer_number'];
                }, $acc);
            }, 0);
            $summary_external_product_quantity_value = $provinces->reduce(function ($acc, $cur) {
                $province = collect($cur);
                return collect($province['employee'])->reduce(function ($acc1, $cur1) {
                    return $acc1 + $cur1['external_product_quantity_value'];
                }, $acc);
            }, 0);
            $summary_external_service_customer_number = $provinces->reduce(function ($acc, $cur) {
                $province = collect($cur);
                return collect($province['employee'])->reduce(function ($acc1, $cur1) {
                    return $acc1 + $cur1['external_service_customer_number'];
                }, $acc);
            }, 0);
            $summary_external_service_quantity_value = $provinces->reduce(function ($acc, $cur) {
                $province = collect($cur);
                return collect($province['employee'])->reduce(function ($acc1, $cur1) {
                    return $acc1 + $cur1['external_service_quantity_value'];
                }, $acc);
            }, 0);
            $summary_total_product_customer_number = $summary_corporate_product_customer_number + $summary_external_product_customer_number;
            $summary_total_product_quantity_value = $summary_corporate_product_quantity_value + $summary_external_product_quantity_value;
            $summary_total_service_customer_number = $summary_corporate_service_customer_number + $summary_external_service_customer_number;
            $summary_total_service_quantity_value = $summary_corporate_service_quantity_value + $summary_external_service_quantity_value;
            $summary_total_customer_number = $summary_total_product_customer_number + $summary_total_service_customer_number;
            $summary_total_value = $summary_total_product_quantity_value + $summary_total_service_quantity_value;

            $before_summary_corporate_product_customer_number = $provinces->reduce(function ($acc, $cur) {
                return $acc + $cur['before_corporate_product_customer_number'];
            }, 0);
            $before_summary_corporate_product_quantity_value = $provinces->reduce(function ($acc, $cur) {
                return $acc + $cur['before_corporate_product_quantity_value'];
            }, 0);
            $before_summary_corporate_service_customer_number = $provinces->reduce(function ($acc, $cur) {
                return $acc + $cur['before_corporate_service_customer_number'];
            }, 0);
            $before_summary_corporate_service_quantity_value = $provinces->reduce(function ($acc, $cur) {
                return $acc + $cur['before_corporate_service_quantity_value'];
            }, 0);
            $before_summary_external_product_customer_number = $provinces->reduce(function ($acc, $cur) {
                return $acc + $cur['before_external_product_customer_number'];
            }, 0);
            $before_summary_external_product_quantity_value = $provinces->reduce(function ($acc, $cur) {
                return $acc + $cur['before_external_product_quantity_value'];
            }, 0);
            $before_summary_external_service_customer_number = $provinces->reduce(function ($acc, $cur) {
                return $acc + $cur['before_external_service_customer_number'];
            }, 0);
            $before_summary_external_service_quantity_value = $provinces->reduce(function ($acc, $cur) {
                return $acc + $cur['before_external_service_quantity_value'];
            }, 0);
            $before_summary_total_product_customer_number = $before_summary_corporate_product_customer_number + $before_summary_external_product_customer_number;
            $before_summary_total_product_quantity_value = $before_summary_corporate_product_quantity_value + $before_summary_external_product_quantity_value;
            $before_summary_total_service_customer_number = $before_summary_corporate_service_customer_number + $before_summary_external_service_customer_number;
            $before_summary_total_service_quantity_value = $before_summary_corporate_service_quantity_value + $before_summary_external_service_quantity_value;
            $before_summary_total_customer_number = $before_summary_total_product_customer_number + $before_summary_total_service_customer_number;
            $before_summary_total_value = $before_summary_total_product_quantity_value + $before_summary_total_service_quantity_value;

            foreach ($provinces as $indexProvince => $item) {
                $province = collect($item);
                $province_corporate_product_customer_number = $province['corporate_product_customer_number'] ?? 0;
                $province_corporate_product_quantity_value = $province['corporate_product_quantity_value'] ?? 0;
                $province_corporate_service_customer_number = $province['corporate_service_customer_number'] ?? 0;
                $province_corporate_service_quantity_value = $province['corporate_service_quantity_value'] ?? 0;
                $province_external_product_customer_number = $province['external_product_customer_number'] ?? 0;
                $province_external_product_quantity_value = $province['external_product_quantity_value'] ?? 0;
                $province_external_service_customer_number = $province['external_service_customer_number'] ?? 0;
                $province_external_service_quantity_value = $province['external_service_quantity_value'] ?? 0;
                $province_total_product_customer_number = $province_corporate_product_customer_number + $province_external_product_customer_number;
                $province_total_product_quantity_value = $province_corporate_product_quantity_value + $province_external_product_quantity_value;
                $province_total_service_customer_number = $province_corporate_service_customer_number + $province_external_service_customer_number;
                $province_total_service_quantity_value = $province_corporate_service_quantity_value + $province_external_service_quantity_value;
                $province_total_customer_number = $province_total_product_customer_number + $province_total_service_customer_number;
                $province_total_value = $province_total_product_quantity_value + $province_total_service_quantity_value;
                $before_province_corporate_product_customer_number = $province['before_corporate_product_customer_number'] ?? 0;
                $before_province_corporate_product_quantity_value = $province['before_corporate_product_quantity_value'] ?? 0;
                $before_province_corporate_service_customer_number = $province['before_corporate_service_customer_number'] ?? 0;
                $before_province_corporate_service_quantity_value = $province['before_corporate_service_quantity_value'] ?? 0;
                $before_province_external_product_customer_number = $province['before_external_product_customer_number'] ?? 0;
                $before_province_external_product_quantity_value = $province['before_external_product_quantity_value'] ?? 0;
                $before_province_external_service_customer_number = $province['before_external_service_customer_number'] ?? 0;
                $before_province_external_service_quantity_value = $province['before_external_service_quantity_value'] ?? 0;
                $before_province_total_product_customer_number = $before_province_corporate_product_customer_number + $before_province_external_product_customer_number;
                $before_province_total_product_quantity_value = $before_province_corporate_product_quantity_value + $before_province_external_product_quantity_value;
                $before_province_total_service_customer_number = $before_province_corporate_service_customer_number + $before_province_external_service_customer_number;
                $before_province_total_service_quantity_value = $before_province_corporate_service_quantity_value + $before_province_external_service_quantity_value;
                $before_province_total_customer_number = $before_province_total_product_customer_number + $before_province_total_service_customer_number;
                $before_province_total_value = $before_province_total_product_quantity_value + $before_province_total_service_quantity_value;

                $data = $data.'<tr>';
                $data = $data.'<td class="v-align-middle" style="border: 1px solid black; text-align: center;" rowspan="'.(count($province['employee']) + 2).'">'.($indexProvince + 1).'</td>';
                $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" rowspan="'.(count($province['employee']) + 2).'">'.$province['province_name'].'</td>';
                $data = $data.'<td class="v-align-middle" style="border: 1px solid black;">Chỉ tiêu giao</td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($before_province_corporate_product_customer_number).'</td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($before_province_corporate_product_quantity_value).'</td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($before_province_corporate_service_customer_number).'</td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($before_province_corporate_service_quantity_value).'</td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($before_province_external_product_customer_number).'</td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($before_province_external_product_quantity_value).'</td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($before_province_external_service_customer_number).'</td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($before_province_external_service_quantity_value).'</td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($before_province_total_product_customer_number).'</td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($before_province_total_product_quantity_value).'</td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($before_province_total_service_customer_number).'</td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($before_province_total_service_quantity_value).'</td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($before_province_total_customer_number).'</td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($before_province_total_value).'</td>';
                $data = $data.'</tr>';
                $data = $data.'<tr>';
                $data = $data.'<td class="v-align-middle" style="border: 1px solid black;"><b>Tổng giao nhân viên</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($province_corporate_product_customer_number).'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($province_corporate_product_quantity_value).'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($province_corporate_service_customer_number).'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($province_corporate_service_quantity_value).'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($province_external_product_customer_number).'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($province_external_product_quantity_value).'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($province_external_service_customer_number).'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($province_external_service_quantity_value).'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($province_total_product_customer_number).'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($province_total_product_quantity_value).'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($province_total_service_customer_number).'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($province_total_service_quantity_value).'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($province_total_customer_number).'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($province_total_value).'</b></td>';
                $data = $data.'</tr>';
                foreach (($province['employee']) as $employee) {
                    $employee_corporate_product_customer_number = $employee['corporate_product_customer_number'] ?? 0;
                    $employee_corporate_product_quantity_value = $employee['corporate_product_quantity_value'] ?? 0;
                    $employee_corporate_service_customer_number = $employee['corporate_service_customer_number'] ?? 0;
                    $employee_corporate_service_quantity_value = $employee['corporate_service_quantity_value'] ?? 0;
                    $employee_external_product_customer_number = $employee['external_product_customer_number'] ?? 0;
                    $employee_external_product_quantity_value = $employee['external_product_quantity_value'] ?? 0;
                    $employee_external_service_customer_number = $employee['external_service_customer_number'] ?? 0;
                    $employee_external_service_quantity_value = $employee['external_service_quantity_value'] ?? 0;
                    $employee_total_product_customer_number = $employee_corporate_product_customer_number + $employee_external_product_customer_number;
                    $employee_total_product_quantity_value = $employee_corporate_product_quantity_value + $employee_external_product_quantity_value;
                    $employee_total_service_customer_number = $employee_corporate_service_customer_number + $employee_external_service_customer_number;
                    $employee_total_service_quantity_value = $employee_corporate_service_quantity_value + $employee_external_service_quantity_value;
                    $employee_total_customer_number = $employee_total_product_customer_number + $employee_total_service_customer_number;
                    $employee_total_value = $employee_total_product_quantity_value + $employee_total_service_quantity_value;
                    $data = $data.'<tr>';
                    $data = $data.'<td class="v-align-middle" style="border: 1px solid black;">'. $employee['employee_code'] .' - '. $employee['employee_name'] .'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($employee_corporate_product_customer_number).'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($employee_corporate_product_quantity_value).'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($employee_corporate_service_customer_number).'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($employee_corporate_service_quantity_value).'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($employee_external_product_customer_number).'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($employee_external_product_quantity_value).'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($employee_external_service_customer_number).'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($employee_external_service_quantity_value).'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($employee_total_product_customer_number).'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($employee_total_product_quantity_value).'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($employee_total_service_customer_number).'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($employee_total_service_quantity_value).'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($employee_total_customer_number).'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($employee_total_value).'</td>';
                    $data = $data.'</tr>';
                }
            }
            $result = '<table style="width: 100%; font-size: 12px;">
                <thead>
                <tr>
                    <th style="text-align: center; border: 1px solid black;" rowspan="3">STT</th>
                    <th style="text-align: center; border: 1px solid black;" rowspan="3">Tỉnh/TP</th>
                    <th style="text-align: center; border: 1px solid black;" rowspan="3">Nhân viên kinh doanh</th>
                    <th style="text-align: center; border: 1px solid black;" colspan="4">Khách hãng</th>
                    <th style="text-align: center; border: 1px solid black;" colspan="4">Khách khác</th>
                    <th style="text-align: center; border: 1px solid black;" colspan="6">Tổng cộng</th>
                </tr>
                <tr>
                    <th style="text-align: center; border: 1px solid black;" colspan="2">Hàng hóa</th>
                    <th style="text-align: center; border: 1px solid black;" colspan="2">Dịch vụ</th>
                    <th style="text-align: center; border: 1px solid black;" colspan="2">Hàng hóa</th>
                    <th style="text-align: center; border: 1px solid black;" colspan="2">Dịch vụ</th>
                    <th style="text-align: center; border: 1px solid black;" colspan="2">Hàng hóa</th>
                    <th style="text-align: center; border: 1px solid black;" colspan="2">Dịch vụ</th>
                    <th style="text-align: center; border: 1px solid black;" colspan="2">Tổng cộng</th>
                </tr>
                <tr>
                    <th style="text-align: center; border: 1px solid black;">SL Khách</th>
                    <th style="text-align: center; border: 1px solid black;">Doanh số</th>
                    <th style="text-align: center; border: 1px solid black;">SL Khách</th>
                    <th style="text-align: center; border: 1px solid black;">Doanh số</th>
                    <th style="text-align: center; border: 1px solid black;">SL Khách</th>
                    <th style="text-align: center; border: 1px solid black;">Doanh số</th>
                    <th style="text-align: center; border: 1px solid black;">SL Khách</th>
                    <th style="text-align: center; border: 1px solid black;">Doanh số</th>
                    <th style="text-align: center; border: 1px solid black;">SL Khách</th>
                    <th style="text-align: center; border: 1px solid black;">Doanh số</th>
                    <th style="text-align: center; border: 1px solid black;">SL Khách</th>
                    <th style="text-align: center; border: 1px solid black;">Doanh số</th>
                    <th style="text-align: center; border: 1px solid black;">SL Khách</th>
                    <th style="text-align: center; border: 1px solid black;">Doanh số</th>
                </tr>
                <tr>
                    <th rowspan="2"></th>
                    <th rowspan="2" style="text-align: left">Tổng cộng</th>
                    <th style="text-align: left">Chỉ tiêu giao</th>
                    <th style="border: 1px solid black; text-align: right;">'. formatCurrency($before_summary_corporate_product_customer_number) .'</th>
                    <th style="border: 1px solid black; text-align: right;">'. formatCurrency($before_summary_corporate_product_quantity_value) .'</th>
                    <th style="border: 1px solid black; text-align: right;">'. formatCurrency($before_summary_corporate_service_customer_number) .'</th>
                    <th style="border: 1px solid black; text-align: right;">'. formatCurrency($before_summary_corporate_service_quantity_value) .'</th>
                    <th style="border: 1px solid black; text-align: right;">'. formatCurrency($before_summary_external_product_customer_number) .'</th>
                    <th style="border: 1px solid black; text-align: right;">'. formatCurrency($before_summary_external_product_quantity_value) .'</th>
                    <th style="border: 1px solid black; text-align: right;">'. formatCurrency($before_summary_external_service_customer_number) .'</th>
                    <th style="border: 1px solid black; text-align: right;">'. formatCurrency($before_summary_external_service_quantity_value) .'</th>
                    <th style="border: 1px solid black; text-align: right;">'. formatCurrency($before_summary_total_product_customer_number) .'</th>
                    <th style="border: 1px solid black; text-align: right;">'. formatCurrency($before_summary_total_product_quantity_value) .'</th>
                    <th style="border: 1px solid black; text-align: right;">'. formatCurrency($before_summary_total_service_customer_number) .'</th>
                    <th style="border: 1px solid black; text-align: right;">'. formatCurrency($before_summary_total_service_quantity_value) .'</th>
                    <th style="border: 1px solid black; text-align: right;">'. formatCurrency($before_summary_total_customer_number) .'</th>
                    <th style="border: 1px solid black; text-align: right;">'. formatCurrency($before_summary_total_value) .'</th>
                </tr>
                <tr>
                    <th style="text-align: left">Tổng giao nhân viên</th>
                    <th style="border: 1px solid black; text-align: right;">'. formatCurrency($summary_corporate_product_customer_number) .'</th>
                    <th style="border: 1px solid black; text-align: right;">'. formatCurrency($summary_corporate_product_quantity_value) .'</th>
                    <th style="border: 1px solid black; text-align: right;">'. formatCurrency($summary_corporate_service_customer_number) .'</th>
                    <th style="border: 1px solid black; text-align: right;">'. formatCurrency($summary_corporate_service_quantity_value) .'</th>
                    <th style="border: 1px solid black; text-align: right;">'. formatCurrency($summary_external_product_customer_number) .'</th>
                    <th style="border: 1px solid black; text-align: right;">'. formatCurrency($summary_external_product_quantity_value) .'</th>
                    <th style="border: 1px solid black; text-align: right;">'. formatCurrency($summary_external_service_customer_number) .'</th>
                    <th style="border: 1px solid black; text-align: right;">'. formatCurrency($summary_external_service_quantity_value) .'</th>
                    <th style="border: 1px solid black; text-align: right;">'. formatCurrency($summary_total_product_customer_number) .'</th>
                    <th style="border: 1px solid black; text-align: right;">'. formatCurrency($summary_total_product_quantity_value) .'</th>
                    <th style="border: 1px solid black; text-align: right;">'. formatCurrency($summary_total_service_customer_number) .'</th>
                    <th style="border: 1px solid black; text-align: right;">'. formatCurrency($summary_total_service_quantity_value) .'</th>
                    <th style="border: 1px solid black; text-align: right;">'. formatCurrency($summary_total_customer_number) .'</th>
                    <th style="border: 1px solid black; text-align: right;">'. formatCurrency($summary_total_value) .'</th>
                </tr>
                </thead>
                <tbody>'
                .$data.
                '
                </tbody>
            </table>';
        } else if($type == 'total') {
            foreach ($object->data['employee'] as $indexEmplyee => $employee) {
                $rowspan = count($employee['province']);
                $provinces = collect($employee['province']);
                $provice_shift = $provinces->shift();
                $data = $data.'<tr>';
                $data = $data.'<td class="v-align-middle" style="border: 1px solid black; text-align: center;" rowspan="'.$rowspan.'">'.($indexEmplyee + 1).'</td>';
                $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" rowspan="'.$rowspan.'">'.$employee['employee_name'].'</td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;" rowspan="'.$rowspan.'">'.formatCurrency($employee['total_value']).'</td>';
                $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$provice_shift['name'].'</td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($provice_shift['total_value']).'</td>';
                $data = $data.'</tr>';
                foreach ($provinces as $province) {
                    $data = $data.'<tr>';
                    $data = $data.'<td class="v-align-middle" style="border: 1px solid black;">'.$province['name'].'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($province['total_value']).'</td>';
                    $data = $data.'</tr>';
                }
            }

            $result = '<table style="width: 100%; font-size: 14px;">
                <thead>
                <tr>
                    <th style="text-align: center; border: 1px solid black;">STT</th>
                    <th style="text-align: center; border: 1px solid black;">Nhân viên</th>
                    <th style="text-align: center; border: 1px solid black;">Tổng doanh thu</th>
                    <th style="text-align: center; border: 1px solid black;">Tỉnh/TP</th>
                    <th style="text-align: center; border: 1px solid black;">Doanh số theo tỉnh</th>
                </tr>
                <tr>
                    <td style="text-align: center; border: 1px solid black;"></td>
                    <td style="border: 1px solid black;"><b>'.$object->summary['name'].'</b></td>
                    <td style="text-align: center; border: 1px solid black;"><b>'.formatCurrency($object->summary['total_value']).'</b></td>
                    <td style="text-align: center; border: 1px solid black;"><b></b></td>
                    <td style="text-align: center; border: 1px solid black;"><b></b></td>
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
