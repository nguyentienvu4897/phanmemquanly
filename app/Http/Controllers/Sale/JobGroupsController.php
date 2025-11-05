<?php

namespace App\Http\Controllers\Sale;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Model\Product\JobGroup;
use App\Model\Product\Scope;
use App\Model\Product\Chapter;
use Validator;
use \stdClass;
use Response;
use Auth;
use Rap2hpoutre\FastExcel\FastExcel;
use PDF;
use App\Http\Controllers\Controller;

class JobGroupsController extends Controller
{
    public function index()
    {
        $scopes = Scope::where('status', 1)->select(['id', 'name'])->get();
        $chapters = Chapter::where('status', 1)->select(['id', 'name', 'scope_id'])->get();
        return view('sale.job_groups.index', compact(['scopes', 'chapters']));
    }

    // Hàm phân trang, search cho datatable
    public function searchData(Request $request)
    {
        $job_groups = JobGroup::searchByfilter($request);

        return Datatables::of($job_groups)
            ->addColumn('action', function ($job_group) {
                return '<a href="javascript:void(0)" title="Sửa nhóm công việc" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="'. route('job_group.delete', $job_group->id) .'" title="Xóa nhóm công việc" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
            })
            ->editColumn('updated_by', function ($job_group) {
                return $job_group->employee->fullname;
            })
            ->editColumn('updated_at', function ($job_group) {
                if ($job_group->updated_at) return \Carbon\Carbon::parse($job_group->updated_at)->format('d/m/Y');
                return \Carbon\Carbon::parse($job_group->created_at)->format('d/m/Y');
            })
            ->addIndexColumn()
            ->rawColumns(['action'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => [
                    'required',
                    'max:64',
                    Rule::unique('job_groups')->where(function ($query) use ($request) {
                        return $query->where('chapter_id', $request->chapter_id);
                    }),
                ],
                'chapter_id' => 'required|exists:chapters,id'
            ],
            [

                'name.required' => 'Bắt buộc phải nhập',
                'name.max' => 'Nhập tối đa 64 ký tự',
                'name.unique' => 'Đã tồn tại',
                'chapter_id.required' => 'Bắt buộc phải chọn',
                'chapter_id.exists' => 'Không tồn tại'
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo nhóm công việc thất bại!";
            return Response::json($json);
        }

        $job_group = new JobGroup();
        $job_group->name = $request->name;
        $job_group->chapter_id = $request->chapter_id;
        $job_group->status = 1;
        $job_group->save();

        $json->success = true;
        $json->message = "Tạo nhóm công việc thành công!";

        return Response::json($json);
    }

    public function update(Request $request, $id)
    {
        $validate = Validator::make(
            $request->all(),
                [
                    'name' => [
                        'required',
                        'max:64',
                        Rule::unique('job_groups')->where(function ($query) use ($request) {
                            return $query->where('chapter_id', $request->chapter_id);
                        })->ignore($id),
                    ],
                    'chapter_id' => 'required|exists:chapters,id'
                ],
                [

                    'name.required' => 'Bắt buộc phải nhập',
                    'name.max' => 'Nhập tối đa 64 ký tự',
                    'name.unique' => 'Đã tồn tại',
                    'chapter_id.required' => 'Bắt buộc phải chọn',
                    'chapter_id.exists' => 'Không tồn tại'
                ]
            );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa nhóm công việc thất bại!";
            return Response::json($json);
        }

        $job_group = JobGroup::findOrFail($id);
        $job_group->name = $request->name;
        $job_group->chapter_id = $request->chapter_id;
        $job_group->save();

        $json->success = true;
        $json->message = "Cập nhật nhóm công việc thành công!";

        return Response::json($json);
    }

    //    Hàm xóa nhóm công việc
    public function delete($id)
    {
        $job_group = JobGroup::findOrFail($id);

        if ($job_group->canDelete()) {
            $job_group->status = 0;
            $job_group->save();
            $message = array(
                "message" => "Xóa nhóm công việc thành công!",
                "alert-type" => "success"
            );
        } else {
            $message = array(
                "message" => "Chương này đã được sử dụng!",
                "alert-type" => "warning"
            );
        }

        return redirect()->route('job_group.index')->with($message);
    }

    // Xuất Excel
    public function exportExcel() {
        return (new FastExcel(Department::all()))->download('departments.xlsx', function ($department) {
            return [
                'ID' => $department->id,
                'Mã phòng ban' => $department->code,
                'Tên phòng ban' => $department->name,
                'Trạng thái' => $department->status == 0 ? 'Khóa' : 'Hoạt động',
            ];
        });
    }

    // Xuất CSV
    public function exportCSV() {
        return (new FastExcel(Department::all()))->download('departments.csv', function ($department) {
            return [
                'ID' => $department->id,
                'Mã phòng ban' => $department->code,
                'Tên phòng ban' => $department->name,
                'Trạng thái' => $department->status == 0 ? 'Khóa' : 'Hoạt động',
            ];
        });
    }

    // Xuất PDF
    public function exportPDF() {
        $departments = Department::all();
        $pdf = PDF::loadView('common.departments.pdf', compact('departments'));
        return $pdf->download('common.departments.pdf');
    }
}
