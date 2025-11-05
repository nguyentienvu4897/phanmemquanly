<?php

namespace App\Model\Order;
use App\BaseModel;
use App\Helpers\CmcS3Helper;
use Auth;
use App\Product;
use App\Model\Sale\Supplier;
use App\Model\Sale\SupplierContact;
use App\Model\Order\OrderRequest;
use App\Model\Product\Unit;
use App\Model\Accounting\Cost;
use App\Model\Common\Company;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use DB;
use App\Model\Common\Notification;
use App\Model\Order\AssignDepartmentBallot\AssignHistory;
use App\Model\Product\Brand;
use App\Model\Product\Manufacture;
use Illuminate\Support\Facades\Redis;
use \Carbon\Carbon;

class OrderSummary2 extends BaseModel
{
    protected $table = 'order_summary2';

    public CONST IN_THUONG = 1;
    public CONST IN_NOI_BO = 2;

	public const DDH_DA_TAO_PI = 1;
	public const DA_DUYET = 2;
	public const DANG_TAO = 3;
	public const CHO_DUYET = 5;
	public const DA_HUY = 0;

    public CONST STATUSES = [
        [
            'id' => self::DDH_DA_TAO_PI,
            'name' => 'ĐDH đã tạo PI',
            'type' => 'success'
        ],
        [
            'id' => self::DA_DUYET,
            'name' => 'Đã duyệt',
            'type' => 'success'
        ],
        [
            'id' => self::DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::CHO_DUYET,
            'name' => 'Chờ duyệt',
            'type' => 'danger'
        ],
        [
            'id' => self::DA_HUY,
            'name' => 'Đã hủy',
            'type' => 'danger'
        ],
    ];

    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            if (\Auth::user()) {
                $model->company_id = \Auth::user()->info->company_id;
                $model->department_id = \Auth::user()->info->department_id;
                $model->part_id = \Auth::user()->info->part_id;
                $model->save();
            }
        });
    }

    public function products() {
        return $this->hasMany(OrderSummaryProduct2::class, 'parent_id', 'id');
    }

    public function promotions() {
        return $this->hasMany('App\Model\Order\OrderSummaryPromotion2', 'parent_id', 'id');
    }

	public function shippings() {
        return $this->hasMany('App\Model\Order\OrderShipping', 'order_summary2_id', 'id');
    }

	public function payments() {
        return $this->hasMany('App\Model\Order\OrderSummaryPayment', 'order_summary2_id', 'id');
    }

    public function approver() {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

    public function first_approver() {
        return $this->belongsTo('App\Employee', 'first_approver_id', 'id');
    }

    public function notification() {
        return $this->belongsTo('App\Model\Order\OrderNotification2', 'order_notification2_id', 'id');
    }

    public function notifications() {
        return $this->hasMany(OrderSummaryNotification2::class, 'order_summary2_id', 'id');
    }

    public function brand() {
        return $this->belongsTo('App\Model\Product\Brand', 'brand_id', 'id');
    }

    public function costs() {
        return $this->hasMany('App\Model\Order\OrderSummaryCost', 'order_summary2_id', 'id');
    }

    public function manufacture() {
        return $this->belongsTo(Manufacture::class, 'manufacture_id', 'id');
    }

    public function customers() {
        return $this->hasMany(OrderSummaryProductCustomerDetail2::class, 'summary_id', 'id');
    }



    public static function getDataForShow($id) {
        $result = self::where('id', $id)
            ->with([
                'employee_create' => withInfo(),
                'approver' => withInfo(),
                'costs',
                'promotions',
                'products' => function($q) {
                    $q->with([
                        'details' =>function($q1) {
                            $q1->with([
                                'order_request' => function($q) {
                                    $q->select(['id', 'code', 'created_by'])
                                        ->with([
                                            'employee_create' => withInfo(true)
                                        ]);
                                },
                                'detail', 'customer'
                            ]);
                        },
                        'product' => function($q1) {
                            $q1->select(['id', 'name', 'min_buy_qty', 'manufacture_id', 'origin_id', 'code'])
                                ->with([
                                    'manufacture' => function($q) {
                                        $q->select(['id', 'name']);
                                    },
                                    'origin'
                                ]);
                        }
                    ])
                    ->leftJoin('product_units as pu', function($join) {
                        $join->on('pu.product_id', '=', 'order_summary_product2.product_id')
                            ->on('pu.unit_id', '=', 'order_summary_product2.unit_id');
                    })
                    ->select(['order_summary_product2.*', 'pu.unit_coefficient']);
                },
                'brand' => function($q) {
                    $q->select(['id', 'name']);
                },
                'manufacture' => function($q) {
                    $q->select(['id', 'name']);
                },
                'notification' => function($q) {
                    $q ->with([
                        'brand' => function($q1) {
                            $q1->select(['id', 'name']);
                        },
                        'manufacture' => function($q1) {
                            $q1->select(['id', 'name']);
                        },
                        'employee_create' => withInfo()
                    ]);
                },
                'notifications' => function ($q) {
                    $q->with([
                        'notification' => function ($q) {
                            $q->with([
                                'brand' => function($q1) {
                                    $q1->select(['id', 'name']);
                                },
                                'employee_create' => withInfo()
                            ]);
                        }
                    ]);
                },
				'payments',
				'shippings' => function($q) {
					$q->with([
						'condition',
						'start_port',
						'end_port'
					]);
				},
            ])
            ->first();
        foreach ($result->products as $product) {
            if (!$product->listed_price) {
                $product->listed_price = Product::getPriceByUnitAndType($product->product_id, $product->unit_id, 1)->price;
            }
            $product->expected_time = Carbon::parse($product->expected_time)->format('d/m/Y');
            $product->delivery_expected_time = Carbon::parse($product->delivery_expected_time)->format('d/m/Y');
            $product->expected_port = Carbon::parse($product->expected_port)->format('d/m/Y');
            foreach($product->details as $detail) {
                if ($detail->type == 1) {
                    $detail->customer_code = $detail->customer->code;
                    $detail->date_needed = $detail->detail->date_needed;
                    $detail->request_note = $detail->detail->note;
                }
            }
        }
        $order_notifications = [];
        foreach ($result->notifications as $notification) {
            $order_notifications[] = $notification->notification;
        }
        $result->order_notifications = $order_notifications;
        return $result;
    }

    public static function getDataForEdit($id) {
        $result = self::where('id', $id)
            ->with([
                'employee_create' => withInfo(),
                'approver' => withInfo(),
                'products' => function($q) {
                    $q->with([
                        'details' =>function($q1) {
                            $q1->select(['*', 'adjusted_qty as order_qty'])
                            ->with([
                                'order_request' => function($q) {
                                    $q->select(['id', 'code', 'created_by'])
                                        ->with([
                                            'employee_create' => withInfo(true),
                                        ]);
                                },
                                'customer',
                                'detail'
                            ]);
                        },
                        'product' => function($q1) {
                            $q1->select(['id', 'min_buy_qty', 'manufacture_id', 'origin_id', 'name', 'code'])
                                ->with([
                                    'manufacture', 'origin'
                                ]);
                        }
                    ])
                    ->leftJoin('product_units as pu', function($join) {
                        $join->on('pu.product_id', '=', 'order_summary_product2.product_id')
                            ->on('pu.unit_id', '=', 'order_summary_product2.unit_id');
                    })
                    ->select(['order_summary_product2.*', 'pu.unit_coefficient', 'order_summary_product2.id as order_summary_product2_id', 'order_summary_product2.code as product_code']);
                },
                'brand' => function($q) {
                    $q->select(['id', 'name']);
                },
                'manufacture' => function($q) {
                    $q->select(['id', 'name']);
                },
                'notification' => function($q) {
                    $q ->with([
                        'brand' => function($q1) {
                            $q1->select(['id', 'name']);
                        },
                        'employee_create' => withInfo()
                    ]);
                },
                'notifications' => function ($q) {
                    $q->with([
                        'notification' => function ($q) {
                            $q->with([
                                'brand' => function($q1) {
                                    $q1->select(['id', 'name']);
                                },
                                'employee_create' => withInfo()
                            ]);
                        }
                    ]);
                }
            ])
            ->first();
            $order_notifications = [];
            foreach ($result->notifications as $notification) {
                $requests = OrderRequest2::where('order_notification2_id', $notification->notification->id)->where('status', 1)->pluck('id')->toArray();
                $data = OrderRequestProduct2::from('order_request_product2 as p')
                    ->whereIn('p.parent_id', $requests)
                    ->with([
                        'order_request' => function($q) {
                            $q->select(['id', 'code', 'created_by'])
                                ->with([
                                    'employee_create' => withInfo(true)
                                ]);
                        },
                        'customers' => function ($q) {
                            $q->with(['customer'])->where('status', 1);
                        },
                        'product' => function($q) {
                            $q->select(['id', 'english_name', 'min_buy_qty', 'manufacture_id', 'origin_id', 'name', 'code'])
                                ->with([
                                    'manufacture', 'origin'
                                ]);
                        },
                        'unit' => function($q) {
                            $q->select(['id', 'english_name']);
                        },
                    ])
                    ->leftJoin('product_units as pu', function($join) {
                        $join->on('pu.product_id', '=', 'p.product_id')
                            ->on('pu.unit_id', '=', 'p.unit_id');
                    })
                    ->select(['p.*', 'pu.unit_coefficient'])
                    ->get();
                foreach ($data as $item) {
                    foreach ($item->customers as $customer) {
                        $customer->request_note = $customer->note;
                        $customer->note = '';
                    }
                }
                $notification->notification->data = $data;
                $order_notifications[] = $notification->notification;
            }
            $result->order_notifications = $order_notifications;
        return $result;
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create'=> withInfo(),
            'approver'=> withInfo(),
            'brand' => function($q) {
                $q->select(['id', 'name']);
            },
            'notification' => function($q) {
                $q->with([
                    'manufacture' => function($q) {
                        $q->select(['id', 'name']);
                    }
                ]);
            }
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

        if ($request->type == 'all') {
            if (Auth::user()->can('Xem Đơn hỏi hàng - PO nhập khẩu theo tổng công ty')) {
            } else if (Auth::user()->can('Xem Đơn hỏi hàng - PO nhập khẩu theo công ty')) {
                $result->where('company_id', Auth::user()->info->company_id);
            } else if (Auth::user()->can('Xem Đơn hỏi hàng - PO nhập khẩu theo phòng ban')) {
                $result->whereIn('department_id', $departments);
            } else {
                $result = $result->where(function ($sql) use ($ids) {
                    $sql->whereIn('id', $ids)->orWhere('created_by', Auth::user()->id);
                });
            }
            $result->where(function ($qu) {
                $qu->where('status', '!=', self::DANG_TAO)->orWhere(function ($q) {
                    $q->where('created_by', auth()->user()->id)->where('status', self::DANG_TAO);
                });
            });
        } else if ($request->type == 'for-approve') {
            if (Auth::user()->can('Duyệt đơn hỏi hàng - PO nhập khẩu')) {
                $result = $result->where(function ($q) {
                    $q->where('status', '=', 5)->where('company_id', Auth::user()->info->company_id);
                });
            }
        }  else {
            $result = $result->where(function ($sql) use ($ids) {
                $sql->whereIn('id', $ids)->orWhere('created_by', Auth::user()->id);
            });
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

        if (!empty($request->department)) {
            $result = $result->whereIn('created_by', Department::getMembers($request->department));
        }

        if (!empty($request->company)) {
            $result = $result->whereIn('created_by', Company::getMembers($request->company));
        }

        if (!empty($request->brand)) {
            $result = $result->where('brand_id', $request->brand);
        }

        if (!empty($request->manufacture)) {
            $notification_ids = OrderNotification2::where('manufacture_id', $request->manufacture)->pluck('id')->toArray();
            $result = $result->whereIn('order_notification2_id', $notification_ids);
        }

        if (!empty($request->approver)) {
            $result = $result->where('approver_id', $request->approver);
        }

        if (!empty($request->first_approver)) {
            $result = $result->where('first_approver_id', $request->first_approver);
        }

        if (!empty($request->product)) {
            $ids = OrderSummaryProduct2::where('product_name', 'like', '%'.$request->product.'%')
                ->orWhere('code', 'like', '%'.$request->product.'%')
                ->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->startDate)) {
            $result = $result->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $result = $result->where('created_at', '<=', addDay($request->endDate));
        }

        if (!empty($request->requester)) {
            $notification_ids = OrderRequest2::where('created_by', $request->requester)->pluck('order_notification2_id')->toArray();
            $result = $result->whereIn('order_notification2_id', $notification_ids);
        }

        if (!empty($request->request_code)) {
            $notification_ids = OrderRequest2::where('code', 'like', '%'.$request->request_code.'%')->pluck('order_notification2_id')->toArray();
            $result = $result->whereIn('order_notification2_id', $notification_ids);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public function printQuotation($supplier_id, $contact_id, $lang, $export_type) {
        $supplier = Supplier::findOrFail($supplier_id);
        if (!empty($contact_id)) $contact = SupplierContact::findOrFail($contact_id);
        else $contact = null;
        $result = [];
        $result['SO_DON_HANG'] = $this->code;
        $result['HEADER'] = $this->employee_create->info->company->header;
        $result['LIEN_HE'] = $supplier->type == Supplier::CA_NHAN ? $supplier->fullname : ($contact ? $contact->fullname : $supplier->fullname);
        $result['TEN_NCC'] = $supplier->fullname;
        $result['DIA_CHI_NCC'] = $supplier->address_text;
        $result['DIEN_THOAI_NCC'] = $supplier->mobile;
        $result['MST_NCC'] = $supplier->tax_code;
        $result['STK_NCC'] = $supplier->account_number;
        $result['TEN_TK_NCC'] = $supplier->account_name;
        $result['NGAN_HANG_NCC'] = $supplier->bank_name;
        $result['MST_CONG_TY'] = $this->employee_create->info->company->tax_code;
        $result['NGAY'] = $this->received_time ? Carbon::parse($this->received_time)->format('d/m/Y') : '';
        $result['DIEN_THOAI_CONG_TY'] = $this->employee_create->info->company->phone;
        if ($lang == 'vi') {
            $result['HANG_HOA'] = $this->quotationProductTable($export_type);
            $result['TEN_CONG_TY'] = $this->employee_create->info->company->name;
            $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
        } else if($lang == 'en') {
            $result['HANG_HOA'] = $this->englishQuotationProductTable($export_type);
            $result['TEN_CONG_TY'] = $this->employee_create->info->company->english_name;
            $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->english_address;
        } else {
            $result['HANG_HOA'] = $this->bilingualProductTable($export_type);
            $result['TEN_CONG_TY'] = $this->employee_create->info->company->name .' ('. $this->employee_create->info->company->english_name .')';
            $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address . ' ('.$this->employee_create->info->company->english_address.')';
        }
        $result['DS_HANG'] = $this->products->filter(function ($product) {
                                return $product->total_qty > 0;
                            })->values();
        $result['HANG_HOA_JX'] = $this->productTableJx();
        $result['HANG_HOA_CATEX'] = $this->productTableCatex();

        return $result;
    }

    public function quotationProductTable($export_type) {
        $data = '';

        $products = $this->products->filter(function ($product) {
            return $product->total_qty > 0;
        })->values();

        foreach ($products as $index => $product) {
            if ($product->total_qty > 0) {
                $data = $data.'<tr>';
                $data = $data.'<td style="text-align: center">'.($index + 1).'</td>';
                $data = $data.'<td>'.$product->product->name.'</td>';
                $data = $data.'<td style="vertical-align: top">'.$product->model_name.'</td>';
                $data = $data.'<td style="vertical-align: top">'.$product->all_barcodes.'</td>';
                $data = $data.'<td style="vertical-align: top">'.formatCurrency($product->total_qty_except_move)." ".($product->unit->name).'</td>';
                $data = $data.'<td style="vertical-align: top">'.$product->product->brand->name.'</td>';
                $data = $data.'<td style="vertical-align: top">'.$product->product->manufacture->name.'</td>';
                if ($export_type == self::IN_NOI_BO) {
                    // $product_addition = $product->details->reduce(function($acc, $cur) {
                    //     if ($cur->type == 2) {
                    //         return $acc + $cur->adjust_qty;
                    //     } else {
                    //         return $acc;
                    //     }
                    // }, 0);
                    $data = $data.'<td style="vertical-align: top">'.join('<br>', $product->customers_except_move). '<br>'.'SL đặt bổ sung:'. number_format($product->addition).'</td>';

                }
                $data = $data.'</tr>';
            }
        }
        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Hàng hóa</b></td>
                    <td style="text-align: center"><b>Model</b></td>
                    <td style="text-align: center"><b>Code đặt hàng</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                    <td style="text-align: center"><b>Thương hiệu</b></td>
                    <td style="text-align: center"><b>Hãng sản xuất</b></td>'
                    .($export_type == self::IN_NOI_BO ? '<td style="text-align: center"><b>Chi tiết</b></td>' : '').
                '</tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';
        return $result;
    }

    public function productTableJx() {
        $data = '';
        $products = $this->products->filter(function ($product) {
            return $product->total_qty > 0;
        })->values();
        $total = 0;
        $qty_total = 0;

        $rowspan = count($products);

        foreach ($products as $index => $product) {
            if ($product->total_qty > 0) {
                $data = $data.'<tr>';
                $data = $data.'<td style="text-align: center">'.($index + 1).'</td>';
                $data = $data.'<td>'.$product->product->name.'</td>';
                $data = $data.'<td style="vertical-align: top">'.$product->all_barcodes.'</td>';
                $data = $data.'<td style="text-align: center; vertical-align: top">'.($product->unit->name).'</td>';
                $data = $data.'<td style="text-align: center; vertical-align: top">'.formatCurrency($product->total_qty_except_move).'</td>';
                $data = $data.'<td style="text-align: right; vertical-align: top">'.formatCurrency($product->price).'</td>';
                $data = $data.'<td style="text-align: right; vertical-align: top">'.formatCurrency($product->total_qty_except_move * $product->price).'</td>';
               
                $data = $data.'</tr>';
                $total += $product->total_qty * $product->price;
                $qty_total += $product->total_qty;
            }
        }
//        $vat_amount = $vat * $total / 100;
        $total_amount = $total;
        $summary = '<tr>
            <td colspan="4" style="text-align: center; font-weight: bold"><b>TOTAL/ TỔNG</b></td>
            <td style="text-align: center; font-weight: bold">'.formatCurrency($qty_total).'</td>
            <td></td>
            <td style="text-align: right; font-weight: bold">'.formatCurrency($total).'</td>

        </tr>

        <tr>
            <td colspan="4" style="text-align: center; font-weight: bold"><b>Tổng số tiền phải thanh toán (VAT)</b></td>
            <td></td>
            <td></td>
            <td style="text-align: right; font-weight: bold">'.formatCurrency($total_amount).'</td>

        </tr>';
        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>No</b><br><b><i>STT</i></b></td>
                    <td style="text-align: center"><b>PRODUCT NAME</b><br><b><i>Tên sản phẩm</i></b></td>
                    <td style="text-align: center"><b>PRODUCT CODE</b><br><b><i>Mã sản phẩm</i></b></td>
                    <td style="text-align: center"><b>PACKAGE</b><br><b><i>Cung cách đóng gói</i></b></td>
                    <td style="text-align: center"><b>QUANTITY</b><br><b><i>Số lượng</i></b></td>
                    <td style="text-align: center"><b>PRICE/CTN</b><br><b><i>Đơn giá(VNĐ)</i></b></td>
                    <td style="text-align: center"><b>TOTAL AMOUNT</b><br><b><i>thành tiền(VNĐ)</i></b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.$summary.
            '</tbody>
        </table>';

        return $result;
    }

    public function productTableCatex() {
        $data = '';
        $products = $this->products->filter(function ($product) {
            return $product->total_qty > 0;
        })->values();

        $total = 0;
        $qty_total = 0;
        $qty_base_total = 0;
        foreach ($products as $index => $product) {
            if ($product->total_qty > 0) {
                $unit_coefficient = Product::getUnitCoefficient($product->product_id, $product->unit_id);
                $data = $data.'<tr>';
                $data = $data.'<td style="text-align: center">'.($index + 1).'</td>';
                $data = $data.'<td>'.$product->product_name.'</td>';
                $data = $data.'<td style="text-align: center; vertical-align: top">'.$product->unit->name.'</td>';
                $data = $data.'<td style="vertical-align: top">'.$product->product->base_unit->name.'</td>';
                $data = $data.'<td style="text-align: center; vertical-align: top">'.formatCurrency($product->total_qty_except_move).'</td>';
                $data = $data.'<td style="text-align: center; vertical-align: top">'.formatCurrency($product->total_qty_except_move * $unit_coefficient).'</td>';
                $data = $data.'<td style="text-align: right; vertical-align: top">'.formatCurrency($product->price).'</td>';
                $data = $data.'<td style="text-align: right; vertical-align: top">'.formatCurrency($product->total_qty_except_move * $product->price).'</td>';
                $data = $data.'<td style="vertical-align: top;"></td>';
                $data = $data.'<td style="vertical-align: top;"></td>';
                $data = $data.'<td>'.$product->code.'</td>';
                $data = $data.'</tr>';
                $total += $product->total_qty * $product->price;
                $qty_total += $product->total_qty;
                $qty_base_total += $product->total_qty * $unit_coefficient;
            }
        }
//        $vat_amount = $vat * $total / 100;
        $total_amount = $total ;
        $summary = '<tr>
            <td colspan="4" style="text-align: center"><b>TỔNG CỘNG (TOTAL)</b></td>
            <td style="text-align: center">'.formatCurrency($qty_total).'</td>
            <td style="text-align: center">'.formatCurrency($qty_base_total).'</td>
            <td></td>
            <td style="text-align: right">'.formatCurrency($total).'</td>
            <td></td>
            <td></td>
            <td></td>
        </tr>

        <tr>
            <td colspan="4" style="text-align: center"><b>Tổng số tiền phải thanh toán (VAT)</b></td>
            <td></td>
            <td></td>
            <td></td>
            <td style="text-align: right">'.formatCurrency($total_amount).'</td>
            <td></td>
            <td></td>
            <td></td>
        </tr>';
        $result = '<table style="width: 100%; font-size: 12px;">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>TÊN HÀNG HÓA</b></td>
                    <td style="text-align: center"><b>LOẠI BAO BÌ</b></td>
                    <td style="text-align: center"><b>ĐƠN VỊ TÍNH</b></td>
                    <td style="text-align: center" colspan=2><b>SỐ LƯỢNG</b></td>
                    <td style="text-align: center"><b>GIÁ BÁN</b></td>
                    <td style="text-align: center"><b>THÀNH TIỀN</b></td>
                    <td style="text-align: center" colspan=2><b>KHUYẾN MẠI THƯỜNG <br>Free oil</b></td>
                    <td style="text-align: center"><b>Code Sp</b></td>
                </tr>
                <tr>
                    <td style="text-align: center"><b></b></td>
                    <td style="text-align: center"><b>COMMODITY</b></td>
                    <td style="text-align: center"><b>PACKAGING</b></td>
                    <td style="text-align: center"><b>UOM</b></td>
                    <td style="text-align: center"><b>QTY/pack</b></td>
                    <td style="text-align: center"><b>QTY/Litre or KG</b></td>
                    <td style="text-align: center"><b>SELLING PRICE</b></td>
                    <td style="text-align: center"><b>AMOUNT</b></td>
                    <td style="text-align: center"><b>Lít Litre</b></td>
                    <td style="text-align: center"><b>Thùng Carton</b></td>
                    <td style="text-align: center"><b>(SAP)</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.$summary.
            '</tbody>
        </table>';
        return $result;
    }

    public function englishQuotationProductTable($export_type) {
        $data = '';
        $products = $this->products->filter(function ($product) {
            return $product->total_qty > 0;
        })->values();

        foreach ($products as $index => $product) {
            if ($product->total_qty > 0) {
                $data = $data.'<tr>';
                $data = $data.'<td style="text-align: center">'.($index + 1).'</td>';
                $data = $data.'<td>'.$product->product->english_name.'</td>';
                $data = $data.'<td style="vertical-align: top">'.$product->model_name.'</td>';
                $data = $data.'<td style="vertical-align: top">'.$product->all_barcodes.'</td>';
                $data = $data.'<td style="vertical-align: top">'.formatCurrency($product->total_qty_except_move).'</td>';
                $data = $data.'<td style="vertical-align: top">'.$product->unit->english_name.'</td>';
                $data = $data.'<td style="vertical-align: top">'.$product->product->brand->name.'</td>';
                $data = $data.'<td style="vertical-align: top">'.$product->product->manufacture->name.'</td>';
                if ($export_type == self::IN_NOI_BO) {
                    // $product_addition = $product->details->reduce(function($acc, $cur) {
                    //     if ($cur->type == 2) {
                    //         return $acc + $cur->adjust_qty;
                    //     } else {
                    //         return $acc;
                    //     }
                    // }, 0);
                    $data = $data.'<td style="vertical-align: top">'.join('<br>', $product->customers_except_move). '<br>'.'Quantity additional:'. number_format($product->addition).'</td>';
                }
                $data = $data.'</tr>';
            }
        }
        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>No</b></td>
                    <td style="text-align: center"><b>Description</b></td>
                    <td style="text-align: center"><b>Model</b></td>
                    <td style="text-align: center"><b>Order Code</b></td>
                    <td style="text-align: center"><b>Q.ty</b></td>
                    <td style="text-align: center"><b>Unit</b></td>
                    <td style="text-align: center"><b>Brand</b></td>
                    <td style="text-align: center"><b>Manufacturer</b></td>'
                    .($export_type == self::IN_NOI_BO ? '<td style="text-align: center"><b>Details</b></td>' : '').
                '</tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';
        return $result;
    }

    /**
     * @param $export_type
     * @return string
     * in song ngữ
     */
    public function bilingualProductTable($export_type) {
        $data = '';
        $products = $this->products->filter(function ($product) {
            return $product->total_qty > 0;
        })->values();

        foreach ($products as $index => $product) {
            if ($product->total_qty > 0) {
                $productName = $product->product->name. '<br/>'. '('.$product->product->english_name.')';
                $unitName = $product->unit->name. '<br/>'. '('.$product->unit->english_name.')';

                $data = $data.'<tr>';
                $data = $data.'<td style="text-align: center">'.($index + 1).'</td>';
                $data = $data.'<td>'.$productName.'</td>';
                $data = $data.'<td style="vertical-align: top">'.$product->model_name.'</td>';
                $data = $data.'<td style="vertical-align: top">'.$product->all_barcodes.'</td>';
                $data = $data.'<td style="vertical-align: top">'.formatCurrency($product->total_qty_except_move).'</td>';
                $data = $data.'<td style="vertical-align: top">'.$unitName.'</td>';
                $data = $data.'<td style="vertical-align: top">'.$product->product->brand->name.'</td>';
                $data = $data.'<td style="vertical-align: top">'.$product->product->manufacture->name.'</td>';
                if ($export_type == self::IN_NOI_BO) {
                    // $product_addition = $product->details->reduce(function($acc, $cur) {
                    //     if ($cur->type == 2) {
                    //         return $acc + $cur->adjust_qty;
                    //     } else {
                    //         return $acc;
                    //     }
                    // }, 0);
                    $data = $data.'<td style="vertical-align: top">'.join('<br>', $product->customers_except_move). '<br>'.'SL đặt bổ sung (Quantity additional):'. number_format($product->addition).'</td>';

                }
                $data = $data.'</tr>';
            }
        }
        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT (No)</b></td>
                    <td style="text-align: center"><b>Hàng hóa (Description)</b></td>
                    <td style="text-align: center"><b>Model (Model)</b></td>
                    <td style="text-align: center"><b>Code đặt hàng (Order Code)</b></td>
                    <td style="text-align: center"><b>SL (Q.ty)</b></td>
                    <td style="text-align: center"><b>Đơn vị (Unit)</b></td>
                    <td style="text-align: center"><b>Thương hiệu (Brand)</b></td>
                    <td style="text-align: center"><b>Hãng sản xuất (Manufacturer)</b></td>'
            .($export_type == self::IN_NOI_BO ? '<td style="text-align: center"><b>Chi tiết (Details)</b></td>' : '').
            '</tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';
        return $result;
    }

    public function validateLanguage($lang) {
        if (!$lang) return false;
        if ($lang == 'vi') return true;
        foreach($this->products as $p) {
            if (!$p->product->english_name || !$p->unit->english_name) return false;
        }
        return true;
    }

    public function generateCode() {
        $base_code = "PO_".$this->brand->code."_".date("my");
        $index = 1;
        $count = self::where('base_code', $base_code)->max('count');
        if ($count) $index = $count + 1;
        $this->code = $base_code.".".generateCode(2, $index);
        $this->base_code = $base_code;
        $this->count = $index;
        $this->save();
    }

    public function syncProducts($products) {
        $data = [
            'result' => true,
            'reduced_requests' => []
        ];
        OrderSummaryProductCustomerDetail2::where('summary_id', $this->id)->delete();
        // OrderSummaryProductDetail2::where('summary_id', $this->id)->delete();
        OrderSummaryProduct2::where('parent_id', $this->id)->delete();
        foreach($products as $p) {
            $root_product = Product::find($p['product_id']);
            $unit = Unit::find($p['unit_id']);
            $product = new OrderSummaryProduct2();
            $product->product_id = $p['product_id'];
            $product->product_name = $root_product->english_name;
            $product->model_id = $p['model_id'];
            $product->model_name = $p['model_name'];
            $product->all_barcodes = $p['all_barcodes'];
            $product->unit_id = $p['unit_id'];
            $product->unit_name = $unit->english_name;
            $product->code = $p['code'];
            $product->price = Product::getPriceByUnitAndType($p['product_id'], $p['unit_id'], 1)->price;
            $product->parent_id = $this->id;
            $product->qty = $p['qty'];
            $product->adjusted_qty = $p['adjusted_qty'];
            $product->addition = $p['addition'];
            $product->order_company_qty = $p['order_company_qty'];
            $product->total_qty = $p['total_qty'];
            // $product->listed_price = $p['listed_price'];
            $product->save();
            if (isset($p['details'])) {
                foreach($p['details'] as $c) {
                    $customer_detail = new OrderSummaryProductCustomerDetail2();
                    $customer_detail->parent_id = $product->id;
                    $customer_detail->summary_id = $this->id;
                    $customer_detail->detail_id = $c['detail_id'] ?? null;
                    $customer_detail->order_request2_id = $c['order_request2_id'];
                    if (isset($c['detail_id'])) {
                        $req_customer = OrderRequestProductDetail2::query()->where('id', $c['detail_id'])->first();
                        $customer_detail->customer_name = $req_customer->customer_name ?? null;
                        $customer_detail->customer_id = $req_customer->customer_id ?? null;
                    }
                    $customer_detail->qty = $c['qty'];
                    $customer_detail->adjusted_qty = $c['adjusted_qty'];
                    $customer_detail->note = isset($c['note']) ? $c['note'] : null;
                    $customer_detail->comment = isset($c['comment']) ? $c['comment'] : null;
                    $customer_detail->type = isset($c['type']) ? $c['type'] : 1;
                    $customer_detail->save();

                    if ($c['adjusted_qty'] != $c['qty']) array_push($data['reduced_requests'], $c['order_request2_id']);

                    $req_product = OrderRequestProduct2::where('parent_id', $c['order_request2_id'])
                    ->where('product_id', $p['product_id'])
                    ->first();

                    if ($req_product->root_order_request_product_id) {
                        $root_product = RootOrderRequestProduct::query()->where('id', $req_product->root_order_request_product_id)->firstOrFail();
                        $root_product->status = RootOrderRequestProduct::CHO_DUYET_TONG_HOP_DON_HANG;
                        $root_product->save();
                    }

                    if ($customer_detail->type == 1) {
                        $req_product->adjusted_qty += $customer_detail->adjusted_qty;
                        $req_product->save();

                        $root_product->adjusted_qty += $customer_detail->adjusted_qty;
                        $root_product->save();

                        if ($customer_detail->adjusted_qty == 0) {
                            $req_customer->status = 0;
                            $req_customer->save();
                        } else {
                            $req_customer->status = 1;
                            $req_customer->save();
                        }

                        $req_customer->adjusted_qty = $customer_detail->adjusted_qty;
                        $req_customer->save();

                        if ($req_customer->root_order_request_product_detail_id) {
                            $root_detail = RootOrderRequestProductDetail::query()->where('id', $req_customer->root_order_request_product_detail_id)->firstOrFail();
                            if ($root_detail) {
                                $root_detail->adjusted_qty = $req_customer->adjusted_qty;
                                $root_detail->save();
                            }
                        }
                    } else {
                        if ($customer_detail->adjusted_qty == 0) {
                            $req_product->status = 0;
                            $req_product->save();
                        } else {
                            $req_product->status = 1;
                            $req_product->save();
                        }
                    }
                }
            }
        }
        return $data;
    }

    public function syncOrderNotifications($order_notifications) {
        $order_notification_olds = OrderSummaryNotification2::query()->where('order_summary2_id', $this->id)->pluck('order_notification2_id');
        OrderSummaryNotification2::query()->where('order_summary2_id', $this->id)->delete();

        foreach($order_notification_olds as $order_notification_old) {
            if (!in_array($order_notification_old, $order_notifications)) {
                $old = OrderNotification2::query()->find($order_notification_old);
                $old->status = 2;
                $old->save();
            }
        }

        foreach ($order_notifications as $order_notification_id) {
            $order_notification2 = OrderNotification2::query()->find($order_notification_id);
            $order_notification2->status = 1;
            $order_notification2->save();

            $orderSummaryNotify = new OrderSummaryNotification2();
            $orderSummaryNotify->order_summary2_id = $this->id;
            $orderSummaryNotify->order_notification2_id = $order_notification_id;
            $orderSummaryNotify->save();
        }
    }

    public function canView() {
        if (Auth::user()->hasRole('Super Admin')) return true;
        if ($this->canEdit()) return true;
        if ($this->canApprove()) return true;
        if ($this->canCreatePI()) return true;
        if ($this->canCancel()) return true;
        if ($this->canCancelApprove()) return true;
        if (Auth::user()->can('Xem Đơn hỏi hàng - PO nhập khẩu theo tổng công ty')) return true;
        if (Auth::user()->can('Xem Đơn hỏi hàng - PO nhập khẩu theo công ty')) return true;
        $ids = self::query()->where('status', '!=', 0)->where(function($q) {
            $q->whereIn('created_by', Auth::user()->department_members)
                ->orWhereIn('approver_id', Auth::user()->department_members);
        })->where(function ($q) {
            $q->where('status', '!=', 3)->orWhere(function ($q1) {
                $q1->where('status', 3)->where('created_by', auth()->user()->id);
            });
        })->pluck('id')->toArray();

        if (Auth::user()->can('Xem Đơn hỏi hàng - PO nhập khẩu theo phòng ban') && in_array($this->id, $ids)) return true;
        if ($this->created_by == Auth::user()->id) return true;
        return false;
    }

    public function canEdit() {
        $assign_history = AssignHistory::where([
            'company_id'=>$this->employee_create->info->company_id,
            'brand_id'=>$this->brand_id,
            'manufactures_id'=>$this->manufacture_id
            ])->whereNull('employee_date_to')->orderBy('created_at', 'desc')->first();
        if ($assign_history) {
            if (Auth::user()->id == $assign_history->buy_employee_id && $this->status == 3) return true;
        }
        return false;
    }

    public function canApprove() {
        return $this->status == 5 && Auth::user()->can('Duyệt đơn hỏi hàng - PO nhập khẩu');
    }

    public function canCancelApprove() {
        return $this->status == 2 && $this->approver_id == auth()->user()->id && Auth::user()->can('Duyệt đơn hỏi hàng - PO nhập khẩu');
    }

    public function canCreatePI() {
        $assign_history = AssignHistory::where([
            'company_id'=>$this->employee_create->info->company_id,
            'brand_id'=>$this->brand_id,
            'manufactures_id'=>$this->manufacture_id
            ])->whereNull('employee_date_to')->orderBy('created_at', 'desc')->first();
        if ($assign_history) {
            if (Auth::user()->id == $assign_history->buy_employee_id && $this->status == 2) return true;
        }
        if (auth()->user()->hasRole('Super Admin') && $this->status == 2) return true;
        return false;
    }

    public function canCancel() {
        if ($this->status == 2 && $this->created_by == auth()->user()->id) return true;
        return false;
    }

    public function canPrintQuotation() {
        if ($this->canView() && $this->status != self::DA_HUY) return true;
        return false;
    }

    public static function getBySupplier($supplier_id, $mode = 'all', $action = 'create') {
        $result = self::where('supplier_id', $supplier_id)->where('status', 1);
        if ($mode == 'contract') {

        }
        $result = $result->with([
            'products' => function($q) use ($action) {
                $select = ['order_summary_product2.*', DB::raw('0 as qty'), 'pu.unit_coefficient'];
                if ($action == 'edit') array_push($select, DB::raw('0 as new_qty'));
                $q->with([
                    'details' =>function($q1) use ($action) {
                        $q1->with([
                            'order_request' => function($q) {
                                $q->select(['id', 'code', 'created_by'])
                                    ->with([
                                        'employee_create' => withInfo(true),
                                    ]);
                            },
                            'customers' => function($q) use ($action) {
                                $select = ['*', DB::raw('0 as qty')];
                                if ($action == 'edit') array_push($select, DB::raw('0 as new_qty'));
                                $q->with([
                                    'detail'
                                ])->select($select);
                            }
                        ])
						->where('adjusted_qty', '>', 0);
                    },
                    'product' => function($q1) {
                        $q1->select(['id', 'name', 'min_buy_qty', 'barcode_id'])
                            ->with([
                                'order_code' => function($q) {
                                    $q->select(['id', 'name']);
                                }
                            ]);
                    }
                ])
                ->leftJoin('product_units as pu', function($join) {
                    $join->on('pu.product_id', '=', 'order_summary_product2.product_id')
                        ->on('pu.unit_id', '=', 'order_summary_product2.unit_id');
                })
				->where('total_qty', '>', 0)
                ->select($select);
            },
            'costs' => function($q) {
                $q->select(['id', 'order_summary2_id']);
            }
        ])->orderBy('approved_time', 'DESC');
        return $result;
    }

    public function syncCosts($costs) {
        if ($costs) {
            $exists = array_filter(array_map("getId", $costs));
            OrderSummaryCost::where('order_summary2_id', '=', $this->id)
                ->whereNotIn('id', $exists)
                ->delete();
            foreach ($costs as $c) {
                $cost = null;
                if (isset($c['id'])) {
                    $cost = OrderSummaryCost::where('order_summary2_id', $this->id)
                        ->where('id', $c['id'])->first();
                }
                if (!$cost) {
                    $cost = new OrderSummaryCost();
                    $cost->order_summary2_id = $this->id;
                }
                $cost->cost_id = $c['cost_id'];
                $cost_obj = Cost::where('id', $c['cost_id'])->where('type', Cost::NCC_QUOC_TE)->firstOrFail();
                $cost->name = $cost_obj->name;
                $cost->root_value = $c['root_value'];
                $cost->value = $c['value'];
                $cost->discount_value = $c['discount_value'];
                $cost->release_date = $c['release_date'];
                if (isset($c['attachment'])) {
                    $file = $c['attachment'];
                    $s3Client = new CmcS3Helper();
                    $attach = $s3Client->putFile($file, 'order_summary_costs');
                    if ($attach) $cost->attachment = $attach;
                }
                $cost->save();
            }
        } else {
            OrderSummaryCost::where('order_summary2_id', '=', $this->id)->delete();
        }
    }

    public function syncPromotions($promotions) {
        OrderSummaryPromotion2::where('parent_id', '=', $this->id)->delete();
        if ($promotions) {
            foreach($promotions as $pro) {
                $product = Product::find($pro['product_id']);
                $unit = Unit::find($pro['unit_id']);
                $p = new OrderSummaryPromotion2();
                $p->parent_id = $this->id;
                $p->product_id = $product->id;
                $p->product_name = $product->english_name;
                $p->unit_id = $unit->id;
                $p->unit_name = $unit->english_name;
                $p->model_id = $product->model_id;
                $p->model_name = $product->model->name;
                $p->code = $product->code;
                $p->all_barcodes = $product->all_barcodes;
                $p->qty = $pro['qty'];
                $p->supplier_price = $pro['supplier_price'];
                $p->contract_qty = 0;
                $p->arrived_qty = 0;
                $p->save();
            }
        }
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
        OrderSummaryPayment::where('order_summary2_id', $this->id)->delete();
        foreach($payments as $index => $p) {
            $payment = new OrderSummaryPayment();
            $payment->index = $index + 1;
            $payment->order_summary2_id = $this->id;
            $payment->percent = $p['percent'];
            $payment->amount = $p['amount'];
            $payment->payment_method = $p['payment_method'];
			$payment->payment_time = setDefault($p, 'payment_time');
            $payment->note = setDefault($p, 'note');
            $payment->save();
        }
    }

	public function syncShippings($shippings) {
        OrderShipping::where('order_summary2_id', $this->id)->delete();
		if ($shippings) {
			foreach($shippings as $index => $e) {
				$item = new OrderShipping();
				$item->order_summary2_id = $this->id;
				$item->condition_id = $e['condition_id'];
				$item->address = $e['address'];
				$item->start_port_id = $e['start_port_id'];
				$item->end_port_id = $e['end_port_id'];
				$item->time = $e['time'];
				$item->method = $e['method'];
				$item->save();
			}
		}
    }
}
