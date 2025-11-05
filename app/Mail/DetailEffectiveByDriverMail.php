<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DetailEffectiveByDriverMail extends Mailable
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
        return $this->view('mails.detail_effect_by_driver_export')
            ->attach($this->file, ['as' => 'bao_cao_chi_tiet_hieu_qua_gop_theo_chuyen_xe.xlsx'])
            ->subject('Báo cáo chi tiết hiệu quả gộp theo chuyến xe');
    }
}
