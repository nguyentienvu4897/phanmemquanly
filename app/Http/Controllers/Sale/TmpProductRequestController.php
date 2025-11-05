<?php

namespace App\Http\Controllers\Sale;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Model\Product\TmpProductRequest as ThisModel;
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

class TmpProductRequestController extends Controller
{
	protected $view = 'sale.tmp_product_requests';
	protected $route = 'TmpProductRequest';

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
				$result = $result. ' <a href="'.route($this->route.'.print', $object->id).'"  class="dropdown-item" title="In"><i class="fa fa-angle-right"></i> In</a>';
				$result = $result. '</div></div>';
				return $result;
			})
			->rawColumns(['code', 'status', 'action'])
			->addIndexColumn()
			->make(true);
    }

	public function create(Request $request) {
        return view($this->view.'.create', compact([]));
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
				'products.*.tmp_product_id' => 'required|exists:tmp_products,id',
				'products' => 'required|array|min:1',
            ]
        );

        if ($validate->fails()) {
            return errorResponse("", $validate->errors());
        }

		DB::beginTransaction();
        try {
			$object = new ThisModel();
			$object->code = randomString(10);
			$object->note = $request->note;
			$object->save();

			$object->generateCode();

			$object->syncProducts($request->products);

			$object->send();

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
