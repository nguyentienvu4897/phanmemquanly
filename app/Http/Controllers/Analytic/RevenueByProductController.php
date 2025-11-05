<?php

namespace App\Http\Controllers\Analytic;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\ExcelExports\RevenueByProduct;
use App\Product;
use App\Model\Product\Group;
use App\Model\Product\Category;
use \Carbon\Carbon;
use FastPDF;
use stdClass;
use Response;

class RevenueByProductController extends Controller
{
    // Hàm phân trang, search cho datatable
    public function searchData(Request $request)
    {
        $products = Product::revenueReport($request->startDate, $request->endDate, $request->group);

        if (empty($request->get('order'))) {
            $products = $products->orderBy('name', 'ASC');
        }

        return Datatables::of($products)
            ->editColumn('sl_bao_gia', function ($product) {
                return formatCurrency($product->sl_bao_gia);
            })
            ->editColumn('tong_gt_bao_gia', function ($product) {
                return formatCurrency($product->tong_gt_bao_gia);
            })
            ->make(true);
    }

    // Xuất Excel
    public function exportExcel(Request $request) {
        return (new RevenueByproduct)
            ->forCategory($request->category)
            ->forGroup($request->group)
            ->fromDate($request->startDate)
            ->toDate($request->endDate)
            ->download('Bao_cao_doanh_thu_theo_hang_hoa.xlsx');
    }

    // Xuất PDF
    public function exportPDF(Request $request) {
        $products = Product::revenueReport($request->startDate, $request->endDate, $request->group)->get();
        $group = Group::find($request->group);
        $startDate = Carbon::parse($request->startDate)->format('d/m/Y');
        $endDate = Carbon::parse($request->endDate)->format('d/m/Y');
        $pdf = FastPDF::loadView('analytics.exports.revenue_by_product', compact(['category', 'group', 'startDate', 'endDate', 'products']));
        return $pdf->download('Bao_cao_doanh_thu_theo_hang_hoa.pdf');
    }

    // Tính tổng số liệu trên báo cáo
    public function summary(Request $request) {
        $data = Product::summaryRevenueReport($request->startDate, $request->endDate, $request->group);
        $json = new stdClass();

        $json->success = true;
        $json->data = [
            'sl_bao_gia' => formatCurrency($data[0]->sl_bao_gia),
            'tong_gt_bao_gia' => formatCurrency($data[0]->tong_gt_bao_gia),
        ];
        return Response::json($json);
    }
}
