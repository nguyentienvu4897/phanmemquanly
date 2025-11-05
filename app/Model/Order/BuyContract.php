<?php

namespace App\Model\Order;
use App\BaseModel;
use Auth;
use App\Product;
use App\Model\Sale\Supplier;
use App\Model\Order\OrderRequest;
use App\Model\Order\OrderSummaryManufacture;
use App\Model\Order\OrderSummaryManufactureProduct;

class BuyContract extends BaseModel
{

    public CONST HOP_DONG = 1;
    public CONST PHU_LUC = 2;

    public function parent() {
        return $this->belongsTo('App\Model\Order\BuyRequest', 'request_id', 'id');
    }

    public function buy_request() {
        return $this->belongsTo('App\Model\Order\BuyRequest', 'request_id', 'id');
    }

    public function products() {
        return $this->hasMany('App\Model\Order\BuyContractProduct', 'parent_id', 'id');
    }

    public function payments() {
        return $this->hasMany('App\Model\Order\BuyContractPayment', 'buy_contract_id', 'id');
    }

    public function approver() {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

    public function brand() {
        return $this->belongsTo('App\Model\Product\Manufacture', 'brand_id', 'id');
    }

    public function supplier() {
        return $this->belongsTo('App\Model\Sale\Supplier', 'supplier_id', 'id');
    }

    public function parent_contract() {
        return $this->belongsTo('App\Model\Order\BuyContract', 'parent_id', 'id');
    }

    public function getCostsAttribute() {
        return $this->parent->costs;
    }

    public function getOrderNotificationIdAttribute() {
        return $this->buy_request->order_notification_id;
    }

    public static function getDataForShow($id) {
        $result = self::where('id', $id)
            ->with([
                'approver' => function($q) {
                    $q->with(['info' => function($query) {
                        $query->select(['fullname', 'id']);
                    }]);
                },
                'products' => function($q) {
                    $q->where('is_base', true);
                },
                'payments',
                'parent' => function($q) {
                    $q->select(['id', 'code'])
                        ->with(['costs']);
                },
                'parent_contract' => function($q) {
                    $q->select(['id', 'code']);
                }
            ])
            ->first();
        $result->costs = $result->parent->costs;
        return $result;
    }

    public static function getDataForEdit($id) {
        $result = self::where('id', $id)
            ->with([
                'approver' => function($q) {
                    $q->with(['info' => function($query) {
                        $query->select(['fullname', 'id']);
                    }])
                    ->with(['roles' => function($query) {
                        $query->orderBy('employee_has_roles.position');
                    }]);
                },
                'products' => function($q) {
                    $q->where('is_base', true);
                },
                'payments',
                'parent' => function($q) {
                    $q->select(['id', 'code'])
                        ->with(['costs']);
                },
                'supplier' => function($q) {
                    $q->with([
                        'deputies',
                        'supplier_banks'
                    ]);
                },
            ])
            ->first();
        $result->costs = $result->parent->costs;
        return $result;
    }

    public static function getDataForAnnex($id) {
        $result = self::where('id', $id)
            ->with([
                'products'
            ])
            ->first();
        return $result;
    }

    public static function getDataForProductArrived($id) {
        $result = self::where('id', $id)
            ->with([
                'products' => function($q) {
                    $q->with([
                        'product' => function($q1) {
                            $q1->select(['id', 'name']);
                        },
                        'unit' => function($q1) {
                            $q1->select(['id', 'name']);
                        }
                    ]);
                }
            ])
            ->first();
        return $result;
    }

    public function getPrintDataAttribute() {
        $result = [];
        $result['SO_HOP_DONG'] = $this->code;
        $result['HOP_DONG_GOC'] = $this->parent_contract ? $this->parent_contract->code : '';
        $result['NHA_CUNG_CAP'] = $this->supplier_name;
        $result['DIA_CHI_NCC'] = $this->supplier_address;
        $result['DIEN_THOAI_NCC'] = $this->supplier_mobile;
        $result['FAX_NCC'] = $this->supplier_fax;
        $result['DAI_DIEN_NCC'] = $this->supplier_type == Supplier::CA_NHAN ? $this->supplier_name : $this->deputy_name;
        $result['CHUC_VU_DAI_DIEN_NCC'] = $this->supplier_type == Supplier::CA_NHAN ? '' : $this->deputy_role;
        $result['MST_NCC'] = $this->supplier_tax_code;
        $result['STK_NCC'] = $this->account_number;
        $result['NGAN_HANG_NCC'] = $this->supplier_type == Supplier::NUOC_NGOAI ? $this->bank_name." - ".$this->bank_branch : $this->bank_name;
        $result['TEN_CONG_TY'] = $this->lang == 'vi' ? $this->employee_create->info->company->name : $this->employee_create->info->company->english_name;
        $result['DIA_CHI_CONG_TY'] = $this->lang == 'vi' ? $this->employee_create->info->company->address : $this->employee_create->info->company->english_address;
        $result['DIEN_THOAI_CONG_TY'] = $this->employee_create->info->company->phone;
        $result['DAI_DIEN_CONG_TY'] = $this->approver ? $this->approver->fullname : '';
        $result['CHUC_VU_DAI_DIEN_CONG_TY'] = $this->approver_role;
        $result['CHI_TIET_HOP_DONG'] = $this->lang == 'vi' ? $this->product_table : $this->english_product_table;
        $result['DON_VI_TIEN'] = $this->currency;
        $result['MST_CONG_TY'] = $this->employee_create->info->company->tax_code;
        $result['SDT_CONG_TY'] = $this->employee_create->info->company->phone;
        $result['STK_CONG_TY'] = $this->company_account_number;
        $result['NGAN_HANG_CONG_TY'] = $this->company_bank_name." - ".$this->company_bank_branch;
        $result['GIA_TRI_HOP_DONG'] = formatCurrency($this->payed_cost);
        $result['BANG_CHU'] = ucfirst(convertNumberToWords($this->payed_cost));
        $result['NGAY'] = date('d/m/Y');
        return $result;
    }

    public function getProductTableAttribute() {
        $data = '';
        $products = $this->products;
        foreach ($products as $index => $product) {
            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center">'.($index + 1).'</td>';
            $data = $data.'<td>'.$product->product_name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->model_name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->all_barcodes.'</td>';
            $data = $data.'<td style="vertical-align: top">'.formatCurrency($product->qty)." ".($product->unit_name).'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->brand_name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->manufacture_name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.formatCurrency($product->supplier_price).'</td>';
            $data = $data.'<td style="vertical-align: top; text-align: right">'.formatCurrency($product->qty * $product->supplier_price).'</td>';
            $data = $data.'</tr>';
        }
        $summary = '<tr>
            <td colspan="8" style="text-align: center"><b>Thành tiền</b></td>
            <td style="text-align: right">'.formatCurrency($this->total_product_cost).'</td>
        </tr>';
        foreach ($this->costs as $c) {
            $summary .= '<tr>
                <td colspan="8" style="text-align: center"><b>'.$c->name.'</b></td>
                <td style="text-align: right">'.formatCurrency($c->value).'</td>
            </tr>';
        }
        if ($this->vat_cost > 0) {
            $summary .= '<tr>
                <td colspan="8" style="text-align: center"><b>VAT</b></td>
                <td style="text-align: right">'.formatCurrency($this->vat_cost).'</td>
            </tr>';
        }
        $summary .= '<tr>
            <td colspan="8" style="text-align: center"><b>Tổng thanh toán</b></td>
            <td style="text-align: right">'.formatCurrency($this->payed_cost).'</td>
        </tr>';
        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Hàng hóa</b></td>
                    <td style="text-align: center"><b>Model</b></td>
                    <td style="text-align: center"><b>Code đặt hàng</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                    <td style="text-align: center"><b>Thương hiệu</b></td>
                    <td style="text-align: center"><b>Hãng sản xuất</b></td>
                    <td style="text-align: center"><b>Đơn giá ('.$this->currency.')</b></td>
                    <td style="text-align: center"><b>Thành tiền ('.$this->currency.')</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.$summary.
            '</tbody>
        </table>';
        return $result;
    }

    public function getEnglishProductTableAttribute() {
        $data = '';
        $products = $this->products;
        foreach ($products as $index => $product) {
            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center">'.($index + 1).'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->model_name.'</td>';
            $data = $data.'<td>'.$product->product_name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->all_barcodes.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->brand_name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->manufacture_name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->unit_name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.formatCurrency($product->qty).'</td>';
            $data = $data.'<td style="vertical-align: top">'.formatCurrency($product->supplier_price).'</td>';
            $data = $data.'<td style="vertical-align: top; text-align: right">'.formatCurrency($product->qty * $product->supplier_price).'</td>';
            $data = $data.'</tr>';
        }
        $summary = '<tr>
            <td colspan="9" style="text-align: center"><b>TOTAL</b></td>
            <td style="text-align: right">'.formatCurrency($this->total_product_cost).'</td>
        </tr>';
        foreach ($this->costs as $c) {
            $summary .= '<tr>
                <td colspan="9" style="text-align: center"><b>'.$c->name.'</b></td>
                <td style="text-align: right">'.formatCurrency($c->value).'</td>
            </tr>';
        }
        if ($this->vat_cost > 0) {
            $summary .= '<tr>
                <td colspan="9" style="text-align: center"><b>VAT</b></td>
                <td style="text-align: right">'.formatCurrency($this->vat_cost).'</td>
            </tr>';
        }
        $summary .= '<tr>
            <td colspan="9" style="text-align: center"><b>TOTAL WITH VAT</b></td>
            <td style="text-align: right">'.formatCurrency($this->payed_cost).'</td>
        </tr>';
        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>No</b></td>
                    <td style="text-align: center"><b>Model</b></td>
                    <td style="text-align: center"><b>Description</b></td>
                    <td style="text-align: center"><b>Order Code</b></td>
                    <td style="text-align: center"><b>Brand</b></td>
                    <td style="text-align: center"><b>Manufacturer</b></td>
                    <td style="text-align: center"><b>Unit</b></td>
                    <td style="text-align: center"><b>Q.ty</b></td>
                    <td style="text-align: center"><b>Unit Price ('.$this->currency.')</b></td>
                    <td style="text-align: center"><b>Total Price ('.$this->currency.')</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.$summary.
            '</tbody>
        </table>';
        return $result;
    }

    public static function searchByFilter($request) {
        $result = BuyContract::select([
            'id',
            'created_at',
            'code',
            'created_by',
            'payed_cost',
            'supplier_name',
            'status',
            'approver_id',
            'parent_id',
            'currency'
        ])->with([
            'employee_create'=> withInfo(),
            'approver'=> withInfo(),
            'parent_contract' => function($q) {
                $q->select(['id', 'code']);
            }
        ]);

        if ($request->type == 'approve' && Auth::user()->can('Duyệt hợp đồng đặt hàng')) {
            $result = $result->where('status', '!=', 3);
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

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public function syncPayments($payments) {
        BuyContractPayment::where('buy_contract_id', $this->id)->delete();
        foreach($payments as $index => $p) {
            $payment = new BuyContractPayment();
            $payment->index = $index + 1;
            $payment->buy_contract_id = $this->id;
            $payment->percent = $p['percent'];
            $payment->amount = $p['amount'];
            $payment->payment_method = $p['payment_method'];
            $payment->note = isset($p['note']) ? $p['note'] : null;
            $payment->save();
        }
    }

    public function generateCode() {
        $this->code = "HDDH-".generateCode(5, $this->id);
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

    public function getRequestersAttribute() {
        $result = [];
        foreach($this->buy_request->summary->notification->approved_requests as $req) {
            array_push($result, $req->created_by);
        }
        return array_unique($result);
    }
}
