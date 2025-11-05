<?php

namespace App\Http\Controllers\Common;

use App\Http\Controllers\Controller;
use App\Model\Common\Company;
use App\Model\Common\DueConfigs;
use App\Model\Common\CompanyDueConfigs;
use Illuminate\Http\Request;
use \stdClass;
use Response;

class DueConfigsController extends Controller
{
    public function edit()
	{
		$configs = DueConfigs::all();
		$companies = Company::getForSelect();
        $config_companies = [];
        foreach ($companies as $company) {
            $config_companies[$company->id] = CompanyDueConfigs::where('company_id', $company->id)->pluck('due_config_id');
        }
		return view('common.due_configs.edit', compact('configs', 'companies', 'config_companies'));
	}

    public function update(Request $request)
    {
        if ($request->config_companies) {
            foreach ($request->config_companies as $company_id => $configs) {
                if ($company_id == 'undefined') continue;
                $old_configs = CompanyDueConfigs::where('company_id', $company_id)
                    ->pluck('due_config_id')->toArray();
                $delete_configs = array_diff($old_configs, $configs);
                if ($delete_configs) {
                    \DB::table('company_due_configs')
                        ->where([
                            'company_id' => $company_id
                        ])
                        ->whereIn('due_config_id', $delete_configs)
                        ->delete();
                }
                $new_configs = array_diff($configs, $old_configs);
                if ($new_configs) {
                    $rows = [];
                    foreach ($new_configs as $config) {
                        $rows[] = [
                            'due_config_id' => $config,
                            'company_id' => $company_id,
                        ];
                    }
                    \DB::table('company_due_configs')->insert($rows);
                }
            }
        }
        $json = new stdClass();
        $json->success = true;
        $json->message = "Thao tác thành công!";
        return Response::json($json);
    }
}
