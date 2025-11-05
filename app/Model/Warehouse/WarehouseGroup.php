<?php

namespace App\Model\Warehouse;

use App\BaseModel;
use App\Model\Common\Company;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WarehouseGroup extends BaseModel
{
    public function warehouses() {
        return $this->hasMany('App\Model\Warehouse\Warehouse', 'warehouse_group_id','id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create' => withInfo(),
            'employee_update' => withInfo(),
        ]);

        if (!empty($request->name)) {
            $result = $result->where('name', 'like', '%'.$request->name.'%');
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public function canDelete() {
        $exist = Warehouse::where('warehouse_group_id', $this->id)->first();
        return !$exist;
    }

    /**
     * @return string[]|null
     * lấy nhóm kho mặc định theo công ty
     */
    public static function getGroupDefault() {
        $logged_user = auth()->user();
        $groupDefault = self::query()->where(['company_id' => $logged_user->info->company_id, 'is_default' => 1])->first();

        if($groupDefault) return ['id' => 'warehouse_group_id-'.$groupDefault->id];

        return null;
    }

    /**
     * @return \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Eloquent\Model|object|null
     */
    public static function getGroupDefaultId() {
        $logged_user = auth()->user();
        $groupDefault = self::query()->where(['company_id' => $logged_user->info->company_id, 'is_default' => 1])->first();

        if($groupDefault) return $groupDefault->id;

        return null;
    }
}
