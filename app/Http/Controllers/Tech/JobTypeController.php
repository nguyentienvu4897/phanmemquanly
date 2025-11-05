<?php

namespace App\Http\Controllers\Tech;

use Illuminate\Http\Request;
use Response;
use App\Model\Tech\JobType as ThisModel;
use App\Model\Common\Version;
use Yajra\DataTables\DataTables;
use Illuminate\Validation\Rule;
use Validator;
use stdClass;
use DB;
use Auth;
use App\Http\Controllers\Controller;

class JobTypeController extends Controller
{
    protected $view = 'tech.job_types';
    protected $route = 'JobType';

    public function index()
    {
        return view($this->view.'.index');
    }

    public function searchData(Request $request)
    {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('updated_by', function ($object) {
                return $object->employee_update->fullname;
            })
            ->editColumn('updated_at', function ($object) {
                return \Carbon\Carbon::parse($object->updated_at)->format('d/m/Y');
            })
            ->addColumn('action', function ($object) {
                $result = '';
                $result .= '<a href="javascript:void(0)" title="Sửa" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ';
                if ($object->canDelete()) $result .= '<a href="'. route($this->route.'.delete', $object->id) .'" title="Xóa" class="btn btn-mini btn-danger confirm"><i class="fa fa-remove"></i></a>';
                $result .= '<a href="'. route($this->route.'.history', $object->id) .'" title="Xóa" class="btn btn-mini btn-info"><i class="fa fa-history"></i></a>';
                return $result;
            })
            ->addIndexColumn(['action'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => [
                    'required',
                    'max:90',
                    'unique:job_types,name'
                ],
            ],
            [
                'name.max' => 'Không quá 90 ký tự',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo thất bại!";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
            $object = new ThisModel();

            $object->name = $request->name;

            $object->save();

            DB::commit();

            $json->success = true;
            $json->message = "Tạo thành công !";
            $json->data = $object;
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            $json->success = false;
            $json->message = "Có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    public function update(Request $request, $id)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => [
                    'required',
                    'max:90',
                    'unique:job_types,name,'.$id,
                ],
            ],
            [
                'name.max' => 'Không quá 90 ký tự',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa thất bại!";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
            $object = ThisModel::findOrFail($id);
            $version = $object->createVersion();

            $object->name = $request->name;

            $object->saveHistory($version->id);
            $object->save();

            if (!count($version->histories)) $version->delete();

            DB::commit();
            $json->success = true;
            $json->message = "Cập nhật thành công!";
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            $json->success = false;
            $json->message = "Có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    public function delete($id)
    {
        $object = ThisModel::findOrFail($id);
        if ($object->canDelete()) {
            $object->delete();

            $message = array(
                "message" => "Xóa thành công!",
                "alert-type" => "success"
            );
        } else {
            $message = array(
                "message" => "Không thể xóa!",
                "alert-type" => "warning"
            );
        }

        return redirect()->route($this->route.'.index')->with($message);
    }

    public function history($id)
    {
        $object = ThisModel::findOrFail($id);

        $versions = getVersions($id, ThisModel::class);

        return view($this->view.'.history',  compact(['versions', 'object']));
    }
}
