<?php

namespace App\Http\Controllers\Common;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Mockery\Exception;
use Response;
use App\Model\Common\DeliveryStartPoint as ThisModel;
use Yajra\DataTables\DataTables;
use Validator;
use \stdClass;
use Auth;
use DB;
use App\Http\Controllers\Controller;

class DeliveryStartPointController extends Controller {

    public function index()
    {
        return view('common.delivery_start_points.index');
    }

    public function searchData(Request $request)
    {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('updated_by', function($object) {
                return $object->employee_update->fullname;
            })
            ->addColumn('action', function ($object) {
                return '<a href="javascript:void(0)" title="Sửa" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="'. route('deliveryStartPoint.delete', $object->id) .'" title="Xóa" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
            })
            ->addIndexColumn()
            ->make(true);
    }

    public function store(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => [
                    'required',
                    'max:255',
                    Rule::unique('delivery_start_points')
                ],
            ],
            [
                'name.required' => 'Bắt buộc phải nhập',
                'name.unique' => 'Đã tồn tại trên hệ thống',
                'name.max' => 'Nhập tối đa 255 ký tự',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo thất bại!";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
            $object = new ThisModel();

            $object->name = $request->name;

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
                'name' => [
                    'required',
                    'max:255',
                    Rule::unique('delivery_start_points')->ignore($id),
                ],
            ],
            [
                'name.required' => 'Bắt buộc phải nhập',
                'name.unique' => 'Đã tồn tại trên hệ thống',
                'name.max' => 'Nhập tối đa 255 ký tự',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa thất bại!";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
            $object = ThisModel::findOrFail($id);
            $object->name = $request->name;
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
        if ($object->canDelete()) {
            $object->delete();
            $message = array(
                "message" => "Xóa thành công!",
                "alert-type" => "success"
            );
        } else {
            $message = array(
                "message" => "Không thể xóa!",
                "alert-type" => "warning"
            );
        }
        return redirect()->route('deliveryStartPoint.index')->with($message);
    }
}
