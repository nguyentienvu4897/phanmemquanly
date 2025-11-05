<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SalesPlanImplementSaleAreaTimeMail extends Mailable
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
        return $this->view('mails.sales_plan_implement_area_time')
            ->attach($this->file, ['as' => 'bao_cao_thuc_hien_ke_hoach_ban_hang_tung_khu_vuc_theo_thoi_gian_'.date('d/m/Y').'.xlsx'])
            ->subject('Báo cáo thực hiện kế hoạch bán hàng từng khu vực theo thời gian');
    }
}
