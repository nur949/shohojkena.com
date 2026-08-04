<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CampaignMail extends Mailable
{
 use Queueable, SerializesModels;

 public $mailSubject;
 public $messageBody;

 /**
 * Create a new message instance.
 */
 public function __construct($subject, $message)
 {
 $this->mailSubject = $subject;
 $this->messageBody = $message;
 }

 /**
 * Get the message envelope.
 */
 public function envelope(): Envelope
 {
 return new Envelope(
 subject: $this->mailSubject,
 );
 }

 /**
 * Get the message content definition.
 */
 public function content(): Content
 {
 return new Content(
 view: 'emails.campaign',
 );
 }
}
