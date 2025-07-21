<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ExportContactsMail extends Mailable
{
    use Queueable, SerializesModels;

    public $userName;
    public $zipFilePath;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($data)
    {
        $this->userName = $data['userName'];
        $this->zipFilePath = $data['zipFilePath'];
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->markdown('emails.exportContacts')
            ->attach($this->zipFilePath, [
                'as' => 'contacts_export.zip', // Name of the file as it appears in the email
                'mime' => 'application/zip', // MIME type of the ZIP file
            ]);;
    }
}
