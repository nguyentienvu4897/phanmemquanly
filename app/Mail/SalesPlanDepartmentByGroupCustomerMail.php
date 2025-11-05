<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SalesPlanDepartmentByGroupCustomerMail extends Mailable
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
        return $this->view('mails.sales_plan_department_by_group_customer')
            ->attach($this->file, ['as' => 'bao_cao_thuc_hien_ke_hoach_ban_hang_theo_nhom_khach_hang_chi_tiet_theo_phong_ban_'.date('d/m/Y').'.xlsx'])
            ->subject('Báo cáo thực hiện kế hoạch bán hàng theo nhóm khách hàng chi tiết theo phòng ban');
    }
}
