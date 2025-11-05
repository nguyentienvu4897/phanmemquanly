<?php

namespace App\Model\Target;

use App\BaseModel;
use App\Employee;
use App\Model\Common\Department;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use stdClass;

class BusinessTargetCompany extends BaseModel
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

    public function department_group() {
        return $this->hasMany('App\Model\Target\BusinessTargetDepartmentGroup', 'business_target_company_id', 'id');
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
        $this->code = auth()->user()->info->company->code . "_CTKD_" . $this->year . '.' . generateCode(5, $this->id);
        $this->save();
    }

    public function canEdit() {
        return ($this->status == 1 || $this->status == 3) && $this->created_by == auth()->user()->id;
    }

    public static function searchByFilter($request) {
        $select = ['sd.id', 'sd.code', 'sd.year', 'sd.company_id', 'sd.created_by', 'sd.created_at', 'sd.status', 'sd.approved_by', 'sd.approved_time'];
        $result = self::from('business_target_companies as sd')
            ->with([
                'company',
                'approve_created' => withInfo(true),
                'employee_create' => withInfo(true),
            ]);

        if ($request->_type == 'for-approved') {
            $userId = Employee::withPermissionRole('Duyệt chỉ tiêu kinh doanh theo phòng ban', auth()->user()->info->company_id);
            $result->whereIn('status', [BusinessTargetCompany::CHO_DUYET])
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
            $result = $result->where('department_id', $request->department);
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

    public function syncDepartmentGroup($department_group) {
        BusinessTargetDepartmentDetail::where('business_target_company_id', $this->id)->delete();
        BusinessTargetDepartment::where('business_target_company_id', $this->id)->delete();
        BusinessTargetProvince::where('business_target_company_id', $this->id)->delete();
        BusinessTargetDepartmentGroup::where('business_target_company_id', $this->id)->delete();
        $departmentAry = Department::pluck('name', 'id')->toArray();
        foreach ($department_group as $dg) {
            $dgrObj = new BusinessTargetDepartmentGroup();
            $dgrObj->business_target_company_id = $this->id;
            $dgrObj->department_group_id = $dg['department_group_id'] ?? '';
            $dgrObj->department_group_name = $dg['department_group_name'] ?? '';
            $dgrObj->save();
            foreach ($dg['area_id'] as $id) {
                $arObj = new AreaGroup();
                $arObj->business_target_department_group_id = $dgrObj->id;
                $arObj->area_id = $id;
                $arObj->save();

            }
            foreach ($dg['province'] as $p) {
                $obj_provice = new BusinessTargetProvince();
                $obj_provice->business_target_company_id = $this->id;
                $obj_provice->business_target_department_group_id = $dgrObj->id;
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
                foreach ($p['department'] as $dp) {
                    $dObj = new BusinessTargetDepartment();
                    $dObj->business_target_company_id = $this->id;
                    $dObj->business_target_department_group_id = $dgrObj->id;
                    $dObj->business_target_province_id = $obj_provice->id;
                    $dObj->department_id = $dp['department_id'] ?? '';
                    $dObj->department_name = $departmentAry[$dp['department_id'] ?? ''] ?? '';
                    $dObj->corporate_product_customer_number = $dp['corporate_product_customer_number'] ?? null;
                    $dObj->corporate_product_quantity_value = $dp['corporate_product_quantity_value'] ?? null;
                    $dObj->corporate_service_customer_number = $dp['corporate_service_customer_number'] ?? null;
                    $dObj->corporate_service_quantity_value = $dp['corporate_service_quantity_value'] ?? null;
                    $dObj->external_product_customer_number = $dp['external_product_customer_number'] ?? null;
                    $dObj->external_product_quantity_value = $dp['external_product_quantity_value'] ?? null;
                    $dObj->external_service_customer_number = $dp['external_service_customer_number'] ?? null;
                    $dObj->external_service_quantity_value = $dp['external_service_quantity_value'] ?? null;
                    $dObj->save();
                    foreach ($dp['department_detail'] ?? [] as $detail) {
                        $detailObj = new BusinessTargetDepartmentDetail();
                        $detailObj->business_target_company_id = $this->id;
                        $detailObj->business_target_department_group_id = $dgrObj->id;
                        $detailObj->business_target_province_id = $obj_provice->id;
                        $detailObj->business_target_department_id = $dObj->id;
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
    }

    public function getGeneralTarget($request)
    {
        $json = new stdClass();
        $json->success = true;
        // Tạo mảng mới để lưu kết quả
        $newArrayDep = [];
        $newArrayDepProvince = [];
        $collection = collect($request->department_group);
        // $provinces = Province::query()->select('id', 'name')->where('status', 1)->get()->toArray();
        // $provinces_col = collect($provinces);
        // Lặp qua từng phần tử trong mảng $array['sales']
        $collection->each(function ($group) use (&$newArrayDep, &$newArrayDepProvince) {
                if ($group['province'] ?? '')  {
                    // Lấy data nhóm phòng ban
                    if (!isset($newArrayDep[$group['department_group_id']])) {
                        $newArrayDep[$group['department_group_id']] = [
                            'id' => $group['department_group_id'],
                            'name' => $group['department_group_name'] ?? '',
                            'corporate_product_customer_number' => 0,
                            "corporate_product_quantity_value" => 0,
                            "corporate_service_customer_number" => 0,
                            "corporate_service_quantity_value" => 0,
                            "external_product_customer_number" => 0,
                            "external_product_quantity_value" => 0,
                            "external_service_customer_number" => 0,
                            "external_service_quantity_value" => 0,
                        ];
                    }
                    // Lặp qua từng tỉnh
                    collect($group['province'])->each(function ($province) use (&$newArrayDep, &$newArrayDepProvince, $group) {
                        $provinceId = $province['province_id'] ?? '';
                        if ($provinceId) {
                            $provice_name = $province['province_name'];
                            // Kiểm tra xem tỉnh đã tồn tại trong mảng mới chưa
                            if (!isset($newArrayDepProvince[$provinceId])) {
                                $newArrayDepProvince[$provinceId] = [
                                    'id' => $provinceId,
                                    'name' => $provice_name ?? '',
                                    'department' => [],
                                    'corporate_product_customer_number' => 0,
                                    "corporate_product_quantity_value" => 0,
                                    "corporate_service_customer_number" => 0,
                                    "corporate_service_quantity_value" => 0,
                                    "external_product_customer_number" => 0,
                                    "external_product_quantity_value" => 0,
                                    "external_service_customer_number" => 0,
                                    "external_service_quantity_value" => 0,
                                    'before_corporate_product_customer_number' => 0,
                                    "before_corporate_product_quantity_value" => 0,
                                    "before_corporate_service_customer_number" => 0,
                                    "before_corporate_service_quantity_value" => 0,
                                    "before_external_product_customer_number" => 0,
                                    "before_external_product_quantity_value" => 0,
                                    "before_external_service_customer_number" => 0,
                                    "before_external_service_quantity_value" => 0,
                                ];
                            }

                            // Tính tổng
                            $corporate_product_customer_number = (int) $province['corporate_product_customer_number'] ?? 0;
                            $corporate_product_quantity_value = (int)$province['corporate_product_quantity_value'] ?? 0;
                            $corporate_service_customer_number = (int) $province['corporate_service_customer_number'] ?? 0;
                            $corporate_service_quantity_value = (int)$province['corporate_service_quantity_value'] ?? 0;
                            $external_product_customer_number = (int) $province['external_product_customer_number'] ?? 0;
                            $external_product_quantity_value = (int)$province['external_product_quantity_value'] ?? 0;
                            $external_service_customer_number = (int) $province['external_service_customer_number'] ?? 0;
                            $external_service_quantity_value = (int)$province['external_service_quantity_value'] ?? 0;
                            $newArrayDep[$group['department_group_id']]['corporate_product_customer_number'] += $corporate_product_customer_number;
                            $newArrayDep[$group['department_group_id']]['corporate_product_quantity_value'] += $corporate_product_quantity_value;
                            $newArrayDep[$group['department_group_id']]['corporate_service_customer_number'] += $corporate_service_customer_number;
                            $newArrayDep[$group['department_group_id']]['corporate_service_quantity_value'] += $corporate_service_quantity_value;
                            $newArrayDep[$group['department_group_id']]['external_product_customer_number'] += $external_product_customer_number;
                            $newArrayDep[$group['department_group_id']]['external_product_quantity_value'] += $external_product_quantity_value;
                            $newArrayDep[$group['department_group_id']]['external_service_customer_number'] += $external_service_customer_number;
                            $newArrayDep[$group['department_group_id']]['external_service_quantity_value'] += $external_service_quantity_value;

                            // Tổng tỉnh
                            $newArrayDepProvince[$provinceId]['corporate_product_customer_number'] += $corporate_product_customer_number;
                            $newArrayDepProvince[$provinceId]['corporate_product_quantity_value'] += $corporate_product_quantity_value;
                            $newArrayDepProvince[$provinceId]['corporate_service_customer_number'] += $corporate_service_customer_number;
                            $newArrayDepProvince[$provinceId]['corporate_service_quantity_value'] += $corporate_service_quantity_value;
                            $newArrayDepProvince[$provinceId]['external_product_customer_number'] += $external_product_customer_number;
                            $newArrayDepProvince[$provinceId]['external_product_quantity_value'] += $external_product_quantity_value;
                            $newArrayDepProvince[$provinceId]['external_service_customer_number'] += $external_service_customer_number;
                            $newArrayDepProvince[$provinceId]['external_service_quantity_value'] += $external_service_quantity_value;
                            $newArrayDepProvince[$provinceId]['before_corporate_product_customer_number'] = (int) $province['before_corporate_product_customer_number'] ?? 0;
                            $newArrayDepProvince[$provinceId]['before_corporate_product_quantity_value'] = (int) $province['before_corporate_product_quantity_value'] ?? 0;
                            $newArrayDepProvince[$provinceId]['before_corporate_service_customer_number'] = (int) $province['before_corporate_service_customer_number'] ?? 0;
                            $newArrayDepProvince[$provinceId]['before_corporate_service_quantity_value'] = (int) $province['before_corporate_service_quantity_value'] ?? 0;
                            $newArrayDepProvince[$provinceId]['before_external_product_customer_number'] = (int) $province['before_external_product_customer_number'] ?? 0;
                            $newArrayDepProvince[$provinceId]['before_external_product_quantity_value'] = (int) $province['before_external_product_quantity_value'] ?? 0;
                            $newArrayDepProvince[$provinceId]['before_external_service_customer_number'] = (int) $province['before_external_service_customer_number'] ?? 0;
                            $newArrayDepProvince[$provinceId]['before_external_service_quantity_value'] = (int) $province['before_external_service_quantity_value'] ?? 0;

                            // Kiểm tra xem nhóm phòng ban đã tồn tại trong mảng mới chưa
                            if (!isset($newArrayDepProvince[$provinceId]['department'][$group['department_group_id']])) {
                                $newArrayDepProvince[$provinceId]['department'][$group['department_group_id']] = [
                                    'id' => $group['department_group_id'],
                                    'name' => $group['department_group_name'] ?? '',
                                    'corporate_product_customer_number' => 0,
                                    "corporate_product_quantity_value" => 0,
                                    "corporate_service_customer_number" => 0,
                                    "corporate_service_quantity_value" => 0,
                                    "external_product_customer_number" => 0,
                                    "external_product_quantity_value" => 0,
                                    "external_service_customer_number" => 0,
                                    "external_service_quantity_value" => 0,
                                ];
                            }
                            // Tổng tỉnh theo khối
                            $newArrayDepProvince[$provinceId]['department'][$group['department_group_id']]['corporate_product_customer_number'] += $corporate_product_customer_number;
                            $newArrayDepProvince[$provinceId]['department'][$group['department_group_id']]['corporate_product_quantity_value'] += $corporate_product_quantity_value;
                            $newArrayDepProvince[$provinceId]['department'][$group['department_group_id']]['corporate_service_customer_number'] += $corporate_service_customer_number;
                            $newArrayDepProvince[$provinceId]['department'][$group['department_group_id']]['corporate_service_quantity_value'] += $corporate_service_quantity_value;
                            $newArrayDepProvince[$provinceId]['department'][$group['department_group_id']]['external_product_customer_number'] += $external_product_customer_number;
                            $newArrayDepProvince[$provinceId]['department'][$group['department_group_id']]['external_product_quantity_value'] += $external_product_quantity_value;
                            $newArrayDepProvince[$provinceId]['department'][$group['department_group_id']]['external_service_customer_number'] += $external_service_customer_number;
                            $newArrayDepProvince[$provinceId]['department'][$group['department_group_id']]['external_service_quantity_value'] += $external_service_quantity_value;
                        }
                    });
                }
        });
        $newArrayDep = array_values($newArrayDep);
        $newArrayDepProvince = array_values($newArrayDepProvince);
        foreach ($newArrayDepProvince  as $key => $val) {
            $newArrayDepProvince[$key]['department'] = array_values($val['department']);
        }
        $summary = [];
        $corporate_product_customer_number = 0;
        $corporate_product_quantity_value = 0;
        $corporate_service_customer_number = 0;
        $corporate_service_quantity_value = 0;
        $external_product_customer_number = 0;
        $external_product_quantity_value = 0;
        $external_service_customer_number = 0;
        $external_service_quantity_value = 0;

        foreach ($newArrayDep as $ary) {
            $corporate_product_customer_number += $ary['corporate_product_customer_number'];
            $corporate_product_quantity_value += $ary['corporate_product_quantity_value'];
            $corporate_service_customer_number += $ary['corporate_service_customer_number'];
            $corporate_service_quantity_value += $ary['corporate_service_quantity_value'];
            $external_product_customer_number += $ary['external_product_customer_number'];
            $external_product_quantity_value += $ary['external_product_quantity_value'];
            $external_service_customer_number += $ary['external_service_customer_number'];
            $external_service_quantity_value += $ary['external_service_quantity_value'];

        }
        $summary['corporate_product_customer_number'] = $corporate_product_customer_number;
        $summary['corporate_product_quantity_value'] = $corporate_product_quantity_value;
        $summary['corporate_service_customer_number'] = $corporate_service_customer_number;
        $summary['corporate_service_quantity_value'] = $corporate_service_quantity_value;
        $summary['corporate_product_customer_number'] = $corporate_product_customer_number;
        $summary['corporate_product_quantity_value'] = $corporate_product_quantity_value;
        $summary['corporate_service_customer_number'] = $corporate_service_customer_number;
        $summary['corporate_service_quantity_value'] = $corporate_service_quantity_value;

        $json->data['department'] = $newArrayDep;
        $json->data['province'] = $newArrayDepProvince;
        $json->summary = $summary;

        return $json;
    }

    public static function getDataForEdit($id) {
        $object = self::where('id', $id)
            ->with([
                'department_group' => function($q) {
                    $q->select(['*', 'department_group_name as name'])
                    ->with(['province' => function ($q1) {
                        $q1->select(['business_target_provinces.*', 'province_name as name', 'provinces.area_id'])
                            ->from('business_target_provinces')
                            ->join('provinces', 'provinces.id', '=', 'business_target_provinces.province_id')
                        ->with(['department' => function ($q2) {
                            $q2->select(['*', 'department_name as name'])
                            ->with(['department_detail']);
                        }]);
                    },
                  ]);
                }
            ])
            ->first();
        $department_group = $object->department_group;
        $group_id = [];
        foreach ($department_group as $dg) {
            $group_id[] = $dg->department_group_id;
            $area_id = AreaGroup::where('business_target_department_group_id', $dg->id)->pluck('area_id')->toArray();
            $dg->area_id = $area_id;
            $department = Department::select(['*', 'id as department_id'])
                ->where('group_id', $dg->department_group_id)
                ->get()
                ->toArray();
            $dg->department = $department;
            $dg->departmentProvince = [];
        }
        $object->group_id = $group_id;
		return $object;
    }

    public static function beforeYearData($year, $department_group_id) {
        return self::where('c.year', $year)
                        ->where('dg.department_group_id', $department_group_id)
                        ->where('status', 3)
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
            $data = $data.'<td style="border: 1px solid black">'.($object->company->name ?? '').'</td>';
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
                    <td style="text-align: center; border: 1px solid black; width: 230px"><b>Công ty</b></td>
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
        $result['NGAY_LAP'] = Carbon::parse($object->created_at)->format('d/m/Y');
        $result['CHI_TIET'] = (new BusinessTargetCompany())->getProductTableAttribute($object, $type);

        return $result;
    }

    public function getProductTableAttribute($object, $type) {
        $data = '';
        if ($type == 'detail') {
            $result = '';
            foreach ($object->department_group as $department_group) {
                $result_ = '';
                $data_detail = '';

                $summary_corporate_product_customer_number = collect($department_group->department)->reduce(function ($acc, $cur) use ($department_group) {
                    return $acc + $this->calculartor($cur['id'], 'corporate_product_customer_number', $department_group['province']);
                }, 0);
                $summary_corporate_product_quantity_value = collect($department_group->department)->reduce(function ($acc, $cur) use ($department_group) {
                    return $acc + $this->calculartor($cur['id'], 'corporate_product_quantity_value', $department_group['province']);
                }, 0);
                $summary_corporate_service_customer_number = collect($department_group->department)->reduce(function ($acc, $cur) use ($department_group) {
                    return $acc + $this->calculartor($cur['id'], 'corporate_service_customer_number', $department_group['province']);
                }, 0);
                $summary_corporate_service_quantity_value = collect($department_group->department)->reduce(function ($acc, $cur) use ($department_group) {
                    return $acc + $this->calculartor($cur['id'], 'corporate_service_quantity_value', $department_group['province']);
                }, 0);
                $summary_external_product_customer_number = collect($department_group->department)->reduce(function ($acc, $cur) use ($department_group) {
                    return $acc + $this->calculartor($cur['id'], 'external_product_customer_number', $department_group['province']);
                }, 0);
                $summary_external_product_quantity_value = collect($department_group->department)->reduce(function ($acc, $cur) use ($department_group) {
                    return $acc + $this->calculartor($cur['id'], 'external_product_quantity_value', $department_group['province']);
                }, 0);
                $summary_external_service_customer_number = collect($department_group->department)->reduce(function ($acc, $cur) use ($department_group) {
                    return $acc + $this->calculartor($cur['id'], 'external_service_customer_number', $department_group['province']);
                }, 0);
                $summary_external_service_quantity_value = collect($department_group->department)->reduce(function ($acc, $cur) use ($department_group) {
                    return $acc + $this->calculartor($cur['id'], 'external_service_quantity_value', $department_group['province']);
                }, 0);
                $summary_total_product_customer_number = $summary_corporate_product_customer_number + $summary_external_product_customer_number;
                $summary_total_product_quantity_value = $summary_corporate_product_quantity_value + $summary_external_product_quantity_value;
                $summary_total_service_customer_number = $summary_corporate_service_customer_number + $summary_external_service_customer_number;
                $summary_total_service_quantity_value = $summary_corporate_service_quantity_value + $summary_external_service_quantity_value;
                $summary_total_customer_number = $summary_total_product_customer_number + $summary_total_service_customer_number;
                $summary_total_value = $summary_total_product_quantity_value + $summary_total_service_quantity_value;

                $department_province = [];
                foreach ($department_group['province'] as $province) {
                    foreach ($province['department'] as $department) {
                        if (!empty($department['department_id']) && !empty($department['department_name'])) {
                            $departmentId = $department['department_id'];
                            $departmentName = $department['department_name'];
                            $found = false;

                            foreach ($department_province as &$existingDepartment) {
                                if ($existingDepartment['id'] == $departmentId && $existingDepartment['name'] == $departmentName) {
                                    $found = true;
                                    break;
                                }
                            }

                            if (!$found) {
                                $department_province[] = [
                                    'id' => $departmentId,
                                    'name' => $departmentName,
                                ];
                            }
                        }
                    }
                }

                foreach ($department_province as $department) {
                    $department_corporate_product_customer_number = $this->calculartor($department['id'], 'corporate_product_customer_number', $department_group['province']);
                    $department_corporate_product_quantity_value = $this->calculartor($department['id'], 'corporate_product_quantity_value', $department_group['province']);
                    $department_corporate_service_customer_number = $this->calculartor($department['id'], 'corporate_service_customer_number', $department_group['province']);
                    $department_corporate_service_quantity_value = $this->calculartor($department['id'], 'corporate_service_quantity_value', $department_group['province']);
                    $department_external_product_customer_number = $this->calculartor($department['id'], 'external_product_customer_number', $department_group['province']);
                    $department_external_product_quantity_value = $this->calculartor($department['id'], 'external_product_quantity_value', $department_group['province']);
                    $department_external_service_customer_number = $this->calculartor($department['id'], 'external_service_customer_number', $department_group['province']);
                    $department_external_service_quantity_value = $this->calculartor($department['id'], 'external_service_quantity_value', $department_group['province']);
                    $department_total_product_customer_number = $department_corporate_product_customer_number + $department_external_product_customer_number;
                    $department_total_product_quantity_value = $department_corporate_product_quantity_value + $department_external_product_quantity_value;
                    $department_total_service_customer_number = $department_corporate_service_customer_number + $department_external_service_customer_number;
                    $department_total_service_quantity_value = $department_corporate_service_quantity_value + $department_external_service_quantity_value;
                    $department_total_customer_number = $department_total_product_customer_number + $department_total_service_customer_number;
                    $department_total_value = $department_total_product_quantity_value + $department_total_service_quantity_value;
                    $data_detail = $data_detail.'<tr>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="border: 1px solid black;"></td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="border: 1px solid black;" colspan="2">'.$department['name'].'</td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($department_corporate_product_customer_number).'</td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($department_corporate_product_quantity_value).'</td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($department_corporate_service_customer_number).'</td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($department_corporate_service_quantity_value).'</td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($department_external_product_customer_number).'</td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($department_external_product_quantity_value).'</td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($department_external_service_customer_number).'</td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($department_external_service_quantity_value).'</td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($department_total_product_customer_number).'</td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($department_total_product_quantity_value).'</td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($department_total_service_customer_number).'</td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($department_total_service_quantity_value).'</td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($department_total_customer_number).'</td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($department_total_value).'</td>';
                    $data_detail = $data_detail.'</tr>';
                }
                foreach ($department_group['province'] as $indexProvince => $province) {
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

                    $data_detail = $data_detail.'<tr>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="border: 1px solid black; text-align: center;" rowspan="'.(count($province['department']) + 2).'">'.($indexProvince + 1).'</td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="border: 1px solid black;" rowspan="'.(count($province['department']) + 2).'">'.$province['name'].'</td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="border: 1px solid black;">Năm trước</td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($before_province_corporate_product_customer_number).'</td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($before_province_corporate_product_quantity_value).'</td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($before_province_corporate_service_customer_number).'</td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($before_province_corporate_service_quantity_value).'</td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($before_province_external_product_customer_number).'</td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($before_province_external_product_quantity_value).'</td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($before_province_external_service_customer_number).'</td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($before_province_external_service_quantity_value).'</td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($before_province_total_product_customer_number).'</td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($before_province_total_product_quantity_value).'</td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($before_province_total_service_customer_number).'</td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($before_province_total_service_quantity_value).'</td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($before_province_total_customer_number).'</td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($before_province_total_value).'</td>';
                    $data_detail = $data_detail.'</tr>';
                    $data_detail = $data_detail.'<tr>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="border: 1px solid black;"><b>Tổng cộng</b></td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($province_corporate_product_customer_number).'</b></td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($province_corporate_product_quantity_value).'</b></td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($province_corporate_service_customer_number).'</b></td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($province_corporate_service_quantity_value).'</b></td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($province_external_product_customer_number).'</b></td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($province_external_product_quantity_value).'</b></td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($province_external_service_customer_number).'</b></td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($province_external_service_quantity_value).'</b></td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($province_total_product_customer_number).'</b></td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($province_total_product_quantity_value).'</b></td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($province_total_service_customer_number).'</b></td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($province_total_service_quantity_value).'</b></td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($province_total_customer_number).'</b></td>';
                    $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($province_total_value).'</b></td>';
                    $data_detail = $data_detail.'</tr>';
                    foreach ($province['department'] as $department) {
                        $department_corporate_product_customer_number = $department['corporate_product_customer_number'] ?? 0;
                        $department_corporate_product_quantity_value = $department['corporate_product_quantity_value'] ?? 0;
                        $department_corporate_service_customer_number = $department['corporate_service_customer_number'] ?? 0;
                        $department_corporate_service_quantity_value = $department['corporate_service_quantity_value'] ?? 0;
                        $department_external_product_customer_number = $department['external_product_customer_number'] ?? 0;
                        $department_external_product_quantity_value = $department['external_product_quantity_value'] ?? 0;
                        $department_external_service_customer_number = $department['external_service_customer_number'] ?? 0;
                        $department_external_service_quantity_value = $department['external_service_quantity_value'] ?? 0;
                        $department_total_product_customer_number = $department_corporate_product_customer_number + $department_external_product_customer_number;
                        $department_total_product_quantity_value = $department_corporate_product_quantity_value + $department_external_product_quantity_value;
                        $department_total_service_customer_number = $department_corporate_service_customer_number + $department_external_service_customer_number;
                        $department_total_service_quantity_value = $department_corporate_service_quantity_value + $department_external_service_quantity_value;
                        $department_total_customer_number = $department_total_product_customer_number + $department_total_service_customer_number;
                        $department_total_value = $department_total_product_quantity_value + $department_total_service_quantity_value;
                        $data_detail = $data_detail.'<tr>';
                        $data_detail = $data_detail.'<td class="v-align-middle" style="border: 1px solid black;">'.$department['name'].'</td>';
                        $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($department_corporate_product_customer_number).'</td>';
                        $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($department_corporate_product_quantity_value).'</td>';
                        $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($department_corporate_service_customer_number).'</td>';
                        $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($department_corporate_service_quantity_value).'</td>';
                        $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($department_external_product_customer_number).'</td>';
                        $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($department_external_product_quantity_value).'</td>';
                        $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($department_external_service_customer_number).'</td>';
                        $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($department_external_service_quantity_value).'</td>';
                        $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($department_total_product_customer_number).'</td>';
                        $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($department_total_product_quantity_value).'</td>';
                        $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($department_total_service_customer_number).'</td>';
                        $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($department_total_service_quantity_value).'</td>';
                        $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($department_total_customer_number).'</td>';
                        $data_detail = $data_detail.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($department_total_value).'</td>';
                        $data_detail = $data_detail.'</tr>';
                    }
                }

                $result_ .= '<div><b>'.$department_group['department_group_name'].'</b></div><br>';
                $result_ .= '<table style="width: 100%; font-size: 12px;">
                    <thead>
                    <tr>
                        <th style="text-align: center; border: 1px solid black;" rowspan="3">STT</th>
                        <th style="text-align: center; border: 1px solid black;" rowspan="3">Tỉnh/TP</th>
                        <th style="text-align: center; border: 1px solid black;" rowspan="3">Phòng phụ trách</th>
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
                        <th></th>
                        <th colspan="2" style="text-align: left">Tổng cộng</th>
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
                    .$data_detail.
                    '
                    </tbody>
                </table>';
            }
            if (count($object->department_group) > 0) {
                $result .= $result_.'<br><div class="page-break active"></div>';
            } else {
                $result .= $result_;
            }
        } else if($type == 'total') {
            foreach ($object->data['department'] as $department) {
                $department_corporate_product_customer_number = $department['corporate_product_customer_number'] ?? 0;
                $department_corporate_product_quantity_value = $department['corporate_product_quantity_value'] ?? 0;
                $department_corporate_service_customer_number = $department['corporate_service_customer_number'] ?? 0;
                $department_corporate_service_quantity_value = $department['corporate_service_quantity_value'] ?? 0;
                $department_external_product_customer_number = $department['external_product_customer_number'] ?? 0;
                $department_external_product_quantity_value = $department['external_product_quantity_value'] ?? 0;
                $department_external_service_customer_number = $department['external_service_customer_number'] ?? 0;
                $department_external_service_quantity_value = $department['external_service_quantity_value'] ?? 0;
                $department_total_product_customer_number = $department_corporate_product_customer_number + $department_external_product_customer_number;
                $department_total_product_quantity_value = $department_corporate_product_quantity_value + $department_external_product_quantity_value;
                $department_total_service_customer_number = $department_corporate_service_customer_number + $department_external_service_customer_number;
                $department_total_service_quantity_value = $department_corporate_service_quantity_value + $department_external_service_quantity_value;
                $department_total_customer_number = $department_total_product_customer_number + $department_total_service_customer_number;
                $department_total_value = $department_total_product_quantity_value + $department_total_service_quantity_value;
                $data = $data.'<tr>';
                $data = $data.'<td class="v-align-middle" style="border: 1px solid black;"><b></b></td>';
                $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" colspan="2"><b>'.$department['name'].'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($department_corporate_product_customer_number).'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($department_corporate_product_quantity_value).'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($department_corporate_service_customer_number).'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($department_corporate_service_quantity_value).'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($department_external_product_customer_number).'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($department_external_product_quantity_value).'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($department_external_service_customer_number).'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($department_external_service_quantity_value).'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($department_total_product_customer_number).'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($department_total_product_quantity_value).'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($department_total_service_customer_number).'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($department_total_service_quantity_value).'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($department_total_customer_number).'</b></td>';
                $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;"><b>'.formatCurrency($department_total_value).'</b></td>';
                $data = $data.'</tr>';
            }
            foreach ($object->data['province'] as $indexProvince => $province) {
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
                $data = $data.'<td class="v-align-middle" style="border: 1px solid black; text-align: center;" rowspan="'.(count($province['department']) + 2).'">'.($indexProvince + 1).'</td>';
                $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" rowspan="'.(count($province['department']) + 2).'">'.$province['name'].'</td>';
                $data = $data.'<td class="v-align-middle" style="border: 1px solid black;">Năm trước</td>';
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
                $data = $data.'<td class="v-align-middle" style="border: 1px solid black;"><b>Tổng cộng</b></td>';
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
                foreach ($province['department'] as $department) {
                    $department_corporate_product_customer_number = $department['corporate_product_customer_number'] ?? 0;
                    $department_corporate_product_quantity_value = $department['corporate_product_quantity_value'] ?? 0;
                    $department_corporate_service_customer_number = $department['corporate_service_customer_number'] ?? 0;
                    $department_corporate_service_quantity_value = $department['corporate_service_quantity_value'] ?? 0;
                    $department_external_product_customer_number = $department['external_product_customer_number'] ?? 0;
                    $department_external_product_quantity_value = $department['external_product_quantity_value'] ?? 0;
                    $department_external_service_customer_number = $department['external_service_customer_number'] ?? 0;
                    $department_external_service_quantity_value = $department['external_service_quantity_value'] ?? 0;
                    $department_total_product_customer_number = $department_corporate_product_customer_number + $department_external_product_customer_number;
                    $department_total_product_quantity_value = $department_corporate_product_quantity_value + $department_external_product_quantity_value;
                    $department_total_service_customer_number = $department_corporate_service_customer_number + $department_external_service_customer_number;
                    $department_total_service_quantity_value = $department_corporate_service_quantity_value + $department_external_service_quantity_value;
                    $department_total_customer_number = $department_total_product_customer_number + $department_total_service_customer_number;
                    $department_total_value = $department_total_product_quantity_value + $department_total_service_quantity_value;
                    $data = $data.'<tr>';
                    $data = $data.'<td class="v-align-middle" style="border: 1px solid black;">'.$department['name'].'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($department_corporate_product_customer_number).'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($department_corporate_product_quantity_value).'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($department_corporate_service_customer_number).'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($department_corporate_service_quantity_value).'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($department_external_product_customer_number).'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($department_external_product_quantity_value).'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($department_external_service_customer_number).'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($department_external_service_quantity_value).'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($department_total_product_customer_number).'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($department_total_product_quantity_value).'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($department_total_service_customer_number).'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($department_total_service_quantity_value).'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($department_total_customer_number).'</td>';
                    $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($department_total_value).'</td>';
                    $data = $data.'</tr>';
                }
            }

            $summary_corporate_product_customer_number = isset($object->summary['corporate_product_customer_number']) ? ($object->summary['corporate_product_customer_number']) : 0;
            $summary_corporate_product_quantity_value = isset($object->summary['corporate_product_quantity_value']) ? ($object->summary['corporate_product_quantity_value']) : 0;
            $summary_corporate_service_customer_number = isset($object->summary['corporate_service_customer_number']) ? ($object->summary['corporate_service_customer_number']) : 0;
            $summary_corporate_service_quantity_value = isset($object->summary['corporate_service_quantity_value']) ? ($object->summary['corporate_service_quantity_value']) : 0;
            $summary_external_product_customer_number = isset($object->summary['external_product_customer_number']) ? ($object->summary['external_product_customer_number']) : 0;
            $summary_external_product_quantity_value = isset($object->summary['external_product_quantity_value']) ? ($object->summary['external_product_quantity_value']) : 0;
            $summary_external_service_customer_number = isset($object->summary['external_service_customer_number']) ? ($object->summary['external_service_customer_number']) : 0;
            $summary_external_service_quantity_value = isset($object->summary['external_service_quantity_value']) ? ($object->summary['external_service_quantity_value']) : 0;
            $summary_total_product_customer_number = isset($object->summary['total_product_customer_number']) ? ($object->summary['total_product_customer_number']) : 0;
            $summary_total_product_quantity_value = isset($object->summary['total_product_quantity_value']) ? ($object->summary['total_product_quantity_value']) : 0;
            $summary_total_service_customer_number = isset($object->summary['total_service_customer_number']) ? ($object->summary['total_service_customer_number']) : 0;
            $summary_total_service_quantity_value = isset($object->summary['total_service_quantity_value']) ? ($object->summary['total_service_quantity_value']) : 0;
            $summary_total_customer_number = $summary_total_product_customer_number + $summary_total_service_customer_number;
            $summary_total_value = $summary_total_product_quantity_value + $summary_total_service_quantity_value;
            $result = '<table style="width: 100%; font-size: 12px;">
                <thead>
                <tr>
                    <th style="text-align: center; border: 1px solid black;" rowspan="3">STT</th>
                    <th style="text-align: center; border: 1px solid black;" rowspan="3">Tỉnh/TP</th>
                    <th style="text-align: center; border: 1px solid black;" rowspan="3">Khối</th>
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
                    <th></th>
                    <th colspan="2" style="text-align: left">Tổng cộng</th>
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
        }

        return $result;
    }

    public function calculartor($id, $typeName, $provinces) {
        $number = 0;
        // Duyệt qua mảng dữ liệu ban đầu
        foreach ($provinces as $item) {
            foreach ($item['department'] as $department) {
                if ($department['department_id'] == $id) {
                    $number += $department[$typeName];
                }
            }
        }

        return $number;
    }
}
