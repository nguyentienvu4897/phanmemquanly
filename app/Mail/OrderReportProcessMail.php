<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderReportProcessMail extends Mailable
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
        return $this->view('mails.order_report_process_mail')
            ->attach($this->file, ['as' => 'bao_cao_tien_do_dat_hang_theo_nhan_vien.xlsx'])
            ->subject('Báo cáo tiến độ đặt hàng theo nhân viên');
    }
}
