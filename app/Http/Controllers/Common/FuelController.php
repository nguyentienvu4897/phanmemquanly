<?php

namespace App\Http\Controllers\Common;

use Illuminate\Http\Request;
use Response;
use App\Model\Common\Drive;
use App\Model\Common\Fuel as ThisModel;
use Yajra\DataTables\DataTables;
use Illuminate\Validation\Rule;
use Validator;
use stdClass;
use DB;
use Auth;
use App\Http\Controllers\Controller;

class FuelController extends Controller
{
    protected $view = 'common.fuels';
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
                    '<a href="'. route('fuel.delete', $object->id) .'" title="Xóa" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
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
                    'max:90',
                    'unique:fuels'
                ],
                'price' => 'required|numeric|min:1|max:999999999'
            ],
            [
                'name.required' => 'Bắt buộc phải nhập',
                'name.max' => 'Không quá 90 ký tự',
                'name.unique' => 'Đã tồn tại',
                'price.required' => 'Bắt buộc phải nhập',
                'price.min' => 'Bắt buộc phải nhập',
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
            $object->price = $request->price;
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
                'name' => [
                    'required',
                    'max:90',
                    'unique:vehicle_categories,name,'.$id,
                ],
                'price' => 'required|numeric|min:1|max:999999999',
                'status' => 'required|in:0,1'
            ],
            [
                'name.required' => 'Bắt buộc phải nhập',
                'name.max' => 'Không quá 90 ký tự',
                'name.unique' => 'Đã tồn tại',
                'price.required' => 'Bắt buộc phải nhập',
                'price.min' => 'Bắt buộc phải nhập',
                'status.required' => 'Bắt buộc phải chọn',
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
            $object->price = $request->price;
            $object->status = $request->status;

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

        return redirect()->route('fuel.index')->with($message);
    }
}
