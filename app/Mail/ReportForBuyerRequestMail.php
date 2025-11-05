<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReportForBuyerRequestMail extends Mailable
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
        return $this->view('mails.report_for_buyer_request_mail')
            ->attach($this->file, ['as' => 'bao_cao_tong_hop_duyet_gia_hang_mua_ngoai.xlsx'])
            ->subject('Báo cáo tổng hợp duyệt giá hàng mua ngoài');
    }
}
