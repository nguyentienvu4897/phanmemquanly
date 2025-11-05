<?php

namespace App\Http\Controllers\Common;

use Illuminate\Http\Request;
use App\Model\Common\Config;
use Validator;
use Response;
use stdClass;
use App\Http\Controllers\Controller;

class ConfigsController extends Controller
{
    public function edit()
    {
		$config = Config::getConfig();
        return view('common.configs.edit', compact(['config']));
    }

    public function update(Request $request)
    {
        // dd($request->product_types);
        $validate = Validator::make(
            $request->all(),
            [
                'logo' => 'required',
                'title' => 'required|max:255',
                'description' => 'required',
                'customer_register_expiry' => 'required|numeric|min:1',
                'quotation_footer' => 'required',
                'service_quotation_footer' => 'required',
                'min_commission' => 'required|numeric|min:0|max:100',
                'warning_day' => 'required|numeric|min:0|max:100',
                'max_prepick_date' => 'required|numeric|min:1|max:999',
                'max_prepick_date_project_contract' => 'required|numeric|min:1|max:999',
                'max_borrow_date' => 'required|numeric|min:1|max:999',
                'consignment_holding_time' => 'required|integer|min:1|max:999',
                // 'risk_fund' => 'required|numeric|min:0|max:100',
                'environment_tax' => 'required|numeric|min:0|max:999999999',
                // 'work_price' => 'required|numeric|min:1|max:999999999',
                'company_pay_km' => 'required|numeric|min:0|max:999999',
				// 'commission_get_percent' => 'required|numeric|min:0|max:100',
				'tndn' => 'required|numeric|min:0|max:100',
                'customer_is_following' => 'required|numeric|min:0|max:100',
				'customer_taken_care' => 'required|numeric|min:0|max:100',
				'quotation_valid_days' => 'required|numeric|min:1|max:999999',
				'project_quotation_valid_days' => 'required|numeric|min:1|max:999999',

				'coefficient_cost_price_service' => 'required|numeric',
                'debt_calculation_date' => 'required|date',
                'tncn' => 'required|numeric|min:0|max:100',
                'product_types' => 'required|array|min:1',
                'customer_groups' => 'nullable|array|min:1',
            ],
            [
                'logo.required' => 'Bắt buộc chọn',
                'old_password.MatchOldPassword' => 'Mật khẩu hiện tại không đúng',
                'title.required' => 'Bắt buộc nhập',
                'title.max' => 'Nhập tối đa 255 ký tự',
                'description.required' => 'Bắt buộc nhập',
                'customer_register_expiry.required' => 'Bắt buộc nhập',
                'customer_register_expiry.numeric' => 'Không hợp lệ',
                'customer_register_expiry.min' => 'Không hợp lệ',
                'quotation_footer.required' => 'Bắt buộc nhập',
                'service_quotation_footer.required' => 'Bắt buộc nhập',
                'min_commission.required' => 'Bắt buộc nhập',
                'min_commission.numeric' => 'Không hợp lệ',
                'min_commission.min' => 'Không hợp lệ',
                'min_commission.max' => 'Không hợp lệ',
                'max_prepick_date.required' => 'Bắt buộc nhập',
                'max_prepick_date.numeric' => 'Không hợp lệ',
                'max_prepick_date.min' => 'Bắt buộc nhập',
                'consignment_holding_time.required' => 'Bắt buộc nhập',
                'consignment_holding_time.integer' => 'Không hợp lệ',
                'max_prepick_date_project_contract.required' => 'Bắt buộc nhập',
                'max_prepick_date_project_contract.numeric' => 'Không hợp lệ',
                'max_prepick_date_project_contract.min' => 'Không hợp lệ',
                'max_borrow_date.required' => 'Bắt buộc nhập',
                'max_borrow_date.numeric' => 'Không hợp lệ',
                'max_borrow_date.min' => 'Bắt buộc nhập',
                'warning_day.required' => 'Bắt buộc nhập',
                'warning_day.numeric' => 'Không hợp lệ',
                'warning_day.min' => 'Không hợp lệ',
                'warning_day.max' => 'Không hợp lệ',
                'risk_fund.required' => 'Bắt buộc nhập',
                'risk_fund.numeric' => 'Không hợp lệ',
                'risk_fund.min' => 'Không hợp lệ',
                'risk_fund.max' => 'Không hợp lệ',
                'environment_tax.required' => 'Bắt buộc phải nhập',
                'work_price.required' => 'Bắt buộc phải nhập',
                'work_price.min' => 'Bắt buộc phải nhập',
                'company_pay_km.required' => 'Bắt buộc phải nhập',
                'company_pay_km.min' => 'Bắt buộc phải nhập',
                'coefficient_cost_price_service.required' => 'Bắt buộc phải nhập',
                'coefficient_cost_price_service.numeric' => 'Không hợp lệ',
                'debt_calculation_date.required' => 'Bắt buộc nhập',
                'debt_calculation_date.date' => 'Không hợp lệ',
                'product_types.array' => 'Không hợp lệ',
                'product_types.min' => 'Bắt buộc phải chọn',
                'customer_groups.required' => 'Bắt buộc phải chọn',
                'customer_groups.array' => 'Không hợp lệ',
                'customer_groups.min' => 'Bắt buộc phải chọn',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa cấu hình thất bại!";
            return Response::json($json);
		}

        $config = Config::getConfig();
        $config->logo = $request->logo;
        $config->title = $request->title;
        $config->description = $request->description;
        $config->customer_register_expiry = $request->customer_register_expiry;
        $config->quotation_footer = $request->quotation_footer;
        $config->service_quotation_footer = $request->service_quotation_footer;
        $config->min_commission = $request->min_commission;
        $config->warning_day = $request->warning_day;
        $config->max_prepick_date = $request->max_prepick_date;
        $config->max_prepick_date_project_contract = $request->max_prepick_date_project_contract;
        $config->consignment_holding_time = $request->consignment_holding_time;
        $config->max_borrow_date = $request->max_borrow_date;
        $config->environment_tax = $request->environment_tax;
        // $config->work_price = $request->work_price;
        $config->company_pay_km = $request->company_pay_km;
		// $config->commission_get_percent = $request->commission_get_percent;
		$config->tndn = $request->tndn;
		$config->tncn = $request->tncn;
		$config->quotation_valid_days = $request->quotation_valid_days;
		$config->project_quotation_valid_days = $request->project_quotation_valid_days;
        // $config->promo_warehouse_id = $request->promo_warehouse_id;
        // $config->risk_fund = $request->risk_fund;
        $config->customer_is_following = $request->customer_is_following;
        $config->customer_taken_care = $request->customer_taken_care;
        $config->coefficient_cost_price_service = $request->coefficient_cost_price_service;
        $config->debt_calculation_date = $request->debt_calculation_date;
        $config->vat_extra_cost = $request->vat_extra_cost;
        $config->vat_delivery_trip_percent = $request->vat_delivery_trip_percent;

        $config->is_equipment = $request->is_equipment;
        $config->is_repair = $request->is_repair;
        $config->is_project = $request->is_project;
        $config->product_types = join(',', $request->product_types);
        $config->customer_groups = $request->customer_groups ? join(',', $request->customer_groups) : null;
        $config->is_principle = $request->is_principle;
        $config->is_dental_principle = $request->is_dental_principle;

        $config->save();

        $json->success = true;
		$json->message = "Sửa cấu hình thành công!";
		return Response::json($json);
    }
}
