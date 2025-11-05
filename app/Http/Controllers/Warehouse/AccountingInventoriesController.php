<?php

namespace App\Http\Controllers\Warehouse;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Employee;
use App\Model\Warehouse\AccountingInventory;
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
use Illuminate\Validation\Rule;
use Validator;
use DB;
use \stdClass;
use Response;
use \Carbon\Carbon;
use App\Model\Common\ReportTemplate;
use App\CustomClasses\Report;
use App\Model\Common\Notification;;
use Illuminate\Support\Facades\Redis;
use Yajra\DataTables\DataTables;
use App\ExcelImports\BeginningStocksImport;
use App\Helpers\CmcS3Helper;
use App\Helpers\NotificationHelper;
use App\Http\Traits\ResponseTrait;
use Maatwebsite\Excel\Facades\Excel;
use App\Jobs\BeginningStockMailJob;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Product;

class AccountingInventoriesController extends Controller
{
    use ResponseTrait;

    public function index(Request $request) {
        $type = $request->type ?? 'index';
        return view('warehouse.accounting_inventories.index', compact(['type']));
    }

    // Hàm phân trang, search cho datatable
	public function searchData(Request $request)
	{
		$objects = AccountingInventory::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return $object->link;
            })
            ->editColumn('warehouse', function ($object) {
                return $object->warehouse->name;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('inventory_date', function ($object) {
                return $object->inventory_date ? Carbon::parse($object->inventory_date)->format('d/m/Y') : '';
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, AccountingInventory::STATUSES);
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                /** @var AccountingInventory $object */
                if ($object->canEdit()) {
                    $result = $result.' <a href="'.route('accountingInventory.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                    $result = $result.' <a href="'.route('accountingInventory.delete', $object->id).'" class="dropdown-item delete" title="Xóa"><i class="fa fa-angle-right"></i> Xóa</a>';
                }
                if ($object->canUpdateResult()) {
                    $result = $result.' <a href="'.route('accountingInventory.updateResult', $object->id).'" class="dropdown-item" title="Nhập kết quả"><i class="fa fa-angle-right"></i> Nhập kết quả</a>';
                }
                if ($object->canApproveResult()) {
                    $result = $result.' <a href="'.route('accountingInventory.approveResult', $object->id).'" class="dropdown-item" title="Duyệt kết quả"><i class="fa fa-angle-right"></i> Duyệt kết quả</a>';
                }
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['action', 'code', 'status'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create(Request $request) {
        $permission = 'stocker';
        return view('warehouse.accounting_inventories.create', compact(['permission']));
    }

    public function store(Request $request) {
        $rule = [
            'warehouse_id' => [
                'required',
                'exists:warehouses,id'
            ],
            'status' => 'required',
            'inventory_date' => 'required',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.unit_id' => 'required|exists:units,id',
            'products.*.qty' => 'required|min:0|max:999999999',

            'products.*.accounting_warehouses.*.accounting_warehouse_id' => 'required|exists:accounting_warehouses,id',
            'products.*.accounting_warehouses.*.qty' => 'required|min:0|max:999999999',

            'employees' => 'required|array',
            'employees.*.employee_id' => 'required|exists:employees,id'
        ];


        $validate = Validator::make(
            $request->all(),
            $rule
        );


        if ($validate->fails()) {
            return $this->responseErrors('Thêm thất bại!', $validate->errors());
        }

        // validate hội đồng kiểm kê phải có thủ kho của kho này
        $warehouse = Warehouse::query()->with(['stockers'])->find($request->warehouse_id);
        $stocker_ids = $warehouse->stockers()->pluck('stocker_id')->toArray();
        $status = false;
        foreach ($request->employees as $employee) {
            if (in_array($employee['employee_id'], $stocker_ids)) {
                $status = true;
            }
        }
        if (!$status) {
            return $this->responseErrors('Danh sách hội đồng kiểm kê phải có thủ kho của kho này!');
        }

        DB::beginTransaction();
        try {
            $storeData = $request->only([
                'warehouse_id',
                'note',
                'inventory_date',
                'status'
            ]);

            $object = new AccountingInventory();
            $object->fill($storeData);
            $object->save();

            $object->generateCode();

            $object->syncProducts($request->products);

            $object->syncEmployees($request->employees);

            if ($object->status == AccountingInventory::DANG_KIEM) {
                $stocker_ids = $object->warehouse->stockers()->pluck('stocker_id')->toArray();
                foreach ($stocker_ids as $stocker_id) {
                    NotificationHelper::sendNotify($stocker_id,
                        route('accountingInventory.show', $object->id, false),
                        auth()->user()->info->fullname. ' vừa tạo phiếu kiểm kê kho '. $object->code
                    );
                }

            }

            DB::commit();
            return $this->responseSuccess('Thêm thành công!');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public static function show($id) {
        $data = AccountingInventory::getDataForEdit($id);
        $permission = '';
        $auth = auth()->user();
        if ($auth->can('Kế toán kho')) {
            $permission = 'accounting';
        }
        $stocker_ids = $data->warehouse->stockers()->pluck('stocker_id')->toArray();
        $employee_ids = $data->employees()->pluck('employee_id')->toArray();
        if (in_array($auth->id, $stocker_ids) && in_array($auth->id, $employee_ids)) {
            $permission = 'stocker';
        }
        if (!$permission) {
            return view('not_found');
        }
        return view('warehouse.accounting_inventories.show', compact(['data', 'permission']));
    }

    public static function edit($id) {
        $object = AccountingInventory::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $data = AccountingInventory::getDataForEdit($id);
        return view('warehouse.accounting_inventories.edit', compact(['object', 'data']));
    }

    public function update(Request $request, $id) {
        $rule = [
            'warehouse_id' => [
                'required',
                'exists:warehouses,id'
            ],
            'status' => 'required',
            'inventory_date' => 'required',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.unit_id' => 'required|exists:units,id',
            'products.*.qty' => 'required|min:0|max:999999999',

            'products.*.accounting_warehouses.*.accounting_warehouse_id' => 'required|exists:accounting_warehouses,id',
            'products.*.accounting_warehouses.*.qty' => 'required|min:0|max:999999999',

            'employees' => 'required|array',
            'employees.*.employee_id' => 'required|exists:employees,id'
        ];

        $validate = Validator::make(
            $request->all(),
            $rule
        );
        $object = AccountingInventory::findOrFail($id);

        if ($validate->fails()) {
            return $this->responseErrors('Cập nhật thất bại!', $validate->errors());
        }

        // validate hội đồng kiểm kê phải có thủ kho của kho này
        $warehouse = Warehouse::query()->with(['stockers'])->find($request->warehouse_id);
        $stocker_ids = $warehouse->stockers()->pluck('stocker_id')->toArray();
        $status = false;
        foreach ($request->employees as $employee) {
            if (in_array($employee['employee_id'], $stocker_ids)) {
                $status = true;
            }
        }
        if (!$status) {
            return $this->responseErrors('Danh sách hội đồng kiểm kê phải có thủ kho của kho này!');
        }

        DB::beginTransaction();
        try {
            $storeData = $request->only([
                'warehouse_id',
                'note',
                'inventory_date',
                'status'
            ]);

            $object->fill($storeData);
            $object->save();
            /** @var AccountingInventory $object */
            $object->syncProducts($request->products);

            $object->syncEmployees($request->employees);

            if ($object->status == AccountingInventory::DANG_KIEM) {
                $stocker_ids = $object->warehouse->stockers()->pluck('stocker_id')->toArray();
                foreach ($stocker_ids as $stocker_id) {
                    NotificationHelper::sendNotify($stocker_id,
                        route('accountingInventory.show', $object->id, false),
                        auth()->user()->info->fullname. ' vừa tạo phiếu kiểm kê kho '. $object->code
                    );
                }

            }


            DB::commit();
            return $this->responseSuccess('Cập nhật thành công!');

        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function updateResult (Request $request, $id) {
        $object = AccountingInventory::findOrFail($id);
        /** @var AccountingInventory $object */
        if (!$object->canUpdateResult()) return view('not_found');
        $data = AccountingInventory::getDataForEdit($id);
        return view('warehouse.accounting_inventories.updateResult', compact(['object', 'data']));
    }

    public function storeResult (Request $request, $id) {
        $rule = [
            'status' => 'required|in:2,3',
            'products' => 'required|array|min:1',
            'products.*.qty' => 'required|min:0|max:999999999',
            'products.*.real_inventory_qty' => 'required|max:999999999',
            'products.*.diff_inventory_position_qty' => 'required|max:999999999',
            'products.*.diff_stock_qty' => 'required|max:999999999',
            'products.*.positions' => 'array|required',
            'products.*.positions.*.real_inventory_qty' => 'required|max:999999999',

            'attachments.*' => 'required|file|mimes:pdf|max:10240'
        ];

        $validate = Validator::make(
            $request->all(),
            $rule
        );
        $object = AccountingInventory::findOrFail($id);

        if ($object->attachments) {
            $rule = array_merge($rule, [
                'attachments' => 'nullable|array',
            ]);
        } else {
            $rule = array_merge($rule, [
                'attachments' => 'required|array',
            ]);
        }

        if ($validate->fails()) {
            return $this->responseErrors('Cập nhật thất bại!', $validate->errors());
        }


        DB::beginTransaction();
        try {
            $object->status = $request->status;
            $object->save();

            /** @var AccountingInventory $object */
            $object->syncProducts($request->products);

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'accounting_inventories');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }
            $object->save();

            if ($object->status == AccountingInventory::CHO_KT_DUYET) {
                $object->is_resulted = 1;
                $object->resulted_by = auth()->user()->id;
                $object->resulted_time = Carbon::now();
                NotificationHelper::sendNotify($object->created_by,
                    route('accountingInventory.show', $object->id, false),
                    auth()->user()->info->fullname. ' vừa gửi kết quả phiếu kiểm kho '. $object->code
                );
            }

            DB::commit();
            return $this->responseSuccess('Cập nhật thành công!');

        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function approveResult (Request $request, $id) {
        $object = AccountingInventory::findOrFail($id);
        /** @var AccountingInventory $object */
        if (!$object->canApproveResult()) return view('not_found');
        $data = AccountingInventory::getDataForEdit($id);
        return view('warehouse.accounting_inventories.approveResult', compact(['object', 'data']));
    }

    public function storeApproveResult (Request $request, $id) {
        $rule = [
            'status' => 'required|in:3,4',

            'products.*.acc_warehouses' => 'array|required',
            'products.*.acc_warehouses.*.real_inventory_qty' => 'required|max:999999999',
            'products.*.acc_warehouses.*.diff_qty' => 'required|max:999999999',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule
        );
        $object = AccountingInventory::findOrFail($id);

        if ($validate->fails()) {
            return $this->responseErrors('Thao tác thất bại!', $validate->errors());
        }

        DB::beginTransaction();
        try {
            $object->status = $request->status;
            $object->save();

            /** @var AccountingInventory $object */
            $object->syncProducts($request->products);

            $object->save();

            DB::commit();
            return $this->responseSuccess('Thao tác thành công!');

        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function delete(Request $request, $id) {
        $object = AccountingInventory::findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Không có quyền!');
        }

        DB::beginTransaction();
        try {
            $object->acc_warehouses()->delete();
            $object->products()->delete();
            $object->employees()->delete();
            $object->delete();

            DB::commit();

            $message = array(
                "message" => "Xóa thành công!",
                "alert-type" => "success"
            );

            return redirect()->back()->with($message);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }



}
