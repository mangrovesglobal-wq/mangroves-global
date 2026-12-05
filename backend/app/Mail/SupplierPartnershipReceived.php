<?php

namespace App\Mail;

use App\Models\SupplierPartnershipEnquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SupplierPartnershipReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public SupplierPartnershipEnquiry $enquiry) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "New Supplier Partnership Enquiry — {$this->enquiry->company_name}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.supplier-partnership',
        );
    }
}
