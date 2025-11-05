<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class FirmContractExportMail extends Mailable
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
        return $this->view('mails.firm_contract_export')
            ->attach($this->file, ['as' => 'danh_sach_hop_dong_ban_vat_tu_hang_hoa_thiet_bi_'.date('d/m/Y').'.xlsx'])
            ->subject('Danh sách hợp đồng bán vật tư, hàng hóa, thiết bị');
    }
}
