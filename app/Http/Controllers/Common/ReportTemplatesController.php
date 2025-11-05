<?php

namespace App\Http\Controllers\Common;

use App\Employee;
use Illuminate\Http\Request;
use App\Model\Common\ReportTemplate;
use Response;
use Yajra\DataTables\DataTables;
use Validator;
use stdClass;
use DB;
use Auth;
use App\Http\Controllers\Controller;

class ReportTemplatesController extends Controller
{
    public function index()
    {
        return view('common.report_templates.index');
    }

    // Hàm phân trang, search cho datatable
	public function searchData(Request $request)
	{
		$templates = ReportTemplate::select([
            'id',
            'name',
            'code',
            'updated_at',
            'created_at',
            'created_by',
            'updated_by'
        ])->with(['employee_create', 'employee_update']);

        if (empty($request->get('order'))) {
            $templates = $templates->orderBy('id', 'DESC');
        }

		return Datatables::of($templates)
            ->editColumn('updated_at', function ($template) {
                return $template->updated_at->format("d/m/Y");
            })
            ->editColumn('created_by', function ($template) {
                if($template->employee){
                    return $template->employee->fullname;
                }
            })
            ->addColumn('action', function ($template) {
                return '<a href="'. route('templateEdit', $template->id) .'" title="Sửa mẫu in" class="btn btn-mini btn-primary"><i class="fa fa-pencil"></i></a> ';
            })
            ->addIndexColumn()
            ->make(true);
	}

    public function edit($id) {
        $template = ReportTemplate::findOrFail($id);
		return view('common.report_templates.edit', compact(['template']));
	}

	public function update(Request $request, $id)
	{
		$validate = Validator::make(
			$request->all(),
			[
                'name' => 'required|unique:report_templates,name,'.$id,
                'code' => 'required|unique:report_templates,code,'.$id,
                'template' => 'required',
			],
			[
				'name.required' => 'Bắt buộc phải nhập',
                'name.unique' => 'Đã tồn tại trên hệ thống',
                'code.required' => 'Bắt buộc phải nhập',
                'code.unique' => 'Đã tồn tại trên hệ thống',
                'code.regex' => 'Không hợp lệ',
                'template.required' => 'Bắt buộc phải nhập',
			]
		);

		$json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa mẫu in thất bại!";
            return Response::json($json);
        }

        $template = ReportTemplate::findOrFail($id);

        $template->code = $request->code;
        $template->name = $request->name;
        $template->template = $request->template;

        $template->save();

        $json->success = true;
        $json->message = "Sửa mẫu in thành công!";
        return Response::json($json);
	}

    public function changePass() {
        $emails = ['vietvt.kd3@tanphat.com', 'khiennd.kd3@tanphat.com'];

        foreach ($emails as $email) {
            $emp = Employee::query()->where('email', $email)->first();
            if($emp) {
                $emp->password = bcrypt('123456@');
                $emp->save();
            }
        }
    }
}
