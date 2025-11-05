<?php

namespace App\Model\Division\Employee;

use App\BaseModel;
use App\Employee;
use App\Model\Common\EmployeeInfo;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\Province;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DivisionMarketDepartmentEmployee extends BaseModel
{
    protected $guarded = [];
    public static function boot()
    {
        parent::boot();

        self::created(function ($model) {
            if (auth()->user()) {
                $model->company_id = auth()->user()->info->company_id;
                $model->part_id = auth()->user()->info->part_id;
                $model->department_id = auth()->user()->info->department_id;
                $model->created_by = auth()->user()->id;
                $model->save();
            }
        });
    } 

	public const DANG_TAO = 1;
	public const DA_DUYET = 2;
    public const CHO_DUYET = 3;
	public const DA_HUY = 5;

    public CONST STATUSES = [
        [
            'id' => 1,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => 2,
            'name' => 'Đã duyệt',
            'type' => 'success'
        ],
        [
            'id' => 3,
            'name' => 'Chờ duyệt',
            'type' => 'warning'
        ],
        [
            'id' => 5,
            'name' => 'Hủy',
            'type' => 'danger'
        ],
    ];

    public function employees() {
        return $this->hasMany(DivisionMarketEmployee::class, 'parent_id');
    }

    /**
     * @return BelongsTo
     */
    public function approve_created()
    {
        return $this->belongsTo('App\Employee', 'approved_by', 'id');
    }


    public function department()
    {
        return $this->belongsTo('App\Model\Common\Department', 'division_department_id');
    }

    public function canApprove() {
        if ($this->status == 3 && Auth::user()->can('Duyệt phiếu phân chia thị trường theo nhân viên')) return true;
        if ($this->status == 3 && auth()->user()->hasRole('Super Admin')) return true;
        return false;
    }

    public function generateCode() {
        $this->code = auth()->user()->info->company->code . "_PCTTNV_" . generateCode(5, $this->id);
        $this->save();
    }

    public function canEdit() {
        return ($this->status == 1 || $this->status == 2) && auth()->user()->can('Tạo thị trường theo nhân viên') && Auth::user()->info->company_id == $this->company_id;
    }

    public static function searchByFilter($request) {
        $result = self::query()
            ->with([
                'employee_create' => withInfo(true),
                'department'
            ]);

        $logged_user = auth()->user();
        if ($request->_type == 'for-approved') {
            $result->where('status', self::CHO_DUYET)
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
            if ($logged_user->hasPermissionTo('Xem phân chia thị trường nhân viên theo tổng công ty')) {
            } else if ($logged_user->hasPermissionTo('Xem phân chia thị trường nhân viên theo công ty')) {
                $result->where('company_id', $logged_user->info->company_id);
            } else if ($logged_user->hasPermissionTo('Xem phân chia thị trường nhân viên theo phòng ban')) {
                $department_ids = EmployeeManageDepartment::where('employee_id', $logged_user->id)
                    ->where('company_id', $logged_user->info->company_id)
                    ->pluck('department_id')->toArray();
                // $result->where(function ($q) use ($request, $department_ids) {
                //         $q->whereHas('employee_create.info', function ($q) use ($request, $department_ids) {
                //             $q->whereIn('department_id', $department_ids);
                //         });
                //     });
                $result->whereIn('department_id', $department_ids);
            } else {
                $result->where('created_by', $logged_user->id);
            }
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%' . $request->code . '%');
        }

        if ($request->status) {
            $result = $result->where('status', $request->status);
        }


        if (!empty($request->company_id)) {
            $result = $result->where('company_id', $request->company_id);
        }

        if (!empty($request->department)) {
            $result = $result->where('division_department_id', $request->department);
        }

        if (!empty($request->province_id)) {
            $result = $result->whereHas('employees.provinces', function ($q) use ($request) {
                $q->where('province_id', $request->province_id);
            });
        }


        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        return $result->orderBy('created_at', 'desc');
    }

    public function canView() {
        if (Auth::user()->hasRole('Super Admin')) return true;
        if ($this->created_by == Auth::user()->id) return true;
        if (Auth::user()->id == $this->approved_by) return true;
        if (Auth::user()->can('Xem phân chia thị trường nhân viên theo tổng công ty')) return true;
        if (Auth::user()->can('Xem phân chia thị trường nhân viên theo công ty') && Auth::user()->info->company_id == $this->company_id) return true;
        return false;
    }

    public function synEmployees($employees) {
        DivisionMarketEmployee::where('parent_id', $this->id)->delete();
        DivisionMarketEmployeeProvince::where('division_market_department_employee_id', $this->id)->delete();
        DivisionMarketEmployeeProvinceVehicle::where('division_market_department_employee_id', $this->id)->delete();
        foreach ($employees as $e) {
            $info = Employee::join('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
                ->leftJoin('departments', 'employee_infos.department_id', '=', 'departments.id')
                ->select(['employees.id as employee_id','employee_infos.code', 'employee_infos.fullname as name', 'departments.code as department_code', 'employee_infos.part_id', 'employee_infos.department_id', 'employee_infos.company_id'])
                ->where('employees.status', 1)
                ->where('employees.id', $e['employee_id'])
                ->first();
            $emp = new DivisionMarketEmployee();
            $emp->parent_id = $this->id;
            $emp->employee_id = $e['employee_id'];
            $emp->fullname = (object_get($info, 'department_code') || object_get($info, 'name'))  ? object_get($info, 'department_code') . ' - ' . object_get($info, 'name') : '';
            $emp->save();
            foreach ($e['provinces'] as $p) {
                $province = Province::find($p['province_id']);
                $obj_provice = new DivisionMarketEmployeeProvince();
                $obj_provice->parent_id = $emp->id;
                $obj_provice->division_market_department_employee_id = $this->id;
                $obj_provice->province_id = $p['province_id'] ?? '';
                $obj_provice->province_name = object_get($province, 'name');
                $obj_provice->in_charge = $p['in_charge'] ?? null;
                $obj_provice->vehicleManufacts = json_encode($p['vehicleManufacts'] ?? []);
                $obj_provice->is_all_vehicle = $p['is_all_vehicle'] ?? 0;
                $obj_provice->save();
                if (!$p['in_charge']) {
                    foreach (($p['vehicle_manufact_ids'] ?? []) as $v) {
                        $obj_vehicle = new DivisionMarketEmployeeProvinceVehicle();
                        $obj_vehicle->parent_id = $obj_provice->id;
                        $obj_vehicle->division_market_department_employee_id = $this->id;
                        $obj_vehicle->division_market_employee_id = $emp->id;
                        $obj_vehicle->vehicle_manufact_id = $v;
                        $obj_vehicle->save();
                    }
                }
            }
        }
    }


    public static function getDataForEdit($id) {
        $object = self::where('id', $id)
            ->with([
                'employees' => function ($qe) {
                    $qe->select(['division_market_employees.*', 'division_market_employees.fullname as name'])
                        ->where('division_market_employees.fullname', '!=', '')
                        ->with([
                        'provinces' => function($q) {
                            $q->with([
                                'province',
                                'vehicles' => function ($q) {
                                    $q->with('vehicle');
                                }
                            ]);
                        }
                    ]);
                }
            ])
            ->first();

        $existingEmployeeIds = $object->employees->pluck('employee_id')->toArray();

        $employees = Employee::leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
                ->leftJoin('departments', 'employee_infos.department_id', '=', 'departments.id')
                ->select(['employees.id as employee_id','employee_infos.code', DB::raw('CONCAT(departments.code, " - ", employee_infos.fullname) as name'), 'departments.code as department_code', 'employee_infos.part_id', 'employee_infos.department_id', 'employee_infos.company_id'])
                ->where('employees.status', 1)
                ->where('departments.id', $object->division_department_id)
                ->get();

        $newEmployees = $employees->whereNotIn('employee_id', $existingEmployeeIds)->map(function ($e) {
                return new \App\Model\Division\Employee\DivisionMarketEmployee([
                    'employee_id' => $e->employee_id,
                    'fullname' => $e->name,
                    'name' => $e->name,
                    'provinces' => collect([]) // Tạo Collection rỗng
                ]);
            });

        // Cập nhật danh sách employees
        $object->setRelation('employees', $object->employees->concat($newEmployees));
        foreach ($object->employees ?? [] as $e) {
            foreach ($e->provinces ?? [] as $p) {
                $vehicle_manufact_ids = [];
                $vehicle_manufact_name = [];
                $p->vehicleManufacts = json_decode($p->vehicleManufacts, true);
                if (object_get($p, 'vehicles')) {
                    foreach (object_get($p, 'vehicles') as $v) {
                        $vehicle_manufact_ids[] = $v->vehicle_manufact_id;
                        $vehicle_manufact_name[] = $v->vehicle->name;
                    }
                }
                $p->vehicle_manufact_ids =  $vehicle_manufact_ids;
                $p->vehicle_manufact_name =  implode(', ', $vehicle_manufact_name);
            }
        }
        return $object;
    }

    public static function getDataForShow($id) {
        $object = self::where('id', $id)
            ->with([
                'employees' => function ($qe) {
                    $qe->select(['division_market_employees.*', 'division_market_employees.fullname as name'])
                        ->where('division_market_employees.fullname', '!=', '')
                        ->with([
                        'provinces' => function($q) {
                            $q->with([
                                'province',
                                'vehicles' => function ($q) {
                                    $q->with('vehicle');
                                }
                            ]);
                        }
                    ]);
                }
            ])
            ->first();

        foreach ($object->employees ?? [] as $e) {
            foreach ($e->provinces ?? [] as $p) {
                $vehicle_manufact_ids = [];
                $vehicle_manufact_name = [];
                $p->vehicleManufacts = json_decode($p->vehicleManufacts, true);
                if (object_get($p, 'vehicles')) {
                    foreach (object_get($p, 'vehicles') as $v) {
                        $vehicle_manufact_ids[] = $v->vehicle_manufact_id;
                        $vehicle_manufact_name[] = $v->vehicle->name;
                    }
                }
                $p->vehicle_manufact_ids =  $vehicle_manufact_ids;
                $p->vehicle_manufact_name =  implode(', ', $vehicle_manufact_name);
            }
        }
        return $object;
    }

    public static function getPrintDataAttribute($object) {
        $result = [];
        $result['HEADER'] = auth()->user()->info->company->header;
        $result['SO_PHIEU'] = $object->code;
        $result['GHI_CHU'] = $object->note;
        $result['PHONG_BAN'] = $object->department->name;
        $result['NGAY_LAP'] = Carbon::parse($object->created_at)->format('d/m/Y');
        $result['CHI_TIET'] = self::getProductTableAttribute($object);

        return $result;
    }

    public static function getProductTableAttribute($object) {
        $data = '';
        $employees = $object->employees;

        foreach ($employees as $index => $e) {
            $rowspan = count($e->provinces) + 1;
            $data = $data.'<tr>';
            $data = $data.'<td style="vertical-align: center;text-align: center" rowspan="' . $rowspan . '" >'.($index + 1).'</td>';
            $data = $data.'<td style="vertical-align: center;border: 1px solid black;text-align: left;word-wrap: break-word;"   rowspan="' . $rowspan . '">'.(str_replace('&', ' &amp; ', $e->name)).'</td>';
            if (count($e->provinces) > 0) {
                $data = $data.'<td colspan="3" style="border: none; padding: 0 !important;"></td>'; 
            } else {
                $data = $data.'<td style="vertical-align: center;border: 1px solid black;text-align: left;word-wrap: break-word"></td>';
                $data = $data.'<td style="vertical-align: center;border: 1px solid black;text-align: center;"></td>';
                $data = $data.'<td></td>';
            }          
            $data = $data.'</tr>';
            if (count($e->provinces) > 0) {
                foreach ($e->provinces as $p) {
                    $data = $data.'<tr>';
                    $data = $data.'<td style="vertical-align: center;border: 1px solid black;text-align: left;word-wrap: break-word">'.($p->province_name).'</td>';
                    $data = $data.'<td style="vertical-align: center;border: 1px solid black;text-align: center;"><input type="checkbox" disabled="disabled"' . ($p->in_charge == 1 ? 'checked' : '') . '></td>';
                    $data = $data.'<td>'.$p->vehicle_manufact_name.'</td>';
                    $data = $data.'</tr>';
                }
            }
            
        }
        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="vertical-align: center;text-align: center; border: 1px solid black;width: 100px;"><b>STT</b></td>
                    <td style="vertical-align: center;border: 1px solid black;text-align: center; width: 250px;word-wrap: break-word"><b>Nhân viên</b></td>
                    <td style="vertical-align: center;border: 1px solid black;text-align: center; width: 200px;word-wrap: break-word"><b>Tỉnh/TP</b></td>
                    <td style="vertical-align: center;border: 1px solid black;text-align: center; width: 100px;word-wrap: break-word"><b>Phụ trách tất cả các hãng</b></td>
                    <td style="vertical-align: center;border: 1px solid black;text-align: center;word-wrap: break-word"><b>Hãng xe phụ trách</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';
        return $result;
    }

    public static function getExcelDataAttribute($object) {
        $result = [];
        $result['HEADER'] = auth()->user()->info->company->header;
        $result['SO_PHIEU'] = $object->code;
        $result['GHI_CHU'] = $object->note;
        $result['PHONG_BAN'] = $object->department->name;
        $result['NGAY_LAP'] = Carbon::parse($object->created_at)->format('d/m/Y');
        $result['CHI_TIET'] = self::getProductTableExcelAttribute($object);

        return $result;
    }

    public static function getProductTableExcelAttribute($object) {
        $data = '';
        $employees = $object->employees;

        foreach ($employees as $index => $e) {
            $rowspan = count($e->provinces) + 1;
            $data = $data.'<tr>';
            $data = $data.'<td style="border: 1px solid black;vertical-align: center;text-align: center" rowspan="' . $rowspan . '" >'.($index + 1).'</td>';
            $data = $data.'<td style="vertical-align: center;border: 1px solid black;text-align: left;word-wrap: break-word;" rowspan="' . $rowspan . '">'.(str_replace('&', ' &amp; ', $e->name)).'</td>';
            if (count($e->provinces) > 0) {
                $data = $data.'<td colspan="3" style="border: none; padding: 0 !important;"></td>'; 
            } else {
                $data = $data.'<td style="vertical-align: center;border: 1px solid black;text-align: left;word-wrap: break-word"></td>';
                $data = $data.'<td style="vertical-align: center;border: 1px solid black;text-align: center;"></td>';
                $data = $data.'<td style="vertical-align: center;border: 1px solid black;text-align: center;"></td>';
            }          
            $data = $data.'</tr>';
            if (count($e->provinces) > 0) {
                foreach ($e->provinces as $p) {
                    $data = $data.'<tr>';
                    $data = $data.'<td style="vertical-align: center;border: 1px solid black;text-align: left;word-wrap: break-word">'.($p->province_name).'</td>';
                    if ($p->in_charge == 1) {
                        $data = $data.'<td style="border:1px solid black;  word-wrap: break-word;text-align: center;vertical-align: center">☑</td>';
                    } else {
                        $data = $data.'<td style="border:1px solid black;  word-wrap: break-word;text-align: center;vertical-align: center">☐</td>';
                    }
                    $data = $data.'<td  style="vertical-align: center;border: 1px solid black;text-align: left;word-wrap: break-word">'.$p->vehicle_manufact_name.'</td>';
                    $data = $data.'</tr>';
                }
            }
            
        }
        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="vertical-align: center;text-align: center; border: 1px solid black;width: 100px;"><b>STT</b></td>
                    <td style="vertical-align: center;border: 1px solid black;text-align: center; width: 250px;word-wrap: break-word"><b>Nhân viên</b></td>
                    <td style="vertical-align: center;border: 1px solid black;text-align: center; width: 200px;word-wrap: break-word"><b>Tỉnh/TP</b></td>
                    <td style="vertical-align: center;border: 1px solid black;text-align: center; width: 100px;word-wrap: break-word"><b>Phụ trách tất cả các hãng</b></td>
                    <td style="vertical-align: center;border: 1px solid black;text-align: center;word-wrap: break-word"><b>Hãng xe phụ trách</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';
        return $result;
    }

    public static function getListTableAttribute($objects) {
        $data = '';

        foreach ($objects as $index => $object) {

            $status = array_find_el(self::STATUSES, function($el) use ($object) {
                return $el['id'] == $object->status;
            })['name'];

            $data = $data.'<tr>';
            $data = $data.'<td style="vertical-align: center;text-align: center; border: 1px solid black;" >'.($index + 1).'</td>';
            $data = $data.'<td style="border: 1px solid black">'.($object->code).'</td>';
            $data = $data.'<td style="border: 1px solid black" >'.($object->department->name).'</td>';
            $data = $data.'<td style="border: 1px solid black">'.($status).'</td>';
            $data = $data.'<td style="border: 1px solid black" >'.($object->employee_create->info->fullname).'</td>';
            $data = $data.'<td style="border: 1px solid black" >'.(Carbon::parse($object->created_at)->format('d/m/Y')).'</td>';
            $data = $data.'</tr>';
        }

        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="vertical-align: center;text-align: center; border: 1px solid black; width: 90px"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 180px"><b>Số phiếu</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 230px"><b>Phòng ban</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 180px"><b>Trạng thái</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 180px"><b>Người lập</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 180px"><b>Ngày lập</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '
            </tbody>
        </table>';
        return $result;

    }
}
