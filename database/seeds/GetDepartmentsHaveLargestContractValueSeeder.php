<?php

use App\Model\Customers\WrServiceContract;
use App\Model\Sale\Firm\Contract\FirmContract;
use Illuminate\Database\Seeder;

class GetDepartmentsHaveLargestContractValueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $wr_service_contract_ids = DB::table('account_details as ad1')
            ->select('ad1.contractable_id')
            ->where('ad1.account_id', 22)
            ->where('ad1.money_value', '>', 0)
            ->whereMonth('ad1.invoiceable_date_accounting', 12)
            ->whereYear('ad1.invoiceable_date_accounting', 2024)
            ->where('ad1.contractable_type', WrServiceContract::class)
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('account_details as ad2')
                    ->whereColumn('ad2.contractable_id', 'ad1.contractable_id')
                    ->where('ad2.invoiceable_date_accounting', '<', '2024-12-01');
            })
            ->groupBy('ad1.contractable_id')
            ->pluck('ad1.contractable_id')
            ->toArray();

        $wr_service_contracts = DB::table('wr_service_contracts')
        ->leftJoin('departments', 'departments.id', 'wr_service_contracts.department_id')
        ->whereIn('wr_service_contracts.status', [3, 4, 5])
        ->whereIn('wr_service_contracts.id', $wr_service_contract_ids)
        ->select('departments.id as department_id', 'departments.name as department_name', DB::raw('SUM(total_after_vat) as contract_value'))
        ->groupBy('departments.id', 'departments.name')
        ->get();

        $firm_contract_ids = DB::table('account_details as ad1')
            ->select('ad1.contractable_id')
            ->where('ad1.account_id', 22)
            ->where('ad1.money_value', '>', 0)
            ->whereMonth('ad1.invoiceable_date_accounting', 12)
            ->whereYear('ad1.invoiceable_date_accounting', 2024)
            ->where('ad1.contractable_type', FirmContract::class)
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('account_details as ad2')
                    ->whereColumn('ad2.contractable_id', 'ad1.contractable_id')
                    ->where('ad2.invoiceable_date_accounting', '<', '2024-12-01');
            })
            ->groupBy('ad1.contractable_id')
            ->pluck('ad1.contractable_id')
            ->toArray();

        $firm_contracts = DB::table('firm_contracts')
        ->leftJoin('departments', 'departments.id', 'firm_contracts.department_id')
        ->whereIn('firm_contracts.id', $firm_contract_ids)
        ->whereIn('firm_contracts.status', [3, 6, 7, 9, 10])
        ->whereIn('firm_contracts.type', [FirmContract::HOP_DONG, FirmContract::DON_HANG_NGUYEN_TAC, FirmContract::HOP_DONG_DU_AN])
        ->select('departments.id as department_id', 'departments.name as department_name', DB::raw('SUM(total_after_vat) as contract_value'))
        ->groupBy('departments.id', 'departments.name')
        ->get();

        $merged_contracts = [];

        foreach ($wr_service_contracts as $contract) {
            $deptId = $contract->department_id . ' - ' . $contract->department_name;
            if (!isset($merged_contracts[$deptId])) {
                $merged_contracts[$deptId] = $contract->contract_value;
            } else {
                $merged_contracts[$deptId] += $contract->contract_value;
            }
        }

        foreach ($firm_contracts as $contract) {
            $deptId = $contract->department_id . ' - ' . $contract->department_name;
            if (!isset($merged_contracts[$deptId])) {
                $merged_contracts[$deptId] = $contract->contract_value;
            } else {
                $merged_contracts[$deptId] += $contract->contract_value;
            }
        }

        arsort($merged_contracts);

        dd($merged_contracts);
    }
}
