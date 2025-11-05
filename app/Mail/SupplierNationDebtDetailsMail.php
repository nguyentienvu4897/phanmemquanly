<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SupplierNationDebtDetailsMail extends Mailable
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
        return $this->view('mails.supplier_nation_debt_detail_report')
            ->attach($this->file, ['as' => 'bao_cao_chi_tiet_cong_no_ncc_nuoc_ngoai.xlsx'])
            ->subject('Báo Cáo Chi Tiết Công Nợ Nhà Cung Cấp Nước Ngoài');
    }
}
