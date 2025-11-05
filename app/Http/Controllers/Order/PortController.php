<?php

namespace App\Http\Controllers\Order;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Model\Order\Port as ThisModel;
use Validator;
use \stdClass;
use Response;
use Auth;
use Rap2hpoutre\FastExcel\FastExcel;
use PDF;
use App\Model\Common\Company;
use App\Http\Controllers\Controller;
use \Carbon\Carbon;
use Illuminate\Database\QueryException;

class PortController extends Controller
{
	protected $view = 'orders.ports';
	protected $route = 'Port';

    public function index()
    {
        return view($this->view.'.index', compact([]));
    }

    public function searchData(Request $request)
    {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('updated_by', function ($object) {
                return $object->employee->fullname;
            })
			->editColumn('updated_at', function ($object) {
                return $object->last_updated;
            })
			->editColumn('status', function($object) {
				return getStatus($object->status, ThisModel::STATUSES);
			})
            ->editColumn('group_end_port_name', function($object) {
                if ($object->group_end_port == 1) {
                    return 'Hà Nội';
                } else if ($object->group_end_port == 2) {
                    return 'Hồ Chí Minh';
                } else {
                    return '';
                }
			})
            ->editColumn('is_end_port', function($object) {
                return (bool) $object->is_end_port;
			})
            ->editColumn('is_end_port_html', function($object) {
                $result = '<div class="border-checkbox-section my-auto mr-3" title="Là cảng đến">';
                $result .= '<div class="border-checkbox-group border-checkbox-group-primary">';
                $result .= '<input class="border-checkbox" type="checkbox" '.($object->is_end_port ? 'checked' : '') .' />';
                $result .= '<label class="border-checkbox-label m-0"></label>';
                $result .= '</div></div>';
                return $result;
			})
            ->addColumn('action', function ($object) {
                $result = '';
                $result .= '<a href="javascript:void(0)" title="Sửa" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ';
                if ($object->status == ThisModel::ACTIVE) {
                    $result .= '<a href="'. route($this->route.'.lock', $object->id) .'" title="Xóa" class="btn btn-mini btn-danger confirm"><i class="fa fa-times"></i></a>';
                } else {
					$result .= '<a href="'. route($this->route.'.unlock', $object->id) .'" title="Mở Khóa" class="btn btn-mini btn-info confirm"><i class="fa fa-unlock"></i></a>';
				}
                return $result;
            })
            ->addIndexColumn()
            ->rawColumns(['status', 'action', 'is_end_port_html'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => 'required|max:255|unique:ports',
                'group_end_port' => 'required_if:is_end_port,1'
            ]
        );

        if ($validate->fails()) {
            return errorResponse("", $validate->errors());
        }

        $object = new ThisModel();
        $object->name = $request->name;
        $object->is_end_port = $request->is_end_port ? 1 : 0;
        $object->group_end_port = $request->group_end_port ?? 0;
        $object->status = ThisModel::ACTIVE;
        $object->save();

        return successResponse();
    }

    public function update(Request $request, $id)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => 'required|max:255|unique:ports,name,'.$id,
                'group_end_port' => 'required_if:is_end_port,1'
            ]
        );

        if ($validate->fails()) {
            return errorResponse("", $validate->errors());
        }

        $object = ThisModel::findOrFail($id);
        $object->name = $request->name;
        $object->is_end_port = $request->is_end_port ? 1 : 0;
        $object->group_end_port = $request->group_end_port ?? 0;
        $object->save();

        return successResponse();
    }

    public function lock($id)
    {
        $object = ThisModel::findOrFail($id);

		DB::beginTransaction();
		try {
			$object->delete();
			DB::commit();
		} catch (QueryException $e) {
            DB::rollBack();

			$object->status = ThisModel::LOCK;
			$object->save();
        }

		$message = array(
			"message" => "Thao tác thành công!",
			"alert-type" => "success"
		);

        return redirect()->route($this->route.'.index')->with($message);
    }

	public function unlock($id)
    {
        $object = ThisModel::findOrFail($id);

		$object->status = ThisModel::ACTIVE;
		$object->save();
		$message = array(
			"message" => "Thao tác thành công!",
			"alert-type" => "success"
		);

        return redirect()->route($this->route.'.index')->with($message);
    }
}
