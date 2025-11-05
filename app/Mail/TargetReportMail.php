<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TargetReportMail extends Mailable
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
        return $this->view('mails.target_report_mail')
            ->attach($this->file, ['as' => 'bao_cao_ke_hoach_giao_chi_tieu_phat_trien_san_pham.xlsx'])
            ->subject('Báo cáo kế hoạch giao chỉ tiêu phát triển sản phẩm');
    }
}
