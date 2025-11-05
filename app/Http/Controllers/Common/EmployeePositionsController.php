<?php

namespace App\Http\Controllers\Common;

use App\Http\Requests\EmployeePosition\EmployeePositionCreateRequest;
use App\Http\Requests\EmployeePosition\EmployeePositionUpdateRequest;
use App\Http\Traits\ResponseTrait;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Validator;
use Response;
use Auth;
use PDF;
use App\Http\Controllers\Controller;
use App\Model\Common\EmployeePosition;
use Carbon\Carbon;

class EmployeePositionsController extends Controller
{
    use ResponseTrait;

    public function index()
    {
        return view('common.employee_positions.index');
    }

    public function searchData(Request $request)
    {
        $employee_positions = EmployeePosition::select([
            'id',
            'name',
            'created_at',
            'updated_at'
        ]);

        if (empty($request->get('order'))) {
            $employee_positions = $employee_positions->orderBy('created_at', 'DESC');
        }
        if (!empty($request->name)) {
            $employee_positions = $employee_positions->where('name', 'like', '%'.$request->name.'%');
        }

        return Datatables::of($employee_positions)
            ->editColumn('created_at', function ($object) {
                return $object->created_at->format('d/m/Y');
            })
            ->editColumn('updated_at', function ($object) {
                return $object->updated_at->format('d/m/Y');
            })
            ->addColumn('action', function ($object) {
                return '<a href="javascript:void(0)" title="Sửa chức vụ" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="' . route('employeePositions.delete', $object->id) . '" title="Xóa chức vụ" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
            })
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @param EmployeePositionCreateRequest $request
     * @return mixed
     */
    public function store(EmployeePositionCreateRequest $request)
    {
        $employee_position = new EmployeePosition();
        $employee_position->name = $request->name;
        $employee_position->save();

        return  $this->responseSuccess($employee_position);
    }

    /**
     * @param EmployeePositionUpdateRequest $request
     * @param $id
     * @return mixed
     */
    public function update(EmployeePositionUpdateRequest $request, $id)
    {
        $employee_position =  EmployeePosition::query()->findOrFail($id);
        $employee_position->name = $request->name;
        $employee_position->save();

        return  $this->responseSuccess($employee_position);
    }

    /**
     * @param $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function delete($id)
    {
        $employee_position = EmployeePosition::query()->with('employee_infos')->findOrFail($id);
        $message = [
            "message" => "Xóa chức vụ thành công!",
            "alert-type" => "success"
        ];

        if (!$employee_position->canDelete()) {
            $message = [
                "message" => "Chức vụ đã được gán thông tin cho nhân viên nên không được xóa.",
                "alert-type" => "error"
            ];
        } else {
            $employee_position->delete();
        }

        return redirect()->route('employeePositions.index')->with($message);
    }
}
