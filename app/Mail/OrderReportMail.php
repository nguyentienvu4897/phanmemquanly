<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderReportMail extends Mailable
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
        return $this->view('mails.order_report_mail')
            ->attach($this->file, ['as' => 'bao_cao_danh_sach_hang_hoa_theo_hang_sx.xlsx'])
            ->subject('Báo cáo danh sách hàng hóa theo hãng sản xuất');
    }
}
