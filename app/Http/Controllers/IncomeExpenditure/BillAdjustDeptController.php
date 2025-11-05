<?php

namespace App\Http\Controllers\IncomeExpenditure;

use App\Employee;
use App\ExcelExports\BillAdjustDeptExcel;
use App\Helpers\CmcS3Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\IncomeExpenditure\BillAdjustDept\BillAdjustDeptStoreRequest;
use App\Http\Requests\IncomeExpenditure\BillAdjustDept\BillAdjustDeptUpdateRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\CostDebt;
use App\Model\Common\EmployeeInfo;
use App\Model\Common\ReportTemplate;
use App\Model\IncomeExpenditure\BillAdjustDept;
use App\Model\IncomeExpenditure\BillAdjustDeptRequest;
use App\Model\Sale\Customer;
use App\Model\Sale\MonthlyCommissionAccountingRequest;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\BorrowSellRequest;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductExportRequest;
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
use Yajra\DataTables\DataTables;
use App\Helpers\NotificationHelper;
use App\Model\IncomeExpenditure\AdditionAccountingRequest;

class BillAdjustDeptController extends Controller
{
    use ResponseTrait;

    protected $view = 'income_expenditure.bill_adjust_depts';

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function index(Request $request)
    {
        $_type = $request->get('_type', 'index');
        return view($this->view.'.index', compact(['_type']));
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws Exception
     */
    public function searchData(Request $request)
    {
        $bill_adjust_dept_request = BillAdjustDept::searchByFilter($request);

        return Datatables::of($bill_adjust_dept_request)
            ->editColumn('code', function ($record) {
                return '<a href="' . route('bill_adjust_dept.show', $record->id) . '" title="Xem">' . $record->code . '</a>';
            })
            ->editColumn('bill_adjust_dept_request_code', function ($record) {
                if ($record->addition_accounting_request_id) {
                    return '<a href="' . route('additionAccountingRequest.show', $record->addition_accounting_request_id) . '" title="Xem" target="_blank">' . $record->addition_accounting_request_code . '</a>';
                }
                return $record->bill_adjust_dept_request ? '<a href="' . route('bill_adjust_dept_request.show', $record->bill_adjust_dept_request->id) . '" title="Xem" target="_blank">' . $record->bill_adjust_dept_request->code . '</a>' : $record->monthly_commission_accounting_request->code ?? '';
            })
//            ->editColumn('created_at', function ($record) {
//                return Carbon::parse($record->created_at)->format('d/m/Y');
//            })
            ->editColumn('created_by', function ($record) {
                return $record->employee_create->info->fullname;
            })
            ->editColumn('department_name', function ($record) {
                return $record->bill_adjust_dept_request ? $record->bill_adjust_dept_request->department->name : null;
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, BillAdjustDept::STATUSES);
            })
            ->editColumn('total_amount', function ($object) {
                return number_format($object->total_amount);
            })
            ->addColumn('action', function ($object) {
                $html = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                $html.= ' <a href="' . route('bill_adjust_dept.print',
                        $object->id) . '" class="dropdown-item" title="In">  In</a>';
                $html .= '<a href="'.route('bill_adjust_dept.export', $object->id).'" title="Xuất Excel" class="dropdown-item export-billcome"
                data-id="' . $object->id . '"> Xuất Excel</a> ';

                if ($object->canEdit()) {
                    $html.= ' <a href="' . route('bill_adjust_dept.edit',
                            $object->id) . '" class="dropdown-item" title="Sửa">  Sửa</a>';
                }

                if ($object->canDelete()) {
                    $html.= ' <a href="' . route('bill_adjust_dept.delete',
                            $object->id) . '" class="dropdown-item delete" title="Xóa">  Xóa</a>';
                }

                return $html;
            })
            ->rawColumns(['action', 'status','code', 'bill_adjust_dept_request_code'])
            ->addIndexColumn()
            ->make(true);
    }

    public function show($id)
    {
        $data = BillAdjustDept::getDataForEdit($id);
        return view($this->view.'.show', compact('data'));
    }

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function create(Request $request)
    {
        return view($this->view.'.create');
    }

    /**
     * @param BillAdjustDeptStoreRequest $request
     * @return JsonResponse
     */
    public function store(BillAdjustDeptStoreRequest $request)
    {
        $dataCheckAdjustDept = [];
        if ($request->check_adjust_odd_balance == 'true') {
            $dataCheckAdjustDept = $this->checkAdjustDept($request);
        }
        if (count($dataCheckAdjustDept) > 0) {
            $result = [
                'check_adjust_odd_balance' => count($dataCheckAdjustDept) > 0,
                'data' =>  $dataCheckAdjustDept
            ];
            return $this->responseSuccess($result);
        }
        $message = 'Thêm phiếu kế toán thành công!';
        DB::beginTransaction();
        try {
            $data = $request->all();
            unset($data['attachments']);
            /** @var BillAdjustDept $bill_adjust_dept */
            $bill_adjust_dept = BillAdjustDept::create(array_merge([
                'code' => BillAdjustDept::generateCode()
            ], $data));
            // $s3Client = new CmcS3Helper();
            // if ($request->attachments) {
            //     $attachments = [$bill_adjust_dept->attachments];
            //     foreach($request->file('attachments') as  $file) {
            //         $result = $s3Client->putFile($file, 'bill_adjust_depts');
            //         if ($result) array_push($attachments, $result);
            //     }
            //     $bill_adjust_dept->attachments = join(', ', $attachments);
            //     $bill_adjust_dept->save();
            // }

            $results = [];
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'bill_adjust_dept');
            }
            $parent = $bill_adjust_dept->addition_accounting_request;
            if ($parent) {
                $results[] = $parent->attachments;
            }
            $bill_adjust_dept->attachments = join(', ', $results);
            $bill_adjust_dept->save();

            list($status, $mess) = $bill_adjust_dept->validateDetails($request->details);
            if (!$status) {
                return $this->responseErrors($mess);
            }
            $bill_adjust_dept->syncDetails($request->details);
            if ($bill_adjust_dept->status == BillAdjustDept::STATUS_CREATING) {
                BillAdjustDeptRequest::query()->where('id', $request->bill_adjust_dept_request_id)->update([
                    'status' => BillAdjustDeptRequest::STATUS_CREATED
                ]);
                $message = "Tạo phiếu kế toán thành công!";
                if ($bill_adjust_dept->monthly_commission_accounting_request_id) {
                    MonthlyCommissionAccountingRequest::query()
                        ->where('id', $bill_adjust_dept->monthly_commission_accounting_request_id)
                        ->update([
                            'status' => MonthlyCommissionAccountingRequest::DANG_DUYET
                        ]);
                }
                if ($bill_adjust_dept->addition_accounting_request_id) {
                    AdditionAccountingRequest::query()->where('id', $bill_adjust_dept->addition_accounting_request_id)
                    ->update([
                        'status' => AdditionAccountingRequest::DANG_DUYET
                    ]);
                }
            }
            if ($bill_adjust_dept->status == BillAdjustDept::STATUS_APPROVED) {
                $bill_adjust_dept->processApproved($request);
                $message = "Duyệt phiếu kế toán thành công!";
            }
            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            Log::error($e);
            DB::rollBack();
            return $this->responseErrors('Thêm phiếu kế toán thất bại!');
        }
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function edit($id)
    {
        $object = BillAdjustDept::query()->where('id', $id)->first();
        if (!$object->canEdit()) {
            return view('not_found');
        }

        $data = BillAdjustDept::getDataForEdit($id);
        return view($this->view. '.edit', compact('data'));
    }

    /**
     * @param BillAdjustDeptStoreRequest $request
     * @param $id
     * @return JsonResponse
     */
    public function update(BillAdjustDeptStoreRequest $request, $id)
    {
        $message = 'Cập nhật phiếu kế toán thành công!';
        DB::beginTransaction();
        try {
            $data = $request->all();
            unset($data['attachments']);

            /** @var BillAdjustDept $bill_adjust_dept */
            $bill_adjust_dept = BillAdjustDept::query()->where('id', $id)->first();

            list($status, $mess) = $bill_adjust_dept->validateDetails($request->details);
            if (!$status) {
                return $this->responseErrors($mess);
            }
            $bill_adjust_dept->syncDetails($request->details);

            $bill_adjust_dept->update($data);

            $s3Client = new CmcS3Helper();
            if ($request->attachments) {
                $attachments = [$bill_adjust_dept->attachments];
                foreach($request->file('attachments') as  $file) {
                    $result = $s3Client->putFile($file, 'bill_adjust_depts');
                    if ($result) array_push($attachments, $result);
                }
                $bill_adjust_dept->attachments = join(', ', $attachments);
                $bill_adjust_dept->save();
            }

            if ($bill_adjust_dept->status == BillAdjustDept::STATUS_CREATING) {
                BillAdjustDeptRequest::query()->where('id', $request->bill_adjust_dept_request_id)->update([
                    'status' => BillAdjustDeptRequest::STATUS_CREATED
                ]);
                $message = "Tạo phiếu kế toán thành công!";
            }

            if ($bill_adjust_dept->status == BillAdjustDept::STATUS_APPROVED) {
                $bill_adjust_dept->processApproved($request);
                $message = "Duyệt phiếu kế toán thành công!";
            }

            if ($bill_adjust_dept->status == BillAdjustDept::STATUS_CANCEL) {
                BillAdjustDeptRequest::query()->where('id', $request->bill_adjust_dept_request_id)->update(['status' => BillAdjustDeptRequest::STATUS_CANCEL]);
                $message = "Hủy phiếu kế toán thành công!";
            }

            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            Log::error($e);
            DB::rollBack();
            return $this->responseErrors('Cập nhật phiếu kế toán thất bại!');
        }
    }

    /**
     * @param $id
     * @return RedirectResponse
     * @throws Exception
     */
    public function delete($id)
    {
        $bill_adjust_dept = BillAdjustDept::query()->where('id', $id)->firstOrFail();
        if (!$bill_adjust_dept->canDelete()) {
            return redirect()->back()->with([
                'message' => 'Không có quyền thực hiện thao tác này!',
                "alert-type" => "error"
            ]);
        }

        if ($bill_adjust_dept->bill_adjust_dept_request_id) {
            BillAdjustDeptRequest::query()->where('id', $bill_adjust_dept->bill_adjust_dept_request_id)->update([
                'status' => BillAdjustDeptRequest::STATUS_AWAITING_APPROVE
            ]);
        }
        $bill_adjust_dept->delete();

        if ($bill_adjust_dept->monthly_commission_accounting_request_id) {
            $bill_adjust_dept->monthly_commission_accounting_request()->update(['status' => 2]);
        }

        return redirect()->back()->with([
            'message' => 'Xóa phiếu kế toán thành công!',
            "alert-type" => "success"
        ]);
    }

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function forApproved(Request $request)
    {
        return view($this->view.'.forApproved');
    }

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function approved(Request $request)
    {
        return view($this->view.'.approved');
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function print($id)
    {
        /** @var BillAdjustDept $billAdjustDept */
        $billAdjustDept = BillAdjustDept::findOrFail($id);

        $template = ReportTemplate::where('id', ReportTemplate::PHIEU_DIEU_CHINH_CONG_NO)->firstOrFail();
        $template = fillReport($template->template, $billAdjustDept->print_data);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    /**
     * @param $id
     * @param Request $request
     * @return \Illuminate\Http\Response|\Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function export($id, Request $request)
    {
        /** @var BillAdjustDept $billAdjustDept */
        $billAdjustDept = BillAdjustDept::findOrFail($id);

        return (new BillAdjustDeptExcel())
            ->forData($billAdjustDept->excel_data, $billAdjustDept)
            ->download('chi_tiet_phieu_ke_toan.xlsx');
    }

    public function validateRequest($request)
    {
        $bill = BillAdjustDept::query()->where('bill_adjust_dept_request_id', $request->bill_adjust_dept_request_id)->first();
        if ($bill) {
            return [false, 'Phiếu yêu cầu điều chỉnh công nợ đã được tạo lưu nháp phiếu kế toán'];
        }
        return [true, ''];
    }

    public function checkAdjustDept($request)
    {
        $company = auth()->user()->info->company;
        $config_adjust_odd_balance = $company->adjust_odd_balance;
        $response = [];
        $group_details = [];
        foreach ($request->details as $detail) {
            if (isset($detail['contractable_id']))  {
                if (isset($detail['exportable_id']) && isset($detail['exportable_type'])) {
                    if ($detail['exportable_type'] == ProductExportRequest::class) {
                        $product_export = ProductExport::query()->where('product_export_request_id', $detail['exportable_id'])->first();
                        $bill_id = $product_export->id ?? null;
                        $bill_type = ProductExport::class;
                    } else {
                        $borrow_sell = BorrowSell::query()->where('borrow_sell_request_id', $detail['exportable_id'])->first();
                        $bill_id = $borrow_sell->id ?? null;
                        $bill_type = BorrowSell::class;
                    }
                }
                $key = $detail['account_id'] .'-'. $detail['contractable_id'] .'-'. $detail['contractable_type'] .'-'.($bill_id ?? '-').'-'.($bill_type ?? '-');
                if (isset($group_details[$key])) {
                    $group_details[$key]['money_value_has'] += $detail['money_value_has'];
                    $group_details[$key]['money_value_has_exchange'] += $detail['money_value_has_exchange'];
                    $group_details[$key]['money_value_dept'] += $detail['money_value_dept'];
                    $group_details[$key]['money_value_dept_exchange'] += $detail['money_value_dept_exchange'];
                } else {
                    $group_details[$key] = $detail;
                    $group_details[$key]['billable_id'] = $bill_id ?? null;
                    $group_details[$key]['billable_type'] = $bill_type ?? null;
                }
            }
        }
        foreach(array_values($group_details) as $group_detail) {
            if (isset($group_detail['account_id']) && $group_detail['account_id'] == 22 && isset($group_detail['money_value_has_exchange']) && $group_detail['money_value_has_exchange'] != 0
                && isset($group_detail['contractable_id']) && isset($group_detail['contractable_type'])) {
                $account_1311 = AccountDetail::getDeptAccount(1311, $group_detail['customer_id'], $group_detail['contractable_id'], $group_detail['contractable_type'], $group_detail['billable_id'] ?? null, $group_detail['billable_type'] ?? null);
                if ($account_1311) {
                    $dept_1311 = round($account_1311->dept_1311 - $account_1311->has_1311 - $group_detail['money_value_has_exchange']);
                    $cost_debt = CostDebt::query()->where('code', 'DCSDCNKH')->first();
                    if ($dept_1311 > 0) { // dư nợ
                        if ($config_adjust_odd_balance >= $dept_1311) {
                            $item = [
                                'contract_code' => $group_detail['contract_code'],
                                'money_odd_balance' => $dept_1311,
                                'need_adjust_dept' => false,
                                'type' => AccountDetail::TYPE_DEPT,
                                'data' => [
                                    self::createDataAdjustDept($group_detail, $dept_1311, 811, AccountDetail::TYPE_DEPT, $cost_debt->id ?? ''),
                                    self::createDataAdjustDept($group_detail, $dept_1311, 1311, AccountDetail::TYPE_HAS)
                                ]
                            ];
                            array_push($response, $item);
                        }
                    }
                    if ($dept_1311 < 0) { // dư có
                        if ($config_adjust_odd_balance >= abs($dept_1311)) {
                            $item = [
                                'contract_code' => $group_detail['contract_code'],
                                'money_odd_balance' => abs($dept_1311),
                                'need_adjust_dept' => false,
                                'type' => AccountDetail::TYPE_HAS,
                                'data' => [
                                    self::createDataAdjustDept($group_detail, abs($dept_1311), 1311, AccountDetail::TYPE_DEPT),
                                    self::createDataAdjustDept($group_detail, abs($dept_1311), 711, AccountDetail::TYPE_HAS,$cost_debt->id ?? '')
                                ]
                            ];
                            array_push($response, $item);
                        }
                    }
                }
            }
        }
        return $response;
    }

    public static function createDataAdjustDept($detail, $money, $number, $type, $cost_debt_id = null)
    {
        $account = Account::query()->where('identify_number', $number)->first();
        return [
            'account_id' => $account->id, // number 811
            'customer_id' => $detail['customer_id'],
            'customer_name' => $detail['customer_name'],
            'customer_code' => $detail['customer_code'],
            'objectable_id' => $detail['customer_id'],
            'objectable_code' => $detail['customer_code'],
            'objectable_name' => $detail['customer_name'],
            'objectable_type' => Customer::class,
            'contractable_id' => $detail['contractable_id'],
            'contractable_type' => $detail['contractable_type'],
            'contract_code' => $detail['contract_code'],
            'contract_created_by' => $detail['contract_created_by'],
            'money_value_dept' => $type == 1 ? $money : 0,
            'money_value_dept_exchange' => $type == 1 ? $money : 0,
            'money_value_has' => $type == 2 ? $money : 0,
            'money_value_has_exchange' => $type == 2 ? $money : 0,
            'cost_debt_id' => $cost_debt_id ?? '',
            'note' => 'Điều chỉnh số dư lẻ',
            'exportable_id' => $detail['exportable_id'] ?? null,
            'exportable_code' => $detail['exportable_code'] ?? null,
            'exportable_type' => $detail['exportable_type'] ?? null
        ];
    }
}
