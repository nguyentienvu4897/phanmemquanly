<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DetailTransportByDriverMail extends Mailable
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
        return $this->view('mails.detail_transport_by_driver_export')
            ->attach($this->file, ['as' => 'bao_cao_chi_tiet_chi_phi_van_chuyen_theo_lai_xe.xlsx'])
            ->subject('Báo cáo chi tiết chi phí vận chuyển theo lái xe');
    }
}
