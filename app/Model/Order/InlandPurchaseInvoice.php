<?php

namespace App\Model\Order;
use App\BaseModel;
use App\Employee;
use App\Helpers\CmcS3Helper;
use App\Model\Customers\SupplierConfigEmployee;
use Auth;
use App\Product;
use App\Model\Sale\Supplier;
use App\Model\Sale\SupplierContact;
use App\Model\Order\OrderRequest;
use App\Model\Product\Unit;
use App\Model\Accounting\Cost;
use App\Model\Common\EmployeeManageDepartment;
use DB;
use App\Model\Common\Notification;
use App\Model\Order\AssignDepartmentBallot\AssignHistory;
use App\Model\Sale\Customer;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Redis;
use \Carbon\Carbon;

class InlandPurchaseInvoice extends BaseModel
{

    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            $model->company_id = auth()->user()->info->company_id;
            $model->department_id = auth()->user()->info->department_id;
            $model->save();
        });
    }

	public const DA_DUYET = 1;
	public const DANG_TAO = 3;
	public const CHO_DUYET = 2;
	public const DA_HUY = 4;

    public CONST STATUSES = [
        [
            'id' => self::DA_DUYET,
            'name' => 'Đã duyệt',
            'type' => 'success'
        ],
        [
            'id' => self::CHO_DUYET,
            'name' => 'Chờ duyệt',
            'type' => 'danger'
        ],
        [
            'id' => self::DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::DA_HUY,
            'name' => 'Đã hủy',
            'type' => 'danger'
        ],
    ];

    public const FREE = 1;
    public const FIRM = 2;

    public function products() {
        return $this->hasMany(InlandPurchaseInvoiceProduct::class, 'inland_purchase_invoice_id', 'id');
    }

    public function product_details() {
        return $this->hasMany(InlandPurchaseInvoiceProductDeliveryCustomer::class, 'inland_purchase_invoice_id', 'id');
    }

    public function promotions() {
        return $this->hasMany(InlandPurchaseInvoicePromotion::class, 'inland_purchase_invoice_id', 'id');
    }

	public function deliveries() {
        return $this->hasMany(InlandPurchaseInvoiceDelivery::class, 'inland_purchase_invoice_id', 'id');
    }

	public function payments() {
        return $this->hasMany(InlandPurchaseInvoicePayment::class, 'inland_purchase_invoice_id', 'id');
    }

    public function approver() {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }


    public function brand() {
        return $this->belongsTo('App\Model\Product\Brand', 'brand_id', 'id');
    }

    public function costs() {
        return $this->hasMany(InlandPurchaseInvoiceCost::class, 'inland_purchase_invoice_id', 'id');
    }

    public function inland_order_summary_new() {
        return $this->belongsTo(InlandOrderSummaryNew::class, 'inland_order_summary_new_id', 'id');
    }

    public function buyer() {
        return $this->belongsTo(Employee::class, 'buyer_id', 'id');
    }

    public function fast_deliveries() {
        return $this->hasMany(InlandFastDelivery::class, 'inland_purchase_invoice_id', 'id');
    }

    public function rule_inland_contract () {
        return $this->belongsTo(RuleInlandBuyContract::class, 'rule_contract_id', 'id');
    }


    public static function getDataForShow($id) {
        $result = self::where('id', $id)
            ->with([
                'employee_create' => withInfo(),
                'approver' => withInfo(),
                'buyer' => withInfo(),
                'costs',
                'promotions.product',
                'products' => function($q) {
                    $q->with([
                        'deliveries' =>function($q1) {
                            $q1->with([
                                'customers' => function ($q1) {
                                    $q1->with([
                                        'customer',
                                        'order_request' => function($q) {
                                            $q->select(['id', 'code', 'created_by'])
                                                ->with([
                                                    'employee_create' => withInfo(true)
                                                ]);
                                        },
                                    ]);
                                }
                            ]);
                        },
                        'product' => function($q1) {
                            $q1->select(['id', 'name','code', 'min_buy_qty', 'manufacture_id', 'origin_id', 'vat_percent'])
                                ->with([
                                    'manufacture' => function($q) {
                                        $q->select(['id', 'name']);
                                    },
                                    'origin'
                                ]);
                        }
                    ])
                    ->leftJoin('product_units as pu', function($join) {
                        $join->on('pu.product_id', '=', 'inland_purchase_invoice_products.product_id')
                            ->on('pu.unit_id', '=', 'inland_purchase_invoice_products.unit_id');
                    })
                    ->select(['inland_purchase_invoice_products.*', 'pu.unit_coefficient']);
                },
                'brand' => function($q) {
                    $q->select(['id', 'name']);
                },
                'inland_order_summary_new' => function ($q) {
                    $q->with([
                        'notifications' => function ($q1) {
                            $q1->with([
                                'notification' => function ($q2) {
                                    $q2->with([
                                        'brand' => function($q3) {
                                            $q3->select(['id', 'name']);
                                        },
                                        'employee_create' => withInfo()
                                    ]);
                                }
                            ]);
                        },
                        'manufacture', 'brand'
                    ]);
                },
				'payments',
				'deliveries',
                'fast_deliveries' => function ($q) {
                    $q->with(['customers.products']);
                },
                'rule_inland_contract.annexes'
            ])
            ->first();
            foreach($result->promotions as $promotion) {
                $productData = $promotion->product->data;
                $promotion->english_name = $promotion->product->english_name;
                $promotion->units = $productData['units'];
            }
            foreach($result->deliveries as $delivery) {
                $delivery->products = json_decode($delivery->products, true);
            }

        $user = auth()->user();

        // $buyer = AssignHistory::query()->with('buyEmployee.info')->where([
        //     'company_id' => $result->employee_create->info->company_id,
        //     'brand_id' => $result->brand_id,
        //     'manufactures_id' => $result->manufacture_id,
        // ])->whereNull('employee_date_to')->orderBy('created_at', 'desc')->first()->buyEmployee ?? null;

        // $result->buyer = $buyer;

        return $result;
    }

    public static function getDataForEdit($id) {
        $result = self::where('id', $id)
            ->with([
                'employee_create' => withInfo(),
                'approver' => withInfo(),
                'buyer' => withInfo(),
                'costs',
                'promotions.product',
                'products' => function($q) {
                    $q->with([
                        'deliveries' =>function($q1) {
                            $q1->with([
                                'customers' => function ($q1) {
                                    $q1->with([
                                        'customer',
                                        'order_request' => function($q) {
                                            $q->select(['id', 'code', 'created_by'])
                                                ->with([
                                                    'employee_create' => withInfo(true)
                                                ]);
                                        },
                                    ]);
                                }
                            ]);
                        },
                        'product' => function($q1) {
                            $q1->select(['id', 'name','code', 'min_buy_qty', 'manufacture_id', 'origin_id', 'vat_percent'])
                                ->with([
                                    'manufacture' => function($q) {
                                        $q->select(['id', 'name']);
                                    },
                                    'origin'
                                ]);
                        }
                    ])
                    ->leftJoin('product_units as pu', function($join) {
                        $join->on('pu.product_id', '=', 'inland_purchase_invoice_products.product_id')
                            ->on('pu.unit_id', '=', 'inland_purchase_invoice_products.unit_id');
                    })
                    ->select(['inland_purchase_invoice_products.*', 'pu.unit_coefficient']);
                },
                'brand' => function($q) {
                    $q->select(['id', 'name']);
                },
                'inland_order_summary_new' => function ($q) {
                    $q->with([
                        'notifications' => function ($q1) {
                            $q1->with([
                                'notification' => function ($q2) {
                                    $q2->with([
                                        'brand' => function($q3) {
                                            $q3->select(['id', 'name']);
                                        },
                                        'employee_create' => withInfo()
                                    ]);
                                }
                            ]);
                        },
                        'brand', 'manufacture'
                    ]);
                },
				'payments',
				'deliveries',
                'fast_deliveries' => function ($q) {
                    $q->with(['customers.products']);
                },
            ])
            ->first();
            $order_notifications = [];
            foreach ($result->inland_order_summary_new->notifications as $notification) {
                $order_notifications[] = $notification->notification;
            }
            $result->order_notifications = $order_notifications;
            foreach($result->promotions as $promotion) {
                $productData = $promotion->product->data;
                $promotion->english_name = $promotion->product->english_name;
                $promotion->units = $productData['units'];
            }
            foreach($result->deliveries as $delivery) {
                $delivery->products = json_decode($delivery->products, true);
            }

        $user = auth()->user();

        // $buyer = AssignHistory::query()->with('buyEmployee.info')->where([
        //     'company_id' => $result->employee_create->info->company_id,
        //     'brand_id' => $result->brand_id,
        //     'manufactures_id' => $result->manufacture_id,
        // ])->whereNull('employee_date_to')->orderBy('created_at', 'desc')->first()->buyEmployee ?? null;

        // $result->buyer = $buyer;

        return $result;
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create'=> withInfo(),
            'approver'=> withInfo(),
            'brand' => function($q) {
                $q->select(['id', 'name']);
            },
            'inland_order_summary_new.manufacture'
        ]);

        $assign_histories = AssignHistory::where(['company_id'=>auth()->user()->info->company_id, 'buy_employee_id'=>auth()->user()->id])->whereNull('employee_date_to')->get();
        $ids = [];
        foreach ($assign_histories as $item) {
            $parent_ids = self::where('brand_id', $item->brand_id)->where('manufacture_id', $item->manufactures_id)->pluck('id')->toArray();
            foreach ($parent_ids as $parent_id) {
                if (!in_array($parent_id, $ids)) {
                    $ids[] = $parent_id;
                }
            }
        }
        $departments = EmployeeManageDepartment::query()
                        ->where('employee_id', auth()->user()->id)
                        ->where('company_id', auth()->user()->info->company_id)->pluck('department_id')->toArray();

        if ($request->_type == 'all') {
            if (Auth::user()->can('Xem PI trong nước theo tổng công ty')) {
            } else if (Auth::user()->can('Xem PI trong nước theo công ty')) {
                $result = $result->where('company_id', auth()->user()->info->company_id);
            } else if (Auth::user()->can('Xem PI trong nước theo phòng ban')) {
                $result = $result->whereIn('department_id', $departments);
            } else {
                $result = $result->where(function($sql) use ($ids) {
                    $sql->whereIn('id', $ids)->orWhere('created_by', auth()->user()->id);
                });
            }

            $result->where(function ($sql) {
                $sql->where('status', '!=', self::DANG_TAO)->orWhere(function ($sql2) {
                    $sql2->where('status', self::DANG_TAO)->where('created_by', auth()->user()->id);
                });
            });
        } else if ($request->_type == 'xnk') {
            $result->where('buyer_id', auth()->user()->id)->where('status', self::DA_DUYET);
        } else if ($request->_type == 'for-approve') {
            if(auth()->user()->can('Duyệt PI mua hàng trong nước')) {
                $result->where('status', InlandPurchaseInvoice::CHO_DUYET)->where('company_id', auth()->user()->info->company_id);
            } else {
                $result = $result->where(function($sql) use ($ids) {
                    $sql->whereIn('id', $ids)->orWhere('created_by', auth()->user()->id);
                });
            }
        } else {
            $result = $result->where(function($sql) use ($ids) {
                $sql->whereIn('id', $ids)->orWhere('created_by', auth()->user()->id);
            });
        }

        if ($request->type == 'free') {
            $result->where('type', InlandPurchaseInvoice::FREE);
        }

        if ($request->type == 'firm') {
            $result->where('type', InlandPurchaseInvoice::FIRM);
        }

        if (!empty($request->pi_number)) {
            $result = $result->where('pi_number', 'like', '%'.$request->pi_number.'%');
        }

        if (!empty($request->pi_date)) {
            $pi_date = Carbon::createFromFormat('d/m/Y', $request->pi_date)->format('Y-m-d');
            $result = $result->where('pi_date', $pi_date);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        if ($request->status === '0' || !empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->company)) {
            $result = $result->where('company_id', $request->company);
        }

        if (!empty($request->department)) {
            $result = $result->where('department_id', $request->department);
        }

        if (!empty($request->brand)) {
            $result = $result->where('brand_id', $request->brand);
        }

        if (!empty($request->manufacture)) {
            $result = $result->where('manufacture_id', $request->manufacture);
        }

        if (!empty($request->approver)) {
            $result = $result->where('approver_id', $request->approver);
        }

        if (!empty($request->product)) {
            $ids = InlandPurchaseInvoiceProduct::where('product_name', 'like', '%'.$request->product.'%')
                ->orWhere('code', 'like', '%'.$request->product.'%')
                ->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->startDate)) {
            if (!empty($request->type_date) && $request->type_date == 1) {
                $result = $result->where('pi_date', '>=', $request->startDate);
            }
            if (!empty($request->type_date) && $request->type_date == 2) {
                $result = $result->where('created_at', '>=', $request->startDate);
            }
        }

        if (!empty($request->endDate)) {
            if (!empty($request->type_date) && $request->type_date == 1) {
                $result = $result->where('pi_date', '<=', $request->endDate);
            }
            if (!empty($request->type_date) && $request->type_date == 2) {
                $result = $result->where('created_at', '<=', addDay($request->endDate));
            }
        }

        if ($request->inland_order_summary_new_code) {
            $result = $result->where('inland_order_summary_new_code', 'like', "%$request->inland_order_summary_new_code%");
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }



    public function syncProducts($products) {

        InlandPurchaseInvoiceProduct::where('inland_purchase_invoice_id', $this->id)->delete();
        InlandPurchaseInvoiceProductDelivery::where('inland_purchase_invoice_id', $this->id)->delete();
        InlandPurchaseInvoiceProductDeliveryCustomer::where('inland_purchase_invoice_id', $this->id)->delete();
        foreach($products as $p) {
            $root_product = Product::find($p['product_id']);
            $unit = Unit::find($p['unit_id']);
            $product = new InlandPurchaseInvoiceProduct();
            $product->inland_purchase_invoice_id = $this->id;
            $product->inland_order_summary_new_product_id = $p['inland_order_summary_new_product_id'];
            $product->product_id = $p['product_id'];
            $product->product_name = $root_product->name;
            $product->product_code = $p['product_code'];
            $product->model_id = $p['model_id'];
            $product->model_name = $p['model_name'];
            $product->all_barcodes = $p['all_barcodes'];
            $product->unit_id = $p['unit_id'];
            $product->unit_name = $unit->name;
            $product->guarantee = $p['guarantee'];
            $product->list_price = $p['list_price'] ?? 0;
            $product->save();

            foreach($p['deliveries'] as $d) {
                $delivery = new InlandPurchaseInvoiceProductDelivery();
                $delivery->inland_purchase_invoice_id = $this->id;
                $delivery->inland_purchase_invoice_product_id = $product->id;
                $delivery->qty = $d['qty'];
                $delivery->price = $d['price'];
                $delivery->amount = $d['amount'];
                $delivery->price_after_discount = $d['price_after_discount'];
                $delivery->amount_after_discount = $d['amount_after_discount'];
                $delivery->vat_percent = $d['vat_percent'] ?? 0;
                $delivery->vat_cost = $d['vat_cost'] ?? 0;
                $delivery->amount_after_vat = $d['amount_after_vat'] ?? 0;

                $delivery->price_suggest = $d['price_suggest'];
                $delivery->amount_suggest = $d['amount_suggest'];
                $delivery->price_after_discount_suggest = $d['price_after_discount_suggest'];
                $delivery->amount_after_discount_suggest = $d['amount_after_discount_suggest'];
                $delivery->vat_cost_suggest = $d['vat_cost_suggest'] ?? 0;
                $delivery->amount_after_vat_suggest = $d['amount_after_vat_suggest'] ?? 0;
                $delivery->save();

                foreach($d['customers'] as $c) {
                    $customer = new InlandPurchaseInvoiceProductDeliveryCustomer();
                    $customer->inland_purchase_invoice_id = $this->id;
                    $customer->inland_pi_product_id = $product->id;
                    $customer->inland_pi_product_delivery_id = $delivery->id;
                    $customer->inland_order_request_new_id = $c['inland_order_request_new_id'] ?? null;
                    $customer->inland_order_request_new_detail_id = $c['inland_order_request_new_detail_id'] ?? null;
                    $customer->customer_id = $c['customer_id'] ?? null;
                    $object = Customer::query()->find($customer->customer_id);
                    $customer->customer_name = $object->fullname ?? null;
                    $customer->customer_code = $object->code ?? null;
                    $customer->order_qty = $c['order_qty'];
                    $customer->qty = $c['qty'];
                    $customer->type = $c['type'] ?? 1;
                    $customer->delivery_expected_time = $c['delivery_expected_time'] ?? null;
                    $customer->expected_time = $c['expected_time'] ?? null;
                    $customer->request_note = $c['request_note'] ?? null;
                    $customer->date_needed = $c['date_needed'] ?? null;
                    $customer->save();
                    if ($this->status == InlandPurchaseInvoice::DA_DUYET) {
                        // luu lich su ngay du kien hang ve
                        if ($customer->inland_order_request_new_detail_id) {
                            $order_request_detail2 = InlandOrderRequestNewProductDetail::query()->find($customer->inland_order_request_new_detail_id);
                            $order_request_detail2->arriving_qty += $customer->qty;
                            $order_request_detail2->save();

                            $stock_pi = OrderStockProgress::query()->where('orderable_id', $order_request_detail2->id)->where('orderable_type', InlandOrderRequestNewProductDetail::class)
                            ->where('objectable_id', $this->id)->where('objectable_type', InlandPurchaseInvoice::class)->first();
                            if ($stock_pi) {
                                $stock_pi->qty += $customer->qty;
                                $stock_pi->save();
                            } else {
                                OrderStockProgress::create([
                                    'orderable_id' => $order_request_detail2->id,
                                    'orderable_type' => InlandOrderRequestNewProductDetail::class,
                                    'product_id' => $order_request_detail2->parent->product_id,
                                    'qty' => $customer->qty,
                                    'objectable_id' => $this->id,
                                    'objectable_type' => InlandPurchaseInvoice::class,
                                    'expected_time' => $customer->expected_time
                                ]);
                            }


                            $root_order_request_detail = $order_request_detail2->root_detail;

                            OrderRequestDetailHistory::saveDataOrder2('delivery_expected_time', $root_order_request_detail->id, $customer->delivery_expected_time, InlandPurchaseInvoice::class);
                            OrderRequestDetailHistory::saveDataOrder2('expected_time', $root_order_request_detail->id, $customer->expected_time, InlandPurchaseInvoice::class);

                            $root_order_request_detail->delivery_expected_time = $customer->delivery_expected_time;
                            $root_order_request_detail->expected_time = $customer->expected_time;
                            $root_order_request_detail->arriving_qty += $customer->qty;
                            $root_order_request_detail->save();
                        }

                        // lưu tồn kho đang về vào phiêu yêu cầu đặt hàng gốc
                        if ($customer->type == 2) {
                            $order_request_product = InlandOrderRequestNewProduct::query()->where('parent_id', $customer->inland_order_request_new_id)
                            ->where('product_id', $product->product_id)->first();
                            if ($order_request_product) {
                                $order_request_product->arriving_qty += $customer->qty;
                                $order_request_product->save();

                                $stock_pi = OrderStockProgress::query()->where('orderable_id', $order_request_product->id)->where('orderable_type', InlandOrderRequestNewProduct::class)
                                ->where('objectable_id', $this->id)->where('objectable_type', InlandPurchaseInvoice::class)->first();
                                if ($stock_pi) {
                                    $stock_pi->qty += $customer->qty;
                                    $stock_pi->save();
                                } else {
                                    OrderStockProgress::create([
                                        'orderable_id' => $order_request_product->id,
                                        'orderable_type' => InlandOrderRequestNewProduct::class,
                                        'product_id' => $order_request_product->product_id,
                                        'qty' => $customer->qty,
                                        'objectable_id' => $this->id,
                                        'objectable_type' => InlandPurchaseInvoice::class,
                                        'expected_time' => $customer->expected_time
                                    ]);
                                }


                                $root_order_request_product = $order_request_product->root_order_request_product;
                                if ($root_order_request_product) {
                                    $root_order_request_product->stock_incoming_pi += $customer->qty;
                                    $root_order_request_product->arriving_qty += $customer->qty;
                                    $root_order_request_product->save();
                                }
                            } else {
                                $inland_order_summary_new_product = InlandOrderSummaryNewProduct::find($product->inland_order_summary_new_product_id);
                                $inland_order_summary_new_product->arriving_qty += $customer->qty;
                                $inland_order_summary_new_product->save();

                                $stock_pi = OrderStockProgress::query()->where('orderable_id', $inland_order_summary_new_product->id)->where('orderable_type', InlandOrderSummaryNewProduct::class)
                                ->where('objectable_id', $this->id)->where('objectable_type', InlandPurchaseInvoice::class)->first();
                                if ($stock_pi) {
                                    $stock_pi->qty += $customer->qty;
                                    $stock_pi->save();
                                } else {
                                    OrderStockProgress::create([
                                        'orderable_id' => $inland_order_summary_new_product->id,
                                        'orderable_type' => InlandOrderSummaryNewProduct::class,
                                        'product_id' => $inland_order_summary_new_product->product_id,
                                        'qty' => $customer->qty,
                                        'objectable_id' => $this->id,
                                        'objectable_type' => InlandPurchaseInvoice::class,
                                        'expected_time' => $customer->expected_time
                                    ]);
                                }

                            }

                        }
                    }
                }
            }
        }
    }

    public function deleteProducts() {
        InlandPurchaseInvoiceProduct::where('inland_purchase_invoice_id', $this->id)->delete();
        InlandPurchaseInvoiceProductDelivery::where('inland_purchase_invoice_id', $this->id)->delete();
        InlandPurchaseInvoiceProductDeliveryCustomer::where('inland_purchase_invoice_id', $this->id)->delete();
    }


    public function canView() {
        if (Auth::user()->hasRole('Super Admin')) return true;
        // if ($this->created_by == Auth::user()->id) return true;
        if (Auth::user()->can('Xem tất cả PI trong nước')) return true;
        if ($this->status != 0 && $this->status != 3) {
            if (Auth::user()->id == $this->approver_id || Auth::user()->id == $this->buyer_id) return true;
            if (Auth::user()->can('Duyệt PI mua hàng trong nước')) return true;
        }
        $assign_history = AssignHistory::where([
            'company_id'=>$this->inland_order_summary_new->employee_create->info->company_id,
            'brand_id'=>$this->inland_order_summary_new->brand_id,
            'manufactures_id'=>$this->inland_order_summary_new->manufacture_id
            ])->whereNull('employee_date_to')->orderBy('created_at', 'desc')->first();
        if ($assign_history) {
            if (Auth::user()->id == $assign_history->buy_employee_id) return true;
        }
        return false;
    }

    public function canEdit() {
        $assign_history = AssignHistory::where([
            'company_id' => $this->employee_create->info->company_id,
            'brand_id' => $this->brand_id,
            'manufactures_id' => $this->manufacture_id
            ])->whereNull('employee_date_to')->first();
        if ($assign_history) {
            if (((Auth::user()->id == $assign_history->buy_employee_id) || Auth::user()->hasRole('Super Admin')) && $this->status == 3) return true;
        }
        return false;
    }

    public function canCreateInlandBuyContract() {
        return $this->status == 1 && ( (!$this->rule_contract_id && $this->type == 2) || $this->type == 1);
    }

    public function canApprove() {
        return $this->status == 2 && Auth::user()->can('Duyệt PI mua hàng trong nước');
    }

    public function canReject() {
        // check xem đã có khách hàng nào đc lập hợp đồng chưa
        $is_contracted = false;
        $customers = $this->product_details;
        if ($customers) {
            foreach ($customers as $customer) {
                if ($customer->contracted_qty > 0) {
                    $is_contracted = true;
                    break;
                }
            }
        }

        $buyer_id = AssignHistory::query()
        ->where('company_id', $this->employee_create->info->company_id)
        ->where('brand_id', $this->brand_id)
        ->where('manufactures_id', $this->manufacture_id)
        ->whereNull('employee_date_to')->value('buy_employee_id');

        if ($this->status == self::DA_DUYET && !$is_contracted && auth()->user()->id == $buyer_id) {
            return true;
        }
        return false;
    }

    public function canUpdatePromotion() {
        return $this->status == 1 && Auth::user()->id == $this->approver_id;
    }

    public function canPrintQuotation() {
        if ($this->created_by == Auth::user()->id) return true;
        return ($this->status == 4 || $this->status == 2 || $this->status == 1) && $this->approver_id == Auth::user()->id && Auth::user()->can('Mua hàng');
    }

    public static function getBySupplier($request, $for_model = '') {
        $result = self::query();
        if (isset($request->supplier_id) && $request->supplier_id) {
            $result->where('supplier_id', $request->supplier_id);
            if (!auth()->user()->hasRole('Super Admin')) {
                $brand_ids = AssignHistory::where(['company_id'=>auth()->user()->info->company_id, 'buy_employee_id'=>auth()->user()->id])->whereNull('employee_date_to')->pluck('brand_id')->toArray();
                $manufactures_ids = AssignHistory::where(['company_id'=>auth()->user()->info->company_id, 'buy_employee_id'=>auth()->user()->id])->whereNull('employee_date_to')->pluck('manufactures_id')->toArray();
                $result = $result->whereIn('brand_id', $brand_ids)->whereIn('manufacture_id', $manufactures_ids);
            }
        }
        if ($request->type == 'firm') {
            $result->where('type', InlandPurchaseInvoice::FIRM);
        }
        if ($request->type == 'free') {
            $result->where('type', InlandPurchaseInvoice::FREE);
        }

        if (isset($request->pi_number) && $request->pi_number) {
            $result->where('pi_number', $request->pi_number);
        }

        if (isset($request->pi_date_from) && $request->pi_date_from) {
            $pi_date_from = Carbon::createFromFormat('d/m/Y', $request->pi_date_from)->format('Y-m-d');
            $result->whereDate('pi_date', '>=', $pi_date_from);
        }

        if (isset($request->pi_date_to) && $request->pi_date_to) {
            $pi_date_to = Carbon::createFromFormat('d/m/Y', $request->pi_date_to)->format('Y-m-d');
            $result->whereDate('pi_date', '<=', $pi_date_to);
        }

        if (isset($request->delivery_expected_time_from) && $request->delivery_expected_time_from) {
            $delivery_expected_time_from = Carbon::createFromFormat('d/m/Y', $request->delivery_expected_time_from)->format('Y-m-d');
            $ids = InlandPurchaseInvoiceProductDeliveryCustomer::query()->whereDate('delivery_expected_time', '>=', $delivery_expected_time_from)->pluck('inland_purchase_invoice_id');
            $result->whereIn('id', $ids);
        }

        if (isset($request->delivery_expected_time_to) && $request->delivery_expected_time_to) {
            $delivery_expected_time_to = Carbon::createFromFormat('d/m/Y', $request->delivery_expected_time_to)->format('Y-m-d');
            $ids = InlandPurchaseInvoiceProductDeliveryCustomer::query()->whereDate('delivery_expected_time', '<=', $delivery_expected_time_to)->pluck('inland_purchase_invoice_id');
            $result->whereIn('id', $ids);
        }

        if (isset($request->product_code) && $request->product_code) {
            $ids = InlandPurchaseInvoiceProduct::query()->where('product_code', 'like', "%$request->product_code%")->pluck('inland_purchase_invoice_id');
            $result->whereIn('id', $ids);
        }

        if (isset($request->model_name) && $request->model_name) {
            $ids = InlandPurchaseInvoiceProduct::query()->where('model_name', 'like', "%$request->model_name%")->pluck('inland_purchase_invoice_id');
            $result->whereIn('id', $ids);
        }

        if (isset($request->brand_id) && $request->brand_id) {
            $result->where('brand_id', $request->brand_id);
        }

        if (isset($request->manufacture_id) && $request->manufacture_id) {
            $result->where('manufacture_id', $request->manufacture_id);
        }

        if (isset($request->buyer_id) && $request->buyer_id) {
            $result->where('buyer_id', $request->buyer_id);
        }

        if (isset($request->customer_id) && $request->customer_id) {
            $result->whereHas('products.deliveries', function ($d) use ($request) {
                $d->whereHas('customers', function ($c) use ($request) {
                    $c->where('customer_id', $request->customer_id);
                });
            });
        }

        if (isset($request->status_pi) && $request->status_pi == 1) { // đã lập hợp đồng
            $ids = InlandPurchaseInvoiceProductDeliveryCustomer::query()->where('contracted_qty', '>', 0)->pluck('inland_purchase_invoice_id')->toArray();
            $result->whereIn('id', $ids);
        }

        if (isset($request->status_pi) && $request->status_pi == 2) { // chưa lập hợp đồng
            $ids = InlandPurchaseInvoiceProductDeliveryCustomer::query()->where('contracted_qty', 0)->pluck('inland_purchase_invoice_id')->toArray();
            $result->whereIn('id', $ids);
        }

        if (isset($request->requester_id)) {
            $result->where('created_by', $request->requester_id);
        }

        if (isset($request->department_request_id)) {
            $result->whereHas('employee_create.info', function ($d) use ($request) {
                $d->where('department_id', $request->department_request_id);
            });
        }

        $result->where('status', 1)->whereNull('rule_contract_id')->whereIn('type', [1,2]);
        $result = $result->with([
            'inland_order_summary_new',
            'products' => function($q) use ($for_model) {
                $q->with([
                    'deliveries' => function ($q2) use ($for_model) {
                        $q2->with([
                            'customers' => function ($q3) use ($for_model) {
                                if ($for_model == 'contract') {
                                    $q3->whereRaw('(qty - contracted_qty) > 0');
                                }
                                $q3->with([
                                    'order_request' => function($q4) {
                                        $q4->select(['id', 'code', 'created_by'])
                                            ->with([
                                                'employee_create' => withInfo(true),
                                            ]);
                                    },
                                    'detail',
                                    'customer'
                                ]);
                            },
                        ]);
                        if ($for_model == 'contract') {
                            $q2->whereHas('customers', function ($sql) {
                                $sql->whereRaw('(qty - contracted_qty) > 0');
                            });
                        }
                    },

                    'product' => function($q1) {
                        $q1->select(['id', 'name', 'code', 'min_buy_qty', 'barcode_id', 'origin_id'])
                        ->with(['origin']);
                    }
                ]);

                if ($for_model == 'contract') {
                    $q->whereHas('deliveries', function ($sql) {
                        $sql->whereHas('customers', function ($sql) {
                            $sql->whereRaw('(qty - contracted_qty) > 0');
                        });
                    });
                }

            },
            'promotions',
            'costs',
            'deliveries',
            'payments',
            'fast_deliveries' => function ($q) {
                $q->with(['customers.products']);
            },
        ])->orderBy('approved_time', 'DESC');
        return $result;
    }

    public function syncCosts($costs) {
        if ($costs) {
            $exists = array_filter(array_map("getId", $costs));
            InlandPurchaseInvoiceCost::query()->where('inland_purchase_invoice_id', $this->id)
                ->whereNotIn('id', $exists)
                ->delete();
            foreach ($costs as $c) {
                $cost = null;
                if (isset($c['id'])) {
                    $cost = InlandPurchaseInvoiceCost::where('inland_purchase_invoice_id', $this->id)
                        ->where('id', $c['id'])->first();
                }
                if (!$cost) {
                    $cost = new InlandPurchaseInvoiceCost();
                    $cost->inland_purchase_invoice_id = $this->id;
                }
                $cost->cost_id = $c['cost_id'];
                $cost_obj = Cost::where('id', $c['cost_id'])->where('type', Cost::NCC_QUOC_TE)->firstOrFail();
                $cost->name = $cost_obj->name;
                $cost->root_value = $c['root_value'] ?? 0;
                $cost->value = $c['value'] ?? 0;
                $cost->discount_value = $c['discount_value'] ?? 0;
                $cost->vat_percent = $c['vat_percent'] ?? 0;
                $cost->vat_cost = $c['vat_cost'] ?? 0;
                $cost->value_after_vat = $c['value_after_vat'] ?? 0;
                $cost->save();
            }
        } else {
            InlandPurchaseInvoiceCost::where('inland_purchase_invoice_id', $this->id)->delete();
        }
    }

    public function deleteCosts() {
        InlandPurchaseInvoiceCost::where('inland_purchase_invoice_id', $this->id)->delete();
    }

    public function syncPromotions($promotions) {
        InlandPurchaseInvoicePromotion::where('inland_purchase_invoice_id', $this->id)->delete();
        if ($promotions) {
            foreach($promotions as $pro) {
                $product = Product::find($pro['product_id']);
                $unit = Unit::find($pro['unit_id']);
                $p = new InlandPurchaseInvoicePromotion();
                $p->inland_purchase_invoice_id = $this->id;
                $p->product_id = $product->id;
                $p->product_name = $product->name;
                $p->unit_id = $unit->id;
                $p->unit_name = $unit->name;
                $p->model_id = $product->model_id;
                $p->model_name = $product->model->name;
                $p->product_code = $product->code;
                $p->all_barcodes = $product->all_barcodes;
                $p->qty = $pro['qty'] ?? 0;
                $p->price = $pro['price'] ?? 0;
                $p->price_after_discount = $pro['price_after_discount'] ?? 0;
                $p->amount = $pro['amount'] ?? 0;
                $p->amount_after_discount = $pro['amount_after_discount'] ?? 0;
                $p->vat_percent = $pro['vat_percent'] ?? 0;
                $p->vat_cost = $pro['vat_cost'] ?? 0;
                $p->amount_after_vat = $pro['amount_after_vat'] ?? 0;
                $p->save();
            }
        }
    }

    public function deletePromotions() {
        InlandPurchaseInvoicePromotion::where('inland_purchase_invoice_id', $this->id)->delete();
    }

	public function syncPayments($payments) {
        InlandPurchaseInvoicePayment::where('inland_purchase_invoice_id', $this->id)->delete();
        foreach($payments as $p) {
            $payment = new InlandPurchaseInvoicePayment();
            $payment->inland_purchase_invoice_id = $this->id;
            $payment->percent = $p['percent'];
            $payment->amount = $p['amount'];
            $payment->payment_method = $p['payment_method'];
			$payment->payment_time = setDefault($p, 'payment_time');
            $payment->note = setDefault($p, 'note');
            $payment->save();
        }
    }

    public function deletePayments() {
        InlandPurchaseInvoicePayment::where('inland_purchase_invoice_id', $this->id)->delete();
    }

	public function syncDeliveries($shippings) {
        InlandPurchaseInvoiceDelivery::where('inland_purchase_invoice_id', $this->id)->delete();
		if ($shippings) {
			foreach($shippings as $e) {
				$item = new InlandPurchaseInvoiceDelivery();
				$item->inland_purchase_invoice_id = $this->id;
				$item->address = $e['address'] ?? null;
				$item->time = $e['time'];
                $item->products = $e['products'];
				$item->save();
			}
		}
    }

    public function deleteDeliveries() {
        InlandPurchaseInvoiceDelivery::where('inland_purchase_invoice_id', $this->id)->delete();
    }

    public function syncFastDeliveries($deliveries) {
        InlandFastDelivery::query()->where('inland_purchase_invoice_id', $this->id)->delete();
        InlandFastDeliveryCustomer::query()->where('inland_purchase_invoice_id', $this->id)->delete();
        InlandFastDeliveryCustomerProduct::query()->where('inland_purchase_invoice_id', $this->id)->delete();
        if ($deliveries) {
            foreach($deliveries as $d) {
                $delivery = new InlandFastDelivery();
                $delivery->inland_purchase_invoice_id = $this->id;
                $delivery->employee_id = $d['employee_id'];
                $delivery->employee_code = $d['employee_code'] ?? null;
                $delivery->employee_name = $d['employee_name'] ?? null;
                $delivery->amount = $d['amount'] ?? 0;
                $delivery->save();
                foreach($d['customers'] as $c) {
                    $customer = new InlandFastDeliveryCustomer();
                    $customer->inland_purchase_invoice_id = $this->id;
                    $customer->inland_fast_delivery_id = $delivery->id;
                    $customer->customer_id = $c['customer_id'] ?? null;
                    $customer->customer_code = $c['customer_code'] ?? null;
                    $customer->customer_name = $c['customer_name'] ?? null;
                    $customer->amount = $c['amount'] ?? 0;
                    if (isset($c['attachment'])) {
                        if (is_object($c['attachment']) && get_class($c['attachment']) == UploadedFile::class) {
                            $s3Client = new CmcS3Helper();
                            $file = $c['attachment'];
                            $result = $s3Client->putFile($file, 'fast_deliveries');
                            if ($result) $customer->attachment = $result;
                        } else {
                            $customer->attachment = $c['attachment'];
                        }

                    }
                    $customer->save();
                    foreach($c['products'] as $p) {
                        $product = new InlandFastDeliveryCustomerProduct();
                        $product->inland_purchase_invoice_id = $this->id;
                        $product->inland_fast_delivery_id = $delivery->id;
                        $product->inland_fast_delivery_customer_id = $customer->id;
                        $product->product_id = $p['product_id'];
                        $product->product_code = $p['product_code'] ?? null;
                        $product->product_name = $p['product_name'] ?? null;
                        $product->save();
                    }
                }
            }
        }
    }

    public function deleteFastDeliveries() {
        InlandFastDelivery::query()->where('inland_purchase_invoice_id', $this->id)->delete();
        InlandFastDeliveryCustomer::query()->where('inland_purchase_invoice_id', $this->id)->delete();
        InlandFastDeliveryCustomerProduct::query()->where('inland_purchase_invoice_id', $this->id)->delete();
    }

    public function createRuleContract () {
        $object = new InlandBuyContractNew();
        $object->date = Carbon::now();
        $object->pi_date = $this->pi_date;
        $object->pi_number = $this->pi_number;
        $object->inland_purchase_invoice_new_id = $this->id;
        $object->supplier_id = $this->supplier_id;
        $supplier = Supplier::findOrFail($this->supplier_id);
        $object->supplier_type = $supplier->type;
        $object->supplier_name = $supplier->fullname;

        $object->supplier_mobile = $supplier->mobile;
        $object->rule_contract_id = $this->rule_contract_id;
        $object->rule_contract_code = $this->rule_contract_code;

        $rule_inland_contract = RuleInlandBuyContract::query()->find($this->rule_contract_id);
        $object->deputy_id = $rule_inland_contract->deputy_id;
        $object->deputy_name = $rule_inland_contract->deputy_name;
        $object->deputy_role = $rule_inland_contract->deputy_role;
        $object->status = 1;

        $object->type = InlandBuyContractNew::DON_HANG;


        $object->approver_id = Auth::user()->id;
        $object->approver_role_id = Auth::user()->roles[0]->id;
        $object->approver_role = Auth::user()->roles[0]->display_name;
        $object->approved_time = Carbon::now();
        $object->created_by = $this->created_by;
        $object->updated_by = $this->created_by;
        $object->department_id = $this->department_id;
        $object->company_id = $this->company_id;
        $object->part_id = $this->part_id;
        $object->save();
        $object->generateCode();

        foreach ($this->products as $p) {
            $product = new InlandBuyContractNewProduct();
            $request_product = Product::find($p->product_id);
            $product->parent_id = $object->id;
            $product->inland_purchase_invoice_product_id = $p->id;
            $product->pi_number = $this->pi_number;
            $product->pi_date = $this->pi_date;
            $product->product_id = $p->product_id;
            $product->product_name = $request_product->name;
            $product->model_id = $request_product->model_id;
            $product->model_name = $request_product->model->name;
            $product->all_barcodes = $request_product->all_barcodes;
            $product->unit_id = $p->unit_id;
            $product->unit_name = $p->unit_name;
            $product->brand_id = $request_product->brand_id;
            $product->brand_name = $request_product->brand->name;
            $product->manufacture_id = $request_product->manufacture_id;
            $product->manufacture_name = $request_product->manufacture->name;
            $product->origin_id = $request_product->origin_id;
            $product->origin_name = $request_product->origin->name;
            $product->product_code = $request_product->code;

			$product->guarantee = $p->guarantee;
            $product->save();
            $qty = 0;
            foreach ($p->deliveries as $delivery) {
                foreach($delivery->customers as $d) {
                    $detail = new InlandBuyContractNewProductDetail();
                    $detail->parent_id = $product->id;
                    $detail->inland_buy_contract_new_id = $object->id;
                    $detail->inland_order_request_new_detail_id = $d['inland_order_request_new_detail_id'] ?? null;
                    $detail->inland_purchase_invoice_customer_id = $d->id;
                    $detail->inland_order_request_new_id = $d['inland_order_request_new_id'] ?? null;
                    $detail->customer_id = $d['customer_id'] ?? null;
                    $customer = Customer::query()->find($detail->customer_id);
                    $detail->customer_name = $customer->fullname ?? null;
                    $detail->product_id = $product->product_id;
                    $detail->unit_id = $product->unit_id;
                    $detail->qty = $d['qty'];
                    $detail->available_qty = $d['qty'];
                    $detail->delivery_expected_time_pi = $d['delivery_expected_time'];
                    $detail->delivery_expected_time = $d['delivery_expected_time'];
                    $detail->expected_time = $d['expected_time'] ?? null;
                    $detail->price = $delivery['price'] ?? 0;
                    $detail->price_pi = $delivery['price'] ?? 0;
                    $detail->vat_percent = $delivery['vat_percent'] ?? 0;
                    $detail->request_note = $d['request_note'] ?? null;
                    $detail->date_needed = $d['date_needed'] ?? null;
                    $detail->type = $d['type'] ?? 1;
                    $detail->save();
                    $inland_order_request_new_detail = InlandOrderRequestNewProductDetail::query()->find($detail->inland_order_request_new_detail_id);
                    if ($inland_order_request_new_detail) {
                        $root_order_request_detail = $inland_order_request_new_detail->root_detail;
                        $root_order_request_detail->status = RootOrderRequestProductDetail::DA_LAP_HOP_DONG;
                        $root_order_request_detail->send_contract_date = Carbon::now();
                        $root_order_request_detail->save();
                    }

                    // cập nhật số lượng đã tạo hợp đồng về PI
                    $pi_customer = InlandPurchaseInvoiceProductDeliveryCustomer::query()->where('id', $detail->inland_purchase_invoice_customer_id)->first();
                    $pi_customer->contracted_qty += $detail->qty;
                    $pi_customer->save();

                    $qty += $d->qty;
                }
            }
            $product->qty = $qty;
            $product->available_qty = $qty;
            $product->save();

        }
        $pi = InlandPurchaseInvoice::query()
        ->with([
            'costs',
            'payments',
            'deliveries',
            'promotions',
            'fast_deliveries.customers.products'
        ])
        ->find($this->id);

        $object->syncCosts($pi->costs->toArray());
        $object->syncPayments($pi->payments->toArray());
        $object->syncShippings($pi->deliveries->toArray());
        $object->syncPromotions($pi->promotions->toArray());
        $object->syncFastDeliveries($pi->fast_deliveries->toArray());

        $total_product_cost = 0;
        $total_vat_cost = 0;
        $sum_cost = 0;
        foreach ($object->products as $product) {
            foreach ($product->details as $detail) {
                $amount = $detail->qty * $detail->price;
                $total_product_cost += $amount;
                $total_vat_cost += $detail->vat_percent * $amount / 100;
            }
        }
        foreach ($object->promotions as $pro) {
            $total_product_cost += $pro->amount_after_discount;
            $total_vat_cost += $pro->vat_cost;
        }

        foreach ($object->costs as $cost) {
            $total_vat_cost += $cost->vat_cost;
            $sum_cost += $cost->value;
        }

        $payed_cost = $total_product_cost + $sum_cost + $total_vat_cost;

        $object->total_product_cost = $total_product_cost;
        $object->sum_cost = $sum_cost;
        $object->total_vat_cost = $total_vat_cost;
        $object->payed_cost = $payed_cost;
        $object->save();

        $details = InlandBuyContractNewProductDetail::query()->where('inland_buy_contract_new_id', $object->id)->get();
        foreach ($details as $detail) {
            $order_request_detail = $detail->inland_order_request_detail;
            if ($order_request_detail) {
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
                    $root_order_request_product = $order_request_product->root_order_request_product;
                    if ($root_order_request_product) {
                        $root_order_request_product->stock_incoming_pi -= $detail->qty;
                        $root_order_request_product->stock_incoming_contract += $detail->qty;
                        $root_order_request_product->save();
                    }
                }

            }

        }
    }
}
