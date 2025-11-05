<?php

namespace App\Http\Controllers\Sale;

use App\Contract;
use App\ExcelExports\CompareCustomerDebtsExcel;
use App\ExcelExports\ContractDetailExcel;
use App\ExcelExports\SaleReportDataExcel;
use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Jobs\CustomerDebtDetailsMailJob;
use App\Model\Accounting\AccountDetail;
use App\Model\Common\ReportTemplate;
use App\Model\Order\BuyContractProductDetail2;
use App\Model\Order\OrderRequestProductDetail2;
use App\Model\Warehouse\OrderImportRequestProductDetail;
use App\Model\Warehouse\Stock;
use App\Services\SaleReport\CustomerDebtDetailByEmployeeService;
use App\Services\SaleReport\SaleReportService;
use Auth;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class SaleReportsController extends Controller
{
    use ResponseTrait;

    /**
     * @return Application|Factory|View
     */
    public function contractDetails()
    {
        return view('sale.sale_reports.contract-details', compact([]));
    }

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function customerDebtDetails(Request $request)
    {
        $show_selection = SaleReportService::getSelectionCanShow(
            'Xem báo cáo chi tiết công nợ khách hàng theo tổng công ty',
            'Xem báo cáo chi tiết công nợ khách hàng theo công ty',
            'Xem báo cáo chi tiết công nợ khách hàng theo phòng ban',
            'Xem báo cáo chi tiết công nợ khách hàng theo bộ phận'
        );
        $type = $request->type ?: '';
        return view(
            $type == 'rule_contract' ? 'sale.sale_reports.customer-debt-details-rule-contract' : 'sale.sale_reports.customer-debt-details',
            compact([
                'show_selection',
                'type'
            ])
        );
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function customerDebtDetailsData(Request $request)
    {
        $type = $request->type ?: '';
        $data = $type == 'rule_contract' ? AccountDetail::getReporRuleContracttData($request) : AccountDetail::getReportData($request);
        return $this->responseSuccess($data);
    }

    public function orderProgress(Request $request)
    {
        return view('sale.sale_reports.order-progress', compact([]));
    }

    public function orderProgressData(Request $request)
    {
        $customer_id = 620;
        $request_qty_query = OrderRequestProductDetail2::query()
            ->select([
                'customer_id',
                'product_id',
                'product_name',
                DB::raw('SUM(order_request_product_detail2.qty) as total_request_qty'),
            ])
            ->join(
                'order_request_product2',
                'order_request_product_detail2.parent_id',
                '=',
                'order_request_product2.id'
            )
            ->where('customer_id', $customer_id)
            ->whereHas('request', function ($q) {
                $q->where('status', 1);
            })
            ->groupBy('customer_id', 'product_id', 'product_name');

        $contract_qty_query = BuyContractProductDetail2::query()
            ->select([
                'customer_id',
                'product_id',
                DB::raw('SUM(buy_contract_product_detail2.qty) as total_contract_qty'),
            ])
            ->where('customer_id', $customer_id)
            ->whereHas('contract', function ($q) {
                $q->where('status', 1);
            })
            ->groupBy('customer_id', 'product_id');

        $prepick_qty_query = Stock::query()
            ->select([
                'customer_id',
                'product_id',
                DB::raw('SUM(psd.qty) as total_prepick_qty')
            ])
            ->leftJoin('prepick_stock_details as psd', 'stocks.id', '=', 'psd.stock_id')
            ->where('customer_id', $customer_id)
            ->where('prepick_qty', '>', 0)
            ->where('qty', '>', 0)
            ->groupBy('customer_id', 'product_id');

        $import_qty_query = OrderImportRequestProductDetail::query()
            ->select([
                'customer_id',
                'product_id',
                DB::raw('SUM(qty) as total_import_qty')
            ])
            ->where('customer_id', $customer_id)
            ->whereHas('order_import_request', function ($q) {
                $q->where('status', 1);
            })
            ->groupBy('customer_id', 'product_id');

        $rows = DB::table(DB::raw("({$request_qty_query->toRawSql()}) as t1"))
            ->leftJoinSub($contract_qty_query, 't2', function ($join) {
                $join->on('t1.customer_id', '=', 't2.customer_id')
                    ->on('t1.product_id', '=', 't2.product_id');
            })
            ->leftJoinSub($prepick_qty_query, 't3', function ($join) {
                $join->on('t1.customer_id', '=', 't3.customer_id')
                    ->on('t1.product_id', '=', 't3.product_id');
            })
            ->leftJoinSub($import_qty_query, 't4', function ($join) {
                $join->on('t1.customer_id', '=', 't4.customer_id')
                    ->on('t1.product_id', '=', 't4.product_id');
            })
            ->select([
                't1.*',
                't2.total_contract_qty',
                't3.total_prepick_qty',
                't4.total_import_qty'
            ])
            ->orderBy('product_name')
            ->paginate();

        return $this->responseSuccess($rows);
    }

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function compareCustomerDebts(Request $request)
    {
        $show_selection = SaleReportService::getSelectionCanShow(
            'Xem báo cáo đối soát công nợ khách hàng theo tổng công ty',
            'Xem báo cáo đối soát công nợ khách hàng theo công ty',
            'Xem báo cáo đối soát công nợ khách hàng theo phòng ban',
            'Xem báo cáo đối soát công nợ khách hàng theo bộ phận'
        );
        $type = $request->type ?: '';


        return view('sale.sale_reports.compare-customer-debts', compact([
            'show_selection',
            'type'
        ]));
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function compareCustomerDebtsData(Request $request)
    {
        if (!$request->customers || !$request->startDate || !$request->endDate) {
            return $this->responseSuccess();
        }

        $data = SaleReportService::getDebtReconciliationReport($request);
        return $this->responseSuccess($data);
    }

    public function customerDebtDetailByEmployee()
    {
        $show_selection = SaleReportService::getSelectionCanShow(
            'Xem báo cáo tổng hợp công nợ khách hàng theo nhân viên - tổng công ty',
            'Xem báo cáo tổng hợp công nợ khách hàng theo nhân viên - công ty',
            'Xem báo cáo tổng hợp công nợ khách hàng theo nhân viên - phòng ban',
            'Xem báo cáo tổng hợp công nợ khách hàng theo nhân viên - bộ phận'
        );
        return view('sale.sale_reports.customer-debt-detail-by-employee', compact(['show_selection']));
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function customerDebtDetailByEmployeeData(Request $request)
    {
        $service = new CustomerDebtDetailByEmployeeService();
        $data = $service->getData($request);
        return $this->responseSuccess($data);
    }

    /**
     * xuất excel báo cáo chi tiết công nợ khách hàng (hdnt)
     * @param Request $request
     * @return Response|BinaryFileResponse
     */
    public function exportCustomerDebtDetails(Request $request)
    {
        $type = $request->type ?: 'debt_detail';

        $user = auth()->user();
        $summary = AccountDetail::getReportSummary($request);
        $dept_begin = AccountDetail::getDeptBegin($request, 21);
        CustomerDebtDetailsMailJob::dispatch($user, $type, $summary->toArray(), $dept_begin, $request->all());
        $message = array(
            "message" => "Báo cáo chi tiết công nợ khách hàng sẽ gửi về mail của bạn trong ít phút!",
            "alert-type" => "success"
        );
        return redirect()->back()->with($message);
    }

    /**
     * xuất excel báo cáo tổng hợp công nợ khách hàng theo nhân viên
     * @param Request $request
     * @return Response|BinaryFileResponse
     */
    public function exportCustomerDebtDetailByEmployee(Request $request)
    {
        $type = $request->type ?: '';
        $service = new CustomerDebtDetailByEmployeeService();
        $data = $service->getData($request);

        $result['TITLE'] = 'Báo cáo tổng hợp công nợ khách hàng theo nhân viên';
        $result['CHI_TIET'] = SaleReportService::getSaleReportDataTable($data, $type);
        $result['COLSPAN'] = 12;

        return (new SaleReportDataExcel())
            ->forData($result, $data, $type)
            ->download('bao_cao_tong_hop_cong_no_khach_hang_theo_nhan_vien.xlsx');
    }

    /**
     * xuất excel báo cáo chi tiết thực hiện hợp đồng
     * @param $contractId
     * @return Response|BinaryFileResponse
     */
    public function exportContractDetails($contractId)
    {
        $contract = Contract::findOrFail($contractId);
        $data = $contract->getExportSummary();
        $result['CHI_TIET'] = SaleReportService::getContractDetailtDataTable($data);

        return (new ContractDetailExcel())
            ->forData($result, $contract)
            ->download('bao_cao_chi_tiet_thuc_hien_hop_dong.xlsx');
    }

    /**
     * xuất excel báo cáo đối soát công nợ kh
     * @param Request $request
     * @return Response|BinaryFileResponse
     */
    public function exportCompareCustomerDebts(Request $request)
    {
        $data = SaleReportService::getDebtReconciliationReport($request);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['CHI_TIET'] = SaleReportService::getCompareCustomerDebtsDataTable($data);
        $result['TU_NGAY'] = Carbon::parse($request['startDate'])->format('d/m/Y');
        $result['DEN_NGAY'] = Carbon::parse($request['endDate'])->format('d/m/Y');
        $result['COLSPAN'] = 12;

        return (new CompareCustomerDebtsExcel())
            ->forData($result, $request)
            ->download('bang_doi_chieu_cong_no_1_khach_hang.xlsx');
    }

    /**
     * in báo cáo đối soát công nợ
     * @param Request $request
     * @return Application|Factory|View
     */
    public function printCompareCustomerDebts(Request $request)
    {
        $data = SaleReportService::getDebtReconciliationReport($request);

        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_DOI_SOAT_CONG_NO_KHACH_HANG)->firstOrFail();
        $template = fillReport($template->template, SaleReportService::getDataPrintCompareCustomerDebt($request->all(), $data));
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }
}
