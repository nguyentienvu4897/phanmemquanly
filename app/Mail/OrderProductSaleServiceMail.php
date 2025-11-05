<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderProductSaleServiceMail extends Mailable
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
        return $this->view('mails.order_product_sale_service_mail')
            ->attach($this->file, ['as' => 'bao_cao_doanh_so_dat_hang_nha_cung_cap.xlsx'])
            ->subject('Báo cáo doanh số đặt hàng nhà cung cấp');
    }
}
