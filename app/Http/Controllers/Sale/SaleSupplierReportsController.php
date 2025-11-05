<?php

namespace App\Http\Controllers\Sale;

use App\ExcelExports\CompareSaleNationSupplierReportDataExcel;
use App\ExcelExports\CompareSaleSupplierReportDataExcel;
use App\ExcelExports\SaleNationSupplierReportDataExcel;
use App\ExcelExports\SaleSupplierReportDataExcel;
use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Jobs\CompareSupplierDebtDetailsMailJob;
use App\Jobs\CompareSupplierNationDebtDetailsMailJob;
use App\Jobs\SupplierDebtDetailsMailJob;
use App\Jobs\SupplierNationDebtDetailsMailJob;
use App\Model\Accounting\AccountDetail;
use App\Model\Common\ReportTemplate;
use App\Services\SaleReport\SaleReportService;
use Auth;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth as FacadesAuth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class SaleSupplierReportsController extends Controller
{
    use ResponseTrait;

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function supplierDebtDetails(Request $request)
    {
        $show_selection = SaleReportService::getSelectionCanShow('Xem báo cáo chi tiết công nợ nhà cung cấp trong nước theo tổng công ty',
            'Xem báo cáo chi tiết công nợ nhà cung cấp trong nước theo công ty',
            'Xem báo cáo chi tiết công nợ nhà cung cấp trong nước theo phòng ban',
            'Xem báo cáo chi tiết công nợ nhà cung cấp trong nước theo bộ phận');
        return view('sale.sale_supplier_reports.supplier-debt-details',
            compact([
                'show_selection',
            ]));
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function supplierDebtDetailsData(Request $request)
    {

        $data = AccountDetail::getReportSupplierData($request);
        $paginate = new LengthAwarePaginator($data['data']->forPage($request->current_page, $request->per_page)->values()->all(), $data['data']->count(), $request->per_page, $request->current_page);
        $json = [
            'data' => $paginate,
            'current_page' => $data['current_page'],
            'summary' => $data['summary'],
            'dept_begin' => $data['dept_begin'],
        ];
 
        return $this->responseSuccess($json);
    }

    /**
     * xuất excel báo cáo chi tiết công nợ ncc (hdnt)
     * @param Request $request
     * @return Response|BinaryFileResponse
     */
    public function exporSupplierDebtDetails(Request $request)
    {
        $data = AccountDetail::getReportSupplierData($request);

        if ($data['data']->count() < 400) {
            $result['TITLE'] = 'Báo Cáo Chi Tiết Công Nợ Nhà Cung Cấp Trong Nước';
            $result['CHI_TIET'] = SaleReportService::getSaleReportSupplierDataTable($data);
            $result['HEADER'] = FacadesAuth::user()->info->company->header;
            $result['WIDTH'] = 1050;
            $result['COLSPAN'] = 12;
            return (new SaleSupplierReportDataExcel())
                ->forData($result, $data, $request)
                ->download('bao_cao_chi_tiet_cong_no_ncc_trong_nuoc.xlsx');
        } else {
            $user = auth()->user();
            SupplierDebtDetailsMailJob::dispatch($user, $data, $request);
            $message = array(
                "message" => "Báo cáo chi tiết công nợ nhà cung cấp trong nước sẽ gửi về mail của bạn trong ít phút!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        }
    }

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function supplierDebtNationDetails(Request $request)
    {
        $show_selection = SaleReportService::getSelectionCanShow('Xem báo cáo chi tiết công nợ nhà cung cấp nước ngoài theo tổng công ty',
            'Xem báo cáo chi tiết công nợ nhà cung cấp nước ngoài theo công ty',
            'Xem báo cáo chi tiết công nợ nhà cung cấp nước ngoài theo phòng ban',
            'Xem báo cáo chi tiết công nợ nhà cung cấp nước ngoài theo bộ phận');
        return view('sale.sale_supplier_nation_reports.supplier-debt-details',
            compact([
                'show_selection',
            ]));
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function supplierDebtNationDetailsData(Request $request)
    {
        $datas = AccountDetail::getReportSupplierNationData($request);
        $total = [
            'dept_begin' => $datas->sum('total_debt_1311_begin') ?? 0,
            'total_payable' => $datas->sum('total_payable') ?? 0,
            'adjust_debt_has' => $datas->sum('adjust_debt_has') ?? 0,
            'total_adjust_debt_has' => $datas->sum('total_adjust_debt_has') ?? 0,
            'total_returned_debt' => $datas->sum('total_returned_debt') ?? 0,
            'total_paid' => $datas->sum('total_paid') ?? 0,
            'adjust_debt' => $datas->sum('adjust_debt') ?? 0,
            'total_return' => $datas->sum('total_return') ?? 0,
            'amount_left_to_pay' => $datas->sum('amount_left_to_pay') ?? 0,
            'amount_left_to_exchange' => $datas->sum('amount_left_to_exchange') ?? 0,
        ];
        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json = [
            'draw' => $request->draw,
            'data' => $data,
            'total' => $total
        ];
        return $this->responseSuccess($json);
    }

    /**
     * xuất excel báo cáo chi tiết công nợ ncc nước ngoài (hdnt)
     * @param Request $request
     * @return Response|BinaryFileResponse
     */
    public function exporSupplierDebtNationDetails(Request $request)
    {
        $data = AccountDetail::getReportSupplierNationData($request);

        $total = [
            'dept_begin' => $data->sum('total_debt_1311_begin') ?? 0,
            'total_payable' => $data->sum('total_payable') ?? 0,
            'adjust_debt_has' => $data->sum('adjust_debt_has') ?? 0,
            'total_adjust_debt_has' => $data->sum('total_adjust_debt_has') ?? 0,
            'total_returned_debt' => $data->sum('total_returned_debt') ?? 0,
            'total_paid' => $data->sum('total_paid') ?? 0,
            'adjust_debt' => $data->sum('adjust_debt') ?? 0,
            'total_return' => $data->sum('total_return') ?? 0,
            'amount_left_to_pay' => $data->sum('amount_left_to_pay') ?? 0,
            'amount_left_to_exchange' => $data->sum('amount_left_to_exchange') ?? 0,
        ];
        $datas['summary'] = $total;
        $datas['data'] = $data;
        if ($datas['data']->count() < 30) {
            $result['TITLE'] = 'Báo Cáo Chi Tiết Công Nợ Nhà Cung Cấp Nước Ngoài';
            $html = SaleReportService::getSaleNationReportSupplierDataTable($datas);
            $result['CHI_TIET'] = $html['html'] ?? '';
            $result['HEADER'] = FacadesAuth::user()->info->company->header;
            $result['WIDTH'] = 1050;
            $result['COLSPAN'] = 15;
            $result['num'] = $html['num'];
            return (new SaleNationSupplierReportDataExcel())
                ->forData($result, $datas, $request)
                ->download('bao_cao_chi_tiet_cong_no_ncc_nuoc_ngoai.xlsx');
        } else {
            $user = auth()->user();
            SupplierNationDebtDetailsMailJob::dispatch($user, $datas, $request);
            $message = array(
                "message" => "Báo cáo chi tiết công nợ nhà cung cấp nước ngoài sẽ gửi về mail của bạn trong ít phút!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        }
    }

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function compareSupplierDebtDetails(Request $request)
    {
        $show_selection = SaleReportService::getSelectionCanShow('Bảng đối chiếu công nợ 1 nhà cung cấp trong nước theo tổng công ty',
            'Bảng đối chiếu công nợ 1 nhà cung cấp trong nước theo công ty',
            'Bảng đối chiếu công nợ 1 nhà cung cấp trong nước theo phòng ban',
            'Bảng đối chiếu công nợ 1 nhà cung cấp trong nước theo bộ phận');
        return view('sale.compare_sale_supplier_reports.supplier-debt-details',
            compact([
                'show_selection',
            ]));
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function compareSupplierDebtDetailsData(Request $request)
    {
        if (!$request->customers || !$request->startDate || !$request->endDate) {
            return $this->responseSuccess();
        }
        $datas = SaleReportService::compareSupplierDebtDetailsData($request);
        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json = [
            'draw' => $request->draw,
            'data' => $data,
        ];
        return $this->responseSuccess($json);
    }

    /**
     * @param Request $request
     * @return Response|BinaryFileResponse
     */
    public function exportCompareSupplierDebtDetails(Request $request)
    {
        $data = SaleReportService::compareSupplierDebtDetailsData($request);
        $datas['data'] = $data;
        if ($datas['data']->count() < 30) {
            $result['TITLE'] = 'Bảng đối chiếu công nợ 1 nhà cung cấp trong nước';
            $html = SaleReportService::getCompareSaleReportSupplierDataTable($datas);
            $result['CHI_TIET'] = $html['html'] ?? '';
            $result['HEADER'] = FacadesAuth::user()->info->company->header;
            $result['WIDTH'] = 1050;
            $result['COLSPAN'] = 13;
            $result['num'] = $html['num'];
            return (new CompareSaleSupplierReportDataExcel())
                ->forData($result, $datas, $request)
                ->download('bang_doi_chieu_cong_no_1_ncc_trong_nuoc.xlsx');
        } else {
            $user = auth()->user();
            CompareSupplierDebtDetailsMailJob::dispatch($user, $datas, $request);
            $message = array(
                "message" => "Bảng đối chiếu công nợ 1 nhà cung cấp trong nước sẽ gửi về mail của bạn trong ít phút!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        }
    }

    /**
     * @param Request $request
     * @return Response|BinaryFileResponse
     */
    public function printCompareSupplierDebtDetails(Request $request)
    {
        $json = new \stdClass();
        $json->success = true;
        $json->draw = $request->draw;

        $datas = SaleReportService::compareSupplierDebtDetailsData($request);
        $paginate = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json->data = $paginate;
        $html = SaleReportService::printCompareSaleReportSupplierDataTable($paginate);
        $result['TIEU_DE'] = 'BẢNG ĐỐI CHIẾU CÔNG NỢ 1 NHÀ CUNG CẤP TRONG NƯỚC';
        $result['CHI_TIET'] = $html['html'] ?? '';
        $result['HEADER'] = FacadesAuth::user()->info->company->header;
        $result['TU_NGAY'] = date('d/m/Y', strtotime($request->startDate));
        $result['DEN_NGAY'] = date('d/m/Y', strtotime($request->endDate));
        // $result['NAM'] = $request->year;
        $template = ReportTemplate::where('id', ReportTemplate::BANG_DOI_CHIEU_CONG_NO_MOT_NCC_TRONG_NUOC)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function compareSupplierDebtNationDetails(Request $request)
    {
        $show_selection = SaleReportService::getSelectionCanShow('Bảng đối chiếu công nợ 1 nhà cung cấp nước ngoài theo tổng công ty',
        'Bảng đối chiếu công nợ 1 nhà cung cấp nước ngoài theo công ty',
        'Bảng đối chiếu công nợ 1 nhà cung cấp nước ngoài theo phòng ban',
        'Bảng đối chiếu công nợ 1 nhà cung cấp nước ngoài theo bộ phận');
        return view('sale.compare_sale_supplier_reports.nation-supplier-debt-details',
            compact([
                'show_selection',
            ]));
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function compareSupplierDebtNationDetailsData(Request $request)
    {
        $datas = SaleReportService::getCompareReportSupplierNationData($request);
        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json = [
            'draw' => $request->draw,
            'data' => $data,
        ];
        return $this->responseSuccess($json);
    }

    /**
     * @param Request $request
     * @return Response|BinaryFileResponse
     */
    public function exportCompareSupplierDebtNationDetails(Request $request)
    {
        $data = SaleReportService::getCompareReportSupplierNationData($request);
        $datas['data'] = $data;
        if ($datas['data']->count() < 30) {
            $result['TITLE'] = 'Bảng đối chiếu công nợ 1 nhà cung cấp nước ngoài';
            $html = SaleReportService::getCompareNationSaleReportSupplierDataTable($datas);
            $result['CHI_TIET'] = $html['html'] ?? '';
            $result['HEADER'] = FacadesAuth::user()->info->company->header;
            $result['WIDTH'] = 1050;
            $result['COLSPAN'] = 16;
            $result['num'] = $html['num'];
            return (new CompareSaleNationSupplierReportDataExcel())
                ->forData($result, $datas, $request)
                ->download('bang_doi_chieu_cong_no_1_ncc_nuoc_ngoai.xlsx');
        } else {
            $user = auth()->user();
            CompareSupplierNationDebtDetailsMailJob::dispatch($user, $datas, $request);
            $message = array(
                "message" => "Bảng đối chiếu công nợ 1 nhà cung cấp nước ngoài sẽ gửi về mail của bạn trong ít phút!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        }
    }

    /**
     * @param Request $request
     * @return Response|BinaryFileResponse
     */
    public function printCompareSupplierDebtNationDetails(Request $request)
    {
        $json = new \stdClass();
        $json->success = true;
        $json->draw = $request->draw;

        $datas = SaleReportService::getCompareReportSupplierNationData($request);
        $paginate = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json->data = $paginate;
        $html = SaleReportService::printCompareNationSaleReportSupplierDataTable($paginate);
        $result['TIEU_DE'] = 'BẢNG ĐỐI CHIẾU CÔNG NỢ 1 NHÀ CUNG CẤP NƯỚC NGOÀI';
        $result['CHI_TIET'] = $html['html'] ?? '';
        $result['HEADER'] = FacadesAuth::user()->info->company->header;
        $result['TU_NGAY'] = date('d/m/Y', strtotime($request->startDate));
        $result['DEN_NGAY'] = date('d/m/Y', strtotime($request->endDate));
        // $result['NAM'] = $request->year;
        $template = ReportTemplate::where('id', ReportTemplate::BANG_DOI_CHIEU_CONG_NO_MOT_NCC_TRONG_NUOC)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

}
