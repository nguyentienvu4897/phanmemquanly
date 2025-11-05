<?php


namespace App\Services\Sale\Firm\Order;

use App\Helpers\CmcS3Helper;
use App\Helpers\NotificationHelper;
use App\Model\Accounting\CompanyCost;
use App\Model\Accounting\Cost;
use App\Model\Common\CompanyAccount;
use App\Model\Common\CompanyPriceTypes;
use App\Model\Common\CompanyProductTypes;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Product\Unit;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Contract\FirmContractArchTooth;
use App\Model\Sale\Firm\Contract\FirmContractBridgeTooth;
use App\Model\Sale\Firm\Contract\FirmContractCost;
use App\Model\Sale\Firm\Contract\FirmContractGroup;
use App\Model\Sale\Firm\Contract\FirmContractGroupProduct;
use App\Model\Sale\Firm\Contract\FirmContractInformationOrder;
use App\Model\Sale\Firm\Contract\FirmContractTab;
use App\Model\Sale\Firm\Contract\FirmContractTabProduct;
use App\Product;
use App\Services\Sale\Firm\Contract\FirmContractService;

class ZTPrincipleOrderService extends FirmContractService
{
    /**
     * @param $data
     * @param $quotation
     * @param bool $generateCode
     * @return FirmContract
     */
    public function store($data, $quotation, bool $generateCode = true): FirmContract
    {
        $has_invoice = $data['has_invoice'];
        $contract = new FirmContract();
        if ($generateCode) {
            $contract->generateCode($data['code'], FirmContract::DON_HANG_NGUYEN_TAC);
            unset($data['code']);
        }
        $addition_keys = [
            'template',
            'template_print_product',

            'credit_limit',
            'payment_method',
            'duration_payment_day',
            'payment_slow_limit',
            'payment_method_content',
        ];
        $data = $this->copyDataFromParentContract($data, $addition_keys);
        $data['has_invoice'] = $has_invoice;
        return $this->savePrincipleOrderData($contract, $data);
    }

    /**
     * @param $contract
     * @param $data
     * @param $quotation
     * @return FirmContract
     */
    public function update($contract, $data, $quotation = null): FirmContract
    {
        $has_invoice = $data['has_invoice'];
        $addition_keys = [
            'template',
            'template_print_product',

            'credit_limit',
            'payment_method',
            'duration_payment_day',
            'payment_slow_limit',
            'payment_method_content',
        ];
        $data = $this->copyDataFromParentContract($data, $addition_keys);
        $data['has_invoice'] = $has_invoice;
        return $this->savePrincipleOrderData($contract, $data);
    }

    /**
     * @param $contract
     * @param $data
     * @return mixed
     */
    private function savePrincipleOrderData($contract, $data)
    {
        $contract->fill($data);
        $company_account = CompanyAccount::find($data['company_account_id']);
        $contract->company_account_number = $company_account->account_number;
        $contract->company_account_name = $company_account->account_name;
        $contract->company_bank_name = $company_account->bank_name;
        $contract->company_bank_branch = $company_account->bank_branch;

        $market_costs = $data['market_costs'] ?? [];
        $contract->total_market_costs = 0;
        foreach ($market_costs as $market_cost) {
            $contract->total_market_costs += $market_cost['amount'];
        }
        $contract->market_costs = json_encode($market_costs);

        // thông tin thanh toán
        $contract->total_product_cost = 0;
        $contract->total_revenue_cost = 0;
        $contract->total_cost = $contract->delivery_cost;

        // vận chuyển
        $contract->delivery_before_vat = $contract->delivery_cost + $contract->delivery_extra - $contract->delivery_discount;
        $contract->delivery_vat = round($contract->delivery_before_vat * $contract->delivery_vat_percent / 100);
        $contract->delivery_after_vat = $contract->delivery_before_vat + $contract->delivery_vat;

        $contract->total_product_extra = $contract->total_product_vat = 0;
        $contract->total_revenue_extra = $contract->total_revenue_discount = $contract->total_revenue_vat = 0;
        $contract->total_extra = 0;
        $contract->total_discount = 0;
        $contract->total_vat = $contract->delivery_vat;
        $contract->is_zt = 1;
        $contract->save();

        if (!empty($data['firm_contract_promotions'])) {
            $contract->syncPromotions($data['firm_contract_promotions']);
        }
        if (!empty($data['combo_categories'])) {
            $contract->syncComboCategories($data['combo_categories']);
        }
        $this->syncTabs($data['tabs'], $contract);
        $this->syncGroups($data['groups'], $contract);
        $this->syncCosts($data['revenue_costs'] ?? [], $contract, auth()->user()->info);

        // cập nhật thông tin thanh toán
        $contract->total_product_before_vat = $contract->total_product_cost;
        $contract->total_product_after_vat = $contract->total_product_before_vat + $contract->total_product_vat;

        $contract->total_revenue_before_vat = $contract->total_revenue_cost;
        $contract->total_revenue_after_vat = $contract->total_revenue_before_vat + $contract->total_revenue_vat;

        $contract->total_before_vat = $contract->total_cost;
        $contract->payed_cost = $contract->total_after_vat = $contract->total_before_vat + $contract->total_vat;
        $total_before_vat = $contract->total_product_before_vat + $contract->total_revenue_before_vat;
        $contract->total_market_costs_percent = intval($total_before_vat) ? round($contract->total_market_costs / $total_before_vat * 100) : 0;
        // tính tổng giá trị hợp đồng và lưu về hợp đồng gốc
        if ($contract->type == FirmContract::HDNT_PLBS) {
            $parent_contract = $contract->parent_contract;
            $contract->total_after_adjustment = $contract->total_before_adjustment + $contract->total_after_vat;
            $parent_contract->payed_cost = $contract->total_after_adjustment;
            $parent_contract->save();
        }

        $contract->save();

        $user_info = auth()->user()->info;
        if ($contract->status == FirmContract::CHO_DUYET) {
            $department_employee_ids = EmployeeManageDepartment::query()
                ->where('department_id', $contract->department_id)
                ->pluck('employee_id')
                ->toArray();

            if ($department_employee_ids) {
                $content = "Bạn có một đơn hàng nguyên tắc nha khoa cần duyệt từ " . $user_info->fullname;
                $url = route("zt.principleOrder.supportAccounting", $contract->id, false);
                foreach ($department_employee_ids as $department_employee_id) {
                    NotificationHelper::sendNotify($department_employee_id, $url, $content);
                }
            }
        }

        return $contract;
    }

    /**
     * @param $tabs
     * @param $contract
     * @return void
     */
    private function syncTabs($tabs, $contract)
    {
        FirmContractTab::query()->where('firm_contract_id', $contract->id)->delete();
        FirmContractTabProduct::query()->where('firm_contract_id', $contract->id)->delete();
        foreach ($tabs as $tab) {
            $total_cost = 0;
            $total_qty = 0;
            if (!empty($tab['products'])) {
                foreach ($tab['products'] as $product) {
                    $total_cost += $product['allocated_price'] * $product['quantity'];
                    $total_qty += intval($product['quantity']);
                }
            }
            // bỏ qua ko lưu các nhóm hàng mà ko có hàng hóa
            if ($contract->status == FirmContract::CHO_DUYET && $total_qty == 0 && !empty($tab['products'])) {
                continue;
            }
            $t = new FirmContractTab();
            $t->fill($tab);
            $t->firm_contract_id = $contract->id;
            $t->total_cost = $total_cost;
            $t->total_extra = 0;
            $t->total_discount = 0;
            $t->total_before_vat = $total_cost;
            $t->vat_cost = round($t->total_cost * $t->vat_percent / 100);
            $t->total_after_vat = $t->total_cost + $t->vat_cost;
            $t->save();
            if (!empty($tab['products'])) {
                $this->syncProducts($t, $contract, $tab['products']);
            }
            $contract->total_cost += $t->total_cost;
            $contract->total_product_cost += $t->total_cost;
            $contract->total_product_vat += $t->vat_cost;
            $contract->total_vat += $t->vat_cost;
        }
    }

    /**
     * @param $groups
     * @param $contract
     * @return void
     */
    protected function syncGroups($groups, $contract)
    {
        FirmContractGroup::query()->where('firm_contract_id', $contract->id)->delete();
        FirmContractGroupProduct::query()->where('firm_contract_id', $contract->id)->delete();

        foreach ($groups as $group) {
            $total_cost = 0;
            if (!empty($group['products'])) {
                foreach ($group['products'] as $product) {
                    $total_cost += $product['allocated_price'] * $product['quantity'];
                }
            }
            $g = new FirmContractGroup();
            $g->fill($group);
            $g->firm_contract_id = $contract->id;
            $g->total_cost = $total_cost;
            $g->total_extra = 0;
            $g->total_discount = 0;
            $g->total_before_vat = $total_cost;
            $g->vat_cost = round($g->total_cost * $g->vat_percent / 100);
            $g->total_after_vat = $g->total_cost + $g->vat_cost;
            $g->save();
            if (!empty($group['products'])) {
                $this->syncProducts($g, $contract, $group['products'], FirmContractGroupProduct::class);
            }
        }
    }

    /**
     * @param $parent
     * @param $firm_contract
     * @param $products
     * @param string $model_class
     * @return void
     */
    private function syncProducts(
        $parent,
        $firm_contract,
        $products,
        string $model_class = FirmContractTabProduct::class
    ) {
        foreach ($products as $pro) {
            // bỏ qua ko lưu các nhóm hàng mà ko có hàng hóa
            if ($firm_contract->status == FirmContract::CHO_DUYET && $pro['quantity'] == 0) {
                continue;
            }
            $p = new $model_class;
            $p->fill($pro);
            $p->parent_id = $parent->id;
            $p->firm_contract_id = $firm_contract->id;
            if ($model_class === FirmContractTabProduct::class) {
                $p->total_cost = $p->quantity * $p->allocated_price;
                $p->price_with_extra = $p->allocated_price;
                $p->vat_percent = $parent->vat_percent;
                $p->root_quantity = $p->quantity;
                $p->root_firm_contract_id = $firm_contract->id;
            } else {
                $p->price = $pro['allocated_price'];
                $p->total_cost = $p->quantity * $p->price;
                $p->price_with_extra = $p->price;
            }
            $unit = Unit::query()->findOrFail($p->unit_id);

            $product = Product::query()->find($p->product_id);
            $unit_coefficient = Product::getUnitCoefficient($p->product_id, $p->unit_id);
            $p->unit_coefficient = $unit_coefficient;

            $p->sale_max_percent = Product::getPriceByUnitAndType(
                $p->product_id,
                $p->unit_id,
                $firm_contract->price_type
            )->sale_max_percent;

            $product_attributes = $product->attribute_product;
            $p->product_attributes = isset($product_attributes) ? json_encode($product_attributes) : null;

            $p->product_name = $product->name;
            $p->model_name = $product->model->name;
            $p->model_id = $product->model_id;
            $p->extend_attributes = $product->product_attributes;
            $p->standard_accessories = $product->standard_accessories;
            $p->unit_name = $unit->name;
            $p->avatar = $product->avatar;
            $p->code = $product->code;
            $p->brand_id = $product->brand_id;
            $p->brand_name = $product->brand->name;
            $p->origin_id = $product->origin_id;
            $p->origin_name = $product->origin->name;
            $p->guarantee = $product->guarantee;
            $p->guarantee_type = $product->guarantee_type;

            if ($model_class == FirmContractTabProduct::class) {
                // lưu hệ số quy đổi giá bán
                $company_id = auth()->user()->info->company_id;
                $price_type_coefficient = CompanyPriceTypes::query()->where('company_id', $company_id)->where('price_type_id', $firm_contract->price_type)->value('coefficient');
                $p->price_type_coefficient = $price_type_coefficient ?? 1;

                // lưu hệ số quy đổi hàng hóa
                $product_type_coefficient = CompanyProductTypes::query()->where('company_id', $company_id)->where('product_type_id', $product->product_type)->value('coefficient');
                $p->product_type_coefficient = $product_type_coefficient ?? 1;
                // tính đơn giá net
                $p->net_price = $p->allocated_price - ($p->allocated_price * $p->sale_max_percent / 100);
                $p->standard_price = $p->net_price * $price_type_coefficient * $product_type_coefficient;
            }


            $p->save();
        }
    }

    /**
     * @param $costs
     * @param $contract
     * @param $user_info
     * @return void
     */
    private function syncCosts($costs, $contract, $user_info)
    {
        FirmContractCost::query()->where('firm_contract_id', $contract->id)->delete();
        if ($costs) {
            foreach ($costs as $cost) {
                $cost_obj = Cost::where('id', $cost['cost_id'])->firstOrFail();
                $c = new FirmContractCost();
                $c->fill($cost);
                $c->value_before_vat = $c->allocated_price;
                $c->vat_percent = $c->vat_percent ?: 0;
                $c->firm_contract_id = $contract->id;
                $c->name = $cost_obj->name;
                $c->vat_cost = round($c->allocated_price * $c->vat_percent / 100);
                $c->value_after_vat = $c->price + $c->vat_cost;
                $c->revenue_calculation = $cost_obj->revenue_calculation;
                $c->sale_max_percent = $cost_obj->sale_max_percent;
                $c->coefficient_cost_price = $cost_obj->coefficient_cost_price;
                $company_cost = CompanyCost::query()
                    ->where('cost_id', $cost['cost_id'])
                    ->where('company_id', $user_info->company_id)->first();
                $c->company_discount_percent = $company_cost ? $company_cost->discount : 0;

                // lưu hệ số quy đổi giá bán
                $company_id = auth()->user()->info->company_id;
                $price_type_coefficient = CompanyPriceTypes::query()->where('company_id', $company_id)->where('price_type_id', 99)->value('coefficient');
                $c->price_type_coefficient = $price_type_coefficient ?? 1;

                // lưu hệ số quy đổi hàng hóa
                $product_type_coefficient = CompanyProductTypes::query()->where('company_id', $company_id)->where('product_type_id', 'service')->value('coefficient');
                $c->product_type_coefficient = $product_type_coefficient ?? 1;
                // tính đơn giá net
                $c->net_price = $c->price - ($c->price * $c->company_discount_percent / 100);
                $c->standard_price = $c->net_price * $price_type_coefficient * $product_type_coefficient;

                $c->save();

                $contract->total_cost += $c->allocated_price;
                $contract->total_revenue_cost += $c->allocated_price;
                $contract->total_revenue_extra += $c->value_extra;
                $contract->total_revenue_discount += $c->value_discount;
                $contract->total_revenue_vat += $c->vat_cost;
                $contract->total_vat += $c->vat_cost;
            }
        }
    }

    public function syncInformationOrder($contract, $data)
    {
        $firmContractInformationOrder =  FirmContractInformationOrder::query()->where('firm_contract_id', $contract->id)->first();
        $file = '';
        if ($firmContractInformationOrder) {
            $file = $firmContractInformationOrder->job_application_file;
        }
        FirmContractInformationOrder::query()->where('firm_contract_id', $contract->id)->delete();
        $fio = new FirmContractInformationOrder();

        if ($data['job_application_file'] ?? '') {
            $s3Client = new CmcS3Helper();
            $results = $s3Client->putFiles($data['job_application_file'], 'zt_information_order');
            $results[] = $file;
            $fio->job_application_file = join(', ', $results);
        } else {
            $fio->job_application_file = $file;
        }
        $fio->firm_contract_id = $contract->id;

        $fio->is_patient = $data['is_patient'];
        $fio->firm_contract_id = $contract->id;
        $fio->patient_name = $data['patient_name'] ?? '';
        $fio->patient_gender = $data['patient_gender'] ?? '';
        $fio->patient_mobile = $data['patient_mobile'] ?? '';
        $fio->patient_birthday = $data['patient_birthday'] ?? NULL;
        $fio->patient_order_date = $data['patient_order_date'] ?? NULL;
        $fio->patient_order_date = $data['patient_order_date'] ?? NULL;
        $fio->patient_delivery_date = $data['patient_delivery_date'] ?? NULL;
        $fio->medicals = isset($data['medicals']) ? json_encode($data['medicals']) : null;
        $fio->roars = isset($data['roars']) ? json_encode($data['roars']) : null;
        $fio->patient_note = $data['patient_note'] ?? NULL;
        $fio->tooth_color_id = $data['tooth_color_id'] ?? NULL;
        $fio->color_guide = $data['color_guide'] ?? NULL;
        $fio->tooth_pulp_color_id = $data['tooth_pulp_color_id'] ?? NULL;
        $fio->fake_gum_color_id = $data['fake_gum_color_id'] ?? NULL;
        $fio->desired_dental = $data['desired_dental'] ?? NULL;
        $fio->color_id = $data['color_id'] ?? NULL;
        $fio->open_biting = $data['open_biting'] ?? NULL;
        $fio->patient_address = $data['patient_address'] ?? NULL;
        $fio->save();
        // lưu vị trí răng cần làm
        FirmContractArchTooth::query()->where('firm_contract_id', $contract->id)->delete();
        $archListI = $data['archListI'];
        foreach ($archListI as $a) {
            if ($a['product_id']) {
                $ai = new FirmContractArchTooth();
                $ai->firm_contract_id = $contract->id;
                $ai->id_number = $a['id_number'];
                $ai->number = $a['number'];
                $ai->name = $a['name'];
                $ai->supply = $a['supply'];
                $ai->jaw = $a['jaw'];
                $ai->product_id = $a['product_id'];
                $ai->save();
            }
        }

        $archListII = $data['archListII'];
        foreach ($archListII as $a) {
            if ($a['product_id']) {
                $ai = new FirmContractArchTooth();
                $ai->firm_contract_id = $contract->id;
                $ai->id_number = $a['id_number'];
                $ai->number = $a['number'];
                $ai->name = $a['name'];
                $ai->supply = $a['supply'];
                $ai->jaw = $a['jaw'];
                $ai->product_id = $a['product_id'];
                $ai->save();
            }
        }

        FirmContractBridgeTooth::query()->where('firm_contract_id', $contract->id)->delete();
        // Lưu cầu
        if ($data['selectedIds'] ?? '') {
            $arrayIds = explode(',', $data['selectedIds']);
            foreach ($arrayIds as $id_number) {
                $ai = new FirmContractBridgeTooth();
                $ai->firm_contract_id = $contract->id;
                $ai->id_number = $id_number;
                $ai->save();
            }
        }
    }
}
