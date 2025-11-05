<?php

namespace App\Http\Controllers\Warehouse;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Model\Warehouse\WarehouseExportRequest;
use App\Model\Warehouse\WarehouseExportRequestDetail;
use App\Model\Warehouse\ProductExportRequestDetail;
use App\Model\Warehouse\WarehouseTransfer;
use App\Model\Warehouse\WarehouseTransferLot;
use App\Model\Warehouse\ProductTransfer;
use App\Model\Warehouse\ProductTransferDetail;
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
use App\ExcelExports\ProductTransferExport;
use App\Helpers\CmcS3Helper;
use App\Helpers\NotificationHelper;
use App\Http\Traits\ResponseTrait;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\Notification;
use App\Model\Warehouse\AccountingStock;
use App\Model\Warehouse\AccountingWarehouse;
use App\Model\Warehouse\ExportModel;
use App\Model\Warehouse\HoldDetail;
use App\Model\Warehouse\PrepickDetail;
use Illuminate\Support\Facades\Log;

;
use Yajra\DataTables\DataTables;

class ProductTransfersController extends Controller
{
    use ResponseTrait;

    public function index(Request $request) {
        $type = $request->get('type') ?? 'index';
        return view('warehouse.product_transfers.index', compact(['type']));
    }

    // Hàm phân trang, search cho datatable
	public function searchData(Request $request)
	{
		$objects = ProductTransfer::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="'.route('productTransfer.show', $object->id).'">'.$object->code.'</a>';
            })
            ->editColumn('warehouse', function ($object) {
                return $object->warehouse->code .' - '. $object->warehouse->name;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('acc_warehouse_export', function ($object) {
                if (!$object->acc_warehouse_export) return '';
                return $object->acc_warehouse_export->name;
            })
            ->editColumn('acc_warehouse_import', function ($object) {
                if (!$object->acc_warehouse_import) return '';
                return $object->acc_warehouse_import->name;
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, ProductTransfer::STATUSES);
            })
            ->editColumn('date_accounting', function ($object) {
                return $object->date_accounting ? Carbon::parse($object->date_accounting)->format('d/m/Y') : null;
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) {
                    $result = $result.' <a href="'.route('productTransfer.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                    $result = $result.' <a href="'.route('productTransfer.delete', $object->id).'" class="dropdown-item delete" title="Xóa"><i class="fa fa-angle-right"></i> Xóa</a>';
                }
                $result = $result.' <a href="'.route('productTransfer.print', $object->id).'" class="dropdown-item" title="In" target="_blank"><i class="fa fa-angle-right"></i> In</a>';
                $result = $result.' <a href="'.route('productTransfer.export', $object->id).'" class="dropdown-item" title="Xuất excel" target="_blank"><i class="fa fa-angle-right"></i> Xuất excel</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function show(Request $request, $id) {
        $object = ProductTransfer::findOrFail($id);
        $data = ProductTransfer::getDataForShow($id);
        return view('warehouse.product_transfers.show', compact(['object', 'data']));
    }

    public function create(Request $request) {
        if (!auth()->user()->can('Kế toán kho')) {
            return view('not_found');
        }
        return view('warehouse.product_transfers.create');
    }

    public function store(Request $request) {
        $rule = [
            'warehouse_id' => [
                'required',
                'exists:warehouses,id'
            ],
            'acc_warehouse_export_id' => 'required|exists:accounting_warehouses,id',
            'acc_warehouse_import_id' => 'required|exists:accounting_warehouses,id',
            'note' => 'nullable|max:255',
            'products' => 'required|array|min:1',
            'products.*.qty' => 'required|numeric|min:1',
            'products.*.unit_id' => 'required|exists:units,id',
            'attachments' => 'nullable|array|min:0',
            'attachments.*' => 'file|mimes:pdf,png,jpg,jpeg',
        ];
        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo thất bại!', $validate->errors());
        }


        if ($request->acc_warehouse_export_id == $request->acc_warehouse_import_id) {
            return $this->responseErrors('Kho xuất, nhập không được trùng nhau!');
        }

        list($status, $message) = $this->validateAccountingWarehouse($request->products, $request);
        if (!$status) {
            return $this->responseErrors($message);
        }

        DB::beginTransaction();
        try {
            if ($this->checkInventory($request->products, $request->warehouse_id)) {
                return $this->responseErrors('Có hàng đang kiểm kho!');
            }

            $object = new ProductTransfer();
            $object->code = randomString(20);
            $object->warehouse_id = $request->warehouse_id;
            $object->acc_warehouse_export_id = $request->acc_warehouse_export_id;
            $object->acc_warehouse_import_id = $request->acc_warehouse_import_id;
            $object->note = $request->note;
            $object->status = $request->status;
            $object->save();
            $object->generateCode();

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'product_transfer');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }
            $object->save();

            $object->syncDetails($request->products);
            if ($object->status == ProductTransfer::DA_HACH_TOAN) {
                $object->updateWarehouse();
                $object->date_accounting = Carbon::now();
                $object->save();
                $object->saveAccounting();
            }

            DB::commit();

            return $this->responseSuccess('Điều chuyển thành công');
        } catch (Exception $e) {
            Log::error($e);
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }


    public function edit ($id) {
        $object = ProductTransfer::findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Không có quyền!');
        }
        $data = ProductTransfer::getDataForShow($id);
        return view('warehouse.product_transfers.edit', compact(['object', 'data']));
    }

    public function update(Request $request, $id) {
        $rule = [
            'warehouse_id' => [
                'required',
                'exists:warehouses,id'
            ],
            'acc_warehouse_export_id' => 'required|exists:accounting_warehouses,id',
            'acc_warehouse_import_id' => 'required|exists:accounting_warehouses,id',
            'note' => 'nullable|max:255',
            'products' => 'required|array|min:1',
            'products.*.qty' => 'required|min:1',
            'attachments' => 'nullable|array|min:0',
            'attachments.*' => 'file|mimes:pdf,png,jpg,jpeg',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo thất bại!', $validate->errors());
        }

        if ($request->acc_warehouse_export_id == $request->acc_warehouse_import_id) {
            return $this->responseErrors('Kho xuất, nhập không được trùng nhau!');
        }

        list($status, $message) = $this->validateAccountingWarehouse($request->products, $request);
        if (!$status) {
            return $this->responseErrors($message);
        }

        DB::beginTransaction();
        try {
            if ($this->checkInventory($request->products, $request->warehouse_id)) {
                return $this->responseErrors('Có hàng đang kiểm kho!');
            }

            $object = ProductTransfer::findOrFail($id);
            if (!$object->canEdit()) {
                return $this->responseErrors('Không có quyền!');
            }
            $object->warehouse_id = $request->warehouse_id;
            $object->acc_warehouse_export_id = $request->acc_warehouse_export_id;
            $object->acc_warehouse_import_id = $request->acc_warehouse_import_id;
            $object->note = $request->note;
            $object->status = $request->status;
            $object->save();
            $object->generateCode();
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'product_transfer');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }
            $object->save();

            $object->syncDetails($request->products);
            if ($object->status == ProductTransfer::DA_HACH_TOAN) {
                $object->updateWarehouse();
                $object->date_accounting = Carbon::now();
                $object->save();
                $object->saveAccounting();
            }

            DB::commit();

            return $this->responseSuccess('Điều chuyển thành công');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function print(Request $request, $id) {
        $object = ProductTransfer::findOrFail($id);
        $template = ReportTemplate::where('id', ReportTemplate::PHIEU_DIEU_CHUYEN_HANG)->firstOrFail();
        $template = fillReport($template->template, $object->print_data);
        $template = clearNull($template);
        return view('print_landscape', compact('template'));
    }

    public function printList(Request $request) {
        $data = ProductTransfer::searchByFilter($request)->get();
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['CHI_TIET'] = ProductTransfer::printListData($data);
        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_PHIEU_DIEU_CHUYEN_HANG)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function export(Request $request, $id) {
        $object = ProductTransfer::findOrFail($id);
        $result = $object->print_data;

        return (new ProductTransferExport())
            ->forData($result)
            ->download('phieu_dieu_chuyen_hang_'.$object->code.'.xlsx');
    }

    public function exportList(Request $request) {
        $data = ProductTransfer::searchByFilter($request, 'plan')->get();
        $result['CHI_TIET'] = ProductTransfer::printListData($data);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Danh sách phiếu điều chuyển';
        $result['COLSPAN'] = 9;

        return (new ProductTransferExport())
            ->forData($result)
            ->download('danh_sach_phieu_dieu_chuyen.xlsx');
    }

    public function checkInventory($products, $warehouse_id) {
        foreach($products as $p) {
            if (Product::checkInventory($p['product_id'], $warehouse_id)) return true;
        }
        return false;
    }

    public function getDataProduct (Request $request, $id) {
        $acc_warehouse_id = $request->acc_warehouse_export_id;

        $product = Product::query()->find($id);
        $data = $product->data;

        $stock = $this->getAccountingStockDetail($id, null, $acc_warehouse_id);

        $data['in_stock'] = max($stock->in_stock ?? 0, 0);

        return $this->responseSuccess($data);
    }

    public function validateAccountingWarehouse ($products, $request) {

        $status = true;
        // validate số lượng xuất và số lượng được xuất của kho kế toán
        foreach ($products as $item) {
            if ($item['qty'] > 0 ) {
                $accounting_warehouse_id = $request['acc_warehouse_export_id'];
                $unit_id = isset($item['unit_id']) ? $item['unit_id'] : null;
                $data = $this->getAccountingStockDetail($item['product_id'], $unit_id, $accounting_warehouse_id);
                if (floor(($data['in_stock'] ?? 0) / ($data['unit_coefficient'] ?? 1)) < $item['qty']) {
                    $status = false;
                    break;
                }
            }

        }
        if (!$status) {
            return [$status, 'Số lượng xuất không được vượt quá số lượng được tồn!'];
        }

        return [$status, ''];

    }

    public function delete ($id) {
        $object = ProductTransfer::findOrFail($id);
        if(!$object->canEdit()) {
            $message = array(
                "message" => "Không thể xóa!",
                "alert-type" => "warning"
            );
            return redirect()->route('productTransfer.index')->with($message);
        }

        DB::beginTransaction();
        try {

            ProductTransferDetail::query()->where('parent_id', $id)->delete();
            $object->delete();

            $message = array(
                "message" => "Xóa thành công!",
                "alert-type" => "success"
            );

            DB::commit();
            return redirect()->route('productTransfer.index')->with($message);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function stockOfProducts (Request $request) {
        $data = [];
        if ($request->products) {
            foreach($request->products as $p) {
                if (isset($p['product_id'])) {
                    $product = $this->getAccountingStockDetail($p['product_id'], $p['unit_id'], $request->accounting_warehouse_id);
                    array_push($data, $product);
                } else {
                    array_push($data, null);
                }
            }
        }
        return $this->responseSuccess($data);
    }

    public function getAccountingStockDetail($id, $unit_id = null, $acc_warehouse_id) {
        $acc_warehouse = AccountingWarehouse::query()->find($acc_warehouse_id);
        $acc_warehouse_ids = AccountingWarehouse::query()->where('warehouse_id', $acc_warehouse->warehouse_id)->pluck('id')->toArray();
        if (!is_array($acc_warehouse_ids)) $acc_warehouse_ids = [$acc_warehouse_ids];

        $employee_id = Auth::user()->id;
        $result = AccountingStock::query();
        $result->whereIn('accounting_warehouse_id', $acc_warehouse_ids);

        $result->leftJoin('product_units as pu', 'pu.product_id', '=', 'accounting_stocks.product_id')
            ->where('accounting_stocks.product_id', $id);

        if ($unit_id) {
            $result = $result->where('pu.unit_id', $unit_id);
        } else {
            $result = $result->where('pu.is_base', true);
        }

        $promotion_warehouse_ids = implode("','", auth()->user()->info->company->promo_warehouse_ids);
        $result = $result->select(['accounting_stocks.product_id', 'pu.unit_id',
            DB::raw('SUM(accounting_stocks.qty) as in_warehouse'),
            DB::raw("SUM(CASE WHEN accounting_stocks.accounting_warehouse_id = $acc_warehouse_id THEN accounting_stocks.qty ELSE 0 END) as in_acc_warehouse"),
            DB::raw("SUM(CASE WHEN accounting_stocks.accounting_warehouse_id IN ('$promotion_warehouse_ids') THEN accounting_stocks.qty ELSE 0 END) as in_promotion"),
            'pu.unit_coefficient'
        ])
        ->groupBy(['accounting_stocks.product_id', 'pu.unit_coefficient', 'pu.unit_id'])
        ->first();
        if (!$result) return [];

        $prepick = PrepickDetail::query()
            ->where('product_id', $id)
            ->where('employee_id', $employee_id)
                ->where('company_id', Auth::user()->info->company_id);

        $prepick = $prepick->sum('qty');
        $result->prepick_qty = $prepick;
        // tìm kho vật lý từ kho kế toán
        $warehouse_ids = AccountingWarehouse::query()->whereIn('id', $acc_warehouse_ids)
        ->where('is_import_export_direct', 0)
        ->pluck('warehouse_id')->toArray();
        //
        $hold = HoldDetail::query()
            ->where('product_id', $id)
            ->where('employee_id', $employee_id)
            ->where('company_id', auth()->user()->info->company_id)
            ->whereIn('warehouse_id', $warehouse_ids);

        $hold = $hold->sum('qty');

        $result->hold_qty = $hold;

        // Tính các số lượng pending
        $pending_products = WarehouseExportRequestDetail::from('warehouse_export_request_details as d')
            ->select(['d.export_total_qty', 'r.type', 'd.id'])
            ->join('warehouse_export_requests as r', 'd.parent_id', '=', 'r.id')
            ->where('r.is_complete', '!=', true)
            ->where('r.status', '!=', 3)
            ->where('r.status', '!=', 5)
            ->where('d.product_id', $id)
            ->where('r.company_id', Auth::user()->info->company_id)
            ->whereIn('r.warehouse_id', $warehouse_ids);

        $pending_products = $pending_products->get();

        foreach($pending_products as $p) {
            $result->in_warehouse -= $p->export_total_qty;
            if ($p->type == ExportModel::XUAT_KM_HD_HANG) {
                $result->in_promotion -= $p->export_total_qty;
            }
        }

        $pending_prepicks = WarehouseExportRequestDetail::from('warehouse_export_request_details as d')
            ->select(['r.warehouse_id', 'd.export_prepick_qty', 'd.export_hold_qty'])
            ->join('warehouse_export_requests as r', 'd.parent_id', '=', 'r.id')
            ->join('product_export_requests as pr', 'r.product_export_request_id', '=', 'pr.id')
            ->where('pr.created_by', $employee_id)
            ->where('r.is_complete', '!=', true)
            ->where('r.status', '!=', 3)
            ->where('r.company_id', Auth::user()->info->company_id)
            ->where('d.product_id', $id);


        $pending_prepicks = $pending_prepicks->get();
        foreach($pending_prepicks as $p) {
            $result->prepick_qty -= $p->export_prepick_qty;
            if (in_array($p->warehouse_id, $warehouse_ids)) {
                $result->hold_qty -= $p->export_hold_qty;
            }
        }


        // Tổng số lượng hàng theo công ty
        $total_warehouse = AccountingStock::query()->from('accounting_stocks as ast')
        ->select([
            DB::raw('sum(ast.qty) as total_warehouse'), 'ast.product_id',
            ])
        ->leftJoin('accounting_warehouses as aw', 'aw.id', '=', 'ast.accounting_warehouse_id')
        ->where('aw.company_id', auth()->user()->info->company_id)
        ->where('ast.product_id', $id)
        ->groupBy(['ast.product_id'])
        ->first();

        $total_pending_products = WarehouseExportRequestDetail::from('warehouse_export_request_details as d')
            ->select(['r.type','d.*'])
            ->join('warehouse_export_requests as r', 'd.parent_id', '=', 'r.id')
            ->where('r.is_complete', '!=', true)
            ->where('r.status', '!=', 3)
            ->where('r.status', '!=', 5)
            ->where('d.product_id', $id)
            ->where('r.company_id', Auth::user()->info->company_id);

        $total_pending_products = $total_pending_products->get();
        foreach($total_pending_products as $p) {
            if ($total_warehouse) {
                $total_warehouse->total_warehouse -= $p->export_total_qty;
            }
        }
        // Tổng số lượng giữ hiện tại theo hàng hoá + công ty
        $total_prepick = PrepickDetail::query()
            ->select([
                'product_id',
                DB::raw('sum(qty) as total_prepick')
            ])
            ->where('company_id', Auth::user()->info->company_id)
            ->where('product_id', $id)
            ->groupBy(['product_id', 'company_id'])
            ->first();

        foreach($total_pending_products as $p) {
            if ($total_prepick) {
                $total_prepick->total_prepick -= $p->export_prepick_qty;
            }
        }

        // tổng số lượng gửi hiện tại theo hàng hóa + công ty
        $total_hold = HoldDetail::query()
        ->select([
            'product_id',
            DB::raw('sum(qty) as total_hold')
        ])
        ->where('company_id', auth()->user()->info->company_id)
        ->where('product_id', $id)
        ->groupBy(['product_id', 'company_id'])
        ->first();

        foreach($total_pending_products as $p) {
            if ($total_hold) {
                $total_hold->total_hold -= $p->export_hold_qty;
            }
        }

        // Số lượng có thể xuất được theo công ty
        $available_qty = ($total_warehouse->total_warehouse ?? 0) - ($total_prepick->total_prepick ?? 0) - ($total_hold->total_hold ?? 0);
        // End tinh pendding
        $result->in_warehouse = $result->in_warehouse;
        $result->in_acc_warehouse = $result->in_acc_warehouse;
        $result->in_promotion = $result->in_promotion;
        if (in_array($acc_warehouse_id, auth()->user()->info->company->promo_warehouse_ids)) {
            $result->in_stock = min($result->in_acc_warehouse, $result->in_promotion);
        } else {
            $result->in_stock = min($available_qty, $result->in_acc_warehouse, $result->in_warehouse);
        }

        return $result;
    }

}
