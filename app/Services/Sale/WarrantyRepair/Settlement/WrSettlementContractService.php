<?php

namespace App\Services\Sale\WarrantyRepair\Settlement;


use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\DeclareDebtBeginning;
use App\Model\Customers\HandoverAcceptanceRecord;
use App\Model\Customers\WrAccountingService;
use App\Model\Customers\WrAccountingServiceCost;
use App\Model\Customers\WrAssignTask;
use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrSettlement\WrSettlementContractDetail;
use App\Model\Customers\WrSupportAccounting\WrSupportAccounting;
use App\Model\IncomeExpenditure\BillAdjustDept;
use App\Model\IncomeExpenditure\BillIncome;
use App\Model\IncomeExpenditure\BillIncomeReport;
use App\Model\IncomeExpenditure\BillPayment;
use App\Model\IncomeExpenditure\BillPaymentAuthorization;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Settlement\FirmSettlementContractDetail;
use App\Model\Sale\LiquidationRecord;
use App\Model\Sale\ServiceAccounting;
use App\Model\Sale\ServiceAccountingRequest;
use App\Model\Sale\SettlementContract;
use App\Model\Sale\SettlementContractTab;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\ProductImportRequest;
use App\Services\Accounting\AccountDetailService;
use App\Services\Sale\Firm\Contract\FirmContractService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\HigherOrderBuilderProxy;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WrSettlementContractService
{
    /**
     * @param $contractable_id
     * @param $calculate_interest
     * @param bool $get_accounting
     * @return array
     */
    public static function getDataForSettlementContract($contractable_id, $calculate_interest, bool $get_accounting = true) {
        $contract = WrServiceContract::query()
            ->with('employee_create.info.department', 'customer', 'support_accounting', 'annexes', 'addition_annexes.support_accounting')
            ->where('id', $contractable_id)
            ->firstOrFail();

        list($status, $message) = self::canCreateSettlementContract($contract);
        if ($status) {
            $result = $contract->toArray();
            $result['customer_code'] = $contract->customer->code;
            $result['employee_name'] = $contract->employee_create->info->fullname;
            $result['department_name'] = $contract->employee_create->info->department->name ?? '';
            $result['actual_revenue'] = self::getActualRevenue($contract->id);
            $result['actual_amount'] = self::getActualAmount($contract->id);

            $handover_date = self::getHandoverDate($contract);
            if (!$handover_date) {
                return [false, "Không tìm thấy ngày bàn giao nghiệm thu cho hợp đồng này.."];
            }
            $result["handover_date"] = $handover_date->format('Y-m-d');

            $payment_due_date = self::getPaymentDue($contract);
            $result['payment_due_date'] = $payment_due_date ? $payment_due_date->format('Y-m-d') : null;
            $latest_payment_date = self::getLatestPaymentDate($contract);
            list($amount_calculate_interest, $dates) = self::getAmountCalculateInterest($contract->id,
                $payment_due_date, $latest_payment_date, $result['actual_amount']);

            // số tiền tính lãi
            $result['amount_calculate_interest'] = $amount_calculate_interest;

            // danh sách ngày tính lãi
            $result['days_calculate_interest'] = $dates;
            // ngày thanh toán cuối cùng
            $result['latest_payment_date'] = $latest_payment_date->format('Y-m-d');
            // số ngày thanh toán
            $result['days_overdue'] = self::getDaysOverdue($latest_payment_date, $handover_date);
            // số ngày tính lãi
            $result['number_days_calculate_interest'] = self::getDaysOverdue($latest_payment_date, $payment_due_date);
            if ($get_accounting) {
                $support_accounting = WrSupportAccounting::query()->where('contractable_id', $contract->id)
                ->where('contractable_type', WrServiceContract::class)
                ->with([
                    'department_main.employees',
                ])->first();

                if (!$support_accounting) {
                    return [false, "Không thể tạo form quyết toán cho hợp đồng này vì không có hỗ trợ hạch toán"];
                }
                $support_accounting_ = clone $support_accounting;
                $result['support_accounting'] = self::getSupportAccountingInfo($support_accounting->toArray());

                $result['annex_info'] = self::getSettlementInfo($contract, $support_accounting_,
                    $result['days_overdue'], 'annex', $calculate_interest, null, $result['support_accounting']);
                $result['receive_percent'] = $result['annex_info']['receive_percent'];
                $result['export_info'] = self::getSettlementInfo($contract, $support_accounting_,
                    $result['days_overdue'], 'export', $calculate_interest,
                    $result['receive_percent'], $result['support_accounting']);
                $result['settlement_info'] = self::getSettlementInfo($contract, $support_accounting_,
                    $result['days_overdue'], 'settlement', $calculate_interest,
                    $result['receive_percent'], $result['support_accounting']);
                $result['diff_info'] = self::getDiffInfo($result['export_info'], $result['support_accounting'],
                    $result['annex_info']);

                $settlement_tabs = [];
                $result['contract_code'] = $contract->code;
                $settlement_tabs[] = $result;

                self::getSettlementAdditionAnnex($result, $contract, $calculate_interest, $settlement_tabs);
                $result['support_accounting'] = self::getSupportAccountingInfo($result['support_accounting']);
                $result['diff_info'] = self::getDiffInfo($result['export_info'], $result['support_accounting'],
                    $result['annex_info']);
                $result['settlement_tabs'] = $settlement_tabs;
            }
            return [true, $result];
        } else {
            return [$status, $message];
        }
    }

    /**
     * @param $contract
     * @return array
     */
    public static function canCreateSettlementContract($contract): array
    {
        if ($contract->created_by == Auth::id() || Auth::user()->hasAnyPermission([
                'Trưởng phòng duyệt quyết toán hợp đồng',
                'Kế toán duyệt quyết toán hợp đồng',
                'Xem quyết toán hợp đồng theo tổng công ty',
                'Xem quyết toán hợp đồng theo công ty',
                'Xem quyết toán hợp đồng theo phòng ban',
                'Xem quyết toán hợp đồng theo bộ phận',
            ])) {

        } else {
            return [false, "Bạn không có quyền tạo quyết toán cho hợp đồng này."];
        }

        if (in_array($contract->status, [
            WrServiceContract::CO_HIEU_LUC,
        ])) {
            // $record = $contract->liquidation_record;
            // if ($record && $record->status != LiquidationRecord::DUYET) {
            //     return [false, "Biên bản thanh lý chưa được duyệt."];
            // }
            // if ($contract->need_install && !$contract->handover_acceptance_record) {
            //     return [false, "Hợp đồng chưa có biên bản bàn giao nghiệm thu"];
            // }

            list ($status, $message) = self::isCompletedAllAssignTask($contract);
            if (!$status) {
                return [$status, $message];
            }

            list ($status, $message) = self::isExportedAndAccounted($contract,
                WrServiceContract::TITLE[$contract->type]);
            if (!$status) {
                return [$status, $message];
            }

            list ($status, $message) = self::isApprovedAllAnnex($contract);
            if (!$status) {
                return [$status, $message];
            }



            // if ($contract->need_install) {
            //     $record = HandoverAcceptanceRecord::query()
            //         ->where([
            //             'contractable_id' => $contract->id,
            //             'contractable_type' => FirmContract::class
            //         ])
            //         ->first();
            //     if (!$record) {
            //         return [false, "Hợp đồng chưa có biên bản bàn giao nghiệm thu"];
            //     }
            // }

        } elseif ($contract->status == WrServiceContract::DANG_QUYET_TOAN) {
            return [true, ""];
        } elseif ($contract->status == WrServiceContract::DA_QUYET_TOAN) {
            return [false, "Hợp đồng đã có quyết toán"];
        } else {
            return [false, "Hợp đồng chưa thể quyết toán"];
        }

        if (AccountDetailService::checkDebtIsOverByAccountNumber(131, $contract->id, WrServiceContract::class)) {
            return [true, ""];
        } else {
            return [false, "Hợp đồng vẫn còn công nợ, chưa thể lập quyết toán."];
        }
    }

    /**
     * @param $contract
     * @param string $prefix
     * @return array
     */
    public static function isExportedAndAccounted($contract, string $prefix = "Hợp đồng"): array
    {
        $isOK = true;
        $wr_accounting_service = WrAccountingServiceCost::query()->from('wr_accounting_service_costs as wrasc')
        ->leftJoin('wr_accounting_services as wras', 'wras.id', '=', 'wrasc.wr_accounting_service_id')
        ->where('wras.wr_service_contract_id', $contract->id)
        ->where('wras.status', WrAccountingService::DA_HACH_TOAN)
        ->where('wrasc.price_after_discount', '>', 0)
        ->first();

        $has_cost = false;
        foreach ($contract->costs as $cost) {
            if (($cost->repair_price_before_vat - $cost->repair_price_annex) > 0) {
                $has_cost = true;
            }
        }
        if ($has_cost && !$wr_accounting_service) {
            $isOK = false;
        }

        if (!$isOK) {
            return [false, $prefix . " chưa hạch toán hết chi phí"];
        }

        $products = $contract->items;
        foreach ($products as $p) {
            $qty = $p->root_qty - $p->annex_qty;
            if ($qty > 0 && $qty > ($p->exported_qty + $p->returned_qty )) {
                $isOK = false;
                break;
            }
        }
        if (!$isOK) {
            return [false, $prefix . " chưa hạch toán xuất hàng"];
        }

        $addition_annexes = $contract->addition_annexes;
        foreach ($addition_annexes as $addition_annex) {
            list ($status, $message) = self::isExportedAndAccounted($addition_annex, "Phụ lục bổ sung");
            if (!$status) {
                return [$status, $message];
            }
        }


        return [true, ""];
    }

    /**
     * @param $contract
     * @return array
     */
    public static function isApprovedAllAnnex($contract): array
    {
        $all_annexes = $contract->all_annexes;
        foreach ($all_annexes as $annex) {
            if ($annex->status == WrServiceContract::DANG_TAO) {
                return [
                    false,
                    "Hợp đồng có " . ($annex->type == WrServiceContract::PL_BO_SUNG ? "phụ lục bổ sung" : "phụ lục giảm") . " đang tạo."
                ];
            } elseif ($annex->status == WrServiceContract::CHO_DUYET) {
                return [
                    false,
                    "Hợp đồng có " . ($annex->type == WrServiceContract::PL_BO_SUNG ? "phụ lục bổ sung" : "phụ lục giảm") . " chưa duyệt."
                ];
            } elseif ($annex->status == WrServiceContract::KHONG_DUYET && $annex->type == WrServiceContract::PL_BO_SUNG) {
                return [
                    false,
                    "Hợp đồng có phụ lục bổ sung chưa duyệt."
                ];
            } elseif ($annex->status == WrServiceContract::PLG_KHONG_DUYET && $annex->type == WrServiceContract::PL_GIAM) {
                return [
                    false,
                    "Hợp đồng có phụ lục giảm chưa duyệt."
                ];
            }
        }
        return [true, ""];
    }

    public static function isCompletedAllAssignTask ($contract, $prefix = 'Hợp đồng') {
        $can_assign = false;
        // check xem công, dịch vụ còn được giao việc không
        foreach ($contract->product_repairs as $product_repair) {
            $available_qty = $product_repair->engineering_work_qty - $product_repair->annex_qty - $product_repair->assign_qty - $product_repair->getAssigningQty();
            if ($available_qty > 0) {
                $can_assign = true;
                break;
            }
            foreach ($product_repair->services as $service) {
                $available_qty = $service->quantity - $service->annex_qty - $service->assign_qty - $service->getAssigningQty($product_repair->product_id);
                if ($available_qty > 0) {
                    $can_assign = true;
                    break;
                }
            }
        }
        foreach ($contract->extend_products as $extend) {
            foreach ($extend->services as $service) {
                $available_qty = $service->quantity - $service->annex_qty - $service->assign_qty - $service->getAssigningQty($extend->product_id);
                if ($available_qty > 0) {
                    $can_assign = true;
                    break;
                }
            }
        }

        if ($can_assign) {
            return [false, $prefix.' chưa hoàn thành giao việc!'];
        } else {
            // nếu hợp đồng không thể giao việc tiếp thì check tất cả các phiếu giao việc đã hoàn thành chưa
            $wr_assign = WrAssignTask::query()->where('wr_service_contract_id', $contract->id)->whereNull('parent_id')
            ->whereNotIn('status', [WrAssignTask::DA_DUYET_KET_QUA, WrAssignTask::HUY])
            ->first();

            if ($wr_assign) {
                return [false, $prefix.' chưa hoàn thành giao việc!'];
            }
            $wr_kq = WrAssignTask::query()->where('wr_service_contract_id', $contract->id)->whereNotNull('parent_id')
            ->whereNotIn('status', [WrAssignTask::KQ_DA_HACH_TOAN, WrAssignTask::HUY])
            ->first();
            if ($wr_kq) {
                return [false, $prefix.' chưa hạch toán hết dịch vụ sửa chữa, chi phí!'];
            }

        }

        $addition_annexes = $contract->addition_annexes;
        foreach ($addition_annexes as $addition_annex) {
            list ($status, $message) = self::isCompletedAllAssignTask($addition_annex, "Phụ lục bổ sung");
            if (!$status) {
                return [$status, $message];
            }
        }

        return [true, ''];
    }

    /**
     * Doanh thu thực xuất: = Tổng PS có TK 511
     *                      - Tổng PS Nợ TK 511
     *                      + Tổng PS có TK 5213
     *                      - Tổng PS Nợ TK 5213
     *                      + Tổng PS có TK 5212
     *                      - Tổng PS nợ TK 5212
     * @param $contractable_id
     * @return int
     */
    public static function getActualRevenue($contractable_id): int
    {
        $ids = WrServiceContract::query()->where('parent_id', $contractable_id)->where('type', 3)->pluck('id')->toArray();
        $ids[] = $contractable_id;
        $rsl = AccountDetail::query()
            ->select([
                DB::raw("SUM(CASE WHEN type = 2 THEN money_value_exchange ELSE 0 END) as total_has"),
                DB::raw("SUM(CASE WHEN type = 1 THEN money_value_exchange ELSE 0 END) as total_debt"),
            ])
            ->where('contractable_type', WrServiceContract::class)
            ->whereIn('contractable_id', $ids)
            ->where(function ($q) {
                $q->orWhereIn('account_id', [181, 182, 183, 184, 185, 186, 187])
                    ->orWhereIn('account_id', [191, 192]);
            })
            ->first();
        return $rsl->total_has - $rsl->total_debt;
    }

    /**
     * Số tiền thực thu:   = Tổng Phát sinh có TK 131 theo HĐ (Phiếu thu, Phiếu báo có, Phiếu kế toán, Khai báo đầu kỳ công nợ)
     *                     - Tổng Phát sinh nợ TK 1311 Theo HĐ (Phiếu chi, uỷ nhiệm chi với Loại chi: Chi trả lại khách hàng, Phiếu kế toán)
     * @param $contractable_id
     * @return int
     */
    public static function getActualAmount($contractable_id): int
    {
        $ids = WrServiceContract::query()->where('parent_id', $contractable_id)->where('type', 3)->pluck('id')->toArray();
        $ids[] = $contractable_id;
        $query1 = AccountDetail::query()
            ->where([
                'contractable_type' => WrServiceContract::class,
                'type' => 2
            ])
            ->whereIn('contractable_id', $ids)
            ->whereIn('account_id', [21, 22, 23])
            ->whereIn('invoiceable_type',
                [BillIncome::class, BillIncomeReport::class, BillAdjustDept::class, DeclareDebtBeginning::class]);

        $acc_131_has = $query1->sum('money_value_exchange');

        $query2 = AccountDetail::query()
            ->where([
                'contractable_type' => WrServiceContract::class,
                'type' => 1,
                'account_id' => 22
            ])
            ->whereIn('contractable_id', $ids)
            ->where(function ($q) {
                $q->orWhereIn('invoiceable_type',
                    [BillPayment::class, BillAdjustDept::class])
                    ->orWhereHasMorph('invoiceable', [BillPaymentAuthorization::class], function ($sql) {
                        $sql->whereHas('bill_payment_request', function ($q_) {
                            $q_->whereIn('type', [2]);
                        });
                    });
            });

        $acc_1311_debt = $query2->sum('money_value_exchange');

        return $acc_131_has - $acc_1311_debt;
    }

    /**
     * Ngày bàn giao nghiệm thu: lấy theo ngày của Phiếu xuất hàng hoặc phiếu hạch toán dịch vụ (trường hợp hàng không cần lắp đặt),
     * hoặc lấy theo ngày của BBBG nghiệm thu được CSKH tải lên (trường hợp có lắp đặt)
     * @param $contract
     * @return mixed|null
     */
    public static function getHandoverDate($contract)
    {
        $dates = [];
        $product_export = $contract->product_exports()->latest('approved_time')->first();

        // phu luc bo sung cua hd
        $additionAnnexes = $contract->addition_annexes;

        if ($product_export) {
            $dates[] = $product_export->approved_time;
        }
        foreach ($additionAnnexes as $addition_annex) {
            $product_export_annexes = $addition_annex->product_exports()->latest('approved_time')->first();

            if($product_export_annexes) {
                $dates[] = $product_export_annexes->approved_time;
            }
        }

        $borrow_sell = BorrowSell::query()
            ->where([
                'contractable_id' => $contract->id,
                'contractable_type' => get_class($contract)
            ])
            ->latest('created_at')
            ->first();

        if ($borrow_sell) {
            $dates[] = $borrow_sell->created_at;
        }

        $service_accounting = WrAccountingService::query()
            ->where([
                'wr_service_contract_id' => $contract->id,
            ])
            ->latest('updated_at')
            ->first();

        if ($service_accounting) {
            $dates[] = $service_accounting->updated_at;
        }

        $handover_date = count($dates) ? max($dates) : null;
        return $handover_date;
    }

    /**
     * Ngày hạn thanh toán của hợp đồng
     * Đơn hàng, Đơn hàng thúc đẩy:     Nhặt hạn phải thanh toán theo phiếu xuất hàng cuối cùng (Tức phiếu gần nhất với thời điểm lập quyết toán)
     * Hợp đồng, HĐ thúc đẩy, HĐ Dự án: - Nếu khi gửi duyệt hiệu lực không tích vào ô Cần lắp đặt >> Nhặt theo Phiếu xuất hàng cuối cùng
     *                                  - Nếu khi gửi duyệt hiệu lực có tích vào ô Cần lắp đặt >> Nhặt theo ngày Biên bản bàn giao nghiệm thu
     * HĐ dịch vụ:                      - Nhặt hạn phải thanh toán theo Phiếu xuất hàng hoặc Phiếu hạch toán dịch vụ (Phiếu nào sau cùng thì nhặt theo phiếu đó)
     * Hợp đồng nguyên tắc:
     *                                  Thanh toán khi giao hàng: Thanh toán trong vòng …. Ngày kể từ ngày giao hàng >> ở tab thanh toán sẽ phải nhập con số bao nhiêu ngày
     *                                  Thanh toán gối đầu: Đại lý thanh toán hết đơn trước hoặc …. Ngày kể từ ngày tân phát giao hàng (Tuỳ thuộc vào điều kiện nào đến trước ) >> Ở tab thanh toán cũng phải cài đặt
     *                                  Thanh toán ngay: Nhặt theo Phiếu xuất hàng
     *                                  Thanh toán theo tháng: Ví dụ ngày 15 hàng tháng sẽ phải thanh toán hết toàn bộ đơn hàng của tháng trước >> Ở tab thanh toán cũng phải nhập con số này
     *
     * @param $contract
     * @return HigherOrderBuilderProxy|mixed|null
     */
    public static function getPaymentDue($contract)
    {
        $contractable_type = get_class($contract);
        if ($contract->need_install) {
            $record = HandoverAcceptanceRecord::query()
                ->where([
                    'contractable_id' => $contract->id,
                    'contractable_type' => $contractable_type
                ])
                ->first();
            return $record ? $record->date : null;
        } else {
            $product_export = $contract->product_exports()->latest('approved_time')->first();

            if (!$product_export) {
                $borrow_sell = BorrowSell::query()
                    ->where([
                        'contractable_id' => $contract->id,
                        'contractable_type' => $contractable_type
                    ])
                    ->latest('updated_at')
                    ->first();

                if ($borrow_sell) {
                    return $borrow_sell->created_at;
                } else {
                    $service_accounting = ServiceAccounting::query()
                        ->where([
                            'contractable_id' => $contract->id,
                            'contractable_type' => $contractable_type
                        ])
                        ->latest('approved_at')
                        ->first();
                    return $service_accounting ? $service_accounting->approved_at : null;
                }
            }
            return $product_export->approved_time;
        }
    }

    /**
     * Ngày thanh toán cuối cùng: là ngày thanh toán hết nợ của hợp đồng để công nợ = 0,
     * tức là lấy ghi có cuối cùng theo 3 loại phiếu: phiếu thu, phiếu kế toán và phiếu báo có của khách hàng theo hợp đồng này
     * @param $contract
     * @return Carbon
     */
    public static function getLatestPaymentDate($contract): Carbon
    {
        // $adjust_odd_balance = floatval($contract->employee_create->info->company->adjust_odd_balance ?? 0);
        // if (floatval($contract->total_after_vat) && floatval($contract->total_after_vat) > $adjust_odd_balance) {
            return AccountDetailService::getLatestDateDebtDue(1311, $contract->id, WrServiceContract::class);
        // } else {
        //     $valid_date = $contract->approved_date;
        //     return new Carbon($valid_date);
        // }
    }

    /**
     * Số ngày thanh toán quá hạn: ngày thanh toán cuối cùng - ngày bàn giao nghiệm thu và chiếu theo quy chế thì bị quá hạn bao nhiêu ngày
     * @param $latest_payment_date
     * @param $payment_due
     * @return int
     */
    public static function getDaysOverdue($latest_payment_date, $payment_due)
    {
        if (!$payment_due || !$latest_payment_date) {
            return 0;
        }
        $diff = $payment_due->endOfDay()->diffInDays($latest_payment_date->endOfDay(), false);
        if ($diff == 0) {
            $diff = $latest_payment_date->format('d') - $payment_due->format('d');
        }
        return max($diff, 0);
    }

    /**
     * Số tiền tính lãi
     * @param $contractable_id
     * @param $payment_due
     * @param $latest_payment_date
     * @param int $actual_revenue
     * @return array|int
     */
    public static function getAmountCalculateInterest(
        $contractable_id,
        $payment_due,
        $latest_payment_date,
        int $actual_revenue = 0
    ) {
        if ($payment_due && $payment_due < $latest_payment_date) {
            $query1 = AccountDetail::query()
                ->with('invoiceable')
                ->where([
                    'contractable_id' => $contractable_id,
                    'contractable_type' => WrServiceContract::class,
                    'type' => 2,
                    'account_id' => 22
                ])

                ->whereIn('invoiceable_type', [BillIncome::class, BillIncomeReport::class, BillAdjustDept::class])

                ->whereDate('invoiceable_date_accounting', '<=', $payment_due->format('Y-m-d'));
            $sum_paid = $query1->sum('money_value_exchange');

            $total_debt = $actual_revenue - $sum_paid;

            $query = AccountDetail::query()
                ->with('invoiceable')
                ->where([
                    'contractable_id' => $contractable_id,
                    'contractable_type' => WrServiceContract::class,
                    'type' => 2,
                    'account_id' => 22
                ])
                ->whereIn('invoiceable_type', [BillIncome::class, BillIncomeReport::class, BillAdjustDept::class])

                ->whereDate('invoiceable_date_accounting', '>', $payment_due->format('Y-m-d'));
            $rows = $query->get();

            $dates = [];
            $total = 0;
            foreach ($rows as $row) {
                $total += $row->money_value_exchange;
                $date = $row->invoiceable_date_accounting->format('d/m/Y');
                if (!isset($dates[$date])) {
                    $dates[$date] = [
                        'date' => $row->invoiceable_date_accounting,
                        'value' => 0,
                        'diff_days' => $row->invoiceable_date_accounting->endOfDay()->diffInDays($payment_due->endOfDay())
                    ];
                }
                $dates[$date]['value'] += $row->money_value_exchange;
            }
            usort($dates, function ($a, $b) {
                return intval($a['diff_days']) - intval($b['diff_days']);
            });

            foreach ($dates as $k => $date) {
                if ($k == 0) {
                    $dates[$k]['debt_amount'] = $total_debt;
                } else {
                    $total_debt -= $dates[$k - 1]['value'];
                    $dates[$k]['debt_amount'] = $total_debt;
                    $dates[$k]['diff_days'] -= $dates[$k - 1]['diff_days'];
                }

            }
            return [$total, $dates];
        }
        return [0, []];
    }

    /**
     * @return array
     */
    public static function getPrice($product_repairs, $extend_products, $merchandises, $costs, $type_info): array
    {
        $repair_work = 0;
        $repair_service = 0;
        $repair_product = 0;
        foreach ($product_repairs as $product_repair) {
            $qty = $type_info == 'annex' ? $product_repair->engineering_work_qty : ($product_repair->engineering_work_qty - $product_repair->annex_qty);
            $repair_work += $qty * $product_repair->sell_engineering_work;

            foreach ($product_repair->services as $service) {
                $service_qty = $type_info == 'annex' ? $service->quantity : ($service->quantity - $service->annex_qty);
                $repair_service += $service_qty * $service->sell_price;
            }

            foreach ($product_repair->items as $item) {
                if ($type_info == 'annex') {
                    $product_qty = $item->quantity;
                } else if ($type_info == 'export') {
                    $product_qty = $item->quantity - $item->annex_qty;
                } else {
                    $product_qty = $item->exported_qty;
                }
                $repair_product += $product_qty * $item->sell_price;
            }
        }

        foreach ($extend_products as $extend_product) {
            foreach ($extend_product->services as $service) {
                $service_qty = $type_info == 'annex' ? $service->quantity : ($service->quantity - $service->annex_qty);
                $repair_work += $service_qty * $service->price;
                foreach ($service->products as $item) {
                    if ($type_info == 'annex') {
                        $product_qty = $item->qty;
                    } else if ($type_info == 'export') {
                        $product_qty = $item->qty - $item->annex_qty;
                    } else {
                        $product_qty = $item->exported_qty;
                    }
                    $repair_product += $product_qty * $item->price;
                }
            }

        }

        $merchandise_amount = 0;
        foreach ($merchandises as $merchandise) {
            if ($type_info == 'annex') {
                $qty = $merchandise->qty;
            } else if ($type_info == 'export') {
                $qty = $merchandise->qty - $merchandise->annex_qty;
            } else {
                $qty = $merchandise->exported_qty;
            }
            $merchandise_amount += $qty * $merchandise->price;
        }
        $other_cost = 0;
        $delivery_cost = 0;
        foreach ($costs as $cost) {
            if ($cost->cost_id != 5) {
                if ($type_info == 'annex') {
                    $other_cost += $cost->repair_price;
                } else {
                    $other_cost += $cost->repair_price - $cost->repair_price_annex;
                }
            } else {
                if ($type_info == 'annex') {
                    $delivery_cost += $cost->repair_price;
                } else {
                    $delivery_cost += $cost->repair_price - $cost->repair_price_annex;
                }
            }
        }

        return [
            'total' => $repair_work + $repair_service + $repair_product + $merchandise_amount + $other_cost + $delivery_cost,
            'repair' => [
                'total' => $repair_work + $repair_service + $repair_product,
                'work' => $repair_work,
                'service' => $repair_service,
                'product' => $repair_product,
            ],
            'product' => $merchandise_amount,
            'other_cost' => $other_cost,
            'delivery_cost' => $delivery_cost,
        ];
    }

    /**
     * @return array
     */
    public static function getExtra($product_repairs, $extend_products, $merchandises, $costs, $type_info): array
    {
        $repair_work = 0;
        $repair_service = 0;
        $repair_product = 0;
        foreach ($product_repairs as $product_repair) {

            foreach ($product_repair->services as $service) {
                $price_extra = $service->quantity != 0 ? ($service->price_extra / $service->quantity) : 0;
                $service_qty = $type_info == 'annex' ? $service->quantity : ($service->quantity - $service->annex_qty);
                $repair_service += $service_qty * $price_extra;
            }

            foreach ($product_repair->items as $item) {
                $price_extra = $item->quantity != 0 ? ($item->price_extra / $item->quantity) : 0;
                if ($type_info == 'annex') {
                    $product_qty = $item->quantity;
                } else if ($type_info == 'export') {
                    $product_qty = $item->quantity - $item->annex_qty;
                } else {
                    $product_qty = $item->exported_qty;
                }
                $repair_product += $product_qty * $price_extra;
            }
        }

        foreach ($extend_products as $extend_product) {
            foreach ($extend_product->services as $service) {
                $price_extra = $service->quantity != 0 ? ($service->price_extra / $service->quantity) : 0;
                $service_qty = $type_info == 'annex' ? $service->quantity : ($service->quantity - $service->annex_qty);
                $repair_work += $service_qty * $price_extra;
                foreach ($service->products as $item) {
                    $price_extra_item = $item->qty != 0 ? ($item->price_extra / $item->qty) : 0;
                    if ($type_info == 'annex') {
                        $product_qty = $item->qty;
                    } else if ($type_info == 'export') {
                        $product_qty = $item->qty - $item->annex_qty;
                    } else {
                        $product_qty = $item->exported_qty;
                    }
                    $repair_product += $product_qty * $price_extra_item;
                }
            }

        }

        $merchandise_amount = 0;
        foreach ($merchandises as $merchandise) {
            $price_extra = $merchandise->qty != 0 ? ($merchandise->price_extra / $merchandise->qty) : 0;
            if ($type_info == 'annex') {
                $qty = $merchandise->qty;
            } else if ($type_info == 'export') {
                $qty = $merchandise->qty - $merchandise->annex_qty;
            } else {
                $qty = $merchandise->exported_qty;
            }
            $merchandise_amount += $qty * $price_extra;
        }
        $other_cost = 0;
        $delivery_cost = 0;
        foreach ($costs as $cost) {
            if ($cost->cost_id != 5) {
                if ($type_info == 'annex') {
                    $other_cost += $cost->repair_price_extra;
                } else {
                    $rate = $cost->repair_price != 0 ? ($cost->repair_price_annex / $cost->repair_price) : 0;
                    $other_cost += $cost->repair_price_extra - ($cost->repair_price_extra * $rate);
                }
            } else {
                if ($type_info == 'annex') {
                    $delivery_cost += $cost->repair_price_extra;
                } else {
                    $rate = $cost->repair_price != 0 ? ($cost->repair_price_annex / $cost->repair_price) : 0;
                    $delivery_cost += $cost->repair_price_extra - ($rate * $cost->repair_price_extra);
                }
            }
        }
        return [
            'total' => $repair_work + $repair_service + $repair_product + $merchandise_amount + $other_cost + $delivery_cost,
            'repair' => [
                'total' => $repair_work + $repair_service + $repair_product,
                'work' => $repair_work,
                'service' => $repair_service,
                'product' => $repair_product,
            ],
            'product' => $merchandise_amount,
            'other_cost' => $other_cost,
            'delivery_cost' => $delivery_cost,
        ];
    }

    /**
     * @param $price
     * @param $extra
     * @return array
     */
    public static function getAfterExtra($price, $extra): array
    {
        return [
            'total' => $price['total'] + $extra['total'],
            'repair' => [
                'total' => $price['repair']['total'] + $extra['repair']['total'],
                'work' => $price['repair']['work'] + $extra['repair']['work'],
                'service' => $price['repair']['service'] + $extra['repair']['service'],
                'product' => $price['repair']['product'] + $extra['repair']['product'],
            ],
            'product' => $price['product'] + $extra['product'],
            'other_cost' => $price['other_cost'] + $extra['other_cost'],
            'delivery_cost' => $price['delivery_cost'] + $extra['delivery_cost'],
        ];
    }

    /**
     * @return array
     */
    public static function getDiscount($product_repairs, $extend_products, $costs, $type_info): array
    {
        $repair_work = 0;
        $repair_service = 0;
        $repair_product = 0;
        foreach ($product_repairs as $product_repair) {

            $work_qty = $type_info == 'annex' ? $product_repair->engineering_work_qty : ($product_repair->engineering_work_qty - $product_repair->annex_qty);
            $price_discount = $product_repair->price_after_extra - $product_repair->price_after_discount;
            $repair_work += $work_qty * $price_discount;
            foreach ($product_repair->services as $service) {

                $price_discount = $service->price_after_extra - $service->price_after_discount;
                $service_qty = $type_info == 'annex' ? $service->quantity : ($service->quantity - $service->annex_qty);
                $repair_service += $service_qty * $price_discount;
            }

            foreach ($product_repair->items as $item) {
                $price_discount = $item->price_after_extra - $item->price_after_discount;
                if ($type_info == 'annex') {
                    $product_qty = $item->quantity;
                } else if ($type_info == 'export') {
                    $product_qty = $item->quantity - $item->annex_qty;
                } else {
                    $product_qty = $item->exported_qty;
                }
                $repair_product += $product_qty * $price_discount;
            }
        }

        foreach ($extend_products as $extend_product) {
            foreach ($extend_product->services as $service) {

                $price_discount = $service->price_after_extra - $service->price_after_discount;
                $service_qty = $type_info == 'annex' ? $service->quantity : ($service->quantity - $service->annex_qty);
                $repair_work += $service_qty * $price_discount;
                foreach ($service->products as $item) {
                    $price_discount = $item->price_after_extra - $item->price_after_discount;
                    if ($type_info == 'annex') {
                        $product_qty = $item->qty;
                    } else if ($type_info == 'export') {
                        $product_qty = $item->qty - $item->annex_qty;
                    } else {
                        $product_qty = $item->exported_qty;
                    }
                    $repair_product += $product_qty * $price_discount;
                }
            }

        }


        $other_cost = 0;
        $delivery_cost = 0;
        foreach ($costs as $cost) {
            if ($cost->cost_id != 5) {
                if ($type_info == 'annex') {
                $other_cost += $cost->discount_value_repair;
                } else {
                    $rate = $cost->repair_price != 0 ? ($cost->repair_price_annex / $cost->repair_price) : 0;
                    $other_cost += $cost->discount_value_repair - ($rate * $cost->discount_value_repair);
                }
            } else {
                if ($type_info == 'annex') {
                    $delivery_cost += $cost->discount_value_repair;
                } else {
                    $rate = $cost->repair_price != 0 ? ($cost->repair_price_annex / $cost->repair_price) : 0;
                    $delivery_cost += $cost->discount_value_repair - ($cost->discount_value_repair * $rate);
                }
            }
        }


        return [
            'total' => $repair_work + $repair_service + $repair_product,
            'repair' => [
                'total' => $repair_work + $repair_service + $repair_product,
                'work' => $repair_work,
                'service' => $repair_service,
                'product' => $repair_product,
            ],
            'product' => 0,
            'other_cost' => $other_cost,
            'delivery_cost' => $delivery_cost,
        ];
    }

    /**
     * @return array
     */
    public static function getAfterDiscount ($extra_price, $discount) {
        return [
            'total' => $extra_price['repair']['total'] - $discount['repair']['total'] + $extra_price['product'] - $discount['product'] + $extra_price['other_cost'] + $extra_price['delivery_cost'],
            'repair' => [
                'total' => $extra_price['repair']['total'] - $discount['repair']['total'],
                'work' => $extra_price['repair']['work'] - $discount['repair']['work'],
                'service' => $extra_price['repair']['service'] - $discount['repair']['service'],
                'product' => $extra_price['repair']['product'] - $discount['repair']['product'],
            ],
            'product' => $extra_price['product'] - $discount['product'],
            'other_cost' => $extra_price['other_cost'],
            'delivery_cost' => $extra_price['delivery_cost'],
        ];
    }

    public static function getDiscountOnContract ($object, $discount) {
        $repair_maintain = $object['work_repair_discount'] + $object['service_repair_discount'] + $object['item_repair_discount']
        + $object['work_maintain_discount'] + $object['item_maintain_discount'];

        return [
            'total' => $repair_maintain + $object['merchandise_discount'] + $discount['other_cost'] + $discount['delivery_cost'],
            'repair' => $repair_maintain,
            'product' => $object['merchandise_discount'],
            'other_cost' => $discount['other_cost'],
            'delivery_cost' => $discount['delivery_cost'],
        ];
    }

    /**
     * @param $price
     * @param $extra
     * @param $discount
     * @return array
     */
    public static function getBeforeVat($after_discount ,$discount_on_contract): array
    {
        $total = ($after_discount['total'] - $discount_on_contract['total']);
        return [
            'total' => $total,
            'percent' => 0,
            'repair' => $after_discount['repair']['total'] - $discount_on_contract['repair'],
            'product' => $after_discount['product'] - $discount_on_contract['product'] ,
            'other_cost' => $after_discount['other_cost'] - $discount_on_contract['other_cost'],
            'delivery_cost' => $after_discount['delivery_cost'] - $discount_on_contract['delivery_cost'],
        ];
    }

    public static function getDiscountByPrice ($product_repairs, $extend_products, $type_info) {
        $repair_work = 0;
        $repair_service = 0;
        $repair_product = 0;
        foreach ($product_repairs as $product_repair) {

            $work_qty = $type_info == 'annex' ? $product_repair->engineering_work_qty : ($product_repair->engineering_work_qty - $product_repair->annex_qty);
            $repair_work += $work_qty * $product_repair->sell_engineering_work * $product_repair->sale_percent / 100;
            foreach ($product_repair->services as $service) {

                $service_qty = $type_info == 'annex' ? $service->quantity : ($service->quantity - $service->annex_qty);
                $repair_service += $service_qty * $service->sell_price * $service->sale_percent / 100;
            }

            foreach ($product_repair->items as $item) {
                if ($type_info == 'annex') {
                    $product_qty = $item->quantity;
                } else if ($type_info == 'export') {
                    $product_qty = $item->quantity - $item->annex_qty;
                } else {
                    $product_qty = $item->exported_qty;
                }
                $repair_product += $product_qty * $item->sell_price * $item->sale_percent / 100;
            }
        }

        foreach ($extend_products as $extend_product) {
            foreach ($extend_product->services as $service) {

                $service_qty = $type_info == 'annex' ? $service->quantity : ($service->quantity - $service->annex_qty);
                $repair_work += $service_qty * $service->price * $service->sale_percent / 100;
                foreach ($service->products as $item) {
                    if ($type_info == 'annex') {
                        $product_qty = $item->qty;
                    } else if ($type_info == 'export') {
                        $product_qty = $item->qty - $item->annex_qty;
                    } else {
                        $product_qty = $item->exported_qty;
                    }
                    $repair_product += $product_qty * $item->price * $item->sale_percent / 100;
                }
            }

        }


        return [
            'total' => $repair_work + $repair_service + $repair_product,
            'repair' => [
                'total' => $repair_work + $repair_service + $repair_product,
                'work' => $repair_work,
                'service' => $repair_service,
                'product' => $repair_product,
            ]
        ];
    }

    /**
     * @param $contract
     * @return array
     * giá công bố sau chiết khấu hàng TP
     */
    public static function getAfterDiscountPrice($price, $discount_by_price): array
    {
        $work = $price['repair']['work'] - $discount_by_price['repair']['work'];
        $repair_service = $price['repair']['service'] - $discount_by_price['repair']['service'];
        $repair_item = $price['repair']['product'] - $discount_by_price['repair']['product'];
        return [
            'total' => $work + $repair_service + $repair_item + $price['product'] + $price['delivery_cost'] + $price['other_cost'],
            'repair' => [
                'total' => $work + $repair_service + $repair_item,
                'work' => $work,
                'service' => $repair_service,
                'product' => $repair_item,
            ],
            'product' => $price['product'],
            'other_cost' => $price['other_cost'],
            'delivery_cost' => $price['delivery_cost'],
        ];
    }

    /**
     * @param $contract
     * @return array
     * Định mức đàm phán giá sau chiết khấu hàng TP
     */
    public static function getQuotaDiscount($product_repairs, $extend_products, $merchandises, $before_vat = [], $type_info): array
    {
        // công
        $work = 0;
        // vật tư sửa chữa
        $repair_item = 0;
        // dịch vụ sửa chữa
        $repair_service = 0;
        foreach ($product_repairs as $product_repair) {

            $work_qty = $type_info == 'annex' ? $product_repair->engineering_work_qty : ($product_repair->engineering_work_qty - $product_repair->annex_qty);
            $total_sell_engineering_work = $work_qty * $product_repair->sell_engineering_work;
            foreach ($product_repair->product_device_errors as $product) {
                $total_cost = $total_sell_engineering_work - ($product_repair->sale_percent / 100 * $total_sell_engineering_work);
                $work += $product->device_error->discount_rate * $total_cost / 100;
            }

            foreach ($product_repair->services as $product_service) {
                $service_qty = $type_info == 'annex' ? $product_service->quantity : ($product_service->quantity - $product_service->annex_qty);
                $total_sell_price = $service_qty * $product_service->sell_price;
                $repair_service += ($total_sell_price - ($total_sell_price * $product_service->sale_percent / 100)) * $product_service->sale_max_percent / 100;
            }

            foreach ($product_repair->items as $product_item) {
                if ($type_info == 'annex') {
                    $product_qty = $product_item->quantity;
                } else if ($type_info == 'export') {
                    $product_qty = $product_item->quantity - $product_item->annex_qty;
                } else {
                    $product_qty = $product_item->exported_qty;
                }
                $total_sell_price = $product_qty * $product_item->sell_price;
                $repair_item += ($total_sell_price - ($total_sell_price * $product_item->sale_percent / 100)) * $product_item->sale_max_percent / 100;
            }
        }


        foreach ($extend_products as $extend_product) {
            foreach ($extend_product->services as $service) {

                $service_qty = $type_info == 'annex' ? $service->quantity : ($service->quantity - $service->annex_qty);
                $work += (($service_qty * $service->price) - ( $service_qty * $service->price * $service->sale_percent / 100)) *  $service->sale_max_percent / 100;
                foreach ($service->products as $itemProduct) {
                    if ($type_info == 'annex') {
                        $product_qty = $itemProduct->qty;
                    } else if ($type_info == 'export') {
                        $product_qty = $itemProduct->qty - $itemProduct->annex_qty;
                    } else {
                        $product_qty = $itemProduct->exported_qty;
                    }
                    $repair_item +=( ($itemProduct->price * $product_qty) - ($itemProduct->price * $product_qty * ($itemProduct->sale_percent / 100)) ) * $itemProduct->sale_max_percent / 100;
                }
            }
        }


        $product = 0;
        foreach ($merchandises as $merchandise) {
            if ($type_info == 'annex') {
                $qty = $merchandise->qty;
            } else if ($type_info == 'export') {
                $qty = $merchandise->qty - $merchandise->annex_qty;
            } else {
                $qty = $merchandise->exported_qty;
            }
            $product += $qty * $merchandise->price * $merchandise->sale_max_percent / 100;;
        }

        return [
            'total' => $work + $repair_service + $repair_item + $product,
            'repair' => [
                'total' => $work + $repair_service + $repair_item,
                'work' => $work,
                'service' => $repair_service,
                'product' => $repair_item,
            ],
            'product' => $product,
            'other_cost' => 0,
            'delivery_cost' => $before_vat['delivery_cost'] ?? 0,
        ];
    }



    /**
     * @param $price
     * @param $discount_rate
     * @return array
     */
    public static function getNetPrice($after_discount_price, $quotaDiscount): array
    {
        $total = ($after_discount_price['repair']['work'] - $quotaDiscount['repair']['work']) +
            ($after_discount_price['repair']['service'] - $quotaDiscount['repair']['service']) +
            ($after_discount_price['repair']['product'] - $quotaDiscount['repair']['product']) +
            ($after_discount_price['product'] - $quotaDiscount['product']) + $after_discount_price['other_cost'] - $quotaDiscount['other_cost'];


        $total_repair = ($after_discount_price['repair']['work'] - $quotaDiscount['repair']['work']) +
            ($after_discount_price['repair']['service'] - $quotaDiscount['repair']['service']) +
            ($after_discount_price['repair']['product'] - $quotaDiscount['repair']['product']);
        return [
            'total' => $total,
            'percent' => 0,
            'repair' => [
                'total' => $total_repair,
                'work' => $after_discount_price['repair']['work'] - $quotaDiscount['repair']['work'],
                'service' => $after_discount_price['repair']['service'] - $quotaDiscount['repair']['service'],
                'product' => $after_discount_price['repair']['product'] - $quotaDiscount['repair']['product'],
            ],
            'product' => $after_discount_price['product'] - $quotaDiscount['product'],
            'other_cost' => $after_discount_price['other_cost'] - $quotaDiscount['other_cost'],
            'delivery_cost' => 0,
        ];
    }

    public static function getBaseCommissionSale ($product_repairs, $extend_products, $merchandises, $type_info) {
        $standard_amount = 0;
        foreach ($product_repairs as $product_repair) {
            $work_qty = $type_info == 'annex' ? $product_repair->engineering_work_qty : ($product_repair->engineering_work_qty - $product_repair->annex_qty);
            $standard_amount += $work_qty * $product_repair->standard_price;
            foreach ($product_repair->items as $product) {
                if ($type_info == 'annex') {
                    $product_qty = $product->quantity;
                } else if ($type_info == 'export') {
                    $product_qty = $product->quantity - $product->annex_qty;
                } else {
                    $product_qty = $product->exported_qty;
                }
                $standard_amount += $product_qty * $product->standard_price;
            }
            foreach ($product_repair->services as $service) {
                $service_qty = $type_info == 'annex' ? $service->quantity : ($service->quantity - $service->annex_qty);
                $standard_amount += $service_qty * $service->standard_price;
            }
        }
        foreach ($extend_products as $extend_product) {
            foreach ($extend_product->services as $service) {
                $service_qty = $type_info == 'annex' ? $service->quantity : ($service->quantity - $service->annex_qty);
                $standard_amount += $service_qty * $service->standard_price;
                foreach ($service->products as $product) {
                    if ($type_info == 'annex') {
                        $product_qty = $product->qty;
                    } else if ($type_info == 'export') {
                        $product_qty = $product->qty - $product->annex_qty;
                    } else {
                        $product_qty = $product->exported_qty;
                    }
                    $standard_amount += $product_qty * $product->standard_price;
                }
            }
        }

        foreach ($merchandises as $merchandise) {
            if ($type_info == 'annex') {
                $qty = $merchandise->qty;
            } else if ($type_info == 'export') {
                $qty = $merchandise->qty - $merchandise->annex_qty;
            } else {
                $qty = $merchandise->exported_qty;
            }
            $standard_amount += $qty * $merchandise->standard_price;
        }

        return $standard_amount;
    }

    public static function getCommissionsSale ($contract, $data, $net_price, $type_info) {
        if ($contract->created_at->format('Y-m-d') <= '2023-07-01') {
            if($data['remaining_quota'] >= 0 && ($data['remaining_quota'] - $data['contingency_expense']) >= 0) {
                $commission_sale = $net_price['repair']['total'] + $net_price['product'];
            } else {
                $commission_sale = $net_price['repair']['total'] + $net_price['product'] + $data['remaining_quota'] - $data['contingency_expense'];
            }
        } else {
            // tính doanh số tiêu chuẩn hàng hóa + vật tư + dịch vụ (Công sửa chữa, dịch vụ)
            $commission_sale = $data['base_commission_sale'] - $data['contingency_expense'] + ($data['remaining_quota'] < 0 ? $data['remaining_quota'] : 0);
        }
        return $commission_sale;
    }


    public static function getContractPerformanceBonus($data, $extra, $price, $support_data) {
        // Doanh số vượt trội - Doanh số vượt trội phần vận chuyển + Thưởng NVKD + Còn lại sau đàm phán theo ĐM
        $contract_performance_bonus_percent = auth()->user()->info->company->contract_performance_bonus_percent ?? 0;

        $condition_value = $extra['total'] - $extra['delivery_cost'] + $data['market_cost'];
        if ($data['remaining_quota'] > 0) {
            $condition_value += $data['remaining_quota'];
        }

        $before_vat = $condition_value;

        if ($support_data['business_expense'] != 0) {
            $total_repair_pro = $price['repair']['total'] + $price['product'];
            $percent = ($total_repair_pro) ? ($condition_value / ($total_repair_pro ) * 100) : 0;
            $a = $extra['total'] - $extra['delivery_cost'] + $data['market_cost'];
            if ($percent > $contract_performance_bonus_percent && $a != 0) {
                $before_vat = $contract_performance_bonus_percent * $total_repair_pro / 100;
            }
        }

        if ($support_data['contract_performance_bonus_before_vat'] == 0) {
            $before_vat = 0;
        }


        $personal_income_tax = $data['tndn_percent_config'] / 100 * $before_vat;

        return [
            'personal_income_tax' => $personal_income_tax,
            'before_vat' => $before_vat,
            'after_vat' => $before_vat - $personal_income_tax,
        ];
    }


    /**
     * @return mixed
     */
    public static function getTotalContractReceived($data, $before_vat, $extra) {
        $value = $before_vat['product'] + $before_vat['repair'] + $before_vat['other_cost'] - $extra['total'] - $data['market_cost'] - $data['contingency_expense'];

        $value1 = $before_vat['product'] + $before_vat['repair']
            + $before_vat['other_cost'] - ($data['contract_performance_bonus']['before_vat'] ?? 0) - $data['business_expense'] - $data['contingency_expense'];

        return $data['remaining_quota'] <= 0 ? $value : $value1;
    }

    /**
     * @return float|int
     */
    public static function getCostPrice($product_repairs, $extend_products, $merchandises, $costs, $type_info) {
        $sum = 0;
        foreach($product_repairs as $product_repair) {

            foreach ($product_repair->items as $item) {
                if ($type_info == 'annex') {
                    $product_qty = $item->quantity;
                } else if ($type_info == 'export') {
                    $product_qty = min($item->exported_qty + $item->returned_qty, $item->quantity);
                } else {
                    $product_qty = $item->exported_qty;
                }
                $sum += $item->lastest_export_price * $product_qty;
            }
        }
        foreach ($extend_products as $extend_product) {
            foreach ($extend_product->services as $service) {

                foreach ($service->products as $itemProduct) {
                    if ($type_info == 'annex') {
                        $product_qty = $itemProduct->qty;
                    } else if ($type_info == 'export') {
                        $product_qty = min($itemProduct->exported_qty + $itemProduct->returned_qty, $itemProduct->qty);
                    } else {
                        $product_qty = $itemProduct->exported_qty;
                    }
                    $sum += $itemProduct->lastest_export_price * $product_qty;
                }
            }
        }

        foreach($merchandises as $merchandise) {
            if ($type_info == 'annex') {
                $qty = $merchandise->qty;
            } else if ($type_info == 'export') {
                $qty = min($merchandise->exported_qty + $merchandise->returned_qty, $merchandise->qty);
            } else {
                $qty = $merchandise->exported_qty;
            }
            $sum += $merchandise->lastest_export_price * $qty;
        }

        foreach ($costs as $cost) {
            $sum += $cost->repair_price / 100;
        }

        return $sum;
    }



    /**
     * @param $contract
     * @param $support_accounting
     * @param $days_overdue
     * @param string $type_info
     * @param bool $calculate_interest
     * @param null $receive_percent

     *
     */
    public static function getSettlementInfo(
        $contract,
        $support_accounting,
        $days_overdue,
        string $type_info = 'support',
        bool $calculate_interest = false,
        $receive_percent = null,
        $support_data = []
    ) {
        list($product_repairs, $extend_products, $merchandises, $costs, $data) = self::getProductsAndCosts($contract, $type_info);
        // mục 1
        $price = self::getPrice($product_repairs, $extend_products, $merchandises, $costs, $type_info);
        // mục 2
        $extra = self::getExtra($product_repairs, $extend_products, $merchandises, $costs, $type_info);
        // mục 3
        $after_extra = self::getAfterExtra($price, $extra);
        // mục 4
        $discount = self::getDiscount($product_repairs, $extend_products, $costs, $type_info);
        // mục 5
        $after_discount = self::getAfterDiscount($after_extra, $discount);
        // mục 6
        $discount_on_contract = self::getDiscountOnContract($data, $discount);
        // mục 7
        $before_vat = self::getBeforeVat($after_discount ,$discount_on_contract);
        // mục 10.1 chiết khấu hàng tân phát theo giá công bố
        $discount_by_price = self::getDiscountByPrice($product_repairs, $extend_products, $type_info);
        // mục 10.2
        $after_discount_price = self::getAfterDiscountPrice($price, $discount_by_price);
        // mục 10.3
        $quotaDiscount = self::getQuotaDiscount($product_repairs, $extend_products, $merchandises, $before_vat, $type_info);
        // mục 11
        $net_price = self::getNetPrice($after_discount_price, $quotaDiscount);

        $data['total_vat'] = $data['vat_cost'];
        // $cost_for_market_cost = $before_vat['repair'] + $before_vat['product'];
        // $data['cost_for_market_cost'] = $cost_for_market_cost;
        // $data['market_cost_percent'] = $support_accounting->market_cost_percent;

        // $data['market_cost'] = $support_accounting->market_cost / ($support_accounting->before_vat_repair + $support_accounting->before_vat_product) * $cost_for_market_cost;

        // tính định mức còn lại (mục 13)
        $data['remaining_quota'] = $quotaDiscount['total'] - $discount_on_contract['total'] -  ($data['market_cost'] ?? 0);
        $data['discount_rate_before_vat_percent'] = $net_price['total'] ? (round($data['remaining_quota'] / $net_price['total'] * 100)) : 0;
        $data['remaining_quota_percent'] = $net_price['total'] ? (round($data['remaining_quota'] / $net_price['total'] * 100)) : 0;

        // mục 16 chi phí dự phòng
        $data['contingency_expense_percent'] = $support_accounting->contingency_expense_percent;
        // $data['contingency_expense'] = $data['contingency_expense_percent'] / 100 * ($before_vat['repair'] + $before_vat['product']);

        $data['base_commission_sale'] = self::getBaseCommissionSale($product_repairs, $extend_products, $merchandises, $type_info);
        $data['commission_sale'] = self::getCommissionsSale($contract, $data, $net_price, $type_info);

        $data['tndn_percent_config'] = $support_accounting->tndn_percent_config;
        // tính thưởng thực hiện hợp đồng
        $contract_performance_bonus = self::getContractPerformanceBonus($data, $extra, $price, $support_accounting);

        $data['price_type'] = 1;
        $data['business_expense'] = $extra['total'] - $extra['delivery_cost'] + $data['market_cost'] - $contract_performance_bonus['before_vat'];
        if($data['remaining_quota'] > 0){
            $data['business_expense'] += $data['remaining_quota'];
        }
        if ($support_accounting['business_expense'] == 0) {
            $contract_performance_bonus['before_vat'] += $data['business_expense'];
            $data['business_expense'] = 0;
            $personal_income_tax = $data['tndn_percent_config'] / 100 * $contract_performance_bonus['before_vat'];
            $contract_performance_bonus['personal_income_tax'] = $personal_income_tax;
            $contract_performance_bonus['after_vat'] = $contract_performance_bonus['before_vat'] - $personal_income_tax;
        }
        $data['contract_performance_bonus'] = $contract_performance_bonus;

        $data['total_contract_received'] = self::getTotalContractReceived($data, $before_vat, $extra);
        // tính lại các thông số của phòng ban
        $data['department_main'] = self::reCalculateDepartment($support_accounting->department_main, $support_accounting->department_approved,
        $data['commission_sale'], round(max($data['contract_performance_bonus']['after_vat'], 0)), $days_overdue,
        $calculate_interest, $receive_percent);

        $data['receive_percent'] = $data['department_main']["receive_percent"];

        // II
        $data['cost_price'] = self::getCostPrice($product_repairs, $extend_products, $merchandises, $costs, $type_info);

        $data['cost_price_vat'] = $data['cost_price'] * $contract->vat_percent / 100;
        $data['cost_price_after_vat'] = $data['cost_price'] + $data['cost_price_vat'];
        $data['employee_commission'] = $data['department_main']['commission_get'];
        $data['total_contract_execution_costs'] = $data['employee_commission'];
        $data['gross_profit'] = $before_vat['product'] + $before_vat['repair'] + $before_vat['other_cost']
                - $data['cost_price'] - $data['total_contract_execution_costs'] - $data['contract_performance_bonus']['before_vat']
                - $data['business_expense'] - $data['contingency_expense'];
        // Thuế TNCN tạm tính dự kiến
        $data['contract_tndn'] = round($data['gross_profit'] * $data['tndn_percent_config'] / 100);
        // Lãi sau thuế XĐKQKD
        $data['gross_profit_final'] = round($data['gross_profit'] - $data['contract_tndn']);
        // Hiệu quả thực hiện hợp đồng
        $data['effective_performance_of_contract'] = $net_price['total'] ? ($data['gross_profit_final'] / $net_price['total'] * 100) : 0;

        $data = collect([
            'price' => $price,
            'extra' => $extra,
            'after_extra' => $after_extra,
            'discount' => $discount,
            'discount_by_price' => $discount_by_price,
            'after_discount' => $after_discount,
            'after_discount_price' => $after_discount_price,
            'quota_discount' => $quotaDiscount,
            'discount_on_contract' => $discount_on_contract,
            'before_vat' => $before_vat,
            'net_price' => $net_price,
        ])->merge($data);

        $serialize = [
            'price',
            'extra',
            'after_extra',
            'discount',
            'discount_by_price',
            'after_discount',
            'after_discount_price',
            'quota_discount',
            'discount_on_contract',
            'before_vat',
            'net_price'
        ];
        foreach ($serialize as $str) {
            foreach ($data[$str] as $key => $value) {
                if (!is_array($value)) {
                    $_key = $str . '_' . $key;
                    $data[$_key] = $value;
                } else {
                    foreach ($value as $key_2 => $item) {
                        $_key = $str . '_' . $key . '_' . $key_2;
                        $data[$_key] = $item;
                    }
                }

            }
            unset($data[$str]);
        }
        $data['contract_performance_bonus_before_vat'] = $data['contract_performance_bonus']['before_vat'];
        $data['personal_income_tax'] = $data['contract_performance_bonus']['personal_income_tax'];
        $data['contract_performance_bonus_after_vat'] = $data['contract_performance_bonus']['after_vat'];
        unset($data['contract_performance_bonus']);
        return $data->toArray();
    }

    public static function getSettlementAdditionAnnex(&$result, $contract, $calculate_interest, &$settlement_tabs = [])
    {
        $data_additions = [];
        foreach ($contract->addition_annexes as $addition_annex) {
            $data_additions = $addition_annex->toArray();
            $data_additions['contract_code'] = $addition_annex->code;
            $support_accounting = WrSupportAccounting::query()->where('contractable_id', $addition_annex->id)
            ->where('contractable_type', WrServiceContract::class)
            ->with([
                'department_main.employees',
            ])->first();
            $support_accounting_ = clone $support_accounting;
            $data_additions['support_accounting'] = self::getSupportAccountingInfo($support_accounting->toArray());
            $data_additions['annex_info'] = self::getSettlementInfo($addition_annex, $support_accounting_,
                $result['days_overdue'], 'annex', $calculate_interest, null);
            $result['receive_percent'] = $data_additions['annex_info']['receive_percent'];
            $data_additions['export_info'] = self::getSettlementInfo($addition_annex, $support_accounting_,
                $result['days_overdue'], 'export', $calculate_interest, $result['receive_percent']);
            $data_additions['settlement_info'] = self::getSettlementInfo($addition_annex, $support_accounting_,
                $result['days_overdue'], 'settlement', $calculate_interest, $result['receive_percent']);
            $data_additions['diff_info'] = self::getDiffInfo($data_additions['export_info'], $data_additions['support_accounting'],
                $data_additions['annex_info']);
            array_push($settlement_tabs, $data_additions);
            self::mergeSettlementInfo($result, $data_additions);
        }
    }

    public static function mergeSettlementInfo (&$result, $data_additions, $arr_key = ['support_accounting', 'annex_info', 'export_info', 'settlement_info']) {
        $except_keys = [
            'receive_percent',
            'department_main',
            'department_support',
            'objectable_id',
            'department_id',
            'is_main',
            'contractable_id',
            'regulation_id',
            'actual_effective_performance_of_contract',
            'minimum_effective_performance_of_contract',
            'discount_rate_before_vat_percent',
            'discount_tndn_percent',
            'tndn_percent',
            'contract_execution_costs',
            'id'
        ];


        foreach ($arr_key as $key) {
            $additions = $data_additions[$key];
            $item_result = $result[$key];
            foreach ($additions as $key2 => $value) {
                if (is_numeric($value) && !in_array($key2, $except_keys) && strpos($key2, 'percent') === false) {
                    $item_result[$key2] = round($value) + round($item_result[$key2]);
                }
            }

            $department_main = $item_result['department_main'] ?? [];
            $employee_main = $item_result['department_main']['employees'] ?? [];
            $dm = $additions['department_main'] ?? [];
            foreach ($department_main as $k => $val) {
                if (is_numeric($val) && strpos($k, 'percent') === false && !in_array($k, $except_keys)) {
                    $department_main[$k] += $dm[$k];
                }
            }

            $em = $additions['department_main']['employees'] ?? [];
            foreach ($employee_main as $k => $employee) {
                $index = array_find_index($em, function ($val) use ($employee) {
                    return $val['employee_id'] == $employee['employee_id'];
                });
                foreach ($employee as $ke => $val) {
                    if ($ke == 'commission_sale') {
                        $employee_main[$k][$ke] += $em[$index][$ke];
                    }
                }
            }


            $department_main['commission_get_percent'] = $department_main['month_percent'] + $department_main['after_commission_percent'];
            $department_main['commission_get'] = $department_main['month_amount'] + ($department_main['after_commission_amount'] ?? $department_main['after_settlement_amount']);
            $department_main['total_commission_get_diff'] = $department_main['diff'] + $department_main['commission_get'];
            $item_result['department_main'] = $department_main;
            $item_result['department_main']['employees'] = $employee_main;

            $result[$key] = $item_result;
        }
    }

    /**
     * @param $settlement_contract
     * @return mixed
     */
    public static function getDataForShow($settlement_contract)
    {
        $support_accounting = $settlement_contract->contractable
            ->support_accounting()
            ->with([
                'department_main.employees'
            ])->first();
        $details = WrSettlementContractDetail::query()
            ->with([
                'department_main.employees'
            ])
            ->where('settlement_contract_id', $settlement_contract->id)
            ->get();


        foreach ($details as $detail) {
            if ($detail->type == 1) {
                $settlement_contract->export_info = $detail->toArray();
            } elseif ($detail->type == 2) {
                $settlement_contract->settlement_info = $detail->toArray();
            } else {
                $settlement_contract->annex_info = $detail->toArray();
            }
        }

        list($amount_calculate_interest, $dates) = self::getAmountCalculateInterest($settlement_contract->contractable_id,
            $settlement_contract->payment_due_date,
            $settlement_contract->latest_payment_date,
            $settlement_contract->actual_amount);

        $data = $settlement_contract->toArray();
        $data['days_calculate_interest'] = $dates;

        $data["support_accounting"] = WrSettlementContractService::getSupportAccountingInfo($support_accounting->toArray());
        foreach ($settlement_contract->contractable->addition_annexes as $addition_annex) {
            $support_accounting = $addition_annex->support_accounting()
            ->with([
                'department_main.employees',
            ])->first();
            $data_additions['support_accounting'] = self::getSupportAccountingInfo($support_accounting->toArray());
            self::mergeSettlementInfo($data, $data_additions, ['support_accounting']);
        }

        $data['diff_info'] = WrSettlementContractService::getDiffInfo($data['export_info'], $data['support_accounting'], $data['annex_info']);

        $data["receive_percent"] = $settlement_contract['settlement_info']['department_main']['receive_percent'];
        if (!$settlement_contract->employee_name) {
            $data['employee_name'] = $settlement_contract->contractable->employee_create->info->fullname;
        }
        if (!$settlement_contract->department_name) {
            $data['department_name'] = $settlement_contract->contractable->employee_create->info->department->name ?? '';
        }
        $settlement_tabs = [];
        $settlement_childs = SettlementContractTab::query()->where('settlement_id', $settlement_contract->id)->get();
        foreach ($settlement_childs as $tab) {
            $data_tab = self::getDataForShowChild($tab);
            array_push($settlement_tabs, $data_tab);
        }
        $data['settlement_tabs'] = $settlement_tabs;
        return $data;
    }

    /**
     * @param $settlement_contract
     * @return mixed
     */
    public static function getDataForShowChild($settlement_tab)
    {
        $support_accounting = WrSupportAccounting::query()->where('contractable_id', $settlement_tab->contractable_id)
            ->with([
                'department_main.employees'
            ])->first();
        $details = WrSettlementContractDetail::query()
            ->with([
                'department_main.employees'
            ])
            ->where('settlement_tab_id', $settlement_tab->id)
            ->get();
        foreach ($details as $detail) {
            if ($detail->type == 1) {
                $settlement_tab->export_info = $detail->toArray();
            } elseif ($detail->type == 2) {
                $settlement_tab->settlement_info = $detail->toArray();
            } else {
                $settlement_tab->annex_info = $detail->toArray();
            }
        }

        $data = $settlement_tab->toArray();
        $data["support_accounting"] = $support_accounting->toArray();
        $data['diff_info'] = WrSettlementContractService::getDiffInfo($data['export_info'], $data['support_accounting'], $data['annex_info']);


        return $data;
    }

    /**
     * @param $detail
     * @return mixed
     */
    private static function prepareDataDetail($detail)
    {
        $detail->after_extra_total = $detail->price_total + $detail->extra_total;
        $detail->after_extra_product = $detail->price_product + $detail->extra_product;
        $detail->after_extra_repair_service = $detail->price_repair_service + $detail->extra_repair_service;
        $detail->after_extra_other_cost = $detail->price_other_cost + $detail->extra_other_cost;
        $detail->after_extra_delivery_cost = $detail->price_delivery_cost + $detail->extra_delivery_cost;
        $detail->total_contract_execution_costs_and_cost_price = $detail->cost_price + $detail->total_contract_execution_costs;
        $detail->adjust_price_extra = $detail->extra_total;
        $detail->adjust_price_vat_extra_cost = $detail->extra_total;
        $detail->bonus_contract_after_vat = $detail->bonus_contract_before_vat - $detail->tndn_vat;
        return $detail;
    }

    /**
     * @param $department
     * @param $department_approved
     * @param $sale_commission
     * @param $diff
     * @param $days_overdue
     * @param $calculate_interest
     * @param $receive_percent
     * @return array
     */
    public static function reCalculateDepartment(
        $department,
        $department_approved,
        $sale_commission,
        $diff,
        $days_overdue,
        $calculate_interest,
        $receive_percent = null
    ): array {
        $regulation = $department->regulation ?? [];
        $regulation['month_percent'] = $department_approved->month_percent;
        $regulation['after_commission_percent'] = $department_approved->after_commission_percent;
        $regulation['employee_percent'] = $department_approved->month_employee_percent;
        $regulation['part_percent'] = $department_approved->month_part_lead_percent;
        $regulation['department_percent'] = $department_approved->month_department_lead_percent;
        $created_at = $department_approved->created_at->format('Y-m-d');
        if($created_at <= '2023-05-07' && $department_approved->month_employee_percent == $department_approved->month_part_lead_percent
            && $department_approved->month_part_lead_percent == $department_approved->month_department_lead_percent
            && $department_approved->month_department_lead_percent == 0) {
            $regulation['employee_percent'] = $department->month_employee_percent;
            $regulation['part_percent'] = $department->month_part_lead_percent;
            $regulation['department_percent'] = $department->month_department_lead_percent;
        }

        if (!$receive_percent) {
            $receive_percent = self::getReceivePercent($regulation, $days_overdue, $calculate_interest);
        }
        $department->month_amount = round($department->month_percent * $department->commission_sale / 100);
        $department->after_commission_amount = round($department->after_commission_percent * $department->commission_sale / 100);

        $commission_sale = $sale_commission * $department->commission_sale_percent / 100;
        $month_amount = round($regulation['month_percent'] * $commission_sale / 100);
        $after_commission_amount = round($regulation['after_commission_percent'] * $commission_sale / 100);
        $employee_percent = $regulation['employee_percent'];
        $part_percent = $regulation['part_percent'];
        $department_percent = $regulation['department_percent'];

        $diff_employee_percent = $department_approved->diff_employee_percent;
        $diff_part_lead_percent = $department_approved->diff_part_lead_percent;
        $diff_department_lead_percent = $department_approved->diff_department_lead_percent;
        $data = [
            'contractable_id' => $department->contractable_id,
            'contractable_type' => $department->contractable_type,
            'objectable_id' => $department->objectable_id,
            'objectable_type' => $department->objectable_type,
            'objectable_name' => $department->objectable_name,
            "department_id" => $department->department_id,
            'is_main' => $department->is_main,
            'receive_percent' => $receive_percent,
            'commission_sale_percent' => $department->commission_sale_percent,
            'commission_sale' => $commission_sale,
            'commission_get_percent' => $department->commission_get_percent,
            'commission_get' => $month_amount + $after_commission_amount,
            'month_percent' => $regulation['month_percent'],
            'month_amount' => $month_amount,
            'after_commission_percent' => $regulation['after_commission_percent'],
            'after_commission_amount' => $after_commission_amount,

            'month_employee_percent' => $employee_percent,
            'month_employee_amount' => round($employee_percent * $month_amount / 100),
            'month_part_lead_percent' => $part_percent,
            'month_part_lead_amount' => round($part_percent * $month_amount / 100),
            'month_department_lead_percent' => $department_percent,
            'month_department_lead_amount' => round($department_percent * $month_amount / 100),

            'after_settlement_employee_percent' => $employee_percent,
            'after_settlement_employee_amount' => $employee_percent * $after_commission_amount / 100,
            'after_settlement_part_lead_percent' => $part_percent,
            'after_settlement_part_lead_amount' => $part_percent * $after_commission_amount / 100,
            'after_settlement_department_lead_percent' => $department_percent,
            'after_settlement_department_lead_amount' => $department_percent * $after_commission_amount / 100,
            "total_commission_get_diff" => $month_amount + $after_commission_amount + $diff,
            "diff" => $diff,
            "diff_employee_percent" => $diff_employee_percent,
            "diff_part_lead_percent" => $diff_part_lead_percent,
            "diff_department_lead_percent" => $diff_department_lead_percent,
            "diff_employee_amount" => round($diff_employee_percent * $diff / 100),
            "diff_part_lead_amount" => round($diff_part_lead_percent * $diff / 100),
            "diff_department_lead_amount" => round($diff_department_lead_percent * $diff / 100),

            'risk_fund_percent' => $department->risk_fund_percent,
            'risk_fund_amount' => $department->risk_fund_percent * $commission_sale / 100,
            'regulation_id' => $department->regulation_id
        ];
        foreach ($department->employees as $employee) {
            $employee->commission_sale = $commission_sale * $employee->commission_sale_percent / 100;
        }
        $data['employees'] = $department->employees->toArray();
        return $data;
    }

    /**
     * @param $regulation
     * @param $diff_days
     * @param $calculate_interest
     * @return int
     */
    public static function getReceivePercent($regulation, $diff_days, $calculate_interest): int
    {
        $prev_receive_percent = 100;
        $receive_percent = 100;
        if ($regulation && isset($regulation['conditions_commissions'])) {
            $conditions_commissions = json_decode($regulation['conditions_commissions']);
            usort($conditions_commissions, function ($a, $b) {
                return intval($a->from_day) - intval($b->from_day);
            });
            foreach ($conditions_commissions as $key => $commission) {
                if ($diff_days >= intval($commission->from_day)) {
                    $receive_percent = $commission->receive_percent;
                    if ($key > 0) {
                        $prev_receive_percent = $conditions_commissions[$key - 1]->receive_percent;
                    }
                }
            }
        }

        return $calculate_interest ? $prev_receive_percent : $receive_percent;
    }

    /**
     * @param $contract
     * @param $type_info
     * @return array
     */
    public static function getProductsAndCosts($contract, $type_info): array
    {
        $product_repairs = collect([]);
        $extend_products = collect([]);
        $merchandises = collect([]);
        $costs = collect([]);
        $object = collect([]);
        $array = [
            'work_repair_discount',
            'service_repair_discount',
            'item_repair_discount',
            'work_maintain_discount',
            'item_maintain_discount',
            'merchandise_discount',
            'vat_cost',
            'total_after_vat',
            'market_cost',
            'contingency_expense'
        ];
        foreach ($array as $item) {
            $object[$item] = 0;
        }
        // $addition_annexes = $contract->addition_annexes;
        if ($type_info == 'annex') {
            self::mergeData($contract->annexes->where('status', 3), $product_repairs, $extend_products, $merchandises, $costs, $object, $type_info, $contract->support_accounting);
            // foreach ($addition_annexes as $addition_annex) {
            //     self::mergeData($addition_annex->annexes, $product_repairs, $extend_products, $merchandises, $costs, $object, $type_info, $addition_annex->support_accounting);
            // }
        } else {
            self::mergeData([$contract], $product_repairs, $extend_products, $merchandises, $costs, $object, $type_info);
            // self::mergeData($addition_annexes, $product_repairs, $extend_products, $merchandises, $costs, $object, $type_info);

            foreach ($contract->annexes->where('status', 3) as $decrease_annexes) {
                self::decreaseData($decrease_annexes, $object, $contract->support_accounting);
            }
            // foreach ($addition_annexes as $addition_annex) {
            //     foreach ($addition_annex->annexes as $decrease_annexes) {
            //         self::decreaseData($decrease_annexes, $object, $addition_annex->support_accounting);
            //     }
            // }
            if ($type_info == 'settlement') {
                self::discountReturn($contract, $object);
                // foreach ($addition_annexes as $addition_annex) {
                //     self::discountReturn($addition_annex, $object);
                // }

            }

        }
        return [$product_repairs, $extend_products, $merchandises, $costs, $object];
    }

    public static function getContingencyExpense($contracts, $support_accounting, &$object) {
        foreach ($contracts as $contract) {
            $contingency_expense = $support_accounting->contingency_expense_percent / 100 * ($contract->repair_maintain['repair']['amount_after_discount'] + $contract->repair_maintain['maintain']['amount_after_discount'] + $contract->sum_merchandise['amount_after_discount']);
            $object['contingency_expense'] += $contingency_expense ?? 0;
        }
    }

    /**
     * @param $contracts
     * @param $product_repairs
     * @param $extend_products
     * @param $merchandises
     * @param $costs
     * @return void
     */
    public static function mergeData($contracts, &$product_repairs, &$extend_products, &$merchandises, &$costs, &$object, $type_info, $support_accounting = null)
    {
        foreach ($contracts as $contract) {
            $product_repairs = $product_repairs->merge($contract->product_repairs);
            $extend_products = $extend_products->merge($contract->extend_products);
            $merchandises = $merchandises->merge($contract->merchandises);
            $costs = $costs->merge($contract->costs);
            if (!$support_accounting) $support_accounting = $contract->support_accounting;
            $array = [
                'work_repair_discount',
                'service_repair_discount',
                'item_repair_discount',
                'work_maintain_discount',
                'item_maintain_discount',
                'merchandise_discount',
                'vat_cost',
                'total_after_vat',
                'market_cost'
            ];
            foreach ($array as $item) {
                $object[$item] = ($object[$item] ?? 0) + ($contract[$item] ?? 0);
            }

            // tính chi phí dự phòng
            // $object['contingency_expense'] = ($object['contingency_expense'] ?? 0) + $support_accounting->contingency_expense;

            foreach ($contracts as $contract) {
                $contingency_expense = $support_accounting->contingency_expense_percent / 100 * ($contract->repair_maintain['repair']['amount_after_discount'] + $contract->repair_maintain['maintain']['amount_after_discount'] + $contract->sum_merchandise['amount_after_discount']);
                $object['contingency_expense'] += $contingency_expense ?? 0;
            }


        }
    }

    public static function decreaseData ($contract, &$object, $support_accounting) {
        $array = [
            'work_repair_discount',
            'service_repair_discount',
            'item_repair_discount',
            'work_maintain_discount',
            'item_maintain_discount',
            'merchandise_discount',
            'vat_cost',
            'total_after_vat',
            'market_cost'
        ];
        foreach ($array as $item) {
            $object[$item] = ($object[$item] ?? 0) - ($contract[$item] ?? 0);
        }
        $contingency_expense = $support_accounting->contingency_expense_percent / 100 * ($contract->repair_maintain['repair']['amount_after_discount'] + $contract->repair_maintain['maintain']['amount_after_discount'] + $contract->sum_merchandise['amount_after_discount']);
        $object['contingency_expense'] -= $contingency_expense ?? 0;
    }

    public static function discountReturn ($contract, &$object) {
        $item_repair = 0;
        $total_amount_return = 0;
        foreach ($contract->product_repairs as $product_repair) {
            foreach ($product_repair->items as $product_item) {
                $product_qty = min($product_item->quantity - $product_item->annex_qty, $product_item->returned_qty);
                $item_repair += $product_qty * ($product_item->price_after_discount - $product_item->allocated_price);
                $total_amount_return += $product_qty * $product_item->allocated_price;
            }
        }
        $object['item_repair_discount'] -= $item_repair;

        $item_maintain = 0;
        foreach ($contract->extend_products as $extend) {
            foreach ($extend->services as $service) {
                foreach ($service->products as $product) {
                    $qty = min($product->qty - $product->annex_qty, $product->returned_qty);
                    $item_maintain += $qty * ($product->price_after_discount - $product->allocated_price);
                    $total_amount_return += $qty * $product->allocated_price;
                }
            }
        }
        $object['item_maintain_discount'] -= $item_maintain;

        $merchandise_amount = 0;
        foreach ($contract->merchandises as $merchandise) {
            $qty = min($merchandise->qty - $merchandise->annex_qty, $merchandise->returned_qty);
            $merchandise_amount += $qty * ($merchandise->price_after_extra - $merchandise->allocated_price);
            $total_amount_return += $qty * $merchandise->allocated_price;
        }
        $object['merchandise_discount'] -= $merchandise_amount;

        $support_accounting = $contract->support_accounting;

        $market_cost_percent = 0;
        if($support_accounting->before_vat_repair != 0 || $support_accounting->before_vat_product != 0) {
            $market_cost_percent = $support_accounting->market_cost / ($support_accounting->before_vat_repair + $support_accounting->before_vat_product);
        }

        $object['market_cost'] -= $market_cost_percent * $total_amount_return;

        $object['contingency_expense'] -= $support_accounting->contingency_expense_percent / 100 * $total_amount_return;
    }

    /**
     * @param $contract
     * @param $support_accounting
     * @return mixed
     */
    public static function getSupportAccountingInfo($support_accounting)
    {
        $result = $support_accounting;

        $department_main = $result['department_main'];
        $employee_main = $support_accounting['department_main']['employees'] ?? [];
        if (isset ($result['contract_execution_costs'])) {
            $contract_execution_costs = json_decode($result['contract_execution_costs'], true);
            $result = array_merge($result, $contract_execution_costs);
        }


        $department_main['commission_get_percent'] = $department_main['month_percent'] + $department_main['after_commission_percent'];
        $department_main['commission_get'] = $department_main['month_amount'] + ($department_main['after_commission_amount'] ?? $department_main['after_settlement_amount']);
        $department_main['total_commission_get_diff'] = $department_main['diff'] + $department_main['commission_get'];
        $result['department_main'] = $department_main;
        $result['department_main']['employees'] = $employee_main;
        return $result;
    }

    /**
     * @param $export
     * @param $support_accounti
     * @param $annex
     * @return array
     */
    public static function getDiffInfo($export, $support_accounting, $annex): array
    {
        $diff = [];
        foreach ($support_accounting as $key => $value) {
            if ($key == 'department_main') {
                foreach ($value as $k => $val) {
                    if (is_numeric($val) && isset($export['department_main'][$k])) {
                        $diff['department_main'][$k] = $export['department_main'][$k] - $val + $annex['department_main'][$k];
                    }
                }
            }  elseif (is_numeric($value) && isset($export[$key])) {
                $diff[$key] = $export[$key] - $value + $annex[$key];
            }
        }
        return $diff;
    }
}
