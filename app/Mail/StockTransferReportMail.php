<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class StockTransferReportMail extends Mailable
{
    use Queueable, SerializesModels;

    protected $file;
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
        return $this->view('mails.product_tranfers')
            ->attach($this->file, [
                'as' => 'Danh sách hàng luân chuyển hàng hóa.'.pathinfo($this->file, PATHINFO_EXTENSION),
            ])
            ->subject('Danh sách hàng luân chuyển hàng hóa');
    }
}
