<?php

namespace App\Http\Controllers\Tech;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Model\Tech\InstallRequest as ThisModel;
use App\Model\Warehouse\ProductExportRequest;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Validator;
use DB;
use \stdClass;
use Response;
use \Carbon\Carbon;

class InstallRequestController extends Controller
{
    protected $view = 'tech.install_requests';
    protected $route = 'InstallRequest';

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

    public function forApprover() {
        return view($this->view.'.forApprover');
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
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('approver', function ($object) {
                return $object->approver ? $object->approver->fullname : '';
            })
            ->editColumn('customer', function ($object) {
                return $object->customer ? $object->customer->code.' - '.$object->customer->fullname : '';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format('d/m/Y H:i');
            })
            ->editColumn('send_time', function ($object) {
                return $object->send_time ? Carbon::parse($object->send_time)->format('d/m/Y H:i') : '';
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
                if ($object->canCancel()) {
                    $result = $result.' <a href="'.route($this->route.'.cancel', $object->id).'" class="dropdown-item confirm" title="Hủy"><i class="fa fa-angle-right"></i> Hủy</a>';
                }
                if ($object->canApprove()) {
                    $result = $result.' <a href="'.route('InstallPlan.create').'?request_id='.$object->id.'" class="dropdown-item" title="Giao lịch"><i class="fa fa-angle-right"></i> Giao lịch</a>';
                }
                $result = $result.' <a href="'.route($this->route.'.print', $object->id).'" class="dropdown-item" title="In"><i class="fa fa-angle-right"></i> In</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function store(Request $request) {
        $rule = [
            'product_export_request_ids' => 'required|array|min:1',
            'product_export_request_ids.*' => 'required|exists:product_export_requests,id',
            'hand_over_date' => 'required|date|after_or_equal:today',
            'work_content' => 'required',
            'status' => 'required|in:2,3'
        ];

        $translate = [];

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

        $req_valid = $this->validateRequest($request->product_export_request_ids);
        if (!$req_valid->success) {
            return Response::json($req_valid);
        }

        DB::beginTransaction();
        try {
            $req = ProductExportRequest::find($request->product_export_request_ids[0]);
            $object = new ThisModel();
            $object->code = randomString(10);
            $object->status = $request->status;
            $object->hand_over_date = $request->hand_over_date;
            $object->work_content = $request->work_content;
            $object->plan = $request->plan;
            $object->note = $request->note;
            $object->delivery_place = $req->delivery_place;
            $object->contract_id = $req->contract_id;
            $object->service_contract_id = $req->service_contract_id;
            $object->customer_id = $req->customer_id;
            $object->department_id = Auth::user()->info->department_id;
            $object->employee_phone = Auth::user()->info->telephone;
            $object->save();

            $object->generateCode();

            $object->syncProductExportRequests($request->product_export_request_ids);

            $json->success = true;
            if ($object->status == 2) {
                $json->message = "Yêu cầu của bạn đã được gửi";

                $object->send();
            } else if ($object->status == 3) {
                $json->message = "Yêu cầu của bạn đã được lưu. Bạn cần gửi để yêu cầu được xử lý";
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
            'product_export_request_ids' => 'required|array|min:1',
            'product_export_request_ids.*' => 'required|exists:product_export_requests,id',
            'hand_over_date' => 'required|date|after_or_equal:today',
            'work_content' => 'required',
            'status' => 'required|in:2,3'
        ];

        $translate = [];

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

        $req_valid = $this->validateRequest($request->product_export_request_ids, $id);
        if (!$req_valid->success) {
            return Response::json($req_valid);
        }

        DB::beginTransaction();
        try {
            $req = ProductExportRequest::find($request->product_export_request_ids[0]);
            $object->status = $request->status;
            $object->hand_over_date = $request->hand_over_date;
            $object->work_content = $request->work_content;
            $object->plan = $request->plan;
            $object->note = $request->note;
            $object->delivery_place = $req->delivery_place;
            $object->contract_id = $req->contract_id;
            $object->service_contract_id = $req->service_contract_id;
            $object->customer_id = $req->customer_id;
            $object->save();

            $object->syncProductExportRequests($request->product_export_request_ids);

            $json->success = true;
            if ($object->status == 2) {
                $json->message = "Yêu cầu của bạn đã được gửi";

                $object->send();
            } else if ($object->status == 3) {
                $json->message = "Yêu cầu của bạn đã được lưu. Bạn cần gửi để yêu cầu được xử lý";
            }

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

    public function getDataForInstallPlan($id) {
        $json = new stdClass();
        $json->success = true;
        $object = ThisModel::findOrFail($id);
        if (!$object->canApprove()) {
            $json->success = false;
            $json->message = "Không thể chọn phiếu này";
            return Response::json($json);
        }
        $json->success = true;
        $json->data = ThisModel::getDataForShow($id);
        return Response::json($json);
    }

    public function validateRequest($requests, $id = null) {
        $json = new stdClass();
        $json->success = true;
        foreach($requests as $req_id) {
            $req = ProductExportRequest::findOrFail($req_id);
            if ($id && $req->install_request_id == $id) continue;
            if (!$req->canInstallRequest()) {
                $json->success = false;
                $json->message = "Phiếu yêu cầu ".$req->code." không hợp lệ";
            }
        }
        return $json;
    }
}
