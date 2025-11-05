<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DetailEffectiveTransportByDriverMail extends Mailable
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
        return $this->view('mails.detail_effect_transport_by_driver_export')
            ->attach($this->file, ['as' => 'bao_cao_hieu_qua_gop_xe_van_tai.xlsx'])
            ->subject('Báo cáo hiệu quả gộp xe vận tải');
    }
}
