<?php

namespace App\Http\Controllers\Tech;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Model\Tech\InstallPlan as ThisModel;
use App\Model\Tech\InstallRequest;
use App\Model\Warehouse\ProductExportRequest;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Validator;
use DB;
use \stdClass;
use Response;
use \Carbon\Carbon;

class InstallPlanController extends Controller
{
    protected $view = 'tech.install_plans';
    protected $route = 'InstallPlan';

    public function create(Request $request) {
        return view($this->view.'.create');
    }

    public function edit(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $data = ThisModel::getDataForEdit($id);
        return view($this->view.'.edit', compact(['object', 'data']));
    }

    public function show(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        return view($this->view.'.show', compact(['object', 'data']));
    }

    public function index() {
        return view($this->view.'.index');
    }

    public function forTech() {
        return view($this->view.'.forTech');
    }

    public function all() {
        return view($this->view.'.all');
    }

    // Hàm phân trang, search cho datatable
	public function searchData(Request $request)
	{
		$objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="'.route($this->route.'.show', $object->id).'">'.$object->code.'</a>';
            })
            ->editColumn('request_code', function ($object) {
                return '<a href="'.route('InstallRequest.show', $object->install_request_id).'">'.$object->request_code.'</a>';
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('customer', function ($object) {
                return $object->customer ? $object->customer->code.' - '.$object->customer->fullname : '';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format('d/m/Y H:i');
            })
            ->editColumn('approved_time', function ($object) {
                return $object->approved_time ? Carbon::parse($object->approved_time)->format('d/m/Y H:i') : '';
            })
            ->editColumn('contract_code', function ($object) {
                return $object->contract_code ? $object->contract_code : $object->service_contract_code;
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, ThisModel::STATUSES);
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) {
                    $result = $result.' <a href="'.route($this->route.'.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                }
                if ($object->canSummary()) {
                    $result = $result.' <a href="'.route('InstallSummary.create').'?install_plan_id='.$object->id.'" class="dropdown-item" title="Tổng hợp"><i class="fa fa-angle-right"></i> Tổng hợp</a>';
                }
                if ($object->canCancel()) {
                    $result = $result.' <a href="'.route($this->route.'.cancel', $object->id).'" class="dropdown-item confirm" title="Hủy"><i class="fa fa-angle-right"></i> Hủy</a>';
                }
                // $result = $result.' <a href="'.route($this->route.'.print', $object->id).'" class="dropdown-item" title="In"><i class="fa fa-angle-right"></i> In</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action', 'request_code'])
            ->addIndexColumn()
            ->make(true);
    }

    public function store(Request $request) {
        $rule = [
            'install_request_id' => 'required|exists:install_requests,id',
            'support_time' => 'required|date|after_or_equal:today',
            'expect_time' => 'required|date|after_or_equal:today',
            'status' => 'required|in:1,3',
            'employees' => 'nullable|array|min:0',
            'employees.*.employee_id' => 'required|exists:employees,id'
        ];

        $translate = [
        ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo thất bại!";
            return Response::json($json);
        }

        $employee_valid = $this->validateEmployee($request->employees);
        if (!$employee_valid->success) {
            return Response::json($employee_valid);
        }

        $req = InstallRequest::find($request->install_request_id);
        if (!$req->canApprove()) {
            $json->success = false;
            $json->message = "Không thể duyệt yêu cầu này!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $object = new ThisModel();
            $object->code = randomString(10);
            $object->install_request_id = $request->install_request_id;
            $object->status = $request->status;
            $object->support_time = $request->support_time;
            $object->expect_time = $request->expect_time;
            $object->note = $request->note;
            $object->contract_id = $req->contract_id;
            $object->service_contract_id = $req->service_contract_id;
            $object->customer_id = $req->customer_id;
            $object->delivery_place = $req->delivery_place;
            $object->save();

            $object->generateCode();

            $object->syncEmployees($request->employees);

            $req->process($object->status);

            $json->success = true;
            if ($object->status == 1) {
                $json->message = "Lịch đã được duyệt";

                $object->approve();
            } else if ($object->status == 3) {
                $json->message = "Lịch đã được lưu. Bạn cần duyệt để lịch có hiệu lực";
            }

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function update(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) {
            $json->success = false;
            $json->message = "Không đủ quyền";
            return Response::json($json);
        }

        $rule = [
            'support_time' => 'required|date|after_or_equal:today',
            'expect_time' => 'required|date|after_or_equal:today',
            'status' => 'required|in:1,3',
            'employees' => 'nullable|array|min:0',
            'employees.*.employee_id' => 'required|exists:employees,id'
        ];

        $translate = [
        ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );


        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa thất bại!";
            return Response::json($json);
        }

        $employee_valid = $this->validateEmployee($request->employees);
        if (!$employee_valid->success) {
            return Response::json($employee_valid);
        }

        DB::beginTransaction();
        try {
            $object->status = $request->status;
            $object->support_time = $request->support_time;
            $object->expect_time = $request->expect_time;
            $object->note = $request->note;
            $object->save();

            $object->syncEmployees($request->employees);

            $json->success = true;
            if ($object->status == 1) {
                $json->message = "Lịch đã được duyệt";

                $object->approve();
            } else if ($object->status == 3) {
                $json->message = "Lịch đã được lưu. Bạn cần duyệt để lịch có hiệu lực";
            }

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function updateEmployees(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canUpdateEmployees()) {
            $json->success = false;
            $json->message = "Không đủ quyền";
            return Response::json($json);
        }

        $rule = [
            'employees' => 'nullable|array|min:0',
            'employees.*.employee_id' => 'required|exists:employees,id'
        ];

        $translate = [
        ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Cập nhật thất bại!";
            return Response::json($json);
        }

        $employee_valid = $this->validateEmployee($request->employees);
        if (!$employee_valid->success) {
            return Response::json($employee_valid);
        }

        DB::beginTransaction();
        try {

            $object->syncEmployees($request->employees);

            $json->success = true;
            $json->message = "Cập nhật thành công";

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function cancel($id) {
        $object = ThisModel::findOrFail($id);
        if(!$object->canCancel()) {
            $message = array(
                "message" => "Không thể hủy!",
                "alert-type" => "warning"
            );
            return redirect()->route($this->route.'.index')->with($message);
        }

        DB::beginTransaction();
        try {
            $object->cancel();

            $message = array(
                "message" => "Hủy thành công!",
                "alert-type" => "success"
            );

            DB::commit();
            return redirect()->route($this->route.'.index')->with($message);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function print($id) {
        $object = ThisModel::where('id', $id)->firstOrFail();
        if (!$object->canView()) return view('not_found');
        $template = $object->print_template;
        return view('print', compact('template'));
    }

    public function getDataForSummary($id) {
        $json = new stdClass();
        $json->success = true;
        $object = ThisModel::findOrFail($id);
        if (!$object->canSummary()) {
            $json->success = false;
            $json->message = "Không thể chọn phiếu này";
            return Response::json($json);
        }
        $json->success = true;
        $json->data = ThisModel::getDataForSummary($id);
        return Response::json($json);
    }

    public function validateEmployee($employees) {
        $json = new stdClass();
        $json->success = true;
        $has_leader = false;
        if (!$employees || !count($employees)) return $json;
        foreach($employees as $e) {
            if ($e['is_leader'] == 'true') {
                if ($has_leader) {
                    $json->success = false;
                    $json->message = "Không thể chọn nhiều trưởng nhóm";
                    return $json;
                }
                $has_leader = true;
            }
        }
        if (!$has_leader) {
            $json->success = false;
            $json->message = "Chưa có trưởng nhóm";
            return $json;
        }
        return $json;
    }
}
