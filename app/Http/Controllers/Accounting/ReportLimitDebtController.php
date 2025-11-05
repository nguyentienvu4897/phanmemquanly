<?php

namespace App\Http\Controllers\Accounting;

use App\Employee;
use App\ExcelExports\AccountDetailExcel;
use App\ExcelExports\BalanceDebtExcel;
use App\Http\Traits\ResponseTrait;
use App\Http\Controllers\Controller;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\DeclareLimitDebt;
use App\Model\Common\ReportTemplate;
use App\Model\IncomeExpenditure\BillIncome;
use App\Model\Sale\Customer;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class ReportLimitDebtController extends Controller
{
    use ResponseTrait;

    public function index(Request $request)
    {
        if ($request->type == 'employee') {
            return view('accounting.report_limit_debts.employee-index');
        }
        return view('accounting.report_limit_debts.index');
    }

    public function searchDataCustomer(Request $request)
    {
        $company_id = auth()->user()->info->company_id;
        $customer_debts = AccountDetail::getDebtCustomer($request->startDate, $request->endDate);

        $customers = DeclareLimitDebt::query()->with(['customer'])
            ->where('company_id', $company_id)
            ->where(function ($sql) {
                $sql->where('limit_debt_interest', '>', 0)
                    ->orWhere('limit_debt_export', '>', 0);
            });

        if ($request->customer_id) {
            $customers->where('id', $request->customer_id);
        }

        if ($request->customer_type) {
            $customers->whereHas('customer', function ($sql) use ($request) {
                $sql->where('customer_type', $request->customer_type);
            });
        }

        if ($request->order) {
            $customers->orderBy('created_at', 'DESC');
        }

        $customers = $customers->get();

        if ($request->target == 1) { // trong hạn mức tính lãi
            $customers = $customers->filter(function ($item) use ($customer_debts) {
                $customer_debt = $customer_debts[$item->customer_id] ?? null;
                return ($customer_debt['total_debt'] ?? 0) < $item->limit_debt_interest;
            });
        }

        if ($request->target == 2) { // trong hạn mức được nợ
            $customers = $customers->filter(function ($item) use ($customer_debts) {
                $customer_debt = $customer_debts[$item->customer_id] ?? null;
                return ($customer_debt['total_debt'] ?? 0) < $item->limit_export_debt;
            });
        }

        if ($request->target == 3) { // vượt hạn mức tính lãi
            $customers = $customers->filter(function ($item) use ($customer_debts) {
                $customer_debt = $customer_debts[$item->customer_id] ?? null;
                return ($customer_debt['total_debt'] ?? 0) > $item->limit_debt_interest;
            });
        }

        if ($request->target == 4) { // vượt hạn mức được nợ
            $customers = $customers->filter(function ($item) use ($customer_debts) {
                $customer_debt = $customer_debts[$item->customer_id] ?? null;
                return ($customer_debt['total_debt'] ?? 0) > $item->limit_export_debt;
            });
        }
        return Datatables::of($customers)
            ->editColumn('address', function ($object) {
                return $object->customer->address;
            })
            ->editColumn('fullname', function ($object) {
                return $object->customer->fullname;
            })
            ->editColumn('mobile', function ($object) {
                return $object->customer->mobile;
            })
            ->editColumn('code', function ($object) {
                return '<span>'.$object->customer->code.'<i class="fa fa-info-circle ml-1 text-info show_detail_employee" style="font-size: 15px; cursor: pointer;"></i></span>';
            })
            ->editColumn('code_raw', function ($object) {
                return $object->customer->code;
            })
            ->editColumn('contacts', function ($object) {
                $html = '';
                foreach ($object->customer->contacts as $contact) {
                    $html .= '<p class="mb-1"> - '. $contact->fullname .'</p>';
                }
                return $html;
            })
            ->editColumn('limit_debt_interest', function ($object) {
                return number_format($object->limit_debt_interest, 0);
            })
            ->editColumn('limit_debt_export', function ($object) {
                return number_format($object->limit_debt_export, 0);
            })
            ->editColumn('money_debt_current', function ($object) use ($customer_debts) {
                $customer_debt = $customer_debts[$object->customer_id] ?? null;
                return number_format(($customer_debt['total_debt'] ?? 0), 0);
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->rawColumns(['contacts', 'code'])
            ->addIndexColumn()
            ->make(true);

    }


    public function getDebtCustomerByEmployee (Request $request)
    {
        $data = AccountDetail::getDebtCustomerByEmployee($request);
        return Datatables::of(collect(array_values($data)))
            ->editColumn('money_debt', function ($object) {
                return number_format($object['money_debt']);
            })
            ->addIndexColumn()
            ->make(true);
    }

    public function searchDataEmployee(Request $request)
    {
        $customers = Employee::query()->with(['info' => function ($sql) {
            $sql->with(['part', 'department']);
        }])
            ->whereNotNull('limit_export_debt')
            ->where('limit_export_debt', '>', 0);

        if ($request->company) {
            $customers->whereHas('info', function ($sql) use ($request) {
                $sql->where('company_id', $request->company);
            });
        }

        if ($request->part) {
            $customers->whereHas('info', function ($sql) use ($request) {
                $sql->where('part_id', $request->part);
            });
        }

        if ($request->department) {
            $customers->whereHas('info', function ($sql) use ($request) {
                $sql->where('department_id', $request->department);
            });
        }

        if ($request->order) {
            $customers->orderBy('created_at', 'DESC');
        }

        $customers = $customers->get();

        if ($request->target == 1) { // trong hạn mức
            $customers = $customers->filter(function ($item) use ($request) {
                return $item->getMoneyDebtCurrent($request) < $item->limit_export_debt;
            });
        }

        if ($request->target == 2) { // trong hạn mức
            $customers = $customers->filter(function ($item) use ($request) {
                return $item->getMoneyDebtCurrent($request) > $item->limit_export_debt;
            });
        }

        return Datatables::of($customers)
            ->editColumn('code', function ($object) {
                return '<span>'.$object->info->code.'<i class="fa fa-info-circle ml-1 text-info show_detail" style="font-size: 15px; cursor: pointer;"></i></span>';
            })
            ->editColumn('code_raw', function ($object) {
                return $object->info->code;
            })
            ->editColumn('fullname', function ($object) {
                return $object->info->fullname;
            })
            ->editColumn('part', function ($object) {
                return $object->info->part->name ?? '';
            })
            ->editColumn('department', function ($object) {
                return $object->info->department->name ?? '';
            })
            ->editColumn('limit_export_debt', function ($object) {
                return number_format($object->limit_export_debt, 0);
            })
            ->editColumn('money_debt_current', function ($object) use ($request) {
                return number_format($object->getMoneyDebtCurrent($request), 0);
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->rawColumns(['code'])
            ->addIndexColumn()
            ->make(true);
    }

    public function getDebtEmployeeByCustomer (Request $request)
    {
        $data = AccountDetail::getDebtEmployeeByCustomer($request);
        return Datatables::of($data)
            ->editColumn('money_debt', function ($object) {
                return number_format($object['money_debt']);
            })
            ->addIndexColumn()
            ->make(true);
    }


}
