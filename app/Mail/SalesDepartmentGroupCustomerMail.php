<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SalesDepartmentGroupCustomerMail extends Mailable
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
        return $this->view('mails.sales_department_group_customer')
            ->attach($this->file, ['as' => 'bao_cao_thuc_hien_ke_hoach_ban_hang_cua_phong_ban_theo_nhom_khach_hang_'.date('d/m/Y').'.xlsx'])
            ->subject('Báo cáo thực hiện kế hoạch bán hàng của phòng ban theo nhóm khách hàng');
    }
}
