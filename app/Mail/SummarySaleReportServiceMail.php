<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SummarySaleReportServiceMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($file, $type)
    {
        $this->file = $file;
        $this->type = $type;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $type = $this->type;
        if ($type == 'all') {
            return $this->view('mails.summary_sale_report_service_email')
                ->attach($this->file, ['as' => 'bao_cao_tong_hop_ban_hang.xlsx'])
                ->subject('Báo cáo tổng hợp bán hàng');
        } else {
            return $this->view('mails.summary_sale_report_service_email')
                ->attach($this->file, ['as' => 'bao_cao_ban_hang_theo_mat_hang.xlsx'])
                ->subject('Báo cáo bán hàng theo mặt hàng');
        }
    }
}
