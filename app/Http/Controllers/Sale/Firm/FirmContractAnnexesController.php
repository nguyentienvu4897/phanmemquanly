<?php

namespace App\Http\Controllers\Sale\Firm;

use App\Datatables\Sale\Firm\FirmContractAnnexDatatable;
use App\Datatables\Sale\Firm\FirmContractDatatable;
use App\ExcelExports\FirmContractExportExcel;
use App\Helpers\NotificationHelper;
use App\Http\Requests\Sale\Firm\Annex\FirmContractAnnexStoreRequest;
use App\Http\Requests\Sale\Firm\Annex\FirmContractAnnexUpdateRequest;
use App\Http\Traits\ResponseTrait;
use App\Jobs\FirmContractExportMailJob;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Services\Sale\Firm\Contract\FirmContractAnnexService;
use App\Services\Sale\Firm\Contract\FirmContractService;
use Carbon\Carbon;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class FirmContractAnnexesController
{
    use ResponseTrait;

    protected $view = 'sale.firm.annexes';
    protected $route = 'firmContractAnnexes';

    /**
     * @return Application|Factory|View
     */
    public function index(Request $request)
    {
        $type = $request->type ?: 'index';
        $contract_type = $request->get('contract_type', FirmContract::PL_GIAM);
        if ($contract_type != FirmContract::HDDA_PLG && $contract_type != FirmContract::DHNT_PLG && $contract_type != FirmContract::DON_HANG_NGUYEN_TAC)
            $contract_type = FirmContract::PL_GIAM;
        return view($this->view . '.index', compact(['type', 'contract_type']));
    }

    /**
     * @param Request $request
     * @param FirmContractAnnexDatatable $firmContractAnnexDatatable
     * @return mixed
     */
    public function searchData(Request $request, FirmContractAnnexDatatable $firmContractAnnexDatatable)
    {
        return $firmContractAnnexDatatable->dataTable($request);
    }

    /**
     * @param Request $request
     * @param FirmContractAnnexService $firmContractAnnexService
     * @return Application|Factory|View
     */
    public function create(Request $request, FirmContractAnnexService $firmContractAnnexService)
    {
        $parent_contract = $firmContractAnnexService->getDataForAnnex($request->get('firm_contract_id'));
        $contract_type = $request->get('contract_type', FirmContract::PL_GIAM);
        if (in_array($contract_type, [FirmContract::HOP_DONG, FirmContract::PL_BO_SUNG, FirmContract::PL_GIAM])) {
            $contract_type = FirmContract::PL_GIAM;
        } elseif (in_array($contract_type, [FirmContract::DON_HANG_NGUYEN_TAC, FirmContract::DHNT_PLG])) {
            $contract_type = FirmContract::DHNT_PLG;
        } else {
            $contract_type = FirmContract::HDDA_PLG;
        }
        if (!$parent_contract) return view('not_found');
        list($templates, $provinces) = $firmContractAnnexService->prepareDataForCreate();
        return view($this->view . ($contract_type == FirmContract::DHNT_PLG ? '.principle' : '') . '.create', compact([
            'parent_contract',
            'templates',
            'provinces',
            'contract_type'
        ]));
    }

    /**
     * @param FirmContractAnnexStoreRequest $request
     * @param FirmContractAnnexService $firmContractAnnexService
     * @return JsonResponse
     */
    public function store(FirmContractAnnexStoreRequest $request, FirmContractAnnexService $firmContractAnnexService): JsonResponse
    {
        $storeValues = $request->only([
            'type',
            'parent_contract_id',
            'code',
            'note',
            'status',

            'template_id',
            'template',

            // hàng hóa
            'total_product_cost',
            'total_product_extra',
            'total_product_discount',
            'total_product_before_vat',
            'total_product_vat',
            'total_product_after_vat',
            // Dịch vụ đi kèm
            'total_revenue_cost',
            'total_revenue_extra',
            'total_revenue_discount',
            'total_revenue_before_vat',
            'total_revenue_vat',
            'total_revenue_after_vat',
            // Chi phí khác
            'total_other_cost',
            'total_other_extra',
            'total_other_discount',
            'total_other_before_vat',
            'total_other_vat',
            'total_other_after_vat',
            // Vận chuyển
            'contract_delivery_cost',
            'delivery_decrease_annex',
            'delivery_after_decrease_annex',
            'delivery_cost',
            'delivery_extra',
            'delivery_discount',
            'delivery_before_vat',
            'delivery_vat',
            'delivery_after_vat',
            // tổng hợp
            'total_cost',
            'total_extra',
            'total_discount',
            'total_before_vat',
            'total_vat',
            'total_after_vat',

            'vat_extra_cost_percent',
            'vat_extra_cost',
            'total_market_costs',
            'total_before_adjustment',

            'products',
            'revenue_costs',
            'costs'
        ]);
        DB::beginTransaction();
        try {
            $firmContractAnnexService->store($storeValues);
            DB::commit();
            return $this->responseSuccess();
        } catch (Exception $e) {
            dd($e);
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @param FirmContractAnnexService $firmContractAnnexService
     * @param $id
     * @return Application|Factory|View
     */
    public function show(FirmContractAnnexService $firmContractAnnexService, $id)
    {
        /** @var FirmContract $firm_contract */
        $firm_contract = FirmContract::query()->findOrFail($id);
        if (!$firm_contract->canView()) {
            return view('not_found');
        }
        list($templates, $provinces) = $firmContractAnnexService->prepareDataForCreate();
        $data = $firmContractAnnexService->getDataForShow($firm_contract->id);
        return view(
            $this->view . ($firm_contract->type == FirmContract::DHNT_PLG ? '.principle' : '') . '.show',
            compact(['templates', 'data', 'provinces', 'firm_contract'])
        );
    }

    /**
     * @param FirmContractAnnexService $firmContractAnnexService
     * @param $id
     * @return Application|Factory|View
     */
    public function edit(FirmContractAnnexService $firmContractAnnexService, $id)
    {
        /** @var FirmContract $firm_contract */
        $firm_contract = FirmContract::query()->findOrFail($id);
        if (!$firm_contract->canEdit()) {
            return view('not_found');
        }
        $parent_contract = $firmContractAnnexService->getDataForAnnex($firm_contract->parent_contract_id);
        list($templates, $provinces) = $firmContractAnnexService->prepareDataForCreate();
        $data = $firmContractAnnexService->getDataForEdit($firm_contract->id, $parent_contract);
        $contract_type = $firm_contract->type;
        return view(
            $this->view . ($contract_type == FirmContract::DHNT_PLG ? '.principle' : '') . '.edit',
            compact(['templates', 'data', 'provinces', 'parent_contract', 'firm_contract', 'contract_type'])
        );
    }

    /**
     * @param $id
     * @param FirmContractAnnexUpdateRequest $request
     * @param FirmContractAnnexService $firmContractAnnexService
     * @return Application|Factory|JsonResponse|View
     */
    public function update($id, FirmContractAnnexUpdateRequest $request, FirmContractAnnexService $firmContractAnnexService)
    {
        /** @var FirmContract $firm_contract */
        $firm_contract = FirmContract::query()->findOrFail($id);
        if (!$firm_contract->canEdit()) {
            return view('not_found');
        }

        $storeValues = $request->only([
            'note',
            'status',

            'template_id',
            'template',

            // hàng hóa
            'total_product_cost',
            'total_product_extra',
            'total_product_discount',
            'total_product_before_vat',
            'total_product_vat',
            'total_product_after_vat',
            // Dịch vụ đi kèm
            'total_revenue_cost',
            'total_revenue_extra',
            'total_revenue_discount',
            'total_revenue_before_vat',
            'total_revenue_vat',
            'total_revenue_after_vat',
            // Chi phí khác
            'total_other_cost',
            'total_other_extra',
            'total_other_discount',
            'total_other_before_vat',
            'total_other_vat',
            'total_other_after_vat',
            // Vận chuyển
            'contract_delivery_cost',
            'delivery_decrease_annex',
            'delivery_after_decrease_annex',
            'delivery_cost',
            'delivery_extra',
            'delivery_discount',
            'delivery_before_vat',
            'delivery_vat',
            'delivery_after_vat',
            // tổng hợp
            'total_cost',
            'total_extra',
            'total_discount',
            'total_before_vat',
            'total_vat',
            'total_after_vat',

            'vat_extra_cost_percent',
            'vat_extra_cost',
            'total_market_costs',
            'total_before_adjustment',

            'products',
            'revenue_costs',
            'costs'
        ]);

        DB::beginTransaction();
        try {
            $firmContractAnnexService->update($firm_contract, $storeValues);
            DB::commit();
            return $this->responseSuccess();
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @param $id
     * @param Request $request
     * @param FirmContractAnnexService $firmContractAnnexService
     * @return JsonResponse
     */
    public function approve($id, Request $request, FirmContractAnnexService $firmContractAnnexService): JsonResponse
    {
        /** @var FirmContract $contract */
        $contract = FirmContract::query()->findOrFail($id);
        if (!$contract->canApprove()) {
            return $this->responseErrors('Bạn không có quyền duyệt hiệu lực hợp đồng này!');
        }

        DB::beginTransaction();
        try {
            $current_user = auth()->user();
            $contract->status = $request->get('status');
            $contract->approved_time = Carbon::now();
            $contract->approver_id = $current_user->id;
            $contract->save();

            $title = FirmContract::TITLE[$contract->type];
            if ($contract->status == FirmContract::CO_HIEU_LUC) {
                list($status, $message) = $firmContractAnnexService->validateProductsAndCosts($contract->parent_contract_id,
                    $contract->products->toArray(), $contract->all_costs->toArray());
                if (!$status) {
                    return $this->responseErrors($message);
                }
                $firmContractAnnexService->approve($contract);
                $url = route($this->route . ".show", $contract->id, false);
                $content = $current_user->fullname . " đã duyệt hiệu lực $title của bạn.";
            } else {
                $url = route($this->route . ".edit", $contract->id, false);
                $content = $current_user->fullname . " không duyệt hiệu lực $title của bạn.";
            }
            NotificationHelper::sendNotify($request->approver_id ?: $contract->created_by, $url, $content);
            DB::commit();
            return $this->responseSuccess("Thành công!");
        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e);
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @param $id
     * @return RedirectResponse
     */
    public function delete($id): RedirectResponse
    {
        /** @var FirmContract $contract */
        $contract = FirmContract::findOrFail($id);
        if (!$contract->canDelete()) {
            $message = array(
                "message" => "Không thể xóa!",
                "alert-type" => "warning"
            );
            return redirect()->route($this->view . '.index')->with($message);
        }

        $contract->removeFromDB();

        $message = array(
            "message" => "Thao tác thành công!",
            "alert-type" => "success"
        );
        return redirect()->route($this->route . '.index')->with($message);
    }

    public function exportList(Request $request) {
        $objects = FirmContractDatatable::searchByFilter($request)->get();

        if (count($objects) < 3000) {
            $printService = new FirmContractService();
            $result = $printService->getDataForExport($objects, $request);
            $title = '';
            if($request->contract_type == FirmContract::PL_GIAM) {
                $title = 'danh_sach_phu_luc_giam_hop_dong_ban_vat_tu_hang_hoa_thiet_bi.xlsx';
            } else if($request->contract_type == FirmContract::HDDA_PLG) {
                $title = 'danh_sach_phu_luc_giam_hop_dong_du_an.xlsx';
            } else if($request->contract_type == FirmContract::DHNT_PLG) {
                $title = 'danh_sach_phu_luc_giam_don_hang_nguyen_tac.xlsx';
            }

            return (new FirmContractExportExcel())
                ->forData($result)
                ->download($title);
        } else {
            $user = auth()->user();
            FirmContractExportMailJob::dispatch($user, $objects, $request);
            $message = array(
                "message" => "Danh sách phụ lục giảm hợp đồng bán vật tư, hàng hóa, thiết bị sẽ được gửi về mail sau ít phút!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        }
    }

}
