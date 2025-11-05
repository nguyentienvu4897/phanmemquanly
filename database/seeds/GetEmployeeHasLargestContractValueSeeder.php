<?php

use Illuminate\Database\Seeder;
use App\Model\Customers\WrServiceContract;
use App\Model\Sale\Firm\Contract\FirmContract;

class GetEmployeeHasLargestContractValueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $wr_service_contracts = DB::table('wr_service_contracts')
        ->whereIn('wr_service_contracts.status', [3, 4, 5])
        ->whereMonth('wr_service_contracts.created_at', '=', 5)
        ->whereYear('wr_service_contracts.created_at', '=', 2024)
        ->leftJoin('employees', 'employees.id', 'wr_service_contracts.created_by')
        ->leftJoin('employee_infos', 'employee_infos.id', 'employees.employee_info_id')
        ->select('employees.id as employee_id', 'employee_infos.fullname as employee_name', DB::raw('SUM(total_after_vat) as contract_value'))
        ->groupBy('wr_service_contracts.created_by', 'employee_infos.fullname')
        ->get();

        $firm_contracts = DB::table('firm_contracts')
        ->whereIn('firm_contracts.status', [3, 6, 7, 9, 10])
        ->whereMonth('firm_contracts.created_at', '=', 5)
        ->whereYear('firm_contracts.created_at', '=', 2024)
        ->whereIn('firm_contracts.type', [FirmContract::HOP_DONG, FirmContract::DON_HANG_NGUYEN_TAC])
        ->leftJoin('employees', 'employees.id', 'firm_contracts.created_by')
        ->leftJoin('employee_infos', 'employee_infos.id', 'employees.employee_info_id')
        ->select('employees.id as employee_id', 'employee_infos.fullname as employee_name', DB::raw('SUM(total_after_vat) as contract_value'))
        ->groupBy('firm_contracts.created_by', 'employee_infos.fullname')
        ->get();

        $merged_contracts = [];

        foreach ($wr_service_contracts as $contract) {
            $employeeId = $contract->employee_id . ' - ' . $contract->employee_name;
            if (!isset($merged_contracts[$employeeId])) {
                $merged_contracts[$employeeId] = $contract->contract_value;
            } else {
                $merged_contracts[$employeeId] += $contract->contract_value;
            }
        }

        foreach ($firm_contracts as $contract) {
            $employeeId = $contract->employee_id . ' - ' . $contract->employee_name;
            if (!isset($merged_contracts[$employeeId])) {
                $merged_contracts[$employeeId] = $contract->contract_value;
            } else {
                $merged_contracts[$employeeId] += $contract->contract_value;
            }
        }

        arsort($merged_contracts);

        dd($merged_contracts);
    }
}
