<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class OfflineOrder extends Mailable
{
    public function __construct(public array $order) {}

    public function build(): self
    {
        return $this->subject('RoyalTech order #'.$this->order['id'].' — payment pending')
            ->replyTo($this->order['customer']['email'])
            ->view('mail.offline-order');
    }
}
