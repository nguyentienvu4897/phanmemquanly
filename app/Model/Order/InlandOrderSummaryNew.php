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

class InlandOrderSummaryNew extends BaseModel
{
    public CONST IN_THUONG = 1;
    public CONST IN_NOI_BO = 2;

	public const DDH_DA_TAO_PI = 1;
	public const DA_DUYET = 2;
	public const DANG_TAO = 3;
	public const CHO_DUYET = 5;
	public const DA_HUY = 0;
	public const DDH_DANG_TAO_PI = 6;

    public const TYPE_FREE = 1;
    public const TYPE_FIRM = 2;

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
            'id' => self::DDH_DANG_TAO_PI,
            'name' => 'ĐDH đang tạo PI',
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
        return $this->hasMany(InlandOrderSummaryNewProduct::class, 'parent_id', 'id');
    }

    public function approver() {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

    public function first_approver() {
        return $this->belongsTo('App\Employee', 'first_approver_id', 'id');
    }

    public function notification() {
        return $this->belongsTo('App\Model\Order\InlandOrderNotificationNew', 'inland_order_notification_new_id', 'id');
    }

    public function notifications() {
        return $this->hasMany(InlandOrderSummaryNewNotification::class, 'inland_order_summary_new_id', 'id');
    }

    public function brand() {
        return $this->belongsTo('App\Model\Product\Brand', 'brand_id', 'id');
    }

    public function manufacture() {
        return $this->belongsTo(Manufacture::class, 'manufacture_id', 'id');
    }

    public function customers() {
        return $this->hasMany(InlandOrderSummaryNewCustomerDetail::class, 'summary_id', 'id');
    }

    public function supplier() {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
    }

    public function rule_inland_contract () {
        return $this->belongsTo(RuleInlandBuyContract::class, 'rule_contract_id', 'id');
    }

    public static function getDataForShow($id) {
        $result = self::where('id', $id)
            ->with([
                'employee_create' => withInfo(),
                'approver' => withInfo(),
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
                                'customer',
                                'detail'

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
                        $join->on('pu.product_id', '=', 'inland_order_summary_new_products.product_id')
                            ->on('pu.unit_id', '=', 'inland_order_summary_new_products.unit_id');
                    })
                    ->select(['inland_order_summary_new_products.*', 'pu.unit_coefficient']);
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
                'supplier',
                'rule_inland_contract.annexes'
            ])
            ->first();
        foreach ($result->products as $product) {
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
                            $q1->select(['*', 'adjusted_qty as order_qty'])->with([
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
                            $q1->select(['id', 'min_buy_qty', 'manufacture_id', 'origin_id', 'name', 'english_name', 'code', 'vat_percent'])
                                ->with([
                                    'manufacture', 'origin', 'units.unit', 'units.prices'
                                ]);
                        }
                    ])
                    ->leftJoin('product_units as pu', function($join) {
                        $join->on('pu.product_id', '=', 'inland_order_summary_new_products.product_id')
                            ->on('pu.unit_id', '=', 'inland_order_summary_new_products.unit_id');
                    })
                    ->select(['inland_order_summary_new_products.*', 'pu.unit_coefficient', 'inland_order_summary_new_products.id as inland_order_summary_new_product_id', 'inland_order_summary_new_products.code as product_code']);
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
                },
                'supplier',
                'rule_inland_contract.annexes'
            ])
            ->first();
            $order_notifications = [];
            foreach ($result->notifications as $notification) {
                $requests = InlandOrderRequestNew::where('inland_order_notification_new_id', $notification->notification->id)->where('status', 1)->pluck('id')->toArray();
                $data = InlandOrderRequestNewProduct::from('inland_order_request_new_products as p')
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
                            $q->select(['id', 'english_name', 'min_buy_qty', 'manufacture_id', 'origin_id'])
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

        if ($request->_type == 'all') {
            if (Auth::user()->can('Xem Đơn hỏi hàng - PO trong nước theo tổng công ty')) {
            } else if (Auth::user()->can('Xem Đơn hỏi hàng - PO trong nước theo công ty')) {
                $result = $result->where('company_id', Auth::user()->info->company_id);
            } else if (Auth::user()->can('Xem Đơn hỏi hàng - PO trong nước theo phòng ban')) {
                $result = $result->whereIn('department_id', $departments);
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
        } else if ($request->_type == 'for-approve') {
            if (Auth::user()->can('Duyệt đơn hỏi hàng - PO trong nước')) {
                $result = $result->where(function ($q) {
                    $q->where('status', '=', 5)->where('company_id', Auth::user()->info->company_id);
                });
            }
        } else {
            $result = $result->where(function ($sql) use ($ids) {
                $sql->whereIn('id', $ids)->orWhere('created_by', Auth::user()->id);
            });
        }

        if ($request->type == 'free' || $request->type == 1) {
            $result = $result->where('type', 1);
        }

        if ($request->type == 'firm' || $request->type == 2) {
            $result = $result->where('type', 2);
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
            $notification_ids = InlandOrderNotificationNew::where('manufacture_id', $request->manufacture)->pluck('id')->toArray();
            $result = $result->whereIn('inland_order_notification_new_id', $notification_ids);
        }

        if (!empty($request->approver)) {
            $result = $result->where('approver_id', $request->approver);
        }

        if (!empty($request->first_approver)) {
            $result = $result->where('first_approver_id', $request->first_approver);
        }

        if (!empty($request->product)) {
            $ids = InlandOrderSummaryNewProduct::where('product_name', 'like', '%'.$request->product.'%')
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
            $notification_ids = InlandOrderRequestNew::where('created_by', $request->requester)->pluck('inland_order_notification_new_id')->toArray();
            $result = $result->whereIn('inland_order_notification_new_id', $notification_ids);
        }

        if (!empty($request->request_code)) {
            $notification_ids = InlandOrderRequestNew::where('code', 'like', '%'.$request->request_code.'%')->pluck('inland_order_notification_new_id')->toArray();
            $result = $result->whereIn('inland_order_notification_new_id', $notification_ids);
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
        $result['FAX'] = $supplier->fax;
        $result['COMPANY_FAX'] = $this->employee_create->info->company->fax;
        $result['NGAY'] = $this->received_time ? Carbon::parse($this->received_time)->format('d/m/Y') : '';
        $result['DATE'] = $this->created_at ? Carbon::parse($this->created_at)->format('d/m/Y') : '';
        $result['DIA_DIEM_GIAO_HANG'] = $this->delivery_address;
        $result['NOTE'] = $this->note;
        $result['vat'] = 10;
        $result['DIEN_THOAI_CONG_TY'] = $this->employee_create->info->company->phone;
        if ($lang == 'vi') {
            $result['HANG_HOA'] = $this->quotationProductTable($export_type);
            $result['TEN_CONG_TY'] = $this->employee_create->info->company->name;
            $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
        } else {
            $result['HANG_HOA'] = $this->englishQuotationProductTable($export_type);
            $result['TEN_CONG_TY'] = $this->employee_create->info->company->english_name;
            $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->english_address;
        }
        $result['DS_HANG'] = $this->products;
        $result['HANG_HOA_JX'] = $this->productTableJx();
        $result['HANG_HOA_CATEX'] = $this->productTableCatex();

        return $result;
    }

    public function quotationProductTable($export_type) {
        $data = '';
        $products = $this->products;
        foreach ($products as $index => $product) {
            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center">'.($index + 1).'</td>';
            $data = $data.'<td>'.$product->product->name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->model_name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->all_barcodes.'</td>';
            $data = $data.'<td style="vertical-align: top">'.formatCurrency($product->total_qty_except_move)." ".($product->unit->name).'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->product->brand->name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->product->manufacture->name.'</td>';
            if ($export_type == self::IN_NOI_BO) {
//                $data = $data.'<td style="vertical-align: top">'.join('<br>', $product->customers_except_move). '<br>'.'SL đặt bổ sung:'. number_format($product->addition).'</td>';

            }
            $data = $data.'</tr>';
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
                    <td style="text-align: center"><b>Hãng sản xuất</b></td>'.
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
        $products = $this->products;
        $total = 0;
        $qty_total = 0;

        $rowspan = count($products);

//        $products = $this->mapProductPrice($products, $contract_id);

        foreach ($products as $index => $product) {
            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center">'.($index + 1).'</td>';
            $data = $data.'<td>'.$product->product->name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->all_barcodes.'</td>';
            $data = $data.'<td style="text-align: center; vertical-align: top">'.($product->unit->name).'</td>';
            $data = $data.'<td style="text-align: center; vertical-align: top">'.formatCurrency($product->total_qty_except_move).'</td>';
            $data = $data.'<td style="text-align: right; vertical-align: top">'.formatCurrency($product->price).'</td>';
            $data = $data.'<td style="text-align: right; vertical-align: top">'.formatCurrency($product->total_qty_except_move * $product->price).'</td>';
            if($index == 0) {
            }
            $data = $data.'</tr>';
            $total += $product->total_qty * $product->price;
            $qty_total += $product->total_qty;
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
            <td colspan="4" style="text-align: center; font-weight: bold"><b>VAT (10%)</b></td>
            <td></td>
            <td></td>
            <td style="text-align: right; font-weight: bold">'.formatCurrency($total_amount * 0.1).'</td>

        </tr>
        <tr>
            <td colspan="4" style="text-align: center; font-weight: bold"><b>Tổng số tiền phải thanh toán (VAT)</b></td>
            <td></td>
            <td></td>
            <td style="text-align: right; font-weight: bold">'.formatCurrency($total_amount + $total_amount * 0.1).'</td>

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
        $products = $this->products;

//        $products = $this->mapProductPrice($products, $contract_id);

        $total = 0;
        $qty_total = 0;
        $qty_base_total = 0;
        foreach ($products as $index => $product) {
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
        $result = '<table style="width: 100%">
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
        $products = $this->products;
        foreach ($products as $index => $product) {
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
//                $data = $data.'<td style="vertical-align: top">'.join('<br>', $product->customers_except_move). '<br>'.'Quantity additional:'. number_format($product->addition).'</td>';
            }
            $data = $data.'</tr>';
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
                    <td style="text-align: center"><b>Manufacturer</b></td>'.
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
        InlandOrderSummaryNewCustomerDetail::where('summary_id', $this->id)->delete();
        // InlandOrderSummaryNewProductDetail::where('summary_id', $this->id)->delete();
        InlandOrderSummaryNewProduct::where('parent_id', $this->id)->delete();
        foreach($products as $p) {
            $root_product = Product::find($p['product_id']);
            $unit = Unit::find($p['unit_id']);
            $product = new InlandOrderSummaryNewProduct();
            $product->product_id = $p['product_id'];
            $product->product_name = $root_product->name;
            $product->model_id = $p['model_id'];
            $product->model_name = $p['model_name'];
            $product->all_barcodes = $p['all_barcodes'];
            $product->unit_id = $p['unit_id'];
            $product->unit_name = $unit->name;
            $product->code = $p['code'];
            $product->price = $p['price'] ?? 0;
            $product->parent_id = $this->id;
            $product->qty = $p['qty'];
            $product->adjusted_qty = $p['adjusted_qty'];
            $product->addition = $p['addition'];
            $product->order_company_qty = $p['order_company_qty'];
            $product->total_qty = $p['total_qty'];
            $product->save();

            if (isset($p['details'])) {
                foreach($p['details'] as $c) {
                    $customer_detail = new InlandOrderSummaryNewCustomerDetail();
                    $customer_detail->parent_id = $product->id;
                    $customer_detail->summary_id = $this->id;
                    $customer_detail->detail_id = $c['detail_id'] ?? null;
                    $customer_detail->inland_order_request_new_id = $c['inland_order_request_new_id'];
                    if (isset($c['detail_id'])) {
                        $req_customer = InlandOrderRequestNewProductDetail::query()->where('id', $c['detail_id'])->first();
                        $customer_detail->customer_name = $req_customer->customer_name ?? null;
                        $customer_detail->customer_id = $req_customer->customer_id ?? null;
                    }
                    $customer_detail->qty = $c['qty'];
                    $customer_detail->adjusted_qty = $c['adjusted_qty'];
                    $customer_detail->note = isset($c['note']) ? $c['note'] : null;
                    $customer_detail->comment = isset($c['comment']) ? $c['comment'] : null;
                    $customer_detail->type = isset($c['type']) ? $c['type'] : 1;
                    $customer_detail->save();

                    if ($c['adjusted_qty'] != $c['qty']) array_push($data['reduced_requests'], $c['inland_order_request_new_id']);

                    $req_product = InlandOrderRequestNewProduct::where('parent_id', $c['inland_order_request_new_id'])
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
        $order_notification_olds = InlandOrderSummaryNewNotification::query()->where('inland_order_summary_new_id', $this->id)->pluck('inland_order_notification_new_id');
        InlandOrderSummaryNewNotification::query()->where('inland_order_summary_new_id', $this->id)->delete();

        foreach($order_notification_olds as $order_notification_old) {
            if (!in_array($order_notification_old, $order_notifications)) {
                $old = InlandOrderNotificationNew::query()->find($order_notification_old);
                $old->status = 2;
                $old->save();
                $requests = InlandOrderRequestNew::where('inland_order_notification_new_id', $order_notification_old)->where('status', 1)->pluck('id')->toArray();
                InlandOrderRequestNewProductDetail::query()->whereIn('inland_order_request_new_id', $requests)->where('status', 1)->update([
                    'can_cancel' => 1
                ]);
            }
        }

        foreach ($order_notifications as $order_notification_id) {
            $order_notification2 = InlandOrderNotificationNew::query()->find($order_notification_id);
            $order_notification2->status = 1;
            $order_notification2->save();

            $orderSummaryNotify = new InlandOrderSummaryNewNotification();
            $orderSummaryNotify->inland_order_summary_new_id = $this->id;
            $orderSummaryNotify->inland_order_notification_new_id = $order_notification_id;
            $orderSummaryNotify->save();
        }
    }

    public function canView() {
        if (Auth::user()->hasRole('Super Admin')) return true;
        if ($this->canEdit()) return true;
        if ($this->canApprove()) return true;
        if ($this->canCreatePI()) return true;
        if ($this->canCancel()) return true;
        if (Auth::user()->can('Xem Đơn hỏi hàng - PO trong nước theo tổng công ty')) return true;
        if (Auth::user()->can('Xem Đơn hỏi hàng - PO trong nước theo công ty')) return true;
        $ids = self::query()->where('status', '!=', 0)->where(function($q) {
            $q->whereIn('created_by', Auth::user()->department_members)
                ->orWhereIn('approver_id', Auth::user()->department_members);
        })->where(function ($q) {
            $q->where('status', '!=', 3)->orWhere(function ($q1) {
                $q1->where('status', 3)->where('created_by', auth()->user()->id);
            });
        })->pluck('id')->toArray();

        if (Auth::user()->can('Xem Đơn hỏi hàng - PO trong nước theo phòng ban') && in_array($this->id, $ids)) return true;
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
        return $this->status == 5 && Auth::user()->can('Duyệt đơn hỏi hàng - PO trong nước');
    }

    public function canCancelApprove() {
        return $this->status == 2 && $this->approver_id == auth()->user()->id && Auth::user()->can('Duyệt đơn hỏi hàng - PO trong nước');
    }

    public function canCreatePI() {
        $assign_history = AssignHistory::where([
            'company_id'=>$this->employee_create->info->company_id,
            'brand_id'=>$this->brand_id,
            'manufactures_id'=>$this->manufacture_id
            ])->whereNull('employee_date_to')->orderBy('created_at', 'desc')->first();
        if ($assign_history) {
            if ((Auth::user()->id == $assign_history->buy_employee_id || auth()->user()->hasRole('Super Admin')) && $this->status == 2) return true;
        }
        return false;
    }

    public function canCancel() {
        if ($this->status == 3 || $this->status == 0) return false;
        return $this->can_cancel == 1 && $this->created_by == auth()->user()->id;
    }

    public function canUpdatePromotion() {
        return $this->status == 1 && Auth::user()->id == $this->approver_id;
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
                $select = ['inland_order_summary_new_products.*', DB::raw('0 as qty'), 'pu.unit_coefficient'];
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
                    $join->on('pu.product_id', '=', 'inland_order_summary_new_products.product_id')
                        ->on('pu.unit_id', '=', 'inland_order_summary_new_products.unit_id');
                })
				->where('total_qty', '>', 0)
                ->select($select);
            },
            'costs' => function($q) {
                $q->select(['id', 'inland_order_summary_new_id']);
            }
        ])->orderBy('approved_time', 'DESC');
        return $result;
    }

    public function syncCosts($costs) {
        if ($costs) {
            $exists = array_filter(array_map("getId", $costs));
            OrderSummaryCost::where('inland_order_summary_new_id', '=', $this->id)
                ->whereNotIn('id', $exists)
                ->delete();
            foreach ($costs as $c) {
                $cost = null;
                if (isset($c['id'])) {
                    $cost = OrderSummaryCost::where('inland_order_summary_new_id', $this->id)
                        ->where('id', $c['id'])->first();
                }
                if (!$cost) {
                    $cost = new OrderSummaryCost();
                    $cost->inland_order_summary_new_id = $this->id;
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
            OrderSummaryCost::where('inland_order_summary_new_id', '=', $this->id)->delete();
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
        $result = InlandOrderSummaryNewProduct::from('inland_order_summary_new_products as osp')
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
        OrderSummaryPayment::where('inland_order_summary_new_id', $this->id)->delete();
        foreach($payments as $index => $p) {
            $payment = new OrderSummaryPayment();
            $payment->index = $index + 1;
            $payment->inland_order_summary_new_id = $this->id;
            $payment->percent = $p['percent'];
            $payment->amount = $p['amount'];
            $payment->payment_method = $p['payment_method'];
			$payment->payment_time = setDefault($p, 'payment_time');
            $payment->note = setDefault($p, 'note');
            $payment->save();
        }
    }

	public function syncShippings($shippings) {
        OrderShipping::where('inland_order_summary_new_id', $this->id)->delete();
		if ($shippings) {
			foreach($shippings as $index => $e) {
				$item = new OrderShipping();
				$item->inland_order_summary_new_id = $this->id;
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
