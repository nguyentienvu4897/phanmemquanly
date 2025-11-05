<?php

namespace App\Http\Controllers\Sale;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Model\Product\JobGroup;
use App\Model\Product\JobCluster;
use App\Model\Product\Scope;
use App\Model\Product\Chapter;
use Validator;
use \stdClass;
use Response;
use Auth;
use Rap2hpoutre\FastExcel\FastExcel;
use PDF;
use App\Http\Controllers\Controller;

class JobClustersController extends Controller
{
    public function index()
    {
        $scopes = Scope::where('status', 1)->select(['id', 'name'])->get();
        $chapters = Chapter::where('status', 1)->select(['id', 'name', 'scope_id'])->get();
        $groups = JobGroup::where('status', 1)->select(['id', 'name', 'chapter_id'])->get();
        return view('sale.job_clusters.index', compact(['scopes', 'chapters', 'groups']));
    }

    // Hàm phân trang, search cho datatable
    public function searchData(Request $request)
    {
        $job_clusters = JobCluster::searchByfilter($request);

        return Datatables::of($job_clusters)
            ->addColumn('action', function ($job_cluster) {
                return '<a href="javascript:void(0)" title="Sửa cụm công việc" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="'. route('job_cluster.delete', $job_cluster->id) .'" title="Xóa cụm công việc" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
            })
            ->editColumn('updated_by', function ($job_cluster) {
                return $job_cluster->employee->fullname;
            })
            ->editColumn('updated_at', function ($job_cluster) {
                if ($job_cluster->updated_at) return \Carbon\Carbon::parse($job_cluster->updated_at)->format('d/m/Y');
                return \Carbon\Carbon::parse($job_cluster->created_at)->format('d/m/Y');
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
                    Rule::unique('job_clusters')->where(function ($query) use ($request) {
                        return $query->where('group_id', $request->group_id);
                    }),
                ],
                'group_id' => 'required|exists:job_groups,id'
            ],
            [

                'name.required' => 'Bắt buộc phải nhập',
                'name.max' => 'Nhập tối đa 64 ký tự',
                'name.unique' => 'Đã tồn tại',
                'group_id.required' => 'Bắt buộc phải chọn',
                'group_id.exists' => 'Không tồn tại'
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo cụm công việc thất bại!";
            return Response::json($json);
        }

        $job_cluster = new JobCluster();
        $job_cluster->name = $request->name;
        $job_cluster->group_id = $request->group_id;
        $job_cluster->status = 1;
        $job_cluster->save();

        $json->success = true;
        $json->message = "Tạo cụm công việc thành công!";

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
                        Rule::unique('job_clusters')->where(function ($query) use ($request) {
                            return $query->where('group_id', $request->group_id);
                        })->ignore($id),
                    ],
                    'group_id' => 'required|exists:job_groups,id'
                ],
                [

                    'name.required' => 'Bắt buộc phải nhập',
                    'name.max' => 'Nhập tối đa 64 ký tự',
                    'name.unique' => 'Đã tồn tại',
                    'group_id.required' => 'Bắt buộc phải chọn',
                    'group_id.exists' => 'Không tồn tại'
                ]
            );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa cụm công việc thất bại!";
            return Response::json($json);
        }

        $job_cluster = JobCluster::findOrFail($id);
        $job_cluster->name = $request->name;
        $job_cluster->group_id = $request->group_id;
        $job_cluster->save();

        $json->success = true;
        $json->message = "Cập nhật cụm công việc thành công!";

        return Response::json($json);
    }

    //    Hàm xóa cụm công việc
    public function delete($id)
    {
        $job_cluster = JobCluster::findOrFail($id);

        if ($job_cluster->canDelete()) {
            $job_cluster->status = 0;
            $job_cluster->save();
            $message = array(
                "message" => "Xóa cụm công việc thành công!",
                "alert-type" => "success"
            );
        } else {
            $message = array(
                "message" => "Chương này đã được sử dụng!",
                "alert-type" => "warning"
            );
        }

        return redirect()->route('job_cluster.index')->with($message);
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
