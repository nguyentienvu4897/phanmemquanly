<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SettlementContractExportMail extends Mailable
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
        return $this->view('mails.settlement_contract_export')
            ->attach($this->file, ['as' => 'danh_sach_quyet_toan_hop_dong_'.date('d/m/Y').'.xlsx'])
            ->subject('Danh sách quyết toán hợp đồng');
    }
}
