<?php

namespace App\Http\Controllers\Common;

use App\Employee;
use App\Model\Common\PrintTemplate;
use App\Model\Sale\Supplier;
use Illuminate\Http\Request;
use Response;
use Yajra\DataTables\DataTables;
use Validator;
use stdClass;
use DB;
use Auth;
use App\Http\Controllers\Controller;

class PrintTemplateController extends Controller
{
    public function index()
    {
        return view('common.print_templates.index');
    }

    // Hàm phân trang, search cho datatable
    public function searchData(Request $request)
    {
        $templates = PrintTemplate::query()->with(['employee_create', 'employee_update', 'supplier']);

        if($request->type) {
            $templates = $templates->where('type', $request->type);
        }

        if($request->keyword) {
            $templates = $templates->where('code', $request->keyword)
                ->orWhere('name', 'like', '%' . $request->keyword . '%');
        }

        if($request->supplier_id) {
            $templates = $templates->where('supplier_id', $request->supplier_id);
        }

        if($request->created_by) {
            $templates = $templates->where('created_by', $request->created_by);
        }

        if($request->updated_by) {
            $templates = $templates->where('updated_by', $request->updated_by);
        }

       $templates = $templates->latest();

        return Datatables::of($templates)
            ->editColumn('updated_at', function ($template) {
                return $template->updated_at->format("d/m/Y");
            })
            ->editColumn('updated_by', function ($template) {
                if($template->employee){
                    return $template->employee->fullname;
                }
                return '';
            })
            ->editColumn('supplier_id', function ($template) {
               return $template->supplier->fullname ?? '';
            })
            ->editColumn('type', function ($template) {
                return PrintTemplate::TYPES2[$template->type]['name'] ?? '';
            })
            ->addColumn('action', function ($template) {
                $result = '<a href="'. route('printTemplate.edit', $template->id) .'" title="Sửa mẫu in" class="btn btn-mini btn-primary"><i class="fa fa-pencil"></i></a> ';
                $result .= '<a href="'. route('printTemplate.delete', $template->id) .'" title="Xóa mẫu in" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a> ';

                return $result;
            })
            ->addIndexColumn()
            ->make(true);
    }

    public function create() {
        $suppliers = Supplier::where('status', 1)->select(['id', 'short_name'])->get();
        $types = PrintTemplate::TYPES;

        return view('common.print_templates.create', compact(['suppliers', 'types']));
    }

    public function edit($id) {
        $suppliers = Supplier::where('status', 1)->select(['id', 'short_name'])->get();
        $types = PrintTemplate::TYPES;
        $template = PrintTemplate::findOrFail($id);
        return view('common.print_templates.edit', compact(['template','suppliers','types']));
    }

    public function store(Request $request)
    {

        $validate = Validator::make(
            $request->all(),
            [
                'name' => 'required',
                'code' => 'required|unique:print_templates,code',
                'template' => 'required',
                'supplier_id' => 'required_if:type,3|nullable',
                'type' => 'required',
            ],
            [
                'name.required' => 'Bắt buộc phải nhập',
                'code.required' => 'Bắt buộc phải nhập',
                'code.unique' => 'Đã tồn tại trên hệ thống',
                'template.required' => 'Bắt buộc phải nhập',
                'supplier_id.required' => 'Bắt buộc phải nhập',
                'type.required' => 'Bắt buộc phải nhập',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa mẫu in thất bại!";
            return Response::json($json);
        }

        $template = new PrintTemplate();

        $template->code = $request->code;
        $template->name = $request->name;
        $template->template = $request->template;
        $template->supplier_id = $request->supplier_id;
        $template->type = $request->type;

        $template->save();

        $json->success = true;
        $json->message = "Thêm mẫu in thành công!";
        return Response::json($json);
    }

    public function update(Request $request, $id)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => 'required',
                'code' => 'required|unique:print_templates,code,'.$id,
                'template' => 'required',
                'supplier_id' => 'required_if:type,3|nullable',
                'type' => 'required',
            ],
            [
                'name.required' => 'Bắt buộc phải nhập',
                'code.required' => 'Bắt buộc phải nhập',
                'code.unique' => 'Đã tồn tại trên hệ thống',
                'template.required' => 'Bắt buộc phải nhập',
                'supplier_id.required' => 'Bắt buộc phải nhập',
                'type.required' => 'Bắt buộc phải nhập',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa mẫu in thất bại!";
            return Response::json($json);
        }

        $template = PrintTemplate::findOrFail($id);

        $template->code = $request->code;
        $template->name = $request->name;
        $template->template = $request->template;
        $template->supplier_id = $request->supplier_id;
        $template->type = $request->type;

        $template->save();

        $json->success = true;
        $json->message = "Sửa mẫu in thành công!";
        return Response::json($json);
    }

    public function delete($id)
    {
        $obj = PrintTemplate::findOrFail($id);

        if ($obj->canEdit()) {
            $obj->delete();
            $message = array(
                "message" => "Xóa mẫu in thành công!",
                "alert-type" => "success"
            );
        } else {
            $message = array(
                "message" => "Không thể xóa",
                "alert-type" => "warning"
            );
        }

        return redirect()->route('printTemplate.index')->with($message);
    }
}
