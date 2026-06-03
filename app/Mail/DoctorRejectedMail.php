<?php

namespace App\Mail;

use App\Models\Doctor;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DoctorRejectedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Doctor $doctor,
        public ?string $reason = null
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'بخصوص طلب تسجيل حسابك — مساعد العيادة الذكي',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.doctor-rejected',
            with: [
                'doctor' => $this->doctor,
                'reason' => $this->reason,
            ],
        );
    }
}
