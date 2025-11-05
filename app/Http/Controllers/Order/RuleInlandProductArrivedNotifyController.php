<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Model\Common\Notification;
use App\Employee;
use App\Product;
use App\Model\Product\Unit;
use App\Model\Warehouse\Warehouse;
use Response;
use Validator;
use \stdClass;
use \Carbon\Carbon;
use DB;
use Illuminate\Support\Facades\Redis;
use App\Model\Order\RuleInlandProductArrivedNotify as ThisModel;
use App\Model\Order\RuleInlandProductArrivedNotifyProduct;
use App\Model\Order\RuleInlandProductArrivedNotifyProductDetail;
use App\Model\Order\InlandOrderSummaryProductCustomerDetail2;
use App\Model\Order\InlandOrderSummaryProduct2;
use App\Model\Order\InlandOrderSummary2;
use App\Model\Order\RuleInlandBuyContractProduct;
use App\Model\Order\FinalRuleInlandBuyContractProduct;
use Yajra\DataTables\DataTables;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class RuleInlandProductArrivedNotifyController extends Controller
{
    protected $view = 'orders.rule_inland_product_arrived_notifies';

    public function index(Request $request) {
        return view($this->view.'.index');
    }

    public function forWarehouse(Request $request) {
        return view($this->view.'.warehouse_index');
    }

    public function searchData(Request $request) {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="'.route('ruleInlandProductArrivedNotify.show', $object->id).'">'.$object->code.'</a>';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('summary', function ($object) {
                return '<a href="'.route('inlandOrderSummary2.show', $object->summary->id).'">'.$object->summary->code.'</a>';
            })
            ->editColumn('supplier', function ($object) {
                return $object->supplier->code." - ".$object->supplier->fullname;
            })
            ->editColumn('warehouse', function ($object) {
                return $object->warehouse->code." - ".$object->warehouse->name;
            })
            ->editColumn('status', function ($object) {
                if ($object->status == 1) {
                    return '<span class="bg-success status-span">Đã yêu cầu nhập hàng</span>';
                } else if ($object->status == 2) {
                    return '<span class="bg-danger status-span">Đã gửi</span>';
                }
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canImport()) {
                    $result = $result.' <a href="'.route('productImportRequest.create').'?type=13&rule_inland_product_arrived_notify_id='.$object->id.'" class="dropdown-item" title="Tạo yêu cầu nhập hàng"><i class="fa fa-angle-right"></i> Tạo yêu cầu nhập hàng</a>';
                }
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action', 'summary'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create(Request $request) {
        return view($this->view.'.create', compact([]));
    }

    public function store(Request $request) {
        $rule = [
            'note' => 'nullable|max:255',
            'warehouse_id' => 'required|exists:warehouses,id',
            'inland_order_summary2_id' => 'required|exists:inland_order_summary2,id',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.unit_id' => 'required|exists:units,id',
            'products.*.expected_time' => 'required|date|after_or_equal:today',
            'products.*.details' => 'required|array|min:1',
            'products.*.details.*.type' => 'required|in:1,2',
            'products.*.details.*.summary_detail_id' => 'required_if:products.*.details.*.type,1|nullable|exists:inland_order_summary_product_customer_detail2,id',
            'products.*.details.*.summary_product_id' => 'required_if:products.*.details.*.type,2|nullable|exists:inland_order_summary_product2,id',
            'products.*.details.*.qty' => 'required|numeric|min:1',
        ];

        $translate = [
            'warehouse_id.required' => 'Bắt buộc phải nhập',
            'inland_order_summary2_id.required' => 'Bắt buộc phải chọn',
            'note.max' => 'Không được nhập quá 255 ký tự',
            'products.required' => 'Bắt buộc phải chọn',
            'products.min' => 'Bắt buộc phải chọn',
            'products.*.expected_time.required' => 'Bắt buộc phải nhập',
            'products.*.expected_time.date' => 'Không hợp lệ',
            'products.*.expected_time.after_or_equal' => 'Phải nhập ngày tương lai',
            'products.*.details.required' => 'Bắt buộc phải chọn',
            'products.*.details.min' => 'Bắt buộc phải chọn',
            'products.*.details.*.qty.required' => 'Bắt buộc phải nhập',
            'products.*.details.*.qty.min' => 'Bắt buộc phải nhập',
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

        foreach($request->products as $p) {
            foreach($p['details'] as $d) {
                if ($d['type'] == 1) {
                    $detail = InlandOrderSummaryProductCustomerDetail2::find($d['summary_detail_id']);
                    if ($detail->detail->adjusted_qty < $d['qty']) {
                        $json->success = false;
                        $json->message = "Hàng hóa ".$detail->parent->parent->product_name." có số lượng không hợp lệ";
                        return Response::json($json);
                    }
                } else if ($d['type'] == 2) {
                    $detail = InlandOrderSummaryProduct2::find($d['summary_product_id']);
                    if ($detail->addition < $d['qty']) {
                        $json->success = false;
                        $json->message = "Hàng hóa ".$detail->product_name." có số lượng không hợp lệ";
                        return Response::json($json);
                    }
                }
            }
        }

        $summary = InlandOrderSummary2::findOrFail($request->inland_order_summary2_id);
        if (!$summary->canCreateProductArrivedNotify()) {
            $json->success = false;
            $json->message = "Đơn hàng không hợp lệ";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $object = new ThisModel();
            $object->warehouse_id = $request->warehouse_id;
            $object->inland_order_summary2_id = $request->inland_order_summary2_id;
            $object->supplier_id = $summary->contract->supplier_id;
            $object->vat_percent = $summary->contract->vat_percent;
            $object->note = $request->note;
            $object->status = 2;
            $object->code = randomString(16);
            $object->save();

            $object->generateCode();

            foreach($request->products as $p) {
                $root_product = Product::find($p['product_id']);
                $unit = Unit::find($p['unit_id']);
                $product = new RuleInlandProductArrivedNotifyProduct();
                $product->parent_id = $object->id;
                $product->product_id = $p['product_id'];
                $product->product_name = $root_product->name;
                $product->unit_id = $p['unit_id'];
                $product->unit_name = $unit->name;
                $product->model_id = $root_product->model_id;
                $product->model_name = $root_product->model->name;
                $product->brand_id = $root_product->brand_id;
                $product->brand_name = $root_product->brand->name;
                $product->code = $root_product->code;
                $product->expected_time = $p['expected_time'];
                $product->qty = 0;
                $product->save();
                $qty = 0;
                foreach($p['details'] as $d) {
                    $detail = new RuleInlandProductArrivedNotifyProductDetail();
                    $detail->type = $d['type'];
                    $detail->parent_id = $product->id;
                    $detail->rule_inland_product_arrived_notify_id = $object->id;

                    $detail->product_id = $product->product_id;
                    $detail->unit_id = $product->unit_id;
                    $detail->unit_coefficient = Product::getUnitCoefficient($product->product_id, $product->unit_id);
                    $detail->qty = $d['qty'];
                    if ($d['type'] == 1) {
                        $summary_detail = InlandOrderSummaryProductCustomerDetail2::find($d['summary_detail_id']);
                        $detail->summary_detail_id = $summary_detail->id;
                        $detail->inland_order_request2_id = $summary_detail->inland_order_request2_id;
                        $detail->customer_id = $summary_detail->customer_id;
                        $detail->customer_name = $summary_detail->customer_name;
                    } else if ($d['type'] == 2) {
                        $detail->summary_product_id = $d['summary_product_id'];
                    }
                    $detail->supplier_price = FinalRuleInlandBuyContractProduct::where('parent_id', $summary->rule_inland_buy_contract_id)
                        ->where('product_id', $detail->product_id)
                        ->where('unit_id', $detail->unit_id)
                        ->first()->supplier_price;
                    $detail->save();
                    $qty += $d['qty'];
                }
                $product->qty = $qty;
                $product->save();
            }

            $json->success = true;
            $json->message = "Phiếu đã được gửi";
            $object->send();

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function show(Request $request, $id) {
        $object = ThisModel::getDataForShow($id);
        return view($this->view.'.show', compact(['object']));
    }

    public function getDataForImport(Request $request, $id) {
        $json = new stdClass();
        $json->success = true;
        $json->data = ThisModel::getDataForImport($id);
        return Response::json($json);
    }
}
