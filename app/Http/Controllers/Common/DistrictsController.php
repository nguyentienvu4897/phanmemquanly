<?php

namespace App\Http\Controllers\Common;

use Illuminate\Http\Request;
use Response;
use App\Model\Common\District;
use Yajra\DataTables\DataTables;
use Illuminate\Validation\Rule;
use Validator;
use stdClass;
use DB;
use Auth;
use App\Http\Controllers\Controller;

class DistrictsController extends Controller
{
    //Lấy danh sách huyện
    public function index()
    {
        return view('common.districts.index');
    }

    // Hàm phân trang, search cho datatable.
    public function searchData(Request $request)
    {
        $districts = District::select([
            'id',
            'name',
            'province_id',
            'status',
        ]);

        if (!empty($request->get('province'))) {
            $districts = $districts->where('province_id', $request->get('province'));
        }

        if (!empty($request->get('nationality'))) {
            $districts = $districts->whereHas('province', function ($query) use ($request) {
                $query->where('nation_id', $request->get('nationality'));
            });
        }

        if (!empty($request->get('name'))) {
            $districts = $districts->where('name', 'like', '%' . $request->get('name') . '%');
        }

        if ($request->status === 0 || $request->status === '0' || !empty($request->status)) {
            $districts = $districts->where('status', $request->status);
        }

        if (empty($request->get('order'))) {
            $districts = $districts->orderBy('created_at', 'DESC');
        }

        return Datatables::of($districts)
            ->editColumn('province_name', function ($district) {
                return $district->province ? $district->province->name : '';
            })
            ->editColumn('nation_name', function ($district) {
                return $district->province ? $district->province->nation->name : '';
            })
            ->addColumn('action', function ($district) {
                return '<a href="javascript:void(0)" title="Sửa huyện" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="'. route('districtDelete', $district->id) .'" title="Xóa huyện" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
            })
            ->addColumn('province_value', function ($district) {
                return $district->province_id;
            })
            ->addColumn('status_value', function ($district) {
                return $district->status;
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

    // Hàm tạo mới 1 huyện
    public function store(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'province' => 'required',
                'name' => [
                    'required',
                    'max:255',
                    Rule::unique('districts')->where(function ($query) use ($request) {
                        return $query->where('province_id', $request->province);
                    }),
                ],
            ],
            [
                'name.required' => 'Bắt buộc phải nhập',
                'name.unique' => 'Đã tồn tại trên hệ thống',
                'name.max' => 'Nhập tối đa 255 ký tự',
                'province.required' => 'Chưa chọn Tỉnh',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo Huyện thất bại!";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
            $district = new District();

            $district->name = $request->name;
            $district->province_id = $request->province;
            $district->status = 1;
            $district->created_by = Auth::user()->id;
            $district->save();
            DB::commit();

            $json->success = true;
            $json->message = "Tạo Huyện thành công!";
            $json->data = $district;
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            $json->success = false;
            $json->message = "Có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    //    Hàm Update sửa Huyện
    public function update(Request $request, $id)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'province' => 'required',
                'name' => [
                    'required',
                    'max:255',
                    Rule::unique('districts')->where(function ($query) use ($request) {
                        return $query->where('province_id', $request->province);
                    })->ignore($id),
                ],
            ],
            [
                'name.required' => 'Bắt buộc phải nhập',
                'name.unique' => 'Đã tồn tại trên hệ thống',
                'name.max' => 'Nhập tối đa 255 ký tự',
                'province.required' => 'Chưa chọn Tỉnh',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa Huyện thất bại!";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
            $district = District::findOrFail($id);
            $district->name = $request->name;
            $district->province_id = $request->province;
            $district->status = $request->status;
            $district->updated_by = Auth::user()->id;
            $district->save();
            DB::commit();
            $json->success = true;
            $json->message = "Cập nhật Huyện thành công!";
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            $json->success = false;
            $json->message = "Có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    //    Hàm xóa Huyện
    public function delete($id)
    {
        $district = District::findOrFail($id);
        $district->status = 0;
        $district->save();
        $message = array(
            "message" => "Xóa Huyện thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('districtsIndex')->with($message);
    }
}
