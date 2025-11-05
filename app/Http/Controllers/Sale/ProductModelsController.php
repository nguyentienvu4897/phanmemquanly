<?php

namespace App\Http\Controllers\Sale;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Mockery\Exception;
use Response;
use App\Model\Product\ProductModel;
use Yajra\DataTables\DataTables;
use Validator;
use \stdClass;
use Auth;
use DB;
use \Carbon\Carbon;
use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;

class ProductModelsController extends Controller {
    use ResponseTrait;

    public function index() {
        return view('sale.product_models.index');
    }

    // Hàm phân trang, search cho datatable.
    public function searchData(Request $request)
    {
        $models = ProductModel::select([
            'id',
            'name',
            'status',
            'created_by',
            'updated_by',
            'created_at',
            'updated_at'
        ]);

        if (empty($request->get('order'))) {
            $models = $models->orderBy('created_at', 'DESC');
        }

        return Datatables::of($models)
            ->editColumn('created_by', function ($model) {
                return $model->employee->fullname;
            })
            ->editColumn('created_at', function ($model) {
                return $model->last_updated;
            })
            ->addColumn('action', function ($model) {
                return '<a href="javascript:void(0)" title="Sửa model" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="'. route('model.delete', $model->id) .'" title="Xóa model" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
            })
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
                    // 'regex:/^[a-zA-Z0-9\-\/\s\+\(\)\.\&]+$/',
                    'unique:product_models'
                ],
            ],
            [
                'name.required' => 'Bắt buộc phải nhập',
                'name.unique' => 'Đã tồn tại trên hệ thống',
                'name.max' => 'Chỉ nhập tối đa 255 ký tự',
                'name.regex' => 'Không hợp lệ'
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo model thất bại!";
            return Response::json($json);
        }

        $model = new ProductModel();

        $model->name = $request->name;
        $model->status = 1;
        $model->save();

        $json->success = true;
        $json->message = "Tạo model thành công!";
        $json->data = $model;
        return Response::json($json);
    }

    public function update(Request $request, $id)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => [
                    'required',
                    'max:255',
                    // 'regex:/^[a-zA-Z0-9\-\/\s\+\(\)\.\&]+$/',
                    Rule::unique('product_models')->ignore($id),
                ],
                'status' => 'required|numeric|in:0,1'
            ],
            [
                'name.required' => 'Bắt buộc phải nhập',
                'name.unique' => 'Đã tồn tại trên hệ thống',
                'name.max' => 'Chỉ nhập tối đa 255 ký tự',
                'name.regex' => 'Không hợp lệ',
                'status.required' => 'Bắt buộc phải nhập',
                'status.numeric' => 'Không hợp lệ',
                'status.in' => 'Không hợp lệ',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa model thất bại!";
            return Response::json($json);
        }

        $model = ProductModel::findOrFail($id);
        $model->name = $request->name;
        $model->status = $request->status;
        $model->save();

        $json->success = true;
        $json->message = "Cập nhật model thành công!";
        return Response::json($json);
    }

    public function delete($id)
    {
        $model = ProductModel::findOrFail($id);
        if (!$model->canDelete()) {
            $message = array(
                "message" => "Model đã được sử dụng!",
                "alert-type" => "warning"
            );
            return redirect()->route('model.index')->with($message);
        }
        $model->status = 0;
        $model->save();

        $message = array(
            "message" => "Xóa model thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('model.index')->with($message);
    }

    public function search(Request $request) {
        $json = new stdClass;
        $json->success = true;
        $models = ProductModel::where('status', 1);
        if (!empty($request->search)) {
            $models = $models->where('name', 'like', '%'.$request->search.'%');
        }
        $models = $models->select(['id', 'name as text'])->orderBy('name', 'ASC')->limit(30)->get();
        $json->data = $models;
        return Response::json($json);
    }
}
