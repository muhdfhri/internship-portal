# SiAMang - Enterprise Student Internship Management & Recruitment Platform

**SiAMang** (Aplikasi Anak Magang - Kantor Wilayah Direktorat Jenderal Imigrasi Sumatera Utara) is an enterprise-grade, full-stack web platform and Management Information System engineered for student internship recruitment, official quota management, self-proposed (mandiri) internship requests, automated document generation, and administrative telemetry.

The platform is architected around a **Laravel 12** backend engine paired with a **Blade Template Engine, Tailwind CSS v4, Flowbite, DaisyUI, and Filament PHP 3.3 Admin Panel**, fully adhering to **Natural Modern Curves** design standards for seamless responsiveness across desktop, tablet, and mobile viewports.

---

## Technical Stack & Architecture Specification

### 1. Frontend & Client-Side Architecture
- **Core Engine**: Laravel Blade Templating with modern component-driven layout architecture.
- **Styling Architecture**: Tailwind CSS v4 + Vanilla CSS custom glassmorphism design tokens & custom UI components.
- **UI Primitives & Frameworks**: Flowbite UI, DaisyUI 5.x primitives, Lucide Icons (`lucide`), and AOS (Animate On Scroll) script integrations.
- **Client-Side Document Export**: PDF generation powered by `html2pdf.js` for instant client-side application proof downloads.
- **Asset Bundling**: Vite 6.0 engine with `@tailwindcss/vite` plugin and `concurrently` multi-process development runner.

### 2. Backend & Server Engine
- **Framework Core**: Laravel 12 running on PHP 8.3+.
- **Database & Data Modeling**: MySQL 8.0 utilizing Eloquent ORM for Users, Internship Requirements (`internship_requirements`), Official Registrations (`pendaftaran_magangs`), Independent Submissions (`pengajuan_magangs`), Universities (`universitas`), and System Settings (`settings`).
- **Administrative Panel Engine**: **Filament PHP 3.3** reactive administration framework with custom resource tables, modal widgets, action filters, and stats monitoring.
- **Authentication & Security**: Multi-tier authentication middleware (`auth`, `admin`), email OTP (One-Time Password) verification engine, password reset workflows, and secure PDF preview streaming with encrypted IDs.
- **Document & Export Processing**: DomPDF (`barryvdh/laravel-dompdf`) for server-side PDF document compilation and `maatwebsite/excel` for data exports.

### 3. Security, Export & System Infrastructure
- **Security & Authorization Gateways**: Session-based auth layer paired with custom `admin` middleware protecting Filament dashboard routes and administrative PDF/Excel export controllers.
- **Document Engine & Verification**: Inline PDF streaming preview for recommendation/cover letters (`surat_pengantar`), encrypted link resolution (`viewPdf`), and official verification badge QR integration.
- **Bulk Notification Engine**: Email notification dispatchers triggering transactional alerts on registration status updates (*Disetujui*, *Ditolak*, *Diproses*).
- **Graceful Error Handling Engine**: Customized HTTP error handlers (`errors.404`) and fallback wildcard routes preventing unhandled routing exceptions.

---

## Comprehensive Platform Feature Breakdown

### System Roles & Feature Access Matrix

| Role | Target User | Key Capabilities & Features | Access Level & Scope |
| :--- | :--- | :--- | :--- |
| **Administrator (Admin)** | Pengelola Magang & Staff Kanwil Ditjen Imigrasi Sumut | 1. Full Filament 3.3 Dashboard & BI Telemetry<br>2. CRUD Lowongan Magang & Quota Management<br>3. Verifikasi & Batch Status Actions (Disetujui/Ditolak)<br>4. Inline PDF Document Preview (`surat_pengantar`)<br>5. Export Data Excel & Monthly PDF Reports<br>6. Global Registration Period Switch (`settings`)<br>7. User Credentials & University Master Data | Full Administrative Access (`/admin/*`) |
| **User (Mahasiswa / Student)** | Mahasiswa Pendaftar Program Magang | 1. Registrasi Akun dengan Verifikasi Email OTP<br>2. Pendaftaran Lowongan Magang Resmi<br>3. Pengajuan Magang Mandiri Timeline Fleksibel<br>4. Tracking Status Pendaftaran Real-Time<br>5. Instant Proof of Registration PDF (`html2pdf.js`)<br>6. Re-application Workflow (Hapus Record Ditolak)<br>7. Manajemen Profil & Perubahan Password | Authenticated Student Portal (`/pendaftaran`, `/profile`, dll) |
| **Guest (Public Visitor)** | Calon Pendaftar & Masyarakat Umum | 1. Navigation & Mobile Menu Overlay<br>2. Katalog Lowongan Magang & Detail Syarat<br>3. Halaman Informasi "Tentang Program"<br>4. Form Pendaftaran Akun Baru & Form Login<br>5. Request Link Reset / Lupa Password via Email | Public Read-Only Access (`/`, `/daftar-magang`, `/lowongan/*`) |

---

### A. Administrative Management System (Filament CMS & CRM)

#### 1. Overview & Business Intelligence Dashboard
- **KPI Telemetry Monitoring**: Real-time analytical counters tracking Total Applications, Active Internship Openings, Approved Interns, and Pending Reviews.
- **Engagement Analytics**: Visual statistical distribution charts monitoring monthly student lead velocity and university origin breakdowns.
- **Live Audit Logs & Activity Feed**: Transactional activity monitoring across user registrations and status modifications.

#### 2. Internship Openings Management (Lowongan Magang)
- **Opening Catalog CRUD**: Comprehensive lifecycle management for official internship positions, quotas, department assignments, deadlines, and skill requirements.
- **Quota Tracking & Enforcement**: Automated real-time quota deduction upon student application approval.
- **Status Toggles**: Single-click activation/deactivation of specific internship position listings.

#### 3. Student Registration & Submission Center
- **Official Applications Grid**: Interactive Filament data grid displaying official position applications with sorting, filter badges, and document quick-view popups.
- **Independent Submissions (Pengajuan Mandiri)**: Specialized tracking system for students submitting custom timeline/department internship proposals.
- **Inline Document Viewer**: Zero-delay inline PDF modal previews for uploaded CVs, transcript records, and institutional recommendation letters (`surat_pengantar`).

#### 4. Export & Monthly Reporting Engine
- **Excel Export Engine**: Multi-filter data export allowing administrators to download registration datasets formatted for Excel spreadsheet analysis.
- **PDF Report Generation**: Automated monthly and periodic PDF report generation (`printMonthly`) compiled via DomPDF.
- **Bulk Status Processing**: Multi-select actions enabling batch approvals, rejections, and bulk notification dispatches.

#### 5. System Configuration & Access Management
- **Registration Period Switch**: Global toggle controlling system-wide registration intake windows (`settings`).
- **User & University Management**: Granular administration of student profiles, admin credentials, and standardized university database references.

---

### B. Public Client Portal & Student Interface

#### 1. Responsive Header & Modern Navigation
- **Navigation Layout**: Glassmorphism sticky header featuring dynamic authentication state triggers, user profile dropdowns, and active route highlights.
- **Mobile Menu Drawer**: Slide-out mobile menu navigation optimized for touch devices.

#### 2. Interactive Internship Explorer
- **Lowongan Catalog**: Responsive grid view of available internship positions with live keyword search and requirement badges.
- **Position Detail Views**: In-depth view showcasing position responsibilities, qualifications, quota counters, and direct "Daftar Sekarang" action triggers.

#### 3. Dual-Track Application Workflows
- **Official Recruitment Track**: Guided step-by-step application form with document upload validation (CV, Transcripts, Cover Letter).
- **Independent Proposal Track (Pengajuan Mandiri)**: Custom application form empowering students to propose specific placement dates and department preferences outside published vacancies.

#### 4. Student Portal & Registration Management
- **Real-Time Status Tracker**: Visual timeline cards depicting current application progress (*Menunggu Verifikasi*, *Diproses*, *Disetujui*, *Ditolak*).
- **Proof of Registration Generation**: Instant downloadable PDF proof of registration card (`cetakBukti`) equipped with student registration metadata.
- **Re-application Workflow**: Automated option allowing students with rejected applications to clear records (`hapusPendaftaran`) and re-apply.

#### 5. User Security & Profile Center
- **OTP Verification Engine**: Email-based OTP verification step during user registration ensuring authentic user email addresses.
- **Profile & Credential Management**: User settings page for updating personal metrics, educational details, and password security updates.

---

## Detailed Directory Architecture

```
SiAMang/
├── app/
│   ├── Filament/                       # Filament Admin Panel Resources & Pages
│   │   ├── Resources/                  # Lowongan, Pendaftaran, Pengajuan & User Resources
│   │   └── Widgets/                    # Dashboard Analytics & KPI Telemetry Widgets
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/                  # Admin Export & Pendaftaran Management Controllers
│   │   │   ├── Auth/                   # Login, Register, OTP & Forgot Password Controllers
│   │   │   ├── DaftarMagangController.php
│   │   │   ├── HomeController.php      # Landing Page Controller
│   │   │   ├── PendaftaranController.php
│   │   │   ├── PengajuanMagangController.php
│   │   │   └── ProfileController.php
│   │   └── Middleware/                 # Auth & Admin Middleware Protection
│   └── Models/                         # Eloquent Models (User, InternshipRequirement, PendaftaranMagang, etc.)
├── database/
│   ├── migrations/                     # Database Schemas (users, pendaftaran, pengajuan, settings, etc.)
│   └── seeders/                        # Database Seeders for testing & initial setup
├── public/
│   ├── assets/                         # Public Branding & Graphic Assets
│   └── storage/                        # Public Storage Symlinks for Uploaded Documents
├── resources/
│   ├── css/
│   │   └── app.css                     # Tailwind CSS v4 Directives & Custom Design Tokens
│   ├── js/
│   │   └── app.js                      # Vite Asset Bundle Entry Point & html2pdf Integration
│   └── views/
│       ├── admin/                      # Custom Admin View Templates
│       ├── auth/                       # Login, Register, & OTP Verification Blade Views
│       ├── errors/                     # Custom Error Pages (404.blade.php)
│       ├── layouts/                    # Main Header, Navigation & Footer Layout Templates
│       ├── lowongan-detail.blade.php   # Detailed Vacancy Information View
│       ├── pendaftaran/                # Registration & Application Forms
│       └── profile/                    # Student Profile & Password Update Views
├── routes/
│   └── web.php                         # Application Web Routes, Auth Middleware & Fallbacks
├── composer.json                       # PHP Dependencies (Laravel 12, Filament 3.3, DomPDF, Excel)
├── package.json                        # Frontend Dependencies (Tailwind 4, Flowbite, DaisyUI, Lucide)
└── vite.config.js                      # Vite Asset Compilation Configuration
```

---

## Design System Standard (Natural Modern Curves)

All UI elements and client portal pages strictly follow the **Natural Modern Curves** design aesthetic:
1. **Container Radius**: Cards, Modals, Banners, & Hero Containers feature soft `rounded-2xl` (16px) or major `rounded-3xl` (24px) border radiuses.
2. **Buttons & Form Inputs**: Form controls, select dropdowns, search bars, and action buttons utilize `rounded-xl` (12px) or `rounded-lg` (8px) geometry.
3. **Outlines & Borders**: Input components utilize crisp border outlines (`border-2 border-slate-200 focus:border-indigo-600 dark:border-slate-700`) paired with subtle glassmorphism effects (`backdrop-blur-md`) without unnecessary artificial heavy shadows.

---

## License & Intellectual Property

Copyright © 2026 **SiAMang Project Team / Kanwil Ditjen Imigrasi Sumut**. All rights reserved.

