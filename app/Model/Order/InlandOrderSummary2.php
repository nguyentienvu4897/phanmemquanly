<?php

namespace App\Model\Order;
use App\BaseModel;
use App\Contract;
use Auth;
use App\Product;
use App\Model\Sale\Supplier;
use App\Model\Sale\SupplierContact;
use App\Model\Order\OrderRequest;
use App\Model\Product\Unit;
use DB;
use App\Model\Common\Notification;
use Illuminate\Support\Facades\Redis;
use \Carbon\Carbon;
use \stdClass;

class InlandOrderSummary2 extends BaseModel
{
    protected $table = 'inland_order_summary2';

    public CONST IN_THUONG = 1;
    public CONST IN_NOI_BO = 2;

    public CONST HD_THUONG = 1;
    public CONST HDNT = 2;

	public const DA_DUYET = 1;
	public const CHO_TIEP_NHAN = 2;
	public const DANG_TAO = 3;
	public const CHO_DUYET = 5;
	public const DA_HUY = 0;

    public function products() {
        return $this->hasMany('App\Model\Order\InlandOrderSummaryProduct2', 'parent_id', 'id');
    }

    public function approver() {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

    public function first_approver() {
        return $this->belongsTo('App\Employee', 'first_approver_id', 'id');
    }

    public function notification() {
        return $this->belongsTo('App\Model\Order\InlandOrderNotification2', 'inland_order_notification2_id', 'id');
    }

    public function contract() {
        return $this->belongsTo('App\Model\Order\RuleInlandBuyContract', 'rule_inland_buy_contract_id', 'id');
    }

    public function brand() {
        return $this->belongsTo('App\Model\Product\Brand', 'brand_id', 'id');
    }

    public static function getDataForShow($id) {
        $result = self::where('id', $id)
            ->with([
                'employee_create' => withInfo(),
                'approver' => withInfo(),
                'first_approver' => withInfo(),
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
                                'customers'
                            ]);
                        }
                    ]);
                },
                'brand' => function($q) {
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
            ])
            ->first();
        return $result;
    }

    public static function getDataForContract($id) {
        $result = self::where('id', $id)
            ->with([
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
                                'customers'
                            ])
                            ->where('adjusted_qty', '>', 0)
                            ->select(['*', 'adjusted_qty as qty']);
                        }
                    ])
                    ->where('total_qty', '>', 0)
                    ->select(['*', 'total_qty as qty']);
                },
            ])
            ->first();
        return $result;
    }

    public static function getDataForArrive($id) {
        $result = self::where('id', $id)
            ->with([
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
                                'customers' => function($q) {
                                    $q->with(['detail']);
                                }
                            ]);
                        }
                    ]);
                },
            ])
            ->first();
        return $result;
    }

    public static function getDataForEdit($id) {
        $result = self::where('id', $id)
            ->with([
                'employee_create' => withInfo(),
                'approver' => withInfo(),
                'first_approver' => withInfo(),
                'products' => function($q) {
                    $q->with([
                        'details' =>function($q1) {
                            $q1->with([
                                'order_request' => function($q) {
                                    $q->select(['id', 'code', 'created_by'])
                                        ->with([
                                            'employee_create' => withInfo(true),
                                        ]);
                                },
                                'customers'
                            ]);
                        }
                    ]);
                },
                'brand' => function($q) {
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
            ])
            ->first();
        return $result;
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create'=> withInfo(),
            'approver'=> withInfo(),
            'first_approver'=> withInfo(),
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

        if ($request->type == 'approve' && Auth::user()->can('Mua hàng')) {
            $result = $result->where('approver_id', Auth::user()->id)->where(function($query) {
                $query->where(function($q) {
                    $q->where('status', '!=', 0)->where('status', '!=', 5)->where('status', '!=', 3);
                })->orWhere(function($q) {
                    $q->where('status', 0)->where('previous_status', '!=', 5)->where('previous_status', '!=', 3);
                });
            });
        } else if ($request->type == 'first_approve') {
            $result = $result->where(function($query) {
                $query->where(function($q) {
                    $q->where('status', '!=', 0)->where('status', '!=', 3);
                })->orWhere(function($q) {
                    $q->where('status', 0)->where('previous_status', '!=', 3);
                });
            });
        } else if ($request->type == 'department' && Auth::user()->can('Xem đơn hàng theo hãng của phòng')) {
            $result = $result->where('status', '!=', 0)->where('status', '!=', 3)->where(function($q) {
                $q->whereIn('created_by', Auth::user()->department_members)
                    ->orWhereIn('approver_id', Auth::user()->department_members);
            });
        } else if ($request->type == 'contract') {
            $result = $result->where('created_by', Auth::user()->id)->whereNotIn('status', [0, 5, 3]);
        } else if ($request->type == 'arrive') {
            $result = $result->where('approver_id', Auth::user()->id)
                ->where('status', 1)
                ->where('type', self::HDNT);
        } else $result = $result->where('created_by', Auth::user()->id);

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        if ($request->status === '0' || !empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->brand)) {
            $result = $result->where('brand_id', $request->brand);
        }

        if (!empty($request->manufacture)) {
            $notification_ids = InlandOrderNotification2::where('manufacture_id', $request->manufacture)->pluck('id')->toArray();
            $result = $result->whereIn('inland_order_notification2_id', $notification_ids);
        }

        if (!empty($request->approver)) {
            $result = $result->where('approver_id', $request->approver);
        }

        if (!empty($request->first_approver)) {
            $result = $result->where('first_approver_id', $request->first_approver);
        }

        if (!empty($request->product)) {
            $ids = InlandOrderSummaryProduct2::where('product_name', 'like', '%'.$request->product.'%')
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

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public function printQuotation($supplier_id, $contact_id, $lang, $export_type, $vat, $place, $order_type, $note, $po_number, $contract_id = null) {
        $supplier = Supplier::findOrFail($supplier_id);
        $vat = is_numeric($vat) ? $vat : 0;
        if (!empty($contact_id)) $contact = SupplierContact::findOrFail($contact_id);
        else $contact = null;
        $result = [];
        $result['SO_DON_HANG'] = $po_number.' ('.$this->code.')';
        $result['DATE'] = Carbon::parse($this->created_at)->format('d/m/Y');
        $result['HEADER'] = $this->employee_create->info->company->header;
        $result['LIEN_HE'] = $supplier->type == Supplier::CA_NHAN ? $supplier->fullname : ($contact ? $contact->fullname : $supplier->fullname);
        $result['TEN_NCC'] = $supplier->fullname;
        $result['DIA_CHI_NCC'] = $supplier->supplier_type == Supplier::NUOC_NGOAI ? $supplier->address_text : $supplier->address;
        $result['DIEN_THOAI_NCC'] = $supplier->mobile;
        $result['MST_NCC'] = $supplier->tax_code;
        $result['FAX'] = $supplier->fax;
        $result['COMPANY_FAX'] = $this->employee_create->info->company->fax;
        $result['STK_NCC'] = $supplier->account_number;
        $result['TEN_TK_NCC'] = $supplier->account_name;
        $result['NGAN_HANG_NCC'] = $supplier->bank_name;
        $result['NOTE'] = $this->note;
        $result['MST_CONG_TY'] = $this->employee_create->info->company->tax_code;
        $result['NGAY'] = $this->received_time ? Carbon::parse($this->received_time)->format('d/m/Y') : '';
        $result['DIEN_THOAI_CONG_TY'] = $this->employee_create->info->company->phone;
        $result['LOAI_DON_HANG'] = $order_type;
        $result['DIA_DIEM_GIAO_HANG'] = $place;
        $result['GHI_CHU'] = $note;
        $result['PO'] = $po_number;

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
        $result['HANG_HOA_JX'] = $this->productTableJx($vat, $note, $contract_id);
        $result['HANG_HOA_CATEX'] = $this->productTableCatex($vat);
        $result['vat'] = $vat;

        return $result;
    }

    public function productTableCatex($vat, $contract_id = null) {
        $data = '';
        $products = $this->products;

        $products = $this->mapProductPrice($products, $contract_id);

        $total = 0;
        $qty_total = 0;
        $qty_base_total = 0;
        foreach ($products as $index => $product) {
            $unit_coefficient = Product::getUnitCoefficient($product->product_id, $product->unit_id);
            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center">'.($index + 1).'</td>';
            $data = $data.'<td>'.$product->product_name.'</td>';
            $data = $data.'<td style="text-align: center; vertical-align: top">'.$product->unit_name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->product->base_unit->name.'</td>';
            $data = $data.'<td style="text-align: center; vertical-align: top">'.formatCurrency($product->total_qty).'</td>';
            $data = $data.'<td style="text-align: center; vertical-align: top">'.formatCurrency($product->total_qty * $unit_coefficient).'</td>';
            $data = $data.'<td style="text-align: right; vertical-align: top">'.formatCurrency($product->price).'</td>';
            $data = $data.'<td style="text-align: right; vertical-align: top">'.formatCurrency($product->total_qty * $product->price).'</td>';
            $data = $data.'<td style="vertical-align: top;"></td>';
            $data = $data.'<td style="vertical-align: top;"></td>';
            $data = $data.'<td>'.$product->code.'</td>';
            $data = $data.'</tr>';
            $total += $product->total_qty * $product->price;
            $qty_total += $product->total_qty;
            $qty_base_total += $product->total_qty * $unit_coefficient;
        }
        $vat_amount = $vat * $total / 100;
        $total_amount = $total + $vat_amount;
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
            <td colspan="4" style="text-align: center"><b>VAT('.formatCurrency($vat).'%)</b></td>
            <td></td>
            <td></td>
            <td></td>
            <td style="text-align: right">'.formatCurrency($vat_amount).'</td>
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

    public function productTableJx($vat, $note, $contract_id = null) {
        $data = '';
        $products = $this->products;
        $total = 0;
        $qty_total = 0;

        $rowspan = count($products);

        $products = $this->mapProductPrice($products, $contract_id);

        foreach ($products as $index => $product) {
            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center">'.($index + 1).'</td>';
            $data = $data.'<td>'.$product->product_name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->all_barcodes.'</td>';
            $data = $data.'<td style="text-align: center; vertical-align: top">'.$product->unit_name.'</td>';
            $data = $data.'<td style="text-align: center; vertical-align: top">'.formatCurrency($product->total_qty).'</td>';
            $data = $data.'<td style="text-align: right; vertical-align: top">'.formatCurrency($product->price).'</td>';
            $data = $data.'<td style="text-align: right; vertical-align: top">'.formatCurrency($product->total_qty * $product->price).'</td>';
            if($index == 0) {
                $data = $data.'<td style="vertical-align: top; min-width: 100px"  rowspan="'.($rowspan + 3).'">'.$note.'</td>';
            }
            $data = $data.'</tr>';
            $total += $product->total_qty * $product->price;
            $qty_total += $product->total_qty;
        }
        $vat_amount = $vat * $total / 100;
        $total_amount = $total + $vat_amount;
        $summary = '<tr>
            <td colspan="4" style="text-align: center; font-weight: bold"><b>TOTAL/ TỔNG</b></td>
            <td style="text-align: center; font-weight: bold">'.formatCurrency($qty_total).'</td>
            <td></td>
            <td style="text-align: right; font-weight: bold">'.formatCurrency($total).'</td>

        </tr>
        <tr>
            <td colspan="4" style="text-align: center; font-weight: bold"><b>VAT('.formatCurrency($vat).'%)</b></td>
            <td></td>
            <td></td>
            <td style="text-align: right; font-weight: bold">'.formatCurrency($vat_amount).'</td>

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
                    <td style="text-align: center"><b>Remark/ Expected arrival</b><br><b><i>Ghi chú/ Ngày mong muốn nhận hàng</i></b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.$summary.
            '</tbody>
        </table>';

        return $result;
    }

    private function mapProductPrice($products, $contract_id) {
        if($contract_id) {
            $ruler_contract = Contract::query()->findOrFail($contract_id);
            $products_ruler_contract = $ruler_contract->products->map(function ($product) {
                return [
                    'product_id' => $product->product_id,
                    'product_price' => $product->adjusted_price
                ];
            })->keyBy('product_id')->toArray();

            $rule_contract_annexes = Contract::query()->where(['type' => Contract::PL_HDNT, 'parent_contract_id' => $contract_id])->latest()->first();

            if($rule_contract_annexes) {
                $products_rule_contract_annexes = $rule_contract_annexes->products->map(function ($product) {
                    return [
                        'product_id' => $product->product_id,
                        'product_price' => $product->adjusted_price
                    ];
                })->keyBy('product_id')->toArray();

                $products = $products->map(function ($product) use ($products_rule_contract_annexes, $products_ruler_contract) {
                    if(array_key_exists($product->product_id, $products_rule_contract_annexes)) {
                        $product->price = $products_rule_contract_annexes[$product->product_id]['product_price'];
                    } else if(array_key_exists($product->product_id, $products_ruler_contract)) {
                        $product->price = $products_ruler_contract[$product->product_id]['product_price'];
                    } else {
                        $product->price = null;
                    }
                    return $product;
                });
            }

        }

        return $products;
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
            $data = $data.'<td style="vertical-align: top">'.formatCurrency($product->total_qty)." ".($product->unit->name).'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->product->brand->name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->product->manufacture->name.'</td>';
            if ($export_type == self::IN_NOI_BO) {
                $data = $data.'<td style="vertical-align: top">'.join('<br>', $product->customers).'</td>';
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

    public function englishQuotationProductTable($export_type) {
        $data = '';
        $products = $this->products;
        foreach ($products as $index => $product) {
            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center">'.($index + 1).'</td>';
            $data = $data.'<td>'.$product->product->english_name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->model_name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->all_barcodes.'</td>';
            $data = $data.'<td style="vertical-align: top">'.formatCurrency($product->total_qty).'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->unit->english_name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->product->brand->name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->product->manufacture->name.'</td>';
            if ($export_type == self::IN_NOI_BO) {
                $data = $data.'<td style="vertical-align: top">'.join('<br>', $product->customers).'</td>';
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
        InlandOrderSummaryProductCustomerDetail2::where('summary_id', $this->id)->delete();
        InlandOrderSummaryProductDetail2::where('summary_id', $this->id)->delete();
        InlandOrderSummaryProduct2::where('parent_id', $this->id)->delete();
        foreach($products as $p) {
            $root_product = Product::find($p['product_id']);
            $unit = Unit::find($p['unit_id']);
            $product = new InlandOrderSummaryProduct2();
            $product->product_id = $p['product_id'];
            $product->product_name = $root_product->name;
            $product->model_id = $p['model_id'];
            $product->model_name = $p['model_name'];
            $product->all_barcodes = $p['all_barcodes'];
            $product->unit_id = $p['unit_id'];
            $product->unit_name = $unit->name;
            $product->note = isset($p['note']) ? $p['note'] : '';
            $product->code = $p['code'];
            $product->price = Product::getPriceByUnitAndType($p['product_id'], $p['unit_id'], 1)->price;
            $product->parent_id = $this->id;
            $product->qty = $p['qty'];
            $product->addition = $p['addition'];
            $product->reduction = $p['reduction'];
            $product->total_qty = $p['total_qty'];
            $product->save();

            foreach($p['details'] as $d) {
                $req_product = InlandOrderRequestProduct2::where('parent_id', $d['inland_order_request2_id'])
                    ->where('product_id', $p['product_id'])
                    ->firstOrFail();
                if ($req_product->qty < $d['reduction']) {
                    $data['result'] = false;
                    return $data;
                }
                $detail = new InlandOrderSummaryProductDetail2();
                $detail->parent_id = $product->id;
                $detail->summary_id = $this->id;
                $detail->product_id = $product->product_id;
                $detail->inland_order_request2_id = $d['inland_order_request2_id'];
                $detail->qty = $req_product->qty;
                $detail->reduction = $d['reduction'];
                $detail->adjusted_qty = $req_product->qty - $d['reduction'];
                $detail->root_order_request_product_id = $req_product->root_order_request_product_id;
                $detail->save();

                $req_product->adjusted_qty = $req_product->qty - $detail->reduction;
                $req_product->save();

                if ($req_product->root_order_request_product_id) {
                    $root_order_request_product = RootOrderRequestProduct::query()->where('id', $req_product->root_order_request_product_id)->firstOrFail();
                    $root_order_request_product->adjusted_qty = $req_product->adjusted_qty;
                    $root_order_request_product->status = RootOrderRequestProduct::CHO_DUYET_TONG_HOP_DON_HANG;
                    $root_order_request_product->save();
                }
                if ($d['reduction'] > 0) array_push($data['reduced_requests'], $d['inland_order_request2_id']);

                foreach($d['customers'] as $c) {
                    $req_customer = InlandOrderRequestProductDetail2::findOrFail($c['detail_id']);
                    if ($req_customer->status == 0) {
                        $data['result'] = false;
                        return $data;
                    }
                    if ($req_customer->qty < $c['reduction']) {
                        $data['result'] = false;
                        return $data;
                    }
                    $customer_detail = new InlandOrderSummaryProductCustomerDetail2();
                    $customer_detail->parent_id = $detail->id;
                    $customer_detail->summary_id = $this->id;
                    $customer_detail->detail_id = $c['detail_id'];
                    $customer_detail->inland_order_request2_id = $d['inland_order_request2_id'];
                    $customer_detail->customer_name = $req_customer->customer_name;
                    $customer_detail->customer_id = $req_customer->customer_id;
                    $customer_detail->qty = $req_customer->qty;
                    $customer_detail->reduction = $c['reduction'];
                    $customer_detail->adjusted_qty = $req_customer->qty - $c['reduction'];
                    $customer_detail->reduction_note = isset($c['reduction_note']) ? $c['reduction_note'] : null;
                    $customer_detail->save();

                    $req_customer->adjusted_qty = $req_customer->qty - $customer_detail->reduction;
                    $req_customer->save();

                    if ($req_customer->root_order_request_product_detail_id) {
                        $product_detail = RootOrderRequestProductDetail::query()->where('id', $req_customer->root_order_request_product_detail_id)->firstOrFail();
                        $product_detail->adjusted_qty = $req_customer->adjusted_qty;
                        $product_detail->save();
                    }
                }

            }

        }
        return $data;
    }

    public function canView() {
        if (Auth::user()->hasRole('Super Admin')) return true;
        if ($this->created_by == Auth::user()->id) return true;
        if ($this->status != 0 && $this->status != 3) {
            if (Auth::user()->can('Mua hàng') && Auth::user()->id == $this->approver_id) return true;
            if (Auth::user()->can('Duyệt đơn hàng theo hãng')) return true;
        }
        return false;
    }

    public function canEdit() {
        return $this->status == 3 && $this->created_by == Auth::user()->id;
    }

    public function canFirstApprove() {
        return $this->status == 5 && Auth::user()->can('Duyệt đơn hàng theo hãng');
    }

    public function canApprove() {
        return $this->status == 2 && Auth::user()->id == $this->approver_id && Auth::user()->can('Mua hàng');
    }

    public function canCreateProductArrivedNotify() {
        return $this->status == 1 && $this->type == self::HDNT && Auth::user()->id == $this->approver_id;
    }

    public function canPrintQuotation() {
        if ($this->created_by == Auth::user()->id) return true;
        return ($this->status == 4 || $this->status == 2 || $this->status == 1) && $this->approver_id == Auth::user()->id && Auth::user()->can('Mua hàng');
    }

    public static function getBySupplier($supplier_id, $mode = 'all') {
        $result = self::where('supplier_id', $supplier_id)->where('status', 1);
        if ($mode == 'contract') {

        }
        $result = $result->with([
            'products' => function($q) {
                $q->with([
                    'details' =>function($q1) {
                        $q1->with([
                            'order_request' => function($q) {
                                $q->select(['id', 'code', 'created_by'])
                                    ->with([
                                        'employee_create' => withInfo(true),
                                    ]);
                            },
                            'customers' => function($q) {
                                $q->with([
                                    'detail'
                                ])->select(['*', DB::raw('0 as qty')]);
                            }
                        ]);
                    }
                ])->select(['*', DB::raw('0 as qty')]);
            },
        ]);
        return $result;
    }

    public function approve() {
        $this->status = 1;
        $this->approved_time = Carbon::now();
        $this->save();

        $notification = new Notification();
        $notification->url = route("inlandOrderSummary2.show", $this->id, false);
        $notification->content = Auth::user()->fullname." đã duyệt phiếu tổng hợp đặt hàng <b>$this->code</b>";
        $notification->status = 0;
        $notification->receiver_id = $this->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_".$this->created_by, messageFromNotification($notification));
    }

    public function canUseContract($contract_id) {
        $json = new stdClass();
        $json->success = false;
        $contract = RuleInlandBuyContract::findOrFail($contract_id);
        if ($contract->type != RuleInlandBuyContract::HOP_DONG) {
            $json->message = "Hợp đồng không hợp lệ!";
            return $json;
        }
        foreach($this->products as $p) {
            $exist = FinalRuleInlandBuyContractProduct::where('parent_id', $contract_id)
                ->where('product_id', $p->product_id)
                ->where('unit_id', $p->unit_id)
                ->first();
            if (!$exist) {
                $json->message = "Hàng hóa ".$p->product_name." không khớp!";
                return $json;
            }
        }
        $json->success = true;
        return $json;
    }

}
