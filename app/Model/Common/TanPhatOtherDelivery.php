<?php

namespace App\Model\Common;

use App\BaseModel;

class TanPhatOtherDelivery extends BaseModel
{
    protected $table = 'tanphat_other_deliveries';

    public function company () {
        return $this->belongsTo('App\Model\Common\Company', 'company_id', 'id');
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_update' => withInfo(),
            'company' => function($q) {
                $q->select(['id', 'name']);
            }
        ]);

        if (!empty($request->company)) {
            $result = $result->where('company_id', $request->company);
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
