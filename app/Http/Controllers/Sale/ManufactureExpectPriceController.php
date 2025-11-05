<?php

namespace App\Http\Controllers\Sale;

use Illuminate\Http\Request;
use Response;
use App\Model\Product\ManufactureExpectPrice as ThisModel;
use App\Model\Product\ManufactureExpectPriceType;
use Yajra\DataTables\DataTables;
use Illuminate\Validation\Rule;
use Validator;
use stdClass;
use DB;
use Auth;
use App\Http\Controllers\Controller;
use \Carbon\Carbon;

class ManufactureExpectPriceController extends Controller
{
    protected $view = 'sale.manufacture_expect_prices';

    public function index()
    {
        return view($this->view.'.index');
    }

    // Hàm phân trang, search cho datatable.
    public function searchData(Request $request)
    {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->addColumn('action', function ($object) {
                return '<a href="'.route('manufactureExpectPrice.show', $object->id).'" title="Xem chi tiết" class="btn btn-mini btn-info"><i class="fa fa-info"></i></a>';
            })
            ->editColumn('manufacture', function ($object) {
                return $object->manufacture->name;
            })
            ->editColumn('effect_date', function ($object) {
                return Carbon::parse($object->effect_date)->format("d/m/Y");
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->rawColumns(['action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create()
    {
        return view($this->view.'.create');
    }

    public function show($id)
    {
        $object = ThisModel::where('id', $id)
            ->with([
                'except_products' => function($q) {
                    $q->select(['products.id', 'products.name', 'products.code']);
                },
                'types'
            ])->firstOrFail();
        return view($this->view.'.show', compact(['object']));
    }

    public function store(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'manufacture_id' => 'required|exists:manufactures,id',
                'effect_date' => 'required|date|after:today',
                'product_ids' => 'nullable|array|min:0',
                'product_ids.*' => 'required|exists:products,id',
                'types' => 'required|array|min:1',
                'types.*.change' => 'required|numeric|not_in:0',
                'types.*.sale_max_percent' => 'nullable|numeric|min:0',
            ],
            [
                'manufacture_id.required' => 'Bắt buộc phải nhập',
                'effect_date.required' => 'Bắt buộc phải nhập',
                'effect_date.after' => 'Không hợp lệ',
                'types.*.change.required' => 'Bắt buộc phải nhập',
                'types.*.change.not_in' => 'Bắt buộc phải nhập',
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

            $object->manufacture_id = $request->manufacture_id;
            $object->effect_date = $request->effect_date;

            $object->save();

            $object->except_products()->sync($request->product_ids);

            $object->syncTypes($request->types);

            $object->updateProducts();

            DB::commit();

            $json->success = true;
            $json->message = "Tạo thành công!";
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            $json->success = false;
            $json->message = "Có lỗi xảy ra!";
            return Response::json($json);
        }
    }
}
