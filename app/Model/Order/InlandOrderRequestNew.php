<?php

namespace App\Model\Order;
use App\BaseModel;
use Auth;
use App\Product;
use App\Model\Product\Unit;
use App\Model\Sale\Customer;
use App\Model\Common\Department;
use \Carbon\Carbon;
use App\Model\Common\Notification;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\ReportTemplate;
use App\CustomClasses\Report;
use Illuminate\Support\Facades\DB;

class InlandOrderRequestNew extends BaseModel
{

	public const DA_DUYET = 1;
	public const CHO_DDH_DUYET = 2;
	public const DANG_TAO = 3;
	public const DA_TONG_HOP = 4;
	public const DUOC_DUYET_MUA = 5;
	public const CHO_TP_DUYET = 6;
	public const DA_HUY = 0;

    public const TYPE_FREE = 1;
    public const TYPE_FIRM = 2;

    const DAT_HANG_THUONG = 1;
    const NHAP_TON_KHO_DANG_VE = 2;

    public CONST STATUSES = [
        [
            'id' => 1,
            'name' => 'Đã duyệt',
            'type' => 'success'
        ],
        [
            'id' => 2,
            'name' => 'Chờ ĐDH duyệt',
            'type' => 'danger'
        ],
        [
            'id' => 3,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => 4,
            'name' => 'Đã tổng hợp',
            'type' => 'success'
        ],
        [
            'id' => 5,
            'name' => 'Được duyệt mua',
            'type' => 'success'
        ],
        [
            'id' => 6,
            'name' => 'Chờ TP duyệt',
            'type' => 'danger'
        ],
        [
            'id' => 0,
            'name' => 'Đã hủy',
            'type' => 'danger'
        ],
    ];


    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            if (!$model->company_id) {
                $model->company_id = \Auth::user()->info->company_id;
                $model->department_id = \Auth::user()->info->department_id;
                $model->part_id = \Auth::user()->info->part_id;
                $model->save();
            }
        });
    }

    public function products() {
        return $this->hasMany('App\Model\Order\InlandOrderRequestNewProduct', 'parent_id', 'id');
    }

    public function approver() {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

    public function department_approver() {
        return $this->belongsTo('App\Employee', 'department_approver_id', 'id');
    }

    public function brand() {
        return $this->belongsTo('App\Model\Product\Brand', 'brand_id', 'id');
    }

    public function notification() {
        return $this->belongsTo('App\Model\Order\InlandOrderNotificationNew', 'inland_order_notification_new_id', 'id');
    }

    public function root_order_request() {
        return $this->belongsTo(RootOrderRequest::class, 'root_order_request_id', 'id');
    }

    public static function getDataForEdit($id) {
        $object = self::where('id', $id)
            ->with([
                'department_approver' => withInfo(),
                'approver' => withInfo(),
                'products' => function($q) {
                    $q->with(['customers']);
                }
            ])
            ->first();
		$products = [];
		foreach($object->products as $product) {
			array_push($products, $product->getDataForEdit());
		}
		$result = $object->toArray();
		$result['products'] = $products;
		return $result;
    }

    public static function getDataForShow($id) {
        $order = self::where('id', $id)
            ->with([
                'department_approver' => withInfo(),
                'approver' => withInfo(),
                'products' => function($q) {
                    $q->with(['customers']);
                },
                'brand' => function($q) {
                    $q->select(['id', 'name']);
                },
                'employee_create' => withInfo(true),
                'root_order_request'
            ])
            ->first()
            ->toArray();
        for ($i = 0; $i < count($order['products']); $i++) {
            $p = Product::findOrFail($order['products'][$i]['product_id']);
            $order['products'][$i]['units'] = $p->units_info;
            $order['products'][$i]['product_note'] = $p->note;
        }
        return $order;
    }

    public static function searchByFilter($request) {
        $result = self::query()->whereNotNull('root_order_request_id')
        ->with([
            'employee_create'=> withInfo(true),
            'department_approver'=> withInfo(),
            'approver'=> withInfo(),
            'notification' => function($q) {
                $q->with([
                    'employee_create'=> withInfo(),
                    'brand'=> function($query) {
                        $query->select(['id', 'name']);
                    },
                ]);
            },
            'brand' => function($q) {
                $q->select(['id', 'name']);
            }
        ]);


        if (auth()->user()->can('Xem phiếu yêu cầu đặt hàng trong nước theo tổng công ty')) {
        } else if (auth()->user()->can('Xem phiếu yêu cầu đặt hàng trong nước theo công ty')) {
            $result->where('company_id', auth()->user()->info->company_id);
        } else if (auth()->user()->can('Xem phiếu yêu cầu đặt hàng trong nước theo phòng ban')) {
            $result->where('department_id', auth()->user()->info->department_id);
        } else $result = $result->where(function ($sql) {
            $sql->where('approver_id', Auth::user()->id)->orWhere('created_by', auth()->user()->id);
        });

        if (!empty($request->type)) {
            $result = $result->where('type', $request->type);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->notification)) {
            $result = $result->where('inland_order_notification_new_id', $request->notification);
        }

        if ($request->status == '0' || !empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->department)) {
            $result = $result->whereIn('created_by', Department::getMembers($request->department));
        }

        if (!empty($request->approver)) {
            $result = $result->where('approver_id', $request->approver);
        }

        if (!empty($request->brand)) {
            $result = $result->where('brand_id', $request->brand);
        }

        if (!empty($request->product)) {
            $ids = InlandOrderRequestNewProduct::where('product_name', 'like', '%'.$request->product.'%')
                ->orWhere('code', 'like', '%'.$request->product.'%')
                ->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->root_code)) {
            $ids = RootOrderRequest::where('code', 'like', '%'.$request->root_code.'%')
                ->pluck('id')->toArray();
            $result = $result->whereIn('root_order_request_id', $ids);
        }

        if (!empty($request->startDate)) {
            $result = $result->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $result = $result->where('created_at', '<', addDay($request->endDate));
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public function syncProducts($products) {
        InlandOrderRequestNewProductDetail::where('inland_order_request_new_id', $this->id)->delete();
        InlandOrderRequestNewProduct::where('parent_id', $this->id)->delete();
        foreach ($products as $p) {
            $product = Product::findOrFail($p['product_id']);
            $unit = Unit::findOrFail($p['unit_id']);
            $order_product = new InlandOrderRequestNewProduct();
            $order_product->product_id = $p['product_id'];
            $order_product->product_name = $product->name;
            $order_product->model_name = $product->model->name;
            $order_product->model_id = $product->model_id;
            $order_product->manufacture_name = $product->manufacture->name;
            $order_product->manufacture_id = $product->manufacture_id;
            $order_product->origin_name = $product->origin->name;
            $order_product->origin_id = $product->origin_id;
            $order_product->all_barcodes = $product->all_barcodes;
            $order_product->unit_id = $unit->id;
            $order_product->unit_name = $unit->name;
            $order_product->code = $product->code;
            $order_product->price = Product::getPriceByUnitAndType($order_product->product_id, $order_product->unit_id, 1)->price;
            $order_product->parent_id = $this->id;
            $order_product->qty = 0;
            $order_product->adjusted_qty = 0;
            $order_product->order_company_qty = $p['order_company_qty'] ?? 0;
            $order_product->note = isset($p['note']) ? $p['note'] : '';
            $order_product->root_order_request_product_id = $p['id'] ?? null;
            $order_product->save();
            $qty = 0;
            if (isset($p['details'])) {
                foreach ($p['details'] as $detail) {
                    $customer = Customer::findOrFail($detail['customer_id']);
                    $d = new InlandOrderRequestNewProductDetail();
                    $d->customer_id = $detail['customer_id'];
                    $d->customer_name = $customer->fullname;
                    $d->qty = $detail['qty'];
                    $d->adjusted_qty = $detail['qty'];
                    $d->date_needed = $detail['date_needed'];
                    $d->note = $detail['note'];
                    $d->parent_id = $order_product->id;
                    $d->inland_order_request_new_id = $this->id;
                    $d->root_order_request_product_detail_id = $detail['id'] ?? null;
                    $d->save();
                    $qty += $d->qty;
                    if ($this->type_order_import == self::NHAP_TON_KHO_DANG_VE) {
                        $this->addCustomerStockEntry($order_product, $d);
                    }
                }
            }

            $order_product->qty = $qty;
            $order_product->adjusted_qty = $qty;
            $order_product->save();
        }
    }

    public function addCustomerStockEntry($order_product, $order_detail)
    {
        if ($this->stock_entry_flowable_type == InlandPurchaseInvoice::class) {
            $sub = InlandBuyContractNewProductDetail::query()->from('inland_buy_contract_new_product_details as bcpd')
                ->leftJoin('inland_buy_contract_news as bc2', 'bcpd.inland_buy_contract_new_id', '=', 'bc2.id')
                ->where('bc2.status', InlandBuyContractNew::DANG_TAO)
                ->leftJoin('inland_purchase_invoice_product_delivery_customers as pi_customer', 'pi_customer.id', '=', 'bcpd.inland_purchase_invoice_customer_id')
                ->where('pi_customer.inland_purchase_invoice_id', $this->stock_entry_flowable_id)
                ->groupBy('bcpd.inland_purchase_invoice_customer_id')
                ->selectRaw('bcpd.inland_purchase_invoice_customer_id, sum(bcpd.qty) as sum_qty');
            $pi_customers = InlandPurchaseInvoiceProductDeliveryCustomer::query()
            ->from('inland_purchase_invoice_product_delivery_customers as pi_customer')
            ->select([
                'pi_customer.*',
                DB::raw('(pi_customer.qty - pi_customer.contracted_qty - COALESCE(contracting.sum_qty, 0)) as qty'),
                DB::raw('(pi_customer.qty - pi_customer.contracted_qty - COALESCE(contracting.sum_qty, 0)) as order_qty')
                ])
            ->leftJoin('inland_purchase_invoice_products as pip', 'pi_customer.inland_pi_product_id', '=', 'pip.id')
            ->where('pi_customer.type', 2)
            ->where('pip.product_id', $order_product->product_id)
            ->where('pi_customer.inland_purchase_invoice_id', $this->stock_entry_flowable_id)
            ->leftJoinSub($sub, 'contracting', function ($join) {
                $join->on('pi_customer.id', '=', 'contracting.inland_purchase_invoice_customer_id');
            })->whereRaw('pi_customer.qty - pi_customer.contracted_qty - COALESCE(contracting.sum_qty, 0) >= ?', 0)
            ->get();

            $remain_qty = $order_detail->qty;
            foreach ($pi_customers as $pi_customer) {
                // tao ra ban ghi khach hang moi cho pi
                if ($remain_qty <= 0) continue;
                $customer = new InlandPurchaseInvoiceProductDeliveryCustomer();
                $customer->inland_purchase_invoice_id = $pi_customer->inland_purchase_invoice_id;
                $customer->inland_pi_product_id = $pi_customer->inland_pi_product_id;
                $customer->inland_pi_product_delivery_id = $pi_customer->inland_pi_product_delivery_id;
                $customer->inland_order_request_new_id = $this->id ?? null;
                $customer->inland_order_request_new_detail_id = $order_detail->id ?? null;
                $customer->customer_id = $order_detail->customer_id ?? null;
                $object = Customer::query()->find($order_detail->customer_id);
                $customer->customer_name = $object->fullname ?? null;
                $customer->customer_code = $object->code ?? null;
                $customer->order_qty = min($pi_customer->qty, $remain_qty);
                $customer->qty = min($pi_customer->qty, $remain_qty);
                $customer->type = 1;
                $customer->delivery_expected_time = $pi_customer->delivery_expected_time ?? null;
                $customer->expected_time = $pi_customer->expected_time ?? null;
                $customer->request_note = $order_detail->note ?? null;
                $customer->date_needed = $order_detail->date_needed ?? null;
                $customer->save();

                $remain_qty = max($remain_qty - $pi_customer->qty, 0);

                $order_request_detail2 = InlandOrderRequestNewProductDetail::query()->find($customer->inland_order_request_new_detail_id);
                if ($order_request_detail2) {
                    $order_request_detail2->arriving_qty = $customer->qty;
                    $order_request_detail2->save();
                    $root_order_request_detail = $order_request_detail2->root_detail;

                    OrderRequestDetailHistory::saveDataOrder2('delivery_expected_time', $root_order_request_detail->id, $customer->delivery_expected_time, InlandPurchaseInvoice::class);
                    OrderRequestDetailHistory::saveDataOrder2('expected_time', $root_order_request_detail->id, $customer->expected_time, InlandPurchaseInvoice::class);

                    $root_order_request_detail->delivery_expected_time = $customer->delivery_expected_time;
                    $root_order_request_detail->expected_time = $customer->expected_time;
                    $root_order_request_detail->arriving_qty = $customer->qty;
                    $root_order_request_detail->save();
                }

                // trừ đi số lượng tồn kho đang về PI ở phiếu gốc vì đã phải bớt SL sang cho khách hàng mới thêm vào
                $order_request_product = InlandOrderRequestNewProduct::query()->where('parent_id', $pi_customer->inland_order_request_new_id)
                    ->where('product_id', $order_product->product_id)->first();

                if ($order_request_product) {
                    $order_stock_pi = OrderStockProgress::query()->where('orderable_id', $order_request_product->id)->where('orderable_type', InlandOrderRequestNewProduct::class)
                    ->where('objectable_id', $customer->inland_purchase_invoice_id)->where('objectable_type', InlandPurchaseInvoice::class)->first();
                    if ($order_stock_pi) {
                        $order_stock_pi->qty -= $customer->qty;
                        $order_stock_pi->save();
                    }

                    $order_request_product->arriving_qty -= $customer->qty;
                    $order_request_product->save();
                    $root_order_request_product = $order_request_product->root_order_request_product;
                    if ($root_order_request_product) {
                        $root_order_request_product->stock_incoming_pi -= $customer->qty;
                        $root_order_request_product->arriving_qty -= $customer->qty;
                        $root_order_request_product->save();
                    }
                } else {
                    $order_summary_product2 = InlandOrderSummaryNewProduct::query()->where('id', $customer->inland_purchase_invoice_product->inland_order_summary_new_product_id)->first();
                    $order_stock_pi = OrderStockProgress::query()->where('orderable_id', $order_summary_product2->id)->where('orderable_type', InlandOrderSummaryNewProduct::class)
                    ->where('objectable_id', $customer->inland_purchase_invoice_id)->where('objectable_type', InlandPurchaseInvoice::class)->first();
                    if ($order_stock_pi) {
                        $order_stock_pi->qty -= $customer->qty;
                        $order_stock_pi->save();
                    }
                }


                $pi_customer->order_qty -= $customer->qty;
                $pi_customer->qty -= $customer->qty;
                $pi_customer->save();
                if ($pi_customer->qty <= 0) {
                    $pi_customer->delete();
                }
            }


        } else if ($this->stock_entry_flowable_type == InlandBuyContractNew::class) {
            $buy_contract2_customers = InlandBuyContractNewProductDetail::query()
            ->where('type', 2)
            ->where('product_id', $order_product->product_id)
            ->where('inland_buy_contract_new_id', $this->stock_entry_flowable_id)
            ->where('available_qty', '>=', 0)
            ->get();
            $remain_qty = $order_detail->qty;
            foreach ($buy_contract2_customers as $buy_contract2_customer){
                if ($remain_qty == 0) continue;
                $detail = new InlandBuyContractNewProductDetail();
                $detail->parent_id = $buy_contract2_customer->parent_id;
                $detail->inland_buy_contract_new_id = $buy_contract2_customer->inland_buy_contract_new_id;
                $detail->inland_order_request_new_detail_id = $order_detail->id ?? null;
                $detail->inland_order_request_new_id = $this->id ?? null;
                $detail->inland_purchase_invoice_customer_id = $buy_contract2_customer->inland_purchase_invoice_customer_id ?? null;
                $detail->customer_id = $order_detail->customer_id ?? null;
                $customer = Customer::query()->find($order_detail->customer_id);
                $detail->customer_name = $customer->fullname ?? null;
                $detail->product_id = $order_product->product_id;
                $detail->unit_id = $order_product->unit_id;
                $detail->qty = min($buy_contract2_customer->qty, $remain_qty);
                $detail->available_qty = min($buy_contract2_customer->qty, $remain_qty);
                $detail->delivery_expected_time_pi = $buy_contract2_customer->delivery_expected_time_pi;
                $detail->delivery_expected_time = $buy_contract2_customer->delivery_expected_time;
                $detail->expected_time = $buy_contract2_customer->expected_time ?? null;
                $detail->price = $buy_contract2_customer->price ?? 0;
                $detail->price_pi = $buy_contract2_customer->price_pi ?? 0;
                $detail->vat_percent = $buy_contract2_customer->vat_percent ?? 0;
                $detail->request_note = $order_detail->request_note ?? null;
                $detail->date_needed = $order_detail->date_needed ?? null;
                $detail->type = 1;
                $detail->save();

                $remain_qty = max($remain_qty - $buy_contract2_customer->qty, 0);


                $order_request_detail2 = InlandOrderRequestNewProductDetail::query()->find($detail->inland_order_request_new_detail_id);
                if ($order_request_detail2) {
                    $order_request_detail2->arriving_qty = $detail->qty;
                    $order_request_detail2->save();
                    $root_order_request_detail = $order_request_detail2->root_detail;
                    $root_order_request_detail->status = RootOrderRequestProductDetail::DA_LAP_HOP_DONG;
                    $root_order_request_detail->send_contract_date = $buy_contract2_customer->inland_buy_contract_new->created_at;

                    // luu lich su ngay du kien hang ve
                    OrderRequestDetailHistory::saveDataOrder2('delivery_expected_time', $root_order_request_detail->id, $detail->delivery_expected_time, InlandBuyContractNew::class);
                    OrderRequestDetailHistory::saveDataOrder2('expected_time', $root_order_request_detail->id, $detail->expected_time, InlandBuyContractNew::class);

                    // lưu ngày dự kiến giao hang, về cảng, về kho
                    $root_order_request_detail->delivery_expected_time = $detail->delivery_expected_time;
                    $root_order_request_detail->expected_time = $detail->expected_time;
                    $root_order_request_detail->arriving_qty = $detail->qty;
                    $root_order_request_detail->save();

                    // trừ đi số lượng tồn kho đang về PI ở phiếu gốc vì đã phải bớt SL sang cho khách hàng mới thêm vào
                    $order_request_product = InlandOrderRequestNewProduct::query()->where('parent_id', $buy_contract2_customer->inland_order_request_new_id)
                        ->where('product_id', $order_product->product_id)->first();

                    if ($order_request_product) {
                        $order_stock_pi = OrderStockProgress::query()->where('orderable_id', $order_request_product->id)->where('orderable_type', InlandOrderRequestNewProduct::class)
                        ->where('objectable_id', $detail->buy_contract2_id)->where('objectable_type', InlandBuyContractNew::class)->first();
                        if ($order_stock_pi) {
                            $order_stock_pi->qty -= $detail->qty;
                            $order_stock_pi->save();
                        }

                        $order_request_product->arriving_qty -= $detail->qty;
                        $order_request_product->save();
                        $root_order_request_product = $order_request_product->root_order_request_product;
                        if ($root_order_request_product) {
                            $root_order_request_product->stock_incoming_contract -= $detail->qty;
                            $root_order_request_product->arriving_qty -= $detail->qty;
                            $root_order_request_product->save();
                        }
                    } else {
                        $order_summary_product2 = InlandOrderSummaryNewProduct::query()->where('id', $detail->parent->inland_purchase_invoice_product->inland_order_summary_new_product_id)->first();
                        $order_summary_product2->arriving_qty -= $detail->qty;
                        $order_summary_product2->save();

                        $order_stock_pi = OrderStockProgress::query()->where('orderable_id', $order_summary_product2->id)->where('orderable_type', InlandOrderSummaryNewProduct::class)
                        ->where('objectable_id', $detail->inland_buy_contract_new_id)->where('objectable_type', InlandBuyContractNew::class)->first();
                        if ($order_stock_pi) {
                            $order_stock_pi->qty -= $detail->qty;
                            $order_stock_pi->save();
                        }
                    }
                }

                $buy_contract2_customer->qty -= $detail->qty;
                $buy_contract2_customer->available_qty -= $detail->qty;
                $buy_contract2_customer->save();
                if ($buy_contract2_customer->qty <= 0) {
                    $buy_contract2_customer->delete();
                }
            }

        }
    }

    public function generateCode() {
        $this->code = "PDHTN-".generateCode(5, $this->id);
        $this->save();
    }

    public function canView() {
        if (Auth::user()->hasRole('Super Admin')) return true;
        if ($this->created_by == Auth::user()->id) return true;
        if ($this->status != 3 && Auth::user()->can('Tổng hợp đặt hàng trong nước') && Auth::user()->id == $this->approver_id) return true;
        if ($this->status == 1 && Auth::user()->can('Duyệt hợp đồng mua hàng trong nước')) return true;
        if (Auth::user()->can('Xem phiếu yêu cầu đặt hàng trong nước theo tổng công ty')) return true;
        if (Auth::user()->can('Xem phiếu yêu cầu đặt hàng trong nước theo công ty') && $this->company_id == auth()->user()->info->company_id) return true;
        if (Auth::user()->can('Xem phiếu yêu cầu đặt hàng trong nước theo phòng ban') && $this->department_id == auth()->user()->info->department_id) return true;
        return false;
    }

    public function canCanCel() {
        if ($this->can_cancel == 1 && Auth::user()->can('Tổng hợp đặt hàng trong nước') && Auth::user()->id == $this->approver_id) {
            return true;
        }
        return false;
    }

    public function canApprove() {
        if ($this->status != 2) return false;
        if (Auth::user()->can('Tổng hợp đặt hàng trong nước') && Auth::user()->id == $this->approver_id) return true;
        return false;
    }

    public function canDepartmentApprove() {
        if ($this->status != 6) return false;
        if (Auth::user()->can('Duyệt yêu cầu đặt hàng') && Auth::user()->id == $this->department_approver_id) return true;
        return false;
    }

    public function canEdit() {
        return $this->status == 3 && $this->created_by == Auth::user()->id;
    }

    public function canDelete() {
        return $this->status == 3 && $this->created_by == Auth::user()->id;
    }

    public function send() {
        $this->department_received_time = Carbon::now();
        $this->save();

        $notification = new Notification();
        $notification->url = route("inlandOrderRequest2.show", $this->id, false);
        $notification->content = "Bạn có một yêu cầu đặt hàng trong nước cần duyệt từ ".Auth::user()->fullname;
        $notification->status = 0;
        $notification->receiver_id = $this->department_approver_id;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_".$this->department_approver_id, messageFromNotification($notification));
    }

    public function getPrintTemplateAttribute() {
        $template = ReportTemplate::where('id', ReportTemplate::YCDH_TRONG_NUOC_MOI)->firstOrFail();
        $template = fillReport($template->template, $this->print_data);
        $template = clearNull($template);
        return $template;
    }

    public function getPrintDataAttribute() {
        $result = [];
        $result['SO_PHIEU'] = $this->code;
        $result['LOGO'] = $this->employee_create->info->company->logo;
        $result['CONG_TY'] = $this->employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
        $result['NGAY_LAP'] = Carbon::parse($this->created_at)->format('d/m/Y');
        $result['NGUOI_LAP'] = $this->employee_create->fullname;
        $result['PHONG_BAN'] = $this->employee_create->info->department->name;
        $result['THUONG_HIEU'] = $this->brand->name;
        $result['GHI_CHU'] = $this->note;
        $result['GHI_CHU_DUYET'] = $this->approver_comment;
        $result['DAI_DIEN_HANG'] = $this->approver ? $this->approver->fullname : '';
        $result['DAI_DIEN_HANG_KY'] = in_array($this->status, [1, 4, 5]) ? 'Đã ký' : '';
        $result['TBP'] = $this->department_approver ? $this->department_approver->fullname : '';
        $result['TBP_KY'] = in_array($this->status, [1, 2, 4, 5]) ? 'Đã ký' : '';
        $result['CHI_TIET'] = $this->product_table;
        return $result;
    }

    public function getProductTableAttribute() {
        $data = '';
        $products = $this->products;
        foreach ($products as $index => $product) {
            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center" rowspan="'.$product->row_span.'">'.($index + 1).'</td>';
            $data = $data.'<td rowspan="'.$product->row_span.'">'.
                $product->product_name.'<br>'.
                'Mã: '.$product->code.'<br>'.
                'Ghi chú: '.($product->note ? $product->note : '______').
            '</td>';
            $data = $data.'<td rowspan="'.$product->row_span.'" style="vertical-align: top">'.($product->unit_name).'</td>';
            $data = $data.'<td rowspan="'.$product->row_span.'" style="vertical-align: top">'.formatCurrency($product->qty).'</td>';
            $data = $data.'<td>'.$product->customers[0]->customer_name.'</td>';
            $data = $data.'<td>'.formatCurrency($product->customers[0]->qty).'</td>';
            $data = $data.'<td>'.Carbon::parse($product->customers[0]->date_needed)->format('d/m/Y').'</td>';
            $data = $data.'<td>'.$product->customers[0]->note.'</td>';
            $data = $data.'</tr>';

            for ($i = 1; $i < count($product->customers); $i++) {
                $c = $product->customers[$i];
                $data = $data.'<tr>';
                $data = $data.'<td>'.$c->customer_name.'</td>';
                $data = $data.'<td>'.formatCurrency($c->qty).'</td>';
                $data = $data.'<td>'.Carbon::parse($c->date_needed)->format('d/m/Y').'</td>';
                $data = $data.'<td>'.$c->note.'</td>';
                $data = $data.'</tr>';
            }
        }
        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center; width: 200px" rowspan="2"><b>Hàng hóa</b></td>
                    <td style="text-align: center" rowspan="2"><b>ĐVT</b></td>
                    <td style="text-align: center" rowspan="2"><b>SL</b></td>
                    <td style="text-align: center; width: 350px" colspan="4"><b>Chi tiết</b></td>
                </tr>
                <tr>
                    <td style="text-align: center"><b>Khách hàng</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                    <td style="text-align: center"><b>Ngày cần</b></td>
                    <td style="text-align: center"><b>Ghi chú</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';
        return $result;
    }
}
