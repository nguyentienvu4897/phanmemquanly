<?php

namespace App\Services\Sale;


use App\Contract;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\DeclareDebtBeginning;
use App\Model\Customers\HandoverAcceptanceRecord;
use App\Model\IncomeExpenditure\BillAdjustDept;
use App\Model\IncomeExpenditure\BillIncome;
use App\Model\IncomeExpenditure\BillIncomeReport;
use App\Model\IncomeExpenditure\BillPayment;
use App\Model\IncomeExpenditure\BillPaymentAuthorization;
use App\Model\Sale\Firm\Settlement\FirmSettlementContractDetail;
use App\Model\Sale\LiquidationRecord;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\RootContractProduct;
use App\Model\Sale\RuleContract;
use App\Model\Sale\RuleContractAnnex;
use App\Model\Sale\ServiceAccounting;
use App\Model\Sale\ServiceAccountingRequest;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\SettlementContractDepartment;
use App\Model\Sale\SettlementContractDetail;
use App\Model\Sale\SettlementContractEmployee;
use App\Model\Sale\SupportAccounting;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductImportRequest;
use App\Product;
use App\Services\Accounting\AccountDetailService;
use App\Services\Sale\Firm\Settlement\FirmSettlementContractService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\HigherOrderBuilderProxy;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SettlementContractService
{

    /**
     * @param $contract
     * @param $contractable_id
     * @param $contractable_type
     * @param null $product_export
     * @param null $borrow_sell
     * @return array
     */
    public static function canCreateSettlementContract(
        $contract,
        $contractable_id,
        $contractable_type,
        $product_export = null,
        $borrow_sell = null
    )
    {
        if ($contract->created_by == Auth::id() || Auth::user()->hasAnyPermission([
                'Trưởng phòng duyệt quyết toán hợp đồng',
                'Kế toán duyệt quyết toán hợp đồng'
            ])) {

        } else {
            return [false, "Bạn không có quyền tạo quyết toán cho hợp đồng này."];
        }

        if (!$product_export && !$borrow_sell) {
            if (in_array($contract->status, [1, 6, 8, 9])) {
                $record = $contract->liquidation_record;
                if ($record && $record->status != LiquidationRecord::DUYET) {
                    return [false, "Biên bản thanh lý chưa được duyệt."];
                }

                $isOK = true;

                if (floatval($contract->delivery_after_annex_discount) && !$contract->accounted_delivery_cost) {
                    return [false, "Hợp đồng chưa hạch toán hết chi phí vận chuyển."];
                } elseif ((floatval($contract->delivery_cost) || floatval($contract->delivery_cost_extra) || floatval($contract->delivery_cost_discount)) && $contract->delivery_after_annex_discount === null && !$contract->accounted_delivery_cost) {
                    return [false, "Hợp đồng chưa hạch toán hết chi phí vận chuyển."];
                }

                $services_accounting = ServiceAccounting::query()
                    ->where([
                        'contractable_id' => $contractable_id,
                        'contractable_type' => $contractable_type,
                        'status' => 2
                    ])
                    ->with('items', 'costs')
                    ->get();

                $service_accounting_cost_ids = [];
                $service_accounting_items_ids = [];
                foreach ($services_accounting as $service_accounting) {
                    foreach ($service_accounting->costs as $c) {
                        $service_accounting_cost_ids[] = $c->cost_id;
                    }
                    foreach ($service_accounting->items as $i) {
                        $service_accounting_items_ids[] = $i->service_id;
                    }
                }

                // hạch toán hết chi phí
                foreach ($contract->costs as $cost) {
                    if (in_array($cost->cost_id, $service_accounting_cost_ids) || $cost->is_decrease) {

                    } else {
                        $isOK = false;
                        break;
                    }
                }
                if (!$isOK) {
                    return [false, "Hợp đồng chưa hạch toán hết dịch vụ sửa chữa, chi phí"];
                }

                if ($contract->items) {
                    $service_decrease = [];
                    $decrease_annexes = $contract->decrease_annexes;
                    foreach ($decrease_annexes as $decrease_annex) {
                        foreach ($decrease_annex->items as $item) {
                            $service_decrease[] = $item->service_id;
                        }
                    }

                    foreach ($contract->items as $item) {
                        if (in_array($item->service_id, $service_decrease)) continue;
                        if (!in_array($item->service_id, $service_accounting_items_ids) && floatval($item->qty)) {
                            $isOK = false;
                            break;
                        }
                    }
                    if (!$isOK) {
                        return [false, "Hợp đồng chưa hạch toán hết gói dịch vụ bảo dưỡng - sửa chữa"];
                    }
                }

                foreach ($contract->final_products as $p) {
                    // * 100 và làm tròn để tránh trường hợp + lẻ
                    if (round($p->qty * 100) > 0 && round($p->qty * 100) > round($p->exported_qty * 100 + $p->returned_qty * 100)) {
                        $isOK = false;
                        break;
                    }
                }
                if (!$isOK) {
                    return [false, "Hợp đồng chưa hạch toán xuất hàng"];
                }

                if ($contract->need_install) {
                    $record = HandoverAcceptanceRecord::query()
                        ->where([
                            'contractable_id' => $contract->id,
                            'contractable_type' => get_class($contract)
                        ])
                        ->first();
                    if (!$record) {
                        return [false, "Hợp đồng chưa có biên bản bàn giao nghiệm thu"];
                    }
                }

            } elseif ($contract->status == 10 || $contract->status == 12) {
                return [true, ""];
            } elseif ($contract->status == 11) {
                return [false, "Hợp đồng đã có quyết toán"];
            } else {
                return [false, "Hợp đồng chưa thể quyết toán"];
            }
        }
        if (AccountDetailService::checkDebtIsOverByAccountNumber(1311, $contractable_id, $contractable_type,
            $product_export, $borrow_sell)) {
            return [true, ""];
        } else {
            return [
                false,
                ($product_export ? "Phiếu YCXH" : ($borrow_sell ? "Phiếu YCXBM" : "Hợp đồng")) . " vẫn còn công nợ, chưa thể lập quyết toán1."
            ];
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
     * @param $contractable_type
     * @param null $product_export
     * @param null $borrow_sell
     * @return int
     */
    public static function getActualRevenue(
        $contractable_id,
        $contractable_type,
        $product_export = null,
        $borrow_sell = null
    )
    {
        $common_condition = [
            'contractable_id' => $contractable_id,
            'contractable_type' => $contractable_type,
        ];

        if ($product_export) {
            $common_condition['invoiceable_type'] = ProductExport::class;
            $common_condition['invoiceable_id'] = $product_export->id;
        } elseif ($borrow_sell) {
            $common_condition['invoiceable_type'] = BorrowSell::class;
            $common_condition['invoiceable_id'] = $borrow_sell->id;
        }
        $rsl = AccountDetail::query()
            ->select([
                DB::raw("SUM(CASE WHEN type = 2 THEN money_value_exchange ELSE 0 END) as total_has"),
                DB::raw("SUM(CASE WHEN type = 1 THEN money_value_exchange ELSE 0 END) as total_debt"),
            ])
            ->where($common_condition)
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
     * @param $contractable_type
     * @param null $product_export
     * @param null $borrow_sell
     * @return int
     */
    public static function getActualAmount(
        $contractable_id,
        $contractable_type,
        $product_export = null,
        $borrow_sell = null
    )
    {
        $query1 = AccountDetail::query()
            ->where([
                'contractable_id' => $contractable_id,
                'contractable_type' => $contractable_type,
                'type' => 2
            ])
            ->whereIn('account_id', [21, 22, 23])
            ->whereIn('invoiceable_type',
                [BillIncome::class, BillIncomeReport::class, BillAdjustDept::class, DeclareDebtBeginning::class]);
        if ($product_export) {
            $query1->where(function ($q) use ($product_export) {
                $q->orWhere(function ($q) use ($product_export) {
                    $q->where([
                        'invoiceable_id' => $product_export->id,
                        'invoiceable_type' => ProductExport::class
                    ]);
                })->orWhere(function ($q) use ($product_export) {
                    $q->where([
                        'billable_id' => $product_export->id,
                        'billable_type' => ProductExport::class
                    ]);
                });
            });
        } elseif ($borrow_sell) {
            $query1->where(function ($q) use ($borrow_sell) {
                $q->orWhere(function ($q) use ($borrow_sell) {
                    $q->where([
                        'invoiceable_id' => $borrow_sell->id,
                        'invoiceable_type' => BorrowSell::class
                    ]);
                })->orWhere(function ($q) use ($borrow_sell) {
                    $q->where([
                        'billable_id' => $borrow_sell->id,
                        'billable_type' => BorrowSell::class
                    ]);
                });
            });
        }
        $acc_131_has = $query1->sum('money_value_exchange');

        $query2 = AccountDetail::query()
            ->where([
                'contractable_id' => $contractable_id,
                'contractable_type' => $contractable_type,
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

        if ($product_export) {
            $query2->where(function ($q) use ($product_export) {
                $q->orWhere(function ($q) use ($product_export) {
                    $q->where([
                        'invoiceable_id' => $product_export->id,
                        'invoiceable_type' => ProductExport::class
                    ]);
                })->orWhere(function ($q) use ($product_export) {
                    $q->where([
                        'billable_id' => $product_export->id,
                        'billable_type' => ProductExport::class
                    ]);
                });
            });
        } elseif ($borrow_sell) {
            $query2->where(function ($q) use ($borrow_sell) {
                $q->orWhere(function ($q) use ($borrow_sell) {
                    $q->where([
                        'invoiceable_id' => $borrow_sell->id,
                        'invoiceable_type' => BorrowSell::class
                    ]);
                })->orWhere(function ($q) use ($borrow_sell) {
                    $q->where([
                        'billable_id' => $borrow_sell->id,
                        'billable_type' => BorrowSell::class
                    ]);
                });
            });
        }

        $acc_1311_debt = $query2->sum('money_value_exchange');

        return $acc_131_has - $acc_1311_debt;
    }

    /**
     * Ngày bàn giao nghiệm thu: lấy theo ngày của Phiếu xuất hàng hoặc phiếu hạch toán dịch vụ (trường hợp hàng không cần lắp đặt),
     * hoặc lấy theo ngày của BBBG nghiệm thu được CSKH tải lên (trường hợp có lắp đặt)
     * @param $contract
     * @param null $product_export
     * @param null $borrow_sell
     * @return mixed|null
     */
    public static function getHandoverDate($contract, $product_export = null, $borrow_sell = null)
    {
        if ($product_export) {
            return $product_export->approved_time;
        } elseif ($borrow_sell) {
            return $borrow_sell->created_at;
        }
        if ($contract->need_install) {
            $record = HandoverAcceptanceRecord::query()
                ->where([
                    'contractable_id' => $contract->id,
                    'contractable_type' => get_class($contract)
                ])
                ->first();
            $handover_date = $record->date ?? '';
        } else {
            $dates = [];
            $product_export = $contract->product_exports()->latest('approved_time')->first();
            if ($product_export) $dates[] = $product_export->approved_time;

            $borrow_sell = BorrowSell::query()
                ->where([
                    'contractable_id' => $contract->id,
                    'contractable_type' => get_class($contract)
                ])
                ->latest('created_at')
                ->first();

            if ($borrow_sell) $dates[] = $borrow_sell->created_at;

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
            if ($service_accounting) $dates[] = $service_accounting->approved_at;

            $handover_date = max($dates);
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
     * @param $contractable_type
     * @param null $product_export
     * @param null $borrow_sell
     * @return HigherOrderBuilderProxy|mixed|null
     */
    public static function getPaymentDue($contract, $contractable_type, $product_export = null, $borrow_sell = null)
    {

        if ($contract->need_install) {
            $record = HandoverAcceptanceRecord::query()
                ->where([
                    'contractable_id' => $contract->id,
                    'contractable_type' => get_class($contract)
                ])
                ->first();
            return $record->date;
        } else {
            if ($contractable_type == ServiceContract::class) {
                $product_export = $contract->product_exports()->latest('approved_time')->first();
                $service_accounting = $contract->service_accounting()->latest('approved_at')->first();
                return max($product_export->approved_time ?? null, $service_accounting->approved_at ?? null);
            } elseif ($contractable_type == Contract::class && $contract->type == Contract::HOP_DONG_NGUYEN_TAC) {
                if ($product_export) {
                    return $product_export->approved_time;
                } elseif ($borrow_sell) {
                    return $borrow_sell->created_at;
                }
            }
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
     * @param $contractable_type
     * @param null $product_export
     * @param null $borrow_sell
     * @return Carbon
     */
    public static function getLatestPaymentDate(
        $contract,
        $contractable_type,
        $product_export = null,
        $borrow_sell = null
    )
    {
        $adjust_odd_balance = floatval($contract->employee_create->info->company->adjust_odd_balance ?? 0);
        if (floatval($contract->payed_cost) && floatval($contract->payed_cost) > $adjust_odd_balance) {
            return AccountDetailService::getLatestDateDebtDue(1311, $contract->id, $contractable_type, $product_export, $borrow_sell);
        } else {
            if ($contractable_type == ServiceContract::class) {
                $valid_date = $contract->approved_date ?: $contract->created_at;
            } else {
                $valid_date = $contract->valid_date ?: $contract->approved_date;
            }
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
        if (!$payment_due || !$latest_payment_date) return 0;
        $diff = $payment_due->endOfDay()->diffInDays($latest_payment_date->endOfDay(), false);
        if ($diff == 0) {
            $diff = $latest_payment_date->format('d') - $payment_due->format('d');
        }
        return max($diff, 0);
    }

    /**
     * Số tiền tính lãi
     * @param $contractable_id
     * @param $contractable_type
     * @param $payment_due
     * @param $latest_payment_date
     * @param int $actual_revenue
     * @param null $product_export
     * @param null $borrow_sell
     * @return array|int
     */
    public static function getAmountCalculateInterest(
        $contractable_id,
        $contractable_type,
        $payment_due,
        $latest_payment_date,
        $actual_revenue = 0,
        $product_export = null,
        $borrow_sell = null
    )
    {
        if ($payment_due && $payment_due < $latest_payment_date) {
            $query1 = AccountDetail::query()
                ->with('invoiceable')
                ->where([
                    'contractable_id' => $contractable_id,
                    'contractable_type' => $contractable_type,
                    'type' => 2,
                    'account_id' => 22
                ])
                ->whereHasMorph('invoiceable', [BillIncome::class, BillIncomeReport::class, BillAdjustDept::class],
                    function ($q) use ($payment_due) {
                        $q->whereDate('date_accounting', '<=', $payment_due->format('Y-m-d'));
                    });
            if ($product_export) {
                $query1->where(function ($q) use ($product_export) {
                    $q->orWhere(function ($q) use ($product_export) {
                        $q->where([
                            'invoiceable_id' => $product_export->id,
                            'invoiceable_type' => ProductExport::class
                        ]);
                    })->orWhere(function ($q) use ($product_export) {
                        $q->where([
                            'billable_id' => $product_export->id,
                            'billable_type' => ProductExport::class
                        ]);
                    });
                });
            } elseif ($borrow_sell) {
                $query1->where(function ($q) use ($borrow_sell) {
                    $q->orWhere(function ($q) use ($borrow_sell) {
                        $q->where([
                            'invoiceable_id' => $borrow_sell->id,
                            'invoiceable_type' => BorrowSell::class
                        ]);
                    })->orWhere(function ($q) use ($borrow_sell) {
                        $q->where([
                            'billable_id' => $borrow_sell->id,
                            'billable_type' => BorrowSell::class
                        ]);
                    });
                });
            }
            $sum_paid = $query1->sum('money_value_exchange');

            $total_debt = $actual_revenue - $sum_paid;

            $query = AccountDetail::query()
                ->with('invoiceable')
                ->where([
                    'contractable_id' => $contractable_id,
                    'contractable_type' => $contractable_type,
                    'type' => 2,
                    'account_id' => 22
                ])
                ->whereHasMorph('invoiceable', [BillIncome::class, BillIncomeReport::class, BillAdjustDept::class],
                    function ($q) use ($payment_due) {
                        $q->whereDate('date_accounting', '>', $payment_due->format('Y-m-d'));
                    });

            if ($product_export) {
                $query->where(function ($q) use ($product_export) {
                    $q->orWhere(function ($q) use ($product_export) {
                        $q->where([
                            'invoiceable_id' => $product_export->id,
                            'invoiceable_type' => ProductExport::class
                        ]);
                    })->orWhere(function ($q) use ($product_export) {
                        $q->where([
                            'billable_id' => $product_export->id,
                            'billable_type' => ProductExport::class
                        ]);
                    });
                });
            } elseif ($borrow_sell) {
                $query->where(function ($q) use ($borrow_sell) {
                    $q->orWhere(function ($q) use ($borrow_sell) {
                        $q->where([
                            'invoiceable_id' => $borrow_sell->id,
                            'invoiceable_type' => BorrowSell::class
                        ]);
                    })->orWhere(function ($q) use ($borrow_sell) {
                        $q->where([
                            'billable_id' => $borrow_sell->id,
                            'billable_type' => BorrowSell::class
                        ]);
                    });
                });
            }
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
     * @param $object
     * @param $contractable_type
     * @param array $products
     * @param $service_items
     * @param bool $decrease_annex_info
     * @return array
     */
    public static function getPrice($object, $contractable_type, $products, $service_items, $decrease_annex_info = false)
    {
        if ($contractable_type === RuleContract::class) {
            $total_product_price = $products->sum(function ($p) {
                return $p->exported_qty * ($p->adjusted_price ?: $p->allocated_price);
            });
        } else {
            $total_product_price = $products->sum(function ($p) {
                return $p->exported_qty * $p->price;
            });
        }

        $total_service_pack = $service_items->sum(function ($i) {
            return $i->exported ? $i->qty * $i->price : 0;
        });

        $total_repair_service = 0;
        $total_other_cost = 0;
        if ($object->costs) {
            foreach ($object->costs as $cost) {
                if ($decrease_annex_info) {
                    $price = $cost->is_decrease ? $cost->price : 0;
                } else {
                    $price = $cost->exported ? $cost->price : 0;
                }

                if ($cost->cost->revenue_calculation) {
                    $total_repair_service += $price;
                } else {
                    $total_other_cost += $price;
                }
            }
        }

        if ($decrease_annex_info) {
            if ($object->delivery_after_annex_discount && $object->delivery_after_annex_discount != ($object->delivery_cost + $object->delivery_cost_extra - $object->delivery_cost_discount)) {
                $delivery_cost = $object->delivery_cost - $object->delivery_after_annex_discount;
            } else {
                $delivery_cost = 0;
            }
        } else {
            if ($object->delivery_after_annex_discount) {
                $delivery_cost = $object->delivery_after_annex_discount + $object->delivery_cost_discount - $object->delivery_cost_extra;
            } else {
                $delivery_cost = $object->delivery_cost;
            }
        }

        return [
            'total' => round($total_product_price + $total_service_pack + $total_repair_service + $total_other_cost + $delivery_cost),
            'product' => round($total_product_price),
            'service_pack' => round($total_service_pack),
            'repair_service' => round($total_repair_service),
            'other_cost' => round($total_other_cost),
            'delivery_cost' => round(floatval($delivery_cost)),
        ];
    }

    /**
     * @param $object
     * @param $contractable_type
     * @param $products
     * @param $service_items
     * @param bool $decrease_annex_info
     * @return array
     */
    public static function getDiscount($object, $contractable_type, $products, $service_items, $decrease_annex_info = false)
    {
        if ($contractable_type === ServiceContract::class) {
            $total_product_discount = $products ? $products->sum(function ($i) {
                return $i->exported_qty * $i->value_discount;
            }) : 0;
        } else {
            if ($contractable_type === RuleContract::class) {
                $total_product_price = $products->sum(function ($p) {
                    return $p->exported_qty * ($p->adjusted_price ?: $p->allocated_price);
                });
            } else {
                $total_product_price = $products->sum(function ($p) {
                    return $p->exported_qty * $p->price;
                });
            }
            $total_product_extra = $products->sum(function ($p) {
                return $p->exported_qty * ($p->value_extra ?: $p->extra_price);
            });
            $total_product_discount = intval($object->cost_after_commission) ? ($object->sale_invoice / $object->cost_after_commission) * ($total_product_price + $total_product_extra) : 0;
        }

        $total_service_pack_discount = $service_items->sum(function ($i) {
            return $i->exported ? $i->qty * $i->value_discount : 0;
        });

        $total_repair_service_discount = 0;
        $total_other_cost_discount = 0;
        if ($object->costs) {
            foreach ($object->costs as $cost) {
                if ($decrease_annex_info) {
                    $value_discount = $cost->is_decrease ? $cost->value_discount : 0;
                } else {
                    $value_discount = $cost->exported ? $cost->value_discount : 0;
                }
                if ($cost->cost->revenue_calculation) {
                    $total_repair_service_discount += $value_discount;
                } else {
                    $total_other_cost_discount += $value_discount;
                }
            }
        }

        if ($decrease_annex_info) {
            if ($object->delivery_after_annex_discount && $object->delivery_after_annex_discount != ($object->delivery_cost + $object->delivery_cost_extra - $object->delivery_cost_discount)) {
                $delivery_cost_discount = $object->delivery_cost_discount;
            } else {
                $delivery_cost_discount = 0;
            }
        } else {
            $delivery_cost_discount = $object->delivery_cost_discount;
        }


        return [
            'total' => $total_product_discount + $total_service_pack_discount + $total_repair_service_discount + $total_other_cost_discount + $delivery_cost_discount,
            'product' => $total_product_discount,
            'service_pack' => $total_service_pack_discount,
            'repair_service' => $total_repair_service_discount,
            'other_cost' => $total_other_cost_discount,
            'delivery_cost' => floatval($delivery_cost_discount),
        ];
    }

    /**
     * @param $object
     * @param array $products
     * @param bool $decrease_annex_info
     * @return array
     */
    public static function getExtra($object, $products, $decrease_annex_info = false)
    {
        $total_product_extra = $products->sum(function ($p) {
            return $p->exported_qty * ($p->value_extra ?: $p->extra_price);
        });
        $total_service_pack_extra = 0;
        $total_repair_service_extra = 0;
        $total_other_cost_extra = 0;
        if ($object->costs) {
            foreach ($object->costs as $cost) {
                if ($decrease_annex_info) {
                    $value_extra = $cost->is_decrease ? $cost->value_extra : 0;
                } else {
                    $value_extra = $cost->exported ? $cost->value_extra : 0;
                }
                if ($cost->cost->revenue_calculation) {
                    $total_repair_service_extra += $value_extra;
                } else {
                    $total_other_cost_extra += $value_extra;
                }
            }
        }
        if ($decrease_annex_info) {
            if ($object->delivery_after_annex_discount && $object->delivery_after_annex_discount  != ($object->delivery_cost + $object->delivery_cost_extra - $object->delivery_cost_discount)) {
                $delivery_cost_extra = $object->delivery_cost_extra;
            } else {
                $delivery_cost_extra = 0;
            }
        } else {
            $delivery_cost_extra = $object->delivery_cost_extra;
        }

        return [
            'total' => $total_product_extra + $total_service_pack_extra + $total_repair_service_extra + $total_other_cost_extra + $delivery_cost_extra,
            'product' => $total_product_extra,
            'service_pack' => $total_service_pack_extra,
            'repair_service' => $total_repair_service_extra,
            'other_cost' => $total_other_cost_extra,
            'delivery_cost' => $delivery_cost_extra,
        ];
    }

    /**
     * @param $object
     * @param $contractable_type
     * @param array $products
     * @param $service_items
     * @param bool $decrease_annex_info
     * @return array
     */
    public static function getDiscountRate($object, $contractable_type, $products, $service_items, $decrease_annex_info = false)
    {
        if ($contractable_type === RuleContract::class) {
            $contract_ids = RuleContractAnnex::query()->where('parent_contract_id', $object->id)->pluck('id')->toArray();
            $contract_ids[] = $object->id;
            $total_product_discount_rate = $products->sum(function ($p) use ($object, $contract_ids) {
                if (intval($p->exported_qty)) {
                    if (count($contract_ids) > 1) {
                        $contract_product = RootContractProduct::query()
                            ->whereIn('contract_id', $contract_ids)
                            ->where([
                                'product_id' => $p['product_id'],
                                'unit_id' => $p['unit_id']
                            ])
                            ->latest()
                            ->first();
                        $price_type = $contract_product->contract->price_type;
                    } else {
                        $price_type = $object->price_type;
                    }
                    $sale_max_percent = Product::getPriceByUnitAndType($p['product_id'], $p['unit_id'], $price_type)->sale_max_percent;
                    return $p->exported_qty * ($p->adjusted_price ?: $p->allocated_price) * $sale_max_percent / 100;
                } else {
                    return 0;
                }
            });
        } else {
            $total_product_discount_rate = $products->sum(function ($p) use ($object, $contractable_type) {
                if ($contractable_type == Contract::class && ($object->type == Contract::HOP_DONG_THANH_LY || $object->type == Contract::DON_HANG_THANH_LY)) {
                    return $p->exported_qty * $p->price * $p->liquidation_sale_max_percent / 100;
                } else {
                    return $p->exported_qty * $p->price * $p->sale_max_percent / 100;
                }
            });
        }

        $total_service_pack_discount_rate = $service_items->sum(function ($i) {
            return $i->exported ? $i->qty * $i->price * $i->sale_max_percent / 100 : 0;
        });

        $total_repair_service_discount_rate = 0;
        $total_other_cost_discount_rate = 0;
        if ($object->costs) {
            foreach ($object->costs as $cost) {
                if ($decrease_annex_info) {
                    $value = $cost->is_decrease ? $cost->price * $cost->sale_max_percent / 100 : 0;
                } else {
                    $value = $cost->exported ? $cost->price * $cost->sale_max_percent / 100 : 0;
                }
                if ($cost->cost->revenue_calculation) {
                    $total_repair_service_discount_rate += $value;
                } else {
                    $total_other_cost_discount_rate += $value;
                }
            }
        }

        if ($decrease_annex_info) {
            if ($object->delivery_after_annex_discount && $object->delivery_after_annex_discount  != ($object->delivery_cost + $object->delivery_cost_extra - $object->delivery_cost_discount)) {
                $delivery_cost = $object->delivery_cost - $object->delivery_after_annex_discount;
                $total_delivery_cost_discount_rate = $delivery_cost + $object->delivery_cost_discount - $object->delivery_cost_extra;
            } else {
                $total_delivery_cost_discount_rate = 0;
            }
        } else {
            if ($object->delivery_after_annex_discount) {
                $total_delivery_cost_discount_rate = $object->delivery_after_annex_discount + $object->delivery_cost_discount - $object->delivery_cost_extra;
            } else {
                $total_delivery_cost_discount_rate = $object->delivery_cost;
            }
        }

        return [
            'total' => round($total_product_discount_rate + $total_service_pack_discount_rate + $total_repair_service_discount_rate + $total_other_cost_discount_rate + $total_delivery_cost_discount_rate),
            'product' => round($total_product_discount_rate),
            'service_pack' => round($total_service_pack_discount_rate),
            'repair_service' => round($total_repair_service_discount_rate),
            'other_cost' => round($total_other_cost_discount_rate),
            'delivery_cost' => round($total_delivery_cost_discount_rate),
        ];
    }

    /**
     * @param $price
     * @param $discount_rate
     * @return array
     */
    public static function getNetPrice($price, $discount_rate)
    {
        $product = $price['product'] - $discount_rate['product'];
        $service_pack = $price['service_pack'] - $discount_rate['service_pack'];
        $repair_service = $price['repair_service'] - $discount_rate['repair_service'];
        $other_cost = $price['other_cost'] - $discount_rate['other_cost'];
        $delivery_cost = max($price['delivery_cost'] - $discount_rate['delivery_cost'], 0);
        return [
            'total' => $product + $service_pack + $repair_service + $other_cost + $delivery_cost,
            'product' => $product,
            'service_pack' => $service_pack,
            'repair_service' => $repair_service,
            'other_cost' => $other_cost,
            'delivery_cost' => $delivery_cost
        ];
    }

    /**
     * @param $object
     * @param array $products
     * @param $service_items
     * @param bool $decrease_annex_info
     * @return int|mixed
     */
    public static function getCapitalCost($object, $products, $service_items, $decrease_annex_info = false)
    {
        $total_product_capital_cost = round($products->sum(function ($p) {
            return $p->lastest_export_price * $p->exported_qty;
        }));

        $total_service_pack_capital_cost = $service_items->sum(function ($i) {
            return $i->exported ? $i->qty * $i->cost_price : 0;
        });

        $total_costs_capital_cost = $object->costs ? $object->costs->sum(function ($c) use ($decrease_annex_info) {
            if ($decrease_annex_info) {
                return $c->is_decrease && $c->exported ? $c->price * $c->coefficient_cost_price / 100 : 0;
            } else {
                return $c->revenue_calculation && $c->exported ? $c->price * $c->coefficient_cost_price / 100 : 0;
            }
        }) : 0;

        return $total_product_capital_cost + $total_service_pack_capital_cost + $total_costs_capital_cost;
    }

    /**
     * Lấy thông tin để hiển thị ở form hỗ trợ hạch toán
     * @param $contract
     * @param $contractable_type
     * @param $support_accounting
     * @param $days_overdue
     * @param bool $calculate_interest
     * @param null $product_export
     * @param null $borrow_sell
     * @param bool $export_info
     * @param bool $decrease_annex_info
     * @param null $receive_percent
     * @return array
     */
    public static function getSettlementInfo(
        $contract,
        $contractable_type,
        $support_accounting,
        $days_overdue,
        $calculate_interest = false,
        $product_export = null,
        $borrow_sell = null,
        $export_info = false,
        $decrease_annex_info = false,
        $receive_percent = null
    )
    {
        $department_approved = $support_accounting->department_approved ?: $support_accounting->department_request;
        // Kiểm tra Nếu không có phụ lục giảm, Phiếu nhập trả lại, Phiếu nhập bán mượn trả lại || là hợp đồng nguyên tắc => trả về giá trị giống với HTHT
        if ($contractable_type != ProjectContract::class && !$decrease_annex_info && (((!$contract->decrease_annexes || !$contract->decrease_annexes->count())
                && !$contract->product_imports()->whereIn('type', [4, 9])->count() && $contractable_type)
            || (($product_export || $borrow_sell) && $export_info))
        ) {
            self::reCalculateDepartment($support_accounting->department_main , $department_approved,
                $support_accounting->sale_commission,
                $support_accounting->department_main->diff, $days_overdue,
                $calculate_interest, $receive_percent, $export_info, $decrease_annex_info);

            // nếu là thông tin theo xuất hàng thì ko cần tính % Thưởng năng suất
            $receive_percent = $support_accounting->department_main->settlement ? $support_accounting->department_main->settlement["receive_percent"] : $support_accounting->department_main->export["receive_percent"];
            foreach ($support_accounting->departments_support as $d) {
                self::reCalculateDepartment($d, $department_approved,
                    $support_accounting->sale_commission, 0, $days_overdue,
                    $calculate_interest, $receive_percent, $export_info, $decrease_annex_info);
            }
            $support_accounting->receive_percent = $receive_percent;
            return $support_accounting;
        }

        $service_items = collect([]);
        if ($contractable_type === ServiceContract::class) {
            $service_items = $contract->items;
        }
        if ($decrease_annex_info) {
            $products = collect([]);
            if ($contractable_type !== ProjectContract::class) {
                foreach ($contract->decrease_annexes as $annex) {
                    $products = $products->merge($annex->products()->get());
                }
            }
            $products = $products->map(function ($product) {
                $product->exported_qty = $product->qty;
                $contract_product = $product->contract_product;
                $product->lastest_export_price = $contract_product->lastest_export_price;
                $product->sale_max_percent = $contract_product->sale_max_percent;
                if (floatval($contract_product->extra_price)) {
                    $product->extra_price = floatval($contract_product->extra_price);
                } elseif (floatval($contract_product->value_extra)) {
                    $product->extra_price = floatval($contract_product->value_extra);
                } elseif (floatval($contract_product->extra_cost)) {
                    $product->extra_price = floatval($contract_product->extra_cost) / $contract_product->root_quantity;
                }
                $product->value_discount = $contract_product->value_discount;
                $product->price = $contract_product->price;
                return $product;
            });

            if ($contractable_type === ServiceContract::class) {
                $contract_items = $contract->items;
                $service_items = collect([]);
                foreach ($contract->decrease_annexes as $annex) {
                    $service_items = $service_items->merge($annex->items()->get());
                }

                $service_items = $service_items->map(function ($item) use ($contract_items) {
                    $item->exported = true;
                    $contract_item = $item->contract_item;
                    if (!$contract_item) {
                        $contract_item = $contract_items->filter(function($c_item) use ($item) {
                            return $c_item->service_id == $item->service_id;
                        })->first();
                    }
                    $item->value_discount = $contract_item ? $contract_item->price - $item->price : 0;
                    $item->price = $contract_item->price ?? 0;
                    $item->sale_max_percent = $contract_item->sale_max_percent ?? 0;
                    return $item;
                });
            }
        } elseif ($product_export) {
            $product_import_requests = ProductImportRequest::query()
                ->where([
                    'product_export_request_id' => $product_export->product_export_request_id,
                    'type' => 4
                ])
                ->get();
            $product_returned = [];
            foreach ($product_import_requests as $product_import_request) {
                $details = $product_import_request->warehouse_import_request->warehouse_import->product_import->products ?? [];
                foreach ($details as $detail) {
                    if (!isset($product_returned[$detail->product_id])) $product_returned[$detail->product_id] = 0;
                    $product_returned[$detail->product_id] += $detail->qty;
                }
            }
            $products = $product_export->products()->get()->map(function ($product) use ($product_returned) {
                $product->returned_qty = $product_returned[$product->product_id] ?? 0;
                $product->exported_qty = $product->lot->qty - $product->returned_qty;
                return $product;
            });
        } elseif ($borrow_sell) {
            $product_import_requests = ProductImportRequest::query()
                ->where([
                    'borrow_sell_request_id' => $borrow_sell->borrow_sell_request_id,
                    'type' => 9
                ])
                ->get();
            $product_returned = [];
            foreach ($product_import_requests as $product_import_request) {
                $details = $product_import_request->warehouse_import_request->warehouse_import->product_import->products ?? [];
                foreach ($details as $detail) {
                    $product_returned[$detail->product_id] = $detail->qty;
                }
            }
            $products = $borrow_sell->products()->get()->map(function ($product) use ($product_returned) {
                $product->returned_qty = $product_returned[$product->product_id] ?? 0;
                $product->exported_qty = $product->qty - $product->returned_qty;
                return $product;
            });
        } else {
            $products = $contract->final_products()->get(); // dùng $contract->final_products() thay cho $contract->final_products để đảm bảo dữ liệu đúng như trong db đang lưu
        }

        if ($export_info) {
            $products = $products->map(function ($product) {
                $product->exported_qty += ($product->returned_qty ?: 0); // nếu ko dùng $contract->final_products() ở trên, thì chỗ này ghi gọi lại thông tin hạch toán lần 2, trường exported_qty sẽ ko đúng
                $product->exported_qty = min($product->exported_qty, $product->quantity ?: $product->qty); // số lượng hàng xuất ko thể vượt quá số lượng hàng trên hợp đồng
                $product->exported_qty = $product->exported_qty ?: 0;
                return $product;
            });
        }

        $price = self::getPrice($contract, $contractable_type, $products, $service_items, $decrease_annex_info);
        $extra = self::getExtra($contract, $products, $decrease_annex_info);
        $discount = self::getDiscount($contract, $contractable_type, $products, $service_items, $decrease_annex_info);
        $discount_rate = self::getDiscountRate($contract, $contractable_type, $products, $service_items, $decrease_annex_info);
        $net_price = self::getNetPrice($price, $discount_rate);
        $capital_cost = 0;
        $current_user = Auth::user();
        if ($current_user->isRole('Giám đốc')) {
            $capital_cost = self::getCapitalCost($contract, $service_items, $products);
        }

        $total_before_vat = $price['total'] + $extra['total'] - $discount['total'];
        $total_before_vat_percent = $price['total'] ? $total_before_vat / $price['total'] * 100 : 0;
        $before_vat = [
            'total' => $total_before_vat,
            'percent' => $total_before_vat_percent,
            'product' => $price['product'] + $extra['product'] - $discount['product'],
            'service_pack' => $price['service_pack'] + $extra['service_pack'] - $discount['service_pack'],
            'repair_service' => $price['repair_service'] + $extra['repair_service'] - $discount['repair_service'],
            'other_cost' => $price['other_cost'] + $extra['other_cost'] - $discount['other_cost'],
            'delivery_cost' => $price['delivery_cost'] + $extra['delivery_cost'] - $discount['delivery_cost'],
        ];

        $commission_cost_percent = $contract->commission_cost_percent;
        $commission_cost_reduce = round($extra['total'] * $commission_cost_percent / 100);
        $vat_extra_cost = round($contract->vat_extra_cost_percent * $extra['total'] / 100);
        $take_from_extra = $vat_extra_cost + $commission_cost_reduce;

        $customer_extra_cost = $extra['total'] - $take_from_extra;
        $commission_cost = round($commission_cost_percent * ($before_vat['product'] + $before_vat['service_pack'] + $before_vat['repair_service']) / 100);
        $customer_cost = $customer_extra_cost + $commission_cost;
        $cost_for_market_development = $before_vat['total'] - $before_vat['other_cost'] - $before_vat['delivery_cost'];
        $employee_get_before_market_development = $before_vat['total'] - $net_price['total'] - $commission_cost - $extra['total'] + $commission_cost_reduce;

        $market_development_cost = round($support_accounting->market_development_percent * $cost_for_market_development / 100);
        $market_development_tax = round($support_accounting->cptt_tax * $market_development_cost / 100);
        $employee_get_before_tndn = $employee_get_before_market_development - round($support_accounting->market_development_percent * $cost_for_market_development / 100);
        $cost_for_tndn = $before_vat['total'] - $extra['total'] - $net_price['total'];
        if (intval($contract->vat_percent) && $cost_for_tndn > 0 && $cost_for_tndn >= $employee_get_before_tndn) {
            $tndn = round($cost_for_tndn * $support_accounting->tndn_tax / 100);
        } else {
            $tndn = 0;
        }

        if ($employee_get_before_tndn <= 0) {
            $employee_get = $employee_get_before_tndn;
        } else {
            $employee_get = $employee_get_before_tndn - $tndn;
        }

        $gain_from_contract = $before_vat['total'] - $customer_cost - $market_development_cost;
        if ($employee_get >= 0) {
            $gain_from_contract -= $employee_get;
        }
        $sale_commission = $net_price['product'] + $net_price['service_pack'] + $net_price['repair_service'];
        if ($employee_get < 0) {
            $sale_commission += $employee_get;
        }
        $diff = max($employee_get, 0);

        self::reCalculateDepartment($support_accounting->department_main, $department_approved,
            $sale_commission, $diff, $days_overdue,
            $calculate_interest, $receive_percent, $export_info, $decrease_annex_info);
        $receive_percent = $support_accounting->department_main->settlement ? $support_accounting->department_main->settlement["receive_percent"] : $support_accounting->department_main->export["receive_percent"];
        foreach ($support_accounting->departments_support as $d) {
            self::reCalculateDepartment($d, $department_approved, $sale_commission, $diff,
                $days_overdue, $calculate_interest,
                $receive_percent, $export_info, $decrease_annex_info);
        }
        if ($export_info) {
            $total_commission_get = $support_accounting->department_main->export['commission_get'];
            foreach ($support_accounting->departments_support as $d) {
                $total_commission_get += $d->export['commission_get'];
            }
        } elseif ($decrease_annex_info) {
            $total_commission_get = $support_accounting->department_main->annex['commission_get'];
            foreach ($support_accounting->departments_support as $d) {
                $total_commission_get += $d->export['commission_get'];
            }
        } else {
            $total_commission_get = $support_accounting->department_main->settlement['commission_get'];
            foreach ($support_accounting->departments_support as $d) {
                $total_commission_get += $d->settlement['commission_get'];
            }
        }

        $gross_profit = $gain_from_contract - $capital_cost - $support_accounting->total_contract_execution_costs - $total_commission_get - $vat_extra_cost - $tndn;
        $gross_profit_tax = $before_vat['total'] - $capital_cost - $support_accounting->total_contract_execution_costs - $extra['total'];
        $contract_tndn = $gross_profit_tax * $support_accounting->tndn_tax / 100 - $vat_extra_cost;
        $interest_after_tax = $gross_profit - $contract_tndn - $total_commission_get;
        $effective_performance_of_contract = $net_price['total'] ? $interest_after_tax / $net_price['total'] * 100 : 0;
        $data = [
            'price' => $price,
            'extra' => $extra,
            'discount' => $discount,
            'before_vat' => $before_vat,
            'discount_rate' => $discount_rate,
            'net_price' => $net_price,
            'commission_cost' => $commission_cost,
            'commission_cost_percent' => $commission_cost_percent,
            'take_from_extra' => $take_from_extra,
            'vat_extra_cost_percent' => $contract->vat_extra_cost_percent,
            'vat_extra_cost' => $vat_extra_cost,
            'commission_cost_reduce' => $commission_cost_reduce,
            'customer_extra_cost' => $customer_extra_cost,
            'customer_cost' => $customer_cost,
            'market_development_percent' => $support_accounting->market_development_percent,
            'market_development_cost' => $market_development_cost,
            'tndn_tax' => $support_accounting->tndn_tax,
            'tndn' => $tndn,
            'cptt_tax' => $support_accounting->cptt_tax,
            'market_development_tax' => $market_development_tax,
            'employee_get_before_tndn' => $employee_get_before_tndn,
            'employee_get' => $employee_get,
            'gain_from_contract' => $gain_from_contract,
            'sale_commission' => $sale_commission,
            'commission_get_percent' => $support_accounting->commission_get_percent,
            'commission_get' => $total_commission_get,
            'capital_cost' => $capital_cost,
            'total_contract_execution_costs' => $support_accounting->total_contract_execution_costs,
            'contract_execution_costs' => $support_accounting->contract_execution_costs,
            'gross_profit' => $gross_profit,
            'gross_profit_tax' => $gross_profit_tax,
            'contract_tndn' => $contract_tndn,
            'interest_after_tax' => $interest_after_tax,
            'effective_performance_of_contract' => $effective_performance_of_contract,
            'receive_percent' => $receive_percent
        ];

        $serialize = ['price', 'discount', 'extra', 'discount_rate', 'net_price', 'before_vat'];
        foreach ($serialize as $str) {
            foreach ($data[$str] as $key => $value) {
                $key = $str . '_' . $key;
                $data[$key] = $value;
            }
            unset($data[$str]);
        }
        return $data;
    }

    /**
     * @param $settlement_contract
     * @return mixed
     */
    public static function getDataForShow($settlement_contract)
    {
        $support_accounting = $settlement_contract->contractable->support_accounting();

        if ($settlement_contract->product_export_id) {
            $support_accounting = $support_accounting->where('product_export_id',
                $settlement_contract->product_export_id);
        }
        $support_accounting = $support_accounting->first();

        $details = SettlementContractDetail::query()->where('settlement_contract_id', $settlement_contract->id)->get();
        $export_detail = $settlement_detail = $annex_detail = null;
        foreach ($details as $detail) {
            if ($detail->type == 1) {
                $export_detail = $detail;
            } elseif ($detail->type == 2) {
                $settlement_detail = $detail;
            } else {
                $annex_detail = $detail;
            }
        }
        $department_main = $support_accounting->department_main;
        $department_main->month_amount = $department_main->month_percent * $department_main->commission_sale / 100;
        $department_main->after_commission_amount = $department_main->after_commission_percent * $department_main->commission_sale / 100;

        $export_detail->department_main->month_amount = $export_detail->department_main->month_percent * $export_detail->department_main->commission_sale / 100;
        $export_detail->department_main->after_commission_amount = $export_detail->department_main->after_commission_percent * $export_detail->department_main->commission_sale / 100;
        $export_detail->department_main->total_commission_get_diff = $export_detail->department_main->diff + $export_detail->department_main->month_amount + $export_detail->department_main->after_commission_amount;

        $settlement_detail->department_main->month_amount = $settlement_detail->department_main->month_percent * $settlement_detail->department_main->commission_sale / 100;
        $settlement_detail->department_main->after_commission_amount = $settlement_detail->department_main->after_commission_percent * $settlement_detail->department_main->commission_sale / 100;
        $settlement_detail->department_main->commission_get = $settlement_detail->department_main->month_amount + $settlement_detail->department_main->after_commission_amount;

        if ($annex_detail) {
            $annex_detail->department_main->month_amount = $annex_detail->department_main->month_percent * $annex_detail->department_main->commission_sale / 100;
            $annex_detail->department_main->after_commission_amount = $annex_detail->department_main->after_commission_percent * $annex_detail->department_main->commission_sale / 100;
            $annex_detail->department_main->total_commission_get_diff = $annex_detail->department_main->diff + $annex_detail->department_main->month_amount + $annex_detail->department_main->after_commission_amount;

        }

        foreach ($department_main->employees as $k => $employee) {
            $employee->export_commission_sale = $export_detail->department_main->employees[$k]->commission_sale;
            $employee->settlement_commission_sale = $settlement_detail->department_main->employees[$k]->commission_sale;
            $employee->annex_commission_sale = $annex_detail ? $annex_detail->department_main->employees[$k]->commission_sale : 0;
        }
        $department_main->export = $export_detail->department_main;
        $department_main->settlement = $settlement_detail->department_main;
        $department_main->annex = $annex_detail ? $annex_detail->department_main : null;

        foreach ($support_accounting->departments_support as $key => $d) {
            $d->month_amount = $d->month_percent * $d->commission_sale / 100;
            $d->after_commission_amount = $d->after_commission_percent * $d->commission_sale / 100;

            $export_detail->departments_support[$key]->month_amount = $export_detail->departments_support[$key]->month_percent * $export_detail->departments_support[$key]->commission_sale / 100;
            $export_detail->departments_support[$key]->after_commission_amount = $export_detail->departments_support[$key]->after_commission_percent * $export_detail->departments_support[$key]->commission_sale / 100;
            $d->export = $export_detail->departments_support[$key];

            $settlement_detail->departments_support[$key]->month_amount = $settlement_detail->departments_support[$key]->month_percent * $settlement_detail->departments_support[$key]->commission_sale / 100;
            $settlement_detail->departments_support[$key]->after_commission_amount = $settlement_detail->departments_support[$key]->after_commission_percent * $settlement_detail->departments_support[$key]->commission_sale / 100;
            $d->settlement = $settlement_detail->departments_support[$key];

            if ($annex_detail) {
                $annex_detail->departments_support[$key]->month_amount = $annex_detail->departments_support[$key]->month_percent * $annex_detail->departments_support[$key]->commission_sale / 100;
                $annex_detail->departments_support[$key]->after_commission_amount = $annex_detail->departments_support[$key]->after_commission_percent * $annex_detail->departments_support[$key]->commission_sale / 100;
                $d->annex = $annex_detail->departments_support[$key];
            }

            foreach ($d->employees as $k => $employee) {
                $employee->export_commission_sale = $export_detail->departments_support[$key]->employees[$k]->commission_sale;
                $employee->settlement_commission_sale = $settlement_detail->departments_support[$key]->employees[$k]->commission_sale;
                $employee->annex_commission_sale = $annex_detail ? $annex_detail->departments_support[$key]->employees[$k]->commission_sale : 0;
            }
        }

        list($amount_calculate_interest, $dates) = self::getAmountCalculateInterest($settlement_contract->contractable_id,
            $settlement_contract->contractable_type, $settlement_contract->payment_due_date,
            $settlement_contract->latest_payment_date,
            $settlement_contract->actual_amount, $settlement_contract->product_export);

        $data = $settlement_contract->toArray();
        $data['days_calculate_interest'] = $dates;
        $data["export_info"] = $export_detail->toArray();
        $data["annex_info"] = $annex_detail ? $annex_detail->toArray() : null;
        $data["settlement_info"] = $settlement_detail->toArray();
        $data["support_accounting"] = $support_accounting->toArray();
        $data["receive_percent"] = $settlement_detail->department_main->receive_percent;
        if (!$settlement_contract->employee_name) {
            $data['employee_name'] = $settlement_contract->contractable->employee_create->info->fullname;
        }
        if (!$settlement_contract->department_name) {
            $data['department_name'] = $settlement_contract->contractable->employee_create->info->department->name ?? '';
        }
        return $data;
    }

    /**
     * @param $department
     * @param $department_approved
     * @param $sale_commission
     * @param $diff
     * @param $days_overdue
     * @param $calculate_interest
     * @param null $receive_percent
     * @param bool $export_info
     * @param bool $decrease_annex_info
     * @return void
     */
    public static function reCalculateDepartment(
        $department,
        $department_approved,
        $sale_commission,
        $diff,
        $days_overdue,
        $calculate_interest,
        $receive_percent = null,
        $export_info = false,
        $decrease_annex_info = false
    )
    {
        $regulation = $department->regulation;
        $regulation['month_percent'] = $department_approved->month_percent;
        $regulation['after_commission_percent'] = $department_approved->after_commission_percent;
        $regulation['employee_percent'] = $department_approved->diff_employee_percent;
        $regulation['part_percent'] = $department_approved->diff_part_lead_percent;
        $regulation['department_percent'] = $department_approved->diff_department_lead_percent;

        if (!$receive_percent) {
            $receive_percent = self::getReceivePercent($regulation, $days_overdue, $calculate_interest);
        }
        $department->month_amount = $department->month_percent * $department->commission_sale / 100;
        $department->after_commission_amount = $department->after_commission_percent * $department->commission_sale / 100;

        $commission_sale = $sale_commission * $department->commission_sale_percent / 100;
        $month_amount = $regulation['month_percent'] * $commission_sale / 100;
        $after_commission_amount = $regulation['after_commission_percent'] * $commission_sale / 100;
        $employee_percent = $regulation['employee_percent'];
        $part_percent = $regulation['part_percent'];
        $department_percent = $regulation['department_percent'];
        $settlement = [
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
            'month_employee_amount' => $employee_percent * $month_amount / 100,
            'month_part_lead_percent' => $part_percent,
            'month_part_lead_amount' => $part_percent * $month_amount / 100,
            'month_department_lead_percent' => $department_percent,
            'month_department_lead_amount' => $department_percent * $month_amount / 100,

            'after_settlement_employee_percent' => $employee_percent,
            'after_settlement_employee_amount' => $employee_percent * $after_commission_amount / 100,
            'after_settlement_part_lead_percent' => $part_percent,
            'after_settlement_part_lead_amount' => $part_percent * $after_commission_amount / 100,
            'after_settlement_department_lead_percent' => $department_percent,
            'after_settlement_department_lead_amount' => $department_percent * $after_commission_amount / 100,
            "total_commission_get_diff" => $month_amount + $after_commission_amount + $diff,
            "diff" => $diff,
            "diff_employee_percent" => $employee_percent,
            "diff_part_lead_percent" => $part_percent,
            "diff_department_lead_percent" => $department_percent,
            "diff_employee_amount" => round($employee_percent * $diff / 100),
            "diff_part_lead_amount" => round($part_percent * $diff / 100),
            "diff_department_lead_amount" => round($department_percent * $diff / 100),

            'risk_fund_percent' => $department->risk_fund_percent,
            'risk_fund_amount' => $department->risk_fund_percent * $commission_sale / 100,
            'regulation_id' => $department->regulation_id
        ];
        if ($export_info) {
            $department->export = $settlement;
        } elseif ($decrease_annex_info) {
            $department->annex = $settlement;
        } else {
            $department->settlement = $settlement;
        }

        foreach ($department->employees as $employee) {
            if ($export_info) {
                $employee->export_commission_sale = $commission_sale * $employee->commission_sale_percent / 100;
            } elseif ($decrease_annex_info) {
                $employee->annex_commission_sale = $commission_sale * $employee->commission_sale_percent / 100;
            } else {
                $employee->settlement_commission_sale = $commission_sale * $employee->commission_sale_percent / 100;
            }
        }
    }

    /**
     * @param $regulation
     * @param $diff_days
     * @param $calculate_interest
     * @return int
     */
    public static function getReceivePercent($regulation, $diff_days, $calculate_interest)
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
     * Tính toán lại thông tin hạch toán và lưu vào bảng
     * @param $settlement_contract
     * @param $request
     * @return void
     */
    public static function processAccounting($settlement_contract, $request)
    {
        $product_export = null;
        if ($settlement_contract->product_export_request_id) {
            $product_export = ProductExport::query()
                ->where('product_export_request_id', $settlement_contract->product_export_request_id)
                ->firstOrFail();
        }
        $borrow_sell = null;
        if ($settlement_contract->borrow_sell_request_id) {
            $borrow_sell = BorrowSell::query()
                ->where('borrow_sell_request_id', $settlement_contract->borrow_sell_request_id)
                ->firstOrFail();
        }

        $contractable = $settlement_contract->contractable;
        if ($product_export) {
            $support_accounting = SupportAccounting::query()
                ->where([
                    'contractable_id' => $contractable->id,
                    'contractable_type' => Contract::class,
                    'product_export_id' => $product_export->id
                ])
                ->with([
                    'department_main.employees',
                    'department_main.regulation',
                    'departments_support.regulation',
                    'departments_support.employees',
                    'department_approved'
                ])
                ->first();

            $contractable_type = RuleContract::class;
        } elseif ($borrow_sell) {
            $support_accounting = SupportAccounting::query()
                ->where([
                    'contractable_id' => $contractable->id,
                    'contractable_type' => Contract::class,
                    'borrow_sell_id' => $borrow_sell->id
                ])
                ->with([
                    'department_main.employees',
                    'department_main.regulation',
                    'departments_support.regulation',
                    'departments_support.employees',
                    'department_approved'
                ])
                ->first();

            $contractable_type = RuleContract::class;
        } else {
            $contractable_type = $settlement_contract->contractable_type;
            $support_accounting = $contractable->support_accounting;
        }

        $receive_percent = $request->receive_percent;
        $month_percent = $request->settlement_month_percent;
        $after_commission_percent = $request->settlement_after_commission_percent;
        $tndn_extra = $request->tndn_extra;
        $tndn_extra_option = $request->tndn_extra_option;

        // lưu thông tin theo xuất hàng
        $export_detail = self::saveSettlementContractDetail($contractable, $contractable_type, $support_accounting,
            $settlement_contract, $product_export, $borrow_sell, true, false, $receive_percent, $month_percent,
            $after_commission_percent);
        // lưu thông tin theo quyết toán
        $settlement_detail = self::saveSettlementContractDetail($contractable, $contractable_type, $support_accounting,
            $settlement_contract, $product_export, $borrow_sell, false, false, $receive_percent, $month_percent,
            $after_commission_percent);
        // lưu thông tin phụ lục giảm
        $receive_percent = 100;
        $month_percent = null;
        $annex_detail = self::saveSettlementContractDetail($contractable, $contractable_type, $support_accounting,
            $settlement_contract, $product_export, $borrow_sell, false, true, $receive_percent, $month_percent,
            $after_commission_percent);
        // xử lý hạch toán
        SettlementContractAccountingService::handle($settlement_contract, $export_detail, $annex_detail, $settlement_detail,
            $support_accounting, $contractable->customer_id, $product_export, $borrow_sell, $tndn_extra, $tndn_extra_option);
    }

    /**
     * @param $contractable
     * @param $contractable_type
     * @param $support_accounting
     * @param $settlement_contract
     * @param $product_export
     * @param $borrow_sell
     * @param $export_info
     * @param $decrease_annex_info
     * @param $receive_percent
     * @param $month_percent
     * @param $after_commission_percent
     * @return SettlementContractDetail
     */
    public static function saveSettlementContractDetail(
        $contractable,
        $contractable_type,
        $support_accounting,
        $settlement_contract,
        $product_export,
        $borrow_sell,
        $export_info,
        $decrease_annex_info,
        $receive_percent,
        $month_percent,
        $after_commission_percent
    )
    {
        $settlement_info = self::getSettlementInfo($contractable, $contractable_type,
            $support_accounting, $settlement_contract->days_overdue, $settlement_contract->calculate_interest,
            $product_export, $borrow_sell, $export_info, $decrease_annex_info, $receive_percent);

        if ($settlement_info instanceof SupportAccounting) {
            $settlement_info = $settlement_info->toArray();
        }

        $settlement_info = array_merge($settlement_info, [
            "settlement_contract_id" => $settlement_contract->id,
            "contractable_id" => $settlement_contract->contractable_id,
            "contractable_type" => $settlement_contract->contractable_type,
            "type" => $export_info ? 1 : ($decrease_annex_info ? 3 : 2)
        ]);
        $detail = new SettlementContractDetail();
        $detail->fill($settlement_info);
        $detail->save();

        // lưu thông tin phòng thực hiện và phòng hỗ trợ
        self::saveDepartment($settlement_contract, $detail, $support_accounting->department_main, $receive_percent,
            $month_percent,
            $after_commission_percent, $export_info, $decrease_annex_info);
        foreach ($support_accounting->departments_support as $department) {
            self::saveDepartment($settlement_contract, $detail, $department, $receive_percent, $month_percent,
                $after_commission_percent, $export_info, $decrease_annex_info);
        }
        return $detail;
    }

    /**
     * @param $settlement_contract
     * @param $settlement_contract_detail
     * @param $department
     * @param $receive_percent
     * @param $month_percent
     * @param $after_commission_percent
     * @param $export_info
     * @param $decrease_annex_info
     */
    public static function saveDepartment(
        $settlement_contract,
        $settlement_contract_detail,
        $department,
        $receive_percent,
        $month_percent,
        $after_commission_percent,
        $export_info,
        $decrease_annex_info
    )
    {
        if ($export_info) {
            $data = $department->export;
        } elseif ($decrease_annex_info) {
            $data = $department->annex;
        } else {
            $data = $department->settlement;
        }

        // tính lại theo % Thưởng năng suất trước khi lưu
        $data['month_percent'] = $month_percent ?: $data['month_percent'];
        $data['after_commission_percent'] = $after_commission_percent ?: $data['after_commission_percent'] * $receive_percent / 100;
        $data['commission_get_percent'] = $data['month_percent'] + $data['after_commission_percent'];
        $month_amount = ($data['month_percent'] * $data['commission_sale'] / 100);
        $data['month_amount'] = $month_amount;
        $after_commission_amount = ($data['after_commission_percent'] * $data['commission_sale'] / 100);
        $data['after_commission_amount'] = $after_commission_amount;
        $data['commission_get'] = $month_amount + $after_commission_amount;
        $employee_percent = $data['diff_employee_percent'];
        $part_percent = $data['diff_part_lead_percent'];
        $department_percent = $data['diff_department_lead_percent'];
        $data['month_employee_amount'] = $employee_percent * $month_amount / 100;
        $data['month_part_lead_amount'] = $part_percent * $month_amount / 100;
        $data['month_department_lead_amount'] = $department_percent * $month_amount / 100;
        $data['after_settlement_employee_amount'] = $employee_percent * $after_commission_amount / 100;
        $data['after_settlement_part_lead_amount'] = $part_percent * $after_commission_amount / 100;
        $data['after_settlement_department_lead_amount'] = $department_percent * $after_commission_amount / 100;
        $data['total_commission_get_diff'] = $data['diff'] + $data['commission_get'];

        $data['settlement_contract_id'] = $settlement_contract->id;
        $data['settlement_contract_detail_id'] = $settlement_contract_detail->id;
        $data['receive_percent'] = $receive_percent;
        $d = new SettlementContractDepartment();
        $d->fill($data);
        $d->save();

        foreach ($department->employees as $employee) {
            $e = new SettlementContractEmployee();
            $e->fill([
                "settlement_contract_id" => $settlement_contract->id,
                "settlement_contract_department_id" => $d->id,
                "contractable_id" => $settlement_contract->contractable_id,
                "contractable_type" => $settlement_contract->contractable_type,

                "employee_id" => $employee["employee_id"],
                "employee_name" => $employee["employee_name"],
                "employee_code" => $employee["employee_code"],
                "is_main" => $employee['is_main'],
                "commission_sale_percent" => $employee["commission_sale_percent"],
                "commission_sale" => $export_info ? $employee["export_commission_sale"] : ($decrease_annex_info ? $employee["annex_commission_sale"] : $employee["settlement_commission_sale"]),
                "part_id" => $employee["part_id"]
            ]);
            $e->save();
        }
    }

    /**
     * @param $contractable_id
     * @param $contractable_type
     * @param $calculate_interest
     * @param null $product_export_request_id
     * @param null $borrow_sell_request_id
     * @param bool $get_accounting
     * @return array
     */
    public static function getDataForSettlementContract(
        $contractable_id,
        $contractable_type,
        $calculate_interest,
        $product_export_request_id = null,
        $borrow_sell_request_id = null,
        bool $get_accounting = true
    )
    {

        if ($contractable_type === ServiceContract::class) {
            $contract = ServiceContract::query()
                ->with('employee_create.info.department', 'customer')
                ->where('id', $contractable_id)
                ->firstOrFail();
        } elseif ($contractable_type === ProjectContract::class) {
            $contract = ProjectContract::query()
                ->with('employee_create.info.department', 'customer')
                ->where('id', $contractable_id)
                ->firstOrFail();
        } else {
            $contract = Contract::query()
                ->with('employee_create.info.department', 'customer')
                ->where('id', $contractable_id)
                ->firstOrFail();

            if ($contract->type == Contract::HOP_DONG_NGUYEN_TAC && !$product_export_request_id && !$borrow_sell_request_id) {
                return [false, "Vui lòng chọn 1 phiếu yêu cầu xuất hàng hoặc yêu cầu xuất bán hàng mượn."];
            }
        }

        $product_export = null;
        if ($product_export_request_id) {
            $product_export = ProductExport::query()
                ->where('product_export_request_id', $product_export_request_id)
                ->firstOrFail();
        }
        $borrow_sell = null;
        if ($borrow_sell_request_id) {
            $borrow_sell = BorrowSell::query()
                ->where('borrow_sell_request_id', $borrow_sell_request_id)
                ->firstOrFail();
        }
        list($status, $message) = self::canCreateSettlementContract($contract, $contractable_id, $contractable_type,
            $product_export, $borrow_sell);
        if ($status) {
            $result = $contract->toArray();
            $result['product_export_id'] = $product_export ? $product_export->id : null;
            $result['product_export_code'] = $product_export ? $product_export->code : null;
            $result['borrow_sell_id'] = $borrow_sell ? $borrow_sell->id : null;
            $result['borrow_sell_code'] = $borrow_sell ? $borrow_sell->code : null;
            $result['customer_code'] = $contract->customer->code;
            $result['employee_name'] = $contract->employee_create->info->fullname;
            $result['department_name'] = $contract->employee_create->info->department->name ?? '';
            $result['actual_revenue'] = self::getActualRevenue($contract->id,
                $contractable_type, $product_export, $borrow_sell);
            $result['actual_amount'] = self::getActualAmount($contract->id,
                $contractable_type, $product_export, $borrow_sell);

            $handover_date = self::getHandoverDate($contract, $product_export, $borrow_sell);
            if (!$handover_date) {
                return [false, "Không tìm thấy ngày bàn giao nghiệm thu cho hợp đồng này.."];
            }
            $result["handover_date"] = $handover_date->format('Y-m-d');

            $payment_due_date = self::getPaymentDue($contract, $contractable_type, $product_export, $borrow_sell);
            $result['payment_due_date'] = $payment_due_date ? $payment_due_date->format('Y-m-d') : null;
            $latest_payment_date = self::getLatestPaymentDate($contract, $contractable_type, $product_export,
                $borrow_sell);
            if (!$latest_payment_date) {
                return [false, "Không tìm thấy ngày thanh toán gần nhất cho hợp đồng này."];
            }
            list($amount_calculate_interest, $dates) = self::getAmountCalculateInterest($contract->id,
                $contractable_type, $payment_due_date, $latest_payment_date, $result['actual_amount'], $product_export,
                $borrow_sell);
            $result['amount_calculate_interest'] = $amount_calculate_interest;
            $result['days_calculate_interest'] = $dates;
            $result['latest_payment_date'] = $latest_payment_date->format('Y-m-d');
            $result['days_overdue'] = self::getDaysOverdue($latest_payment_date, $handover_date);
            $result['number_days_calculate_interest'] = self::getDaysOverdue($latest_payment_date, $payment_due_date);
            if ($get_accounting) {
                if ($product_export) {
                    $support_accounting = SupportAccounting::query()
                        ->where([
                            'contractable_id' => $contractable_id,
                            'contractable_type' => Contract::class,
                            'product_export_id' => $product_export->id
                        ])
                        ->with([
                            'department_main.employees',
                            'department_main.regulation',
                            'departments_support.regulation',
                            'departments_support.employees',
                            'department_approved'
                        ])
                        ->first();

                    $contractable_type = RuleContract::class;
                } elseif ($borrow_sell) {
                    $support_accounting = SupportAccounting::query()
                        ->where([
                            'contractable_id' => $contractable_id,
                            'contractable_type' => Contract::class,
                            'borrow_sell_id' => $borrow_sell->id
                        ])
                        ->with([
                            'department_main.employees',
                            'department_main.regulation',
                            'departments_support.regulation',
                            'departments_support.employees',
                            'department_approved'
                        ])
                        ->first();
                    $contractable_type = RuleContract::class;
                } elseif ($contractable_type == ProjectContract::class) {
                    $support_accounting = $contract->support_accounting;
                } else {
                    $support_accounting = $contract->support_accounting;
                }

                if (!$support_accounting) {
                    return [false, "Không thể tạo form quyết toán cho hợp đồng này vì không có hỗ trợ hạch toán"];
                }
                $result['export_info'] = self::getSettlementInfo($contract, $contractable_type,
                    $support_accounting, $result['days_overdue'], $calculate_interest, $product_export, $borrow_sell,
                    true);
                $result['receive_percent'] = $result['export_info']['receive_percent'];

                $result['annex_info'] = self::getSettlementInfo($contract, $contractable_type,
                    $support_accounting, $result['days_overdue'], $calculate_interest, $product_export, $borrow_sell, false, true);

                $result['settlement_info'] = self::getSettlementInfo($contract, $contractable_type,
                    $support_accounting, $result['days_overdue'], $calculate_interest, $product_export, $borrow_sell);
                $result['support_accounting'] = $support_accounting;

            }
            return [true, $result];
        } else {
            return [
                $status,
                $message
            ];
        }
    }
}
