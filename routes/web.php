<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\PendaftaranMagangController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PengajuanMagangController;

use App\Models\InternshipRequirement;
use Illuminate\Http\Request;
use App\Http\Controllers\InternshipRequirementController;

// Halaman utama (home)
Route::get('/', [HomeController::class, 'index'])->name('home');

// Halaman daftar semua lowongan
Route::get('/daftar-magang', function () {
    $requirements = InternshipRequirement::where('is_active', true)
        ->where('deadline', '>=', now())
        ->orderBy('deadline', 'asc')
        ->paginate(10);
    return view('daftar-magang', compact('requirements'));
})->name('daftar-magang');

// Halaman detail lowongan
Route::get('/lowongan/{id}', function ($id) {
    $requirement = InternshipRequirement::findOrFail($id);
    return view('lowongan-detail', compact('requirement'));
})->name('lowongan.detail');

// Halaman login dan register
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

// Verifikasi OTP
Route::get('/otp-verify', [RegisterController::class, 'showOtpVerificationForm'])->name('otp.verify.form');
Route::post('/otp-verify', [RegisterController::class, 'verifyOtp'])->name('otp.verify');
Route::get('/otp/resend', [RegisterController::class, 'resendOtp'])->name('otp.resend');


// Pengajuan Magang Mandiri
Route::middleware(['auth'])->group(function () {
    Route::get('/pengajuan-magang', [PengajuanMagangController::class, 'create'])->name('user.pengajuan');
    Route::post('/pengajuan-magang', [PengajuanMagangController::class, 'store'])->name('form.pengajuan');
    Route::get('/status-pengajuan', [PengajuanMagangController::class, 'status'])->name('status.pengajuan');
    Route::get('/batalkan-pengajuan/{id}', [PengajuanMagangController::class, 'batalkan'])->name('batalkan.pengajuan');
    Route::get('/hapus-pengajuan/{id}', [PengajuanMagangController::class, 'hapusPengajuan'])->name('hapus.pengajuan');
    Route::get('/cetak-bukti-pengajuan/{id}', [PengajuanMagangController::class, 'cetakBukti'])->name('cetak.bukti.pengajuan');
});

// Rute untuk user yang sudah login
Route::middleware(['auth'])->group(function () {
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Halaman pendaftaran user
    Route::get('/userpendaftaran', [PendaftaranController::class, 'create'])->name('user.pendaftaran');

    // Form pendaftaran
    Route::get('/pendaftaran', [PendaftaranController::class, 'create'])->name('pendaftaran');
    Route::post('/pendaftaran', [PendaftaranController::class, 'store'])->name('form.pendaftaran');

    // Status pendaftaran
    Route::get('/status-pendaftaran', [PendaftaranController::class, 'status'])->name('status.pendaftaran');

    // Batalkan pendaftaran
    Route::get('/batalkan-pendaftaran/{id}', [PendaftaranController::class, 'batalkanPendaftaran'])
        ->name('batalkan.pendaftaran');

    // Cetak bukti pendaftaran
    Route::get('/cetak-bukti/{id}', [PendaftaranController::class, 'cetakBukti'])
        ->name('cetak.bukti');

    // Hapus pendaftaran yang ditolak dan redirect ke form pendaftaran baru
    Route::get('/hapus-pendaftaran/{id}', [PendaftaranController::class, 'hapusPendaftaran'])
        ->name('hapus.pendaftaran');

    // Tambahkan route untuk print pendaftaran
    Route::get('/pendaftaran/print/{id}', [PendaftaranController::class, 'print'])
        ->name('pendaftaran.print');

    // Tambahkan route untuk print bulanan
    Route::get('/pendaftaran/print-monthly/{year}/{month}', [PendaftaranController::class, 'printMonthly'])
        ->name('pendaftaran.printMonthly');

    // Route to view PDF
    Route::get('/view-pdf/{encryptedId}', [PendaftaranController::class, 'viewPdf'])->name('view.pdf');

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/riwayat', [PendaftaranController::class, 'riwayat'])->name('riwayat.pendaftaran');

});

// Rute untuk admin
Route::middleware(['auth', 'admin'])->group(function () {
    // Tidak perlu definisikan apa-apa, Filament sudah mengatur route admin

    // Route preview surat pengantar inline untuk admin
    Route::get('/admin/pendaftaran/{pendaftaran}/surat-pengantar/preview', [\App\Http\Controllers\Admin\PendaftaranMagangController::class, 'previewSuratPengantar'])->name('admin.pendaftaran.previewSuratPengantar');

    // Export Routes
    Route::get('/admin/export/{type}/pdf', [\App\Http\Controllers\Admin\ExportController::class, 'exportPdf'])->name('admin.export.pdf');
    Route::get('/admin/export/{type}/excel', [\App\Http\Controllers\Admin\ExportController::class, 'exportExcel'])->name('admin.export.excel');
});

// Route untuk Settings di Filament
Route::middleware(['auth', 'admin'])
    ->prefix('admin/settings')
    ->name('filament.admin.resources.settings.')
    ->group(function () {
        Route::get('/', function () {
            $setting = \App\Models\Setting::firstOrCreate([]);
            return redirect()->route('filament.admin.resources.settings.index');
        })->name('index');
    });

// Forgot Password Routes
Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ForgotPasswordController::class, 'reset'])->name('password.update');

// ============================================
// ERROR HANDLING ROUTES
// ============================================

// Halaman 404 - Not Found
Route::get('/404', function () {
    return view('errors.404');
})->name('404');

// Fallback route untuk menangani semua URL yang tidak ditemukan
Route::fallback(function () {
    return view('errors.404');
});