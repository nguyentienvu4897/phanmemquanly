<?php

namespace App\Http\Controllers\Common;

use App\ExcelImports\VehicleBrandImport;
use App\ExcelImports\VehicleModelImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Response;
use App\Model\Common\Drive;
use App\Model\Common\VehicleBrand;
use App\Model\Common\VehicleModel;
use Yajra\DataTables\DataTables;
use Illuminate\Validation\Rule;
use Validator;
use stdClass;
use DB;
use Auth;
use App\Http\Controllers\Controller;

class VehicleModelController extends Controller
{
        //Lấy danh sách
        public function index()
        {
            return view('common.vehicle_models.index');
        }

        // Hàm phân trang, search cho datatable.
        public function searchData(Request $request)
        {
            $vehicle_models = VehicleModel::query()->with(['manufact', 'brand']);

            if (!empty($request->name)) {
                $vehicle_models = $vehicle_models->where('name', 'like','%'.$request->name.'%');
            }

            if (!empty($request->vehicle_manufact)) {
                $vehicle_models = $vehicle_models->where('vehicle_manufact_id', $request->vehicle_manufact);
            }

            if (!empty($request->vehicle_brand)) {
                $vehicle_models = $vehicle_models->where('vehicle_brand_id', $request->vehicle_brand);
            }

            if (empty($request->get('order'))) {
                $vehicle_models = $vehicle_models->orderBy('created_at', 'DESC');
            }

            return Datatables::of($vehicle_models)
                ->editColumn('vehicle_manufact', function ($vehicle_model) {
                    return $vehicle_model->manufact->name;
                })
                ->editColumn('vehicle_brand', function ($vehicle_model) {
                    return $vehicle_model->brand->name;
                })
                ->editColumn('created_by', function ($vehicle_model) {
                    return $vehicle_model->employee_create->fullname;
                })
                ->editColumn('created_at', function ($vehicle_model) {
                    return \Carbon\Carbon::parse($vehicle_model->created_at)->format('d/m/Y');
                })
                ->addColumn('status', function ($vehicle_model) {
                    return $vehicle_model->status;
                })
                ->editColumn('updated_by', function ($vehicle_model) {
                    return $vehicle_model->employee_update->fullname;
                })
                ->editColumn('updated_at', function ($vehicle_model) {
                    return \Carbon\Carbon::parse($vehicle_model->updated_at)->format('d/m/Y');
                })
                ->addColumn('action', function ($vehicle_model) {
                    return '<a href="javascript:void(0)" title="Sửa" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ' .
                        '<a href="'. route('vehicleModel.delete', $vehicle_model->id) .'" title="Xóa" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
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
                        function ($attribute, $value, $fail) use ($request) {
                                $model = VehicleModel::query()->where([
                                    'name' => $value,
                                    'vehicle_manufact_id' => $request->vehicle_manufact_id,
                                    'vehicle_brand_id' => $request->vehicle_brand_id,
                                ])->exists();
                                if($model) {
                                    return $fail('Đã tồn tại');
                                }
                        }
                    ],
                    'note' => [
                        'max:255'
                    ],
                    'vehicle_manufact_id' => 'required|exists:vehicle_manufacts,id',
                    'vehicle_brand_id' => 'required|exists:vehicle_brands,id'
                ],
                [
                    'name.required' => 'Bắt buộc phải nhập',
                    'name.max' => 'Không quá 90 ký tự',
                    'name.unique' => 'Đã tồn tại',
                    'note.max' => 'Không quá 255 ký tự',
                    'vehicle_manufact_id.required' => 'Bắt buộc phải nhập',
                    'vehicle_manufact_id.exists' => 'Không hợp lệ',
                    'vehicle_brand_id.required' => 'Bắt buộc phải nhập',
                    'vehicle_brand_id.exists' => 'Không hợp lệ',

                ]
            );

            $json = new stdClass();

            if ($validate->fails()) {
                $json->success = false;
                $json->errors = $validate->errors();
                $json->message = "Tạo Model xe thất bại!";
                return Response::json($json);
            }
            DB::beginTransaction();
            try {
                $vehicle_model = new VehicleModel;

                $vehicle_model->name = $request->name;
                $vehicle_model->note = $request->note;
                $vehicle_model->vehicle_manufact_id = $request->vehicle_manufact_id;
                $vehicle_model->vehicle_brand_id = $request->vehicle_brand_id;
                $vehicle_model->status = 1;

                $vehicle_model->save();
                DB::commit();

                $json->success = true;
                $json->message = "Tạo Model xe thành công !";
                $json->data = $vehicle_model;
                return Response::json($json);
            } catch (Exception $e) {
                DB::rollBack();
                $json->success = false;
                $json->message = "Có lỗi xảy ra!";
                return Response::json($json);
            }
        }

        //    Hàm Update Model xe
        public function update(Request $request, $id)
        {
            $validate = Validator::make(
                $request->all(),
                [
                    'name' => [
                        'required',
                        'max:90',
                         function ($attribute, $value, $fail) use ($request, $id) {
                             $exists = VehicleModel::query()->whereNotIn('id', [$id])->where([
                                 'name' => $value,
                                 'vehicle_brand_id' => $request->vehicle_brand_id,
                                 'vehicle_manufact_id' => $request->vehicle_manufact_id,
                             ])->exists();

                             if($exists) {
                                 return $fail('Đã tồn tại');
                             }

                         }
                    ],
                    'note' => [
                        'max:255'
                    ],
                    'vehicle_manufact_id' => 'required|exists:vehicle_manufacts,id',
                    'vehicle_brand_id' => 'required|exists:vehicle_brands,id'
                ],
                [
                    'name.required' => 'Bắt buộc phải nhập',
                    'name.max' => 'Không quá 90 ký tự',
                    'name.unique' => 'Đã tồn tại',
                    'note.max' => 'Không quá 255 ký tự',
                    'vehicle_manufact_id.required' => 'Bắt buộc phải nhập',
                    'vehicle_manufact_id.exists' => 'Không hợp lệ',
                    'vehicle_brand_id.required' => 'Bắt buộc phải nhập',
                    'vehicle_brand_id.exists' => 'Không hợp lệ',

                ]
            );

            $json = new stdClass();

            if ($validate->fails()) {
                $json->success = false;
                $json->errors = $validate->errors();
                $json->message = "Sửa Model xe thất bại!";
                return Response::json($json);
            }
            DB::beginTransaction();
            try {
                $vehicle_model = VehicleModel::findOrFail($id);
                $vehicle_model->name = $request->name;
                $vehicle_model->note = $request->note;
                $vehicle_model->vehicle_manufact_id = $request->vehicle_manufact_id;
                $vehicle_model->vehicle_brand_id = $request->vehicle_brand_id;

                $vehicle_model->save();
                DB::commit();
                $json->success = true;
                $json->message = "Cập nhật Model xe thành công!";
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

            $vehicle_model = VehicleModel::findOrFail($id);
            $vehicle_model->status = 0;
            $vehicle_model->save();

            $message = array(
                "message" => "Xóa thành công!",
                "alert-type" => "success"
            );

            return redirect()->route('vehicleModel.index')->with($message);
        }

        public function viewImport() {
            return view('common.vehicle_models.view_import');
        }

        public function importVehicleBrand(Request $request) {

        $json = new stdClass();

        \Illuminate\Support\Facades\DB::beginTransaction();
        try {
            $import = new VehicleBrandImport();

            Excel::import($import, $request->file('import_file'));

            \Illuminate\Support\Facades\DB::commit();

            $json->success = true;
            $json->message = 'Import thành công';
            return Response::json($json);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            $json->success = false;
            $json->message = $e->getMessage();
            return Response::json($json);
        }
    }

        public function importVehicleModel(Request $request) {

        $json = new stdClass();

        \Illuminate\Support\Facades\DB::beginTransaction();
        try {
            $import = new VehicleModelImport();

            Excel::import($import, $request->file('import_file_2'));

            \Illuminate\Support\Facades\DB::commit();

            $json->success = true;
            $json->message = 'Import thành công';
            return Response::json($json);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            $json->success = false;
            $json->message = $e->getMessage();
            return Response::json($json);
        }
    }

}
