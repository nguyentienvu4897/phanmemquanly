<?php

namespace App\Http\Controllers\Warehouse;

use App\Http\Traits\ResponseTrait;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Model\Warehouse\Space as ThisModel;
use App\Model\Warehouse\Position;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Validator;
use DB;
use \stdClass;
use Response;
use \Carbon\Carbon;

class SpacesController extends Controller
{
    use ResponseTrait;

    protected $view = 'warehouse.spaces';
    public function create(Request $request) {
        return view($this->view.'.create');
    }

    public function edit(Request $request, $id) {
        $space = ThisModel::where('id', $id)
            ->with([
                'positions' => function($q) {
                    $q->select(['id', 'space_id']);
                }
            ])
            ->firstOrFail();
        $space->warehouse_id = $space->row->house->warehouse_id;
        $space->house_id = $space->row->house->id;
        return view($this->view.'.edit', compact(['space']));
    }

    public function index() {
        return view($this->view.'.index2');
    }

    // Hàm phân trang, search cho datatable
	public function searchData(Request $request)
	{
		$spaces = ThisModel::searchByFilter($request);

        return Datatables::of($spaces)
            ->editColumn('updated_at', function ($space) {
                return $space->last_updated;
            })
            ->editColumn('created_by', function ($space) {
                return $space->employee->fullname;
            })
            ->addColumn('warehouse', function ($space) {
                return $space->warehouse->name;
            })
            ->addColumn('house', function ($space) {
                return $space->house->name;
            })
            ->editColumn('row', function ($space) {
                return $space->row->name;
            })
            ->addColumn('action', function ($space) {
                $result = '';
                $result = $result.'<a href="'.route('space.edit', $space->id).'" class="btn btn-mini btn-success" title="Sửa"><i class="fa fa-pencil"></i></a> ';
                if ($space->canDelete()) {
                    $result = $result.'<a href="'.route('space.delete', $space->id).'" class="btn btn-mini btn-danger delete" title="Xóa"><i class="fa fa-trash"></i></a> ';
                }
                return $result;
            })
            ->rawColumns(['code', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function store(Request $request) {
        $rule = [
            'name' => [
                'required', 'max:255',
                Rule::unique('spaces')->where(function ($query) use ($request) {
                    return $query->where('row_id', $request->row_id);
                }),
            ],
            'code' => [
                'required', 'max:255',
                Rule::unique('spaces')->where(function ($query) use ($request) {
                    return $query->where('row_id', $request->row_id);
                }),
            ],
            'row_id' => 'required|exists:rows,id',
        ];

        $translate =
            [
                'name.required' => 'Bắt buộc phải nhập',
                'name.max' => 'Không được vượt quá 255 ký tự',
                'name.unique' => 'Đã tồn tại trên hệ thống',
                'code.required' => 'Bắt buộc phải nhập',
                'code.unique' => 'Đã tồn tại trên hệ thống',
                'code.max' => 'Không được vượt quá 255 ký tự',
                'row_id.required' => 'Bắt buộc phải nhập',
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

        DB::beginTransaction();
        try {
            $space = new ThisModel();
            $space->code = $request->code;
            $space->name = $request->name;
            $space->description = $request->description;
            $space->row_id = $request->row_id;
            $space->save();

            $json->success = true;
            $json->message = "Tạo thành công";

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function update(Request $request, $id) {
        $space = ThisModel::findOrFail($id);
        $rule = [
            'name' => [
                'required', 'max:255',
                Rule::unique('spaces')->where(function ($query) use ($space) {
                    return $query->where('row_id', $space->row_id);
                })->ignore($id),
            ],
            'code' => [
                'required', 'max:255',
                Rule::unique('spaces')->where(function ($query) use ($space) {
                    return $query->where('row_id', $space->row_id);
                })->ignore($id),
            ],
        ];
        $translate =
            [
                'name.required' => 'Bắt buộc phải nhập',
                'name.max' => 'Không được vượt quá 255 ký tự',
                'name.unique' => 'Đã tồn tại trên hệ thống',
                'code.required' => 'Bắt buộc phải nhập',
                'code.unique' => 'Đã tồn tại trên hệ thống',
                'code.max' => 'Không được vượt quá 255 ký tự',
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
            $json->message = "Sửa thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {

            $space->code = $request->code;
            $space->name = $request->name;
            $space->description = $request->description;
            $space->save();

            $json->success = true;
            $json->message = "Sửa thành công";

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function delete($id) {
        $object = ThisModel::findOrFail($id);
        if(!$object->canDelete()) {
            $message = array(
                "message" => "Không thể xóa!",
                "alert-type" => "warning"
            );
            return redirect()->route('space.index')->with($message);
        }

        DB::beginTransaction();
        try {
            $object->delete();

            $message = array(
                "message" => "Xóa thành công!",
                "alert-type" => "success"
            );

            DB::commit();
            return redirect()->route('space.index')->with($message);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function searchSpacesByKeyword(Request $request)
    {
        $positions = ThisModel::searchByKeyWord($request->keywords);

        return $this->responseSuccess($positions);
    }

}
