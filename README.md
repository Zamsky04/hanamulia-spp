# 📚 SPP Online — SDTQ Hana Mulia

Bayangkan kalau pembayaran SPP sekolah bisa dilakukan lebih mudah,  
tagihan bulanan otomatis dibuat, invoice langsung keluar,  
dan wali murid bisa cek riwayat pembayaran lewat portal pribadi.  

Itulah yang coba dihadirkan **SPP Online SDTQ Hana Mulia** ✨  
Dibangun dengan **Laravel 10**, **Bootstrap**, dan **MySQL** untuk menghadirkan sistem pembayaran modern, transparan, dan praktis.

---

## ✨ Fitur Utama
- 👨‍🎓 **Master Data**  
  Kelola siswa (NIS/NISN, kelas, status) & wali murid.

- 💸 **Tagihan SPP Bulanan**  
  Generate otomatis tiap bulan, bisa atur denda/diskon.

- 🧾 **Pembayaran & Dokumen**  
  - Admin input manual / integrasi Midtrans untuk online  
  - Cetak **invoice**, **kwitansi PDF**, & **kartu SPP**

- 🏠 **Portal Walimurid**  
  Lihat tagihan, riwayat pembayaran, & unduh dokumen.

- 📊 **Rekap & Laporan**  
  Laporan bulanan/kelas/siswa, ekspor CSV & PDF.

- 🔐 **Role-Based Access**  
  - **Admin**: kelola data, tagihan, laporan  
  - **Walimurid**: lihat & bayar tagihan

---

## 🧰 Teknologi
- ⚙️ Laravel 10 (PHP ≥ 8.1)  
- 🗄️ MySQL (via Laragon untuk dev lokal)  
- 🎨 Bootstrap (UI responsif)  
- 💳 Midtrans (Payment Gateway – Sandbox/Production)

---

## 🖥️ Persiapan Dev Lokal
Pastikan sudah install:
- [Laragon](https://laragon.org/) (Apache, MySQL, PHP 8.1+)  
- [Composer](https://getcomposer.org/)  
- [Git](https://git-scm.com/)  

---

## 🚀 Instalasi & Jalankan
```bash
# 1. Clone repo
git clone <URL_REPO> hanamulia-spp
cd hanamulia-spp

# 2. Install dependency PHP
composer install

# 3. Setup environment
cp .env.example .env
php artisan key:generate

# 4. Siapkan database
# Buat database kosong di MySQL (misal: laravel_hanamulia2)
php artisan migrate --seed

# 5. Jalankan server
php artisan serve
