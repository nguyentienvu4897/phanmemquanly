<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AssignDepartmentBrandReportServiceMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($file)
    {
        $this->file = $file;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('mails.assign_department_brand_report_service_email')
            ->attach($this->file, ['as' => 'bao_cao_danh_sach_thuong_hieu_hang_san_xuat.xlsx'])
            ->subject('Báo cáo danh sách thương hiệu - hãng sản xuất');
    }
}
