<?php

namespace App\Model\Sale;

use App\BaseModel;

class DeviceErrorHasGroup extends BaseModel
{
    protected $table = 'device_error_has_group_product';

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

}
