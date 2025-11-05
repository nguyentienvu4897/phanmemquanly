<?php

namespace App\Http\Controllers\IncomeExpenditure;

use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\IncomeExpenditure\BillIncomeReports\BillIncomeReportStoreRequest;
use App\Http\Traits\ResponseTrait;
use App\Jobs\SendNotifyWithCompany;
use App\Model\Accounting\AccountDetail;
use App\Model\IncomeExpenditure\BillIncomeReport;
use App\Model\IncomeExpenditure\BillIncomeReportDetail;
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

class BillIncomeReportController extends Controller
{
    use ResponseTrait;

    protected $view = 'income_expenditure.bill_income_reports';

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
        $bill_income_report = BillIncomeReport::searchByFilter($request);

        return Datatables::of($bill_income_report)
            ->editColumn('type', function ($object) {
                return $object->type ? BillIncomeReport::TYPE[$object->type] : null;
            })
            ->editColumn('department_name', function ($object) {
                return $object->employee_create->info->department->name ?? '';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('code', function ($object) {
                return '<a href="' . route('bill_income_report.show', $object->id) . '" title="Xem">' . $object->code . '</a>';
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, BillIncomeReport::STATUSES);
            })
            ->editColumn('total_amount', function ($object) {
                return number_format($object->sum_money, 2);
            })
            ->editColumn('total_amount_exchange', function ($object) {
                return number_format($object->sum_money_exchange);
            })
            ->editColumn('exchange_rate', function ($object) {
                return number_format($object->exchange_rate);
            })
            ->editColumn('customer', function ($object) {
                $customer = $object->details[0]->customer ?? null;
                return $customer ? $customer->code .' - '.$customer->fullname : null;
            })

            ->addColumn('action', function ($object) {
                $html = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) {
                    $html.= ' <a href="' . route('bill_income_report.edit',
                            $object->id) . '" class="dropdown-item" title="Sửa">  Sửa </a>';
                }
                if ($object->canDelete()) {
                    $html.= ' <a href="' . route('bill_income_report.delete',
                            $object->id) . '" class="dropdown-item delete" title="Xóa">  Xóa </a>';
                }

                return $html;
            })
            ->rawColumns(['action', 'code', 'status'])
            ->addIndexColumn()
            ->make(true);
    }

    public function show(Request $request, $id)
    {
        $data = BillIncomeReport::getDataForEdit($id);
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
     * @return JsonResponse
     */
    public function store(BillIncomeReportStoreRequest $request)
    {
        $message = 'Thêm phiếu báo có thành công!';
        DB::beginTransaction();
        try {
            $data = $request->all();
            /** @var BillIncomeReport $bill_income_report */
            $bill_income_report = BillIncomeReport::create(array_merge([
                'code' => BillIncomeReport::generateCode()
            ], $data));
            $bill_income_report->syncDetails($request->details);

            if ($bill_income_report->status == BillIncomeReport::STATUS_CREATED) {
                $bill_income_report->approved_id = auth()->user()->id;
                $bill_income_report->saveAccountsDetail();

                $content = "Một phiếu báo có đã được tạo từ ".auth()->user()->fullname;
                $url = route("bill_income_report.show", $bill_income_report->id, false);
                SendNotifyWithCompany::dispatch($url, $content, auth()->user()->info->company_id, auth()->user()->id);
            }

            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors('Thêm phiếu báo có thất bại!');
        }
    }

    /**
     * @param Request $request
     * @param $id
     * @return Application|Factory|View
     */
    public function edit(Request $request, $id)
    {
        $data = BillIncomeReport::getDataForEdit($id);

        return view($this->view. '.edit', compact('data'));
    }

    /**
     * @param BillIncomeReportStoreRequest $request
     * @param $id
     * @return JsonResponse
     */
    public function update(BillIncomeReportStoreRequest $request, $id)
    {
        $message = 'Cập nhật phiếu báo có thành công!';
        DB::beginTransaction();
        try {
            $data = $request->all();
            /** @var BillIncomeReport $bill_income_report */
            $bill_income_report = BillIncomeReport::query()->where('id', $id)->first();

            $bill_income_report->syncDetails($request->details);

            $bill_income_report->update($data);
            if ($bill_income_report->status == BillIncomeReport::STATUS_CREATED) {
                $bill_income_report->approved_id = auth()->user()->id;
                $bill_income_report->saveAccountsDetail();

                $content = "Một phiếu báo có đã được tạo từ ".auth()->user()->fullname;
                $url = route("bill_income_report.show", $bill_income_report->id, false);
                SendNotifyWithCompany::dispatch($url, $content, auth()->user()->info->company_id, auth()->user()->id);
            }

            $bill_income_report->save();

            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors('Cập nhật phiếu báo có thất bại!');
        }
    }

    /**
     * @param $id
     * @return RedirectResponse
     */
    public function delete($id)
    {
        $bill_income_report = BillIncomeReport::query()->find($id);
        $bill_income_report->details()->delete();
        $bill_income_report->delete();

        return redirect()->back()->with([
            'message' => 'Xóa phiếu báo có thành công!',
            "alert-type" => "success"
        ]);
    }

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function forAccounting(Request $request)
    {
        return view($this->view.'.forAccounting');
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
     * @return JsonResponse
     */
    public function getDataBillIncomeReportDetail(Request $request)
    {
        $ids = json_decode($request->ids, true);
        /** @var BillIncomeReportDetail $bill_income_report_detail */
        $bill_income_report_details = BillIncomeReportDetail::query()->whereIn('id', $ids)->get();
        $data = [
            'bill_income_report_id' => $bill_income_report_details[0]->parent->id,
            'bill_income_report_code' => $bill_income_report_details[0]->parent->code,
        ];
        $details = [];
        foreach($bill_income_report_details as $bill_income_report_detail) {
            if ($bill_income_report_detail->objectable) {
                $data_debt_begin = AccountDetail::getDeclareDebtBegin($bill_income_report_detail->objectable) ?? null;
                if ($data_debt_begin) {
                    $has_begin = floatval($data_debt_begin->has_1311) - floatval($data_debt_begin->dept_1311);
                }
            }
            $money_can_adjust = $bill_income_report_detail->money_exchange - $bill_income_report_detail->money_adjusted_exchange;
            if ($bill_income_report_detail->is_begin == 1 && $money_can_adjust > ($has_begin ?? 0) ) {
                $money_can_adjust = $has_begin ?? 0;
            }
            $item = [
                'bill_income_report_detail_id' => $bill_income_report_detail->id,
                'customer_old_id' => $bill_income_report_detail->customer_id,
                'customer_old_name' => $bill_income_report_detail->customer ? $bill_income_report_detail->customer->code.'-'.$bill_income_report_detail->customer->fullname : null,
                'supplier_old_id' => $bill_income_report_detail->supplier_id,
                'supplier_old_name' => $bill_income_report_detail->supplier ? $bill_income_report_detail->supplier->code.'-'.$bill_income_report_detail->supplier->fullname : null,
                'contract_old_id' => $bill_income_report_detail->objectable_id,
                'contract_old_code' => $bill_income_report_detail->objectable->code ?? null,
                'contract_old_type' => $bill_income_report_detail->objectable->type ?? null,
                'contract_old_created_by' => $bill_income_report_detail->objectable->employee_create->info->fullname ?? null,
                'money_old' => $money_can_adjust,
                'contractable_id' => $bill_income_report_detail->objectable_id,
                'contractable_type' => $bill_income_report_detail->objectable_type,
                'exportable_id' => $bill_income_report_detail->export_requestable_id,
                'exportable_code' => $bill_income_report_detail->export_requestable_code,
                'exportable_type' => $bill_income_report_detail->export_requestable_type,
                'is_begin' => (bool)$bill_income_report_detail->is_begin,
                'has_begin' => $has_begin ?? 0
            ];
            $details[] = $item;
        }
        $data['details'] = $details;
        return $this->responseSuccess($data);
    }

    public function summarizeMoney(Request $request)
    {
        return view($this->view.'.summarize-money');
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws Exception
     */
    public function searchSummarizeMoneyData(Request $request)
    {
        $bill_income_report = BillIncomeReportDetail::searchByFilter($request);

        return Datatables::of($bill_income_report)
            ->editColumn('created_by', function ($object) {
                return $object->parent->employee_create->fullname;
            })
            ->editColumn('code', function ($object) {
                return '<a href="' . route('bill_income_report.show', $object->parent->id) . '" title="Xem">' . $object->parent->code . '</a>';
            })
            ->editColumn('date_accounting', function ($object) {
                return $object->parent->date_accounting;
            })
            ->editColumn('status', function ($object) use ($request) {
                if ($object->money_exchange > $object->money_adjusted_exchange) {
                    return '<span class="bg-warning status-span">Chưa điều chỉnh hết công nợ</span>';
                }
                return '<span class="bg-success status-span">Đã điều chỉnh hết công nợ</span>';
            })
            ->editColumn('money_exchange', function ($object) {
                return number_format($object->money_exchange);
            })
            ->editColumn('money_exchange_remain', function ($object) {
                return number_format($object->money_exchange - $object->money_adjusted_exchange);
            })
            ->editColumn('customer', function ($object) {
                $customer = $object->customer ?? null;
                return $customer ? $customer->code .' - '.$customer->fullname : null;
            })
            ->editColumn('bank', function ($object) {
                return $object->parent->bank->code ?? '';
            })
            ->editColumn('account_number', function ($object) {
                return $object->parent->account_number;
            })
            ->addColumn('action', function ($object) {
                if ($object->money_exchange > $object->money_adjusted_exchange) {
                    return '<div class="border-checkbox-section">
                            <div class="border-checkbox-group border-checkbox-group-primary mr-2">
                                <input class="border-checkbox bill_income_report_detail" data-id="'.$object->id.'" data-parent-id="'.$object->parent->id.'" type="checkbox" id="bill_income_report_detail_'.$object->id.'">
                                <label class="border-checkbox-label" for="bill_income_report_detail_'.$object->id.'"></label>
                            </div>
                        </div>';
                }
                return '';
            })
            ->rawColumns(['action', 'code', 'status'])
            ->addIndexColumn()
            ->make(true);
    }
}
