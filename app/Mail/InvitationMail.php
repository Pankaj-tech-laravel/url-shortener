<?php

namespace App\Mail;

use App\Models\Invitation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class InvitationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Invitation $invitation) {}

    public function build()
    {
        $url = route('invitations.accept', $this->invitation->token);
        return $this->subject('You are invited to URL Shortener')
            ->view('emails.invitation', ['url' => $url, 'inv' => $this->invitation]);
    }
}
