# SiAMang - Sistem Informasi Anak Magang

[![Laravel Version](https://img.shields.io/badge/Laravel-11.x-red.svg)](https://laravel.com)
[![PHP Version](https://img.shields.io/badge/PHP-8.3%2B-blue.svg)](https://php.net)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind-4.x-38bdf8.svg)](https://tailwindcss.com)
[![Filament](https://img.shields.io/badge/Filament-3.x-cyan.svg)](https://filamentphp.com)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

## 📋 Tentang Aplikasi

**SiAMang** (Sistem Informasi Anak Magang) adalah platform manajemen pendaftaran magang berbasis web yang dibangun untuk memudahkan mahasiswa dalam mendaftar program magang di Kantor Wilayah Imigrasi Sumatera Utara. Aplikasi ini menyediakan dua jalur pendaftaran: **Lowongan Magang Resmi** dan **Pengajuan Magang Mandiri**.

### 🎯 Tujuan

- Memudahkan mahasiswa dalam mendaftar program magang secara online
- Menyediakan sistem manajemen pendaftaran yang terstruktur untuk admin
- Mengotomatisasi proses verifikasi dan notifikasi pendaftaran
- Menyediakan dashboard monitoring untuk admin dan user

---

## ✨ Fitur Utama

### 👤 Untuk Pengguna (Mahasiswa)

| Fitur | Deskripsi |
|-------|-----------|
| **Registrasi & Login** | Pendaftaran akun dengan verifikasi OTP via email |
| **Lihat Lowongan Magang** | Menampilkan daftar lowongan magang yang tersedia dengan filter dan pencarian |
| **Pendaftaran Lowongan** | Form pendaftaran dengan upload dokumen (CV, Transkrip, Surat Pengantar) |
| **Pengajuan Mandiri** | Pengajuan magang dengan jadwal fleksibel sesuai kebutuhan |
| **Riwayat Pendaftaran** | Melihat semua riwayat pendaftaran (lowongan resmi & pengajuan mandiri) |
| **Cetak Bukti** | Download bukti pendaftaran dalam format PDF |
| **Profil Pengguna** | Edit profil dan ubah password |
| **Notifikasi Email** | Menerima email notifikasi saat status pendaftaran berubah |

### 👨‍💼 Untuk Admin

| Fitur | Deskripsi |
|-------|-----------|
| **Dashboard Admin (Filament)** | Panel admin modern dengan berbagai fitur manajemen |
| **Manajemen Lowongan** | CRUD lowongan magang (posisi, kuota, deadline, dokumen, dll) |
| **Manajemen Pendaftaran** | Lihat, edit, verifikasi pendaftaran mahasiswa |
| **Manajemen Pengajuan** | Kelola pengajuan magang mandiri dari mahasiswa |
| **Manajemen Pengguna** | Kelola data pengguna (mahasiswa dan admin) |
| **Export Data** | Export data pendaftaran ke Excel |
| **Laporan Bulanan** | Cetak laporan pendaftaran per bulan |
| **Toggle Pendaftaran** | Buka/tutup periode pendaftaran |
| **Notifikasi Massal** | Kirim notifikasi email ke multiple pendaftar |

---

## 🛠️ Tech Stack

### Backend
- **Framework**: Laravel 11.x
- **PHP**: 8.3+
- **Database**: MySQL 8.0
- **Authentication**: Laravel Breeze + OTP Verification

### Frontend
- **CSS Framework**: Tailwind CSS 4.x
- **UI Components**: Flowbite, DaisyUI
- **Icons**: Lucide Icons
- **Animations**: AOS (Animate On Scroll)

### Admin Panel
- **Filament PHP** 3.x - Admin dashboard dengan komponen modern

### Development Tools
- **Vite** - Asset bundling
- **NPM** - Package management

---

## 📁 Struktur Database

### Tabel Utama

| Tabel | Deskripsi |
|-------|-----------|
| `users` | Data pengguna (mahasiswa & admin) |
| `internship_requirements` | Data lowongan magang (posisi, kuota, deadline, dll) |
| `pendaftaran_magangs` | Data pendaftaran lowongan resmi |
| `pengajuan_magangs` | Data pengajuan magang mandiri |
| `settings` | Pengaturan sistem (status pendaftaran, dll) |
| `universitas` | Data universitas/kampus |
