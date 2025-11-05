<?php

namespace App\Http\Controllers\Customercare;

use App\Employee;
use App\Helpers\CmcS3Helper;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\WarrantyRepairContractStoreRequest;
use App\Http\Requests\WarrantyRepairServiceContractStoreRequest;
use App\Http\Requests\WarrantyRepairStoreRequest;
use App\Http\Requests\WrAssignTaskStoreRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\AccountDetail;
use App\Model\Common\Notification;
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

class WrAccountingServicesController extends Controller
{
    use ResponseTrait;

    protected $view = 'customercare.wr_accounting_services';

    public function index(Request $request)
    {
        $type = $request->type ?? 'index';
        return view($this->view . '.index', compact(['type']));
    }

    public function all()
    {
        return view($this->view . '.all');
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws \Exception
     */
    public function searchData(Request $request)
    {
        $objects = WrAccountingService::searchByFilter($request);
        return Datatables::of($objects)
            ->editColumn('created_at', function ($object) {
                return $object->created_at ? $object->created_at->format("d/m/Y - H:i") : '';
            })
            ->editColumn('code', function ($object) {
                return '<a href="' . route('WrAccountingService.show', $object->id) . '" title="Xem">' . $object->code . '</a>';
            })

            ->editColumn('wr_service_contract_code', function ($object) {
                if ($object->wr_service_contract) {
                    return '<a href="' . route('WarrantyRepairContracts.show', $object->wr_service_contract_id) . '" title="Xem">' . $object->wr_service_contract->code . '</a>';
                }
                return '';
            })

            ->editColumn('status', function ($object) {
                return getStatus($object->status, WrAccountingService::STATUSES);
            })

            ->editColumn('requester', function ($object) {
                return $object->wr_service_contract->employee_create->fullname;
            })

            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })

            ->editColumn('customer', function ($object) {
                return $object->customer->code . '-' . $object->customer_name;
            })

            ->editColumn('total_money', function ($object) {
                return number_format($object->total_service['amount_after_vat'] + $object->total_cost['delivery_cost']['price_after_vat'] + $object->total_cost['other_cost']['price_after_vat']);
            })

            // ->addColumn('action', function ($object) {
            //     $result = '<div class="btn-group btn-action">
            //     <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            //     <i class = "fa fa-cog"></i>
            //     </button>
            //     <div class="dropdown-menu">';

            //     $result = $result . '</div></div>';
            //     return $result;
            // })

            ->rawColumns(['code', 'status', 'wr_service_contract_code'])
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @return Application|Factory|View
     */
    public function create(Request $request)
    {
        $data = [];
        $object = null;
        if ($request->wr_approve_result_id) {
            $object = WrAssignTask::getForShow($request->wr_approve_result_id);
            $object->wr_approve_result_id = $object->id;
            $object->wr_approve_result_code = $object->code;
            $object->wr_service_contract_code = $object->wr_service_contract->code;
            $data = $object->toArray();
            $data['type_accounting'] = 'service';
            $data['wr_service_contract'] = WrServiceContract::getForShow($object->wr_service_contract_id);

        }
        if ($request->wr_accounting_service_request_id) {
            $object = WrAccountingServiceRequest::getForShow($request->wr_accounting_service_request_id);
            $data = $object->toArray();
            $data['wr_service_contract_id'] = $object->wr_service_contract_id;
            $data['wr_service_contract_code'] = $object->wr_service_contract->code;
            $data['type'] = $object->wr_service_contract->type;
            $data['wr_accounting_service_request_id'] = $request->wr_accounting_service_request_id;
            $data['type_accounting'] = 'cost';
        }

        return view($this->view . '.create', compact(['object', 'data']));
    }

    /**
     * @return JsonResponse
     */
    public function store(Request $request)
    {
        $wr_approve_result = WrAssignTask::query()->find($request->wr_approve_result_id);
        if ($wr_approve_result && !$wr_approve_result->canAccountingService()) {
            return $this->responseErrors('Không có quyền!');
        }

        $wr_accounting_service_request = WrAccountingServiceRequest::query()->find($request->wr_accounting_service_request_id);
        if ($wr_accounting_service_request && !$wr_accounting_service_request->canAccountingService()) {
            return $this->responseErrors('Không có quyền!');
        }

        $storeData = $request->only([
            'wr_service_contract_id',
            'wr_approve_result_id',
            'wr_accounting_service_request_id',
            'customer_id',
            'customer_name',
            'status',
            'total_service',
            'total_cost'
        ]);

        DB::beginTransaction();
        try {
            $object = new WrAccountingService();
            $object->fill($storeData);
            $object->save();
            $object->generateCode('HTDV');
            $services = $request->services;
            $costs = $request->costs;

            if ($services) $object->syncServices($services);
            if ($costs) $object->syncCosts($costs);

            // hach toan
            list($status, $data) = $object->getDataCreateDept();

            // lưu chi tiết tài khoản

            $wr_service_contract = $object->wr_service_contract;
            $contractable_id = $object->wr_service_contract_id;
            if ($wr_service_contract->type == WrServiceContract::PL_BO_SUNG) {
                $contractable_id = $wr_service_contract->parent_id;
            }
            list($status, $message) = AccountDetail::saveAccountDetail($data, $object->id, WrAccountingService::class, $contractable_id, WrServiceContract::class);

            if (!$status) {
                return $this->responseSuccess([], $message);
            }

            $wr_approve_result = $object->wr_approve_result;
            if ($wr_approve_result) {
                $wr_approve_result->status = WrAssignTask::KQ_DA_HACH_TOAN;
                $wr_approve_result->save();
                // update handover date
                if ($wr_service_contract->type == WrServiceContract::PL_BO_SUNG) {
                    $contractable = $wr_service_contract->parent;
                    $contractable->updateHandoverDate();
                } else {
                    $object->wr_service_contract->updateHandoverDate();
                }
            }

            $wr_accounting_service_request = $object->wr_accounting_service_request;
            if ($wr_accounting_service_request) {
                $wr_accounting_service_request->status = WrAccountingServiceRequest::DA_DUYET;
                $wr_accounting_service_request->save();

                $wr_service_contract = $wr_accounting_service_request->wr_service_contract;
                $wr_service_contract_costs = $wr_service_contract->costs;
                foreach ($wr_service_contract_costs as $cost) {
                    if ($wr_service_contract->type == WrServiceContract::HOP_DONG) {
                        $cost->is_repair_completed = 1;
                    }
                    if ($wr_service_contract->type == WrServiceContract::BAO_HANH) {
                        $cost->is_warranty_completed = 1;
                    }
                    $cost->save();
                }
            }


            DB::commit();
            return $this->responseSuccess($object);
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e);
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @return Application|Factory|View
     */
    public function show($id)
    {
        $object = WrAccountingService::getForShow($id);
        return view($this->view . '.show', compact('object'));
    }


}
