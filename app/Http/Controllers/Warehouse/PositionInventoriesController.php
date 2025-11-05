<?php

namespace App\Http\Controllers\Warehouse;

use App\ExcelExports\PositionInventToryReport;
use App\ExcelImports\PositionInvetoryImport;
use App\Helpers\CmcS3Helper;
use App\Services\PositionInventory\PositionInventoryService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Employee;
use App\Model\Warehouse\PositionInventory as ThisModel;
use App\Model\Warehouse\PositionInventoryItemProductDetail;
use App\Model\Warehouse\Warehouse;
use App\Model\Warehouse\House;
use App\Model\Warehouse\Row;
use App\Model\Warehouse\Space;
use App\Model\Warehouse\Position;
use App\Model\Warehouse\Stock;
use App\Model\Warehouse\AccountingStockLog;
use App\Model\Warehouse\StockPositionLog;
use App\Model\Warehouse\StockPosition;
use App\Model\Product\ProductUnit;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\HeadingRowImport;
use Maatwebsite\Excel\Imports\HeadingRowFormatter;
use Validator;
use DB;
use \stdClass;
use Response;
use \Carbon\Carbon;
use App\Model\Common\ReportTemplate;
use App\CustomClasses\Report;
use App\ExcelExports\PositionInventoryReportList;
use App\Helpers\NotificationHelper;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Notification;
use App\Model\Warehouse\PositionInventory;
use App\Model\Warehouse\PositionInventoryHasHouse;
use App\Model\Warehouse\PositionInventoryHasPosition;
use App\Model\Warehouse\PositionInventoryHasRow;
use App\Model\Warehouse\PositionInventoryHasSpace;
use App\Model\Warehouse\PositionInventoryHasWarehouse;
use App\Model\Warehouse\PositionInventoryItem;
use App\Model\Warehouse\PositionInventoryItemProduct;
use App\Model\Warehouse\PositionInventoryItemProductCompany;
use App\Model\Warehouse\PositionInventoryItemProductDetailResult;
use App\Model\Warehouse\PositionInventoryMember;
use App\Model\Warehouse\WarehouseStocker;
use Exception;

;
use Illuminate\Support\Facades\Redis;
use phpDocumentor\Reflection\Types\This;
use Yajra\DataTables\DataTables;

class PositionInventoriesController extends Controller
{
    use ResponseTrait;
    protected $view = 'warehouse.position_inventories';

    public function create(Request $request) {
        return view($this->view.'.create', compact([]));
    }

    public function index(Request $request) {
        $type = $request->type ?? 'index';
        return view($this->view.'.index', compact(['type']));
    }


    // Hàm phân trang, search cho datatable
	public function searchData(Request $request)
	{
		$objects = ThisModel::searchByFilter($request, 'plan');

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="'.route('positionInventory.show', $object->id).'">'.$object->code.'</a>';
            })
            ->editColumn('code_raw', function ($object) {
                return $object->code;
            })
            ->addColumn('warehouse', function ($object) {
                return $object->warehouse_names;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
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

                if ($object->canApprove()) {
                    $result = $result.' <a href="'.route('positionInventoryResult.create').'?position_inventory_id='. $object->id .'" class="dropdown-item" title="Lập phiếu kiểm kê theo vị trí"><i class="fa fa-angle-right"></i> Lập phiếu kiểm kê theo vị trí</a>';
                }

                if ($object->canEdit()) {
                    $result = $result.' <a href="'.route('positionInventory.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                    $result = $result.' <a href="'.route('positionInventory.delete', $object->id).'" class="dropdown-item delete" title="Xóa"><i class="fa fa-angle-right"></i> Xóa</a>';
                }
                $result = $result.'<a href="'.route('positionInventory.print', $object->id).'" title="In" class="dropdown-item show-barcode" target="_blank"><i class="fa fa-angle-right"></i>In</a>';
                $result = $result.'<a href="'.route('positionInventory.export', $object->id).'" title="In" class="dropdown-item show-barcode"><i class="fa fa-angle-right"></i>Xuất excel</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'action', 'status'])
            ->addIndexColumn()
            ->make(true);
    }

    public function print(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $template = ReportTemplate::where('id', ReportTemplate::KIEM_KE_KHO_THEO_VI_TRI)->firstOrFail();
        $template = fillReport($template->template, $object->print_data);
        $template = clearNull($template);
        return view('print_landscape', compact('template'));
    }

    public function printList(Request $request) {
        $data = ThisModel::searchByFilter($request, 'plan')->get();
        $result['CHI_TIET'] = ThisModel::printListData($data);
        $result['NGAY'] = Carbon::now()->format('d');
        $result['THANG'] = Carbon::now()->format('m');
        $result['NAM'] = Carbon::now()->format('Y');
        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_KIEM_KE_KHO_THEO_VI_TRI)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function export(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        $result = $object->print_data;

        return (new PositionInventToryReport())
            ->forData($result)
            ->download('ke_hoach_kiem_ke_theo_vi_tri_'.$object->code.'.xlsx');
    }

    public function exportList(Request $request) {
        $data = ThisModel::searchByFilter($request, 'plan')->get();
        $result['CHI_TIET'] = ThisModel::printListData($data);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Danh sách kế hoạch kiểm kê theo vị trí';

        return (new PositionInventoryReportList())
            ->forData($result)
            ->download('danh_sach_ke_hoach_kiem_ke_theo_vi_tri.xlsx');
    }

    public function show(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = ThisModel::getDataForShow($id);

        return view($this->view.'.show', compact(['data', 'object']));
    }


    public function importExcel(Request $request, $id) {
        $validate = Validator::make(
            $request->all(),
            [
                'import_file' => 'required|file|mimes:xlsx,xls',
            ],
            [
                'import_file.required' => 'Không được để trống',
                'import_file.file' => 'Không hợp lệ',
                'import_file.mimes' => 'Không hợp lệ',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Import thất bại!";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
            $object = ThisModel::findOrFail($id);
            $import = new PositionInvetoryImport($object);

            Excel::import($import, $request->file('import_file'));

            DB::commit();

            $data = ThisModel::getDataForShow($id);
            $json->success = true;
            $json->message = 'Import thành công';

            $json->invalid_rows = ($import->getInvalidRows());
            $json->data = $data;

            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            $json->success = false;
            $json->message = "Đã có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    public function store(Request $request) {
        $rule = [
            'warehouses' => 'required|array|min:1',
            'warehouses.*' => 'required|exists:warehouses,id',
            'filter' => 'required',
            'items' => 'required|array|min:1',
            'items.*.position_id' => 'required|exists:positions,id|distinct',
            'items.*.products' => 'required|array|min:1',
            'items.*.products.*.product_id' => 'required|exists:products,id',
            'items.*.products.*.companies' => 'required|array',
            'items.*.products.*.companies.*.company_id' => 'required',
            'items.*.products.*.companies.*.details' => 'required|array|min:1',
            'items.*.products.*.companies.*.details.*.import_lot_id' => 'required|exists:warehouse_import_lots,id',
            'items.*.products.*.companies.*.details.*.qty' => 'required|numeric|min:1|max:999999999',
            'members' => 'required|array|min:1',
            'members.*.employee_id' => 'required|exists:employees,id|distinct',
            'members.*.role_id' => 'required|exists:roles,id',
        ];

        $requestData = $request->all();
        $requestData['items'] = json_decode($request->items, true);

        $validate = Validator::make(
            $requestData,
            $rule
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
            $object->note = $request->note;
            $object->status = $request->status;
            $object->type = ThisModel::KE_HOACH_KIEM_KE;
            $object->code = randomString(20);

            $object->save();

            $object->generateCode();

            $object->warehouses()->sync($request->warehouses);

            $filter = json_decode($request->filter, true);
            if (!empty($filter)) {
                if (isset($filter['positions'])) {
                    $object->positions()->sync($filter['positions']);
                }
                if (isset($filter['houses'])) {
                    $object->houses()->sync($filter['houses']);
                }
                if (isset($filter['rows'])) {
                    $object->rows()->sync($filter['rows']);
                }
                if (isset($filter['spaces'])) {
                    $object->spaces()->sync($filter['spaces']);
                }
            }

            $object->syncItems(json_decode($request->items, true));
            $object->syncMembers($request->members);

            $json->success = true;
            $json->message = "Tạo thành công";

            // gửi thông báo
            if ($object->status == ThisModel::DANG_KIEM) {
                $warehouse_id = $object->warehouses()->pluck('warehouse_id')->toArray()[0];
                $stockers = WarehouseStocker::where('warehouse_id', $warehouse_id)->pluck('stocker_id')->toArray();
                $users = Employee::permission('Lập phiếu kiểm kê kho theo vị trí')->get();
                $url = route('positionInventory.show', $object->id, false);
                foreach ($users as $key => $user) {
                    if ($user->info->company_id == auth()->user()->info->company_id && in_array($user->id, $stockers)) {
                        NotificationHelper::sendNotify($user, $url, 'Bạn có 1 phiếu kế hoạch kiểm kê kho cần duyệt');
                    }
                }
            }

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function edit ($id) {
        $object = ThisModel::query()->findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Không có quyền');
        }
        $data = ThisModel::getDataForShow($id);
        return view($this->view.'.edit', compact(['data', 'object']));
    }

    public function update (Request $request, $id) {
        $rule = [
            'warehouses' => 'required|array|min:1',
            'warehouses.*' => 'required|exists:warehouses,id',
            'filter' => 'required',
            'items' => 'required|array|min:1',
            'items.*.position_id' => 'required|exists:positions,id|distinct',
            'items.*.products' => 'required|array|min:1',
            'items.*.products.*.product_id' => 'required|exists:products,id',
            'items.*.products.*.companies' => 'required|array',
            'items.*.products.*.companies.*.company_id' => 'required',
            'items.*.products.*.companies.*.details' => 'required|array|min:1',
            'items.*.products.*.companies.*.details.*.import_lot_id' => 'required|exists:warehouse_import_lots,id',
            'items.*.products.*.companies.*.details.*.qty' => 'required|numeric|min:1|max:999999999',
            'members' => 'required|array|min:1',
            'members.*.employee_id' => 'required|exists:employees,id|distinct',
            'members.*.role_id' => 'required|exists:roles,id',
        ];

        $requestData = $request->all();
        $requestData['items'] = json_decode($request->items, true);

        $validate = Validator::make(
            $requestData,
            $rule
        );

        $json = new stdClass();

        if ($validate->fails()) {
            return $this->responseErrors('Thao tác thất bại!', $validate->errors());
        }

        DB::beginTransaction();
        try {

            $object = ThisModel::query()->findOrFail($id);
            $object->note = $request->note;
            $object->status = $request->status;
            $object->save();
            /** @var ThisModel $object  */

            $object->warehouses()->sync($request->warehouses);

            $filter = json_decode($request->filter, true);
            if (!empty($filter)) {
                if (isset($filter['positions'])) {
                    $object->positions()->sync($filter['positions']);
                }
                if (isset($filter['houses'])) {
                    $object->houses()->sync($filter['houses']);
                }
                if (isset($filter['rows'])) {
                    $object->rows()->sync($filter['rows']);
                }
                if (isset($filter['spaces'])) {
                    $object->spaces()->sync($filter['spaces']);
                }
            }

            $object->syncItems(json_decode($request->items, true));
            $object->syncMembers($request->members);

            $json->success = true;
            $json->message = "Tạo thành công";

            // gửi thông báo
            if ($object->status == ThisModel::DANG_KIEM) {
                $warehouse_id = $object->warehouses()->pluck('warehouse_id')->toArray()[0];
                $stockers = WarehouseStocker::where('warehouse_id', $warehouse_id)->pluck('stocker_id')->toArray();
                $users = Employee::permission('Lập phiếu kiểm kê kho theo vị trí')->get();
                $url = route('positionInventory.show', $object->id, false);
                foreach ($users as $key => $user) {
                    if ($user->info->company_id == auth()->user()->info->company_id && in_array($user, $stockers)) {
                        NotificationHelper::sendNotify($user, $url, 'Bạn có 1 phiếu kế hoạch kiểm kê kho cần duyệt');
                    }
                }
            }

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function getListPosition(Request $request) {
        $position_ids = [];

        if (!empty($request->positions)) {
            $position_ids = array_merge($position_ids, $request->positions);
        }
        $position_has_stock = StockPosition::where('qty', '>', 0)->distinct('position_id')->pluck('position_id');
        $json = new stdClass();
        $json->success = true;
        $json->message = "Thành công";
        $data = Position::query()
            ->from('positions as p')
            ->whereIn('p.id', $position_ids)->whereIn('p.id', $position_has_stock)
            ->with([
                'space.row.house',
                'stock_positions' => function($q) {
                    $q->with([
                        'product' => function($q1) {
                            $q1->select(['id', 'name', 'code', 'model_id', 'brand_id'])
                                ->with([
                                    'model' => function($q2) {
                                        $q2->select(['id', 'name']);
                                    },
                                    'brand' => function ($q3) {
                                        $q3->select(['id', 'name']);
                                    },
                                    'units' => function($q) {
                                        $q->leftJoin('units', 'product_units.unit_id', '=', 'units.id')
                                            ->select(['units.name', 'product_units.*']);
                                    }
                                ]);
                        },
                        'details' => function($q1) {
                            $q1->with([
                                'lot' => function($q2) {
                                    $q2->select(['id', 'lot_number', 'company_id'])->where('qty', '>', 0);
                                }
                            ])
                            ->where('qty', '>', 0)
                            ->with([
                                'company' => function ($q3) {
                                    $q3->select(['id', 'code', 'name']);
                                }
                            ]);
                        },
                    ])->where('qty', '>', 0);
                },
                'warehouse' => function($q) {
                    $q->select(['id', 'name', 'code']);
                }
            ])

            ->select(['p.*', 'p.id as position_id'])
            ->orderBy('p.warehouse_id', 'ASC')
            ->get();
        $json->data = $data;
        return Response::json($json);
    }

    public function cancel($id) {
        $object = ThisModel::findOrFail($id);
        if(!$object->canCancel()) {
            $message = array(
                "message" => "Không thể hủy!",
                "alert-type" => "warning"
            );
            return redirect()->route('positionInventory.index')->with($message);
        }

        DB::beginTransaction();
        try {
            $object->status = 6;
            $object->save();

            $message = array(
                "message" => "Hủy thành công!",
                "alert-type" => "success"
            );

            DB::commit();
            return redirect()->route('positionInventory.index')->with($message);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function getDataForInventory($id) {
        $object = PositionInventory::getDataForShow($id);

        if (!$object->canApprove()) {
            return $this->responseErrors('Không có quyền!');
        }

        return $this->responseSuccess($object);

    }

    public function delete ($id) {
        DB::beginTransaction();
        try {
            $object = ThisModel::query()->find($id);
            if (!$object->canEdit()) {
                $message = array(
                    "message" => "Không thể xóa!",
                    "alert-type" => "warning"
                );
                return redirect()->back()->with($message);
            }
            PositionInventoryMember::query()->where('parent_id', $id)->delete();
            PositionInventoryHasWarehouse::query()->where('position_inventory_id', $id)->delete();
            PositionInventoryHasHouse::query()->where('position_inventory_id', $id)->delete();
            PositionInventoryHasPosition::query()->where('position_inventory_id', $id)->delete();
            PositionInventoryHasRow::query()->where('position_inventory_id', $id)->delete();
            PositionInventoryHasSpace::query()->where('position_inventory_id', $id)->delete();
            PositionInventoryItemProductDetailResult::query()->where('position_inventory_id', $id)->delete();
            $companies = PositionInventoryItemProductCompany::query()->where('position_inventory_id', $id)->get();
            foreach ($companies as $company) {
                PositionInventoryItemProductDetail::query()->where('position_inventory_item_product_company_id', $company->id)->delete();
                $company->delete();
            }
            $items = PositionInventoryItem::query()->where('parent_id', $id)->get();
            foreach ($items as $item) {
                PositionInventoryItemProduct::query()->where('parent_id', $item->id)->delete();
                $item->delete();
            }
            $object->delete();
            DB::commit();
            $message = array(
                "message" => "Xóa thành công!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        } catch (Exception $e) {
            DB::rollback();
            throw new Exception($e);
        }

    }



}
