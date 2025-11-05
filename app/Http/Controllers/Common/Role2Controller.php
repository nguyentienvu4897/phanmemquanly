<?php

namespace App\Http\Controllers\Common;

use App\Http\Controllers\Controller;
use App\Http\Requests\Common\Role2\Role2StoreRequest;
use App\Http\Requests\Common\Role2\Role2UpdateRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Role2;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class Role2Controller extends Controller
{
    use ResponseTrait;

    protected $view = 'common.roles2';

    public function index()
    {
        $roles = Role2::query()->get();

        return view($this->view . '.index', compact('roles'));
    }

    public function searchData(Request $request)
    {
        $roles = Role2::searchByFilter($request)->orderBy('created_at', 'desc');

        return Datatables::of($roles)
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
                $html.= ' <a href="' . route('roles2.delete',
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

    public function store(Role2StoreRequest $request)
    {
        try {
            $data = $request->only(['name', 'code']);

            Role2::query()->create($data);

            return $this->responseSuccess();
        } catch (\Exception $e) {
            $this->responseErrors('Có lỗi xảy ra!');
        }
    }

    public function update(Role2UpdateRequest $request, $id)
    {
        try {
            $data = $request->only(['name', 'code']);

            $role2 = Role2::query()->findOrFail($id);
            $role2->fill($data)->save();

            return $this->responseSuccess();
        } catch (\Exception $e) {
            return $this->responseErrors('Có lỗi xảy ra!');
        }
    }

    public function delete($id)
    {
        $object = Role2::findOrFail($id);
        $object->delete();
        $message = array(
            "message" => "Xóa thành công!",
            "alert-type" => "success"
        );

        return redirect()->route('roles2.index')->with($message);
    }
}
