<?php

namespace App\Http\Controllers\Warehouse;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Model\Warehouse\WarehouseExportRequest;
use App\Model\Warehouse\WarehouseExportRequestDetail;
use App\Model\Warehouse\WarehouseTransfer;
use App\Model\Warehouse\WarehouseTransferLot;
use App\Model\Warehouse\WarehouseTransferLotImport;
use App\Model\Warehouse\WarehouseTransferLotExport;
use App\Model\Warehouse\Stock;
use App\Model\Warehouse\StockPosition;
use App\Model\Warehouse\StockPositionDetail;
use App\Model\Warehouse\Warehouse;
use App\Model\Warehouse\Position;
use App\Model\Product\ProductUnit;
use App\Employee;
use App\Product;
use Validator;
use DB;
use \stdClass;
use Response;
use \Carbon\Carbon;
use App\Model\Common\ReportTemplate;
use App\CustomClasses\Report;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\Notification;;
use Yajra\DataTables\DataTables;

class WarehouseTransfersController extends Controller
{
    // Tạo phiếu điều chuyển kho
    public function create(Request $request) {
        if (empty($request->warehouse_export_request_id)) return abort('404');
        $parent = WarehouseExportRequest::findOrFail($request->warehouse_export_request_id);
        if (!$parent->canCreateTransfer()) return view('not_found');
        $data = WarehouseExportRequest::getDataForWarehouseTransfer($request->warehouse_export_request_id);
        return view('warehouse.warehouse_transfers.create', compact(['data']));
    }

    public function index() {
        $employees = Employee::getAll();
        return view('warehouse.warehouse_transfers.index', compact(['employees']));
    }

    public function all() {
        return view('warehouse.warehouse_transfers.all');
    }

    public function forAccounting(Request $request) {
        $employees = Employee::getAll();
        $type = $request->get('type', 'approve');

        return view('warehouse.warehouse_transfers.forAccounting', compact(['employees', 'type']));
    }

    // Hàm phân trang, search cho datatable
	public function searchData(Request $request)
	{
		$objects = WarehouseTransfer::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="'.route('warehouseTransfer.show', $object->id).'">'.$object->code.'</a>';
            })
            ->editColumn('warehouse_export_request', function ($object) {
                return '<a href="'.route('warehouseExportRequest.show', $object->warehouse_export_request_id).'">'.$object->warehouse_export_request->code.'</a>';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('from_warehouse', function ($object) {
                return $object->from_warehouse->name;
            })
            ->editColumn('to_warehouse', function ($object) {
                return $object->to_warehouse->name;
            })
            ->editColumn('approver', function ($object) {
                if ($object->approver){
                    return $object->approver->fullname;
                } else {
                    return '';
                }
            })
            ->editColumn('approved_time', function ($object) {
                if (!$object->approved_time) return '';
                return Carbon::parse($object->approved_time)->format("d/m/Y");
            })
            ->editColumn('status', function ($object) {
                if ($object->status == 1) {
                    return '<span class="bg-success status-span">Đã duyệt</span>';
                } else if ($object->status == 2) {
                    return '<span class="bg-danger status-span">Chờ duyệt</span>';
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
                if ($object->canApprove()) {
                    $result = $result.' <a href="'.route('productTransfer.create').'?warehouse_transfer_id='.$object->id.'" class="dropdown-item" title="Tạo phiếu điều chuyển hàng"><i class="fa fa-angle-right"></i> Tạo phiếu điều chuyển hàng</a>';
                }
                // $result = $result.' <a href="'.route('WarehouseTransfer.print', $export->id).'" class="dropdown-item" title="In phiếu"><i class="fa fa-angle-right"></i> In phiếu</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'warehouse_export_request', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function show(Request $request, $id) {
        $object = WarehouseTransfer::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = WarehouseTransfer::getDataForShow($id);
        return view('warehouse.warehouse_transfers.show', compact(['data', 'object']));
    }

    public function getDataForProductTransfer(Request $request, $id) {
        $json = new stdClass();
        $json->success = true;
        $json->data = WarehouseTransfer::getDataForProductTransfer($id);
        return Response::json($json);
    }

    public function print($id) {
        $object = WarehouseTransfer::where('id', $id)->firstOrFail();
        if (!$object->canView()) return view('not_found');
        $template = ReportTemplate::where('id', 14)->firstOrFail();
        $template = fillReport($template->template, $object->print_data);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function store(Request $request) {
        $rule = [
            'warehouse_export_request_id' => [
                'required',
                'exists:warehouse_export_requests,id'
            ],
            'note' => 'nullable|max:255',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.unit_id' => 'required',
            'products.*.export_details' => 'required|array|min:1',
            'products.*.export_details.*.qty' => 'required|numeric|min:1|max:999999',
            'products.*.export_details.*.position_id' => 'required|exists:positions,id',
            'products.*.export_details.*.import_lot_id' => 'required|exists:warehouse_import_lots,id',
            'products.*.import_details' => 'required|array|min:1',
            'products.*.import_details.*.qty' => 'required|numeric|min:1|max:999999',
            'products.*.import_details.*.position_id' => 'required|exists:positions,id',
        ];

        $translate =
            [
                'warehouse_export_request_id.required' => 'Bắt buộc phải chọn',
                'note.max' => 'Không được vượt quá 255 ký tự',
                'receiver_id.required' => 'Bắt buộc phải nhập',
                'products.*.export_details.required' => 'Bắt buộc phải nhập',
                'products.*.export_details.min' => 'Bắt buộc phải nhập',
                'products.*.export_details.*.qty.required' => 'Bắt buộc phải nhập',
                'products.*.export_details.*.qty.min' => 'Bắt buộc phải nhập',
                'products.*.export_details.*.qty.max' => 'Không hợp lệ',
                'products.*.export_details.*.position_id.required' => 'Bắt buộc phải nhập',
                'products.*.export_details.*.import_lot_id.required' => 'Bắt buộc phải nhập',

                'products.*.import_details.required' => 'Bắt buộc phải nhập',
                'products.*.import_details.min' => 'Bắt buộc phải nhập',
                'products.*.import_details.*.qty.required' => 'Bắt buộc phải nhập',
                'products.*.import_details.*.qty.min' => 'Bắt buộc phải nhập',
                'products.*.import_details.*.qty.max' => 'Không hợp lệ',
                'products.*.import_details.*.position_id.required' => 'Bắt buộc phải nhập',
                'products.*.import_details.*.import_lot_id.required' => 'Bắt buộc phải nhập',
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
            $json->message = "Điều chuyển thất bại!";
            return Response::json($json);
        }

        if (!$this->validateLots($request->products)) {
            $json->success = false;
            $json->message = "Tạo thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $parent = WarehouseExportRequest::where('id', $request->warehouse_export_request_id)->firstOrFail();
            if (!$parent->canCreateTransfer()) {
                $json->success = false;
                $json->message = "Không đủ quyền!";
                return Response::json($json);
            }
            if ($this->checkInventory($request->products, $parent->warehouse_id) || $this->checkInventory($request->products, $parent->import_warehouse_id)) {
                $json->success = false;
                $json->message = "Có hàng đang kiểm kho!";
                return Response::json($json);
            }

            $object = new WarehouseTransfer();
            $object->code = randomString(20);
            $object->warehouse_export_request_id = $request->warehouse_export_request_id;

            $object->from_warehouse_id = $parent->warehouse_id;
            $object->to_warehouse_id = $parent->import_warehouse_id;
            $object->note = $request->note;
            $object->status = 2;

            $object->save();

            $object->generateCode();

            foreach ($parent->products as $product) {
                if (!$product->need_export || $product->qty == 0) continue;
                $lot = null;
                foreach($request->products as $p) {
                    if ($p['product_id'] == $product->product_id && $p['unit_id'] == $product->unit_id) {
                        $lot = $p;
                        break;
                    }
                }
                if ($lot && count($lot['export_details']) && count($lot['import_details'])) {
                    $l = new WarehouseTransferLot();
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
                    $export_qty = 0;
                    foreach($lot['export_details'] as $d) {
                        $export_qty += $d['qty'];
                    }
                    $import_qty = 0;
                    foreach($lot['import_details'] as $d) {
                        $import_qty += $d['qty'];
                    }
                    if ($export_qty != $import_qty || $export_qty > $product->qty) {
                        DB::rollBack();
                        $json->success = false;
                        $json->need_refresh = true;
                        $json->message = "Số lượng không hợp lệ. Vui lòng kiểm tra lại";
                        return Response::json($json);
                    }
                    $l->qty = $export_qty;

                    $product_unit = ProductUnit::where('product_id', $product->product_id)
                        ->where('unit_id', $product->unit_id)->firstOrFail();
                    $l->unit_coefficient = $product_unit->unit_coefficient;
                    $l->parent_id = $object->id;
                    $l->save();

                    foreach($lot['export_details'] as $d) {
                        $position = Position::where('id', $d['position_id'])
                            ->where('warehouse_id', $object->from_warehouse_id)
                            ->firstOrFail();
                        $stock = StockPositionDetail::where('position_id', $d['position_id'])
                            ->where('product_id', $l['product_id'])
                            ->where('import_lot_id', $d['import_lot_id'])
                            ->firstOrFail();
                        if ($d['qty'] * $product_unit->unit_coefficient > $stock->qty) {
                            DB::rollBack();
                            $json->success = false;
                            $json->need_refresh = true;
                            $json->message = "Không thể xuất quá số lượng tồn. Vui lòng kiểm tra lại";
                            return Response::json($json);
                        }
                        $export_detail = new WarehouseTransferLotExport();
                        $export_detail->product_id = $product->product_id;
                        $export_detail->qty = $d['qty'];
                        $export_detail->position_id = $d['position_id'];
                        $export_detail->import_lot_id = $d['import_lot_id'];
                        $export_detail->position_code = $position->code;
                        $export_detail->parent_id = $l->id;
                        $export_detail->save();
                    }

                    foreach($lot['import_details'] as $d) {
                        $position = Position::where('id', $d['position_id'])
                            ->where('warehouse_id', $object->to_warehouse_id)
                            ->firstOrFail();

                        $import_detail = new WarehouseTransferLotImport();
                        $import_detail->product_id = $product->product_id;
                        $import_detail->qty = $d['qty'];
                        $import_detail->position_id = $d['position_id'];
                        $import_detail->position_code = $position->code;
                        $import_detail->parent_id = $l->id;
                        $import_detail->save();
                    }
                } else {
                    DB::rollBack();
                    $json->success = false;
                    $json->message = "Dữ liệu không khớp";
                    return Response::json($json);
                }
            }

            $parent->status = 1;
            $parent->approved_time = Carbon::now();
            $parent->save();

            $object->updateWarehouse();

            $notification = new Notification();
            $notification->url = route("warehouseExportRequest.show", $parent->id, false);
            $notification->content = Auth::user()->fullname.' vừa duyệt đề nghị xuất kho: <b>'.$parent->code.'</b>';
            $notification->status = 0;
            $notification->receiver_id = $parent->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_".$parent->created_by, messageFromNotification($notification));

            $approve_notification = new Notification();
            $approve_notification->url = route("warehouseTransfer.show", $object->id, false);
            $approve_notification->content = Auth::user()->fullname.' vừa tạo phiếu điều chuyển kho: <b>'.$object->code.'</b>';
            $approve_notification->status = 0;
            $approve_notification->receiver_id = $parent->created_by;
            $approve_notification->created_by = Auth::user()->id;

            $approve_notification->save();

            Redis::publish("user_notification_".$parent->created_by, messageFromNotification($notification));

            DB::commit();

            $json->success = true;
            $json->message = "Điều chuyển thành công";
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function validateLots($lots) {
        foreach($lots as $l) {
            $check = [];
            foreach($l['export_details'] as $d) {
                if (!isset($check[$d['position_id']])) $check[$d['position_id']] = [];
                if (isset($check[$d['position_id']][$d['import_lot_id']])) return false;
                $check[$d['position_id']][$d['import_lot_id']] = true;
            }
        }
        return true;
    }

    public function checkInventory($products, $warehouse_id) {
        foreach($products as $p) {
            if (Product::checkInventory($p['product_id'], $warehouse_id)) return true;
        }
        return false;
    }
}
