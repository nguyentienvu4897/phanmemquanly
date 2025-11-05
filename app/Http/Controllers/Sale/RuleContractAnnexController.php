<?php

namespace App\Http\Controllers\Sale;

use App\Contract;
use App\Employee;
use App\Http\Controllers\Controller;
use App\Http\Requests\RuleContractAnnex\RuleContractAnnexApproveRequest;
use App\Http\Requests\RuleContractAnnex\RuleContractAnnexStoreRequest;
use App\Http\Requests\RuleContractAnnex\RuleContractAnnexUpdateRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Notification;
use App\Model\Sale\RuleContractAnnex as ThisModel;
use App\Quotation;
use Carbon\Carbon;
use DB;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Response;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class RuleContractAnnexController extends Controller
{
    protected $view = 'sale.rule_contract_annexes';
    protected $route = 'RuleContractAnnex';

    use ResponseTrait;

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
     * @return Application|Factory|View
     */
    public function create()
    {
        return view($this->view . '.create');
    }

    /**
     * @param RuleContractAnnexStoreRequest $request
     * @return JsonResponse
     * todo: cần lưu thêm giá trị hàng hóa bổ sung, điều chỉnh tăng giảm
     */
    public function store(RuleContractAnnexStoreRequest $request)
    {
        $contract = Contract::query()->find($request->parent_contract_id);
        $quotation = Quotation::findOrFail($request->quotation_id);
        if (!$contract->canRuleContractAnnex()) {
            return $this->responseErrors("Hợp đồng không hợp lệ");
        }

        DB::beginTransaction();
        try {
            $object = new ThisModel();
            $object->forceFill($contract->getAttributes());
            $object->created_at = $object->updated_at = Carbon::now();
            $object->created_by = $object->updated_by = Auth::id();
            $object->id = null;
            $object->sale_invoice_percent = $contract->sale_invoice_percent ?: 0;
            $object->sale_invoice = $contract->sale_invoice ?: 0;
            $object->code = $request->code;
            $object->count = 1;
            $object->parent_contract_id = $request->parent_contract_id;
            $object->type = Contract::PL_HDNT;
            $object->price_type = $quotation->price_type;

            $object->contract_type = $request->contract_type;
            $object->template = $request->template;
            $object->credit_limit = $request->credit_limit;
            $object->payment_method = $request->payment_method;
            $object->payment_method_content = $request->payment_method_content;
            $object->payment_slow_limit = $request->payment_slow_limit;
            $object->total_products_additional_count = $request->total_products_additional_count;
            $object->total_products_additional_amount = $request->total_products_additional_amount;
            $object->total_products_adjust_increase_count = $request->total_products_adjust_increase_count;
            $object->total_products_adjust_increase_amount = $request->total_products_adjust_increase_amount;
            $object->total_products_adjust_reduce_count = $request->total_products_adjust_reduce_count;
            $object->total_products_adjust_reduce_amount = $request->total_products_adjust_reduce_amount;
            $object->note = $request->note;

            $approver_role = Role::query()->find($request->approver_role_id);
            $object->approver_role_id = $request->approver_role_id;
            $object->approver_role = $approver_role->display_name;
            $object->approver_id = $request->approver_id;

            $object->status = $request->status;
            if ($object->customer_type == 2) $object->customer_deputy_id = null;
            $object->save();

            $object->quotations()->sync([$request->quotation_id => ['index' => 0]]);
            $object->syncProducts($request->products);

            if ($object->status == ThisModel::CHO_DUYET) {
                $object->send();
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
    public function edit($id)
    {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) {
            return view('not_found');
        }
        $object = ThisModel::getDataForEdit($id);
        return view($this->view . '.edit', compact(['object']));
    }

    /**
     * @param RuleContractAnnexUpdateRequest $request
     * @param $id
     * @return JsonResponse
     */
    public function update(RuleContractAnnexUpdateRequest $request, $id)
    {
        $object = ThisModel::query()->findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Không có quyền');
        }

        DB::beginTransaction();
        try {
            $object->contract_type = $request->contract_type;
            $object->template = $request->template;
            $object->credit_limit = $request->credit_limit;
            $object->payment_method = $request->payment_method;
            $object->payment_method_content = $request->payment_method_content;
            $object->payment_slow_limit = $request->payment_slow_limit;
            $object->total_products_additional_count = $request->total_products_additional_count;
            $object->total_products_additional_amount = $request->total_products_additional_amount;
            $object->total_products_adjust_increase_count = $request->total_products_adjust_increase_count;
            $object->total_products_adjust_increase_amount = $request->total_products_adjust_increase_amount;
            $object->total_products_adjust_reduce_count = $request->total_products_adjust_reduce_count;
            $object->total_products_adjust_reduce_amount = $request->total_products_adjust_reduce_amount;
            $object->note = $request->note;

            $approver_role = Role::query()->find($request->approver_role_id);
            $object->approver_role_id = $request->approver_role_id;
            $object->approver_role = $approver_role->display_name;
            $object->approver_id = $request->approver_id;

            $object->status = $request->status;
            $object->save();

            $object->syncProducts($request->products);

            if ($object->status == ThisModel::CHO_DUYET) {
                $object->send();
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
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) {
            return view('not_found');
        }
        $data = ThisModel::getDataForShow($id);

        return view($this->view . '.show', compact(['object', 'data']));
    }

    /**
     * @param $id
     * @return RedirectResponse
     */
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
        return redirect()->route($this->route . '.index')->with($message);
    }

    /**
     * @param RuleContractAnnexApproveRequest $request
     * @param $id
     * @return JsonResponse
     */
    public function approve(RuleContractAnnexApproveRequest $request, $id)
    {
        $object = ThisModel::query()->findOrFail($id);

        DB::beginTransaction();
        try {
            if ($request->status == ThisModel::DA_DUYET) {
                if ($object->hasAdjustedPrice()) {
                    if (Auth::user()->can('Duyệt hợp đồng nguyên tắc')) {
                        $object->approve($request->comment);
                        $object->syncFinalProducts();
                    } else {
                        return $this->responseErrors("Phụ lục này có điều chỉnh giá, Bạn không có quyền duyệt");
                    }
                } else {
                    $object->approve($request->comment);
                    $object->syncFinalProducts();
                }
            }

            if ($request->status == ThisModel::DANG_TAO) {
                $object->reject($request->comment);
            }

            DB::commit();
            return $this->responseSuccess();
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     * chuyển duyệt phụ lục
     */
    public function changeApprover(Request $request, $id)
    {
        $object = ThisModel::query()->findOrFail($id);
        $json = new \stdClass();

        $validate = \Validator::make(
            $request->all(),
            [
                'approver_id' => 'required|exists:employees,id',
                'role_id' => 'required|exists:roles,id',
                'note' => 'required',
            ],
            [
                'approver_id.required' => 'Bắt buộc phải nhập',
                'role_id.required' => 'Bắt buộc phải nhập',
                'role_id.exists' => 'Không tồn tại',
                'note.required' => 'Bắt buộc phải nhập',
            ]
        );

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Chuyển duyệt phụ lục hợp đồng thất bại!";
            return Response::json($json);
        }

        $new_approver = Employee::find($request->approver_id);

        if ($object->hasAdjustedPrice()) {
            return $this->responseErrors("Phụ lục này có điều chỉnh giá, Bạn không có quyền chuyển duyệt");
        }

        if (!$new_approver->can('Duyệt hợp đồng nguyên tắc')) {
            return $this->responseErrors($new_approver->fullname . " không có quyền duyệt hợp đồng!");
        }

        $approver_role = Role::findOrFail($request->role_id);

        $object->approver_id = $request->approver_id;
        $object->valid_approver_id = $request->approver_id;
        $object->approver_role_id = $request->role_id;
        $object->approver_role = $approver_role->display_name;
        $object->change_approver_note = $request->note;
        $object->approver_changed = 1;

        $object->save();

        $notification = new Notification();
        $notification->url = route("RuleContractAnnex.show", $object->id, false);
        $notification->content = "Phụ lục hợp đồng nguyên tắc <b>" . $object->code . "</b> đã được đổi người duyệt";
        $notification->status = 0;
        $notification->receiver_id = $object->created_by;
        $notification->created_by = Auth::user()->id;
        $notification->save();
        Redis::publish("user_notification_" . $object->created_by, messageFromNotification($notification));

        $approver_notification = new Notification();
        $approver_notification->url = route("RuleContractAnnex.show", $object->id, false);
        $approver_notification->content = "Bạn có một phụ lục hợp đồng nguyên tắc mới cần duyệt từ " . $object->employee_create->fullname;
        $approver_notification->status = 0;
        $approver_notification->receiver_id = $object->approver_id;
        $approver_notification->created_by = $object->created_by;
        $approver_notification->save();
        Redis::publish("user_notification_" . $object->approver_id, messageFromNotification($approver_notification));

        $json->success = true;
        $json->message = "Chuyển duyệt phụ lục hợp đồng thành công!";
        return Response::json($json);
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function print($id)
    {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) {
            return view('not_found');
        }
        return $object->print_template;
    }
}
