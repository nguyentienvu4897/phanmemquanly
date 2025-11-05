<?php

namespace App\Http\Controllers\Common;

use Illuminate\Http\Request;
use Response;
use App\Model\Common\Drive;
use App\Model\Common\VehicleBrand;
use Yajra\DataTables\DataTables;
use Illuminate\Validation\Rule;
use Validator;
use stdClass;
use DB;
use Auth;
use App\Http\Controllers\Controller;

class VehicleBrandController extends Controller
{
        public function index()
        {
            return view('common.vehicle_brands.index');
        }

        // Hàm phân trang, search cho datatable.
        public function searchData(Request $request)
        {
            $vehicle_brands = VehicleBrand::query()->with('manufact') ;

            if (!empty($request->name)) {
                $vehicle_brands = $vehicle_brands->where('name', 'like','%'.$request->name.'%');
            }

            if (!empty($request->vehicle_manufact)) {
                $vehicle_brands = $vehicle_brands->where('vehicle_manufact_id', $request->vehicle_manufact);
            }

            if (empty($request->get('order'))) {
                $vehicle_brands = $vehicle_brands->orderBy('created_at', 'DESC');
            }

            return Datatables::of($vehicle_brands)
                ->editColumn('vehicle_manufact', function ($vehicle_brand) {
                    return $vehicle_brand->manufact->name;
                })
                ->editColumn('created_by', function ($vehicle_brand) {
                    return $vehicle_brand->employee_create->fullname;
                })
                ->editColumn('created_at', function ($vehicle_brand) {
                    return \Carbon\Carbon::parse($vehicle_brand->created_at)->format('d/m/Y');
                })
                ->addColumn('status', function ($vehicle_brand) {
                    return $vehicle_brand->status;
                })
                ->editColumn('updated_by', function ($vehicle_brand) {
                    return $vehicle_brand->employee_update->fullname;
                })
                ->editColumn('updated_at', function ($vehicle_brand) {
                    return \Carbon\Carbon::parse($vehicle_brand->updated_at)->format('d/m/Y');
                })
                ->addColumn('action', function ($vehicle_brand) {
                    return '<a href="javascript:void(0)" title="Sửa" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ' .
                        '<a href="'. route('vehicleBrand.delete', $vehicle_brand->id) .'" title="Xóa" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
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
                         function ($attribute, $value, $fail) use ($request) {
                             $brand = VehicleBrand::query()->where(
                                 [
                                     'name' => $value,
                                     'vehicle_manufact_id' =>  $request->manufact
                                 ]
                             )->exists();
                             if($brand) {
                                 return $fail('Đã tồn tại');
                             }
                         }
                    ],
                    'note' => [
                        'max:255'
                    ],
                    'manufact' => 'required|exists:vehicle_manufacts,id'
                ],
                [
                    'name.required' => 'Bắt buộc phải nhập',
                    'name.max' => 'Không quá 90 ký tự',
                    'name.unique' => 'Đã tồn tại',
                    'note.max' => 'Không quá 255 ký tự',
                    'manufact.required' => 'Bắt buộc phải nhập',
                    'manufact.exists' => 'Không hợp lệ',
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
                $vehicle_brand = new VehicleBrand;

                $vehicle_brand->name = $request->name;
                $vehicle_brand->note = $request->note;
                $vehicle_brand->vehicle_manufact_id = $request->manufact;
                $vehicle_brand->status = 1;

                $vehicle_brand->save();
                DB::commit();

                $json->success = true;
                $json->message = "Tạo thành công !";
                $json->data = $vehicle_brand;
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
                        function ($attribute, $value, $fail) use ($request, $id) {
                            $exists = VehicleBrand::query()->whereNotIn('id', [$id])->where([
                                'name' => $value,
                                'vehicle_manufact_id' => $request->manufact,
                            ])->exists();

                            if($exists) {
                                return $fail('Đã tồn tại');
                            }

                        }
                    ],
                    'note' => [
                        'max:255'
                    ],
                    'manufact' => 'required|exists:vehicle_manufacts,id'
                ],
                [
                    'name.required' => 'Bắt buộc phải nhập',
                    'name.max' => 'Không quá 90 ký tự',
                    'name.unique' => 'Đã tồn tại',
                    'note.max' => 'Không quá 255 ký tự',
                    'manufact.required' => 'Bắt buộc phải nhập',
                    'manufact.exists' => 'Không hợp lệ',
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
                $vehicle_brand = VehicleBrand::findOrFail($id);
                $vehicle_brand->name = $request->name;
                $vehicle_brand->vehicle_manufact_id = $request->manufact;
                $vehicle_brand->note = $request->note;

                $vehicle_brand->save();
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
            $vehicle_brand = VehicleBrand::findOrFail($id);
            $vehicle_brand->status = 0;
            $vehicle_brand->save();

            $message = array(
                "message" => "Xóa thành công!",
                "alert-type" => "success"
            );

            return redirect()->route('vehicleBrand.index')->with($message);
        }
}
