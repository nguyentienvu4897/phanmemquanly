<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BySalesStaffServiceMail extends Mailable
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
        return $this->view('mails.by_sales_staff_service_mail')
            ->attach($this->file, ['as' => 'bao_cao_doanh_so_theo_nhan_vien_kinh_doanh.xlsx'])
            ->subject('Báo cáo doanh số theo nhân viên kinh doanh');
    }
}
