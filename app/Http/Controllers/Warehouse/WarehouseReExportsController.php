<?php

namespace App\Http\Controllers\Warehouse;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Model\Warehouse\WarehouseImport;
use App\Model\Warehouse\WarehouseReExport as ThisModel;
use App\Model\Warehouse\WarehouseReExportLot;
use App\Model\Warehouse\WarehouseReExportLotDetail;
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
use App\Model\Common\Notification;
use App\Model\Warehouse\WarehouseReExportTab;

;
use Yajra\DataTables\DataTables;

class WarehouseReExportsController extends Controller
{
    protected $view = 'warehouse.warehouse_reexports';

    public function create(Request $request) {
        $employees = Employee::getAll();
        return view($this->view.'.create', compact(['employees']));
    }

    public function index() {
        return view($this->view.'.index', compact([]));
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
                return '<a href="'.route('warehouseReExport.show', $object->id).'">'.$object->code.'</a>';
            })
            ->editColumn('warehouse_import', function ($object) {
                return '<a href="'.route('warehouseImport.show', $object->warehouse_import_id).'">'.$object->warehouse_import->code.'</a>';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('status', function ($object) {
                if ($object->status == 1) {
                    return '<span class="bg-success status-span">Đã nhập lại</span>';
                } else if ($object->status == 2) {
                    return '<span class="bg-danger status-span">Chờ nhập lại</span>';
                }
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->warehouse_import->canReImport()) {
                    $result = $result.' <a href="'.route('warehouseImport.reImport', $object->warehouse_import_id).'" class="dropdown-item" title="Tạo phiếu nhập lại"><i class="fa fa-angle-right"></i> Tạo phiếu nhập lại</a>';
                }
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'warehouse_import', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function show(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        return view($this->view.'.show', compact(['data', 'object']));
    }

    public function store(Request $request) {
        $rule = [
            'warehouse_import_id' => [
                'required',
                'exists:warehouse_imports,id'
            ],
            'note' => 'nullable|max:255',
        ];

        $translate =
            [
                'warehouse_import_id.required' => 'Bắt buộc phải chọn',
                'note.max' => 'Không được vượt quá 255 ký tự',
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
            $parent = WarehouseImport::where('id', $request->warehouse_import_id)->firstOrFail();
            if (!$parent->canReExport()) {
                $json->success = false;
                $json->message = "Không đủ quyền!";
                return Response::json($json);
            }
            $object = new ThisModel();
            $object->code = randomString(20);
            $object->type = $parent->type;
            $object->warehouse_import_id = $request->warehouse_import_id;
            $object->note = $request->note;
            $object->status = 2;

            $object->save();

            $object->generateCode();
            $object->save();

            foreach ($parent->products as $lot) {
                $l = new WarehouseReExportLot();
                $l->product_id = $lot->product_id;
                $l->product_name = $lot->product_name;
                $l->model_id = $lot->model_id;
                $l->model_name = $lot->model_name;
                $l->unit_id = $lot->unit_id;
                $l->unit_name = $lot->unit_name;
                $l->brand_id = $lot->brand_id;
                $l->brand_name = $lot->brand_name;
                $l->code = $lot->code;
                $l->detail_type = $lot->detail_type;
                $l->qty = $lot->qty;
                $l->unit_coefficient = $lot->unit_coefficient;
                $l->export_qty = $lot->import_qty;
                $l->parent_id = $object->id;
                $l->warehouse_import_lot_id = $lot->id;
                $l->save();

                foreach($lot->details as $d) {
                    $detail = new WarehouseReExportLotDetail();
                    $detail->product_id = $lot->product_id;
                    $detail->product_name = $lot->product_name;
                    $detail->unit_name = $lot->unit_name;
                    $detail->qty = $d->qty;
                    $detail->position_id = $d->position_id;
                    $detail->import_lot_id = $lot->id;
                    $detail->position_code = $d->position_code;
                    $detail->parent_id = $l->id;
                    $detail->warehouse_import_lot_detail_id = $d->id;
                    $detail->save();
                }
            }

            $tabs = $parent->tabs;
            foreach ($tabs as $tab) {
                $t = new WarehouseReExportTab();
                $t->parent_id = $object->id;
                $t->firm_contract_id = $tab->firm_contract_id;
                $t->firm_contract_tab_id = $tab->firm_contract_tab_id;
                $t->name = $tab->name;
                $t->save();
                $t->syncTabProducts($tab->products);
            }

            $object->updateWarehouse();

            $json->success = true;
            $json->message = "Hàng đã được xuất lại";

            $parent->status = 5;
            $parent->save();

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
        $template = ReportTemplate::where('id', ReportTemplate::PHIEU_XUAT_LAI)->firstOrFail();
        $template = fillReport($template->template, $object->print_data);
        $template = clearNull($template);
        return view('print', compact('template'));
    }
}
