<?php

namespace App\Http\Controllers\Accounting;

use App\Http\Traits\ResponseTrait;
use App\Jobs\SaveAdClosingEntry;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\ClosingEntry;
use App\Model\Accounting\Work;
use Exception;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Customers\WrServiceContract;
use App\Model\Sale\Firm\Contract\FirmContract;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator;
use \stdClass;
use Yajra\DataTables\DataTables;
use \Carbon\Carbon;

class ClosingEntryController extends Controller
{
    use ResponseTrait;

    public function index() {
        return view('accounting.closing_entries.index');
    }

    public function searchData(Request $request)
	{
		$closing_entries = ClosingEntry::searchByFilter($request);

        return Datatables::of($closing_entries)
            ->editColumn('created_at', function ($closing_entry) {
                return Carbon::parse($closing_entry->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($closing_entry) {
                if($closing_entry->employee_create){
                    return $closing_entry->employee_create->fullname;
                }
            })
            ->editColumn('updated_by', function ($closing_entry) {
                if($closing_entry->employee_update){
                    return $closing_entry->employee_update->fullname;
                }
            })
            ->editColumn('created_at', function ($closing_entry) {
                return Carbon::parse($closing_entry->created_at)->format('d/m/Y');
            })
            ->editColumn('updated_at', function ($closing_entry) {
                return Carbon::parse($closing_entry->updated_at)->format('d/m/Y');
            })
            ->editColumn('to_date', function ($closing_entry) {
                return Carbon::parse($closing_entry->to_date)->format('d/m/Y');
            })
            ->editColumn('date_accounting', function ($closing_entry) {
                return Carbon::parse($closing_entry->date_accounting)->format('d/m/Y');
            })
            ->editColumn('department_name', function ($closing_entry) {
                return $closing_entry->department->name ?? null;
            })
            ->editColumn('code', function ($closing_entry) {
                return '<a href="'.route('closing_entries.show', ['id' => $closing_entry->id]) .'">'.$closing_entry->code.'</a>';
            })
            ->editColumn('sum_money_debt', function ($closing_entry) {
                return number_format($closing_entry->sum_money_debt);
            })
            ->rawColumns(['code', 'action'])
            ->addIndexColumn()
            ->make(true);
	}


    public function show(Request $request, $id)
    {
        $data = ClosingEntry::getDataForEdit($id);
        return view('accounting.closing_entries.show', compact('data'));
    }

    public function create()
    {
        if (!auth()->user()->can('Tạo kết chuyển chi phí phải trả')) return view('not_found');
        $company_id = auth()->user()->info->company_id;
        return view('accounting.closing_entries.create', compact('company_id'));
    }

    public function store(Request $request) {
        $validate = Validator::make(
            $request->all(),
            [
                'year' => 'required',
                'to_date' => 'required',
                'date_accounting' => 'required',
                'department_id' => 'required',
                'has_invoice' => 'required',
                'details' => 'array|required',
                'details.*.work_id' => 'required|distinct',
                'details.*.debt_money' => 'required',
            ]
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo kết chuyển thất bại!', $validate->errors());
        }

        DB::beginTransaction();
        try {
            list($status, $message) = $this->validateDate($request);
            if (!$status) {
                return $this->responseErrors($message);
            }
            $data = $request->all();
            /** @var ClosingEntry $closing_entry */
            $closing_entry = ClosingEntry::create(array_merge([
                'code' => ClosingEntry::generateCode($request->year)
            ], $data));
            $closing_entry->saveDetails($request->details);
            SaveAdClosingEntry::dispatch($closing_entry);
            DB::commit();

            return $this->responseSuccess('', 'Tạo kết chuyển thành công!');
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }



    /**
     * @param $request
     * @return array
     */
    public function validateDate($request)
    {
        $status = true;
        $message = '';
        $now = Carbon::now()->format('Y-m-d');
        $date_to = $request->to_date;
        if ($date_to > $now) {
            $status = false;
            $message = 'Ngày đến không được chọn ngày tương lai';
        }

        if ($status) {
            foreach ($request->details as $detail) {
                if ($detail['debt_money'] == 0) {
                    $status = false;
                    $message = 'Số tiền kết chuyển phải khác 0';
                    break;
                }
            }
        }
        $year_to = Carbon::parse($date_to)->format('Y');
        if ($year_to != $request->year) {
            $status = false;
            $message = 'Ngày đến không trùng với năm được chọn';
        }


        return [$status, $message];
    }

    public function getSumMoneyByAccount(Request $request)
    {

        $query = AccountDetail::query()->from('account_details as ac')
        ->select([
            DB::raw('SUM(CASE WHEN ac.type = 2 THEN ac.money_value_exchange ELSE (0 - ac.money_value_exchange) END) as amount'),
        ])
        ->where('ac.account_id', 117)
        ->whereNotNull('ac.employee_id')
        ->whereNotNull('ac.contractable_id')
        ->where('ac.contractable_type', FirmContract::class)
        ->joinSub(function ($q) use ($request) {
            $q->from('firm_contracts as firm')
                ->select(['firm.id as id']);
                if ($request->has_invoice == 1) {
                    $q->where('firm.has_invoice', 1);
                }
                if ($request->has_invoice == 0) {
                    $q->where(function ($q) {
                        $q->where('firm.has_invoice', 0)->orWhereNull('firm.has_invoice');
                    });
                }
        }, 'firm_sub', function ($join) {
            $join->on('firm_sub.id', '=', 'ac.contractable_id')->where('ac.contractable_type', FirmContract::class);
        });

        $query1 = AccountDetail::query()->from('account_details as ac')
        ->select([
            DB::raw('SUM(CASE WHEN ac.type = 2 THEN ac.money_value_exchange ELSE (0 - ac.money_value_exchange) END) as amount'),
        ])
        ->where('ac.account_id', 117)
        ->whereNotNull('ac.employee_id')
        ->whereNotNull('ac.contractable_id')
        ->where('ac.contractable_type', WrServiceContract::class)
        ->joinSub(function ($q) use ($request) {
            $q->from('wr_service_contracts as wr')
            ->select(['wr.id as id']);
                if ($request->has_invoice == 1) {
                    $q->where('wr.has_invoice', 1);
                }
                if ($request->has_invoice == 0) {
                    $q->where(function ($q) {
                        $q->where('wr.has_invoice', 0)->orWhereNull('wr.has_invoice');
                    });
                }
        }, 'wr_sub', function ($join) {
            $join->on('wr_sub.id', '=', 'ac.contractable_id')->where('ac.contractable_type', WrServiceContract::class);
        });

        if ($request->work_id) {
            $query->where('ac.work_id', $request->work_id);
            $query1->where('ac.work_id', $request->work_id);
        }

        if ($request->year) {
            $query->whereYear('ac.invoiceable_date_accounting', $request->year);
            $query1->whereYear('ac.invoiceable_date_accounting', $request->year);
        }

        if ($request->to_date) {
            $query->whereDate('ac.invoiceable_date_accounting', '<=', $request->to_date);
            $query1->whereDate('ac.invoiceable_date_accounting', '<=', $request->to_date);
        }

        if ($request->department_id) {
            $query->where('ac.employee_department_id', $request->department_id);
            $query1->where('ac.employee_department_id', $request->department_id);
        }

        $data = $query->first();
        $data1 = $query1->first();
        // dd($data->toArray());
        $result = ($data->amount ?? 0) + ($data1->amount ?? 0);

        return $this->responseSuccess($result);
    }

}
