<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReportForBuyerMail extends Mailable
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
        return $this->view('mails.report_for_buyer_mail')
            ->attach($this->file, ['as' => 'bao_cao_chi_tiet_duyet_gia_hang_mua_ngoai.xlsx'])
            ->subject('Báo cáo chi tiết duyệt giá hàng mua ngoài');
    }
}
