<?php

namespace App\Http\Controllers\Common;

use App\Model\Common\Vehicle;
use Illuminate\Http\Request;
use Response;
use App\Model\Common\Drive;
use App\Model\Common\Vehicle as ThisModel;
use Yajra\DataTables\DataTables;
use Illuminate\Validation\Rule;
use Validator;
use stdClass;
use DB;
use Auth;
use App\Http\Controllers\Controller;
use \Carbon\Carbon;

class VehiclesController extends Controller
{
    protected $view = 'common.vehicles';

    public function index()
    {
        return view($this->view.'.index');
    }

    // Hàm phân trang, search cho datatable.
    public function searchData(Request $request)
    {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->addColumn('action', function ($object) {
                return '<a href="'.route('vehicle.edit', $object->id).'" title="Sửa" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="'. route('vehicle.delete', $object->id) .'" title="Xóa" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
            })
            ->editColumn('owner', function ($object) {
                if ($object->is_tanphat){
                    return $object->company ? $object->company->name : '';
                } else {
                    return $object->supplier ? $object->supplier->fullname : '';
                }
            })
            ->editColumn('license_plates', function ($object) {
                return $object->license_plate ? $object->license_plate->name : '';
            })
            ->editColumn('manufact', function ($object) {
                return $object->manufact ? $object->manufact->name : '';
            })
            ->editColumn('brand', function ($object) {
                return $object->brand ? $object->brand->name : '';
            })
            ->editColumn('model', function ($object) {
                return $object->model ? $object->model->name : '';
            })
            ->editColumn('drivers', function ($object) {
                return $object->driver_names;
            })
            ->editColumn('vehicle_payload_id', function ($object) {
                return $object->payload ? $object->payload->name : '';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->addIndexColumn()
            ->make(true);
    }

    public function create()
    {
        return view($this->view.'.create');
    }

    public function edit($id)
    {
        $object = ThisModel::getDataForEdit($id);
        return view($this->view.'.edit', compact(['object']));
    }

    // Hàm tạo mới
    public function store(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'license_plate_id' => ['required', 'exists:license_plates,id', function ($attribute, $value, $fail) use ($request) {
                    $exists = Vehicle::query()->where([
                        'status' => 1,
                        'license_plate_id' => $value,
                    ])->exists();

                    if($exists) {
                        return $fail('Đã tồn tại');
                    }

                } ],
                'vehicle_manufact_id' => 'required|exists:vehicle_manufacts,id',
                'vehicle_brand_id' => 'required|exists:vehicle_brands,id',
                'vehicle_model_id' => 'required|exists:vehicle_models,id',
                'vehicle_payload_id' => 'required|exists:vehicle_payloads,id',
                'vehicle_category_id' => 'required|exists:vehicle_categories,id',
                'fuel_id' => 'required|exists:fuels,id',
                'company_id' => 'required_if:is_tanphat,true',
                'department_id' => 'required_if:is_tanphat,true',
                'owner' => 'required_if:is_tanphat,false',
                'driver_type' => 'required|in:1,2',
                'drivers' => 'required_if:driver_type,1|array|min:1',
                'company_drivers' => 'required_if:driver_type,2|array|min:1',
            ],
            [
                'license_plate_id.required' => 'Bắt buộc phải nhập',
                'license_plate_id.exists' => 'Không hợp lệ',
                'vehicle_manufact_id.required' => 'Bắt buộc phải nhập',
                'vehicle_manufact_id.exists' => 'Không hợp lệ',
                'vehicle_brand_id.required' => 'Bắt buộc phải nhập',
                'vehicle_brand_id.exists' => 'Không hợp lệ',
                'vehicle_model_id.required' => 'Bắt buộc phải nhập',
                'vehicle_model_id.exists' => 'Không hợp lệ',
                'vehicle_payload_id.required' => 'Bắt buộc phải nhập',
                'vehicle_category_id.required' => 'Bắt buộc phải nhập',
                'fuel_id.required' => 'Bắt buộc phải nhập',
                'company_id.required_if' => 'Bắt buộc phải nhập',
                'department_id.required_if' => 'Bắt buộc phải nhập',
                'owner.required_if' => 'Bắt buộc phải nhập',
                'driver_type.required' => 'Bắt buộc phải chọn',
                'drivers.required_if' => 'Bắt buộc phải chọn',
                'company_drivers.required_if' => 'Bắt buộc phải chọn',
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

            $object->license_plate_id = $request->license_plate_id;
            $object->vehicle_manufact_id = $request->vehicle_manufact_id;
            $object->vehicle_brand_id = $request->vehicle_brand_id;
            $object->vehicle_model_id = $request->vehicle_model_id;
            $object->vehicle_category_id = $request->vehicle_category_id;
            $object->vehicle_payload_id = $request->vehicle_payload_id;
            $object->is_tanphat = $request->is_tanphat == 'true';
            if (!$object->is_tanphat) $object->owner = $request->owner;
            else {
                $object->company_id = $request->company_id;
                $object->department_id = $request->department_id;
            }
            $object->driver_type = $request->driver_type;
            $object->fuel_id = $request->fuel_id;
            $object->save();

            if ($object->driver_type == ThisModel::TAI_XE_NGOAI) {
                $object->drivers()->sync($request->drivers);
                $object->company_drivers()->sync([]);
            } else {
                $object->drivers()->sync([]);
                $object->company_drivers()->sync($request->company_drivers);
            }

            DB::commit();

            $json->success = true;
            $json->message = "Tạo thành công!";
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
                'license_plate_id' => ['required', 'exists:license_plates,id', function ($attribute, $value, $fail) use ($request, $id) {
                    $exists = Vehicle::query()->whereNotIn('id', [$id])->where([
                        'status' => 1,
                        'license_plate_id' => $value,
                    ])->exists();

                    if($exists) {
                        return $fail('Đã tồn tại');
                    }

                } ],
                'vehicle_manufact_id' => 'required|exists:vehicle_manufacts,id',
                'vehicle_brand_id' => 'required|exists:vehicle_brands,id',
                'vehicle_model_id' => 'required|exists:vehicle_models,id',
                'vehicle_payload_id' => 'required|exists:vehicle_payloads,id',
                'vehicle_category_id' => 'required|exists:vehicle_categories,id',
                'fuel_id' => 'required|exists:fuels,id',
                'company_id' => 'required_if:is_tanphat,true',
                'department_id' => 'required_if:is_tanphat,true',
                'owner' => 'required_if:is_tanphat,false',
                'driver_type' => 'required|in:1,2',
                'drivers' => 'required_if:driver_type,1|array|min:1',
                'company_drivers' => 'required_if:driver_type,2|array|min:1',
            ],
            [
                'license_plate_id.required' => 'Bắt buộc phải nhập',
                'license_plate_id.exists' => 'Không hợp lệ',
                'vehicle_manufact_id.required' => 'Bắt buộc phải nhập',
                'vehicle_manufact_id.exists' => 'Không hợp lệ',
                'vehicle_brand_id.required' => 'Bắt buộc phải nhập',
                'vehicle_brand_id.exists' => 'Không hợp lệ',
                'vehicle_model_id.required' => 'Bắt buộc phải nhập',
                'vehicle_model_id.exists' => 'Không hợp lệ',
                'vehicle_payload_id.required' => 'Bắt buộc phải nhập',
                'vehicle_category_id.required' => 'Bắt buộc phải nhập',
                'fuel_id.required' => 'Bắt buộc phải nhập',
                'company_id.required_if' => 'Bắt buộc phải nhập',
                'department_id.required_if' => 'Bắt buộc phải nhập',
                'owner.required_if' => 'Bắt buộc phải nhập',
                'driver_type.required' => 'Bắt buộc phải chọn',
                'drivers.required_if' => 'Bắt buộc phải chọn',
                'company_drivers.required_if' => 'Bắt buộc phải chọn',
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

            $object->license_plate_id = $request->license_plate_id;
            $object->vehicle_manufact_id = $request->vehicle_manufact_id;
            $object->vehicle_brand_id = $request->vehicle_brand_id;
            $object->vehicle_model_id = $request->vehicle_model_id;
            $object->vehicle_category_id = $request->vehicle_category_id;
            $object->vehicle_payload_id = $request->vehicle_payload_id;
            $object->is_tanphat = $request->is_tanphat == 'true';
            if (!$object->is_tanphat) $object->owner = $request->owner;
            else {
                $object->company_id = $request->company_id;
                $object->department_id = $request->department_id;
            }
            $object->driver_type = $request->driver_type;
            $object->fuel_id = $request->fuel_id;
            $object->save();

            if ($object->driver_type == ThisModel::TAI_XE_NGOAI) {
                $object->drivers()->sync($request->drivers);
                $object->company_drivers()->sync([]);
            } else {
                $object->drivers()->sync([]);
                $object->company_drivers()->sync($request->company_drivers);
            }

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
        return redirect()->route('vehicle.index')->with($message);
    }

    public function getRoadInfo(Request $request) {
        $json = new stdClass();
        if (!$request->vehicle_id || !$request->road_id || !$request->warehouse_id) {
            $json->success = false;
            $json->message = "Thiếu thông tin";
            return Response::json($json);
        }
        $data = ThisModel::getRoadInfo($request->vehicle_id, $request->warehouse_id, $request->road_id);

        if (!$data) {
            $json->success = false;
            $json->message = "Không có thông tin";
            return Response::json($json);
        }

        $json->success = true;
        $json->data = $data;
        return Response::json($json);
    }
}
