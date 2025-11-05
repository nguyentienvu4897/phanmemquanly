<?php

namespace App\Http\Controllers\Sale;

use App\Datatables\Sale\ProjectQuotationDatatable;
use App\ExcelExports\ProjectQuotationTemplateExcel;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProjectQuotation\AcceptApproveValidRequest;
use App\Http\Requests\ProjectQuotation\CreateProjectQuotationRequest;
use App\Http\Requests\ProjectQuotation\RejectApproveRequest;
use App\Http\Requests\ProjectQuotation\SendApproveValidRequest;
use App\Http\Requests\ProjectQuotation\UpdateProjectQuotationRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\ReportTemplate;
use App\Model\Product\TmpProduct;
use App\Model\Sale\Customer;
use App\Model\Sale\ProjectAnalysis\ProjectAnalysis;
use App\Model\Sale\ProjectQuotation;
use App\Model\Sale\ProjectQuotation as ThisModel;
use App\Product;
use App\Services\Sale\ProjectAnalysisService;
use App\Services\Sale\SupportAccountingService;
use Auth;
use DB;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use stdClass;

class ProjectQuotationController extends Controller
{
    use ResponseTrait;

    protected $view = 'sale.project_quotations';
    protected $route = 'ProjectQuotation';

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function index(Request $request)
    {
        $type = $request->type ?: 'index';
        $quotation_type = $request->get('quotation_type', ThisModel::TYPE_PROJECT);

        $merchandiseTemplates = ReportTemplate::query()
            ->whereIn('id', ReportTemplate::printProjectQuotationTemplates()[$type])
            ->get();

        return view($this->view . ($type === 'template' ? '.template' : '.index'),
            compact(['type', 'merchandiseTemplates', 'quotation_type']));
    }

    /**
     * @param Request $request
     * @param ProjectQuotationDatatable $projectQuotationDatatable
     * @return mixed
     */
    public function searchData(Request $request, ProjectQuotationDatatable $projectQuotationDatatable)
    {
        return $projectQuotationDatatable->dataTable($request);
    }

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function create(Request $request)
    {
        $employee = auth()->user();

        // check chưa hoàn thành phiếu hoàn thiện hồ sơ
        if($employee->checkOverdueDeadline()) {
            $message = array(
                "message" => "Có phiếu thông báo hoàn thiện hồ sơ chưa hoàn thành !",
                "alert-type" => "warning"
            );
            return redirect()->route('ProjectQuotation.index')->with($message);
        }

        if( $request->type == 'template') {
            if (! auth()->user()->can('Quản lý báo giá mẫu')) return view('not_found');
        }

        $current_user = Auth::user()->info;
        $department_main = $current_user->department;
        $department_main->department_id = $department_main->id;
        $department_main->employees = [
            [
                'employee_id' => Auth::user()->id,
                'employee_code' => $current_user->code,
                'employee_name' => $current_user->fullname,
                'is_current_user' => true,
                'contribution_rate' => 100
            ]
        ];
        $departments_support = [
            ["department_id" => null, "employees" => []],
            ["department_id" => null, "employees" => []],
        ];

        $type = $request->type ?: 'index';
        $quotation_type = $request->get('quotation_type', ThisModel::TYPE_PROJECT);
        return view($this->view . '.create', compact(['type', 'quotation_type', 'department_main', 'departments_support']));
    }

    /**
     * @param CreateProjectQuotationRequest $request
     * @return JsonResponse
     */
    public function store(CreateProjectQuotationRequest $request)
    {
        if(! $request->is_template) {
            $detail_valid = $this->validateDetail($request);
            if (!$detail_valid->success) {
                return $this->responseErrors($detail_valid->message);
            }
        }

        DB::beginTransaction();
        try {
            $object = new ThisModel();
            $object->generateCode();
            $object->price_type = $request->price_type;

            $is_template = $request->is_template;
            if (!$is_template) {
                $customer = Customer::findOrFail($request->customer_id);
                $object->customer_contact_id = $request->customer_contact_id;
                $object->customer_contact_name = $request->customer_contact_name;
                $object->customer_contact_phone = $request->customer_contact_phone;
                $object->date_of_entering = $request->date_of_entering;
                $object->customer_id = $request->customer_id;
                $object->identity_card_number = $customer->customer_type == 2 ? $customer->tax_code : $customer->identity_card_number;
                $object->gara_name = $request->gara_name;
                $object->customer_name = $request->customer_name;
                $object->customer_type = $customer->customer_type;
                $object->customer_mobile = $request->customer_mobile;
                $object->customer_fax = $customer->fax;
                $object->customer_short_name = $customer->short_name;
                $object->customer_address = $request->customer_address;
                $object->customer_email = $request->customer_email;
                $object->note = $request->note;
                $object->approver_id = $request->approver_id ?: auth()->id();
                $object->delivery_place = $request->delivery_place;
                $object->delivery_place_id = $request->delivery_place_id;
                $object->delivery_ward = $request->delivery_ward;
            }
            $object->quotation_type = $request->get('quotation_type', ThisModel::TYPE_PROJECT);
            $object->status = $request->status;
            $object->has_invoice = $request->has_invoice && ($request->has_invoice == 'true' || $request->has_invoice == '1');
            $object->total_cost = $request->total_cost;
            $object->total_extra_cost = $request->total_extra_cost;
            $object->sale_invoice = $request->sale_invoice;
            $object->cost_after_sale = $request->cost_after_sale;
            $object->cost_before_vat = $request->cost_before_vat;
            $object->vat_cost = $request->vat_cost;
            $object->cost_after_vat = $request->cost_after_vat;

            $object->total_other_cost = $request->total_other_cost;
            $object->total_other_cost_value_extra = $request->total_other_cost_value_extra;
            $object->total_other_cost_value_discount = $request->total_other_cost_value_discount;
            $object->total_other_cost_after_discount = $request->total_other_cost_after_discount;
            $object->total_other_cost_before_vat = $request->total_other_cost_before_vat;
            $object->total_other_cost_vat = $request->total_other_cost_vat;
            $object->total_other_cost_after_vat = $request->total_other_cost_after_vat;

            $object->delivery_cost = $request->delivery_cost;
            $object->delivery_cost_extra = $request->delivery_cost_extra;
            $object->delivery_cost_discount_percent = $request->delivery_cost_discount_percent;
            $object->delivery_cost_discount = $request->delivery_cost_discount;
            $object->delivery_cost_after_discount = $request->delivery_cost_after_discount;
            $object->delivery_vat_percent = $request->delivery_vat_percent;
            $object->delivery_vat_cost = $request->delivery_vat_cost;
            $object->delivery_cost_after_vat = $request->delivery_cost_after_vat;

            $object->total_cost_all = $request->total_cost_all;
            $object->total_extra_price = $request->total_extra_price;
            $object->total_discount_price = $request->total_discount_price;
            $object->total_cost_all_after_discount = $request->total_cost_all_after_discount;
            $object->vat_extra_cost_percent = $request->vat_extra_cost_percent;
            $object->vat_extra_cost = $request->vat_extra_cost;
            $object->commission_cost_percent = $request->commission_cost_percent;
            $object->cost_for_commission = $request->cost_for_commission;
            $object->commission_cost = $request->commission_cost;
            $object->market_costs = json_encode($request->market_costs);
            $object->total_before_vat = $request->total_before_vat;
            $object->total_vat_cost = $request->total_vat_cost;
            $object->payed_cost = $request->payed_cost;
            $object->note = $request->note;

            $object->footer = $request->footer ?: '';
            $object->header = Auth::user()->info->company->header;

            $object->template_quotation_name = $request->template_quotation_name;
            $object->is_template = $request->is_template;
            $object->project_quotation_template_id = $request->project_quotation_template_id;
            $object->save();

            $object->syncTabs($request->tabs);
            $object->syncGroups($request->groups);
            $costs = array_merge($request->get('costs', []), $request->get('revenue_costs', []));
            $object->syncCosts($costs);
            $object->syncAttachments($request->template_attachments, $request->delete_template_attachments);

            $rsl = $object->syncImplement($request, ProjectQuotation::class);
            if ($rsl == false) {
                return $this->responseErrors("Tổng % hưởng phải đủ 100%", ["departments_support" => []]);
            }

            $message = "";

            if ($object->status == ThisModel::DANG_TAO) {
                $message = "Báo giá lưu thành công";
            }
            if ($object->status == ThisModel::CHO_DUYET) {
                $content = "Báo giá dự án " . $object->code . " đang chờ duyệt";
                NotificationHelper::sendNotify($object->approver_id, route("ProjectQuotation.show", $object->id),
                    $content);
            }

            DB::commit();
            return $this->responseSuccess(['id' => $object->id], $message);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    /**
     * @param $id
     * @param Request $request
     * @return Application|Factory|View
     */
    public function edit($id, Request $request)
    {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit() && $request->type != 'template') {
            return view('not_found');
        }

        if( $request->type == 'template') {
            if (! auth()->user()->can('Quản lý báo giá mẫu')) return view('not_found');
        }

        $data = ThisModel::getDataForEdit($id);

        $object->getImplements($object->id, ProjectQuotation::class);
        $data['department_main'] = $object->department_main;
        $data['departments_support'] = $object->departments_support;;

        $department_main = $object->department_main;
        $departments_support = $object->departments_support;

        $type = $object->is_template ? 'template' : 'index';
        $quotation_type = $request->get('quotation_type', ThisModel::TYPE_PROJECT);

        $merchandiseTemplates = ReportTemplate::query()
            ->whereIn('id', ReportTemplate::printProjectQuotationTemplates()[$type])
            ->get();

        return view($this->view . '.edit',
            compact(['object', 'data', 'type', 'department_main', 'departments_support', 'quotation_type', 'merchandiseTemplates']));
    }

    /**
     * @param UpdateProjectQuotationRequest $request
     * @param $id
     * @return JsonResponse
     */
    public function update(UpdateProjectQuotationRequest $request, $id)
    {
        $object = ThisModel::findOrFail($id);

        if (!$object->canEdit() && ! $request->is_template) {
            return $this->responseErrors('Thao tác thất bại');
        }

        if(! $request->is_template) {
            $detail_valid = $this->validateDetail($request);

            if (!$detail_valid->success) {
                return $this->responseErrors($detail_valid->message);
            }
        }

        DB::beginTransaction();
        try {
            $employee = Auth::user();
            $is_template = $request->is_template;
            if (!$is_template) {
                $customer = Customer::findOrFail($request->customer_id);
                $object->customer_contact_id = $request->customer_contact_id;
                $object->customer_contact_name = $request->customer_contact_name;
                $object->customer_contact_phone = $request->customer_contact_phone;
                $object->date_of_entering = $request->date_of_entering;
                $object->customer_id = $request->customer_id;
                $object->identity_card_number = $customer->customer_type == 2 ? $customer->tax_code : $customer->identity_card_number;
                $object->gara_name = $request->gara_name;
                $object->customer_name = $request->customer_name;
                $object->customer_type = $customer->customer_type;
                $object->customer_mobile = $request->customer_mobile;
                $object->customer_fax = $customer->fax;
                $object->customer_short_name = $customer->short_name;
                $object->customer_address = $request->customer_address;
                $object->customer_email = $request->customer_email;
                $object->note = $request->note;
                $object->delivery_place = $request->delivery_place;
                $object->delivery_place_id = $request->delivery_place_id;
                $object->delivery_ward = $request->delivery_ward;
                $object->status = $request->status;
                $object->approver_id = $request->approver_id ?: auth()->id();
                $object->touch();
            }

            $object->has_invoice = $request->has_invoice && ($request->has_invoice == 'true' || $request->has_invoice == '1');
            $object->total_cost = $request->total_cost;
            $object->total_extra_cost = $request->total_extra_cost;
            $object->cost_after_extra = $request->cost_after_extra;
            $object->sale_invoice = $request->sale_invoice;
            $object->cost_after_sale = $request->cost_after_sale;
            $object->cost_before_vat = $request->cost_before_vat;
            $object->vat_cost = $request->vat_cost;
            $object->cost_after_vat = $request->cost_after_vat;

            $object->total_other_cost = $request->total_other_cost;
            $object->total_other_cost_value_extra = $request->total_other_cost_value_extra;
            $object->total_other_cost_value_discount = $request->total_other_cost_value_discount;
            $object->total_other_cost_after_discount = $request->total_other_cost_after_discount;
            $object->total_other_cost_before_vat = $request->total_other_cost_before_vat;
            $object->total_other_cost_vat = $request->total_other_cost_vat;
            $object->total_other_cost_after_vat = $request->total_other_cost_after_vat;

            $object->delivery_cost = $request->delivery_cost;
            $object->delivery_cost_extra = $request->delivery_cost_extra;
            $object->delivery_cost_discount_percent = $request->delivery_cost_discount_percent;
            $object->delivery_cost_discount = $request->delivery_cost_discount;
            $object->delivery_cost_after_discount = $request->delivery_cost_after_discount;
            $object->delivery_vat_percent = $request->delivery_vat_percent;
            $object->delivery_vat_cost = $request->delivery_vat_cost;
            $object->delivery_cost_after_vat = $request->delivery_cost_after_vat;

            $object->total_cost_all = $request->total_cost_all;
            $object->total_extra_price = $request->total_extra_price;
            $object->total_discount_price = $request->total_discount_price;
            $object->total_cost_all_after_discount = $request->total_cost_all_after_discount;
            $object->vat_extra_cost_percent = $request->vat_extra_cost_percent;
            $object->vat_extra_cost = $request->vat_extra_cost;
            $object->commission_cost_percent = $request->commission_cost_percent;
            $object->cost_for_commission = $request->cost_for_commission;
            $object->commission_cost = $request->commission_cost;
            $object->market_costs = json_encode($request->market_costs);
            $object->total_before_vat = $request->total_before_vat;
            $object->total_vat_cost = $request->total_vat_cost;
            $object->payed_cost = $request->payed_cost;
            $object->note = $request->note;

            $object->footer = $request->footer;
            $object->header = $employee->info->company->header;

            $object->template_quotation_name = $request->template_quotation_name;
            $object->save();

            $object->syncTabs($request->tabs);
            $object->syncGroups($request->groups);
            $costs = array_merge($request->get('costs', []), $request->get('revenue_costs', []));
            $object->syncCosts($costs);
            $object->syncAttachments($request->template_attachments, $request->delete_template_attachments);

            $rsl = $object->syncImplement($request, ProjectQuotation::class);
            if ($rsl == false) {
                return $this->responseErrors("Tổng % của tất cả nhân viên trong phòng ban phải đủ 100%",
                    ["departments_support" => []]);
            }

            $message = "";

            if ($object->status == ThisModel::CHO_DUYET) {
                $content = "Báo giá dự án " . $object->code . " đang chờ duyệt";
                NotificationHelper::sendNotify($object->approver_id, route("ProjectQuotation.show", $object->id),
                    $content);
            }

            if ($object->status == ThisModel::DANG_TAO) {
                $message = "Báo giá lưu thành công! Báo giá cần được duyệt trước khi phân tích giá";
            }
            DB::commit();

            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    /**
     * @param $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function delete($id, Request $request)
    {
        if( $request->type == 'template') {
            if (! auth()->user()->can('Quản lý báo giá mẫu')) return view('not_found');
        }

        $object = ThisModel::findOrFail($id);

        if( $request->type == 'template') {
            if (! auth()->user()->can('Quản lý báo giá mẫu')) return view('not_found');
        }

        if (!$object->canDelete() && $request->type != 'template') {
            $message = array(
                "message" => "Không thể xóa!",
                "alert-type" => "warning"
            );
            return redirect()->route($this->route . '.index')->with($message);
        }

        DB::beginTransaction();

        try {
            $object->removeFromDB();
            $message = array(
                "message" => "Xóa báo giá thành công!",
                "alert-type" => "success"
            );
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            $message = array(
                "message" => "Đã có lỗi xảy ra!",
                "alert-type" => "error"
            );
            Log::error($e);
        }

        if( $request->type == 'template') {
            return redirect()->back()->with($message);

        }

        return redirect()->route($this->route . '.index')->with($message);
    }

    public function deleteAjax($id, Request $request)
    {
        $object = ThisModel::findOrFail($id);

        if( $request->type == 'template') {
            if (! auth()->user()->can('Quản lý báo giá mẫu')) return view('not_found');
        }

        if (!$object->canDelete() && $request->type != 'template') {
            $message = array(
                "message" => "Không thể xóa!",
                "alert-type" => "warning"
            );
            return redirect()->route($this->route . '.index')->with($message);
        }

        DB::beginTransaction();

        try {
            $object->removeFromDB();
            $message = array(
                "message" => "Xóa báo giá thành công!",
                "alert-type" => "success"
            );
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            $message = array(
                "message" => "Đã có lỗi xảy ra!",
                "alert-type" => "error"
            );
            Log::error($e);
        }

        return $this->responseSuccess([], "Xóa thành công!");
    }
    /**
     * @param $id
     * @param Request $request
     * @return Application|Factory|View
     */
    public function show($id, Request $request)
    {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) {
            return view('not_found');
        }
        $data = ThisModel::getDataForShow($id);
        $project_analysis = $object->project_analysis;
        $type = $request->type ?: 'index';

        $object->getImplements($object->id, ProjectQuotation::class, 'show');
        $data['department_main'] = $object->department_main;
        if ($object->departments_support && $object->departments_support[0]['department_id']) {
            $data['departments_support'] = $object->departments_support;
        }

        $merchandiseTemplates = ReportTemplate::query()
            ->whereIn('id', ReportTemplate::printProjectQuotationTemplates()['template'])
            ->get();

        return view($this->view . ($object->is_template ? '.show_template' : '.show'),
            compact(['data', 'object', 'project_analysis', 'type', 'merchandiseTemplates']));
    }

    /**
     * @param RejectApproveRequest $request
     * @param $id
     * @return Application|Factory|JsonResponse|View
     */
    public function rejectApprove(RejectApproveRequest $request, $id)
    {
        $object = ThisModel::query()->findOrFail($id);
        if (!$object->canApprove()) {
            return view('not_found');
        }
        $object->rejectApprove($request->get('comment'));
        return $this->responseSuccess();
    }

    /**
     * @param SendApproveValidRequest $request
     * @param $id
     * @return Application|Factory|JsonResponse|View
     */
    public function sendApproveValid(SendApproveValidRequest $request, $id)
    {
        $object = ThisModel::query()->findOrFail($id);
        if (!$object->canApprove() && !$object->canApproveValid()) {
            return view('not_found');
        }
        $object->sendApproveValid($request->get('valid_approver_id'));
        return $this->responseSuccess();
    }

    /**
     * @param RejectApproveRequest $request
     * @param $id
     * @return Application|Factory|JsonResponse|View
     */
    public function rejectValid(RejectApproveRequest $request, $id)
    {
        $object = ThisModel::query()->findOrFail($id);
        if (!$object->canApproveValid()) {
            return view('not_found');
        }
        $object->rejectValid($request->get('comment'));
        return $this->responseSuccess();
    }

    /**
     * @param AcceptApproveValidRequest $request
     * @param $id
     * @return Application|Factory|JsonResponse|View
     */
    public function approveValid(AcceptApproveValidRequest $request, $id)
    {
        $object = ThisModel::query()->findOrFail($id);
        if (!$object->canApproveValid()) {
            return view('not_found');
        }
        if (!$object->project_analysis || $object->project_analysis->status != ProjectAnalysis::DA_DUYET) {
            return $this->responseErrors('Chưa có phân tích giá hoặc phân tích giá chưa được duyệt!');
        }

        if ($request->get('department_main')) {
            $project_quotation = clone $object;
            SupportAccountingService::calculate($project_quotation, ProjectQuotation::class, $request, true);
        } else {
            $object->support_accounting()->update(['status' => 2]);
            $object->support_accounting->department_request()->update(['type' => 3]);
        }
        $object->approveValid();
        return $this->responseSuccess();
    }

    /**
     * @param $id
     * @return JsonResponse
     */
    public function getDataForCopy($id)
    {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) {
            return errorResponse("Không có quyền");
        }
        $data = ThisModel::getDataForEdit($id);
        return successResponse("", $data);
    }

    /**
     * @param $id
     * @param Request $request
     * @return Application|Factory|View
     */
    public function print($id, Request $request)
    {
        $object = ThisModel::where('id', $id)->firstOrFail();
        if (!$object->canView()) {
            return view('not_found');
        }
        $template = ReportTemplate::where('id', ReportTemplate::BAO_GIA_DU_AN)->firstOrFail();
        $template = fillReport($template->template, ThisModel::printData($object, $request->type));
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    /**
     * @param $id
     * @param Request $request
     * @return Application|Factory|View
     */
    public function printExtraContent($id, Request $request)
    {
        $object = ThisModel::where('id', $id)->firstOrFail();
        if (!Auth::user()->canViewQuotation($object)) {
            return view('not_found');
        }
        $price = empty($request->price) ? 0 : $request->price;
        $template = ReportTemplate::where('id', ReportTemplate::PHU_LUC_BAO_GIA)->firstOrFail();
        $template = fillReport($template->template, $object->getExtraContent($price, $request->type));
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    /**
     * @param $id
     * @return JsonResponse
     */
    public function getDataForContract($id)
    {
        $object = ThisModel::findOrFail($id);
        if (!$object->canCreateContract()) {
            return $this->responseErrors('Báo giá đã chọn không hợp lệ');
        }
        $data = ThisModel::getDataForContract($id);

        return $this->responseSuccess($data);
    }

    /**
     * @param $id
     * @param ProjectAnalysisService $projectAnalysisService
     * @return JsonResponse
     */
    public function getDataForAnalysis($id, ProjectAnalysisService $projectAnalysisService)
    {
        $object = ThisModel::findOrFail($id);
        if (!$object->canCreateAnalysis()) {
            return $this->responseErrors('Bạn không có quyền tạo phân tích cho báo giá này!');
        }
        $data = $projectAnalysisService->getDataForAnalysis($id);
        return $this->responseSuccess($data);
    }

    /**
     * @param $request
     * @return stdClass
     */
    private function validateDetail($request)
    {
        $json = new stdClass();
        $json->success = false;
        $price = [];
        $vat = [];
        $check_has_invoice = $request->quotation_type == 5 && (!$request->has_invoice || $request->has_invoice == 'false');

        foreach ($request->tabs as $t) {
            if ($t['vat_percent'] && $check_has_invoice) {
                $json->message = 'Hợp đồng có VAT, vui lòng chọn Xuất hóa đơn.';
                return $json;
            }
            foreach ($t['products'] as $p) {
                if (isset($p['product_id'])) {
                    $key = $p['product_id'] . "-" . $p['unit_id'];
                } else {
                    $key = 'tmp' . $p['tmp_product_id'] . "-" . $p['unit_id'];
                }
                if (!isset($vat[$key])) {
                    $vat[$key] = $t['vat_percent'];
                } else {
                    if ($vat[$key] != $t['vat_percent']) {
                        $json->message = isset($p['product_id']) ?
                            Product::find($p['product_id'])->name . " có chênh lệch VAT" :
                            TmpProduct::find($p['tmp_product_id'])->name . " có chênh lệch VAT";
                        return $json;
                    }
                }
                $price_with_extra = round(($p['qty'] * $p['price'] + $p['extra_cost']) / $p['qty']);
                if (!isset($price[$key])) {
                    $price[$key] = $price_with_extra;
                } else {
                    if ($price[$key] != $price_with_extra) {
                        $json->message = isset($p['product_id']) ?
                            Product::find($p['product_id'])->name . " có chênh lệch giá" :
                            TmpProduct::find($p['tmp_product_id'])->name . " có chênh lệch giá";
                        return $json;
                    }
                }
            }
        }
        foreach ($request->groups as $g) {
            foreach ($g['products'] as $p) {
                if (isset($p['product_id'])) {
                    $key = $p['product_id'] . "-" . $p['unit_id'];
                } else {
                    $key = 'tmp' . $p['tmp_product_id'] . "-" . $p['unit_id'];
                }
                if (!isset($vat[$key])) {
                    $vat[$key] = $g['vat_percent'];
                } else {
                    if ($vat[$key] != $g['vat_percent']) {
                        $json->message = isset($p['product_id']) ?
                            Product::find($p['product_id'])->name . " có chênh lệch VAT" :
                            TmpProduct::find($p['tmp_product_id'])->name . " có chênh lệch VAT";
                        return $json;
                    }
                }
                $price_with_extra = round(($p['qty'] * $p['price'] + $p['extra_cost']) / $p['qty']);
                if (!isset($price[$key])) {
                    $price[$key] = $price_with_extra;
                } else {
                    if ($price[$key] != $price_with_extra) {
                        $json->message = isset($p['product_id']) ?
                            Product::find($p['product_id'])->name . " có chênh lệch giá" :
                            TmpProduct::find($p['tmp_product_id'])->name . " có chênh lệch giá";
                        return $json;
                    }
                }
            }
        }

        $costs = $request->get('costs', []);
        foreach ($costs as $c) {
            if ($c['vat_percent'] && $check_has_invoice) {
                $json->message = 'Hợp đồng có VAT, vui lòng chọn Xuất hóa đơn.';
                return $json;
            }
        }
        $revenue_costs = $request->get('revenue_costs', []);
        foreach ($revenue_costs as $c) {
            if ($c['vat_percent'] && $check_has_invoice) {
                $json->message = 'Hợp đồng có VAT, vui lòng chọn Xuất hóa đơn.';
                return $json;
            }
        }
        $json->success = true;
        return $json;
    }

    /**
     * @param $id
     * @param Request $request
     * @return Application|Factory|View
     */
    public function printSynthe($id, Request $request)
    {
        $quotation = ThisModel::where('id', $id)->firstOrFail();
        if (!$quotation->is_template && !Auth::user()->canViewQuotation($quotation)) {
            return view('not_found');
        }
        $template_type = $request->template_type ?: 0;
        $print_group = $request->print_group ?: 0;
        $print_short = $request->print_short ?: 0;

        $template = ReportTemplate::where('id', $request->get('template_id'))->firstOrFail();
        /** @var ThisModel $quotation */
        $template = fillReport($template->template, $quotation->getPrintSyntheTemplate($template_type, $print_short));
        $template = clearNull($template);

        if ($request->get('print_specifications')) {
            $template_ = ReportTemplate::where('id', ReportTemplate::BAO_GIA_THONG_SO_KY_THUAT)->firstOrFail();
            $template_ = fillReport($template_->template, $quotation->getPrintSpecifications());
            $template_ = clearNull($template_);

            $template .= '<br><br><br><hr><br><br><br>' . $template_;
        }

        return view($request->print_type == 'landscape' ? 'print_landscape' : 'print', compact('template'));

    }


    /**
     * @return Application|Factory|View
     * in danh sách báo giá mẫu
     */
    public function printQuotationTemplate()
    {
        $printData = ProjectQuotation::getTableQuotationTemplate();
        $result['CHI_TIET'] = $printData;
        $result['TITLE'] = 'DANH SÁCH BÁO GIÁ MẪU TỔNG HỢP';
        $result['HEADER'] = ProjectQuotation::query()->where('is_template', true)->first()->header ?? '';

        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_BAO_GIA_MAU)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\Response|\Symfony\Component\HttpFoundation\BinaryFileResponse
     * xuất excel danh sách báo giá mẫu
     */
    public function exportQuotationTemplate(Request $request) {
        $data = ProjectQuotation::query()->where('is_template', true)->latest()->get();

        return (new ProjectQuotationTemplateExcel())
            ->forData($data)
            ->download('ds_bao_gia_mau_tong_hop.xlsx');
    }


}
