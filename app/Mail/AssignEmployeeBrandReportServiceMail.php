<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AssignEmployeeBrandReportServiceMail extends Mailable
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
        return $this->view('mails.assign_employee_brand_report_service_email')
            ->attach($this->file, ['as' => 'bao_cao_thuong_hieu_hang_san_xuat_theo_nhan_vien_phong_ban_phu_trach.xlsx'])
            ->subject('Báo cáo thương hiệu - hãng sản xuất theo nhân viên, phòng ban phụ trách');
    }
}
