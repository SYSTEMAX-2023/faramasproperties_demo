<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class InvoiceMail extends Mailable
{
 use Queueable, SerializesModels;

 /**
  * Create a new message instance.
  *
  * @return void
  */
 public $invoice, $attachment;
 public function __construct($invoice, $attachment = null) {
  $this->invoice = $invoice;
  $this->attachment = $attachment;
 }

 /**
  * Build the message.
  *
  * @return $this
  */
//  public function build() {
//   // dd($this->invoice);
//   return $this->subject($this->invoice->name ?? '' . ' Invoice')
//   ->markdown('emails.invoice')
//   ->attach($this->attachment)
//   //  ->attach('C:\Dev\wamp\www\pms\assets\files\1685282950_invoice.pdf')
//   ;
//  }

public function build() {
    $email = $this->subject(($this->invoice->name ?? '') . ' Invoice')
                  ->markdown('emails.invoice');

    if ($this->attachment) {
        $email->attach($this->attachment);
    }

    return $email;
}

}
