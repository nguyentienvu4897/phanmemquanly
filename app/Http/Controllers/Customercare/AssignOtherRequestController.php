<?php

namespace App\Http\Controllers\Customercare;

use App\Employee;
use App\Helpers\CmcS3Helper;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\AssignOtherRequestStoreRequest;
use App\Http\Requests\AssignOtherRequesttoreRequest;
use App\Http\Requests\WarrantyRepairServiceContractStoreRequest;
use App\Http\Requests\WarrantyRepairStoreRequest;
use App\Http\Requests\WrAssignTaskStoreRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\AccountDetail;
use App\Model\Common\Notification;
use App\Model\Customers\AssignOtherRequest;
use App\Model\Customers\AssignOtherRequestDetail;
use App\Model\Customers\WarrantyRequest;
use App\Model\Customers\WarrantyRepairRequest;
use App\Model\Customers\WarrantyRepairHandleRequest;
use App\Model\Customers\WrAccountingService;
use App\Model\Customers\WrAccountingServiceRequest;
use App\Model\Customers\WrAssignTask;
use App\Model\Customers\WrAssignTaskExecutor;
use App\Model\Customers\WrAssignTaskProduct;
use App\Model\Customers\WrImportResult;
use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrServiceContractProduct;
use App\Model\Customers\WrServiceQuotation;
use App\Model\Product\Unit;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use App\Model\Sale\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;
use App\Product;
use Illuminate\Support\Facades\Validator;

class AssignOtherRequestController extends Controller
{
    use ResponseTrait;

    protected $view = 'customercare.assign_other_requests';

    public function index(Request $request)
    {
        $type = $request->type ?? 'index';
        return view($this->view . '.index', compact(['type']));
    }


    /**
     * @param Request $request
     * @return mixed
     * @throws \Exception
     */
    public function searchData(Request $request)
    {
        $objects = AssignOtherRequest::searchByFilter($request);
        return Datatables::of($objects)
            ->editColumn('created_at', function ($object) {
                return $object->created_at ? $object->created_at->format("d/m/Y - H:i") : '';
            })
            ->editColumn('code', function ($object) {
                return '<a href="' . route('assignOtherRequest.show', $object->id) . '" title="Xem">' . $object->code . '</a>';
            })

            ->editColumn('contract_code', function ($object) {
                if ($object->firm_contract_id) {
                    return '<a href="' . route('assignOtherRequest.show', $object->firm_contract_id) . '" title="Xem">' . $object->firm_contract->code . '</a>';
                }
                return '';
            })

            ->editColumn('status', function ($object) {
                return getStatus($object->status, AssignOtherRequest::STATUSES);
            })

            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })

            ->editColumn('customer', function ($object) {
                return $object->customer->code . '-' . $object->customer_name;
            })


            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if ($object->canAssignTask()) {
                    $result .= ' <a href="' . route('WrAssignTasks.create') . '?assign_other_request_id='.$object->id.'" title="Tạo phiếu giao việc" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i> Tạo phiếu giao việc</a>';
                }

                if ($object->canEdit()) {
                    $result = $result . ' <a href="' . route('assignOtherRequest.edit', $object->id) . '" title="Sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa</a>';
                }

                if ($object->canDelete()) {
                    $result = $result . ' <a href="' . route('assignOtherRequest.delete', $object->id) . '" title="Xóa" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa</a>';
                }
                $result = $result . '</div></div>';
                return $result;
            })

            ->rawColumns(['code', 'status', 'contract_code', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @return Application|Factory|View
     */
    public function create(Request $request)
    {
        return view($this->view . '.create');
    }

    /**
     * @return JsonResponse
     */
    public function store(AssignOtherRequestStoreRequest $request)
    {
        $storeData = $request->only([
            "customer_id",
            "customer_code",
            "customer_name",
            "customer_address",
            "customer_contact_id",
            "customer_contact_name",
            "customer_contact_phones",
            "delivery_place",
            "firm_contract_id",
            "firm_contract_code",
            "exportable_id",
            "exportable_type",
            "exportable_code",
            "date_expected",
            "note",
            "department_reception_id",
            "status",

        ]);
        DB::beginTransaction();
        try {
            $object = new AssignOtherRequest();
            $object->fill($storeData);
            $object->save();
            $object->generateCode();

            if ($request->details) $object->syncDetails($request->details);

            if ($object->status == AssignOtherRequest::CHO_GIAO_VIEC) {
                // gui thong bao
                $content = "Bạn có một yêu giao việc khác cần xử lý" . auth()->user()->fullname;
                $url = route("assignOtherRequest.show", $object->id, false);
                NotificationHelper::sendNotifyWithDepartment('Tạo phiếu giao việc', $url, $content, $object->department_reception_id);
            }

            DB::commit();
            return $this->responseSuccess($object);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @return Application|Factory|View
     */
    public function edit($id)
    {
        $object = AssignOtherRequest::getForShow($id);
        if (!$object->canEdit()) {
            return view('not_found');
        }
        return view($this->view . '.edit', compact('object'));
    }

    public function update(AssignOtherRequestStoreRequest $request, $id)
    {
        $object = AssignOtherRequest::query()->find($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Không có quyền!');
        }
        DB::beginTransaction();
        try {
            $object->fill($request->all());
            $object->save();

            if ($request->details) $object->syncDetails($request->details);

            if ($object->status == AssignOtherRequest::CHO_GIAO_VIEC) {
                // gui thong bao
                $content = "Bạn có một yêu giao việc khác cần xử lý" . auth()->user()->fullname;
                $url = route("assignOtherRequest.show", $object->id, false);
                NotificationHelper::sendNotifyWithDepartment('Tạo phiếu giao việc', $url, $content, $object->department_reception_id);
            }

            DB::commit();
            return $this->responseSuccess($object);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @return Application|Factory|View
     */
    public function show($id)
    {
        $object = AssignOtherRequest::getForShow($id);
        return view($this->view . '.show', compact('object'));
    }

    public function delete ($id)
    {
        $object = AssignOtherRequest::query()->find($id);
        if (!$object->canDelete()) {
            return redirect()->back()->with([
                'message' => 'Không có quyền',
                'alert-type' => 'warning'
            ]);
        }
        AssignOtherRequestDetail::query()->where('assign_other_request_id', $id)->delete();
        $object->delete();

        return redirect()->back()->with([
            'message' => 'Xóa thành công',
            'alert-type' => 'success'
        ]);

    }

    public function reject (Request $request, $id) {
        $rule = [
            'comment' => 'required',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo thất bại!', $validate->errors());
        }
        $object = AssignOtherRequest::query()->find($id);
        $object->status = AssignOtherRequest::TU_CHOI;
        $object->comment = $request->comment;
        $object->save();

        return $this->responseSuccess('Thao tác thành công!');
    }

    public function getDataAssignTask (Request $request, $id) {
        $object = AssignOtherRequest::getForShow($id);
        if (!$object->canAssignTask()) {
            return $this->responseErrors('Không có quyền!');
        }
        $object->assign_other_request_id = $object->id;
        $object->assign_other_request_code = $object->code;
        $object->revenue_costs =  $object->details;
        return $this->responseSuccess($object);
    }


}
