<?php

namespace App\Http\Controllers\Sale\ProductInfo;

use App\Model\ProductInfo\PIUnit;
use App\Product;
use App\Model\Product\Unit;
use Illuminate\Http\Request;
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
use App\ExcelImports\UnitsImport;
use App\Http\Controllers\Controller;

class UnitsController extends Controller
{
//    Gọi form tạo Đơn vị
    public function create()
    {
        return view('sale.product_infos.units.create');
    }

//Lấy danh sách Đơn vị
    public function index()
    {
        $units = PIUnit::all();
        return view('sale.product_infos.units.list', compact('units'));
    }

    // Hàm phân trang, search cho datatable
    public function searchData(Request $request)
    {
        $units = PIUnit::select([
            'id',
            'name',
            'english_name',
            'position',
            'status',
            'updated_at',
            'created_at',
            'created_by',
            'updated_by',
            'can_be_base'
        ])->with(['employee_create', 'employee_update']);

        if ($request->can_be_base === '0' || !empty($request->can_be_base)) {
            $units = $units->where('can_be_base', $request->can_be_base);
        }

        if ($request->status === '0' || !empty($request->status)) {
            $units = $units->where('status', $request->status);
        }

        if (empty($request->get('order'))) {
            $units = $units->orderBy('created_at', 'DESC');
        }

        return Datatables::of($units)
            ->editColumn('can_be_base', function ($unit) {
                return $unit->can_be_base ? 'Có' : 'Không';
            })
            ->editColumn('updated_at', function ($unit) {
                return \Carbon\Carbon::parse($unit->updated_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($unit) {
                if($unit->employee){
                    return $unit->employee->fullname;
                }
            })
            ->addColumn('action', function ($unit) {
                return '<a href="'. route('pi-units.unitEdit', $unit->id) .'"title="Sửa Đơn vị" class="btn btn-mini btn-primary"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="'. route('pi-units.unitDelete', $unit->id) .'"title="Xóa Đơn vị" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
            })
            ->addIndexColumn()
            ->make(true);
    }

    // Xuất Excel
    public function exportExcel() {
        return (new FastExcel(Unit::all()))->download('pi-units.xlsx', function ($unit) {
            return [
                'ID' => $unit->id,
                'Tên nhóm' => $unit->name,
                'Vị trí' => $unit->position,
                'Trạng thái' => $unit->status == 0 ? 'Khóa' : 'Hoạt động',
                'Ngày tạo'=> \Carbon\Carbon::parse($unit->created_at)->format("d/m/Y"),
                'Người tạo'=> $unit->created_by ? $unit->employee->fullname : 'Admin'
            ];
        });
    }

    // Xuất CSV
    public function exportCSV() {
        return (new FastExcel(Unit::all()))->download('pi-units.csv', function ($unit) {
            return [
                'ID' => $unit->id,
                'Tên nhóm' => $unit->name,
                'Vị trí' => $unit->position,
                'Trạng thái' => $unit->status == 0 ? 'Khóa' : 'Hoạt động',
                'Ngày tạo'=> \Carbon\Carbon::parse($unit->created_at)->format("d/m/Y"),
                'Người tạo'=> $unit->created_by ? $unit->employee->fullname : 'Admin'
            ];
        });
    }

    // Xuất PDF
    public function exportPDF() {
        $units = Unit::all();
        $pdf = PDF::loadView('catalogs.units.pdf', compact('units'));
        return $pdf->download('pi-units.pdf');
    }

// Hàm tạo mới Đơn vị hàng hóa.
    public function store(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => 'required|unique:pi_units|max:255',
                'english_name' => 'nullable|max:255',
                'sltStatus' => 'required',
            ],
            [
                'name.required' => 'Tên Đơn vị bắt buộc phải nhập',
                'name.unique' => 'Tên Đơn vị đã tồn tại trên hệ thống',
                'name.max' => 'Tên Đơn vị chỉ nhập tối đa 255 ký tự',
                'english_name.max' => 'Nhập tối đa 255 ký tự',
                'english_name.unique' => 'Đã tồn tại trên hệ thống',
                'sltStatus.required' => 'Trạng thái bắt buộc phải nhập',
            ]
        );

        if ($validate->fails()) {
            $message = array(
                "message" => "Tạo Đơn vị hàng hóa thất bại!",
                "alert-type" => "warning"
            );
            return back()
                ->withErrors($validate)
                ->with($message)
                ->withInput();
        }

        $unit = new PIUnit();
        $unit->name = $request->name;
        $unit->english_name = $request->english_name;
        $unit->position = $request->position;
        $unit->status = $request->sltStatus;
        $unit->can_be_base = $request->can_be_base == 'on' ? true : false;
        $unit->created_by = Auth::user()->id;
        $unit->save();
        $message = array(
            "message" => "Tạo Đơn vị hàng hóa thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('pi-units.unitIndex')->with($message);
    }

//    Hàm gọi form sửa Đơn vị hàng hóa
    public function edit($id)
    {
        $unit = PIUnit::FindOrFail($id);
        return view('sale.product_infos.units.edit', compact('unit'));
    }

//    Hàm Update sửa Đơn vị hàng hóa
    public function update(Request $request, $id)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => [
                    'required',
                    'max:255',
                    Rule::unique('pi_units')->ignore($id),
                ],
                'english_name' => 'nullable|max:255',
                'sltStatus' => 'required',
            ],
            [
                'name.required' => 'Tên Đơn vị bắt buộc phải nhập',
                'name.unique' => 'Tên Đơn vị đã tồn tại trên hệ thống',
                'name.max' => 'Tên Đơn vị chỉ nhập tối đa 255 ký tự',
                'english_name.max' => 'Nhập tối đa 255 ký tự',
                'english_name.unique' => 'Đã tồn tại trên hệ thống',
                'sltStatus.required' => 'Trạng thái bắt buộc phải nhập',
            ]
        );
//        Nếu có lỗi giàng buộc dữ liệu xảy ra thì trả về 1 mảng báo lỗi và quay lại trang sửa
        if ($validate->fails()) {
            $message = array(
                "message" => "Sửa Đơn vị hàng hóa thất bại!",
                "alert-type" => "warning"
            );
            return back()
                ->withErrors($validate)
                ->with($message)
                ->withInput();
        }
//        Nếu không có lỗi, tiến hành sửa các thông tin Đơn vị
        $unit = PIUnit::FindOrFail($id);
        $unit->name = $request->name;
        $unit->english_name = $request->english_name;
        $unit->position = $request->position;
        $unit->status = $request->sltStatus;
        $unit->can_be_base = $request->can_be_base == 'on' ? true : false;
        $unit->updated_by = Auth::user()->id;
        $unit->save();
        $message = array(
            "message" => "Cập nhật Đơn vị hàng hóa thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('pi-units.unitIndex')->with($message);
    }

//    Hàm xóa Đơn vị sản phẩm
    public function delete($id)
    {
        $unit = PIUnit::findOrFail($id);

        if ($unit->canDelete()) {
            $unit->delete();

            $message = array(
                "message" => "Xóa Đơn vị hàng hóa thành công!",
                "alert-type" => "success"
            );
        } else {
            $message = array(
                "message" => "Đơn vị này đã được sử dụng!",
                "alert-type" => "warning"
            );
        }

        return redirect()->route('pi-units.unitIndex')->with($message);
    }

    // Tạo nhanh đơn vị
    public function fastStore(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => [
                    'required',
                    'max:255',
                    Rule::unique('pi_units')
                ],
                'english_name' => 'nullable|unique:units|max:255',
            ],
            [
                'name.required' => 'Tên đơn vị bắt buộc phải nhập',
                'name.unique' => 'Tên đơn vị đã tồn tại trên hệ thống',
                'name.max' => 'Tên đơn vị chỉ nhập tối đa 255 ký tự',
                'english_name.max' => 'Nhập tối đa 255 ký tự',
                'english_name.unique' => 'Đã tồn tại trên hệ thống',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo đơn vị thất bại!";
            return Response::json($json);
        }

        $unit = new PIUnit();

        $unit->name = $request->name;
        $unit->english_name = $request->english_name;
        $unit->position = 1;
        $unit->status = 1;
        $unit->created_by = Auth::user()->id;
        $unit->save();

        $json->success = true;
        $json->message = "Tạo đơn vị thành công!";
        $json->data = $unit;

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
			$import = new UnitsImport;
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

    public function updateEnglishName(Request $request, $id) {
        $validate = Validator::make(
			$request->all(),
			[
				'english_name' => 'required|max:255',
			],
			[
				'english_name.required' => 'Bắt buộc phải nhập',
			]
		);

		$json = new stdClass();

		if ($validate->fails()) {
			$json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $unit = Unit::findOrFail($id);
            $unit->english_name = $request->english_name;
            $unit->save();

            DB::commit();
            $json->success = true;
            $json->message = "Sửa thành công";
            $json->data = $unit;
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
            $json->success = false;
            $json->message = "Đã có lỗi xảy ra!";
            return Response::json($json);
        }
    }
}
