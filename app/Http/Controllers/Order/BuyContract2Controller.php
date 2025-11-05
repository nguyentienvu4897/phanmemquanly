<?php

namespace App\Http\Controllers\Order;


use App\Contract;

use App\CustomClasses\Report;
use App\Helpers\CmcS3Helper;
use App\Http\Controllers\Controller;
use App\Model\Accounting\AccountDetail;
use App\Model\Order\BuyContract2;
use App\Model\Order\ImportRecord;
use Illuminate\Http\Request;
use Auth;
use App\Model\Common\Notification;
use App\Product;
use App\Model\Product\Unit;
use App\Model\Sale\Supplier;

use Illuminate\Support\Facades\View;
use PhpOffice\PhpWord\Reader\Word2007\Document;

use PhpOffice\PhpWord\TemplateProcessor;
use Response;
use Validator;
use \stdClass;
use \Carbon\Carbon;
use DB;
use Illuminate\Support\Facades\Redis;
use App\Model\Order\BuyContract2 as ThisModel;
use App\Model\Order\BuyContractProduct2;
use App\Model\Order\BuyContractProductDetail2;
use App\Model\Order\OrderSummaryProductCustomerDetail2;
use Yajra\DataTables\DataTables;
use Illuminate\Validation\Rule;
use App\Model\Common\ReportTemplate;
use App\Http\Traits\ResponseTrait;
use App\Model\Order\AssignDepartmentBallot\AssignHistory;
use App\Model\Order\OrderRequest2;
use App\Model\Order\OrderRequestDetailHistory;
use App\Model\Order\OrderRequestProduct2;
use App\Model\Order\OrderRequestProductDetail2;
use App\Model\Order\OrderStockProgress;
use App\Model\Order\OrderSummaryProduct2;
use App\Model\Order\PurchaseInvoice;
use App\Model\Order\PurchaseInvoiceProductDeliveryCustomer;
use App\Model\Order\RootOrderRequestProductDetail;
use Exception;
use Illuminate\Support\Facades\Log;

class BuyContract2Controller extends Controller
{
    use ResponseTrait;
    protected $view = 'orders.buy_contract2';

	public function index(Request $request)
    {
		$type = $request->type ?: 'index';
        return view($this->view.'.index', compact(['type']));
    }

    public function searchData(Request $request) {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                $result = '<a href="'.route('buyContract2.show', $object->id).'">'.$object->code.'</a>';
                return $result;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('payed_cost', function ($object) {
                return formatCurrency($object->payed_cost, 2)." ".$object->currency;
            })
            ->editColumn('approver', function ($object) {
                return $object->approver ? $object->approver->fullname : '';
            })
            ->editColumn('approved_time', function ($object) {
                return $object->approved_time ? Carbon::parse($object->approved_time)->format('d/m/Y') : '';
            })
            ->editColumn('supplier', function ($object) {
                if ($object->supplier_id) {
                    $supplier = Supplier::findOrFail($object->supplier_id);
                    return $supplier->code .' - '.$object->supplier_name;
                }
                return '';
            })

            ->editColumn('status', function ($object) {
               return getStatus($object->status, ThisModel::STATUSES);
            })
            // ->editColumn('delivery_expected_time', function ($object) {
            //    $obj = $object->products()->orderBy('delivery_expected_time')->first();
            //    return $obj->delivery_expected_time ? Carbon::parse($obj->delivery_expected_time)->format('d/m/Y') : '';
            // })
            // ->editColumn('expected_time', function ($object) {
            //     $obj = $object->products()->orderBy('expected_time')->first();
            //     return $obj->expected_time ? Carbon::parse($obj->expected_time)->format('d/m/Y') : '';
            // })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) {
                    $result = $result. ' <a href="'.route('buyContract2.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa hợp đồng</a>';
                    $result = $result. ' <a href="' . route('buyContract2.delete', $object->id) . '" title="Xóa" class="dropdown-item delete"><i class="fa fa-angle-right"></i> Xóa hợp đồng</a>';
                }
                if ($object->canApprove()) {
                    $result = $result. ' <a href="'.route('buyContract2.show', $object->id).'" class="dropdown-item" title="Duyệt"><i class="fa fa-angle-right"></i> Duyệt </a>';
                }
                $result = $result. ' <a href="' . route('buyContract2.print', $object->id) . '" title="In" class="dropdown-item"><i class="fa fa-angle-right"></i> In hợp đồng</a>';
                // $result = $result. ' <a href="' . route('buyContract2.printExtraContent', $object->id) . '" title="In phụ lục" class="dropdown-item"><i class="fa fa-angle-right"></i> In phụ lục</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create() {
        return view($this->view.'.create');
    }

    public function store(Request $request) {
        $rule = [
            'code' => 'required|unique:buy_contract2,code',
            'date' => 'required|date_format:Y-m-d',
            'lang' => 'required',
            'template' => 'required',
            'supplier_id' => 'required|exists:customers,id',
            'status' => 'required|in:2,3',
            'shippings' => 'required|array|min:0',
			'shippings.*.condition_id' => 'required|exists:shipping_conditions,id',
			'shippings.*.address' => 'required_if:shippings.*.start_port_id,null',
			'shippings.*.start_port_id' => 'required_if:shippings.*.address,null',
			'shippings.*.time' => 'required|date',
			'shippings.*.method' => 'required',
			'shippings.*.group_end_port_id' => 'required',
			'payments' => 'required|array',
            'payments.*.percent' => 'required|numeric|min:0|max:100',
            'payments.*.amount' => 'required|numeric|min:0|max:999999999999',
            // 'payments.*.payment_method' => 'required',
			// 'payments.*.payment_time' => 'required',
            'payments.*.note' => 'nullable|max:255',
            'products' => 'required_if:only_promotion,0|array',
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
            'products.*.details.*.purchase_invoice_customer_id' => 'required|exists:purchase_invoice_product_delivery_customers,id',
            'promotions' => 'required_if:only_promotion,1|array',
            'promotions.*.qty' => 'required|numeric|max:999999999|min:0',
            'promotions.*.price' => 'required|numeric|max:999999999999|min:0',
            'promotions.*.price_after_discount' => 'required|numeric|max:999999999999|min:0',
            'promotions.*.delivery_expected_time' => 'required',
            'promotions.*.expected_time' => 'required',
            'promotions.*.expected_port' => 'required',
            'promotions.*.method' => 'required',
            'promotions.*.guarantee' => 'required',
            'promotions.*.group_end_port_id' => 'required',
            'product_guarantees' => 'nullable|array',
            'product_guarantees.*.qty' => 'required|numeric|max:999999999|min:1',
            'product_guarantees.*.price' => 'required|numeric|max:999999999999|min:0',
            'product_guarantees.*.price_after_discount' => 'required|numeric|max:999999999999|min:0',
            'product_guarantees.*.delivery_expected_time' => 'required',
            'product_guarantees.*.expected_time' => 'required',
            'product_guarantees.*.expected_port' => 'required',
            'product_guarantees.*.method' => 'required',
            'product_guarantees.*.guarantee' => 'required',
            'product_guarantees.*.group_end_port_id' => 'required',
            'total_product_cost' => 'required|numeric|max:999999999999|min:0',
            'sum_cost' => 'required|numeric|max:999999999999|min:0',
            'sale_invoice' => 'required|numeric|min:0|max:999999999999',
            'payed_cost' => 'required|numeric|min:0|max:999999999999',
            'attachments' => 'required|array|min:1',
            'attachments.*' => 'required|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg,zip|max:20000',
            'costs.*.cost_id' => 'required|exists:costs,id|distinct',
            'costs.*.value' => 'required|numeric|max:999999999999|min:0',
            'costs.*.discount_value' => 'nullable|numeric|max:999999999999|min:0',
            'costs.*.value_after_discount' => 'required|numeric|max:999999999999|min:0',
            // 'costs.*.attachment' => 'nullable|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg,zip|max:5000',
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

            'product_discrepancies' => 'nullable|array',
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
        if ($request->documents) {
            $rule['attachments'] = 'nullable|array';
        }
        if ($request->only_promotion) {
            if (!empty($request->product_guarantees) || !empty($request->product_discrepancies)) {
                $rule['promotions'] = 'nullable|array';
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
        if ($request->type == 2) {
            $rule['parent_id'] = 'required';
        }

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo hợp đồng thất bại!', $validate->errors());
        }

        if ($request->promotions) {
            foreach($request->promotions as $p) {
                $product = Product::find($p['product_id']);
                if (!$product->english_name) {
                    return $this->responseErrors("Hàng ".$product->name." chưa có tên Tiếng Anh!");
                }
                $unit = Unit::find($p['unit_id']);
                if (!$unit->english_name) {
                    return $this->responseErrors("Đơn vị ".$unit->name." chưa có tên Tiếng Anh!");
                }
            }
        }
        if ($request->product_guarantees) {
            foreach($request->product_guarantees as $p) {
                $product = Product::find($p['product_id']);
                if (!$product->english_name) {
                    return $this->responseErrors("Hàng ".$product->name." chưa có tên Tiếng Anh!");
                }
                $unit = Unit::find($p['unit_id']);
                if (!$unit->english_name) {
                    return $this->responseErrors("Đơn vị ".$unit->name." chưa có tên Tiếng Anh!");
                }
            }
        }
        if (!auth()->user()->hasRole('Super Admin')) {
            if ($request->products) {
                foreach ($request->products as $product) {
                    $pi = PurchaseInvoice::with(['buyer' => withInfo()])->where('pi_number', $product['pi_number'])->first();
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
        //     return $this->responseErrors('Chưa cài đặt người làm việc với nhà cung cấp này!');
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
            $object->only_promotion = $request->only_promotion;

            if ($request->documents) {
                $object->attachments = join(', ', $request->documents);
            }
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'buy_contract2s');
                if ($request->documents) {
                    $arr_diff = array_diff($results, $request->documents);
                    if (count($arr_diff) > 0) {
                        $request->documents = array_merge($request->documents, $arr_diff);
                    }
                    $object->attachments = join(', ', $request->documents);
                } else {
                    $results[] = $object->attachments;
                    $object->attachments = join(', ', $results);
                }
            }


            $object->code = $request->code;
            $object->search = $request->search;
            $object->save();

            $result = $object->syncDetails($request->products);
            if (!$result->success) {
                return $this->responseErrors('Thao tác thất bại', $result->message);
            }


            $object->syncCosts($request->costs);
            $object->syncPayments($request->payments);
			$object->syncShippings($request->shippings);
			$object->syncPromotions($request->promotions);
			$object->syncProductGuarantees($request->product_guarantees);
			$object->syncProductDiscrepancies($request->product_discrepancies);
			$object->syncFastDeliveries($request->fast_deliveries);

            if ($object->status == 2) {
                $pi_numbers = [];
                if (isset($request->products)) {
                    foreach ($request->products as $product) {
                        if (!in_array($product['pi_number'], $pi_numbers)) {
                            array_push($pi_numbers, $product['pi_number']);
                        }
                    }
                }
                if (isset($request->promotions)) {
                    foreach ($request->promotions as $product) {
                        if (!in_array($product['pi_number'], $pi_numbers)) {
                            if ($product['pi_number']) {
                                array_push($pi_numbers, $product['pi_number']);
                            }
                        }
                    }
                }
                // foreach ($pi_numbers as $pi_number) {
                //     $purchase_invoice = PurchaseInvoice::query()->where('pi_number', $pi_number)->first();
                //     $object->attachments .= ' '.$purchase_invoice->attachments;
                //     $object->save();
                // }
            }

            $message = 'Thao tác thành công!';
            if ($object->status == 3) {
                $message = "Hợp đồng của bạn đã được lưu";
            } else if ($object->status == 2) {
                $object->send();
                $object->received_time = Carbon::now();
                $object->save();
                $message = "Hợp đồng của bạn đã được gửi duyệt";
            }
            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e);
            throw new Exception($e->getMessage());
        }
    }

    public function show(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        return view($this->view.'.show', compact(['object', 'data']));
    }

    public function edit(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $data = ThisModel::getDataForEdit($id);
        return view($this->view.'.edit', compact(['object', 'data']));
    }

    public function update(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Không đủ quyền!');
        }
        $rule = [
            'code' => 'required|unique:buy_contract2,code,'.$id.',id',
            'date' => 'required',
            'lang' => 'required',
            'template' => 'required',
            'supplier_id' => 'required|exists:customers,id',
            'status' => 'required|in:2,3',
            'shippings' => 'required|array|min:0',
			'shippings.*.condition_id' => 'required|exists:shipping_conditions,id',
			'shippings.*.address' => 'required_if:shippings.*.start_port_id,null',
			'shippings.*.start_port_id' => 'required_if:shippings.*.address,null',
			'shippings.*.time' => 'required|date',
			'shippings.*.method' => 'required',
            'shippings.*.group_end_port_id' => 'required',
			'payments' => 'required|array',
            'payments.*.percent' => 'required|numeric|min:0|max:100',
            'payments.*.amount' => 'required|numeric|min:0|max:999999999999',
            // 'payments.*.payment_method' => 'required',
			// 'payments.*.payment_time' => 'required',
            'payments.*.note' => 'nullable|max:255',
            'products' => 'required_if:only_promotion,0|array',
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
            'products.*.details.*.purchase_invoice_customer_id' => 'required|exists:purchase_invoice_product_delivery_customers,id',
            // 'products.*.details.*.order_request_detail2_id' => 'required',
            'products.*.details.*.price' => 'required|min:0',
            'products.*.details.*.qty' => 'required|numeric|max:999999999|min:1',
            'promotions' => 'required_if:only_promotion,1|array',
            'promotions.*.qty' => 'required|numeric|max:999999999',
            'promotions.*.price' => 'required|numeric|max:999999999999',
            'promotions.*.price_after_discount' => 'required|numeric|max:999999999999',
            'promotions.*.delivery_expected_time' => 'required',
            'promotions.*.expected_time' => 'required',
            'promotions.*.expected_port' => 'required',
            'promotions.*.method' => 'required',
            'promotions.*.guarantee' => 'required',
            'promotions.*.group_end_port_id' => 'required',
            'product_guarantees' => 'nullable|array',
            'product_guarantees.*.qty' => 'required|numeric|max:999999999',
            'product_guarantees.*.price' => 'required|numeric|max:999999999999|min:0',
            'product_guarantees.*.price_after_discount' => 'required|numeric|max:999999999999|min:0',
            'product_guarantees.*.delivery_expected_time' => 'required',
            'product_guarantees.*.expected_time' => 'required',
            'product_guarantees.*.expected_port' => 'required',
            'product_guarantees.*.method' => 'required',
            'product_guarantees.*.guarantee' => 'required',
            'product_guarantees.*.group_end_port_id' => 'required',
            'total_product_cost' => 'required|numeric|max:999999999999|min:0',
            'sum_cost' => 'required|numeric|max:999999999999|min:0',
            'sale_invoice' => 'required|numeric|min:0|max:999999999999',
            'payed_cost' => 'required|numeric|min:0|max:999999999999',
            'attachments.*' => 'required|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg,zip|max:20000',
            'costs.*.cost_id' => 'required|exists:costs,id|distinct',
            'costs.*.value' => 'required|numeric|max:999999999999|min:0',
            'costs.*.discount_value' => 'nullable|numeric|max:999999999999|min:0',
            'costs.*.value_after_discount' => 'required|numeric|max:999999999999|min:0',
            // 'costs.*.attachment' => 'nullable|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg,zip|max:5000',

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
//            'fast_deliveries.*.customers.*.attachment' => 'required|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg,zip|max:20000',

            'signer_id' => 'required|exists:employees,id',
            'signer_role_id' => 'required|exists:roles,id',

            'product_discrepancies' => 'nullable|array',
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
        if ($request->only_promotion) {
            if (!empty($request->product_guarantees) || !empty($request->product_discrepancies)) {
                $rule['promotions'] = 'nullable|array';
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
        if (isset($request->products)) {
            foreach ($request->products as $key => $product) {
                foreach ($product['details'] as $key1 => $detail) {
                    if ($detail['type'] == 1) {
                        $rule['products.'.$key.'.details.'.$key1.'.delivery_expected_time'] = 'required';
                        $rule['products.'.$key.'.details.'.$key1.'.customer_id'] = 'required';
                    }
                    $purchase_invoice_customer = PurchaseInvoiceProductDeliveryCustomer::query()->find($detail['purchase_invoice_customer_id']);
                    if (!$purchase_invoice_customer) {
                        $message = 'Khách hàng trên hợp đồng và PI có sự thay đổi.Vui lòng kiểm tra lại!';
                    } else {
                        $available_qty = $purchase_invoice_customer->qty - $purchase_invoice_customer->contracted_qty;
                        if ($detail['qty'] > $available_qty) {
                            $message = 'Số lượng lập hợp đồng không hợp lệ!';
                            $rule['products.'.$key.'.details.'.$key1.'.qty'] = 'max:'.$available_qty;
                        }
                    }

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

        if ($validate->fails()) {
            return $this->responseErrors('Sửa hợp đồng thất bại!', $validate->errors());
        }

        if ($request->promotions) {
            foreach($request->promotions as $p) {
                $product = Product::find($p['product_id']);
                if (!$product->english_name) {
                    return $this->responseErrors("Hàng ".$product->name." chưa có tên Tiếng Anh!");
                }
                $unit = Unit::find($p['unit_id']);
                if (!$unit->english_name) {
                    return $this->responseErrors("Đơn vị ".$unit->name." chưa có tên Tiếng Anh!");
                }
            }
        }

        if ($request->product_guarantees) {
            foreach($request->product_guarantees as $p) {
                $product = Product::find($p['product_id']);
                if (!$product->english_name) {
                    return $this->responseErrors("Hàng ".$product->name." chưa có tên Tiếng Anh!");
                }
                $unit = Unit::find($p['unit_id']);
                if (!$unit->english_name) {
                    return $this->responseErrors("Đơn vị ".$unit->name." chưa có tên Tiếng Anh!");
                }
            }
        }
        if (!auth()->user()->hasRole('Super Admin')) {
            if ($request->products) {
                foreach ($request->products as $product) {
                    $pi = PurchaseInvoice::with(['buyer' => withInfo()])->where('pi_number', $product['pi_number'])->first();
                    $buyer = AssignHistory::query()->with('buyEmployee.info')->where([
                        'company_id' => $pi->buyer->info->company_id,
                        'brand_id' => $pi->brand_id,
                        'manufactures_id' => $pi->manufacture_id,
                    ])->whereNull('employee_date_to')->orderBy('created_at', 'desc')->first();
                    if (!isset($buyer) || isset($buyer) && $buyer->buy_employee_id != auth()->user()->id) {
                        return $this->responseErrors("Không đúng người mua hàng được phân công");
                    }
                }
            }
        }


		$supplier = Supplier::findOrFail($object->supplier_id);
		// if (!$supplier->buyer_id) {
        //     return $this->responseErrors('Chưa cài đặt người làm việc với nhà cung cấp này!');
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

            if ($request->documents) {
                $object->attachments = join(', ', $request->documents);
            }
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'buy_contract2s');
                if ($request->documents) {
                    $arr_diff = array_diff($results, $request->documents);
                    if (count($arr_diff) > 0) {
                        $request->documents = array_merge($request->documents, $arr_diff);
                    }
                    $object->attachments = join(', ', $request->documents);
                } else {
                    $results[] = $object->attachments;
                    $object->attachments = join(', ', $results);
                }
            }

            $object->save();

            $result = $object->syncDetails($request->products);
            if (!$result->success) {
                return $this->responseErrors('Thao tác thất bại', $result->message);
            }

            $object->syncCosts($request->costs);
            $object->syncPayments($request->payments);
			$object->syncShippings($request->shippings);
			$object->syncPromotions($request->promotions);
			$object->syncProductGuarantees($request->product_guarantees);
			$object->syncProductDiscrepancies($request->product_discrepancies);
			$object->syncFastDeliveries($request->fast_deliveries);

            if ($object->status == 2) {
                $pi_numbers = [];
                if (isset($request->products)) {
                    foreach ($request->products as $product) {
                        if (!in_array($product['pi_number'], $pi_numbers)) {
                            array_push($pi_numbers, $product['pi_number']);
                        }
                    }
                }
                if (isset($request->promotions)) {
                    foreach ($request->promotions as $product) {
                        if (!in_array($product['pi_number'], $pi_numbers)) {
                            if ($product['pi_number']) {
                                array_push($pi_numbers, $product['pi_number']);
                            }
                        }
                    }
                }

                // foreach ($pi_numbers as $pi_number) {
                //     $purchase_invoice = PurchaseInvoice::query()->where('pi_number', $pi_number)->first();
                //     $object->attachments .= ' '.$purchase_invoice->attachments;
                //     $object->save();
                // }
            }
            $message = 'Thao tác thành công!';
            if ($object->status == 3) {
                $message = "Hợp đồng của bạn đã được lưu";
            } else if ($object->status == 2) {
                $object->send();
                $object->received_time = Carbon::now();
                $object->save();
                $message = "Hợp đồng của bạn đã được gửi duyệt";
            }

            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e);
            throw new Exception($e->getMessage());
        }
    }

    public function updateFile(Request $request, $id)
    {
        $object = ThisModel::findOrFail($id);
        $json = new stdClass();
        DB::beginTransaction();
        try {
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'buy_contract2s');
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
                $results = $s3Client->putFiles($request->attachments, 'buy_contract2s');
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
            $details = BuyContractProductDetail2::query()->where('buy_contract2_id', $object->id)->with(['parent' => function ($q) {
                $q->with(['purchase_invoice', 'purchase_invoice_product']);
            }])->get();
            foreach ($details as $detail) {
                if ($object->status == 1) {
                    $order_request_detail = $detail->order_request_detail2;
                    if ($order_request_detail) {

                        $order_stock_pi = OrderStockProgress::query()->where('orderable_id', $order_request_detail->id)->where('orderable_type', OrderRequestProductDetail2::class)
                        ->where('objectable_id', $detail->parent->purchase_invoice->id)->where('objectable_type', PurchaseInvoice::class)->first();
                        if ($order_stock_pi) {
                            $order_stock_pi->qty -= $detail->qty;
                            $order_stock_pi->save();
                        }

                        $stock_contract = OrderStockProgress::query()->where('orderable_id', $order_request_detail->id)->where('orderable_type', OrderRequestProductDetail2::class)
                        ->where('objectable_id', $object->id)->where('objectable_type', BuyContract2::class)->first();
                        if ($stock_contract) {
                            $stock_contract->qty += $detail->qty;
                            $stock_contract->save();
                        } else {
                            OrderStockProgress::create([
                                'orderable_id' => $order_request_detail->id,
                                'orderable_type' => OrderRequestProductDetail2::class,
                                'product_id' => $order_request_detail->parent->product_id,
                                'qty' => $detail->qty,
                                'objectable_id' => $object->id,
                                'objectable_type' => BuyContract2::class,
                                'expected_time' => $detail->expected_time
                            ]);
                        }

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
                            $order_stock_pi = OrderStockProgress::query()->where('orderable_id', $order_request_product->id)->where('orderable_type', OrderRequestProduct2::class)
                            ->where('objectable_id', $detail->parent->purchase_invoice->id)->where('objectable_type', PurchaseInvoice::class)->first();
                            if ($order_stock_pi) {
                                $order_stock_pi->qty -= $detail->qty;
                                $order_stock_pi->save();
                            }

                            $stock_contract = OrderStockProgress::query()->where('orderable_id', $order_request_product->id)->where('orderable_type', OrderRequestProduct2::class)
                            ->where('objectable_id', $object->id)->where('objectable_type', BuyContract2::class)->first();
                            if ($stock_contract) {
                                $stock_contract->qty += $detail->qty;
                                $stock_contract->save();
                            } else {
                                OrderStockProgress::create([
                                    'orderable_id' => $order_request_product->id,
                                    'orderable_type' => OrderRequestProduct2::class,
                                    'product_id' => $order_request_product->product_id,
                                    'qty' => $detail->qty,
                                    'objectable_id' => $object->id,
                                    'objectable_type' => BuyContract2::class,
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
                            $order_summary_product2 = OrderSummaryProduct2::query()->where('id', $detail->parent->purchase_invoice_product->order_summary_product2_id)->first();
                            $order_stock_pi = OrderStockProgress::query()->where('orderable_id', $order_summary_product2->id)->where('orderable_type', OrderSummaryProduct2::class)
                            ->where('objectable_id', $detail->parent->purchase_invoice->id)->where('objectable_type', PurchaseInvoice::class)->first();
                            if ($order_stock_pi) {
                                $order_stock_pi->qty -= $detail->qty;
                                $order_stock_pi->save();
                            }
                            $stock_contract = OrderStockProgress::query()->where('orderable_id', $order_summary_product2->id)->where('orderable_type', OrderSummaryProduct2::class)
                            ->where('objectable_id', $object->id)->where('objectable_type', BuyContract2::class)->first();
                            if ($stock_contract) {
                                $stock_contract->qty += $detail->qty;
                                $stock_contract->save();
                            } else {
                                OrderStockProgress::create([
                                    'orderable_id' => $order_summary_product2->id,
                                    'orderable_type' => OrderSummaryProduct2::class,
                                    'product_id' => $order_summary_product2->product_id,
                                    'qty' => $detail->qty,
                                    'objectable_id' => $object->id,
                                    'objectable_type' => BuyContract2::class,
                                    'expected_time' => $detail->expected_time
                                ]);
                            }

                        }
                    }
                }


                // nếu không duyệt thì cập nhật lại sl cho PI
                if ($object->status == 3) {
                    $order_request_detail2 = OrderRequestProductDetail2::query()->find($detail->order_request_detail2_id);
                    if ($order_request_detail2) {
                        $root_order_request_detail = $order_request_detail2->root_detail;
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
        $object = ThisModel::query()->find($id);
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


        $_check_buyer = $this->checkAssignBuy($result);
        if (!$_check_buyer && !auth()->user()->hasRole('Super Admin')) {
            return $this->responseErrors('Không đúng người mua hàng được phân công');
        }


        $result->payed_contract = AccountDetail::getPayedContractMoney($id)->debt ?? 0;
        $annex_additions = ThisModel::getDataAnnexAdditionForInvoice($id);
        // // check phu luc hop dong con co the tao invoice
        // $can_create_invoice = false;
        // foreach ($annex_additions as $annex_addition) {
        //     $can_create_invoice = $this->canCreateInvoice($annex_addition);
        //     if ($can_create_invoice) break;
        // }

        // // check hợp đồng còn có thể tạo invoice
        // if (!$can_create_invoice) {
        //     $can_create_invoice = $this->canCreateInvoice($result);
        // }


        // if (!$can_create_invoice) {
        //     return $this->responseErrors('Hợp đồng không còn hàng có thể tạo Invoice');
        // }

        return $this->responseSuccess(['contract' => $result, 'annex_additions' => $annex_additions]);
    }

    public function checkAssignBuy ($result)
    {
        $products = $result->products;
        $product_guarantees = $result->product_guarantees;
        $product_discrepancies = $result->product_discrepancies;
        $promotions = $result->promotions;
        $assign_histories = AssignHistory::query()
            ->where('company_id', Auth::user()->info->company_id)
            ->where('buy_employee_id', Auth::user()->id)
            ->whereNull('employee_date_to')
            ->get();

        $assign_keys = $assign_histories->mapWithKeys(function ($item) {
            return [$item->brand_id . '-' . $item->manufactures_id => true];
        })->toArray();
        $_check_buyer = false;
        if ($products) {
            foreach ($products as $product) {
                $product_key = $product->brand_id . '-' . $product->manufacture_id;

                if (isset($assign_keys[$product_key])) {
                    $_check_buyer = true;
                    break;
                }
            }
        }
        if ($product_guarantees) {
            foreach ($product_guarantees as $product) {
                $product_key = $product->product->brand_id . '-' . $product->product->manufacture_id;

                if (isset($assign_keys[$product_key])) {
                    $_check_buyer = true;
                    break;
                }
            }
        }
        if ($product_discrepancies) {
            foreach ($product_discrepancies as $product) {
                $product_key = $product->product->brand_id . '-' . $product->product->manufacture_id;

                if (isset($assign_keys[$product_key])) {
                    $_check_buyer = true;
                    break;
                }
            }
        }
        if ($promotions) {
            foreach ($promotions as $product) {
                $product_key = $product->product->brand_id . '-' . $product->product->manufacture_id;

                if (isset($assign_keys[$product_key])) {
                    $_check_buyer = true;
                    break;
                }
            }
        }

        return $_check_buyer;
    }

    public function canCreateInvoice ($result)
    {
        $can_create_invoice = false;
        foreach ($result->products as $product) {
            if ($product->available_qty > 0) {
                $can_create_invoice = true;
                break;
            }
        }
        foreach ($result->promotions as $promotion) {
            if ($promotion->available_qty > 0) {
                $can_create_invoice = true;
                break;
            }
        }
        foreach ($result->product_guarantees as $product) {
            if ($product->available_qty > 0) {
                $can_create_invoice = true;
                break;
            }
        }

        return $can_create_invoice;
    }

    public function getDataInforForInvoice($id) {
        $result = ThisModel::getDataForInvoice($id);
        $result->payed_contract = AccountDetail::getPayedContractMoney($id)->debt ?? 0;
        $annex_additions = ThisModel::getDataAnnexAdditionForInvoice($id);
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

    public function getDataForBillPaymentRequest($id, Request $request)
    {
        $json = new stdClass();
        /** @var BuyContract2 $contract */
        $contract = BuyContract2::query()->where('id', $id)->with(['employee_create'])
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
            $buy_contract_detail2_id = $request->buy_contract_detail2_id;
            $type = $request->type;

            $buy_contract_detail2 = BuyContractProductDetail2::query()->findOrFail($buy_contract_detail2_id);
            $buy_contract_detail2->status = BuyContractProductDetail2::HUY;
            $buy_contract_detail2->save();

            $stock_contract = OrderStockProgress::query()->where('orderable_id', $buy_contract_detail2->order_request_detail2_id)->where('orderable_type', OrderRequestProductDetail2::class)
            ->where('objectable_id', $buy_contract_detail2->buy_contract2_id)->where('objectable_type', BuyContract2::class)->first();
            if ($stock_contract) {
                $stock_contract->qty -= $buy_contract_detail2->qty;
                $stock_contract->save();
            }

            // cập nhật lại tồn kho đang về
            if ($buy_contract_detail2->type == 2) {
                $order_request_product = OrderRequestProduct2::query()->where('parent_id', $buy_contract_detail2->order_request2_id)
                ->where('product_id', $buy_contract_detail2->product_id)->first();
                if ($order_request_product) {
                    if ($type == 1) {
                        $order_request_product->arriving_qty -= $buy_contract_detail2->qty;
                        $order_request_product->save();
                    }

                    $stock_contract = OrderStockProgress::query()->where('orderable_id', $order_request_product->id)->where('orderable_type', OrderRequestProduct2::class)
                    ->where('objectable_id', $buy_contract_detail2->buy_contract2_id)->where('objectable_type', BuyContract2::class)->first();
                    if ($stock_contract) {
                        $stock_contract->qty -= $buy_contract_detail2->qty;
                        $stock_contract->save();
                    }

                    $root_order_request_product = $order_request_product->root_order_request_product;
                    if ($root_order_request_product) {
                        $root_order_request_product->stock_incoming_contract -= $buy_contract_detail2->qty;
                        $root_order_request_product->save();
                    }


                    // cập nhật lại tồn kho đang về
                    if ($type == 2) {
                        if ($root_order_request_product) {
                            $root_order_request_product->stock_incoming_pi += $buy_contract_detail2->qty;
                            $root_order_request_product->save();
                        }

                        $stock_pi = OrderStockProgress::query()->where('orderable_id', $order_request_product->id)->where('orderable_type', OrderRequestProduct2::class)
                        ->where('objectable_id', $buy_contract_detail2->purchase_invoice_customer->purchase_invoice_id)->where('objectable_id', PurchaseInvoice::class)->first();
                        if ($stock_pi) {
                            $stock_pi->qty += $buy_contract_detail2->qty;
                            $stock_pi->save();
                        }
                    }

                } else {
                    $order_summary_product2 = OrderSummaryProduct2::query()->where('id', $buy_contract_detail2->parent->purchase_invoice_product->order_summary_product2_id)->first();
                    if ($type == 1) {
                        $order_summary_product2->arriving_qty -= $buy_contract_detail2->qty;
                        $order_summary_product2->save();
                    }
                    $stock_contract = OrderStockProgress::query()->where('orderable_id', $order_summary_product2->id)->where('orderable_type', OrderSummaryProduct2::class)
                    ->where('objectable_id', $buy_contract_detail2->buy_contract2_id)->where('objectable_type', BuyContract2::class)->first();
                    if ($stock_contract) {
                        $stock_contract->qty -= $buy_contract_detail2->qty;
                        $stock_contract->save();
                    }
                    if ($type == 2) { // hủy đặt lại
                        $order_stock_pi = OrderStockProgress::query()->where('orderable_id', $order_summary_product2->id)->where('orderable_type', OrderSummaryProduct2::class)
                        ->where('objectable_id', $buy_contract_detail2->purchase_invoice_customer->purchase_invoice_id)->where('objectable_type', PurchaseInvoice::class)->first();
                        if ($order_stock_pi) {
                            $order_stock_pi->qty += $buy_contract_detail2->qty;
                            $order_stock_pi->save();
                        }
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

                $order_stock_pi = OrderStockProgress::query()->where('orderable_id', $buy_contract_detail2->order_request_detail2_id)->where('orderable_type', OrderRequestProductDetail2::class)
                ->where('objectable_id', $buy_contract_detail2->purchase_invoice_customer->purchase_invoice_id)->where('objectable_type', PurchaseInvoice::class)->first();
                if ($order_stock_pi) {
                    $order_stock_pi->qty += $buy_contract_detail2->qty;
                    $order_stock_pi->save();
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
        return redirect()->route('buyContract2.index', ['type' => 'all'])->with($message);
    }

    public function getDataForImportRecord(Request $request, $id) {
        $object = ThisModel::getDataForEdit($id);

        return $this->responseSuccess($object);
    }

}
