<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InvitationMail extends Mailable
{
    use Queueable, SerializesModels;
    
    public string $url;
    public string $colocationName;
    public string $inviterName;
    
    /**
     * Create a new message instance.
     */
    public function __construct(string $url, string $colocationName, string $inviterName)
    {
        $this->url = $url;
        $this->colocationName = $colocationName;
        $this->inviterName = $inviterName;
    }

    public function build()
    {
        return $this->subject('You are invited to ' . $this->colocationName)
            ->view('emails.invitation');
    }
}
