<?php

namespace App\Model\Common;

use App\BaseModel;

class DeliveryStartPoint extends BaseModel
{
    public function canDelete() {
        return !Road::where('start_point_id', $this->id)->first();
    }

    public static function getForSelect() {
        return self::orderBy('name', 'ASC')->get();
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_update' => withInfo()
        ]);

        if (!empty($request->name)) {
            $result = $result->where('name', 'like', '%'.$request->name.'%');
        }

        if (!empty($request->updated_by)) {
            $result = $result->where('updated_by', $request->updated_by);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }
}
