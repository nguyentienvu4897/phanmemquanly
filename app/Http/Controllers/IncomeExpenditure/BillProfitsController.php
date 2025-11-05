<?php

namespace App\Http\Controllers\IncomeExpenditure;

use App\Contract;
use App\ExcelExports\BillProfitsExcel;
use App\Http\Controllers\Controller;
use App\Http\Requests\IncomeExpenditure\BillProfit\BillProfitStoreRequest;
use App\Http\Requests\IncomeExpenditure\BillProfit\CalculateInterestRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\OpeningContract;
use App\Model\Common\Config;
use App\Model\Common\ReportTemplate;
use App\Model\IncomeExpenditure\BillProfit;
use App\Model\Sale\Customer;
use App\Model\Sale\LiquidationContract;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\Supplier;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use phpDocumentor\Reflection\Types\Collection;
use Yajra\DataTables\DataTables;
use App\Helpers\NotificationHelper;

class BillProfitsController extends Controller
{
    use ResponseTrait;

    protected $view = 'income_expenditure.bill_profits';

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
        $bill_profit = BillProfit::searchByFilter($request);

        return Datatables::of($bill_profit)
            ->editColumn('department_name', function ($object) {
                return $object->employee_business->info->department->name ?? '';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('code', function ($object) {
                return '<a href="' . route('bill_profits.show', $object->id) . '" title="Xem">' . $object->code . '</a>';
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, BillProfit::STATUSES);
            })
            ->editColumn('customer', function ($object) {
                return $object->customer ? $object->customer->code .' - '.$object->customer->fullname : null;
            })

            ->editColumn('sum_money_interest', function ($object) {
                return number_format($object->sum_money_interest);
            })
            ->addColumn('action', function ($object) {
                $html = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if ($object->canEdit()) {
                    $html .= ' <a href="' . route('bill_profits.edit',
                            $object->id) . '" class="dropdown-item" title="Sửa">  Sửa</a>';
                }

                if ($object->canDelete()) {
                    $html .= ' <a href="' . route('bill_profits.delete',
                            $object->id) . '" class="dropdown-item delete" title="Xóa">  Xóa</a>';
                }

                $html = $html . '<a href="' . route('bill_profits.print', $object->id) . '" title="In" class="dropdown-item" target="_blank">  In</a> ';
                $html = $html . '<a href="' . route('bill_profits.export', $object->id) . '" title="Xuất" class="dropdown-item" target="_blank">  Xuất excel</a> ';

                return $html;
            })
            ->rawColumns(['action', 'code', 'status'])
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function show($id)
    {
        $data = BillProfit::getDataForEdit($id);
        return view($this->view . '.show', compact('data'));
    }

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function create(Request $request)
    {
        if (!auth()->user()->can('Kế toán')) return view('not_found');

        return view($this->view . '.create');
    }

    /**
     * @param BillProfitStoreRequest $request
     * @return JsonResponse
     */
    public function store(BillProfitStoreRequest $request)
    {
        $message = 'Thêm phiếu tính lãi thành công!';
        DB::beginTransaction();
        try {

            list($status, $mess) = $this->validateRequest($request);
            if (!$status) {
                return $this->responseErrors($mess);
            }
            $data = $request->all();
            /** @var BillProfit $bill_profit */

            $bill_profit = BillProfit::create(array_merge([
                'code' => BillProfit::generateCode()
            ], $data));
            $bill_profit->syncDetails($request->details);

            if ($bill_profit->status == BillProfit::STATUS_CREATED) {
                $bill_profit->saveAccountDetails();
            }

            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            Log::error($e);
            DB::rollBack();
            return $this->responseErrors('Thêm phiếu tính lãi thất bại!');
        }
    }

    /**
     * @param Request $request
     * @param $id
     * @return Application|Factory|View
     */
    public function edit(Request $request, $id)
    {
        $data = BillProfit::getDataForEdit($id);

        return view($this->view . '.edit', compact('data'));
    }

    /**
     * @param BillProfitStoreRequest $request
     * @param $id
     * @return JsonResponse
     */
    public function update(BillProfitStoreRequest $request, $id)
    {
        $message = 'Cập nhật phiếu tính lãi thành công!';
        DB::beginTransaction();
        try {
            list($status, $mess) = $this->validateRequest($request);
            if (!$status) {
                return $this->responseErrors($mess);
            }
            $data = $request->all();
            /** @var BillProfit $bill_profit */
            $bill_profit = BillProfit::query()->where('id', $id)->first();

            $bill_profit->syncDetails($request->details);

            $bill_profit->update($data);

            if ($bill_profit->status == BillProfit::STATUS_CREATED) {
                $bill_profit->saveAccountDetails();
            }

            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            Log::error($e);
            DB::rollBack();
            return $this->responseErrors('Cập nhật phiếu tính lãi thất bại!');
        }
    }

    public function validateRequest($request)
    {
        $status = true;
        $message = '';
        // validate tính lãi đến
        $to_date = Carbon::createFromFormat('d/m/Y', $request->to_date)->format('Y-m-d');
        $now = Carbon::now()->format('Y-m-d');
        if ($to_date >= $now) {
            $status = false;
            $message = 'Ngày tính lãi đến không được vượt quá ngày '.Carbon::now()->subDays(1)->format('d/m/Y');
        }
        return [$status, $message];
    }

    /**
     * @param $id
     * @return RedirectResponse
     */
    public function delete($id)
    {
        BillProfit::query()->where('id', $id)->delete();

        return redirect()->back()->with([
            'message' => 'Xóa phiếu tính lãi thành công!',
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
     * @param CalculateInterestRequest $request
     * @return JsonResponse
     */
    public function calculateInterest(CalculateInterestRequest $request)
    {
        list($status, $message) = $this->validateRequest($request);
        if (!$status) {
            return $this->responseErrors($message);
        }
        // tính lãi trên ngày
        $day_interest = $request->interest_rate / 100 / 365;
        $customer = Customer::query()->where('id', $request->customer_id)->first();
        // phiếu tính lãi cũ
        /** @var BillProfit $bill_profit_before */
        $bill_profit_before = BillProfit::query()->where('customer_id', $request->customer_id)
            ->where('employee_id', $request->employee_id)->where('status', BillProfit::STATUS_CREATED)->latest()->first();
        $from_date = Config::getConfig()->debt_calculation_date ?? null;
        $to_date = Carbon::createFromFormat('d/m/Y', $request->to_date)->format('Y-m-d');
        $money_interest_begin = 0;
        $money_calculate_interest_begin = 0 - ($customer->limit_interest_bearing_debt ?? 0);
        if ($bill_profit_before) {
            $money_calculate_interest_begin = $bill_profit_before->sum_money_debt - $bill_profit_before->sum_money_has - $customer->limit_interest_bearing_debt;
            $money_interest_begin = $money_calculate_interest_begin * $day_interest;
            $from_date = Carbon::createFromFormat('d/m/Y', $bill_profit_before->to_date)->format('Y-m-d');
        }
        $account_details = AccountDetail::getDebtCalculateInterest($from_date, $to_date, $request->employee_id, $request->customer_id);
        $account_detail_by_created_at = $account_details->map(function ($item) {
            $item->created_at_string = Carbon::parse($item->created_at)->format('d/m/Y');
            return $item;
        })->groupBy('created_at_string');
        // lấy ra một mảng số ngày từ ngày bắt đầu tính lãi tới ngày kết thúc
        $periods = CarbonPeriod::create($from_date, $to_date);
        $newDetails = [];
        $money_calculate_interest = $money_calculate_interest_begin;
        foreach ($periods as $period) {
            $periodFormat = Carbon::parse($period)->format('d/m/Y');

            if (isset($account_detail_by_created_at[$periodFormat])) {
                $count = count($account_detail_by_created_at[$periodFormat]);
                $index  = 0;
                foreach ($account_detail_by_created_at[$periodFormat] as $account_detail) {
                    $index++;
                    if ($account_detail->type == AccountDetail::TYPE_DEPT) {
                        $money_calculate_interest += $account_detail->money_value_exchange;
                    } else {
                        $money_calculate_interest -= $account_detail->money_value_exchange;
                    }
                    $item = [
                        'date' => $periodFormat,
                        'link' => $account_detail->invoiceable->link ?? null,
                        'objectable_code' => $account_detail->invoiceable->code ?? null,
                        'objectable_id' => $account_detail->invoiceable_id,
                        'objectable_type' => $account_detail->invoiceable_type,
                        'money_debt' => $account_detail->type == 1 ? $account_detail->money_value_exchange : 0,
                        'money_has' => $account_detail->type == 2 ? $account_detail->money_value_exchange : 0,
                        'money_calculate_interest' => $money_calculate_interest,
                        'money_interest' => null
                    ];
                    if ($count == $index) {
                        $item['money_interest'] = ($money_calculate_interest > 0 ? $money_calculate_interest : 0) * $day_interest;
                    }
                    array_push($newDetails, $item);
                }


            } else {
                $item = [
                    'date' => $periodFormat,
                    'money_calculate_interest' => $money_calculate_interest,
                    'money_interest' => ($money_calculate_interest > 0 ? $money_calculate_interest : 0) * $day_interest
                ];
                array_push($newDetails, $item);
            }
        }
        // số tiền tính lãi đầu kỳ
        $data['money_calculate_interest_begin'] = $money_calculate_interest_begin;
        // số tiền lãi đầu kỳ
        $data['money_interest_begin'] = $money_interest_begin;

        $data['details'] = $newDetails;

        return $this->responseSuccess($data);
    }

    /** in */
    public function print($id)
    {
        $data = BillProfit::getDataForEdit($id);

        $template = ReportTemplate::where('id', ReportTemplate::PHIEU_TINH_LAI)->firstOrFail();
        $result['CHI_TIET'] =  BillProfit::getPrintData($data);
        $result['MA_PHIEU'] =  $data->code;
        $result['KHACH_HANG'] =  $data->customer_code. ' - ' . $data->customer_name;
        $result['NVKD'] =  $data->employee_code. ' - ' . $data->employee_name;

        $accountDept = Account::query()->find($data->account_dept);
        $accountHas = Account::query()->find($data->account_has);

        $result['TAI_KHOAN_NO'] =  $accountDept ? ($accountDept->identify_number. ' - ' .$accountDept->name) : '';
        $result['TAI_KHOAN_CO'] = $accountHas ? ($accountHas->identify_number. ' - ' .$accountHas->name) : '';
        $result['TINH_DEN_NGAY'] =  $data->to_date;
        $result['NGAY_HACH_TOAN'] =  $data->date_accounting;
        $result['LAI_SUAT'] =  $data->interest_rate .'%';
        $result['PHONG_BAN'] =  $data->department_name;
        $result['NGUOI_TAO'] =  $data->created_by_name;

        $result['NGAY'] = date('d');
        $result['THANG'] = date('m');
        $result['NAM'] = date('Y');

        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print', compact('template'));
    }

    /** xuất excel */
    public function export($id)
    {
        $data = BillProfit::getDataForEdit($id);

        return (new BillProfitsExcel())
            ->forData(['data' => $data, 'table' => BillProfit::getPrintData($data)])
            ->download('cong_no_khach_hang.xlsx');
    }
}
