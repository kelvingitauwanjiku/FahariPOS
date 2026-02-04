<?php

namespace App\Mail;

use App\Models\Payroll;
use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class StaffPayslipMail extends Mailable
{
    use Queueable, SerializesModels;

    public $payroll;
    public $setting;

    public function __construct(Payroll $payroll)
    {
        $this->payroll = $payroll;
        $this->setting = Setting::first();
    }

    public function build()
    {
        return $this->subject('Official Payslip - ' . $this->payroll->start_date->format('M Y'))
                    ->view('emails.staff_payslip');
    }
}
