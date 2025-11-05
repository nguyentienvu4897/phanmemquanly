<?php

namespace App\Model\Sale\Firm\Design;

use App\BaseModel;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Model\Product\Barcode;
use App\Model\Sale\Firm\Contract\FirmContract;
use Illuminate\Database\Eloquent\Model;
use DB;
use App\Product;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DesignRequirement extends BaseModel
{
    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            $model->company_id = auth()->user()->company_id;
            $model->department_id = auth()->user()->department_id;
            $model->part_id = auth()->user()->part_id;
            $model->save();
        });
    }

    protected $dates = ['created_at', 'updated_at'];

    /**
     * @return BelongsTo
     */
    public function principle_order()
    {
        return $this->belongsTo(FirmContract::class, 'zt_principle_order_id');
    }

    public function info_final_products () {
        return $this->hasMany(DesignRequirementProduct::class, 'design_requirement_id');
    }

    // trạng thái phiếu
    const DANG_TAO = 1;
    const CHO_THIET_KE = 2;
    const TU_CHOI_THIET_KE = 3;
    const DANG_THIET_KE = 4;
    const CHO_SAN_XUAT = 5;
    const DANG_SAN_XUAT = 6;
    const DA_SAN_XUAT = 7;
    const HOAN_THANH_THIET_KE = 8;

    // trạng thái phiếu duyệt kết quả
    public const STATUSES = [
        [
            'id' => self::DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::CHO_THIET_KE,
            'name' => 'Chờ thiết kế',
            'type' => 'warning'
        ],
        [
            'id' => self::TU_CHOI_THIET_KE,
            'name' => 'Từ chối thiết kế',
            'type' => 'danger'
        ],
        [
            'id' => self::DANG_THIET_KE,
            'name' => 'Đang thiết kế',
            'type' => 'warning'
        ],
        [
            'id' => self::CHO_SAN_XUAT,
            'name' => 'Chờ sản xuất',
            'type' => 'warning'
        ],
        [
            'id' => self::DANG_SAN_XUAT,
            'name' => 'Đang sản xuất',
            'type' => 'warning'
        ],
        [
            'id' => self::DA_SAN_XUAT,
            'name' => 'Đã sản xuất',
            'type' => 'success'
        ],
        [
            'id' => self::HOAN_THANH_THIET_KE,
            'name' => 'Hoàn thành',
            'type' => 'success'
        ],
    ];

    public function generateCode($param_text = '')
    {
        $text = $param_text ?: 'YCTK';
        $this->code = \Auth::user()->info->company->code . "." . $text . "." . date("mY") . generateCode(6, $this->id);
        $this->save();
    }

    public static function searchByFilter($request)
    {
        $query = DesignRequirement::query()->with(['employee_create' => withInfo(true)]);

        $permissions = [
            'is_all_company' => 'Xem phiếu yêu cầu thiết kế sản xuất theo tổng công ty',
            'is_company' => 'Xem phiếu yêu cầu thiết kế sản xuất theo công ty',
            'is_department' => 'Xem phiếu yêu cầu thiết kế sản xuất theo phòng ban',
            'is_part' => 'Xem phiếu yêu cầu thiết kế sản xuất theo bộ phận'
        ];


        if (auth()->user()->can($permissions['is_all_company'])) {
        } else if (auth()->user()->can($permissions['is_company'])) {
            $query->where(function($q) {
                $q->where('company_id', auth()->user()->info->company_id);
            });
        } else if (auth()->user()->can($permissions['is_department'])) {
            $department_ids = EmployeeManageDepartment::query()
                ->where('employee_id', auth()->user()->id)
                ->where('company_id', auth()->user()->info->company_id)
                ->pluck('department_id')
                ->toArray();
            $query->whereIn('department_id', $department_ids);
        } elseif (auth()->user()->can($permissions['is_part'])) {
            $part_ids = EmployeeManagePart::where('employee_id',  auth()->user()->id)->pluck('part_id')->toArray();
            $query->whereIn('part_id', $part_ids);
        } else {
            $query->where('created_by', auth()->user()->id);
        }

        if (!empty($request->code)) {
            $query->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->patient_name)) {
            $query->where('patient_name', 'like', '%' . $request->patient_name . '%');
        }

        if (!empty($request->clinic_name)) {
            $query->where('clinic_name', 'like', '%' . $request->clinic_name . '%');
        }

        // if (!empty($request->contract_code)) {
        //     $query->whereHas('firm_contract', function($q) use ($request) {
        //         $q->where('code', 'like', '%' . $request->contract_code . '%');
        //     });
        // }

        if (!empty($request->status)) {
            $query->where('status', $request->status);
        }

        if (!empty($request->company)) {
            $query->where('company_id', $request->company);
        }

        if (!empty($request->department)) {
            $query->where('department_id', $request->department);
        }


        if (!empty($request->created_by)) {
            $query->where('created_by', $request->created_by);
        }


        if (!empty($request->startDate)) {
            $query->whereDate('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $query->whereDate('created_at', '<=', $request->endDate);
        }

        if (empty($request->order)) {
            $query->orderBy('created_at', 'desc');
        }

        return $query;
    }

    public function syncDetails($details)
    {
        DesignRequirementProduct::query()->where('design_requirement_id', $this->id)->delete();
        foreach ($details ?? [] as $detail) {
            $detail['design_requirement_id'] = $this->id;
            $object = new DesignRequirementProduct();
            $object->design_requirement_id = $detail['design_requirement_id'];
            $object->product_id = $detail['product_id'];
            $object->product_name = $detail['product_name'];
            $object->code = $detail['code'];
            $object->unit_name = $detail['unit_name'];
            $object->unit_id = $detail['unit_id'];
            $object->quantity = $detail['quantity'];
            $object->position = $detail['position'];
            $object->save();
        }
    }

    public static function getForShow($id) {
        $object = DesignRequirement::query()
        ->with([
            'employee_create' => withInfo(true),
            'info_final_products'
        ])->findOrFail($id);

        return $object->toArray();
    }

    public static function getDataForEdit($id) {
        $object = DesignRequirement::query()
        ->with([
            'employee_create' => withInfo(true),
            'info_final_products'
        ])->findOrFail($id);

        return $object->toArray();
    }

     /**
     * @return bool
     */
    public function canEdit()
    {
        return $this->created_by == auth()->id() && ($this->status == self::DANG_TAO);
    }

    /**
     * @return bool
     */
    public function canDelete()
    {
        return $this->created_by == auth()->id() && ($this->status == self::DANG_TAO);
    }

    /**
     * @return bool
     */
    public function designRejection()
    {
        return $this->status == self::CHO_THIET_KE && auth()->user()->can('Duyệt yêu cầu thiết kế');
    }


    /**
     * @return bool
     */
    public function canManufacture()
    {
        return ($this->status == self::CHO_SAN_XUAT && auth()->user()->can('Tạo yêu cầu sản xuất')) || ($this->status == self::CHO_SAN_XUAT && $this->created_by == auth()->id());
    }


     /**
     * @return bool
     */
    public function canRejection()
    {
        return $this->status == self::TU_CHOI_THIET_KE;
    }

    public function canView() {
        return true;
        // if (Auth::user()->hasRole('Super Admin')) return true;
        // if ($this->created_by == Auth::user()->id) return true;
        // if ($this->status == 6 && Auth::user()->can('Duyệt yêu cầu đặt hàng ngoài')) return true;
        // if ($this->status == 2 && Auth::user()->can('Kiểm soát yêu cầu đặt hàng ngoài')) return true;
        // if ($this->status == 1 && InlandOrderRequestProductBuyerGroup::where('parent_id', $this->id)->where('buyer_id', Auth::user()->id)->first()) return true;
        // if (auth()->user()->can('Xem đặt hàng mua ngoài theo tổng công ty')) {
        //     return true;
        // } else if (auth()->user()->can('Xem đặt hàng mua ngoài theo công ty')) {
        //     $idEmployee = Company::getMembers(auth()->user()->info->company_id);
        //     if (in_array($this->created_by, $idEmployee)) {
        //         return true;
        //     }
        // } else if (auth()->user()->can('Xem đặt hàng mua ngoài theo phòng ban')) {
        //     $idEmployee = Department::getMembers(auth()->user()->info->department_id);
        //     if (in_array($this->created_by, $idEmployee)) {
        //         return true;
        //     }
        // }
        // return false;
    }

    /**
     * @return bool
     */
    public function designConfirm()
    {
        return $this->status == self::CHO_THIET_KE && auth()->user()->can('Duyệt yêu cầu thiết kế');
    }

    /**
     * @return bool
     */
    public function designComplete()
    {
        return $this->status == self::DANG_THIET_KE && auth()->user()->can('Duyệt yêu cầu thiết kế');
    }

    public static function getTableList($data)
    {
        $company = \Auth::user()->info->company;

        $rows = '';

        foreach ($data as $index => $item) {
            $id_s = $item->status;
            $status = array_filter(self::STATUSES, function ($status) use ($id_s) {
                return $status['id'] === $id_s;
            });
            $status = reset($status);
            $rows .= '<tr>';
            $rows .= '<td style="border:1px solid black;  word-wrap: break-word; text-align: center" >' . ($index + 1) . '</td>';
            $rows .= '<td style="border:1px solid black;  word-wrap: break-word;" >' . str_replace('&', ' &amp; ', $item->code) . '</td>';
            $rows .= '<td style="border:1px solid black;  word-wrap: break-word;" >' . str_replace('&', ' &amp; ', $item->zt_principle_order_code) . '</td>';
            $rows .= '<td style="border:1px solid black;  word-wrap: break-word;" >' . str_replace('&', ' &amp; ', $item->patient_name) . '</td>';
            $rows .= '<td style="border:1px solid black;  word-wrap: break-word;" >' . str_replace('&', ' &amp; ', $item->clinic_name) . '</td>';
            $data .= '<td style="border: 1px solid black; word-wrap: break-word;" >'.($item->created_at ? Carbon::parse($item->created_at)->format("d/m/Y - H:i") : '').'</td>';
            $rows .= '<td style="border:1px solid black;  word-wrap: break-word;" >' . $item->employee_create->info->fullname . '</td>';
            $rows .= '<td style="border:1px solid black;  word-wrap: break-word;" >' . str_replace('&', ' &amp; ', $status['name'] ?? '')  . '</td>';
            $rows .= '</tr>';
        }

        $table = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; word-wrap: break-word; width: 90px"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; word-wrap: break-word; width: 200px"><b>Số phiếu</b></td>
                    <td style="text-align: center; border: 1px solid black; word-wrap: break-word; width: 200px"><b>Đơn hàng</b></td>
                    <td style="text-align: center; border: 1px solid black; word-wrap: break-word; width: 200px"><b>Tên bệnh nhân</b></td>
                    <td style="text-align: center; border: 1px solid black; word-wrap: break-word; width: 250px"><b>Tên phòng khám</b></td>
                    <td style="text-align: center; border: 1px solid black; word-wrap: break-word; width: 150px"><b>Ngày lập</b></td>
                    <td style="text-align: center; border: 1px solid black; word-wrap: break-word; width: 150px"><b>Ngừời lập</b></td>
                    <td style="text-align: center; border: 1px solid black; word-wrap: break-word; width: 100px"><b>Trạng thái</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $table;
    }

}
