<?php

namespace App\Model\Warehouse;

use App\BaseModel;
use App\Contract;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\Notification;
use App\Model\Customers\WrServiceContract;
use App\Model\Sale\Customer;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Contract\FirmContractTab;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ServiceContract;
use Auth;
use Carbon\Carbon;
use DB;
use Illuminate\Support\Facades\Redis;

class BorrowSellRequest extends BaseModel
{
    public const HANG_THUONG = 1;
    public const HANG_KM = 2;

    const CHO_TP_DUYET = 10;
    const CHO_BGD_DUYET = 11;
    const DANG_QUYET_TOAN = 12;
    const DA_QUYET_TOAN = 13;


    public const BORROW_SELL_TYPES = [
        "1" => "Hàng bán",
        "2" => "Hàng khuyến mãi"
    ];

    public static function boot()
    {
        parent::boot();

        self::created(function ($model) {
            $model->company_id = \Auth::user()->info->company_id;
            $model->department_id = \Auth::user()->info->department_id;
            $model->save();
        });

    }

    public function contractable()
    {
        return $this->morphTo('contractable');
    }

    public function firm_contract_tab()
    {
        return $this->belongsTo(FirmContractTab::class);
    }

    public function product_export_requests()
    {
        return $this->belongsToMany('App\Model\Warehouse\ProductExportRequest',
            'App\Model\Warehouse\BorrowSellRequestHasExportRequest', 'borrow_sell_request_id',
            'product_export_request_id');
    }

    public function products()
    {
        return $this->hasMany('App\Model\Warehouse\BorrowSellRequestProduct', 'parent_id', 'id');
    }

    public function details()
    {
        return $this->hasMany('App\Model\Warehouse\BorrowSellRequestProductDetail', 'request_id', 'id');
    }

    public function approver()
    {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function tabs()
    {
        return $this->hasMany(BorrowSellRequestTab::class, 'parent_id');
    }

    public function getLinkAttribute()
    {
        return '<a href="'.route('borrowSellRequest.show', $this->id).'" target="_blank">'.$this->code.'</a>';
    }

    public function getWarehouseIdsAttribute()
    {
        $product_export_request_ids = BorrowSellRequestHasExportRequest::where('borrow_sell_request_id', $this->id)
            ->pluck('product_export_request_id')->toArray();
        return array_unique(ProductExportRequest::whereIn('id', $product_export_request_ids)
            ->pluck('warehouse_id')->toArray());
    }

    public static function getDataForBillIncomeRequestDetailDetail($id)
    {
        $status = true;
        $message = '';
        $data = [];
        $borrowSellRequest = BorrowSellRequest::query()->where('id', $id)
            ->select('id', 'id as objectable_id', 'code as objectable_code')
            ->first();
        if (!$borrowSellRequest) {
            $status = false;
            $message = 'Phiếu yêu cầu xuất hàng hàng mượn không tồn tại';
            return [$status, $message, $data];
        }

        $borrow_sell = BorrowSell::query()->where('borrow_sell_request_id', $borrowSellRequest->id)->firstOrFail();

        $borrowSellRequest->sum_amount_allocated_after_vat = $borrow_sell->sum_amount_after_extra_after_vat ?? null;
        $borrowSellRequest->total_income_money = $borrowSellRequest->get_total_income_money();

        return [$status, $message, $borrowSellRequest];
    }

    public function get_total_income_money()
    {
        $result = 0;
        $borrow_sell = BorrowSell::query()->where('borrow_sell_request_id', $this->id)->firstOrFail();
        if (!$borrow_sell) return $result;
        // lấy tổng số tiền đã thu của khách trên tài khoản 1311
        $account = Account::query()->where('identify_number', 1311)->first();
        $account_details = AccountDetail::query()->where('account_id', $account->id)
            ->where(function ($sql) use ($borrow_sell) {
                $sql->where(function ($sql2) use ($borrow_sell) {
                    $sql2->where('billable_id', $borrow_sell->id)->where('billable_type', BorrowSell::class);
                })->orWhere(function ($sql3) use ($borrow_sell) {
                    $sql3->where('invoiceable_id', $borrow_sell->id)->where('invoiceable_type', BorrowSell::class);
                });
            })
            ->where('customer_id', $this->customer_id)
            ->where('type', AccountDetail::TYPE_HAS)->get();
        foreach ($account_details as $account_detail) {
            $result += $account_detail->money_value_exchange;
        }
        return $result;
    }

    public static function getDataForShow($id, $contractable_type = Contract::class)
    {
        $data = self::where('id', $id)
            ->with([
                'contractable' => function ($q) {
                    $q->with([
                        'customer' => function ($q1) {
                            $q1->select(['id', 'fullname', 'code', 'mobile']);
                        },
                        'support_accounting'
                    ]);
                },
                'product_export_requests' => function ($q) {
                    $q->select([
                        'product_export_requests.id',
                        'product_export_requests.code'
                    ]);
                },
                'products' => function ($q) use ($contractable_type) {
                    $q->where('qty', '>', 0)
                        ->with([
                            'objectable' => function ($q1) use ($contractable_type) {
                                if ($contractable_type == WrServiceContract::class) {
                                    $q1->select(['id', 'root_qty as quantity', 'exported_qty']);
                                } else {
                                    $q1->select(['id', 'quantity', 'exported_qty']);
                                }
                            },
                            'contract_promotion' => function ($q1) {
                                $q1->select(['id', 'quantity', 'exported_qty']);
                            },
                            'details' => function ($q1) {
                                $q1->with([
                                    'product_export_request' => function ($q2) {
                                        $q2->select(['id', 'code']);
                                    },
                                    'product_export_request_detail'
                                ]);
                            },
                        ]);
                },
                // 'details' => function ($q1) {
                //     $q1->with([
                //         'product_export_request' => function ($q2) {
                //             $q2->select(['id', 'code']);
                //         },
                //         'product_export_request_detail'
                //     ]);
                // },
                'employee_create' => withInfo(),
                'tabs.products.details' => function ($q1) {
                    $q1->with([
                        'product_export_request' => function ($q2) {
                            $q2->select(['id', 'code']);
                        }
                    ]);
                }
            ])
            ->firstOrFail();
        if ($data->firm_contract_tab_id) {
            $tab = $data->firm_contract_tab;
            $data->contractable->support_accounting->commission_cost = $data->contractable->support_accounting->total_market_costs;
            $data->contractable->support_accounting->commission_cost_percent = $data->contractable->support_accounting->market_costs_percent;
            $data->contractable->vat_percent = $tab->vat_percent;
            $data->contractable->vat_cost = $data->contractable->total_vat;
            $data->contractable->payed_cost = $data->contractable->total_after_vat;
            $data->contractable->sale_invoice = $tab->total_discount;
            $data->contractable->cost_after_commission = $tab->total_cost + $tab->total_extra;
            $data->contractable->sale_invoice_percent = round($tab->total_discount / ($tab->total_cost + $tab->total_extra) * 100,
                2);
        } elseif (count($data->tabs)) {
            $firm_contract = $data->contractable;

            $total_discount = $firm_contract->total_product_discount;
            $total_extra = $firm_contract->total_product_extra;
            $total_after_extra = $firm_contract->total_product_cost + $total_extra;

            $firm_contract->vat_percent = $data->firm_tab_vat_percent;
            $firm_contract->vat_cost = $firm_contract->total_vat;
            $firm_contract->payed_cost = $firm_contract->total_after_vat;
            $firm_contract->sale_invoice = $total_discount;
            $firm_contract->sale_invoice_percent = $total_discount / $total_after_extra * 100;
            $firm_contract->cost_after_commission = $total_after_extra;

            $data->contractable = $firm_contract;

            $support_accounting = $data->contractable->support_accounting;
            $support_accounting->commission_cost = $support_accounting->total_market_costs;
            $support_accounting->commission_cost_percent = $support_accounting->market_costs_percent;

            $data->contractable->support_accounting = $support_accounting;
        }
        return $data;
    }

    public static function getDataForReturn($id)
    {
        $object = self::where('id', $id)
            ->with([
                'products' => function ($q) {
                    $q->whereRaw('approved_qty > returned_qty')
                        ->select([
                            'id',
                            'id as borrow_sell_request_product_id',
                            'parent_id',
                            'product_name',
                            'code',
                            'model_name',
                            'unit_name',
                            'unit_id',
                            'product_id',
                            'allocated_price',
                            'price',
                            DB::raw('1 as detail_type'),
                            'extra_price',
                            'brand_name',
                            'approved_qty as exported_qty',
                            'returned_qty',
                            'rebate_price',
                            DB::raw('approved_qty - returned_qty as qty')
                        ]);
                },
                'customer',
                'contractable',
                'tabs' => function ($q) {
                    $q->with([
                        'products' => function ($q) {
                            $q->select([
                                '*',
                                DB::raw('approved_qty - returned_qty as qty'),
                                DB::raw('approved_qty as exported_qty')
                            ])->whereRaw('approved_qty > returned_qty');
                        }
                    ]);
                },
            ])
            ->firstOrFail();
        $settlement = false;
        if ($object->contractable_type == FirmContract::class) {
            $contract = $object->contractable;
            $total_after_extra = $contract->total_product_cost + $contract->total_product_extra;
            $object->contractable->sale_invoice_percent = $contract->total_product_discount / $total_after_extra * 100;
            $settlement = $contract->status == FirmContract::DA_QUYET_TOAN;
        }

        $result = $object->toArray();
        $result['sale_invoice_percent'] = $result['contractable']['sale_invoice_percent'] ?? 0;
        if ($settlement) {
            $result['contract_code'] = $result['contractable']['code'] ?? null;
            $result['date_accounting'] = $object->created_at->format('d/m/Y');
        }

        if (isset($result['contractable'])) {
            unset($result['contractable']);
        }
        $result['settlement'] = $settlement;
        return $result;
    }

    public static function getDataForBorrowSell($id, $contractable_type = Contract::class)
    {
        $object = self::where('id', $id)
            ->with([
                'contractable' => function ($q) {
                    $q->with([
                        'customer' => function ($q1) {
                            $q1->select(['id', 'fullname', 'code', 'mobile']);
                        },
                        'support_accounting'
                    ]);
                },
                'product_export_requests' => function ($q) {
                    $q->select([
                        'product_export_requests.id',
                        'product_export_requests.code'
                    ]);
                },
                'products' => function ($q) use ($contractable_type) {
                    $q->where('qty', '>', 0)
                        ->with([
                            'objectable' => function ($q1) use ($contractable_type) {
                                if ($contractable_type == ServiceContract::class) {
                                    $q1->select(['id', 'qty as quantity', 'exported_qty', 'allocated_price']);
                                } else if ($contractable_type == WrServiceContract::class) {
                                    $q1->select(['id', 'root_qty as quantity', 'exported_qty', 'allocated_price']);
                                } else {
                                    $q1->select(['id', 'quantity', 'exported_qty', 'allocated_price']);
                                }
                            },
                            'contract_promotion' => function ($q1) {
                                $q1->select(['id', 'quantity', 'exported_qty']);
                            },
                            'details' => function ($q1) {
                                $q1->select('*', 'id as borrow_sell_request_detail_id')->with([
                                    'product_export_request' => function ($q2) {
                                        $q2->select(['id', 'code']);
                                    },
                                    'product_export_request_detail'
                                ]);
                            }
                        ]);
                },
                'tabs.products' => function ($q)  {
                    $q->with([
                        'details' => function ($q1) {
                            $q1->with([
                                'product_export_request' => function ($q2) {
                                    $q2->select(['id', 'code']);
                                },
                                'product_export_request_detail'
                            ]);
                        }
                    ]);
                },
                'tabs.firm_contract_tab_products' => function ($q) {
                    $q->select([
                        'parent_id', 'product_id', 'unit_id', 'exported_qty'
                    ]);
                },
            ])
            ->firstOrFail();
        $support_accounting = null;
        if ($contractable_type === FirmContract::class) {

            $firm_contract = $object->contractable;

            $total_discount = $firm_contract->total_product_discount;
            $total_extra = $firm_contract->total_product_extra;
            $total_after_extra = $firm_contract->total_product_cost + $total_extra;

            $firm_contract->vat_percent = $object->firm_tab_vat_percent;
            $firm_contract->sale_invoice = $total_discount;
            $firm_contract->sale_invoice_percent = $total_discount / $total_after_extra * 100;
            $firm_contract->cost_after_commission = $total_after_extra;

            $object->contractable = $firm_contract;

            $support_accounting = $object->contractable->support_accounting;
            $support_accounting->commission_cost = $support_accounting->total_market_costs;
            $support_accounting->commission_cost_percent = $support_accounting->market_costs_percent;
        }
        $result = $object->toArray();
        $result['contractable']['link'] = $object->contractable->link;
        foreach ($object->products as $i => $p) {
            foreach ($p->details as $j => $d) {
                $result['products'][$i]['details'][$j]['product_export_request_detail']['returning_qty'] = $d->product_export_request_detail->getReturningQty(null,
                    $id, null);
            }
        }

        foreach ($object->tabs as $i => $tab) {
            foreach ($tab->products as $j => $product) {
                foreach ($product->details as $k => $d) {
                    $result['tabs'][$i]['products'][$j]['details'][$k]['product_export_request_detail']['returning_qty'] = $d->product_export_request_detail->getReturningQty(null,$id, null);
                }

                foreach ($tab->firm_contract_tab_products as $tab_product) {
                    if ($tab_product->product_id == $product->product_id && $tab_product->unit_id == $product->unit_id) {
                        $result['tabs'][$i]['products'][$j]['exported_qty'] = $tab_product->exported_qty;
                        break;
                    }
                }
            }
        }
        if ($support_accounting) $result['contractable']['support_accounting'] = $support_accounting;
        return $result;
    }

    public function getSumAmountAttribute()
    {
        $sum = 0;
        foreach ($this->products as $p) {
            $sum += $p->qty * $p->price;
        }
        return $sum;
    }

    public function getSumContractQtyAttribute()
    {
        $sum = 0;
        foreach ($this->products as $p) {
            $sum += $p->contract_qty;
        }
        return $sum;
    }

    public function getSumQtyAttribute()
    {
        $sum = 0;
        foreach ($this->products as $p) {
            $sum += $p->qty;
        }
        return $sum;
    }

    public function getPrintDataAttribute()
    {
        $contract = $this->contractable;
        $result = [];
        $result['LOGO'] = $this->employee_create->info->company->logo;
        $result['CONG_TY'] = $this->employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
        $result['SO_PHIEU'] = $this->code;
        $result['HOP_DONG_DON_HANG'] = $contract ? $contract->code : '_____';
        $result['LOAI'] = self::BORROW_SELL_TYPES[$this->type];
        $phieuXuatMuon = [];
        foreach ($this->product_export_requests as $product_export_request) {
            array_push($phieuXuatMuon, $product_export_request->code);
        }
        $result['PHIEU_XUAT_MUON'] = join(", ", $phieuXuatMuon);
        $result['MA_KHACH_HANG'] = $contract ? $contract->customer->code : '';
        $result['KHACH_HANG'] = $contract ? $contract->customer_name : '';
        $result['CMT_MST'] = $contract ? $contract->identity_card_number : '';
        $result['SO_DIEN_THOAI'] = $contract ? $contract->customer->mobile : '';
        $result['DIA_CHI'] = $contract ? $contract->customer_address : '';
        $result['NGUOI_LAP'] = $this->employee_create->full_name;
        $result['GHI_CHU'] = $this->note ? $this->note : '_____';
        $result['CHI_TIET'] = $this->product_table;
        $result['THONG_TIN_THANH_TOAN_HOP_DONG'] = $this->contract_payment_table;
        return $result;
    }

    public function getProductTableAttribute()
    {
        $data = '';
        $products = $this->products;
        foreach ($products as $index => $product) {
            if ($product->qty <= 0) {
                continue;
            }
            $rowspan = $product->details->count();
            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center" rowspan="' . $rowspan . '">' . ($index + 1) . '</td>';
            $data = $data . '<td rowspan="' . $rowspan . '">' .
                '<div>' . $product->product_name . '</div>' .
                '<div> Model: <b>' . $product->model_name . '</b></div>' .
                '<div> Mã: <b>' . $product->code . '</b></div>' .
                '<div> Thương hiệu: <b>' . $product->brand_name . '</b></div>'
                . '</td>';
            $data = $data . '<td style="text-align: center;" rowspan="' . $rowspan . '">' . $product->unit_name . '</td>';
            $data = $data . '<td style="text-align: center;" rowspan="' . $rowspan . '">' . formatCurrency($product->contract_qty) . '</td>';
            $data = $data . '<td style="text-align: center;" rowspan="' . $rowspan . '">' . formatCurrency($product->qty) . '</td>';
            $data = $data . '<td style="text-align: center;" rowspan="' . $rowspan . '">' . formatCurrency($product->price) . '</td>';
            $data = $data . '<td style="text-align: right;" rowspan="' . $rowspan . '">' . formatCurrency($product->qty * $product->price) . '</td>';
            $data = $data . '<td>' . $product->details[0]->product_export_request->code . '</td>';
            $data = $data . '<td style="text-align: center;">' . formatCurrency($product->details[0]->qty, 2) . '</td>';
            $data = $data . '</tr>';
            foreach ($product->details as $index2 => $detail) {
                if ($index2 > 0) {
                    $data = $data . '<tr><td>' . $detail->product_export_request->code . '</td>';
                    $data = $data . '<td style="text-align: center;">' . formatCurrency($detail->qty, 2) . '</td>';
                    $data = $data . '</tr>';
                }
            }
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center" rowspan="2"><b>Tên hàng hóa</b></td>
                    <td style="text-align: center" rowspan="2"><b>Đơn vị tính</b></td>
                    <td style="text-align: center" colspan="2"><b>Số lượng</b></td>
                    <td style="text-align: center" rowspan="2"><b>Đơn giá</b></td>
                    <td style="text-align: center" rowspan="2"><b>Thành tiền</b></td>
                    <td style="text-align: center" colspan="2"><b>Chi tiết</b></td>
                </tr>
                <tr>
                    <td class="text-center"><b>Hợp đồng</b></td>
                    <td class="text-center"><b>Bán hàng mượn</b></td>
                    <td class="text-center" style="min-width: 120px"><b>Phiếu mượn</b></td>
                    <td class="text-center" style="min-width: 100px"><b>Bán</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '<tr>
                <td style="text-align: center" colspan="3"><b>Tổng cộng</b></td>
                <td style="text-align: center"><b>' . formatCurrency($this->sum_contract_qty) . '</b></td>
                <td style="text-align: center"><b>' . formatCurrency($this->sum_qty) . '</b></td>
                <td></td>
                <td style="text-align: right"><b>' . formatCurrency($this->sum_amount) . '</b></td>
                <td colspan="2"></td>
            </tr>
            </tbody>
        </table>';
        return $result;
    }

    public function getContractPaymentTableAttribute()
    {
        if ($this->contractable->type == Contract::HOP_DONG_NGUYEN_TAC) {
            return '';
        }
        $data = '';
        $contract = $this->contractable;
        $data = $data . '<tr>
            <td>Giảm giá đơn hàng:</td>
            <td>' . formatCurrency($contract->sale_invoice) . '</td>
            <td>Tổng thành tiền:</td>
            <td>' . formatCurrency($contract->total_cost - $contract->discount) . '</td>
        </tr>';
        $data = $data . '<tr>
            <td>Khuyến mại:</td>
            <td>' . formatCurrency($contract->discount) . '</td>
            <td>Thành tiền sau giảm giá:</td>
            <td>' . formatCurrency($contract->cost_after_sale) . '</td>
        </tr>';
        $data = $data . '<tr>
            <td>Doanh số vượt trội:</td>
            <td>' . formatCurrency($contract->total_extra_cost) . '</td>
            <td>Thành tiền sau Doanh số vượt trội:</td>
            <td>' . formatCurrency($contract->cost_after_commission) . '</td>
        </tr>';
        $data = $data . '<tr>
            <td>Chi phí vận chuyển:</td>
            <td>' . formatCurrency($contract->delivery_cost) . '</td>
            <td>Tổng chi phí:</td>
            <td>' . formatCurrency($contract->sum_cost) . '</td>
        </tr>';
        $data = $data . '<tr>
            <td>Thuế Doanh số vượt trội:</td>
            <td>' . formatCurrency($contract->vat_extra_cost) . '</td>
			<td>Tổng trước thuế:</td>
            <td>' . formatCurrency($contract->cost_before_vat) . '</td>
        </tr>';
        $data = $data . '<tr>
            <td>Hoa hồng:</td>
            <td>' . formatCurrency($contract->commission_cost) . '</td>
			<td>VAT:</td>
            <td>' . formatCurrency($contract->vat_cost) . '</td>
        </tr>';
        $data = $data . '<tr>
            <td></td>
            <td></td>
            <td>Tổng thanh toán:</td>
            <td>' . formatCurrency($contract->payed_cost) . '</td>
        </tr>';
        $result = '<div><b>Thông tin thanh toán hợp đồng:</b></div>
        <br>
        <table style="width: 100%; table-layout: fixed;">
            <tbody>'
            . $data .
            '</tbody>
        </table>';
        return $result;
    }

    public static function searchByFilter($request)
    {
        $result = self::with([
            'employee_create' => withInfo(),
            'approver' => withInfo(),
            'contractable' => function ($q) {
                $q->select(['id', 'code', 'customer_id', 'type'])
                    ->with([
                        'customer' => function ($q1) {
                            $q1->select(['id', 'fullname']);
                        }
                    ]);
            },
        ]);
        if ($request->type == 'all') {
            if (auth()->user()->can('Xem tất cả phiếu yêu cầu xuất bán hàng mượn của tổng công ty')) {
            } else if (auth()->user()->can('Xem tất cả phiếu yêu cầu xuất bán hàng mượn của công ty')) {
                $result->where('company_id', auth()->user()->info->company_id);
            } else if (auth()->user()->can('Xem tất cả phiếu yêu cầu xuất bán hàng mượn của phòng ban')) {
                $department_ids = EmployeeManageDepartment::query()
                    ->where('employee_id', auth()->user()->id)
                    ->where('company_id', auth()->user()->info->company_id)
                    ->pluck('department_id')
                    ->toArray();
                $result->whereIn('department_id', $department_ids);
            } else {
                $result->where('created_by', auth()->user()->id);
            }
            $result->where(function ($q) {
                $q->where('status', '!=', 3)->orWhere(function ($q1) {
                    $q1->where('status', 3)->where('created_by', auth()->user()->id);
                });
            });
        }
        else if ($request->type == 'accounting' && Auth::user()->can('Kế toán kho')) {
            $result = $result->where('status', '!=', 0)->where('company_id', auth()->user()->info->company_id)->where('status', '!=', 3);
        } else if ($request->type == 'create_adjust') {
            $result = $result->where('company_id', auth()->user()->info->company_id)->whereIn('status', [1,12,13]);
        } else if ($request->type == 'waiting_approve') {
            $result = $result->where(function ($sql) {
                if (auth()->user()->hasPermissionTo('Trưởng phòng duyệt xuất hàng vượt hạn mức công nợ')) {
                    $departments = EmployeeManageDepartment::query()
                        ->where('employee_id', auth()->user()->id)
                        ->where('company_id', auth()->user()->info->company_id)->pluck('department_id')->toArray();
                    $sql->orWhere(function ($sql) use ($departments) {
                        $sql->where('status', self::CHO_TP_DUYET)
                            ->whereIn('department_id', $departments);
                    });
                }
                if (auth()->user()->hasPermissionTo('Ban giám đốc duyệt xuất hàng vượt hạn mức công nợ')) {
                    $sql->orWhere('status', self::CHO_BGD_DUYET);
                }
                $sql->orWhere(function ($q) {
                    $q->where('company_id', auth()->user()->info->company_id)->where('status', 2);
                });
            });
        } else {
            if ($request->type == 'return') {
                $result = $result->whereIn('status', [1, 13])
                    ->where('created_by', Auth::user()->id);
            } else {
                $result = $result->where('created_by', Auth::user()->id);
            }
        }


        if ($request->contract_id) {
            $result = $result->where('contractable_id', $request->contract_id);
        }

        if ($request->contract_type) {
            $result = $result->where('contractable_type', $request->contract_type);
        }


        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->export_type)) {
            $result = $result->where('type', $request->export_type);
        }

        if (!empty($request->approver)) {
            $result = $result->where('approver_id', $request->approver);
        }

        if (!empty($request->contract_code)) {
            $result = $result->whereHasMorph('contractable', [WrServiceContract::class, FirmContract::class], function ($q) use ($request) {
                $q->where('code', 'like', '%' . $request->contract_code . '%');
            });
        }

        if (!empty($request->customer)) {
            $result = $result->whereHasMorph('contractable', [WrServiceContract::class, FirmContract::class], function ($q) use ($request) {
                $q->where('customer_id', $request->customer);
            });
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->startDate)) {
            $result = $result->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $result = $result->where('created_at', '<=', $request->endDate);
        }

        if (!empty($request->productName)) {
            $ids = BorrowSellRequestProduct::where('product_name', 'like',
                '%' . $request->productName . '%')->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', array_unique($ids));
        }

        if (!empty($request->productCode)) {
            $ids = BorrowSellRequestProduct::where('code', 'like',
                '%' . $request->productCode . '%')->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', array_unique($ids));
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        $result = $result->where(function ($q) {
            $q->where('created_by', Auth::user()->id)
                ->orWhere('status','!=',3);
        });

        return $result;
    }

    function generateCode()
    {
        $this->code = "PYCXBHM-" . generateCode(5, $this->id);
        $this->save();
    }

    public function canEdit()
    {
        return $this->status == 3 && Auth::user()->id == $this->created_by;
    }

    public function canView()
    {
        if (Auth::user()->can("Kế toán kho") && $this->status != 3) {
            return true;
        }
        if (auth()->user()->can('Xem tất cả phiếu yêu cầu xuất bán hàng mượn của tổng công ty') || auth()->user()->can('Xem tất cả phiếu yêu cầu xuất bán hàng mượn của công ty')
            || auth()->user()->can('Xem tất cả phiếu yêu cầu xuất bán hàng mượn của phòng ban')) return true;
        // if (in_array(Auth::user()->id, Warehouse::getAccountantIdsOfWarehouses($this->warehouse_ids)) && $this->status != 3) return true;
        if ($this->created_by == Auth::user()->id) {
            return true;
        }
        return false;
    }

    public function canApprove()
    {
        if ($this->status != 2 || !Auth::user()->can("Kế toán kho")) {
            return false;
        }
        // if ($this->status != 2 || !in_array(Auth::user()->id, Warehouse::getAccountantIdsOfWarehouses($this->warehouse_ids))) return false;
        return true;
    }

    public function canManagerApprove()
    {
        $departments = EmployeeManageDepartment::query()
                        ->where('employee_id', auth()->user()->id)
                        ->where('company_id', auth()->user()->info->company_id)->pluck('department_id')->toArray();
        if (auth()->user()->can('Trưởng phòng duyệt xuất hàng vượt hạn mức công nợ') && in_array($this->department_id, $departments) && $this->status == self::CHO_TP_DUYET) return true;
        return false;
    }

    public function canBoardOfManagerApprove()
    {
        if (auth()->user()->can('Ban giám đốc duyệt xuất hàng vượt hạn mức công nợ') && $this->status == self::CHO_BGD_DUYET) return true;
        return false;
    }

    public function approve()
    {
        $this->status = 1;
        $this->approver_id = Auth::user()->id;
        $this->approved_time = Carbon::now();
        $this->save();

        $notification = new Notification();
        $notification->url = route("borrowSellRequest.show", $this->id, false);
        $notification->content = Auth::user()->fullname . ' vừa duyệt yêu cầu xuất bán hàng mượn: <b>' . $this->code . '</b>';
        $notification->status = 0;
        $notification->receiver_id = $this->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_" . $this->created_by, messageFromNotification($notification));
    }

    public function canReturn()
    {
        if (!in_array($this->status, [1,13])) {
            return false;
        }
        $exist = ProductImportRequest::where('borrow_sell_request_id', $this->id)
            ->where('is_complete', false)
            ->first();
        if ($exist) {
            return false;
        }
        foreach ($this->products as $p) {
            if ($p->approved_qty > $p->returned_qty) {
                return true;
            }
        }
        return false;
    }

    public function syncTabs($tabs) {
        BorrowSellRequestTabProductDetail::query()->where('borrow_sell_request_id', $this->id)->delete();
        BorrowSellRequestTabProduct::query()->where('borrow_sell_request_id', $this->id)->delete();
        BorrowSellRequestTab::query()->where('parent_id', $this->id)->delete();
        foreach ($tabs as $tab) {
            $t = new BorrowSellRequestTab();
            $t->parent_id = $this->id;
            $t->firm_contract_id = $this->contractable_id;
            $t->firm_contract_tab_id = $tab['firm_contract_tab_id'];
            $t->name = $tab['name'] ?? '';
            $t->save();
            $t->syncTabProducts($tab['products']);
        }
    }

    public static function getExportForAssembly ($request) {
        $data = BorrowSellRequestProduct::query()->from('borrow_sell_request_products')
        ->where('borrow_sell_request_products.parent_id', $request->exportable_id)
        ->leftJoinSub(function ($query) {
            // đánh dấu đã giao việc
            $query->select([
                    'assembly_request_details.product_id',
                    'assembly_request_details.product_code',
                    'assembly_request_details.unit_id',
                    'assembly_request_details.exportable_id as exportable_id',
                    'assembly_request_details.exportable_type as exportable_type',
                    \DB::raw('COALESCE(SUM(assembly_request_details.assign_qty), 0) as assign_qty')
                ])
                ->from('assembly_request_details')
                ->where('assembly_request_details.need', 1)
                ->where('assembly_request_details.exportable_type', BorrowSellRequest::class)
                ->groupBy('assembly_request_details.product_id', 'assembly_request_details.product_code', 'assembly_request_details.unit_id', 'assembly_request_details.exportable_id', 'assembly_request_details.exportable_type');
        }, 'subquery_alias_1', function ($join) {
            $join->on('subquery_alias_1.product_id', '=', 'borrow_sell_request_products.product_id')
                ->on('subquery_alias_1.unit_id', '=', 'borrow_sell_request_products.unit_id')
                ->on('subquery_alias_1.product_code', '=', 'borrow_sell_request_products.code')
                ->on('subquery_alias_1.exportable_id', '=', 'borrow_sell_request_products.parent_id');
        })
        ->leftJoinSub(function ($query) {
            // đánh dấu đang có yêu cầu lắp đặt bàn giao
            $query->select([
                    'assembly_request_details.product_id',
                    'assembly_request_details.product_code',
                    'assembly_request_details.unit_id',
                    'assembly_request_details.exportable_id as exportable_id',
                    'assembly_request_details.exportable_type as exportable_type',
                    \DB::raw('COALESCE(SUM(assembly_request_details.qty), 0) as assigning_qty')
                ])
                ->from('assembly_request_details')
                ->where('assembly_request_details.need', 1)
                ->where('assembly_request_details.exportable_type', BorrowSellRequest::class)
                ->where('assembly_request_details.assign_qty', 0)
                ->groupBy('assembly_request_details.product_id', 'assembly_request_details.product_code', 'assembly_request_details.unit_id', 'assembly_request_details.exportable_id', 'assembly_request_details.exportable_type');
        }, 'subquery_alias_2', function ($join) {
            $join->on('subquery_alias_2.product_id', '=', 'borrow_sell_request_products.product_id')
                ->on('subquery_alias_2.unit_id', '=', 'borrow_sell_request_products.unit_id')
                ->on('subquery_alias_2.product_code', '=', 'borrow_sell_request_products.code')
                ->on('subquery_alias_2.exportable_id', '=', 'borrow_sell_request_products.parent_id');
        })
        ->select([
            'borrow_sell_request_products.id as id',
            'borrow_sell_request_products.parent_id as parent_id',
            'borrow_sell_request_products.product_id as product_id',
            'borrow_sell_request_products.code as product_code',
            'borrow_sell_request_products.product_name as product_name',
            'borrow_sell_request_products.model_id as model_id',
            'borrow_sell_request_products.model_name as model_name',
            'borrow_sell_request_products.brand_name as brand_name',
            'borrow_sell_request_products.brand_id as brand_id',
            'borrow_sell_request_products.unit_id as unit_id',
            'borrow_sell_request_products.unit_name as unit_name',
            'borrow_sell_request_products.unit_coefficient as unit_coefficient',
            'borrow_sell_request_products.qty as available_qty',
            'borrow_sell_requests.id as exportable_id',
            'borrow_sell_requests.code as exportable_code',
            \DB::raw('COALESCE(subquery_alias_1.assign_qty, 0) as assign_qty'),
            \DB::raw('COALESCE(subquery_alias_2.assigning_qty, 0) as assigning_qty')
        ])
        ->leftJoin('borrow_sell_requests', 'borrow_sell_requests.id', '=', 'borrow_sell_request_products.parent_id')
        ->get();

        $result = [];
        foreach ($data as $item) {
            if ($item->available_qty - $item->assign_qty - $item->assigning_qty > 0) {
                $item->qty = $item->available_qty - $item->assign_qty - $item->assigning_qty;
                $item->exportable_type = BorrowSellRequest::class;
                $result[] = $item;
            }
        }
        return $result;
    }
}
