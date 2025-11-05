<?php

namespace App\Http\Controllers\Accounting;

use App\Employee;
use App\ExcelExports\AccountDetailExcel;
use App\ExcelExports\AccountDetailReportServiceExport;
use App\ExcelExports\BalanceDebtExcel;
use App\ExcelExports\ListDetailDebtEmployeeExcel;
use App\Http\Traits\ResponseTrait;
use App\Http\Controllers\Controller;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Common\ReportTemplate;
use App\Model\IncomeExpenditure\BillIncome;
use App\Model\Sale\Customer;
use App\Services\Accounting\AccountDetailService;
use App\Services\Accounting\PrintBalanceDebtService;
use App\Services\Accounting\PrintListDetailDebtEmployee;
use App\Services\Reports\AccountDetailReportService;
use App\Services\Reports\DetailDebtEmployeeService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Yajra\DataTables\DataTables;
use Auth;
use Illuminate\Support\Facades\DB;

class AccountDetailController extends Controller
{
    use ResponseTrait;

    public function index(Request $request)
    {
        if ($request->type == 'customer') {
            $permissions = [
                'is_all_company' => auth()->user()->can('Xem sổ chi tiết công nợ phải thu khách hàng theo tổng công ty'),
                'is_company' => auth()->user()->can('Xem sổ chi tiết công nợ phải thu khách hàng theo công ty'),
                'is_department' => false,
                'is_part' => false
            ];
            if (!($permissions['is_all_company'] || $permissions['is_company'])) {
                return view('not_found');
            }
            return view('accounting.account_details.customerIndex', compact('permissions'));
        }

        $permissions = [
            'is_all_company' => auth()->user()->can('Xem sổ chi tiết công nợ phải trả nhà cung cấp theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem sổ chi tiết công nợ phải trả nhà cung cấp theo công ty'),
            'is_department' => false,
            'is_part' => false
        ];

        return view('accounting.account_details.index', compact('permissions'));
    }

    public function searchData(Request $request)
    {

        if ($request->request_type == 'customer') {
            $permissions = [
                'is_all_company' => auth()->user()->can('Xem sổ chi tiết công nợ phải thu khách hàng theo tổng công ty'),
                'is_company' => auth()->user()->can('Xem sổ chi tiết công nợ phải thu khách hàng theo công ty'),
                'is_department' => false,
                'is_part' => false
            ];
        } else {
            $permissions = [
                'is_all_company' => auth()->user()->can('Xem sổ chi tiết công nợ phải trả nhà cung cấp theo tổng công ty'),
                'is_company' => auth()->user()->can('Xem sổ chi tiết công nợ phải trả nhà cung cấp theo công ty'),
                'is_department' => false,
                'is_part' => false
            ];
        }

        $data = AccountDetail::searchByFilter($request, $permissions);
        $data->map(function ($item) use ($request) {
            if ($item->contractable)
                $item->contractable->append('link');
            $item->append('invoiceable_link');
            return $item;
        });
        if ($request->currency_id != 'Currency') {
            $dept_begin_exchange = AccountDetail::getDeptBegin($request, $request->account_id, false, false, $permissions);
        } else {
            list($dept_begin, $dept_begin_exchange)  = AccountDetail::getDeptBegin($request, $request->account_id, false, false, $permissions);
        }

        return $this->responseSuccess([
            'data' => $data,
            'dept_begin' => $dept_begin ?? 0,
            'dept_begin_exchange' => $dept_begin_exchange ?? 0
        ]);
    }

    public function balanceDebt()
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem bảng cân đối phát sinh công nợ tổng công ty'),
            'is_company' => auth()->user()->can('Xem bảng cân đối phát sinh công nợ công ty'),
            'is_department' => false,
            'is_part' => false
        ];
        if (!($permissions['is_all_company'] || $permissions['is_company'])) {
            return view('not_found');
        }
        return view('accounting.account_details.balance-debt', compact('permissions'));
    }

    public function searchDataBalance(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem bảng cân đối phát sinh công nợ tổng công ty'),
            'is_company' => auth()->user()->can('Xem bảng cân đối phát sinh công nợ công ty'),
            'is_department' => false,
            'is_part' => false
        ];
        $data = AccountDetail::searchByFilter($request, $permissions);
        $data = AccountDetail::mapDataBalanceDebt($data);
        $data = AccountDetail::filterMoneyBalance($data, $request);
        $result = [];
        foreach ($data as $key => $item) {
            if ($item['remain_debt_begin_exchange'] != 0 || $item['debt_in_exchange'] != 0 || $item['has_in_exchange'] != 0 || $item['remain_debt_exchange'] != 0) {
                array_push($result, $item);
            }
        }
        return $this->responseSuccess($result);
    }

    public function listDetailDebtEmployee()
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem sổ chi tiết công nợ nhân viên của tổng công ty'),
            'is_company' => auth()->user()->can('Xem sổ chi tiết công nợ nhân viên của công ty'),
            'is_department' => false,
            'is_part' => false
        ];
        if (!($permissions['is_all_company'] || $permissions['is_company'])) {
            return view('not_found');
        }
        return view('accounting.account_details.list_detail_debt_employee', compact('permissions'));
    }

    public function searchDataDebtEmployee(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem sổ chi tiết công nợ nhân viên của tổng công ty'),
            'is_company' => auth()->user()->can('Xem sổ chi tiết công nợ nhân viên của công ty'),
            'is_department' => false,
            'is_part' => false
        ];
        $service = new DetailDebtEmployeeService($permissions);
        $data = $service->getData($request);
        $total_dept = $service->getTotal($request);
        $dept_begin = $service->getDeptBegin($request);

        $total_dept_amount = $data->where('type', 1)->sum('money_value_exchange');
        $total_has_amount = $data->where('type', 2)->sum('money_value_exchange');
        $debt_finish = $dept_begin + $total_dept_amount - $total_has_amount;
        $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);

        return $this->responseSuccess([
            'data' => $paginate,
            'total_dept' => $total_dept,
            'total_dept_amount' => $total_dept_amount,
            'total_has_amount' => $total_has_amount,
            'debt_finish' => $debt_finish,
            'dept_begin' => $dept_begin,
        ]);
    }

    public function balanceDebtEmployee ()
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem bảng cân đối phát sinh công nợ nhân viên của tổng công ty'),
            'is_company' => auth()->user()->can('Xem bảng cân đối phát sinh công nợ nhân viên của công ty'),
            'is_department' => false,
            'is_part' => false
        ];
        if (!($permissions['is_all_company'] || $permissions['is_company'])) {
            return view('not_found');
        }
        return view('accounting.account_details.balance-debt-employee', compact('permissions'));
    }

    public function searchDataBalanceEmployee (Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem bảng cân đối phát sinh công nợ nhân viên của tổng công ty'),
            'is_company' => auth()->user()->can('Xem bảng cân đối phát sinh công nợ nhân viên của công ty'),
            'is_department' => false,
            'is_part' => false
        ];

        $data = AccountDetail::searchByFilterData($request, $permissions, 'balance-employee');
        $data = AccountDetail::mapDataBalanceDebt($data);
        $data = AccountDetail::filterMoneyBalance($data, $request);

        return $this->responseSuccess($data);
    }

    public function accountDetailBook()
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem sổ chi tiết tài khoản của tổng công ty'),
            'is_company' => auth()->user()->can('Xem sổ chi tiết tài khoản của công ty'),
            'is_department' => false,
            'is_part' => false
        ];
        if (!($permissions['is_all_company'] || $permissions['is_company'])) {
            return view('not_found');
        }
        return view('accounting.account_details.account_detail_book', compact(['permissions']));
    }

    public function searchDataAccountDetailBook(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem sổ chi tiết tài khoản của tổng công ty'),
            'is_company' => auth()->user()->can('Xem sổ chi tiết tài khoản của công ty'),
            'is_department' => false,
            'is_part' => false
        ];

        $service = new AccountDetailReportService($permissions);
        $data = $service->getData($request);
        $total_dept = $service->getTotal($request);
        $dept_begin = $service->getDeptBegin($request);

        // tính tổng
        $total_dept_amount = $data->where('type', 1)->sum('money_value_exchange');
        $total_has_amount = $data->where('type', 2)->sum('money_value_exchange');
        $debt_finish = $dept_begin + $total_dept_amount - $total_has_amount;

        // tính nợ của các page trước đó
        $round_number = $request->per_page * ($request->current_page  - 1);
        $debt_prev_page = $data->take($round_number)->where('type', 1)->sum('money_value_exchange');
        $has_prev_page = $data->take($round_number)->where('type', 2)->sum('money_value_exchange');
        $finish_prev_page = $dept_begin + $debt_prev_page - $has_prev_page;

        $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);


        return $this->responseSuccess([
            'data' => $paginate,
            'total_dept' => $total_dept,
            'total_dept_amount' => $total_dept_amount,
            'total_has_amount' => $total_has_amount,
            'debt_finish' => $debt_finish,
            'dept_begin' => $dept_begin,
            'finish_prev_page' => $finish_prev_page
        ]);
    }

    public function accountDetailBookPrint(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem sổ chi tiết tài khoản của tổng công ty'),
            'is_company' => auth()->user()->can('Xem sổ chi tiết tài khoản của công ty'),
            'is_department' => false,
            'is_part' => false
        ];


        $service = new AccountDetailReportService($permissions);
        $data = $service->getData($request);
        $total_dept = $service->getTotal($request);
        $dept_begin = $service->getDeptBegin($request);

        // tính tổng
        $total_dept_amount = $data->where('type', 1)->sum('money_value_exchange');
        $total_has_amount = $data->where('type', 2)->sum('money_value_exchange');
        $debt_finish = $dept_begin + $total_dept_amount - $total_has_amount;

        // tính nợ của các page trước đó
        $round_number = $request->per_page * ($request->current_page  - 1);
        $debt_prev_page = $data->take($round_number)->where('type', 1)->sum('money_value_exchange');
        $has_prev_page = $data->take($round_number)->where('type', 2)->sum('money_value_exchange');
        $finish_prev_page = $dept_begin + $debt_prev_page - $has_prev_page;

        $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);

        $json = [
            'data' => $data,
            'total_dept' => $total_dept,
            'total_dept_amount' => $total_dept_amount,
            'total_has_amount' => $total_has_amount,
            'debt_finish' => $debt_finish,
            'dept_begin' => $dept_begin,
            'finish_prev_page' => $finish_prev_page
        ];

        $result['CHI_TIET'] = (new AccountDetailReportService($permissions))->printAccountDetail($json, $request);
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::SO_CHI_TIET_TAI_KHOAN)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function accountDetailBookExport(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem sổ chi tiết tài khoản của tổng công ty'),
            'is_company' => auth()->user()->can('Xem sổ chi tiết tài khoản của công ty'),
            'is_department' => false,
            'is_part' => false
        ];
        $service = new AccountDetailReportService($permissions);
        $data = $service->getData($request);
        $total_dept = $service->getTotal($request);
        $dept_begin = $service->getDeptBegin($request);

        // tính tổng
        $total_dept_amount = $data->where('type', 1)->sum('money_value_exchange');
        $total_has_amount = $data->where('type', 2)->sum('money_value_exchange');
        $debt_finish = $dept_begin + $total_dept_amount - $total_has_amount;

        // tính nợ của các page trước đó
        $round_number = $request->per_page * ($request->current_page  - 1);
        $debt_prev_page = $data->take($round_number)->where('type', 1)->sum('money_value_exchange');
        $has_prev_page = $data->take($round_number)->where('type', 2)->sum('money_value_exchange');
        $finish_prev_page = $dept_begin + $debt_prev_page - $has_prev_page;

        $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);

        $json = [
            'data' => $data,
            'total_dept' => $total_dept,
            'total_dept_amount' => $total_dept_amount,
            'total_has_amount' => $total_has_amount,
            'debt_finish' => $debt_finish,
            'dept_begin' => $dept_begin,
            'finish_prev_page' => $finish_prev_page
        ];

        $result['CHI_TIET'] = (new AccountDetailReportService($permissions))->exportAccountDetail($json, $request);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Sổ chi tiết tài khoản';
        $count = count($json['data']);
        if ($request->type_report == 1) {
            $result['COLSPAN'] = 15;
            $result['WIDTH'] = 1650;
        } else {
            $result['COLSPAN'] = 17;
            $result['WIDTH'] = 1850;
        }

        return (new AccountDetailReportServiceExport())
            ->forData($result, $request->type_report, $count)
            ->download('so_chi_tiet_tai_khoan.xlsx');
    }


    public function print(Request $request)
    {
        $createdBy = Employee::query()->findOrFail(auth()->id());
        $accountDetails = $this->getDataExport($request);
        $data = [];
        $data['HEADER'] = isset($createdBy) ? $createdBy->info->company->header : '';
        $data['TAI_KHOAN'] = $accountDetails['account']->identify_number;
        $data['KHACH_HANG'] = Customer::query()->find($request->customer_id)->fullname;
        $data['NGAY_BAT_DAU'] = $request->date_from;
        $data['NGAY_KET_THUC'] = $request->date_to;
        $data['CHI_TIET'] = AccountDetail::getTableData($accountDetails);
        $template = ReportTemplate::query()->findOrFail(ReportTemplate::CHI_TIET_CONG_NO_KHACH_HANG);
        $template = fillReport($template->template, $data);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function export(Request $request)
    {
        $data = $this->getDataExport($request);

        return (new AccountDetailExcel())
            ->forData($data)
            ->download('cong_no_khach_hang.xlsx');
    }

    private function getDataExport($request)
    {
        $collections = AccountDetail::searchByFilter($request);
        $account = Account::query()->where('id', $request->account_id)->first();

        $dept_begin = AccountDetail::getDeptBegin($request, $account->id);

        $total_dept_amount = $collections->filter(function ($item) {
            return $item->type == AccountDetail::TYPE_DEPT;
        })->sum('money_value_exchange');

        $total_has_amount = $collections->filter(function ($item) {
            return $item->type == AccountDetail::TYPE_HAS;
        })->sum('money_value_exchange');

        $total_deft = $collections->filter(function ($item) {
            return $item->type == AccountDetail::TYPE_DEPT;
        })->groupBy('currency_id')->map(function ($items, $key) {
            return [
                'currency_id' => $key,
                'currency_name' => $items->first()->currency->name,
                'total_money' => $items->sum('money_value'),
                'total_money_exchange' => $items->sum('money_value_exchange'),
            ];
        })->values();

        $total_has = $collections->filter(function ($item) {
            return $item->type == AccountDetail::TYPE_HAS;
        })->groupBy('currency_id')->map(function ($items, $key) {
            return [
                'currency_id' => $key,
                'currency_name' => $items->first()->currency->name,
                'total_money' => $items->sum('money_value'),
                'total_money_exchange' => $items->sum('money_value_exchange'),
            ];
        })->values();

        $account = Account::query()->where('id', $request->account_id)->first();

        return [
            'collections' => $collections,
            'currency_id' => $request->currency_id,
            'account' => $account,
            'total_deft' => $total_deft,
            'total_has' => $total_has,
            'dept_begin' => $dept_begin,
            'total_dept_amount' => $total_dept_amount,
            'total_has_amount' => $total_has_amount,
        ];
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws \Exception
     */
    public function getInvoiceableDetail(Request $request)
    {
        $data = AccountDetail::getInvoiceableDetail($request);
        return Datatables::of($data)
            ->editColumn('code', function ($object) {
                return $object->invoiceable_link;
            })
            ->editColumn('money_value_exchange', function ($object) {
                return formatCurrency($object->money_value_exchange);
            })
            ->editColumn('money_debt', function ($object) {
                return $object->money_debt != 0 ? formatCurrency($object->money_debt) : '-';
            })
            ->editColumn('money_has', function ($object) {
                return $object->money_has != 0 ? formatCurrency($object->money_has) : '-';
            })
            ->editColumn('created_at', function ($object) {
                if (isValidDate($object->invoiceable->created_at)) {
                    return $object->invoiceable->created_at;
                } else {
                    return $object->invoiceable->created_at->format('d/m/Y H:i');
                }
            })
            ->editColumn('created_by', function ($object) {
                return $object->invoiceable->employee_create->info->fullname;
            })
            ->addIndexColumn()
            ->rawColumns(['code'])
            ->make(true);
    }

    /** in bảng cân đối phát sinh công nợ */
    public function printBalanceDebt(Request $request)
    {
        $result = (new PrintBalanceDebtService($request))->getDataForPrint();

        $account = Account::query()->find($request->account_id);
        $data['CHI_TIET'] = AccountDetail::getBalanceDebtTableData($result, $request);
        $data['TAI_KHOAN'] = $account ? ($account->identify_number. ' - ' . $account->name) : '';
        $data['NGAY_BAT_DAU'] = $request->date_from;
        $data['NGAY_KET_THUC'] = $request->date_to;
        $template = ReportTemplate::query()->findOrFail(ReportTemplate::BANG_CAN_DOI_PHAT_SINH_CONG_NO);
        $template = fillReport($template->template, $data);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    /** xuất excel bảng cân đối phát sinh công nợ */
    public function exportBalanceDebt(Request $request) {
        $records = (new PrintBalanceDebtService($request))->getDataForPrint();
        $account = Account::query()->find($request->account_id);

        $result = [
            'data' => $records,
            'account' => $account ? ($account->identify_number. ' - ' . $account->name) : '',
            'from_date' => $request->date_from,
            'to_date' => $request->date_to,
        ];

        return (new BalanceDebtExcel())
            ->forData($result, $request)
            ->download('bang_can_doi_phat_sinh_cong_no.xlsx');
    }

    // xuất excel sổ chi tiết công nợ nhân viên
    public function exportDebtEmployee (Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem sổ chi tiết công nợ nhân viên của tổng công ty'),
            'is_company' => auth()->user()->can('Xem sổ chi tiết công nợ nhân viên của công ty'),
            'is_department' => false,
            'is_part' => false
        ];

        $data = AccountDetail::searchByFilterData($request, $permissions, 'debt-employee');

        $data->map(function ($item) use ($request) {
            if ($item->contractable)
                $item->contractable->append('link');
            $item->append('invoiceable_link');
            return $item;
        });

        $dept_begin = AccountDetail::getDeptBegin($request, $request->account_id, true);
        $debt_finish = $dept_begin;
        $total_dept = [];
        $total_dept_amount = 0;
        $total_has_amount = 0;
        foreach ($data as $key => $item) {
            if ($item->type == 1) {
                $debt_finish += $item->money_value_exchange;
                $total_dept_amount += floatval($item->money_value_exchange);
            }
            if ($item->type == 2) {
                $debt_finish -= $item->money_value_exchange;
                $total_has_amount += floatval($item->money_value_exchange);
            }
            if (isset($total_dept[$item->currency_id])) {
                if ($item->type == 1) {
                    $total_dept[$item->currency_id]['total_dept_money'] += floatval($item->money_value);
                    $total_dept[$item->currency_id]['total_dept_money_exchange'] += floatval($item->money_value_exchange);
                } else {
                    $total_dept[$item->currency_id]['total_has_money'] += floatval($item->money_value);
                    $total_dept[$item->currency_id]['total_has_money_exchange'] += floatval($item->money_value_exchange);
                }
            } else {
                $total_dept[$item->currency_id] = [
                    'currency_id' => $item->currency_id,
                    'currency_name' => $item->currency->name,
                    'total_dept_money' => $item->type == 1 ? floatval($item->money_value) : 0,
                    'total_dept_money_exchange' => $item->type == 1 ? floatval($item->money_value_exchange) : 0,
                    'total_has_money' => $item->type == 2 ?  floatval($item->money_value) : 0,
                    'total_has_money_exchange' => $item->type == 2 ? floatval($item->money_value_exchange) : 0
                ];
            }
        }

        $result = (new PrintListDetailDebtEmployee())->getTableForExcel($data, $request, $dept_begin, $debt_finish, $total_dept_amount, $total_has_amount, $total_dept);

        return (new ListDetailDebtEmployeeExcel())
            ->forData($result, $request, $data->count())
            ->download('so_chi_tiet_cong_no_nhan_vien.xlsx');
    }

    public function printDebtEmployee(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem sổ chi tiết công nợ nhân viên của tổng công ty'),
            'is_company' => auth()->user()->can('Xem sổ chi tiết công nợ nhân viên của công ty'),
            'is_department' => false,
            'is_part' => false
        ];

        $data = AccountDetail::searchByFilterData($request, $permissions, 'debt-employee');

        $data->map(function ($item) use ($request) {
            if ($item->contractable)
                $item->contractable->append('link');
            $item->append('invoiceable_link');
            return $item;
        });

        $dept_begin = AccountDetail::getDeptBegin($request, $request->account_id, true);
        $debt_finish = $dept_begin;
        $total_dept = [];
        $total_dept_amount = 0;
        $total_has_amount = 0;
        foreach ($data as $key => $item) {
            if ($item->type == 1) {
                $debt_finish += $item->money_value_exchange;
                $total_dept_amount += floatval($item->money_value_exchange);
            }
            if ($item->type == 2) {
                $debt_finish -= $item->money_value_exchange;
                $total_has_amount += floatval($item->money_value_exchange);
            }
            if (isset($total_dept[$item->currency_id])) {
                if ($item->type == 1) {
                    $total_dept[$item->currency_id]['total_dept_money'] += floatval($item->money_value);
                    $total_dept[$item->currency_id]['total_dept_money_exchange'] += floatval($item->money_value_exchange);
                } else {
                    $total_dept[$item->currency_id]['total_has_money'] += floatval($item->money_value);
                    $total_dept[$item->currency_id]['total_has_money_exchange'] += floatval($item->money_value_exchange);
                }
            } else {
                $total_dept[$item->currency_id] = [
                    'currency_id' => $item->currency_id,
                    'currency_name' => $item->currency->name,
                    'total_dept_money' => $item->type == 1 ? floatval($item->money_value) : 0,
                    'total_dept_money_exchange' => $item->type == 1 ? floatval($item->money_value_exchange) : 0,
                    'total_has_money' => $item->type == 2 ?  floatval($item->money_value) : 0,
                    'total_has_money_exchange' => $item->type == 2 ? floatval($item->money_value_exchange) : 0
                ];
            }
        }

        $result = (new PrintListDetailDebtEmployee())->print($data, $request, $dept_begin, $debt_finish, $total_dept_amount, $total_has_amount, $total_dept);

        $template = ReportTemplate::where('id', ReportTemplate::SO_CHI_TIET_CONG_NO_NHAN_VIEN)->firstOrFail();

        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

}
