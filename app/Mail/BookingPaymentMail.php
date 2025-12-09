<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BookingPaymentMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function build()
    {
        return $this->from('contact@digitalsnanindia.com', 'Digital Snan India')
                    ->subject('Your Digital Snan Booking Confirmation')
                    ->view('emails.booking-payment');
    }
}
