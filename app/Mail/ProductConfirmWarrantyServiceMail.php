<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ProductConfirmWarrantyServiceMail extends Mailable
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
        return $this->view('mails.product_confirm_warranty_service_mail')
            ->attach($this->file, ['as' => 'bao_cao_hang_hoa_da_xac_nhan_bao_hanh.xlsx'])
            ->subject('Báo cáo hàng hóa đã xác nhận bảo hành');
    }
}
