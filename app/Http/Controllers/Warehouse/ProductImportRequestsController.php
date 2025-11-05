<?php

namespace App\Http\Controllers\Warehouse;

use App\Employee;
use App\Helpers\CmcS3Helper;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Notification;
use App\Model\Common\PriceListValidDelivery;
use App\Model\Common\ReportTemplate;
use App\Model\Common\TanPhatDelivery;
use App\Model\Customers\WrServiceContract;
use App\Model\Order\InlandProductArrivedNew;
use App\Model\Order\InlandProductArrivedNotify;
use App\Model\Order\ProductArrivedNotify;
use App\Model\Order\RuleInlandProductArrivedNotify;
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
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Design\DesignRequirement;
use App\Model\Sale\Firm\Design\ManufactureRequirement;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\SettlementContract;
use App\Model\Sale\Supplier;
use App\Model\Warehouse\BorrowSellRequest;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\ProductImportDirectDetail;
use App\Model\Warehouse\ProductImportRequest as ThisModel;
use App\Model\Warehouse\ProductImportRequest;
use App\Model\Warehouse\ProductImportRequestDetail;
use App\Model\Warehouse\ProductImportRequestVersion;
use App\Model\Warehouse\Warehouse;
use Auth;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Validator;
use Response;
use stdClass;
use Yajra\DataTables\DataTables;

class ProductImportRequestsController extends Controller
{
    use ResponseTrait;

    protected $view = 'warehouse.product_import_requests';
    public function index(Request $request) {
        $type = $request->get('type', 'index');

        $created_by = ThisModel::leftJoin('employees', 'employees.id', '=', 'product_import_requests.created_by')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        $approver = ThisModel::where('approver_id', '!=', null)
            ->leftJoin('employees', 'employees.id', '=', 'product_import_requests.approver_id')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        $supplier = ThisModel::where('supplier_id', '!=', null)->leftJoin('customers', 'customers.id', '=', 'product_import_requests.supplier_id')
            ->select(['customers.id', 'customers.fullname as name'])
            ->distinct()
            ->get();
        $warehouses = Warehouse::all();
        return view($this->view.'.index', compact(['created_by', 'approver', 'supplier', 'warehouses', 'type']));
    }

    public function forAccounting() {
        $created_by = ThisModel::leftJoin('employees', 'employees.id', '=', 'product_import_requests.created_by')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        $approver = ThisModel::where('approver_id', '!=', null)
            ->leftJoin('employees', 'employees.id', '=', 'product_import_requests.approver_id')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        $supplier = ThisModel::where('supplier_id', '!=', null)
            ->leftJoin('customers', 'customers.id', '=', 'product_import_requests.supplier_id')
            ->select(['customers.id', 'customers.fullname as name'])
            ->distinct()
            ->get();
        $warehouses = Warehouse::all();
        return view($this->view.'.forAccounting', compact(['created_by', 'approver', 'supplier', 'warehouses']));
    }

    public function forManager() {
        $created_by = ThisModel::leftJoin('employees', 'employees.id', '=', 'product_import_requests.created_by')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        $approver = ThisModel::where('approver_id', '!=', null)
            ->leftJoin('employees', 'employees.id', '=', 'product_import_requests.approver_id')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        $supplier = ThisModel::where('supplier_id', '!=', null)
            ->leftJoin('customers', 'customers.id', '=', 'product_import_requests.supplier_id')
            ->select(['customers.id', 'customers.fullname as name'])
            ->distinct()
            ->get();
        $warehouses = Warehouse::all();
        return view($this->view.'.forManager', compact(['created_by', 'approver', 'supplier', 'warehouses']));
    }

    public function all() {
        return view($this->view.'.all', compact([]));
    }

    // Hàm phân trang, search cho datatable
	public function searchData(Request $request)
	{
		$objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="'.route('productImportRequest.show', $object->id).'">'.$object->code.'</a>';
            })
            ->editColumn('supplier', function ($object) {
                return $object->supplier ? $object->supplier->code .'-'. $object->supplier->fullname : '';
            })
            ->editColumn('customer', function ($object) {
                if($object->customer) {
                    return $object->customer ? $object->customer->code." - ".$object->customer->fullname : "";
                }

                if($object->product_export_request) {
                    return $object->product_export_request->customer ? $object->product_export_request->customer->code." - ".$object->product_export_request->customer->fullname : "";
                }
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y H:i");
            })
            ->editColumn('created_by', function ($object) {
                if ($object->type == ThisModel::NHAP_DIEU_CHUYEN_KHO_CHI_NHANH) {
                    return $object->product_export_request->employee_create->info->department->code.' - '.$object->product_export_request->employee_create->fullname;
                }
                return $object->employee_create->info->department->code.' - '.$object->employee_create->fullname;
            })
            ->editColumn('approver', function ($object) {
                if ($object->approver){
                    return $object->approver->fullname;
                } else {
                    return '';
                }
            })
            ->editColumn('received_time', function ($object) {
                if (!$object->received_time) return '';
                return Carbon::parse($object->received_time)->format("d/m/Y H:i");
            })
            ->editColumn('approved_time', function ($object) {
                if (!$object->approved_time) return '';
                return Carbon::parse($object->approved_time)->format("d/m/Y H:i");
            })
            ->addColumn('department', function ($object) {
                return $object->employee_create->info->department->name;
            })
            ->editColumn('status', function ($object) {
                if ($object->status == 1) {
                    return '<span class="bg-success status-span">Đã đề nghị</span>';
                } else if ($object->status == 2) {
                    return '<span class="bg-danger status-span">Chờ duyệt</span>';
                } else if ($object->status == 3) {
                    return '<span class="bg-danger status-span">Đang tạo</span>';
                } else if ($object->status == 4) {
                    return '<span class="bg-success status-span">Đang nhập kho</span>';
                } else if ($object->status == 5) {
                    return '<span class="bg-success status-span">Đã hạch toán</span>';
                } else if ($object->status == 6) {
                    return '<span class="bg-danger status-span">Đã hủy</span>';
                } else if ($object->status == 7) {
                    return '<span class="bg-success status-span">Đang lập đề nghị</span>';
                } else if ($object->status == 8) {
                    return '<span class="bg-success status-span">Đã nhập kho</span>';
                } else if ($object->status == 9) {
                    return '<span class="bg-success status-span">Đang hạch toán</span>';
                } else if ($object->status == 10) {
                    return '<span class="bg-danger status-span">Chờ ban kiểm soát duyệt</span>';
                } else if ($object->status == 11) {
                    return '<span class="bg-danger status-span">Chờ BGD duyệt</span>';
                }
            })
            ->addColumn('action', function ($object) {
                /** @var ProductImportRequest $object */
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) {
                    $result = $result.' <a href="'.route('productImportRequest.edit', $object->id).'" class="dropdown-item" title="Sửa yêu cầu"><i class="fa fa-angle-right"></i> Sửa yêu cầu</a>';
                }
                if ($object->canCancel()) {
                    $result = $result.' <a href="'.route('productImportRequest.cancel', $object->id).'" class="dropdown-item delete" title="Hủy yêu cầu"><i class="fa fa-angle-right"></i> Hủy yêu cầu</a>';
                }
                if ($object->canApprove()) {
                    $result = $result.' <a href="'.route('warehouseImportRequest.create').'?product_import_request_id='.$object->id.'" class="dropdown-item" title="Tạo đề nghị nhập kho"><i class="fa fa-angle-right"></i> Tạo đề nghị nhập kho</a>';
                }
                if ($object->canProductImport()) {
                    $result = $result.' <a href="'.route('productImport.create').'?product_import_request_id='.$object->id.'" class="dropdown-item" title="Tạo phiếu nhập hàng"><i class="fa fa-angle-right"></i> Tạo phiếu nhập hàng</a>';
                }
                $result = $result.' <a href="'.route('productImportRequest.print', $object->id).'" class="dropdown-item" title="In yêu cầu"><i class="fa fa-angle-right"></i> In yêu cầu</a>';
                $result = $result.' <a href="'.route('productImportRequest.history', $object->id).'" class="dropdown-item" title="Lịch sử phiếu"><i class="fa fa-angle-right"></i> Lịch sử phiếu</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
	}

    public function create(Request $request) {
        $employees = Employee::getAll();
        $groupClassify = ProductGroupClassify::select(['scope_id', 'chapter_id', 'job_group_id', 'job_cluster_id', 'group_id'])->get();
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
        $suppliers = Supplier::select(['id', 'short_name', 'fullname'])->orderBy('fullname', 'ASC')->get();
        $warehouses = Warehouse::getByCompany();

        return view($this->view.'.create', compact(['suppliers', 'brands', 'manufactures', 'origins', 'groups', 'groupClassify',
            'models', 'scopes', 'chapters', 'job_groups', 'clusters', 'warehouses', 'barcodes', 'employees']));
    }

    public function edit(Request $request, $id) {
        $req = ThisModel::findOrFail($id);
        if (!$req->canEdit()) return view('not_found');
        $data = ThisModel::getDataForEdit($id);
        $groupClassify = ProductGroupClassify::select(['scope_id', 'chapter_id', 'job_group_id', 'job_cluster_id', 'group_id'])->get();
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
        $suppliers = Supplier::select(['id', 'short_name', 'fullname'])->orderBy('fullname', 'ASC')->get();
        $warehouses = Warehouse::getForSelect([Warehouse::THUONG, Warehouse::THANH_LY]);
        return view($this->view.'.edit', compact(['data', 'suppliers', 'brands', 'manufactures', 'origins', 'groups', 'groupClassify',
            'models', 'scopes', 'chapters', 'job_groups', 'clusters', 'warehouses', 'barcodes']));
    }

    public function show(Request $request, $id) {
        $req = ThisModel::findOrFail($id);
        if (!$req->canView()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        $suppliers = Supplier::select(['id', 'short_name', 'fullname'])->orderBy('fullname', 'ASC')->get();
        return view($this->view.'.show', compact(['data', 'suppliers', 'req']));
    }

    public function store(Request $request) {
        $rule = [
            'type' => 'required|in:1,2,3,4,9,12,13,14,15,16,99',
            'status' => 'required|in:2,3,10',
            'products' => 'required|array|min:1',
            'products.*.unit_id' => 'required|exists:units,id',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.detail_type' => 'required',
            'note' => 'nullable|max:255',
            'warehouse_id' => 'required_if:is_import_direct,0',
            'attachments' => 'nullable|array',
            'attachments.*' => 'required|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg',
            'inland_costs.*.cost_id' => 'required|exists:costs,id|distinct',
            'inland_costs.*.value_before_vat' => 'required|numeric|min:0|max:999999999999',
            'inland_costs.*.vat_percent' => 'required|numeric|min:0|max:100',
            'inland_costs.*.supplier_id' => 'required|exists:customers,id',
            'inland_costs.*.attachment' => 'required|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg',
            'tabs' => 'nullable|array|min:1',
            'tabs.*.firm_contract_tab_id' => 'required|exists:firm_contract_tabs,id',
            'tabs.*.products' => 'required|array|min:1',
            'tabs.*.products.*.product_id' => 'required|exists:products,id',
            'tabs.*.products.*.qty' => 'required|numeric|min:0|max:999999',

            'contract_costs.*.cost_id' => 'required|exists:costs,id|distinct',
            'contract_costs.*.value_before_vat' => 'required|numeric|min:0|max:999999999999',

        ];

        if ($request->type == ThisModel::MUON_TRA_LAI || $request->type == ThisModel::BAN_TRA_LAI  || $request->type == ThisModel::NHAP_GUI) {
            $rule = array_merge($rule, [
                'product_export_request_id' => 'required|exists:product_export_requests,id',
            ]);
        }

        if ($request->type == ThisModel::NHAP_BAN_MUON_TRA_LAI) {
            $rule = array_merge($rule, [
                'borrow_sell_request_id' => 'required|exists:borrow_sell_requests,id',
            ]);
        }

        if (!$request->is_import_direct && in_array($request->type, ThisModel::getHasDeliveryTypes())) {
            $rule = array_merge($rule, [
                'transition_type' => 'required|in:1,2,3',
            ]);

            if ($request->transition_type == ThisModel::CONG_TY_VAN_CHUYEN) {
                $rule = array_merge($rule, [
                    'total_km_expected' => 'required|numeric|min:1|max:999999',
                ]);
            }
        }

        if ($request->type == ThisModel::KHAC) {
            $rule = array_merge($rule, [
                'supplier_id' => 'nullable|exists:customers,id',
                'employee_id' => 'nullable|exists:employees,id',
            ]);
        }

        if ($request->type == ThisModel::MUA_HANG_NUOC_NGOAI) {
            $rule = array_merge($rule, [
                'product_arrived_notify_id' => 'required|exists:product_arrived_notifies,id',
                'exchange_rate' => 'required|numeric|min:0|max:999999|not_in:0',
                'products.*.import_tax_percent' => 'required|numeric|min:0|max:9999',
                'products.*.import_tax' => 'required|numeric|min:0|max:999999999999',
                'foreign_costs' => 'nullable|array|min:0',
                'inland_costs' => 'nullable|array|min:0',
                'foreign_costs.*.cost_id' => 'required|exists:costs,id|distinct',
                'foreign_costs.*.value' => 'required|numeric|min:0|max:999999999999',
                'foreign_costs.*.currency' => 'required',
                'foreign_costs.*.exchange_rate' => 'required|numeric|min:0|max:999999',
                'foreign_costs.*.attachment' => 'required|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg',
                'supplier_costs' => 'nullable|array',
                'supplier_costs.*.cost_id' => 'required|exists:costs,id|distinct',
                'supplier_costs.*.value' => 'required|numeric|max:999999999999',
            ]);
        }

        if ($request->type == ThisModel::MUA_HANG_TRONG_NUOC) {
            $rule = array_merge($rule, [
                'product_arrived_notify_id' => 'required|exists:product_arrived_notifies,id',
                'inland_costs' => 'nullable|array|min:0',
            ]);
        }

        if ($request->type == ThisModel::MUA_HANG_TRONG_NUOC_MOI) {
            $rule = array_merge($rule, [
                'inland_product_arrived_notify_id' => 'required|exists:inland_product_arrived_notifies,id',
                'inland_costs' => 'nullable|array|min:0',
            ]);
        }

        if ($request->type == ThisModel::MUA_HANG_TRONG_NUOC_HDNT) {
            $rule = array_merge($rule, [
                'rule_inland_product_arrived_notify_id' => 'required|exists:rule_inland_product_arrived_notifies,id',
                'inland_costs' => 'nullable|array|min:0',
            ]);
        }

        if ($request->type == ThisModel::NHAP_HANG_ZITEC) {
            $rule = array_merge($rule, [
                'ztec_manufacture_requirement_id' => 'required|exists:manufacture_requirements,id',
                'inland_costs' => 'nullable|array|min:0',
            ]);
        }

        if ($request->type == ThisModel::MUA_HANG_TRONG_NUOC_TU_DO) {
            $rule = array_merge($rule, [
                'inland_product_arrived_new_id' => 'required|exists:inland_product_arrived_news,id',
                'contract_costs' => 'nullable|array|min:0',
                'inland_costs' => 'nullable|array|min:0',
            ]);
        }

		if ($request->type == ThisModel::NHAP_GUI) {
            $rule = array_merge($rule, [
                'customer_id' => 'required|exists:customers,id',
            ]);
        }

        if ($request->type == ThisModel::KHAC || $request->type == ThisModel::NHAP_GUI) {
            $rule = array_merge($rule, [
                'products.*.qty' => 'required|numeric|min:0|max:999999',
            ]);
        } else {
            $rule = array_merge($rule, [
                'products.*.qty' => 'required|numeric|min:0|max:999999',
            ]);
        }

        $translate =
            [
                'contract_id.required' => 'Bắt buộc phải chọn',
                'warehouse_id.required' => 'Bắt buộc phải chọn',
                'rule_inland_product_arrived_notify_id.required' => 'Bắt buộc phải chọn',
                'inland_product_arrived_notify_id.required' => 'Bắt buộc phải chọn',
                'product_arrived_notify_id.required' => 'Bắt buộc phải chọn',
                'product_export_request_id.required' => 'Bắt buộc phải chọn',
                'borrow_sell_request_id.required' => 'Bắt buộc phải chọn',
                'type.required' => 'Bắt buộc phải chọn',
                'products.required' => 'Bắt buộc phải chọn',
                'products.array' => 'Không hợp lệ',
                'products.min' => 'Bắt buộc phải chọn',
                'products.*.qty.numeric' => 'Không hợp lệ',
                'products.*.qty.min' => 'Không hợp lệ',
                'products.*.qty.max' => 'Không được vượt quá 6 chữ số',
                'products.*.qty.required' => 'Bắt buộc nhập',
                'products.*.unit_id.required' => 'Bắt buộc nhập',
                'products.*.import_tax.required' => 'Bắt buộc nhập',
                'products.*.import_tax.numeric' => 'Không hợp lệ',
                'products.*.import_tax.min' => 'Không hợp lệ',
                'products.*.import_tax.max' => 'Không hợp lệ',
                'exchange_rate.required' => 'Bắt buộc nhập',
                'exchange_rate.numeric' => 'Không hợp lệ',
                'exchange_rate.min' => 'Không hợp lệ',
                'exchange_rate.not_in' => 'Không hợp lệ',
                'exchange_rate.max' => 'Không hợp lệ',
                'inland_costs.*.supplier_id.required' => 'Bắt buộc chọn',
                'inland_costs.*.cost_id.required' => 'Bắt buộc nhập',
                'inland_costs.*.cost_id.distinct' => 'Đã bị trùng',
                'inland_costs.*.value_before_vat.required' => 'Bắt buộc nhập',
                'inland_costs.*.value_before_vat.numeric' => 'Không hợp lệ',
                'inland_costs.*.value_before_vat.min' => 'Không hợp lệ',
                'inland_costs.*.value_before_vat.max' => 'Không hợp lệ',
                'inland_costs.*.vat_percent.required' => 'Bắt buộc nhập',
                'inland_costs.*.vat_percent.numeric' => 'Không hợp lệ',
                'inland_costs.*.vat_percent.min' => 'Không hợp lệ',
                'inland_costs.*.vat_percent.max' => 'Không hợp lệ',
                'inland_costs.*.attachment.required' => 'Bắt buộc phải chọn',
                'inland_costs.*.attachment.mimes' => 'Không hợp lệ',
                'foreign_costs.*.cost_id.required' => 'Bắt buộc nhập',
                'foreign_costs.*.cost_id.distinct' => 'Đã bị trùng',
                'foreign_costs.*.value.required' => 'Bắt buộc nhập',
                'foreign_costs.*.value.numeric' => 'Không hợp lệ',
                'foreign_costs.*.value.min' => 'Không hợp lệ',
                'foreign_costs.*.value.max' => 'Không hợp lệ',
                'foreign_costs.*.currency.required' => 'Bắt buộc nhập',
                'foreign_costs.*.exchange_rate.required' => 'Bắt buộc nhập',
                'foreign_costs.*.exchange_rate.numeric' => 'Không hợp lệ',
                'foreign_costs.*.exchange_rate.min' => 'Không hợp lệ',
                'foreign_costs.*.exchange_rate.max' => 'Không hợp lệ',
                'foreign_costs.*.attachment.required' => 'Bắt buộc phải chọn',
                'foreign_costs.*.attachment.mimes' => 'Không hợp lệ',
                'supplier_costs.*.cost_id.required' => 'Bắt buộc nhập',
                'supplier_costs.*.cost_id.distinct' => 'Đã bị trùng',
                'supplier_costs.*.value.required' => 'Bắt buộc nhập',
                'supplier_costs.*.value.numeric' => 'Không hợp lệ',
                'note.max' => 'Không được vượt quá 255 ký tự',
                'supplier_id.required' => 'Bắt buộc phải chọn',
                'attachments.*.required' => 'Bắt buộc phải chọn',
                'attachments.*.file' => 'Không hợp lệ',
                'attachments.*.mimes' => 'Không hợp lệ',
                'transition_type.required' => 'Bắt buộc phải chọn',
                'total_km_expected.required' => 'Bắt buộc phải chọn',
                'total_km_expected.numeric' => 'Không hợp lệ',
                'total_km_expected.min' => 'Phải lớn hơn 0',
                'total_km_expected.max' => 'Không được vượt quá 6 chữ số',
            ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );


        if ($validate->fails()) {
            return $this->responseErrors('Tạo yêu cầu thất bại!', $validate->errors());
        }

        if ($request->type == ThisModel::MUON_TRA_LAI) {
            $product_export_request = ProductExportRequest::findOrFail($request->product_export_request_id);
            if (!$product_export_request->can_borrow_return) {
                return $this->responseErrors('Yêu cầu xuất hàng không hợp lệ!');
            }

            foreach($request->products as $p) {
                if ($p['qty'] <= 0) continue;
                $pending = ProductImportRequestDetail::from('product_import_request_details as pird')
                    ->join('product_import_requests as pir', 'pird.parent_id', '=', 'pir.id')
                    ->where('pir.product_export_request_id', $product_export_request->id)
                    ->where('pir.type', ThisModel::MUON_TRA_LAI)
                    ->where('pir.is_complete', false)
                    ->where('pird.product_id', $p['product_id'])
                    ->where('pird.qty', '>', 0)
                    ->first();
                if ($pending) {
                    return $this->responseErrors('Có hàng hóa đang trả trên yêu cầu khác!');
                }
            }
        }

        if ($request->type == ThisModel::BAN_TRA_LAI) {
            $product_export_request = ProductExportRequest::findOrFail($request->product_export_request_id);
            $contractable_type = '';
           if ($product_export_request->firm_contract_id) {
                $contract = $product_export_request->firm_contract;
                $contractable_type = FirmContract::class;
            } elseif ($product_export_request->wr_service_contract_id) {
                $contract = $product_export_request->wr_service_contract;
                $contractable_type = WrServiceContract::class;
            }
            if (!$contract->support_accounting) {
                return $this->responseErrors('Hợp đồng không có hỗ trợ hạch toán!');
            }
            if (!$product_export_request->can_sale_return) {
                return $this->responseErrors('Yêu cầu xuất hàng không hợp lệ!');
            }

            $settlement_contract = SettlementContract::query()->where('contractable_id', $contract->id)->where('contractable_type', $contractable_type)->first();
            if ($settlement_contract) {
                return $this->responseErrors('Hợp đồng đã lập quyết toán!');
            }
        }

        if ($request->type == ThisModel::NHAP_BAN_MUON_TRA_LAI) {
            $borrow_sell_request = BorrowSellRequest::findOrFail($request->borrow_sell_request_id);

            $contract = $borrow_sell_request->contractable;
            if (!$contract->support_accounting) {
                return $this->responseErrors('Hợp đồng không có hỗ trợ hạch toán');
            }

            if (!$borrow_sell_request->canReturn()) {
                return $this->responseErrors('Yêu cầu bán hàng mượn không hợp lệ!');
            }

            $settlement_contract = SettlementContract::query()->where('contractable_id', $contract->id)->where('contractable_type', $borrow_sell_request->contractable_type)->first();
            if ($settlement_contract) {
                return $this->responseErrors('Hợp đồng đã lập quyết toán!');
            }
        }

        if (!$request->is_import_direct && in_array($request->type, ThisModel::getHasDeliveryTypes())) {
            if($request->transition_type == 2) {
                if(! PriceListValidDelivery::getRoadsValid()->count() && ! TanPhatDelivery::hasTanPhatDelivery()) {
                    return $this->responseErrors('Chưa có bảng giá hiệu lực và công thức vận chuyển!');
                }
            }
        }

        DB::beginTransaction();
        try {
            $object = new ThisModel();
            $object->code = randomString(20);
            $object->type = $request->type;
            $object->vat_percent = $request->vat_percent;
            $object->sale_invoice_percent = $request->sale_invoice_percent;

            $object->sum_inland_cost_before_vat = $request->sum_inland_cost_before_vat;
            $object->sum_vat_inland_cost = $request->sum_vat_inland_cost;
            $object->sum_inland_cost_after_vat = $request->sum_inland_cost_after_vat;
            $object->sum_amount_after_extra = $request->sum_amount_after_extra;
            $object->sum_amount_after_extra_vat = $request->sum_amount_after_extra_vat;
            $object->sum_amount_after_extra_after_vat = $request->sum_amount_after_extra_after_vat;

            $object->sum_amount_price_buy = $request->sum_amount_price_buy;
            $object->sum_amount_price_buy_vat = $request->sum_amount_price_buy_vat;
            $object->sum_amount_price_buy_after_vat = $request->sum_amount_price_buy_after_vat;

            if ($request->type == ThisModel::KHAC) {
                $object->supplier_id = $request->supplier_id;
                $object->employee_id = $request->employee_id;
            }
			if ($request->type == ThisModel::NHAP_GUI) {
				$object->customer_id = $request->customer_id;
                $object->product_export_request_id = $request->product_export_request_id;
			}
            if ($request->type == ThisModel::MUA_HANG_NUOC_NGOAI || $request->type == ThisModel::MUA_HANG_TRONG_NUOC) {
                $notify = ProductArrivedNotify::findOrFail($request->product_arrived_notify_id);
                if (!$notify->canProductImportRequest()) {
                    return $this->responseErrors('Tạo yêu cầu thất bại!');
                }
                $object->supplier_id = $request->supplier_id;
                $object->notify_id = $notify->id;
                $object->currency = $notify->currency;
                if ($object->is_foreign) {
                    $object->exchange_rate = $request->exchange_rate;
                } else $object->exchange_rate = 1;

                $notify->status = 1;
                $notify->save();
            } else {
                $object->currency = 'VNĐ';
                $object->exchange_rate = 1;
            }
            if ($request->type == ThisModel::MUON_TRA_LAI || $request->type == ThisModel::BAN_TRA_LAI) {
                $product_export_request = ProductExportRequest::findOrFail($request->product_export_request_id);
                $object->product_export_request_id = $request->product_export_request_id;
                $object->wr_service_contract_id = $product_export_request->wr_service_contract_id;
                $object->firm_contract_id = $product_export_request->firm_contract_id;
                $object->firm_contract_tab_id = $product_export_request->firm_contract_tab_id;
                $object->customer_id = $product_export_request->wr_service_contract->customer_id
                    ?? $product_export_request->firm_contract->customer_id
                    ?? null;
            }

            if ($request->type == ThisModel::MUA_HANG_TRONG_NUOC_TU_DO) {
                $notify = InlandProductArrivedNew::findOrFail($request->inland_product_arrived_new_id);
                if ($request->type == ThisModel::MUA_HANG_TRONG_NUOC_TU_DO && !$notify->canImport()) {
                    return $this->responseErrors('Phiếu báo hàng về không hợp lệ!');
                }
                $object->supplier_id = $notify->inland_buy_contract_new->supplier_id;
                $object->inland_product_arrived_new_id = $request->inland_product_arrived_new_id;
                $notify->status = InlandProductArrivedNew::DA_YEU_CAU_NHAP_HANG;
                $notify->save();
            }
            if ($request->type == ThisModel::NHAP_HANG_ZITEC) {
                $ztec_manufacture_requirement = ManufactureRequirement::findOrFail($request->ztec_manufacture_requirement_id);
                if (!$ztec_manufacture_requirement->canImport()) {
                    return $this->responseErrors('Đơn hàng không hợp lệ!');
                }
                $object->supplier_id = $ztec_manufacture_requirement->supplier_id;
                $object->ztec_manufacture_requirement_id = $request->ztec_manufacture_requirement_id;
                $manufacture_requirement = ManufactureRequirement::query()->find($object->ztec_manufacture_requirement_id);

                $object->firm_contract_id = $manufacture_requirement->design_requirement->zt_principle_order_id;
                $object->save();
                // cập nhật trạng thái về yêu cầu sản xuất
                $manufacture_requirement->status = ManufactureRequirement::DANG_NHAP_HANG;
                $manufacture_requirement->save();
            }
            if ($request->type == ThisModel::NHAP_BAN_MUON_TRA_LAI) {
                $borrow_sell_request = BorrowSellRequest::findOrFail($request->borrow_sell_request_id);
                $object->borrow_sell_request_id = $request->borrow_sell_request_id;
                if ($borrow_sell_request->contractable_type == WrServiceContract::class) {
                    $object->wr_service_contract_id = $borrow_sell_request->contractable_id;
                } elseif ($borrow_sell_request->contractable_type == FirmContract::class) {
                    $object->firm_contract_id = $borrow_sell_request->contractable_id;
                    $object->firm_contract_tab_id = $borrow_sell_request->firm_contract_tab_id;
                }
                $object->customer_id = $borrow_sell_request->contractable->customer_id;
            }
            if (!$request->is_import_direct && in_array($request->type, ThisModel::getHasDeliveryTypes()))   {
                $object->transition_type = $request->transition_type;
                if ($request->transition_type == ThisModel::CONG_TY_VAN_CHUYEN) {
                    $object->total_km_expected = $request->total_km_expected;
                }
            }
            $object->is_import_direct = $request->is_import_direct;
            if (!$request->is_import_direct) {
                $object->warehouse_id = $request->warehouse_id;
            }
            $object->status = $request->status;
            $object->department = Auth::user()->info->department->name;
            $object->employee_phone = Auth::user()->info->telephone;
            $object->employee_email = Auth::user()->info->email;
            $object->note = $request->note;

            $s3Client = new CmcS3Helper();
            if ($request->attachments) {
                $attachments = [$object->attachments];
                foreach($request->file('attachments') as $index => $file) {
                    $result = $s3Client->putFile($file, 'product_import_requests');
                    if ($result) array_push($attachments, $result);
                }
                $object->attachments = join(', ', $attachments);
            }

            $object->save();

            $object->generateCode();

            if (!$object->validateSupplierCosts($request->supplier_costs)) {
                return $this->responseErrors('Chi phí nhà cung cấp không hợp lệ');
            }

            if (!$object->validateProducts($request->products)) {
                return $this->responseErrors('Số lượng hàng hóa không hợp lệ!');
            }

            $object->syncProducts($request->products);
            $object->syncTabs($request->get('tabs', []));
            $object->syncCosts($request->foreign_costs, $request->inland_costs, $request->supplier_costs, $request->contract_costs);
            if ($object->status == 2) {
                $message = "Yêu cầu của bạn đã được gửi";
                $object->send();
            }

            if ($object->status == 10) {
                $message = "Yêu cầu của bạn đã được gửi";
                $content = "Bạn có một yêu cầu nhập hàng cần duyệt từ" . auth()->user()->fullname;
                $url = route("productImportRequest.show", $object->id, false);
                NotificationHelper::sendNotifyWithPermission('Ban kiểm soát duyệt giá nhập hàng trả lại', $url, $content);
            }

            if ($object->status == 3) {
                $message = "Yêu cầu của bạn đã được lưu. Bạn cần gửi để yêu cầu được xử lý";
            }

            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function update(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Bạn không có quyền sửa yêu cầu này');
        };
        $rule = [
            'status' => 'required|in:2,3,10',
            'products' => 'required|array|min:1',
            'products.*.unit_id' => 'required|exists:units,id',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.detail_type' => 'required',
            'note' => 'nullable|max:255',
            'warehouse_id' => 'required_if:is_import_direct,0',
            'attachments' => 'nullable|array',
            'attachments.*' => 'required|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg',
            'inland_costs.*.cost_id' => 'required|exists:costs,id|distinct',
            'inland_costs.*.value_before_vat' => 'required|numeric|min:0|max:999999999999',
            'inland_costs.*.vat_percent' => 'required|numeric|min:0|max:100',
            'inland_costs.*.supplier_id' => 'required|exists:customers,id',
        ];
        if (isset($request->inland_costs)) {
            foreach ($request->inland_costs as $key => $inland_cost) {
                if (!$inland_cost['id']) {
                    $rule['inland_costs.'.$key.'.attachment'] = 'required|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg';
                }
            }
        }

        if ($object->type == ThisModel::MUA_HANG_NUOC_NGOAI) {
            $rule = array_merge($rule, [
                'product_arrived_notify_id' => 'required|exists:product_arrived_notifies,id',
                'exchange_rate' => 'required|numeric|min:0|max:999999|not_in:0',
                'products.*.import_tax_percent' => 'required|numeric|min:0|max:9999',
                'products.*.import_tax' => 'required|numeric|min:0|max:999999999999',
                'foreign_costs' => 'nullable|array|min:0',
                'inland_costs' => 'nullable|array|min:0',
                'foreign_costs.*.cost_id' => 'required|exists:costs,id|distinct',
                'foreign_costs.*.value' => 'required|numeric|min:0|max:999999999999',
                'foreign_costs.*.currency' => 'required',
                'foreign_costs.*.exchange_rate' => 'required|numeric|min:0|max:999999',
                // 'foreign_costs.*.attachment' => 'required_without:foreign_costs.*.id|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg',
                'supplier_costs' => 'nullable|array',
                'supplier_costs.*.cost_id' => 'required|exists:costs,id|distinct',
                'supplier_costs.*.value' => 'required|numeric|max:999999999999',
            ]);
            if (isset($request->foreign_costs)) {
                foreach ($request->foreign_costs as $key => $foreign_cost) {
                    if (!$foreign_cost['id']) {
                        $rule['foreign_costs.'.$key.'.attachment'] = 'required|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg';
                    }
                }
            }
        }

        if ($object->type == ThisModel::MUA_HANG_TRONG_NUOC) {
            $rule = array_merge($rule, [
                'product_arrived_notify_id' => 'required|exists:product_arrived_notifies,id',
                'inland_costs' => 'nullable|array|min:0',
            ]);
        }

		if ($request->type == ThisModel::NHAP_GUI) {
            $rule = array_merge($rule, [
                'customer_id' => 'required|exists:customers,id',
            ]);
        }

        if ($object->type == ThisModel::KHAC || $request->type == ThisModel::NHAP_GUI) {
            $rule = array_merge($rule, [
                'products.*.qty' => 'required|numeric|min:1|max:999999',
            ]);
        } else {
            $rule = array_merge($rule, [
                'products.*.qty' => 'required|numeric|min:0|max:999999',
            ]);
        }

        if (!$request->is_import_direct && in_array($object->type, ThisModel::getHasDeliveryTypes())) {
            $rule = array_merge($rule, [
                'transition_type' => 'required|in:1,2,3',
            ]);

            if ($request->transition_type == ThisModel::CONG_TY_VAN_CHUYEN) {
                $rule = array_merge($rule, [
                    'total_km_expected' => 'required|numeric|min:1|max:999999',
                ]);
            }
        }

        $translate =
            [
                'warehouse_id.required' => 'Bắt buộc phải chọn',
                'products.required' => 'Bắt buộc phải chọn',
                'products.array' => 'Không hợp lệ',
                'products.min' => 'Bắt buộc phải chọn',
                'products.*.qty.numeric' => 'Không hợp lệ',
                'products.*.qty.min' => 'Không hợp lệ',
                'products.*.qty.max' => 'Không được vượt quá 6 chữ số',
                'products.*.qty.required' => 'Bắt buộc nhập',
                'products.*.unit_id.required' => 'Bắt buộc nhập',
                'note.max' => 'Không được vượt quá 255 ký tự',
                'products.*.import_tax.required' => 'Bắt buộc nhập',
                'products.*.import_tax.numeric' => 'Không hợp lệ',
                'products.*.import_tax.min' => 'Không hợp lệ',
                'products.*.import_tax.max' => 'Không hợp lệ',
                'exchange_rate.required' => 'Bắt buộc nhập',
                'exchange_rate.numeric' => 'Không hợp lệ',
                'exchange_rate.min' => 'Không hợp lệ',
                'exchange_rate.not_in' => 'Không hợp lệ',
                'exchange_rate.max' => 'Không hợp lệ',
                'inland_costs.*.supplier_id.required' => 'Bắt buộc chọn',
                'inland_costs.*.cost_id.required' => 'Bắt buộc nhập',
                'inland_costs.*.cost_id.distinct' => 'Đã bị trùng',
                'inland_costs.*.value_before_vat.required' => 'Bắt buộc nhập',
                'inland_costs.*.value_before_vat.numeric' => 'Không hợp lệ',
                'inland_costs.*.value_before_vat.min' => 'Không hợp lệ',
                'inland_costs.*.value_before_vat.max' => 'Không hợp lệ',
                'inland_costs.*.vat_percent.required' => 'Bắt buộc nhập',
                'inland_costs.*.vat_percent.numeric' => 'Không hợp lệ',
                'inland_costs.*.vat_percent.min' => 'Không hợp lệ',
                'inland_costs.*.vat_percent.max' => 'Không hợp lệ',
                'inland_costs.*.attachment.required_without' => 'Bắt buộc phải chọn',
                'inland_costs.*.attachment.mimes' => 'Không hợp lệ',
                'foreign_costs.*.cost_id.required' => 'Bắt buộc nhập',
                'foreign_costs.*.cost_id.distinct' => 'Đã bị trùng',
                'foreign_costs.*.value.required' => 'Bắt buộc nhập',
                'foreign_costs.*.value.numeric' => 'Không hợp lệ',
                'foreign_costs.*.value.min' => 'Không hợp lệ',
                'foreign_costs.*.value.max' => 'Không hợp lệ',
                'foreign_costs.*.currency.required' => 'Bắt buộc nhập',
                'foreign_costs.*.exchange_rate.required' => 'Bắt buộc nhập',
                'foreign_costs.*.exchange_rate.numeric' => 'Không hợp lệ',
                'foreign_costs.*.exchange_rate.min' => 'Không hợp lệ',
                'foreign_costs.*.exchange_rate.max' => 'Không hợp lệ',
                'foreign_costs.*.attachment.required_without' => 'Bắt buộc phải chọn',
                'foreign_costs.*.attachment.mimes' => 'Không hợp lệ',
                'supplier_costs.*.cost_id.required' => 'Bắt buộc nhập',
                'supplier_costs.*.cost_id.distinct' => 'Đã bị trùng',
                'supplier_costs.*.value.required' => 'Bắt buộc nhập',
                'supplier_costs.*.value.numeric' => 'Không hợp lệ',
                'attachments.*.required' => 'Bắt buộc phải chọn',
                'attachments.*.file' => 'Không hợp lệ',
                'attachments.*.mimes' => 'Không hợp lệ',
                'transition_type.required' => 'Bắt buộc phải chọn',
                'total_km_expected.required' => 'Bắt buộc phải chọn',
                'total_km_expected.numeric' => 'Không hợp lệ',
                'total_km_expected.min' => 'Phải lớn hơn 0',
                'total_km_expected.max' => 'Không được vượt quá 6 chữ số',
            ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo yêu cầu thất bại!', $validate->errors());
        }

        if ($object->type == ThisModel::MUON_TRA_LAI) {
            foreach($request->products as $p) {
                if ($p['qty'] <= 0) continue;
                $pending = ProductImportRequestDetail::from('product_import_request_details as pird')
                    ->join('product_import_requests as pir', 'pird.parent_id', '=', 'pir.id')
                    ->where('pir.product_export_request_id', $object->product_export_request_id)
                    ->where('pir.type', ThisModel::MUON_TRA_LAI)
                    ->where('pir.is_complete', false)
                    ->where('pir.id', '!=', $object->id)
                    ->where('pird.product_id', $p['product_id'])
                    ->where('pird.qty', '>', 0)
                    ->first();
                if ($pending) {
                    return $this->responseErrors('Có hàng hóa đang trả trên yêu cầu khác!');
                }
            }
        }

        if (!$request->is_import_direct && in_array($request->type, ThisModel::getHasDeliveryTypes())) {
            if($request->transition_type == 2) {
                if(! PriceListValidDelivery::getRoadsValid()->count() && ! TanPhatDelivery::hasTanPhatDelivery()) {
                    return $this->responseErrors('Chưa có bảng giá hiệu lực và công thức vận chuyển!');
                }
            }
        }

        DB::beginTransaction();
        try {
            if ($object->type == ThisModel::KHAC) {
                $object->supplier_id = $request->supplier_id;
                $object->employee_id = $request->employee_id;
            }
			if ($request->type == ThisModel::NHAP_GUI) {
				$object->customer_id = $request->customer_id;
			}
            $object->is_import_direct = $request->is_import_direct;
            if (!$request->is_import_direct) {
                $object->warehouse_id = $request->warehouse_id;
            }
            $object->status = $request->status;
            $object->department = Auth::user()->info->department->name;
            $object->employee_phone = Auth::user()->info->telephone;
            $object->employee_email = Auth::user()->info->email;
            $object->note = $request->note;
            $object->sum_inland_cost_before_vat = $request->sum_inland_cost_before_vat;
            $object->sum_vat_inland_cost = $request->sum_vat_inland_cost;
            $object->sum_inland_cost_after_vat = $request->sum_inland_cost_after_vat;
            $object->sum_amount_after_extra = $request->sum_amount_after_extra;
            $object->sum_amount_after_extra_vat = $request->sum_amount_after_extra_vat;
            $object->sum_amount_after_extra_after_vat = $request->sum_amount_after_extra_after_vat;
            $object->sale_invoice_percent = $request->sale_invoice_percent;

            $object->sum_amount_price_buy = $request->sum_amount_price_buy;
            $object->sum_amount_price_buy_vat = $request->sum_amount_price_buy_vat;
            $object->sum_amount_price_buy_after_vat = $request->sum_amount_price_buy_after_vat;

            if ($object->is_foreign) {
                $object->exchange_rate = $request->exchange_rate;
            } else $object->exchange_rate = 1;

            $s3Client = new CmcS3Helper();
            if ($request->attachments) {
                $attachments = [$object->attachments];
                foreach($request->file('attachments') as $index => $file) {
                    $result = $s3Client->putFile($file, 'product_import_requests');
                    if ($result) array_push($attachments, $result);
                }
                $object->attachments = join(', ', $attachments);
            }

            if (!$request->is_import_direct && in_array($object->type, ThisModel::getHasDeliveryTypes())) {
                $object->transition_type = $request->transition_type;
                if ($request->transition_type == ThisModel::CONG_TY_VAN_CHUYEN) {
                    $object->total_km_expected = $request->total_km_expected;
                } else $object->total_km_expected = null;
            }

            $object->save();

            if (!$object->validateSupplierCosts($request->supplier_costs)) {
                return $this->responseErrors('Chi phí nhà cung cấp không hợp lệ');
            }

            if (!$object->validateProducts($request->products)) {
                return $this->responseErrors('Số lượng hàng hóa không hợp lệ!');
            }

            $object->syncProducts($request->products);
            $object->syncTabs($request->get('tabs', []));
            $object->syncCosts($request->foreign_costs, $request->inland_costs, $request->supplier_costs, $request->contract_costs, 'edit');

            if($object->status == 2) {
                $message = "Yêu cầu của bạn đã được gửi";
                $object->send();
            }

            if ($object->status == 10) {
                $message = "Yêu cầu của bạn đã được gửi";
                $content = "Bạn có một yêu cầu nhập hàng cần duyệt từ " . auth()->user()->fullname;
                $url = route("productImportRequest.show", $object->id);
                NotificationHelper::sendNotifyWithPermission('Ban kiểm soát duyệt giá nhập hàng trả lại', $url, $content);
            }

            if($object->status == 3) {
                $message = "Yêu cầu của bạn đã được lưu. Bạn cần gửi để yêu cầu được xử lý";
            }

            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function deleteFile(Request $request, $id) {
        $json = new stdClass();
        $req = ThisModel::findOrFail($id);
        if (!$req->canEdit()) {
            $json->success = false;
            $json->message = "Không có quyền";
            return Response::json($json);
        };
        $attachments = explode(", ", $req->attachments);
        if (!$request->file || !in_array($request->file, $attachments)) {
            $json->success = false;
            $json->message = "Không có file";
            return Response::json($json);
        }
        if (file_exists(public_path().$request->file)) unlink(public_path().$request->file);
        $attachments = array_diff($attachments, [$request->file]);
        $req->attachments = join(", ", $attachments);
        $req->save();
        $json->success = true;
        $json->message = "Xóa thành công";
        $json->data = $req;
        return Response::json($json);
    }

    public function getDataForWarehouseImportRequest(Request $request, $id) {
        $json = new stdClass();
        $json->success = true;
        $object = ThisModel::findOrFail($id);
        if (!$object->canApprove()) {
            $json->success = false;
            $json->message = "Không thể chọn phiếu này";
            return Response::json($json);
        }
        $json->data = ThisModel::getDataForWarehouseImportRequest($id);
        return Response::json($json);
    }

    public function print($id) {
        $req = ThisModel::where('id', $id)->firstOrFail();
        if (!$req->canView()) return view('not_found');
        $template = ReportTemplate::where('id', ReportTemplate::YEU_CAU_NHAP_HANG)->firstOrFail();
        $template = fillReport($template->template, $req->print_data);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function deny(Request $request, $id)
    {
        $json = new stdClass();
        $req = ThisModel::findOrFail($id);
        if (!$req->canDeny()) {
            $json->success = false;
            $json->message = "Không đủ quyền!";
            return Response::json($json);
        }
        $rule = [
            'comment' => 'required|max:255'
        ];

        $translate =
            [
                'comment.required' => 'Bắt buộc phải nhập',
                'comment.max' => 'Không được vượt quá 255 ký tự'
            ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Thao tác thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {

            $req->approver_id = Auth::user()->id;
            $req->rejected_time = Carbon::now();
            $req->comment = $request->comment;
            $req->status = 3;
            $req->save();

            $notification = new Notification();
            $notification->url = route("productImportRequest.show", $req->id, false);
            $notification->content = Auth::user()->fullname.' vừa từ chối yêu cầu nhập hàng: <b>'.$req->code.'</b>';
            $notification->status = 0;
            $notification->receiver_id = $req->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_".$req->created_by, messageFromNotification($notification));
            Redis::publish("ke_toan_only_".$req->warehouse_id, $req->activity_message);

            $json->success = true;
            $json->message = "Thao tác thành công!";
            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function controlBoardApprove(Request $request, $id)
    {
        $req = ThisModel::findOrFail($id);
        if (!$req->canControlBoardApprove()) {
            return $this->responseErrors('Không đủ quyền');
        }

        $rule = [
            'products.*.price_buy_approve' => 'required|numeric|min:0'
        ];

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Thao tác thất bại!', $validate->errors());
        }

        $req->status = 2;
        $req->control_board_manager_comment = $request->control_board_manager_comment;
        $req->send();
        $req->save();

        foreach ($request->products as $product) {
            $import_product = ProductImportRequestDetail::query()
                ->where('product_id', $product['product_id'])
                ->where('parent_id', $req->id)->where('unit_id', $product['unit_id'])->first();

            if ($import_product) {
                $import_product->price_buy_approve = $product['price_buy_approve'] ?? 0;
                $import_product->amount_price_buy_approve = $product['amount_price_buy_approve'] ?? 0;
                $import_product->save();
            }
        }

        return $this->responseSuccess('', 'Thao tác thành công');
    }

    public function boardOfManagerApprove(Request $request, $id)
    {
        $req = ThisModel::findOrFail($id);
        if (!$req->canBoardOfManagerApprove()) {
            return $this->responseErrors('Không đủ quyền');
        }

        $rule = [
            'products.*.price_buy_approve' => 'required|numeric|min:0'
        ];

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Thao tác thất bại!', $validate->errors());
        }

        $req->board_of_manager_comment = $request->board_of_manager_comment;
        $req->status = 2;
        $req->send();
        $req->save();
        foreach ($request->products as $product) {
            $import_product = ProductImportRequestDetail::query()
                ->where('product_id', $product['product_id'])
                ->where('parent_id', $req->id)->where('unit_id', $product['unit_id'])->first();

            if ($import_product) {
                $import_product->price_buy_approve = $product['price_buy_approve'] ?? 0;
                $import_product->amount_price_buy_approve = $product['amount_price_buy_approve'] ?? 0;
                $import_product->save();
            }
        }

        return $this->responseSuccess('', 'Thao tác thành công');
    }

    public function switchBoardManager(Request $request, $id)
    {
        $req = ThisModel::findOrFail($id);
        if (!$req->canControlBoardApprove()) {
            return $this->responseErrors('Không đủ quyền');
        }
        $rule = [
            'products.*.price_buy_approve' => 'required|numeric|min:0'
        ];

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Thao tác thất bại!', $validate->errors());
        }
        $req->control_board_manager_comment = $request->control_board_manager_comment;
        $req->status = 11;
        $req->save();

        foreach ($request->products as $product) {
            $import_product = ProductImportRequestDetail::query()
                ->where('product_id', $product['product_id'])
                ->where('parent_id', $req->id)->where('unit_id', $product['unit_id'])->first();

            if ($import_product) {
                $import_product->price_buy_approve = $product['price_buy_approve'] ?? 0;
                $import_product->amount_price_buy_approve = $product['amount_price_buy_approve'] ?? 0;
                $import_product->save();
            }
        }

        $content = "Bạn có một yêu cầu nhập hàng cần duyệt từ" . $req->employee_create->fullname;
        $url = route("productImportRequest.show", $req->id, false);
        NotificationHelper::sendNotifyWithPermission('BGD duyệt giá nhập hàng trả lại', $url, $content);

        return $this->responseSuccess('', 'Thao tác thành công');
    }

    public function boardOfManagerReject(Request $request, $id)
    {
        $req = ThisModel::findOrFail($id);
        if (!$req->canBoardOfManagerApprove()) {
            return $this->responseErrors('Không đủ quyền');
        }
        $rule = [
            'board_of_manager_comment' => 'required|max:255'
        ];

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Thao tác thất bại!', $validate->errors());
        }
        $req->status = 3;
        $req->board_of_manager_comment = $request->board_of_manager_comment;
        $req->save();

        $content = "Yêu cầu nhập hàng đã bị từ chối bởi " . auth()->user()->fullname;
        $url = route("productImportRequest.show", $req->id, false);
        NotificationHelper::sendNotify($req->created_by, $url, $content);

        return $this->responseSuccess('', 'Thao tác thành công');
    }

    public function controlBoardManagerReject(Request $request, $id)
    {
        $req = ThisModel::findOrFail($id);
        if (!$req->canControlBoardApprove()) {
            return $this->responseErrors('Không đủ quyền');
        }
        $rule = [
            'control_board_manager_comment' => 'required|max:255'
        ];

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Thao tác thất bại!', $validate->errors());
        }
        $req->status = 3;
        $req->control_board_manager_comment = $request->control_board_manager_comment;
        $req->save();

        $content = "Yêu cầu nhập hàng đã bị từ chối bởi " . auth()->user()->fullname;
        $url = route("productImportRequest.show", $req->id, false);
        NotificationHelper::sendNotify($req->created_by, $url, $content);

        return $this->responseSuccess('', 'Thao tác thành công');
    }

    public function cancel($id)
    {
        $object = ThisModel::findOrFail($id);

        if ($object->canCancel()) {
            $object->status = 6;
            $object->is_complete = true;
            $object->save();
            $message = array(
                "message" => "Hủy thành công!",
                "alert-type" => "success"
            );
        } else {
            $message = array(
                "message" => "Không thể hủy!",
                "alert-type" => "warning"
            );
        }

        return redirect()->back()->with($message);
    }

    public function getDataForSupplierReturn(Request $request, $id) {
        $json = new stdClass();
        $json->success = true;
        $object = ThisModel::findOrFail($id);
        if (!$object->canSupplierReturn()) {
            $json->success = false;
            $json->message = 'Yêu cầu này đã được nhập trả lại. Bạn không thể trả hàng cho yêu cầu này.';
            return Response::json($json);
        }
        $json->data = ThisModel::getDataForReturn($id);
        return Response::json($json);
    }

    public function history($id)
    {
        $object = ThisModel::findOrFail($id);

        $versions = ProductImportRequestVersion::where('product_import_request_id', $id)
            ->select(['id', 'created_at as time', 'product_import_request_id', 'employee_id'])
            ->with([
                'histories',
                'user' => function($q) {
                    $q->with([
                        'info' => function($q1) {
                            $q1->select(['id', 'fullname', 'image']);
                        }
                    ])->select(['id', 'employee_info_id', 'image']);
                }
            ])
            ->orderBy('id', 'DESC')
            ->get();

        return view($this->view.'.history',  compact(['versions', 'object']));
    }

    public function getDataForProductImport ($pir_id) {
        /** @var ProductImportRequest $object */
        $object = ProductImportRequest::query()->find($pir_id);
        if (!$object->canProductImport()) {
            return $this->responseErrors('Không có quyền!');
        }
        $data = ProductImportRequest::getDataForProductImport($pir_id);
        return $this->responseSuccess($data);
    }

}
