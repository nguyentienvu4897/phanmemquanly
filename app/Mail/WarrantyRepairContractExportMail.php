<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class WarrantyRepairContractExportMail extends Mailable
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
        return $this->view('mails.warranty_repair_contract_export')
            ->attach($this->file, ['as' => 'danh_sach_hop_dong_sua_chua_bao_duong_'.date('d/m/Y').'.xlsx'])
            ->subject('Danh sách hợp đồng sửa chữa - bảo dưỡng');
    }
}
