<?php

namespace App\Http\Controllers\Common;

use App\Model\Common\Team;
use App\Model\Common\Company;
use App\Model\Common\Department;
use App\Model\Common\Part;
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

class TeamController extends Controller
{
    //Lấy danh sách tổ
    public function index()
    {
        $is_big_boss = Auth::user()->isRole('Tổng giám đốc');
        $departments = Department::where([
            'status' => 1,
            'company_id' => Auth::user()->info->company_id
        ])->select(['id', 'name', 'company_id'])->get();

        $department_ids = $departments->pluck('id')->toArray();
        $parts = Part::where('status', 1)
            ->whereIn('department_id', $department_ids)
            ->select(['id', 'name', 'department_id'])->get();
        return view('common.teams.index', compact(['is_big_boss', 'departments', 'parts']));
    }
    // Hàm phân trang, search cho datatable
    public function searchData(Request $request)
    {
        $teams = Team::searchByFilter($request);

        return Datatables::of($teams)
            ->addColumn('company_id', function ($team) {
                return $team->part->department->company->id;
            })
            ->addColumn('department_id', function ($team) {
                return $team->part->department->id;
            })
            ->addColumn('action', function ($team) {
                return '<a href="javascript:void(0)" title="Sửa tổ" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="' . route('teamDelete', $team->id) . '" title="Xóa tổ" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
            })
            ->addColumn('description', function ($team) {
                return $team->description;
            })
            ->addColumn('status_value', function ($team) {
                return $team->status;
            })
            ->addIndexColumn()
            ->make(true);
    }

    // Hàm tạo mới 1 Tổ
    public function store(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'part_id' => ['required', 'exists:parts,id'],
                'name' => [
                    'required',
                    'max:255',
                    Rule::unique('teams')
                ],
                'telephone' => [
                    'nullable',
                    'regex:/^(0)[0-9]{9,11}$/'
                ],
            ],
            [
                'name.required' => 'Tên tổ bắt buộc phải nhập',
                'name.unique' => 'Tên tổ đã tồn tại trên hệ thống',
                'name.max' => 'Tên tổ chỉ nhập tối đa 255 ký tự',
                'part_id.required' => 'Bắt buộc phải chọn',
                'telephone.regex' => 'Không hợp lệ',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo Tổ thất bại!";
            return Response::json($json);
        }

        $team = new Team();

        $team->name = $request->name;
        $team->part_id = $request->part_id;
        $team->telephone = $request->telephone;
        $team->description = $request->description;
        $team->status = 1;
        $team->created_by = Auth::user()->id;
        $team->save();

        $json->success = true;
        $json->message = "Tạo Tổ thành công!";
        return Response::json($json);
    }

    //    Hàm Update sửa Tổ
    public function update(Request $request, $id)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'part_id' => 'required|exists:parts,id',
                'name' => [
                    'required',
                    'max:255',
                    Rule::unique('teams')->ignore($id),
                ],
                'telephone' => [
                    'nullable',
                    'regex:/^(0)[0-9]{9,11}$/'
                ],
            ],
            [
                'part_id.required' => 'Bắt buộc phải chọn',
                'name.required' => 'Tên Tổ bắt buộc phải nhập',
                'name.unique' => 'Tên Tổ đã tồn tại trên hệ thống',
                'name.max' => 'Tên Tổ chỉ nhập tối đa 255 ký tự',
                'telephone.regex' => 'Không hợp lệ',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa tổ thất bại!";
            return Response::json($json);
        }

        $team = Team::findOrFail($id);

        $team->part_id = $request->part_id;
        $team->name = $request->name;
        $team->telephone = $request->telephone;
        $team->description = $request->description;
        $team->status = $request->status;
        $team->updated_by = Auth::user()->id;
        $team->save();

        $json->success = true;
        $json->message = "Cập nhật Tổ thành công!";

        return Response::json($json);
    }

    //    Hàm xóa Tổ
    public function delete($id)
    {
        $team = Team::findOrFail($id);
        $team->status = 0;
        $team->save();

        $message = array(
            "message" => "Xóa Tổ thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('teamsIndex')->with($message);
    }

    // Xuất Excel
    public function exportExcel() {
        return (new FastExcel(Team::all()))->download('teams.xlsx', function ($team) {
            return [
                'ID' => $team->id,
                'Tên tổ' => $team->name,
                'Tên phòng ban' => $team->department->name,
                'Tên bộ phận' => $team->part ? $team->part->name : '',
                'Trạng thái' => $team->status == 0 ? 'Khóa' : 'Hoạt động',
            ];
        });
    }

    // Xuất CSV
    public function exportCSV() {
		return (new FastExcel(Team::all()))->download('teams.csv', function ($team) {
            return [
                'ID' => $team->id,
                'Tên tổ' => $team->name,
                'Tên phòng ban' => $team->department->name,
                'Tên bộ phận' => $team->part ? $team->part->name : '',
                'Trạng thái' => $team->status == 0 ? 'Khóa' : 'Hoạt động',
            ];
        });
    }

    // Xuất PDF
    public function exportPDF() {
        $teams = Team::all();
        $pdf = PDF::loadView('common.teams.pdf', compact('teams'));
        return $pdf->download('teams.pdf');
    }
}
