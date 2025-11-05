<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Sale\Customer;
use App\Model\Sale\Firm\Contract\FirmContract;


class AssignOtherRequest extends BaseModel
{
    // trạng thái phiếu
    const DANG_TAO = 3;
    const CHO_GIAO_VIEC = 1;
    const DA_GIAO_VIEC = 2;
    const TU_CHOI = 4;

    protected $fillable = [
        'id',
        'code',
        'customer_id',
        'customer_code',
        'customer_name',
        'customer_address',
        'customer_contact_id',
        'customer_contact_name',
        'customer_contact_phones',
        'firm_contract_id',
        'firm_contract_code',
        'date_expected',
        'delivery_place',
        'note',
        'department_reception_id',
        'status',
        'total'
    ];

    protected $casts = [
        'total_cost' => 'json'
    ];
    // trạng thái phiếu duyệt kết quả
    public const STATUSES = [
        [
            'id' => self::DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::CHO_GIAO_VIEC,
            'name' => 'Chờ giao việc',
            'type' => 'warning'
        ],
        [
            'id' => self::DA_GIAO_VIEC,
            'name' => 'Đã giao việc',
            'type' => 'success'
        ],
        [
            'id' => self::TU_CHOI,
            'name' => 'Từ chối',
            'type' => 'danger'
        ],
    ];

    public static function boot()
    {
        parent::boot();

        self::created(function ($model) {
            $model->company_id = \Auth::user()->info->company_id;
            $model->department_id = \Auth::user()->info->department_id;
            $model->save();
        });
    }

    public function firm_contract () {
        return $this->belongsTo(FirmContract::class, 'firm_contract_id', 'id');
    }

    public function customer () {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function details () {
        return $this->hasMany(AssignOtherRequestDetail::class, 'assign_other_request_id', 'id');
    }


    public function generateCode($param_text = '')
    {
        $text = $param_text ?: 'YCGVK';
        $this->code = \Auth::user()->info->company->code . "." . $text . "." . date("Y") . generateCode(6, $this->id);
        $this->save();
    }

    public function canEdit() {
        return $this->created_by == auth()->user()->id && $this->status == self::DANG_TAO;
    }

    public function canDelete () {
        return $this->created_by == auth()->user()->id && ($this->status == self::DANG_TAO || $this->status == self::TU_CHOI);
    }

    public function canAssignTask() {
        return $this->status == self::CHO_GIAO_VIEC && (auth()->user()->info->department_id == $this->department_reception_id || auth()->user()->hasRole('Super admin'));
    }

    public static function searchByFilter($request)
    {
        $query = AssignOtherRequest::query()->with(['employee_create' => withInfo(true)]);

        $permissions = [
            'is_all_company' => 'Xem phiếu yêu cầu giao việc khác theo tổng công ty',
            'is_company' => 'Xem phiếu yêu cầu giao việc khác theo công ty',
            'is_department' => 'Xem phiếu yêu cầu giao việc khác theo phòng ban'
        ];

        if ($request->type == 'all') {
            if (auth()->user()->can($permissions['is_all_company'])) {
            } else if (auth()->user()->can($permissions['is_company'])) {
                $query->where('company_id', auth()->user()->info->company_id);
            } else if (auth()->user()->can($permissions['is_department'])) {
                $department_ids = EmployeeManageDepartment::query()
                    ->where('employee_id', auth()->user()->id)
                    ->where('company_id', auth()->user()->info->company_id)
                    ->pluck('department_id')
                    ->toArray();
                $query->whereIn('department_id', $department_ids);
            } else {
                $query->where('created_by', auth()->user()->id);
            }
            $query->where(function ($q) {
                $q->where('status', '!=', self::DANG_TAO)->orWhere(function ($q1) {
                    $q1->where('status', self::DANG_TAO)->where('created_by', auth()->user()->id);
                });
            });
        }else if ($request->type == 'assign-task') {
            $query->where('status', self::CHO_GIAO_VIEC)
            ->where('department_reception_id', auth()->user()->info->department_id);
        } else if ($request->type == 'index') {
            $query->where('created_by', auth()->user()->id);
        }

        if (!empty($request->code)) {
            $query->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->status)) {
            $query->where('status', $request->status);
        }

        if (!empty($request->company)) {
            $query->where('company_id', $request->company);
        }

        if (!empty($request->department)) {
            $query->where('department_id', $request->department);
        }

        if (!empty($request->customer_id)) {
            $query->where('customer_id', $request->customer_id);
        }

        if (!empty($request->created_by)) {
            $query->where('created_by', $request->created_by);
        }


        if (!empty($request->startDate)) {
            $query->whereDate('expected_start_time', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $query->whereDate('expected_end_time', '<=', $request->endDate);
        }

        if (empty($request->order)) {
            $query->orderBy('created_at', 'desc');
        }

        return $query;
    }

    public function syncDetails($details)
    {
        AssignOtherRequestDetail::query()->where('assign_other_request_id', $this->id)->delete();
        foreach ($details as $detail) {
            $detail['assign_other_request_id'] = $this->id;
            $object = new AssignOtherRequestDetail();
            $object->fill($detail);
            $object->save();
        }
    }


    public static function getForShow($id) {
        $object = AssignOtherRequest::query()
        ->with([
            'employee_create' => withInfo(true),
            'customer',
            'details.cost',
        ])->findOrFail($id);

        return $object;
    }


}
