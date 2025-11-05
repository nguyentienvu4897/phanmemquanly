<?php
namespace App\Model\Warehouse;
use App\BaseModel;

class Package extends BaseModel
{
    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create' => withInfo(),
        ]);

        if (!empty($request->name)) {
            $result = $result->where('name', 'like', '%'.$request->name.'%');
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->updated_by)) {
            $result = $result->where('updated_by', $request->updated_by);
        }

        if ($request->status === '0' || !empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public static function getForSelect() {
        return self::where('status', 1)
            ->select(['id', 'name', 'index'])
            ->orderBy('index', 'ASC')
            ->get();
    }
}
