<?php

namespace App\Http\Controllers\Warehouse;

use App\Contract;
use App\Employee;
use App\ExcelExports\ListOtherDeliveryTripAccountingExcel;
use App\ExcelExports\OtherDeliveryTripAccountingExcel;
use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\CostDebt;
use App\Model\Accounting\Work;
use App\Model\Common\Company;
use App\Model\Common\Department;
use App\Model\Common\EmployeeInfo;
use App\Model\Common\OtherDeliveryTrip;
use App\Model\Common\PriceListValidDelivery;
use App\Model\Common\ReportTemplate;
use App\Model\Common\TanPhatDelivery;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\Supplier;
use App\Model\Warehouse\ActivityHasDeliveryTrip;
use App\Model\Warehouse\ActivityHasDeliveryTripAccounting;
use App\Model\Warehouse\ActivityHasOtherDeliveryTrip;
use App\Model\Warehouse\ActivityHasOtherDeliveryTripAccounting;
use App\Model\Warehouse\DeliveryTrip;
use App\Model\Warehouse\DeliveryTripAccounting;
use App\Model\Warehouse\ExportModel;
use App\Model\Warehouse\ImportModel;
use App\Model\Warehouse\OtherDeliveryTripAccounting;
use App\Services\OtherDeliveryTripAccounting\OtherDeliveryTripAccountingService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Validator;
use DB;
use \stdClass;
use Response;
use \Carbon\Carbon;

class OtherDeliveryTripAccountingController extends Controller
{
    use ResponseTrait;

    public function index(Request $request) {
        $type = $request->get('type') ?? 'index';
        return view('warehouse.other_delivery_trip_accounting.index', compact('type'));
    }

    public function searchData(Request $request) {
        $data = OtherDeliveryTripAccounting::searchByFilter($request);

        return Datatables::of($data)
            ->editColumn('created_at', function ($object) {
                if ($object->created_at) {
                    return $object->created_at->format("d/m/Y - H:i");
                } else {
                    return '';
                }
            })
            ->editColumn('code', function ($object) {
                return '<a href="'.route('other-delivery-trip-accounting.show', $object->id).'" title="Xem">' . $object->code . '</a>';
            })
            ->editColumn('delivery_trip_id', function ($object) {
                return '<a href="'.route('otherDeliveryTrip.show', $object->other_delivery_trip_id).'" title="Xem" target="_blank">' . $object->other_delivery_trip->name . '</a>';
            })
            ->editColumn('supplier_id', function ($object) {
                return $object->supplier->fullname;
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
                    $result = $result.' <a href="'.route('other-delivery-trip-accounting.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                }

                if ($object->canDelete()) {
                    $result = $result.' <a href="'.route('other-delivery-trip-accounting.delete', $object->id).'" class="dropdown-item delete" title="Xóa"><i class="fa fa-angle-right"></i> Xóa</a>';
                }

                $result = $result.' <a href="'.route('other-delivery-trip-accounting.print', $object->id).'" title="In" class="dropdown-item"><i class ="fa fa-angle-right"></i> In</a>';
                $result = $result.' <a href="'.route('other-delivery-trip-accounting.export', $object->id).'" title="Xuất excel" class="dropdown-item"><i class ="fa fa-angle-right"></i> Xuất excel</a>';

                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action', 'delivery_trip_id'])
            ->addIndexColumn()
            ->make(true);
    }

    public function show($id) {
        $logged_user = auth()->user();

        if(! $logged_user->can('Hạch toán chuyến xe khác')) return view('not_found');

        $deliveryTripAccounting = OtherDeliveryTripAccounting::getDataForShow($id);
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

        $employees = Employee::getEmployeeByCompany(auth()->user()->info->company_id);
        return view('warehouse.other_delivery_trip_accounting.show', compact('priceList', 'tp_delivery', 'deliveryTripAccounting', 'employees'));
    }

    public function create(Request $request) {
        $logged_user = auth()->user();

        if(! $logged_user->can('Hạch toán chuyến xe khác')) return view('not_found');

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

        $employees = Employee::getEmployeeByCompany(auth()->user()->info->company_id);

        return view('warehouse.other_delivery_trip_accounting.create', compact('priceList', 'tp_delivery', 'employees'));
    }

    public function edit(Request $request, $id) {
        $otherDeliveryTripAccounting = OtherDeliveryTripAccounting::query()
            ->with([
                'accounting.account',
                'accounting.refs',
                'accounting.customer',
                'accounting.employee.info',
                'accounting.product',
                'accounting.obj_department',
                'accounting.obj_part',
                'accounting.work',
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
                'activities'
            ])->find($id);

//        if(! $otherDeliveryTripAccounting->canEdit()) return view('not_found');

        $otherDeliveryTripAccounting->warehouse_exports = $otherDeliveryTripAccounting->warehouse_exports->map(function ($w_ep) use ($otherDeliveryTripAccounting){
            $activityHasDeliveryTrip = ActivityHasOtherDeliveryTripAccounting::query()->where([
                'other_delivery_trip_accounting_id' => $otherDeliveryTripAccounting->id,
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

        $otherDeliveryTripAccounting->warehouse_imports = $otherDeliveryTripAccounting->warehouse_exports->map(function ($w_ip) use ($otherDeliveryTripAccounting){
            $activityHasDeliveryTrip = ActivityHasOtherDeliveryTripAccounting::query()->where([
                'other_delivery_trip_accounting_id' => $otherDeliveryTripAccounting->id,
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

        $employees = Employee::getEmployeeByCompany(auth()->user()->info->company_id);

        return view('warehouse.other_delivery_trip_accounting.edit', compact('priceList', 'tp_delivery', 'otherDeliveryTripAccounting', 'employees'));
    }

    public function store(Request $request) {
        $json = new stdClass();

        $validate = Validator::make(
            $request->all(),
            [
                'activities' => 'required|array|min:1|max:99',
                'activities.*.employee_id' => 'required',
                'activities.*.cost_debt_id' => "required_if:activities.*.is_company_sp,==,1",
                'activities.*.work_id' => "required_if:activities.*.is_company_sp,==,0",
            ]
        );

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Lưu thất bại!";
            return Response::json($json);
        }

        if(OtherDeliveryTripAccounting::query()->where('other_delivery_trip_id', $request->other_delivery_trip_id)->first()) {
            $json->success = false;
            $json->message = "Chuyến xe đã có phiếu hạch toán";
            return Response::json($json);
        }

        \Illuminate\Support\Facades\DB::beginTransaction();
        try {
            $deliveryTrip = OtherDeliveryTrip::query()->with(['vehicle'])->find($request->other_delivery_trip_id);

            $deliveryTripAccounting = new OtherDeliveryTripAccounting();
            $deliveryTripAccounting->other_delivery_trip_id = $request->other_delivery_trip_id;
            $deliveryTripAccounting->delivery_tax_included = $request->delivery_tax_included;
            $deliveryTripAccounting->supplier_id = $deliveryTrip->vehicle_owner ? $deliveryTrip->vehicle_owner->id : null;
            $deliveryTripAccounting->total_cost_transition = $deliveryTrip->total_cost_transition;
            $deliveryTripAccounting->delivery_recipe = $request->delivery_recipe ? $request->delivery_recipe  : 0 ; // Khi hạch toán gửi hàng sẽ k có trường này
            $deliveryTripAccounting->note = $request->note;

            $deliveryTripAccounting->status = $request->status;

            $deliveryTripAccounting->save();

            $deliveryTripAccounting->generateCode();

            foreach($request->activities as $e) {
                $trip = new ActivityHasOtherDeliveryTripAccounting();
                if($e['warehouse_export_id']) {
                    $trip->warehouse_export_id = $e['warehouse_export_id'];

                    $activity_has_delivery_trips = ActivityHasOtherDeliveryTrip::query()->where([
                        'warehouse_export_id' => $e['warehouse_export_id'],
                        'other_delivery_trip_id' => $request->other_delivery_trip_id,
                    ])->first();

                } elseif ($e['warehouse_import_id']) {
                    $trip->warehouse_import_id = $e['warehouse_import_id'];

                    $activity_has_delivery_trips = ActivityHasOtherDeliveryTrip::query()->where([
                        'warehouse_import_id' => $e['warehouse_import_id'],
                        'other_delivery_trip_id' => $request->other_delivery_trip_id,
                    ])->first();
                }


                $trip->other_delivery_trip_accounting_id = $deliveryTripAccounting->id;
                $trip->vehicle_id = $deliveryTrip->vehicle_id;
                $trip->vehicle_owner_id = $deliveryTrip->vehicle_owner_id;
                $trip->vehicle_company_id = $deliveryTrip->vehicle_company_id;
                $trip->total_cost_transition = $e['total_cost_transition'];
                $trip->cost_debt_id = $e['cost_debt_id'] ?? null;
                $trip->work_id = $e['work_id'] ?? null;
                $trip->driver_cost = $deliveryTrip->driver_cost;
                $trip->delivery_tax_included = $deliveryTripAccounting->delivery_tax_included;
                $trip->delivery_tax = $activity_has_delivery_trips->delivery_tax ?? null;
                $trip->driver_id = $deliveryTrip->driver_id;
                $trip->company_driver_id = $deliveryTrip->company_driver_id;
                $trip->driver_phone = $deliveryTrip->driver_phone;
                $trip->driver_name = $deliveryTrip->driver_name;
                $trip->is_company_sp = $e['is_company_sp'];
                $trip->is_bulky = $e['is_bulky'];
                $trip->employee_id = $e['employee_id'];
                $trip->save();
            }

            // lấy phiếu xuất nhập của deliverytrip, map với mảng $request->activities gửi lên
            // lấy total_cost_transition, is_company_sp, is_bulky mới của request gửi lên

            $activities = $deliveryTrip->activities->map(function ($a) use ($request) {
                foreach ($request->activities as $activity) {
                    if(isset($activity['warehouse_export_id']) && $a->warehouse_export_id) {
                        if(($activity['warehouse_export_id'] == $a->warehouse_export_id) &&
                        $activity['employee_id'] == $a->employee_id
                        ) {
                            $a['total_cost_transition'] = $activity['total_cost_transition'];
                            $a['is_company_sp'] = $activity['is_company_sp'];
                            $a['is_bulky'] = $activity['is_bulky'];
                            $a['work_id'] = $activity['work_id'] ?? null;
                            $a['cost_debt_id'] = $activity['cost_debt_id'] ?? null;
                        }
                    } elseif( $activity['employee_id'] == $a->employee_id) {
                        $a['total_cost_transition'] = $activity['total_cost_transition'];
                        $a['is_company_sp'] = $activity['is_company_sp'];
                        $a['is_bulky'] = $activity['is_bulky'];
                        $a['work_id'] = $activity['work_id'] ?? null;
                        $a['cost_debt_id'] = $activity['cost_debt_id'] ?? null;
                    }

                    if(isset($activity['warehouse_import_id']) && $a->warehouse_import_id) {
                        if(($activity['warehouse_import_id'] == $a->warehouse_import_id) &&
                            $activity['employee_id'] == $a->employee_id) {
                            $a['total_cost_transition'] = $activity['total_cost_transition'];
                            $a['is_company_sp'] = $activity['is_company_sp'];
                            $a['is_bulky'] = $activity['is_bulky'];
                            $a['work_id'] = $activity['work_id'] ?? null;
                            $a['cost_debt_id'] = $activity['cost_debt_id'] ?? null;
                        }
                    } elseif( $activity['employee_id'] == $a->employee_id) {
                        $a['total_cost_transition'] = $activity['total_cost_transition'];
                        $a['is_company_sp'] = $activity['is_company_sp'];
                        $a['is_bulky'] = $activity['is_bulky'];
                        $a['work_id'] = $activity['work_id'] ?? null;
                        $a['cost_debt_id'] = $activity['cost_debt_id'] ?? null;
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
                $works = Work::getByCode();
                $cost_debts = CostDebt::getByCode();
                $accounts = [];
                $group = 1;
                $total_cost_transition = 0;

                foreach ($activities as $activity) {
                        $employee = Employee::query()->find($activity['employee_id']);
                        // cty hỗ trợ
                        if($activity->is_company_sp == 1) {
                            AccountDetail::createDataSaveDept($accounts, 6427, $activity->total_cost_transition, AccountDetail::TYPE_DEPT, [3311], [
                                'group' => $group,
                                Work::class => $activity['work_id'] ?? 0,
                                CostDebt::class => $activity['cost_debt_id'] ?? 0,
                            ]);
                            $total_cost_transition += $activity->total_cost_transition;
                        } else {
                            AccountDetail::createDataSaveDept($accounts, 33481, $activity->total_cost_transition, AccountDetail::TYPE_DEPT, [3311], [
                                Employee::class =>  $activity['employee_id'],
                                Department::class => $employee->info->department_id,
                                'group' => $group,
                                Work::class => $activity['work_id'] ?? 0,
                                CostDebt::class => $activity['cost_debt_id'] ?? 0,
                            ]);
                            $total_cost_transition += $activity->total_cost_transition;
                        }

                }

                // ht vat
                $supplier = null;
                if($deliveryTrip->vehicle_owner_id) {
                    $supplier = $deliveryTrip->vehicle_owner;
                }
                $emp = null;
                if($deliveryTrip->sender_id) {
                    $emp = $deliveryTrip->sender_id;
                }
                if ($request->is_sent) {
                    if($deliveryTripAccounting->delivery_tax_included) {
                        AccountDetail::createDataSaveDept($accounts, 1331,
                            $deliveryTrip->delivery_tax, AccountDetail::TYPE_DEPT, [3311],
                            ['group' => $group]);
                        AccountDetail::createDataSaveDept($accounts, 3311,
                            ($total_cost_transition + $deliveryTrip->delivery_tax), AccountDetail::TYPE_HAS, [3351, 6427, 35241, 1331],
                            ['group' => $group,  Employee::class => $emp ? $emp : null]);
                    } else {
                        AccountDetail::createDataSaveDept($accounts, 3311,
                            ($total_cost_transition), AccountDetail::TYPE_HAS, [3351, 6427, 35241, 1331], ['group' => $group,  Employee::class => $emp ? $emp : null]);
                    }
                } else {
                    if($deliveryTripAccounting->delivery_tax_included) {
                        AccountDetail::createDataSaveDept($accounts, 1331,
                            $deliveryTrip->delivery_tax, AccountDetail::TYPE_DEPT, [3311],
                            ['group' => $group]);
                        AccountDetail::createDataSaveDept($accounts, 3311,
                            ($total_cost_transition + $deliveryTrip->delivery_tax), AccountDetail::TYPE_HAS, [3351, 6427, 35241, 1331],
                            ['group' => $group, Supplier::class => $supplier ? $supplier->id : null]);
                    } else {
                        AccountDetail::createDataSaveDept($accounts, 3311,
                            ($total_cost_transition), AccountDetail::TYPE_HAS, [3351, 6427, 35241, 1331], ['group' => $group, Supplier::class => $supplier ? $supplier->id : null]);
                    }
                }

                // hạch toán công lái xe
//            $companyDriver = EmployeeInfo::query()->find($deliveryTrip->company_driver_id);

                if($request->congLaiXe) {
                    if($deliveryTrip->company_driver_id) {
                        $supplier = null;
                        $company = null;

                        // xét xe tân phát sở hữu hay xe ngoài
                        if($deliveryTrip->vehicle->is_tanphat) {
                            $company = $deliveryTrip->vehicle_company_id;
                        } else {
                            $supplier = $deliveryTrip->vehicle_owner_id;
                        }

                        $emp = null;
                        if($deliveryTrip->sender_id) {
                            $emp = $deliveryTrip->sender_id;
                        }

                        $companyDriver = EmployeeInfo::query()->find($deliveryTrip->company_driver_id);
                        $employeeDriver = Employee::query()->where('employee_info_id', $companyDriver->id)->first();
                        $total_cost_transition_lai_xe = $request->congLaiXe['cong_lai_xe'] + $request->congLaiXe['xang'] + $request->congLaiXe['mai_lo']
                            + $request->congLaiXe['ve_cau_duong'] + $deliveryTrip->business_trip_cost;

                        AccountDetail::createDataSaveDept($accounts, 33481, $request->congLaiXe['cong_lai_xe'], AccountDetail::TYPE_HAS,[3311], [
                            Employee::class => $employeeDriver->id,
                            Department::class => $companyDriver->department_id,
                            'group' => $group + 1,
                            Work::class => @$works['CLX'] ?? 0,
                        ]);

                        AccountDetail::createDataSaveDept($accounts, 1411, $request->congLaiXe['xang'], AccountDetail::TYPE_HAS,[3311], [
                            Employee::class => $employeeDriver->id,
                            Department::class => $companyDriver->department_id,
                            'group' => $group + 1,
                            Work::class => @$works['XXE'] ?? 0,
                        ]);

                        AccountDetail::createDataSaveDept($accounts, 1411, $request->congLaiXe['mai_lo'], AccountDetail::TYPE_HAS,[3311], [
                            Employee::class => $employeeDriver->id,
                            Department::class => $companyDriver->department_id,
                            'group' => $group + 1,
                            Work::class => @$works['CPK'] ?? 0,
                        ]);

                        AccountDetail::createDataSaveDept($accounts, 1411, $request->congLaiXe['ve_cau_duong'], AccountDetail::TYPE_HAS,[3311], [
                            Employee::class => $employeeDriver->id,
                            Department::class => $companyDriver->department_id,
                            'group' => $group + 1,
                            Work::class => @$works['VCD'] ?? 0,
                        ]);

                        AccountDetail::createDataSaveDept($accounts, 1411, $deliveryTrip->business_trip_cost, AccountDetail::TYPE_HAS,[3311], [
                            Employee::class => $employeeDriver->id,
                            Department::class => $companyDriver->department_id,
                            'group' => $group + 1,
                            Work::class => @$works['CTP'] ?? 0,
                        ]);

                        if ($request->is_sent) {
                            AccountDetail::createDataSaveDept($accounts, 3311,
                                $total_cost_transition_lai_xe,
                                AccountDetail::TYPE_DEPT, [33481], ['group' => $group + 1, Employee::class => $emp ? $emp : null]);
                        } else {

                            if($supplier) {
                                AccountDetail::createDataSaveDept($accounts, 3311,
                                    $total_cost_transition_lai_xe,
                                    AccountDetail::TYPE_DEPT, [33481], ['group' => $group + 1, Supplier::class => $supplier]);
                            } else {
                                AccountDetail::createDataSaveDept($accounts, 3311,
                                    $total_cost_transition_lai_xe,
                                    AccountDetail::TYPE_DEPT, [33481], ['group' => $group + 1, Company::class => $company]);
                            }

                        }

                    }
                }

                AccountDetail::saveAccountDetail($accounts, $deliveryTripAccounting->id, OtherDeliveryTripAccounting::class);
            } else {
                $deliveryTrip->status = 7;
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
        $validate = Validator::make(
            $request->all(),
            [
                'activities' => 'required|array|min:1|max:99',
                'activities.*.employee_id' => 'required',
                'activities.*.cost_debt_id' => "required_if:activities.*.is_company_sp,==,1",
                'activities.*.work_id' => "required_if:activities.*.is_company_sp,==,0",
            ]
        );

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Lưu thất bại!";
            return Response::json($json);
        }


        \Illuminate\Support\Facades\DB::beginTransaction();
        try {
            $deliveryTripAccounting = OtherDeliveryTripAccounting::query()->find($id);

            $deliveryTripAccounting->status = $request->status;
            $deliveryTripAccounting->delivery_tax_included = $request->delivery_tax_included;
            $deliveryTripAccounting->note = $request->note;
            $deliveryTripAccounting->save();

            $deliveryTrip = OtherDeliveryTrip::query()->find($deliveryTripAccounting->other_delivery_trip_id);

            $deliveryTripAccounting->activities()->delete();

            AccountDetail::query()->where([
                'invoiceable_type' => OtherDeliveryTripAccounting::class,
                'invoiceable_id' => $deliveryTripAccounting->id,
            ])->delete();

            foreach($request->activities as $e) {
                $trip = new ActivityHasOtherDeliveryTripAccounting();
                if($e['warehouse_export_id']) {
                    $trip->warehouse_export_id = $e['warehouse_export_id'];

                    $activity_has_delivery_trips = ActivityHasOtherDeliveryTrip::query()->where([
                        'warehouse_export_id' => $e['warehouse_export_id'],
                        'other_delivery_trip_id' => $request->other_delivery_trip_id,
                    ])->first();

                } elseif ($e['warehouse_import_id']) {
                    $trip->warehouse_import_id = $e['warehouse_import_id'];

                    $activity_has_delivery_trips = ActivityHasOtherDeliveryTrip::query()->where([
                        'warehouse_import_id' => $e['warehouse_import_id'],
                        'other_delivery_trip_id' => $request->other_delivery_trip_id,
                    ])->first();
                }

                $trip->other_delivery_trip_accounting_id = $deliveryTripAccounting->id;
                $trip->vehicle_id = $deliveryTrip->vehicle_id;
                $trip->vehicle_owner_id = $deliveryTrip->vehicle_owner_id;
                $trip->vehicle_company_id = $deliveryTrip->vehicle_company_id;
                $trip->total_cost_transition = $e['total_cost_transition'];
                $trip->cost_debt_id = $e['cost_debt_id'] ?? null;
                $trip->work_id = $e['work_id'] ?? null;
                $trip->driver_cost = $deliveryTrip->driver_cost;
                $trip->delivery_tax_included = $deliveryTripAccounting->delivery_tax_included;
                $trip->delivery_tax = $activity_has_delivery_trips->delivery_tax ?? null;
                $trip->driver_id = $deliveryTrip->driver_id;
                $trip->company_driver_id = $deliveryTrip->company_driver_id;
                $trip->driver_phone = $deliveryTrip->driver_phone;
                $trip->driver_name = $deliveryTrip->driver_name;
                $trip->is_company_sp = $e['is_company_sp'];
                $trip->is_bulky = $e['is_bulky'];
                $trip->employee_id = $e['employee_id'];
                $trip->save();
            }

            // lấy phiếu xuất nhập của deliverytrip, map với mảng $request->activities gửi lên
            // lấy total_cost_transition, is_company_sp, is_bulky mới của request gửi lên

            $activities = $deliveryTrip->activities->map(function ($a) use ($request) {
                foreach ($request->activities as $activity) {
                    if(isset($activity['warehouse_export_id']) && $a->warehouse_export_id) {
                        if(($activity['warehouse_export_id'] == $a->warehouse_export_id) &&
                            $activity['employee_id'] == $a->employee_id
                        ) {
                            $a['total_cost_transition'] = $activity['total_cost_transition'];
                            $a['is_company_sp'] = $activity['is_company_sp'];
                            $a['is_bulky'] = $activity['is_bulky'];
                            $a['work_id'] = $activity['work_id'] ?? null;
                            $a['cost_debt_id'] = $activity['cost_debt_id'] ?? null;
                        }
                    } elseif( $activity['employee_id'] == $a->employee_id) {
                        $a['total_cost_transition'] = $activity['total_cost_transition'];
                        $a['is_company_sp'] = $activity['is_company_sp'];
                        $a['is_bulky'] = $activity['is_bulky'];
                        $a['work_id'] = $activity['work_id'] ?? null;
                        $a['cost_debt_id'] = $activity['cost_debt_id'] ?? null;
                    }

                    if(isset($activity['warehouse_import_id']) && $a->warehouse_import_id) {
                        if(($activity['warehouse_import_id'] == $a->warehouse_import_id) &&
                            $activity['employee_id'] == $a->employee_id) {
                            $a['total_cost_transition'] = $activity['total_cost_transition'];
                            $a['is_company_sp'] = $activity['is_company_sp'];
                            $a['is_bulky'] = $activity['is_bulky'];
                            $a['work_id'] = $activity['work_id'] ?? null;
                            $a['cost_debt_id'] = $activity['cost_debt_id'] ?? null;
                        }
                    } elseif( $activity['employee_id'] == $a->employee_id) {
                        $a['total_cost_transition'] = $activity['total_cost_transition'];
                        $a['is_company_sp'] = $activity['is_company_sp'];
                        $a['is_bulky'] = $activity['is_bulky'];
                        $a['work_id'] = $activity['work_id'] ?? null;
                        $a['cost_debt_id'] = $activity['cost_debt_id'] ?? null;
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
                $works = Work::getByCode();
                $cost_debts = CostDebt::getByCode();
                $accounts = [];
                $group = 1;
                $total_cost_transition = 0;

                foreach ($activities as $activity) {
                    $employee = Employee::query()->find($activity['employee_id']);
                    // cty hỗ trợ
                    if($activity->is_company_sp == 1) {
                        AccountDetail::createDataSaveDept($accounts, 6427, $activity->total_cost_transition, AccountDetail::TYPE_DEPT, [3311], [
                            'group' => $group,
                            Work::class => $activity['work_id'] ?? 0,
                            CostDebt::class => $activity['cost_debt_id'] ?? 0,
                        ]);
                        $total_cost_transition += $activity->total_cost_transition;
                    } else {
                        AccountDetail::createDataSaveDept($accounts, 33481, $activity->total_cost_transition, AccountDetail::TYPE_DEPT, [3311], [
                            Employee::class =>  $activity['employee_id'],
                            Department::class => $employee->info->department_id,
                            'group' => $group,
                            Work::class => $activity['work_id'] ?? 0,
                            CostDebt::class => $activity['cost_debt_id'] ?? 0,
                        ]);
                        $total_cost_transition += $activity->total_cost_transition;
                    }

                }

                // ht vat
                $supplier = null;
                if($deliveryTrip->vehicle_owner_id) {
                    $supplier = $deliveryTrip->vehicle_owner;
                }

                $emp = null;
                if($deliveryTrip->sender_id) {
                    $emp = $deliveryTrip->sender_id;
                }

                if ($request->is_sent) {
                    if($deliveryTripAccounting->delivery_tax_included) {
                        AccountDetail::createDataSaveDept($accounts, 1331,
                            $deliveryTrip->delivery_tax, AccountDetail::TYPE_DEPT, [3311],
                            ['group' => $group]);
                        AccountDetail::createDataSaveDept($accounts, 3311,
                            ($total_cost_transition + $deliveryTrip->delivery_tax), AccountDetail::TYPE_HAS, [3351, 6427, 35241, 1331],
                            ['group' => $group,  Employee::class => $emp ? $emp : null]);
                    } else {
                        AccountDetail::createDataSaveDept($accounts, 3311,
                            ($total_cost_transition), AccountDetail::TYPE_HAS, [3351, 6427, 35241, 1331], ['group' => $group,  Employee::class => $emp ? $emp : null]);
                    }
                } else {
                    if($deliveryTripAccounting->delivery_tax_included) {
                        AccountDetail::createDataSaveDept($accounts, 1331,
                            $deliveryTrip->delivery_tax, AccountDetail::TYPE_DEPT, [3311],
                            ['group' => $group]);
                        AccountDetail::createDataSaveDept($accounts, 3311,
                            ($total_cost_transition + $deliveryTrip->delivery_tax), AccountDetail::TYPE_HAS, [3351, 6427, 35241, 1331],
                            ['group' => $group, Supplier::class => $supplier ? $supplier->id : null]);
                    } else {
                        AccountDetail::createDataSaveDept($accounts, 3311,
                            ($total_cost_transition), AccountDetail::TYPE_HAS, [3351, 6427, 35241, 1331], ['group' => $group, Supplier::class => $supplier ? $supplier->id : null]);
                    }
                }

                // hạch toán công lái xe
//            $companyDriver = EmployeeInfo::query()->find($deliveryTrip->company_driver_id);

                if($request->congLaiXe) {
                    if($deliveryTrip->company_driver_id) {
                        $supplier = null;
                        $company = null;

                        // xét xe tân phát sở hữu hay xe ngoài
                        if($deliveryTrip->vehicle->is_tanphat) {
                            $company = $deliveryTrip->vehicle_company_id;
                        } else {
                            $supplier = $deliveryTrip->vehicle_owner_id;
                        }

                        $emp = null;
                        if($deliveryTrip->sender_id) {
                            $emp = $deliveryTrip->sender_id;
                        }

                        $companyDriver = EmployeeInfo::query()->find($deliveryTrip->company_driver_id);
                        $employeeDriver = Employee::query()->where('employee_info_id', $companyDriver->id)->first();
                        $total_cost_transition_lai_xe = $request->congLaiXe['cong_lai_xe'] + $request->congLaiXe['xang'] + $request->congLaiXe['mai_lo']
                            + $request->congLaiXe['ve_cau_duong'] + $deliveryTrip->business_trip_cost;

                        AccountDetail::createDataSaveDept($accounts, 33481, $request->congLaiXe['cong_lai_xe'], AccountDetail::TYPE_HAS,[3311], [
                            Employee::class => $employeeDriver->id,
                            Department::class => $companyDriver->department_id,
                            'group' => $group + 1,
                            Work::class => @$works['CLX'] ?? 0,
                        ]);

                        AccountDetail::createDataSaveDept($accounts, 1411, $request->congLaiXe['xang'], AccountDetail::TYPE_HAS,[3311], [
                            Employee::class => $employeeDriver->id,
                            Department::class => $companyDriver->department_id,
                            'group' => $group + 1,
                            Work::class => @$works['XXE'] ?? 0,
                        ]);

                        AccountDetail::createDataSaveDept($accounts, 1411, $request->congLaiXe['mai_lo'], AccountDetail::TYPE_HAS,[3311], [
                            Employee::class => $employeeDriver->id,
                            Department::class => $companyDriver->department_id,
                            'group' => $group + 1,
                            Work::class => @$works['CPK'] ?? 0,
                        ]);

                        AccountDetail::createDataSaveDept($accounts, 1411, $request->congLaiXe['ve_cau_duong'], AccountDetail::TYPE_HAS,[3311], [
                            Employee::class => $employeeDriver->id,
                            Department::class => $companyDriver->department_id,
                            'group' => $group + 1,
                            Work::class => @$works['VCD'] ?? 0,
                        ]);

                        AccountDetail::createDataSaveDept($accounts, 1411, $deliveryTrip->business_trip_cost, AccountDetail::TYPE_HAS,[3311], [
                            Employee::class => $employeeDriver->id,
                            Department::class => $companyDriver->department_id,
                            'group' => $group + 1,
                            Work::class => @$works['CTP'] ?? 0,
                        ]);

                        if ($request->is_sent) {
                            AccountDetail::createDataSaveDept($accounts, 3311,
                                $total_cost_transition_lai_xe,
                                AccountDetail::TYPE_DEPT, [33481], ['group' => $group + 1, Employee::class => $emp ? $emp : null]);
                        } else {

                            if($supplier) {
                                AccountDetail::createDataSaveDept($accounts, 3311,
                                    $total_cost_transition_lai_xe,
                                    AccountDetail::TYPE_DEPT, [33481], ['group' => $group + 1, Supplier::class => $supplier]);
                            } else {
                                AccountDetail::createDataSaveDept($accounts, 3311,
                                    $total_cost_transition_lai_xe,
                                    AccountDetail::TYPE_DEPT, [33481], ['group' => $group + 1, Company::class => $company]);
                            }

                        }

                    }
                }

                AccountDetail::saveAccountDetail($accounts, $deliveryTripAccounting->id, OtherDeliveryTripAccounting::class);
            }
            else {
                $deliveryTrip->status = 7;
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
        $deliveryTripAccounting = OtherDeliveryTripAccounting::query()->find($id);

        if($deliveryTripAccounting->canDelete()) {
            $message = array(
                "message" => "Không được xóa!",
                "alert-type" => "warning"
            );

            return redirect()->route('other-delivery-trip-accounting.index')->with($message);
        }

        $deliveryTripAccounting->activities()->delete();
        AccountDetail::query()->where([
            'invoiceable_type' => OtherDeliveryTripAccounting::class,
            'invoiceable_id' => $deliveryTripAccounting->id,
        ])->delete();

        $message = array(
            "message" => "Xóa thành công!",
            "alert-type" => "success"
        );

        return redirect()->route('other-delivery-trip-accounting.index')->with($message);
    }

    public function getData(Request $request, $id) {
        $object = OtherDeliveryTrip::findOrFail($id);
        $data = OtherDeliveryTrip::getDataForApprove($id);

        // bảng giá đang có hiệu lực
        $now = Carbon::now()->format('Y-m-d');
        $priceList = PriceListValidDelivery::query()->with(['vehicles', 'vehicles.vehicle', 'quotations.attachment',
            'vehicles.payloads.roads', 'vehicles.payloads.payload', 'vehicles.payloads.roads.road'])
            ->where('company_id', auth()->user()->info->company_id)
            ->where('date_valid_from', '<=', $now)
            ->where('date_valid_to', '>=', $now)->first();

        // đơn giá cước vượt trội trong bảng giá hiệu lực lấy theo tải trọng và dòng xe
        $priceListDeliveryVehicle = $priceList->vehicles()->where('vehicle_category_id', $object->vehicle_category_id)->first();
        $priceListDeliveryVehiclePayload = $priceListDeliveryVehicle->payloads()->where('vehicle_payload_id', $object->vehicle_payload_id)->first();

        $result = [
            'data' => $data,
            'object' => $object,
            'priceList' => $priceList,
            'priceListDeliveryVehicle' => $priceListDeliveryVehicle,
            'priceListDeliveryVehiclePayload' => $priceListDeliveryVehiclePayload,
        ];

        return $this->responseSuccess($result);
    }

    public function print(Request $request, $id) {
        $deliveryTripAccounting = OtherDeliveryTripAccounting::getDataForShow($id);

        $template = ReportTemplate::where('id', ReportTemplate::CHI_TIET_HACH_TOAN_CHUYEN_XE_KHAC)->firstOrFail();

        $printService = new OtherDeliveryTripAccountingService();
        $result = $printService->getDataPrint($request, $deliveryTripAccounting);
        $template = fillReport($template->template,$result);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function export(Request $request, $id) {
        $deliveryTripAccounting = OtherDeliveryTripAccounting::getDataForShow($id);
        $printService = new OtherDeliveryTripAccountingService();
        $result = $printService->getDataPrint($request, $deliveryTripAccounting);

        return (new OtherDeliveryTripAccountingExcel())
            ->forData($result)
            ->download('phieu_hach_toan_chuyen_xe_khac.xlsx');
    }

    public function printList(Request $request) {
        $data = OtherDeliveryTripAccounting::searchByFilter($request)->get();
        $template = ReportTemplate::where('id', ReportTemplate::CHI_TIET_CHUYEN_XE_CHO_HANG)->firstOrFail();

        $printService = new OtherDeliveryTripAccountingService();
        $result = $printService->getDataPrintList($request, $data);
        $template = fillReport($template->template,$result);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function exportList(Request $request) {
        $data = OtherDeliveryTripAccounting::searchByFilter($request)->get();
        $printService = new OtherDeliveryTripAccountingService();
        $result = $printService->getDataPrintList($request, $data);

        return (new ListOtherDeliveryTripAccountingExcel())
            ->forData($result)
            ->download('danh_sach_phieu_hach_toan_chuyen_xe_khac.xlsx');
    }
}
