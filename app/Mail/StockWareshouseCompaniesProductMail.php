<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class StockWareshouseCompaniesProductMail extends Mailable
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
        return $this->view('mails.stock_wareshouse_companies_product_report')
            ->attach($this->file, ['as' => 'bao_cao_tra_cuu_ton_kho_theo_cong_ty.xlsx'])
            ->subject('Tra cứu tồn kho theo công ty');
    }
}
