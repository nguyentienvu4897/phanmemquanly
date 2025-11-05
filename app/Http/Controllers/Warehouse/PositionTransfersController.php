<?php

namespace App\Http\Controllers\Warehouse;

use App\Helpers\CmcS3Helper;
use App\Model\Warehouse\SelfInventoryProductPositionDetail;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Model\Warehouse\PositionTransfer as ThisModel;
use App\Model\Warehouse\PositionTransferDetail;
use App\Model\Warehouse\TmpPositionTransferDetail;
use App\Model\Warehouse\Stock;
use App\Model\Warehouse\StockPosition;
use App\Model\Warehouse\StockPositionDetail;
use App\Model\Warehouse\Warehouse;
use App\Model\Warehouse\Position;
use App\Model\Warehouse\InventoryProductPositionDetail;
use App\Model\Warehouse\InventoryDetailHandle;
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
use App\Model\Product\Brand;
use App\Model\Product\Manufacture;
use App\Model\Product\Group;
use App\Model\Product\Origin;
use App\Model\Product\ProductModel;
use App\Model\Product\Scope;
use App\Model\Product\Chapter;
use App\Model\Product\JobGroup;
use App\Model\Product\JobCluster;
use App\Model\Product\Barcode;
use App\Model\Product\ProductGroupClassify;
use App\Model\Warehouse\PositionInventory;
use App\Model\Warehouse\PositionInventoryHasHouse;
use App\Model\Warehouse\PositionInventoryHasWarehouse;
use App\Model\Warehouse\SelfInventory;
use App\Model\Warehouse\WarehouseImportLot;

class PositionTransfersController extends Controller
{
    protected $view = 'warehouse.position_transfers';

    public function create(Request $request) {
        return view($this->view.'.create');
    }

    public function index() {
        $created_by = ThisModel::leftJoin('employees', 'employees.id', '=', 'position_transfers.created_by')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        $warehouses = Warehouse::all();
        return view($this->view.'.index', compact(['created_by', 'warehouses']));
    }

    public function all() {
        return view($this->view.'.all');
    }

    // Hàm phân trang, search cho datatable
	public function searchData(Request $request)
	{
		$objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return $object->status == 1 ? '<a href="'.route('positionTransfer.show', $object->id).'">'.$object->code.'</a>' : $object->code;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('warehouse', function ($object) {
                return $object->warehouse->code.' - '.$object->warehouse->name;
            })
            ->editColumn('inventory', function ($object) {
                $inventory = $object->inventory ? : $object->self_inventory;
                return $inventory ? $inventory->code : '';
            })

            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('status', function ($object) {
                if ($object->status == 1) {
                    return '<span class="bg-success status-span">Đã chuyển</span>';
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
                    $result = $result.' <a href="'.route('positionTransfer.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                    $result = $result.' <a href="'.route('positionTransfer.delete', $object->id).'" class="dropdown-item delete" title="Xóa"><i class="fa fa-angle-right"></i> Xóa</a>';
                }
                if ($object->status == 1) $result = $result.' <a href="'.route('positionTransfer.print', $object->id).'" class="dropdown-item" title="In phiếu"><i class="fa fa-angle-right"></i> In phiếu</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'action', 'status'])
            ->addIndexColumn()
            ->make(true);
    }

    public function edit(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $data = ThisModel::getDataForEdit($id);
        return view($this->view.'.edit', compact(['data', 'object']));
    }

    public function show(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        return view($this->view.'.show', compact(['data', 'object']));
    }

    public function store(Request $request) {
        $rule = [
            'warehouse_id' => [
                'required',
                'exists:warehouses,id'
            ],
            'note' => 'required|max:255',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'status' => 'required|in:1,3'
        ];

        if ($request->status == 1) {
            $rule = array_merge($rule, [
                'products.*.unit_id' => 'required|exists:units,id',
                'products.*.qty' => 'required|numeric|min:0|max:999999999',
                'products.*.from_position_id' => 'required|exists:positions,id',
                'products.*.to_position_id' => 'required|exists:positions,id',
                'products.*.from_lot_id' => 'required|exists:warehouse_import_lots,id',
                'attachments' => 'required|array|min:1',
                'attachments.*' => 'required|file|mimes:pdf,png,jpg,jpeg',
            ]);
        }

        $translate =
            [
                'warehouse_id.required' => 'Bắt buộc phải chọn',
                'note.max' => 'Không được vượt quá 255 ký tự',
                'note.required' => 'Bắt buộc phải nhập',
                'products.*.product_id.required' => 'Bắt buộc phải chọn',
                'products.*.unit_id.required' => 'Bắt buộc phải chọn',
                'products.*.from_position_id.required' => 'Bắt buộc phải chọn',
                'products.*.to_position_id.required' => 'Bắt buộc phải chọn',
                'products.*.from_lot_id.required' => 'Bắt buộc phải chọn',
                'products.*.qty.required' => 'Bắt buộc phải nhập',
                'products.*.qty.min' => 'Bắt buộc phải nhập',
                'products.*.qty.max' => 'Không hợp lệ',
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
            $json->message = "Tạo thất bại!";
            return Response::json($json);
        }

        $inventory = $this->checkInventory($request->products, $request->warehouse_id);
        if (!$inventory->success) return Response::json($inventory);

        $position_inventory = $this->checkPositionInventory($request->products);
        if (!$position_inventory->success) return Response::json($position_inventory);

        DB::beginTransaction();
        try {
            $object = new ThisModel();
            $object->code = randomString(20);
            $object->warehouse_id = $request->warehouse_id;
            $object->note = $request->note;
            $object->status = $request->status;
            $object->position_inventory_id = $request->position_inventory_id;
            $object->self_inventory_id = $request->self_inventory_id;

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'position_transfers');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->save();

            $object->generateCode();
            $object->save();

            if ($object->status == 1) {
                list($status, $message) = $object->validateProducts($request->products);
                if (!$status) {
                    DB::rollback();
                    $json->success = false;
                    $json->message = $message;
                    return Response::json($json);
                }

                $object->syncProducts($request->products);
                $object->updateWarehouse();
                $json->message = "Điều chuyển thành công";

                $position_inventory = PositionInventory::query()->find($object->position_inventory_id);
                if ($position_inventory && $position_inventory->handle_completed) {
                    $position_inventory->status = PositionInventory::KK_HOAN_THANH;
                    $position_inventory->save();
                    $parent = $position_inventory->parent;
                    if ($parent) {
                        $parent->status = PositionInventory::HOAN_THANH;
                        $parent->save();
                    }
                }

                $self_inventory = SelfInventory::query()->find($object->self_inventory_id);
                if ($self_inventory) {
                    if ($self_inventory->handle_completed) {
                        $self_inventory->status = SelfInventory::HOAN_THANH;
                    } else {
                        $self_inventory->status = SelfInventory::DANG_XU_LY;
                    }
                    $self_inventory->save();
                }


            } else {
                $self_inventory = SelfInventory::query()->find($object->self_inventory_id);
                if ($self_inventory) {
                    $self_inventory->status = SelfInventory::DANG_XU_LY;
                    $self_inventory->save();
                }
                $object->syncTmpProducts($request->products);
                $json->message = "Lưu thành công";
            }

            $json->success = true;

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function update(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        $json = new stdClass();
        if (!$object->canEdit()) {
            $json->success = false;
            $json->mesage = "Bạn không có quyền sửa phiếu này";
            return Response::json($json);
        };
        $rule = [
            'note' => 'required|max:255',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'status' => 'required|in:1,3'
        ];

        if ($request->status == 1) {
            $rule = array_merge($rule, [
                'products.*.unit_id' => 'required|exists:units,id',
                'products.*.qty' => 'required|numeric|min:0|max:999999999',
                'products.*.from_position_id' => 'required|exists:positions,id',
                'products.*.to_position_id' => 'required|exists:positions,id',
                'products.*.from_lot_id' => 'required|exists:warehouse_import_lots,id',
                'attachments.*' => 'required|file|mimes:pdf,png,jpg,jpeg',
            ]);
            if (!$object->attachments) {
                $rule = array_merge($rule, [
                    'attachments' => 'required|array|min:1',
                ]);
            }
        }

        $translate =
            [
                'warehouse_id.required' => 'Bắt buộc phải chọn',
                'note.max' => 'Không được vượt quá 255 ký tự',
                'note.required' => 'Bắt buộc phải nhập',
                'products.*.product_id.required' => 'Bắt buộc phải chọn',
                'products.*.unit_id.required' => 'Bắt buộc phải chọn',
                'products.*.from_position_id.required' => 'Bắt buộc phải chọn',
                'products.*.to_position_id.required' => 'Bắt buộc phải chọn',
                'products.*.from_lot_id.required' => 'Bắt buộc phải chọn',
                'products.*.qty.required' => 'Bắt buộc phải nhập',
                'products.*.qty.min' => 'Bắt buộc phải nhập',
                'products.*.qty.max' => 'Không hợp lệ',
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
            $json->message = "Tạo thất bại!";
            return Response::json($json);
        }

        $inventory = $this->checkInventory($request->products, $object->warehouse_id);
        if (!$inventory->success) return Response::json($inventory);

        $position_inventory = $this->checkPositionInventory($request->products);
        if (!$position_inventory->success) return Response::json($position_inventory);

        DB::beginTransaction();
        try {
            $object->note = $request->note;
            $object->status = $request->status;

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'position_transfers');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->save();

            if ($object->status == 1) {
                list($status, $message) = $object->validateProducts($request->products);
                if (!$status) {
                    DB::rollback();
                    $json->success = false;
                    $json->message = $message;
                    return Response::json($json);
                }

                $object->syncProducts($request->products);
                $object->updateWarehouse();
                $json->message = "Điều chuyển thành công";
                $position_inventory = PositionInventory::query()->find($object->position_inventory_id);
                if ($position_inventory) {
                    $position_inventory->status = PositionInventory::KK_HOAN_THANH;
                    $position_inventory->save();

                    $parent = $position_inventory->parent;
                    if ($parent) {
                        $parent->status = PositionInventory::HOAN_THANH;
                        $parent->save();
                    }
                }
            } else {
                $object->syncTmpProducts($request->products);
                $json->message = "Lưu thành công";
            }

            $json->success = true;

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }


    public function print($id) {
        $object = ThisModel::where('id', $id)->firstOrFail();
        if (!$object->canView()) return view('not_found');
        $template = ReportTemplate::where('id', ReportTemplate::DU_KIEN_ĐCVT)->firstOrFail();
        $template = fillReport($template->template, $object->print_data);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function printExpect(Request $request) {
        $rule = [
            'warehouse_id' => [
                'required',
                'exists:warehouses,id'
            ],
            'note' => 'required|max:255',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.unit_id' => 'required|exists:units,id',
            'products.*.from_position_id' => 'required|exists:positions,id',
            'products.*.from_lot_id' => 'required|exists:warehouse_import_lots,id',
        ];

        $translate =
            [
                'warehouse_id.required' => 'Bắt buộc phải chọn',
                'note.max' => 'Không được vượt quá 255 ký tự',
                'note.required' => 'Bắt buộc phải nhập',
                'products.required' => 'Bắt buộc phải chọn',
                'products.*.product_id.required' => 'Bắt buộc phải chọn',
                'products.*.unit_id.required' => 'Bắt buộc phải chọn',
                'products.*.from_position_id.required' => 'Bắt buộc phải chọn',
                'products.*.from_lot_id.required' => 'Bắt buộc phải chọn',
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

        $template = ReportTemplate::where('id', ReportTemplate::DU_KIEN_ĐCVT)->firstOrFail();
        $template = fillReport($template->template, ThisModel::printExpectedData($request));
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function inventoryExport(Request $request) {
        if (!$request->inventory_detail_id) return view('not_found');
        if ($request->inventory_detail_id) {
            $detail = InventoryProductPositionDetail::findOrFail($request->inventory_detail_id);
            if (!$detail->canTransferExportHandle()) return view('not_found');
            $data = [
                'inventory' => $detail->parent->parent->parent,
                'warehouse' => $detail->parent->warehouse,
                'inventory_detail_id' => $request->inventory_detail_id,
                'item' => [
                    'product' => $detail->parent->parent,
                    'position' => $detail->parent->position,
                    'import_lot' => $detail->lot,
                    'inventory_qty' => $detail->qty,
                    'real_qty' => $detail->real_qty,
                    'handled_qty' => $detail->handled_qty,
                    'handling_qty' => $detail->handling_qty,
                    'qty' => $detail->qty - $detail->handled_qty - $detail->handling_qty - $detail->real_qty
                ],
            ];
        }
        return view($this->view.'.inventory_export', compact(['data']));
    }

    public function inventoryExportStore(Request $request) {
        $rule = [
            'inventory_detail_id' => 'required|exists:inventory_product_position_details,id',
            'note' => 'required|max:255',
            'products' => 'required|array|min:1',
            'products.*.qty' => 'required|numeric|min:0|max:999999999',
            'products.*.to_position_id' => 'required|exists:positions,id',
            'attachments' => 'required|array|min:1',
            'attachments.*' => 'required|file|mimes:pdf,png,jpg,jpeg',
        ];

        $translate =
            [
                'inventory_detail_id.required' => 'Bắt buộc phải chọn',
                'note.max' => 'Không được vượt quá 255 ký tự',
                'note.required' => 'Bắt buộc phải nhập',
                'products.*.to_position_id.required' => 'Bắt buộc phải chọn',
                'products.*.qty.required' => 'Bắt buộc phải nhập',
                'products.*.qty.min' => 'Bắt buộc phải nhập',
                'products.*.qty.max' => 'Không hợp lệ',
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
            $json->message = "Tạo thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $object = new ThisModel();
            $object->code = randomString(20);
            $object->status = 1;

            $detail = InventoryProductPositionDetail::findOrFail($request->inventory_detail_id);
            if (!$detail->canTransferExportHandle()) {
                $json->success = false;
                $json->message = "Không thể xử lý bản ghi này!";
                return Response::json($json);
            }
            $object->warehouse_id = $detail->parent->warehouse->id;
            $object->inventory_id = $detail->parent->parent->parent->id;
            $position_id = $detail->parent->position_id;
            $import_lot_id = $detail->import_lot_id;
            $product_id = $detail->parent->parent->product_id;
            $unit_id =  $detail->parent->parent->unit_id;
            $unit_coefficient = Product::getUnitCoefficient($product_id, $unit_id);

            if (Position::checkInventory($position_id)) {
                DB::rollBack();
                $json->success = false;
                $json->message = "Vị trí ".Position::find($position_id)->code." đang kiểm kho";
                return $json;
            }

            $qty = 0;
            foreach($request->products as $p) {
                $qty += $p['qty'] * $unit_coefficient;
            }

            if ($detail->qty - $detail->handled_qty - $detail->handling_qty - $detail->real_qty < $qty) {
                $json->success = false;
                $json->message = "Số lượng không hợp lệ!";
                return Response::json($json);
            }

            $stock_position_detail = StockPositionDetail::where('product_id', $product_id)
                ->where('position_id', $position_id)
                ->where('import_lot_id', $import_lot_id)
                ->first();

            if (!$stock_position_detail || $stock_position_detail->qty < $qty) {
                DB::rollback();
                $json->success = false;
                $json->message = "Không đủ số lượng để điều chuyển!";
                return Response::json($json);
            }

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'position_transfers');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->note = $request->note;
            $object->save();

            $object->generateCode();
            $object->save();

            foreach($request->products as $p) {
                if (Position::checkInventory($p['to_position_id'])) {
                    DB::rollBack();
                    $json->success = false;
                    $json->message = "Vị trí ".Position::find($p['to_position_id'])->code." đang kiểm kho";
                    return $json;
                }
                $product = new PositionTransferDetail();
                $product->parent_id = $object->id;
                $product->product_id = $product_id;
                $product->unit_id = $unit_id;
                $product->from_position_id = $position_id;
                $product->from_lot_id = $import_lot_id;
                $product->to_position_id = $p['to_position_id'];
                $product->qty = $p['qty'];
                $product->transfer_qty = $p['qty'] * $unit_coefficient;
                $product->save();
            }

            $detail->handled_qty += $qty;
            $detail->save();

            if ($request->inventory_detail_id) {
                $handle = new InventoryDetailHandle();
                $handle->inventory_detail_id = $detail->id;
                $handle->handle_type = InventoryDetailHandle::DIEU_CHUYEN_DI;
                $handle->position_transfer_id = $object->id;
                $handle->save();
            }

            $object->updateWarehouse();

            $json->success = true;
            $json->message = "Điều chuyển thành công";

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function inventoryImport(Request $request) {
        if (!$request->inventory_detail_id) return view('not_found');
        if ($request->inventory_detail_id) {
            $detail = InventoryProductPositionDetail::findOrFail($request->inventory_detail_id);
            if (!$detail->canTransferImportHandle()) return view('not_found');
            $data = [
                'inventory' => $detail->parent->parent->parent,
                'warehouse' => $detail->parent->warehouse,
                'inventory_detail_id' => $request->inventory_detail_id,
                'item' => [
                    'product' => $detail->parent->parent,
                    'position' => $detail->parent->position,
                    'import_lot' => $detail->lot,
                    'inventory_qty' => $detail->qty,
                    'handled_qty' => $detail->handled_qty,
                    'handling_qty' => $detail->handling_qty,
                    'qty' => $detail->real_qty - $detail->handled_qty - $detail->handling_qty - $detail->qty,
                ],
            ];
        }
        return view($this->view.'.inventory_import', compact(['data']));
    }

    public function inventoryImportStore(Request $request) {
        $rule = [
            'inventory_detail_id' => 'required|exists:inventory_product_position_details,id',
            'note' => 'required|max:255',
            'products' => 'required|array|min:1',
            'products.*.qty' => 'required|numeric|min:0|max:999999999',
            'products.*.from_position_id' => 'required|exists:positions,id',
            'attachments' => 'required|array|min:1',
            'attachments.*' => 'required|file|mimes:pdf,png,jpg,jpeg',
        ];

        $translate =
            [
                'inventory_detail_id.required' => 'Bắt buộc phải chọn',
                'note.max' => 'Không được vượt quá 255 ký tự',
                'note.required' => 'Bắt buộc phải nhập',
                'products.*.from_position_id.required' => 'Bắt buộc phải chọn',
                'products.*.qty.required' => 'Bắt buộc phải nhập',
                'products.*.qty.min' => 'Bắt buộc phải nhập',
                'products.*.qty.max' => 'Không hợp lệ',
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
            $json->message = "Tạo thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $object = new ThisModel();
            $object->status = 1;
            $object->code = randomString(20);

            $detail = InventoryProductPositionDetail::findOrFail($request->inventory_detail_id);
            if (!$detail->canTransferImportHandle()) {
                $json->success = false;
                $json->message = "Không thể xử lý bản ghi này!";
                return Response::json($json);
            }
            $object->warehouse_id = $detail->parent->warehouse->id;
            $object->inventory_id = $detail->parent->parent->parent->id;
            $position_id = $detail->parent->position_id;
            $import_lot_id = $detail->import_lot_id;
            $product_id = $detail->parent->parent->product_id;
            $unit_id =  $detail->parent->parent->unit_id;
            $unit_coefficient = Product::getUnitCoefficient($product_id, $unit_id);

            if (Position::checkInventory($position_id)) {
                DB::rollBack();
                $json->success = false;
                $json->message = "Vị trí ".Position::find($position_id)->code." đang kiểm kho";
                return $json;
            }

            $qty = 0;
            foreach($request->products as $p) {
                $from_position = Position::find($p['from_position_id']);
                $qty += $p['qty'] * $unit_coefficient;
                $stock_position_detail = StockPositionDetail::where('product_id', $product_id)
                    ->where('position_id', $from_position->id)
                    ->where('import_lot_id', $import_lot_id)
                    ->first();
                if (!$stock_position_detail || $stock_position_detail->qty < $p['qty'] * $unit_coefficient) {
                    DB::rollback();
                    $json->success = false;
                    $json->message = "Không đủ số lượng để điều chuyển!";
                    return Response::json($json);
                }
            }

            if ($detail->real_qty - $detail->handled_qty - $detail->handling_qty - $detail->qty < $qty) {
                $json->success = false;
                $json->message = "Số lượng không hợp lệ!";
                return Response::json($json);
            }

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'position_transfers');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }


            $object->note = $request->note;
            $object->save();

            $object->generateCode();
            $object->save();

            foreach($request->products as $p) {
                if (Position::checkInventory($p['from_position_id'])) {
                    DB::rollBack();
                    $json->success = false;
                    $json->message = "Vị trí ".Position::find($p['from_position_id'])->code." đang kiểm kho";
                    return $json;
                }
                $product = new PositionTransferDetail();
                $product->parent_id = $object->id;
                $product->product_id = $product_id;
                $product->unit_id = $unit_id;
                $product->from_position_id = $p['from_position_id'];
                $product->from_lot_id = $import_lot_id;
                $product->to_position_id = $position_id;
                $product->qty = $p['qty'];
                $product->transfer_qty = $p['qty'] * $unit_coefficient;
                $product->save();
            }

            $detail->handled_qty += $qty;
            $detail->save();

            if ($request->inventory_detail_id) {
                $handle = new InventoryDetailHandle();
                $handle->inventory_detail_id = $detail->id;
                $handle->handle_type = InventoryDetailHandle::DIEU_CHUYEN_DEN;
                $handle->position_transfer_id = $object->id;
                $handle->save();
            }

            $object->updateWarehouse();

            $json->success = true;
            $json->message = "Điều chuyển thành công";

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function selfInventoryImport(Request $request) {
        if (!$request->inventory_detail_id) return view('not_found');
        if ($request->inventory_detail_id) {
            $detail = SelfInventoryProductPositionDetail::findOrFail($request->inventory_detail_id);
            if (!$detail->canTransferImportHandle()) return view('not_found');
            $data = [
                'inventory' => $detail->parent->parent->parent,
                'warehouse' => $detail->parent->warehouse,
                'inventory_detail_id' => $request->inventory_detail_id,
                'item' => [
                    'product' => $detail->parent->parent,
                    'position' => $detail->parent->position,
                    'import_lot' => $detail->lot,
                    'inventory_qty' => $detail->qty,
                    'handled_qty' => $detail->handled_qty,
                    'handling_qty' => $detail->handling_qty,
                    'qty' => $detail->real_qty - $detail->handled_qty - $detail->handling_qty - $detail->qty,
                ],
            ];
        }
        return view($this->view.'.self_inventory_import', compact(['data']));
    }

    public function selfInventoryImportStore(Request $request) {
        $rule = [
            'inventory_detail_id' => 'required|exists:self_inventory_product_position_details,id',
            'note' => 'required|max:255',
            'products' => 'required|array|min:1',
            'products.*.qty' => 'required|numeric|min:0|max:999999999',
            'products.*.from_position_id' => 'required|exists:positions,id',
            'attachments' => 'required|array|min:1',
            'attachments.*' => 'required|file|mimes:pdf,png,jpg,jpeg',
        ];

        $translate =
            [
                'inventory_detail_id.required' => 'Bắt buộc phải chọn',
                'note.max' => 'Không được vượt quá 255 ký tự',
                'note.required' => 'Bắt buộc phải nhập',
                'products.*.from_position_id.required' => 'Bắt buộc phải chọn',
                'products.*.qty.required' => 'Bắt buộc phải nhập',
                'products.*.qty.min' => 'Bắt buộc phải nhập',
                'products.*.qty.max' => 'Không hợp lệ',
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
            $json->message = "Tạo thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $object = new ThisModel();
            $object->status = 1;
            $object->code = randomString(20);

            $detail = SelfInventoryProductPositionDetail::findOrFail($request->inventory_detail_id);
            if (!$detail->canTransferImportHandle()) {
                $json->success = false;
                $json->message = "Không thể xử lý bản ghi này!";
                return Response::json($json);
            }
            $object->warehouse_id = $detail->parent->warehouse->id;
            $object->self_inventory_id = $detail->parent->parent->parent->id;
            $position_id = $detail->parent->position_id;
            $import_lot_id = $detail->import_lot_id;
            $product_id = $detail->parent->parent->product_id;
            $unit_id =  $detail->parent->parent->unit_id;
            $unit_coefficient = Product::getUnitCoefficient($product_id, $unit_id);

            if (Position::checkInventory($position_id)) {
                DB::rollBack();
                $json->success = false;
                $json->message = "Vị trí ".Position::find($position_id)->code." đang kiểm kho";
                return $json;
            }

            $qty = 0;
            foreach($request->products as $p) {
                $from_position = Position::find($p['from_position_id']);
                $qty += $p['qty'] * $unit_coefficient;
                $stock_position_detail = StockPositionDetail::where('product_id', $product_id)
                    ->where('position_id', $from_position->id)
                    ->where('import_lot_id', $import_lot_id)
                    ->first();
                if (!$stock_position_detail || $stock_position_detail->qty < $p['qty'] * $unit_coefficient) {
                    DB::rollback();
                    $json->success = false;
                    $json->message = "Không đủ số lượng để điều chuyển!";
                    return Response::json($json);
                }
            }

            if ($detail->real_qty - $detail->handled_qty - $detail->handling_qty - $detail->qty < $qty) {
                $json->success = false;
                $json->message = "Số lượng không hợp lệ!";
                return Response::json($json);
            }

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'position_transfers');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }


            $object->note = $request->note;
            $object->save();

            $object->generateCode();
            $object->save();

            foreach($request->products as $p) {
                if (Position::checkInventory($p['from_position_id'])) {
                    DB::rollBack();
                    $json->success = false;
                    $json->message = "Vị trí ".Position::find($p['from_position_id'])->code." đang kiểm kho";
                    return $json;
                }
                $product = new PositionTransferDetail();
                $product->parent_id = $object->id;
                $product->product_id = $product_id;
                $product->unit_id = $unit_id;
                $product->from_position_id = $p['from_position_id'];
                $product->from_lot_id = $import_lot_id;
                $product->to_position_id = $position_id;
                $product->qty = $p['qty'];
                $product->transfer_qty = $p['qty'] * $unit_coefficient;
                $product->save();
            }

            $detail->handled_qty += $qty;
            $detail->save();

            if ($request->inventory_detail_id) {
                $handle = new InventoryDetailHandle();
                $handle->self_inventory_detail_id = $detail->id;
                $handle->handle_type = InventoryDetailHandle::DIEU_CHUYEN_DEN;
                $handle->position_transfer_id = $object->id;
                $handle->save();
            }

            $object->updateWarehouse();

            $json->success = true;
            $json->message = "Điều chuyển thành công";

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function selfInventoryExport(Request $request) {
        if (!$request->inventory_detail_id) return view('not_found');
        if ($request->inventory_detail_id) {
            $detail = SelfInventoryProductPositionDetail::findOrFail($request->inventory_detail_id);
            if (!$detail->canTransferExportHandle()) return view('not_found');
            $data = [
                'inventory' => $detail->parent->parent->parent,
                'warehouse' => $detail->parent->warehouse,
                'inventory_detail_id' => $request->inventory_detail_id,
                'item' => [
                    'product' => $detail->parent->parent,
                    'position' => $detail->parent->position,
                    'import_lot' => $detail->lot,
                    'inventory_qty' => $detail->qty,
                    'real_qty' => $detail->real_qty,
                    'handled_qty' => $detail->handled_qty,
                    'handling_qty' => $detail->handling_qty,
                    'qty' => $detail->qty - $detail->handled_qty - $detail->handling_qty - $detail->real_qty
                ],
            ];
        }
        return view($this->view.'.self_inventory_export', compact(['data']));
    }

    public function selfInventoryExportStore(Request $request) {
        $rule = [
            'inventory_detail_id' => 'required|exists:self_inventory_product_position_details,id',
            'note' => 'required|max:255',
            'products' => 'required|array|min:1',
            'products.*.qty' => 'required|numeric|min:0|max:999999999',
            'products.*.to_position_id' => 'required|exists:positions,id',
            'attachments' => 'required|array|min:1',
            'attachments.*' => 'required|file|mimes:pdf,png,jpg,jpeg',
        ];

        $translate =
            [
                'inventory_detail_id.required' => 'Bắt buộc phải chọn',
                'note.max' => 'Không được vượt quá 255 ký tự',
                'note.required' => 'Bắt buộc phải nhập',
                'products.*.to_position_id.required' => 'Bắt buộc phải chọn',
                'products.*.qty.required' => 'Bắt buộc phải nhập',
                'products.*.qty.min' => 'Bắt buộc phải nhập',
                'products.*.qty.max' => 'Không hợp lệ',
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
            $json->message = "Tạo thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $object = new ThisModel();
            $object->code = randomString(20);
            $object->status = 1;

            $detail = SelfInventoryProductPositionDetail::findOrFail($request->inventory_detail_id);
            if (!$detail->canTransferExportHandle()) {
                $json->success = false;
                $json->message = "Không thể xử lý bản ghi này!";
                return Response::json($json);
            }
            $object->warehouse_id = $detail->parent->warehouse->id;
            $object->self_inventory_id = $detail->parent->parent->parent->id;
            $position_id = $detail->parent->position_id;
            $import_lot_id = $detail->import_lot_id;
            $product_id = $detail->parent->parent->product_id;
            $unit_id =  $detail->parent->parent->unit_id;
            $unit_coefficient = Product::getUnitCoefficient($product_id, $unit_id);

            if (Position::checkInventory($position_id)) {
                DB::rollBack();
                $json->success = false;
                $json->message = "Vị trí ".Position::find($position_id)->code." đang kiểm kho";
                return $json;
            }

            $qty = 0;
            foreach($request->products as $p) {
                $qty += $p['qty'] * $unit_coefficient;
            }

            if ($detail->qty - $detail->handled_qty - $detail->handling_qty - $detail->real_qty < $qty) {
                $json->success = false;
                $json->message = "Số lượng không hợp lệ!";
                return Response::json($json);
            }

            $stock_position_detail = StockPositionDetail::where('product_id', $product_id)
                ->where('position_id', $position_id)
                ->where('import_lot_id', $import_lot_id)
                ->first();

            if (!$stock_position_detail || $stock_position_detail->qty < $qty) {
                DB::rollback();
                $json->success = false;
                $json->message = "Không đủ số lượng để điều chuyển!";
                return Response::json($json);
            }

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'position_transfers');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->note = $request->note;
            $object->save();

            $object->generateCode();
            $object->save();

            foreach($request->products as $p) {
                if (Position::checkInventory($p['to_position_id'])) {
                    DB::rollBack();
                    $json->success = false;
                    $json->message = "Vị trí ".Position::find($p['to_position_id'])->code." đang kiểm kho";
                    return $json;
                }
                $product = new PositionTransferDetail();
                $product->parent_id = $object->id;
                $product->product_id = $product_id;
                $product->unit_id = $unit_id;
                $product->from_position_id = $position_id;
                $product->from_lot_id = $import_lot_id;
                $product->to_position_id = $p['to_position_id'];
                $product->qty = $p['qty'];
                $product->transfer_qty = $p['qty'] * $unit_coefficient;
                $product->save();
            }

            $detail->handled_qty += $qty;
            $detail->save();

            if ($request->inventory_detail_id) {
                $handle = new InventoryDetailHandle();
                $handle->self_inventory_detail_id = $detail->id;
                $handle->handle_type = InventoryDetailHandle::DIEU_CHUYEN_DI;
                $handle->position_transfer_id = $object->id;
                $handle->save();
            }

            $object->updateWarehouse();

            $json->success = true;
            $json->message = "Điều chuyển thành công";

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }


    public function delete($id) {
        $object = ThisModel::findOrFail($id);

        DB::beginTransaction();
        try {
            if ($object->canEdit()) {
                TmpPositionTransferDetail::where('parent_id', $object->id)->delete();
                PositionTransferDetail::where('parent_id', $object->id)->delete();
                $object->delete();
                $message = array(
                    "message" => "Xóa thành công!",
                    "alert-type" => "success"
                );
            } else {
                $message = array(
                    "message" => "Không thể xóa!",
                    "alert-type" => "warning"
                );
            }
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
            $message = array(
                "message" => "Không thể xóa!",
                "alert-type" => "warning"
            );
        }

        return redirect()->back()->with($message);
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

    public function checkInventory($products, $warehouse_id) {
        $json = new stdClass();
        $json->success = true;
        foreach($products as $p) {
            if (Product::checkInventory($p['product_id'], $warehouse_id)) {
                $json->success = false;
                $json->message = "Hàng ".Product::find($p['product_id'])->name." đang kiểm kho";
                return $json;
            }
        }
        return $json;
    }

    public function checkPositionInventory($products) {
        $json = new stdClass();
        $json->success = true;
        foreach($products as $p) {
            if (Position::checkInventory($p['from_position_id'])) {
                $json->success = false;
                $json->message = "Vị trí ".Position::find($p['from_position_id'])->code." đang kiểm kho";
                return $json;
            }
            if (Position::checkInventory($p['to_position_id'])) {
                $json->success = false;
                $json->message = "Vị trí ".Position::find($p['to_position_id'])->code." đang kiểm kho";
                return $json;
            }
        }
        return $json;
    }
}
