<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Queue\SerializesModels;

class SendEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $view;
    public $subject;
    public $data;
    public $from_name;
    public $from_email;
    public $attachments;

    /**
     * Create a new message instance.
     */
    public function __construct($view, $subject, $data, $from_email, $from_name, $attachments = [])
    {
        $this->view = $view;
        $this->subject = $subject;
        $this->data = $data;
        $this->from_name = $from_name;
        $this->from_email = $from_email;
        $this->attachments = $attachments;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
         $fromAddress = $this->from_email
            ? new Address($this->from_email, $this->from_name ?? config('mail.from.name'))
            : new Address(config('mail.from.address'), config('mail.from.name'));

        return new Envelope(
            from: $fromAddress,
            subject: $this->subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: $this->view,
            with: ['data' => $this->data]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return $this->attachments;
    }
}
