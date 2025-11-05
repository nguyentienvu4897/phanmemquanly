<?php

namespace App\Http\Controllers\Order;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Model\Order\PriceCalculate as ThisModel;
use App\Model\Order\PriceCalculateRequest;
use App\Model\Order\PriceAskingRequest;
use Validator;
use \stdClass;
use Response;
use Auth;
use Rap2hpoutre\FastExcel\FastExcel;
use PDF;
use App\Model\Common\Company;
use App\Http\Controllers\Controller;
use \Carbon\Carbon;
use Illuminate\Database\QueryException;

class PriceCalculateController extends Controller
{
	protected $view = 'orders.price_calculates';
	protected $route = 'PriceCalculate';

    public function index(Request $request)
    {
		$type = $request->type ?: 'index';
        return view($this->view.'.index', compact(['type']));
    }

    public function searchData(Request $request)
    {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
			->editColumn('code', function ($object) {
				return '<a href="'.route($this->route.'.show', $object->id).'">'.$object->code.'</a>';
			})
			->editColumn('price_calculate_request', function ($object) {
				return '<a href="'.route('PriceCalculateRequest.show', $object->price_calculate_request_id).'">'.$object->price_calculate_request->code.'</a>';
			})
			->editColumn('created_at', function ($object) {
				return Carbon::parse($object->created_at)->format("d/m/Y");
			})
			->editColumn('created_by', function ($object) {
				return $object->employee_create->fullname;
			})
			->editColumn('status', function ($object) {
				return getStatus($object->status, ThisModel::STATUSES);
			})
			->addColumn('action', function ($object) {
				$result = '<div class="btn-group btn-action">
				<button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
				<i class = "fa fa-cog"></i>
				</button>
				<div class="dropdown-menu">';
				// $result = $result. ' <a href="'.route($this->route.'.print', $object->id).'"  class="dropdown-item" title="In"><i class="fa fa-angle-right"></i> In</a>';
				if ($object->canEdit()) {
					$result = $result. ' <a href="'.route($this->route.'.edit', $object->id).'"  class="dropdown-item" title="Sửa yêu cầu"><i class="fa fa-angle-right"></i> Sửa</a>';
				}
				$result = $result. '</div></div>';
				return $result;
			})
			->rawColumns(['code', 'status', 'action', 'price_calculate_request'])
			->addIndexColumn()
			->make(true);
    }

	public function create(Request $request) {
        return view($this->view.'.create', compact([]));
    }

    public function edit(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $data = ThisModel::getDataForEdit($id);
        return view($this->view.'.edit', compact(['object', 'data']));
    }

	public function show(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        return view($this->view.'.show', compact(['object', 'data']));
    }

    public function store(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
				'price_calculate_request_id' => 'required|exists:price_calculate_requests,id',
				'exchange_rate' => 'required|numeric|min:0|not_in:0|max:999999999999',
				'products.*.product_id' => 'required|exists:products,id',
                'products.*.unit_id' => 'required|exists:units,id',
				'products.*.supplier_price' => 'required|numeric|min:0|max:999999999999',
				'products.*.other_cost' => 'required|numeric|min:0|max:999999999999',
				'products' => 'required|array|min:1',
				'products.*.costs' => 'nullable|array|min:0',
				'products.*.costs.*.cost_id' => 'required|exists:costs,id',
				'products.*.costs.*.value' => 'required_if:products.*.chosen,true|nullable|numeric|min:0|max:999999',

				'products.*.prices' => 'required|array|min:1',
                'products.*.prices.*.price_type_id' => 'required|exists:price_types,id',
                'products.*.prices.*.coefficient' => 'required_if:products.*.chosen,true|nullable|numeric|min:0|max:100|not_in:100',
                'products.*.prices.*.price' => 'required_if:products.*.chosen,true|nullable|numeric|min:0|max:999999999999',
                'products.*.prices.*.sale_max_percent' => 'nullable|numeric|min:0|max:100',
                'products.*.prices.*.expected_prices' => 'nullable|array|min:1|max:1',
                'products.*.prices.*.expected_prices.*.price' => 'required_if:products.*.chosen,true|nullable|numeric|min:0|max:999999999999',
                'products.*.prices.*.expected_prices.*.coefficient' => 'required_if:products.*.chosen,true|nullable|numeric|min:0|max:99',
                'products.*.prices.*.expected_prices.*.sale_max_percent' => 'nullable|numeric|min:0|max:100',
                'products.*.prices.*.expected_prices.*.effect_date' => 'required_if:products.*.chosen,true|nullable|date|after:today',

				'status' => 'required|in:1,3'
            ]
        );

        if ($validate->fails()) {
            return errorResponse("", $validate->errors());
        }

		$req = PriceCalculateRequest::findOrfail($request->price_calculate_request_id);
		if (!$req->canApprove()) return errorResponse("Yêu cầu không hợp lệ");

		DB::beginTransaction();
        try {
			$object = new ThisModel();
			$object->code = randomString(10);
			$object->price_calculate_request_id = $request->price_calculate_request_id;
			$object->currency = $req->currency;
			if ($object->is_foreign) {
				$object->exchange_rate = $request->exchange_rate;
			} else {
				$object->exchange_rate = 1;
			}
			$object->note = $request->note;
			$object->status = $request->status;
			$object->company_id = $req->company_id;
			$object->department_id = $req->department_id;
			$object->save();

			$object->generateCode();

			$object->syncProducts($request->products);

			$req->approve();

			if ($object->status == ThisModel::DA_DUYET) $object->approve();

			DB::commit();

            return successResponse();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
		$object = ThisModel::findOrFail($id);
		if (!$object->canEdit()) return errorResponse("Không có quyền");

        $validate = Validator::make(
            $request->all(),
            [
				'exchange_rate' => 'required|numeric|min:0|not_in:0|max:999999999999',
				'products.*.product_id' => 'required|exists:products,id',
                'products.*.unit_id' => 'required|exists:units,id',
				'products.*.supplier_price' => 'required|numeric|min:0|max:999999999999',
				'products.*.other_cost' => 'required|numeric|min:0|max:999999999999',
				'products' => 'required|array|min:1',
				'products.*.costs' => 'nullable|array|min:0',
				'products.*.costs.*.cost_id' => 'required|exists:costs,id',
				'products.*.costs.*.value' => 'required_if:products.*.chosen,true|nullable|numeric|min:0|max:999999',

				'products.*.prices' => 'required|array|min:1',
                'products.*.prices.*.price_type_id' => 'required|exists:price_types,id',
                'products.*.prices.*.coefficient' => 'required_if:products.*.chosen,true|nullable|numeric|min:0|max:100|not_in:100',
                'products.*.prices.*.price' => 'required_if:products.*.chosen,true|nullable|numeric|min:0|max:999999999999',
                'products.*.prices.*.sale_max_percent' => 'nullable|numeric|min:0|max:100',
                'products.*.prices.*.expected_prices' => 'nullable|array|min:1|max:1',
                'products.*.prices.*.expected_prices.*.price' => 'required_if:products.*.chosen,true|nullable|numeric|min:0|max:999999999999',
                'products.*.prices.*.expected_prices.*.coefficient' => 'required_if:products.*.chosen,true|nullable|numeric|min:0|max:99',
                'products.*.prices.*.expected_prices.*.sale_max_percent' => 'nullable|numeric|min:0|max:100',
                'products.*.prices.*.expected_prices.*.effect_date' => 'required_if:products.*.chosen,true|nullable|date|after:today',

				'status' => 'required|in:1,3'
            ]
        );

        if ($validate->fails()) {
            return errorResponse("", $validate->errors());
        }

		DB::beginTransaction();
        try {
			if ($object->is_foreign) {
				$object->exchange_rate = $request->exchange_rate;
			}
			$object->note = $request->note;
			$object->status = $request->status;
			$object->save();

			$object->syncProducts($request->products);

			if ($object->status == ThisModel::DA_DUYET) $object->approve();

			DB::commit();

            return successResponse();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

	public function print($id) {
        $object = ThisModel::where('id', $id)->firstOrFail();
        if (!$object->canView()) return view('not_found');
        $template = $object->print_template;
        return view('print', compact('template'));
    }
}
