<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AccountingMultiWarehouseReportMail extends Mailable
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
        return $this->view('mails.accounting_multi_warehouse_report')
            ->attach($this->file, ['as' => 'bao_cao_ton_kho_theo_ke_toan_'.date('d/m/Y').'.xlsx'])
            ->subject('Báo cáo tồn kho theo kế toán');
    }
}
