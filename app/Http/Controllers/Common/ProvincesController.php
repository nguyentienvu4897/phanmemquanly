<?php

namespace App\Http\Controllers\Common;

use App\Model\Common\Province;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Mockery\Exception;
use Response;
use Yajra\DataTables\DataTables;
use Validator;
use stdClass;
use DB;
use Auth;
use App\Http\Controllers\Controller;

class ProvincesController extends Controller
{
    //Lấy danh sách Tỉnh
    public function index()
    {
        return view('common.provinces.index');
    }

    // Hàm phân trang, search cho datatable.
    public function searchData(Request $request)
    {
        $provinces = Province::select([
            'id',
            'name',
            'nation_id',
            'area_id',
            'status',
            'license_plate'
        ]);

        if (!empty($request->get('nationality'))) {
            $provinces = $provinces->where('nation_id', $request->get('nationality'));
        }

        if (!empty($request->get('name'))) {
            $provinces = $provinces->where('name', 'like', '%' . $request->get('name') . '%');
        }

        if ($request->status === 0 || $request->status === '0' || !empty($request->status)) {
            $provinces = $provinces->where('status', $request->status);
        }

        if (empty($request->get('order'))) {
            $provinces = $provinces->orderBy('created_at', 'DESC');
        }

        return Datatables::of($provinces)
            ->editColumn('nation_name', function ($province) {
                return $province->nation->name;
            })
            ->addColumn('area_value', function ($province) {
                return $province->area_id ?? '';
            })
            ->editColumn('area_name', function ($province) {
                return $province->area_id ? $province->area->name : '';
            })
            ->addColumn('action', function ($province) {
                return '<a href="javascript:void(0)" title="Sửa tỉnh" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="'. route('provinceDelete', $province->id) .'" title="Xóa tỉnh" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
            })
            ->addColumn('nation_value', function ($province) {
                return $province->nation_id;
            })
            ->addColumn('status_value', function ($province) {
                return $province->status;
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

    // Hàm tạo mới 1 tỉnh
    public function store(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => [
                    'required',
                    'max:255',
                    Rule::unique('provinces')
                ],
                'nation' => 'required',
                'area' => 'required',
                'license_plate' => 'required|numeric'
            ],
            [
                'name.required' => 'Tên Tỉnh bắt buộc phải nhập',
                'name.unique' => 'Tên Tỉnh đã tồn tại trên hệ thống',
                'name.max' => 'Tên Tỉnh chỉ nhập tối đa 255 ký tự',
                'nation.required' => 'Chưa chọn Quốc gia',
                'area.required' => 'Chưa chọn Khu vực',
                'license_plate.required' => 'Bắt buộc phải nhập',
                'license_plate.numeric' => 'Không hợp lệ'
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo Tỉnh thất bại!";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
            $province = new Province();

            $province->name = $request->name;
            $province->nation_id = $request->nation;
            $province->area_id = $request->area;
            $province->license_plate = $request->license_plate;
            $province->status = 1;
            $province->created_by = Auth::user()->id;
            $province->save();
            DB::commit();

            $json->success = true;
            $json->message = "Tạo Tỉnh thành công!";
            $json->data = $province;
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            $json->success = false;
            $json->message = "Có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    //    Hàm Update sửa Tỉnh
    public function update(Request $request, $id)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => [
                    'required',
                    'max:255',
                    Rule::unique('provinces')->ignore($id),
                ],
                'nation' => 'required',
                'area' => 'required',
                'license_plate' => 'required|numeric'
            ],
            [
                'name.required' => 'Tên Tỉnh bắt buộc phải nhập',
                'name.unique' => 'Tên Tỉnh đã tồn tại trên hệ thống',
                'name.max' => 'Tên Tỉnh chỉ nhập tối đa 255 ký tự',
                'nation.required' => 'Chưa chọn Quốc gia',
                'area.required' => 'Chưa chọn Khu vực',
                'license_plate.required' => 'Bắt buộc phải nhập',
                'license_plate.numeric' => 'Không hợp lệ'
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa Tỉnh thất bại!";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
            $province = Province::findOrFail($id);
            $province->name = $request->name;
            $province->nation_id = $request->nation;
            $province->area_id = $request->area;
            $province->license_plate = $request->license_plate;
            $province->status = $request->status;
            $province->updated_by = Auth::user()->id;
            $province->save();
            DB::commit();
            $json->success = true;
            $json->message = "Cập nhật Tỉnh thành công!";
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            $json->success = false;
            $json->message = "Có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    //    Hàm xóa Tỉnh
    public function delete($id)
    {
        $province = Province::findOrFail($id);
        $province->status = 0;
        $province->save();

        $message = array(
            "message" => "Xóa Tỉnh thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('provincesIndex')->with($message);
    }

    public function getDataForEdit(Request $request)
    {
        $json = new stdClass();
        $province = Province::findOrFail($request->id);
        $province->nation_value = $province->nation_id ?? '';
        $province->area_value = $province->area_id ?? '';
        $province->status_value = $province->status ?? '';

        $json->success = true;
        $json->message = "Thao tác thành công!";
        $json->data = $province;
        return Response::json($json);
    }
}
