<?php

namespace App\Http\Controllers\Tech;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Model\Product\Group;
use App\Model\Tech\Checksheet as ThisModel;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Validator;
use DB;
use \stdClass;
use Response;
use \Carbon\Carbon;

class ChecksheetController extends Controller
{
    protected $view = 'tech.checksheets';
    protected $route = 'Checksheet';

    public function create(Request $request) {
        return view($this->view.'.create');
    }

    public function edit(Request $request, $id) {
        $data = ThisModel::getDataForEdit($id);
        return view($this->view.'.edit', compact(['data']));
    }

    public function index() {
        return view($this->view.'.index');
    }

    // Hàm phân trang, search cho datatable
	public function searchData(Request $request)
	{
		$objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('created_by', function ($object) {
                return $object->employee->fullname;
            })
            ->editColumn('groups', function ($object) {
                $result = '';
                foreach($object->groups as $g) {
                    $result .= '<span class="btn btn-info mr-1 mb-1">'.$g->name.'</span>';
                }
                return $result;
            })
            ->editColumn('updated_at', function ($object) {
                return Carbon::parse($object->updated_at)->format('d/m/Y H:i');
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                $result = $result.' <a href="'.route($this->route.'.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                $result = $result.' <a href="'.route($this->route.'.delete', $object->id).'" class="dropdown-item confirm" title="Hủy"><i class="fa fa-angle-right"></i> Xóa</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'action', 'groups'])
            ->addIndexColumn()
            ->make(true);
    }

    public function store(Request $request) {
        $rule = [
            'groups' => 'required|array|min:1',
            'groups.*' => 'required|exists:groups,id',
            'details' => 'required|array|min:1',
            'details.*.content' => 'required',
            'details.*.items' => 'required|array|min:1',
            'details.*.items.*.content' => 'required',
            'details.*.items.*.type' => 'required|in:1,2',
        ];

        $translate = [
            'groups.min' => 'Bắt buộc phải chọn',
            'details.min' => 'Bắt buộc phải chọn',
            'details.*.items.min' => 'Bắt buộc phải chọn',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo thất bại!";
            return Response::json($json);
        }

        $group_valid = $this->validateGroups($request->groups);
        if (!$group_valid->success) {
            return Response::json($group_valid);
        }

        DB::beginTransaction();
        try {
            $object = new ThisModel();
            $object->code = randomString(10);
            $object->note = $request->note;
            $object->save();

            $object->generateCode();

            $object->syncDetails($request->details);
            $object->syncGroups($request->groups);

            $json->success = true;
            $json->message = "Thao tác thành công";

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function update(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);

        $rule = [
            'groups' => 'required|array|min:1',
            'groups.*' => 'required|exists:groups,id',
            'details' => 'required|array|min:1',
            'details.*.content' => 'required',
            'details.*.items' => 'required|array|min:1',
            'details.*.items.*.content' => 'required',
            'details.*.items.*.type' => 'required|in:1,2',
        ];

        $translate = [
            'groups.min' => 'Bắt buộc phải chọn',
            'details.min' => 'Bắt buộc phải chọn',
            'details.*.items.min' => 'Bắt buộc phải chọn',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa thất bại!";
            return Response::json($json);
        }

        $group_valid = $this->validateGroups($request->groups, $id);
        if (!$group_valid->success) {
            return Response::json($group_valid);
        }

        DB::beginTransaction();
        try {
            $object->note = $request->note;
            $object->save();

            $object->syncDetails($request->details);
            $object->syncGroups($request->groups);

            $json->success = true;
            $json->message = "Thao tác thành công";

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function delete($id) {
        $object = ThisModel::findOrFail($id);

        DB::beginTransaction();
        try {
            $object->delete();

            $message = array(
                "message" => "Xóa thành công!",
                "alert-type" => "success"
            );

            DB::commit();
            return redirect()->route($this->route.'.index')->with($message);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function validateGroups($groups, $id = null) {
        $json = new stdClass();
        $json->success = true;

        foreach($groups as $g) {
            $group = Group::findOrFail($g);
            if (($id && $group->checksheet_id != $id) || (!$id && $group->checksheet_id)) {
                $json->success = false;
                $json->message = "Nhóm ".$group->name." đã có checksheet";
                return $json;
            }
        }
        return $json;
    }
}
