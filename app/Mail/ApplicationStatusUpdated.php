<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ApplicationStatusUpdated extends Mailable
{
    use Queueable, SerializesModels;

    public $applicantName;
    public $applicantEmail;
    public $oldStatus;
    public $newStatus;
    public $jobTitle;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($applicantName, $applicantEmail, $oldStatus, $newStatus, $jobTitle)
    {
        $this->applicantName = $applicantName;
        $this->applicantEmail = $applicantEmail;
        $this->oldStatus = $oldStatus;
        $this->newStatus = $newStatus;
        $this->jobTitle = $jobTitle;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Application Status Update - ' . ucfirst($this->newStatus))
            ->view('email.application-status-updated')
            ->with([
                'applicantName' => $this->applicantName,
                'applicantEmail' => $this->applicantEmail,
                'oldStatus' => $this->oldStatus,
                'newStatus' => $this->newStatus,
                'jobTitle' => $this->jobTitle,
            ]);
    }
}
