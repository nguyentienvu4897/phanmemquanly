<?php

namespace App\Model\Customers;

use App\Employee;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class BillAssign extends Model
{
    protected $fillable = ['code', 'employee_id', 'employee_request_id', 'status', 'deadline', 'job', 'attachments'];

    const STATUS_CREATING = 1;
    const STATUS_WAIT_HANDLE = 2;
    const STATUS_HANDLED = 3;
    const STATUS_CLOSED = 4;

    public const STATUSES = [
        [
            'id' => 1,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => 2,
            'name' => 'Chờ giải quyết',
            'type' => 'warning'
        ],
        [
            'id' => 3,
            'name' => 'Đã giải quyết',
            'type' => 'success'
        ],
        [
            'id' => 4,
            'name' => 'Đóng',
            'type' => 'danger'
        ]
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function employeeRequest()
    {
        return $this->belongsTo(Employee::class, 'employee_request_id');
    }

    public function getDeadlineAttribute($value)
    {
        return $value ? Carbon::parse($value)->format('d/m/Y') : null;
    }

    public function setDeadlineFromAttribute($value)
    {
        $this->attributes['deadline'] = Carbon::createFromFormat('d/m/Y', $value)->format('Y-m-d');
    }

    public function canEdit()
    {
        if ($this->employee_request_id == auth()->id() && in_array($this->status, [self::STATUS_CREATING, self::STATUS_WAIT_HANDLE])) {
            return true;
        }

        return false;
    }

    public function canClose()
    {
        if ($this->employee_request_id == auth()->id() && in_array($this->status, [self::STATUS_HANDLED])) {
            return true;
        }

        return false;
    }

    public function canDelete()
    {
        if ($this->employee_request_id == auth()->id() && in_array($this->status, [self::STATUS_CREATING])) {
            return true;
        }

        return false;
    }

    public static function searchByFilter($request)
    {
        $result = self::with(['employeeRequest' => withInfo(true),
            'employee' => withInfo(true)])->select('*');

        if ($request->type == 'all' && auth()->user()->can('Xem tất cả thông báo hoàn thiện hồ sơ')) {
        } elseif ($request->type == 'index') {
            $result = $result->where(['employee_id' => auth()->id()])->whereIn('status', [self::STATUS_WAIT_HANDLE, self::STATUS_CLOSED]);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->employee_id)) {
            $result = $result->where('employee_id', $request->employee_id);
        }

        if (!empty($request->department)) {
            $result = $result->whereHas('employee', function ($q) use ($request) {
                $q->whereHas('info', function ($q) use ($request) {
                    $q->whereHas('department', function ($q) use ($request) {
                        $q->where('departments.id', $request->department);
                    });
                });
            });
        }

        $result = $result->orderByDesc('created_at');

        return $result;
    }

    public static function generateCode()
    {
        $prefix_code = 'TPE.TBHTHS.';
        return autoGenerateCode(5, $prefix_code, self::class);
    }
}
