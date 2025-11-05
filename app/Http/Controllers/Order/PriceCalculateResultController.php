<?php

namespace App\Http\Controllers\Order;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Model\Order\PriceCalculateResult as ThisModel;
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

class PriceCalculateResultController extends Controller
{
	protected $view = 'orders.price_calculate_results';
	protected $route = 'PriceCalculateResult';

    public function index(Request $request)
    {
		$type = $request->type ?: 'index';
        return view($this->view.'.index', compact(['type']));
    }

    public function searchData(Request $request)
    {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
			->editColumn('price_asking_request', function ($object) {
				return '<a href="'.route('PriceAskingRequest.show', $object->price_asking_request_id).'">'.$object->price_asking_request->code.'</a>';
			})
			->editColumn('price_calculate_request', function ($object) {
				return '<a href="'.route('PriceCalculateRequest.show', $object->price_calculate_request_id).'">'.$object->price_calculate_request->code.'</a>';
			})
			->editColumn('price_calculate', function ($object) {
				return '<a href="'.route('PriceCalculate.show', $object->price_calculate_id).'">'.$object->price_calculate->code.'</a>';
			})
			->editColumn('created_at', function ($object) {
				return Carbon::parse($object->created_at)->format("d/m/Y");
			})
			->editColumn('created_by', function ($object) {
				return $object->employee_create->fullname;
			})
			->editColumn('requester', function ($object) {
				return $object->requester->fullname;
			})
			->addColumn('action', function ($object) {
				$result = '<div class="btn-group btn-action">
				<button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
				<i class = "fa fa-cog"></i>
				</button>
				<div class="dropdown-menu">';
				// $result = $result. ' <a href="'.route($this->route.'.print', $object->id).'"  class="dropdown-item" title="In"><i class="fa fa-angle-right"></i> In</a>';
				$result = $result. '</div></div>';
				return $result;
			})
			->rawColumns(['price_asking_request', 'price_calculate_request', 'action', 'price_calculate'])
			->addIndexColumn()
			->make(true);
    }

	public function show(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        return view($this->view.'.show', compact(['object', 'data']));
    }
}
