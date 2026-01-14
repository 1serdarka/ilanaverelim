<?php

namespace App\Mail;

use App\Models\Listing;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ListingRejectedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $listing;
    public $reason;

    public function __construct(Listing $listing, $reason = null)
    {
        $this->listing = $listing;
        $this->reason = $reason;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'İlanınız Onaylanmadı - ' . $this->listing->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.listing-rejected',
        );
    }
}
