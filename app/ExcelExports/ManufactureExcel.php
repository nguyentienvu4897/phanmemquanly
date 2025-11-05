<?php

namespace App\ExcelExports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;


class ManufactureExcel implements FromView
{
    use Exportable;

    public function forData($data, $companies) {
        $this->data = $data;
        $this->companies = $companies;

        return $this;
    }

    public function view(): View
    {
        $data = $this->data;
        $company_ids = [];
        foreach ($data as $item) {
            foreach ($item->config_employees as $config) {
                $company_id = $config->company_id;
                if (!in_array($company_id, $company_ids)) {
                    $company_ids[] = $company_id;
                }
            }
        }
        $companies = $this->companies->filter(function ($company) use ($company_ids) {
            return in_array($company->id, $company_ids);
        });

        return view('catalogs.manufactures.export_excel', compact(['data', 'companies']));
    }

}

