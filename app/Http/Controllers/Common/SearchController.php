<?php

namespace App\Http\Controllers\Common;

use App\Contract;
use App\Datatables\Sale\Firm\FirmContractDatatable;
use App\Employee;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Warehouse\BorrowSellRequestsController;
use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\CompanyCost;
use App\Model\Accounting\Cost;
use App\Model\Accounting\OpeningContract;
use App\Model\Common\Company;
use App\Model\Common\EmployeeHasRole;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;

use App\Model\Common\VehicleBrand;
use App\Model\Common\VehicleLife;
use App\Model\Common\VehicleManufact;
use App\Model\Common\VehicleModel;
use App\Model\Contract\BuyDebtContractBeginning;

use App\Model\Customers\WrAssignTask;

use App\Model\Customers\WrServiceContract;
use App\Model\Insurance\InsurancePrincipleForm;
use App\Model\Warehouse\AccountingWarehouse;
use App\Model\Order\BuyContract;
use App\Model\Order\BuyContract2;
use App\Model\Order\BuyContractProduct2;
use App\Model\Order\InlandBuyContract;
use App\Model\Order\InlandBuyContract2;
use App\Model\Order\InlandBuyContractNew;
use App\Model\Product\Group;
use App\Model\Product\ProductBarcode;
use App\Model\Product\ProductGroupClassify;
use App\Model\Product\ProductHasRepairAccessory;
use App\Model\Product\ProductSupplier;
use App\Model\Sale\BuyServiceContract;
use App\Model\Sale\ContractProduct;
use App\Model\Sale\Customer;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Contract\FirmContractTabProduct;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\RootContractProduct;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\ServiceContractItemProduct;
use App\Model\Sale\Supplier;
use App\Model\Warehouse\BorrowSellProduct;
use App\Model\Warehouse\BorrowSellRequest;
use App\Model\Warehouse\PrepickDetail;
use App\Model\Warehouse\PrepickStockDetail;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductExportDetail;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\ProductImport;
use App\Model\Warehouse\ProductImportDetail;
use App\Model\Warehouse\Stock;
use App\Model\Warehouse\StockOfCompany;
use App\Model\Warehouse\Warehouse;
use App\Model\Warehouse\WarehouseExport;
use App\Model\Warehouse\WarehouseGroup;
use App\Model\Warehouse\WarehouseImport;
use App\Product;
use App\Services\Contracts\SearchContractService;
use App\Services\Contracts\SearchProductExportRequestService;
use App\Services\Sale\SearchRequest;
use Carbon\Carbon;
use FastPDF;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Response;
use Spatie\Permission\Models\Role;
use Validator;
use Yajra\DataTables\DataTables;

class SearchController extends Controller
{
    use ResponseTrait;

    public function searchEmployee(Request $request)
    {
        $keyword = $request->keyword;
        $permission = $request->type;
        if ($permission == 'Ký hợp đồng') {
            $permission = 'Duyệt hợp đồng';
            $employees = Employee::query();
        } else if ($permission) {
            // $employees = Employee::permission($permission);
            $employees = Employee::withPermissionCompany($permission);
        } else {
            $employees = Employee::query();
        }
        //        $ignore_yourself = $request->get('ignore_yourself');
        //        if ($ignore_yourself) {
        //            $employees->where('employees.id', '<>', auth()->id());
        //        }
        $employees->leftJoin('employee_infos', 'employee_infos.id', '=', 'employees.employee_info_id')
            ->leftJoin('departments', 'employee_infos.department_id', '=', 'departments.id')
            ->where('employees.status', 1);
        if ($request->level == 1) {
            if (
                $request->type == 'Duyệt báo giá' ||
                $request->type == 'Duyệt hợp đồng' ||
                $request->type == 'Ký hợp đồng' ||
                $request->type == 'Duyệt yêu cầu đặt hàng' ||
                $request->type == 'Duyệt yêu cầu đặt hàng ngoài'
            ) {
                $department_employee_ids = EmployeeManageDepartment::where('department_id', Auth::user()->info->department_id)->pluck('employee_id')->toArray();
                $part_employee_ids = EmployeeManagePart::where('part_id', Auth::user()->info->part_id)->pluck('employee_id')->toArray();
                $employee_ids = array_merge($department_employee_ids, $part_employee_ids);
                if ($request->type == 'Ký hợp đồng') {
                    $employees = $employees->where(function ($q) use ($permission, $employee_ids) {
                        return $q->permission($permission)
                            ->orWhereIn('employees.id', $employee_ids);
                    });
                } else {
                    $employees = $employees->whereIn('employees.id', $employee_ids);
                }
            }
        } else if ($request->level == 2) {
            $role_ids = Role::whereIn('name', ['Giám đốc', 'Ban Giám đốc'])->pluck('id')->toArray();
            $employee_ids = EmployeeHasRole::whereIn('role_id', $role_ids)->pluck('employee_id')->toArray();
            $employees = $employees->where(function ($q) use ($employee_ids) {
                $q->whereIn('employees.id', $employee_ids)
                    ->orWhereIn('employees.id', Auth::user()->company_members);
            });
        }

        if (!empty($request->role)) {
            $employee_ids = EmployeeHasRole::where('role_id', $request->role)->pluck('employee_id')->toArray();
            $employees = $employees->whereIn('employees.id', $employee_ids);
        }

        if (!empty($keyword)) {
            $employees = $employees->where(function ($query) use ($keyword) {
                $query->where('employee_infos.fullname', 'like', '%' . $keyword . '%')
                    ->orWhere('employee_infos.code', 'like', '%' . $keyword . '%');
            });
        }

        if (!empty($request->code)) {
            $employees = $employees->where('employee_infos.code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->search_company_id)) {
            // Do 1 tk có thể ở nhiều công ty khác nhau nhưng nên tìm như này thì nó chỉ đang đến 1 công ty thôi
            // $employees = $employees->where('employee_infos.company_id', $request->search_company_id);
        }

        $employees = $employees->select(['employee_infos.fullname as name', 'employee_infos.code', 'employees.id', 'departments.name as department_name', 'departments.id as department_id'])
            ->with([
                'roles' => function ($query) use ($request) {
                    $query->orderBy('employee_has_roles.position');
                    if ($request->role_by_company_current == "true") {
                        $query->where('company_id', Auth::user()->info->company_id);
                    }
                }
            ]);
        return Datatables::of($employees)
            ->addIndexColumn()
            ->make(true);
    }

    public function searchAllEmployee(Request $request)
    {
        $query = Employee::query()->with(['info.department'])->where('status', 1);

        if (!empty($request->fullname)) {
            $query->whereHas('info', function ($sql) use ($request) {
                $sql->where('fullname', 'like', '%' . $request->fullname . '%');
            });
        }

        if (!empty($request->code)) {
            $query->whereHas('info', function ($sql) use ($request) {
                $sql->where('code', 'like', '%' . $request->code . '%');
            });
        }
        $employees = $query->get();
        return Datatables::of($employees)
            ->editColumn('fullname', function ($object) {
                return $object->info->fullname ?? null;
            })
            ->editColumn('code', function ($object) {
                return $object->info->code ?? null;
            })
            ->editColumn('department_name', function ($object) {
                return $object->info->department->name ?? null;
            })
            ->addIndexColumn()
            ->make(true);
    }


    public function searchCustomer(Request $request)
    {
        $keyword = $request->keyword;
        $customers = Customer::where('status', 1);
        $relation = [
            'nation', 'province', 'district', 'ward', 'hamlet', 'contacts',
            'delivery_places' => function ($q) {
                $q->with(['nation', 'province', 'district', 'ward', 'hamlet']);
            }
        ];

        if ($request->type == 'all') {
        } else {
            if (empty($request->customer_type) || $request->customer_type == 2) {

                $customers = $customers->where('customer_type', 2);

                if (!empty($request->nation_id)) {
                    $customers = $customers->where('nation_id', $request->nation_id);
                }

                if (!empty($request->province_id)) {
                    $customers = $customers->where('province_id', $request->province_id);
                }

                if (!empty($keyword)) {
                    $customers = $customers->where(function ($q) use ($keyword) {
                        $q->where('fullname', 'like', '%' . $keyword . '%')->orWhere('code', 'like', '%' . $keyword . '%');
                    });
                }

                if (!empty($request->short_name)) {
                    $customers = $customers->where('short_name', 'like', '%' . $request->short_name . '%');
                }

                if (!empty($request->tax_code)) {
                    $customers = $customers->where('tax_code', 'like', '%' . $request->tax_code . '%');
                }
            } else if ($request->customer_type == 1) {
                $customers = $customers->where('customer_type', 1);

                if (empty($request->phone)) {
                    $customers = $customers->where('id', -1);
                } else {
                    $customers = $customers->where('mobile', 'regexp', "(^|, |,)" . $request->phone . "(,|$)");
                }

                if ($request->disabled) {
                    if (!empty($request->province_id)) {
                        $customers = $customers->where('province_id', $request->province_id);
                    }
                }

                $relation = array_merge(
                    $relation,
                    ['registers' => function ($q) {
                        $q->where('expired_date', '>=', Carbon::now())->where('employee_id', '!=', Auth::user()->id);
                    }]
                );
            }
        }

        if ($request->code) {
            $customers->where('code', 'like', "%$request->code%");
        }

        if ($request->fullname) {
            $customers->where('fullname', 'like', "%$request->fullname%");
        }

        $customers = $customers->select([
            'id', 'code', 'fullname', 'short_name', 'customer_type', 'nation_id', 'province_id', 'district_id',
            'ward_id', 'hamlet_id', 'apartment_number', 'email', 'mobile', 'tax_code', 'gara_name', 'type_calculate_interest', 'limit_export_debt', 'limit_interest_bearing_debt', 'is_manufacturer'
        ])
            ->with($relation);

        return Datatables::of($customers)
            ->addColumn('type', function ($customer) {
                return $customer->customer_type == 1 ? 'Cá nhân' : 'Tổ chức';
            })
            ->addColumn('address', function ($customer) {
                return $customer->address;
            })
            ->editColumn('customer_type', function ($customer) {
                if ($customer->customer_type == 1) return 'Cá nhân';
                return 'Tổ chức';
            })
            ->editColumn('type_calculate_interest_name', function ($customer) {
                return Customer::TYPE_CALCULATE_INTERESTS[$customer->type_calculate_interest] ?? null;
            })
            ->rawColumns(['fullname'])
            ->addIndexColumn()
            ->make(true);
    }

    public function searchObject(Request $request)
    {
        $customers = DB::table('customers')->select([
            'id', 'code', 'fullname', 'status',
            DB::raw('(CASE WHEN is_supplier = 1 THEN "App\\\Model\\\Sale\\\Supplier" ELSE "App\\\Model\\\Sale\\\Customer" END) as type_object')
        ])
            ->where('status', 1);
        if ($request->code) {
            $customers = $customers->where('code', 'like', "%$request->code%");
        }
        if ($request->fullname) {
            $customers = $customers->where('fullname', 'like', "%$request->fullname%");
        }
        $employees = DB::table('employees as e')
            ->leftJoin('employee_infos as in', 'e.employee_info_id', '=', 'in.id')
            ->select(['e.id', 'in.code as code', 'in.fullname as fullname', 'e.status', DB::raw('"App\\\Employee" as type_object')])
            ->where('e.status', 1);
        if ($request->code) {
            $employees = $employees->where('code', 'like', "%$request->code%");
        }
        if ($request->fullname) {
            $employees = $employees->where('fullname', 'like', "%%$request->fullname");
        }
        $results = $customers->union($employees);
        return Datatables::of($results)
            ->rawColumns(['fullname'])
            ->addIndexColumn()
            ->make(true);
    }

    public function searchCustomerWithContract(Request $request)
    {
        $customers = Customer::where('status', 1)
            ->select(['id', 'fullname', 'code', 'tax_code'])
            ->with([
                'contracts' => function ($q) {
                    $q->where('status', 1)
                        ->where('payment_complete', '!=', 1)
                        ->with([
                            'payments' => function ($q1) {
                                $q1->select(['id', 'contract_id', 'amount', 'percent', 'deadline', 'index'])
                                    ->with(['receipts']);
                            }
                        ])
                        ->select(['id', 'code', 'customer_id']);
                }
            ]);


        if (!empty($request->name)) {
            $customers = $customers->where('fullname', 'like', '%' . $request->name . '%');
        }

        if (!empty($request->code)) {
            $customers = $customers->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->tax_code)) {
            $customers = $customers->where('tax_code', 'like', '%' . $request->tax_code . '%');
        }

        return Datatables::of($customers)
            ->addIndexColumn()
            ->make(true);
    }

    // Tìm kiếm product
    public function searchProduct(Request $request)
    {
        $products = Product::from('products')
            ->leftJoin('product_models as pm', 'products.model_id', '=', 'pm.id');
        $select = ['products.*', 'pm.name as model_name'];
        $with = ['group', 'product_galleries', 'model', 'manufacture', 'brand', 'barcodes', 'origin', 'image', 'thumbnails'];

        if ($request->recipe == 1) {
            array_push($with, 'recipe_products');
        }

        if ($request->type == 'include_deleted') {
        } else {
            $products = $products->where('products.status', '!=', 0);
        }

        if (!empty($request->price_type)) {
            $products = $products->leftJoin('product_units as pu', function ($join) {
                $join->on('products.id', '=', 'pu.product_id');
            })
                ->leftJoin('product_company_coefficients as pcc', function ($join) {
                    $join->on('pcc.product_id', '=', 'products.id')->on('pcc.company_id', '=', DB::raw(Auth::user()->info->company_id));
                })
                ->leftJoin('product_unit_prices as pp', function ($join) {
                    $join->on('pp.product_unit_id', '=', 'pu.id');
                })
                ->leftJoin('units as u', function ($join) {
                    $join->on('pu.unit_id', '=', 'u.id');
                })
                ->where('pu.is_base', '=', true)
                ->where('pp.price_type_id', $request->price_type);
            $select = array_merge($select, [
                'u.name as unit_name', 'pp.sale_max_percent', 'pu.liquidation_sale_max_percent',
                DB::raw('(CASE WHEN pcc.coefficient IS NOT NULL THEN ROUND(pp.price * pcc.coefficient / 1000) * 1000 ELSE pp.price END) as price'),
            ]);
        }

        if ($request->for_update_list_products) {
            $products = $products->leftJoin('product_units as pu', function ($join) {
                $join->on('products.id', '=', 'pu.product_id');
            })
                ->leftJoin('product_company_coefficients as pcc', function ($join) {
                    $join->on('pcc.product_id', '=', 'products.id')->on('pcc.company_id', '=', DB::raw(Auth::user()->info->company_id));
                })
                ->leftJoin('product_unit_prices as pp', function ($join) {
                    $join->on('pp.product_unit_id', '=', 'pu.id');
                })
                ->leftJoin('units as u', function ($join) {
                    $join->on('pu.unit_id', '=', 'u.id');
                })
                ->where('pu.is_base', '=', true)->where('pp.price_type_id', 1)->where('products.status', '=', 1);
        }

        if ($request->type == 'has_prepick') {
            $ids = PrepickDetail::from('prepick_details as psd')
                ->where('psd.employee_id', Auth::user()->id)
                ->where('psd.qty', '>', 0)
                ->pluck('psd.product_id')->toArray();
            $products = $products->whereIn('products.id', $ids);
        }

        if ($request->type == 'for_accounting_prepick_cancel') {
            $ids = PrepickDetail::from('prepick_details as psd')
                ->where('psd.company_id', Auth::user()->info->company_id)
                ->where('psd.qty', '>', 0)
                ->pluck('psd.product_id')->toArray();
            $products = $products->whereIn('products.id', $ids);
        }

        $sub = Stock::query()->from('stocks as st');

        if (!empty($request->warehouse_id)) $sub = $sub->where('st.warehouse_id', '=', $request->warehouse_id);
        if (!empty($request->warehouses)) $sub = $sub->whereIn('st.warehouse_id', $request->warehouses);

        // Nếu không gửi kho lên thì lấy các kho vật lý có liên kết đến kho kế toán của Công ty.
        // $logged_user = auth()->user();
        // $warehouse_current_user_ids = Warehouse::getByCompany()->pluck('id')->toArray();

        // if(empty($request->warehouses) && empty($request->warehouse_id)) {
        //     $sub = $sub->whereIn('warehouse_id', $warehouse_current_user_ids);
        //     // Nếu không lấy tồn theo kho thì sẽ lấy thêm tổng tồn của các công ty khác để show
        //     $other_stocks = Stock::from('stocks as st')
        //     ->select([''])
        //     ->leftjoin('stock_of_companies as stc','stc.stock_id','=','st.id')
        //     ->where('st.total_qty', '>', 0)
        //     ->where('stc.company_id','<>', Auth::user()->info->company_id);
        // }

        $is_liquidation_product = $request->get('is_liquidation_product') === 'true';

        if ($is_liquidation_product) {
            $warehouses_is_liquidation_ids = Warehouse::where(['type' => Warehouse::THANH_LY])
                ->where('company_id', Auth::user()->info->company_id)
                ->pluck('id')->toArray();
            $sub = $sub->whereIn('st.warehouse_id', $warehouses_is_liquidation_ids);
        }
        $select_sub = [
            'st.product_id',
            DB::raw('SUM(st.total_qty) as total_qty')
        ];

        if (!$request->is_self_inventory) {
            array_push($select_sub, DB::raw('SUM(stc.qty) as accounting_qty'));
            $sub = $sub->leftjoin('stock_of_companies as stc', 'stc.stock_id', '=', 'st.id')
                ->where('st.total_qty', '>', 0)
                ->where('stc.company_id', Auth::user()->info->company_id);
        } else {
            array_push($select_sub, DB::raw('SUM(st.accounting_qty) as accounting_qty'));
        }
        $sub = $sub->select($select_sub)->groupBy(['st.product_id']);

        $products = $products->leftJoinSub($sub, 's', function ($join) {
            $join->on('products.id', '=', 's.product_id');
        });

        // Lấy số lượng giữ hiện tại theo Công ty.
        $prepicks = PrepickDetail::query()
            ->select(['product_id', DB::raw('sum(qty) as prepick_qty')])
            ->where('company_id', Auth::user()->info->company_id)
            ->groupBy('product_id');

        $products = $products->leftJoinSub($prepicks, 'pre', function ($join) {
            $join->on('products.id', '=', 'pre.product_id');
        });
        $select = array_merge($select, [DB::raw('s.accounting_qty as in_stock')], [DB::raw('pre.prepick_qty as prepick_qty')]);
        if ($request->type == 'has_stock' || $is_liquidation_product || $request->type == 'position_transfers') {
            $products = $products->whereRaw('s.accounting_qty > 0');
        }

        if (!empty($request->name)) {
            $products = $products->where(function ($q) use ($request) {
                $q->where('products.name', 'like', '%' . $request->name . '%')
                    ->orWhere('products.code', 'like', '%' . $request->name . '%');
            });
        }

        if (!empty($request->code)) {
            $products = $products->where('products.code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->productIds)) {
            $products = $products->whereNotIn('products.id', $request->productIds);
        }

        if ($request->is_service_quotation == 'true') {
            $products = $products->whereIn('products.product_type', ['accessories', 'lubricant']);
        }

        if (!empty($request->model)) {
            $products = $products->where('products.model_id', '=', $request->model);
        }

        if (!empty($request->brand_id)) {
            $products = $products->where('products.brand_id', '=', $request->brand_id);
        }

        if (!empty($request->brand_ids)) {
            $products = $products->whereIn('products.brand_id', $request->brand_ids);
        }

        // Loại bỏ hàng hoá làm dịch vụ
        $products = $products->where('product_type', '!=', 'service_product');

        if (!empty($request->product_type)) {
            $products = $products->where('products.product_type', '=', $request->product_type);
        }

        if (!empty($request->product_types)) {
            $products = $products->whereIn('products.product_type', $request->product_types);
        }

        if (!empty($request->group_id)) {
            $products = $products->where('products.group_id', '=', $request->group_id);
        }

        if (!empty($request->group_ids)) {
            $products = $products->whereIn('products.group_id', $request->group_ids);
        }

        if (!empty($request->origin_id)) {
            $products = $products->where('products.origin_id', '=', $request->origin_id);
        }

        if (!empty($request->manufacture_id)) {
            $products = $products->where('products.manufacture_id', '=', $request->manufacture_id);
        }

        if (!empty($request->scope_id)) {
            $group_ids = ProductGroupClassify::where('scope_id', $request->scope_id)->pluck('group_id')->toArray();
            $products = $products->whereIn('products.group_id', $group_ids);
        }

        if (!empty($request->chapter_id)) {
            $group_ids = ProductGroupClassify::where('chapter_id', $request->chapter_id)->pluck('group_id')->toArray();
            $products = $products->whereIn('products.group_id', $group_ids);
        }

        if (!empty($request->job_group_id)) {
            $group_ids = ProductGroupClassify::where('job_group_id', $request->job_group_id)->pluck('group_id')->toArray();
            $products = $products->whereIn('products.group_id', $group_ids);
        }

        if (!empty($request->job_cluster_id)) {
            $group_ids = ProductGroupClassify::where('job_cluster_id', $request->job_cluster_id)->pluck('group_id')->toArray();
            $products = $products->whereIn('products.group_id', $group_ids);
        }

        if (!empty($request->product_cate)) {
            $products = $products->where('products.product_cate', '=', $request->product_cate);
        }

        if (!empty($request->product_cates)) {
            $products = $products->whereIn('products.product_cate', $request->product_cates);
        }

        if (!empty($request->barcode)) {
            //            $product_ids = ProductBarcode::where('barcode_id', $request->barcode)->pluck('product_id')->toArray();
            $products = $products->where('barcode_id', $request->barcode);
        }

        if (!empty($request->supplier)) {
            $product_ids = ProductSupplier::where('supplier_id', $request->supplier)->pluck('product_id')->toArray();
            $products = $products->whereIn('id', $product_ids);
        }

        if ($request->promotion) {
            $products = $products->where('products.promotion', 1);
        }

        if ($request->service_contract_id) {
            $ids = ServiceContractItemProduct::query()->where('service_contract_id', $request->service_contract_id);
            if ($request->request_type == 'annex') {
                $ids = $ids->whereRaw('(qty - exported_qty) > 0');
            }
            $ids = $ids->pluck('product_id')->toArray();
            $products = $products->whereIn('products.id', $ids);
        }

        if ($request->firm_contract_id) {
            $firm_contract_id = $request->firm_contract_id;
            $ids = FirmContractTabProduct::query()->where('firm_contract_id', $firm_contract_id);
            if ($request->request_type == 'annex') {
                $ids = $ids->whereRaw('(quantity - exported_qty) > 0');
            }
            $ids = $ids->pluck('product_id')->toArray();
            $products = $products->whereIn('products.id', $ids);
        }

        if ($request->buy_contract2_id) {
            $ids = BuyContractProduct2::where('parent_id', $request->buy_contract2_id);
            if ($request->request_type == 'annex') {
                $ids->whereRaw('available_qty > 0');
            }
            $ids = $ids->pluck('product_id')->toArray();
            $products = $products->whereIn('products.id', $ids);
        }

        if ($request->repair_for) {
            $ids = ProductHasRepairAccessory::where('base_product_id', $request->repair_for)->pluck('product_id')->toArray();
            $products = $products->whereIn('products.id', $ids);
        }

        if ($request->group_id_use) {

            $ids = DB::table('productables')->where('productable_type', Group::class)
                ->where('productable_id', $request->group_id_use)->pluck('product_id')->toArray();
            $products->whereIn('products.id', $ids);
        }

        if ($request->product_id_use) {

            $ids = DB::table('productables')->where('productable_type', Product::class)
                ->where('productable_id', $request->product_id_use)->pluck('product_id')->toArray();
            $products->whereIn('products.id', $ids);
        }

        if ($request->vehicle_manufact_id) {

            $ids = DB::table('productables')->where('productable_type', VehicleManufact::class)
                ->where('productable_id', $request->vehicle_manufact_id)->pluck('product_id')->toArray();
            $products->whereIn('products.id', $ids);
        }

        if ($request->vehicle_brand_id) {

            $ids = DB::table('productables')->where('productable_type', VehicleBrand::class)
                ->where('productable_id', $request->vehicle_brand_id)->pluck('product_id')->toArray();
            $products->whereIn('products.id', $ids);
        }

        if ($request->vehicle_model_id) {

            $ids = DB::table('productables')->where('productable_type', VehicleModel::class)
                ->where('productable_id', $request->vehicle_model_id)->pluck('product_id')->toArray();
            $products->whereIn('products.id', $ids);
        }

        if ($request->vehicle_life_id) {

            $ids = DB::table('productables')->where('productable_type', VehicleLife::class)
                ->where('productable_id', $request->vehicle_life_id)->pluck('product_id')->toArray();
            $products->whereIn('products.id', $ids);
        }

        if ($request->check_in_stock && $request->check_in_stock == 1) {
            $products = $products->whereRaw('s.accounting_qty > 0');
        }

        if ($request->check_in_stock && $request->check_in_stock == 2) {
            $products = $products->whereRaw('s.accounting_qty <= 0');
        }

        $products = $products->with($with)
            ->select($select);

        if (empty($request->order)) {
            $products = $products->orderBy('created_at', 'DESC');
        }

        $result = Datatables::of($products)
            ->addColumn('product_name', function ($product) {
                return "<a href='javascript:void(0)' class='product_name'>$product->name</a>
                <div class='product-attributes d-none'>
                    <div style='max-width: 300px'>
                        <div class='mb-2'><u><b>Đặc điểm:</b></u></div>" .
                    (empty($product->product_attributes) ? 'Chưa có đặc điểm' : $product->product_attributes) .
                    (
                        $product->standard_accessories ?
                        "<div class='mt-2 mb-2'><u><b>Phụ kiện tiêu chuẩn:</b></u></div>" . $product->standard_accessories
                        : ''
                    )
                    . "</div></div>";
            })
            ->editColumn('checkbox-id', function ($product) use ($request) {
                $product_checked_ids = json_decode($request->product_checked_ids, true) ?? [];
                return '<div class="border-checkbox-section">
                            <div class="border-checkbox-group border-checkbox-group-primary">
                                <input class="border-checkbox pick_id" type="checkbox" data-id="' . $product->id . '" id="pick_' . $product->id . '" ' . (in_array($product->id, $product_checked_ids) ? 'checked' : '') . '>
                                <label class="border-checkbox-label m-0" for="pick_' . $product->id . '"></label>
                            </div>
                        </div>';
            })
            ->editColumn('avatar', function ($product) {
                return $product->fancy_gallery;
            })
            ->editColumn('product_cate', function ($product) {
                return isset(Product::PRODUCT_CATES[$product->product_cate]) ? Product::PRODUCT_CATES[$product->product_cate] : "Chưa xác định";
            })
            ->editColumn('product_type', function ($product) {
                return isset(Product::PRODUCT_TYPES[$product->product_type]) ? Product::PRODUCT_TYPES[$product->product_type] : "Chưa xác định";
            })
            ->editColumn('code', function ($product) {
                return '<a target="_blank" href="' . route('productShow', $product->id) . '">' . $product->code . '</a>';
            })
            ->editColumn('code_raw', function ($product) {
                return $product->code;
            })
            ->addColumn('all_barcodes', function ($product) {
                return $product->all_barcodes;
            })
            ->addColumn('group_id', function ($product) {
                return $product->group->name;
            })
            ->addColumn('in_stock', function ($product) {
                $stockOfCompany = StockOfCompany::query()
                    ->select([
                        'company_id',
                        DB::raw('sum(qty) as company_qty'),
                        'id'
                    ])
                    ->where('product_id', $product->id)
                    ->orderBy('company_id', 'ASC')
                    ->groupBy('company_id')->get();

                $in_stock = '<ul>';
                foreach ($stockOfCompany as $stc) {
                    $in_stock .= '<li><b>' . $stc->company->code . '</b>: ' . $stc->company_qty . '</li>';
                };
                return $in_stock . '</ul>';
            })
            ->addColumn('vat_percent', function ($product) {
                return $product->vat_percent ? floatval($product->vat_percent) : floatval($product->group->vat_percent);
            });

        if (!empty($request->price_type)) {
            $result = $result->editColumn('price', function ($product) use ($is_liquidation_product) {
                if ($is_liquidation_product) {
                    $rate_liquidation = $product->rate_liquidation !== null ? $product->rate_liquidation : ($product->group ? $product->group->rate_liquidation : 0);
                    $product->price_liquidation = $product->price - ($product->price * $rate_liquidation / 100);
                }
                return formatCurrency($product->price) . ' / ' . $product->unit_name;
            })->editcolumn('sale_max_percent', function ($product) {
                return formatCurrency($product->sale_max_percent);
            });
        }

        if (!empty($request->warehouse_id)) {
            $result = $result->editColumn('in_stock', function ($product) {
                return formatCurrency($product->in_stock) . " " . $product->base_unit->name;
            });
        }
        return $result->addIndexColumn()
            ->rawColumns(['product_name', 'avatar', 'product_attributes', 'name', 'code', 'in_stock', 'checkbox-id'])
            ->make(true);
    }


    // Tìm kiếm product
    public function searchProductStockBuyer(Request $request)
    {
        $products = Product::from('products')
            ->leftJoin('product_models as pm', 'products.model_id', '=', 'pm.id');
        $select = [
            'products.*', 'pm.name as model_name', 'stock.in_stocks', 'stock.in_promotion_stocks', 'stock.company_codes',
            DB::raw('COALESCE(stock.in_stock, 0) as in_stock')
        ];
        $with = ['group', 'product_galleries', 'model', 'manufacture', 'brand', 'barcodes', 'origin', 'image', 'thumbnails'];

        if ($request->recipe == 1) {
            array_push($with, 'recipe_products');
        }

        if ($request->type == 'include_deleted') {
        } else {
            $products = $products->where('products.status', '!=', 0);
        }

        if (!empty($request->product_id)) {
            $product = Product::find($request->product_id);
            $product_ids = DB::table('productables')
                ->where('productable_id', $request->product_id)
                ->where('productable_type', Product::class)
                ->pluck('product_id')->toArray();

            $product_id_by_groups = DB::table('productables')
                ->where('productable_id', $product->group_id)
                ->where('productable_type', Group::class)
                ->pluck('product_id')->toArray();

            $products->where(function ($q) use ($product_ids, $product_id_by_groups) {
                $q->where(function ($q1) use ($product_ids, $product_id_by_groups) {
                    $q1->where('products.product_type', 'accessories')->whereIn('products.id', array_merge($product_ids, $product_id_by_groups));
                })->orWhere('products.product_type', 'lubricant');
            });
        }

        if (!empty($request->price_type ?? '')) {
            $products = $products->leftJoin('product_units as pu', function ($join) {
                $join->on('products.id', '=', 'pu.product_id');
            })
                ->leftJoin('product_company_coefficients as pcc', function ($join) {
                    $join->on('pcc.product_id', '=', 'products.id')->on('pcc.company_id', '=', DB::raw(Auth::user()->info->company_id));
                })
                ->leftJoin('product_unit_prices as pp', function ($join) {
                    $join->on('pp.product_unit_id', '=', 'pu.id');
                })
                ->leftJoin('units as u', function ($join) {
                    $join->on('pu.unit_id', '=', 'u.id');
                })
                ->where('pu.is_base', '=', true)
                ->where('pp.price_type_id', $request->price_type);
            $select = array_merge($select, [
                'u.name as unit_name', 'pp.sale_max_percent', 'pu.liquidation_sale_max_percent',
                DB::raw('(CASE WHEN pcc.coefficient IS NOT NULL THEN ROUND(pp.price * pcc.coefficient / 1000) * 1000 ELSE pp.price END) as price'),
            ]);
        }

        if ($request->for_update_list_products) {
            $products = $products->leftJoin('product_units as pu', function ($join) {
                $join->on('products.id', '=', 'pu.product_id');
            })
                ->leftJoin('product_company_coefficients as pcc', function ($join) {
                    $join->on('pcc.product_id', '=', 'products.id')->on('pcc.company_id', '=', DB::raw(Auth::user()->info->company_id));
                })
                ->leftJoin('product_unit_prices as pp', function ($join) {
                    $join->on('pp.product_unit_id', '=', 'pu.id');
                })
                ->leftJoin('units as u', function ($join) {
                    $join->on('pu.unit_id', '=', 'u.id');
                })
                ->where('pu.is_base', '=', true)->where('pp.price_type_id', 1)->where('products.status', '=', 1);
        }

        if ($request->type == 'has_prepick') {
            $ids = PrepickDetail::from('prepick_details as psd')
                ->where('psd.employee_id', Auth::user()->id)
                ->where('psd.qty', '>', 0)
                ->pluck('psd.product_id')->toArray();
            $products = $products->whereIn('products.id', $ids);
        }

        $stock_company = Product::stockCompanies();
        $products->leftJoinSub($stock_company, 'stock', function ($join) {
            $join->on('products.id', '=', 'stock.product_id');
        });


        $is_liquidation_product = $request->get('is_liquidation_product') === 'true';

        if ($request->type == 'has_stock' || $is_liquidation_product || $request->type == 'position_transfers') {
            $products = $products->whereRaw('in_stock > 0');
        }

        if (!empty($request->name)) {
            $products = $products->where(function ($q) use ($request) {
                $q->where('products.name', 'like', '%' . $request->name . '%')
                    ->orWhere('products.code', 'like', '%' . $request->name . '%');
            });
        }

        if (!empty($request->code)) {
            $products = $products->where('products.code', 'like', '%' . $request->code . '%');
        }

        if ($request->is_service_quotation == 'true') {
            $products = $products->whereIn('products.product_type', ['accessories', 'lubricant']);
        }

        if (!empty($request->model)) {
            $products = $products->where('products.model_id', '=', $request->model);
        }

        if (!empty($request->brand_id)) {
            $products = $products->where('products.brand_id', '=', $request->brand_id);
        }

        if (!empty($request->brand_ids)) {
            $products = $products->whereIn('products.brand_id', $request->brand_ids);
        }

        if (!empty($request->productIds)) {
            $products = $products->whereNotIn('products.id', $request->productIds);
        }

        // Loại bỏ hàng hoá làm dịch vụ
        $products = $products->where('product_type', '!=', 'service_product');

        if (!empty($request->product_type)) {
            $products = $products->where('products.product_type', '=', $request->product_type);
        }

        if (!empty($request->product_types)) {
            $products = $products->whereIn('products.product_type', $request->product_types);
        }

        if (!empty($request->group_id)) {
            $products = $products->where('products.group_id', '=', $request->group_id);
        }

        if (!empty($request->group_ids)) {
            $products = $products->whereIn('products.group_id', $request->group_ids);
        }

        if (!empty($request->origin_id)) {
            $products = $products->where('products.origin_id', '=', $request->origin_id);
        }

        if (!empty($request->manufacture_id)) {
            $products = $products->where('products.manufacture_id', '=', $request->manufacture_id);
        }

        if (!empty($request->manufacture_ids)) {
            $products = $products->whereIn('products.manufacture_id', $request->manufacture_ids);
        }

        if (!empty($request->scope_id)) {
            $group_ids = ProductGroupClassify::where('scope_id', $request->scope_id)->pluck('group_id')->toArray();
            $products = $products->whereIn('products.group_id', $group_ids);
        }

        if (!empty($request->chapter_id)) {
            $group_ids = ProductGroupClassify::where('chapter_id', $request->chapter_id)->pluck('group_id')->toArray();
            $products = $products->whereIn('products.group_id', $group_ids);
        }

        if (!empty($request->job_group_id)) {
            $group_ids = ProductGroupClassify::where('job_group_id', $request->job_group_id)->pluck('group_id')->toArray();
            $products = $products->whereIn('products.group_id', $group_ids);
        }

        if (!empty($request->job_cluster_id)) {
            $group_ids = ProductGroupClassify::where('job_cluster_id', $request->job_cluster_id)->pluck('group_id')->toArray();
            $products = $products->whereIn('products.group_id', $group_ids);
        }

        if (!empty($request->product_cate)) {
            $products = $products->whereJsonContains('products.product_cate', $request->product_cate);
        }


        if (!empty($request->product_cates)) {
            $products = $products->where(function ($q) use ($request) {
                foreach ($request->product_cates as $product_cate) {
                    $q->orWhereJsonContains('products.product_cate', $product_cate);
                }
            });
        }

        if (!empty($request->barcode)) {
            $products = $products->where('barcode_id', $request->barcode);
        }

        if (!empty($request->supplier)) {
            $product_ids = ProductSupplier::where('supplier_id', $request->supplier)->pluck('product_id')->toArray();
            $products = $products->whereIn('id', $product_ids);
        }

        if ($request->promotion) {
            $products = $products->where('products.promotion', 1);
        }

        if ($request->contract_id) {
            $ids = ContractProduct::where('contract_id', $request->contract_id);
            if ($request->request_type == 'annex') {
                $ids->whereRaw('(quantity - exported_qty) > 0');
            }
            $ids = $ids->pluck('product_id')->toArray();
            $products = $products->whereIn('products.id', $ids);
        }

        if ($request->service_contract_id) {
            $ids = ServiceContractItemProduct::query()->where('service_contract_id', $request->service_contract_id);
            if ($request->request_type == 'annex') {
                $ids = $ids->whereRaw('(qty - exported_qty) > 0');
            }
            $ids = $ids->pluck('product_id')->toArray();
            $products = $products->whereIn('products.id', $ids);
        }

        if ($request->firm_contract_id) {
            $firm_contract_id = $request->firm_contract_id;
            $ids = FirmContractTabProduct::query()->where('firm_contract_id', $firm_contract_id);
            if ($request->request_type == 'annex') {
                $ids = $ids->whereRaw('(quantity - exported_qty) > 0');
            }
            $ids = $ids->pluck('product_id')->toArray();
            $products = $products->whereIn('products.id', $ids);
        }

        if ($request->buy_contract2_id) {
            $ids = BuyContractProduct2::where('parent_id', $request->buy_contract2_id);
            if ($request->request_type == 'annex') {
                $ids->whereRaw('available_qty > 0');
            }
            $ids = $ids->pluck('product_id')->toArray();
            $products = $products->whereIn('products.id', $ids);
        }

        if ($request->repair_for) {
            $ids = ProductHasRepairAccessory::where('base_product_id', $request->repair_for)->pluck('product_id')->toArray();
            $products = $products->whereIn('products.id', $ids);
        }

        if ($request->group_id_use) {

            $ids = DB::table('productables')->where('productable_type', Group::class)
                ->where('productable_id', $request->group_id_use)->pluck('product_id')->toArray();
            $products->whereIn('products.id', $ids);
        }

        if ($request->product_id_use) {

            $ids = DB::table('productables')->where('productable_type', Product::class)
                ->where('productable_id', $request->product_id_use)->pluck('product_id')->toArray();
            $products->whereIn('products.id', $ids);
        }

        if ($request->vehicle_manufact_id) {

            $ids = DB::table('productables')->where('productable_type', VehicleManufact::class)
                ->where('productable_id', $request->vehicle_manufact_id)->pluck('product_id')->toArray();
            $products->whereIn('products.id', $ids);
        }

        if ($request->vehicle_brand_id) {

            $ids = DB::table('productables')->where('productable_type', VehicleBrand::class)
                ->where('productable_id', $request->vehicle_brand_id)->pluck('product_id')->toArray();
            $products->whereIn('products.id', $ids);
        }

        if ($request->vehicle_model_id) {
            $ids = DB::table('productables')->where('productable_type', VehicleModel::class)
                ->where('productable_id', $request->vehicle_model_id)->pluck('product_id')->toArray();
            $products->whereIn('products.id', $ids);
        }

        if ($request->vehicle_life_id) {
            $ids = DB::table('productables')->where('productable_type', VehicleLife::class)
                ->where('productable_id', $request->vehicle_life_id)->pluck('product_id')->toArray();
            $products->whereIn('products.id', $ids);
        }
        if ($request->check_in_stock && $request->check_in_stock == 1) {
            $products = $products->havingRaw('in_stock > 0');
        }

        if ($request->check_in_stock && $request->check_in_stock == 2) {
            $products = $products->havingRaw('in_stock <= 0');
        }

        $products = $products->with($with)
            ->select($select);

        if (empty($request->order)) {
            $products = $products->orderBy('created_at', 'DESC');
        }

        $result = Datatables::of($products)
            ->addColumn('product_name', function ($product) {
                return "<a href='javascript:void(0)' class='product_name'>$product->name</a>
                <div class='product-attributes d-none'>
                    <div style='max-width: 300px'>
                        <div class='mb-2'><u><b>Đặc điểm:</b></u></div>" .
                    (empty($product->product_attributes) ? 'Chưa có đặc điểm' : $product->product_attributes) .
                    (
                        $product->standard_accessories ?
                        "<div class='mt-2 mb-2'><u><b>Phụ kiện tiêu chuẩn:</b></u></div>" . $product->standard_accessories
                        : ''
                    )
                    . "</div></div>";
            })
            ->editColumn('checkbox-id', function ($product) use ($request) {
                $product_checked_ids = json_decode($request->product_checked_ids, true) ?? [];
                return '<div class="border-checkbox-section">
                            <div class="border-checkbox-group border-checkbox-group-primary">
                                <input class="border-checkbox pick_id" type="checkbox" data-id="' . $product->id . '" id="pick_' . $product->id . '" ' . (in_array($product->id, $product_checked_ids) ? 'checked' : '') . '>
                                <label class="border-checkbox-label m-0" for="pick_' . $product->id . '"></label>
                            </div>
                        </div>';
            })
            ->editColumn('avatar', function ($product) {
                return $product->fancy_gallery;
            })
            ->editColumn('product_cate', function ($product) {
                $product_cate = json_decode($product->product_cate, true) ?? [];
                $product_cate = array_map(function ($val) {
                    return isset(Product::PRODUCT_CATES[$val]) ? Product::PRODUCT_CATES[$val] : "Chưa xác định";
                }, $product_cate);
                $html = '<div>';
                foreach ($product_cate as $val) {
                    $html .= '<div>- '.$val.'</div>';
                }
                $html .= '</div>';
                return $html;
            })
            ->editColumn('product_type', function ($product) {
                return isset(Product::PRODUCT_TYPES[$product->product_type]) ? Product::PRODUCT_TYPES[$product->product_type] : "Chưa xác định";
            })
            ->editColumn('code', function ($product) {
                return '<a target="_blank" href="' . route('productShow', $product->id) . '">' . $product->code . '</a>';
            })
            ->addColumn('all_barcodes', function ($product) {
                return $product->all_barcodes;
            })
            ->addColumn('time_guarantee', function ($product) {
                return $product->guarantee_data;
            })
            ->addColumn('group_id', function ($product) {
                return $product->group->name;
            })
            ->addColumn('in_stock', function ($product) {
                $in_stock = '<ul>';
                $companies = explode(',', $product->company_codes);
                $in_stocks = explode(',', $product->in_stocks);
                foreach ($companies as $key => $company_code) {
                    if ($in_stocks[$key] != 0) {
                        $in_stock .= '<li><b>' . $company_code . '</b>: ' . formatCurrency($in_stocks[$key], 2) . '</li>';
                    }
                }
                return $in_stock . '</ul>';
            })
            ->addColumn('in_stock_km', function ($product) {
                $in_stock = '<ul>';
                $companies = explode(',', $product->company_codes);
                $in_promotion_stocks = explode(',', $product->in_promotion_stocks);
                foreach ($companies as $key => $company_code) {
                    if ($in_promotion_stocks[$key] != 0) {
                        $in_stock .= '<li><b>' . $company_code . '</b>: ' . formatCurrency($in_promotion_stocks[$key]) . '</li>';
                    }
                }
                return $in_stock . '</ul>';
            })
            ->addColumn('vat_percent', function ($product) {
                return $product->vat_percent ? floatval($product->vat_percent) : floatval($product->group->vat_percent);
            });

        if (!empty($request->price_type)) {
            $result = $result->editColumn('price', function ($product) use ($is_liquidation_product) {
                if ($is_liquidation_product) {
                    $rate_liquidation = $product->rate_liquidation !== null ? $product->rate_liquidation : ($product->group ? $product->group->rate_liquidation : 0);
                    $product->price_liquidation = $product->price - ($product->price * $rate_liquidation / 100);
                }
                return formatCurrency($product->price) . ' / ' . $product->unit_name;
            })->editcolumn('sale_max_percent', function ($product) {
                return formatCurrency($product->sale_max_percent);
            });
        }

        if (!empty($request->warehouse_id)) {
            $result = $result->editColumn('in_stock', function ($product) {
                return formatCurrency($product->in_stock) . " " . $product->base_unit->name;
            });
        }
        return $result->addIndexColumn()
            ->rawColumns(['product_name', 'avatar', 'product_attributes', 'name', 'code', 'in_stock', 'checkbox-id', 'in_stock_km', 'product_cate'])
            ->make(true);
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws \Exception
     * search product cho màn tạo yêu cầu đặt hàng
     */
    public function searchProduct2(Request $request)
    {
        $products = Product::from('products')
            ->leftJoin('product_models as pm', 'products.model_id', '=', 'pm.id');
        $select = ['products.*', 'pm.name as model_name'];
        $with = ['group', 'product_galleries', 'model', 'manufacture', 'brand', 'barcodes'];

        if ($request->recipe == 1) {
            array_push($with, 'recipe_products');
        }

        if ($request->type == 'include_deleted') {
        } else {
            $products = $products->where('products.status', '!=', 0);
        }

        if (!empty($request->price_type)) {
            $products = $products->leftJoin('product_units as pu', function ($join) {
                $join->on('products.id', '=', 'pu.product_id');
            })
                ->leftJoin('product_company_coefficients as pcc', function ($join) {
                    $join->on('pcc.product_id', '=', 'products.id')->on('pcc.company_id', '=', DB::raw(Auth::user()->info->company_id));
                })
                ->leftJoin('product_unit_prices as pp', function ($join) {
                    $join->on('pp.product_unit_id', '=', 'pu.id');
                })
                ->leftJoin('units as u', function ($join) {
                    $join->on('pu.unit_id', '=', 'u.id');
                })
                ->where('pu.is_base', '=', true)
                ->where('pp.price_type_id', $request->price_type);
            $select = array_merge($select, [
                'u.name as unit_name', 'pp.sale_max_percent', 'pu.liquidation_sale_max_percent',
                DB::raw('(CASE WHEN pcc.coefficient IS NOT NULL THEN ROUND(pp.price * pcc.coefficient / 1000) * 1000 ELSE pp.price END) as price'),
            ]);
        }

        if ($request->type == 'has_prepick') {
            $ids = PrepickDetail::from('prepick_details as psd')
                ->join('stocks as s', 'psd.stock_id', '=', 's.id')
                ->where('psd.employee_id', Auth::user()->id)
                ->where('psd.qty', '>', 0)
                ->pluck('s.product_id')->toArray();
            $products = $products->whereIn('products.id', $ids);
        }

        $sub = Stock::where('total_qty', '>', 0);
        if (!empty($request->warehouse_id)) $sub = $sub->where('warehouse_id', '=', $request->warehouse_id);
        if (!empty($request->warehouses)) $sub = $sub->whereIn('warehouse_id', $request->warehouses);

        $warehouse_current_user_ids = Warehouse::getByCompany()->pluck('id')->toArray();

        if (empty($request->warehouses) && empty($request->warehouse_id)) {
            $sub = $sub->whereIn('warehouse_id', $warehouse_current_user_ids);
        }

        $is_liquidation_product = $request->get('is_liquidation_product') === 'true';

        if ($is_liquidation_product) {
            $warehouses_is_liquidation_ids = Warehouse::where(['type' => Warehouse::THANH_LY])
                ->where('company_id', Auth::user()->info->company_id)
                ->pluck('id')->toArray();
            $sub = $sub->whereIn('warehouse_id', $warehouses_is_liquidation_ids);
        }

        //
        $sub = $sub->select([
            'product_id',
            DB::raw('SUM(accounting_qty) as accounting_qty'),
            // DB::raw('SUM(prepick_qty) as prepick_qty'),
            DB::raw('SUM(total_qty) as total_qty')
        ])
            ->groupBy(['product_id']);

        $products = $products->leftJoinSub($sub, 's', function ($join) {
            $join->on('products.id', '=', 's.product_id');
        });
        $select = array_merge($select, [DB::raw('s.accounting_qty as in_stock')]);


        if ($request->check_in_stock && $request->check_in_stock == 1) {
            $products = $products->whereRaw('s.accounting_qty > 0');
        }

        if ($request->check_in_stock && $request->check_in_stock == 2) {
            $products = $products->whereRaw('s.accounting_qty <= 0');
        }

        if ($request->type == 'has_stock' || $is_liquidation_product) {
            $products = $products->whereRaw('s.accounting_qty > 0');
        }
        if ($request->type == 'position_transfers') {
            $products = $products->whereRaw('s.accounting_qty > 0');
        }

        if (!empty($request->name)) {
            $products = $products->where(function ($q) use ($request) {
                $q->where('products.name', 'like', '%' . $request->name . '%')
                    ->orWhere('products.code', 'like', '%' . $request->name . '%');
            });
        }

        if (!empty($request->code)) {
            $products = $products->where('products.code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->model)) {
            $products = $products->where('products.model_id', '=', $request->model);
        }

        if (!empty($request->brand_id)) {
            $products = $products->where('products.brand_id', '=', $request->brand_id);
        }

        // Loại bỏ hàng hoá làm dịch vụ
        $products = $products->where('product_type', '!=', 'service_product');

        if (!empty($request->product_type)) {
            $products = $products->where('products.product_type', '=', $request->product_type);
        }

        if (!empty($request->group_id)) {
            $products = $products->where('products.group_id', '=', $request->group_id);
        }

        if (!empty($request->group_ids)) {
            $products = $products->whereIn('products.group_id', $request->group_ids);
        }

        if (!empty($request->origin_id)) {
            $products = $products->where('products.origin_id', '=', $request->origin_id);
        }

        if (!empty($request->manufacture_id)) {
            $products = $products->where('products.manufacture_id', '=', $request->manufacture_id);
        }

        if (!empty($request->scope_id)) {
            $group_ids = ProductGroupClassify::where('scope_id', $request->scope_id)->pluck('group_id')->toArray();
            $products = $products->whereIn('products.group_id', $group_ids);
        }

        if (!empty($request->chapter_id)) {
            $group_ids = ProductGroupClassify::where('chapter_id', $request->chapter_id)->pluck('group_id')->toArray();
            $products = $products->whereIn('products.group_id', $group_ids);
        }

        if (!empty($request->job_group_id)) {
            $group_ids = ProductGroupClassify::where('job_group_id', $request->job_group_id)->pluck('group_id')->toArray();
            $products = $products->whereIn('products.group_id', $group_ids);
        }

        if (!empty($request->job_cluster_id)) {
            $group_ids = ProductGroupClassify::where('job_cluster_id', $request->job_cluster_id)->pluck('group_id')->toArray();
            $products = $products->whereIn('products.group_id', $group_ids);
        }

        if (!empty($request->product_cate)) {
            $products = $products->whereJsonContains('products.product_cate', $request->product_cate);
        }


        if (!empty($request->product_cates)) {
            $products = $products->where(function ($q) use ($request) {
                foreach ($request->product_cates as $product_cate) {
                    $q->orWhereJsonContains('products.product_cate', $product_cate);
                }
            });
        }

        if (!empty($request->barcode)) {
            //            $product_ids = ProductBarcode::where('barcode_id', $request->barcode)->pluck('product_id')->toArray();
            $products = $products->where('barcode_id', $request->barcode);
        }

        if (!empty($request->supplier)) {
            $product_ids = ProductSupplier::where('supplier_id', $request->supplier)->pluck('product_id')->toArray();
            $products = $products->whereIn('id', $product_ids);
        }

        if ($request->promotion) {
            $products = $products->where('products.promotion', 1);
        }

        if ($request->contract_id) {
            $ids = ContractProduct::where('contract_id', $request->contract_id);
            if ($request->request_type == 'annex') {
                $ids->whereRaw('(quantity - exported_qty) > 0');
            }
            $ids = $ids->pluck('product_id')->toArray();
            $products = $products->whereIn('products.id', $ids);
        }

        if ($request->service_contract_id) {
            $ids = ServiceContractItemProduct::query()->where('service_contract_id', $request->service_contract_id);
            if ($request->request_type == 'annex') {
                $ids = $ids->whereRaw('(qty - exported_qty) > 0');
            }
            $ids = $ids->pluck('product_id')->toArray();
            $products = $products->whereIn('products.id', $ids);
        }

        if ($request->firm_contract_id) {
            $firm_contract_id = $request->firm_contract_id;
            $ids = FirmContractTabProduct::query()->where('firm_contract_id', $firm_contract_id);
            if ($request->request_type == 'annex') {
                $ids = $ids->whereRaw('(quantity - exported_qty) > 0');
            }
            $ids = $ids->pluck('product_id')->toArray();
            $products = $products->whereIn('products.id', $ids);
        }


        if ($request->buy_contract2_id) {
            $ids = BuyContractProduct2::where('parent_id', $request->buy_contract2_id);
            if ($request->request_type == 'annex') {
                $ids->whereRaw('available_qty > 0');
            }
            $ids = $ids->pluck('product_id')->toArray();
            $products = $products->whereIn('products.id', $ids);
        }

        if ($request->repair_for) {
            $ids = ProductHasRepairAccessory::where('base_product_id', $request->repair_for)->pluck('product_id')->toArray();
            $products = $products->whereIn('products.id', $ids);
        }

        if ($request->group_id_use) {
            $ids = DB::table('productables')->where('productable_type', Group::class)
                ->where('productable_id', $request->group_id_use)->pluck('product_id')->toArray();
            $products->whereIn('products.id', $ids);
        }

        if ($request->product_id_use) {
            $ids = DB::table('productables')->where('productable_type', Product::class)
                ->where('productable_id', $request->product_id_use)->pluck('product_id')->toArray();
            $products->whereIn('products.id', $ids);
        }

        if ($request->vehicle_manufact_id) {
            $ids = DB::table('productables')->where('productable_type', VehicleManufact::class)
                ->where('productable_id', $request->vehicle_manufact_id)->pluck('product_id')->toArray();
            $products->whereIn('products.id', $ids);
        }

        if ($request->vehicle_brand_id) {
            $ids = DB::table('productables')->where('productable_type', VehicleBrand::class)
                ->where('productable_id', $request->vehicle_brand_id)->pluck('product_id')->toArray();
            $products->whereIn('products.id', $ids);
        }

        if ($request->vehicle_model_id) {
            $ids = DB::table('productables')->where('productable_type', VehicleModel::class)
                ->where('productable_id', $request->vehicle_model_id)->pluck('product_id')->toArray();
            $products->whereIn('products.id', $ids);
        }

        if ($request->vehicle_life_id) {
            $ids = DB::table('productables')->where('productable_type', VehicleLife::class)
                ->where('productable_id', $request->vehicle_life_id)->pluck('product_id')->toArray();
            $products->whereIn('products.id', $ids);
        }

        $products = $products->with($with)
            ->select($select);

        if (empty($request->order)) {
            $products = $products->orderBy('created_at', 'DESC');
        }

        $result = Datatables::of($products)
            ->addColumn('product_name', function ($product) {
                return "<a href='javascript:void(0)' class='product_name'>$product->name</a>
                <div class='product-attributes d-none'>
                    <div style='max-width: 300px'>
                        <div class='mb-2'><u><b>Đặc điểm:</b></u></div>" .
                    (empty($product->product_attributes) ? 'Chưa có đặc điểm' : $product->product_attributes) .
                    (
                        $product->standard_accessories ?
                        "<div class='mt-2 mb-2'><u><b>Phụ kiện tiêu chuẩn:</b></u></div>" . $product->standard_accessories
                        : ''
                    )
                    . "</div></div>";
            })
            ->editColumn('avatar', function ($product) {
                return $product->fancy_gallery;
            })
            ->editColumn('product_cate', function ($product) {
                $product_cate = json_decode($product->product_cate, true) ?? [];
                $product_cate = array_map(function ($val) {
                    return isset(Product::PRODUCT_CATES[$val]) ? Product::PRODUCT_CATES[$val] : "Chưa xác định";
                }, $product_cate);
                $html = '<div>';
                foreach ($product_cate as $val) {
                    $html .= '<div>- '.$val.'</div>';
                }
                $html .= '</div>';
                return $html;
            })
            ->editColumn('code', function ($product) {
                return '<a target="_blank" href="' . route('productShow', $product->id) . '">' . $product->code . '</a>';
            })
            ->addColumn('all_barcodes', function ($product) {
                return $product->all_barcodes;
            })
            ->addColumn('group_id', function ($product) {
                return $product->group->name;
            })
            ->addColumn('display_in_stock', function ($product) use ($request) {
                if ($request->query_stock == 1 && ($request->warehouse_id || $request->warehouse_group_id)) {
                    if ($request->warehouse_group_id) {
                        $warehouse_ids = Warehouse::where('warehouse_group_id', $request->warehouse_group_id)->pluck('id')->toArray();
                    } else {
                        $warehouse_ids = [$request->warehouse_id];
                    }
                    $employee_id = $request->employee_id ? $request->employee_id : Auth::user()->id;
                    $stock = Product::getStockDetail($product->id, $warehouse_ids, $request->unit_id, $employee_id, $request->customer_id);
                    if ($stock) {
                        return $stock->in_stock;
                    }
                    return '-';
                }

                return '-';
            })
            ->addColumn('display_in_stock_2', function ($product) {
                return '';
            })
            ->addColumn('vat_percent', function ($product) {
                return $product->vat_percent ? floatval($product->vat_percent) : floatval($product->group->vat_percent);
            });

        if (!empty($request->price_type)) {
            $result = $result->editColumn('price', function ($product) use ($is_liquidation_product) {
                if ($is_liquidation_product) {
                    $rate_liquidation = $product->rate_liquidation !== null ? $product->rate_liquidation : ($product->group ? $product->group->rate_liquidation : 0);
                    $product->price_liquidation = $product->price - ($product->price * $rate_liquidation / 100);
                }
                return formatCurrency($product->price) . ' / ' . $product->unit_name;
            })->editcolumn('sale_max_percent', function ($product) {
                return formatCurrency($product->sale_max_percent);
            });
        }

        if (!empty($request->warehouse_id)) {
            $result = $result->editColumn('in_stock', function ($product) {
                return formatCurrency($product->in_stock) . " " . $product->base_unit->name;
            });
        }


        return $result->addIndexColumn()
            ->rawColumns(['product_name', 'avatar', 'product_attributes', 'name', 'code', 'product_cate'])
            ->make(true);
    }

    public function searchFirmContract(Request $request)
    {
        $logged_user = Auth::user();
        $contracts = FirmContract::query()->with([
                'price_types',
                'parent_contract',
                'customer',
                'employee_create',
                'approver' => withInfo(),
            ])
        ->select('*', 'approved_time as approved_date')
        ->whereIn('type', [1, 4, 8])
        ->where('status', FirmContract::CO_HIEU_LUC);
        // if ($logged_user->can('Xem tất cả hợp đồng')) {

        // } else if ($logged_user->can('Xem hợp đồng công ty')) {
        //         $contracts = $contracts->where('company_id', $logged_user->info->company_id);
        // } else if ($logged_user->can('Xem hợp đồng phòng')) {
        //         $department_ids = EmployeeManageDepartment::where('employee_id', $logged_user->id)->where('company_id', $logged_user->info->company_id)->pluck('department_id')->toArray();
        //         $contracts = $contracts->whereIn('department_id', $department_ids);
        // } else if ($logged_user->can('Xem hợp đồng bộ phận')) {
        //         $part_ids = EmployeeManagePart::where('employee_id', $logged_user->id)->where('company_id', $logged_user->info->company_id)->pluck('part_id')->toArray();
        //         $contracts = $contracts->whereIn('part_id', $part_ids);
        // } else {
        //     $contracts = $contracts->where('created_by', $logged_user->id);
        // }
        $contracts = $contracts->where('company_id', $logged_user->info->company_id);
        if (!empty($request->code)) {
            $contracts =  $contracts->where('code', 'like', '%' . $request->code . '%');
        }
            return Datatables::of($contracts)
                ->editColumn('contract_type', function ($contract) use ($request) {
                    if ($contract->type == 1) {
                        $contract_type = 'Hợp đồng bán hàng hóa - vật tư';
                    } elseif ($contract->type == 4) {
                        $contract_type = 'Hợp đồng dự án';
                    } elseif ($contract->type == 8) {
                        $contract_type = 'Đơn hàng nguyên tắc';
                    }
                    return $contract_type;
                })
                ->editColumn('department_name', function ($object) {
                    return $object->employee_create->info->department->name ?? null;
                })
                ->editColumn('created_by', function ($object) {
                    return $object->employee_create->fullname ?? '';
                })
                ->editColumn('created_at', function ($object) {
                    return Carbon::parse($object->created_at)->format('d/m/Y');
                })
                ->editColumn('request_type', function ($contract) use ($request) {
                    return $request->contract_type;
                })
                ->editColumn('contract_costable_id', function ($contract) {
                    return $contract->id;
                })
                ->editColumn('contract_costable_type', function ($contract) {
                    return get_class($contract);
                })
                ->editColumn('contract_code', function ($contract) {
                    return $contract->link;
                })
                ->editColumn('customer_id', function ($contract) {
                    if ($contract->customer) {
                        return $contract->customer->fullname ?? '';
                    } else {
                        return '';
                    }
                })
                ->editColumn('payed_cost', function ($contract) use ($request) {
                    $request_type = $request->contract_type;
                    if ($request_type == 'wr_service_contract') {
                        return formatCurrency($contract->total_after_vat);
                    }
                    return formatCurrency($contract->payed_cost);
                })
                ->editColumn('approved_date', function ($contract) use ($request) {
                    $request_type = $request->contract_type;
                    if ($request_type == 'wr_service_contract') {
                        return $contract->approved_time ? Carbon::parse($contract->approved_time)->format('Y-m-d') : "";
                    }
                    return $contract->approved_date;
                })
                ->editColumn('employee_create', function ($contract) {
                    return $contract->employee_create->fullname ?? '';
                })
                ->editColumn('approver', function ($contract) {
                    return $contract->approver->fullname ?? '';
                })
                ->rawColumns(['contract_code'])
                ->addIndexColumn()
                ->make(true);
    }

    public function searchContract(Request $request)
    {
        $request_type = $request->type;
        if ($request_type === 'service') {
            return $this->responseSuccess(ServiceContract::getForSelect($request->customer_id));
        } elseif ($request_type == 'contract') {
            return $this->responseSuccess(Contract::getForSelect($request->get('type', 1), $request->customer_id));
        } else {
            $contract_type = $request->contract_type;
            if ($contract_type === 'projects') {
                $contracts = ProjectContract::searchByFilter($request);
            } elseif ($contract_type === 'firm' || $contract_type === 'firm_contract_annexes') {
                $contracts = FirmContractDatatable::searchByFilter($request);
            } elseif ($contract_type === 'services') {
                $contracts = ServiceContract::searchByFilter($request);
            } elseif ($contract_type === 'wr_service_contract') {
                $contracts = WrServiceContract::searchByFilter($request, 'contract');
            } elseif ($contract_type === 'opening_contract') {
                $contracts = OpeningContract::searchByFilter($request);
            } elseif ($contract_type === 'buy_contracts_2') {
                $contracts = BuyContract2::searchByFilter($request);
            } elseif ($contract_type === 'inland_buy_contracts') {
                $contracts = InlandBuyContract::searchByFilter($request);
            } elseif ($contract_type === 'inland_buy_contracts_2') {
                $contracts = InlandBuyContract2::searchByFilter($request);
            } else {
                $contracts = Contract::searchByFilter($request);
            }
            return Datatables::of($contracts)
                ->editColumn('contract_type', function ($contract) use ($request) {
                    $request_type = $request->contract_type;
                    $contract_type = '';
                    if ($request_type === 'projects') {
                        $contract_type = 'Hợp đồng dự án';
                    } elseif ($request_type === 'firm') {
                        $contract_type = 'Hợp đồng hãng';
                    } elseif ($request_type === 'services') {
                        $contract_type = 'Hợp đồng dịch vụ';
                    } elseif ($request_type === 'opening_contract') {
                        $contract_type = 'Hợp đồng đầu kỳ';
                    } elseif ($request_type === 'buy_contracts_2') {
                        $contract_type = 'Hợp đồng mua nước ngoài';
                    } elseif ($request_type === 'inland_buy_contracts') {
                        $contract_type = 'Hợp đồng mua trong nước';
                    } elseif ($request_type === 'inland_buy_contracts_2') {
                        $contract_type = 'Hợp đồng mua trong nước 2';
                    } elseif ($request_type === 'wr_service_contract') {
                        $contract_type = 'Hợp đồng dịch vụ BH - SC';
                    } else {
                        if ($contract->type == 1) {
                            $contract_type = 'Hợp đồng bán';
                        } elseif ($contract->type == 2) {
                            $contract_type = 'Đơn hàng bán';
                        } elseif ($contract->type == 3) {
                            $contract_type = 'Hợp đồng nguyên tắc';
                        } elseif ($contract->type == 4) {
                            $contract_type = 'Hợp đồng thúc đẩy bán';
                        } elseif ($contract->type == 5) {
                            $contract_type = 'Đơn hàng thúc đẩy bán';
                        } elseif ($contract->type == 6) {
                            $contract_type = 'Phụ lục bổ sung';
                        } elseif ($contract->type == 7) {
                            $contract_type = 'Phụ lục HĐNT';
                        }
                    }
                    return $contract_type;
                })
                ->editColumn('department_name', function ($object) {
                    return $object->employee_create->info->department->name ?? null;
                })
                ->editColumn('created_by', function ($object) {
                    return $object->employee_create->fullname ?? '';
                })
                ->editColumn('created_at', function ($object) {
                    return Carbon::parse($object->created_at)->format('d/m/Y');
                })
                ->editColumn('request_type', function ($contract) use ($request) {
                    return $request->contract_type;
                })
                ->editColumn('contract_costable_id', function ($contract) {
                    return $contract->id;
                })
                ->editColumn('contract_costable_type', function ($contract) {
                    return get_class($contract);
                })
                ->editColumn('contract_code', function ($contract) {
                    return $contract->link;
                })
                ->editColumn('customer_id', function ($contract) {
                    if ($contract->customer) {
                        return $contract->customer->fullname ?? '';
                    } else {
                        return '';
                    }
                })
                ->editColumn('payed_cost', function ($contract) use ($request) {
                    $request_type = $request->contract_type;
                    if ($request_type == 'wr_service_contract') {
                        return formatCurrency($contract->total_after_vat);
                    }
                    return formatCurrency($contract->payed_cost);
                })
                ->editColumn('approved_date', function ($contract) use ($request) {
                    $request_type = $request->contract_type;
                    if ($request_type == 'wr_service_contract') {
                        return $contract->approved_time ? Carbon::parse($contract->approved_time)->format('Y-m-d') : "";
                    }
                    return $contract->approved_date;
                })
                ->editColumn('employee_create', function ($contract) {
                    return $contract->employee_create->fullname ?? '';
                })
                ->editColumn('approver', function ($contract) {
                    return $contract->approver->fullname ?? '';
                })
                ->rawColumns(['contract_code'])
                ->addIndexColumn()
                ->make(true);
        }
    }

    public function searchAllContract(Request $request)
    {
        $contracts = (new SearchContractService())->searchAllContract($request);
        return Datatables::of($contracts)
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format('d/m/Y');
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->info->fullname ?? null;
            })
            ->editColumn('department_name', function ($object) {
                return $object->employee_create->info->department->name ?? null;
            })
            ->editColumn('contractable_id', function ($contract) {
                return $contract->id;
            })
            ->editColumn('contract_type', function ($contract) {
                return $contract->contract_type ?? null;
            })
            ->editColumn('code', function ($contract) {
                return $contract->code ?? null;
            })
            ->editColumn('customer', function ($contract) {
                if ($contract->customer) {
                    return $contract->customer->code . '-' . $contract->customer->fullname;
                } else if ($contract->supplier) {
                    return $contract->supplier->code . '-' . $contract->supplier->fullname;
                } else return '';
            })
            ->editColumn('objectable_id', function ($contract) {
                if ($contract->customer) {
                    return $contract->customer_id;
                } else if ($contract->supplier) {
                    return $contract->supplier_id;
                } else return '';
            })
            ->editColumn('objectable_type', function ($contract) {
                if ($contract->customer) {
                    return Customer::class;
                } else if ($contract->supplier) {
                    return Supplier::class;
                } else return '';
            })
            ->editColumn('objectable_type', function ($contract) {
                if ($contract->customer) {
                    return Customer::class;
                } else if ($contract->supplier) {
                    return Supplier::class;
                } else return '';
            })
            ->editColumn('objectable_name', function ($contract) {
                if ($contract->customer) {
                    return $contract->customer->fullname;
                } else if ($contract->supplier) {
                    return $contract->supplier->fullname;
                } else return '';
            })
            ->editColumn('objectable_code', function ($contract) {
                if ($contract->customer) {
                    return $contract->customer->code;
                } else if ($contract->supplier) {
                    return $contract->supplier->code;
                } else return '';
            })
            ->editColumn('payed_cost', function ($contract) {
                return number_format($contract->payed_cost);
            })
            ->editColumn('contractable_type', function ($contract) {
                $contractable_type = '';
                if ($contract->type == 'opening_contract') {
                    $contractable_type = OpeningContract::class;
                } else if ($contract->type == 'buy_contract_2') {
                    $contractable_type = BuyContract2::class;
                } else if ($contract->type == 'inland_buy_contract') {
                    $contractable_type = InlandBuyContract::class;
                } else if ($contract->type == 'inland_new') {
                    $contractable_type = InlandBuyContractNew::class;
                } else if ($contract->type == 'firm_contract') {
                    $contractable_type = FirmContract::class;
                } else if ($contract->type == 'wr_contract') {
                    $contractable_type = WrServiceContract::class;
                } else if ($contract->type == 'buy_debt_contract_beginnings') {
                    $contractable_type = BuyDebtContractBeginning::class;
                }
                return $contractable_type;
            })
            ->editColumn('debt_begin', function ($contract) {
                if ($contract->type == 'contract' && $contract->contract_type == 3) {
                    if ($contract) {
                        $data_debt_begin = AccountDetail::getDeclareDebtBegin($contract) ?? null;
                        if ($data_debt_begin) {
                            $debt_begin = floatval($data_debt_begin->dept_1311) - floatval($data_debt_begin->has_1311);
                        }
                    }
                }
                return $debt_begin ?? 0;
            })
            ->editColumn('customer_id', function ($contract) {
                return $contract->customer->fullname ?? '';
            })
            ->rawColumns(['code'])
            ->addIndexColumn()
            ->make(true);
    }

    public function searchContractForPaymentSupplier(Request $request)
    {
        $contracts = (new SearchContractService())->searchContractForPaymentSupplier($request);
        return Datatables::of($contracts)
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format('d/m/Y');
            })
            ->editColumn('contractable_id', function ($contract) {
                return $contract->id;
            })
            ->editColumn('code', function ($contract) {
                return $contract->code ?? null;
            })
            ->editColumn('contractable_type', function ($contract) {
                $contractable_type = '';
                if ($contract->contractable_type == 'buy_contract_2') {
                    $contractable_type = BuyContract2::class;
                } else if ($contract->contractable_type == 'inland_buy_contract') {
                    $contractable_type = InlandBuyContract::class;
                } else if ($contract->contractable_type == 'inland_buy_contract_new') {
                    $contractable_type = InlandBuyContractNew::class;
                } else if ($contract->contractable_type == 'buy_debt_contract_beginnings') {
                    $contractable_type = BuyDebtContractBeginning::class;
                } else if ($contract->contractable_type == 'buy_service_contracts') {
                    $contractable_type = BuyServiceContract::class;
                } else if ($contract->contractable_type == 'insurance_principle_forms') {
                    $contractable_type = InsurancePrincipleForm::class;
                } else {
                    $contractable_type = $contract->contractable_type;
                }
                return $contractable_type;
            })
            ->editColumn('type', function ($contract) {
                $type = '';
                if ($contract->contractable_type == BuyContract2::class || $contract->contractable_type == 'buy_contract_2') {
                    $type = 'buy_contract_2';
                } else if ($contract->contractable_type == InlandBuyContractNew::class || $contract->contractable_type == 'inland_buy_contract_new') {
                    $type = 'inland_new';
                } else if ($contract->contractable_type == InlandBuyContract::class || $contract->contractable_type == 'inland_buy_contract') {
                    $type = 'inland_buy_contract';
                } else if ($contract->contractable_type == BuyDebtContractBeginning::class || $contract->contractable_type == 'buy_debt_contract_beginnings') {
                    $type = 'buy_debt_contract_beginnings';
                } else if ($contract->contractable_type == BuyServiceContract::class || $contract->contractable_type == 'buy_service_contracts') {
                    $type = 'buy_service_contracts';
                } else if ($contract->contractable_type == InsurancePrincipleForm::class || $contract->contractable_type == 'insurance_principle_forms') {
                    $type = 'insurance_principle_forms';
                } else if ($contract->contractable_type == WarehouseImport::class) {
                    $type = 'warehouse_import';
                } else if ($contract->contractable_type == WarehouseExport::class) {
                    $type = 'warehouse_export';
                }
                return $type;
            })

            ->rawColumns(['code'])
            ->addIndexColumn()
            ->make(true);
    }

    public function searchBuyContract(Request $request)
    {
        $contracts = (new SearchContractService())->searchBuyContract($request);
        return Datatables::of($contracts)
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format('d/m/Y');
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->info->code . ' - ' . $object->employee_create->info->fullname ?? null;
            })
            ->editColumn('department_name', function ($object) {
                return $object->employee_create->info->department->name ?? null;
            })
            ->editColumn('contractable_id', function ($contract) {
                return $contract->id;
            })
            ->editColumn('contract_type', function ($contract) {
                if ($contract->type == 'buy_contract_2') {
                    $contract_type = BuyContract2::class;
                } else if ($contract->type == 'inland_buy_contract') {
                    $contract_type = InlandBuyContract::class;
                } else if ($contract->type == 'inland_new') {
                    $contract_type = InlandBuyContractNew::class;
                } else if ($contract->type == 'buy_debt_beginning') {
                    $contract_type = BuyDebtContractBeginning::class;
                } else {
                    $contract_type = '';
                }
                return $contract_type;
            })
            ->editColumn('code', function ($contract) {
                if ($contract->type == 'buy_contract_2') {
                    $link = '<a target="_blank" href="' . route('buyContract2.show', $contract->id) . '">' . $contract->code . '</a>';
                } else if ($contract->type == 'inland_buy_contract') {
                    $link = '<a target="_blank" href="' . route('inlandBuyContract.show', $contract->id) . '">' . $contract->code . '</a>';
                } else if ($contract->type == 'inland_new') {
                    $link = '<a target="_blank" href="' . route('inlandBuyContractNew.show', $contract->id) . '">' . $contract->code . '</a>';
                } else if ($contract->type == 'buy_debt_beginning') {
                    $link = '<a target="_blank" href="' . route('buyDebtBeginning.show', $contract->id) . '">' . $contract->code . '</a>';
                } else {
                    $link = '';
                }
                return $link;
            })
            ->editColumn('customer', function ($contract) {
                if ($contract->customer) {
                    return $contract->customer->code . '-' . $contract->customer->fullname;
                } else if ($contract->supplier) {
                    return $contract->supplier->code . '-' . $contract->supplier->fullname;
                } else return '';
            })
            ->editColumn('payed_cost', function ($contract) {
                return number_format($contract->payed_cost);
            })
            ->editColumn('contractable_type', function ($contract) {
                if ($contract->type == 'buy_contract_2') {
                    $contract_type = BuyContract2::class;
                } else if ($contract->type == 'inland_buy_contract') {
                    $contract_type = InlandBuyContract::class;
                } else if ($contract->type == 'inland_new') {
                    $contract_type = InlandBuyContractNew::class;
                } else if ($contract->type == 'buy_debt_beginning') {
                    $contract_type = BuyDebtContractBeginning::class;
                } else {
                    $contract_type = '';
                }
                return $contract_type;
            })
            ->editColumn('debt_begin', function ($contract) {
                if ($contract->type == 'contract' && $contract->contract_type == 3) {
                    if ($contract) {
                        $data_debt_begin = AccountDetail::getDeclareDebtBegin($contract) ?? null;
                        if ($data_debt_begin) {
                            $debt_begin = floatval($data_debt_begin->dept_1311) - floatval($data_debt_begin->has_1311);
                        }
                    }
                }
                return $debt_begin ?? 0;
            })
            ->editColumn('customer_id', function ($contract) {
                return $contract->customer->fullname ?? '';
            })
            ->rawColumns(['code'])
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     * search hợp đồng theo khách hàng cho màn phiếu yêu cầu bảo hành
     */
    public function searchContract2(Request $request)
    {
        $request_type = $request->type;

        if ($request_type === 'service') {
            return $this->responseSuccess(ServiceContract::getForSelect($request->customer_id));
        }

        return $this->responseSuccess(Contract::getContractByCustomer($request_type, $request->customer_id));
    }

    public function searchAllBillRequest(Request $request)
    {
        $contracts = (new SearchRequest())->searchAllBillRequest($request);
        return Datatables::of($contracts)
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format('d/m/Y');
            })
            ->editColumn('objectable_type', function ($object) {
                if ($object->objectable_type == 'product_export_request') {
                    $objectable_type = ProductExportRequest::class;
                } else {
                    $objectable_type = null;
                }
                return $objectable_type;
            })
            ->editColumn('objectable_link', function ($object) {
                if ($object->objectable_type == 'product_export_request') {
                    return '<a href="' . route('productExportRequest.show', $object->id) . '" target="_blank">' . $object->code . '</a>';
                }
                return null;
            })
            ->rawColumns(['objectable_link'])
            ->addIndexColumn()
            ->make(true);
    }

    public function searchContractImport(Request $request)
    {
        $type_contract_import = $request->type_contract_import;
        if ($type_contract_import == 1) {
            $contracts = InlandBuyContract::searchByFilter($request);
        } else if ($type_contract_import == 2) {
            $contracts = InlandBuyContract::searchByFilter($request);
        } else {
            $contracts = BuyContract2::searchByFilter($request);
        }

        return Datatables::of($contracts)
            ->editColumn('type_contract_import', function ($contract) use ($request) {
                return $request->type_contract_import ?? 3;
            })
            ->editColumn('contract_costable_id', function ($contract) {
                return $contract->id;
            })
            ->editColumn('contract_costable_type', function ($contract) {
                return get_class($contract);
            })
            ->editColumn('contract_code', function ($contract) {
                return $contract->link;
            })
            ->editColumn('employee_create', function ($contract) {
                return $contract->employee_create->fullname;
            })
            ->rawColumns(['contract_code'])
            ->addIndexColumn()
            ->make(true);
    }


    public function searchProductWithContract(Request $request)
    {
        $query = Product::query()
            ->join('product_models as pm', 'products.model_id', '=', 'pm.id');
        $select = ['products.*', 'pm.name as model_name'];

        if (!empty($request->object_id)) {
            if (!empty($request->name)) {
                $query->where(function ($q) use ($request) {
                    $q->where('products.name', 'like', '%' . $request->name . '%')
                        ->orWhere('products.code', 'like', '%' . $request->name . '%');
                });
            }
            if (!empty($request->type)) {
                if ($request->type === 'service') {
                    $select = array_merge($select, ['service_contracts.code as contract_code', 'product_exports.created_at as pe_created_at', 'product_exports.code as pe_code']);
                    $query
                        ->join('service_contract_item_products', 'service_contract_item_products.product_id', '=', 'products.id')
                        ->join('service_contracts', 'service_contracts.id', '=', 'service_contract_item_products.service_contract_id')
                        ->leftJoin('product_exports', 'product_exports.service_contract_id', '=', 'service_contracts.id');
                    $query->where('service_contracts.id', $request->object_id);
                } elseif ($request->type === 'project') {
                    $select = array_merge($select, ['project_contracts.code as contract_code', 'product_exports.created_at as pe_created_at', 'product_exports.code as pe_code']);
                    $query
                        ->join('project_contract_group_products', 'project_contract_group_products.product_id', '=', 'products.id')
                        ->join('project_contracts', 'project_contracts.id', '=', 'project_contract_group_products.project_contract_id')
                        ->leftJoin('product_exports', 'product_exports.project_contract_id', '=', 'project_contracts.id');
                    $query->where('project_contracts.id', $request->object_id);
                } else {
                    $select = array_merge($select, ['contracts.code as contract_code', 'product_exports.created_at as pe_created_at', 'product_exports.code as pe_code']);
                    $query
                        ->join('contract_products', 'contract_products.product_id', '=', 'products.id')
                        ->join('contracts', 'contracts.id', '=', 'contract_products.contract_id')
                        ->leftJoin('product_exports', 'product_exports.contract_id', '=', 'contracts.id');
                    $query->where('contracts.id', $request->object_id);
                }
            }
        } else {
            return $this->responseSuccess();
        }

        $products = $query->select($select)->limit(20)->get();
        return $this->responseSuccess($products);
    }

    public function searchProductImportExport(Request $request)
    {
        $type = $request->type;
        $id = $request->id;
        if ($type == 'import') {
            $products = ProductImportDetail::query()
                ->with('lot')
                ->where('parent_id', $id)
                ->get();
            $product_import = ProductImport::query()->where('id', $id)->with('contract.products')->first();
            if ($product_import->contract) {
                $contract_products = $product_import->contract->products;
                foreach ($products as $product) {
                    foreach ($contract_products as $contract_product) {
                        if ($contract_product->product_id == $product->product_id) {
                            $product->price = $contract_product->price;
                            $product->allocated_price = $contract_product->allocated_price;
                        }
                    }
                }
            }
            $detail_link = route('productImport.show', $id);
        } elseif ($type === 'borrow_sell') {
            $products = BorrowSellProduct::query()
                ->with('details')
                ->where('parent_id', $id)
                ->get();
            $detail_link = route('borrowSell.show', $id);
        } else {
            $products = ProductExportDetail::query()
                ->with('lot')
                ->where('parent_id', $id)
                ->get();
            $detail_link = route('productExport.show', $id);
        }
        return $this->responseSuccess([
            'products' => $products,
            'detail_link' => $detail_link
        ]);
    }


    public function searchProductExportRequest(Request $request)
    {
        $type_export = $request->type_export;
        $exports = ProductExportRequest::searchByFilter($request);
        if ($type_export == 1) {
            $exports = ProductExportRequest::searchByFilter($request);
        } elseif ($type_export == 2) {
            $exports = BorrowSellRequest::searchByFilter($request);
        }

        return Datatables::of($exports)
            ->editColumn('code', function ($object) {
                if (get_class($object) == ProductExportRequest::class) {
                    return '<a href="' . route('productExportRequest.show', $object->id) . '">' . $object->code . '</a>';
                } else if (get_class($object) == BorrowSellRequest::class) {
                    return '<a href="' . route('borrowSellRequest.show', $object->id) . '">' . $object->code . '</a>';
                }
            })
            ->editColumn('code_raw', function ($object) {
                return $object->code;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('type_export', function ($object) use ($request) {
                return $request->type_export;
            })
            ->editColumn('exportable_type', function ($object) use ($request) {
                if ($request->type_export == 2) {
                    return BorrowSellRequest::class;
                }
                return ProductExportRequest::class;
            })
            ->rawColumns(['code'])
            ->addIndexColumn()
            ->make(true);
    }

    public function searchAllProductExportRequest(Request $request)
    {
        $exports = (new SearchProductExportRequestService())->searchAllProductExportRequest($request);
        return Datatables::of($exports)
            ->editColumn('code', function ($object) {
                if ($object->objectable_type == 'product_export_request') {
                    return '<a href="' . route('productExportRequest.show', $object->id) . '">' . $object->code . '</a>';
                } else if ($object->objectable_type == 'borrow_sell_request') {
                    return '<a href="' . route('borrowSellRequest.show', $object->id) . '">' . $object->code . '</a>';
                }
            })
            ->editColumn('code_raw', function ($object) {
                return $object->code;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('objectable_type', function ($object) use ($request) {
                if ($object->objectable_type == 'product_export_request') {
                    return ProductExportRequest::class;
                } else {
                    return BorrowSellRequest::class;
                }
            })
            ->rawColumns(['code'])
            ->addIndexColumn()
            ->make(true);
    }

    public function searchCost(Request $request)
    {
        $objects = Cost::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('created_by', function ($object) {
                return $object->employee->fullname;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format('d/m/Y');
            })

            ->addIndexColumn()
            ->rawColumns([])
            ->make(true);
    }


    // trả về dạng phân trang
    public function searchDataForUpdateProductScreen(Request $request)
    {
        $products = Product::searchByFilter($request)->get();

        $paginate = new LengthAwarePaginator($products->forPage($request->current_page, $request->per_page)->values()->all(), $products->count(), $request->per_page, $request->current_page);

        return $this->responseSuccess([
            'data' => $paginate,
        ]);
    }

    // search phiếu xuất nhập kho

    public function searchWarehouseExportAndImport(Request $request)
    {
        $type = $request->type2;

        if ($type == 2) {
            $data = WarehouseExport::searchByFilter($request);
        } else {
            $data = WarehouseImport::searchByFilter($request);
        }

        return Datatables::of($data)
            ->editColumn('code', function ($object) {
                if (get_class($object) == WarehouseExport::class) {
                    return '<a href="' . route('warehouseExport.show', $object->id) . '">' . $object->code . '</a>';
                } else if (get_class($object) == WarehouseImport::class) {
                    return '<a href="' . route('warehouseImport.show', $object->id) . '">' . $object->code . '</a>';
                }
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->info->fullname;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->rawColumns(['code'])
            ->addIndexColumn()
            ->make(true);
    }

    // search phiếu xuất nhập hàng
    public function searchProductExportAndImport(Request $request)
    {
        $type = $request->type2;

        if ($type == 2) {
            $data = ProductExport::searchByFilter($request);
        } else {
            $data = ProductImport::searchByFilter($request);
        }

        return Datatables::of($data)
            ->editColumn('code', function ($object) {
                if (get_class($object) == ProductExport::class) {
                    return '<a href="' . route('productExport.show', $object->id) . '">' . $object->code . '</a>';
                } else if (get_class($object) == ProductImport::class) {
                    return '<a href="' . route('productImport.show', $object->id) . '">' . $object->code . '</a>';
                }
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->info->fullname;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->rawColumns(['code'])
            ->addIndexColumn()
            ->make(true);
    }


    public function searchSupplier(Request $request)
    {
        $customers = Supplier::searchSupplierAppendAddressByKeywords($request->keywords);
        return $this->responseSuccess($customers);
    }

    public function searchWrAssignTask(Request $request)
    {
        $data = WrAssignTask::query()
            ->join('wr_service_contracts', 'wr_service_contracts.id', '=', 'wr_assign_tasks.wr_service_contract_id')
            ->join('customers', 'customers.id', '=', 'wr_assign_tasks.customer_id');

        if (!empty($request->get('code'))) {
            $data = $data->where('wr_assign_tasks.code', 'like', '%' . $request->get('code') . '%');
        }

        if (!empty($request->get('contract_code'))) {
            $data = $data->where('wr_service_contracts.code', 'like', '%' . $request->get('contract_code') . '%');
        }

        if (!empty($request->get('status'))) {
            $data = $data->where('wr_assign_tasks.status', $request->get('status'));
        }

        $data = $data->select(['wr_assign_tasks.*', 'wr_service_contracts.code as wr_service_contract_code', 'customers.code as customer_code', 'wr_service_contracts.code as wr_service_contract_code']);

        return Datatables::of($data)
            ->addColumn('customer', function ($object) {
                return $object->customer_code . ' - ' . $object->customer_name;
            })
            ->addColumn('expected_time', function ($object) {
                return Carbon::parse($object->expected_start_time)->format('d/m/Y') . '-' . Carbon::parse($object->expected_end_time)->format('d/m/Y');
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, WrAssignTask::STATUSES);
            })
            ->addIndexColumn()
            ->rawColumns(['status'])
            ->make(true);
    }
}
