<?php

namespace App\Jobs;

use App\ExcelExports\ProductReportExport;
use App\ExcelExports\ProductReportSettingExport;
use App\ExcelExports\StockTransferReportServiceExcel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Mail\ProductMail;
use App\Mail\StockTransferReportMail;
use App\Model\Assign\AssignEmployeeBallot;
use App\Model\Product\Group;
use App\Product;
use App\Services\OrderReports\StockTransferReportService;
use Carbon\Carbon;
use DateTime;
use Illuminate\Support\Facades\Auth;
use Mail;

class StockTransferReportMailJob implements ShouldQueue
{
    public $timeout = 60000;

    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;
    protected $filter;
    protected $permissions;
    protected $accounting_warehouse_ids;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($user, $filter, $permissions, $accounting_warehouse_ids)
    {
        $this->user = $user;
        $this->filter = (object) $filter->all();
        $this->permissions = $permissions;
        $this->accounting_warehouse_ids = $accounting_warehouse_ids;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $year_stocks = [Carbon::now()->year];
        if ($this->filter->year_stock) {
            foreach ($this->filter->year_stock as $year) {
                $year_stocks[] = (int) $year;
            }
        }
        sort($year_stocks);
        $results = (new StockTransferReportService())->getData($this->filter, $this->permissions, $this->accounting_warehouse_ids);
        $results = $results->get();
        if (!$this->filter->brand_employee_id AND !$this->filter->buy_employee_id) {
            // Lấy người phụ trách đại diện hang
           $assignBrandBallotBrands = AssignEmployeeBallot::query()->fromSub(function ($query) {
               $query->from('assign_employee_ballots')
                       ->join('assign_employee_brands as aeb', 'aeb.assign_employee_ballot_id', '=', 'assign_employee_ballots.id')
                       ->join('assign_employee_manufactures as aem', 'aeb.id', '=', 'aem.assign_employee_brand_id')
                       ->where('assign_employee_ballots.status', AssignEmployeeBallot::DA_DUYET)
                       ->whereNotNull('aem.brand_employee_id')
                       ->select('assign_employee_ballots.department_in_charge_id', 'aem.brand_id', 'aem.manufactures_id', 'aem.brand_employee_id', 'aem.brand_employee_name');
           }, 'assign_brand')
               ->leftJoinSub(function ($q) {
                   $q->from('employees as e1')
                       ->leftJoin('employee_infos as ei', 'ei.id', '=', 'e1.employee_info_id')
                       ->select('e1.id', 'ei.fullname', 'ei.telephone');
               }, 'e1', function ($join) {
                   $join->on('assign_brand.brand_employee_id', '=', 'e1.id');
               })
               ->select('brand_id', 'manufactures_id', 'fullname', 'brand_employee_id')
               ->get()
               ->toArray();
       
           // Lấy người phụ trách mua hàng
           $assignBrandBuyBallotBrands = AssignEmployeeBallot::query()->fromSub(function ($query) {
               $query->from('assign_employee_ballots')
                   ->join('assign_employee_brands as aeb', 'aeb.assign_employee_ballot_id', '=', 'assign_employee_ballots.id')
                   ->join('assign_employee_manufactures as aem', 'aeb.id', '=', 'aem.assign_employee_brand_id')
                   ->where('assign_employee_ballots.status', AssignEmployeeBallot::DA_DUYET)
                   ->whereNotNull('aem.buy_employee_id')
                   ->select('assign_employee_ballots.department_in_charge_id', 'aem.brand_id', 'aem.manufactures_id', 'aem.buy_employee_id', 'aem.buy_employee_name');
           }, 'assign_buy')
               ->leftJoinSub(function ($q) {
                   $q->from('employees as e1')
                       ->leftJoin('employee_infos as ei', 'ei.id', '=', 'e1.employee_info_id')
                       ->select('e1.id', 'ei.fullname', 'ei.telephone');
               }, 'e1', function ($join) {
                   $join->on('assign_buy.buy_employee_id', '=', 'e1.id');
               })
               ->select('brand_id', 'manufactures_id', 'fullname', 'buy_employee_id')
               ->get()
               ->toArray();
       }
        foreach ($results as $r) {
            if (!$this->filter->brand_employee_id AND !$this->filter->buy_employee_id) {
                $brand_id = $r->brand_id;
                $manufacture_id = $r->manufacture_id;
                $match1 = array_filter($assignBrandBallotBrands, function ($assignment) use ($brand_id, $manufacture_id) {
                    return $assignment['brand_id'] == $brand_id &&
                           $assignment['manufactures_id'] == $manufacture_id;
                });
                $match2 = array_filter($assignBrandBuyBallotBrands, function ($assignment) use ($brand_id, $manufacture_id) {
                    return $assignment['brand_id'] == $brand_id &&
                           $assignment['manufactures_id'] == $manufacture_id;
                });
                $r->brand_employee_id = ($match1) ? array_values($match1)[0]['brand_employee_id'] ?? '' : '';
                $r->brand_fullname =  ($match1) ?  array_values($match1)[0]['fullname'] ?? '' : '';
                $r->buy_employee_id = ($match2) ? array_values($match2)[0]['buy_employee_id'] ?? '' : '';
                $r->buy_fullname = ($match2) ? array_values($match2)[0]['fullname'] ?? '' : '';
            }
            foreach ($year_stocks as $year) {
                $r['export_qty_' . $year] = abs($r['export_qty_' . $year]);
            }
            $expected_time_arr = [];
            // Lấy ngày dự kiến về kho
            if ($r->request2_expected_time_ary) {
                $request2_expected_time_ary = json_decode($r['request2_expected_time_ary'], true);
                $expected_time_arr = $request2_expected_time_ary;
            }
            if ($r->expected_time_ary) {
                $expected_time_ary = json_decode($r['expected_time_ary'], true);
                $expected_time_arr = array_merge($expected_time_arr, $expected_time_ary);
            }
            if ($r->order_summary2_expected_time_ary) {
                $order_summary2_expected_time_ary = json_decode($r['order_summary2_expected_time_ary'], true);
                $expected_time_arr = array_merge($expected_time_arr, $order_summary2_expected_time_ary);
            }
            if ($r->inland_order_summary_new_expected_time_ary) {
                $inland_order_summary_new_expected_time_ary = json_decode($r['inland_order_summary_new_expected_time_ary'], true);
                $expected_time_arr = array_merge($expected_time_arr, $inland_order_summary_new_expected_time_ary);
            }
            $formatted_dates = [];
            foreach ($expected_time_arr as $date) {
                $formatted_date = date('d/m/Y', strtotime($date)); // Định dạng d/m/Y
                $formatted_dates[$formatted_date] = true; // Lưu vào mảng kết hợp để tránh trùng lặp
            }
            $expected_time_arr = array_keys($formatted_dates);
            $expected_time_arr = array_unique($expected_time_arr);
            usort($expected_time_arr, function($a, $b) {
                return DateTime::createFromFormat('d/m/Y', $a) <=> DateTime::createFromFormat('d/m/Y', $b);
            });
            
            $r->expected_time = implode(', ', $expected_time_arr);
            //$inland_order_request_new_ary = json_decode($r['inland_order_request_new_ary'], true);
        }
        $group_ids = $results->pluck('g_id')->toArray();

        $groups = Group::query()->has('products')
            ->select('id', 'name')
            ->whereIn('id', $group_ids)->get();

        $results = $results->groupBy('g_id');

        $groups = $groups->map(function ($manu) use ($results) {
            $manu->products = @$results[$manu->id] ?? [];
            return $manu;
        });

        $results['CHI_TIET'] = (new StockTransferReportService())->getTablePrint($groups, $year_stocks);
        $results['HEADER'] = $this->user->info->company->header;
        $results['COLSPAN'] = 5;
        $results['WIDTH'] = 930;

        $file =  (new StockTransferReportServiceExcel())
            ->forData($results)
            ->download('bao_cao_luan_chuyen_hang_hoa.xlsx');
        Mail::to($this->user->email)->send(new StockTransferReportMail($file));

    }
}
