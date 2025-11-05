<?php

namespace App\Model\Warehouse;

use App\BaseModel;
use App\Contract;
use App\Employee;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\CostDebt;
use App\Model\Accounting\Work;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrServiceContractExtendProductServiceItem;
use App\Model\Customers\WrServiceContractMerchandise;
use App\Model\Customers\WrServiceContractProductItem;
use App\Model\Sale\Customer;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Contract\FirmContractTab;
use App\Model\Sale\Firm\Contract\FirmContractTabProduct;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ProjectContractTab;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\SupportAccounting;
use App\Product;
use Auth;
use DB;

class BorrowSell extends BaseModel
{
    public CONST HANG_THUONG = 1;
    public CONST HANG_KM = 2;

    const DANG_QUYET_TOAN = 12;
    const DA_QUYET_TOAN = 13;

    public function contractable()
    {
        return $this->morphTo('contractable');
    }

    public function parent () {
        return $this->belongsTo('App\Model\Warehouse\BorrowSellRequest', 'borrow_sell_request_id','id');
    }

    public function firm_contract_tab()
    {
        return $this->belongsTo(FirmContractTab::class);
    }

    public function getProductExportRequestsAttribute () {
        return $this->parent->product_export_requests;
    }

    public function products () {
        return $this->hasMany('App\Model\Warehouse\BorrowSellProduct', 'parent_id','id');
    }

    public function accounting() {
        return $this->morphMany(AccountDetail::class, 'invoiceable')->where('money_value_exchange', '<>', 0)->orderBy('group')->orderBy('type')->orderBy('id');
    }

    public function bills()
    {
        return $this->morphMany(AccountDetail::class, 'billable');
    }

    public function tabs()
    {
        return $this->hasMany(BorrowSellTab::class, 'parent_id');
    }

    public function tabProductDetails()
    {
        return $this->hasMany(BorrowSellTabProductDetail::class, 'borrow_sell_id');
    }

    public function getLinkAttribute()
    {
        return '<a href="'.route('borrowSell.show', $this->id).'" target="_blank">'.$this->code.'</a>';
    }

    public static function getDataForRender()
    {
        return BorrowSell::query()
        ->select(['borrow_sells.id', 'borrow_sells.code', 'borrow_sells.sum_amount_after_extra', 'borrow_sells.status', 'bsr.code as export_request_code', 'bsr.id as export_request_id'])
        ->leftJoin('borrow_sell_requests as bsr', 'borrow_sells.borrow_sell_request_id', '=', 'bsr.id')
        ->whereIn('borrow_sells.status', [1,12,13])
        ->get()->keyBy('id')->toArray();
    }

    public static function getDataForShow($id, $contractable_type = Contract::class) {
        $result = self::where('id', $id)
            ->with([
                'parent',
                'accounting.account',
                'accounting.refs',
                'accounting.customer',
                'accounting.product',
                'accounting.employee.info',
                'accounting.obj_department',
                'accounting.obj_part',
                'accounting.work',
                'accounting.supplier',
                'employee_create.info',
                'contractable' => function($q) {
                    $q->with([
                        'customer' => function($q1) {
                            $q1->select(['id', 'fullname', 'code', 'mobile']);
                        },
                        'support_accounting'
                    ]);
                },
                'products' => function($q) use ($contractable_type) {
                    $q->with([
                        'objectable' => function ($q1) use ($contractable_type) {
                            if ($contractable_type == WrServiceContract::class) {
                                $q1->select(['id', 'root_qty as quantity', 'exported_qty']);
                            } else {
                                $q1->select(['id', 'quantity', 'exported_qty']);
                            }
                        },
                        'contract_promotion' => function($q1) {
                            $q1->select(['id', 'quantity', 'exported_qty']);
                        },
                        'details' => function($q1) {
                            $q1->with([
                                'product_export_request' => function($q2) {
                                    $q2->select(['id', 'code']);
                                },
                                'product_export_request_detail'
                            ]);
                        }
                    ]);
                },
                'tabs.products' => function ($q) use ($contractable_type) {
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
                }
            ])
            ->firstOrFail();
        $result->product_export_requests;
        $contract = $result->contractable;
        $result->contract = $contract->toArray();
        $result->contract_link = $contract->link;
        $data = $result->toArray();
        if ($contractable_type == FirmContract::class) {
            $total_discount = $contract->total_product_discount;
            $total_extra = $contract->total_product_extra;
            $total_after_extra = $contract->total_product_cost + $total_extra;
            $firm_contract_tab = count($result->tabs) ? $result->tabs[0]->firm_contract_tab : $result->firm_contract_tab;

            $data['contract']['sale_invoice'] = $total_discount;
            $data['contract']['vat_cost'] = $data['contract']['total_vat'];
            $data['contract']['payed_cost'] = $data['contract']['total_after_vat'];

            $data['contract']['cost_after_commission'] = $total_after_extra;
            $data['contract']['vat_percent'] = $firm_contract_tab->vat_percent;
            $data['contract']['sale_invoice_percent'] = round($total_discount / $total_after_extra * 100, 2);
            $support_accounting = $result->contractable->support_accounting;
            $support_accounting->commission_cost = $support_accounting->total_market_costs;
            $support_accounting->commission_cost_percent = $support_accounting->market_costs_percent;
            $data['contract']['support_accounting'] = $support_accounting;
        } elseif (!$contract->sale_invoice_percent && $contract->sale_invoice) {
            $data['contract']['sale_invoice_percent'] = $contract->sale_invoice / $contract->cost_after_commission * 100;
        }
        foreach ($data['products'] as $key => $p) {
            $data['products'][$key]['contract_product'] = $p['objectable'];
            unset($data['products'][$key]['objectable']);
        }
        return $data;
    }

    public function getPrintDataAttribute() {
        // $result = [];
        // $result['LOGO'] = $this->employee_create->info->company->logo;
        // $result['CONG_TY'] = $this->employee_create->info->company->name;
        // $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
        // $result['SO_PHIEU'] = $this->code;
        // $result['SO_HOP_DONG'] = $this->contract ? $this->contract->code : '_____';
        // $result['NGAY_YEU_CAU'] = Carbon::parse($this->created_at)->format('d/m/Y');
        // $result['MA_KH'] = $this->customer ? $this->customer->code : '_____';
        // $result['TEN_KH'] = $this->customer_name ? $this->customer_name : '_____';
        // $result['TEN_DON_VI'] = $this->customer_type == 1 ? $this->gara_name : ($this->customer_short_name ? $this->customer_short_name : $this->customer_name);
        // $result['CMT_MST'] = $this->identity_card_number ? $this->identity_card_number : '_____';
        // $result['NGUOI_LIEN_HE'] = $this->customer_type == 1 ? $this->customer_name : $this->customer_contact_name;
        // $result['DIEN_THOAI_LIEN_HE'] = $this->customer_type == 1 ? $this->customer_mobile : $this->customer_contact_phone;
        // $result['DIA_CHI_GIAO_HANG'] = $this->delivery_place ? $this->delivery_place : '_____';
        // $result['DIA_CHI_KH'] = $this->customer_address ? $this->customer_address : '_____';
        // $result['SDT_KH'] = $this->customer_mobile ? $this->customer_mobile : '_____';
        // $result['NGUOI_YEU_CAU'] = $this->employee_create->fullname;
        // $result['PHONG_BAN'] = $this->department;
        // $result['DIEN_THOAI'] = $this->employee_phone;
        // $result['EMAIL'] = $this->employee_email;
        // $result['GHI_CHU'] = $this->note ? $this->note : '_____';
        // $result['CHI_TIET'] = $this->product_table;
        // $result['THONG_TIN_THANH_TOAN_HOP_DONG'] = $this->contract_payment_table;
//        return $result;
    }

    public function getProductTableAttribute() {
        $data = '';
        $products = ProductExportRequestDetail::where('parent_id', $this->id)->where('need_export', true)->with(['brand', 'unit'])->get();
        foreach ($products as $index => $product) {
            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center">'.($index + 1).'</td>';
            $data = $data.'<td>'.$product->product_name.'</td>';
            $data = $data.'<td>'.$product->model_name.'</td>';
            $data = $data.'<td>'.$product->code.'</td>';
            $data = $data.'<td>'.$product->brand_name.'</td>';
            $data = $data.'<td>'.$product->unit_name.'</td>';
            $data = $data.'<td style="text-align: center">'.formatCurrency($product->qty).'</td>';
            $data = $data.'<td>'.formatCurrency($product->price).'</td>';
            $data = $data.'<td style="text-align: right">'.formatCurrency($product->total_amount).'</td>';
            $data = $data.'</tr>';
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên hàng hóa</b></td>
                    <td style="text-align: center"><b>Model</b></td>
                    <td style="text-align: center"><b>Mã hàng hóa</b></td>
                    <td style="text-align: center"><b>Thương hiệu</b></td>
                    <td style="text-align: center"><b>ĐV</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                    <td style="text-align: center"><b>Đơn giá</b></td>
                    <td style="text-align: center"><b>Thành tiền</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '<tr>
                <td style="text-align: center" colspan="6"><b>Tổng cộng</b></td>
                <td style="text-align: center"><b>'.formatCurrency($this->sum_qty).'</b></td>
                <td></td>
                <td style="text-align: right"><b>'.formatCurrency($this->sum_amount).'</b></td>
            </tr>
            </tbody>
        </table>';
        return $result;
    }

    public static function searchByFilter($request) {
        $user = auth()->user();

        $result = self::with([
            'employee_create' => withInfo(),
            'parent' => function($q) {
                $q->select(['id', 'code', 'created_by'])
                    ->with([
                        'employee_create' => withInfo(),
                    ]);
            },
            'contractable' => function($q) {
                $q->select(['id', 'code', 'customer_id'])
                    ->with([
                        'customer' => function($q1) {
                            $q1->select(['id', 'fullname', 'code']);
                        }
                    ]);
            },
        ]);

        if ($request->_type == 'all') {
            if ($user->hasPermissionTo('Xem tất cả phiếu xuất bán hàng mượn của tổng công ty')) {
            } else if ($user->hasPermissionTo('Xem tất cả phiếu xuất bán hàng mượn của công ty')) {
                $result->where(function ($q) use ($request, $user) {
                    $q->whereHas('employee_create.info', function ($q) use ($request, $user) {
                        $q->where('company_id', $user->info->company_id);
                    });
                });
            } else if($user->hasPermissionTo('Xem tất cả phiếu xuất bán hàng mượn của phòng ban')) {
                $department_ids = EmployeeManageDepartment::where('employee_id',
                    $user->id)->where('company_id', $user->info->company_id)->pluck('department_id')->toArray();
                $result->where(function ($q) use ($request, $user, $department_ids) {
                    $q->whereHas('employee_create.info', function ($q) use ($request, $user, $department_ids) {
                        $q->whereIn('department_id', $department_ids);
                    });
                });
            } else if($user->hasPermissionTo('Xem tất cả phiếu xuất bán hàng mượn của bộ phận')) {
                $part_ids = EmployeeManagePart::where('employee_id',
                    $user->id)->pluck('part_id')->toArray();
                $result->where(function ($q) use ($request, $user, $part_ids) {
                    $q->whereHas('employee_create.info', function ($q) use ($request, $user, $part_ids) {
                        $q->whereIn('part_id', $part_ids);
                    });
                });
            } else {
                $result->where('created_by', $user->id);
            }
            $result->where(function ($qu) {
                $qu->where('status', '!=', 3)->orWhere(function ($q) {
                    $q->where('created_by', auth()->user()->id)->where('status', 3);
                });
            });
        }

        if ($request->_type == 'index') {
            $result->where('created_by', auth()->user()->id);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->contract_code)) {
            $result = $result->whereHasMorph('contractable', [
                FirmContract::class,
                WrServiceContract::class
            ],
                function ($q) use ($request) {
                        $q->where('code', 'like', "%".$request->contract_code."%");
                });
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->requester)) {
            $request_ids = BorrowSellRequest::where('created_by', $request->requester)->pluck('id')->toArray();
            $result = $result->whereIn('borrow_sell_request_id', $request_ids);
        }

        if (!empty($request->request_code)) {
            $request_ids = BorrowSellRequest::where('code', 'like', '%'.$request->request_code.'%')->pluck('id')->toArray();
            $result = $result->whereIn('borrow_sell_request_id', $request_ids);
        }

        if (!empty($request->customer)) {
            $customer = $request->customer;
            $result->whereHasMorph('contractable', [ServiceContract::class, Contract::class, ProjectContract::class],
                function ($q) use ($customer) {
                    $q->whereHas('customer', function ($q) use ($customer) {
                        $q->where('customer_id', $customer);
                    });
                });
        }

        if (!empty($request->product_name)) {
            $product_ids = Product::where('name', 'like', '%'.$request->product_name.'%')->orWhere('code', 'like', '%'.$request->product_name.'%')->pluck('id')->toArray();
            $ids = BorrowSellProduct::whereIn('product_id', $product_ids)->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->startDate)) {
            $result = $result->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $result = $result->where('created_at', '<=', $request->endDate);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        if (!empty($request->company)) {
            $result = $result->where(function ($q) use ($request, $user) {
                $q->whereHas('employee_create.info', function ($q) use ($request, $user) {
                    $q->where('company_id', $request->company);
                });
            });
        }

        if (!empty($request->department)) {
            $result = $result->where(function ($q) use ($request, $user) {
//                $q->whereHas('employee_create.info', function ($q) use ($request, $user) {
//                    $q->where('department_id', $request->department);
//                });
                $q->whereHas('parent', function ($q) use ($request, $user) {
                    $q->whereHas('employee_create.info', function ($q) use ($request, $user) {
                        $q->where('department_id', $request->department);
                    });
                });

            });
        }

        return $result;
    }

    function generateCode() {
        $this->code = "PXBHM-".generateCode(5, $this->id);
        $this->save();
    }

    public function canView() {
        if (Auth::user()->can("Kế toán kho") && $this->status != 3) return true;
        if ($this->created_by == Auth::user()->id) return true;
        return false;
    }

    public function updateWarehouse() {
        foreach($this->products as $p) {
            if ($this->contractable->need_check_exported || ($this->contractable_type == FirmContract::class && !count($this->tabs)) || $this->contractable_type == WrServiceContract::class) {
                if ($this->type == self::HANG_THUONG) {
                    $p->objectable->exported_qty += $p->qty;
                    $p->objectable->save();
                    if ($this->contractable_type == WrServiceContract::class) {
                        $contract_item = $p->objectable;
                        $objectable = $contract_item->objectable;
                        $objectable->exported_qty += $p->qty;
                        $objectable->save();
                    }
                } elseif ($p->contract_promotion) {
                    $p->contract_promotion->exported_qty += $p->qty;
                    $p->contract_promotion->save();
                }
            }
            if ($this->type == self::HANG_THUONG) {
                $request_product = BorrowSellRequestProduct::where('parent_id', $this->borrow_sell_request_id)
                    ->where('objectable_id', $p->objectable_id)
                    ->where('objectable_type', $p->objectable_type)
                    ->firstOrFail();
                $request_product->approved_qty = $p->qty;
                $request_product->save();
            } else {
                $request_product = BorrowSellRequestProduct::where('parent_id', $this->borrow_sell_request_id)
                    ->where('contract_promotion_id', $p->contract_promotion_id)
                    ->firstOrFail();
                $request_product->approved_qty = $p->qty;
                $request_product->save();
            }
            foreach($p->details as $d) {
                $request_detail = BorrowSellRequestProductDetail::where('parent_id', $request_product->id)
                    ->where('product_export_request_detail_id', $d->product_export_request_detail_id)
                    ->firstOrFail();
                $request_detail->approved_qty = $d->qty;
                $request_detail->save();

                $qty = $d->qty * $p->unit_coefficient;
                $d->product_export_request_detail->borrow_returned_qty += $qty;
                $d->product_export_request_detail->returned_by_sell += $qty;
                $d->product_export_request_detail->save();
                $not_finished = ProductExportRequestDetail::where('parent_id', $d->product_export_request_id)
                    ->whereRaw('base_exported_qty > borrow_returned_qty')
                    ->first();
                if (!$not_finished) {
                    $product_export_request = ProductExportRequest::findOrFail($d->product_export_request_id);
                    $product_export_request->borrow_status = ProductExportRequest::DA_TRA;
                    $product_export_request->save();
                }
            }
        }

        if (count($this->tabs)) {
            $tabs = $this->tabs;
            foreach ($tabs as $tab) {
                $products = $tab->products;
                foreach ($products as $p) {
                    $contract_product = FirmContractTabProduct::query()
                        ->where([
                            'firm_contract_id' => $p->firm_contract_id,
                            'parent_id' => $p->firm_contract_tab_id,
                            'product_id' => $p->product_id,
                            'unit_id' => $p->unit_id
                        ])
                        ->first();
                    $contract_product->exported_qty += $p->qty;
                    $contract_product->save();

                    BorrowSellRequestTabProduct::query()
                        ->where([
                            'borrow_sell_request_id' => $this->borrow_sell_request_id,
                            'firm_contract_tab_id' => $p->firm_contract_tab_id,
                            'product_id' => $p->product_id,
                            'unit_id' => $p->unit_id
                        ])->update([
                            'approved_qty' => $p->qty
                        ]);
                    $details = $p->details;
                    foreach ($details as $detail) {
                        BorrowSellRequestTabProductDetail::query()
                            ->where([
                                'borrow_sell_request_id' => $this->borrow_sell_request_id,
                                'firm_contract_tab_id' => $p->firm_contract_tab_id,
                                'product_export_request_id' => $detail->product_export_request_id,
                                'product_export_request_detail_id' => $detail->product_export_request_detail_id,
                                'product_id' => $detail->product_id,
                                'unit_id' => $detail->unit_id
                            ])->update(['approved_qty' => $detail->qty]);
                    }
                }
            }
        }
    }

    public function accountingDeliveryTrip () {
        $works = Work::getByCode();
        $cost_debts = CostDebt::getByCode();
        $group = 1;
        $borrow_sell_request = $this->parent;
        $product_export_requests = $borrow_sell_request->product_export_requests;
        $accounts = [];
        foreach ($product_export_requests as $product_export_request) {
            if ($product_export_request->is_export_direct) continue;
            $warehouse_export_request_ids = WarehouseExportRequest::query()->where('product_export_request_id', $product_export_request->id)->pluck('id');
            $warehouse_export = WarehouseExport::query()->whereIn('warehouse_export_request_id', $warehouse_export_request_ids)->first();
            $activity = ActivityHasDeliveryTrip::query()->where('warehouse_export_id', $warehouse_export->id)->first();
            if (!$activity) continue;
            // check chuyen xe da dc hach toan
            $acs = AccountDetail::query()->where('invoiceable_id', $activity->delivery_trip_id)->where('invoiceable_type', DeliveryTrip::class)->get();
            if (count($acs) == 0) continue;

            $trip = $activity->trip;
            $is_company_pay = $trip->company_pay > 0 ? true : false;

            if ($is_company_pay) {
                AccountDetail::createDataSaveDept($accounts, 6427, $activity->total_cost_transition, AccountDetail::TYPE_DEPT, [3351], [
                    Employee::class => $product_export_request->created_by,
                    'group' => $group,
                    CostDebt::class => $cost_debts['TVC'] ?? 0
                ]);
            } else {
                AccountDetail::createDataSaveDept($accounts, 3351, $activity->total_cost_transition, AccountDetail::TYPE_DEPT, [3351], [
                    Employee::class => $product_export_request->created_by,
                    'group' => $group,
                    Work::class => $works['TVC'] ?? 0
                ]);
            }
            AccountDetail::createDataSaveDept($accounts, 3351, $activity->total_cost_transition, AccountDetail::TYPE_HAS, [3351], [
                Employee::class => $product_export_request->created_by,
                'group' => $group,
                Work::class => $works['TVC'] ?? 0
            ]);
            AccountDetail::saveAccountDetail($accounts, $activity->delivery_trip_id, DeliveryTrip::class);
        }
    }

    public function getDataCreateDept() {
        $accounts = [];
        $works = Work::getByCode();
        $contract = $this->contractable;
        $group = 1;
        if (get_class($contract) == WrServiceContract::class) {
            // hạch toán doanh thu
            AccountDetail::createDataSaveDept($accounts, 1311, $this->sum_amount_after_extra_after_vat, AccountDetail::TYPE_DEPT, [5111, 33311], [Customer::class => $contract->customer_id, 'group' => $group]);
            AccountDetail::createDataSaveDept($accounts, 5111, $this->sum_amount_after_extra, AccountDetail::TYPE_HAS, [1311], [Employee::class => $contract->created_by, 'employee_department_id' => $contract->department_id, 'group' => $group, Work::class => $works['DTHH'] ?? '']);
            AccountDetail::createDataSaveDept($accounts, 33311, $this->sum_amount_after_extra_vat, AccountDetail::TYPE_HAS, [1311], ['group' => $group]);


            // hạch toán chiết khấu
            $discount = 0;
            foreach ($this->products as $product) {
                $discount += ($product->rebate_price) * $product->qty;
            }
            $discount_vat = $contract->vat_percent * $discount / 100;
            $group = $group + 1;
            AccountDetail::createDataSaveDept($accounts, 5211, $discount, AccountDetail::TYPE_DEPT, [1311], [Employee::class => $contract->created_by, 'employee_department_id' => $contract->department_id, 'group' => $group, Work::class => $works['CKHH'] ?? '']);
            AccountDetail::createDataSaveDept($accounts, 33311, $discount_vat, AccountDetail::TYPE_DEPT, [1311], ['group' => $group]);
            AccountDetail::createDataSaveDept($accounts, 1311, ($discount + $discount_vat), AccountDetail::TYPE_HAS, [5211, 33311], [Customer::class => $contract->customer_id, 'group' => $group]);


            // Hạch toán giảm trừ doanh thu
            $sale_invoice = 0;
            foreach ($this->products as $product) {
                $sale_invoice += ($product->price + $product->extra_price - $product->allocated_price - $product->rebate_price) * $product->qty;
            }
            $sale_invoice_vat = $contract->vat_percent * $sale_invoice / 100;

            $group = $group + 1;
            AccountDetail::createDataSaveDept($accounts, 5213, $sale_invoice, AccountDetail::TYPE_DEPT, [1311], [Employee::class => $contract->created_by, 'employee_department_id' => $contract->department_id, 'group' => $group, Work::class => $works['GGHH'] ?? '']);
            AccountDetail::createDataSaveDept($accounts, 33311, $sale_invoice_vat, AccountDetail::TYPE_DEPT, [1311], ['group' => $group]);
            AccountDetail::createDataSaveDept($accounts, 1311, ($sale_invoice + $sale_invoice_vat), AccountDetail::TYPE_HAS, [5213, 33311], [Customer::class => $contract->customer_id, 'group' => $group]);

            // hach toan gia von
            $sum_export_price = 0;
            $group = $group + 1;
            foreach ($this->products as $product) {
                $total = $product->export_price * $product->qty * $product->unit_coefficient;
                $sum_export_price += $total;
                AccountDetail::createDataSaveDept($accounts, 1561, $total, AccountDetail::TYPE_HAS, [632], [Product::class => $product->product_id, 'group' => $group]);
            }
            AccountDetail::createDataSaveDept($accounts, 632, $sum_export_price, AccountDetail::TYPE_DEPT, [1561], ['group' => $group]);
            $support_accounting = $contract->support_accounting();
            $support_accounting = $support_accounting->first();
            if ($support_accounting) {
                // tính phần trăm giá trị lần xuất hàng trên tổng giá trị HD trước thuế không bao gồm chi phí và vận chuyển
                // (thành tiền bán sau gửi - giảm giá bán - chiết khấu) / (tổng giá trị HD - chi phí,vận chuyển)
                $total_cost_without_delivery = $support_accounting->before_vat_total - $support_accounting->before_vat_other_cost - $support_accounting->before_vat_delivery_cost;
                $percent_export_not_cost = $total_cost_without_delivery ? ($this->sum_amount_after_extra - $sale_invoice - $discount) / $total_cost_without_delivery : 0;

                foreach ($support_accounting->departments as $department) {
                    if ($department->is_main) {
                        $department_root = $department->department_root;
                    } else {
                        $department_root = $department->objectable;
                    }

                    $manager_department = $department_root->department_lead ?? null;
                    $account_number = 35241;

                    if (!$manager_department) {
                        return [false, 'Chưa cấu hình trưởng phòng '.$department_root->name.'!'];
                    }

                    // nhân viên
                    foreach ($department->employees as $support_accounting_employee) {
                        // Phần trăm tính hoa hồng của khách hàng
                        $commission_sale_percent = $support_accounting_employee->commission_sale_percent;
                        if ($department->is_main == 1) { // phòng thực hiện
                            // hạch toán thưởng thực hiện hợp đồng
                            $diff_employee_amount = $percent_export_not_cost * $support_accounting->contract_performance_bonus_before_vat * ($department->diff_employee_percent / 100) * ($commission_sale_percent / 100);
                            $group = $group + 1;
                            AccountDetail::createDataSaveDept($accounts, 5211, $diff_employee_amount, AccountDetail::TYPE_DEPT, [35241], [Employee::class => $contract->created_by, 'employee_department_id' => $department->department_id, Work::class => $works['TTHHD'], 'group' => $group]);
                            AccountDetail::createDataSaveDept($accounts, 35241, $diff_employee_amount, AccountDetail::TYPE_HAS, [5211], [Employee::class => $support_accounting_employee->employee_id, 'employee_department_id' => $department->department_id, Work::class => $works['TTHHD'], 'group' => $group]);
                            // hạch toán thuế tncn tạm tính
                            $corporate_income_tax = $percent_export_not_cost * $support_accounting->personal_income_tax * ($department->diff_employee_percent / 100) * ($commission_sale_percent / 100);
                            $group = $group + 1;
                            AccountDetail::createDataSaveDept($accounts, 35241, $corporate_income_tax, AccountDetail::TYPE_DEPT, [3335], [Employee::class => $support_accounting_employee->employee_id, 'employee_department_id' => $department->department_id, Work::class => $works['TTHHD'], 'group' => $group]);
                            AccountDetail::createDataSaveDept($accounts, 3335, $corporate_income_tax, AccountDetail::TYPE_HAS, [35241], [Employee::class => $support_accounting_employee->employee_id, 'employee_department_id' => $department->department_id, Work::class => $works['TTHHD'], 'group' => $group]);
                        }
                        $group = $group + 1;
                        $month_employee_amount = $percent_export_not_cost * $department->month_employee_amount * ($commission_sale_percent / 100);
                        AccountDetail::createDataSaveDept($accounts, 6411, $month_employee_amount, AccountDetail::TYPE_DEPT, [$account_number], ['group' => $group]);
                        AccountDetail::createDataSaveDept($accounts, $account_number, $month_employee_amount, AccountDetail::TYPE_HAS, [6411], [Employee::class => $support_accounting_employee->employee_id, 'employee_department_id' => $department->department_id, Work::class => $works['TNST'] ?? '', 'group' => $group]);
                        // hạch toán hoa hồng cho nv kinh doanh sau quyết toán
                        $group = $group + 1;
                        $after_settlement_employee_amount = $percent_export_not_cost * $department->after_settlement_employee_amount * ($commission_sale_percent / 100);
                        AccountDetail::createDataSaveDept($accounts, 6411, $after_settlement_employee_amount, AccountDetail::TYPE_DEPT, [35241], ['group' => $group]);
                        AccountDetail::createDataSaveDept($accounts, 35241, $after_settlement_employee_amount, AccountDetail::TYPE_HAS, [6411], [Employee::class => $support_accounting_employee->employee_id, 'employee_department_id' => $department->department_id, Work::class => $works['TNSQ'] ?? '', 'group' => $group]);
                    }

                    // trưởng bộ phận
                    $manager_part_accounted = [];
                    foreach ($department->employees as $employee) {
                        $manager_part = $employee->part->part_lead ?? null;
                        if ($manager_part && !in_array($manager_part->id, $manager_part_accounted)) {
                            array_push($manager_part_accounted, $manager_part->id);
                            if ($department->is_main == 1) {
                                // hạch toán thưởng thực hiện hợp đồng
                                $diff_part_lead_amount = $percent_export_not_cost * $support_accounting->contract_performance_bonus_before_vat * ($department->diff_part_lead_percent / 100);
                                $group = $group + 1;
                                AccountDetail::createDataSaveDept($accounts, 5211, $diff_part_lead_amount, AccountDetail::TYPE_DEPT, [35241], [Employee::class => $contract->created_by, 'employee_department_id' => $department->department_id, Work::class => $works['TTHHD'], 'group' => $group]);
                                AccountDetail::createDataSaveDept($accounts, 35241, $diff_part_lead_amount, AccountDetail::TYPE_HAS, [5211], [Employee::class => $manager_part->id, 'employee_department_id' => $department->department_id, Work::class => $works['TTHHD'], 'group' => $group]);
                                // hạch toán thuế tncn tạm tính
                                $corporate_income_tax = $percent_export_not_cost * $support_accounting->personal_income_tax * ($department->diff_part_lead_percent / 100);
                                $group = $group + 1;
                                AccountDetail::createDataSaveDept($accounts, 35241, $corporate_income_tax, AccountDetail::TYPE_DEPT, [3335], [Employee::class => $manager_part->id, 'employee_department_id' => $department->department_id, Work::class => $works['TTHHD'], 'group' => $group]);
                                AccountDetail::createDataSaveDept($accounts, 3335, $corporate_income_tax, AccountDetail::TYPE_HAS, [35241], [Employee::class => $manager_part->id, 'employee_department_id' => $department->department_id, Work::class => $works['TTHHD'], 'group' => $group]);
                            }
                            $group = $group + 1;
                            $month_part_lead_amount = $percent_export_not_cost * $department->month_part_lead_amount * ($employee->commission_sale_percent / 100);
                            // hạch toán hoa hông theo tháng
                            AccountDetail::createDataSaveDept($accounts, 6411, $month_part_lead_amount, AccountDetail::TYPE_DEPT, [$account_number], ['group' => $group]);
                            AccountDetail::createDataSaveDept($accounts, $account_number, $month_part_lead_amount, AccountDetail::TYPE_HAS, [6411], [Employee::class => $manager_part->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNST'] ?? '', 'group' => $group]);
                            // hạch toán hoa hồng sau quyết toán
                            $group = $group + 1;
                            $after_settlement_part_lead_amount = $percent_export_not_cost * $department->after_settlement_part_lead_amount * ($employee->commission_sale_percent / 100);
                            AccountDetail::createDataSaveDept($accounts, 6411, $after_settlement_part_lead_amount, AccountDetail::TYPE_DEPT, [35241], ['group' => $group]);
                            AccountDetail::createDataSaveDept($accounts, 35241, $after_settlement_part_lead_amount, AccountDetail::TYPE_HAS, [6411], [Employee::class => $manager_part->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNSQ'] ?? '', 'group' => $group]);
                        }
                    }

                    // Trưởng phòng
                    if ($department->is_main == 1) { // phòng thực hiện
                        // hạch toán thưởng thực hiện hợp đồng
                        $diff_department_lead_amount = $percent_export_not_cost * $support_accounting->contract_performance_bonus_before_vat * ($department->diff_department_lead_percent / 100);
                        $group = $group + 1;
                        AccountDetail::createDataSaveDept($accounts, 5211, $diff_department_lead_amount, AccountDetail::TYPE_DEPT, [35241], [Employee::class => $contract->created_by, 'employee_department_id' => $department->department_id, Work::class => $works['TTHHD'], 'group' => $group]);
                        AccountDetail::createDataSaveDept($accounts, 35241, $diff_department_lead_amount, AccountDetail::TYPE_HAS, [5211], [Employee::class => $manager_department->id, 'employee_department_id' => $department->department_id, Work::class => $works['TTHHD'], 'group' => $group, 'employee_department_id' => $department_root->id]);
                         // hạch toán thuế tncn tạm tính
                        $corporate_income_tax = $percent_export_not_cost * $support_accounting->personal_income_tax * ($department->diff_department_lead_percent / 100);
                        $group = $group + 1;
                        AccountDetail::createDataSaveDept($accounts, 35241, $corporate_income_tax, AccountDetail::TYPE_DEPT, [3335], [Employee::class => $manager_department->id, 'employee_department_id' => $department->department_id, Work::class => $works['TTHHD'], 'group' => $group, 'employee_department_id' => $department_root->id]);
                        AccountDetail::createDataSaveDept($accounts, 3335, $corporate_income_tax, AccountDetail::TYPE_HAS, [35241], [Employee::class => $manager_department->id, 'employee_department_id' => $department->department_id, Work::class => $works['TTHHD'], 'group' => $group]);
                    }
                    $group = $group + 1;
                    // hạch toán hoa hông theo tháng
                    $month_department_lead_amount = $percent_export_not_cost * $department->month_department_lead_amount;
                    AccountDetail::createDataSaveDept($accounts, 6411, $month_department_lead_amount, AccountDetail::TYPE_DEPT, [$account_number], ['group' => $group]);
                    AccountDetail::createDataSaveDept($accounts, $account_number, $month_department_lead_amount, AccountDetail::TYPE_HAS, [6411], [Employee::class => $manager_department->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNST'] ?? '',  'group' => $group, 'employee_department_id' => $department_root->id]);
                    $group = $group + 1;
                    // hạch toán hoa hồng sau quyết toán
                    $after_settlement_department_lead_amount = $percent_export_not_cost * $department->after_settlement_department_lead_amount;
                    AccountDetail::createDataSaveDept($accounts, 6411, $after_settlement_department_lead_amount, AccountDetail::TYPE_DEPT, [35241], ['group' => $group]);
                    AccountDetail::createDataSaveDept($accounts, 35241, $after_settlement_department_lead_amount, AccountDetail::TYPE_HAS, [6411], [Employee::class => $manager_department->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNSQ'] ?? '', 'group' => $group, 'employee_department_id' => $department_root->id]);
                }

                // hạch toán quỹ quản lý rủi ro phòng
                foreach ($support_accounting->departments as $department) {
                    $risk_fund_amount = $percent_export_not_cost * $department->risk_fund_amount;
                    $group = $group + 1;
                    AccountDetail::createDataSaveDept($accounts, 6411, $risk_fund_amount, AccountDetail::TYPE_DEPT, [35241], ['group' => $group]);
                    AccountDetail::createDataSaveDept($accounts, 35241, $risk_fund_amount, AccountDetail::TYPE_HAS, [6411], [$department->objectable_type => $department->objectable_id,  Work::class => $works['RRP'] ?? '', 'group' => $group]);
                }
            } else {
                return [false, ' Không tìm thấy hạch toán của hợp đồng '.$contract->code."\n"];
            }
        }
        return [true, $accounts];

    }

    public function syncTabs($tabs) {
        BorrowSellTabProductDetail::query()->where('borrow_sell_id', $this->id)->delete();
        BorrowSellTabProduct::query()->where('borrow_sell_id', $this->id)->delete();
        BorrowSellTab::query()->where('parent_id', $this->id)->delete();
        foreach ($tabs as $tab) {
            $t = new BorrowSellTab();
            $t->parent_id = $this->id;
            $t->firm_contract_id = $this->contractable_id;
            $t->firm_contract_tab_id = $tab['firm_contract_tab_id'];
            $t->name = $tab['name'] ?? '';
            $t->save();
            $t->syncTabProducts($tab['products']);
        }
    }


}
