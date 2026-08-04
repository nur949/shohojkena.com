<?php

namespace App\Mail;

use App\Models\Coupon;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WelcomeNewsletterMail extends Mailable
{
 use Queueable, SerializesModels;

 public $coupon;

 /**
 * Create a new message instance.
 */
 public function __construct(Coupon $coupon)
 {
 $this->coupon = $coupon;
 }

 /**
 * Get the message envelope.
 */
 public function envelope(): Envelope
 {
 return new Envelope(
 subject: 'Welcome to ' . getSetting('site_name', 'ShohojKena') . '! Your 10% Discount Inside',
 );
 }

 /**
 * Get the message content definition.
 */
 public function content(): Content
 {
 return new Content(
 view: 'emails.welcome_newsletter',
 );
 }
}
