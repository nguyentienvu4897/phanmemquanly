<?php

namespace App\Http\Controllers\Warehouse;

use App\CustomClasses\Report;
use App\Employee;
use App\ExcelExports\AccountingChangeSummaryExcel;
use App\ExcelExports\AccountingChangeSummaryReportExcel;
use App\ExcelExports\AccountingMultiWarehouseReport;
use App\ExcelExports\AccountingStockCardProductExport;
use App\ExcelExports\AccountingWarehouseProductExcel;
use App\ExcelExports\AccountingWarehouseReport;
use App\ExcelExports\ArrivingReport;
use App\ExcelExports\GeneralProductExcel;
use App\ExcelExports\InventoryByLocationReport;
use App\ExcelExports\LiquidationReport;
use App\ExcelExports\MultiWarehouseReport;
use App\ExcelExports\PositionInventoryReportList;
use App\ExcelExports\SelfInventoryReportExcel;
use App\ExcelExports\StockCardDetail;
use App\ExcelExports\StockCardDetailExcel;
use App\ExcelExports\StockCardExcel;
use App\ExcelExports\StockLocationProductExcel;
use App\ExcelExports\StockWareshouseCompaniesProductExcel;
use App\ExcelExports\StockWareshouseProductExcel;
use App\ExcelExports\WarehouseReport;
use App\ExcelExports\WarehouseSaleReport;
use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Jobs\AccountingChangeSummaryReportMailJob;
use App\Jobs\AccountingMultiWarehouseReportMailJob;
use App\Jobs\AccountingWarehouseProductMailJob;
use App\Jobs\ArrivingReportMailJob;
use App\Jobs\ChangeSummaryReportMailJob;
use App\Jobs\GeneralProductMailJob;
use App\Jobs\InventoryByLocationMailJob;
use App\Jobs\MultiWarehouseMailJob;
use App\Jobs\StockCardDetailMailJob;
use App\Jobs\StockLocationProductMailJob;
use App\Jobs\StockWareshouseCompaniesProductMailJob;
use App\Jobs\StockWareshouseProductMailJob;
use App\Mail\InventoryByLocationMail;
use App\Mail\StockWareshouseCompaniesProductMail;
use App\Model\Common\Company;
use App\Model\Common\Department;
use App\Model\Common\ReportTemplate;
use App\Model\Product\Barcode;
use App\Model\Product\Brand;
use App\Model\Product\Chapter;
use App\Model\Product\Group;
use App\Model\Product\JobCluster;
use App\Model\Product\JobGroup;
use App\Model\Product\Manufacture;
use App\Model\Product\Origin;
use App\Model\Product\ProductGroupClassify;
use App\Model\Product\ProductModel;
use App\Model\Product\Scope;
use App\Model\Sale\Customer;
use App\Model\Sale\Supplier;
use App\Model\Warehouse\AccountingStockLog;
use App\Model\Warehouse\AccountingWarehouse;
use App\Model\Warehouse\HoldDetail;
use App\Model\Warehouse\HoldDetailLog;
use App\Model\Warehouse\House;
use App\Model\Warehouse\Position;
use App\Model\Warehouse\PositionTransferDetail;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\ProductImportRequest;
use App\Model\Warehouse\Row;
use App\Model\Warehouse\SelfInventory;
use App\Model\Warehouse\Space;
use App\Model\Warehouse\Stock;
use App\Model\Warehouse\StockOfCompany;
use App\Model\Warehouse\StockPosition;
use App\Model\Warehouse\StockPositionDetail;
use App\Model\Warehouse\StockPositionDetailLog;
use App\Model\Warehouse\StockPositionLog;
use App\Model\Warehouse\StockPositionOfCompany;
use App\Model\Warehouse\Warehouse;
use App\Model\Warehouse\WarehouseExport;
use App\Model\Warehouse\WarehouseExportRequest;
use App\Model\Warehouse\WarehouseImport;
use App\Model\Warehouse\WarehouseImportLot;
use App\Model\Warehouse\WarehouseImportRequest;
use App\Product;
use App\Services\Warehouse\WarehouseReportService;
use Auth;
use Carbon\Carbon;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth as FacadesAuth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Excel;
use Rap2hpoutre\FastExcel\FastExcel;
use Response;
use stdClass;
use Validator;

class WarehouseReportsController extends Controller
{
    use ResponseTrait;

    public function warehouseReport(Request $request)
    {
        $companies = Company::getForSelect();

        return view('warehouse.warehouse_reports.warehouse_report', compact(['companies']));
    }

    public function warehouseReportSearchData(Request $request)
    {
        $json = new stdClass();
        $json->success = true;
        $json->draw = $request->draw;

        $result = Product::warehouseReportSearchData($request);
        $result = $result->paginate($request->per_page, '', 'page', $request->current_page);
        $json->data = $result;
        return Response::json($json);
    }

    // Xuất excel Báo cáo tồn kho
    public function exportWarehouseReportExcel(Request $request)
    {
        if (! auth()->user()->can('Xuất excel báo cáo tồn kho')) {
            return view('not_found');
        }

        $data = Product::warehouseReportSearchData($request)->get();
        $dataExcel = [];
        $dataExcel['HANG_HOA'] = $data;
        $filter = [
            'to_date' => $request->to_date,
            'product_name' => $request->product_name,
            'product_code' => $request->product_code,
            'model' => $request->model,
            'warehouses' => [],
            'brand' => '',
            'group' => '',
            'supplier' => '',
            'product_type' => '',
        ];
        if (!empty($request->filter) && isset($request->filter['warehouses'])) {
            $filter['warehouses'] = WareHouse::whereIn('id', $request->filter['warehouses'])->pluck('name')->toArray();
        }
        if (!empty($request->brand_id)) {
            $filter['brand'] = Brand::findOrFail($request->brand_id)->name;
        }
        if (!empty($request->group_id)) {
            $filter['group'] = Group::findOrFail($request->group_id)->name;
        }
        if (!empty($request->supplier_id)) {
            $filter['supplier'] = Supplier::findOrFail($request->supplier_id)->fullname;
        }
        if (!empty($request->product_type)) {
            $filter['product_type'] = Product::PRODUCT_TYPES[$request->product_type];
        }
        return (new WarehouseReport)
            ->forData($dataExcel, $filter)
            ->download('Bao_cao_ton_kho.xlsx');
    }

    // In báo cáo tồn kho
    public function printWarehouseReport(Request $request)
    {
        $data = Product::warehouseReportSearchData($request)->get();
        $filter = [
            'to_date' => $request->to_date,
            'product_name' => $request->product_name,
            'product_code' => $request->product_code,
            'model' => $request->model,
            'warehouses' => [],
            'brands' => [],
            'group' => '',
            'supplier' => '',
            'product_type' => '',
        ];

        if (!empty($request->filter) && isset($request->filter['warehouses'])) {
            $filter['warehouses'] = WareHouse::whereIn('id', $request->filter['warehouses'])->pluck('name')->toArray();
        }

        if (!empty($request->brand_ids)) {
            $filter['brands'] = Brand::whereIn('id', $request->brand_ids)->pluck('name')->toArray();
        }

        if (!empty($request->group_id)) {
            $filter['group'] = Group::findOrFail($request->group_id)->name;
        }
        if (!empty($request->supplier_id)) {
            $filter['supplier'] = Supplier::findOrFail($request->supplier_id)->fullname;
        }
        if (!empty($request->product_type)) {
            $filter['product_type'] = Product::PRODUCT_TYPES[$request->product_type];
        }

        $result = WarehouseReportService::printWarehouseReport($data, $filter);
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_TON_KHO)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print', compact('template'));
    }

    public function changeSummaryReport(Request $request)
    {
        if (!(auth()->user()->can('Xem báo cáo tồn kho theo tổng công ty') || auth()->user()->can('Xem báo cáo tồn kho theo công ty') ||  auth()->user()->can('Xem báo cáo tồn kho theo kho'))) {
            return view('not_found');
        }

        if (auth()->user()->can('Xem báo cáo tồn kho theo tổng công ty')) {
            $companies = Company::getForSelectUsers();
        } else {
            $companies = Company::getForSelectUsers(auth()->user()->info->company_id);
        }
        $all_warehouses = Warehouse::getForSelectCompanies();
        $warehouseId = [];
        $acc_warehouses = [];
        foreach ($all_warehouses as $w) {
            $warehouseId[] = $w->id;
        }
        if ($warehouseId) {
            $accounting_warehouses = AccountingWarehouse::getByWarehouseCompany($warehouseId);
            $grouped = $accounting_warehouses ? collect($accounting_warehouses->toArray())->groupBy(['id', 'code']) : [];
            foreach ($grouped as $group) {
                $warehouseIds = [];
                foreach ($group as $item) {
                    $acc_warehouses[] = [
                        'warehouse_id' => $item->pluck('warehouse_id')->unique()->values()->toArray(),
                        'code' => $item[0]['code'],
                        'id' => $item[0]['id'],
                    ];
                }
            }
        }

        $warehouses = Warehouse::select(['id', 'name', 'code'])->get();
        $houses = House::select(['id', 'name', 'code', 'warehouse_id'])->get();
        $rows = Row::select(['id', 'name', 'code', 'house_id'])->get();
        $spaces = Space::select(['id', 'name', 'code', 'row_id'])->get();
        $positions = Position::select(['id', 'name', 'code', 'warehouse_id', 'space_id'])->get();
        $from_date = Carbon::now()->format('01/01/Y');
        $to_date = Carbon::now()->format('d/m/Y');
        return view('warehouse.warehouse_reports.change_summary_report',
            compact(['warehouses', 'houses', 'rows', 'spaces', 'positions', 'companies', 'all_warehouses', 'acc_warehouses', 'from_date', 'to_date']));
    }

    public function changeSummaryReportSearchData(Request $request)
    {
        $json = new stdClass();
        $json->success = true;
        $json->draw = $request->draw;
        $result = Product::changeSummaryReportSearchData($request);
        $result = $result->paginate($request->per_page, '', 'page', $request->current_page);
        $json->data = $result;
        return Response::json($json);
    }

     /**
     * in báo cáo tổng hợp xuất nhập tồn [kho]
     */
    public function printChangeSummaryReport(Request $request)
    {
        $result = Product::changeSummaryReportSearchData($request)->get();

        $result = WarehouseReportService::printChangeSummaryReport($result);
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_TONG_HOP_XUAT_NHAP_TON_KE_TOAN)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    /**
     * xuất báo cáo tổng hợp xuất nhập tồn
     */
    public function exportChangeSummaryReport(Request $request)
    {
        $result = Product::changeSummaryReportSearchData($request);
        $count = $result->get()->count();
        $filter = $request->all();
        $user = auth()->user();
        if ($count <= 7000) {
            if ($filter['template_id'] == 1) {
                $data['CHI_TIET'] = WarehouseReportService::getTableChangeSummary4Excel($result->get());
            } else {
                $data['CHI_TIET'] = WarehouseReportService::getTableChangeSummary4BasicExcel($result->get());
            }

            return (new AccountingChangeSummaryExcel())
                ->forData($data, $count, $filter, $user)
                ->download('bao_cao_tong_hop_xuat_nhap_ton_kho.xlsx');
        } else {
            ChangeSummaryReportMailJob::dispatch($user, $request, $count);
            $message = array(
                "message" => "Báo cáo tổng hợp xuất nhập tồn sẽ gửi về mail sau ít phút!",
                "alert-type" => "success"
            );

            return redirect()->back()->with($message);
        }
    }

    public function holdDetail() {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo hàng gửi theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo hàng gửi theo công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo hàng gửi theo phòng ban'),
        ];
        return view ('warehouse.warehouse_reports.hold_details.hold_detail', compact(['permissions']));
    }

    public function holdDetailSearchData (Request $request) {
        $data = HoldDetail::holdDetailSearchData($request);
        $result = HoldDetail::render($data);
        $paginate = new LengthAwarePaginator($result->forPage($request->current_page, $request->per_page)->values()->all(), $result->count(), $request->per_page, $request->current_page);
        return $this->responseSuccess($paginate);

    }

    public function holdDetailPrint (Request $request) {
        $request->date_from = \DateTime::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
        $request->date_to = \DateTime::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');
        $data = HoldDetail::holdDetailSearchData($request);
        $arr_data = HoldDetail::render($data);
        $result['CHI_TIET'] = HoldDetail::printListData($arr_data);
        $result['NGAY'] = Carbon::now()->format('d');
        $result['THANG'] = Carbon::now()->format('m');
        $result['NAM'] = Carbon::now()->format('Y');
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_HANG_GUI)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function holdDetailExport(Request $request) {
        $request->date_from = \DateTime::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
        $request->date_to = \DateTime::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');
        $data = HoldDetail::holdDetailSearchData($request);
        $arr_data = HoldDetail::render($data);
        $result['CHI_TIET'] = HoldDetail::printListData($arr_data);
        $result['TITLE'] = 'Báo cáo hàng gửi';
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['COLSPAN'] = 7;

        return (new PositionInventoryReportList())
            ->forData($result)
            ->download('bao_cao_hang_gui.xlsx');
    }

    public function holdDetailLogSearchData (Request $request) {
        if (!$request->customer_id || !$request->employee_id || !$request->product_id) {
            return $this->responseErrors('Không đủ thông tin!');
        }

        $result = HoldDetailLog::getDetailLog($request);
        $total = HoldDetailLog::summary($result);
        $paginate = new LengthAwarePaginator($result->forPage($request->current_page, $request->per_page)->values()->all(), $result->count(), $request->per_page, $request->current_page);
        return $this->responseSuccess(['data' => $paginate, 'total' => $total]);
    }

    public function holdDetailPrintLog(Request $request) {
        if (!$request->customer_id || !$request->employee_id || !$request->product_id) {
            return $this->responseErrors('Không đủ thông tin!');
        }

        $result = HoldDetailLog::getDetailLog($request);
        $total = HoldDetailLog::summary($result);
        $result['CHI_TIET'] = HoldDetail::printListDataDetailLog($result, $total, $request);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['NHAN_VIEN'] = $request->employee ?? '';
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_HANG_GUI_CHI_TIET_NHAN_VIEN)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function stockCompanies(Request $request)
    {

        $companies = Company::getForSelectUsers();
        $all_warehouses = Warehouse::from('warehouses as w')
            ->join('accounting_warehouses as aw', 'aw.warehouse_id', '=', 'w.id')
            ->select('w.id', 'w.code', 'aw.company_id', 'w.name')
            ->where('w.status', 1)
            ->groupBy(['w.id', 'aw.company_id'])
            ->get();
        $warehouseId = [];
        $acc_warehouses = [];
        foreach ($all_warehouses as $w) {
            $warehouseId[] = $w->id;
        }
        $from_date = Carbon::now()->format('01/01/Y');
        $to_date = Carbon::now()->format('d/m/Y');
        return view('warehouse.warehouse_reports.stock_companies_product', compact(['companies', 'all_warehouses', 'acc_warehouses', 'from_date', 'to_date']));
    }

    public function stockCompaniesSearchData(Request $request)
    {
        ini_set('memory_limit', '256M');
        $json = new stdClass();
        $json->success = true;
        $json->draw = $request->draw;
        $companies = Company::find($request->user_company_id);
        $promo_warehouse_ids = $companies->promo_warehouse_ids;
        $acc_com_warehouses = AccountingWarehouse::whereIn('warehouse_id', $request->filter['warehouses'])->where('company_id', $request->user_company_id)->pluck('id', 'name')->toArray();
        foreach ($promo_warehouse_ids as $k => $w) {
            if (!in_array($w, $acc_com_warehouses)) {
                unset($promo_warehouse_ids[$k]);
            }
        }
        $results = Product::stockCompaniesSearchData($request, $promo_warehouse_ids, $acc_com_warehouses);
        $summary = collect($results->get()->toArray());
        $summary_ary = [];
        $summary_ary['sum_stock_total'] = $summary->sum('warehouse_stock_total');
        $summary_ary['sum_stock_total_km'] = $summary->sum('warehouse_km_stock_total');
        $summary_ary['sum_stock_hold'] = $summary->sum('warehouse_hold_total');
        $summary_ary['sum_total_prepick'] = $summary->sum('total_prepick');
        $summary_ary['sum_wer_total'] = $summary->sum('wer_total') ?? 0;
        $summary_ary['sum_wer_km_total'] = $summary->sum('wer_km_total') ?? 0;
        $summary_ary['sum_wer_sale_total'] = $summary_ary['sum_wer_total'] - $summary_ary['sum_wer_km_total'];
        $summary_ary['summary_stock_sale'] = $summary->sum('stock_can_sale') ?? 0;
        $summary_ary['summary_stock_km_export'] = $summary->sum('stock_can_export') ?? 0;
        $summary_ary['summary_display_employee_order'] = $summary->sum('display_employee_order') ?? 0;
        $summary_ary['summary_display_stock_order'] = $summary->sum('display_stock_order') ?? 0;
        foreach($request->filter['warehouses'] ?? [] as $acc) {
            $summary_ary['sum_warehouse_' . $acc] = $summary->sum('warehouse_' . $acc) ?? 0;
            $summary_ary['sum_warehouse_km_' . $acc] = $summary->sum('warehouse_km_' . $acc) ?? 0;
            $summary_ary['sum_hold_detail_' . $acc] = $summary->sum('hold_detail_' . $acc) ?? 0;
            $summary_ary['sum_wer_sale_' . $acc] = $summary->sum('wer_sale_' . $acc) ?? 0;
            $summary_ary['sum_wer_km_' . $acc] = $summary->sum('wer_km_' . $acc) ?? 0;
        }
        $results = $results->paginate($request->per_page, '', 'page', $request->current_page);
        $status = true;
        $json->data = $results;
        $json->summary = $summary_ary;
        $json->status = $status;
        return Response::json($json);
    }

    public function stockCompaniesExport(Request $request)
    {
        $filter = $request->all();
        $companies = Company::find($request->user_company_id);
        $promo_warehouse_ids = $companies->promo_warehouse_ids;
        $acc_com_warehouses = AccountingWarehouse::whereIn('warehouse_id', $request->filter['warehouses'])->where('company_id', $request->user_company_id)->pluck('id', 'name')->toArray();
        foreach ($promo_warehouse_ids as $k => $w) {
            if (!in_array($w, $acc_com_warehouses)) {
                unset($promo_warehouse_ids[$k]);
            }
        }
        $results = Product::stockCompaniesSearchData($request, $promo_warehouse_ids, $acc_com_warehouses);
        $user = auth()->user();
        if ($results->count() < 200) {
            $data = $results->get();
            $summary = collect($results->get()->toArray());
            $summary_ary = [];
            $summary_ary['sum_stock_total'] = $summary->sum('warehouse_stock_total');
            $summary_ary['sum_stock_total_km'] = $summary->sum('warehouse_km_stock_total');
            $summary_ary['sum_stock_hold'] = $summary->sum('warehouse_hold_total');
            $summary_ary['sum_total_prepick'] = $summary->sum('total_prepick');
            $summary_ary['sum_wer_total'] = $summary->sum('wer_total') ?? 0;
            $summary_ary['sum_wer_km_total'] = $summary->sum('wer_km_total') ?? 0;
            $summary_ary['sum_wer_sale_total'] = $summary_ary['sum_wer_total'] - $summary_ary['sum_wer_km_total'];
            $summary_ary['summary_stock_sale'] = $summary->sum('stock_can_sale') ?? 0;
            $summary_ary['summary_stock_km_export'] = $summary->sum('stock_can_export') ?? 0;
            foreach($request->filter['warehouses'] ?? [] as $acc) {
                $summary_ary['sum_warehouse_' . $acc] = $summary->sum('warehouse_' . $acc) ?? 0;
                $summary_ary['sum_warehouse_km_' . $acc] = $summary->sum('warehouse_km_' . $acc) ?? 0;
                $summary_ary['sum_hold_detail_' . $acc] = $summary->sum('hold_detail_' . $acc) ?? 0;
                $summary_ary['sum_wer_sale_' . $acc] = $summary->sum('wer_sale_' . $acc) ?? 0;
                $summary_ary['sum_wer_km_' . $acc] = $summary->sum('wer_km_' . $acc) ?? 0;
            }
            return (new StockWareshouseCompaniesProductExcel)
                ->forData($data, $filter, $summary_ary, $user)
                ->download('bao_cao_tra_cuu_ton_kho_theo_cong_ty.xlsx');
        } else {
            $userIsBoss = $user->isRole('Tổng giám đốc');
            StockWareshouseCompaniesProductMailJob::dispatch($user, $request, $userIsBoss);
            $message = array(
                "message" => "Tra cứu tồn kho theo công ty sẽ gửi về mail của bạn trong ít phút!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        }
    }

    public function stockCard(Request $request)
    {
        $groupClassify = ProductGroupClassify::select([
            'scope_id',
            'chapter_id',
            'job_group_id',
            'job_cluster_id',
            'group_id'
        ])->get();
        $scopes = Scope::where('status', 1)->select(['id', 'name'])->get();
        $chapters = Chapter::where('status', 1)->select(['id', 'name', 'scope_id'])->get();
        $job_groups = JobGroup::where('status', 1)->select(['id', 'name', 'chapter_id'])->get();
        $clusters = JobCluster::where('status', 1)->select(['id', 'name', 'group_id'])->get();
        $models = ProductModel::where('status', 1)->select(['id', 'name'])->orderBy('name', 'desc')->get();
        $brands = Brand::where('status', 1)->select(['id', 'name'])->orderBy('created_at', 'desc')->get();
        $manufactures = Manufacture::where('status', 1)->select(['id', 'name'])->orderBy('created_at', 'desc')->get();
        $origins = Origin::where('status', 1)->select(['id', 'name'])->orderBy('created_at', 'desc')->get();
        $groups = Group::where('status', 1)->select(['id', 'name'])->orderBy('created_at', 'desc')->get();
        $barcodes = Barcode::where('status', 1)->select(['id', 'name', 'manufacture_id'])->get();

        $from_date = Carbon::now()->format('01/01/Y');
        $to_date = Carbon::now()->format('d/m/Y');

        if (auth()->user()->can('Xem báo cáo tồn kho theo tổng công ty')) {
            $companies = Company::getForSelectUsers();
        } else {
            $companies = Company::getForSelectUsers(auth()->user()->info->company_id);
        }

        $all_warehouses = Warehouse::getForSelectCompanies();

        $acc_warehouses = [];
        foreach ($all_warehouses as $w) {
            $warehouseId[] = $w->id;
        }
        if ($warehouseId) {
            $acc_warehouses = AccountingWarehouse::getByWarehouseCompany($warehouseId);
        }


        return view('warehouse.warehouse_reports.stock_card', compact([
            'brands',
            'manufactures',
            'origins',
            'groups',
            'groupClassify',
            'models',
            'scopes',
            'chapters',
            'job_groups',
            'clusters',
            'barcodes',
            'from_date',
            'to_date',
            'companies',
            'acc_warehouses'
        ]));
    }


    public function stockCardSearchData(Request $request)
    {
        $json = new stdClass();
        if (empty($request->product_id)) {
            $json->success = false;
            $json->message = "Chưa chọn hàng hóa";
            return Response::json($json);
        }
        $json->success = true;
        $json->draw = $request->draw;
        $data = Product::stockCardSearchData($request);
        $groupMap = $data['details'];
        // dd($data);
        foreach ($data['details']->groupBy('license_id') as $key => $item) {
                foreach ($groupMap as $group) {
                    if(@$key && $group->license_id == $key) {
                        $arr = collect();
                        $change = 0;
                        $isExport = true;
                        foreach ($item as $i) {
                           $change += ($i->change);
                           $lot_number = $i->lot_number;
                           if($i->import_lot_id) {
                                $lot_number = WarehouseImportLot::query()->find($i->import_lot_id)->lot_number;
                           }

                           if($i->change < 0) {
                               $isExport = false;
                           }

                            $arr[] = [
                                'change' => ($i->change),
                                'qty_before' => ($i->qty_before),
                                'position_code' => $i->position_code,
                                'lot_number' => $lot_number
                            ];
                        }

                        if(! $isExport) {
                            $group['total_export'] = $change;
                        } else {
                            $group['total_import'] = $change;
                        }

                        $group['detailLots'] = $arr;
                    } elseif(! $group->license_id) {
                        $isExport = true;
                        if($group->change < 0) {
                            $isExport = false;
                        }
                        $arr = collect();
                        $arr[] = [
                            'change' => ($group->change),
                            'qty_before' => ($group->qty_before),
                            'position_code' => $group->position_code,
                            'lot_number' => $group->lot_number,
                        ];

                        if(! $isExport) {
                            $group['total_export'] = ($group->change);
                        } else {
                            $group['total_import'] = ($group->change);
                        }

                        $group['detailLots'] = $arr;
                    }
            }
        }

        $group = $groupMap->groupBy('license_id');
        // dd($group->toArray());
        foreach ($group as $g) {
            if($g->count() > 1 && $g[0]->license_id) {
                $g->splice(1);
            }
        }

        $group = $group->flatten();

        $group = $group->map(function ($g) {
            if(@$g['detailLots']) {
                $g->rowspan = $g['detailLots']->count() + 2;
                $g->total_qty = abs($g->detailLots->sum('change'));
                $g->total_change = abs($g->detailLots->sum('change'));
            }
            return $g;
        });


        $json->data = $data['data'];
        $json->details = $group->values();

        return Response::json($json);
    }

    public function stockCardDetail(Request $request)
    {
        if (!(auth()->user()->can('Xem báo cáo tồn kho theo tổng công ty') || auth()->user()->can('Xem báo cáo tồn kho theo công ty') ||  auth()->user()->can('Xem báo cáo tồn kho theo kho'))) {
            return view('not_found');
        }

        if (auth()->user()->can('Xem báo cáo tồn kho theo tổng công ty')) {
            $companies = Company::getForSelectUsers();
        } else {
            $companies = Company::getForSelectUsers(auth()->user()->info->company_id);
        }
        $all_warehouses = Warehouse::getForSelectCompanies();
        $warehouseId = [];
        $acc_warehouses = [];
        foreach ($all_warehouses as $w) {
            $warehouseId[] = $w->id;
        }
        if ($warehouseId) {
            $acc_warehouses = AccountingWarehouse::getByWarehouseCompany($warehouseId);
        }
        $from_date = Carbon::now()->format('01/01/Y');
        $to_date = Carbon::now()->format('d/m/Y');
        return view('warehouse.warehouse_reports.stock_card_detail', compact(['companies', 'all_warehouses', 'acc_warehouses', 'from_date', 'to_date']));
    }

    public function warehouseReportDetailSearchData(Request $request)
    {
        $json = new stdClass();
        $json->success = true;
        $json->draw = $request->draw;
        $results = Product::warehouseReportDetailSearchData($request, true);
        if (!$results) {
            $json->success = false;
        }
        $json->data = $results;
        return Response::json($json);
    }

    public function printStockCardDetailReport(Request $request)
    {
        if (!(auth()->user()->can('Xem báo cáo tồn kho theo tổng công ty') || auth()->user()->can('Xem báo cáo tồn kho theo công ty') ||  auth()->user()->can('Xem báo cáo tồn kho theo kho'))) {
            return view('not_found');
        }
        $input = $request->all();
        $data = Product::warehouseReportDetailSearchData($request);
        $result = WarehouseReportService::printStockCardDetailReport($data, $input);
        $template = ReportTemplate::query()->findOrFail(ReportTemplate::BAO_CAO_TON_KHO_CHI_TIET_MAT_HANG);
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    // xuất excel báo cáo tồn theo kho
    public function exportStockCardDetailReport(Request $request)
    {
        if (!(auth()->user()->can('Xem báo cáo tồn kho theo tổng công ty') || auth()->user()->can('Xem báo cáo tồn kho theo công ty') ||  auth()->user()->can('Xem báo cáo tồn kho theo kho'))) {
            return view('not_found');
        }

        $filter = $request->all();
        // Count data
        $count = Product::warehouseReportDetailCount($request);
        $user = auth()->user();
        if ($count < 150) {
            $data = Product::warehouseReportDetailSearchData($request);
            return (new StockCardDetailExcel)
                ->forData($data, $filter, $user)
                ->download('bao_cao_ton_kho_chi_tiet_mat_hang.xlsx');
        } else {
            $userIsBoss = $user->isRole('Tổng giám đốc');
            StockCardDetailMailJob::dispatch($user, $request, $userIsBoss);
            $message = array(
                "message" => "Báo cáo tồn kho chi tiết theo mặt hàng sẽ gửi về mail của bạn trong ít phút!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        }
    }

    public function stockGeneralProduct(Request $request)
    {
        if (!(auth()->user()->can('Xem báo cáo tồn kho theo tổng công ty') || auth()->user()->can('Xem báo cáo tồn kho theo công ty') ||  auth()->user()->can('Xem báo cáo tồn kho theo kho'))) {
            return view('not_found');
        }

        if (auth()->user()->can('Xem báo cáo tồn kho theo tổng công ty')) {
            $companies = Company::getForSelectUsers();
        } else {
            $companies = Company::getForSelectUsers(auth()->user()->info->company_id);
        }
        $all_warehouses = Warehouse::getForSelectCompanies();
        $warehouseId = [];
        $acc_warehouses = [];
        foreach ($all_warehouses as $w) {
            $warehouseId[] = $w->id;
        }
        if ($warehouseId) {
            $accounting_warehouses = AccountingWarehouse::getByWarehouseCompany($warehouseId);
            $grouped = $accounting_warehouses ? collect($accounting_warehouses->toArray())->groupBy(['id', 'code']) : [];
            foreach ($grouped as $group) {
                $warehouseIds = [];
                foreach ($group as $item) {
                    $acc_warehouses[] = [
                        'warehouse_id' => $item->pluck('warehouse_id')->unique()->values()->toArray(),
                        'code' => $item[0]['code'],
                        'id' => $item[0]['id'],
                    ];
                }
            }
        }
        $from_date = Carbon::now()->format('01/01/Y');
        $to_date = Carbon::now()->format('d/m/Y');
        return view('warehouse.warehouse_reports.stock_general_product', compact(['companies', 'all_warehouses', 'acc_warehouses', 'from_date', 'to_date']));
    }

    public function warehouseReportGeneralSearchData(Request $request)
    {
        $json = new stdClass();
        $json->success = true;
        $json->draw = $request->draw;
        $results = Product::warehouseReportGeneralSearchData($request);
        $results = $results->paginate($request->per_page, '', 'page', $request->current_page);
        $status = '';
        if (auth()->user()->can('Xem báo cáo tồn kho theo tổng công ty')) {
            $status = true;
        }
        $json->data = $results;
        $json->status = $status;
        return Response::json($json);
    }

    public function exportStockGeneralProduct(Request $request)
    {
        if (!(auth()->user()->can('Xem báo cáo tồn kho theo tổng công ty') || auth()->user()->can('Xem báo cáo tồn kho theo công ty') ||  auth()->user()->can('Xem báo cáo tồn kho theo kho'))) {
            return view('not_found');
        }
        $filter = $request->all();
        $results = Product::warehouseReportGeneralSearchData($request);
        $user = auth()->user();
        if ($results->count() < 500) {
            $data = $results->get();
            return (new GeneralProductExcel)
                ->forData($data, $filter, $user)
                ->download('bao_cao_ton_kho_tong_hop_mat_hang.xlsx');
        } else {
            $userIsBoss = $user->isRole('Tổng giám đốc');
            GeneralProductMailJob::dispatch($user, $request, $userIsBoss);
            $message = array(
                "message" => "Báo cáo tồn kho tổng hợp sẽ gửi về mail của bạn trong ít phút!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        }
    }

    public function printStockGeneralProduct(Request $request)
    {
        if (!(auth()->user()->can('Xem báo cáo tồn kho theo tổng công ty') || auth()->user()->can('Xem báo cáo tồn kho theo công ty') ||  auth()->user()->can('Xem báo cáo tồn kho theo kho'))) {
            return view('not_found');
        }
        $input = $request->all();
    }

    public function stockWareshouseProduct(Request $request)
    {
        if (!(auth()->user()->can('Xem báo cáo tồn kho theo tổng công ty') || auth()->user()->can('Xem báo cáo tồn kho theo công ty') ||  auth()->user()->can('Xem báo cáo tồn kho theo kho'))) {
            return view('not_found');
        }

        if (auth()->user()->can('Xem báo cáo tồn kho theo tổng công ty')) {
            $companies = Company::getForSelectUsers();
        } else {
            $companies = Company::getForSelectUsers(auth()->user()->info->company_id);
        }
        $all_warehouses = Warehouse::getForSelectCompanies();
        $warehouseId = [];
        $acc_warehouses = [];
        foreach ($all_warehouses as $w) {
            $warehouseId[] = $w->id;
        }
        if ($warehouseId) {
            $accounting_warehouses = AccountingWarehouse::getByWarehouseCompany($warehouseId);
            $grouped = $accounting_warehouses ? collect($accounting_warehouses->toArray())->groupBy(['id', 'code']) : [];
            foreach ($grouped as $group) {
                $warehouseIds = [];
                foreach ($group as $item) {
                    $acc_warehouses[] = [
                        'warehouse_id' => $item->pluck('warehouse_id')->unique()->values()->toArray(),
                        'code' => $item[0]['code'],
                        'id' => $item[0]['id'],
                    ];
                }
            }
        }
        $from_date = Carbon::now()->format('01/01/Y');
        $to_date = Carbon::now()->format('d/m/Y');
        return view('warehouse.warehouse_reports.stock_wareshouse_product', compact(['companies', 'all_warehouses', 'acc_warehouses', 'from_date', 'to_date']));
    }

    public function stockWareshouseProductSearchData(Request $request)
    {
        $json = new stdClass();
        $json->success = true;
        $json->draw = $request->draw;
        $results = Product::stockWareshouseProductSearchData($request);
        $results = $results->paginate($request->per_page, '', 'page', $request->current_page);
        $status = '';
        if (auth()->user()->can('Xem báo cáo tồn kho theo tổng công ty')) {
            $status = true;
        }
        $json->data = $results;
        $json->status = $status;
        return Response::json($json);
    }

    public function stockWareshouseProductExport(Request $request)
    {
        if (!(auth()->user()->can('Xem báo cáo tồn kho theo tổng công ty') || auth()->user()->can('Xem báo cáo tồn kho theo công ty') ||  auth()->user()->can('Xem báo cáo tồn kho theo kho'))) {
            return view('not_found');
        }
        $user = auth()->user();
        $filter = $request->all();
        $results = Product::stockWareshouseProductSearchData($request);
        if ($results->count() < 500) {
            $data = $results->get();
            return (new StockWareshouseProductExcel)
                ->forData($data, $filter, $user)
                ->download('bao_cao_ton_theo_kho.xlsx');
        } else {
            $userIsBoss = $user->isRole('Tổng giám đốc');
            StockWareshouseProductMailJob::dispatch($user, $request, $userIsBoss);
            $message = array(
                "message" => "Báo cáo tồn theo kho sẽ gửi về mail của bạn trong ít phút!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        }
    }

    public function stockWareshouseProductPrint(Request $request)
    {
        if (!(auth()->user()->can('Xem báo cáo tồn kho theo tổng công ty') || auth()->user()->can('Xem báo cáo tồn kho theo công ty') ||  auth()->user()->can('Xem báo cáo tồn kho theo kho'))) {
            return view('not_found');
        }
        $input = $request->all();
    }

    public function stockLocationProduct(Request $request)
    {
        if (!(auth()->user()->can('Xem báo cáo tồn kho theo tổng công ty') || auth()->user()->can('Xem báo cáo tồn kho theo công ty') ||  auth()->user()->can('Xem báo cáo tồn kho theo kho'))) {
            return view('not_found');
        }

        if (auth()->user()->can('Xem báo cáo tồn kho theo tổng công ty')) {
            $companies = Company::getForSelectUsers();
        } else {
            $companies = Company::getForSelectUsers(auth()->user()->info->company_id);
        }
        $all_warehouses = Warehouse::getForSelectCompanies();
        $warehouseId = [];
        $acc_warehouses = [];
        foreach ($all_warehouses as $w) {
            $warehouseId[] = $w->id;
        }
        if ($warehouseId) {
            $acc_warehouses = AccountingWarehouse::getByWarehouseCompany($warehouseId);
        }
        $from_date = Carbon::now()->format('01/01/Y');
        $to_date = Carbon::now()->format('d/m/Y');
        return view('warehouse.warehouse_reports.stock_location_product', compact(['companies', 'all_warehouses', 'acc_warehouses', 'from_date', 'to_date']));
    }

    public function warehouseReportLocationSearchData(Request $request)
    {
        ini_set('memory_limit', '512M');
        set_time_limit(0);
        $json = new stdClass();
        $json->success = true;
        $json->draw = $request->draw;
        $datas = StockPosition::warehouseReportLocationGetData($request, true);
        $summary =  $datas['stock_positions']->get()->toArray();
        $postionPage = $datas['stock_positions']->paginate($request->per_page, '', 'page', $request->current_page);
        $products = $datas['products'];
        $acc_com_warehouses = $datas['acc_com_warehouses'];
        $product_ids = $datas['product_ids'];
        $responses = StockPosition::warehouseReportLocationSearchData($postionPage, $products, $acc_com_warehouses, $product_ids, $request);
        if (!$responses) {
            $json->success = false;
        }
        $json->data = $responses;

        $sum_qty = $summary ? collect($summary)->sum('qty_total_c') : 0;
        $json->summary = $sum_qty;
        return Response::json($json);
    }

    public function stockLocationProductPrint(Request $request)
    {
        ini_set('memory_limit', '512M');
        set_time_limit(0);
        if (!(auth()->user()->can('Xem báo cáo tồn kho theo tổng công ty') || auth()->user()->can('Xem báo cáo tồn kho theo công ty') ||  auth()->user()->can('Xem báo cáo tồn kho theo kho'))) {
            return view('not_found');
        }
        $input = $request->all();

        return view('print_landscape', compact('template'));
    }

    // xuất excel báo cáo tồn theo kho
    public function stockLocationProductExport(Request $request)
    {
        ini_set('memory_limit', '512M');
        set_time_limit(0);
        if (!(auth()->user()->can('Xem báo cáo tồn kho theo tổng công ty') || auth()->user()->can('Xem báo cáo tồn kho theo công ty') ||  auth()->user()->can('Xem báo cáo tồn kho theo kho'))) {
            return view('not_found');
        }

        $filter = $request->all();
        $datas = StockPosition::warehouseReportLocationGetData($request, true);
        // Count data
        $count = $datas['stock_positions']->count();
        $user = auth()->user();
        if ($count < 100) {
            $responses = $datas['stock_positions']->get();
            $products = $datas['products'];
            $acc_com_warehouses = $datas['acc_com_warehouses'];
            $product_ids = $datas['product_ids'];
            $data = StockPosition::warehouseReportLocationSearchData($responses, $products, $acc_com_warehouses, $product_ids, $request);
            return (new StockLocationProductExcel)
                ->forData($data, $filter, $user)
                ->download('bao_cao_ton_kho_theo_vi_tri.xlsx');
        } else {
            $userIsBoss = $user->isRole('Tổng giám đốc');
            StockLocationProductMailJob::dispatch($user, $request, $userIsBoss);
            $message = array(
                "message" => "Báo cáo tồn kho theo theo vị trí sẽ gửi về mail của bạn trong ít phút!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        }
    }


    public function multiWarehouseReport(Request $request)
    {
        $companies = Company::getForSelect();

        return view('warehouse.warehouse_reports.multi_warehouse_report', compact(['companies']));
    }

    public function multiWarehouseReportForSale(Request $request)
    {
        $companies = Company::getForSelect();
        return view('warehouse.warehouse_reports.multi_warehouse_report_sale', compact(['companies']));
    }

    public function multiWarehouseReportSearchData(Request $request)
    {
        $json = new stdClass();
        $json->success = true;
        $json->draw = $request->draw;
        if (!isset($request->filter['warehouses']) && $request->type == 'sale') {
            $json->data = null;
        } else {
            $result = Product::multiWarehouseReportSearchData($request);
            $result = $result->paginate($request->per_page, '', 'page', $request->current_page);
            $json->data = $result;
        }
        return Response::json($json);
    }

    function transformInput($input)
    {
        $results = [];
        foreach ($input as $key => $value) {
            $detailCount = 0;
            $result = [];
            if ($value['position_companies'] ?? '') {
                foreach ($value['position_companies'] as $posKey => $position) {
                    if ($position['position_detail'] ?? '') {
                        foreach ($position['position_detail'] as $detailKey => $detail) {
                            $rowData = [
                                'code' => '',
                                'position_code' => '',
                                'lot_code' => $detail['lot_code'],
                                'qty_after' => $detail['qty_after'],
                                'rowpans_company' => 0,
                                'rowpans_position' => 0,
                                'rowpans_detail' => 1,
                                'qty_companies' => 0,
                                'posKey' => $posKey
                            ];

                            if ($detailKey === 0) {
                                $rowData['position_code'] = $position['position_code'];
                                $rowData['rowpans_position'] = count($position['position_detail']);
                            }

                            if ($detailKey === 0 && $posKey == 0) {
                                $rowData['code'] = $value['code'];
                                $rowData['qty_companies'] = $value['qty_companies'];
                            }

                            $result[] = $rowData;
                            $detailCount++;
                        }
                    } else {
                        $rowData = [
                            'code' => '',
                            'position_code' => $position['position_code'],
                            'lot_code' => '-',
                            'qty_after' => 0,
                            'rowpans_company' => 0,
                            'rowpans_position' => 1,
                            'rowpans_detail' => 1,
                            'qty_companies' => $value['qty_companies'],
                            'posKey' => 1
                        ];
                        if ($posKey == 0) {
                            $rowData['code'] = $value['code'];
                        }
                        $detailCount++;
                        $result[] = $rowData;
                    }
                }
            } else {
                $rowData = [
                    'code' => '-',
                    'position_code' => '-',
                    'lot_code' => '-',
                    'qty_after' => '-',
                    'rowpans_company' => 0,
                    'rowpans_position' => 1,
                    'rowpans_detail' => 1,
                    'qty_companies' => $value['qty_companies'],
                    'posKey' => 1
                ];
                $detailCount++;
                $result[] = $rowData;
            }
            // Update rowpans_company for all rows
            foreach ($result as $key => $row) {
                if ($row['code']) {
                    $result[$key]['rowpans_company'] = $detailCount;
                }
            }
            $results = array_merge($results, $result);
        }
        return $results;
    }

    function transformInputLocaltion($input)
    {
        $results = [];
        foreach ($input as $key => $value) {
            $detailCount = 0;
            $result = [];
            if ($value['position_companies'] ?? '') {
                foreach ($value['position_companies'] as $posKey => $position) {
                    $rowData = [
                        'code' => '',
                        'position_code' => $position['position_code'],
                        'position_qty' => $position['stl_qty'],
                        'rowpans_company' => 0,
                        'rowpans_position' => 1,
                        'qty_companies' => 0,
                        'posKey' => 1
                    ];
                    if ($posKey == 0) {
                        $rowData['code'] = $value['code'];
                        $rowData['qty_companies'] = $value['qty_companies'];
                    }
                    $detailCount++;
                    $result[] = $rowData;
                }
            } else {
                $rowData = [
                    'code' => $value['code'],
                    'position_code' => '-',
                    'lot_code' => '-',
                    'qty_after' => '-',
                    'rowpans_company' => 0,
                    'rowpans_position' => 1,
                    'rowpans_detail' => 1,
                    'qty_companies' => $value['qty_companies'],
                    'posKey' => 1
                ];
                $detailCount++;
                $result[] = $rowData;
            }
            // Update rowpans_company for all rows
            foreach ($result as $key => $row) {
                if ($row['code']) {
                    $result[$key]['rowpans_company'] = $detailCount;
                }
            }
            $results = array_merge($results, $result);
        }
        return $results;
    }

    // xuất excel báo cáo tồn theo kho
    public function exportMultiWarehouseReport(Request $request)
    {
        if (! auth()->user()->can('Xuất excel báo cáo tồn theo kho')) {
            return view('not_found');
        }

        $data = Product::multiWarehouseReportSearchData($request);
        $filter = [
            'to_date' => $request->to_date,
            'product_name' => $request->product_name,
            'product_code' => $request->product_code,
            'model' => $request->model,
            'warehouse_names' => '',
            'warehouses' => [],
            'brand' => '',
            'group' => '',
            'product_type' => '',
        ];

        if (!empty($request->filter) && isset($request->filter['warehouses'])) {
            $filter['warehouse_names'] = WareHouse::whereIn('id',
                $request->filter['warehouses'])->pluck('name')->toArray();
            $filter['warehouses'] = WareHouse::whereIn('id', $request->filter['warehouses'])->get();
        } else {
            $filter['warehouse_names'] = WareHouse::pluck('name')->toArray();
            $filter['warehouses'] = WareHouse::all();
        }
        if (!empty($request->brand_id)) {
            $filter['brand'] = Brand::findOrFail($request->brand_id)->name;
        }
        if (!empty($request->group_id)) {
            $filter['group'] = Group::findOrFail($request->group_id)->name;
        }
        if (!empty($request->product_type)) {
            $filter['product_type'] = Product::PRODUCT_TYPES[$request->product_type];
        }
        if ($data->count() < 500) {
            return (new MultiWarehouseReport)
                ->forData($data->get(), $filter)
                ->download('Bao_cao_ton_theo_kho.xlsx');
        } else {
            $user = auth()->user();
            $userIsBoss = $user->isRole('Tổng giám đốc');

            MultiWarehouseMailJob::dispatch($user, $request, $userIsBoss);
            $message = array(
                "message" => "Báo cáo tồn theo kho sẽ gửi về mail của bạn trong ít phút!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        }
    }

    // in báo cáo tồn theo kho
    public function printMultiWarehouseReport(Request $request)
    {
        $data = Product::multiWarehouseReportSearchData($request)->get();
        $filter = [
            'to_date' => $request->to_date,
            'product_name' => $request->product_name,
            'product_code' => $request->product_code,
            'model' => $request->model,
            'warehouse_names' => '',
            'warehouses' => [],
            'brands' => [],
            'groups' => [],
            'product_types' => [],
        ];

        if (!empty($request->filter) && isset($request->filter['warehouses'])) {
            $filter['warehouse_names'] = WareHouse::whereIn('id',
                $request->filter['warehouses'])->pluck('name')->toArray();
            $filter['warehouses'] = WareHouse::whereIn('id', $request->filter['warehouses'])->get();
        } else {
            $filter['warehouse_names'] = WareHouse::pluck('name')->toArray();
            $filter['warehouses'] = WareHouse::all();
        }

        if($request->brand_ids) {
            $filter['brands'] = Brand::query()->whereIn('id', $request->brand_ids)->pluck('name')->toArray();
        }

        if($request->group_ids) {
            $filter['groups'] = Group::query()->whereIn('id', $request->group_ids)->pluck('name')->toArray();
        }

        if($request->product_types) {
            $product_type_arr = Product::PRODUCT_TYPES;
            $product_types = array_map(function ($item) use ($product_type_arr) {
                return $product_type_arr[$item];
            }, $request->product_types);

            $filter['product_types'] = $product_types;
        }

        $result = WarehouseReportService::printMultiWarehouseReport($data, $filter);
        $template = ReportTemplate::query()->findOrFail(ReportTemplate::BAO_CAO_TON_THEO_KHO);
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));

    }

    public function accountingStockCard(Request $request)
    {
        $product = [];
        $accounting_warehouses = [];
        $to_date = '';
        $from_date = '';
        if ($request->product_id) {
            $product = $products = Product::from('products')
                ->select(['products.*', 'pm.name as model_name'])
                ->with(['group', 'product_galleries', 'model', 'manufacture', 'brand', 'barcodes', 'origin', 'image', 'thumbnails'])
                ->leftJoin('product_models as pm', 'products.model_id', '=', 'pm.id')
                ->where('products.id', $request->product_id)
                ->first();
        }
        $from_date = Carbon::now()->format('01/01/Y');
        $to_date = Carbon::now()->format('d/m/Y');

        if ($request->accounting_warehouses) {
            $accounting_warehouses = AccountingWarehouse::whereIn('id', $request->accounting_warehouses)->get();
        }
        $logged_user = auth()->user();
        $companies = Company::where('status', 1)->select(['id', 'name'])->get();

        if(! $logged_user->can('Xem báo cáo hàng tồn kho theo tổng công ty') && $logged_user->can('Xem báo cáo hàng tồn kho theo công ty')) {
            return view('not_found');
        }

        return view('warehouse.warehouse_reports.accounting_stock_card', compact('to_date', 'from_date', 'product', 'accounting_warehouses', 'companies'));
    }

    public function accountingStockCardSearchData(Request $request)
    {
        $json = new stdClass();
        if (empty($request->product_id)) {
            $json->success = false;
            $json->message = "Chưa chọn hàng hóa";
            return Response::json($json);
        }

        if (empty($request->accounting_warehouse_ids)) {
            $json->success = false;
            $json->message = "Chưa chọn kho";
            return Response::json($json);
        }

        $json->success = true;
        $json->draw = $request->draw;
        $data = Product::accountingStockCardSearchData($request);
        $json->details = $data['details'];
        $json->data = $data['product'];

        return Response::json($json);
    }

    public function exportAccountingStockCard(Request $request) {
        if (! auth()->user()->can('Xuất excel báo cáo sổ chi tiết vật tư')) {
            return view('not_found');
        }

        $data = Product::accountingStockCardSearchData($request);

        $result['CHI_TIET'] = WarehouseReportService::getAccountingStockCardTableForExcel($data, $request);

        return (new AccountingStockCardProductExport())
            ->forData($result, $request, $data)
            ->download('so_chi_tiet_vat_tu.xlsx');
    }

    public function printAccountingStockCard(Request $request) {
        $data = Product::accountingStockCardSearchData($request);

        $result['CHI_TIET'] = WarehouseReportService::getAccountingStockCardTable($data, $request);
        $result['NGAY_BAT_DAU'] = $request->from_date ? Carbon::parse($request->from_date)->format('d/m/Y') : "";
        $result['NGAY_KET_THUC'] = $request->to_date ? Carbon::parse($request->to_date)->format('d/m/Y') : "";
        $warehouse = AccountingWarehouse::query()->whereIn('id', $request->accounting_warehouse_ids)->get();

        $product = Product::query()->findOrFail($request->product_id);

        $result['KHO'] = $warehouse->implode('name', ', ');
        $result['HANG_HOA'] = $product->code. '-'. $product->name;
        $result['NGAY'] = date('d');
        $result['THANG'] = date('m');
        $result['NAM'] = date('Y');

        $template = ReportTemplate::query()->findOrFail(ReportTemplate::SO_CHI_TIET_VAT_TU);

        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function saleReport(Request $request)
    {
        $groups = Group::where('status', 1)->select(['id', 'name'])->orderBy('name', 'ASC')->get();
        $employees = Employee::leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select([
                'employees.id',
                'employee_infos.fullname as name',
                'employee_infos.department_id',
                'employee_infos.company_id'
            ])
            ->distinct()
            ->get();
        $departments = Department::where('status', 1)->select(['id', 'name', 'company_id'])->get();
        $companies = Company::where('status', 1)->select(['id', 'name'])->get();
        return view('warehouse.warehouse_reports.sale_report', compact([
            'groups',
            'companies',
            'departments',
            'employees'
        ]));
    }

    public function saleReportSearchData(Request $request)
    {
        $json = new stdClass();
        $json->success = true;
        $json->draw = $request->draw;
        $result = Product::saleReportSearchData($request);
        $totalReport = Product::saleReportSearchData($request, true);

        $result = $result->paginate($request->per_page, '', 'page', $request->current_page);
        $totalReport = $totalReport->first();
        $json->data = $result;
        $json->totalReport = $totalReport;
        return Response::json($json);
    }

    public function exportSaleReportExcel(Request $request)
    {
        $result = Product::saleReportSearchData($request)->get();
        $totalReport = Product::saleReportSearchData($request, true)->get();
        $dataExcel = [];
        $dataExcel['HANG_HOA'] = $result;
        $dataExcel['TOTAL'] = $totalReport[0];
        $filter = [
            'to_date' => $request->to_date,
            'product_name' => $request->product_name,
            'product_code' => $request->product_code,
            'model' => $request->model,
            'warehouses' => [],
            'brand' => '',
            'group' => '',
            'supplier' => '',
            'product_type' => '',
        ];
        if (!empty($request->filter) && isset($request->filter['warehouses'])) {
            $filter['warehouses'] = WareHouse::whereIn('id', $request->filter['warehouses'])->pluck('name')->toArray();
        }
        if (!empty($request->brand_id)) {
            $filter['brand'] = Brand::findOrFail($request->brand_id)->name;
        }
        if (!empty($request->group_id)) {
            $filter['group'] = Group::findOrFail($request->group_id)->name;
        }
        if (!empty($request->supplier_id)) {
            $filter['supplier'] = Supplier::findOrFail($request->supplier_id)->fullname;
        }
        if (!empty($request->product_type)) {
            $filter['product_type'] = Product::PRODUCT_TYPES[$request->product_type];
        }
        return (new WarehouseSaleReport)
            ->forData($dataExcel, $filter)
            ->download('Bao_cao_ban_hang.xlsx');
    }

    public function saleReportSearchDetails(Request $request)
    {
        $json = new stdClass();
        $json->success = true;
        $json->draw = $request->draw;
        $result = AccountingStockLog::saleReportSearchDetails($request);

        $result = $result->paginate($request->per_page, '', 'page', $request->current_page);

        $json->data = $result;
        return Response::json($json);
    }

    public function orderImportReport(Request $request)
    {
        $groups = Group::where('status', 1)->select(['id', 'name'])->orderBy('name', 'ASC')->get();
        $suppliers = Supplier::where('status', 1)->select(['id', 'fullname'])->orderBy('fullname', 'ASC')->get();
        return view('warehouse.warehouse_reports.order_import_report',
            compact(['groups', 'suppliers']));
    }

    public function orderImportReportSearchData(Request $request)
    {
        $json = new stdClass();
        $json->success = true;
        $json->draw = $request->draw;
        $result = Product::orderImportReportSearchData($request);

        $result = $result->paginate($request->per_page, '', 'page', $request->current_page);

        $json->data = $result;
        return Response::json($json);
    }

    public function accountingWarehouseReport(Request $request)
    {
        $companies = Company::getForSelect();
        return view('warehouse.warehouse_reports.accounting_warehouse_report', compact(['companies']));
    }

    public function accountingWarehouseReportSearchData(Request $request)
    {
        $json = new stdClass();
        $json->success = true;
        $json->draw = $request->draw;

        $data = Product::accountingWarehouseReportSearchData($request)
            ->paginate($request->per_page, '', 'page', $request->current_page);
        $json->data = $data;
        $json->summary = Product::accountingWarehouseReportSummary($request);
        return Response::json($json);
    }

    public function accountingWarehouseProductReport(Request $request)
    {
        if (!(auth()->user()->can('Xem báo cáo tồn kho kế toán theo tổng công ty') || auth()->user()->can('Xem báo cáo tồn kho kế toán theo công ty'))) {
            return view('not_found');
        }

        if (auth()->user()->can('Xem báo cáo tồn kho kế toán theo tổng công ty')) {
            $companies = Company::getForSelectUsers();
        } else {
            $companies = Company::getForSelectUsers(auth()->user()->info->company_id);
        }
        $from_date = Carbon::now()->format('01/01/Y');
        $to_date = Carbon::now()->format('d/m/Y');
        return view('warehouse.warehouse_reports.accounting_warehouse_product_report', compact(['companies', 'from_date', 'to_date']));
    }

    public function accountingWarehouseProductReportSearchData(Request $request)
    {
        $json = new stdClass();
        $json->success = true;
        $json->draw = $request->draw;
        $data = Product::accountingWarehouseReportProductSearchData($request)
            ->paginate($request->per_page, '', 'page', $request->current_page);
        $json->data = $data;
        $json->summary = Product::accountingWarehouseReportSummary($request);
        $json->to_date = $request->to_date;
        $json->from_date = Carbon::parse($request->to_date)->startOfYear()->startOfMonth()->toDateString();
        return Response::json($json);
    }

    public function accountingWarehouseProductReportExport(Request $request)
    {
        if (!(auth()->user()->can('Xem báo cáo tồn kho kế toán theo tổng công ty') || auth()->user()->can('Xem báo cáo tồn kho kế toán theo công ty'))) {
            return view('not_found');
        }
        $filter = $request->all();
        $results = Product::accountingWarehouseReportProductSearchData($request);
        $user = auth()->user();
        if ($results->count() < 500) {
            $data = $results->get();
            return (new AccountingWarehouseProductExcel)
                ->forData($data, $filter, $user)
                ->download('bao_cao_ton_hang_theo_mat_hang.xlsx');
        } else {
            $userIsBoss = $user->isRole('Tổng giám đốc');
            AccountingWarehouseProductMailJob::dispatch($user, $request, $userIsBoss);
            $message = array(
                "message" => "Báo cáo tồn hàng theo mặt hàng sẽ gửi về mail của bạn trong ít phút!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        }
    }

    public function accountingWarehouseProductReportPrint(Request $request)
    {
        if (!(auth()->user()->can('Xem báo cáo tồn kho kế toán theo tổng công ty') || auth()->user()->can('Xem báo cáo tồn kho kế toán theo công ty'))) {
            return view('not_found');
        }
        $input = $request->all();
    }

    // Xuất excel Báo cáo tồn kho kế toán
    public function exportAccountingWarehouseReportExcel(Request $request)
    {
        if (! auth()->user()->can('Xuất excel báo cáo tồn kho kế toán')) {
            return view('not_found');
        }

        $data = Product::accountingWarehouseReportSearchData($request)->get();
        $dataExcel = [];
        $dataExcel['HANG_HOA'] = $data;
        $dataExcel['TONG_CONG'] = Product::accountingWarehouseReportSummary($request);
        $filter = [
            'to_date' => $request->to_date,
            'product_name' => $request->product_name,
            'product_code' => $request->product_code,
            'model' => $request->model,
            'warehouses' => [],
            'brand' => '',
            'group' => '',
            'product_type' => '',
        ];
        if (!empty($request->filter) && isset($request->filter['warehouses'])) {
            $filter['warehouses'] = WareHouse::whereIn('id', $request->filter['warehouses'])->pluck('name')->toArray();
        }
        if (!empty($request->brand_id)) {
            $filter['brand'] = Brand::findOrFail($request->brand_id)->name;
        }
        if (!empty($request->group_id)) {
            $filter['group'] = Group::findOrFail($request->group_id)->name;
        }
        if (!empty($request->product_type)) {
            $filter['product_type'] = Product::PRODUCT_TYPES[$request->product_type];
        }
        return (new AccountingWarehouseReport)
            ->forData($dataExcel, $filter)
            ->download('Bao_cao_ton_kho_ke_toan.xlsx');
    }

    // in Báo cáo tồn kho kế toán
    public function printAccountingWarehouseReport(Request $request)
    {
        $data = Product::accountingWarehouseReportSearchData($request)->get();
        $dataExcel = [];
        $dataExcel['HANG_HOA'] = $data;
        $dataExcel['TONG_CONG'] = Product::accountingWarehouseReportSummary($request);

        $filter = [
            'to_date' => $request->to_date,
            'product_name' => $request->product_name,
            'product_code' => $request->product_code,
            'model' => $request->model,
            'warehouses' => [],
            'brand' => '',
            'group' => '',
            'product_types' => [],
            'manufactures' => [],
            'brands' => [],
            'groups' => [],
            'suppliers' => [],
        ];
        if (!empty($request->filter) && isset($request->filter['warehouses'])) {
            $filter['warehouses'] = WareHouse::whereIn('id', $request->filter['warehouses'])->pluck('name')->toArray();
        }
        if($request->product_types) {
            $product_type_arr = Product::PRODUCT_TYPES;
            $product_types = array_map(function ($item) use ($product_type_arr) {
                return $product_type_arr[$item];
            }, $request->product_types);

            $filter['product_types'] = $product_types;
        }

        if($request->manufacture_ids) {
            $filter['manufactures'] = Manufacture::query()->whereIn('id', $request->manufacture_ids)->pluck('name')->toArray();
        }

        if($request->brand_ids) {
            $filter['brands'] = Brand::query()->whereIn('id', $request->brand_ids)->pluck('name')->toArray();
        }

        if($request->group_ids) {
            $filter['groups'] = Group::query()->whereIn('id', $request->group_ids)->pluck('name')->toArray();
        }

        if($request->supplier_ids) {
            $filter['suppliers'] = Supplier::query()->whereIn('id', $request->supplier_ids)->pluck('fullname')->toArray();
        }

        $result = WarehouseReportService::printAccountingWarehouseReport($data, $filter);

        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_TON_THEO_KE_TOAN)->firstOrFail();

        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function accountingMultiWarehouseReport(Request $request)
    {
        if (!(auth()->user()->can('Xem báo cáo tồn kho kế toán theo tổng công ty') || auth()->user()->can('Xem báo cáo tồn kho kế toán theo công ty'))) {
            return view('not_found');
        }

        if (auth()->user()->can('Xem báo cáo tồn kho kế toán theo tổng công ty')) {
            $companies = Company::getForSelectUsers();
        } else {
            $companies = Company::getForSelectUsers(auth()->user()->info->company_id);
        }
        $typewarehouse = [
            1 => 'Đầy đủ',
            2 => 'Chi tiết không giá trị'
        ];
        $from_date = Carbon::now()->format('01/01/Y');
        $to_date = Carbon::now()->format('d/m/Y');
        return view('warehouse.warehouse_reports.accounting_multi_warehouse_report', compact(['companies', 'typewarehouse', 'from_date', 'to_date']));
    }

    public function accountingMultiWarehouseReportSearchData(Request $request)
    {
        $json = new stdClass();
        $json->success = true;
        $json->draw = $request->draw;
        $data = Product::accountingMultiWarehouseReportSearchData($request)
            ->paginate($request->per_page, '', 'page', $request->current_page);
        $json->data = $data;
        $json->summary = Product::accountingMultiWarehouseReportSummary($request);
        $json->type_warehouse = (int) $request->type_warehouse ?? 1;
        $json->to_date = $request->to_date;
        $json->from_date = Carbon::parse($request->to_date)->startOfYear()->startOfMonth()->toDateString();
        return Response::json($json);
    }

    // Xuất excel Báo cáo tồn theo kho kế toán
    public function exportAccountingMultiWarehouseReportExcel(Request $request)
    {
        if (! auth()->user()->can('Xuất excel báo cáo tồn theo kho kế toán')) {
            return view('not_found');
        }

       $count = Product::accountingMultiWarehouseReportSearchData($request, auth()->user())->count();

        $filter = [
            'to_date' => $request->to_date,
            'product_name' => $request->product_name,
            'product_code' => $request->product_code,
            'model' => $request->model,
            'warehouse_names' => '',
            'warehouses' => [],
            'brand' => '',
            'group' => '',
            'product_type' => '',
        ];
        $filter = $request->all();
        $user = auth()->user();

        if ($count < 600) {
            $data = Product::accountingMultiWarehouseReportSearchData($request)->get();
            $summary = Product::accountingMultiWarehouseReportSummary($request);
            return (new AccountingMultiWarehouseReport)
                ->forData($data, $summary,$filter, $user)
                ->download('Bao_cao_ton_theo_kho_ke_toan.xlsx');
        } else {
            AccountingMultiWarehouseReportMailJob::dispatch($user, $request, $filter);
            $message = array(
                "message" => "Báo cáo tồn kho theo kế toán sẽ được gửi về mail sau ít phút!",
                "alert-type" => "success"
            );

            return redirect()->back()->with($message);
        }

//        return (new AccountingMultiWarehouseReport)
//            ->forData($data, $filter)
//            ->download('Bao_cao_ton_theo_kho_ke_toan.xlsx');
    }

    // in báo cáo tồn theo kho kế toán
    public function printAccountingMultiWarehouseReport(Request $request)
    {
        $data = Product::accountingMultiWarehouseReportSearchData($request)->get();
        $filter = [
            'to_date' => $request->to_date,
            'product_name' => $request->product_name,
            'product_code' => $request->product_code,
            'model' => $request->model,
            'warehouse_names' => [],
            'warehouses' => [],
            'brand' => '',
            'group' => '',
            'product_type' => '',
            'product_types' => [],
            'manufactures' => [],
            'brands' => [],
            'groups' => [],
            'suppliers' => [],
        ];
        if (!empty($request->filter) && isset($request->filter['warehouses'])) {
            $filter['warehouse_names'] = WareHouse::whereIn('id',
                $request->filter['warehouses'])->pluck('name')->toArray();
            $filter['warehouses'] = WareHouse::whereIn('id', $request->filter['warehouses'])->get();
        } else {
            $filter['warehouse_names'] = WareHouse::pluck('name')->toArray();
            $filter['warehouses'] = WareHouse::all();
        }

        if($request->product_types) {
            $product_type_arr = Product::PRODUCT_TYPES;
            $product_types = array_map(function ($item) use ($product_type_arr) {
                return $product_type_arr[$item];
            }, $request->product_types);

            $filter['product_types'] = $product_types;
        }

        if($request->manufacture_ids) {
            $filter['manufactures'] = Manufacture::query()->whereIn('id', $request->manufacture_ids)->pluck('name')->toArray();
        }

        if($request->brand_ids) {
            $filter['brands'] = Brand::query()->whereIn('id', $request->brand_ids)->pluck('name')->toArray();
        }

        if($request->group_ids) {
            $filter['groups'] = Group::query()->whereIn('id', $request->group_ids)->pluck('name')->toArray();
        }

        if($request->supplier_ids) {
            $filter['suppliers'] = Supplier::query()->whereIn('id', $request->supplier_ids)->pluck('fullname')->toArray();
        }

        $result = WarehouseReportService::printAccountingMultiWarehouseReport($data, $filter);

        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_TON_THEO_KHO_KE_TOAN)->firstOrFail();

        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function accountingChangeSummaryReport(Request $request)
    {
        if (!(auth()->user()->can('Xem báo cáo tồn kho kế toán theo tổng công ty') || auth()->user()->can('Xem báo cáo tồn kho kế toán theo công ty'))) {
            return view('not_found');
        }

        if (auth()->user()->can('Xem báo cáo tồn kho kế toán theo tổng công ty')) {
            $companies = Company::getForSelectUsers();
        } else {
            $companies = Company::getForSelectUsers(auth()->user()->info->company_id);
        }
        $from_date = Carbon::now()->format('01/01/Y');
        $to_date = Carbon::now()->format('d/m/Y');
        return view('warehouse.warehouse_reports.accounting_change_summary_report', compact(['companies', 'from_date', 'to_date']));
    }

    public function accountingChangeSummaryReportSearchData(Request $request)
    {
        $json = new stdClass();
        $json->success = true;
        $json->draw = $request->draw;

        $result = Product::accountingChangeSummaryReportSearchData($request);
        $result = $result->paginate($request->per_page, '', 'page', $request->current_page);

        $json->data = $result;
        $json->summary = Product::accountingChangeSummaryReportSummary($request);
        return Response::json($json);
    }

    /**
     * in báo cáo tổng hợp xuất nhập tồn
     */
    public function printAccountingChangeSummaryReport(Request $request)
    {
        $result = Product::accountingChangeSummaryReportSearchData($request)->get();
        $summary = Product::accountingChangeSummaryReportSummary($request);
        $result = WarehouseReportService::printAccountingChangeSummaryReport($result, $summary);
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_TONG_HOP_XUAT_NHAP_TON_KE_TOAN)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    /**
     * xuất báo cáo tổng hợp xuất nhập tồn
     */
    public function exportAccountingChangeSummaryReport(Request $request)
    {
        $result = Product::accountingChangeSummaryReportSearchData($request);
        $summary = Product::accountingChangeSummaryReportSummary($request);
        $count = $result->get()->count();
        $filter = $request->all();
        $user = auth()->user();
        if ($count <= 1000) {
            if ($filter['template_id'] == 1) {
                $data['CHI_TIET'] = WarehouseReportService::getTableAccountingChangeSummary4Excel($result->get(), $summary->toArray());
            } else {
                $data['CHI_TIET'] = WarehouseReportService::getTableAccountingChangeSummary4BasicExcel($result->get(), $summary->toArray());
            }

            return (new AccountingChangeSummaryReportExcel())
                ->forData($data, $count, $filter, $user)
                ->download('bao_cao_tong_hop_xuat_nhap_ton_ke_toan.xlsx');
        } else {
            AccountingChangeSummaryReportMailJob::dispatch($user, $request, $count, $summary->toArray());
            $message = array(
                "message" => "Báo cáo tổng hợp xuất nhập tồn sẽ gửi về mail sau ít phút!",
                "alert-type" => "success"
            );

            return redirect()->back()->with($message);
        }
    }

    public function inventoryByLocationReport(Request $request)
    {
        $companies = Company::getForSelect();
        return view('warehouse.warehouse_reports.inventory_by_location', compact(['companies']));
    }

    public function inventoryByLocationReportSearchData(Request $request)
    {
        $json = new stdclass();
        if (empty($request->filter['warehouses'])) {
            $json->success = false;
            $json->message = "Chưa chọn kho";
            return Response::json($json);
        }
        $data = StockPosition::inventoryByLocation($request, $request->filter['warehouses']);
        $total_qty = number_format($data->get()->sum('qty'));
        $data = $data->paginate($request->per_page, '*', 'page', $request->current_page);
        // if (!$data) {
        //     $json->success = false;
        //     $json->message = "Kho chưa có hàng";
        //     return Response::json($json);
        // }
        $json->success = true;
        $json->data = $data;
        $json->total_qty = $total_qty;
        return Response::json($json);
    }

    public function stockOfProductReport(Request $request)
    {
        $warehouses = Warehouse::select(['id', 'name', 'code'])->get();
        $houses = House::select(['id', 'name', 'code', 'warehouse_id'])->get();
        $rows = Row::select(['id', 'name', 'code', 'house_id'])->get();
        $spaces = Space::select(['id', 'name', 'code', 'row_id'])->get();
        $positions = Position::select(['id', 'name', 'code', 'warehouse_id', 'space_id'])->get();
        $groupClassify = ProductGroupClassify::select([
            'scope_id',
            'chapter_id',
            'job_group_id',
            'job_cluster_id',
            'group_id'
        ])->get();
        $scopes = Scope::where('status', 1)->select(['id', 'name'])->get();
        $chapters = Chapter::where('status', 1)->select(['id', 'name', 'scope_id'])->get();
        $job_groups = JobGroup::where('status', 1)->select(['id', 'name', 'chapter_id'])->get();
        $clusters = JobCluster::where('status', 1)->select(['id', 'name', 'group_id'])->get();
        $models = ProductModel::where('status', 1)->select(['id', 'name'])->orderBy('name', 'desc')->get();
        $brands = Brand::where('status', 1)->select(['id', 'name'])->orderBy('created_at', 'desc')->get();
        $manufactures = Manufacture::where('status', 1)->select(['id', 'name'])->orderBy('created_at', 'desc')->get();
        $origins = Origin::where('status', 1)->select(['id', 'name'])->orderBy('created_at', 'desc')->get();
        $groups = Group::where('status', 1)->select(['id', 'name'])->orderBy('created_at', 'desc')->get();
        $barcodes = Barcode::where('status', 1)->select(['id', 'name', 'manufacture_id'])->get();
        return view('warehouse.warehouse_reports.stock_of_product', compact([
            'warehouses',
            'houses',
            'rows',
            'spaces',
            'positions',
            'brands',
            'manufactures',
            'origins',
            'groups',
            'groupClassify',
            'models',
            'scopes',
            'chapters',
            'job_groups',
            'clusters',
            'barcodes'
        ]));
    }

    public function stockOfProductReportSearchData(Request $request)
    {
        $json = new stdClass();
        if (empty($request->product_id)) {
            $json->success = false;
            $json->message = "Chưa chọn hàng hóa";
            return Response::json($json);
        }

        if (empty($request->warehouse_id)) {
            $json->success = false;
            $json->message = "Chưa chọn kho";
            return Response::json($json);
        }

        $json->success = true;
        $json->draw = $request->draw;

        $data = Product::stockOfProductReportSearchData($request);

        $json->details = $data['details'];
        $json->data = $data['product'];
        return Response::json($json);
    }

    public function exportAction(Request $request)
    {
        return view('warehouse.warehouse_reports.export_action', compact([]));
    }

    public function exportActionSearchData(Request $request)
    {
        $json = new stdClass();
        $json->success = true;
        $json->draw = $request->draw;

        $total_product_export_request = ProductExportRequest::where('status', '!=', 3);
        $approved_product_export_request = ProductExportRequest::where('status', '!=', 3)
            ->where('status', '!=', 2)->where('status', '!=', 6);
        $total_warehouse_export_request = WarehouseExportRequest::where('status', '!=', 3);
        $approved_warehouse_export_request = WarehouseExportRequest::whereIn('status', [1, 4]);
        $total_warehouse_export = WarehouseExport::from('warehouse_exports as we');
        $picking_warehouse_export = WarehouseExport::where('step', WarehouseExport::DANG_LAY);
        $exporting_warehouse_export = WarehouseExport::where('step', WarehouseExport::DANG_XUAT)->where('status', 3);
        $completed_warehouse_export = WarehouseExport::where('step', WarehouseExport::DANG_XUAT)->where('status', '!=',
            3);
        $approved_warehouse_export = WarehouseExport::where('status', 1);

        if (!empty($request->from_date)) {
            $total_product_export_request = $total_product_export_request->where('created_at', '>=',
                $request->from_date);
            $approved_product_export_request = $approved_product_export_request->where('created_at', '>=',
                $request->from_date);
            $total_warehouse_export_request = $total_warehouse_export_request->where('created_at', '>=',
                $request->from_date);
            $approved_warehouse_export_request = $approved_warehouse_export_request->where('created_at', '>=',
                $request->from_date);
            $total_warehouse_export = $total_warehouse_export->where('created_at', '>=', $request->from_date);
            $picking_warehouse_export = $picking_warehouse_export->where('created_at', '>=', $request->from_date);
            $exporting_warehouse_export = $exporting_warehouse_export->where('created_at', '>=', $request->from_date);
            $completed_warehouse_export = $completed_warehouse_export->where('created_at', '>=', $request->from_date);
            $approved_warehouse_export = $approved_warehouse_export->where('created_at', '>=', $request->from_date);
        }

        if (!empty($request->to_date)) {
            $total_product_export_request = $total_product_export_request->where('created_at', '<',
                addDay($request->to_date));
            $approved_product_export_request = $approved_product_export_request->where('created_at', '<',
                addDay($request->to_date));
            $total_warehouse_export_request = $total_warehouse_export_request->where('created_at', '<',
                addDay($request->to_date));
            $approved_warehouse_export_request = $approved_warehouse_export_request->where('created_at', '<',
                addDay($request->to_date));
            $total_warehouse_export = $total_warehouse_export->where('created_at', '<', addDay($request->to_date));
            $picking_warehouse_export = $picking_warehouse_export->where('created_at', '<', addDay($request->to_date));
            $exporting_warehouse_export = $exporting_warehouse_export->where('created_at', '<',
                addDay($request->to_date));
            $completed_warehouse_export = $completed_warehouse_export->where('created_at', '<',
                addDay($request->to_date));
            $approved_warehouse_export = $approved_warehouse_export->where('created_at', '<',
                addDay($request->to_date));
        }

        if (!empty($request->warehouse_id)) {
            $total_product_export_request = $total_product_export_request->where('warehouse_id',
                $request->warehouse_id);
            $approved_product_export_request = $approved_product_export_request->where('warehouse_id',
                $request->warehouse_id);
            $total_warehouse_export_request = $total_warehouse_export_request->where('warehouse_id',
                $request->warehouse_id);
            $approved_warehouse_export_request = $approved_warehouse_export_request->where('warehouse_id',
                $request->warehouse_id);
            $total_warehouse_export = $total_warehouse_export->where('warehouse_id', $request->warehouse_id);
            $picking_warehouse_export = $picking_warehouse_export->where('warehouse_id', $request->warehouse_id);
            $exporting_warehouse_export = $exporting_warehouse_export->where('warehouse_id', $request->warehouse_id);
            $completed_warehouse_export = $completed_warehouse_export->where('warehouse_id', $request->warehouse_id);
            $approved_warehouse_export = $approved_warehouse_export->where('warehouse_id', $request->warehouse_id);
        }

        $total_product_export_request = $total_product_export_request->count();
        $approved_product_export_request = $approved_product_export_request->count();
        $total_warehouse_export_request = $total_warehouse_export_request->count();
        $approved_warehouse_export_request = $approved_warehouse_export_request->count();
        $total_warehouse_export = $total_warehouse_export->count();
        $picking_warehouse_export = $picking_warehouse_export->count();
        $exporting_warehouse_export = $exporting_warehouse_export->count();
        $completed_warehouse_export = $completed_warehouse_export->count();
        $approved_warehouse_export = $approved_warehouse_export->count();

        $json->data = [
            'total_product_export_request' => $total_product_export_request,
            'approved_product_export_request' => $approved_product_export_request,
            'product_export_request_rate' => $total_product_export_request ? $approved_product_export_request / $total_product_export_request * 100 : 100,
            'total_warehouse_export_request' => $total_warehouse_export_request,
            'approved_warehouse_export_request' => $approved_warehouse_export_request,
            'warehouse_export_request_rate' => $total_warehouse_export_request ? $approved_warehouse_export_request / $total_warehouse_export_request * 100 : 100,
            'total_warehouse_export' => $total_warehouse_export,
            'picking_warehouse_export' => $picking_warehouse_export,
            'exporting_warehouse_export' => $exporting_warehouse_export,
            'completed_warehouse_export' => $completed_warehouse_export,
            'approved_warehouse_export' => $approved_warehouse_export,
            'warehouse_export_rate' => $completed_warehouse_export ? $approved_warehouse_export / $completed_warehouse_export * 100 : 100,
        ];
        return Response::json($json);
    }

    public function importAction(Request $request)
    {
        return view('warehouse.warehouse_reports.import_action', compact([]));
    }

    public function importActionSearchData(Request $request)
    {
        $json = new stdClass();
        $json->success = true;
        $json->draw = $request->draw;

        $total_product_import_request = ProductImportRequest::where('status', '!=', 3);
        $approved_product_import_request = ProductImportRequest::where('status', '!=', 3)
            ->where('status', '!=', 2)->where('status', '!=', 6);
        $total_warehouse_import_request = WarehouseImportRequest::where('status', '!=', 3);
        $approved_warehouse_import_request = WarehouseImportRequest::whereIn('status', [1, 4]);
        $total_warehouse_import = WarehouseImport::from('warehouse_imports as we');
        $picking_warehouse_import = WarehouseImport::where('step', WarehouseImport::DANG_XEP);
        $importing_warehouse_import = WarehouseImport::where('step', WarehouseImport::DANG_NHAP)->where('status', 3);
        $completed_warehouse_import = WarehouseImport::where('step', WarehouseImport::DANG_NHAP)->where('status', '!=',
            3);
        $approved_warehouse_import = WarehouseImport::where('status', 1);

        if (!empty($request->from_date)) {
            $total_product_import_request = $total_product_import_request->where('created_at', '>=',
                $request->from_date);
            $approved_product_import_request = $approved_product_import_request->where('created_at', '>=',
                $request->from_date);
            $total_warehouse_import_request = $total_warehouse_import_request->where('created_at', '>=',
                $request->from_date);
            $approved_warehouse_import_request = $approved_warehouse_import_request->where('created_at', '>=',
                $request->from_date);
            $total_warehouse_import = $total_warehouse_import->where('created_at', '>=', $request->from_date);
            $picking_warehouse_import = $picking_warehouse_import->where('created_at', '>=', $request->from_date);
            $importing_warehouse_import = $importing_warehouse_import->where('created_at', '>=', $request->from_date);
            $completed_warehouse_import = $completed_warehouse_import->where('created_at', '>=', $request->from_date);
            $approved_warehouse_import = $approved_warehouse_import->where('created_at', '>=', $request->from_date);
        }

        if (!empty($request->to_date)) {
            $total_product_import_request = $total_product_import_request->where('created_at', '<',
                addDay($request->to_date));
            $approved_product_import_request = $approved_product_import_request->where('created_at', '<',
                addDay($request->to_date));
            $total_warehouse_import_request = $total_warehouse_import_request->where('created_at', '<',
                addDay($request->to_date));
            $approved_warehouse_import_request = $approved_warehouse_import_request->where('created_at', '<',
                addDay($request->to_date));
            $total_warehouse_import = $total_warehouse_import->where('created_at', '<', addDay($request->to_date));
            $picking_warehouse_import = $picking_warehouse_import->where('created_at', '<', addDay($request->to_date));
            $importing_warehouse_import = $importing_warehouse_import->where('created_at', '<',
                addDay($request->to_date));
            $completed_warehouse_import = $completed_warehouse_import->where('created_at', '<',
                addDay($request->to_date));
            $approved_warehouse_import = $approved_warehouse_import->where('created_at', '<',
                addDay($request->to_date));
        }

        if (!empty($request->warehouse_id)) {
            $total_product_import_request = $total_product_import_request->where('warehouse_id',
                $request->warehouse_id);
            $approved_product_import_request = $approved_product_import_request->where('warehouse_id',
                $request->warehouse_id);
            $total_warehouse_import_request = $total_warehouse_import_request->where('warehouse_id',
                $request->warehouse_id);
            $approved_warehouse_import_request = $approved_warehouse_import_request->where('warehouse_id',
                $request->warehouse_id);
            $total_warehouse_import = $total_warehouse_import->where('warehouse_id', $request->warehouse_id);
            $picking_warehouse_import = $picking_warehouse_import->where('warehouse_id', $request->warehouse_id);
            $importing_warehouse_import = $importing_warehouse_import->where('warehouse_id', $request->warehouse_id);
            $completed_warehouse_import = $completed_warehouse_import->where('warehouse_id', $request->warehouse_id);
            $approved_warehouse_import = $approved_warehouse_import->where('warehouse_id', $request->warehouse_id);
        }

        $total_product_import_request = $total_product_import_request->count();
        $approved_product_import_request = $approved_product_import_request->count();
        $total_warehouse_import_request = $total_warehouse_import_request->count();
        $approved_warehouse_import_request = $approved_warehouse_import_request->count();
        $total_warehouse_import = $total_warehouse_import->count();
        $picking_warehouse_import = $picking_warehouse_import->count();
        $importing_warehouse_import = $importing_warehouse_import->count();
        $completed_warehouse_import = $completed_warehouse_import->count();
        $approved_warehouse_import = $approved_warehouse_import->count();

        $json->data = [
            'total_product_import_request' => $total_product_import_request,
            'approved_product_import_request' => $approved_product_import_request,
            'product_import_request_rate' => $total_product_import_request ? $approved_product_import_request / $total_product_import_request * 100 : 100,
            'total_warehouse_import_request' => $total_warehouse_import_request,
            'approved_warehouse_import_request' => $approved_warehouse_import_request,
            'warehouse_import_request_rate' => $total_warehouse_import_request ? $approved_warehouse_import_request / $total_warehouse_import_request * 100 : 100,
            'total_warehouse_import' => $total_warehouse_import,
            'picking_warehouse_import' => $picking_warehouse_import,
            'importing_warehouse_import' => $importing_warehouse_import,
            'completed_warehouse_import' => $completed_warehouse_import,
            'approved_warehouse_import' => $approved_warehouse_import,
            'warehouse_import_rate' => $completed_warehouse_import ? $approved_warehouse_import / $completed_warehouse_import * 100 : 100,
        ];
        return Response::json($json);
    }

    public function longStockReport(Request $request)
    {
        $warehouses = Warehouse::getWarehousesByCurrentUser();
        $houses = House::select(['id', 'name', 'code', 'warehouse_id'])->get();
        $rows = Row::select(['id', 'name', 'code', 'house_id'])->get();
        $spaces = Space::select(['id', 'name', 'code', 'row_id'])->get();
        $positions = Position::select(['id', 'name', 'code', 'warehouse_id', 'space_id'])->get();
        return view('warehouse.warehouse_reports.long_stock_report',
            compact(['warehouses', 'houses', 'rows', 'spaces', 'positions']));
    }

    public function longStockReportSearchData(Request $request)
    {
        $json = new stdClass();
        $json->success = true;
        $json->draw = $request->draw;

        $result = Product::longStockReportSearchData($request);
        $result = $result->paginate($request->per_page, '', 'page', $request->current_page);
        $json->data = $result;
        $json->summary = Product::longStockReportSummary($request);
        return Response::json($json);
    }

    public function longStockReportPrint(Request $request)
    {
        $template = ReportTemplate::findOrFail(ReportTemplate::BAO_CAO_HANG_TON_LAU);
        $print_data = [];
        $print_data['LOGO'] = Auth::user()->info->company->logo;
        $print_data['CONG_TY'] = Auth::user()->info->company->name;
        $print_data['DIA_CHI_CONG_TY'] = Auth::user()->info->company->address;
        $print_data['TEN_HANG'] = $request->product_name;
        $print_data['MA_HANG'] = $request->product_code;
        $print_data['MODEL'] = $request->model;
        $print_data['LOAI_HANG'] = $request->product_type ? Product::PRODUCT_TYPES[$request->product_type] : '';
        $print_data['THUONG_HIEU'] = $request->brand_id ? Brand::findOrFail($request->brand_id)->name : '';
        $print_data['HANG_SAN_XUAT'] = $request->manufacture_id ? Manufacture::findOrFail($request->manufacture_id)->name : '';
        $print_data['NHOM'] = $request->group_id ? Group::findOrFail($request->group_id)->name : '';
        $print_data['NCC'] = $request->supplier_id ? Supplier::findOrFail($request->supplier_id)->fullname : '';
        $warehouses = (!empty($request->filter) && isset($request->filter['warehouses'])) ?
            Warehouse::whereIn('id', $request->filter['warehouses'])->get() : [];
        $warehouse_names = [];
        foreach ($warehouses as $w) {
            array_push($warehouse_names, $w->code . ' - ' . $w->name);
        }
        $print_data['KHO'] = join(', ', $warehouse_names);

        $data = Product::longStockReportSearchData($request)->get();
        $summary = Product::longStockReportSummary($request);

        $details = '';
        foreach ($data as $index => $d) {
            $details .= '<tr>
                <td style="text-align: center">' . ($index + 1) . '</td>
                <td>' . $d->product_name . '</td>
                <td>' . $d->product_code . '</td>
                <td>' . $d->model . '</td>
                <td>' . $d->brand . '</td>
                <td>' . $d->units[0]->name . '</td>
                <td>' . $d->lot_number . '</td>
                <td>' . $d->received_time . '</td>
                <td style="text-align: center">' . formatCurrency($d->total_qty) . '</td>
                <td style="text-align: right">' . formatCurrency($d->total_value) . '</td>
            </tr>';
        }

        $table = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên hàng hóa</b></td>
                    <td style="text-align: center"><b>Mã hàng hóa</b></td>
                    <td style="text-align: center"><b>Model</b></td>
                    <td style="text-align: center"><b>Thương hiệu</b></td>
                    <td style="text-align: center"><b>ĐV</b></td>
                    <td style="text-align: center"><b>Lô</b></td>
                    <td style="text-align: center"><b>Ngày nhập</b></td>
                    <td style="text-align: center"><b>SL tồn</b></td>
                    <td style="text-align: center"><b>Giá trị tồn</b></td>
                </tr>
            </thead>
            <tbody>
            <tr>
                <td style="text-align: center" colspan="8"><b>Tổng cộng</b></td>
                <td style="text-align: center"><b>' . formatCurrency($summary->total_qty) . '</b></td>
                <td style="text-align: right"><b>' . formatCurrency($summary->total_value) . '</b></td>
            </tr>'
            . $details .
            '</tbody>
        </table>';

        $print_data['CHI_TIET'] = $table;

        $template = fillReport($template->template, $print_data);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function directExport(Request $request)
    {
        $warehouses = Warehouse::select(['id', 'name', 'code'])->get();
        $houses = House::select(['id', 'name', 'code', 'warehouse_id'])->get();
        $rows = Row::select(['id', 'name', 'code', 'house_id'])->get();
        $spaces = Space::select(['id', 'name', 'code', 'row_id'])->get();
        $positions = Position::select(['id', 'name', 'code', 'warehouse_id', 'space_id'])->get();
        return view('warehouse.warehouse_reports.direct_export',
            compact(['warehouses', 'houses', 'rows', 'spaces', 'positions']));
    }

    public function directExportSearchData(Request $request)
    {
        $json = new stdClass();
        $json->success = true;
        $json->draw = $request->draw;

        $result = StockPositionDetail::directExportSearchData($request);
        $result = $result->paginate($request->per_page, '', 'page', $request->current_page);
        $json->data = $result;
        $json->summary = StockPositionDetail::directExportSummary($request);
        return Response::json($json);
    }

    public function liquidationReport(Request $request)
    {
        $show_select_company = auth()->user()->can('Xem báo cáo hàng thúc đẩy bán theo công ty');
        $warehouses = Warehouse::where('type', Warehouse::THANH_LY)->select(['id', 'name', 'code'])->get();
        $houses = House::select(['id', 'name', 'code', 'warehouse_id'])->get();
        $rows = Row::select(['id', 'name', 'code', 'house_id'])->get();
        $spaces = Space::select(['id', 'name', 'code', 'row_id'])->get();
        $positions = Position::select(['id', 'name', 'code', 'warehouse_id', 'space_id'])->get();
        $companies = Company::getForSelect();

        return view('warehouse.warehouse_reports.liquidation_report',
            compact(['warehouses', 'houses', 'rows', 'spaces', 'positions', 'companies', 'show_select_company']));
    }

    public function liquidationReportSearchData(Request $request)
    {
        $json = new stdClass();
        $json->success = true;
        $json->draw = $request->draw;

        $result = Product::liquidationReportSearchData($request);
        $result = $result->paginate($request->per_page, '', 'page', $request->current_page);
        $json->data = $result;
        return Response::json($json);
    }

    public function arrivingReport(Request $request)
    {
        return view('warehouse.warehouse_reports.arriving_report', compact([]));
    }

    public function arrivingReportExport(Request $request)
    {
        if(! auth()->user()->can('Xuất báo cáo hàng đang về')) {
            return view('not_found');
        }

        $data = Product::getListForReport($request);

        if ($data->count() < 500) {
            $data = (new WarehouseReportService())->getDataArrivingReport($request, $data->get(), auth()->user());
            return (new ArrivingReport())
                ->forData($data)
                ->download('bao_cao_hang_dang_ve.xlsx');
        } else {
            $user = auth()->user();
            ArrivingReportMailJob::dispatch($user, $request);
            $message = array(
                "message" => "Danh sách hàng đang về sẽ được gửi về mail sau ít phút!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        }

    }

    public function getEmployeeOrder(Request $request)
    {
        return successResponse("", Product::getEmployeeOrder($request));
    }

    public function getStockOrder(Request $request)
    {
        return successResponse("", Product::getStockOrder($request));
    }

    public function getEmployeeOrderDetails(Request $request)
    {
        return successResponse("", Product::getEmployeeOrderDetails($request));
    }

    public function getStockOrderDetails(Request $request)
    {
        return successResponse("", Product::getStockOrderDetails($request));
    }

    public function getInlandEmployeeOrder(Request $request)
    {
        return successResponse("", Product::getInlandEmployeeOrder($request));
    }

    public function getInlandStockOrder(Request $request)
    {
        return successResponse("", Product::getInlandStockOrder($request));
    }

    public function getInlandEmployeeOrderDetails(Request $request)
    {
        return successResponse("", Product::getInlandEmployeeOrderDetails($request));
    }

    public function getInlandStockOrderDetails(Request $request)
    {
        return successResponse("", Product::getInlandStockOrderDetails($request));
    }

    public function getOtherEmployeeOrder(Request $request)
    {
        return successResponse("", Product::getOtherEmployeeOrder($request));
    }

    public function getOtherEmployeeOrderDetails(Request $request)
    {
        return successResponse("", Product::getOtherEmployeeOrderDetails($request));
    }

    // xuất excel báo cáo hàng tồn theo vị trí
    public function exportInventoryByLocationReport(Request $request)
    {
        if (! auth()->user()->can('Xuất excel báo cáo hàng tồn theo vị trí')) {
            return view('not_found');
        }

        $count = StockPosition::inventoryByLocation($request, $request->filter['warehouses'])->count();
        $data = StockPosition::inventoryByLocation($request, $request->filter['warehouses'])->get();

        if ($count < 500) {
            return (new InventoryByLocationReport())
                ->forData($data)
                ->download('bao_cao_hang_ton_theo_vi_tri.xlsx');
        } else {
            $user = Auth::user();
            InventoryByLocationMailJob::dispatch($user, $request);
            $message = array(
                "message" => "Danh sách hàng tồn kho sẽ được gửi về mail sau ít phút!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        }
    }

    // in báo cáo hàng tồn theo vị trí
    public function printInventoryByLocationReport(Request $request)
    {
        $data = StockPosition::inventoryByLocation($request, $request->filter['warehouses'])->get();
        $filters = [
            'product_name' => '',
            'product_code' => '',
            'model' => '',
            'warehouses' => [],
            'product_types' => [],
            'manufactures' => [],
            'brands' => [],
            'groups' => [],
            'suppliers' => [],
        ];

        if($request->product_name) {
            $filters['product_name'] = $request->product_name;
        }

        if($request->product_code) {
            $filters['product_code'] = $request->product_code;
        }

        if(isset($request->filter) && !empty($request->filter['warehouses'])) {
            $filters['warehouses'] = Warehouse::query()->whereIn('id',$request->filter['warehouses'])->pluck('name')->toArray();
        }

        if($request->product_types) {
            $product_type_arr = Product::PRODUCT_TYPES;
            $product_types = array_map(function ($item) use ($product_type_arr) {
                    return $product_type_arr[$item];
            }, $request->product_types);

            $filters['product_types'] = $product_types;
        }

        if($request->manufacture_ids) {
            $filters['manufactures'] = Manufacture::query()->whereIn('id', $request->manufacture_ids)->pluck('name')->toArray();
        }

        if($request->brand_ids) {
            $filters['brands'] = Brand::query()->whereIn('id', $request->brand_ids)->pluck('name')->toArray();
        }

        if($request->group_ids) {
            $filters['groups'] = Group::query()->whereIn('id', $request->group_ids)->pluck('name')->toArray();
        }

        if($request->supplier_ids) {
            $filters['suppliers'] = Supplier::query()->whereIn('id', $request->supplier_ids)->pluck('fullname')->toArray();
        }

        $result = WarehouseReportService::printInventoryByLocationReport($data, $filters);

        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_HANG_TON_THEO_VI_TRI)->firstOrFail();

        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    /** xuất excel báo cáo hàng thúc đẩy bán */
    public function exportLiquidationReport(Request $request)
    {
        $data = Product::liquidationReportSearchData($request)->get();

        return (new LiquidationReport())
            ->forData($data)
            ->download('bao_cao_hang_thuc_day_ban.xlsx');
    }

    /** in báo cáo hàng thúc đẩy bán */
    public function printLiquidationReport(Request $request)
    {
        $data = Product::liquidationReportSearchData($request)->get();
        $template = ReportTemplate::where('id', ReportTemplate::IN_BAO_CAO_HANG_THUC_DAY_BAN)->firstOrFail();

        $result['HEADER'] = Auth::user()->info->company->header;
        $result['NGUOI_LAP'] = auth()->user()->fullname;
        $result['CHI_TIET'] = $this->getPrintData($data);

        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print', compact('template'));
    }

    private function getPrintData($data)
    {
        $table = '';
        foreach ($data as $item) {
            $price = 0;
            $unit = '';

            if ($item->units()->count()) {
                $price_type = $item->units->first()->prices()->where('price_type_id', 1)->first();
                if (!$price_type) $price = 0;
                $price = $price_type->price * (100 - $item->rate_liquidation) / 100;

                $unit = $item->units->first()->name;
            }

            $table .= '<tr>';
            $table .= '<td>' . $item->product_name . '</td>';
            $table .= '<td>' . $item->product_code . '</td>';
            $table .= '<td>' . $item->model . '</td>';
            $table .= '<td>' . $unit . '</td>';
            $table .= '<td>' . $item->brand . '</td>';
            $table .= '<td>' . $item->total_qty . '</td>';
            $table .= '<td>' . $price . '</td>';
            $table .= '</tr>';
        }

        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center"><b>Tên hàng hóa</b></td>
                    <td style="text-align: center"><b>Mã hàng</b></td>
                    <td style="text-align: center"><b>Model</b></td>
                    <td style="text-align: center"><b>Đơn vị</b></td>
                    <td style="text-align: center"><b>Thương hiệu</b></td>
                    <td style="text-align: center"><b>Số lượng</b></td>
                    <td style="text-align: center"><b>Đơn giá</b></td>
                </tr>

            </thead>
            <tbody>'
            . $table .
            '</tbody>
        </table>';

        return $result;
    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\View\View
     * in thẻ kho
     */
    public function printStockCard(Request $request) {
        $data = Product::stockCardSearchData($request);
        $result['CHI_TIET'] = WarehouseReportService::getStockCardTable($data, $request);

        $result['TU_NGAY'] = $request->from_date ? Carbon::parse($request->from_date)->format('d/m/Y') : "";
        $result['DEN_NGAY'] = $request->to_date ? Carbon::parse($request->to_date)->format('d/m/Y') : "";

        $warehouseIds = @$request->filter['warehouses'] ?? [];
        $product = Product::query()->find($request->product_id);
        $result['KHO'] = Warehouse::query()->whereIn('id', $warehouseIds)
            ->select([DB::raw('CONCAT(code, " - ", name) as beutiname')])
            ->get()->implode('beutiname', ', ');
        $result['HANG_HOA'] = $product ? ($product->code. '-'. $product->name) : '';
        $result['NGAY'] = date('d');
        $result['THANG'] = date('m');
        $result['NAM'] = date('Y');

        $template = ReportTemplate::query()->findOrFail(ReportTemplate::BAO_CAO_THE_KHO);
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportStockCard(Request $request) {
        $data = Product::stockCardSearchData($request);

        $result['CHI_TIET'] =  WarehouseReportService::getStockCardTableForExcel($data, $request);
        $result['HEADER'] = FacadesAuth::user()->info->company->header;
        return (new StockCardExcel())
            ->forData($result, $request, $data)
            ->download('bao_cao_the_kho.xlsx');
    }

    public function filterStockPosition($data, $date) {
        // Tạo một collection từ mảng data
        $collection = collect($data);

        // Lọc ra các phần tử có created_at < date
        $filtered = $collection->where('created_at', '<', $date->format('Y-m-d H:i:s'));

        // Sắp xếp các phần tử theo created_at giảm dần
        $sorted = $filtered->sortByDesc('created_at');
        // Loại bỏ các phần tử trùng company_id và stock_position_id và lấy giá trị của collection
        $result = $sorted->unique(function ($item) {
            return $item['company_id'] . $item['stock_position_id'];
        })->values();
        return $result->toArray() ?? [];
    }

    public function selfInventoryReport() {
        // $permissions = [
        //     'is_all_company' => auth()->user()->can('Xem báo cáo hàng thừa thiếu sau tổng kiểm kê hàng hóa - theo tổng công ty'),
        //     'is_company' => auth()->user()->can('Xem báo cáo hàng thừa thiếu sau tổng kiểm kê hàng hóa - theo công ty'),
        //     'is_department' => auth()->user()->can('Xem báo cáo hàng thừa thiếu sau tổng kiểm kê hàng hóa - theo phòng ban'),
        // ];
        return view ('warehouse.warehouse_reports.inventories.self_inventory_report');
    }

    public function selfInventoryReportSearchData(Request $request) {
        $rule = [
            'date_from' => 'required|date_format:Y-m-d',
            'date_to' => 'required|date_format:Y-m-d|after_or_equal:date_from',
            'warehouse_ids' => 'nullable|array|min:1',
            'warehouse_ids.*' => 'required|exists:warehouses,id',
            'company_rental_ids' => 'nullable|array|min:1',
            'company_rental_ids.*' => 'required|exists:companies,id',
            'self_inventory_request_all_id' => 'nullable|exists:self_inventory_request_alls,id',
            'product_id' => 'nullable|exists:products,id'
        ];

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Lấy dữ liệu thất bại!', $validate->errors());
        }

        $data = SelfInventory::reportSearchData($request);
        $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);
        return $this->responseSuccess($paginate);

    }

    public function selfInventoryReportPrint(Request $request) {
        $request['date_from'] = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
        $request['date_to'] = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');

        $data = SelfInventory::reportSearchData($request);
        $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);

        $result['CHI_TIET'] = (new SelfInventory())->getTablePrintSelfInventoryReport($paginate);
        $result['TU_NGAY'] = Carbon::parse($request->date_from)->format('d/m/Y');
        $result['DEN_NGAY'] = Carbon::parse($request->date_to)->format('d/m/Y');
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_HANG_THUA_THIEU_SAU_TONG_KIEM_KE_HANG_HOA)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));

    }

    public function selfInventoryReportExport(Request $request) {
        $request['date_from'] = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
        $request['date_to'] = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');

        $data = SelfInventory::reportSearchData($request);
        $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);

        $result['CHI_TIET'] = (new SelfInventory())->getTable4ExcelSelfInventoryReport($paginate);
        $result['TITLE'] = 'Báo cáo hàng thừa thiếu sau tổng kiểm kê hàng hóa';
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['COLSPAN'] = 7;
        $result['WIDTH'] = 1050;
        $count = count($paginate);

        return (new SelfInventoryReportExcel())
            ->forData($result, $request, $count)
            ->download('bao_cao_hang_thua_thieu_sau_tong_kiem_ke_hang_hoa.xlsx');

    }
}
