# Sistem Informasi Klinik (si-klinik)

`si-klinik` adalah aplikasi web berbasis Laravel yang dirancang untuk mengelola alur kerja dan operasional sebuah klinik secara digital. Aplikasi ini mencakup manajemen data master, pendaftaran pasien, proses pemeriksaan oleh dokter, hingga proses pembayaran di kasir.

Aplikasi ini dibangun dengan arsitektur yang modular dan menggunakan sistem hak akses berbasis peran (*role-based access control*) untuk memastikan setiap pengguna hanya dapat mengakses fitur yang sesuai dengan tugasnya.

## Fitur Utama

Aplikasi ini memiliki beberapa fitur utama yang dibagi berdasarkan peran pengguna:

#### 1. Admin
- **Manajemen Master Data**: CRUD (Create, Read, Update, Delete) untuk data fundamental seperti:
  - Obat
  - Pegawai
  - Tindakan Medis
- **Laporan**: Melihat rekapitulasi data dan laporan klinik.

#### 2. Petugas Pendaftaran
- **Manajemen Kunjungan**: Mendaftarkan kunjungan pasien baru maupun pasien lama.

#### 3. Dokter
- **Pemeriksaan Pasien**: Melihat antrian pasien dan melakukan pemeriksaan.
- **Manajemen Tindakan**: Menambahkan tindakan medis yang dilakukan selama pemeriksaan.
- **Manajemen Resep**: Menambahkan resep obat untuk pasien.
- **Menyelesaikan Pemeriksaan**: Mengubah status pasien menjadi selesai diperiksa dan siap untuk pembayaran.

#### 4. Kasir
- **Manajemen Pembayaran**: Melihat daftar tagihan pasien yang telah selesai diperiksa.
- **Proses Pembayaran**: Memproses dan mencatat pembayaran dari pasien.

#### Fitur Umum
- **Autentikasi**: Sistem login dan register yang aman.
- **Manajemen Profil**: Setiap pengguna dapat mengelola data profilnya sendiri.

## Teknologi yang Digunakan

- **Backend**: PHP 8.4, Laravel 12
- **Frontend**: Blade, Tailwind CSS, Vite
- **Database**: MySQL / MariaDB
- **Web Server**: Nginx / Apache (atau development server seperti Laravel Herd/Valet)

## Prasyarat

Pastikan lingkungan pengembangan Anda memenuhi persyaratan berikut:
- PHP >= 8.4
- Composer
- Node.js & NPM
- Database Server (e.g., MySQL, MariaDB)

## Panduan Instalasi

Ikuti langkah-langkah berikut untuk menjalankan proyek ini secara lokal:

1.  **Clone repository ini:**
    ```bash
    git clone https://github.com/username/si-klinik.git
    cd si-klinik
    ```

2.  **Install dependensi PHP via Composer:**
    ```bash
    composer install
    ```

3.  **Install dependensi JavaScript via NPM:**
    ```bash
    npm install
    ```

4.  **Buat file environment:**
    Salin file `.env.example` menjadi `.env`.
    ```bash
    cp .env.example .env
    ```

5.  **Generate application key:**
    ```bash
    php artisan key:generate
    ```

6.  **Konfigurasi database:**
    Buka file `.env` dan sesuaikan konfigurasi database Anda (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).

7.  **Jalankan migrasi dan seeder database:**
    *Seeder akan membuat beberapa data awal, termasuk user untuk setiap peran.*
    ```bash
    php artisan migrate --seed
    ```

8.  **Jalankan server pengembangan:**
    - **Vite (untuk frontend):**
      ```bash
      npm run dev
      ```
    - **Laravel (untuk backend):**
      ```bash
      php artisan serve
      ```

9.  **Akses Aplikasi:**
    Buka browser Anda dan kunjungi `http://127.0.0.1:8000`.

## Lisensi

Proyek ini dilisensikan di bawah MIT License.
