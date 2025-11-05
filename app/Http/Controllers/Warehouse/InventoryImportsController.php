<?php

namespace App\Http\Controllers\Warehouse;

use App\ExcelExports\PositionInventoryReportList;
use App\Helpers\CmcS3Helper;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Model\Warehouse\InventoryImport as ThisModel;
use App\Model\Warehouse\InventoryImport;
use App\Model\Warehouse\InventoryProductPositionDetail;
use App\Model\Warehouse\PositionInventoryItemProductDetail;
use Validator;
use DB;
use \stdClass;
use Response;
use \Carbon\Carbon;
use App\Model\Common\ReportTemplate;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Notification;
use App\Model\Warehouse\Inventory\WarehouseInventoryImport;
use App\Model\Warehouse\InventoryImportDetail;
use App\Model\Warehouse\InventoryImportDetailAccWarehouse;
use App\Model\Warehouse\SelfInventory;
use App\Model\Warehouse\WarehouseImportRequest;
use App\Product;
use Exception;

;
use Illuminate\Support\Facades\Redis;
use Yajra\DataTables\DataTables;

class InventoryImportsController extends Controller
{
    use ResponseTrait;

    protected $view = 'warehouse.inventory_imports';

    public function create(Request $request) {

        return view($this->view.'.create');
    }

    public function edit(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        return view($this->view.'.edit', compact(['data', 'object']));
    }

    public function index(Request $request) {
        $type = $request->type ?? 'index';
        return view($this->view.'.index', compact(['type']));
    }


    // Hàm phân trang, search cho datatable
	public function searchData(Request $request)
	{
		$objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="'.route('inventoryImport.show', $object->id).'">'.$object->code.'</a>';
            })
            ->editColumn('warehouse_inventory_import', function ($object) {
                if ($object->warehouse_inventory_import) return '<a href="'.route('warehouseInventoryImport.show', $object->warehouse_inventory_import->id).'">'.$object->warehouse_inventory_import->code.'</a>';
            })
            ->editColumn('self_inventory', function ($object) {
                if ($object->self_inventory) return '<a href="'.route('self_inventory.show', $object->self_inventory->id).'">'.$object->self_inventory->code.'</a>';
            })
            ->addColumn('warehouse', function ($object) {
                return $object->warehouse->name;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('approver', function ($object) {
                return $object->approver ? $object->approver->fullname : '';
            })
            ->editColumn('approved_time', function ($object) {
                return $object->approved_time ? Carbon::parse($object->approved_time)->format("d/m/Y") : '';
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, ThisModel::STATUSES);
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) {
                    $result = $result.' <a href="'.route('inventoryImport.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                    // $result = $result.' <a href="'.route('inventoryImport.delete', $object->id).'" class="dropdown-item delete" title="Xóa"><i class="fa fa-angle-right"></i> Xóa</a>';
                }
                $result = $result.'<a href="'.route('inventoryImport.print', $object->id).'" title="In" class="dropdown-item show-barcode"><i class="fa fa-angle-right"></i>In</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'action', 'warehouse_inventory_import', 'status', 'self_inventory'])
            ->addIndexColumn()
            ->make(true);
    }

    public function print(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $template = ReportTemplate::where('id', ReportTemplate::PHIEU_NHAP_HANG_DIEU_CHINH_KIEM_KE)->firstOrFail();
        $template = fillReport($template->template, $object->print_data);
        $template = clearNull($template);
        return view('print_landscape', compact('template'));
    }

    public function printList(Request $request) {
        $data = ThisModel::searchByFilter($request)->get();
        $result['CHI_TIET'] = ThisModel::printListData($data);
        $result['NGAY'] = Carbon::now()->format('d');
        $result['THANG'] = Carbon::now()->format('m');
        $result['NAM'] = Carbon::now()->format('Y');
        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_PHIEU_NHAP_HANG_DIEU_CHINH_KIEM_KE)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request) {
        $data = ThisModel::searchByFilter($request)->get();
        $result['CHI_TIET'] = ThisModel::printListData($data);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Danh sách phiếu nhập hàng điều chỉnh kiểm kê';

        return (new PositionInventoryReportList())
            ->forData($result)
            ->download('danh_sach_phieu_nhap_hang_dieu_chinh_kiem_ke.xlsx');
    }

    public function show(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        return view($this->view.'.show', compact(['data', 'object']));
    }

    public function store(Request $request) {
        $rule = [
            'warehouse_inventory_import_id' => 'required|exists:warehouse_inventory_imports,id',
            'employee_id' => 'required|exists:employees,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'details' => 'required|array|min:1',
            'details.*.qty' => 'required|numeric|min:0|not_in:0|max:999999',
            'details.*.import_price' => 'required|numeric',
            'details.*.unit_id' => 'required|exists:units,id',
            'details.*.unit_coefficient' => 'required',
            'details.*.self_inventory_result_id' => 'required|exists:self_inventory_product_position_detail_results,id',
            'details.*.product_id' => 'required|exists:products,id',
            'details.*.position_id' => 'required|exists:positions,id',
            'details.*.acc_warehouses' => 'required|array',
            'details.*.acc_warehouses.*.qty' => 'required',
            'details.*.acc_warehouses.*.accounting_warehouse_id' => 'required',
            'attachments' => 'nullable|array|min:1',
            'attachments.*' => 'required|file|mimes:pdf,png,jpg,jpeg',
            'status' => 'required|in:1,3'
        ];

        $warehouse_inventory_import = WarehouseInventoryImport::query()->find($request->warehouse_inventory_import_id);

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo thất bại!', $validate->errors());
        }

        list($status, $message) = $this->validateAccountingWarehouse($request->details);
        if (!$status) {
            return $this->responseErrors($message);
        }

        DB::beginTransaction();
        try {
            $object = new ThisModel();
            /** @var InventoryImport $object */
            $object->note = $request->note;
            $object->code = randomString(20);
            $object->warehouse_id = $request->warehouse_id;
            $object->employee_id = $request->employee_id;
            $object->self_inventory_id = $warehouse_inventory_import->self_inventory_id;
            $object->warehouse_inventory_import_id = $request->warehouse_inventory_import_id;
            $object->status = $request->status;

            $results = [];
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'inventory_imports');
            }
            $results[] = $warehouse_inventory_import->attachments;
            $object->attachments = join(', ', $results);

            $object->save();
            $object->generateCode();

            $object->syncDetails($request->details);

            if ($object->status == ThisModel::DA_HOAN_THANH) {
                $object->updateWarehouse();
                $object->saveAccounting();
                $warehouse_inventory_import->status = WarehouseInventoryImport::DA_HACH_TOAN;
            } else {
                $warehouse_inventory_import->status = WarehouseInventoryImport::DANG_HACH_TOAN;
            }
            $warehouse_inventory_import->approver_id = auth()->user()->id;
            $warehouse_inventory_import->approved_time = Carbon::now();
            $warehouse_inventory_import->save();


            $self_inventory = SelfInventory::query()->find($object->self_inventory_id);
            if ($self_inventory) {
                if ($self_inventory->handle_completed) {
                    $self_inventory->status = SelfInventory::HOAN_THANH;
                } else {
                    $self_inventory->status = SelfInventory::DANG_XU_LY;
                }
                $self_inventory->save();
            }
            DB::commit();
            return $this->responseSuccess('Thao tác thành công!');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function update(Request $request, $id) {
        /** @var InventoryImport $object */
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Bạn không có quyền sửa phiếu này');
        };
        $rule = [
            'warehouse_inventory_import_id' => 'required|exists:warehouse_inventory_imports,id',
            'employee_id' => 'required|exists:employees,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'details' => 'required|array|min:1',
            'details.*.qty' => 'required|numeric|min:0|not_in:0|max:999999',
            'details.*.import_price' => 'required|numeric',
            'details.*.unit_id' => 'required|exists:units,id',
            'details.*.unit_coefficient' => 'required',
            'details.*.self_inventory_result_id' => 'required|exists:self_inventory_product_position_detail_results,id',
            'details.*.product_id' => 'required|exists:products,id',
            'details.*.position_id' => 'required|exists:positions,id',
            'details.*.acc_warehouses' => 'required|array',
            'details.*.acc_warehouses.*.qty' => 'required',
            'details.*.acc_warehouses.*.accounting_warehouse_id' => 'required',
            'attachments.*' => 'required|file|mimes:pdf,png,jpg,jpeg',
        ];

        if (!$object->attachments) {
            $rule = array_merge($rule, [
                'attachments' => 'required|array|min:1',
            ]);
        }


        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Sửa thất bại!', $validate->errors());
        }

        list($status, $message) = $this->validateAccountingWarehouse($request->details);
        if (!$status) {
            return $this->responseErrors($message);
        }

        $warehouse_inventory_import = WarehouseInventoryImport::query()->find($object->warehouse_inventory_import_id);

        DB::beginTransaction();
        try {
            $object->note = $request->note;
            $object->warehouse_id = $request->warehouse_id;
            $object->employee_id = $request->employee_id;
            $object->self_inventory_id = $warehouse_inventory_import->self_inventory_id;
            $object->warehouse_inventory_import_id = $request->warehouse_inventory_import_id;
            $object->status = $request->status;

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'inventory_exports');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->save();

            $object->syncDetails($request->details);

            if ($object->status == ThisModel::DA_HOAN_THANH) {
                $object->updateWarehouse();
                $object->saveAccounting();
                $warehouse_inventory_import->status = WarehouseInventoryImport::DA_HACH_TOAN;
            } else {
                $warehouse_inventory_import->status = WarehouseInventoryImport::DANG_HACH_TOAN;
            }
            $warehouse_inventory_import->approver_id = auth()->user()->id;
            $warehouse_inventory_import->approved_time = Carbon::now();
            $warehouse_inventory_import->save();


            $self_inventory = SelfInventory::query()->find($object->self_inventory_id);
            if ($self_inventory) {
                if ($self_inventory->handle_completed) {
                    $self_inventory->status = SelfInventory::HOAN_THANH;
                } else {
                    $self_inventory->status = SelfInventory::DANG_XU_LY;
                }
                $self_inventory->save();
            }

            DB::commit();
            return $this->responseSuccess('Thao tác thành công!');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function validateAccountingWarehouse ($products) {
        $status = true;
        // validate tổng số lượng kho kế toán khớp với số lượng thực xuất
        foreach ($products as $item) {
            if ($item['qty'] > 0) {
                $acc_qty = 0;
                foreach ($item['acc_warehouses'] as $warehouse) {
                    $acc_qty += $warehouse['qty'] ?? 0;
                }
                if ($item['qty'] != $acc_qty) {
                    $status = false;
                    break;
                }
            }
        }
        if (!$status) {
            return [$status, 'Số lượng xuất kho kế toán không khớp!'];
        }

        return [$status, ''];

    }

    public function delete ($id) {
        DB::beginTransaction();
        try {
            $object = ThisModel::find($id);
            if (!$object->canEdit()) {
                return $this->responseErrors('Không có quyền');
            }
            InventoryImportDetailAccWarehouse::query()->where('inventory_import_id', $id)->delete();
            InventoryImportDetail::query()->where('parent_id', $id)->delete();
            InventoryImport::query()->where('id', $id)->delete();
            DB::commit();
            return $this->responseSuccess('Thao tác thành công');
        } catch (Exception $e) {
            DB::rollback();
            return $this->responseErrors('Thao tác thất bại');
        }

    }
}
