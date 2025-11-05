<?php

namespace App\Http\Controllers\Target;

use App\ExcelExports\TargetReportExcel;
use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Jobs\TargetReportMailJob;
use App\Model\Common\ReportTemplate;
use App\Product;
use App\Services\OrderReports\OrderProductService;
use App\Services\PrintTemplate\TargetReportPrintService;
use App\Services\TargetReports\PerformTargetProductService;
use App\Services\TargetReports\TargetProductService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class TargetReportController extends Controller
{

    use ResponseTrait;

    public function targetProduct() {

        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo giao chỉ tiêu phát triển sản phẩm - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo giao chỉ tiêu phát triển sản phẩm - công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo giao chỉ tiêu phát triển sản phẩm - phòng ban'),
        ];

        return view('target.reports.target_product', compact(['permissions']));
    }

    public function targetProductSearch(Request $request) {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo giao chỉ tiêu phát triển sản phẩm - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo giao chỉ tiêu phát triển sản phẩm - công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo giao chỉ tiêu phát triển sản phẩm - phòng ban'),
        ];

        $service = new TargetProductService($permissions);
        $paginate = $service->getData($request);

        $collections = $service->render($paginate->getCollection());

        $paginate->setCollection($collections);
        $result['data'] = $paginate;
        return $this->responseSuccess($result);

    }

    public function performTargetProduct() {

        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện chỉ tiêu phát triển sản phẩm - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện chỉ tiêu phát triển sản phẩm - công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện chỉ tiêu phát triển sản phẩm - phòng ban'),
        ];

        return view('target.reports.perform_target_product', compact(['permissions']));
    }

    public function performTargetProductSearch(Request $request) {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện chỉ tiêu phát triển sản phẩm - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện chỉ tiêu phát triển sản phẩm - công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện chỉ tiêu phát triển sản phẩm - phòng ban'),
        ];

        $service = new PerformTargetProductService($permissions);
        $data = $service->getData($request);
        $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);
        $collections = $service->render($paginate->getCollection());

        $paginate->setCollection($collections);
        $result['data'] = $paginate;
        return $this->responseSuccess($result);

    }

    public function printTargetProduct(Request $request)
    {
        list($result, $count) = (new TargetReportPrintService())->getTable4Excel($request);
        if ($count < 2000) {
            $data['CHI_TIET'] = $result;
            $data['YEAR'] = $request->year;
            $data['HEADER'] = auth()->user()->info->company->header;
            $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_KE_HOACH_GIAO_CHI_TIEU_SP)->firstOrFail();
            $template = fillReport($template->template, $data);
            $template = clearNull($template);

            return view('print_landscape', compact('template'));
        } else {
            $user = auth()->user();
            TargetReportMailJob::dispatch($user, $request);
            $message = array(
                "message" => "Báo cáo kế hoạch giao chỉ tiêu phát triển sản phẩm sẽ được gửi về mail sau ít phút!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        }

    }

    public function exportTargetProduct(Request $request)
    {
        list($result, $count) = (new TargetReportPrintService())->getTable4Excel($request);
        if ($count < 2000) {
            $data['CHI_TIET'] = $result;

            return (new TargetReportExcel())
                ->forData($data, $request)
                ->download('bao_cao_ke_hoach_giao_chi_tieu_phat_trien_san_pham.xlsx');
        } else {
            $user = auth()->user();
            TargetReportMailJob::dispatch($user, $request);
            $message = array(
                "message" => "Báo cáo kế hoạch giao chỉ tiêu phát triển sản phẩm sẽ được gửi về mail sau ít phút!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        }
    }
}
