<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public $otp;
    public $email;
    public $name;

    public function __construct($otp, $email, $name)
    {
        $this->otp = $otp;
        $this->email = $email;
        $this->name = $name;
    }

    public function build()
    {
        return $this->subject('Kode OTP Verifikasi')
            ->view('emails.otp-mail')
            ->with([
                'otp' => $this->otp,
                'user' => $this->name // nama pengguna untuk tampilan email
            ]);
    }
}
