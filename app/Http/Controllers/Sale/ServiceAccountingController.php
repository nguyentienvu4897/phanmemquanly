<?php

namespace App\Http\Controllers\Sale;

use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Sale\ServiceAccountingStoreRequest;
use App\Http\Requests\Sale\ServiceAccountingUpdateRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\AccountDetail;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\ServiceAccounting;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\ServiceAccountingRequest;
use App\Model\Sale\ServiceExportRequest;
use App\Services\Sale\Firm\Contract\FirmContractCostService;
use App\Services\Sale\ServiceAccountingService;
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

class ServiceAccountingController extends Controller
{
    use ResponseTrait;
    protected $view = 'sale.service_accounting';
    protected $route = 'serviceAccounting';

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
        $objects = ServiceAccounting::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<div><a href="' . route(
                        $this->route . '.show',
                        $object->id
                    ) . '" title="Xem">' . $object->code . '</a></div>';
            })
            ->editColumn('contractable', function ($object) {
                return $object->contractable->link ?? null;
            })
            ->editColumn('customer', function ($object) {
                $customer = $object->contractable->customer ?? null;
                return $customer ? ($customer->code . ' - ' .$customer->fullname) : '';
            })
            ->editColumn('payed_cost', function ($object) {
                return number_format($object->payed_cost);
            })
            ->editColumn('created_at', function ($object) {
                return $object->created_at->format("d/m/Y - H:i");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('approver_id', function ($object) {
                return $object->approver ? $object->approver->fullname : '';
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, ServiceAccounting::STATUSES);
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
     * @param ServiceAccountingStoreRequest $request
     * @return JsonResponse
     */
    public function store(ServiceAccountingStoreRequest $request)
    {
        $data = $request->only(['service_accounting_request_id', 'status', 'note', 'type', 'payed_cost']);
        $service_accounting = new ServiceAccounting();
        DB::beginTransaction();
        try {
            $service_accounting_request = ServiceAccountingRequest::query()->find($data['service_accounting_request_id']);
            $data['contractable_id'] = $service_accounting_request->contractable_id;
            $data['contractable_type'] = $service_accounting_request->contractable_type;
            $service_accounting->fill($data);
            $service_accounting->code = ServiceAccounting::generateCode();
            $service_accounting->save();

            if (!$service_accounting->syncItems($request->get('items', []))) {
                DB::rollBack();
                return $this->responseErrors("Không thể hạch toán cho gói dịch vụ đã hoàn thành");
            }

            if (!$service_accounting->syncCosts($request->get('revenue_costs', []))) {
                DB::rollBack();
                return $this->responseErrors("Không thể hạch toán cho dịch vụ sửa chữa đã hoàn thành");
            }

            if ($service_accounting->status == ServiceAccounting::DA_DUYET) {
                $service_accounting->approver_id = Auth::id();
                $service_accounting->approved_at = Carbon::now();
                $service_accounting->save();

                $contractable_id = $service_accounting->contractable_id;
                $contractable_type = $service_accounting->contractable_type;
                if ($contractable_type === FirmContract::class) {
                    $firmContractCostService = new FirmContractCostService();
                    list($status, $data) = $firmContractCostService->getDataCostAccounting($service_accounting);
                    // nếu là PLBS của hd hãng thì lưu hạch toán về hợp đồng gốc
                    $contractable = $service_accounting->contractable;
                    if ($contractable->type == FirmContract::PL_BO_SUNG || $contractable->type == FirmContract::HDDA_PLBS) {
                        $contractable_id = $contractable->parent_contract_id;
                        $contractable = $contractable->parent_contract;
                    }
                } else {
                    list($status, $data) = ServiceAccountingService::getDataCreateDept($service_accounting);
                }

                if (!$status) {
                    return $this->responseErrors($data);
                }

                // lưu chi tiết tài khoản
                list($status, $message) = AccountDetail::saveAccountDetail(
                    $data, $service_accounting->id, ServiceAccounting::class, $contractable_id, $contractable_type);
                if (!$status) {
                    return $this->responseErrors($message);
                } else {
                    $content = "Phiếu yêu cầu hạch toán làm dịch vụ của bạn đã được duyệt";
                    $url = route("serviceAccountingRequest.show", $service_accounting_request->id, false);
                    NotificationHelper::sendNotify($service_accounting_request->employee_create, $url, $content);

                    $service_accounting_request = $service_accounting->service_accounting_request;
                    $service_accounting_request->approver_id = Auth::id();
                    $service_accounting_request->approved_at = Carbon::now();
                    $service_accounting_request->status = ServiceAccountingRequest::DA_HACH_TOAN;
                    $service_accounting_request->save();

                    $service_export_request = $service_accounting_request->service_export_request;
                    if ($service_export_request) {
                        $service_export_request->status = ServiceExportRequest::DA_HACH_TOAN;
                        $service_export_request->save();
                    }
                }

                $contractable->updateHandoverDate();
            }
            DB::commit();
            return $this->responseSuccess($service_accounting);
        } catch (\Exception $exception) {
            DB::rollBack();
            Log::error($exception);
            return $this->responseErrors($exception->getMessage());
        }
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function edit($id)
    {
        $object = ServiceAccounting::query()->findOrFail($id);
        if (!$object->canEdit()) {
            return view('not_found');
        }
        $data = ServiceAccounting::getDataForEdit($object->id);
        return view($this->view . '.edit', compact(['data']));
    }

    /**
     * @param ServiceAccountingUpdateRequest $request
     * @param $id
     * @return Application|Factory|JsonResponse|View
     */
    public function update(ServiceAccountingUpdateRequest $request, $id)
    {
        $data = $request->only(['service_accounting_request_id', 'status', 'note', 'payed_cost']);
        $service_accounting = ServiceAccounting::query()->findOrFail($id);
        if (!$service_accounting->canEdit()) {
            return view('not_found');
        }

        DB::beginTransaction();
        try {
            $service_accounting->fill($data);
            $service_accounting->save();

            if (!$service_accounting->syncItems($request->get('items', []))) {
                DB::rollBack();
                return $this->responseErrors("Không thể yêu cầu hạc toán cho gói dịch vụ đã hoàn thành");
            }

            if (!$service_accounting->syncCosts($request->get('revenue_costs', []))) {
                DB::rollBack();
                return $this->responseErrors("Không thể yêu cầu hạc toán cho dịch vụ sửa chữa đã hoàn thành");
            }

            if ($service_accounting->status == ServiceAccounting::DA_DUYET) {
                $service_accounting->approver_id = Auth::id();
                $service_accounting->approved_at = Carbon::now();
                $service_accounting->save();

                $contractable_id = $service_accounting->contractable_id;
                $contractable_type = $service_accounting->contractable_type;
                if ($contractable_type === FirmContract::class) {
                    $firmContractCostService = new FirmContractCostService();
                    list($status, $data) = $firmContractCostService->getDataCostAccounting($service_accounting);
                    if ($status) {
                        // nếu là PLBS của hd hãng thì lưu hạch toán về hợp đồng gốc
                        $contractable = $service_accounting->contractable;
                        if ($contractable->type == FirmContract::PL_BO_SUNG || $contractable->type == FirmContract::HDDA_PLBS) {
                            $contractable_id = $contractable->parent_contract_id;
                        }
                    }
                } else {
                    list($status, $data) = ServiceAccountingService::getDataCreateDept($service_accounting);
                }
                if (!$status) {
                    return $this->responseErrors($data);
                }
                // lưu chi tiết tài khoản
                list($status, $message) = AccountDetail::saveAccountDetail($data, $id, ServiceAccounting::class, $contractable_id, $contractable_type);
                if (!$status) {
                    return $this->responseErrors($message);
                } else {
                    $service_accounting_request = $service_accounting->service_accounting_request;
                    $service_accounting_request->approver_id = Auth::id();
                    $service_accounting_request->approved_at = Carbon::now();
                    $service_accounting_request->status = ServiceAccountingRequest::DA_HACH_TOAN;
                    $service_accounting_request->save();

                    $service_export_request = $service_accounting_request->service_export_request;
                    if ($service_export_request) {
                        $service_export_request->status = ServiceExportRequest::DA_HACH_TOAN;
                        $service_export_request->save();
                    }

                    $content = "Phiếu yêu cầu hạch toán làm dịch vụ của bạn đã được duyệt";
                    $url = route("serviceAccountingRequest.show", $service_accounting_request->id, false);
                    NotificationHelper::sendNotify($service_accounting_request->employee_create, $url, $content);
                }
            }
            DB::commit();
            return $this->responseSuccess($service_accounting);
        } catch (\Exception $exception) {
            DB::rollBack();
            Log::error($exception);
            return $this->responseErrors($exception->getMessage());
        }
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function show($id)
    {
        $object = ServiceAccounting::query()->findOrFail($id);
        $data = ServiceAccounting::getDataForShow($object->id);

        return view($this->view . '.show', compact(['data']));
    }

    /**
     * @param $id
     * @return RedirectResponse
     */
    public function delete($id)
    {
        $object = ServiceAccounting::query()->findOrFail($id);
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
}
