<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RevenueContractMail extends Mailable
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
        return $this->view('mails.revenue_contract_report')
            ->attach($this->file, ['as' => 'bao_cao_theo_doi_chi_tieu_kd'.date('d/m/Y').'.xlsx'])
            ->subject('Báo cáo theo dõi chỉ tiêu kinh doanh');
    }
}
