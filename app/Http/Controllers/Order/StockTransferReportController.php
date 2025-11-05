<?php

namespace App\Http\Controllers\Order;

use App\Employee;
use App\ExcelExports\ProductArrivingExcel;
use App\ExcelExports\ProductOrderedExcel;
use App\ExcelExports\ReportOrderReportProcessExcel;
use App\ExcelExports\StockTransferReportServiceExcel;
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
use App\Jobs\StockTransferReportMailJob;
use App\Jobs\WarningProductDeliveryServiceMailJob;
use App\Model\Assign\AssignEmployeeBallot;
use App\Model\Common\ReportTemplate;
use App\Model\Order\BuyContract2;
use App\Model\Order\InlandBuyContractNew;
use App\Model\Order\InlandOrderRequestNew;
use App\Model\Order\InlandOrderRequestNewProduct;
use App\Model\Order\InlandOrderSummaryNew;
use App\Model\Order\InlandOrderSummaryNewProduct;
use App\Model\Order\InlandProductArrivedNew;
use App\Model\Order\InlandPurchaseInvoice;
use App\Model\Order\Invoice2;
use App\Model\Order\OrderRequest2;
use App\Model\Order\OrderRequestDetailHistory;
use App\Model\Order\OrderRequestProduct2;
use App\Model\Order\OrderStockProgress;
use App\Model\Order\OrderSummary;
use App\Model\Order\OrderSummary2;
use App\Model\Order\OrderSummaryProduct2;
use App\Model\Order\PurchaseInvoice;
use App\Model\Product\Group;
use App\Model\Sale\Supplier;
use App\Model\Warehouse\AccountingStockLog;
use App\Model\Warehouse\AccountingWarehouse;
use App\Model\Warehouse\ProductImport;
use App\Model\Warehouse\ProductImportRequest;
use App\Model\Warehouse\WarehouseImport;
use App\Model\Warehouse\WarehouseImportRequest;
use App\Services\OrderReports\OrderReportProcessService;
use App\Services\OrderReports\StockTransferReportService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Response;
use Auth;
use Carbon\Carbon;
use DateTime;
use stdClass;

class StockTransferReportController extends Controller
{

    use ResponseTrait;

    public function index() {

        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo luân chuyển hàng hóa theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo luân chuyển hàng hóa theo công ty'),
        ];

        if (!($permissions['is_all_company'] || $permissions['is_company'])) {
            return view('not_found');
        }
        $currentYear = Carbon::now()->year;
        $year_stocks = [];
        for ($i = 1; $i <= 3; $i++) {
            $year_stocks[] = $currentYear - $i;
        }
        $company_id = auth()->user()->info->company_id;

        $employees = Employee::leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select([
                'employees.id',
                'employee_infos.fullname as name',
                'employee_infos.department_id',
                'employee_infos.company_id'
            ])
            ->where('employees.status', 1)
            ->distinct()
            ->get();

        return view('orders.reports.stock_transfer.index', compact(['permissions', 'company_id', 'year_stocks', 'employees']));
    }

    public function searchData(Request $request) {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo luân chuyển hàng hóa theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo luân chuyển hàng hóa theo công ty'),
        ];

        $year_stocks = [Carbon::now()->year];
        if ($request->year_stock) {
            foreach ($request->year_stock as $year) {
                $year_stocks[] = (int) $year;
            }
        }
        sort($year_stocks);

        $accounting_warehouse_ids = AccountingWarehouse::getByCompany(null, $request->company_id)->pluck('id')->toArray();
        $results = (new StockTransferReportService())->getData($request, $permissions, $accounting_warehouse_ids);
        $results = $results->paginate($request->per_page, '*', 'page', $request->current_page);
        if (!$request->brand_employee_id AND !$request->buy_employee_id) {
            // Lấy người phụ trách đại diện hang
           $assignBrandBallotBrands = AssignEmployeeBallot::query()->fromSub(function ($query) use ($request) {
               $query->from('assign_employee_ballots')
                       ->join('assign_employee_brands as aeb', 'aeb.assign_employee_ballot_id', '=', 'assign_employee_ballots.id')
                       ->join('assign_employee_manufactures as aem', 'aeb.id', '=', 'aem.assign_employee_brand_id')
                       ->where('assign_employee_ballots.status', AssignEmployeeBallot::DA_DUYET)
                       ->whereNotNull('aem.brand_employee_id')
                       ->select('assign_employee_ballots.department_in_charge_id', 'aem.brand_id', 'aem.manufactures_id', 'aem.brand_employee_id', 'aem.brand_employee_name', 'assign_employee_ballots.approved_time');
           }, 'assign_brand')
               ->leftJoinSub(function ($q) {
                   $q->from('employees as e1')
                       ->leftJoin('employee_infos as ei', 'ei.id', '=', 'e1.employee_info_id')
                       ->select('e1.id', 'ei.fullname', 'ei.telephone');
               }, 'e1', function ($join) {
                   $join->on('assign_brand.brand_employee_id', '=', 'e1.id');
               })
               ->select('approved_time', 'brand_id', 'manufactures_id', 'fullname', 'brand_employee_id')
               ->get()
               ->toArray();
       
           // Lấy người phụ trách mua hàng
           $assignBrandBuyBallotBrands = AssignEmployeeBallot::query()->fromSub(function ($query) use ($request) {
               $query->from('assign_employee_ballots')
                   ->join('assign_employee_brands as aeb', 'aeb.assign_employee_ballot_id', '=', 'assign_employee_ballots.id')
                   ->join('assign_employee_manufactures as aem', 'aeb.id', '=', 'aem.assign_employee_brand_id')
                   ->where('assign_employee_ballots.status', AssignEmployeeBallot::DA_DUYET)
                   ->whereNotNull('aem.buy_employee_id')
                   ->select('assign_employee_ballots.department_in_charge_id', 'aem.brand_id', 'aem.manufactures_id', 'aem.buy_employee_id', 'aem.buy_employee_name', 'assign_employee_ballots.approved_time');
           }, 'assign_buy')
               ->leftJoinSub(function ($q) {
                   $q->from('employees as e1')
                       ->leftJoin('employee_infos as ei', 'ei.id', '=', 'e1.employee_info_id')
                       ->select('e1.id', 'ei.fullname', 'ei.telephone');
               }, 'e1', function ($join) {
                   $join->on('assign_buy.buy_employee_id', '=', 'e1.id');
               })
               ->select('brand_id', 'manufactures_id', 'fullname', 'buy_employee_id', 'approved_time')
               ->get()
               ->toArray();
       }
        foreach ($results as $r) {
            if (!$request->brand_employee_id AND !$request->buy_employee_id) {
                $brand_id = $r->brand_id;
                $manufacture_id = $r->manufacture_id;
                $match1 = array_filter($assignBrandBallotBrands, function ($assignment) use ($brand_id, $manufacture_id) {
                    return $assignment['brand_id'] == $brand_id &&
                           $assignment['manufactures_id'] == $manufacture_id;
                });
                $match2 = array_filter($assignBrandBuyBallotBrands, function ($assignment) use ($brand_id, $manufacture_id) {
                    return $assignment['brand_id'] == $brand_id &&
                           $assignment['manufactures_id'] == $manufacture_id;
                });
                $latest = array_reduce($match1, function ($carry, $item) {
                    return ($carry === null || strtotime($item['approved_time']) > strtotime($carry['approved_time'])) ? $item : $carry;
                }, null);
                $latest2 = array_reduce($match2, function ($carry, $item) {
                    return ($carry === null || strtotime($item['approved_time']) > strtotime($carry['approved_time'])) ? $item : $carry;
                }, null);
                $r->brand_employee_id = ($latest) ? $latest['brand_employee_id'] ?? '' : '';
                $r->brand_fullname =  ($latest) ?  $latest['fullname'] ?? '' : '';
                $r->buy_employee_id = ($latest2) ? $latest2['buy_employee_id'] ?? '' : '';
                $r->buy_fullname = ($latest2) ? $latest2['fullname'] ?? '' : '';
                
            }
            foreach ($year_stocks as $year) {
                $r['export_qty_' . $year] = abs($r['export_qty_' . $year]);
            }
            $expected_time_arr = [];
            // Lấy ngày dự kiến về kho
            if ($r->request2_expected_time_ary) {
                $request2_expected_time_ary = json_decode($r['request2_expected_time_ary'], true);
                $expected_time_arr = $request2_expected_time_ary;
            }
            if ($r->expected_time_ary) {
                $expected_time_ary = json_decode($r['expected_time_ary'], true);
                $expected_time_arr = array_merge($expected_time_arr, $expected_time_ary);
            }
            if ($r->order_summary2_expected_time_ary) {
                $order_summary2_expected_time_ary = json_decode($r['order_summary2_expected_time_ary'], true);
                $expected_time_arr = array_merge($expected_time_arr, $order_summary2_expected_time_ary);
            }
            if ($r->inland_order_summary_new_expected_time_ary) {
                $inland_order_summary_new_expected_time_ary = json_decode($r['inland_order_summary_new_expected_time_ary'], true);
                $expected_time_arr = array_merge($expected_time_arr, $inland_order_summary_new_expected_time_ary);
            }

            if ($r->emp_request2_expected_time_ary) {
                $emp_request2_expected_time_ary = json_decode($r['emp_request2_expected_time_ary'], true);
                $expected_time_arr = array_merge($expected_time_arr, $emp_request2_expected_time_ary);
            }

            if ($r->emp_inland_expected_time_ary) {
                $emp_inland_expected_time_ary = json_decode($r['emp_inland_expected_time_ary'], true);
                $expected_time_arr = array_merge($expected_time_arr, $emp_inland_expected_time_ary);
            }

            $formatted_dates = [];
            $expected_time_arr = array_values(array_filter($expected_time_arr, function ($value) {
                return !is_null($value);
            }));

            foreach ($expected_time_arr as $date) {
                $formatted_date = date('d/m/Y', strtotime($date)); // Định dạng d/m/Y
                $formatted_dates[$formatted_date] = true; // Lưu vào mảng kết hợp để tránh trùng lặp
            }
            $expected_time_arr = array_keys($formatted_dates);
            $expected_time_arr = array_unique($expected_time_arr);
            usort($expected_time_arr, function($a, $b) {
                return DateTime::createFromFormat('d/m/Y', $a) <=> DateTime::createFromFormat('d/m/Y', $b);
            });
            $r->sum_emp_total_stock_qty = $r->emp_total_stock_qty + $r->total_stock_qty;
            $r->sum_display_stock_qty = $r->display_employee_order + $r->display_stock_order;
            $r->sum_total_stock_qty = $r->total_stock_qty + $r->display_stock_order;
            $r->expected_time = implode(', ', $expected_time_arr);
            //$inland_order_request_new_ary = json_decode($r['inland_order_request_new_ary'], true);
        }
        $paginate = $results;
        $group_ids = $results->pluck('g_id')->toArray();

        $groups = Group::query()->has('products')
            ->select('id', 'name')
            ->whereIn('id', $group_ids)->get();

        $results = $results->groupBy('g_id');

        $groups = $groups->map(function ($manu) use ($results) {
            $manu->products = @$results[$manu->id] ?? [];
            return $manu;
        });

        $result['datas'] = $groups;
        $result['paginate'] = $paginate;
        $result['year_stocks'] = $year_stocks;
        $result['count_year_stocks'] = count($year_stocks);
        return $this->responseSuccess($result);

    }

    public function getStockTranfer(Request $request)
    {
        $json = new stdClass();
        $json->success = true;
        $dataObj = (new StockTransferReportService())->getStockTranfer($request);
        $results = new LengthAwarePaginator($dataObj->forPage($request->current_page, $request->per_page)->values(), $dataObj->count(), $request->per_page, $request->current_page);
        $status = true;
        $json->data = $results;
        $json->status = $status;
        return Response::json($json);
    }

    public function getEmpStockTranfer(Request $request)
    {
        $json = new stdClass();
        $json->success = true;
        $dataObj = (new StockTransferReportService())->getEmpStockTranfer($request);
        $results = new LengthAwarePaginator($dataObj->forPage($request->current_page, $request->per_page)->values(), $dataObj->count(), $request->per_page, $request->current_page);
        $status = true;
        $json->data = $results;
        $json->status = $status;
        return Response::json($json);
    }

    public function getEmpTotalStock(Request $request)
    {
        $json = new stdClass();
        $json->success = true;
        $dataObj = (new StockTransferReportService())->getEmpTotalStock($request);
        $results = new LengthAwarePaginator($dataObj->forPage($request->current_page, $request->per_page)->values(), $dataObj->count(), $request->per_page, $request->current_page);
        $status = true;
        $json->data = $results;
        $json->status = $status;
        return Response::json($json);
    }

    public function getTotalStock(Request $request)
    {
        $json = new stdClass();
        $json->success = true;
        $dataObj = (new StockTransferReportService())->getTotalStock($request);
        $results = new LengthAwarePaginator($dataObj->forPage($request->current_page, $request->per_page)->values(), $dataObj->count(), $request->per_page, $request->current_page);
        $status = true;
        $json->data = $results;
        $json->status = $status;
        return Response::json($json);
    }

    public function printList(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo luân chuyển hàng hóa theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo luân chuyển hàng hóa theo công ty'),
        ];

        $year_stocks = [Carbon::now()->year];
        if ($request->year_stock) {
            foreach ($request->year_stock as $year) {
                $year_stocks[] = (int) $year;
            }
        }
        sort($year_stocks);

        $accounting_warehouse_ids = AccountingWarehouse::getByCompany(null, $request->company_id)->pluck('id')->toArray();
        $results = (new StockTransferReportService())->getData($request, $permissions, $accounting_warehouse_ids);
        $results = $results->limit(500)->get();
        if (!$request->brand_employee_id AND !$request->buy_employee_id) {
            // Lấy người phụ trách đại diện hang
           $assignBrandBallotBrands = AssignEmployeeBallot::query()->fromSub(function ($query) use ($request) {
               $query->from('assign_employee_ballots')
                       ->join('assign_employee_brands as aeb', 'aeb.assign_employee_ballot_id', '=', 'assign_employee_ballots.id')
                       ->join('assign_employee_manufactures as aem', 'aeb.id', '=', 'aem.assign_employee_brand_id')
                       ->where('assign_employee_ballots.status', AssignEmployeeBallot::DA_DUYET)
                       ->whereNotNull('aem.brand_employee_id')
                       ->select('assign_employee_ballots.department_in_charge_id', 'aem.brand_id', 'aem.manufactures_id', 'aem.brand_employee_id', 'aem.brand_employee_name');
           }, 'assign_brand')
               ->leftJoinSub(function ($q) {
                   $q->from('employees as e1')
                       ->leftJoin('employee_infos as ei', 'ei.id', '=', 'e1.employee_info_id')
                       ->select('e1.id', 'ei.fullname', 'ei.telephone');
               }, 'e1', function ($join) {
                   $join->on('assign_brand.brand_employee_id', '=', 'e1.id');
               })
               ->select('brand_id', 'manufactures_id', 'fullname', 'brand_employee_id')
               ->get()
               ->toArray();
       
           // Lấy người phụ trách mua hàng
           $assignBrandBuyBallotBrands = AssignEmployeeBallot::query()->fromSub(function ($query) use ($request) {
               $query->from('assign_employee_ballots')
                   ->join('assign_employee_brands as aeb', 'aeb.assign_employee_ballot_id', '=', 'assign_employee_ballots.id')
                   ->join('assign_employee_manufactures as aem', 'aeb.id', '=', 'aem.assign_employee_brand_id')
                   ->where('assign_employee_ballots.status', AssignEmployeeBallot::DA_DUYET)
                   ->whereNotNull('aem.buy_employee_id')
                   ->select('assign_employee_ballots.department_in_charge_id', 'aem.brand_id', 'aem.manufactures_id', 'aem.buy_employee_id', 'aem.buy_employee_name');
           }, 'assign_buy')
               ->leftJoinSub(function ($q) {
                   $q->from('employees as e1')
                       ->leftJoin('employee_infos as ei', 'ei.id', '=', 'e1.employee_info_id')
                       ->select('e1.id', 'ei.fullname', 'ei.telephone');
               }, 'e1', function ($join) {
                   $join->on('assign_buy.buy_employee_id', '=', 'e1.id');
               })
               ->select('brand_id', 'manufactures_id', 'fullname', 'buy_employee_id')
               ->get()
               ->toArray();
       }
        foreach ($results as $r) {
            if (!$request->brand_employee_id AND !$request->buy_employee_id) {
                $brand_id = $r->brand_id;
                $manufacture_id = $r->manufacture_id;
                $match1 = array_filter($assignBrandBallotBrands, function ($assignment) use ($brand_id, $manufacture_id) {
                    return $assignment['brand_id'] == $brand_id &&
                           $assignment['manufactures_id'] == $manufacture_id;
                });
                $match2 = array_filter($assignBrandBuyBallotBrands, function ($assignment) use ($brand_id, $manufacture_id) {
                    return $assignment['brand_id'] == $brand_id &&
                           $assignment['manufactures_id'] == $manufacture_id;
                });
                $r->brand_employee_id = ($match1) ? array_values($match1)[0]['brand_employee_id'] ?? '' : '';
                $r->brand_fullname =  ($match1) ?  array_values($match1)[0]['fullname'] ?? '' : '';
                $r->buy_employee_id = ($match2) ? array_values($match2)[0]['buy_employee_id'] ?? '' : '';
                $r->buy_fullname = ($match2) ? array_values($match2)[0]['fullname'] ?? '' : '';
            }
            foreach ($year_stocks as $year) {
                $r['export_qty_' . $year] = abs($r['export_qty_' . $year]);
            }
            $expected_time_arr = [];
            // Lấy ngày dự kiến về kho
            if ($r->request2_expected_time_ary) {
                $request2_expected_time_ary = json_decode($r['request2_expected_time_ary'], true);
                $expected_time_arr = $request2_expected_time_ary;
            }
            if ($r->expected_time_ary) {
                $expected_time_ary = json_decode($r['expected_time_ary'], true);
                $expected_time_arr = array_merge($expected_time_arr, $expected_time_ary);
            }
            if ($r->order_summary2_expected_time_ary) {
                $order_summary2_expected_time_ary = json_decode($r['order_summary2_expected_time_ary'], true);
                $expected_time_arr = array_merge($expected_time_arr, $order_summary2_expected_time_ary);
            }
            if ($r->inland_order_summary_new_expected_time_ary) {
                $inland_order_summary_new_expected_time_ary = json_decode($r['inland_order_summary_new_expected_time_ary'], true);
                $expected_time_arr = array_merge($expected_time_arr, $inland_order_summary_new_expected_time_ary);
            }
            $formatted_dates = [];
            foreach ($expected_time_arr as $date) {
                $formatted_date = date('d/m/Y', strtotime($date)); // Định dạng d/m/Y
                $formatted_dates[$formatted_date] = true; // Lưu vào mảng kết hợp để tránh trùng lặp
            }
            $expected_time_arr = array_keys($formatted_dates);
            $expected_time_arr = array_unique($expected_time_arr);
            usort($expected_time_arr, function($a, $b) {
                return DateTime::createFromFormat('d/m/Y', $a) <=> DateTime::createFromFormat('d/m/Y', $b);
            });
            
            $r->expected_time = implode(', ', $expected_time_arr);
            //$inland_order_request_new_ary = json_decode($r['inland_order_request_new_ary'], true);
        }
        $paginate = $results;
        $group_ids = $results->pluck('g_id')->toArray();

        $groups = Group::query()->has('products')
            ->select('id', 'name')
            ->whereIn('id', $group_ids)->get();

        $results = $results->groupBy('g_id');

        $groups = $groups->map(function ($manu) use ($results) {
            $manu->products = @$results[$manu->id] ?? [];
            return $manu;
        });

        $results['CHI_TIET'] = (new StockTransferReportService())->getTablePrint($groups, $year_stocks);
        $results['HEADER'] = Auth::user()->info->company->header;
        // $results['TU_NGAY'] = $request->date_from;
        // $results['DEN_NGAY'] = $request->date_to;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_LUAN_CHUYEN_HANG_HOA)->firstOrFail();
        $template = fillReport($template->template, $results);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo luân chuyển hàng hóa theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo luân chuyển hàng hóa theo công ty'),
        ];

        $year_stocks = [Carbon::now()->year];
        if ($request->year_stock) {
            foreach ($request->year_stock as $year) {
                $year_stocks[] = (int) $year;
            }
        }
        sort($year_stocks);

        $accounting_warehouse_ids = AccountingWarehouse::getByCompany(null, $request->company_id)->pluck('id')->toArray();
        $results = (new StockTransferReportService())->getData($request, $permissions, $accounting_warehouse_ids);
        if ($results->count() < 500) {
            $results = $results->get();
            if (!$request->brand_employee_id AND !$request->buy_employee_id) {
                // Lấy người phụ trách đại diện hang
               $assignBrandBallotBrands = AssignEmployeeBallot::query()->fromSub(function ($query) use ($request) {
                   $query->from('assign_employee_ballots')
                           ->join('assign_employee_brands as aeb', 'aeb.assign_employee_ballot_id', '=', 'assign_employee_ballots.id')
                           ->join('assign_employee_manufactures as aem', 'aeb.id', '=', 'aem.assign_employee_brand_id')
                           ->where('assign_employee_ballots.status', AssignEmployeeBallot::DA_DUYET)
                           ->whereNotNull('aem.brand_employee_id')
                           ->select('assign_employee_ballots.department_in_charge_id', 'aem.brand_id', 'aem.manufactures_id', 'aem.brand_employee_id', 'aem.brand_employee_name');
               }, 'assign_brand')
                   ->leftJoinSub(function ($q) {
                       $q->from('employees as e1')
                           ->leftJoin('employee_infos as ei', 'ei.id', '=', 'e1.employee_info_id')
                           ->select('e1.id', 'ei.fullname', 'ei.telephone');
                   }, 'e1', function ($join) {
                       $join->on('assign_brand.brand_employee_id', '=', 'e1.id');
                   })
                   ->select('brand_id', 'manufactures_id', 'fullname', 'brand_employee_id')
                   ->get()
                   ->toArray();
           
               // Lấy người phụ trách mua hàng
               $assignBrandBuyBallotBrands = AssignEmployeeBallot::query()->fromSub(function ($query) use ($request) {
                   $query->from('assign_employee_ballots')
                       ->join('assign_employee_brands as aeb', 'aeb.assign_employee_ballot_id', '=', 'assign_employee_ballots.id')
                       ->join('assign_employee_manufactures as aem', 'aeb.id', '=', 'aem.assign_employee_brand_id')
                       ->where('assign_employee_ballots.status', AssignEmployeeBallot::DA_DUYET)
                       ->whereNotNull('aem.buy_employee_id')
                       ->select('assign_employee_ballots.department_in_charge_id', 'aem.brand_id', 'aem.manufactures_id', 'aem.buy_employee_id', 'aem.buy_employee_name');
               }, 'assign_buy')
                   ->leftJoinSub(function ($q) {
                       $q->from('employees as e1')
                           ->leftJoin('employee_infos as ei', 'ei.id', '=', 'e1.employee_info_id')
                           ->select('e1.id', 'ei.fullname', 'ei.telephone');
                   }, 'e1', function ($join) {
                       $join->on('assign_buy.buy_employee_id', '=', 'e1.id');
                   })
                   ->select('brand_id', 'manufactures_id', 'fullname', 'buy_employee_id')
                   ->get()
                   ->toArray();
           }
            foreach ($results as $r) {
                if (!$request->brand_employee_id AND !$request->buy_employee_id) {
                    $brand_id = $r->brand_id;
                    $manufacture_id = $r->manufacture_id;
                    $match1 = array_filter($assignBrandBallotBrands, function ($assignment) use ($brand_id, $manufacture_id) {
                        return $assignment['brand_id'] == $brand_id &&
                               $assignment['manufactures_id'] == $manufacture_id;
                    });
                    $match2 = array_filter($assignBrandBuyBallotBrands, function ($assignment) use ($brand_id, $manufacture_id) {
                        return $assignment['brand_id'] == $brand_id &&
                               $assignment['manufactures_id'] == $manufacture_id;
                    });
                    $r->brand_employee_id = ($match1) ? array_values($match1)[0]['brand_employee_id'] ?? '' : '';
                    $r->brand_fullname =  ($match1) ?  array_values($match1)[0]['fullname'] ?? '' : '';
                    $r->buy_employee_id = ($match2) ? array_values($match2)[0]['buy_employee_id'] ?? '' : '';
                    $r->buy_fullname = ($match2) ? array_values($match2)[0]['fullname'] ?? '' : '';
                }
                foreach ($year_stocks as $year) {
                    $r['export_qty_' . $year] = abs($r['export_qty_' . $year]);
                }
                $expected_time_arr = [];
                // Lấy ngày dự kiến về kho
                if ($r->request2_expected_time_ary) {
                    $request2_expected_time_ary = json_decode($r['request2_expected_time_ary'], true);
                    $expected_time_arr = $request2_expected_time_ary;
                }
                if ($r->expected_time_ary) {
                    $expected_time_ary = json_decode($r['expected_time_ary'], true);
                    $expected_time_arr = array_merge($expected_time_arr, $expected_time_ary);
                }
                if ($r->order_summary2_expected_time_ary) {
                    $order_summary2_expected_time_ary = json_decode($r['order_summary2_expected_time_ary'], true);
                    $expected_time_arr = array_merge($expected_time_arr, $order_summary2_expected_time_ary);
                }
                if ($r->inland_order_summary_new_expected_time_ary) {
                    $inland_order_summary_new_expected_time_ary = json_decode($r['inland_order_summary_new_expected_time_ary'], true);
                    $expected_time_arr = array_merge($expected_time_arr, $inland_order_summary_new_expected_time_ary);
                }
                $formatted_dates = [];
                foreach ($expected_time_arr as $date) {
                    $formatted_date = date('d/m/Y', strtotime($date)); // Định dạng d/m/Y
                    $formatted_dates[$formatted_date] = true; // Lưu vào mảng kết hợp để tránh trùng lặp
                }
                $expected_time_arr = array_keys($formatted_dates);
                $expected_time_arr = array_unique($expected_time_arr);
                usort($expected_time_arr, function($a, $b) {
                    return DateTime::createFromFormat('d/m/Y', $a) <=> DateTime::createFromFormat('d/m/Y', $b);
                });
                
                $r->expected_time = implode(', ', $expected_time_arr);
                //$inland_order_request_new_ary = json_decode($r['inland_order_request_new_ary'], true);
            }
            $group_ids = $results->pluck('g_id')->toArray();
    
            $groups = Group::query()->has('products')
                ->select('id', 'name')
                ->whereIn('id', $group_ids)->get();
    
            $results = $results->groupBy('g_id');
    
            $groups = $groups->map(function ($manu) use ($results) {
                $manu->products = @$results[$manu->id] ?? [];
                return $manu;
            });
    
            $results['CHI_TIET'] = (new StockTransferReportService())->getTablePrint($groups, $year_stocks);
            $results['HEADER'] = Auth::user()->info->company->header;
            $results['COLSPAN'] = 5;
            $results['WIDTH'] = 930;
    
            return (new StockTransferReportServiceExcel())
                ->forData($results)
                ->download('bao_cao_luan_chuyen_hang_hoa.xlsx');
        } else {
            $user = auth()->user();
            StockTransferReportMailJob::dispatch($user, $request, $permissions, $accounting_warehouse_ids);
            $message = array(
                "message" => "Danh sách hàng sẽ được gửi về mail sau ít phút!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        }

    }

    public function print(Request $request) {
        $dataObj = (new StockTransferReportService())->getStockTranfer($request);
        $results['CHI_TIET'] = (new StockTransferReportService())->getTableArrivedPrint($dataObj);
        $results['HEADER'] = Auth::user()->info->company->header;
        // $results['TU_NGAY'] = $request->date_from;
        // $results['DEN_NGAY'] = $request->date_to;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_HANG_DANG_VE)->firstOrFail();
        $template = fillReport($template->template, $results);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function export(Request $request) {
        $dataObj = (new StockTransferReportService())->getStockTranfer($request);
        $results['CHI_TIET'] = (new StockTransferReportService())->getTableArrivedPrint($dataObj);
        $results['HEADER'] = Auth::user()->info->company->header;
        $results['COLSPAN'] = 5;
        $results['WIDTH'] = 930;

        return (new ProductArrivingExcel())
            ->forData($results)
            ->download('bao_cao_hang_dang_ve.xlsx');
    }


    public function printEmp(Request $request) {
        $dataObj = (new StockTransferReportService())->getEmpStockTranfer($request);
        $results['CHI_TIET'] = (new StockTransferReportService())->getTableArrivedPrint($dataObj);
        $results['HEADER'] = Auth::user()->info->company->header;
        // $results['TU_NGAY'] = $request->date_from;
        // $results['DEN_NGAY'] = $request->date_to;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_HANG_DANG_VE)->firstOrFail();
        $template = fillReport($template->template, $results);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportEmp(Request $request) {
        $dataObj = (new StockTransferReportService())->getEmpStockTranfer($request);
        $results['CHI_TIET'] = (new StockTransferReportService())->getTableArrivedPrint($dataObj);
        $results['HEADER'] = Auth::user()->info->company->header;
        $results['COLSPAN'] = 5;
        $results['WIDTH'] = 930;

        return (new ProductArrivingExcel())
            ->forData($results)
            ->download('bao_cao_hang_dang_ve.xlsx');
    }

    public function printEmpTotalStock(Request $request) {
        $dataObj = (new StockTransferReportService())->getEmpTotalStock($request);
        $results['CHI_TIET'] = (new StockTransferReportService())->getTableTotalStockArrivedPrint($dataObj);
        $results['HEADER'] = Auth::user()->info->company->header;
        // $results['TU_NGAY'] = $request->date_from;
        // $results['DEN_NGAY'] = $request->date_to;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_HANG_DA_DAT)->firstOrFail();
        $template = fillReport($template->template, $results);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportEmpTotalStock(Request $request) {
        $dataObj = (new StockTransferReportService())->getEmpTotalStock($request);
        $results['CHI_TIET'] = (new StockTransferReportService())->getTableTotalStockArrivedPrint($dataObj);
        $results['HEADER'] = Auth::user()->info->company->header;
        $results['COLSPAN'] = 5;
        $results['WIDTH'] = 930;

        return (new ProductOrderedExcel())
            ->forData($results)
            ->download('bao_cao_hang_da_dat.xlsx');
    }

    public function printTotalStock(Request $request) {
        $dataObj = (new StockTransferReportService())->getTotalStock($request);
        $results['CHI_TIET'] = (new StockTransferReportService())->getTableTotalStockArrivedPrint($dataObj);
        $results['HEADER'] = Auth::user()->info->company->header;
        // $results['TU_NGAY'] = $request->date_from;
        // $results['DEN_NGAY'] = $request->date_to;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_HANG_DA_DAT)->firstOrFail();
        $template = fillReport($template->template, $results);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportTotalStock(Request $request) {
        $dataObj = (new StockTransferReportService())->getTotalStock($request);
        $results['CHI_TIET'] = (new StockTransferReportService())->getTableTotalStockArrivedPrint($dataObj);
        $results['HEADER'] = Auth::user()->info->company->header;
        $results['COLSPAN'] = 5;
        $results['WIDTH'] = 930;

        return (new ProductOrderedExcel())
            ->forData($results)
            ->download('bao_cao_hang_da_dat.xlsx');
    }

}
