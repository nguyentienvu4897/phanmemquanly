<?php

namespace App\Http\Controllers\Common;

use Illuminate\Http\Request;
use Response;
use App\Model\Common\Drive;
use App\Model\Common\VehicleManufact;
use Yajra\DataTables\DataTables;
use Illuminate\Validation\Rule;
use Validator;
use stdClass;
use DB;
use Auth;
use App\Http\Controllers\Controller;

class VehicleManufactController extends Controller
{
        //Lấy danh sách
        public function index()
        {
            return view('common.vehicle_manufacts.index');
        }

        // Hàm phân trang, search cho datatable.
        public function searchData(Request $request)
        {
            $vehicle_manufacts = VehicleManufact::where('status', 1);

            if (!empty($request->name)) {
                $vehicle_manufacts = $vehicle_manufacts->where('name', 'like','%'.$request->name.'%');
            }

            return Datatables::of($vehicle_manufacts)

                ->editColumn('created_by', function ($vehicle_manufact) {
                    return $vehicle_manufact->employee_create->fullname;
                })
                ->editColumn('created_at', function ($vehicle_manufact) {
                    return \Carbon\Carbon::parse($vehicle_manufact->created_at)->format('d/m/Y');
                })
                ->addColumn('status', function ($vehicle_manufact) {
                    return $vehicle_manufact->status;
                })
                ->editColumn('updated_by', function ($vehicle_manufact) {
                    return $vehicle_manufact->employee_update->fullname;
                })
                ->editColumn('updated_at', function ($vehicle_manufact) {
                    return \Carbon\Carbon::parse($vehicle_manufact->updated_at)->format('d/m/Y');
                })

                ->addColumn('action', function ($vehicle_manufact) {
                    return '<a href="javascript:void(0)" title="Sửa" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ' .
                        '<a href="'. route('vehicleManufact.delete', $vehicle_manufact->id) .'" title="Xóa" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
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
                        'unique:vehicle_manufacts'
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
                $json->message = "Tạo hãng xe thất bại!";
                return Response::json($json);
            }
            DB::beginTransaction();
            try {
                $vehicle_manufact = new VehicleManufact;

                $vehicle_manufact->name = $request->name;
                $vehicle_manufact->note = $request->note;
                $vehicle_manufact->status = 1;

                $vehicle_manufact->save();
                DB::commit();

                $json->success = true;
                $json->message = "Tạo hãng xe thành công!";
                $json->data = $vehicle_manufact;
                return Response::json($json);
            } catch (Exception $e) {
                DB::rollBack();
                $json->success = false;
                $json->message = "Có lỗi xảy ra!";
                return Response::json($json);
            }
        }

        //    Hàm Update hãng xe
        public function update(Request $request, $id)
        {
            $validate = Validator::make(
                $request->all(),
                [
                    'name' => [
                        'required',
                        'max:90',
                        'unique:vehicle_manufacts,name,'.$id,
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
                $json->message = "Sửa hãng xe thất bại!";
                return Response::json($json);
            }
            DB::beginTransaction();
            try {
                $vehicle_manufact = VehicleManufact::findOrFail($id);
                $vehicle_manufact->name = $request->name;
                $vehicle_manufact->note = $request->note;

                $vehicle_manufact->save();
                DB::commit();
                $json->success = true;
                $json->message = "Cập nhật hãng xe thành công!";
                return Response::json($json);
            } catch (Exception $e) {
                DB::rollBack();
                $json->success = false;
                $json->message = "Có lỗi xảy ra!";
                return Response::json($json);
            }
        }

        //    Hàm xóa hãng xe
        public function delete($id)
        {

            $vehicle_manufact = VehicleManufact::findOrFail($id);
            $vehicle_manufact->status = 0;
            $vehicle_manufact->save();

            $message = array(
                "message" => "Xóa hãng xe thành công!",
                "alert-type" => "success"
            );

            return redirect()->route('vehicleManufact.index')->with($message);
        }

        public function brands($id) {
            $vehicle_manufact = VehicleManufact::findOrFail($id);
            $brands = $vehicle_manufact->brands->toArray();
            $json = new stdClass();
            $json->success = true;
            $json->data = $brands;
            return Response::json($json);
        }
}
