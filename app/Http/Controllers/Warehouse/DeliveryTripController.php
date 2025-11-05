<?php

namespace App\Http\Controllers\Warehouse;

use App\Contract;
use App\Employee;
use App\ExcelExports\DeliveryTripExcel;
use App\ExcelExports\ListDeliveryTripExcel;
use App\Helpers\CmcS3Helper;
use App\Helpers\NotificationHelper;
use App\Model\Common\Company;
use App\Model\Common\PriceListValidDelivery;
use App\Model\Common\ReportTemplate;
use App\Model\Warehouse\DeliveryTrip;
use App\Model\Warehouse\DeliveryTripAccounting;
use App\Services\DeliveryTrip\DeliveryTripPrintService;
use App\Services\PriceListValidDelivery\PriceListValidDeliveryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Response;
use App\Model\Common\Drive;
use App\Model\Common\Config;
use App\Model\Common\Vehicle;
use App\Model\Warehouse\DeliveryTrip as ThisModel;
use App\Model\Warehouse\WarehouseExport;
use App\Model\Warehouse\WarehouseExportLot;
use App\Model\Warehouse\TmpWarehouseExportLotDetail;
use App\Model\Warehouse\WarehouseExportLotPackage;
use App\Model\Warehouse\ActivityHasDeliveryTrip;
use Yajra\DataTables\DataTables;
use Illuminate\Validation\Rule;
use Validator;
use stdClass;
use DB;
use Auth;
use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\CostDebt;
use App\Model\Accounting\Work;
use App\Model\Common\EmployeeInfo;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ServiceContract;
use App\Model\Warehouse\ExportModel;
use App\Model\Warehouse\ImportModel;
use \Carbon\Carbon;

class DeliveryTripController extends Controller
{

    use ResponseTrait;

    protected $view = 'warehouse.delivery_trips';
    //Lấy danh sách
    public function index(Request $request)
    {
        $type = $request->type ?? 'index';
        return view($this->view.'.index', compact(['type']));
    }

    public function all(Request $request)
    {
        $type = $request->type ?? 'index';

        return view($this->view.'.all', compact('type'));
    }

    // Hàm phân trang, search cho datatable.
    public function searchData(Request $request)
    {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="'.route('deliveryTrip.show', $object->id).'" target="_blank" style="font-size: 12px">'.$object->code.'</a>';
            })

            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('created_at', function ($object) {
                return \Carbon\Carbon::parse($object->created_at)->format('d/m/Y');
            })
            ->editColumn('updated_by', function ($object) {
                return $object->employee_update->fullname;
            })
            ->editColumn('updated_at', function ($object) {
                return \Carbon\Carbon::parse($object->updated_at)->format('d/m/Y');
            })
            ->editColumn('approved_time', function ($object) {
                return $object->approved_time ? \Carbon\Carbon::parse($object->updated_at)->format('d/m/Y') : '';
            })
            ->editColumn('warehouse_exports', function ($object) {
                $result = '';
                foreach($object->warehouse_exports as $s) {
                    $result .= '<a href="'.route('warehouseExport.show', $s->id).'" target="_blank" style="font-size: 12px" class="btn btn-info mr-1 mb-1">'.$s->code.'</a>';
                }
                foreach($object->warehouse_imports as $s) {
                    $result .= '<a href="'.route('warehouseImport.show', $s->id).'" target="_blank" style="font-size: 12px" class="btn btn-info mr-1 mb-1">'.$s->code.'</a>';
                }
                return $result;
            })
            ->addColumn('supplier', function ($object) {
               if($object->vehicle_owner) return $object->vehicle_owner->fullname;
               if($object->vehicle_company) return $object->vehicle_company->name;
            })

            ->editColumn('status', function ($object) {
                if ($object->status == 1) {
                    return '<span class="bg-danger status-span">Chờ hạch toán</span>';
                } else if ($object->status == 2) {
                    return '<span class="bg-danger status-span">Đang tạo</span>';
                } else if ($object->status == 3) {
                    return '<span class="bg-success status-span">Đã hạch toán</span>';
                } else if ($object->status == 4) {
                    return '<span class="bg-danger status-span">Đang chạy</span>';
                } else if ($object->status == 5) {
                    return '<span class="bg-danger status-span">Đang hạch toán</span>';
                } else if ($object->status == 6) {
                    return '<span class="bg-danger status-span">Không duyệt</span>';
                }
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->status == 1 || $object->status == 3) {
//                    $result = $result. ' <a href="'. route('deliveryTrip.show', $object->id) . '" title="Xem" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Xem</a>';
                }
                if ($object->canAccounting()) {
                    $result = $result. ' <a href="'. route('deliveryTrip.show', $object->id) . '" title="Không duyệt" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Không duyệt</a>';
                }
                if ($object->canEdit()) {
                    $result = $result. ' <a href="javascript:void(0)" title="Sửa" class="dropdown-item edit"><i class ="fa fa-angle-right"></i>   Sửa</a>';
                }

                // duyệt chuyến xe xuất phát
                if ($object->canApprove()) {
                    $result = $result. ' <a href="'. route('deliveryTrip.approveForm', $object->id) .'?type=start" title="Duyệt xe xuất phát" class="dropdown-item"><i class ="fa fa-angle-right"></i> Duyệt xe xuất phát</a>';
                }

                // duyệt lại chuyến xe
                if ($object->canApproveAgain()) {
//                    $result = $result. ' <a href="'. route('deliveryTrip.approveForm', $object->id) .'" title="Duyệt chuyến xe" class="dropdown-item"><i class ="fa fa-angle-right"></i> Duyệt chuyến xe</a>';
                    $result = $result. ' <a href="'. route('deliveryTrip.approveForm', $object->id) .'?type=finish" title="Kết thúc chuyến xe" class="dropdown-item"><i class ="fa fa-angle-right"></i> Duyệt xe kết thúc</a>';
                }

                if ($object->canDelete()) {
                    $result = $result. ' <a href="'. route('deliveryTrip.delete', $object->id) .'" title="Xóa" class="dropdown-item confirm"><i class ="fa fa-angle-right"></i>   Xóa</a>';
                }

                // kết thúc chuyến xe
                if ($object->canFinish()) {
                    $result = $result. ' <a href="'. route('deliveryTrip.approveForm', $object->id) .'?type=finish" title="Kết thúc chuyến xe" class="dropdown-item"><i class ="fa fa-angle-right"></i> Kết thúc chuyến xe</a>';
                }

                // hạch toán chuyến xe
                if ($object->canAccounting()) {
                    $result = $result. ' <a href="'. route('delivery-trip-accounting.create') .'?delivery_trip_id='.$object->id.'" title="Hạch toán chuyến xe" class="dropdown-item"><i class ="fa fa-angle-right"></i> Hạch toán chuyến xe</a>';
                }

                $result = $result.' <a href="'.route('deliveryTrip.print', $object->id).'" title="In" class="dropdown-item"><i class ="fa fa-angle-right"></i> In</a>';
                $result = $result.' <a href="'.route('deliveryTrip.export', $object->id).'" title="Xuất excel" class="dropdown-item"><i class ="fa fa-angle-right"></i> Xuất excel</a>';

                $result = $result. '</div></div>';
                return $result;
            })
            ->addIndexColumn()
            ->rawColumns(['code', 'action', 'status', 'warehouse_exports'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'vehicle_id' => 'required|exists:vehicles,id',
                'vehicle_category_id' => 'required_if:shipping,==,false',
                'vehicle_payload_id' => 'required_if:shipping,==,false',
                'driver_id' => 'required_if:shipping,==,on',
                'employee_id' => 'required_if:shipping,==,on',
                'note' => 'required_if:shipping,==,on',
            ],
            [
                'name.required' => 'Bắt buộc phải nhập',
                'name.max' => 'Không quá 90 ký tự',
                'name.unique' => 'Đã tồn tại',
                'vehicle_id.required' => 'Bắt buộc phải chọn',
                'vehicle_category_id.required' => 'Bắt buộc phải chọn',
                'vehicle_payload_id.required' => 'Bắt buộc phải chọn',
                'driver_id.required' => 'Bắt buộc phải chọn',
                'employee_id.required' => 'Bắt buộc phải chọn',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo thất bại!";
            return Response::json($json);
        }
        // $exist = ThisModel::where('vehicle_id', $request->vehicle_id)->where('status', 2)->first();
        // if ($exist) {
        //     $json->success = false;
        //     $json->message = "Xe có chuyến chưa duyệt!";
        //     return Response::json($json);
        // }

        DB::beginTransaction();
        try {
            $object = new ThisModel();
            $vehicle = Vehicle::find($request->vehicle_id);
            $object->name = ($vehicle->is_tanphat ? 'TP' : $vehicle->supplier->code).' - '.$vehicle->payload->name.' - '.$vehicle->license_plate->name.' - '.date('d/m/Y-H:i');
            $object->vehicle_id = $request->vehicle_id;
            $object->vehicle_owner_id = $vehicle->owner;
            $object->vehicle_company_id = $vehicle->company_id;
            $object->license_plate_id = $vehicle->license_plate_id;
            $object->status = 2;
            $object->is_two_way = $request->is_two_way ?? 0;
            if ($request->shipping) {
                if ($vehicle->driver_type == 1) {
                    $driver = Drive::find($request->driver_id);
                    $object->driver_id = $request->driver_id;
                    $object->driver_phone = $driver->phone;
                    $object->driver_name = $driver->name;
                } else {
                    $driver = EmployeeInfo::find($request->driver_id);
                    $object->company_driver_id = $request->driver_id;
                    $object->driver_phone = $driver->telephone;
                    $object->driver_name = $driver->fullname;
                }
                $object->is_sent = 1;
                $object->sender_id = $request->employee_id;
                $object->sent_note = $request->note;
            } else {
                $object->vehicle_category_id = $request->vehicle_category_id;
                $object->vehicle_payload_id = $request->vehicle_payload_id;
            }
            $object->save();

            $object->generateCode();

            DB::commit();

            $json->success = true;
            $json->message = "Tạo thành công!";
            $object->license_plate = $object->license_plate;
            $json->data = $object;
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
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) {
            $json->success = false;
            $json->message = "Không thể sửa!";
            return Response::json($json);
        }
        $validate = Validator::make(
            $request->all(),
            [
                'vehicle_id' => 'required|exists:vehicles,id',
            ],
            [
                'vehicle_id.required' => 'Bắt buộc phải chọn',
            ]
        );

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $vehicle = Vehicle::find($request->vehicle_id);
            $object->name = ($vehicle->is_tanphat ? 'TP' : $vehicle->supplier->code).' - '.$vehicle->payload->name.' - '.$vehicle->license_plate->name.' - '.date('d/m/Y-H:i');
            $object->vehicle_id = $request->vehicle_id;
            $object->vehicle_owner_id = $vehicle->owner;
            $object->vehicle_company_id = $vehicle->company_id;
            $object->license_plate_id = $vehicle->license_plate_id;
            $object->is_two_way = $request->is_two_way ?? 0;

            $object->save();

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

        if (!$object->canDelete()) {
            $message = array(
                "message" => "Không thể xóa!",
                "alert-type" => "warning"
            );

            return redirect()->route('deliveryTrip.index')->with($message);
        }
        TmpWarehouseExportLotDetail::where('delivery_trip_id', $object->id)
            ->update([
                'delivery_trip_id' => null
            ]);
        $object->delete();

        $message = array(
            "message" => "Xóa thành công!",
            "alert-type" => "success"
        );

        return redirect()->route('deliveryTrip.index')->with($message);
    }

    public function show(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
//        $data = ThisModel::getDataForShow($id);
        $data = ThisModel::getDataForApprove($id);

        // bảng giá đang có hiệu lực
        $now = Carbon::now()->format('Y-m-d');
        $priceList = PriceListValidDelivery::query()
            ->where('company_id', auth()->user()->info->company_id)
            ->where('date_valid_from', '<=', $now)
            ->where('date_valid_to', '>=', $now)->first();
        $priceListDeliveryVehicle = [];
        $priceListDeliveryVehiclePayload = [];
        $status = 1;
        if ($object->is_sent) {
            $status = 3;
            $priceListDeliveryVehicle = [];
            $priceListDeliveryVehiclePayload = [];
        } else {
            if (!($data['vehicle_company'] ?? '')) {
                $status = 2;
            }

            if(! $priceList) {
                $priceList = PriceListValidDelivery::query()->where('company_id', auth()->user()->info->company_id)->latest()->first();
            }

            // đơn giá cước vượt trội trong bảng giá hiệu lực lấy theo tải trọng và dòng xe
            $priceListDeliveryVehicle = $priceList->vehicles()->where('vehicle_category_id', $object->vehicle_category_id)->first();
            $priceListDeliveryVehiclePayload = $priceListDeliveryVehicle->payloads()->where('vehicle_payload_id', $object->vehicle_payload_id)->first();
        }

        return view($this->view.'.show', compact(['object', 'data', 'priceList', 'status', 'priceListDeliveryVehiclePayload', 'priceListDeliveryVehicle']));
    }

    public function approveForm(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
//        if($request->type == 'finish') {
//            if (!$object->canFinish()) return view('not_found');
//        } else if($request->type == 'start') {
//            if (!$object->canApprove()) return view('not_found');
//        }



        $data = ThisModel::getDataForApprove($id);

        // xe chạy là của Tân Phát
        $status = 1;
        // bảng giá đang có hiệu lực
        $now = Carbon::now()->format('Y-m-d');
        $priceList = PriceListValidDelivery::query()
            ->where('company_id', auth()->user()->info->company_id)
            ->where('date_valid_from', '<=', $now)
            ->where('date_valid_to', '>=', $now)->first();
        if ($object->is_sent) {
            // khi check có gửi hàng
            $status = 3;
            $priceListDeliveryVehicle = [];
            $priceListDeliveryVehiclePayload = [];
        } else {
            // xe chạy là xe ngoài
            if (!($data['vehicle']['is_tanphat'])) {
                $status = 2;
            }

            if(! $priceList) {
                $priceList = PriceListValidDelivery::query()->where('company_id', auth()->user()->info->company_id)->latest()->first();
            }

            // đơn giá cước vượt trội trong bảng giá hiệu lực lấy theo tải trọng và dòng xe
            $priceListDeliveryVehicle = $priceList->vehicles()->where('vehicle_category_id', $object->vehicle_category_id)->first();
            $priceListDeliveryVehiclePayload = $priceListDeliveryVehicle->payloads()->where('vehicle_payload_id', $object->vehicle_payload_id)->first();
        }

        return view($this->view.'.approveForm', compact(['object', 'data', 'priceList', 'priceListDeliveryVehiclePayload', 'status']));
    }

    public function approve(Request $request, $id)
    {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);

        if($request->action == 'finish') {
            if (!$object->canFinish()) {
                $json->success = false;
                $json->message = "Không thể duyệt!";
                return Response::json($json);
            }
        } else if($request->action == 'start') {
            if (!$object->canApprove()) {
                $json->success = false;
                $json->message = "Không thể duyệt!";
                return Response::json($json);
            }
        }

        if (!$object->canApprove()) {

        }

        if ($request->ischeck == 3) {
            $rule = [
                'sender_id' => 'required',
                'total_cost_shipping' => 'required|numeric|min:0|max:9999999999',
                'driver_type' => 'required|in:1,2',
                'driver_id' => 'required_if:driver_type,1',
                'company_driver_id' => 'required_if:driver_type,2',
                'activities' => 'required|array|min:1|max:99',
                'activities.*.total_cost_transition' => 'required|numeric|min:0|max:999999999',
                // 'warehouse_exports.*.loading_cost' => 'required|numeric|min:0|max:999999999',
            ];
        } else {
            $rule = [
                'loading_cost' => 'required|numeric|min:0|max:999999999',
                'total_km_actual' => 'required|numeric|min:1|max:999999',
                'total_cost_transition' => 'required|numeric|min:0|max:9999999999',
                'diff_cost' => 'required|numeric',
                'road_id' => 'required|exists:roads,id',
                'delivery_tax_included' => 'required',
                'driver_type' => 'required|in:1,2',
                'driver_id' => 'required_if:driver_type,1',
                'company_driver_id' => 'required_if:driver_type,2',
                'activities' => 'required|array|min:1|max:99',
                'activities.*.total_cost_transition' => 'required|numeric|min:0|max:999999999',
                // 'warehouse_exports.*.loading_cost' => 'required|numeric|min:0|max:999999999',
            ];

            if($object->vehicle_company_id && $object->vehicle_company_id == auth()->user()->info->company_id) {
                if($request->action == 'start') {
                    $rule = array_merge($rule, [
                        'km_start' => 'required|numeric|min:1|max:999999999',
                    ]);
                }

                if($request->action == 'finish') {
                    $rule = array_merge($rule, [
                        'km_finish' => 'required|numeric|min:1|max:999999999',
                    ]);
                }

            }

            if($request->toll_cost && !$object->attachments) {
                $rule = array_merge($rule, [
                    'attachments' => 'required',
                ]);
            }


            if ($request->loading_cost > 0) {
                $rule = array_merge($rule, [
                    'loading_note' => 'required',
                ]);
            }

            if ($request->diff_cost != 0 || $request->business_trip_cost != 0 ) {
                $rule = array_merge($rule, [
                    'diff_note' => 'required',
                ]);
            }
        }

        $validate = Validator::make(
            $request->all(),
            $rule,
            [
                'loading_note.required' => 'Bắt buộc phải nhập',
                'diff_note.required' => 'Bắt buộc phải nhập',
                'total_km_actual.required' => 'Bắt buộc phải nhập',
                'total_cost_transition.required' => 'Bắt buộc phải nhập',
                'road_id.required' => 'Bắt buộc phải chọn',
                'driver_id.required_if' => 'Bắt buộc phải chọn',
                'company_driver_id.required_if' => 'Bắt buộc phải chọn',
                'transition_note.required' => 'Bắt buộc phải nhập',
                'delivery_tax_included.required' => 'Bắt buộc phải chọn',
                'activities.required' => 'Bắt buộc phải chọn',
                'activities.*.total_cost_transition.required' => 'Bắt buộc phải nhập',
                'sender_id.required' => 'Bắt buộc phải chọn',
                // 'warehouse_exports.*.loading_cost.required' => 'Bắt buộc phải nhập',
            ]
        );

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa thất bại!";
            return Response::json($json);
        }


        // check nếu action là xuất phát.
        if($request->action == 'start') {
            if(DeliveryTrip::query()
                ->where('vehicle_id', $object->vehicle_id)
                ->where('status', 4)->exists()) {
                $json->success = false;
                $json->message = "Xe có chuyến đang chạy!";
                return Response::json($json);
            }
        }

        DB::beginTransaction();
        try {
            $isBulky = false;
            $warehouseExports = $object->warehouse_exports;
            foreach ($warehouseExports as $export) {
                if($export->is_bulky) {
                    $isBulky = true;
                    break;
                }
            }

            $configCompany = Company::query()->find(Auth::user()->info->company_id);
            $config = Config::getConfig();

            $vat_delivery_trip_config = $config->vat_delivery_trip_percent ?? 10;
            $object->road_id = $request->road_id;
            $object->total_km_actual = $request->total_km_actual;


            if ($object->total_km_actual <= $configCompany->company_pay_km && $isBulky) {
                $object->company_pay = $request->total_cost_transition;
            }
            if ($request->ischeck == 3) {
                $object->sent_note = $request->sent_note;
                $object->sender_id = $request->sender_id;
            } elseif ($request->ischeck == 1) {
                $object->total_km_rated = $request->total_km_rated;
                $object->total_km_real = $request->total_km_real;
//                $object->total_km_suggest = $request->total_km_suggest;
                $object->km_approved = $request->km_approved;
            }
            $object->total_cost_transition = ($request->ischeck != 3) ? $request->total_cost_transition : $request->total_cost_shipping;
            $object->delivery_recipe = $request->delivery_recipe;
            $object->cost_need_allocation = $object->total_cost_transition - $object->company_pay;
            $object->driver_cost = $request->driver_cost ? $request->driver_cost : 0;
            $object->depreciation = $request->depreciation ? $request->depreciation : 0;
            $object->diff_cost = $request->diff_cost;
            $object->diff_note = $request->diff_note;
            $object->note = $request->note;
            $object->delivery_tax_included = $request->delivery_tax_included;

            if ($object->delivery_tax_included) $object->delivery_tax = $object->total_cost_transition * ($vat_delivery_trip_config / 100);
            else $object->delivery_tax = 0;
            if ($request->driver_type == Vehicle::TAI_XE_NGOAI) {
                $object->driver_id = $request->driver_id;
                $object->company_driver_id = null;
            } else {
                $object->company_driver_id = $request->company_driver_id;
                $object->driver_id = null;
            }
            $object->driver_phone = $request->driver_phone;
            $object->driver_name = $request->driver_name;
            $object->loading_cost = $request->loading_cost;
            $object->loading_note = $request->loading_note;

            $export_ids = ActivityHasDeliveryTrip::where('delivery_trip_id', $object->id)->pluck('warehouse_export_id')->toArray();
            $lot_ids = WarehouseExportLot::whereIn('parent_id', $export_ids)->pluck('id')->toArray();
            $package_ids = WarehouseExportLotPackage::whereIn('warehouse_export_lot_id', $lot_ids)->pluck('package_id')->toArray();
            $object->total_packages = count(array_unique($package_ids));

            $object->status = $request->status;
            $object->approved_time = Carbon::now();
            $object->is_two_way = $request->is_two_way;
            $object->km_additional = $request->km_additional;
            $object->price_additional = $request->price_additional;
            $object->km_start = $request->km_start;
            $object->km_finish = $request->km_finish;
            $object->toll_cost = $request->toll_cost;
            $object->business_trip_cost = $request->business_trip_cost;

            // duyệt xe chạy status = 4
            if($request->status == 4) {
                $object->date_start_run = Carbon::now();
            }

            if($request->status == 1) {
                $object->total_km_suggest = $request->total_km_suggest;
                $object->date_finish_run = Carbon::now();
            }

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'delivery_trip');
                $object->attachments = join(', ', $results);
            }

            $object->save();

            $count = count($request->activities);
            foreach($request->activities as $e) {
                $activity_trip = ActivityHasDeliveryTrip::where('delivery_trip_id', $object->id);
                if (isset($e['warehouse_export_id'])) $activity_trip = $activity_trip->where('warehouse_export_id', $e['warehouse_export_id']);
                else $activity_trip = $activity_trip->where('warehouse_import_id', $e['warehouse_import_id']);
                $activity_trip = $activity_trip->firstOrFail();
                $activity_trip->total_cost_transition = $e['total_cost_transition'];
                $activity_trip->driver_cost = $object->driver_cost / $count;
                $activity_trip->delivery_tax_included = $object->delivery_tax_included;
                if ($activity_trip->delivery_tax_included) $activity_trip->delivery_tax = $activity_trip->total_cost_transition * ($vat_delivery_trip_config / 100);
                else $activity_trip->delivery_tax = 0;
                $activity_trip->driver_id = $object->driver_id;
                $activity_trip->company_driver_id = $object->company_driver_id;
                $activity_trip->driver_phone = $object->driver_phone;
                $activity_trip->driver_name = $object->driver_name;
                $activity_trip->is_bulky = $e['is_bulky'];
                $activity_trip->is_company_sp = $e['is_company_sp'];

                $activity_trip->save();
            }

            // gửi thông báo
            if ($object->status == 1) {
                $url = route('delivery-trip-accounting.create').'?delivery_trip_id='. $object->id;
                NotificationHelper::sendNotifyWithPermission('Hạch toán vận chuyển', $url, 'Bạn có 1 phiếu chuyến xe chở hàng chờ hạch toán');
            }

            DB::commit();
            $json->success = true;
            $json->message = "Duyệt thành công!";
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            $json->success = false;
            $json->message = "Có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    public function denyApprove(Request $request, $id)
    {
        $object = ThisModel::findOrFail($id);
        $json = new stdClass();
        $rule = [
            'status' => 'required|numeric|in:6',
            'comment' => 'required',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Không duyệt thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
                $status = $request->status;
                $object->status = $status;
                $object->reason_deny = $request->comment;
                $object->save();
                DB::commit();
                $json->success = true;
                $json->message = "Không duyệt thành công!";
                return $this->responseSuccess('', 'Thao tác thành công');
        } catch (Exception $e) {
            DB::rollBack();
            $json->success = false;
            $json->message = "Có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    public function getData(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        $data = ThisModel::getDataForApprove($id);
        // bảng giá đang có hiệu lực
        $now = Carbon::now()->format('Y-m-d');

        // xe là công ty tân phát
        $type = 1;
//        $priceList = PriceListValidDelivery::query()->with(['vehicles', 'vehicles.vehicle', 'quotations.attachment',
//            'vehicles.payloads.roads', 'vehicles.payloads.payload', 'vehicles.payloads.roads.road'])
//            ->where('company_id', auth()->user()->info->company_id)
//            ->where('date_valid_from', '<=', $now)
//            ->where('date_valid_to', '>=', $now)->first();

        // check có gửi hàng
        if ($object->is_sent) {
            $type = 3;
            $priceListDeliveryVehicle = [];
            $priceListDeliveryVehiclePayload = [];
        } else {
            // là xe ngoài
            if (!($data['vehicle']['is_tanphat'])) {
                $type = 2;
            }
            $priceList = PriceListValidDelivery::query()
            ->where('company_id', auth()->user()->info->company_id)
            ->where('date_valid_from', '<=', $now)
            ->where('date_valid_to', '>=', $now)->first();

            if(! $priceList) {
                $priceList = PriceListValidDelivery::query()->where('company_id', auth()->user()->info->company_id)->latest()->first();
            }

            // đơn giá cước vượt trội trong bảng giá hiệu lực lấy theo tải trọng và dòng xe
            $priceListDeliveryVehicle = $priceList->vehicles()->where('vehicle_category_id', $object->vehicle_category_id)->first();

            $priceListDeliveryVehiclePayload = $priceListDeliveryVehicle->payloads()->where('vehicle_payload_id', $object->vehicle_payload_id)->first();
        }
        $result = [
            'data' => $data,
            'object' => $object,
            'priceList' => $priceList ?? [],
            'type' => $type,
            'priceListDeliveryVehicle' => $priceListDeliveryVehicle,
            'priceListDeliveryVehiclePayload' => $priceListDeliveryVehiclePayload,
        ];

        return $this->responseSuccess($result);
    }

    public function accounting(Request $request, $id) {
        $rule = [];
        foreach($request->activities as $key => $e) {
            if (isset($e['warehouse_export_id'])) {
                $warehouse_export = WarehouseExport::query()->find($e['warehouse_export_id']);
                $warehouse_export_request = $warehouse_export->warehouse_export_request;
                $product_export_request = $warehouse_export_request->product_export_request;
                if ($product_export_request->type == ExportModel::XUAT_DIEU_CHUYEN_KHO_CHI_NHANH) {
                    $rule['activities.'.$key.'.object_pay'] = 'required';
                }
            }
        }

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
           return $this->responseErrors('Thao tác thất bại!');
        }
        DB::beginTransaction();
        try {
            $object = DeliveryTrip::query()->find($id);
            $object->status = 3;
            $object->date_accounting = Carbon::now();
            $object->save();

            foreach($request->activities as $e) {
                $activity_trip = ActivityHasDeliveryTrip::where('delivery_trip_id', $object->id);
                if (isset($e['warehouse_export_id'])) $activity_trip = $activity_trip->where('warehouse_export_id', $e['warehouse_export_id']);
                else $activity_trip = $activity_trip->where('warehouse_import_id', $e['warehouse_import_id']);
                $activity_trip = $activity_trip->firstOrFail();
                $activity_trip->object_pay = $e['object_pay'] ?? null;
                $activity_trip->save();
            }

            $is_company_pay = false;
            $company_pay = $object->company_pay;
            if ($company_pay > 0) {
                $is_company_pay = true;
            }
            $works = Work::getByCode();
            $cost_debts = CostDebt::getByCode();
            $accounts = [];
            $group = 1;
            $total_cost_transition = 0;
            foreach ($object->activities as $activity) {
                if (isset($activity->warehouse_export_id)) {
                    $warehouse_export = $activity->warehouse_export;
                    $warehouse_export_request = $warehouse_export->warehouse_export_request;
                    $product_export_request = $warehouse_export_request->product_export_request;

                    if (in_array($product_export_request->type ,[ExportModel::XUAT_HANG_THUONG, ExportModel::XUAT_HANG_KM])) {
                        if ($product_export_request->contract_id) {
                            $contractable_id = $product_export_request->contract_id;
                            $contractable_type = Contract::class;
                        } else if ($product_export_request->service_contract_id) {
                            $contractable_id = $product_export_request->service_contract_id;
                            $contractable_type = ServiceContract::class;
                        } else if ($product_export_request->project_contract_id) {
                            $contractable_id = $product_export_request->project_contract_id;
                            $contractable_type = ProjectContract::class;
                        } else if ($product_export_request->firm_contract_id) {
                            $contractable_id = $product_export_request->firm_contract_id;
                            $contractable_type = FirmContract::class;
                        } else {
                            $contractable_id = null;
                            $contractable_type = null;
                        }
                        if ($warehouse_export_request->bear_the_shipping || !$is_company_pay) {
                            AccountDetail::createDataSaveDept($accounts, 35241, $activity->total_cost_transition, AccountDetail::TYPE_DEPT,[3311], [
                                Employee::class => $product_export_request->created_by,
                                'group' => $group,  Work::class => $works['TVC'] ?? 0,
                                'contractable_id' => $contractable_id,
                                'contractable_type' => $contractable_type,
                            ]);
                        } else {
                            AccountDetail::createDataSaveDept($accounts, 6427, $activity->total_cost_transition, AccountDetail::TYPE_DEPT, [3311], [
                                'group' => $group,
                                CostDebt::class => $cost_debts['TVC'] ?? 0,
                                'contractable_id' => $contractable_id,
                                'contractable_type' => $contractable_type,
                            ]);
                        }
                        $total_cost_transition += $activity->total_cost_transition;
                    } else if (in_array($product_export_request->type, [ExportModel::XUAT_MUON, ExportModel::KHAC])) {
                        AccountDetail::createDataSaveDept($accounts, 3351, $activity->total_cost_transition, AccountDetail::TYPE_DEPT, [3311], [
                            Employee::class => $product_export_request->created_by,
                            'group' => $group,
                            Work::class => $works['TVC'] ?? 0
                        ]);
                        $total_cost_transition += $activity->total_cost_transition;
                    } else if (in_array($product_export_request->type, [ExportModel::XUAT_TRA_NCC, ExportModel::XUAT_DIEU_KHO_NOI_BO])) {
                        if ($product_export_request->type == ExportModel::XUAT_TRA_NCC) {
                            $product_import_request = $product_export_request->product_import_request;
                            if ($product_import_request->contract_id) {
                                $contractable_id = $product_import_request->contract_id;
                                $contractable_type = Contract::class;
                            } else if ($product_import_request->service_contract_id) {
                                $contractable_id = $product_import_request->service_contract_id;
                                $contractable_type = ServiceContract::class;
                            } else if ($product_import_request->project_contract_id) {
                                $contractable_id = $product_import_request->project_contract_id;
                                $contractable_type = ProjectContract::class;
                            } else if ($product_import_request->firm_contract_id) {
                                $contractable_id = $product_import_request->firm_contract_id;
                                $contractable_type = FirmContract::class;
                            } else {
                                $contractable_id = null;
                                $contractable_type = null;
                            }
                        }

                        AccountDetail::createDataSaveDept($accounts, 6427, $activity->total_cost_transition, AccountDetail::TYPE_DEPT, [3311], [
                            'group' => $group,
                            CostDebt::class => $cost_debts['TVC'] ?? 0,
                            'contractable_id' => $contractable_id ?? null,
                            'contractable_type' => $contractable_type ?? null
                        ]);
                        $total_cost_transition += $activity->total_cost_transition;
                    } else if ($product_export_request->type == ExportModel::XUAT_DIEU_CHUYEN_KHO_CHI_NHANH) {
                        if ($activity->object_pay == 1) { // nhan vien chiu phi
                            AccountDetail::createDataSaveDept($accounts, 3351, $activity->total_cost_transition, AccountDetail::TYPE_DEPT, [3311], [
                                Employee::class => $product_export_request->created_by,
                                'group' => $group,  Work::class => $works['TVC'] ?? 0
                            ]);
                        } else {
                            AccountDetail::createDataSaveDept($accounts, 6427, $activity->total_cost_transition, AccountDetail::TYPE_DEPT, [3311], [
                                'group' => $group,
                                CostDebt::class => $cost_debts['TVC'] ?? 0
                            ]);
                        }
                        $total_cost_transition += $activity->total_cost_transition;
                    }
                }
            }


            foreach ($object->activities as $activity) {
                if (isset($activity->warehouse_import_id)) {
                    $warehouse_import = $activity->warehouse_import;
                    $warehouse_import_request = $warehouse_import->warehouse_import_request;
                    $product_import_request =  $warehouse_import_request->product_import_request;

                    if (in_array($product_import_request->type, [ImportModel::BAN_TRA_LAI, ImportModel::NHAP_BAN_MUON_TRA_LAI])) {
                        $product_export_request = $product_import_request->product_import_request;
                        if ($product_export_request->contract_id) {
                            $contractable_id = $product_export_request->contract_id;
                            $contractable_type = Contract::class;
                        } else if ($product_export_request->service_contract_id) {
                            $contractable_id = $product_export_request->service_contract_id;
                            $contractable_type = ServiceContract::class;
                        } else if ($product_export_request->project_contract_id) {
                            $contractable_id = $product_export_request->project_contract_id;
                            $contractable_type = ProjectContract::class;
                        } else if ($product_export_request->firm_contract_id) {
                            $contractable_id = $product_export_request->firm_contract_id;
                            $contractable_type = FirmContract::class;
                        } else {
                            $contractable_id = null;
                            $contractable_type = null;
                        }
                        AccountDetail::createDataSaveDept($accounts, 3351, $activity->total_cost_transition, AccountDetail::TYPE_DEPT, [3311], [
                            Employee::class => $product_import_request->created_by,
                            'group' => $group,
                            Work::class => $works['TVC'] ?? 0,
                            'contractable_id' => $contractable_id,
                            'contractable_type' => $contractable_type
                        ]);
                        $total_cost_transition += $activity->total_cost_transition;
                    } else if ($product_import_request->type == ImportModel::MUON_TRA_LAI) {
                        AccountDetail::createDataSaveDept($accounts, 3351, $activity->total_cost_transition, AccountDetail::TYPE_DEPT, [3311], [
                            Employee::class => $product_import_request->created_by,
                            'group' => $group,
                            Work::class => $works['TVC'] ?? 0
                        ]);
                        $total_cost_transition += $activity->total_cost_transition;
                    }
                }
            }
            AccountDetail::createDataSaveDept($accounts, 1331, $object->delivery_tax, AccountDetail::TYPE_DEPT, [3311], ['group' => $group]);
            AccountDetail::createDataSaveDept($accounts, 3311, ($total_cost_transition + $object->delivery_tax), AccountDetail::TYPE_HAS, [3351, 6427, 35241, 1331], ['group' => $group]);

            AccountDetail::saveAccountDetail($accounts, $object->id, DeliveryTrip::class);
            DB::commit();
            return $this->responseSuccess();
        } catch (Exception $e) {
            DB::rollback();
            return $this->responseErrors('Có lỗi xảy ra');
        }
    }

    public function getRoadInfo(Request $request, $id) {
        $json = new stdClass();
        if (!$request->road_id) {
            $json->success = false;
            $json->message = "Thiếu thông tin";
            return Response::json($json);
        }
        //
        $data = ThisModel::getRoadInfo($id, $request->road_id);

        if (!$data) {
            $json->success = false;
            $json->message = "Không có thông tin";
            return Response::json($json);
        }

        $json->success = true;
        $json->data = $data;
        return Response::json($json);
    }

    public function getRoads(Request $request, $id) {
        $json = new stdClass();
        if (!$request->warehouse_id) {
            $json->success = false;
            $json->message = "Thiếu thông tin";
            return Response::json($json);
        }

        $trip = ThisModel::find($id);

        if (!$trip) {
            $json->success = false;
            $json->message = "Không có thông tin";
            return Response::json($json);
        }

        $json->success = true;
        $json->data = Vehicle::getRoads($trip->vehicle_id, $request->warehouse_id);
        return Response::json($json);
    }

    public function updateCompanyPay() {
        DB::beginTransaction();
        try {
            $deliveryTrips = DeliveryTrip::query()->where('company_pay', '>', 0)
                ->whereHas('activities', function ($q) {
                    $q->where('total_cost_transition', '>', 0);
                })->get();

            foreach ($deliveryTrips as $deliveryTrip) {
              $deliveryTrip->company_pay = 0;
              $deliveryTrip->cost_need_allocation = $deliveryTrip->total_cost_transition;

              $deliveryTrip->save();
            }

            DB::commit();
            return response()->json(['success']);
        } catch (\Exception $e) {
            Log::error($e);
            DB::rollBack();
            return response()->json([$e->getMessage()]);
        }
    }

    public function print(Request $request, $id) {
        $data = ThisModel::getDataForApprove($id);
        $template = ReportTemplate::where('id', ReportTemplate::CHI_TIET_CHUYEN_XE_CHO_HANG)->firstOrFail();

        $printService = new DeliveryTripPrintService();
        $result = $printService->getDataPrint($request, $data);
        $template = fillReport($template->template,$result);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function printList(Request $request) {
        $objects = ThisModel::searchByFilter($request)->get();

        $template = ReportTemplate::where('id', ReportTemplate::CHI_TIET_CHUYEN_XE_CHO_HANG)->firstOrFail();

        $printService = new DeliveryTripPrintService();
        $result = $printService->getDataPrintList($request, $objects);
        $template = fillReport($template->template,$result);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function export(Request $request, $id) {
        $data = ThisModel::getDataForApprove($id);
        $printService = new DeliveryTripPrintService();
        $result = $printService->getDataPrint($request, $data);

        return (new DeliveryTripExcel())
            ->forData($result)
            ->download('chi_tiet_chuyen_xe.xlsx');
    }

    public function exportList(Request $request) {
        $objects = ThisModel::searchByFilter($request)->get();
        $printService = new DeliveryTripPrintService();
        $result = $printService->getDataPrintList($request, $objects);

        return (new ListDeliveryTripExcel())
            ->forData($result)
            ->download('danh_sach_chuyen_xe.xlsx');
    }
}
