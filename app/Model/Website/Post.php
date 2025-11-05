<?php
namespace App\Model\Website;
use App\BaseModel;

class Post extends BaseModel
{
    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create' => withInfo(),
        ]);

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->updated_by)) {
            $result = $result->where('updated_by', $request->updated_by);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public static function getDataForEdit($id) {
        return self::find($id);
    }

}
