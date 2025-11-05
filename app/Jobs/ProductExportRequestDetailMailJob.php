<?php

namespace App\Jobs;

use App\ExcelExports\InventoryByLocationReport;
use App\ExcelExports\ProductExportRequestDetailExport;
use App\Mail\InventoryByLocationMail;
use App\Mail\ProductExportRequestDetailMail;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\StockPosition;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\HttpFoundation\File\File;

class ProductExportRequestDetailMailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;
    protected $request;
    protected $permissions;
    // protected $maxFilesPerEmail = 5; // Số file tối đa cho mỗi email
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
        // $chunkSize = 1000;
        // $result = [];
        // ProductExportRequest::getReportDetailData2($this->request, null, $this->permissions)->get();

        // $result['CHI_TIET'] = ProductExportRequest::getPrintData($data, 'export');

        // $file = (new ProductExportRequestDetailExport())
        //     ->forData($result)
        //     ->download('bao_cao_danh_sach_khach_hang_can_cham_soc.xlsx')->getFile();

        $product_export_requests_query = ProductExportRequest::getReportDetailData2($this->request, null, $this->permissions, $this->user);

        $query = \DB::table(\DB::raw("({$product_export_requests_query->toSql()}) as sub"))
            ->mergeBindings($product_export_requests_query->getQuery());

        $query->orderBy('id');
        $chunkSize = 1000;
        $tempFile = tempnam(sys_get_temp_dir(), 'export_');

        $query->chunk($chunkSize, function ($chunk) use ($tempFile) {
                $chunkData = ProductExportRequest::getExportData($chunk);
                file_put_contents($tempFile, $chunkData, FILE_APPEND);
            });

        $result = '<table style="width: 100%; font-size: 12px">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 70px"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Ngày xuất hàng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Số PYCXH</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 220px"><b>Số hợp đồng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 220px"><b>Tên hàng hóa</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 90px"><b>Số lượng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 220px"><b>Tên khách hàng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 220px"><b>Địa chỉ giao hàng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 140px"><b>NVKD</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 140px"><b>Phòng ban</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Người liên hệ</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px"><b>SĐT người liên hệ</b></td>
                </tr>

            </thead>
            <tbody>'
            . file_get_contents($tempFile) .
            '</tbody>
        </table>';
        $file = (new ProductExportRequestDetailExport())
            ->forData(['CHI_TIET' => $result])
            ->download('bao_cao_danh_sach_khach_hang_can_cham_soc.xlsx')->getFile();

        unlink($tempFile); // Xóa file tạm

        Mail::to($this->user->email)->send(new ProductExportRequestDetailMail($file));
    }

    // public function handle()
    // {
    //     $query = ProductExportRequest::getReportDetailData2($this->request, null, $this->permissions)
    //         ->orderBy('id');

    //     $chunkSize = 1000;
    //     $fileCounter = 1;
    //     $emailCounter = 1;
    //     $excelFiles = [];

    //     $query->chunk($chunkSize, function ($chunk) use (&$excelFiles, &$fileCounter, &$emailCounter) {
    //         $result = $this->generateHtmlTable($chunk);

    //         $excelFile = (new ProductExportRequestDetailExport())
    //             ->forData(['CHI_TIET' => $result])
    //             ->download("bao_cao_phan_{$fileCounter}.xlsx")->getFile();

    //         // dd($excelFile);
    //         $excelFiles[] = $excelFile;
    //         $fileCounter++;

    //         // Gửi email khi đạt đến số lượng file tối đa hoặc khi đã xử lý hết dữ liệu
    //         if (count($excelFiles) >= $this->maxFilesPerEmail) {
    //             $this->sendEmail($excelFiles, $emailCounter);
    //             $excelFiles = []; // Reset mảng file
    //             $emailCounter++;
    //         }

    //         unset($result, $chunk);
    //         gc_collect_cycles();
    //     });

    //     // Gửi email cuối cùng nếu còn file chưa gửi
    //     if (!empty($excelFiles)) {
    //         $this->sendEmail($excelFiles, $emailCounter);
    //     }
    // }

    // private function sendEmail($files, $emailCounter)
    // {
    //     try {
    //         Mail::to('nguyentienvu4897@gmail.com')
    //             ->send(new ProductExportRequestDetailMail($files, $emailCounter));
    //         // Mail::to($this->user->email)
    //         //     ->send(new ProductExportRequestDetailMail($files, $emailCounter));
    //         Log::info("Email #{$emailCounter} sent successfully with " . count($files) . " Excel files.");
    //     } catch (\Exception $e) {
    //         Log::error("Failed to send email #{$emailCounter}: " . $e->getMessage());
    //     } finally {
    //         foreach ($files as $file) {
    //             if ($file instanceof File && file_exists($file->getPathname())) {
    //                 unlink($file->getPathname());
    //             }
    //         }
    //     }
    // }

    // private function generateHtmlTable($chunk)
    // {
    //     $result = '<table style="width: 100%; font-size: 12px">
    //         <thead>
    //             <tr>
    //                 <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 70px"><b>STT</b></td>
    //                 <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Ngày xuất hàng</b></td>
    //                 <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Số PYCXH</b></td>
    //                 <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 220px"><b>Số hợp đồng</b></td>
    //                 <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 220px"><b>Tên hàng hóa</b></td>
    //                 <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 90px"><b>Số lượng</b></td>
    //                 <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 220px"><b>Tên khách hàng</b></td>
    //                 <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 220px"><b>Địa chỉ giao hàng</b></td>
    //                 <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 140px"><b>NVKD</b></td>
    //                 <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 140px"><b>Phòng ban</b></td>
    //                 <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Người liên hệ</b></td>
    //                 <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px"><b>SĐT người liên hệ</b></td>
    //             </tr>
    //         </thead>
    //         <tbody>';
    //     $result .= ProductExportRequest::getExportData($chunk);
    //     $result .= '</tbody></table>';
    //     return $result;
    // }
}
