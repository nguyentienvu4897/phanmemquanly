<?php

namespace App\Http\Controllers\Common;

use App\Http\Controllers\Controller;
use App\Http\Requests\Common\Role2\Role2StoreRequest;
use App\Http\Requests\Common\Role2\Role2UpdateRequest;
use App\Http\Requests\Common\WorkingPosition\PositionStoreRequest;
use App\Http\Requests\Common\WorkingPosition\PositionUpdateRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Role2;
use App\Model\Common\WorkingPosition;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class WorkingPositionController extends Controller
{
    use ResponseTrait;

    protected $view = 'common.working_positions';

    public function index()
    {
        $positions = WorkingPosition::query()->get();

        return view($this->view . '.index', compact('positions'));
    }

    public function searchData(Request $request)
    {
        $positions = WorkingPosition::searchByFilter($request)->orderBy('created_at', 'desc');

        return Datatables::of($positions)
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('updated_by', function ($object) {
                return $object->employee_update->fullname;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format('d-m-Y');
            })
            ->editColumn('updated_at', function ($object) {
                return Carbon::parse($object->updated_at)->format('d-m-Y');
            })
            ->addColumn('action', function ($object) {
                $html =  '<a href="javascript:void(0)" title="Sửa" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ';
                $html.= ' <a href="' . route('workingPositions.delete',
                        $object->id) . '" class="btn btn-mini btn-danger delete" title="Xóa"><i class="fa fa-remove"></i></a>';

                return $html;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->rawColumns(['action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function store(PositionStoreRequest $request)
    {
        try {
            $data = $request->only(['name', 'code']);

            WorkingPosition::query()->create($data);

            return $this->responseSuccess();
        } catch (\Exception $e) {
            $this->responseErrors('Có lỗi xảy ra!');
        }
    }

    public function update(PositionUpdateRequest $request, $id)
    {
        try {
            $data = $request->only(['name', 'code']);

            $role2 = WorkingPosition::query()->findOrFail($id);
            $role2->fill($data)->save();

            return $this->responseSuccess();
        } catch (\Exception $e) {
            return $this->responseErrors('Có lỗi xảy ra!');
        }
    }

    public function delete($id)
    {
        $object = WorkingPosition::findOrFail($id);
        $object->delete();
        $message = array(
            "message" => "Xóa thành công!",
            "alert-type" => "success"
        );

        return redirect()->route('workingPositions.index')->with($message);
    }
}
