<?php

namespace App\Model\Warehouse;

use App\BaseModel;
use App\Contract;
use App\Employee;
use App\Model\Accounting\Currency;
use App\Model\Accounting\OpeningContract;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Model\Sale\Customer;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ServiceContract;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

/**
 * @property int $id
 * @property string $code
 *
 *
 */
class DeliveryRequest extends BaseModel
{
    protected $fillable = [
        'code',
        'contractable_id',
        'contractable_type',
        'contractable_code',
        'objectable_id',
        'objectable_type',
        'objectable_code',
        'customer_id',
        'customer_name',
        'customer_code',
        'customer_contact_phone',
        'customer_contact_name',
        'delivery_place',
        'delivery_date',
        'note',
        'sum_box',
        'carry_method',
        'carry_place',
        'carry_date',
        'status',
        'company_id',
        'department_id',
        'part_id',
        'created_by',
        'updated_by',
        'approved_date',
        'approved_by',
        'approver_comment',
        'attachments'
    ];

    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            $model->company_id = auth()->user()->info->company_id;
            $model->department_id = auth()->user()->info->department_id;
            $model->part_id = auth()->user()->info->part_id;
            $model->save();
        });
    }

    const STATUS_CREATING = 1;
    const STATUS_AWAITING_APPROVE = 2;
    const STATUS_APPROVED = 3;
    const STATUS_REJECT = 4;


    public const STATUSES = [
        [
            'id' => self::STATUS_CREATING,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::STATUS_AWAITING_APPROVE,
            'name' => 'Chờ duyệt',
            'type' => 'danger'
        ],
        [
            'id' => self::STATUS_APPROVED,
            'name' => 'Đã duyệt',
            'type' => 'success'
        ],
        [
            'id' => self::STATUS_REJECT,
            'name' => 'Từ chối',
            'type' => 'danger'
        ],
    ];

    public function details()
    {
        return $this->hasMany(DeliveryRequestDetail::class, 'delivery_request_id', 'id');
    }

    public function approver()
    {
        return $this->belongsTo(Employee::class, 'approved_by', 'id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function contractable()
    {
        return $this->morphTo();
    }

    public function objectable()
    {
        return $this->morphTo();
    }


    /**
     * @param $request
     * @return Builder
     */
    public static function searchByFilter($request)
    {
        $query = DeliveryRequest::query()->with(['employee_create.info.department']);

        $user = auth()->user();
        if ($request->_type == 'all') {
            if ($user->hasPermissionTo('Xem tất cả phiếu yêu cầu vận chuyển của tổng công ty')) {
            } else if ($user->hasPermissionTo('Xem tất cả phiếu yêu cầu vận chuyển của công ty')) {
                $query->where('company_id', $user->info->company_id);
            } else if ($user->hasPermissionTo('Xem tất cả phiếu yêu cầu vận chuyển của phòng ban')) {
                $department_ids = EmployeeManageDepartment::query()
                    ->where('employee_id', auth()->user()->id)
                    ->where('company_id', auth()->user()->info->company_id)
                    ->pluck('department_id')
                    ->toArray();
                $query->whereIn('department_id', $department_ids);
            } else if ($user->hasPermissionTo('Xem tất cả phiếu yêu cầu vận chuyển của bộ phận')) {
                $part_ids = EmployeeManagePart::query()
                    ->where('employee_id', auth()->user()->id)
                    ->where('company_id', auth()->user()->info->company_id)
                    ->pluck('part_id')
                    ->toArray();
                $query->whereIn('part_id', $part_ids);
            } else {
                $query->where('created_by', $user->id);
            }
            $query->where(function ($q) {
                $q->where('status', '!=', self::STATUS_CREATING)->orWhere(function ($q1) {
                    $q1->where('status', self::STATUS_CREATING)->where('created_by', auth()->user()->id);
                });
            });
        } else {
            $query->where('created_by', auth()->user()->id);
        }

        if ($request->_type == 'for-approve') {
            $query->where('approved_by', auth()->user()->id);
        }

        if ($request->_type == 'index') {
            $query->where('created_by', auth()->user()->id);
        }

        if ($request->created_by) {
            $query->where('created_by', $request->created_by);
        }

        if ($request->company) {
            $query->where('company_id', $request->company);
        }

        if ($request->department) {
            $query->where('department_id', $request->department);
        }

        if ($request->part) {
            $query->where('part_id', $request->part);
        }


        if ($request->code) {
            $query->where('code', 'like', "%$request->code%");
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->startDate) {
            $query->where('created_at', '>', $request->startDate);
        }

        if ($request->endDate) {
            $query->where('created_at', '<', $request->endDate);
        }


        if ($request->customer_id) {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->contract_code) {
            $query->whereHasMorph('contract', [Contract::class, ServiceContract::class], function ($sql) use ($request) {
                $sql->where('code', 'like', "%$request->contract_code%");
            });
        }

        if (empty($request->get('order'))) {
            $query->orderBy('created_at', 'DESC');
        }


        return $query;
    }

    /**
     * @param $id
     * @return DeliveryRequest
     */
    public static function getDataForEdit($id)
    {
        /** @var DeliveryRequest $data */
        $data = DeliveryRequest::query()->where('id', $id)->with([
            'details',
            'employee_create.info'
        ])->first();
        $data->delivery_date = $data->delivery_date ? Carbon::parse($data->delivery_date)->format('d/m/Y H:i') : null;
        $data->carry_date = $data->carry_date ? Carbon::parse($data->carry_date)->format('d/m/Y H:i') : null;
        $data->created_by_name = $data->employee_create->fullname;
        $data->department_name = $data->employee_create->info->department->name;
        return $data;
    }



    public function syncDetails($details)
    {
        DeliveryRequestDetail::query()->where('delivery_request_id', $this->id)->delete();
        foreach ($details as $detail) {
            DeliveryRequestDetail::create([
                'delivery_request_id' => $this->id,
                'product_id' => $detail['product_id'],
                'product_name' => $detail['product_name'],
                'product_code' => $detail['product_code'],
                'model_id' => $detail['model_id'],
                'model_name' => $detail['model_name'] ?? null,
                'unit_id' => $detail['unit_id'] ?? null,
                'unit_name' => $detail['unit_name'] ?? null,
                'qty' => $detail['qty'],
                'box_number' => $detail['box_number'] ?? null,
            ]);
        }
    }

    public function canEdit()
    {
        if ($this->status == self::STATUS_CREATING || $this->status == self::STATUS_REJECT && auth()->user()->id == $this->created_by) {
            return true;
        }
        return false;
    }

    public function canDelete()
    {
        if ($this->status == self::STATUS_CREATING || $this->status == self::STATUS_REJECT && auth()->user()->id == $this->created_by) {
            return true;
        }
        return false;
    }

    public function canApprove()
    {
        if (($this->status == self::STATUS_AWAITING_APPROVE && auth()->user()->id == $this->approved_by) || auth()->user()->hasRole('Super Admin')) {
            return true;
        }
        return false;
    }


    public static function generateCode()
    {
        $auth = auth()->user();
        $company_code = $auth->info->company->code ?? '';
        $now = Carbon::now();
        $prefix_code = $company_code . '.' . 'YCVC' . $now->format('my') . '.';
        return autoGenerateCode(5, $prefix_code, DeliveryRequest::class);
    }



}
