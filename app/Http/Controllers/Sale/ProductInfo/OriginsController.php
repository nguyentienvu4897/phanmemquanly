<?php

namespace App\Http\Controllers\Sale\ProductInfo;

use App\Model\Product\Origin;
use App\Model\ProductInfo\PIOrigin;
use App\Product;
use App\ProductInfo;
use Illuminate\Http\Request;
use phpDocumentor\Reflection\Types\Integer;
use Validator;
use Illuminate\Validation\Rule;

use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use Rap2hpoutre\FastExcel\FastExcel;
use PDF;
use \stdClass;
use Response;
use Auth;
use App\Http\Controllers\Controller;

class OriginsController extends Controller
{
//    Gọi form tạo xuất xứ
    public function create()
    {
        return view('sale.product_infos.origins.create');
    }

//Lấy danh sách xuất xứ
    public function index()
    {
        return view('sale.product_infos.origins.list');
    }

    // Hàm phân trang, search cho datatable
    public function searchData(Request $request)
    {
        $origins = PIOrigin::select([
            'id',
            'name',
            'position',
            'status',
            'updated_at',
            'created_at',
            'created_by',
            'updated_by'
        ])->with(['employee_create', 'employee_update']);

        if (empty($request->get('order'))) {
            $origins = $origins->orderBy('created_at', 'DESC');
        }

        return Datatables::of($origins)
            ->editColumn('updated_at', function ($origin) {
                return \Carbon\Carbon::parse($origin->updated_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($origin) {
                if($origin->employee){
                    return $origin->employee->fullname;
                }
            })
            ->addColumn('action', function ($origin) {
                return '<a href="'. route('pi-origins.originEdit', $origin->id) .'"title="Sửa xuất xứ hàng hóa" class="btn btn-mini btn-primary"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="'. route('pi-origins.originDelete', $origin->id) .'"title="Xóa xuất xứ hàng hóa" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
            })
            ->addIndexColumn()
            ->make(true);
    }

    // Xuất Excel
    public function exportExcel() {
        return (new FastExcel(PIOrigin::all()))->download('pi-origins.xlsx', function ($origin) {
            return [
                'ID' => $origin->id,
                'Tên xuất xứ' => $origin->name,
                'Vị trí' => $origin->position,
                'Trạng thái' => $origin->status == 0 ? 'Khóa' : 'Hoạt động',
                'Ngày tạo'=> \Carbon\Carbon::parse($origin->created_at)->format("d/m/Y"),
                'Người tạo'=> $origin->created_by ? $origin->employee->fullname : 'Admin'
            ];
        });
    }

    // Xuất CSV
    public function exportCSV() {
        return (new FastExcel(PIOrigin::all()))->download('pi-origins.csv', function ($origin) {
            return [
                'ID' => $origin->id,
                'Tên xuất xứ' => $origin->name,
                'Vị trí' => $origin->position,
                'Trạng thái' => $origin->status == 0 ? 'Khóa' : 'Hoạt động',
                'Ngày tạo'=> \Carbon\Carbon::parse($origin->created_at)->format("d/m/Y"),
                'Người tạo'=> $origin->created_by ? $origin->employee->fullname : 'Admin'
            ];
        });
    }

    // Xuất PDF
    public function exportPDF() {
        $origins = PIOrigin::all();
        $pdf = PDF::loadView('catalogs.origins.pdf', compact('origins'));
        return $pdf->download('pi-origins.pdf');
    }

// Hàm tạo mới Xuất xứ hàng hóa
    public function store(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => 'required|unique:pi_origins|max:255',
                'sltStatus' => 'required',
            ],
            [
                'name.required' => 'Tên xuất xứ bắt buộc phải nhập',
                'name.unique' => 'Tên xuất xứ đã tồn tại trên hệ thống',
                'name.max' => 'Tên xuất xứ chỉ nhập tối đa 255 ký tự',
                'sltStatus.required' => 'Trạng thái bắt buộc phải nhập',
            ]
        );

        if ($validate->fails()) {
            $message = array(
                "message" => "Tạo xuất xứ hàng hóa thất bại!",
                "alert-type" => "warning"
            );
            return back()
                ->withErrors($validate)
                ->with($message)
                ->withInput();
        }

        $origin = new PIOrigin();
        $origin->name = $request->name;
        $origin->position = $request->position;
        $origin->status = $request->sltStatus;
        $origin->created_by = Auth::user()->id;
        $origin->save();
        $message = array(
            "message" => "Tạo Xuất xứ hàng hóa thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('pi-origins.originIndex')->with($message);
    }

//    Hàm gọi form sửa xuất xứ
    public function edit($id)
    {
        $origin = PIOrigin::findOrFail($id);
        return view('sale.product_infos.origins.edit', compact('origin'));
    }

//    Hàm Update sửa xuất xứ
    public function update(Request $request, $id)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => [
                    'required',
                    'max:255',
                    Rule::unique('pi_origins')->ignore($id),
                ],
                'sltStatus' => 'required',
            ],
            [
                'name.required' => 'Tên xuất xứ bắt buộc phải nhập',
                'name.unique' => 'Tên xuất xứ đã tồn tại trên hệ thống',
                'name.max' => 'Tên xuất xứ chỉ nhập tối đa 255 ký tự',
                'sltStatus.required' => 'Trạng thái bắt buộc phải nhập',
            ]
        );
//        Nếu có lỗi giàng buộc dữ liệu xảy ra thì trả về 1 mảng báo lỗi và quay lại trang sửa
        if ($validate->fails()) {
            $message = array(
                "message" => "Sửa xuất xứ hàng hóa thất bại!",
                "alert-type" => "warning"
            );
            return back()
                ->withErrors($validate)
                ->with($message)
                ->withInput();
        }
//        Nếu không có lỗi, tiến hành sửa các thông tin xuất xứ
        $origin = PIOrigin::findOrFail($id);

        $origin->name = $request->name;
        $origin->position = $request->position;
        $origin->status = $request->sltStatus;
        $origin->updated_by = Auth::user()->id;
        $origin->save();
        $message = array(
            "message" => "Cập nhật Xuất xứ hàng hóa thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('pi-origins.originIndex')->with($message);
    }

//    Hàm xóa xuất xứ sản phẩm
    public function delete($id)
    {
        $origin = PIOrigin::findOrFail($id);
//        Kiểm tra xem xuất xứ đã có sản phẩm hay thuộc tính chưa? Nếu chưa có thì cho phép xóa, nếu có chỉ cho phép khóa, Khi khóa các sản phẩm/Thuộc tính của xuất xứ sẽ bị khóa
//        Phần này bổ xung sau khi làm sau bảng sp/bảng thuộc tính
        $count = ProductInfo::where('origin_id', $id)->count();

        if ($origin->canDelete()) {
            $origin->delete();
            $message = array(
                "message" => "Xóa xuất xứ hàng hóa thành công!",
                "alert-type" => "success"
            );
        } else {
            $message = array(
                "message" => "Xuất xứ này đã được sử dụng!",
                "alert-type" => "warning"
            );
        }

        return redirect()->route('pi-origins.originIndex')->with($message);
    }

    // Tạo nhanh xuất xứ sản phẩm
    public function fastStore(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => [
                    'required',
                    'max:255',
                    Rule::unique('pi_origins')
                ],
            ],
            [
                'name.required' => 'Tên xuất xứ bắt buộc phải nhập',
                'name.unique' => 'Tên xuất xứ đã tồn tại trên hệ thống',
                'name.max' => 'Tên xuất xứ chỉ nhập tối đa 255 ký tự',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo xuất xứ thất bại!";
            return Response::json($json);
        }

        $origin = new PIOrigin();

        $origin->name = $request->name;
        $origin->position = 1;
        $origin->status = 1;
        $origin->created_by = Auth::user()->id;
        $origin->save();

        $json->success = true;
        $json->message = "Tạo xuất xứ thành công!";
        $json->data = $origin;

        return Response::json($json);
    }

    public function getAll(Request $request)
    {
        $json = new stdClass();

        $origins = PIOrigin::where('status', 1);

        if (!empty($request->product)) {
            $product = ProductInfo::find($request->product);
            if ($product) $origins = $origins->orWhere('id', $product->origin_id);
        }

        $origins = $origins->select(['id', 'name'])->get();

        $json->success = true;
        $json->data = $origins;

        return Response::json($json);
    }
}
