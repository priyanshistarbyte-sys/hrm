<?php

namespace App\Mail;

use App\Models\Payslip;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PayslipGeneratedMail extends Mailable
{
    use Queueable, SerializesModels;

    public Payslip $payslip;

    public function __construct(Payslip $payslip)
    {
        $this->payslip = $payslip;
    }

    public function build()
    {
        return $this->subject('Your Payslip for ' . $this->payslip->month . ' is ready')
            ->view('emails.payslip-generated');
    }
}
