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
use Illuminate\Support\Facades\Redis;
use App\Employee;
use App\Model\Common\Company;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Order\AssignDepartmentBallot\AssignHistory;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductImport;
use \Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use \stdClass;
use \NumberFormatter;

class InlandBuyContractNew extends BaseModel
{

    // type
    const HOP_DONG_TU_DO = 1;
    const HOP_DONG_HANG = 2;
    const DON_HANG = 3;
    const PL = 4;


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
                if (!$model->company_id) {
                    $model->company_id = \Auth::user()->info->company_id;
                }
                if (!$model->department_id) {
                    $model->department_id = \Auth::user()->info->department_id;
                }
                if (!$model->part_id) {
                    $model->part_id = \Auth::user()->info->part_id;
                }
                $model->save();
            }
        });
    }

    public function products() {
        return $this->hasMany('App\Model\Order\InlandBuyContractNewProduct', 'parent_id', 'id');
    }

    public function product_details () {
        return $this->hasMany(InlandBuyContractNewProductDetail::class, 'inland_buy_contract_new_id', 'id');
    }

    public function payments() {
        return $this->hasMany('App\Model\Order\InlandBuyContractNewPayment', 'inland_buy_contract_new_id', 'id');
    }

	public function shippings() {
        return $this->hasMany(InlandBuyContractNewDelivery::class, 'inland_buy_contract_new_id', 'id');
    }

    public function costs() {
        return $this->hasMany('App\Model\Order\InlandBuyContractNewCost', 'inland_buy_contract_new_id', 'id');
    }

    public function approver() {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

    public function supplier() {
        return $this->belongsTo('App\Model\Sale\Supplier', 'supplier_id', 'id');
    }

    public function annex_additions() {
        return $this->hasMany(InlandBuyContractNew::class, 'parent_id', 'id');
    }



    public function promotions() {
        return $this->hasMany(InlandBuyContractNewPromotion::class, 'inland_buy_contract_new_id', 'id');
    }

    public function fast_deliveries() {
        return $this->hasMany(InlandBuyContractNewFastDelivery::class, 'inland_buy_contract_new_id', 'id');
    }

    public function signer() {
        return $this->belongsTo(Employee::class, 'signer_id', 'id');
    }

    public function getLinkAttribute()
    {
        return '<a href="' . route('inlandBuyContractNew.show', $this->id) . '" title="Xem" target="_blank">' . $this->code . '</a>';
    }

    public function generateCode()
    {
        $this->code = "DHNT-" . generateCode(6, $this->id);
        $this->save();
    }

    public function getDataForBillPaymentRequest($request)
    {
        $status = true;
        $message = '';
        $result = 0;
        $supplier_id = $request->supplier_id;
        $account = Account::query()->where('identify_number', 3311)->first();

        $account_details = AccountDetail::query()->where('contractable_id', $this->id)->where('contractable_type', InlandBuyContractNew::class)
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
                    $q->select(['inland_buy_contract_new_products.*', 'pi.id as pi_id'])->with([
                        'details' => function($q1) {
                            $q1->with([
                                'inland_purchase_invoice_customer',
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
                    ])->leftJoin('inland_purchase_invoices as pi', 'pi.pi_number', '=', 'inland_buy_contract_new_products.pi_number');
                },
                'payments',
                'fast_deliveries' => function ($q) {
                    $q->with(['customers.products']);
                },
                'promotions.product',
				'shippings',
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
            $promotion->customs_declaration = (bool)$promotion->customs_declaration;
        }
        foreach($result->shippings as $shipping) {
            $shipping->products = json_decode($shipping->products);
        }
        return $result;
    }

    public static function getDataForEdit($id) {
        $result = self::where('id', $id)
            ->with([
                'products' => function($q) {
                    $q->with([
                        'details' => function($q1) {
                            $q1->with([
                                'inland_purchase_invoice_customer',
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
				'shippings',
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
            $promotion->customs_declaration = (bool)$promotion->customs_declaration;
        }
        foreach($result->shippings as $shipping) {
            $shipping->products = json_decode($shipping->products);
        }

        return $result;
    }

    public static function getDataForProductArrived($id) {
        $object = self::where('id', $id)
            ->with([
                'products' => function($q) {
                    $q->whereRaw('qty - arrived_qty > 0')->where('status', 1)->with([
                        'details' => function($q1) {
                            $q1->whereRaw('qty - arrived_qty > 0')->where('status', 1)->with([
                                'inland_purchase_invoice_customer',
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
                'promotions.product',
                'supplier' => function($q) {
                    $q->with([
                        'deputies',
                        'supplier_banks'
                    ]);
                }
            ])
            ->first();
        $products = $object->products;

        foreach ($products as $product) {
            foreach ($product->details as $detail) {
                $detail->contract_qty = $detail->qty - $detail->arrived_qty;
                $detail->qty = $detail->qty - $detail->arrived_qty;
            }
        }
        $promotions = $object->promotions;
        foreach ($promotions as $promotion) {
            $promotion->contract_qty = $promotion->qty - $promotion->arrived_qty;
            $promotion->qty = $promotion->qty - $promotion->arrived_qty;
        }
        $object->products = $products;
        $object->promotions = $promotions;

        return $object;
    }

    public static function getDataAnnexAdditionForInvoice($id) {
        $annex_additions = self::where('parent_id', $id)
        ->with([
            'products' => function($q) {
                $q->whereRaw('available_qty > 0')->where('status', 1)->with([
                    'details' => function($q1) {
                        $q1->whereRaw('available_qty > 0')->where('status', 1)->with([
                            'inland_purchase_invoice_customer',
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
            'shippings',
            'costs',
            'supplier' => function($q) {
                $q->with([
                    'deputies',
                    'supplier_banks'
                ]);
            }
        ])->get();
        foreach ($annex_additions as $annex_addition) {
            foreach($annex_addition->promotions as $promotion) {
                $productData = $promotion->product->data;
                $promotion->units = $productData['units'];
                $promotion->customs_declaration = (bool)$promotion->customs_declaration;
            }
        }
        return $annex_additions;
    }

    public function getPrintDataAttribute() {
        $result = [];
        $result['SO_HOP_DONG'] = $this->code;
        $result['HOP_DONG_GOC'] = $this->parent_contract ? $this->parent_contract->code : '';
        $result['NHA_CUNG_CAP'] = $this->supplier_name;
//        $result['DIA_CHI_NCC'] = $this->supplier_address;
        $result['DIA_CHI_NCC'] = $this->supplier->address ?? '';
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
//        $result['CHI_TIET_HOP_DONG'] = $this->lang == 'vi' ? $this->product_table : $this->english_product_table;
        $result['CHI_TIET_HOP_DONG'] = $this->product_table;
        $result['CHI_TIET_HOP_DONG_THU_GON'] = $this->product_table_short;
        $result['DON_VI_TIEN'] = $this->currency;
        $result['MST_CONG_TY'] = $this->employee_create->info->company->tax_code;
        $result['SDT_CONG_TY'] = $this->employee_create->info->company->phone;
        $result['STK_CONG_TY'] = $this->company_account_number;
        $result['NGAN_HANG_CONG_TY'] = $this->company_bank_name." - ".$this->company_bank_branch;
        $result['GIA_TRI_HOP_DONG'] = formatCurrency($this->payed_cost);
        $result['BANG_CHU'] = ucfirst(convertNumberToWords($this->payed_cost));
        $result['NGAY'] = date('d/m/Y');
        $result['PAYMENT'] = $this->payment_method;
        return $result;
    }

    public function getPaymentMethodAttribute() {
        $paymentCount = count($this->payments);
        if($paymentCount > 1) {
            $locale = 'en_US';
//            $nf = new NumberFormatter($locale, NumberFormatter::ORDINAL);
            $result = 'The payment of contract will be made separately as following:';
            foreach($this->payments as $index => $payment) {
//                $indexText = $nf->format($index + 1);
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

        $check = false;
        foreach ($products as $item) {
            if($item->all_barcodes) {
                $check = true;
                break;
            }
        }

        foreach ($products as $index => $product) {
            $details = $product->details;
            $rowspan = $details->count();
            $shiftDetail = $details->shift();

            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center" rowspan="'.$rowspan.'">'.($index + 1).'</td>';
            $data = $data.'<td rowspan="'.$rowspan.'">'.$product->product_name.'</td>';
            $data = $data.'<td style="vertical-align: top" rowspan="'.$rowspan.'">'.$product->model_name.'</td>';
            if($check) $data = $data.'<td style="vertical-align: top" rowspan="'.$rowspan.'">'.$product->all_barcodes.'</td>';
            $data = $data.'<td style="vertical-align: top" rowspan="'.$rowspan.'">'.$product->brand_name.'</td>';
            $data = $data.'<td style="vertical-align: top" rowspan="'.$rowspan.'">'.$product->manufacture_name.'</td>';

            $data = $data.'<td>'.$shiftDetail->customer_name.'</td>';
            $data = $data.'<td style="vertical-align: top; text-align: center">'.formatCurrency($shiftDetail->qty). ' '. $product->unit_name .'</td>';
            $data = $data.'<td style="vertical-align: top; text-align: center">'.formatCurrency($shiftDetail->price_pi).'</td>';
            $data = $data.'<td style="vertical-align: top; text-align: center">'.formatCurrency($shiftDetail->qty * $shiftDetail->price_pi).'</td>';
            $data = $data.'</tr>';

            if($details->count()) {
                foreach ($details as $detail) {
                    $data = $data.'<tr>';
                    $data = $data.'<td>'.$detail->customer_name.'</td>';
                    $data = $data.'<td style="vertical-align: top; text-align: center">'.formatCurrency($detail->qty). ' '. $product->unit_name .'</td>';
                    $data = $data.'<td style="vertical-align: top; text-align: center">'.formatCurrency($detail->price_pi).'</td>';
                    $data = $data.'<td style="vertical-align: top; text-align: center">'.formatCurrency($detail->qty * $detail->price_pi).'</td>';
                    $data = $data.'</tr>';
                }
            }

        }

        if($check) {
            $rowspan = 0;
        } else $rowspan = 1;


        $summary = '<tr>
            <td colspan="'.(9 - $rowspan).'" style="text-align: center"><b>Thành tiền</b></td>
            <td style="text-align: right">'.formatCurrency($this->total_product_cost, 2).'</td>
        </tr>';
        foreach ($this->costs as $c) {
            $summary .= '<tr>
                <td colspan="'.(9 - $rowspan).'" style="text-align: center"><b>'.$c->name.'</b></td>
                <td style="text-align: right">'.formatCurrency($c->value, 2).'</td>
            </tr>';
        }

        if ($this->total_vat_cost > 0) {
            $summary .= '<tr>
                <td colspan="'.(9 - $rowspan).'" style="text-align: center"><b>VAT</b></td>
                <td style="text-align: right">'.formatCurrency($this->total_vat_cost, 2).'</td>
            </tr>';
        }
        $summary .= '<tr>
            <td colspan="'.(9 - $rowspan).'" style="text-align: center"><b>Tổng thanh toán</b></td>
            <td style="text-align: right">'.formatCurrency($this->payed_cost, 2).'</td>
        </tr>';

        $tdOrderCode = '';
        if($check) {
            $tdOrderCode = '<td style="text-align: center" rowspan="2"><b>Code đặt hàng</b></td>';
        }

        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center" rowspan="2"><b>Hàng hóa</b></td>
                    <td style="text-align: center" rowspan="2"><b>Model</b></td>
                   '.$tdOrderCode.'
                    <td style="text-align: center" rowspan="2"><b>Thương hiệu</b></td>
                    <td style="text-align: center" rowspan="2"><b>Hãng sản xuất</b></td>
                    <td style="text-align: center" colspan="4"><b>Chi tiết</b></td>
                </tr>
                <tr>
                    <td style="text-align: center"><b>Khách hàng</b></td>
                    <td style="text-align: center"><b>Số lượng</b></td>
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

    public function getProductTableShortAttribute() {
        $data = '';
        $products = $this->products;

        $check = false;
        foreach ($products as $item) {
            if($item->all_barcodes) {
                $check = true;
                break;
            }
        }

        foreach ($products as $index => $product) {
            $details = $product->details;
            $rowspan = $details->count();
            $shiftDetail = $details->shift();

            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center" rowspan="'.$rowspan.'">'.($index + 1).'</td>';
            $data = $data.'<td rowspan="'.$rowspan.'">'.$product->product_name.'</td>';
            $data = $data.'<td style="vertical-align: top" rowspan="'.$rowspan.'">'.$product->model_name.'</td>';
            if($check) $data = $data.'<td style="vertical-align: top" rowspan="'.$rowspan.'">'.$product->all_barcodes.'</td>';

            if($shiftDetail) {
                $data = $data.'<td>'.$shiftDetail->customer_name.'</td>';
                $data = $data.'<td style="vertical-align: top; text-align: center">'.formatCurrency($shiftDetail->qty). ' '. $product->unit_name .'</td>';
                $data = $data.'<td style="vertical-align: top; text-align: center">'.formatCurrency($shiftDetail->price_pi).'</td>';
                $data = $data.'<td style="vertical-align: top; text-align: center">'.formatCurrency($shiftDetail->qty * $shiftDetail->price_pi).'</td>';
                $data = $data.'</tr>';
            }


            if($details->count()) {
                foreach ($details as $detail) {
                    $data = $data.'<tr>';
                    $data = $data.'<td>'.$detail->customer_name.'</td>';
                    $data = $data.'<td style="vertical-align: top; text-align: center">'.formatCurrency($detail->qty). ' '. $product->unit_name .'</td>';
                    $data = $data.'<td style="vertical-align: top; text-align: center">'.formatCurrency($detail->price_pi).'</td>';
                    $data = $data.'<td style="vertical-align: top; text-align: center">'.formatCurrency($detail->qty * $detail->price_pi).'</td>';
                    $data = $data.'</tr>';
                }
            }

        }

        if($check) {
            $rowspan = 0;
        } else $rowspan = 1;

        $summary = '<tr>
            <td colspan="'.(9 - $rowspan).'" style="text-align: center"><b>Thành tiền</b></td>
            <td style="text-align: right">'.formatCurrency($this->total_product_cost, 2).'</td>
        </tr>';
        foreach ($this->costs as $c) {
            $summary .= '<tr>
                <td colspan="'.(9 - $rowspan).'" style="text-align: center"><b>'.$c->name.'</b></td>
                <td style="text-align: right">'.formatCurrency($c->value, 2).'</td>
            </tr>';
        }

        if ($this->total_vat_cost > 0) {
            $summary .= '<tr>
                <td colspan="'.(9 - $rowspan).'" style="text-align: center"><b>VAT</b></td>
                <td style="text-align: right">'.formatCurrency($this->total_vat_cost, 2).'</td>
            </tr>';
        }
        $summary .= '<tr>
            <td colspan="'.(9 - $rowspan).'" style="text-align: center"><b>Tổng thanh toán</b></td>
            <td style="text-align: right">'.formatCurrency($this->payed_cost, 2).'</td>
        </tr>';

        $tdOrderCode = '';
        if($check) {
            $tdOrderCode = '<td style="text-align: center" rowspan="2"><b>Code đặt hàng</b></td>';
        }

        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center" rowspan="2"><b>Hàng hóa</b></td>
                    <td style="text-align: center" rowspan="2"><b>Model</b></td>
                   '.$tdOrderCode.'
                    <td style="text-align: center" colspan="4"><b>Chi tiết</b></td>
                </tr>
                <tr>
                    <td style="text-align: center"><b>Khách hàng</b></td>
                    <td style="text-align: center"><b>Số lượng</b></td>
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

    public function getEnglishProductTableAttribute() {
        $data = '';
        $products = $this->products;
        foreach ($products as $index => $product) {
            $rowspan = $product->details()->count();
            $details = $product->details;
            $shiftDetail = $details->shift();

            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center" rowspan="'.$rowspan.'">'.($index + 1).'</td>';
            $data = $data.'<td style="vertical-align: top" rowspan="'.$rowspan.'">'.$product->model_name.'</td>';
            $data = $data.'<td rowspan="'.$rowspan.'">'.$product->product_name.'</td>';
            $data = $data.'<td style="vertical-align: top" rowspan="'.$rowspan.'">'.$product->all_barcodes.'</td>';
            $data = $data.'<td style="vertical-align: top" rowspan="'.$rowspan.'">'.$product->brand_name.'</td>';
            $data = $data.'<td style="vertical-align: top" rowspan="'.$rowspan.'">'.$product->manufacture_name.'</td>';
            $data = $data.'<td style="vertical-align: top" rowspan="'.$rowspan.'">'.$product->unit_name.'</td>';

            $data = $data.'<td>'.$shiftDetail->customer_name.'</td>';
            $data = $data.'<td style="vertical-align: top; text-align: center">'.formatCurrency($shiftDetail->qty).'</td>';
            $data = $data.'<td style="vertical-align: top; text-align: center">'.formatCurrency($shiftDetail->price_pi).'</td>';
            $data = $data.'<td style="vertical-align: top; text-align: center">'.formatCurrency($shiftDetail->qty * $shiftDetail->price_pi).'</td>';
            $data = $data.'</tr>';

            if($details->count()) {
                foreach ($details as $detail) {
                    $data = $data.'<tr>';
                    $data = $data.'<td>'.$detail->customer_name.'</td>';
                    $data = $data.'<td style="vertical-align: top; text-align: center">'.formatCurrency($detail->qty).'</td>';
                    $data = $data.'<td style="vertical-align: top; text-align: center">'.formatCurrency($detail->price_pi).'</td>';
                    $data = $data.'<td style="vertical-align: top; text-align: center">'.formatCurrency($detail->qty * $detail->price_pi).'</td>';
                    $data = $data.'</tr>';
                }
            }

        }
        $summary = '<tr>
            <td colspan="10" style="text-align: center"><b>TOTAL</b></td>
            <td style="text-align: right">'.formatCurrency($this->total_product_cost, 2).'</td>
        </tr>';


        foreach ($this->costs as $c) {
            $summary .= '<tr>
                <td colspan="10" style="text-align: center"><b>'.$c->name.'</b></td>
                <td style="text-align: right">'.formatCurrency($c->value, 2).'</td>
            </tr>';
        }
        if ($this->vat_cost > 0) {
            $summary .= '<tr>
                <td colspan="10" style="text-align: center"><b>VAT</b></td>
                <td style="text-align: right">'.formatCurrency($this->vat_cost, 2).'</td>
            </tr>';
            $summary .= '<tr>
                <td colspan="10" style="text-align: center"><b>TOTAL WITH VAT</b></td>
                <td style="text-align: right">'.formatCurrency($this->payed_cost, 2).'</td>
            </tr>';
        }
        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center" rowspan="2"><b>No</b></td>
                    <td style="text-align: center" rowspan="2"><b>Model</b></td>
                    <td style="text-align: center" rowspan="2"><b>Description</b></td>
                    <td style="text-align: center" rowspan="2"><b>Order Code</b></td>
                    <td style="text-align: center" rowspan="2"><b>Brand</b></td>
                    <td style="text-align: center" rowspan="2"><b>Manufacturer</b></td>
                    <td style="text-align: center" rowspan="2"><b>Unit</b></td>
                    <td style="text-align: center" colspan="4"><b>Details</b></td>

                </tr>
                <tr>
                    <td style="text-align: center"><b>Customer</b></td>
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
            $parent_ids = InlandBuyContractNewProduct::where('brand_id', $item->brand_id)->where('manufacture_id', $item->manufactures_id)->pluck('parent_id')->toArray();
            $promotion_parent_ids = InlandBuyContractNewPromotion::whereHas('product', function($sql) use ($item) {
                $sql->where('brand_id', $item->brand_id)->where('manufacture_id', $item->manufactures_id);
            })->pluck('inland_buy_contract_new_id')->toArray();
            foreach ($parent_ids as $parent_id) {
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

        if ($request->type == 'rule_contract') {
            $permissions = [
                'is_all_company' => auth()->user()->can('Xem đơn hàng nguyên tắc trong nước theo tổng công ty'),
                'is_company' => auth()->user()->can('Xem đơn hàng nguyên tắc trong nước theo công ty'),
                'is_department' => auth()->user()->can('Xem đơn hàng nguyên tắc trong nước theo phòng ban'),
                'is_for_approve' => auth()->user()->can('Duyệt đơn hàng nguyên tắc mua hàng trong nước'),
            ];
        } else {
            $permissions = [
                'is_all_company' => auth()->user()->can('Xem hợp đồng mua hàng trong nước theo tổng công ty'),
                'is_company' => auth()->user()->can('Xem hợp đồng mua hàng trong nước theo công ty'),
                'is_department' => auth()->user()->can('Xem hợp đồng mua hàng trong nước theo phòng ban'),
                'is_for_approve' => auth()->user()->can('Duyệt hợp đồng mua hàng trong nước'),
            ];
        }

        $department_ids = EmployeeManageDepartment::query()
                        ->where('employee_id', auth()->user()->id)
                        ->where('company_id', auth()->user()->info->company_id)
                        ->pluck('department_id')->toArray();

        if ($request->_type == 'all') {
            if ($permissions['is_all_company']) {
            } else if ($permissions['is_company']) {
                $result->where('company_id', Auth::user()->info->company_id);
            } else if ($permissions['is_department']) {
                $result->whereIn('department_id', $department_ids);
            } else {
                $result = $result->where(function ($sql) use ($ids) {
                    $sql->whereIn('id', $ids)->orWhere('created_by', Auth::user()->id);
                });
            }
            $result->where(function ($sql) {
                $sql->where('status', '!=', self::DANG_TAO)->orWhere(function ($sql2) {
                    $sql2->where('status', self::DANG_TAO)->where('created_by', auth()->user()->id);
                });
            });
        } else if ($request->_type == 'for-approved') {
            if ($permissions['is_for_approve']) {
                $result = $result->where('status', InlandBuyContractNew::CHO_DUYET)->where('company_id', Auth::user()->info->company_id);
            } else {
                $result = $result->where(function ($sql) use ($ids) {
                    $sql->whereIn('id', $ids)->orWhere('created_by', Auth::user()->id);
                });
            }
        } else {
            $result = $result->where(function ($sql) use ($ids) {
                $sql->whereIn('id', $ids)->orWhere('created_by', Auth::user()->id);
            });
        }

        if ($request->type == 'arrived_firm') {
            $result = $result->whereIn('type', [InlandBuyContractNew::HOP_DONG_HANG, InlandBuyContractNew::DON_HANG]);
        } else if ($request->type == 'arrived_free') {
            $result = $result->where('type', InlandBuyContractNew::HOP_DONG_TU_DO);
        } else if ($request->type == 'free' || $request->type == 1) {
            $result = $result->where('type', InlandBuyContractNew::HOP_DONG_TU_DO);
        } else if ($request->type == 'firm' || $request->type == 2) {
            $result = $result->where('type', InlandBuyContractNew::HOP_DONG_HANG);
        } else if ($request->type == 'rule_contract') {
            $result = $result->where('type', InlandBuyContractNew::DON_HANG);
        } else {
            $result = $result->where('type', $request->type);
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
            $ids = InlandBuyContractNewProduct::where('product_name', 'like', '%'.$request->product.'%')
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
            $ids = InlandBuyContractNewProduct::query()->where('pi_number', $request->pi_number)->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public function syncPayments($payments) {
        InlandBuyContractNewPayment::where('inland_buy_contract_new_id', $this->id)->delete();
        foreach($payments as $index => $p) {
            $payment = new InlandBuyContractNewPayment();
            $payment->index = $index + 1;
            $payment->inland_buy_contract_new_id = $this->id;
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
        foreach ($promotions as $product) {
            $product_key = $product->product->brand_id . '-' . $product->product->manufacture_id;

            if (isset($assign_keys[$product_key])) return true;
        }
        return false;
    }

    public function canProductArrived() {
        return $this->status == 1 && (in_array($this->type, [1,2,3])) && auth()->user()->can('Lập phiếu báo hàng về mua hàng trong nước');
    }

    public function canView() {
        if (auth()->user()->hasAnyPermission(['Xem hợp đồng mua hàng trong nước theo tổng công ty', 'Xem hợp đồng mua hàng trong nước theo công ty'])) return true;
        // if ($this->created_by == Auth::user()->id) return true;
		if (Auth::user()->id == $this->first_approver_id && $this->status != 3) return true;
        if (Auth::user()->can('Duyệt hợp đồng mua hàng trong nước') && $this->status != 3 && $this->status != 4) return true;

        $products = $this->products;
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
        foreach ($promotions as $product) {
            $product_key = $product->product->brand_id . '-' . $product->product->manufacture_id;

            if (isset($assign_keys[$product_key])) return true;
        }
        return false;
    }

    public function canApprove() {
        return Auth::user()->can('Duyệt hợp đồng mua hàng trong nước') && $this->status == 2;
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
        return ProductArrivedNotifyProductDetail2::where('inland_buy_contract_new_id', $this->id)->first();
    }

    public function syncCosts($costs) {
        if ($costs) {
            $exists = array_filter(array_map("getId", $costs));
            InlandBuyContractNewCost::where('inland_buy_contract_new_id', '=', $this->id)
                ->whereNotIn('id', $exists)
                ->delete();
            foreach ($costs as $c) {
                $cost = null;
                if (isset($c['id'])) {
                    $cost = InlandBuyContractNewCost::where('inland_buy_contract_new_id', $this->id)
                        ->where('id', $c['id'])->first();
                }
                if (!$cost) {
                    $cost = new InlandBuyContractNewCost();
                    $cost->inland_buy_contract_new_id = $this->id;
                }
                $cost->cost_id = $c['cost_id'];
                $cost_obj = Cost::where('id', $c['cost_id'])->where('type', Cost::NCC_QUOC_TE)->firstOrFail();
                $cost->name = $cost_obj->name;
                $cost->root_value = $c['root_value'];
                $cost->discount_value = $c['discount_value'];
                $cost->value = $c['value'];
                $cost->vat_percent = $c['vat_percent'] ?? 0;
                $cost->vat_cost = $c['vat_cost'] ?? 0;
                $cost->value_after_vat = $c['value_after_vat'] ?? 0;
                $cost->save();
            }
        } else {
            InlandBuyContractNewCost::where('inland_buy_contract_new_id', '=', $this->id)->delete();
        }
    }

    public function send() {
		Notification::sendNotifyWithPermission('Duyệt hợp đồng mua hàng trong nước',route("inlandBuyContractNew.show", $this->id, false),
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
            ->where('type', InlandBuyContractNew::HOP_DONG)
            ->orderBy('created_at', 'DESC')
            ->get();
    }

    public function syncDetails($products) {
        InlandBuyContractNewProductDetail::query()->where('inland_buy_contract_new_id', $this->id)->delete();
        InlandBuyContractNewProduct::query()->where('parent_id', $this->id)->delete();
        $json = new stdClass();
        $json->success = true;
        foreach($products as $p) {
            $product = new InlandBuyContractNewProduct();
            $request_product = Product::find($p['product_id']);
            $product->parent_id = $this->id;
            $product->inland_purchase_invoice_product_id = $p['inland_purchase_invoice_product_id'];
            $product->pi_number = $p['pi_number'];
            $product->pi_date = $p['pi_date'];
            $product->product_id = $p['product_id'];
            $product->product_name = $request_product->name;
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
                $detail = new InlandBuyContractNewProductDetail();
                $detail->parent_id = $product->id;
                $detail->inland_buy_contract_new_id = $this->id;
                $detail->inland_order_request_new_detail_id = $d['inland_order_request_new_detail_id'] ?? null;
                $detail->inland_purchase_invoice_customer_id = $d['inland_purchase_invoice_customer_id'] ?? null;
                $detail->inland_order_request_new_id = $d['inland_order_request_new_id'] ?? null;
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
                $detail->price = $d['price'] ?? 0;
                $detail->price_pi = $d['price_pi'] ?? 0;
                $detail->vat_percent = $d['vat_percent'] ?? 0;
                $detail->request_note = $d['request_note'] ?? null;
                $detail->date_needed = $d['date_needed'] ?? null;
                $detail->type = $d['type'] ?? null;
                $detail->save();
                $inland_order_request_new_detail = InlandOrderRequestNewProductDetail::query()->find($detail->inland_order_request_new_detail_id);
                if ($inland_order_request_new_detail) {
                    $root_order_request_detail = $inland_order_request_new_detail->root_detail;
                    $root_order_request_detail->status = RootOrderRequestProductDetail::DA_LAP_HOP_DONG;
                    if ($this->status == InlandBuyContractNew::CHO_DUYET) {
                        OrderRequestDetailHistory::saveDataOrder2('delivery_expected_time', $root_order_request_detail->id, $detail->delivery_expected_time, InlandBuyContractNew::class);
                        OrderRequestDetailHistory::saveDataOrder2('expected_time', $root_order_request_detail->id, $detail->expected_time, InlandBuyContractNew::class);

                        $root_order_request_detail->delivery_expected_time = $detail->delivery_expected_time;
                        $root_order_request_detail->expected_time = $detail->expected_time;
                        $root_order_request_detail->send_contract_date = Carbon::now();
                    }
                    $root_order_request_detail->save();
                }

                if ($this->status == InlandBuyContractNew::CHO_DUYET) {
                    // cập nhật số lượng đã tạo hợp đồng về PI
                    $pi_customer = InlandPurchaseInvoiceProductDeliveryCustomer::query()->where('id', $detail->inland_purchase_invoice_customer_id)->first();
                    $pi_customer->contracted_qty += $detail->qty;
                    $pi_customer->save();
                }
            }
        }
        return $json;
    }

	public function syncShippings($shippings) {
        InlandBuyContractNewDelivery::where('inland_buy_contract_new_id', $this->id)->delete();
		if ($shippings) {
			foreach($shippings as $index => $e) {
				$item = new InlandBuyContractNewDelivery();
				$item->inland_buy_contract_new_id = $this->id;
				$item->address = $e['address'];
				$item->time = $e['time'];
                $item->products = $e['products'] ?? null;
				$item->save();
			}
		}
    }

    public function syncPromotions($promotions) {
        InlandBuyContractNewPromotion::where('inland_buy_contract_new_id', $this->id)->delete();
        if ($promotions) {
            foreach($promotions as $pro) {
                $product = Product::find($pro['product_id']);
                $unit = Unit::find($pro['unit_id']);
                $p = new InlandBuyContractNewPromotion();
                $p->inland_buy_contract_new_id = $this->id;
                $p->product_id = $product->id;
                $p->product_name = $product->name;
                $p->unit_id = $unit->id;
                $p->unit_name = $unit->name;
                $p->model_id = $product->model_id;
                $p->model_name = $product->model->name;
                $p->product_code = $product->code;
                $p->all_barcodes = $product->all_barcodes;
                $p->qty = $pro['qty'];
                $p->price = $pro['price'];
                $p->price_after_discount = $pro['price_after_discount'];
                $p->amount = $p->qty * $p->price;
                $p->amount_after_discount = $p->qty * $p->price_after_discount;
                $p->vat_percent = $pro['vat_percent'] ?? 0;
                $p->vat_cost = $pro['vat_cost'] ?? 0;
                $p->amount_after_vat = $pro['amount_after_vat'] ?? 0;
                $p->save();
            }
        }
    }


    public function syncFastDeliveries($deliveries) {
        InlandBuyContractNewFastDelivery::query()->where('inland_buy_contract_new_id', $this->id)->delete();
        InlandBuyContractNewFastDeliveryCustomer::query()->where('inland_buy_contract_new_id', $this->id)->delete();
        InlandBuyContractNewFastDeliveryCustomerProduct::query()->where('inland_buy_contract_new_id', $this->id)->delete();
        if ($deliveries) {
            foreach($deliveries as $d) {
                $delivery = new InlandBuyContractNewFastDelivery();
                $delivery->inland_buy_contract_new_id = $this->id;
                $delivery->employee_id = $d['employee_id'];
                $delivery->employee_code = $d['employee_code'] ?? null;
                $delivery->employee_name = $d['employee_name'] ?? null;
                $delivery->amount = $d['amount'] ?? 0;
                $delivery->save();
                foreach($d['customers'] as $c) {
                    $customer = new InlandBuyContractNewFastDeliveryCustomer();
                    $customer->inland_buy_contract_new_id = $this->id;
                    $customer->inland_buy_contract_new_fast_delivery_id = $delivery->id;
                    $customer->customer_id = $c['customer_id'] ?? null;
                    $customer->customer_code = $c['customer_code'] ?? null;
                    $customer->customer_name = $c['customer_name'] ?? null;
                    $customer->amount = $c['amount'] ?? 0;
                    if (isset($c['attachment'])) {
                        if (is_object($c['attachment']) && get_class($c['attachment']) == UploadedFile::class) {
                            $s3Client = new CmcS3Helper();
                            $file = $c['attachment'];
                            $result = $s3Client->putFile($file, 'inland_buy_contract_new_fast_deliveries');
                            if ($result) $customer->attachment = $result;
                        } else {
                            $customer->attachment = $c['attachment'];
                        }

                    }
                    $customer->save();
                    foreach($c['products'] as $p) {
                        $product = new InlandBuyContractNewFastDeliveryCustomerProduct();
                        $product->inland_buy_contract_new_id = $this->id;
                        $product->inland_buy_contract_new_fast_delivery_id = $delivery->id;
                        $product->inland_buy_contract_new_fast_delivery_customer_id = $customer->id;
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
