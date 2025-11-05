<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CompareSupplierDebtDetailsMail extends Mailable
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
        return $this->view('mails.compare_supplier_debt_detail_report')
            ->attach($this->file, ['as' => 'bang_doi_chieu_cong_no_1_ncc_trong_nuoc.xlsx'])
            ->subject('Bảng đối chiếu công nợ 1 nhà cung cấp trong nước');
    }
}
