<?php

namespace App\Http\Controllers\Common;

use App\ExcelExports\CodeColorExcel;
use App\Model\Product\CodeColor;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Rap2hpoutre\FastExcel\FastExcel;
use Yajra\DataTables\DataTables;
use Validator;
use Auth;
use App\Http\Controllers\Controller;
use App\Model\Common\ReportTemplate;
use Illuminate\Support\Facades\Auth as FacadesAuth;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator as FacadesValidator;
use stdClass;

class CodeColorController extends Controller
{
//    Gọi form tạo Đơn vị
    public function create()
    {
        return view('catalogs.codeColor.create');
    }

//Lấy danh sách Đơn vị
    public function index()
    {
        $codeColor = CodeColor::orderBy('created_at','desc')->get();
        return view('catalogs.codeColor.list', compact('codeColor'));
    }

    // Hàm phân trang, search cho datatable
    public function searchData(Request $request)
    {
        $codeColors = CodeColor::searchByFilter($request);

        return Datatables::of($codeColors)
            ->editColumn('updated_at', function ($codeColor) {
                return \Carbon\Carbon::parse($codeColor->updated_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($codeColor) {
                if($codeColor->employee_create){
                    return $codeColor->employee_create->fullname;
                }
            })
            ->editColumn('updated_by', function ($codeColor) {
                if($codeColor->employee_update){
                    return $codeColor->employee_update->fullname;
                }
            })
            ->editColumn('created_at', function ($codeColor) {
                return \Carbon\Carbon::parse($codeColor->created_at)->format("d/m/Y");
            })
            ->addColumn('action', function ($codeColor) {
                return '<a href="'. route('codeColorEdit', $codeColor->id) .'"title="Sửa" class="btn btn-mini btn-primary"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="'. route('codeColorDelete', $codeColor->id) .'"title="Xóa" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
            })
            ->editColumn('status', function ($codeColor) {
                if ($codeColor->status == 1) {
                    return '<span class="bg-success status-span">Hoạt động</span>';
                }
                return '<span class="bg-danger status-span">Khóa</span>';
            })
            ->rawColumns(['status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function store(Request $request)
    {
        $validate = FacadesValidator::make(
            $request->all(),
            [
                'code' => [
                    'required',
                    'string',
                    'unique:code_colors,code',
                    'regex:/^[A-Za-z0-9\.\-]+$/',
                    'max:20',
                ],
                'name' => 'required|string|max:100',
                'note' => 'nullable|string|max:255',
            ]
        );
        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo mã màu thất bại!";
            return Response::json($json);
        }

        $code = new CodeColor();
        $code->code = $request->code;
        $code->name = $request->name;
        $code->note = $request->note;
        $code->status = 1;
        $code->save();
        $json->success = true;
        $json->message = 'Tạo mã màu thành công!';
        return Response::json($json);
    }

    //Hàm gọi form sửa Đơn vị thuộc tính
    public function edit($id)
    {
        $data = CodeColor::FindOrFail($id);
        return view('catalogs.codeColor.edit', compact('data'));
    }

//    Hàm Update sửa Đơn vị thuộc tính
    public function update(Request $request, $id)
    {
        $validate = FacadesValidator::make(
            $request->all(),
            [
                'code' => [
                    'required',
                    'string',
                    // Rule::unique('code_colors', 'code')->ignore($id),
                    'regex:/^[A-Za-z0-9\.\-]+$/',
                    'max:20',
                    'unique:code_colors,code,'.$id,
                ],
                'name' => 'required|string|max:100',
                'note' => 'nullable|string|max:255',
            ]
        );
        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Chỉnh sửa mã màu thất bại!";
            return Response::json($json);
        }

        $code = CodeColor::findOrFail($id);
        $code->code = $request->code;
        $code->name = $request->name;
        $code->note = $request->note;
        $code->status = 1;
        $code->save();
        $json->success = true;
        $json->message = 'Chỉnh sửa mã màu thành công!';
        return Response::json($json);
    }

    public function delete($id)
    {
        $code = CodeColor::findOrFail($id);
        // $count = Product::where('unit_id', $id)->count();
        $code->delete();
        $message = array(
            "message" => "Xóa danh mục mã màu thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('codeColorIndex')->with($message);
    }


    public function printList(Request $request) {
        $data = CodeColor::searchByFilter($request)->get();
        $result['CHI_TIET'] = CodeColor::getTableList($data);
        $result['HEADER'] = FacadesAuth::user()->info->company->header;

        $template = ReportTemplate::query()->findOrFail(ReportTemplate::DANH_SACH_MA_MAU);
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request) {
        $data = CodeColor::searchByFilter($request)->get();
        $result['CHI_TIET'] = CodeColor::getTableList($data);
        $result['HEADER'] = FacadesAuth::user()->info->company->header;
        $result['COLSPAN'] = 8;
        $result['WIDTH'] = 1070;

        return (new CodeColorExcel())
            ->forData($result)
            ->download('danh_sach_ma_mau.xlsx');
    }
}
