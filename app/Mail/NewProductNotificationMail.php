<?php

namespace App\Mail;

use App\Models\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewProductNotificationMail extends Mailable implements ShouldQueue
{
 use Queueable, SerializesModels;

 public Product $product;

 /**
 * Create a new message instance.
 */
 public function __construct(Product $product)
 {
 $this->product = $product;
 }

 /**
 * Get the message envelope.
 */
 public function envelope(): Envelope
 {
 $subject = ($this->product->discount_price && $this->product->discount_price > 0)
 ? "Special Offer! New Arrival: {$this->product->name}"
 : "New Arrival: {$this->product->name}";

 return new Envelope(
 subject: $subject,
 );
 }

 /**
 * Get the message content definition.
 */
 public function content(): Content
 {
 return new Content(
 view: 'emails.new_product_notification',
 );
 }
}
