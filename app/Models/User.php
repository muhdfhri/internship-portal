<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel; // Tambahkan ini

use App\Notifications\ResetPasswordNotification;

class User extends Authenticatable implements FilamentUser
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'no_hp',
        'otp_code',
        'otp_expires_at',
        'is_verified',
        'role', // Tambahkan role agar bisa bedakan admin dan user
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'otp_expires_at' => 'datetime',
        'is_verified' => 'boolean',
    ];

    // ✅ Perbaiki metode yang benar untuk Filament v3
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->role === 'admin'; // Hanya admin yang bisa masuk ke Filament
    }

    /**
     * Send the password reset notification.
     *
     * @param  string  $token
     * @return void
     */
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new ResetPasswordNotification($token));
    }

    /**
     * Cek apakah user sudah diterima/disetujui di program magang manapun (Mandiri atau Non-Mandiri)
     */
    public function hasActiveAcceptedInternship(): bool
    {
        $acceptedNonMandiri = PendaftaranMagang::where('user_id', $this->id)
            ->where('status', 'diterima')
            ->exists();

        $acceptedMandiri = PengajuanMagang::where('user_id', $this->id)
            ->where('status', 'disetujui')
            ->exists();

        return $acceptedNonMandiri || $acceptedMandiri;
    }

    /**
     * Mendapatkan jenis magang di mana user diterima ('non_mandiri', 'mandiri', atau null)
     */
    public function getAcceptedInternshipType(): ?string
    {
        if (PendaftaranMagang::where('user_id', $this->id)->where('status', 'diterima')->exists()) {
            return 'non_mandiri';
        }

        if (PengajuanMagang::where('user_id', $this->id)->where('status', 'disetujui')->exists()) {
            return 'mandiri';
        }

        return null;
    }
}
