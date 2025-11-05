<?php

namespace App\Http\Controllers\Warehouse;

use App\Contract;
use App\Employee;
use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\Cost;
use App\Model\Accounting\CostDebt;
use App\Model\Accounting\Work;
use App\Model\Common\Notification;
use App\Model\Common\ReportTemplate;
use App\Model\Customers\WrServiceContract;
use App\Model\Order\BuyContract2;
use App\Model\Order\BuyContractProductDetail2;
use App\Model\Order\InlandBuyContract;
use App\Model\Order\InlandBuyContract2;
use App\Model\Order\InlandBuyContractNew;

use App\Model\Order\OrderRequestProductDetail2;

use App\Model\Order\ProductArrivedNotify;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Supplier;
use App\Model\Warehouse\ImportModel;
use App\Model\Order\RootOrderRequestProductDetail;
use App\Model\Sale\Customer;
use App\Model\Sale\ServiceContract;
use App\Model\Warehouse\ArrangeGood;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\JoinExportRequest;
use App\Model\Warehouse\OrderImportRequestProductDetail;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductImport as ThisModel;
use App\Model\Warehouse\ProductImport;
use App\Model\Warehouse\ProductImportDetail;
use App\Model\Warehouse\ProductImportDetailAccounting;
use App\Model\Warehouse\ProductImportDetailCustomer;
use App\Model\Warehouse\ProductImportExportArrangeDelivery;
use App\Model\Warehouse\ProductImportExportArrangeDeliveryExecutor;
use App\Model\Warehouse\ProductImportRequest;
use App\Model\Warehouse\ProductImportRequestDetail;
use App\Model\Warehouse\ProductImportTab;
use App\Model\Warehouse\Warehouse;
use App\Model\Warehouse\WarehouseExport;
use App\Model\Warehouse\WarehouseExportRequest;
use App\Model\Warehouse\WarehouseImport;
use App\Model\Warehouse\WarehouseImportExportArrangeDelivery;
use App\Model\Warehouse\WarehouseImportExportArrangeDeliveryExecutor;
use App\Model\Warehouse\WarehouseImportLot;
use App\Product;
use App\Services\Sale\Firm\Contract\FirmContractBorrowSellImportService;
use App\Services\Sale\Firm\Contract\FirmContractProductImportService;
use App\Model\Warehouse\ProductImportDirectDetail;
use Auth;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use phpDocumentor\Reflection\Types\This;
use Response;
use stdClass;
use Validator;
use Yajra\DataTables\DataTables;

class ProductImportsController extends Controller
{
    use ResponseTrait;

    protected $view = 'warehouse.product_imports';
    // Tạo phiếu nhập hàng
    public function create(Request $request) {
        $employees = Employee::getAll();
        $accounts = Account::all();
        $arrangeDeliveries = ArrangeGood::where('company_id', auth()->user()->info->company_id)->get();
        $supplies = Supplier::where('status', 1)->get();
        $accounts_s = Account::getAccountsForSelect();
        return view($this->view.'.create', compact(['employees', 'arrangeDeliveries', 'supplies', 'accounts', 'accounts_s']));
    }

    public function index() {
        $created_by = ThisModel::leftJoin('employees', 'employees.id', '=', 'product_imports.created_by')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        $supplier = ThisModel::leftJoin('warehouse_imports', 'warehouse_imports.id', '=', 'product_imports.warehouse_import_id')
            ->leftJoin('customers', 'customers.id', '=', 'warehouse_imports.supplier_id')
            ->where('warehouse_imports.supplier_id', '!=', null)
            ->select(['customers.id', 'customers.fullname as name'])
            ->distinct()
            ->get();
        $warehouses = Warehouse::all();
        return view($this->view.'.index', compact(['created_by', 'supplier', 'warehouses']));
    }

    public function all() {
        return view($this->view.'.all', compact([]));
    }

    public function forAccounting() {
        return view($this->view.'.forAccounting', compact([]));
    }

    // Hàm phân trang, search cho datatable
	public function searchData(Request $request)
	{
		$objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="'.route('productImport.show', $object->id).'">'.$object->code.'</a>';
            })
            ->editColumn('supplier', function ($object) {
                if ($object->type == ThisModel::NHAP_GHEP) return '';
                if (!$object->is_import_direct) {
                    if($supplier = $object->warehouse_import->supplier) {
                        return $supplier->code .' - '. $supplier->fullname;
                    } elseif ($customer = $object->warehouse_import->customer) {
                        return $customer->code . ' - ' . $customer->fullname;
                    } else return '';
                } else {
                    if($supplier = $object->product_import_request->supplier) {
                        return $supplier->code .' - '. $supplier->fullname;
                    } elseif ($customer = $object->product_import_request->customer) {
                        return $customer->code . ' - ' . $customer->fullname;
                    } else return '';
                }
            })
            ->editColumn('requester', function ($object) {
                if ($object->type == ThisModel::NHAP_GHEP) {
                    if ($object->is_import_direct) {
                        return $object->join_export_request->employee_create->fullname;
                    }
                    return $object->warehouse_import->join_export_request->employee_create->fullname;
                }
                if ($object->type == ThisModel::NHAP_DIEU_CHUYEN_KHO_CHI_NHANH) {
                    if (!$object->is_import_direct) {
                        return  object_get($object, 'warehouse_import.warehouse_import_request.product_import_request.product_export_request.employee_create.fullname');
                    } else {
                        return object_get($object, 'product_import_request.product_export_request.employee_create.fullname');
                    }
                }

                if (!$object->is_import_direct) {
                    $warehouse_import_request = $object->warehouse_import->warehouse_import_request;
                    $product_import_request = $warehouse_import_request->product_import_request;
                } else {
                    $product_import_request = $object->product_import_request;
                }
                return $product_import_request ? $product_import_request->employee_create->fullname : '';
            })
            ->editColumn('contract_code', function ($object) {
                $contract_code = '';
                if($object->contract) {
                    $contract_code = $object->contract->link;
                } elseif ($object->service_contract) {
                    $contract_code = $object->service_contract->link;
                } elseif ($object->wr_service_contract) {
                    $contract_code = $object->wr_service_contract->link;
                } elseif ($object->firm_contract) {
                    $contract_code = $object->firm_contract->link;
                } elseif ($product_import_request = $object->product_import_request) {
                    if ($notify = $product_import_request->product_arrived_notify) {
                        $contract_code =  '<a href="'.route('inlandBuyContract.show', $notify->inland_contract->id).'">'.$notify->inland_contract->code.'</a>';
                    } elseif ($order_import = $product_import_request->order_import_request) {
                        $contract_code = '<a href="'.route('buyContract2.show', $order_import->buy_contract2->id).'">'.$order_import->buy_contract2->code.'</a>';
                    } elseif ($notify = $product_import_request->inland_product_arrived_new) {
                        $contract_code = '<a href="'.route('inlandBuyContractNew.show', $notify->inland_buy_contract_new->id).'">'.$notify->inland_buy_contract_new->code.'</a>';
                    }
                }
                return $contract_code;
            })
            ->editColumn('warehouse_import', function ($object) {
                if ($object->warehouse_import) {
                    return '<a href="'.route('warehouseImport.show', $object->warehouse_import_id).'">'.$object->warehouse_import->code.'</a>';
                }
            })
            ->editColumn('product_import_request', function ($object) {
                if ($object->product_import_request) {
                    return '<a href="'.route('productImportRequest.show', $object->product_import_request_id).'">'.$object->product_import_request->code.'</a>';
                }
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y H:i");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('status', function ($object) {
                if ($object->status == 1) {
                    return '<span class="bg-success status-span">Đã hoàn thành</span>';
                    // if ($object->canCreateProductAllocation() || $object->canCreateInlandProductAllocation() || $object->canCreateTransferProductAllocation()) {
                    //     $result = $result.'<div class="text-danger mt-1"><small>Chưa phân bổ hàng</small></div>';
                    // }
                    // return $result;
                } else if ($object->status == 3) {
                    return '<span class="bg-danger status-span">Đang tạo</span>';
                }
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) {
                    $result = $result.' <a href="'.route('productImport.edit', $object->id).'" class="dropdown-item" title="Sửa phiếu"><i class="fa fa-angle-right"></i> Sửa phiếu</a>';
                }
                // if ($object->canCreateProductAllocation()) {
                //     $result = $result.' <a href="'.route('productAllocation.create').'?import_id='.$object->id.'" class="dropdown-item" title="Tạo phân bổ hàng"><i class="fa fa-angle-right"></i> Tạo phân bổ hàng</a>';
                // }
                // if ($object->canCreateInlandProductAllocation()) {
                //     $result = $result.' <a href="'.route('inlandProductAllocation.create').'?import_id='.$object->id.'" class="dropdown-item" title="Tạo phân bổ hàng"><i class="fa fa-angle-right"></i> Tạo phân bổ hàng</a>';
                // }
                if ($object->canCreateTransferProductAllocation()) {
                    $result = $result.' <a href="'.route('transferProductAllocation.create').'?import_id='.$object->id.'" class="dropdown-item" title="Tạo phân bổ hàng"><i class="fa fa-angle-right"></i> Tạo phân bổ hàng</a>';
                }
                $result = $result.' <a href="'.route('productImport.print', $object->id).'" class="dropdown-item" title="In phiếu"><i class="fa fa-angle-right"></i> In phiếu</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'contract_code', 'warehouse_import', 'status', 'action', 'product_import_request'])
            ->addIndexColumn()
            ->make(true);
    }

    public function edit(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $data = ThisModel::getData($id);
        $employees = Employee::getAll();
        $accounts = Account::all();
        $arrangeDeliveries = ArrangeGood::where('company_id', auth()->user()->info->company_id)->get();
        $supplies = Supplier::where('status', 1)->get();
        $accounts_s = Account::getAccountsForSelect();
        return view($this->view.'.edit', compact(['data', 'object', 'employees', 'accounts', 'arrangeDeliveries', 'supplies', 'accounts_s']));
    }

    public function show(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = ThisModel::getData($id);
        $employees = Employee::getAll();
        $accounts = Account::all();
        $accounts_s = Account::getAccountsForSelect();
        $arrangeDeliveries = ArrangeGood::where('company_id', auth()->user()->info->company_id)->get();
        $supplies = Customer::where('customer_type', 2)->get();
        return view($this->view.'.show', compact(['data', 'object', 'employees', 'accounts', 'arrangeDeliveries', 'supplies', 'accounts_s']));
    }

    public function getDataForShow(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        $json->success = true;
        $json->data = ThisModel::getData($id);
        return Response::json($json);
    }

    public function store(Request $request) {
        $cost_id = Cost::query()->where('en_name', 'arrange_cost')->value('id');
        $rule = [
            'status' => 'required|in:1,3',
            'note' => 'nullable|max:255',
            'lots' => 'required|array|min:1',
            'lots.*.product_id' => 'required|exists:products,id',
            'lots.*.unit_id' => 'required|exists:units,id',
            'lots.*.detail_type' => 'required',
            'lots.*.supplier_price' => 'required|min:0|max:999999999999',
            'lots.*.import_tax' => 'required|min:0|max:999999999999',
            'lots.*.inland_allocation' => 'required|min:0|max:999999999999',
            'lots.*.total' => 'required|min:1|max:999999999999',
            'lots.*.expire_prepick_date' => 'required_if:lots.*.allocation,true|nullable|date|after:today',
            'inland_costs' => 'nullable|array',
            'inland_costs.*.cost_id' => 'required|exists:costs,id|distinct',
            'inland_costs.*.value_before_vat' => 'required|numeric|min:0|max:999999999999',
            'inland_costs.*.vat_percent' => 'required|numeric|min:0|max:100',
            'inland_costs.*.supplier_id' => 'required_unless:pick_up_costs.*.cost_id,'.$cost_id,
            // 'inland_costs.*.attachment' => 'required_unless:pick_up_costs.*.cost_id,'.$cost_id.'|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg',

            'pick_up_costs' => 'nullable|array',
            'pick_up_costs.*.cost_id' => 'required|exists:costs,id|distinct',
            'pick_up_costs.*.value_before_vat' => 'required|numeric|min:0|max:999999999999',
            'pick_up_costs.*.vat_percent' => 'required|numeric|min:0|max:100',
            'pick_up_costs.*.supplier_id' => 'required_unless:pick_up_costs.*.cost_id,'.$cost_id,
            'pick_up_costs.*.attachment' => 'required_unless:pick_up_costs.*.cost_id,'.$cost_id.'|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg',

            'customers' => 'nullable|array',
            'customers.*.qty' => 'required|numeric',
            'customers.*.expire_prepick_date' => 'required_if:customers.*.allocation,1|nullable|date|after:today',
            'lots.*.acc_warehouses' => 'required|array',
            'lots.*.acc_warehouses.*.qty' => 'required|numeric',
            'lots.*.acc_warehouses.*.accounting_warehouse_id' => 'required_unless:lots.*.acc_warehouses.*.qty,0',
        ];
        if ($request->warehouse_import_id) {
            $parent = WarehouseImport::where('id', $request->warehouse_import_id)->firstOrFail();
            $existsArrange = WarehouseImportExportArrangeDelivery::query()
                ->where('type', 1)
                ->where('parent_id', $parent->id)->exists();

            if($existsArrange) {
                $rule = array_merge($rule, [
                    'arrange_delivery.rent_type' => 'required',
                    'arrange_delivery.arrange_type' =>'required',
                    'arrange_delivery.account' =>'required',
                    'arrange_delivery.weight' => 'required|numeric|min:0|not_in:0'
                ]);
            }

            if ($existsArrange && substr($request->arrange_delivery['account'], 0, 3) == 642) {
                $rule = array_merge($rule, [
                    'arrange_delivery.cost_debt' => 'required',
                ]);
            }

            if ($existsArrange && substr($request->arrange_delivery['account'], 0, 3) == 154) {
                $rule = array_merge($rule, [
                    'arrange_delivery.work' => 'required',
                ]);
            }

            if ($existsArrange && $request->arrange_delivery['rent_type'] == 1) {
                $rule = array_merge($rule, [
                    'executors' => 'required|array|min:1',
                ]);
            }
        }

        if (isset($request->arrange_delivery)) {
            if (substr($request->arrange_delivery['account'], 0, 3) == 642) {
                $rule = array_merge($rule, [
                    'arrange_delivery.cost_debt' => 'required',
                ]);
            }

            if (substr($request->arrange_delivery['account'], 0, 3) == 154) {
                $rule = array_merge($rule, [
                    'arrange_delivery.work' => 'required',
                ]);
            }

            if ($request->arrange_delivery['rent_type'] == 1) {
                $rule = array_merge($rule, [
                    'executors' => 'required|array|min:1',
                ]);
            }

            if (WarehouseImportExportArrangeDelivery::query()
            ->where('type', 1)
            ->where('parent_id', $parent->id)->exists() && $request->arrange_delivery['rent_type'] == 2) {
                $rule = array_merge($rule, [
                    'arrange_delivery.supplier_id' => 'required',
                ]);
            }
        }

        if (isset($request->executors)) {
            $executors = $request->executors;
            $price_executors = 0;
            foreach ($executors as $key => $ex) {
                $rule = array_merge($rule, [
                    'executors.'.$key.'.employee_price' => 'required|numeric|min:0|not_in:0',
                ]);
                if (isset($ex['employee_price'])) {
                    $price_executors += $ex['employee_price'];
                }
            }
            if ($price_executors != $request->arrange_delivery['total_money']) {
                $rule = array_merge($rule, [
                    'executors' => 'boolean',
                ]);
            }
        }

        if ($request->is_import_direct) {
            $rule = array_merge($rule, [
                'product_import_request_id' => 'required|exists:product_import_requests,id'
            ]);
        } else {
            $rule = array_merge($rule, [
                'warehouse_import_id' => 'required|exists:warehouse_imports,id'
            ]);
        }

        $translate =
            [
                'branch_transfer_coefficient.required' => 'Bắt buộc phải nhập',
                'note.max' => 'Không được vượt quá 255 ký tự',
                'executors.boolean' => 'Tổng số tiền chia cho các nhân viên phải bằng tổng số tiền bốc xếp'
            ];

        $data = $request->all();
        $lots = json_decode($request->lots, true);
        $data['lots'] = $lots;
        $validate = Validator::make(
            $data,
            $rule,
            $translate
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo thất bại!";
            return Response::json($json);
        }
        if (!$this->validateAllocation($request->inland_costs, $lots)) {
            $json->success = false;
            $json->message = "Phân bổ chi phí không khớp!";
            return Response::json($json);
        }

        if (!$this->validateAccountingWarehouse($lots)) {
            $json->success = false;
            $json->message = "Phân bổ số lượng kho kế toán không khớp!";
            return Response::json($json);
        }

        // $config_overdue_date_export_direct = auth()->user()->info->company->overdue_date_export_direct;
        // if (isset($config_overdue_date_export_direct) && $config_overdue_date_export_direct >= 0) {
        //     $has_product_export_direct = (new ProductImportDirectDetail())->checkHasProductExportDirect();
        //     if ($has_product_export_direct) {
        //         return $this->responseErrors("Đang có hàng xuất nhập thẳng quá hạn, cần xuất hàng nhập thẳng!");
        //     }
        // }

        DB::beginTransaction();
        try {
            if ($request->is_import_direct) {
                $parent = ProductImportRequest::query()->where('id', $request->product_import_request_id)->firstOrFail();
                if (!$parent->canProductImport()) {
                    $json->success = false;
                    $json->message = "Không đủ quyền!";
                    return Response::json($json);
                }
            } else {
                $parent = WarehouseImport::where('id', $request->warehouse_import_id)->firstOrFail();
                if (!$parent->canApprove()) {
                    $json->success = false;
                    $json->message = "Không đủ quyền!";
                    return Response::json($json);
                }
                $inventory = $this->checkInventory($lots, $parent->warehouse_id);
                if ($inventory) {
                    $json->success = false;
                    $json->message = "Hàng ".$inventory->name." đang kiểm kho!";
                    return Response::json($json);
                }
            }


            $object = new ThisModel();
            $object->code = randomString(20);
            $object->type = $parent->type;
            $object->contract_id = $parent->contract_id;
            $object->service_contract_id = $parent->service_contract_id;
            $object->wr_service_contract_id = $parent->wr_service_contract_id;
            $object->firm_contract_id = $parent->firm_contract_id;
            $object->firm_contract_tab_id = $parent->firm_contract_tab_id;
            $object->customer_id = $parent->customer_id;
            $object->warehouse_import_id = $request->warehouse_import_id ?? null;
            $object->product_import_request_id = $request->product_import_request_id ?? null;
            $object->department = Auth::user()->info->department->name;
            $object->employee_phone = Auth::user()->info->telephone;
            $object->employee_email = Auth::user()->info->email;
            $object->warehouse_id = $parent->warehouse_id;
            $object->note = $request->note;
            $object->status = $request->status;
            $object->vat_percent = $request->vat_percent;
            $object->sum_amount = $request->sum_price;
            $object->sum_amount_after_vat = $request->sum_price_after_vat;
            $object->sum_amount_allocated = $request->sum_amount_allocated;
            $object->sum_amount_allocated_after_vat = $request->sum_amount_allocated_after_vat;
            $object->sum_amount_after_extra = $request->sum_amount_after_extra;
            $object->sum_amount_after_extra_vat = $request->sum_amount_after_extra_vat;
            $object->sum_amount_after_extra_after_vat = $request->sum_amount_after_extra_after_vat;
            $object->sum_inland_cost_before_vat = $request->sum_inland_cost_before_vat;
            $object->sum_inland_cost_after_vat = $request->sum_inland_cost_after_vat;
            $object->sum_vat_inland_cost = $request->sum_vat_inland_cost;
            $object->sum_pick_up_cost = $request->sum_pick_up_cost;
            $object->payed_cost = $request->payed_cost;
            $object->is_import_direct = $request->is_import_direct ?? 0;

            $object->sum_amount_price_buy = $request->sum_amount_price_buy;
            $object->sum_amount_price_buy_vat = $request->sum_amount_price_buy_vat;
            $object->sum_amount_price_buy_after_vat = $request->sum_amount_price_buy_after_vat;
            $object->not_paying_bill = $request->not_paying_bill === 'true' ? 1 : 0;
            $object->account_has = $request->account_has ?? '';
            $object->work_id = $request->work_id ?? '';
            $object->accounting_date = Carbon::now()->format('Y-m-d');

            if ($request->status == 1) $object->approved_time = Carbon::now();
            if ($request->is_import_direct) {
                $product_import_request_id = $request->product_import_request_id;
            } else if ($object->type != ImportModel::NHAP_GHEP) {
                $product_import_request_id = $parent->warehouse_import_request ? $parent->warehouse_import_request->product_import_request_id : null;
            }

            if ($object->type == ThisModel::MUA_HANG_NUOC_NGOAI || $object->type == ThisModel::MUA_HANG_TRONG_NUOC || $object->type == ThisModel::MUA_HANG_NUOC_NGOAI_MOI || $object->type == ThisModel::MUA_HANG_TRONG_NUOC_MOI || $object->type == ThisModel::MUA_HANG_TRONG_NUOC_HDNT) {
                $product_import_request = ProductImportRequest::findOrFail($product_import_request_id);
                $object->currency = $product_import_request->currency;
                $object->exchange_rate = $product_import_request->exchange_rate;
            } else {
                $object->currency = 'VNĐ';
                $object->exchange_rate = 1;
            }

            if ($object->has_delivery) {
                $object->transition_type = $parent->transition_type;
                $object->total_km_expected = $parent->total_km_expected;
                $object->total_km_actual = $parent->total_km_actual;
                $object->payer_employee_id = $object->product_import_request->created_by;
                $object->payer_company_id = $object->product_import_request->employee_create->info->company_id;
                $total_cost_transition = 0;
                $delivery_tax = 0;
                $payer_employee_amount = 0;
                $payer_company_amount = 0;
                foreach($parent->trips as $t) {
                    $t->payer_employee_id = $object->payer_employee_id;
                    $t->payer_company_id = $object->payer_company_id;
                    $t->payer_company_amount = 0;
                    $t->payer_employee_amount = $t->total_cost_transition;
                    $t->save();
                    $total_cost_transition += $t->total_cost_transition;
                    $delivery_tax += $t->delivery_tax;
                    $payer_employee_amount += $t->payer_employee_amount;
                    $payer_company_amount += $t->payer_company_amount;
                }
                $object->total_cost_transition = $total_cost_transition;
                $object->delivery_tax = $delivery_tax;
                $object->payer_employee_amount = $payer_employee_amount;
                $object->payer_company_amount = $payer_company_amount;
            }

            $object->save();

            $object->generateCode();

            if (isset($request->arrange_delivery)) {
                if($request->arrange_delivery['rent_type']) {
                    $product_arrange_delivery = new ProductImportExportArrangeDelivery();
                    $arrange_delivery = ArrangeGood::where('id', $request->arrange_delivery['arrange_type'])->first();
                    $product_arrange_delivery->fill($request->arrange_delivery);
                    $product_arrange_delivery->parent_id = $object->id;
                    if ($request->arrange_delivery['account']) {
                        $account = Account::where('identify_number', $request->arrange_delivery['account'])->first();
                        $product_arrange_delivery->account_name = $account->name;
                    }
                    if ($request->arrange_delivery['work']) {
                        $work = Work::where('id', $request->arrange_delivery['work'])->first();
                        $product_arrange_delivery->work_name = $work->name;
                    }
                    if ($request->arrange_delivery['cost_debt']) {
                        $cost_debt = CostDebt::where('id', $request->arrange_delivery['cost_debt'])->first();
                        $product_arrange_delivery->cost_debt_name = $cost_debt->name;
                    }
                    $product_arrange_delivery->request_id = $request->product_import_request_id;
                    $product_arrange_delivery->type = ProductImportExportArrangeDelivery::TYPES[1]['type'];
                    $product_arrange_delivery->type_name = ProductImportExportArrangeDelivery::TYPES[1]['type_name'];
                    if ($request->arrange_delivery['rent_type'] == 1) {
                        $product_arrange_delivery->rent_type_name = 'Công ty';
                    } elseif ($request->arrange_delivery['rent_type'] == 2) {
                        $product_arrange_delivery->rent_type_name = 'Thuê ngoài';
                    }
                    $product_arrange_delivery->arrange_type_name = $arrange_delivery->type_name;
                    $product_arrange_delivery->save();
                }

                if ($request->executors) {
                    foreach ($request->executors as $key => $exe) {
                        $product_arrange_delivery_executor = new ProductImportExportArrangeDeliveryExecutor();
                        $product_arrange_delivery_executor->parent_id = $object->id;
                        $product_arrange_delivery_executor->product_import_export_arrange_delivery_id = $product_arrange_delivery->id;
                        $product_arrange_delivery_executor->employee_id = $exe['employee_id'];
                        $product_arrange_delivery_executor->employee_name = $exe['employee_name'];
                        $product_arrange_delivery_executor->employee_price = $exe['employee_price'];
                        $product_arrange_delivery_executor->type = $product_arrange_delivery->type;
                        $product_arrange_delivery_executor->type_name = $product_arrange_delivery->type_name;

                        $product_arrange_delivery_executor->save();
                    }
                }
            }

            $object->syncCosts($request->inland_costs, $request->contract_costs, $request->pick_up_costs, 'init');
            foreach($lots as $l) {
                if (!$request->is_import_direct) {
                    $lot = WarehouseImportLot::where('parent_id', $parent->id)
                    ->where('product_id', $l['product_id'])
                    ->where('unit_id', $l['unit_id'])
                    ->where('detail_type', $l['detail_type']);
                    if ($l['product_import_request_detail_id']) {
                        $lot = $lot->where('product_import_request_detail_id', $l['product_import_request_detail_id']);
                    }
                    if ($object->type == ThisModel::MUA_HANG_NUOC_NGOAI_MOI) $lot = $lot->where('order_import_detail_id', $l['order_import_detail_id']);
                    if ($object->type == ThisModel::MUA_HANG_TRONG_NUOC_MOI) $lot = $lot->where('inland_notify_detail_id', $l['inland_notify_detail_id']);
                    if ($object->type == ThisModel::MUA_HANG_TRONG_NUOC_HDNT) $lot = $lot->where('rule_inland_notify_detail_id', $l['rule_inland_notify_detail_id']);
                    $lot = $lot->firstOrFail();
                }

                $product = new ProductImportDetail();
                $product->product_import_request_detail_id = $l['product_import_request_detail_id'] ?? null;
                if ($object->type == ThisModel::MUA_HANG_TRONG_NUOC || $object->type == ThisModel::MUA_HANG_NUOC_NGOAI_MOI || $object->type == ThisModel::MUA_HANG_TRONG_NUOC_TU_DO || $object->type == ThisModel::NHAP_HANG_ZITEC) {
                    $req_product = ProductImportRequestDetail::where('parent_id', $product_import_request_id)
                        ->where('product_id', $l['product_id'])
                        ->where('unit_id', $l['unit_id'])
                        ->where('detail_type', $l['detail_type']);
                    if ($l['product_import_request_detail_id']) {
                        $req_product->where('id', $l['product_import_request_detail_id']);
                    }

                    if ($object->type == ThisModel::MUA_HANG_TRONG_NUOC_MOI) $req_product = $req_product->where('inland_notify_detail_id', $l['inland_notify_detail_id']);
                    if ($object->type == ThisModel::MUA_HANG_TRONG_NUOC_HDNT) $req_product = $req_product->where('rule_inland_notify_detail_id', $l['rule_inland_notify_detail_id']);
                    $req_product = $req_product->firstOrFail();
                    if ($object->type == ThisModel::MUA_HANG_NUOC_NGOAI_MOI) {
                        $product->order_import_detail_id = $l['order_import_detail_id'] ?? null;
                        $product->contract_detail2_id = $l['contract_detail2_id'] ?? null;
                        $product->order_import_product_id = $l['order_import_product_id'] ?? null;
                    }
                    if ($object->type == ThisModel::MUA_HANG_TRONG_NUOC_MOI) $product->inland_notify_detail_id = $l['inland_notify_detail_id'];
                    if ($object->type == ThisModel::MUA_HANG_TRONG_NUOC_HDNT) $product->rule_inland_notify_detail_id = $l['rule_inland_notify_detail_id'];

                    $product->supplier_price = $req_product->supplier_price ?: 0;

                } else if ($object->type == ThisModel::MUON_TRA_LAI || $object->type == ThisModel::BAN_TRA_LAI || $object->type == ThisModel::NHAP_DIEU_CHUYEN_KHO_NOI_BO || $object->type == ThisModel::NHAP_DIEU_CHUYEN_KHO_CHI_NHANH) {
                    $req_product = ProductImportRequestDetail::where('parent_id', $product_import_request_id)
                        ->where('product_id', $l['product_id'])
                        ->where('unit_id', $l['unit_id'])
                        ->where('detail_type', $l['detail_type'])
                        ->firstOrFail();
                    $product->supplier_price = $req_product->supplier_price;
                    $product->import_tax_percent = 0;
                    $product->import_tax = 0;
                    $product->price_buy = $l['price_buy'] ?? 0;
                    $product->amount_price_buy = $l['amount_price_buy'] ?? 0;
                    $product->price = $l['price'] ?? 0;
                    $product->rebate_price = $l['rebate_price'] ?? 0;
                    $product->extra_price = $l['extra_price'] ?? 0;
                    $product->allocated_price = $l['allocated_price'] ?? 0;
                } else {
                    $product->supplier_price = $l['supplier_price'];
                    $product->import_tax_percent = 0;
                    $product->import_tax = 0;
                    $product->price_buy = $l['price_buy'] ?? 0;
                    $product->amount_price_buy = $l['amount_price_buy'] ?? 0;
                    $product->price = $l['price'] ?? 0;
                    $product->rebate_price = $l['rebate_price'] ?? 0;
                    $product->extra_price = $l['extra_price'] ?? 0;
                    $product->allocated_price = $l['allocated_price'] ?? 0;
                }
                if ($request->is_import_direct) {
                    $lot = ProductImportRequestDetail::query()->find($l['product_import_request_detail_id']);
                }
                $product->qty = $lot->qty;
                $product->import_qty = $lot->qty * $lot->unit_coefficient;
                $import_qty = $lot->qty * $lot->unit_coefficient;
                if ($import_qty > 0) {
                    $product->inland_allocation = $l['inland_allocation'];
                    $product->contract_cost_allocation = $l['contract_cost_allocation'];
                    $product->inland_cost = $l['inland_cost'];
                    $product->total = $l['total'];
                    $product->import_price = $product->total / $import_qty;
                    $product->amount_after_vat = $l['amount_after_vat'];
                    $product->pick_up_cost = $l['pick_up_cost'];
                    $product->foreign_cost_not_tax = $l['foreign_cost_not_tax'];
                    $product->vat_percent = $l['vat_percent'] ?? null;
                    $product->vat_cost = $l['vat_cost'] ?? null;
                } else {
                    $product->inland_allocation = 0;
                    $product->contract_cost_allocation = 0;
                    $product->total = 0;
                    $product->import_price = 0;
                }
                if ($object->type == ThisModel::MUA_HANG_NUOC_NGOAI_MOI || $object->type == ThisModel::MUA_HANG_TRONG_NUOC_MOI || $object->type == ThisModel::MUA_HANG_TRONG_NUOC_HDNT) {
                    $product->allocation = $l['allocation'] == 'true';
                    $product->expire_prepick_date = isset($l['expire_prepick_date']) ? $l['expire_prepick_date'] : null;
                }
				if ($object->type == ThisModel::NHAP_GUI) {
					$product->allocation = true;
                    $product->expire_prepick_date = $l['expire_prepick_date'];
				}
                $product->parent_id = $object->id;
                if (!$request->is_import_direct) {
                    $product->lot_id = $lot->id;
                }
                $product->product_id = $lot->product_id;
                $product->unit_coefficient = $lot->unit_coefficient;
                $product->save();
                if (isset($l['customers'])) {
                    foreach ($l['customers'] as $c) {
                        $customer = new ProductImportDetailCustomer();
                        $customer->customer_id = $c['customer_id'] ?? null;
                        $customer->customer_name = $c['customer_name'] ?? null;
                        $customer->customer_code = $c['customer_code'] ?? '';
                        $customer->parent_id = $product->id;
                        $customer->product_import_id = $object->id;
                        $customer->contract_detail2_id = $c['contract_detail2_id'] ?? null;
                        $customer->invoice_detail2_id = $c['invoice_detail2_id'] ?? null;
                        $customer->order_request2_id = $c['order_request2_id'] ?? null;
                        $customer->order_import_detail_id = $c['order_import_detail_id'] ?? null;
                        $customer->inland_buy_contract_new_detail_id = $c['inland_buy_contract_new_detail_id'] ?? null;
                        $customer->inland_order_request_new_id = $c['inland_order_request_new_id'] ?? null;
                        $customer->inland_product_arrived_new_detail_id = $c['inland_product_arrived_new_detail_id'] ?? null;
                        $customer->inland_order_request_id = $c['inland_order_request_id'] ?? null;
                        $customer->inland_contract_detail_id = $c['inland_contract_detail_id'] ?? null;
                        $customer->firm_warranty_confirm_item_id = $c['firm_warranty_confirm_item_id'] ?? null;
                        $customer->firm_warranty_confirm_product_id = $c['firm_warranty_confirm_product_id'] ?? null;
                        $customer->firm_warranty_request_id = $c['firm_warranty_request_id'] ?? null;
                        $customer->qty = $c['qty'];
                        $customer->order_qty = $c['order_qty'];
                        $customer->allocation = $c['allocation'];
                        $customer->expire_prepick_date = $c['expire_prepick_date'] ?? null;
                        $customer->type = $c['type'] ?? 1;

                        $customer->product_id = $product->product_id;
                        $customer->unit_coefficient = $product->unit_coefficient;
                        $customer->save();
                    }
                }
                if (isset($l['acc_warehouses'])) {
                    foreach ($l['acc_warehouses'] as $acc) {
                        if (isset($acc['qty']) && $acc['qty']) {
                            $w = new ProductImportDetailAccounting();
                            $w->product_import_detail_id = $product->id;
                            $w->product_import_id = $object->id;
                            $w->product_id = $product->product_id;
                            $w->accounting_warehouse_id = $acc['accounting_warehouse_id'];
                            $w->qty = $acc['qty'] ?? 0;
                            $w->import_qty = ($acc['qty'] ?? 0) * $product->unit_coefficient;
                            $w->import_price = $product->import_price ?? 0;
                            $w->account_debt = $acc['account_debt'] ?? '';
                            $w->save();
                        }
                    }
                }
            }

            $tabs = $parent->tabs()->whereHas('products', function ($q) {
                $q->where('qty', '>', 0);
            })->get();
            foreach ($tabs as $tab) {
                $t = new ProductImportTab();
                $t->parent_id = $object->id;
                $t->firm_contract_id = $tab->firm_contract_id;
                $t->firm_contract_tab_id = $tab->firm_contract_tab_id;
                $t->name = $tab->name;
                $t->save();
                $t->syncTabProducts($tab->products);
            }

            $json->success = true;

            $parent->approve();
            $group = 0;
            if($object->status == 1) {
                $object->updateWarehouse();
                $object->updateUnitCostPriceOfProducts();
                $json->message = "Số liệu đã được cập nhật";

                if ($object->need_allocation) {
                    if ($object->type == ThisModel::NHAP_DIEU_CHUYEN_KHO_CHI_NHANH && !$object->is_import_direct) {
                        $json->redirect = route("transferProductAllocation.create", false)."?import_id=".$object->id;
                        $json->messages = "Số liệu đã được cập nhật. Hãy phân bổ hàng";
                    }
                }

                if ($object->status == ProductImport::MUA_HANG_NUOC_NGOAI_MOI) {
                    foreach ($object->products as $product) {
                        foreach ($product->customers as $customer) {
                            $order_import_detail = OrderImportRequestProductDetail::query()->find($customer->order_import_detail_id);
                            $order_request_detail2 = $order_import_detail->contract_detail->order_request_detail2 ?? null;
                            if ($order_request_detail2) {
                                $root_order_request_detail = $order_request_detail2->root_detail;
                                $root_order_request_detail->status = RootOrderRequestProductDetail::DA_HACH_TOAN;
                                $root_order_request_detail->save();
                            }
                        }
                    }
                }

                if ($object->status == ProductImport::MUA_HANG_TRONG_NUOC_TU_DO) {
                    foreach ($object->products as $product) {
                        foreach ($product->customers as $customer) {
                            $inland_order_request_new_detail = $customer->inland_contract_detail_new->inland_order_request_detail ?? null;
                            if ($inland_order_request_new_detail) {
                                $root_order_request_detail = $inland_order_request_new_detail->root_detail;
                                $root_order_request_detail->status = RootOrderRequestProductDetail::DA_HACH_TOAN;
                                $root_order_request_detail->save();
                            }
                        }
                    }
                }

                if ($object->type == ThisModel::NHAP_GHEP) {
                    $join_export_request = $parent->join_export_request;
                    $join_export_request->status = JoinExportRequest::HOAN_THANH;
                    $join_export_request->save();
                }


                // hạch toán bốc xếp
                if(isset($request->arrange_delivery) && $request->arrange_delivery['rent_type']) {
                    $arrangeDelivery = $request->arrange_delivery;
                    $total_cost = $arrangeDelivery['total_money'];

                    // nếu hình thức là thuê ngoài
                    if($arrangeDelivery['rent_type'] == 2) {
                        // hạch toán nợ
                    } else {
                        // nếu hình thức là công ty
                        $total_price_products = array_sum(array_column($lots, 'total'));
                        // lặp theo nhân viên (mỗi nhân viên lại có nhiều hàng - là tài khoản nợ)
                        foreach ($request->executors as $keyEx => $executor) {
                            $group += 1;
                            $total_cost = 0;
                            foreach ($lots as $lot) {
                                // hạch toán nợ
                                $cost = $executor['employee_price'] / ($total_price_products) * $lot['total'];
                                $total_cost += $cost;
                                AccountDetail::createDataSaveDept($accounts, $arrangeDelivery['account'],
                                    $cost, AccountDetail::TYPE_DEPT, [33481], [
                                        'group' => $group,
                                        Product::class => $lot['product_id']
                                    ]);
                            }

                            AccountDetail::createDataSaveDept($accounts, 33481,
                                $total_cost, AccountDetail::TYPE_HAS, [$arrangeDelivery['account']],
                                ['group' => $group,
                                    Work::class => $arrangeDelivery['work'],
                                    Employee::class => $executor['employee_id']
                                ]);

                        }
                        AccountDetail::saveAccountDetail($accounts, $object->id, ProductImport::class, $object->warehouse_import_id, WarehouseImport::class);
                    }
                }
            }


            if ($object->status == 3) {
                $json->message = "Phiếu đã được lưu. Bạn cần duyệt để số liệu được cập nhật";
            }

            if ($object->canCreateDept()) {
                $status = true;
                if ($object->type == ImportModel::BAN_TRA_LAI && $object->firm_contract_id) {
                    $firmContractProductImportService = new FirmContractProductImportService();
                    list($status, $data) = $firmContractProductImportService->getDataProductImportAccounting($object, $object->not_paying_bill, $group);
                } elseif ($object->type == ImportModel::NHAP_BAN_MUON_TRA_LAI && $object->firm_contract_id) {
                    $firmContractBorrowSellImportService = new FirmContractBorrowSellImportService();
                    list($status, $data) = $firmContractBorrowSellImportService->getDataBorrowSellImportAccounting($object, $group);
                } else {
                    list($status, $data) = $object->getDataCreateDept($group);
                }

                if (!$status) {
                    $json->success = false;
                    $json->message = $data;
                    return Response::json($json);
                }
                if (in_array($object->type, [ThisModel::NHAP_BAN_MUON_TRA_LAI, ThisModel::BAN_TRA_LAI])) {
                    $contractable_id = '';
                    $contractable_type = '';
                    if ($object->wr_service_contract_id) {
                        $wr_service_contract = $object->wr_service_contract;
                        if ($wr_service_contract->type == WrServiceContract::PL_BO_SUNG) {
                            $contractable_id = $wr_service_contract->parent_id;
                        } else {
                            $contractable_id = $object->wr_service_contract_id;
                        }
                        $contractable_type = WrServiceContract::class;
                    } elseif ($object->firm_contract_id) {
                        $firm_contract = $object->firm_contract;
                        if ($firm_contract->type == FirmContract::PL_BO_SUNG || $firm_contract->type == FirmContract::HDDA_PLBS) {
                            $contractable_id = $firm_contract->parent_contract_id;
                        } else {
                            $contractable_id = $object->firm_contract_id;
                        }
                        $contractable_type = FirmContract::class;
                    }
                    $billable_id = '';
                    $billable_type = '';
                    if ($object->type == ThisModel::BAN_TRA_LAI) {
                        $product_export_request = $object->product_import_request->product_export_request ?? null;
                        if (!$product_export_request->is_export_direct) {
                            $warehouseExportRequest = WarehouseExportRequest::query()->where('product_export_request_id', $product_export_request->id)->first();
                            $warehouseExport = WarehouseExport::query()->where('warehouse_export_request_id', $warehouseExportRequest->id)->latest()->first();
                            $product_export = ProductExport::query()->where('warehouse_export_id', $warehouseExport->id)->first();
                        } else {
                            $product_export = ProductExport::query()->where('product_export_request_id', $product_export_request->id)->first();
                        }
                        $billable_id = $product_export->id;
                        $billable_type = ProductExport::class;
                    } else {
                        $borrow_sell_request = $object->warehouse_import->warehouse_import_request->product_import_request->borrow_sell_request ?? null;
                        if ($borrow_sell_request) {
                            $borrow_sell = BorrowSell::query()->where('borrow_sell_request_id', $borrow_sell_request->id)->first();
                            $billable_id = $borrow_sell->id;
                            $billable_type = BorrowSell::class;
                        }
                    }

                    list($status, $message) = AccountDetail::saveAccountDetail($data, $object->id, ThisModel::class, $contractable_id, $contractable_type, $billable_id, $billable_type);
                } else if ($object->type == ThisModel::MUA_HANG_NUOC_NGOAI_MOI) {
                    $product_import_request = $object->product_import_request;
                    $order_import_request = $product_import_request->order_import_request;
                    list($status, $message) = AccountDetail::saveAccountDetail($data, $object->id, ThisModel::class, $order_import_request->buy_contract2_id, BuyContract2::class);
                } else if ($object->type == ThisModel::MUA_HANG_TRONG_NUOC || $object->type == ThisModel::MUA_HANG_TRONG_NUOC_TU_DO || $object->type == ThisModel::NHAP_HANG_ZITEC) {
                    if($object->warehouse_import_id) {
                        $product_import_request = $object->warehouse_import->warehouse_import_request->product_import_request;
                    } else if($object->product_import_request_id) {
                        $product_import_request = $object->product_import_request;
                    }

                    if($product_import_request->product_arrived_notify) {
                        $product_arrived_notify = $product_import_request->product_arrived_notify;
                        list($status, $message) = AccountDetail::saveAccountDetail($data, $object->id, ThisModel::class, $product_arrived_notify->inland_buy_contract_id, InlandBuyContract::class);
                    } else if($product_import_request->inland_product_arrived_new) {
                        $product_arrived_notify = $product_import_request->inland_product_arrived_new;
                        list($status, $message) = AccountDetail::saveAccountDetail($data, $object->id, ThisModel::class, $product_arrived_notify->inland_buy_contract_new_id, InlandBuyContractNew::class);
                    } else if ($product_import_request->ztec_manufacture_requirement) {
                        $design_requirement = $product_import_request->ztec_manufacture_requirement->design_requirement;
                        list($status, $message) = AccountDetail::saveAccountDetail($data, $object->id, ThisModel::class, $design_requirement->zt_principle_order_id, FirmContract::class);
                    }

                } else {
                    list($status, $message) = AccountDetail::saveAccountDetail($data, $object->id, ThisModel::class);
                }

                if (!$status) {
                    $json->success = false;
                    $json->message = $message ?? 'Có lỗi xảy ra!';
                    return Response::json($json);
                }
            }

            $notification = new Notification();
            $notification->url = route("warehouseImport.show", $parent->id, false);
            $notification->content = Auth::user()->fullname.' vừa duyệt phiếu nhập kho: <b>'.$parent->code.'</b>';
            $notification->status = 0;
            $notification->receiver_id = $parent->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_".$parent->created_by, messageFromNotification($notification));

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            Log::info($e);
            throw new Exception($e->getMessage());
        }
    }

    public function update(Request $request, $id) {
        $cost_id = Cost::query()->where('en_name', 'arrange_cost')->value('id');
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) {
            $json->success = false;
            $json->mesage = "Bạn không có quyền sửa phiếu này";
            return Response::json($json);
        };
        $rule = [
            'status' => 'required|in:1,3',
            'note' => 'nullable|max:255',
            'lots' => 'required|array|min:1',
            'lots.*.product_id' => 'required|exists:products,id',
            'lots.*.unit_id' => 'required|exists:units,id',
            'lots.*.detail_type' => 'required',
            'lots.*.supplier_price' => 'required|min:0|max:999999999999',
            'lots.*.import_tax' => 'required|min:0|max:999999999999',
            'lots.*.inland_allocation' => 'required|min:0|max:999999999999',
            'lots.*.total' => 'required|min:1|max:999999999999',
            'lots.*.expire_prepick_date' => 'required_if:lots.*.allocation,true|nullable|date|after:today',

            'inland_costs' => 'nullable|array',
            'inland_costs.*.cost_id' => 'required|exists:costs,id|distinct',
            'inland_costs.*.value_before_vat' => 'required|numeric|min:0|max:999999999999',
            'inland_costs.*.vat_percent' => 'required|numeric|min:0|max:100',
            'inland_costs.*.supplier_id' => 'required_unless:pick_up_costs.*.cost_id,'.$cost_id,
            // 'inland_costs.*.attachment' => 'required_unless:pick_up_costs.*.cost_id,'.$cost_id.'|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg',

            'pick_up_costs' => 'nullable|array',
            'pick_up_costs.*.cost_id' => 'required|exists:costs,id|distinct',
            'pick_up_costs.*.value_before_vat' => 'required|numeric|min:0|max:999999999999',
            'pick_up_costs.*.vat_percent' => 'required|numeric|min:0|max:100',
            'pick_up_costs.*.supplier_id' => 'required_unless:pick_up_costs.*.cost_id,'.$cost_id,
            // 'pick_up_costs.*.attachment' => 'required_unless:pick_up_costs.*.cost_id,'.$cost_id.'|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg',
            'customers' => 'nullable|array',
            'customers.*.qty' => 'required|numeric',
            'customers.*.expire_prepick_date' => 'required_if:customers.*.allocation,1|nullable|date|after:today',
            'lots.*.acc_warehouses' => 'required|array',
            'lots.*.acc_warehouses.*.qty' => 'required|numeric',
            'lots.*.acc_warehouses.*.accounting_warehouse_id' => 'required_unless:lots.*.acc_warehouses.*.qty,0|exists:accounting_warehouses,id',
        ];

        $warehouse_import = WarehouseImport::where('id', $object->warehouse_import_id)->first();

        if($warehouse_import) {
            $existsArrange = WarehouseImportExportArrangeDelivery::query()
                ->where('type', 1)
                ->where('parent_id', $warehouse_import->id)->exists();

            if($existsArrange) {
                $rule = array_merge($rule, [
                    'arrange_delivery.rent_type' => 'required',
                    'arrange_delivery.arrange_type' =>'required',
                    'arrange_delivery.account' =>'required',
                    'arrange_delivery.weight' => 'required|numeric|min:0|not_in:0'
                ]);
            }

            if ($existsArrange && substr($request->arrange_delivery['account'], 0, 3) == 642) {
                $rule = array_merge($rule, [
                    'arrange_delivery.cost_debt' => 'required',
                ]);
            }

            if ($existsArrange && substr($request->arrange_delivery['account'], 0, 3) == 154) {
                $rule = array_merge($rule, [
                    'arrange_delivery.work' => 'required',
                ]);
            }

            if ($existsArrange && $request->arrange_delivery['rent_type'] == 1) {
                $rule = array_merge($rule, [
                    'executors' => 'required|array|min:1',
                ]);
            }
        }

        if (isset($request->arrange_delivery)) {
            if (substr($request->arrange_delivery['account'], 0, 3) == 642) {
                $rule = array_merge($rule, [
                    'arrange_delivery.cost_debt' => 'required',
                ]);
            }

            if (substr($request->arrange_delivery['account'], 0, 3) == 154) {
                $rule = array_merge($rule, [
                    'arrange_delivery.work' => 'required',
                ]);
            }

            if ($request->arrange_delivery['rent_type'] == 1) {
                $rule = array_merge($rule, [
                    'executors' => 'required|array|min:1',
                ]);
            }
        }


        if (isset($request->executors)) {
            $executors = $request->executors;
            $price_executors = 0;
            foreach ($executors as $key => $ex) {
                $rule = array_merge($rule, [
                    'executors.'.$key.'.employee_price' => 'required|numeric|min:0|not_in:0',
                ]);
                if (isset($ex['employee_price'])) {
                    $price_executors += $ex['employee_price'];
                }
            }
            if ($price_executors != $request->arrange_delivery['total_money']) {
                $rule = array_merge($rule, [
                    'executors' => 'boolean',
                ]);
            }
        }

        if ($request->arrange_delivery['rent_type'] == 2) {
            $rule = array_merge($rule, [
                'arrange_delivery.supplier_id' => 'required',
            ]);
        }

        $translate =
            [
                'branch_transfer_coefficient.required' => 'Bắt buộc phải nhập',
                'note.max' => 'Không được vượt quá 255 ký tự',
                'executors.boolean' => 'Tổng số tiền chia cho các nhân viên phải bằng tổng số tiền bốc xếp'
            ];
        $data = $request->all();
        $lots = json_decode($request->lots, true);
        $data['lots'] = $lots;
        $validate = Validator::make(
            $data,
            $rule,
            $translate
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa thất bại!";
            return Response::json($json);
        }

        if (!$this->validateAllocation($request->inland_costs, $lots)) {
            $json->success = false;
            $json->message = "Phân bổ chi phí không khớp!";
            return Response::json($json);
        }

        if ($object->warehouse_id) {
            $inventory = $this->checkInventory($lots, $object->warehouse_id);
            if ($inventory) {
                $json->success = false;
                $json->message = "Hàng ".$inventory->name." đang kiểm kho!";
                return Response::json($json);
            }
        }

        if (!$this->validateAccountingWarehouse($lots)) {
            $json->success = false;
            $json->message = "Phân bổ số lượng kho kế toán không khớp!";
            return Response::json($json);
        }

        $config_overdue_date_export_direct = auth()->user()->info->company->overdue_date_export_direct;
        if (isset($config_overdue_date_export_direct) && $config_overdue_date_export_direct >= 0) {
            $has_product_export_direct = (new ProductImportDirectDetail())->checkHasProductExportDirect();
            if ($has_product_export_direct) {
                return $this->responseErrors("Đang có hàng xuất nhập thẳng quá hạn, cần xuất hàng nhập thẳng!");
            }
        }

        DB::beginTransaction();
        try {
            $object->department = Auth::user()->info->department->name;
            $object->employee_phone = Auth::user()->info->telephone;
            $object->employee_email = Auth::user()->info->email;
            $object->note = $request->note;
            $object->status = $request->status;
            $object->account_has = $request->account_has;
            $object->work_id = $request->work_id;
            $object->accounting_date = Carbon::now()->format('Y-m-d');
            if ($request->status == 1) $object->approved_time = Carbon::now();

            $object->save();

            if($request->arrange_delivery['id']) {
                $product_arrange_delivery = ProductImportExportArrangeDelivery::where('id', $request->arrange_delivery['id'])->first();
                $arrange_delivery = ArrangeGood::where('id', $request->arrange_delivery['arrange_type'])->first();
                $product_arrange_delivery->fill($request->arrange_delivery);
                $product_arrange_delivery->parent_id = $object->id;
                if ($request->arrange_delivery['account']) {
                    $account = Account::where('identify_number', $request->arrange_delivery['account'])->first();
                    $product_arrange_delivery->account_name = $account->name;
                }
                if ($request->arrange_delivery['work']) {
                    $work = Work::where('id', $request->arrange_delivery['work'])->first();
                    $product_arrange_delivery->work_name = $work->name;
                }
                if ($request->arrange_delivery['cost_debt']) {
                    $cost_debt = CostDebt::where('id', $request->arrange_delivery['cost_debt'])->first();
                    $product_arrange_delivery->cost_debt_name = $cost_debt->name;
                }
                $product_arrange_delivery->request_id = $request->product_import_request_id;
                if ($request->arrange_delivery['rent_type'] == 1) {
                    $product_arrange_delivery->rent_type_name = 'Công ty';
                } elseif ($request->arrange_delivery['rent_type'] == 2) {
                    $product_arrange_delivery->rent_type_name = 'Thuê ngoài';
                }
                $product_arrange_delivery->arrange_type_name = $arrange_delivery->type_name;
                $product_arrange_delivery->save();

                if ($request->executors) {
                    foreach ($request->executors as $key => $exe) {
                        $product_arrange_delivery_executor = ProductImportExportArrangeDeliveryExecutor::where('id', $exe['id'])->first();
                        if (isset($product_arrange_delivery_executor)) {
                            $product_arrange_delivery_executor->employee_id = $exe['employee_id'];
                            $product_arrange_delivery_executor->employee_name = $exe['employee_name'];
                            $product_arrange_delivery_executor->employee_price = $exe['employee_price'];
                        } else {
                            $product_arrange_delivery_executor = new ProductImportExportArrangeDeliveryExecutor();
                            $product_arrange_delivery_executor->employee_id = $exe['employee_id'];
                            $product_arrange_delivery_executor->employee_name = $exe['employee_name'];
                            $product_arrange_delivery_executor->employee_price = $exe['employee_price'];
                            $product_arrange_delivery_executor->parent_id= $object->id;
                            $product_arrange_delivery_executor->product_import_export_arrange_delivery_id = $product_arrange_delivery->id;
                            $product_arrange_delivery_executor->type = $product_arrange_delivery->type;
                            $product_arrange_delivery_executor->type_name = $product_arrange_delivery->type_name;
                        }
                        $product_arrange_delivery_executor->save();
                    }
                }
            } elseif ($request->arrange_delivery['rent_type'] && !$request->arrange_delivery['id']) {
                $product_arrange_delivery = new ProductImportExportArrangeDelivery();
                $arrange_delivery = ArrangeGood::where('id', $request->arrange_delivery['arrange_type'])->first();
                $product_arrange_delivery->fill($request->arrange_delivery);
                $product_arrange_delivery->parent_id = $object->id;
                if ($request->arrange_delivery['account']) {
                    $account = Account::where('identify_number', $request->arrange_delivery['account'])->first();
                    $product_arrange_delivery->account_name = $account->name;
                }
                if ($request->arrange_delivery['work']) {
                    $work = Work::where('id', $request->arrange_delivery['work'])->first();
                    $product_arrange_delivery->work_name = $work->name;
                }
                if ($request->arrange_delivery['cost_debt']) {
                    $cost_debt = CostDebt::where('id', $request->arrange_delivery['cost_debt'])->first();
                    $product_arrange_delivery->cost_debt_name = $cost_debt->name;
                }
                $product_arrange_delivery->request_id = $request->product_import_request_id;
                if ($request->arrange_delivery['rent_type'] == 1) {
                    $product_arrange_delivery->rent_type_name = 'Công ty';
                } elseif ($request->arrange_delivery['rent_type'] == 2) {
                    $product_arrange_delivery->rent_type_name = 'Thuê ngoài';
                }
                $product_arrange_delivery->arrange_type_name = $arrange_delivery->type_name;
                $product_arrange_delivery->type = ProductImportExportArrangeDelivery::TYPES[1]['type'];
                $product_arrange_delivery->type_name = ProductImportExportArrangeDelivery::TYPES[1]['type_name'];

                $product_arrange_delivery->save();

                if ($request->executors) {
                    foreach ($request->executors as $key => $exe) {
                        $product_arrange_delivery_executor = ProductImportExportArrangeDeliveryExecutor::where('id', $exe['id'])->first();
                        if (isset($product_arrange_delivery_executor)) {
                            $product_arrange_delivery_executor->employee_id = $exe['employee_id'];
                            $product_arrange_delivery_executor->employee_name = $exe['employee_name'];
                            $product_arrange_delivery_executor->employee_price = $exe['employee_price'];
                        } else {
                            $product_arrange_delivery_executor = new ProductImportExportArrangeDeliveryExecutor();
                            $product_arrange_delivery_executor->employee_id = $exe['employee_id'];
                            $product_arrange_delivery_executor->employee_name = $exe['employee_name'];
                            $product_arrange_delivery_executor->employee_price = $exe['employee_price'];
                            $product_arrange_delivery_executor->parent_id= $object->id;
                            $product_arrange_delivery_executor->product_import_export_arrange_delivery_id = $product_arrange_delivery->id;
                            $product_arrange_delivery_executor->type = $product_arrange_delivery->type;
                            $product_arrange_delivery_executor->type_name = $product_arrange_delivery->type_name;
                        }
                        $product_arrange_delivery_executor->save();
                    }
                }
            }

            $object->syncCosts($request->inland_costs, $request->contract_costs, $request->pick_up_costs, 'edit');

            ProductImportDetailCustomer::query()->where('product_import_id', $object->id)->delete();
            foreach($lots as $l) {
                if (!$object->is_import_direct) {
                    $parent = WarehouseImport::where('id', $object->warehouse_import_id)->firstOrFail();
                    $lot = WarehouseImportLot::where('parent_id', $parent->id)
                        ->where('product_id', $l['product_id'])
                        ->where('unit_id', $l['unit_id'])
                        ->where('detail_type', $l['detail_type'])
                        ->where('product_import_request_detail_id', $l['product_import_request_detail_id']);
                } else {
                    $lot = ProductImportRequestDetail::query()->where('id', $l['product_import_request_detail_id']);
                }
                if ($object->type == ThisModel::MUA_HANG_NUOC_NGOAI_MOI) $lot = $lot->where('order_import_detail_id', $l['order_import_detail_id']);
                if ($object->type == ThisModel::MUA_HANG_TRONG_NUOC_MOI) $lot = $lot->where('inland_notify_detail_id', $l['inland_notify_detail_id']);
                if ($object->type == ThisModel::MUA_HANG_TRONG_NUOC_HDNT) $lot = $lot->where('rule_inland_notify_detail_id', $l['rule_inland_notify_detail_id']);
                $lot = $lot->firstOrFail();

                $product = ProductImportDetail::query()->where('parent_id', $object->id);
                if ($object->is_import_direct) {
                    $product->where('product_import_request_detail_id', $lot->id);
                } else {
                    $product->where('lot_id', $lot->id);
                }
                $product = $product->firstOrFail();


                $product->price_buy = $l['price_buy'] ?? null;
                if ($object->type == ThisModel::MUA_HANG_NUOC_NGOAI_MOI || $object->type == ThisModel::MUA_HANG_TRONG_NUOC_MOI || $object->type == ThisModel::MUA_HANG_TRONG_NUOC_HDNT) {
                    $product->import_tax = $l['import_tax'];
                    $product->allocation = $l['allocation'] == 'true';
                    $product->expire_prepick_date = isset($l['expire_prepick_date']) ? $l['expire_prepick_date'] : null;
                } else if ($object->type == ThisModel::MUA_HANG_NUOC_NGOAI) {
                    $product->import_tax = $l['import_tax'];
                } else {
                    $product->import_tax = 0;
                }
				if ($object->type == ThisModel::NHAP_GUI) {
					$product->allocation = true;
                    $product->expire_prepick_date = $l['expire_prepick_date'];
				}
                if (!$object->price_setted) {
                    $product->supplier_price = $l['supplier_price'];
                }
                $import_qty = $lot->qty * $lot->unit_coefficient;
                if ($import_qty > 0) {
                    $product->inland_allocation = $l['inland_allocation'];
                    $product->contract_cost_allocation = $l['contract_cost_allocation'];
                    $product->inland_cost = $l['inland_cost'];
                    $product->total = $l['total'];
                    $product->import_price = $product->total / $import_qty;
                    $product->amount_after_vat = $l['amount_after_vat'];
                    $product->pick_up_cost = $l['pick_up_cost'];
                    $product->foreign_cost_not_tax = $l['foreign_cost_not_tax'];
                    $product->vat_percent = $l['vat_percent'] ?? null;
                    $product->vat_cost = $l['vat_cost'] ?? null;
                } else {
                    $product->inland_allocation = 0;
                    $product->contract_cost_allocation = 0;
                    $product->total = 0;
                    $product->import_price = 0;
                }
                $product->save();
                if (isset($l['customers'])) {
                    foreach ($l['customers'] as $c) {
                        $customer = new ProductImportDetailCustomer();
                        $customer->customer_id = $c['customer_id'];
                        $customer->customer_name = $c['customer_name'];
                        $customer->customer_code = $c['customer_code'];
                        $customer->parent_id = $product->id;
                        $customer->product_import_id = $object->id;
                        $customer->contract_detail2_id = $c['contract_detail2_id'] ?? null;
                        $customer->invoice_detail2_id = $c['invoice_detail2_id'] ?? null;
                        $customer->order_request2_id = $c['order_request2_id'] ?? null;
                        $customer->order_import_detail_id = $c['order_import_detail_id'] ?? null;
                        $customer->inland_buy_contract_new_detail_id = $c['inland_buy_contract_new_detail_id'] ?? null;
                        $customer->inland_order_request_new_id = $c['inland_order_request_new_id'] ?? null;
                        $customer->inland_product_arrived_new_detail_id = $c['inland_product_arrived_new_detail_id'] ?? null;
                        $customer->firm_warranty_confirm_item_id = $c['firm_warranty_confirm_item_id'] ?? null;
                        $customer->firm_warranty_confirm_product_id = $c['firm_warranty_confirm_product_id'] ?? null;
                        $customer->firm_warranty_request_id = $c['firm_warranty_request_id'] ?? null;
                        $customer->inland_contract_detail_id = $c['inland_contract_detail_id'] ?? null;
                        $customer->inland_order_request_id = $c['inland_order_request_id'] ?? null;
                        $customer->qty = $c['qty'];
                        $customer->order_qty = $c['order_qty'];
                        $customer->allocation = $c['allocation'];
                        $customer->expire_prepick_date = $c['expire_prepick_date'];
                        $customer->type = $c['type'] ?? 1;
                        $customer->product_id = $product->product_id;
                        $customer->unit_coefficient = $product->unit_coefficient;
                        $customer->save();
                    }
                }

                if (isset($l['acc_warehouses'])) {
                    ProductImportDetailAccounting::query()->where('product_import_detail_id', $product->id)->delete();
                    foreach ($l['acc_warehouses'] as $acc) {
                        if (isset($acc['qty']) && $acc['qty']) {
                            $w = new ProductImportDetailAccounting();
                            $w->product_import_detail_id = $product->id;
                            $w->product_import_id = $object->id;
                            $w->product_id = $product->product_id;
                            $w->accounting_warehouse_id = $acc['accounting_warehouse_id'];
                            $w->qty = $acc['qty'] ?? 0;
                            $w->import_qty = ($acc['qty'] ?? 0) * $product->unit_coefficient;
                            $w->import_price = $product->import_price ?? 0;
                            $w->account_debt = $acc['account_debt'] ?? '';
                            $w->save();
                        }
                    }
                }

            }

            $json->success = true;
            if($object->status == 1) {
                $object->updateWarehouse();
                $object->updateUnitCostPriceOfProducts();
                $json->message = "Số liệu đã được cập nhật";

                if ($object->need_allocation) {
                    if ($object->type == ThisModel::MUA_HANG_NUOC_NGOAI) {
                        $json->redirect = route("productAllocation.create", false)."?import_id=".$object->id;
                    }

                    else if ($object->type == ThisModel::NHAP_DIEU_CHUYEN_KHO_CHI_NHANH) {
                        $json->redirect = route("transferProductAllocation.create", false)."?import_id=".$object->id;
                    }
                    $json->message = "Số liệu đã được cập nhật. Hãy phân bổ hàng";
                }
                if ($object->type == ProductImport::MUA_HANG_NUOC_NGOAI_MOI) {
                    foreach ($object->products as $product) {
                        foreach ($product->customers as $customer) {
                            $order_request_detail2 = $customer->invoice_detail->order_request_detail2;
                            if ($order_request_detail2) {
                                $root_order_request_detail = $order_request_detail2->root_detail;
                                $root_order_request_detail->status = RootOrderRequestProductDetail::DA_HACH_TOAN;
                                $root_order_request_detail->save();
                            }
                        }

                    }
                }

                if ($object->status == ProductImport::MUA_HANG_TRONG_NUOC_TU_DO) {
                    foreach ($object->products as $product) {
                        foreach ($product->customers as $customer) {
                            $inland_order_request_new_detail = $customer->inland_contract_detail_new->inland_order_request_detail ?? null;
                            if ($inland_order_request_new_detail) {
                                $root_order_request_detail = $inland_order_request_new_detail->root_detail;
                                $root_order_request_detail->status = RootOrderRequestProductDetail::DA_HACH_TOAN;
                                $root_order_request_detail->save();
                            }
                        }
                    }
                }

                if ($object->type == ThisModel::NHAP_GHEP) {
                    $join_export_request = $parent->join_export_request;
                    $join_export_request->status = JoinExportRequest::HOAN_THANH;
                    $join_export_request->save();
                }

                // hạch toán bốc xếp
                if(isset($request->arrange_delivery) && $request->arrange_delivery['rent_type']) {
                    $arrangeDelivery = $request->arrange_delivery;
                    $total_cost = $arrangeDelivery['total_money'];

                    // nếu hình thức là thuê ngoài
                    if($arrangeDelivery['rent_type'] == 2) {
                        // hạch toán nợ
                    } else {
                        // nếu hình thức là công ty
                        $total_price_products = array_sum(array_column($lots, 'total'));

                        // lặp theo nhân viên (mỗi nhân viên lại có nhiều hàng - là tài khoản nợ)
                        foreach ($request->executors as $keyEx => $executor) {
                            $total_cost = 0;
                            foreach ($lots as $keyL => $lot) {
                                // hạch toán nợ
                                $cost = $executor['employee_price'] / ($total_price_products) * $lot['total'];
                                $total_cost += $cost;
                                AccountDetail::createDataSaveDept($accounts, $arrangeDelivery['account'],
                                    $cost, AccountDetail::TYPE_DEPT, [33481], [
                                        'group' => $keyEx + 1,
                                        Product::class => $lot['product_id']
                                    ]);
                            }

                            AccountDetail::createDataSaveDept($accounts, 33481,
                                $total_cost, AccountDetail::TYPE_HAS, [$arrangeDelivery['account']],
                                ['group' => $keyEx + 1,
                                    Work::class => $arrangeDelivery['work'],
                                    Employee::class => $executor['employee_id']
                                ]);

                        }
                        AccountDetail::saveAccountDetail($accounts, $object->id, ProductImport::class);
                    }
                }

            }

            if ($object->status == 3) {
                $json->message = "Phiếu đã được lưu. Bạn cần duyệt để số liệu được cập nhật";
            }
            if ($object->canCreateDept()) {
                $status = true;
                if ($object->type == ImportModel::BAN_TRA_LAI && $object->firm_contract_id) {
                    $firmContractProductImportService = new FirmContractProductImportService();
                    list($status, $data) = $firmContractProductImportService->getDataProductImportAccounting($object, $object->not_paying_bill);
                } elseif ($object->type == ImportModel::NHAP_BAN_MUON_TRA_LAI && $object->firm_contract_id) {
                    $firmContractBorrowSellImportService = new FirmContractBorrowSellImportService();
                    list($status, $data) = $firmContractBorrowSellImportService->getDataBorrowSellImportAccounting($object);
                } else {
                    list($status, $data) = $object->getDataCreateDept();
                }
                if (!$status) {
                    $json->success = false;
                    $json->message = $data;
                    return Response::json($json);
                }
                if (in_array($object->type, [ThisModel::NHAP_BAN_MUON_TRA_LAI, ThisModel::BAN_TRA_LAI])) {
                    $contractable_id = $object->contract_id;
                    $contractable_type = Contract::class;
                    if ($object->wr_service_contract_id) {
                        $wr_service_contract = $object->wr_service_contract;
                        if ($wr_service_contract->type == WrServiceContract::PL_BO_SUNG) {
                            $contractable_id = $wr_service_contract->parent_id;
                        } else {
                            $contractable_id = $object->wr_service_contract_id;
                        }
                        $contractable_type = WrServiceContract::class;
                    } elseif ($object->firm_contract_id) {
                        $firm_contract = $object->firm_contract;
                        if ($firm_contract->type == FirmContract::PL_BO_SUNG || $firm_contract->type == FirmContract::HDDA_PLBS) {
                            $contractable_id = $firm_contract->parent_contract_id;
                        } else {
                            $contractable_id = $object->firm_contract_id;
                        }
                        $contractable_type = FirmContract::class;
                    }
                    $billable_id = '';
                    $billable_type = '';
                    if ($object->is_import_direct) {
                        $product_import_request = $object->product_import_request;
                    } else {
                        $product_import_request = $object->warehouse_import->warehouse_import_request->product_import_request;
                    }
                    if ($object->type == ThisModel::BAN_TRA_LAI) {
                        $product_export_request = $product_import_request->product_export_request ?? null;
                        if ($product_export_request) {
                            if ($product_export_request->is_export_direct) {
                                $product_export = ProductExport::query()->where('product_export_request_id', $product_export_request->id)->first();
                            } else {
                                $warehouseExportRequest = WarehouseExportRequest::query()->where('product_export_request_id', $product_export_request->id)->first();
                                $warehouseExport = WarehouseExport::query()->where('warehouse_export_request_id', $warehouseExportRequest->id)->latest()->first();
                                $product_export = ProductExport::query()->where('warehouse_export_id', $warehouseExport->id)->first();
                            }
                            $billable_id = $product_export->id;
                            $billable_type = ProductExport::class;
                        }
                    } else {
                        $borrow_sell_request = $product_import_request->borrow_sell_request ?? null;
                        if ($borrow_sell_request) {
                            $borrow_sell = BorrowSell::query()->where('borrow_sell_request_id', $borrow_sell_request->id)->first();
                            $billable_id = $borrow_sell->id;
                            $billable_type = BorrowSell::class;
                        }
                    }
                    list($status, $message) = AccountDetail::saveAccountDetail($data, $object->id, ThisModel::class, $contractable_id, $contractable_type, $billable_id, $billable_type);
                } else if ($object->type == ThisModel::MUA_HANG_NUOC_NGOAI_MOI) {
                    $product_import_request = $object->product_import_request;
                    $order_import_request = $product_import_request->order_import_request;
                    list($status, $message) = AccountDetail::saveAccountDetail($data, $object->id, ThisModel::class, $order_import_request->buy_contract2_id, BuyContract2::class);
                } else if ($object->type == ThisModel::MUA_HANG_TRONG_NUOC || $object->type == ThisModel::MUA_HANG_TRONG_NUOC_TU_DO || $object->type == ThisModel::NHAP_HANG_ZITEC) {
                    if($object->warehouse_import_id) {
                        $product_import_request = $object->warehouse_import->warehouse_import_request->product_import_request;
                    } else if($object->product_import_request_id) {
                        $product_import_request = $object->product_import_request;
                    }

                    if($product_import_request->product_arrived_notify) {
                        $product_arrived_notify = $product_import_request->product_arrived_notify;
                        list($status, $message) = AccountDetail::saveAccountDetail($data, $object->id, ThisModel::class, $product_arrived_notify->inland_buy_contract_id, InlandBuyContract::class);
                    } else if($product_import_request->inland_product_arrived_new) {
                        $product_arrived_notify = $product_import_request->inland_product_arrived_new;
                        list($status, $message) = AccountDetail::saveAccountDetail($data, $object->id, ThisModel::class, $product_arrived_notify->inland_buy_contract_new_id, InlandBuyContractNew::class);
                    } else if ($product_import_request->ztec_manufacture_requirement) {
                        $design_requirement = $product_import_request->ztec_manufacture_requirement->design_requirement;
                        list($status, $message) = AccountDetail::saveAccountDetail($data, $object->id, ThisModel::class, $design_requirement->zt_principle_order_id, FirmContract::class);
                    }

                } else {
                    list($status, $message) = AccountDetail::saveAccountDetail($data, $object->id, ThisModel::class);
                }



                if (!$status) {
                    $json->success = false;
                    $json->message = $message;
                    return Response::json($json);
                }
            }

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function print($id) {
        $object = ThisModel::where('id', $id)->firstOrFail();
        if (!$object->canView($object)) return view('not_found');
        $template = ReportTemplate::where('id', ReportTemplate::PHIEU_NHAP_HANG)->firstOrFail();
        $template = fillReport($template->template, $object->print_data);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    private function validateAllocation($costs, $products) {
        $sum_costs = 0;
        $sum_allocation = 0;
        if ($costs) {
            foreach($costs as $cost) {
                $sum_costs += $cost['value_before_vat'];
            }
        }
        foreach($products as $product) {
            $sum_allocation += $product['inland_allocation'];
        }
        Log::info(round($sum_costs));
        Log::info(round($sum_allocation));
        return round($sum_costs) == round($sum_allocation);
    }

    public function checkInventory($products, $warehouse_id) {
        foreach($products as $p) {
            if (Product::checkInventory($p['product_id'], $warehouse_id)) return Product::find($p['product_id']);
        }
        return false;
    }

    public function validateAccountingWarehouse ($products) {
        $status = true;
        foreach ($products as $item) {
            $acc_qty = 0;
            foreach ($item['acc_warehouses'] as $warehouse) {
                $acc_qty += $warehouse['qty'] ?? 0;
            }
            if ($item['qty'] != $acc_qty) {
                $status = false;
                break;
            }
        }
        return $status;

    }
}
