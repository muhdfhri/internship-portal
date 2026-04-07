<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengajuanMagang extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_magang';

    protected $fillable = [
        'user_id',
        'asal_kampus',
        'jurusan',
        'no_hp',
        'tanggal_mulai',
        'tanggal_selesai',
        'deskripsi_tugas',
        'surat_pengantar',
        'cv',
        'status',
        'alasan_penolakan',
        'disetujui_pada',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'disetujui_pada' => 'datetime',
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Anggota - PERBAIKAN: gunakan foreign key 'pengajuan_id'
    public function anggota()
    {
        return $this->hasMany(AnggotaMagang::class, 'pengajuan_id', 'id');
    }

    // Scope untuk pengajuan yang masih pending
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    // Scope untuk pengajuan yang disetujui
    public function scopeDisetujui($query)
    {
        return $query->where('status', 'disetujui');
    }

    // Accessor untuk durasi magang
    public function getDurasiAttribute()
    {
        return $this->tanggal_mulai->diffInDays($this->tanggal_selesai) + 1;
    }

    // Accessor untuk status label
    public function getStatusLabelAttribute()
    {
        return match ($this->status) {
            'pending' => 'Menunggu',
            'disetujui' => 'Disetujui',
            'ditolak' => 'Ditolak',
            default => ucfirst($this->status),
        };
    }

    // Accessor untuk status badge color
    public function getStatusColorAttribute()
    {
        return match ($this->status) {
            'pending' => 'yellow',
            'disetujui' => 'green',
            'ditolak' => 'red',
            default => 'gray',
        };
    }
}