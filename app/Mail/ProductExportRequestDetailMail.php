<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Symfony\Component\HttpFoundation\File\File;

class ProductExportRequestDetailMail extends Mailable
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
        return $this->view('mails.product_export_request_detail')
            ->attach($this->file, ['as' => 'danh_sach_khach_hang_can_cham_soc_'.date('d/m/Y').'.xlsx'])
            ->subject('Báo cáo danh sách khách hàng cần liên hệ chăm sóc');
    }


    // public $attachments;
    // public $emailCounter;

    // public function __construct(array $attachments, int $emailCounter)
    // {
    //     $this->attachments = $attachments;
    //     $this->emailCounter = $emailCounter;
    // }

    // public function build()
    // {
    //     $mail = $this->subject("Báo cáo danh sách khách hàng cần chăm sóc - Phần {$this->emailCounter}")
    //                 ->view('mails.product_export_request_detail');


    //     foreach ($this->attachments as $attachment) {
    //         if ($attachment instanceof File) {
    //             $mail->attach($attachment->getPathname(), [
    //                 'as' => 'danh_sach_khach_hang_can_cham_soc_' . date('d_m_Y') . '_' . $this->emailCounter . '.xlsx',
    //                 'mime' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
    //             ]);
    //         }
    //     }

    //     return $mail;
    // }
}
