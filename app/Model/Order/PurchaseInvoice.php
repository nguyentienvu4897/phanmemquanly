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

class PurchaseInvoice extends BaseModel
{
    protected $table = 'purchase_invoices';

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



    public function products() {
        return $this->hasMany(PurchaseInvoiceProduct::class, 'purchase_invoice_id', 'id');
    }

    public function product_details() {
        return $this->hasMany(PurchaseInvoiceProductDeliveryCustomer::class, 'purchase_invoice_id', 'id');
    }

    public function promotions() {
        return $this->hasMany(PurchaseInvoicePromotion::class, 'purchase_invoice_id', 'id');
    }

	public function deliveries() {
        return $this->hasMany(PurchaseInvoiceDelivery::class, 'purchase_invoice_id', 'id');
    }

	public function payments() {
        return $this->hasMany(PurchaseInvoicePayment::class, 'purchase_invoice_id', 'id');
    }

    public function approver() {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

    public function notification() {
        return $this->belongsTo('App\Model\Order\OrderNotification2', 'order_notification2_id', 'id');
    }

    public function brand() {
        return $this->belongsTo('App\Model\Product\Brand', 'brand_id', 'id');
    }

    public function costs() {
        return $this->hasMany(PurchaseInvoiceCost::class, 'purchase_invoice_id', 'id');
    }

    public function order_summary2() {
        return $this->belongsTo(OrderSummary2::class, 'order_summary2_id', 'id');
    }

    public function buyer() {
        return $this->belongsTo(Employee::class, 'buyer_id', 'id');
    }

    public function fast_deliveries() {
        return $this->hasMany(FastDelivery::class, 'purchase_invoice_id', 'id');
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
                            $q1->select(['id', 'name','code', 'min_buy_qty', 'manufacture_id', 'origin_id'])
                                ->with([
                                    'manufacture' => function($q) {
                                        $q->select(['id', 'name']);
                                    },
                                    'origin'
                                ]);
                        }
                    ])
                    ->leftJoin('product_units as pu', function($join) {
                        $join->on('pu.product_id', '=', 'purchase_invoice_products.product_id')
                            ->on('pu.unit_id', '=', 'purchase_invoice_products.unit_id');
                    })
                    ->select(['purchase_invoice_products.*', 'pu.unit_coefficient']);
                },
                'brand' => function($q) {
                    $q->select(['id', 'name']);
                },
                'order_summary2' => function ($q) {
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
				'deliveries' => function($q) {
					$q->with([
						'condition',
						'start_port',
						'end_port'
					]);
				},
                'fast_deliveries' => function ($q) {
                    $q->with(['customers.products']);
                },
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
                            $q1->select(['id', 'name','code', 'min_buy_qty', 'manufacture_id', 'origin_id'])
                                ->with([
                                    'manufacture' => function($q) {
                                        $q->select(['id', 'name']);
                                    },
                                    'origin'
                                ]);
                        }
                    ])
                    ->leftJoin('product_units as pu', function($join) {
                        $join->on('pu.product_id', '=', 'purchase_invoice_products.product_id')
                            ->on('pu.unit_id', '=', 'purchase_invoice_products.unit_id');
                    })
                    ->select(['purchase_invoice_products.*', 'pu.unit_coefficient']);
                },
                'brand' => function($q) {
                    $q->select(['id', 'name']);
                },
                'order_summary2' => function ($q) {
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
				'deliveries' => function($q) {
					$q->with([
						'condition',
						'start_port',
						'end_port'
					]);
				},
                'fast_deliveries' => function ($q) {
                    $q->with(['customers.products']);
                },
            ])
            ->first();
            $order_notifications = [];
            foreach ($result->order_summary2->notifications as $notification) {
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
            'order_summary2.manufacture'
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
            if (Auth::user()->can('Xem PI nhập khẩu theo tổng công ty')) {
            } else if (Auth::user()->can('Xem PI nhập khẩu theo công ty')) {
                $result = $result->where('company_id', Auth::user()->info->company_id);
            } else if (Auth::user()->can('Xem PI nhập khẩu theo phòng ban')) {
                $result = $result->whereIn('department_id', $departments);
            } else {
                $result->where(function($sql) use ($ids) {
                    $sql->whereIn('id', $ids)->orWhere('created_by', auth()->user()->id);
                });
            }
            $result->where(function ($qu) {
                $qu->where('status', '!=', self::DANG_TAO)->orWhere(function ($q) {
                    $q->where('created_by', auth()->user()->id)->where('status', self::DANG_TAO);
                });
            });
        } else if ($request->_type == 'xnk') {
            $result->where('buyer_id', auth()->user()->id)->where('status', self::DA_DUYET);
        } else if ($request->_type == 'for-approve') {
            if(auth()->user()->can('Duyệt PI mua hàng nhập khẩu')) {
                $result->where('status', PurchaseInvoice::CHO_DUYET)->where('company_id', Auth::user()->info->company_id);
            } else {
                $result->where(function($sql) use ($ids) {
                    $sql->whereIn('id', $ids)->orWhere('created_by', auth()->user()->id);
                });
            }
        } else {
            $result->where(function($sql) use ($ids) {
                $sql->whereIn('id', $ids)->orWhere('created_by', auth()->user()->id);
            });
        }

        if (!empty($request->pi_number)) {
            $result = $result->where('pi_number', 'like', '%'.$request->pi_number.'%');
        }

        if (!empty($request->pi_date)) {
            $pi_date = Carbon::createFromFormat('d/m/Y', $request->pi_date)->format('Y-m-d');
            $result = $result->where('pi_date', $pi_date);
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

        if (!empty($request->buyer)) {
            $result = $result->where('buyer_id', $request->buyer);
        }

        if (!empty($request->order_summary2_code)) {
            $result = $result->where('order_summary2_code', $request->order_summary2_code);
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
                $result = $result->where('pi_date', '<=', ($request->endDate));
            }
            if (!empty($request->type_date) && $request->type_date == 2) {
                $result = $result->where('created_at', '<=', addDay($request->endDate));
            }
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }



    public function syncProducts($products) {

        PurchaseInvoiceProduct::where('purchase_invoice_id', $this->id)->delete();
        PurchaseInvoiceProductDelivery::where('purchase_invoice_id', $this->id)->delete();
        PurchaseInvoiceProductDeliveryCustomer::where('purchase_invoice_id', $this->id)->delete();
        foreach($products as $p) {
            $root_product = Product::find($p['product_id']);
            $unit = Unit::find($p['unit_id']);
            $product = new PurchaseInvoiceProduct();
            $product->purchase_invoice_id = $this->id;
            $product->order_summary_product2_id = $p['order_summary_product2_id'];
            $product->product_id = $p['product_id'];
            $product->product_name = $root_product->english_name;
            $product->product_code = $p['product_code'];
            $product->model_id = $p['model_id'];
            $product->model_name = $p['model_name'];
            $product->all_barcodes = $p['all_barcodes'];
            $product->unit_id = $p['unit_id'];
            $product->unit_name = $unit->english_name;
            $product->guarantee = $p['guarantee'];
            $product->save();

            foreach($p['deliveries'] as $d) {
                $delivery = new PurchaseInvoiceProductDelivery();
                $delivery->purchase_invoice_id = $this->id;
                $delivery->purchase_invoice_product_id = $product->id;
                $delivery->qty = $d['qty'];
                $delivery->price = $d['price'];
                $delivery->amount = $d['amount'];
                $delivery->price_after_discount = $d['price_after_discount'];
                $delivery->amount_after_discount = $d['amount_after_discount'];
                $delivery->save();

                foreach($d['customers'] as $c) {
                    $customer = new PurchaseInvoiceProductDeliveryCustomer();
                    $customer->purchase_invoice_id = $this->id;
                    $customer->pi_product_id = $product->id;
                    $customer->pi_product_delivery_id = $delivery->id;
                    $customer->order_request2_id = $c['order_request2_id'] ?? null;
                    $customer->order_request_detail2_id = $c['order_request_detail2_id'] ?? null;
                    $customer->customer_id = $c['customer_id'] ?? null;
                    $object = Customer::query()->find($customer->customer_id);
                    $customer->customer_name = $object->fullname ?? null;
                    $customer->customer_code = $object->code ?? null;
                    $customer->order_qty = $c['order_qty'];
                    $customer->qty = $c['qty'];
                    $customer->method = $c['method'] ?? 0;
                    $customer->group_end_port_id = $c['group_end_port_id'] ?? 0;
                    $customer->type = $c['type'] ?? 1;
                    $customer->delivery_expected_time = $c['delivery_expected_time'] ?? null;
                    $customer->expected_port = $c['expected_port'] ?? null;
                    $customer->expected_time = $c['expected_time'] ?? null;
                    $customer->request_note = $c['request_note'] ?? null;
                    $customer->date_needed = $c['date_needed'] ?? null;
                    $customer->save();
                    if ($this->status == PurchaseInvoice::DA_DUYET) {
                        // luu lich su ngay du kien hang ve
                        if ($customer->order_request_detail2_id) {
                            $order_request_detail2 = OrderRequestProductDetail2::query()->find($customer->order_request_detail2_id);
                            $order_request_detail2->arriving_qty += $customer->qty;
                            $order_request_detail2->save();
                            $root_order_request_detail = $order_request_detail2->root_detail;

                            $stock_pi = OrderStockProgress::query()->where('orderable_id', $order_request_detail2->id)->where('orderable_type', OrderRequestProductDetail2::class)
                                ->where('objectable_id', $this->id)->where('objectable_type', PurchaseInvoice::class)->first();
                            if ($stock_pi) {
                                $stock_pi->qty += $customer->qty;
                                $stock_pi->save();
                            } else {
                                OrderStockProgress::create([
                                    'orderable_id' => $order_request_detail2->id,
                                    'orderable_type' => OrderRequestProductDetail2::class,
                                    'product_id' => $order_request_detail2->parent->product_id,
                                    'qty' => $customer->qty,
                                    'objectable_id' => $this->id,
                                    'objectable_type' => PurchaseInvoice::class,
                                    'expected_time' => $customer->expected_time
                                ]);
                            }

                            OrderRequestDetailHistory::saveDataOrder2('delivery_expected_time', $root_order_request_detail->id, $customer->delivery_expected_time, PurchaseInvoice::class);
                            OrderRequestDetailHistory::saveDataOrder2('expected_port', $root_order_request_detail->id, $customer->expected_port, PurchaseInvoice::class);
                            OrderRequestDetailHistory::saveDataOrder2('expected_time', $root_order_request_detail->id, $customer->expected_time, PurchaseInvoice::class);

                            $root_order_request_detail->delivery_expected_time = $customer->delivery_expected_time;
                            $root_order_request_detail->expected_port = $customer->expected_port;
                            $root_order_request_detail->expected_time = $customer->expected_time;
                            $root_order_request_detail->arriving_qty += $customer->qty;
                            $root_order_request_detail->follower_id = $this->buyer_id;
                            $root_order_request_detail->save();


                        }

                        // lưu tồn kho đang về vào phiêu yêu cầu đặt hàng gốc
                        if ($customer->type == 2) {
                            $order_request_product = OrderRequestProduct2::query()->where('parent_id', $customer->order_request2_id)
                            ->where('product_id', $product->product_id)->first();
                            if ($order_request_product) {
                                $order_request_product->arriving_qty += $customer->qty;
                                $order_request_product->save();

                                $stock_pi = OrderStockProgress::query()->where('orderable_id', $order_request_product->id)->where('orderable_type', OrderRequestProduct2::class)
                                ->where('objectable_id', $this->id)->where('objectable_type', PurchaseInvoice::class)->first();
                                if ($stock_pi) {
                                    $stock_pi->qty += $customer->qty;
                                    $stock_pi->save();
                                } else {
                                    OrderStockProgress::create([
                                        'orderable_id' => $order_request_product->id,
                                        'orderable_type' => OrderRequestProduct2::class,
                                        'product_id' => $order_request_product->product_id,
                                        'qty' => $customer->qty,
                                        'objectable_id' => $this->id,
                                        'objectable_type' => PurchaseInvoice::class,
                                        'expected_time' => $customer->expected_time
                                    ]);
                                }


                                $root_order_request_product = $order_request_product->root_order_request_product;
                                if ($root_order_request_product) {
                                    $root_order_request_product->stock_incoming_pi += $customer->qty;
                                    $root_order_request_product->arriving_qty += $customer->qty;
                                    $root_order_request_product->save();
                                }
                            } else { // đặt bổ sung ở PI ko có
                                $order_summary_product2 = OrderSummaryProduct2::query()->where('id', $product->order_summary_product2_id)->first();
                                $order_summary_product2->arriving_qty += $customer->qty;
                                $order_summary_product2->save();
                                $stock_pi = OrderStockProgress::query()->where('orderable_id', $order_summary_product2->id)->where('orderable_type', OrderSummaryProduct2::class)
                                ->where('objectable_id', $this->id)->where('objectable_type', PurchaseInvoice::class)->first();
                                if ($stock_pi) {
                                    $stock_pi->qty += $customer->qty;
                                    $stock_pi->save();
                                } else {
                                    OrderStockProgress::create([
                                        'orderable_id' => $order_summary_product2->id,
                                        'orderable_type' => OrderSummaryProduct2::class,
                                        'product_id' => $order_summary_product2->product_id,
                                        'qty' => $customer->qty,
                                        'objectable_id' => $this->id,
                                        'objectable_type' => PurchaseInvoice::class,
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
        PurchaseInvoiceProduct::where('purchase_invoice_id', $this->id)->delete();
        PurchaseInvoiceProductDelivery::where('purchase_invoice_id', $this->id)->delete();
        PurchaseInvoiceProductDeliveryCustomer::where('purchase_invoice_id', $this->id)->delete();
    }

    public function canView() {
        if (Auth::user()->hasRole('Super Admin')) return true;
        // if ($this->created_by == Auth::user()->id) return true;
        if (Auth::user()->can('Xem tất cả PI')) return true;
        if ($this->status != 0 && $this->status != 3) {
            if (Auth::user()->id == $this->approver_id || Auth::user()->id == $this->buyer_id) return true;
            if (Auth::user()->can('Duyệt PI mua hàng nhập khẩu')) return true;
        }

        $brander = AssignHistory::query()->where([
            'company_id' => $this->order_summary2->employee_create->info->company_id,
            'brand_id' => $this->order_summary2->brand_id,
            'manufactures_id' => $this->order_summary2->manufacture_id,
        ])->whereNull('employee_date_to')->orderBy('created_at', 'desc')->first();
        if ($brander) {
            if ($brander->buy_employee_id == auth()->user()->id) return true;
        }
        return false;
    }

    public function canEdit() {
        $brander = AssignHistory::query()->where([
            'company_id' => $this->employee_create->info->company_id,
            'brand_id' => $this->brand_id,
            'manufactures_id' => $this->manufacture_id,
        ])->whereNull('employee_date_to')->first();
        if ($brander) {
            if ($this->status == 3 && $brander->buy_employee_id == auth()->user()->id) return true;
        }

        return false;
    }

    public function canCreateBuyContract2() {
        return $this->status == 1 && Auth::user()->can('Lập hợp đồng mua hàng nhập khẩu');
    }

    public function canApprove() {
        return $this->status == 2 && Auth::user()->can('Duyệt PI mua hàng nhập khẩu') && auth()->user()->info->company_id == $this->employee_create->info->company_id;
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
        $result = self::query()->where('status', 1);
        if (isset($request->supplier_id) && $request->supplier_id) {
            $result = $result->where('supplier_id', $request->supplier_id);
            if (!auth()->user()->hasRole('Super Admin')) {
                $brand_ids = AssignHistory::where(['company_id'=>auth()->user()->info->company_id, 'buy_employee_id'=>auth()->user()->id])->whereNull('employee_date_to')->pluck('brand_id')->toArray();
                $manufactures_ids = AssignHistory::where(['company_id'=>auth()->user()->info->company_id, 'buy_employee_id'=>auth()->user()->id])->whereNull('employee_date_to')->pluck('manufactures_id')->toArray();
                $result = $result->whereIn('brand_id', $brand_ids)->whereIn('manufacture_id', $manufactures_ids);
            }
        }

        if (isset($request->product_code) && $request->product_code) {
            $ids = PurchaseInvoiceProduct::query()
            ->where(function ($q) use ($request) {
                $q->where('product_code', 'like', "%$request->product_code%")->where('product_name', 'like', "%$request->product_name%");
            })
            ->pluck('purchase_invoice_id')->toArray();
            $result->whereIn('id', $ids);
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
            $ids = PurchaseInvoiceProductDeliveryCustomer::query()->whereDate('delivery_expected_time', '>=', $delivery_expected_time_from)->pluck('purchase_invoice_id');
            $result->whereIn('id', $ids);
        }

        if (isset($request->delivery_expected_time_to) && $request->delivery_expected_time_to) {
            $delivery_expected_time_to = Carbon::createFromFormat('d/m/Y', $request->delivery_expected_time_to)->format('Y-m-d');
            $ids = PurchaseInvoiceProductDeliveryCustomer::query()->whereDate('delivery_expected_time', '<=', $delivery_expected_time_to)->pluck('purchase_invoice_id');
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
            $ids = PurchaseInvoiceProductDeliveryCustomer::query()->where('contracted_qty', '>', 0)->pluck('purchase_invoice_id')->toArray();
            $result->whereIn('id', $ids);
        }

        if (isset($request->method) && $request->method) {
            $ids = PurchaseInvoiceProductDeliveryCustomer::query()->where('method', $request->method)->pluck('purchase_invoice_id')->toArray();
            $result->whereIn('id', $ids);
        }

        if (isset($request->group_end_port_id) && $request->group_end_port_id) {
            $ids = PurchaseInvoiceProductDeliveryCustomer::query()->where('group_end_port_id', $request->group_end_port_id)->pluck('purchase_invoice_id')->toArray();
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


        $result = $result->with([
            'order_summary2',
            'products' => function($q) use ($for_model, $request) {
                $q->with([
                    'deliveries' => function ($q2) use ($for_model, $request) {
                        $q2->with([
                            'customers' => function ($q3) use ($for_model, $request) {
                                if ($for_model == 'contract') {
                                    $q3->whereRaw('(qty - contracted_qty) > 0');
                                }
                                if (isset($request->method) && $request->method) {
                                    $q3->where('method', $request->method);
                                }
                                if (isset($request->group_end_port_id) && $request->group_end_port_id) {
                                    $q3->where('group_end_port_id', $request->group_end_port_id);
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
            'promotions.purchase_invoice',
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
            PurchaseInvoiceCost::query()->where('purchase_invoice_id', $this->id)
                ->whereNotIn('id', $exists)
                ->delete();
            foreach ($costs as $c) {
                $cost = null;
                if (isset($c['id'])) {
                    $cost = PurchaseInvoiceCost::where('purchase_invoice_id', $this->id)
                        ->where('id', $c['id'])->first();
                }
                if (!$cost) {
                    $cost = new PurchaseInvoiceCost();
                    $cost->purchase_invoice_id = $this->id;
                }
                $cost->cost_id = $c['cost_id'];
                $cost_obj = Cost::where('id', $c['cost_id'])->where('type', Cost::NCC_QUOC_TE)->firstOrFail();
                $cost->name = $cost_obj->name;
                $cost->root_value = $c['root_value'] ?? 0;
                $cost->value = $c['value'] ?? 0;
                $cost->discount_value = $c['discount_value'] ?? 0;
                $cost->save();
            }
        } else {
            PurchaseInvoiceCost::where('purchase_invoice_id', $this->id)->delete();
        }
    }

    public function deleteCosts() {
        PurchaseInvoiceCost::where('purchase_invoice_id', $this->id)->delete();
    }

    public function syncPromotions($promotions) {
        PurchaseInvoicePromotion::where('purchase_invoice_id', $this->id)->delete();
        if ($promotions) {
            foreach($promotions as $pro) {
                $product = Product::find($pro['product_id']);
                $unit = Unit::find($pro['unit_id']);
                $p = new PurchaseInvoicePromotion();
                $p->purchase_invoice_id = $this->id;
                $p->product_id = $product->id;
                $p->product_name = $product->english_name;
                $p->unit_id = $unit->id;
                $p->unit_name = $unit->english_name;
                $p->model_id = $product->model_id;
                $p->model_name = $product->model->name;
                $p->product_code = $product->code;
                $p->all_barcodes = $product->all_barcodes;
                $p->origin_id = $product->origin_id;
                $p->origin_name = $product->origin->name ?? null;
                $p->qty = $pro['qty'] ?? 0;
                $p->price = $pro['price'] ?? 0;
                $p->price_after_discount = $pro['price_after_discount'] ?? 0;
                $p->amount = $pro['amount'] ?? 0;
                $p->amount_after_discount = $pro['amount_after_discount'] ?? 0;
                $p->method = $pro['method'] ?? 0;
                $p->delivery_expected_time = $pro['delivery_expected_time'] ?? null;
                $p->expected_time = $pro['expected_time'] ?? null;
                $p->expected_port = $pro['expected_port'] ?? null;
                $p->group_end_port_id = $pro['group_end_port_id'] ?? null;
                $p->guarantee = $pro['guarantee'] ?? 0;
                $p->save();
            }
        }
    }

    public function deletePromotions() {
        PurchaseInvoicePromotion::where('purchase_invoice_id', $this->id)->delete();
    }


    public static function stockOrderReportSearchData($request) {
        $result = OrderSummaryProduct2::from('order_summary_product2 as osp')
            ->join('order_summary2 as os', 'osp.parent_id', '=', 'os.id')
            ->join('products as p', 'osp.product_id', '=', 'p.id')
            ->join('product_models as pm', 'p.model_id', '=', 'pm.id')
            ->join('brands as b', 'p.brand_id', '=', 'b.id')
            ->join('suppliers as s', 'os.supplier_id', '=', 's.id')
            ->join('units as u', 'osp.unit_id', '=', 'u.id')
            ->select([
                'os.code as po_code', 's.fullname as supplier_name', 'p.name as product_name',
                'p.code as product_code', 'u.name as unit_name', 'pm.name as model', 'b.name as brand',
                'osp.addition', 'osp.contract_qty', 'osp.allocated_qty', 'os.approved_time', 'os.id as po_id'
            ])
            ->where('osp.addition', '>', 0)
            ->where('os.status', 1);

        if (!empty($request->model)) {
            $result = $result->where('pm.name', 'like', '%'.$request->model.'%');
        }

        if (!empty($request->product_name)) {
            $result = $result->where('p.name', 'like', '%'.$request->product_name.'%');
        }

        if (!empty($request->product_code)) {
            $result = $result->where('p.code', 'like', '%'.$request->product_code.'%');
        }

        if (!empty($request->po_code)) {
            $result = $result->where('os.code', 'like', '%'.$request->po_code.'%');
        }

        if (!empty($request->product_type)) {
            $result = $result->where('p.product_type', $request->product_type);
        }

        if (!empty($request->brand_id)) {
            $result = $result->where('p.brand_id', $request->brand_id);
        }

        if (!empty($request->manufacture_id)) {
            $result = $result->where('p.manufacture_id', $request->manufacture_id);
        }

        if (!empty($request->group_id)) {
            $result = $result->where('p.group_id', $request->group_id);
        }

        if (!empty($request->supplier_id)) {
            $result = $result->where('os.supplier_id', $request->supplier_id);
        }

        if (empty($request->order)) {
            $result = $result->orderBy('product_name', 'ASC');
        }

        return $result;
    }

	public function syncPayments($payments) {
        PurchaseInvoicePayment::where('purchase_invoice_id', $this->id)->delete();
        foreach($payments as $p) {
            $payment = new PurchaseInvoicePayment();
            // $payment->index = $index + 1;
            $payment->purchase_invoice_id = $this->id;
            $payment->percent = $p['percent'];
            $payment->amount = $p['amount'];
            $payment->payment_method = $p['payment_method'];
			$payment->payment_time = setDefault($p, 'payment_time');
            $payment->note = setDefault($p, 'note');
            $payment->save();
        }
    }

    public function deletePayments() {
        PurchaseInvoicePayment::where('purchase_invoice_id', $this->id)->delete();
    }

	public function syncDeliveries($shippings) {
        PurchaseInvoiceDelivery::where('purchase_invoice_id', $this->id)->delete();
		if ($shippings) {
			foreach($shippings as $e) {
				$item = new PurchaseInvoiceDelivery();
				$item->purchase_invoice_id = $this->id;
				$item->condition_id = $e['condition_id'];
				$item->address = $e['address'] ?? null;
				$item->start_port_id = $e['start_port_id'] ?? null;
				$item->time = $e['time'];
				$item->method = $e['method'];
				$item->group_end_port_id = $e['group_end_port_id'];
                $item->products = $e['products'];
				$item->save();
			}
		}
    }

    public function deleteDeliveries() {
        PurchaseInvoiceDelivery::where('purchase_invoice_id', $this->id)->delete();
    }

    public function syncFastDeliveries($deliveries) {
        FastDelivery::query()->where('purchase_invoice_id', $this->id)->delete();
        FastDeliveryCustomer::query()->where('purchase_invoice_id', $this->id)->delete();
        FastDeliveryCustomerProduct::query()->where('purchase_invoice_id', $this->id)->delete();
        if ($deliveries) {
            foreach($deliveries as $d) {
                $delivery = new FastDelivery();
                $delivery->purchase_invoice_id = $this->id;
                $delivery->employee_id = $d['employee_id'];
                $delivery->employee_code = $d['employee_code'] ?? null;
                $delivery->employee_name = $d['employee_name'] ?? null;
                $delivery->amount = $d['amount'] ?? 0;
                $delivery->save();
                foreach($d['customers'] as $c) {
                    $customer = new FastDeliveryCustomer();
                    $customer->purchase_invoice_id = $this->id;
                    $customer->fast_delivery_id = $delivery->id;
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
                        $product = new FastDeliveryCustomerProduct();
                        $product->purchase_invoice_id = $this->id;
                        $product->fast_delivery_id = $delivery->id;
                        $product->fast_delivery_customer_id = $customer->id;
                        $product->product_id = $p['product_id'];
                        $product->product_code = $p['product_code'] ?? null;
                        $product->product_name = $p['product_name'] ?? null;
                        $product->method = $p['method'] ?? 0;
                        $product->save();
                    }
                }
            }
        }
    }

    public function deleteFastDeliveries() {
        FastDelivery::query()->where('purchase_invoice_id', $this->id)->delete();
        FastDeliveryCustomer::query()->where('purchase_invoice_id', $this->id)->delete();
        FastDeliveryCustomerProduct::query()->where('purchase_invoice_id', $this->id)->delete();
    }
}
