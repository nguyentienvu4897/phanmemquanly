<?php

namespace App\Http\Controllers\Sale;

use App\Employee;
use App\Helpers\CmcS3Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\ServiceStoreRequest;
use App\Http\Requests\ServiceUpdateRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Company;
use App\Model\Common\Config;
use App\Model\Common\ReportTemplate;
use App\Model\Sale\Level;
use App\Model\Sale\NoteMaintenance;
use App\Model\Sale\Service;
use App\Model\Sale\Service as ThisModel;
use App\Model\Sale\ServiceLevel;
use App\Model\Sale\ServiceMaintain;
use App\Model\Sale\ServiceMaintainLevel;
use App\Model\Sale\ServicePriceConfig;
use App\Model\Sale\ServiceQuotationItem;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use League\Flysystem\Exception;
use Response;
use Validator;
use Yajra\DataTables\DataTables;

class ServiceConfigPriceController extends Controller
{
    use ResponseTrait;

    protected $view = 'sale.service_config_price';

    public function edit()
    {
        if (! auth()->user()->can('Cập nhật nhanh giá dịch vụ'))  return view('not_found');

        $config = ServicePriceConfig::query()->find(1);

        return view($this->view . '.edit', compact('config'));
    }

    public function update(Request $request)
    {
        $json = new \stdClass();

        $rule = [
            'sale_max_percent' => 'nullable|numeric|min:0|max:99',
            'coefficient_cost_price_service' => 'required',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            $json->success = false;
            $json->message = 'Thao tác thất bại';
            $json->errors = $validate->errors();
            return Response::json($json);
        }

        // Định mức đàm phán giá
        $sale_max_percent = $request->sale_max_percent;
        // hệ số điều chỉnh giá
        $coefficient_cost_price_service = $request->coefficient_cost_price_service;

        DB::beginTransaction();
        try {
            $config = ServicePriceConfig::query()->find(1);
            $origin = $config->getOriginal();

            $config->sale_max_percent = $sale_max_percent;
            $config->coefficient_cost_price_service = $coefficient_cost_price_service;
            $config->save();

            $changes = $config->getAttributes();

            $services = Service::query()->get();
            foreach ($services as $service) {
                // đơn giá công theo công ty
                $companyWorkPrice = $service->company->work_price ?? 0;

                foreach ($service->service_levels as $level) {
                    if($origin['coefficient_cost_price_service'] != $changes['coefficient_cost_price_service']) {
                        $level->base_price = floor($companyWorkPrice * $level->quota_work * $coefficient_cost_price_service);
                        $level->save();
                    }
                }

                $service->coefficient_cost_price_service = $request->coefficient_cost_price_service;

                if($sale_max_percent || $sale_max_percent == 0) {
                    $service->sale_max_percent = $sale_max_percent;
                }

                $service->save();
            }

            DB::commit();
            $json->success = true;
            $json->message = 'Thao tác thành công';
            return Response::json($json);
        } catch (Exception $exception) {
            DB::rollBack();
            dd($exception->getMessage());
        }

    }
}
