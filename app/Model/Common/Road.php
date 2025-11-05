<?php
namespace App\Model\Common;
use App\BaseModel;
use Illuminate\Http\Request;

class Road extends BaseModel
{
    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create' => withInfo(),
            'employee_update'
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

        if (!empty($request->province_id)) {
            $result = $result->where('province_id', $request->province_id);
        }

        if (!empty($request->district_id)) {
            $result = $result->where('district_id', $request->district_id);
        }

        if ($request->status === '0' || !empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public static function getForSelect($road_ids = []) {
        if(count($road_ids)) {
            return self::where('status', 1)
                ->select(['id', 'name', 'km'])
                ->whereIn('id', $road_ids)
                ->orderBy('name', 'ASC')
                ->get();
        }

        return self::where('status', 1)
            ->select(['id', 'name', 'km'])
            ->orderBy('name', 'ASC')
            ->get();
    }

    public static function getTravelExpense($request) {
        $company_id = auth()->user()->info->company_id;
        $data = self::leftJoin('travel_expenses as te', 'te.road_id', '=', 'roads.id')
                    ->where('roads.start_point_id', '=', $request->start_point_id)
                    ->where('roads.status', '=', 1)
                    ->where(function ($q) use ($company_id) {
                        $q->where('te.company_id', $company_id)
                            ->orWhereNull('te.company_id');
                    });
        if(!empty($request->road_name)) {
            $data = $data->where('roads.name', 'like', '%'.$request->road_name.'%');
        }
        return $data->select(['te.*', 'roads.name', 'roads.km', 'roads.id as road_tmp_id'])->paginate($request->per_page, ['*'], 'page', $request->current_page);
    }

    public static function getAllTravelExpense($company) {
        $company_id = $company->id;
        $data = self::leftJoin('travel_expenses as te', 'te.road_id', '=', 'roads.id')
                        ->where('roads.start_point_id', '=', $company->delivery_start_point_id)
                        ->where('roads.status', '=', 1)
                        ->where(function ($q) use ($company_id) {
                            $q->where('te.company_id', $company_id)
                                ->orWhereNull('te.company_id');
                        });
        return $data->select(['te.*', 'roads.name', 'roads.km', 'roads.id as road_tmp_id'])->get();
    }
}
