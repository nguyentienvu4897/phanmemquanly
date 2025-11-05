<?php

namespace App\Http\Controllers\Tech;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Model\Tech\InstallSummary as ThisModel;
use App\Model\Tech\InstallSummaryHasInstallPlan;
use App\Model\Tech\InstallPlan;
use App\Model\Tech\MovingNorm;
use App\Model\Warehouse\ProductExportRequest;
use App\Http\Requests\Tech\CreateInstallSummaryRequest;
use App\Http\Requests\Tech\UpdateInstallSummaryRequest;
use App\Http\Requests\Tech\UpdateEmployeesInstallSummaryRequest;
use App\Http\Traits\ResponseTrait;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Validator;
use DB;
use \stdClass;
use Response;
use \Carbon\Carbon;

class InstallSummaryController extends Controller
{
    use ResponseTrait;

    protected $view = 'tech.install_summaries';
    protected $route = 'InstallSummary';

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
            ->editColumn('install_plans', function ($object) {
                $result = '';
                foreach ($object->install_plans as $p) {
                    $result .= '<a class="btn btn-primary px-2 py-1 mr-1 mb-1" href="'.route('InstallPlan.show', $p->id).'">'.$p->code.'</a>';
                }
                return $result;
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
            ->editColumn('contract_code', function ($object) {
                return $object->req_contract ? $object->req_contract->code : '';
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
				if ($object->canAdvance()) {
                    $result = $result.' <a href="'.route('InstallAdvance.create').'?install_summary_id='.$object->id.'" class="dropdown-item" title="Đề nghị tạm ứng chi phí"><i class="fa fa-angle-right"></i> Đề nghị tạm ứng chi phí</a>';
                }
				if ($object->canPaymentRequest()) {
                    $result = $result.' <a href="'.route('InstallPaymentRequest.create').'?install_summary_id='.$object->id.'" class="dropdown-item" title="Đề nghị thanh toán"><i class="fa fa-angle-right"></i> Đề nghị thanh toán</a>';
                }
                // $result = $result.' <a href="'.route($this->route.'.print', $object->id).'" class="dropdown-item" title="In"><i class="fa fa-angle-right"></i> In</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action', 'install_plans'])
            ->addIndexColumn()
            ->make(true);
    }

    public function store(CreateInstallSummaryRequest $request) {

        $plan_valid = $this->validatePlans($request->install_plan_ids);
        if (!$plan_valid->success) {
            return $this->responseErrors($plan_valid->message);
        }

        DB::beginTransaction();
        try {
            $plan = InstallPlan::find($request->install_plan_ids[0]);
			$moving_norm = MovingNorm::where('company_id', Auth::user()->info->company_id)->first();
            $object = new ThisModel();
            $object->code = randomString(10);

            $object->status = $request->status;
            $object->start_date = $request->start_date;
            $object->end_date = $request->end_date;
            $object->contract_id = $plan->contract_id;
            $object->service_contract_id = $plan->service_contract_id;
            $object->customer_id = $plan->customer_id;
            $object->employee_id = $object->req_contract->created_by;
            $object->department_id = $object->req_contract->employee_create->info->department_id;
            $object->company_id = $object->req_contract->employee_create->info->company_id;
			$object->moving_coefficient = $moving_norm ? $moving_norm->coefficient : 0;
            $object->save();

            $object->generateCode();

            $object->managers()->sync($request->managers);
            $object->syncPlans($request->install_plan_ids);
            $object->syncMembers($request->members);
            $object->syncEmployees($request->employees);
            $object->syncProducts($request->products);
            $object->syncInstallAccessories($request->install_accessories);
            $object->syncOtherCosts($request->other_costs);
			$object->syncStays($request->stays);
			$object->syncIncurredWorks($request->incurred_works);

            DB::commit();

            if ($object->status == ThisModel::DA_DUYET) {
                return $this->responseSuccess([], "Tổng hợp đã được duyệt");
            } else if ($object->status == ThisModel::DANG_TAO) {
                return $this->responseSuccess([], "Tổng hợp đã được lưu. Bạn cần duyệt trước khi thanh toán");
            }

        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function update(UpdateInstallSummaryRequest $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors("Không đủ quyền");
        }

        $plan_valid = $this->validatePlans($request->install_plan_ids, $id);
        if (!$plan_valid->success) {
            return $this->responseErrors($plan_valid->message);
        }

		if ($request->status == 2) {
			$advance_valid = $object->checkAdvance();
			if (!$advance_valid->success) {
				return $this->responseErrors($plan_valid->message);
			}
		}

        DB::beginTransaction();
        try {
            $plan = InstallPlan::find($request->install_plan_ids[0]);
			$moving_norm = MovingNorm::where('company_id', Auth::user()->info->company_id)->first();

            $object->status = $request->status;
            $object->start_date = $request->start_date;
            $object->end_date = $request->end_date;
            $object->contract_id = $plan->contract_id;
            $object->service_contract_id = $plan->service_contract_id;
            $object->customer_id = $plan->customer_id;
            $object->employee_id = $object->req_contract->created_by;
            $object->department_id = $object->req_contract->employee_create->info->department_id;
            $object->company_id = $object->req_contract->employee_create->info->company_id;
			$object->moving_coefficient = $moving_norm ? $moving_norm->coefficient : 0;
            $object->save();

            $object->managers()->sync($request->managers);
            $object->syncPlans($request->install_plan_ids);
            $object->syncMembers($request->members);
            $object->syncEmployees($request->employees);
            $object->syncProducts($request->products);
            $object->syncInstallAccessories($request->install_accessories);
            $object->syncOtherCosts($request->other_costs);
			$object->syncStays($request->stays);
			$object->syncIncurredWorks($request->incurred_works);

            DB::commit();

            if ($object->status == ThisModel::DA_DUYET) {
                return $this->responseSuccess([], "Tổng hợp đã được duyệt");
            } else if ($object->status == ThisModel::DANG_TAO) {
                return $this->responseSuccess([], "Tổng hợp đã được lưu. Bạn cần duyệt trước khi thanh toán");
            }

        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function updateEmployees(UpdateEmployeesInstallSummaryRequest $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canUpdateEmployees()) {
            return $this->responseErrors("Không đủ quyền");
        }

        DB::beginTransaction();
        try {
            $object->syncEmployees($request->employees);

            DB::commit();

            return $this->responseSuccess([], "Thao tác thành công");

        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

	public function getDataForAdvance($id) {
		$object = ThisModel::findOrFail($id);
		if (!$object->canAdvance()) return errorResponse("Không có quyền");
		return successResponse("", ThisModel::getDataForAdvance($id));
	}

	public function getDataForPaymentRequest($id) {
		$object = ThisModel::findOrFail($id);
		if (!$object->canPaymentRequest()) return errorResponse("Không có quyền");
		return successResponse("", ThisModel::getDataForPaymentRequest($id));
	}

    private function validatePlans($plans, $id = null) {
        $json = new stdClass();
        foreach ($plans as $p) {
            $summary_plan = InstallSummaryHasInstallPlan::where('install_plan_id', $p)
                ->where('install_summary_id', '!=', $id)
                ->first();
            $plan = InstallPlan::find($p);
            if ($summary_plan || (!$id && !$plan->canSummary())) {
                $json->success = false;
                $json->message = "Lịch ".$plan->code." không hợp lệ!";
                return $json;
            }
        }
        $json->success = true;
        return $json;
    }
}
