# 🛠️ Tech Stack Analysis: SiAMang (Sistem Aplikasi Anak Magang)

Analisis lengkap mengenai teknologi, library, dan alat yang digunakan dalam pengembangan sistem SiAMang.

## 1. Backend Framework & Language
*   **PHP 8.2+:** Menggunakan fitur terbaru PHP untuk performa yang lebih baik dan pengetikan yang lebih ketat.
*   **Laravel 12.0 (Latest):** Framework utama yang menangani routing, manajemen database (Eloquent ORM), sistem autentikasi, serta keamanan aplikasi secara menyeluruh.

## 2. Integrated Admin Panel
*   **Filament v3.3:** Digunakan sebagai mesin utama dashboard admin. Filament memungkinkan pembuatan interface CRUD, manajemen user, dan pengolahan data magang dengan sangat cepat berbasis **TALL Stack** (Tailwind, Alpine.js, Laravel, Livewire).

## 3. Frontend Technology
*   **Vite:** Alat build frontend modern yang menggantikan Webpack untuk kompilasi aset yang sangat cepat dan Hot Module Replacement (HMR).
*   **Tailwind CSS v4.0:** Framework CSS *utility-first* untuk pembuatan desain custom tanpa menulis banyak CSS manual.
*   **Blade Templating:** Engine template bawaan Laravel untuk merender halaman publik dan komponen dynamic.

## 4. Key Libraries & Packages
*   **Barryvdh Laravel DomPDF:** Digunakan untuk men-generate dokumen PDF secara *server-side* (seperti sertifikat atau surat tugas).
*   **Maatwebsite Excel (Laravel Excel):** Digunakan untuk fitur ekspor dan impor data ke format Spreadsheet/Excel.
*   **Axios:** Library untuk melakukan request HTTP secara asinkron dari frontend ke backend.
*   **Lucide & Blade Heroicons:** Library icon set modern yang memberikan tampilan visual yang bersih dan konsisten.

## 5. System Integration Flow
*   **Database Integration:** Laravel Eloquent menghubungkan logika aplikasi dengan database (MySQL/PostgreSQL) secara efisien.
*   **Asset Bundling:** Vite mengelola file `app.js` dan `app.css` untuk memastikan aplikasi ringan dan responsif.
*   **PDF/Excel Engine:** Integrasi library khusus untuk kebutuhan pelaporan data magang bagi admin maupun peserta.
*   **DevOps Ready:** Dilengkapi dengan script `concurrently` dalam `composer.json` untuk menjalankan server backend dan dev server Vite secara bersamaan dalam satu command.

---
*Dokumen ini dibuat untuk keperluan presentasi hasil akhir sistem SiAMang.*
