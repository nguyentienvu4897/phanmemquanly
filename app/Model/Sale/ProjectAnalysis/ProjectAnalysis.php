<?php

namespace App\Model\Sale\ProjectAnalysis;

use App\BaseModel;
use App\Employee;
use App\Model\Common\File;
use App\Model\Product\ProductUnit;
use App\Model\Sale\Customer;
use App\Model\Sale\ProjectQuotation;
use App\Model\Sale\SupportAccounting;
use App\Traits\ContractApproveHistoryTrait;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\Auth;


/**
 * Class ProjectAnalysis
 * @property integer $project_quotation_id
 * @property float $total_cost
 * @property float $total_other_cost_before_discount
 * @property float $delivery_cost
 * @property float $cost_sale
 * @property float $total_other_cost_discount
 * @property float $delivery_cost_discount
 *
 * @property float $merchandise_discount_rate
 * @property float $service_discount_rate
 *
 * @property float $total_commission
 * @property float $commission_percent
 * @property float $customer_deposit
 * @property float $vat_customer_deposit
 * @property float $vat_customer_deposit_percent
 * @property float $commission_sub_deposit
 * @property float $cost_market_percent
 * @property float $vat_cost_market_percent
 * @property float $contract_business_income_tax_percent
 * @property float $revenue_rate_percent
 * @property float $revenue_rate
 * @property float $commission_received
 *
 * @property float $fee_money_slow_60_percent
 * @property float $fee_money_slow_120_percent
 * @property float $fee_money_slow_150_percent
 * @property float $fee_money_slow_151_percent
 *
 * @property float $disparity_employee_percent
 * @property float $disparity_head_department_percent
 * @property float $disparity_manager_percent
 *
 * @property float $commission_received_employee_percent
 * @property float $commission_received_head_department_percent
 * @property float $commission_received_manager_percent
 * @property float $risk_fund_percent
 * @property float $effect_contract_percent
 * @property float $capital_price
 *
 * @property float $fee_delivery
 * @property float $fee_loading
 * @property float $fee_install
 * @property float $fee_transfer
 * @property float $fee_profit_in_stock
 * @property float $fee_cost_other
 *
 * @property float $business_income_tax_percent
 * @property float $profit_in_progress_contract
 * @property float $commission_department_percent
 * @property float $commission_company_percent
 *
 * @property float $cpkh_percent
 * @property float $cpkh_cost
 * @property float $cptc_percent
 * @property float $cptc_cost
 * @property float $cpbqp_percent
 * @property float $cpbqp_cost
 * @property float $cpbld_percent
 * @property float $cpbld_cost
 * @property float $cp_khobac
 * @property float $vat_extra_cost_percent
 * @property float $vat_extra_cost
 * @package App\Model\Sale
 */

class ProjectAnalysis extends BaseModel
{
    use ContractApproveHistoryTrait;
    public const CHO_DUYET = 1;
    public const DA_DUYET = 2;
    public const TU_CHOI = 3;

    public const STATUSES = [
        [
            'id' => self::CHO_DUYET,
            'name' => 'Chờ duyệt',
            'type' => 'warning'
        ],
        [
            'id' => self::DA_DUYET,
            'name' => 'Đã duyệt',
            'type' => 'success'
        ],
        [
            'id' => self::TU_CHOI,
            'name' => 'Không duyệt',
            'type' => 'danger'
        ]
    ];

    protected $table = 'project_analysis';

    protected $fillable = [
        'project_quotation_id',
        'pre_payment',
        'supplier_name',

        'cpkh_percent',
        'cpkh_cost',
        'cptc_percent',
        'cptc_cost',
        'cpbqp_percent',
        'cpbqp_cost',
        'cpbld_percent',
        'cpbld_cost',
        'cp_khobac',
        'vat_extra_cost_percent',

        'market_cost_rate',
        'market_cost_amount',

        'cptt_tax',
        'tndn_tax',

        'revenue_calculate_percent',
        'commission_get_percent',

        'diff_employee_percent',
        'diff_employee_amount',
        'diff_part_lead_percent',
        'diff_part_lead_amount',
        'diff_department_lead_percent',
        'diff_department_lead_amount',

        'commission_employee_percent',
        'commission_employee_amount',
        'commission_part_lead_percent',
        'commission_part_lead_amount',
        'commission_department_lead_percent',
        'commission_department_lead_amount',

        'expected_effect_percent',

        'delivery_cost',
        'loading_cost',
        'install_cost',
        'transfer_cost',
        'money_transfer_cost',
        'stock_interest_cost',
        'other_cost',

        'interest_earnings',

        'project_department_percent',
        'project_department_commission',
        'project_company_percent',
        'status',
        'accounting_data_json',
        'source_of_capital',
        'vat_cost_price',
        'cost_price_after_vat',
        'approver_id'
    ];

    /**
     * @return string
     */
    public function generateCode()
    {
        $auth = auth()->user();
        $company_code = $auth->info->company->code ?? '';
        $prefix_code = "$company_code.PTG.";

        $this->code = autoGenerateCode(5, $prefix_code, self::class);
    }

    /**
     * Relationship
     */

    /**
     * @return BelongsTo
     */
    public function project_quotation()
    {
        return $this->belongsTo(ProjectQuotation::class);
    }

    /**
     * @return BelongsTo
     */
    public function approver()
    {
        return $this->belongsTo(Employee::class, 'approver_id', 'id');
    }

    /**
     * @return HasMany
     */
    public function tabs()
    {
        return $this->hasMany(ProjectAnalysisTab::class, 'parent_id', 'id');
    }

    /**
     * @return HasMany
     */
    public function products()
    {
        return $this->hasMany(ProjectAnalysisGroupProduct::class, 'project_analysis_id', 'id');
    }

    /**
     * @return HasMany
     */
    public function groups()
    {
        return $this->hasMany(ProjectAnalysisGroup::class, 'parent_id', 'id');
    }

    /**
     * @return HasMany
     */
    public function costs()
    {
        return $this->hasMany(ProjectAnalysisCost::class, 'parent_id', 'id')->where('revenue_calculation', false);
    }

    /**
     * @return HasMany
     */
    public function revenue_costs()
    {
        return $this->hasMany(ProjectAnalysisCost::class, 'parent_id', 'id')->where('revenue_calculation', true);
    }

    public function support_accounting()
    {
        return $this->belongsTo(SupportAccounting::class);
    }

    /**
     * @return MorphMany
     */
    public function valid_approve_documents()
    {
        return $this->morphMany(File::class, 'fileable');
    }

    /**
     * @return bool
     */
    public function canView() {
        if (Auth::user()->hasRole('Super Admin')) return true;
        if ($this->created_by == Auth::user()->id) return true;

        return false;
    }

    /**
     * @return bool
     */
    public function canDelete()
    {
        return $this->created_by == Auth::user()->id && $this->status == self::TU_CHOI;
    }

    /**
     * @return bool
     */
    public function canApprove()
    {
        if ($this->status != self::CHO_DUYET) return false;
        return $this->approver_id == Auth::id();
    }

    public static function getDataForEdit($id)
    {
        $quotation = self::where('id', $id)
            ->with([
                'tabs' => function ($q) {
                    $q->with([
                        'products' => function ($q) {
                            $q->with([
                                'real_product'
                            ]);
                        },
                        'quotation_template' => function ($q) {
                            $q->with([
                                'attachments'
                            ]);
                        }
                    ]);
                },
                'costs',
                'revenue_costs'
            ])
            ->first();

        $result = $quotation->toArray();
        foreach ($quotation->tabs as $index => $tab) {
            $products = [];
            foreach ($tab->products as $product) {
                $data = $product->attributesToArray();
//                $data['import_price'] = $product->import_price;

                array_push($products, $data);

            }
            $result['tabs'][$index]['products'] = $products;
        }


        return $result;
    }

    public static function getDataForShow($id)
    {
        $quotation = self::where('id', $id)
            ->with([
                'tabs' => function ($q) {
                    $q->with([
                        'products' => function ($q) {
                            $q->with([
                                'real_product'
                            ]);
                        },
                        'quotation_template' => function ($q) {
                            $q->with([
                                'attachments'
                            ]);
                        }
                    ]);
                },
                'costs',
                'revenue_costs',
                'support_accounting.department_main.employees',
                'support_accounting.departments_support.employees',
                'project_quotation.tabs.products',
                'project_quotation.groups.products',
                'project_quotation.costs',
            ])
            ->first();

        return $quotation->toArray();
    }

    /**
     * @param $request
     * @return Builder
     */
    public static function searchByFilter($request)
    {
        $query = self::with([
            'employee_create' => withInfo(),
            'approver' => withInfo(),
        ]);

        if ($request->type == 'all') {
            $query->where('status', '!=', self::CHO_DUYET)
                ->where('created_by', Auth::id());
        } elseif ($request->type == 'forApprover') {
            $query->where('approver_id',  Auth::id())
            ->where('status', self::CHO_DUYET);
        } else {
            $query->where('created_by', '=', Auth::id());
        }

        if (!empty($request->endDate)) {
            $query->where('created_at', '<=', addDay($request->endDate));
        }

        if (!empty($request->code)) {
            $query->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->status)) {
            $query->where('status', $request->status);
        }

        if (empty($request->get('order'))) {
            $query->orderBy('created_at', 'DESC');
        }

        return $query;
    }

    /**
     * @return void
     */
    public function approve()
    {
        $this->status = self::DA_DUYET;
        $this->approver_id = Auth::id();
        $this->approved_time = Carbon::now();
        $this->save();
    }

    /**
     * @return void
     */
    public function reject()
    {
        $this->status = self::TU_CHOI;
        $this->approver_id = Auth::id();
        $this->approved_time = Carbon::now();
        $this->save();
    }

    /**
     * @return void
     * @throws \Exception
     */
    public function removeFromDB() {
        ProjectAnalysisCost::where('parent_id', $this->id)->delete();
        ProjectAnalysisGroupProduct::where('project_analysis_id', $this->id)->delete();
        ProjectAnalysisGroup::where('parent_id', $this->id)->delete();
        ProjectAnalysisTabProduct::where('project_analysis_id', $this->id)->delete();
        ProjectAnalysisTab::where('parent_id', $this->id)->delete();// xóa dữ liệu ở bảng departments và employee
        $this->support_accounting->department_details()->delete();
        $this->support_accounting->departments()->delete();
        $this->support_accounting->employees()->delete();
        $this->support_accounting->delete();
        $this->delete();
    }

    /**
     * @param $suppliers
     * @return void
     */
    public function syncDataFromProjectQuotation($suppliers)
    {
        $project_quotation = $this->project_quotation;
        $this->syncTabsFromProjectQuotation($project_quotation->tabs, $suppliers);
        $this->syncGroupsFromProjectQuotation($project_quotation->groups);
        $this->syncCostsFromProjectQuotation($project_quotation->costs);
        $this->syncCostsFromProjectQuotation($project_quotation->revenue_costs);
    }

    /**
     * @param $tabs
     * @param $suppliers
     * @return void
     */
    public function syncTabsFromProjectQuotation($tabs, $suppliers)
    {
        foreach ($tabs as $tab) {
            $products = $tab->products;

            $tabAttributes = $tab->attributesToArray();
            foreach ($suppliers as $supplier) {
                if ($supplier['tab_id'] == $tabAttributes['id'] && isset($supplier['supplier_name'])) {
                    $tabAttributes['supplier_name'] = $supplier['supplier_name'];
                    break;
                }
            }
            $tabAttributes['parent_id'] = $this->id;
            unset($tabAttributes['id']);
            $pa_tab = ProjectAnalysisTab::create($tabAttributes);
            foreach ($products as $product) {
                $p = $product->attributesToArray();
                $p['parent_id'] = $pa_tab->id;
                $p['project_analysis_id'] = $this->id;

                $pu = ProductUnit::where('product_id', $p['product_id'])->where('unit_id', $p['unit_id'])->first();
                $p['import_price'] = $pu ? $pu->cost_price : 0;
                unset($p['id']);

                $row = new ProjectAnalysisTabProduct();
                $row->fill($p);
                $row->save();
            }
        }
    }

    /**
     * @param $groups
     * @return void
     */
    public function syncGroupsFromProjectQuotation($groups)
    {
        foreach ($groups as $group) {
            $products = $group->products;

            $groupAttributes = $group->attributesToArray();
            $groupAttributes['parent_id'] = $this->id;
            unset($groupAttributes['id']);
            $pa_tab = ProjectAnalysisGroup::create($groupAttributes);
            foreach ($products as $product) {
                $p = $product->attributesToArray();
                $p['parent_id'] = $pa_tab->id;
                $p['project_analysis_id'] = $this->id;
                $pu = ProductUnit::where('product_id', $p['product_id'])->where('unit_id', $p['unit_id'])->first();
                $p['import_price'] = $pu ? $pu->cost_price : 0;
                unset($p['id']);
                $row = new ProjectAnalysisGroupProduct();
                $row->fill($p);
                $row->save();
            }
        }
    }

    /**
     * @param $costs
     * @return void
     */
    public function syncCostsFromProjectQuotation($costs)
    {
        foreach ($costs as $cost) {
            $cost = $cost->attributesToArray();
            $cost['parent_id'] = $this->id;
            unset($cost['id']);
            $row = new ProjectAnalysisCost();
            $row->fill($cost);
            $row->save();
        }
    }

    /**
     * @param $project_analysis
     * @param $type
     * @return array
     */
    public static function printData($project_analysis, $type)
    {

        $employee_info = $project_analysis->project_quotation->employee->info;
        $employee_info_department = $project_analysis->project_quotation->employee->info->department;
        $customer = $project_analysis->project_quotation->customer;
        $deputy = $customer->deputies()->first();

        if ($customer->customer_type == Customer::TO_CHUC) {
            $deputy_name = $deputy->name;
            $deputy_role = $deputy->role;
        } else {
            $deputy_name = $customer->customer_name;
            $deputy_role = $deputy ? $deputy->role : '';
        }

        $result = [];
        $result['HEADER'] = $project_analysis->project_quotation->header;
        $result['TEN_NV'] = $employee_info->fullname;
        $result['PHONG_BAN'] = $employee_info_department->name;
        $result['TEN_KH'] = $customer->fullname;
        $result['TEN_DAI_DIEN_GIAO_DICH'] = $deputy_name;
        $result['CHUC_VU'] = $deputy_role;
        $result['SO_DT'] = $customer->mobile;

        if ($type == 'detail') {
            $result['NOI_DUNG'] = $project_analysis->print_detail;
        } else {
            $result['NOI_DUNG'] = $project_analysis->print_normal;
        }

        return $result;
    }

    /**
     * @return string
     */
    public function getPrintDetailAttribute()
    {

        $accounting_data_json =  json_decode($this->accounting_data_json);
        $content =  '';
        $content .= '
            <table style="width: 100%;">
                <thead>
                    <tr>
                        <td style="text-align: center"><b>STT</b></td>
                        <td style="text-align: center"><b>Chỉ tiêu</b></td>
                        <td style="text-align: center"><b>%</b></td>
                        <td style="text-align: center"><b>Số tiền</b></td>
                    </tr>
                </thead>
                <tbody>
                <tr class="font-weight-bold">
                    <td class="text-center w-10">1</td>
                    <td>Nguồn vốn</td>
                    <td class="text-right"></td>
                    <td class="text-right">'.$this->source_of_capital.'</td>
                </tr>
                <tr>
                <td class="text-center w-10 font-weight-bold">2</td>
                    <td class="font-weight-bold">Hiệu quả HĐ mong muốn
                    </td>
                    <td class="text-right">' . formatCurrency($accounting_data_json->expected_effect_percent) . '%


                    </td>
                    <td class="text-right">' . formatCurrency($accounting_data_json->expected_effect) . '

                    </td>
                </tr>
                <tr class="font-weight-bold">
                    <td class="text-center w-10">3</td>
                    <td>Giá trị hợp đồng trước thuế</td>
                    <td class="text-right"></td>
                    <td class="text-right">
                        ' . formatCurrency($accounting_data_json->total_without_vat) . '
                    </td>
                </tr>
                <tr>
                    <td class="text-center w-10">4</td>
                    <td>Thuế VAT (trên giá bán)</td>
                    <td class="text-right"></td>
                    <td class="text-right">
                        ' . formatCurrency($accounting_data_json->total_vat_cost) . '
                    </td>
                </tr>
                <tr>
                    <td class="text-center w-10">5</td>
                    <td>Giá trị hợp đồng sau thuế</td>
                    <td class="text-right"></td>
                    <td class="text-right">
                        ' . formatCurrency($accounting_data_json->payed_cost) . '
                    </td>
                </tr>

                <tr class="font-weight-bold">
                    <td class="text-center w-10">6</td>
                    <td class="font-weight-bold">Tổng công ty thu về
                    </td>
                    <td class="text-right"></td>
                    <td class="text-right">
                        ' . formatCurrency($accounting_data_json->gain_from_contract) . '
                    </td>
                </tr>

                <tr class="font-weight-bold">
                    <td class="text-center w-10">7</td>
                    <td class="font-weight-bold">Giá vốn trước thuế
                        <i class="more-help fa fa-info tip" data-toggle="tooltip" title=""
                           data-original-title="= Giá trị xuất kho"></i>
                    </td>
                    <td class="text-right"></td>
                    <td class="text-right">
                        ' . formatCurrency($accounting_data_json->cost_price) . '
                    </td>
                </tr>
                <tr>
                    <td class="text-center w-10">8</td>
                    <td>Thuế VAT (trên giá vốn)</td>
                    <td class="text-right"></td>
                    <td class="text-right">
                        ' . formatCurrency($this->vat_cost_price) . '
                    </td>
                </tr>
                <tr>
                    <td class="text-center w-10">9</td>
                    <td>Giá vốn sau thuế</td>
                    <td class="text-right"></td>
                    <td class="text-right">
                        ' . formatCurrency($this->cost_price_after_vat) . '
                    </td>
                </tr>

                <tr class="font-weight-bold">
                    <td class="text-center w-10 font-weight-bold">10</td>
                    <td class="font-weight-bold">Chi phí thực hiện hợp đồng
                    </td>
                    <td class="text-right"></td>
                    <td class="text-right">
                        ' . formatCurrency($accounting_data_json->sum_cost) . '
                    </td>
                </tr>
                <tr>
                    <td class="text-center w-10">10.1</td>
                    <td>Chi phí vận chuyển</td>
                    <td class="text-right"></td>
                    <td class="text-right">
                    ' . formatCurrency($accounting_data_json->delivery_cost) . '
                    </td>
                </tr>
                <tr>
                    <td class="text-center w-10">10.2</td>
                    <td>Chi phí bốc xếp</td>
                    <td class="text-right"></td>
                    <td class="text-right">
                    ' . formatCurrency($accounting_data_json->loading_cost) . '
                    </td>
                </tr>
                <tr>
                    <td class="text-center w-10">10.3</td>
                    <td>Chi phí lắp đặt</td>
                    <td class="text-right"></td>
                    <td class="text-right">
                    ' . formatCurrency($accounting_data_json->install_cost) . '
                    </td>
                </tr>
                <tr>
                    <td class="text-center w-10">10.4</td>
                    <td>Chi phí chuyển giao</td>
                    <td class="text-right"></td>
                    <td class="text-right">
                    ' . formatCurrency($accounting_data_json->transfer_cost) . '
                    </td>
                </tr>
                <tr>
                    <td class="text-center w-10">10.5</td>
                    <td>Chuyển tiền</td>
                    <td class="text-right"></td>
                    <td class="text-right">
                    ' . formatCurrency($accounting_data_json->money_transfer_cost) . '
                    </td>
                </tr>
                <tr>
                    <td class="text-center w-10">10.6</td>
                    <td>Lãi vay tồn kho</td>
                    <td class="text-right"></td>
                    <td class="text-right">
                    ' . formatCurrency($accounting_data_json->stock_interest_cost) . '
                    </td>
                </tr>
                <tr>
                    <td class="text-center w-10">10.7</td>
                    <td>Chi phí khác</td>
                    <td class="text-right"></td>
                    <td class="text-right">
                    ' . formatCurrency($accounting_data_json->other_cost) . '
                    </td>
                </tr>

                <tr class="font-weight-bold">
                    <td class="text-center w-10">11</td>
                    <td class="font-weight-bold">Hoa hồng</td>
                    <td class="text-right">
                        ' . formatCurrency($accounting_data_json->commission_cost_percent) . '%
                    </td>
                    <td class="text-right">' . formatCurrency($accounting_data_json->commission_cost) . '</td>
                </tr>

                <tr class="font-weight-bold">
                    <td class="text-center w-10">12</td>
                    <td>Doanh số vượt trội</td>
                    <td class="text-right"></td>
                    <td class="text-right">
                        ' . formatCurrency($accounting_data_json->total_extra_price) . '
                    </td>
                </tr>

                <tr class="font-weight-bold">
                    <td class="text-center w-10">13</td>
                    <td>Các khoản phải thu phần Doanh số vượt trội</td>
                    <td class="text-right"></td>
                    <td class="text-right">
                        ' . formatCurrency(($accounting_data_json->customer_send_tax + $accounting_data_json->commission_discounted)) . '
                    </td>
                </tr>
                <tr>
                    <td class="text-center w-10">13.1</td>
                    <td>Thuế Doanh số vượt trội </td>
                    <td class="text-right">
                        ' . formatCurrency($accounting_data_json->vat_extra_cost_percent) . '%
                    </td>
                    <td class="text-right">
                        ' . formatCurrency($accounting_data_json->customer_send_tax) . '
                    </td>
                </tr>
                <tr>
                    <td class="text-center w-10">13.2</td>
                    <td>Hoa hồng phải triết khấu trừ phần gửi</td>
                    <td class="text-right"></td>
                    <td class="text-right">
                        ' . formatCurrency($accounting_data_json->commission_discounted) . '
                    </td>
                </tr>

                <tr class="font-weight-bold">
                    <td class="text-center w-10">14</td>
                    <td class="font-weight-bold">Trả Doanh số vượt trội</td>
                    <td class="text-right"></td>
                    <td class="text-right">
                        ' . formatCurrency($accounting_data_json->refund_customer_send) . '
                    </td>
                </tr>

                <tr class="font-weight-bold">
                    <td class="text-center w-10">15</td>
                    <td>Tổng KD phải trả khách hàng</td>
                    <td class="text-right"></td>
                    <td class="text-right">
                        ' . formatCurrency($accounting_data_json->total_refund_customer) . '
                    </td>
                </tr>

                <tr>
                    <td class="text-center w-10">16</td>
                    <td>Lợi nhuận gộp XĐKQKD</td>
                    <td class="text-right"></td>
                    <td class="text-right">
                        ' . formatCurrency($accounting_data_json->gross_profit) . '
                    </td>
                </tr>
                <tr>
                    <td class="text-center w-10">17</td>
                    <td>Lợi nhuận gộp tính thuế</td>
                    <td class="text-right"></td>
                    <td class="text-right">
                        ' . formatCurrency($accounting_data_json->gross_profit_calculate_tax) . '
                    </td>
                </tr>
                <tr>
                    <td class="text-center w-10">18</td>
                    <td>Thuế TNCN tạm tính hợp đồng</td>
                    <td class="text-right">
                        ' . formatCurrency($accounting_data_json->tndn_tax) . '%
                    </td>
                    <td class="text-right">' . formatCurrency($accounting_data_json->contract_tndn) . '</td>
                </tr>
                <tr>
                    <td class="text-center w-10">19</td>
                    <td>Lãi sau thuế XĐKQKD</td>
                    <td class="text-right"></td>
                    <td class="text-right">' . formatCurrency($accounting_data_json->interest_after_tax) . '</td>
                </tr>

                <tr class="font-weight-bold">
                    <td class="text-center w-10">20</td>
                    <td class=" font-weight-bold">Lãi phát sinh trong quá trình thực hiện HĐ</td>
                    <td class="text-right"></td>
                    <td class="text-right">
                        ' . formatCurrency($accounting_data_json->interest_earnings) . '
                    </td>
                </tr>
                <tr class="font-weight-bold">
                    <td class="text-center w-10">21</td>
                    <td class=" font-weight-bold">Hiệu quả thực hiện hợp đồng</td>
                    <td class="text-right">' . formatCurrency($accounting_data_json->effective_performance_of_contract) . '%</td>
                    <td class="text-right"></td>
                </tr>
                <tr class="font-weight-bold">
                    <td class="text-center w-10">22</td>
                    <td class=" font-weight-bold">Tỷ lệ phân chia HH phòng và công ty</td>
                    <td class="text-right"></td>
                    <td class="text-right"></td>
                </tr>
                <tr>
                    <td class="text-center w-10 ">22.1</td>
                    <td>Hoa hồng công ty</td>
                    <td class="text-right">
                        ' . formatCurrency($accounting_data_json->project_company_percent) . '%
                    </td>
                    <td class="text-right">
                        ' . formatCurrency($accounting_data_json->project_company_commission) . '
                    </td>
                </tr>
                <tr>
                    <td class="text-center w-10">22.2</td>
                    <td>Hoa hồng phòng</td>
                    <td class="text-right">
                        ' . formatCurrency($accounting_data_json->project_department_commission) . '%
                    </td>
                    <td class="text-right">
                        ' . formatCurrency($accounting_data_json->project_department_commission) . '
                    </td>
                </tr>
                </tbody>
            </table> ';

        return $content;
    }

    /**
     * @return string
     */
    public function getPrintNormalAttribute()
    {
        $accounting_data_json =  json_decode($this->accounting_data_json);
        $content =  '';
        $content .= '
            <table style="width: 100%;">
                <thead>
                    <tr>
                        <td style="text-align: center"><b>STT</b></td>
                        <td style="text-align: center"><b>Chỉ tiêu</b></td>
                        <td style="text-align: center"><b>%</b></td>
                        <td style="text-align: center"><b>Số tiền</b></td>
                    </tr>
                </thead>
                <tbody>
                <tr class="font-weight-bold">
                    <td class="text-center w-10">1</td>
                    <td>Nguồn vốn</td>
                    <td class="text-right"></td>
                    <td class="text-right">'.$this->source_of_capital.'</td>
                </tr>
                <tr>
                <td class="text-center w-10 font-weight-bold">2</td>
                    <td class="font-weight-bold">Hiệu quả HĐ mong muốn
                    </td>
                    <td class="text-right">' . formatCurrency($accounting_data_json->expected_effect_percent) . '%


                    </td>
                    <td class="text-right">' . formatCurrency($accounting_data_json->expected_effect) . '

                    </td>
                </tr>
                <tr class="font-weight-bold">
                    <td class="text-center w-10">3</td>
                    <td>Giá trị hợp đồng trước thuế</td>
                    <td class="text-right"></td>
                    <td class="text-right">
                        ' . formatCurrency($accounting_data_json->total_without_vat) . '
                    </td>
                </tr>
                <tr>
                    <td class="text-center w-10">4</td>
                    <td>Thuế VAT (trên giá bán)</td>
                    <td class="text-right"></td>
                    <td class="text-right">
                        ' . formatCurrency($accounting_data_json->total_vat_cost) . '
                    </td>
                </tr>
                <tr>
                    <td class="text-center w-10">5</td>
                    <td>Giá trị hợp đồng sau thuế</td>
                    <td class="text-right"></td>
                    <td class="text-right">
                        ' . formatCurrency($accounting_data_json->payed_cost) . '
                    </td>
                </tr>

                <tr class="font-weight-bold">
                    <td class="text-center w-10">7</td>
                    <td class="font-weight-bold">Giá vốn trước thuế
                        <i class="more-help fa fa-info tip" data-toggle="tooltip" title=""
                           data-original-title="= Giá trị xuất kho"></i>
                    </td>
                    <td class="text-right"></td>
                    <td class="text-right">
                        ' . formatCurrency($accounting_data_json->cost_price) . '
                    </td>
                </tr>
                <tr>
                    <td class="text-center w-10">8</td>
                    <td>Thuế VAT (trên giá vốn)</td>
                    <td class="text-right"></td>
                    <td class="text-right">
                        ' . formatCurrency($this->vat_cost_price) . '
                    </td>
                </tr>
                <tr>
                    <td class="text-center w-10">9</td>
                    <td>Giá vốn sau thuế</td>
                    <td class="text-right"></td>
                    <td class="text-right">
                        ' . formatCurrency($this->cost_price_after_vat) . '
                    </td>
                </tr>

                <tr class="font-weight-bold">
                    <td class="text-center w-10 font-weight-bold">10</td>
                    <td class="font-weight-bold">Chi phí thực hiện hợp đồng
                    </td>
                    <td class="text-right"></td>
                    <td class="text-right">
                        ' . formatCurrency($accounting_data_json->sum_cost) . '
                    </td>
                </tr>

                <tr class="font-weight-bold">
                    <td class="text-center w-10">11</td>
                    <td class="font-weight-bold">Hoa hồng</td>
                    <td class="text-right">
                        ' . formatCurrency($accounting_data_json->commission_cost_percent) . '%
                    </td>
                    <td class="text-right">' . formatCurrency($accounting_data_json->commission_cost) . '</td>
                </tr>

                <tr class="font-weight-bold">
                    <td class="text-center w-10">12</td>
                    <td>Doanh số vượt trội</td>
                    <td class="text-right"></td>
                    <td class="text-right">
                        ' . formatCurrency($accounting_data_json->total_extra_price) . '
                    </td>
                </tr>

                <tr class="font-weight-bold">
                    <td class="text-center w-10">13</td>
                    <td>Các khoản phải thu phần Doanh số vượt trội</td>
                    <td class="text-right"></td>
                    <td class="text-right">
                        ' . formatCurrency(($accounting_data_json->customer_send_tax + $accounting_data_json->commission_discounted)) . '
                    </td>
                </tr>
                <tr>
                    <td class="text-center w-10">13.1</td>
                    <td>Thuế Doanh số vượt trội </td>
                    <td class="text-right">
                        ' . formatCurrency($accounting_data_json->vat_extra_cost_percent) . '%
                    </td>
                    <td class="text-right">
                        ' . formatCurrency($accounting_data_json->customer_send_tax) . '
                    </td>
                </tr>
                <tr>
                    <td class="text-center w-10">13.2</td>
                    <td>Hoa hồng phải triết khấu trừ phần gửi</td>
                    <td class="text-right"></td>
                    <td class="text-right">
                        ' . formatCurrency($accounting_data_json->commission_discounted) . '
                    </td>
                </tr>

                <tr class="font-weight-bold">
                    <td class="text-center w-10">14</td>
                    <td class="font-weight-bold">Trả Doanh số vượt trội</td>
                    <td class="text-right"></td>
                    <td class="text-right">
                        ' . formatCurrency($accounting_data_json->refund_customer_send) . '
                    </td>
                </tr>

                <tr class="font-weight-bold">
                    <td class="text-center w-10">15</td>
                    <td>Tổng KD phải trả khách hàng</td>
                    <td class="text-right"></td>
                    <td class="text-right">
                        ' . formatCurrency($accounting_data_json->total_refund_customer) . '
                    </td>
                </tr>

                <tr>
                    <td class="text-center w-10">18</td>
                    <td>Thuế TNCN tạm tính hợp đồng</td>
                    <td class="text-right">
                        ' . formatCurrency($accounting_data_json->tndn_tax) . '%
                    </td>
                    <td class="text-right">' . formatCurrency($accounting_data_json->contract_tndn) . '</td>
                </tr>
                <tr>
                    <td class="text-center w-10">19</td>
                    <td>Lãi sau thuế XĐKQKD</td>
                    <td class="text-right"></td>
                    <td class="text-right">' . formatCurrency($accounting_data_json->interest_after_tax) . '</td>
                </tr>

                <tr class="font-weight-bold">
                    <td class="text-center w-10">21</td>
                    <td class=" font-weight-bold">Hiệu quả thực hiện hợp đồng</td>
                    <td class="text-right">' . formatCurrency($accounting_data_json->effective_performance_of_contract) . '%</td>
                    <td class="text-right"></td>
                </tr>
                <tr class="font-weight-bold">
                    <td class="text-center w-10">22</td>
                    <td class=" font-weight-bold">Tỷ lệ phân chia HH phòng và công ty</td>
                    <td class="text-right"></td>
                    <td class="text-right"></td>
                </tr>
                <tr>
                    <td class="text-center w-10 ">22.1</td>
                    <td>Hoa hồng công ty</td>
                    <td class="text-right">
                        ' . formatCurrency($accounting_data_json->project_company_percent) . '%
                    </td>
                    <td class="text-right">
                        ' . formatCurrency($accounting_data_json->project_company_commission) . '
                    </td>
                </tr>
                <tr>
                    <td class="text-center w-10">22.2</td>
                    <td>Hoa hồng phòng</td>
                    <td class="text-right">
                        ' . formatCurrency($accounting_data_json->project_department_commission) . '%
                    </td>
                    <td class="text-right">
                        ' . formatCurrency($accounting_data_json->project_department_commission) . '
                    </td>
                </tr>
                </tbody>
            </table> ';

        return $content;
    }
}
