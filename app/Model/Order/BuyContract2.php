<?php

namespace App\Model\Order;
use App\BaseModel;
use App\Helpers\CmcS3Helper;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use Auth;
use App\Product;
use App\Model\Product\Unit;
use App\Model\Sale\Supplier;
use App\Model\Sale\Customer;
use App\Model\Accounting\Cost;
use App\Model\Common\Notification;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Redis;
use App\Employee;
use App\Model\Common\Company;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Model\Order\AssignDepartmentBallot\AssignHistory;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductImport;
use AWS\CRT\Log;
use \Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use \stdClass;
use \NumberFormatter;

class BuyContract2 extends BaseModel
{
    protected $table = 'buy_contract2';

    // type
    const HOP_DONG = 1;
    const PL_BO_SUNG = 2;


    // status
    public CONST DA_DUYET = 1;
    public CONST CHO_DUYET = 2;
    public CONST DANG_TAO = 3;
    public CONST DA_HUY = 0;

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
        return $this->hasMany('App\Model\Order\BuyContractProduct2', 'parent_id', 'id');
    }

    public function product_details () {
        return $this->hasMany(BuyContractProductDetail2::class, 'buy_contract2_id', 'id');
    }

    public function payments() {
        return $this->hasMany('App\Model\Order\BuyContractPayment2', 'buy_contract2_id', 'id');
    }

    public function shippings() {
        return $this->hasMany('App\Model\Order\OrderShipping', 'buy_contract2_id', 'id');
    }

    public function costs() {
        return $this->hasMany('App\Model\Order\BuyContractCost', 'buy_contract2_id', 'id');
    }

    public function approver() {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

    public function supplier() {
        return $this->belongsTo('App\Model\Sale\Supplier', 'supplier_id', 'id');
    }

    public function invoice2() {
        return $this->hasMany(Invoice2::class, 'buy_contract2_id', 'id');
    }

    public function annex_additions() {
        return $this->hasMany(BuyContract2::class, 'parent_id', 'id');
    }

    public function annexs() {
        return $this->hasMany(BuyContractAnnex2::class, 'buy_contract2_id', 'id');
    }

    public function promotions() {
        return $this->hasMany(BuyContract2Promotion::class, 'buy_contract2_id', 'id');
    }

    public function product_guarantees() {
        return $this->hasMany(BuyContract2ProductGuarantee::class, 'buy_contract2_id', 'id');
    }

    public function product_discrepancies() {
        return $this->hasMany(BuyContract2ProductDiscrepancy::class, 'buy_contract2_id', 'id');
    }

    public function fast_deliveries() {
        return $this->hasMany(BuyContract2FastDelivery::class, 'buy_contract2_id', 'id');
    }

    public function signer()
    {
        return $this->belongsTo(Employee::class, 'signer_id', 'id');
    }

    public function getLinkAttribute()
    {
        return '<a href="' . route('buyContract2.show', $this->id) . '" title="Xem" target="_blank">' . $this->code . '</a>';
    }

    public function getDataForBillPaymentRequest($request)
    {
        $status = true;
        $message = '';
        $result = 0;
        $supplier_id = $request->supplier_id ?? $this->supplier_id;
        $account = Account::query()->where('identify_number', 3311)->first();

        $account_details = AccountDetail::query()->where('contractable_id', $this->id)->where('contractable_type', BuyContract2::class)
            ->where('supplier_id', $supplier_id)->where('account_id', $account->id)->get();

        foreach($account_details as $account_detail) {
            if ($account_detail->type == AccountDetail::TYPE_HAS) {
                $result += $account_detail->money_value_exchange;

            }
            if ($account_detail->type == AccountDetail::TYPE_DEPT) {
                $result -= $account_detail->money_value_exchange;
            }
        }

        // if ($result <= 0) {
        //     $status = false;
        //     $message = 'Hợp đồng không có nợ cần trả!';
        // }

        return [$status, $message, $result];
    }

    public static function getDataForShow($id) {
        $result = self::where('id', $id)
            ->with([
                'products' => function($q) {
                    $q->with([
                        'details' => function($q1) {
                            $q1->with([
                                'purchase_invoice_customer',
                                'order_request' => function($q2) {
                                    $q2->select(['id', 'code', 'created_by'])
                                        ->with([
                                            'employee_create' => withInfo(true)
                                        ]);
                                },
                                'customer'
                            ]);
                        },
                        'product.origin',
                        'units' => withUnits(),
                        'purchase_invoice'
                    ]);
                    // ->leftJoin('purchase_invoices as pi', 'pi.pi_number', '=', 'buy_contract_product2.pi_number');
                },
                'payments',
                'fast_deliveries' => function ($q) {
                    $q->with(['customers.products']);
                },
                'promotions.product',
                'product_guarantees.product',
                'product_discrepancies.product',
                'shippings' => function($q) {
                    $q->with([
                        'condition',
                        'start_port',
                        'end_port'
                    ]);
                },
                'costs' => function ($q) {
                    $q->with('cost');
                },
                'supplier' => function($q) {
                    $q->with([
                        'deputies',
                        'supplier_banks'
                    ]);
                },
                'signer' => function ($q) {
                    $q->with([
                        'info' => function ($query) {
                            $query->select(['fullname', 'id']);
                        }
                    ])
                        ->with([
                            'roles' => function ($query) {
                                $query->select(['id', 'display_name'])->where('company_id',
                                    auth()->user()->info->company_id);
                            }
                        ]);
                },
                'employee_create.info'
            ])
            ->first();
        foreach($result->products as $product) {
            $purchase_invoice = $product->purchase_invoice;
            $product->pi_id = $purchase_invoice->id;
        }
        foreach($result->promotions as $promotion) {
            $productData = $promotion->product->data;
            $promotion->units = $productData['units'];
            $promotion->customs_declaration = (bool)$promotion->customs_declaration;
        }
        foreach($result->product_guarantees as $product) {
            $productData = $product->product->data;
            $product->units = $productData['units'];
            $product->customs_declaration = (bool)$product->customs_declaration;
        }
        foreach($result->product_discrepancies as $product) {
            $productData = $product->product->data;
            $product->units = $productData['units'];
            $product->customs_declaration = (bool)$product->customs_declaration;
        }
        foreach($result->shippings as $shipping) {
            $shipping->products = json_decode($shipping->products);
        }
        return $result->toArray();
    }

    public static function getDataForEdit($id) {
        $result = self::where('id', $id)
            ->with([
                'products' => function($q) {
                    $q->with([
                        'details' => function($q1) {
                            $q1->with([
                                'purchase_invoice_customer',
                                'order_request' => function($q2) {
                                    $q2->select(['id', 'code', 'created_by'])
                                        ->with([
                                            'employee_create' => withInfo(true)
                                        ]);
                                },
                                'customer'
                            ]);
                        },
                        'purchase_invoice',
                        'product.origin',
                        'units' => withUnits(),
                    ]);
                },
                'payments',
                'fast_deliveries' => function ($q) {
                    $q->with(['customers.products']);
                },
                'promotions' => function($q) {
                    $q->with([
                        'product',
                        'purchase_invoice' => function ($q) {
                            $q->with([
                                'deliveries', 'payments'
                            ]);
                        },
                    ]);
                },
                'product_guarantees.product',
                'product_discrepancies.product',
                'shippings' => function($q) {
                    $q->with([
                        'condition',
                        'start_port',
                        'end_port'
                    ]);
                },
                'costs',
                'supplier' => function($q) {
                    $q->with([
                        'deputies',
                        'supplier_banks'
                    ]);
                },
                'signer' => function ($q) {
                    $q->with([
                        'info' => function ($query) {
                            $query->select(['fullname', 'id']);
                        }
                    ])
                        ->with([
                            'roles' => function ($query) {
                                $query->select(['id', 'display_name'])->where('company_id',
                                    auth()->user()->info->company_id);
                            }
                        ]);
                },
                'employee_create.info'
            ])
            ->first();

        foreach($result->promotions as $promotion) {
            $productData = $promotion->product->data;
            $promotion->units = $productData['units'];
            $promotion->english_name = $productData['english_name'];
            $promotion->customs_declaration = (bool) $promotion->customs_declaration;
            $pi_promotion = $promotion->pi_promotion;
            if ($pi_promotion) {
                $promotion->available_qty = $pi_promotion->qty - $pi_promotion->contracted_qty - $pi_promotion->getContractingQty($id);
            }
        }
        foreach($result->product_guarantees as $product) {
            $productData = $product->product->data;
            $product->units = $productData['units'];
            $product->english_name = $productData['english_name'];
            $product->customs_declaration = (bool)$product->customs_declaration;
            $firm_warranty_confirm_item = $product->firm_warranty_confirm_item;
            if ($firm_warranty_confirm_item) {
                $product->available_qty = $firm_warranty_confirm_item->qty - $firm_warranty_confirm_item->contracted_qty - $firm_warranty_confirm_item->getContractingQty($id);
            }
        }
        foreach($result->product_discrepancies as $product) {
            $productData = $product->product->data;
            $product->units = $productData['units'];
            $product->english_name = $productData['english_name'];
            $product->customs_declaration = (bool)$product->customs_declaration;
            $inventory_discrepancy_handling_import_product_plan = $product->inventory_discrepancy_handling_import_product_plan;
            if ($inventory_discrepancy_handling_import_product_plan) {
                $product->available_qty = $inventory_discrepancy_handling_import_product_plan->inventory_discrepancy_handling_import_product->qty - $inventory_discrepancy_handling_import_product_plan->contracted_qty - $inventory_discrepancy_handling_import_product_plan->getContractingQty($id);
            }
        }
        foreach($result->shippings as $shipping) {
            $shipping->products = json_decode($shipping->products);
        }
        return $result->toArray();
    }

    public static function getDataForInvoice($id) {
        $result = self::where('id', $id)->where('status', self::DA_DUYET)
            ->with([
                'employee_create' => withInfo(),
                'products' => function($q) {
                    $q->where('status', 1)->with([
                        'details' => function($q1) {
                            $q1->where('status', 1)->with([
                                'purchase_invoice_customer',
                                'order_request' => function($q2) {
                                    $q2->select(['id', 'code', 'created_by'])
                                        ->with([
                                            'employee_create' => withInfo(true)
                                        ]);
                                },
                                'customer'
                            ]);
                        },
                        'product',
                        'units' => withUnits(),
                    ]);
                },
                'payments',
                'fast_deliveries' => function ($q) {
                    $q->with(['customers.products']);
                },
                'promotions.product',
                'product_guarantees.product',
                'product_discrepancies.product',
                'shippings' => function($q) {
                    $q->with([
                        'condition',
                        'start_port',
                        'end_port'
                    ]);
                },
                'costs',
                'supplier' => function($q) {
                    $q->with([
                        'deputies',
                        'supplier_banks'
                    ]);
                }
            ])
            ->first();

        foreach ($result->products as $product) {
            $product->available_qty = $product->qty - $product->invoice_qty - $product->annex_qty;
            foreach ($product->details as $detail) {
                $detail->available_qty = $detail->qty - $detail->invoice_qty - $detail->annex_qty;
            }
        }
        foreach($result->promotions as $promotion) {
            $productData = $promotion->product->data;
            $promotion->units = $productData['units'];
            $promotion->customs_declaration = (bool)$promotion->customs_declaration;
            $promotion->buy_contract_promotion_id = $promotion->id;
            $promotion->available_qty = $promotion->qty - $promotion->invoice_qty;
        }
        foreach($result->product_guarantees as $product) {
            $productData = $product->product->data;
            $product->units = $productData['units'];
            $product->customs_declaration = (bool)$product->customs_declaration;
            $product->buy_contract_guarantee_id = $product->id;
            $product->available_qty = $product->qty - $product->invoice_qty;
        }
        foreach($result->product_discrepancies as $product) {
            $productData = $product->product->data;
            $product->units = $productData['units'];
            $product->customs_declaration = (bool)$product->customs_declaration;
            $product->buy_contract_discrepancy_id = $product->id;
            $product->available_qty = $product->qty - $product->invoice_qty;
        }
        return $result;
    }

    public static function getDataAnnexAdditionForInvoice($id) {
        $annex_additions = self::where('parent_id', $id)->where('status', self::DA_DUYET)
        ->with([
            'products' => function($q) {
                $q->where('status', 1)->with([
                    'details' => function($q1) {
                        $q1->where('status', 1)->with([
                            'purchase_invoice_customer',
                            'order_request' => function($q2) {
                                $q2->select(['id', 'code', 'created_by'])
                                    ->with([
                                        'employee_create' => withInfo(true)
                                    ]);
                                },
                                'customer'
                            ]);
                        },
                        'product',
                        'units' => withUnits(),
                    ]);
                },
                'payments',
                'fast_deliveries' => function ($q) {
                    $q->with(['customers.products']);
                },
                'promotions.product',
                'product_guarantees.product',
                'product_discrepancies.product',
                'shippings' => function($q) {
                    $q->with([
                        'condition',
                        'start_port',
                        'end_port'
                    ]);
                },
                'costs',
                'supplier' => function($q) {
                    $q->with([
                        'deputies',
                        'supplier_banks'
                    ]);
                }
            ])->get();
        foreach ($annex_additions as $annex_addition) {
            foreach ($annex_addition->products as $product) {
                $product->available_qty = $product->qty - $product->invoice_qty - $product->annex_qty;
                foreach ($product->details as $detail) {
                    $detail->available_qty = $detail->qty - $detail->invoice_qty - $detail->annex_qty;
                }
            }
            foreach($annex_addition->promotions as $promotion) {
                $productData = $promotion->product->data;
                $promotion->units = $productData['units'];
                $promotion->customs_declaration = (bool)$promotion->customs_declaration;
                $promotion->buy_contract_promotion_id = $promotion->id;
                $promotion->available_qty = $promotion->qty - $promotion->invoice_qty;
            }
            foreach($annex_addition->product_guarantees as $product) {
                $productData = $product->product->data;
                $product->units = $productData['units'];
                $product->customs_declaration = (bool)$product->customs_declaration;
                $product->buy_contract_guarantee_id = $product->id;
                $product->available_qty = $product->qty - $product->invoice_qty;
            }
        }
        return $annex_additions;
    }

    public function getPrintDataAttribute() {
        $result = [];

        $result['SO_HOP_DONG'] = $this->code;
        $result['NGAY_HOP_DONG'] = Carbon::parse($this->date)->format('d/m/Y');;
        $result['HOP_DONG_GOC'] = $this->parent_contract ? $this->parent_contract->code : '';
        $result['NHA_CUNG_CAP'] = $this->supplier_name;
        $result['DIA_CHI_NCC'] = $this->supplier->address ?? '';
        $result['DIEN_THOAI_NCC'] = $this->supplier->mobile ?? '';
        $result['FAX_NCC'] = $this->supplier->fax ?? '';
        $result['DAI_DIEN_NCC'] = $this->supplier_type == Supplier::CA_NHAN ? $this->supplier_name : $this->deputy_name;
        $result['CHUC_VU_DAI_DIEN_NCC'] = $this->supplier_type == Supplier::CA_NHAN ? '' : $this->deputy_role;
        $result['MST_NCC'] = $this->supplier_tax_code;
        $result['STK_NCC'] = $this->account_number;
        $result['NGAN_HANG_NCC'] = $this->supplier_type == Supplier::NUOC_NGOAI ? $this->bank_name." - ".$this->bank_branch : $this->bank_name;
        $result['TEN_CONG_TY'] = $this->lang == 'vi' ? $this->employee_create->info->company->name : $this->employee_create->info->company->english_name;
        $result['DIA_CHI_CONG_TY'] = $this->lang == 'vi' ? $this->employee_create->info->company->address : $this->employee_create->info->company->english_address;
        $result['DIEN_THOAI_CONG_TY'] = $this->employee_create->info->company->phone;
        $result['DAI_DIEN_CONG_TY'] =  'Mr. Nguyen Minh Tan ';
        $result['CHUC_VU_DAI_DIEN_CONG_TY'] = 'CEO';
        $result['CHI_TIET_HOP_DONG'] = $this->lang == 'vi' ? $this->product_table : $this->english_product_table;
        $result['CHI_TIET_HOP_DONG_THU_GON'] = $this->lang == 'vi' ? $this->product_table : $this->english_product_table_short;

        $result['DON_VI_TIEN'] = $this->currency;
        $result['MST_CONG_TY'] = $this->employee_create->info->company->tax_code;
        $result['SDT_CONG_TY'] = $this->employee_create->info->company->phone;
        $result['STK_CONG_TY'] = $this->company_account_number;
        $result['NGAN_HANG_CONG_TY'] = $this->company_bank_name." - ".$this->company_bank_branch;
        $result['GIA_TRI_HOP_DONG'] = formatCurrency($this->payed_cost, 2);
        $result['NOI_DUNG'] = $this->note;

        $result['BANG_CHU'] = ucfirst(convertNumberToWords($this->payed_cost));
        $result['BANG_CHU_TIENG_ANH'] = ucfirst(convertNumberToWordsEng($this->payed_cost));
        $result['NGAY'] = Carbon::parse($this->date)->format('d/m/Y');
        $result['PAYMENT'] = $this->payment_method;

        $result['NGUOI_KY'] = $this->signer->info->fullname ?? '';
        $result['CHUC_VU_NGUOI_KY'] = $this->signer ? $this->signer->roles[0]->display_name : '';

        return $result;
    }

    public function getPaymentMethodAttribute() {
        $paymentCount = count($this->payments);

        if($paymentCount > 1) {
            $locale = 'en_US';
            $result = 'The payment of contract will be made separately as following:';
            foreach($this->payments as $index => $payment) {
                $indexText = ordinal($index+ 1);
                if ($index == 0) {
                    $indexText = 'first';
                } else if ($index == 1) {
                    $indexText = 'second';
                }

                $result = $result. '<p>+ The '.$indexText.' payment:</p><p>'.formatCurrency($payment->percent). '% contract value, equivalent to '. formatCurrency($payment->amount). ' '.$this->currency.' shall be made by '. $payment->payment_method .' in favor of the Seller.</p>';
            }

            $result = $result.'<p>100% contract value shall be made by T/T in favor of the Seller …………</p>'
                .'<p>Thời điểm thanh toán:</p>'
                .'<p>+ after signing the contract</p>'
                .'<p>+ within ……… days after signing the contract</p>'
                .'<p>+ within ……….days prior to shipment date</p>'
                .'<p>+ when the goods are ready for shipment</p>'
                .'<p>Payment to be made by telegraphic transfer separately as below:</p>'
                .'<p>- 30% contract value shall be made in advance, after signing the contract</p>'
                .'<p>- 70% contract value shall be made after receipt copy bill of lading from the Seller.</p>';
        } else {
            $payment = $this->payments[0];
            $result = formatCurrency($payment->percent). '% contract value, equivalent to '. formatCurrency($payment->amount). ' '.$this->currency.' shall be made by '. $payment->payment_method .' in favor of the Seller.';
        }
        return $result;
    }

    public function getProductTableAttribute() {
        $data = '';
        $products = $this->products;

        foreach ($products as $index => $product) {
            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center">'.($index + 1).'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->product_name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->model_name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->all_barcodes.'</td>';
            $data = $data.'<td style="vertical-align: top">'.formatCurrency($product->qty)." ".($product->unit_name).'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->brand_name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->manufacture_name.'</td>';
            $data = $data.'<td style="vertical-align: top; text-align: right">'.formatCurrency($product->supplier_price, 2).'</td>';
            $data = $data.'<td style="vertical-align: top; text-align: right">'.formatCurrency($product->qty * $product->supplier_price, 2).'</td>';
            $data = $data.'</tr>';
        }
        $summary = '<tr>
            <td colspan="8" style="text-align: center"><b>Thành tiền</b></td>
            <td style="text-align: right">'.formatCurrency($this->total_product_cost, 2).'</td>
        </tr>';
        foreach ($this->costs as $c) {
            $summary .= '<tr>
                <td colspan="8" style="text-align: center"><b>'.$c->name.'</b></td>
                <td style="text-align: right">'.formatCurrency($c->value, 2).'</td>
            </tr>';
        }

        if ($this->sale_invoice > 0) {
            $summary .= '<tr>
                <td colspan="9" style="text-align: center"><b>Giảm giá</b></td>
                <td style="text-align: right">'.formatCurrency($this->sale_invoice, 2).'</td>
            </tr>';
        }

        if ($this->vat_cost > 0) {
            $summary .= '<tr>
                <td colspan="8" style="text-align: center"><b>VAT</b></td>
                <td style="text-align: right">'.formatCurrency($this->vat_cost, 2).'</td>
            </tr>';
        }
        $summary .= '<tr>
            <td colspan="8" style="text-align: center"><b>Tổng thanh toán</b></td>
            <td style="text-align: right">'.formatCurrency($this->payed_cost, 2).'</td>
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

        $product_promotions = $this->promotions()->where('customs_declaration', 1)->get();
        $product_guarantees = $this->product_guarantees()->where('customs_declaration', 1)->get();
        $product_discrepancies = $this->product_discrepancies()->where('customs_declaration', 1)->get();
        $costs = $this->costs;
        $merged = collect([]);
        $merged = $merged->merge($products);
        $merged = $merged->merge($product_promotions);
        $merged = $merged->merge($product_guarantees);
        $merged = $merged->merge($product_discrepancies);
        $check = false;

        foreach ($merged as $item) {
            if($item->all_barcodes) {
                $check = true;
                break;
            }
        }
        $countProduct = $products->count();

        $mege_products = [];
        foreach($products as $product) {
            foreach ($product->details as $detail) {
                $key = $product->product_id."-".$detail->price;
                if (!isset($mege_products[$key])) {
                    $item = $product;
                    $item['price'] = $detail->price;
                    $item['qty'] = $detail->qty;
                    $mege_products[$key] = $item;
                } else {
                    $mege_products[$key]['qty'] += $detail->qty;
                }
            }
        }
        $mege_products = array_values($mege_products);
        foreach ($mege_products as $index => $product) {
            $rowspan = $product->details->count();
            // $details = $product->details;

            // $detailsSlice = $details->slice(1);

            // $shiftDetail = $details[0];

            $stringName = $product->product_name. '<br>';
            $stringName .= '<b>Brand: </b>' .$product->brand_name. '<br>';
            $stringName .= '<b>Manufacture: </b>' .$product->manufacture_name. '<br>';

            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center;"  >'.($index + 1).'</td>';
            $data = $data.'<td style="vertical-align: top; word-wrap: break-word" class="td-width-100">'.$product->model_name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$stringName.'</td>';
            if($check) $data = $data.'<td style="vertical-align: top; max-width: 100px; word-wrap: break-word" >'.$product->all_barcodes.'</td>';
            $data = $data.'<td style="vertical-align: top" >'.$product->unit_name.'</td>';
            $data = $data.'<td style="vertical-align: top; text-align: center" >'.formatCurrency($product->qty).'</td>';
            // if($detailsSlice->count() > 0) {
            //     $sumPriceDetail = $detailsSlice->sum(function ($d) {
            //         return $d->qty * $d->price;
            //     });

                $data = $data.'<td style="vertical-align: top; text-align: right">'.formatCurrency($product->price, 3).' </td>';
                $data = $data.'<td style="vertical-align: top; text-align: right">'.formatCurrency(($product->qty * $product->price), 2).'</td>';
            // } else {
            //     $data = $data.'<td style="vertical-align: top; text-align: right">'.formatCurrency($shiftDetail->price, 3).' </td>';
            //     $data = $data.'<td style="vertical-align: top; text-align: right">'.formatCurrency($shiftDetail->qty * $shiftDetail->price, 2).' </td>';
            // }

            $data = $data.'</tr>';
        }

        $countProductPromotions = $product_promotions->count();

        foreach ($product_promotions as $indexP => $promotion) {

            $stringName = $promotion->product_name. '<br>';
            $stringName .= '<b>Brand: </b>' .$promotion->product->brand->name. '<br>';
            $stringName .= '<b>Manufacture: </b>' .$promotion->product->manufacture->name. '<br>';

            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center">'.($countProduct + $indexP + 1).'</td>';
            $data = $data.'<td style="vertical-align: top; word-wrap: break-word" class="td-width-100">'.$promotion->model_name.'</td>';
            $data = $data.'<td>'.$stringName.'</td>';
            if($check) $data = $data.'<td style="vertical-align: top ; max-width: 100px; word-wrap: break-word">'.$promotion->all_barcode.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$promotion->unit_name.'</td>';
            $data = $data.'<td style="vertical-align: top; text-align: center">'.formatCurrency($promotion->qty).'</td>';
            $data = $data.'<td style="vertical-align: top; text-align: right">'.formatCurrency($promotion->price_after_discount, 3).'</td>';
            $data = $data.'<td style="vertical-align: top; text-align: right">'.($promotion->amount_after_discount ? (formatCurrency($promotion->amount_after_discount, 2)) : 'FOC' ).'</td>';
            $data = $data.'</tr>';
        }

        $countProductGuarantees = $product_guarantees->count();

        foreach ($product_guarantees as $indexG => $guarantee) {

            $stringName = $guarantee->product_name. '<br>';
            $stringName .= '<b>Brand: </b>' .$guarantee->product->brand->name. '<br>';
            $stringName .= '<b>Manufacture: </b>' .$guarantee->product->manufacture->name. '<br>';
            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center">'.($countProductPromotions + $countProduct + $indexG + 1).'</td>';
            $data = $data.'<td style="vertical-align: top; word-wrap: break-word" class="td-width-100">'.$guarantee->model_name.'</td>';
            $data = $data.'<td>'.$stringName.'</td>';
            if($check) $data = $data.'<td style="vertical-align: top; max-width: 100px; word-wrap: break-word">'. $guarantee->all_barcodes .'</td>';
            $data = $data.'<td style="vertical-align: top">'.$guarantee->unit_name.'</td>';
            $data = $data.'<td style="vertical-align: top; text-align: center">'.formatCurrency($guarantee->qty).'</td>';
            $data = $data.'<td style="vertical-align: top; text-align: right">'.formatCurrency($guarantee->price_after_discount, 3).'</td>';
            $data = $data.'<td style="vertical-align: top; text-align: right">'.($guarantee->amount_after_discount ? (formatCurrency($guarantee->amount_after_discount, 2)) : 'FOC' ).'</td>';
            $data = $data.'</tr>';
        }

        if($check) {
            $rowspan = 0;
        } else $rowspan = 1;
        $countCost = $costs->count();
        foreach ($costs as $indexC => $cost) {
            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center">'.($countProductPromotions + $countProduct + $countProductGuarantees + $indexC + 1).'</td>';
            $data = $data.'<td colspan="'.(6 - $rowspan).'" style="text-align: center; font-weight: bold">'.$cost->cost->en_name.'</td>';

            $data = $data.'<td style="vertical-align: top; text-align: right; font-weight: bold">'.(formatCurrency($cost->value, 2)).'</td>';
            $data = $data.'</tr>';
        }

        if ($this->sale_invoice > 0) {
            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center">'.($countProductPromotions + $countProduct + $countProductGuarantees + $countCost + 1).'</td>';
            $data = $data.'<td colspan="'.(6 - $rowspan).'" style="text-align: center; font-weight: bold">Discount</td>';
            $data = $data.'<td style="vertical-align: top; text-align: right; font-weight: bold">'.(formatCurrency($this->sale_invoice, 2)).'</td>';
            $data = $data.'</tr>';
        }

        $summary = '<tr>
            <td colspan="'.(7 - $rowspan).'" style="text-align: center"><b>TOTAL </b></td>
            <td style="text-align: right; font-weight: bold">'.formatCurrency($this->payed_cost, 2).'</td>
        </tr>';
        if ($this->vat_cost > 0) {
            $summary .= '<tr>
                <td colspan="'.(7 - $rowspan).'" style="text-align: center"><b>VAT</b></td>
                <td style="text-align: right">'.formatCurrency($this->vat_cost, 2).'</td>
            </tr>';
            $summary .= '<tr>
                <td colspan="'.(7 - $rowspan).'" style="text-align: center"><b>TOTAL WITH VAT</b></td>
                <td style="text-align: right">'.formatCurrency($this->payed_cost, 2).'</td>
            </tr>';
        }

        $tdOrderCode = '';
        if($check) {
            $tdOrderCode = '<td style="text-align: center" class="td-width-100"><b>Order Code</b></td>';
        }

        $result = '<table class="table">
            <thead>
                <tr>
                    <th class="td-width-50"><b>No</b></th>
                    <th class="td-width-100"><b>Model</b></th>
                    <th class="td-width-200"><b>Description</b></th>
                    '.$tdOrderCode.'
                    <th class="space-normal"><b>Unit</b></th>
                    <th class="space-normal"><b>Q.ty</b></td>
                    <th class="space-normal"><b>Unit Price ('.$this->currency.')</b></th>
                    <th class="space-normal"><b>Total Price ('.$this->currency.')</b></th>
                </tr>
            </thead>
            <tbody>'
            .$data.$summary.
            '</tbody>
        </table>';
        return $result;
    }

    public function getEnglishProductTableShortAttribute() {
        $data = '';
        $products2 = $this->products;
        $product_promotions = $this->promotions()->where('customs_declaration', 1)->get();
        $product_guarantees = $this->product_guarantees()->where('customs_declaration', 1)->get();
        $product_discrepancies = $this->product_discrepancies()->where('customs_declaration', 1)->get();
        $costs = $this->costs;
        $merged = collect([]);
        $merged = $merged->merge($products2);
        $merged = $merged->merge($product_promotions);
        $merged = $merged->merge($product_guarantees);
        $merged = $merged->merge($product_discrepancies);
        $check = false;

        foreach ($merged as $item) {
            if($item->all_barcodes) {
                $check = true;
                break;
            }
        }

        $countProduct = $products2->count();
        $mege_products = [];
        foreach($products2 as $product) {
            foreach ($product->details as $detail) {
                $key = $product->product_id."-".$detail->price;
                if (!isset($mege_products[$key])) {
                    $item = $product;
                    $item['price'] = $detail->price;
                    $item['qty'] = $detail->qty;
                    $mege_products[$key] = $item;
                } else {
                    $mege_products[$key]['qty'] += $detail->qty;
                }
            }
        }
        $mege_products = array_values($mege_products);
        foreach ($mege_products as $index => $product2) {
            $rowspan = $product2->details->count();

            // $details2 = $product2->details;

            // $shiftDetail2 = $details2->shift();

            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center" >'.($index + 1).'</td>';
            $data = $data.'<td style="vertical-align: top" >'.$product2->model_name.'</td>';
            $data = $data.'<td  style="vertical-align: top">'.$product2->product_name.'</td>';
            if($check) $data = $data.'<td style="vertical-align: top" >'.$product2->all_barcodes.'</td>';
             $data = $data.'<td style="vertical-align: top" >'.$product2->brand_name.'</td>';
            $data = $data.'<td style="vertical-align: top" >'.$product2->unit_name.'</td>';
            $data = $data.'<td style="vertical-align: top; text-align: center" >'.formatCurrency($product2->qty).'</td>';
            // if($details2->count() > 0) {
            //     $sumPriceDetail = $details2->sum(function ($d) {
            //         return $d->qty * $d->price;
            //     });

                $data = $data.'<td style="vertical-align: top; text-align: right">'.formatCurrency($product2->price, 3).'</td>';
                $data = $data.'<td style="vertical-align: top; text-align: right">'.formatCurrency(($product2->qty * $product2->price), 2).'</td>';
            // } else {
            //     $data = $data.'<td style="vertical-align: top; text-align: right">'.formatCurrency($shiftDetail2->price, 3).'</td>';
            //     $data = $data.'<td style="vertical-align: top; text-align: right">'.formatCurrency($shiftDetail2->qty * $shiftDetail2->price, 2).'</td>';
            // }

            $data = $data.'</tr>';

        }

        $countProductPromotions = $product_promotions->count();

        foreach ($product_promotions as $indexP => $promotion) {

            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center">'.($countProduct + $indexP + 1).'</td>';
            $data = $data.'<td style="vertical-align: top">'.$promotion->model_name.'</td>';
            $data = $data.'<td>'.$promotion->product_name.'</td>';
            if($check) $data = $data.'<td style="vertical-align: top">'.$promotion->all_barcode.'</td>';
            if($check) $data = $data.'<td style="vertical-align: top">'.$promotion->product->brand->name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$promotion->unit_name.'</td>';
            $data = $data.'<td style="vertical-align: top; text-align: center">'.formatCurrency($promotion->qty).'</td>';
            $data = $data.'<td style="vertical-align: top; text-align: right">'.formatCurrency($promotion->price_after_discount, 3).'</td>';
            $data = $data.'<td style="vertical-align: top; text-align: right">'.($promotion->amount_after_discount ? (formatCurrency($promotion->amount_after_discount, 2)) : 'FOC' ).'</td>';
            $data = $data.'</tr>';
        }

        $countProductGuarantees = $product_guarantees->count();

        foreach ($product_guarantees as $indexG => $guarantee) {
            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center">'.($countProductPromotions + $countProduct + $indexG + 1).'</td>';
            $data = $data.'<td style="vertical-align: top">'.$guarantee->model_name.'</td>';
            $data = $data.'<td>'.$guarantee->product_name.'</td>';
            if($check) $data = $data.'<td style="vertical-align: top">'. $guarantee->all_barcodes .'</td>';
            if($check) $data = $data.'<td style="vertical-align: top">'. $guarantee->product->brand->name .'</td>';
            $data = $data.'<td style="vertical-align: top">'.$guarantee->unit_name.'</td>';
            $data = $data.'<td style="vertical-align: top; text-align: center">'.formatCurrency($guarantee->qty).'</td>';
            $data = $data.'<td style="vertical-align: top; text-align: right">'.formatCurrency($guarantee->price_after_discount, 3).'</td>';
            $data = $data.'<td style="vertical-align: top; text-align: right">'.($guarantee->amount_after_discount ? (formatCurrency($guarantee->amount_after_discount, 2)) : 'FOC' ).'</td>';
            $data = $data.'</tr>';
        }

        if($check) {
            $rowspan = 0;
        } else $rowspan = 1;
        $countCost = $costs->count();
        foreach ($costs as $indexC => $cost) {
            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center">'.($countProductPromotions + $countProduct + $countProductGuarantees + $indexC + 1).'</td>';
            $data = $data.'<td colspan="'.(7 - $rowspan).'" style="text-align: center; font-weight: bold">'.$cost->cost->en_name.'</td>';

            $data = $data.'<td style="vertical-align: top; text-align: right; font-weight: bold">'.(formatCurrency($cost->value, 2)).'</td>';
            $data = $data.'</tr>';
        }

        if ($this->sale_invoice > 0) {
            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center">'.($countProductPromotions + $countProduct + $countProductGuarantees + $countCost + 1).'</td>';
            $data = $data.'<td colspan="'.(7 - $rowspan).'" style="text-align: center; font-weight: bold">Discount</td>';
            $data = $data.'<td style="vertical-align: top; text-align: right; font-weight: bold">'.(formatCurrency($this->sale_invoice, 2)).'</td>';
            $data = $data.'</tr>';
        }

        $summary = '<tr>
            <td colspan="'.(8 - $rowspan).'" style="text-align: center"><b>TOTAL</b></td>
            <td style="text-align: right; font-weight: bold">'.formatCurrency($this->payed_cost, 2).'</td>
        </tr>';

        if ($this->vat_cost > 0) {
            $summary .= '<tr>
                <td colspan="'.(8 - $rowspan).'" style="text-align: center"><b>VAT</b></td>
                <td style="text-align: right">'.formatCurrency($this->vat_cost, 2).'</td>
            </tr>';
                        $summary .= '<tr>
                <td colspan="'.(8 - $rowspan).'" style="text-align: center"><b>TOTAL WITH VAT</b></td>
                <td style="text-align: right">'.formatCurrency($this->payed_cost, 2).'</td>
            </tr>';
        }

        $tdOrderCode = '';
        if($check) {
            $tdOrderCode = '<td style="text-align: center"><b>Order Code</b></td>';
        }

        $result = '<table style="width: 100%">
    <thead>
    <tr>
        <td style="text-align: center"><b>No</b></td>
        <td style="text-align: center"><b>Model</b></td>
        <td style="text-align: center"><b>Description</b></td>
        '.$tdOrderCode.'

        <td style="text-align: center"><b>Brand</b></td>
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
        $result = self::with([
            'employee_create'=> withInfo(),
            'approver'=> withInfo(),
        ]);
        $logged_user = auth()->user();
        $assign_histories = AssignHistory::where(['company_id'=>auth()->user()->info->company_id, 'buy_employee_id'=>auth()->user()->id])->whereNull('employee_date_to')->get();
        $ids = [];
        foreach ($assign_histories as $item) {
            $parent_ids = BuyContractProduct2::where('brand_id', $item->brand_id)->where('manufacture_id', $item->manufactures_id)->pluck('parent_id')->toArray();
            $guarantee_parent_ids = BuyContract2ProductGuarantee::whereHas('product', function($sql) use ($item) {
                $sql->where('brand_id', $item->brand_id)->where('manufacture_id', $item->manufactures_id);
            })->pluck('buy_contract2_id')->toArray();
            $promotion_parent_ids = BuyContract2Promotion::whereHas('product', function($sql) use ($item) {
                $sql->where('brand_id', $item->brand_id)->where('manufacture_id', $item->manufactures_id);
            })->pluck('buy_contract2_id')->toArray();
            foreach ($parent_ids as $parent_id) {
                if (!in_array($parent_id, $ids)) {
                    $ids[] = $parent_id;
                }
            }
            foreach ($guarantee_parent_ids as $parent_id) {
                if (!in_array($parent_id, $ids)) {
                    $ids[] = $parent_id;
                }
            }
            foreach ($promotion_parent_ids as $parent_id) {
                if (!in_array($parent_id, $ids)) {
                    $ids[] = $parent_id;
                }
            }
        }
        $departments = EmployeeManageDepartment::query()
                        ->where('employee_id', auth()->user()->id)
                        ->where('company_id', auth()->user()->info->company_id)
                        ->pluck('department_id')->toArray();

        if ($request->type == 'all') {
            if ($logged_user->hasPermissionTo('Xem hợp đồng mua hàng nhập khẩu theo tổng công ty')) {

            } else if ($logged_user->hasPermissionTo('Xem hợp đồng mua hàng nhập khẩu theo công ty')) {
                $result->where('company_id', $logged_user->info->company_id);
            } else if ($logged_user->hasPermissionTo('Xem hợp đồng mua hàng nhập khẩu theo phòng ban')) {
                $result->whereIn('department_id', $departments);
            } else {
                $result = $result->where(function($sql) use ($ids) {
                    $sql->whereIn('id', $ids)->orWhere('created_by', Auth::user()->id);
                });
            }
            // $result->where(function ($qu) {
            //     $qu->where('status', '!=', self::DANG_TAO)->orWhere(function ($q) {
            //         $q->where('created_by', auth()->user()->id)->where('status', self::DANG_TAO);
            //     });
            // });
        } else if ($request->type == 'approve') {
            if (Auth::user()->can('Duyệt hợp đồng mua hàng nhập khẩu')) {
                $result = $result->where(function ($q) use ($logged_user) {
                    $q->where('status', BuyContract2::CHO_DUYET)->where('company_id', $logged_user->info->company_id);
                });
            }
        } else if ($request->type == 'annex_addition') {
            $result = $result->where('type', BuyContract2::PL_BO_SUNG);
        } else if ($request->type == 'index') {
            $result = $result->where('created_by', Auth::user()->id);
        } elseif($request->type == 'for_import_record') {
            $ids = ImportRecord::query()->select('buy_contract2_id')->pluck('buy_contract2_id')->toArray();
            $result = $result->where('status', self::DA_DUYET)
                ->whereNotIn('id', $ids);
        } else {
            if ($request->type) {
                $result = $result->where('type', $request->type);
            }
            $result = $result->where(function($sql) use ($ids) {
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

        if (!empty($request->supplier_id)) {
            $result = $result->where('supplier_id', $request->supplier_id);
        }

        if (!empty($request->customer)) {
            $result = $result->where('supplier_id', $request->customer);
        }

        if (!empty($request->approver_id)) {
            $result = $result->where('approver_id', $request->approver_id);
        }

        if (!empty($request->product)) {
            $ids = BuyContractProduct2::where('product_name', 'like', '%'.$request->product.'%')
                ->orWhere('product_code', 'like', '%'.$request->product.'%')
                ->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->startDate)) {
            $result = $result->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $result = $result->where('created_at', '<=', addDay($request->endDate));
        }

        if (!empty($request->order_code)) {
            $result = $result->whereHas('products', function ($q) use ($request){
                $q->whereHas('details', function ($q) use ($request) {
                    $q->whereHas('order_summary', function ($q) use ($request) {
                        $q->where('code', 'like', '%'.$request->order_code.'%');
                    })->orWhereHas('order_request', function ($q) use ($request) {
                        $q->where('code', 'like', '%'.$request->order_code.'%');
                    });
                });
            });
        }

        if ($request->pi_number) {
            $ids = BuyContractProduct2::query()->where('pi_number', $request->pi_number)->pluck('parent_id')->toArray();
            $ids1 = BuyContract2Promotion::query()->where('pi_number', $request->pi_number)->pluck('buy_contract2_id')->toArray();
            $ids = array_merge($ids, $ids1);
            $result = $result->whereIn('id', $ids);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public function syncPayments($payments) {
        BuyContractPayment2::where('buy_contract2_id', $this->id)->delete();
        foreach($payments as $index => $p) {
            $payment = new BuyContractPayment2();
            $payment->index = $index + 1;
            $payment->buy_contract2_id = $this->id;
            $payment->percent = $p['percent'];
            $payment->amount = $p['amount'];
            $payment->payment_method = $p['payment_method'];
            $payment->payment_time = setDefault($p, 'payment_time');
            $payment->note = isset($p['note']) ? $p['note'] : null;
            $payment->save();
        }
    }

    public function canEdit() {
        if ($this->status != 3) return false;
        $products = $this->products;
        $product_guarantees = $this->product_guarantees;
        $product_discrepancies = $this->product_discrepancies;
        $promotions = $this->promotions;
        $assign_histories = AssignHistory::query()
            ->where('company_id', Auth::user()->info->company_id)
            ->where('buy_employee_id', Auth::user()->id)
            ->whereNull('employee_date_to')
            ->get();

        $assign_keys = $assign_histories->mapWithKeys(function ($item) {
            return [$item->brand_id . '-' . $item->manufactures_id => true];
        })->toArray();
        foreach ($products as $product) {
            $product_key = $product->brand_id . '-' . $product->manufacture_id;

            if (isset($assign_keys[$product_key])) return true;
        }
        foreach ($product_guarantees as $product) {
            $product_key = $product->product->brand_id . '-' . $product->product->manufacture_id;

            if (isset($assign_keys[$product_key])) return true;
        }
        foreach ($promotions as $product) {
            $product_key = $product->product->brand_id . '-' . $product->product->manufacture_id;

            if (isset($assign_keys[$product_key])) return true;
        }
        foreach ($product_discrepancies as $product) {
            $product_key = $product->product->brand_id . '-' . $product->product->manufacture_id;

            if (isset($assign_keys[$product_key])) return true;
        }
        return false;
    }

    public function canView() {
        if (auth()->user()->hasAnyPermission(['Xem hợp đồng mua hàng nhập khẩu theo tổng công ty', 'Xem hợp đồng mua hàng nhập khẩu theo công ty'])) return true;
        $products = $this->products;
        $product_guarantees = $this->product_guarantees;
        $product_discrepancies = $this->product_discrepancies;
        $promotions = $this->promotions;
        $assign_histories = AssignHistory::query()
            ->where('company_id', Auth::user()->info->company_id)
            ->where('buy_employee_id', Auth::user()->id)
            ->whereNull('employee_date_to')
            ->get();

        $assign_keys = $assign_histories->mapWithKeys(function ($item) {
            return [$item->brand_id . '-' . $item->manufactures_id => true];
        })->toArray();

        foreach ($products as $product) {
            $product_key = $product->brand_id . '-' . $product->manufacture_id;

            if (isset($assign_keys[$product_key])) return true;
        }
        foreach ($product_guarantees as $product) {
            $product_key = $product->product->brand_id . '-' . $product->product->manufacture_id;

            if (isset($assign_keys[$product_key])) return true;
        }
        foreach ($promotions as $product) {
            $product_key = $product->product->brand_id . '-' . $product->product->manufacture_id;

            if (isset($assign_keys[$product_key])) return true;
        }
        foreach ($product_discrepancies as $product) {
            $product_key = $product->product->brand_id . '-' . $product->product->manufacture_id;

            if (isset($assign_keys[$product_key])) return true;
        }
        if (Auth::user()->id == $this->first_approver_id && $this->status != 3) return true;
        if (Auth::user()->can('Duyệt hợp đồng mua hàng nhập khẩu') && $this->status != 3 && $this->status != 4) return true;
        return false;
    }

    public function canApprove() {
        return Auth::user()->can('Duyệt hợp đồng mua hàng nhập khẩu') && $this->status == 2;
    }

    public function canShowAction() {
        return $this->status == self::DA_DUYET || $this->status == self::DA_HUY;
    }

    public function canReOrder() {
        return Auth::user()->id == $this->created_by && $this->status == 1;
    }

    public function canCancel() {
        return Auth::user()->id == $this->approver_id && $this->status == 1 && !$this->has_arrived_notify;
    }

    public function canChooseDetailToReceiveStock() {
        return Auth::user()->id == $this->created_by && $this->status == 1 && !$this->has_arrived_notify;
    }

    public function getHasArrivedNotifyAttribute() {
        return ProductArrivedNotifyProductDetail2::where('buy_contract2_id', $this->id)->first();
    }

    public function syncCosts($costs) {
        if ($costs) {
            $exists = array_filter(array_map("getId", $costs));
            BuyContractCost::where('buy_contract2_id', '=', $this->id)
                ->whereNotIn('id', $exists)
                ->delete();
            foreach ($costs as $c) {
                $cost = null;
                if (isset($c['id'])) {
                    $cost = BuyContractCost::where('buy_contract2_id', $this->id)
                        ->where('id', $c['id'])->first();
                }
                if (!$cost) {
                    $cost = new BuyContractCost();
                    $cost->buy_contract2_id = $this->id;
                }
                $cost->cost_id = $c['cost_id'];
                $cost_obj = Cost::where('id', $c['cost_id'])->where('type', Cost::NCC_QUOC_TE)->firstOrFail();
                $cost->name = $cost_obj->name;
                $cost->value = $c['value'] ?? 0;
                $cost->discount_value = $c['discount_value'] ?? 0;
                $cost->value_after_discount = $c['value_after_discount'] ?? 0;
                if (isset($c['attachment'])) {
                    $file = $c['attachment'];
                    $s3Client = new CmcS3Helper();
                    $attach = $s3Client->putFile($file, 'buy_contract_costs');
                    if ($attach) $cost->attachment = $attach;
                }
                $cost->save();
            }
        } else {
            BuyContractCost::where('buy_contract2_id', '=', $this->id)->delete();
        }
    }

    public function send() {
        Notification::sendNotifyWithPermission('Duyệt hợp đồng mua hàng nhập khẩu',route("buyContract2.show", $this->id, false),
            $this->employee_create->fullname." đã gửi hợp đồng đặt hàng <b>".$this->code."</b>",
            $this->created_by
        );
    }


    public static function getForSelect($status = 1) {
        return self::where('status', $status)
            ->select(['id', 'code', 'supplier_id'])
            ->orderBy('created_at', 'DESC')
            ->get();
    }

    public static function getContractForSelect()
    {
        return self::where('status', 1)
            ->select(['id', 'code', 'supplier_id'])
            ->where('type', BuyContract2::HOP_DONG)
            ->orderBy('created_at', 'DESC')
            ->get();
    }

    public function syncDetails($products) {
        BuyContractProductDetail2::query()->where('buy_contract2_id', $this->id)->delete();
        BuyContractProduct2::query()->where('parent_id', $this->id)->delete();
        $json = new stdClass();
        $json->success = true;
        if (isset($products)) {
            foreach($products as $p) {
                $product = new BuyContractProduct2();
                $request_product = Product::find($p['product_id']);
                $product->parent_id = $this->id;
                $product->purchase_invoice_product_id = $p['purchase_invoice_product_id'];
                $product->pi_number = $p['pi_number'];
                $product->pi_date = $p['pi_date'];
                $product->product_id = $p['product_id'];
                $product->product_name = $request_product->english_name;
                $product->model_id = $request_product->model_id;
                $product->model_name = $request_product->model->name;
                $product->all_barcodes = $request_product->all_barcodes;
                $product->unit_id = $p['unit_id'];
                $product->unit_name = $p['unit_name'];
                $product->brand_id = $request_product->brand_id;
                $product->brand_name = $request_product->brand->name;
                $product->manufacture_id = $request_product->manufacture_id;
                $product->manufacture_name = $request_product->manufacture->name;
                $product->origin_id = $request_product->origin_id;
                $product->origin_name = $request_product->origin->name;
                $product->product_code = $request_product->code;
                $product->qty = $p['qty'];
                $product->available_qty = $p['qty'];
                $product->guarantee = setDefault($p, 'guarantee');
                $product->note = isset($p['note']) ? $p['note'] : null;
                $product->save();
                foreach($p['details'] as $d) {
                    $purchase_invoice_customer = PurchaseInvoiceProductDeliveryCustomer::query()->findOrFail($d['purchase_invoice_customer_id']);
                    if ($purchase_invoice_customer) {
                        $purchase_invoice = $purchase_invoice_customer->purchase_invoice;
                        if ($purchase_invoice->status != PurchaseInvoice::DA_DUYET) {
                            $json->success = false;
                            $json->message = 'Hợp đồng có PI chưa được duyệt';
                        }
                    }
                    $detail = new BuyContractProductDetail2();
                    $detail->parent_id = $product->id;
                    $detail->buy_contract2_id = $this->id;
                    $detail->order_request_detail2_id = $d['order_request_detail2_id'] ?? null;
                    $detail->purchase_invoice_customer_id = $d['purchase_invoice_customer_id'] ?? null;
                    $detail->order_request2_id = $d['order_request2_id'] ?? null;
                    $detail->customer_id = $d['customer_id'] ?? null;
                    $customer = Customer::query()->find($detail->customer_id);
                    $detail->customer_name = $customer->fullname ?? null;
                    $detail->product_id = $product->product_id;
                    $detail->unit_id = $product->unit_id;
                    $detail->qty = $d['qty'];
                    $detail->available_qty = $d['qty'];
                    $detail->delivery_expected_time_pi = $d['delivery_expected_time_pi'];
                    $detail->delivery_expected_time = $d['delivery_expected_time'];
                    $detail->expected_time = $d['expected_time'] ?? null;
                    $detail->expected_port = $d['expected_port'] ?? null;
                    $detail->price = $d['price'] ?? 0;
                    $detail->price_pi = $d['price_pi'] ?? 0;
                    $detail->method = $d['method'] ?? null;
                    $detail->group_end_port_id = $d['group_end_port_id'] ?? null;
                    $detail->request_note = $d['request_note'] ?? null;
                    $detail->date_needed = $d['date_needed'] ?? null;
                    $detail->type = $d['type'] ?? null;
                    $detail->save();
                    $order_request_detail2 = OrderRequestProductDetail2::query()->find($detail->order_request_detail2_id);
                    if ($order_request_detail2) {
                        $root_order_request_detail = $order_request_detail2->root_detail;
                        $root_order_request_detail->status = RootOrderRequestProductDetail::DA_LAP_HOP_DONG;
                        if ($this->status == BuyContract2::CHO_DUYET) {
                            // luu lich su ngay du kien hang ve
                            OrderRequestDetailHistory::saveDataOrder2('delivery_expected_time', $root_order_request_detail->id, $detail->delivery_expected_time, BuyContract2::class);
                            OrderRequestDetailHistory::saveDataOrder2('expected_port', $root_order_request_detail->id, $detail->expected_port, BuyContract2::class);
                            OrderRequestDetailHistory::saveDataOrder2('expected_time', $root_order_request_detail->id, $detail->expected_time, BuyContract2::class);

                            // lưu ngày dự kiến giao hang, về cảng, về kho
                            $root_order_request_detail->delivery_expected_time = $detail->delivery_expected_time;
                            $root_order_request_detail->expected_port = $detail->expected_port;
                            $root_order_request_detail->expected_time = $detail->expected_time;
                            // lưu ngày gửi duyệt hợp đồng
                            $root_order_request_detail->send_contract_date = Carbon::now();
                        }
                        $root_order_request_detail->save();
                    }


                    if ($this->status == BuyContract2::CHO_DUYET) {
                        // nếu số tiền lớn hơn trên PI thì lưu log ghi lỗi
                        if ($detail->price > $detail->price_pi) {
                            $purchase_invoice = PurchaseInvoice::query()->where('pi_number', $product->pi_number)->first();

                            $mistake = new MistakeProcessLog();
                            $mistake->employee_id = $this->created_by;
                            $mistake->action_name = 'Sửa giá';
                            $mistake->objectable_id = $purchase_invoice->id;
                            $mistake->objectable_type = PurchaseInvoice::class;
                            $mistake->save();
                        }
                        // cập nhật số lượng đã tạo hợp đồng về PI
                        $pi_customer = PurchaseInvoiceProductDeliveryCustomer::query()->where('id', $detail->purchase_invoice_customer_id)->first();
                        $pi_customer->contracted_qty += $detail->qty;
                        $pi_customer->save();
                    }

                }
            }
        }

        return $json;
    }

    public function syncShippings($shippings) {
        OrderShipping::where('buy_contract2_id', $this->id)->delete();
        if ($shippings) {
            foreach($shippings as $index => $e) {
                $item = new OrderShipping();
                $item->buy_contract2_id = $this->id;
                $item->condition_id = $e['condition_id'];
                $item->address = $e['address'] ?? '';
                $item->start_port_id = $e['start_port_id'] ?? null;
                $item->end_port_id = $e['end_port_id'] ?? null;
                $item->time = $e['time'];
                $item->method = $e['method'];
                $item->group_end_port_id = $e['group_end_port_id'];
                $item->products = $e['products'] ?? null;
                $item->save();
            }
        }
    }

    public function syncPromotions($promotions) {
        BuyContract2Promotion::where('buy_contract2_id', $this->id)->delete();
        if ($promotions) {
            foreach($promotions as $pro) {
                $product = Product::find($pro['product_id']);
                $unit = Unit::find($pro['unit_id']);
                $p = new BuyContract2Promotion();
                $p->buy_contract2_id = $this->id;
                $p->product_id = $product->id;
                $p->product_name = $product->english_name;
                $p->unit_id = $unit->id;
                $p->unit_name = $unit->english_name;
                $p->model_id = $product->model_id;
                $p->model_name = $product->model->name;
                $p->product_code = $product->code;
                $p->all_barcodes = $product->all_barcodes;
                $p->qty = $pro['qty'];
                $p->price = $pro['price'];
                $p->price_after_discount = $pro['price_after_discount'];
                $p->amount = $p->qty * $p->price;
                $p->amount_after_discount = $p->qty * $p->price_after_discount;
                $p->customs_declaration = $pro['customs_declaration'];
                $p->pi_promotion_id = $pro['pi_promotion_id'] ?? null;
                $p->pi_number = $pro['pi_number'] ?? '';
                $p->pi_date = $pro['pi_date'] ?? null;
                $p->pi_id = $pro['pi_id'] ?? null;
                $p->delivery_expected_time = $pro['delivery_expected_time'] ?? null;
                $p->expected_time = $pro['expected_time'] ?? null;
                $p->expected_port = $pro['expected_port'] ?? null;
                $p->method = $pro['method'] ?? null;
                $p->guarantee = $pro['guarantee'] ?? null;
                $p->group_end_port_id = $pro['group_end_port_id'] ?? null;
                $p->save();

                if ($this->status == 2 && $p->pi_promotion) {
                    $pi_promotion = $p->pi_promotion;
                    $pi_promotion->contracted_qty = $p->qty;
                    $pi_promotion->save();
                }
            }
        }
    }

    public function syncProductGuarantees($product_guarantees) {
        BuyContract2ProductGuarantee::where('buy_contract2_id', $this->id)->delete();
        if ($product_guarantees) {
            foreach($product_guarantees as $pro) {
                $product = Product::find($pro['product_id']);
                $unit = Unit::find($pro['unit_id']);
                $p = new BuyContract2ProductGuarantee();
                $p->buy_contract2_id = $this->id;
                $p->product_id = $product->id;
                $p->product_name = $product->english_name;
                $p->unit_id = $unit->id;
                $p->unit_name = $unit->english_name;
                $p->model_id = $product->model_id;
                $p->model_name = $product->model->name;
                $p->product_code = $product->code;
                $p->all_barcodes = $product->all_barcodes;
                $p->qty = $pro['qty'];
                $p->price = $pro['price'];
                $p->price_after_discount = $pro['price_after_discount'];
                $p->amount = $p->qty * $p->price;
                $p->amount_after_discount = $p->qty * $p->price_after_discount;
                $p->firm_warranty_confirm_item_id = $pro['firm_warranty_confirm_item_id'] ?? null;
                $p->firm_warranty_confirm_id = $pro['firm_warranty_confirm_id'] ?? null;
                $p->firm_warranty_confirm_code = $pro['firm_warranty_confirm_code'] ?? null;
                $p->delivery_expected_time = $pro['delivery_expected_time'] ?? null;
                $p->expected_time = $pro['expected_time'] ?? null;
                $p->expected_port = $pro['expected_port'] ?? null;
                $p->method = $pro['method'] ?? null;
                $p->guarantee = $pro['guarantee'] ?? null;
                $p->group_end_port_id = $pro['group_end_port_id'] ?? null;
                $p->customs_declaration = $pro['customs_declaration'];
                $p->save();

                if ($this->status == 2 && $p->firm_warranty_confirm_item) {
                    $firm_warranty_confirm_item = $p->firm_warranty_confirm_item;
                    $firm_warranty_confirm_item->contracted_qty = $p->qty;
                    $firm_warranty_confirm_item->save();
                }
            }
        }
    }

    public function syncProductDiscrepancies($product_discrepancies) {
        BuyContract2ProductDiscrepancy::where('buy_contract2_id', $this->id)->delete();
        if ($product_discrepancies) {
            foreach($product_discrepancies as $pro) {
                $product = Product::find($pro['product_id']);
                $unit = Unit::find($pro['unit_id']);
                $p = new BuyContract2ProductDiscrepancy();
                $p->buy_contract2_id = $this->id;
                $p->product_id = $product->id;
                $p->product_name = $product->english_name;
                $p->unit_id = $unit->id;
                $p->unit_name = $unit->english_name ?? $unit->name;
                $p->model_id = $product->model_id;
                $p->model_name = $product->model->name;
                $p->product_code = $product->code;
                $p->all_barcodes = $product->all_barcodes;
                $p->qty = $pro['qty'];
                $p->price = $pro['price'];
                $p->price_after_discount = $pro['price_after_discount'];
                $p->amount = $p->qty * $p->price;
                $p->amount_after_discount = $p->qty * $p->price_after_discount;
                $p->idhipp_id = $pro['idhipp_id'] ?? null;
                $p->idhi_id = $pro['idhi_id'] ?? null;
                $p->idhi_code = $pro['idhi_code'] ?? null;
                $p->delivery_expected_time = $pro['delivery_expected_time'] ?? null;
                $p->expected_time = $pro['expected_time'] ?? null;
                $p->expected_port = $pro['expected_port'] ?? null;
                $p->method = $pro['method'] ?? null;
                $p->guarantee = $pro['guarantee'] ?? null;
                $p->group_end_port_id = $pro['group_end_port_id'] ?? null;
                $p->customs_declaration = $pro['customs_declaration'];
                $p->save();

                if ($this->status == 2 && $p->inventory_discrepancy_handling_import_product_plan) {
                    $inventory_discrepancy_handling_import_product_plan = $p->inventory_discrepancy_handling_import_product_plan;
                    $inventory_discrepancy_handling_import_product_plan->contracted_qty = $p->qty;
                    $inventory_discrepancy_handling_import_product_plan->save();
                }
            }
        }
    }

    public function syncFastDeliveries($deliveries) {
        BuyContract2FastDelivery::query()->where('buy_contract2_id', $this->id)->delete();
        BuyContract2FastDeliveryCustomer::query()->where('buy_contract2_id', $this->id)->delete();
        BuyContract2FastDeliveryCustomerProduct::query()->where('buy_contract2_id', $this->id)->delete();
        if ($deliveries) {
            foreach($deliveries as $d) {
                $delivery = new BuyContract2FastDelivery();
                $delivery->buy_contract2_id = $this->id;
                $delivery->employee_id = $d['employee_id'];
                $delivery->employee_code = $d['employee_code'] ?? null;
                $delivery->employee_name = $d['employee_name'] ?? null;
                $delivery->amount = $d['amount'] ?? 0;
                $delivery->save();
                foreach($d['customers'] as $c) {
                    $customer = new BuyContract2FastDeliveryCustomer();
                    $customer->buy_contract2_id = $this->id;
                    $customer->buy_contract2_fast_delivery_id = $delivery->id;
                    $customer->customer_id = $c['customer_id'] ?? null;
                    $customer->customer_code = $c['customer_code'] ?? null;
                    $customer->customer_name = $c['customer_name'] ?? null;
                    $customer->amount = $c['amount'] ?? 0;
                    if (isset($c['attachment'])) {
                        if (is_object($c['attachment']) && get_class($c['attachment']) == UploadedFile::class) {
                            $s3Client = new CmcS3Helper();
                            $file = $c['attachment'];
                            $result = $s3Client->putFile($file, 'buy_contract2_fast_deliveries');
                            if ($result) $customer->attachment = $result;
                        } else {
                            $customer->attachment = $c['attachment'];
                        }

                    }
                    $customer->save();
                    foreach($c['products'] as $p) {
                        $product = new BuyContract2FastDeliveryCustomerProduct();
                        $product->buy_contract2_id = $this->id;
                        $product->buy_contract2_fast_delivery_id = $delivery->id;
                        $product->buy_contract2_fast_delivery_customer_id = $customer->id;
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
}
