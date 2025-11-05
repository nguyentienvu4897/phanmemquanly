<?php

namespace App\Services\Sale;


use Illuminate\Support\Facades\Auth;

class ContractService
{
    /**
     * Kiểm tra hợp đồng có Doanh số vượt trội và giá trị Doanh số vượt trội có vượt quá % đã cài đặt theo từng phòng ban
     * Trường hợp hợp đồng chỉ có Doanh số vượt trội ở vận chuyển thì bỏ qua
     * @param $contract
     * @return bool
     */
    public static function overMaxExtraPricePercent($contract)
    {
        if ($contract->total_cost && $contract->delivery_cost && $contract->total_extra_cost &&
            $contract->total_extra_cost != $contract->delivery_cost_extra &&
            $contract->employee_create->info->department->max_extra_price_percent
            && !Auth::user()->isRole('Giám đốc')) {
            $sum_cost = $contract->costs->sum('price');
            $total_amount = $contract->total_cost + $sum_cost + $contract->delivery_cost;
            $percent = $contract->total_extra_cost / $total_amount * 100;
            if($percent > $contract->employee_create->info->department->max_extra_price_percent) {
                return true;
            }
        }
        return false;
    }
}
