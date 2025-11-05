<?php

namespace App\Http\Controllers\Tech;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Model\Tech\InstallAdvance as ThisModel;
use App\Model\Tech\InstallSummary;
use Validator;
use \stdClass;
use Response;
use Auth;
use Rap2hpoutre\FastExcel\FastExcel;
use PDF;
use App\Model\Common\Company;
use App\Http\Controllers\Controller;
use \Carbon\Carbon;
use Illuminate\Database\QueryException;

class InstallPaymentRequestController extends Controller
{
	protected $view = 'tech.install_payment_requests';
	protected $route = 'InstallPaymentRequest';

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
			->editColumn('install_summary', function ($object) {
				return '<a href="'.route('InstallSummary.show', $object->install_summary_id).'">'.$object->install_summary->code.'</a>';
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
			->rawColumns(['code', 'status', 'install_summary', 'action'])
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
				'install_summary_id' => 'required|exists:install_summaries,id',
				'note' => 'required',
				'money' => 'required|numeric|min:1|max:999999999999',
				'deadline' => 'required|date|after:today',
				'status' => 'required|in:2,3'
            ]
        );

        if ($validate->fails()) {
            return errorResponse("", $validate->errors());
        }

		$summary = InstallSummary::find($request->install_summary_id);
		if (!$summary->canAdvance()) {
			return errorResponse("Tổng hợp không hợp lệ", $validate->errors());
		}

		DB::beginTransaction();
        try {
			$object = new ThisModel();
			$object->code = randomString(10);
			$object->install_summary_id = $request->install_summary_id;
			$object->money = $request->money;
			$object->deadline = $request->deadline;
			$object->note = $request->note;
			$object->status = $request->status;
			$object->save();

			$object->generateCode();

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
				'note' => 'required',
				'money' => 'required|numeric|min:1|max:999999999999',
				'deadline' => 'required|date|after:today',
				'status' => 'required|in:2,3'
            ]
        );

        if ($validate->fails()) {
            return errorResponse("", $validate->errors());
        }

		DB::beginTransaction();
        try {
			$object->money = $request->money;
			$object->deadline = $request->deadline;
			$object->note = $request->note;
			$object->status = $request->status;
			$object->save();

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
