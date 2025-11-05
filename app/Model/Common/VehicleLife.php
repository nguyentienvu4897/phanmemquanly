<?php
namespace App\Model\Common;
use App\BaseModel;

class VehicleLife extends BaseModel
{
    protected $table = 'vehicle_life';
    protected $fillable = ['name', 'created_by', 'updated_by'];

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

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public static function getForSelect() {
        return self::select(['id', 'name'])
            ->orderBy('name', 'ASC')
            ->get();
    }
}
