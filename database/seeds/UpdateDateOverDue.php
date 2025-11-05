<?php

use App\Model\Common\Department;
use App\Model\Customers\WrServiceContract;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Services\Sale\Firm\Contract\FirmSupportAccountingService;
use Illuminate\Database\Seeder;

class UpdateDateOverDue extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $firms = FirmContract::query()->with(['costs', 'support_accounting.department_main'])->where('status', FirmContract::CO_HIEU_LUC)->get();

        foreach ($firms as $firm) {
            $condition_types = [1];
            if ($firm->costs->count()) {
                $condition_types[] = 2;
            }
            // support accounting
            $support_accounting = $firm->support_accounting;
            if (!$support_accounting) continue;
            $department_main = $support_accounting->department_main->toArray();
            $service = new FirmSupportAccountingService();
            $regulation = $service->getRegulations($department_main['department_id'],
                    Department::class,
                    $firm->price_type, $support_accounting->discount_rate_before_vat_percent, $condition_types);
            if ($regulation && isset($regulation['conditions_commissions'])) {
                $conditions_commissions = json_decode($regulation['conditions_commissions'], true);
                $over_date = 0;
                foreach ($conditions_commissions as $item) {
                    if (isset($item['receive_percent']) && $item['receive_percent'] == 100) {
                        $over_date = $item['to_day'] ?? 0;
                        break;
                    }
                }
            }
            $firm->over_date = $over_date;
            $firm->save();
        }

        $wr_service_contracts = WrServiceContract::query()->with(['support_accounting.department_main'])->where('status', WrServiceContract::CO_HIEU_LUC)->get();
        foreach ($wr_service_contracts as $contract) {
            $condition_types = [2];
            // support accounting
            $support_accounting = $contract->support_accounting;
            if (!$support_accounting) continue;
            $department_main = $support_accounting->department_main->toArray();
            $service = new FirmSupportAccountingService();
            $percent = round($support_accounting->remaining_quota / $support_accounting->net_price_total * 100);
            $regulation = $service->getRegulations($department_main['department_id'],
                    Department::class,
                    $contract->price_type ?? 1, $percent, $condition_types);
            if ($regulation && isset($regulation['conditions_commissions'])) {
                $conditions_commissions = json_decode($regulation['conditions_commissions'], true);
                $over_date = 0;
                foreach ($conditions_commissions as $item) {
                    if (isset($item['receive_percent']) && $item['receive_percent'] == 100) {
                        $over_date = $item['to_day'] ?? 0;
                        break;
                    }
                }
            }
            $contract->over_date = $over_date;
            $contract->save();
        }
    }
}
