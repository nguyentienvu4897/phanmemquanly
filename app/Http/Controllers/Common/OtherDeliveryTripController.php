<?php

namespace App\Http\Controllers\Common;

use App\Employee;
use App\ExcelExports\ListOtherDeliveryExcel;
use App\ExcelExports\OtherDeliveryTripExcel;
use App\Helpers\CmcS3Helper;
use App\Helpers\NotificationHelper;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Company;
use App\Model\Common\DeliveryContract;
use App\Model\Common\FinalDeliveryContractVehiclePayloadRoad;
use App\Model\Common\Notification;
use App\Model\Common\OtherDeliveryTrip;
use App\Model\Common\PriceListValidDelivery;
use App\Model\Common\ReportTemplate;
use App\Model\Common\Road;
use App\Model\Common\TanPhatDelivery;
use App\Model\Common\TanPhatDeliveryVehiclePayload;
use App\Model\Common\TanPhatDeliveryVehiclePayloadRoad;
use App\Model\Warehouse\ActivityHasOtherDeliveryTrip;
use App\Model\Warehouse\WarehouseExportLot;
use App\Model\Warehouse\WarehouseExportLotPackage;
use App\Services\OtherDeliveryTrip\OtherDeliveryTripService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;
use Response;
use App\Model\Common\Drive;
use App\Model\Common\Config;
use App\Model\Common\Vehicle;
use App\Model\Common\OtherDeliveryTrip as ThisModel;
use App\Model\Common\TanPhatOtherDelivery;
use Yajra\DataTables\DataTables;
use Illuminate\Validation\Rule;
use Validator;
use stdClass;
use DB;
use Auth;
use App\Http\Controllers\Controller;
use \Carbon\Carbon;
use Illuminate\Support\Facades\Validator as FacadesValidator;

class OtherDeliveryTripController extends Controller
{
    use ResponseTrait;
    protected $view = 'common.other_delivery_trips';

    //Lấy danh sách
    public function index(Request $request)
    {
        $type = $request->get('type', 'index');

        return view($this->view.'.index', compact('type'));
    }

    public function all(Request $request)
    {
        $type = 'all';

        return view($this->view.'.index', compact('type'));
    }

    // Hàm phân trang, search cho datatable.
    public function searchData(Request $request)
    {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('code', function ($object) {
                return '<a href="'.route('otherDeliveryTrip.show', $object->id).'" title="Xem">' . $object->code . '</a>';
            })
            ->editColumn('created_at', function ($object) {
                return \Carbon\Carbon::parse($object->created_at)->format('d/m/Y');
            })
            ->editColumn('approved_time', function ($object) {
                return $object->approved_time ? \Carbon\Carbon::parse($object->updated_at)->format('d/m/Y') : '';
            })
            ->editColumn('status', function ($object) {
                if ($object->status == 1) {
                    return '<span class="bg-danger status-span">Chờ hạch toán</span>';
                } else if ($object->status == 2) {
                    return '<span class="bg-warning status-span">Đang tạo</span>';
                } else if ($object->status == 3) {
                    return '<span class="bg-success status-span">Đã hạch toán</span>';
                } else if ($object->status == 4) {
                    return '<span class="bg-warning status-span">Đang chạy</span>';
                } else if ($object->status == 5) {
                    return '<span class="bg-warning status-span">Chờ duyệt</span>';
                } else if ($object->status == 6) {
                    return '<span class="bg-danger status-span">Không duyệt</span>';
                } else if ($object->status == 7) {
                    return '<span class="bg-danger status-span">Đang hạch toán</span>';
                }
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if ($object->canEdit()) {
                    $result .= '<a href="'. route('otherDeliveryTrip.edit', $object->id) .'" title="Sửa" class="dropdown-item"><i class="fa fa-angle-right"></i>Sửa</a> ';
                }

                // duyệt chuyến xe xuất phát
                if ($object->canStart()) {
                    $result = $result. ' <a href="'. route('otherDeliveryTrip.approve', $object->id) .'?type=start" title="Duyệt xe xuất phát" class="dropdown-item"><i class ="fa fa-angle-right"></i> Duyệt xe xuất phát</a>';
                }

                // kết thúc chuyến xe
                if ($object->canFinish()) {
                    $result = $result. ' <a href="'. route('otherDeliveryTrip.approve', $object->id) .'?type=finish" title="Kết thúc chuyến xe" class="dropdown-item"><i class ="fa fa-angle-right"></i> Kết thúc chuyến xe</a>';
                }

                // duyệt chuyến xe
                if ($object->canApprove()) {
                    $result = $result. ' <a href="'. route('otherDeliveryTrip.approve', $object->id) .'" title="Duyệt xe xuất phát" class="dropdown-item"><i class ="fa fa-angle-right"></i> Duyệt</a>';
                }

                if ($object->canDelete()) {
                    $result = $result. ' <a href="'. route('otherDeliveryTrip.delete', $object->id) .'" title="Xóa" class="dropdown-item confirm"><i class ="fa fa-angle-right"></i>   Xóa</a>';
                }
//                // không duyệt
                if ($object->canDeny()) {
                    $result = $result. ' <a href="'. route('otherDeliveryTrip.denyApprove', $object->id) .'" title="Không duyệt" class="dropdown-item confirm"><i class ="fa fa-angle-right"></i>   Không duyệt</a>';
                }

                // hạch toán chuyến xe
                if ($object->canAccounting()) {
                    $result = $result. ' <a href="'. route('other-delivery-trip-accounting.create') .'?other_delivery_trip_id='.$object->id.'" title="Hạch toán chuyến xe" class="dropdown-item"><i class ="fa fa-angle-right"></i> Hạch toán chuyến xe</a>';
                }

                $result = $result.' <a href="'.route('otherDeliveryTrip.print', $object->id).'" title="In" class="dropdown-item"><i class ="fa fa-angle-right"></i> In</a>';
                $result = $result.' <a href="'.route('otherDeliveryTrip.export', $object->id).'" title="Xuất excel" class="dropdown-item"><i class ="fa fa-angle-right"></i> Xuất excel</a>';

                $result = $result. '</div></div>';
                return $result;
            })
            ->addColumn('supplier', function ($object) {
                if($object->vehicle->is_tanphat) {
                    return $object->vehicle_company->name;
                } else {
                    return $object->vehicle_owner->fullname;
                }
            })

            ->addIndexColumn()
            ->rawColumns(['action', 'status', 'code'])
            ->make(true);
    }

    public function delete($id)
    {
        $object = ThisModel::findOrFail($id);

        if (!$object->canDelete()) {
            $message = array(
                "message" => "Không thể xóa!",
                "alert-type" => "warning"
            );

            return redirect()->route('otherDeliveryTrip.index')->with($message);
        }
        $object->delete();

        $message = array(
            "message" => "Xóa thành công!",
            "alert-type" => "success"
        );

        return redirect()->route('otherDeliveryTrip.index')->with($message);
    }

    public function show(Request $request, $id) {
        $data = ThisModel::getDataForShow($id);
        $employees = Employee::getEmployeeByCompany(auth()->user()->info->company_id);

        $now = Carbon::now()->format('Y-m-d');
        $object = ThisModel::query()->with(['activities', 'activities.warehouse_export', 'vehicle_owner', 'vehicle_company', 'activities.warehouse_import'])->findOrFail($id);
        $employees = Employee::getEmployeeByCompany(auth()->user()->info->company_id);
        $priceList = PriceListValidDelivery::query()
            ->where('company_id', auth()->user()->info->company_id)
            ->where('date_valid_from', '<=', $now)
            ->where('date_valid_to', '>=', $now)->first();

        if(! $priceList) {
            $priceList = PriceListValidDelivery::query()->where('company_id', auth()->user()->info->company_id)->latest()->first();
        }

        // công thức vận chuyển
        $tp_delivery = TanPhatDelivery::query()
            ->with(['vehicles.payloads', 'vehicles.payloads.roads'])
            ->where('company_id', auth()->user()->info->company_id)->first();

        $object->date_start_run = $object->date_start_run ? Carbon::parse($object->date_start_run)->format('d/m/Y H:i') : null;
        $object->date_finish_run = $object->date_finish_run ? Carbon::parse($object->date_finish_run)->format('d/m/Y H:i') : null;

        return view($this->view.'.show', compact(['object', 'data', 'employees', 'priceList', 'tp_delivery']));
    }

    public function create() {
        $now = Carbon::now()->format('Y-m-d');
        $employees = Employee::getEmployeeByCompany(auth()->user()->info->company_id);

        $priceList = PriceListValidDelivery::query()
            ->where('company_id', auth()->user()->info->company_id)
            ->where('date_valid_from', '<=', $now)
            ->where('date_valid_to', '>=', $now)->first();

        if(! $priceList) {
            $priceList = PriceListValidDelivery::query()->where('company_id', auth()->user()->info->company_id)->latest()->first();
        }

        // công thức vận chuyển
        $tp_delivery = TanPhatDelivery::query()
            ->with(['vehicles.payloads', 'vehicles.payloads.roads'])
            ->where('company_id', auth()->user()->info->company_id)->first();

        return view($this->view.'.create', compact('employees', 'priceList', 'tp_delivery'));
    }

    public function edit(Request $request, $id) {
        $now = Carbon::now()->format('Y-m-d');
        $object = ThisModel::query()->with(['activities', 'activities.warehouse_export', 'vehicle_owner', 'vehicle_company',
            'activities.warehouse_import'])->findOrFail($id);
        $employees = Employee::getEmployeeByCompany(auth()->user()->info->company_id);
        $priceList = PriceListValidDelivery::query()
            ->where('company_id', auth()->user()->info->company_id)
            ->where('date_valid_from', '<=', $now)
            ->where('date_valid_to', '>=', $now)->first();

        if(! $priceList) {
            $priceList = PriceListValidDelivery::query()->where('company_id', auth()->user()->info->company_id)->latest()->first();
        }

        // công thức vận chuyển
        $tp_delivery = TanPhatDelivery::query()
            ->with(['vehicles.payloads', 'vehicles.payloads.roads'])
            ->where('company_id', auth()->user()->info->company_id)->first();

//        if (!$object->canEdit()) return view('not_found');
        return view($this->view.'.edit', compact(['object', 'employees', 'priceList', 'tp_delivery']));
    }

    public function store(Request $request)
    {
        $json = new stdClass();

        // Thêm custom validation rule 
        FacadesValidator::extend('equal_to_activities_sum', function($attribute, $value, $parameters, $validator) {
            $activities = request()->get('activities', []);
            $sumActivityCosts = array_reduce($activities, function($sum, $activity) {
                return $sum + floatval($activity['total_cost_transition']);
            }, 0);
            return floatval($value) === $sumActivityCosts;
        });
        // validate nếu gửi hàng
        if ($request->is_sent) {
            $rule = [
                    'vehicle_id' => 'required',
                    'total_cost_transition' => 'required|numeric|min:0|max:9999999999|equal_to_activities_sum',
                    'sent_note' => 'required',
                    'driver_id' => 'required_if:driver_type,==,1',
                    'company_driver_id' => 'required_if:driver_type,==,2',
                    'sender_id' => 'required',
                    'activities' => 'required|array|min:1|max:99',
                    'activities.*.employee_id' => 'required',
                    'activities.*.total_cost_transition' => 'required|numeric|min:1|max:999999999',
            ];
        } else {
            if(!$request->road_default && !$request->road_not_default) {
                $json->success = false;
                $json->message = "Vui lòng chọn tuyến cố định hoặc không có sẵn!";
                return Response::json($json);
            }
        }
        // nếu tích tuyến cố định
        if($request->road_default) {
            $rule = [
                'vehicle_id' => 'required|exists:vehicles,id',
                'vehicle_category_id' => 'required',
                'vehicle_payload_id' => 'required',
                'total_cost_transition' => 'required|numeric|min:0|max:9999999999|equal_to_activities_sum',
                'road_cost' => 'nullable|numeric|min:0|max:9999999999',
                // 'start_point' => 'required_if:road_id,null',
                // 'end_point' => 'required_if:road_id,null',
                'driver_type' => 'required|in:1,2',
                'driver_id' => 'required_if:driver_type,1',
                'company_driver_id' => 'required_if:driver_type,2',
                'depreciation' => 'nullable|numeric|min:0|max:9999999999',
                'driver_cost' => 'nullable|numeric|min:0|max:9999999999',
                'status' => 'required|in:1,2,3',
                'total_km_actual' => 'required|numeric|min:1|max:999999',
                'diff_cost' => 'required|numeric',
                'road_id' => 'required|exists:roads,id',
                'delivery_tax_included' => 'required',
                'diff_note' => 'required',
                'activities' => 'required|array|min:1|max:99',
                'activities.*.employee_id' => 'required',
                'activities.*.total_cost_transition' => 'required|numeric|min:1|max:999999999',
            ];
        } elseif($request->road_not_default) {
            $rule = [
                'vehicle_id' => 'required',
                'vehicle_category_id' => 'required',
                'vehicle_payload_id' => 'required',
                'road_cost' => 'nullable|numeric|min:0|max:9999999999',
                'total_cost_transition' => 'required|numeric|min:0|max:9999999999|equal_to_activities_sum',
                'start_point' => 'required',
                'end_point' => 'required',
                'driver_type' => 'required|in:1,2',
                'driver_id' => 'required_if:driver_type,1',
                'company_driver_id' => 'required_if:driver_type,2',
                'depreciation' => 'nullable|numeric|min:0|max:9999999999',
                'driver_cost' => 'nullable|numeric|min:0|max:9999999999',
                'status' => 'required|in:1,2,3',
                'note' => 'required_without:price_additional',
                'km' => 'required|not_in:0',
                'diff_cost' => 'required|numeric',
                'delivery_tax_included' => 'required',
                'activities' => 'required|array|min:1|max:99',
                'activities.*.total_cost_transition' => 'required|numeric|min:1|max:999999999',
                'activities.*.employee_id' => 'required',
                'diff_note' => 'required',
//                'activities.*.is_bulky' =>  'required_unless:activities.*.is_company_sp,1',
//                'activities.*.is_company_sp' =>  'required_unless:activities.*.is_bulky,1',
            ];


        }

        if($request->get('activities')) {
            foreach ($request->get('activities') as $key => $actitvity) {
                if($actitvity['is_bulky'] == 0 && $actitvity['is_company_sp'] == 0) {
                    $rule['activities.*.is_company_sp'] = 'not_in:0';
                    $rule['activities.'.$key.'.is_bulky'] = 'not_in:0';
                }
            }
        }

        if($request->toll_cost && $request->road_default) {
            $rule = array_merge($rule, [
                'attachments' => 'required',
            ]);
        }
        $validate = Validator::make(
            $request->all(),
            $rule,
            [
                'note.required' => 'Bắt buộc phải nhập',
                'start_point.required' => 'Bắt buộc phải nhập',
                'end_point.required' => 'Bắt buộc phải nhập',
                'total_cost_transition.required' => 'Bắt buộc phải nhập',
                'total_cost_transition.equal_to_activities_sum' => 'Tổng cước vận chuyển thực tế phải bằng tổng cước của các hoạt động',
                'vehicle_id.required' => 'Bắt buộc phải chọn',
                'driver_id.required_if' => 'Bắt buộc phải chọn',
                'company_driver_id.required_if' => 'Bắt buộc phải chọn',
            ]
        );

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo thất bại!";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
            $object = new ThisModel();

            $vehicle = Vehicle::find($request->vehicle_id);
            $object->name = ($vehicle->is_tanphat ? 'TP' : $vehicle->supplier->code).' - '.$vehicle->payload->name.' - '.$vehicle->license_plate->name.' - '.date('d/m/Y-H:i');
            $object->vehicle_id = $request->vehicle_id;
            $object->vehicle_owner_id = $vehicle->owner;
            $object->vehicle_company_id = $vehicle->company_id;
            $object->license_plate_id = $vehicle->license_plate_id;
            $object->status = $request->status;
            $object->start_point = $request->start_point;
            $object->end_point = $request->end_point;
            $object->km = $request->km;
            $object->total_cost_transition = $request->total_cost_transition;
            $object->delivery_tax_included = $request->delivery_tax_included;
            $object->sent_note = $request->sent_note;
            if($request->road_default) {
                $object->road_id = $request->road_id;
            }
            $object->payer_employee_id = $request->payer_employee_id;

            if ($object->delivery_tax_included) $object->delivery_tax = $object->total_cost_transition * 8 / 100;
            else $object->delivery_tax = 0;


            if ($object->vehicle_company_id && $vehicle->is_tanphat) {
                if (!TanPhatOtherDelivery::where('company_id', $object->vehicle_company_id)->first()) {
                    DB::rollback();
                    $json->success = false;
                    $json->message = "Chưa có công thức!";
                    return Response::json($json);
                }
                $object->road_cost = $request->road_cost ? $request->road_cost : 0;
                $object->driver_cost = $request->driver_cost ? $request->driver_cost : 0;
                $object->depreciation = $request->depreciation ? $request->depreciation : 0;
            }

            $object->note = $request->note;

            if ($request->driver_type == Vehicle::TAI_XE_NGOAI) {
                $object->driver_id = $request->driver_id;
                $object->company_driver_id = null;
            } else {
                $object->company_driver_id = $request->company_driver_id;
                $object->driver_id = null;
            }

            $object->driver_phone = $request->driver_phone;
            $object->driver_name = $request->driver_name;
            $object->cost_need_allocation = $object->total_cost_transition - $object->company_pay;
            $object->diff_cost = $request->diff_cost;
            $object->diff_note = $request->diff_note;
            $object->is_two_way = $request->is_two_way;
            $object->road_not_default = $request->road_not_default;
            $object->road_default = $request->road_default;
            $object->km_additional = $request->km_additional;
            $object->price_additional = $request->price_additional;
            $object->km_start = $request->km_start;
            $object->km_finish = $request->km_finish;
            $object->toll_cost = $request->toll_cost;
            $object->business_trip_cost = $request->business_trip_cost;
            $object->vehicle_payload_id = $request->vehicle_payload_id ?? null;
            $object->vehicle_category_id = $request->vehicle_category_id ?? null;
            $object->total_km_actual = $request->total_km_actual;
            $object->is_sent = $request->is_sent;
            $object->total_km_rated = $request->total_km_rated;
            $object->total_km_real = $request->total_km_real;
//            $object->total_km_suggest = $request->total_km_suggest;
            $object->km_approved = $request->km_approved;

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'other_delivery_trips');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }
            if ($request->is_sent) {
                $object->sender_id = $request->sender_id;
            }
            $object->save();

            $object->generateCode();

            if($request->activities) {
                foreach ($request->activities as $activity) {
                    $activityHasOtherDeliveryTrip = new ActivityHasOtherDeliveryTrip();
                    if(@$activity['warehouse_import_id']) {
                        $activityHasOtherDeliveryTrip->warehouse_import_id = $activity['warehouse_import_id'];
                    } elseif (@$activity['warehouse_export_id']) {
                        $activityHasOtherDeliveryTrip->warehouse_export_id = $activity['warehouse_export_id'];
                    }

                    $activityHasOtherDeliveryTrip->other_delivery_trip_id = $object->id;
                    $activityHasOtherDeliveryTrip->vehicle_id = $object->vehicle_id;
                    $activityHasOtherDeliveryTrip->employee_id = $activity['employee_id'];
                    $activityHasOtherDeliveryTrip->vehicle_owner_id = $object->vehicle->owner;
                    $activityHasOtherDeliveryTrip->vehicle_company_id = $object->vehicle->company_id;
                    $activityHasOtherDeliveryTrip->total_cost_transition = $activity['total_cost_transition'];
                    $activityHasOtherDeliveryTrip->object_pay = $request->object_pay;
                    $activityHasOtherDeliveryTrip->is_company_sp = $activity['is_company_sp'];
                    $activityHasOtherDeliveryTrip->is_bulky = $activity['is_bulky'];
                    $activityHasOtherDeliveryTrip->delivery_tax = $request->delivery_tax;

                    $activityHasOtherDeliveryTrip->save();
                }
            }

            DB::commit();
            $json->success = true;
            $json->message = 'Tạo thành công';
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

         // Thêm custom validation rule 
         FacadesValidator::extend('equal_to_activities_sum', function($attribute, $value, $parameters, $validator) {
            $activities = request()->get('activities', []);
            $sumActivityCosts = array_reduce($activities, function($sum, $activity) {
                return $sum + floatval($activity['total_cost_transition']);
            }, 0);
            return floatval($value) === $sumActivityCosts;
        });
//        if (!$object->canEdit()) {
//            $json->success = false;
//            $json->message = "Không thể sửa!";
//            return Response::json($json);
//        }
        if ($request->is_sent) {
            $rule = [
                    'vehicle_id' => 'required|exists:vehicles,id',
                    'driver_id' => 'required_if:driver_type,==,1',
                    'company_driver_id' => 'required_if:driver_type,==,2',
                    'total_cost_transition' => 'required|numeric|min:0|max:9999999999|equal_to_activities_sum',
                    'sent_note' => 'required',
                    'activities' => 'required|array|min:1|max:99',
                    'activities.*.employee_id' => 'required',
                    'activities.*.total_cost_transition' => 'required|numeric|min:1|max:999999999',
            ];
        } else {
            if(!$request->road_default && !$request->road_not_default) {
                $json->success = false;
                $json->message = "Vui lòng chọn tuyến cố định hoặc không có sẵn!";
                return Response::json($json);
            }
        }

        if($request->road_default) {
            $rule = [
                'vehicle_id' => 'required|exists:vehicles,id',
                'vehicle_category_id' => 'required',
                'vehicle_payload_id' => 'required',
                'total_cost_transition' => 'required|numeric|min:0|max:9999999999|equal_to_activities_sum',
                'road_cost' => 'nullable|numeric|min:0|max:9999999999',
                'start_point' => 'required_if:road_id,null',
                'end_point' => 'required_if:road_id,null',
                'driver_type' => 'required|in:1,2',
                'driver_id' => 'required_if:driver_type,1',
                'company_driver_id' => 'required_if:driver_type,2',
                'depreciation' => 'nullable|numeric|min:0|max:9999999999',
                'driver_cost' => 'nullable|numeric|min:0|max:9999999999',
                'status' => 'required|in:1,2,3',
                'diff_note' => 'required',
                'total_km_actual' => 'required|numeric|min:1|max:999999',
                'diff_cost' => 'required|numeric',
                'road_id' => 'required|exists:roads,id',
                'delivery_tax_included' => 'required',
                'activities' => 'required|array|min:1|max:99',
                'activities.*.employee_id' => 'required',
                'activities.*.total_cost_transition' => 'required|numeric|min:1|max:999999999',
//                'activities.*.is_bulky' => "required_if:activities.*.is_company_sp,0",
//                'activities.*.is_company_sp' => "required_if:activities.*.is_bulky,0",
            ];


        } elseif($request->road_not_default) {
            $rule = [
                'vehicle_id' => 'required',
                'vehicle_category_id' => 'required',
                'vehicle_payload_id' => 'required',
                'road_cost' => 'nullable|numeric|min:0|max:9999999999',
                'start_point' => 'required',
                'end_point' => 'required',
                'driver_type' => 'required|in:1,2',
                'driver_id' => 'required_if:driver_type,1',
                'company_driver_id' => 'required_if:driver_type,2',
                'depreciation' => 'nullable|numeric|min:0|max:9999999999',
                'driver_cost' => 'nullable|numeric|min:0|max:9999999999',
                'status' => 'required|in:1,2,3',
                'diff_note' => 'required',
                'km' => 'required|not_in:0',
                'diff_cost' => 'required|numeric',
                'delivery_tax_included' => 'required',
                'activities' => 'required|array|min:1|max:99',
                'activities.*.employee_id' => 'required',
                'activities.*.total_cost_transition' => 'required|numeric|min:1|max:999999999',
            ];
        }

        if($request->get('activities')) {
            foreach ($request->get('activities') as $key => $actitvity) {
                if($actitvity['is_bulky'] == 0 && $actitvity['is_company_sp'] == 0) {
                    $rule['activities.*.is_company_sp'] = 'not_in:0';
                    $rule['activities.'.$key.'.is_bulky'] = 'not_in:0';
                }
            }
        }


        if($request->toll_cost && $request->road_default && !$object->attachments) {
            $rule = array_merge($rule, [
                'attachments' => 'required',
            ]);
        }

        $validate = Validator::make(
            $request->all(),
            $rule,
            [
                'note.required' => 'Bắt buộc phải nhập',
                'start_point.required' => 'Bắt buộc phải nhập',
                'end_point.required' => 'Bắt buộc phải nhập',
                'km.required' => 'Bắt buộc phải nhập',
                'km.min' => 'Bắt buộc phải nhập',
                'total_cost_transition.required' => 'Bắt buộc phải nhập',
                'total_cost_transition.equal_to_activities_sum' => 'Tổng cước vận chuyển thực tế phải bằng tổng cước của các hoạt động',
                'vehicle_id.required' => 'Bắt buộc phải chọn',
                'driver_id.required_if' => 'Bắt buộc phải chọn',
                'company_driver_id.required_if' => 'Bắt buộc phải chọn',
            ]
        );

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $vehicle = Vehicle::find($object->vehicle_id);

            $object->vehicle_id = $request->vehicle_id;
            $object->vehicle_owner_id = $vehicle->owner;
            $object->vehicle_company_id = $vehicle->company_id;
            $object->license_plate_id = $vehicle->license_plate_id;

            $object->status = $request->status;
            $object->start_point = $request->start_point;
            $object->end_point = $request->end_point;
            $object->km = $request->km;
            $object->total_cost_transition = $request->total_cost_transition;
            $object->delivery_tax_included = $request->delivery_tax_included;

            if($request->road_default) {
                $object->road_id = $request->road_id;
            }

            $object->payer_employee_id = $request->payer_employee_id;

            if ($object->delivery_tax_included) $object->delivery_tax = $object->total_cost_transition * 8 / 100;
            else $object->delivery_tax = 0;

            if ($object->vehicle_company_id && $vehicle->is_tanphat) {
                if (!TanPhatOtherDelivery::where('company_id', $object->vehicle_company_id)->first()) {
                    DB::rollback();
                    $json->success = false;
                    $json->message = "Chưa có công thức!";
                    return Response::json($json);
                }
                $object->road_cost = $request->road_cost ? $request->road_cost : 0;
                $object->driver_cost = $request->driver_cost ? $request->driver_cost : 0;
                $object->depreciation = $request->depreciation ? $request->depreciation : 0;
            }

            $object->note = $request->note ?? '';
            $object->sent_note = $request->sent_note;

            if ($request->driver_type == Vehicle::TAI_XE_NGOAI) {
                $object->driver_id = $request->driver_id;
                $object->company_driver_id = null;
            } else {
                $object->company_driver_id = $request->company_driver_id;
                $object->driver_id = null;
            }
            $object->driver_phone = $request->driver_phone;
            $object->driver_name = $request->driver_name;
            $object->cost_need_allocation = $object->total_cost_transition - $object->company_pay;
            $object->diff_cost = $request->diff_cost;
            $object->diff_note = $request->diff_note;
            $object->is_two_way = $request->is_two_way;
            $object->road_default = $request->road_default;
            $object->road_not_default = $request->road_not_default;
            $object->km_additional = $request->km_additional;
            $object->price_additional = $request->price_additional;
            $object->km_start = $request->km_start;
            $object->km_finish = $request->km_finish;
            $object->toll_cost = $request->toll_cost;
            $object->business_trip_cost = $request->business_trip_cost;
            $object->vehicle_payload_id = $request->vehicle_payload_id;
            $object->vehicle_category_id = $request->vehicle_category_id;
            $object->total_km_actual = $request->total_km_actual;
            $object->total_km_rated = $request->total_km_rated;
            $object->total_km_real = $request->total_km_real;
//            $object->total_km_suggest = $request->total_km_suggest;
            $object->km_approved = $request->km_approved;

            if ($object->status == 1) $object->approved_time = Carbon::now();

            if ($request->is_sent) {
                $object->is_sent = $request->is_sent;
                $object->sender_id = $request->sender_id;
            }
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'other_delivery_trips');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->save();

            if($request->activities) {
                $object->activities()->delete();

                foreach ($request->activities as $activity) {
                    $activityHasOtherDeliveryTrip = new ActivityHasOtherDeliveryTrip();
                    if(@$activity['warehouse_import_id']) {
                        $activityHasOtherDeliveryTrip->warehouse_import_id = $activity['warehouse_import_id'];
                    } elseif (@$activity['warehouse_export_id']) {
                        $activityHasOtherDeliveryTrip->warehouse_export_id = $activity['warehouse_export_id'];
                    }

                    $activityHasOtherDeliveryTrip->other_delivery_trip_id = $object->id;
                    $activityHasOtherDeliveryTrip->vehicle_id = $object->vehicle_id;
                    $activityHasOtherDeliveryTrip->employee_id = $activity['employee_id'];
                    $activityHasOtherDeliveryTrip->vehicle_owner_id = $object->vehicle->owner;
                    $activityHasOtherDeliveryTrip->vehicle_company_id = $object->vehicle->company_id;
                    $activityHasOtherDeliveryTrip->total_cost_transition = $activity['total_cost_transition'];
                    $activityHasOtherDeliveryTrip->object_pay = $request->object_pay;
                    $activityHasOtherDeliveryTrip->is_company_sp = $activity['is_company_sp'];
                    $activityHasOtherDeliveryTrip->is_bulky = $activity['is_bulky'];
                    $activityHasOtherDeliveryTrip->delivery_tax = $request->delivery_tax;

                    $activityHasOtherDeliveryTrip->save();
                }
            }


            DB::commit();
            $json->success = true;
            $json->message = 'Cập nhật thành công';
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            $json->success = false;
            $json->message = "Có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    public function getVehicleInfo(Request $request) {
        $json = new stdClass();
        $json->success = true;
        if (!$request->vehicle_id) {
            $json->success = false;
            $json->message = "Thiếu thông tin";
            return Response::json($json);
        }
        $vehicle = Vehicle::findOrFail($request->vehicle_id);
        if (!$vehicle->is_tanphat) {
            $data = [];
            $data['vehicle_owner'] = $vehicle->supplier;
            $data['vehicle_company'] = $vehicle->company;
        } else {
            $data = TanPhatDelivery::where('company_id', $vehicle->company_id)->first();
            if (!$data) {
                $json->success = false;
                $json->message = "Chưa có công thức";
                return Response::json($json);
            }
            $data = $data->toArray();
            $data['fuel_price'] = $vehicle->fuel->price;
            $data['vehicle_owner'] = $vehicle->supplier;
            $data['vehicle_company'] = $vehicle->company;
        }

        $data['roads'] = $this->getRoads($vehicle);
        $data['is_tanphat'] = $vehicle->is_tanphat;

        $json->data = $data;
        return Response::json($json);
    }

    public function getRoadInfo(Request $request) {
        $json = new stdClass();

        if(! $request->road_id) {
            $json->success = false;
            return Response::json($json);
        }
        $vehicle = Vehicle::findOrFail($request->vehicle_id);
        if ($vehicle->is_tanphat) {
            $delivery = TanPhatDelivery::where('company_id', $vehicle->company_id)->first();
            if (!$delivery) return false;
            $road_info = TanPhatDeliveryVehiclePayloadRoad::where('tan_phat_delivery_id', $delivery->id)
                ->where('vehicle_category_id', $vehicle->vehicle_category_id)
                ->where('vehicle_payload_id', $vehicle->vehicle_payload_id)
                ->where('road_id', $request->road_id)
                ->first();
            if (!$road_info) return false;
            $data = [
                'is_tanphat' => true,
                'km' => $road_info->km,
                'road_cost' => $road_info->road_cost,
                'bribery_cost' => $road_info->parent->bribery_cost,
                'driver_salary' => $road_info->parent->driver_salary,
                'fuel' => $road_info->parent->fuel,
                'fuel_price' => $vehicle->fuel->price,
                'depreciation' => $road_info->parent->depreciation,
            ];
        } else {
            $delivery_contract_ids = DeliveryContract::active()->where('supplier_id', $vehicle->owner)->pluck('id')->toArray();
            if (!$delivery_contract_ids) return false;
            $road_info = FinalDeliveryContractVehiclePayloadRoad::whereIn('delivery_contract_id', $delivery_contract_ids)
                ->where('vehicle_category_id', $vehicle->vehicle_category_id)
                ->where('vehicle_payload_id', $vehicle->vehicle_payload_id)
                ->where('road_id', $request->road_id)
                ->first();
            $delivery_contract = DeliveryContract::query()->find($road_info->delivery_contract_id);
            if (!$road_info) return false;
            $data = [
                'is_tanphat' => false,
                'km' => $road_info->km,
                'cost' => $road_info->cost,
                'min_extra_km' => $delivery_contract->final_min_extra_km,
                'extra_price' => $road_info->extra_price
            ];
        }


        if (!$data) {
            $json->success = false;
            $json->message = "Không có thông tin";
            return Response::json($json);
        }

        $json->success = true;
        $json->data = $data;
        return Response::json($json);
    }

    public function approve(Request $request, $id) {
        $now = Carbon::now()->format('Y-m-d');
        $object = ThisModel::query()->with(['activities', 'activities.warehouse_export',
            'vehicle' => function($q1) {
                $q1->with([
                    'drivers' => function($q) {
                        $q->select(['drives.id', 'drives.name', 'drives.phone']);
                    },
                    'company_drivers' => function($q) {
                        $q->select(['employee_infos.id', 'employee_infos.fullname as name', 'employee_infos.telephone as phone']);
                    },
                ]);
            },
            'vehicle_owner', 'vehicle_company', 'activities.warehouse_import'
        ])->findOrFail($id);
        $employees = Employee::getEmployeeByCompany(auth()->user()->info->company_id);
        $priceList = PriceListValidDelivery::query()
            ->where('company_id', auth()->user()->info->company_id)
            ->where('date_valid_from', '<=', $now)
            ->where('date_valid_to', '>=', $now)->first();

        if(! $priceList) {
            $priceList = PriceListValidDelivery::query()->where('company_id', auth()->user()->info->company_id)->latest()->first();
        }

        $approve = 0;
        if (!$request->type) {
            $approve = 1;
        }
        // công thức vận chuyển
        $tp_delivery = TanPhatDelivery::query()
            ->with(['vehicles.payloads', 'vehicles.payloads.roads'])
            ->where('company_id', auth()->user()->info->company_id)->first();
        return view($this->view.'.approve', compact('employees', 'object', 'priceList', 'tp_delivery', 'approve'));
    }


    public function submitApprove(Request $request, $id)
    {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);

        if ($request->is_sent) {
            $rule = [
                    'vehicle_id' => 'required|exists:vehicles,id',
                    'driver_id' => 'required_if:driver_type,==,1',
                    'company_driver_id' => 'required_if:driver_type,==,2',
                    'total_cost_transition' => 'required|numeric|min:0|max:9999999999',
                    'sent_note' => 'required',
            ];
        } else {
            if(!$request->road_default && !$request->road_not_default) {
                $json->success = false;
                $json->message = "Vui lòng chọn tuyến cố định hoặc không có sẵn!";
                return Response::json($json);
            }
        }

        if($request->action == 'finish') {
//            if (!$object->canFinish()) {
//                $json->success = false;
//                $json->message = "Không thể duyệt!";
//                return Response::json($json);
//            }
        } else if($request->action == 'start') {
//            if (!$object->canApprove()) {
//                $json->success = false;
//                $json->message = "Không thể duyệt!";
//                return Response::json($json);
//            }
        }


        // nếu tích tuyến cố định
        if($request->road_default) {
            $rule = [
                'vehicle_id' => 'required|exists:vehicles,id',
                'vehicle_category_id' => 'required',
                'vehicle_payload_id' => 'required',
                'total_cost_transition' => 'required|numeric|min:0|max:9999999999',
                'road_cost' => 'nullable|numeric|min:0|max:9999999999',
                'start_point' => 'required_if:road_id,null',
                'end_point' => 'required_if:road_id,null',
                'driver_type' => 'required|in:1,2',
                'driver_id' => 'required_if:driver_type,1',
                'company_driver_id' => 'required_if:driver_type,2',
                'depreciation' => 'nullable|numeric|min:0|max:9999999999',
                'driver_cost' => 'nullable|numeric|min:0|max:9999999999',
                'status' => 'required',
                'diff_note' => 'required',
                'total_km_actual' => 'required|numeric|min:1|max:999999',
                'diff_cost' => 'required|numeric',
                'road_id' => 'required|exists:roads,id',
                'delivery_tax_included' => 'required',
                'activities' => 'required|array|min:1|max:99',
                'activities.*.employee_id' => 'required',
                'activities.*.total_cost_transition' => 'required|numeric|min:1|max:999999999',
            ];
        } elseif($request->road_not_default) {
            $rule = [
                'vehicle_id' => 'required',
                'vehicle_category_id' => 'required',
                'vehicle_payload_id' => 'required',
                'road_cost' => 'nullable|numeric|min:0|max:9999999999',
                'start_point' => 'required',
                'end_point' => 'required',
                'driver_type' => 'required|in:1,2',
                'driver_id' => 'required_if:driver_type,1',
                'company_driver_id' => 'required_if:driver_type,2',
                'depreciation' => 'nullable|numeric|min:0|max:9999999999',
                'driver_cost' => 'nullable|numeric|min:0|max:9999999999',
                'status' => 'required',
                'diff_note' => 'required',
                'km' => 'required|not_in:0',
                'diff_cost' => 'required|numeric',
                'delivery_tax_included' => 'required',
                'activities' => 'required|array|min:1|max:99',
                'activities.*.employee_id' => 'required',
                'activities.*.total_cost_transition' => 'required|numeric|min:1|max:999999999',
            ];
        }
        if($request->action == 'start' && $request->company_driver_id && !$request->is_sent) {
            $rule = array_merge($rule, [
                'km_start' => 'required|numeric|min:1|max:9999999999',
            ]);
        }

        if($request->action == 'finish' && $request->company_driver_id && !$request->is_sent) {
            $rule = array_merge($rule, [
                'km_finish' => 'required|numeric|min:1|max:9999999999',
            ]);
        }

        if($request->toll_cost && $request->road_default && !$object->attachments) {
            $rule = array_merge($rule, [
                'attachments' => 'required',
            ]);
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
            if(OtherDeliveryTrip::query()
                ->where('vehicle_id', $object->vehicle_id)
                ->where('status', OtherDeliveryTrip::DANG_CHAY)->exists()) {
                $json->success = false;
                $json->message = "Xe có chuyến đang chạy!";
                return Response::json($json);
            }
        }


        DB::beginTransaction();
        try {
            $vehicle = Vehicle::find($object->vehicle_id);

            $object->status = $request->status;
            $object->start_point = $request->start_point;
            $object->end_point = $request->end_point;
            $object->km = $request->km;
            $object->total_cost_transition = $request->total_cost_transition;
            $object->delivery_recipe = $request->delivery_recipe;
            $object->delivery_tax_included = $request->delivery_tax_included;

            if($request->road_default) {
                $object->road_id = $request->road_id;
            }

            $object->payer_employee_id = $request->payer_employee_id;

            if ($object->delivery_tax_included) $object->delivery_tax = $object->total_cost_transition * 8 / 100;
            else $object->delivery_tax = 0;

            if ($object->vehicle_company_id && $vehicle->is_tanphat) {
                if (!TanPhatOtherDelivery::where('company_id', $object->vehicle_company_id)->first()) {
                    DB::rollback();
                    $json->success = false;
                    $json->message = "Chưa có công thức!";
                    return Response::json($json);
                }
                $object->road_cost = $request->road_cost ? $request->road_cost : 0;
                $object->driver_cost = $request->driver_cost ? $request->driver_cost : 0;
                $object->depreciation = $request->depreciation ? $request->depreciation : 0;
            }

            $object->note = $request->note;

            if ($request->driver_type == Vehicle::TAI_XE_NGOAI) {
                $object->driver_id = $request->driver_id;
                $object->company_driver_id = null;
            } else {
                $object->company_driver_id = $request->company_driver_id;
                $object->driver_id = null;
            }
            $object->driver_phone = $request->driver_phone;
            $object->driver_name = $request->driver_name;
            $object->cost_need_allocation = $object->total_cost_transition - $object->company_pay;
            $object->diff_cost = $request->diff_cost;
            $object->diff_note = $request->diff_note;
            $object->is_two_way = $request->is_two_way;
            $object->road_default = $request->road_default;
            $object->road_not_default = $request->road_not_default;
            $object->km_additional = $request->km_additional;
            $object->price_additional = $request->price_additional;
            $object->km_start = $request->km_start;
            $object->km_finish = $request->km_finish;
            $object->toll_cost = $request->toll_cost;
            $object->business_trip_cost = $request->business_trip_cost;
            $object->vehicle_payload_id = $request->vehicle_payload_id;
            $object->vehicle_category_id = $request->vehicle_category_id;
            $object->total_km_actual = $request->total_km_actual;
            $object->total_km_rated = $request->total_km_rated;
            $object->total_km_real = $request->total_km_real;
            $object->km_approved = $request->km_approved;

            // gửi thông báo
            if ($object->status == 1) {
                $object->approved_time = Carbon::now();

                $url = route('other-delivery-trip-accounting.create').'?other_delivery_trip_id='. $object->id;
                NotificationHelper::sendNotifyWithPermission('Hạch toán vận chuyển', $url, 'Bạn có 1 phiếu chuyến xe khác chờ hạch toán');
            }

            //gửi thông báo chuyến chờ duyệt
            if ($object->status == 5) {
                $object->approved_time = Carbon::now();

                $url = route('otherDeliveryTrip.approve', $object->id);
                NotificationHelper::sendNotifyWithPermission('Duyệt chuyến xe khác', $url, 'Bạn có chuyến xe khác chờ duyệt');
            }

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'other_delivery_trips');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->save();

            $object->activities()->delete();

            foreach ($request->activities as $activity) {
                $activityHasOtherDeliveryTrip = new ActivityHasOtherDeliveryTrip();
                if(@$activity['warehouse_import_id']) {
                    $activityHasOtherDeliveryTrip->warehouse_import_id = $activity['warehouse_import_id'];
                } elseif (@$activity['warehouse_export_id']) {
                    $activityHasOtherDeliveryTrip->warehouse_export_id = $activity['warehouse_export_id'];
                }

                $activityHasOtherDeliveryTrip->other_delivery_trip_id = $object->id;
                $activityHasOtherDeliveryTrip->vehicle_id = $object->vehicle_id;
                $activityHasOtherDeliveryTrip->employee_id = $activity['employee_id'];
                $activityHasOtherDeliveryTrip->vehicle_owner_id = $object->vehicle->owner;
                $activityHasOtherDeliveryTrip->vehicle_company_id = $object->vehicle->company_id;
                $activityHasOtherDeliveryTrip->total_cost_transition = $activity['total_cost_transition'];
                $activityHasOtherDeliveryTrip->object_pay = $request->object_pay;
                $activityHasOtherDeliveryTrip->is_company_sp = $activity['is_company_sp'];
                $activityHasOtherDeliveryTrip->is_bulky = $activity['is_bulky'];
                $activityHasOtherDeliveryTrip->delivery_tax = $request->delivery_tax;

                $activityHasOtherDeliveryTrip->save();
            }


            $json->success = true;
            if($request->status == 4) {
                $object->date_start_run = Carbon::now();

                $json->message = 'Duyệt xe xuất phát thành công';
            } elseif ($request->status == 5) {
                $object->date_finish_run = Carbon::now();
                $object->total_km_suggest = $request->total_km_suggest;

                $json->message = 'Kết thúc chuyến xe thành công';
            } else {
                $json->message = 'Thao tác thành công';
            }

            $object->save();

            DB::commit();

            return Response::json($json);
        }
        catch (Exception $e) {
            DB::rollBack();
            $json->success = false;
            $json->message = "Có lỗi xảy ra!";
            return Response::json($json);
        }
    }


    private function getRoads($vehicle) {
        if ($vehicle->is_tanphat) {
            $delivery = TanPhatDelivery::where('company_id', $vehicle->company_id)->first();
            if (!$delivery) return [];
            $road_ids = TanPhatDeliveryVehiclePayloadRoad::where('tan_phat_delivery_id', $delivery->id)
                ->where('vehicle_category_id', $vehicle->vehicle_category_id)
                ->where('vehicle_payload_id', $vehicle->vehicle_payload_id)
                ->pluck('road_id')->toArray();
        } else {
            $delivery_contract = DeliveryContract::active()->where('supplier_id', $vehicle->owner)->pluck('id')->toArray();
            if (!$delivery_contract) return [];
            $road_ids = FinalDeliveryContractVehiclePayloadRoad::whereIn('delivery_contract_id', $delivery_contract)
                ->where('vehicle_category_id', $vehicle->vehicle_category_id)
                ->where('vehicle_payload_id', $vehicle->vehicle_payload_id)
                ->pluck('road_id')->toArray();
        }

        return Road::query()->whereIn('id', $road_ids)->get();
    }

    public function getData(Request $request, $id) {
        try {
            $object = ThisModel::findOrFail($id);
            $data = ThisModel::getDataForApprove($id);

            // bảng giá đang có hiệu lực
            $now = Carbon::now()->format('Y-m-d');

            // xe tân phát và tuyến cố định
            $type = 1;
            if ($object->is_sent) {
                // gửi hàng
                $type = 3;
                $priceList = [];
                $priceListDeliveryVehicle = [];
                $priceListDeliveryVehiclePayload = [];
            } else {
                // xe ngoài và tuyến cố định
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
                'priceList' => $priceList,
                'type' => $type,
                'priceListDeliveryVehicle' => $priceListDeliveryVehicle,
                'priceListDeliveryVehiclePayload' => $priceListDeliveryVehiclePayload,
            ];

            return $this->responseSuccess($result);
        }catch (\Exception $exception) {
            dd($exception);
        }

    }

    public function print(Request $request, $id) {
        $data = ThisModel::getDataForShow($id);
        $object = ThisModel::query()->with(['activities',
            'activities.warehouse_export' => function($q1) {
                $q1->with([
                    'road', 'warehouse_export_request.product_export_request.employee_create.info'
                ]);
            },
            'activities.warehouse_import' => function($q1) {
                $q1->with([
                    'road', 'warehouse_import_request.product_import_request.employee_create.info'
                ]);
            },
            'activities.employee.info',
            'vehicle_owner' => function($q) {
                $q->select(['id', 'fullname']);
            },
            'vehicle_company' => function($q1) {
                $q1->select(['id', 'name']);
            },
            'vehiclePayload',
            'vehicleCategory',

        ])->findOrFail($id)->toArray();

        $template = ReportTemplate::where('id', ReportTemplate::CHI_TIET_CHUYEN_XE_KHAC)->firstOrFail();

        $printService = new OtherDeliveryTripService();
        $result = $printService->getDataPrint($request, $object);
        $template = fillReport($template->template,$result);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function export(Request $request, $id) {
        $object = ThisModel::query()->with(['activities', 'activities.warehouse_export' => function($q1) {
            $q1->with([
                'road', 'warehouse_export_request.product_export_request.employee_create.info'
            ]);
        },
            'activities.warehouse_import' => function($q1) {
                $q1->with([
                    'road', 'warehouse_import_request.product_import_request.employee_create.info'
                ]);
            },
            'vehicle_owner' => function($q) {
                $q->select(['id', 'fullname']);
            },
            'vehicle_company' => function($q1) {
                $q1->select(['id', 'name']);
            },
            'vehiclePayload',
            'vehicleCategory',

        ])->findOrFail($id)->toArray();

        $printService = new OtherDeliveryTripService();
        $result = $printService->getDataPrint($request, $object);

        return (new OtherDeliveryTripExcel())
            ->forData($result)
            ->download('chi_tiet_chuyen_xe.xlsx');
    }

    public function printList(Request $request) {
        $objects = ThisModel::searchByFilter($request)->get();

        $template = ReportTemplate::where('id', ReportTemplate::CHI_TIET_CHUYEN_XE_CHO_HANG)->firstOrFail();

        $printService = new OtherDeliveryTripService();
        $result = $printService->getDataPrintList($request, $objects);
        $template = fillReport($template->template,$result);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function exportList(Request $request) {
        $objects = ThisModel::searchByFilter($request)->get();
        $printService = new OtherDeliveryTripService();
        $result = $printService->getDataPrintList($request, $objects);

        return (new ListOtherDeliveryExcel())
            ->forData($result)
            ->download('danh_sach_chuyen_xe_khac.xlsx');
    }

    public function updateVatDeliveryTrip() {
        // cập nhật chuyến xe vat về 8%
        $objects = OtherDeliveryTrip::query()->where('created_at', '>=', '2023-08-01 00:00:00')
            ->where('created_at', '<=', '2023-08-05 00:00:00')->get();

        foreach ($objects as $object) {
            if ($object->delivery_tax_included) {
                $object->delivery_tax = $object->total_cost_transition * 8 / 100;
                $object->save();
        } }

        return $this->responseSuccess($objects);
    }

    public function denyApprove(Request $request, $id) {
        $object = OtherDeliveryTrip::query()->find($id);

        $object->status = OtherDeliveryTrip::KHONG_DUYET;
        $object->save();

        $message = array(
            "message" => "Thao tác thành công!",
            "alert-type" => "success"
        );

        // gui thong bao
        $content = "Bạn có một chuyến xe khác không được duyệt bởi " . auth()->user()->fullname;
        $url = route("otherDeliveryTrip.show", $object->id, false);
        NotificationHelper::sendNotify($object->created_by, $url, $content);

        return redirect()->back()->with($message);
    }

}
