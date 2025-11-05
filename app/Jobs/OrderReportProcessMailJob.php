<?php

namespace App\Jobs;

use App\ExcelExports\ArrivingReport;
use App\ExcelExports\InventoryByLocationReport;
use App\ExcelExports\PrepickIndexExcel;
use App\ExcelExports\ProductByManufactureExcel;
use App\ExcelExports\ReportOrderReportProcessExcel;
use App\Mail\ArrivingReportMail;
use App\Mail\InventoryByLocationMail;
use App\Mail\OrderReportMail;
use App\Mail\OrderReportProcessMail;
use App\Mail\PrepickIndexMail;
use App\Model\Warehouse\StockPosition;
use App\Product;
use App\Services\OrderReports\OrderReportProcessService;
use App\Services\PrintTemplate\ProductByManufacturePrintService;
use App\Services\Warehouse\PrepickIndexReportService;
use App\Services\Warehouse\WarehouseReportService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class OrderReportProcessMailJob implements ShouldQueue
{
    public $timeout = 300;

    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;
    protected $request;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($user, $request)
    {
        $this->user = $user;
        $this->request = (object)$request->all();
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $request = $this->request;
        $user = $this->user;
        list($result, $count) = $this->getTable4Excel($request, $user);
        $data['CHI_TIET'] = $result;
        $data['HEADER'] = $user->info->company->header;

        $file = (new ReportOrderReportProcessExcel())
            ->forData($data, $request)
            ->download('bao_cao_tien_do_dat_hang_theo_nhan_vien.xlsx')->getFile();

        Mail::to($this->user->email)->send(new OrderReportProcessMail($file));
    }


    public function getTable4Excel($request, $user = null)
    {
        $permissions = [
            'is_all_company' => $user->can('Báo cáo quá trình đặt hàng theo nhân viên theo tổng công ty'),
            'is_company' => $user->can('Báo cáo quá trình đặt hàng theo nhân viên theo công ty'),
            'is_department' =>$user->can('Báo cáo quá trình đặt hàng theo nhân viên theo phòng ban'),
            'is_part' => $user->can('Báo cáo quá trình đặt hàng theo nhân viên theo bộ phận')
        ];
        $data = (new OrderReportProcessService())->getData($request, $permissions);
        $count = count($data);

        $table = '';
        $table = $data->map(function ($item, $index) {
            return '<tr>' .
                '<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black">' . ($index + 1) . '</td>' .
                '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' . str_replace('&', ' &amp; ', $item['product_name'] ) . '</td>' .
                '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' . str_replace('&', ' &amp; ', $item['model_name'] ) . '</td>' .
                '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' . str_replace('&', ' &amp; ', $item['product_code'] ) . '</td>' .
                '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' . str_replace('&', ' &amp; ', $item['code'] ) . '</td>' .
                '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' . str_replace('&', ' &amp; ', $item['employee_name'] ) . '</td>' .
                '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black">' . formatCurrency($item['sum_root_request_qty']) . '</td>' .
                '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black">' . formatCurrency($item['total_qty']) . '</td>' .
                '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black">' . formatCurrency($item['total_pi_qty']) . '</td>' .
                '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black">' . formatCurrency($item['total_contract_qty']) . '</td>' .
                '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black">' . formatCurrency($item['deny_contract_qty']) . '</td>' .
                '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black">' . formatCurrency($item['waiting_contract_qty']) . '</td>' .
                '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black">' . formatCurrency($item['total_wh_qty']) . '</td>' .
                '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' . str_replace('&', ' &amp; ', $item['buy_employee'] ) . '</td>' .
                '</tr>';
        })->implode('');

        $result = '<table style="width: 100%">
            <tbody>
            <tr>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 70px; border: 1px solid black"><b>STT</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 340px; border: 1px solid black"><b>Tên hàng</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 140px; border: 1px solid black"><b>Model</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 140px; border: 1px solid black"><b>Mã hàng</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 100px; border: 1px solid black"><b>Phiếu đặt hàng</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 100px; border: 1px solid black"><b>Người đặt hàng</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 100px; border: 1px solid black"><b>SL yêu cầu</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 100px; border: 1px solid black"><b>SL Tổng hợp</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 100px; border: 1px solid black"><b>SL duyệt (PI)</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 100px; border: 1px solid black"><b>SL đã lập HĐ</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 100px; border: 1px solid black"><b>SL hủy mua</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 100px; border: 1px solid black"><b>SL chờ lập HĐ</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 100px; border: 1px solid black"><b>SL nhập kho</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 200px; border: 1px solid black"><b>Người theo dõi</b></td>
            </tr>

            ' . $table . '

            </tbody>
        </table>';

        return [$result, $count];
    }
}
