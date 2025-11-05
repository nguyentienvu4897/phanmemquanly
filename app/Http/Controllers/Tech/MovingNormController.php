<?php

namespace App\Http\Controllers\Tech;

use Illuminate\Http\Request;
use Response;
use App\Product;
use App\Model\Tech\MovingNorm as ThisModel;
use Yajra\DataTables\DataTables;
use Illuminate\Validation\Rule;
use Validator;
use stdClass;
use DB;
use Auth;
use \Carbon\Carbon;
use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;

class MovingNormController extends Controller
{
    use ResponseTrait;

    protected $view = 'tech.moving_norms';
    protected $route = 'MovingNorm';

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
            ->editColumn('updated_by', function ($object) {
                return $object->employee->fullname;
            })
            ->editColumn('company', function ($object) {
                return $object->company->name;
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
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function store(Request $request) {
        $rule = [
            'company_id' => 'required|exists:companies,id|unique:moving_norms',
            'coefficient' => 'required|numeric|min:0|not_in:0|max:99',
            'suburban_salary' => 'required|numeric|min:0|max:999999999',
            'move_support' => 'required|numeric|min:0|max:999999999',
            'hotel_support_ticket_1' => 'required|numeric|min:0|max:999999999',
            'hotel_support_ticket_2' => 'required|numeric|min:0|max:999999999',
            'hotel_support_no_ticket_1' => 'required|numeric|min:0|max:999999999',
            'hotel_support_no_ticket_2' => 'required|numeric|min:0|max:999999999',
            'fuel_support' => 'required|numeric|min:0|max:999999999',
            'non_contracting_price' => 'required|numeric|min:0|max:999999999',
            't7_support' => 'required|numeric|min:0|max:999999999',
            'cn_support' => 'required|numeric|min:0|max:999999999',
            'roads' => 'required|array|min:1',
            'roads.*.road_id' => 'required|exists:roads,id',
            'roads.*.km' => 'required|numeric|min:0|not_in:0|max:999999',
            'roads.*.transport_types' => 'required|array|min:1',
            'roads.*.transport_types.*.transport_type_id' => 'required|exists:transport_types,id',
            'roads.*.transport_types.*.hour' => 'required|numeric|min:0|not_in:0|max:999999',
            'roads.*.transport_types.*.ticket_price' => 'nullable|numeric|min:0|max:999999999',
        ];

        $translate = [
            'roads.min' => 'Bắt buộc phải chọn',
            'roads.*.transport_types.min' => 'Bắt buộc phải chọn',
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
            $object = new ThisModel();
            $object->company_id = $request->company_id;
            $object->coefficient = $request->coefficient;
            $object->move_support = $request->move_support;
            $object->suburban_salary = $request->suburban_salary;
            $object->hotel_support_ticket_1 = $request->hotel_support_ticket_1;
            $object->hotel_support_ticket_2 = $request->hotel_support_ticket_2;
            $object->hotel_support_no_ticket_1 = $request->hotel_support_no_ticket_1;
            $object->hotel_support_no_ticket_2 = $request->hotel_support_no_ticket_2;
            $object->fuel_support = $request->fuel_support;
            $object->non_contracting_price = $request->non_contracting_price;
            $object->t7_support = $request->t7_support;
            $object->cn_support = $request->cn_support;
            $object->save();

            $object->syncRoads($request->roads);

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
            'coefficient' => 'required|numeric|min:0|not_in:0|max:99',
            'suburban_salary' => 'required|numeric|min:0|max:999999999',
            'move_support' => 'required|numeric|min:0|max:999999999',
            'hotel_support_ticket_1' => 'required|numeric|min:0|max:999999999',
            'hotel_support_ticket_2' => 'required|numeric|min:0|max:999999999',
            'hotel_support_no_ticket_1' => 'required|numeric|min:0|max:999999999',
            'hotel_support_no_ticket_2' => 'required|numeric|min:0|max:999999999',
            'fuel_support' => 'required|numeric|min:0|max:999999999',
            'non_contracting_price' => 'required|numeric|min:0|max:999999999',
            't7_support' => 'required|numeric|min:0|max:999999999',
            'cn_support' => 'required|numeric|min:0|max:999999999',
            'roads' => 'required|array|min:1',
            'roads.*.road_id' => 'required|exists:roads,id',
            'roads.*.km' => 'required|numeric|min:0|not_in:0|max:999999',
            'roads.*.transport_types' => 'required|array|min:1',
            'roads.*.transport_types.*.transport_type_id' => 'required|exists:transport_types,id',
            'roads.*.transport_types.*.hour' => 'required|numeric|min:0|not_in:0|max:999999',
            'roads.*.transport_types.*.ticket_price' => 'nullable|numeric|min:0|max:999999999',
        ];

        $translate = [
            'roads.min' => 'Bắt buộc phải chọn',
            'roads.*.transport_types.min' => 'Bắt buộc phải chọn',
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

        DB::beginTransaction();
        try {
            $object->coefficient = $request->coefficient;
            $object->move_support = $request->move_support;
            $object->suburban_salary = $request->suburban_salary;
            $object->hotel_support_ticket_1 = $request->hotel_support_ticket_1;
            $object->hotel_support_ticket_2 = $request->hotel_support_ticket_2;
            $object->hotel_support_no_ticket_1 = $request->hotel_support_no_ticket_1;
            $object->hotel_support_no_ticket_2 = $request->hotel_support_no_ticket_2;
            $object->fuel_support = $request->fuel_support;
            $object->non_contracting_price = $request->non_contracting_price;
            $object->t7_support = $request->t7_support;
            $object->cn_support = $request->cn_support;
            $object->save();

            $object->syncRoads($request->roads);

            $json->success = true;
            $json->message = "Thao tác thành công";

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function getDetail(Request $request) {
        if (!$request->road_id || !$request->transport_type_id) return $this->responseErrors('Thiếu thông tin');
        $object = ThisModel::where('company_id', Auth::user()->info->company_id)->first();
        if (!$object) return $this->responseErrors('Chưa có định mức công đi lại');
        return $this->responseSuccess(ThisModel::getDetail($object->id, $request->road_id, $request->transport_type_id));
    }

	public function getData(Request $request) {
        $object = ThisModel::where('company_id', Auth::user()->info->company_id)->first();
        if (!$object) return $this->responseErrors('Chưa có định mức công đi lại');
        return $this->responseSuccess($object);
    }
}
