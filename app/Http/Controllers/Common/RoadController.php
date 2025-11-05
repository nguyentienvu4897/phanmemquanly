<?php

namespace App\Http\Controllers\Common;

use App\Model\Common\Road;
use Illuminate\Http\Request;
use Response;
use App\Model\Common\DeliveryStartPoint;
use App\Model\Common\Drive;
use App\Model\Common\Road as ThisModel;
use Yajra\DataTables\DataTables;
use Illuminate\Validation\Rule;
use Validator;
use stdClass;
use DB;
use Auth;
use App\Model\Common\Province;
use App\Model\Common\District;
use App\Http\Controllers\Controller;
use App\Model\Common\Ward;

class RoadController extends Controller
{
    protected $view = 'common.roads';
    //Lấy danh sách
    public function index()
    {
        return view($this->view.'.index');
    }

    // Hàm phân trang, search cho datatable.
    public function searchData(Request $request)
    {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)

            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('created_at', function ($object) {
                return \Carbon\Carbon::parse($object->created_at)->format('d/m/Y');
            })
            ->editColumn('updated_by', function ($object) {
                return $object->employee_update->fullname;
            })
            ->editColumn('updated_at', function ($object) {
                return \Carbon\Carbon::parse($object->updated_at)->format('d/m/Y');
            })
            ->addColumn('action', function ($object) {
                return '<a href="javascript:void(0)" title="Sửa" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="'. route('road.delete', $object->id) .'" title="Xóa" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
            })
            ->addIndexColumn()
            ->make(true);
    }

    public function store(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'start_point_id' => 'required|exists:delivery_start_points,id',
                'province_id' => 'required|exists:provinces,id',
                'district_id' => 'required|exists:districts,id',
                'km' => 'required|numeric|min:1|max:999999999',
            ],
            [
                'start_point_id.required' => 'Bắt buộc phải chọn',
                'province_id.required' => 'Bắt buộc phải chọn',
                'district_id.required' => 'Bắt buộc phải chọn',
                'district_id.unique' => 'Đã tồn tại',
                'km.required' => 'Bắt buộc phải nhập',
                'km.min' => 'Bắt buộc phải nhập',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo thất bại!";
            return Response::json($json);
        }
        $name = DeliveryStartPoint::find($request->start_point_id)->name.' - '.($request->note ? $request->note.', ' : ''). ($request->ward_id ? Ward::find($request->ward_id)->name . ', ' : '') . District::find($request->district_id)->name.', '.Province::find($request->province_id)->name;
        $exist = ThisModel::where('name', $name)->first();
        if ($exist) {
            $json->success = false;
            $json->message = "Đã tồn tại";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
            $object = new ThisModel();
            $object->km = $request->km;
            $object->start_point_id = $request->start_point_id;
            $object->province_id = $request->province_id;
            $object->district_id = $request->district_id;
            $object->ward_id = $request->ward_id;
            $object->name = ($name);
            $object->note = $request->note;
            $object->is_urban = $request->is_urban == "true";
            $object->status = 1;

            $object->save();
            DB::commit();

            $json->success = true;
            $json->message = "Tạo thành công!";
            $json->data = $object;
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            $json->success = false;
            $json->message = "Có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    public function update(Request $request, $id)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'start_point_id' => 'required|exists:delivery_start_points,id',
                'province_id' => 'required|exists:provinces,id',
                'district_id' => 'required|exists:districts,id',
                'status' => 'required|in:0,1',
                'km' => 'required|numeric|min:1|max:999999999',
            ],
            [
                'start_point_id.required' => 'Bắt buộc phải chọn',
                'province_id.required' => 'Bắt buộc phải chọn',
                'district_id.required' => 'Bắt buộc phải chọn',
                'district_id.unique' => 'Đã tồn tại',
                'status.required' => 'Bắt buộc phải chọn',
                'km.required' => 'Bắt buộc phải nhập',
                'km.min' => 'Bắt buộc phải nhập',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa thất bại!";
            return Response::json($json);
        }

        $name = DeliveryStartPoint::find($request->start_point_id)->name.' - '.($request->note ? $request->note.', ' : ''). ($request->ward_id ? Ward::find($request->ward_id)->name . ', ' : '') . District::find($request->district_id)->name.', '.Province::find($request->province_id)->name;
        
        $exist = ThisModel::where('name', $name)->where('id', '!=', $id)->first();
        if ($exist) {
            $json->success = false;
            $json->message = "Đã tồn tại";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $object = ThisModel::findOrFail($id);
            $object->km = $request->km;
            $object->start_point_id = $request->start_point_id;
            $object->province_id = $request->province_id;
            $object->district_id = $request->district_id;
            $object->ward_id = $request->ward_id;
            $object->name = ($name);
            $object->status = $request->status;
            $object->note = $request->note;
            $object->is_urban = $request->is_urban == "true";
            $object->save();

            DB::commit();
            $json->success = true;
            $json->message = "Cập nhật thành công!";
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            $json->success = false;
            $json->message = "Có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    public function delete($id)
    {

        $object = ThisModel::findOrFail($id);
        $object->status = 0;
        $object->save();

        $message = array(
            "message" => "Xóa thành công!",
            "alert-type" => "success"
        );

        return redirect()->route('road.index')->with($message);
    }

    public function searchRoadByName(Request $request) {
        $json = new \stdClass();
        $json->success = true;
        $roads = Road::query()->where('status', 1);
        if (!empty($request->keywords)) {
            $roads = $roads->where('name', 'like', '%'.$request->keywords.'%');
        }

        $roads = $roads->select(['id', 'name as text'])->limit(10)->get();

        $json->data = $roads;
        return Response::json($json);
    }

    public function getRoadByProvince(Request $request) {
        $roads = Road::query()->where(['start_point_id'=> $request->start_point_id, 'province_id' => $request->province_id])
            ->get();

        return response()->json(['data' => $roads]);
    }
}
