<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AccountingChangeSummaryReportDataMail extends Mailable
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
        return $this->view('mails.accounting_change_summary_report')
            ->attach($this->file, ['as' => 'bao_cao_tong_hop_xuat_nhap_ton_ke_toan.xlsx'])
            ->subject('Báo cáo tổng hợp xuất nhập tồn kế toán');
    }
}
