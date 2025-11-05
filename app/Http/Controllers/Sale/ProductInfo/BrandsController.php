<?php

namespace App\Http\Controllers\Sale\ProductInfo;

use App\Employee;
use App\Model\ProductInfo\PIBrand;
use App\ProductInfo;
use Illuminate\Http\Request;
use App\Model\Product\Brand;
use App\Product;
use Illuminate\Validation\Rule;
use Validator;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use Rap2hpoutre\FastExcel\FastExcel;
use PDF;
use \stdClass;
use Response;
use Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\ExcelImports\BrandsImport;
use App\Http\Controllers\Controller;

class BrandsController extends Controller
{
    public function index()
    {
        $brands = PIBrand::orderBy('position', 'asc');

        return view('sale.product_infos.brands.list', compact('brands'));
    }

    // Hàm phân trang, search cho datatable
    public function searchData(Request $request)
    {
        $brands = PIBrand::searchByFilter($request);

        return Datatables::of($brands)
            ->editColumn('updated_at', function ($brand) {
                return \Carbon\Carbon::parse($brand->updated_at)->format("d/m/Y");
            })
            ->editColumn('updated_by', function ($brand) {
                if($brand->employee){
                    return $brand->employee->fullname;
                } else {
                    return 'Admin';
                }
            })
            ->addColumn('action', function ($brand) {
                return '<a href="'. route('pi-brands.brandEdit', $brand->id) .'"title="Sửa thương hiệu" class="btn btn-mini btn-primary"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="'. route('pi-brands.brandDelete', $brand->id) .'"title="Xóa thương hiệu" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
            })
            ->addIndexColumn()
            ->make(true);
    }

    // Xuất Excel
    public function exportExcel() {
        return (new FastExcel(PIBrand::all()))->download('pi-brands.xlsx', function ($brand) {
            return [
                'ID' => $brand->id,
                'Tên nhóm' => $brand->name,
                'Vị trí' => $brand->position,
                'Trạng thái' => $brand->status == 0 ? 'Khóa' : 'Hoạt động',
                'Ngày tạo'=> \Carbon\Carbon::parse($brand->created_at)->format("d/m/Y"),
                'Người tạo'=> $brand->created_by ? $brand->employee->fullname : 'Admin'
            ];
        });
    }

    // Xuất CSV
    public function exportCSV() {
        return (new FastExcel(PIBrand::all()))->download('pi-brands.csv', function ($brand) {
            return [
                'ID' => $brand->id,
                'Tên nhóm' => $brand->name,
                'Vị trí' => $brand->position,
                'Trạng thái' => $brand->status == 0 ? 'Khóa' : 'Hoạt động',
                'Ngày tạo'=> \Carbon\Carbon::parse($brand->created_at)->format("d/m/Y"),
                'Người tạo'=> $brand->created_by ? $brand->employee->fullname : 'Admin'
            ];
        });
    }

    // Xuất PDF
    public function exportPDF() {
        $brands = PIBrand::all();
        $pdf = PDF::loadView('catalogs.brands.pdf', compact('brands'));
        return $pdf->download('pi-brands.pdf');
    }

    public function create()
    {
        return view('sale.product_infos.brands.create');
    }

    public function store(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => 'required|unique:pi_brands|max:255',
                'code' => 'required|unique:pi_brands|max:50|regex:/^[^\s]+$/',
                'company_id' => 'nullable|exists:companies,id',
                'sltStatus' => 'required',
            ],
            [
                'name.required' => 'Bắt buộc phải nhập',
                'name.unique' => 'Đã tồn tại trên hệ thống',
                'name.max' => 'Nhập tối đa 255 ký tự',
                'code.required' => 'Bắt buộc phải nhập',
                'code.unique' => 'Đã tồn tại trên hệ thống',
                'code.max' => 'Nhập tối đa 50 ký tự',
                'code.regex' => 'Không hợp lệ',
                'sltStatus.required' => 'Bắt buộc phải nhập',
            ]
        );

        if ($validate->fails()) {
            $message = array(
                "message" => "Tạo thương hiệu thất bại!",
                "alert-type" => "warning"
            );
            return back()
                ->withErrors($validate)
                ->with($message)
                ->withInput();
        }

        DB::beginTransaction();
        try {
            $brand = new PIBrand();
            $brand->name = $request->name;
            $brand->code = $request->code;
            $brand->position = $request->position;
            $brand->company_id = $request->company_id;
            $brand->status = $request->sltStatus;
            $brand->created_by = Auth::user()->id;
            $brand->save();

            $brand->updateProducts();

            DB::commit();

            $message = array(
                "message" => "Tạo thương hiệu thành công!",
                "alert-type" => "success"
            );
            return redirect()->route('pi-brands.brandList')->with($message);
        } catch (Exception $e) {
            DB::rollBack();
            $message = array(
                "message" => "Tạo thương hiệu thất bại!",
                "alert-type" => "error"
            );
            return redirect()->route('pi-brands.brandList')->with($message);
        }
    }

    public function edit($id)
    {
        $brand = PIBrand::findOrFail($id);

        return view('sale.product_infos.brands.edit', compact('brand'));
    }

    public function update(Request $request, $id)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => [
                    'required',
                    'max:255',
                    Rule::unique('pi_brands')->ignore($id),
                ],
                'code' => [
                    'required',
                    'max:50',
                    'regex:/^[^\s]+$/',
                    Rule::unique('pi_brands')->ignore($id),
                ],
                'sltStatus' => 'required',
            ],
            [
                'name.required' => 'Bắt buộc phải nhập',
                'name.unique' => 'Đã tồn tại trên hệ thống',
                'name.max' => 'Nhập tối đa 255 ký tự',
                'code.required' => 'Bắt buộc phải nhập',
                'code.unique' => 'Đã tồn tại trên hệ thống',
                'code.max' => 'Nhập tối đa 50 ký tự',
                'code.regex' => 'Không hợp lệ',
                'sltStatus.required' => 'Bắt buộc phải nhập',
            ]
        );

        if ($validate->fails()) {
            $message = array(
                "message" => "Sửa thông tin thương hiệu thất bại!",
                "alert-type" => "warning"
            );
            return back()
                ->withErrors($validate)
                ->with($message)
                ->withInput();
        }
        DB::beginTransaction();
        try {
            $brand = PIBrand::findOrFail($id);

            $brand->name = $request->name;
            $brand->code = $request->code;
            $brand->position = $request->position;
            $brand->company_id = $request->company_id;
            $brand->status = $request->sltStatus;
            $brand->updated_by = Auth::user()->id;
            $brand->save();

            if ($request->update_products == 'on') $brand->updateProducts();

            DB::commit();

            $message = array(
                "message" => "Cập nhật thông tin thương hiệu thành công!",
                "alert-type" => "success"
            );
            return redirect()->route('pi-brands.brandList')->with($message);

        } catch (Exception $e) {
            DB::rollBack();
            $message = array(
                "message" => "Sửa thương hiệu thất bại!",
                "alert-type" => "error"
            );
            return redirect()->route('pi-brands.brandList')->with($message);
        }
    }

    public function delete($id)
    {
        $brand = PIBrand::findOrFail($id);

        if ($brand->canDelete()) {
            $brand->delete();
            $message = array(
                "message" => "Xóa thương hiệu thành công!",
                "alert-type" => "success"
            );
        } else {
            $message = array(
                "message" => "Thương hiệu này đã được sử dụng!",
                "alert-type" => "warning"
            );
        }
        return redirect()->route('pi-brands.brandList')->with($message);
    }

    // Tạo nhanh thương hiệu
    public function fastStore(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => [
                    'required',
                    'max:255',
                    Rule::unique('pi_brands')
                ],
                'code' => [
                    'required',
                    'max:50',
                    'regex:/^[^\s]+$/',
                    Rule::unique('pi_brands')
                ],
                'company_id' => 'nullabe|exists:companies',
            ],
            [
                'name.required' => 'Bắt buộc phải nhập',
                'name.unique' => 'Đã tồn tại trên hệ thống',
                'name.max' => 'Nhập tối đa 255 ký tự',
                'code.required' => 'Bắt buộc phải nhập',
                'code.unique' => 'Đã tồn tại trên hệ thống',
                'code.max' => 'Nhập tối đa 50 ký tự',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo thương hiệu thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {

            $brand = new PIBrand();

            $brand->name = $request->name;
            $brand->code = $request->code;
            $brand->status = 1;
            $brand->created_by = Auth::user()->id;
            $brand->save();
            DB::commit();
            $json->success = true;
            $json->message = "Tạo thương hiệu thành công!";
            $json->data = $brand;

            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function getAll(Request $request)
    {
        $json = new stdClass();

        $brands = PIBrand::where('status', 1);

        if (!empty($request->product)) {
            $product = ProductInfo::find($request->product);
            if ($product) $brands = $brands->orWhere('id', $product->brand_id);
        }

        $brands = $brands->select(['id', 'name'])->get();

        $json->success = true;
        $json->data = $brands;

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
			$import = new BrandsImport;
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
}
