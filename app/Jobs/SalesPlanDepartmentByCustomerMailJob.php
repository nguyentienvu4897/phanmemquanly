<?php

namespace App\Jobs;

use App\ExcelExports\MarketPlanDepartmentReportExcel;
use App\Mail\MarketPlanDepartmentByCustomerMail;
use App\Mail\SalesPlanDepartmentByCustomerMail;
use App\Services\Reports\PlanDepartmentCustomerReportService;
use App\Services\Reports\PlanImplementSaleReportService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Pagination\LengthAwarePaginator;

class SalesPlanDepartmentByCustomerMailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;
    protected $request;
    protected $permissions;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($user, $request, $permissions)
    {
        $this->user = $user;
        $this->request = (object)$request->all();
        $this->permissions = $permissions;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        if ($this->permissions['is_all_company'] || $this->permissions['is_company']) {
            $dataAry = PlanImplementSaleReportService::getPlanDepartmentReportSearchData($this->request);
        } else if ($this->permissions['is_department'] || $this->permissions['is_part']) {
            $dataAry = PlanImplementSaleReportService::getPlanPerDepartmentReportSearchData($this->request);
        } else {
            $dataAry = PlanImplementSaleReportService::getPlanEmployeeReportSearchData($this->request);
        }
        $datas = collect($dataAry);
        $total = [
            'settlement_standard_value' => $datas->sum('settlement_standard_value') ?? 0,
            'order_quantity' => $datas->sum('order_quantity') ?? 0,
            'order_quantity_value' => $datas->sum('order_quantity_value') ?? 0,
            'standard_sale' => $datas->sum('standard_sale') ?? 0,
            'service_quantity' => $datas->sum('service_quantity') ?? 0,
            'service_quantity_value' => $datas->sum('service_quantity_value') ?? 0,
            'service_standard_sale' => $datas->sum('service_standard_sale') ?? 0,
            'total_quantity' => $datas->sum('total_quantity') ?? 0,
            'total_quantity_value' => $datas->sum('total_quantity_value') ?? 0,
            'total_standard_sale' => $datas->sum('total_standard_sale') ?? 0,

            'e_commission_sale_settlement' => $datas->sum('e_commission_sale_settlement') ?? 0,
            'e_number_contract' => $datas->sum('e_number_contract') ?? 0,
            'e_revenue_contract' => $datas->sum('e_revenue_contract') ?? 0,
            'e_commission_sale' => $datas->sum('e_commission_sale') ?? 0,
            'e_number_wr_contract' => $datas->sum('e_number_wr_contract') ?? 0,
            'e_wr_revenue_contract' => $datas->sum('e_wr_revenue_contract') ?? 0,
            'e_wr_commission_sale' => $datas->sum('e_wr_commission_sale') ?? 0,
            'e_total_contract_quantity' => $datas->sum('e_total_contract_quantity') ?? 0,
            'e_total_revenue_contract' => $datas->sum('e_total_revenue_contract') ?? 0,
            'e_total_commission_sale_value' => $datas->sum('e_total_commission_sale_value') ?? 0,
        ];

        $per_order_quantity = $total['order_quantity'] ? ($total['e_number_contract'] / $total['order_quantity']) * 100 : 0;
        $total['per_order_quantity'] = $per_order_quantity == (int) $per_order_quantity ? sprintf('%d', $per_order_quantity) : sprintf('%.2f', $per_order_quantity);

        $per_order_quantity_value = ($total['order_quantity_value']) ? ($total['e_revenue_contract'] / $total['order_quantity_value']) * 100 : 0;
        $total['per_order_quantity_value'] = $per_order_quantity_value == (int) $per_order_quantity_value ? sprintf('%d', $per_order_quantity_value) : sprintf('%.2f', $per_order_quantity_value);

        $per_standard_sale = ($total['standard_sale']) ? ($total['e_commission_sale'] / $total['standard_sale']) * 100 : 0;
        $total['per_standard_sale'] = $per_standard_sale == (int) $per_standard_sale ? sprintf('%d', $per_standard_sale) : sprintf('%.2f', $per_standard_sale);

        // % hd dich vu
        $per_service_quantity = ($total['service_quantity']) ? ($total['e_number_wr_contract'] / $total['service_quantity']) * 100 : 0;
        $total['per_service_quantity'] = $per_service_quantity == (int) $per_service_quantity ? sprintf('%d', $per_service_quantity) : sprintf('%.2f', $per_service_quantity);

        $per_service_quantity_value = ($total['service_quantity_value']) ? ($total['e_wr_revenue_contract'] / $total['service_quantity_value']) * 100 : 0;
        $total['per_service_quantity_value'] = $per_service_quantity_value == (int) $per_service_quantity_value ? sprintf('%d', $per_service_quantity_value) : sprintf('%.2f', $per_service_quantity_value);

        $per_service_standard_sale = ($total['service_standard_sale']) ? ($total['e_wr_commission_sale'] / $total['service_standard_sale']) * 100 : 0;
        $total['per_service_standard_sale'] = $per_service_standard_sale == (int) $per_service_standard_sale ? sprintf('%d', $per_service_standard_sale) : sprintf('%.2f', $per_service_standard_sale);

        // tổng cộng
        $per_total_quantity = ($total['total_quantity']) ? ($total['e_total_contract_quantity'] / $total['total_quantity']) * 100 : 0;
        $total['per_total_quantity'] = $per_total_quantity == (int) $per_total_quantity ? sprintf('%d', $per_total_quantity) : sprintf('%.2f', $per_total_quantity);

        $per_total_quantity_value = ($total['total_quantity_value']) ? ($total['e_total_revenue_contract'] / $total['total_quantity_value']) * 100 : 0;
        $total['per_total_quantity_value'] = $per_total_quantity_value == (int) $per_total_quantity_value ? sprintf('%d', $per_total_quantity_value) : sprintf('%.2f', $per_total_quantity_value);

        $per_total_standard_sale = ($total['total_standard_sale']) ? ($total['e_total_commission_sale_value'] / $total['total_standard_sale']) * 100 : 0;
        $total['per_total_standard_sale'] = $per_total_standard_sale == (int) $per_total_standard_sale ? sprintf('%d', $per_total_standard_sale) : sprintf('%.2f', $per_total_standard_sale);

        $per_settlement_standard_value= ($total['settlement_standard_value']) ? ($total['e_commission_sale_settlement'] / $total['settlement_standard_value']) * 100 : 0;
        $total['per_settlement_standard_value'] = $per_settlement_standard_value == (int) $per_settlement_standard_value ? sprintf('%d', $per_settlement_standard_value) : sprintf('%.2f', $per_settlement_standard_value);
        $data = new LengthAwarePaginator($datas->forPage(1, $this->request->per_page)->values()->all(), $datas->count(), $this->request->per_page, 1);
            $json = [
                'draw' => $this->request->draw,
                'data' => $data,
                'total' => $total
            ];
            $result['CHI_TIET'] = PlanImplementSaleReportService::exportDataTable($json, $this->permissions, $this->request);
            $result['TU_THANG'] = $this->request->from_month;
            $result['DEN_THANG'] = $this->request->to_month;
            $result['NAM'] = $this->request->year;
            $result['HEADER'] = auth()->user()->info->company->header;
            $result['TITLE'] = 'Báo cáo thực hiện kế hoạch bán hàng của phòng ban theo khách hàng';
            $result['COLSPAN'] = 13;
            $count = 0;
            if ($this->permissions['is_all_company'] || $this->permissions['is_company']) {
                foreach ($data as $d) {
                    $departmentCount = (count($d['department']) * 3);
                    $count += $departmentCount;
                    foreach (($d['department'] ?? []) as $department) {
                        $employeeCount = (count($department['employee']) * 3);
                        $count += $employeeCount;
                        foreach ($department['employee'] ?? [] as $employee) {
                            $customerCount = (count($employee['customer']) * 3);
                            $count += $customerCount;
                        }
                    }
                }
            } else if ($this->permissions['is_department'] || $this->permissions['is_part']) {
                foreach ($data as $d) {
                    $departmentCount = (count($d['customer']) * 3);
                    $count += $departmentCount;
                }
            } else {
                foreach ($data as $d) {
                    $count += 1;
                }
            }
            
        $result['count_data'] = $count;
        $file = (new MarketPlanDepartmentReportExcel())
            ->forData($result)
            ->download('bao_cao_thuc_hien_ke_hoach_ban_hang_cua_phong_ban_theo_khach_hang.xlsx')
            ->getFile();
        Mail::to($this->user->email)->send(new SalesPlanDepartmentByCustomerMail($file));
    }
}
