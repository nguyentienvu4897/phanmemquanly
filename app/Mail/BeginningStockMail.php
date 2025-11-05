<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BeginningStockMail extends Mailable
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
        return $this->view('mails.beginning_stocks')
            ->attach($this->file, [
                'as' => 'Khai báo tồn đầu vật lý.'.pathinfo($this->file, PATHINFO_EXTENSION),
            ])
            ->subject('Khai báo tồn đầu vật lý');
    }
}
