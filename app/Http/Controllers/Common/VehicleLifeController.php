<?php

namespace App\Http\Controllers\Common;

use App\Http\Requests\Common\VehicleLifeStoreRequest;
use App\Http\Requests\Common\VehicleLifeUpdateRequest;
use App\Http\Traits\ResponseTrait;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Model\Common\VehicleLife as ThisModel;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Controller;

class VehicleLifeController extends Controller
{
    use ResponseTrait;
    protected $view = 'common.vehicle_life';
    //Lấy danh sách
    public function index()
    {
        return view($this->view.'.index');
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws Exception
     */
    public function searchData(Request $request)
    {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)

            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('created_at', function ($object) {
                return $object->created_at->format('d/m/Y');
            })
            ->editColumn('updated_by', function ($object) {
                return $object->employee_update->fullname;
            })
            ->editColumn('updated_at', function ($object) {
                return $object->updated_at->format('d/m/Y');
            })
            ->addColumn('action', function ($object) {
                return '<a href="javascript:void(0)" title="Sửa" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="'. route('vehicleLife.delete', $object->id) .'" title="Xóa" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
            })
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @param VehicleLifeStoreRequest $request
     * @return JsonResponse
     */
    public function store(VehicleLifeStoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $object = new ThisModel();
            $object->name = $request->name;
            $object->save();
            DB::commit();
            return $this->responseSuccess($object);
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @param VehicleLifeUpdateRequest $request
     * @param $id
     * @return JsonResponse
     */
    public function update(VehicleLifeUpdateRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $object = ThisModel::findOrFail($id);
            $object->name = $request->name;
            $object->save();
            DB::commit();
            return $this->responseSuccess($object);
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @param $id
     * @return RedirectResponse
     */
    public function delete($id)
    {
        $object = ThisModel::findOrFail($id);
        $object->delete();
        $message = array(
            "message" => "Xóa thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('vehicleLife.index')->with($message);
    }
}
