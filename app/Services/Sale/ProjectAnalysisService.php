<?php

namespace App\Services\Sale;

use App\Model\Product\ProductUnit;
use App\Model\Sale\ProjectQuotation;

class ProjectAnalysisService
{
    /**
     * @param $projectQuotationId
     * @return mixed
     */
    public function getDataForAnalysis($projectQuotationId)
    {
        $quotation = ProjectQuotation::query()
            ->where('id', $projectQuotationId)
            ->with([
                'tabs' => function($q) {
                    $q->with([
                        'products',
                    ]);
                },
                'products',
                'revenue_costs.cost',
                'costs.cost'
            ])
            ->first();

        foreach($quotation->tabs as $t) {
            foreach($t->products as $p) {
                $pu = ProductUnit::where('product_id', $p->product_id)->where('unit_id', $p->unit_id)->first();
                $p->import_price = $pu ? $pu->cost_price : 0;
            }
        }
        $result = $quotation->toArray();
        $company = $quotation->employee_create->info->company;
        $department = $quotation->employee_create->info->department;
        $result['vat_cost_price'] = $quotation->vat_cost_price;
        if (!$result['market_costs'] && $result['commission_cost']) {
            $result['market_costs'] = [['amount' => $result['commission_cost']]];
        } else {
            $result['market_costs'] = json_decode($result['market_costs']);
        }
        $quotation->costs = $quotation->costs->merge($quotation->revenue_costs);
        $accounting = SupportAccountingService::getAccountingInfo($quotation, ProjectQuotation::class);
        if ($accounting['status'] == 0) {
            $accounting['profit_after_regulation_department_percent_regulation'] = $accounting['profit_after_regulation_department_percent_requested'] = $department->project_department_percent ?: 0;$department->project_department_percent ?: 0;
        }
        $accounting['capital_cost'] = $result['cost_price'] = $quotation->cost_price;
        $accounting['expected_effect_percent'] = $company->minimum_stipulation_effect_contract;
        $accounting['maximum_market_cost_percent'] = $company->maximum_market_cost_percent;
        $accounting['pre_deposit_fund_before_export'] = $company->pre_deposit_fund_before_export;
        return array_merge($result, $accounting);
    }
}
