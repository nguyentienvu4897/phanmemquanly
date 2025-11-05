<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CostImportServiceMail extends Mailable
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
        return $this->view('mails.cost_import_service_mail')
            ->attach($this->file, ['as' => 'bao_cao_chi_phi_nhap_hang_theo_hop_dong.xlsx'])
            ->subject('Báo cáo chi phí nhập hàng theo hợp đồng');
    }
}
