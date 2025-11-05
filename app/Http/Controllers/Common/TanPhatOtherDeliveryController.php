<?php

namespace App\Http\Controllers\Common;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Mockery\Exception;
use Response;
use App\Model\Common\TanPhatOtherDelivery as ThisModel;
use Yajra\DataTables\DataTables;
use Validator;
use \stdClass;
use Auth;
use DB;
use App\Http\Controllers\Controller;

class TanPhatOtherDeliveryController extends Controller {

    public function index()
    {
        return view('common.tanphat_other_deliveries.index');
    }

    public function searchData(Request $request)
    {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('updated_by', function($object) {
                return $object->employee_update->fullname;
            })
            ->editColumn('company', function($object) {
                return $object->company->name;
            })
            ->editColumn('driver_salary', function($object) {
                return formatCurrency($object->driver_salary);
            })
            ->editColumn('fuel', function($object) {
                return formatCurrency($object->fuel);
            })
            ->editColumn('depreciation', function($object) {
                return formatCurrency($object->depreciation);
            })
            ->editColumn('bribery_cost', function($object) {
                return formatCurrency($object->bribery_cost);
            })
            ->addColumn('action', function ($object) {
                return '<a href="javascript:void(0)" title="Sửa" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="'. route('tanPhatOtherDelivery.delete', $object->id) .'" title="Xóa" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
            })
            ->addIndexColumn()
            ->make(true);
    }

    public function store(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'company_id' => [
                    'required',
                    'exists:companies,id',
                    Rule::unique('tanphat_other_deliveries')
                ],
                'driver_salary' => 'required|numeric|min:0',
                'fuel' => 'required|numeric|min:0',
                'depreciation' => 'required|numeric|min:0',
                'bribery_cost' => 'required|numeric|min:0',
            ],
            [
                'company_id.required' => 'Bắt buộc phải nhập',
                'company_id.unique' => 'Đã tồn tại trên hệ thống',
                'driver_salary.required' => 'Bắt buộc phải nhập',
                'fuel.required' => 'Bắt buộc phải nhập',
                'depreciation.required' => 'Bắt buộc phải nhập',
                'bribery_cost.required' => 'Bắt buộc phải nhập',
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

            $object->company_id = $request->company_id;
            $object->driver_salary = $request->driver_salary;
            $object->fuel = $request->fuel;
            $object->depreciation = $request->depreciation;
            $object->bribery_cost = $request->bribery_cost;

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
                'company_id' => [
                    'required',
                    'exists:companies,id',
                    Rule::unique('tanphat_other_deliveries')->ignore($id)
                ],
                'driver_salary' => 'required|numeric|min:0',
                'fuel' => 'required|numeric|min:0',
                'depreciation' => 'required|numeric|min:0',
                'bribery_cost' => 'required|numeric|min:0',
            ],
            [
                'company_id.required' => 'Bắt buộc phải nhập',
                'company_id.unique' => 'Đã tồn tại trên hệ thống',
                'driver_salary.required' => 'Bắt buộc phải nhập',
                'fuel.required' => 'Bắt buộc phải nhập',
                'depreciation.required' => 'Bắt buộc phải nhập',
                'bribery_cost.required' => 'Bắt buộc phải nhập',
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

            $object->company_id = $request->company_id;
            $object->driver_salary = $request->driver_salary;
            $object->fuel = $request->fuel;
            $object->depreciation = $request->depreciation;
            $object->bribery_cost = $request->bribery_cost;

            $object->save();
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
        $object->delete();

        return redirect()->route('tanPhatOtherDelivery.index')->with($message);
    }
}
