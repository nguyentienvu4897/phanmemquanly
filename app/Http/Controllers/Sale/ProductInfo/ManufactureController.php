<?php

namespace App\Http\Controllers\Sale\ProductInfo;

use App\Model\Product\Manufacture;
use App\Model\ProductInfo\PIManufacture;
use App\Product;
use Illuminate\Http\Request;
use Validator;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use Rap2hpoutre\FastExcel\FastExcel;
use PDF;
use \stdClass;
use Response;
use Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\ExcelImports\ManufacturesImport;
use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Company;
use App\Model\Product\ManufactureConfigEmployee;
use App\Model\Product\ManufactureKpiOrder;
use App\Model\Product\ManufactureKpiSale;

class ManufactureController extends Controller
{

    use ResponseTrait;

//    Gọi form tạo hãng sản xuất
    public function create()
    {
        return view('sale.product_infos.manufactures.create');
    }

//Lấy danh sách Hang sx
    public function index()
    {
        $manufacs = PIManufacture::orderBy('created_at', 'DESC')->paginate(20);
        return view('sale.product_infos.manufactures.list', compact('manufacs'));
    }

    // Hàm phân trang, search cho datatable
    public function searchData(Request $request)
    {
        $manufactures = PIManufacture::searchByFilter($request);

        return Datatables::of($manufactures)
            ->editColumn('updated_at', function ($manufacture) {
                return \Carbon\Carbon::parse($manufacture->updated_at)->format("d/m/Y");
            })
            ->editColumn('updated_by', function ($manufacture) {
                return $manufacture->employee_update ? $manufacture->employee_update->fullname : '';
            })
            ->addColumn('action', function ($manufacture) {
                return '<a href="'. route('pi-manufactures.edit', $manufacture->id) .'"title="Sửa hãng sản xuất" class="btn btn-mini btn-primary"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="'. route('pi-manufactures.delete', $manufacture->id) .'"title="Xóa hãng sản xuất" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
            })
            ->rawColumns(['action', 'config'])
            ->addIndexColumn()
            ->make(true);
    }

    // Xuất Excel
    public function exportExcel() {
        $manufactures = PIManufacture::query()->with(['buyer', 'deputy'])->get();
        return (new FastExcel($manufactures))->download('pi-manufactures.xlsx', function ($manufacture) {
            return [
                'ID' => $manufacture->id,
                'Tên hãng sản xuất' => $manufacture->name,
                'Mã' => $manufacture->code,
                'Người mua' => $manufacture->buyer ? $manufacture->buyer->info->fullname : '',
                'Đại diện hãng'=> $manufacture->deputy ? $manufacture->deputy->info->fullname : '',
            ];
        });
    }

    // Xuất CSV
    public function exportCSV() {
        $manufactures = PIManufacture::query()->with(['buyer', 'deputy'])->get();
        return (new FastExcel($manufactures))->download('pi-manufactures.csv', function ($manufacture) {
            return [
                'ID' => $manufacture->id,
                'Tên hãng sản xuất' => $manufacture->name,
                'Mã' => $manufacture->code,
                'Người mua' => $manufacture->buyer ? $manufacture->buyer->info->fullname : '',
                'Đại diện hãng'=> $manufacture->deputy ? $manufacture->deputy->info->fullname : '',
            ];
        });
    }

    // Xuất PDF
    public function exportPDF() {
        $manufactures = PIManufacture::query()->with(['buyer', 'deputy'])->get();
        $pdf = PDF::loadView('catalogs.manufactures.pdf', compact('manufactures'));
        return $pdf->download('pi-manufactures.pdf');
    }

// Hàm tạo mới Hang sx
    public function store(Request $request)
    {

        $validate = Validator::make(
            $request->all(),
            [
                'name' => 'required|unique:pi_manufactures|max:255',
                'code' => 'required|unique:pi_manufactures|max:255',
                // 'buyer_id' => 'required|exists:employees,id',
                // 'deputy_id' => 'required|exists:employees,id',
                'status' => 'required',
                'costs' => 'nullable|array|min:0',
                'costs.*.cost_id' => 'required|exists:costs,id',
                'costs.*.value' => 'required|numeric|min:0|not_in:0',
                // 'kpi_orders' => 'nullable|array|min:0',
                // 'kpi_orders.*.method' => 'required',
            ],
            [
                'name.required' => 'Tên Hãng sản xuất bắt buộc phải nhập',
                'name.unique' => 'Tên Hãng sản xuất đã tồn tại trên hệ thống',
                'name.max' => 'Tên Hãng sản xuất chỉ nhập tối đa 255 ký tự',
                'code.required' => 'Bắt buộc phải nhập',
                'code.unique' => 'Đã tồn tại trên hệ thống',
                'code.max' => 'Nhập tối đa 255 ký tự',
                'status.required' => 'Trạng thái bắt buộc phải nhập',
            ]
        );

        if ($validate->fails()) return errorResponse("", $validate->errors());

        $manufac = new PIManufacture();
        $manufac->name = $request->name;
        $manufac->code = $request->code;
        // $manufac->buyer_id = $request->buyer_id;
        // $manufac->deputy_id = $request->deputy_id;
        // $manufac->represent_id = $request->represent_id;
        $manufac->position = $request->position;
        $manufac->status = $request->status;
        $manufac->has_vat = $request->has_vat == 'true';
        $manufac->created_by = Auth::user()->id;
        // $manufac->since_delivery_time = $request->since_delivery_time;
        // $manufac->since_approved_time = $request->since_approved_time;
        // $manufac->since_PO_time = $request->since_PO_time;
        // $manufac->since_PI_time = $request->since_PI_time;
        $manufac->save();

        $manufac->syncCosts($request->costs);
        // $manufac->syncKpiOrders($request->kpi_orders);

        return successResponse();
    }

//    Hàm gọi form sửa Hang sx
    public function edit($id)
    {
        $object = PIManufacture::getDataForEdit($id);

        return view('sale.product_infos.manufactures.edit', compact('object'));
    }

//    Hàm Update sửa Hãng sx
    public function update(Request $request, $id)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => [
                    'required',
                    'max:255',
                    Rule::unique('pi_manufactures')->ignore($id),
                ],
                'code' => [
                    'required',
                    'max:255',
                    Rule::unique('pi_manufactures')->ignore($id),
                ],
                // 'buyer_id' => 'required|exists:employees,id',
                // 'deputy_id' => 'required|exists:employees,id',
                'status' => 'required',
                'costs' => 'nullable|array|min:0',
                'costs.*.cost_id' => 'required|exists:costs,id',
                'costs.*.value' => 'required|numeric|min:0|not_in:0',
                // 'kpi_orders' => 'nullable|array|min:0',
                // 'kpi_orders.*.method' => 'required',
                'company_coefficients' => 'nullable|array',
                'company_coefficients.*.company_id' => 'required|distinct|exists:companies,id',
                'company_coefficients.*.coefficient' => 'required|numeric|min:0|not_in:0|max:999999',
            ],
            [
                'name.required' => 'Tên xuất xứ bắt buộc phải nhập',
                'name.unique' => 'Tên xuất xứ đã tồn tại trên hệ thống',
                'name.max' => 'Tên xuất xứ chỉ nhập tối đa 255 ký tự',
                'code.required' => 'Bắt buộc phải nhập',
                'code.unique' => 'Đã tồn tại trên hệ thống',
                'code.max' => 'Nhập tối đa 255 ký tự',
                'status.required' => 'Trạng thái bắt buộc phải nhập',
            ]
        );

        if ($validate->fails()) return errorResponse("", $validate->errors());

        DB::beginTransaction();
        try {
            $manufac = PIManufacture::findOrFail($id);

            $manufac->name = $request->name;
            $manufac->code = $request->code;
            // $manufac->buyer_id = $request->buyer_id;
            // $manufac->deputy_id = $request->deputy_id;
            // $manufac->represent_id = $request->represent_id;
            $manufac->position = $request->position;
            $manufac->has_vat = $request->has_vat == 'true';
            $manufac->status = $request->status;
            $manufac->updated_by = Auth::user()->id;
            // $manufac->since_delivery_time = $request->since_delivery_time;
            // $manufac->since_approved_time = $request->since_approved_time;
            // $manufac->since_PO_time = $request->since_PO_time;
            // $manufac->since_PI_time = $request->since_PI_time;
            $manufac->save();

            $manufac->syncCosts($request->costs);
            // $manufac->syncKpiOrders($request->kpi_orders);

//            $products = Product::where('status', 1)->where('manufacture_id', $manufac->id)->get();
//            foreach($products as $p) {
//                $p->syncCompanyCoefficients($request->company_coefficients);
//            }

            DB::commit();
            return successResponse();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

//    Hàm xóa Hãng sản xuất
    public function delete($id)
    {
        $manufac = PIManufacture::findOrFail($id);

        if ($manufac->canDelete()) {
            $manufac->delete();
            $message = array(
                "message" => "Xóa Hãng sản xuất thành công!",
                "alert-type" => "success"
            );
        } else {
            $message = array(
                "message" => "Hãng sản xuất này đã được sử dụng!",
                "alert-type" => "warning"
            );
        }
        return redirect()->route('pi-manufactures.index')->with($message);
    }

    // Tạo nhanh hãng sản xuất
    public function fastStore(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => [
                    'required',
                    'max:255',
                    Rule::unique('pi_manufactures')
                ],
                'code' => 'required|unique:pi_manufactures|max:255',
            ],
            [
                'name.required' => 'Tên hãng sản xuất bắt buộc phải nhập',
                'name.unique' => 'Tên hãng sản xuất đã tồn tại trên hệ thống',
                'name.max' => 'Tên hãng sản xuất chỉ nhập tối đa 255 ký tự',
                'code.required' => 'Bắt buộc phải nhập',
                'code.unique' => 'Đã tồn tại trên hệ thống',
                'code.max' => 'Nhập tối đa 255 ký tự',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo hãng sản xuất thất bại!";
            return Response::json($json);
        }

        $manufacture = new PIManufacture();

        $manufacture->name = $request->name;
        $manufacture->code = $request->code;
        $manufacture->position = 1;
        $manufacture->status = 1;
        $manufacture->save();

        $json->success = true;
        $json->message = "Tạo hãng sản xuất thành công!";
        $json->data = $manufacture;

        return Response::json($json);
    }

    public function getAll(Request $request)
    {
        $json = new stdClass();

        $manufactures = PIManufacture::where('status', 1);

        if (!empty($request->product)) {
            $product = Product::find($request->product);
            if ($product) $manufactures = $manufactures->orWhere('id', $product->manufacture_id);
        }

        $manufactures = $manufactures->select(['id', 'name'])->get();

        $json->success = true;
        $json->data = $manufactures;

        return Response::json($json);
    }

    // Import Excel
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
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Import thất bại!";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
            $import = new ManufacturesImport;
            Excel::import($import, $request->file('file'));

            DB::commit();

            $json->success = true;
            $json->details = [
                'import' => $import->getImportCount(),
                'skip' => $import->getSkipCount(),
            ];
            $json->message = "Import thành công!";
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            $json->success = false;
            $json->message = "Đã có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    public function getBuyer(Request $request, $id)
    {
        $json = new stdClass();

        $object = Manufacture::where('id', $id)
            ->with([
                'buyer' => withInfo()
            ])
            ->first();

        $json->success = true;
        $json->data = $object->buyer ?: [];

        return Response::json($json);
    }

    public function getDeputy(Request $request, $id)
    {
        $json = new stdClass();
        $company_id = $request->company_id;
        if (!$company_id) {
            $company_id = auth()->user()->info->company_id;
        }
        $object = ManufactureConfigEmployee::query()
            ->with([
                'deputy' => withInfo()
            ])
            ->where('manufacture_id', $id)
            ->where('company_id', $company_id)
            ->first();

        $json->success = true;
        $json->data = $object->deputy ?? [];

        return Response::json($json);
    }

    public function kpiOrder($id)
    {
        return view('catalogs.manufactures.kpi_order', compact('id'));
    }

    public function kpiOrderSearchData(Request $request, $id)
    {
        $query = ManufactureKpiOrder::query()->where('manufacture_id', $id);

        if ($request->company_id) {
            $query->where('company_id', $request->company_id);
        }
        $kpi_orders = $query->get()->groupBy('company_id');

        $company_query = Company::query()->where('status', 1);
        if ($request->company_id) {
            $company_query->where('id', $request->company_id);
        }
        $companies = $company_query->get();

        foreach ($companies as $key => $company) {
            $companies[$key]->kpi_orders = $kpi_orders[$company->id] ?? [];
        }

        return $this->responseSuccess($companies);
    }

    public function kpiOrderUpdate(Request $request, $id)
    {
        ManufactureKpiOrder::query()->where('manufacture_id', $id)->where('company_id', $request->company_id)->delete();
        foreach ($request->kpi_orders as $kpi_order) {
            $item = new ManufactureKpiOrder();
            $item->manufacture_id = $id;
            $item->company_id = $request->company_id;
            $item->method = $kpi_order['method'] ?? 0;
            $item->date_contract = $kpi_order['date_contract'] ?? 0;
            $item->date_delivery_inland = $kpi_order['date_delivery_inland'] ?? 0;
            $item->date_delivery_foreign = $kpi_order['date_delivery_foreign'] ?? 0;
            $item->date_expected_port = $kpi_order['date_expected_port'] ?? 0;
            $item->date_expected_time = $kpi_order['date_expected_time'] ?? 0;
            $item->save();
        }
        return $this->responseSuccess('Cập nhật thành công!');
    }

    public function kpiSale($id)
    {
        return view('catalogs.manufactures.kpi_sale', compact('id'));
    }

    public function kpiSaleSearchData(Request $request, $id)
    {
        $query = ManufactureKpiSale::query()->where('manufacture_id', $id);

        if ($request->company_id) {
            $query->where('company_id', $request->company_id);
        }
        $kpi_sales = $query->get()->groupBy('company_id')->toArray();

        $company_query = Company::query()->where('status', 1);
        if ($request->company_id) {
            $company_query->where('id', $request->company_id);
        }
        $companies = $company_query->get();
        $result = [];
        foreach ($companies as $company) {
            $kpi_sale = $kpi_sales[$company->id][0] ?? [];
            $kpi_sale['company_name'] = $company->name;
            $kpi_sale['company_id'] = $company->id;
            $result[] = $kpi_sale;
        }
        return $this->responseSuccess($result);
    }

    public function kpiSaleUpdate(Request $request, $id)
    {
        ManufactureKpiSale::query()->where('manufacture_id', $id)->where('company_id', $request->company_id)->delete();
        $item = new ManufactureKpiSale();
        $item->manufacture_id = $id;
        $item->company_id = $request['company_id'];
        $item->since_delivery_time = $request['since_delivery_time'] ?? 0;
        $item->since_approved_time = $request['since_approved_time'] ?? 0;
        $item->since_PO_time = $request['since_PO_time'] ?? 0;
        $item->since_PI_time = $request['since_PI_time'] ?? 0;
        $item->save();
        return $this->responseSuccess('Cập nhật thành công!');
    }

    public function configEmployee($id)
    {
        return view('catalogs.manufactures.config_employee', compact('id'));
    }

    public function configEmployeeSearchData(Request $request, $id)
    {
        $query = ManufactureConfigEmployee::query()->where('manufacture_id', $id);

        if ($request->company_id) {
            $query->where('company_id', $request->company_id);
        }
        $configs = $query->get()->groupBy('company_id')->toArray();

        $company_query = Company::query()->where('status', 1);
        if ($request->company_id) {
            $company_query->where('id', $request->company_id);
        }
        $companies = $company_query->get();
        $result = [];
        foreach ($companies as $company) {
            $config = $configs[$company->id][0] ?? [];
            $config['company_name'] = $company->name;
            $config['company_id'] = $company->id;
            $result[] = $config;
        }
        return $this->responseSuccess($result);
    }

    public function configEmployeeUpdate(Request $request, $id)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'company_id' => 'required',
                // 'buyer_id' => 'required',
                'deputy_id' => 'required',
                'represent_id' => 'required',
            ]
        );

        if ($validate->fails()) {
            return $this->responseErrors('Cập nhật thất bại!',$validate->errors());
        }

        ManufactureConfigEmployee::query()->where('manufacture_id', $id)->where('company_id', $request->company_id)->delete();
        $item = new ManufactureConfigEmployee();
        $item->manufacture_id = $id;
        $item->company_id = $request['company_id'];
        // $item->buyer_id = $request['buyer_id'] ?? 0;
        $item->deputy_id = $request['deputy_id'] ?? 0;
        $item->represent_id = $request['represent_id'] ?? 0;
        $item->save();
        return $this->responseSuccess('Cập nhật thành công!');
    }


}
