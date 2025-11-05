<?php

namespace App\Http\Controllers\Warehouse;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Contract;
use App\Model\Sale\Customer;
use App\Employee;
use Illuminate\Support\Facades\Redis;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\ProductExportRequestDetail;
use App\Model\Warehouse\BorrowExportRequest;
use App\Model\Warehouse\BorrowExportRequestProduct;
use App\Model\Warehouse\BorrowExportRequestProductDetail;
use App\Model\Warehouse\BorrowExport as ThisModel;
use App\Model\Warehouse\BorrowExportProduct;
use App\Model\Warehouse\BorrowExportProductDetail;
use App\Model\Warehouse\Warehouse;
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
use App\Model\Sale\ContractProduct;
use App\Product;

class BorrowExportController extends Controller
{
    protected $view = 'warehouse.borrow_exports';

    public function index() {
        return view($this->view.'.index', compact([]));
    }

    // Hàm phân trang, search cho datatable
	public function searchData(Request $request)
	{
		$objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="'.route('borrowExport.show', $object->id).'">'.$object->code.'</a>';
            })
            ->editColumn('parent', function ($object) {
                return '<a href="'.route('borrowExportRequest.show', $object->parent->id).'">'.$object->parent->code.'</a>';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('requester', function ($object) {
                return $object->parent->employee_create->fullname;
            })
            ->editColumn('status', function ($object) {
                if ($object->status == 1) {
                    return '<span class="bg-success status-span">Đã duyệt</span>';
                } else if ($object->status == 2) {
                    return '<span class="bg-danger status-span">Chờ duyệt</span>';
                } else if ($object->status == 3) {
                    return '<span class="bg-danger status-span">Đang tạo</span>';
                } else if ($object->status == 4) {
                    return '<span class="bg-danger status-span">Không duyệt</span>';
                }
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                // $result = $result.' <a href="'.route('borrowExport.print', $object->id).'" class="dropdown-item" title="In"><i class="fa fa-angle-right"></i> In</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action', 'parent'])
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
        return view($this->view.'.show', compact(['data', 'object']));
    }

    public function store(Request $request) {
        $rule = [
            'borrow_export_request_id' => 'required|exists:borrow_export_requests,id',
            'products' => 'required|array|min:1',
            'products.*.details.*.qty' => 'required|numeric|min:0|max:999999',
            'note' => 'nullable|max:255',
        ];

        $translate =
            [
                'borrow_export_request_id.required' => 'Bắt buộc phải chọn',
                'products.required' => 'Bắt buộc phải chọn',
                'products.array' => 'Không hợp lệ',
                'products.min' => 'Bắt buộc phải chọn',
                'products.*.details.*.qty.numeric' => 'Không hợp lệ',
                'products.*.details.*.qty.min' => 'Phải lớn hơn 0',
                'products.*.details.*.qty.max' => 'Không được vượt quá 6 chữ số',
                'products.*.details.*.qty.required' => 'Bắt buộc nhập',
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

        $parent = BorrowExportRequest::find($request->borrow_export_request_id);
        if (!$parent->canApprove()) {
            $json->success = false;
            $json->message = "Không thể duyệt yêu cầu này!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $object = new ThisModel();
            $object->code = randomString(20);
            $object->borrow_export_request_id = $parent->id;
            $object->status = 1;
            $object->note = $request->note;
            $object->save();

            $object->generateCode();

            $has_change = false;
            foreach ($request->products as $product) {
                if (!isset($product['details'])) continue;
                $request_product = BorrowExportRequestProduct::where('parent_id', $parent->id)
                    ->where('product_id', $product['product_id'])
                    ->where('unit_id', $product['unit_id'])
                    ->firstOrFail();

                $p = new BorrowExportProduct();
                $p->parent_id = $object->id;
                $p->product_id = $request_product->product_id;
                $p->product_name = $request_product->product_name;
                $p->unit_id = $request_product->unit_id;
                $p->unit_name = $request_product->unit_name;
                $p->model_id = $request_product->model_id;
                $p->model_name = $request_product->model_name;
                $p->brand_id = $request_product->brand_id;
                $p->brand_name = $request_product->brand_name;
                $p->code = $request_product->code;
                $p->price = $request_product->price;
                $p->unit_coefficient = $request_product->unit_coefficient;
                $p->qty = 0;
                $p->export_price = 0;
                $p->save();
                $qty = 0;
                $total_export_price = 0;
                foreach ($product['details'] as $detail) {
                    $request_detail = BorrowExportRequestProductDetail::where('parent_id', $request_product->id)
                        ->where('product_export_request_detail_id', $detail['product_export_request_detail_id'])
                        ->firstOrFail();
                    $borrow_detail = $request_detail->product_export_request_detail;
                    if (floor(($borrow_detail->base_exported_qty - $borrow_detail->borrow_returned_qty - $borrow_detail->getReturningQty(null, null, $parent->id)) / $p->unit_coefficient) < $detail['qty']) {
                        DB::rollback();
                        $json->success = false;
                        $json->message = "Số lượng không hợp lệ";
                        return Response::json($json);
                    }
                    $qty += $detail['qty'];
                    $total_export_price += $detail['qty'] * $p->unit_coefficient * $borrow_detail->export_price;
                    if ($detail['qty'] > 0) $has_change = true;
                    $d = new BorrowExportProductDetail();
                    $d->parent_id = $p->id;
                    $d->product_export_request_id = $request_detail->product_export_request_id;
                    $d->product_export_request_detail_id = $request_detail->product_export_request_detail_id;
                    $d->unit_id = $request_detail->unit_id;
                    $d->product_id = $p->product_id;
                    $d->qty = $detail['qty'];
                    $d->save();
                }
                $p->qty = $qty;
                $p->export_price = $total_export_price / $qty;
                $p->save();
            }

            if (!$has_change) {
                DB::rollback();
                $json->success = false;
                $json->message = "Không có thay đổi";
                return Response::json($json);
            }

            $object->updateWarehouse();

            $json->success = true;
            $json->message = "Thao tác thành công";

            $parent->approve();

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function print($id) {
        $object = ThisModel::where('id', $id)->firstOrFail();
        if (!$object->canView()) return view('not_found');
        $template = ReportTemplate::where('id', ReportTemplate::XUAT_HANG_MUON)->firstOrFail();
        $template = fillReport($template->template, $object->print_data);
        $template = clearNull($template);
        return view('print', compact('template'));
    }
}
