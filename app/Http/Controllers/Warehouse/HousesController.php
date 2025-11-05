<?php

namespace App\Http\Controllers\Warehouse;

use App\Http\Traits\ResponseTrait;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Model\Warehouse\Row;
use App\Model\Warehouse\House as ThisModel;
use App\Model\Warehouse\Warehouse;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Validator;
use DB;
use \stdClass;
use Response;
use \Carbon\Carbon;

class HousesController extends Controller
{
    use ResponseTrait;

    protected $view = 'warehouse.houses';
    public function create(Request $request) {
        return view($this->view.'.create');
    }

    public function edit(Request $request, $id) {
        $house = ThisModel::where('id', $id)
            ->with([
                'rows' => function($q) {
                    $q->select(['id', 'house_id']);
                }
            ])
            ->firstOrFail();
        return view($this->view.'.edit', compact(['house']));
    }

    public function index() {
        return view($this->view.'.index');
    }

    // Hàm phân trang, search cho datatable
	public function searchData(Request $request)
	{
		$houses = ThisModel::searchByFilter($request);

        return Datatables::of($houses)
            ->editColumn('updated_at', function ($house) {
                return $house->last_updated;
            })
            ->editColumn('created_by', function ($house) {
                return $house->employee->fullname;
            })
            ->editColumn('warehouse', function ($house) {
                return $house->warehouse->name;
            })
            ->addColumn('action', function ($house) {
                $result = '';
                $result = $result.'<a href="'.route('house.edit', $house->id).'" class="btn btn-mini btn-success" title="Sửa"><i class="fa fa-pencil"></i></a> ';
                if ($house->canDelete()) {
                    $result = $result.'<a href="'.route('house.delete', $house->id).'" class="btn btn-mini btn-danger delete" title="Xóa"><i class="fa fa-trash"></i></a> ';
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
                Rule::unique('houses')->where(function ($query) use ($request) {
                    return $query->where('warehouse_id', $request->warehouse_id);
                }),
            ],
            'code' => [
                'required', 'max:255',
                Rule::unique('houses')->where(function ($query) use ($request) {
                    return $query->where('warehouse_id', $request->warehouse_id);
                }),
            ],
            'warehouse_id' => 'required|exists:warehouses,id',
            'num_rows' => 'required|min:1|max:999'
        ];

        $translate =
            [
                'name.required' => 'Bắt buộc phải nhập',
                'name.max' => 'Không được vượt quá 255 ký tự',
                'name.unique' => 'Đã tồn tại trên hệ thống',
                'code.required' => 'Bắt buộc phải nhập',
                'code.unique' => 'Đã tồn tại trên hệ thống',
                'code.max' => 'Không được vượt quá 255 ký tự',
                'warehouse_id.required' => 'Bắt buộc phải nhập',
                'num_rows.required' => 'Bắt buộc phải nhập',
                'num_rows.min' => 'Bắt buộc phải nhập',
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
            $house = new ThisModel();
            $house->code = $request->code;
            $house->name = $request->name;
            $house->description = $request->description;
            $house->warehouse_id = $request->warehouse_id;
            $house->save();

            for ($i = 1; $i <= $request->num_rows; $i++) {
                $row = new Row();
                $row->name = "Dãy ".$i;
                $row->code = "D".$i;
                $row->house_id = $house->id;
                $row->save();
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
        $house = ThisModel::findOrFail($id);
        $rule = [
            'name' => [
                'required', 'max:255',
                Rule::unique('houses')->where(function ($query) use ($house) {
                    return $query->where('warehouse_id', $house->warehouse_id);
                })->ignore($id),
            ],
            'code' => [
                'required', 'max:255',
                Rule::unique('houses')->where(function ($query) use ($house) {
                    return $query->where('warehouse_id', $house->warehouse_id);
                })->ignore($id),
            ],
            'num_rows' => 'nullable|min:1|max:999'
        ];

        if (count($house->rows) == 0) {
            $rule = array_merge($rule, [
                'num_rows' => 'required|min:1|max:999'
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
                'num_rows.required' => 'Bắt buộc phải nhập',
                'num_rows.min' => 'Bắt buộc phải nhập',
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
            $house->code = $request->code;
            $house->name = $request->name;
            $house->description = $request->description;
            $house->save();

            if (count($house->rows) == 0 && $request->num_rows) {
                for ($i = 1; $i <= $request->num_rows; $i++) {
                    $row = new Row();
                    $row->name = "Dãy ".$i;
                    $row->code = "D".$i;
                    $row->house_id = $house->id;
                    $row->save();
                }
            }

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
            return redirect()->route('house.index')->with($message);
        }

        DB::beginTransaction();
        try {
            $object->delete();

            $message = array(
                "message" => "Xóa thành công!",
                "alert-type" => "success"
            );

            DB::commit();
            return redirect()->route('house.index')->with($message);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function searchHouseByKeyword(Request $request)
    {
        $houses = ThisModel::searchByKeyWord($request->keywords);

        return $this->responseSuccess($houses);
    }
}
