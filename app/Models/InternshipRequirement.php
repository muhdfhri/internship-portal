<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class InternshipRequirement extends Model
{
    use HasFactory;

    protected $fillable = [
        'posisi',
        'documents',
        'deadline',
        'tanggal_mulai',
        'tanggal_selesai',
        'quota',
        'jurusan',
        'period',
        'location',
        'is_active',
        'additional_info',
    ];

    protected $casts = [
        'deadline' => 'date',
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'is_active' => 'boolean',
    ];

    // Accessor untuk membersihkan dokumen dari tag <p>
    public function getDocumentsAttribute($value)
    {
        return $this->stripPTags($value);
    }

    // Accessor untuk membersihkan info tambahan dari tag <p>
    public function getAdditionalInfoAttribute($value)
    {
        return $this->stripPTags($value);
    }

    // Metode pembantu untuk menghapus tag <p>
    protected function stripPTags($value)
    {
        if (empty($value)) {
            return $value;
        }

        // Hapus tag <p> dengan konten di dalamnya
        $value = preg_replace('/<\/?p>/', '', $value);

        // Hapus tag <p> kosong atau hanya berisi spasi
        $value = preg_replace('/^\s*<\/?p>\s*$/', '', $value);

        return trim($value);
    }

    // Relasi dengan pendaftaran magang
    public function pendaftaranMagang(): HasMany
    {
        return $this->hasMany(PendaftaranMagang::class, 'requirement_id');
    }

    // Alias untuk kompatibilitas dengan kode yang sudah ada
    public function pendaftarans()
    {
        return $this->pendaftaranMagang();
    }

    // Mendapatkan jumlah pendaftar yang diterima
    public function getAcceptedCountAttribute(): int
    {
        return $this->pendaftaranMagang()->where('status', 'diterima')->count();
    }

    // Mendapatkan sisa kuota yang tersedia
    public function getAvailableQuotaAttribute(): int
    {
        return $this->quota - $this->accepted_count;
    }

    // Memeriksa apakah periode sudah kedaluwarsa (berakhir tepat pukul 00:00 WIB pada hari berikutnya)
    public function getIsExpiredAttribute(): bool
    {
        if (!$this->deadline) {
            return false;
        }
        return $this->deadline->format('Y-m-d') < now('Asia/Jakarta')->format('Y-m-d');
    }

    // Memeriksa apakah periode magang saat ini aktif berdasarkan waktu dunia nyata
    public function isCurrentlyActive(): bool
    {
        return $this->is_active && !$this->is_expired;
    }

    // Scope untuk mendapatkan hanya persyaratan yang benar-benar aktif saat ini
    public function scopeCurrentlyActive($query)
    {
        return $query->where('is_active', true)
            ->whereDate('deadline', '>=', now('Asia/Jakarta')->format('Y-m-d'));
    }

    // Scope untuk mendapatkan hanya persyaratan aktif dan belum kedaluwarsa
    public function scopeActiveAndNotExpired($query)
    {
        return $query->where('is_active', true)
            ->whereDate('deadline', '>=', now('Asia/Jakarta')->format('Y-m-d'));
    }
}