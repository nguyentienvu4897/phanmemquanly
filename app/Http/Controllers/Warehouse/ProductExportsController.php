<?php

namespace App\Http\Controllers\Warehouse;

use App\Contract;
use App\Employee;
use App\Helpers\CmcS3Helper;
use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Jobs\DebtRemindersJob;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\CostDebt;
use App\Model\Accounting\Work;
use App\Model\Common\Notification;
use App\Model\Common\ReportTemplate;
use App\Model\Customers\WrServiceContract;
use App\Model\Order\InlandBuyContract;
use App\Model\Order\InlandBuyContract2;
use App\Model\Order\InlandBuyContractNew;
use App\Model\Sale\Customer;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\RuleContract;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\Supplier;
use App\Model\Warehouse\AccountingWarehouse;
use App\Model\Warehouse\ArrangeGood;
use App\Model\Warehouse\ExportModel;
use App\Model\Warehouse\ImportModel;
use App\Model\Warehouse\JoinExportRequest;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductExport as ThisModel;
use App\Model\Warehouse\ProductExportDetail;
use App\Model\Warehouse\ProductExportDetailAccounting;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\ProductExportRequestDetail;
use App\Model\Warehouse\ProductImportDirectDetail;
use App\Model\Warehouse\ProductImportExportArrangeDelivery;
use App\Model\Warehouse\ProductImportExportArrangeDeliveryExecutor;
use App\Model\Warehouse\ProductImportRequest;
use App\Model\Warehouse\Warehouse;
use App\Model\Warehouse\WarehouseExport;
use App\Model\Warehouse\WarehouseExportLot;
use App\Model\Warehouse\WarehouseImportExportArrangeDelivery;
use App\Product;
use App\Services\Sale\Firm\Contract\FirmContractProductExportService;
use App\Services\Sale\SupportAccountingService;
use Auth;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use Response;
use stdClass;
use Validator;
use Yajra\DataTables\DataTables;

class ProductExportsController extends Controller
{
    use ResponseTrait;
    protected $view = 'warehouse.product_exports';

    // Tạo phiếu xuất hàng
    public function create(Request $request) {
        $employee = auth()->user();

        // check chưa hoàn thành phiếu hoàn thiện hồ sơ
        if($employee->checkOverdueDeadline()) {
            $message = array(
                "message" => "Có phiếu thông báo hoàn thiện hồ sơ chưa hoàn thành !",
                "alert-type" => "warning"
            );
            return redirect()->route('quotationIndex')->with($message);
        }

        $employees = Employee::getAll();
        $account_s = Account::getAccountsForSelect();
        $accounts = Account::all();
        $arrangeDeliveries = ArrangeGood::where('company_id', auth()->user()->info->company_id)->get();
        $supplies = Supplier::getForSelect();
        return view($this->view.'.create', compact(['employees', 'accounts', 'account_s', 'arrangeDeliveries', 'supplies']));
    }

    public function index(Request $request) {

        $type = $request->type ?? 'index';
        return view($this->view.'.index', compact(['type']));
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
                return '<a href="'.route('productExport.show', $object->id).'">'.$object->code.'</a>';
            })
            ->editColumn('warehouse_export', function ($object) {
                if (!$object->warehouse_export) return '';
                return '<a href="'.route('warehouseExport.show', $object->warehouse_export_id).'">'.$object->warehouse_export->code.'</a>';
            })
            ->editColumn('contract', function ($object) {
                return $object->contract_link;
            })
            ->editColumn('customer', function ($object) {
                return $object->customer ? $object->customer->code.' - '.$object->customer->fullname : '';
            })
            ->editColumn('requester', function ($object) {
                if ($object->is_export_direct) {
                    if ($object->type != ThisModel::XUAT_GHEP) {
                        return $object->product_export_request->employee_create->fullname;
                    } else {
                        return $object->join_export_request->employee_create->fullname;
                    }
                }
                if ($object->warehouse_export) {
                    return $object->warehouse_export->warehouse_export_request->employee_create->fullname;
                }
            })
            ->editColumn('product_export_requester', function ($object) {
                if ($object->product_export_request) return $object->product_export_request->employee_create->info->department->code.' - '.$object->product_export_request->employee_create->fullname;
                if ($object->join_export_request) return $object->join_export_request->employee_create->info->department->code.' - '.$object->join_export_request->employee_create->fullname;
                if ($object->split_export_request) return $object->split_export_request->employee_create->info->department->code.' - '.$object->split_export_request->employee_create->fullname;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y H:i");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('status', function ($object) {
                if ($object->status == 1) {
                    $result = '<span class="bg-success status-span">Đã hoàn thành</span>';
                    return $result;
                } else if ($object->status == 3) {
                    return '<span class="bg-danger status-span">Đang tạo</span>';
                } else if ($object->status == 12) {
                    return '<span class="bg-danger status-span">Đang quyết toán</span>';
                } else if ($object->status == 13) {
                    return '<span class="bg-success status-span">Đã quyết toán</span>';
                }
            })
            ->editColumn('sum_amount_after_extra_after_vat', function ($object) {
                return number_format($object->sum_amount_after_extra_after_vat);
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) {
                    $result = $result.' <a href="'.route('productExport.edit', $object->id).'" class="dropdown-item" title="Sửa phiếu"><i class="fa fa-angle-right"></i> Sửa phiếu</a>';
                }
                $result = $result.' <a href="'.route('productExport.print', $object->id).'" class="dropdown-item" title="In phiếu"><i class="fa fa-angle-right"></i> In phiếu</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'warehouse_export', 'status', 'action', 'contract'])
            ->addIndexColumn()
            ->make(true);
    }

    public function edit(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
//        if (!$object->canEdit()) return view('not_found');
        $data = ThisModel::getDataForEdit($id);
        $contract = $object->contract;
        $data_approve = null;

        if ($contract && $contract->type == Contract::HOP_DONG_NGUYEN_TAC) {
            $products = $object->products->map(function ($product) {
                $product->qty = $product->lot->qty;
                return $product;
            });
            $data_approve = SupportAccountingService::getAccountingInfo($contract, RuleContract::class, $products);
        }

        $employees = Employee::getAll();
        $account_s = Account::getAccountsForSelect();
        $accounts = Account::all();
        $arrangeDeliveries = ArrangeGood::where('company_id', auth()->user()->info->company_id)->get();
        $supplies = Supplier::getForSelect();
        return view($this->view.'.edit', compact(['data', 'object', 'data_approve', 'employees', 'accounts','account_s', 'arrangeDeliveries', 'supplies']));
    }

    public function show(Request $request, $id) {
        // try{
            $object = ThisModel::findOrFail($id);
            if (!$object->canView()) return view('not_found');
            $data = ThisModel::getDataForShow($id);
            $employees = Employee::getAll();
            $account_s = Account::getAccountsForSelect();
            $accounts = Account::all();
            $arrangeDeliveries = ArrangeGood::where('company_id', auth()->user()->info->company_id)->get();
            $supplies = Supplier::getForSelect();
            return view($this->view.'.show', compact(['data', 'object', 'employees', 'accounts','account_s', 'arrangeDeliveries', 'supplies']));
        // }catch (\Exception $exception) {
        //     dd($exception->getMessage());
        // }

    }

    public function getDataForShow(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        $json->success = true;
        $json->data = ThisModel::getDataForShow($id);
        return Response::json($json);
    }

    public function store(Request $request) {
        $json = new stdClass();
        $rule = [
            'status' => 'required|in:1,3',
            'note' => 'nullable|max:255',
            'lots' => 'required|array|min:1',
            'lots.*.product_id' => 'required|exists:products,id',
            'lots.*.export_from_stock' => 'required|numeric|min:0|max:999999',
            'lots.*.export_from_prepick' => 'required|numeric|min:0|max:999999',

            'tabs' => 'nullable|array|min:1',
            'tabs.*.firm_contract_tab_id' => 'required|exists:firm_contract_tabs,id',
            'tabs.*.products' => 'required|array|min:1',
            'tabs.*.products.*.qty' => 'required|numeric|min:0|max:999999',
            'tabs.*.products.*.product_id' => 'required',
            'tabs.*.products.*.unit_id' => 'required',


        ];
        if ($request->type == 18) {
            $rule = array_merge($rule, [
                'account_debt' => 'required',
                'account_has' =>'required',
            ]);
        }

        if ($request->type == 18 && (substr($request->account_debt, 0, 3) == 642 || substr($request->account_has, 0, 3) == 642)) {
            $rule = array_merge($rule, [
                'cost_debt_id' => 'required',
            ]);
        }

        if ($request->type == 18 && (substr($request->account_debt, 0, 3) == 154 || substr($request->account_has, 0, 3) == 154)) {
            $rule = array_merge($rule, [
                'work' => 'required',
            ]);
        }
        if ($request->type == 9 || $request->type == 10) {
            $invalid = false;
            if (substr($request->account_debt, 0, 3) == 154) {
                $invalid = true;
            }
            foreach ($request->lots as $lot) {
                foreach ($lot['acc_warehouses'] as $acc){
                    if (substr($acc['account_has'], 0, 3) == 154) {
                        $invalid = true;
                    }
                }
            }
            if ($invalid) {
                $rule = array_merge($rule, [
                    'work' => 'required',
                ]);
            }
        }

        if ($request->type == 9) {
            if ($request->is_export_direct) {
                $rule = array_merge($rule, [
                    'join_export_request_id' => 'required|exists:join_export_requests,id'
                ]);
            }
        }

        if ($request->warehouse_export_id) {
            $parent = WarehouseExport::where('id', $request->warehouse_export_id)->firstOrFail();
            $existsArrange = WarehouseImportExportArrangeDelivery::query()
                ->where('type', 2)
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

        if (@$request->arrange_delivery && substr($request->arrange_delivery['account'], 0, 3) == 642) {
            $rule = array_merge($rule, [
                'arrange_delivery.cost_debt' => 'required',
            ]);
        }

        if (@$request->arrange_delivery && substr($request->arrange_delivery['account'], 0, 3) == 154) {
            $rule = array_merge($rule, [
                'arrange_delivery.work' => 'required',
            ]);
        }

        if (@$request->arrange_delivery && $request->arrange_delivery['rent_type'] == 1) {
            $rule = array_merge($rule, [
                'executors' => 'required|array|min:1',
            ]);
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

        if (@$request->arrange_delivery && $request->arrange_delivery['rent_type'] == 2) {
            $rule = array_merge($rule, [
                'arrange_delivery.supplier_id' => 'required',
            ]);
        }

        foreach ($request->lots as $key => $lot) {
            if ($lot['qty'] > 0) {
                $rule = array_merge($rule, [
                    'lots.'.$key.'.acc_warehouses' => 'required|array',
                    'lots.'.$key.'.acc_warehouses.*.accounting_warehouse_id' => 'required|exists:accounting_warehouses,id',
                    'lots.'.$key.'.acc_warehouses.*.qty' => 'required|numeric|min:0|max:999999999',
                    'lots.'.$key.'.acc_warehouses.*.export_from_stock' => 'required|numeric|min:0|max:999999',
                    'lots.'.$key.'.acc_warehouses.*.export_from_prepick' => 'required|numeric|min:0|max:999999',
                    'lots.'.$key.'.acc_warehouses.*.export_from_hold' => 'required|numeric|min:0|max:999999',
                ]);
            }
        }

        if (!$request->is_export_direct) {
            $rule = array_merge($rule, [
                'warehouse_export_id' => 'required|exists:warehouse_exports,id'
            ]);
        } else {
            if ($request->type == ThisModel::XUAT_GHEP) {
                $rule = array_merge($rule, [
                    'join_export_request_id' => 'required|exists:join_export_requests,id'
                ]);
            } else {
                $rule = array_merge($rule, [
                    'product_export_request_id' => 'required|exists:product_export_requests,id'
                ]);
            }
        }
        if ($request->product_export_request_id) {
            $parent = ProductExportRequest::where('id', $request->product_export_request_id)->firstOrFail();
        }
        if ($request->type != ThisModel::XUAT_GHEP) {
            if ($parent->type == ThisModel::XUAT_DIEU_CHUYEN_KHO_CHI_NHANH) {
                $rule = array_merge($rule, [
                    'branch_transfer_coefficient' => 'required|numeric|min:0|not_in:0|max:999'
                ]);
            }
        }


        $translate =
            [
                'branch_transfer_coefficient.required' => 'Bắt buộc phải nhập',
                'warehouse_export_id.required' => 'Bắt buộc phải chọn',
                'note.max' => 'Không được vượt quá 255 ký tự',
                'executors.boolean' => 'Tổng số tiền chia cho các nhân viên phải bằng tổng số tiền bốc xếp'
            ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo thất bại!', $validate->errors());
        }

        DB::beginTransaction();

        if ($request->warehouse_export_id) {
            $parent = WarehouseExport::where('id', $request->warehouse_export_id)->firstOrFail();
            if (!$parent->canApprove()) {
                return $this->responseErrors('Không đủ quyền!');
            }
        } else if ($request->product_export_request_id) {
            $parent = ProductExportRequest::where('id', $request->product_export_request_id)->firstOrFail();
            if (!$parent->canProductExport()) {
                return $this->responseErrors('Không đủ quyền!');
            }
        } else if ($request->join_export_request_id) {
            $parent = JoinExportRequest::where('id', $request->join_export_request_id)->firstOrFail();
            if (!$parent->canApprove()) {
                return $this->responseErrors('Không đủ quyền!');
            }
        }


        list($status, $message) = $this->validateAccountingWarehouse($request->lots, $parent);
        if (!$status) {
            return $this->responseErrors($message);
        }

        if ($parent->warehouse_id) {
            $inventory = $this->checkInventory($request->lots, $parent->warehouse_id);
            if ($inventory) {
                $message = "Hàng ".$inventory->name." đang kiểm kho!";
                return $this->responseErrors($message);
            }
        }

        $config_overdue_date_export_direct = auth()->user()->info->company->overdue_date_export_direct;
        if (isset($config_overdue_date_export_direct) && $config_overdue_date_export_direct >= 0 && !$request->is_export_direct) {
            $has_product_export_direct = (new ProductImportDirectDetail())->checkHasProductExportDirect();
            if ($has_product_export_direct) {
                return $this->responseErrors("Đang có hàng xuất nhập thẳng quá hạn, cần xuất hàng nhập thẳng!");
            }
        }
        try {
            $object = new ThisModel();
            $object->code = randomString(20);
            $object->type = $request->type;
            $object->contract_id = $parent->contract_id;
            $object->service_contract_id = $parent->service_contract_id;
            $object->wr_service_contract_id = $parent->wr_service_contract_id;
            $object->project_contract_id = $parent->project_contract_id;
            $object->firm_contract_id = $parent->firm_contract_id;
            $object->firm_contract_tab_id = $parent->firm_contract_tab_id;
            $object->warehouse_export_id = $request->warehouse_export_id;
            $object->warehouse_export_request_id = $parent->warehouse_export_request_id;
            $object->department = Auth::user()->info->department->name;
            $object->employee_phone = Auth::user()->info->telephone;
            $object->employee_email = Auth::user()->info->email;
            $object->warehouse_id = $parent->warehouse_id;
            $object->import_warehouse_id = $parent->import_warehouse_id;
            $object->note = $request->note;
            $object->status = $request->status;
            $object->vat_percent = $request->vat_percent;
            $object->vat_cost_allocated = $request->vat_cost_allocated;
            $object->sum_amount = $request->sum_amount;
            $object->sum_amount_allocated = $request->sum_amount_allocated;
            $object->sum_amount_allocated_after_vat = $request->sum_amount_allocated_after_vat;
            $object->vat_percent_inland_cost = $request->vat_percent_inland_cost;
            $object->sum_inland_cost_before_vat = $request->sum_inland_cost_before_vat;
            $object->sum_inland_cost_after_vat = $request->sum_inland_cost_after_vat;
            $object->vat_inland_cost = $request->vat_inland_cost;
            $object->sum_amount_after_extra = $request->sum_amount_after_extra;
            $object->sum_amount_after_extra_vat = $request->sum_amount_after_extra_vat;
            $object->sum_amount_after_extra_after_vat = $request->sum_amount_after_extra_after_vat;
            $object->is_export_direct = $parent->is_export_direct ?? 0;

            if ($object->type == ThisModel::XUAT_GHEP) {
                if ($object->is_export_direct) {
                    $object->join_export_request_id = $request->join_export_request_id;
                } else {
                    $object->join_export_request_id = $parent->warehouse_export_request->join_export_request_id;
                }
            }
            else if ($object->type == ThisModel::XUAT_TACH) $object->split_export_request_id = $parent->warehouse_export_request->split_export_request_id;
            else $object->product_export_request_id = $parent->warehouse_export_request ? $parent->warehouse_export_request->product_export_request_id : $request->product_export_request_id;
            if ($request->status == 1) $object->approved_time = Carbon::now();

            $object->customer_id = $parent->customer_id;
            $object->customer_type = $parent->customer_type;
            $object->customer_name = $parent->customer_name;
            $object->customer_address = $parent->customer_address;
            $object->customer_mobile = $parent->customer_mobile;
            $object->customer_contact_phone = $parent->customer_contact_phone;
            $object->delivery_place = $parent->delivery_place;
            $object->gara_name = $parent->gara_name;
            $object->customer_contact_name = $parent->customer_contact_name;
            $object->contact_address = $parent->contact_address;
            $object->account_debt = $request->account_debt;
            $object->account_has = $request->account_has;
            $object->cost_debt_id = $request->cost_debt_id;
            $object->work = $request->work;
            $object->accounting_date = Carbon::now()->format('Y-m-d');

            if ($object->has_delivery) {
                $object->transition_type = $parent->transition_type;
                $object->total_km_expected = $parent->total_km_expected;
                $object->total_km_actual = $parent->total_km_actual;
                $object->payer_employee_id = $object->product_export_request->created_by;
                $object->payer_company_id = $object->product_export_request->employee_create->info->company_id;
                $total_cost_transition = 0;
                $delivery_tax = 0;
                $payer_employee_amount = 0;
                $payer_company_amount = 0;
                $contract = null;
                $remain = 0;
                if ($object->contract) $contract = $object->contract;
                else if ($object->service_contract) $contract = $object->service_contract;
                if ($contract && $contract->delivery_cost > 0) $remain = $contract->delivery_cost - $contract->payed_delivery_cost;
                if ($remain < 0) $remain = 0;
                foreach($parent->trips as $t) {
                    $t->payer_employee_id = $object->payer_employee_id;
                    $t->payer_company_id = $object->payer_company_id;
                    if ($remain >= $t->total_cost_transition) {
                        $t->payer_company_amount = $t->total_cost_transition;
                        $t->payer_employee_amount = 0;
                    } else {
                        $t->payer_company_amount = $remain;
                        $t->payer_employee_amount = $t->total_cost_transition - $remain;
                    }
                    $t->save();
                    $remain -= $t->payer_company_amount;
                    if ($remain < 0) $remain = 0;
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
            $object->total_packages = $parent->total_packages;
            $object->loading_cost = $parent->loading_cost;
            $object->loading_note = $parent->loading_note;

            if ($object->type == ThisModel::XUAT_DIEU_CHUYEN_KHO_CHI_NHANH) {
                $object->branch_transfer_coefficient = $request->branch_transfer_coefficient;
            }

            // $parent = WarehouseExport::where('id', $request->warehouse_export_id)->firstOrFail();
            $attachments = [];
            if ($parent->attachments) {
                $attachments = [$parent->attachments];
            }

            $s3Client = new CmcS3Helper();
            if ($request->attachments) {
                $attachments = [$parent->attachments];
                foreach($request->file('attachments') as $index => $file) {
                    $result = $s3Client->putFile($file, 'warehouse_exports');
                    if ($result) array_push($attachments, $result);
                }
            }

            if ($attachments) {
                $object->attachments = join(', ', $attachments);
            }

            $object->save();

            $object->generateCode();

            if(@$request->arrange_delivery && $request->arrange_delivery['rent_type']) {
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
                $product_arrange_delivery->request_id = $object->product_export_request_id;
                $product_arrange_delivery->type = ProductImportExportArrangeDelivery::TYPES[2]['type'];
                $product_arrange_delivery->type_name = ProductImportExportArrangeDelivery::TYPES[2]['type_name'];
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

            foreach($request->lots as $l) {
                $product = new ProductExportDetail();
                if (!$object->is_export_direct) {
                    $lot = WarehouseExportLot::where('parent_id', $parent->id)
                        ->where('product_id', $l['product_id'])
                        ->where('unit_id', $l['unit_id'])
                        ->where('detail_type', $l['detail_type'] ?? 1)
                        ->where('service_contract_item_product_id', setDefault($l, 'service_contract_item_product_id'))
                        ->where('wr_service_contract_item_id', setDefault($l, 'wr_service_contract_item_id'))
                        ->where('project_contract_tab_product_id', setDefault($l, 'project_contract_tab_product_id'))
                        ->where('firm_contract_tab_product_id', setDefault($l, 'firm_contract_tab_product_id'))
                        ->where('order_import_detail_id', setDefault($l, 'order_import_detail_id'))
                        ->where('inland_notify_detail_id', setDefault($l, 'inland_notify_detail_id'))
                        ->where('rule_inland_notify_detail_id', setDefault($l, 'rule_inland_notify_detail_id'))
                        ->firstOrFail();
                } else {
                    if ($object->type != ThisModel::XUAT_GHEP) {
                        $lot = ProductExportRequestDetail::query()->with(['product'])
                        ->where('id', $l['product_export_request_detail_id'])->first();
                    }
                }
                $product->parent_id = $object->id;
                $product->product_id = $l['product_id'];
                $product->lot_id = !$object->is_export_direct ? $lot->id : null;
                $product->unit_id = $l['unit_id'];
                $product->export_from_prepick = $l['export_from_prepick'];
                $product->export_from_hold = $l['export_from_hold'];
                $product->export_from_stock = $l['export_from_stock'];
                $product->product_export_request_detail_id = setDefault($l, 'product_export_request_detail_id');

                if ($object->type == ThisModel::XUAT_GHEP || $object->type == ThisModel::XUAT_TACH) {
                    $product->price = Product::getPriceByUnitAndType($product->product_id, $product->unit_id, 1)->price;
                    $productObj = Product::query()->find($product->product_id);
                    $product->detail_type = 1;
                    $product->unit_coefficient = 1;
                    $product->base_unit_id = $productObj->base_unit->id;
                    $product->base_unit_name = $productObj->base_unit->name;
                    $product->inland_cost = $l['inland_cost'] ?? 0;
                    $product->total_inland_cost = $l['total_inland_cost'] ?? 0;
                    $product->qty = $l['qty'];
                    $product->request_qty = $l['request_qty'];
                    $product->export_qty = $l['qty'];
                    $product->vat_percent = @$l['vat_percent'] ?? null;
                } else {
                    $request_product = ProductExportRequestDetail::where('parent_id', $object->product_export_request_id)
                        ->where('product_id', $l['product_id'])
                        ->where('unit_id', $l['unit_id'])
                        ->where('detail_type', $l['detail_type'] ?? 1)
                        ->where('service_contract_item_product_id', setDefault($l, 'service_contract_item_product_id'))
                        ->where('wr_service_contract_item_id', setDefault($l, 'wr_service_contract_item_id'))
                        ->where('project_contract_tab_product_id', setDefault($l, 'project_contract_tab_product_id'))
                        ->where('firm_contract_tab_product_id', setDefault($l, 'firm_contract_tab_product_id'))
                        ->where('order_import_detail_id', setDefault($l, 'order_import_detail_id'))
                        ->where('inland_notify_detail_id', setDefault($l, 'inland_notify_detail_id'))
                        ->where('rule_inland_notify_detail_id', setDefault($l, 'rule_inland_notify_detail_id'))
                        ->first();

                    $product->price = $request_product ? $request_product->price : 0;
                    $product->extra_price = $request_product ? $request_product->extra_price : 0;
                    $product->allocated_price = $request_product ? $request_product->allocated_price : 0;
                    $product->rebate_price = $request_product ? $request_product->rebate_price : 0;

                    $product->detail_type = $lot->detail_type ?? 1;
                    $product->service_contract_item_product_id = $lot->service_contract_item_product_id;
                    $product->wr_service_contract_item_id = $lot->wr_service_contract_item_id;
                    $product->project_contract_tab_product_id = $lot->project_contract_tab_product_id;
                    $product->firm_contract_tab_product_id = $lot->firm_contract_tab_product_id;
                    $product->order_import_detail_id = $lot->order_import_detail_id;
                    $product->rule_inland_notify_detail_id = $lot->rule_inland_notify_detail_id;
                    $product->inland_notify_detail_id = $lot->inland_notify_detail_id;
                    $product->unit_coefficient = $lot->unit_coefficient;
                    $product->base_unit_id = $lot->product->base_unit->id;
                    $product->base_unit_name = $lot->product->base_unit->name;
                    $product->inland_cost = $l['inland_cost'] ?? 0;
                    $product->total_inland_cost = $l['total_inland_cost'] ?? 0;
                    $product->qty = $l['qty'];
                    $product->request_qty = $l['request_qty'];
                    $product->export_qty = $l['qty'] * $lot->unit_coefficient;
                    $product->vat_percent = @$l['vat_percent'] ?? null;
                }


                $product->save();
                if (isset($l['acc_warehouses']) && $l['qty'] > 0) {
                    foreach ($l['acc_warehouses'] as $acc) {
                        $w = new ProductExportDetailAccounting();
                        $w->product_export_detail_id = $product->id;
                        $w->product_export_id = $object->id;
                        $w->product_id = $product->product_id;
                        $w->accounting_warehouse_id = $acc['accounting_warehouse_id'];
                        $w->export_from_prepick = $acc['export_from_prepick'];
                        $w->export_from_hold = $acc['export_from_hold'];
                        $w->export_from_stock = $acc['export_from_stock'];
                        $w->qty = $acc['qty'] ?? 0;
                        $w->export_qty = ($acc['qty'] ?? 0) * $product->unit_coefficient ?? 1;
                        $w->account_has = $acc['account_has'] ?? '';
                        $w->save();
                    }
                }
            }
            if ($request->tabs) {
                $object->syncTabs($request->tabs);
            }

            $json->success = true;
            $parent->approve();

            if($object->status == 1) {
                $object->updateWarehouse();
                $json->message = "Số liệu đã được cập nhật";

                // lưu thông tin hạch toán cho hợp đồng nguyên tắc
                $contract = $object->contract;
                $contract_id = '';
                $contract_type = '';
                if ($object->type == ExportModel::XUAT_TRA_NCC) {
                    $product_import_request = $object->product_export_request->product_import_request;
                    if ($product_import_request->type == ImportModel::MUA_HANG_TRONG_NUOC) { // mua hàng ngoài
                        $contract_id = $product_import_request->product_arrived_notify->inland_buy_contract_id;
                        $contract_type = InlandBuyContract::class;
                    }
                    if ($product_import_request->type == ImportModel::MUA_HANG_TRONG_NUOC_TU_DO) { // mua hàng trong nước
                        $contract_id = $product_import_request->inland_product_arrived_new->inland_buy_contract_new_id;
                        $contract_type = InlandBuyContractNew::class;
                    }
                } elseif ($object->type == ExportModel::XUAT_BAN_HD_HANG || $object->type == ExportModel::XUAT_KM_HD_HANG) {
                    $contract_id = $object->firm_contract_id ?: null;
                    $contract_type = FirmContract::class;
                } else if ($object->type == ExportModel::XUAT_BAO_HANH || $object->type == ExportModel::XUAT_BD_SC) {
                    $contract_id = $object->wr_service_contract_id ?: null;
                    $contract_type = WrServiceContract::class;
                }

                if ($contract_type === FirmContract::class) {
                    list($status, $data) = (new FirmContractProductExportService())->getDataProductExportAccounting($object);
                    // nếu là PLBS của hd hãng thì lưu hạch toán về hợp đồng gốc
                    $firm_contract = $object->firm_contract;
                    if ($firm_contract->type == FirmContract::PL_BO_SUNG || $firm_contract->type == FirmContract::HDDA_PLBS) {
                        $contract_id = $firm_contract->parent_contract_id;
                        $firm_contract = $firm_contract->parent_contract;
                    }
                    $firm_contract->updateHandoverDate();
                } else {
                    $wr_service_contract = $object->wr_service_contract;
                    if ($wr_service_contract) {
                        if ($wr_service_contract->type == WrServiceContract::PL_BO_SUNG) {
                            $contract_id = $wr_service_contract->parent_id;
                            $wr_service_contract = $wr_service_contract->parent;
                        }
                        $wr_service_contract->updateHandoverDate();
                    }

                    list($status, $data) = $object->getDataCreateDept();
                }
                if (!$status) {
                    $json->success = false;
                    $json->message = $data;
                    return Response::json($json);
                }

                // lưu chi tiết tài khoản
                list($status, $message) = AccountDetail::saveAccountDetail($data, $object->id, ProductExport::class, $contract_id, $contract_type);
                if (!$status) {
                    $json->success = false;
                    $json->message = $message;
                    return Response::json($json);
                }
                // check số lượng hàng đã xuất, so sánh với các đợt giao hàng và tạo nhắc nợ
                DebtRemindersJob::dispatch($object);

                // hạch toán bốc xếp
                if(@$request->arrange_delivery && $request->arrange_delivery['rent_type']) {
                    $group = 0;

                    $accountDetailLatest = AccountDetail::query()->where([
                        'invoiceable_type' => ProductExport::class,
                        'invoiceable_id' => $object->id,
                    ])->latest('group')->first();

                    if($accountDetailLatest) {
                        $group = $accountDetailLatest->group;
                    }

                    $arrangeDelivery = $request->arrange_delivery;
                    $total_cost = $arrangeDelivery['total_money'];

                    // nếu hình thức là thuê ngoài
                    if($arrangeDelivery['rent_type'] == 2) {

                        // hạch toán nợ
                        AccountDetail::createDataSaveDept($accounts, $arrangeDelivery['account'],
                            $arrangeDelivery['total_money'], AccountDetail::TYPE_DEPT, [3311], [
                                'group' => $group + 1,
                                CostDebt::class => $arrangeDelivery['cost_debt'],
                                Work::class => $arrangeDelivery['work'],
                            ]);


                        if($arrangeDelivery['vat']) {
                            $total_cost += $arrangeDelivery['total_money'] * $arrangeDelivery['vat'] / 100;
                            AccountDetail::createDataSaveDept($accounts, 1331,
                                $arrangeDelivery['total_money'] * $arrangeDelivery['vat'] / 100, AccountDetail::TYPE_DEPT, [3311], [
                                    'group' => $group + 1,
                                ]);
                            AccountDetail::createDataSaveDept($accounts, 3311,
                                $total_cost, AccountDetail::TYPE_HAS, [ $arrangeDelivery['account'], 1311],
                                ['group' => $group + 1,
                                    Supplier::class => $arrangeDelivery['supplier_id']
                                ]);
                        } else {
                            AccountDetail::createDataSaveDept($accounts, 3311, $total_cost,
                                AccountDetail::TYPE_HAS, [ $arrangeDelivery['account']],
                                ['group' => $group + 1,
                                    Supplier::class => $arrangeDelivery['supplier_id']
                                ]);
                        }
                        AccountDetail::saveAccountDetail($accounts, $object->id, ProductExport::class, $object->warehouse_export_id, WarehouseExport::class);
                    } else {
                        // nếu hình thức là công ty
                        // hạch toán nợ
                        AccountDetail::createDataSaveDept($accounts, $arrangeDelivery['account'],
                            $arrangeDelivery['total_money'], AccountDetail::TYPE_DEPT, [33481], [
                                'group' => $group + 1,
                                CostDebt::class => $arrangeDelivery['cost_debt'],
                                Work::class => $arrangeDelivery['work'],
                            ]);

                        foreach ($request->executors as $executor) {
                            AccountDetail::createDataSaveDept($accounts, 33481,
                                $executor['employee_price'], AccountDetail::TYPE_HAS, [$arrangeDelivery['account']],
                                ['group' => $group + 1,
                                    Work::class => $arrangeDelivery['work'],
                                    Employee::class => $executor['employee_id']
                                ]);
                        }

                        AccountDetail::saveAccountDetail($accounts, $object->id, ProductExport::class, $object->warehouse_export_id, WarehouseExport::class);
                    }
                }

            }

            if ($object->status == 3) {
                $json->message = "Phiếu đã được lưu. Bạn cần duyệt để số liệu được cập nhật";
                if ($object->type == ThisModel::XUAT_GHEP && $object->is_export_direct) {
                    $parent->status = JoinExportRequest::DANG_XUAT_HANG;
                    $parent->save();
                }
            }
            $notification = new Notification();
            $notification->url = route("warehouseExport.show", $parent->id, false);
            $notification->content = Auth::user()->fullname.' vừa duyệt phiếu xuất kho: <b>'.$parent->code.'</b>';
            $notification->status = 0;
            $notification->receiver_id = $parent->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_".$parent->created_by, messageFromNotification($notification));

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            dd($e);
            throw new Exception($e->getMessage());
        }
    }

    public function update(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        // if (!$object->canEdit()) {
        //     $json->success = false;
        //     $json->mesage = "Bạn không có quyền sửa phiếu này";
        //     return Response::json($json);
        // };
        $rule = [
            'status' => 'required|in:1,3',
            'note' => 'nullable|max:255',
            'lots' => 'required|array|min:1',
            'lots.*.product_id' => 'required|exists:products,id',
            'lots.*.detail_type' => 'required',
            'lots.*.export_from_stock' => 'required|numeric|min:0|max:999999',
            'lots.*.export_from_prepick' => 'required|numeric|min:0|max:999999',

            'lots.*.export_from_hold' => 'required|numeric|min:0|max:999999',

//            'arrange_delivery.rent_type' => 'required',
//            'arrange_delivery.arrange_type' =>'required',
//            'arrange_delivery.account' =>'required',
//            'arrange_delivery.weight' => 'required|numeric|min:0|not_in:0'

        ];

        if ($request->type == 18) {
            $rule = array_merge($rule, [
                'account_debt' => 'required',
                'account_has' =>'required',
            ]);
        }

        if ($request->type == 18 && (substr($request->account_debt, 0, 3) == 642 || substr($request->account_has, 0, 3) == 642)) {
            $rule = array_merge($rule, [
                'cost_debt_id' => 'required',
            ]);
        }

        if ($request->type == 18 && (substr($request->account_debt, 0, 3) == 154 || substr($request->account_has, 0, 3) == 154)) {
            $rule = array_merge($rule, [
                'work' => 'required',
            ]);
        }
        if ($request->type == 9 || $request->type == 10) {
            $invalid = false;
            if (substr($request->account_debt, 0, 3) == 154) {
                $invalid = true;
            }
            foreach ($request->lots as $lot) {
                foreach ($lot['acc_warehouses'] as $acc){
                    if (substr($acc['account_has'], 0, 3) == 154) {
                        $invalid = true;
                    }
                }
            }
            if ($invalid) {
                $rule = array_merge($rule, [
                    'work' => 'required',
                ]);
            }
        }
        $warehouse_export = WarehouseExport::where('id', $object->warehouse_export_id)->first();
        if ($warehouse_export) {
            $existsArrange = WarehouseImportExportArrangeDelivery::query()
                ->where('type', 2)
                ->where('parent_id', $warehouse_export->id)->exists();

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

        if (@$request->arrange_delivery && substr($request->arrange_delivery['account'], 0, 3) == 642) {
            $rule = array_merge($rule, [
                'arrange_delivery.cost_debt' => 'required',
            ]);
        }

        if (@$request->arrange_delivery && substr($request->arrange_delivery['account'], 0, 3) == 154) {
            $rule = array_merge($rule, [
                'arrange_delivery.work' => 'required',
            ]);
        }

        if (@$request->arrange_delivery && $request->arrange_delivery['rent_type'] == 1) {
            $rule = array_merge($rule, [
                'executors' => 'required|array|min:1',
            ]);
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

        if ($warehouse_export && WarehouseImportExportArrangeDelivery::query()
                ->where('type', 2)
                ->where('parent_id', $warehouse_export->id)->exists() && @$request->arrange_delivery && $request->arrange_delivery['rent_type'] == 2) {
            $rule = array_merge($rule, [
                'arrange_delivery.supplier_id' => 'required',
            ]);
        }

        foreach ($request->lots as $key => $lot) {
            if ($lot['qty'] > 0) {
                $rule = array_merge($rule, [
                    'lots.'.$key.'.acc_warehouses' => 'required|array',
                    'lots.'.$key.'.acc_warehouses.*.accounting_warehouse_id' => 'required|exists:accounting_warehouses,id',
                    'lots.'.$key.'.acc_warehouses.*.qty' => 'required|numeric|min:0|max:999999999',
                    'lots.'.$key.'.acc_warehouses.*.export_from_stock' => 'required|numeric|min:0|max:999999',
                    'lots.'.$key.'.acc_warehouses.*.export_from_prepick' => 'required|numeric|min:0|max:999999',
                    'lots.'.$key.'.acc_warehouses.*.export_from_hold' => 'required|numeric|min:0|max:999999',
                ]);
            }
        }


        if ($object->type == ThisModel::XUAT_DIEU_CHUYEN_KHO_CHI_NHANH) {
            $rule = array_merge($rule, [
                'branch_transfer_coefficient' => 'required|numeric|min:0|not_in:0|max:999'
            ]);
        }

        $translate =
            [
                'branch_transfer_coefficient.required' => 'Bắt buộc phải nhập',
                'note.max' => 'Không được vượt quá 255 ký tự',
                'executors.boolean' => 'Tổng số tiền chia cho các nhân viên phải bằng tổng số tiền bốc xếp'
            ];

        $validate = Validator::make(
            $request->all(),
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
        if ($object->warehouse_id) {
            $inventory = $this->checkInventory($object->products, $object->warehouse_id);
            if ($inventory) {
                $json->success = false;
                $json->message = "Hàng ".$inventory->name." đang kiểm kho!";
                return Response::json($json);
            }
        }

        if ($object->is_export_direct) {
            if ($object->type == ExportModel::XUAT_GHEP) {
                $parent = JoinExportRequest::query()->where('id', $object->join_export_request_id)->firstOrFail();
            } else {
                $parent = ProductExportRequest::query()->where('id', $object->product_export_request_id)->firstOrFail();
                if (!$parent->canProductExport()) {
                    return $this->responseErrors('Không đủ quyền!');
                }
            }
        } else {
            $parent = WarehouseExport::where('id', $object->warehouse_export_id)->firstOrFail();
            if (!$parent->canApproveProductExportWhenEdit()) {
                return $this->responseErrors('Không đủ quyền!');
            }
        }

        list($status, $message) = $this->validateAccountingWarehouse($request->lots, $parent);
        if (!$status) {
            return $this->responseErrors($message);
        }

        $config_overdue_date_export_direct = auth()->user()->info->company->overdue_date_export_direct;
        if (isset($config_overdue_date_export_direct) && $config_overdue_date_export_direct >= 0 && !$object->is_export_direct) {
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
            $object->account_debt = $request->account_debt;
            $object->account_has = $request->account_has;
            $object->cost_debt_id = $request->cost_debt_id;
            $object->work = $request->work;
            if ($request->status == 1) {
                $object->approved_time = Carbon::now();
                $object->accounting_date = Carbon::now()->format('Y-m-d');
            }

            if ($object->has_delivery) {
                $payer_employee_amount = 0;
                $payer_company_amount = 0;
                $contract = null;
                $remain = 0;
                if ($object->contract) $contract = $object->contract;
                else if ($object->service_contract) $contract = $object->service_contract;
                if ($contract && $contract->delivery_cost > 0) $remain = $contract->delivery_cost - $contract->payed_delivery_cost;

                if (!$object->is_export_direct) {
                    foreach($parent->trips as $t) {
                        if ($remain >= $t->total_cost_transition) {
                            $t->payer_company_amount = $t->total_cost_transition;
                            $t->payer_employee_amount = 0;
                        } else {
                            $t->payer_company_amount = $remain;
                            $t->payer_employee_amount = $t->total_cost_transition - $remain;
                        }
                        $t->save();
                        $remain -= $t->payer_company_amount;
                        if ($remain < 0) $remain = 0;
                        $payer_employee_amount += $t->payer_employee_amount;
                        $payer_company_amount += $t->payer_company_amount;
                    }
                }

                $object->payer_employee_amount = $payer_employee_amount;
                $object->payer_company_amount = $payer_company_amount;
            }

            if ($object->type == ThisModel::XUAT_DIEU_CHUYEN_KHO_CHI_NHANH) {
                $object->branch_transfer_coefficient = $request->branch_transfer_coefficient;
            }

            $s3Client = new CmcS3Helper();
            if ($request->attachments) {
                $attachments = [$object->attachments];
                foreach($request->file('attachments') as $index => $file) {
                    $result = $s3Client->putFile($file, 'warehouse_exports');
                    if ($result) array_push($attachments, $result);
                }
                $object->attachments = join(', ', $attachments);
            }

            $object->save();

            if(@$request->arrange_delivery['id']) {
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
                $product_arrange_delivery->request_id = $object->product_export_request_id;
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

            foreach ($request->lots as $l) {
                $product = ProductExportDetail::query()->where('product_id', $l['product_id'])->where('parent_id', $object->id)->first();
                $product->acc_warehouses()->delete();
                if (isset($l['acc_warehouses']) && $l['qty'] > 0) {
                    foreach ($l['acc_warehouses'] as $acc) {
                        $w = new ProductExportDetailAccounting();
                        $w->product_export_detail_id = $product->id;
                        $w->product_export_id = $object->id;
                        $w->product_id = $product->product_id;
                        $w->accounting_warehouse_id = $acc['accounting_warehouse_id'];
                        $w->export_from_prepick = $acc['export_from_prepick'];
                        $w->export_from_hold = $acc['export_from_hold'];
                        $w->export_from_stock = $acc['export_from_stock'];
                        $w->qty = $acc['qty'] ?? 0;
                        $w->export_qty = ($acc['qty'] ?? 0) * $product->unit_coefficient;
                        $w->account_has = $acc['account_has'] ?? '';
                        $w->save();
                    }
                }
            }
            if ($request->tabs) {
                $object->syncTabs($request->tabs);
            }

            $json->success = true;
            if($object->status == 1) {
                $object->updateWarehouse();
                $json->message = "Số liệu đã được cập nhật";

                // lưu thông tin hạch toán cho hợp đồng nguyên tắc
                $contract = $object->contract;
                if ($contract && $contract->type == Contract::HOP_DONG_NGUYEN_TAC) {
                    $products = $object->products->map(function ($product) {
                        $product->qty = $product->lot->qty;
                        return $product;
                    });
                    $contract_ = clone $contract;
                    SupportAccountingService::calculate($contract_, RuleContract::class, $request, true, $products, $object->id);
                }

                $contract_id = $object->contract_id;
                $contract_type = Contract::class;
                if ($object->type == ExportModel::XUAT_TRA_NCC) {
                    $product_import_request = $object->product_export_request->product_import_request;
                    if ($product_import_request->type == ImportModel::MUA_HANG_TRONG_NUOC) { // mua hàng ngoài
                        $contract_id = $product_import_request->product_arrived_notify->inland_buy_contract_id;
                        $contract_type = InlandBuyContract::class;
                    }
                    if ($product_import_request->type == ImportModel::MUA_HANG_TRONG_NUOC_TU_DO) { // mua hàng trong nước
                        $contract_id = $product_import_request->inland_product_arrived_new->inland_buy_contract_new_id;
                        $contract_type = InlandBuyContractNew::class;
                    }
                } elseif ($object->type == ExportModel::XUAT_BAO_HANH || $object->type == ExportModel::XUAT_BD_SC) {
                    $contract_id = $object->wr_service_contract_id;
                    $contract_type = WrServiceContract::class;
                } elseif ($object->type == ExportModel::XUAT_BAN_HD_HANG) {
                    $contract_id = $object->firm_contract_id ?: null;
                    $contract_type = FirmContract::class;
                }
                if ($contract_type === FirmContract::class) {
                    list($status, $data) = (new FirmContractProductExportService())->getDataProductExportAccounting($object);
                    if ($status) {
                        // nếu là PLBS của hd hãng thì lưu hạch toán về hợp đồng gốc
                        $firm_contract = $object->firm_contract;
                        if ($firm_contract->type == FirmContract::PL_BO_SUNG || $firm_contract->type == FirmContract::HDDA_PLBS) {
                            $contract_id = $firm_contract->parent_contract_id;
                        }
                    }
                } else {
                    $wr_service_contract = $object->wr_service_contract;
                    if ($wr_service_contract) {
                        if ($wr_service_contract->type == WrServiceContract::PL_BO_SUNG) {
                            $contract_id = $wr_service_contract->parent_id;
                            $wr_service_contract = $wr_service_contract->parent;
                        }
                        $wr_service_contract->updateHandoverDate();
                    }

                    list($status, $data) = $object->getDataCreateDept();
                }
                if (!$status) {
                    $json->success = false;
                    $json->message = $data;
                    return Response::json($json);
                }
                // lưu chi tiết tài khoản
                list($status, $message) = AccountDetail::saveAccountDetail($data, $object->id, ProductExport::class, $contract_id, $contract_type);
                if (!$status) {
                    $json->success = false;
                    $json->message = $message;
                    return Response::json($json);
                }
                // check số lượng hàng đã xuất, so sánh với các đợt giao hàng và tạo nhắc nợ
                DebtRemindersJob::dispatch($object);


                // hạch toán bốc xếp
                $group = 0;

                if(@$request->arrange_delivery && $request->arrange_delivery['rent_type']) {
                    $accountDetailLatest = AccountDetail::query()->where([
                        'invoiceable_type' => ProductExport::class,
                        'invoiceable_id' => $object->id,
                    ])->latest('group')->first();

                    if($accountDetailLatest) {
                        $group = $accountDetailLatest->group;
                    }

                    $arrangeDelivery = $request->arrange_delivery;
                    $total_cost = $arrangeDelivery['total_money'];
                    // nếu hình thức là thuê ngoài
                    if($arrangeDelivery['rent_type'] == 2) {
                        // hạch toán nợ
                        AccountDetail::createDataSaveDept($accounts, $arrangeDelivery['account'],
                            $arrangeDelivery['total_money'], AccountDetail::TYPE_DEPT, [3311], [
                                'group' => $group + 1,
                                CostDebt::class => $arrangeDelivery['cost_debt'],
                                Work::class => $arrangeDelivery['work'],
                            ]);

                        if($arrangeDelivery['vat']) {
                            $total_cost += $arrangeDelivery['total_money'] * $arrangeDelivery['vat'] / 100;
                            AccountDetail::createDataSaveDept($accounts, 1331,
                                $arrangeDelivery['total_money'] * $arrangeDelivery['vat'] / 100, AccountDetail::TYPE_DEPT, [3311], [
                                    'group' => $group + 1,
                                ]);
                            AccountDetail::createDataSaveDept($accounts, 3311,
                                $total_cost, AccountDetail::TYPE_HAS, [ $arrangeDelivery['account'], 1311],
                                ['group' => $group + 1,
                                    Supplier::class => $arrangeDelivery['supplier_id']
                                ]);
                        } else {
                            AccountDetail::createDataSaveDept($accounts, 3311,
                                $total_cost, AccountDetail::TYPE_HAS, [ $arrangeDelivery['account']],
                                ['group' => $group + 1,
                                    Supplier::class => $arrangeDelivery['supplier_id']
                                ]);
                        }

                        AccountDetail::saveAccountDetail($accounts, $object->id, ProductExport::class);
                    } else {
                        // nếu hình thức là công ty
                        // hạch toán nợ
                        AccountDetail::createDataSaveDept($accounts, $arrangeDelivery['account'],
                            $arrangeDelivery['total_money'], AccountDetail::TYPE_DEPT, [33481], [
                                'group' => $group + 1,
                                CostDebt::class => $arrangeDelivery['cost_debt'],
                                Work::class => $arrangeDelivery['work'],
                            ]);

                        foreach ($request->executors as $executor) {
                            AccountDetail::createDataSaveDept($accounts, 33481,
                                $executor['employee_price'], AccountDetail::TYPE_HAS, [$arrangeDelivery['account']],
                                ['group' => $group + 1,
                                    Work::class => $arrangeDelivery['work'],
                                    Employee::class => $executor['employee_id']
                                ]);
                        }

                        AccountDetail::saveAccountDetail($accounts, $object->id, ProductExport::class);
                    }
                }

            }

            if($object->status == 3) {
                $json->message = "Phiếu đã được lưu. Bạn cần duyệt để số liệu được cập nhật";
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
        $template = ReportTemplate::where('id', ReportTemplate::PHIEU_XUAT_HANG)->firstOrFail();
        $template = fillReport($template->template, $object->print_data);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function checkInventory($products, $warehouse_id) {
        foreach($products as $p) {
            if (Product::checkInventory($p['product_id'], $warehouse_id)) return Product::find($p['product_id']);
        }
        return false;
    }

    public function getDataForBillIncomeReport($id)
    {
        $json = new stdClass();
        $json->success = true;
        $json->message = 'Lấy dữ liệu thành công';
        /** @var ProductExport $productExport */
        $productExport = ProductExport::query()
            ->where('id', $id)->first();

        $productExport->object_type = ProductExport::class;
        $contract_created_by = '';
        $product_import_request = $productExport->product_export_request->product_import_request;
        if ($product_import_request->type == ProductImportRequest::MUA_HANG_TRONG_NUOC) {
            $contract_created_by = $product_import_request->product_arrived_notify->inland_contract->employee_create->info->fullname;
        } else if ($product_import_request->type == ProductImportRequest::MUA_HANG_TRONG_NUOC_MOI) {
            $contract_created_by = $product_import_request->inland_product_arrived_notify->contract->employee_create->info->fullname;
        }
        $productExport->contract_created_by = $contract_created_by;
        $json->data = $productExport;
        return Response::json($json);
    }

    public function validateAccountingWarehouse ($products, $parent) {
        $status = true;
        $obj = [];
        // validate tổng số lượng kho kế toán khớp với số lượng thực xuất
        foreach ($products as $item) {
            if ($item['qty'] > 0) {

                $acc_qty = 0;
                foreach ($item['acc_warehouses'] as $warehouse) {
                    $acc_qty += $warehouse['qty'] ?? 0;
                    if (!isset($obj[$item['product_id'].'-'.$warehouse['accounting_warehouse_id']])) $obj[$item['product_id'].'-'.$warehouse['accounting_warehouse_id']] = 0;
                    $obj[$item['product_id'].'-'.$warehouse['accounting_warehouse_id']] += $warehouse['qty'];
                }
                if ($item['qty'] != $acc_qty) {
                    $status = false;
                    $product = Product::findOrFail($item['product_id']);
                    break;
                }
            }
        }
        if (!$status && $product) {
            return [$status, $product->code.'. Số lượng xuất kho kế toán không khớp!'];
        }
        // validate số lượng xuất và số lượng được xuất của kho kế toán
        foreach ($products as $item) {
            if ($item['qty'] > 0 && isset($item['acc_warehouses'])) {
                foreach ($item['acc_warehouses'] as $warehouse) {
                    if ($parent->type == ExportModel::XUAT_DIEU_CHUYEN_KHO_CHI_NHANH) {
                        $product_export_request = $parent->is_export_direct ? $parent : $parent->warehouse_export_request->product_export_request;
                        $employee_id = $product_export_request->product_transfer_requests[0]->created_by;
                    } else {
                        $employee_id = $parent->employee_created_request_id ?? $parent->created_by;
                    }
                    $accounting_warehouse_id = $warehouse['accounting_warehouse_id'];
                    $unit_id = isset($item['unit_id']) ? $item['unit_id'] : null;
                    $params = [
                        'unit_id' => $unit_id,
                        'employee_id' => $employee_id,
                        'customer_id' => $item['customer_id'] ?? null,
                        'except' => null,
                        'ignore_pending' => true,
                        'get_by_company' => false,
                        'company_id' => null,
                        'except_pr' => $parent->is_export_direct ? $parent->id : null
                    ];
                    $data = Product::getAccountingStockDetail($item['product_id'], $accounting_warehouse_id, $params);

                    $in_stock = ($data['in_stock'] ?? 0) + ($data['prepick_qty'] ?? 0) + ($data['hold_qty'] ?? 0);
                    $in_warehouse = $data['in_warehouse'] ?? 0;

                    if ($parent->is_export_direct) {
                        $qty = (min($data['in_warehouse'], $data['import_direct']) / $data['unit_coefficient']);
                    } else {
                        $qty = (min($in_stock, $in_warehouse) / $data['unit_coefficient']);
                    }

                    if ($qty < $obj[$item['product_id'].'-'.$warehouse['accounting_warehouse_id']]) {
                        $status = false;
                        $accounting_warehouse = AccountingWarehouse::findOrFail($accounting_warehouse_id);
                        break;
                    }
                }
            }

        }
        if (!$status && $accounting_warehouse) {
            return [$status, $accounting_warehouse->name.'. Số lượng xuất không được vượt quá số lượng được xuất!'];
        }

        return [$status, ''];

    }
}
