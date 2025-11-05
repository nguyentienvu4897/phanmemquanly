<?php

namespace App\Http\Controllers\Common;

use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\PriceListValidDelivery;
use App\Model\Common\ReportTemplate;
use App\Services\PriceListValidDelivery\PriceListValidDeliveryService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Yajra\DataTables\DataTables;
use Validator;

class PriceListValidDeliveryController extends Controller
{
    use ResponseTrait;

    public function index(Request $request) {
        return view('common.price_list_valid_deliveries.index');
    }

    public function searchData(Request $request) {
        $objects = PriceListValidDelivery::searchByFilter($request)->latest();

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="'. route('price-list-valid-delivery.show', $object->id)  .'">'.$object->code.'</a>';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('date_valid_from', function ($object) {
                return Carbon::parse($object->date_valid_from)->format("d/m/Y");
            })->editColumn('date_valid_to', function ($object) {
                return Carbon::parse($object->date_valid_to)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->addIndexColumn()
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                $result = $result.' <a href="'.route('price-list-valid-delivery.print', $object->id).'" title="In" class="dropdown-item"><i class ="fa fa-angle-right"></i>   In</a>';

                if(auth()->user()->can('Duyệt giá vận chuyển') || (auth()->id() == $object->created_by)) {
                    $result = $result.' <a href="#" title="In" class="dropdown-item extend-date" data-object-id="'.$object->id.'"><i class ="fa fa-angle-right"></i>   Gia hạn  </a>';
                }

                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'action'])
            ->make(true);

    }

    public function show($id) {
        $data = PriceListValidDelivery::query()->with(['vehicles', 'vehicles.vehicle', 'quotations.attachment',
            'vehicles.payloads.roads', 'vehicles.payloads.payload', 'vehicles.payloads.roads.road'])
            ->where('id', $id)->first();

        $quotations = $data->quotations->groupBy('supplier_id')->map(function ($q) {
            $attachments = [];
            foreach ($q as $quotation) {
                array_push($attachments, $quotation->attachment);
            }
            $attachmentStr = '';
            foreach ($attachments as $attachment) {
                $attachmentStr .= '<a href="'.$attachment->path.'">'.$attachment->name.'</a>'.'<br>';
            }
            return [
                'supplier' => $q[0]->supplier,
                'attachments' => $attachmentStr
            ];
        });

        $data['quotationsMap'] = $quotations;

        return view('common.price_list_valid_deliveries.show', compact('data'));
    }

    public function getData($id) {
        $data = PriceListValidDelivery::query()
            ->where('id', $id)->first();

        return $this->responseSuccess($data);
    }

    public function getRoadData(Request $request, $id) {
        try {
            $json = new \stdClass();
            $json->success = true;
            $json->draw = $request->draw;

            $data = PriceListValidDelivery::getRoads($id, $request);

            if($request->road_ids) {
                $data = $data->whereIn('id', $request->road_ids);
            }

            $roads = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);

            return $this->responseSuccess([
                'data' => $roads,
            ]);
        }catch (\Exception $exception) {
            dd($exception->getMessage());
        }

    }

    // lấy tải trọng xe của dòng xe có trong bảng giá đang có hiệu lực
    public function getVehiclePayload($id) {
        $payloads = PriceListValidDelivery::getVehiclePayloads($id);

        return $this->responseSuccess($payloads);
    }

    // lấy cước 1 chiều trong bảng giá hiệu lực theo tuyến đường, dòng xe,tải trọng
    public function getCost(Request $request) {
        $now = Carbon::now()->format('Y-m-d');

        $priceList = PriceListValidDelivery::query()
            ->where('company_id', auth()->user()->info->company_id)
            ->where('date_valid_from', '<=', $now)
            ->where('date_valid_to', '>=', $now)->first();

        if(! $priceList) {
            $priceList = PriceListValidDelivery::query()->where('company_id', auth()->user()->info->company_id)->latest()->first();
        }

        $priceListDeliveryVehicle = $priceList->vehicles()->where('vehicle_category_id', $request->vehicle_category_id)->first();
        $priceListDeliveryVehiclePayload = $priceListDeliveryVehicle->payloads()->where('vehicle_payload_id', $request->vehicle_payload_id)->first();

        if(! $priceListDeliveryVehiclePayload) return $this->responseErrors('Không tìm thấy xe và trọng tải phù hợp trong bảng giá hiệu lực');

        $priceListDeliveryVehiclePayloadRoad = $priceListDeliveryVehiclePayload->roads()->where('road_id', $request->road_id)->first();

        if(! $priceListDeliveryVehiclePayloadRoad) return $this->responseErrors('Không tìm thấy tuyến đường có trong bảng giá hiệu lực');

        return $this->responseSuccess($priceListDeliveryVehiclePayloadRoad);
    }

    // lấy cước vượt trội trong bảng giá hiệu lực theo dòng xe và tải trọng
    public function getExtraPrice(Request $request) {
        $now = Carbon::now()->format('Y-m-d');

        $priceList = PriceListValidDelivery::query()->with(['vehicles', 'vehicles.vehicle', 'quotations.attachment',
            'vehicles.payloads.roads', 'vehicles.payloads.payload', 'vehicles.payloads.roads.road'])
            ->where('company_id', auth()->user()->info->company_id)
            ->where('date_valid_from', '<=', $now)
            ->where('date_valid_to', '>=', $now)->first();

        // đơn giá cước vượt trội trong bảng giá hiệu lực lấy theo tải trọng và dòng xe
        $priceListDeliveryVehicle = $priceList->vehicles()->where('vehicle_category_id', $request->vehicle_category_id)->first();
        $priceListDeliveryVehiclePayload = $priceListDeliveryVehicle->payloads()->where('vehicle_payload_id', $request->vehicle_payload_id)->first();

        return $this->responseSuccess($priceListDeliveryVehiclePayload);
    }

    public function print(Request $request, $id) {
        $data = PriceListValidDelivery::query()->with(['vehicles', 'vehicles.vehicle', 'quotations.attachment',
            'vehicles.payloads.roads', 'vehicles.payloads.payload', 'vehicles.payloads.roads.road'])
            ->where('id', $id)->first();

        $template = ReportTemplate::where('id', ReportTemplate::BANG_GIA_VAN_CHUYEN_HIEU_LUC)->firstOrFail();

        $printService = new PriceListValidDeliveryService();
        $result = $printService->getDataPrint($request, $data);
        $template = fillReport($template->template,$result);
        $template = clearNull($template);
        return view('print_landscape', compact('template'));
    }

    public function extendDate(Request $request) {
        $json = new \stdClass();

        $validate = Validator::make(
            $request->all(),
            [
                'date_valid_to' => 'required|date|after:today',
            ]
        );

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo thất bại!";
            return response()->json($json);
        }

        $priceListValid = PriceListValidDelivery::query()->where('id', $request->priceListValidDeliveryId)->first();

        if($priceListValid) {
            if(auth()->user()->can('Duyệt giá vận chuyển') || (auth()->id() == $priceListValid->created_by)) {
            } else {
                $json->success = false;
                $json->message = "Không có quyền";
                return response()->json($json);
            }

            $priceListValid->date_valid_to = $request->date_valid_to;
            $priceListValid->save();

            $json->success = true;
            $json->message = "Thao tác thành công!";
            return response()->json($json);
        }
    }
}
