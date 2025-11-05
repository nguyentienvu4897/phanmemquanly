<?php

namespace App\Http\Controllers\Order;

use App\Helpers\CmcS3Helper;
use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Model\Order\BuyContract2;
use Illuminate\Http\Request;
use Auth;

use App\Model\Sale\Supplier;
use App\Model\Common\Province;
use App\Model\Common\CompanyAccount;
use App\Model\Order\AssignDepartmentBallot\AssignHistory;
use App\Model\Order\BuyContract2ProductGuarantee;
use App\Model\Order\BuyContract2Promotion;
use App\Model\Order\BuyContractProductDetail2;
use Response;
use Validator;
use \stdClass;
use \Carbon\Carbon;
use App\Model\Order\Invoice2 as ThisModel;
use App\Model\Order\Invoice2;
use App\Model\Order\Invoice2ProductGuarantee;
use App\Model\Order\Invoice2Promotion;
use App\Model\Order\InvoiceCost2;
use App\Model\Order\InvoicePayment2;
use App\Model\Order\InvoiceProduct2;
use App\Model\Order\InvoiceProductDetail2;
use App\Model\Order\InvoiceShipping2;
use App\Model\Order\OrderRequest2;
use App\Model\Order\OrderRequestProduct2;
use App\Model\Order\PurchaseInvoice;
use Exception;
use Yajra\DataTables\DataTables;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Invoice2Controller extends Controller
{

    use ResponseTrait;

    protected $view = 'orders.invoice2';

	public function index(Request $request)
    {
		$type = $request->_type ?: 'index';
        return view($this->view.'.index', compact(['type']));
    }

    public function searchData(Request $request) {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                $result = '<a href="'.route('invoice2.show', $object->id).'">'.$object->code.'</a>';
                return $result;
            })
            ->editColumn('buy_contract2_code', function ($object) {
                $result = '<a href="'.route('buyContract2.show', $object->buy_contract2->id).'" target="_blank">'.$object->buy_contract2->code.'</a>';
                return $result;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('amount_invoice', function ($object) {
                return formatCurrency($object->amount_invoice, 2);
            })
            ->editColumn('invoice_date', function ($object) {
                return $object->invoice_date ? Carbon::parse($object->invoice_date)->format('d/m/Y') : null;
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
                if ($object->canEdit()) {
                    $result = $result. ' <a href="'.route('invoice2.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa </a>';
                    $result = $result. ' <a href="'.route('invoice2.delete', $object->id).'" class="dropdown-item delete" title="Xóa"><i class="fa fa-angle-right"></i> Xóa </a>';
                }
                if ($object->canCreateArrivedNotify2()) {
                    $result = $result. ' <a href="'.route('productArrivedNotify2.create').'?invoice2_id='.$object->id.'" class="dropdown-item" title="Tạo phiếu báo hàng về"><i class="fa fa-angle-right"></i> Tạo phiếu báo hàng về</a>';
                }

                if ($object->canCustomDeclaration()) {
                    $result = $result. ' <a href="'.route('customDeclaration.create').'?invoice2_id='.$object->id.'" class="dropdown-item" title="Tạo tờ khai hải quan"><i class="fa fa-angle-right"></i> Tạo tờ khai hải quan</a>';
                }

                if ($object->canOrderImportRequest()) {
                    $result = $result. ' <a href="'.route('orderImportRequest.create').'?invoice2_id='.$object->id.'" class="dropdown-item" title="Tổng hợp chi phí nhập khẩu"><i class="fa fa-angle-right"></i> Tổng hợp chi phí nhập khẩu</a>';
                }

                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action', 'buy_contract2_code'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create(Request $request) {
        $provinces = Province::where('nation_id', 1)->where('status', 1)->select(['id', 'name'])->get();
        $accounts = CompanyAccount::where(['company_id' => Auth::user()->info->company->id, 'status' => 1])->get();
        return view($this->view.'.create', compact(['provinces', 'accounts']));
    }

    public function store(Request $request) {
        $rule = [
            'code' => 'required|unique:invoice2,code',
            'supplier_id' => 'required|exists:customers,id',
            'buy_contract2_id' => 'required|exists:buy_contract2,id',
            'buy_contract2_code' => 'required',
            'invoice_date' => 'required|date',
            'actual_delivery_date' => 'required|date',
            'nation_id' => 'required|exists:nations,id',
            'delivery_condition_id' => 'required',
            'start_port_id' => 'required_if:address,null',
            'address' => 'required_if:start_port_id,null',
            'end_port_id' => 'required|different:start_port_id|exists:ports,id',
            'status' => 'required|in:1,3',
            'currency_id' => 'required',

            'total_product_cost' => 'required|numeric|min:0|max:999999999999',
            'sum_cost' => 'required|min:0|max:999999999999',
            'sale_invoice' => 'required|min:0|max:999999999999',
            'amount_invoice' => 'required|min:0|max:999999999999',
            'payed_contract' => 'required|min:0|max:999999999999',
            'payed_invoice' => 'required|min:0|max:999999999999',
            'payment_invoice' => 'required|min:0|max:999999999999',

			'payments' => 'required|array|min:1',
            'payments.*.percent' => 'required|numeric|min:0|max:100',
            'payments.*.amount' => 'required|numeric|min:0|max:999999999999',
            'payments.*.payment_method' => 'required',
			'payments.*.payment_time' => 'required',
            'payments.*.note' => 'nullable|max:255',

            'products.*.product_id' => 'required|exists:products,id',
            'products.*.unit_id' => 'required|exists:units,id',
            'products.*.note' => 'nullable|max:255',
            'products.*.details' => 'required|array|min:1',
            'products.*.details.*.qty' => 'required|numeric|min:1|max:999999999',
            'products.*.details.*.price' => 'required|numeric|min:0|max:999999999999',
            'attachments' => 'required|array|min:1',
            'attachments.*' => 'required|file|mimes:pdf',
            'costs.*.cost_id' => 'required|exists:costs,id|distinct',
            'costs.*.value' => 'required|numeric|max:999999999999|min:0',

            'promotions' => 'nullable',
            'promotions.*.qty' => 'required|numeric|min:0|max:999999999',
            'promotions.*.price' => 'required|numeric|min:0',
            'promotions.*.price_after_discount' => 'required|numeric|min:0',
            'promotions.*.customs_declaration' => 'required',
            'promotions.*.annex_addition_json' => 'required',
            'promotions.*.delivery_expected_time' => 'required',
            'promotions.*.expected_time' => 'required',
            'promotions.*.expected_port' => 'required',
            'promotions.*.method' => 'required',
            'promotions.*.guarantee' => 'required',
            'promotions.*.group_end_port_id' => 'required',

            'product_guarantees' => 'nullable',
            'product_guarantees.*.qty' => 'required|numeric|max:999999999|min:1',
            'product_guarantees.*.price' => 'required|numeric|max:999999999999|min:0',
            'product_guarantees.*.price_after_discount' => 'required|numeric|max:999999999999|min:0',
            'product_guarantees.*.delivery_expected_time' => 'required',
            'product_guarantees.*.expected_time' => 'required',
            'product_guarantees.*.expected_port' => 'required',
            'product_guarantees.*.method' => 'required',
            'product_guarantees.*.guarantee' => 'required',
            'product_guarantees.*.group_end_port_id' => 'required',

            'product_discrepancies' => 'nullable',
            'product_discrepancies.*.qty' => 'required|numeric|max:999999999|min:1',
            'product_discrepancies.*.price' => 'required|numeric|max:999999999999|min:0',
            'product_discrepancies.*.price_after_discount' => 'required|numeric|max:999999999999|min:0',
            'product_discrepancies.*.delivery_expected_time' => 'required',
            'product_discrepancies.*.expected_time' => 'required',
            'product_discrepancies.*.expected_port' => 'required',
            'product_discrepancies.*.method' => 'required',
            'product_discrepancies.*.guarantee' => 'required',
            'product_discrepancies.*.group_end_port_id' => 'required',
        ];

        if($request->buy_contract2_id) {
            $buyContract2 = BuyContract2::query()->find($request->buy_contract2_id);
            // lấy ngày dự kiến giao hàng trên hđ
            $orderShippings = $buyContract2->shippings()->latest('time')->first();

            if($request->actual_delivery_date > $orderShippings->time) {
                $rule = array_merge($rule, [
                    'slow_reason' => 'required',
                ]);
            }
        }

        $data = $request->all();
        $products = json_decode($request->products, true);
        $promotions = json_decode($request->promotions, true);
        $product_guarantees = json_decode($request->product_guarantees, true);
        $product_discrepancies = json_decode($request->product_discrepancies, true);
        $data['products'] = $products;
        $data['promotions'] = $promotions;
        $data['product_guarantees'] = $product_guarantees;
        $data['product_discrepancies'] = $product_discrepancies;

        if (!count($products) && !count($promotions) && !count($product_guarantees) && !count($product_discrepancies)) {
            $rule['products'] = 'required|array';
        }
        $validate = Validator::make(
            $data,
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo Invoice thất bại!', $validate->errors());
        }

        DB::beginTransaction();
        try {
            $supplier = Supplier::query()->find($request->supplier_id);
            $object = new ThisModel();
            $object->code = $request->code;
            $object->buy_contract2_id = $request->buy_contract2_id;
            $object->buy_contract2_code = $request->buy_contract2_code;
            $object->invoice_date = $request->invoice_date;
            $object->nation_id = $request->nation_id;
            $object->supplier_id = $request->supplier_id;
            $object->supplier_name = $supplier->fullname;
            $object->currency_id = $request->currency_id;
            $object->delivery_condition_id = $request->delivery_condition_id;
            $object->address = $request->address;
            $object->end_port_id = $request->end_port_id;
            $object->start_port_id = $request->start_port_id;
            $object->total_product_cost = $request->total_product_cost;
            $object->sum_cost = $request->sum_cost;
            $object->sale_invoice = $request->sale_invoice;
            $object->amount_invoice = $request->amount_invoice;
            $object->payed_contract = $request->payed_contract;
            $object->payed_invoice = $request->payed_invoice;
            $object->payment_invoice = $request->payment_invoice;
            $object->status = $request->status;
            $object->note = $request->note;
            $object->actual_delivery_date = $request->actual_delivery_date;
            $object->slow_reason = $request->slow_reason;

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'invoice2');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }
            $object->save();


            $result = $object->syncDetails($products);
            if (!$result->success) {
                return $this->responseErrors($result);
            }

            $object->syncCosts($request->costs);
            $object->syncPayments($request->payments);
			$object->syncPromotions($promotions);
			$object->syncProductGuarantees($product_guarantees);
			$object->syncProductDiscrepancies($product_discrepancies);

            $object->need_custom_declaration = $object->checkNeedCustomDeclaration();
            $object->save();

            DB::commit();
            return $this->responseSuccess([], 'Thao tác thành công');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function show(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object) return view('not_found');
        $object = ThisModel::getDataForShow($id);
        return view($this->view.'.show', compact(['object']));
    }

    public function edit(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object) return view('not_found');
        $object = ThisModel::getDataForShow($id);
        return view($this->view.'.edit', compact(['object']));
    }

    public function update(Request $request, $id) {
        $rule = [
            'code' => 'required|unique:invoice2,code,'.$id.',id',
            'supplier_id' => 'required|exists:customers,id',
            'buy_contract2_id' => 'required|exists:buy_contract2,id',
            'buy_contract2_code' => 'required',
            'invoice_date' => 'required|date',
            'actual_delivery_date' => 'required|date',
            'nation_id' => 'required|exists:nations,id',
            'delivery_condition_id' => 'required',
            'start_port_id' => 'required_if:address,null',
            'address' => 'required_if:start_port_id,null',
            'end_port_id' => 'required|different:start_port_id|exists:ports,id',
            'status' => 'required|in:1,3',
            'currency_id' => 'required',

            'total_product_cost' => 'required|numeric|min:0|max:999999999999',
            'sum_cost' => 'required|min:0|max:999999999999',
            'sale_invoice' => 'required|min:0|max:999999999999',
            'amount_invoice' => 'required|min:0|max:999999999999',
            'payed_contract' => 'required|min:0|max:999999999999',
            'payed_invoice' => 'required|min:0|max:999999999999',
            'payment_invoice' => 'required|min:0|max:999999999999',

			'payments' => 'required|array|min:1',
            'payments.*.percent' => 'required|numeric|min:0|max:100',
            'payments.*.amount' => 'required|numeric|min:0|max:999999999999',
            'payments.*.payment_method' => 'required',
			'payments.*.payment_time' => 'required',
            'payments.*.note' => 'nullable|max:255',

            'products.*.product_id' => 'required|exists:products,id',
            'products.*.unit_id' => 'required|exists:units,id',
            'products.*.note' => 'nullable|max:255',
            'products.*.details' => 'required|array|min:1',
            'products.*.details.*.qty' => 'required|numeric|min:1|max:999999999',
            'products.*.details.*.price' => 'required|numeric|min:0|max:999999999999',
            'attachments.*' => 'required|file|mimes:pdf',
            'costs.*.cost_id' => 'required|exists:costs,id|distinct',
            'costs.*.value' => 'required|numeric|max:999999999999|min:0',

            'promotions' => 'nullable',
            'promotions.*.product_id' => 'required',
            'promotions.*.unit_id' => 'required',
            'promotions.*.qty' => 'required|numeric|min:0|max:999999999',
            'promotions.*.price' => 'required|numeric|min:0',
            'promotions.*.price_after_discount' => 'required|numeric|min:0',
            'promotions.*.customs_declaration' => 'required',
            'promotions.*.annex_addition_json' => 'required',
            'promotions.*.delivery_expected_time' => 'required',
            'promotions.*.expected_time' => 'required',
            'promotions.*.expected_port' => 'required',
            'promotions.*.method' => 'required',
            'promotions.*.guarantee' => 'required',
            'promotions.*.group_end_port_id' => 'required',

            'product_guarantees' => 'nullable',
            'product_guarantees.*.qty' => 'required|numeric|max:999999999|min:1',
            'product_guarantees.*.price' => 'required|numeric|max:999999999999|min:0',
            'product_guarantees.*.price_after_discount' => 'required|numeric|max:999999999999|min:0',
            'product_guarantees.*.delivery_expected_time' => 'required',
            'product_guarantees.*.expected_time' => 'required',
            'product_guarantees.*.expected_port' => 'required',
            'product_guarantees.*.method' => 'required',
            'product_guarantees.*.guarantee' => 'required',
            'product_guarantees.*.group_end_port_id' => 'required',

            'product_discrepancies' => 'nullable',
            'product_discrepancies.*.qty' => 'required|numeric|max:999999999|min:1',
            'product_discrepancies.*.price' => 'required|numeric|max:999999999999|min:0',
            'product_discrepancies.*.price_after_discount' => 'required|numeric|max:999999999999|min:0',
            'product_discrepancies.*.delivery_expected_time' => 'required',
            'product_discrepancies.*.expected_time' => 'required',
            'product_discrepancies.*.expected_port' => 'required',
            'product_discrepancies.*.method' => 'required',
            'product_discrepancies.*.guarantee' => 'required',
            'product_discrepancies.*.group_end_port_id' => 'required',
        ];

        if($request->buy_contract2_id) {
            $buyContract2 = BuyContract2::query()->find($request->buy_contract2_id);
            // lấy ngày dự kiến giao hàng trên hđ
            $orderShippings = $buyContract2->shippings()->latest('time')->first();

            if($request->actual_delivery_date > $orderShippings->time) {
                $rule = array_merge($rule, [
                    'slow_reason' => 'required',
                ]);
            }
        }



        $object = Invoice2::query()->findOrFail($id);

        if ($object->attachments) {
            $rule['attachments'] = 'nullable|array';
        } else {
            $rule['attachments'] = 'required|array||min:1';
        }
        $data = $request->all();
        $products = json_decode($request->products, true);
        $promotions = json_decode($request->promotions, true);
        $product_guarantees = json_decode($request->product_guarantees, true);
        $product_discrepancies = json_decode($request->product_discrepancies, true);
        $data['products'] = $products;
        $data['promotions'] = $promotions;
        $data['product_guarantees'] = $product_guarantees;
        $data['product_discrepancies'] = $product_discrepancies;

        if (!count($products) && !count($promotions) && !count($product_guarantees) && !count($product_discrepancies)) {
            $rule['products'] = 'required';
        }
        $validate = Validator::make(
            $data,
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo Invoice thất bại!', $validate->errors());
        }


        // check nếu invoice này có hàng nhập tồn kho vào thì không được xóa
        $order_request = OrderRequest2::query()->where('stock_entry_flowable_id', $object->id)->where('stock_entry_flowable_type', Invoice2::class)->first();
        if ($order_request) {
            return $this->responseErrors('Invoice có hàng nhập tồn kho đang về, không được phép sửa!');
        }

        DB::beginTransaction();
        try {
            $supplier = Supplier::query()->find($request->supplier_id);
            $object->code = $request->code;
            $object->buy_contract2_id = $request->buy_contract2_id;
            $object->buy_contract2_code = $request->buy_contract2_code;
            $object->invoice_date = $request->invoice_date;
            $object->nation_id = $request->nation_id;
            $object->supplier_id = $request->supplier_id;
            $object->supplier_name = $supplier->fullname;
            $object->currency_id = $request->currency_id;
            $object->delivery_condition_id = $request->delivery_condition_id;
            $object->address = $request->address;
            $object->end_port_id = $request->end_port_id;
            $object->start_port_id = $request->start_port_id;
            $object->total_product_cost = $request->total_product_cost;
            $object->sum_cost = $request->sum_cost;
            $object->sale_invoice = $request->sale_invoice;
            $object->amount_invoice = $request->amount_invoice;
            $object->payed_contract = $request->payed_contract;
            $object->payed_invoice = $request->payed_invoice;
            $object->payment_invoice = $request->payment_invoice;
            $object->status = $request->status;
            $object->note = $request->note;
            $object->actual_delivery_date = $request->actual_delivery_date;
            $object->slow_reason = $request->slow_reason;

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'invoice2');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }
            $object->save();
            //validate số lượng lập invoice

            $result = $object->syncDetails($products);
            if (!$result->success) {
                return $this->responseErrors($result);
            }

            $object->syncCosts($request->costs);
            $object->syncPayments($request->payments);
			$object->syncPromotions($promotions);
			$object->syncProductGuarantees($product_guarantees);
			$object->syncProductDiscrepancies($product_discrepancies);

            $object->need_custom_declaration = $object->checkNeedCustomDeclaration();
            $object->save();

            DB::commit();
            return $this->responseSuccess([], 'Thao tác thành công');
        } catch (Exception $e) {
            Log::error($e);
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }


    public function deleteFile(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) {
            $json->success = false;
            $json->message = "Không có quyền";
            return Response::json($json);
        };
        $attachments = explode(", ", $object->attachments);
        if (!$request->file || !in_array($request->file, $attachments)) {
            $json->success = false;
            $json->message = "Không có file";
            return Response::json($json);
        }
        if (file_exists(public_path().$request->file)) unlink(public_path().$request->file);
        $attachments = array_diff($attachments, [$request->file]);
        $object->attachments = join(", ", $attachments);
        $object->save();
        $json->success = true;
        $json->message = "Xóa thành công";
        $json->data = $object;
        return Response::json($json);
    }

    public function delete (Request $request, $id) {
        $object = Invoice2::query()->find($id);
        if (!$object->canEdit()) {
            $message = array(
                "message" => "Không có quyền",
                "alert-type" => "error"
            );
            return redirect()->back()->with($message);
        }
        // check nếu invoice này có hàng nhập tồn kho vào thì không được xóa
        $order_request = OrderRequest2::query()->where('stock_entry_flowable_id', $object->id)->where('stock_entry_flowable_type', Invoice2::class)->first();
        if ($order_request) {
            $message = array(
                "message" => "Invoice có hàng nhập tồn kho đang về, không được phép xóa!",
                "alert-type" => "error"
            );
            return redirect()->back()->with($message);
        }
        DB::beginTransaction();
        try {
            $details = InvoiceProductDetail2::query()->where('invoice2_id', $object->id)->get();
            if (isset($details)) {
                foreach ($details as $detail) {
                    // cập nhật số lượng đã invoice về hợp đồng
                    $buy_contract_detail2 = BuyContractProductDetail2::query()->find($detail->buy_contract_detail2_id);
                    $buy_contract_detail2->invoice_qty -= $detail->qty;
                    $buy_contract_detail2->available_qty += $detail->qty;
                    $buy_contract_detail2->save();

                    $buy_contract_product2 = $buy_contract_detail2->parent;
                    $buy_contract_product2->invoice_qty -= $detail->qty;
                    $buy_contract_product2->available_qty += $detail->qty;
                    $buy_contract_product2->save();

                    // lưu tồn kho đang về về phiếu yêu cầu đặt hàng gốc
                    if ($detail->type == 2) {
                        $order_request_product = OrderRequestProduct2::query()->where('parent_id', $detail->order_request2_id)
                        ->where('product_id', $detail->product_id)->first();
                        if ($order_request_product) {
                            $root_order_request_product = $order_request_product->root_order_request_product;
                            if ($root_order_request_product) {
                                $root_order_request_product->stock_incoming_contract += $detail->qty;
                                $root_order_request_product->stock_incoming_invoice -= $detail->qty;
                                $root_order_request_product->save();
                            }

                        }
                    }

                    $detail->delete();
                }
            }
            $product_guarantees = Invoice2ProductGuarantee::query()->where('invoice2_id', $object->id)->get();
            if ($product_guarantees) {
                foreach ($product_guarantees as $product) {
                    $buy_contract_product_guarantee = BuyContract2ProductGuarantee::query()->where('id', $product->buy_contract_guarantee_id)->first();
                    $buy_contract_product_guarantee->invoice_qty -= $product->qty;
                    $buy_contract_product_guarantee->save();
                }
            }
            $promotions = Invoice2Promotion::query()->where('invoice2_id', $object->id)->get();
            if ($promotions) {
                foreach ($promotions as $promotion) {
                    $buy_contract_promotion = BuyContract2Promotion::query()->where('id', $promotion->buy_contract_promotion_id)->first();
                    $buy_contract_promotion->invoice_qty -= $promotion->qty;
                    $buy_contract_promotion->save();
                }
            }
            InvoiceProduct2::query()->where('parent_id', $object->id)->delete();
            InvoiceShipping2::where('invoice2_id', $object->id)->delete();
            InvoiceCost2::where('invoice2_id', $object->id)->delete();
            InvoicePayment2::where('invoice2_id', $object->id)->delete();
            Invoice2Promotion::where('invoice2_id', $object->id)->delete();
            Invoice2ProductGuarantee::where('invoice2_id', $object->id)->delete();
            $object->delete();
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
        $message = array(
            "message" => "Xóa thành công!",
            "alert-type" => "success"
        );
        return redirect()->back()->with($message);
    }

    public function getDataForArrivedNotify2($id)
    {
        $object = ThisModel::findOrFail($id);
        if (!$object->canCreateArrivedNotify2()) return $this->responseErrors('Không có quyền');
        $result = ThisModel::getDataForShow($id);

        return $this->responseSuccess($result);
    }

    public function getDataForArrivedNotify3($id)
    {
        $object = ThisModel::findOrFail($id);
        $result = ThisModel::getDataForShow($id);

        return $this->responseSuccess($result);
    }

    public function getForCustomDeclaration ($id)
    {
        $object = ThisModel::findOrFail($id);
        if (!$object->canCustomDeclaration()) return $this->responseErrors('Không có quyền!');
        $result = ThisModel::getDataForShow($id);

        return $this->responseSuccess($result);
    }

    public function getDataForImport(Request $request, $id)
    {
        $object = ThisModel::findOrFail($id);
        if (!$object->canOrderImportRequest()) {
            return $this->responseErrors('Không có quyền!');
        }
        $data = ThisModel::getDataForImport($id);

        return $this->responseSuccess($data);
    }

}
