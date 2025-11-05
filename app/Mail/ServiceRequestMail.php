<?php

namespace App\Mail;

use App\Models\ServiceRequest; // ✅ Correct model import
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ServiceRequestMail extends Mailable
{
    use Queueable, SerializesModels;

    public $service;

    public function __construct(ServiceRequest $service)
    {
        $this->service = $service;
    }

    public function build()
    {
        return $this->subject('New Service Request Submitted')
                    ->view('emails.service_request');
    }
}
