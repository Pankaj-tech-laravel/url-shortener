<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ExportShortUrlsMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $excelContent
    ) {}

    public function build()
    {
        return $this->subject('Short URLs Export')
            ->view('emails.export')
            ->attachData(
                $this->excelContent,
                'short_urls.xls',
                [
                    'mime' => 'application/vnd.ms-excel',
                ]
            );
    }
}