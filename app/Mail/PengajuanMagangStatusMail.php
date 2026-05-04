<?php

namespace App\Mail;

use App\Models\PengajuanMagang;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PengajuanMagangStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public $pengajuan;

    /**
     * Create a new message instance.
     */
    public function __construct(PengajuanMagang $pengajuan)
    {
        $this->pengajuan = $pengajuan;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $subject = $this->pengajuan->status === 'disetujui'
            ? 'Selamat! Pengajuan Magang Anda Diterima'
            : 'Update Status Pengajuan Magang';

        $view = $this->pengajuan->status === 'disetujui'
            ? 'emails.pengajuan_accept'
            : 'emails.pengajuan_reject';

        return $this->subject($subject)
            ->view($view);
    }
}
