<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactFormMail extends Mailable
{
    use Queueable, SerializesModels;

    public $contactData;
    public $isUserCopy;

    public function __construct($contactData, $isUserCopy = false)
    {
        $this->contactData = $contactData;
        $this->isUserCopy = $isUserCopy;
    }

    public function build()
    {
        if ($this->isUserCopy) {
            // Email to user (confirmation)
            return $this->from(config('mail.from.address'))
                        ->subject('Thank you for contacting us')
                        ->view('emails.contact-confirmation');
        } else {
            // Email to admin (notification)
            return $this->from($this->contactData['email'], $this->contactData['name'])
                        ->subject('New Contact Form: ' . $this->contactData['subject'])
                        ->view('emails.contact-admin');
        }
    }
}