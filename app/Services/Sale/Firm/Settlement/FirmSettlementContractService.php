<?php

namespace App\Services\Sale\Firm\Settlement;


use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\DeclareDebtBeginning;
use App\Model\Common\Department;
use App\Model\Customers\HandoverAcceptanceRecord;
use App\Model\IncomeExpenditure\BillAdjustDept;
use App\Model\IncomeExpenditure\BillIncome;
use App\Model\IncomeExpenditure\BillIncomeReport;
use App\Model\IncomeExpenditure\BillPayment;
use App\Model\IncomeExpenditure\BillPaymentAuthorization;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Settlement\FirmSettlementContractDetail;
use App\Model\Sale\Firm\SupportAccounting\FirmSupportAccounting;
use App\Model\Sale\LiquidationRecord;
use App\Model\Sale\ServiceAccounting;
use App\Model\Sale\ServiceAccountingRequest;
use App\Model\Sale\SettlementContract;
use App\Model\Sale\SettlementContractTab;
use App\Model\Warehouse\BorrowSell;
use App\Services\Accounting\AccountDetailService;
use App\Services\Sale\Firm\Contract\FirmContractService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\HigherOrderBuilderProxy;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FirmSettlementContractService
{
    /**
     * @param $contractable_id
     * @param $calculate_interest
     * @param bool $get_accounting
     * @return array
     */
    public static function getDataForSettlementContract(
        $contractable_id,
        $calculate_interest,
        bool $get_accounting = true
    ): array {
        $contract = FirmContract::query()
            ->with('employee_create.info.department', 'customer')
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
            $result['amount_calculate_interest'] = $amount_calculate_interest;
            $result['days_calculate_interest'] = $dates;
            $result['latest_payment_date'] = $latest_payment_date->format('Y-m-d');
            $result['days_overdue'] = self::getDaysOverdue($latest_payment_date, $handover_date);
            $result['number_days_calculate_interest'] = self::getDaysOverdue($latest_payment_date, $payment_due_date);
            $revenue_calculates_productivity_bonus = auth()->user()->info->company->revenue_calculates_productivity_bonus ?? 0;
            if ($get_accounting) {
                $support_accounting = $contract->support_accounting()
                    ->with([
                        'department_main.employees',
                        'departments_support.employees'
                    ])->first();

                if (!$support_accounting) {
                    return [false, "Không thể tạo form quyết toán cho hợp đồng này vì không có hỗ trợ hạch toán"];
                }
                $support_accounting_ = clone $support_accounting;

                $result['support_accounting'] = self::getSupportAccountingInfo($support_accounting->toArray());
                $result['annex_info'] = self::getSettlementInfo($contract, $support_accounting_,
                    $result['days_overdue'], $revenue_calculates_productivity_bonus, 'annex', $calculate_interest, null, $result['support_accounting']);

                $result['receive_percent'] = $result['annex_info']['receive_percent'];
                $result['export_info'] = self::getSettlementInfo($contract, $support_accounting_,
                    $result['days_overdue'], $revenue_calculates_productivity_bonus, 'export', $calculate_interest,
                    $result['receive_percent'],
                    $result['support_accounting'], $result['annex_info']);
                $result['settlement_info'] = self::getSettlementInfo($contract, $support_accounting_,
                    $result['days_overdue'], $revenue_calculates_productivity_bonus, 'settlement', $calculate_interest,
                    $result['receive_percent'],
                    $result['support_accounting'], $result['annex_info'], $result['export_info']);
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
                'Ban giám đốc duyệt quyết toán hợp đồng',
                'Xem quyết toán hợp đồng theo tổng công ty',
                'Xem quyết toán hợp đồng theo công ty',
                'Xem quyết toán hợp đồng theo phòng ban',
                'Xem quyết toán hợp đồng theo bộ phận',
            ])) {

        } else {
            return [false, "Bạn không có quyền tạo quyết toán cho hợp đồng này."];
        }
        if (in_array($contract->status, [
            FirmContract::CO_HIEU_LUC,
            FirmContract::DANG_XUAT_HANG,
            FirmContract::DA_XUAT_HANG,
            FirmContract::DA_THANH_LY
        ])) {
            $record = $contract->liquidation_record;
            if ($record && $record->status != LiquidationRecord::DUYET) {
                return [false, "Biên bản thanh lý chưa được duyệt."];
            }
            if ($contract->need_install && !$contract->handover_acceptance_record) {
                return [false, "Hợp đồng chưa có biên bản bàn giao nghiệm thu"];
            }

            list ($status, $message) = FirmContractService::isExportedAndAccounted($contract,
                FirmContract::TITLE[$contract->type]);
            if (!$status) {
                return [$status, $message];
            }

            list ($status, $message) = FirmContractService::isApprovedAllAnnex($contract);
            if (!$status) {
                return [$status, $message];
            }

            if ($contract->need_install) {
                $record = HandoverAcceptanceRecord::query()
                    ->where([
                        'contractable_id' => $contract->id,
                        'contractable_type' => FirmContract::class
                    ])
                    ->first();
                if (!$record) {
                    return [false, "Hợp đồng chưa có biên bản bàn giao nghiệm thu"];
                }
            }

        } elseif ($contract->status == FirmContract::DANG_QUYET_TOAN) {
            return [true, ""];
        } elseif ($contract->status == FirmContract::DA_QUYET_TOAN) {
            return [false, "Hợp đồng đã có quyết toán"];
        } else {
            return [false, "Hợp đồng chưa thể quyết toán"];
        }

        if (AccountDetailService::checkDebtIsOverByAccountNumber(131, $contract->id, FirmContract::class)) {
            return [true, "", false];
        } else {
            return [false, "Hợp đồng vẫn còn công nợ, chưa thể lập quyết toán."];
        }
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
        $rsl = AccountDetail::query()
            ->select([
                DB::raw("SUM(CASE WHEN type = 2 THEN money_value_exchange ELSE 0 END) as total_has"),
                DB::raw("SUM(CASE WHEN type = 1 THEN money_value_exchange ELSE 0 END) as total_debt"),
            ])
            ->where([
                'contractable_id' => $contractable_id,
                'contractable_type' => FirmContract::class
            ])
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
        $query1 = AccountDetail::query()
            ->where([
                'contractable_id' => $contractable_id,
                'contractable_type' => FirmContract::class,
                'type' => 2
            ])
            ->whereIn('account_id', [21, 22, 23])
            ->whereIn('invoiceable_type',
                [BillIncome::class, BillIncomeReport::class, BillAdjustDept::class, DeclareDebtBeginning::class]);

        $acc_131_has = $query1->sum('money_value_exchange');

        $query2 = AccountDetail::query()
            ->where([
                'contractable_id' => $contractable_id,
                'contractable_type' => FirmContract::class,
                'type' => 1,
                'account_id' => 22
            ])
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
        if ($contract->need_install) {
            $record = HandoverAcceptanceRecord::query()
                ->where([
                    'contractable_id' => $contract->id,
                    'contractable_type' => get_class($contract)
                ])
                ->first();
            $handover_date = $record ? $record->date : null;
        } else {
            $dates = [];
            $product_export = $contract->product_exports()->where('type', 14)->latest('approved_time')->first();

            // phu luc bo sung cua hd
            $additionAnnexes = $contract->addition_annexes;

            if ($product_export) {
                $dates[] = $product_export->approved_time;
            }
            foreach ($additionAnnexes as $addition_annex) {
                $product_export_annexes = $addition_annex->product_exports()->where('type', 14)->latest('approved_time')->first();

                if($product_export_annexes) {
                    $dates[] = $product_export_annexes->approved_time;
                }

                if ($addition_annex) {
                    $borrow_sell_pl = BorrowSell::query()
                        ->where([
                            'contractable_id' => $addition_annex->id,
                            'contractable_type' => get_class($addition_annex)
                        ])
                        ->latest('created_at')
                        ->first();

                    if ($borrow_sell_pl) {
                        $dates[] = $borrow_sell_pl->created_at;
                    }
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



            $service_accounting = ServiceAccounting::query()
                ->where([
                    'contractable_id' => $contract->id,
                    'contractable_type' => get_class($contract)
                ])
                ->whereHas('service_accounting_request', function ($q) {
                    $q->where('type', '!=', ServiceAccountingRequest::VAN_CHUYEN);
                })
                ->latest('approved_at')
                ->first();

            if ($service_accounting) {
                $dates[] = $service_accounting->approved_at;
            }

            if(! count($dates)) {
                $service_accounting = ServiceAccounting::query()
                    ->where([
                        'contractable_id' => $contract->id,
                        'contractable_type' => get_class($contract)
                    ])
                    ->whereHas('service_accounting_request', function ($q) {
                        $q->where('type', ServiceAccountingRequest::VAN_CHUYEN);
                    })
                    ->latest('approved_at')
                    ->first();

                if ($service_accounting) {
                    $dates[] = $service_accounting->approved_at;
                }
            }

            $handover_date = count($dates) ? max($dates) : null;
        }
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
        $adjust_odd_balance = floatval($contract->employee_create->info->company->adjust_odd_balance ?? 0);
        if (floatval($contract->total_after_vat) && floatval($contract->total_after_vat) > $adjust_odd_balance) {
            return AccountDetailService::getLatestDateDebtDue(1311, $contract->id, FirmContract::class);
        } else {
            $valid_date = $contract->valid_date ?: $contract->approved_date;
            return new Carbon($valid_date);
        }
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
                    'contractable_type' => FirmContract::class,
                    'type' => 2,
                    'account_id' => 22
                ])
                ->whereHasMorph('invoiceable', [BillIncome::class, BillIncomeReport::class, BillAdjustDept::class],
                    function ($q) use ($payment_due) {
                        $q->whereDate('date_accounting', '<=', $payment_due->format('Y-m-d'));
                    });
            $sum_paid = $query1->sum('money_value_exchange');

            $total_debt = $actual_revenue - $sum_paid;

            $query = AccountDetail::query()
                ->with('invoiceable')
                ->where([
                    'contractable_id' => $contractable_id,
                    'contractable_type' => FirmContract::class,
                    'type' => 2,
                    'account_id' => 22
                ])
                ->whereHasMorph('invoiceable', [BillIncome::class, BillIncomeReport::class, BillAdjustDept::class],
                    function ($q) use ($payment_due) {
                        $q->whereDate('date_accounting', '>', $payment_due->format('Y-m-d'));
                    });
            $rows = $query->get();

            $dates = [];
            $total = 0;
            foreach ($rows as $row) {
                $total += $row->money_value_exchange;
                $date = $row->invoiceable->date_accounting;
                $date_accounting = Carbon::createFromFormat('d/m/Y', $date);
                if (!isset($dates[$date])) {
                    $dates[$date] = [
                        'date' => $row->invoiceable->date_accounting,
                        'value' => 0,
                        'diff_days' => $date_accounting->endOfDay()->diffInDays($payment_due->endOfDay())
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
     * @param $products
     * @param $revenue_costs
     * @param $costs
     * @param $delivery
     * @param $type_info
     * @param $contract_type
     * @return array
     */
    public static function getPrice($products, $revenue_costs, $costs, $delivery, $type_info, $contract_type): array
    {
        if (in_array($contract_type, [FirmContract::HOP_DONG_NGUYEN_TAC, FirmContract::DON_HANG_NGUYEN_TAC])) {
            $total_product_price = $products->sum(function ($p) {
                return $p->exported_qty * $p->allocated_price;
            });

            $total_repair_service = 0;
            foreach ($revenue_costs as $cost) {
                $price = ($type_info == 'annex' || $cost->exported) ? $cost->allocated_price : 0;
                $total_repair_service += $price;
            }
        } else {
            $total_product_price = $products->sum(function ($p) {
                return $p->exported_qty * $p->price;
            });

            $total_repair_service = 0;
            foreach ($revenue_costs as $cost) {
                $price = ($type_info == 'annex' || $cost->exported) ? $cost->price : 0;
                $total_repair_service += $price;
            }
        }

        $total_other_cost = 0;
        foreach ($costs as $cost) {
            $price = ($type_info == 'annex' || $cost->exported) ? $cost->price : 0;
            $total_other_cost += $price;
        }
        $delivery_cost = $delivery['cost'];
        return [
            'total' => round($total_product_price + $total_repair_service + $total_other_cost + $delivery_cost),
            'product' => round($total_product_price),
            'repair_service' => round($total_repair_service),
            'other_cost' => round($total_other_cost),
            'delivery_cost' => round(floatval($delivery_cost)),
        ];
    }

    /**
     * @param $products
     * @param $revenue_costs
     * @param $costs
     * @param $delivery
     * @param $type_info
     * @return array
     */
    public static function getExtra($products, $revenue_costs, $costs, $delivery, $type_info): array
    {
        $total_product_extra = $products->sum(function ($p) {
            return $p->exported_qty * $p->price_extra;
        });

        $total_repair_service_extra = 0;
        foreach ($revenue_costs as $cost) {
            $value_extra = ($type_info == 'annex' || $cost->exported) ? $cost->value_extra : 0;
            $total_repair_service_extra += $value_extra;
        }

        $total_other_cost_extra = 0;
        foreach ($costs as $cost) {
            $value_extra = ($type_info == 'annex' || $cost->exported) ? $cost->value_extra : 0;
            $total_other_cost_extra += $value_extra;
        }

        $delivery_cost_extra = $delivery['extra'];

        return [
            'total' => $total_product_extra + $total_repair_service_extra + $total_other_cost_extra + $delivery_cost_extra,
            'product' => $total_product_extra,
            'repair_service' => $total_repair_service_extra,
            'other_cost' => $total_other_cost_extra,
            'delivery_cost' => $delivery_cost_extra,
        ];
    }

    /**
     * @param $price
     * @param $extra
     * @return array
     */
    public static function getAfterExtra($price, $extra): array
    {
        $total = $price['total'] + $extra['total'];
        return [
            'total' => $total,
            'product' => $price['product'] + $extra['product'],
            'repair_service' => $price['repair_service'] + $extra['repair_service'],
            'other_cost' => $price['other_cost'] + $extra['other_cost'],
            'delivery_cost' => $price['delivery_cost'] + $extra['delivery_cost']
        ];
    }

    /**
     * @param $products
     * @param $revenue_costs
     * @param $costs
     * @param $delivery
     * @param $type_info
     * @return array
     */
    public static function getDiscount($products, $revenue_costs, $costs, $delivery, $type_info): array
    {
        $total_product_discount = $products->sum(function ($p) {
            return $p->exported_qty * ($p->price_with_extra - $p->allocated_price);
        });

        $total_repair_service_discount = 0;
        foreach ($revenue_costs as $cost) {
            $value_discount = ($type_info == 'annex' || $cost->exported) ? $cost->value_discount : 0;
            $total_repair_service_discount += $value_discount;
        }

        $total_other_cost_discount = 0;
        foreach ($costs as $cost) {
            $value_discount = ($type_info == 'annex' || $cost->exported) ? $cost->value_discount : 0;
            $total_other_cost_discount += $value_discount;
        }
        $delivery_cost_discount = $delivery['discount'];

        return [
            'total' => $total_product_discount + $total_repair_service_discount + $total_other_cost_discount + $delivery_cost_discount,
            'product' => $total_product_discount,
            'repair_service' => $total_repair_service_discount,
            'other_cost' => $total_other_cost_discount,
            'delivery_cost' => floatval($delivery_cost_discount),
        ];
    }

    /**
     * @param $price
     * @param $extra
     * @param $discount
     * @return array
     */
    public static function getBeforeVat($price, $extra, $discount): array
    {
        $total = $price['total'] + $extra['total'] - $discount['total'];
        return [
            'total' => $total,
            'product' => $price['product'] + $extra['product'] - $discount['product'],
            'repair_service' => $price['repair_service'] + $extra['repair_service'] - $discount['repair_service'],
            'other_cost' => $price['other_cost'] + $extra['other_cost'] - $discount['other_cost'],
            'delivery_cost' => $price['delivery_cost'] + $extra['delivery_cost'] - $discount['delivery_cost']
        ];
    }

    /**
     * @param $products
     * @param $revenue_costs
     * @param $costs
     * @param $delivery
     * @param $type_info
     * @return int|mixed
     */
    public static function getTotalVat($products, $revenue_costs, $costs, $delivery, $type_info)
    {
        $total_vat = 0;
        $total_vat += $products->sum(function ($p) {
            return $p->exported_qty * $p->allocated_price * $p->vat_percent / 100;
        });

        $total_vat += $revenue_costs->sum(function ($c) use ($type_info) {
            return ($type_info == 'annex' || $c->exported) ? $c->vat_cost : 0;
        });

        $total_vat += $costs->sum(function ($c) use ($type_info) {
            return ($type_info == 'annex' || $c->exported) ? $c->vat_cost : 0;
        });
        return $total_vat + $delivery['vat'];
    }

    /**
     * @param $products
     * @param $revenue_costs
     * @param $costs
     * @param $delivery
     * @param $type_info
     * @param $contract_type
     * @return array
     */
    public static function getDiscountRate(
        $products,
        $revenue_costs,
        $costs,
        $delivery,
        $type_info,
        $contract_type
    ): array {
        if (in_array($contract_type, [FirmContract::HOP_DONG_NGUYEN_TAC, FirmContract::DON_HANG_NGUYEN_TAC])) {
            $total_product_discount_rate = $products->sum(function ($p) {
                return $p->exported_qty * $p->allocated_price * $p->sale_max_percent / 100;
            });

            $total_repair_service_discount_rate = 0;
            foreach ($revenue_costs as $cost) {
                if ($type_info == 'annex') {
                    $value = $cost->allocated_price * $cost->sale_max_percent / 100;
                } else {
                    $value = $cost->exported ? $cost->allocated_price * $cost->sale_max_percent / 100 : 0;
                }
                $total_repair_service_discount_rate += $value;
            }
        } else {
            $total_product_discount_rate = $products->sum(function ($p) {
                return $p->exported_qty * $p->price * $p->sale_max_percent / 100;
            });

            $total_repair_service_discount_rate = 0;
            foreach ($revenue_costs as $cost) {
                if ($type_info == 'annex') {
                    $value = $cost->price * $cost->sale_max_percent / 100;
                } else {
                    $value = $cost->exported ? $cost->price * $cost->sale_max_percent / 100 : 0;
                }
                $total_repair_service_discount_rate += $value;
            }
        }

        $total_other_cost_discount_rate = 0;
        foreach ($costs as $cost) {
            if ($type_info == 'annex') {
                $value = $cost->price * $cost->sale_max_percent / 100;
            } else {
                $value = $cost->exported ? $cost->price * $cost->sale_max_percent / 100 : 0;
            }
            $total_other_cost_discount_rate += $value;
        }

        return [
            'total' => round($total_product_discount_rate + $total_repair_service_discount_rate + $total_other_cost_discount_rate),
            'product' => round($total_product_discount_rate),
            'repair_service' => round($total_repair_service_discount_rate),
            'other_cost' => round($total_other_cost_discount_rate)
        ];
    }

    /**
     * @param $price
     * @param $discount_rate
     * @return array
     */
    public static function getNetPrice($price, $discount_rate): array
    {
        $product = $price['product'] - $discount_rate['product'];
        $repair_service = $price['repair_service'] - $discount_rate['repair_service'];
        $other_cost = $price['other_cost'] - $discount_rate['other_cost'];
        $total = $product + $repair_service + $other_cost;
        return [
            'total' => $total,
            'product' => $product,
            'repair_service' => $repair_service,
            'other_cost' => $other_cost
        ];
    }

    /**
     * @param $support_accounting
     * @param $before_vat
     * @return float|int
     */
    public static function getRedundancyCost($support_accounting, $before_vat)
    {
        $total = $support_accounting->before_vat_product + $support_accounting->before_vat_repair_service;
        $rate = $total ? $support_accounting->redundancy_cost / $total : 0;
        return $rate * ($before_vat['product'] + $before_vat['repair_service']);
    }

    /**
     * @param $contract
     * @param $before_vat
     * @param $support_data
     * @param $type_info
     * @return float|int|mixed
     */
    public static function getVatExtraCost($contract, $before_vat, $support_data, $type_info)
    {
        if ($type_info === 'annex') {
            return $contract->decrease_annexes->where('status', 3)->sum(function ($da) {
                return $da->vat_extra_cost;
            });
        } else {
            return $before_vat * $support_data['vat_extra_cost_percent'] / 100;
        }
    }

    /**
     * @param $contract
     * @param $products
     * @param $type_info
     * @param $export_data
     * @param $contract_type
     * @return mixed
     */
    public static function getMarketCost($contract, $products, $type_info, $export_data, $contract_type)
    {
        if ($type_info === 'annex') {
            $total = $contract->decrease_annexes->where('status', 3)->sum(function ($da) {
                return $da->total_market_costs;
            });
            // $addition_annexes = $contract->addition_annexes;
            // foreach ($addition_annexes as $add) {
            //     $total += $add->decrease_annexes->sum(function ($da) {
            //         return $da->total_market_costs;
            //     });
            // }
            return $total;
        } elseif ($type_info == 'export') {
            $total_market_costs = $contract->total_market_costs;
            // $addition_annexes = $contract->addition_annexes;
            // foreach ($addition_annexes as $add) {
            //     $total_market_costs += $add->total_market_costs;
            //     $decrease_annexes = $add->decrease_annexes;
            //     foreach ($decrease_annexes as $annex) {
            //         $total_market_costs -= $annex->total_market_costs;
            //     }
            // }
            $decrease_annexes = $contract->decrease_annexes->where('status', 3);
            foreach ($decrease_annexes as $annex) {
                $total_market_costs -= $annex->total_market_costs;
            }
            return $total_market_costs;
        } else {
            // Thưởng NVKD của quyết toán sẽ bằng Thưởng NVKD xuất hàng - Thưởng NVKD theo hàng hóa nhập trả lại
            $cost_for_market_cost = $contract->total_product_before_vat + $contract->total_revenue_before_vat;
            $market_costs_percent = $cost_for_market_cost ? $contract->total_market_costs / $cost_for_market_cost : 0;
            $market_costs_percent = [
                $contract->id => $market_costs_percent
            ];

            // $addition_annexes = $contract->addition_annexes;
            // foreach ($addition_annexes as $addition_annex) {
            //     $cost_for_market_cost = $addition_annex->total_product_before_vat + $addition_annex->total_revenue_before_vat;
            //     $market_costs_percent[$addition_annex->id] = $cost_for_market_cost != 0 ? ($addition_annex->total_market_costs / $cost_for_market_cost) : 0;
            // }
            if (in_array($contract_type, [FirmContract::HOP_DONG_NGUYEN_TAC, FirmContract::DON_HANG_NGUYEN_TAC])) {
                $market_cost = $products->sum(function ($p) use ($market_costs_percent) {
                    return min($p->quantity - $p->exported_qty, $p->returned_qty) * $p->allocated_price * $market_costs_percent[$p->firm_contract_id];
                });
            } else {
                $market_cost = $products->sum(function ($p) use ($market_costs_percent) {
                    $discount = $p->price_with_extra - $p->allocated_price;
                    $before_vat = $p->price + $p->price_extra - $discount;
                    return min($p->quantity - $p->exported_qty, $p->returned_qty) * $before_vat * $market_costs_percent[$p->firm_contract_id];
                });
            }
            return $export_data['total_market_costs'] - $market_cost;

        }
    }

    public static function getBaseCommissionSale($products, $revenue_costs, $type_info) {
        $standard_amount = 0;
        foreach ($products as $product) {
            $standard_amount += $product->standard_price * $product->exported_qty;
        }
        foreach ($revenue_costs as $cost) {
            if ($type_info == 'annex') {
                $standard_amount += $cost->standard_price;
            } else {
                $standard_amount += $cost->exported ? $cost->standard_price : 0;
            }
        }
        return $standard_amount;
    }


    /**
     * @param $before_vat
     * @param $redundancy_cost
     * @param $discount_rate_before_vat
     * @param $extra
     * @param $total_market_costs
     * @param $bonus_contract
     * @param $additional_cost_contract
     * @return mixed
     */
    public static function getTotalContractReceived(
        $before_vat,
        $redundancy_cost,
        $discount_rate_before_vat,
        $extra,
        $total_market_costs,
        $bonus_contract,
        $additional_cost_contract
    ) {
        $total_contract_received = $before_vat['product'] + $before_vat['repair_service'] + $before_vat['other_cost'] - $redundancy_cost;
        if ($discount_rate_before_vat <= 0) {
            $total_contract_received = $total_contract_received - $extra['total'] - $total_market_costs;
        } else {
            $total_contract_received = $total_contract_received - $bonus_contract - $additional_cost_contract;
        }
        return $total_contract_received;
    }

    /**
     * @param $products
     * @param $revenue_costs
     * @param $costs
     * @param $type_info
     * @param $contract_type
     * @return float
     */
    public static function getCapitalCost($products, $revenue_costs, $costs, $type_info, $contract_type): float
    {
        $total_capital_cost = round($products->sum(function ($p) {
            return $p->cost_price * $p->exported_qty;
        }));

        $total_capital_cost += $revenue_costs->sum(function ($c) use ($type_info, $contract_type) {
            $cost = $c->cost;
            if (in_array($contract_type, [FirmContract::HOP_DONG_NGUYEN_TAC, FirmContract::DON_HANG_NGUYEN_TAC])) {
                if ($type_info == 'annex') {
                    return $cost->rate_value_capital * $c->allocated_price / 100;
                } else {
                    return $c->exported ? $cost->rate_value_capital * $c->allocated_price / 100 : 0;
                }
            } else {
                if ($type_info == 'annex') {
                    return $cost->rate_value_capital * $c->price / 100;
                } else {
                    return $c->exported ? $cost->rate_value_capital * $c->price / 100 : 0;
                }
            }
        });

        $total_capital_cost += $costs->sum(function ($c) use ($type_info) {
            $cost = $c->cost;
            if ($type_info == 'annex') {
                return $cost->rate_value_capital * $c->price / 100;
            } else {
                return $c->exported ? $cost->rate_value_capital * $c->price / 100 : 0;
            }
        });

        return round($total_capital_cost);
    }

    /**
     * @param $products
     * @param $revenue_costs
     * @param $costs
     * @param $type_info
     * @param $contract_type
     * @return float
     */
    public static function getCapitalCostVat($products, $revenue_costs, $costs, $type_info, $contract_type): float
    {
        $total_capital_cost_vat = round($products->sum(function ($p) {
            return $p->cost_price * $p->exported_qty * $p->vat_percent / 100;
        }));

        if (in_array($contract_type, [FirmContract::HOP_DONG_NGUYEN_TAC, FirmContract::DON_HANG_NGUYEN_TAC])) {
            $total_capital_cost_vat += $revenue_costs->sum(function ($c) use ($type_info) {
                $cost = $c->cost;
                if ($type_info == 'annex') {
                    return $cost->rate_value_capital * $c->allocated_price / 100 * $c->vat_percent / 100;
                } else {
                    return $c->exported ? $cost->rate_value_capital * $c->allocated_price / 100 * $c->vat_percent / 100 : 0;
                }
            });
        } else {
            $total_capital_cost_vat += $revenue_costs->sum(function ($c) use ($type_info) {
                $cost = $c->cost;
                if ($type_info == 'annex') {
                    return $cost->rate_value_capital * $c->price / 100 * $c->vat_percent / 100;
                } else {
                    return $c->exported ? $cost->rate_value_capital * $c->price / 100 * $c->vat_percent / 100 : 0;
                }
            });
        }

        $total_capital_cost_vat += $costs->sum(function ($c) use ($type_info) {
            $cost = $c->cost;
            if ($type_info == 'annex') {
                return $cost->rate_value_capital * $c->price / 100 * $c->vat_percent / 100;
            } else {
                return $c->exported ? $cost->rate_value_capital * $c->price / 100 * $c->vat_percent / 100 : 0;
            }
        });

        return round($total_capital_cost_vat);
    }

    /**
     * @param $contract
     * @param $support_accounting
     * @param $days_overdue
     * @param $revenue_calculates_productivity_bonus
     * @param string $type_info
     * @param bool $calculate_interest
     * @param null $receive_percent
     * @param array $support_data
     * @param array $annex_data
     * @param array $export_data
     * @return array
     */
    public static function getSettlementInfo(
        $contract,
        $support_accounting,
        $days_overdue,
        $revenue_calculates_productivity_bonus,
        string $type_info = 'support',
        bool $calculate_interest = false,
        $receive_percent = null,
        array $support_data = [],
        array $annex_data = [],
        array $export_data = []
    ): array {
        list($products, $revenue_costs, $costs, $delivery) = self::getProductsAndCosts($contract, $type_info);

        $price = self::getPrice($products, $revenue_costs, $costs, $delivery, $type_info, $contract->type);
        $extra = self::getExtra($products, $revenue_costs, $costs, $delivery, $type_info);
        $after_extra = self::getAfterExtra($price, $extra);
        $discount = self::getDiscount($products, $revenue_costs, $costs, $delivery, $type_info);
        $before_vat = self::getBeforeVat($price, $extra, $discount);
        $delivery['before_vat'] = $before_vat['delivery_cost'];
        $total_vat = self::getTotalVat($products, $revenue_costs, $costs, $delivery, $type_info);
        $total_after_vat = $before_vat['total'] + $total_vat;
        $discount_rate = self::getDiscountRate($products, $revenue_costs, $costs, $delivery, $type_info, $contract->type);
        $net_price = self::getNetPrice($price, $discount_rate);
        $redundancy_cost = self::getRedundancyCost($support_accounting, $before_vat);
        $total_market_costs = self::getMarketCost($contract, $products, $type_info, $export_data, $contract->type);
        // Còn lại sau đàm phán theo ĐM
        $discount_rate_before_vat = $discount_rate['total'] - ($discount['total'] - $discount['delivery_cost']) - $total_market_costs;
        // % này dùng để xác định quy chế
        $discount_rate_before_vat_percent = 0;
        if ($net_price['total'] != 0) {
            $discount_rate_before_vat_percent = round($discount_rate_before_vat / $net_price['total'] * 100, 2);
        }
        // Doanh số tính hoa hồng được hưởng
        if ($contract->created_at->format('Y-m-d') <= '2023-07-01') {
            $commission_sale = $net_price['product'] + $net_price['repair_service'];
            if ($discount_rate_before_vat >= 0 && $discount_rate_before_vat >= $redundancy_cost) {
            } else {
                $commission_sale += $discount_rate_before_vat - $redundancy_cost;
            }
        } else {
            // Doanh số tính hoa hồng được hưởng
            $commission_sale = self::getBaseCommissionSale($products, $revenue_costs, $type_info) - $redundancy_cost;
            if ($discount_rate_before_vat < 0) {
                $commission_sale += $discount_rate_before_vat;
            }
        }


        $cost_for_calculate = $extra['total'] - $extra['delivery_cost'] + $total_market_costs + max($discount_rate_before_vat, 0);

        $bonus_contract_before_vat = $cost_for_calculate;
        $price_total = $price['product'] + $price['repair_service'];
        if ($price_total) {
            $percent = $cost_for_calculate / $price_total * 100;
            $a = $extra['total'] - $extra['delivery_cost'] + $total_market_costs;
            if ($percent > $revenue_calculates_productivity_bonus && $a != 0) {
                $bonus_contract_before_vat = $revenue_calculates_productivity_bonus * $price_total / 100;
            }
        } else {
            $bonus_contract_before_vat = 0;
        }

        if ($support_accounting['bonus_contract_before_vat'] == 0) $bonus_contract_before_vat = 0;
        $tndn_vat = round($bonus_contract_before_vat * $support_accounting->discount_tndn_percent / 100);

        $additional_cost_contract = $cost_for_calculate - $bonus_contract_before_vat;

        if ($support_accounting['additional_cost_contract'] == 0) {
            $bonus_contract_before_vat += $additional_cost_contract;
            $additional_cost_contract = 0;
        }

        // $bonus_contract = $bonus_contract_before_vat;
        $bonus_contract_after_vat = $bonus_contract_before_vat - $tndn_vat;

        $total_contract_received = self::getTotalContractReceived($before_vat,
            $redundancy_cost,
            $discount_rate_before_vat,
            $extra,
            $total_market_costs,
            $bonus_contract_before_vat,
            $additional_cost_contract);

        // tính lại các thông số của phòng ban
        $department_main = self::reCalculateDepartment($support_accounting->department_main,
        $support_accounting->department_main->approved,
            $commission_sale, round(max($bonus_contract_after_vat, 0)), $days_overdue,
            $calculate_interest, $receive_percent);


        $receive_percent = $department_main["receive_percent"];
        $departments_support = [];
        foreach ($support_accounting->departments_support as $d) {
            $departments_support[] = self::reCalculateDepartment($d, $d->approved,
                $commission_sale, round(max($bonus_contract_after_vat, 0)),
                $days_overdue, $calculate_interest,
                $receive_percent);
        }

        // phần kết quả kinh doanh
        $cost_price = self::getCapitalCost($products, $revenue_costs, $costs, $type_info, $contract->type);
        $cost_price_vat = self::getCapitalCostVat($products, $revenue_costs, $costs, $type_info, $contract->type);
        $cost_price_after_vat = $cost_price + $cost_price_vat;
        // $total_contract_execution_costs = $type_info == 'annex' ? 0 : $support_accounting->total_contract_execution_costs;
        $employee_commission = $department_main['commission_get'] + array_sum(array_column($departments_support,'commission_get'));
        $total_contract_execution_costs = $employee_commission ;
        $total_contract_execution_costs_and_cost_price = $cost_price + $total_contract_execution_costs;
        $gross_profit = $before_vat['product']
            + $before_vat['repair_service']
            + $before_vat['other_cost']
            - $cost_price - $total_contract_execution_costs - $bonus_contract_before_vat - $additional_cost_contract - $redundancy_cost;
        $contract_tndn = round($gross_profit * $support_accounting->tndn_percent / 100);
        $gross_profit_final = $gross_profit - $contract_tndn;

        $data = [
            'price' => $price,
            'extra' => $extra,
            'after_extra' => $after_extra,
            'discount' => $discount,
            'before_vat' => $before_vat,
            'total_vat' => $total_vat,
            'total_after_vat' => $total_after_vat,
            'discount_rate' => $discount_rate,
            'net_price' => $net_price,
            'redundancy_cost' => $redundancy_cost,
            'total_market_costs' => $total_market_costs,
            'discount_rate_before_vat' => $discount_rate_before_vat,
            'discount_rate_before_vat_percent' => $discount_rate_before_vat_percent,
            'commission_sale' => $commission_sale,
            'bonus_contract_before_vat' => $bonus_contract_before_vat,
            'tndn_vat' => $tndn_vat,
            'bonus_contract' => $bonus_contract_before_vat,
            'bonus_contract_after_vat' => $bonus_contract_before_vat - $tndn_vat,
            'additional_cost_contract' => $additional_cost_contract,
            'total_contract_received' => $total_contract_received,
            'department_main' => $department_main,
            'departments_support' => $departments_support,
            'cost_price' => $cost_price,
            'cost_price_vat' => $cost_price_vat,
            'cost_price_after_vat' => $cost_price_after_vat,
            'employee_commission' => $employee_commission,
            'total_contract_execution_costs' => $total_contract_execution_costs,
            'total_contract_execution_costs_and_cost_price' => $total_contract_execution_costs_and_cost_price,
            'gross_profit' => $gross_profit,
            'contract_tndn' => $contract_tndn,
            'gross_profit_final' => $gross_profit_final,
            'receive_percent' => $receive_percent,
            'actual_effective_performance_of_contract' => intval($net_price['total']) ? $gross_profit_final / $net_price['total'] * 100 : 0
        ];

        $serialize = [
            'price',
            'extra',
            'after_extra',
            'discount',
            'discount_rate',
            'net_price',
            'before_vat'
        ];
        foreach ($serialize as $str) {
            foreach ($data[$str] as $key => $value) {
                $key = $str . '_' . $key;
                $data[$key] = $value;
            }
            unset($data[$str]);
        }
        return $data;
    }

    public static function getSettlementAdditionAnnex(&$result, $contract, $calculate_interest, &$settlement_tabs = [])
    {
        $revenue_calculates_productivity_bonus = auth()->user()->info->company->revenue_calculates_productivity_bonus ?? 10;

        $data_additions = [];
        foreach ($contract->addition_annexes as $addition_annex) {
            $data_additions = $addition_annex->toArray();
            $data_additions['contract_code'] = $addition_annex->code;
            $support_accounting = $addition_annex->support_accounting()
            ->with([
                'department_main.employees',
                'departments_support.employees'
            ])->first();
            $support_accounting_ = clone $support_accounting;
            $data_additions['support_accounting'] = self::getSupportAccountingInfo($support_accounting->toArray());

            $data_additions['annex_info'] = self::getSettlementInfo($addition_annex, $support_accounting_,
                $result['days_overdue'], $revenue_calculates_productivity_bonus, 'annex', $calculate_interest);
            $result['receive_percent'] = $result['annex_info']['receive_percent'];
            $data_additions['export_info'] = self::getSettlementInfo($addition_annex, $support_accounting_,
                $result['days_overdue'], $revenue_calculates_productivity_bonus, 'export', $calculate_interest,
                $result['receive_percent']);
            $data_additions['settlement_info'] = self::getSettlementInfo($addition_annex, $support_accounting_,
                $result['days_overdue'], $revenue_calculates_productivity_bonus, 'settlement', $calculate_interest,
                $result['receive_percent'], [], [], $data_additions['export_info']);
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

        foreach ($arr_key as $key_info) {
            $additions = $data_additions[$key_info] ?? [];
            $info = $result[$key_info] ?? [];
            foreach ($additions as $key2 => $value) {
                if (is_numeric($value) && !in_array($key2, $except_keys) && strpos($key2, 'percent') === false) {
                    $info[$key2] = round($value) + round($info[$key2]);
                }
            }
            $department_main = $info['department_main'] ?? [];
            $departments_support = $info['departments_support'] ?? [];
            $employee_main = $info['department_main']['employees'] ?? [];
            // $employee_support = $item_result['departments_support']['employees'] ?? [];
            $dm = $additions['department_main'] ?? [];
            foreach ($department_main as $k_main => $val) {
                if (is_numeric($val) && strpos($k_main, 'percent') === false && !in_array($k_main, $except_keys)) {
                    $department_main[$k_main] += $dm[$k_main];
                }
            }

            $em = $additions['department_main']['employees'] ?? [];
            foreach ($employee_main as $ke_main => $employee) {
                $index = array_find_index($em, function ($val) use ($employee) {
                    return $val['employee_id'] == $employee['employee_id'];
                });
                $employee_main[$ke_main]['commission_sale'] += $em[$index]['commission_sale'];
            }

            $ds = $additions['departments_support'] ?? [];
            foreach ($departments_support as $key_sp => $department_support) {
                foreach ($department_support as $k_sp => $val) {
                    if (is_numeric($val) && strpos($k_sp, 'percent') === false && !in_array($k_sp, $except_keys)) {
                        $departments_support[$key_sp][$k_sp] += $ds[$key_sp][$k_sp];
                    }
                    if ($k_sp == 'employees') {
                        $employees_support = $departments_support[$key_sp][$k_sp];
                        $ds_employees = $ds[$key_sp][$k_sp];
                        foreach ($employees_support as $ke_sp => $employee) {
                            $index = array_find_index($ds_employees, function ($val) use ($employee) {
                                return $val['employee_id'] == $employee['employee_id'];
                            });
                            $employees_support[$ke_sp]['commission_sale'] += $ds_employees[$index]['commission_sale'];
                        }
                        $departments_support[$key_sp][$k_sp] = $employees_support;
                    }
                }
            }

            foreach ($departments_support as $key_sp => $department_support) {
                $departments_support[$key_sp]['commission_get_percent'] = $department_support['month_percent'] + $department_support['after_commission_percent'];
                $departments_support[$key_sp]['commission_get'] = $department_support['month_amount'] + ($department_support['after_commission_amount'] ?? $department_support['after_settlement_amount']);
            }
            $info['department_main'] = $department_main;
            $info['department_main']['employees'] = $employee_main;
            $info['departments_support'] = $departments_support;
            $department_main['commission_get_percent'] = $department_main['month_percent'] + $department_main['after_commission_percent'];
            $department_main['commission_get'] = $department_main['month_amount'] + ($department_main['after_commission_amount'] ?? $department_main['after_settlement_amount']);
            $department_main['total_commission_get_diff'] = $department_main['diff'] + $department_main['commission_get'];
            $result[$key_info] = $info;
        }
    }



    public static function getDataForShow($settlement_contract)
    {
        $contractable = $settlement_contract->contractable;
        $support_accounting = $contractable->support_accounting()
            ->with([
                'department_main.employees',
                'departments_support.employees'
            ])->first();
        $details = FirmSettlementContractDetail::query()
            ->with([
                'department_main.employees',
                'departments_support.employees'
            ])
            ->where('settlement_contract_id', $settlement_contract->id)
            ->get();
        foreach ($details as $detail) {
            if ($detail->type == 1) {
                $settlement_contract->export_info = self::prepareDataDetail($detail);
            } elseif ($detail->type == 2) {
                $settlement_contract->settlement_info = self::prepareDataDetail($detail);
            } else {
                $settlement_contract->annex_info = self::prepareDataDetail($detail);
            }
        }

        list($amount_calculate_interest, $dates) = self::getAmountCalculateInterest($settlement_contract->contractable_id,
            $settlement_contract->payment_due_date,
            $settlement_contract->latest_payment_date,
            $settlement_contract->actual_amount);

        $data = $settlement_contract->toArray();
        $data['days_calculate_interest'] = $dates;
        $data["support_accounting"] = FirmSettlementContractService::getSupportAccountingInfo($support_accounting->toArray());
        foreach ($contractable->addition_annexes as $addition_annex) {
            $support_accounting = $addition_annex->support_accounting()
            ->with([
                'department_main.employees',
                'departments_support.employees'
            ])->first();
            $data_additions['support_accounting'] = self::getSupportAccountingInfo($support_accounting->toArray());
            self::mergeSettlementInfo($data, $data_additions, ['support_accounting']);
        }
        $data['diff_info'] = FirmSettlementContractService::getDiffInfo($data['export_info'],
            $data['support_accounting'],
            $data['annex_info']);
        $data["receive_percent"] = $settlement_contract['settlement_info']['department_main']['receive_percent'];
        if (!$settlement_contract->employee_name) {
            $data['employee_name'] = $contractable->employee_create->info->fullname;
        }
        if (!$settlement_contract->department_name) {
            $data['department_name'] = $contractable->employee_create->info->department->name ?? '';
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
        $support_accounting = FirmSupportAccounting::query()->where('contractable_id', $settlement_tab->contractable_id)
            ->with([
                'department_main.employees',
                'departments_support.employees'
            ])->first();
        $details = FirmSettlementContractDetail::query()
            ->with([
                'department_main.employees',
                'departments_support.employees'
            ])
            ->where('settlement_tab_id', $settlement_tab->id)
            ->get();
        foreach ($details as $detail) {
            if ($detail->type == 1) {
                $settlement_tab->export_info = self::prepareDataDetail($detail);
            } elseif ($detail->type == 2) {
                $settlement_tab->settlement_info = self::prepareDataDetail($detail);
            } else {
                $settlement_tab->annex_info = self::prepareDataDetail($detail);
            }
        }

        $data = $settlement_tab->toArray();
        $data["support_accounting"] = FirmSettlementContractService::getSupportAccountingInfo($support_accounting->toArray());
        $data['diff_info'] = FirmSettlementContractService::getDiffInfo($data['export_info'], $data['support_accounting'], $data['annex_info']);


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
        return $detail->toArray();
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
        $regulation = $department->regulation;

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
        $revenue_costs = $costs = $decrease_annexes = collect([]);
        if ($type_info == 'annex') {
            $products = collect([]);
            $decrease_annexes = $contract->decrease_annexes->where('status', 3);
            $delivery = [
                'cost' => 0,
                'extra' => 0,
                'extra_discount' => 0,
                'extra_vat' => 0,
                'discount' => 0,
                'before_vat' => 0,
                'vat' => 0,
                'after_vat' => 0,
                'market_cost' => 0
            ];
            self::mergeData($decrease_annexes, $products, $revenue_costs, $costs, $delivery);

            $products = $products->map(function ($product) {
                $product->exported_qty = $product->quantity;
                return $product;
            });
        } else {
            $products = $contract->products()->get();
            $revenue_costs = $contract->revenue_costs;
            $costs = $contract->costs()->where('name', '<>', 'Chi phí vận chuyển')->get();

            $cost_for_market_cost = $contract->total_product_before_vat + $contract->total_revenue_before_vat;
            $market_costs_percent = $cost_for_market_cost ? ($contract->total_market_costs / $cost_for_market_cost * 100) : 0;

            $delivery = [
                'cost' => $contract->delivery_cost,
                'extra' => $contract->delivery_extra,
                'extra_vat' => $contract->delivery_extra * $contract->vat_extra_cost_percent / 100,
                'discount' => $contract->delivery_discount,
                'before_vat' => $contract->delivery_before_vat,
                'vat' => $contract->delivery_vat,
                'after_vat' => $contract->delivery_after_vat,
                'market_cost' => $contract->delivery_extra * $market_costs_percent / 100
            ];
            if ($contract->delivery_discount_percent) {
                $delivery['extra_discount'] = ($contract->delivery_extra * $contract->delivery_discount_percent / 100);
            } elseif ($contract->delivery_discount) {
                $delivery['extra_discount'] = ($contract->delivery_extra * $contract->delivery_discount / ($contract->delivery_cost + $contract->delivery_extra));
            }


            if ($type_info == 'export') {
                $products = $products->map(function ($product) {
                    $product->exported_qty = $product->root_quantity - ($product->root_quantity - $product->quantity ?: 0);
                    return $product;
                });
            }
            $decrease_annexes = $contract->decrease_annexes->where('status', 3);

            foreach ($decrease_annexes as $annex) {
                $cost_for_market_cost = $annex->total_product_before_vat + $annex->total_revenue_before_vat;
                $market_costs_percent = $cost_for_market_cost ? $annex->total_market_costs / $cost_for_market_cost * 100 : 0;
                $delivery['cost'] -= $annex->delivery_cost;
                $delivery['extra'] -= $annex->delivery_extra;
                $delivery['extra_vat'] -= ($annex->delivery_extra * $annex->vat_extra_cost_percent / 100);
                $delivery['discount'] -= $annex->delivery_discount;
                $delivery['before_vat'] -= $annex->delivery_before_vat;
                $delivery['vat'] -= $annex->delivery_vat;
                $delivery['after_vat'] -= $annex->delivery_after_vat;
                $delivery['market_cost'] -= $annex->delivery_extra * $market_costs_percent / 100;
                if ($annex->delivery_discount_percent) {
                    $delivery['extra_discount'] -= ($annex->delivery_extra * $annex->delivery_discount_percent / 100);
                } elseif ($annex->delivery_discount) {
                    $delivery['extra_discount'] -= ($annex->delivery_extra * $annex->delivery_discount / ($annex->delivery_cost + $annex->delivery_extra));
                }
            }
        }
        return [$products, $revenue_costs, $costs, $delivery];
    }

    /**
     * @param $contracts
     * @param $products
     * @param $revenue_costs
     * @param $costs
     * @param $delivery
     * @return void
     */
    public static function mergeData($contracts, &$products, &$revenue_costs, &$costs, &$delivery)
    {
        foreach ($contracts as $contract) {
            $products = $products->merge($contract->products()->get());
            $revenue_costs = $revenue_costs->merge($contract->revenue_costs);
            $costs = $costs->merge($contract->costs()->where('name', '<>', 'Chi phí vận chuyển')->get());

            $cost_for_market_cost = $contract->total_product_before_vat + $contract->total_revenue_before_vat;
            $market_costs_percent = $cost_for_market_cost ? round($contract->total_market_costs / $cost_for_market_cost * 100,
                2) : 0;

            $delivery['cost'] += $contract->delivery_cost;
            $delivery['extra'] += $contract->delivery_extra;
            if (floatval($contract->delivery_discount_percent)) {
                $delivery['extra_discount'] += ($contract->delivery_extra * $contract->delivery_discount_percent / 100);
            } elseif (floatval($contract->delivery_cost + $contract->delivery_extra)) {
                $delivery['extra_discount'] += ($contract->delivery_extra * $contract->delivery_discount / ($contract->delivery_cost + $contract->delivery_extra));
            }
            $delivery['extra_vat'] += ($contract->delivery_extra * $contract->vat_extra_cost_percent / 100);
            $delivery['discount'] += $contract->delivery_discount;
            $delivery['before_vat'] += $contract->delivery_before_vat;
            $delivery['vat'] += $contract->delivery_vat;
            $delivery['after_vat'] += $contract->delivery_after_vat;
            $delivery['market_cost'] += $contract->delivery_extra * $market_costs_percent / 100;
        }
    }

    /**
     * @param $contract
     * @param $support_accounting
     * @return mixed
     */
    public static function getSupportAccountingInfo($support_accounting)
    {
        // $support_accounting = $support_accounting->toArray();
        $department_main = $support_accounting['department_main'];
        $department_main['company_id'] = Department::query()->where('id', $department_main['department_id'])->value('company_id');
        $employee_main = $support_accounting['department_main']['employees'] ?? [];
        $departments_support = $support_accounting['departments_support'];
        // $employee_support = $support_accounting['departments_support']['employees'] ?? [];
        if (isset($support_accounting['contract_execution_costs'])) {
            $contract_execution_costs = json_decode($support_accounting['contract_execution_costs'], true);
            $support_accounting = array_merge($support_accounting, $contract_execution_costs);
        }
        unset($support_accounting['contract_execution_costs']);

        foreach ($departments_support as $key => $department_support) {
            $departments_support[$key]['company_id'] = Department::query()->where('id', $department_support['department_id'])->value('company_id');
            $departments_support[$key]['commission_get_percent'] = $department_support['month_percent'] + $department_support['after_commission_percent'];
            $departments_support[$key]['commission_get'] = $department_support['month_amount'] + ($department_support['after_commission_amount'] ?? $department_support['after_settlement_amount']);
        }

        $department_main['commission_get_percent'] = $department_main['month_percent'] + $department_main['after_commission_percent'];
        $department_main['commission_get'] = $department_main['month_amount'] + ($department_main['after_commission_amount'] ?? $department_main['after_settlement_amount']);
        $department_main['total_commission_get_diff'] = $department_main['diff'] + $department_main['commission_get'];
        $support_accounting['department_main'] = $department_main;
        $support_accounting['department_main']['employees'] = $employee_main;
        $support_accounting['departments_support'] = $departments_support;
        // if (count($departments_support) > 0) {
        //     $support_accounting['departments_support']['employees'] = $employee_support;
        // }
        $support_accounting['extra_percent'] = round($support_accounting['extra_total'] / $support_accounting['price_total'] * 100,
            2);
        $support_accounting['discount_percent'] = round($support_accounting['discount_total'] / ($support_accounting['price_total'] + $support_accounting['extra_total']) * 100,
            2);
        $support_accounting['before_vat_percent'] = round($support_accounting['before_vat_total'] / $support_accounting['price_total'] * 100,
            2);
        $support_accounting['net_price_percent'] = round($support_accounting['net_price_total'] / $support_accounting['price_total'] * 100,
            2);
        $support_accounting['after_extra_total'] = $support_accounting['price_total'] + $support_accounting['extra_total'];
        $support_accounting['after_extra_percent'] = $support_accounting['after_extra_total'] / $support_accounting['price_total'] * 100;
        $support_accounting['after_extra_product'] = $support_accounting['price_product'] + $support_accounting['extra_product'];
        $support_accounting['after_extra_repair_service'] = $support_accounting['price_repair_service'] + $support_accounting['extra_repair_service'];
        $support_accounting['after_extra_other_cost'] = $support_accounting['price_other_cost'] + $support_accounting['extra_other_cost'];
        $support_accounting['after_extra_delivery_cost'] = $support_accounting['price_delivery_cost'] + $support_accounting['extra_delivery_cost'];
        $support_accounting['adjust_price_extra'] = $support_accounting['extra_total'];
        $support_accounting['adjust_price_vat_extra_cost_percent'] = $support_accounting['vat_extra_cost_percent'];
        $support_accounting['adjust_price_vat_extra_cost'] = $support_accounting['vat_extra_cost'];
        $support_accounting['market_cost_fo_business_percent'] = round($support_accounting['market_cost_fo_business'] / $support_accounting['price_total'] * 100,
            2);
        $support_accounting['total_contract_execution_costs_and_cost_price'] = $support_accounting['cost_price'] + $support_accounting['total_contract_execution_costs'];
        $support_accounting['tndn_percent_config'] = $support_accounting['tndn_percent'];
        if ($support_accounting['cost_for_market_cost'] == 0) {
            $support_accounting['market_cost_extra_percent'] = 0;
        } else {
            $support_accounting['market_cost_extra_percent'] = $support_accounting['market_cost_extra'] / $support_accounting['cost_for_market_cost'] * 100;
        }
        $support_accounting['bonus_contract'] = $support_accounting['bonus_contract_before_vat'];
        $support_accounting['bonus_contract_after_vat'] = $support_accounting['bonus_contract_before_vat'] - $support_accounting['tndn_vat'];
        return $support_accounting;
    }

    /**
     * @param $export
     * @param $support_accounting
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
            } elseif ($key == 'departments_support') {
                $departments_support = $value;
                foreach ($departments_support as $index => $department_support) {
                    foreach ($department_support as $k => $val) {
                        if (is_numeric($val) && isset($export['departments_support'][$index][$k])) {
                            $diff['departments_support'][$index][$k] = $export['departments_support'][$index][$k] - $val + $annex['departments_support'][$index][$k];
                        }
                    }
                }
            } elseif (is_numeric($value) && isset($export[$key])) {
                $diff[$key] = $export[$key] - $value + $annex[$key];
            }
        }
        return $diff;
    }
}
