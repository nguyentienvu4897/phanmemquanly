<?php

namespace App\Http\Controllers\Warehouse;

use App\Employee;
use App\ExcelExports\WarehouseImportExcel;
use App\Helpers\CmcS3Helper;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Notification;
use App\Model\Common\ReportTemplate;
use App\Model\Order\BuyContractProductDetail2;
use App\Model\Order\InvoiceProductDetail2;
use App\Model\Order\OrderRequestProduct2;
use App\Model\Order\RootOrderRequestProductDetail;
use App\Model\Product\Group;
use App\Model\Product\ProductUnit;
use App\Model\Product\Unit;
use App\Model\Sale\Supplier;
use App\Model\Warehouse\ActivityHasDeliveryTrip;
use App\Model\Warehouse\DeliveryTrip;
use App\Model\Warehouse\OrderImportRequestProduct;
use App\Model\Warehouse\Position;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductImportRequest;
use App\Model\Warehouse\TmpWarehouseImportLot;
use App\Model\Warehouse\TmpWarehouseImportLotDetail;
use App\Model\Warehouse\Warehouse;
use App\Model\Warehouse\WarehouseImport as ThisModel;
use App\Model\Warehouse\WarehouseImportLot;
use App\Model\Warehouse\WarehouseImportLotDetail;
use App\Model\Warehouse\WarehouseImportRequest;
use App\Model\Warehouse\WarehouseImportTab;
use App\Model\Warehouse\WarehouseReExport;
use App\Model\Warehouse\ArrangeGood;
use App\Model\Sale\Customer;
use App\Model\Warehouse\ExcShortageWarehouseImportLot;
use App\Model\Warehouse\ExcShortageWarehouseImport;
use App\Model\Warehouse\WarehouseImport;
use App\Model\Warehouse\WarehouseImportExportArrangeDelivery;
use App\Model\Warehouse\WarehouseImportExportArrangeDeliveryExecutor;
use App\Product;
use Auth;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use League\Flysystem\Exception;
use phpDocumentor\Reflection\Types\This;
use Response;
use stdClass;
use Validator;
use Yajra\DataTables\DataTables;

class WarehouseImportsController extends Controller
{

    use ResponseTrait;

    protected $view = 'warehouse.warehouse_imports';
    // Tạo phiếu nhập kho
    public function create(Request $request) {
        $employees = Employee::getAll();
        $arrangeDeliveries = ArrangeGood::where('company_id', auth()->user()->info->company_id)->get();
        $supplies = Supplier::getForSelect();
        return view($this->view.'.create', compact(['employees', 'arrangeDeliveries', 'supplies']));
    }

    public function all() {
        $created_by = ThisModel::leftJoin('employees', 'employees.id', '=', 'warehouse_imports.created_by')
        ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
        ->select(['employees.id', 'employee_infos.fullname as name'])
        ->distinct()
        ->get();
        $approver = ThisModel::leftJoin('employees', 'employees.id', '=', 'warehouse_imports.approver_id')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        $supplier = ThisModel::where('supplier_id', '!=', null)
            ->leftJoin('customers', 'customers.id', '=', 'warehouse_imports.supplier_id')
            ->select(['customers.id', 'customers.fullname as name'])
            ->distinct()
            ->get();
        $warehouses = Warehouse::all();
        return view($this->view.'.all', compact(['created_by', 'approver', 'supplier', 'warehouses']));
    }

    public function discrepancy() {
        $created_by = ThisModel::leftJoin('employees', 'employees.id', '=', 'warehouse_imports.created_by')
        ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
        ->select(['employees.id', 'employee_infos.fullname as name'])
        ->distinct()
        ->get();
        $approver = ThisModel::leftJoin('employees', 'employees.id', '=', 'warehouse_imports.approver_id')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        $supplier = ThisModel::where('supplier_id', '!=', null)
            ->leftJoin('customers', 'customers.id', '=', 'warehouse_imports.supplier_id')
            ->select(['customers.id', 'customers.fullname as name'])
            ->distinct()
            ->get();
        $warehouses = Warehouse::all();
        return view($this->view.'.discrepancy', compact(['created_by', 'approver', 'supplier', 'warehouses']));
    }

    public function arrange(Request $request, $id) {
        $tmp_lots = TmpWarehouseImportLot::where('parent_id', $id)->pluck('id')->toArray();
        $data = ThisModel::where('id', $id)->with([
            'warehouse_import_request' => function($q) {
                $q->with([
                    'employee_create' => withInfo()
                    ]);
            },
            'warehouse' => function($q) {
                $q->select(['id', 'code', 'name']);
            },
            'employee_create' => withInfo()
            ])
            ->firstOrFail();
        if (!$data->canArrange()) return view('not_found');
        $employees = Warehouse::getStockers($data->warehouse_id);
        $items = TmpWarehouseImportLotDetail::whereIn('parent_id', $tmp_lots)
            ->with(['parent'])
            ->orderBy('parent_id', 'ASC')
            ->get();
        return view($this->view.'.arrange', compact(['items', 'data', 'employees']));
    }

    public function index(Request $request) {
        $type = $request->get('type', 'index');
        $created_by = ThisModel::leftJoin('employees', 'employees.id', '=', 'warehouse_imports.created_by')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        $approver = ThisModel::leftJoin('employees', 'employees.id', '=', 'warehouse_imports.approver_id')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        $supplier = ThisModel::where('supplier_id', '!=', null)
            ->leftJoin('customers', 'customers.id', '=', 'warehouse_imports.supplier_id')
            ->select(['customers.id', 'customers.fullname as name'])
            ->distinct()
            ->get();
        $warehouses = Warehouse::all();
        return view($this->view.'.index', compact(['created_by', 'approver', 'supplier', 'warehouses', 'type']));
    }

    public function forAccounting() {
        $created_by = ThisModel::leftJoin('employees', 'employees.id', '=', 'warehouse_imports.created_by')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        $approver = ThisModel::leftJoin('employees', 'employees.id', '=', 'warehouse_imports.approver_id')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        $supplier = ThisModel::where('supplier_id', '!=', null)
            ->leftJoin('customers', 'customers.id', '=', 'warehouse_imports.supplier_id')
            ->select(['customers.id', 'customers.fullname as name'])
            ->distinct()
            ->get();
        $warehouses = Warehouse::all();
        return view($this->view.'.forAccounting', compact(['created_by', 'approver', 'supplier', 'warehouses']));
    }

    public function getWareHouseImportLot(Request $request, $product_id) {
        $json = new stdClass();
        $warehouse_import_lots = WareHouseImportLot::where('product_id', $product_id)
                                                    ->with(['parent'])->get();
        $warehouse_import_lot_unit_ids = $warehouse_import_lots->pluck('unit_id');
        $units = Unit::join('product_units', 'product_units.unit_id', 'units.id')->where('units.status', 1)
                        ->where('product_units.product_id', $product_id)->select("units.*")->get();
        $group = Group::join('products', 'products.group_id', 'groups.id')
                        ->where('products.id', $product_id)->first();
        $barcode_template_type = $group->barcode_template_type;
        $suppliers = Supplier::where('status', 1)->select(['id', 'short_name', 'fullname'])->get();
        $json->success = true;
        $json->currentYear = date('Y');
        $json->warehouse_import_lots = $warehouse_import_lots;
        $json->suppliers = $suppliers;
        $json->units = $units;
        $json->barcode_template_type = $barcode_template_type;
        return Response::json($json);
    }

    // Hàm phân trang, search cho datatable
	public function searchData(Request $request)
	{
		$objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                $result = '<div>';
                if ($object->step == ThisModel::DANG_NHAP || !$object->step) $result .= '<a href="'.route('warehouseImport.show', $object->id).'">'.$object->code.'</a>';
                if ($object->step == ThisModel::DANG_XEP) $result .= '<a href="'.route('warehouseImport.arrange', $object->id).'">'.$object->code.'</a>';
                $result .= '</div>';
                if ($object->parent_warehouse_import) {
                    $result = $result.'<small><i>Nhập lại cho phiếu <a href="'.route('warehouseImport.show', $object->parent_warehouse_import_id) .'"><small>'.$object->parent_warehouse_import->code .'</small></a></i></small>';
                }
                return $result;
            })
            ->editColumn('supplier', function ($object) {
                return $object->supplier ? $object->supplier->fullname : '';
            })
            ->editColumn('warehouse_import_request', function ($object) {
                if ($object->warehouse_import_request_id)
                    return '<a href="'.route('warehouseImportRequest.show', $object->warehouse_import_request_id).'">'.$object->warehouse_import_request->code.'</a>';
            })
            ->editColumn('requester', function ($object) {
                if ($object->type == ThisModel::NHAP_GHEP) {
                    $product_export = ProductExport::query()->with(['employee_create.info'])->where('join_export_request_id', $object->join_export_request_id)->first();
                    if ($product_export) return $product_export->employee_create->info->department->code.'-'.$product_export->employee_create->fullname;
                    else return '';
                }

                if ($object->warehouse_import_request) return $object->warehouse_import_request->employee_create->info->department->code.' - '.$object->warehouse_import_request->employee_create->fullname;
            })
            ->editColumn('product_import_requester', function ($object) {
                if ($object->warehouse_import_request_id && $object->warehouse_import_request->product_import_request) {
                    if ($object->type == ThisModel::NHAP_DIEU_CHUYEN_KHO_CHI_NHANH) {
                        return  $object->warehouse_import_request->product_import_request->product_export_request->employee_create->info->department->code.' - '.$object->warehouse_import_request->product_import_request->product_export_request->employee_create->fullname;
                    }
                    return $object->warehouse_import_request->product_import_request->employee_create->info->department->code.' - '.$object->warehouse_import_request->product_import_request->employee_create->fullname;
                }
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y H:i");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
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
            ->addColumn('step', function ($object) {
                if ($object->step == ThisModel::DANG_NHAP && $object->status != 3) {
                    return '<span class="badge badge-success">Hoàn thành nhập kho</span>';
                } else if ($object->step == ThisModel::DANG_NHAP) {
                    return '<span class="badge badge-warning">Đang nhập kho</span>';
                } else if ($object->step == ThisModel::DANG_XEP) {
                    return '<span class="badge badge-info">Đang đi xếp hàng</span>';
                }
            })
            ->editColumn('status', function ($object) {
                if ($object->status == 1) {
                    return '<span class="badge badge-success">Đã hạch toán</span>';
                } else if ($object->status == 2) {
                    return '<span class="badge badge-danger">Chờ duyệt</span>';
                } else if ($object->status == 3) {
                    return '<span class="badge badge-danger">Đang tạo</span>';
                } else if ($object->status == 4) {
                    return '<span class="badge badge-danger">Không duyệt</span>';
                } else if ($object->status == 5) {
                    return '<span class="badge badge-danger">Đã xuất lại</span>';
                } else if ($object->status == 6) {
                    return '<span class="badge badge-info">Đã nhập lại</span>';
                } else if ($object->status == 7) {
                    return '<span class="badge badge-success">Đang hạch toán</span>';
                } else if ($object->status == 8) {
                    return '<span class="badge badge-danger">Đã hủy</span>';
                }
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canArrange()) {
                    $result = $result.' <a href="'.route('warehouseImport.arrange', $object->id).'" class="dropdown-item" title="Phiếu xếp hàng"><i class="fa fa-angle-right"></i> Phiếu xếp hàng</a>';
                }
                if ($object->canEdit()) {
                    $text = "Sửa phiếu";
                    if ($object->step == ThisModel::DANG_XEP) $text = "Nhập kho";
                    $result = $result.' <a href="'.route('warehouseImport.edit', $object->id).'" class="dropdown-item" title="'.$text.'"><i class="fa fa-angle-right"></i> '.$text.'</a>';
                }
                if ($object->canApprove()) {
                    $result = $result.' <a href="'.route('productImport.create').'?warehouse_import_id='.$object->id.'" class="dropdown-item" title="Tạo phiếu nhập hàng"><i class="fa fa-angle-right"></i>Tạo phiếu nhập hàng</a>';
                }
                if ($object->canReExport()) {
                    $result = $result.' <a href="'.route('warehouseReExport.create').'?warehouse_import_id='.$object->id.'" class="dropdown-item" title="Tạo phiếu xuất lại"><i class="fa fa-angle-right"></i> Tạo phiếu xuất lại</a>';
                }
                if ($object->canReImport()) {
                    $result = $result.' <a href="'.route('warehouseImport.reImport', $object->id).'" class="dropdown-item" title="Tạo phiếu nhập lại"><i class="fa fa-angle-right"></i> Tạo phiếu nhập lại</a>';
                }
                if ($object->canCancel()) {
                    $result = $result.' <a href="'.route('warehouseImport.cancel', $object->id).'" class="dropdown-item confirm" title="Hủy"><i class="fa fa-angle-right"></i> Hủy</a>';
                }
                $result = $result.' <a href="'.route('warehouseImport.print', $object->id).'" class="dropdown-item" title="In phiếu"><i class="fa fa-angle-right"></i> In phiếu</a>';
                $result = $result.' <a href="'.route('warehouseImport.barcode', $object->id).'" class="dropdown-item" title="In barcode"><i class="fa fa-angle-right"></i> In barcode</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'warehouse_import_request', 'status', 'action', 'step'])
            ->addIndexColumn()
            ->make(true);
    }

     // Hàm phân trang, search cho datatable
	public function searchDataDiscrepancy(Request $request)
	{
		$objects = ThisModel::searchByDiscrepancyFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                $result = '<div>';
                if ($object->step == ThisModel::DANG_NHAP || !$object->step) $result .= '<a href="'.route('warehouseImport.show', $object->id).'">'.$object->code.'</a>';
                if ($object->step == ThisModel::DANG_XEP) $result .= '<a href="'.route('warehouseImport.arrange', $object->id).'">'.$object->code.'</a>';
                $result .= '</div>';
                if ($object->parent_warehouse_import) {
                    $result = $result.'<small><i>Nhập lại cho phiếu <a href="'.route('warehouseImport.show', $object->parent_warehouse_import_id) .'"><small>'.$object->parent_warehouse_import->code .'</small></a></i></small>';
                }
                return $result;
            })
            ->editColumn('supplier', function ($object) {
                return $object->supplier ? $object->supplier->fullname : '';
            })
            ->editColumn('warehouse_import_request', function ($object) {
                if ($object->warehouse_import_request_id)
                    return '<a href="'.route('warehouseImportRequest.show', $object->warehouse_import_request_id).'">'.$object->warehouse_import_request->code.'</a>';
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('requester', function ($object) {
                if ($object->type == ThisModel::NHAP_GHEP) {
                    $product_export = ProductExport::query()->with(['employee_create.info'])->where('join_export_request_id', $object->join_export_request_id)->first();
                    if ($product_export) return $product_export->employee_create->info->department->code.'-'.$product_export->employee_create->fullname;
                    else return '';
                }
                if ($object->warehouse_import_request) return $object->warehouse_import_request->employee_create->info->department->code.' - '.$object->warehouse_import_request->employee_create->fullname;
            })
            ->editColumn('product_import_requester', function ($object) {
                if ($object->warehouse_import_request_id && $object->warehouse_import_request->product_import_request) {
                    return $object->warehouse_import_request->product_import_request->employee_create->info->department->code.' - '.$object->warehouse_import_request->product_import_request->employee_create->fullname;
                }
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canExc()) {
                    $result = $result.' <a href="'.route('warehouseImport.excShortage.create').'?warehouse_import_id='.$object->id.'" class="dropdown-item" title="Báo hàng thừa thiếu"><i class="fa fa-angle-right"></i>Báo hàng thừa thiếu</a>';
                }
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'warehouse_import_request', 'status', 'action', 'step'])
            ->addIndexColumn()
            ->make(true);
    }

    public function discrepancyPrintList(Request $request) {
        $objects = ThisModel::searchByDiscrepancyFilter($request)->get();
        $result['CHI_TIET'] = ThisModel::discrepancyPrintList($objects);
        $result['HEADER'] = Auth::user()->info->company->header;

        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_PHIEU_NHAP_KHO_CHO_BAO_THUA_THIEU)->firstOrFail();
        $template = fillReport($template->template,$result);
        $template = clearNull($template);
        return view('print_landscape', compact('template'));
    }

    public function discrepancyExportList(Request $request) {
        $objects = ThisModel::searchByDiscrepancyFilter($request)->get();
        $result['CHI_TIET'] = ThisModel::discrepancyPrintList($objects, 'export');
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'DANH SÁCH PHIẾU NHẬP KHO CHỜ BÁO THỪA THIẾU';
        $result['COLSPAN'] = 9;

        return (new WarehouseImportExcel())
            ->forData($result)
            ->download('danh_sach_phieu_nhap_kho_cho_bao_thua_thieu.xlsx');
    }


    public function edit(Request $request, $id) {
        $import = ThisModel::findOrFail($id);
        if (!$import->arrange_finished) {
            $message = array(
                "message" => "Chưa hoàn thành xếp hàng!",
                "alert-type" => "warning"
            );
            return redirect()->back()->with($message);
        }
        if (!$import->canEdit()) return view('not_found');
        $data = ThisModel::getDataForEdit($id);

        $canChangeTransportType = true;

        foreach($data['trips'] as $t) {
            if ($t['trip']['status'] == 3 ) {
                $canChangeTransportType = false;
                break;
            }
        }

        $data['canChangeTransportType'] = $canChangeTransportType;

        $employees = Employee::getAll();
        $arrangeDeliveries = ArrangeGood::where('company_id', auth()->user()->info->company_id)->get();
        $supplies = Supplier::getForSelect();

        return view($this->view.'.edit', compact(['data', 'import', 'employees', 'arrangeDeliveries', 'supplies']));
    }

    public function show(Request $request, $id) {
        $import = ThisModel::findOrFail($id);
        if (!$import->canView()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        $employees = Employee::getAll();
        $arrangeDeliveries = ArrangeGood::all();
        $supplies = Supplier::getForSelect();

        return view($this->view.'.show', compact(['data', 'import', 'employees', 'arrangeDeliveries', 'supplies']));
    }

    public function getDataForShow(Request $request, $id) {
        $json = new stdClass();
        $json->success = true;
        $json->data = ThisModel::getDataForShow($id);
        return Response::json($json);

    }

    public function barcode(Request $request, $id) {
        $import = ThisModel::findOrFail($id);
        if (!$import->canView()) return view('not_found');
        $data = ThisModel::getDataForBarcode($id);
        $has_barcode_template_2 = $import->has_barcode_template_2;
        $has_barcode_template_1 = $import->has_barcode_template_1;
        $year = date('Y');
        $suppliers = Supplier::where('status', 1)->get();
        $units = Unit::where('status', 1)->get();
        return view($this->view.'.barcode', compact(['data', 'import', 'year', 'suppliers', 'units', 'has_barcode_template_2', 'has_barcode_template_1']));
    }

    public function store(Request $request) {
        $rule = [
            'warehouse_import_request_id' => [
                'required',
                'exists:warehouse_import_requests,id'
            ],
            'status' => 'required|in:3',
            'note' => 'nullable|max:255',
            'shipper' => 'required|max:255',
            'lots' => 'required|array|min:1',
            'lots.*.product_id' => 'required|exists:products,id',
            'lots.*.unit_id' => 'required|exists:units,id',
            'lots.*.detail_type' => 'required',
            'lots.*.details' => 'required|array|min:1',
            'lots.*.details.*.qty' => 'required|numeric|min:0|max:999999',
            'lots.*.details.*.position_id' => 'required|exists:positions,id',
        ];

        if (isset($request->arrange_delivery['rent_type'])) {
            $rule = array_merge($rule, [
                'arrange_delivery.arrange_type' =>'required',
                'arrange_delivery.weight' => 'required|numeric|min:0|not_in:0'
            ]);
        }

        if ($request->arrange_delivery['rent_type'] == 1) {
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

        if ($request->arrange_delivery['rent_type'] == 2) {
            $rule = array_merge($rule, [
                'arrange_delivery.supplier_id' => 'required',
            ]);
        }

        if ($request->transition_type == 2) {
            $rule = array_merge($rule, [
                'trips' => 'required|array|min:1',
                'trips.*.delivery_trip_id' => 'required|exists:delivery_trips,id|distinct'
            ]);
        }

        $translate =
            [
                'warehouse_import_request_id.required' => 'Bắt buộc phải chọn',
                'note.max' => 'Không được vượt quá 255 ký tự',
                'shipper.required' => 'Bắt buộc phải nhập',
                'shipper.max' => 'Không được vượt quá 255 ký tự',
                'lots.*.details.required' => 'Bắt buộc phải nhập',
                'lots.*.details.min' => 'Bắt buộc phải nhập',
                'lots.*.details.*.qty.required' => 'Bắt buộc phải nhập',
                'lots.*.details.*.qty.min' => 'Bắt buộc phải nhập',
                'lots.*.details.*.qty.max' => 'Không hợp lệ',
                'lots.*.details.*.position_id.required' => 'Bắt buộc phải nhập',
                'trips.required' => 'Bắt buộc phải nhập',
                'trips.min' => 'Bắt buộc phải nhập',
                'trips.*.delivery_trip_id.required' => 'Bắt buộc phải nhập',
                'trips.*.delivery_trip_id.distinct' => 'Không được chọn trùng',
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
            $json->message = "Tạo thất bại!";
            return Response::json($json);
        }

        $parent = WarehouseImportRequest::where('id', $request->warehouse_import_request_id)->firstOrFail();
        if (!$parent->canApprove()) {
            $json->success = false;
            $json->message = "Không đủ quyền!";
            return Response::json($json);
        }

        $inventory = $this->checkInventory($request->lots, $parent->warehouse_id);
        if ($inventory) {
            $json->success = false;
            $json->message = "Hàng ".$inventory->name." đang kiểm kho!";
            return Response::json($json);
        }

        $position_inventory = $this->checkPositionInventory($request->lots);
        if (!$position_inventory->success) return Response::json($position_inventory);

        // check 1 hang hoa khong được có 2 vị trí trùng nhau
        $status = true;
        foreach ($request->lots as $lot) {
            $arr_position_ids = [];
            foreach($lot['details'] as $detail) {
                if (in_array($detail['position_id'], $arr_position_ids)) {
                    $status = false;
                    break;
                } else {
                    array_push($arr_position_ids, $detail['position_id']);
                }
            }
        }
        if (!$status) {
            return $this->responseErrors('Hàng hóa có vị trị trùng nhau');
        }
        DB::beginTransaction();
        try {
            $object = new ThisModel();
            $object->code = randomString(20);
            $object->type = $parent->type;
            $object->contract_id = $parent->contract_id;
            $object->service_contract_id = $parent->service_contract_id;
            $object->wr_service_contract_id = $parent->wr_service_contract_id;
            $object->firm_contract_id = $parent->firm_contract_id;
            $object->firm_contract_tab_id = $parent->firm_contract_tab_id;
            $object->customer_id = $parent->customer_id;
            $object->warehouse_import_request_id = $request->warehouse_import_request_id;
            $object->department = Auth::user()->info->department->name;
            $object->employee_phone = Auth::user()->info->telephone;
            $object->employee_email = Auth::user()->info->email;
            $object->supplier_id = $parent->supplier_id;
            $object->warehouse_id = $parent->warehouse_id;
            $object->shipper = $request->shipper;
            $object->note = $request->note;
            $object->status = 3;
            $object->step = ThisModel::DANG_XEP;
            if ($parent->product_import_request) {
                $object->transition_type = $request->transition_type;
                $object->total_km_expected = $parent->product_import_request->total_km_expected;
            } else {
                $object->transition_type = ProductImportRequest::TU_VAN_CHUYEN;
            }
            $object->save();

            $object->generateCode();

            if ($request->arrange_delivery['rent_type']) {
                $warehouse_arrange_delivery = new WarehouseImportExportArrangeDelivery();
                $arrange_delivery = ArrangeGood::where('id', $request->arrange_delivery['arrange_type'])->first();
                $warehouse_arrange_delivery->fill($request->arrange_delivery);
                $warehouse_arrange_delivery->parent_id = $object->id;
                $warehouse_arrange_delivery->request_id = $request->warehouse_import_request_id;
                $warehouse_arrange_delivery->type = WarehouseImportExportArrangeDelivery::TYPES[1]['type'];
                $warehouse_arrange_delivery->type_name = WarehouseImportExportArrangeDelivery::TYPES[1]['type_name'];
                if ($request->arrange_delivery['rent_type'] == 1) {
                    $warehouse_arrange_delivery->rent_type_name = 'Công ty';
                } elseif ($request->arrange_delivery['rent_type'] == 2) {
                    $warehouse_arrange_delivery->rent_type_name = 'Thuê ngoài';
                }
                $warehouse_arrange_delivery->arrange_type_name = $arrange_delivery->type_name;
                $warehouse_arrange_delivery->save();

                if ($request->executors) {
                    foreach ($request->executors as $key => $exe) {
                        $warehouse_arrange_delivery_executor = new WarehouseImportExportArrangeDeliveryExecutor();
                        $warehouse_arrange_delivery_executor->parent_id = $object->id;
                        $warehouse_arrange_delivery_executor->warehouse_import_export_arrange_delivery_id = $warehouse_arrange_delivery->id;
                        $warehouse_arrange_delivery_executor->employee_id = $exe['employee_id'];
                        $warehouse_arrange_delivery_executor->employee_name = $exe['employee_name'];
                        $warehouse_arrange_delivery_executor->employee_price = $exe['employee_price'];
                        $warehouse_arrange_delivery_executor->type = $warehouse_arrange_delivery->type;
                        $warehouse_arrange_delivery_executor->type_name = $warehouse_arrange_delivery->type_name;

                        $warehouse_arrange_delivery_executor->save();
                    }
                }
            }

            if ($object->transition_type == ThisModel::CONG_TY_VAN_CHUYEN) {
                $trip_valid = $object->syncTrips($request->trips);
                if (!$trip_valid) {
                    DB::rollBack();
                    $json->success = false;
                    $json->message = "Chuyến xe không hợp lệ";
                    return Response::json($json);
                }
            }

			// Check xem trong ds hàng gửi lên có hàng nào k thuộc đề nghị k và đồng bộ ds hàng
            $products_qty = [];
            foreach ($request->lots as $l) {
                $lot = null;
                foreach($parent->products as $product) {
                    if (isset($l['product_import_request_detail_id'])) {
                        if ($l['product_import_request_detail_id'] == $product->product_import_request_detail_id) {
                            $lot = $l;
                            break;
                        }
                    } else if ($l['product_id'] == $product->product_id && $l['unit_id'] == $product->unit_id && $l['detail_type'] == $product->detail_type) {
                        $lot = $l;
                        break;
                    }
                }
                if ($lot && count($lot['details'])) {
                    $l = new TmpWarehouseImportLot();
                    $l->product_id = $product->product_id;
                    $l->unit_id = $product->unit_id;
                    $l->product_name = $product->product_name;
                    $l->model_name = $product->model_name;
                    $l->unit_name = $product->unit_name;
                    $l->brand_name = $product->brand_name;
                    $l->code = $product->code;
                    $l->request_qty = $product->qty;
                    $l->detail_type = $product->detail_type;
                    $l->product_import_request_detail_id = $product->product_import_request_detail_id;
                    $l->order_import_product_id = $product->order_import_product_id;
                    $l->order_import_detail_id = $product->order_import_detail_id;
                    $l->inland_notify_detail_id = $product->inland_notify_detail_id;
                    $l->rule_inland_notify_detail_id = $product->rule_inland_notify_detail_id;
                    $qty = 0;
                    foreach($lot['details'] as $d) {
                        $qty += $d['qty'];
                    }
                    $l->qty = $qty;
                    $product_unit = ProductUnit::where('product_id', $product->product_id)
                        ->where('unit_id', $product->unit_id)->firstOrFail();
                    $l->unit_coefficient = $product_unit->unit_coefficient;
                    $l->parent_id = $object->id;
                    $l->save();
                    if (!isset ($products_qty[$product->product_id.'|'.$product->unit_id])) {
                        $products_qty[$product->product_id.'|'.$product->unit_id] = 0;
                    }
                    foreach($lot['details'] as $d) {
                        $position = Position::findOrFail($d['position_id']);
                        $detail = new TmpWarehouseImportLotDetail();
                        $detail->product_id = $product->product_id;
                        $detail->qty = $d['qty'];
                        $detail->position_id = $d['position_id'];
                        $detail->position_code = $position->code;
                        $detail->index = 0;
                        $detail->parent_id = $l->id;
                        $detail->save();

                        $products_qty[$product->product_id.'|'.$product->unit_id] += intval($d['qty']);
                    }
                } else {
                    DB::rollBack();
                    $json->success = false;
                    $json->message = "Dữ liệu không khớp";
                    return Response::json($json);
                }
            }

            if ($request->tabs) {
                $tabs = $request->tabs;
                $tab_products_qty = [];
                foreach ($tabs as $tab) {
                    if (isset($tab['products'])) {
                        foreach ($tab['products'] as $product) {
                            $key = $product['product_id'] . '|' . $product['unit_id'];
                            if (!isset($tab_products_qty[$key])) {
                                $tab_products_qty[$key] = 0;
                            }
                            $tab_products_qty[$key] += $product['qty'];
                        }
                    }
                }
                if(array_diff($tab_products_qty, $products_qty) || array_diff($products_qty, $tab_products_qty)) {
                    DB::rollBack();
                    $json->success = false;
                    $json->message = "Số lượng hàng hóa ở các nhóm không khớp, vui lòng kiểm tra lại";
                    return Response::json($json);
                } else {
                    $object->syncTabs($tabs);
                }
            }



            $json->success = true;
            $json->message = "Phiếu đã được lưu. Hãy tạo phiếu đi xếp hàng";
            $json->data = $object;

            $parent->approve();

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function update(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) {
            $json->success = false;
            $json->mesage = "Bạn không có quyền sửa phiếu này";
            return Response::json($json);
        };
        $rule = [
            'status' => 'required|in:2,3',
            'note' => 'nullable|max:255',
            'shipper' => 'required|max:255',
            'lots' => 'required|array|min:1',
            'lots.*.product_id' => 'required|exists:products,id',
            'lots.*.unit_id' => 'required|exists:units,id',
            'lots.*.detail_type' => 'required',
            'lots.*.details' => 'nullable|array|min:0',
            'lots.*.details.*.qty' => 'required|numeric|min:0|max:999999',
            'lots.*.details.*.position_id' => 'required_unless:lots.*.details.*.qty,0|exists:positions,id',
        ];

        if (isset($request->arrange_delivery['rent_type'])) {
            $rule = array_merge($rule, [
                'arrange_delivery.arrange_type' =>'required',
                'arrange_delivery.weight' => 'required|numeric|min:0|not_in:0'
            ]);
        }

        if ($request->arrange_delivery['rent_type'] == 1) {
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

        if ($request->arrange_delivery['rent_type'] == 2) {
            $rule = array_merge($rule, [
                'arrange_delivery.supplier_id' => 'required',
            ]);
        }

        if ($request->transition_type == ThisModel::CONG_TY_VAN_CHUYEN) {
            $rule = array_merge($rule, [
                'trips' => 'required|array|min:1',
                'trips.*.delivery_trip_id' => 'required|exists:delivery_trips,id|distinct',
                'total_km_actual' => 'required|numeric|min:1|max:999999',
                'road_id' => 'required|exists:roads,id',
            ]);
            if ($request->total_km_actual != $object->total_km_expected) {
                $rule = array_merge($rule, [
                    'transition_note' => 'required',
                ]);
            }
        }

        if ($object->attachments) {
            $rule = array_merge($rule, [
                'attachments' => 'nullable|array|min:1',
                'attachments.*' => 'required|file|mimes:pdf,jpeg,jpg,png,doc,csv,xlsx,xls,docx'
            ]);
        } else {
            $rule = array_merge($rule, [
                'attachments' => 'required|array|min:1',
                'attachments.*' => 'required|file|mimes:pdf,jpeg,jpg,png,doc,csv,xlsx,xls,docx'
            ]);
        }

        $translate =
            [
                'total_km_actual.required' => 'Bắt buộc phải nhập',
                'total_km_actual.min' => 'Bắt buộc phải nhập',
                'road_id.required' => 'Bắt buộc phải chọn',
                'transition_note.required' => 'Bắt buộc phải nhập',
                'note.max' => 'Không được vượt quá 255 ký tự',
                'shipper.required' => 'Bắt buộc phải nhập',
                'shipper.max' => 'Không được vượt quá 255 ký tự',
                'lots.*.details.required' => 'Bắt buộc phải nhập',
                'lots.*.details.min' => 'Bắt buộc phải nhập',
                'lots.*.details.*.qty.required' => 'Bắt buộc phải nhập',
                'lots.*.details.*.qty.min' => 'Bắt buộc phải nhập',
                'lots.*.details.*.qty.max' => 'Không hợp lệ',
                'lots.*.details.*.position_id.required' => 'Bắt buộc phải nhập',
                'attachments.required' => 'Bắt buộc phải chọn',
                'attachments.min' => 'Bắt buộc phải chọn',
                'attachments.*.required' => 'Bắt buộc phải chọn',
                'attachments.*.file' => 'Không hợp lệ',
                'attachments.*.mimes' => 'Không hợp lệ',
                'trips.required' => 'Bắt buộc phải nhập',
                'trips.min' => 'Bắt buộc phải nhập',
                'trips.*.delivery_trip_id.required' => 'Bắt buộc phải nhập',
                'trips.*.delivery_trip_id.distinct' => 'Không được chọn trùng',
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

        $inventory = $this->checkInventory($request->lots, $object->warehouse_id);
        if ($inventory) {
            $json->success = false;
            $json->message = "Hàng ".$inventory->name." đang kiểm kho!";
            return Response::json($json);
        }

        $position_inventory = $this->checkPositionInventory($request->lots);
        if (!$position_inventory->success) return Response::json($position_inventory);

        if ($request->status == 2 && $request->trips) {
            foreach($request->trips as $tr) {
                $trip = DeliveryTrip::find($tr['delivery_trip_id']);
                if ($trip->status == 2) {
                    $json->success = false;
                    $json->message = "Chuyến xe không hợp lệ";
                    return Response::json($json);
                }
            }
        }

        // check 1 hang hoa khong được có 2 vị trí trùng nhau
        $status = true;
        foreach ($request->lots as $lot) {
            $arr_position_ids = [];
            if (isset($lot['details'])) {
                foreach($lot['details'] as $detail) {
                    if ($detail['position_id'] && in_array($detail['position_id'], $arr_position_ids)) {
                        $status = false;
                        break;
                    } else {
                        array_push($arr_position_ids, $detail['position_id']);
                    }
                }
            }

        }
        if (!$status) {
            return $this->responseErrors('Hàng hóa có vị trị trùng nhau');
        }
        DB::beginTransaction();
        try {
            $parent = WarehouseImportRequest::where('id', $request->warehouse_import_request_id)->firstOrFail();
            $object->department = Auth::user()->info->department->name;
            $object->employee_phone = Auth::user()->info->telephone;
            $object->employee_email = Auth::user()->info->email;
            $object->note = $request->note;
            $object->status = $request->status;
            $object->transition_type = $request->transition_type;
            $object->step = ThisModel::DANG_NHAP;

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'warehouse_imports');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            if ($object->transition_type == ThisModel::CONG_TY_VAN_CHUYEN) {
                $approved = [];
                foreach($object->trips as $t) {
                    $exist = null;
                    foreach($request->trips as $tr) {
                        if ($tr['delivery_trip_id'] == $t->delivery_trip_id) $exist = $tr;
                    }

                    if ($t->trip->status == 1 || $t->trip->status == 4 || $t->trip->status == 3) array_push($approved, $t->delivery_trip_id);
                    if ( ($t->trip->status == 1 || $t->trip->status == 4 || $t->trip->status == 3 ) && !$exist) {
                        DB::rollBack();
                        $json->success = false;
                        $json->message = "Chuyến xe không hợp lệ";
                        return Response::json($json);
                    }
                }

                ActivityHasDeliveryTrip::where('warehouse_import_id', $object->id)->whereNotIn('delivery_trip_id', $approved)->delete();

                foreach($request->trips as $tr) {
                    if (in_array($tr['delivery_trip_id'], $approved)) continue;
                    $trip = DeliveryTrip::find($tr['delivery_trip_id']);
                    if (! in_array($trip->status, [2,4,1])) {
                        DB::rollBack();
                        $json->success = false;
                        $json->message = "Chuyến xe không hợp lệ";
                        return Response::json($json);
                    }

                    $t = new ActivityHasDeliveryTrip();
                    $t->warehouse_import_id = $object->id;
                    $t->delivery_trip_id = $tr['delivery_trip_id'];
                    $t->vehicle_id = $trip->vehicle_id;
                    $t->vehicle_owner_id = $trip->vehicle->owner;
                    $t->vehicle_company_id = $trip->vehicle->company_id;
                    $t->save();
                }
                $object->road_id = $request->road_id;
                $object->total_km_actual = $request->total_km_actual;
                $object->transition_note = $request->transition_note;
            }
            else {
                $object->road_id = null;
                $object->total_km_actual = null;
                $object->transition_note = null;
                $object->total_km_expected = null;

                foreach ($object->trips as $activity) {
                    $trip = $activity->trip;
                    if($trip->activities()->count() == 1) {
                        $trip->status = 2;
                        $trip->save();
                    }
                }

                $object->trips()->delete();
            }

            $object->save();

            if ($request->arrange_delivery['id']) {
                $warehouse_arrange_delivery = WarehouseImportExportArrangeDelivery::where('id', $request->arrange_delivery['id'])->first();
                if ($request->arrange_delivery['arrange_type'] && $request->arrange_delivery['rent_type']) {
                    $arrange_delivery = ArrangeGood::where('id', $request->arrange_delivery['arrange_type'])->first();
                    $warehouse_arrange_delivery->fill($request->arrange_delivery);
                    $warehouse_arrange_delivery->parent_id = $object->id;
                    $warehouse_arrange_delivery->request_id = $request->warehouse_import_request_id;
                    if ($request->arrange_delivery['rent_type'] == 1) {
                        $warehouse_arrange_delivery->rent_type_name = 'Công ty';
                    } elseif ($request->arrange_delivery['rent_type'] == 2) {
                        $warehouse_arrange_delivery->rent_type_name = 'Thuê ngoài';
                    }
                    $warehouse_arrange_delivery->arrange_type_name = $arrange_delivery->type_name;
                    $warehouse_arrange_delivery->save();

                    if ($request->executors) {
                        $old_executor = WarehouseImportExportArrangeDeliveryExecutor::where('warehouse_import_export_arrange_delivery_id', $warehouse_arrange_delivery->id)->pluck('id')->toArray();
                        $ids = array_map(function($executor) {
                            return $executor['id'];
                        }, $request->executors);
                        foreach ($old_executor as $value) {
                            if (!in_array($value, $ids)) {
                                WarehouseImportExportArrangeDeliveryExecutor::where('id', $value)->delete();
                            }
                        }
                        foreach ($request->executors as $key => $exe) {
                            $warehouse_arrange_delivery_executor = WarehouseImportExportArrangeDeliveryExecutor::where('id', $exe['id'])->first();
                            if (isset($warehouse_arrange_delivery_executor)) {
                                $warehouse_arrange_delivery_executor->employee_id = $exe['employee_id'];
                                $warehouse_arrange_delivery_executor->employee_name = $exe['employee_name'];
                                $warehouse_arrange_delivery_executor->employee_price = $exe['employee_price'];
                            } else {
                                $warehouse_arrange_delivery_executor = new WarehouseImportExportArrangeDeliveryExecutor();
                                $warehouse_arrange_delivery_executor->employee_id = $exe['employee_id'];
                                $warehouse_arrange_delivery_executor->employee_name = $exe['employee_name'];
                                $warehouse_arrange_delivery_executor->employee_price = $exe['employee_price'];
                                $warehouse_arrange_delivery_executor->parent_id= $object->id;
                                $warehouse_arrange_delivery_executor->warehouse_import_export_arrange_delivery_id = $warehouse_arrange_delivery->id;
                                $warehouse_arrange_delivery_executor->type = $warehouse_arrange_delivery->type;
                                $warehouse_arrange_delivery_executor->type_name = $warehouse_arrange_delivery->type_name;
                            }
                            $warehouse_arrange_delivery_executor->save();
                        }
                    }
                } else {
                    $warehouse_arrange_delivery->excutors()->delete();
                    $warehouse_arrange_delivery->delete();
                }
            } elseif($request->arrange_delivery['rent_type'] && !$request->arrange_delivery['id']) {
                $warehouse_arrange_delivery = new WarehouseImportExportArrangeDelivery();
                $arrange_delivery = ArrangeGood::where('id', $request->arrange_delivery['arrange_type'])->first();
                $warehouse_arrange_delivery->fill($request->arrange_delivery);
                $warehouse_arrange_delivery->parent_id = $object->id;
                $warehouse_arrange_delivery->request_id = $request->warehouse_import_request_id;
                if ($request->arrange_delivery['rent_type'] == 1) {
                    $warehouse_arrange_delivery->rent_type_name = 'Công ty';
                } elseif ($request->arrange_delivery['rent_type'] == 2) {
                    $warehouse_arrange_delivery->rent_type_name = 'Thuê ngoài';
                }
                $warehouse_arrange_delivery->arrange_type_name = $arrange_delivery->type_name;
                $warehouse_arrange_delivery->type = WarehouseImportExportArrangeDelivery::TYPES[1]['type'];
                $warehouse_arrange_delivery->type_name = WarehouseImportExportArrangeDelivery::TYPES[1]['type_name'];

                $warehouse_arrange_delivery->save();

                if ($request->executors) {
                    foreach ($request->executors as $key => $exe) {
                        $warehouse_arrange_delivery_executor = WarehouseImportExportArrangeDeliveryExecutor::where('id', $exe['id'])->first();
                        if (isset($warehouse_arrange_delivery_executor)) {
                            $warehouse_arrange_delivery_executor->employee_id = $exe['employee_id'];
                            $warehouse_arrange_delivery_executor->employee_name = $exe['employee_name'];
                            $warehouse_arrange_delivery_executor->employee_price = $exe['employee_price'];
                        } else {
                            $warehouse_arrange_delivery_executor = new WarehouseImportExportArrangeDeliveryExecutor();
                            $warehouse_arrange_delivery_executor->employee_id = $exe['employee_id'];
                            $warehouse_arrange_delivery_executor->employee_name = $exe['employee_name'];
                            $warehouse_arrange_delivery_executor->employee_price = $exe['employee_price'];
                            $warehouse_arrange_delivery_executor->parent_id= $object->id;
                            $warehouse_arrange_delivery_executor->warehouse_import_export_arrange_delivery_id = $warehouse_arrange_delivery->id;
                            $warehouse_arrange_delivery_executor->type = $warehouse_arrange_delivery->type;
                            $warehouse_arrange_delivery_executor->type_name = $warehouse_arrange_delivery->type_name;
                        }
                        $warehouse_arrange_delivery_executor->save();
                    }
                }
            }

            $lot_ids = WarehouseImportLot::where('parent_id', $object->id)->pluck('id')->toArray();
            WarehouseImportLotDetail::whereIn('parent_id', $lot_ids)->delete();
            WarehouseImportLot::where('parent_id', $object->id)->delete();
            $products_qty = [];
            foreach($request->lots as $l) {
                $lot = null;
                foreach ($parent->products as $product) {
                    if (isset($l['product_import_request_detail_id'])) {
                        if ($l['product_import_request_detail_id'] == $product->product_import_request_detail_id) {
                            $lot = $l;
                            break;
                        }
                    } else if ($l['product_id'] == $product->product_id && $l['unit_id'] == $product->unit_id && $l['detail_type'] == $product->detail_type) {
                        $lot = $l;
                        break;
                    }
                }
                if ($lot) {
                    if (!isset($lot['details']) || !$lot['details'] || !count($lot['details'])) $lot['details'] = [];
                    $l = WarehouseImportLot::where('parent_id', $object->id)
                        ->where('product_id', $product->product_id)
                        ->where('unit_id', $product->unit_id)
                        ->where('detail_type', $product->detail_type)
                        ->where('product_import_request_detail_id', $product->product_import_request_detail_id)
                        ->where('order_import_product_id', $product->order_import_product_id)
                        ->where('order_import_detail_id', $product->order_import_detail_id)
                        ->where('inland_notify_detail_id', $product->inland_notify_detail_id)
                        ->where('rule_inland_notify_detail_id', $product->rule_inland_notify_detail_id)
                        ->first();

                    if (!$l) {
                        $l = new WarehouseImportLot();
                        $l->parent_id = $object->id;
                        $l->product_id = $product->product_id;
                        $l->product_name = $product->product_name;
                        $l->model_id = $product->model_id;
                        $l->model_name = $product->model_name;
                        $l->unit_id = $product->unit_id;
                        $l->unit_name = $product->unit_name;
                        $l->brand_id = $product->brand_id;
                        $l->brand_name = $product->brand_name;
                        $l->code = $product->code;
                        $l->request_qty = $product->qty;
                        $l->detail_type = $product->detail_type;
                        $l->product_import_request_detail_id = $product->product_import_request_detail_id;
                        $l->order_import_product_id = $product->order_import_product_id;
                        $l->order_import_detail_id = $product->order_import_detail_id;
                        $l->inland_notify_detail_id = $product->inland_notify_detail_id;
                        $l->rule_inland_notify_detail_id = $product->rule_inland_notify_detail_id;
                        $l->lot_number = randomString(20);
                    }
                    $qty = 0;
                    foreach($lot['details'] as $d) {
                        $qty += $d['qty'];
                    }
                    $l->qty = $qty;
                    $product_unit = ProductUnit::where('product_id', $product->product_id)
                        ->where('unit_id', $product->unit_id)->firstOrFail();
                    $l->unit_coefficient = $product_unit->unit_coefficient;
                    $l->import_qty = $l->qty * $product_unit->unit_coefficient;
                    $l->remain_qty = $l->import_qty;
                    $l->save();
                    $l->generateLotNumber();

                    if (!isset ($products_qty[$product->product_id.'|'.$product->unit_id])) {
                        $products_qty[$product->product_id.'|'.$product->unit_id] = 0;
                    }
                    foreach($lot['details'] as $d) {
                        $position = Position::findOrFail($d['position_id']);
                        $detail = new WarehouseImportLotDetail();
                        $detail->product_id = $product->product_id;
                        $detail->product_name = $product->product_name;
                        $detail->unit_name = $product->unit_name;
                        $detail->qty = $d['qty'];
                        $detail->position_id = $d['position_id'];
                        $detail->position_code = $position->code;
                        $detail->parent_id = $l->id;
                        $detail->save();
                        $products_qty[$product->product_id.'|'.$product->unit_id] += intval($d['qty']);

                    }
                } else {
                    DB::rollBack();
                    $json->success = false;
                    $json->message = "Dữ liệu không khớp";
                    return Response::json($json);
                }
            }

            if ($request->tabs) {
                $tabs = $request->tabs;
                $tab_products_qty = [];
                foreach ($tabs as $tab) {
                    foreach ($tab['products'] as $product) {
                        $key = $product['product_id'] . '|' . $product['unit_id'];
                        if (!isset($tab_products_qty[$key])) {
                            $tab_products_qty[$key] = 0;
                        }
                        $tab_products_qty[$key] += $product['qty'];
                    }
                }
                if(array_diff($tab_products_qty, $products_qty) || array_diff($products_qty, $tab_products_qty)) {
                    DB::rollBack();
                    $json->success = false;
                    $json->message = "Số lượng hàng hóa ở các nhóm không khớp, vui lòng kiểm tra lại";
                    return Response::json($json);
                } else {
                    $object->syncTabs($tabs);
                }
            }


            $json->success = true;
            if ($object->status == 2) {
                foreach ($object->products as $product) {
                    $order_import_product = OrderImportRequestProduct::query()->find($product->order_import_product_id);
                    if (!$order_import_product) continue;
                    foreach ($order_import_product->details as $detail) {
                        $order_request_detail2 = $detail->contract_detail->order_request_detail2 ?? null;
                        if ($order_request_detail2) {
                            $root_order_request_detail = $order_request_detail2->root_detail;
                            $root_order_request_detail->status = RootOrderRequestProductDetail::DA_NHAP_KHO;
                            $root_order_request_detail->save();
                        }

                        // lưu tồn kho đang về về phiếu yêu cầu đặt hàng gốc
                        $invoice_detail2 = InvoiceProductDetail2::query()->find($detail->invoice_detail2_id);
                        if ($invoice_detail2 && $invoice_detail2->type == 2) {
                            $order_request_product = OrderRequestProduct2::query()->where('parent_id', $invoice_detail2->order_request2_id)
                            ->where('product_id', $invoice_detail2->product_id)->first();
                            if ($order_request_product) {
                                $root_order_request_product = $order_request_product->root_order_request_product;
                                if ($root_order_request_product) {
                                    $root_order_request_product->stock_incoming_warehouse -= $detail->qty;
                                    $root_order_request_product->save();
                                }
                            }

                        }
                    }
                }
            }

            if ($object->status == 2 && (! $object->has_unapproved_trip)) {
                $object->updateWarehouse();
                $json->message = "Phiếu đã được gửi";

                $object->send();
            } else if ($object->status == 2 && $object->has_unapproved_trip) {
                $object->status = 3;
                $object->save();

                $json->success = false;
                $json->message = "Phiếu đã được lưu. Bạn cần duyệt chuyến xe trước khi gửi";
            }

            if ($object->status == 3) {
                $json->message = "Phiếu đã được lưu. Bạn cần gửi để phiếu được xử lý";
            }

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function getDataForProductImport(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canApprove()) {
            $json->success = false;
            $json->message = "Không thể chọn phiếu này";
            return Response::json($json);
        }
        $json->success = true;
        $json->data = ThisModel::getDataForProductImport($id);
        return Response::json($json);
    }

    public function print($id) {
        $object = ThisModel::where('id', $id)->firstOrFail();
        if (!$object->canView()) return view('not_found');
        $template = ReportTemplate::where('id', ReportTemplate::PHIEU_NHAP_KHO)->firstOrFail();
        $template = fillReport($template->template, $object->print_data);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function previewPrint(Request $request, $id) {

        $object = ThisModel::where('id', $id)->firstOrFail();
//        if (!$object->canView()) return view('not_found');
        $template = ReportTemplate::where('id', ReportTemplate::PHIEU_NHAP_KHO)->firstOrFail();
//        $template = fillReport($template->template, $object->previewPrint(json_decode($request->lots, true)));

        $template = fillReport($template->template, $object->previewPrint($request->lots, $request->note));
        $template = clearNull($template);

         if(Cache::has('view_tmp')) {
              Cache::forget('view_tmp');
         }

        Cache::put('view_tmp', $template, now()->addMinutes(5));

        return $this->responseSuccess();
    }

    public function renderView() {
        if(Cache::has('view_tmp')) {
            $template = Cache::get('view_tmp');

            return view('print', compact('template'));
        }

       return view('not_found');
    }


    public function printArrange(Request $request, $id) {
        if (($request->index != 0 && empty($request->index)) || empty($request->items) || empty($request->employee_id)) return abort('404');
        $object = ThisModel::where('id', $id)->firstOrFail();
        $template = ReportTemplate::where('id', ReportTemplate::PHIEU_XEP_HANG)->firstOrFail();
        $item_ids = explode(',', $request->items);
        $lot_ids = TmpWarehouseImportLot::where('parent_id', $object->id)->pluck('id')->toArray();
        TmpWarehouseImportLotDetail::whereIn('id', $item_ids)
            ->whereIn('parent_id', $lot_ids)
            ->update([
                'index' => $request->index,
                'employee_id' => $request->employee_id
            ]);
        $template = fillReport($template->template, $object->printArrange($request->index, $item_ids));
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function checkInventory($products, $warehouse_id) {
        foreach($products as $p) {
            if (Product::checkInventory($p['product_id'], $warehouse_id)) return Product::find($p['product_id']);
        }
        return false;
    }

    public function checkPositionInventory($lots) {
        $json = new stdClass();
        $json->success = true;
        foreach($lots as $l) {
            if (!isset($l['details']) || !$l['details']) continue;
            foreach($l['details'] as $d) {
                if (Position::checkInventory($d['position_id'])) {
                    $json->success = false;
                    $json->message = "Vị trí ".Position::find($d['position_id'])->code." đang kiểm kho";
                    return $json;
                }
            }
        }
        return $json;
    }

    public function deny(Request $request, $id)
    {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canDeny()) {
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

        $object->comment = $request->comment;
        $object->status = 4;
        $object->save();

        $notification = new Notification();
        $notification->url = route("warehouseImport.show", $object->id, false);
        $notification->content = Auth::user()->fullname.' vừa từ chối phiếu nhập kho: <b>'.$object->code.'</b>';
        $notification->status = 0;
        $notification->receiver_id = $object->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_".$object->created_by, messageFromNotification($notification));
        Redis::publish("ke_toan_only_".$object->warehouse_id, $object->activity_message);

        $json->success = true;
        $json->message = "Thao tác thành công!";
        return Response::json($json);
    }

    public function getDataForReExport(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canReExport()) {
            $json->success = false;
            $json->message = "Không thể chọn phiếu này";
            return Response::json($json);
        }
        $json->success = true;
        $json->data = ThisModel::getDataForShow($id);
        return Response::json($json);
    }

    public function reImport(Request $request, $id) {
        $import = ThisModel::findOrFail($id);
        if (!$import->arrange_finished) {
            $message = array(
                "message" => "Chưa hoàn thành xếp hàng!",
                "alert-type" => "warning"
            );
            return redirect()->back()->with($message);
        }
        if (!$import->canReImport()) return view('not_found');
        $data = ThisModel::getDataForEdit($id);
        $data['attachments'] = '';
        $employees = Employee::getAll();

        $arrangeDeliveries = ArrangeGood::where('company_id', auth()->user()->info->company_id)->get();
        $supplies = Supplier::getForSelect();
        return view($this->view.'.re_import', compact(['data', 'import', 'employees', 'arrangeDeliveries', 'supplies']));
    }

    public function reImportStore(Request $request, $id) {
        $json = new stdClass();
        $parent = ThisModel::findOrFail($id);
        if (!$parent->canReImport()) {
            $json->success = false;
            $json->mesage = "Bạn không có quyền nhập lại phiếu này";
            return Response::json($json);
        };
        $rule = [
            'status' => 'required|in:2,3',
            'note' => 'nullable|max:255',
            'shipper' => 'required|max:255',
            'lots' => 'required|array|min:1',
            'lots.*.product_id' => 'required|exists:products,id',
            'lots.*.unit_id' => 'required|exists:units,id',
            'lots.*.detail_type' => 'required',
            'lots.*.details' => 'nullable|array|min:0',
            'lots.*.details.*.qty' => 'required|numeric|min:1|max:999999',
            'lots.*.details.*.position_id' => 'required|exists:positions,id',
            'attachments' => 'required|array|min:1',
            'attachments.*' => 'required|file|mimes:pdf,jpeg,jpg,png,doc,csv,xlsx,xls,docx'
        ];

        if (isset($request->arrange_delivery['rent_type'])) {
            $rule = array_merge($rule, [
                'arrange_delivery.arrange_type' =>'required',
                'arrange_delivery.weight' => 'required|numeric|min:0|not_in:0'
            ]);
        }

        if ($request->arrange_delivery['rent_type'] == 1) {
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

        if ($request->arrange_delivery['rent_type'] == 2) {
            $rule = array_merge($rule, [
                'arrange_delivery.supplier_id' => 'required',
            ]);
        }

        $translate =
            [
                'note.max' => 'Không được vượt quá 255 ký tự',
                'shipper.required' => 'Bắt buộc phải nhập',
                'shipper.max' => 'Không được vượt quá 255 ký tự',
                'lots.*.details.required' => 'Bắt buộc phải nhập',
                'lots.*.details.min' => 'Bắt buộc phải nhập',
                'lots.*.details.*.qty.required' => 'Bắt buộc phải nhập',
                'lots.*.details.*.qty.min' => 'Bắt buộc phải nhập',
                'lots.*.details.*.qty.max' => 'Không hợp lệ',
                'lots.*.details.*.position_id.required' => 'Bắt buộc phải nhập',
                'attachments.required' => 'Bắt buộc phải chọn',
                'attachments.min' => 'Bắt buộc phải chọn',
                'attachments.*.required' => 'Bắt buộc phải chọn',
                'attachments.*.file' => 'Không hợp lệ',
                'attachments.*.mimes' => 'Không hợp lệ',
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
            $json->message = "Thao tác thất bại!";
            return Response::json($json);
        }

        $inventory = $this->checkInventory($request->lots, $parent->warehouse_id);
        if ($inventory) {
            $json->success = false;
            $json->message = "Hàng ".$inventory->name." đang kiểm kho!";
            return Response::json($json);
        }

        $position_inventory = $this->checkPositionInventory($request->lots);
        if (!$position_inventory->success) return Response::json($position_inventory);

        DB::beginTransaction();
        try {
            $object = new ThisModel();
            $object->code = randomString(20);
            $object->type = $parent->type;

            $object->contract_id = $parent->contract_id;
            $object->service_contract_id = $parent->service_contract_id;
            $object->wr_service_contract_id = $parent->wr_service_contract_id;
            $object->firm_contract_id = $parent->firm_contract_id;
            $object->firm_contract_tab_id = $parent->firm_contract_tab_id;
            $object->customer_id = $parent->customer_id;

            $object->parent_warehouse_import_id = $parent->id;
            $object->warehouse_import_request_id = $parent->warehouse_import_request_id;
            $object->department = $parent->department;
            $object->employee_phone = $parent->employee_phone;
            $object->employee_email = $parent->employee_email;
            $object->supplier_id = $parent->supplier_id;
            $object->warehouse_id = $parent->warehouse_id;
            $object->shipper = $parent->shipper;
            $object->note = $request->note;
            $object->status = $request->status;
            $object->step = ThisModel::DANG_NHAP;

            $object->transition_type = $parent->transition_type;
            $object->total_km_expected = $parent->total_km_expected;
            $object->road_id = $parent->road_id;
            $object->total_km_actual = $parent->total_km_actual;
            $object->transition_note = $parent->transition_note;

            $s3Client = new CmcS3Helper();
            if ($request->attachments) {
                $attachments = [];
                foreach($request->file('attachments') as $index => $file) {
                    $result = $s3Client->putFile($file, 'warehouse_imports');
                    if ($result) array_push($attachments, $result);
                }
                $object->attachments = join(', ', $attachments);
            }

            $object->save();

            $object->generateCode();

            if ($request->arrange_delivery['rent_type']) {
                $warehouse_arrange_delivery = new WarehouseImportExportArrangeDelivery();
                $arrange_delivery = ArrangeGood::where('id', $request->arrange_delivery['arrange_type'])->first();
                $warehouse_arrange_delivery->fill($request->arrange_delivery);
                $warehouse_arrange_delivery->parent_id = $object->id;
                $warehouse_arrange_delivery->request_id = $request->warehouse_import_request_id;
                $warehouse_arrange_delivery->type = WarehouseImportExportArrangeDelivery::TYPES[1]['type'];
                $warehouse_arrange_delivery->type_name = WarehouseImportExportArrangeDelivery::TYPES[1]['type_name'];
                if ($request->arrange_delivery['rent_type'] == 1) {
                    $warehouse_arrange_delivery->rent_type_name = 'Công ty';
                } elseif ($request->arrange_delivery['rent_type'] == 2) {
                    $warehouse_arrange_delivery->rent_type_name = 'Thuê ngoài';
                }
                $warehouse_arrange_delivery->arrange_type_name = $arrange_delivery->type_name;
                $warehouse_arrange_delivery->save();

                if ($request->executors) {
                    foreach ($request->executors as $key => $exe) {
                        $warehouse_arrange_delivery_executor = new WarehouseImportExportArrangeDeliveryExecutor();
                        $warehouse_arrange_delivery_executor->parent_id = $object->id;
                        $warehouse_arrange_delivery_executor->warehouse_import_export_arrange_delivery_id = $warehouse_arrange_delivery->id;
                        $warehouse_arrange_delivery_executor->employee_id = $exe['employee_id'];
                        $warehouse_arrange_delivery_executor->employee_name = $exe['employee_name'];
                        $warehouse_arrange_delivery_executor->employee_price = $exe['employee_price'];
                        $warehouse_arrange_delivery_executor->type = $warehouse_arrange_delivery->type;
                        $warehouse_arrange_delivery_executor->type_name = $warehouse_arrange_delivery->type_name;

                        $warehouse_arrange_delivery_executor->save();
                    }
                }
            }

            foreach($parent->trips as $t) {
                $trip = new ActivityHasDeliveryTrip();
                $trip->warehouse_import_id = $object->id;
                $trip->delivery_trip_id = $t->delivery_trip_id;
                $trip->vehicle_id = $t->vehicle_id;
                $trip->vehicle_owner_id = $t->vehicle_owner_id;
                $trip->vehicle_company_id = $t->vehicle_company_id;
                $trip->total_cost_transition = $t->total_cost_transition;
                $trip->driver_cost = $t->driver_cost;
                $trip->delivery_tax_included = $t->delivery_tax_included;
                $trip->delivery_tax = $trip->delivery_tax_included ? $trip->delivery_tax * 10 / 100 : 0;
                $trip->driver_id = $t->driver_id;
                $trip->company_driver_id = $t->company_driver_id;
                $trip->driver_phone = $t->driver_phone;
                $trip->driver_name = $t->driver_name;
                $trip->save();
            }

            $lot_ids = WarehouseImportLot::where('parent_id', $object->id)->pluck('id')->toArray();
            WarehouseImportLotDetail::whereIn('parent_id', $lot_ids)->delete();
            WarehouseImportLot::where('parent_id', $object->id)->delete();
            $products_qty = [];
            foreach($request->lots as $l) {
                $lot = null;
                foreach ($parent->warehouse_import_request->products as $product) {
                    if (isset($l['product_import_request_detail_id'])) {
                        if ($l['product_import_request_detail_id'] == $product->product_import_request_detail_id) {
                            $lot = $l;
                            break;
                        }
                    } else if ($l['product_id'] == $product->product_id && $l['unit_id'] == $product->unit_id && $l['detail_type'] == $product->detail_type) {
                        $lot = $l;
                        break;
                    }
                }
                if ($lot) {
                    if (!isset($lot['details']) || !$lot['details'] || !count($lot['details'])) $lot['details'] = [];
                    $l = WarehouseImportLot::where('parent_id', $object->id)
                        ->where('product_id', $product->product_id)
                        ->where('unit_id', $product->unit_id)
                        ->where('detail_type', $product->detail_type)
                        ->where('product_import_request_detail_id', $product->product_import_request_detail_id)
                        ->where('order_import_product_id', $product->order_import_product_id)
                        ->where('order_import_detail_id', $product->order_import_detail_id)
                        ->where('inland_notify_detail_id', $product->inland_notify_detail_id)
                        ->where('rule_inland_notify_detail_id', $product->rule_inland_notify_detail_id)
                        ->first();
                    if (!$l) {
                        $l = new WarehouseImportLot();
                        $l->parent_id = $object->id;
                        $l->product_id = $product->product_id;
                        $l->product_name = $product->product_name;
                        $l->model_id = $product->model_id;
                        $l->model_name = $product->model_name;
                        $l->unit_id = $product->unit_id;
                        $l->unit_name = $product->unit_name;
                        $l->brand_id = $product->brand_id;
                        $l->brand_name = $product->brand_name;
                        $l->code = $product->code;
                        $l->request_qty = $product->qty;
                        $l->detail_type = $product->detail_type;
                        $l->product_import_request_detail_id = $product->product_import_request_detail_id;
                        $l->order_import_product_id = $product->order_import_product_id;
                        $l->order_import_detail_id = $product->order_import_detail_id;
                        $l->inland_notify_detail_id = $product->inland_notify_detail_id;
                        $l->rule_inland_notify_detail_id = $product->rule_inland_notify_detail_id;
                        $l->lot_number = randomString(20);
                    }
                    $qty = 0;
                    foreach($lot['details'] as $d) {
                        $qty += $d['qty'];
                    }
                    $l->qty = $qty;
                    $product_unit = ProductUnit::where('product_id', $product->product_id)
                        ->where('unit_id', $product->unit_id)->firstOrFail();
                    $l->unit_coefficient = $product_unit->unit_coefficient;
                    $l->import_qty = $l->qty * $product_unit->unit_coefficient;
                    $l->remain_qty = $l->import_qty;
                    $l->save();
                    $l->generateLotNumber();
                    if (!isset ($products_qty[$product->product_id.'|'.$product->unit_id])) {
                        $products_qty[$product->product_id.'|'.$product->unit_id] = 0;
                    }
                    foreach($lot['details'] as $d) {
                        $position = Position::findOrFail($d['position_id']);
                        $detail = new WarehouseImportLotDetail();
                        $detail->product_id = $product->product_id;
                        $detail->product_name = $product->product_name;
                        $detail->unit_name = $product->unit_name;
                        $detail->qty = $d['qty'];
                        $detail->position_id = $d['position_id'];
                        $detail->position_code = $position->code;
                        $detail->parent_id = $l->id;
                        $detail->save();

                        $products_qty[$product->product_id.'|'.$product->unit_id] += intval($d['qty']);
                    }


                } else {
                    DB::rollBack();
                    $json->success = false;
                    $json->message = "Dữ liệu không khớp";
                    return Response::json($json);
                }
            }
            if ($request->tabs) {
                $tabs = $request->tabs;
                $tab_products_qty = [];
                foreach ($tabs as $tab) {
                    foreach ($tab['products'] as $product) {
                        $key = $product['product_id'] . '|' . $product['unit_id'];
                        if (!isset($tab_products_qty[$key])) {
                            $tab_products_qty[$key] = 0;
                        }
                        $tab_products_qty[$key] += $product['qty'];
                    }
                }
                if(array_diff($tab_products_qty, $products_qty) || array_diff($products_qty, $tab_products_qty)) {
                    DB::rollBack();
                    $json->success = false;
                    $json->message = "Số lượng hàng hóa ở các nhóm không khớp, vui lòng kiểm tra lại";
                    return Response::json($json);
                } else {
                    $object->syncTabs($tabs);
                }
            }

            $reexport = WarehouseReExport::where('warehouse_import_id', $parent->id)->firstOrFail();
            $reexport->status = 1;
            $reexport->save();

            $parent->status = 6;
            $parent->save();

            $json->success = true;
            if ($object->status == 2) {
                $object->updateWarehouse();
                $json->message = "Phiếu đã được gửi";
                $object->send();
            }

            if ($object->status == 3) {
                $json->message = "Phiếu đã được lưu. Bạn cần gửi để phiếu được xử lý";
            }

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function deleteFile(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) {
            $json->success = false;
            $json->message = "Không có quyền";
            return Response::json($json);
        };
        $attachments = explode(", ", $object->attachments);
        if (!$request->file || !in_array($request->file, $attachments)) {
            $json->success = false;
            $json->message = "Không có file";
            return Response::json($json);
        }
        if (file_exists(public_path().$request->file)) unlink(public_path().$request->file);
        $attachments = array_diff($attachments, [$request->file]);
        $object->attachments = join(", ", $attachments);
        $object->save();
        $json->success = true;
        $json->message = "Xóa thành công";
        $json->data = $object;
        return Response::json($json);
    }

    public function cancel($id)
    {
        $object = ThisModel::findOrFail($id);

        DB::beginTransaction();
        try {
            if ($object->canCancel()) {
                $object->cancel();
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

            DB::commit();
            return redirect()->back()->with($message);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function getInformationDiscrepancy(Request $request, $id) {
        $data = ThisModel::getInformationDiscrepancy($id);
        return $this->responseSuccess($data);
    }

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function excShortageIndex(Request $request)
    {
        $created_by = ThisModel::leftJoin('employees', 'employees.id', '=', 'warehouse_imports.created_by')
        ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
        ->select(['employees.id', 'employee_infos.fullname as name'])
        ->distinct()
        ->get();
        $approver = ThisModel::leftJoin('employees', 'employees.id', '=', 'warehouse_imports.approver_id')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        $supplier = ThisModel::where('supplier_id', '!=', null)
            ->leftJoin('customers', 'customers.id', '=', 'warehouse_imports.supplier_id')
            ->select(['customers.id', 'customers.fullname as name'])
            ->distinct()
            ->get();
        return view('warehouse.warehouse_import_exc.index', compact(['supplier']));
    }

    public function excShortageForApprove(Request $request)
    {
        $_type = $request->get('_type', 'forApprove');
        $created_by = ThisModel::leftJoin('employees', 'employees.id', '=', 'warehouse_imports.created_by')
        ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
        ->select(['employees.id', 'employee_infos.fullname as name'])
        ->distinct()
        ->get();
        $approver = ThisModel::leftJoin('employees', 'employees.id', '=', 'warehouse_imports.approver_id')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        $supplier = ThisModel::where('supplier_id', '!=', null)
            ->leftJoin('customers', 'customers.id', '=', 'warehouse_imports.supplier_id')
            ->select(['customers.id', 'customers.fullname as name'])
            ->distinct()
            ->get();
        return view('warehouse.warehouse_import_exc.forApprove', compact(['supplier']));
    }

    public function excShortageSearchData(Request $request)
	{
		$objects = ExcShortageWarehouseImport::searchByFilter($request);
        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                $result = '<div>';
                $result .= '<a href="'.route('warehouseImport.excShortage.show', $object->id).'">'.$object->code.'</a>';
                $result .= '</div>';
                return $result;
            })
            ->editColumn('supplier', function ($object) {
                return $object->supplier ? $object->supplier->fullname : '';
            })
            ->editColumn('warehouse_import_code', function ($object) {
                if ($object->warehouse_import_code)
                    return '<a href="'.route('warehouseImport.show', $object->warehouse_import_id).'">'.$object->warehouse_import_code.'</a>';
            })
            ->editColumn('product_import_request_code', function ($object) {
                if ($object->product_import_request_id)
                    return '<a href="'.route('productImportRequest.show', $object->product_import_request_id).'">'.$object->product_import_request_code.'</a>';
            })
            ->editColumn('inland_buy_contract_new_code', function ($object) {
                if ($object->inland_buy_contract_new_code) {
                    if ($object->step != 1) {
                        return '<a href="'.route('inlandBuyContractNew.show', $object->inland_buy_contract_new_id).'">'.$object->inland_buy_contract_new_code.'</a>';
                    } else {
                        return '<a href="'.route('buyContract2.show', $object->inland_buy_contract_new_id).'">'.$object->inland_buy_contract_new_code.'</a>';
                    }
                }
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y H:i");
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, ExcShortageWarehouseImport::STATUSES);
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) {
                    $text = "Sửa phiếu";
                    $result = $result.' <a href="'.route('warehouseImport.excShortage.edit', $object->id).'" class="dropdown-item" title="'.$text.'"><i class="fa fa-angle-right"></i> '.$text.'</a>';
                }

                if ($object->canEdit()) {
                    $result = $result. ' <a href="' . route(
                        'warehouseImport.excShortage.delete',
                        $object->id
                    ) . '" class="dropdown-item delete" title="Xóa"><i class="fa fa-angle-right"></i>Xóa </a>';
                }

                // if ($object->canApprove()) {
                //     $result = $result.' <a href="'.route('warehouseImport.excShortage.show', $object->id).'" class="dropdown-item" title="Duyệt"><i class="fa fa-angle-right"></i>Duyệt</a>';
                // }

                if ($object->canProcess()) {
                    $result = $result.' <a href="'.route('inventory.discrepancy.create', ['exc_shortage_warehouse_import_id' =>  $object->id]).'" class="dropdown-item" title="Duyệt"><i class="fa fa-angle-right"></i>Xử lý</a>';
                }

                // if ($object->canCancel()) {
                //     $result = $result.' <a href="'.route('warehouseImport.excShortage.show', $object->id).'" class="dropdown-item confirm" title="Hủy"><i class="fa fa-angle-right"></i>Không duyệt</a>';
                // }
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'warehouse_import_code','product_import_request_code','inland_buy_contract_new_code', 'status', 'action', 'step'])
            ->addIndexColumn()
            ->make(true);
    }

    public function excShortageCreate(Request $request) {
        $employees = Employee::getAll();
        $arrangeDeliveries = ArrangeGood::where('company_id', auth()->user()->info->company_id)->get();
        $supplies = Supplier::getForSelect();
        // Get Id
        $ids = ExcShortageWarehouseImport::select('warehouse_import_id')->groupBy('warehouse_import_id')->pluck('warehouse_import_id')->toArray();
        return view('warehouse.warehouse_import_exc.create', compact(['employees', 'arrangeDeliveries', 'supplies', 'ids']));
    }

    public function excShortagePrintList(Request $request) {
        $objects = ExcShortageWarehouseImport::searchByFilter($request)->get();
        $result['CHI_TIET'] = ExcShortageWarehouseImport::printList($objects);
        $result['HEADER'] = Auth::user()->info->company->header;

        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_PHIEU_BAO_HANG_THUA_THIEU_NHAP_KHO)->firstOrFail();
        $template = fillReport($template->template,$result);
        $template = clearNull($template);
        return view('print_landscape', compact('template'));
    }

    public function excShortageExportList(Request $request) {
        $objects = ExcShortageWarehouseImport::searchByFilter($request)->get();
        $result['CHI_TIET'] = ExcShortageWarehouseImport::printList($objects);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'DANH SÁCH PHIẾU BÁO HÀNG THỪA THIẾU NHẬP KHO';
        $result['COLSPAN'] = 8;

        return (new WarehouseImportExcel())
            ->forData($result)
            ->download('danh_sach_phieu_bao_hang_thua_thieu_nhap_kho.xlsx');
    }

    public function excShortageStore(Request $request) {
        $rule = [
            'status' => 'required|in:1,2',
            'note' => 'required|max:255',
            'attachments' => 'required|array|min:1',
            'attachments.*' => 'required|file|mimes:ppt,pptx,doc,docx,pdf,xls,xlsx,pg,jpeg,png,zip|max:15240',
            'warehouse_import_id' => 'required',
            'products' => 'required|array|min:1',
        ];
        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Phiếu báo hàng thừa thiếu nhập kho thất bại!', $validate->errors());
        }
        $message = 'Phiếu báo hàng thừa thiếu thành công!';
        DB::beginTransaction();
        try {
            $input = $request->all();
            $excShortage = new ExcShortageWarehouseImport();
            $excShortage->code = randomString(16);
            $excShortage->status = $request->status;
            $excShortage->warehouse_import_id = $request->warehouse_import_id;
            $excShortage->warehouse_import_code = $request->warehouse_import_code;
            $excShortage->supplier_id = $request->supplier_id;
            $excShortage->note = $request->note;
            $excShortage->step = $request->step;
            $excShortage->warehouse_import_request_id = $request->warehouse_import_request_id;
            $excShortage->product_import_request_id = $request->product_import_request_id;
            $excShortage->product_import_request_code = $request->product_import_request_code;
            $excShortage->inland_buy_contract_new_id = $request->inland_buy_contract_new_id;
            $excShortage->inland_buy_contract_new_code = $request->inland_buy_contract_new_code;
            $excShortage->invoice2_id = $request->invoice2_id;
            $excShortage->invoice2_code = $request->invoice2_code;
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'delivery_international_general');
                $results[] = $excShortage->attachments;
                $excShortage->attachments = join(', ', $results);
            }
            $excShortage->save();
            $excShortage->generateCode();
            $excShortage->syncProducts($request->products);
            if ($excShortage->status == ExcShortageWarehouseImport::CHO_DUYET) {
                $content = "Bạn có một phiếu báo hàng thừa thiếu cần duyệt từ " . auth()->user()->fullname;
                $url = route("warehouseImport.excShortage.show", $excShortage->id, false);
                $message = "Yêu cầu phiếu báo hàng thừa thiếu đã được gửi!";
                NotificationHelper::sendNotifyWithPermission('Duyệt phiếu báo hàng thừa, thiếu nhập kho', $url, $content, true);
                $excShortage->received_time = Carbon::now()->format('Y-m-d H:i:s');
                $excShortage->save();
            }
            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            Log::error($e);
            DB::rollBack();
            return $this->responseErrors('Tạo tổng hợp vận chuyển quốc tế thất bại!');
        }
    }

    public function excShortageEdit(Request $request, $id) {
        $import = ExcShortageWarehouseImport::findOrFail($id);
        if (!$import->canEdit()) return view('not_found');
        $data = ExcShortageWarehouseImport::getDataForEdit($id);
        $employees = Employee::getAll();
        $arrangeDeliveries = ArrangeGood::where('company_id', auth()->user()->info->company_id)->get();
        $supplies = Supplier::getForSelect();
        // Get Id
        $ids = ExcShortageWarehouseImport::select('warehouse_import_id')->where('warehouse_import_id', '!=', $import->warehouse_import_id)->groupBy('warehouse_import_id')->pluck('warehouse_import_id')->toArray();
        return view('warehouse.warehouse_import_exc.edit', compact(['data', 'employees', 'arrangeDeliveries', 'supplies', 'ids']));
    }

    public function excShortageUpdate(Request $request, $id) {
        $excShortage = ExcShortageWarehouseImport::findOrFail($id);
        if (!$excShortage->canEdit()) {
            return $this->responseErrors('Bạn không có quyền');
        }
        $rule = [
            'status' => 'required|in:1,2',
            'note' => 'required|max:255',
            'attachments' => 'nullable|array|min:1',
            'attachments.*' => 'nullable|file|mimes:ppt,pptx,doc,docx,pdf,xls,xlsx,pg,jpeg,png,zip|max:15240',
            'warehouse_import_id' => 'required',
            'products' => 'required|array|min:1',
        ];
        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Phiếu báo hàng thừa thiếu nhập kho thất bại!', $validate->errors());
        }
        $message = 'Phiếu báo hàng thừa thiếu thành công!';
        DB::beginTransaction();
        try {
            $input = $request->all();
            $excShortage->status = $request->status;
            $excShortage->warehouse_import_id = $request->warehouse_import_id;
            $excShortage->warehouse_import_code = $request->warehouse_import_code;
            $excShortage->supplier_id = $request->supplier_id;
            $excShortage->note = $request->note;
            $excShortage->step = $request->step;
            $excShortage->warehouse_import_request_id = $request->warehouse_import_request_id;
            $excShortage->product_import_request_id = $request->product_import_request_id;
            $excShortage->product_import_request_code = $request->product_import_request_code;
            $excShortage->inland_buy_contract_new_id = $request->inland_buy_contract_new_id;
            $excShortage->inland_buy_contract_new_code = $request->inland_buy_contract_new_code;
            $excShortage->invoice2_id = $request->invoice2_id;
            $excShortage->invoice2_code = $request->invoice2_code;
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'delivery_international_general');
                $results[] = $excShortage->attachments;
                $excShortage->attachments = join(', ', $results);
            }
            $excShortage->save();
            $excShortage->generateCode();
            $excShortage->syncProducts($request->products);
            if ($excShortage->status == ExcShortageWarehouseImport::CHO_DUYET) {
                $content = "Bạn có một phiếu báo hàng thừa thiếu cần duyệt từ " . auth()->user()->fullname;
                $url = route("warehouseImport.excShortage.show", $excShortage->id, false);
                $message = "Yêu cầu phiếu báo hàng thừa thiếu đã được gửi!";
                NotificationHelper::sendNotifyWithPermission('Duyệt phiếu báo hàng thừa, thiếu nhập kho', $url, $content, true);
                $excShortage->received_time = Carbon::now()->format('Y-m-d H:i:s');
                $excShortage->save();
            }
            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            Log::error($e);
            DB::rollBack();
            return $this->responseErrors('Tạo tổng hợp vận chuyển quốc tế thất bại!');
        }
    }

    public function excShortageShow($id)
    {
        $object = ExcShortageWarehouseImport::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = ExcShortageWarehouseImport::getDataForEdit($id);
        $employees = Employee::getAll();
        $arrangeDeliveries = ArrangeGood::where('company_id', auth()->user()->info->company_id)->get();
        $supplies = Supplier::getForSelect();
        // Get Id
        $ids = ExcShortageWarehouseImport::select('warehouse_import_id')->where('warehouse_import_id', '!=', $object->warehouse_import_id)->groupBy('warehouse_import_id')->pluck('warehouse_import_id')->toArray();
        return view('warehouse.warehouse_import_exc.show', compact(['data', 'employees', 'arrangeDeliveries', 'supplies', 'ids', 'object']));
    }

    /**
     * @param $id
     * @return RedirectResponse
     */
    public function excShortageDelete($id)
    {
        $object = ExcShortageWarehouseImport::findOrFail($id);
        if (!$object->canEdit()) {
            $notificationMsg = array(
                "message" => "Không thể xóa phiếu báo hàng thừa thiếu nhập kho",
                "alert-type" => "warning"
            );
            return back()->with($notificationMsg);
        }
        ExcShortageWarehouseImportLot::where('exc_shortage_warehouse_import_id', $object->id)->delete();
        $object->delete();
        $message = array(
            "message" => "Xóa yêu cầu thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('warehouseImport.excShortage.index')->with($message);
    }

    public function excShortageDeleteFile(Request $request, $id) {
        $json = new stdClass();
        $req = ExcShortageWarehouseImport::findOrFail($id);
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

    public function excShortageApprove(Request $request, $id)
    {
        $object = ExcShortageWarehouseImport::findOrFail($id);
        if (!$object->canView()) {
            return $this->responseErrors('Bạn không có quyền');
        }

        $rule = [
            'status' => 'required|numeric',
        ];

        if ($request->status == ExcShortageWarehouseImport::DANG_TAO) {
            $rule = array_merge($rule, [
                'approve_comment' => 'required'
            ]);
        }

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Thao tác thất bại!', $validate->errors());
        }

        $message = 'Thao tác thành công';
        DB::beginTransaction();
        try {
            $status = $request->status;
            $object->status = $status;
            $url = route("warehouseImport.excShortage.show", $object->id, false);

            if ($request->status == ExcShortageWarehouseImport::DA_DUYET) {
                $object->approved_by = auth()->user()->id;
                $object->approve_comment = $request->approve_comment;
                $object->approved_time = Carbon::now()->format('Y-m-d H:i:s');
                $content = "Phiểu báo hàng thừa thiếu nhập kho đã được duyệt bởi " . auth()->user()->fullname . "</b>";

                NotificationHelper::sendNotify($object->created_by, $url, $content, auth()->user()->id);
            }

            if ($request->status == ExcShortageWarehouseImport::DANG_TAO) {
                $object->status = ExcShortageWarehouseImport::DA_HUY;
                if($request->approve_comment){
                    $object->approve_comment = $request->approve_comment;
                }
                $content = "Phiểu báo hàng thừa thiếu nhập kho không được duyệt bởi " . auth()->user()->fullname . "</b>";

                NotificationHelper::sendNotify($object->created_by, $url, $content, auth()->user()->id);
            }
            $object->save();
            DB::commit();
            return $this->responseSuccess('', $message);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function getDataForBillPaymentRequest($id, Request $request)
    {
        $json = new stdClass();
        $contract = WarehouseImport::query()->where('id', $id)->with(['employee_create'])
            ->select('id', 'code', 'created_by', 'supplier_id')->first();

        list($status, $message, $data) = $contract->getDataForBillPaymentRequest($request);
        $contract->payment_money = $data;
        $json->success = $status;
        $json->message = $message;
        $json->data = $contract;
        return Response::json($json);
    }


}
