<?php

namespace App\Http\Controllers\Sale;

use App\Contract;
use App\Helpers\FileHelper;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Sale\ServiceExportRequestApproveRequest;
use App\Http\Requests\Sale\ServiceExportRequestCompleteRequest;
use App\Http\Requests\Sale\ServiceExportRequestStoreRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\ProjectContract;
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

class ServiceExportRequestController extends Controller
{
    use ResponseTrait;
    protected $view = 'sale.service_export_requests';
    protected $route = 'serviceExportRequest';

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
        $objects = ServiceExportRequest::searchByFilter($request);
        
        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<div><a href="' . route(
                        $this->route . '.show',
                        $object->id
                    ) . '" title="Xem">' . $object->code . '</a></div>';
            })
            ->editColumn('contractable', function ($object) {
                if ($object->contractable_type === ServiceContract::class) {
                    $url = route('serviceContract.show', $object->contractable_id);
                    return '<div><a href="' . $url . '" title="Xem hợp đồng" target="_blank">' . $object->contractable->code . '</a></div>';
                } else {
                    return $object->contractable ? $object->contractable->link : '';
                }
            })
            ->editColumn('created_at', function ($object) {
                return $object->created_at->format("d/m/Y - H:i");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->info->department->code .' - '. $object->employee_create->fullname;
            })
            ->editColumn('approver_id', function ($object) {
                return $object->approver ? $object->approver->fullname : '';
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, ServiceExportRequest::STATUSES);
            })
            ->addColumn('customer', function ($object) {
                return  $object->contractable ? $object->contractable->customer->code . ' - ' .$object->contractable->customer->fullname : '';
            })
            ->addColumn('cost_before_vat', function ($object) {
                if (!$object->contractable) return 0;
                if($object->contractable_type == ProjectContract::class) {
                    return formatCurrency($object->contractable->total_cost_all_after_discount);
                } elseif ($object->contractable_type == FirmContract::class) {
                    return formatCurrency($object->contractable->total_after_vat);
                }

                return formatCurrency($object->contractable->cost_before_vat);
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
                if ($object->canRequestAccounting()) {
                    $result = $result . ' <a href="'.route('serviceAccountingRequest.create', ['service_export_request' => $object->id]).'" title="Xóa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu hạch toán</a>';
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
     * @param ServiceExportRequestStoreRequest $request
     * @return JsonResponse
     */
    public function store(ServiceExportRequestStoreRequest $request)
    {
        $data = $request->only(['contractable_id', 'contractable_type', 'status', 'note']);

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

        $service_export_request = new ServiceExportRequest();
        DB::beginTransaction();
        try {
            $service_export_request->fill($data);
            $service_export_request->code = ServiceExportRequest::generateCode();
            $service_export_request->save();

            if (!$service_export_request->syncItems($request->items)) {
                DB::rollBack();
                return $this->responseErrors("Có gói dịch vụ không hợp lệ.");
            }

            if (!$service_export_request->syncCosts($request->get('revenue_costs', []))) {

                DB::rollBack();
                return $this->responseErrors("Có dịch phụ sửa chữa không hợp lệ.");
            }

            if ($service_export_request->status == ServiceExportRequest::CHO_DUYET) {
                $content = "Bạn có một phiếu yêu cầu làm dịch vụ cần duyệt từ " . auth()->user()->fullname;
                $url = route($this->route . ".show", $service_export_request->id);
                NotificationHelper::sendNotifyWithPermission('Duyệt yêu cầu làm dịch vụ', $url, $content);
            }
            DB::commit();
            return $this->responseSuccess($service_export_request);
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
        $object = ServiceExportRequest::query()->findOrFail($id);
        if (!$object->canEdit()) {
            return view('not_found');
        }
        $data = ServiceExportRequest::getDataForEdit($object->id, $object->contractable_type);
        return view($this->view . '.edit', compact(['data']));
    }

    /**
     * @param ServiceExportRequestStoreRequest $request
     * @param $id
     * @return Application|Factory|JsonResponse|View
     */
    public function update(ServiceExportRequestStoreRequest $request, $id)
    {
        $data = $request->only(['contractable_id', 'contractable_type', 'status', 'note']);
        $data['contractable_type'] = $request->contractable_type == 'AppContract' || $request->contractable_type == 'App\Contract' ? Contract::class : $request->contractable_type;
        $service_export_request = ServiceExportRequest::query()->findOrFail($id);
        if (!$service_export_request->canEdit()) {
            return view('not_found');
        }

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

        DB::beginTransaction();
        try {
            $service_export_request->fill($data);
            $service_export_request->save();

            if (!$service_export_request->syncItems($request->items)) {
                DB::rollBack();
                return $this->responseErrors("Có gói dịch vụ không hợp lệ.");
            }

            $costs = array_merge($request->get('costs', []), $request->get('revenue_costs', []));
            if (!$service_export_request->syncCosts($costs)) {
                DB::rollBack();
                return $this->responseErrors("Có dịch phụ sửa chữa không hợp lệ.");
            }

            if ($service_export_request->status == ServiceExportRequest::CHO_DUYET) {
                $content = "Bạn có một phiếu yêu cầu làm dịch vụ cần duyệt từ " . auth()->user()->fullname;
                $url = route($this->route . ".show", $service_export_request->id, false);
                NotificationHelper::sendNotifyWithPermission('Duyệt yêu cầu làm dịch vụ', $url, $content);
            }
            DB::commit();
            return $this->responseSuccess($service_export_request);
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
        $object = ServiceExportRequest::query()->findOrFail($id);
        $data = ServiceExportRequest::getDataForShow($object->id);

        return view($this->view . '.show', compact(['data', 'object']));
    }

    /**
     * @param ServiceExportRequestApproveRequest $request
     * @return JsonResponse
     */
    public function approve(ServiceExportRequestApproveRequest $request, $id)
    {
        $service_export_request = ServiceExportRequest::query()->findOrFail($id);
        $old_status = $service_export_request->status;
        $service_export_request->status = $request->status;
        $service_export_request->comment = $request->comment;
        $service_export_request->approver_id = Auth::id();
        $service_export_request->approved_at = Carbon::now();

        if ($service_export_request->status == ServiceExportRequest::TU_CHOI) {
            $service_export_request->rollbackExport();
            if ($old_status === 4) {
                $service_export_request->status = ServiceExportRequest::CSKH_TU_CHOI;
                $content = "Phiếu yêu cầu làm dịch vụ của bạn không được CSKH duyệt.";
            } else {
                $content = "Phiếu yêu cầu làm dịch vụ của bạn không được duyệt.";
            }

            $url = route($this->route . ".show", $service_export_request->id, false);
            NotificationHelper::sendNotify($service_export_request->employee_create, $url, $content);

        } else {
            $content = "Phiếu yêu cầu làm dịch vụ của bạn đã được duyệt ";
            $url = route($this->route . ".show", $service_export_request->id, false);
            NotificationHelper::sendNotify($service_export_request->employee_create, $url, $content);

            $content = "Có một phiếu yêu cầu làm dịch vụ mới đang cần xử lý";
            $url = route($this->route . ".show", $service_export_request->id, false);
            NotificationHelper::sendNotifyWithPermission('Xem yêu cầu làm dịch vụ', $url, $content);
        }

        $service_export_request->save();
        return $this->responseSuccess($service_export_request);
    }

    /**
     * @param ServiceExportRequestCompleteRequest $request
     * @param $id
     * @return JsonResponse
     */
    public function complete(ServiceExportRequestCompleteRequest $request, $id)
    {
        $service_export_request = ServiceExportRequest::query()->findOrFail($id);
        $service_export_request->status = ServiceExportRequest::CHO_HACH_TOAN;
        $service_export_request->complete_id = Auth::id();
        $service_export_request->completed_at = $request->valid_date;
        $service_export_request->save();
        if ($request->valid_approve_document)
            FileHelper::uploadFile($request->valid_approve_document, 'service_export_requests', $service_export_request->id, ServiceExportRequest::class, 1, true);
        $content = "Phiếu yêu cầu làm dịch vụ của bạn đã được hoàn thành";
        $url = route($this->route . ".show", $service_export_request->id, false);
        NotificationHelper::sendNotify($service_export_request->employee_create, $url, $content);

        $content = "Có một phiếu yêu cầu làm dịch vụ đang chờ hạch toán";
        $url = route($this->route . ".show", $service_export_request->id, false);
        NotificationHelper::sendNotifyWithPermission('Hạch toán yêu cầu làm dịch vụ', $url, $content);
        return $this->responseSuccess($service_export_request);
    }

    /**
     * @param $id
     * @return RedirectResponse
     */
    public function delete($id)
    {
        $object = ServiceExportRequest::query()->findOrFail($id);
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

    public function getDataForServiceAccounting($id) {
        $object = ServiceExportRequest::findOrFail($id);
        if (!$object->canRequestAccounting()) {
            return $this->responseErrors("Không thể yêu cầu làm dịch vụ cho hợp đồng này");
        }
        $data = ServiceExportRequest::getDataForServiceAccounting($id);
        return $this->responseSuccess($data);
    }
}
