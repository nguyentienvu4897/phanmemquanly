<?php

namespace App\Jobs;

use App\ExcelExports\MarketPlanDepartmentReportExcel;
use App\Mail\MarketPlanDepartmentByCustomerMail;
use App\Services\Reports\PlanDepartmentCustomerReportService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Pagination\LengthAwarePaginator;

class MarketPlanDepartmentByCustomerMailJob implements ShouldQueue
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
            $datas = PlanDepartmentCustomerReportService::getPlanDepartmentReportSearchData($this->request, $this->permissions);
        } else if ($this->permissions['is_department'] || $this->permissions['is_part']) {
            $datas = PlanDepartmentCustomerReportService::getPlanDepartmentPermissionReportSearchData($this->request, $this->permissions);
        } else {
            $datas = PlanDepartmentCustomerReportService::getPlanEmployeePermissionReportSearchData($this->request, $this->permissions);
        }
        $total = [
            'product_order_quantity' => (int) $datas->sum('product_order_quantity') ?? 0,
            'product_order_quantity_value' => (int) $datas->sum('product_order_quantity_value') ?? 0,
            'service_order_quantity' => (int) $datas->sum('service_order_quantity') ?? 0,
            'service_order_quantity_value' => (int) $datas->sum('service_order_quantity_value') ?? 0,
            'total_order_quantity' => (int) $datas->sum('total_order_quantity') ?? 0,
            'total_order_quantity_value' => (int) $datas->sum('total_order_quantity_value') ?? 0,
            'e_product_order_quantity_value' => (int) $datas->sum('e_product_order_quantity_value') ?? 0,
            'e_product_order_quantity' => (int) $datas->sum('e_product_order_quantity') ?? 0,
            'e_service_order_quantity_value' => (int) $datas->sum('e_service_order_quantity_value') ?? 0,
            'e_service_order_quantity' => (int) $datas->sum('e_service_order_quantity') ?? 0,
            'e_total_order_quantity' => (int) $datas->sum('e_total_order_quantity') ?? 0,
            'e_total_order_quantity_value' => (int) $datas->sum('e_total_order_quantity_value') ?? 0,
        ];

        $per_product_order_quantity_value = ((int) $total['product_order_quantity_value']) ? ($total['e_product_order_quantity_value'] / $total['product_order_quantity_value']) * 100 : 0;
        $total['per_product_order_quantity_value'] = $per_product_order_quantity_value == (int) $per_product_order_quantity_value ? sprintf('%d', $per_product_order_quantity_value) : sprintf('%.2f', $per_product_order_quantity_value);
        $per_product_order_quantity = ((int) $total['product_order_quantity']) ? ($total['e_product_order_quantity'] / $total['product_order_quantity']) * 100 : 0;
        $total['per_product_order_quantity'] = $per_product_order_quantity == (int) $per_product_order_quantity ? sprintf('%d', $per_product_order_quantity) : sprintf('%.2f', $per_product_order_quantity);
        $per_service_order_quantity = ((int) $total['service_order_quantity']) ? ($total['e_service_order_quantity'] / $total['service_order_quantity']) * 100 : 0;
        $total['per_service_order_quantity'] = $per_service_order_quantity == (int) $per_service_order_quantity ? sprintf('%d', $per_service_order_quantity) : sprintf('%.2f', $per_service_order_quantity);
        $per_service_order_quantity_value = ((int) $total['service_order_quantity_value']) ? ($total['e_service_order_quantity_value'] / $total['service_order_quantity_value']) * 100 : 0;
        $total['per_service_order_quantity_value'] = $per_service_order_quantity_value == (int) $per_service_order_quantity_value ? sprintf('%d', $per_service_order_quantity_value) : sprintf('%.2f', $per_service_order_quantity_value);
        $per_total_order_quantity = ((int) $total['total_order_quantity']) ? ($total['e_total_order_quantity'] / $total['total_order_quantity']) * 100 : 0;
        $total['per_total_order_quantity'] = $per_total_order_quantity == (int) $per_total_order_quantity ? sprintf('%d', $per_total_order_quantity) : sprintf('%.2f', $per_total_order_quantity);
        $per_total_order_quantity_value = ((int) $total['total_order_quantity_value']) ? ($total['e_total_order_quantity_value'] / $total['total_order_quantity_value']) * 100 : 0;
        $total['per_total_order_quantity_value'] = $per_total_order_quantity_value == (int) $per_total_order_quantity_value ? sprintf('%d', $per_total_order_quantity_value) : sprintf('%.2f', $per_total_order_quantity_value);

        $data = new LengthAwarePaginator($datas->forPage($this->request->current_page, $this->request->per_page)->values()->all(), $datas->count(), $this->request->per_page, $this->request->current_page);
        $json = [
            'draw' => $this->request->draw,
            'data' => $data,
            'total' => $total
        ];
        $result['CHI_TIET'] = PlanDepartmentCustomerReportService::printMarketPlanDepartment($json, $this->request, $this->permissions);
        $result['TU_THANG'] = $this->request->from_month;
        $result['DEN_THANG'] = $this->request->to_month;
        $result['NAM'] = $this->request->year;
        $result['HEADER'] = $this->user->info->company->header;
        $result['TITLE'] = 'Báo cáo thực hiện kế hoạch PTTT của phòng ban theo khách hàng';
        $result['COLSPAN'] = 9;

        $file = (new MarketPlanDepartmentReportExcel())
            ->forData($result)
            ->download('bao_cao_thuc_hien_ke_hoach_PTTT_cua_phong_ban_theo_khach_hang.xlsx')->getFile();

        Mail::to($this->user->email)->send(new MarketPlanDepartmentByCustomerMail($file));
    }
}
