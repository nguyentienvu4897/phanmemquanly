<?php

namespace App\Http\Controllers\Warehouse;

use App\Contract;
use App\Employee;
use App\ExcelExports\DeliveryTripAccountingExcel;
use App\ExcelExports\ListDeliveryTripAccountingExcel;
use App\Helpers\CmcS3Helper;
use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\CostDebt;
use App\Model\Accounting\Work;
use App\Model\Common\Company;
use App\Model\Common\Department;
use App\Model\Common\EmployeeInfo;
use App\Model\Common\PriceListValidDelivery;
use App\Model\Common\ReportTemplate;
use App\Model\Common\TanPhatDelivery;
use App\Model\Customers\WrServiceContract;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\Supplier;
use App\Model\Warehouse\ActivityHasDeliveryTrip;
use App\Model\Warehouse\ActivityHasDeliveryTripAccounting;
use App\Model\Warehouse\DeliveryTrip;
use App\Model\Warehouse\DeliveryTripAccounting;
use App\Model\Warehouse\ExportModel;
use App\Model\Warehouse\ImportModel;
use App\Model\Warehouse\OtherDeliveryTripAccounting;
use App\Services\DeliveryTripAccounting\DeliveryTripAccountingService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use Illuminate\Validation\Rule;
use Mockery\Exception;
use Yajra\DataTables\DataTables;
use Validator;
use DB;
use \stdClass;
use Response;
use \Carbon\Carbon;

class DeliveryTripAccountingController extends Controller
{
    use ResponseTrait;

    public function index(Request $request) {
        $type = $request->get('type') ?? 'index';
        return view('warehouse.delivery_trip_accounting.index', compact('type'));
    }

    public function searchData(Request $request) {
        $data = DeliveryTripAccounting::searchByFilter($request);

        return Datatables::of($data)
            ->editColumn('created_at', function ($object) {
                if ($object->created_at) {
                    return $object->created_at->format("d/m/Y - H:i");
                } else {
                    return '';
                }
            })
            ->editColumn('code', function ($object) {
                return '<a href="'.route('delivery-trip-accounting.show', $object->id).'" title="Xem">' . $object->code . '</a>';
            })
            ->editColumn('delivery_trip_id', function ($object) {
                return '<a href="'.route('deliveryTrip.show', $object->delivery_trip_id).'" title="Xem" target="_blank">' . $object->delivery_trip->name . '</a>';
            })
            ->editColumn('supplier_id', function ($object) {
                if($object->vehicle_owner) return $object->vehicle_owner->fullname;
                if($object->vehicle_company) return $object->vehicle_company->name;
            })
            ->editColumn('total_cost_transition', function ($object) {
                return formatCurrency($object->total_cost_transition);
            })
            ->editColumn('delivery_recipe', function ($object) {
                return formatCurrency($object->delivery_recipe);
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('status', function ($object) {
                if($object->status == 1) return '<span class="bg-danger status-span">Đang tạo</span>';
                if($object->status == 2) return '<span class="bg-success status-span">Đã hạch toán</span>';
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) {
                    $result = $result.' <a href="'.route('delivery-trip-accounting.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                }

                if ($object->canDelete()) {
                    $result = $result.' <a href="'.route('delivery-trip-accounting.delete', $object->id).'" class="dropdown-item delete" title="Xóa"><i class="fa fa-angle-right"></i> Xóa</a>';
                }

                $result = $result.' <a href="'.route('delivery-trip-accounting.print', $object->id).'" title="In" class="dropdown-item"><i class ="fa fa-angle-right"></i> In</a>';
                $result = $result.' <a href="'.route('delivery-trip-accounting.export', $object->id).'" title="Xuất excel" class="dropdown-item"><i class ="fa fa-angle-right"></i> Xuất excel</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action', 'delivery_trip_id'])
            ->addIndexColumn()
            ->make(true);
    }

    public function show($id) {
        $logged_user = auth()->user();

        if(! $logged_user->can('Hạch toán chuyến xe chở hàng')) return view('not_found');

        $deliveryTripAccounting = DeliveryTripAccounting::getDataForShow($id);

        $now = Carbon::now()->format('Y-m-d');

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

        return view('warehouse.delivery_trip_accounting.show', compact('priceList', 'tp_delivery', 'deliveryTripAccounting'));
    }







    public function hachtoan($id) {
        $logged_user = auth()->user();

        if(! $logged_user->can('Hạch toán chuyến xe chở hàng')) return view('not_found');

        $deliveryTripAccounting = DeliveryTripAccounting::getDataForShow($id);

        $now = Carbon::now()->format('Y-m-d');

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

        return view('warehouse.delivery_trip_accounting.hachtoan', compact('priceList', 'tp_delivery', 'deliveryTripAccounting'));
    }
    public function submitHachtoan(Request $request, $id) {


        $json = new stdClass();
        \Illuminate\Support\Facades\DB::beginTransaction();
        try {
            $deliveryTripAccounting = DeliveryTripAccounting::query()->find($id);

            $deliveryTrip = DeliveryTrip::query()->find($deliveryTripAccounting->delivery_trip_id);
            $works = Work::getByCode();

            // lưu thông tin tài khoản hạch toán

            $accounts = [];

            // hạch toán công lái xe
            if($deliveryTrip->company_driver_id) {
                $supplier = null;
                $company = null;

                // xét xe tân phát sở hữu hay xe ngoài
                if($deliveryTrip->vehicle->is_tanphat) {
                    $company = $deliveryTrip->vehicle_company_id;
                } else {
                    $supplier = $deliveryTrip->vehicle_owner_id;
                }

                $companyDriver = EmployeeInfo::query()->find($deliveryTrip->company_driver_id);
                $employeeDriver = Employee::query()->where('employee_info_id', $companyDriver->id)->first();
                $total_cost_transition_lai_xe = $request->congLaiXe['cong_lai_xe'] + $request->congLaiXe['xang'] + $request->congLaiXe['mai_lo']
                    + $request->congLaiXe['ve_cau_duong'] + $deliveryTrip->business_trip_cost;

                AccountDetail::createDataSaveDept($accounts, 33481, $request->congLaiXe['cong_lai_xe'], AccountDetail::TYPE_HAS,[3311], [
                    Employee::class => $employeeDriver->id,
                    Department::class => $companyDriver->department_id,
                    'group' => 2,
                    Work::class => @$works['CLX'] ?? 0,
                ]);

                AccountDetail::createDataSaveDept($accounts, 1411, $request->congLaiXe['xang'], AccountDetail::TYPE_HAS,[3311], [
                    Employee::class => $employeeDriver->id,
                    Department::class => $companyDriver->department_id,
                    'group' => 2,
                    Work::class => @$works['XXE'] ?? 0,
                ]);

                AccountDetail::createDataSaveDept($accounts, 1411, $request->congLaiXe['mai_lo'], AccountDetail::TYPE_HAS,[3311], [
                    Employee::class => $employeeDriver->id,
                    Department::class => $companyDriver->department_id,
                    'group' => 2,
                    Work::class => @$works['CPK'] ?? 0,
                ]);

                AccountDetail::createDataSaveDept($accounts, 1411, $request->congLaiXe['ve_cau_duong'], AccountDetail::TYPE_HAS,[3311], [
                    Employee::class => $employeeDriver->id,
                    Department::class => $companyDriver->department_id,
                    'group' => 2,
                    Work::class => @$works['VCD'] ?? 0,
                ]);

                AccountDetail::createDataSaveDept($accounts, 1411, $deliveryTrip->business_trip_cost, AccountDetail::TYPE_HAS,[3311], [
                    Employee::class => $employeeDriver->id,
                    Department::class => $companyDriver->department_id,
                    'group' => 2,
                    Work::class => @$works['CTP'] ?? 0,
                ]);



                if($supplier) {
                    AccountDetail::createDataSaveDept($accounts, 3311,
                        $total_cost_transition_lai_xe,
                        AccountDetail::TYPE_DEPT, [33481], ['group' => 2, Supplier::class => $supplier]);
                } else {
                    AccountDetail::createDataSaveDept($accounts, 3311,
                        $total_cost_transition_lai_xe,
                        AccountDetail::TYPE_DEPT, [33481], ['group' =>2 , Company::class => $company]);
                }

            }

            AccountDetail::saveAccountDetail($accounts, $deliveryTripAccounting->id, DeliveryTripAccounting::class);


            \Illuminate\Support\Facades\DB::commit();
            return $this->responseSuccess('Thao tác thành công!');
        }catch (\Exception $exception) {
            \Illuminate\Support\Facades\DB::rollBack();
            dd($exception);
        }
    }








    public function create(Request $request) {
        $logged_user = auth()->user();

        if(! $logged_user->can('Hạch toán chuyến xe chở hàng')) return view('not_found');

        $now = Carbon::now()->format('Y-m-d');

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

        return view('warehouse.delivery_trip_accounting.create', compact('priceList', 'tp_delivery'));
    }

    public function edit(Request $request, $id) {
        $deliveryTripAccounting = DeliveryTripAccounting::query()
            ->with([
                'accounting.account',
                'accounting.refs',
                'accounting.customer',
                'accounting.employee.info',
                'accounting.product',
                'accounting.obj_department',
                'accounting.obj_part',
                'accounting.work',
                'accounting.cost_debt',
                'accounting.supplier',
                'warehouse_exports' => function($q1) {
                    $q1->with([
                        'road', 'warehouse_export_request.product_export_request.employee_create.info'
                    ]);
                },
                'warehouse_imports' => function($q1) {
                    $q1->with([
                        'road', 'warehouse_import_request.product_import_request.employee_create.info'
                    ]);
                },
            ])->find($id);

//        if(! $deliveryTripAccounting->canEdit()) return view('not_found');

        $deliveryTripAccounting->warehouse_exports = $deliveryTripAccounting->warehouse_exports->map(function ($w_ep) use ($deliveryTripAccounting){
            $activityHasDeliveryTrip = ActivityHasDeliveryTripAccounting::query()->where([
                'delivery_trip_accounting_id' => $deliveryTripAccounting->id,
                'warehouse_export_id' => $w_ep->id,
            ])->first();

            if($activityHasDeliveryTrip) {
                $w_ep->is_bulky = $activityHasDeliveryTrip->is_bulky;
                $w_ep->is_company_sp = $activityHasDeliveryTrip->is_company_sp;
                $w_ep->total_cost_transition = $activityHasDeliveryTrip->total_cost_transition;
                $w_ep->cost_debt_id = $activityHasDeliveryTrip->cost_debt_id;
                $w_ep->work_id = $activityHasDeliveryTrip->work_id;
            }

            return $w_ep;
        });


        $deliveryTripAccounting->warehouse_imports = $deliveryTripAccounting->warehouse_imports->map(function ($w_ip) use ($deliveryTripAccounting){
            $activityHasDeliveryTrip = ActivityHasDeliveryTripAccounting::query()->where([
                'delivery_trip_accounting_id' => $deliveryTripAccounting->id,
                'warehouse_import_id' => $w_ip->id,
            ])->first();

            if($activityHasDeliveryTrip) {
                $w_ip->is_bulky = $activityHasDeliveryTrip->is_bulky;
                $w_ip->is_company_sp = $activityHasDeliveryTrip->is_company_sp;
                $w_ip->total_cost_transition = $activityHasDeliveryTrip->total_cost_transition;
            }

            return $w_ip;
        });


        $now = Carbon::now()->format('Y-m-d');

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

        return view('warehouse.delivery_trip_accounting.edit', compact('priceList', 'tp_delivery', 'deliveryTripAccounting'));
    }

    public function store(Request $request) {
        $json = new stdClass();

        $rule = [
            'activities' => 'required|array|min:1|max:99',
            'activities.*.cost_debt_id' => "required_if:activities.*.is_company_sp,==,1",
            'activities.*.work_id' => "required_if:activities.*.is_company_sp,==,0",
        ];

        // chuyến xe công ty
        if($request->type_delivery == 1) {
            $rule['km_approved'] = 'required|numeric|min:0|max:999999999|not_in:0';
        } else {
            $rule['km_approved'] = 'required|numeric|min:0|max:999999999';
        }

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Lưu thất bại!";
            return Response::json($json);
        }

        if(! PriceListValidDelivery::getRoadsValid()->count()) {
            $json->success = false;
            $json->message = "Chưa có bảng giá hiệu lực !";
            return Response::json($json);
        }

        if(DeliveryTripAccounting::query()->where('delivery_trip_id', $request->delivery_trip_id)->first()) {
            $json->success = false;
            $json->message = "Chuyến xe đã có phiếu hạch toán";
            return Response::json($json);
        }
        \Illuminate\Support\Facades\DB::beginTransaction();
        try {
            $deliveryTrip = DeliveryTrip::query()->find($request->delivery_trip_id);

            $deliveryTripAccounting = new DeliveryTripAccounting();
            $deliveryTripAccounting->delivery_trip_id = $request->delivery_trip_id;
            $deliveryTripAccounting->delivery_tax_included = $request->delivery_tax_included;

            if($deliveryTrip->vehicle_owner) {
                $deliveryTripAccounting->supplier_id = $deliveryTrip->vehicle_owner->id;
            } else if($deliveryTrip->vehicle_company) {
                $deliveryTripAccounting->vehicle_company_id = $deliveryTrip->vehicle_company->id;
            }

            $deliveryTripAccounting->total_cost_transition = $deliveryTrip->total_cost_transition;
            $deliveryTripAccounting->delivery_recipe = $request->delivery_recipe;

            $deliveryTripAccounting->status = $request->status;
            $deliveryTripAccounting->note = $request->note;

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'delivery_trip_accounting');
                $deliveryTripAccounting->attachments = join(', ', $results);
            }

            $deliveryTripAccounting->save();
            $deliveryTripAccounting->generateCode();

            foreach($request->activities as $e) {
                $trip = new ActivityHasDeliveryTripAccounting();
                if($e['warehouse_export_id']) {
                    $trip->warehouse_export_id = $e['warehouse_export_id'];

                    $activity_has_delivery_trips = ActivityHasDeliveryTrip::query()->where([
                        'warehouse_export_id' => $e['warehouse_export_id'],
                        'delivery_trip_id' => $request->delivery_trip_id,
                    ])->first();

                } elseif ($e['warehouse_import_id']) {
                    $trip->warehouse_import_id = $e['warehouse_import_id'];

                    $activity_has_delivery_trips = ActivityHasDeliveryTrip::query()->where([
                        'warehouse_import_id' => $e['warehouse_import_id'],
                        'delivery_trip_id' => $request->delivery_trip_id,
                    ])->first();
                }


                $trip->delivery_trip_accounting_id = $deliveryTripAccounting->id;
                $trip->vehicle_id = $deliveryTrip->vehicle_id;
                $trip->vehicle_owner_id = $deliveryTrip->vehicle_owner_id;
                $trip->vehicle_company_id = $deliveryTrip->vehicle_company_id;
                $trip->total_cost_transition = $e['total_cost_transition'];
                $trip->cost_debt_id = $e['cost_debt_id'] ?? null;
                $trip->work_id = $e['work_id'] ?? null;
                $trip->driver_cost = $deliveryTrip->driver_cost;
                $trip->delivery_tax_included = $deliveryTripAccounting->delivery_tax_included;
                $trip->delivery_tax = $activity_has_delivery_trips->delivery_tax;
                $trip->driver_id = $deliveryTrip->driver_id;
                $trip->company_driver_id = $deliveryTrip->company_driver_id;
                $trip->driver_phone = $deliveryTrip->driver_phone;
                $trip->driver_name = $deliveryTrip->driver_name;
                $trip->is_company_sp = $e['is_company_sp'];
                $trip->is_bulky = $e['is_bulky'];
                $trip->save();
            }

            // lấy phiếu xuất nhập của deliverytrip, map với mảng $request->activities gửi lên
            // lấy total_cost_transition, is_company_sp, is_bulky mới của request gửi lên

            $activities = $deliveryTrip->activities->map(function ($a) use ($request) {
                foreach ($request->activities as $activity) {
                    if(isset($activity['warehouse_export_id']) && $a->warehouse_export_id) {
                        if(($activity['warehouse_export_id'] == $a->warehouse_export_id)) {
                            $a['total_cost_transition'] = $activity['total_cost_transition'];
                            $a['is_company_sp'] = $activity['is_company_sp'];
                            $a['is_bulky'] = $activity['is_bulky'];
                            $a['work_id'] = $activity['work_id'] ?? null;
                            $a['cost_debt_id'] = $activity['cost_debt_id'] ?? null;
                        }
                    }

                    if(isset($activity['warehouse_import_id']) && $a->warehouse_import_id) {
                        if(($activity['warehouse_import_id'] == $a->warehouse_import_id)) {
                            $a['total_cost_transition'] = $activity['total_cost_transition'];
                            $a['is_company_sp'] = $activity['is_company_sp'];
                            $a['is_bulky'] = $activity['is_bulky'];
                            $a['work_id'] = $activity['work_id'] ?? null;
                            $a['cost_debt_id'] = $activity['cost_debt_id'] ?? null;
                        }
                    }
                }

                return $a;
            });

        $deliveryTrip->km_approved = $request->km_approved;
        $deliveryTrip->save();
        if($request->status == 2) {
            $deliveryTrip->status = 3;
            $deliveryTrip->save();

            // lưu thông tin tài khoản hạch toán
            $deliveryTripService = new DeliveryTripAccountingService();
            $deliveryTripService->accountingDelivery($activities, $deliveryTrip, $request, $deliveryTripAccounting);

        }
        else {
            $deliveryTrip->status = 5;
            $deliveryTrip->save();
        }

        \Illuminate\Support\Facades\DB::commit();
          return $this->responseSuccess('Thao tác thành công!');

        }catch (\Exception $exception) {
            \Illuminate\Support\Facades\DB::rollBack();
            dd($exception);
        }

    }

    public function update(Request $request, $id) {
        $json = new stdClass();

        $rule = [
            'activities' => 'required|array|min:1|max:99',
            'activities.*.cost_debt_id' => "required_if:activities.*.is_company_sp,==,1",
            'activities.*.work_id' => "required_if:activities.*.is_company_sp,==,0",
        ];

        // chuyến xe công ty
        if($request->type_delivery == 1) {
            $rule['km_approved'] = 'required|numeric|min:0|max:999999999|not_in:0';
        } else {
            $rule['km_approved'] = 'required|numeric|min:0|max:999999999';
        }

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Lưu thất bại!";
            return Response::json($json);
        }

        if(! PriceListValidDelivery::getRoadsValid()->count()) {
            $json->success = false;
            $json->message = "Chưa có bảng giá hiệu lực !";
            return Response::json($json);
        }

        \Illuminate\Support\Facades\DB::beginTransaction();
        try {
            $deliveryTripAccounting = DeliveryTripAccounting::query()->find($id);

            $deliveryTripAccounting->status = $request->status;
            $deliveryTripAccounting->note = $request->note;
            $deliveryTripAccounting->delivery_tax_included = $request->delivery_tax_included;

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'delivery_trip_accounting');
                $results[] = $deliveryTripAccounting->attachments;
                $deliveryTripAccounting->attachments = join(', ', $results);
            }

            $deliveryTripAccounting->save();

            $deliveryTrip = DeliveryTrip::query()->find($deliveryTripAccounting->delivery_trip_id);

            $deliveryTripAccounting->activities()->delete();

            AccountDetail::query()->where([
                'invoiceable_type' => DeliveryTripAccounting::class,
                'invoiceable_id' => $deliveryTripAccounting->id,
            ])->delete();

            foreach($request->activities as $e) {
                $trip = new ActivityHasDeliveryTripAccounting();
                if($e['warehouse_export_id']) {
                    $trip->warehouse_export_id = $e['warehouse_export_id'];

                    $activity_has_delivery_trips = ActivityHasDeliveryTrip::query()->where([
                        'warehouse_export_id' => $e['warehouse_export_id'],
                        'delivery_trip_id' => $request->delivery_trip_id,
                    ])->first();

                } elseif ($e['warehouse_import_id']) {
                    $trip->warehouse_import_id = $e['warehouse_import_id'];

                    $activity_has_delivery_trips = ActivityHasDeliveryTrip::query()->where([
                        'warehouse_import_id' => $e['warehouse_import_id'],
                        'delivery_trip_id' => $request->delivery_trip_id,
                    ])->first();
                }

                $trip->delivery_trip_accounting_id = $deliveryTripAccounting->id;
                $trip->vehicle_id = $deliveryTrip->vehicle_id;
                $trip->vehicle_owner_id = $deliveryTrip->vehicle_owner_id;
                $trip->vehicle_company_id = $deliveryTrip->vehicle_company_id;
                $trip->total_cost_transition = $e['total_cost_transition'];
                $trip->cost_debt_id = $e['cost_debt_id'] ?? null;
                $trip->work_id = $e['work_id'] ?? null;
                $trip->driver_cost = $deliveryTrip->driver_cost;
                $trip->delivery_tax_included = $deliveryTripAccounting->delivery_tax_included;
                $trip->delivery_tax = $activity_has_delivery_trips->delivery_tax;
                $trip->driver_id = $deliveryTrip->driver_id;
                $trip->company_driver_id = $deliveryTrip->company_driver_id;
                $trip->driver_phone = $deliveryTrip->driver_phone;
                $trip->driver_name = $deliveryTrip->driver_name;
                $trip->is_company_sp = $e['is_company_sp'];
                $trip->is_bulky = $e['is_bulky'];
                $trip->save();
            }

            // lấy phiếu xuất nhập của deliverytrip, map với mảng $request->activities gửi lên
            // lấy total_cost_transition, is_company_sp, is_bulky mới của request gửi lên

            $activities = $deliveryTrip->activities->map(function ($a) use ($request) {
                foreach ($request->activities as $activity) {
                    if(isset($activity['warehouse_export_id']) && $a->warehouse_export_id) {
                        if(($activity['warehouse_export_id'] == $a->warehouse_export_id)) {
                            $a['total_cost_transition'] = $activity['total_cost_transition'];
                            $a['is_company_sp'] = $activity['is_company_sp'];
                            $a['is_bulky'] = $activity['is_bulky'];
                            $a['work_id'] = $activity['work_id'] ?? null;
                            $a['cost_debt_id'] = $activity['cost_debt_id'] ?? null;
                        }
                    }

                    if(isset($activity['warehouse_import_id']) && $a->warehouse_import_id) {
                        if(($activity['warehouse_import_id'] == $a->warehouse_import_id)) {
                            $a['total_cost_transition'] = $activity['total_cost_transition'];
                            $a['is_company_sp'] = $activity['is_company_sp'];
                            $a['is_bulky'] = $activity['is_bulky'];
                            $a['work_id'] = $activity['work_id'] ?? null;
                            $a['cost_debt_id'] = $activity['cost_debt_id'] ?? null;
                        }
                    }
                }

                return $a;
            });


            $deliveryTrip->km_approved = $request->km_approved;
            $deliveryTrip->save();
            if($request->status == 2) {
                $deliveryTrip->status = 3;
                $deliveryTrip->save();

                // lưu thông tin tài khoản hạch toán
                $deliveryTripService = new DeliveryTripAccountingService();
                $deliveryTripService->accountingDelivery($activities, $deliveryTrip, $request, $deliveryTripAccounting);
            }
            else {
                $deliveryTrip->status = 5;
                $deliveryTrip->save();
            }
            \Illuminate\Support\Facades\DB::commit();

            return $this->responseSuccess('Thao tác thành công!');
        }catch (\Exception $exception) {
            \Illuminate\Support\Facades\DB::rollBack();
            dd($exception);
        }
    }

    public function delete(Request $request, $id) {
        $deliveryTripAccounting = DeliveryTripAccounting::query()->find($id);

        if($deliveryTripAccounting->canDelete()) {
            $message = array(
                "message" => "Không được xóa!",
                "alert-type" => "warning"
            );

            return redirect()->route('delivery-trip-accounting.index')->with($message);
        }

        $deliveryTripAccounting->activities()->delete();
        AccountDetail::query()->where([
            'invoiceable_type' => DeliveryTripAccounting::class,
            'invoiceable_id' => $deliveryTripAccounting->id,
        ])->delete();

        $message = array(
            "message" => "Xóa thành công!",
            "alert-type" => "success"
        );

        return redirect()->route('delivery-trip-accounting.index')->with($message);
    }

    public function print(Request $request, $id) {
        $deliveryTripAccounting = DeliveryTripAccounting::getDataForShow($id);

        $template = ReportTemplate::where('id', ReportTemplate::CHI_TIET_HACH_TOAN_CHUYEN_XE_CHO_HANG)->firstOrFail();

        $printService = new DeliveryTripAccountingService();
        $result = $printService->getDataPrint($request, $deliveryTripAccounting);
        $template = fillReport($template->template,$result);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function export(Request $request, $id) {
        $deliveryTripAccounting = DeliveryTripAccounting::getDataForShow($id);

        $printService = new DeliveryTripAccountingService();
        $result = $printService->getDataPrint($request, $deliveryTripAccounting);

        return (new DeliveryTripAccountingExcel())
            ->forData($result)
            ->download('phieu_hach_toan_chuyen_xe.xlsx');
    }

    public function printList(Request $request) {
        $data = DeliveryTripAccounting::searchByFilter($request)->get();
        $template = ReportTemplate::where('id', ReportTemplate::CHI_TIET_CHUYEN_XE_CHO_HANG)->firstOrFail();

        $printService = new DeliveryTripAccountingService();
        $result = $printService->getDataPrintList($request, $data);
        $template = fillReport($template->template,$result);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function exportList(Request $request) {
        $data = DeliveryTripAccounting::searchByFilter($request)->get();
        $printService = new DeliveryTripAccountingService();
        $result = $printService->getDataPrintList($request, $data);

        return (new ListDeliveryTripAccountingExcel())
            ->forData($result)
            ->download('danh_sach_phieu_hach_toan_chuyen_xe.xlsx');
    }

    public function updateAccountDeliveryAccounting(){
        \Illuminate\Support\Facades\DB::beginTransaction();
        try {
            $deliveryTrips = DeliveryTrip::query()
                ->where('status', 3)
                ->whereNotNull('total_km_rated')
                ->where(function ($q) {
                    $q->whereNull('km_approved')
                        ->orWhere('km_approved', 0);
                })->get();


            foreach ($deliveryTrips as $deliveryTrip) {
                $deliveryTrip->km_approved = $deliveryTrip->total_km_rated;
                $deliveryTrip->save();
            }




            // trường hợp phiếu xuất loại khuyen mai hd hang
//            $a = DeliveryTripAccounting::from('delivery_trip_accounting as dta')
//                ->join('account_details as ad', function ($join) {
//                    $join->on('ad.invoiceable_id', '=', 'dta.id')
//                        ->where('invoiceable_type', DeliveryTripAccounting::class);
//                })
//                ->join('activity_has_delivery_trip_accounting as ac', 'ac.delivery_trip_accounting_id', '=', 'dta.id')
//                ->join('warehouse_exports as we', 'we.id', '=', 'ac.warehouse_export_id')
//                ->join('warehouse_export_requests as wer', 'wer.id', '=', 'we.warehouse_export_request_id')
//                ->join('product_export_requests as per', 'per.id', '=', 'wer.product_export_request_id')
//                ->where('per.type', ExportModel::XUAT_KM_HD_HANG)
//                ->where('ad.type', 1)
//                ->where('ad.group', 1)
//                ->whereNotIn('ad.identify_number', [1331])
//                ->select('ad.id as account_detail_id')
//                ->get();
//
//            $accountDetails = AccountDetail::query()->from('account_details as ad')
//                ->where('invoiceable_type', DeliveryTripAccounting::class)
//                ->whereIn('id', $a->pluck('account_detail_id')->unique()->toArray())
//                ->get();
//
//            $activity = ActivityHasDeliveryTripAccounting::query()
//                ->whereIn('delivery_trip_accounting_id', $accountDetails->pluck('invoiceable_id')->toArray())
//                ->get()
//                ->groupBy('delivery_trip_accounting_id');
//
//
//            foreach ($activity as $key => $arrayActivity) {
//                $accounts = [];
//                $total_cost_transition = 0;
//
//                foreach ($arrayActivity as $acti) {
//                    $warehouse_export = $acti->warehouse_export;
//                    $warehouse_export_request = $warehouse_export->warehouse_export_request;
//                    $product_export_request = $warehouse_export_request->product_export_request;
//
//                    if($product_export_request && ($product_export_request->type == ExportModel::XUAT_KM_HD_HANG)) {
//                        if ($product_export_request->contract_id) {
//                            $contractable_id = $product_export_request->contract_id;
//                            $contractable_type = Contract::class;
//                        } else if ($product_export_request->service_contract_id) {
//                            $contractable_id = $product_export_request->service_contract_id;
//                            $contractable_type = ServiceContract::class;
//                        } else if ($product_export_request->project_contract_id) {
//                            $contractable_id = $product_export_request->project_contract_id;
//                            $contractable_type = ProjectContract::class;
//                        } else if ($product_export_request->firm_contract_id) {
//                            $contractable_id = $product_export_request->firm_contract_id;
//                            $contractable_type = FirmContract::class;
//                        } else if ($product_export_request->wr_service_contract_id) {
//                            $contractable_id = $product_export_request->wr_service_contract_id;
//                            $contractable_type = WrServiceContract::class;
//                        } else {
//                            $contractable_id = null;
//                            $contractable_type = null;
//                        }
//
//                        if ($acti->is_company_sp == 0) {
//                            AccountDetail::createDataSaveDept($accounts, 35241, $acti->total_cost_transition, AccountDetail::TYPE_DEPT,[3311], [
//                                Employee::class => $product_export_request->created_by,
//                                'group' => 1,
//                                Department::class => $product_export_request->employee_create->info->department_id,
//                                Work::class => $acti->work_id ?? 0,
//                                CostDebt::class => $acti->cost_debt_id ?? 0,
//                                'contractable_id' => $contractable_id,
//                                'contractable_type' => $contractable_type,
//                            ]);
//                        } else {
//                            AccountDetail::createDataSaveDept($accounts, 6427, $acti->total_cost_transition, AccountDetail::TYPE_DEPT, [3311], [
//                                'group' => 1,
//                                Work::class => $acti->work_id ?? 0,
//                                CostDebt::class => $acti->cost_debt_id ?? 0,
//                                'contractable_id' => $contractable_id,
//                                'contractable_type' => $contractable_type,
//                            ]);
//                        }
//
//                        $total_cost_transition += $acti->total_cost_transition;
//
//                    }
//
//                }
//
//                $accountDetail = AccountDetail::query()->where('invoiceable_type', DeliveryTripAccounting::class)
//                    ->where('invoiceable_id', $key)->where('type', 2)->where('group', 1)
//                    ->where('identify_number', 3311)->first();
//
//                if($accountDetail) {
//                    $accountDetail->money_value += $total_cost_transition;
//                    $accountDetail->money_value_exchange += $total_cost_transition;
//                    $accountDetail->save();
//                }
//
//                AccountDetail::saveAccountDetail($accounts, $key, DeliveryTripAccounting::class);
//            }




            // trường hợp phiếu xuất loại là xuất mượn và xuất khác
//            $a1 = DeliveryTripAccounting::from('delivery_trip_accounting as dta')
//                ->join('account_details as ad', function ($join) {
//                    $join->on('ad.invoiceable_id', '=', 'dta.id')
//                        ->where('invoiceable_type', DeliveryTripAccounting::class);
//                })
//                ->join('activity_has_delivery_trip_accounting as ac', 'ac.delivery_trip_accounting_id', '=', 'dta.id')
//                ->join('warehouse_exports as we', 'we.id', '=', 'ac.warehouse_export_id')
//                ->join('warehouse_export_requests as wer', 'wer.id', '=', 'we.warehouse_export_request_id')
//                ->join('product_export_requests as per', 'per.id', '=', 'wer.product_export_request_id')
//                ->whereIn('per.type', [3, 99])
//                ->where('ad.type', 1)
//                ->where('ad.group', 1)
//                ->select('ad.id as account_detail_id', 'ad.invoiceable_id', 'ad.invoiceable_type', 'ad.employee_id as account_detail_employee_id', 'ad.identify_number', 'dta.id as delivery_trip_accounting_id', 'ac.is_company_sp', 'ac.id as activity_has_delivery_trip_accounting_id')
//                ->get();

//            foreach ($a1 as $item) {
//                if($item->account_detail_employee_id && $item->identify_number == '6427' && $item->is_company_sp == 1) {
//                    AccountDetail::query()->where('id', $item->account_detail_id)->update(['employee_id' => null, 'obj_department_id' => null]);
//                }
//            }

            // truong hop phieu nhap

//            $a = DeliveryTripAccounting::from('delivery_trip_accounting as dta')
//                ->join('account_details as ad', function ($join) {
//                    $join->on('ad.invoiceable_id', '=', 'dta.id')
//                        ->where('invoiceable_type', DeliveryTripAccounting::class);
//                })
//                ->join('activity_has_delivery_trip_accounting as ac', 'ac.delivery_trip_accounting_id', '=', 'dta.id')
//                ->join('warehouse_imports as wi', 'wi.id', '=', 'ac.warehouse_import_id')
//                ->where('ad.group', 1)
//                ->whereIn('ad.identify_number', [33481])
//                ->whereNotNull('ad.employee_id')
//                ->get();
//
//            $accountDetail = AccountDetail::query()->whereIn('invoiceable_id', $a->pluck('invoiceable_id')->toArray())
//                ->where('invoiceable_type', DeliveryTripAccounting::class)
//                ->where('group', 1)->whereIn('identify_number', [33481])->whereNotNull('employee_id')
//                ->get();
//
//
//            foreach ($accountDetail as $item) {
//                $item->employee_id = null;
//                $item->obj_department_id = null;
//                $item->account_id = 230;
//                $item->identify_number = 6427;
//
//                $item->save();
//            }




//            // trường hợp phiếu xuất loại điều chuyển
//            $a = DeliveryTripAccounting::from('delivery_trip_accounting as dta')
//                ->join('account_details as ad', function ($join) {
//                    $join->on('ad.invoiceable_id', '=', 'dta.id')
//                        ->where('invoiceable_type', DeliveryTripAccounting::class);
//                })
//                ->join('activity_has_delivery_trip_accounting as ac', 'ac.delivery_trip_accounting_id', '=', 'dta.id')
//                ->join('warehouse_exports as we', 'we.id', '=', 'ac.warehouse_export_id')
//                ->join('warehouse_export_requests as wer', 'wer.id', '=', 'we.warehouse_export_request_id')
//                ->join('product_export_requests as per', 'per.id', '=', 'wer.product_export_request_id')
//                ->where('per.type', 7)
//                ->where('ad.type', 1)
//                ->where('ad.group', 1)
//                ->whereNotIn('ad.identify_number', [1331])
//                ->whereDate('ad.created_at', '>=', '2023-09-11')
//                ->select('ad.id as account_detail_id')
//                ->get();
//
//            $accountDetails = AccountDetail::query()->from('account_details as ad')
//                ->where('invoiceable_type', DeliveryTripAccounting::class)
//                ->whereIn('id', $a->pluck('account_detail_id')->unique()->toArray())
//                ->get();
//
//
//            $activity = ActivityHasDeliveryTripAccounting::query()
//                ->whereIn('delivery_trip_accounting_id', $accountDetails->pluck('invoiceable_id')->toArray())
//                ->get()->groupBy('delivery_trip_accounting_id');
//
//            $accountDetails = $accountDetails->groupBy('invoiceable_id');
//
//            $arr = collect();
//
//            foreach ($activity as $key => $at) {
//                foreach ($accountDetails as $keyAc => $accountDetail) {;
//                    if($key == $keyAc) {
//
//                        foreach ($activity[$key] as $keyActitvi => $itemActivity) {
//                            foreach ($accountDetails[$keyAc] as $keyAccount => $itemAccount) {
//                                if($keyAccount == $keyActitvi) {
//                                    $account_detail = $accountDetails[$keyAc][$keyAccount];
//                                    $activity_ = $activity[$key][$keyActitvi];
//
//                                    // xet điều kiện phiếu activity này có đúng là loại xuất điều chuyển
//                                    $warehouse_export = $activity_->warehouse_export;
//                                    $warehouse_export_request = $warehouse_export->warehouse_export_request;
//                                    $product_export_request = $warehouse_export_request->product_export_request;
//
//                                    if ($product_export_request->type == ExportModel::XUAT_DIEU_CHUYEN_KHO_CHI_NHANH) {
//                                        if($activity_->is_company_sp == 1 && $account_detail['employee_id'] && in_array($account_detail['identify_number'], [3351,33481])) {
//                                            $account_detail->employee_id = null;
//                                            $account_detail->obj_department_id = null;
//                                            $account_detail->account_id = 230;
//                                            $account_detail->identify_number = 6427;
//
//                                            $account_detail->save();
//                                        }
//                                    }
//
//                                }
//                            }
//                        }
//
//                    }
//                }
//            }
//
//            $otherDeliveryTripAccounting = AccountDetail::query()->from('account_details as ad')
//                ->where('invoiceable_type', OtherDeliveryTripAccounting::class)
//                ->where('type', 1)->where('identify_number', '6427')
//                ->where('group', 1)
//                ->whereNotNull('employee_id')->get();
//
//            foreach ($otherDeliveryTripAccounting as $otherDeliveryTript) {
//                $otherDeliveryTript->employee_id = null;
//                $otherDeliveryTript->obj_department_id = null;
//
//                $otherDeliveryTript->save();
//            }


            \Illuminate\Support\Facades\DB::commit();
        }catch (\Exception $exception) {
            \Illuminate\Support\Facades\DB::rollBack();
            dd($exception->getMessage());
        }

    }
}
