<?php

namespace App\Http\Controllers\Order;

use App\Helpers\CmcS3Helper;
use App\Http\Controllers\Controller;
use App\Model\Accounting\AccountDetail;
use App\Model\Order\BuyContract2;
use App\Model\Order\ImportRecordProductDetail;
use Illuminate\Http\Request;
use Auth;
use App\Model\Common\Notification;
use App\Product;
use App\Model\Product\Unit;
use App\Model\Sale\Supplier;

use Illuminate\Support\Facades\Cache;
use Response;
use Validator;
use \stdClass;
use \Carbon\Carbon;
use DB;
use Illuminate\Support\Facades\Redis;
use App\Model\Order\ImportRecord as ThisModel;
use App\Model\Order\BuyContractProduct2;
use App\Model\Order\BuyContractProductDetail2;
use App\Model\Order\OrderSummaryProductCustomerDetail2;
use Yajra\DataTables\DataTables;
use Illuminate\Validation\Rule;
use App\Model\Common\ReportTemplate;
use App\Http\Traits\ResponseTrait;
use App\Model\Order\OrderRequest2;
use App\Model\Order\OrderRequestDetailHistory;
use App\Model\Order\OrderRequestProduct2;
use App\Model\Order\OrderRequestProductDetail2;
use App\Model\Order\PurchaseInvoiceProductDeliveryCustomer;
use App\Model\Order\RootOrderRequestProductDetail;
use Exception;
use Illuminate\Support\Facades\Log;

class ImportRecordController extends Controller
{
    use ResponseTrait;
    protected $view = 'orders.import_records';

    public function index(Request $request)
    {
        $type = $request->type ?: 'index';

        return view($this->view.'.index', compact('type'));
    }

    public function searchData(Request $request) {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                $result = '<a href="'.route('import-record.show', $object->id).'">'.$object->code.'</a>';
                return $result;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('payed_cost', function ($object) {
                return formatCurrency($object->payed_cost)." ".$object->currency;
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
                    $result = $result. ' <a href="'.route('import-record.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa hợp đồng</a>';
                    $result = $result. ' <a href="' . route('import-record.delete', $object->id) . '" title="Xóa" class="dropdown-item delete"><i class="fa fa-angle-right"></i> Xóa hợp đồng</a>';
                }
                $result = $result. ' <a href="javascript:void(0)" title="In" class="dropdown-item export-word" data-id="'.$object->id.'" ><i class="fa fa-angle-right"></i> Xuất Word</a>';

//                $result = $result. ' <a href="' . route('buyContract2.print', $object->id) . '" title="In" class="dropdown-item"><i class="fa fa-angle-right"></i> In hợp đồng</a>';
                // $result = $result. ' <a href="' . route('buyContract2.printExtraContent', $object->id) . '" title="In phụ lục" class="dropdown-item"><i class="fa fa-angle-right"></i> In phụ lục</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create() {
        if (!auth()->user()->can('Tạo hồ sơ nhập khẩu')) return view('not_found');

        return view($this->view.'.create');
    }

    public function store(Request $request) {
        $rule = [
            'code' => 'required|unique:import_records,code',
            'date' => 'required',
            'lang' => 'required',
            'template' => 'required',
            'supplier_id' => 'required|exists:customers,id',
            'status' => 'required|in:2,3',
            'shippings' => 'nullable|array|min:0',
            'shippings.*.condition_id' => 'required|exists:shipping_conditions,id',
            'shippings.*.address' => 'required_if:shippings.*.start_port_id,null',
            'shippings.*.start_port_id' => 'required_if:shippings.*.address,null',
            'shippings.*.time' => 'required|date',
            'shippings.*.method' => 'required',
            'shippings.*.group_end_port_id' => 'required',
            'payments' => 'required|array',
            'payments.*.percent' => 'required|numeric|min:0|max:100',
            'payments.*.amount' => 'required|numeric|min:0|max:999999999999',
            'payments.*.payment_method' => 'required',
            'payments.*.payment_time' => 'required',
            'payments.*.note' => 'nullable|max:255',
            'products' => 'required|array',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.purchase_invoice_product_id' => 'required|exists:purchase_invoice_products,id',
            'products.*.unit_id' => 'required|exists:units,id',
            'products.*.model_id' => 'required|exists:product_models,id',
            'products.*.qty' => 'required',
            'products.*.guarantee' => 'required',
            'products.*.note' => 'nullable|max:255',
            'products.*.details' => 'required|array',
            'products.*.details.*.method' => 'required',
            'products.*.details.*.group_end_port_id' => 'required',
            'products.*.details.*.type' => 'required',
            // 'products.*.details.*.order_request_detail2_id' => 'required',
            'products.*.details.*.price' => 'required',
            'products.*.details.*.qty' => 'required|numeric|max:999999999',
            'promotions' => 'nullable|array',
            'promotions.*.qty' => 'required|numeric|max:999999999|min:0',
            'promotions.*.price' => 'required|numeric|max:999999999999|min:0',
            'promotions.*.price_after_discount' => 'required|numeric|max:999999999999|min:0',
            'product_guarantees' => 'nullable|array',
            'product_guarantees.*.qty' => 'required|numeric|max:999999999|min:1',
            'product_guarantees.*.price' => 'required|numeric|max:999999999999|min:0',
            'product_guarantees.*.price_after_discount' => 'required|numeric|max:999999999999|min:0',
            'total_product_cost' => 'required|numeric|max:999999999999|min:0',
            'sum_cost' => 'required|numeric|max:999999999999|min:0',
            'sale_invoice' => 'required|numeric|min:0|max:999999999999',
            'payed_cost' => 'required|numeric|min:0|max:999999999999',
            'attachments' => 'required|array|min:1',
            'attachments.*' => 'required|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg',
            'costs.*.cost_id' => 'required|exists:costs,id|distinct',
            'costs.*.value' => 'required|numeric|max:999999999999|min:0',
            'costs.*.discount_value' => 'nullable|numeric|max:999999999999|min:0',
            'costs.*.value_after_discount' => 'required|numeric|max:999999999999|min:0',
            'costs.*.attachment' => 'nullable|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg',
            'currency' => 'required',
            'currency_id' => 'required',
            'deputy_id' => 'required|exists:supplier_deputies,id',
            'deputy_name' => 'required',
            'deputy_role' => 'required',

            'fast_deliveries' => 'nullable|array',
            'fast_deliveries.*.employee_id' => 'required',
            'fast_deliveries.*.customers' => 'required|array',
            'fast_deliveries.*.customers.*.customer_id' => 'required|exists:customers,id',
            'fast_deliveries.*.customers.*.products' => 'required|array',
            'fast_deliveries.*.customers.*.products.*.product_id' => 'required',
            'fast_deliveries.*.customers.*.attachment' => 'required',

            'signer_id' => 'required|exists:employees,id',
            'signer_role_id' => 'required|exists:roles,id',
        ];
        if (isset($request->products)) {
            foreach ($request->products as $key => $product) {
                foreach ($product['details'] as $key1 => $detail) {
                    if ($detail['type'] == 2) {
                    } else {
                        $rule['products.'.$key.'.details.'.$key1.'.delivery_expected_time'] = 'required';
                        // $rule['products.'.$key.'.details.'.$key1.'.expected_time'] = 'required';
                        // $rule['products.'.$key.'.details.'.$key1.'.expected_port'] = 'required';
                        $rule['products.'.$key.'.details.'.$key1.'.customer_id'] = 'required';
                    }
                }
            }
        }
        if ($request->type == 2) {
            $rule['parent_id'] = 'required';
        }

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        $json = new stdClass();
        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo hợp đồng thất bại!";
            return Response::json($json);
        }

        $supplier = Supplier::findOrFail($request->supplier_id);
        // if (!$supplier->buyer_id) {
        //     $json->success = false;
        //     $json->message = "Chưa cài đặt người làm việc với nhà cung cấp này!";
        //     return Response::json($json);
        // }

        $user = auth()->user()->info;
        DB::beginTransaction();
        try {
            $object = new ThisModel();
            $object->buy_contract2_id = $request->buy_contract2_id;
            $object->date = $request->date;
            $object->supplier_id = $request->supplier_id;
            $object->supplier_type = $supplier->type;
            $object->supplier_name = $supplier->fullname;
            $object->deputy_id = $request->deputy_id;
            $object->deputy_name = $request->deputy_name;
            $object->deputy_role = $request->deputy_role;
            $object->currency = $request->currency;
            $object->currency_id = $request->currency_id;
            $object->total_product_cost = $request->total_product_cost;
            $object->sum_cost = $request->sum_cost;
            $object->sale_invoice = $request->sale_invoice;
            $object->payed_cost = $request->payed_cost;
            $object->status = $request->status;
            $object->note = $request->note;
            $object->lang = $request->lang;
            $object->template = $request->template;

            $object->type = $request->type;
            $object->parent_id = $request->parent_id;
            $object->parent_code = $request->parent_code;

            $object->signer_id = $request->signer_id;
            $object->signer_role_id = $request->signer_role_id;

            $object->company_id = $user->company->id;
            $object->department_id = $user->department->id ?? null;
            $object->part_id = $user->part->id ?? null;

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'import_records');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->code = $request->code;

            $object->search = $request->search;

            $object->save();

            $result = $object->syncDetails($request->products);
            if (!$result->success) {
                return Response::json($result);
            }

            $object->syncCosts($request->costs);

            $object->syncPayments($request->payments);
            $object->syncShippings($request->shippings);
            $object->syncPromotions($request->promotions);
            $object->syncProductGuarantees($request->product_guarantees);
            $object->syncFastDeliveries($request->fast_deliveries);

            $json->success = true;

            if ($object->status == 3) {
                $json->message = "Hợp đồng của bạn đã được lưu";
            } else if ($object->status == 2) {

            }
            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e);
            throw new Exception($e->getMessage());
        }
    }

    public function show(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $object = ThisModel::getDataForShow($id);
        return view($this->view.'.show', compact(['object']));
    }

    public function edit(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $object = ThisModel::getDataForEdit($id);

        return view($this->view.'.edit', compact(['object']));
    }

    public function update(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        $json = new stdClass();
        if (!$object->canEdit()) {
            $json->success = false;
            $json->message = "Không đủ quyền!";
            return Response::json($json);
        }
        $rule = [
            'code' => 'required|unique:import_records,code,'.$id.',id',
            'date' => 'required',
            'lang' => 'required',
            'template' => 'required',
            'supplier_id' => 'required|exists:customers,id',
            'status' => 'required|in:2,3',
            'shippings' => 'nullable|array|min:0',
            'shippings.*.condition_id' => 'required|exists:shipping_conditions,id',
            'shippings.*.address' => 'required_if:shippings.*.start_port_id,null',
            'shippings.*.start_port_id' => 'required_if:shippings.*.address,null',
            'shippings.*.time' => 'required|date',
            'shippings.*.method' => 'required',
            'shippings.*.group_end_port_id' => 'required',
            'payments' => 'required|array',
            'payments.*.percent' => 'required|numeric|min:0|max:100',
            'payments.*.amount' => 'required|numeric|min:0|max:999999999999',
            'payments.*.payment_method' => 'required',
            'payments.*.payment_time' => 'required',
            'payments.*.note' => 'nullable|max:255',
            'products' => 'required|array',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.purchase_invoice_product_id' => 'required|exists:purchase_invoice_products,id',
            'products.*.unit_id' => 'required|exists:units,id',
            'products.*.model_id' => 'required|exists:product_models,id',
            'products.*.qty' => 'required|min:1',
            'products.*.guarantee' => 'required',
            'products.*.note' => 'nullable|max:255',
            'products.*.details' => 'required|array',
            'products.*.details.*.method' => 'required',
            'products.*.details.*.type' => 'required',
            'products.*.details.*.purchase_invoice_customer_id' => 'required',
            // 'products.*.details.*.order_request_detail2_id' => 'required',
            'products.*.details.*.price' => 'required|min:0',
            'products.*.details.*.qty' => 'required|numeric|max:999999999|min:1',
            'promotions' => 'nullable|array',
            'promotions.*.qty' => 'required|numeric|max:999999999',
            'promotions.*.price' => 'required|numeric|max:999999999999',
            'promotions.*.price_after_discount' => 'required|numeric|max:999999999999',
            'product_guarantees' => 'nullable|array',
            'product_guarantees.*.qty' => 'required|numeric|max:999999999',
            'product_guarantees.*.price' => 'required|numeric|max:999999999999|min:0',
            'product_guarantees.*.price_after_discount' => 'required|numeric|max:999999999999|min:0',
            'total_product_cost' => 'required|numeric|max:999999999999|min:0',
            'sum_cost' => 'required|numeric|max:999999999999|min:0',
            'sale_invoice' => 'required|numeric|min:0|max:999999999999',
            'payed_cost' => 'required|numeric|min:0|max:999999999999',
            'attachments.*' => 'required|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg',
            'costs.*.cost_id' => 'required|exists:costs,id|distinct',
            'costs.*.value' => 'required|numeric|max:999999999999|min:0',
            'costs.*.discount_value' => 'nullable|numeric|max:999999999999|min:0',
            'costs.*.value_after_discount' => 'required|numeric|max:999999999999|min:0',

            'currency' => 'required',
            'currency_id' => 'required',
            'deputy_id' => 'required|exists:supplier_deputies,id',
            'deputy_name' => 'required',
            'deputy_role' => 'required',

            'fast_deliveries' => 'nullable|array',
            'fast_deliveries.*.employee_id' => 'required',
            'fast_deliveries.*.customers' => 'required|array',
            'fast_deliveries.*.customers.*.customer_id' => 'required|exists:customers,id',
            'fast_deliveries.*.customers.*.products' => 'required|array',
            'fast_deliveries.*.customers.*.products.*.product_id' => 'required',
            'fast_deliveries.*.customers.*.attachment' => 'required',
            'signer_id' => 'required|exists:employees,id',
            'signer_role_id' => 'required|exists:roles,id',
        ];
        if (isset($request->products)) {
            foreach ($request->products as $key => $product) {
                foreach ($product['details'] as $key1 => $detail) {
                    if ($detail['type'] == 1) {
                        $rule['products.'.$key.'.details.'.$key1.'.delivery_expected_time'] = 'required';
                        $rule['products.'.$key.'.details.'.$key1.'.customer_id'] = 'required';
                    }
//                    $purchase_invoice_customer = PurchaseInvoiceProductDeliveryCustomer::query()->find($detail['purchase_invoice_customer_id']);
//                    if (!$purchase_invoice_customer) {
//                        $message = 'Khách hàng trên hợp đồng và PI có sự thay đổi.Vui lòng kiểm tra lại!';
//                    } else {
//                        $available_qty = $purchase_invoice_customer->qty - $purchase_invoice_customer->contracted_qty;
//                        if ($detail['qty'] > $available_qty) {
//                            $message = 'Số lượng lập hợp đồng không hợp lệ!';
//                        }
//                    }

                }
            }
        }
        if ($object->attachments) {
            $rule['attachments'] = 'nullable|array';
        } else {
            $rule['attachments'] = 'required|array|min:1';
        }

        if ($request->type == 2) {
            $rule['parent_id'] = 'required';
        }

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = $message ?? 'Sửa hợp đồng thất bại!';
            return Response::json($json);
        }



        $supplier = Supplier::findOrFail($object->supplier_id);
        // if (!$supplier->buyer_id) {
        //     $json->success = false;
        //     $json->message = "Chưa cài đặt người làm việc với nhà cung cấp này!";
        //     return Response::json($json);
        // }

        $user = auth()->user()->info;
        DB::beginTransaction();
        try {
            $object->buy_contract2_id = $request->buy_contract2_id;
            $object->code = $request->code;
            $object->date = $request->date;
            $object->supplier_id = $request->supplier_id;
            $object->supplier_type = $supplier->type;
            $object->supplier_name = $supplier->fullname;
            $object->deputy_id = $request->deputy_id;
            $object->deputy_name = $request->deputy_name;
            $object->deputy_role = $request->deputy_role;
            $object->currency = $request->currency;
            $object->currency_id = $request->currency_id;
            $object->total_product_cost = $request->total_product_cost;
            $object->sum_cost = $request->sum_cost;
            $object->sale_invoice = $request->sale_invoice;
            $object->payed_cost = $request->payed_cost;
            $object->status = $request->status;
            $object->note = $request->note;
            $object->type = $request->type;
            $object->parent_id = $request->parent_id;
            $object->parent_code = $request->parent_code;

            $object->lang = $request->lang;
            $object->template = $request->template;

            $object->signer_id = $request->signer_id;
            $object->signer_role_id = $request->signer_role_id;

            $object->company_id = $user->company->id;
            $object->department_id = $user->department->id ?? null;
            $object->part_id = $user->part->id ?? null;
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'import_records');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->save();

            $result = $object->syncDetails($request->products);
            if (!$result->success) {
                return Response::json($result);
            }

            $object->syncCosts($request->costs);
            $object->syncPayments($request->payments);
            $object->syncShippings($request->shippings);
            $object->syncPromotions($request->promotions);
            $object->syncProductGuarantees($request->product_guarantees);
            $object->syncFastDeliveries($request->fast_deliveries);

            $json->success = true;

            if ($object->status == 3) {
                $json->message = "Hợp đồng của bạn đã được lưu";
            } else if ($object->status == 2) {
                $object->send();
                $object->received_time = Carbon::now();
                $object->save();
                $json->message = "Hợp đồng của bạn đã được gửi duyệt";
            }

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e);
            throw new Exception($e->getMessage());
        }
    }

    public function approve(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        $json = new stdClass();
        if (!$object->canApprove()) {
            $json->success = false;
            $json->message = "Không đủ quyền!";
            return Response::json($json);
        }
        $rule = [
            'comment' => [
                Rule::requiredIf($request->status == 3),
                'max:255'
            ],
            'status' => 'required|in:1,3'
        ];

        $translate = [
            'comment.required' => 'Bắt buộc phải nhập',
            'comment.max' => 'Không được nhập quá 255 ký tự',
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
            $json->message = "Thao tác thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {

            $object->comment = $request->comment;
            $object->status = $request->status;
            $object->approver_id = Auth::user()->id;
            $object->approver_role_id = Auth::user()->roles[0]->id;
            $object->approver_role = Auth::user()->roles[0]->display_name;
            if ($object->status == 1) $object->approved_time = Carbon::now();
            $object->save();
            // lưu lịch sử cập nhật ngày dự kiến giao hang về phiếu yêu cầu
            $details = BuyContractProductDetail2::query()->where('buy_contract2_id', $object->id)->get();
            foreach ($details as $detail) {
                $order_request_detail = $detail->order_request_detail2;
                if ($order_request_detail) {
                    $root_order_request_detail = $order_request_detail->root_detail;
                    OrderRequestDetailHistory::saveDataOrder2('delivery_expected_time', $root_order_request_detail->id, $detail->delivery_expected_time, BuyContract2::class);
                    OrderRequestDetailHistory::saveDataOrder2('expected_time', $root_order_request_detail->id, $detail->expected_time, BuyContract2::class);
                    OrderRequestDetailHistory::saveDataOrder2('expected_port', $root_order_request_detail->id, $detail->expected_port, BuyContract2::class);

                    $root_order_request_detail->delivery_expected_time = $detail->delivery_expected_time;
                    $root_order_request_detail->expected_time = $detail->expected_time;
                    $root_order_request_detail->expected_port = $detail->expected_port;
                    $root_order_request_detail->status = RootOrderRequestProductDetail::DANG_SAN_XUAT;
                    $root_order_request_detail->save();
                }

                // lưu tồn kho đang về về phiếu yêu cầu đặt hàng gốc
                if ($detail->type == 2) {
                    $order_request_product = OrderRequestProduct2::query()->where('parent_id', $detail->order_request2_id)
                        ->where('product_id', $detail->product_id)->first();
                    if ($order_request_product) {
                        $root_order_request_product = $order_request_product->root_order_request_product;
                        if ($root_order_request_product) {
                            $root_order_request_product->stock_incoming_pi -= $detail->qty;
                            $root_order_request_product->stock_incoming_contract += $detail->qty;
                            $root_order_request_product->save();
                        }
                    }

                }

                // nếu không duyệt thì cập nhật lại sl cho PI
                if ($object->status == 3) {
                    $order_request_detail2 = OrderRequestProductDetail2::query()->find($detail->order_request_detail2_id);
                    if ($order_request_detail2) {
                        $root_order_request_detail->send_contract_date = null;
                        $root_order_request_detail->save();
                    }

                    // cập nhật số lượng đã tạo hợp đồng về PI
                    $pi_customer = PurchaseInvoiceProductDeliveryCustomer::query()->where('id', $detail->purchase_invoice_customer_id)->first();
                    $pi_customer->contracted_qty -= $detail->qty;
                    $pi_customer->save();
                }
            }
            $json->success = true;
            $json->message = "Thao tác thành công";

            $notification = new Notification();
            $notification->url = route("buyContract2.show", $object->id, false);
            if ($object->status == 1) {
                $notification->content = Auth::user()->fullname." đã duyệt hợp đồng đặt hàng <b>".$object->code."</b>";
            } else {
                $notification->content = Auth::user()->fullname." không duyệt hợp đồng đặt hàng <b>".$object->code."</b>";
            }
            $notification->status = 0;
            $notification->receiver_id = $object->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_".$object->created_by, messageFromNotification($notification));

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function cancel(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        $json = new stdClass();
        if (!$object->canCancel()) {
            $json->success = false;
            $json->message = "Không đủ quyền!";
            return Response::json($json);
        }
        $rule = [
            'comment' => 'required|max:255',
        ];

        $translate = [
            'comment.required' => 'Bắt buộc phải nhập',
            'comment.max' => 'Không được nhập quá 255 ký tự',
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
            $json->message = "Thao tác thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {

            $object->comment = $request->comment;
            $object->status = 3;
            $object->approved_time = null;
            $object->save();

            $json->success = true;
            $json->message = "Thao tác thành công";

            $notification = new Notification();
            $notification->url = route("buyContract2.show", $object->id, false);
            $notification->content = Auth::user()->fullname." vừa hủy duyệt hợp đồng đặt hàng <b>".$object->code."</b>";
            $notification->status = 0;
            $notification->receiver_id = $object->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_".$object->created_by, messageFromNotification($notification));

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function print(Request $request, $id) {
        $object = ThisModel::getDataForShow($id);
        if (!$object->canView()) return view('not_found');
        $template = fillReport($object->template, $object->print_data);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function printExtraContent(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        if ($request->lang == 'en') $template = ReportTemplate::where('id', ReportTemplate::PLHD_MUA_HANG_EN)->firstOrFail();
        else $template = ReportTemplate::where('id', ReportTemplate::PLHD_MUA_HANG_VI)->firstOrFail();
        $template = fillReport($template->template, $object->print_data);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function showPreviousPrice(Request $request) {
        $json = new stdClass();
        if (!$request->product_id) {
            $json->success = false;
            $json->message = "Chưa chọn hàng hóa";
            return Response::json($json);
        }
        $time = Carbon::now();
        if ($request->time) {
            $time = Carbon::parse($request->time);
        }
        $data = BuyContractProduct2::from('buy_contract_product2 as bcp')
            ->join('buy_contract2 as bc', 'bcp.parent_id', '=', 'bc.id')
            ->where('bcp.product_id', $request->product_id)
            ->where('bc.created_at', '<', $time)
            // ->where('buy_contracts.status', 1)
            ->select(['bcp.supplier_price', 'bc.supplier_name', 'bc.currency', 'bc.created_at', 'bcp.unit_id', 'bcp.unit_name'])
            ->orderBy('bc.created_at', 'DESC')
            ->limit(3)
            ->get();
        $json->success = true;
        $json->data = $data;
        return Response::json($json);
    }

    public function getData($id) {
        $json = new stdClass();
        $json->success = true;
        $json->data = ThisModel::getDataForShow($id);

        return Response::json($json);
    }

    public function getDataForInvoice($id) {
        if (!auth()->user()->can('Lập Invoice')) {
            return $this->responseErrors('Không có quyền tạo Invoice');
        }
        $result = ThisModel::getDataForInvoice($id);
        $result->payed_contract = AccountDetail::getPayedContractMoney($id)->debt ?? 0;
        $annex_additions = ThisModel::getDataAnnexAdditionForInvoice($id);
        // check phu luc hop dong con co the tao invoice
        $can_create_invoice = false;
        foreach ($annex_additions as $annex_addition) {
            if (count($annex_addition->products) > 0) {
                $can_create_invoice = true;
                break;
            }
        }

        // check hợp đồng còn có thể tạo invoice
        if (count($result->products) > 0) {
            $can_create_invoice = true;
        }
        if (!$can_create_invoice) {
            return $this->responseErrors('Hợp đồng không còn hàng có thể tạo Invoice');
        }

        return $this->responseSuccess(['contract' => $result, 'annex_additions' => $annex_additions]);
    }

    public function getDataProduct($id, $product_id) {
        $json = new stdClass();
        $json->success = true;
        $json->data = BuyContractProduct2::getDataForAnnex($id, $product_id);
        return Response::json($json);
    }

    public function validateLanguage($lang, $products) {
        if (!$lang) return false;
        if ($lang == 'vi') return true;
        foreach($products as $p) {
            $product = Product::find($p['product_id']);
            $unit = Unit::find($p['unit_id']);
            if (!$product->english_name || !$unit->english_name) return false;
        }
        return true;
    }

    public function getContracts(Request $request) {
        $json = new stdClass();
        $json->success = true;
        $ids = [];
        if ($request->type == 'detail') {
            $ids = BuyContractProductDetail2::where('type', 1)
                ->where('summary_detail_id', $request->summary_detail_id)
                ->pluck('buy_contract2_id')
                ->toArray();
        } else {
            $ids = BuyContractProductDetail2::where('type', 2)
                ->where('summary_product_id', $request->summary_product_id)
                ->pluck('buy_contract2_id')
                ->toArray();
        }
        $json->data = ThisModel::whereIn('id', $ids)
            ->with([
                'employee_create' => withInfo()
            ])->get();
        return Response::json($json);
    }

    public function chooseDetailToReceiveStock(Request $request) {
        $json = new stdClass();
        $json->success = true;
        if (!$request->buy_contract_product_detail2_id || !$request->order_summary_product_customer_detail2_id) {
            $json->success = false;
            $json->message = "Thiếu thông tin";
            return Response::json($json);
        }
        $buy_contract_product_detail2 = BuyContractProductDetail2::findOrFail($request->buy_contract_product_detail2_id);
        $buy_contract2 = ThisModel::find($buy_contract_product_detail2->buy_contract2_id);

        if (!$buy_contract_product_detail2->canChooseDetailToReceiveStock()) {
            $json->success = false;
            $json->message = "Không thể thao tác trên dòng này";
            return Response::json($json);
        }

        $detail = OrderSummaryProductCustomerDetail2::findOrFail($request->order_summary_product_customer_detail2_id);

        if (!$detail->canChooseDetailToReceiveStock() || $detail->adjusted_qty > $buy_contract_product_detail2->qty) {
            $json->success = false;
            $json->message = "Yêu cầu không hợp lệ";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $new_contract_detail = new BuyContractProductDetail2();
            $new_contract_detail->parent_id = $buy_contract_product_detail2->parent_id;
            $new_contract_detail->buy_contract2_id = $buy_contract2->id;
            $new_contract_detail->type = BuyContractProductDetail2::NVKD;

            $new_contract_detail->summary_detail_id = $detail->id;
            $new_contract_detail->customer_name = $detail->customer_name;
            $new_contract_detail->customer_id = $detail->customer_id;
            $new_contract_detail->order_request2_id = $detail->order_request2_id;

            $request_detail = $detail->detail;
            $request_detail->contract_qty += $detail->adjusted_qty;
            $request_detail->save();

            $new_contract_detail->qty = $detail->adjusted_qty;
            $new_contract_detail->product_id = $buy_contract_product_detail2->product_id;
            $new_contract_detail->unit_id = $buy_contract_product_detail2->unit_id;
            $new_contract_detail->save();

            $buy_contract_product_detail2->qty -= $detail->adjusted_qty;
            $buy_contract_product_detail2->save();
            if ($buy_contract_product_detail2->qty == 0) $buy_contract_product_detail2->delete();

            $summary_product = $buy_contract_product_detail2->summary_product;
            $summary_product->addition -= $detail->adjusted_qty;
            $summary_product->contract_qty -= $detail->adjusted_qty;
            $summary_product->save();

            $json->message = "Thao tác thành công";

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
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

    public function getDataForBillPaymentRequest($id)
    {
        $json = new stdClass();
        /** @var BuyContract2 $contract */
        $contract = BuyContract2::query()->where('id', $id)->with(['employee_create'])
            ->select('id', 'code', 'created_by', 'supplier_id')->first();

        list($status, $message, $data) = $contract->getDataForBillPaymentRequest();
        $contract->payment_money = $data;
        $json->success = $status;
        $json->message = $message;
        $json->data = $contract;
        return Response::json($json);
    }

    public function reOrder(Request $request) {
        DB::beginTransaction();
        try {
            $buy_contract_detail2_id = $request->buy_contract_detail2_id;
            $type = $request->type;

            $buy_contract_detail2 = BuyContractProductDetail2::query()->findOrFail($buy_contract_detail2_id);
            $buy_contract_detail2->status = BuyContractProductDetail2::HUY;
            $buy_contract_detail2->save();

            // cập nhật lại tồn kho đang về
            if ($buy_contract_detail2->type == 2) {
                $order_request_product = OrderRequestProduct2::query()->where('parent_id', $buy_contract_detail2->order_request2_id)
                    ->where('product_id', $buy_contract_detail2->product_id)->first();
                if ($order_request_product) {
                    $root_order_request_product = $order_request_product->root_order_request_product;
                    if ($root_order_request_product) {
                        $root_order_request_product->stock_incoming_contract -= $buy_contract_detail2->qty;
                        $root_order_request_product->save();
                    }
                }

            }

            // nếu hủy hết khách hàng của hợp đồng thì == hủy cả hợp đồng
            $contract_detail2_valid = BuyContractProductDetail2::query()
                ->where('parent_id', $buy_contract_detail2->parent_id)
                ->where('status', 1)->first();
            if (!$contract_detail2_valid) {
                $parent = $buy_contract_detail2->parent;
                $parent->status = 0;
                $parent->save();
            }

            // hủy đặt lại
            if ($type == 2) {
                $purchase_invoice_customer = $buy_contract_detail2->purchase_invoice_customer ?? null;
                if ($purchase_invoice_customer) {
                    $purchase_invoice_customer->contracted_qty -= $buy_contract_detail2->qty;
                    $purchase_invoice_customer->save();
                }
                // cập nhật lại tồn kho đang về
                if ($buy_contract_detail2->type == 2) {
                    $root_order_request_product->stock_incoming_pi += $buy_contract_detail2->qty;
                    $root_order_request_product->save();
                }

            }
            DB::commit();
            return $this->responseSuccess();
        }catch(Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }


    }

    public function delete(Request $request, $id) {
        $object = ThisModel::query()->findOrFail($id);

        if (!$object->canEdit()) {
            return $this->responseErrors('Không có quyền');
        }
        DB::beginTransaction();
        try {
            $object->product_details()->delete();
            $object->products()->delete();
            $object->payments()->delete();
            $object->shippings()->delete();
            $object->costs()->delete();
            $object->promotions()->delete();
            $object->product_guarantees()->delete();
            $object->fast_deliveries()->delete();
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
        return redirect()->route('import-record.index', ['type' => 'all'])->with($message);
    }

    public function exportWord(Request $request) {

        $object = ThisModel::getDataForShow($request->id);
        $template = fillReport($object->template, $object->print_data);
        $template = clearNull($template);

        Cache::put('view_word', $template, now()->addMinutes(5));

        return $this->responseSuccess();
    }

    public function renderExportWord() {
        if(Cache::has('view_word')) {
            $template = Cache::get('view_word');

            return view('print_export_word', compact('template'));
        }

        return view('not_found');
    }
}
