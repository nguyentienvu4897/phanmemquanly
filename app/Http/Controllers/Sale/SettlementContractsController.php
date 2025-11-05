<?php

namespace App\Http\Controllers\Sale;

use App\Datatables\Sale\SettlementContractDatatable;
use App\ExcelExports\FirmContractExportExcel;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Sale\SettlementContractApproveRequest;
use App\Http\Requests\Sale\SettlementContractChangeApproverRequest;
use App\Http\Requests\Sale\SettlementContractStoreRequest;
use App\Http\Requests\Sale\SettlementContractUpdateRequest;
use App\Http\Traits\ResponseTrait;
use App\Jobs\SettlemenHandleAdditionalAccounting;
use App\Jobs\SettlementContractExportMailJob;
use App\Model\Customers\WrServiceContract;
use App\Model\Sale\ContractApproveHistory;
use App\Model\Sale\ContractWaitingSettlement;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\ImplementDepartment;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\SettlementContract;
use App\Model\Warehouse\ProductImportRequest;
use App\Services\Sale\ContractApproveHistoryService;
use App\Services\Sale\Firm\Settlement\FirmSettlementContractAccountingService;
use App\Services\Sale\Firm\Settlement\FirmSettlementContractService;
use App\Services\Sale\Firm\Settlement\SettlemenHandleAdditionalAccountingService;
use App\Services\Sale\WarrantyRepair\Settlement\WrSettlementContractService;
use App\Services\Sale\SettlementContractService;
use App\Services\Sale\WarrantyRepair\Settlement\WrSettlementContractAccountingService;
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
use League\Flysystem\Exception;

class SettlementContractsController extends Controller
{
    use ResponseTrait;

    protected $view = 'sale.settlement_contract';
    protected $route = 'settlementContract';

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
     * @param SettlementContractDatatable $settlementContractDatatable
     * @return mixed
     */
    public function searchData(Request $request, SettlementContractDatatable $settlementContractDatatable)
    {
        return $settlementContractDatatable->dataTable($request);
    }

    /**
     * @return Application|Factory|View
     */
    public function create()
    {
        $object = new SettlementContract();
        return view($this->view . '.create', compact(['object']));
    }

    /**
     * @param SettlementContractStoreRequest $request
     * @return JsonResponse
     */
    public function store(SettlementContractStoreRequest $request)
    {
        $data = $request->only([
            'status',
            'contractable_id',
            'contractable_type',
            'product_export_request_id',
            'product_export_request_code',
            'borrow_sell_request_id',
            'borrow_sell_request_code',
            'contract_code',
            'customer_id',
            'customer_name',
            'identity_card_number',
            'customer_address',
            'customer_mobile',
            'note'
        ]);

        $product_export_request_id = null;
        if (isset($data['product_export_request_id'])) {
            $product_export_request_id = $data['product_export_request_id'];
        }
        $borrow_sell_request_id = null;
        if (isset($data['borrow_sell_request_id'])) {
            $borrow_sell_request_id = $data['borrow_sell_request_id'];
        }
        $query = SettlementContract::query()
            ->where([
                'contractable_id' => $data['contractable_id'],
                'contractable_type' => $data['contractable_type']
            ]);
        if ($product_export_request_id) {
            $query->where('product_export_request_id', $product_export_request_id);
        }
        if ($borrow_sell_request_id) {
            $query->where('borrow_sell_request_id', $borrow_sell_request_id);
        }
        if ($query->first()) {
            return $this->responseErrors("Không thể thực hiện hành đồng này do hợp đồng đã có quyết toán được tạo trước đây.");
        }

        $record = new SettlementContract();
        DB::beginTransaction();
        try {
            $contractable_id = $data['contractable_id'];
            $contractable_type = $data['contractable_type'];
            if ($contractable_type === FirmContract::class) {
                list($status, $rsl) = FirmSettlementContractService::getDataForSettlementContract($contractable_id,
                    (boolean)$request->get('calculate_interest'), false);
            } else if ($contractable_type == WrServiceContract::class) {
                list($status, $rsl) = WrSettlementContractService::getDataForSettlementContract($contractable_id,
                    (boolean)$request->get('calculate_interest'), false);
            } else {
                list($status, $rsl) = SettlementContractService::getDataForSettlementContract($contractable_id,
                    $contractable_type, (boolean)$request->get('calculate_interest'), $product_export_request_id,
                    $borrow_sell_request_id);
            }

            if (!$status) {
                return $this->responseErrors($rsl);
            }

            // $data['commission_sale'] = $rsl['settlement_info']['commission_sale'];
            $data['employee_name'] = $rsl['employee_name'];
            $data['department_name'] = $rsl['department_name'];
            $data['actual_revenue'] = $rsl['actual_revenue'];
            $data['actual_amount'] = $rsl['actual_amount'];
            $data['handover_date'] = $rsl['handover_date'];
            $data['payment_due_date'] = $rsl['payment_due_date'];
            $data['latest_payment_date'] = $rsl['latest_payment_date'];
            $data['number_days_calculate_interest'] = $data['days_overdue'] = $rsl['days_overdue'];
            $data['amount_calculate_interest'] = $rsl['amount_calculate_interest'];
            $data['product_export_id'] = $rsl['product_export_id'] ?? null;
            $data['product_export_code'] = $rsl['product_export_code'] ?? null;
            $data['borrow_sell_id'] = $rsl['borrow_sell_id'] ?? null;
            $data['borrow_sell_code'] = $rsl['borrow_sell_code'] ?? null;
            $record->fill($data);
            $record->generateCode();
            $record->save();

            $record->syncAttachments(setDefault($request, 'attachments'),
                setDefault($request, 'delete_attachments'));
            $record->markSettlementing();

            if ($record->status == SettlementContract::DOI_TP_DUYET) {
                // $record->checkAndCreateLiquidationRecord();
                $record->sendApprove('Trưởng phòng duyệt quyết toán hợp đồng');
            }
            DB::commit();
            return $this->responseSuccess($record);
        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->responseErrors($exception->getMessage());
        }
    }

    /**
     * @param $id
     * @return Application|Factory|JsonResponse|View
     */
    public function edit($id)
    {
        $object = SettlementContract::query()
            ->findOrFail($id);

        if (!$object->canEdit()) {
            return view('not_found');
        }
        $data = $object->toArray();

        if ($object->contractable_type === FirmContract::class) {
            list($status, $rsl) = FirmSettlementContractService::getDataForSettlementContract($object->contractable_id,
                $object->calculate_interest);
        } else if ($object->contractable_type === WrServiceContract::class) {
            list($status, $rsl) = WrSettlementContractService::getDataForSettlementContract($object->contractable_id,
                $object->calculate_interest);
        }  else {
            list($status, $rsl) = SettlementContractService::getDataForSettlementContract($object->contractable_id,
                $object->contractable_type, $object->calculate_interest, $object->product_export_request_id,
                $object->borrow_sell_request_id);
        }

        if (!$status) {
            return $this->responseErrors($rsl);
        }
        $data['customer_code'] = $rsl['customer_code'];
        $data['settlement_info'] = $rsl['settlement_info'];
        $data['export_info'] = $rsl['export_info'];
        $data['annex_info'] = $rsl['annex_info'];
        $data['support_accounting'] = $rsl['support_accounting'];
        $data['diff_info'] = $rsl['diff_info'] ?? [];
        $data['settlement_tabs'] = $rsl['settlement_tabs'] ?? [];
        $data['receive_percent'] = $rsl['receive_percent'];

        return view($this->view . '.edit', compact(['data', 'object']));
    }

    /**
     * @param SettlementContractUpdateRequest $request
     * @param $id
     * @return Application|Factory|JsonResponse|View
     */
    public function update(SettlementContractUpdateRequest $request, $id)
    {
        $record = SettlementContract::query()->findOrFail($id);
        if (!$record->canEdit()) {
            return view('not_found');
        }

        $data = $request->only(['status', 'note']);
        DB::beginTransaction();
        try {
            $record->fill($data);
            $record->save();
            $record->syncAttachments(setDefault($request, 'attachments'), setDefault($request, 'delete_attachments'));
            if ($record->status == SettlementContract::DOI_TP_DUYET) {
                $record->markSettlementing();
                // $record->checkAndCreateLiquidationRecord();
                $record->sendApprove('Trưởng phòng duyệt quyết toán hợp đồng');
            }
            DB::commit();
            return $this->responseSuccess($record);
        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->responseErrors($exception->getMessage());
        }
    }

    /**
     * @param $id
     * @return Application|Factory|JsonResponse|View
     */
    public function show($id)
    {
        $object = SettlementContract::query()
            ->with([
                'accounting.account',
                'accounting.refs',
                'accounting.customer',
                'accounting.employee.info',
                'accounting.product',
                'accounting.obj_department',
                'accounting.obj_part',
                'accounting.work',
                'detail',
                'firm_detail',
                'wr_detail',
                'customer' => function ($sql) {
                    $sql->select('id', 'code');
                },
                'employee_create.info',
                'attachments',
                'support_customer_1',
                'support_customer_2'
            ])
            ->findOrFail($id);
        if ($object->firm_detail) {
            $data = FirmSettlementContractService::getDataForShow($object);
        } else if ($object->wr_detail) {
            $data = WrSettlementContractService::getDataForShow($object);
        } else {
            if ($object->contractable_type === FirmContract::class) {
                list($status, $rsl) = FirmSettlementContractService::getDataForSettlementContract($object->contractable_id,
                    $object->calculate_interest);
            } else if ($object->contractable_type === WrServiceContract::class) {
                list($status, $rsl) = WrSettlementContractService::getDataForSettlementContract($object->contractable_id,
                    $object->calculate_interest);
            }
            if (!$status) return view('not_found');
            $data = $object->toArray();
            if (!(($data['payment_due_date'] ?? '')) && ($rsl['payment_due_date'] ?? '')) {
                $data['payment_due_date'] = $rsl['payment_due_date'];
                $object->payment_due_date = $rsl['payment_due_date'];
                $object->save();
            }
            $data['customer_code'] = $rsl['customer_code'] ?? '';
            $data['settlement_info'] = $rsl['settlement_info'] ?? '';
            $data['export_info'] = $rsl['export_info'] ?? '';
            $data['annex_info'] = $rsl['annex_info'] ?? '';
            $data['support_accounting'] = $rsl['support_accounting'] ?? '';
            $data['diff_info'] = $rsl['diff_info'] ?? [];
            $data['settlement_tabs'] = $rsl['settlement_tabs'] ?? [];
            $data['receive_percent'] = $rsl['export_info']['receive_percent'] ?? '';
            if ($object->calculate_interest && $object->handover_date && $object->actual_revenue) {
                $data['days_calculate_interest'] = $rsl['days_calculate_interest'];
            }

            $days_overdue = $object->days_overdue;
            $price_type = $object->contractable->price_type ?: 1;
            $company = Auth::user()->info->company;
            if ($object->contractable_type == WrServiceContract::class) {
                $max_days = $company->overdue_date_max_service;
            } elseif ($price_type == 1) {
                $max_days = $company->overdue_date_max_customer;
            } else {
                $max_days = $company->overdue_date_max_agency;
            }
            $data['disabled_calculate_interest'] = $days_overdue > $max_days || count($data['support_accounting']['departments_support'] ?? []);

            if ($object->status == SettlementContract::DOI_KT_DUYET) {
                $data['date_accounting'] = Carbon::now()->format('Y-m-d');
            }
        }
        $object->getLogApproves($object->id, SettlementContract::class);
        $data['log_approves'] = $object->log_approves;

        return view($this->view . '.show', compact(['data', 'object']));
    }

    /**
     * @param SettlementContractChangeApproverRequest $request
     * @param $id
     * @return JsonResponse
     * @throws Exception
     */
    public function changeValidApprover(SettlementContractChangeApproverRequest $request, $id)
    {
        $object = SettlementContract::query()->findOrFail($id);
        DB::beginTransaction();
        try {
            $object->status = SettlementContract::DOI_BGD_DUYET;
            $object->valid_approver_id = $request->approver_id;
            $object->change_valid_approver_note = $request->note;
            $object->calculate_interest = true;
            $object->save();
            $object->syncAttachments(setDefault($request, 'attachments'), setDefault($request, 'delete_attachments'));
            NotificationHelper::sendNotify($object->valid_approver_id,
                route("settlementContract.show", $object->id, false),
                "Bạn có một quyết toán hợp đồng cần duyệt hiệu lực từ " . $object->employee_create->fullname);
            DB::commit();
            return $this->responseSuccess([], "Chuyển duyệt thành công!");
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    /**
     * @param SettlementContractApproveRequest $request
     * @param $id
     * @return JsonResponse
     * @throws Exception
     */
    public function approve(SettlementContractApproveRequest $request, $id)
    {
        set_time_limit(0);
        $record = SettlementContract::query()->findOrFail($id);
        if (!$record->canDepartmentApprove()) {
            return $this->responseErrors('Không có quyền!');
        }
        $status = $this->checkImportReturn($record->contractable_id, $record->contractable_type);
        if (!$status) {
            return $this->responseErrors('Chưa hoàn thành nhập trả lại!');
        }



        DB::beginTransaction();
        try {
            $record->status = $request->status;
            $record->reject_note = $request->reject_note;
            $old_approver_id = $record->approver_id;
            $record->approver_id = Auth::id();
            $record->approved_time = Carbon::now();
            $record->calculate_interest = $request->boolean('calculate_interest');
            $record->tndn_extra = $request->get('tndn_extra');
            $record->tndn_extra_option = $request->get('tndn_extra_option');
            $record->date_accounting = $request->date_accounting;
            $record->support_customer_1 = $request->support_customer_1;
            $record->support_customer_2 = $request->support_customer_2;
            if ($record->status == SettlementContract::DA_DUYET && $record->calculate_interest) {
                $record->interest_rate = $request->interest_rate;
                if (!$record->interest_rate) {
                    return $this->responseErrors("Vui lòng nhập lãi suất",
                        ["interest_rate" => ["Vui lòng nhập lãi suất"]]);
                }
                $record->amount_interest = $request->get('amount_interest');
            }
            $record->save();
            $record->syncAttachments(setDefault($request, 'attachments'), setDefault($request, 'delete_attachments'));
            $content = null;
            if ($record->status == SettlementContract::TU_CHOI) {
                $content = "Quyết toán hợp đồng " . $record->contract_code . " của bạn không được duyệt.";
                $record->unMarkSettlement();
            } elseif ($record->status == SettlementContract::DOI_KT_DUYET) {
                $content = "Quyết toán hợp đồng " . $record->contract_code . " đã được trưởng phòng duyệt.";
                $record->sendApprove('Kế toán duyệt quyết toán hợp đồng', false);
                // lưu log duyệt hợp đồng
                ContractApproveHistoryService::saveLogApprove($record->id, SettlementContract::class,
                    $request->approver_comment, ContractApproveHistory::TRUONG_PHONG_DUYET);

            } elseif ($record->status == SettlementContract::DA_DUYET) {
                if ($record->contractable_type === FirmContract::class) {
                    FirmSettlementContractAccountingService::processAccounting($record, $request);
                } else if ($record->contractable_type === WrServiceContract::class) {
                    WrSettlementContractAccountingService::processAccounting($record, $request);
                }
                $content = "Quyết toán hợp đồng " . $record->contract_code . " đã được kế toán duyệt.";
                $record->markSettlement();
                $url = route($this->route . ".show", $record->id, false);
                NotificationHelper::sendNotify($old_approver_id, $url, $content);
                // lưu log duyệt hợp đồng
                ContractApproveHistoryService::saveLogApprove($record->id, SettlementContract::class,
                $request->approver_comment, ContractApproveHistory::KE_TOAN_DUYET);
                $data = $this->getDataDetail($record->id);
                // Xử lý tạo hạch toán bổ sung
                // SettlemenHandleAdditionalAccounting::dispatch($data);
                SettlemenHandleAdditionalAccountingService::handleAccounting($data);
            }
            if ($content) {
                $url = route($this->route . ".show", $record->id, false);
                NotificationHelper::sendNotify($record->employee_create, $url, $content);
            }
            DB::commit();
            return $this->responseSuccess($record);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    /**
     * @param $id
     * @return RedirectResponse
     */
    public function delete($id)
    {
        $object = SettlementContract::query()->findOrFail($id);
        if (!$object->canDelete()) {
            $message = array(
                "message" => "Không thể xóa!",
                "alert-type" => "warning"
            );
            return redirect()->route($this->route . '.index')->with($message);
        }

        DB::beginTransaction();

        try {
            $object->unMarkSettlement();
            $object->delete();

            // cập nhật lại vào danh sách chờ quyết toán
            $condition = [
                'contractable_id' => $object->contractable_id,
                'contractable_type' => $object->contractable_type,
            ];
            if ($object->product_export_request_id) {
                $condition['product_export_request_id'] = $object->product_export_request_id;
            }
            ContractWaitingSettlement::withTrashed()
                ->where($condition)
                ->restore();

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

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function getDataForSettlementContract(Request $request)
    {
        $contractable_id = $request->get('contractable_id');
        $contractable_type = $request->get('contractable_type');
        $status = $this->checkImportReturn($contractable_id, $contractable_type);
        if (!$status) {
            return $this->responseErrors('Chưa hoàn thành nhập trả lại!');
        }
        if ($contractable_id && $contractable_type) {
            if ($contractable_type === FirmContract::class) {
                list($status, $data) = FirmSettlementContractService::getDataForSettlementContract($contractable_id,
                    (boolean)$request->get('calculate_interest'));
            } else if ($contractable_type === WrServiceContract::class) {
                list($status, $data) = WrSettlementContractService::getDataForSettlementContract($contractable_id,
                    (boolean)$request->get('calculate_interest'));
            }
            if ($status) {
                return $this->responseSuccess($data);
            } else {
                return $this->responseErrors($data);
            }

        }
        return $this->responseSuccess();
    }

    public function checkPromotion ($id)
    {
        $isOK = true;
        $contract = FirmContract::query()->find($id);
        $product_promotions = $contract->product_promotions;
        foreach ($product_promotions as $p) {
            // * 100 và làm tròn để tránh trường hợp + lẻ
            if (round($p->take_qty * 100) > 0 && round($p->take_qty * 100) > round($p->exported_qty * 100)) {
                $isOK = false;
                break;
            }
        }
        if (!$isOK) {
            return $this->responseErrors(FirmContract::TITLE[$contract->type] . " chưa xuất hết hàng khuyến mại");
        }
        return $this->responseSuccess();
    }

    public function getDataDetail($id) {
        $object = SettlementContract::query()
            ->with([
                'accounting.account',
                'accounting.refs',
                'accounting.customer',
                'accounting.employee.info',
                'accounting.product',
                'accounting.obj_department',
                'accounting.obj_part',
                'accounting.work',
                'detail',
                'firm_detail',
                'wr_detail',
                'customer' => function ($sql) {
                    $sql->select('id', 'code');
                },
                'employee_create.info',
                'attachments',
                'support_customer_1',
                'support_customer_2'
            ])
            ->findOrFail($id);
        if ($object->firm_detail) {
            $data = FirmSettlementContractService::getDataForShow($object);
        } else if ($object->wr_detail) {
            $data = WrSettlementContractService::getDataForShow($object);
        } else {
            if ($object->contractable_type === FirmContract::class) {
                list($status, $rsl) = FirmSettlementContractService::getDataForSettlementContract($object->contractable_id,
                    $object->calculate_interest);
            } else if ($object->contractable_type === WrServiceContract::class) {
                list($status, $rsl) = WrSettlementContractService::getDataForSettlementContract($object->contractable_id,
                    $object->calculate_interest);
            }
            $data = $object->toArray();
            if (!(($data['payment_due_date'] ?? '')) && ($rsl['payment_due_date'] ?? '')) {
                $data['payment_due_date'] = $rsl['payment_due_date'];
                $object->payment_due_date = $rsl['payment_due_date'];
                $object->save();
            }
            $data['customer_code'] = $rsl['customer_code'] ?? '';
            $data['settlement_info'] = $rsl['settlement_info'] ?? '';
            $data['export_info'] = $rsl['export_info'] ?? '';
            $data['annex_info'] = $rsl['annex_info'] ?? '';
            $data['support_accounting'] = $rsl['support_accounting'] ?? '';
            $data['diff_info'] = $rsl['diff_info'] ?? [];
            $data['settlement_tabs'] = $rsl['settlement_tabs'] ?? [];
            $data['receive_percent'] = $rsl['export_info']['receive_percent'] ?? '';
            if ($object->calculate_interest && $object->handover_date && $object->actual_revenue) {
                $data['days_calculate_interest'] = $rsl['days_calculate_interest'];
            }

            $days_overdue = $object->days_overdue;
            $price_type = $object->contractable->price_type ?: 1;
            $company = Auth::user()->info->company;
            if ($object->contractable_type == WrServiceContract::class) {
                $max_days = $company->overdue_date_max_service;
            } elseif ($price_type == 1) {
                $max_days = $company->overdue_date_max_customer;
            } else {
                $max_days = $company->overdue_date_max_agency;
            }
            $data['disabled_calculate_interest'] = $days_overdue > $max_days || count($data['support_accounting']['departments_support'] ?? []);

            if ($object->status == SettlementContract::DOI_KT_DUYET) {
                $data['date_accounting'] = Carbon::now()->format('Y-m-d');
            }
        }
        $object->getLogApproves($object->id, SettlementContract::class);
        $data['log_approves'] = $object->log_approves;
        return $data;
    }

    public function exportList(Request $request) {
        $objects = SettlementContract::searchByFilter($request)->get();

        if (count($objects) < 1000) {
            $printService = new SettlementContract();
            $result = $printService->getDataForExport($objects, $request);

            return (new FirmContractExportExcel())
                ->forData($result)
                ->download('danh_sach_quyet_toan_hop_dong.xlsx');
        } else {
            $user = auth()->user();
            SettlementContractExportMailJob::dispatch($user, $objects, $request);
            $message = array(
                "message" => "Danh sách quyết toán hợp đồng sẽ được gửi về mail sau ít phút!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        }
    }

    public function checkImportReturn ($contractable_id, $contractable_type) {
        $status = true;

        // check chưa hoàn thành nhập hàng trả lại
        $per = ProductImportRequest::query()->where('pir.type', 4)->from('product_import_requests as pir')
        ->leftJoin('product_export_requests as per', 'per.id', '=', 'pir.product_export_request_id');
        if ($contractable_type == FirmContract::class) {
            $per = $per->where('per.firm_contract_id', $contractable_id);
        } else if ($contractable_type == WrServiceContract::class) {
            $per = $per->where('per.wr_service_contract_id', $contractable_id);
        }
        $per = $per->whereNotIn('pir.status', [5,6])->first();

        if ($per) {
            $status = false;
        }

        $bsr = ProductImportRequest::query()->where('pir.type', 9)->from('product_import_requests as pir')
        ->leftJoin('borrow_sell_requests as bsr', 'bsr.id', '=', 'pir.borrow_sell_request_id');
        if ($contractable_type == FirmContract::class) {
            $bsr = $bsr->where('bsr.contractable_id', $contractable_id)->where('bsr.contractable_type', FirmContract::class);
        } else if ($contractable_type == WrServiceContract::class) {
            $bsr = $bsr->where('bsr.contractable_id', $contractable_id)->where('bsr.contractable_type', WrServiceContract::class);
        }
        $bsr = $bsr->whereNotIn('pir.status', [5,6])->first();

        if ($bsr) {
            $status = false;
        }

        return $status;
    }


}
