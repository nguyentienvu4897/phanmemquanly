<?php

namespace App\Http\Controllers\Sale;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Model\Product\Scope;
use Validator;
use \stdClass;
use Response;
use Auth;
use Rap2hpoutre\FastExcel\FastExcel;
use PDF;
use App\Http\Controllers\Controller;

class ScopesController extends Controller
{
    //Lấy danh sách Lĩnh vực
    public function index()
    {
        return view('sale.scopes.index');
    }

    // Hàm phân trang, search cho datatable
    public function searchData(Request $request)
    {
        $scopes = Scope::searchByfilter($request);

        return Datatables::of($scopes)
            ->addColumn('action', function ($scope) {
                return '<a href="javascript:void(0)" title="Sửa lĩnh vực" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="'. route('scope.delete', $scope->id) .'" title="Xóa lĩnh vực" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
            })
            ->editColumn('updated_by', function ($scope) {
                return $scope->employee->fullname;
            })
            ->editColumn('updated_at', function ($scope) {
                if ($scope->updated_at) return \Carbon\Carbon::parse($scope->updated_at)->format('d/m/Y');
                return \Carbon\Carbon::parse($scope->created_at)->format('d/m/Y');
            })
            ->addIndexColumn()
            ->rawColumns(['action'])
            ->make(true);
    }
    // Hàm tạo mới 1 Lĩnh vực
    public function store(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => [
                    'required',
                    'max:64',
                    'unique:scopes,name'
                ]
            ],
            [

                'name.required' => 'Bắt buộc phải nhập',
                'name.max' => 'Nhập tối đa 64 ký tự',
                'name.unique' => 'Đã tồn tại',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo lĩnh vực thất bại!";
            return Response::json($json);
        }

        $scope = new Scope();
        $scope->name = $request->name;
        $scope->status = 1;
        $scope->save();

        $json->success = true;
        $json->data = $scope;
        $json->message = "Tạo lĩnh vực thành công!";

        return Response::json($json);
    }

    //    Hàm Update sửa Lĩnh vực
    public function update(Request $request, $id)
    {
        $validate = Validator::make(
            $request->all(),
                [
                    'name' => [
                        'required',
                        'max:64',
                        'unique:scopes,name,'.$id
                    ]
                ],
                [

                    'name.required' => 'Bắt buộc phải nhập',
                    'name.max' => 'Nhập tối đa 64 ký tự',
                    'name.unique' => 'Đã tồn tại',
                ]
            );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa lĩnh vực thất bại!";
            return Response::json($json);
        }

        $scope = Scope::findOrFail($id);
        $scope->name = $request->name;
        $scope->save();

        $json->success = true;
        $json->message = "Cập nhật lĩnh vực thành công!";

        return Response::json($json);
    }

    //    Hàm xóa lĩnh vực
    public function delete($id)
    {
        $scope = Scope::findOrFail($id);

        if ($scope->canDelete()) {
            $scope->status = 0;
            $scope->save();
            $message = array(
                "message" => "Xóa lĩnh vực thành công!",
                "alert-type" => "success"
            );
        } else {
            $message = array(
                "message" => "Lĩnh vực này đã được sử dụng!",
                "alert-type" => "warning"
            );
        }

        return redirect()->route('scope.index')->with($message);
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
