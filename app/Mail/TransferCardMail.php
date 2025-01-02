<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TransferCardMail extends Mailable
{
    use Queueable, SerializesModels;
    public $userName, $url;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($userName, $url)
    {
        // $this->pdfContent = $pdfContent;
        $this->userName = $userName;
        $this->url = $url;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {

        return $this->subject('Card Transfer Request')
            ->markdown('emails.card-transfer')
            ->with([
                'userName' => $this->userName,
                'url' => $this->url,
            ]);
            // ->attachData($this->pdfContent, 'card-preview.pdf', [
            //     'mime' => 'application/pdf',
            // ]);
    }

}
