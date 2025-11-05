<?php

namespace App\Http\Controllers\Common;

use App\ExcelImports\NationImport;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use Mockery\Exception;
use Response;
use App\Model\Common\Nation as ThisModel;
use Yajra\DataTables\DataTables;
use Validator;
use \stdClass;
use Auth;
use DB;
use App\Http\Controllers\Controller;

class NationsController extends Controller {
    //Lấy danh sách Quốc gia
    public function index()
    {
        return view('common.nations.index');
    }

    // Hàm phân trang, search cho datatable.
    public function searchData(Request $request)
    {
        $objects = ThisModel::select([
            'id',
            'name',
            'status',
            'country_code',
            'postal_code',
        ]);

        if (!empty($request->get('name'))) {
            $objects = $objects->where('name', 'like', '%' . $request->get('name') . '%');
        }

        if ($request->status === 0 || $request->status === '0' || !empty($request->status)) {
            $objects = $objects->where('status', $request->status);
        }

        if (empty($request->get('order'))) {
            $objects = $objects->orderBy('created_at', 'DESC');
        }

        return Datatables::of($objects)
            ->addColumn('action', function ($object) {
                return '<a href="javascript:void(0)" title="Sửa quốc gia" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="'. route('nationDelete', $object->id) .'" title="Xóa quốc gia" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
            })
            ->addColumn('status_value', function ($object) {
                return $object->status;
            })
            ->editColumn('status', function ($hamlet) {
                if ($hamlet->status == 1) {
                    return '<span class="bg-success status-span">Hoạt động</span>';
                } else {
                    return '<span class="bg-danger status-span">Khóa</span>';
                }
            })
            ->rawColumns(['status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    // Hàm tạo mới 1 quốc gia
    public function store(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => [
                    'required',
                    'max:255',
                    Rule::unique('nations')
                ],
                'country_code' => [
                    'required',
                    'max:255',
                    Rule::unique('nations')
                ],
            ],
            [
                'name.required' => 'Tên Quốc gia bắt buộc phải nhập',
                'country_code.required' => 'Mã Quốc gia bắt buộc phải nhập',
                'name.unique' => 'Tên Quốc gia đã tồn tại trên hệ thống',
                'country_code.unique' => 'Mã Quốc gia đã tồn tại trên hệ thống',
                'name.max' => 'Tên Quốc gia chỉ nhập tối đa 255 ký tự',
                'country_code.max' => 'Mã Quốc gia chỉ nhập tối đa 255 ký tự',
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
            $object->country_code = $request->country_code;
            $object->postal_code = $request->postal_code;
            $object->status = 1;
            $object->created_by = Auth::user()->id;
            $object->save();
            DB::commit();

            $json->success = true;
            $json->message = "Tạo Quốc gia thành công!";
            $json->data = $object;
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            $json->success = false;
            $json->message = "Có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    //    Hàm Update sửa Quốc gia
    public function update(Request $request, $id)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => [
                    'required',
                    'max:255',
                    Rule::unique('nations')->ignore($id),
                ],
                'country_code' => [
                    'required',
                    'max:255',
                    Rule::unique('nations')->ignore($id),
                ],
            ],
            [
                'name.required' => 'Tên Quốc gia bắt buộc phải nhập',
                'country_code.required' => 'Mã Quốc gia bắt buộc phải nhập',
                'name.unique' => 'Tên Quốc gia đã tồn tại trên hệ thống',
                'country_code.unique' => 'Mã Quốc gia đã tồn tại trên hệ thống',
                'name.max' => 'Tên Quốc gia chỉ nhập tối đa 255 ký tự',
                'country_code.max' => 'Mã Quốc gia chỉ nhập tối đa 255 ký tự',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa Quốc gia thất bại!";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
            $object = ThisModel::findOrFail($id);
            $object->name = $request->name;
            $object->country_code = $request->country_code;
            $object->postal_code = $request->postal_code;
            $object->status = $request->status;
            $object->updated_by = Auth::user()->id;
            $object->save();
            DB::commit();
            $json->success = true;
            $json->message = "Cập nhật Quốc gia thành công!";
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            $json->success = false;
            $json->message = "Có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    //    Hàm xóa Quốc giá
    public function delete($id)
    {
        $object = ThisModel::findOrFail($id);
        $object->status = 0;
        $object->save();

        $message = array(
            "message" => "Xóa Quốc gia thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('nationsIndex')->with($message);
    }

    public function import(Request $request) {
        $validate = Validator::make(
            $request->all(),
            [
                'file' => 'required|file|mimes:xlsx,xls',
            ],
            [
                'file.required' => 'Không được để trống',
                'file.file' => 'Không hợp lệ',
                'file.mimes' => 'Không hợp lệ',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Import thất bại!";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {

            $import = new NationImport();
            Excel::import($import, $request->file('file'));

            DB::commit();

            $json->success = true;
            $json->invalid_rows = $import->getInvalidRows();

            $json->message = "Import thành công!";
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            $json->success = false;
            $json->message = "Đã có lỗi xảy ra!";
            return Response::json($json);
        }
    }
}
