<?php

namespace App\Services\Contracts;

use App\Contract;
use App\Http\Controllers\Customercare\WarrantyRepairContractsController;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\OpeningContract;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Model\Contract\BuyDebtContractBeginning;
use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrServiceContractItem;
use App\Model\Customers\WrSupportAccounting\WrSupportAccountingEmployee;
use App\Model\Insurance\InsurancePrincipleForm;
use App\Model\Order\AssignDepartmentBallot\AssignHistory;
use App\Model\Order\BuyContract2;
use App\Model\Order\BuyContractProduct2;
use App\Model\Order\FirmWarrantyConfirms\FirmWarrantyConfirm;
use App\Model\Order\InlandBuyContract;
use App\Model\Order\InlandBuyContract2;
use App\Model\Order\InlandBuyContractNew;
use App\Model\Order\InlandBuyContractNewPayment;
use App\Model\Order\InlandBuyContractNewProduct;
use App\Model\Sale\BuyServiceContract;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Contract\FirmContractTabProduct;
use App\Model\Sale\Firm\SupportAccounting\FirmSupportAccountingEmployee;
use App\Model\Sale\ImplementDepartment;
use App\Model\Sale\ImplementEmployee;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ServiceContract;
use App\Model\Warehouse\InventoryDiscrepancyHandlingImport;
use App\Model\Warehouse\WarehouseExport;
use App\Model\Warehouse\WarehouseImport;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SearchContractService
{
    // tìm kiếm theo code các loại hợp đồng
    public function searchAllContract($request)
    {

        $ac = AccountDetail::query()->from('account_details as ac')
            ->select([
                'ac.contractable_id as id',
                DB::raw('COALESCE(bc2.code, ibcn.code, ibc.code, bdcb.code, wi.code, we.code) as code'),
                DB::raw('COALESCE(bc2.status, ibcn.status, ibc.status, wi.status, we.status) as status'),
                'ac.supplier_id',
                DB::raw('COALESCE(bc2.created_at, ibcn.created_at, ibc.created_at, bdcb.created_at, wi.created_at, we.created_at) as created_at'),
                DB::raw('COALESCE(bc2.created_by, ibcn.created_by, ibc.created_by, bdcb.created_by, wi.created_by, we.created_by) as created_by'),
                'ac.contractable_type'
            ])
            ->whereNotNull('ac.supplier_id')
            ->whereNotNull('ac.contractable_id')
            ->where('ac.account_id', 99)
            ->leftJoin('buy_contract2 as bc2', function ($join) {
                $join->on('bc2.id', '=', 'ac.contractable_id')->where('ac.contractable_type', BuyContract2::class);
            })
            ->leftJoin('inland_buy_contract_news as ibcn', function ($join) {
                $join->on('ibcn.id', '=', 'ac.contractable_id')->where('ac.contractable_type', InlandBuyContractNew::class);
            })
            ->leftJoin('inland_buy_contracts as ibc', function ($join) {
                $join->on('ibc.id', '=', 'ac.contractable_id')->where('ac.contractable_type', InlandBuyContract::class);
            })
            ->leftJoin('buy_debt_contract_beginnings as bdcb', function ($join) {
                $join->on('bdcb.id', '=', 'ac.contractable_id')->where('ac.contractable_type', BuyDebtContractBeginning::class);
            })
            ->leftJoin('warehouse_imports as wi', function ($join) {
                $join->on('wi.id', '=', 'ac.contractable_id')->where('ac.contractable_type', WarehouseImport::class);
            })
            ->leftJoin('warehouse_exports as we', function ($join) {
                $join->on('we.id', '=', 'ac.contractable_id')->where('ac.contractable_type', WarehouseExport::class);
            })
            ->whereNotIn('ac.contractable_type', [FirmContract::class, WrServiceContract::class])

            ->groupBy('ac.contractable_id', 'ac.contractable_type');

        if ($request->supplier_id) {
            $ac->where('ac.supplier_id', $request->supplier_id);
        } else if ($request->customer) {
            $ac->where('ac.supplier_id', $request->customer);
        }
        if ($request->code) {
            $ac->where('ac.contractable_code', 'like', "%$request->code%");
        }

        $firm_contract = FirmContract::query()->with(['employee_create.info.department', 'customer'])
            ->select('id', 'code', 'status', 'customer_id', 'created_at', 'created_by', DB::raw('"firm_contract" as type'), 'total_after_vat as payed_cost', 'handover_date');
        $firm_contract = self::extrated($firm_contract, $request, 'firm_contract');

        $opening_contract = OpeningContract::query()->with(['employee_create.info.department', 'customer'])
            ->select('id', 'code', DB::raw('null as status'), 'customer_id', 'created_at', 'created_by', DB::raw('"opening_contract" as type'), DB::raw('"0" as payed_cost'), DB::raw('"" as handover_date'));
        $opening_contract = self::extrated($opening_contract, $request, 'opening_contract');

        $_ac_buy_contract = clone $ac;
        $buy_contract_2_ids = $_ac_buy_contract->where('contractable_type', BuyContract2::class)->pluck('id')->unique()->toArray();
        $buy_contract_2 = BuyContract2::query()->with(['employee_create.info.department', 'supplier'])
            ->select('id', 'code', 'status', 'supplier_id', 'created_at', 'created_by', DB::raw('"buy_contract_2" as type'), 'payed_cost', DB::raw('"" as handover_date'));
        $buy_contract_2 = self::extrated($buy_contract_2, $request, 'buy_contract_2');
        $buy_contract_2 = $buy_contract_2->orWhereIn('id', $buy_contract_2_ids);

        $_ac_inland_buy_contract = clone $ac;
        $inland_buy_contract_ids = $_ac_inland_buy_contract->where('contractable_type', InlandBuyContract::class)->pluck('id')->unique()->toArray();
        $inland_buy_contract = InlandBuyContract::query()->with(['employee_create.info.department', 'supplier'])
            ->select('id', 'code', 'status', 'supplier_id', 'created_at', 'created_by', DB::raw('"inland_buy_contract" as type'), 'payed_cost', DB::raw('"" as handover_date'));
        $inland_buy_contract = self::extrated($inland_buy_contract, $request, 'inland_buy_contract');
        $inland_buy_contract = $inland_buy_contract->orWhereIn('id', $inland_buy_contract_ids);

        $_ac_inland_buy_contract_new = clone $ac;
        $inland_buy_contract_new_ids = $_ac_inland_buy_contract_new->where('contractable_type', InlandBuyContractNew::class)->pluck('id')->unique()->toArray();
        $inland_buy_contract_new = InlandBuyContractNew::query()->with(['employee_create.info.department', 'supplier'])
            ->select('id', 'code', 'status', 'supplier_id', 'created_at', 'created_by', DB::raw('"inland_new" as type'), 'payed_cost', DB::raw('"" as handover_date'));
        $inland_buy_contract_new = self::extrated($inland_buy_contract_new, $request, 'inland_buy_contract_new');
        $inland_buy_contract_new = $inland_buy_contract_new->orWhereIn('id', $inland_buy_contract_new_ids);

        $buy_service_contract = BuyServiceContract::query()->with(['employee_create.info.department', 'supplier'])
            ->select('id', 'code', 'status', 'supplier_id', 'created_at', 'created_by', DB::raw('"buy_service_contract" as type'), 'payed_cost', DB::raw('"" as handover_date'));
        $buy_service_contract = self::extrated($buy_service_contract, $request, 'buy_service_contract');

        $warranty_repair_contracts = WrServiceContract::query()->with(['employee_create.info.department'])
            ->select('id', 'code', 'status', 'customer_id', 'created_at', 'created_by', DB::raw('"wr_contract" as type'), 'total_after_vat as payed_cost', 'handover_date');
        $warranty_repair_contracts = self::extrated($warranty_repair_contracts, $request, 'wr_contract');

        $_ac_buy_debt_contract_beginning = clone $ac;
        $buy_debt_contract_beginning_ids = $_ac_buy_debt_contract_beginning->where('contractable_type', BuyDebtContractBeginning::class)->pluck('id')->unique()->toArray();
        $buy_debt_contract_beginnings = BuyDebtContractBeginning::query()->with(['employee_create.info.department'])
            ->select('id', 'code', DB::raw('null as status'), 'supplier_id', 'created_at', 'created_by', DB::raw('"buy_debt_contract_beginnings" as type'), DB::raw('"0" as payed_cost'), DB::raw('"" as handover_date'));
        $buy_debt_contract_beginnings = self::extrated($buy_debt_contract_beginnings, $request, 'buy_debt_contract_beginnings');
        $buy_debt_contract_beginnings = $buy_debt_contract_beginnings->orWhereIn('id', $buy_debt_contract_beginning_ids);

        $inventory_discrepancy_handling_imports = InventoryDiscrepancyHandlingImport::query()->with(['employee_create.info.department'])
        ->select('id', 'code', 'status', 'supplier_id', 'created_at', 'created_by', DB::raw('"inventory_discrepancy_handling_imports" as type'), DB::raw('"0" as payed_cost'), DB::raw('"" as handover_date'))
        ->where('status', 5);
        if ($request->supplier_id) {
            $inventory_discrepancy_handling_imports = $inventory_discrepancy_handling_imports->where('supplier_id', $request->supplier_id);
        } else if ($request->customer) {
            $inventory_discrepancy_handling_imports = $inventory_discrepancy_handling_imports->where('supplier_id', $request->customer);
        }
        $inventory_discrepancy_handling_imports = self::extrated($inventory_discrepancy_handling_imports, $request, 'inventory_discrepancy_handling_imports');
        $firm_warranty_confirm = FirmWarrantyConfirm::query()->with(['employee_create.info.department'])
        ->select('id', 'code', 'status', 'supplier_id', 'created_at', 'created_by', DB::raw('"firm_warranty_confirms" as type'), DB::raw('"0" as payed_cost'), DB::raw('"" as handover_date'))
        ->whereIn('status', [3, 5, 6]);
        if ($request->supplier_id) {
            $firm_warranty_confirm = $firm_warranty_confirm->where('supplier_id', $request->supplier_id);
        } else if ($request->customer) {
            $firm_warranty_confirm = $firm_warranty_confirm->where('supplier_id', $request->customer);
        }
        $firm_warranty_confirms = self::extrated($firm_warranty_confirm, $request, 'firm_warranty_confirms');
        if ($request->type == 'payment_TTHHD') {
            return $firm_contract->unionAll($warranty_repair_contracts)->unionAll($opening_contract)->orderBy('created_at', 'desc');
        }
        if ($request->type == 'assembly_request') {
            return $firm_contract;
        }
        if ($request->type == 'hd_ban') {
            return $firm_contract->unionAll($warranty_repair_contracts)->orderBy('created_at', 'desc');
        }
        if ($request->type == 'can_prepick_product') {
            return $firm_contract->unionAll($warranty_repair_contracts)->orderBy('created_at', 'desc');
        }
        if ($request->type == 'revenue_standard_contract') {
            return $firm_contract->unionAll($warranty_repair_contracts)->orderBy('created_at', 'desc');
        }
        if ($request->type == 'firm_warranty_request') {
            return $firm_contract->unionAll($warranty_repair_contracts)->orderBy('created_at', 'desc');
        }
        if ($request->type == 'create_bill_income') {
            return $firm_contract->unionAll($warranty_repair_contracts)->unionAll($opening_contract)->orderBy('created_at', 'desc');
        }
        if ($request->type == 'create_bill_income_by_supplier') {
            return $buy_contract_2->unionAll($inland_buy_contract)->unionAll($inland_buy_contract_new)->unionAll($buy_service_contract)->orderBy('created_at', 'desc');
        }
        if ($request->type == 'payment_supplier') {
            return $buy_contract_2->unionAll($inland_buy_contract)->unionAll($inland_buy_contract_new)->unionAll($buy_debt_contract_beginnings)->orderBy('created_at', 'desc');
        }
        if ($request->type == 'hd_mua') {
            return $buy_contract_2->unionAll($inland_buy_contract)->unionAll($inland_buy_contract_new)->orderBy('created_at', 'desc');
        }
        if ($request->type == 'addition_accounting_request_sell_contract') {
            return $firm_contract->unionAll($warranty_repair_contracts)->unionAll($opening_contract);
        }
        if ($request->type == 'create_bill_adjust_dept_request') {
            return $firm_contract->unionAll($warranty_repair_contracts)->unionAll($opening_contract);
        }

        return $firm_contract
            ->unionAll($buy_contract_2)
            ->unionAll($inland_buy_contract)
            ->unionAll($inland_buy_contract_new)
            ->unionAll($opening_contract)
            ->unionAll($warranty_repair_contracts)
            ->unionAll($buy_debt_contract_beginnings)
            ->unionAll($inventory_discrepancy_handling_imports)
            ->unionAll($firm_warranty_confirms)->orderBy('created_at', 'desc');
    }

    public static function extrated($query, $request, $contractable_type)
    {
        $user_id = auth()->user()->id;

        if ($request->code) {
            $query->where('code', 'like', '%' . $request->code . '%');
        }

        if ($request->created_by) {
            $query->where('created_by', $request->created_by);
        }

        if ($request->customer) {
            if (in_array($contractable_type, ['opening_contract', 'firm_contract', 'wr_contract'])) {
                $query->where('customer_id', $request->customer);
            }
            if (in_array($contractable_type, ['buy_contract_2', 'inland_buy_contract', 'inland_buy_contract_new', 'buy_debt_contract_beginnings', 'buy_service_contract'])) {
                $query->where('supplier_id', $request->customer);
            }
        }

        $permissions = $request->permissions ?? ['is_all_company' => true, 'is_company' => true, 'is_department' => true, 'is_part' => true];
        if (filter_var($permissions['is_all_company'], FILTER_VALIDATE_BOOLEAN)) { } else if (filter_var($permissions['is_company'], FILTER_VALIDATE_BOOLEAN)) {
            $query->whereHas('employee_create.info', function ($q) {
                $q->where('company_id', auth()->user()->info->company_id);
            });
        } else if (filter_var($permissions['is_department'], FILTER_VALIDATE_BOOLEAN)) {
            $query->whereHas('employee_create.info', function ($q) {
                $q->where('department_id', auth()->user()->info->department_id);
            });
        } else if (filter_var($permissions['is_part'], FILTER_VALIDATE_BOOLEAN)) {
            $query->whereHas('employee_create.info', function ($q) {
                $q->where('part_id', auth()->user()->info->part_id);
            });
        } else {
            $query->where('created_by', auth()->user()->id);
        }

        if (in_array($contractable_type, ['firm_contract', 'wr_contract'])) {
            if ($request->type == 'create_bill') {
                if ($contractable_type == 'firm_contract') {
                    $query->where('status', '!=', FirmContract::DANG_TAO)
                        ->whereIn('type', [FirmContract::HOP_DONG, FirmContract::HOP_DONG_DU_AN, FirmContract::DON_HANG_NGUYEN_TAC]);
                } else if ($contractable_type == 'wr_contract') {
                    $query->where('status', '!=', WrServiceContract::DANG_TAO)
                        //->whereIn('type', [WrServiceContract::HOP_DONG, WrServiceContract::PL_BO_SUNG]);
                        ->whereIn('type', [WrServiceContract::HOP_DONG]);
                } else {
                    $query->where('status', '!=', 3);
                }
                $query->where('created_by', $user_id);
            } else if ($request->type == 'create_bill_income') {
                if ($contractable_type == 'firm_contract') {
                    $query->whereIn('status', [FirmContract::CO_HIEU_LUC, FirmContract::DANG_XUAT_HANG, FirmContract::DA_XUAT_HANG, FirmContract::DA_THANH_LY, FirmContract::DANG_QUYET_TOAN, FirmContract::DA_QUYET_TOAN])
                        ->whereIn('type', [FirmContract::HOP_DONG, FirmContract::HOP_DONG_DU_AN, FirmContract::DON_HANG_NGUYEN_TAC]);
                } else if ($contractable_type == 'wr_contract') {
                    $query->whereIn('status', [WrServiceContract::CO_HIEU_LUC, WrServiceContract::DANG_QUYET_TOAN, WrServiceContract::DA_QUYET_TOAN, WrServiceContract::DA_HOAN_THANH])
                        ->whereIn('type', [WrServiceContract::HOP_DONG]);
                }  else {
                    $query->where('status', 1);
                }
                $query->where('created_by', $user_id);
            } else if ($request->type == 'create_bill_adjust_dept_request') {
                if ($contractable_type == 'firm_contract') {
                    $query->whereNotIn('status', [FirmContract::DANG_TAO, FirmContract::CHO_DUYET, FirmContract::TU_CHOI])
                        ->whereIn('type', [FirmContract::HOP_DONG, FirmContract::HOP_DONG_DU_AN, FirmContract::DON_HANG_NGUYEN_TAC]);
                } else if ($contractable_type == 'wr_contract') {
                    $query->whereNotIn('status', [WrServiceContract::DANG_TAO, WrServiceContract::CHO_DUYET, WrServiceContract::HUY])
                        ->whereIn('type', [WrServiceContract::HOP_DONG]);
                }
                $query->where('created_by', $user_id);
            } else if ($request->type == 'create_bill_not_auth') {
                if ($contractable_type == 'firm_contract') {
                    $query->whereNotIn('status', [1, 2, 4, 5]);
                } else if ($contractable_type == 'wr_contract') {
                    $query->whereNotIn('status', [1, 2, 0]);
                }
                $query->whereHas('employee_create.info', function ($q) {
                    $q->where('company_id', auth()->user()->info->company_id);
                });
            } else if ($request->type == 'bill_adjust_dept' || $request->type == 'bill_income_report') {
                if ($contractable_type == 'firm_contract') {
                    $query->whereNotIn('status', [1, 2, 4, 5])->whereIn('type', [1, 4, 7, 8]);
                } else if ($contractable_type == 'wr_contract') {
                    $query->whereNotIn('status', [1, 2, 0])->whereIn('type', [1, 2]);
                }
                $query->whereHas('employee_create.info', function ($q) {
                    $q->where('company_id', auth()->user()->info->company_id);
                });
            } else if ($request->type == 'delivery_request') {
                if ($contractable_type == 'firm_contract') {
                    $query->where('status', FirmContract::CO_HIEU_LUC);
                }
                if ($contractable_type == 'wr_contract') {
                    $query->where('status', WrServiceContract::CO_HIEU_LUC);
                }
                $query->whereHas('employee_create.info', function ($q) {
                    $q->where('company_id', auth()->user()->info->company_id);
                });
            } else if ($request->type == 'assembly_request') {
                if ($contractable_type == 'firm_contract') {
                    $query->where('status', FirmContract::CO_HIEU_LUC)->whereIn('type', [FirmContract::HOP_DONG, FirmContract::HOP_DONG_DU_AN, FirmContract::HOP_DONG_NGUYEN_TAC, FirmContract::DON_HANG_NGUYEN_TAC])->where('created_by', auth()->user()->id);
                }
            } else if ($request->type == 'firm_warranty_request') {
                if ($contractable_type == 'firm_contract') {
                    $query->whereNotIn('status', [1, 2, 4, 5])->whereNotIn('type', [3, 6, 10]);
                } else if ($contractable_type == 'wr_contract') {
                    $query->whereNotIn('status', [1, 2, 0])->where('type', '!=', 4);
                }
            } else if ($request->type == 'payment_TTHHD') {
                $department_ids = Department::query()->where('department_lead_id', $user_id)->pluck('id')->toArray();
                // tìm hd mà nv có tham gia


                if ($contractable_type == 'firm_contract') {
                    $firm_ids = FirmSupportAccountingEmployee::query()->from('firm_support_accounting_employees as fsae')
                    ->leftJoin('firm_support_accounting_departments as fsad', 'fsad.id', '=', 'fsae.firm_support_accounting_department_id')
                    ->where(function ($q) use ($user_id, $department_ids) {
                        $q->where('fsae.employee_id', $user_id)->orWhereIn('fsad.department_id', $department_ids);
                    })->groupBy('fsae.contractable_id')->pluck('fsae.contractable_id');
                    $query->whereNotIn('status', [FirmContract::DANG_TAO, FirmContract::CHO_DUYET, FirmContract::TU_CHOI, FirmContract::HUY])
                    ->whereIn('id', $firm_ids)
                    ->whereIn('type', [1, 4, 7, 8]);
                }


                if ($contractable_type == 'wr_contract') {
                    $wr_ids = WrSupportAccountingEmployee::query()->from('wr_support_accounting_employees as wrsae')
                    ->leftJoin('wr_support_accounting_departments as wrsad', 'wrsad.id', '=', 'wrsae.wr_support_accounting_department_id')
                    ->where(function ($q) use ($user_id, $department_ids) {
                        $q->where('wrsae.employee_id', $user_id)->orWhereIn('wrsad.department_id', $department_ids);
                    })->groupBy('wrsae.contractable_id')->pluck('wrsae.contractable_id');
                    $query->whereNotIn('status', [WrServiceContract::DANG_TAO, WrServiceContract::CHO_DUYET, WrServiceContract::HUY])
                    ->whereIn('id', $wr_ids)
                    ->whereIn('type', [1, 2]);
                }
            } else if ($request->type == 'can_prepick_product') {
                if ($request->product_id) {
                    $created_by = $request->created_by ?? auth()->user()->id;
                    $firm_ids = FirmContractTabProduct::query()->from('firm_contract_tab_products as fctp')
                        ->where('fctp.product_id', $request->product_id)
                        ->leftJoin('firm_contracts as firm', 'firm.id', '=', 'fctp.firm_contract_id')
                        ->whereIn('firm.type', [FirmContract::HOP_DONG, FirmContract::DON_HANG_NGUYEN_TAC, FirmContract::HOP_DONG_DU_AN])
                        ->where('firm.status', FirmContract::CO_HIEU_LUC)
                        ->where('firm.created_by', $created_by)
                        ->whereRaw('(fctp.exported_qty + fctp.returned_qty) < fctp.quantity')
                        ->pluck('fctp.firm_contract_id')->toArray();
                    $parent_firm_ids = FirmContractTabProduct::query()->from('firm_contract_tab_products as fctp')
                        ->where('fctp.product_id', $request->product_id)
                        ->leftJoin('firm_contracts as firm', 'firm.id', '=', 'fctp.firm_contract_id')
                        ->whereIn('firm.type', [FirmContract::PL_BO_SUNG])
                        ->where('firm.status', FirmContract::CO_HIEU_LUC)
                        ->where('firm.created_by', $created_by)
                        ->whereRaw('(fctp.exported_qty + fctp.returned_qty) < fctp.quantity')
                        ->pluck('fctp.root_firm_contract_id')->toArray();

                    $firm_ids = array_merge($firm_ids, $parent_firm_ids);

                    $wr_ids = WrServiceContractItem::query()->from('wr_service_contract_items as wrsci')
                        ->where('wrsci.product_id', $request->product_id)
                        ->leftJoin('wr_service_contracts as wrsc', 'wrsc.id', '=', 'wrsci.wr_service_contract_id')
                        ->whereIn('wrsc.type', [WrServiceContract::HOP_DONG])
                        ->where('wrsc.status', WrServiceContract::CO_HIEU_LUC)
                        ->where('wrsc.created_by', $created_by)
                        ->whereRaw('(wrsci.exported_qty + wrsci.returned_qty) < (wrsci.root_qty - wrsci.annex_qty)')
                        ->pluck('wrsci.wr_service_contract_id')->toArray();
                    $parent_wr_ids = WrServiceContractItem::query()->from('wr_service_contract_items as wrsci')
                        ->where('wrsci.product_id', $request->product_id)
                        ->leftJoin('wr_service_contracts as wrsc', 'wrsc.id', '=', 'wrsci.wr_service_contract_id')
                        ->whereIn('wrsc.type', [WrServiceContract::PL_BO_SUNG])
                        ->where('wrsc.status', WrServiceContract::CO_HIEU_LUC)
                        ->where('wrsc.created_by', $created_by)
                        ->whereRaw('(wrsci.exported_qty + wrsci.returned_qty) < (wrsci.root_qty - wrsci.annex_qty)')
                        ->pluck('wrsc.parent_id')->toArray();

                    $wr_ids = array_merge($wr_ids, $parent_wr_ids);

                    if ($contractable_type == 'firm_contract') {
                        $query->whereIn('id', $firm_ids);
                        if (!empty($request->customer_id)) {
                            $query->where('customer_id', $request->customer_id);
                        }
                    } else if ($contractable_type == 'wr_contract') {
                        $query->whereIn('id', $wr_ids);
                        if (!empty($request->customer_id)) {
                            $query->where('customer_id', $request->customer_id);
                        }
                    }
                }
            } else if ($request->type == 'addition_accounting_request_sell_contract') {
                if ($contractable_type == 'firm_contract') {
                    $query->whereNotIn('status', [1, 2, 4, 5])->whereIn('type', [1, 4, 7, 8]);
                }
                if ($contractable_type == 'wr_contract') {
                    $query->whereNotIn('status', [1, 2, 0])->whereIn('type', [1, 2]);
                }
                $query->whereHas('employee_create', function ($q) {
                    $q->where('id', auth()->user()->id);
                });
            }
        } else if ($contractable_type == 'opening_contract') {
            if ($request->type == 'create_bill') {
                $query->where('created_by', $user_id);
            } else if ($request->type == 'payment_TTHHD') {
                $query->where('created_by', $user_id);
            }
        }
        else {
            if ($request->type == 'payment_supplier') {
                if ($contractable_type == 'buy_contract_2') {
                    $query->where('status', BuyContract2::DA_DUYET)->where('type', 1);
                } else if ($contractable_type == 'inland_buy_contract') {
                    $query->where('status', 1);
                } else if ($contractable_type == 'inland_buy_contract_new') {
                    $query->where('status', InlandBuyContractNew::DA_DUYET)->whereIn('type', [1,2,3]);
                }
            }
            if ($request->type == 'create_bill_income_by_supplier') {
                if ($contractable_type == 'buy_contract_2') {
                    $query->where('status', BuyContract2::DA_DUYET)->where('type', 1);
                } else if ($contractable_type == 'inland_buy_contract') {
                    $query->where('status', 1);
                } else if ($contractable_type == 'inland_buy_contract_new') {
                    $query->where('status', InlandBuyContractNew::DA_DUYET)->whereIn('type', [1,2,3]);
                } else if ($contractable_type == 'buy_service_contract') {
                    $query->where('status', BuyServiceContract::DA_DUYET);
                }
            }
        }

        if ($request->created_by_name) {
            $query->whereHas('employee_create.info', function ($sql) use ($request) {
                $sql->where('fullname', 'like', "%$request->created_by_name%");
            });
        }

        if ($request->department_name) {
            $query->whereHas('employee_create.info.department', function ($sql) use ($request) {
                $sql->where('name', 'like', "%$request->department_name%");
            });
        }

        // hop dong nhap mua
        if ($request->supplier_id) {
            if (in_array($contractable_type, ['opening_contract', 'firm_contract', 'wr_contract'])) {
                $query->where('customer_id', $request->supplier_id);
            }
            if (in_array($contractable_type, ['buy_contract_2', 'inland_buy_contract', 'inland_buy_contract_new', 'buy_debt_contract_beginnings', 'buy_service_contract'])) {
                $query->where('supplier_id', $request->supplier_id);
            }
        }

        return $query;
    }

    // tìm kiếm theo code các loại hợp đồng mua
    public function searchBuyContract($request)
    {
        $buy_contract_2 = BuyContract2::query()->with(['employee_create.info.department', 'supplier'])
            ->select('id', 'code', 'status', 'supplier_id', 'created_at', 'created_by', DB::raw('"buy_contract_2" as type'), 'payed_cost', DB::raw('"" as handover_date'), 'currency_id');
        $buy_contract_2 = self::extrated($buy_contract_2, $request, 'buy_contract_2');
        $inland_buy_contract = InlandBuyContract::query()->with(['employee_create.info.department', 'supplier'])
            ->select('id', 'code', 'status', 'supplier_id', 'created_at', 'created_by', DB::raw('"inland_buy_contract" as type'), 'payed_cost', DB::raw('"" as handover_date'), DB::raw('1 as currency_id'));
        $inland_buy_contract = self::extrated($inland_buy_contract, $request, 'inland_buy_contract');
        $inland_buy_contract_new = InlandBuyContractNew::query()->with(['employee_create.info.department', 'supplier'])
            ->select('id', 'code', 'status', 'supplier_id', 'created_at', 'created_by', DB::raw('"inland_new" as type'), 'payed_cost', DB::raw('"" as handover_date'), DB::raw('1 as currency_id'));
        $inland_buy_contract_new = self::extrated($inland_buy_contract_new, $request, 'inland_buy_contract_new');

        $buy_debt_beginnings = BuyDebtContractBeginning::query()->with(['employee_create.info.department', 'supplier'])
            ->select('id', 'code', DB::raw('1 as status'), 'supplier_id', 'created_at', 'created_by', DB::raw('"buy_debt_beginning" as type'),  DB::raw('1 as payed_cost'), DB::raw('"" as handover_date'), DB::raw('1 as currency_id'));

        $buy_debt_contract_beginnings = self::extrated($buy_debt_beginnings, $request, 'buy_debt_contract_beginnings');


        return $buy_contract_2
            ->union($inland_buy_contract)
            ->union($inland_buy_contract_new)
            ->union($buy_debt_contract_beginnings)
            ->orderBy('created_at', 'desc');
    }

    public function searchAllContractValid($request, $permissions = [])
    {
        if ($request->date_from) {
            $date_from = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
        }
        if ($request->date_to) {
            $date_to = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');
        }
        $contracts = Contract::query()->from('contracts as c')
            ->select('c.id', 'c.code', 'c.cost_before_vat', 'em.id as employee_id', 'em_info.fullname as employee_name', 'em_info.code as employee_code', 'dept.id as department_id', 'dept.name as department_name', 'cus.id as customer_id', 'cus.fullname as customer_name', 'cus.code as customer_code', DB::raw("'contract' as contractable_type"))
            ->leftJoin('employees as em', 'c.created_by', '=', 'em.id')
            ->leftJoin('employee_infos as em_info', 'em.employee_info_id', '=', 'em_info.id')
            ->leftJoin('companies as company', 'em_info.company_id', '=', 'company.id')
            ->leftJoin('departments as dept', 'c.department_id', '=', 'dept.id')
            ->leftJoin('customers as cus', 'c.customer_id', '=', 'cus.id')
            ->where(function ($q) use ($request, $date_from, $date_to) {
                $q->where(function ($q1) use ($request, $date_from, $date_to) {
                    $q1->where('c.type', Contract::DON_HANG)->where('c.status', 1);
                    if ($request->date_from) {
                        $q1->whereDate('c.approved_date', '>=', $date_from);
                    }
                    if ($request->date_to) {
                        $q1->whereDate('c.approved_date', '<=', $date_to);
                    }
                })->orWhere(function ($q1) use ($request, $date_from, $date_to) {
                    $q1->where('c.type', Contract::DON_HANG_THANH_LY)->where('c.status', 1);
                    if ($request->date_from) {
                        $q1->whereDate('c.approved_date', '>=', $date_from);
                    }
                    if ($request->date_to) {
                        $q1->whereDate('c.approved_date', '<=', $date_to);
                    }
                })->orWhere(function ($q1) use ($request, $date_from, $date_to) {
                    $q1->where('c.type', Contract::HOP_DONG)->where('c.status', 6);
                    if ($request->date_from) {
                        $q1->whereDate('c.valid_date', '>=', $date_from);
                    }
                    if ($request->date_to) {
                        $q1->whereDate('c.valid_date', '<=', $date_to);
                    }
                })->orWhere(function ($q1) use ($request, $date_from, $date_to) {
                    $q1->where('c.type', Contract::HOP_DONG_THANH_LY)->where('c.status', 6);
                    if ($request->date_from) {
                        $q1->whereDate('c.valid_date', '>=', $date_from);
                    }
                    if ($request->date_to) {
                        $q1->whereDate('c.valid_date', '<=', $date_to);
                    }
                })->orWhere(function ($q1) use ($request, $date_from, $date_to) {
                    $q1->where('c.type', Contract::PL_BO_SUNG)->where('c.status', 6);
                    if ($request->date_from) {
                        $q1->whereDate('c.valid_date', '>=', $date_from);
                    }
                    if ($request->date_to) {
                        $q1->whereDate('c.valid_date', '<=', $date_to);
                    }
                });
            });
        $contracts = self::filterContractValid($contracts, $request, 'c', $permissions);


        $service_contracts = ServiceContract::query()->from('service_contracts as sv')
            ->select('sv.id', 'sv.code', 'sv.cost_before_vat', 'em.id as employee_id', 'em_info.fullname as employee_name', 'em_info.code as employee_code', 'dept.id as department_id', 'dept.name as department_name', 'cus.id as customer_id', 'cus.fullname as customer_name', 'cus.code as customer_code', DB::raw("'service_contract' as contractable_type"))
            ->leftJoin('employees as em', 'sv.created_by', '=', 'em.id')
            ->leftJoin('employee_infos as em_info', 'em.employee_info_id', '=', 'em_info.id')
            ->leftJoin('companies as company', 'em_info.company_id', '=', 'company.id')
            ->leftJoin('departments as dept', 'sv.department_id', '=', 'dept.id')
            ->leftJoin('customers as cus', 'sv.customer_id', '=', 'cus.id')
            ->where('sv.status', ServiceContract::CO_HIEU_LUC);
        $service_contracts = self::filterContractValid($service_contracts, $request, 'sv', $permissions);


        $firm_contracts = FirmContract::query()->from('firm_contracts as fc')
            ->select('fc.id', 'fc.code', 'fc.total_before_vat as cost_before_vat', 'em.id as employee_id', 'em_info.fullname as employee_name', 'em_info.code as employee_code', 'dept.id as department_id', 'dept.name as department_name', 'cus.id as customer_id', 'cus.fullname as customer_name', 'cus.code as customer_code', DB::raw("'firm_contract' as contractable_type"))
            ->leftJoin('employees as em', 'fc.created_by', '=', 'em.id')
            ->leftJoin('employee_infos as em_info', 'em.employee_info_id', '=', 'em_info.id')
            ->leftJoin('companies as company', 'em_info.company_id', '=', 'company.id')
            ->leftJoin('departments as dept', 'fc.department_id', '=', 'dept.id')
            ->leftJoin('customers as cus', 'fc.customer_id', '=', 'cus.id')
            ->where('fc.status', FirmContract::CO_HIEU_LUC);

        $firm_contracts = self::filterContractValid($firm_contracts, $request, 'fc', $permissions);

        return $contracts->union($service_contracts)->union($firm_contracts)
            ->orderBy('department_id', 'desc')->orderBy('employee_id', 'desc')->get();
    }

    public static function filterContractValid($query, $request, $table, $permissions = [])
    {
        if ($permissions['is_all_company']) { } else if ($permissions['is_company']) {
            $query->where('em_info.company_id', auth()->user()->info->company_id);
        } else if ($permissions['is_department']) {
            $query->where('em_info.department_id', auth()->user()->info->department_id);
        } else if ($permissions['is_part']) {
            $query->where('em_info.part_id', auth()->user()->info->part_id);
        } else {
            $query->where($table . '.created_by', auth()->user()->id);
        }


        if ($table == 'c' || $table == 'sv') {
            $valid_date = 'valid_date';
        } else if ($table == 'fc') {
            $valid_date = 'approved_time';
        }
        if ($request->date_from) {
            $date_form = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
            $query->whereDate($table . '.' . $valid_date, '>=', $date_form);
        }
        if ($request->date_to) {
            $date_to = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');
            $query->whereDate($table . '.' . $valid_date, '<=', $date_to);
        }

        if ($request->company_id) {
            $query->where('em_info.company_id', $request->company_id);
        }

        if ($request->department_id) {
            $query->where($table . '.department_id', $request->department_id);
        }

        if ($request->part_id) {
            $query->where($table . '.part_id', $request->part_id);
        }

        if ($request->employee_id) {
            $query->where($table . '.created_by', $request->employee_id);
        }

        if ($request->contract_code) {
            $query->where($table . '.code', $request->contract_code);
        }

        if ($request->customer_id) {
            $query->where($table . '.customer_id', $request->customer_id);
        }

        // if ($request->created_by) {
        //     $query->where($table.'.created_by', $request->created_by);
        // }

        if ($table != 'fc') {
            $cost_before_vat = 'cost_before_vat';
        } else {
            $cost_before_vat = 'total_before_vat';
        }
        if ($request->money_from) {
            $query->where($table . '.' . $cost_before_vat, '>=', $request->money_from);
        }

        if ($request->money_to) {
            $query->where($table . '.' . $cost_before_vat, '<=', $request->money_to);
        }
        return $query;
    }

    public function searchContractForPaymentSupplier($request)
    {
        $ac = AccountDetail::query()->from('account_details as ac')
            ->select([
                'ac.contractable_id as id',
                DB::raw('COALESCE(bc2.code, ibcn.code, ibc.code, bdcb.code, wi.code, we.code) as code'),
                DB::raw('COALESCE(bc2.status, ibcn.status, ibc.status, wi.status, we.status) as status'),
                'ac.supplier_id',
                DB::raw('COALESCE(bc2.created_at, ibcn.created_at, ibc.created_at, bdcb.created_at, wi.created_at, we.created_at) as created_at'),
                DB::raw('COALESCE(bc2.created_by, ibcn.created_by, ibc.created_by, bdcb.created_by, wi.created_by, we.created_by) as created_by'),
                'ac.contractable_type'
            ])
            ->whereNotNull('ac.supplier_id')
            ->whereNotNull('ac.contractable_id')
            ->where('ac.account_id', 99)
            ->leftJoin('buy_contract2 as bc2', function ($join) {
                $join->on('bc2.id', '=', 'ac.contractable_id')->where('ac.contractable_type', BuyContract2::class);
            })
            ->leftJoin('inland_buy_contract_news as ibcn', function ($join) {
                $join->on('ibcn.id', '=', 'ac.contractable_id')->where('ac.contractable_type', InlandBuyContractNew::class);
            })
            ->leftJoin('inland_buy_contracts as ibc', function ($join) {
                $join->on('ibc.id', '=', 'ac.contractable_id')->where('ac.contractable_type', InlandBuyContract::class);
            })
            ->leftJoin('buy_debt_contract_beginnings as bdcb', function ($join) {
                $join->on('bdcb.id', '=', 'ac.contractable_id')->where('ac.contractable_type', BuyDebtContractBeginning::class);
            })
            ->leftJoin('warehouse_imports as wi', function ($join) {
                $join->on('wi.id', '=', 'ac.contractable_id')->where('ac.contractable_type', WarehouseImport::class);
            })
            ->leftJoin('warehouse_exports as we', function ($join) {
                $join->on('we.id', '=', 'ac.contractable_id')->where('ac.contractable_type', WarehouseExport::class);
            })
            ->whereNotIn('ac.contractable_type', [FirmContract::class, WrServiceContract::class, BuyServiceContract::class, InsurancePrincipleForm::class])

            ->groupBy('ac.contractable_id', 'ac.contractable_type');

        if ($request->supplier_id) {
            $ac->where('ac.supplier_id', $request->supplier_id);
        }
        if ($request->code) {
            $ac->where('ac.contractable_code', 'like', "%$request->code%");
        }

        $_ac_buy_contract = clone $ac;
        $buy_contract_2_ids = $_ac_buy_contract->where('contractable_type', BuyContract2::class)->pluck('id')->unique()->toArray();
        $buy_contract_2 = BuyContract2::query()
            ->select('id', 'code', 'status', 'supplier_id', 'created_at', 'created_by', DB::raw('"buy_contract_2" as contractable_type'));
        $buy_contract_2 = self::extrated($buy_contract_2, $request, 'buy_contract_2');
        $buy_contract_2->whereNotIn('id', $buy_contract_2_ids);

        $_ac_inland_buy_contract = clone $ac;
        $inland_buy_contract_ids = $_ac_inland_buy_contract->where('contractable_type', InlandBuyContract::class)->pluck('id')->unique()->toArray();
        $inland_buy_contract = InlandBuyContract::query()
            ->select('id', 'code', 'status', 'supplier_id', 'created_at', 'created_by', DB::raw('"inland_buy_contract" as contractable_type'));
        $inland_buy_contract = self::extrated($inland_buy_contract, $request, 'inland_buy_contract');
        $inland_buy_contract->whereNotIn('id', $inland_buy_contract_ids);

        $_ac_inland_buy_contract_new = clone $ac;
        $inland_buy_contract_new_ids = $_ac_inland_buy_contract_new->where('contractable_type', InlandBuyContractNew::class)->pluck('id')->unique()->toArray();
        $inland_buy_contract_new = InlandBuyContractNew::query()
            ->select('id', 'code', 'status', 'supplier_id', 'created_at', 'created_by', DB::raw('"inland_buy_contract_new" as contractable_type'));
        $inland_buy_contract_new = self::extrated($inland_buy_contract_new, $request, 'inland_buy_contract_new');
        $inland_buy_contract_new->whereNotIn('id', $inland_buy_contract_new_ids);

        $_ac_buy_debt_contract_beginning = clone $ac;
        $buy_debt_contract_beginning_ids = $_ac_buy_debt_contract_beginning->where('contractable_type', BuyDebtContractBeginning::class)->pluck('id')->unique()->toArray();
        $buy_debt_contract_beginnings = BuyDebtContractBeginning::query()
            ->select('id', 'code', DB::raw('null as status'), 'supplier_id', 'created_at', 'created_by', DB::raw('"buy_debt_contract_beginnings" as contractable_type'));
        $buy_debt_contract_beginnings = self::extrated($buy_debt_contract_beginnings, $request, 'buy_debt_contract_beginnings');
        $buy_debt_contract_beginnings->whereNotIn('id', $buy_debt_contract_beginning_ids);

        $buy_service_contracts = BuyServiceContract::query()->where('status', BuyServiceContract::DA_DUYET)
            ->select('id', 'code', 'status', 'supplier_id', 'created_at', 'created_by', DB::raw('"buy_service_contracts" as contractable_type'));
        $buy_service_contracts = self::extrated($buy_service_contracts, $request, 'buy_service_contract');

        $insurance_principle_forms = InsurancePrincipleForm::query()->whereNotIn('status', [InsurancePrincipleForm::DANG_TAO, InsurancePrincipleForm::DA_HUY])
            ->select('id', 'code', 'status', 'supplier_id', 'created_at', 'created_by', DB::raw('"insurance_principle_forms" as contractable_type'));
        $insurance_principle_forms = self::extrated($insurance_principle_forms, $request, 'insurance_principle_forms');

        return $ac->unionAll($buy_contract_2)->unionAll($inland_buy_contract)->unionAll($inland_buy_contract_new)->unionAll($buy_debt_contract_beginnings)
            ->unionAll($buy_service_contracts)->unionAll($insurance_principle_forms)->orderBy('created_at', 'desc');
    }


     // tìm kiếm theo code các loại hợp đồng mua
     public function searchAllCoordinationContract($request)
     {
        $firm_contract = FirmContract::query()
            ->from('firm_contracts as fc')
            ->with(['employee_create.info.department', 'customer'])
            ->select([
                    'fc.id',
                    'fc.code',
                    'fc.status',
                    'fc.customer_id',
                    'fc.created_at',
                    'fc.created_by',
                    DB::raw('"firm_contract" as type'),
                    DB::raw('fc.total_after_vat as payed_cost'),
                    DB::raw('MAX(CASE WHEN idp.is_main = 1 THEN idp.department_name END) AS department_name'),
                    DB::raw('GROUP_CONCAT(CASE WHEN idp.is_main = 0 THEN idp.department_name END) AS department_support_name')
                ]
            )
            ->joinSub(function ($q) use ($request) {
                $q->from('firm_contracts as fc')
                    ->join('implement_employees as ide', 'ide.contractable_id', '=', 'fc.id')
                    ->select(['fc.id as f_id', DB::raw('COUNT(ide.employee_id) as number_e')])
                    ->where('ide.contractable_type', FirmContract::class)
                    ->groupBy('fc.id');
            }, 'fc1', function ($join) {
                $join->on('fc1.f_id', '=', 'fc.id');
            })
            ->join('implement_departments as idp', function ($join) {
                $join->on('fc.id', '=', 'idp.contractable_id')
                    ->where('idp.contractable_type', FirmContract::class);
            })
            ->whereIn('fc.status', [3,6,7,8,9,10])
            ->whereRaw('fc1.number_e > 1')
            ->whereNull('fc.is_zt')
            ->groupBy('fc.id');

        $firm_contract = self::filterExtrated($firm_contract, $request, 'firm_contract');


        $zt_firm_contract = FirmContract::query()
            ->from('firm_contracts as fc')
            ->with(['employee_create.info.department', 'customer'])
            ->select([
                    'fc.id',
                    'fc.code',
                    'fc.status',
                    'fc.customer_id',
                    'fc.created_at',
                    'fc.created_by',
                    DB::raw('"zt_firm_contract" as type'),
                    DB::raw('fc.total_after_vat as payed_cost'),
                    DB::raw('MAX(CASE WHEN idp.is_main = 1 THEN idp.department_name END) AS department_name'),
                    DB::raw('GROUP_CONCAT(CASE WHEN idp.is_main = 0 THEN idp.department_name END) AS department_support_name')
                ]
            )
            ->joinSub(function ($q) use ($request) {
                $q->from('firm_contracts as fc')
                    ->join('implement_employees as ide', 'ide.contractable_id', '=', 'fc.id')
                    ->select(['fc.id as f_id', DB::raw('COUNT(ide.employee_id) as number_e')])
                    ->where('ide.contractable_type', FirmContract::class)
                    ->groupBy('fc.id');
            }, 'fc1', function ($join) {
                $join->on('fc1.f_id', '=', 'fc.id');
            })
            ->join('implement_departments as idp', function ($join) {
                $join->on('fc.id', '=', 'idp.contractable_id')
                    ->where('idp.contractable_type', FirmContract::class);
            })
            ->whereIn('fc.status', [3,6,7,8,9,10])
            ->whereRaw('fc1.number_e > 1')
            ->where('fc.is_zt', 1)
            ->groupBy('fc.id');

        $zt_firm_contract = self::filterExtrated($zt_firm_contract, $request, 'zt_firm_contract');


        $result = $firm_contract
             ->union($zt_firm_contract)
             ->orderBy('created_at', 'desc');
        return FirmContract::fromSub($result, 'sub');
     }

     public static function filterExtrated($query, $request, $contractable_type)
     {
        $logged_user = auth()->user();
        $user_id = $logged_user->id;
        if ($request->code) {
            $query->where('fc.code', 'like', '%' . $request->code . '%');
        }

        if ($request->created_by) {
            $query->where('created_by', $request->created_by);
        }

        if ($request->customer_id) {
            if (in_array($contractable_type, ['firm_contract', 'zt_firm_contract'])) {
                $query->where('fc.customer_id', $request->customer_id);
            }
        }

        if ($logged_user->can('Xem tất cả hợp đồng')) {

        } else if ($logged_user->can('Xem hợp đồng công ty')) {
                $departmentId = Department::where('company_id', $logged_user->info->company_id)
                    ->where('status', 1)
                    ->pluck('id')
                    ->toArray();
                $ids = ImplementDepartment::whereIn('department_id', $departmentId)
                    ->where('is_main', 0)
                    ->pluck('contractable_id')
                    ->toArray();
                $query->where(function($q) use ($ids, $logged_user) {
                    $q->where('fc.company_id', $logged_user->info->company_id);
                    if ($ids) {
                        $q->orWhereIn('fc.id', $ids);
                    }
                });
        } else if ($logged_user->can('Xem hợp đồng phòng')) {
                $department_ids = EmployeeManageDepartment::where('employee_id', $logged_user->id)->where('company_id', $logged_user->info->company_id)->pluck('department_id')->toArray();
                $ids = ImplementDepartment::whereIn('department_id', $department_ids)
                    ->where('is_main', 0)
                    ->pluck('contractable_id')
                    ->toArray();
                $query->where(function($q) use ($ids, $department_ids) {
                    $q->whereIn('fc.department_id', $department_ids);
                    if ($ids) {
                        $q->orWhereIn('fc.id', $ids);
                    }
                });
        } else if ($logged_user->can('Xem hợp đồng bộ phận')) {
                $part_ids = EmployeeManagePart::where('employee_id', $logged_user->id)->where('company_id', $logged_user->info->company_id)->pluck('part_id')->toArray();
                $query->whereIn('fc.part_id', $part_ids);
        } else {
            $ids = ImplementEmployee::where('employee_id', $logged_user->id)
                ->pluck('contractable_id')
                ->toArray();
            $query->where(function($q) use ($ids, $logged_user) {
                $q->where('fc.created_by', $logged_user->id);
                if ($ids) {
                    $q->orWhereIn('fc.id', $ids);
                }
            });
        }

        if (!empty($request->startDate)) {
            $query->where('fc.created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $query->where('fc.created_at', '<=', addDay($request->endDate));
        }

        if (!empty($request->status)) {
            $query->where('fc.status', '=', $request->status);
        }

        if ($request->department) {
            $department_ids = $request->department;
            $ids = ImplementDepartment::whereIn('department_id', [$request->department])
                    ->where('is_main', 0)
                    ->pluck('contractable_id')
                    ->toArray();
            $query->where(function($q) use ($ids, $department_ids) {
                $q->whereIn('fc.department_id', [$department_ids]);
                if ($ids) {
                    $q->orWhereIn('fc.id', $ids);
                }
            });
        }

        if ($request->support_department_id) {
            $contractId = ImplementDepartment::where('department_id', $request->support_department_id)
                ->where('is_main', 0)
                ->pluck('contractable_id')
                ->toArray();
            if (!$contractId) {
                $contractId = [''];
            }
            $query->whereIn('fc.id', $contractId);
        }

         return $query;
     }
}
