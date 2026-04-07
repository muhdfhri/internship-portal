<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnggotaMagang extends Model
{
    use HasFactory;

    protected $table = 'anggota_pendaftaran';

    protected $fillable = [
        'pengajuan_id',  // PERBAIKAN: dari pendaftaran_id menjadi pengajuan_id
        'nama_anggota',
        'nim_anggota',
        'jurusan',
        'jurusan_anggota',
        'email_anggota',
        'no_hp_anggota',
        'urutan',
    ];

    // Relasi ke PengajuanMagang
    public function pengajuan()
    {
        return $this->belongsTo(PengajuanMagang::class, 'pengajuan_id', 'id');
    }
}