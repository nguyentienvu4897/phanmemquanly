<?php

namespace App\Model\Common;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Product;

class BenefitRates extends BaseModel
{
    public function groups() {
        return $this->hasMany(BenefitRateHasGroupProducts::class,'benefit_rate_id');
    }

    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            if (\Auth::user()) {
                $model->company_id = \Auth::user()->info->company_id;
                $model->department_id = \Auth::user()->info->department_id;
                $model->part_id = \Auth::user()->info->part_id;
                $model->save();
            }
        });
    }

    public function syncGroup($groups) {
        $this->groups()->delete();

        foreach ($groups as $group) {
            $obj = new BenefitRateHasGroupProducts();
            $obj->group_id = $group;
            $obj->benefit_rate_id = $this->id;

            $obj->save();
        }
    }

    public static function searchByFilter($request)
    {
        $query = self::query()->where('company_id', auth()->user()->info->company_id);

        if (!empty($request->company_id)) {
            $query->where('company_id', $request->company_id);
        }

        if (!empty($request->created_by)) {
            $query->where('created_by', $request->created_by);
        }

        if (!empty($request->updated_by)) {
            $query->where('updated_by', $request->updated_by);
        }

        if (!empty($request->name)) {
            $query->where('name', 'like', '%'.$request->name.'%');
        }

        $query->orderBy('id', 'desc');
        return $query;
    }

    
}
