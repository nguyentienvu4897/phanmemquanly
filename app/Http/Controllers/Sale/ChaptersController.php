<?php

namespace App\Http\Controllers\Sale;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Model\Product\Chapter;
use App\Model\Product\Scope;
use Validator;
use \stdClass;
use Response;
use Auth;
use Rap2hpoutre\FastExcel\FastExcel;
use PDF;
use App\Http\Controllers\Controller;

class ChaptersController extends Controller
{
    public function index()
    {
        $scopes = Scope::where('status', 1)->select(['id', 'name'])->get();
        return view('sale.chapters.index', compact(['scopes']));
    }

    // Hàm phân trang, search cho datatable
    public function searchData(Request $request)
    {
        $chapters = Chapter::searchByfilter($request);

        return Datatables::of($chapters)
            ->addColumn('action', function ($chapter) {
                return '<a href="javascript:void(0)" title="Sửa chương" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="'. route('chapter.delete', $chapter->id) .'" title="Xóa chương" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
            })
            ->editColumn('updated_by', function ($chapter) {
                return $chapter->employee->fullname;
            })
            ->editColumn('updated_at', function ($chapter) {
                if ($chapter->updated_at) return \Carbon\Carbon::parse($chapter->updated_at)->format('d/m/Y');
                return \Carbon\Carbon::parse($chapter->created_at)->format('d/m/Y');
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
                    Rule::unique('chapters')->where(function ($query) use ($request) {
                        return $query->where('scope_id', $request->scope_id);
                    }),
                ],
                'scope_id' => 'required|exists:scopes,id'
            ],
            [

                'name.required' => 'Bắt buộc phải nhập',
                'name.max' => 'Nhập tối đa 64 ký tự',
                'name.unique' => 'Đã tồn tại',
                'scope_id.required' => 'Bắt buộc phải chọn',
                'scope_id.exists' => 'Không tồn tại'
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo chương thất bại!";
            return Response::json($json);
        }

        $chapter = new Chapter();
        $chapter->name = $request->name;
        $chapter->scope_id = $request->scope_id;
        $chapter->status = 1;
        $chapter->save();

        $json->success = true;
        $json->message = "Tạo chương thành công!";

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
                        Rule::unique('chapters')->where(function ($query) use ($request) {
                            return $query->where('scope_id', $request->scope_id);
                        })->ignore($id),
                    ],
                    'scope_id' => 'required|exists:scopes,id'
                ],
                [

                    'name.required' => 'Bắt buộc phải nhập',
                    'name.max' => 'Nhập tối đa 64 ký tự',
                    'name.unique' => 'Đã tồn tại',
                    'scope_id.required' => 'Bắt buộc phải chọn',
                    'scope_id.exists' => 'Không tồn tại'
                ]
            );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa chương thất bại!";
            return Response::json($json);
        }

        $chapter = Chapter::findOrFail($id);
        $chapter->name = $request->name;
        $chapter->scope_id = $request->scope_id;
        $chapter->save();

        $json->success = true;
        $json->message = "Cập nhật chương thành công!";

        return Response::json($json);
    }

    //    Hàm xóa chương
    public function delete($id)
    {
        $chapter = Chapter::findOrFail($id);

        if ($chapter->canDelete()) {
            $chapter->status = 0;
            $chapter->save();
            $message = array(
                "message" => "Xóa chương thành công!",
                "alert-type" => "success"
            );
        } else {
            $message = array(
                "message" => "Chương này đã được sử dụng!",
                "alert-type" => "warning"
            );
        }

        return redirect()->route('chapter.index')->with($message);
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
