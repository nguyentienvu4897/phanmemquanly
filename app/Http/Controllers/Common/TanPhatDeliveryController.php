<?php

namespace App\Http\Controllers\Common;

use App\Model\Common\TanPhatDelivery;
use App\Model\Common\TanPhatDeliveryVehicle;
use App\Model\Common\TanPhatDeliveryVehiclePayload;
use Illuminate\Http\Request;
use Response;
use App\Model\Common\Drive;
use App\Model\Common\TanPhatDelivery as ThisModel;
use App\Model\Common\TanPhatDeliveryHasWarehouse;
use App\Model\Common\TanPhatDeliveryVehiclePayloadRoad;
use App\Model\Common\Vehicle;
use Yajra\DataTables\DataTables;
use Illuminate\Validation\Rule;
use Validator;
use stdClass;
use DB;
use Auth;
use App\Http\Controllers\Controller;
use \Carbon\Carbon;

class TanPhatDeliveryController extends Controller
{
    protected $view = 'common.tanphat_deliveries';

    public function index()
    {
        return view($this->view.'.index');
    }

    // Hàm phân trang, search cho datatable.
    public function searchData(Request $request)
    {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="'. route('tanPhatDelivery.show', $object->id)  .'">'.$object->code.'</a>';
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                $result = $result.' <a href="'.route('tanPhatDelivery.edit', $object->id).'" title="Sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa</a>';
                $result = $result.' <a href="'.route('tanPhatDelivery.copy', $object->id).'" title="Sao chép" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sao chép</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->editColumn('company', function ($object) {
                return $object->company ? $object->company->name : '';
            })
            ->editColumn('warehouses', function ($object) {
                return $object->warehouses_name;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
			->editColumn('updated_at', function ($object) {
                return Carbon::parse($object->updated_at)->format("d/m/Y");
            })
            ->editColumn('updated_by', function ($object) {
                return $object->employee_update->fullname;
            })
            ->addIndexColumn()
            ->rawColumns(['code', 'action'])
            ->make(true);
    }

    public function create()
    {
        return view($this->view.'.create');
    }

    public function copy($id)
    {
        $object = ThisModel::getDataForEdit($id);
        return view($this->view.'.copy', compact(['object']));
    }

    public function edit($id)
    {
        $object = ThisModel::getDataForEdit($id);
        return view($this->view.'.edit', compact(['object']));
    }

    public function show($id)
    {
        $object = ThisModel::getDataForShow($id);
        return view($this->view.'.show', compact(['object']));
    }

    // Hàm tạo mới
    public function store(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
//                'company_id' => 'required|exists:companies,id',
//                'warehouses' => 'required|array|min:1|max:20',
//                'warehouses.*' => 'required|exists:warehouses,id',
                'vehicles' => 'required|array|min:1|max:99',
                'vehicles.*.vehicle_category_id' => 'required|exists:vehicle_categories,id',
                'vehicles.*.payloads' => 'required|array|min:1|max:99',
                'vehicles.*.payloads.*.vehicle_payload_id' => 'required|exists:vehicle_payloads,id',
                'vehicles.*.payloads.*.driver_salary' => 'required|numeric|min:0|max:999999999|not_in:0',
                'vehicles.*.payloads.*.fuel' => 'required|numeric|min:0|max:999999999|not_in:0',
                'vehicles.*.payloads.*.depreciation' => 'required|numeric|min:0|max:999999999',
                'vehicles.*.payloads.*.bribery_cost' => 'required|numeric|min:0|max:999999999',
//                'vehicles.*.payloads.*.roads' => 'required|array|min:1|max:2000',
//                'vehicles.*.payloads.*.roads.*.road_cost' => 'required|numeric|min:0|max:999999999',
//                'roads' => 'required|array|min:1',
//                'roads.*.road_id' => 'required|exists:roads,id',
//                'roads.*.km' => 'required|numeric|min:1|max:999999999',
//                'roads.*.road_cost' => 'required|numeric|min:0|max:999999999',
            ],
            [
                'company_id.required' => 'Bắt buộc phải chọn',
                'warehouses.required' => 'Bắt buộc phải chọn',
                'warehouses.min' => 'Bắt buộc phải chọn',
                'vehicles.required' => 'Bắt buộc phải chọn',
                'vehicles.min' => 'Bắt buộc phải chọn',
                'vehicles.*.vehicle_category_id.required' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.required' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.min' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.*.vehicle_payload_id.required' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.*.driver_salary.required' => 'Bắt buộc phải nhập',
                'vehicles.*.payloads.*.fuel.required' => 'Bắt buộc phải nhập',
                'vehicles.*.payloads.*.fuel.not_in' => 'Bắt buộc phải nhập',
                'vehicles.*.payloads.*.depreciation.required' => 'Bắt buộc phải nhập',
                'vehicles.*.payloads.*.bribery_cost.required' => 'Bắt buộc phải nhập',
                'vehicles.*.payloads.*.roads.required' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.*.roads.min' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.*.roads.*.road_cost.required' => 'Bắt buộc phải nhập',
                'roads.required' => 'Bắt buộc phải chọn',
                'roads.min' => 'Bắt buộc phải chọn',
                'roads.*.road_id.required' => 'Bắt buộc phải chọn',
                'roads.*.km.required' => 'Bắt buộc phải nhập',
                'roads.*.km.min' => 'Bắt buộc phải nhập',
                'roads.*.road_cost.required' => 'Bắt buộc phải nhập',
                'roads.*.road_cost.min' => 'Bắt buộc phải nhập',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo thất bại!";
            return Response::json($json);
        }

        if (ThisModel::where('company_id', auth()->user()->info->company_id)->exists()) {
            $json->success = false;
            $json->message = "Đã có công thức chi phí vận chuyển cho công ty!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $object = new ThisModel();

            $object->code = randomString(5);
            $object->company_id = auth()->user()->info->company_id;
            $object->note = $request->note;
            $object->status = 1;

            $object->save();

            $object->generateCode();
//            $object->warehouses()->sync($request->warehouses);
            $object->syncDetails($request->vehicles, $request->roads);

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
        $object = ThisModel::findOrFail($id);

        $validate = Validator::make(
            $request->all(),
            [
//                'warehouses' => 'required|array|min:1|max:20',
//                'warehouses.*' => 'required|exists:warehouses,id',
                'vehicles' => 'required|array|min:1|max:99',
                'vehicles.*.vehicle_category_id' => 'required|exists:vehicle_categories,id',
                'vehicles.*.payloads' => 'required|array|min:1|max:99',
                'vehicles.*.payloads.*.vehicle_payload_id' => 'required|exists:vehicle_payloads,id',
                'vehicles.*.payloads.*.driver_salary' => 'required|numeric|min:0|max:999999999|not_in:0',
                'vehicles.*.payloads.*.fuel' => 'required|numeric|min:0|max:999999999|not_in:0',
                'vehicles.*.payloads.*.depreciation' => 'required|numeric|min:0|max:999999999',
//                'vehicles.*.payloads.*.roads' => 'required|array|min:1|max:2000',
//                'vehicles.*.payloads.*.roads.*.road_cost' => 'required|numeric|min:0|max:999999999',
                'vehicles.*.payloads.*.bribery_cost' => 'required|numeric|min:0|max:999999999',
//                'roads' => 'required|array|min:1',
//                'roads.*.road_id' => 'required|exists:roads,id',
//                'roads.*.km' => 'required|numeric|min:1|max:999999999',
//                'roads.*.road_cost' => 'required|numeric|min:0|max:999999999',
            ],
            [
                'warehouses.required' => 'Bắt buộc phải chọn',
                'warehouses.min' => 'Bắt buộc phải chọn',
                'vehicles.required' => 'Bắt buộc phải chọn',
                'vehicles.min' => 'Bắt buộc phải chọn',
                'vehicles.*.vehicle_category_id.required' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.required' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.min' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.*.vehicle_payload_id.required' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.*.driver_salary.required' => 'Bắt buộc phải nhập',
                'vehicles.*.payloads.*.fuel.required' => 'Bắt buộc phải nhập',
                'vehicles.*.payloads.*.depreciation.required' => 'Bắt buộc phải nhập',
                'vehicles.*.payloads.*.bribery_cost.required' => 'Bắt buộc phải nhập',
                'vehicles.*.payloads.*.roads.required' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.*.roads.min' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.*.roads.*.road_cost.required' => 'Bắt buộc phải nhập',
                'roads.required' => 'Bắt buộc phải chọn',
                'roads.min' => 'Bắt buộc phải chọn',
                'roads.*.road_id.required' => 'Bắt buộc phải chọn',
                'roads.*.km.required' => 'Bắt buộc phải nhập',
                'roads.*.km.min' => 'Bắt buộc phải nhập',
                'roads.*.road_cost.required' => 'Bắt buộc phải nhập',
                'roads.*.road_cost.min' => 'Bắt buộc phải nhập',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa thất bại!";
            return Response::json($json);
        }

        if (ThisModel::where('company_id', auth()->user()->info->company_id)->where('id', '!=', $id)->exists()) {
            $json->success = false;
            $json->message = "Đã có công thức chi phí vận chuyển cho công ty!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $object->note = $request->note;
            $object->updated_by = auth()->id();
            $object->updated_at = Carbon::now();
            $object->save();

//            $object->warehouses()->sync($request->warehouses);
            $object->syncDetails($request->vehicles, $request->roads);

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

    public function updateVehicle(Request $request)
    {
        DB::beginTransaction();
        try {
            $tanPhatDeliveryVehicle = TanPhatDeliveryVehicle::query()->find($request->tp_delivery_vehicle_id);
            $vehicle_category_id = $tanPhatDeliveryVehicle->vehicle_category_id;

            // xóa tuyến đường, payloads của xe
            $tanPhatDeliveryVehiclePayload = TanPhatDeliveryVehiclePayload::query()->where('parent_id', $request->tp_delivery_vehicle_id)->get();

            foreach ($tanPhatDeliveryVehiclePayload as $payloadTp) {
                $payloadTp->roads()->delete();
                $payloadTp->delete();
            }

            foreach ($request->payloads as $payload) {
                $tanPhatDeliveryVehiclePayload = new TanPhatDeliveryVehiclePayload();
                $tanPhatDeliveryVehiclePayload->parent_id = $request->tp_delivery_vehicle_id;
                $tanPhatDeliveryVehiclePayload->tan_phat_delivery_id = $request->tp_delivery_id;
                $tanPhatDeliveryVehiclePayload->vehicle_payload_id = $payload['vehicle_payload_id'];
                $tanPhatDeliveryVehiclePayload->driver_salary = $payload['driver_salary'];
                $tanPhatDeliveryVehiclePayload->fuel = $payload['fuel'];
                $tanPhatDeliveryVehiclePayload->depreciation = $payload['depreciation'];
                $tanPhatDeliveryVehiclePayload->bribery_cost = $payload['bribery_cost'];

                $tanPhatDeliveryVehiclePayload->save();

                $baseRoad = $request->payloads[0]['roads'];


                foreach ($payload['roads'] as $i => $road) {
                    $tanPhatDeliveryVehiclePayloadRoad = new TanPhatDeliveryVehiclePayloadRoad();
                    $tanPhatDeliveryVehiclePayloadRoad->parent_id = $tanPhatDeliveryVehiclePayload->id;
                    $tanPhatDeliveryVehiclePayloadRoad->tan_phat_delivery_id = $request->tp_delivery_id;
                    $tanPhatDeliveryVehiclePayloadRoad->road_id = $baseRoad[$i]['road_id'];
                    $tanPhatDeliveryVehiclePayloadRoad->km = $baseRoad[$i]['km'];
                    $tanPhatDeliveryVehiclePayloadRoad->road_cost = $road['road_cost'];
                    $tanPhatDeliveryVehiclePayloadRoad->vehicle_category_id = $vehicle_category_id;
                    $tanPhatDeliveryVehiclePayloadRoad->vehicle_payload_id = $tanPhatDeliveryVehiclePayload->vehicle_payload_id;

                    $tanPhatDeliveryVehiclePayloadRoad->save();
                }
            }


            // cập nhật tuyến đường cho các xe khác

            // lấy road_id của 1 xe khác xe vừa update
            $vehicle_ids = TanPhatDeliveryVehicle::query()->where('parent_id', $request->tp_delivery_id)
                ->whereNotIn('id', [$tanPhatDeliveryVehicle->id])->pluck('id')->toArray();

            $tpDeliveryVehicle = TanPhatDeliveryVehicle::query()->find($vehicle_ids[0]);
            $road_ids = [];
            foreach ($tpDeliveryVehicle->payloads as $p) {
                foreach ($p->roads as $r) {
                    array_push($road_ids, $r->road_id);
                }
            }

            $road_ids = array_unique($road_ids);

            $road_ids_base = array_column($request->payloads[0]['roads'], 'road_id');

            // trường hợp thêm mới tuyến đường
            if(count($road_ids_base) > count($road_ids)) {
                // id tuyến đường mới thêm
                $road_add_ids = array_diff($road_ids_base, $road_ids);

                $road_adds = array_filter($request->payloads[0]['roads'], function ($i) use ($road_add_ids){
                    return in_array((int)$i['road_id'], $road_add_ids);
                });

                // lưu các tuyến đường này vào trọng tải của mỗi xe
                $vehicle_others = TanPhatDeliveryVehicle::query()->where('parent_id', $request->tp_delivery_id)
                    ->whereNotIn('id', [$tanPhatDeliveryVehicle->id])->get();

                foreach ($vehicle_others as $vehicle_other) {
                    foreach ($vehicle_other->payloads as $payloadOther) {
                        foreach ($road_adds as $road_add) {
                            $tanPhatDeliveryVehiclePayloadRoadOther = new TanPhatDeliveryVehiclePayloadRoad();
                            $tanPhatDeliveryVehiclePayloadRoadOther->parent_id = $payloadOther->id;
                            $tanPhatDeliveryVehiclePayloadRoadOther->tan_phat_delivery_id = $request->tp_delivery_id;
                            $tanPhatDeliveryVehiclePayloadRoadOther->road_id = $road_add['road_id'];
                            $tanPhatDeliveryVehiclePayloadRoadOther->km = $road_add['km'];
                            $tanPhatDeliveryVehiclePayloadRoadOther->road_cost = 0;
                            $tanPhatDeliveryVehiclePayloadRoadOther->vehicle_category_id = $vehicle_other->vehicle_category_id;
                            $tanPhatDeliveryVehiclePayloadRoadOther->vehicle_payload_id = $payloadOther->vehicle_payload_id;

                            $tanPhatDeliveryVehiclePayloadRoadOther->save();
                        }
                    }
                }
            }

            // trường hợp bỏ tuyến đường
            elseif(count($road_ids_base) < count($road_ids)) {
                // id tuyến đường bỏ
                $road_remove_ids = array_diff($road_ids, $road_ids_base);

                $vehicle_others = TanPhatDeliveryVehicle::query()->where('parent_id', $request->tp_delivery_id)
                    ->whereNotIn('id', [$tanPhatDeliveryVehicle->id])->get();

                foreach ($vehicle_others as $vehicle_other) {
                    foreach ($vehicle_other->payloads as $payloadOther) {
                        foreach ($payloadOther->roads as $roadOther) {
                            if(in_array($roadOther->road_id, $road_remove_ids)) {
                                $roadOther->delete();
                            }
                        }
                    }
                }
            }



            $json = new stdClass();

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
        return redirect()->route('tanPhatDelivery.index')->with($message);
    }

    public function getRoadInfo(Request $request) {
        $json = new stdClass();
        if (!$request->vehicle_id || !$request->road_id || !$request->warehouse_id) {
            $json->success = false;
            $json->message = "Thiếu thông tin";
            return Response::json($json);
        }
        $data = TanPhatDeliveryVehiclePayloadRoad::getInfo($request->vehicle_id, $request->warehouse_id, $request->road_id);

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
