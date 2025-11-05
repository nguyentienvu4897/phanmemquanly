<?php

namespace App\Http\Controllers\Common;

use App\Model\Common\Tutorial;
use Illuminate\Http\Request;
use Validator;
use Illuminate\Validation\Rule;

use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use Rap2hpoutre\FastExcel\FastExcel;
use \stdClass;
use Response;
use Auth;
use \Carbon\Carbon;
use App\Http\Controllers\Controller;

class TutorialsController extends Controller
{
    public function create()
    {
        return view('common.tutorials.create');
    }

    public function index()
    {
        return view('common.tutorials.index');
    }

    public function show()
    {
        $tutorials = Tutorial::all();
        return view('common.tutorials.show', compact(['tutorials']));
    }

    // Hàm phân trang, search cho datatable
    public function searchData(Request $request)
    {
        $tutorials = Tutorial::with([
            'employee_create' => withInfo(),
            'employee_update' => withInfo(),
        ]);

        if (empty($request->get('order'))) {
            $tutorials = $tutorials->orderBy('created_at', 'DESC');
        }

        return Datatables::of($tutorials)
            ->editColumn('updated_at', function ($tutorial) {
                return Carbon::parse($tutorial->updated_at ? $tutorial->updated_at : $tutorial->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($tutorial) {
                return $tutorial->employee->fullname;
            })
            ->addColumn('action', function ($tutorial) {
                return '<a href="'. route('tutorial.edit', $tutorial->id) .'"title="Sửa hướng dẫn" class="btn btn-mini btn-primary"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="'. route('tutorial.delete', $tutorial->id) .'"title="Xóa hướng dẫn" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
            })
            ->addIndexColumn()
            ->make(true);
    }

    public function edit($id)
    {
        $tutorial = Tutorial::findOrFail($id);
        return view('common.tutorials.edit', compact('tutorial'));
    }

    public function store(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => [
                    'required',
                    'max:255',
                    Rule::unique('tutorials'),
                ],
                'video' => 'required|max:255|regex:/^http(s*):\/\/.*?$/',
            ],
            [
                'name.required' => 'Bắt buộc phải nhập',
                'name.unique' => 'Đã tồn tại trên hệ thống',
                'name.max' => 'Nhập tối đa 255 ký tự',
                'video.required' => 'Bắt buộc phải nhập',
                'video.regex' => 'Không hợp lệ'
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo hướng dẫn thất bại!";
            return Response::json($json);
        }

        $tutorial = new Tutorial();

        $tutorial->name = $request->name;
        $tutorial->description = $request->description;
        $tutorial->video = $request->video;
        $tutorial->save();

        $json->success = true;
        $json->message = "Tạo hướng dẫn thành công!";
        $json->data = $tutorial;

        return Response::json($json);
    }

    public function update(Request $request, $id)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => [
                    'required',
                    'max:255',
                    Rule::unique('tutorials')->ignore($id),
                ],
                'video' => 'required|max:255|regex:/^http(s*):\/\/.*?$/',
            ],
            [
                'name.required' => 'Bắt buộc phải nhập',
                'name.unique' => 'Đã tồn tại trên hệ thống',
                'name.max' => 'Nhập tối đa 255 ký tự',
                'video.required' => 'Bắt buộc phải nhập',
                'video.regex' => 'Không hợp lệ'
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa hướng dẫn thất bại!";
            return Response::json($json);
        }

        $tutorial = Tutorial::findOrFail($id);

        $tutorial->name = $request->name;
        $tutorial->description = $request->description;
        $tutorial->video = $request->video;
        $tutorial->save();

        $json->success = true;
        $json->message = "Sửa hướng dẫn thành công!";
        $json->data = $tutorial;

        return Response::json($json);
    }


    public function delete($id)
    {
        $tutorial = Tutorial::findOrFail($id);
        $tutorial->delete();
        $message = array(
            "message" => "Xóa hướng dẫn thành công!",
            "alert-type" => "success"
        );

        return redirect()->route('tutorial.index')->with($message);
    }
}
