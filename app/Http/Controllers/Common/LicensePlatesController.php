<?php

namespace App\Http\Controllers\Common;

use Illuminate\Http\Request;
use Response;
use App\Model\Common\Drive;
use App\Model\Common\LicensePlate;
use Yajra\DataTables\DataTables;
use Illuminate\Validation\Rule;
use Validator;
use stdClass;
use DB;
use Auth;
use App\Http\Controllers\Controller;

class LicensePlatesController extends Controller
{
        //Lấy danh sách
        public function index()
        {
            return view('common.license_plates.index');
        }

        // Hàm phân trang, search cho datatable.
        public function searchData(Request $request)
        {
            $license_plates = LicensePlate::where('status', 1);

            if (!empty($request->name)) {
                $license_plates = $license_plates->where('name', 'like','%'.$request->name.'%');
            }

            return Datatables::of($license_plates)

                ->editColumn('created_by', function ($license_plate) {
                    return $license_plate->employee_create->fullname;
                })
                ->editColumn('created_at', function ($license_plate) {
                    return \Carbon\Carbon::parse($license_plate->created_at)->format('d/m/Y');
                })
                ->addColumn('status', function ($license_plate) {
                    return $license_plate->status;
                })
                ->editColumn('updated_by', function ($license_plate) {
                    return $license_plate->employee_update->fullname;
                })
                ->editColumn('updated_at', function ($license_plate) {
                    return \Carbon\Carbon::parse($license_plate->updated_at)->format('d/m/Y');
                })

                ->addColumn('action', function ($license_plate) {
                    return '<a href="javascript:void(0)" title="Sửa" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ' .
                        '<a href="'. route('licensePlate.delete', $license_plate->id) .'" title="Xóa" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
                })
                ->addIndexColumn()
                ->make(true);
        }

        // Hàm tạo mới
        public function store(Request $request)
        {
            $validate = Validator::make(
                $request->all(),
                [
                    'name' => [
                        'required',
                        'max:90',
                        'unique:license_plates'
                    ],
                    'note' => [
                        'max:255'
                    ]
                ],
                [
                    'name.required' => 'Bắt buộc phải nhập',
                    'name.max' => 'Không quá 90 ký tự',
                    'name.unique' => 'Đã tồn tại',
                    'note.max' => 'Không quá 255 ký tự',
                ]
            );

            $json = new stdClass();

            if ($validate->fails()) {
                $json->success = false;
                $json->errors = $validate->errors();
                $json->message = "Tạo biển số xe thất bại!";
                return Response::json($json);
            }
            DB::beginTransaction();
            try {
                $license_plate = new LicensePlate;

                $license_plate->name = $request->name;
                $license_plate->note = $request->note;
                $license_plate->status = 1;

                $license_plate->save();
                DB::commit();

                $json->success = true;
                $json->message = "Tạo biển số xe thành công!";
                $json->data = $license_plate;
                return Response::json($json);
            } catch (Exception $e) {
                DB::rollBack();
                $json->success = false;
                $json->message = "Có lỗi xảy ra!";
                return Response::json($json);
            }
        }

        //    Hàm Update biển số xe
        public function update(Request $request, $id)
        {
            $validate = Validator::make(
                $request->all(),
                [
                    'name' => [
                        'required',
                        'max:90',
                        'unique:license_plates,name,'.$id,
                    ],
                    'note' => [
                        'max:255'
                    ]
                ],
                [
                    'name.required' => 'Bắt buộc phải nhập',
                    'name.max' => 'Không quá 90 ký tự',
                    'name.unique' => 'Đã tồn tại',
                    'note.max' => 'Không quá 255 ký tự',
                ]
            );

            $json = new stdClass();

            if ($validate->fails()) {
                $json->success = false;
                $json->errors = $validate->errors();
                $json->message = "Sửa biển số xe thất bại!";
                return Response::json($json);
            }
            DB::beginTransaction();
            try {
                $license_plate = LicensePlate::findOrFail($id);
                $license_plate->name = $request->name;
                $license_plate->note = $request->note;

                $license_plate->save();
                DB::commit();
                $json->success = true;
                $json->message = "Cập nhật biển số xe thành công!";
                return Response::json($json);
            } catch (Exception $e) {
                DB::rollBack();
                $json->success = false;
                $json->message = "Có lỗi xảy ra!";
                return Response::json($json);
            }
        }

        //    Hàm xóa biển số xe
        public function delete($id)
        {

            $license_plate = LicensePlate::findOrFail($id);
            $license_plate->status = 0;
            $license_plate->save();

            $message = array(
                "message" => "Xóa biển số xe thành công!",
                "alert-type" => "success"
            );

            return redirect()->route('licensePlate.index')->with($message);
        }
}
