<?php

namespace App\Http\Controllers\Assign;
use App\Employee;
use App\Helpers\CmcS3Helper;
use App\Helpers\NotificationHelper;
use App\Http\Requests\Assign\PaymentProfile\PaymentProfileStoreRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\CostDebt;
use App\Model\Accounting\Work;
use App\Model\Assign\AssignBusiness;
use App\Model\Assign\AssignBusinessTask;
use App\Model\Common\Department;
use App\Model\Common\EmployeeInfo;
use App\Model\Common\TanPhatDelivery;
use App\Model\Customers\WrAssignTask;
use App\Model\Customers\WrServiceContract;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Tech\MovingNorm;
use App\Model\Tech\MovingNormRoad;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Validator;
use Illuminate\Support\Facades\DB;
use \stdClass;
use Response;
use \Carbon\Carbon;

class PaymentProfileController extends Controller
{
    use ResponseTrait;

    public function index(Request $request) {
        $type = $request->type ?: 'index';

        return view('assign.payment_profile.index', compact('type'));
    }

    public function searchData(Request $request) {
        $data = AssignBusiness::searchByFilterPaymentProfile($request);

        return Datatables::of($data)
            ->editColumn('created_at', function ($object) {
                if ($object->created_at) {
                    return $object->created_at->format("d/m/Y - H:i");
                } else {
                    return '';
                }
            })
            ->editColumn('code', function ($object) {
                return '<a href="'.route('payment-profile.show', $object->id).'" title="Xem" target="_blank">' . $object->code . '</a>';
            })
            ->editColumn('business_type', function ($object) {
                if($object->business_type == 1) return 'Phiếu công tác kỹ thuật';
                return 'Phiếu công tác khác';
            })
            ->addColumn('leader', function ($object) {
                $leader = $object->employees()->where('is_leader', 1)->first();
                $employee = Employee::query()->find($leader->employee_id);
                $info = EmployeeInfo::query()->find($employee->employee_info_id);

                if($leader) return $info->fullname;
                return '';
            })
            ->addColumn('customer', function ($object) {
                return $object->customer_code . ' - ' . $object->customer_name;
            })
            ->editColumn('status', function ($object) {
                if($object->status == 1) return '<span class="bg-danger status-span">Đang tạo</span>';
                if($object->status == 2) return '<span class="bg-warning status-span">Chờ duyệt</span>';
                if($object->status == 3) return '<span class="bg-success status-span">Đã duyệt</span>';
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if($object->canEditPaymentProfile()) {
                    $result = $result. ' <a href="'.route('payment-profile.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                }

                if($object->canApprovePaymentProfile()) {
                    $result = $result. ' <a href="'.route('payment-profile.approved', $object->id).'" class="dropdown-item" title="Duyệt"><i class="fa fa-angle-right"></i> Duyệt</a>';
                }

                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action', 'delivery_trip_id'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create(Request $request) {
        $tp_delivery = TanPhatDelivery::query()
            ->with(['vehicles.payloads', 'vehicles.payloads'])
            ->where('company_id', auth()->user()->info->company_id)->first();

        $movingNorm = MovingNorm::query()->where('company_id', auth()->user()->info->company_id)->first();

        $movingNormRoads = MovingNormRoad::query()->with('transport_types')
            ->where('parent_id', $movingNorm->id)->get();

        $movingNormRoads = $movingNormRoads->map(function ($item) {
            $item->details = $item->transport_types;
            return $item;
        });

        return view('assign.payment_profile.create', compact('tp_delivery', 'movingNormRoads'));
    }

    public function store(PaymentProfileStoreRequest $request) {
        $assign = AssignBusiness::query()->find($request->parent_id);

        if($assign && $assign->status == AssignBusiness::DA_LAP_HO_SO_THANH_TOAN) {
            return $this->responseErrors("Phiếu công tác này đã lập hồ sơ thanh toán");
        }

        DB::beginTransaction();
        try {
            $assignBusiness = new AssignBusiness();
            $assignBusiness->type = AssignBusiness::HO_SO_THANH_TOAN;
            $assignBusiness->parent_id = $request->parent_id;
            $assignBusiness->status = $request->status;
            $assignBusiness->business_type = $request->business_type;
            $assignBusiness->jobassign_type = $request->jobassign_type;
            $assignBusiness->is_contractor = $request->is_contractor;
            $assignBusiness->customer_name = $request->customer_name;
            $assignBusiness->customer_code = $request->customer_code;
            $assignBusiness->customer_id = $request->customer_id;
            $assignBusiness->contract_id = $request->contract_id;
            $assignBusiness->contract_code = $request->contract_code;
            $assignBusiness->contract_type = $request->contract_type;
            $assignBusiness->job_note = $request->job_note;
            $assignBusiness->from_time = $request->from_time;
            $assignBusiness->to_time = $request->to_time;
            $assignBusiness->time_to_go = $request->time_to_go;
            $assignBusiness->timekeeping_begin_day = $request->timekeeping_begin_day;
            $assignBusiness->full_timekeeper = $request->full_timekeeper;
            $assignBusiness->fixed_position = $request->fixed_position;
            $assignBusiness->place = $request->place;
            $assignBusiness->start_at = $request->start_at;
            $assignBusiness->end_at = $request->end_at;
            $assignBusiness->has_time_check_in = $request->has_time_check_in;
            $assignBusiness->has_time_check_out = $request->has_time_check_out;
            $assignBusiness->toll_cost = $request->toll_cost;
            $assignBusiness->business_regulation_cost = $request->business_regulation_cost;
            $assignBusiness->business_max_day = $request->business_max_day;
            $assignBusiness->business_cost = $request->business_cost;
            $assignBusiness->approved_business_cost = $request->approved_business_cost;
            $assignBusiness->number_night = $request->number_night;
            $assignBusiness->has_invoice_stay = $request->has_invoice_stay;
            $assignBusiness->cost_regulation_stay = $request->cost_regulation_stay;
            $assignBusiness->cost_stay = $request->cost_stay;

            $places = [];

            if(!empty($request->get('places'))) {
                $places = $request->get('places');
            }

            if($request->place) {
                array_push($places, ['place' => $request->place, 'place_lat' => $request->place_lat, 'place_lng' => $request->place_lng]);
            }

            if(count($places)) {
                $assignBusiness->places = json_encode($places);
            }

            // nếu tick khoán công thác thì không tính công tác phí và lưu trú - chỉ tính chi phí đi đường + chi phí khác
            // còn nếu không tick thì tính công tác phí và lưu trú - không tính chi phí đi đường + chi phí khác
            // nếu tick khoán công thác thì không tính công tác phí và lưu trú - chỉ tính chi phí đi đường + chi phí khác
            // còn nếu không tick thì tính công tác phí và lưu trú - không tính chi phí đi đường + chi phí khác

            if($assignBusiness->business_type == 2) {
                if(! $request->is_contractor) {
                    $assignBusiness->total_cost_business = $request->total_cost_business;
                    $assignBusiness->reality_total_cost_business = $request->reality_total_cost_business;
                    $assignBusiness->total_cost_stay = $request->total_cost_stay;
                    $assignBusiness->reality_total_cost_stay = $request->reality_total_cost_stay;

                    $assignBusiness->total_cost_trip = 0;
                    $assignBusiness->reality_total_cost_trip = 0;
                    $assignBusiness->total_cost_other = 0;
                    $assignBusiness->reality_total_cost_other = 0;
                } else {
                    $assignBusiness->total_cost_trip = $request->total_cost_trip;
                    $assignBusiness->reality_total_cost_trip = $request->reality_total_cost_trip;
                    $assignBusiness->total_cost_other = $request->total_cost_other;
                    $assignBusiness->reality_total_cost_other = $request->reality_total_cost_other;

                    $assignBusiness->total_cost_business = 0;
                    $assignBusiness->reality_total_cost_business = 0;
                    $assignBusiness->total_cost_stay = 0;
                    $assignBusiness->reality_total_cost_stay = 0;
                }

            } else {
                $assignBusiness->total_cost_business = $request->total_cost_business;
                $assignBusiness->reality_total_cost_business = $request->reality_total_cost_business;
                $assignBusiness->total_cost_stay = $request->total_cost_stay;
                $assignBusiness->reality_total_cost_stay = $request->reality_total_cost_stay;

                $assignBusiness->total_cost_trip = $request->total_cost_trip;
                $assignBusiness->reality_total_cost_trip = $request->reality_total_cost_trip;
                $assignBusiness->total_cost_other = $request->total_cost_other;
                $assignBusiness->reality_total_cost_other = $request->reality_total_cost_other;
            }

            $assignBusiness->save();
            $assignBusiness->code = "HSTT.".generateCode(5, $assignBusiness->id);

            $assignBusiness->syncEmployee($request->employees);

            if(!empty($request->other_costs)) {
                $assignBusiness->syncOtherCost($request->other_costs);
            }

            if(!empty($request->assign_business_tasks)) {
                $assignBusiness->syncWrAssignTask($request->assign_business_tasks);
            }

            if(!empty($request->assign_business_job_requests)) {
                $assignBusiness->syncJobRequest($request->assign_business_job_requests);
            }

            if ($request->addition_toll_cost_attachment) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->addition_toll_cost_attachment, 'payment_profile');
                $assignBusiness->toll_cost_attachments = join(', ', $results);
            }

            if ($request->cost_stay_attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->cost_stay_attachments, 'payment_profile');
                $assignBusiness->cost_stay_attachments = join(', ', $results);
            }

            $assignBusiness->save();

            $assignBusiness->parent()->update(['status' => AssignBusiness::DA_LAP_HO_SO_THANH_TOAN]);

            // gửi thông báo có hồ sơ cần duyệt
            if ($assignBusiness->status == AssignBusiness::CHO_DUYET) {
                $url = route('payment-profile.approved', $assignBusiness->id);
                NotificationHelper::sendNotifyWithPermission('Duyệt hồ sơ thanh toán phiếu công tác', $url, 'Bạn có 1 hồ sơ thanh toán phiếu công tác cần duyệt');
            }

            DB::commit();
            return $this->responseSuccess();
        }catch (\Exception $exception) {
            DB::rollBack();
            Log::info($exception);
        }
    }

    public function show(Request $request, $id) {
        $tp_delivery = TanPhatDelivery::query()
            ->with(['vehicles.payloads', 'vehicles.payloads'])
            ->where('company_id', auth()->user()->info->company_id)->first();

        $movingNorm = MovingNorm::query()->where('company_id', auth()->user()->info->company_id)->first();

        $movingNormRoads = MovingNormRoad::query()->with('transport_types')
            ->where('parent_id', $movingNorm->id)->get();

        $movingNormRoads = $movingNormRoads->map(function ($item) {
            $item->details = $item->transport_types;
            return $item;
        });

        $assignRequest = AssignBusiness::query()->with([
            'otherCosts',
            'employees' => function($q) {$q->with(['details', 'employeeAssign.info']);},
            'assignBusinessTasks.wr_assign_task',
            'assignBusinessJobRequests' => function ($q) {
                $q->with(['jobRequest', 'details']);
            },
            'accounting.account',
            'accounting.employee_created.info',
            'accounting.refs',
            'accounting.customer',
            'accounting.employee.info',
            'accounting.product',
            'accounting.department',
            'accounting.obj_department',
            'accounting.obj_part',
            'accounting.work',
            'accounting.cost_debt',
            'accounting.supplier',
            'accounting.contractable',
            'accounting.contractable.customer',
            'accounting.contract_employee_create.info',
        ])->where('id', $id)->get();
        $assignRequest = $assignRequest->map(function ($obj) {
            $obj->contract = [
                'contract_code' => $obj->contract_code,
                'contract_id' => $obj->contract_id,
                'contract_type' => $obj->contract_type,
                'customer_place' => $obj->place ,
                'customer_place_lat' => $obj->place_lat,
                'customer_place_lng' => $obj->place_lng ,
            ];


            $obj->employees->map(function ($emp) {
                $emp->fullname = $emp->employeeAssign->info->fullname;

                if($emp->is_leader) {
                    $emp->isShow = true;
                } else {
                    $emp->isShow = false;
                }

                $emp->details = $emp->details->map(function ($d) {
//                    $d->is_road_enter = (bool) $d->is_road_enter;

                    return $d;
                });

                return $emp;
            });

            $obj->otherCosts = $obj->otherCosts;

            return $obj;

        })->first();

        $assignRequest->places = json_decode($assignRequest->places, true);

        return view('assign.payment_profile.show', compact('tp_delivery', 'movingNormRoads', 'assignRequest'));
    }

    public function edit(Request $request, $id) {
        $tp_delivery = TanPhatDelivery::query()
            ->with(['vehicles.payloads', 'vehicles.payloads'])
            ->where('company_id', auth()->user()->info->company_id)->first();

        $movingNorm = MovingNorm::query()->where('company_id', auth()->user()->info->company_id)->first();

        $movingNormRoads = MovingNormRoad::query()->with('transport_types')
            ->where('parent_id', $movingNorm->id)->get();

        $movingNormRoads = $movingNormRoads->map(function ($item) {
            $item->details = $item->transport_types;
            return $item;
        });

        $assignRequest = AssignBusiness::query()->with([
            'otherCosts',
            'employees' => function($q) {$q->with(['details', 'employeeAssign.info']);},
            'assignBusinessTasks.wr_assign_task',
            'assignBusinessJobRequests' => function ($q) {
                $q->with(['jobRequest', 'details']);
            },
        ])->where('id', $id)->get();
        $assignRequest = $assignRequest->map(function ($obj) {
            $obj->contract = [
                'contract_code' => $obj->contract_code,
                'contract_id' => $obj->contract_id,
                'contract_type' => $obj->contract_type,
                'customer_place' => $obj->place ,
                'customer_place_lat' => $obj->place_lat,
                'customer_place_lng' => $obj->place_lng ,
            ];


            $obj->employees->map(function ($emp) {
                $emp->fullname = $emp->employeeAssign->info->fullname;

                if($emp->is_leader) {
                    $emp->isShow = true;
                } else {
                    $emp->isShow = false;
                }

                $emp->details = $emp->details->map(function ($d) {
//                    $d->is_road_enter = (bool) $d->is_road_enter;

                    return $d;
                });

                return $emp;
            });

            $obj->otherCosts = $obj->otherCosts;

            return $obj;

        })->first();

        $assignRequest->places = json_decode($assignRequest->places, true);

        return view('assign.payment_profile.edit', compact('tp_delivery', 'movingNormRoads', 'assignRequest'));
    }

    public function approved(Request $request, $id) {
        $tp_delivery = TanPhatDelivery::query()
            ->with(['vehicles.payloads', 'vehicles.payloads'])
            ->where('company_id', auth()->user()->info->company_id)->first();

        $movingNorm = MovingNorm::query()->where('company_id', auth()->user()->info->company_id)->first();

        $movingNormRoads = MovingNormRoad::query()->with('transport_types')
            ->where('parent_id', $movingNorm->id)->get();

        $movingNormRoads = $movingNormRoads->map(function ($item) {
            $item->details = $item->transport_types;
            return $item;
        });

        $assignRequest = AssignBusiness::query()->with([
            'otherCosts',
            'employees' => function($q) {$q->with(['details', 'employeeAssign.info']);},
            'assignBusinessTasks.wr_assign_task',
            'assignBusinessJobRequests' => function ($q) {
                $q->with(['jobRequest', 'details']);
            },
        ])->where('id', $id)->get();
        $assignRequest = $assignRequest->map(function ($obj) {
            $obj->contract = [
                'contract_code' => $obj->contract_code,
                'contract_id' => $obj->contract_id,
                'contract_type' => $obj->contract_type,
                'customer_place' => $obj->place ,
                'customer_place_lat' => $obj->place_lat,
                'customer_place_lng' => $obj->place_lng ,
            ];


            $obj->employees->map(function ($emp) {
                $emp->fullname = $emp->employeeAssign->info->fullname;

                if($emp->is_leader) {
                    $emp->isShow = true;
                } else {
                    $emp->isShow = false;
                }

                $emp->details = $emp->details->map(function ($d) {
//                    $d->is_road_enter = (bool) $d->is_road_enter;

                    return $d;
                });

                return $emp;
            });

            $obj->otherCosts = $obj->otherCosts;

            return $obj;

        })->first();

        $assignRequest->places = json_decode($assignRequest->places, true);

        return view('assign.payment_profile.approved', compact('tp_delivery', 'movingNormRoads', 'assignRequest'));
    }

    public function update(PaymentProfileStoreRequest $request, $id) {
        DB::beginTransaction();
        try {
            $assignBusiness = AssignBusiness::query()->find($id);
            $assignBusiness->type = AssignBusiness::HO_SO_THANH_TOAN;
            $assignBusiness->business_type = $request->business_type;
            $assignBusiness->jobassign_type = $request->jobassign_type;
            $assignBusiness->status = $request->status;
            $assignBusiness->is_contractor = $request->is_contractor;
            $assignBusiness->customer_name = $request->customer_name;
            $assignBusiness->customer_code = $request->customer_code;
            $assignBusiness->customer_id = $request->customer_id;
            $assignBusiness->contract_id = $request->contract_id;
            $assignBusiness->contract_code = $request->contract_code;
            $assignBusiness->contract_type = $request->contract_type;
            $assignBusiness->job_note = $request->job_note;
            $assignBusiness->from_time = $request->from_time;
            $assignBusiness->to_time = $request->to_time;
            $assignBusiness->time_to_go = $request->time_to_go;
            $assignBusiness->timekeeping_begin_day = $request->timekeeping_begin_day;
            $assignBusiness->full_timekeeper = $request->full_timekeeper;
            $assignBusiness->fixed_position = $request->fixed_position;
            $assignBusiness->place = $request->place;
            $assignBusiness->start_at = $request->start_at;
            $assignBusiness->end_at = $request->end_at;
            $assignBusiness->has_time_check_in = $request->has_time_check_in;
            $assignBusiness->has_time_check_out = $request->has_time_check_out;
            $assignBusiness->toll_cost = $request->toll_cost;
            $assignBusiness->business_regulation_cost = $request->business_regulation_cost;
            $assignBusiness->business_max_day = $request->business_max_day;
            $assignBusiness->business_cost = $request->business_cost;
            $assignBusiness->approved_business_cost = $request->approved_business_cost;
            $assignBusiness->number_night = $request->number_night;
            $assignBusiness->has_invoice_stay = $request->has_invoice_stay;
            $assignBusiness->cost_regulation_stay = $request->cost_regulation_stay;
            $assignBusiness->cost_stay = $request->cost_stay;

            // nếu tick khoán công thác thì không tính công tác phí và lưu trú - chỉ tính chi phí đi đường + chi phí khác
            // còn nếu không tick thì tính công tác phí và lưu trú - không tính chi phí đi đường + chi phí khác
            if($assignBusiness->business_type == 2) {
                if(! $request->is_contractor) {
                    $assignBusiness->total_cost_business = $request->total_cost_business;
                    $assignBusiness->reality_total_cost_business = $request->reality_total_cost_business;
                    $assignBusiness->total_cost_stay = $request->total_cost_stay;
                    $assignBusiness->reality_total_cost_stay = $request->reality_total_cost_stay;

                    $assignBusiness->total_cost_trip = 0;
                    $assignBusiness->reality_total_cost_trip = 0;
                    $assignBusiness->total_cost_other = 0;
                    $assignBusiness->reality_total_cost_other = 0;
                } else {
                    $assignBusiness->total_cost_trip = $request->total_cost_trip;
                    $assignBusiness->reality_total_cost_trip = $request->reality_total_cost_trip;
                    $assignBusiness->total_cost_other = $request->total_cost_other;
                    $assignBusiness->reality_total_cost_other = $request->reality_total_cost_other;

                    $assignBusiness->total_cost_business = 0;
                    $assignBusiness->reality_total_cost_business = 0;
                    $assignBusiness->total_cost_stay = 0;
                    $assignBusiness->reality_total_cost_stay = 0;
                }

            } else {
                $assignBusiness->total_cost_business = $request->total_cost_business;
                $assignBusiness->reality_total_cost_business = $request->reality_total_cost_business;
                $assignBusiness->total_cost_stay = $request->total_cost_stay;
                $assignBusiness->reality_total_cost_stay = $request->reality_total_cost_stay;

                $assignBusiness->total_cost_trip = $request->total_cost_trip;
                $assignBusiness->reality_total_cost_trip = $request->reality_total_cost_trip;
                $assignBusiness->total_cost_other = $request->total_cost_other;
                $assignBusiness->reality_total_cost_other = $request->reality_total_cost_other;
            }



            $assignBusiness->save();
            $assignBusiness->code = "HSTT.".generateCode(5, $assignBusiness->id);

            $assignBusiness->syncEmployee($request->employees);
            if(!empty($request->other_costs)) {
                $assignBusiness->syncOtherCost($request->other_costs);
            }

            if(!empty($request->assign_business_tasks)) {
                $assignBusiness->syncWrAssignTask($request->assign_business_tasks);
            }

            if(!empty($request->assign_business_job_requests)) {
                $assignBusiness->syncJobRequest($request->assign_business_job_requests);
            }

            if ($request->addition_toll_cost_attachment) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->addition_toll_cost_attachment, 'payment_profile');
                $assignBusiness->toll_cost_attachments = join(', ', $results);
            }

            if ($request->cost_stay_attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->cost_stay_attachments, 'payment_profile');
                $assignBusiness->cost_stay_attachments = join(', ', $results);
            }

            $assignBusiness->save();

            // gửi thông báo có hồ sơ cần duyệt
            if ($assignBusiness->status == AssignBusiness::CHO_DUYET) {
                $url = route('payment-profile.approved', $assignBusiness->id);
                NotificationHelper::sendNotifyWithPermission('Duyệt hồ sơ thanh toán phiếu công tác', $url, 'Bạn có 1 hồ sơ thanh toán phiếu công tác cần duyệt');
            }

            DB::commit();
            return $this->responseSuccess();
        }catch (\Exception $exception) {
            DB::rollBack();
            Log::info($exception);
        }
    }

    public function submitApproved(PaymentProfileStoreRequest $request, $id) {
        DB::beginTransaction();
        try {
            $assignBusiness = AssignBusiness::query()->find($id);
            $assignBusiness->type = AssignBusiness::HO_SO_THANH_TOAN;
            $assignBusiness->status = $request->status;
            $assignBusiness->business_type = $request->business_type;
            $assignBusiness->jobassign_type = $request->jobassign_type;
            $assignBusiness->is_contractor = $request->is_contractor;
            $assignBusiness->customer_name = $request->customer_name;
            $assignBusiness->customer_code = $request->customer_code;
            $assignBusiness->customer_id = $request->customer_id;
            $assignBusiness->contract_id = $request->contract_id;
            $assignBusiness->contract_code = $request->contract_code;
            $assignBusiness->contract_type = $request->contract_type;
            $assignBusiness->job_note = $request->job_note;
            $assignBusiness->from_time = $request->from_time;
            $assignBusiness->to_time = $request->to_time;
            $assignBusiness->time_to_go = $request->time_to_go;
            $assignBusiness->timekeeping_begin_day = $request->timekeeping_begin_day;
            $assignBusiness->full_timekeeper = $request->full_timekeeper;
            $assignBusiness->fixed_position = $request->fixed_position;
            $assignBusiness->place = $request->place;
            $assignBusiness->start_at = $request->start_at;
            $assignBusiness->end_at = $request->end_at;
            $assignBusiness->has_time_check_in = $request->has_time_check_in;
            $assignBusiness->has_time_check_out = $request->has_time_check_out;
            $assignBusiness->toll_cost = $request->toll_cost;
            $assignBusiness->business_regulation_cost = $request->business_regulation_cost;
            $assignBusiness->business_max_day = $request->business_max_day;
            $assignBusiness->business_cost = $request->business_cost;
            $assignBusiness->approved_business_cost = $request->approved_business_cost;
            $assignBusiness->number_night = $request->number_night;
            $assignBusiness->has_invoice_stay = $request->has_invoice_stay;
            $assignBusiness->cost_regulation_stay = $request->cost_regulation_stay;
            $assignBusiness->cost_stay = $request->cost_stay;
            $assignBusiness->approved_cost_stay = $request->approved_cost_stay;

            // nếu tick khoán công thác thì không tính công tác phí và lưu trú - chỉ tính chi phí đi đường + chi phí khác
            // còn nếu không tick thì tính công tác phí và lưu trú - không tính chi phí đi đường + chi phí khác

            if($assignBusiness->business_type == 2) {
                if(! $request->is_contractor) {
                    $assignBusiness->total_cost_business = $request->total_cost_business;
                    $assignBusiness->reality_total_cost_business = $request->reality_total_cost_business;
                    $assignBusiness->approved_total_cost_business = $request->approved_total_cost_business;
                    $assignBusiness->total_cost_stay = $request->total_cost_stay;
                    $assignBusiness->reality_total_cost_stay = $request->reality_total_cost_stay;
                    $assignBusiness->approved_total_cost_stay = $request->approved_total_cost_stay;

                    $assignBusiness->total_cost_trip = 0;
                    $assignBusiness->reality_total_cost_trip = 0;
                    $assignBusiness->approved_total_cost_trip = 0;
                    $assignBusiness->total_cost_other = 0;
                    $assignBusiness->reality_total_cost_other = 0;
                    $assignBusiness->approved_total_cost_other = 0;
                } else {
                    $assignBusiness->total_cost_trip = $request->total_cost_trip;
                    $assignBusiness->reality_total_cost_trip = $request->reality_total_cost_trip;
                    $assignBusiness->approved_total_cost_trip = $request->approved_total_cost_trip;
                    $assignBusiness->total_cost_other = $request->total_cost_other;
                    $assignBusiness->reality_total_cost_other = $request->reality_total_cost_other;
                    $assignBusiness->approved_total_cost_other = $request->approved_total_cost_other;

                    $assignBusiness->total_cost_business = 0;
                    $assignBusiness->reality_total_cost_business = 0;
                    $assignBusiness->approved_total_cost_business = 0;
                    $assignBusiness->total_cost_stay = 0;
                    $assignBusiness->reality_total_cost_stay = 0;
                    $assignBusiness->approved_total_cost_stay = 0;
                }
            } else {
                $assignBusiness->total_cost_business = $request->total_cost_business;
                $assignBusiness->reality_total_cost_business = $request->reality_total_cost_business;
                $assignBusiness->approved_total_cost_business = $request->approved_total_cost_business;
                $assignBusiness->total_cost_stay = $request->total_cost_stay;
                $assignBusiness->reality_total_cost_stay = $request->reality_total_cost_stay;
                $assignBusiness->approved_total_cost_stay = $request->approved_total_cost_stay;


                $assignBusiness->total_cost_trip = $request->total_cost_trip;
                $assignBusiness->reality_total_cost_trip = $request->reality_total_cost_trip;
                $assignBusiness->approved_total_cost_trip = $request->approved_total_cost_trip;
                $assignBusiness->total_cost_other = $request->total_cost_other;
                $assignBusiness->reality_total_cost_other = $request->reality_total_cost_other;
                $assignBusiness->approved_total_cost_other = $request->approved_total_cost_other;
            }



            $assignBusiness->save();

            $assignBusiness->syncEmployee($request->employees);

            if(!empty($request->other_costs)) {
                $assignBusiness->syncOtherCost($request->other_costs);
            }

            if(!empty($request->assign_business_tasks)) {
                $assignBusiness->syncWrAssignTask($request->assign_business_tasks);
            }

            if(!empty($request->assign_business_job_requests)) {
                $assignBusiness->syncJobRequest($request->assign_business_job_requests);
            }

            if ($request->addition_toll_cost_attachment) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->addition_toll_cost_attachment, 'payment_profile');
                $assignBusiness->toll_cost_attachments = join(', ', $results);
            }

            if ($request->cost_stay_attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->cost_stay_attachments, 'payment_profile');
                $assignBusiness->cost_stay_attachments = join(', ', $results);
            }

            $assignBusiness->save();

            // hạch toán
            $cost_debts = CostDebt::getByCode();


            // phiếu công tác khác
            if($request->status == AssignBusiness::DA_DUYET && $assignBusiness->business_type == 2) {
                if($assignBusiness->contract_type == 'firm_contract') {
                    $contractable = FirmContract::query()->find($assignBusiness->contract_id);
                } else {
                    $contractable = WrServiceContract::query()->find($assignBusiness->contract_id);
                }

                $accounts = [];
                // ht công tác phí
                AccountDetail::createDataSaveDept($accounts, 6428, $assignBusiness->approved_total_cost_business, AccountDetail::TYPE_DEPT, [33881], [
                    'group' => 1,
                    CostDebt::class => $cost_debts['CPCT'] ?? 0,
                    'contractable_id' => $contractable->id,
                    'contractable_type' => get_class($contractable),
                ]);

                AccountDetail::createDataSaveDept($accounts, 33881, ($assignBusiness->approved_total_cost_business), AccountDetail::TYPE_HAS, [6428], ['group' => 1,
                ]);

                // ht chi phí đi đường
                AccountDetail::createDataSaveDept($accounts, 6427, $assignBusiness->approved_total_cost_trip, AccountDetail::TYPE_DEPT, [33881], [
                    'group' => 2,
                    CostDebt::class => $cost_debts['CPCT'] ?? 0,
                    'contractable_id' => $contractable->id,
                    'contractable_type' => get_class($contractable),
                ]);

                AccountDetail::createDataSaveDept($accounts, 33881, ($assignBusiness->approved_total_cost_trip), AccountDetail::TYPE_HAS, [6427], ['group' => 2,
                ]);

                // ht chi phí lưu trú
                AccountDetail::createDataSaveDept($accounts, 6427, $assignBusiness->approved_total_cost_stay, AccountDetail::TYPE_DEPT, [33881], [
                    'group' => 3,
                    CostDebt::class => $cost_debts['CPCT'] ?? 0,
                    'contractable_id' => $contractable->id,
                    'contractable_type' => get_class($contractable),
                ]);

                AccountDetail::createDataSaveDept($accounts, 33881, ($assignBusiness->approved_total_cost_stay), AccountDetail::TYPE_HAS, [6427], ['group' => 3,
                ]);

                // ht chi phí khác
                AccountDetail::createDataSaveDept($accounts, 6428, $assignBusiness->approved_total_cost_other, AccountDetail::TYPE_DEPT, [33881], [
                    'group' => 4,
                    CostDebt::class => $cost_debts['CPCT'] ?? 0,
                    'contractable_id' => $contractable->id,
                    'contractable_type' => get_class($contractable),
                ]);

                AccountDetail::createDataSaveDept($accounts, 33881, ($assignBusiness->approved_total_cost_other), AccountDetail::TYPE_HAS, [6428], ['group' => 4,
                ]);


                AccountDetail::saveAccountDetail($accounts, $assignBusiness->id, AssignBusiness::class);

            }

            // phiếu công tác kỹ thuật
            if($request->status == AssignBusiness::DA_DUYET && $assignBusiness->business_type == 1) {
                $accounts = [];
                $accounts_dept = [];
                // tổng định mức công khoán cac phieu giao việc
                $total_sum_amount_rate_effort = $assignBusiness->assignBusinessTasks->sum(function ($businessTask) {
                    return $businessTask->wr_assign_task->sum_amount_rate_effort;
                });

                // tổng tiền xăng duyệt
                $sum_approved_total_price_fuel = 0;
                // tổng giá vé duyệt
                $sum_reality_ticket_price = 0;

                foreach ($request->employees as $employee) {
                  foreach ($employee['details'] as $detail) {
                      $sum_approved_total_price_fuel += $detail['approved_total_price_fuel'];
                      $sum_reality_ticket_price += $detail['approved_ticket_price'];
                  }
                }

                // ht công tác phí
                foreach ($assignBusiness->assignBusinessTasks as $businessTask) {
                    // nếu phieu giao viec có hợp đồng ht vào tài khoản 6418. ngược lại ht vào 6428

                    // công tác phí
                    $value_business_cost = $assignBusiness->approved_business_cost / $total_sum_amount_rate_effort * $businessTask->wr_assign_task->sum_amount_rate_effort;

                    // đi đường
                    $value_trip_cost = ($sum_approved_total_price_fuel + $sum_reality_ticket_price) / $total_sum_amount_rate_effort * $businessTask->wr_assign_task->sum_amount_rate_effort;

                    // lưu trú
                    $value_stay_cost = $assignBusiness->approved_cost_stay / $total_sum_amount_rate_effort * $businessTask->wr_assign_task->sum_amount_rate_effort;

                    // chi phi khac
                    $value_other_cost = $assignBusiness->approved_total_cost_other / $total_sum_amount_rate_effort * $businessTask->wr_assign_task->sum_amount_rate_effort;

                    // th ko có hợp đồng
                    if($businessTask->wr_assign_task->type == WrAssignTask::GIAO_VIEC_KHAC && !$businessTask->wr_assign_task->wr_service_contract_id) {
                        $account_number = 6428;
                        $contractable = null;
                    } else {
                        $account_number = 6418;
                        $contractable = $businessTask->wr_assign_task->wr_service_contract;
                    }

                    $accounts_dept[] = $account_number;

                    // cong tac phi
                    AccountDetail::createDataSaveDept($accounts, $account_number, $value_business_cost, AccountDetail::TYPE_DEPT, [33881], [
                        'group' => 1,
//                        CostDebt::class => $cost_debts['CPCT'] ?? 0,
                        'contractable_id' => $contractable ? $contractable->id : null,
                        'contractable_type' => $contractable ? get_class($contractable) : null,
                    ]);

                    // di duong
                    AccountDetail::createDataSaveDept($accounts, $account_number, $value_trip_cost, AccountDetail::TYPE_DEPT, [33881], [
                        'group' => 2,
//                        CostDebt::class => $cost_debts['CPCT'] ?? 0,
                        'contractable_id' => $contractable ? $contractable->id : null,
                        'contractable_type' => $contractable ? get_class($contractable) : null,
                    ]);

                    // luu tru
                    AccountDetail::createDataSaveDept($accounts, $account_number, $value_stay_cost, AccountDetail::TYPE_DEPT, [33881], [
                        'group' => 3,
//                        CostDebt::class => $cost_debts['CPCT'] ?? 0,
                        'contractable_id' => $contractable ? $contractable->id : null,
                        'contractable_type' => $contractable ? get_class($contractable) : null,
                    ]);

                    // chi phi khac
                    AccountDetail::createDataSaveDept($accounts, $account_number, $value_other_cost, AccountDetail::TYPE_DEPT, [33881], [
                        'group' => 4,
//                        CostDebt::class => $cost_debts['CPCT'] ?? 0,
                        'contractable_id' => $contractable ? $contractable->id : null,
                        'contractable_type' => $contractable ? get_class($contractable) : null,
                    ]);

                }

                // công tác phi
                AccountDetail::createDataSaveDept($accounts, 33881, ($assignBusiness->approved_business_cost), AccountDetail::TYPE_HAS, array_unique($accounts_dept), ['group' => 1]);

                // đi đường
                AccountDetail::createDataSaveDept($accounts, 33881, ($sum_approved_total_price_fuel + $sum_reality_ticket_price), AccountDetail::TYPE_HAS, array_unique($accounts_dept), ['group' => 2]);


                // luu tru
                AccountDetail::createDataSaveDept($accounts, 33881, ($assignBusiness->approved_cost_stay), AccountDetail::TYPE_HAS, array_unique($accounts_dept), ['group' => 3]);

                // chi phi khac
                AccountDetail::createDataSaveDept($accounts, 33881, ($assignBusiness->approved_total_cost_other), AccountDetail::TYPE_HAS, array_unique($accounts_dept), ['group' => 4]);


                AccountDetail::saveAccountDetail($accounts, $assignBusiness->id, AssignBusiness::class);

            }

            DB::commit();
            return $this->responseSuccess();
        }catch (\Exception $exception) {
            DB::rollBack();
            dd($exception);
        }
    }

}
