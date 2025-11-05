<?php

namespace App\Http\Controllers\Warehouse;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Employee;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Department;
use App\Model\Common\Company;
use App\Product;
use App\Model\Product\ProductModel;
use App\Model\Product\Brand;
use App\Model\Warehouse\Position;
use App\Model\Warehouse\House;
use App\Model\Warehouse\Warehouse;
use App\Model\Warehouse\Stock;
use App\Model\Warehouse\PrepickStock;
use App\Model\Warehouse\WarehouseGroup;
use App\Model\Warehouse\WarehouseStocker;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Validator;
use DB;
use \stdClass;
use Response;
use \Carbon\Carbon;

class WarehousesController extends Controller
{
    use ResponseTrait;

    protected $view = 'warehouse.warehouses';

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
        $warehouse = Warehouse::where('id', $id)
            ->with([
                'houses' => function($q) {
                    $q->select('id', 'code', 'warehouse_id');
                },
                'stockers' => withInfo(),
                'accountants' => withInfo()
            ])->firstOrFail();
        return view($this->view.'.edit', compact(['companies', 'employees', 'warehouse', 'groups']));
    }

    public function index() {
        return view($this->view.'.index');
    }

    public function forActivities() {
        return view($this->view.'.forActivities');
    }

    public function activities($id) {
        $warehouse = Warehouse::findOrFail($id);
        $data = Warehouse::getActivities([$id]);
        return view('warehouse.warehouses.warehouse_activities', compact(['data', 'warehouse']));
    }

    // Hàm phân trang, search cho datatable
	public function searchData(Request $request)
	{
		$warehouses = Warehouse::searchByFilter($request);

        return Datatables::of($warehouses)
            ->editColumn('updated_at', function ($warehouse) {
                return $warehouse->last_updated;
            })
            ->editColumn('created_by', function ($warehouse) {
                return $warehouse->employee->fullname;
            })
            ->editColumn('warehouse_group', function ($warehouse) {
                return $warehouse->warehouse_group ? $warehouse->warehouse_group->name : '';
            })
            ->editColumn('company', function ($warehouse) {
                return $warehouse->company ? $warehouse->company->name : '';
            })
            ->editColumn('stockers', function ($warehouse) {
                $stockers = [];
                foreach ($warehouse->stockers as $s) {
                    array_push($stockers, $s->fullname);
                }
                return join(', ', $stockers);
            })
            ->editColumn('status', function ($warehouse) {
                return getStatus($warehouse->status, Warehouse::STATUSES);
            })
            ->addColumn('action', function ($warehouse) {
                $result = '';
                $result = $result.'<a href="'.route('warehouse.edit', $warehouse->id).'" class="btn btn-mini btn-success" title="Sửa"><i class="fa fa-pencil"></i></a> ';
                $result = $result.'<a href="'.route('warehouse.delete', $warehouse->id).'" class="btn btn-mini btn-danger delete" title="Xóa"><i class="fa fa-trash"></i></a> ';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function store(Request $request) {
        $rule = [
            'name' => 'required|max:255|unique:warehouses',
            // 'type' => 'required|in:1,2,3',
            'address' => 'required|max:255',
            'code' => 'required|unique:warehouses|max:255',
            'stockers' => 'required|array|min:1',
            'stockers.*' => 'required|exists:employees,id',
            'num_houses' => 'required|min:1|max:999',
            'warehouse_group_id' => 'nullable|exists:warehouse_groups,id'
        ];

        $translate =
            [
                'name.required' => 'Bắt buộc phải nhập',
                'name.max' => 'Không được vượt quá 255 ký tự',
                'name.unique' => 'Đã tồn tại trên hệ thống',
                'address.required' => 'Bắt buộc phải nhập',
                'address.max' => 'Không được vượt quá 255 ký tự',
                'code.required' => 'Bắt buộc phải nhập',
                'code.unique' => 'Đã tồn tại trên hệ thống',
                'code.max' => 'Không được vượt quá 255 ký tự',
                'stockers.required' => 'Bắt buộc phải nhập',
                'stockers.array' => 'Không hợp lệ',
                'stockers.min' => 'Bắt buộc phải nhập',
                'num_houses.required' => 'Bắt buộc phải nhập',
                'num_houses.min' => 'Bắt buộc phải nhập',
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
            $warehouse = new Warehouse();
            $warehouse->code = $request->code;
            $warehouse->name = $request->name;
            $warehouse->type = 1;
            $warehouse->address = $request->address;
            $warehouse->warehouse_group_id = $request->warehouse_group_id;
            $warehouse->company_id = Auth::user()->info->company_id;
            $warehouse->description = $request->description;
            $warehouse->status = $request->status;

            $warehouse->save();

            $warehouse->stockers()->sync($request->stockers);

            $warehouse->createJoinSplitPosition();

            for ($i = 1; $i <= $request->num_houses; $i++) {
                $house = new House();
                $house->name = "Nhà ".$i;
                $house->code = "N".$i;
                $house->warehouse_id = $warehouse->id;
                $house->save();
            }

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
            'address' => 'required|max:255',
            'code' => 'required|max:255|unique:warehouses,code,'.$id,
            'stockers' => 'required|array|min:1',
            'stockers.*' => 'required|exists:employees,id',
            'num_houses' => 'nullable|min:1|max:999',
            'warehouse_group_id' => 'nullable|exists:warehouse_groups,id'
        ];

        $translate =
            [
                'name.required' => 'Bắt buộc phải nhập',
                'name.max' => 'Không được vượt quá 255 ký tự',
                'name.unique' => 'Đã tồn tại trên hệ thống',
                'address.required' => 'Bắt buộc phải nhập',
                'address.max' => 'Không được vượt quá 255 ký tự',
                'code.required' => 'Bắt buộc phải nhập',
                'code.unique' => 'Đã tồn tại trên hệ thống',
                'code.max' => 'Không được vượt quá 255 ký tự',
                'stockers.required' => 'Bắt buộc phải nhập',
                'stockers.array' => 'Không hợp lệ',
                'stockers.min' => 'Bắt buộc phải nhập',
                'num_houses.min' => 'Bắt buộc phải nhập',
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
            $stock = Stock::query()->where('warehouse_id', $id)->where('total_qty', '>', 0)->first();
            if ($stock) {
                return $this->responseErrors('Kho có tồn không thể khóa!');
            }
        }

        DB::beginTransaction();
        try {
            $warehouse = Warehouse::findOrFail($id);
            $warehouse->code = $request->code;
            $warehouse->name = $request->name;
            $warehouse->address = $request->address;
            $warehouse->warehouse_group_id = $request->warehouse_group_id;
            $warehouse->description = $request->description;
            $warehouse->updated_at = Carbon::now();
            $warehouse->status = $request->status;


            // Thời gian đầu mở để sửa
            // $warehouse->company_id = $request->company_id;
            $warehouse->save();

            $warehouse->stockers()->sync($request->stockers);

            // if (count($warehouse->houses) != 0 && $request->num_houses) {
            //     for ($i = 1; $i <= $request->num_houses; $i++) {
            //         $house = new House();
            //         $house->name = "Nhà ".$i;
            //         $house->code = "N".$i;
            //         $house->warehouse_id = $warehouse->id;
            //         $house->save();
            //     }
            // }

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
        $object = Warehouse::query()->find($id);
        DB::beginTransaction();
        try {
            $stock = Stock::query()->where('warehouse_id', $id)->where('total_qty', '>', 0)->first();
            if ($stock) {
                $message = array(
                    "message" => "Kho có tồn không thể khóa!",
                    "alert-type" => "warning"
                );
                return redirect()->back()->with($message);
            }
            $stock = Stock::query()->where('warehouse_id', $id)->first();
            if ($stock) {
                $object->status = 0;
                $object->save();
            } else {
                $object->status = 2;
                $object->save();
            }
            DB::commit();
        } catch (Exception $e) {
            dd($e);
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
