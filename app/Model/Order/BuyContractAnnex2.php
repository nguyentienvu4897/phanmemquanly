<?php

namespace App\Model\Order;
use App\BaseModel;
use Auth;
use App\Product;
use App\Model\Order\OrderRequest;
use App\Model\Order\OrderSummaryManufacture;
use App\Model\Order\OrderSummaryManufactureProduct;

class BuyContractAnnex2 extends BaseModel
{
    protected $table = "buy_contract_annex2";

    const DA_DUYET = 1;
    const CHO_DUYET = 2;
    const DANG_TAO = 3;

    const STATUSES = [
        [
            'id' => 1,
            'name' => 'Đã duyệt',
            'type' => 'success'
        ],
        [
            'id' => 2,
            'name' => 'Chờ duyệt',
            'type' => 'danger'
        ],
        [
            'id' => 3,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ]
    ];

    public function contract() {
        return $this->belongsTo('App\Model\Order\BuyContract2', 'buy_contract2_id', 'id');
    }

    public function approver() {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

    public function products() {
        return $this->hasMany(BuyContractAnnexProduct2::class, 'parent_id', 'id');
    }

    public function product_details () {
        return $this->hasMany(BuyContractAnnexProductDetail2::class, 'buy_contract_annex2_id', 'id');
    }

    public static function getData($id) {
        $result = self::where('id', $id)
            ->with([
                'approver' => function($q) {
                    $q->with(['info' => function($query) {
                        $query->select(['fullname', 'id']);
                    }]);
                },
                'contract' => function ($q) {
                    $q->with([
                        'supplier' => function ($q) {
                            $q->with(['supplier_banks', 'deputies']);
                        }
                    ]);
                },
                'products' => function ($q) {
                    $q->with([
                        'product.units',
                        'details' => function ($q) {
                            $q->with([
                                'order_summary',
                                'order_request.employee_create.info.department'
                            ]);
                        }
                    ]);
                }
            ])
            ->first();
        $result->contract_value_before_annex = $result->contract->payed_cost;
        $result->buy_contract2_code = $result->contract->code;
        return $result;
    }

    public function syncProducts($products) {
        BuyContractAnnexProduct2::where('parent_id', $this->id)->delete();
        BuyContractAnnexProductDetail2::where('buy_contract_annex2_id', $this->id)->delete();
		if ($products) {
			foreach ($products as $product) {
                $buy_contract_product2 = BuyContractProduct2::find($product['buy_contract_product2_id']);
				$p = new BuyContractAnnexProduct2();
				$p->parent_id = $this->id;
				$p->buy_contract_product2_id = $product['buy_contract_product2_id'];
				$p->qty = $product['qty'];
				$p->contract_qty = $product['contract_qty'] ?? 0;
				$p->supplier_price = $product['supplier_price'] ?? 0;
				$p->total_decrease = $product['total_decrease'] ?? 0;
				$p->product_id = $buy_contract_product2->product_id;
				$p->product_name = $buy_contract_product2->product_name;
                $p->unit_id = $buy_contract_product2->unit_id;
                $p->unit_name = $buy_contract_product2->unit_name;
                $p->model_id = $buy_contract_product2->model_id;
                $p->model_name = $buy_contract_product2->model_name;
                $p->brand_id = $buy_contract_product2->brand_id;
                $p->brand_name = $buy_contract_product2->brand_name;
                $p->manufacture_id = $buy_contract_product2->manufacture_id;
                $p->manufacture_name = $buy_contract_product2->manufacture_name;
                $p->all_barcodes = $buy_contract_product2->all_barcodes;
				$p->save();

                foreach ($product['details'] as $detail) {
                    $d = new BuyContractAnnexProductDetail2();
                    $d->parent_id = $p->id;
                    $d->buy_contract_annex2_id = $this->id;
                    $d->buy_contract_detail2_id = $detail['buy_contract_detail2_id'];
                    $d->order_request2_id = $detail['order_request2_id'];
                    $d->order_summary2_id = $detail['order_summary2_id'];
                    $d->product_id = $buy_contract_product2->product_id;
                    $d->unit_id = $buy_contract_product2->unit_id;
                    $d->customer_id = $detail['customer_id'];
                    $d->customer_name = $detail['customer_name'];
                    $d->qty = $detail['qty'] ?? 0;
                    $d->contract_qty = $detail['contract_qty'] ?? 0;
                    $d->type = $detail['type'];
                    $d->save();
                }
			}
		}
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
        $result = BuyContractAnnex2::select([
            'id',
            'created_at',
            'created_by',
            'status',
            'approver_id',
            'approved_date',
            'buy_contract2_id',
            'code'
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

        if ($request->type == 'forApprover') {
            if (auth()->user()->can('Duyệt phụ lục hợp đồng mua hàng')) {
                $result->where('status', BuyContractAnnex2::CHO_DUYET);
            } else {
                $result->where('created_by', auth()->user()->id);
            }
        } else if ($request->type == 'index') {
            $result->where('created_by', auth()->user()->id);
        } else if ($request->type == 'all') {
            $result->where('status', '!=', BuyContractAnnex2::DANG_TAO);
        } else $result = $result->where('created_by', Auth::user()->id);

        if ($request->code) {
            $result->where('code', 'like', "%$request->code%");
        }

        if ($request->contract_code) {
            $result->whereHas('contract', function ($sql) use ($request) {
                $sql->where('code', 'like', "%$request->contract_code%");
            });
        }

        if ($request->approver_id) {
            $result->where('approver_id', $request->approver_id);
        }

        if ($request->created_by) {
            $result->where('created_by', $request->created_by);
        }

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
        if (Auth::user()->can('Duyệt hợp đồng mua hàng nhập khẩu')) return true;
        return false;
    }

    public function canEdit() {
        return $this->status == 3 && $this->created_by == Auth::user()->id;
    }

    public function canApprove() {
        return $this->status == 2 && Auth::user()->can('Duyệt phụ lục hợp đồng mua hàng');
    }
}
