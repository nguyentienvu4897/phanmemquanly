<?php

namespace App\Http\Controllers\Warehouse;

use App\Contract;
use App\Employee;
use App\Helpers\CmcS3Helper;
use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Notification;
use App\Model\Common\PrintTemplate;
use App\Model\Common\ReportTemplate;
use App\Model\Sale\Customer;
use App\Model\Sale\Firm\Contract\FirmContractTab;
use App\Model\Sale\Firm\Contract\FirmContractTabProduct;
use App\Model\Sale\RuleContract;
use App\Model\Sale\Supplier;
use App\Model\Warehouse\ActivityHasDeliveryTrip;
use App\Model\Warehouse\ArrangeGood;
use App\Model\Warehouse\BorrowSellTabProduct;
use App\Model\Warehouse\DeliveryTrip;
use App\Model\Warehouse\ExportModel;
use App\Model\Warehouse\JoinExportRequest;
use App\Model\Warehouse\Position;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\ProductExportTabProduct;
use App\Model\Warehouse\StockPositionDetail;
use App\Model\Warehouse\TmpWarehouseExportLot;
use App\Model\Warehouse\TmpWarehouseExportLotDetail;
use App\Model\Warehouse\Warehouse;
use App\Model\Warehouse\WarehouseExportArrangeDelivery;
use App\Model\Warehouse\WarehouseExport as ThisModel;
use App\Model\Warehouse\WarehouseExport;
use App\Model\Warehouse\WarehouseExportArrangeDeliveryExecutors;
use App\Model\Warehouse\WarehouseExportLot;
use App\Model\Warehouse\WarehouseExportLotDetail;
use App\Model\Warehouse\WarehouseExportLotPackage;
use App\Model\Warehouse\WarehouseExportRequest;
use App\Model\Warehouse\WarehouseExportTabProduct;
use App\Model\Warehouse\WarehouseImportExportArrangeDelivery;
use App\Model\Warehouse\WarehouseImportExportArrangeDeliveryExecutor;
use App\Model\Warehouse\WarehouseReImport;
use App\Product;
use App\Services\Sale\SupportAccountingService;
use Auth;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use Response;
use stdClass;
use Validator;
use Yajra\DataTables\DataTables;

class WarehouseExportsController extends Controller
{
    use ResponseTrait;
    protected $view = 'warehouse.warehouse_exports';

    public function index(Request $request) {
        $type = $request->get('type', 'index');
        // $templates = ReportTemplate::printAcceptanceDeliveryTemplates();
        $templates = PrintTemplate::printAcceptanceDeliveryTemplates();
        return view($this->view.'.index', compact(['type', 'templates']));
    }

    // Hàm phân trang, search cho datatable
	public function searchData(Request $request)
	{
        $objects = ThisModel::searchByFilter($request);
        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                $result = '';
                if ($object->step == ThisModel::DANG_XUAT || !$object->step) $result = '<div><a href="'.route('warehouseExport.show', $object->id).'">'.$object->code.'</a></div>';
                if ($object->step == ThisModel::DANG_LAY) $result = '<div><a href="'.route('warehouseExport.pick', $object->id).'">'.$object->code.'</a></div>';
                if ($object->parent_warehouse_export) {
                    $result = $result.'<small><i>Xuất lại cho phiếu <a href="'.route('warehouseExport.show', $object->parent_warehouse_export_id) .'"><small>'.$object->parent_warehouse_export->code .'</small></a></i></small>';
                }
                return $result;
            })
            ->editColumn('warehouse_export_request', function ($object) {
                return '<a href="'.route('warehouseExportRequest.show', $object->warehouse_export_request_id).'">'.$object->warehouse_export_request->code.'</a>';
            })
            ->editColumn('requester', function ($object) {
                return $object->warehouse_export_request->employee_create->info->department->code.' - '.$object->warehouse_export_request->employee_create->fullname;
            })
            ->editColumn('product_export_requester', function ($object) {
                if ($object->type == ThisModel::XUAT_GHEP) return $object->warehouse_export_request->join_export_request->employee_create->info->department->code.' - '.$object->warehouse_export_request->join_export_request->employee_create->fullname;
                if ($object->type == ThisModel::XUAT_TACH) return $object->warehouse_export_request->split_export_request->employee_create->info->department->code.' - '.$object->warehouse_export_request->split_export_request->employee_create->fullname;
                else return $object->warehouse_export_request->product_export_request->employee_create->info->department->code.' - '.$object->warehouse_export_request->product_export_request->employee_create->fullname;
            })
            ->editColumn('creater', function ($object) {
                return $object->employee_create->fullname;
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
            ->editColumn('status', function ($object) {
                if ($object->status == 1) {
                    return '<span class="bg-success status-span">Đã hạch toán</span>';
                } else if ($object->status == 2) {
                    return '<span class="bg-danger status-span">Chờ duyệt</span>';
                } else if ($object->status == 3) {
                    return '<span class="bg-danger status-span">Đang tạo</span>';
                } else if ($object->status == 4) {
                    return '<span class="bg-danger status-span">Không duyệt</span>';
                } else if ($object->status == 5) {
                    return '<span class="bg-danger status-span">Đã nhập lại</span>';
                } else if ($object->status == 6) {
                    return '<span class="bg-success status-span">Đã xuất lại</span>';
                } else if ($object->status == 7) {
                    return '<span class="bg-success status-span">Đang hạch toán</span>';
                } else if ($object->status == 8) {
                    return '<span class="bg-danger status-span">Đã hủy</span>';
                }
            })
            ->addColumn('step', function ($object) {
                if ($object->step == ThisModel::DANG_XUAT && $object->status != 3) {
                    return '<span class="bg-success status-span">Hoàn thành xuất kho</span>';
                } else if ($object->step == ThisModel::DANG_XUAT) {
                    return '<span class="bg-warning status-span">Đang xuất kho</span>';
                } else if ($object->step == ThisModel::DANG_LAY) {
                    return '<span class="bg-warning status-span">Đang đi lấy hàng</span>';
                }
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canPick()) {
                    $result = $result.' <a href="'.route('warehouseExport.pick', $object->id).'" class="dropdown-item" title="Phiếu lấy hàng"><i class="fa fa-angle-right"></i> Phiếu lấy hàng</a>';
                }
                if ($object->canEdit()) {
                    $text = "Sửa phiếu";
                    if ($object->step == ThisModel::DANG_LAY) $text = "Xuất kho";
                    $result = $result.' <a href="'.route('warehouseExport.edit', $object->id).'" class="dropdown-item" title="'.$text.'"><i class="fa fa-angle-right"></i> '.$text.'</a>';
                }
                if ($object->canApprove()) {
                    $result = $result.' <a href="'.route('productExport.create').'?warehouse_export_id='.$object->id.'" class="dropdown-item" title="Tạo phiếu xuất hàng"><i class="fa fa-angle-right"></i> Tạo phiếu xuất hàng</a>';
                }
                if ($object->canReImport()) {
                    $result = $result.' <a href="'.route('warehouseReImport.create').'?warehouse_export_id='.$object->id.'" class="dropdown-item" title="Tạo phiếu nhập lại"><i class="fa fa-angle-right"></i> Tạo phiếu nhập lại</a>';
                }
                if ($object->canReExport()) {
                    $result = $result.' <a href="'.route('warehouseExport.reExport', $object->id).'" class="dropdown-item" title="Tạo phiếu xuất lại"><i class="fa fa-angle-right"></i> Tạo phiếu xuất lại</a>';
                }
                if ($object->canCancel()) {
                    $result = $result.' <a href="'.route('warehouseExport.cancel', $object->id).'" class="dropdown-item confirm" title="Hủy"><i class="fa fa-angle-right"></i> Hủy</a>';
                }
                if ($object->canDeliveryReport()) {
                    $result = $result.' <a href="#" class="dropdown-item print-acceptance-report"
                        data-object-id="'.$object->id.'"
                        title="In biên bản giao nhận - bàn giao"><i class="fa fa-angle-right"></i>  In biên bản giao nhận - bàn giao</a>';
                }
                $result = $result.' <a href="'.route('warehouseExport.print', $object->id).'" class="dropdown-item" title="In" target="_blank"><i class="fa fa-angle-right"></i> In</a>';

                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'warehouse_export_request', 'status', 'action', 'step'])
            ->addIndexColumn()
            ->make(true);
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

    public function edit(Request $request, $id) {
        $export = ThisModel::findOrFail($id);
        if (!$export->pick_finished) {
            $message = array(
                "message" => "Chưa hoàn thành lấy hàng!",
                "alert-type" => "warning"
            );
            return redirect()->back()->with($message);
        }
        if (!$export->canEdit()) return view('not_found');
        $data = ThisModel::getDataForEdit($id);

        $canChangeTransportType = true;

        foreach($data['trips'] as $t) {
            if ($t['trip']['status'] == 3 ) {
                $canChangeTransportType = false;
                break;
            }
        }

        $data['canChangeTransportType'] = $canChangeTransportType;

        $employees = Employee::getEmployeeActive();
        $arrangeDeliveries = ArrangeGood::where('company_id', $export->company_id)->get();
        $supplies = Supplier::query()->get();

        return view($this->view.'.edit', compact(['data', 'export', 'employees', 'arrangeDeliveries', 'supplies']));
    }

    public function show(Request $request, $id) {
        $export = ThisModel::findOrFail($id);
        if (!$export->canView()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        $employees = Employee::getEmployeeActive();
        $arrangeDeliveries = ArrangeGood::where('company_id', $export->company_id)->get();
        $supplies = Supplier::getForSelect();

        return view($this->view.'.show', compact(['data', 'export', 'employees', 'arrangeDeliveries', 'supplies']));
    }


    public function getDataForShow(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        $json->success = true;
        $json->data = ThisModel::getDataForShow($id);
        return Response::json($json);
    }

    // Tạo phiếu xuất kho
    public function create(Request $request) {
        $employees = Employee::getEmployeeActive();
        $arrangeDeliveries = ArrangeGood::where('company_id', auth()->user()->info->company_id)->get();
        $supplies = Supplier::query()->get();

        return view($this->view.'.create', compact(['employees', 'arrangeDeliveries', 'supplies']));
    }

    public function store(Request $request) {
        $rule = [
            'warehouse_export_request_id' => [
                'required',
                'exists:warehouse_export_requests,id'
            ],
            'note' => 'nullable|max:255',
            'receiver_id' => 'required|exists:employees,id',
            'lots' => 'required|array|min:1',
            'lots.*.product_id' => 'required|exists:products,id',
            'lots.*.unit_id' => 'required',
            'lots.*.export_unit_id' => 'required',
            'lots.*.detail_type' => 'required',
            'lots.*.details' => 'required|array|min:1',
            'lots.*.details.*.qty' => 'required|numeric|min:0|max:999999',
            'lots.*.details.*.position_id' => 'nullable|required_unless:lots.*.details.*.qty,0',
            'lots.*.details.*.import_lot_id' => 'nullable|required_unless:lots.*.details.*.qty,0',
            'tabs' => 'nullable|array|min:1',
            'tabs.*.firm_contract_tab_id' => 'required|exists:firm_contract_tabs,id',
            'tabs.*.products' => 'required|array|min:1',
            'tabs.*.products.*.qty' => 'required|numeric|min:0|max:999999',
            'tabs.*.products.*.export_qty' => 'required|numeric|min:0|max:999999',
            'tabs.*.products.*.product_id' => 'required',
            'tabs.*.products.*.unit_id' => 'required',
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
                'warehouse_export_request_id.required' => 'Bắt buộc phải chọn',
                'note.max' => 'Không được vượt quá 255 ký tự',
                'receiver_id.required' => 'Bắt buộc phải nhập',
                'lots.*.export_unit_id.required' => 'Bắt buộc phải nhập',
                'lots.*.details.required' => 'Bắt buộc phải nhập',
                'lots.*.details.min' => 'Bắt buộc phải nhập',
                'lots.*.details.*.qty.required' => 'Bắt buộc phải nhập',
                'lots.*.details.*.qty.min' => 'Bắt buộc phải nhập',
                'lots.*.details.*.qty.max' => 'Không hợp lệ',
                'lots.*.details.*.export_qty.required' => 'Bắt buộc phải nhập',
                'lots.*.details.*.export_qty.min' => 'Bắt buộc phải nhập',
                'lots.*.details.*.export_qty.max' => 'Không hợp lệ',
                'lots.*.details.*.position_id.required' => 'Bắt buộc phải nhập',
                'lots.*.details.*.import_lot_id.required' => 'Bắt buộc phải nhập',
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

        list($status, $message) = $this->validateLots($request->lots);
        if (!$status) {
            $json->success = $status;
            $json->message = $message;
            return Response::json($json);
        }

        $parent = WarehouseExportRequest::where('id', $request->warehouse_export_request_id)->firstOrFail();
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

        // validate hàng hóa xuất khuyến mại - nếu hàng hóa bán đã được xuất hết thì mới được xuất khuyến mại
        $is_export_completed = true;
        if ($parent->type == ExportModel::XUAT_KM_HD_HANG) {
            $is_export_completed = true;
            foreach ($request->tabs as $tab) {
                $tab_promotion = FirmContractTab::query()->find($tab['firm_contract_tab_id']);
                if (!$tab_promotion) continue;
                $tab_sell = FirmContractTab::query()->where('combo_campaign_id', $tab_promotion->combo_campaign_id)
                ->where('firm_contract_id', $tab_promotion->firm_contract_id)
                ->where('tab_combo_product', 0)->first();
                $tab_products = $tab_sell->products ?? [];
                foreach ($tab_products as $product) {
                    $product_export_tab_product = ProductExportTabProduct::query()->from('product_export_tab_products as petp')
                    ->select([
                        DB::raw('SUM(petp.qty) as qty'),
                    ])
                    ->leftJoin('product_exports as pe', 'pe.id', '=', 'petp.product_export_id')
                    ->where('petp.firm_contract_id', $tab_sell->firm_contract_id)
                    ->where('petp.firm_contract_tab_id', $tab_sell->id)
                    ->where('petp.product_id', $product->product_id)
                    ->where('pe.status', 1)
                    ->where('pe.is_export_direct', 1)
                    ->groupBy('petp.product_id', 'petp.firm_contract_tab_id', 'petp.firm_contract_id')
                    ->first();

                    // tính số lượng hàng hóa đã đc xuất kho
                    $warehouse_export_tab_product = WarehouseExportTabProduct::query()->from('warehouse_export_tab_products as wetp')
                    ->select([DB::raw('SUM(wetp.qty) as qty')])
                    ->leftJoin('warehouse_exports as we', 'wetp.warehouse_export_id', '=', 'we.id')
                    ->where('wetp.firm_contract_id', $tab_sell->firm_contract_id)
                    ->where('wetp.firm_contract_tab_id', $tab_sell->id)
                    ->where('wetp.product_id', $product->product_id)
                    ->groupBy('wetp.product_id', 'wetp.firm_contract_tab_id', 'wetp.firm_contract_id')
                    ->first();

                    $borrow_sell_tab_product = BorrowSellTabProduct::query()
                    ->select([DB::raw('SUM(qty) as qty')])
                    ->where('firm_contract_id', $tab_sell->firm_contract_id)
                    ->where('firm_contract_tab_id', $tab_sell->id)
                    ->where('product_id', $product->product_id)
                    ->groupBy('product_id', 'firm_contract_tab_id', 'firm_contract_id')
                    ->first();


                    if ($product->quantity >  (($product_export_tab_product->qty ?? 0) + ($warehouse_export_tab_product->qty ?? 0) + ($borrow_sell_tab_product->qty ?? 0))) {
                        $is_export_completed = false;
                    }
                }
            }
            if (!$is_export_completed) {
                return $this->responseErrors('Hàng khuyến mại có hàng bán chưa được xuất hết!');
            }
        }

        DB::beginTransaction();
        try {
            $object = new ThisModel();
            $object->code = randomString(20);
            $object->type = $parent->type;
            $object->contract_id = $parent->contract_id;
            $object->service_contract_id = $parent->service_contract_id;
            $object->wr_service_contract_id = $parent->wr_service_contract_id;
            $object->project_contract_id = $parent->project_contract_id;
            $object->firm_contract_id = $parent->firm_contract_id;
            $object->firm_contract_tab_id = $parent->firm_contract_tab_id;
            $object->warehouse_export_request_id = $request->warehouse_export_request_id;
            $object->product_export_request_id = $parent->product_export_request_id;
            $object->department = Auth::user()->info->department->name;
            $object->employee_phone = Auth::user()->info->telephone;
            $object->employee_email = Auth::user()->info->email;
            if ($parent->product_export_request) {
                $object->transition_type = $request->transition_type;
                $object->total_km_expected = $parent->product_export_request->total_km_expected;
            } else {
                $object->transition_type = ProductExportRequest::TU_VAN_CHUYEN;
            }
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

            $object->warehouse_id = $parent->warehouse_id;
            $object->import_warehouse_id = $parent->import_warehouse_id;
            $object->receiver_id = $request->receiver_id;
            $object->note = $request->note;
            $object->status = $request->status;
            $object->step = ThisModel::DANG_LAY;

            $object->is_bulky = $request->is_bulky;

            $object->save();

            $object->generateCode();

            if ($request->arrange_delivery['rent_type']) {
                $warehouse_arrange_delivery = new WarehouseImportExportArrangeDelivery();
                $arrange_delivery = ArrangeGood::where('id', $request->arrange_delivery['arrange_type'])->first();
                $warehouse_arrange_delivery->fill($request->arrange_delivery);
                $warehouse_arrange_delivery->parent_id = $object->id;
                $warehouse_arrange_delivery->request_id = $request->warehouse_export_request_id;
                $warehouse_arrange_delivery->type = WarehouseImportExportArrangeDelivery::TYPES[2]['type'];
                $warehouse_arrange_delivery->type_name = WarehouseImportExportArrangeDelivery::TYPES[2]['type_name'];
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
            foreach ($parent->products as $product) {
                if (!$product->need_export || $product->qty == 0) continue;
                $lot = null;
                foreach($request->lots as $l) {
                    if ($l['product_id'] == $product->product_id &&
                        $l['unit_id'] == $product->unit_id &&
                        $l['detail_type'] == $product->detail_type &&
                        setDefault($l, 'service_contract_item_product_id') == $product->service_contract_item_product_id &&
                        setDefault($l, 'wr_service_contract_item_id') == $product->wr_service_contract_item_id &&
                        setDefault($l, 'project_contract_tab_product_id') == $product->project_contract_tab_product_id &&
                        setDefault($l, 'firm_contract_tab_product_id') == $product->firm_contract_tab_product_id &&
                        setDefault($l, 'order_import_detail_id') == $product->order_import_detail_id &&
                        setDefault($l, 'inland_notify_detail_id') == $product->inland_notify_detail_id &&
                        setDefault($l, 'rule_inland_notify_detail_id') == $product->rule_inland_notify_detail_id) {
                        $lot = $l;
                        break;
                    }
                }
                if ($lot && count($lot['details'])) {
                    $l = new TmpWarehouseExportLot();
                    $l->product_id = $product->product_id;
                    $l->service_contract_item_product_id = $product->service_contract_item_product_id;
                    $l->wr_service_contract_item_id = $product->wr_service_contract_item_id;
                    $l->project_contract_tab_product_id = $product->project_contract_tab_product_id;
                    $l->firm_contract_tab_product_id = $product->firm_contract_tab_product_id;
                    $l->order_import_detail_id = $product->order_import_detail_id;
                    $l->inland_notify_detail_id = $product->inland_notify_detail_id;
                    $l->rule_inland_notify_detail_id = $product->rule_inland_notify_detail_id;
                    $l->product_name = $product->product_name;
                    $l->model_name = $product->model_name;
                    $l->unit_id = $product->unit_id;
                    $l->export_unit_id = $lot['export_unit_id'];
                    $l->unit_name = $product->unit_name;
                    $l->brand_name = $product->brand_name;
                    $l->code = $product->code;
                    $l->detail_type = $product->detail_type;
                    $l->request_qty = $product->qty;
                    $l->unit_coefficient = Product::getUnitCoefficient($product->product_id, $product->unit_id);
                    $l->export_unit_coefficient = Product::getUnitCoefficient($product->product_id, $l->export_unit_id);
                    $export_unit_qty = 0;
                    foreach($lot['details'] as $d) {
                        $export_unit_qty += $d['qty'];
                    }
                    $l->export_unit_qty = $export_unit_qty;
                    $l->qty = $export_unit_qty * $l->export_unit_coefficient / $l->unit_coefficient;

                    if ($l->qty != floor($l->qty) && $l->export_unit_coefficient != 1) {
                        DB::rollBack();
                        $json->success = false;
                        $json->need_refresh = true;
                        $json->message = "Số lượng không hợp lệ";
                        return Response::json($json);
                    }

                    if ($l->qty > $product->qty) {
                        DB::rollBack();
                        $json->success = false;
                        $json->need_refresh = true;
                        $json->message = "Không thể xuất quá số lượng đề nghị. Vui lòng kiểm tra lại";
                        return Response::json($json);
                    }
                    if ($object->type == ThisModel::XUAT_GHEP && $l->qty != $product->qty) {
                        DB::rollBack();
                        $json->success = false;
                        $json->message = "Không thể xuất khác số lượng đề nghị. Vui lòng kiểm tra lại";
                        return Response::json($json);
                    }

                    $l->parent_id = $object->id;
                    $l->save();
                    foreach($lot['details'] as $d) {
                        if(!$d['qty']) continue;
                        $position = Position::findOrFail($d['position_id']);

                        $stock = StockPositionDetail::where('position_id', $d['position_id'])
                            ->where('product_id', $l['product_id'])
                            ->where('import_lot_id', $d['import_lot_id'])
                            ->first();
                        if ($d['qty'] * $l->export_unit_coefficient > $stock->qty) {
                            DB::rollBack();
                            $json->success = false;
                            $json->need_refresh = true;
                            $json->message = "Không thể xuất quá số lượng tồn. Vui lòng kiểm tra lại";
                            return Response::json($json);
                        }
                        $detail = new TmpWarehouseExportLotDetail();
                        $detail->product_id = $product->product_id;
                        $detail->qty = $d['qty'];
                        $detail->position_id = $d['position_id'];
                        $detail->import_lot_id = $d['import_lot_id'];
                        $detail->position_code = $position->code;
                        $detail->parent_id = $l->id;
                        $detail->index = 0;
                        $detail->save();

                        if (isset($products_qty[$product->product_id.'|'.$product->unit_id])) {
                            $products_qty[$product->product_id.'|'.$product->unit_id] += floatval($d['qty']);
                        } else {
                            $products_qty[$product->product_id.'|'.$product->unit_id] = floatval($d['qty']);
                        }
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
                        if (!$product['export_qty']) continue;
                        $key = $product['product_id'] . '|' . $product['unit_id'];
                        if (!isset($tab_products_qty[$key])) {
                            $tab_products_qty[$key] = 0;
                        }
                        $tab_products_qty[$key] += $product['export_qty'];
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
            $json->message = "Phiếu đã được lưu. Hãy tạo phiếu đi lấy hàng";
            $json->data = $object;

            if ($object->type == ThisModel::XUAT_GHEP) {
                $join_export_request = $parent->join_export_request;
                $join_export_request->status = JoinExportRequest::DANG_XUAT_KHO;
                $join_export_request->save();
            }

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
            'receiver_id' => 'required|exists:employees,id',
            'lots' => 'required|array|min:1',
            'lots.*.product_id' => 'required|exists:products,id',
            'lots.*.unit_id' => 'required',
            'lots.*.export_unit_id' => 'required',
            'lots.*.detail_type' => 'required',
            'lots.*.details' => 'nullable|array|min:0',
            'lots.*.details.*.qty' => 'required|numeric|min:0|max:999999',
            'lots.*.details.*.position_id' => 'nullable|required_unless:lots.*.details.*.qty,0',
            'lots.*.details.*.import_lot_id' => 'nullable|required_unless:lots.*.details.*.qty,0',
            'total_packages' => 'nullable|numeric|min:0|max:999999',
            'tabs' => 'nullable|array|min:1',
            'tabs.*.firm_contract_tab_id' => 'required|exists:firm_contract_tabs,id',
            'tabs.*.products' => 'required|array|min:1',
            'tabs.*.products.*.qty' => 'required|numeric|min:0|max:999999',
            'tabs.*.products.*.product_id' => 'required',
            'tabs.*.products.*.unit_id' => 'required',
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
            ]);

            $is_gui_hang = false;

            if(@$request->trips) {
                foreach ($request->trips as $trip) {
                    $delivery_trip = DeliveryTrip::query()->find($trip['delivery_trip_id']);
                    if($delivery_trip->is_sent) {
                        $is_gui_hang = true;
                        break;
                    }
                }
            }

            if(! $is_gui_hang) {
                $rule = array_merge($rule, [
                    'total_km_actual' => 'required|numeric|min:1|max:999999',
                    'road_id' => 'required|exists:roads,id',
                ]);
                if ($request->total_km_actual != $object->total_km_expected) {
                    $rule = array_merge($rule, [
                        'transition_note' => 'required',
                    ]);
                }
            }


        }

        if ($request->status == 2 && !$object->attachments) {
            $rule = array_merge($rule, [
                'attachments' => 'required|array|min:1',
                'attachments.*' => 'required|file|mimes:pdf,jpeg,jpg,png,doc,csv,xlsx,xls,docx'
            ]);
        } else {
            $rule = array_merge($rule, [
                'attachments' => 'nullable|array|min:1',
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
                'receiver_id.required' => 'Bắt buộc phải nhập',
                'lots.*.export_unit_id.required' => 'Bắt buộc phải nhập',
                'lots.*.details.required' => 'Bắt buộc phải nhập',
                'lots.*.details.min' => 'Bắt buộc phải nhập',
                'lots.*.details.*.qty.required' => 'Bắt buộc phải nhập',
                'lots.*.details.*.qty.min' => 'Bắt buộc phải nhập',
                'lots.*.details.*.qty.max' => 'Không hợp lệ',
                'lots.*.details.*.position_id.required' => 'Bắt buộc phải nhập',
                'lots.*.details.*.import_lot_id.required' => 'Bắt buộc phải nhập',
                'attachments.required' => 'Bắt buộc phải chọn',
                'attachments.min' => 'Bắt buộc phải chọn',
                'attachments.*.required' => 'Bắt buộc phải chọn',
                'attachments.*.file' => 'Không hợp lệ',
                'attachments.*.mimes' => 'Không hợp lệ',
                'total_packages.required' => 'Bắt buộc phải nhập',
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

        list($status, $message) = $this->validateLots($request->lots);
        if (!$status) {
            $json->success = $status;
            $json->message = $message;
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

        if ($object->trip && $object->trip->status == 1 && $request->trip_id != $object->trip_id) {
            $json->success = false;
            $json->message = "Chuyến xe đã duyệt không thể thay đổi";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $warehouse = Warehouse::find($request->warehouse_id);
            $parent = WarehouseExportRequest::where('id', $request->warehouse_export_request_id)->firstOrFail();
            $object->department = Auth::user()->info->department->name;
            $object->employee_phone = Auth::user()->info->telephone;
            $object->employee_email = Auth::user()->info->email;
            $object->receiver_id = $request->receiver_id;
            $object->note = $request->note;
            $object->status = $request->status;
            $object->is_bulky = $request->is_bulky;
            $object->transition_type = $request->transition_type;

            if ($object->transition_type == ThisModel::CONG_TY_VAN_CHUYEN) {
                $approved = [];
                foreach($object->trips as $t) {
                    $exist = null;
                    foreach($request->trips as $tr) {
                        if ($tr['delivery_trip_id'] == $t->delivery_trip_id) $exist = $tr;
                    }

                    if ($t->trip->status == 1 || $t->trip->status == 3 || $t->trip->status == 4) array_push($approved, $t->delivery_trip_id);
                    if (($t->trip->status == 1 || $t->trip->status == 3 || $t->trip->status == 4) && !$exist) {
                        DB::rollBack();
                        $json->success = false;
                        $json->message = "Chuyến xe không hợp lệ";
                        return Response::json($json);
                    }
                }

                ActivityHasDeliveryTrip::where('warehouse_export_id', $object->id)->whereNotIn('delivery_trip_id', $approved)->delete();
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
                    $t->warehouse_export_id = $object->id;
                    $t->delivery_trip_id = $tr['delivery_trip_id'];
                    $t->vehicle_id = $trip->vehicle_id;
                    $t->vehicle_owner_id = $trip->vehicle->owner;
                    $t->vehicle_company_id = $trip->vehicle->company_id;
                    $t->save();
                }
                $object->road_id = $request->road_id;
                $object->total_km_actual = $request->total_km_actual;
                $object->transition_note = $request->transition_note;
            } else {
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

            $object->step = ThisModel::DANG_XUAT;
            $object->total_packages = $request->total_packages;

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

            if ($request->arrange_delivery['id']) {
                $warehouse_arrange_delivery = WarehouseImportExportArrangeDelivery::where('id', $request->arrange_delivery['id'])->first();
                if($request->arrange_delivery['arrange_type'] && $request->arrange_delivery['rent_type']) {
                    $arrange_delivery = ArrangeGood::where('id', $request->arrange_delivery['arrange_type'])->first();
                    $warehouse_arrange_delivery->fill($request->arrange_delivery);
                    $warehouse_arrange_delivery->parent_id = $object->id;
                    $warehouse_arrange_delivery->request_id = $request->warehouse_export_request_id;
                    if ($request->arrange_delivery['rent_type'] == 1) {
                        $warehouse_arrange_delivery->rent_type_name = 'Công ty';
                    } elseif ($request->arrange_delivery['rent_type'] == 2) {
                        $warehouse_arrange_delivery->rent_type_name = 'Thuê ngoài';
                    }
                    $warehouse_arrange_delivery->arrange_type_name = $arrange_delivery->type_name;
                    $warehouse_arrange_delivery->save();

                    if ($request->executors) {
                        $warehouse_arrange_delivery->excutors()->delete();

                        foreach ($request->executors as $key => $exe) {
                            $warehouse_arrange_delivery_executor = new WarehouseImportExportArrangeDeliveryExecutor();
                            $warehouse_arrange_delivery_executor->employee_id = $exe['employee_id'];
                            $warehouse_arrange_delivery_executor->employee_name = $exe['employee_name'];
                            $warehouse_arrange_delivery_executor->employee_price = $exe['employee_price'];
                            $warehouse_arrange_delivery_executor->parent_id= $object->id;
                            $warehouse_arrange_delivery_executor->warehouse_import_export_arrange_delivery_id = $warehouse_arrange_delivery->id;
                            $warehouse_arrange_delivery_executor->type = $warehouse_arrange_delivery->type;
                            $warehouse_arrange_delivery_executor->type_name = $warehouse_arrange_delivery->type_name;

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
                $warehouse_arrange_delivery->request_id = $request->warehouse_export_request_id;
                $warehouse_arrange_delivery->type = WarehouseImportExportArrangeDelivery::TYPES[2]['type'];
                $warehouse_arrange_delivery->type_name = WarehouseImportExportArrangeDelivery::TYPES[2]['type_name'];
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


            $lot_ids = WarehouseExportLot::where('parent_id', $object->id)->pluck('id')->toArray();
            WarehouseExportLotDetail::whereIn('parent_id', $lot_ids)->delete();
            WarehouseExportLotPackage::whereIn('warehouse_export_lot_id', $lot_ids)->delete();
            WarehouseExportLot::where('parent_id', $object->id)->delete();
            $products_qty = [];
            foreach ($parent->products as $product) {
                if (!$product->need_export || $product->qty == 0) continue;
                $lot = null;
                foreach($request->lots as $l) {
                    if ($l['product_id'] == $product->product_id &&
                        $l['unit_id'] == $product->unit_id &&
                        $l['detail_type'] == $product->detail_type &&
                        setDefault($l, 'service_contract_item_product_id') == $product->service_contract_item_product_id &&
                        setDefault($l, 'wr_service_contract_item_id') == $product->wr_service_contract_item_id &&
                        setDefault($l, 'project_contract_tab_product_id') == $product->project_contract_tab_product_id &&
                        setDefault($l, 'firm_contract_tab_product_id') == $product->firm_contract_tab_product_id &&
                        setDefault($l, 'order_import_detail_id') == $product->order_import_detail_id &&
                        setDefault($l, 'inland_notify_detail_id') == $product->inland_notify_detail_id &&
                        setDefault($l, 'rule_inland_notify_detail_id') == $product->rule_inland_notify_detail_id) {
                        $lot = $l;
                        break;
                    }
                }
                if ($lot) {
                    if (!isset($lot['details']) || !$lot['details'] || !count($lot['details'])) $lot['details'] = [];
                    $l = new WarehouseExportLot();
                    $l->product_id = $product->product_id;
                    $l->service_contract_item_product_id = $product->service_contract_item_product_id;
                    $l->wr_service_contract_item_id = $product->wr_service_contract_item_id;
                    $l->project_contract_tab_product_id = $product->project_contract_tab_product_id;
                    $l->firm_contract_tab_product_id = $product->firm_contract_tab_product_id;
                    $l->order_import_detail_id = $product->order_import_detail_id;
                    $l->inland_notify_detail_id = $product->inland_notify_detail_id;
                    $l->rule_inland_notify_detail_id = $product->rule_inland_notify_detail_id;
                    $l->product_name = $product->product_name;
                    $l->model_id = $product->model_id;
                    $l->model_name = $product->model_name;
                    $l->unit_id = $product->unit_id;
                    $l->export_unit_id = $lot['export_unit_id'];
                    $l->unit_name = $product->unit_name;
                    $l->brand_id = $product->brand_id;
                    $l->brand_name = $product->brand_name;
                    $l->code = $product->code;
                    $l->detail_type = $product->detail_type;
                    $l->request_qty = $product->qty;
                    $l->package = isset($lot['package']) ? $lot['package'] : '';
                    $l->unit_coefficient = Product::getUnitCoefficient($product->product_id, $product->unit_id);
                    $l->export_unit_coefficient = Product::getUnitCoefficient($product->product_id, $l->export_unit_id);
                    $export_unit_qty = 0;
                    foreach($lot['details'] as $d) {
                        $export_unit_qty += $d['qty'];
                    }
                    $l->export_unit_qty = $export_unit_qty;
                    $l->qty = $export_unit_qty * $l->export_unit_coefficient / $l->unit_coefficient;

					// Nếu xuất theo đv khác thì sl quy đổi về đơn vị gốc phải là số nguyên
                    if ($l->qty != floor($l->qty) && $l->export_unit_coefficient != 1) {
                        DB::rollBack();
                        $json->success = false;
                        $json->need_refresh = true;
                        $json->message = "Số lượng không hợp lệ";
                        return Response::json($json);
                    }

                    if ($l->qty > $product->qty) {
                        DB::rollBack();
                        $json->success = false;
                        $json->need_refresh = true;
                        $json->message = "Không thể xuất quá số lượng đề nghị. Vui lòng kiểm tra lại";
                        return Response::json($json);
                    }
                    if ($object->type == ThisModel::XUAT_GHEP && $l->qty != $product->qty) {
                        DB::rollBack();
                        $json->success = false;
                        $json->message = "Không thể xuất khác số lượng đề nghị. Vui lòng kiểm tra lại";
                        return Response::json($json);
                    }
                    $l->export_qty = $l->qty * $l->unit_coefficient;
                    $l->parent_id = $object->id;
                    $l->save();

                    $l->syncPackages(isset($lot['packages']) ? $lot['packages'] : []);

                    foreach($lot['details'] as $d) {
                        if (!$d['qty']) continue;
                        $position = Position::findOrFail($d['position_id']);
                        $stock = StockPositionDetail::where('position_id', $d['position_id'])
                            ->where('product_id', $l['product_id'])
                            ->where('import_lot_id', $d['import_lot_id'])
                            ->firstOrFail();
                        if ($d['qty'] * $l->export_unit_coefficient > $stock->qty) {
                            DB::rollBack();
                            $json->success = false;
                            $json->need_refresh = true;
                            $json->message = "Không thể xuất quá số lượng tồn. Vui lòng kiểm tra lại";
                            return Response::json($json);
                        }
                        $detail = new WarehouseExportLotDetail();
                        $detail->product_id = $product->product_id;
                        $detail->product_name = $product->product_name;
                        $detail->unit_name = $l->export_unit->name;
                        $detail->qty = $d['qty'];
                        $detail->position_id = $d['position_id'];
                        $detail->import_lot_id = $d['import_lot_id'];
                        $detail->position_code = $position->code;
                        $detail->parent_id = $l->id;
                        $detail->save();

                        if (isset($products_qty[$product->product_id.'|'.$product->unit_id])) {
                            $products_qty[$product->product_id.'|'.$product->unit_id] += floatval($d['qty']);
                        } else {
                            $products_qty[$product->product_id.'|'.$product->unit_id] = floatval($d['qty']);
                        }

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
                        if(!$product['export_qty']) continue;
                        $key = $product['product_id'] . '|' . $product['unit_id'];
                        if (!isset($tab_products_qty[$key])) {
                            $tab_products_qty[$key] = 0;
                        }
                        $tab_products_qty[$key] += $product['export_qty'];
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

            if ($object->status == 3) {
                $json->message = "Phiếu đã được lưu. Bạn cần gửi để phiếu được xử lý";
            }

            if ($object->status == 2 && $object->type == ThisModel::XUAT_GHEP) {
                $join_export_request = $object->warehouse_export_request->join_export_request;
                $join_export_request->status = JoinExportRequest::DA_XUAT_KHO;
                $join_export_request->save();
            }

            if ($object->status == 2 && (!$object->has_unapproved_trip)) {
                $object->updateWarehouse();
                $json->message = "Phiếu đã được gửi";

                $object->send();
            } else if ($object->status == 2 && $object->has_unapproved_trip) {
                $object->status = 3;
                $object->save();

                $json->success = false;
                $json->message = "Phiếu đã được lưu. Bạn cần duyệt xe xuất phát khi gửi";
            }

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function getDataForProductExport(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canApprove()) {
            $json->success = false;
            $json->message = "Không thể chọn phiếu này";
            return Response::json($json);
        }
        $json->success = true;
        $json->data = ThisModel::getDataForProductExport($id);
        $contract = $object->contract;
        if ($contract && $contract->type == Contract::HOP_DONG_NGUYEN_TAC) {
            $products = [];
            foreach ($json->data['request_products'] as $product) {
                if($product->need_export) {
                    $products[] = $product;
                }
            }
            $json->data_approve = SupportAccountingService::getAccountingInfo($contract, RuleContract::class, new Collection($products));
        }
        return Response::json($json);
    }

    public function getDataForHandoverRecord(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canHandoverRecord()) {
            $json->success = false;
            $json->message = "Không thể chọn phiếu này";
            return Response::json($json);
        }
        $json->success = true;
        $json->data = ThisModel::getDataForProductExport($id);
        return Response::json($json);
    }

    public function getDataForReImport(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canReImport()) {
            $json->success = false;
            $json->message = "Không thể chọn phiếu này";
            return Response::json($json);
        }
        $json->success = true;
        $json->data = ThisModel::getDataForShow($id);
        return Response::json($json);
    }



    public function print($id) {
        $object = ThisModel::where('id', $id)->firstOrFail();
        if (!$object->canView()) return view('not_found');
        $template = ReportTemplate::where('id', ReportTemplate::PHIEU_XUAT_KHO)->firstOrFail();
        $template = fillReport($template->template, $object->print_data);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function printExpect(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) {
            $json->success = false;
            $json->mesage = "Không có quyền";
            return Response::json($json);
        };
        $rule = [
            'note' => 'nullable|max:255',
            'receiver_id' => 'required|exists:employees,id',
            'lots' => 'required|array|min:1',
            'lots.*.product_id' => 'required|exists:products,id',
            'lots.*.unit_id' => 'required',
            'lots.*.export_unit_id' => 'required',
            'lots.*.detail_type' => 'required',
            'lots.*.details' => 'nullable|array|min:0',
            'lots.*.details.*.qty' => 'required|numeric|min:0|max:999999|not_in:0',
            'lots.*.details.*.position_id' => 'required|exists:positions,id',
            'lots.*.details.*.import_lot_id' => 'required|exists:warehouse_import_lots,id',
            'total_packages' => 'nullable|numeric|min:0|max:999999',
        ];

        if ($object->transition_type == ThisModel::CONG_TY_VAN_CHUYEN) {
            $rule = array_merge($rule, [
                'total_km_actual' => 'required|numeric|min:1|max:999999',
                'road_id' => 'required|exists:roads,id',
            ]);
            if ($request->total_km_actual != $object->total_km_expected) {
                $rule = array_merge($rule, [
                    'transition_note' => 'required',
                ]);
            }
        }

        $translate =
            [
                'loading_note.required' => 'Bắt buộc phải nhập',
                'total_km_actual.required' => 'Bắt buộc phải nhập',
                'total_km_actual.min' => 'Bắt buộc phải nhập',
                'total_cost_transition.required' => 'Bắt buộc phải nhập',
                'road_id.required' => 'Bắt buộc phải chọn',
                'vehicle_id.required' => 'Bắt buộc phải chọn',
                'driver_id.required_if' => 'Bắt buộc phải chọn',
                'company_driver_id.required_if' => 'Bắt buộc phải chọn',
                'transition_note.required' => 'Bắt buộc phải nhập',
                'delivery_tax_included.required' => 'Bắt buộc phải chọn',
                'note.max' => 'Không được vượt quá 255 ký tự',
                'receiver_id.required' => 'Bắt buộc phải nhập',
                'lots.*.export_unit_id.required' => 'Bắt buộc phải nhập',
                'lots.*.details.required' => 'Bắt buộc phải nhập',
                'lots.*.details.min' => 'Bắt buộc phải nhập',
                'lots.*.details.*.qty.required' => 'Bắt buộc phải nhập',
                'lots.*.details.*.qty.min' => 'Bắt buộc phải nhập',
                'lots.*.details.*.qty.max' => 'Không hợp lệ',
                'lots.*.details.*.position_id.required' => 'Bắt buộc phải nhập',
                'lots.*.details.*.import_lot_id.required' => 'Bắt buộc phải nhập',
                'total_km_actual.qty.required' => 'Bắt buộc phải nhập',
                'total_km_actual.qty.min' => 'Bắt buộc phải nhập',
                'total_km_actual.qty.max' => 'Không hợp lệ',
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

        $template = ReportTemplate::where('id', ReportTemplate::PHIEU_XUAT_KHO)->firstOrFail();
        $template = fillReport($template->template, ThisModel::printExpectedData($id, $request));
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function pick(Request $request, $id) {
        $tmp_lots = TmpWarehouseExportLot::where('parent_id', $id)->pluck('id')->toArray();
        $data = ThisModel::where('id', $id)->with([
                'warehouse_export_request' => function($q) {
                    $q->with([
                        'employee_create' => withInfo()
                    ]);
                },
                'warehouse' => function ($q) {
                    $q->select(['id', 'code', 'name']);
                },
                'employee_create' => withInfo(),
                'receiver' => withInfo(),
                'trips' => function($q) {
                    $q->with(['trip']);
                },
            ])
            ->firstOrFail();
        if (!$data->canPick()) return view('not_found');
        $employees = Employee::getEmployeeActive();
        $items = TmpWarehouseExportLotDetail::whereIn('parent_id', $tmp_lots)
            ->with(['parent'])
            ->orderBy('parent_id', 'ASC')
            ->get();
        return view($this->view.'.pick', compact(['items', 'data', 'employees']));
    }

    public function printPick(Request $request, $id) {
        if (($request->index != 0 && empty($request->index)) || empty($request->items) || empty($request->employee_id)) return abort('404');
        $object = ThisModel::where('id', $id)->firstOrFail();
        $template = ReportTemplate::where('id', ReportTemplate::PHIEU_LAY_HANG)->firstOrFail();
        $item_ids = explode(',', $request->items);

        $lot_ids = TmpWarehouseExportLot::where('parent_id', $object->id)->pluck('id')->toArray();
        TmpWarehouseExportLotDetail::whereIn('id', $item_ids)
            ->whereIn('parent_id', $lot_ids)
            ->update([
                'index' => $request->index,
                'employee_id' => $request->employee_id,
                'delivery_trip_id' => $request->delivery_trip_id
            ]);
        $template = fillReport($template->template, $object->printPick($request->index, $item_ids));
        $template = clearNull($template);
        return view('print', compact('template'));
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
        $notification->url = route("warehouseExport.show", $object->id, false);
        $notification->content = Auth::user()->fullname.' vừa từ chối phiếu xuất kho: <b>'.$object->code.'</b>';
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

    public function reExport(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canReExport()) return view('not_found');
        $data = ThisModel::getDataForEdit($id);
        $employees = Employee::getEmployeeActive();
        $arrangeDeliveries = ArrangeGood::where('company_id', auth()->user()->info->company_id)->get();
        $supplies = Supplier::query()->get();

        return view($this->view.'.re_export', compact(['data', 'object', 'employees', 'arrangeDeliveries', 'supplies']));
    }

    public function reExportStore(Request $request, $id) {
        $json = new stdClass();
        $parent = ThisModel::findOrFail($id);
        if (!$parent->canReExport()) {
            $json->success = false;
            $json->mesage = "Bạn không có quyền xuất lại phiếu này";
            return Response::json($json);
        };
        $rule = [
            'status' => 'required|in:2,3',
            'note' => 'nullable|max:255',
            'receiver_id' => 'required|exists:employees,id',
            'lots' => 'required|array|min:1',
            'lots.*.product_id' => 'required|exists:products,id',
            'lots.*.unit_id' => 'required',
            'lots.*.export_unit_id' => 'required',
            'lots.*.detail_type' => 'required',
            'lots.*.details' => 'nullable|array|min:0',
            'lots.*.details.*.qty' => 'required|numeric|max:999999',
            'lots.*.details.*.position_id' => 'required|exists:positions,id',
            'lots.*.details.*.import_lot_id' => 'required|exists:warehouse_import_lots,id',
            'total_packages' => 'nullable|numeric|min:0|max:999999',
        ];

        if ($request->status == 2) {
            $rule = array_merge($rule, [
                'attachments' => 'required|array|min:1',
                'attachments.*' => 'required|file|mimes:pdf'
            ]);
        } else {
            $rule = array_merge($rule, [
                'attachments' => 'nullable|array|min:1',
                'attachments.*' => 'required|file|mimes:pdf'
            ]);
        }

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
                'receiver_id.required' => 'Bắt buộc phải nhập',
                'lots.*.export_unit_id.required' => 'Bắt buộc phải nhập',
                'lots.*.details.required' => 'Bắt buộc phải nhập',
                'lots.*.details.min' => 'Bắt buộc phải nhập',
                'lots.*.details.*.qty.required' => 'Bắt buộc phải nhập',
                'lots.*.details.*.qty.max' => 'Không hợp lệ',
                'lots.*.details.*.position_id.required' => 'Bắt buộc phải nhập',
                'lots.*.details.*.import_lot_id.required' => 'Bắt buộc phải nhập',
                'attachments.required' => 'Bắt buộc phải chọn',
                'attachments.min' => 'Bắt buộc phải chọn',
                'attachments.*.required' => 'Bắt buộc phải chọn',
                'attachments.*.file' => 'Không hợp lệ',
                'attachments.*.mimes' => 'Không hợp lệ',
                'total_packages.required' => 'Bắt buộc phải nhập',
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

        list($status, $message) = $this->validateLots($request->lots, true);
        if (!$status) {
            $json->success = $status;
            $json->message = $message;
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
            $object->wr_service_contract_id = $parent->wr_service_contract_id;
            $object->service_contract_id = $parent->service_contract_id;
            $object->project_contract_id = $parent->project_contract_id;
            $object->firm_contract_id = $parent->firm_contract_id;
            $object->firm_contract_tab_id = $parent->firm_contract_tab_id;
            $object->parent_warehouse_export_id = $parent->id;
            $object->warehouse_export_request_id = $parent->warehouse_export_request_id;
            $object->department = Auth::user()->info->department->name;
            $object->employee_phone = Auth::user()->info->telephone;
            $object->employee_email = Auth::user()->info->email;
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

            $object->warehouse_id = $parent->warehouse_id;
            $object->import_warehouse_id = $parent->import_warehouse_id;
            $object->receiver_id = $request->receiver_id;
            $object->note = $request->note;
            $object->status = $request->status;
            $object->transition_type = $parent->transition_type;
            $object->total_km_expected = $parent->total_km_expected;
            $object->road_id = $parent->road_id;
            $object->total_km_actual = $parent->total_km_actual;
            $object->transition_note = $parent->transition_note;

            foreach($parent->trips as $t) {
                $trip = new ActivityHasDeliveryTrip();
                $trip->warehouse_export_id = $object->id;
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

            $object->loading_cost = $parent->loading_cost;
            $object->loading_note = $parent->loading_note;

            $object->step = ThisModel::DANG_XUAT;
            $object->total_packages = $request->total_packages;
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

            $object->generateCode();
            $object->save();

            if ($request->arrange_delivery['rent_type']) {
                $warehouse_arrange_delivery = new WarehouseImportExportArrangeDelivery();
                $arrange_delivery = ArrangeGood::where('id', $request->arrange_delivery['arrange_type'])->first();
                $warehouse_arrange_delivery->fill($request->arrange_delivery);
                $warehouse_arrange_delivery->parent_id = $object->id;
                $warehouse_arrange_delivery->request_id = $request->warehouse_export_request_id;
                $warehouse_arrange_delivery->type = WarehouseImportExportArrangeDelivery::TYPES[2]['type'];
                $warehouse_arrange_delivery->type_name = WarehouseImportExportArrangeDelivery::TYPES[2]['type_name'];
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

            $products_qty = [];
            foreach ($parent->warehouse_export_request->products as $product) {
                if (!$product->need_export || $product->qty == 0) continue;
                $lot = null;
                foreach($request->lots as $l) {
                    if ($l['product_id'] == $product->product_id &&
                        $l['unit_id'] == $product->unit_id &&
                        $l['detail_type'] == $product->detail_type &&
                        setDefault($l, 'wr_service_contract_item_id') == $product->wr_service_contract_item_id &&
                        setDefault($l, 'service_contract_item_product_id') == $product->service_contract_item_product_id &&
                        setDefault($l, 'project_contract_tab_product_id') == $product->project_contract_tab_product_id &&
                        setDefault($l, 'firm_contract_tab_product_id') == $product->firm_contract_tab_product_id &&
                        setDefault($l, 'order_import_detail_id') == $product->order_import_detail_id &&
                        setDefault($l, 'inland_notify_detail_id') == $product->inland_notify_detail_id &&
                        setDefault($l, 'rule_inland_notify_detail_id') == $product->rule_inland_notify_detail_id) {
                        $lot = $l;
                        break;
                    }
                }
                if ($lot) {
                    if (!isset($lot['details']) || !$lot['details'] || !count($lot['details'])) $lot['details'] = [];
                    $l = new WarehouseExportLot();
                    $l->product_id = $product->product_id;
                    $l->wr_service_contract_item_id = $product->wr_service_contract_item_id;
                    $l->service_contract_item_product_id = $product->service_contract_item_product_id;
                    $l->project_contract_tab_product_id = $product->project_contract_tab_product_id;
                    $l->firm_contract_tab_product_id = $product->firm_contract_tab_product_id;
                    $l->order_import_detail_id = $product->order_import_detail_id;
                    $l->inland_notify_detail_id = $product->inland_notify_detail_id;
                    $l->rule_inland_notify_detail_id = $product->rule_inland_notify_detail_id;
                    $l->product_name = $product->product_name;
                    $l->model_id = $product->model_id;
                    $l->model_name = $product->model_name;
                    $l->unit_id = $product->unit_id;
                    $l->export_unit_id = $lot['export_unit_id'];
                    $l->unit_name = $product->unit_name;
                    $l->brand_id = $product->brand_id;
                    $l->brand_name = $product->brand_name;
                    $l->code = $product->code;
                    $l->detail_type = $product->detail_type;
                    $l->request_qty = $product->qty;
                    $l->package = isset($lot['package']) ? $lot['package'] : '';
                    $l->unit_coefficient = Product::getUnitCoefficient($product->product_id, $product->unit_id);
                    $l->export_unit_coefficient = Product::getUnitCoefficient($product->product_id, $l->export_unit_id);

                    $export_unit_qty = 0;
                    foreach($lot['details'] as $d) {
                        $export_unit_qty += $d['qty'];
                    }
                    $l->export_unit_qty = $export_unit_qty;
                    $l->qty = $export_unit_qty * $l->export_unit_coefficient / $l->unit_coefficient;

                    if ($l->qty != floor($l->qty) && $l->export_unit_coefficient != 1) {
                        DB::rollBack();
                        $json->success = false;
                        $json->need_refresh = true;
                        $json->message = "Số lượng không hợp lệ";
                        return Response::json($json);
                    }

                    if ($l->qty > $product->qty) {
                        DB::rollBack();
                        $json->success = false;
                        $json->need_refresh = true;
                        $json->message = "Không thể xuất quá số lượng đề nghị. Vui lòng kiểm tra lại";
                        return Response::json($json);
                    }
                    if ($object->type == ThisModel::XUAT_GHEP && $l->qty != $product->qty) {
                        DB::rollBack();
                        $json->success = false;
                        $json->message = "Không thể xuất khác số lượng đề nghị. Vui lòng kiểm tra lại";
                        return Response::json($json);
                    }

                    $l->export_qty = $l->qty * $l->unit_coefficient;
                    $l->parent_id = $object->id;
                    $l->save();

                    $l->syncPackages(isset($lot['packages']) ? $lot['packages'] : []);

                    foreach($lot['details'] as $d) {
                        $position = Position::findOrFail($d['position_id']);
                        $stock = StockPositionDetail::where('position_id', $d['position_id'])
                            ->where('product_id', $l['product_id'])
                            ->where('import_lot_id', $d['import_lot_id'])
                            ->firstOrFail();
                        if ($d['qty'] * $l->export_unit_coefficient > $stock->qty) {
                            DB::rollBack();
                            $json->success = false;
                            $json->need_refresh = true;
                            $json->message = "Không thể xuất quá số lượng tồn. Vui lòng kiểm tra lại";
                            return Response::json($json);
                        }
                        $detail = new WarehouseExportLotDetail();
                        $detail->product_id = $product->product_id;
                        $detail->product_name = $product->product_name;
                        $detail->unit_name = $l->export_unit->name;
                        $detail->qty = $d['qty'];
                        $detail->position_id = $d['position_id'];
                        $detail->import_lot_id = $d['import_lot_id'];
                        $detail->position_code = $position->code;
                        $detail->parent_id = $l->id;
                        $detail->save();

                        if (isset ($products_qty[$product->product_id.'|'.$product->unit_id])) {
                            $products_qty[$product->product_id.'|'.$product->unit_id] += floatval($d['qty']);
                        } else {
                            $products_qty[$product->product_id.'|'.$product->unit_id] = floatval($d['qty']);
                        }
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
                        $tab_products_qty[$key] += $product['export_qty'];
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

            $reimport = WarehouseReImport::where('warehouse_export_id', $parent->id)->firstOrFail();
            $reimport->status = 1;
            $reimport->save();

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

	// Check k đc có 2 dòng cùng cả vị trí và lô
    public function validateLots($lots, $reExport = false) {
        $obj = [];
        foreach($lots as $l) {
            if (!isset($l['details'])) continue;
            $check = [];
            foreach($l['details'] as $d) {
                if (!isset($check[$d['position_id']])) $check[$d['position_id']] = [];
                if (isset($check[$d['position_id']][$d['import_lot_id']])) {
                    return [false, 'Vị trí, lô không được trung nhau trong 1 hàng hóa'];
                }
                $check[$d['position_id']][$d['import_lot_id']] = true;

                $unit_coefficient = Product::getUnitCoefficient($l['product_id'], $l['export_unit_id']);
                $key = $l['product_id'].'-'.$d['position_id'].'-'.$d['import_lot_id'];
                if (!isset($obj[$key])) $obj[$key] = 0;
                $obj[$key] += $d['qty'] * $unit_coefficient;

                // check lô của phiếu nhập kho lại chưa được
                if (!$reExport) {
                    $wr_export_lot_detail = WarehouseExportLotDetail::query()
                    ->from('warehouse_export_lot_details as weld')
                    ->select(['weld.*', 'wil.lot_number'])
                    ->where('weld.import_lot_id', $d['import_lot_id'])
                    ->leftJoin('warehouse_export_lots as wel', 'wel.id', '=', 'weld.parent_id')
                    ->leftJoin('warehouse_exports as we', 'we.id', '=', 'wel.parent_id')
                    ->leftJoin('warehouse_import_lots as wil', 'wil.id', '=', 'weld.import_lot_id')
                    ->where('we.status', 5)->first();

                    if ($wr_export_lot_detail) {
                        return [false, 'Lô hàng '.$wr_export_lot_detail->lot_number.' đang pending chờ xuất lại. Vui lòng kiểm tra lại!'];
                    }
                }
            }
        }
        foreach($obj as $key => $qty) {
            if(!$qty) continue;
            $ids = explode('-', $key);
            $stock = StockPositionDetail::where('product_id', $ids[0])
                ->where('position_id', $ids[1])
                ->where('import_lot_id', $ids[2])
                ->first();
            if (!$stock) {
                Log::info($ids);
            }
            if (round($qty, 2) > round($stock->qty, 2)) {
                Log::info($stock->toArray());
                return [false, 'Số lượng xuất vượt quá số lượng có thể xuất!'];
            }
        }
        return [true, ''];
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

    /**
     * @param $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function getEmployeesInstallPlan($id) {
        $export = ThisModel::find($id);
        $employees = [];

        if($export) {
            $install_plan_id = $export->warehouse_export_request && $export->warehouse_export_request->product_export_request ?
                $export->warehouse_export_request->product_export_request->install_plan_id : null;
            if ($install_plan_id) {
                $employees = Employee::query()
                    ->with('info')
                    ->join('install_plan_employees', 'install_plan_employees.employee_id', '=', 'employees.id')
                    ->where([
                        'install_plan_employees.parent_id' => $install_plan_id
                    ])->get();

            }
        }

        return $this->responseSuccess($employees);
    }

    public function printAcceptanceDeliveryReport(Request $request, $id) {
        $object = ThisModel::where('id', $id)->firstOrFail();
        if (!$object->canDeliveryReport()) return view('not_found');
        $template_id = $request->get('template_id');

        $employee_id = $request->get('employee_id');
        if ($employee_id) {
            $object->employee_install_plan = Employee::where('id', $employee_id)->firstOrFail();
        }

        $template = PrintTemplate::where('id', $template_id)->firstOrFail();
        $data = $object->printDeliveryReport($request);
        // switch ($template_id) {
        //     case ReportTemplate::BIEN_BAN_GIAO_NHAN:
        //         $data = $object->printDeliveryReport($request);
        //         break;
        //     case ReportTemplate::BIEN_BAN_BAN_GIAO_THIET_BI_SO_BO:
        //         $data = $object->printDeliveryEquipmentReport($request);
        //         break;
        //     case ReportTemplate::BAO_GIA_GIA0_NHAN_HANG_HOA_VAT_TU:
        //     case ReportTemplate::BIEN_BAN_BAN_GIAO_SO_BO:
        //         $data = $object->printPreliminaryHandoverReport($request);
        //         break;
        //     default:
        //         $data = $object->printAcceptanceReport($request);
        // }

        $template = fillReport($template->template, $data);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function printAcceptanceReport(Request $request, $id) {
        $object = ThisModel::where('id', $id)->firstOrFail();
        if (!$object->canDeliveryReport()) return view('not_found');

        $employee_id = $request->get('employee_id');
        if ($employee_id) {
            $object->employee_install_plan = Employee::where('id', $employee_id)->firstOrFail();
        }

        $template = ReportTemplate::where('id', ReportTemplate::BPBG_NTTB)->firstOrFail();
        $template = fillReport($template->template, $object->printAcceptanceReport($request));
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function printDeliveryReport(Request $request, $id) {
        $object = ThisModel::where('id', $id)->firstOrFail();
        if (!$object->canDeliveryReport()) return view('not_found');

        if (!$request->employee_id) {
            $request->request->set('employee_id', $object->created_by);
        }

        $template = ReportTemplate::where('id', ReportTemplate::BIEN_BAN_GIAO_NHAN)->firstOrFail();
        $template = fillReport($template->template, $object->printDeliveryReport($request));
        return view('print', compact('template'));
    }

    public function printEquipmentReport(Request $request, $id)
    {
        /** @var ThisModel  $object */
        $object = ThisModel::where('id', $id)->firstOrFail();
        if (!$object->canDeliveryReport()) return view('not_found');

		if (!$request->employee_id) {
			$request->request->set('employee_id', $object->created_by);
		}

        $template = ReportTemplate::where('id', ReportTemplate::BIEN_BAN_BAN_GIAO_THIET_BI_SO_BO)->firstOrFail();
        $template = fillReport($template->template, $object->printDeliveryEquipmentReport($request));

        return view('print', compact('template'));
    }

    public function printPreliminaryHandoverReport(Request $request, $id)
    {
        /** @var ThisModel  $object */
        $object = ThisModel::where('id', $id)->firstOrFail();
        if (!$object->canDeliveryReport()) return view('not_found');

        if (!$request->employee_id) {
            $request->request->set('employee_id', $object->created_by);
        }

        $template = ReportTemplate::where('id', ReportTemplate::BIEN_BAN_BAN_GIAO_SO_BO)->firstOrFail();
        $template = fillReport($template->template, $object->printPreliminaryHandoverReport($request));
        return view('print', compact('template'));
    }

    public function getDataForBillPaymentRequest($id, Request $request)
    {
        $json = new stdClass();
        $contract = WarehouseExport::query()->where('id', $id)->with(['employee_create'])
            ->select('id', 'code', 'created_by')->first();

        list($status, $message, $data) = $contract->getDataForBillPaymentRequest($request);
        $contract->payment_money = $data;
        $json->success = $status;
        $json->message = $message;
        $json->data = $contract;
        return Response::json($json);
    }
}
