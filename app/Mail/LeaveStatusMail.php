<?php

namespace App\Mail;

use App\Models\Leave;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class LeaveStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public Leave $leave;
    public string $statusLabel;

    public function __construct(Leave $leave)
    {
        $this->leave = $leave;
        $this->statusLabel = $leave->status === 'Approve' ? 'Approved' : 'Rejected';
    }

    public function build()
    {
        return $this->subject('Your Leave Request has been ' . $this->statusLabel)
            ->view('emails.leave-status');
    }
}
