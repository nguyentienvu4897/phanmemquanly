<?php

namespace App\Http\Controllers\Warehouse;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Employee;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Company;
use App\Model\Warehouse\AccountingStock;
use App\Model\Warehouse\House;
use App\Model\Warehouse\AccountingWarehouse;
use App\Model\Warehouse\AccountingWarehouseAccountant;
use App\Model\Warehouse\WarehouseAccountant;
use App\Model\Warehouse\WarehouseGroup;
use Yajra\DataTables\DataTables;
use Validator;
use DB;
use \stdClass;
use Response;
use \Carbon\Carbon;

class AccountingWarehousesController extends Controller
{
    use ResponseTrait;
    protected $view = 'warehouse.accounting_warehouses';

    public function create(Request $request) {
        $employees = Employee::getAll();
        $companies = Company::select(['id', 'name'])->get();
        $groups = WarehouseGroup::all();
        return view($this->view.'.create', compact(['companies', 'employees', 'groups']));
    }

    public function edit(Request $request, $id) {
        $employees = Employee::getAll();
        $companies = Company::select(['id', 'name'])->get();
        $groups = WarehouseGroup::all();
        $warehouse = AccountingWarehouse::where('id', $id)
            ->with([
                'warehouse',
                'accountants'=>withInfo()
            ])->firstOrFail();
        $warehouse->is_import_export_direct = (bool) $warehouse->is_import_export_direct;
        return view($this->view.'.edit', compact(['companies', 'employees', 'warehouse', 'groups']));
    }

    public function index() {
        return view($this->view.'.index');
    }

    public function forActivities() {
        return view($this->view.'.forActivities');
    }

    public function activities($id) {
        $warehouse = AccountingWarehouse::findOrFail($id);
        $data = AccountingWarehouse::getActivities([$id]);
        return view('warehouse.warehouses.warehouse_activities', compact(['data', 'warehouse']));
    }

    // Hàm phân trang, search cho datatable
	public function searchData(Request $request)
	{
		$warehouses = AccountingWarehouse::searchByFilter($request);

        return Datatables::of($warehouses)
            ->editColumn('updated_at', function ($warehouse) {
                return $warehouse->last_updated;
            })
            ->editColumn('created_by', function ($warehouse) {
                return $warehouse->employee->fullname;
            })
            ->editColumn('warehouse', function ($warehouse) {
                return $warehouse->warehouse ? $warehouse->warehouse->name : '';
            })
            ->editColumn('accountants', function ($warehouse) {
                $accountants = [];
                foreach ($warehouse->accountants as $a) {
                    array_push($accountants, $a->fullname);
                }
                return join(', ', $accountants);
            })
            ->editColumn('company', function ($warehouse) {
                return $warehouse->company ? $warehouse->company->name : '';
            })
            ->editColumn('status', function ($warehouse) {
                return getStatus($warehouse->status, AccountingWarehouse::STATUSES);
            })
            ->addColumn('action', function ($warehouse) {
                $result = '';
                $result = $result.'<a href="'.route('accounting_warehouses.edit', $warehouse->id).'" class="btn btn-mini btn-success" title="Sửa"><i class="fa fa-pencil"></i></a> ';
                $result = $result.'<a href="'.route('accounting_warehouses.delete', $warehouse->id).'" class="btn btn-mini btn-danger delete" title="Xóa"><i class="fa fa-trash"></i></a> ';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function store(Request $request) {
        $rule = [
            'name' => 'required|max:255|unique:warehouses',
            'address' => 'required_if:is_import_export_direct,0|max:255',
            'code' => 'required|unique:warehouses|max:255',
            'warehouse_id' => 'required_if:is_import_export_direct,0',
            'accountants' => 'required|array|min:1',
            'accountants.*' => 'required|exists:employees,id',
        ];

        $translate = [
            'accountants.required' => 'Bắt buộc phải nhập',
            'accountants.array' => 'Không hợp lệ',
            'accountants.min' => 'Bắt buộc phải nhập',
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
            $storeData = $request->all();
            if ($request->is_import_export_direct) {
                unset($storeData['warehouse_id']);
            }
            $warehouse = new AccountingWarehouse();
            $warehouse->fill($storeData);
            $warehouse->company_id = auth()->user()->info->company_id;
            $warehouse->save();

            $warehouse->accountants()->sync($request->accountants);

            $json->success = true;
            $json->message = "Tạo thành công";

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function update(Request $request, $id) {
        $rule = [
            'name' => 'required|max:255|unique:warehouses,name,'.$id,
            'address' => 'required_if:is_import_export_direct,0|max:255',
            'code' => 'required|max:255|unique:warehouses,code,'.$id,
            'warehouse_id' => 'required_if:is_import_export_direct,0',
            'accountants' => 'required|array|min:1',
            'accountants.*' => 'required|exists:employees,id',
        ];

        $translate = [
            'accountants.required' => 'Bắt buộc phải nhập',
            'accountants.array' => 'Không hợp lệ',
            'accountants.min' => 'Bắt buộc phải nhập',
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
        if ($request->status == 0) {
            $stock = AccountingStock::query()->where('accounting_warehouse_id', $id)->where('qty', '>', 0)->first();
            if ($stock) {
                return $this->responseErrors('Kho có tồn không thể khóa!');
            }
        }


        DB::beginTransaction();
        try {
            $storeData = $request->all();
            if ($request->is_import_export_direct) {
                $storeData['warehouse_id'] = null;
            }
            $warehouse = AccountingWarehouse::findOrFail($id);
            $warehouse->fill($storeData);
            $warehouse->company_id = auth()->user()->info->company_id;
            $warehouse->save();
            $warehouse->accountants()->sync($request->accountants);
            $json->success = true;
            $json->message = "Sửa thành công";

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function delete (Request $request, $id) {
        $object = AccountingWarehouse::query()->find($id);
        DB::beginTransaction();
        try {
            $stock = AccountingStock::query()->where('accounting_warehouse_id', $id)->where('qty', '>', 0)->first();
            if ($stock) {
                $message = array(
                    "message" => "Kho có tồn không thể khóa!",
                    "alert-type" => "warning"
                );
                return redirect()->back()->with($message);
            }
            $stock = AccountingStock::query()->where('accounting_warehouse_id', $id)->first();
            if ($stock) {
                $object->status = 0;
                $object->save();
            } else {
                $object->status = 2;
                $object->save();
            }
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
        $message = array(
            "message" => "Xóa thành công!",
            "alert-type" => "success"
        );
        return redirect()->back()->with($message);
    }
}
