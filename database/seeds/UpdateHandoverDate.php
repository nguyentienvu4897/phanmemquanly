<?php

use App\Model\Customers\HandoverAcceptanceRecord;
use App\Model\Customers\WrAccountingService;
use App\Model\Customers\WrServiceContract;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\ServiceAccounting;
use App\Model\Sale\ServiceAccountingRequest;
use App\Model\Warehouse\BorrowSell;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class UpdateHandoverDate extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $firm_contracts = FirmContract::query()->where('status', FirmContract::CO_HIEU_LUC)->get();
        foreach ($firm_contracts as $firm_contract) {
            $handover_date = $this->getHandoverDateFirm($firm_contract);
            $firm_contract->handover_date = $handover_date;
            $firm_contract->payment_overdue_date = Carbon::parse($firm_contract->handover_date)->addDays($firm_contract->over_date);
            $firm_contract->save();
        }
        $wr_contracts = WrServiceContract::query()->where('status', WrServiceContract::CO_HIEU_LUC)->get();
        foreach ($wr_contracts as $wr_contract) {
            $handover_date = $this->getHandoverDateWr($wr_contract);
            $wr_contract->handover_date = $handover_date;
            $wr_contract->payment_overdue_date = Carbon::parse($wr_contract->handover_date)->addDays($wr_contract->over_date);
            $wr_contract->save();
        }
    }

    public function getHandoverDateFirm($contract) {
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
            $product_export = $contract->product_exports()->latest('approved_time')->first();

            // phu luc bo sung cua hd
            $additionAnnexes = $contract->addition_annexes()->latest('approved_time')->first();

            if ($product_export) {
                $dates[] = $product_export->approved_time;
            } elseif ($additionAnnexes) {
                $product_export_annexes = $additionAnnexes->product_exports()->latest('approved_time')->first();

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

    public function getHandoverDateWr ($contract) {
        $dates = [];
        $product_export = $contract->product_exports()->latest('approved_time')->first();

        // phu luc bo sung cua hd
        // $additionAnnexes = $contract->addition_annexes()->latest('approved_time')->first();

        if ($product_export) {
            $dates[] = $product_export->approved_time;
        }
        // elseif ($additionAnnexes) {
        //     $product_export_annexes = $additionAnnexes->product_exports()->latest('approved_time')->first();

        //     if($product_export_annexes) {
        //         $dates[] = $product_export_annexes->approved_time;
        //     }
        // }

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
}
