<?php

namespace App\Http\Controllers\Sale\Firm;

use App\Http\Controllers\Controller;
use App\Http\Requests\Sale\Firm\Order\PrincipleOrderStoreRequest;
use App\Http\Requests\Sale\Firm\Order\PrincipleOrderUpdateRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Quotation\FirmQuotation;
use App\Services\Sale\Firm\Contract\FirmContractService;
use App\Services\Sale\Firm\Contract\FirmSupportAccountingService;
use App\Services\Sale\Firm\Order\PrincipleOrderService;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Request;

class PrincipleOrderController extends Controller
{
    use ResponseTrait;

    protected $view = 'sale.firm.orders';

    /**
     * @param FirmContractService $firmContractService
     * @return Application|Factory|View
     */
    public function create(FirmContractService $firmContractService)
    {
        $contract_type = FirmContract::HOP_DONG_NGUYEN_TAC;
        $quotation_type = FirmQuotation::BG_HD_NGUYEN_TAC;
        list($templates, $old_templates, $accounts, $provinces, $department_main, $departments_support) = $firmContractService->prepareDataForCreate();
        $department_lead_approve_principle_order = auth()->user()->info->department->department_lead_approve_principle_order ?? false;
        return view($this->view . '.create', compact([
            'templates',
            'accounts',
            'provinces',
            'department_main',
            'departments_support',
            'contract_type',
            'quotation_type',
            'department_lead_approve_principle_order'
        ]));
    }

    /**
     * @param PrincipleOrderStoreRequest $request
     * @param PrincipleOrderService $principleOrderService
     * @return JsonResponse
     */
    public function store(PrincipleOrderStoreRequest $request, PrincipleOrderService $principleOrderService): JsonResponse
    {
        if ($request->parent_contract_id && $request->status == FirmContract::CHO_DUYET) {
            //Kiêm tra xem HĐNT còn hiệu lực không
            $firmContract = FirmContract::query()->find($request->parent_contract_id);
            if ($firmContract) {
                if ($firmContract->status == FirmContract::HET_HIEU_LUC) {
                    return $this->responseErrors('Bạn không thể gữi & duyệt đơn hàng hợp đồng này vì HĐNT đã hết hiệu lực!');
                }
            }
        }
        $firmContract = FirmContract::query()->find($request->parent_contract_id);
        list($isInvalid, $message) = $principleOrderService->validateEmployeeAgent($firmContract->customer_id);
        if ($isInvalid) {
            return $this->responseErrors($message);
        }
        $storeValues = $request->only([
            'parent_contract_id',
            'firm_quotation_id',
            'code',
            'note',
            'status',
            'has_invoice',

            'signer_id',
            'signer_role_id',

            'total_product_discount',
            // vận chuyển
            'delivery_cost',
            'delivery_vat_percent',
            'delivery_vat',

            'market_costs',
            'tabs',
            'groups',
            'revenue_costs',
            'firm_contract_promotions',
            'combo_categories'
        ]);
        DB::beginTransaction();
        try {
            $storeValues['type'] = FirmContract::DON_HANG_NGUYEN_TAC;
            $firm_contract = $principleOrderService->store($storeValues, null);
            $firm_contract->syncImplement($request, FirmContract::class);
            DB::commit();
            $department_lead_approve_principle_order = auth()->user()->info->department->department_lead_approve_principle_order ?? false;
            $redirect = !$department_lead_approve_principle_order ? route('principleOrder.supportAccounting',
                $firm_contract->id) : '';
            return $this->responseSuccess(['redirect' => $redirect]);
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @param FirmContractService $firmContractService
     * @param $id
     * @return Application|Factory|View
     */
    public function show(FirmContractService $firmContractService, $id)
    {
        /** @var FirmContract $firm_contract */
        $firm_contract = FirmContract::query()->findOrFail($id);
        if (!$firm_contract->canView()) {
            return view('not_found');
        }
        $parent_contract = $firmContractService->getDataForPrincipleOrder($firm_contract->parent_contract_id);
        list($templates, $old_templates, $accounts, $provinces) = $firmContractService->prepareDataForCreate($firm_contract);
        $data = $firmContractService->getDataForShow($firm_contract->id);
        $contract_type = FirmContract::DON_HANG_NGUYEN_TAC;
        $firm_contract->getLogApproves($firm_contract->id, FirmContract::class);
        $data['log_approves'] = $firm_contract->log_approves;
        $department_lead_approve_principle_order = auth()->user()->info->department->department_lead_approve_principle_order ?? false;
        return view(
            $this->view . '.show',
            compact([
                'templates',
                'accounts',
                'data',
                'parent_contract',
                'provinces',
                'firm_contract',
                'contract_type',
                'department_lead_approve_principle_order'
            ])
        );
    }

    /**
     * @param FirmContractService $firmContractService
     * @param $id
     * @return Application|Factory|View
     */
    public function edit(FirmContractService $firmContractService, $id)
    {
        /** @var FirmContract $firm_contract */
        $firm_contract = FirmContract::query()->findOrFail($id);
        if (!$firm_contract->canEdit()) {
            return view('not_found');
        }
        $parent_contract = $firmContractService->getDataForPrincipleOrder($firm_contract->parent_contract_id);
        list($templates, $old_templates, $accounts, $provinces, $department_main, $departments_support) = $firmContractService->prepareDataForCreate($firm_contract);
        $data = $firmContractService->getDataForEdit($firm_contract->id);
        $data['department_main'] = $department_main;
        $data['departments_support'] = $departments_support;
        $contract_type = $firm_contract->type;
        $quotation_type = $contract_type == FirmContract::HOP_DONG ? FirmQuotation::BG_HANG : FirmQuotation::BG_DU_AN;

        $firm_contract->getLogApproves($firm_contract->id, FirmContract::class);
        $data['log_approves'] = $firm_contract->log_approves;
        $department_lead_approve_principle_order = auth()->user()->info->department->department_lead_approve_principle_order ?? false;
        return view(
            $this->view . '.edit',
            compact([
                'templates',
                'accounts',
                'data',
                'parent_contract',
                'provinces',
                'firm_contract',
                'contract_type',
                'quotation_type',
                'department_lead_approve_principle_order'
            ])
        );
    }

    /**
     * @param $id
     * @param PrincipleOrderUpdateRequest $request
     * @param PrincipleOrderService $principleOrderService
     * @return Application|Factory|JsonResponse|View
     */
    public function update($id, PrincipleOrderUpdateRequest $request, PrincipleOrderService $principleOrderService)
    {
        /** @var FirmContract $firm_contract */
        $firm_contract = FirmContract::query()->findOrFail($id);
        if (!$firm_contract->canEdit()) {
            return view('not_found');
        }

        if ($firm_contract->parent_contract_id && $request->status == FirmContract::CHO_DUYET) {
            //Kiêm tra xem HĐNT còn hiệu lực không
            $firmContract = FirmContract::query()->find($request->parent_contract_id);
            if ($firmContract) {
                if ($firmContract->status == FirmContract::HET_HIEU_LUC) {
                    return $this->responseErrors('Bạn không thể gữi & duyệt đơn hàng hợp đồng này vì HĐNT đã hết hiệu lực!');
                }
            }
        }

        list($isInvalid, $message) = $principleOrderService->validateEmployeeAgent($firm_contract->customer_id);
        if ($isInvalid) {
            return $this->responseErrors($message);
        }

        $storeValues = $request->only([
            'parent_contract_id',
            'firm_quotation_id',
            'code',
            'note',
            'status',
            'has_invoice',

            'signer_id',
            'signer_role_id',

            'total_product_discount',
            // vận chuyển
            'delivery_cost',
            'delivery_vat_percent',
            'delivery_vat',

            'market_costs',
            'tabs',
            'groups',
            'revenue_costs',
            'firm_contract_promotions',
            'combo_categories'
        ]);

        DB::beginTransaction();
        try {
            $principleOrderService->update($firm_contract, $storeValues);
            DB::commit();
            $department_lead_approve_principle_order = auth()->user()->info->department->department_lead_approve_principle_order ?? false;
            $redirect = !$department_lead_approve_principle_order ? route('principleOrder.supportAccounting',
                $firm_contract->id) : '';
            return $this->responseSuccess(['redirect' => $redirect]);
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @param FirmSupportAccountingService $firmSupportAccountingService
     * @param $id
     * @return Application|Factory|View
     */
    public function supportAccounting(FirmSupportAccountingService $firmSupportAccountingService, $id)
    {
        /** @var FirmContract $contract */
        $contract = FirmContract::query()->with('customer')->findOrFail($id);

        if (!$contract->canView()) {
            return view('not_found');
        }
        $support_accounting = $firmSupportAccountingService->getAccountingInfo($contract);
        $contract->getLogApproves($contract->id, FirmContract::class);
        $title = 'Hỗ trợ hạch toán';
        $support_accounting['type'] = $contract->type;
        return view($this->view . '.support-accounting', compact(['contract', 'support_accounting', 'title']));
    }

}
