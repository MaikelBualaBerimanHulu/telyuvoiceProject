# 🎙️ Telyu Voice — Platform Aspirasi & Pengaduan Telkom University

<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="300" alt="Laravel Logo">
</p>

**Telyu Voice** adalah platform berbasis web yang dikembangkan khusus untuk civitas akademika **Telkom University**. Aplikasi ini memberikan wadah bagi mahasiswa untuk menyuarakan kritik, saran, pengaduan, atau aspirasi secara terstruktur—baik melalui teks maupun **rekaman suara langsung (audio recorder)** melalui browser. 

Proyek ini dibangun menggunakan **Laravel 12** sebagai backend dan didesain secara modern menggunakan **Vite** serta **Tailwind CSS v4** dengan tema premium merah-emas khas Telkom University.

---

## 📸 Cuplikan Layar (Screenshots)

Berikut adalah beberapa tampilan utama dari aplikasi Telyu Voice:

<p align="center">
  <img src="screenshots/welcome.png" width="45%" alt="Landing Page" style="margin: 5px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
  <img src="screenshots/dashboard.png" width="45%" alt="Dashboard Feed" style="margin: 5px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
</p>
<p align="center">
  <img src="screenshots/create.png" width="45%" alt="Buat Aspirasi & Rekam Suara" style="margin: 5px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
  <img src="screenshots/detail.png" width="45%" alt="Detail Laporan & Komentar" style="margin: 5px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
</p>
<p align="center">
  <img src="screenshots/admin.png" width="60%" alt="Dasbor Admin & Staff" style="margin: 5px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
</p>

---

## ✨ Fitur Utama

- **🎙️ Perekam Suara Terintegrasi (Web Audio Recorder):** Kirim pengaduan lebih cepat dengan merekam suara langsung menggunakan MediaRecorder API bawaan browser modern.
- **🔒 Mode Anonim (Anonymous Toggle):** Mahasiswa dapat memilih opsi anonim saat mengirim laporan untuk melindungi privasi mereka.
- **👍 Sistem Dukungan Kolektif (Upvote):** Dukung laporan sesama mahasiswa agar aspirasi tersebut mendapatkan prioritas tindak lanjut lebih tinggi.
- **💬 Kolom Diskusi & Tanggapan Resmi:** Fitur komentar antar pengguna serta label **"Tanggapan Resmi"** khusus untuk respon yang ditulis oleh staff kampus.
- **📊 Panel Dasbor Administrator & Staff:** Dasbor khusus admin untuk memantau grafik statistik laporan masuk dan mengubah status laporan (*Pending*, *Diproses*, *Selesai*).
- **🎨 UI Modern & Animasi Smooth:** Desain premium responsif dengan fon *Outfit* dan transisi masuk (*entrance transitions*) menggunakan CSS beziers.

---

## 🛠️ Teknologi & Stack

- **Backend:** Laravel 12.x & PHP ^8.2
- **Frontend Build Tools:** Vite ^7.0 & Tailwind CSS v4.0
- **Database:** SQLite (default) / MySQL
- **Icon Pack:** Lucide Icons
- **Web API:** MediaRecorder API (untuk rekam suara)

---

## 🚀 Panduan Instalasi Lokal

Ikuti langkah-langkah di bawah untuk menjalankan proyek ini di komputer Anda menggunakan **Laragon** (atau server lokal PHP lainnya):

### 1. Clone Repositori
Silakan buka terminal Anda dan clone repositori ini:
```bash
git clone https://github.com/USERNAME/REPOS_NAME.git
cd REPOS_NAME
```

### 2. Salin File Environment (`.env`)
Salin file konfigurasi lingkungan default:
```bash
copy .env.example .env
```

### 3. Instal Dependensi PHP
Jalankan composer untuk menginstal semua package PHP:
```bash
composer install
```

### 4. Generate Application Key
```bash
php artisan key:generate
```

### 5. Instal Dependensi & Build Aset Frontend
Instal dependensi NPM dan buat file kompilasi CSS/JS:
```bash
npm install
npm run build
```

### 6. Jalankan Migrasi Database & Seeder
Buat database SQLite dan isi data awal simulasi secara otomatis:
```bash
php artisan migrate --seed
```

### 7. Buat Link Simbolik Storage
Agar rekaman suara yang diunggah dapat diakses/diputar oleh sistem:
```bash
php artisan storage:link
```

### 8. Jalankan Server Lokal
```bash
php artisan serve
```
Akses web melalui browser di alamat: **[http://127.0.0.1:8000](http://127.0.0.1:8000)**

---

## 👥 Akun Simulasi Pengujian

Untuk mempermudah pengujian fitur-fitur interaktif, gunakan akun-akun simulasi yang telah disediakan (password untuk semua akun adalah `password`):

| Peran (Role) | Alamat Email | Hak Akses / Keterangan |
|---|---|---|
| **Mahasiswa 1** | `budi@student.telkomuniversity.ac.id` | Membuat pengaduan baru, mendukung (upvote), dan berkomentar biasa. |
| **Mahasiswa 2** | `siti@student.telkomuniversity.ac.id` | Membuat pengaduan baru, mendukung (upvote), dan berkomentar biasa. |
| **Staff Kampus** | `staff@telyuvoice.test` | Menulis komentar berlabel **"Tanggapan Resmi"**. |
| **Administrator** | `admin@telyuvoice.test` | Akses **Admin Panel**, memantau statistik total laporan, mengubah status pengaduan. |

---

## 📜 Lisensi

Proyek ini bersumber terbuka di bawah lisensi [MIT License](LICENSE).
