<?php


namespace App\Services\Sale\Firm\Contract;

use App\Helpers\CmcS3Helper;
use App\Helpers\NotificationHelper;
use App\Model\Accounting\CompanyCost;
use App\Model\Accounting\Cost;
use App\Model\Common\CompanyAccount;
use App\Model\Common\CompanyPriceTypes;
use App\Model\Common\CompanyProductTypes;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\PrintTemplate;
use App\Model\Common\PrintTemplateVariable;
use App\Model\Common\Province;
use App\Model\Common\ReportTemplate;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Contract\FirmContractCost;
use App\Model\Sale\Firm\Contract\FirmContractGroup;
use App\Model\Sale\ComboCampaign;
use App\Model\Sale\Firm\Contract\FirmContractGroupProduct;
use App\Model\Sale\Firm\Contract\FirmContractProcessPayment;
use App\Model\Sale\Firm\Contract\FirmContractTab;
use App\Model\Sale\Firm\Contract\FirmContractTabProduct;
use App\Model\Sale\Firm\Quotation\FirmQuotation;
use App\Model\Sale\Firm\Quotation\FirmQuotationCost;
use App\Model\Sale\Firm\Quotation\FirmQuotationGroup;
use App\Model\Sale\Firm\Quotation\FirmQuotationGroupProduct;
use App\Model\Sale\Firm\Quotation\FirmQuotationTab;
use App\Model\Sale\Firm\Quotation\FirmQuotationTabProduct;
use App\Model\Sale\LiquidationRecord;
use App\Model\Sale\ServiceAccounting;
use App\Model\Warehouse\ProductExportDetail;
use App\Product;
use App\Services\Accounting\AccountDetailService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Model\Sale\ComboCampaignGroup;
use App\Model\Sale\Customer;
use App\Model\Warehouse\ProductImportDirectDetail;
use App\Model\Warehouse\ProductImportRequest;

class FirmContractService
{
    /**
     * @param $firm_contract
     * @return array
     */
    public function prepareDataForCreate($firm_contract = null): array
    {
        $user = auth()->user();
        $userInfo = $user->info;
        $old_templates = ReportTemplate::query()
            ->whereIn('id', ReportTemplate::getFirmContractTemplates())
            ->select(['id', 'template', 'name'])->get();

        $templates = PrintTemplate::query()
            ->where('type', PrintTemplateVariable::HOP_DONG_BAN_HANG)
            ->select(['id', 'template', 'name', 'code'])->get();

        $accounts = CompanyAccount::query()->where('company_id', $userInfo->company_id)->with(['currency'])->get();
        $provinces = Province::query()->where('status', 1)->get();
        if ($firm_contract) {
            $firm_contract->getImplements($firm_contract->id, FirmContract::class);
            $department_main = $firm_contract->department_main;
            $departments_support = $firm_contract->departments_support;
        } else {
            $department_main = $userInfo->department;
            $department_main->department_id = $department_main->id;
            $department_main->employees = [
                [
                    'employee_id' => $user->id,
                    'employee_code' => $userInfo->code,
                    'employee_name' => $userInfo->fullname,
                    'is_current_user' => true,
                    'contribution_rate' => 100
                ]
            ];
            $departments_support = [
                ["department_id" => null, "employees" => []],
                ["department_id" => null, "employees" => []],
            ];
        }

        return [$templates, $old_templates, $accounts, $provinces, $department_main, $departments_support];
    }

    /**
     * @param $id
     * @return array
     */
    public static function getDataForPrincipleOrder($id)
    {
        $object = FirmContract::query()->where('id', $id)
            ->with([
                'customer' => function ($q) {
                    $q->with([
                        'deputies' => function ($query) {
                            $query->select(['name', 'role', 'id', 'customer_id']);
                        },
                        'parent' => function ($q1) {
                            $q1->with([
                                'deputies' => function ($q2) {
                                    $q2->select(['name', 'role', 'id', 'customer_id']);
                                }
                            ]);
                        }
                    ]);
                },
                'tabs',
                'groups',
                'final_products',
                'revenue_costs',
                'signer.info',
                'signer.roles'
            ])
            ->first();
        $products = [];
        $final_products = $object->final_products;
        foreach ($final_products as $product) {
            $key = $product->product_id . "|" . $product->unit_id;
            $product = $product->toArray();
            $product['quantity'] = 0;
            $products[$key] = $product;
        }
        $identity_card_date = $object->identity_card_date ? $object->identity_card_date : $object->grant_date;
        $identity_card_place = $object->identity_card_place ? $object->identity_card_place : $object->grant_location;
        $products = array_values($products);
        $result = $object->toArray();
        $result['identity_card_date'] = $identity_card_date;
        $result['identity_card_place'] = $identity_card_place;
        $result['tabs'][0]['products'] = $products;
        $result['groups'][0]['products'] = $products;
        return $result;
    }

    /**
     * @param $id
     * @return Builder|Model|object|null
     */
    public function getDataForAdditionAnnex($id)
    {
        $contract = FirmContract::query()
            ->where([
                'id' => $id
            ])
            ->with([
                'all_annexes' => function ($q) {
                    $q->select(['id', 'code', 'total_after_vat', 'parent_contract_id', 'status', 'type']);
                },
                'customer' => function ($q) {
                    $q->select(['id', 'code', 'mobile']);
                },
                'signer.info',
                'signer.roles'
            ])
            ->first();
        if ($contract) {
            $total_after_vat = $contract->total_after_vat;
            $all_annexes = $contract->all_annexes;
            foreach ($all_annexes as $a) {
                if ($a->status == FirmContract::CO_HIEU_LUC) {
                    if (in_array($a->type, [FirmContract::PL_BO_SUNG, FirmContract::HDDA_PLBS, FirmContract::HDNT_PLBS])) {
                        $total_after_vat += $a->total_after_vat;
                    } else {
                        $total_after_vat -= $a->total_after_vat;
                    }
                }
            }
            $contract->final_total_after_vat = $total_after_vat;
            return $contract;
        }
        return null;
    }

    /**
     * @param Request $request
     * @return array
     */
    public function validateDifferencePrice(Request $request): array
    {
        $price = [];
        if (!empty($request->groups)) {
            foreach ($request->tabs as $t) {
                if(!empty($t['products'])) {
                    foreach ($t['products'] as $p) {
                        $key = $p['product_id'] . "-" . $p['unit_id'];
                        $price_extra = round($p['price_extra']);
                        if (!isset($price[$key])) {
                            $price[$key] = $price_extra;
                        } else {
                            if ($price[$key] != $price_extra) {
                                $message = Product::query()->find($p['product_id'])->name . " có chênh lệch giá";
                                return [true, $message];
                            }
                        }
                    }
                }
            }
        }

        if (!empty($request->groups)) {
            foreach ($request->groups as $g) {
                if (!empty($g['products'])) {
                    foreach ($g['products'] as $p) {
                        $key = $p['product_id'] . "-" . $p['unit_id'];
                        $price_extra = round($p['price_extra']);
                        if (!isset($price[$key])) {
                            $price[$key] = $price_extra;
                        } else {
                            if ($price[$key] != $price_extra) {
                                $message = Product::query()->find($p['product_id'])->name . " có chênh lệch giá";
                                return [true, $message];
                            }
                        }
                    }
                }
            }
        }

        // $config_overdue_date_export_direct = auth()->user()->info->company->overdue_date_export_direct;
        // if (isset($config_overdue_date_export_direct) && $config_overdue_date_export_direct >= 0) {
        //     $has_product_export_direct = (new ProductImportDirectDetail())->checkHasProductExportDirect();
        //     if ($has_product_export_direct) {
        //         return [$has_product_export_direct, "Đang có hàng xuất nhập thẳng quá hạn, cần xuất hàng nhập thẳng!"];
        //     }
        // }

        return [false, null];
    }

    public function validateEmployeeAgent($customer_id)
    {
        $customer = Customer::query()->where('id', $customer_id)->first();

        if (!$customer->employee_agent_id) {
            return [true, "Khách hàng chưa được cập nhật nhân viên phụ trách đại lý"];
        }
        if ($customer->employee_agent_id != auth()->user()->id) {
            return [true, "Nhân viên không phụ trách đại lý khách hàng này!"];
        }
        return [false, ''];
    }

    /**
     * @param $data
     * @param $quotation
     * @param bool $generateCode
     * @return FirmContract
     */
    public function store($data, $quotation, bool $generateCode = true): FirmContract
    {
        $attachments = $data['attachments'] ?? '';
        unset($data['attachments']);
        $contract = new FirmContract();
        if ($generateCode) {
            $contract->generateCode($data['code_input'], $data['type']);
        }
        if (isset($data['parent_contract_id'])) {
            if ($data['type'] == FirmContract::HDNT_PLBS) {
                $addition_keys = [
                    'template',
                    'template_print_product',

                    'credit_limit',
                    'payment_method',
                    'duration_payment_day',
                    'payment_slow_limit',
                    'payment_method_content',
                ];
            } else {
                $addition_keys = [];
            }
            $data = $this->copyDataFromParentContract($data, $addition_keys);
        }
        return $this->saveFirmContractData($contract, $data, $quotation, $attachments);
    }

    /**
     * @param $contract
     * @param $data
     * @param $quotation
     * @return FirmContract
     */
    public function update($contract, $data, $quotation): FirmContract
    {
        $attachments = $data['attachments'] ?? '';
        unset($data['attachments']);
        if ($contract->parent_contract_id) {
            $data['parent_contract_id'] = $contract->parent_contract_id;
            if ($contract->type == FirmContract::HDNT_PLBS) {
                $addition_keys = [
                    'template',
                    'template_print_product',

                    'credit_limit',
                    'payment_method',
                    'duration_payment_day',
                    'payment_slow_limit',
                    'payment_method_content',
                ];
            } else {
                $addition_keys = [];
            }
            $data = $this->copyDataFromParentContract($data, $addition_keys);
        }
        return $this->saveFirmContractData($contract, $data, $quotation, $attachments);
    }

    /**
     * @param $data
     * @param array $addition_keys
     * @return mixed
     */
    protected function copyDataFromParentContract($data, array $addition_keys = [])
    {
        $keys = [
            'is_market',
            'signer_id',
            'signer_role_id',

            'price_type',
            'guarantee',
            'need_install',
            'has_invoice',

            'customer_id',
            'customer_name',
            'customer_type',
            'customer_address',
            'customer_mobile',
            'customer_fax',
            'customer_contact_name',
            'contact_address',
            'customer_contact_phone',

            'customer_deputy_id',
            'deputy_name',
            'deputy_role',

            'account_number',
            'account_name',
            'bank_name',
            'bank_branch',
            'bank_province_id',

            'identity_card_number',
            'identity_card_date',
            'identity_card_place',

            'company_account_id',
            'company_account_number',
            'company_account_name',
            'company_bank_name',
            'company_bank_branch',
        ];
        $keys = array_merge($keys, $addition_keys);
        $parentContract = FirmContract::query()->select($keys)->find($data['parent_contract_id'])->toArray();
        return array_merge($data, $parentContract);
    }

    /**
     * @param $contract
     * @param $data
     * @param $quotation
     * @return mixed
     */
    private function saveFirmContractData($contract, $data, $quotation, $attachments = null)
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
        $contract->total_other_cost = 0;
        $contract->total_cost = $quotation->delivery_cost;
        $contract->delivery_cost = $quotation->delivery_cost;
        $contract->delivery_vat_percent = $quotation->delivery_vat_percent;
        $contract->total_product_discount = $contract->total_product_discount ?: 0;

        // vận chuyển
        $contract->delivery_before_vat = $contract->delivery_cost + $contract->delivery_extra - $contract->delivery_discount;
        $contract->delivery_vat = round($contract->delivery_before_vat * $contract->delivery_vat_percent / 100);
        $contract->delivery_after_vat = $contract->delivery_before_vat + $contract->delivery_vat;
        $contract->delivery_after_decrease_annex = $contract->delivery_after_vat;

        // reset và tính lại Doanh số vượt trội, giảm giá, vat
        $contract->total_product_extra = $contract->total_product_vat = 0;
        $contract->total_revenue_extra = $contract->total_revenue_discount = $contract->total_revenue_vat = 0;
        $contract->total_other_extra = $contract->total_other_discount = $contract->total_other_vat = 0;
        $contract->total_extra = $contract->delivery_extra;
        $contract->total_discount = $contract->delivery_discount + $contract->total_product_discount;
        $contract->total_vat = $contract->delivery_vat;
        $contract->until_date = $data['until_date'] ?? null;
        if ($attachments) {
            $s3Client = new CmcS3Helper();
            $results = $s3Client->putFiles($attachments, 'firm_contracts');
            $results[] = $contract->attachments;
            $contract->attachments = join(', ', $results);
        }

        $contract->save();

        $this->syncPayments($data['contract_process_payments'], $contract);
        $this->syncDataFromQuotation($data, $contract);
        if(!empty($data['firm_contract_promotions'])) {
            $contract->syncPromotions($data['firm_contract_promotions']);
        }
        if(!empty($data['combo_categories'])) {
            $contract->syncComboCategories($data['combo_categories']);
        }

        // cập nhật thông tin thanh toán
        $contract->total_cost += $contract->total_product_cost + $contract->total_revenue_cost + $contract->total_other_cost;
        $contract->total_product_before_vat = $contract->total_product_cost + $contract->total_product_extra - $contract->total_product_discount;
        $contract->total_product_after_vat = $contract->total_product_before_vat + $contract->total_product_vat;

        $contract->total_revenue_before_vat = $contract->total_revenue_cost + $contract->total_revenue_extra - $contract->total_revenue_discount;
        $contract->total_revenue_after_vat = $contract->total_revenue_before_vat + $contract->total_revenue_vat;

        $contract->total_other_before_vat = $contract->total_other_cost + $contract->total_other_extra - $contract->total_other_discount;
        $contract->total_other_after_vat = $contract->total_other_before_vat + $contract->total_other_vat;

        $contract->total_before_vat = $contract->total_cost + $contract->total_extra - $contract->total_discount;
        $contract->payed_cost = $contract->total_after_vat = $contract->total_before_vat + $contract->total_vat;
        $total_before_vat = $contract->total_product_before_vat + $contract->total_revenue_before_vat;
        $contract->total_market_costs_percent = intval($total_before_vat) ? round($contract->total_market_costs / $total_before_vat * 100) : 0;
        // tính tổng giá trị hợp đồng và lưu về hợp đồng gốc
        if ($contract->type == FirmContract::PL_BO_SUNG || $contract->type == FirmContract::PL_GIAM
            || $contract->type == FirmContract::HDDA_PLBS || $contract->type == FirmContract::HDDA_PLG) {
            $parent_contract = $contract->parent_contract;
            if ($contract->type == FirmContract::PL_BO_SUNG || $contract->type == FirmContract::HDDA_PLBS) {
                $contract->total_after_adjustment = $contract->total_before_adjustment + $contract->total_after_vat;
            } else {
                $contract->total_after_adjustment = $contract->total_before_adjustment - $contract->total_after_vat;
            }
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
                $title = FirmContract::TITLE[$contract->type];
                if ($contract->type == FirmContract::PL_BO_SUNG || $contract->type == FirmContract::HDDA_PLBS) {
                    $content = "Bạn có một phụ lục bổ sung $title cần duyệt từ " . $user_info->fullname;
                    $url = route("firmContractAdditionAnnexes.supportAccounting", $contract->id, false);
                } else {
                    $content = "Bạn có một $title cần duyệt từ " . $user_info->fullname;
                    if ($contract->type == FirmContract::HOP_DONG_NGUYEN_TAC || $contract->type == FirmContract::HDNT_PLBS) {
                        $url = route("principleContract.supportAccounting", $contract->id, false);
                    } else {
                        $url = route("firmContract.supportAccounting", $contract->id, false);
                    }
                }

                foreach ($department_employee_ids as $department_employee_id) {
                    NotificationHelper::sendNotify($department_employee_id, $url, $content);
                }
            }
        }

        // cập nhật trạng thái báo giá đã lập hợp đồng.
        $quotation->status = FirmQuotation::DA_LAP_HD;
        $quotation->save();

        return $contract;
    }

    /**
     * @param $payments
     * @param $contract
     * @return void
     */
    private function syncPayments($payments, $contract)
    {
        FirmContractProcessPayment::query()->where('firm_contract_id', $contract->id)->delete();
        if ($payments) {
            foreach ($payments as $payment) {
                $item = new FirmContractProcessPayment();
                $item->fill($payment);
                $item->firm_contract_id = $contract->id;
                $item->save();
            }
        }
    }

    /**
     * @param $data
     * @param $contract
     * @return void
     */
    private function syncDataFromQuotation($data, $contract)
    {
        $costs = array_merge($data['costs'] ?? [], $data['revenue_costs'] ?? []);
        $this->syncCostsFromQuotation($costs, $contract, auth()->user()->info);
        if (isset($data['tabs'])) {
            $this->syncTabsFromQuotation($data['tabs'], $contract);
        }
        if (isset($data['groups'])) {
            $this->syncGroupsFromQuotation($data['groups'], $contract);
        }

    }

    /**
     * @param $tabs
     * @param $contract
     * @return void
     */
    protected function syncTabsFromQuotation($tabs, $contract)
    {
        FirmContractTab::query()->where('firm_contract_id', $contract->id)->delete();
        FirmContractTabProduct::query()->where('firm_contract_id', $contract->id)->delete();
        foreach ($tabs as $tab) {
            $products = !empty($tab['products']) ? $tab['products'] : [];
            $total_extra = 0;
            foreach ($products as $key => $product) {
                $firm_quotation_product = FirmQuotationTabProduct::query()->find($product['firm_quotation_tab_product_id']);
                $total_extra += $product['price_extra'] * $firm_quotation_product->quantity;
                $products[$key]['product'] = $firm_quotation_product;
            }

            $firm_quotation_tab = FirmQuotationTab::query()->find($tab['firm_quotation_tab_id']);
            $t_attributes = $firm_quotation_tab->attributesToArray();
            $t_attributes['firm_quotation_tab_id'] = $firm_quotation_tab->id;
            $t_attributes['firm_contract_id'] = $contract->id;
            if (in_array($contract->type, [FirmContract::PL_BO_SUNG, FirmContract::HDDA_PLBS, FirmContract::HDNT_PLBS])) {
                $t_attributes['root_firm_contract_id'] = $contract->parent_contract_id;
            } else {
                $t_attributes['root_firm_contract_id'] = $t_attributes['firm_contract_id'];
            }
            $t_attributes['total_discount'] = $tab['total_discount'];
            $t_attributes['total_extra'] = $total_extra;
            $t_attributes['total_before_vat'] = $t_attributes['total_cost'] + $t_attributes['total_extra'] - $tab['total_discount'];
            $t_attributes['vat_cost'] = round($t_attributes['total_before_vat'] * $t_attributes['vat_percent'] / 100);
            $t_attributes['total_after_vat'] = $t_attributes['total_before_vat'] + $t_attributes['vat_cost'];

            $firm_contract_tab = new FirmContractTab();
            $firm_contract_tab->fill($t_attributes);
            $firm_contract_tab->vat_cost = 0;
            $firm_contract_tab->save();

            $rate = 0;
            if (($firm_contract_tab->total_cost + $firm_contract_tab->total_extra) > 0) {
                $rate = $firm_contract_tab->total_discount / ($firm_contract_tab->total_cost + $firm_contract_tab->total_extra);
            }

            $rate = 1 - $rate;

            foreach ($products as $product) {
                $firm_quotation_product = $product['product'];
                $p_attributes = $firm_quotation_product->attributesToArray();
                $p_attributes['parent_id'] = $firm_contract_tab->id;
                $p_attributes['firm_quotation_tab_product_id'] = $firm_quotation_product->id;
                $p_attributes['firm_contract_id'] = $contract->id;
                $p_attributes['price_extra'] = $product['price_extra'];
                if (in_array($contract->type, [FirmContract::HOP_DONG_NGUYEN_TAC, FirmContract::DON_HANG_NGUYEN_TAC, FirmContract::DHNT_PLG, FirmContract::HDNT_PLBS])) {
                    $p_attributes['allocated_price'] = $p_attributes['price_with_extra'] = $product['allocated_price'];
                } else {
                    $p_attributes['price_with_extra'] = $p_attributes['price'] + $product['price_extra'];
                    $p_attributes['allocated_price'] = $p_attributes['price_with_extra'] * $rate;
                }
                $p_attributes['vat_percent'] = $firm_contract_tab->vat_percent;
                $p_attributes['sale_max_percent'] = Product::getPriceByUnitAndType(
                    $firm_quotation_product->product_id,
                    $firm_quotation_product->unit_id,
                    $contract->price_type
                )->sale_max_percent;

                // lưu hệ số quy đổi giá bán
                $company_id = auth()->user()->info->company_id;
                $price_type_coefficient = CompanyPriceTypes::query()->where('company_id', $company_id)->where('price_type_id', $contract->price_type)->value('coefficient');
                $p_attributes['price_type_coefficient'] = $price_type_coefficient ?? 1;

                // lưu hệ số quy đổi hàng hóa
                $product_obj = Product::query()->find($product['product_id']);
                $product_type_coefficient = CompanyProductTypes::query()->where('company_id', $company_id)->where('product_type_id', $product_obj->product_type)->value('coefficient');
                $p_attributes['product_type_coefficient'] = $product_type_coefficient ?? 1;

                // tính đơn giá net
                $p_attributes['net_price'] = $p_attributes['price'] - ($p_attributes['price'] * $p_attributes['sale_max_percent'] / 100);
                $p_attributes['standard_price'] = $p_attributes['net_price'] * $price_type_coefficient * $product_type_coefficient;

                $firm_contract_product = new FirmContractTabProduct();
                $firm_contract_product->fill($p_attributes);
                $firm_contract_product->root_quantity = $firm_contract_product->quantity;
                $firm_contract_product->root_firm_contract_id = $firm_contract_tab->root_firm_contract_id;

                if (in_array($contract->type, [FirmContract::HOP_DONG_NGUYEN_TAC, FirmContract::HDNT_PLBS])) {
                    $product['total_cost'] = ($product['quantity'] * $product['allocated_price']);
                } else {
                    $product['total_cost'] = ($product['quantity'] * $product['price']);
                }
                $contract->total_product_cost += $product['total_cost'];
                $firm_contract_product->save();
                $firm_contract_tab->vat_cost += ($firm_contract_product->allocated_price * $firm_contract_product->quantity * $firm_contract_tab->vat_percent / 100);
            }
            $contract->total_product_extra += $total_extra;
            $contract->total_product_vat += $firm_contract_tab->vat_cost;

            $contract->total_extra += $total_extra;
            $contract->total_vat += $firm_contract_tab->vat_cost;
        }
    }

    /**
     * @param $groups
     * @param $contract
     * @return void
     */
    protected function syncGroupsFromQuotation($groups, $contract)
    {
        FirmContractGroup::query()->where('firm_contract_id', $contract->id)->delete();
        FirmContractGroupProduct::query()->where('firm_contract_id', $contract->id)->delete();

        foreach ($groups as $group) {
            $products = $group['products'];
            $total_extra = 0;
            foreach ($products as $key => $product) {
                $firm_quotation_product = FirmQuotationGroupProduct::query()->find($product['firm_quotation_group_product_id']);
                $total_extra += $product['price_extra'] * $firm_quotation_product->quantity;
                $products[$key]['product'] = $firm_quotation_product;
            }
            $firm_quotation_group = FirmQuotationGroup::query()->find($group['firm_quotation_group_id']);
            $g_attributes = $firm_quotation_group->attributesToArray();
            $g_attributes['firm_contract_id'] = $contract->id;
            $g_attributes['firm_quotation_group_id'] = $group['firm_quotation_group_id'];
            $g_attributes['total_extra'] = $total_extra;
            $g_attributes['total_discount'] = $group['total_discount'];
            $g_attributes['total_before_vat'] = $g_attributes['total_cost'] + $g_attributes['total_extra'] - $g_attributes['total_discount'];
            $g_attributes['vat_cost'] = round($g_attributes['total_before_vat'] * $g_attributes['vat_percent'] / 100);
            $g_attributes['total_after_vat'] = $g_attributes['total_before_vat'] + $g_attributes['vat_cost'];

            $firm_contract_group = new FirmContractGroup();
            $firm_contract_group->fill($g_attributes);
            $firm_contract_group->save();

            foreach ($products as $product) {
                $firm_quotation_product = $product['product'];
                $p_attributes = $firm_quotation_product->attributesToArray();
                $p_attributes['parent_id'] = $firm_contract_group->id;
                $p_attributes['firm_quotation_group_product_id'] = $firm_quotation_product->id;
                $p_attributes['firm_contract_id'] = $contract->id;
                $p_attributes['price_extra'] = $product['price_extra'];
                $p_attributes['price_with_extra'] = $p_attributes['price'] + $product['price_extra'];
                $p_attributes['sale_max_percent'] = Product::getPriceByUnitAndType(
                    $firm_quotation_product->product_id,
                    $firm_quotation_product->unit_id,
                    $contract->price_type
                )->sale_max_percent;

                $firm_contract_product = new FirmContractGroupProduct();
                $firm_contract_product->fill($p_attributes);
                $firm_contract_product->save();
            }
        }
    }

    /**
     * @param $costs
     * @param $contract
     * @param $user_info
     * @return void
     */
    public function syncCostsFromQuotation($costs, $contract, $user_info)
    {
        FirmContractCost::query()->where('firm_contract_id', $contract->id)->delete();
        foreach ($costs as $cost) {
            $firm_quotation_cost = FirmQuotationCost::query()->find($cost['firm_quotation_cost_id']);
            $c_attributes = $firm_quotation_cost->attributesToArray();
            $c_attributes['firm_quotation_cost_id'] = $cost['firm_quotation_cost_id'];
            $c_attributes['firm_contract_id'] = $contract->id;
            if ($contract->type == FirmContract::PL_BO_SUNG || $contract->type == FirmContract::HDDA_PLBS) {
                $c_attributes['root_firm_contract_id'] = $contract->parent_contract_id;
            } else {
                $c_attributes['root_firm_contract_id'] = $c_attributes['firm_contract_id'];
            }
            $c_attributes['value_extra'] = $cost['value_extra'] ?? 0;
            $c_attributes['allocated_price'] = $cost['allocated_price'] ?? null;
            $c_attributes['value_discount'] = $cost['value_discount'] ?? 0;
            if (in_array($contract->type, [FirmContract::HOP_DONG_NGUYEN_TAC, FirmContract::HDNT_PLBS])) {
                $c_attributes['value_before_vat'] = $c_attributes['allocated_price'] + $c_attributes['value_extra'] - $c_attributes['value_discount'];
            } else {
                $c_attributes['value_before_vat'] = $c_attributes['price'] + $c_attributes['value_extra'] - $c_attributes['value_discount'];
            }
            $c_attributes['vat_cost'] = round($c_attributes['value_before_vat'] * $c_attributes['vat_percent'] / 100);
            $c_attributes['value_after_vat'] = $c_attributes['value_before_vat'] + $c_attributes['vat_cost'];

            $cost_obj = Cost::query()->find($cost['cost_id']);
            $c_attributes['sale_max_percent'] = $cost_obj->sale_max_percent;
            $c_attributes['coefficient_cost_price'] = $cost_obj->rate_value_capital;
            $company_cost = CompanyCost::query()
                ->where('cost_id', $cost['cost_id'])
                ->where('company_id', $user_info->company_id)->first();
            $c_attributes['company_discount_percent'] = $company_cost ? $company_cost->discount : 0;

            // lưu hệ số quy đổi giá bán
            $price_type_coefficient = CompanyPriceTypes::query()->where('company_id', $user_info->company_id)->where('price_type_id', 99)->value('coefficient');
            $c_attributes['price_type_coefficient'] = $price_type_coefficient ?? 1;

            // lưu hệ số quy đổi hàng hóa
            $product_type_coefficient = CompanyProductTypes::query()->where('company_id', $user_info->company_id)->where('product_type_id', 'service')->value('coefficient');
            $c_attributes['product_type_coefficient'] = $product_type_coefficient ?? 1;

            // tính đơn giá net
            $c_attributes['net_price'] = $c_attributes['price'] - ($c_attributes['price'] * $c_attributes['company_discount_percent'] / 100);
            $c_attributes['standard_price'] = $c_attributes['net_price'] * $price_type_coefficient * $product_type_coefficient;


            $firm_contract_cost = new FirmContractCost();
            $firm_contract_cost->fill($c_attributes);

            if ($firm_contract_cost->revenue_calculation) {
                if (in_array($contract->type, [FirmContract::HOP_DONG_NGUYEN_TAC, FirmContract::HDNT_PLBS])) {
                    $contract->total_revenue_cost += $firm_contract_cost->allocated_price;
                } else {
                    $contract->total_revenue_cost += $firm_contract_cost->price;
                }
                $contract->total_revenue_extra += $firm_contract_cost->value_extra;
                $contract->total_revenue_discount += $firm_contract_cost->value_discount;
                $contract->total_revenue_vat += $firm_contract_cost->vat_cost;
            } else {
                $contract->total_other_cost += $firm_contract_cost->price;
                $contract->total_other_extra += $firm_contract_cost->value_extra;
                $contract->total_other_discount += $firm_contract_cost->value_discount;
                $contract->total_other_vat += $firm_contract_cost->vat_cost;
            }

            $firm_contract_cost->save();

            $contract->total_extra += $firm_contract_cost->value_extra;
            $contract->total_discount += $firm_contract_cost->value_discount;
            $contract->total_vat += $firm_contract_cost->vat_cost;
        }
    }

    /**
     * @param $id
     * @return array
     */
    public function getDataForShow($id): array
    {
        $contract = FirmContract::query()
            ->where('id', $id)
            ->with([
                'tabs' => function ($q) {
                    $q->with([
                        'products' => function ($q) {
                            $q->select(['*', 'product_attributes as attribute_products', 'root_quantity as quantity']);
                        }
                    ]);
                },
                'groups' => function ($q) {
                    $q->with([
                        'products' => function ($q) {
                            $q->select(['*', 'product_attributes as attribute_products']);
                        }
                    ]);
                },
                'firm_quotation',
                'costs',
                'revenue_costs',
                'payments',
                'customer' => function ($q) {
                    $q->with([
                        'deputies' => function ($query) {
                            $query->select(['name', 'role', 'id', 'customer_id']);
                        },
                        'customer_vehicle_manufacts'
                    ]);
                },
                'signer' => function ($q) {
                    $q->with([
                        'info' => function ($query) {
                            $query->select(['fullname', 'id']);
                        }
                    ])
                        ->with([
                            // 'roles' => function ($query) {
                            //     $query->select(['id', 'display_name'])->where('company_id',
                            //         auth()->user()->info->company_id);
                            // }
                            'roles' => function ($query) {
                                $query->select(['id', 'display_name']);
                            }
                        ]);
                },
                'final_products',
                'decrease_annexes' => function ($q) {
                    $q->select([
                        'id',
                        'code',
                        'parent_contract_id'
                    ])->whereNotIn('status', [FirmContract::TU_CHOI, FirmContract::HUY, FirmContract::DANG_TAO]);
                },
                'addition_annexes' => function ($q) {
                    $q->select([
                        'id',
                        'code',
                        'parent_contract_id'
                    ])->whereNotIn('status', [FirmContract::TU_CHOI, FirmContract::HUY, FirmContract::DANG_TAO]);
                },
                'employee_create.info',
                'combo_categories' => function ($qc) {
                    $qc->with([
                        'combo_campaigns' => function ($q) {
                            $q->with([
                                'calculated_combo' => function ($q1) {
                                    $q1->with([
                                        'options' => function ($q3) {
                                            $q3->with([
                                                'products' => function ($q4) {
                                                    $q4->with([
                                                        'product' => function ($q5) {
                                                            $q5->with([
                                                                'brand' => function ($q6) {
                                                                    $q6->select(['id', 'name']);
                                                                }
                                                            ])->select(['id', 'brand_id', 'avatar']);
                                                        },
                                                    ]);
                                                }
                                            ]);
                                        }
                                    ]);
                                },
                                'products'
                            ]);
                        }
                    ]);
                }
            ])
            ->first();
            for ($i = 0; $i < count($contract->combo_categories); $i++) {
                $combo_campaigns = [];
                $gifts = [];
                for($j = 0; $j < count($contract->combo_categories[$i]->combo_campaigns); $j++) {
                    $c = $contract->combo_categories[$i]->combo_campaigns[$j];
                    $tmp = ComboCampaign::getDataForUse($c->combo_campaign_id);
                    $tmp->calculated_combo = $c->calculated_combo;
                    $tmp->setted_products = $c->products;
                    if($c->type == '2') {
                        $tmp->group_ids = ComboCampaignGroup::where('parent_id', $c->combo_campaign_id)->pluck('combo_campaign_id')->toArray();
                        $tmp->group_texts = implode(', ', ComboCampaign::whereIn('id', $tmp->group_ids)->pluck('code')->toArray());
                        array_push($gifts, $tmp);
                    } else {
                        array_push($combo_campaigns, $tmp);
                    }
                }
                $contract->combo_categories[$i]->combo_campaign_news = $combo_campaigns;
                $contract->combo_categories[$i]->gifts = $gifts;
            }

        $result = $contract->toArray();
        for ($i = 0; $i < count($result['combo_categories']); $i++) {
            $result['combo_categories'][$i]['combo_campaigns'] = $result['combo_categories'][$i]['combo_campaign_news'];
        }
        $result['market_costs'] = $result['market_costs'] ? json_decode($result['market_costs']) : null;
        return $result;
    }

    /**
     * @param $firm_contract
     * @return Builder[]|Collection
     */
    public function getExportSummary($firm_contract)
    {
        $products = FirmContractTabProduct::query()
            ->select([
                'firm_contract_tab_products.firm_contract_id',
                'product_id',
                'product_name',
                'code',
                'unit_id',
                'unit_name',
                'model_name',
                'root_quantity as quantity',
                'exported_qty',
                'price',
                'price_extra',
                'allocated_price',
                'name',
                'firm_contract_tab_products.parent_id as firm_contract_tab_id'
            ])
            ->join('firm_contract_tabs', 'firm_contract_tabs.id', '=', 'firm_contract_tab_products.parent_id')
            ->where('firm_contract_tab_products.root_firm_contract_id', $firm_contract->id)
            ->get();
        $rows = $this->getApprovedTimeOfProducts($firm_contract->id);
        foreach ($products as $product) {
            $product->price = $product->exported_price = $product->price + $product->price_extra;
            if (isset($rows[$product->product_id])) {
                $product->approved_times = $rows[$product->product_id];
            }
        }
        return $products;
    }

    /**
     * @param $firm_contract_id
     * @return array
     */
    private function getApprovedTimeOfProducts($firm_contract_id): array
    {
        $rows = ProductExportDetail::query()
            ->select('product_id', 'approved_time')
            ->join('product_exports', 'product_exports.id', '=', 'product_export_details.parent_id')
            ->where('firm_contract_id', $firm_contract_id)
            ->whereNotNull('approved_time')
            ->orderBy('approved_time')
            ->get();
        $products = [];
        foreach ($rows as $row) {
            if (!isset($products[$row->product_id])) {
                $products[$row->product_id] = [];
            }
            $products[$row->product_id][] = Carbon::make($row->approved_time)->format('d/m/Y');
        }
        return $products;
    }

    /**
     * @param $id
     * @return array
     */
    public function getDataForEdit($id): array
    {
        $contract = FirmContract::query()
            ->where('id', $id)
            ->with([
                'tabs' => function ($q) {
                    $q->with([
                        'products' => function ($q) {
                            $q->select(['*', 'product_attributes as attribute_products']);
                        }
                    ]);
                },
                'groups' => function ($q) {
                    $q->with([
                        'products' => function ($q) {
                            $q->select(['*', 'product_attributes as attribute_products']);
                        }
                    ]);
                },
                'firm_quotation',
                'costs',
                'revenue_costs',
                'payments',
                'customer' => function ($q) {
                    $q->with([
                        'deputies' => function ($query) {
                            $query->select(['name', 'role', 'id', 'customer_id']);
                        },
                        'customer_vehicle_manufacts'
                    ]);
                },
                'signer' => function ($q) {
                    $q->with([
                        'info' => function ($query) {
                            $query->select(['fullname', 'id']);
                        }
                    ])
                        ->with([
                            'roles' => function ($query) {
                                $query->select(['id', 'display_name'])->where('company_id',
                                    auth()->user()->info->company_id);
                            }
                        ]);
                },
                'employee_create.info',
                'combo_categories' => function ($qc) {
                    $qc->with([
                        'combo_campaigns' => function ($q) {
                            $q->with([
                                'calculated_combo' => function ($q1) {
                                    $q1->with([
                                        'options' => function ($q3) {
                                            $q3->with([
                                                'products' => function ($q4) {
                                                    $q4->with([
                                                        'product' => function ($q5) {
                                                            $q5->with([
                                                                'brand' => function ($q6) {
                                                                    $q6->select(['id', 'name']);
                                                                }
                                                            ])->select(['id', 'brand_id', 'avatar']);
                                                        },
                                                    ]);
                                                }
                                            ]);
                                        }
                                    ]);
                                },
                                'products'
                            ]);
                        }
                    ]);
                }
            ])
            ->first();
            for ($i = 0; $i < count($contract->combo_categories); $i++) {
                $combo_campaigns = [];
                $gifts = [];
                for($j = 0; $j < count($contract->combo_categories[$i]->combo_campaigns); $j++) {
                    $c = $contract->combo_categories[$i]->combo_campaigns[$j];
                    $tmp = ComboCampaign::getDataForUse($c->combo_campaign_id);
                    $tmp->calculated_combo = $c->calculated_combo;
                    $tmp->setted_products = $c->products;
                    if($c->type == '2') {
                        $tmp->group_ids = ComboCampaignGroup::where('parent_id', $c->combo_campaign_id)->pluck('combo_campaign_id')->toArray();
                        $tmp->group_texts = implode(', ', ComboCampaign::whereIn('id', $tmp->group_ids)->pluck('code')->toArray());
                        array_push($gifts, $tmp);
                    } else {
                        array_push($combo_campaigns, $tmp);
                    }
                }
                $contract->combo_categories[$i]->combo_campaign_news = $combo_campaigns;
                $contract->combo_categories[$i]->gifts = $gifts;
            }

        $result = $contract->toArray();
        for ($i = 0; $i < count($result['combo_categories']); $i++) {
            $result['combo_categories'][$i]['combo_campaigns'] = $result['combo_categories'][$i]['combo_campaign_news'];
        }
        $result['market_costs'] = $result['market_costs'] ? json_decode($result['market_costs']) : null;
        return $result;
    }

    /**
     * @param $contract
     * @param $user_id
     * @return bool
     */
    public function overMaxExtraPricePercent($contract, $user_id): bool
    {
        $approver_ids = EmployeeManageDepartment::query()
            ->where('department_id', $contract->department_id)
            ->pluck('employee_id')
            ->toArray();
        $max_extra_price_percent = $contract->employee_create->info->department->max_extra_price_percent ?? null;
        if ($max_extra_price_percent && in_array($user_id, $approver_ids)) {
            $percent = intval($contract->total_cost ) ? $contract->total_extra / $contract->total_cost * 100 : 0;
            if($percent > $max_extra_price_percent) {
                if (auth()->user()->isRole('Giám đốc')) return false;
                return true;
            }
        }
        return false;
    }

    /**
     * @param $contract
     * @return bool
     */
    public function hasProductAdjustmentPrice($contract): bool
    {
        $products = $contract->products;
        foreach ($products as $product) {
            if ($product->price != $product->allocated_price) {
                return true;
            }
        }
        return false;
    }

    /**
     * @param $contract_id
     * @return array
     */
    public static function canCreateLiquidationRecord($contract_id): array
    {
        $record = LiquidationRecord::query()
            ->where(['contractable_id' => $contract_id, 'contractable_type' => FirmContract::class])
            ->first();
        if ($record) {
            return [false, "Hợp đồng đã có biên bản thanh lý"];
        }

        $contract = FirmContract::query()
            ->select([
                'id',
                'customer_id',
                'customer_name',
                'identity_card_number',
                'customer_address',
                'customer_mobile',
                'note',
                'code',
                'payed_cost',
                'created_by'
            ])
            ->with([
                'employee_create.info.department',
                'final_products',
                'addition_annexes.employee_create.info.department',
                'addition_annexes.final_products'
            ])
            ->where('id', $contract_id)
            ->first();
        if ($contract->created_by != Auth::id()) {
            return [false, "Bạn không có quyền tạo biên bản thanh lý cho hợp đồng này."];
        }

        list ($status, $message) = self::isExportedAndAccounted($contract);
        if (!$status) {
            return [$status, $message];
        }

        if ($contract->addition_annexes) {
            $addition_annexes = $contract->addition_annexes;
            foreach ($addition_annexes as $addition_annex) {
                list ($status, $message) = self::isExportedAndAccounted($addition_annex);
                if (!$status) {
                    return [$status, $message];
                }
            }
        }

        $is_over_debt = AccountDetailService::checkDebtIsOverByAccountNumber(1311, $contract_id, FirmContract::class);
        if ($is_over_debt) {
            return [true, $contract];
        }

        return [false, "Hợp đồng chưa thanh toán hết công nợ"];
    }


    /**
     * @param $contract
     * @param string $prefix
     * @return array
     */
    public static function isExportedAndAccounted($contract, string $prefix = "Hợp đồng"): array
    {
        $isOK = true;
        if (!$contract->accounted_delivery_cost && (floatval($contract->delivery_after_decrease_annex) && floatval($contract->delivery_after_decrease_annex) > 0)) {
            return [false, $prefix . " chưa hạch toán hết chi phí vận chuyển."];
        }

        $services_accounting = ServiceAccounting::query()
            ->where([
                'contractable_id' => $contract->id,
                'contractable_type' => FirmContract::class,
                'status' => 2
            ])
            ->with('items', 'costs')
            ->get();

        $service_accounting_cost_ids = [];
        foreach ($services_accounting as $service_accounting) {
            foreach ($service_accounting->costs as $c) {
                $service_accounting_cost_ids[] = $c->cost_id;
            }
        }

        // hạch toán hết chi phí
        $costs = array_merge($contract->revenue_costs->toArray(), $contract->costs->toArray());
        foreach ($costs as $cost) {
            if (in_array($cost['cost_id'],
                    $service_accounting_cost_ids) || (isset($cost['is_decrease']) && $cost['is_decrease'])) {

            } else {
                $isOK = false;
                break;
            }
        }
        if (!$isOK) {
            return [false, $prefix . " chưa hạch toán hết dịch vụ sửa chữa, chi phí"];
        }

        $products = $contract->products;
        foreach ($products as $p) {
            // * 100 và làm tròn để tránh trường hợp + lẻ
            if (round($p->quantity * 100) > 0 && round($p->quantity * 100) > round($p->exported_qty * 100 + $p->returned_qty * 100)) {
                $isOK = false;
                break;
            }
        }
        if (!$isOK) {
            return [false, $prefix . " chưa hạch toán xuất hàng"];
        }

        // $product_promotions = $contract->product_promotions;
        // foreach ($product_promotions as $p) {
        //     // * 100 và làm tròn để tránh trường hợp + lẻ
        //     if (round($p->take_qty * 100) > 0 && round($p->take_qty * 100) > round($p->exported_qty * 100)) {
        //         $isOK = false;
        //         break;
        //     }
        // }
        // if (!$isOK) {
        //     return [false, $prefix . " chưa xuất hết hàng khuyến mại"];
        // }

        $addition_annexes = $contract->addition_annexes;
        foreach ($addition_annexes as $addition_annex) {
            list ($status, $message) = self::isExportedAndAccounted($addition_annex, "Phụ lục bổ sung");
            if (!$status) {
                return [$status, $message];
            }
        }

        return [true, ""];
    }

    /**
     * @param $contract
     * @return array
     */
    public static function isApprovedAllAnnex($contract): array
    {
        $all_annexes = $contract->all_annexes;
        foreach ($all_annexes as $annex) {
            if ($annex->status == FirmContract::DANG_TAO) {
                return [
                    false,
                    "Hợp đồng có " . ($annex->type == FirmContract::PL_BO_SUNG || $contract->type == FirmContract::HDDA_PLBS ? "phụ lục bổ sung" : "phụ lục giảm") . " đang tạo."
                ];
            } elseif ($annex->status == FirmContract::CHO_DUYET) {
                return [
                    false,
                    "Hợp đồng có " . ($annex->type == FirmContract::PL_BO_SUNG || $contract->type == FirmContract::HDDA_PLBS ? "phụ lục bổ sung" : "phụ lục giảm") . " chưa duyệt."
                ];
            }
            elseif ($annex->status == FirmContract::TU_CHOI) {
                return [
                    false,
                    "Hợp đồng có " . ($annex->type == FirmContract::PL_BO_SUNG || $contract->type == FirmContract::HDDA_PLBS ? "phụ lục bổ sung" : "phụ lục giảm") . " không duyệt."
                ];
            }
        }
        return [true, ""];
    }

    /**
     * @param $contractable_id
     * @return array
     */
    public static function getProductsSummary($contractable_id): array
    {
        $contracts = FirmContractTabProduct::query()
            ->select([
                'product_id',
                'product_name',
                'code',
                'brand_id',
                'brand_name',
                'model_id',
                'model_name',
                'unit_id',
                'unit_name',
            ])
            ->selectRaw(DB::raw('SUM(root_quantity) as quantity'))
            ->selectRaw(DB::raw('SUM(exported_qty) as exported_qty'))
            ->selectRaw(DB::raw('SUM(returned_qty) as returned_qty'))
            ->where(function ($sql) use ($contractable_id) {
                $sql->where('firm_contract_id', $contractable_id)
                    ->orWhere('root_firm_contract_id', $contractable_id);
            })
            ->whereHas('firm_contract', function($q) {
                $q->where('type', '!=', 3);
            })
            ->groupBy([
                'product_id',
                'brand_id',
                'brand_name',
                'model_id',
                'model_name',
                'unit_id',
                'unit_name',
            ]);

        $contractAnnexes = FirmContractTabProduct::query()
            ->select([
                'product_id',
            ])
            ->selectRaw(DB::raw('SUM(quantity) as quantity'))
            ->where(function ($sql) use ($contractable_id) {
                $sql->where('firm_contract_id', $contractable_id)
                    ->orWhere('root_firm_contract_id', $contractable_id);
            })
            ->whereHas('firm_contract', function($q) {
                $q->where('type', '=', 3);
            })
            ->groupBy([
                'product_id',
                'brand_id',
                'brand_name',
                'model_id',
                'model_name',
                'unit_id',
                'unit_name',
            ]);

        $query = DB::query()->fromSub($contracts, 'ct')
            ->leftJoinSub($contractAnnexes, 'ctan', function ($join) {
                $join->on('ctan.product_id', '=', 'ct.product_id');
            })
            ->select([
                'ct.product_id',
                'ct.product_name',
                'ct.code',
                'ct.brand_id',
                'ct.brand_name',
                'ct.model_id',
                'ct.model_name',
                'ct.unit_id',
                'ct.unit_name',
                'ct.exported_qty',
                'ct.returned_qty',
                DB::raw('(COALESCE(ct.quantity, 0) -
                    COALESCE(ctan.quantity, 0)) AS quantity')
            ])
            ->get()
            ->toArray();

        return $query;
    }

    /**
     * @param $contractable_id
     * @param $product_id
     * @return array
     */
    public static function getProductSummary($contractable_id, $product_id): array
    {
        return FirmContractTabProduct::query()
            ->select([
                'product_id',
                'product_name',
                'code',
                'brand_id',
                'brand_name',
                'model_id',
                'model_name',
                'unit_id',
                'unit_name',
                'guarantee',
                'guarantee_type',
                'quantity'
            ])
            ->selectRaw(DB::raw('SUM(root_quantity) as quantity'))
            ->selectRaw(DB::raw('SUM(exported_qty) as exported_qty'))
            ->selectRaw(DB::raw('SUM(returned_qty) as returned_qty'))
            ->where('product_id', $product_id)
            ->where(function ($sql) use ($contractable_id) {
                $sql->where('firm_contract_id', $contractable_id)
                    ->orWhere('root_firm_contract_id', $contractable_id);
            })
            ->groupBy([
                'product_id',
                'product_name',
                'code',
                'brand_id',
                'brand_name',
                'model_id',
                'model_name',
                'unit_id',
                'unit_name',
                'guarantee',
                'guarantee_type',
            ])
            ->get()
            ->toArray();
    }

    public function validateEmployee (Request $request)
    {
        $main_employees = $request->department_main['employees'];
        $invalid = false;
        $mess = '';
        $ids = [];
        foreach ($main_employees as $employee) {
            if (in_array($employee['employee_id'], $ids)) {
                $invalid = true;
                $mess = 'Nhân viên phòng thực hiện trùng!';
            } else {
                $ids[] = $employee['employee_id'];
            }
        }
        foreach ($request->departments_support as $department_support) {
            $sp_employees = $department_support['employees'] ?? [];
            $ids = [];
            foreach ($sp_employees as $employee) {
                if (in_array($employee['employee_id'], $ids)) {
                    $invalid = true;
                    $mess = 'Nhân viên phòng hỗ trợ trùng!';
                } else {
                    $ids[] = $employee['employee_id'];
                }
            }
        }

        return [$invalid, $mess];
    }

    public function getDataForExport($data, $request, $user = null) {
        $current_user = $user ?? auth()->user();
        $result['HEADER'] = $current_user->info->company->header;
        $result['COUNT_DATA'] = count($data);
        if ($request->contract_type == FirmContract::HOP_DONG) {
            $result['CHI_TIET'] = $this->getTableList($data, $request);
            $result['TITLE'] = 'DANH SÁCH HỢP ĐỒNG VẬT TƯ - HÀNG HÓA - THIẾT BỊ';
            $result['COLSPAN'] = 9;
            $result['WIDTH'] = 1380;
            $result['COLUMN'] = 'D';
        } else if ($request->contract_type == FirmContract::PL_BO_SUNG) {
            $result['CHI_TIET'] = $this->getTableAdditionAnnexList($data, $request);
            $result['TITLE'] = 'DANH SÁCH PHỤ LỤC BỔ SUNG HĐ VẬT TƯ - HÀNG HÓA - THIẾT BỊ';
            $result['COLSPAN'] = 10;
            $result['WIDTH'] = 1660;
            $result['COLUMN'] = 'E';
        } else if ($request->contract_type == FirmContract::PL_GIAM) {
            $result['CHI_TIET'] = $this->getTableAdditionAnnexList($data, $request);
            $result['TITLE'] = 'DANH SÁCH PHỤ LỤC GIẢM HĐ VẬT TƯ - HÀNG HÓA - THIẾT BỊ';
            $result['COLSPAN'] = 10;
            $result['WIDTH'] = 1660;
            $result['COLUMN'] = 'E';
        } else if ($request->contract_type == FirmContract::HOP_DONG_DU_AN) {
            $result['CHI_TIET'] = $this->getTableList($data, $request);
            $result['TITLE'] = 'DANH SÁCH HỢP ĐỒNG DỰ ÁN';
            $result['COLSPAN'] = 9;
            $result['WIDTH'] = 1380;
            $result['COLUMN'] = 'D';
        } else if ($request->contract_type == FirmContract::HDDA_PLBS) {
            $result['CHI_TIET'] = $this->getTableAdditionAnnexList($data, $request);
            $result['TITLE'] = 'DANH SÁCH PHỤ LỤC BỔ SUNG HỢP ĐỒNG DỰ ÁN';
            $result['COLSPAN'] = 10;
            $result['WIDTH'] = 1660;
            $result['COLUMN'] = 'E';
        } else if ($request->contract_type == FirmContract::HDDA_PLG) {
            $result['CHI_TIET'] = $this->getTableAdditionAnnexList($data, $request);
            $result['TITLE'] = 'DANH SÁCH PHỤ LỤC GIẢM HỢP ĐỒNG DỰ ÁN';
            $result['COLSPAN'] = 10;
            $result['WIDTH'] = 1660;
            $result['COLUMN'] = 'E';
        } else if ($request->contract_type == FirmContract::HOP_DONG_NGUYEN_TAC) {
            $result['CHI_TIET'] = $this->getTableList($data, $request);
            $result['TITLE'] = 'DANH SÁCH HỢP ĐỒNG NGUYÊN TẮC';
            $result['COLSPAN'] = 9;
            $result['WIDTH'] = 1380;
            $result['COLUMN'] = 'D';
        } else if ($request->contract_type == FirmContract::HDNT_PLBS) {
            $result['CHI_TIET'] = $this->getTableAdditionAnnexList($data, $request);
            $result['TITLE'] = 'DANH SÁCH PHỤ LỤC BỔ SUNG HỢP ĐỒNG NGUYÊN TẮC';
            $result['COLSPAN'] = 10;
            $result['WIDTH'] = 1660;
            $result['COLUMN'] = 'E';
        } else if ($request->contract_type == FirmContract::DON_HANG_NGUYEN_TAC) {
            $result['CHI_TIET'] = $this->getTableList($data, $request);
            $result['TITLE'] = 'DANH SÁCH ĐƠN HÀNG NGUYÊN TẮC';
            $result['COLSPAN'] = 9;
            $result['WIDTH'] = 1380;
            $result['COLUMN'] = 'D';
        } else if ($request->contract_type == FirmContract::DHNT_PLG) {
            $result['CHI_TIET'] = $this->getTableAdditionAnnexList($data, $request);
            $result['TITLE'] = 'DANH SÁCH PHỤ LỤC GIẢM ĐƠN HÀNG NGUYÊN TẮC';
            $result['COLSPAN'] = 10;
            $result['WIDTH'] = 1660;
            $result['COLUMN'] = 'E';
        }
        return $result;
    }

    public function getTableList($data, $request){
        $table = '';

        $total_after_vat = 0;
        foreach ($data as $index => $item) {
            $status = array_find_el(FirmContract::STATUSES, function($el) use ($item) {
                return $el['id'] == $item->status;
            })['name'];

            $total_after_vat += $item['total_after_vat'];

            $table = $table . '<tr>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black">' .($index + 1). '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' . str_replace('&', ' &amp; ', $item['code'])  . '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' . (str_replace('&', ' &amp; ', $item->customer->code) .' - '. str_replace('&', ' &amp; ', $item['customer_name'])) . '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black">' .  ($item['total_after_vat']). '</td>';
            if ($request->contract_type == FirmContract::HOP_DONG_NGUYEN_TAC) {
                $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black">' .  ($item->until_date ? Carbon::parse($item->until_date)->format('d/m/Y') : '') . '</td>';
                $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' .  ($item->price_types ? str_replace('&', ' &amp; ', $item->price_types->name) : '') . '</td>';
            }
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' .  str_replace('&', ' &amp; ', $item->employee_create->fullname) . '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' .  Carbon::parse($item->created_at)->format('d/m/Y') . '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' .  ($item->approver ? str_replace('&', ' &amp; ', $item->approver->fullname) : '') . '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' .  ($item->approved_time ? (Carbon::parse($item->approved_time)->format('d/m/Y') ) : ""). '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' .  str_replace('&', ' &amp; ', $status) . '</td>';
            $table = $table . '</tr>';
        }

        $title = '';
        if ($request->contract_type == FirmContract::HOP_DONG_NGUYEN_TAC) {
            $title .= '<td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 160px; border: 1px solid black"><b>Hiệu lực đến ngày</b></td>';
            $title .= '<td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 160px; border: 1px solid black"><b>Bảng giá</b></td>';
        }

        $result = '<table style="width: 100%">
            <tbody>
            <tr>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 60px; border: 1px solid black"><b>STT</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 280px; border: 1px solid black"><b>Số hợp đồng</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 280px; border: 1px solid black"><b>Khách hàng</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 160px; border: 1px solid black"><b>Tổng thanh toán</b></td>
                ' . $title . '
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 120px; border: 1px solid black"><b>Người lập</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 120px; border: 1px solid black"><b>Ngày lập</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 120px; border: 1px solid black"><b>Người duyệt</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 120px; border: 1px solid black"><b>Ngày duyệt</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 120px; border: 1px solid black"><b>Trạng thái</b></td>
            </tr>

            ' . $table . '
            <tr>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black" colspan="2"><b>Tổng cộng</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black"><b>' . ($total_after_vat) . '</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"></td>
            </tr>
            </tbody>
        </table>';

        return $result;
    }

    public function getTableAdditionAnnexList($data){
        $table = '';

        $total_after_vat = 0;
        foreach ($data as $index => $item) {

            $status = array_find_el(FirmContract::STATUSES, function($el) use ($item) {
                return $el['id'] == $item->status;
            });

            $total_after_vat += $item['total_after_vat'];

            $table = $table . '<tr>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black">' .($index + 1). '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' . str_replace('&', ' &amp; ', $item['code'])  . '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' . ($item->parent_contract ? str_replace('&', ' &amp; ', $item->parent_contract->code) : '')  . '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' .  (str_replace('&', ' &amp; ', $item->customer->code) .' - '. str_replace('&', ' &amp; ', $item['customer_name'])). '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black">' .  ($item['total_after_vat']). '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' .  str_replace('&', ' &amp; ', $item->employee_create->fullname) . '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' .  Carbon::parse($item->created_at)->format('d/m/Y') . '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' .  ($item->approver ? str_replace('&', ' &amp; ', $item->approver->fullname) : '') . '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' .  ($item->approved_time ? (Carbon::parse($item->approved_time)->format('d/m/Y') ) : ""). '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' .  ($status ? str_replace('&', ' &amp; ', $status['name']) : '') . '</td>';
            $table = $table . '</tr>';
        }

        $result = '<table style="width: 100%">
            <tbody>
            <tr>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 60px; border: 1px solid black"><b>STT</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 280px; border: 1px solid black"><b>Số phụ lục</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 280px; border: 1px solid black"><b>Số hợp đồng</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 280px; border: 1px solid black"><b>Khách hàng</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 160px; border: 1px solid black"><b>Tổng thanh toán</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 120px; border: 1px solid black"><b>Người lập</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 120px; border: 1px solid black"><b>Ngày lập</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 120px; border: 1px solid black"><b>Người duyệt</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 120px; border: 1px solid black"><b>Ngày duyệt</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 120px; border: 1px solid black"><b>Trạng thái</b></td>
            </tr>

            ' . $table . '
            <tr>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black" colspan="3"><b>Tổng cộng</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black"><b>' . ($total_after_vat) . '</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"></td>
            </tr>
            </tbody>
        </table>';

        return $result;
    }
}
