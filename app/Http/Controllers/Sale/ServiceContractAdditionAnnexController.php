<?php

namespace App\Http\Controllers\Sale;

use App\Contract;
use App\Helpers\CmcS3Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Sale\SupportAccountingChangeApproverRequest;
use App\Http\Requests\Sale\SupportAccountingRequest;
use App\Http\Requests\Sale\ValidApproveRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\Notification;
use App\Model\Sale\ContractApproveHistory;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\ServiceContractAdditionAnnex as ThisModel;
use App\Model\Sale\SupportAccounting;
use App\Services\Sale\ContractApproveHistoryService;
use App\Services\Sale\PrintContractAdditionAnnexService;
use App\Services\Sale\SupportAccountingService;
use Auth;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;
use Illuminate\Validation\Rule;
use League\Flysystem\Exception;
use Response;
use Spatie\Permission\Models\Role;
use stdClass;
use Validator;

class ServiceContractAdditionAnnexController extends Controller
{
    protected $view = 'sale.service_contract_addition_annexes';
    protected $route = 'ServiceContractAdditionAnnex';

	use ResponseTrait;

    public function index(Request $request)
    {
		$type = $request->type ?: 'index';
        return view($this->view.'.index', compact(['type']));
    }

    public function create()
    {
        return view($this->view.'.create');
    }

    public function edit($id)
    {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $data = ThisModel::getDataForEdit($id);
        return view($this->view.'.edit', compact(['object', 'data']));
    }

	public function show($id)
    {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        return view($this->view.'.show', compact(['object', 'data']));
    }

    // Hàm tạo mới
    public function store(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'code' => 'required|unique:service_contracts',
				'parent_contract_id' => 'required|exists:service_contracts,id',
                'contract_type' => 'required',
				'template' => 'required',
				'approver_id' => 'required|exists:employees,id',
				'approver_role_id' => 'required|exists:roles,id',
				'status' => 'required|in:2,3',

                'costs' => 'nullable|array|min:0',
                'costs.*.cost_id' => 'required|exists:costs,id',
                'costs.*.total_price' => 'required|numeric|min:0|max:999999999999',

                'revenue_costs' => 'nullable|array|min:0',
                'revenue_costs.*.cost_id' => 'required|exists:costs,id',
                'revenue_costs.*.price' => 'required|numeric|min:0|max:999999999999',
                'revenue_costs.*.value_discount' => 'required|numeric|min:0|max:999999999999',
                'revenue_costs.*.value_extra' => 'required|numeric|min:0|max:999999999999',

                'vat_extra_cost_percent' => 'required|min:0|max:99',
                'commission_cost_percent' => 'required|min:0|max:99',

                'items' => 'nullable|array|min:1',
                'items.*.service_id' => 'required|exists:services,id',
                'items.*.service_level_id' => 'required|exists:service_levels,id',
                'items.*.qty' => 'required|numeric|min:1|max:999999',
                'items.*.base_workdays' => 'required|numeric|min:0|not_in:0|max:999999',
                'items.*.workdays' => 'required|numeric|min:0|not_in:0|max:999999',
                'items.*.price' => 'required|numeric|min:1|max:999999999',
                'items.*.products.*.unit_id' => 'required|exists:units,id',
                'items.*.products.*.price' => 'required|numeric|min:0|not_in:0',
                'items.*.products.*.qty' => 'required|numeric|min:0|max:999999999999',
                'items.*.products' => 'nullable|array|min:0',

                'contract_products' => 'nullable|array|min:0',
                'contract_products.*.extra_cost' => 'nullable|numeric|min:0|max:999999999999',

//                'payments' => 'required|array|min:1',
//                'payments.*.percent' => 'required|numeric|min:0|max:100',
//                'payments.*.amount' => 'required|numeric|min:0|max:999999999999',

                'customer_deputy_id' => [
                    Rule::requiredIf($request->customer_type == 2),
                ],
                'deputy_name' => [
                    Rule::requiredIf($request->customer_type == 2),
                ],
                'deputy_role' => [
                    Rule::requiredIf($request->customer_type == 2),
                ],
                'note' => 'nullable|max:255'
            ]
        );

        if ($validate->fails()) {
			return $this->responseErrors('', $validate->errors());
        }

		$contract = ServiceContract::findOrFail($request->parent_contract_id);
		if (!$contract->canAdditionAnnex()) {
			return $this->responseErrors("Hợp đồng không hợp lệ");
		}
        DB::beginTransaction();
        try {
            $approver_role = Role::findOrFail($request->approver_role_id);
            $status = $request->status == 3 ? 3 : 2;
            $object = new ThisModel();
            $object->code = $request->code;
            $object->count = 1;
            $object->parent_contract_id = $request->parent_contract_id;
            $object->type = ServiceContract::PL_BO_SUNG;
            $object->price_type = $contract->price_type;
            $object->gara_name = $contract->gara_name;
            $object->customer_mobile = $contract->customer_mobile;
            $object->customer_short_name = $contract->customer_short_name;
            $object->customer_fax = $contract->customer_fax;

            $object->customer_id = $contract->customer_id;
            $object->customer_name = $contract->customer_name;
            $object->customer_type = $contract->customer_type;
            $object->identity_card_number = $contract->identity_card_number;
            $object->identity_card_date = $contract->identity_card_date;
            $object->identity_card_place = $contract->identity_card_place;
            $object->deputy_name = $contract->deputy_name;
            $object->deputy_role = $contract->deputy_role;
            $object->customer_deputy_id = $contract->customer_deputy_id;
            $object->account_number = $contract->account_number;
            $object->account_name = $contract->account_name;
            $object->bank_name = $contract->bank_name;
            $object->bank_province_id = $contract->bank_province_id;
            $object->bank_branch = $contract->bank_branch;
            $object->customer_contact_name = $contract->customer_contact_name;
            $object->customer_contact_phone = $contract->customer_contact_phone;
            $object->customer_address = $contract->customer_address;
            $object->invoice_export_address = $contract->invoice_export_address;
            $object->contact_address = $contract->contact_address;

            $object->product_price = $request->product_price;
            $object->work_price = $request->work_price;
            $object->sum_cost = $request->sum_cost;
            $object->total_price = $request->total_price;
            $object->sale_invoice = $request->sale_invoice;
            $object->total_sale_invoice = $request->total_sale_invoice;
            $object->total_extra_cost = $request->total_extra_cost;
            $object->vat_extra_cost_percent = $request->vat_extra_cost_percent;
            $object->vat_extra_cost = $request->vat_extra_cost;
            $object->commission_cost_percent = $request->commission_cost_percent;
            $object->commission_cost = $request->commission_cost;
            $object->cost_after_sale = $request->cost_after_sale;
            $object->cost_after_commission = $request->cost_after_commission;
            $object->cost_before_vat = $request->cost_before_vat;
            $object->vat_percent = $request->vat_percent;
            $object->vat_cost = $request->vat_cost;
            $object->payed_cost = $request->payed_cost;
            $object->approver_id = $request->approver_id;
            $object->status = $status;
            $object->approver_role_id = $request->approver_role_id;
            $object->approver_role = $approver_role->display_name;
            $object->company_account_id = $contract->company_account_id;
            $object->company_account_number = $contract->company_account_number;
            $object->company_account_name = $contract->company_account_name;
            $object->company_bank_name = $contract->company_bank_name;
            $object->company_bank_branch = $contract->company_bank_branch;
            $object->company_name = $contract->company_name;
            $object->company_phone = $contract->company_phone;
            $object->company_address = $contract->company_address;
            $object->company_tax_code = $contract->company_tax_code;
            $object->contract_type = $request->contract_type;
            $object->template = $request->template;
            $object->note = $request->note;
            $object->department_id = Auth::user()->info->department_id;
            $object->department_name = Auth::user()->info->department->name;
            $object->valid_approver_id = $request->approver_id;

            $object->delivery_cost_discount_percent = $request->delivery_cost_discount_percent;
            $object->delivery_cost_discount = $request->delivery_cost_discount;
            $object->delivery_cost = $request->delivery_cost;
            $object->delivery_cost_extra = $request->delivery_cost_extra;
            $object->delivery_after_annex_discount = $object->delivery_cost + $object->delivery_cost_extra - $object->delivery_cost_discount;

            $object->save();
            $object->syncItems($request->get('items', []));
            $costs = array_merge($request->get('costs', []), $request->get('revenue_costs', []));
            $object->syncCosts($costs);
            $object->syncContractProducts($request->get('contract_products', []));
//            $object->syncPayments($request->payments);

            $message = '';

            if ($status == 2) {
                $notification = new Notification();
                $notification->url = route("ServiceContractAdditionAnnex.approver", $object->id, false);
                $notification->content = "Bạn có một phụ lục hợp đồng dịch vụ mới cần duyệt từ " . Auth::user()->fullname;
                $notification->status = 0;
                $notification->receiver_id = $object->approver_id;
                $notification->created_by = Auth::user()->id;

                $notification->save();

                Redis::publish("user_notification_" . $object->approver_id, messageFromNotification($notification));
                $message = "Hợp đồng tạo thành công! Hợp đồng cần được duyệt trước khi có hiệu lực, vui lòng theo dõi thông báo";
            }

            if ($status == 3) {
                $message = "Hợp đồng lưu thành công! Hợp đồng cần được gửi duyệt trước khi có hiệu lực";
            }

            DB::commit();
            return $this->responseSuccess([], $message);

        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
		$object = ThisModel::findOrFail($id);
		if (!$object->canEdit()) {
			return $this->responseErrors('Không có quyền');
		}
        $validate = Validator::make(
            $request->all(),
            [
                'contract_type' => 'required',
				'template' => 'required',
				'approver_id' => 'required|exists:employees,id',
				'approver_role_id' => 'required|exists:roles,id',
				'status' => 'required|in:2,3',

				'products' => 'required|array|min:1',
				'products.*.product_id' => 'required|exists:products,id',
				'products.*.quantity' => 'required|numeric|min:0|max:999999999999|not_in:0',
				'products.*.price' => 'required|numeric|min:0|max:999999999999|not_in:0',
				'products.*.total_amount' =>'required|numeric|min:0|max:999999999999',
				'products.*.extra_cost' =>'nullable|numeric|min:0|max:999999999999',

                'costs' => 'nullable|array|min:0',
                'costs.*.cost_id' => 'required|exists:costs,id',
                'costs.*.price' => 'required|numeric|min:0|max:999999999999',
                'costs.*.value_discount' => 'required|numeric|min:0|max:999999999999',
                'costs.*.value_extra' => 'required|numeric|min:0|max:999999999999',

                'revenue_costs' => 'nullable|array|min:0',
                'revenue_costs.*.cost_id' => 'required|exists:costs,id',
                'revenue_costs.*.price' => 'required|numeric|min:0|max:999999999999',
                'revenue_costs.*.value_discount' => 'required|numeric|min:0|max:999999999999',
                'revenue_costs.*.value_extra' => 'required|numeric|min:0|max:999999999999',
            ]
        );


        $json = new stdClass();

        if ($validate->fails()) {
			return $this->responseErrors('', $validate->errors());
        }

		$approver_role = Role::findOrFail($request->approver_role_id);

        DB::beginTransaction();
        try {

            $object->delivery_cost = $request->delivery_cost;
            $object->sale_invoice = $request->sale_invoice;
            $object->sale_invoice_percent = $request->sale_invoice_percent ?: 0;
            $object->sum_adjusted = 0;
            $object->total_extra_cost = $request->total_extra_cost;
            $object->vat_extra_cost_percent = $request->vat_extra_cost_percent;
            $object->vat_extra_cost = $request->vat_extra_cost;
            $object->commission_cost_percent = $request->commission_cost_percent;
            $object->commission_cost = $request->commission_cost;
            $object->total_cost = $request->total_cost;
            $object->cost_after_sale = $request->cost_after_sale;
            $object->cost_after_commission = $request->cost_after_commission;
            $object->cost_before_vat = $request->cost_before_vat;
            $object->vat_percent = $request->vat_percent;
            $object->vat_cost = $request->vat_cost;
            $object->payed_cost = $request->payed_cost;
            $object->approver_id = $request->approver_id;
            $object->status = $request->status;
            $object->approver_role_id = $request->approver_role_id;
            $object->approver_role = $approver_role->display_name;
            $object->contract_type = $request->contract_type;
            $object->template = $request->template;
            $object->note = $request->note;
            $object->valid_approver_id = $request->approver_id;
            $object->note = $request->note;

            $object->delivery_cost_discount_percent = $request->delivery_cost_discount_percent;
            $object->delivery_cost_discount = $request->delivery_cost_discount;
            $object->delivery_cost_extra = $request->delivery_cost_extra;
            $object->delivery_after_annex_discount = $object->delivery_cost + $object->delivery_cost_extra - $object->delivery_cost_discount;

            $object->save();

            $object->syncProducts($request->products);
            $costs = array_merge($request->get('costs', []), $request->get('revenue_costs', []));
            $object->syncCosts($costs);

			if ($object->status == ThisModel::CHO_DUYET) $object->send();

            DB::commit();

            return $this->responseSuccess();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function delete($id)
    {
        $object = ThisModel::findOrFail($id);
		if ($object->canDelete()) {
			$object->removeFromDB();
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
        return redirect()->route($this->route.'.index')->with($message);
    }

	public function approve(Request $request, $id)
    {
        $object = ThisModel::findOrFail($id);

        if (!$object->canApprove()) {
            return $this->responseErrors('Không có quyền');
        }

        $rule = [
            'status' => 'required|in:1,3'
        ];

        if ($request->status == 3) {
            $rule = array_merge($rule, [
                'approve_comment' => 'required',
            ]);
        }

        $validate = Validator::make(
            $request->all(),
            $rule,
            []
        );

        if ($validate->fails()) {
			return $this->responseErrors('', $validate->errors());
        }

        DB::beginTransaction();
        try {
            if ($request->status == ThisModel::DA_DUYET) $object->approve($request->approve_comment);
			else if ($request->status == ThisModel::DANG_TAO) $object->reject($request->approve_comment);

            DB::commit();
            return $this->responseSuccess();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function print($id)
    {
        $contract = ThisModel::getDataForShow($id);

        $template = (new PrintContractAdditionAnnexService())->handlePrint($contract);

        return view('print', compact('template'));
    }

    /**
     * @param ValidApproveRequest $request
     * @param $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function validApproveRequest(ValidApproveRequest $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canRequestValidApprove()) {
            return $this->responseErrors("Không thể gửi duyệt hiệu lực hợp đồng này!");
        }

        $s3Client = new CmcS3Helper();
        $valid_approve_document = $s3Client->putFile($request->valid_approve_document, 'contracts');
        $object->valid_approve_document = $valid_approve_document;

        $object->status = 7;
        $object->valid_date = $request->valid_date;
        $object->save();

        $notification = new Notification();
        $notification->url = route("ServiceContractAdditionAnnex.validApprove", $object->id, false);
        $notification->content = "Bạn có một phụ lục bổ sung cần duyệt hiệu lực từ ".Auth::user()->fullname;
        $notification->status = 0;
        $notification->receiver_id = $object->valid_approver_id;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_".$object->valid_approver_id, messageFromNotification($notification));

        $json->success = true;
        $json->message = "Gửi duyệt hiệu lực thành công!";
        return Response::json($json);
    }

    public function validApprove(Request $request, $id)
    {
        $contract = ThisModel::findOrFail($id);
        if (!$contract->canValidApproveForm()) return view('not_found');
        $data = SupportAccountingService::getAccountingInfo($contract, ServiceContract::class);
        return view($this->view.'.valid_approve', compact(['contract', 'data']));
    }

    public function validApproveAccept(SupportAccountingRequest $request, $id)
    {
        $json = new stdClass();
        $contract = ThisModel::findOrFail($id);
        if (!$contract->canValidApproveForm() || !$contract->canValidApprove()) {
            return $this->responseErrors("Bạn không đủ quyền!");
        }

        DB::beginTransaction();
        try {
            $contract_ = clone $contract;
            SupportAccountingService::calculate($contract_, ServiceContract::class, $request, true);

            $contract->valid_comment = $request->valid_comment;
            $contract->status = 6;
            $contract->save();

            $notification = new Notification();
            $notification->url = route("ServiceContractAdditionAnnex.show", $contract->id, false);
            $notification->content = "Hợp đồng số <b>" . $contract->code . "</b> đã có hiệu lực";
            $notification->status = 0;
            $notification->receiver_id = $contract->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_" . $contract->created_by, messageFromNotification($notification));

            DB::commit();
            $json->success = true;
            $json->message = "Duyệt hiệu lực thành công!";
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function validApproveReject(Request $request, $id)
    {
        $contract = ThisModel::findOrFail($id);
        if (!$contract->canValidApproveForm()) {
            return $this->responseErrors("Bạn không đủ quyền!");
        }
        $rule = [
            'valid_comment' => 'required'
        ];

        $translate =
            [
                'valid_comment.required' => 'Bắt buộc phải nhập',
                'valid_comment.max' => 'Không được nhập quá 255 ký tự',
            ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Thao tác thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $contract->valid_comment = $request->valid_comment;
            $contract->status = 1;
            if (file_exists(public_path() . $contract->valid_approve_document)) unlink(public_path() . $contract->valid_approve_document);
            $contract->valid_approve_document = '';
            $contract->save();

            $json->success = true;
            $notification = new Notification();
            $notification->url = route("ServiceContractAdditionAnnex.show", $contract->id, false);
            $notification->content = Auth::user()->fullname . " không duyệt hiệu lực hợp đồng số <b>" . $contract->code . "</b>";
            $notification->status = 0;
            $notification->receiver_id = $contract->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_" . $contract->created_by, messageFromNotification($notification));

            $json->message = "Thao tác thành công";
            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function changeValidApprover(SupportAccountingChangeApproverRequest $request, $id)
    {
        $contract = Contract::findOrFail($id);
        $json = new stdClass();
        if (!$contract->canValidApproveForm()) {
            $json->success = false;
            $json->message = "Không có quyền chuyển duyệt hợp đồng này!";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
            // nếu chuyển duyệt lần 1 thì sẽ lưu đề xuất, lần 2 trở đi sẽ chỉ đổi thông tin người duyệt
            if (!$contract->support_accounting) {
                $contract_ = clone $contract;
                SupportAccountingService::calculate($contract_, ServiceContract::class, $request);
            }

            $contract->valid_approver_id = $request->approver_id;
            $contract->change_valid_approver_note = $request->note;
            $contract->approver_changed = 1;

            $contract->save();
            DB::commit();

            $approver_notification = new Notification();
            $approver_notification->url = route("ContractAdditionAnnex.show", $contract->id, false);
            $approver_notification->content = "Bạn có một hợp đồng cần duyệt hiệu lực từ " . $contract->employee_create->fullname;
            $approver_notification->status = 0;
            $approver_notification->receiver_id = $contract->valid_approver_id;
            $approver_notification->created_by = Auth::user()->id;

            $approver_notification->save();

            Redis::publish("user_notification_" . $contract->valid_approver_id, messageFromNotification($approver_notification));

            $json->success = true;
            $json->message = "Chuyển duyệt thành công!";
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function changeValidApprover2(SupportAccountingChangeApproverRequest $request, $id)
    {
        $contract = Contract::findOrFail($id);
        $json = new stdClass();
//        if (!$contract->canValidApproveForm()) {
//            $json->success = false;
//            $json->message = "Không có quyền chuyển duyệt hợp đồng này!";
//            return Response::json($json);
//        }
        DB::beginTransaction();
        try {
            $contract_ = clone $contract;
            SupportAccountingService::calculate($contract_, ServiceContract::class, $request);

            $contract->valid_approver_id = $request->approver_id;
            $contract->approver_id = $request->approver_id;
            $contract->change_valid_approver_note = $request->note;
            $contract->approver_changed = 1;

            $contract->save();

            ContractApproveHistoryService::saveLogApprove($contract->id, ServiceContract::class, $request->note, ContractApproveHistory::CHUYEN_DUYET, $request->approver_id);

            DB::commit();

            $approver_notification = new Notification();
            $approver_notification->url = route("ServiceContractAdditionAnnex.approver", $contract->id, false);
            $approver_notification->content = "Bạn có một hợp đồng cần duyệt từ " . $contract->employee_create->fullname;
            $approver_notification->status = 0;
            $approver_notification->receiver_id = $contract->valid_approver_id;
            $approver_notification->created_by = Auth::user()->id;

            $approver_notification->save();

            Redis::publish("user_notification_" . $contract->valid_approver_id, messageFromNotification($approver_notification));

            $json->success = true;
            $json->message = "Chuyển duyệt thành công!";
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    /**
     * @param Request $request
     * @param $id
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Http\JsonResponse|\Illuminate\View\View
     * @throws Exception
     * màn duyệt mới
     */
    public function approver(Request $request, $id)
    {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        $support_accounting = SupportAccountingService::getAccountingInfo($object, ServiceContract::class);
        $object->getLogApproves($object->id, ServiceContract::class);
        $data['log_approves'] = $object->log_approves;
        $no_comment = true;

        return view($this->view.'.approve', compact(['support_accounting', 'data', 'object', 'no_comment']));
    }

    public function accept(Request $request, $id)
    {
        $object = ThisModel::findOrFail($id);

        if (!$object->canApprove()) {
            return $this->responseErrors('Không có quyền');
        }

        $rule = [
            'status' => 'required|in:1,3'
        ];

        if ($request->status == 3) {
            $rule = array_merge($rule, [
                'comment' => 'required',
            ]);
        }

        $validate = Validator::make(
            $request->all(),
            $rule,
            []
        );

        if ($validate->fails()) {
            return $this->responseErrors('', $validate->errors());
        }

        DB::beginTransaction();
        try {
            if ($request->status == ThisModel::DA_DUYET) $object->approve($request->comment);
            else if ($request->status == ThisModel::DANG_TAO) $object->reject($request->comment);

            // lưu thông tin hạch toán
            $contract_ = clone $object;
            SupportAccountingService::calculate($contract_, ServiceContract::class, $request, true);

            $notification = new Notification();
            // lưu log duyệt hợp đồng
            if ($request->status == ThisModel::DANG_TAO) {
                $department_employee_ids = EmployeeManageDepartment::query()
                    ->where('department_id', $object->employee_create->info->department_id)
                    ->pluck('employee_id')
                    ->toArray();

                if ($department_employee_ids) {
                    $object->approver_id = $department_employee_ids[0];
                    $object->save();
                }

                ContractApproveHistoryService::saveLogApprove($object->id, ServiceContract::class, $request->comment, ContractApproveHistory::KHONG_DUYET);
                $notification->url = route("ServiceContractAdditionAnnex.index", $object->id, false);
                $notification->content = Auth::user()->fullname . " không duyệt hợp đồng của bạn.";
            } else {
                ContractApproveHistoryService::saveLogApprove($object->id, ServiceContract::class, $request->comment, ContractApproveHistory::DUYET);
                $notification->url = route("ServiceContractAdditionAnnex.approver", $object->id, false);
                $notification->content = "Phụ lục hợp đồng dịch vụ số <b>" . $object->code . "</b> đã được duyệt";
            }

            $notification->status = 0;
            $notification->receiver_id = $object->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_" . $object->created_by, messageFromNotification($notification));

            DB::commit();
            return $this->responseSuccess();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function validApproveRequest2(ValidApproveRequest $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);

        $s3Client = new CmcS3Helper();
        $valid_approve_document = $s3Client->putFile($request->valid_approve_document, 'contracts');
        $object->valid_approve_document = $valid_approve_document;

        $object->status = 6;
        $object->valid_date = $request->valid_date;
        $object->save();

        $json->success = true;
        $json->message = "Duyệt hiệu lực thành công!";
        return Response::json($json);
    }

    public function printExpectAccounting(Request $request, $id)
    {
        $contract = ThisModel::findOrFail($id);

        DB::beginTransaction();
        try {
            $supportAccounting = new SupportAccounting();

            $template = $supportAccounting->printExpectAccounting($contract, ServiceContract::class, $request);

            return view('print', compact('template'));
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    /**
     * @param $id
     * cập nhật delivery_after_annex_discount cho 1 hđ
     */
    public function updateDeliveryAfterAnnexDiscount($id) {
        $serviceContract = ServiceContract::query()->findOrFail($id);
        $serviceContract->delivery_after_annex_discount = $serviceContract->delivery_cost + $serviceContract->delivery_cost_extra - $serviceContract->delivery_cost_discount;

        $serviceContract->save();
    }
}
