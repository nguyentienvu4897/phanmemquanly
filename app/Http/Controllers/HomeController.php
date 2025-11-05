<?php

namespace App\Http\Controllers;

use App\Model\Accounting\BillCommissionSettlementQuarter;
use App\Model\Assign\AssignEmployeeBallot;
use App\Model\Order\AssignDepartmentBallot\AssignHistory;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\OtherDeliveryTrip;
use App\Model\Customers\BillAssign;
use App\Model\Customers\WrServiceQuotation;
use App\Model\IncomeExpenditure\BillAdjustDeptRequest;
use App\Model\IncomeExpenditure\BillIncome;
use App\Model\IncomeExpenditure\BillIncomeRequest;
use App\Model\IncomeExpenditure\BillPayment;
use App\Model\IncomeExpenditure\BillPaymentRequest;
use App\Model\Order\AssignDepartmentBallot\AssignDepartmentBallot;
use App\Model\Order\InlandOrderSummaryNew;
use App\Model\Order\InlandPurchaseInvoice;
use App\Model\Plan\Market\MarketCompanyPlan;
use App\Model\Plan\Market\MarketDepartmentPlan;
use App\Model\Plan\Market\MarketEmployeePlan;
use App\Model\Plan\SalesCompanyPlan;
use App\Model\Plan\SalesDepartmentPlan;
use App\Model\Plan\SalesEmployeePlan;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\LiquidationContract;

use App\Model\Sale\LiquidationRecord;

use App\Model\Sale\MonthlyCommissionAccountingRequest;
use App\Model\Sale\ProjectAnalysis\ProjectAnalysis;
use App\Model\Sale\ServiceAccountingRequest;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\ServiceExportRequest;
use App\Model\Sale\SettlementContract;
use App\Model\Warehouse\BorrowSellRequest;
use App\Model\Warehouse\BorrowExtendRequest;
use App\Model\Warehouse\PrepickExtendRequest;
use App\Model\Warehouse\PrepickTransfer2;
use App\Model\Warehouse\ProductTransferRequest;
use App\Model\Warehouse\WarehouseTransfer;
use App\Model\Warehouse\PrepickCancelRequest;
use Illuminate\Http\Request;
use App\Employee;
use App\Model\Common\Department;
use \Carbon\Carbon;
use App\Quotation;
use App\Contract;
use App\Product;
use App\Model\Product\TmpProduct;
use App\Model\Product\Category;
use App\Model\Common\Company;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\WarehouseExport;
use App\Model\Warehouse\ProductImportRequest;
use App\Model\Warehouse\WarehouseImport;
use App\Model\Warehouse\WarehouseExportRequest;
use App\Model\Warehouse\WarehouseImportRequest;
use App\Model\Warehouse\ProductPrepickRequest;
use App\Model\Warehouse\JoinExportRequest;
use App\Model\Warehouse\Stock;
use App\Model\Order\OrderRequest2;
use App\Model\Order\OrderSummary2;
use App\Model\Order\BuyRequest;
use App\Model\Order\BuyContract2;
use App\Model\Order\InlandOrderRequest;
use App\Model\Order\InlandBuyContract;
use App\Model\Order\InlandOrderRequest2;
use App\Model\Order\InlandOrderSummary2;
use App\Model\Order\InlandBuyContract2;
use App\Model\Order\RuleInlandBuyContract;
use App\Model\Order\PriceAskingRequest;
use App\Model\Order\PriceCalculateRequest;
use App\Model\Order\DeliveryCostAskingRequest;
use App\Model\Sale\ContractAnnex;
use App\Model\Sale\ContractTermAnnex;
use App\Model\Sale\ProjectQuotation;
use App\Model\Warehouse\OrderImportRequest;
use App\Model\Common\DeliveryCostSummary;
use App\Model\Customers\AssemblyRequest;
use App\Model\Customers\AssignOtherRequest;
use App\Model\Customers\WarrantyRepairHandleRequest;
use App\Model\Customers\WarrantyRepairRequest;
use App\Model\Customers\WrAccountingServiceRequest;
use App\Model\Customers\WrAssignTask;
use App\Model\Customers\WrImportResult;
use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrServiceContractExtendProductService;
use App\Model\Customers\WrServiceContractProduct;
use App\Model\Order\FirmWarrantyConfirms\FirmWarrantyConfirm;
use App\Model\Order\FirmWarrantyRequests\FirmWarrantyRequest;
use App\Model\Order\FirmWarrantys\FirmWarranty;
use App\Model\Order\InlandBuyContractNew;
use App\Model\Order\PurchaseInvoice;
use App\Model\Order\RootOrderRequest;
use App\Model\Common\Tutorial;
use App\Model\Customers\WrServiceQuotationExtendProduct;
use App\Model\Customers\WrServiceQuotationProduct;
use App\Model\Division\Employee\DivisionMarketDepartmentEmployee;
use App\Model\IncomeExpenditure\AdditionAccountingRequest;
use App\Model\Sale\BuyServiceAccounting;
use App\Model\Sale\BuyServiceAccountingRequest;
use App\Model\Sale\BuyServiceContract;
use App\Model\Sale\BuyServiceRequest;
use App\Model\Website\Post;
use Illuminate\Support\Facades\Cache;
use stdClass;
use Response;
use Auth;
use DB;
use Mail;
// use App\Contract;
use App\Model\Warehouse\WarehousePrepickRequest;
use App\Model\Warehouse\WarehousePrepickRequestDetail;
// use App\Model\Warehouse\ProductPrepickRequest;
use App\Model\Warehouse\ProductPrepickRequestDetail;
use App\Model\Warehouse\PrepickLog;
// use App\Quotation;
use App\Model\Sale\ContractHasQuotation;
use App\Model\Sale\ContractAccounting;
use App\Model\Sale\ProjectContract;
use App\Model\ShippingQuote\SummaryShippingPrice;
use App\Model\Target\Department\BusinessTargetForDepartment;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\AccountingStockLog;
use App\Model\Warehouse\BorrowExportRequest;
use App\Model\Warehouse\CustomDeclaration;
use App\Model\Warehouse\DeliveryTrip;
use App\Model\Warehouse\Inventory\WarehouseInventoryExport;
use App\Model\Warehouse\Inventory\WarehouseInventoryImport;
use App\Model\Warehouse\PositionInventory;
use App\Model\Warehouse\PrepickDetail;
use App\Model\Warehouse\ProductExportRequestDetail;
use App\Model\Warehouse\ProductImportDirectDetail;
use App\Model\Warehouse\ProductImportDirectTransfer;
use App\Model\Warehouse\SelfInventory;
// use App\Model\Warehouse\WarehouseExportRequest;
// use App\Model\Warehouse\WarehouseExport;
use App\Model\Warehouse\StockLog;
use App\Model\Warehouse\WarehouseExportLotDetail;
use App\Model\Warehouse\WarehouseExportLot;
use App\Model\Warehouse\StockPositionLog;
use App\Model\Warehouse\TmpWarehouseExportLotDetail;
use App\Model\Warehouse\WarehouseStocker;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
//        $this->middleware('auth');
    }

    public function testMail()
    {
        Mail::send('test_mail',[], function($msg) {
            $msg->from('admin@tanphat.com','test_mail');
            $msg->to('namdangit@gmail.com','Test mail erp')->subject('mail erp!');

        });
    }

    public function RepairDataWarehouse ()
    {
        // check lệch tồn tổng vs Tồn Công ty
        // $sub = Stock::query()
        //     ->select([
        //         'stock_id',
        //         DB::raw("sum('qty as total_company_qty')"),
        //     ])
        //     ->from('stock_of_companies')
        //     ->groupBy('stock_id');
        // $stock = Stock::query()
        //         ->select(['st.id','st.total_qty'])
        //         ->from('stocks as st');

        // $stock = $stock->leftJoinSub($sub,'sub', function($join) {
        //     $join->on('sub.stock_id','=','st.id');
        //     $join->whereRaw('sub.total_company_qty != st.total_qty');
        // })->select([
        //     'sub.stock_id',
        //     'st.total_qty',
        //     'sub.total_company_qty'
        // ])->get();

        // dd($check);
        // Update các phiếu DNXK, PXK bị sai company_id
        $results1 = WarehouseExport::query()
            ->select(['we.id as we_id','wer.id as wer_id','per.company_id as company_id'])
            ->from('warehouse_exports as we')
            ->leftJoin('warehouse_export_requests as wer','we.warehouse_export_request_id','=','wer.id')
            ->leftJoin('product_export_requests as per','wer.product_export_request_id','=','per.id')
            ->whereRaw('per.company_id != we.company_id')
            ->get();
        // dd($results1);
        foreach($results1 as $r) {
            WarehouseExport::where('id', $r->we_id)->update(['company_id' => $r->company_id]);
            WarehouseExportRequest::where('id', $r->wer_id)->update(['company_id' => $r->company_id]);
        }
        // Update warehouse_export_lots, stock_logs, stock_position_logs
        $results = WarehouseExport::query()
                ->select(['we.id','wel.id as wel_id', 'we.company_id','wed.id as wed_id','stl.id as stl_id','stp.id as stp_id'])
                ->from('warehouse_exports as we')
                ->leftJoin('warehouse_export_lots as wel','wel.parent_id','=','we.id')
                ->leftJoin('warehouse_export_lot_details as wed','wed.parent_id','=','wel.id')
                ->leftJoin('stock_logs as stl','stl.objectable_id','=','wel.id')
                ->leftJoin('stock_position_logs as stp','stp.objectable_id','=','wed.id')
                ->whereRaw('wel.company_id != stp.company_id')
                ->where('stl.objectable_type','App\Model\Warehouse\WarehouseExportLot')
                ->where('stp.objectable_type','App\Model\Warehouse\WarehouseExportLotDetail')
                ->orderBy('id','ASC')->get();
        foreach($results as $r) {
            StockLog::where('id', $r->stl_id)->update(['company_id' => $r->company_id]);
            StockPositionLog::where('id', $r->stp_id)->update(['company_id' => $r->company_id]);
            WarehouseExportLot::where('id',$r->wel_id)->update(['company_id' => $r->company_id]);
        }

        $results = WarehouseExportLot::query()
                ->select('wel.id','wel.company_id','stl.id as stl_id')
                ->from('warehouse_export_lots as wel')
                ->leftJoin('stock_logs as stl','stl.objectable_id','=','wel.id')
                ->where('stl.objectable_type','App\Model\Warehouse\WarehouseExportLot')
                ->whereRaw('wel.company_id != stl.company_id')
                ->orderBy('id','ASC')->get();
                // dd($results);
        foreach($results as $r) {
            $stock_log = StockLog::where('id', $r->stl_id)->update(['company_id' => $r->company_id]);
        }

        return "Ok";
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
//        $currentHour = Carbon::now()->hour;
//        if ($currentHour >= 8 && $currentHour < 10) {
//            return redirect(route('contractIndex'));
//        }

        $companies = Company::where('status', 1)->select(['id', 'name'])->get();
        $categories = Category::where('parent_id', NULL)->where('status', 1)->get();

        $department_ids = EmployeeManageDepartment::where('employee_id', Auth::user()->id)->pluck('department_id')->toArray();
        $departments = Department::query()->whereIn('id', $department_ids)->get();
        $tutorials = Tutorial::orderBy('created_at','DESC')->get();
        $posts = Post::where('notify',0)->where('price_change_notify','<>',1)->orderBy('created_at','DESC')->take(18)->get();
        $notifys = Post::where('notify',1)->orderBy('created_at','DESC')->take(9)->get();
        $price_change_notifys = Post::where('price_change_notify',1)->orderBy('created_at','DESC')->take(20)->get();

        $data = Auth::user()->dashboard_infos;

        return view('home', compact(['data', 'categories', 'companies', 'departments','tutorials','posts','notifys','price_change_notifys']));
    }

    public function updateData($id)
    {
        $contract = Contract::where('id',$id)->first();
        // Xoá báo giá
        foreach($contract->quotations as $quotation) {
            // Xem có báo giá con
            $child_quotation = $quotation->child()->first();
            if($child_quotation) {
                $child_quotation->products()->delete();
                $child_quotation->delete();
            }

            // Xoa bao gia
            $quotation->products()->delete();
            $quotation->costs()->delete();

            // $quotation->contact()->delete();
            ContractHasQuotation::where('quotation_id',$quotation->id)->delete();
            $quotation->delete();
        };
        ContractHasQuotation::where('contract_id',$contract->id)->delete();
        // Xoá bảng phương thức tt
        $contract->payments()->delete();
        // Xoá bảng sản phẩm hđ
        $contract->products()->delete();
        $contract->final_products()->delete();
        // Xoa chi phi
        $contract->costs()->delete();
        // Xoá hỗ trợ hạch toán
        $contract_accounting = ContractAccounting::where('contract_id', $contract->id)->first();
        if($contract_accounting) { $contract_accounting->delete(); };
        // Xoá xuất hàng
        if($contract->product_export_requests) {
            foreach($contract->product_export_requests as $product_export_request) {
                // dd($product_export_request->product_import_request()->first());
                // Xoá chi tiết yêu cầu xuất hàng
                $product_export_request->products()->delete();
                // Xoá phiếu xuất hàng
                $product_export = ProductExport::where('product_export_request_id', $product_export_request->id)->first();
                if($product_export) {
                    // Xoá chi tiết PXH
                    // Xoá log bảng accounting_stock_logs
                    $product_export_details = $product_export->products()->get();
                    foreach($product_export_details as $product_export_detail) {

                        // Xoá log xuất hàng
                        $acc_stock_log = AccountingStockLog::where('product_export_detail_id', $product_export_detail->id)->first();
                        if($acc_stock_log) {
                            $acc_stock_log->delete();
                        }

                        // Xoá log xuất giữ
                        $prepick_log = PrePickLog::where('product_export_detail_id', $product_export_detail->id)->first();
                        if($prepick_log) {
                            $prepick_log->delete();
                        }
                        // Xoá chi tiết xuất hàng
                        $product_export_detail->delete();

                    }
                    $product_export->delete();
                }
                // Xoá đề nghị xuất kho
                $warehouse_export_request = WarehouseExportRequest::where('product_export_request_id', $product_export_request->id)->first();
                if($warehouse_export_request) {
                    // Xoa chi tiet DNXK
                    $warehouse_export_request_details = $warehouse_export_request->products()->get();
                    foreach($warehouse_export_request_details as $warehouse_export_request_detail) {
                        $warehouse_export_request_detail->delete();
                    }
                    // Xoa PXK
                    $warehouse_export = WarehouseExport::where('warehouse_export_request_id', $warehouse_export_request->id)->first();
                    // Xoa chi tiet PXK
                    if($warehouse_export) {
                        // Xoa bang chi tiet chinh
                        $warehouse_export_details = $warehouse_export->products()->get();
                        foreach($warehouse_export_details as $warehouse_export_detail) {
                            // Xoa Stock log
                            $stock_log = StockLog::where('warehouse_export_lot_id', $warehouse_export_detail->id)->first();
                            if($stock_log) {
                                $stock_log->delete();
                            }
                            // Xoa Warehouse_export_lot_details
                            $warehouse_export_lot_details = WarehouseExportLotDetail::where('parent_id', $warehouse_export_detail->id)->get();
                            if($warehouse_export_lot_details) {
                                foreach ($warehouse_export_lot_details as $warehouse_export_lot_detail) {
                                    // Xoa stock_position_log
                                    $stock_position_log = StockPositionLog::where('warehouse_export_lot_detail_id', $warehouse_export_lot_detail->id)->first();
                                    if($stock_position_log) {
                                        $stock_position_log->delete();
                                    }
                                    $warehouse_export_lot_detail->delete();
                                }
                            }

                            $warehouse_export_detail->delete();
                        }
                        // Xoa bang chi tiet tam (tmp_warehouse_export_lots)
                        $tmp_warehouse_export_details = $warehouse_export->tmp_products()->get();
                        foreach($tmp_warehouse_export_details as $tmp_warehouse_export_detail) {
                            // Xoa tmp_Warehouse_export_lot_details
                            $tmp_warehouse_export_lot_details = TmpWarehouseExportLotDetail::where('parent_id', $tmp_warehouse_export_detail->id)->get();
                            if($tmp_warehouse_export_lot_details) {
                                foreach ($tmp_warehouse_export_lot_details as $tmp_warehouse_export_lot_detail) {
                                    $tmp_warehouse_export_lot_detail->delete();
                                }
                            }
                            $tmp_warehouse_export_detail->delete();
                        }
                        $warehouse_export->delete();
                    }

                    $warehouse_export_request->delete();
                }
                $product_export_request->delete();
            }
        }


        // Xoá nếu đã có xuất giữ
        $product_prepick_requests = ProductPrepickRequest::where('contract_id',$contract->id)->get();
        //
        if($product_prepick_requests) {
            foreach($product_prepick_requests as $product_prepick_request) {
                $product_prepick_request_details = ProductPrepickRequestDetail::where('parent_id',$product_prepick_request->id)->get();
                foreach($product_prepick_request_details as $detail) {
                    $detail->delete();
                }
                $warehouse_prepick_requests= WarehousePrepickRequest::where('product_prepick_request_id',$product_prepick_request->id)->get();
                // dd($warehouse_prepick_requests);
                if($warehouse_prepick_requests) {
                    foreach($warehouse_prepick_requests as $warehouse_prepick_request) {
                        $warehouse_prepick_request_details = WarehousePrepickRequestDetail::where('parent_id',$warehouse_prepick_request->id)->get();

                        foreach($warehouse_prepick_request_details as $wd) {
                            if(PrepickLog::where('warehouse_prepick_request_detail_id', $wd->id)->get()) {
                                foreach(PrepickLog::where('warehouse_prepick_request_detail_id', $wd->id)->get() as $prepicklog) {
                                    if($prepicklog) {
                                        $prepicklog->delete();
                                    }
                                }
                            }
                            $wd->delete();
                        }

                        $warehouse_prepick_request->delete();
                    }
                }
                $product_prepick_request->delete();
            }
        }
        // Hết xuất giữ
        $contract->delete();
        return "Update thành công !";
    }

    public function getTopSale(Request $request)
    {
        $json = new stdClass();
        $result = null;
        $startDate = null;
        $endDate = null;

        if ($request->time == 'ngay') {
            $startDate = Carbon::now()->startOfDay();
            $endDate = Carbon::now()->endOfDay();
        } else if ($request->time == 'tuan') {
            $startDate = Carbon::now()->startOfWeek()->startOfDay();
            $endDate = Carbon::now()->endOfWeek()->endOfDay();
        } else if ($request->time == 'thang') {
            $startDate = Carbon::now()->firstOfMonth()->startOfDay();
            $endDate = Carbon::now()->lastOfMonth()->endOfDay();
        } else if ($request->time == 'quy') {
            $startDate = Carbon::now()->firstOfQuarter()->startOfDay();
            $endDate = Carbon::now()->lastOfQuarter()->endOfDay();
        } else if ($request->time == 'nam') {
            $startDate = Carbon::now()->firstOfYear()->startOfDay();
            $endDate = Carbon::now()->lastOfYear()->endOfDay();
        }

        if (Auth::user()->can('Xem thống kê dashboard theo tổng công ty')) {
            if ($request->type == 0) {
                $result = Company::topSaleReport($startDate, $endDate, $request->sort);
            } else if ($request->type == 1) {
                $result = Department::topSaleReport($startDate, $endDate, $request->company_id, $request->sort);
            } else if ($request->type == 2) {
                $result = Employee::topSaleReport($startDate, $endDate, $request->company_id, null, $request->sort);
            }
        } else if (Auth::user()->can('Xem thống kê dashboard theo công ty')) {
            if ($request->type == 1) {
                $result = Department::topSaleReport($startDate, $endDate, Auth::user()->info->company_id, $request->sort, $request->department_id);
            } else if ($request->type == 2) {
                $result = Employee::topSaleReport($startDate, $endDate, Auth::user()->info->company_id, $request->department_id, $request->sort);
            }
        } else {
            $result = Employee::topSaleReport($startDate, $endDate, null, Auth::user()->info->department_id, $request->sort);
        }

        $json->data = $result;
        return Response::json($json);
    }

    public function getTopProduct(Request $request)
    {
        $json = new stdClass();
        $startDate = null;
        $endDate = null;

        if ($request->time == 'thang') {
            $startDate = Carbon::now()->firstOfMonth()->startOfDay();
            $endDate = Carbon::now()->lastOfMonth()->endOfDay();
        } else if ($request->time == 'quy') {
            $startDate = Carbon::now()->firstOfQuarter()->startOfDay();
            $endDate = Carbon::now()->lastOfQuarter()->endOfDay();
        } else if ($request->time == 'nam') {
            $startDate = Carbon::now()->firstOfYear()->startOfDay();
            $endDate = Carbon::now()->lastOfYear()->endOfDay();
        }

        $result = Product::topSaleReport($startDate, $endDate, $request->sort, $request->category);

        $json->data = $result;
        return Response::json($json);
    }

    public function approveList(Request $request)
    {
        $json = new stdClass();

        $result = [];
        $logged_user = Auth::user();

        if ($logged_user->can('Duyệt chỉ tiêu kinh doanh theo nhân viên')) {
            $userId = Employee::withPermissionRole('Duyệt chỉ tiêu kinh doanh theo nhân viên', auth()->user()->info->company_id);
            $count = BusinessTargetForDepartment::query()->whereIn('status', [BusinessTargetForDepartment::CHO_DUYET])
                // ->where(function ($sql) use ($userId) {
                //     if (auth()->user()->hasRole('Super Admin')) {
                //         $sql->orWhere(function ($q) {
                //             $q->where('company_id', auth()->user()->info->company_id);
                //         });
                //     }
                //     $sql->orWhere(function ($q) use ($userId) {
                //         $q->whereIn('approved_by', $userId);
                //     });
                // })
                ->where('company_id', auth()->user()->info->company_id)
                ->count();
            $result[] = [
                'group' => 'PHIEU_GIAO_CHI_TIEU',
                'name' => 'Phiếu giao chỉ tiêu kinh doanh theo nhân viên cần duyệt',
                'link' => route('target_business_department.forApprover'),
                'count' => $count
            ];
        }

        if ($logged_user->can('Duyệt hàng tạm')) {
            $result[] = [
                'group' => 'QUAN_LY_HANG_HOA',
                'name' => 'Hàng tạm cần duyệt',
                'link' => route('tmpProductIndex'),
                'count' => TmpProduct::where('status', 2)->count(),
            ];
        }

        if ($logged_user->can('Duyệt báo giá')) {
            $result[] = [
                'group' => 'QUAN_LY_BAO_GIA',
                'name' => 'Báo giá dự án chờ duyệt',
                'link' => route('ProjectQuotation.index', ['type' => 'forApprover']),
                'count' => ProjectQuotation::where('status', 2)
                    ->where('approver_id', $logged_user->id)->count(),
            ];
        }

        if ($logged_user->can('Duyệt hợp đồng')) {

            $department_employee_ids = EmployeeManageDepartment::query()
                ->where('employee_id', $logged_user->id)
                ->pluck('department_id')
                ->toArray();
            $query = WrServiceContract::where('type', WrServiceContract::HOP_DONG)
            ->where('status', WrServiceContract::CHO_DUYET)
            ->where( function($query) use ($department_employee_ids, $logged_user) {
                $query->whereIn('department_id', $department_employee_ids)->orWhere('approver_id', $logged_user->id);
            })->where('company_id', $logged_user->info->company_id)->count();
            $result[] = [
                'group' => 'QUAN_LY_HOP_DONG',
                'name' => 'Hợp đồng dịch vụ sửa chữa cần duyệt',
                'link' => route('WarrantyRepairContracts.index') . '?type=for-approve',
                'count' => $query,
            ];

            $result[] = [
                'group' => 'QUAN_LY_HOP_DONG',
                'name' => 'Hợp đồng bán hàng chờ duyệt',
                'link' => route('firmContract.index') . '?type=waiting',
                'count' => FirmContract::query()
                    ->where('type', FirmContract::HOP_DONG)
                    ->where('status', FirmContract::CHO_DUYET)
                    ->where(function ($q) use ($logged_user, $department_employee_ids) {
                        $q->where('approver_id', $logged_user->id)
                            ->orWhereIn('department_id', $department_employee_ids);
                    })
                    ->where('company_id', $logged_user->info->company_id)
                    ->count(),
            ];

            $result[] = [
                'group' => 'QUAN_LY_HOP_DONG',
                'name' => 'Phụ lục bổ sung Hợp đồng bán hàng chờ duyệt',
                'link' => route('firmContractAdditionAnnexes.index') . '?type=waiting',
                'count' => FirmContract::query()
                    ->where('type', FirmContract::PL_BO_SUNG)
                    ->where('status', FirmContract::CHO_DUYET)
                    ->where(function ($q) use ($logged_user, $department_employee_ids) {
                        $q->where('approver_id', $logged_user->id)
                            ->orWhereIn('department_id', $department_employee_ids);
                    })
                    ->where('company_id', $logged_user->info->company_id)
                    ->count(),
            ];

            $result[] = [
                'group' => 'QUAN_LY_HOP_DONG',
                'name' => 'Phụ lục giảm Hợp đồng bán hàng chờ duyệt',
                'link' => route('firmContractAnnexes.index') . '?type=waiting',
                'count' => FirmContract::query()
                    ->where('type', FirmContract::PL_GIAM)
                    ->where('status', FirmContract::CHO_DUYET)
                    ->where(function ($q) use ($logged_user, $department_employee_ids) {
                        $q->where('approver_id', $logged_user->id)
                            ->orWhereIn('department_id', $department_employee_ids);
                    })
                    ->where('company_id', $logged_user->info->company_id)
                    ->count(),
            ];

            $result[] = [
                'group' => 'QUAN_LY_HOP_DONG',
                'name' => 'Hợp đồng nguyên tắc chờ duyệt',
                'link' => route('firmContract.index') . '?type=waiting&contract_type=7',
                'count' => FirmContract::query()
                    ->where('type', FirmContract::HOP_DONG_NGUYEN_TAC)
                    ->where('status', FirmContract::CHO_DUYET)
                    ->where(function ($q) use ($logged_user, $department_employee_ids) {
                        $q->where('approver_id', $logged_user->id)
                            ->orWhereIn('department_id', $department_employee_ids);
                    })
                    ->whereNull('is_zt')
                    ->where('company_id', $logged_user->info->company_id)
                    ->count(),
            ];

            $result[] = [
                'group' => 'QUAN_LY_HOP_DONG',
                'name' => 'Hợp đồng nguyên tắc nha khoa chờ duyệt',
                'link' => route('zt.firmContract.index') . '?type=waiting&contract_type=7',
                'count' => FirmContract::query()
                    ->where('type', FirmContract::HOP_DONG_NGUYEN_TAC)
                    ->where('status', FirmContract::CHO_DUYET)
                    ->where(function ($q) use ($logged_user, $department_employee_ids) {
                        $q->where('approver_id', $logged_user->id)
                            ->orWhereIn('department_id', $department_employee_ids);
                    })
                    ->where('is_zt', 1)
                    ->where('company_id', $logged_user->info->company_id)
                    ->count(),
            ];

            $result[] = [
                'group' => 'QUAN_LY_HOP_DONG',
                'name' => 'Phụ lục bổ sung hợp đồng nguyên tắc chờ duyệt',
                'link' => route('firmContract.index') . '?type=waiting&contract_type=9',
                'count' => FirmContract::query()
                    ->where('type', FirmContract::HDNT_PLBS)
                    ->where('status', FirmContract::CHO_DUYET)
                    ->where(function ($q) use ($logged_user, $department_employee_ids) {
                        $q->where('approver_id', $logged_user->id)
                            ->orWhereIn('department_id', $department_employee_ids);
                    })
                    ->where('company_id', $logged_user->info->company_id)
                    ->count(),
            ];

            $result[] = [
                'group' => 'QUAN_LY_HOP_DONG',
                'name' => 'Đơn hàng nguyên tắc nha khoa chờ duyệt',
                'link' => route('zt.firmContract.index') . '?type=waiting&contract_type=8',
                'count' => FirmContract::query()
                    ->where('type', FirmContract::DON_HANG_NGUYEN_TAC)
                    ->where('status', FirmContract::CHO_DUYET)
                    ->where('is_zt', 1)
                    ->where(function ($q) use ($logged_user, $department_employee_ids) {
                        $q->where('approver_id', $logged_user->id)
                            ->orWhereIn('department_id', $department_employee_ids);
                    })
                    ->where('company_id', $logged_user->info->company_id)
                    ->count(),
            ];

            $result[] = [
                'group' => 'QUAN_LY_HOP_DONG',
                'name' => 'Đơn hàng nguyên tắc chờ duyệt',
                'link' => route('firmContractAnnexes.index') . '?type=waiting&contract_type=8',
                'count' => FirmContract::query()
                    ->where('type', FirmContract::DON_HANG_NGUYEN_TAC)
                    ->where('status', FirmContract::CHO_DUYET)
                    ->whereNull('is_zt')
                    ->where(function ($q) use ($logged_user, $department_employee_ids) {
                        $q->where('approver_id', $logged_user->id)
                            ->orWhereIn('department_id', $department_employee_ids);
                    })
                    ->where('company_id', $logged_user->info->company_id)
                    ->count(),
            ];

            $result[] = [
                'group' => 'QUAN_LY_HOP_DONG',
                'name' => 'Phụ lục giảm Đơn hàng nguyên tắc nha khoa chờ duyệt',
                'link' => route('zt.firmContractAnnexes.index') . '?type=waiting&contract_type=10',
                'count' => FirmContract::query()
                    ->where('type', FirmContract::DHNT_PLG)
                    ->where('status', FirmContract::CHO_DUYET)
                    ->where('is_zt', 1)
                    ->where(function ($q) use ($logged_user, $department_employee_ids) {
                        $q->where('approver_id', $logged_user->id)
                            ->orWhereIn('department_id', $department_employee_ids);
                    })
                    ->where('company_id', $logged_user->info->company_id)
                    ->count(),
            ];

            $result[] = [
                'group' => 'QUAN_LY_HOP_DONG',
                'name' => 'Phụ lục giảm Đơn hàng nguyên tắc chờ duyệt',
                'link' => route('firmContractAnnexes.index') . '?type=waiting&contract_type=10',
                'count' => FirmContract::query()
                    ->where('type', FirmContract::DHNT_PLG)
                    ->where('status', FirmContract::CHO_DUYET)
                    ->whereNull('is_zt')
                    ->where(function ($q) use ($logged_user, $department_employee_ids) {
                        $q->where('approver_id', $logged_user->id)
                            ->orWhereIn('department_id', $department_employee_ids);
                    })
                    ->where('company_id', $logged_user->info->company_id)
                    ->count(),
            ];

            $result[] = [
                'group' => 'QUAN_LY_HOP_DONG',
                'name' => 'Hợp đồng Dự án chờ duyệt',
                'link' => route('firmContract.index') . '?type=waiting&contract_type=' . FirmContract::HOP_DONG_DU_AN,
                'count' => FirmContract::query()
                    ->where('type', FirmContract::HOP_DONG_DU_AN)
                    ->where('status', FirmContract::CHO_DUYET)
                    ->where(function ($q) use ($logged_user, $department_employee_ids) {
                        $q->where('approver_id', $logged_user->id)
                            ->orWhereIn('department_id', $department_employee_ids);
                    })
                    ->where('company_id', $logged_user->info->company_id)
                    ->count(),
            ];

            $result[] = [
                'group' => 'QUAN_LY_HOP_DONG',
                'name' => 'Phụ lục bổ sung Hợp đồng Dự án chờ duyệt',
                'link' => route('firmContractAdditionAnnexes.index') . '?type=waiting&contract_type=' . FirmContract::HDDA_PLBS,
                'count' => FirmContract::query()
                    ->where('type', FirmContract::HDDA_PLBS)
                    ->where('status', FirmContract::CHO_DUYET)
                    ->where(function ($q) use ($logged_user, $department_employee_ids) {
                        $q->where('approver_id', $logged_user->id)
                            ->orWhereIn('department_id', $department_employee_ids);
                    })
                    ->where('company_id', $logged_user->info->company_id)
                    ->count(),
            ];

            $result[] = [
                'group' => 'QUAN_LY_HOP_DONG',
                'name' => 'Phụ lục giảm Hợp đồng Dự án chờ duyệt',
                'link' => route('firmContractAnnexes.index') . '?type=waiting&contract_type=' . FirmContract::HDDA_PLG,
                'count' => FirmContract::query()
                    ->where('type', FirmContract::HDDA_PLG)
                    ->where('status', FirmContract::CHO_DUYET)
                    ->where(function ($q) use ($logged_user, $department_employee_ids) {
                        $q->where('approver_id', $logged_user->id)
                            ->orWhereIn('department_id', $department_employee_ids);
                    })
                    ->where('company_id', $logged_user->info->company_id)
                    ->count(),
            ];


        }

        if ($logged_user->can('Duyệt hợp đồng nguyên tắc')) {
            $result[] = [
                'group' => 'QUAN_LY_HOP_DONG',
                'name' => 'Hợp đồng nguyên tắc gia hạn cần duyệt',
                'link' => route('firmContract.index') . '?type=extend&contract_type=7',
                'count' => FirmContract::query()
                    ->where('type', FirmContract::HOP_DONG_NGUYEN_TAC)
                    ->where('status', FirmContract::GIA_HAN_CHO_DUYET)
                    ->count(),
            ];
        }

        if ($logged_user->can('Kế toán duyệt hàng giữ') || $logged_user->can('Ban giám đốc duyệt hàng giữ') || $logged_user->can('Trưởng phòng duyệt hàng giữ')) {
            $departments = EmployeeManageDepartment::query()
                ->where('employee_id', auth()->user()->id)
                ->where('company_id', auth()->user()->info->company_id)->pluck('department_id')->toArray();
            $result[] = [
                'group' => 'KE_TOAN_KHO',
                'name' => 'Phiếu điều chuyển hàng giữ chờ duyệt',
                'link' => route('PrepickTransfer2.index').'?type=approve',
                'count' => PrepickTransfer2::where('company_id', $logged_user->info->company_id)->where(function ($q) use ($departments) {
                    if (auth()->user()->can('Kế toán duyệt hàng giữ')) {
                        $q->orWhere('status', 2);
                    }
                    if (auth()->user()->can('Ban giám đốc duyệt hàng giữ')) {
                        $q->orWhere('status', 4);
                    }
                    if (auth()->user()->can('Trưởng phòng duyệt hàng giữ')) {
                        $employee_ids = Department::whereIn('departments.id', $departments)
                            ->leftJoin('employee_infos', 'departments.id', '=', 'employee_infos.department_id')
                            ->leftJoin('employees', 'employees.employee_info_id', '=', 'employee_infos.id')
                            ->select(['employees.id as id'])->pluck('id')->toArray();
                        $q->orWhere(function($q) use ($employee_ids) {
                            $q->where('status', 5)->whereIn('to_employee_id', $employee_ids);
                        });
                    }
                })->count(),
            ];

            $result[] = [
                'group' => 'KE_TOAN_KHO',
                'name' => 'Phiếu YC xuất giữ chờ duyệt',
                'link' => route('productPrepickRequest.forAccounting'),
                'count' => ProductPrepickRequest::where('company_id', $logged_user->info->company_id)->where(function ($q) use ($departments) {
                        if (auth()->user()->can('Kế toán duyệt hàng giữ')) {
                            $q->where('status', 2);
                        } elseif (auth()->user()->can('Ban giám đốc duyệt hàng giữ')) {
                            $q->where('status', 4);
                        } elseif (auth()->user()->can('Trưởng phòng duyệt hàng giữ')) {
                            $q->where('status', 6)->whereIn('department_id', $departments);
                        }
                    })->count(),
            ];

            $result[] = [
                'group' => 'KE_TOAN_KHO',
                'name' => 'Phiếu yêu cầu gia hạn hàng giữ chờ duyệt',
                'link' => route('prepickExtendRequest.index').'?type=waiting_approve',
                'count' => PrepickExtendRequest::query()->where('company_id', auth()->user()->info->company_id)->where(function ($q) use ($departments) {
                    if (auth()->user()->can('Kế toán duyệt hàng giữ')) {
                        $q->where('status', 2);
                    }elseif (auth()->user()->can('Ban giám đốc duyệt hàng giữ')) {
                        $q->where('status', 4);
                    } elseif (auth()->user()->can('Trưởng phòng duyệt hàng giữ')) {
                        $q->where('status', 5)->whereIn('department_id', $departments);
                    }
                })->count(),
            ];
        }

        if ($logged_user->can('Kế toán kho') || $logged_user->can('Trưởng phòng duyệt hàng mượn') || $logged_user->can('Ban giám đốc duyệt hàng mượn')) {
            $result[] = [
                'group' => 'KE_TOAN_KHO',
                'name' => 'Yêu cầu gia hạn hàng mượn chờ duyệt',
                'link' => route('borrowExtendRequest.index') . '?type=for-approve',
                'count' => BorrowExtendRequest::query()->where('company_id', $logged_user->info->company_id)->where(function ($q) {
                    if (auth()->user()->can('Trưởng phòng duyệt hàng mượn')) {
                        $departments = EmployeeManageDepartment::query()
                            ->where('employee_id', auth()->user()->id)
                            ->where('company_id', auth()->user()->info->company_id)->pluck('department_id')->toArray();
                        $q->orWhere(function ($q) use ($departments) {
                            $q->where('status', 4)->whereIn('department_id', $departments);
                        });
                    }
                    if (auth()->user()->can('Kế toán kho')) {
                        $q->orWhere('status', 2);
                    }
                    if (auth()->user()->can('Ban giám đốc duyệt hàng mượn')) {
                        $q->orWhere('status', 5);
                    }
                })->count(),
            ];
        }

        if ($logged_user->can('Kế toán kho')) {

            $result[] = [
                'group' => 'KE_TOAN_KHO',
                'name' => 'Yêu cầu chuyển hàng chờ duyệt',
                'link' => route('productTransferRequest.index') . '?type=can_request',
                'count' => ProductTransferRequest::query()->where('status', '=', 2)
                ->whereIn('created_by', $logged_user->company_members)
                ->count(),
            ];

            $result[] = [
                'group' => 'KE_TOAN_KHO',
                'name' => 'Phiếu nhập kho điều chỉnh kiểm kê chờ duyệt',
                'link' => route('warehouseInventoryImport.index') . '?type=wait_approve',
                'count' => WarehouseInventoryImport::where('status', WarehouseInventoryImport::CHO_DUYET)
                ->where('company_id', $logged_user->info->company_id)
                ->count(),
            ];

            $result[] = [
                'group' => 'KE_TOAN_KHO',
                'name' => 'Phiếu xuất kho điều chỉnh kiểm kê chờ duyệt',
                'link' => route('warehouseInventoryExport.index') . '?type=wait_approve',
                'count' => WarehouseInventoryExport::where('status', WarehouseInventoryExport::CHO_DUYET)
                ->where('company_id', $logged_user->info->company_id)
                ->count(),
            ];

            // if ($logged_user->can('Quản lý giữ hàng')) {
            //     $result[] = [
            //         'group' => 'KE_TOAN_KHO',
            //         'name' => 'Phiếu YC xuất giữ chờ duyệt',
            //         'link' => route('productPrepickRequest.forAccounting'),
            //         'count' => ProductPrepickRequest::where('status', 2)
            //             ->where('company_id', $logged_user->info->company_id)->count(),
            //     ];
            // }


            // if ($logged_user->can('Quản lý giữ hàng')) {
            //     $result[] = [
            //         'group' => 'KE_TOAN_KHO',
            //         'name' => 'Phiếu điều chuyển hàng giữ chờ duyệt',
            //         'link' => route('PrepickTransfer2.index').'?type=approve',
            //         'count' => PrepickTransfer2::where('company_id', $logged_user->info->company_id)->where(function ($q) {
            //             if (auth()->user()->can('Kế toán duyệt hàng giữ')) {
            //                 $q->orWhere('status', 2);
            //             }
            //             if (auth()->user()->can('Ban giám đốc duyệt hàng giữ')) {
            //                 $q->orWhere('status', 4);
            //             }
            //             if (auth()->user()->can('Trưởng phòng duyệt hàng giữ')) {
            //                 $q->orWhere('status', 5);
            //             }
            //         })->count(),
            //     ];
            // }


            if ($logged_user->can('Quản lý giữ hàng')) {
                $result[] = [
                    'group' => 'KE_TOAN_KHO',
                    'name' => 'Phiếu yêu cầu huỷ hàng giữ chờ duyệt',
                    'link' => route('prepickCancelRequest.forAccounting'),
                    'count' => PrepickCancelRequest::where('company_id', $logged_user->info->company_id)->where('status',2)->count(),
                ];
            }

            // if ($logged_user->can('Quản lý giữ hàng')) {
            //     $result[] = [
            //         'group' => 'KE_TOAN_KHO',
            //         'name' => 'Phiếu yêu cầu gia hạn hàng giữ chờ duyệt',
            //         'link' => route('prepickExtendRequest.index').'?type=waiting_approve',
            //         'count' => PrepickExtendRequest::query()->where('company_id', auth()->user()->info->company_id)->where(function ($q) {
            //             if (auth()->user()->can('Kế toán kho')) {
            //                 $q->orWhere('status', 2);
            //             }
            //             if (auth()->user()->can('Ban kiểm soát duyệt giữ hàng')) {
            //                 $q->orWhere('status', 4);
            //             }
            //         })->count(),
            //     ];
            // }

            $result[] = [
                'group' => 'KE_TOAN_KHO',
                'name' => 'Phiếu YC xuất hàng chờ duyệt',
                'link' => route('productExportRequest.index') . '?type=for_approve',
                'count' => ProductExportRequest::where('status', 2)
                    ->where('company_id', $logged_user->info->company_id)->count(),
            ];

            $result[] = [
                'group' => 'KE_TOAN_KHO',
                'name' => 'Phiếu xuất kho chờ duyệt',
                'link' => route('warehouseExport.index', ['type' => 'approve']),
                'count' => WarehouseExport::where('status', 2)
                    ->where('type', '!=', WarehouseExport::XUAT_DIEU_CHUYEN_CUNG_THU_KHO)
                    ->where('company_id', $logged_user->info->company_id)->count(),
            ];

            $result[] = [
                'group' => 'KE_TOAN_KHO',
                'name' => 'Phiếu YC nhập hàng chờ duyệt',
                'link' => route('productImportRequest.index') . '?type=for_approve',
                'count' => productImportRequest::where('status', 2)
                    ->where('company_id', $logged_user->info->company_id)->count(),
            ];

            $result[] = [
                'group' => 'KE_TOAN_KHO',
                'name' => 'Phiếu nhập kho chờ duyệt',
                'link' => route('warehouseImport.index') . '?type=for_approve',
                'count' => WarehouseImport::where('status', 2)
                    ->where('company_id', $logged_user->info->company_id)->count(),
            ];

            $result[] = [
                'group' => 'KE_TOAN_KHO',
                'name' => 'Yêu cầu xuất hàng mượn chờ duyệt',
                'link' => route('borrowExportRequest.index') . '?type=for-approve',
                'count' => BorrowExportRequest::query()->where('status', 2)->where('company_id', $logged_user->info->company_id)->count(),
            ];

            $count = BorrowSellRequest::query()->where(function ($sql) {
                if (auth()->user()->hasPermissionTo('Trưởng phòng duyệt xuất hàng vượt hạn mức công nợ')) {
                    $departments = EmployeeManageDepartment::query()
                        ->where('employee_id', auth()->user()->id)
                        ->where('company_id', auth()->user()->info->company_id)->pluck('department_id')->toArray();
                    $sql->orWhere(function ($sql) use ($departments) {
                        $sql->where('status', BorrowSellRequest::CHO_TP_DUYET)
                            ->whereIn('department_id', $departments);
                    });
                }
                if (auth()->user()->hasPermissionTo('Ban giám đốc duyệt xuất hàng vượt hạn mức công nợ')) {
                    $sql->orWhere('status', BorrowSellRequest::CHO_BGD_DUYET);
                }
                $sql->orWhere(function ($q) {
                    $q->where('company_id', auth()->user()->info->company_id)->where('status', 2);
                });
            })->count();

            $result[] = [
                'group' => 'KE_TOAN_KHO',
                'name' => 'Yêu cầu xuất bán hàng mượn chờ duyệt',
                'link' => route('borrowSellRequest.index') . '?type=waiting_approve',
                'count' => $count,
            ];

            // $result[] = [
            //     'group' => 'KE_TOAN_KHO',
            //     'name' => 'Yêu cầu xuất bán hàng mượn chờ duyệt',
            //     'link' => route('borrowSellRequest.index') . '?type=for-manager',
            //     'count' => BorrowSellRequest::query()->where('status', '=', 2)->where('company_id', $logged_user->info->company_id)->count(),
            // ];

            // $result[] = [
            //     'group' => 'KE_TOAN_KHO',
            //     'name' => 'Yêu cầu gia hạn hàng mượn chờ duyệt',
            //     'link' => route('borrowExtendRequest.index') . '?type=for-approve',
            //     'count' => BorrowExtendRequest::query()->where('company_id', $logged_user->info->company_id)->where(function ($q) {
            //         if (auth()->user()->can('Trưởng phòng duyệt hàng mượn')) {
            //             $departments = EmployeeManageDepartment::query()
            //                 ->where('employee_id', auth()->user()->id)
            //                 ->where('company_id', auth()->user()->info->company_id)->pluck('department_id')->toArray();
            //             $q->orWhere(function ($q) use ($departments) {
            //                 $q->where('status', 4)->whereIn('department_id', $departments);
            //             });
            //         } else {
            //             $q->orWhere('status', 2);
            //         }
            //     })->count(),
            // ];

            $result[] = [
                'group' => 'KE_TOAN_KHO',
                'name' => 'Yêu cầu xuất ghép chờ duyệt',
                'link' => route('joinExportRequest.index') . '?type=for_approve',
                'count' => JoinExportRequest::query()->where('company_id', Auth::user()->info->company_id)
				->where('status', '=', 2)->count(),
            ];
        }

        if ($logged_user->can('Thủ kho')) {
            if ($logged_user->is_stocker) {
                $result[] = [
                    'group' => 'KE_TOAN_KHO',
                    'name' => 'Phiếu ĐN xuất kho chờ duyệt',
                    'link' => route('warehouseExportRequest.index') . '?type=for-approve',
                    'count' => WarehouseExportRequest::where('status', 2)
                        ->whereIn('warehouse_id', $logged_user->stocker_warehouse_ids)->count(),
                ];

                $result[] = [
                    'group' => 'KE_TOAN_KHO',
                    'name' => 'Phiếu ĐN nhập kho chờ duyệt',
                    'link' => route('warehouseImportRequest.index') . '?type=for-approve',
                    'count' => WarehouseImportRequest::where('status', 2)
                        ->whereIn('warehouse_id', $logged_user->stocker_warehouse_ids)->count(),
                ];
            }
        }

        if ($logged_user->can('Duyệt đơn hỏi hàng - PO nhập khẩu')) {
            $result[] = [
                'group' => 'DAT_MUA_HANG_NHAP_KHAU',
                'name' => 'Đơn hỏi hàng - PO chờ duyệt',
                'link' => route('orderSummary2.index') . '?type=for-approve',
                'count' => OrderSummary2::where('status', 5)->where('company_id', $logged_user->info->company_id)->count(),
            ];
        }

        if ($logged_user->can('Duyệt PI mua hàng nhập khẩu')) {
            $result[] = [
                'group' => 'DAT_MUA_HANG_NHAP_KHAU',
                'name' => 'PI chờ duyệt',
                'link' => route('purchaseInvoice.index').'?_type=for-approve',
                'count' => PurchaseInvoice::where('status', 2)->where('company_id', $logged_user->info->company_id)->count(),
            ];
        }

        if ($logged_user->can('Duyệt hợp đồng mua hàng nhập khẩu')) {
            $result[] = [
                'group' => 'DAT_MUA_HANG_NHAP_KHAU',
                'name' => 'HĐĐH nhập khẩu chờ duyệt',
                'link' => route('buyContract2.index') . '?type=approve',
                'count' => BuyContract2::where('status', 2)->where('company_id', $logged_user->info->company_id)->count(),
            ];
        }

        if ($logged_user->can('Duyệt PI')) {
            $count = PurchaseInvoice::query()->where('status', PurchaseInvoice::CHO_DUYET)->count();

            $result[] = [
                'group' => 'DAT_MUA_HANG_NHAP_KHAU',
                'name' => 'PI cần duyệt',
                'link' => route('purchaseInvoice.index') . '?_type=approve',
                'count' => $count
            ];
        }

        if ($logged_user->can('Duyệt tờ khai hải quan')) {
            $count = CustomDeclaration::query()->where('status', CustomDeclaration::CHO_DUYET)
            ->where('company_id', auth()->user()->info->company_id)->count();

            $result[] = [
                'group' => 'DAT_MUA_HANG_NHAP_KHAU',
                'name' => 'Tờ khai hải quan cần duyệt',
                'link' => route('customDeclaration.index') . '?type=approve',
                'count' => $count
            ];
        }

        $department_ids = EmployeeManageDepartment::where('employee_id',$logged_user->id)->pluck('department_id')->toArray();
        if ($logged_user->can('Duyệt yêu cầu đặt hàng ngoài')) {
            $result[] = [
                'group' => 'DAT_MUA_HANG_NGOAI',
                'name' => 'YCĐH ngoài chờ duyệt (Trưởng phòng)',
                'link' => route('inlandOrderRequest.forDepartmentApprover'),
                'count' => InlandOrderRequest::where('status', 6)->whereIn('department_id', $department_ids)->count(),
            ];
        }

        if ($logged_user->can('Kiểm soát yêu cầu đặt hàng ngoài')) {
            $result[] = [
                'group' => 'DAT_MUA_HANG_NGOAI',
                'name' => 'YCĐH ngoài chờ duyệt (Kiểm soát)',
                'link' => route('inlandOrderRequest.forApprover'),
                'count' => InlandOrderRequest::where('status', 2)->count(),
            ];
        }

        if ($logged_user->can('Duyệt hợp đồng đặt hàng ngoài')) {
            $result[] = [
                'group' => 'DAT_MUA_HANG_NGOAI',
                'name' => 'HĐĐH ngoài chờ duyệt',
                'link' => route('inlandBuyContract.forApprover'),
                'count' => InlandBuyContract::where('status', 2)
                    ->where('approver_id', $logged_user->id)->count(),
            ];
        }

        if ($logged_user->can('Kế toán mua hàng')) {
            $result[] = [
                'group' => 'KE_TOAN_MUA_HANG',
                'name' => 'Tổng hợp chi phí nhập khẩu chờ duyệt',
                'link' => route('orderImportRequest.index') . '?type=approve',
                'count' => OrderImportRequest::with([
                    'employee_create'=> withInfo(),
                    ])->where('status', 2)->whereHas('employee_create.info', function ($q) use ($logged_user) {
                        $q->where('company_id', $logged_user->info->company_id);
                    })->count(),
            ];
        }

        if ($logged_user->can('Duyệt giá vận chuyển')) {
            $result[] = [
                'group' => 'VAN_CHUYEN',
                'name' => 'Tổng hợp giá vận chuyển đề xuất',
                'link' => route('DeliveryCostSummary.forApprover'),
                'count' => DeliveryCostSummary::where('status', 2)->whereIn('created_by', Company::getMembers($logged_user->info->company_id))->count(),
            ];
        }

        if ($logged_user->can('Tổng hợp đặt hàng')) {
            $result[] = [
                'group' => 'KE_TOAN_MUA_HANG',
                'name' => 'Yêu cầu hỏi giá chờ duyệt',
                'link' => route('PriceAskingRequest.index') . "?type=approve",
                'count' => PriceAskingRequest::where('status', 2)->count(),
            ];
        }

        if ($logged_user->can('Kế toán mua hàng')) {
            $result[] = [
                'group' => 'KE_TOAN_MUA_HANG',
                'name' => 'Yêu cầu tính giá chờ duyệt',
                'link' => route('PriceCalculateRequest.index') . "?type=approve",
                'count' => PriceCalculateRequest::where('status', 2)->count(),
            ];
        }

        if ($logged_user->can('Mua hàng')) {
            $result[] = [
                'group' => 'KE_TOAN_MUA_HANG',
                'name' => 'Yêu cầu hỏi giá vận chuyển chờ duyệt',
                'link' => route('DeliveryCostAskingRequest.index') . "?type=approve",
                'count' => DeliveryCostAskingRequest::where('status', 2)->count(),
            ];
        }

        if ($logged_user->can('Kế toán kho')) {
            $result[] = [
                'group' => 'YEU_CAU_LAM_DICH_VU',
                'name' => 'Kết quả giao việc chờ hạch toán dịch vụ',
                'link' => route('WrApproveResults.index', ['type' => 'wait_accounting_service']),
                'count' => WrAssignTask::query()->whereNotNull('parent_id')->where('status', WrAssignTask::KQ_CHO_HACH_TOAN)
                ->where('company_id', $logged_user->info->company_id)
                ->count(),
            ];

            $result[] = [
                'group' => 'YEU_CAU_LAM_DICH_VU',
                'name' => 'Yêu cầu hạch toán dịch vụ cần duyệt',
                'link' => route('WrAccountingServiceRequest.index', ['type' => 'wait_approve']),
                'count' => WrAccountingServiceRequest::query()
                ->where('status', WrAccountingServiceRequest::CHO_DUYET)->where('company_id', $logged_user->info->company_id)->count(),
            ];
        }

        if ($logged_user->can('Duyệt yêu cầu làm dịch vụ')) {
            $result[] = [
                'group' => 'YEU_CAU_LAM_DICH_VU',
                'name' => 'Yêu cầu làm dịch vụ cần duyệt',
                'link' => route('serviceExportRequest.index', ['type' => 'forAccounting']),
                'count' => ServiceExportRequest::query()->where('status', ServiceExportRequest::CHO_DUYET)->whereHas('employee_create.info', function($sql) use ($logged_user) {
                    $sql->where('company_id', $logged_user->info->company_id);
                })->count(),
            ];
        }

        if ($logged_user->can('Hạch toán yêu cầu làm dịch vụ')) {
            $result[] = [
                'group' => 'YEU_CAU_LAM_DICH_VU',
                'name' => 'Yêu cầu hạch toán dịch vụ cần phê duyệt',
                'link' => route('serviceAccountingRequest.index', ['type' => 'wait_approve']),
                'count' => ServiceAccountingRequest::query()->where('status', ServiceAccountingRequest::CHO_DUYET)->whereHas('employee_create.info', function ($q) use ($logged_user) {
                    $q->where('company_id', $logged_user->info->company_id);
                })->count()
            ];
        }

        if ($logged_user->can('Kế toán thanh toán') || $logged_user->can('Kế toán')) {
            $result[] = [
                'group' => 'DE_NGHI_THU_CHI',
                'name' => 'Đề nghị thu tiền chờ duyệt',
                'link' => route('bill_income_request.forAccounting'),
                'count' => BillIncomeRequest::query()->where('status',
                    BillIncomeRequest::STATUS_AWAITING_APPROVE)
                    ->where('company_id', auth()->user()->info->company_id)
                    ->count()
            ];

            $result[] = [
                'group' => 'DE_NGHI_THU_CHI',
                'name' => 'Phiếu YC điều chỉnh công nợ chờ duyệt',
                'link' => route('bill_adjust_dept_request.forAccounting'),
                'count' => BillAdjustDeptRequest::query()->where('status',
                    BillAdjustDeptRequest::STATUS_AWAITING_APPROVE)
                    ->where('company_id', auth()->user()->info->company_id)
                    ->count()
            ];

            $department_ids = Department::query()
                ->where('company_id', auth()->user()->info->company_id)
                ->pluck('id')
                ->toArray();
            $htht = AdditionAccountingRequest::query()->where('status', 2)
                ->where('type', 7)
                ->WhereHas('addition_departments', function($q1) use ($department_ids) {
                    $q1->whereIn('support_department_id', $department_ids);
                })
                ->count();
            $htdht = AdditionAccountingRequest::query()->where('status', 2)
                ->where('type', '!=', 7)
                ->where('company_id', auth()->user()->info->company_id)
                ->count();
            $total_htht = $htht + $htdht;
            $result[] = [
                'group' => 'DE_NGHI_THU_CHI',
                'name' => 'Phiếu YC hạch toán bổ sung cần duyệt',
                'link' => route('additionAccountingRequest.index').'?type=for-approved',
                'count' => $total_htht
            ];
        }

        if ($logged_user->can('Thủ quỹ duyệt phiếu thu')) {
            $result[] = [
                'group' => 'DE_NGHI_THU_CHI',
                'name' => 'Phiếu thu tiền cần duyệt',
                'link' => route('bill_income.forApproved'),
                'count' => BillIncome::query()->where(['status'=>BillIncome::STATUS_AWAITING_APPROVE, 'company_id'=>$logged_user->info->company_id])->count()
            ];
        }

        if ($logged_user->can('Duyệt yêu cầu hạch toán hoa hồng tháng')) {
            $result[] = [
                'group' => 'HACH_QUYET_TOAN',
                'name' => 'Phiếu yêu cầu hạch toán hoa hồng tháng cần duyệt',
                'link' => route('monthlyCommissionAccountingRequest.index', ['type' => 'waiting']),
                'count' => MonthlyCommissionAccountingRequest::query()->where('status', MonthlyCommissionAccountingRequest::CHO_DUYET)->count()
            ];
        }

        if ($logged_user->can('Trưởng phòng duyệt xuất hàng vượt hạn mức công nợ') || $logged_user->can('Ban giám đốc duyệt xuất hàng vượt hạn mức công nợ') || $logged_user->can('Trưởng phòng duyệt hàng mượn') || $logged_user->can('Ban giám đốc duyệt hàng mượn')) {
            $query = ProductExportRequest::query();
            $query->where(function ($sql) use ($logged_user) {
                $departments = EmployeeManageDepartment::query()
                    ->where('employee_id', auth()->user()->id)
                    ->where('company_id', auth()->user()->info->company_id)->pluck('department_id')->toArray();
                if ($logged_user->can('Trưởng phòng duyệt xuất hàng vượt hạn mức công nợ')) {
                    $sql->orWhere(function ($sql1) use ($departments) {
                        $sql1->where('type', '!=', ProductExportRequest::XUAT_MUON)->where('status', ProductExportRequest::DOI_TP_DUYET)->whereIn('department_id', $departments);
                    });
                }
                if ($logged_user->can('Trưởng phòng duyệt hàng mượn')) {
                    $sql->orWhere(function ($sql1) use ($departments) {
                        $sql1->where('type', ProductExportRequest::XUAT_MUON)->where('status', ProductExportRequest::DOI_TP_DUYET)->whereIn('department_id', $departments);
                    });
                }
                if ($logged_user->can('Ban giám đốc duyệt xuất hàng vượt hạn mức công nợ')) {
                    $sql->orWhere(function ($sql1) {
                        $sql1->where('type', '!=', ProductExportRequest::XUAT_MUON)->where('status', ProductExportRequest::DOI_BGD_DUYET);
                    });
                }
                if ($logged_user->can('Ban giám đốc duyệt hàng mượn')) {
                    $sql->orWhere(function ($sql1) {
                        $sql1->where('type', ProductExportRequest::XUAT_MUON)->where('status', ProductExportRequest::DOI_BGD_DUYET);
                    });
                }
            });

            $count = $query->count();

            $result[] = [
                'group' => 'XUAT_NHAP_HANG',
                'name' => 'Phiếu yêu cầu xuất hàng cần duyệt',
                'link' => route('productExportRequest.index') . '?type=for_approve',
                'count' => $count
            ];
        }

        if ($logged_user->can('Ban kiểm soát duyệt giá nhập hàng trả lại') || $logged_user->can('BGD duyệt giá nhập hàng trả lại')) {
            $query = ProductImportRequest::query()->where(function ($sql) {
                if (auth()->user()->can('Ban kiểm soát duyệt giá nhập hàng trả lại')) {
                    $sql->orWhere('status', 10);
                }
                if (auth()->user()->can('BGD duyệt giá nhập hàng trả lại')) {
                    $sql->orWhere('status', 11);
                }
            });
            $result[] = [
                'group' => 'XUAT_NHAP_HANG',
                'name' => 'Phiếu yêu cầu nhập hàng cần duyệt',
                'link' => route('productImportRequest.forManager'),
                'count' => $query->count()
            ];
        }

        if ($logged_user->can('Trưởng phòng duyệt đề nghị thanh toán') ||
            $logged_user->can('Kế toán công nợ duyệt đề nghị thanh toán') ||
            $logged_user->can('Kế toán trưởng duyệt đề nghi thanh toán') ||
            $logged_user->can('Ban giám đốc duyệt đề nghi thanh toán') ||
            $logged_user->can('Kế toán thanh toán')
        ) {
            $query = BillPaymentRequest::query()->where('company_id', $logged_user->info->company_id);
            $query->where(function($query) use ($logged_user) {
                if ($logged_user->can('Trưởng phòng duyệt đề nghị thanh toán')) {
                    $departments = EmployeeManageDepartment::query()
                        ->where('employee_id', $logged_user->id)
                        ->where('company_id', $logged_user->info->company_id)->pluck('department_id')->toArray();
                    $query->orWhere(function ($sql) use ($departments) {
                        $sql->where('status', BillPaymentRequest::STATUS_AWAITING_MANAGE_APPROVE)
                            ->whereIn('department_id', $departments);
                    });
                }
                if ($logged_user->can('Kế toán công nợ duyệt đề nghị thanh toán')) {
                    $query->orWhere('status', BillPaymentRequest::STATUS_AWAITING_ACCOUNTING_DEPT_APPROVE);
                }
                if ($logged_user->can('Kế toán trưởng duyệt đề nghi thanh toán')) {
                    $query->orWhere('status', BillPaymentRequest::STATUS_AWAITING_CHIEF_ACCOUNTANT_APPROVE);
                }
                if ($logged_user->can('Ban giám đốc duyệt đề nghi thanh toán')) {
                    $query->orWhere('status', BillPaymentRequest::STATUS_AWAITING_BOARD_OF_MANAGER_APPROVE);
                }
                if ($logged_user->can('Kế toán thanh toán')) {
                    $query->orWhere('status', BillPaymentRequest::STATUS_AWAITING_CREATE_BILL_PAYMENT);
                }
            });
            $result[] = [
                'group' => 'DE_NGHI_THU_CHI',
                'name' => 'Phiếu đề nghị thanh toán cần duyệt',
                'link' => route('bill_payment_request.forApproved'),
                'count' => $query->count()
            ];
        }

        if ($logged_user->hasAnyPermission(['Kế toán duyệt quyết toán hợp đồng', 'Trưởng phòng duyệt quyết toán hợp đồng'])) {
            $query = SettlementContract::query();
            $type = 'waiting';
            if ($logged_user->can('Kế toán duyệt quyết toán hợp đồng')) {
                $type = 'accounting';
                $query->whereIn('status', [SettlementContract::DOI_KT_DUYET])
                    ->where('company_id', $logged_user->info->company_id);
            } else {
                $query->whereIn('status', [SettlementContract::DOI_TP_DUYET])
                    ->whereIn('created_by', $logged_user->department_members)->where('company_id', $logged_user->info->company_id);
            }

            $count = $query->count();

            $result[] = [
                'group' => 'HACH_QUYET_TOAN',
                'name' => 'Quyết toán hợp đồng cần duyệt',
                'link' => route('settlementContract.index', ['type' => $type]),
                'count' => $count
            ];
        }

        $count = SettlementContract::query()->where('status', SettlementContract::DOI_BGD_DUYET)
        ->where('valid_approver_id', auth()->user()->id)->where('company_id', $logged_user->info->company_id)->count();
        if ($count > 0) {
            $result[] = [
                'group' => 'HACH_QUYET_TOAN',
                'name' => 'Quyết toán hợp đồng cần duyệt',
                'link' => route('settlementContract.index', ['type' => 'waiting']),
                'count' => $count
            ];
        }


        if ($logged_user->can('Duyệt quyết toán hoa hồng quý')) {
            $count = BillCommissionSettlementQuarter::query()->where('status', BillCommissionSettlementQuarter::STATUS_WAITING_APPROVE)->count();

            $result[] = [
                'group' => 'HACH_QUYET_TOAN',
                'name' => 'Quyết toán hoa hồng quý cần duyệt',
                'link' => route('bill_commission_settlement_quarters.index') . '?_type=approved',
                'count' => $count
            ];
        }

        if ($logged_user->can('Kế toán trưởng duyệt phiếu chi')) {
            $count = BillPayment::query()->where('status', BillPayment::STATUS_AWAITING_ACCOUNTING_APPROVE)->count();

            $result[] = [
                'group' => 'DE_NGHI_THU_CHI',
                'name' => 'Phiếu chi cần duyệt',
                'link' => route('bill_payment.forApproved'),
                'count' => $count
            ];
        }

        if ($logged_user->can('Thủ quỹ duyệt phiếu chi')) {
            $count = BillPayment::query()->where('status', BillPayment::STATUS_AWAITING_APPROVE)->count();

            $result[] = [
                'group' => 'DE_NGHI_THU_CHI',
                'name' => 'Phiếu chi cần duyệt',
                'link' => route('bill_payment.forApproved'),
                'count' => $count
            ];
        }


        $query = RootOrderRequest::query();
        $assign_histories = AssignHistory::where(['company_id'=>auth()->user()->info->company_id, 'buy_employee_id'=>auth()->user()->id])->whereNull('employee_date_to')->get();
        $ids = [];
        foreach ($assign_histories as $item) {
            $parent_ids = RootOrderRequest::where('brand_id', $item->brand_id)->where('manufacture_id', $item->manufactures_id)->pluck('id')->toArray();
            foreach ($parent_ids as $parent_id) {
                if (!in_array($parent_id, $ids)) {
                    $ids[] = $parent_id;
                }
            }
        }
        $query->where(function ($sql) use ($ids) {
            if (auth()->user()->can('Trưởng phòng duyệt yêu cầu đặt hàng')) {
                $departments = EmployeeManageDepartment::query()
                    ->where('employee_id', auth()->user()->id)
                    ->where('company_id', auth()->user()->info->company_id)->pluck('department_id')->toArray();
                $sql->orWhere(function ($q) use ($departments) {
                    $q->where('status', RootOrderRequest::CHO_TP_DUYET)->whereIn('department_id', $departments);
                });
            }
            $sql->orWhere(function ($q) use ($ids) {
                $q->where('status', RootOrderRequest::CHO_DUYET)->whereIn('id', $ids);
            });
        });
        if ($query->count() > 0) {
            $result[] = [
                'group' => 'DAT_HANG',
                'name' => 'Phiếu yêu cầu đặt hàng cần duyệt',
                'link' => route('rootOrderRequest.forApprover'),
                'count' => $query->count()
            ];
        }



        $count = BillAssign::query()->where(['employee_id' => $logged_user->id, 'status' => BillAssign::STATUS_WAIT_HANDLE])->count();

        if ($count > 0) {
            $result[] = [
                'name' => 'Thông báo hoàn thiện hồ sơ',
                'link' => route('bill-assigns.index'),
                'count' => $count
            ];
        }

        if ($logged_user->can('Duyệt hợp đồng mua hàng trong nước')) {
            $count = InlandBuyContractNew::query()->where('type', InlandBuyContractNew::HOP_DONG_TU_DO)
                ->where('status', InlandBuyContractNew::CHO_DUYET)->where('company_id', $logged_user->info->company_id)->count();

            $result[] = [
                'group' => 'DAT_MUA_HANG_TRONG_NUOC',
                'name' => 'Hợp đồng trong nước tự do cần duyệt',
                'link' => route('inlandBuyContractNew.index') . '?type=free&_type=for-approved',
                'count' => $count
            ];
        }

        if ($logged_user->can('Duyệt hợp đồng mua hàng trong nước')) {
            $count = RuleInlandBuyContract::query()->where('status', '=', 2)->where('company_id', $logged_user->info->company_id)->count();

            $result[] = [
                'group' => 'DAT_MUA_HANG_TRONG_NUOC',
                'name' => 'Hợp đồng nguyên tắc đặt hàng trong nước cần duyệt',
                'link' => route('ruleInlandBuyContract.forApprover'),
                'count' => $count
            ];
        }

        if ($logged_user->can('Duyệt hợp đồng mua hàng trong nước')) {
            $count = InlandBuyContractNew::query()->where('type', InlandBuyContractNew::HOP_DONG_HANG)
                ->where('status', InlandBuyContractNew::CHO_DUYET)->where('company_id', $logged_user->info->company_id)->count();

            $result[] = [
                'group' => 'DAT_MUA_HANG_TRONG_NUOC',
                'name' => 'Hợp đồng trong nước theo hãng cần duyệt',
                'link' => route('inlandBuyContractNew.index') . '?type=firm&_type=for-approved',
                'count' => $count
            ];
        }


        if ($logged_user->can('Duyệt PI mua hàng trong nước')) {
            $count = InlandPurchaseInvoice::query()->where('status', InlandPurchaseInvoice::CHO_DUYET)
                ->where('type', 1)->where('company_id', $logged_user->info->company_id)
                ->count();

            $result[] = [
                'group' => 'DAT_MUA_HANG_TRONG_NUOC',
                'name' => 'PI trong nước cần duyệt',
                'link' => route('inlandPurchaseInvoice.index') . '?type=free&_type=for-approve',
                'count' => $count
            ];
        }

        if ($logged_user->can('Duyệt PI mua hàng trong nước')) {
            $count = InlandPurchaseInvoice::query()->where('status', InlandPurchaseInvoice::CHO_DUYET)
                ->where('type', 2)->where('company_id', $logged_user->info->company_id)
                ->count();

            $result[] = [
                'group' => 'DAT_MUA_HANG_TRONG_NUOC',
                'name' => 'PI trong nước theo hãng cần duyệt',
                'link' => route('inlandPurchaseInvoice.index') . '?type=firm&_type=for-approve',
                'count' => $count
            ];
        }

        if ($logged_user->can('Duyệt đơn hỏi hàng - PO trong nước')) {
            $count = InlandOrderSummaryNew::query()->where('status', InlandOrderSummaryNew::CHO_DUYET)
                ->where('type', 1)
                ->where('company_id', $logged_user->info->company_id)
                ->count();

            $result[] = [
                'group' => 'DAT_MUA_HANG_TRONG_NUOC',
                'name' => 'Đơn hỏi hàng - PO trong nước tự do',
                'link' => route('inlandOrderSummaryNew.index') . '?type=free&_type=for-approve',
                'count' => $count
            ];
        }

        if ($logged_user->can('Duyệt đơn hỏi hàng - PO trong nước')) {
            $count = InlandOrderSummaryNew::query()->where('status', InlandOrderSummaryNew::CHO_DUYET)
                ->where('type', 2)
                ->where('company_id', $logged_user->info->company_id)
                ->count();

            $result[] = [
                'group' => 'DAT_MUA_HANG_TRONG_NUOC',
                'name' => 'Đơn hỏi hàng - PO trong nước theo hãng',
                'link' => route('inlandOrderSummaryNew.index') . '?type=firm&_type=for-approve',
                'count' => $count
            ];
        }

        if ($logged_user->can('Xử lý yêu cầu sửa chữa')) {
            $count = WarrantyRepairRequest::query()
                ->where('status', '=', WarrantyRepairRequest::STATUS_WAITING_HANDLE)
                ->where('department_reception_id', $logged_user->info->department_id)
                ->count();

            $result[] = [
                'group' => 'BAO_HANH_SUA_CHUA',
                'name' => 'Yêu cầu sửa chữa - bảo hành cần xử lý',
                'link' => route('warrantyRepairRequest.index') . '?type=waiting_handle',
                'count' => $count
            ];
        }

        if ($logged_user->can('Tạo phiếu giao việc')) {

            $has_repairs = WrServiceContract::getQuantityHasRepair();

            $query = WrServiceContract::query()->where('status' , WrServiceContract::CO_HIEU_LUC)
                ->where('department_reception_id', $logged_user->info->department_id)
                ->where(function ($q) use ($has_repairs) {
                    $q->whereIn('id', $has_repairs);
                });

            $has_assembly_request_ids = AssemblyRequest::getQuantityHasAssemblyRequest();

            $warranty_repair_contract = clone $query;
            $count_warranty_repair_contract_addition_annex = $query->where('type', WrServiceContract::PL_BO_SUNG)->count();
            $count_warranty_repair_contract = $warranty_repair_contract->where('type', WrServiceContract::HOP_DONG)->count();
            $count_wr_warranty = WrServiceContract::where('type', WrServiceContract::BAO_HANH)->where('status' , WrServiceContract::BH_DA_DUYET)->where('department_reception_id', auth()->user()->info->department_id)->count();
            $count_assembly_request = AssemblyRequest::where('status', AssemblyRequest::CHO_GIAO_VIEC)->whereIn('id', $has_assembly_request_ids)->where('department_reception_id', $logged_user->info->department_id)->count();
            $count_assign_other_request = AssignOtherRequest::where('status', AssignOtherRequest::CHO_GIAO_VIEC)->where('department_reception_id', $logged_user->info->department_id)->count();

            $result[] = [
                'group' => 'BAO_HANH_SUA_CHUA',
                'name' => 'Phiếu chờ giao việc',
                'link' => route('WrAssignTasks.wait'),
                'count' => ($count_warranty_repair_contract_addition_annex + $count_warranty_repair_contract + $count_wr_warranty + $count_assembly_request + $count_assign_other_request)
            ];
        }

        if ($logged_user->can('Tạo phiếu cung cấp thông tin')) {
            $count = WarrantyRepairHandleRequest::query()->where('status', '=', WarrantyRepairHandleRequest::STATUS_AWAIT_INFORMATION)->count();

            $result[] = [
                'group' => 'BAO_HANH_SUA_CHUA',
                'name' => 'Yêu cầu xử lý sửa chữa - bảo hành cần cung cấp thông tin',
                'link' => route('warrantyRepairHandleRequest.index') . '?type=waiting_information',
                'count' => $count
            ];
        }

        if ($logged_user->can('Duyệt phiếu nhập kết quả')) {
            $count = WrImportResult::query()
                ->where('status', WrImportResult::CHO_DUYET_KET_QUA)
                ->where('company_id', $logged_user->info->company_id)
                ->count();
            $result[] = [
                'group' => 'BAO_HANH_SUA_CHUA',
                'name' => 'Chờ duyệt phiếu nhập kết quả giao việc',
                'link' => route('WrImportResults.index') . '?type=wait_approve_result',
                'count' => $count
            ];
        }

        if ($logged_user->can('Ban kiểm soát duyệt kết quả giao việc')) {
            $count = WrAssignTask::query()
                ->where('status', WrAssignTask::CHO_BKS_DUYET)
                ->whereNotNull('parent_id')->count();

            $result[] = [
                'group' => 'BAO_HANH_SUA_CHUA',
                'name' => 'Duyệt phiếu kết quả giao việc',
                'link' => route('WrApproveResults.index') . '?type=bks_approve_result',
                'count' => $count
            ];
        }

        $wr_service_quotation_ids = WrServiceQuotationProduct::query()->where('handle_type', 1)->pluck('wr_service_quotation_id')->toArray();
        $wr_service_quotation_ids = array_unique(array_merge($wr_service_quotation_ids, WrServiceQuotationExtendProduct::query()->pluck('wr_service_quotation_id')->toArray()));
        $count = WrServiceQuotation::query()->from('wr_service_quotations as wr_sq')
            ->leftJoin('warranty_repair_requests as wr', 'wr.id', '=', 'wr_sq.warranty_repair_request_id')
            ->where('wr.created_by', '=', auth()->user()->id)
            ->where(['wr_sq.type' => WrServiceQuotation::INFORMATION,
                'wr_sq.status' => WrServiceQuotation::STATUS_WAITING_QUOTATION])
            ->whereIn('wr_sq.id', $wr_service_quotation_ids)
            ->count();

        $result[] = [
            'group' => 'BAO_HANH_SUA_CHUA',
            'name' => 'Phiếu cung cấp thông tin cần làm báo giá',
            'link' => route('warrantyRepairInformationRequest.index') . '?permission=waiting_create_quotation',
            'count' => $count
        ];

        if ($logged_user->can('Nhập thông tin quản lý bán hàng')) {
            $count = Product::query()->where('status', Product::CHO_NHAP_THONG_TIN_BAN_HANG)->count();
            $result[] = [
                'group' => 'KE_TOAN_KHO',
                'name' => 'Hàng hóa chờ nhập thông tin bán hàng',
                'link' => route('product2.index') . '?type=approver',

                'count' => $count
            ];
        }

        $department_employee_ids = EmployeeManageDepartment::query()
            ->where('employee_id', $logged_user->id)
            ->pluck('department_id')
            ->toArray();

        // if ($logged_user->can('Xem hợp đồng dịch vụ SC - BH theo phòng ban') && in_array($logged_user->info->department_id, $department_employee_ids)) {
        //     $count = WrServiceContract::query()->where('status', WrServiceContract::CHO_DUYET)
        //         ->where( function($query) use ($department_employee_ids, $logged_user) {
        //             $query->whereIn('department_id', $department_employee_ids)->orWhere('approver_id', $logged_user->id);
        //         })->where('company_id', $logged_user->info->company_id)
        //         ->count();

        //     $result[] = [
        //         'group' => 'QUAN_LY_HOP_DONG',
        //         'name' => 'Hợp đồng dịch vụ sửa chữa cần duyệt',
        //         'link' => route('WarrantyRepairContracts.index').'?type=for-approve',
        //         'count' => $count
        //     ];
        // }

        if (in_array($logged_user->info->department_id, $department_employee_ids) || $logged_user->can('Duyệt PL giảm HDDV')) {
            $count_plg = WrServiceContract::where('type', WrServiceContract::PL_GIAM)->where('status', WrServiceContract::PLG_CHO_DUYET)
            ->where( function($query) use ($department_employee_ids, $logged_user) {
                $query->whereIn('department_id', $department_employee_ids)->orWhere('approver_id', $logged_user->id);
            })->count();
            $result[] = [
                'group' => 'QUAN_LY_HOP_DONG',
                'name' => 'Phụ lục giảm hợp đồng dịch vụ sửa chữa cần duyệt',
                'link' => route('WarrantyRepairContractAnnex.index').'?type=for-approve',
                'count' => $count_plg
            ];
        }

        if (in_array($logged_user->info->department_id, $department_employee_ids)) {
            $count_plbs = WrServiceContract::where('type', WrServiceContract::PL_BO_SUNG)->where('status', WrServiceContract::CHO_DUYET)
            ->where( function($query) use ($department_employee_ids, $logged_user) {
                $query->whereIn('department_id', $department_employee_ids)->orWhere('approver_id', $logged_user->id);
            })->count();
            $result[] = [
                'group' => 'QUAN_LY_HOP_DONG',
                'name' => 'Phụ lục bổ sung hợp đồng dịch vụ sửa chữa cần duyệt',
                'link' => route('WarrantyRepairContractAdditionAnnex.index').'?type=for-approve',
                'count' => $count_plbs
            ];
        }

        if ($logged_user->can('Hạch toán vận chuyển')) {
            $result[] = [
                'group' => 'VAN_CHUYEN',
                'name' => 'Chuyến xe chở hàng chờ hạch toán',
                'link' => route('deliveryTrip.index') . '?type=waiting',
                'count' => DeliveryTrip::where('company_id', $logged_user->info->company_id)
                    ->whereNull('is_hidden')
                    ->where('status', 1)->count(),
            ];
        }

        if ($logged_user->can('Hạch toán vận chuyển')) {
            $result[] = [
                'group' => 'VAN_CHUYEN',
                'name' => 'Chuyến xe khác chờ hạch toán',
                'link' => route('otherDeliveryTrip.index') . '?type=waiting',
                'count' => OtherDeliveryTrip::where('company_id', $logged_user->info->company_id)
                    ->where('code', '!=', '')
                    ->where('status', 1)->count(),
            ];
        }

        if ($logged_user->can('Duyệt chuyến xe khác')) {
            $result[] = [
                'group' => 'VAN_CHUYEN',
                'name' => 'Chuyến xe khác chờ duyệt',
                'link' => route('otherDeliveryTrip.index') . '?type=waitingApprove',
                'count' => OtherDeliveryTrip::where('company_id', $logged_user->info->company_id)
                    ->where('status', 5)->count(),
            ];
        }


        if ($logged_user->can('Ban kiểm soát duyệt kết quả kiểm kê')) {
            $result[] = [
                'group' => 'KIEM_KE',
                'name' => 'Kiểm kê vị trí chờ duyệt',
                'link' => route('positionInventoryResult.index') . '?type=wait-approve-result',
                'count' => PositionInventory::where('company_id', $logged_user->info->company_id)->where('type', PositionInventory::KIEM_KE)->where('status', PositionInventory::KK_CHO_DUYET)->count(),
            ];

            $result[] = [
                'group' => 'KIEM_KE',
                'name' => 'Kiểm kê hàng hóa chờ duyệt',
                'link' => route('self_inventory.index') . '?type=wait-approve',
                'count' => SelfInventory::where('company_id', $logged_user->info->company_id)->where('status', SelfInventory::CHO_KT_DUYET)->count(),
            ];
        }

        if ($logged_user->can('Lập phiếu kiểm kê kho theo vị trí')) {
            $warehouse_ids = WarehouseStocker::where('stocker_id', $logged_user->id)->pluck('warehouse_id')->toArray();
            $result[] = [
                'group' => 'KIEM_KE',
                'name' => 'Kế hoạch kiểm kê vị trí chờ duyệt',
                'link' => route('positionInventory.index') . '?type=wait-approve',
                'count' => PositionInventory::where('type', PositionInventory::KE_HOACH_KIEM_KE)->where('status', PositionInventory::DANG_KIEM)->whereHas('warehouses', function($q) use ($warehouse_ids) {
                    $q->whereIn('warehouse_id', $warehouse_ids);
                })->count(),
            ];
        }

        if ($logged_user->can('Trưởng phòng duyệt kế hoạch bán hàng nhân viên')) {
            $departments = EmployeeManageDepartment::query()
                ->where('employee_id', auth()->user()->id)
                ->where('company_id', auth()->user()->info->company_id)->pluck('department_id')->toArray();

            $count = MarketEmployeePlan::query()->where(function ($q) use ($departments) {
                $q->whereIn('status', [MarketEmployeePlan::CHO_TP_DUYET])
                    ->whereIn('department_id', $departments);
            })->count();

            $result[] = [
                'group' => 'KE_HOACH_PHAT_TRIEN_THI_TRUONG',
                'name' => 'Kế hoạch phát triển thị trường của nhân viên cần duyệt',
                'link' => route('plan_market_employee.forApprover'),
                'count' => $count
            ];
        }

        if ($logged_user->can('Duyệt kế hoạch phát triển thị trường phòng')) {
            $count = MarketDepartmentPlan::where('status', [MarketDepartmentPlan::CHO_DUYET])
                    ->where('company_id', auth()->user()->info->company_id)->count();

            $result[] = [
                'group' => 'KE_HOACH_PHAT_TRIEN_THI_TRUONG',
                'name' => 'Kế hoạch phát triển thị trường của phòng ban cần duyệt',
                'link' => route('plan_market_department.forApprover'),
                'count' => $count
            ];
        }

        if ($logged_user->can('Duyệt kế hoạch phát triển thị trường công ty')) {
            $count = MarketCompanyPlan::query()->where('status', [MarketCompanyPlan::CHO_DUYET])
                    ->where('company_id', auth()->user()->info->company_id)->count();

            $result[] = [
                'group' => 'KE_HOACH_PHAT_TRIEN_THI_TRUONG',
                'name' => 'Kế hoạch phát triển thị trường của công ty cần duyệt',
                'link' => route('plan_market_company.forApprover'),
                'count' => $count
            ];
        }

        //
        if ($logged_user->can('Trưởng phòng duyệt kế hoạch bán hàng nhân viên')) {
            $departments = EmployeeManageDepartment::query()
                ->where('employee_id', auth()->user()->id)
                ->where('company_id', auth()->user()->info->company_id)->pluck('department_id')->toArray();

            $count = SalesEmployeePlan::query()->where(function ($q) use ($departments) {
                $q->whereIn('status', [SalesEmployeePlan::CHO_TP_DUYET])
                    ->whereIn('department_id', $departments);
            })->count();

            $result[] = [
                'group' => 'KE_HOACH_BAN_HANG',
                'name' => 'Kế hoạch bán hàng của nhân viên cần duyệt',
                'link' => route('plan_sale_employee.forApprover'),
                'count' => $count
            ];
        }

        if ($logged_user->can('Duyệt kế hoạch bán hàng phòng')) {
            $count = SalesDepartmentPlan::query()->where(function ($q) {
                $q->whereIn('status', [SalesDepartmentPlan::CHO_DUYET])
                    ->where('company_id', auth()->user()->info->company_id);
            })->count();

            $result[] = [
                'group' => 'KE_HOACH_BAN_HANG',
                'name' => 'Kế hoạch bán hàng của phòng ban cần duyệt',
                'link' => route('plan_sale_department.forApprover'),
                'count' => $count
            ];
        }

        if ($logged_user->can('Duyệt kế hoạch bán hàng công ty')) {
            $count = SalesCompanyPlan::query()->where(function ($q) {
                $q->whereIn('status', [SalesCompanyPlan::CHO_DUYET])
                    ->where('company_id', auth()->user()->info->company_id);
            })->count();

            $result[] = [
                'group' => 'KE_HOACH_BAN_HANG',
                'name' => 'Kế hoạch bán hàng của công ty cần duyệt',
                'link' => route('plan_sale_company.forApprover'),
                'count' => $count
            ];
        }

        if ($logged_user->can('Ban kiểm soát duyệt giữ hàng')) {
            if ($logged_user->can('Trưởng phòng kế toán')) {
                $count = WarehousePrepickRequest::query()->where(function ($q) use ($logged_user) {
                    $q->where(function($p) use ($logged_user) {
                        if ($logged_user->can('Trưởng phòng kế toán')) {
                            $p->orWhere('status', '=', 3)->where('created_by', auth()->user()->id);
                        }
                        if ($logged_user->can('Ban kiểm soát duyệt giữ hàng')) {
                            $p->orWhere('status', '=', 4);
                        }
                    })->where('company_id', auth()->user()->info->company_id);
                })->count();
            } else {
                $count = WarehousePrepickRequest::query()->where(function ($q) {
                    $q->where('status', 4)
                        ->where('company_id', auth()->user()->info->company_id);
                })->count();
            }

            $result[] = [
                'group' => 'KE_TOAN_KHO',
                'name' => 'Phiếu xuất giữ chờ BKS duyệt',
                'link' => route('warehousePrepickRequest.index') . '?type=for-approve',
                'count' => $count
            ];
        }

        $total_product_import_direct_detail = ProductImportDirectDetail::query()
                        ->where('company_id', $logged_user->info->company_id)
                        ->where('employee_id', $logged_user->id)
                        ->where('qty', '>', 0)
                        ->exists();
        if ($total_product_import_direct_detail) {
            $product_import_direct_details = ProductImportDirectDetail::query()
                ->from('product_import_direct_details as pid')
                // ->where('product_import_direct_details.company_id', $logged_user->info->company_id)
                ->where('pid.employee_id', $logged_user->id)
                ->select(['pid.product_id',
                    'pid.employee_id',
                    DB::raw('SUM(pid.qty) as qty'),
                    ])
                ->groupBy(['pid.product_id', 'pid.employee_id'])
                ->having('qty', '>', 0);
            $products = Product::query()->from('products as p')
                ->select(['p.id', 'p.code as product_code', 'p.name as product_name','b.name as brand', 'pm.name as model', 'product_import_direct.qty as qty'])
                ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->with([
                    'units' => withUnits(),
                ])
                ->JoinSub($product_import_direct_details, 'product_import_direct', function ($join) {
                    $join->on('product_import_direct.product_id', '=', 'p.id');
                })->get();
            $result[] = [
                'group' => 'HANG_NHAP_THANG_CAN_XUAT',
                'name' => 'Hàng nhập thẳng cần xuất',
                'link' => 'javascript:void(0);',
                'count' => count($products),
                'objects' => ['type'=>'direct_import_products', 'data'=>$products]
            ];
        }

        if ($logged_user->can('Kế toán kho')) {
            $count_product_import_direct = ProductImportDirectTransfer::query()->where('status', '=', 2)->where('company_id', $logged_user->info->company_id)->count();
            if ($count_product_import_direct > 0) {
                $result[] = [
                    'group' => 'HANG_NHAP_THANG_CAN_XUAT',
                    'name' => 'Phiếu điều chuyển hàng nhập thẳng cần duyệt',
                    'link' => route('productImportDirectTransfers.index') . '?type=waiting_approve',
                    'count' => $count_product_import_direct
                ];
            }
        }


        $now = Carbon::now()->format('Y-m-d');
        $borrow_products = ProductExportRequestDetail::from('product_export_request_details as per_detail')
            ->join('product_export_requests as per','per.id','=', 'per_detail.parent_id')
            ->join('warehouse_export_requests as wer', 'wer.product_export_request_id', '=', 'per.id')
            ->join('warehouses as w', 'wer.warehouse_id', '=', 'w.id')
            ->where('per.type', ProductExportRequest::XUAT_MUON)
            ->where('per.borrow_status', ProductExportRequest::DA_MUON)
            ->where('per.return_date', '<=', $now)
            ->whereRaw('per_detail.base_exported_qty > per_detail.borrow_returned_qty')
            ->where('per.created_by', $logged_user->id)
            ->select([
                'w.code as warehouse_code', 'w.name as warehouse_name',
                'per.return_date', 'per.borrow_date', 'per.created_by', 'per_detail.product_id', 'per_detail.product_name',
                'per_detail.code as product_code', 'per_detail.unit_name',
                DB::raw('(CASE
                WHEN date(per.return_date) > "'.$now.'" THEN 1
                WHEN date(per.return_date) < "'.$now.'" THEN 2
                ELSE 3 END)
                as status'),
                DB::raw('SUM(per_detail.base_exported_qty - per_detail.borrow_returned_qty) as remain_qty')
            ])
            ->groupBy(['per_detail.product_id', 'per.created_by'])
            ->get();

        if ($borrow_products->count()) {
            $result[] = [
                'group' => 'HANG_MUON_HANG_GIU',
                'name' => 'Hàng mượn hết hạn',
                'link' => 'javascript:void(0);',
                'count' => count($borrow_products),
                'objects' => ['type'=>'borrow_products', 'data'=>$borrow_products]
            ];
        }

        $prepick_details = PrepickDetail::query()->from('prepick_details as pds')
            ->select(['pds.product_id', 'pds.employee_id', 'pds.expire_date', DB::raw('SUM(pds.qty) as prepick_qty')])
            ->where('pds.employee_id', $logged_user->id)
            ->where('pds.expire_date', '<=', $now)
            ->groupBy(['pds.product_id', 'pds.employee_id'])
            ->having('prepick_qty', '>', 0);
        $prepick_products = Product::query()->from('products as p')
            ->select(['p.id', 'p.code as product_code', 'p.name as product_name', 'prepick.prepick_qty as qty'])
            ->JoinSub($prepick_details, 'prepick', function ($join) {
                $join->on('prepick.product_id', '=', 'p.id');
            })
            ->with([
                'units' => withUnits(),
            ])->get();

        if ($prepick_products->count()) {
            $result[] = [
                'group' => 'HANG_MUON_HANG_GIU',
                'name' => 'Hàng giữ hết hạn',
                'link' => 'javascript:void(0);',
                'count' => count($prepick_products),
                'objects' => ['type'=>'prepick_products', 'data'=>$prepick_products]
            ];
        }

        $brand_ids = AssignHistory::where([
            'company_id'=>auth()->user()->info->company_id,
            'buy_employee_id'=>auth()->user()->id
            ])->whereNull('employee_date_to')->pluck('brand_id')->toArray();
        $manufacture_ids = AssignHistory::where([
            'company_id'=>auth()->user()->info->company_id,
            'buy_employee_id'=>auth()->user()->id
            ])->whereNull('employee_date_to')->pluck('manufactures_id')->toArray();
        $count = FirmWarrantyRequest::query()->where('status', FirmWarrantyRequest::CHO_DUYET)->whereIn('brand_id', $brand_ids)->whereIn('manufacture_id', $manufacture_ids)->count();
        $result[] = [
            'group' => 'YEU_CAU_HANG_BAO_HANH',
            'name' => 'Phiếu yêu cầu hãng bảo hành chờ duyệt',
            'link' => route('firmWarrantyRequest.index') . '?type=for-approved',
            'count' => $count
        ];

        if ($logged_user->can('Lập phiếu xác nhận bảo hành')) {
            $count = FirmWarranty::query()->where('status', FirmWarranty::DA_GUI_NCC)->where('company_id', auth()->user()->info->company_id)->count();
            $result[] = [
                'group' => 'YEU_CAU_HANG_BAO_HANH',
                'name' => 'Thư yêu cầu hãng bảo hành cần duyệt',
                'link' => route('firmWarranty.index') . '?type=for-approved',
                'count' => $count
            ];
        }

        if ($logged_user->can('Duyệt phiếu xác nhận bảo hành')) {
            $count = FirmWarrantyConfirm::query()->where('status', FirmWarrantyConfirm::CHO_DUYET)->where('company_id', auth()->user()->info->company_id)->count();
            $result[] = [
                'group' => 'YEU_CAU_HANG_BAO_HANH',
                'name' => 'Phiếu xác nhận bảo hành cần duyệt',
                'link' => route('firmWarrantyConfirm.index') . '?type=for-approved',
                'count' => $count
            ];
        }

        if ($logged_user->can('Ban kiểm soát duyệt giá vận chuyển quốc tế')) {
            $count = SummaryShippingPrice::query()->whereIn('status', [SummaryShippingPrice::TP_DA_DUYET])->count();
            $result[] = [
                'group' => 'VAN_CHUYEN',
                'name' => 'Phiếu tổng hợp vận chuyển quốc tế cần duyệt',
                'link' => route('delivery_international_general.forApprove'),
                'count' => $count
            ];
        }

        if ($logged_user->can('Trưởng phòng duyệt giá vận chuyển quốc tế')) {
            $department_ids =  EmployeeManageDepartment::where('employee_id', Auth::user()->id)->pluck('department_id')->toArray();
            $count = SummaryShippingPrice::query()->whereIn('status',[SummaryShippingPrice::CHO_TP_DUYET])->whereIn('department_id', $department_ids)->count();
            $result[] = [
                'group' => 'VAN_CHUYEN',
                'name' => 'Phiếu tổng hợp vận chuyển quốc tế cần duyệt',
                'link' => route('delivery_international_general.forDepartmentApprove'),
                'count' => $count
            ];
        }


        if ($logged_user->can('Duyệt phiếu phân công phòng phụ trách thương hiệu hãng sản xuất')) {
            $result[] = [
                'group' => 'MUA_HANG',
                'name' => 'Phiếu phân công phòng phụ trách thương hiệu - hãng sản xuất cần duyệt',
                'link' => route('assign-department-brand.index', ['type' => 'waiting_approve']),
                'count' => AssignDepartmentBallot::query()->where('status', AssignDepartmentBallot::CHO_DUYET)
                    ->where('company_id', $logged_user->info->company_id)
                    ->count(),
            ];
        }

        $department_employee_ids = EmployeeManageDepartment::query()
            ->where('employee_id', $logged_user->id)
            ->pluck('department_id')
            ->toArray();

        if ($logged_user->can('Tạo phiếu phân công nhân viên phụ trách hãng') || in_array($logged_user->info->department_id, $department_employee_ids)) {
            $departments = EmployeeManageDepartment::query()
                ->join('departments', 'departments.id', '=', 'employee_manage_departments.department_id')
                ->where('employee_manage_departments.employee_id', auth()->user()->id)
                ->where('employee_manage_departments.company_id', auth()->user()->info->company_id)->get();

            $manufacturesIds = AssignDepartmentBallot::query()->from('assign_department_ballots as adb')
                // ->join('assign_department_manufactures as adm', 'adb.id', '=', 'adm.assign_department_ballot_id')
                ->joinSub(function ($q) {
                    $q->from('assign_department_manufactures as adm')
                        ->whereRaw('id IN (select MAX(id) FROM assign_department_manufactures GROUP BY brand_id, manufactures_id)')
                        ->select('adm.*');
                }, 'adm', function ($join){
                    $join->on('adm.assign_department_ballot_id', '=', 'adb.id');
                })
                ->where('adb.status', 3)
                ->where(function ($q) use ($departments) {
                    $q->whereIn('adm.brand_department_id', $departments->pluck('department_id')->toArray())
                        ->orWhereIn('adm.buy_department_id', $departments->pluck('department_id')->toArray());
                })
                ->select( 'adm.manufactures_id')->distinct()->get()->pluck('manufactures_id')->toArray();

            $_check_has_assign = AssignHistory::query()
            ->whereIn('manufactures_id', $manufacturesIds)
            ->where('company_id', auth()->user()->info->company_id)
            ->where(function ($q) use ($departments) {
                $q->whereIn('brand_department_id', $departments->pluck('department_id')->toArray())
                    ->orWhereIn('buy_department_id', $departments->pluck('department_id')->toArray());
            })
            ->whereNull('date_to')
            ->exists();

            if ($_check_has_assign) {
                $assignHistory = AssignHistory::query()
                    ->whereIn('manufactures_id', $manufacturesIds)
                    ->where('company_id', auth()->user()->info->company_id)
                    ->where(function ($q) use ($departments) {
                        $q->whereIn('brand_department_id', $departments->pluck('department_id')->toArray())
                            ->orWhereIn('buy_department_id', $departments->pluck('department_id')->toArray());
                    })
                    ->whereNotNull('brand_employee_id')
                    ->whereNotNull('buy_employee_id')
                    ->whereNull('employee_date_to')
                    ->get();

                // những hãng mà chưa phân công người tạo vào phòng đại diện hoặc hãng
                $manu_ids = array_diff($manufacturesIds, $assignHistory->pluck('manufactures_id')->toArray());
                $a = AssignHistory::query()->whereIn('manufactures_id',$manu_ids)
                    ->where(function ($q) use ($departments) {
                        $q->whereNull('brand_employee_id')
                            ->orWhereNull('buy_employee_id');
                    })->where(function ($q) use ($departments) {
                        $q->whereIn('brand_department_id', $departments->pluck('department_id')->toArray())
                            ->orWhereIn('buy_department_id', $departments->pluck('department_id')->toArray());
                    });

                $count = 0;

                foreach ($a->get() as $item) {
                    $departments__ = $departments->pluck('department_id')->toArray();
                    if( in_array($item->brand_department_id, $departments__) && ( !$item->brand_employee_id)) {
                        $count += 1;
                        continue;
                    }

                    if((in_array($item->buy_department_id, $departments__) && ( !$item->buy_employee_id) )) {
                        $count += 1;
                    }
                }

                $result[] = [
                    'group' => 'MUA_HANG',
                    'name' => 'Cảnh báo phân công nhân viên phụ trách hãng',
                    'link' => route('assign.employee.create'),
                    'count' => $count
                ];
            }
        }

        if (auth()->user()->can('Ban kiểm soát duyệt giá mua dịch vụ') || auth()->user()->can('Trưởng phòng duyệt yêu cầu mua dịch vụ')) {
            $count = BuyServiceRequest::query()->where(function ($q) {
                if (auth()->user()->can('Ban kiểm soát duyệt giá mua dịch vụ')) {
                    $q->orWhere(function ($q) {
                        $q->where('status', BuyServiceRequest::CHO_KS_DUYET)->where('company_id', auth()->user()->info->company_id);
                    });
                }
                if (auth()->user()->can('Trưởng phòng duyệt yêu cầu mua dịch vụ')) {
                    $departments = EmployeeManageDepartment::query()
                    ->where('employee_id', auth()->user()->id)
                    ->where('company_id', auth()->user()->info->company_id)->pluck('department_id')->toArray();
                    $q->orWhere(function ($q) use ($departments) {
                        $q->where('status', BuyServiceRequest::CHO_TP_DUYET)->whereIn('department_id', $departments);
                    });
                }
            })->count();

            $result[] = [
                'group' => 'MUA_DICH_VU',
                'name' => 'Phiếu yêu cầu mua dịch vụ cần duyệt',
                'link' => route('buyServiceRequest.index') . '?type=for-approve',
                'count' => $count
            ];
        }

        if (auth()->user()->can('Duyệt hợp đồng mua dịch vụ')) {
            $count = BuyServiceContract::query()->where('status', BuyServiceContract::CHO_DUYET)->count();

            $result[] = [
                'group' => 'MUA_DICH_VU',
                'name' => 'Hợp đồng mua dịch vụ cần duyệt',
                'link' => route('buyServiceContract.index') . '?type=for-approve',
                'count' => $count
            ];
        }

        if (auth()->user()->can('Hạch toán mua dịch vụ')) {
            $count = BuyServiceAccountingRequest::query()->where('status', BuyServiceAccountingRequest::CHO_DUYET)->count();

            $result[] = [
                'group' => 'MUA_DICH_VU',
                'name' => 'Yêu cầu hạch toán mua dịch vụ cần duyệt',
                'link' => route('buyServiceAccountingRequest.index') . '?type=for-approve',
                'count' => $count
            ];
        }

        if ($logged_user->can('Duyệt phiếu phân chia thị trường theo nhân viên')) {
            $count = DivisionMarketDepartmentEmployee::where('status', [DivisionMarketDepartmentEmployee::CHO_DUYET])
                    ->where('company_id', auth()->user()->info->company_id)->count();

            $result[] = [
                'group' => 'PHAN_CHIA_THI_TRUONG_NHAN_VIEN',
                'name' => 'Phiếu phân chia thị trường theo nhân viên cần duyệt',
                'link' => route('division_market_employee.forApprover'),
                'count' => $count
            ];
        }


        $arrays = array();

        foreach ($result as $item) {
            if (@$item['group']) {
                $arrays[$item['group']][] = $item;
            }
        }

        foreach ($arrays as $array) {
            if (!array_sum(array_column($array, 'count'))) {
                unset($arrays[$array[0]['group']]);
            }
        }
        $total_items = 0;

        foreach ($arrays as $array) {
            foreach ($array as $item) {
                if ($item['count']) $total_items += 1;
            }
        }

        $json->data = ['data' => $arrays, 'total' => $total_items];
        return Response::json($json);

    }
    // Dữ liệu để vẽ biểu đồ màn dashboard
    public function saleByYear(Request $request)
    {
        $json = new stdClass();
        $year = $request->year;

        $quotations = Quotation::where('status', 1)->whereYear('created_at', $year);

        if (Auth::user()->isRole('Tổng giám đốc')) {

        } else if (Auth::user()->isRole('Giám đốc')) {
            $quotations = $quotations->whereIn('created_by', Auth::user()->company_members);
        } else if (Auth::user()->isRole('Trưởng phòng')) {
            $quotations = $quotations->whereIn('created_by', Auth::user()->department_members);
        } else {
            $quotations = $quotations->where('created_by', Auth::user()->id);
        }

        $quotations = $quotations->select([DB::raw('QUARTER(created_at) as quarter'), DB::raw('COUNT(*) as sl')])
            ->groupBy(['quarter'])->get();

        $contracts = Contract::where('status', 1)->whereYear('created_at', $year);

        if (Auth::user()->isRole('Tổng giám đốc')) {

        } else if (Auth::user()->isRole('Giám đốc')) {
            $quotations = $quotations->whereIn('created_by', Auth::user()->company_members);
        } else if (Auth::user()->isRole('Trưởng phòng')) {
            $contracts = $contracts->whereIn('created_by', Auth::user()->department_members);
        } else {
            $contracts = $contracts->where('created_by', Auth::user()->id);
        }

        $contracts = $contracts->select([DB::raw('QUARTER(created_at) as quarter'), DB::raw('COUNT(*) as sl')])
            ->groupBy(['quarter'])->get();

        $json->success = true;
        $json->data = [
            'quotation' => $quotations,
            'contract' => $contracts
        ];
        return Response::json($json);
    }

    public function refreshCsrf()
    {
        return csrf_token();
    }

    public function selectCompany($company_id)
    {
        $current_user = Auth::user();
        $company = $current_user->companies->where('id', $company_id)->first();
        if ($company) {
            session(['current_company' => $company]);
        }
        return redirect()->back();
    }
}
