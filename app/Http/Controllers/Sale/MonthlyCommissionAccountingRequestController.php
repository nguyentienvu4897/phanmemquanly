<?php

namespace App\Http\Controllers\Sale;

use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Sale\MonthlyCommissionAccountingStoreRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Sale\MonthlyCommissionAccountingRequest;
use App\Services\Sale\ContractWaitingMonthlyAccountingService;
use App\Services\Sale\PrintMonthlyCommissionAccountingRequest;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class MonthlyCommissionAccountingRequestController extends Controller
{
    use ResponseTrait;

    protected $view = 'sale.monthly_commission_accounting_requests';
    protected $route = 'monthlyCommissionAccountingRequest';

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function index(Request $request)
    {
        $type = $request->type ?: 'index';
        return view($this->view . '.index', compact(['type']));
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws \Exception
     */
    public function searchData(Request $request)
    {
        $objects = MonthlyCommissionAccountingRequest::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<div><a href="' . route(
                        $this->route . '.show',
                        $object->id
                    ) . '" title="Xem" target="_blank">' . $object->code . '</a></div>';
            })
            ->editColumn('customer', function ($object) {
                return $object->printCustomers();
            })
            ->editColumn('contract', function ($object) {
                return $object->printContracts();
            })
            ->editColumn('monthly_commission_balance', function ($object) {
                return $object->printMonthlyCommissionBalance();
            })
            ->editColumn('amount', function ($object) {
                return number_format($object->amount);
            })
            ->editColumn('created_at', function ($object) {
                return $object->created_at->format("d/m/Y - H:i");
            })
            ->editColumn('approver_id', function ($object) {
                return $object->approver ? $object->approver->fullname : '';
            })
            ->editColumn('department', function ($object) {
                return $object->department->name;
            })
            ->editColumn('created_by', function ($record) {
                return $record->employee_create->info->fullname;
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, MonthlyCommissionAccountingRequest::STATUSES);
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) {
                    $result = $result . ' <a href="' . route(
                            $this->route . '.edit',
                            $object->id
                        ) . '" title="Chỉnh sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa</a>';
                }
                if ($object->canDelete()) {
                    $result = $result . ' <a href="' . route(
                            $this->route . '.delete',
                            $object->id
                        ) . '" title="Xóa báo giá" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa</a>';
                }

                if ($object->status == MonthlyCommissionAccountingRequest::CHO_DUYET && Auth::user()->can('Duyệt yêu cầu hạch toán hoa hồng tháng')) {
                    $result = $result . ' <a href="' . route('bill_adjust_dept.create', ['monthly_commission_accounting_request_id' => $object->id]) . '" title="Xóa báo giá" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Lập phiếu kế toán</a>';
                }

                $result .= ' <a href="' . route('monthlyCommissionAccountingRequest.print',
                        $object->id) . '" class="dropdown-item" title="In" target="_blank">  In</a>';

                return $result . '</div></div>';
            })
            ->rawColumns(['code', 'contractable', 'status', 'action', 'customer', 'contract', 'monthly_commission_balance'])
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @return Application|Factory|View
     */
    public function create()
    {
        $contracts = ContractWaitingMonthlyAccountingService::getListByCurrentEmployee([]);
        return view($this->view . '.create', compact('contracts'));
    }

    /**
     * @param MonthlyCommissionAccountingStoreRequest $request
     * @return JsonResponse
     */
    public function store(MonthlyCommissionAccountingStoreRequest $request)
    {
        $data = $request->only([
            'status',
            'note'
        ]);

        $entity = new MonthlyCommissionAccountingRequest();
        DB::beginTransaction();
        try {
            $entity->fill($data);
            $entity->generateCode();
            $entity->save();

            $entity->syncDetails($request->get('request_ids'));

            if ($entity->status == MonthlyCommissionAccountingRequest::CHO_DUYET) {
                $entity->sendApprove();
            }
            DB::commit();
            return $this->responseSuccess($entity);
        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->responseErrors($exception->getMessage());
        }
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function edit($id)
    {
        $object = MonthlyCommissionAccountingRequest::query()->findOrFail($id);
        if (!$object->canEdit()) {
            return view('not_found');
        }
        $data = $object->getDataForEdit();

        return view($this->view . '.edit', compact(['data']));
    }

    /**
     * @param MonthlyCommissionAccountingStoreRequest $request
     * @param $id
     * @return Application|Factory|JsonResponse|View
     */
    public function update(MonthlyCommissionAccountingStoreRequest $request, $id)
    {
        $entity = MonthlyCommissionAccountingRequest::query()->findOrFail($id);
        if (!$entity->canEdit()) {
            return view('not_found');
        }

        $data = $request->only([
            'status',
            'note'
        ]);

        DB::beginTransaction();
        try {
            $entity->fill($data);
            $entity->save();

            $entity->syncDetails($request->get('request_ids'));

            if ($entity->status == MonthlyCommissionAccountingRequest::CHO_DUYET) {
                $entity->sendApprove();
            }
            DB::commit();
            return $this->responseSuccess($entity);
        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->responseErrors($exception->getMessage());
        }
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function show($id)
    {
        $object = MonthlyCommissionAccountingRequest::query()
            ->with('employee_create.info')
            ->findOrFail($id);
        $object->getDataForShow();
        $data = $object->toArray();
        return view($this->view . '.show', compact(['data']));
    }

    /**
     * @param $id
     * @return JsonResponse
     */
    public function reject($id)
    {
        $object = MonthlyCommissionAccountingRequest::findOrFail($id);
        $object->status = MonthlyCommissionAccountingRequest::KHONG_DUYET;
        $object->save();
        $content = "Phiếu yêu cầu hạch toán hoa hồng tháng của bạn không được duyệt.";
        $url = route($this->route . ".show", $object->id, false);
        NotificationHelper::sendNotify($object->employee_create, $url, $content);
        return $this->responseSuccess($object);
    }

    /**
     * @param $id
     * @return RedirectResponse
     */
    public function delete($id)
    {
        $object = MonthlyCommissionAccountingRequest::findOrFail($id);
        if ($object->canDelete()) {
            $details = $object->details;
            foreach ($details as $detail) {
                $detail->employees()->delete();
            }
            $object->details()->delete();
            $object->delete();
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
        return redirect()->route($this->route . '.index')->with($message);
    }

    /**
     * @param $id
     * @return JsonResponse
     */
    public function getDataForBillAdjustDept($id)
    {
        $object = MonthlyCommissionAccountingRequest::findOrFail($id);
        $data = $object->getDataForBillAdjustDept();
        return $this->responseSuccess($data);
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function print($id)
    {
        $object = MonthlyCommissionAccountingRequest::query()->with('employee_create.info')->findOrFail($id);
        $object->getDataForShow();
        $template = (new PrintMonthlyCommissionAccountingRequest())->handlePrint($object);

        return view('print', compact('template'));
    }
}
