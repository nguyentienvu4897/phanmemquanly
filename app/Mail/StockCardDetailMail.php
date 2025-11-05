<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class StockCardDetailMail extends Mailable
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
        return $this->view('mails.stock_card_detail_report')
            ->attach($this->file, ['as' => 'bao_cao_ton_kho_chi_tiet_mat_hang.xlsx'])
            ->subject('Báo cáo tồn kho chi tiết mặt hàng');
    }
}
