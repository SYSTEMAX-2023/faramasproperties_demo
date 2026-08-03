<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContractMail extends Mailable
{
 use Queueable, SerializesModels;

 /**
  * Create a new message instance.
  *
  * @return void
  */
 public $contract, $attachment, $email;
 public function __construct($email, $contract, $attachment) {
  $this->contract = $contract;
  $this->attachment = $attachment;
  $this->email = $email;
 }

 /**
  * Build the message.
  *
  * @return $this
  */
 public function build() {
  // dd($this->contract);
  return $this->subject($this->contract->name ?? '' . ' Contract')
   ->markdown('emails.general')
   ->attach($this->attachment)
  //  ->attach('C:\Dev\wamp\www\pms\assets\files\1685282950_contract.pdf')
   ;
 }
}
