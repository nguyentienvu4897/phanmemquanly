<?php

namespace App\Http\Controllers\Warehouse;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Model\Sale\Customer;
use App\Employee;
use Illuminate\Support\Facades\Redis;
use App\Model\Warehouse\Warehouse;
use App\Model\Warehouse\PrepickCancelRequest;
use App\Model\Warehouse\PrepickCancelRequestDetail;
use App\Model\Warehouse\PrepickCancel;
use App\Model\Warehouse\PrepickCancelDetail;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Validator;
use DB;
use \stdClass;
use Response;
use \Carbon\Carbon;
use App\Model\Common\ReportTemplate;
use App\CustomClasses\Report;
use App\Model\Common\Notification;
use App\Product;
use App\Model\Product\Brand;
use App\Model\Product\Manufacture;
use App\Model\Product\Group;
use App\Model\Product\Origin;
use App\Model\Product\ProductModel;
use App\Model\Product\Scope;
use App\Model\Product\Chapter;
use App\Model\Product\JobGroup;
use App\Model\Product\JobCluster;
use App\Model\Product\Barcode;
use App\Model\Product\ProductGroupClassify;

class PrepickCancelsController extends Controller
{
    public function index() {
        return view('warehouse.prepick_cancels.index', compact([]));
    }

    // Hàm phân trang, search cho datatable
	public function searchData(Request $request)
	{
		$objects = PrepickCancel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="'.route('prepickCancel.show', $object->id).'">'.$object->code.'</a>';
            })
            ->editColumn('prepick_cancel_request', function ($object) {
                return '<a href="'.route('prepickCancelRequest.show', $object->prepick_cancel_request->id).'">'.$object->prepick_cancel_request->code.'</a>';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('requester', function ($object) {
                return $object->prepick_cancel_request->employee_create->fullname;
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                // $result = $result.' <a href="'.route('prepickCancel.print', $object->id).'" class="dropdown-item" title="In"><i class="fa fa-angle-right"></i> In</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action', 'prepick_cancel_request'])
            ->addIndexColumn()
            ->make(true);
	}

    public function create(Request $request) {
        return view('warehouse.prepick_cancels.create', compact([]));
    }

    public function show(Request $request, $id) {
        $object = PrepickCancel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = PrepickCancel::getDataForShow($id);
        return view('warehouse.prepick_cancels.show', compact(['data', 'object']));
    }

    public function store(Request $request) {
        $rule = [
            'prepick_cancel_request_id' => 'required|exists:prepick_cancel_requests,id',
            'products' => 'required|array|min:1',
            'products.*.qty' => 'required|numeric|min:0|max:999999',
            'note' => 'nullable|max:255'
        ];

        $translate =
            [
                'prepick_cancel_request_id.required' => 'Bắt buộc phải chọn',
                'products.required' => 'Bắt buộc phải chọn',
                'products.array' => 'Không hợp lệ',
                'products.min' => 'Bắt buộc phải chọn',
                'products.*.qty.numeric' => 'Không hợp lệ',
                'products.*.qty.min' => 'Phải lớn hơn 0',
                'products.*.qty.max' => 'Không được vượt quá 6 chữ số',
                'products.*.qty.required' => 'Bắt buộc nhập',
                'note.max' => 'Không được vượt quá 255 ký tự',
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
            $parent = PrepickCancelRequest::findOrFail($request->prepick_cancel_request_id);
            if (!$parent->canApprove()) {
                $json->success = false;
                $json->message = "Không đủ quyền!";
                return Response::json($json);
            }
            $object = new PrepickCancel();
            $object->code = randomString(20);
            $object->prepick_cancel_request_id = $parent->id;
            $object->customer_id = $parent->customer_id;
            $object->status = 1;
            $object->note = $request->note;
            $object->company_id = Auth::user()->info->company_id;
            $object->save();

            $object->generateCode();

            if (!$object->validateProducts($request->products)) {
                DB::rollBack();
                $json->success = false;
                $json->message = "Số lượng không hợp lệ!";
                return Response::json($json);
            }

            $object->syncProducts($request->products);

            $object->updateWarehouse();

            $parent->approve();

            $json->success = true;
            $json->message = "Duyệt thành công";
            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function print($id) {
        $object = PrepickCancelRequest::where('id', $id)->firstOrFail();
        if (!$object->canView()) return view('not_found');
        $template = ReportTemplate::where('id', ReportTemplate::YEU_CAU_HUY_HANG_GIU)->firstOrFail();
        $template = fillReport($template->template, $object->print_data);
        $template = clearNull($template);
        return view('print', compact('template'));
    }
}
