<?php

namespace App\Http\Controllers\Tech;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Model\Tech\InstallEstimate as ThisModel;
use App\Model\Tech\InstallSummary;
use Validator;
use \stdClass;
use Response;
use Auth;
use Rap2hpoutre\FastExcel\FastExcel;
use PDF;
use App\Model\Common\Company;
use App\Contract;
use App\Http\Controllers\Controller;
use \Carbon\Carbon;
use Illuminate\Database\QueryException;

class InstallEstimateController extends Controller
{
	protected $view = 'tech.install_estimates';
	protected $route = 'InstallEstimate';

    public function index(Request $request)
    {
		$type = $request->type ?: 'index';
        return view($this->view.'.index', compact(['type']));
    }

    public function searchData(Request $request)
    {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
			->editColumn('code', function ($object) {
				return '<a href="'.route($this->route.'.show', $object->id).'">'.$object->code.'</a>';
			})
			->editColumn('req_contract', function ($object) {
				return $object->req_contract->link;
			})
			->editColumn('created_at', function ($object) {
				return Carbon::parse($object->created_at)->format("d/m/Y");
			})
			->editColumn('created_by', function ($object) {
				return $object->employee_create->fullname;
			})
			->editColumn('approver', function ($object) {
				return $object->approver ? $object->approver->fullname : '';
			})
			->editColumn('approved_time', function ($object) {
				if (!$object->approved_time) return '';
				return Carbon::parse($object->approved_time)->format("d/m/Y H:i");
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
				// $result = $result. ' <a href="'.route($this->route.'.print', $object->id).'"  class="dropdown-item" title="In"><i class="fa fa-angle-right"></i> In</a>';
				if ($object->canEdit()) {
					$result = $result. ' <a href="'.route($this->route.'.edit', $object->id).'"  class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
				}
				if ($object->canDelete()) {
					$result = $result. ' <a href="' . route($this->route.'.delete', $object->id) . '" title="Xóa" class="dropdown-item delete"><i class="fa fa-angle-right"></i> Xóa</a>';
				}
				$result = $result. '</div></div>';
				return $result;
			})
			->rawColumns(['code', 'status', 'req_contract', 'action'])
			->addIndexColumn()
			->make(true);
    }

	public function create(Request $request) {
        return view($this->view.'.create', compact([]));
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

    public function store(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
				'contract_id' => 'required|exists:contracts,id',
				'expected_employee_qty' => 'required|numeric|min:0',
				'expected_stay_qty' => 'required|numeric|min:0',
				'stay_price' => 'required|numeric|min:0',
				'living_price' => 'required|numeric|min:0',
				'work_price' => 'required|numeric|min:1',
				'products' => 'required|array|min:1',
				'other_costs' => 'nullable|array|min:0',
				'other_costs.*.name' => 'required',
				'other_costs.*.qty' => 'required|numeric|min:1',
				'other_costs.*.price' => 'required|numeric|min:1',

				'ground_design_time_amount' => 'nullable|numeric|min:0',
				'ground_design_work' => 'required_with:ground_design_time_amount|numeric|min:0',
				'ground_design_employee_qty' => 'required_with:ground_design_time_amount|numeric|min:1',
				'ground_design_moving_price' => 'nullable|numeric|min:0',
				'total_ground_design_work_price' => 'required_with:ground_design_time_amount|numeric|min:0',
				'ground_design_date' => 'required_with:ground_design_time_amount|date',
				'ground_design_complete_date' => 'required_with:ground_design_time_amount|date',
				'ground_design_stay_price' => 'required_with:ground_design_time_amount|numeric|min:0',
				'total_ground_design_stay_price' => 'required_with:ground_design_time_amount|numeric|min:0',
				'ground_design_living_price' => 'required_with:ground_design_time_amount|numeric|min:0',
				'total_ground_design_living_price' => 'required_with:ground_design_time_amount|numeric|min:0',
				'total_ground_design_price' => 'required_with:ground_design_time_amount|numeric|min:0',

				'construction_supervision_time_amount' => 'nullable|numeric|min:0',
				'construction_supervision_work' => 'required_with:ground_design_time_amount|numeric|min:0',
				'construction_supervision_employee_qty' => 'required_with:ground_design_time_amount|numeric|min:1',
				'construction_supervision_moving_price' => 'nullable|numeric|min:0',
				'total_construction_supervision_work_price' => 'required_with:ground_design_time_amount|numeric|min:0',
				'construction_supervision_date' => 'required_with:construction_supervision_time_amount|date',
				'construction_supervision_complete_date' => 'required_with:construction_supervision_time_amount|date',
				'construction_supervision_stay_price' => 'required_with:construction_supervision_time_amount|numeric|min:0',
				'total_construction_supervision_stay_price' => 'required_with:construction_supervision_time_amount|numeric|min:0',
				'construction_supervision_living_price' => 'required_with:construction_supervision_time_amount|numeric|min:0',
				'total_construction_supervision_living_price' => 'required_with:construction_supervision_time_amount|numeric|min:0',
				'total_construction_supervision_price' => 'required_with:construction_supervision_time_amount|numeric|min:0',

				'status' => 'required|in:2,3'
            ]
        );

        if ($validate->fails()) {
            return errorResponse("", $validate->errors());
        }

		if ($request->contract_id) {
			$contract = Contract::find($request->contract_id);
			if (!$contract->canInstallEstimate()) {
				return errorResponse("Hợp đồng không hợp lệ", $validate->errors());
			}
		}

		DB::beginTransaction();
        try {
			$object = new ThisModel();
			$object->code = randomString(10);
			$object->contract_id = $request->contract_id;
			$object->service_contract_id = $request->service_contract_id;
			$object->customer_id = $object->req_contract->customer_id;
			$object->expected_employee_qty = $request->expected_employee_qty;
			$object->expected_stay_qty = $request->expected_stay_qty;
			$object->stay_price = $request->stay_price;
			$object->living_price = $request->living_price;
			$object->work_price = $request->work_price;

			$object->ground_design_time_amount = $request->ground_design_time_amount;
			$object->ground_design_work = $request->ground_design_work;
			$object->ground_design_employee_qty = $request->ground_design_employee_qty;
			$object->ground_design_moving_price = $request->ground_design_moving_price;
			$object->total_ground_design_work_price = $request->total_ground_design_work_price;
			$object->ground_design_date = $request->ground_design_date;
			$object->ground_design_complete_date = $request->ground_design_complete_date;
			$object->ground_design_stay_price = $request->ground_design_stay_price;
			$object->total_ground_design_stay_price = $request->total_ground_design_stay_price;
			$object->ground_design_living_price = $request->ground_design_living_price;
			$object->total_ground_design_living_price = $request->total_ground_design_living_price;
			$object->total_ground_design_price = $request->total_ground_design_price;

			$object->construction_supervision_time_amount = $request->construction_supervision_time_amount;
			$object->construction_supervision_work = $request->construction_supervision_work;
			$object->construction_supervision_employee_qty = $request->construction_supervision_employee_qty;
			$object->construction_supervision_moving_price = $request->construction_supervision_moving_price;
			$object->total_construction_supervision_work_price = $request->total_construction_supervision_work_price;
			$object->construction_supervision_date = $request->construction_supervision_date;
			$object->construction_supervision_complete_date = $request->construction_supervision_complete_date;
			$object->construction_supervision_stay_price = $request->construction_supervision_stay_price;
			$object->total_construction_supervision_stay_price = $request->total_construction_supervision_stay_price;
			$object->construction_supervision_living_price = $request->construction_supervision_living_price;
			$object->total_construction_supervision_living_price = $request->total_construction_supervision_living_price;
			$object->total_construction_supervision_price = $request->total_construction_supervision_price;

			$object->status = $request->status;
			$object->save();

			$object->generateCode();

			$object->syncProducts($request->products);
			$object->syncOtherCosts($request->other_costs);

			$object->req_contract->install_estimated();

			if ($object->status == ThisModel::CHO_DUYET) $object->send();

			DB::commit();

            return successResponse();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
		$object = ThisModel::findOrFail($id);
		if (!$object->canEdit()) return errorResponse("Không có quyền");

        $validate = Validator::make(
            $request->all(),
            [
				'expected_employee_qty' => 'required|numeric|min:0',
				'expected_stay_qty' => 'required|numeric|min:0',
				'stay_price' => 'required|numeric|min:0',
				'living_price' => 'required|numeric|min:0',
				'work_price' => 'required|numeric|min:1',
				'products' => 'required|array|min:1',
				'other_costs' => 'nullable|array|min:0',
				'other_costs.*.name' => 'required',
				'other_costs.*.qty' => 'required|numeric|min:1',
				'other_costs.*.price' => 'required|numeric|min:1',

				'ground_design_time_amount' => 'nullable|numeric|min:0',
				'ground_design_work' => 'required_with:ground_design_time_amount|numeric|min:0',
				'ground_design_employee_qty' => 'required_with:ground_design_time_amount|numeric|min:1',
				'ground_design_moving_price' => 'nullable|numeric|min:0',
				'total_ground_design_work_price' => 'required_with:ground_design_time_amount|numeric|min:0',
				'ground_design_date' => 'required_with:ground_design_time_amount|date',
				'ground_design_complete_date' => 'required_with:ground_design_time_amount|date',
				'ground_design_stay_price' => 'required_with:ground_design_time_amount|numeric|min:0',
				'total_ground_design_stay_price' => 'required_with:ground_design_time_amount|numeric|min:0',
				'ground_design_living_price' => 'required_with:ground_design_time_amount|numeric|min:0',
				'total_ground_design_living_price' => 'required_with:ground_design_time_amount|numeric|min:0',
				'total_ground_design_price' => 'required_with:ground_design_time_amount|numeric|min:0',

				'construction_supervision_time_amount' => 'nullable|numeric|min:0',
				'construction_supervision_work' => 'required_with:ground_design_time_amount|numeric|min:0',
				'construction_supervision_employee_qty' => 'required_with:ground_design_time_amount|numeric|min:1',
				'construction_supervision_moving_price' => 'nullable|numeric|min:0',
				'total_construction_supervision_work_price' => 'required_with:ground_design_time_amount|numeric|min:0',
				'construction_supervision_date' => 'required_with:construction_supervision_time_amount|date',
				'construction_supervision_complete_date' => 'required_with:construction_supervision_time_amount|date',
				'construction_supervision_stay_price' => 'required_with:construction_supervision_time_amount|numeric|min:0',
				'total_construction_supervision_stay_price' => 'required_with:construction_supervision_time_amount|numeric|min:0',
				'construction_supervision_living_price' => 'required_with:construction_supervision_time_amount|numeric|min:0',
				'total_construction_supervision_living_price' => 'required_with:construction_supervision_time_amount|numeric|min:0',
				'total_construction_supervision_price' => 'required_with:construction_supervision_time_amount|numeric|min:0',

				'status' => 'required|in:2,3'
            ]
        );

        if ($validate->fails()) {
            return errorResponse("", $validate->errors());
        }

		DB::beginTransaction();
        try {
			$object->expected_employee_qty = $request->expected_employee_qty;
			$object->expected_stay_qty = $request->expected_stay_qty;
			$object->stay_price = $request->stay_price;
			$object->living_price = $request->living_price;
			$object->work_price = $request->work_price;

			$object->ground_design_time_amount = $request->ground_design_time_amount;
			$object->ground_design_work = $request->ground_design_work;
			$object->ground_design_employee_qty = $request->ground_design_employee_qty;
			$object->ground_design_moving_price = $request->ground_design_moving_price;
			$object->total_ground_design_work_price = $request->total_ground_design_work_price;
			$object->ground_design_date = $request->ground_design_date;
			$object->ground_design_complete_date = $request->ground_design_complete_date;
			$object->ground_design_stay_price = $request->ground_design_stay_price;
			$object->total_ground_design_stay_price = $request->total_ground_design_stay_price;
			$object->ground_design_living_price = $request->ground_design_living_price;
			$object->total_ground_design_living_price = $request->total_ground_design_living_price;
			$object->total_ground_design_price = $request->total_ground_design_price;

			$object->construction_supervision_time_amount = $request->construction_supervision_time_amount;
			$object->construction_supervision_work = $request->construction_supervision_work;
			$object->construction_supervision_employee_qty = $request->construction_supervision_employee_qty;
			$object->construction_supervision_moving_price = $request->construction_supervision_moving_price;
			$object->total_construction_supervision_work_price = $request->total_construction_supervision_work_price;
			$object->construction_supervision_date = $request->construction_supervision_date;
			$object->construction_supervision_complete_date = $request->construction_supervision_complete_date;
			$object->construction_supervision_stay_price = $request->construction_supervision_stay_price;
			$object->total_construction_supervision_stay_price = $request->total_construction_supervision_stay_price;
			$object->construction_supervision_living_price = $request->construction_supervision_living_price;
			$object->total_construction_supervision_living_price = $request->total_construction_supervision_living_price;
			$object->total_construction_supervision_price = $request->total_construction_supervision_price;

			$object->status = $request->status;
			$object->save();

			$object->syncProducts($request->products);
			$object->syncOtherCosts($request->other_costs);

			if ($object->status == ThisModel::CHO_DUYET) $object->send();

			DB::commit();

            return successResponse();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

	public function approve(Request $request, $id)
    {
		$object = ThisModel::findOrFail($id);
		if (!$object->canApprove()) return errorResponse("Không có quyền");

        $validate = Validator::make(
            $request->all(),
            []
        );

        if ($validate->fails()) {
            return errorResponse("", $validate->errors());
        }

		DB::beginTransaction();
        try {

			$object->approve($request);

			DB::commit();

            return successResponse();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

	public function reject(Request $request, $id)
    {
		$object = ThisModel::findOrFail($id);
		if (!$object->canReject()) return errorResponse("Không có quyền");

        $validate = Validator::make(
            $request->all(),
            [
				'comment' => 'required',
            ]
        );

        if ($validate->fails()) {
            return errorResponse("", $validate->errors());
        }

		DB::beginTransaction();
        try {

			$object->reject($request);

			DB::commit();

            return successResponse();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function delete($id)
    {
        $object = ThisModel::findOrFail($id);

		if ($object->canDelete()) {
			DB::beginTransaction();
			try {
				$object->removeFromDB();
				DB::commit();
				$message = array(
					"message" => "Thao tác thành công!",
					"alert-type" => "success"
				);
			} catch (QueryException $e) {
				DB::rollBack();
				$message = array(
					"message" => "Thao tác thất bại!",
					"alert-type" => "warning"
				);
			}
		} else {
			$message = array(
				"message" => "Thao tác thất bại!",
				"alert-type" => "warning"
			);
		}

        return redirect()->route($this->route.'.index')->with($message);
    }
}
