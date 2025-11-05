<?php

namespace App\Model\Warehouse;

use App\Contract;
use App\Employee;
use App\Helpers\FilterDepartmentHelper;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\AccountDetailRef;
use App\Model\Accounting\CostDebt;
use App\Model\Accounting\CustomerDept;
use App\Model\Accounting\Work;
use App\Model\Common\Company;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Model\Common\Notification;
use App\Model\Common\Vehicle;
use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrServiceContractExtendProductServiceItem;
use App\Model\Customers\WrServiceContractItem;
use App\Model\Customers\WrServiceContractMerchandise;
use App\Model\Customers\WrServiceContractProductItem;
use App\Model\Order\InlandBuyContract;
use App\Model\Order\InlandBuyContract2;
use App\Model\Product\Unit;
use App\Model\Sale\ContractAccounting;
use App\Model\Sale\ContractProduct;
use App\Model\Sale\ContractPromotion;
use App\Model\Sale\Customer;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Contract\FirmContractComboGroupOptionProduct;
use App\Model\Sale\Firm\Contract\FirmContractTab;
use App\Model\Sale\Firm\Contract\FirmContractTabProduct;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ProjectContractTabProduct;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\ServiceContractAccounting;
use App\Model\Sale\ServiceContractItemProduct;
use App\Model\Sale\Supplier;
use App\Model\Sale\SupportAccounting;
use App\Product;
use Auth;
use Carbon\Carbon;
use DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;

class ProductExport extends ExportModel
{
    public const CHUA_THANH_TOAN = 1;
    public const DA_THANH_TOAN = 2;

    const DANG_QUYET_TOAN = 12;
    const DA_QUYET_TOAN = 13;

    protected $dates = ['created_at', 'updated_at', 'approved_time'];

    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            if ($model->is_export_direct) {
                if ($model->type == 9) {
                    $parent = $model->join_export_request;
                } else {
                    $parent = $model->product_export_request;
                }
            } else {
                $parent = $model->warehouse_export;
            }
            FilterDepartmentHelper::saveInfo($model, $parent);
        });
    }

    public function warehouse_export()
    {
        return $this->belongsTo('App\Model\Warehouse\WarehouseExport', 'warehouse_export_id', 'id');
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function product_transfer()
    {
        return $this->belongsTo('App\Model\Warehouse\ProductTransfer', 'product_transfer_id', 'id');
    }

    public function product_export_request()
    {
        return $this->belongsTo('App\Model\Warehouse\ProductExportRequest', 'product_export_request_id', 'id');
    }

    public function parent()
    {
        return $this->belongsTo('App\Model\Warehouse\ProductExportRequest', 'product_export_request_id', 'id');
    }

    public function join_export_request()
    {
        return $this->belongsTo('App\Model\Warehouse\JoinExportRequest', 'join_export_request_id', 'id');
    }

    public function split_export_request()
    {
        return $this->belongsTo('App\Model\Warehouse\SplitExportRequest', 'split_export_request_id', 'id');
    }

    public function contract()
    {
        return $this->belongsTo(Contract::class, 'contract_id', 'id');
    }

    public function service_contract()
    {
        return $this->belongsTo('App\Model\Sale\ServiceContract', 'service_contract_id', 'id');
    }

    public function wr_service_contract()
    {
        return $this->belongsTo(WrServiceContract::class, 'wr_service_contract_id', 'id');
    }

    public function project_contract()
    {
        return $this->belongsTo(ProjectContract::class);
    }

    public function firm_contract()
    {
        return $this->belongsTo(FirmContract::class);
    }

    public function firm_contract_tab()
    {
        return $this->belongsTo(FirmContractTab::class);
    }

    public function customer()
    {
        return $this->belongsTo('App\Model\Sale\Customer', 'customer_id', 'id');
    }

    public function vehicle_owner()
    {
        return $this->belongsTo('App\Model\Sale\Supplier', 'vehicle_owner_id', 'id');
    }

    public function vehicle_company()
    {
        return $this->belongsTo('App\Model\Common\Company', 'vehicle_company_id', 'id');
    }

    public function vehicle()
    {
        return $this->belongsTo('App\Model\Common\Vehicle', 'vehicle_id', 'id');
    }

    public function payer_company()
    {
        return $this->belongsTo('App\Model\Common\Company', 'payer_company_id', 'id');
    }

    public function products()
    {
        return $this->hasMany('App\Model\Warehouse\ProductExportDetail', 'parent_id', 'id');
    }

    public function getIsCompletedAttribute()
    {
        return $this->status == 1;
    }

    public function accounting()
    {
        return $this->morphMany(AccountDetail::class, 'invoiceable')->where('money_value_exchange', '<>', 0)->orderBy('group')->orderBy('type')->orderBy('id');
    }

    public function bills()
    {
        return $this->morphMany(AccountDetail::class, 'billable');
    }

    public function tabs()
    {
        return $this->hasMany(ProductExportTab::class, 'parent_id');
    }

    public function arrange_delivery()
    {
        return $this->hasOne(ProductImportExportArrangeDelivery::class, 'parent_id', 'id')->where('type_name', 'export');
    }

    public function executors()
    {
        return $this->hasMany(ProductImportExportArrangeDeliveryExecutor::class, 'parent_id', 'id')->where('type', 2);
    }

    public function acc_warehouses ()
    {
        return $this->hasMany(ProductExportDetailAccounting::class, 'product_export_id', 'id');
    }

    public function getContractLinkAttribute()
    {
        if ($this->firm_contract) {
            return $this->firm_contract->link;
        } elseif ($this->wr_service_contract) {
            return $this->wr_service_contract->link;
        } else {
            return '';
        }
    }

    public function getLinkAttribute()
    {
        return '<a href="' . route('productExport.show', $this->id) . '" target="_blank">' . $this->code . '</a>';
    }

    public static function getDataForRender()
    {
        return ProductExport::query()
        ->select(['product_exports.id', 'product_exports.code', 'product_exports.sum_amount_after_extra', 'product_exports.status', 'export_request.code as export_request_code', 'export_request.id as export_request_id'])
        ->leftJoin('product_export_requests as export_request', 'product_exports.product_export_request_id', 'export_request.id')
        ->whereIn('product_exports.status', [1,12,13])
        ->get()
        ->keyBy('id')->toArray();

    }

    public static function getDataForEdit($id)
    {
        $data = ProductExport::where('id', $id)
            ->with([
                'warehouse_export' => function ($q) {
                    $q->with([
                        'warehouse_export_request' => function ($q) {
                            $q->select(['id', 'code', 'product_export_request_id'])
                                ->with([
                                    'products' => function ($q1) {
                                        $q1->select(['*'])->with(['acc_warehouses']);
                                    }
                                ]);
                        },
                        'employee_create' => withInfo(),
                        'warehouse',
                        'customer' => function ($q) {
                            $q->select(['id', 'fullname', 'code']);
                        },
                        'receiver' => withInfo(),
                        'trips' => function ($q) {
                            $q->with([
                                'trip',
                                'vehicle',
                                'vehicle_owner' => function ($q) {
                                    $q->select(['id', 'fullname']);
                                },
                                'vehicle_company' => function ($q1) {
                                    $q1->select(['id', 'name']);
                                },
                            ]);
                        },
                        'contract',
                        'service_contract',
                        'project_contract',
                        'firm_contract',
                    ]);
                },
                'products' => function ($q) {
                    $q->with(['lot', 'acc_warehouses', 'product_export_request_detail', 'product.model', 'product.units']);
                },
                'employee_create' => withInfo(),
                'product_export_request',
                'join_export_request',
                'split_export_request',
                'tabs.products',
                'arrange_delivery',
                'executors'
            ])
            ->firstOrFail();
        foreach ($data->products as $product) {
            $product->product_name = $product->product->name;
            $product->code = $product->product->code;
            $product->model_name = $product->product->model->name;
            $product->unit_name = $product->product->base_unit->name;
        }
        $result = $data->toArray();
        if ($data->type == self::XUAT_HANG_THUONG || $data->type == self::XUAT_HANG_KM) {
            $contract = $data->contract;
            $result['contract'] = $contract;
        }
        if ($data->type == self::XUAT_BAN_DICH_VU) {
            $service_contract = $data->service_contract;
            $result['service_contract'] = $service_contract;
        } elseif ($data->type == self::XUAT_BAN_HD_HANG) {
            $firm_contract = $data->firm_contract;
            $firm_contract_tab = count($data->tabs) ? $data->tabs[0]->firm_contract_tab : $data->firm_contract_tab;
            $data->firm_contract->vat_percent = $firm_contract_tab->vat_percent;

            $total_discount = $firm_contract->total_product_discount;
            $total_after_extra = $firm_contract->total_product_cost + $firm_contract->total_product_extra;
            $firm_contract->sale_invoice = $total_discount;
            $firm_contract->sale_invoice_percent = round($total_discount / $total_after_extra * 100, 2);
            $firm_contract->cost_after_commission = $total_after_extra;
            $result['firm_contract'] = $firm_contract;
        }
        if ($data->product_export_request) {
            $result['export_requester'] = $data->product_export_request->employee_create->fullname;
            $result['export_request_department'] = $data->product_export_request->employee_create->info->department->name;
            if ($data->type == self::XUAT_TRA_NCC) {
                $product_import_request = $data->product_export_request->product_import_request;
                if ($product_import_request->type == ImportModel::MUA_HANG_TRONG_NUOC) { // mua hàng ngoài
                    $contract_id = $product_import_request->product_arrived_notify->inland_buy_contract_id;
                    $contract_code = $product_import_request->product_arrived_notify->inland_contract->code;
                    $contract_type = InlandBuyContract::class;
                    $supplier_code = $product_import_request->product_arrived_notify->supplier->code;
                    $supplier_name = $product_import_request->product_arrived_notify->supplier->fullname;
                }
                if ($product_import_request->type == ImportModel::MUA_HANG_TRONG_NUOC_MOI) { // mua hàng trong nước
                    $contract_id = $product_import_request->inland_product_arrived_notify->inland_buy_contract2_id;
                    $contract_code = $product_import_request->inland_product_arrived_notify->contract->code;
                    $contract_type = InlandBuyContract2::class;
                    $supplier_code = $product_import_request->inland_product_arrived_notify->supplier->code;
                    $supplier_name = $product_import_request->inland_product_arrived_notify->supplier->fullname;
                }
                $result['contract_code'] = $contract_code ?? '';
                $result['contract_id'] = $contract_id ?? '';
                $result['contract_type'] = $contract_type ?? '';
                $result['supplier_code'] = $supplier_code ?? '';
                $result['supplier_name'] = $supplier_name ?? '';
            }

        }

        if ($data->join_export_request) {
            $result['export_requester'] = $data->join_export_request->employee_create->fullname;
            $result['export_request_department'] = $data->join_export_request->employee_create->info->department->name;
        }

        if ($data->split_export_request) {
            $result['export_requester'] = $data->split_export_request->employee_create->fullname;
            $result['export_request_department'] = $data->split_export_request->employee_create->info->department->name;
        }


        return $result;
    }

    public static function getDataForShow($id)
    {
        $data = ProductExport::where('id', $id)
            ->with([
                'accounting.account',
                'accounting.refs',
                'accounting.customer',
                'accounting.employee.info',
                'accounting.product',
                'accounting.obj_department',
                'accounting.obj_part',
                'accounting.work',
                'accounting.cost_debt',
                'accounting.supplier',
                'warehouse_export' => function ($q) {
                    $q->with([
                        'employee_create' => withInfo(),
                        'warehouse',
                        'customer' => function ($q) {
                            $q->select(['id', 'fullname', 'code']);
                        },
                        'receiver' => withInfo(),
                        'trips' => function ($q) {
                            $q->with([
                                'trip',
                                'vehicle_owner' => function ($q) {
                                    $q->select(['id', 'fullname']);
                                },
                                'vehicle_company' => function ($q1) {
                                    $q1->select(['id', 'name']);
                                },
                            ]);
                        },
                        'warehouse_export_request.employee_create' => withInfo(),
                        'contract',
                        'service_contract',
                        'project_contract',
                        'firm_contract'
                    ]);
                },
                'products' => function ($q) {
                    $q->with(['lot', 'acc_warehouses', 'product_export_request_detail']);
                },
                'employee_create' => withInfo(true),
                'product_transfer',
                'contract' => function ($q) {
                    $q->select(['id', 'code', 'delivery_cost', 'vat_percent', 'type', 'sale_invoice_percent']);
                },
                'service_contract' => function ($q) {
                    $q->select(['id', 'code', 'delivery_cost', 'vat_percent', 'sale_invoice', 'cost_after_commission']);
                },
                'firm_contract' => function ($q) {
                    $q->select(['id', 'code', 'total_product_discount', 'total_product_extra', 'total_product_cost']);
                },
                'wr_service_contract',
                'product_export_request' => function ($q) {
                    $q->with([
                        'employee_create' => withInfo(),
                        'customer' => function ($q) {
                            $q->select(['id', 'fullname', 'code']);
                        },
                    ]);
                },
                'join_export_request',
                'split_export_request',
                'tabs.products',
                'arrange_delivery',
                'executors'
            ])
            ->firstOrFail();
        foreach ($data->products as $product) {
            $product->product_name = $product->product->name;
            $product->code = $product->product->code;
            $product->model_name = $product->product->model->name;
            $product->unit_name = $product->product->base_unit->name;
        }
        $data->is_export_direct = (bool) $data->is_export_direct;
        if ($data->type == self::XUAT_BAN_HD_HANG) {
            $firm_contract = $data->firm_contract;
            $firm_contract_tab = count($data->tabs) ? $data->tabs[0]->firm_contract_tab : $data->firm_contract_tab;
            if ($firm_contract_tab) {
                $firm_contract->vat_percent = $firm_contract_tab->vat_percent;
            } else {
                $firm_contract->vat_percent = $data->vat_percent;
            }
            $total_discount = $firm_contract->total_product_discount;
            $total_after_extra = $firm_contract->total_product_cost + $firm_contract->total_product_extra;
            $firm_contract->sale_invoice = $total_discount;
            $firm_contract->sale_invoice_percent = round($total_discount / $total_after_extra * 100, 2);
            $firm_contract->cost_after_commission = $total_after_extra;
            $data->firm_contract = $firm_contract;
        }

        if ($data->product_export_request) {
            $data->export_requester = $data->product_export_request->employee_create->fullname;
            $data->export_request_department = $data->product_export_request->employee_create->info->department->name;
            if ($data->type == self::XUAT_TRA_NCC) {
                $product_import_request = $data->product_export_request->product_import_request;
                if ($product_import_request->type == ImportModel::MUA_HANG_TRONG_NUOC) { // mua hàng ngoài
                    $contract_id = $product_import_request->product_arrived_notify->inland_buy_contract_id;
                    $contract_code = $product_import_request->product_arrived_notify->inland_contract->code;
                    $contract_type = InlandBuyContract::class;
                    $supplier_code = $product_import_request->supplier->code;
                    $supplier_name = $product_import_request->supplier->fullname;
                }
                if ($product_import_request->type == ImportModel::MUA_HANG_TRONG_NUOC_MOI) { // mua hàng trong nước
                    $contract_id = $product_import_request->inland_product_arrived_notify->inland_buy_contract2_id;
                    $contract_code = $product_import_request->inland_product_arrived_notify->contract->code;
                    $contract_type = InlandBuyContract2::class;
                    $supplier_code = $product_import_request->inland_product_arrived_notify->supplier->code;
                    $supplier_name = $product_import_request->inland_product_arrived_notify->supplier->fullname;
                }
                $data->contract_code = $contract_code ?? '';
                $data->contract_id = $contract_id ?? '';
                $data->contract_type = $contract_type ?? '';
                $data->supplier_code = $supplier_code ?? '';
                $data->supplier_name = $supplier_name ?? '';
            }
        }

        if ($data->join_export_request) {
            $data->export_requester = $data->join_export_request->employee_create->fullname;
            $data->export_request_department = $data->join_export_request->employee_create->info->department->name;
        }

        if ($data->split_export_request) {
            $data->export_requester = $data->split_export_request->employee_create->fullname;
            $data->export_request_department = $data->split_export_request->employee_create->info->department->name;
        }
        return $data;

    }

    /**
     * nợ => có
     * 1311 => 5111 | 33311: hạch toán doanh thu
     * 632 => 1561 * n (n là số sản phẩm) : hạch toán giá vốn
     * 5111 | 6411 => 35241: hạch toán chi phí nhân viên
     * 5213 => 35241: hạch toán chi phí khách hàng
     * 5211 | 33311 => 1311: hạch toán giảm trừ doanh thu
     * @return array[]|\array[][]
     */
    public function getAccountingAccountDetails(): array
    {
        $rows = $this->accounting;
        $revenue_rows = [
            'debt' => [],
            'has' => []
        ];
        $cost_rows = [
            'debt' => [],
            'has' => []
        ];
        $employee_rows = [
            'debt' => [],
            'has' => []
        ];
        $customer_rows = [
            'debt' => [],
            'has' => []
        ];
        $discount_rows = [
            'debt' => [],
            'has' => []
        ];

        foreach ($rows as $row) {
            if ($row->account->identify_number == 1311 && $row->type == 1) {
                $revenue_rows['debt'][] = $row;
            } elseif (($row->account->identify_number == 5111 || $row->account->identify_number == 33311) && $row->type == 2) {
                $revenue_rows['has'][] = $row;
            } elseif ($row->account->identify_number == 632 && $row->type == 1) {
                $cost_rows['debt'][] = $row;
            } elseif ($row->account->identify_number == 1561 && $row->type == 2) {
                $cost_rows['has'][] = $row;
            } elseif (($row->account->identify_number == 5211 || $row->account->identify_number == 6411) && $row->type == 1) {
                $employee_rows['debt'][] = $row;
            } elseif ($row->account->identify_number == 35241 && $row->type == 2) {
                $employee_rows['has'][] = $row;
            } elseif ($row->account->identify_number == 5211 && $row->type == 1) {
                $customer_rows['debt'][] = $row;
            } elseif ($row->account->identify_number == 35241 && $row->type == 2) {
                $customer_rows['has'][] = $row;
            } elseif (($row->account->identify_number == 5211 || $row->account->identify_number == 33311) && $row->type == 1) {
                $discount_rows['debt'][] = $row;
            } elseif ($row->account->identify_number == 1311 && $row->type == 2) {
                $discount_rows['has'][] = $row;
            }
        }

        return [
            'revenue' => $revenue_rows,
            'cost' => $cost_rows,
            'employee' => $employee_rows,
            'customer' => $customer_rows,
            'discount' => $discount_rows
        ];
    }

    /**
     * @return bool
     */
    public function canCreateDept()
    {
        return $this->status == 1 && $this->contract;
    }

    /**
     * @return array
     */
    public function getDataCreateDept()
    {
        $works = Work::getByCode();
        $accounts = [];
        $group = 1;
        if ($this->type == self::XUAT_BD_SC) {
            $contract = $this->wr_service_contract;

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
                            $month_part_lead_amount = $percent_export_not_cost * $department->month_part_lead_amount;
                            // hạch toán hoa hông theo tháng
                            AccountDetail::createDataSaveDept($accounts, 6411, $month_part_lead_amount, AccountDetail::TYPE_DEPT, [$account_number], ['group' => $group]);
                            AccountDetail::createDataSaveDept($accounts, $account_number, $month_part_lead_amount, AccountDetail::TYPE_HAS, [6411], [Employee::class => $manager_part->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNST'] ?? '', 'group' => $group]);
                            // hạch toán hoa hồng sau quyết toán
                            $group = $group + 1;
                            $after_settlement_part_lead_amount = $percent_export_not_cost * $department->after_settlement_part_lead_amount;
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
        } else if ($this->type == self::XUAT_MUON) {
            // hach toan gia von
            foreach ($this->products as $product) {
                $total = $product->export_price * $product->qty * $product->unit_coefficient;
                AccountDetail::createDataSaveDept($accounts, 157, $total, AccountDetail::TYPE_DEPT, [1561], [Product::class => $product->product_id, 'group' => $group]);
                AccountDetail::createDataSaveDept($accounts, 1561, $total, AccountDetail::TYPE_HAS, [157], [Product::class => $product->product_id, 'group' => $group]);
                $group = $group + 1;
            }
        } else if ($this->type == self::XUAT_HANG_KM || $this->type == self::XUAT_KM_HOP_DONG_NGUYEN_TAC) {
            foreach ($this->products as $product) {
                $total = $product->export_price * $product->qty * $product->unit_coefficient;
                AccountDetail::createDataSaveDept($accounts, 632, $total, AccountDetail::TYPE_DEPT, [1561], [Product::class => $product->product_id, 'group' => $group]);
                AccountDetail::createDataSaveDept($accounts, 1561, $total, AccountDetail::TYPE_HAS, [632], [Product::class => $product->product_id, 'group' => $group]);
                $group = $group + 1;
            }
        } else if ($this->type == self::XUAT_TRA_NCC) {
            foreach ($this->products as $product) {
                if($this->warehouse_export) {
                    $supplier_id = $this->warehouse_export->warehouse_export_request->product_export_request->product_import_request->supplier_id;
                } else if($this->product_export_request) {
                    $supplier_id = $this->product_export_request->product_import_request->supplier_id;
                }

                $giamua = $product->export_price * $product->qty * $product->unit_coefficient;

                $vat = 0;
                if($product->vat_percent) {
                    $vat = $giamua * $product->vat_percent / 100;
                }

                AccountDetail::createDataSaveDept($accounts, 3311, $giamua + $vat, AccountDetail::TYPE_DEPT, [156,33311], [Supplier::class => $supplier_id, 'group' => $group]);

                AccountDetail::createDataSaveDept($accounts, 156, $giamua, AccountDetail::TYPE_HAS, [3311], [Product::class => $product->product_id, 'group' => $group]);

                if($product->vat_percent) {
                    AccountDetail::createDataSaveDept($accounts, 33311, $vat, AccountDetail::TYPE_HAS, [3311], ['group' => $group]);
                }

                $group = $group + 1;
            }

        } else if ($this->type == self::XUAT_SAN_XUAT) {
            $total = 0;
            foreach ($this->products as $product) {
                $total += $product->export_price * $product->qty * $product->unit_coefficient;
            }
            // hạch toán doanh thu
            AccountDetail::createDataSaveDept($accounts, $this->account_debt, $total, AccountDetail::TYPE_DEPT, [], [
            CostDebt::class => $this->cost_debt_id ?? '',
            Work::class => $this->work ?? '',
            'group' => $group]);
            AccountDetail::createDataSaveDept($accounts, $this->account_has, $total, AccountDetail::TYPE_HAS, [], [
                CostDebt::class => $this->cost_debt_id ?? '',
                Work::class => $this->work ?? '',
                'group' => $group]);

        } else if ($this->type == self::XUAT_GHEP) {
            // hach toan gia von
            $sum_export_price = 0;
            $group = $group + 1;
            $account_has = [];
            foreach ($this->products as $product) {
                foreach ($product->acc_warehouses as $acc) {
                    $total = $acc->export_price * $acc->export_qty;
                    $sum_export_price += $total;
                    $account_has[] = $acc->account_has;
                }
            }
            $account_has = array_unique($account_has);
            $account_has = implode(',', $account_has);
            AccountDetail::createDataSaveDept($accounts, $this->account_debt, $sum_export_price, AccountDetail::TYPE_DEPT, [$account_has], ['group' => $group, 'work_id' => $this->work]);
            foreach ($this->products as $product) {
                foreach ($product->acc_warehouses as $acc) {
                    $total = $acc->export_price * $acc->export_qty;
                    AccountDetail::createDataSaveDept($accounts, $acc->account_has, $total, AccountDetail::TYPE_HAS, [$this->account_debt], [Product::class => $product->product_id, 'group' => $group]);
                }
            }
        } else if ($this->type == self::XUAT_TACH) {
            // hach toan gia von
            $sum_export_price = 0;
            $group = $group + 1;
            $account_has = [];
            foreach ($this->products as $product) {
                foreach ($product->acc_warehouses as $acc) {
                    $total = $acc->export_price * $acc->export_qty;
                    $sum_export_price += $total;
                    $account_has[] = $acc->account_has;
                }
            }
            $account_has = array_unique($account_has);
            $account_has = implode(',', $account_has);
            AccountDetail::createDataSaveDept($accounts, $this->account_debt, $sum_export_price, AccountDetail::TYPE_DEPT, [$account_has], ['group' => $group, 'work_id' => $this->work]);
            foreach ($this->products as $product) {
                foreach ($product->acc_warehouses as $acc) {
                    $sum_export_price += $total;
                    AccountDetail::createDataSaveDept($accounts, $acc->account_has, $total, AccountDetail::TYPE_HAS, [$this->account_debt], [Product::class => $product->product_id, 'group' => $group]);
                }
            }
        }

        return [true, $accounts];
    }


    public function getIsExportBaseUnitAttribute()
    {
        foreach ($this->products as $p) {
            if ($p->unit_id != $p->base_unit_id) return false;
        }
        return true;
    }

    public function getPrintDataAttribute()
    {
        $result = [];
        $result['LOGO'] = $this->employee_create->info->company->logo;
        $result['CONG_TY'] = $this->employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
        $result['SO_PHIEU'] = $this->code;
        $result['PHIEU_XUAT_KHO'] = $this->warehouse_export->code;
        $result['LOAI_XUAT'] = self::TYPES[$this->type];
        $result['THU_KHO'] = $this->warehouse_export->employee_create->fullname;
        $result['NGAY_LAP'] = Carbon::parse($this->created_at)->format('d/m/Y');
        $result['NGUOI_LAP'] = $this->employee_create->fullname;
        $result['SO_HOP_DONG'] = $result['HOP_DONG'] = $this->contract ? $this->contract->code : '';
        $result['KHACH_HANG'] = $this->warehouse_export->customer ? $this->warehouse_export->customer->fullname : '';
        $result['NGUOI_NHAN_HANG'] = $this->warehouse_export->receiver ? $this->warehouse_export->receiver->fullname : '';
        $result['GHI_CHU'] = $this->note;
        $result['CHI_TIET'] = $this->product_table;
        return $result;
    }

    public function getProductTableAttribute()
    {
        $data = '';
        $products = $this->products;
        $is_export_base_unit = $this->is_export_base_unit;

        foreach ($products as $index => $product) {
            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center">' . ($index + 1) . '</td>';
            $data = $data . '<td>' . $product->lot->code . '</td>';
            $data = $data . '<td>' . $product->lot->product_name . '</td>';
            $data = $data . '<td>' . $product->lot->unit_name . '</td>';
            $data = $data . '<td style="text-align: center">' . formatCurrency($product->lot->qty) . '</td>';
            if ($this->type == self::XUAT_HANG_THUONG || $this->type == self::XUAT_HANG_KM) {
                $data = $data . '<td style="text-align: center">' . formatCurrency($product->price + $product->extra_price) . '</td>';
                $data = $data . '<td style="text-align: center">' . formatCurrency(($product->price + $product->extra_price) * $product->lot->qty) . '</td>';
            } else {
                $data = $data . '<td style="text-align: center">' . formatCurrency($product->export_price * $product->unit_coefficient) . '/' . $product->lot->unit_name . '</td>';
                $data = $data . '<td style="text-align: center">' . formatCurrency($product->export_price * $product->unit_coefficient * $product->lot->qty) . '</td>';
            }
            $data = $data . '</tr>';
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td rowspan="2" style="text-align: center"><b>STT</b></td>
                    <td rowspan="2" style="text-align: center"><b>Mã hàng</b></td>
                    <td rowspan="2" style="text-align: center"><b>Tên hàng</b></td>
                    <td rowspan="2" style="text-align: center"><b>ĐVT</b></td>
                    <td rowspan="2" style="text-align: center"><b>SL</b></td>';
        $result = $result . '<td rowspan="2"><b>Đơn giá</b></td>';
        $result = $result . '<td rowspan="2"><b>Thành tiền</b></td>';
        $result = $result . '</tr>' .
            '</thead>
            <tbody>'
            . $data .
            '</tbody>
        </table>';
        return $result;
    }

    public static function searchByFilter($request)
    {
        $result = ProductExport::with([
            'employee_create' => withInfo(true),
            'firm_contract',
            'wr_service_contract',
            'warehouse_export' => function ($q) {
                $q->select(['id', 'code', 'warehouse_export_request_id'])->with([
                    'warehouse_export_request.employee_create' => withInfo(true)
                ]);
            },
            'product_export_request.employee_create' => withInfo(true),
            'contract' => function ($q) {
                $q->select(['id', 'type', 'code']);
            }
        ]);

        $user = Auth::user();
        if ($request->type == 'all') {
            if ($user->can('Xem phiếu xuất hàng theo tổng công ty')) {
            } elseif ($user->can('Xem phiếu xuất hàng theo công ty')) {
                $result = $result->where('company_id', $user->info->company_id);
            } elseif ($user->can('Xem phiếu xuất hàng theo phòng ban')) {
                $department_ids = EmployeeManageDepartment::query()
                    ->where('employee_id', auth()->user()->id)
                    ->where('company_id', auth()->user()->info->company_id)
                    ->pluck('department_id')
                    ->toArray();
                $result = $result->whereIn('department_id', $department_ids);
            } else {
                $result = $result->where('created_by', $user->id);
            }
            $result->where(function ($q) {
                $q->where('status', '!=', 3)->orWhere(function ($q1) {
                    $q1->where('status', 3)->where('created_by', auth()->user()->id);
                });
            });
        } else if ($request->type == 'forAccounting') {
            $result->whereIn('warehouse_id', Auth::user()->accounting_warehouse_ids);
        } else if ($request->type == 'bill_income_report_supplier') {
            $result->where('type', ProductExport::XUAT_TRA_NCC)->whereHas('product_export_request.product_import_request', function ($sql) use ($request) {
                $sql->where('supplier_id', $request->supplier_id);
            })->where('status', 1);
        } else $result = $result->where('created_by', Auth::user()->id);

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->company)) {
            $result = $result->where('company_id', $request->company);
        }

        if (!empty($request->department)) {
            $result = $result->where('department_id', $request->department);
        }

        if (!empty($request->employee_created_request)) {
            $result = $result->where('employee_created_request_id', $request->employee_created_request);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->warehouse_export)) {
            $warehouse_exports = WarehouseExport::where('code', 'like', '%' . $request->warehouse_export . '%')->pluck('id')->toArray();
            $result = $result->whereIn('warehouse_export_id', $warehouse_exports);
        }

        if (!empty($request->contract_code)) {
            $contracts = Contract::where('code', 'like', '%' . $request->contract_code . '%')->pluck('id')->toArray();
            $service_contracts = ServiceContract::where('code', 'like', '%' . $request->contract_code . '%')->pluck('id')->toArray();
            $project_contracts = ProjectContract::where('code', 'like', '%' . $request->contract_code . '%')->pluck('id')->toArray();
            $firm_contracts = FirmContract::where('code', 'like', '%' . $request->contract_code . '%')->pluck('id')->toArray();
            $wr_service_contracts = WrServiceContract::where('code', 'like', '%' . $request->contract_code . '%')->pluck('id')->toArray();

            $result = $result->where(function ($q) use ($contracts, $service_contracts, $project_contracts, $firm_contracts, $wr_service_contracts) {
                $q->whereIn('contract_id', $contracts)
                    ->orWhereIn('service_contract_id', $service_contracts)
                    ->orWhereIn('project_contract_id', $project_contracts)
                    ->orWhereIn('firm_contract_id', $firm_contracts)
                    ->orWhereIn('wr_service_contract_id', $wr_service_contracts);
            });
        }

        if (!empty($request->customer)) {
            $result = $result->where('customer_id', $request->customer);
        }

        if (!empty($request->export_type)) {
            $result = $result->where('type', $request->export_type);
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->warehouse_id)) {
            $result = $result->where('warehouse_id', $request->warehouse_id);
        }

        if (!empty($request->product_name)) {
            $product_ids = Product::where('name', 'like', '%' . $request->product_name . '%')->orWhere('code', 'like', '%' . $request->product_name . '%')->pluck('id')->toArray();
            $product_export_ids = ProductExportDetail::whereIn('product_id', $product_ids)->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', $product_export_ids);
        }

        if (!empty($request->startDate)) {
            $result = $result->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $result = $result->where('created_at', '<=', $request->endDate);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        if (!empty($request->requester)) {
            $request_ids = WarehouseExportRequest::where('created_by', $request->requester)->pluck('id')->toArray();
            $warehouse_export_ids = WarehouseExport::whereIn('warehouse_export_request_id', $request_ids)->pluck('id')->toArray();
            $result = $result->whereIn('warehouse_export_id', $warehouse_export_ids);
        }

        if (!empty($request->product_export_requester)) {
            $result = $result->where(function ($q) use ($request) {
                $product_request_ids = ProductExportRequest::where('created_by', $request->product_export_requester)->pluck('id')->toArray();
                $join_request_ids = JoinExportRequest::where('created_by', $request->product_export_requester)->pluck('id')->toArray();
                $split_request_ids = SplitExportRequest::where('created_by', $request->product_export_requester)->pluck('id')->toArray();
                $q->whereIn('product_export_request_id', $product_request_ids)->orWhereIn('join_export_request_id', $join_request_ids)->orWhereIn('split_export_request_id', $split_request_ids);
            });
        }

        return $result;
    }

    public function canEdit()
    {
        return $this->status == 3 && Auth::user()->id == $this->created_by;
    }

    public function canView()
    {
        if (auth()->user()->hasRole('Super Admin')) return true;
        if (Auth::user()->can('Kế toán kho') && Auth::user()->info->company_id == $this->company_id) return true;
        if(Auth::user()->id == $this->created_by) return true;
        return false;
    }

    public function generateCode()
    {
        $this->code = "PXH-" . generateCode(5, $this->id);
        $this->save();
    }

    public function syncTabs($tabs) {
        ProductExportTabProduct::where('product_export_id', $this->id)->delete();
        ProductExportTab::where('parent_id', $this->id)->delete();

        foreach ($tabs as $tab) {
            $t = new ProductExportTab();
            $t->parent_id = $this->id;
            $t->firm_contract_id = $this->firm_contract_id;
            $t->firm_contract_tab_id = $tab['firm_contract_tab_id'];
            $t->name = $tab['name'] ?? '';
            $t->save();
            $t->syncTabProducts($tab['products']);
        }
    }

    public function updateWarehouse()
    {
        if ($this->status != 1) return;
        if (!$this->is_export_direct) {
            $warehouse_export_request_id = $this->warehouse_export->warehouse_export_request_id;
            $warehouse_export_request = WarehouseExportRequest::findOrFail($warehouse_export_request_id);
            $warehouse_export_request->status = 4;
            $warehouse_export_request->is_complete = true;
            $warehouse_export_request->save();

            $this->warehouse_export->status = 1;
            $this->warehouse_export->handled_time = Carbon::now();
            $this->warehouse_export->save();
            Redis::publish("ke_toan_only_" . $this->warehouse_export->warehouse_id, $this->warehouse_export->activity_message);
        }

        if ($this->is_export_direct) {
            if ($this->type == self::XUAT_DIEU_CHUYEN_KHO_CHI_NHANH) {
                $employee_id = $this->product_export_request->product_transfer_requests[0]->created_by;
            } else if ($this->type == self::XUAT_GHEP) {
                $employee_id = $this->join_export_request->created_by;
            } else {
                $employee_id = $this->product_export_request->created_by;
            }
            foreach ($this->products as $product) {
                $total_product_import_direct_detail = ProductImportDirectDetail::query()
                        ->where('product_id', $product->product_id)
                        ->where('employee_id', $employee_id)
                        ->where('company_id', $this->company_id)
                        ->where('qty', '>', 0)
                        ->sum('qty');
                $product_import_direct_details = ProductImportDirectDetail::query()
                ->where('product_id', $product->product_id)
                ->where('employee_id', $employee_id)
                ->where('company_id', $this->company_id)
                ->where('qty', '>', 0)
                ->orderBy('created_at', 'ASC')
                ->get();
                $tmp_qty = $product->export_qty;

                if ($product_import_direct_details->count()) {
                    if ($tmp_qty > $total_product_import_direct_detail) dd('Có sai sót 1');

                    foreach ($product_import_direct_details as $detail) {
                        $detail_log = new ProductImportDirectDetailLog();
                        $detail_log->product_import_direct_detail_id = $detail->id;
                        $detail_log->objectable_type = get_class($product);
                        $detail_log->objectable_id = $product->id;
                        $detail_log->qty_before = $detail->qty;
                        if ($detail->qty > $tmp_qty) {
                            $detail->qty -= $tmp_qty;
                            $detail_log->change = -$tmp_qty;
                            $detail->save();
                            $tmp_qty = 0;
                        } else {
                            $tmp_qty = $tmp_qty - $detail->qty;
                            $detail_log->change = -$detail->qty;
                            $detail->qty = 0;
                            $detail->save();
                        }
                        $detail_log->qty_after = $detail->qty;
                        $detail_log->save();
                        if ($tmp_qty == 0) break;
                    }
                }
            }
        }

        $accounting_warehouse_id = null;
        foreach ($this->products as $product) {
            $stock = Stock::where('warehouse_id', $this->warehouse_id)->where('product_id', $product->product_id)->first();
            foreach ($product->acc_warehouses as $w) {
                $accounting_warehouse_id = $w->accounting_warehouse_id;
                $accounting_warehouse = AccountingWarehouse::query()->find($w->accounting_warehouse_id);
                $acc_stock = AccountingStock::query()->where('accounting_warehouse_id', $w->accounting_warehouse_id)
                ->where('product_id', $w->product_id);
                if ($stock && !$accounting_warehouse->is_import_export_direct) {
                    $acc_stock->where('stock_id', $stock->id);
                }
                $acc_stock = $acc_stock->first();
                if (!$acc_stock) {
                    Log::info('Lỗi. '.$w->product_id.'- '.$stock->id);
                }
                $export_qty = $w->qty * $product->unit_coefficient;
                $stock_log = new AccountingStockLog();
                $stock_log->accounting_stock_id = $acc_stock->id;
                $stock_log->qty_before = $acc_stock->qty;
                $stock_log->change = -$export_qty;
                $stock_log->qty_after = $acc_stock->qty - $export_qty;
                $stock_log->objectable_id = $w->id;
                $stock_log->objectable_type = get_class($w);

                $stock_log->save();

                $acc_stock->qty -= $export_qty;
                $acc_stock->save();

                $stock_log->value_before = $stock_log->calculateValue('before');
                $stock_log->value_after = $stock_log->calculateValue('after');
                $firm_contract = FirmContract::query()->where('id', $this->firm_contract_id)->first();
                if ($firm_contract && $firm_contract->is_zt) {
                    $stock_log->contractable_type = FirmContract::class;
                    $stock_log->contractable_id = $firm_contract->id;
                }

                $stock_log->save();
                if ($stock && !$accounting_warehouse->is_import_export_direct) {
                    $stock->accounting_qty -= $export_qty;
                    $stock->save();
                }





                if ($w->export_from_hold > 0) {
                    $employee_id = $this->product_export_request->created_by;
                    $hold_detail = HoldDetail::query()
                        ->where('product_id', $w->product_id)
                        ->where('employee_id', $employee_id)
                        ->where('customer_id', $this->customer_id)
                        ->where('warehouse_id', $this->warehouse_id)
                        ->first();
                    if ($w->export_from_hold > $hold_detail->qty) dd('Có sai sót');


                    $log = new HoldDetailLog();
                    $log->hold_detail_id = $hold_detail->id;
                    $log->objectable_type = get_class($w);
                    $log->objectable_id = $w->id;
                    $log->qty_before = $hold_detail->qty;
                    $log->change = -$w->export_from_hold;
                    $log->qty_after = $hold_detail->qty - $w->export_from_hold;
                    $log->save();

                    $hold_detail->qty -= $w->export_from_hold;
                    $hold_detail->save();
                }


                if ($w->export_from_prepick > 0) {
                    $employee_id = $this->product_export_request->created_by;
                    $total_prepick = PrepickDetail::query()
                        ->where('product_id', $w->product_id)
                        ->where('employee_id', $employee_id)
                        ->where('customer_id', $this->customer_id)
                        ->where('qty', '>', 0)
                        ->sum('qty');

                    if ($w->export_from_prepick > $total_prepick) dd('Có sai sót');

                    $prepick_details = PrepickDetail::query()
                        ->where('product_id', $w->product_id)
                        ->where('employee_id', $employee_id)
                        ->where('customer_id', $this->customer_id)
                        ->where('qty', '>', 0)
                        ->orderBy('expire_date', 'ASC')
                        ->get();
                    $tmp_qty = $w->export_from_prepick;
                    foreach ($prepick_details as $prepick) {
                        $prepick_log = new PrepickLog();
                        $prepick_log->prepick_detail_id = $prepick->id;
                        $prepick_log->objectable_type = get_class($w);
                        $prepick_log->objectable_id = $w->id;
                        $prepick_log->qty_before = $prepick->qty;
                        if ($prepick->qty > $tmp_qty) {
                            $prepick->qty -= $tmp_qty;
                            $prepick_log->change = -$tmp_qty;
                            $prepick->save();
                            $tmp_qty = 0;
                        } else {
                            $tmp_qty = $tmp_qty - $prepick->qty;
                            $prepick_log->change = -$prepick->qty;
                            $prepick->qty = 0;
                            $prepick->save();
                        }
                        $prepick_log->qty_after = $prepick->qty;
                        $prepick_log->save();
                        if ($tmp_qty == 0) break;
                    }
                }
            }

        }
        // tính giá vốn
        foreach ($this->products as $p) {
            /** @var ProductExportDetail $p */
            $p->calculateExportPrice();
        }
        if ($this->is_export_direct && $this->type == self::XUAT_GHEP) {
            // tự động tạo phiếu nhập hàng
            $import = new ProductImport();
            $import->code = randomString(20);
            $import->type = ImportModel::NHAP_GHEP;
            $import->department = auth()->user()->info->department->name;
            $import->employee_phone = auth()->user()->info->telephone;
            $import->employee_email = auth()->user()->info->email;
            $import->status = 1;
            $import->is_import_direct = 1;
            $import->approved_time = Carbon::now();
            $import->currency = 'VNĐ';
            $import->exchange_rate = 1;
            $import->transition_type = 1;
            $import->join_export_request_id = $this->join_export_request_id;
            $import->account_has = $this->account_debt;
            $import->work_id = $this->work;
            $import->save();
            $import->generateCode();
            $products = $this->join_export_request->products;
            foreach ($products as $product) {
                $detail = new ProductImportDetail();
                $detail->parent_id = $import->id;
                $detail->product_id = $product->product_id;
                $detail->unit_coefficient = $product->unit_coefficient;
                $detail->qty = $product->qty;
                $detail->detail_type = 1;
                $detail->import_qty = $product->qty * $product->unit_coefficient;
                $detail->supplier_price = $this->products->sum('export_price');
                $detail->save();

                $acc = new ProductImportDetailAccounting();
                $acc->product_import_detail_id = $detail->id;
                $acc->product_import_id = $import->id;
                $acc->product_id = $detail->product_id;
                $acc->accounting_warehouse_id = $accounting_warehouse_id;
                $acc->qty = $detail->qty;
                $acc->import_qty = $detail->import_qty;
                $acc->account_debt = $this->acc_warehouses[0]->account_has;
                $acc->save();
            }
            $import->updateWarehouse();
            $join_export_request = $import->join_export_request;
            $join_export_request->status = JoinExportRequest::HOAN_THANH;;
            $join_export_request->save();
            list($status, $data) = $import->getDataCreateDept();
            if ($status) {
                AccountDetail::saveAccountDetail($data, $import->id, ProductImport::class);
            }

        } else if ($this->type == self::XUAT_GHEP) {
            $warehouse_import = WarehouseImport::query()->where('join_export_request_id', $this->join_export_request_id)->first();
            if (!$warehouse_import) {
                // Nếu là xuất ghép thì tự động tạo phiếu nhập ghép tương ứng
                $warehouse_export = $this->warehouse_export;
                $user = $warehouse_export->employee_create;
                $import = new WarehouseImport();
                $import->code = randomString(20);
                $import->type = WarehouseImport::NHAP_GHEP;
                $import->department = $user->info->department->name;
                $import->employee_phone = $user->info->telephone;
                $import->employee_email = $user->info->email;
                $import->warehouse_id = $this->warehouse_id;
                $import->join_export_request_id = $this->join_export_request_id;
                $import->shipper = '';
                $import->note = '';
                $import->status = 2;
                $import->received_time = Carbon::now();
                $import->step = WarehouseImport::DANG_NHAP;
                $import->created_by = $user->id;
                $import->updated_by = $user->id;
                $import->save();

                $import->generateCode();

                $products = $this->join_export_request->products;
                foreach ($products as $product) {
                    $l = new WarehouseImportLot();
                    $l->parent_id = $import->id;
                    $l->product_id = $product->product_id;
                    $l->product_name = $product->product_name;
                    $l->model_id = $product->model_id;
                    $l->model_name = $product->model_name;
                    $l->unit_id = $product->unit_id;
                    $l->unit_name = $product->unit_name;
                    $l->brand_id = $product->brand_id;
                    $l->brand_name = $product->brand_name;
                    $l->code = $product->code;
                    $l->request_qty = $product->qty;
                    $l->detail_type = ProductExportRequestDetail::HANG_HOA;
                    $l->lot_number = randomString(10);
                    $l->qty = $product->qty;
                    $l->unit_coefficient = $product->unit_coefficient;
                    $l->import_qty = $l->qty * $l->unit_coefficient;
                    $l->remain_qty = $l->import_qty;
                    $l->save();

                    $l->generateLotNumber();

                    $position = $this->warehouse->join_split_position;
                    $detail = new WarehouseImportLotDetail();
                    $detail->product_id = $product->product_id;
                    $detail->product_name = $product->product_name;
                    $detail->unit_name = $product->unit_name;
                    $detail->qty = $product->qty;
                    $detail->position_id = $position->id;
                    $detail->position_code = $position->code;
                    $detail->parent_id = $l->id;
                    $detail->save();
                }

                $import->updateWarehouse();

                $join_export_request = $this->join_export_request;
                $join_export_request->status = JoinExportRequest::CHO_NHAP_HANG;
                $join_export_request->save();
            }

        } else if ($this->type == self::XUAT_TACH) {
            foreach ($this->warehouse_export->products as $p) {
                $req_product = SplitExportRequestProduct::where('parent_id', $this->split_export_request_id)
                    ->where('product_id', $p->product_id)
                    ->where('unit_id', $p->unit_id)
                    ->firstOrFail();
                $req_product->exported_qty = $p->qty;
                $req_product->save();
                foreach ($req_product->recipe_products as $rp) {
                    $rp->exported_qty = $rp->base_qty * $req_product->exported_qty * $req_product->unit_coefficient;
                    $rp->save();
                }
            }

            $import_request = new WarehouseImportRequest();
            $import_request->code = randomString(20);
            $import_request->type = WarehouseImportRequest::NHAP_TACH;
            $import_request->split_export_request_id = $this->split_export_request_id;
            $import_request->department = Auth::user()->info->department->name;
            $import_request->employee_phone = Auth::user()->info->telephone;
            $import_request->employee_email = Auth::user()->info->email;
            $import_request->warehouse_id = $this->warehouse_id;
            $import_request->note = '';
            $import_request->status = 2;
            $import_request->save();

            $import_request->generateCode();
            foreach ($this->split_export_request->splited_products as $sp) {
                $p = Product::findOrFail($sp['product_id']);
                $unit = Unit::findOrFail($sp['unit_id']);
                $product = new WarehouseImportRequestDetail();
                $product->product_id = $p->id;
                $product->product_name = $p->name;
                $product->model_id = $p->model_id;
                $product->model_name = $p->model->name;
                $product->unit_id = $unit->id;
                $product->unit_name = $unit->name;
                $product->brand_id = $p->brand_id;
                $product->brand_name = $p->brand->name;
                $product->code = $p->code;
                $product->qty = $sp['qty'];
                $product->detail_type = 1;
                $product->parent_id = $import_request->id;
                $product->save();
            }

            $import_request->send();

        } else {
            $product_export_request = ProductExportRequest::findOrFail($this->product_export_request_id);
            if ($this->type == self::XUAT_HANG_THUONG) {
                $contract_id = $this->contract_id;
                if ($this->is_export_direct) {
                    $products = $this->products;
                } else {
                    $products = $this->warehouse_export->products;
                }
                foreach ($products as $p) {
                    if ($p->detail_type != WarehouseExportLot::HANG_HOA) continue;
                    $contract_product = ContractProduct::where('contract_id', $contract_id)
                        ->where('product_id', $p->product_id)
                        ->where('unit_id', $p->unit_id)
                        ->firstOrFail();
                    $contract_product->exported_qty += $p->qty;
                    $contract_product->save();
                }
            } else if ($this->type == self::XUAT_HANG_KM && $this->contract->need_check_exported) {
                $contract_id = $this->contract_id;
                if ($this->is_export_direct) {
                    $products = $this->products;
                } else {
                    $products = $this->warehouse_export->products;
                }
                foreach ($products as $p) {
                    if ($p->detail_type != WarehouseExportLot::HANG_HOA) continue;
                    $contract_promotion = ContractPromotion::where('contract_id', $contract_id)
                        ->where('product_id', $p->product_id)
                        ->where('unit_id', $p->unit_id)
                        ->firstOrFail();
                    $contract_promotion->exported_qty += $p->qty;
                    $contract_promotion->save();
                }
            } else if ($this->type == self::XUAT_BAN_DICH_VU) {
                $contract_id = $this->service_contract_id;
                if ($this->is_export_direct) {
                    $products = $this->products;
                } else {
                    $products = $this->warehouse_export->products;
                }
                foreach ($products as $p) {
                    $contract_product = ServiceContractItemProduct::where('service_contract_id', $contract_id)
                        ->where('id', $p->service_contract_item_product_id)
                        ->firstOrFail();
                    $contract_product->exported_qty += $p->qty;
                    $contract_product->save();
                }
            } else if ($this->type == self::XUAT_BAN_DU_AN) {
                $contract_id = $this->project_contract_id;
                if ($this->is_export_direct) {
                    $products = $this->products;
                } else {
                    $products = $this->warehouse_export->products;
                }
                foreach ($products as $p) {
                    $contract_product = ProjectContractTabProduct::where('project_contract_id', $contract_id)
                        ->where('id', $p->project_contract_tab_product_id)
                        ->first();
                    if ($contract_product) {
                        $contract_product->exported_qty += $p->qty;
                        $contract_product->save();
                    }
                }
            } else if ($this->type == self::XUAT_BAN_HD_HANG) {
                if ($this->is_export_direct) {
                    $tabs = $this->tabs;
                } else {
                    $tabs = $this->warehouse_export->tabs;
                }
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

                        // cập nhật số lượng đã xuất về bảng ProductExportRequestTabProduct
                        $productExportRequestTabProduct = ProductExportRequestTabProduct::query()
                            ->where([
                                'product_export_request_id' => $this->product_export_request_id,
                                'firm_contract_id' => $p->firm_contract_id,
                                'firm_contract_tab_id' => $p->firm_contract_tab_id,
                                'product_id' => $p->product_id,
                                'unit_id' => $p->unit_id
                            ])
                            ->first();
                        $productExportRequestTabProduct->exported_qty += $p->qty;
                        $productExportRequestTabProduct->save();
                    }
                }
            } else if ($this->type == self::XUAT_KM_HD_HANG) {
                if ($this->is_export_direct) {
                    $tabs = $this->tabs;
                } else {
                    $tabs = $this->warehouse_export->tabs;
                }
                foreach ($tabs as $tab) {
                    $products = $tab->products;
                    foreach ($products as $p) {
                        $contract_promotion_product = FirmContractComboGroupOptionProduct::query()->find($p->firm_contract_tab_combo_product_id);
                        if ($contract_promotion_product) {
                            $contract_promotion_product->exported_qty += $p->qty;
                            $contract_promotion_product->save();
                        }
                    }
                }
            } else if ($this->type == self::XUAT_BAO_HANH || $this->type == self::XUAT_BD_SC) {
                $products = $this->products;
                foreach ($products as $p) {
                    $contract_item = WrServiceContractItem::query()->find($p->wr_service_contract_item_id);
                    if ($contract_item) {
                        $contract_item->exported_qty += $p->qty;
                        $contract_item->save();
                        $objectable = $contract_item->objectable;
                        $objectable->exported_qty += $p->qty;
                        $objectable->save();
                    }
                }
            } else if ($this->type == self::XUAT_TRA_NCC) {
                if ($this->is_export_direct) {
                    $products = $this->products;
                } else {
                    $products = $this->warehouse_export->products;
                }
                foreach ($products as $p) {
                    $req_product = ProductImportRequestDetail::where('parent_id', $this->product_export_request->product_import_request_id)
                        ->where('product_id', $p->product_id)
                        ->where('unit_id', $p->unit_id)
                        ->where('order_import_detail_id', $p->order_import_detail_id)
                        ->where('inland_notify_detail_id', $p->inland_notify_detail_id)
                        ->where('rule_inland_notify_detail_id', $p->rule_inland_notify_detail_id)
                        ->first();
                    $req_product->returned_qty += $p->qty;
                    $req_product->save();
                }

                $product_import_request = $this->product_export_request->product_import_request;

                if ($product_import_request->type == ProductImportRequest::MUA_HANG_TRONG_NUOC_MOI) {
                    foreach ($this->products as $p) {
                        $contract_detail = $p->inland_notify_detail->contract_detail;
                        $contract_detail->arrived_qty -= $p->qty;
                        $contract_detail->save();
                        if ($contract_detail->type == 1) {
                            $detail = $contract_detail->summary_detail->detail;
                            $detail->allocated_qty -= $p->qty;
                            $detail->save();
                        } else if ($contract_detail->type == 2) {
                            $contract_detail->summary_product->allocated_qty -= $p->qty;
                            $contract_detail->summary_product->save();
                        }
                    }
                } else if ($product_import_request->type == ProductImportRequest::MUA_HANG_TRONG_NUOC_HDNT) {
                    foreach ($this->products as $p) {
                        $notify_detail = $p->rule_inland_notify_detail;
                        if ($notify_detail->type == 1) {
                            $detail = $notify_detail->summary_detail->detail;
                            $detail->allocated_qty -= $p->qty;
                            $detail->save();
                        } else if ($notify_detail->type == 2) {
                            $notify_detail->summary_product->allocated_qty -= $p->qty;
                            $notify_detail->summary_product->save();
                        }
                    }
                }
            }

            if ($this->is_export_direct) {
                $products = $this->products;
            } else {
                $products = $this->warehouse_export->products;
            }
            foreach ($products as $p) {
                $req_product = ProductExportRequestDetail::where('parent_id', $this->product_export_request_id)
                    ->where('product_id', $p->product_id)
                    ->where('unit_id', $p->unit_id)
                    ->where('detail_type', $p->detail_type)
                    ->where('service_contract_item_product_id', $p->service_contract_item_product_id)
                    ->where('wr_service_contract_item_id', $p->wr_service_contract_item_id)
                    ->where('project_contract_tab_product_id', $p->project_contract_tab_product_id)
                    ->where('firm_contract_tab_product_id', $p->firm_contract_tab_product_id)
                    ->where('order_import_detail_id', $p->order_import_detail_id)
                    ->where('inland_notify_detail_id', $p->inland_notify_detail_id)
                    ->where('rule_inland_notify_detail_id', $p->rule_inland_notify_detail_id)
                    ->first();
                if ($req_product) {
                    $req_product->exported_qty += $p->qty;
                    $req_product->base_exported_qty += $p->export_qty;
                    $req_product->save();
                }
            }
            $product_export_request->status = 5;
            $product_export_request->is_completed = true;
            $product_export_request->save();

            if ($this->type == self::XUAT_MUON) {
                $borrowed = ProductExportRequestDetail::where('parent_id', $product_export_request->id)
                    ->whereRaw('base_exported_qty > borrow_returned_qty')
                    ->first();
                if ($borrowed) {
                    $product_export_request->borrow_date = date('Y-m-d');
                    $product_export_request->borrow_status = ProductExportRequest::DA_MUON;
                    $product_export_request->save();
                }
            }

            // Tạo yêu cầu nhập hàng gửi đến kế toán kho nhận nếu là xuất điều chuyển cùng kế toán
            if ($this->type == self::XUAT_DIEU_KHO_NOI_BO) {
                $import_request = new ProductImportRequest();
                $import_request->code = randomString(20);
                $import_request->type = ProductImportRequest::NHAP_DIEU_CHUYEN_KHO_NOI_BO;
                $import_request->product_export_id = $this->id;
                $import_request->currency = 'VNĐ';
                $import_request->warehouse_id = $this->import_warehouse_id;
                $import_request->status = 2;
                $import_request->department = Auth::user()->info->department->name;
                $import_request->employee_phone = Auth::user()->info->telephone;
                $import_request->employee_email = Auth::user()->info->email;
                $import_request->save();

                $import_request->generateCode();

                foreach ($this->products as $p) {
                    $detail = new ProductImportRequestDetail();
                    $product = Product::query()->find($p->product_id);
                    $detail->product_id = $p->product_id;
                    $detail->product_name = $product->name;
                    $detail->model_id = $product->model_id;
                    $detail->model_name = $product->model->name;
                    $detail->unit_id = $p->unit_id;
                    $detail->unit_name = $p->unit->name;
                    $detail->brand_id = $product->brand_id;
                    $detail->brand_name = $product->brand->name;
                    $detail->code = $product->code;
                    $detail->qty = $p->qty;
                    $detail->unit_coefficient = $p->unit_coefficient;
                    $detail->detail_type = $p->detail_type;
                    $detail->parent_id = $import_request->id;
                    $detail->supplier_price = $p->export_price * $p->unit_coefficient;
                    $detail->save();
                }

                $notification = new Notification();
                $notification->url = route("productImportRequest.show", $import_request->id, false);
                $notification->content = Auth::user()->fullname . " vừa tạo yêu cầu nhập hàng: <b>" . $import_request->code . "</b>";
                $notification->status = 0;
                $notification->receiver_id = Auth::user()->id;
                $notification->created_by = Auth::user()->id;

                $notification->save();

                Redis::publish("user_notification_" . Auth::user()->id, messageFromNotification($notification));
            }

            if ($this->type == self::XUAT_DIEU_CHUYEN_KHO_CHI_NHANH) {
                foreach ($product_export_request->product_transfer_requests as $r) {
                    $r->status = 7;
                    $r->save();
                }

                $import_request = new ProductImportRequest();
                $import_request->code = randomString(20);
                $import_request->type = ProductImportRequest::NHAP_DIEU_CHUYEN_KHO_CHI_NHANH;
                $import_request->product_export_id = $this->id;
                $import_request->product_export_request_id = $this->product_export_request->id;
                $import_request->currency = 'VNĐ';
                $import_request->import_company_id = $this->product_export_request->employee_create->info->company_id;
                $import_request->status = 2;
                $import_request->received_time = Carbon::now();
                $import_request->department = Auth::user()->info->department->name;
                $import_request->employee_phone = Auth::user()->info->telephone;
                $import_request->employee_email = Auth::user()->info->email;
                if ($product_export_request->kind_of_import == 1) {
                    $import_request->is_import_direct = 1;
                }
                $import_request->save();



                $import_request->generateCode();

                foreach ($this->products as $p) {
                    $detail = new ProductImportRequestDetail();
                    $product = Product::query()->find($p->product_id);
                    $detail->product_id = $p->product_id;
                    $detail->product_name = $product->name;
                    $detail->model_id = $product->model_id;
                    $detail->model_name = $product->model->name;
                    $detail->unit_id = $p->unit_id;
                    $detail->unit_name = $p->unit->name;
                    $detail->brand_id = $product->brand_id;
                    $detail->brand_name = $product->brand->name;
                    $detail->code = $product->code;
                    $detail->qty = $p->qty;
                    $detail->unit_coefficient = $p->unit_coefficient;
                    $detail->detail_type = $p->detail_type;
                    $detail->parent_id = $import_request->id;
                    $detail->supplier_price = $p->export_price * $p->unit_coefficient * $this->branch_transfer_coefficient;
                    $detail->save();
                }

                $receiver_id = $this->product_export_request->created_by;
                $notification = new Notification();
                $notification->url = route("productImportRequest.show", $import_request->id, false);
                $notification->content = Auth::user()->fullname . " vừa tạo yêu cầu nhập điều chuyển kho chi nhánh: <b>" . $import_request->code . "</b>";
                $notification->status = 0;
                $notification->receiver_id = $receiver_id;
                $notification->created_by = Auth::user()->id;
                $notification->save();

                Redis::publish("user_notification_" . $receiver_id, messageFromNotification($notification));
            }
        }
    }

    public function getHasDeliveryAttribute()
    {
        if ($this->is_export_direct) return false;
        return $this->warehouse_export->transition_type == self::CONG_TY_VAN_CHUYEN;
    }

    public static function employeeDeliveryFilter($result, $request)
    {
        if (!empty($request->from_date)) {
            $result = $result->where('pe.created_at', '>=', $request->from_date);
        }

        if (!empty($request->to_date)) {
            $result = $result->where('pe.created_at', '<=', addDay($request->to_date));
        }

        if (!empty($request->department_id)) {
            $result = $result->whereIn('c.created_by', Department::getMembers($request->department_id));
        }

        if (!empty($request->employee_id)) {
            $result = $result->where('c.created_by', '=', $request->employee_id);
        }

        if (!empty($request->contract_code)) {
            $result = $result->where('c.code', 'LIKE', '%' . $request->contract_code . '%');
        }


        if (!empty($request->product_export_code)) {
            $result = $result->where('pe.code', 'LIKE', '%' . $request->product_export_code . '%');
        }


    }

    public static function employeeDeliverySearchData($request)
    {
        $result = self::from('product_exports as pe')
            ->join('warehouse_exports as we', 'pe.warehouse_export_id', '=', 'we.id')
            ->leftJoin('product_export_details as ped', 'ped.parent_id', '=', 'pe.id')
            ->leftJoin('warehouse_export_lots as wel', 'ped.lot_id', '=', 'wel.id')
            ->join('activity_has_delivery_trips as ahdt', 'we.id', '=', 'ahdt.warehouse_export_id')
            ->join('contracts as c', 'pe.contract_id', '=', 'c.id')
            ->join('employees as e', 'c.created_by', '=', 'e.id')
            ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->where('pe.status', 1)
            ->whereIn('pe.type', [self::XUAT_HANG_THUONG, self::XUAT_HANG_KM, self::XUAT_BAN_DICH_VU, self::KHAC]);

        self::employeeDeliveryFilter($result, $request);

        $result = $result->groupBy([
            'pe.id', 'pe.code', 'ei.fullname', 'c.delivery_cost'
        ])
            ->select([
                'pe.id', 'c.code as contract_code', 'ei.fullname as employee_name', 'c.delivery_cost', 'pe.code as code',
                'ped.price as price', 'wel.qty as qty', 'we.customer_address',
                DB::raw('SUM(pe.total_km_actual) as km'),
                DB::raw('SUM(ahdt.total_cost_transition) as total_cost_transition'),
                DB::raw('SUM(ahdt.payer_employee_amount) as payer_employee_amount'),
                DB::raw('SUM(ahdt.payer_company_amount) as payer_company_amount'),
                DB::raw('SUM(ahdt.delivery_tax) as tax'),
                DB::raw("SUM(price * qty) as value_export"),
                DB::raw('SUM(ahdt.total_cost_transition + ahdt.delivery_tax) as total_cost_after_tax')
            ])
            ->orderBy('c.id', 'ASC');

        return $result;
    }

    public static function employeeDeliverySummary($request)
    {
        $result = self::fromSub(function ($query) use ($request) {
            $query->from('product_exports as pe')
                ->join('warehouse_exports as we', 'pe.warehouse_export_id', '=', 'we.id')
                ->join('activity_has_delivery_trips as ahdt', 'we.id', '=', 'ahdt.warehouse_export_id')
                ->join('contracts as c', 'pe.contract_id', '=', 'c.id')
                ->join('employees as e', 'c.created_by', '=', 'e.id')
                ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
                ->where('pe.status', 1)
                ->whereIn('pe.type', [self::XUAT_HANG_THUONG, self::XUAT_HANG_KM, self::XUAT_BAN_DICH_VU, self::KHAC]);

            self::employeeDeliveryFilter($query, $request);

            $query->groupBy([
                'c.id', 'c.delivery_cost'
            ])
                ->select([
                    'c.id', 'c.delivery_cost',
                    DB::raw('SUM(pe.total_km_actual) as total_km_actual'),
                    DB::raw('SUM(ahdt.total_cost_transition) as total_cost_transition'),
                    DB::raw('SUM(ahdt.payer_employee_amount) as payer_employee_amount'),
                    DB::raw('SUM(ahdt.payer_company_amount) as payer_company_amount'),
                    DB::raw('SUM(ahdt.delivery_tax) as tax'),
                    DB::raw('SUM(ahdt.total_cost_transition + ahdt.delivery_tax) as total_cost_after_tax')
                ]);
        }, 'sub')
            ->select([
                DB::raw('SUM(total_km_actual) as km'),
                DB::raw('SUM(total_cost_transition) as total_cost_transition'),
                DB::raw('SUM(payer_employee_amount) as payer_employee_amount'),
                DB::raw('SUM(payer_company_amount) as payer_company_amount'),
                DB::raw('SUM(delivery_cost) as delivery_cost'),
                DB::raw('SUM(tax) as tax'),
                DB::raw('SUM(total_cost_after_tax) as total_cost_after_tax'),
            ])->first();

        return $result;
    }

    public static function supplierDeliveryFilter($result, $request)
    {

        if (!empty($request->from_date)) {
            $result = $result->where('pe.created_at', '>=', $request->from_date);
        }

        if (!empty($request->to_date)) {
            $result = $result->where('pe.created_at', '<=', addDay($request->to_date));
        }

        if (!empty($request->supplier_id)) {
            $result = $result->where('ahdt.vehicle_owner_id', $request->supplier_id);
        }

        if (!empty($request->company_id)) {
            $result = $result->where('ahdt.vehicle_company_id', $request->company_id);
        }

        if (!empty($request->vehicles)) {
            $result = $result->whereIn('v.id', $request->vehicles);
        }

        if ($request->type == 'pay') {
            $result = $result->where('pe.delivery_payment_status', self::CHUA_THANH_TOAN);
        }
    }

    public static function printEmployeeDelivery($request)
    {
        $data = self::employeeDeliverySearchData($request)->get();
        $user = Auth::user();
        $department = '';
        $employee = '';
        $from_date = '';
        $to_date = '';
        if (!empty($request->department_id)) {
            $department = Department::findOrFail($request->department_id)->name;
        }

        if (!empty($request->employee_id)) {
            $employee = Employee::findOrFail($request->employee_id)->fullname;
        }

        if (!empty($request->from_date)) {
            $from_date = Carbon::parse($request->from_date)->format("d/m/Y");
        }
        if (!empty($request->to_date)) {
            $to_date = Carbon::parse($request->to_date)->format("d/m/Y");
        }

        $result = [];
        $result['LOGO'] = $user->info->company->logo;
        $result['CONG_TY'] = $user->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $user->info->company->address;
        $result['TU_NGAY'] = $from_date;
        $result['DEN_NGAY'] = $to_date;
        $result['PHONG_BAN'] = $department;
        $result['NHAN_VIEN'] = $employee;
        $result['NGUOI_LAP'] = $user->info->fullname;
        $result['CHI_TIET'] = self::getEmployeeDeliveryDetail($data);

        return $result;
    }

    public static function getEmployeeDeliveryDetail($details)
    {
        $sum_km = 0;
        $sum_cost = 0;
        $sum_tax = 0;
        $sum_employee = 0;
        $sum_company = 0;
        $sum_total_cost = 0;
        $sum_cl = 0;
        $data = '';
        foreach ($details as $index => $detail) {
            $data = $data . '<tr>';
            $data = $data . '<td>' . ($index + 1) . '</td>';
            $data = $data . '<td>' . $detail['contract_code'] . '</td>';
            $data = $data . '<td>' . $detail['employee_name'] . '</td>';
            $data = $data . '<td>' . formatCurrency($detail['km']) . '</td>';
            $data = $data . '<td>' . formatCurrency($detail['total_cost_transition']) . '</td>';
            $data = $data . '<td>' . formatCurrency($detail['tax']) . '</td>';
            $data = $data . '<td>' . formatCurrency($detail['payer_employee_amount']) . '</td>';
            $data = $data . '<td>' . formatCurrency($detail['payer_company_amount']) . '</td>';
            $data = $data . '<td>' . formatCurrency($detail['delivery_cost']) . '</td>';
            $data = $data . '<td>' . formatCurrency($detail['delivery_cost'] - $detail['total_cost_transition']) . '</td>';

            $sum_km = $sum_km + (float)$detail['km'];
            $sum_cost = $sum_cost + (float)$detail['total_cost_transition'];
            $sum_tax = $sum_company + (float)$detail['tax'];
            $sum_employee = $sum_employee + (float)$detail['payer_employee_amount'];
            $sum_company = $sum_company + (float)$detail['payer_company_amount'];
            $sum_total_cost = $sum_total_cost + (float)$detail['delivery_cost'];
            $sum_cl = $sum_cl + (float)$detail['delivery_cost'] - (float)$detail['total_cost_transition'];
        }
        $count = '';
        if (count($details) > 0) {
            $count = $count . '<tr>';
            $count = $count . '<td colspan="3" class="text-center"></td>';
            $count = $count . '<td class="text-right"><b>' . formatCurrency($sum_km) . '<b></td>';
            $count = $count . '<td class="text-right"><b>' . formatCurrency($sum_cost) . '<b></td>';
            $count = $count . '<td class="text-right"><b>' . formatCurrency($sum_tax) . '<b></td>';
            $count = $count . '<td class="text-right"><b>' . formatCurrency($sum_employee) . '<b></td>';
            $count = $count . '<td class="text-right"><b>' . formatCurrency($sum_company) . '<b></td>';
            $count = $count . '<td class="text-right"><b>' . formatCurrency($sum_total_cost) . '<b></td>';
            $count = $count . '<td class="text-right"><b>' . formatCurrency($sum_cl) . '<b></td>';
            $count = $count . '</tr>';
        }
        $result = '<table style="width: 100%">
            <tbody>
            <tr>
                <td style="text-align: center"><b>STT</b></td>
                <td style="text-align: center"><b>Số hợp đồng</b></td>
                <td style="text-align: center"><b>Nhân viên</b></td>
                <td style="text-align: center"><b>Số km</b></td>
                <td style="text-align: center"><b>Cước</b></td>
                <td style="text-align: center"><b>Thuế</b></td>
                <td style="text-align: center"><b>Nhân viên chịu</b></td>
                <td style="text-align: center"><b>Công ty chịu</b></td>
                <td style="text-align: center"><b>Chi phí trên hợp đồng</b></td>
                <td style="text-align: center"><b>Chênh lệch</b></td>
            </tr>'
            . $count . $data .
            '</tbody>
        </table>';
        return $result;
    }

    public static function printSupplierDelivery($request)
    {
        $data = self::supplierDeliverySearchData($request)->get();
        $user = Auth::user();
        $company = '';
        $supplier = '';
        $from_date = '';
        $to_date = '';
        $vehicles = '';
        if (!empty($request->supplier_id)) {
            $supplier = Supplier::findOrFail($request->supplier_id)->fullname;
        }
        if (!empty($request->company_id)) {
            $company = Company::findOrFail($request->company_id)->name;
        }
        if (!empty($request->from_date)) {
            $from_date = Carbon::parse($request->from_date)->format("d/m/Y");
        }
        if (!empty($request->to_date)) {
            $to_date = Carbon::parse($request->to_date)->format("d/m/Y");
        }
        if (!empty($request->vehicles)) {
            $vehicleObjs = Vehicle::join('license_plates', 'vehicles.license_plate_id', 'license_plates.id')
                ->whereIn('vehicles.id', $request->vehicles)->pluck('license_plates.name')->toArray();
            $vehicles = join(", ", $vehicleObjs);
        }
        $result = [];
        $result['LOGO'] = $user->info->company->logo;
        $result['CONG_TY'] = $user->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $user->info->company->address;
        $result['CONG_TY_BC'] = $company;
        $result['TU_NGAY'] = $from_date;
        $result['DEN_NGAY'] = $to_date;
        $result['XE'] = $vehicles;
        $result['NGUOI_LAP'] = $user->info->fullname;
        $result['CHI_TIET'] = self::getPrintSupplierDeliveryDetail($data);
        return $result;
    }

    public static function getPrintSupplierDeliveryDetail($details)
    {
        $sum_km = 0;
        $sum_cost = 0;
        $sum_tax = 0;
        $sum_employee = 0;
        $sum_company = 0;
        $data = '';
        foreach ($details as $index => $detail) {
            $data = $data . '<tr>';
            $data = $data . '<td>' . ($index + 1) . '</td>';
            $data = $data . '<td>' . $detail['code'] . '</td>';
            $data = $data . '<td>' . $detail['employee_name'] . '</td>';
            $data = $data . '<td>' . $detail['license_plate'] . '</td>';
            $data = $data . '<td>' . $detail['driver_name'] . '</td>';
            $data = $data . '<td>' . ($detail['transition_date'] ? Carbon::parse($detail['transition_date'])->format("d/m/Y") : '') . '</td>';
            $data = $data . '<td>' . formatCurrency($detail['total_km_actual']) . '</td>';
            $data = $data . '<td>' . formatCurrency($detail['total_cost_transition']) . '</td>';
            $data = $data . '<td>' . formatCurrency($detail['tax']) . '</td>';
            $data = $data . '<td>' . formatCurrency($detail['payer_employee_amount']) . '</td>';
            $data = $data . '<td>' . formatCurrency($detail['payer_company_amount']) . '</td>';

            $sum_km = $sum_km + (float)$detail['total_km_actual'];
            $sum_cost = $sum_cost + (float)$detail['total_cost_transition'];
            $sum_tax = $sum_company + (float)$detail['tax'];
            $sum_employee = $sum_employee + (float)$detail['payer_employee_amount'];
            $sum_company = $sum_company + (float)$detail['payer_company_amount'];
        }
        $count = '';
        if (count($details) > 0) {
            $count = $count . '<tr>';
            $count = $count . '<td colspan="6" class="text-center"></td>';
            $count = $count . '<td class="text-right"><b>' . formatCurrency($sum_km) . '<b></td>';
            $count = $count . '<td class="text-right"><b>' . formatCurrency($sum_cost) . '<b></td>';
            $count = $count . '<td class="text-right"><b>' . formatCurrency($sum_tax) . '<b></td>';
            $count = $count . '<td class="text-right"><b>' . formatCurrency($sum_employee) . '<b></td>';
            $count = $count . '<td class="text-right"><b>' . formatCurrency($sum_company) . '<b></td>';
            $count = $count . '</tr>';
        }
        $result = '<table style="width: 100%">
            <tbody>
            <tr>
                <td style="text-align: center"><b>STT</b></td>
                <td style="text-align: center"><b>PXH</b></td>
                <td style="text-align: center"><b>NVKD</b></td>
                <td style="text-align: center"><b>Xe</b></td>
                <td style="text-align: center"><b>Lái xe</b></td>
                <td style="text-align: center"><b>Ngày vận chuyển</b></td>
                <td style="text-align: center"><b>Số km</b></td>
                <td style="text-align: center"><b>Cước</b></td>
                <td style="text-align: center"><b>Thuế</b></td>
                <td style="text-align: center"><b>Nhân viên chịu</b></td>
                <td style="text-align: center"><b>Công ty chịu</b></td>
            </tr>'
            . $count . $data .
            '</tbody>
        </table>';
        return $result;
    }

    public static function supplierDeliverySearchData($request)
    {
        $result = self::from('product_exports as pe')
            ->join('warehouse_exports as we', 'pe.warehouse_export_id', '=', 'we.id')
            ->leftJoin('product_export_details as ped', 'ped.parent_id', '=', 'pe.id')
            ->leftJoin('warehouse_export_lots as wel', 'ped.lot_id', '=', 'wel.id')
            ->leftJoin('activity_has_delivery_trips as ahdt', 'we.id', '=', 'ahdt.warehouse_export_id')
            ->leftJoin('warehouse_export_requests as wer', 'we.warehouse_export_request_id', '=', 'wer.id')
            ->leftJoin('product_export_requests as per', 'wer.product_export_request_id', '=', 'per.id')
            ->leftJoin('employees as e', 'per.created_by', '=', 'e.id')
            ->leftJoin('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->leftJoin('departments as d', 'ei.department_id', '=', 'd.id')
            ->join('vehicles as v', 'ahdt.vehicle_id', '=', 'v.id')
            ->join('license_plates as lp', 'v.license_plate_id', '=', 'lp.id')
            ->where('pe.status', 1)
            ->whereIn('pe.type', [self::XUAT_HANG_THUONG, self::XUAT_HANG_KM, self::XUAT_BAN_DICH_VU, self::KHAC]);

        self::supplierDeliveryFilter($result, $request);

        $result = $result->select([
            'pe.id', 'pe.id as product_export_id', 'pe.code', 'ahdt.driver_name', 'lp.name as license_plate', 'ahdt.total_cost_transition', 'ei.fullname as employee_name',
            'pe.total_km_actual', 'we.created_at as transition_date', 'we.customer_address', 'ahdt.payer_employee_amount', 'ahdt.payer_company_amount', 'ped.price as price', 'wel.qty as qty',
            DB::raw('(ahdt.delivery_tax) as tax'), 'd.name as department_name',
            'ahdt.vehicle_owner_id', 'ahdt.vehicle_company_id', DB::raw('(ahdt.delivery_tax + ahdt.total_cost_transition) as total_cost_after_tax'),
            DB::raw("SUM(price * qty) as value_export")
        ])
            ->groupBy('pe.id','ahdt.driver_name','lp.name')
            ->orderBy('pe.id', 'ASC');


        return $result;
    }

    public static function supplierDeliverySummary($request)
    {
        $result = self::from('product_exports as pe')
            ->join('warehouse_exports as we', 'pe.warehouse_export_id', '=', 'we.id')
            ->leftJoin('activity_has_delivery_trips as ahdt', 'we.id', '=', 'ahdt.warehouse_export_id')
            ->join('vehicles as v', 'ahdt.vehicle_id', '=', 'v.id')
            ->join('license_plates as lp', 'v.license_plate_id', '=', 'lp.id')
            ->where('pe.status', 1)
            ->whereIn('pe.type', [self::XUAT_HANG_THUONG, self::XUAT_HANG_KM, self::XUAT_BAN_DICH_VU, self::KHAC]);

        self::supplierDeliveryFilter($result, $request);

        $result = $result->select([
            DB::raw('SUM(ahdt.total_cost_transition) as total_cost_transition'),
            DB::raw('SUM(pe.total_km_actual) as total_km_actual'),
            DB::raw('SUM(ahdt.payer_employee_amount) as payer_employee_amount'),
            DB::raw('SUM(ahdt.payer_company_amount) as payer_company_amount'),
            DB::raw('SUM(ahdt.delivery_tax) as tax'),
            DB::raw('SUM(ahdt.total_cost_transition + ahdt.delivery_tax) as total_cost_after_tax')
        ])->first();

        return $result;
    }

    public function calculateDelivery()
    {
        $employee_amount = 0;
        $company_amount = 0;
        foreach ($this->warehouse_export->trips as $t) {
            $employee_amount += $t->payer_employee_amount;
            $company_amount += $t->payer_company_amount;
        }
        $this->payer_employee_amount = $employee_amount;
        $this->payer_company_amount = $company_amount;
        $this->save();
    }


}
