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
        return $this->view('mails.customer_care_interval_report_service_mail')
            ->attach($this->file, ['as' => 'bao_cao_khach_hang_theo_thoi_gian_cham_soc.xlsx'])
            ->subject('Báo cáo khách hàng theo thời gian chăm sóc');
    }
}
