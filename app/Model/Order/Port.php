<?php

namespace App\Model\Order;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;

class Port extends BaseModel
{
    public CONST ACTIVE = 1;
	public CONST LOCK = 2;

    public CONST STATUSES = [
		[
			'id' => self::ACTIVE,
			'name' => 'Hoạt động',
			'type' => 'success'
		],
		[
			'id' => self::LOCK,
			'name' => 'Khóa',
			'type' => 'danger'
		]
    ];

    public CONST GROUP_END_PORTS = [
		[
			'id' => 1,
			'name' => 'Hà Nội',
		],
		[
			'id' => 2,
			'name' => 'Hồ Chí Minh',
        ],
        [
			'id' => 3,
			'name' => 'Nước ngoài',
		]
    ];

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create' => withInfo(),
            'employee_update' => withInfo()
        ]);

        if (!empty($request->name)) {
            $result = $result->where('name', 'like', '%'.$request->name.'%');
        }

        if (!empty($request->updated_by)) {
            $result = $result->where('updated_by', $request->updated_by);
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

	public static function getForSelect() {
		return self::where('status', self::ACTIVE)
			->select(['id', 'name'])
			->orderBy('name', 'ASC')
			->get();
	}
}
