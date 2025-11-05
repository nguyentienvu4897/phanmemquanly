<?php

namespace App\Http\Controllers\Assign;
use App\Employee;
use App\Helpers\CmcS3Helper;
use App\Http\Traits\ResponseTrait;
use App\Model\Assign\AssignBusiness;
use App\Model\Common\EmployeeInfo;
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

class AssignBusinessController extends Controller
{
    use ResponseTrait;

    public function index(Request $request) {
        return view('assign.assign_business.index');
    }

    public function searchData(Request $request) {
        $data = AssignBusiness::searchByFilter($request);

        return Datatables::of($data)
            ->editColumn('created_at', function ($object) {
                if ($object->created_at) {
                    return $object->created_at->format("d/m/Y - H:i");
                } else {
                    return '';
                }
            })
            ->editColumn('code', function ($object) {
                return '<a href="'.route('assign-business.show', $object->id).'" title="Xem">' . $object->code . '</a>';
            })
            ->editColumn('business_type', function ($object) {
                if($object->business_type == 1) return 'Phiếu công tác kỹ thuật';
                return 'Phiếu công tác khác';
            })
            ->addColumn('leader', function ($object) {
                $leader = $object->employees()->where('is_leader', 1)->first();
                if($leader) {
                    $employee = Employee::query()->find($leader->employee_id);
                    $info = EmployeeInfo::query()->find($employee->employee_info_id);

                    if($info) return $info->fullname;
                }

                return '';
            })
            ->addColumn('customer', function ($object) {
                return $object->customer_code . ' - ' . $object->customer_name;
            })
            ->editColumn('status', function ($object) {
                if($object->status == 1) return '<span class="bg-danger status-span">Đang tạo</span>';
                if($object->status == 2) return '<span class="bg-warning status-span">Chờ duyệt</span>';
                if($object->status == 3) return '<span class="bg-success status-span">Đã duyệt</span>';
                if($object->status == 4) return '<span class="bg-success status-span">Đã lập phiếu công tác</span>';
                if($object->status == 5) return '<span class="bg-success status-span">Đã lập hồ sơ thanh toán</span>';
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

                if($object->canCreatePaymentProfile()) {
                    $result = $result. ' <a href="'.route('payment-profile.create').'?assign_business_id='.$object->id.'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Tạo hồ sơ thanh toán</a>';
                }

                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action', 'delivery_trip_id'])
            ->addIndexColumn()
            ->make(true);
    }

    public function show($id) {
        $assignBusiness = AssignBusiness::query()->with([
            'otherCosts',
            'employees' => function($q) {$q->with(['details', 'employeeAssign.info']);},
            'assignBusinessTasks.wr_assign_task',
            'assignBusinessJobRequests' => function ($q) {
                $q->with(['jobRequest', 'details']);
            },
        ])->where('id', $id)->first();

        $assignBusiness->assignBusinessTasks = $assignBusiness->assignBusinessTasks->map(function ($assignTask) {
            $places = json_decode($assignTask->places, true);
            $str_places = '';
            foreach ($places as $place) {
                $str_places .= $place['place'] .'<br>';
            }

            $assignTask->places = $str_places;

            return $assignTask;
        });

        $assignBusiness->places = json_decode($assignBusiness->places, true);

        // định mức công khoán
        $total_word_stand = 0;
        // định mức công đi đường
//        $total_road_travel_allowance = 0;

        foreach ($assignBusiness->assignBusinessTasks as $assignBusinessTask) {
            if($assignBusinessTask->word_stand) {
                $total_word_stand += $assignBusinessTask->wr_assign_task->sum_amount_rate_effort;
            }
        }

//        foreach ($assignBusiness->employees as $employee) {
//            foreach($employee->details as $detail) {
//                if($detail->road_travel_allowance) {
//                    $total_road_travel_allowance += $detail->road_travel_allowance;
//
//                }
//            }
//        }

        $assignBusiness->total_word_stand = $total_word_stand;
//        $assignBusiness->total_road_travel_allowance = $total_road_travel_allowance;

        return view('assign.assign_business.show', compact('assignBusiness'));
    }

    public function getData($id) {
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

                    return $d;
                });

                return $emp;
            });

            $obj->otherCosts = $obj->otherCosts;

            return $obj;

        })->first();

        $assignRequest->places = json_decode($assignRequest->places, true);

        return $this->responseSuccess($assignRequest);
    }

}
