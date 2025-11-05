<?php

namespace App\Http\Controllers\IncomeExpenditure;

use App\Contract;
use App\ExcelExports\BillAdjustDeptRequestExcel;
use App\Http\Controllers\Controller;
use App\Http\Requests\IncomeExpenditure\BillAdjustDeptRequests\BillAdjustDeptRequestChangeStatusRequest;
use App\Http\Requests\IncomeExpenditure\BillAdjustDeptRequests\BillAdjustDeptRequestStoreRequest;
use App\Http\Requests\IncomeExpenditure\BillAdjustDeptRequests\BillAdjustDeptRequestUpdateRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\OpeningContract;
use App\Model\Common\ReportTemplate;
use App\Model\Customers\WrServiceContract;
use App\Model\IncomeExpenditure\BillAdjustDeptRequest;
use App\Model\Sale\ServiceContract;
use Carbon\Carbon;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;
use App\Helpers\NotificationHelper;

class BillAdjustDeptRequestController extends Controller
{
    use ResponseTrait;

    protected $view = 'income_expenditure.bill_adjust_dept_requests';

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function index(Request $request)
    {
        $_type = $request->get('_type', 'index');
        return view($this->view . '.index', compact(['_type']));
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws Exception
     */
    public function searchData(Request $request)
    {
        $bill_adjust_dept_request = BillAdjustDeptRequest::searchByFilter($request);

        return Datatables::of($bill_adjust_dept_request)
            ->editColumn('code', function ($record) {
                return '<a href="' . route('bill_adjust_dept_request.show', $record->id) . '" title="Xem">' . $record->code . '</a>';
            })
            ->editColumn('bill_income_report_code', function ($record) {
                return $record->bill_income_report
                    ? '<a href="' . route('bill_income_report.show', $record->bill_income_report->id) . '"  title="Xem" target="_blank">' . $record->bill_income_report->code . '</a>'
                    : '';
            })
            ->editColumn('created_at', function ($record) {
                return Carbon::parse($record->created_at)->format('d/m/Y');
            })
            ->editColumn('created_by', function ($record) {
                return $record->employee_create->info->fullname;
            })
            ->editColumn('department_name', function ($record) {
                return $record->employee_create->info->department->name;
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, BillAdjustDeptRequest::STATUSES);
            })
            ->editColumn('customer', function ($object) {
                $customer = $object->details[0]->items[0]->customer_new ?? null;
                return $customer ? $customer->code . ' - ' . $customer->fullname : null;
            })
            ->editColumn('total_amount', function ($object) {
                return number_format($object->total_amount);
            })
            ->editColumn('send_approve_date', function ($object) {
                return $object->send_approve_date ? Carbon::parse($object->send_approve_date)->format('d/m/Y') : null;
            })
            ->editColumn('approved_by', function ($object) {
                return $object->approved_by->info->fullname ?? null;
            })
            ->addColumn('action', function ($object) {
                $html = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                $html .= ' <a href="' . route('bill_adjust_dept_request.print',
                        $object->id) . '" class="dropdown-item" title="In">  In</a>';

                $html .= '<a href="' . route('bill_adjust_dept_request.export', $object->id) . '" title="Xuất Excel" class="dropdown-item export-billcome"
                data-id="' . $object->id . '"> Xuất Excel</a> ';

                if ($object->canEdit()) {
                    $html .= ' <a href="' . route('bill_adjust_dept_request.edit',
                            $object->id) . '" class="dropdown-item" title="Sửa">  Sửa </a>';
                }

                if ($object->canDelete()) {
                    $html .= ' <a href="' . route('bill_adjust_dept_request.delete',
                            $object->id) . '" class="dropdown-item delete" title="Sửa">  Xóa </a>';
                }

                if ($object->canCreateBillAdjustDept()) {
                    $html .= ' <a href="' . route('bill_adjust_dept.create') . '?bill_adjust_dept_request_id=' . $object->id . '" class="dropdown-item" title="Tạo phiếu kế toán">  Tạo phiếu kế toán </a>';
                }

                return $html;
            })
            ->rawColumns(['action', 'status', 'code', 'bill_income_report_code'])
            ->addIndexColumn()
            ->make(true);
    }

    public function show($id)
    {
        $data = BillAdjustDeptRequest::getDataForEdit($id);
        return view($this->view . '.show', compact('data'));
    }

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function create(Request $request)
    {
        return view($this->view . '.create');
    }

    /**
     * @param BillAdjustDeptRequestStoreRequest $request
     * @return JsonResponse
     */
    public function store(BillAdjustDeptRequestStoreRequest $request)
    {
        list($status, $message) = $this->validateRequest($request);
        if (!$status) {
            return $this->responseErrors($message);
        }
        $message = 'Thêm phiếu yêu cầu điều chỉnh công nợ thành công!';
        DB::beginTransaction();
        try {
            $data = $request->all();
            /** @var BillAdjustDeptRequest $bill_adjust_dept_request */

            $bill_adjust_dept_request = BillAdjustDeptRequest::create(array_merge([
                'code' => BillAdjustDeptRequest::generateCode()
            ], $data));

            $bill_adjust_dept_request->syncDetails($request->details);

            if ($bill_adjust_dept_request->status == BillAdjustDeptRequest::STATUS_AWAITING_APPROVE) {
                $bill_adjust_dept_request->send_approve_date = Carbon::now();
                $bill_adjust_dept_request->save();
                // gui thong bao
                $content = "Bạn có phiếu yêu cầu điều chỉnh công nợ cần duyệt từ " . auth()->user()->fullname;
                $url = route("bill_adjust_dept_request.show", $bill_adjust_dept_request->id, false);
                NotificationHelper::sendNotifyWithPermission('Kế toán thanh toán', $url, $content);
                $message = "Phiếu yêu cầu điều chỉnh tạo thành công!";
            }
            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors('Thêm phiếu yêu cầu điều chỉnh thất bại!');
        }
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function edit($id)
    {
        $data = BillAdjustDeptRequest::getDataForEdit($id);

        return view($this->view . '.edit', compact('data'));
    }

    /**
     * @param BillAdjustDeptRequestStoreRequest $request
     * @param $id
     * @return JsonResponse
     */
    public function update(BillAdjustDeptRequestStoreRequest $request, $id)
    {
        list($status, $message) = $this->validateRequest($request);
        if (!$status) {
            return $this->responseErrors($message);
        }
        $message = 'Cập nhật phiếu yêu cầu điều chỉnh công nợ!';
        DB::beginTransaction();
        try {
            $data = $request->all();

            /** @var BillAdjustDeptRequest $bill_adjust_dept_request */
            $bill_adjust_dept_request = BillAdjustDeptRequest::query()->where('id', $id)->first();

            $bill_adjust_dept_request->syncDetails($request->details);

            $bill_adjust_dept_request->update($data);

            if ($bill_adjust_dept_request->status == BillAdjustDeptRequest::STATUS_AWAITING_APPROVE) {
                $bill_adjust_dept_request->send_approve_date = Carbon::now();
                $bill_adjust_dept_request->save();
                // gui thong bao
                $content = "Bạn có một phiếu điều chỉnh công nợ cần duyệt từ " . auth()->user()->fullname;
                $url = route("bill_adjust_dept_request.show", $bill_adjust_dept_request->id, false);
                NotificationHelper::sendNotifyWithPermission('Kế toán thanh toán', $url, $content);
                $message = "Phiếu yêu cầu điều chỉnh công nợ tạo thành công!";
            }

            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors('Cập nhật phiếu yêu cầu điều chỉnh thất bại!');
        }
    }

    public function validateRequest($request)
    {
        $status = true;
        $message = '';
        foreach ($request->details as $detail) {
            foreach($detail['items'] as $item) {
                if ($detail['is_begin'] != 1 && $item['is_begin'] != 1) { // không phải đầu kì có 2 TH
                    // Là hợp đồng nguyên tắc và chọn phiếu yc xuất hàng
                    if (isset($detail['exportable_id']) && isset($item['exportable_id']) && $detail['exportable_id'] == $item['exportable_id'] && $detail['exportable_type'] == $item['exportable_type']) {
                        $status = false;
                        $message = 'Phiếu yêu cầu xuất hàng điều chuyển đến trùng với điều chuyển từ';
                        break;
                    }
                    // là hợp đồng thường
                    if (!isset($detail['exportable_id']) && !isset($item['exportable_id']) && $detail['contractable_id'] == $item['contractable_id']) {
                        $status = false;
                        $message = 'Hợp đồng điều chuyển đến trùng với điều chuyển từ';
                        break;
                    }
                }
                // là đầu kì có 1 TH là hợp đồng nguyên tắc không có phiếu yc xuất hàng
                if ($detail['is_begin'] == 1 && $item['is_begin'] == 1 && $detail['contractable_id'] == $item['contractable_id']) {
                    $status = false;
                    $message = 'Hợp đồng điều chuyển đến trùng với điều chuyển từ';
                    break;
                }
            }
        }
        return [$status, $message];
    }

    /**
     * @param $id
     * @return RedirectResponse
     */
    public function delete($id)
    {
        BillAdjustDeptRequest::query()->where('id', $id)->delete();

        return redirect()->back()->with([
            'message' => 'Xóa phiếu yêu cầu điều chỉnh thành công!',
            "alert-type" => "success"
        ]);
    }

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function forAccounting(Request $request)
    {
        return view($this->view . '.forAccounting');
    }

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function approved(Request $request)
    {
        return view($this->view . '.approved');
    }

    /**
     * @param $id
     * @return JsonResponse
     */
    public function getDataForBillAdjustDept($id)
    {
        $bill = BillAdjustDeptRequest::find($id);
        if (!$bill) return $this->responseErrors('Không hợp lệ');
        $data = BillAdjustDeptRequest::getDataForBillAdjustDept($id);

        return $this->responseSuccess($data);
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function print($id)
    {
        /** @var BillAdjustDeptRequest $billAdjustDeptRequest */
        $billAdjustDeptRequest = BillAdjustDeptRequest::findOrFail($id);

        $template = ReportTemplate::where('id', ReportTemplate::PHIEU_YEU_CAU_DIEU_CHINH_CONG_NO)->firstOrFail();
        $template = fillReport($template->template, $billAdjustDeptRequest->print_data);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function export($id, Request $request)
    {
        /** @var BillAdjustDeptRequest $billAdjustDeptRequest */
        $billAdjustDeptRequest = BillAdjustDeptRequest::findOrFail($id);

        return (new BillAdjustDeptRequestExcel())
            ->forData($billAdjustDeptRequest->excel_data, $billAdjustDeptRequest)
            ->download('chi_tiet_yeu_cau_dieu_chinh_cong_no.xlsx');
    }

    public function changeStatus($id, BillAdjustDeptRequestChangeStatusRequest $request)
    {
        $bill = BillAdjustDeptRequest::query()->where('id', $id)->first();
        $bill->status = $request->status;
        $bill->note_reject = $request->note_reject;
        $bill->save();
        return $this->responseSuccess();
    }

    public function getContractAdjustFrom(Request $request)
    {
        $data = [];
        $accountGroupContract = AccountDetail::getDeptAccountGroup(1311);

        $accountGroupInvoiceable = AccountDetail::getDeptAccountGroup(1311, 'invoiceable');
        $accountGroupBillable = AccountDetail::getDeptAccountGroup(1311, 'billable');

        $accountGroupInvoiceableByBorrowSell = AccountDetail::getDeptAccountGroup(1311, 'invoiceable', 'borrow_sell');
        $accountGroupBillableByBorrowSell = AccountDetail::getDeptAccountGroup(1311, 'billable', 'borrow_sell');

        $getDeclareDebtBegin = AccountDetail::getDeclareDebtBegin();

        $contracts = BillAdjustDeptRequest::getDataContract($request);
        $this->renderContractableData($data, $request, $contracts, $accountGroupContract, $accountGroupInvoiceable, $accountGroupBillable, $accountGroupInvoiceableByBorrowSell, $accountGroupBillableByBorrowSell, $getDeclareDebtBegin);

        $firm_contracts = BillAdjustDeptRequest::getDataFirmContract($request);
        $this->renderContractableData($data, $request, $firm_contracts, $accountGroupContract);

        $service_contracts = BillAdjustDeptRequest::getDataServiceContract($request);
        $this->renderContractableData($data, $request, $service_contracts, $accountGroupContract);

        // $project_contracts = BillAdjustDeptRequest::getDataProjectContract($request);
        // $this->renderContractableData($data, $request, $project_contracts, $accountGroupContract);

        $opening_contracts = BillAdjustDeptRequest::getDataOpeningContract($request);
        $this->renderContractableData($data, $request, $opening_contracts, $accountGroupContract);

        $wr_contracts = WrServiceContract::getDataOpeningContract($request);
        $this->renderContractableData($data, $request, $wr_contracts, $accountGroupContract);

        $dataSorted = collect($data)->sort(function ($a, $b) {
            if ($a['remain_debt'] == $b['remain_debt']) {
                return $a['created_at'] < $b['created_at'];
            }
            return $a['remain_debt'] < $b['remain_debt'];
        });
        return $this->responseSuccess($dataSorted->values()->all());
    }

    public function renderContractableData(&$data, $request, $contracts, $accountGroupContract, $accountGroupInvoiceable = [], $accountGroupBillable = [], $accountGroupInvoiceableByBorrowSell = [], $accountGroupBillableByBorrowSell = [], $getDeclareDebtBegin = [])
    {
        if (isset($contracts)) {
            foreach ($contracts as $contract) {
                $key_contract = $contract->id.'-'.get_class($contract);
                $data_account = $accountGroupContract[$key_contract] ?? null;
                $dept = 0;
                if ($data_account) {
                    $dept = floatval($data_account['dept_1311']) - floatval($data_account['has_1311']);
                }
                $data_debt_begin = $getDeclareDebtBegin[$key_contract] ?? null;
                if ($data_debt_begin) {
                    $debt_begin = floatval($data_debt_begin['dept_1311']) - floatval($data_debt_begin['has_1311']);
                }
                $item = [
                    'customer_id' => $contract->customer_id,
                    'customer_name' => $contract->customer->fullname,
                    'customer_code' => $contract->customer->code,
                    'contract_id' => $contract->id,
                    'contract_code' => $contract->code,
                    'contract_name' => $contract->name,
                    'contract_link' => $contract->link,
                    'type' => $contract->type,
                    'contractable_type' => get_class($contract),
                    'contract_created_by' => $contract->employee_create->info->fullname ?? null,
                    'is_rule_contract' => in_array($contract->type , [Contract::HOP_DONG_NGUYEN_TAC, Contract::PL_HDNT]) && get_class($contract) == Contract::class,
                    'payed_cost' => $contract->payed_cost ?? 0,
                    'remain_debt' => $dept,
                    'debt_begin' => $debt_begin ?? 0,
                    'created_at' => $contract->created_at,
                    'is_begin' => false
                ];
                $product_exports = [];
                if (in_array($contract->type , [Contract::HOP_DONG_NGUYEN_TAC, Contract::PL_HDNT]) && get_class($contract) == Contract::class) {
                    foreach ($contract->product_export_dones as $product_export) {
                        if ($request->request_type == 'ignore_promotion' && in_array($product_export->type, [2,8])) {
                            continue;
                        }
                        $key_product_export = $key_contract.'-'.$product_export->id;
                        $account_group_invoice = $accountGroupInvoiceable[$key_product_export] ?? null;
                        $account_group_billable = $accountGroupBillable[$key_product_export] ?? null;

                        $dept_exportable = 0;
                        if ($account_group_invoice) {
                            $dept_exportable += (floatval($account_group_invoice['dept_1311']) - floatval($account_group_invoice['has_1311']));
                        }
                        if ($account_group_billable) {
                            $dept_exportable += (floatval($account_group_billable['dept_1311']) - floatval($account_group_billable['has_1311']));
                        }
                        $item_product_export = [
                            'exportable_id' => $product_export->product_export_request->id,
                            'exportable_code' => $product_export->product_export_request->code,
                            'exportable_link' => $product_export->product_export_request->link,
                            'exportable_type' => get_class($product_export->product_export_request),
                            'bill_exportable_code' => $product_export->code,
                            'bill_exportable_link' => $product_export->link,
                            'sum_amount_after_extra_after_vat' => $product_export->product_export_request->sum_amount_after_extra_after_vat,
                            'remain_debt' => $dept_exportable
                        ];
                        array_push($product_exports, $item_product_export);

                    }

                    foreach ($contract->borrow_sell_dones as $borrow_sell) {
                        $key_borrow_sell = $key_contract.'-'.$borrow_sell->id;
                        $account_group_invoice = $accountGroupInvoiceableByBorrowSell[$key_borrow_sell] ?? null;
                        $account_group_billable = $accountGroupBillableByBorrowSell[$key_borrow_sell] ?? null;

                        $dept_exportable = 0;
                        if ($account_group_invoice) {
                            $dept_exportable += (floatval($account_group_invoice['dept_1311']) - floatval($account_group_invoice['has_1311']));
                        }
                        if ($account_group_billable) {
                            $dept_exportable += (floatval($account_group_billable['dept_1311']) - floatval($account_group_billable['has_1311']));
                        }
                        $item_product_export = [
                            'exportable_id' => $borrow_sell->parent->id,
                            'exportable_code' => $borrow_sell->parent->code,
                            'exportable_link' => $borrow_sell->parent->link,
                            'exportable_type' => get_class($borrow_sell->parent),
                            'bill_exportable_code' => $borrow_sell->code,
                            'bill_exportable_link' => $borrow_sell->link,
                            'sum_amount_after_extra_after_vat' => $borrow_sell->parent->sum_amount_after_extra_after_vat,
                            'remain_debt' => $dept_exportable
                        ];
                        array_push($product_exports, $item_product_export);

                    }
                }
                $item['product_exports'] = $product_exports;
                array_push($data, $item);
            }
        }
    }

}
