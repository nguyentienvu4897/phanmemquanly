<?php

namespace App\Http\Controllers\Common;

use App\Model\Common\PriceListValidDelivery;
use App\Model\Common\Road;
use App\Model\Common\VehicleCategory;
use App\Model\Common\VehiclePayload;
use Illuminate\Http\Request;
use Response;
use App\Model\Common\Drive;
use App\Model\Common\DeliveryQuotation as ThisModel;
use App\Model\Common\DeliveryQuotationVehicle;
use App\Model\Common\DeliveryQuotationVehiclePayload;
use App\Model\Common\DeliveryQuotationVehiclePayloadRoad;
use App\Model\Common\Vehicle;
use Yajra\DataTables\DataTables;
use Illuminate\Validation\Rule;
use App\ExcelExports\DeliveryQuotationExcel;
use Validator;
use stdClass;
use DB;
use Auth;
use App\Http\Controllers\Controller;
use \Carbon\Carbon;

class DeliveryQuotationController extends Controller
{
    protected $view = 'common.delivery_quotations';
    protected $route = 'DeliveryQuotation';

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
                return '<a href="'. route($this->route.'.show', $object->id)  .'">'.$object->code.'</a>';
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) $result = $result.' <a href="'.route($this->route.'.edit', $object->id).'" title="Sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa</a>';
                if ($object->canDelete()) $result = $result.' <a href="'.route($this->route.'.delete', $object->id).'" title="Xóa" class="dropdown-item confirm"><i class ="fa fa-angle-right"></i>   Xóa</a>';
                $result = $result.' <a href="'.route($this->route.'.copy', $object->id).'" title="Sao chép" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sao chép</a>';
                $result = $result.' <a href="'.route($this->route.'.exportExcel', $object->id).'" title="Xuất excel" class="dropdown-item"><i class ="fa fa-angle-right"></i>Xuất excel</a>';
                if ($object->canSummaryCost()) $result = $result.' <a href="'.route('DeliveryCostSummary.create').'?delivery_quotation_id='.$object->id.'" title="Tổng hợp giá đề xuất" class="dropdown-item"><i class ="fa fa-angle-right"></i> Tổng hợp giá đề xuất</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->addIndexColumn()
            ->rawColumns(['code', 'action'])
            ->make(true);
    }

    public function exportExcel($id, Request $request) {
        $delivery_quotation = ThisModel::where('id', $id)->firstOrFail();
        // dd($delivery_quotation->excel_data);
        return (new DeliveryQuotationExcel)
            ->forData($delivery_quotation->excel_data)
            ->download('Mau_bao_gia_van_chuyen.xlsx');
    }

    public function create()
    {
        $priceListValid = PriceListValidDelivery::query()->where('company_id', auth()->user()->info->company_id)->latest()->get();

        return view($this->view.'.create', compact('priceListValid'));
    }

    public function edit($id)
    {
        $object = ThisModel::getDataForEdit($id);
        if (!$object->canEdit()) return view('not_found');
        $priceListValid = PriceListValidDelivery::query()->where('company_id', auth()->user()->info->company_id)->latest()->get();

        return view($this->view.'.edit', compact(['object', 'priceListValid']));
    }

    public function copy($id)
    {
        $object = ThisModel::getDataForEdit($id);
        $priceListValid = PriceListValidDelivery::query()->where('company_id', auth()->user()->info->company_id)->latest()->get();

        return view($this->view.'.copy', compact(['object', 'priceListValid']));
    }

    public function show($id)
    {
        $object = ThisModel::getDataForShow($id);
        $priceListValid = PriceListValidDelivery::query()->where('company_id', auth()->user()->info->company_id)->latest()->get();

        return view($this->view.'.show', compact(['object', 'priceListValid']));
    }

    // Hàm tạo mới
    public function store(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'vehicles' => 'required|array|min:1|max:99',
                'vehicles.*.vehicle_category_id' => 'required|exists:vehicle_categories,id',
                'vehicles.*.payloads' => 'required|array|min:1|max:99',
                'vehicles.*.payloads.*.vehicle_payload_id' => 'required|exists:vehicle_payloads,id',
                'vehicles.*.payloads.*.roads' => 'required|array|min:1|max:2000',
                'roads' => 'required|array|min:1',
                'roads.*.road_id' => 'required|exists:roads,id',
                'roads.*.km' => 'required|numeric|min:1|max:999999999',
                'date_valid_from' => 'required',
                'date_valid_to' => 'required|date|after_or_equal:date_valid_from',
                'km_actual' => 'required',
            ],
            [
                'vehicles.required' => 'Bắt buộc phải chọn',
                'vehicles.min' => 'Bắt buộc phải chọn',
                'vehicles.*.vehicle_category_id.required' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.required' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.min' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.*.vehicle_payload_id.required' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.*.roads.required' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.*.roads.min' => 'Bắt buộc phải chọn',
                'roads.required' => 'Bắt buộc phải chọn',
                'roads.min' => 'Bắt buộc phải chọn',
                'roads.*.road_id.required' => 'Bắt buộc phải chọn',
                'roads.*.km.required' => 'Bắt buộc phải nhập',
                'roads.*.km.min' => 'Bắt buộc phải nhập',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo thất bại!";
            return Response::json($json);
        }
        //

        if(! $request->price_list_valid_id) {
            $now = Carbon::now()->format('Y-m-d');
            $priceListValid = PriceListValidDelivery::query()
                ->where(function ($q) use ($request) {
                    $q->whereBetween('date_valid_from', [$request->date_valid_from, $request->date_valid_to])
                        ->whereBetween('date_valid_to', [$request->date_valid_from, $request->date_valid_to]);
                })->orWhere(function ($q) use ($request) {
                    $q->where('date_valid_from', '<=', $request->date_valid_from)
                    ->where('date_valid_to', '>=', $request->date_valid_to);
                })
                ->where('company_id', auth()->user()->info->company_id)
                ->first();   
            if(($priceListValid) ) {
                $json->success = false;
                $json->message = "Đã có bảng giá hiệu lực trong khoảng thời gian này";
                return Response::json($json);
            }
        }


        DB::beginTransaction();
        try {
            //bỏ check
            // nếu chọn áp dụng cho giá hiệu lực, check xem có xe - trọng tải - tuyến đường đã tồn tại trong bảng giá hiệu lực chưa
//            if($request->price_list_valid_id) {
//                $base_roads = $request->vehicles[0]['payloads'][0]['roads'];
//
//                $validRoad = [];
//
//                $priceListValid = PriceListValidDelivery::query()->find($request->price_list_valid_id);
//                foreach ($request->vehicles as $vehicleRequest) {
//                    foreach ($vehicleRequest['payloads'] as $payloadRequest) {
//                        foreach ($base_roads as $roadRequest) {
//                            $check = PriceListValidDelivery::query()->whereHas('vehicles', function ($q) use($vehicleRequest, $payloadRequest, $roadRequest) {
//                                $q->where('vehicle_category_id', $vehicleRequest['vehicle_category_id']);
//                                $q->whereHas('payloads.roads', function ($q2) use ($vehicleRequest, $payloadRequest, $roadRequest) {
//                                    $q2->where('vehicle_payload_id', $payloadRequest['vehicle_payload_id'])
//                                        ->where('road_id', $roadRequest['road_id']);
//                                });
//                            })->where('id', $priceListValid->id)->first();
//                            if($check) {
//                                $vehicle_name = VehicleCategory::query()->find($vehicleRequest['vehicle_category_id'])->name;
//                                $vehicle_payload_name = VehiclePayload::query()->find($payloadRequest['vehicle_payload_id'])->name;
//                                $road_name = Road::query()->find($roadRequest['road_id'])->name;
//
//                                $validRoad[] = $vehicle_name .' - ' . $vehicle_payload_name .' - ' . $road_name;
//
////                                $json->success = false;
////                                $json->errors = $validRoad;
////                                $json->message = "Tồn tại xe - trọng tải - tuyến đường đã có trong bảng giá hiệu lực";
////                                return Response::json($json);
//                            }
//                        }
//                    }
//                }
//
//                if(count($validRoad)) {
//                    $json->success = false;
//                    $json->data = $validRoad;
//                    $json->errors = $validRoad;
//                    $json->message = "Tồn tại xe - trọng tải - tuyến đường đã có trong bảng giá hiệu lực";
//                    return Response::json($json);
//                }
//            }
            // end check

            $object = new ThisModel();

            $object->code = randomString(5);
            $object->date_valid_to = $request->date_valid_to;
            $object->date_valid_from = $request->date_valid_from;
            $object->note = $request->note;
            $object->km_actual = $request->km_actual;
            $object->price_list_valid_id = $request->price_list_valid_id ?? null;
            $object->status = 3;

            $object->save();

            $object->generateCode();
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
                'vehicles' => 'required|array|min:1|max:99',
                'vehicles.*.vehicle_category_id' => 'required|exists:vehicle_categories,id',
                'vehicles.*.payloads' => 'required|array|min:1|max:99',
                'vehicles.*.payloads.*.vehicle_payload_id' => 'required|exists:vehicle_payloads,id',
                'vehicles.*.payloads.*.roads' => 'required|array|min:1|max:2000',
                'roads' => 'required|array|min:1',
                'roads.*.road_id' => 'required|exists:roads,id',
                'roads.*.km' => 'required|numeric|min:1|max:999999999',
                'note' => 'required',
                'date_valid_from' => 'required',
                'date_valid_to' => 'required|date|after_or_equal:date_valid_from',
                'km_actual' => 'required',
            ],
            [
                'vehicles.required' => 'Bắt buộc phải chọn',
                'vehicles.min' => 'Bắt buộc phải chọn',
                'vehicles.*.vehicle_category_id.required' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.required' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.min' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.*.vehicle_payload_id.required' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.*.roads.required' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.*.roads.min' => 'Bắt buộc phải chọn',
                'roads.required' => 'Bắt buộc phải chọn',
                'roads.min' => 'Bắt buộc phải chọn',
                'roads.*.road_id.required' => 'Bắt buộc phải chọn',
                'roads.*.km.required' => 'Bắt buộc phải nhập',
                'roads.*.km.min' => 'Bắt buộc phải nhập',
            ]
        );


        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa thất bại!";
            return Response::json($json);
        }

        if(! $request->price_list_valid_id) {
            $now = Carbon::now()->format('Y-m-d');
            $priceListValid = PriceListValidDelivery::query()
                ->where('company_id', auth()->user()->info->company_id)
                ->where(function ($q) use ($request) {
                    $q->whereBetween('date_valid_from', [$request->date_valid_from, $request->date_valid_to])
                        ->whereBetween('date_valid_to', [$request->date_valid_from, $request->date_valid_to]);
                })->orWhere(function ($q) use ($request) {
                    $q->where('date_valid_from', '<=', $request->date_valid_from)
                        ->where('date_valid_to', '>=', $request->date_valid_to);
                })
                ->first();

            if(($priceListValid) ) {
                $json->success = false;
                $json->message = "Đã có bảng giá hiệu lực trong khoảng thời gian này";
                return Response::json($json);
            }
        }


        DB::beginTransaction();
        try {

            // nếu chọn áp dụng cho giá hiệu lực, check xem có xe - trọng tải - tuyến đường đã tồn tại trong bảng giá hiệu lực chưa
//            if($request->price_list_valid_id) {
//                $base_roads = $request->vehicles[0]['payloads'][0]['roads'];
//
//                $priceListValid = PriceListValidDelivery::query()->find($request->price_list_valid_id);
//                foreach ($request->vehicles as $vehicleRequest) {
//                    foreach ($vehicleRequest['payloads'] as $payloadRequest) {
//                        foreach ($base_roads as $roadRequest) {
//                            $check = PriceListValidDelivery::query()->whereHas('vehicles', function ($q) use($vehicleRequest, $payloadRequest, $roadRequest) {
//                                $q->where('vehicle_category_id', $vehicleRequest['vehicle_category_id']);
//                                $q->whereHas('payloads.roads', function ($q2) use ($vehicleRequest, $payloadRequest, $roadRequest) {
//                                    $q2->where('vehicle_payload_id', $payloadRequest['vehicle_payload_id'])
//                                        ->where('road_id', $roadRequest['road_id']);
//                                });
//                            })->where('id', $priceListValid->id)->first();
//                            if($check) {
//                                $json->success = false;
//                                $json->errors = [];
//                                $json->message = "Tồn tại xe - trọng tải - tuyến đường đã có trong bảng giá hiệu lực";
//                                return Response::json($json);
//                            }
//                        }
//                    }
//                }
//            }
            // end check


            // check date_valid_to, date_valid_from nếu thuộc trong bảng giá hiệu lực
//            if(PriceListValidDelivery::query()
//                ->where('date_valid_from', '>=', $request->date_valid_from)->exists()
//            ) {
//                $json->success = false;
//                $json->errors = [];
//                $json->message = "Đã có bảng giá có ngày hiệu lực này. Vui lòng chọn báo giá hiệu lực";
//                return Response::json($json);
//            }

            $object->date_valid_to = $request->date_valid_to;
            $object->date_valid_from = $request->date_valid_from;
            $object->note = $request->note;
            $object->km_actual = $request->km_actual;
            $object->price_list_valid_id = $request->price_list_valid_id ?? null;

            $object->save();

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

    public function delete($id)
    {
        $object = ThisModel::findOrFail($id);
        DB::beginTransaction();
        try {
            if ($object->canDelete()) {
                $message = array(
                    "message" => "Xóa thành công!",
                    "alert-type" => "success"
                );
                DeliveryQuotationVehiclePayloadRoad::where('delivery_quotation_id', $object->id)->delete();
                DeliveryQuotationVehiclePayload::where('delivery_quotation_id', $object->id)->delete();
                DeliveryQuotationVehicle::where('parent_id', $object->id)->delete();
                $object->delete();
            } else {
                $message = array(
                    "message" => "Không thể xóa!",
                    "alert-type" => "warning"
                );
            }
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            $message = array(
                "message" => "Đã có lỗi xảy ra!",
                "alert-type" => "danger"
            );
        }
        return redirect()->route($this->route.'.index')->with($message);
    }
}
