<?php

namespace App\Http\Controllers\Warehouse;

use App\ExcelExports\BorrowIndexExcel;
use App\ExcelExports\PrepickIndexExcel;
use App\Http\Traits\ResponseTrait;
use App\Jobs\PrepickIndexMailJob;
use App\Model\Common\Company;
use App\Model\Common\ReportTemplate;
use App\Model\Warehouse\AccountingWarehouse;
use App\Services\Product\ProductStockService;
use App\Services\Warehouse\BorrowIndexReportService;
use App\Services\Warehouse\PrepickIndexReportService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Employee;
use App\ExcelExports\ProductImportDirectDetailExport;
use App\Model\Common\Department;
use App\Model\Common\Config;
use App\Model\Common\Part;
use App\Product;
use App\Model\Warehouse\Position;
use App\Model\Warehouse\Stock;
use App\Model\Warehouse\StockPositionDetail;
use App\Model\Warehouse\Warehouse;
use App\Model\Warehouse\WarehouseGroup;
use App\Model\Product\ProductUnit;
use App\Model\Warehouse\PrepickStock;
use App\Model\Warehouse\PrepickStockDetail;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\ProductExportRequestDetail;
use App\Model\Warehouse\WarehouseExportRequest;
use App\Model\Warehouse\WarehouseImportRequest;
use Illuminate\Validation\Rule;
use phpDocumentor\Reflection\PseudoTypes\NonEmptyLowercaseString;
use Yajra\DataTables\DataTables;
use Validator;
use DB;
use \stdClass;
use Response;
use \Carbon\Carbon;
use App\Model\Product\ProductModel;
use App\Model\Product\Brand;
use App\Model\Product\Manufacture;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Warehouse\PrepickDetail;
use App\Model\Warehouse\AccountingStock;
use App\Model\Warehouse\PrepickCancel;
use App\Model\Warehouse\PrepickLog;
use App\Model\Warehouse\ProductImport;
use App\Model\Warehouse\ProductImportDirectDetail;
use App\Model\Warehouse\ProductImportDirectDetailLog;
use App\Model\Warehouse\TransferProductAllocationDetail;
use Illuminate\Pagination\LengthAwarePaginator;

class WarehouseInfosController extends Controller
{
    use ResponseTrait;

    public function stockOfProducts(Request $request, ProductStockService $productStockService) {

        $data = $productStockService->getStockQty($request);
        return $this->responseSuccess($data);
    }

    public function accountingStockOfProduct(Request $request) {
        $json = new stdClass();
        $data = null;
        $employee_id = $request->employee_id ? $request->employee_id : Auth::user()->id;
        $accounting_warehouse_id = $request->accounting_warehouse_id ?? [];

        if (isset($request->product_id)) {
            $unit_id = isset($request->unit_id) ? $request->unit_id : null;

            $firm_contract = FirmContract::query()->where('id', $request->firm_contract_id)->first();
            if ($firm_contract && $firm_contract->is_zt) {
                $data = Product::getStockByContract($request->product_id, $accounting_warehouse_id, $unit_id, $employee_id, $request->firm_contract_id, null, true);
            } else {
                $params = [
                    'unit_id' => $unit_id,
                    'employee_id' => $employee_id,
                    'customer_id' => $request->customer_id,
                    'ignore_pending' => true
                ];
                $data = Product::getAccountingStockDetail($request->product_id, $accounting_warehouse_id, $params);
            }
        }

        $json->success = true;
        $json->data = $data;

        return Response::json($json);
    }

    public function joinStockOfProducts(Request $request) {
        $json = new stdClass();
        if ((!$request->warehouse_id && !$request->warehouse_group_id)) {
            $json->success = false;
            $json->message = "Thiếu thông tin";
            return Response::json($json);
        }
        $data = [];
        $employee_id = $request->employee_id ? $request->employee_id : Auth::user()->id;
        if ($request->warehouse_group_id) {
            $warehouse_ids = Warehouse::where('warehouse_group_id', $request->warehouse_group_id)->pluck('id')->toArray();
        } else {
            $warehouse_ids = [$request->warehouse_id];
        }
        if ($request->products) {
            foreach($request->products as $p) {
                if (isset($p['product_id'])) {
                    $unit_id = isset($p['unit_id']) ? $p['unit_id'] : null;
                    $product = Product::getJoinStockDetail($p['product_id'], $warehouse_ids, $unit_id, $employee_id, $request->customer_id);
                    array_push($data, $product);
                } else {
                    array_push($data, null);
                }
            }
        }
        $json->success = true;
        $json->data = $data;

        return Response::json($json);
    }

    // gửi lên warehouse_id hoặc company_id
    public function joinStockOfProductsByCompany(Request $request) {
        $json = new stdClass();
        if ((!$request->warehouse_id && !$request->company_id)) {
            $json->success = false;
            $json->message = "Thiếu thông tin";
            return Response::json($json);
        }
        $data = [];
        $employee_id = $request->employee_id ? $request->employee_id : Auth::user()->id;
        if ($request->company_id) {
            $warehouse_ids = Warehouse::getByCompany(null, $request->company_id);
        } else {
            $warehouse_ids = [$request->warehouse_id];
        }
        if ($request->products) {
            foreach($request->products as $p) {
                if (isset($p['product_id'])) {
                    $unit_id = isset($p['unit_id']) ? $p['unit_id'] : null;
                    $product = Product::getJoinStockDetail($p['product_id'], $warehouse_ids, $unit_id, $employee_id, $request->customer_id);
                    array_push($data, $product);
                } else {
                    array_push($data, null);
                }
            }
        }
        $json->success = true;
        $json->data = $data;

        return Response::json($json);
    }


    public function lotStockOfProducts(Request $request) {
        $json = new stdClass();
        if (!$request->details) {
            $json->success = false;
            $json->message = "Thiếu thông tin";
            return Response::json($json);
        }
        foreach ($request->details as $d) {
            if (!isset($d['position_id']) || !isset($d['import_lot_id']) || !isset($d['unit_id'])) {
                $json->success = false;
                $json->message = "Thiếu thông tin";
                return Response::json($json);
            }
        }
        $json->success = true;
        $data = [];
        foreach ($request->details as $d) {
            $item = StockPositionDetail::where('position_id', $d['position_id'])
                ->where('import_lot_id', $d['import_lot_id'])
                ->select(['id', 'position_id', 'import_lot_id', 'qty', 'product_id'])
                ->first();
            if ($item) {
                $unit = ProductUnit::where('product_id', $item->product_id)
                    ->where('unit_id', $d['unit_id'])
                    ->firstOrFail();
                $item->unit_qty = round($item->qty / $unit->unit_coefficient, 2);
                array_push($data, $item);
            }
        }
        $json->data = $data;
        return Response::json($json);
    }

    public function getLotsInPosition(Request $request) {
        $json = new stdClass();
        if (!$request->position_id || !$request->unit_id || !$request->product_id) {
            $json->success = false;
            $json->message = "Thiếu thông tin";
            return Response::json($json);
        }
        $json->success = true;
        $unit = ProductUnit::where('product_id', $request->product_id)
            ->where('unit_id', $request->unit_id)
            ->firstOrFail();
        $query = StockPositionDetail::query()->where('position_id', $request->position_id)
            ->where('stock_position_details.product_id', $request->product_id)
            ->leftJoin('warehouse_import_lots', 'warehouse_import_lots.id', '=', 'stock_position_details.import_lot_id')
            ->leftJoin('companies', 'warehouse_import_lots.company_id', '=', 'companies.id')

            ->where('stock_position_details.qty', '>', 0)
            ->select(['stock_position_details.product_id', 'stock_position_details.qty', 'import_lot_id',
                DB::raw('IF('.$unit->unit_coefficient.' != 1, FLOOR(stock_position_details.qty / '.$unit->unit_coefficient.'), stock_position_details.qty) as unit_qty'),
                'warehouse_import_lots.created_at', 'warehouse_import_lots.lot_number', 'warehouse_import_lots.id', 'companies.code as company_code']);
            if ($request->company_id) {
                $query->where('warehouse_import_lots.company_id', $request->company_id);
            }
            // else {
            //     $query->where('warehouse_import_lots.company_id', auth()->user()->info->company_id);
            // }
        $data = $query->get();
        $json->data = collect($data)->map(function ($item) {
            if (!str_contains($item->lot_number, $item->company_code)) {
                $item->lot_number = $item->company_code."-".$item->lot_number;
            }
            return $item;
        });
        return Response::json($json);
    }

    public function getPrepickDetails(Request $request) {
        $now = Carbon::now()->format('Y-m-d');
        $json = new stdClass();
        $json->success = true;
        $data = PrepickDetail::where('product_id', $request->product_id)->where('company_id', Auth::user()->info->company_id)
            ->with([
                'employee' => withInfo(true),
                'customer' => function($q) {
                    $q->select(['id', 'fullname', 'code']);
                }
            ])->select([
                '*',
                \Illuminate\Support\Facades\DB::raw('(CASE
                WHEN date(expire_date) > "'.$now.'" THEN 1
                WHEN date(expire_date) < "'.$now.'" THEN 2
                ELSE 3 END)
                as status'),
            ])
            ->orderBy('employee_id', 'ASC')
            ->orderBy('customer_id', 'ASC')
            ->where('qty', '>', 0);

        $config = Config::getConfig();
        if ($request->type == 'expiring') {
            // $data = $data->where('expire_date', '<=', addDays(Carbon::now()->startOfDay(), $config->warning_day))
            //     ->where('qty', '>', 0)
            //     ->where('employee_id', Auth::user()->id);
            $data = $data->whereRaw('? BETWEEN expire_date AND DATE_ADD(expire_date, INTERVAL ? DAY)', [$now, $config->warning_day])
                ->where('employee_id', Auth::user()->id);
        } else if ($request->type == 'accounting_expiring') {
            // $data = $data->where('expire_date', '<=', addDays(Carbon::now()->startOfDay(), $config->warning_day))
            //     ->where('qty', '>', 0);
            $data = $data->whereRaw('? BETWEEN expire_date AND DATE_ADD(expire_date, INTERVAL ? DAY)', [$now, $config->warning_day]);
        }

        if (!empty($request->department)) {
            $data = $data->whereIn('employee_id', Department::getMembers($request->department));
        }

        if (!empty($request->employee)) {
            $data = $data->where('employee_id', $request->employee);
        }

        if (!empty($request->status)) {
            if($request->status == 1) {
                $data = $data->where('expire_date', '>', $now);
            } elseif ($request->status == 2) {
                $data = $data->where('expire_date', '<', $now);
            } elseif ($request->status == 3) {
                $data = $data->where('expire_date', '=', $now);
            }
        }

        $data = $data->get();
        $json->data = $data;
        return Response::json($json);
    }

    public function getPrepickEmployeeDetails(Request $request) {
        $now = Carbon::now()->format('Y-m-d');
        $json = new stdClass();
        $json->success = true;
        $data = PrepickDetail::where('product_id', $request->product_id)->where('employee_id', Auth::user()->id)
            ->with([
                'employee' => withInfo(true),
                'customer' => function($q) {
                    $q->select(['id', 'fullname', 'code']);
                }
            ])->select([
                '*',
                \Illuminate\Support\Facades\DB::raw('(CASE
                WHEN date(expire_date) > "'.$now.'" THEN 1
                WHEN date(expire_date) < "'.$now.'" THEN 2
                ELSE 3 END)
                as status'),
            ])
            ->orderBy('employee_id', 'ASC')
            ->orderBy('customer_id', 'ASC')
            ->groupBy('product_id', 'employee_id', 'company_id')
            ->where('qty', '>', 0);

        if (!empty($request->company)) {
            $data = $data->where('company_id', $request->company);
        }

        if (!empty($request->status)) {
            if($request->status == 1) {
                $data = $data->where('expire_date', '>', $now);
            } elseif ($request->status == 2) {
                $data = $data->where('expire_date', '<', $now);
            } elseif ($request->status == 3) {
                $data = $data->where('expire_date', '=', $now);
            }
        }

        $data = $data->get();
        $json->data = $data;
        return Response::json($json);
    }

    public function getHistoryPrepickDetails(Request $request) {
        $now = Carbon::now()->format('Y-m-d');
        $json = new stdClass();
        $json->success = true;
        $ids = PrepickDetail::where(['product_id'=>$request->product_id, 'company_id'=> $request->company_id, 'customer_id'=> $request->customer_id, 'employee_id'=> $request->employee_id])->pluck('id')->toArray();
        $logs = PrepickLog::whereIn('prepick_detail_id', $ids)
            ->with(['objectable', 'prepick_detail.objectable'])
            ->orderBy('created_at')
            ->get();
        $logs = $logs->map(function ($log) {
            if ($log->objectable_type == null) {
                $log->link = $log->prepick_detail->objectable->link;
            }
            if ($log->objectable_type == 'App\Model\Warehouse\ProductImportDetail' ||
            $log->objectable_type == 'App\Model\Warehouse\PrepickExtendRequestDetail' ||
            $log->objectable_type == 'App\Model\Warehouse\WarehousePrepickRequestDetail' ||
            $log->objectable_type == 'App\Model\Warehouse\PrepickTransfer2Detail' ||
            $log->objectable_type == 'App\Model\Warehouse\ProductExportDetailAccounting' ||
            $log->objectable_type == TransferProductAllocationDetail::class) {
                $log->link = $log->objectable->parent->link;
            }
            if ($log->objectable_type == 'App\Model\Warehouse\ProductImportDetailCustomer') {
                $log->link = ProductImport::findOrFail($log->objectable->parent->parent_id)->link;
            }
            if ($log->objectable_type == 'App\Model\Warehouse\PrepickCancel' || $log->objectable_type == 'App\Model\Warehouse\PrepickTransfer2') {
                $log->link = $log->objectable->link;
            }
            return $log;
        });

        $json->data = $logs;
        return Response::json($json);
    }

    public function searchProductPosition(Request $request)
	{
		$positions = Position::searchWithProduct($request);
        return Datatables::of($positions)
            ->addColumn('code_select', function ($position) {
                return '<a href="javascript:void(0)">'.$position->code.'</a>';
            })
            ->addColumn('house', function ($position) {
                return $position->house_name ?? '';
            })
            ->editColumn('row', function ($position) {
                return $position->row_name ?? '';
            })
            ->editColumn('space', function ($position) {
                return $position->space_name ?? '';
            })
            ->addColumn('qty_text', function($position) {
                if ($position->unit_coefficient != 1) {
                    return $position->qty ? formatCurrency(floor($position->qty / $position->unit_coefficient))." ".$position->unit_name : '-';
                }
                return $position->qty ? formatCurrency($position->qty, 2)." ".$position->unit_name : '-';
            })
            ->addColumn('unit_qty', function($position) {
                if ($position->unit_coefficient != 1) {
                    return $position->qty ? floor($position->qty / $position->unit_coefficient) : 0;
                }
                return $position->qty ? $position->qty : 0;
            })
            ->rawColumns(['code_select'])
            ->addIndexColumn()
            ->make(true);
    }

    public function getQtyPositionProduct(Request $request) {
        $position = Position::searchWithProduct($request)->first();

        return $this->responseSuccess($position);
    }

    public function getQtyPositionProducts(Request $request) {
        $positions = [];
        foreach ($request->products as $product) {
            $positions[] = Position::getQtyProduct($product['product_id'] , $product['unit_id'], $request->position_id)
                ->get()->map(function ($item) use ($product) {
                    $item->unit_qty = $item->qty ? floor($item->qty / $item->unit_coefficient) : 0;
                    $item->product_id = $product['product_id'];
                    return $item;
                })
                ->first();
        }

        return $this->responseSuccess($positions);
    }

    public function prepickDetailSearchData(Request $request)
	{
        $result = PrepickDetail::from('prepick_details as pd')
            ->with([
                'customer' => function($q) {
                    $q->select(['id', 'code', 'fullname']);
                }
            ])
            ->select(['pd.*'])
            ->where('pd.qty', '>', 0);

        if ($request->type == 'accounting') {

        } else {
            $result = $result->where('pd.employee_id', Auth::user()->id);
        }

        if (!empty($request->employee_id)) {
            $result = $result->where('pd.employee_id', $request->employee_id);
        }

        if (!empty($request->customer_id)) {
            $result = $result->where('pd.customer_id', $request->customer_id);
        }

        if (!empty($request->product_id)) {
            $result = $result->where('pd.product_id', $request->product_id);
        }

        return Datatables::of($result)
            ->addIndexColumn()
            ->make(true);
    }

    public function prepickIndex() {
        // $models = ProductModel::select(['id', 'name'])->where('status', 1)->orderBy('name', 'ASC')->get();
        $brands = Brand::select(['id', 'name'])->where('status', 1)->orderBy('name', 'ASC')->get();
        $user = \Auth::user();
        if ($user->isRole('Tổng giám đốc')) {
            $departments = Department::where('status', 1)->select(['id', 'name', 'company_id'])->get();
        } else {
            $departments = Auth::user()->departments_of_company;
        }

        return view('warehouse.warehouses.prepickIndex', compact(['departments', 'brands']));
    }

    public function prepickEmployee() {
        $models = ProductModel::select(['id', 'name'])->where('status', 1)->orderBy('name', 'ASC')->get();
        $brands = Brand::select(['id', 'name'])->where('status', 1)->orderBy('name', 'ASC')->get();
        $user = \Auth::user();
        $company_ids = array_unique(PrepickDetail::query()->from('prepick_details as pds')
            ->where('pds.employee_id', Auth::user()->id)
            ->groupBy('pds.product_id', 'pds.employee_id', 'pds.company_id')
            ->where('pds.qty', '>', 0)->pluck('pds.company_id')->toArray());

        return view('warehouse.warehouses.prepickEmployee', compact(['models', 'brands', 'company_ids']));
    }



    public function expiringPrepick() {
        $models = ProductModel::select(['id', 'name'])->where('status', 1)->orderBy('name', 'ASC')->get();
        $brands = Brand::select(['id', 'name'])->where('status', 1)->orderBy('name', 'ASC')->get();
        $warehouses = Auth::user()->accounting_warehouses;
        return view('warehouse.warehouses.expiringPrepick', compact(['warehouses', 'models', 'brands']));
    }

    public function accountingExpiringPrepick() {
        $models = ProductModel::select(['id', 'name'])->where('status', 1)->orderBy('name', 'ASC')->get();
        $brands = Brand::select(['id', 'name'])->where('status', 1)->orderBy('name', 'ASC')->get();
        $warehouses = Auth::user()->accounting_warehouses;
        $departments = Auth::user()->departments_of_company;
        return view('warehouse.warehouses.accountingExpiringPrepick', compact(['warehouses', 'departments', 'models', 'brands']));
    }


    public function prepickSearchData(Request $request) {
        $json = new stdClass();
        $json->success = true;
        $json->draw = $request->draw;

        $products = PrepickDetail::searchByFilter($request);

        $products = $products->orderBy('p.name', 'ASC')
            ->paginate($request->per_page, '', 'page', $request->current_page);
        $json->data = $products;
        return Response::json($json);
    }

    public function prepickEmployeeSearchData(Request $request) {
        $json = new stdClass();
        $json->success = true;
        $json->draw = $request->draw;

        $products = PrepickDetail::searchByFilterEmployee($request);

        $products = $products->orderBy('p.name', 'ASC')
            ->paginate($request->per_page, '', 'page', $request->current_page);
        $json->data = $products;
        return Response::json($json);
    }

    public function productImportDirectDetails() {
        $models = ProductModel::select(['id', 'name'])->where('status', 1)->orderBy('name', 'ASC')->get();
        $brands = Brand::select(['id', 'name'])->where('status', 1)->orderBy('name', 'ASC')->get();
        $manufactures = Manufacture::select(['id', 'name'])->where('status', 1)->orderBy('name', 'ASC')->get();
        $user = \Auth::user();
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo tồn hàng nhập xuất thẳng theo nhân viên - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo tồn hàng nhập xuất thẳng theo nhân viên - công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo tồn hàng nhập xuất thẳng theo nhân viên - phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo tồn hàng nhập xuất thẳng theo nhân viên - bộ phận'),
        ];

        return view('warehouse.warehouses.productImportDirectDetails', compact(['manufactures', 'models', 'brands', 'permissions']));
    }

    public function productImportDirectDetailSearchData(Request $request) {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo tồn hàng nhập xuất thẳng theo nhân viên - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo tồn hàng nhập xuất thẳng theo nhân viên - công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo tồn hàng nhập xuất thẳng theo nhân viên - phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo tồn hàng nhập xuất thẳng theo nhân viên - bộ phận'),
        ];

        $service = new ProductImportDirectDetail();
        // Get group
        $datas = $service->getData($request, $permissions);
        $total = [
            'qty' => $datas->sum('qty') ?? 0,
        ];
        $paginate = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $collection = $service->render($paginate->getCollection(), $request);
        $paginate->setCollection($collection);
        $result = [
            'draw' => $request->draw,
            'total' => $total,
        ];
        $result['data'] = $paginate;

        return $this->responseSuccess($result);
    }

    public function productImportDirectDetailsPrint(Request $request) {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo tồn hàng nhập xuất thẳng theo nhân viên - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo tồn hàng nhập xuất thẳng theo nhân viên - công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo tồn hàng nhập xuất thẳng theo nhân viên - phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo tồn hàng nhập xuất thẳng theo nhân viên - bộ phận'),
        ];

        $service = new ProductImportDirectDetail();
        // Get group
        $datas = $service->getData($request, $permissions);
        $total = [
            'qty' => $datas->sum('qty') ?? 0,
        ];
        $paginate = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $collection = $service->render($paginate->getCollection(), $request);
        $paginate->setCollection($collection);
        $json = [
            'total' => $total,
        ];
        $json['data'] = $paginate;

        $result['CHI_TIET'] = ProductImportDirectDetail::printDataTable($json);
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_THUC_HIEN_KE_HOACH_BAN_HANG_THEO_NHAN_VIEN_PHONG_BAN)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function productImportDirectDetailsExport(Request $request) {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo tồn hàng nhập xuất thẳng theo nhân viên - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo tồn hàng nhập xuất thẳng theo nhân viên - công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo tồn hàng nhập xuất thẳng theo nhân viên - phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo tồn hàng nhập xuất thẳng theo nhân viên - bộ phận'),
        ];

        $service = new ProductImportDirectDetail();
        // Get group
        $datas = $service->getData($request, $permissions);
        $total = [
            'qty' => $datas->sum('qty') ?? 0,
        ];
        $paginate = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $collection = $service->render($paginate->getCollection(), $request);
        $paginate->setCollection($collection);
        $json = [
            'total' => $total,
        ];
        $json['data'] = $paginate;

        $result['CHI_TIET'] = ProductImportDirectDetail::printDataTable($json);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Báo cáo tồn hàng nhập xuất thẳng theo nhân viên';
        $result['COLSPAN'] = 7;

        return (new ProductImportDirectDetailExport())
            ->forData($result)
            ->download('bao_cao_ton_hang_nhap_xuat_thang_theo_nhan_vien.xlsx');
    }

    public function borrowIndex() {
        $warehouses = Auth::user()->accounting_warehouses;
        $departments = Auth::user()->departments_of_company;
        return view('warehouse.warehouses.borrowIndex', compact(['warehouses', 'departments']));
    }

    public function expiringBorrow() {
        $warehouses = Auth::user()->accounting_warehouses;
        $departments = Auth::user()->departments_of_company;
        return view('warehouse.warehouses.expiringBorrow', compact(['warehouses', 'departments']));
    }

    public function accountingExpiringBorrow() {
        $warehouses = Auth::user()->accounting_warehouses;
        $departments = Auth::user()->departments_of_company;
        return view('warehouse.warehouses.accountingExpiringBorrow', compact(['warehouses', 'departments']));
    }

    public function accountingExpiredBorrow() {
        $warehouses = Auth::user()->accounting_warehouses;
        $departments = Auth::user()->departments_of_company;
        return view('warehouse.warehouses.accountingExpiredBorrow', compact(['warehouses', 'departments']));
    }

    public function borrowSearchData(Request $request) {
        $json = new stdClass();
        $json->success = true;
        $json->draw = $request->draw;
        $config = Config::getConfig();
        $now = Carbon::now()->format('Y-m-d');

        $result = ProductExportRequest::from('product_export_requests as per')
            ->join('warehouse_export_requests as wer', 'wer.product_export_request_id', '=', 'per.id')
            ->join('warehouses as w', 'wer.warehouse_id', '=', 'w.id')
            ->where('per.type', ProductExportRequest::XUAT_MUON)
            ->where('per.borrow_status', ProductExportRequest::DA_MUON)
            ->select([
                'per.id', 'per.code', 'w.code as warehouse_code', 'w.name as warehouse_name',
                'per.return_date', 'per.borrow_date', 'per.created_by',
                DB::raw('(CASE
                WHEN date(per.return_date) > "'.$now.'" THEN 1
                WHEN date(per.return_date) < "'.$now.'" THEN 2
                ELSE 3 END)
                as status'),
            ])
            ->with([
                'products' => function($q) {
                    $q->whereRaw('base_exported_qty > borrow_returned_qty')->select(['*', DB::raw('base_exported_qty - borrow_returned_qty as remain_qty')]);
                },
                'employee_create' => withInfo(true)
            ]);

        if ($request->type == 'expiring') {
            $result = $result->where('per.return_date', '<=', addDays(Carbon::now()->startOfDay(), $config->warning_day))
                ->where('per.created_by', Auth::user()->id);
        } else if ($request->type == 'accounting_expiring') {
            $result = $result->where('per.return_date', '<=', addDays(Carbon::now()->startOfDay(), $config->warning_day));
        } else if ($request->type == 'accounting_expired') {
            $result = $result->where('per.return_date', '<', Carbon::now()->startOfDay());
        }

        if (!empty($request->warehouse)) {
            $result = $result->where('wer.warehouse_id', $request->warehouse);
        }

        if (!empty($request->department)) {
            $result = $result->whereIn('per.created_by', Department::getMembers($request->department));
        }

        if (!empty($request->employee)) {
            $result = $result->where('per.created_by', $request->employee);
        }

        if (!empty($request->product_name)) {
            $ids = ProductExportRequestDetail::where('product_name', 'like', '%'.$request->product_name.'%')->pluck('parent_id')->toArray();
            $result = $result->whereIn('per.id', $ids);
        }

        if (!empty($request->product_code)) {
            $ids = ProductExportRequestDetail::where('code', 'like', '%'.$request->product_code.'%')->pluck('parent_id')->toArray();
            $result = $result->whereIn('per.id', $ids);
        }

        if (!empty($request->model)) {
            $ids = ProductExportRequestDetail::where('model_name', 'like', '%'.$request->model.'%')->pluck('parent_id')->toArray();
            $result = $result->whereIn('per.id', $ids);
        }

        if (!empty($request->brand)) {
            $ids = ProductExportRequestDetail::where('brand_id', $request->brand)->pluck('parent_id')->toArray();
            $result = $result->whereIn('per.id', $ids);
        }

        if (!empty($request->status)) {
            if($request->status == 1) {
                $result = $result->where('per.return_date', '>', $now);
            } elseif ($request->status == 2) {
                $result = $result->where('per.return_date', '<', $now);
            } elseif ($request->status == 3) {
                $result = $result->where('per.return_date', '=', $now);
            }
        }

        $result = $result->orderBy('per.created_at', 'ASC')
            ->paginate($request->per_page, '', 'page', $request->current_page);

        $json->data = $result;
        return Response::json($json);
    }

    public function activities() {
        $data = Warehouse::getActivities(Auth::user()->stocker_warehouse_ids);
        return view('warehouse.warehouses.activities', compact(['data']));
    }

	public function arrivedNotifies() {
        return view('warehouse.warehouses.arrivedNotifies', compact([]));
    }

    public function checkAndAutoFillPositionLot(Request $request)
    {
        if (!$request->unit_id || !$request->product_id || !$request->company_id) {
            return $this->responseErrors('Thiếu thông tin');
        }
        $positions = Position::searchWithProduct($request)->get();
        if ($positions->count() == 1) {
            $request->position_id = $positions[0]->id;

            $unit = ProductUnit::where('product_id', $request->product_id)
                ->where('unit_id', $request->unit_id)
                ->firstOrFail();
            $lots = StockPositionDetail::query()->where('position_id', $request->position_id)
                ->where('stock_position_details.product_id', $request->product_id)
                ->leftJoin('warehouse_import_lots', 'warehouse_import_lots.id', '=', 'stock_position_details.import_lot_id')
                ->where('warehouse_import_lots.company_id', $request->company_id)
                ->where('stock_position_details.qty', '>', 0)
                ->select(['stock_position_details.product_id', 'stock_position_details.qty', 'import_lot_id',
                    DB::raw('ROUND(stock_position_details.qty / '.$unit->unit_coefficient.', 2) as unit_qty'),
                    'warehouse_import_lots.created_at', 'warehouse_import_lots.lot_number', 'warehouse_import_lots.id']);
                if ($request->firm_contract_id) {
                    $firm = FirmContract::query()->where('id', $request->firm_contract_id)->first();
                    if ($firm->is_zt) {
                        $lots->leftJoin('warehouse_imports', 'warehouse_imports.id', '=', 'warehouse_import_lots.parent_id')
                        ->where('warehouse_imports.firm_contract_id', $request->firm_contract_id);
                    }
                }
                $lots = $lots->get();
            if ($lots->count() == 1) {
                return $this->responseSuccess([
                    'position' => $positions[0],
                    'lot' => $lots[0],
                ]);
            } else {
                return $this->responseErrors();
            }
        } else {
            return $this->responseErrors();
        }
    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\View\View
     * in báo cáo hàng mượn
     */
    public function printBorrowIndex(Request $request)
    {
        $borrowIndexService = new BorrowIndexReportService();
        $data['CHI_TIET'] = $borrowIndexService->getTable4Print($request);
        $data['NGAY'] = date('d-m-Y');

        if (@$request->printType && $request->printType == 'expiringBorrow') {
            $temp = ReportTemplate::BAO_CAO_DANH_SACH_HANG_SAP_HET_HAN_MUON;
        }else {
            $temp = ReportTemplate::BAO_CAO_DANH_SACH_HANG_MUON;
        }

        $template = ReportTemplate::where('id', $temp)->firstOrFail();
        $template = fillReport($template->template, $data);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\Response|\Symfony\Component\HttpFoundation\BinaryFileResponse
     * xuất báo cáo hàng mượn
     */
    public function exportBorrowIndex(Request $request)
    {
        $borrowIndexService = new BorrowIndexReportService();
        list($table, $count) = $borrowIndexService->getTable($request);
        $data['CHI_TIET'] = $table;
        $data['count'] = $count;
        $data['HEADER'] = \Auth::user()->info->company->header;

        if (@$request->printType && $request->printType == 'expiringBorrow') {
            $data['title'] = 'BÁO CÁO DANH SÁCH HÀNG SẮP HẾT HẠN MƯỢN';
            $filename = 'danh_sach_hang_sap_het_han_muon.xlsx';
        }else {
            $data['title'] = 'BÁO CÁO DANH SÁCH HÀNG MƯỢN';
            $filename = 'danh_sach_hang_muon.xlsx';
        }

        return (new BorrowIndexExcel())
            ->forData($data)
            ->download($filename);
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\Response|\Symfony\Component\HttpFoundation\BinaryFileResponse
     * xuất báo cáo hàng giữ
     */
    public function exportPrepickIndex(Request $request)
    {
        $prepickIndexService = new PrepickIndexReportService();

        if ($prepickIndexService->getData($request)->count() < 400) {
            list($result, $count) = $prepickIndexService->getTable($request);
            $data['CHI_TIET'] = $result;
            $data['COUNT'] = $count;
            $data['HEADER'] = \Auth::user()->info->company->header;
            return (new PrepickIndexExcel())
                ->forData($data)
                ->download('danh_sach_hang_giu.xlsx');
        } else {
            $user = auth()->user();
            PrepickIndexMailJob::dispatch($user, $request);
            $message = array(
                "message" => "Danh sách hàng giữ sẽ được gửi về mail sau ít phút!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        }
    }


    /**
     * @param Request $request
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\View\View
     * in báo cáo hàng giữ
     */
    public function printPrepickIndex(Request $request)
    {
        $prepickIndexService = new PrepickIndexReportService();
        $data['CHI_TIET'] = $prepickIndexService->getTable4Print($request);
        $data['NGAY'] = date('d-m-Y');
        $data['HEADER'] = \Auth::user()->info->company->header;

        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_HANG_XUAT_GIU)->firstOrFail();
        $template = fillReport($template->template, $data);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }
}
