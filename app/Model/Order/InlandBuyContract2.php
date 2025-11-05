<?php

namespace App\Model\Order;
use App\BaseModel;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Sale\SupportAccounting;
use Auth;
use App\Product;
use App\Model\Product\Unit;
use App\Model\Sale\Supplier;
use App\Model\Accounting\Cost;
use App\Model\Common\Notification;
use Illuminate\Support\Facades\Redis;
use App\Employee;
use \Carbon\Carbon;
use \stdClass;

class InlandBuyContract2 extends BaseModel
{
    protected $table = 'inland_buy_contract2';

    public function products() {
        return $this->hasMany('App\Model\Order\InlandBuyContractProduct2', 'parent_id', 'id');
    }

    public function product_details() {
        return $this->hasMany(InlandBuyContractProductDetail2::class, 'inland_buy_contract2_id', 'id');
    }

    public function payments() {
        return $this->hasMany('App\Model\Order\InlandBuyContractPayment2', 'inland_buy_contract2_id', 'id');
    }

    public function summary() {
        return $this->belongsTo('App\Model\Order\InlandOrderSummary2', 'inland_order_summary2_id', 'id');
    }

    public function approver() {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

    public function supplier() {
        return $this->belongsTo('App\Model\Sale\Supplier', 'supplier_id', 'id');
    }

    public function getLinkAttribute()
    {
        return '<a href="' . route('inlandBuyContract2.show', $this->id) . '" title="Xem" target="_blank">' . $this->code . '</a>';
    }

    public static function getDataForShow($id) {
        $result = self::where('id', $id)
            ->with([
                'summary' => function($q) {
                    $q->select(['id', 'code']);
                },
                'approver' => withInfo(),
                'products' => function($q) {
                    $q->with([
                        'details' => function($q1) {
                            $q1->with([
                                'order_request' => function($q2) {
                                    $q2->select(['id', 'code', 'created_by'])
                                        ->with([
                                            'employee_create' => withInfo(true)
                                        ]);
                                },
                            ])->select(['*', 'qty as contract_qty', 'id as contract_detail_id']);
                        }
                    ]);
                },
                'payments',
                'supplier',
                'employee_create',
                'employee_create.info'
            ])
            ->first();
        return $result;
    }

    public static function getDataForEdit($id) {
        $result = self::where('id', $id)
            ->with([
                'summary' => function($q) {
                    $q->select(['id', 'code']);
                },
                'products' => function($q) {
                    $q->with([
                        'details' => function($q1) {
                            $q1->with([
                                'order_request' => function($q2) {
                                    $q2->select(['id', 'code', 'created_by'])
                                        ->with([
                                            'employee_create' => withInfo(true)
                                        ]);
                                },
                            ]);
                        },
                        'units' => withUnits(),
                    ]);
                },
                'payments',
                'supplier' => function($q) {
                    $q->with([
                        'deputies',
                        'supplier_banks'
                    ]);
                },
            ])
            ->first();
        return $result;
    }

    public function getPrintDataAttribute() {
        $result = [];
        $result['SO_HOP_DONG'] = $this->code;
        $result['NHA_CUNG_CAP'] = $this->supplier_name;
        $result['DIA_CHI_NCC'] = $this->supplier_address;
        $result['DIEN_THOAI_NCC'] = $this->supplier_mobile;
        $result['FAX_NCC'] = $this->supplier_fax;
        $result['DAI_DIEN_NCC'] = $this->supplier_type == Supplier::CA_NHAN ? $this->supplier_name : $this->deputy_name;
        $result['CHUC_VU_DAI_DIEN_NCC'] = $this->supplier_type == Supplier::CA_NHAN ? '' : $this->deputy_role;
        $result['MST_NCC'] = $this->supplier_tax_code;
        $result['STK_NCC'] = $this->account_number;
        $result['NGAN_HANG_NCC'] = $this->supplier_type == Supplier::NUOC_NGOAI ? $this->bank_name." - ".$this->bank_branch : $this->bank_name;
        $result['TEN_TK_NCC'] = $this->account_name;
        $result['TEN_CONG_TY'] = $this->employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
        $result['DIEN_THOAI_CONG_TY'] = $this->employee_create->info->company->phone;
        $result['DAI_DIEN_CONG_TY'] = $this->approver ? $this->approver->fullname : '';
        $result['CHUC_VU_DAI_DIEN_CONG_TY'] = $this->approver_role;
        $result['CHI_TIET_HOP_DONG'] = $this->product_table;
        $result['MST_CONG_TY'] = $this->employee_create->info->company->tax_code;
        $result['SDT_CONG_TY'] = $this->employee_create->info->company->phone;
        $result['STK_CONG_TY'] = $this->company_account_number;
        $result['NGAN_HANG_CONG_TY'] = $this->company_bank_name." - ".$this->company_bank_branch;
        $result['TEN_TK_CONG_TY'] = $this->company_account_name;
        $result['GIA_TRI_HOP_DONG'] = formatCurrency($this->payed_cost);
        $result['THANH_TOAN'] = $this->payment_print;
        $result['BANG_CHU'] = ucfirst(convertNumberToWords($this->payed_cost));
        $result['NGAY'] = date('d/m/Y');
        return $result;
    }

    public function getProductTableAttribute() {
        $data = '';
        $products = $this->products;
        foreach ($products as $index => $product) {
            if (!$product->need_contract) continue;
            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center">'.($index + 1).'</td>';
            $data = $data.'<td>'.$product->product_name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->model_name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.formatCurrency($product->qty)." ".($product->unit_name).'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->brand_name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->manufacture_name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.formatCurrency($product->supplier_price).'</td>';
            $data = $data.'<td style="vertical-align: top; text-align: right">'.formatCurrency($product->qty * $product->supplier_price).'</td>';
            $data = $data.'</tr>';
        }
        $summary = '<tr>
            <td colspan="7" style="text-align: center"><b>Tổng chưa thuế</b></td>
            <td style="text-align: right">'.formatCurrency($this->total_cost).'</td>
        </tr>';
        if ($this->vat_cost > 0) {
            $summary .= '<tr>
                <td colspan="7" style="text-align: center"><b>VAT</b></td>
                <td style="text-align: right">'.formatCurrency($this->vat_cost).'</td>
            </tr>
            <tr>
                <td colspan="7" style="text-align: center"><b>Tổng có thuế</b></td>
                <td style="text-align: right">'.formatCurrency($this->payed_cost).'</td>
            </tr>';
        }
        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Hàng hóa</b></td>
                    <td style="text-align: center"><b>Model</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                    <td style="text-align: center"><b>Thương hiệu</b></td>
                    <td style="text-align: center"><b>Hãng sản xuất</b></td>
                    <td style="text-align: center"><b>Đơn giá</b></td>
                    <td style="text-align: center"><b>Thành tiền</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.$summary.
            '</tbody>
        </table>';
        return $result;
    }

    public function getPaymentPrintAttribute($value) {
        $result = "";
        foreach($this->payments as $index => $payment) {
            $title = (count($this->payments) > 1) ? '- Thanh toán lần '.($index + 1) : '- Thanh toán';
            $result = $result.'<b>'.$title.':</b> ';
            $result = $result.' Bên A thanh toán cho Bên B '.formatCurrency($payment->percent).'% tổng giá trị hợp đồng, tương đương số tiền là: '.formatCurrency($payment->amount).' đồng (Bằng chữ: '.ucfirst(convertNumberToWords($payment->amount)).' đồng) '.$payment->note.'<br>';
        }
        return $result;
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create'=> withInfo(),
            'approver'=> withInfo(),
        ]);

        if ($request->type == 'approve' && Auth::user()->can('Duyệt hợp đồng đặt hàng')) {
            $result = $result->where('status', '!=', 3);
        } else if ($request->type == 'arrive') {
            $result = $result->where('created_by', Auth::user()->id)->where('status', 1);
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

        if (!empty($request->supplier)) {
            $result = $result->where('supplier_id', $request->supplier);
        }

        if (!empty($request->customer)) {
            $result = $result->where('supplier_id', $request->customer);
        }

        if (!empty($request->approver)) {
            $result = $result->where('approver_id', $request->approver);
        }

        if (!empty($request->product)) {
            $ids = InlandBuyContractProduct2::where('product_name', 'like', '%'.$request->product.'%')
                ->orWhere('code', 'like', '%'.$request->product.'%')
                ->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->order_code)) {
            $result = $result->whereHas('products', function ($q) use ($request){
                $q->whereHas('details', function ($q) use ($request) {
                    $q->whereHas('order_request', function ($q) use ($request) {
                        $q->where('code', 'like', '%'.$request->order_code.'%');
                    });
                });
            });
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

    public function syncPayments($payments) {
        InlandBuyContractPayment2::where('inland_buy_contract2_id', $this->id)->delete();
        foreach($payments as $index => $p) {
            $payment = new InlandBuyContractPayment2();
            $payment->index = $index + 1;
            $payment->inland_buy_contract2_id = $this->id;
            $payment->percent = $p['percent'];
            $payment->amount = $p['amount'];
            $payment->note = isset($p['note']) ? $p['note'] : null;
            $payment->save();
        }
    }

    public function generateCode() {
        $this->code = "HDDHTN-".generateCode(5, $this->id);
        $this->save();
    }

    public function canEdit() {
        return $this->status == 3 && Auth::user()->id == $this->created_by;
    }

    public function canView() {
        if ($this->created_by == Auth::user()->id) return true;
        if (Auth::user()->can('Duyệt hợp đồng đặt hàng') && $this->status != 3) return true;
        return false;
    }

    public function canApprove() {
        return Auth::user()->can('Duyệt hợp đồng đặt hàng') && $this->status == 2;
    }

    public function canCreateProductArrivedNotify() {
        return $this->status == 1 && Auth::user()->id == $this->created_by;
    }

    public function send() {
        $notifications = [];
        foreach(Employee::withPermission('Duyệt hợp đồng đặt hàng') as $user) {
            $notification = [
                'url' => route("inlandBuyContract2.show", $this->id, false),
                'content' => Auth::user()->fullname." đã gửi hợp đồng đặt hàng <b>".$this->code."</b>",
                'status' => 0,
                'receiver_id' => $user,
                'created_by' => $this->created_by,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ];
            array_push($notifications, $notification);
        }
        Notification::insert($notifications);

        $message = [
            'url' => route("inlandBuyContract2.show", $this->id, false),
            'content' => Auth::user()->fullname." đã gửi hợp đồng đặt hàng <b>".$this->code."</b>",
            'sender_name' => $this->employee_create->fullname,
            'sender_avatar' => $this->employee_create->avatar,
            'status' => 0,
            'created_at' => Carbon::now()
        ];

        Redis::publish("hop_dong_dat_hang", json_encode($message));
    }

    public function syncDetails($products) {
        $json = new stdClass();
        $json->success = true;
        foreach($products as $p) {
            $product = new InlandBuyContractProduct2();
            $request_product = Product::find($p['product_id']);
            $unit = Unit::find($p['unit_id']);
            $product->product_id = $p['product_id'];
            $product->product_name = $request_product->name;
            $product->model_id = $request_product->model_id;
            $product->model_name = $request_product->model->name;
            $product->all_barcodes = $request_product->all_barcodes;
            $product->unit_id = $p['unit_id'];
            $product->unit_name = $unit->name;
            $product->brand_id = $request_product->brand_id;
            $product->brand_name = $request_product->brand->name;
            $product->manufacture_id = $request_product->manufacture_id;
            $product->manufacture_name = $request_product->manufacture->name;
            $product->origin_id = $request_product->origin_id;
            $product->origin_name = $request_product->origin->name;
            $product->hs_code = $request_product->hs_code;
            $product->code = $request_product->code;
            $product->supplier_price = $p['supplier_price'];
            $product->expected_time = $p['expected_time'];
            $product->note = isset($p['note']) ? $p['note'] : null;
            $product->qty = 0;
            $product->parent_id = $this->id;
            $product->save();
            $qty = 0;
            foreach($p['details'] as $d) {
                $detail = new InlandBuyContractProductDetail2();
                $detail->parent_id = $product->id;
                $detail->inland_buy_contract2_id = $this->id;
                $detail->product_id = $product->product_id;
                $detail->unit_id = $product->unit_id;
                $detail->type = $d['type'];
                if ($detail->type == 1) {
                    $summary_detail = InlandOrderSummaryProductCustomerDetail2::find($d['summary_detail_id']);
                    $request_detail = $summary_detail->detail;
                    if ($request_detail->adjusted_qty - $request_detail->contract_qty < $d['qty']) {
                        $json->success = false;
                        $json->message = "Số lượng không hợp lệ. Vui lòng cập nhật lại số liệu!";
                        return $json;
                    }
                    $detail->summary_detail_id = $summary_detail->id;
                    $detail->customer_name = $summary_detail->customer_name;
                    $detail->customer_id = $summary_detail->customer_id;
                    $detail->inland_order_request2_id = $summary_detail->inland_order_request2_id;
                    $request_detail->contract_qty += $d['qty'];
                    $request_detail->save();

                    if (isset($summary_detail->parent->root_order_request_product_id)) {
                        $root_product = RootOrderRequestProduct::query()->where('id', $summary_detail->parent->root_order_request_product_id)->first();
                        $root_product->status = RootOrderRequestProduct::DANG_LAP_HOP_DONG;
                        $root_product->save();
                    }

                } else if ($detail->type == 2) {
                    $summary_product = InlandOrderSummaryProduct2::where('parent_id', $this->inland_order_summary2_id)
                        ->where('product_id', $product->product_id)
                        ->where('unit_id', $product->unit_id)
                        ->first();
                    if ($summary_product->addition - $summary_product->contract_qty < $d['qty']) {
                        $json->success = false;
                        $json->message = "Số lượng không hợp lệ. Vui lòng cập nhật lại số liệu!";
                        return $json;
                    }
                    $detail->summary_product_id = $summary_product->id;
                    $summary_product->contract_qty += $d['qty'];
                    $summary_product->save();
                }
                $detail->qty = $d['qty'];
                $qty += $d['qty'];
                $detail->save();
            }
            $product->qty = $qty;
            $product->save();
        }
        return $json;
    }

    public function getDataForBillPaymentRequest()
    {
        $status = true;
        $message = '';
        $result = 0;

        $account = Account::query()->where('identify_number', 3311)->first();

        $account_details = AccountDetail::query()->where('contractable_id', $this->id)->where('contractable_type', InlandBuyContract2::class)
            ->where('supplier_id', $this->supplier_id)->where('account_id', $account->id)->get();

        foreach($account_details as $account_detail) {
            if ($account_detail->type == AccountDetail::TYPE_HAS) {
                $result += $account_detail->money_value_exchange;

            }
            if ($account_detail->type == AccountDetail::TYPE_DEPT) {
                $result -= $account_detail->money_value_exchange;
            }
        }

        if ($result <= 0) {
            $status = false;
            $message = 'Hợp đồng không có nợ cần trả!';
        }

        return [$status, $message, $result];
    }
}
