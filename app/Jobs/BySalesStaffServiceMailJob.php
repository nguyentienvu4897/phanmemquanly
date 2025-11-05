<?php

namespace App\Jobs;

use App\ExcelExports\ArrivingReport;
use App\ExcelExports\BySalesStaffServiceExcel;
use App\ExcelExports\InventoryByLocationReport;
use App\ExcelExports\PrepickIndexExcel;
use App\ExcelExports\ProductByManufactureExcel;
use App\Mail\ArrivingReportMail;
use App\Mail\BySalesStaffServiceMail;
use App\Mail\InventoryByLocationMail;
use App\Mail\OrderReportMail;
use App\Mail\PrepickIndexMail;
use App\Model\Warehouse\StockPosition;
use App\Product;
use App\Services\PrintTemplate\ProductByManufacturePrintService;
use App\Services\Reports\BySalesStaffService;
use App\Services\Warehouse\PrepickIndexReportService;
use App\Services\Warehouse\WarehouseReportService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Auth;
use DateTime;

class BySalesStaffServiceMailJob implements ShouldQueue
{
    public $timeout = 300;

    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;
    protected $json;
    protected $request;
    protected $count;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($user, $json, $request, $count)
    {
        $this->user = $user;
        $this->$json = $json;
        $this->request = (object)$request->all();
        $this->count = $count;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo doanh số theo nhân viên kinh doanh theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo doanh số theo nhân viên kinh doanh theo công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo doanh số theo nhân viên kinh doanh theo phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo doanh số theo nhân viên kinh doanh theo bộ phận'),
        ];
        $request = $this->request;
        $user = $this->user;
        $json = $this->json;
        $result['CHI_TIET'] = (new BySalesStaffService($permissions))->getTable4Export($json, $request->type);
        $result['TU_NGAY'] = DateTime::createFromFormat('Y-m-d', $request->date_from)->format('d/m/Y');;
        $result['DEN_NGAY'] = DateTime::createFromFormat('Y-m-d', $request->date_to)->format('d/m/Y');
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Báo cáo doanh số theo nhân viên kinh doanh';
        $result['COLSPAN'] = 6;

        $file =  (new BySalesStaffServiceExcel())
            ->forData($result, $this->count)
            ->download('bao_cao_doanh_so_theo_nhan_vien_kinh_doanh.xlsx')->getFile();

        Mail::to($this->user->email)->send(new BySalesStaffServiceMail($file));
        // Mail::to("thangnguyennvt1410@gmail.com")->send(new PrepickIndexMail($file));
    }
}
