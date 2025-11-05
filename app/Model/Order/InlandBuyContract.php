<?php

namespace App\Model\Order;
use App\BaseModel;
use App\Employee;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\Cost;
use App\Model\Common\Company;
use App\Model\Common\Department;
use App\Model\Common\Part;
use App\Model\Product\Unit;
use App\Model\Sale\SupportAccounting;
use Auth;
use App\Product;
use App\Model\Sale\Supplier;

class InlandBuyContract extends BaseModel
{
    public CONST STATUSES = [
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
        ],
    ];

    public function buyer_groups() {
        return $this->belongsToMany('App\Model\Order\InlandOrderRequestProductBuyerGroup', 'App\Model\Order\InlandContractHasBuyerGroup', 'inland_buy_contract_id', 'buyer_group_id');
    }

    public function products() {
        return $this->hasMany('App\Model\Order\InlandBuyContractProduct', 'parent_id', 'id');
    }

    public function approver() {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

    public function supplier() {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
    }

    public function payments() {
        return $this->hasMany('App\Model\Order\InlandBuyContractPayment', 'inland_buy_contract_id', 'id');
    }

    public function signer() {
        return $this->belongsTo(Employee::class, 'signer_id', 'id');
    }

    public function promotions() {
        return $this->hasMany(InlandBuyContractPromotion::class, 'inland_buy_contract_id', 'id');
    }

    public function costs() {
        return $this->hasMany('App\Model\Order\InlandBuyContractCost', 'inland_buy_contract_id', 'id');
    }

    public function deliveries() {
        return $this->hasMany(InlandBuyContractDelivery::class, 'inland_buy_contract_id', 'id');
    }

    public static function getDataForShow($id) {
        $result = self::where('id', $id)
            ->with([
                'employee_create' => withInfo(),
                'approver' => function($q) {
                    $q->with(['info' => function($query) {
                        $query->select(['fullname', 'id']);
                    }])
                    ->with(['roles' => function($query) {
                        $query->orderBy('employee_has_roles.position');
                    }]);
                },
                'buyer_groups' => function($q) {
                    $q->with([
                        'parent' => function($q) {
                            $q->select(['id', 'code', 'created_by']);
                        },
                        'products' => function($q) {
                            $q->with([
                                'product',
                                'buyer_group' => function($q1) {
                                    $q1->with([
                                        'parent' => function($q2) {
                                            $q2->select(['id', 'code', 'created_by'])
                                                ->with([
                                                    'employee_create' => withInfo()
                                                ]);
                                        },
                                    ]);
                                }
                            ])
                            ->whereRaw('qty > qty_in_contract');
                        },
                    ]);
                },
                'products' => function($q) {
                    $q->select(["inland_buy_contract_products.*", "inland_buy_contract_products.vat_percent as vat_percent1"])
                        ->with([
                        'details' => function($q1) {
                            $q1->with([
                                'buyer_group'  => function($q1) {
                                    $q1->with([
                                        'parent' => function($q2) {
                                            $q2->select(['id', 'code', 'created_by'])
                                                ->with([
                                                    'employee_create' => withInfo(true)
                                                ]);
                                        },
                                    ]);
                                }
                        ]);
                        }
                    ])
                    ->where('need_contract', true);
                },
                'payments',
                'costs',
                'promotions.product',
                'deliveries',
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
            ])
            ->first();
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
                'buyer_groups' => function($q) {
                    $q->with([
                        'parent' => function($q) {
                            $q->select(['id', 'code', 'created_by']);
                        },
                        'products' => function($q) {
                            $q->with([
                                'product',
                                'buyer_group' => function($q1) {
                                    $q1->with([
                                        'parent' => function($q2) {
                                            $q2->select(['id', 'code', 'created_by'])
                                                ->with([
                                                    'employee_create' => withInfo()
                                                ]);
                                        },
                                    ]);
                                }
                            ])
                            ->whereRaw('qty > qty_in_contract');
                        },
                    ]);
                },
                'products' => function($q) {
                    $q->select(["inland_buy_contract_products.*", "inland_buy_contract_products.vat_percent as vat_percent1"])
                        ->with([
                        'details' => function($q1) {
                            $q1->with(['buyer_group' => function($q1) {
                                $q1->with([
                                    'parent' => function($q2) {
                                        $q2->select(['id', 'code', 'created_by'])
                                            ->with([
                                                'employee_create' => withInfo(true)
                                            ]);
                                    },
                                ]);
                            }]);
                        }
                    ]);
                },
                'payments',
                'costs',
                'promotions.product',
                'deliveries',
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
            ])
            ->first();
        foreach($result->promotions as $promotion) {
            $productData = $promotion->product->data;
            $promotion->units = $productData['units'];
        }
        $result->parent = $result->parent;
        return $result;
    }

    public static function getDataForProductArrived($id) {
        $result = self::where('id', $id)
            ->with([
                'buyer_groups' => function($q) {
                    $q->with([
                        'parent' => function($q) {
                            $q->select(['id', 'code', 'created_by']);
                        },
                        'products' => function($q) {
                            $q->with([
                                'product',
                                'buyer_group' => function($q1) {
                                    $q1->with([
                                        'parent' => function($q2) {
                                            $q2->select(['id', 'code', 'created_by'])
                                                ->with([
                                                    'employee_create' => withInfo()
                                                ]);
                                        },
                                    ]);
                                }
                            ])
                            ->whereRaw('qty > qty_in_contract');
                        },
                    ]);
                },
                'products' => function($q) {
                    $q->select(["inland_buy_contract_products.*", "inland_buy_contract_products.vat_percent as vat_percent1"])
                        ->with([
                        'details' => function($q1) {
                            $q1->with([
                                'buyer_group'  => function($q1) {
                                    $q1->with([
                                        'parent' => function($q2) {
                                            $q2->select(['id', 'code', 'created_by'])
                                                ->with([
                                                    'employee_create' => withInfo(true),
                                                    'products' => function($q) {
                                                        $q->with([
                                                            'customers',
                                                        ]);
                                                    }
                                                    ],
                                                );
                                        },
                                    ]);
                                }
                        ]);
                        }
                    ])
                    ->where('need_contract', true);
                },
                'payments',
                'costs',
                'promotions.product',
                'deliveries',
                'supplier' => function($q) {
                    $q->with([
                        'deputies',
                        'supplier_banks'
                    ]);
                },
            ])
            ->firstOrFail();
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
        $result['DAI_DIEN_CONG_TY'] = $this->approver->fullname;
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
        $result['CHI_TIET_JX'] = $this->product_table_jx;
        $result['CHI_TIET_CALTEX'] = $this->product_table_caltex;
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

    public function getProductTableJxAttribute() {
        $data = '';
        $products = $this->products;
        foreach ($products as $index => $product) {
            if (!$product->need_contract) continue;
            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center">'.($index + 1).'</td>';
            $data = $data.'<td>'.$product->product_name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->code.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->unit_name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.formatCurrency($product->qty).'</td>';
            $data = $data.'<td style="vertical-align: top">'.formatCurrency($product->supplier_price).'</td>';
            $data = $data.'<td style="vertical-align: top">'.formatCurrency($product->qty * $product->supplier_price).'</td>';
            $data = $data.'<td style="vertical-align: top; text-align: right; min-width: 100px"></td>';
            $data = $data.'</tr>';
        }
        $summary = '<tr>
            <td colspan="7" style="text-align: center"><b>Tổng chưa VAT</b></td>
            <td style="text-align: right">'.formatCurrency($this->total_cost).'</td>
        </tr>';
        if ($this->vat_cost > 0) {
            $summary .= '<tr>
                <td colspan="7" style="text-align: center"><b>VAT TAX/THUẾ GTGT '.formatCurrency($this->vat_percent).'%</b></td>
                <td style="text-align: right">'.formatCurrency($this->vat_cost).'</td>
            </tr>
            <tr>
                <td colspan="7" style="text-align: center"><b>TOTAL/ TỔNG</b></td>
                <td style="text-align: right">'.formatCurrency($this->payed_cost).'</td>
            </tr>';
        }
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

    public function getProductTableCaltexAttribute() {
        $data = '';
        $products = $this->products;
        foreach ($products as $index => $product) {
            if (!$product->need_contract) continue;
            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center">'.($index + 1).'</td>';
            $data = $data.'<td>'.$product->product_name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->code.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->unit_name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.formatCurrency($product->qty).'</td>';
            $data = $data.'<td style="vertical-align: top">'.formatCurrency($product->supplier_price).'</td>';
            $data = $data.'<td style="vertical-align: top">'.formatCurrency($product->qty * $product->supplier_price).'</td>';
            $data = $data.'<td style="vertical-align: top; text-align: right; min-width: 100px"></td>';
            $data = $data.'</tr>';
        }
        $summary = '<tr>
            <td colspan="7" style="text-align: center"><b>Tổng chưa VAT</b></td>
            <td style="text-align: right">'.formatCurrency($this->total_cost).'</td>
        </tr>';
        if ($this->vat_cost > 0) {
            $summary .= '<tr>
                <td colspan="7" style="text-align: center"><b>VAT TAX/THUẾ GTGT '.formatCurrency($this->vat_percent).'%</b></td>
                <td style="text-align: right">'.formatCurrency($this->vat_cost).'</td>
            </tr>
            <tr>
                <td colspan="7" style="text-align: center"><b>TOTAL/ TỔNG</b></td>
                <td style="text-align: right">'.formatCurrency($this->payed_cost).'</td>
            </tr>';
        }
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

    public static function searchByFilter($request) {
        $result = self::select([
            'id',
            'created_at',
            'code',
            'created_by',
            'payed_cost',
            'supplier_id',
            'supplier_name',
            'status',
            'approver_id',
            'approved_time'
        ])->with([
            'employee_create' => withInfo(),
            'approver'=> withInfo(),
            'supplier'
        ]);

        if ($request->type == 'approve' && Auth::user()->can('Duyệt hợp đồng đặt hàng ngoài')) {
            $result = $result->where('approver_id', Auth::user()->id)->where('status', '!=', 3);
        } else {
            if (auth()->user()->can('Xem hợp đồng mua ngoài theo tổng công ty')) {
                $result = $result->where(function($q) {
                    $q->where(function($q1) {
                        $q1->Where('status', 1);
                    })
                    ->orWhere('created_by', auth()->user()->id);
                });
            } else if (auth()->user()->can('Xem hợp đồng mua ngoài theo công ty')) {
                $result = $result->where(function($q) {
                    $q->where(function($q1) {
                        $q1->whereIn('created_by', Company::getMembers(auth()->user()->info->company_id))
                            ->where('status', 1);
                    })
                    ->orWhere('created_by', auth()->user()->id);
                });
            } else if (auth()->user()->can('Xem hợp đồng mua ngoài theo phòng ban')) {
                $result = $result->where(function($q) {
                    $q->where(function($q1) {
                        $q1->whereIn('created_by', Department::getMembers(auth()->user()->info->department_id))
                            ->where('status', 1);
                    })
                    ->orWhere('created_by', auth()->user()->id);
                });
            } else if(auth()->user()->can('Xem hợp đông mua ngoài theo bộ phận')) {
                $result = $result->where(function($q) {
                    $q->where(function($q1) {
                        $q1->whereIn('created_by', Part::getMembers(auth()->user()->info->part_id))
                            ->where('status', 1);
                    })
                    ->orWhere('created_by', auth()->user()->id);
                });
            } else {
                $result = $result->where('created_by', auth()->user()->id);
            }
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->supplier_id)) {
            $result = $result->where('supplier_id', $request->supplier_id);
        }


        if (!empty($request->approver)) {
            $result = $result->where('approver_id', $request->approver);
        }

        if ($request->status === '0' || !empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->product)) {
            $ids = InlandBuyContractProduct::where('product_name', 'like', '%'.$request->product.'%')
                ->orWhere('code', 'like', '%'.$request->product.'%')
                ->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->startDate)) {
            $result = $result->where('date', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $result = $result->where('date', '<=', $request->endDate);
        }

        if (!empty($request->payed_cost_start)) {
            $result = $result->where('payed_cost', '>=', $request->payed_cost_start);
        }

        if (!empty($request->payed_cost_end)) {
            $result = $result->where('payed_cost', '<=', $request->payed_cost_end);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }
        return $result;
    }

    public function getLinkAttribute()
    {
        return '<a href="' . route('inlandBuyContract.show', $this->id) . '" title="Xem" target="_blank">' . $this->code . '</a>';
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
        if (Auth::user()->can('Duyệt hợp đồng đặt hàng ngoài') && $this->status != 3) return true;
        if(auth()->user()->can('Xem hợp đồng mua ngoài theo tổng công ty') || auth()->user()->can('Xem hợp đồng mua ngoài theo công ty') || auth()->user()->can('Xem hợp đồng mua ngoài theo phòng ban') || auth()->user()->can('Xem hợp đông mua ngoài theo bộ phận')) return true;
        return false;
    }

    public function canApprove() {
        return Auth::user()->can('Duyệt hợp đồng đặt hàng ngoài') && Auth::user()->id == $this->approver_id && $this->status == 2;
    }

    public function canCancel() {
        return Auth::user()->id == $this->approver_id && $this->status == 1 && !$this->has_arrived_notify;
    }

    public function canCreateProductArrivedNotify() {
        return $this->status == 1 && Auth::user()->id == $this->created_by;
    }

    public function syncPayments($payments) {
        InlandBuyContractPayment::where('inland_buy_contract_id', $this->id)->delete();
        foreach($payments as $index => $p) {
            $payment = new InlandBuyContractPayment();
            $payment->index = $index + 1;
            $payment->inland_buy_contract_id = $this->id;
            $payment->percent = $p['percent'];
            $payment->amount = $p['amount'];
            $payment->method = $p['method'];
            $payment->payment_time = $p['payment_time'];
            $payment->note = isset($p['note']) ? $p['note'] : null;
            $payment->save();
        }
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

    public function validateDetails($buyer_groups_ids, $products) {
        $buyer_groups = InlandOrderRequestProductBuyerGroup::whereIn('id', $buyer_groups_ids)->get();
        if (count($buyer_groups) != count($buyer_groups_ids)) return false;
        if (!count($buyer_groups)) return false;
        for ($i = 0; $i < count($buyer_groups); $i++) {
            for ($j = 1; $j < count($buyer_groups); $j++) {
                if ($buyer_groups[$i]->isConflictWith($buyer_groups[$j])) return false;
            }
        }
        foreach($buyer_groups as $b) {
            if ($b->buyer_id != Auth::user()->id) return false;
        }
        foreach($products as $p) {
            if ($p['need_contract'] != 'true') continue;
            foreach($p['details'] as $d) {
                if (!in_array($d['buyer_group_id'], $buyer_groups_ids)) return false;
                $req_product = InlandOrderRequestProductBuyer::where('buyer_group_id', $d['buyer_group_id'])
                    ->where('product_id', $p['product_id'])
                    ->first();
                if (!$req_product || $req_product->qty - $req_product->qty_in_contract < $d['qty']) return false;
            }
        }
        return true;
    }

    public function syncDetails($buyer_groups, $products) {
        $this->buyer_groups()->sync($buyer_groups);
        $contract_products = InlandBuyContractProduct::where('parent_id', $this->id)->pluck('id')->toArray();
        InlandBuyContractProductDetail::whereIn('contract_product_id', $contract_products)->delete();
        InlandBuyContractProduct::where('parent_id', $this->id)->delete();
        foreach($products as $p) {
            $product = new InlandBuyContractProduct();
            $req_product = InlandOrderRequestProductBuyer::whereIn('buyer_group_id', $buyer_groups)
                ->where('product_id', $p['product_id'])
                ->first();
            $request_product = $req_product->product;
            $root_product = $request_product->product;
            $product->product_id = $request_product->product_id;
            $product->product_name = $request_product->product_name;
            $product->model_id = $request_product->model_id;
            $product->model_name = $request_product->model_name;
            $product->unit_id = $request_product->unit_id;
            $product->unit_name = $request_product->unit_name;
            $product->manufacture_id = $request_product->manufacture_id;
            $product->manufacture_name = $request_product->manufacture_name;
            $product->supplier_price = $request_product->supplier_price;

            $product->brand_id = $root_product->brand_id;
            $product->brand_name = $root_product->brand->name;
            $product->origin_id = $root_product->origin_id;
            $product->origin_name = $root_product->origin->name;
            $product->code = $root_product->code;
            $product->qty = 0;
            $product->arrived_qty = 0;
            $product->parent_id = $this->id;
            $product->vat_percent = $p['vat_percent'];
            $product->vat_cost = $p['vat_cost'];
            $product->need_contract = $p['need_contract'] == 'true' ? true : false;
            $product->save();
            $qty = 0;
            foreach($p['details'] as $d) {
                if (!$product->need_contract) break;
                $detail = new InlandBuyContractProductDetail();
                $detail->contract_product_id = $product->id;
                $detail->buyer_group_id = $d['buyer_group_id'];
                $detail->customer_name = $d['customer_name'];
                $detail->customer_code = $d['customer_code'];
                $detail->customer_id = $d['customer_id'];
                $detail->date_needed = $d['date_needed'];
                $detail->request_note = $d['request_note'];
                $detail->inland_order_request_product_detail_id = $d['inland_order_request_product_detail_id'];
                $detail->qty = $d['qty'];
                $detail->save();
                $qty += $d['qty'];
            }
            $product->qty = $qty;
            $product->save();
        }
    }

    public function syncCosts($costs) {
        if ($costs) {
            $exists = array_filter(array_map("getId", $costs));
            InlandBuyContractCost::where('inland_buy_contract_id', '=', $this->id)
                ->whereNotIn('id', $exists)
                ->delete();
            foreach ($costs as $c) {
                $cost = null;
                if (isset($c['id'])) {
                    $cost = InlandBuyContractCost::where('inland_buy_contract_id', $this->id)
                        ->where('id', $c['id'])->first();
                }
                if (!$cost) {
                    $cost = new InlandBuyContractCost();
                    $cost->inland_buy_contract_id = $this->id;
                }
                $cost->cost_id = $c['cost_id'];
                $cost_obj = Cost::where('id', $c['cost_id'])->firstOrFail();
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
            InlandBuyContractCost::where('inland_buy_contract_id', '=', $this->id)->delete();
        }
    }

    public function syncPromotions($promotions) {
        InlandBuyContractPromotion::where('inland_buy_contract_id', $this->id)->delete();
        if ($promotions) {
            foreach($promotions as $pro) {
                $product = Product::find($pro['product_id']);
                $unit = Unit::find($pro['unit_id']);
                $p = new InlandBuyContractPromotion();
                $p->inland_buy_contract_id = $this->id;
                $p->product_id = $product->id;
                $p->product_name = $product->name;
                $p->unit_id = $unit->id;
                $p->unit_name = $unit->name;
                $p->model_id = $product->model_id;
                $p->model_name = $product->model->name;
                $p->product_code = $product->code;
                $p->all_barcodes = $product->all_barcodes;
                $p->qty = $pro['qty'] ?? 0;
                $p->price = $pro['price'] ?? 0;
                $p->price_after_discount = $pro['price_after_discount'] ?? 0;
                $p->amount = $p->qty * $p->price;
                $p->amount_after_discount = $p->qty * $p->price_after_discount;
                $p->vat_percent = $pro['vat_percent'] ?? 0;
                $p->vat_cost = $pro['vat_cost'] ?? 0;
                $p->amount_after_vat = $pro['amount_after_vat'] ?? 0;
                $p->save();
            }
        }
    }

    public function syncDeliveries($deliveries) {
        InlandBuyContractDelivery::query()->where('inland_buy_contract_id', $this->id)->delete();
        if ($deliveries) {
            foreach($deliveries as $d) {
                $delivery = new InlandBuyContractDelivery();
                $delivery->inland_buy_contract_id = $this->id;
                $delivery->address = $d['address'] ?? null;
                $delivery->time = $d['time'] ?? null;
                $delivery->save();
            }
        }
    }

    public function approve() {
        foreach($this->products as $p) {
            foreach($p->details as $d) {
                $buyer_product = InlandOrderRequestProductBuyer::where('buyer_group_id', $d->buyer_group_id)
                    ->where('product_id', $p->product_id)
                    ->firstOrFail();
                $buyer_product->qty_in_contract += $d->qty;
                $buyer_product->save();
            }
        }
    }

    public function getHasInvalidProductAttribute() {
        foreach($this->products as $p) {
            foreach($p->details as $d) {
                $buyer_product = InlandOrderRequestProductBuyer::from('inland_order_request_product_buyers as pb')
                    ->join('inland_order_request_products as rp', 'pb.request_product_id', 'rp.id')
                    ->where('pb.buyer_group_id', $d->buyer_group_id)
                    ->where('pb.product_id', $p->product_id)
                    ->where('rp.unit_id', $p->unit_id)
                    ->select(['pb.*'])
                    ->firstOrFail();
                if ($buyer_product->qty_in_contract + $d->qty > $buyer_product->qty) return true;
            }
        }
    }

    public function getRequestersAttribute() {
        $result = [];
        foreach($this->buyer_groups as $b) {
            array_push($result, $b->parent->created_by);
        }
        return array_unique($result);
    }

    public function getDataForBillPaymentRequest($request)
    {
        $status = true;
        $message = '';
        $result = 0;
        $supplier_id = $request->supplier_id;
        $account = Account::query()->where('identify_number', 3311)->first();

        $account_details = AccountDetail::query()->where('contractable_id', $this->id)->where('contractable_type', InlandBuyContract::class)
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
}
