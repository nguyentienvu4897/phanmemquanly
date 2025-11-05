<?php

namespace App\Http\Controllers\Tech;

use Illuminate\Http\Request;
use Response;
use App\Product;
use App\Model\Tech\JobNorm as ThisModel;
use Yajra\DataTables\DataTables;
use Illuminate\Validation\Rule;
use Validator;
use stdClass;
use DB;
use Auth;
use App\Http\Controllers\Controller;

class JobNormController extends Controller
{
    protected $view = 'tech.job_norms';
    protected $route = 'JobNorm';

    public function index()
    {
        return view($this->view.'.index');
    }

    public function searchData(Request $request) {
        $json = new stdClass();
        $json->success = true;
        $json->draw = $request->draw;
        $products = Product::select(['id', 'name', 'model_id', 'code', 'manufacture_id', 'status'])
            ->with([
                'units' => function($q) use ($request) {
                    $select = [
                        'product_units.id', 'product_units.unit_id', 'product_units.product_id',
                        'product_units.is_base', 'product_units.unit_coefficient', 'units.name'];
                    $q->leftJoin('units', 'product_units.unit_id', '=', 'units.id')
                        ->orderBy('product_units.is_base', 'DESC')
                        ->orderBy('product_units.unit_coefficient', 'ASC')
                        ->select($select);
                },
                'manufacture' => function($q) {
                    $q->select(['id', 'name']);
                },
                'model' => function($q) {
                    $q->select(['id', 'name']);
                },
                'norms'
            ]);

        if (!empty($request->name)) {
            $products = $products->where('name', 'LIKE', '%'.$request->name.'%');
        }

        if (!empty($request->model)) {
            $products = $products->where('model_id', '=', $request->model);
        }

        if (!empty($request->code)) {
            $products = $products->where('code', 'LIKE', '%'.$request->code.'%');
        }

        if (!empty($request->manufacture)) {
            $products = $products->where('manufacture_id', $request->manufacture);
        }

        $products = $products->where('status', 1)->orderBy('name', 'ASC')->paginate($request->per_page, '', 'page', $request->current_page);

        $json->data = $products;
        return Response::json($json);
    }

    public function store(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'product_id' => 'required|exists:products,id',
                'job_type_id' => 'required|exists:job_types,id',
                'sp1' => 'required|numeric|min:0',
                'sp2' => 'required|numeric|min:0',
            ],
            [
                'sp1.min' => 'Không được nhập âm',
                'sp2.min' => 'Không được nhập âm',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo thất bại!";
            return Response::json($json);
        }

        $data_valid = $this->validateData($request);
        if (!$data_valid->success) {
            return Response::json($data_valid);
        }

        DB::beginTransaction();
        try {
            $object = new ThisModel();

            $object->product_id = $request->product_id;
            $object->job_type_id = $request->job_type_id;
            $object->sp1 = $request->sp1;
            $object->sp2 = $request->sp2;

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
                'product_id' => 'required|exists:products,id',
                'job_type_id' => 'required|exists:job_types,id',
                'sp1' => 'required|numeric|min:0',
                'sp2' => 'required|numeric|min:0',
            ],
            [
                'sp1.min' => 'Không được nhập âm',
                'sp2.min' => 'Không được nhập âm',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa thất bại!";
            return Response::json($json);
        }

        $data_valid = $this->validateData($request, $id);
        if (!$data_valid->success) {
            return Response::json($data_valid);
        }

        DB::beginTransaction();
        try {
            $object = ThisModel::findOrFail($id);
            $version = $object->createVersion();

            $object->job_type_id = $request->job_type_id;
            $object->sp1 = $request->sp1;
            $object->sp2 = $request->sp2;

            $object->saveHistory($version->id);
            $object->save();

            if (!count($version->histories)) $version->delete();

            DB::commit();
            $json->success = true;
            $json->message = "Cập nhật thành công!";
            $json->data = $object;
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            $json->success = false;
            $json->message = "Có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    private function validateData($data, $id = null) {
        $json = new stdClass();
        $json->success = true;
        $exist = ThisModel::where('product_id', $data->product_id)
            ->where('job_type_id', $data->job_type_id);
        if ($id) $exist = $exist->where('id', '!=', $id);
        $exist = $exist->first();
        if ($exist) {
            $json->success = false;
            $json->message = "Đã có dữ liệu với kiểu công việc này";
            return $json;
        }
        return $json;
    }

    public function history($id)
    {
        $object = ThisModel::findOrFail($id);

        $versions = getVersions($id, ThisModel::class);

        return view($this->view.'.history',  compact(['versions', 'object']));
    }
}
