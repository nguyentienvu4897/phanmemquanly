<?php

namespace App\Http\Controllers\Order;

use App\ExcelExports\ChangeImportPriceServiceExcel;
use App\ExcelExports\CostImportServiceExcel;
use App\ExcelExports\ImportProductSaleServiceExcel;
use App\ExcelExports\OrderProductSaleServiceExcel;
use App\ExcelExports\ProductByManufactureExcel;
use App\ExcelExports\ProductConfirmWarrantyServiceExcel;
use App\ExcelExports\ReportOrderReportProcessExcel;
use App\ExcelExports\WarningProductDeliveryServiceExcel;
use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Jobs\ChangeImportPriceServiceMailJob;
use App\Jobs\CostImportServiceMailJob;
use App\Jobs\ImportProductSaleServiceMailJob;
use App\Jobs\OrderProductSaleServiceMailJob;
use App\Jobs\OrderReportMailJob;
use App\Jobs\OrderReportProcessMailJob;
use App\Jobs\ProductConfirmWarrantyServiceMailJob;
use App\Jobs\WarningProductDeliveryServiceMailJob;
use App\Model\Common\ReportTemplate;
use App\Model\Order\OrderRequestDetailHistory;
use App\Model\Sale\Supplier;
use App\Product;
use App\Services\OrderReports\ChangeImportPriceService;
use App\Services\OrderReports\CostImportService;
use App\Services\OrderReports\FastDeliveryService;
use App\Services\OrderReports\ImportProductSaleService;
use App\Services\OrderReports\OrderProductSaleService;
use App\Services\OrderReports\OrderProductService;
use App\Services\OrderReports\OrderReportProcessService;
use App\Services\OrderReports\OrderSupplierService;
use App\Services\OrderReports\ProductByManufactureReportService;
use App\Services\OrderReports\ProductConfirmWarrantyService;
use App\Services\OrderReports\WarningProductDeliveryService;
use App\Services\PrintTemplate\ProductByManufacturePrintService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Response;
use Auth;
use stdClass;

class OrderReportController extends Controller
{

    use ResponseTrait;

    public function orderProduct() {

        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo đặt hàng theo hàng hóa của tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo đặt hàng theo hàng hóa của công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo đặt hàng theo hàng hóa của phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo đặt hàng theo hàng hóa của bộ phận'),
        ];

        return view('orders.reports.order_product', compact(['permissions']));
    }

    public function orderProductSearch(Request $request) {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo đặt hàng theo hàng hóa của tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo đặt hàng theo hàng hóa của công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo đặt hàng theo hàng hóa của phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo đặt hàng theo hàng hóa của bộ phận'),
        ];

        $service = new OrderProductService($permissions);
        $paginate = $service->getData($request);

        $collections = $service->render($paginate->getCollection());

        $paginate->setCollection($collections);
        $result['data'] = $paginate;
        return $this->responseSuccess($result);

    }

    public function getLogExpectedTime(Request $request) {
        $data = OrderRequestDetailHistory::query()->where('column_key', $request->column_key)
        ->where('root_order_request_detail_id', $request->root_order_request_detail_id)
        ->orderBy('created_at', 'desc')
        ->get();
        return $this->responseSuccess($data);
    }

    public function orderSupplier() {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo đặt hàng theo nhà cung cấp của tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo đặt hàng theo nhà cung cấp của công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo đặt hàng theo nhà cung cấp của phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo đặt hàng theo nhà cung cấp của bộ phận'),
        ];

        return view('orders.reports.order_supplier', compact(['permissions']));
    }

    public function orderSupplierSearch(Request $request) {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo đặt hàng theo nhà cung cấp của tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo đặt hàng theo nhà cung cấp của công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo đặt hàng theo nhà cung cấp của phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo đặt hàng theo nhà cung cấp của bộ phận'),
        ];

        $service = new OrderSupplierService($permissions);
        $paginate = $service->getData($request);

        $collections = $service->render($paginate->getCollection());

        $paginate->setCollection($collections);
        $result['data'] = $paginate;
        return $this->responseSuccess($result);
    }

    public function warningProductDelivery () {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem cảnh báo hàng cần giao - tổng công ty'),
            'is_company' => auth()->user()->can('Xem cảnh báo hàng cần giao - công ty'),
        ];
        if (!($permissions['is_all_company'] || $permissions['is_company'])) {
            return view('not_found');
        }
        return view('orders.reports.warning_product_delivery', compact(['permissions']));
    }

    public function warningProductDeliverySearch(Request $request) {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem cảnh báo hàng cần giao - tổng công ty'),
            'is_company' => auth()->user()->can('Xem cảnh báo hàng cần giao - công ty'),
        ];

        $service = new WarningProductDeliveryService($permissions);
        $data = $service->getData($request);
        //$paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);
        $collections = $service->render($data);
        $paginate = new LengthAwarePaginator($collections->forPage($request->current_page, $request->per_page)->values()->all(), $collections->count(), $request->per_page, $request->current_page);
        //$paginate->setCollection($collections);

        $result['data'] = $paginate;
        return $this->responseSuccess($result);
    }

    public function printWarningProductDelivery(Request $request) {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem cảnh báo hàng cần giao - tổng công ty'),
            'is_company' => auth()->user()->can('Xem cảnh báo hàng cần giao - công ty'),
        ];

        $service = new WarningProductDeliveryService($permissions);
        $data = $service->getData($request);
        $collections = $service->render($data);
        $paginate = new LengthAwarePaginator($collections->forPage($request->current_page, $request->per_page)->values()->all(), $collections->count(), $request->per_page, $request->current_page);

        $result['data'] = $paginate;

        $results['CHI_TIET'] = (new WarningProductDeliveryService())->getTablePrint($result);
        $results['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::CANH_BAO_HANG_CAN_GIAO)->firstOrFail();
        $template = fillReport($template->template, $results);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportWarningProductDelivery(Request $request) {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem cảnh báo hàng cần giao - tổng công ty'),
            'is_company' => auth()->user()->can('Xem cảnh báo hàng cần giao - công ty'),
        ];

        $service = new WarningProductDeliveryService($permissions);
        $data = $service->getData($request);
        $collections = $service->render($data);
        $paginate = new LengthAwarePaginator($collections->forPage($request->current_page, $request->per_page)->values()->all(), $collections->count(), $request->per_page, $request->current_page);
        $result['data'] = $paginate;

        if (count($data) < 1000) {
            $results['CHI_TIET'] = (new WarningProductDeliveryService())->getTablePrint($result);
            $results['HEADER'] = Auth::user()->info->company->header;
            $results['COLSPAN'] = 10;
            $results['WIDTH'] = 1620;

            return (new WarningProductDeliveryServiceExcel())
                ->forData($results)
                ->download('canh_bao_hang_can_giao.xlsx');
        } else {
            $user = auth()->user();
            WarningProductDeliveryServiceMailJob::dispatch($user, $request, $result);
            $message = array(
                "message" => "Cảnh báo hàng cần giao sẽ được gửi về mail sau ít phút!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        }
    }

    public function importProductSale() {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo doanh số nhập mua hàng - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo doanh số nhập mua hàng - công ty'),
        ];

        if (!($permissions['is_all_company'] || $permissions['is_company'])) {
            return view('not_found');
        }

        return view('orders.reports.import_product_sale', compact(['permissions']));
    }

    public function importProductSaleSearch(Request $request) {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo doanh số nhập mua hàng - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo doanh số nhập mua hàng - công ty'),
        ];

        $service = new ImportProductSaleService($permissions);
        $data = $service->getData($request);
        //$paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);
        //$collections = $service->render($paginate->getCollection(), $request);
        //$paginate->setCollection($collections);
        $collections = $service->render($data, $request);
        $paginate = new LengthAwarePaginator($collections->forPage($request->current_page, $request->per_page)->values()->all(), $collections->count(), $request->per_page, $request->current_page);

        $result['data'] = $paginate;
        $result['summary'] = [
            'qty' => $data->sum('qty'),
            'amount' => $data->sum('amount'),
            'amount_exchange' => $data->sum('amount_exchange')
        ];
        return $this->responseSuccess($result);
    }

    public function printImportProductSale(Request $request) {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo doanh số nhập mua hàng - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo doanh số nhập mua hàng - công ty'),
        ];

        $service = new ImportProductSaleService($permissions);
        $data = $service->getData($request);
        $collections = $service->render($data, $request);
        $paginate = new LengthAwarePaginator($collections->forPage($request->current_page, $request->per_page)->values()->all(), $collections->count(), $request->per_page, $request->current_page);

        $result['data'] = $paginate;
        $result['summary'] = [
            'qty' => $data->sum('qty'),
            'amount' => $data->sum('amount'),
            'amount_exchange' => $data->sum('amount_exchange')
        ];

        $results['CHI_TIET'] = (new ImportProductSaleService())->getTablePrint($result, $request);
        $results['HEADER'] = Auth::user()->info->company->header;
        $results['TU_NGAY'] = $request->date_from;
        $results['DEN_NGAY'] = $request->date_to;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_DOANH_SO_NHAP_MUA_HANG)->firstOrFail();
        $template = fillReport($template->template, $results);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportImportProductSale(Request $request) {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo doanh số nhập mua hàng - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo doanh số nhập mua hàng - công ty'),
        ];

        $service = new ImportProductSaleService($permissions);
        $data = $service->getData($request);
        $collections = $service->render($data, $request);
        $paginate = new LengthAwarePaginator($collections->forPage($request->current_page, $request->per_page)->values()->all(), $collections->count(), $request->per_page, $request->current_page);

        $result['data'] = $paginate;
        $result['summary'] = [
            'qty' => $data->sum('qty'),
            'amount' => $data->sum('amount'),
            'amount_exchange' => $data->sum('amount_exchange')
        ];

        if ($request->type_report == 1) {
            $count = $collections->count() + $collections->reduce(function ($carry, $item) {
                return $carry + count($item['products']);
            }, 0);
        } else {
            $count = $collections->count() + $collections->reduce(function ($carry, $item) {
                return $carry + count($item['contracts']);
            }, 0);
        }

        if ($count < 2000) {
            $results['CHI_TIET'] = (new ImportProductSaleService())->getTablePrint($result, $request, 'export');
            $results['HEADER'] = Auth::user()->info->company->header;
            $results['TU_NGAY'] = $request->date_from;
            $results['DEN_NGAY'] = $request->date_to;
            $results['count_data'] = $count;
            if ($request->type_report == 1) {
                $results['COLSPAN'] = 8;
                $results['WIDTH'] = 1370;
            } else {
                $results['COLSPAN'] = 5;
                $results['WIDTH'] = 930;
            }


            return (new ImportProductSaleServiceExcel())
                ->forData($results)
                ->download('bao_cao_doanh_so_nhap_mua_hang.xlsx');
        } else {
            $user = auth()->user();
            ImportProductSaleServiceMailJob::dispatch($user, $request, $result, $count);
            $message = array(
                "message" => "Báo cáo doanh số nhập mua hàng sẽ được gửi về mail sau ít phút!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        }
    }

    public function orderProductSale () {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo doanh số đặt hàng nhà cung cấp - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo doanh số đặt hàng nhà cung cấp - công ty'),
        ];

        if (!($permissions['is_all_company'] || $permissions['is_company'])) {
            return view('not_found');
        }

        return view('orders.reports.order_product_sale', compact(['permissions']));
    }

    public function orderProductSaleSearch(Request $request) {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo doanh số đặt hàng nhà cung cấp - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo doanh số đặt hàng nhà cung cấp - công ty'),
        ];

        $service = new OrderProductSaleService($permissions);
        $data = $service->getData($request);
        $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);
        $collections = $service->render($paginate->getCollection(), $request);
        $paginate->setCollection($collections);

        $result['data'] = $paginate;
        $result['summary'] = [
            'qty' => $data->sum('qty'),
            'amount' => $data->sum('amount'),
        ];
        return $this->responseSuccess($result);
    }

    public function printOrderProductSale(Request $request) {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo doanh số đặt hàng nhà cung cấp - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo doanh số đặt hàng nhà cung cấp - công ty'),
        ];

        $service = new OrderProductSaleService($permissions);
        $data = $service->getData($request);
        $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);
        $collections = $service->render($paginate->getCollection(), $request);
        $paginate->setCollection($collections);

        $result['data'] = $paginate;
        $result['summary'] = [
            'qty' => $data->sum('qty'),
            'amount' => $data->sum('amount'),
        ];

        $results['CHI_TIET'] = (new OrderProductSaleService())->getTablePrint($result, $request);
        $results['HEADER'] = Auth::user()->info->company->header;
        $results['TU_NGAY'] = $request->date_from;
        $results['DEN_NGAY'] = $request->date_to;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_DOANH_SO_DAT_HANG_NHA_CUNG_CAP)->firstOrFail();
        $template = fillReport($template->template, $results);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportOrderProductSale(Request $request) {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo doanh số đặt hàng nhà cung cấp - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo doanh số đặt hàng nhà cung cấp - công ty'),
        ];

        $service = new OrderProductSaleService($permissions);
        $data = $service->getData($request);
        $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);
        $collections = $service->render($paginate->getCollection(), $request);
        $paginate->setCollection($collections);

        $result['data'] = $paginate;
        $result['summary'] = [
            'qty' => $data->sum('qty'),
            'amount' => $data->sum('amount'),
        ];

        if ($request->type_report == 1) {
            $count = $collections->count() + $collections->reduce(function ($carry, $item) {
                return $carry + count($item['products']);
            }, 0);
        } else {
            $count = $collections->count() + $collections->reduce(function ($carry, $item) {
                return $carry + count($item['contracts']);
            }, 0);
        }

        if ($count < 2000) {
            $results['CHI_TIET'] = (new OrderProductSaleService())->getTablePrint($result, $request, 'export');
            $results['HEADER'] = Auth::user()->info->company->header;
            $results['TU_NGAY'] = $request->date_from;
            $results['DEN_NGAY'] = $request->date_to;
            $results['count_data'] = $count;
            if ($request->type_report == 1) {
                $results['COLSPAN'] = 7;
                $results['WIDTH'] = 1230;
            } else {
                $results['COLSPAN'] = 4;
                $results['WIDTH'] = 800;
            }


            return (new OrderProductSaleServiceExcel())
                ->forData($results)
                ->download('bao_cao_doanh_so_dat_hang_nha_cung_cap.xlsx');
        } else {
            $user = auth()->user();
            OrderProductSaleServiceMailJob::dispatch($user, $request, $result, $count);
            $message = array(
                "message" => "Báo cáo doanh số đặt hàng nhà cung cấp sẽ được gửi về mail sau ít phút!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        }
    }

    public function changeImportPrice () {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo biến động giá nhập mua - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo biến động giá nhập mua - công ty'),
        ];
        if (!($permissions['is_all_company'] || $permissions['is_company'])) {
            return view('not_found');
        }
        return view('orders.reports.change_import_price', compact(['permissions']));
    }

    public function changeImportPriceSearch(Request $request) {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo biến động giá nhập mua - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo biến động giá nhập mua - công ty'),
        ];

        $service = new ChangeImportPriceService($permissions);
        $data = $service->getData($request);
        //$paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);
        // $collections = $service->render($paginate->getCollection(), $request);
        $collections = $service->render($data, $request);
        //$paginate->setCollection($collections);
        $paginate = new LengthAwarePaginator($collections->forPage($request->current_page, $request->per_page)->values()->all(), $collections->count(), $request->per_page, $request->current_page);

        $result['data'] = $paginate;

        return $this->responseSuccess($result);
    }

    public function printChangeImportPrice(Request $request) {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo biến động giá nhập mua - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo biến động giá nhập mua - công ty'),
        ];

        $service = new ChangeImportPriceService($permissions);
        $data = $service->getData($request);
        $collections = $service->render($data, $request);
        $paginate = new LengthAwarePaginator($collections->forPage($request->current_page, $request->per_page)->values()->all(), $collections->count(), $request->per_page, $request->current_page);

        $result['data'] = $paginate;

        $results['CHI_TIET'] = (new ChangeImportPriceService())->getTablePrint($result);
        $results['HEADER'] = Auth::user()->info->company->header;
        $results['NHA_CUNG_CAP'] = Supplier::findOrFail($request->supplier_id)->fullname;
        $results['TU_NGAY'] = $request->date_from;
        $results['DEN_NGAY'] = $request->date_to;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_BIEN_DONG_GIA_NHAP_MUA)->firstOrFail();
        $template = fillReport($template->template, $results);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportChangeImportPrice(Request $request) {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo biến động giá nhập mua - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo biến động giá nhập mua - công ty'),
        ];

        $service = new ChangeImportPriceService($permissions);
        $data = $service->getData($request);
        $collections = $service->render($data, $request);
        $paginate = new LengthAwarePaginator($collections->forPage($request->current_page, $request->per_page)->values()->all(), $collections->count(), $request->per_page, $request->current_page);

        $result['data'] = $paginate;

        if (count($data) < 2000) {
            $results['CHI_TIET'] = (new ChangeImportPriceService())->getTablePrint($result);
            $results['HEADER'] = Auth::user()->info->company->header;
            $results['NHA_CUNG_CAP'] = Supplier::findOrFail($request->supplier_id)->fullname;
            $results['TU_NGAY'] = $request->date_from;
            $results['DEN_NGAY'] = $request->date_to;
            $results['COLSPAN'] = 5;
            $results['WIDTH'] = 920;

            return (new ChangeImportPriceServiceExcel())
                ->forData($results)
                ->download('bao_cao_bien_dong_gia_nhap_mua.xlsx');
        } else {
            $user = auth()->user();
            ChangeImportPriceServiceMailJob::dispatch($user, $request, $result);
            $message = array(
                "message" => "Báo cáo biến động giá nhập mua sẽ được gửi về mail sau ít phút!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        }
    }

    public function costImport () {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo chi phí nhập hàng theo hợp đồng - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo chi phí nhập hàng theo hợp đồng - công ty'),
        ];
        if (!($permissions['is_all_company'] || $permissions['is_company'])) {
            return view('not_found');
        }
        return view('orders.reports.cost_import', compact(['permissions']));
    }

    public function costImportSearch(Request $request) {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo chi phí nhập hàng theo hợp đồng - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo chi phí nhập hàng theo hợp đồng - công ty'),
        ];

        $service = new CostImportService($permissions);
        $data = $service->getData($request);
        // $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);
        //$collections = $service->render($paginate->getCollection(), $request);
        $collections = $service->render($data, $request);
        $paginate = new LengthAwarePaginator($collections->forPage($request->current_page, $request->per_page)->values()->all(), $collections->count(), $request->per_page, $request->current_page);
        //$paginate->setCollection($collections);

        $result['data'] = $paginate;
        $result['summary'] = [
            'payed_cost_exchange' => $data->sum('payed_cost_exchange'),
            'foreign_cost_with_tax' => $data->sum('foreign_cost_with_tax'),
            'foreign_cost_not_tax' => $data->sum('foreign_cost_not_tax'),
            'inland_cost' => $data->sum('inland_cost'),
            'pick_up_cost' => $data->sum('pick_up_cost'),
            'total_cost' => $data->sum('total_cost'),
            'rate' => $data->sum('payed_cost_exchange') ? $data->sum('total_cost') / $data->sum('payed_cost_exchange') * 100 : 0
        ];
        return $this->responseSuccess($result);
    }

    public function printCostImport(Request $request) {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo chi phí nhập hàng theo hợp đồng - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo chi phí nhập hàng theo hợp đồng - công ty'),
        ];

        $service = new CostImportService($permissions);
        $data = $service->getData($request);
        $collections = $service->render($data, $request);
        $paginate = new LengthAwarePaginator($collections->forPage($request->current_page, $request->per_page)->values()->all(), $collections->count(), $request->per_page, $request->current_page);

        $result['data'] = $paginate;
        $result['summary'] = [
            'payed_cost_exchange' => $data->sum('payed_cost_exchange'),
            'foreign_cost_with_tax' => $data->sum('foreign_cost_with_tax'),
            'foreign_cost_not_tax' => $data->sum('foreign_cost_not_tax'),
            'inland_cost' => $data->sum('inland_cost'),
            'pick_up_cost' => $data->sum('pick_up_cost'),
            'total_cost' => $data->sum('total_cost'),
            'rate' => $data->sum('payed_cost_exchange') ? $data->sum('total_cost') / $data->sum('payed_cost_exchange') * 100 : 0
        ];

        $results['CHI_TIET'] = (new CostImportService())->getTablePrint($result);
        $results['HEADER'] = Auth::user()->info->company->header;
        $results['TU_NGAY'] = $request->date_from;
        $results['DEN_NGAY'] = $request->date_to;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_CHI_PHI_NHAP_HANG_THEO_HOP_DONG)->firstOrFail();
        $template = fillReport($template->template, $results);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportCostImport(Request $request) {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo chi phí nhập hàng theo hợp đồng - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo chi phí nhập hàng theo hợp đồng - công ty'),
        ];

        $service = new CostImportService($permissions);
        $data = $service->getData($request);
        $collections = $service->render($data, $request);
        $paginate = new LengthAwarePaginator($collections->forPage($request->current_page, $request->per_page)->values()->all(), $collections->count(), $request->per_page, $request->current_page);

        $result['data'] = $paginate;
        $result['summary'] = [
            'payed_cost_exchange' => $data->sum('payed_cost_exchange'),
            'foreign_cost_with_tax' => $data->sum('foreign_cost_with_tax'),
            'foreign_cost_not_tax' => $data->sum('foreign_cost_not_tax'),
            'inland_cost' => $data->sum('inland_cost'),
            'pick_up_cost' => $data->sum('pick_up_cost'),
            'total_cost' => $data->sum('total_cost'),
            'rate' => $data->sum('payed_cost_exchange') ? $data->sum('total_cost') / $data->sum('payed_cost_exchange') * 100 : 0
        ];

        $count = count($collections) + collect($collections)->reduce(function ($carry, $item) {
            return $carry + count($item['contracts']);
        }, 0);

        if ($count < 2000) {
            $results['CHI_TIET'] = (new CostImportService())->getTablePrint($result, 'export');
            $results['HEADER'] = Auth::user()->info->company->header;
            $results['TU_NGAY'] = $request->date_from;
            $results['DEN_NGAY'] = $request->date_to;
            $results['COLSPAN'] = 11;
            $results['WIDTH'] = 1480;
            $results['count_data'] = $count;

            return (new CostImportServiceExcel())
                ->forData($results)
                ->download('bao_cao_chi_phi_nhap_hang_theo_hop_dong.xlsx');
        } else {
            $user = auth()->user();
            $count_data = $count;
            CostImportServiceMailJob::dispatch($user, $request, $result, $count_data);
            $message = array(
                "message" => "Báo cáo chi phí nhập hàng theo hợp đồng sẽ được gửi về mail sau ít phút!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        }
    }

    public function productConfirmWarranty () {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo hàng hóa đã xác nhận bảo hành - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo hàng hóa đã xác nhận bảo hành - công ty'),
        ];
        if (!($permissions['is_all_company'] || $permissions['is_company'])) {
            return view('not_found');
        }

        return view('orders.reports.product_confirm_warranty', compact(['permissions']));
    }

    public function productConfirmWarrantySearch(Request $request) {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo hàng hóa đã xác nhận bảo hành - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo hàng hóa đã xác nhận bảo hành - công ty'),
        ];
        $service = new ProductConfirmWarrantyService($permissions);
        $data = $service->getData($request);
        //$paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);
        $collections = $service->render($data, $request);
        $paginate = new LengthAwarePaginator($collections->forPage($request->current_page, $request->per_page)->values()->all(), $collections->count(), $request->per_page, $request->current_page);
        // $paginate->setCollection($collections);

        $result['data'] = $paginate;

        return $this->responseSuccess($result);
    }

    public function printProductConfirmWarranty(Request $request) {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo hàng hóa đã xác nhận bảo hành - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo hàng hóa đã xác nhận bảo hành - công ty'),
        ];
        $service = new ProductConfirmWarrantyService($permissions);
        $data = $service->getData($request);
        $collections = $service->render($data, $request);
        $paginate = new LengthAwarePaginator($collections->forPage($request->current_page, $request->per_page)->values()->all(), $collections->count(), $request->per_page, $request->current_page);

        $result['data'] = $paginate;

        $results['CHI_TIET'] = (new ProductConfirmWarrantyService())->getTablePrint($result);
        $results['HEADER'] = Auth::user()->info->company->header;
        $results['TU_NGAY'] = $request->date_from;
        $results['DEN_NGAY'] = $request->date_to;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_HANG_HOA_DA_XAC_NHAN_BAO_HANH)->firstOrFail();
        $template = fillReport($template->template, $results);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportProductConfirmWarranty(Request $request) {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo hàng hóa đã xác nhận bảo hành - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo hàng hóa đã xác nhận bảo hành - công ty'),
        ];
        $service = new ProductConfirmWarrantyService($permissions);
        $data = $service->getData($request);
        $collections = $service->render($data, $request);
        $paginate = new LengthAwarePaginator($collections->forPage($request->current_page, $request->per_page)->values()->all(), $collections->count(), $request->per_page, $request->current_page);

        $result['data'] = $paginate;

        if (count($data) < 2000) {
            $results['CHI_TIET'] = (new ProductConfirmWarrantyService())->getTablePrint($result, 'export');
            $results['HEADER'] = Auth::user()->info->company->header;
            $results['TU_NGAY'] = $request->date_from;
            $results['DEN_NGAY'] = $request->date_to;
            $results['COLSPAN'] = 13;
            $results['WIDTH'] = 2260;

            return (new ProductConfirmWarrantyServiceExcel())
                ->forData($results)
                ->download('bao_cao_hang_hoa_da_xac_nhan_bao_hanh.xlsx');
        } else {
            $user = auth()->user();
            ProductConfirmWarrantyServiceMailJob::dispatch($user, $request, $result);
            $message = array(
                "message" => "Báo cáo hàng hóa đã xác nhận bảo hành sẽ được gửi về mail sau ít phút!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        }
    }

    public function fastDelivery() {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem danh sách cần hạch toán chi phí vận chuyển nhanh - tổng công ty'),
            'is_company' => auth()->user()->can('Xem danh sách cần hạch toán chi phí vận chuyển nhanh - công ty'),
        ];

        return view('orders.reports.fast_delivery', compact(['permissions']));
    }

    public function fastDeliverySearch(Request $request) {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem danh sách cần hạch toán chi phí vận chuyển nhanh - tổng công ty'),
            'is_company' => auth()->user()->can('Xem danh sách cần hạch toán chi phí vận chuyển nhanh - công ty'),
        ];

        $service = new FastDeliveryService($permissions);
        $data = $service->getData($request);
        $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);
        $collections = $service->render($paginate->getCollection());
        $paginate->setCollection($collections);

        $result['data'] = $paginate;

        return $this->responseSuccess($result);
    }

    public function updateFastDeliveryCustomer (Request $request) {
        $service = new FastDeliveryService();

        $service->updateFastDeliveryCustomer($request);

        return $this->responseSuccess();
    }

    public function productByManufacture(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo hàng hóa đã xác nhận bảo hành - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo hàng hóa đã xác nhận bảo hành - công ty'),
        ];

        return view('orders.reports.product_by_manufacture_report', compact(['permissions']));
    }

    public function productByManufactureSearchData(Request $request)
    {
        $json = new \stdClass();
        $json->success = true;
        $json->draw = $request->draw;
        $result = (new ProductByManufactureReportService())->getData($request);

        $paginate = new LengthAwarePaginator($result->forPage($request->current_page, $request->per_page)->values()->all(), $result->count(), $request->per_page, $request->current_page);

        $json->data = $paginate;
        return Response::json($json);
    }

    public function printReportProductByManufacture(Request $request)
    {
        list($result, $count) = (new ProductByManufacturePrintService())->getTable4Excel($request);
        if ($count < 2000) {
            $data['CHI_TIET'] = $result;
            $data['TU_NGAY'] = $request->date_from;
            $data['DEN_NGAY'] = $request->date_to;
            $data['HEADER'] = auth()->user()->info->company->header;
            $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_DANH_SACH_HANG_HOA_THEO_HANG_SX)->firstOrFail();
            $template = fillReport($template->template, $data);
            $template = clearNull($template);

            return view('print_landscape', compact('template'));
        } else {
            $user = auth()->user();
            OrderReportMailJob::dispatch($user, $request);
            $message = array(
                "message" => "Báo cáo danh sách hàng hóa theo hãng sản xuất sẽ được gửi về mail sau ít phút!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        }

    }

    public function exportReportProductByManufacture(Request $request)
    {
        list($result, $count) = (new ProductByManufacturePrintService())->getTable4Excel($request);
        if ($count < 2000) {
            $data['CHI_TIET'] = $result;

            return (new ProductByManufactureExcel())
                ->forData($data, $request)
                ->download('bao_cao_danh_sach_hang_hoa_theo_hang_sx.xlsx');
        } else {
            $user = auth()->user();
            OrderReportMailJob::dispatch($user, $request);
            $message = array(
                "message" => "Báo cáo danh sách hàng hóa theo hãng sản xuất sẽ được gửi về mail sau ít phút!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        }
    }

    public function orderReportProcess(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Báo cáo quá trình đặt hàng theo nhân viên theo tổng công ty'),
            'is_company' => auth()->user()->can('Báo cáo quá trình đặt hàng theo nhân viên theo công ty'),
            'is_department' =>auth()->user()->can('Báo cáo quá trình đặt hàng theo nhân viên theo phòng ban'),
            'is_part' => auth()->user()->can('Báo cáo quá trình đặt hàng theo nhân viên theo bộ phận')
        ];

        return view('orders.reports.order_report_process.index', compact(['permissions']));
    }

    public function orderReportProcessSearchData(Request $request)
    {
        $json = new \stdClass();
        $json->success = true;
        $json->draw = $request->draw;
        $permissions = [
            'is_all_company' => auth()->user()->can('Báo cáo quá trình đặt hàng theo nhân viên theo tổng công ty'),
            'is_company' => auth()->user()->can('Báo cáo quá trình đặt hàng theo nhân viên theo công ty'),
            'is_department' =>auth()->user()->can('Báo cáo quá trình đặt hàng theo nhân viên theo phòng ban'),
            'is_part' => auth()->user()->can('Báo cáo quá trình đặt hàng theo nhân viên theo bộ phận')
        ];
        $result = (new OrderReportProcessService())->getData($request, $permissions);
        $paginate = new LengthAwarePaginator($result->forPage($request->current_page, $request->per_page)->values()->all(), $result->count(), $request->per_page, $request->current_page);
        $json->data = $paginate;
        return Response::json($json);
    }

    public function getTotalPI(Request $request)
    {
        $json = new stdClass();
        $json->success = true;
        $dataAry = (new OrderReportProcessService())->getTotalPI($request);
        $dataObj = collect($dataAry);
        $results = new LengthAwarePaginator($dataObj->forPage($request->current_page, $request->per_page)->values(), $dataObj->count(), $request->per_page, $request->current_page);
        $status = true;
        $json->data = $results;
        $json->status = $status;
        return Response::json($json);
    }

    public function getTotalContract(Request $request)
    {
        $json = new stdClass();
        $json->success = true;
        $dataAry = (new OrderReportProcessService())->getTotalContract($request);
        $dataObj = collect($dataAry);
        $results = new LengthAwarePaginator(($dataObj)->forPage($request->current_page, $request->per_page)->values(), $dataObj->count(), $request->per_page, $request->current_page);
        $status = true;
        $json->data = $results;
        $json->status = $status;
        return Response::json($json);
    }

    public function printReportOrderReportProcess(Request $request)
    {
        list($result, $count) = $this->getTable4Excel($request);
        $data['CHI_TIET'] = $result;
        $data['TU_NGAY'] = $request->date_from;
        $data['DEN_NGAY'] = $request->date_to;
        $data['HEADER'] = auth()->user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_TIEN_DO_DAT_HANG_THEO_NHAN_VIEN)->firstOrFail();
        $template = fillReport($template->template, $data);
        $template = clearNull($template);
        return view('print_landscape', compact('template'));
        // if ($count < 2000) {
        //     $data['CHI_TIET'] = $result;
        //     $data['TU_NGAY'] = $request->date_from;
        //     $data['DEN_NGAY'] = $request->date_to;
        //     $data['HEADER'] = auth()->user()->info->company->header;
        //     $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_TIEN_DO_DAT_HANG_THEO_NHAN_VIEN)->firstOrFail();
        //     $template = fillReport($template->template, $data);
        //     $template = clearNull($template);

        //     return view('print_landscape', compact('template'));
        // } else {
        //     $user = auth()->user();
        //     OrderReportMailJob::dispatch($user, $request);
        //     $message = array(
        //         "message" => "Báo cáo danh sách hàng hóa theo hãng sản xuất sẽ được gửi về mail sau ít phút!",
        //         "alert-type" => "success"
        //     );
        //     return redirect()->back()->with($message);
        // }
    }

    public function exportReportOrderReportProcess(Request $request)
    {
        list($result, $count) = $this->getTable4Excel($request);
        if ($count < 2000) {
            $data['CHI_TIET'] = $result;
            $data['HEADER'] = auth()->user()->info->company->header;
            return (new ReportOrderReportProcessExcel())
                ->forData($data, $request)
                ->download('bao_cao_tien_do_dat_hang_theo_nhan_vien.xlsx');
        } else {
            $user = auth()->user();
            OrderReportProcessMailJob::dispatch($user, $request);
            $message = array(
                "message" => "Báo cáo tiến độ đặt hàng theo nhân viên sẽ được gửi về mail sau ít phút!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        }
    }

    public function getTable4Excel($request, $user = null)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Báo cáo quá trình đặt hàng theo nhân viên theo tổng công ty'),
            'is_company' => auth()->user()->can('Báo cáo quá trình đặt hàng theo nhân viên theo công ty'),
            'is_department' =>auth()->user()->can('Báo cáo quá trình đặt hàng theo nhân viên theo phòng ban'),
            'is_part' => auth()->user()->can('Báo cáo quá trình đặt hàng theo nhân viên theo bộ phận')
        ];
        $data = (new OrderReportProcessService())->getData($request, $permissions);
        $count = count($data);

        $table = '';
        $table = $data->map(function ($item, $index) {
            return '<tr>' .
                '<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black">' . ($index + 1) . '</td>' .
                '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' . str_replace('&', ' &amp; ', $item['product_name'] ) . '</td>' .
                '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' . str_replace('&', ' &amp; ', $item['model_name'] ) . '</td>' .
                '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' . str_replace('&', ' &amp; ', $item['product_code'] ) . '</td>' .
                '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' . str_replace('&', ' &amp; ', $item['code'] ) . '</td>' .
                '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' . str_replace('&', ' &amp; ', $item['employee_name'] ) . '</td>' .
                '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black">' . (isset($item['sum_root_request_qty']) && $item['sum_root_request_qty'] > 0 ? formatCurrency($item['sum_root_request_qty']) : '-') . '</td>' .
                '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black">' . (isset($item['total_qty']) && $item['total_qty'] > 0 ? formatCurrency($item['total_qty']) : '-') . '</td>' .
                '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black">' . (isset($item['total_pi_qty']) && $item['total_pi_qty'] > 0 ? formatCurrency($item['total_pi_qty']) : '-') . '</td>' .
                '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black">' . (isset($item['total_contract_qty']) && $item['total_contract_qty'] > 0 ? formatCurrency($item['total_contract_qty']) : '-') . '</td>' .
                '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black">' . (isset($item['deny_contract_qty']) && $item['deny_contract_qty'] > 0 ? formatCurrency($item['deny_contract_qty']) : '-') . '</td>' .
                '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black">' . (isset($item['waiting_contract_qty']) && $item['waiting_contract_qty'] > 0 ? formatCurrency($item['waiting_contract_qty']) : '-') . '</td>' .
                '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black">' . (isset($item['total_wh_qty']) && $item['total_wh_qty'] > 0 ? formatCurrency($item['total_wh_qty']) : '-') . '</td>' .
                '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' . str_replace('&', ' &amp; ', $item['buy_employee'] ) . '</td>' .
                '</tr>';
        })->implode('');

        $result = '<table style="width: 100%; font-size: 14px;">
            <tbody>
            <tr>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 50px; border: 1px solid black"><b>STT</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 320px; border: 1px solid black"><b>Tên hàng</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 100px; border: 1px solid black"><b>Model</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 100px; border: 1px solid black"><b>Mã hàng</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 70px; border: 1px solid black"><b>Phiếu đặt hàng</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 70px; border: 1px solid black"><b>Người đặt hàng</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 70px; border: 1px solid black"><b>SL yêu cầu</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 70px; border: 1px solid black"><b>SL Tổng hợp</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 70px; border: 1px solid black"><b>SL duyệt (PI)</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 70px; border: 1px solid black"><b>SL đã lập HĐ</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 70px; border: 1px solid black"><b>SL hủy mua</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 70px; border: 1px solid black"><b>SL chờ lập HĐ</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 70px; border: 1px solid black"><b>SL nhập kho</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 100px; border: 1px solid black"><b>Người theo dõi</b></td>
            </tr>

            ' . $table . '

            </tbody>
        </table>';

        return [$result, $count];
    }
}
