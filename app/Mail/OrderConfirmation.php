<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class OrderConfirmation extends Mailable
{
    public function __construct(public array $order) {}

    public function build(): self
    {
        return $this->subject('We received your RoyalTech order #'.$this->order['id'])
            ->replyTo('info@royaltech.co.ke')
            ->view('mail.order-confirmation')
            ->text('mail.order-confirmation-text')
            ->with([
                'firstName' => explode(' ', trim($this->order['customer']['name'] ?? ''))[0] ?: 'there',
                'whatsapp' => 'https://wa.me/254724404935?text='.rawurlencode(
                    'Hello RoyalTech, I’m following up on order #'.$this->order['id'].'. Please confirm how to pay.'
                ),
            ]);
    }
}
