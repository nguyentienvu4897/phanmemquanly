<?php

namespace App\Http\Controllers\Sale;

use App\Datatables\Sale\ProjectContractDatatable;
use App\ExcelExports\ProjectContractExportOther;
use App\ExcelExports\ProjectContractExportProduct;
use App\Helpers\FileHelper;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProjectContract\ProjectContractApproveRequest;
use App\Http\Requests\ProjectContract\ProjectContractStoreRequest;
use App\Http\Requests\ProjectContract\ProjectContractUpdateRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\Cost;
use App\Model\Common\CompanyAccount;
use App\Model\Common\Province;
use App\Model\Common\ReportTemplate;
use App\Model\Sale\ContractApproveHistory;
use App\Model\Sale\ProjectAnalysis\ProjectAnalysis as ThisModel;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ProjectContractCost;
use App\Model\Sale\ProjectQuotation;
use App\Services\Sale\ContractApproveHistoryService;
use App\Services\Sale\SupportAccountingService;
use Auth;
use Carbon\Carbon;
use DB;
use Excel;
use Exception;
use FastPDF;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectContractsController extends Controller
{
    use ResponseTrait;

    protected $view = 'sale.project_contracts';
    protected $route = 'projectContracts';

    /**
     * @return Application|Factory|View
     */
    public function index(Request $request)
    {
        $type = $request->type ?: 'index';
        $contract_type = $request->contract_type ?: ProjectContract::TYPE_PROJECT;
        return view($this->view . '.index', compact(['type', 'contract_type']));
    }

    /**
     * @param Request $request
     * @param ProjectContractDatatable $projectContractDatatable
     * @return mixed
     */
    public function searchData(Request $request, ProjectContractDatatable $projectContractDatatable)
    {
        return $projectContractDatatable->dataTable($request);
    }

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function create(Request $request)
    {
        $templates = ReportTemplate::whereIn('id', ReportTemplate::getProjectContractTemplates())->pluck('template',
            'id')->toArray();
        $accounts = CompanyAccount::where('company_id', Auth::user()->info->company->id)->with(['currency'])->get();
        $provinces = Province::where('status', 1)->get();
        $contract_type = $request->contract_type ?: ProjectContract::TYPE_PROJECT;
        return view($this->view . '.create', compact([
            'templates',
            'accounts',
            'provinces',
            'contract_type'
        ]));
    }

    /**
     * @param ProjectContractStoreRequest $request
     * @return JsonResponse
     */
    public function store(ProjectContractStoreRequest $request)
    {
        $storeValues = $request->only([
            'project_quotation_id',
            'code_input',
            'note',
            'customer_id',
            'customer_name',
            'customer_type',
            'customer_address',
            'customer_contact_name',
            'contact_address',
            'customer_contact_phone',
            'invoice_export_address',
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
            'identity_car_place',
            'price_type',
            'status',
            'approver_id',
            'approver_role_id',
            'company_account_id',
            'company_account_number',
            'company_account_name',
            'company_bank_name',
            'company_bank_branch',
            'template',
            'template_print_product',
            'template_print_other'
        ]);

        DB::beginTransaction();
        try {
            $project_quotation = ProjectQuotation::query()->where('id',
                $storeValues['project_quotation_id'])->firstOrFail();
            if (!$project_quotation->canCreateContract()) {
                return $this->responseErrors('Báo giá đã chọn không hợp lệ');
            }
            $project_contract = new ProjectContract();
            $project_contract->fill($storeValues);
            $company_account = CompanyAccount::find($request->company_account_id);
            $project_contract->company_account_number = $company_account->account_number;
            $project_contract->company_account_name = $company_account->account_name;
            $project_contract->company_bank_name = $company_account->bank_name;
            $project_contract->company_bank_branch = $company_account->bank_branch;
            $project_contract->save();

            $project_contract->copyPaymentInfoFromProjectQuotation();
            $project_contract->generateCode();
            $project_contract->save();

            $project_contract->syncPayments($request->get('contract_process_payments'));
            $project_contract->syncDataFromProjectQuotation();

            if ($project_contract->status == ProjectContract::CHO_HIEU_LUC) {
                if ($request->attachments)
                    FileHelper::uploadFiles($request->attachments, 'project_contract', $project_contract->id, ProjectContract::class, 1, true);
                $url = route("projectContracts.show", $project_contract->id, false);
                $content = "Bạn có một hợp đồng mới cần duyệt từ " . Auth::user()->fullname;
                NotificationHelper::sendNotify($project_contract->approver_id, $url, $content);
            }

            DB::commit();
            return $this->responseSuccess();
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function show($id)
    {
        $project_contract = ProjectContract::findOrFail($id);
        if (!$project_contract->canView()) {
            return view('not_found');
        }
        $data = ProjectContract::getDataForShow($id);
        $templates = ReportTemplate::whereIn('id', ReportTemplate::getContractTemplates())->select([
            'id',
            'template',
            'name'
        ])->get();
        $project_quotation = $project_contract->project_quotation;

        $project_contract->getLogApproves($project_contract->id, ProjectContract::class);
        $data['log_approves'] = $project_contract->log_approves;
        $contract_type = $project_contract->contract_type;
        return view($this->view . '.show', compact(['data', 'templates', 'project_quotation', 'project_contract', 'contract_type']));
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function edit($id)
    {
        $project_contract = ProjectContract::findOrFail($id);
        if (!$project_contract->canEdit()) {
            return view('not_found');
        }
        $templates = ReportTemplate::whereIn('id', ReportTemplate::getProjectContractTemplates())->select([
            'id',
            'template',
            'name'
        ])->get();
        $accounts = CompanyAccount::where('company_id', Auth::user()->info->company->id)->with(['currency'])->get();
        $provinces = Province::where('status', 1)->get();
        $data = ProjectContract::getDataForEdit($project_contract->id);
        $project_quotation = $project_contract->project_quotation;
        $contract_type = $project_contract->contract_type;
        return view(
            $this->view . '.edit',
            compact(['templates', 'accounts', 'data', 'project_quotation', 'provinces', 'contract_type'])
        );
    }

    /**
     * @param $id
     * @param ProjectContractUpdateRequest $request
     * @return JsonResponse
     */
    public function update($id, ProjectContractUpdateRequest $request)
    {
        $project_contract = ProjectContract::findOrFail($id);
        $storeValues = $request->only([
            'project_quotation_id',
            'code_input',
            'note',
            'customer_id',
            'customer_name',
            'customer_type',
            'customer_address',
            'customer_contact_name',
            'contact_address',
            'customer_contact_phone',
            'invoice_export_address',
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
            'price_type',
            'status',
            'approver_id',
            'approver_role_id',
            'company_account_id',
            'company_account_number',
            'company_account_name',
            'company_bank_name',
            'company_bank_branch',
            'template',
            'template_print_product',
            'template_print_other',
            'total_extra_price',
            'total_discount_price',
            'total_vat_cost '
        ]);

        DB::beginTransaction();
        try {
            $project_quotation = ProjectQuotation::query()->where('id',
                $storeValues['project_quotation_id'])->firstOrFail();
            if (!$project_quotation->canCreateContract()) {
                return $this->responseErrors('Báo giá đã chọn không hợp lệ');
            }

            $project_contract->fill($storeValues);
            $company_account = CompanyAccount::find($request->company_account_id);
            $project_contract->company_account_number = $company_account->account_number;
            $project_contract->company_account_name = $company_account->account_name;
            $project_contract->company_bank_name = $company_account->bank_name;
            $project_contract->company_bank_branch = $company_account->bank_branch;
            $project_contract->save();

            $project_contract->syncPayments($request->get('contract_process_payments'));

            if ($project_contract->status == ProjectContract::CHO_HIEU_LUC) {
                if ($request->attachments)
                    FileHelper::uploadFiles($request->attachments, 'project_contract', $project_contract->id, ProjectContract::class, 1, true);
                $url = route("projectContracts.show", $project_contract->id, false);
                $content = "Bạn có một hợp đồng mới cần duyệt từ " . Auth::user()->fullname;
                NotificationHelper::sendNotify($project_contract->approver_id, $url, $content);
            }

            DB::commit();
            return $this->responseSuccess();
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @param $id
     * @return RedirectResponse
     */
    public function delete($id)
    {
        $project_contract = ProjectContract::findOrFail($id);
        if (!$project_contract->canDelete()) {
            $message = array(
                "message" => "Không thể xóa!",
                "alert-type" => "warning"
            );
            return redirect()->route($this->view . '.index')->with($message);
        }

        $project_contract->removeFromDB();

        $message = array(
            "message" => "Xóa hợp đồng thành công!",
            "alert-type" => "success"
        );
        return redirect()->route($this->route . '.index')->with($message);
    }

    /**
     * @param Request $request
     * @param $id
     * @return Application|Factory|View
     */
    public function validApprove(Request $request, $id)
    {
        $project_contract = ProjectContract::findOrFail($id);
        if (!$project_contract->canApprove()) return view('not_found');
        $data = ProjectContract::getDataForShow($id);
        $project_quotation = $project_contract->project_quotation;
        $project_quotation->costs = $project_quotation->costs->merge($project_quotation->revenue_costs);
        $support_accounting = SupportAccountingService::getAccountingInfo($project_quotation,
            ProjectQuotation::class);
        $support_accounting['status'] = 1;
        $support_accounting['cost_price'] = $project_quotation->cost_price;
        $support_accounting['vat_cost_price'] = $project_quotation->vat_cost_price;
        $data['log_approves'] = $project_contract->log_approves;
        return view($this->view . '.valid_approve', compact(['project_contract', 'support_accounting', 'data', 'project_quotation']));
    }

    /**
     * @param $id
     * @param ProjectContractApproveRequest $request
     * @return JsonResponse
     */
    public function approve($id, ProjectContractApproveRequest $request)
    {
        $contract = ProjectContract::findOrFail($id);

        if (!$contract->canApprove()) {
            return $this->responseErrors('Bạn không có quyền duyệt hiệu lực hợp đồng này!');
        }

        $contract->status = $request->status;
        if ($request->status == ProjectContract::CO_HIEU_LUC) {
            $contract_ = clone $contract;
            $contract_->costs = $contract_->costs->merge($contract_->revenue_costs);
            $sup = SupportAccountingService::calculate($contract_, ProjectContract::class, $request, true);
            $contract->approved_time = Carbon::now();
        }
        $contract->approve_comment = $request->comment;
        $contract->save();
        // lưu log duyệt hợp đồng
        ContractApproveHistoryService::saveLogApprove($contract->id, ProjectContract::class, $request->comment, ContractApproveHistory::DUYET);

        if ($request->status == ProjectContract::CO_HIEU_LUC) {
            $url = route("contractShow", $contract->id, false);
            $content = Auth::user()->fullname . " đã duyệt hiệu lực hợp đồng của bạn.";
        } else {
            $url = route("contractEdit", $contract->id, false);
            $content = Auth::user()->fullname . " không duyệt hiệu lực hợp đồng của bạn.";
        }

        NotificationHelper::sendNotify($contract->created_by, $url, $content);

        return $this->responseSuccess("Duyệt hiệu lực hợp đồng thành công!");
    }

    /**
     * @param $id
     * @param Request $request
     * @return Application|Factory|View
     */
    public function print($id, Request $request)
    {
        $object = ProjectContract::where('id', $id)->firstOrFail();
        if (!$object->canView()) {
            return view('not_found');
        }
        $template = fillReport($object->template, $object->print_data);
        $template = clearNull($template);
        return view('print', compact('template'));

    }

    /**
     * @param $id
     * @param Request $request
     * @return Application|Factory|View
     */
    public function printExtraProduct($id, Request $request)
    {
        $object = ProjectContract::where('id', $id)->firstOrFail();
        if (!$object->canView()) {
            return view('not_found');
        }
        $template = fillReport($object->template_print_product, $object->getPrintProductData($request->get('template_type')));
        $template = clearNull($template);
        return view('print', compact('template'));

    }

    /**
     * @param $id
     * @param Request $request
     * @return Application|Factory|View
     */
    public function printExtraOther($id, Request $request)
    {
        $object = ProjectContract::where('id', $id)->firstOrFail();
        if (!$object->canView()) {
            return view('not_found');
        }
        $template = fillReport($object->template_print_other, $object->getPrintOtherData($request->get('vat_percent')));
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    /**
     * @param $id
     * @param Request $request
     * @return Application|Factory|View
     */
    public function exportExtraProduct($id, Request $request)
    {
        $object = ProjectContract::where('id', $id)->firstOrFail();
        if (!$object->canView()) {
            return view('not_found');
        }
        $with_price = $request->get('with_price');
        $filename = $with_price ? 'Phu_luc_thong_so_ky_thuat_co_gia' : 'Phu_luc_hang_hoa';
        return Excel::download(
            new ProjectContractExportProduct($object, $request->get('vat_percent'), $with_price), $filename . '.xlsx'
        );
    }

    /**
     * @param $id
     * @param Request $request
     * @return Application|Factory|View
     */
    public function exportExtraOther($id, Request $request)
    {
        $object = ProjectContract::where('id', $id)->firstOrFail();
        if (!$object->canView()) {
            return view('not_found');
        }
        return Excel::download(
            new ProjectContractExportOther($object, $request->get('vat_percent')), 'Chi_phi.xlsx'
        );

    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     */
    public function getDataForWarehouseExport(Request $request, $id) {
        $contract = ProjectContract::query()->where([
            'id' => $id,
            'created_by' => Auth::user()->id
        ])->firstOrFail();
        if (!$request->tab_id) {
            $contract->tabs;
            $data = $contract;
        } else {
            $data = $contract->getDataForWarehouseExport($request->tab_id);
        }
        return $this->responseSuccess($data);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     */
    public function getDataForWarehousePrepick(Request $request, $id) {
        $contract = ProjectContract::query()->where([
            'id' => $id,
            'created_by' => Auth::user()->id
        ])->firstOrFail();
        return $this->responseSuccess($contract->data_for_warehouse_prepick);
    }

    /**
     * @param $id
     * @return JsonResponse
     */
    public function getDataForBillIncomeRequest($id)
    {
        /** @var ProjectContract $contract */
        $contract = ProjectContract::query()->where('id', $id)
            ->with(['customer'])
            ->select('id', 'id as object_id', 'code as object_code', 'customer_id', 'created_by')
            ->with(['employee_create.info'])
            ->first();
        list($status, $message, $data) = AccountDetail::getDebtAfterIncomeMoney($contract->id, ProjectContract::class, $contract->customer_id);
        $contract->dept_after_income_money = $data;
        $contract->object_type = ProjectContract::class;
        $contract->contract_created_by = $contract->employee_create->info->fullname;
        return $this->responseSuccess($contract);
    }

    /**
     * @param Request $request
     * @param $id
     * @return mixed
     */
    public function getDataForBillPaymentRequest(Request $request, $id)
    {
        /** @var ProjectContract $contract */
        $contract = ProjectContract::query()->where('id', $id)->with(['employee_create'])
            ->select('id', 'code', 'created_by', 'customer_id')->first();

        $contract->contract_created_by = $contract->employee_create->info->fullname;
        list($status, $message, $data) = $contract->getDataForBillPaymentRequest($request->type, $request->work_id);
        $contract->payment_money = $data;
        if ($status) {
            return  $this->responseSuccess($contract);
        } else {
            return $this->responseErrors($message);
        }
    }

    public function getDataForBillAdjustDeptRequest($id)
    {
        $data = ProjectContract::query()->where('id', $id)->with(['employee_create'])
            ->select('id', 'code', 'created_by')->first();

        $data->contract_created_by = $data->employee_create->info->fullname;

        return  $this->responseSuccess($data);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     */
    public function getDataForBorrowSell(Request $request, $id)
    {
        $contract = ProjectContract::query()->where([
            'id' => $id,
            'created_by' => Auth::user()->id
        ])->firstOrFail();

        if (!$contract->canProductExport()) {
            return $this->responseErrors("Không thể chọn hợp đồng này");
        }

        if (!$request->tab_id) {
            $contract->tabs;
            $data = $contract;
        } else {
            $data = $contract->getDataForBorrowSell($request->tab_id);
        }
        return $this->responseSuccess($data);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     */
    public function getDataForServiceExport(Request $request, $id)
    {
        $object = ProjectContract::findOrFail($id);
        if (!$object->canProductExport()) {
            return $this->responseErrors("Không thể yêu cầu làm dịch vụ cho hợp đồng này");
        }
        $data = ProjectContract::getDataForServiceExport($id);
        $delivery_cost = $request->get('delivery_cost');
        if ($delivery_cost) {
            if (!$object->canRequestAccountingDelivery()) {
                return $this->responseErrors("Không thể yêu cầu hạch toán chi phí vận chuyển cho hợp đồng này");
            }
            $cost = Cost::query()->where('name', 'Chi phí vận chuyển')->first();
            if (!$cost) {
                $cost = new Cost();
                $cost->name = 'Chi phí vận chuyển';
                $cost->status = 0;
                $cost->kind_of = 1;
                $cost->save();
            }
            $item = ProjectContractCost::query()->where(['project_contract_id' => $object->id, 'cost_id' => $cost->id])->first();
            if (!$item) {
                $item = new ProjectContractCost();
                $item->project_contract_id = $object->id;
                $item->cost_id = $cost->id;
                $item->name = $cost->name;
            }
            if ($object->delivery_after_annex_discount) {
                $item->price = $object->delivery_after_annex_discount + $object->delivery_cost_discount - $object->delivery_cost_extra;
            } else {
                $item->price = $object->delivery_cost;
            }
            $item->vat_percent = $object->delivery_vat_percent;
            $item->value_discount = $object->delivery_cost_discount;
            $item->value_extra = $object->delivery_cost_extra;
            $item->total_price = $item->price + $item->value_extra - $item->value_discount;
            $item->coefficient_cost_price = 0;
            $item->save();
            $item->need_export = true;
            $data['costs'] = [$item];
        }
        return $this->responseSuccess($data);
    }
}
