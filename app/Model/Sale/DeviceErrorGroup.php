<?php

namespace App\Model\Sale;

use App\BaseModel;
use App\Model\Product\Group;

class DeviceErrorGroup extends BaseModel
{
    const STATUS_ACTIVE = 1;
    const STATUS_BLOCK = 2;

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function groups()
    {
        return $this->belongsToMany(Group::class, 'device_error_has_group_product', 'device_error_group_id', 'group_id')->withTimestamps();
    }

    public function deviceErrors()
    {
        return $this->hasMany(DeviceError::class, 'group_error_id');
    }

    public static function getForSelect()
    {
        return self::query()->get();
    }

    public static function searchByFilter($request)
    {
        $result = self::with(['employee_update' => withInfo(true), 'deviceErrors'])->select('*');

        if (!empty($request->group_name)) {
            $result = $result->where('name', 'like', '%' . $request->group_name . '%');
        }

        if (!empty($request->error_name)) {
            $result = $result->whereHas('deviceErrors', function ($q) use ($request){
                $q->where('name', 'like', '%' . $request->error_name . '%');
            });
        }

        if (!empty($request->group)) {
            $result = $result->whereHas('groups', function ($q) use ($request){
                    $q->where('groups.id', $request->group);
                });
        }

        if (!empty($request->brand)) {
            $result = $result->whereHas('groups', function ($q) use ($request){
                $q->whereHas('products.brand', function ($q) use ($request){
                    $q->where('brands.id', $request->brand);
                });
            });
        }

        if (!empty($request->manufacture)) {
            $result = $result->whereHas('groups', function ($q) use ($request){
                $q->whereHas('products.manufacture', function ($q) use ($request){
                    $q->where('manufactures.id', $request->manufacture);
                });
            });
        }

        if (!empty($request->product_code)) {
            $result = $result->whereHas('groups.products', function ($q) use ($request){
                    $q->where('products.code', 'like', '%' . $request->product_code . '%');
                });
        }

        if (!empty($request->updated_by)) {
            $result = $result->where('updated_by', $request->updated_by);
        }

        $result = $result->orderByDesc('created_at');

        return $result;
    }

    public function canEdit()
    {
        if ($this->created_by == auth()->id()) return true;

        return false;
    }

    public function canDelete()
    {
        if ($this->created_by == auth()->id()) return true;

        return false;
    }

}
