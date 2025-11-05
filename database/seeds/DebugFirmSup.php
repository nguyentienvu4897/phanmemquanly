<?php

use App\Model\Common\Company;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\SupportAccounting\FirmSupportAccounting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;

class DebugFirmSup extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $support_accountings = FirmSupportAccounting::where('bonus_contract_before_vat', 0)->get();
        $company = Company::where('code', 'TPE')->first();
        $result = [];
        foreach ($support_accountings as $support_accounting) {
            $value = $support_accounting->extra_total - $support_accounting->extra_delivery_cost + $support_accounting->total_market_costs;
            if ($support_accounting->discount_rate_before_vat > 0) {
                $value += $support_accounting->discount_rate_before_vat;
            }
            $percent = $value / ($support_accounting->price_product + $support_accounting->price_repair_service) * 100;
            if ($percent > $company->revenue_calculates_productivity_bonus) {
                $value = $company->revenue_calculates_productivity_bonus * $support_accounting->price_product + $support_accounting->price_repair_service / 100;
            }
            if ($support_accounting->bonus_contract_before_vat != $value) {
                $contract = FirmContract::query()->where('id', $support_accounting->contractable_id)->first();

                if ($contract && $contract->status == FirmContract::DA_QUYET_TOAN) {
                    $result[] = $support_accounting->contractable_id;
                }
            }
            // $support_accounting->bonus_contract_before_vat =  $value;
            // $tndn_vat = $support_accounting->discount_tndn_percent * $support_accounting->bonus_contract_before_vat / 100;
            // $support_accounting->tndn_vat = $tndn_vat;

            // $support_accounting->bonus_contract = $support_accounting->bonus_contract_before_vat - $support_accounting->tndn_vat;

            // $support_accounting->save();
        }
        dd($result);
    }
}
