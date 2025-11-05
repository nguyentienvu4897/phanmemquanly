<?php

namespace App\Http\Controllers\Order;

use App\Helpers\CmcS3Helper;
use App\Http\Controllers\Controller;
use App\Model\Accounting\AccountDetail;
use App\Model\Order\InlandBuyContractNew;
use Illuminate\Http\Request;
use Auth;
use App\Model\Common\Notification;
use App\Product;
use App\Model\Product\Unit;
use App\Model\Sale\Supplier;

use Response;
use \stdClass;
use \Carbon\Carbon;
use DB;
use Illuminate\Support\Facades\Redis;
use App\Model\Order\InlandBuyContractNew as ThisModel;
use App\Model\Order\InlandBuyContractNewProduct;
use App\Model\Order\InlandBuyContractNewProductDetail;
use App\Model\Order\InlandOrderSummaryNewCustomerDetail;
use Yajra\DataTables\DataTables;
use Illuminate\Validation\Rule;
use App\Model\Common\ReportTemplate;
use App\Http\Traits\ResponseTrait;
use App\Model\Order\AssignDepartmentBallot\AssignHistory;
use App\Model\Order\InlandOrderRequestNew;
use App\Model\Order\OrderRequestDetailHistory;
use App\Model\Order\InlandOrderRequestNewProduct;
use App\Model\Order\InlandOrderRequestNewProductDetail;
use App\Model\Order\InlandOrderSummaryNew;
use App\Model\Order\InlandOrderSummaryNewProduct;
use App\Model\Order\InlandPurchaseInvoice;
use App\Model\Order\InlandPurchaseInvoiceProductDeliveryCustomer;
use App\Model\Order\OrderRequestProduct2;
use App\Model\Order\OrderStockProgress;
use App\Model\Order\OrderSummaryProduct2;
use App\Model\Order\RootOrderRequestProductDetail;
use Exception;
use Illuminate\Support\Facades\Log;
use Validator;

class InlandBuyContractNewController extends Controller
{
    use ResponseTrait;
    protected $view = 'orders.inland_buy_contract_new';

	public function index(Request $request)
    {
		$type = $request->type ?: 'index';
		$_type = $request->_type ?: 'index';
        return view($this->view.'.index', compact(['type', '_type']));
    }

    public function searchData(Request $request) {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                $result = '<a target="_blank" href="'.route('inlandBuyContractNew.show', $object->id).'">'.$object->code.'</a>';
                return $result;
            })
            ->editColumn('rule_contract_code', function ($object) {
                if ($object->rule_contract_id) {
                    return '<a target="_blank" href="'.route('ruleInlandBuyContract.show', $object->rule_contract_id).'">'.$object->rule_contract_code.'</a>';
                }
                return '';

            })
            ->editColumn('pi_number', function ($object) {
                if ($object->pi_number) {
                    return '<a target="_blank" href="'.route('inlandPurchaseInvoice.show', $object->inland_purchase_invoice_new_id).'">'.$object->pi_number.'</a>';
                }
                return '';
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
            ->editColumn('approver', function ($object) {
                return $object->approver ? $object->approver->fullname : '';
            })
            ->editColumn('approved_time', function ($object) {
                return $object->approved_time ? Carbon::parse($object->approved_time)->format('d/m/Y') : '';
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
                    $result = $result. ' <a href="'.route('inlandBuyContractNew.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa hợp đồng</a>';
                    $result = $result. ' <a href="'.route('inlandBuyContractNew.delete', $object->id).'" class="dropdown-item" title="Xóa"><i class="fa fa-angle-right"></i> Xóa hợp đồng</a>';
                }
                if ($object->canApprove()) {
                    $result = $result. ' <a href="'.route('inlandBuyContractNew.show', $object->id).'" class="dropdown-item" title="Duyệt"><i class="fa fa-angle-right"></i> Duyệt </a>';
                }
                if ($object->canProductArrived()) {
                    if ($object->type == 2 || $object->type == 3) {
                        $type = 'firm';
                    } else {
                        $type = 'free';
                    }
                    $result = $result. ' <a href="'.route('inlandProductArrivedNew.create').'?inland_buy_contract_new_id='.$object->id.'&type='.$type.'" class="dropdown-item" title="Báo hàng về"><i class="fa fa-angle-right"></i> Báo hàng về </a>';
                }
                $result = $result. ' <a href="' . route('inlandBuyContractNew.print', $object->id) . '" title="In" class="dropdown-item"><i class="fa fa-angle-right"></i> In hợp đồng</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action', 'rule_contract_code', 'pi_number'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create() {
        return view($this->view.'.create');
    }

    public function store(Request $request) {
        $rule = [
            'code' => 'required|unique:inland_buy_contract_news,code',
            'date' => 'required',
            'lang' => 'required',
            'template' => 'required',
            'supplier_id' => 'required|exists:customers,id',
            'status' => 'required|in:2,3',
            'type' => 'required',
            'shippings' => 'nullable|array|min:0',
			'shippings.*.address' => 'required',
			'shippings.*.time' => 'required|date',
			'payments' => 'required|array|min:1',
            'payments.*.percent' => 'required|numeric|min:0|max:100',
            'payments.*.amount' => 'required|numeric|min:0|max:999999999999',
            // 'payments.*.payment_method' => 'required',
			// 'payments.*.payment_time' => 'required',
            'payments.*.note' => 'nullable|max:255',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.inland_purchase_invoice_product_id' => 'required|exists:inland_purchase_invoice_products,id',
            'products.*.unit_id' => 'required|exists:units,id',
            'products.*.model_id' => 'required|exists:product_models,id',
            'products.*.qty' => 'required',
            'products.*.guarantee' => 'required',
            'products.*.note' => 'nullable|max:255',
            'products.*.details' => 'required|array|min:1',
            'products.*.details.*.type' => 'required',
            'products.*.details.*.inland_purchase_invoice_customer_id' => 'required',
            'products.*.details.*.price' => 'required',
            'products.*.details.*.qty' => 'required|numeric|min:1|max:999999999',
            'promotions' => 'nullable|array',
            'promotions.*.qty' => 'required|numeric|min:1|max:999999999',
            'promotions.*.price' => 'required|numeric|min:0|max:999999999999',
            'promotions.*.price_after_discount' => 'required|numeric|min:0|max:999999999999',
            'total_product_cost' => 'required|numeric|min:0|max:999999999999',
            'sum_cost' => 'required|numeric|max:999999999999',
            'total_vat_cost' => 'required|numeric|min:0|max:999999999999',
            'payed_cost' => 'required|numeric|min:0|max:999999999999',
            'attachments' => 'required|array|min:1',
            'attachments.*' => 'required|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg|max:30720',
            'costs.*.cost_id' => 'required|exists:costs,id|distinct',
            'costs.*.value' => 'required|numeric|max:999999999999|min:0',
            'costs.*.discount_value' => 'nullable|numeric|max:999999999999|min:0',
            'costs.*.root_value' => 'required|numeric|max:999999999999|min:0',

            'deputy_id' => 'required_if:supplier_type,2,3',
            'deputy_name' => 'required_if:supplier_type,2,3',
            'deputy_role' => 'required_if:supplier_type,2,3',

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
                        $rule['products.'.$key.'.details.'.$key1.'.customer_id'] = 'required';
                    }
                }
            }
        }
        if ($request->payments) {
            foreach ($request->payments as $key => $payment) {
                if ($payment['amount'] > 0) {
                    $rule['payments.'.$key.'.payment_method'] = 'required';
                    $rule['payments.'.$key.'.payment_time'] = 'required';
                }
            }
        }
        if ($request->type == 4) {
            $rule['parent_id'] = 'required';
        }

        $translate = [
            'attachments.*.required' => 'Bắt buộc phải chọn',
            'attachments.*.max' => 'Dung lượng file không quá 30MB',
            'attachments.*.file' => 'Không hợp lệ',
            'attachments.*.mimes' => 'Chỉ nhận file .pdf, .png, .jpg, .docx, .doc, .xls, .xlsx, .jpeg',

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
            $json->message = "Tạo hợp đồng thất bại!";
            return Response::json($json);
        }
        if (!auth()->user()->hasRole('Super Admin')) {
            if ($request->products) {
                foreach ($request->products as $product) {
                    $pi = InlandPurchaseInvoice::with(['buyer' => withInfo()])->where('pi_number', $product['pi_number'])->first();
                    $buyer = AssignHistory::query()->with('buyEmployee.info')->where([
                        'company_id' => $pi->buyer->info->company_id,
                        'brand_id' => $pi->brand_id,
                        'manufactures_id' => $pi->manufacture_id,
                    ])->whereNull('employee_date_to')->orderBy('created_at', 'desc')->first();
                    if (!isset($buyer) || (isset($buyer) && $buyer->buy_employee_id != auth()->user()->id)) {
                        return $this->responseErrors("Không đúng người mua hàng được phân công");
                    }
                }
            }
        }

		$supplier = Supplier::findOrFail($request->supplier_id);
		// if (!$supplier->buyer_id) {
		// 	$json->success = false;
        //     $json->message = "Chưa cài đặt người làm việc với nhà cung cấp này!";
        //     return Response::json($json);
		// }

        DB::beginTransaction();
        try {
            $object = new ThisModel();
            $object->date = $request->date;
            $object->supplier_id = $request->supplier_id;
            $object->supplier_type = $supplier->type;
            $object->supplier_name = $supplier->fullname;
            $object->deputy_id = $request->deputy_id;
            $object->deputy_name = $request->deputy_name;
            $object->deputy_role = $request->deputy_role;

            $object->total_product_cost = $request->total_product_cost;
            $object->sum_cost = $request->sum_cost;
            $object->total_vat_cost = $request->total_vat_cost;
            $object->payed_cost = $request->payed_cost;
            $object->status = $request->status;
            $object->note = $request->note;
            $object->lang = $request->lang;
            $object->template = $request->template;

            $object->signer_id = $request->signer_id;
            $object->signer_role_id = $request->signer_role_id;

            if ($request->type == 'free') {
                $object->type = 1;
            } else if ($request->type == 'firm') {
                $object->type = 2;
            } else {
                $object->type = $request->type;
            }
            $object->parent_id = $request->parent_id;
            $object->parent_code = $request->parent_code;
            $object->search = $request->search;

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'inland_buy_contract_news');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->code = $request->code;
            $object->save();

            $result = $object->syncDetails($request->products);
            if (!$result->success) {
                return Response::json($result);
            }

            $object->syncCosts($request->costs);
            $object->syncPayments($request->payments);
			$object->syncShippings($request->shippings);
			$object->syncPromotions($request->promotions);
			$object->syncFastDeliveries($request->fast_deliveries);

            if ($object->status == 2) {
                $pi_numbers = [];
                foreach ($request->products as $product) {
                    if (!in_array($product['pi_number'], $pi_numbers)) {
                        array_push($pi_numbers, $product['pi_number']);
                    }
                }
                foreach ($pi_numbers as $pi_number) {
                    $purchase_invoice = InlandPurchaseInvoice::query()->where('pi_number', $pi_number)->first();
                    $object->attachments .= ' '.$purchase_invoice->attachments;
                    $object->save();
                }
            }

            $json->success = true;

            if ($object->status == 3) {
                $json->message = "Hợp đồng của bạn đã được lưu";
            } else if ($object->status == 2) {
                $object->send();
                $object->received_time = Carbon::now();
                // luu ngay gửi duyệt về phiếu yêu cầu
                $inland_order_request_new_ids = InlandBuyContractNewProductDetail::query()->where('inland_buy_contract_new_id', $object->id)->pluck('inland_order_request_new_id');
                $order2s = InlandOrderRequestNew::query()->whereIn('id', $inland_order_request_new_ids)->get();
                foreach ($order2s as $order2) {
                    $order2->send_contract_date = Carbon::now();
                    $order2->save();
                }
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
            'code' => 'required|unique:inland_buy_contract_news,code,'.$id.',id',
            'date' => 'required',
            'lang' => 'required',
            'template' => 'required',
            'supplier_id' => 'required|exists:customers,id',
            'status' => 'required|in:2,3',
            'type' => 'required',
            'shippings' => 'nullable|array|min:0',
			'shippings.*.address' => 'required',
			'shippings.*.time' => 'required|date',
			'payments' => 'required|array|min:1',
            'payments.*.percent' => 'required|numeric|min:0|max:100',
            'payments.*.amount' => 'required|numeric|min:0|max:999999999999',
            // 'payments.*.payment_method' => 'required',
			// 'payments.*.payment_time' => 'required',
            'payments.*.note' => 'nullable|max:255',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.inland_purchase_invoice_product_id' => 'required|exists:inland_purchase_invoice_products,id',
            'products.*.unit_id' => 'required|exists:units,id',
            'products.*.model_id' => 'required|exists:product_models,id',
            'products.*.qty' => 'required',
            'products.*.guarantee' => 'required',
            'products.*.note' => 'nullable|max:255',
            'products.*.details' => 'required|array|min:1',
            'products.*.details.*.type' => 'required',
            'products.*.details.*.inland_purchase_invoice_customer_id' => 'required',
            'products.*.details.*.price' => 'required',
            'products.*.details.*.qty' => 'required|numeric|min:1|max:999999999',
            'promotions' => 'nullable|array',
            'promotions.*.qty' => 'required|numeric|min:1|max:999999999',
            'promotions.*.price' => 'required|numeric|min:0|max:999999999999',
            'promotions.*.price_after_discount' => 'required|numeric|min:0|max:999999999999',
            'total_product_cost' => 'required|numeric|min:0|max:999999999999',
            'sum_cost' => 'required|numeric|max:999999999999',
            'total_vat_cost' => 'required|numeric|min:0|max:999999999999',
            'payed_cost' => 'required|numeric|min:0|max:999999999999',
            'attachments.*' => 'required|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg|max:30720',
            'costs.*.cost_id' => 'required|exists:costs,id|distinct',
            // 'costs.*.root_value' => 'required|numeric|max:999999999999|mix:0',
            'costs.*.value' => 'required|numeric|max:999999999999|min:0',
            'costs.*.discount_value' => 'nullable|numeric|max:999999999999|min:0',
            'costs.*.root_value' => 'required|numeric|max:999999999999|min:0',

            'deputy_id' => 'required_if:supplier_type,2,3',
            'deputy_name' => 'required_if:supplier_type,2,3',
            'deputy_role' => 'required_if:supplier_type,2,3',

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
                        $purchase_invoice_customer = InlandPurchaseInvoiceProductDeliveryCustomer::query()->find($detail['inland_purchase_invoice_customer_id']);
                        if (!$purchase_invoice_customer) {
                            $message = 'Khách hàng trên hợp đồng và PI có sự thay đổi.Vui lòng kiểm tra lại!';
                        } else {
                            $available_qty = $purchase_invoice_customer->qty - $purchase_invoice_customer->contracted_qty;
                            if ($detail['qty'] > $available_qty) {
                                $message = 'Số lượng lập hợp đồng không hợp lệ!';
                            }
                        }
                    } else {
                        $rule['products.'.$key.'.details.'.$key1.'.delivery_expected_time'] = 'required';
                        $rule['products.'.$key.'.details.'.$key1.'.customer_id'] = 'required';
                    }


                }
            }
        }
        if ($request->payments) {
            foreach ($request->payments as $key => $payment) {
                if ($payment['amount'] > 0) {
                    $rule['payments.'.$key.'.payment_method'] = 'required';
                    $rule['payments.'.$key.'.payment_time'] = 'required';
                }
            }
        }


        if ($object->attachments) {
            $rule['attachments'] = 'nullable|array';
        } else {
            $rule['attachments'] = 'required|array|min:1';
        }

        if ($request->type == 4) {
            $rule['parent_id'] = 'required';
        }

        $translate = [
            'attachments.*.required' => 'Bắt buộc phải chọn',
            'attachments.*.file' => 'Không hợp lệ',
            'attachments.*.mimes' => 'Chỉ nhận file .pdf, .png, .jpg, .docx, .doc, .xls, .xlsx, .jpeg',
            'attachments.*.max' => 'Dung lượng file không quá 30MB',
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
            $json->message = $message ?? 'Sửa hợp đồng thất bại!';
            return Response::json($json);
        }



		$supplier = Supplier::findOrFail($object->supplier_id);
		// if (!$supplier->buyer_id) {
		// 	$json->success = false;
        //     $json->message = "Chưa cài đặt người làm việc với nhà cung cấp này!";
        //     return Response::json($json);
		// }

        DB::beginTransaction();
        try {
            $object->code = $request->code;
            $object->date = $request->date;
            $object->supplier_id = $request->supplier_id;
            $object->supplier_type = $supplier->type;
            $object->supplier_name = $supplier->fullname;
            $object->deputy_id = $request->deputy_id;
            $object->deputy_name = $request->deputy_name;
            $object->deputy_role = $request->deputy_role;

            $object->total_product_cost = $request->total_product_cost;
            $object->sum_cost = $request->sum_cost;
            $object->total_vat_cost = $request->total_vat_cost;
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

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'inland_buy_contract_news');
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
			$object->syncFastDeliveries($request->fast_deliveries);

            if ($object->status == 2) {
                $pi_numbers = [];
                foreach ($request->products as $product) {
                    if (!in_array($product['pi_number'], $pi_numbers)) {
                        array_push($pi_numbers, $product['pi_number']);
                    }
                }
                foreach ($pi_numbers as $pi_number) {
                    $purchase_invoice = InlandPurchaseInvoice::query()->where('pi_number', $pi_number)->first();
                    $object->attachments .= ' '.$purchase_invoice->attachments;
                    $object->save();
                }
            }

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
            $object->annex_additions()->delete();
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
        return redirect()->back()->with($message);
    }

    public function updateFile(Request $request, $id)
    {
        $object = ThisModel::findOrFail($id);
        $json = new stdClass();
        DB::beginTransaction();
        try {
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'inland_buy_contract_news');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }
            $object->save();
            $json->success = true;
            $json->message = "Thao tác thành công";

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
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
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'inland_buy_contract_news');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->comment = $request->comment;
            $object->status = $request->status;
            $object->approver_id = Auth::user()->id;
            $object->approver_role_id = Auth::user()->roles[0]->id;
            $object->approver_role = Auth::user()->roles[0]->display_name;
            if ($object->status == 1) $object->approved_time = Carbon::now();
            $object->save();
            // lưu lịch sử cập nhật ngày dự kiến giao hang về phiếu yêu cầu
            $details = InlandBuyContractNewProductDetail::query()->where('inland_buy_contract_new_id', $object->id)
            ->with([
                'parent' => function ($q) {
                    $q->with(['inland_purchase_invoice_product', 'inland_purchase_invoice']);
                },
            ])->get();
            foreach ($details as $detail) {
                if ($object->status == 1) {
                    $order_request_detail = $detail->inland_order_request_detail;
                    if ($order_request_detail) {
                        $order_stock_pi = OrderStockProgress::query()->where('orderable_id', $order_request_detail->id)->where('orderable_type', InlandOrderRequestNewProductDetail::class)
                            ->where('objectable_id', $detail->parent->inland_purchase_invoice->id)->where('objectable_type', InlandPurchaseInvoice::class)->first();
                            if ($order_stock_pi) {
                                $order_stock_pi->qty -= $detail->qty;
                                $order_stock_pi->save();
                            }

                            $stock_contract = OrderStockProgress::query()->where('orderable_id', $order_request_detail->id)->where('orderable_type', InlandOrderRequestNewProductDetail::class)
                            ->where('objectable_id', $object->id)->where('objectable_type', InlandBuyContractNew::class)->first();
                            if ($stock_contract){
                                $stock_contract->qty += $detail->qty;
                                $stock_contract->save();
                            } else {
                                OrderStockProgress::create([
                                    'orderable_id' => $order_request_detail->id,
                                    'orderable_type' => InlandOrderRequestNewProduct::class,
                                    'product_id' => $order_request_detail->parent->product_id,
                                    'qty' => $detail->qty,
                                    'objectable_id' => $object->id,
                                    'objectable_type' => InlandBuyContractNew::class,
                                    'expected_time' => $detail->expected_time
                                ]);
                            }

                        $root_order_request_detail = $order_request_detail->root_detail;
                        OrderRequestDetailHistory::saveDataOrder2('delivery_expected_time', $root_order_request_detail->id, $detail->delivery_expected_time, InlandBuyContractNew::class);
                        OrderRequestDetailHistory::saveDataOrder2('expected_time', $root_order_request_detail->id, $detail->expected_time, InlandBuyContractNew::class);

                        $root_order_request_detail->delivery_expected_time = $detail->delivery_expected_time;
                        $root_order_request_detail->expected_time = $detail->expected_time;
                        $root_order_request_detail->status = RootOrderRequestProductDetail::DANG_SAN_XUAT;
                        $root_order_request_detail->save();
                    }

                    // lưu tồn kho đang về về phiếu yêu cầu đặt hàng gốc
                    if ($detail->type == 2) {
                        $order_request_product = InlandOrderRequestNewProduct::query()->where('parent_id', $detail->inland_order_request_new_id)
                        ->where('product_id', $detail->product_id)->first();
                        if ($order_request_product) {
                            $order_stock_pi = OrderStockProgress::query()->where('orderable_id', $order_request_product->id)->where('orderable_type', InlandOrderRequestNewProduct::class)
                            ->where('objectable_id', $detail->parent->inland_purchase_invoice->id)->where('objectable_type', InlandPurchaseInvoice::class)->first();
                            if ($order_stock_pi) {
                                $order_stock_pi->qty -= $detail->qty;
                                $order_stock_pi->save();
                            }

                            $stock_contract = OrderStockProgress::query()->where('orderable_id', $order_request_product->id)->where('orderable_type', InlandOrderRequestNewProduct::class)
                            ->where('objectable_id', $object->id)->where('objectable_type', InlandBuyContractNew::class)->first();
                            if ($stock_contract){
                                $stock_contract->qty += $detail->qty;
                                $stock_contract->save();
                            } else {
                                OrderStockProgress::create([
                                    'orderable_id' => $order_request_product->id,
                                    'orderable_type' => InlandOrderRequestNewProduct::class,
                                    'product_id' => $order_request_product->product_id,
                                    'qty' => $detail->qty,
                                    'objectable_id' => $object->id,
                                    'objectable_type' => InlandBuyContractNew::class,
                                    'expected_time' => $detail->expected_time
                                ]);
                            }



                            $root_order_request_product = $order_request_product->root_order_request_product;
                            if ($root_order_request_product) {
                                $root_order_request_product->stock_incoming_pi -= $detail->qty;
                                $root_order_request_product->stock_incoming_contract += $detail->qty;
                                $root_order_request_product->save();
                            }
                        } else {
                            $order_summary_product2 = InlandOrderSummaryNewProduct::query()->where('id', $detail->parent->inland_purchase_invoice_product->inland_order_summary_new_product_id)->first();
                            $order_stock_pi = OrderStockProgress::query()->where('orderable_id', $order_summary_product2->id)->where('orderable_type', InlandOrderSummaryNewProduct::class)
                            ->where('objectable_id', $detail->parent->inland_purchase_invoice->id)->where('objectable_type', InlandPurchaseInvoice::class)->first();
                            if ($order_stock_pi) {
                                $order_stock_pi->qty -= $detail->qty;
                                $order_stock_pi->save();
                            }

                            $stock_contract = OrderStockProgress::query()->where('orderable_id', $order_summary_product2->id)->where('orderable_type', InlandOrderSummaryNewProduct::class)
                            ->where('objectable_id', $object->id)->where('objectable_type', InlandBuyContractNew::class)->first();
                            if ($stock_contract){
                                $stock_contract->qty += $detail->qty;
                                $stock_contract->save();
                            } else {
                                OrderStockProgress::create([
                                    'orderable_id' => $order_summary_product2->id,
                                    'orderable_type' => InlandOrderSummaryNewProduct::class,
                                    'product_id' => $order_summary_product2->product_id,
                                    'qty' => $detail->qty,
                                    'objectable_id' => $object->id,
                                    'objectable_type' => InlandBuyContractNew::class,
                                    'expected_time' => $detail->expected_time
                                ]);
                            }

                        }
                    }
                }
                // nếu không duyệt thì cập nhật lại sl cho PI
                if ($object->status == 3) {
                    $inland_order_request_new_detail = InlandOrderRequestNewProductDetail::query()->find($detail->inland_order_request_new_detail_id);
                    if ($inland_order_request_new_detail) {
                        $root_order_request_detail = $inland_order_request_new_detail->root_detail;
                        $root_order_request_detail->send_contract_date = null;
                        $root_order_request_detail->save();
                    }

                    // cập nhật số lượng đã tạo hợp đồng về PI
                    $pi_customer = InlandPurchaseInvoiceProductDeliveryCustomer::query()->where('id', $detail->inland_purchase_invoice_customer_id)->first();
                    $pi_customer->contracted_qty -= $detail->qty;
                    $pi_customer->save();

                }

            }
            $json->success = true;
            $json->message = "Thao tác thành công";

            $notification = new Notification();
            $notification->url = route("inlandBuyContractNew.show", $object->id, false);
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
            $notification->url = route("inlandBuyContractNew.show", $object->id, false);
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
        $object = ThisModel::findOrFail($id);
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
        $data = InlandBuyContractNewProduct::from('inland_buy_contract_new_products as bcp')
            ->join('inland_buy_contract_news as bc', 'bcp.parent_id', '=', 'bc.id')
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

    public function getDataForProductArrived($id) {
        $result = ThisModel::getDataForProductArrived($id);

        // check hợp đồng còn có thể tạo invoice
        // if (count($result->products) > 0) {
        //     $can_create_invoice = true;
        // }
        // if (!$can_create_invoice) {
        //     return $this->responseErrors('Hợp đồng không còn hàng có thể tạo Invoice');
        // }

        return $this->responseSuccess(['contract' => $result]);
    }

    public function getDataProduct($id, $product_id) {
        $json = new stdClass();
        $json->success = true;
        $json->data = InlandBuyContractNewProduct::getDataForAnnex($id, $product_id);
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
            $ids = InlandBuyContractNewProductDetail::where('type', 1)
                ->where('summary_detail_id', $request->summary_detail_id)
                ->pluck('inland_buy_contract_new_id')
                ->toArray();
        } else {
            $ids = InlandBuyContractNewProductDetail::where('type', 2)
                ->where('summary_product_id', $request->summary_product_id)
                ->pluck('inland_buy_contract_new_id')
                ->toArray();
        }
        $json->data = ThisModel::whereIn('id', $ids)
            ->with([
                'employee_create' => withInfo()
            ])->get();
        return Response::json($json);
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

    public function getDataForBillPaymentRequest($id, Request $request)
    {
        $json = new stdClass();
        /** @var InlandBuyContractNew $contract */
        $contract = InlandBuyContractNew::query()->where('id', $id)->with(['employee_create'])
            ->select('id', 'code', 'created_by', 'supplier_id')->first();

        list($status, $message, $data) = $contract->getDataForBillPaymentRequest($request);
        $contract->payment_money = $data;
        $json->success = $status;
        $json->message = $message;
        $json->data = $contract;
        return Response::json($json);
    }

    public function reOrder(Request $request) {
        DB::beginTransaction();
        try {
            $inland_buy_contract_new_detail_id = $request->inland_buy_contract_new_detail_id;
            $type = $request->type;

            $inland_buy_contract_new_detail = InlandBuyContractNewProductDetail::query()->findOrFail($inland_buy_contract_new_detail_id);
            $inland_buy_contract_new_detail->status = InlandBuyContractNewProductDetail::HUY;
            $inland_buy_contract_new_detail->save();

            $stock_contract = OrderStockProgress::query()->where('orderable_id', $inland_buy_contract_new_detail->inland_order_request_new_detail_id)->where('orderable_type', InlandOrderRequestNewProductDetail::class)
            ->where('objectable_id', $inland_buy_contract_new_detail->inland_buy_contract_new_id)->where('objectable_type', InlandBuyContractNew::class)->first();
            if ($stock_contract) {
                $stock_contract->qty -= $inland_buy_contract_new_detail->qty;
                $stock_contract->save();
            }

            // cập nhật lại tồn kho đang về
            if ($inland_buy_contract_new_detail->type == 2) {
                $order_request_product = InlandOrderRequestNewProduct::query()->where('parent_id', $inland_buy_contract_new_detail->inland_order_request_new_id)
                ->where('product_id', $inland_buy_contract_new_detail->product_id)->first();
                if ($order_request_product) {
                    if ($type == 1) {
                        $order_request_product->arriving_qty -= $inland_buy_contract_new_detail->qty;
                        $order_request_product->save();
                    }

                    $stock_contract = OrderStockProgress::query()->where('orderable_id', $order_request_product->id)->where('orderable_type', InlandOrderRequestNewProduct::class)
                    ->where('objectable_id', $inland_buy_contract_new_detail->inland_buy_contract_new_id)->where('objectable_type', InlandBuyContractNew::class)->first();
                    if ($stock_contract) {
                        $stock_contract->qty -= $inland_buy_contract_new_detail->qty;
                        $stock_contract->save();
                    }

                    $root_order_request_product = $order_request_product->root_order_request_product;
                    if ($root_order_request_product) {
                        $root_order_request_product->stock_incoming_contract -= $inland_buy_contract_new_detail->qty;
                        $root_order_request_product->save();
                    }

                    if ($type == 2) { // hủy đặt lại
                        if ($root_order_request_product) {
                            $root_order_request_product->stock_incoming_pi += $inland_buy_contract_new_detail->qty;
                            $root_order_request_product->save();
                        }

                        $stock_pi = OrderStockProgress::query()->where('orderable_id', $order_request_product->id)->where('orderable_type', InlandOrderRequestNewProduct::class)
                        ->where('objectable_id', $inland_buy_contract_new_detail->inland_purchase_invoice_customer->inland_purchase_invoice_id)->where('objectable_id', InlandPurchaseInvoice::class)->first();
                        if ($stock_pi) {
                            $stock_pi->qty += $inland_buy_contract_new_detail->qty;
                            $stock_pi->save();
                        }
                    }
                } else {
                    $order_summary_product2 = InlandOrderSummaryNewProduct::query()->where('id', $inland_buy_contract_new_detail->parent->inland_purchase_invoice_product->inland_order_summary_new_product_id)->first();
                    if ($type == 1) {
                        $order_summary_product2->arriving_qty -= $inland_buy_contract_new_detail->qty;
                        $order_summary_product2->save();
                    }
                    $stock_contract = OrderStockProgress::query()->where('orderable_id', $order_summary_product2->id)->where('orderable_type', InlandOrderSummaryNewProduct::class)
                    ->where('objectable_id', $inland_buy_contract_new_detail->inland_buy_contract_new_id)->where('objectable_type', InlandBuyContractNew::class)->first();
                    if ($stock_contract) {
                        $stock_contract->qty -= $inland_buy_contract_new_detail->qty;
                        $stock_contract->save();
                    }
                    if ($type == 2) { // hủy đặt lại
                        $order_stock_pi = OrderStockProgress::query()->where('orderable_id', $order_summary_product2->id)->where('orderable_type', InlandOrderSummaryNewProduct::class)
                        ->where('objectable_id', $inland_buy_contract_new_detail->inland_purchase_invoice_customer->inland_purchase_invoice_id)->where('objectable_type', InlandPurchaseInvoice::class)->first();
                        if ($order_stock_pi) {
                            $order_stock_pi->qty += $inland_buy_contract_new_detail->qty;
                            $order_stock_pi->save();
                        }
                    }
                }

            }

            // nếu hủy hết khách hàng của hợp đồng thì == hủy cả hợp đồng
            $contract_detail_valid = InlandBuyContractNewProductDetail::query()
            ->where('parent_id', $inland_buy_contract_new_detail->parent_id)
            ->where('status', 1)->first();
            if (!$contract_detail_valid) {
                $parent = $inland_buy_contract_new_detail->parent;
                $parent->status = 0;
                $parent->save();
            }

            // hủy đặt lại
            if ($type == 2) {
                $inland_purchase_invoice_customer = $inland_buy_contract_new_detail->inland_purchase_invoice_customer ?? null;
                if ($inland_purchase_invoice_customer) {
                    $inland_purchase_invoice_customer->contracted_qty -= $inland_buy_contract_new_detail->qty;
                    $inland_purchase_invoice_customer->save();
                }
                $stock_pi = OrderStockProgress::query()->where('orderable_id', $inland_buy_contract_new_detail->inland_order_request_new_detail_id)->where('orderable_type', InlandOrderRequestNewProductDetail::class)
                ->where('objectable_id', $inland_buy_contract_new_detail->inland_purchase_invoice_customer->inland_purchase_invoice_id)->where('objectable_id', InlandPurchaseInvoice::class)->first();
                if ($stock_pi) {
                    $stock_pi->qty += $inland_buy_contract_new_detail->qty;
                    $stock_pi->save();
                }

            }
            DB::commit();
            return $this->responseSuccess();
        }catch(Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }


    }
}
