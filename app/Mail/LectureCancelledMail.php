<?php

namespace App\Mail;

use App\Models\TimetableLesson;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LectureCancelledMail extends Mailable
{
    use Queueable, SerializesModels;

    public $lesson;
    public $reason;

    /**
     * Create a new message instance.
     */
    public function __construct(TimetableLesson $lesson, $reason = null)
    {
        $this->lesson = $lesson;
        $this->reason = $reason;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Lecture Cancelled: ' . ($this->lesson->course->title ?? 'Course'),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.lecture-cancelled',
            with: [
                'lesson' => $this->lesson,
                'reason' => $this->reason,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}

