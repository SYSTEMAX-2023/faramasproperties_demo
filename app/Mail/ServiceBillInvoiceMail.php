<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ServiceBillInvoiceMail extends Mailable
{
 use Queueable, SerializesModels;

 /**
  * Create a new message instance.
  *
  * @return void
  */
 public $invoice;
 public function __construct($invoice) {
  $this->invoice = $invoice;
 }

 /**
  * Build the message.
  *
  * @return $this
  */
 public function build() {
  return $this->subject($this->invoice->name . ' Invoice')
   ->markdown('emails.service_bill_invoice');
 }
}
