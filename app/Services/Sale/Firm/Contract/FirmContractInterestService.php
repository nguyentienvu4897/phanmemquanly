<?php


namespace App\Services\Sale\Firm\Contract;

use App\Model\Accounting\AccountDetail;
use App\Model\IncomeExpenditure\BillAdjustDept;
use App\Model\IncomeExpenditure\BillIncome;
use App\Model\IncomeExpenditure\BillIncomeReport;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductImport;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class FirmContractInterestService
{
    public function getData ($id) {
        $contract_signed = $this->getContractSigned($id);
        $contract_handled = $this->getContractHandle($id);
        $payment_discount = $this->getPaymentAndDiscount($id);
        $payment_within_due_date = $this->getPaymentAndDiscount($id, $contract_handled['payment_overdue_date']);
        $payment_interest = $this->getPaymentInterest($id);
        return [
            'contract_signed' => $contract_signed,
            'contract_handled' => $contract_handled,
            'payment_discount' => $payment_discount,
            'payment_within_due_date' => $payment_within_due_date,
            'payment_interest' => $payment_interest,
        ];
    }

    public function getContractSigned ($id)
    {
        $firm_contract = FirmContract::query()->find($id);
        $addition_contracts = $firm_contract->addition_annexes;
        $annexs = $firm_contract->annexs;

        $all_contracts = collect();
        $all_contracts = $all_contracts->merge([$firm_contract])->merge($addition_contracts)->merge($annexs);
        $result = [];
        foreach ($all_contracts as $contract) {
            $item = [
                'type_name' => FirmContract::TITLE[$contract->type],
                'type' => $contract->type,
                'id' => $contract->id,
                'code' => $contract->code,
                'approved_time' => $contract->approved_time,
                'total_after_vat' => $contract->total_after_vat
            ];
            array_push($result, $item);
        }
        return $result;
    }

    public function getContractHandle ($id)
    {
        $ac = AccountDetail::query()->select([DB::raw('SUM(money_value_exchange) as debt')])
        ->where('account_id', 22)
        ->whereIn('invoiceable_type', [ProductExport::class, ProductImport::class, BorrowSell::class])
        ->where('contractable_type', FirmContract::class)
        ->where('contractable_id', $id)
        ->where('type', 1)
        ->first();

        $firm_contract = FirmContract::query()->find($id);


        return [
            'total_amount' => $ac->debt,
            'handover_date' => $firm_contract->handover_date,
            'payment_overdue_date' => $firm_contract->payment_overdue_date
        ];
    }

    public function getPaymentAndDiscount ($id, $payment_overdue_date = null)
    {
        $acs = AccountDetail::query()
        ->with(['invoiceable'])
        ->select([
            'invoiceable_id',
            'invoiceable_type',
            'invoiceable_date_accounting',
            'accounting_note',
            'money_value_exchange'
        ])
        ->where('account_id', 22)
        ->where('contractable_type', FirmContract::class)
        ->where('contractable_id', $id)
        ->where('type', 2);
        if ($payment_overdue_date) {
            $acs = $acs->where('invoiceable_date_accounting', '<', $payment_overdue_date);
        }
        return $acs->orderBy('invoiceable_date_accounting')->get();
    }

    public function getPaymentInterest ($id, $current = false)
    {
        $data = [];
        $firm_contract = FirmContract::query()->find($id);
        $interest_rate = $firm_contract->interest_rate;
        $now = Carbon::now()->format('Y-m-d');
        $date_to = $now;
        if ($now > Carbon::parse($firm_contract->payment_overdue_date)->format('Y-m-d')) {
            $date_to = $firm_contract->payment_overdue_date;
        }

        $money_cal_interest = AccountDetail::query()
        ->select([
            DB::raw('SUM(CASE WHEN type = 1 THEN money_value_exchange ELSE -money_value_exchange END) as debt')
            ])
        ->where('contractable_type', FirmContract::class)
        ->where('contractable_id', $id)
        ->where('account_id', 22)
        ->whereNotNull('customer_id')
        ->whereDate('invoiceable_date_accounting', '<=', $date_to)
        ->value('debt');
        $need_payment = $money_cal_interest;
        $first = [
            'style' => 'text-bold-small',
            'invoiceable_date_accounting' => $date_to,
            'money_cal_interest' => $money_cal_interest ?? 0,
            'need_payment' => $need_payment ?? 0
        ];

        array_push($data, $first);
        if ($now > Carbon::parse($firm_contract->payment_overdue_date)->format('Y-m-d')) {
            $acc_interests = AccountDetail::query()->select('money_value_exchange', 'invoiceable_id', 'invoiceable_type')
            ->where('contractable_type', FirmContract::class)
            ->where('contractable_id', $id)
            ->where('identify_number', 5154)
            ->where('type', 2)
            ->where('invoiceable_type', BillIncome::class);
            $accountings = AccountDetail::query()
            ->from('account_details as ac')
            ->with(['invoiceable'])
                ->select([
                        'ac.invoiceable_type',
                        'ac.invoiceable_id',
                        'ac.invoiceable_date_accounting',
                        DB::raw('COALESCE(interest.money_value_exchange, 0) as interest_payment'),
                        'ac.money_value_exchange'
                    ])
                ->where('ac.contractable_type', FirmContract::class)
                ->where('ac.contractable_id', $id)
                ->whereNotNull('ac.customer_id')
                ->where('ac.account_id', 22)
                ->where('ac.type', 2)
                ->whereDate('ac.invoiceable_date_accounting', '>', $date_to)
                ->leftJoinSub($acc_interests, 'interest', function ($join) {
                    $join->on('interest.invoiceable_id', '=', 'ac.invoiceable_id')
                    ->where('interest.invoiceable_type', BillIncome::class);
                })
                ->orderBy('ac.invoiceable_date_accounting')
                ->get();


            $dates = [];
            foreach ($accountings as $accounting) {
                $date_accounting = Carbon::parse($accounting->invoiceable_date_accounting)->format('Y-m-d');
                if (!in_array($date_accounting, $dates)) {
                    $number_date_interest = Carbon::parse($date_to)->diffInDays($accounting->invoiceable_date_accounting);
                    if (count($dates) == 0) {
                        $number_date_interest += $firm_contract->over_date / 2;
                    }
                    $interest = $money_cal_interest * $number_date_interest * $interest_rate / 365;
                    $need_payment = $money_cal_interest + $interest;
                    $latch = [
                        'style' => 'text-bold-small',
                        'money_cal_interest' => $money_cal_interest ?? 0,
                        'number_date_interest' => $number_date_interest,
                        'interest' => $interest,
                        'need_payment' => $need_payment,
                        'interest_rate' => $interest_rate
                    ];

                    array_push($data, $latch);
                    array_push($dates, $date_accounting);
                    $date_to = $date_accounting;
                }
                // tạo bản ghi thanh toán
                $need_payment -= $accounting->money_value_exchange - $accounting->interest_payment;
                $money_cal_interest -= $accounting->money_value_exchange;

                $item = [
                    'invoiceable_date_accounting' => $accounting->invoiceable_date_accounting,
                    'invoiceable_code' => $accounting->invoiceable->code,
                    'note' => $accounting->invoiceable->note,
                    'money_payment' => $accounting->money_value_exchange,
                    'interest_payment' => $accounting->interest_payment,
                    'need_payment' => $need_payment
                ];
                array_push($data, $item);

            }
        }
        if ($current) {
            return [
                'money_cal_interest' => $money_cal_interest,
                'need_payment' => $need_payment
            ];
        }
        return $data;

    }

}
