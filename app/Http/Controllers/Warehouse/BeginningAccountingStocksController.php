<?php

namespace App\Http\Controllers\Warehouse;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Employee;
use App\Model\Warehouse\BeginningStock;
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
use App\ExcelImports\BeginningAccountingStocksImport;
use App\Model\Common\Notification;;
use Illuminate\Support\Facades\Redis;
use Yajra\DataTables\DataTables;
use App\ExcelImports\BeginningStocksImport;
use App\Http\Traits\ResponseTrait;
use App\Jobs\BeginningAccountingStockMailJob;
use Maatwebsite\Excel\Facades\Excel;
use App\Jobs\BeginningStockMailJob;
use App\Model\Warehouse\AccountingWarehouse;
use App\Model\Warehouse\BeginningAccountingStock;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Product;

class BeginningAccountingStocksController extends Controller
{

    use ResponseTrait;

    public function create(Request $request) {
        $groupClassify = ProductGroupClassify::select(['scope_id', 'chapter_id', 'job_group_id', 'job_cluster_id', 'group_id'])->get();
        $scopes = Scope::where('status', 1)->select(['id', 'name'])->get();
        $chapters = Chapter::where('status', 1)->select(['id', 'name', 'scope_id'])->get();
        $job_groups = JobGroup::where('status', 1)->select(['id', 'name', 'chapter_id'])->get();
        $clusters = JobCluster::where('status', 1)->select(['id', 'name', 'group_id'])->get();
        $models = ProductModel::where('status', 1)->select(['id', 'name'])->orderBy('name', 'desc')->get();
        $brands = Brand::where('status', 1)->select(['id', 'name'])->orderBy('created_at', 'desc')->get();
        $manufactures = Manufacture::where('status', 1)->select(['id', 'name'])->orderBy('created_at', 'desc')->get();
        $origins = Origin::where('status', 1)->select(['id', 'name'])->orderBy('created_at', 'desc')->get();
        $groups = Group::where('status', 1)->select(['id', 'name'])->orderBy('created_at', 'desc')->get();
        $barcodes = Barcode::where('status', 1)->select(['id', 'name', 'manufacture_id'])->get();
        return view('warehouse.beginning_accounting_stocks.create', compact(['brands', 'manufactures', 'origins', 'groups',
            'groupClassify', 'models', 'scopes', 'chapters', 'job_groups', 'clusters', 'barcodes']));
    }

    public function index() {
        $created_by = BeginningAccountingStock::leftJoin('employees', 'employees.id', '=', 'beginning_accounting_stocks.created_by')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        $accounting_warehouse = AccountingWarehouse::getByCompany();
        return view('warehouse.beginning_accounting_stocks.index', compact(['created_by', 'accounting_warehouse']));
    }

    public static function edit($id) {
        $object = BeginningAccountingStock::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $data = BeginningAccountingStock::getDataForEdit($id);
        return view('warehouse.beginning_accounting_stocks.edit', compact(['object', 'data']));
    }

    // Hàm phân trang, search cho datatable
	public function searchData(Request $request)
	{
		$objects = BeginningAccountingStock::searchByFilter($request);

        return Datatables::of($objects)
            ->addColumn('product_name', function ($object) {
                return $object->product ? $object->product->name : '';
            })
            ->addColumn('product_code', function ($object) {
                return $object->product ? $object->product->code : '';
            })
            ->editColumn('accounting_warehouse', function ($object) {
                return $object->accounting_warehouse ? ($object->accounting_warehouse->code .' - '.$object->accounting_warehouse->name) : '';
            })
            ->editColumn('unit', function ($object) {
                return $object->unit ? $object->unit->name : '';
            })
            ->editColumn('total_price', function ($object) {
                return formatCurrency($object->total_price);
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create ? $object->employee_create->fullname : '';
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) {
                    $result = $result.' <a href="'.route('beginningAccountingStock.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                    $result = $result.' <a href="'.route('beginningAccountingStock.delete', $object->id).'" class="dropdown-item delete" title="Xóa"><i class="fa fa-angle-right"></i> Xóa</a>';
                }
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function store(Request $request) {
        $rule = [
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.unit_id' => 'required|exists:units,id',
            'products.*.acc_warehouses' => 'required|array',
            'products.*.acc_warehouses.*.total_price' => 'required|numeric|min:0|max:999999999999',
            'products.*.acc_warehouses.*.qty' => 'required|numeric|min:0|max:999999999|not_in:0',
            'products.*.acc_warehouses.*.accounting_warehouse_id' => 'required|exists:accounting_warehouses,id',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Thêm thất bại!', $validate->errors());
        }

        // check hàng đã được khai báo tồn kho hay chưa
        list($status, $pro) = $this->checkDeclareCreate($request->products);
        if (!$status) {
            return $this->responseErrors('Hàng '. $pro->code .' đã được thêm tồn kho!');
        }

        DB::beginTransaction();
        try {
            foreach($request->products as $product) {
                foreach ($product['acc_warehouses'] as $acc) {
                    /** @var AccountingWarehouse $acc_warehouse */
                    $acc_warehouse = AccountingWarehouse::query()->find($acc['accounting_warehouse_id']);

                    if ($acc_warehouse->checkActive($product['product_id'])) {
                        return $this->responseErrors("Hàng hóa ".$product['product_name']." của kho ". $acc_warehouse->code ." đã có giao dịch, không thể nhập tồn đầu!");
                    }

                    $object = new BeginningAccountingStock();
                    $object->accounting_warehouse_id = $acc['accounting_warehouse_id'];
                    $object->product_id = $product['product_id'];
                    $pro = Product::query()->with(['model'])->find($object->product_id);

                    $object->product_code = $pro->code;
                    $object->product_name = $pro->name;
                    $object->model_name = $pro->model->name;
                    $object->unit_id = $product['unit_id'];
                    $object->qty = $acc['qty'];
                    $object->total_price = $acc['total_price'];

                    $product_unit = ProductUnit::where('product_id', $object->product_id)
                        ->where('unit_id', $object->unit_id)
                        ->firstOrFail();
                    $object->unit_coefficient = $product_unit->unit_coefficient;
                    $object->import_qty = $object->qty * $object->unit_coefficient;
                    $object->import_price = $object->total_price / $object->import_qty;

                    $object->save();

                    $object->updateWarehouse();
                }
            }


            DB::commit();
            return $this->responseSuccess('Thêm thành công!');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function update(Request $request, $id) {
        $object = BeginningAccountingStock::findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Hàng hóa đã có giao dịch, không thể cập nhật tồn đầu!');
        }
        list($status, $result) = $this->checkDeclareUpdate($id, $object->product_id, $object->accounting_warehouse_id, $object->unit_id);
        if (!$status) {
            return $this->responseErrors('Hàng '. $result['pro']->code .' đã được thêm tồn kho! Kho :'. $result['acc_warehouse']->code);
        }

        $rule = [
            'unit_id' => 'required|exists:units,id',
            'total_price' => 'required|numeric|min:0|max:999999999999',
            'qty' => 'required|numeric|min:0|max:999999999|not_in:0',
        ];


        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Cập nhật thất bại!', $validate->errors());
        }

        DB::beginTransaction();
        try {
            /** @var BeginningAccountingStock $object */
            $object->unit_id = $request->unit_id;
            $object->qty = $request->qty;
            $change_value = $request->total_price - $object->total_price;
            $object->total_price = $request->total_price;

            $product_unit = ProductUnit::where('product_id', $object->product_id)
                ->where('unit_id', $object->unit_id)
                ->firstOrFail();
            $object->unit_coefficient = $product_unit->unit_coefficient;

            $change_qty = $object->qty * $object->unit_coefficient - $object->import_qty;
            $object->import_qty = $object->qty * $object->unit_coefficient;
            $object->import_price = $object->total_price / $object->import_qty;

            $object->save();

            $object->reCalculateWarehouse($change_qty, $change_value);

            DB::commit();
            return $this->responseSuccess('Cập nhật thành công');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function delete(Request $request, $id) {
        /** @var BeginningAccountingStock $object */
        $object = BeginningAccountingStock::findOrFail($id);
        if (!$object->canEdit()) {
            $message = array(
                "message" => "Hàng hóa đã có giao dịch, không thể xóa tồn đầu!",
                "alert-type" => "warning"
            );
            return redirect()->back()->with($message);
        }

        DB::beginTransaction();
        try {
            $object->removeFromWarehouse();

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

    public function importExcel(Request $request) {
		$validate = Validator::make(
			$request->all(),
			[
                'file' => 'required|file|mimes:xlsx,xls',
			],
			[
				'file.required' => 'Không được để trống',
				'file.file' => 'Không hợp lệ',
				'file.mimes' => 'Không hợp lệ',
			]
		);

        $json = new stdClass();

        if ($validate->fails()) {
            return $this->responseErrors('Import thất bại!', $validate->errors());
        }
        DB::beginTransaction();
        try {
			$import = new BeginningAccountingStocksImport($request->file('file'));
			Excel::import($import, $request->file('file'));

            if ($import->isError()) {
                $json->success = false;
                $json->error_details = $import->getInvalidRows();
                $json->message = "Import thất bại!";
                return Response::json($json);
            }

            DB::commit();
            return $this->responseSuccess("Import thành công ".$import->getImportCount()." bản ghi");
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors('Đã có lỗi xảy ra!');
        }
    }

    public function exportExcel(Request $request) {
        $count = BeginningAccountingStock::searchByFilter($request)->count();
        if ($count < 300) {
            return (new FastExcel(BeginningAccountingStock::searchByFilter($request)->get()))->download('Khai_bao_ton_dau_ke_toan.xlsx', function ($obj) {
                return [
                    'Tên hàng' => $obj->product->name,
                    'Mã hàng' => $obj->product->code,
                    'Kho' => $obj->accounting_warehouse->name,
                    'ĐVT' => $obj->unit->name,
                    'Số lượng' => formatCurrency($obj->qty),
                    'Giá trị' => formatCurrency($obj->total_price),
                    'Người nhập' => $obj->employee_create->fullname,
                    'Ngày nhập' => Carbon::parse($obj->created_at)->format('d/m/Y'),
                ];
            });
        } else {
            BeginningAccountingStockMailJob::dispatch(Auth::user()->email, $request);
            $message = array(
                "message" => "Danh sách sẽ được gửi về mail sau ít phút!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        }
    }

    public function checkDeclareCreate($products)
    {
        $result = null;
        $status = true;
        foreach ($products as $product) {
            foreach ($product['acc_warehouses'] as $acc) {
                $exist = BeginningAccountingStock::query()->where('product_id', $product['product_id'])
                ->where('unit_id', $product['unit_id'])
                ->where('accounting_warehouse_id', $acc['accounting_warehouse_id'])
                ->first();
                if ($exist) {
                    $status = false;
                    $pro = Product::query()->find($product['product_id']);
                    $result = $pro;
                    break;
                }
            }
        }

        return [$status, $result];
    }

    public function checkDeclareUpdate($ignore_id, $product_id, $accounting_warehouse_id, $unit_id)
    {
        $result = [];
        $pro = Product::query()->find($product_id);
        $accounting_warehouse = AccountingWarehouse::query()->find($accounting_warehouse_id);
        $status = true;
        $exist = BeginningAccountingStock::query()
        ->where('id', '!=', $ignore_id)
        ->where('product_id', $product_id)
        ->where('unit_id', $unit_id)
        ->where('accounting_warehouse_id', $accounting_warehouse_id)
        ->first();
        if ($exist) {
            $status = false;
            $result['pro'] = $pro;
            $result['acc_warehouse'] = $accounting_warehouse;
        }
        return [$status, $result];
    }




}
