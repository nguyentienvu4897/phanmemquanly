<?php

namespace App\Http\Controllers\Warehouse;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Mockery\Exception;
use Response;
use App\Model\Warehouse\WarehouseGroup;
use Yajra\DataTables\DataTables;
use Validator;
use \stdClass;
use Auth;
use DB;
use App\Http\Controllers\Controller;

class WarehouseGroupsController extends Controller {

    public function index()
    {
        return view('warehouse.warehouse_groups.index');
    }

    // Hàm phân trang, search cho datatable.
    public function searchData(Request $request)
    {
        $objects = WarehouseGroup::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('created_by', function ($object) {
                return $object->employee->fullname;
            })
            ->editColumn('created_at', function ($object) {
                return $object->last_updated;
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                $result = $result.' <a href="javascript:void(0)" class="dropdown-item edit" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                if ($object->canDelete()) {
                    $result = $result.' <a href="'.route('warehouseGroup.delete', $object->id).'" class="dropdown-item delete" title="Xóa"><i class="fa fa-angle-right"></i> Xóa</a>';
                }
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function store(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => [
                    'required',
                    'max:255',
                    Rule::unique('warehouse_groups')
                ],
                'company_id' => [
                    'required'
                ],
            ],
            [
                'name.required' => 'Bắt buộc phải nhập',
                'name.unique' => 'Đã tồn tại trên hệ thống',
                'name.max' => 'Nhập tối đa 255 ký tự',
                'company_id.required' => 'Bắt buộc phải nhập',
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
            $object = new WarehouseGroup();

            $object->name = $request->name;
            $object->company_id = $request->company_id;

            if($request->is_default == 'on') {
               $groupDefault = WarehouseGroup::query()->where(['company_id' => $request->company_id, 'is_default' => 1])->get();
               if($groupDefault->count()) {
                   foreach ($groupDefault as $group) {
                       $group->is_default = 0;
                       $group->save();
                   }
               }
            }

            $object->is_default = $request->is_default == 'on' ? 1 : 0;
            $object->save();

            DB::commit();
            $json->success = true;
            $json->message = "Tạo thành công!";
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
                    'max:255',
                    Rule::unique('warehouse_groups')->ignore($id),
                ],
                'company_id' => [
                    'required'
                ],
            ],
            [
                'name.required' => 'Bắt buộc phải nhập',
                'name.unique' => 'Đã tồn tại trên hệ thống',
                'name.max' => 'Nhập tối đa 255 ký tự',
                'company_id.required' => 'Bắt buộc phải nhập',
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
            $object = WarehouseGroup::findOrFail($id);
            $object->name = $request->name;
            $object->company_id = $request->company_id;
            $object->save();


            if($request->is_default == 'on') {
                $groupDefault = WarehouseGroup::query()->where(['company_id' => $request->company_id, 'is_default' => 1])->get();
                if($groupDefault->count()) {
                    foreach ($groupDefault as $group) {
                        $group->is_default = 0;
                        $group->save();
                    }
                }
            }

            $object->is_default = $request->is_default == 'on' ? 1 : 0;
            $object->save();
            DB::commit();
            $json->success = true;
            $json->message = "Sửa thành công!";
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
        $object = WarehouseGroup::findOrFail($id);
        if (!$object->canDelete()) {
            $message = array(
                "message" => "Không thể xóa!",
                "alert-type" => "warning"
            );
            return redirect()->back()->with($message);
        }

        $object->delete();
        $message = array(
            "message" => "Xóa thành công!",
            "alert-type" => "success"
        );
        return redirect()->back()->with($message);
    }
}
