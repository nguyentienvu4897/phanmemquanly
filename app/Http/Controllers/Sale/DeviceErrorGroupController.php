<?php

namespace App\Http\Controllers\Sale;

use App\CustomClasses\Report;
use App\Employee;
use App\Helpers\CmcS3Helper;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\BillAssignRequest;
use App\Http\Requests\Sale\DeviceErrorGroupStoreRequest;
use App\Http\Requests\Sale\DeviceErrorStoreRequest;
use App\Http\Requests\WarrantyWorkRequest;
use App\Http\Requests\WarrantyWorkUpdateRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Notification;
use App\Model\Common\ReportTemplate;
use App\Model\Customers\BillAssign;
use App\Model\Customers\WarrantyRequest;
use App\Model\Customers\WarrantyWork;
use App\Model\Sale\DeviceError;
use App\Model\Sale\DeviceErrorGroup;
use App\Model\Sale\DeviceErrorHasGroup;
use App\Model\Warehouse\ProductExport as ThisModel;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class DeviceErrorGroupController extends Controller
{
    use ResponseTrait;

    protected $view = 'sale.device_error_groups';

    public function index(Request $request)
    {
        $type = $request->get('type', 'index');

        return view($this->view . '.index', compact('type'));
    }

    public function create() {
        return view($this->view . '.create');
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws \Exception
     */
    public function searchData(Request $request)
    {
        $deviceErrorGroups = DeviceErrorGroup::searchByFilter($request);

        return Datatables::of($deviceErrorGroups)
            ->editColumn('updated_by', function ($obj) {
                return $obj->employee_update->info->fullname;
            })
            ->editColumn('updated_at', function ($obj) {
                return $obj->updated_at->format('d/m/Y');
            })
            ->addColumn('count_error', function ($obj) {
                return '<a href="javascript:void(0)" class="show-detail">'.$obj->deviceErrors()->count().'</a>';
            })
            ->addColumn('action', function ($obj) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if($obj->canEdit()) {
                    $result = $result . ' <a href="' . route('deviceErrorGroup.edit',
                            $obj->id) . '" title="Sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa</a>';
                }

                $result = $result . ' <a href="' . route('deviceErrorGroup.show',
                        $obj->id) . '" title="Sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Xem</a>';

                if($obj->canDelete()) {
                    $result = $result . ' <a href="' . route('deviceErrorGroup.delete',
                            $obj->id) . '" title="Xóa" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa</a>';
                }

                $result = $result . '</div></div>';
                return $result;
            })
            ->rawColumns(['reason', 'status', 'action', 'count_error'])
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @param DeviceErrorGroupStoreRequest $request
     * @return JsonResponse
     */
    public function store(DeviceErrorGroupStoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $errorGroup = new DeviceErrorGroup();
            $errorGroup->name = $request->name;
            $errorGroup->save();

            if(count($request->deviceErrors)) {
                $deviceErrors = $request->deviceErrors;
                foreach ($deviceErrors as $err) {
                    $deviceError = new DeviceError();
                    $deviceError->name = $err['name'];
                    $deviceError->recipe_work_norm = @$err['recipe_work_norm'] ?? null;
                    $deviceError->description = $err['description'];
                    $deviceError->reason = $err['reason'];
                    $deviceError->solution = $err['solution'];
                    $deviceError->group_error_id = $errorGroup->id;
                    $deviceError->save();
                }
            }

            $errorGroup->groups()->sync($request->group_ids);

            DB::commit();
            return $this->responseSuccess($deviceError);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @return Application|Factory|View
     */
    public function show($id)
    {
        $errorGroup = DeviceErrorGroup::query()->with(['groups.products' => function($q) {
            $q->with('brand', 'manufacture');
        }, 'deviceErrors'])->find($id);

        $errorGroup->groupIds = $errorGroup->groups()->pluck('groups.id')->toArray();

        return view($this->view . '.show', compact('errorGroup'));
    }

    /**
     * @return Application|Factory|View
     */
    public function edit($id)
    {
        $errorGroup = DeviceErrorGroup::query()->with(['groups.products' => function($q) {
            $q->with('brand', 'manufacture');
        }, 'deviceErrors'])->find($id);

        $errorGroup->groupIds = $errorGroup->groups()->pluck('groups.id')->toArray();

        return view($this->view . '.edit', compact('errorGroup'));
    }

    /**
     * @param $id
     * @param DeviceErrorGroupController $request
     * @return JsonResponse
     */
    public function update(DeviceErrorGroupStoreRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $errorGroup = DeviceErrorGroup::findOrFail($id);
            $errorGroup->name = $request->name;
            $errorGroup->save();

            if(count($request->deviceErrors)) {
                $errorGroup->deviceErrors()->delete();

                $deviceErrors = $request->deviceErrors;
                foreach ($deviceErrors as $err) {
                    $deviceError = new DeviceError();
                    $deviceError->name = $err['name'];
                    $deviceError->recipe_work_norm = @$err['recipe_work_norm'] ?? null;
                    $deviceError->description = $err['description'];
                    $deviceError->reason = $err['reason'];
                    $deviceError->solution = $err['solution'];
                    $deviceError->group_error_id = $errorGroup->id;
                    $deviceError->save();
                }
            }

            $errorGroup->groups()->sync($request->group_ids);

            DB::commit();
            return $this->responseSuccess($deviceError);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @return \Illuminate\Http\RedirectResponse
     */
    public function delete($id)
    {
        /** check nếu phiếu lỗi này tồn tại ở một nơi nào đó => status -> 2 (khóa) */

        $deviceErrorGroup = DeviceErrorGroup::findOrFail($id);
        $deviceErrorGroup->deviceErrors()->delete();
        DeviceErrorHasGroup::query()->where('device_error_group_id', $deviceErrorGroup->id)->delete();
        $deviceErrorGroup->delete();

        $message = array(
            "message" => "Xóa thành công!",
            "alert-type" => "success"
        );

        return redirect()->route('deviceErrorGroup.index')->with($message);
    }

    public function getListByGroup($id) {
        $deviceErrorGroupIds = DeviceErrorHasGroup::query()->where('group_id', $id)->pluck('device_error_group_id')->toArray();
        $deviceErrorGroups = DeviceErrorGroup::query()->with('deviceErrors')
            ->whereIn('id', $deviceErrorGroupIds)->get();

        return $this->responseSuccess($deviceErrorGroups);
    }
}
