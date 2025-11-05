<?php

namespace App\Http\Controllers\Sale\Firm;

use App\Employee;
use App\Helpers\CmcS3Helper;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Sale\Firm\Contract\FirmContractApproveRequest;
use App\Http\Requests\Sale\Firm\Contract\ZTPrincipleContractStoreRequest;
use App\Http\Requests\Sale\Firm\Contract\ZTPrincipleContractUpdateRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Sale\ContractApproveHistory;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Quotation\FirmQuotation;
use App\Model\Warehouse\BorrowSellRequest;
use App\Model\Warehouse\ProductExportRequest;
use App\Services\Sale\ContractApproveHistoryService;
use App\Services\Sale\Firm\Contract\ZTFirmContractService;
use App\Services\Sale\Firm\Contract\ZTFirmSupportAccountingService;
use Carbon\Carbon;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use stdClass;
use Response;
use Validator;

class ZtPrincipleContractController extends Controller
{
    use ResponseTrait;

    protected $view = 'sale.firm.ztect_contracts';
    protected $route = 'firmContract';

    /**
     * @param ZTFirmContractService $ZTFirmContractService
     * @return Application|Factory|View
     */
    public function create(ZTFirmContractService $ZTFirmContractService)
    {
        $contract_type = FirmContract::HOP_DONG_NGUYEN_TAC;
        $quotation_type = FirmQuotation::BG_HD_NGUYEN_TAC;
        // Lấy danh sách hợp đồng nguyên tắc có hiệu lực
        $dataContracts = FirmContract::query()
            ->select(['customer_id', 'price_type'])
            ->where('status', FirmContract::CO_HIEU_LUC)
            ->where('type', FirmContract::HOP_DONG_NGUYEN_TAC)
            ->orderByDesc('created_at')
            ->get();

        list($templates, $accounts, $provinces, $department_main, $departments_support) = $ZTFirmContractService->prepareDataForCreate();
        $employees = Employee::leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->leftJoin('departments', 'employee_infos.department_id', '=', 'departments.id')
            ->select([
                'employees.id',
                'employee_infos.fullname as name',
                'employee_infos.department_id',
                'employee_infos.company_id',
                'employee_infos.address',
                'employee_infos.telephone',
                'departments.code as department_code'
            ])
            ->whereHas('info', function ($q) {
                $q->where('employee_infos.status', 1);
            })
            ->where('employees.id', '!=', auth()->user()->id)
            ->distinct()
            ->get();
        return view($this->view . '.principle.create', compact([
            'templates',
            'accounts',
            'provinces',
            'department_main',
            'departments_support',
            'contract_type',
            'quotation_type',
            'dataContracts',
            'employees'
        ]));
    }

    /**
     * @param ZTPrincipleContractStoreRequest $request
     * @param ZTFirmContractService $ZTFirmContractService
     * @return JsonResponse
     */
    public function store(ZTPrincipleContractStoreRequest $request, ZTFirmContractService $ZTFirmContractService)
    {
        list($isInvalid, $message) = $ZTFirmContractService->validateDifferencePrice($request);
        if ($isInvalid) {
            return $this->responseErrors($message);
        }

        $storeValues = $request->only([
            'firm_quotation_id',
            'code_input',
            'note',
            'price_type',
            'status',
            'guarantee',
            'need_install',
            'has_invoice',
            'contract_type_print',
            'customer_id',
            'customer_name',
            'customer_type',
            'customer_address',
            'customer_mobile',
            'customer_fax',
            'customer_contact_name',
            'contact_address',
            'customer_contact_phone',
            'until_date',

            'customer_deputy_id',
            'deputy_name',
            'deputy_role',

            'account_number',
            'account_name',
            'bank_name',
            'bank_branch',
            'bank_province_id',

            'identity_card_number',
            'identity_card_date',
            'identity_card_place',

            'signer_id',
            'signer_role_id',
            'company_account_id',

            'template',
            'template_print_product',

            'credit_limit',
            'payment_method',
            'duration_payment_day',
            'payment_slow_limit',
            'payment_method_content',

            'total_product_discount',
            // vận chuyển
            'delivery_extra',
            'delivery_discount_percent',
            'delivery_discount',

            'vat_extra_cost_percent',
            'vat_extra_cost',

            'market_costs',
            'tabs',
            'groups',
            'revenue_costs',
            'costs',
            'contract_process_payments',
            'collaborators',
            'firm_contract_promotions',
            'combo_categories',
            'attachments',
            'is_market'
        ]);
        DB::beginTransaction();
        try {
            /** @var FirmQuotation $quotation */
            $quotation = FirmQuotation::query()->where('id', $storeValues['firm_quotation_id'])->firstOrFail();
            if (!$quotation->canCreateContract()) {
                return $this->responseErrors('Báo giá đã chọn không hợp lệ');
            }
            $storeValues['type'] = FirmContract::HOP_DONG_NGUYEN_TAC;
            $firm_contract = $ZTFirmContractService->store($storeValues, $quotation);
            $rsl = $firm_contract->syncImplement($request, FirmContract::class);
            if ($rsl === false) {
                return $this->responseErrors("Tổng % hưởng phải đủ 100%", ["departments_support" => []]);
            }
            DB::commit();
            return $this->responseSuccess();
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @param ZTFirmContractService $ZTFirmContractService
     * @param $id
     * @return Application|Factory|View
     */
    public function show(ZTFirmContractService $ZTFirmContractService, $id)
    {
        /** @var FirmContract $firm_contract */
        $firm_contract = FirmContract::query()->findOrFail($id);
        if (!$firm_contract->canView()) {
            return view('not_found');
        }
        list($templates, $accounts, $provinces, $department_main, $departments_support) = $ZTFirmContractService->prepareDataForCreate($firm_contract);
        $data = $ZTFirmContractService->getDataForShow($firm_contract->id);
        $data['department_main'] = $department_main;
        $data['departments_support'] = $departments_support;
        $firm_quotation = $firm_contract->firm_quotation;
        $contract_type = $firm_contract->type;

        $firm_contract->getLogApproves($firm_contract->id, FirmContract::class);
        $data['log_approves'] = $firm_contract->log_approves;
        $employees = Employee::leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->leftJoin('departments', 'employee_infos.department_id', '=', 'departments.id')
            ->select([
                'employees.id',
                'employee_infos.fullname as name',
                'employee_infos.department_id',
                'employee_infos.company_id',
                'employee_infos.address',
                'employee_infos.telephone',
                'departments.code as department_code'
            ])
            ->whereHas('info', function ($q) {
                $q->where('employee_infos.status', 1);
            })
            ->distinct()
            ->get();
        return view(
            $this->view . '.principle.show',
            compact(['templates', 'accounts', 'data', 'firm_quotation', 'provinces', 'firm_contract', 'contract_type', 'employees'])
        );
    }

    /**
     * @param ZTFirmContractService $ZTFirmContractService
     * @param $id
     * @return Application|Factory|JsonResponse|View
     */
    public function getExportSummary(ZTFirmContractService $ZTFirmContractService, $id)
    {
        /** @var FirmContract $firm_contract */
        $firm_contract = FirmContract::query()->findOrFail($id);
        if (!$firm_contract->canView()) {
            return view('not_found');
        }
        return successResponse("", $ZTFirmContractService->getExportSummary($firm_contract));
    }

    /**
     * @param ZTFirmContractService $ZTFirmContractService
     * @param $id
     * @return Application|Factory|View
     */
    public function edit(ZTFirmContractService $ZTFirmContractService, $id)
    {
        /** @var FirmContract $firm_contract */
        $firm_contract = FirmContract::query()->findOrFail($id);
        if (!$firm_contract->canEdit()) {
            return view('not_found');
        }
        list($templates, $accounts, $provinces, $department_main, $departments_support) = $ZTFirmContractService->prepareDataForCreate($firm_contract);
        $data = $ZTFirmContractService->getDataForEdit($firm_contract->id);
        $data['department_main'] = $department_main;
        $data['departments_support'] = $departments_support;
        $firm_quotation = $firm_contract->firm_quotation;
        $contract_type = $firm_contract->type;
        $quotation_type = $contract_type == FirmContract::HOP_DONG ? FirmQuotation::BG_HANG : FirmQuotation::BG_DU_AN;

        $firm_contract->getLogApproves($firm_contract->id, FirmContract::class);
        $data['log_approves'] = $firm_contract->log_approves;

        $employees = Employee::leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->leftJoin('departments', 'employee_infos.department_id', '=', 'departments.id')
            ->select([
                'employees.id',
                'employee_infos.fullname as name',
                'employee_infos.department_id',
                'employee_infos.company_id',
                'employee_infos.address',
                'employee_infos.telephone',
                'departments.code as department_code'

            ])
            ->whereHas('info', function ($q) {
                $q->where('employee_infos.status', 1);
            })
            ->where('employees.id', '!=', auth()->user()->id)
            ->distinct()
            ->get();

        // Lấy danh sách hợp đồng nguyên tắc có hiệu lực
        $dataContracts = FirmContract::query()
            ->select(['customer_id', 'price_type'])
            ->where('id', '!=', $firm_contract->id)
            ->where('status', FirmContract::CO_HIEU_LUC)
            ->where('type', FirmContract::HOP_DONG_NGUYEN_TAC)
            ->orderByDesc('created_at')
            ->get();
        return view(
            $this->view . '.principle.edit',
            compact([
                'templates',
                'accounts',
                'data',
                'firm_quotation',
                'provinces',
                'firm_contract',
                'contract_type',
                'quotation_type',
                'dataContracts',
                'employees'
            ])
        );
    }

    /**
     * @param $id
     * @param ZTPrincipleContractUpdateRequest $request
     * @param ZTFirmContractService $ZTFirmContractService
     * @return Application|Factory|JsonResponse|View
     */
    public function update($id, ZTPrincipleContractUpdateRequest $request, ZTFirmContractService $ZTFirmContractService)
    {
        /** @var FirmContract $firm_contract */
        $firm_contract = FirmContract::query()->findOrFail($id);
        if (!$firm_contract->canEdit()) {
            return view('not_found');
        }

        $storeValues = $request->only([
            'firm_quotation_id',
            'code_input',
            'note',
            'price_type',
            'status',
            'guarantee',
            'need_install',
            'has_invoice',
            'contract_type_print',
            'until_date',

            'customer_id',
            'customer_name',
            'customer_type',
            'customer_address',
            'customer_mobile',
            'customer_fax',
            'customer_contact_name',
            'contact_address',
            'customer_contact_phone',

            'customer_deputy_id',
            'deputy_name',
            'deputy_role',

            'account_number',
            'account_name',
            'bank_name',
            'bank_branch',
            'bank_province_id',

            'identity_card_number',
            'identity_card_date',
            'identity_card_place',

            'signer_id',
            'signer_role_id',
            'company_account_id',

            'template',
            'template_print_product',

            'credit_limit',
            'payment_method',
            'duration_payment_day',
            'payment_slow_limit',
            'payment_method_content',

            'total_product_discount',
            // vận chuyển
            'delivery_extra',
            'delivery_discount_percent',
            'delivery_discount',

            'vat_extra_cost_percent',
            'vat_extra_cost',

            'market_costs',
            'tabs',
            'groups',
            'revenue_costs',
            'costs',
            'contract_process_payments',
            'collaborators',
            'firm_contract_promotions',
            'combo_campaigns',
            'attachments',
            'is_market'
        ]);

        DB::beginTransaction();
        try {
            $quotation = FirmQuotation::query()->where('id', $storeValues['firm_quotation_id'])->firstOrFail();
            $firm_contract = $ZTFirmContractService->update($firm_contract, $storeValues, $quotation);

            $rsl = $firm_contract->syncImplement($request, FirmContract::class);
            if ($rsl === false) {
                return $this->responseErrors("Tổng % hưởng phải đủ 100%", ["departments_support" => []]);
            }
            DB::commit();
            return $this->responseSuccess();
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @param ZTFirmSupportAccountingService $firmSupportAccountingService
     * @param $id
     * @return Application|Factory|View
     */
    public function supportAccounting(ZTFirmSupportAccountingService $firmSupportAccountingService, $id)
    {
        ini_set('max_execution_time', 300);
        /** @var FirmContract $contract */
        $contract = FirmContract::query()->with('customer')->findOrFail($id);
        if (!$contract->canView()) {
            return view('not_found');
        }
        $support_accounting = $firmSupportAccountingService->getAccountingInfo($contract);
        $products_under_net_price = $support_accounting['products_under_net_price'];
        $contract->getLogApproves($contract->id, FirmContract::class);
        $isPreview = $contract->status != FirmContract::CHO_DUYET;
        if ($contract->type == FirmContract::HOP_DONG_DU_AN) {
            $title = 'Phân tích giá';
        } else {
            $title = 'Hỗ trợ hạch toán';
        }
         // Lấy danh sách hợp đồng nguyên tắc có hiệu lực
         $dataContracts = FirmContract::query()
            ->select(['customer_id', 'price_type'])
            ->where('id', '!=', $contract->id)
            ->where('status', FirmContract::CO_HIEU_LUC)
            ->where('customer_id', $contract->customer_id)
            ->where('price_type', $contract->price_type)
            ->where('type', FirmContract::HOP_DONG_NGUYEN_TAC)
            ->orderByDesc('created_at')
            ->get();
        $support_accounting['type'] = $contract->type;
        ini_set('max_execution_time', 30);
        return view('sale.firm.ztect_contracts.principle.approve',
            compact(['contract', 'support_accounting', 'isPreview', 'title', 'products_under_net_price', 'dataContracts']));
    }

    /**
     * @param $id
     * @param FirmContractApproveRequest $request
     * @param ZTFirmSupportAccountingService $firmSupportAccountingService
     * @param ZTFirmContractService $ZTFirmContractService
     * @return JsonResponse
     */
    public function approve(
        $id,
        FirmContractApproveRequest $request,
        ZTFirmSupportAccountingService $firmSupportAccountingService,
        ZTFirmContractService $ZTFirmContractService
    ): JsonResponse {
        /** @var FirmContract $contract */
        $contract = FirmContract::query()->findOrFail($id);
        if (!$contract->canPreApprove()) {
            return $this->responseErrors('Bạn không có quyền duyệt hiệu lực hợp đồng này!');
        }
        $data = $request->only([
            'source_of_capital',
            'discount_tndn_percent',
            'redundancy_cost',
            'department_main',
            'departments_support',
            'total_contract_execution_costs',
            'contract_execution_costs'
        ]);
        DB::beginTransaction();
        try {
            $current_user = auth()->user();

            if ($request->approver_id) {
                $contract->approver_id = $request->approver_id;
            } else {
                $contract->status = $request->status ? FirmContract::CO_HIEU_LUC : FirmContract::TU_CHOI;

                if ($contract->status == FirmContract::CO_HIEU_LUC && !$contract->approver_id) {
                    if ($ZTFirmContractService->hasProductAdjustmentPrice($contract)) {
                        return $this->responseErrors("Hợp đồng có hàng điều chỉnh giá. Vui lòng chuyển duyệt BGD");
                    }
                    if ($contract->type == FirmContract::HDNT_PLBS) {
                        list($products_under_net_price) = $firmSupportAccountingService->getProductsUnderNetPrice($contract);
                        if (count($products_under_net_price)) {
                            return $this->responseErrors("PLBS có hàng bán dưới giá net. Vui lòng chuyển duyệt BGD");
                        }
                    }
                }
                $contract->approve_comment = $request->status ? $request->note : null;
                $contract->approved_time = Carbon::now();
                if (!$contract->approver_id)
                    $contract->approver_id = $current_user->id;
            }

            if ($contract->status == FirmContract::CO_HIEU_LUC || $contract->status == FirmContract::CHO_DUYET) {
                $contract_ = clone $contract;
                $firmSupportAccountingService->calculate($contract_, $data,
                    $contract->status == FirmContract::CO_HIEU_LUC);
            } elseif ($contract->status == FirmContract::TU_CHOI) {
                $contract->approver_id = null;
                $contract->support_accounting()->update(['status' => 0]);
            }
            $contract->save();

            // Chuyển các trạng thái phiếu khác về hết hiệu lực
            if ($contract->status == FirmContract::CO_HIEU_LUC && $contract->type == FirmContract::HOP_DONG_NGUYEN_TAC) {
                $dataContracts = FirmContract::query()
                    ->where('id', '!=', $contract->id)
                    ->where('status', FirmContract::CO_HIEU_LUC)
                    ->where('type', FirmContract::HOP_DONG_NGUYEN_TAC)
                    ->where('customer_id', $contract->customer_id)
                    ->where('price_type', $contract->price_type)
                    ->orderByDesc('created_at')
                    ->get();
                // Cập nhật trạng thái của từng hợp đồng
                foreach ($dataContracts as $c) {
                    // Kiểm tra đơn hàng hiệu lực và có phiếu xuất hàng hàng là không
                    $dataForms = FirmContract::query()
                        ->where('parent_contract_id', $c->id)
                        ->where('status', FirmContract::CO_HIEU_LUC)
                        ->where('type', FirmContract::DON_HANG_NGUYEN_TAC)
                        ->get();
                    foreach ($dataForms as $f) {
                        // Kiểm tra xuất bán
                        $exports = ProductExportRequest::where('firm_contract_id', $f->id)
                            ->where('status', '!=', ProductExportRequest::DANG_TAO)
                            ->first();
                        $flag = false;
                        if ($exports) {
                            $flag = true;
                        }
                        // Kiểm tra xuất bán hàng mượn
                        $exportBuy = BorrowSellRequest::where('contractable_type', FirmContract::class)
                            ->where('contractable_id', $f->id)
                            ->where('status', '!=', 3)
                            ->first();
                        if ($exportBuy) {
                                $flag = true;
                        }
                        if ($flag === false) {
                            $f->status = FirmContract::HET_HIEU_LUC;
                            $f->save();
                        }
                    }

                    // Kiểm tra PLBS
                    $dataAnnexes = FirmContract::query()
                        ->where('parent_contract_id', $c->id)
                        ->where('status', FirmContract::CO_HIEU_LUC)
                        ->where('type', FirmContract::HDNT_PLBS)
                        ->get();
                    foreach ($dataAnnexes as $an) {
                        $an->status = FirmContract::HET_HIEU_LUC;
                        $an->save();
                    }
                    $c->status = FirmContract::HET_HIEU_LUC;
                    $c->save();
                }
            }

            $title = FirmContract::TITLE[$contract->type];
            if ($contract->type == FirmContract::HDNT_PLBS) {
                $routeName = 'firmContractAdditionAnnexes';
            } else {
                $routeName = 'principleContract';
            }
            if ($contract->status == FirmContract::CO_HIEU_LUC) {
                ContractApproveHistoryService::saveLogApprove($contract->id, FirmContract::class, $request->note,
                    ContractApproveHistory::DUYET);
                $url = route($routeName . ".show", $contract->id, false);
                $content = $current_user->fullname . " đã duyệt hiệu lực $title của bạn.";
            } elseif ($contract->status == FirmContract::CHO_DUYET) {
                ContractApproveHistoryService::saveLogApprove($contract->id, FirmContract::class, $request->note,
                    ContractApproveHistory::CHUYEN_DUYET);
                $url = route($routeName . ".supportAccounting", $contract->id, false);
                $content = "Bạn có một $title cần duyệt hiệu lực từ " . $current_user->fullname;
            } else {
                ContractApproveHistoryService::saveLogApprove($contract->id, FirmContract::class, $request->note,
                    ContractApproveHistory::KHONG_DUYET);
                $url = route($routeName . ".edit", $contract->id, false);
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

    public function denyApprove(Request $request, $id){

        $contract = FirmContract::query()->findOrFail($id);
//        if (!$contract->canApprove()) {
//            return $this->responseErrors('Bạn không có quyền duyệt hiệu lực hợp đồng này!');
//        }

        $title = FirmContract::TITLE[$contract->type];
        if ($contract->type == FirmContract::HDNT_PLBS) {
            $routeName = 'firmContractAdditionAnnexes';
        } else {
            $routeName = 'principleContract';
        }
        $current_user = auth()->user();

        $contract->status = FirmContract::TU_CHOI;
        $contract->approver_id = null;
        $contract->save();

        $contract->support_accounting()->update(['status' => 0]);

        ContractApproveHistoryService::saveLogApprove($contract->id, FirmContract::class, $request->note,
            ContractApproveHistory::KHONG_DUYET);
        $url = route($routeName . ".edit", $contract->id, false);
        $content = $current_user->fullname . " không duyệt hiệu lực $title của bạn.";
        NotificationHelper::sendNotify($request->approver_id ?: $contract->created_by, $url, $content);

        return $this->responseSuccess("Thành công!");

    }

    public function denyExtend(Request $request, $id){

        $contract = FirmContract::query()->findOrFail($id);
       if (!$contract->canExtendApproved()) {
           return $this->responseErrors('Bạn không có từ chối duyệt hiệu lực hợp đồng này!');
       }

        $current_user = auth()->user();
        $contract->comment_extend = $request->note;
        $contract->status = FirmContract::HET_HIEU_LUC;

        $contract->save();

        //$contract->support_accounting()->update(['status' => 0]);

        // ContractApproveHistoryService::saveLogApprove($contract->id, FirmContract::class, $request->note,
        //     ContractApproveHistory::KHONG_DUYET);
        $url = route("principleContract.show", $contract->id);
        $content = $current_user->fullname . " không duyệt gia hạn hợp đồng nguyên tắc của bạn.";
        NotificationHelper::sendNotify($contract->created_by, $url, $content);

        return $this->responseSuccess("Thành công!");

    }

    public function approvedExtend(Request $request, $id){

        $contract = FirmContract::query()->findOrFail($id);
    //    if (!$contract->canExtendApproved()) {
    //        return $this->responseErrors('Bạn có quyền duyệt hiệu lực hợp đồng này!');
    //    }

        $current_user = auth()->user();
        $contract->status = FirmContract::CO_HIEU_LUC;
        $contract->save();

        //$contract->support_accounting()->update(['status' => 0]);

        // ContractApproveHistoryService::saveLogApprove($contract->id, FirmContract::class, $request->note,
        //     ContractApproveHistory::KHONG_DUYET);
        $url = route("principleContract.show", $contract->id);
        $content = $current_user->fullname . " Đã duyệt gia hạn hợp đồng nguyên tắc của bạn.";
        NotificationHelper::sendNotify($contract->created_by, $url, $content);

        return $this->responseSuccess("Thành công!");

    }

    public function deleteFile(Request $request, $id) {
        $json = new stdClass();
        $object = FirmContract::findOrFail($id);
        if (!$object->canEdit()) {
            $json->success = false;
            $json->message = "Không có quyền";
            return Response::json($json);
        }
        $attachments = explode(", ", $object->attachments);
        if (!$request->file || !in_array($request->file, $attachments)) {
            $json->success = false;
            $json->message = "Không có file";
            return Response::json($json);
        }
        if (file_exists(public_path().$request->file)) unlink(public_path().$request->file);
        $attachments = array_diff($attachments, [$request->file]);
        $object->attachments = join(", ", $attachments);
        $object->save();
        $json->success = true;
        $json->message = "Xóa thành công";
        $json->data = $object;
        return Response::json($json);
    }

    public function updateCollaborators(Request $request, $id, ZTFirmContractService $ZTFirmContractService) {
        $contract = FirmContract::query()->findOrFail($id);
        if (!$contract->canUpdateCollaborators()) {
            return $this->responseErrors('Bạn không có quyền cập nhật cộng tác viên hợp đồng này!');
        }
        $validate = Validator::make($request->all(), [
            'collaborators' => 'nullable|array|min:1',
            'collaborators.*.collaborator_employee_id' => [
                'required',
                'exists:employees,id',
                function ($attribute, $value, $fail) {
                    $ids = array_column(request('collaborators'), 'collaborator_employee_id');

                    // Tìm các giá trị bị trùng
                    $duplicateIds = array_diff_assoc($ids, array_unique($ids));

                    // Kiểm tra nếu ID hiện tại nằm trong danh sách trùng
                    if (in_array($value, $duplicateIds)) {
                        $fail('Cộng tác viên không được trùng lặp.');
                    }
                },
            ],
        ]);

        if ($validate->fails()) {
            return $this->responseErrors('Thào tác thất bại!', $validate->errors());
        }
        $ZTFirmContractService->updateCollaborators($contract, $request->collaborators);
        return $this->responseSuccess("Cập nhật thành công!");
    }
}
