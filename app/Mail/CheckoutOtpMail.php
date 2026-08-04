<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CheckoutOtpMail extends Mailable
{
 use Queueable, SerializesModels;

 public int $otp;

 /**
 * Create a new message instance.
 */
 public function __construct(int $otp)
 {
 $this->otp = $otp;
 }

 /**
 * Get the message envelope.
 */
 public function envelope(): Envelope
 {
 return new Envelope(
 subject: "Your OTP Verification Code: {$this->otp}",
 );
 }

 /**
 * Get the message content definition.
 */
 public function content(): Content
 {
 return new Content(
 view: 'emails.checkout_otp',
 );
 }
}
