<?php

namespace App\Http\Controllers\Sale;

use App\Contract;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Sale\ServiceAccountingRequestStoreRequest;
use App\Http\Requests\Sale\ServiceAccountingRequestUpdateRequest;
use App\Http\Requests\Sale\ServiceExportRequestApproveRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ServiceAccountingRequest;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\ServiceExportRequest;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class ServiceAccountingRequestController extends Controller
{
    use ResponseTrait;

    protected $view = 'sale.service_accounting_requests';
    protected $route = 'serviceAccountingRequest';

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
        $objects = ServiceAccountingRequest::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<div><a href="' . route(
                        $this->route . '.show',
                        $object->id
                    ) . '" title="Xem" target="_blank">' . $object->code . '</a></div>';
            })
            ->editColumn('contractable', function ($object) {
                if ($object->contractable_type === ServiceContract::class) {
                    $url = route('serviceContract.show', $object->contractable_id);
                    return '<div><a href="' . $url . '" title="Xem hợp đồng" target="_blank">' . $object->contractable->code . '</a></div>';
                } elseif ($object->contractable_type === FirmContract::class) {
                    $url = route('firmContract.show', $object->contractable_id);
                    return '<div><a href="' . $url . '" title="Xem hợp đồng" target="_blank">' . $object->contractable->code . '</a></div>';
                } else {
                    return $object->contractable->link ?? null;
                }
            })
            ->editColumn('created_at', function ($object) {
                return $object->created_at->format("d/m/Y - H:i");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->info->department->code . ' - ' . $object->employee_create->fullname;
            })
            ->editColumn('approver_id', function ($object) {
                return $object->approver ? $object->approver->fullname : '';
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, ServiceAccountingRequest::STATUSES);
            })
            ->addColumn('customer', function ($object) {
                $customer = $object->contractable->customer ?? null;
                return $customer ? ($customer->code . ' - ' . $customer->fullname) : '';
            })
            ->addColumn('created_by_contract', function ($object) {
                $employee_info = $object->contractable->employee_create->info;
                return $employee_info ? ($employee_info->department->code . ' - ' . $employee_info->fullname) : '';
            })
            ->addColumn('payed_cost', function ($object) {
                return number_format($object->payed_cost);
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

                if ($object->canAccounting()) {
                    $result = $result . ' <a href="' . route(
                            'serviceAccounting.create',
                            ['service_accounting_request' => $object->id]
                        ) . '" title="Xóa báo giá" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Hạch toán dịch vụ</a>';
                }
                return $result . '</div></div>';
            })
            ->rawColumns(['code', 'contractable', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function create(Request $request)
    {
        $type = $request->type ?: 'index';
        return view($this->view . '.create', compact(['type']));
    }

    /**
     * @param ServiceAccountingRequestStoreRequest $request
     * @return JsonResponse
     */
    public function store(ServiceAccountingRequestStoreRequest $request)
    {
        $data = $request->only(['status', 'note', 'type', 'payed_cost', 'contractable_type', 'contractable_id']);
        $service_accounting_request = new ServiceAccountingRequest();
        DB::beginTransaction();
        try {


            if ($data['contractable_type'] == Contract::class) {
                $contract = Contract::query()->where('id', $data['contractable_id'])->first();
            } elseif ($data['contractable_type'] == ProjectContract::class) {
                $contract = ProjectContract::query()->where('id', $data['contractable_id'])->first();
            } elseif ($data['contractable_type'] == FirmContract::class) {
                $contract = FirmContract::query()->where('id', $data['contractable_id'])->first();
            } else {
                $contract = ServiceContract::query()->where('id', $data['contractable_id'])->first();
            }

            $support_accounting = $contract->support_accounting;
            if (!$support_accounting) {
                return $this->responseErrors('Hợp đồng không có hỗ trợ hạch toán');
            }

            $service_accounting_request->fill($data);
            $service_accounting_request->code = ServiceAccountingRequest::generateCode();
            $service_accounting_request->save();

            if (!$service_accounting_request->syncItems($request->get('items', []))) { // dùng cho service_contract cũ hiện ko dùng
                DB::rollBack();
                return $this->responseErrors("Không thể yêu cầu hạch toán cho gói dịch vụ đã hoàn thành");
            }

            $costs = array_merge($request->get('costs', []), $request->get('revenue_costs', []));
            if (!$service_accounting_request->syncCosts($costs)) {
                DB::rollBack();
                return $this->responseErrors("Không thể yêu cầu hạch toán cho dịch vụ sửa chữa đã hoàn thành");
            }
            $service_accounting_request->syncAttachments(setDefault($request, 'attachments'),
                setDefault($request, 'delete_attachments'));

            if ($service_accounting_request->status == ServiceAccountingRequest::CHO_DUYET) {


                $content = "Bạn có một phiếu yêu cầu hạch toán dịch vụ cần duyệt từ " . auth()->user()->fullname;
                $url = route($this->route . ".show", $service_accounting_request->id, false);
                NotificationHelper::sendNotifyWithPermission('Hạch toán yêu cầu làm dịch vụ', $url, $content);
            }
            DB::commit();
            return $this->responseSuccess($service_accounting_request);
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
        $object = ServiceAccountingRequest::query()->findOrFail($id);
        if (!$object->canEdit()) {
            return view('not_found');
        }
        $data = ServiceAccountingRequest::getDataForEdit($object->id);
        return view($this->view . '.edit', compact(['data']));
    }

    /**
     * @param ServiceAccountingRequestUpdateRequest $request
     * @param $id
     * @return Application|Factory|JsonResponse|View
     */
    public function update(ServiceAccountingRequestUpdateRequest $request, $id)
    {
        $data = $request->only(['status', 'note', 'payed_cost']);
        $service_accounting_request = ServiceAccountingRequest::query()->findOrFail($id);
        if (!$service_accounting_request->canEdit()) {
            return view('not_found');
        }


        $contract = $service_accounting_request->contractable;

        $support_accounting = $contract->support_accounting;

        if (!$support_accounting) {
            return $this->responseErrors('Hợp đồng không có hỗ trợ hạch toán');
        }

        DB::beginTransaction();
        try {
            $service_accounting_request->fill($data);
            $service_accounting_request->save();

            if (!$service_accounting_request->syncItems($request->get('items', []))) {
                DB::rollBack();
                return $this->responseErrors("Không thể yêu cầu hạch toán cho gói dịch vụ đã hoàn thành");
            }

            $costs = array_merge($request->get('costs', []), $request->get('revenue_costs', []));
            if (!$service_accounting_request->syncCosts($costs)) {
                DB::rollBack();
                return $this->responseErrors("Không thể yêu cầu hạch toán cho dịch vụ sửa chữa đã hoàn thành");
            }

            $service_accounting_request->syncAttachments(setDefault($request, 'attachments'),
                setDefault($request, 'delete_attachments'));

            if ($service_accounting_request->status == ServiceAccountingRequest::CHO_DUYET) {


                $content = "Bạn có một phiếu yêu cầu hạch toán dịch vụ cần duyệt từ " . auth()->user()->fullname;
                $url = route($this->route . ".show", $service_accounting_request->id, false);
                NotificationHelper::sendNotifyWithPermission('Duyệt yêu cầu làm dịch vụ', $url, $content);
            }
            DB::commit();
            return $this->responseSuccess($service_accounting_request);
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
        $object = ServiceAccountingRequest::query()->findOrFail($id);
        $data = ServiceAccountingRequest::getDataForShow($object->id);

        $canAccounting = $object->canAccounting();
        return view($this->view . '.show', compact(['data', 'canAccounting']));
    }

    /**
     * @param ServiceExportRequestApproveRequest $request
     * @return JsonResponse
     */
    public function reject(ServiceExportRequestApproveRequest $request, $id)
    {
        $service_accounting_request = ServiceAccountingRequest::query()->findOrFail($id);
        $service_accounting_request->status = ServiceAccountingRequest::TU_CHOI;
        $service_accounting_request->comment = $request->comment;
        $service_accounting_request->approver_id = Auth::id();
        $service_accounting_request->approved_at = Carbon::now();
        $service_accounting_request->save();
        $service_accounting_request->rollbackAccounting();
        $content = "Phiếu yêu cầu hạch toán làm dịch vụ của bạn không được duyệt ";
        $url = route($this->route . ".show", $service_accounting_request->id, false);
        NotificationHelper::sendNotify($service_accounting_request->employee_create, $url, $content);
        return $this->responseSuccess($service_accounting_request);
    }

    /**
     * @param $id
     * @return RedirectResponse
     */
    public function delete($id)
    {
        $object = ServiceAccountingRequest::query()->findOrFail($id);
        if (!$object->canDelete()) {
            $message = array(
                "message" => "Không thể xóa!",
                "alert-type" => "warning"
            );
            return redirect()->route($this->route . '.index')->with($message);
        }

        DB::beginTransaction();

        try {
            $object->delete();
            $message = array(
                "message" => "Xóa thành công!",
                "alert-type" => "success"
            );
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $message = array(
                "message" => "Đã có lỗi xảy ra!",
                "alert-type" => "error"
            );
            Log::error($e);
        }

        return redirect()->route($this->route . '.index')->with($message);
    }

    /**
     * @param $id
     * @return JsonResponse
     */
    public function getDataForServiceAccounting($id)
    {
        $object = ServiceAccountingRequest::findOrFail($id);
        if (!$object->canAccounting()) {
            return $this->responseErrors("Không thể yêu cầu hạch toán làm dịch vụ cho hợp đồng này");
        }
        $data = ServiceAccountingRequest::getDataForServiceAccounting($id);
        return $this->responseSuccess($data);
    }
}
