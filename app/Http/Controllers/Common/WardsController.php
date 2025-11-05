<?php

namespace App\Http\Controllers\Common;

use Illuminate\Http\Request;
use Response;
use App\Model\Common\Ward;
use Yajra\DataTables\DataTables;
use Illuminate\Validation\Rule;
use Validator;
use stdClass;
use DB;
use Auth;
use App\Http\Controllers\Controller;

class WardsController extends Controller
{
    //Lấy danh sách xã
    public function index()
    {
        return view('common.wards.index');
    }

    // Hàm phân trang, search cho datatable.
    public function searchData(Request $request)
    {
        $wards = Ward::select([
            'id',
            'name',
            'district_id',
            'status',
        ]);

        if (!empty($request->get('nationality'))) {
            $wards = $wards->whereHas('district.province.nation', function ($query) use ($request) {
                $query->where('id', $request->get('nationality'));
            });
        }

        if (!empty($request->get('province'))) {
            $wards = $wards->whereHas('district.province', function ($query) use ($request) {
                $query->where('id', $request->get('province'));
            });
        }

        if (!empty($request->get('district'))) {
            $wards = $wards->whereHas('district', function ($query) use ($request) {
                $query->where('id', $request->get('district'));
            });
        }

        if (!empty($request->get('name'))) {
            $wards = $wards->where('name', 'like', '%' . $request->get('name') . '%');
        }

        if ($request->status === 0 || $request->status === '0' || !empty($request->status)) {
            $wards = $wards->where('status', $request->status);
        }

        if (empty($request->get('order'))) {
            $wards = $wards->orderBy('created_at', 'DESC');
        }

        return Datatables::of($wards)
            ->editColumn('district_name', function ($ward) {
                return $ward->district->name;
            })
            ->editColumn('province_name', function ($ward) {
                return $ward->district->province->name;
            })
            ->editColumn('nation_name', function ($ward) {
                return $ward->district->province->nation->name;
            })
            ->addColumn('action', function ($ward) {
                return '<a href="javascript:void(0)" title="Sửa xã" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="'. route('wardDelete', $ward->id) .'" title="Xóa xã" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
            })
            ->addColumn('district_value', function ($ward) {
                return $ward->district_id;
            })
            ->addColumn('status_value', function ($ward) {
                return $ward->status;
            })
            ->addColumn('status', function ($ward) {
                if ($ward->status == 1) {
                    return '<span class="bg-success status-span">Hoạt động</span>';
                } else {
                    return '<span class="bg-danger status-span">Khóa</span>';
                }
            })
            ->rawColumns(['status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    // Hàm tạo mới 1 xã
    public function store(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'district' => 'required',
                'name' => [
                    'required',
                    'max:255',
                    Rule::unique('wards')->where(function ($query) use ($request) {
                        return $query->where('district_id', $request->district);
                    }),
                ],
            ],
            [
                'name.required' => 'Tên xã bắt buộc phải nhập',
                'name.unique' => 'Tên xã đã tồn tại trên hệ thống',
                'name.max' => 'Tên xã chỉ nhập tối đa 255 ký tự',
                'district.required' => 'Chưa chọn Huyện',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo xã thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $ward = new Ward();

            $ward->name = $request->name;
            $ward->district_id = $request->district;
            $ward->status = 1;
            $ward->created_by = Auth::user()->id;
            $ward->save();
            DB::commit();

            $json->success = true;
            $json->message = "Tạo xã thành công!";
            $json->data = $ward;
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            $json->success = false;
            $json->message = "Có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    //    Hàm Update sửa xã
    public function update(Request $request, $id)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'district' => 'required',
                'name' => [
                    'required',
                    'max:255',
                    Rule::unique('wards')->where(function ($query) use ($request) {
                        return $query->where('district_id', $request->district);
                    })->ignore($id),
                ],
            ],
            [
                'name.required' => 'Tên xã bắt buộc phải nhập',
                'name.unique' => 'Tên xã đã tồn tại trên hệ thống',
                'name.max' => 'Tên xã chỉ nhập tối đa 255 ký tự',
                'district.required' => 'Chưa chọn huyện',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa xã thất bại!";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
            $ward = Ward::findOrFail($id);
            $ward->name = $request->name;
            $ward->district_id = $request->district;
            $ward->status = $request->status;
            $ward->updated_by = Auth::user()->id;
            $ward->save();
            DB::commit();
            $json->success = true;
            $json->message = "Cập nhật xã thành công!";
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            $json->success = false;
            $json->message = "Có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    //    Hàm xóa xã
    public function delete($id)
    {
        $ward = Ward::findOrFail($id);
        $ward->status = 0;
        $ward->save();
        $message = array(
            "message" => "Xóa xã thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('wardsIndex')->with($message);
    }
}
