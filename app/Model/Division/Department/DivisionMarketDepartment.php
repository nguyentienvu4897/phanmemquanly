<?php

namespace App\Model\Division\Department;

use App\BaseModel;
use App\Model\Common\Province;
use App\Model\Common\VehicleManufact;
use App\Model\Division\Employee\DivisionMarketEmployeeProvince;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DivisionMarketDepartment extends BaseModel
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
	public const DA_DUYET = 2;
	public const DA_HUY = 3;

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
            'id' => 5,
            'name' => 'Hủy',
            'type' => 'danger'
        ],
    ];

    public function provinces() {
        return $this->hasMany(DivisionMarketDepartmentProvince::class, 'parent_id');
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

    public function generateCode() {
        $this->code = auth()->user()->info->company->code . "_PCTT_" . generateCode(5, $this->id);
        $this->save();
    }

    public function canEdit() {
        return auth()->user()->can('Tạo thị trường theo phòng ban') && Auth::user()->info->company_id == $this->company_id;
    }

    public static function searchByFilter($request) {
        $result = self::query()
            ->with([
                'employee_create' => withInfo(true),
                'department'
            ]);

        $logged_user = auth()->user();

        if ($logged_user->hasPermissionTo('Xem phân chia thị trường theo tổng công ty')) {
        } else if ($logged_user->hasPermissionTo('Xem phân chia thị trường theo công ty')) {
            $result->where('company_id', $logged_user->info->company_id);
        } else {
            $result->where('created_by', $logged_user->id);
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
            $result = $result->whereHas('provinces', function ($q) use ($request) {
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
        if (Auth::user()->can('Xem phân chia thị trường theo tổng công ty')) return true;
        if (Auth::user()->can('Xem phân chia thị trường theo công ty') && Auth::user()->info->company_id == $this->company_id) return true;
        return false;
    }

    public function synProvinces($provinces, $divisionEmp) {
        DivisionMarketDepartmentProvince::where('parent_id', $this->id)->delete();
        DivisionMarketDepartmentProvinceVehicle::where('division_market_department_id', $this->id)->delete();
        foreach ($provinces as $p) {
            $province = Province::find($p['province_id']);
            $obj_provice = new DivisionMarketDepartmentProvince();
            $obj_provice->parent_id = $this->id;
            $obj_provice->province_id = $p['province_id'] ?? '';
            $obj_provice->province_name = object_get($province, 'name');
            $obj_provice->in_charge = $p['in_charge'] ?? null;
            $obj_provice->save();
            // Cập nhật tỉnh cho nhân viên
            if ($divisionEmp) {
                $empProvinces = DivisionMarketEmployeeProvince::where('division_market_department_employee_id', $divisionEmp['id'])
                    ->where('province_id', $p['province_id'])
                    ->get();
                foreach ($empProvinces as $empP) {
                    $vehicleManufacts = [];
                    if (($p['in_charge'] ?? '') == 1) {
                        $vehicleManufacts = VehicleManufact::where('status', 1)
                            ->select(['id', 'name'])
                            ->orderBy('name', 'ASC')
                            ->get()
                            ->toArray();
                    } else {
                        if ($p['vehicle_manufact_ids'] ?? []) {
                            $vehicleManufacts = VehicleManufact::where('status', 1)
                            ->select(['id', 'name'])
                            ->whereIn('id', $p['vehicle_manufact_ids'])
                            ->orderBy('name', 'ASC')
                            ->get()
                            ->toArray();
                        }
                        
                    }
                    $empP->in_charge =  $p['in_charge'] ? $empP->in_charge :  $p['in_charge'];
                    $empP->is_all_vehicle =  $p['in_charge'] ?? 0;
                    $empP->vehicleManufacts =  json_encode($vehicleManufacts);
                    $empP->save();
                }
            }
            if (!$p['in_charge']) {
                foreach (($p['vehicle_manufact_ids'] ?? []) as $v) {
                    $obj_vehicle = new DivisionMarketDepartmentProvinceVehicle();
                    $obj_vehicle->division_market_department_province_id = $obj_provice->id;
                    $obj_vehicle->division_market_department_id = $this->id;
                    $obj_vehicle->vehicle_manufact_id = $v;
                    $obj_vehicle->save();
                }
            }
        }
    }


    public static function getDataForEdit($id) {
        $object = self::where('id', $id)
            ->with([
                'provinces' => function($q) {
                    $q->with([
                        'province',
                        'vehicles' => function ($q) {
                            $q->with('vehicle');
                        }
                    ]);
                },
                'department'
            ])
            ->first();
        foreach ($object->provinces ?? [] as $p) {
            $vehicle_manufact_ids = [];
            $vehicle_manufact_name = [];
            if (object_get($p, 'vehicles')) {
                foreach (object_get($p, 'vehicles') as $v) {
                    $vehicle_manufact_ids[] = $v->vehicle_manufact_id;
                    $vehicle_manufact_name[] = $v->vehicle->name;
                }
            }
            $p->vehicle_manufact_ids =  $vehicle_manufact_ids;
            $p->vehicle_manufact_name =  implode(', ', $vehicle_manufact_name);
        }
        return $object;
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
                    <td style="vertical-align: center; text-align: center; border: 1px solid black; width: 90px"><b>STT</b></td>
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

    public static function getProductTableAttribute($object) {
        $data = '';
        $provinces = $object->provinces;
        foreach ($provinces as $index => $p) {
            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center" >'.($index + 1).'</td>';
            $data = $data.'<td style="vertical-align: top">'.($p->province_name).'</td>';
            $data = $data.'<td style="text-align: center;vertical-align: top"><input type="checkbox" disabled="disabled"' . ($p->in_charge == 1 ? 'checked' : '') . '></td>';
            $data = $data.'<td>'.$p->vehicle_manufact_name.'</td>';
            $data = $data.'</tr>';
        }
        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center; width: 200px"><b>Tỉnh/TP</b></td>
                    <td style="text-align: center; width: 100px"><b>Phụ trách tất cả các hãng</b></td>
                    <td style="text-align: center"><b>Hãng xe phụ trách</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';
        return $result;
    }

    public static function getProductTableExcelAttribute($object) {
        $data = '';
        $provinces = $object->provinces;
        foreach ($provinces as $index => $p) {
            $data = $data.'<tr>';
            $data = $data.'<td style="border:1px solid black;  word-wrap: break-word;text-align: center" >'.($index + 1).'</td>';
            $data = $data.'<td style="border:1px solid black;  word-wrap: break-word;vertical-align: top">'.($p->province_name).'</td>';
            if ($p->in_charge == 1) {
                $data = $data.'<td style="border:1px solid black;  word-wrap: break-word;text-align: center;vertical-align: top">☑</td>';
            } else {
                $data = $data.'<td style="border:1px solid black;  word-wrap: break-word;text-align: center;vertical-align: top">☐</td>';
            }
            $data = $data.'<td style="border:1px solid black;  word-wrap: break-word;text-align: center;vertical-align: top">'.$p->vehicle_manufact_name.'</td>';
            $data = $data.'</tr>';
        }
        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="border: 1px solid black; word-wrap: break-word;text-align: center"><b>STT</b></td>
                    <td style="border: 1px solid black; word-wrap: break-word;text-align: center; width: 200px"><b>Tỉnh/TP</b></td>
                    <td style="border: 1px solid black; word-wrap: break-word;text-align: center; width: 100px"><b>Phụ trách tất cả các hãng</b></td>
                    <td style="border: 1px solid black; word-wrap: break-word;text-align: center;"><b>Hãng xe phụ trách</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';
        return $result;
    }
}
