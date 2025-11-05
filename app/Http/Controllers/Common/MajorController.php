<?php

namespace App\Http\Controllers\Common;

use App\Http\Requests\Major\MajorCreateRequest;
use App\Model\Common\Major;
use App\Http\Traits\ResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Validator;
use \stdClass;
use Response;
use Auth;
use Rap2hpoutre\FastExcel\FastExcel;
use PDF;
use App\Http\Controllers\Controller;

class MajorController extends Controller
{
    use ResponseTrait;
    //Lấy danh Chuyên Ngành
    public function index()
    {
        return view('common.majors.index');
    }
    // Hàm phân trang, search cho datatable
    public function searchData(Request $request)
    {
        $majors = Major::select([
            'id',
            'name',
            'created_by',
            'status',
            'description',
            'created_at'
        ]);

        if (empty($request->get('order'))) {
            $majors = $majors->orderBy('created_at', 'DESC');
        }

        return Datatables::of($majors)
            ->editColumn('created_by', function ($major) {
                return $major->employee->fullname;
            })
            ->addColumn('status_value', function ($major) {
                return $major->status;
            })
            ->addColumn('action', function ($major) {
                return '<a href="javascript:void(0)" title="Sửa chuyên ngành" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="' . route('majorDelete', $major->id) . '" title="Xóa chuyên ngành" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
            })
            ->addIndexColumn()
            ->make(true);
    }

    // Hàm tạo mới 1 chuyên ngành
    public function store(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => [
                    'required',
                    'max:255',
                    Rule::unique('majors')
                ],
            ],
            [
                'name.required' => 'Tên chuyên ngành bắt buộc phải nhập',
                'name.unique' => 'Tên chuyên ngành đã tồn tại trên hệ thống',
                'name.max' => 'Tên chuyên ngành chỉ nhập tối đa 255 ký tự',
            ]
        );

        $json = new stdClass();
        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo chuyên ngành thất bại!";
            return Response::json($json);
        }

        $major = new Major();

        $major->name = $request->name;
        $major->description = $request->description;
        $major->status = 1;
        $major->created_by = Auth::user()->id;
        $major->save();

        $json->success = true;
        $json->message = "Tạo thành công!";
        $json->data =$major;
        return Response::json($json);
    }

    //    Hàm Update sửa Tổ
    public function update(Request $request, $id)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => [
                    'required',
                    'max:255',
                    Rule::unique('majors')->ignore($id),
                ],
            ],
            [
                'name.required' => 'Tên chuyên ngành bắt buộc phải nhập',
                'name.unique' => 'Tên chuyên ngành đã tồn tại trên hệ thống',
                'name.max' => 'Tên chuyên ngành chỉ nhập tối đa 255 ký tự',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa chuyên ngành thất bại!";
            return Response::json($json);
        }

        $major = Major::findOrFail($id);

        $major->name = $request->name;
        $major->description = $request->description;

        $major->status = $request->status;
        $major->updated_by = Auth::user()->id;
        $major->save();

        $json->success = true;
        $json->message = "Cập nhật Chuyên ngành thành công!";

        return Response::json($json);
    }

    //    Hàm xóa Chuyên Ngành
    public function delete($id)
    {
        $major = Major::findOrFail($id);
        $major->status = 0;
        $major->save();

        $message = array(
            "message" => "Xóa Chuyên ngành thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('majorsIndex')->with($message);
    }

    // Xuất Excel
    public function exportExcel()
    {
        return (new FastExcel(Major::all()))->download('majors.xlsx', function ($major) {
            return [
                'ID' => $major->id,
                'Tên chuyên ngành' => $major->name,
                'Trạng thái' => $major->status == 0 ? 'Khóa' : 'Hoạt động',
            ];
        });
    }

    // Xuất CSV
    public function exportCSV()
    {
        return (new FastExcel(Major::all()))->download('majors.csv', function ($major) {
            return [
                'ID' => $major->id,
                'Tên chuyên ngành' => $major->name,
                'Trạng thái' => $major->status == 0 ? 'Khóa' : 'Hoạt động',
            ];
        });
    }

    // Xuất PDF
    public function exportPDF()
    {
        $majors = Major::all();
        $pdf = PDF::loadView('common.majors.pdf', compact('majors'));
        return $pdf->download('majors.pdf');
    }
   
}
