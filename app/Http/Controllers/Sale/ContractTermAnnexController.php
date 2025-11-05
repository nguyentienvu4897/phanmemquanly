<?php

namespace App\Http\Controllers\Sale;

use Illuminate\Http\Request;
use Response;
use App\Model\Sale\ContractTermAnnex as ThisModel;
use App\Contract;
use Yajra\DataTables\DataTables;
use Illuminate\Validation\Rule;
use Validator;
use stdClass;
use DB;
use Auth;
use App\Http\Controllers\Controller;
use \Carbon\Carbon;
use App\Http\Traits\ResponseTrait;
use Spatie\Permission\Models\Role;

class ContractTermAnnexController extends Controller
{
    protected $view = 'sale.contract_term_annexes';
    protected $route = 'ContractTermAnnex';

    public function index(Request $request)
    {
		$type = $request->type ?: 'index';
        return view($this->view.'.index', compact(['type']));
    }

    // Hàm phân trang, search cho datatable.
    public function searchData(Request $request)
    {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function($object) {
                return ' <a href="'. route($this->route.'.show', $object->id) . '" title="Xem">'.$object->code.'</a>';
            })
            ->editColumn('contract', function ($object) {
                return $object->contract->link;
            })
			->editColumn('customer_name', function ($object) {
                return $object->contract->customer_name;
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, ThisModel::STATUSES);
            })
			->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
			->editColumn('approver_id', function ($object) {
                return $object->approver ? $object->approver->fullname : '';
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) {
                    $result = $result. ' <a href="'. route($this->route.'.edit', $object->id) . '" title="Sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa</a>';
                }
                if ($object->canDelete()) {
                    $result = $result. ' <a href="'. route($this->route.'.delete', $object->id) . '" title="Xóa" class="dropdown-item confirm"><i class ="fa fa-angle-right"></i>   Xóa</a>';
                }
				$result = $result. ' <a href="'. route($this->route.'.print', $object->id) . '" title="In" class="dropdown-item"><i class ="fa fa-angle-right"></i>   In</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->rawColumns(['code', 'contract', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create()
    {
        return view($this->view.'.create');
    }

    public function edit($id)
    {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $object = ThisModel::getDataForEdit($id);
        return view($this->view.'.edit', compact(['object']));
    }

	public function show($id)
    {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $object = ThisModel::getDataForShow($id);
        return view($this->view.'.show', compact(['object']));
    }

    // Hàm tạo mới
    public function store(Request $request)
    {
		$rule = [
			'code' => 'required|unique:contract_term_annexes',
			'contract_id' => 'required|exists:contracts,id',
			'template' => 'required',
			'approver_id' => 'required|exists:employees,id',
			'approver_role_id' => 'required|exists:roles,id',
			'status' => 'required|in:2,3'
		];

		if ($request->status == ThisModel::CHO_DUYET) {
			$rule = array_merge($rule, [
				'attachments' => 'required|array|min:1',
				'attachments.*' => 'required|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg|max:8000',
			]);
		}

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        $json = new stdClass();

        if ($validate->fails()) {
			return errorResponse('', $validate->errors());
        }

		$contract = Contract::findOrFail($request->contract_id);
		if (!$contract->canTermAnnex()) {
			return errorResponse("Hợp đồng không hợp lệ");
		}

		$approver_role = Role::findOrFail($request->approver_role_id);

        DB::beginTransaction();
        try {
            $object = new ThisModel();

            $object->code = $request->code;
            $object->contract_id = $request->contract_id;
			$object->template = $request->template;
			$object->approver_id = $request->approver_id;

			$object->approver_role_id = $request->approver_role_id;
            $object->approver_role = $approver_role->display_name;
            $object->status = $request->status;

            $object->save();

			$object->syncAttachments($request->attachments);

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
		if (!$object->canEdit()) {
			return errorResponse('Không có quyền');
		}

        $rule = [
			'code' => 'required|unique:contract_annexes',
			'contract_id' => 'required|exists:contracts,id',
			'template' => 'required',
			'approver_id' => 'required|exists:employees,id',
			'approver_role_id' => 'required|exists:roles,id',
			'status' => 'required|in:2,3'
		];

		if ($request->status == ThisModel::CHO_DUYET && !count($object->attachments)) {
			$rule = array_merge($rule, [
				'attachments' => 'required|array|min:1',
				'attachments.*' => 'required|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg|max:8000',
			]);
		}

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
			return errorResponse('', $validate->errors());
        }

		$approver_role = Role::findOrFail($request->approver_role_id);

        DB::beginTransaction();
        try {

			$object->template = $request->template;
			$object->approver_id = $request->approver_id;

			$object->approver_role_id = $request->approver_role_id;
            $object->approver_role = $approver_role->display_name;
            $object->status = $request->status;

            $object->save();

			$object->syncAttachments($request->attachments, $request->delete_attachments);

			if ($object->status == ThisModel::CHO_DUYET) $object->send();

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
			$object->removeFromDB();
			$message = array(
				"message" => "Xóa thành công!",
				"alert-type" => "success"
			);
		} else {
			$message = array(
				"message" => "Không thể xóa!",
				"alert-type" => "warning"
			);
		}
        return redirect()->route($this->route.'.index')->with($message);
    }

	public function approve(Request $request, $id)
    {
        $object = ThisModel::findOrFail($id);

        if (!$object->canApprove()) {
            return errorResponse('Không có quyền');
        }

        $rule = [
            'status' => 'required|in:1,3'
        ];

        if ($request->status == 3) {
            $rule = array_merge($rule, [
                'comment' => 'required',
            ]);
        }

        $validate = Validator::make(
            $request->all(),
            $rule,
            []
        );

        if ($validate->fails()) {
			return errorResponse('', $validate->errors());
        }

        DB::beginTransaction();
        try {
            if ($request->status == ThisModel::DA_DUYET) $object->approve($request->comment);
			else if ($request->status == ThisModel::DANG_TAO) $object->reject($request->comment);

            DB::commit();
            return successResponse();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

	public function print($id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        return $object->print_template;
    }
}
