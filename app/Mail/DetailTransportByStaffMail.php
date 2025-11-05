<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DetailTransportByStaffMail extends Mailable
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
        return $this->view('mails.detail_transport_by_staff_export')
            ->attach($this->file, ['as' => 'bao_cao_chi_phi_van_chuyen_theo_nhan_vien_kinh_doanh.xlsx'])
            ->subject('Báo cáo chi phí vận chuyển theo nhân viên kinh doanh');
    }
}
