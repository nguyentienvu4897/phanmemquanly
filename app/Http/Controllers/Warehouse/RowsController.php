<?php

namespace App\Http\Controllers\Warehouse;

use App\Http\Traits\ResponseTrait;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Model\Warehouse\Row as ThisModel;
use App\Model\Warehouse\House;
use App\Model\Warehouse\Space;
use App\Model\Warehouse\Position;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Validator;
use DB;
use \stdClass;
use Response;
use \Carbon\Carbon;

class RowsController extends Controller
{
    use ResponseTrait;

    protected $view = 'warehouse.rows';
    public function create(Request $request) {
        return view($this->view.'.create');
    }

    public function edit(Request $request, $id) {
        $row = ThisModel::where('id', $id)
            ->with([
                'spaces' => function($q) {
                    $q->select(['id', 'row_id']);
                }
            ])
            ->firstOrFail();
        $row->warehouse_id = $row->house->warehouse_id;
        return view($this->view.'.edit', compact(['row']));
    }

    public function index() {
        return view($this->view.'.index');
    }

    // Hàm phân trang, search cho datatable
	public function searchData(Request $request)
	{
		$rows = ThisModel::searchByFilter($request);

        return Datatables::of($rows)
            ->editColumn('updated_at', function ($row) {
                return $row->last_updated;
            })
            ->editColumn('created_by', function ($row) {
                return $row->employee->fullname;
            })
            ->addColumn('warehouse', function ($row) {
                return $row->warehouse->name;
            })
            ->editColumn('house', function ($row) {
                return $row->house->name;
            })
            ->addColumn('action', function ($row) {
                $result = '';
                $result = $result.'<a href="'.route('row.edit', $row->id).'" class="btn btn-mini btn-success" title="Sửa"><i class="fa fa-pencil"></i></a> ';
                if ($row->canDelete()) {
                    $result = $result.'<a href="'.route('row.delete', $row->id).'" class="btn btn-mini btn-danger delete" title="Xóa"><i class="fa fa-trash"></i></a> ';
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
                Rule::unique('rows')->where(function ($query) use ($request) {
                    return $query->where('house_id', $request->house_id);
                }),
            ],
            'code' => [
                'required', 'max:255',
                Rule::unique('rows')->where(function ($query) use ($request) {
                    return $query->where('house_id', $request->house_id);
                }),
            ],
            'house_id' => 'required|exists:houses,id',
            'num_spaces' => 'required|min:1|max:999',
            'num_positions' => 'required|min:1|max:999',
        ];

        $translate =
            [
                'name.required' => 'Bắt buộc phải nhập',
                'name.max' => 'Không được vượt quá 255 ký tự',
                'name.unique' => 'Đã tồn tại trên hệ thống',
                'code.required' => 'Bắt buộc phải nhập',
                'code.unique' => 'Đã tồn tại trên hệ thống',
                'code.max' => 'Không được vượt quá 255 ký tự',
                'house_id.required' => 'Bắt buộc phải nhập',
                'num_spaces.required' => 'Bắt buộc phải nhập',
                'num_spaces.min' => 'Bắt buộc phải nhập',
                'num_positions.required' => 'Bắt buộc phải nhập',
                'num_positions.min' => 'Bắt buộc phải nhập',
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
            $row = new ThisModel();
            $row->code = $request->code;
            $row->name = $request->name;
            $row->description = $request->description;
            $row->house_id = $request->house_id;
            $row->save();

            for ($i = 1; $i <= $request->num_spaces; $i++) {
                $space = new Space();
                $space->name = "Khoang ".$i;
                $space->code = "K".$i;
                $space->row_id = $row->id;
                $space->save();
                for ($j = 1; $j <= $request->num_positions; $j++) {
                    $position = new Position();
                    $position->name = "Tầng ".$j;
                    $position->code = $row->house->warehouse->code."-".$row->house->code."-".$row->code."-".$space->code."-T".$j;
                    $position->warehouse_id = $row->house->warehouse->id;
                    $position->space_id = $space->id;
                    $position->save();
                }
            }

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
        $row = ThisModel::findOrFail($id);
        $rule = [
            'name' => [
                'required', 'max:255',
                Rule::unique('rows')->where(function ($query) use ($row) {
                    return $query->where('house_id', $row->house_id);
                })->ignore($id),
            ],
            'code' => [
                'required', 'max:255',
                Rule::unique('rows')->where(function ($query) use ($row) {
                    return $query->where('house_id', $row->house_id);
                })->ignore($id),
            ],
        ];
        if (count($row->spaces) == 0) {
            $rule = array_merge($rule, [
                'num_spaces' => 'required|min:1|max:999',
                'num_positions' => 'required|min:1|max:999',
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
                'num_spaces.required' => 'Bắt buộc phải nhập',
                'num_spaces.min' => 'Bắt buộc phải nhập',
                'num_positions.required' => 'Bắt buộc phải nhập',
                'num_positions.min' => 'Bắt buộc phải nhập',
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
            $row->code = $request->code;
            $row->name = $request->name;
            $row->description = $request->description;
            $row->save();
            if (count($row->spaces) == 0 && $request->num_spaces && $request->num_positions) {
                for ($i = 1; $i <= $request->num_spaces; $i++) {
                    $space = new Space();
                    $space->name = "Khoang ".$i;
                    $space->code = "K".$i;
                    $space->row_id = $row->id;
                    $space->save();
                    for ($j = 1; $j <= $request->num_positions; $j++) {
                        $position = new Position();
                        $position->name = "Tầng ".$j;
                        $position->code = $row->house->warehouse->code."-".$row->house->code."-".$row->code."-".$space->code."-T".$j;
                        $position->warehouse_id = $row->house->warehouse->id;
                        $position->space_id = $space->id;
                        $position->save();
                    }
                }
            }

            DB::commit();
            $json->success = true;
            $json->message = "Sửa thành công";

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
            return redirect()->route('row.index')->with($message);
        }

        DB::beginTransaction();
        try {
            $object->delete();

            $message = array(
                "message" => "Xóa thành công!",
                "alert-type" => "success"
            );

            DB::commit();
            return redirect()->route('row.index')->with($message);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function searchRowsByKeyword(Request $request)
    {
        $rows = ThisModel::searchByKeyWord($request->keywords);

        return $this->responseSuccess($rows);
    }

}
