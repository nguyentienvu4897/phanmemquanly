<?php

namespace App\Http\Controllers\Common;

use Illuminate\Http\Request;
use Response;
use App\Model\Common\Drive;
use Yajra\DataTables\DataTables;
use Illuminate\Validation\Rule;
use Validator;
use stdClass;
use DB;
use Auth;
use App\Http\Controllers\Controller;

class DrivesController extends Controller
{
    //Lấy danh sách huyện
    public function index()
    {
        return view('common.drives.index');
    }

    // Hàm phân trang, search cho datatable.
    public function searchData(Request $request)
    {
        $drives = Drive::where('status', 1);

        if (!empty($request->name)) {
            $drives = $drives->where('name', 'like','%'.$request->name.'%');
        }

        if (!empty($request->phone)) {
            $drives = $drives->where('phone', 'like','%'.$request->phone.'%');
        }

        return Datatables::of($drives)
            ->addColumn('action', function ($drive) {
                return '<a href="javascript:void(0)" title="Sửa" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="'. route('drives.delete', $drive->id) .'" title="Xóa" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
            })
            ->make(true);
    }

    // Hàm tạo mới 1 huyện
    public function store(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'phone' => [
                    'required',
                    'max:12'
                ],
                'birth_year' => [
                    'required',
                    'max:4',
                    'min:4',
                ],
                'name' => [
                    'required',
                    'max:255'
                ],
                'driver_license' => [
                    'required',
                    'max:20'
                ],
                'id_card' => [
                    'required',
                    'max:20'
                ]
            ],
            [
                'name.required' => 'Bắt buộc phải nhập',
                'name.max' => 'Không hợp lệ',
                'driver_license.required' => 'Bắt buộc phải nhập',
                'driver_license.max' => 'Không hợp lệ',
                'id_card.required' => 'Bắt buộc phải nhập',
                'id_card.max' => 'Không hợp lệ',
                'phone.required' => 'Bắt buộc phải nhập',
                'phone.max' => 'Không hợp lệ',
                'birth_year.required' => 'Bắt buộc phải nhập',
                'birth_year.max' => 'Không hợp lệ',
                'birth_year.min' => 'Không hợp lệ',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo lái xe thất bại!";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
            $drive = new Drive();

            $drive->name = $request->name;
            $drive->phone = $request->phone;
            $drive->birth_year = $request->birth_year;
            $drive->id_card = $request->id_card;
            $drive->driver_license = $request->driver_license;
            $drive->created_by = Auth::user()->id;
            $drive->save();
            DB::commit();

            $json->success = true;
            $json->message = "Tạo lái xe thành công!";
            $json->data = $drive;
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
                'phone' => [
                    'required',
                    'max:12'
                ],
                'birth_year' => [
                    'required',
                    'max:4',
                    'min:4',
                ],
                'name' => [
                    'required',
                    'max:255'
                ],
                'driver_license' => [
                    'required',
                    'max:20'
                ],
                'id_card' => [
                    'required',
                    'max:20'
                ]
            ],
            [
                'name.required' => 'Bắt buộc phải nhập',
                'name.max' => 'Không hợp lệ',
                'driver_license.required' => 'Bắt buộc phải nhập',
                'driver_license.max' => 'Không hợp lệ',
                'id_card.required' => 'Bắt buộc phải nhập',
                'id_card.max' => 'Không hợp lệ',
                'phone.required' => 'Bắt buộc phải nhập',
                'phone.max' => 'Không hợp lệ',
                'birth_year.required' => 'Bắt buộc phải nhập',
                'birth_year.max' => 'Không hợp lệ',
                'birth_year.min' => 'Không hợp lệ',
            ]
        );


        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa lái xe thất bại!";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
            $drive = Drive::findOrFail($id);
            $drive->name = $request->name;
            $drive->phone = $request->phone;
            $drive->birth_year = $request->birth_year;
            $drive->id_card = $request->id_card;
            $drive->driver_license = $request->driver_license;
            $drive->updated_by = Auth::user()->id;
            $drive->save();
            DB::commit();
            $json->success = true;
            $json->message = "Cập nhật lái xe thành công!";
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
        $drive = Drive::findOrFail($id);
        $drive->status = 0;
        $drive->save();
        $message = array(
            "message" => "Xóa lái xe thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('drives.index')->with($message);
    }
}
