<?php

namespace App\Http\Controllers\Sale;

use App\Model\Product\Unittech;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Rap2hpoutre\FastExcel\FastExcel;
use Yajra\DataTables\DataTables;
use Validator;
use Auth;
use App\Http\Controllers\Controller;

class UnitechsController extends Controller
{
//    Gọi form tạo Đơn vị
    public function create()
    {
        return view('catalogs.uniteches.create');
    }

//Lấy danh sách Đơn vị
    public function index()
    {
        $uniteches = Unittech::orderBy('created_at','desc')->get();
        return view('catalogs.uniteches.list', compact('uniteches'));
    }

    // Hàm phân trang, search cho datatable
    public function searchData(Request $request)
    {
        $uniteches = Unittech::select([
            'id',
            'name',
            'status',
            'updated_at',
            'created_at',
            'created_by',
            'updated_by'
        ])->with(['employee_create', 'employee_update']);

        if (empty($request->get('order'))) {
            $uniteches = $uniteches->orderBy('created_at', 'DESC');
        }

        return Datatables::of($uniteches)
            ->editColumn('updated_at', function ($unit) {
                return \Carbon\Carbon::parse($unit->updated_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($unit) {
                if($unit->employee){
                    return $unit->employee->fullname;
                }
            })
            ->editColumn('created_at', function ($unit) {
                return \Carbon\Carbon::parse($unit->created_at)->format("d/m/Y");
            })
            ->addColumn('action', function ($unit) {
                return '<a href="'. route('unitechEdit', $unit->id) .'"title="Sửa Đơn vị thuộc tính" class="btn btn-mini btn-primary"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="'. route('unitechDelete', $unit->id) .'"title="Xóa Đơn vị thuộc tính" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
            })
            ->addIndexColumn()
            ->make(true);
    }

    // Xuất Excel
    public function exportExcel() {
        return (new FastExcel(Unittech::all()))->download('units.xlsx', function ($unit) {
            return [
                'ID' => $unit->id,
                'Đơn vị' => $unit->name,
                'Ghi chú' => $unit->note,
                'Ngày tạo'=> \Carbon\Carbon::parse($unit->created_at)->format("d/m/Y"),
                'Người tạo'=> $unit->created_by ? $unit->employee->fullname : 'Admin'
            ];
        });
    }
    // Xuất CSV
    public function exportCSV() {
        return (new FastExcel(Unit::all()))->download('units.csv', function ($unit) {
            return [
                'ID' => $unit->id,
                'Tên nhóm' => $unit->name,
                'Vị trí' => $unit->position,
                'Trạng thái' => $unit->status == 0 ? 'Khóa' : 'Hoạt động',
                'Ngày tạo'=> \Carbon\Carbon::parse($unit->created_at)->format("d/m/Y"),
                'Người tạo'=> $unit->created_by ? $unit->Unittech->fullname : 'Admin'
            ];
        });
    }

    // Xuất PDF
    public function exportPDF() {
        $units = Unittech::all();
        $pdf = PDF::loadView('catalogs.units.pdf', compact('units'));
        return $pdf->download('units.pdf');
    }

// Hàm tạo mới Đơn vị hàng hóa.
    public function store(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => 'required|unique:unitteches|max:255',
                'note' => 'max:255',
            ],
            [
                'name.required' => 'Tên Đơn vị bắt buộc phải nhập',
                'name.unique' => 'Tên Đơn vị đã tồn tại trên hệ thống',
                'name.max' => 'Tên Đơn vị chỉ nhập tối đa 255 ký tự',
                'note.max' => 'Ghi chú chỉ nhập tối đa 255 ký tự',
            ]
        );

        if ($validate->fails()) {
            $message = array(
                "message" => "Tạo Đơn vị thuộc tính thất bại!",
                "alert-type" => "warning"
            );
            return back()
                ->withErrors($validate)
                ->with($message)
                ->withInput();
        }

        $unit = new Unittech();
        $unit->name = $request->name;
        $unit->note = $request->note;
        $unit->created_by = Auth::user()->id;
        $unit->save();
        $message = array(
            "message" => "Tạo Đơn vị thuộc tính thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('unitechesIndex')->with($message);
    }

//    Hàm gọi form sửa Đơn vị thuộc tính
    public function edit($id)
    {
        $unit = Unittech::FindOrFail($id);
        return view('catalogs.uniteches.edit', compact('unit'));
    }

//    Hàm Update sửa Đơn vị thuộc tính
    public function update(Request $request, $id)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => [
                    'required',
                    'max:255',
                    Rule::unique('unitteches')->ignore($id),
                ],
                'note' => 'max:255',
            ],
            [
                'name.required' => 'Tên Đơn vị bắt buộc phải nhập',
                'name.unique' => 'Tên Đơn vị đã tồn tại trên hệ thống',
                'name.max' => 'Tên Đơn vị chỉ nhập tối đa 255 ký tự',
                'note.max' => 'Ghi chú chỉ nhập tối đa 255 ký tự',
            ]
        );
//        Nếu có lỗi giàng buộc dữ liệu xảy ra thì trả về 1 mảng báo lỗi và quay lại trang sửa
        if ($validate->fails()) {
            $message = array(
                "message" => "Sửa Đơn vị thuộc tính thất bại!",
                "alert-type" => "warning"
            );
            return back()
                ->withErrors($validate)
                ->with($message)
                ->withInput();
        }
//        Nếu không có lỗi, tiến hành sửa các thông tin Đơn vị
        $unit = Unittech::FindOrFail($id);
        $unit->name = $request->name;
        $unit->note = $request->note;
        $unit->status = $request->status;
        $unit->updated_by = Auth::user()->id;
        $unit->save();
        $message = array(
            "message" => "Cập nhật Đơn vị thuộc tính thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('unitechesIndex')->with($message);
    }

//    Hàm xóa Đơn vị sản phẩm
    public function delete($id)
    {
        $unit = Unit::findOrFail($id);
//        Kiểm tra xem nhóm đã có sản phẩm hay thuộc tính chưa? Nếu chưa có thì cho phép xóa, nếu có chỉ cho phép khóa, Khi khóa các sản phẩm/Thuộc tính của nhóm sẽ bị khóa
//        Phần này bổ xung sau khi làm sau bảng sp/bảng thuộc tính
        $count = Product::where('unit_id', $id)->count();

        if ($count > 0) {
            $unit->status = 0;
            $unit->save();
        } else {
            $unit->delete();
        }
        $message = array(
            "message" => "Xóa Đơn vị hàng hóa thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('unitIndex')->with($message);
    }
}
