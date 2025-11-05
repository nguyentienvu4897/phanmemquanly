<?php

namespace App\Model\Order;
use App\BaseModel;
use Auth;
use App\Product;
use App\Model\Order\OrderRequest;
use App\Model\Order\OrderSummaryManufacture;
use App\Model\Order\OrderSummaryManufactureProduct;

class BuyContractAnnex extends BaseModel
{
    protected $table = "buy_contract_annexs";

    public function summary_annex() {
        return $this->belongsTo('App\Model\Order\SummaryAnnex', 'summary_annex_id', 'id');
    }

    public function contract() {
        return $this->belongsTo('App\Model\Order\BuyContract', 'buy_contract_id', 'id');
    }

    public function approver() {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

    public static function getData($id) {
        $result = self::where('id', $id)
            ->with([
                'approver' => function($q) {
                    $q->with(['info' => function($query) {
                        $query->select(['fullname', 'id']);
                    }]);
                },
                'summary_annex' => function($q) {
                    $q->with(['products']);
                },
                'contract',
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
        $result['DAI_DIEN_NCC'] = $this->supplier_type == 1 ? $this->supplier_name : $this->deputy_name;
        $result['CHUC_VU_DAI_DIEN_NCC'] = $this->supplier_type == 1 ? '' : $this->deputy_role;
        $result['MST_NCC'] = $this->supplier_tax_code;
        $result['STK_NCC'] = $this->account_number;
        $result['NGAN_HANG_NCC'] = $this->bank_name." - ".$this->bank_branch;
        $result['TEN_CONG_TY'] = $this->lang == 'vi' ? $this->employee_create->info->company->name : $this->employee_create->info->company->english_name;
        $result['DIA_CHI_CONG_TY'] = $this->lang == 'vi' ? $this->employee_create->info->company->address : $this->employee_create->info->company->english_address;
        $result['DIEN_THOAI_CONG_TY'] = $this->employee_create->info->company->phone;
        $result['DAI_DIEN_CONG_TY'] = $this->approver->fullname;
        $result['CHUC_VU_DAI_DIEN_CONG_TY'] = $this->approver_role;
        $result['CHI_TIET_HOP_DONG'] = $this->lang == 'vi' ? $this->product_table : $this->english_product_table;
        $result['DON_VI_TIEN'] = $this->currency;
        $result['MST_CONG_TY'] = $this->employee_create->info->company->tax_code;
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
        </tr>
        <tr>
            <td colspan="7" style="text-align: center"><b>VAT</b></td>
            <td style="text-align: right">'.formatCurrency($this->vat_cost).'</td>
        </tr>
        <tr>
            <td colspan="7" style="text-align: center"><b>Tổng có thuế</b></td>
            <td style="text-align: right">'.formatCurrency($this->payed_cost).'</td>
        </tr>';
        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Hàng hóa</b></td>
                    <td style="text-align: center"><b>Model</b></td>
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

    public static function searchByFilter($request) {
        $result = BuyContractAnnex::select([
            'id',
            'created_at',
            'created_by',
            'status',
            'approver_id',
            'buy_contract_id',
        ])
        ->with([
            'employee_create'=> function($query) {
                $query->select(['id', 'employee_info_id'])
                    ->with([
                        'info' => function($q) {
                            $q->select(['id', 'fullname']);
                        }
                    ]);
            },
            'approver'=> function($query) {
                $query->select(['id', 'employee_info_id'])
                    ->with([
                        'info' => function($q) {
                            $q->select(['id', 'fullname']);
                        }
                    ]);
            },
            'contract' => function($q) {
                $q->select(['id', 'code']);
            }
        ]);

        if ($request->type == 'approve' && Auth::user()->can('Duyệt hợp đồng đặt hàng')) {
            $result = $result->where('approver_id', Auth::user()->id)->where('status', '!=', 3);
        } else $result = $result->where('created_by', Auth::user()->id);

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public function getIndexAttribute() {
        $annexs = BuyContractAnnex::where('buy_contract_id', $this->buy_contract_id)
            ->where('status', 1)
            ->orderBy('created_at', 'ASC')->get();
        for ($i = 0; $i < count($annexs); $i++) {
            if ($annexs[$i]->id == $this->id) return generateCode(2, $i + 1);
        }
        return '';
    }

    public function canView() {
        if (Auth::user()->hasRole('Super Admin')) return true;
        if ($this->created_by == Auth::user()->id) return true;
        if (Auth::user()->can('Duyệt hợp đồng đặt hàng')) return true;
        return false;
    }

    public function canEdit() {
        return $this->status == 3 && $this->created_by == Auth::user()->id;
    }

    public function canApprove() {
        return $this->status == 2 && $this->approver_id == Auth::user()->id && Auth::user()->can('Duyệt hợp đồng đặt hàng');
    }
}
