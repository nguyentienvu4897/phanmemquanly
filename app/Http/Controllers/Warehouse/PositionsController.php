<?php

namespace App\Http\Controllers\Warehouse;

use App\Http\Traits\ResponseTrait;
use App\Model\Warehouse\Position;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Model\Warehouse\Space;
use App\Model\Warehouse\Position as ThisModel;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Validator;
use DB;
use \stdClass;
use Response;
use \Carbon\Carbon;

class PositionsController extends Controller
{
    use ResponseTrait;

    protected $view = 'warehouse.positions';
    public function create(Request $request) {
        return view($this->view.'.create');
    }

    public function edit(Request $request, $id) {
        $position = ThisModel::findOrFail($id);
        $position->row_id = $position->row ? $position->row->id : null;
        $position->house_id = $position->house ? $position->house->id : null;
        return view($this->view.'.edit', compact(['position']));
    }

    public function index() {
        return view($this->view.'.index');
    }

    // Hàm phân trang, search cho datatable
	public function searchData(Request $request)
	{
		$positions = ThisModel::searchByFilter($request);

        return Datatables::of($positions)
            ->editColumn('updated_at', function ($position) {
                return $position->last_updated;
            })
            ->editColumn('created_by', function ($position) {
                return $position->employee->fullname;
            })
            ->addColumn('warehouse', function ($position) {
                return $position->warehouse->name;
            })
            ->addColumn('house', function ($position) {
                return $position->house ? $position->house->name : '';
            })
            ->editColumn('row', function ($position) {
                return $position->row ? $position->row->name : '';
            })
            ->editColumn('space', function ($position) {
                return $position->space ? $position->space->name : '';
            })
            ->addColumn('action', function ($position) {
                $result = '';
                $result = $result.'<a href="'.route('position.edit', $position->id).'" class="btn btn-mini btn-success" title="Sửa"><i class="fa fa-pencil"></i></a> ';
                if ($position->canDelete()) {
                    $result = $result.'<a href="'.route('position.delete', $position->id).'" class="btn btn-mini btn-danger delete" title="Xóa"><i class="fa fa-trash"></i></a> ';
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
                Rule::unique('positions')->where(function ($query) use ($request) {
                    if ($request->type == 1) return $query->where('space_id', $request->space_id);
                    else return $query->where('warehouse_id', $request->warehouse_id)->where('space_id', null);
                }),
            ],
            'code' => [
                'required', 'max:255',
                Rule::unique('positions')->where(function ($query) use ($request) {
                    return $query->where('warehouse_id', $request->warehouse_id);
                }),
            ],
            'type' => 'required|in:1,2',
            'warehouse_id' => 'required|exists:warehouses,id',
        ];

        if ($request->type == 1) {
            $rule = array_merge($rule, [
                'space_id' => 'required|exists:spaces,id',
            ]);
        }

        $translate =
            [
                'name.required' => 'Bắt buộc phải nhập',
                'name.max' => 'Không được vượt quá 255 ký tự',
                'name.unique' => 'Đã tồn tại trên hệ thống',
                'code.required' => 'Bắt buộc phải nhập',
                'code.unique' => 'Đã tồn tại trên hệ thống',
                'code.max' => 'Không được vượt quá 255 ký tự',
                'warehouse_id.required' => 'Bắt buộc phải nhập',
                'space_id.required' => 'Bắt buộc phải nhập',
                'type.required' => 'Bắt buộc phải nhập',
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
            $position = new ThisModel();
            $position->code = $request->code;
            $position->name = $request->name;
            $position->description = $request->description;
            $position->warehouse_id = $request->warehouse_id;
            if ($request->type == 1) $position->space_id = $request->space_id;
            $position->save();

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
        $position = ThisModel::findOrFail($id);
        $rule = [
            'name' => [
                'required', 'max:255',
                Rule::unique('positions')->where(function ($query) use ($position) {
                    if ($position->space_id) return $query->where('space_id', $position->space_id);
                    else return $query->where('warehouse_id', $position->warehouse_id)->where('space_id', null);
                })->ignore($id),
            ],
            'code' => [
                'required', 'max:255',
                Rule::unique('positions')->where(function ($query) use ($position) {
                    return $query->where('warehouse_id', $position->warehouse_id);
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

            $position->code = $request->code;
            $position->name = $request->name;
            $position->description = $request->description;
            $position->save();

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
            return redirect()->route('position.index')->with($message);
        }

        DB::beginTransaction();
        try {
            $object->delete();

            $message = array(
                "message" => "Xóa thành công!",
                "alert-type" => "success"
            );

            DB::commit();
            return redirect()->route('position.index')->with($message);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function searchPositionsByKeyword(Request $request)
    {
        $positions = Position::searchByKeyWord($request->keywords);

        return $this->responseSuccess($positions);
    }
}
