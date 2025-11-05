<?php

namespace App\Model\Sale;

use App\BaseModel;
use App\Model\Sale\Firm\Quotation\FirmQuotation;

class CustomerDemand extends BaseModel
{
    const STATUS_ACTIVE = 1;
    const STATUS_BLOCK = 0;

    protected $fillable = ['name'];

    public static function searchByFilter($request)
    {
        $result = self::query()->select('*');

        if (!empty($request->name)) {
            $result = $result->where('name', 'like', '%' . $request->name . '%');
        }

        if (!empty($request->status)) {
            if($request->status == -1) {
                $result = $result->where('status', 0);
            } else {
                $result = $result->where('status', $request->status);
            }
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->updated_by)) {
            $result = $result->where('updated_by', $request->updated_by);
        }

        return $result;
    }

    public static function getForSelect()
    {
        return self::query()
            ->where('status', self::STATUS_ACTIVE)
            ->select(['id', 'name'])
            ->orderBy('name', 'ASC')
            ->get();
    }

    public function canDelete() {
        if(FirmQuotation::query()->where('customer_demand_id', $this->id)->exists()) return false;

        if($this->created_by != auth()->id()) return false;

        return true;
    }
}
